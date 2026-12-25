<?php

declare(strict_types=1);

namespace App\Services\Storage;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use League\Flysystem\Config;
use League\Flysystem\FileAttributes;
use League\Flysystem\FilesystemAdapter;
use League\Flysystem\UnableToCopyFile;
use League\Flysystem\UnableToDeleteFile;
use League\Flysystem\UnableToMoveFile;
use League\Flysystem\UnableToReadFile;
use League\Flysystem\UnableToRetrieveMetadata;
use League\Flysystem\UnableToWriteFile;
use RuntimeException;

class CloudinaryFilesystemAdapter implements FilesystemAdapter
{
    private const IMAGE_EXTENSIONS = [
        'jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg', 'ico', 'avif',
    ];

    private string $cloudName;
    private string $apiKey;
    private string $apiSecret;
    private string $folder;

    /**
     * @param  array<string, mixed>  $config
     */
    public function __construct(array $config)
    {
        $cloudName = (string) ($config['cloud_name'] ?? '');
        $apiKey = (string) ($config['api_key'] ?? '');
        $apiSecret = (string) ($config['api_secret'] ?? '');

        if (!empty($config['url']) && is_string($config['url'])) {
            $parsed = parse_url($config['url']);
            if (is_array($parsed)) {
                $cloudName = $cloudName ?: (string) ($parsed['host'] ?? '');
                $apiKey = $apiKey ?: urldecode((string) ($parsed['user'] ?? ''));
                $apiSecret = $apiSecret ?: urldecode((string) ($parsed['pass'] ?? ''));
            }
        }

        $this->cloudName = trim($cloudName);
        $this->apiKey = trim($apiKey);
        $this->apiSecret = trim($apiSecret);
        $this->folder = trim((string) ($config['folder'] ?? ''), '/');
    }

    public function getUrl(string $path): string
    {
        if ($path === '') {
            return '';
        }

        if (Str::startsWith($path, ['http://', 'https://', 'data:'])) {
            return $path;
        }

        $this->assertConfigured();

        [$resourceType, $publicId, $extension] = $this->resolveAssetTarget($path);

        $deliveryId = ($resourceType === 'image' && $extension !== '')
            ? "{$publicId}.{$extension}"
            : $publicId;

        return "https://res.cloudinary.com/{$this->cloudName}/{$resourceType}/upload/{$deliveryId}";
    }

    public function fileExists(string $path): bool
    {
        if ($path === '') {
            return false;
        }

        try {
            return Http::timeout(15)->head($this->getUrl($path))->successful();
        } catch (\Throwable) {
            return false;
        }
    }

    public function directoryExists(string $path): bool
    {
        return true;
    }

    public function write(string $path, string $contents, Config $config): void
    {
        $this->upload($path, $contents);
    }

    public function writeStream(string $path, $contents, Config $config): void
    {
        if (!is_resource($contents)) {
            throw UnableToWriteFile::atLocation($path, 'Invalid stream resource provided.');
        }

        $data = stream_get_contents($contents);
        if ($data === false) {
            throw UnableToWriteFile::atLocation($path, 'Failed to read stream contents.');
        }

        $this->upload($path, $data);
    }

    public function read(string $path): string
    {
        try {
            $response = Http::timeout(30)->get($this->getUrl($path));
            if (!$response->successful()) {
                throw UnableToReadFile::fromLocation($path, "HTTP {$response->status()}");
            }

            return $response->body();
        } catch (UnableToReadFile $e) {
            throw $e;
        } catch (\Throwable $e) {
            throw UnableToReadFile::fromLocation($path, $e->getMessage(), $e);
        }
    }

    public function readStream(string $path)
    {
        $body = $this->read($path);
        $stream = fopen('php://temp', 'w+b');

        if ($stream === false) {
            throw UnableToReadFile::fromLocation($path, 'Could not open temporary stream.');
        }

        fwrite($stream, $body);
        rewind($stream);

        return $stream;
    }

    public function delete(string $path): void
    {
        if ($path === '') {
            return;
        }

        $this->assertConfigured();

        [$resourceType, $publicId] = $this->resolveAssetTarget($path);

        $params = [
            'invalidate' => 'true',
            'public_id'  => $publicId,
            'timestamp'  => (string) time(),
        ];

        $signature = $this->signParameters($params);
        $endpoint = "https://api.cloudinary.com/v1_1/{$this->cloudName}/{$resourceType}/destroy";

        try {
            $response = Http::timeout(30)->asForm()->post($endpoint, array_merge($params, [
                'api_key'   => $this->apiKey,
                'signature' => $signature,
            ]));

            if (!$response->successful()) {
                throw UnableToDeleteFile::atLocation($path, $response->body());
            }
        } catch (UnableToDeleteFile $e) {
            throw $e;
        } catch (\Throwable $e) {
            throw UnableToDeleteFile::atLocation($path, $e->getMessage(), $e);
        }
    }

    public function deleteDirectory(string $path): void
    {
        // Virtual directories on Cloudinary require no action
    }

    public function createDirectory(string $path, Config $config): void
    {
        // Folders are created automatically on upload in Cloudinary
    }

    public function setVisibility(string $path, string $visibility): void
    {
        // Public CDN assets
    }

    public function visibility(string $path): FileAttributes
    {
        return new FileAttributes($path, visibility: 'public');
    }

    public function mimeType(string $path): FileAttributes
    {
        $headers = $this->fetchHeaders($path);
        $mime = isset($headers['Content-Type'][0])
            ? trim(explode(';', $headers['Content-Type'][0])[0])
            : 'application/octet-stream';

        return new FileAttributes($path, mimeType: $mime);
    }

    public function lastModified(string $path): FileAttributes
    {
        $headers = $this->fetchHeaders($path);
        $timestamp = isset($headers['Last-Modified'][0])
            ? (strtotime($headers['Last-Modified'][0]) ?: time())
            : time();

        return new FileAttributes($path, lastModified: $timestamp);
    }

    public function fileSize(string $path): FileAttributes
    {
        $headers = $this->fetchHeaders($path);
        $size = isset($headers['Content-Length'][0])
            ? (int) $headers['Content-Length'][0]
            : 0;

        return new FileAttributes($path, fileSize: $size);
    }

    public function listContents(string $path, bool $deep): iterable
    {
        return [];
    }

    public function move(string $source, string $destination, Config $config): void
    {
        try {
            $this->copy($source, $destination, $config);
            $this->delete($source);
        } catch (\Throwable $e) {
            throw UnableToMoveFile::fromLocationTo($source, $destination, $e);
        }
    }

    public function copy(string $source, string $destination, Config $config): void
    {
        try {
            $contents = $this->read($source);
            $this->write($destination, $contents, $config);
        } catch (\Throwable $e) {
            throw UnableToCopyFile::fromLocationTo($source, $destination, $e);
        }
    }

    private function upload(string $path, string $contents): void
    {
        $this->assertConfigured();

        [$resourceType, $publicId] = $this->resolveAssetTarget($path);

        $params = [
            'invalidate' => 'true',
            'overwrite'  => 'true',
            'public_id'  => $publicId,
            'timestamp'  => (string) time(),
        ];

        $signature = $this->signParameters($params);
        $endpoint = "https://api.cloudinary.com/v1_1/{$this->cloudName}/{$resourceType}/upload";
        $filename = basename(str_replace('\\', '/', $path)) ?: 'upload.bin';

        try {
            $response = Http::timeout(60)
                ->attach('file', $contents, $filename)
                ->post($endpoint, array_merge($params, [
                    'api_key'   => $this->apiKey,
                    'signature' => $signature,
                ]));

            if (!$response->successful()) {
                throw UnableToWriteFile::atLocation($path, "Cloudinary error ({$response->status()}): {$response->body()}");
            }
        } catch (UnableToWriteFile $e) {
            throw $e;
        } catch (\Throwable $e) {
            throw UnableToWriteFile::atLocation($path, $e->getMessage(), $e);
        }
    }

    /**
     * Resolve [resourceType, publicId, extension] from a storage path or Cloudinary URL.
     *
     * @return array{0: string, 1: string, 2: string}
     */
    private function resolveAssetTarget(string $path): array
    {
        $cleanPath = trim(str_replace('\\', '/', $path), '/');

        if (Str::startsWith($cleanPath, ['http://', 'https://'])) {
            $urlPath = (string) parse_url($cleanPath, PHP_URL_PATH);
            if (preg_match('#/(image|raw|video)/upload/(?:v\d+/)?(.+)$#', $urlPath, $matches)) {
                $cleanPath = $matches[2];
            }
        } elseif ($this->folder !== '' && !Str::startsWith($cleanPath, $this->folder . '/')) {
            $cleanPath = "{$this->folder}/{$cleanPath}";
        }

        $extension = strtolower(pathinfo($cleanPath, PATHINFO_EXTENSION));
        $isImage = $extension !== '' && in_array($extension, self::IMAGE_EXTENSIONS, true);
        $resourceType = $isImage ? 'image' : 'raw';

        if ($isImage) {
            $publicId = substr($cleanPath, 0, -(strlen($extension) + 1));
        } else {
            $publicId = $cleanPath;
        }

        return [$resourceType, $publicId, $extension];
    }

    /**
     * Generate Cloudinary SHA-1 signature over sorted parameters + API secret.
     *
     * @param  array<string, string>  $params
     */
    private function signParameters(array $params): string
    {
        ksort($params);

        $pairs = [];
        foreach ($params as $key => $value) {
            if ($value !== '') {
                $pairs[] = "{$key}={$value}";
            }
        }

        return sha1(implode('&', $pairs) . $this->apiSecret);
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function fetchHeaders(string $path): array
    {
        try {
            $response = Http::timeout(15)->head($this->getUrl($path));
            if (!$response->successful()) {
                throw UnableToRetrieveMetadata::create($path, 'metadata', "HTTP {$response->status()}");
            }

            return $response->headers();
        } catch (UnableToRetrieveMetadata $e) {
            throw $e;
        } catch (\Throwable $e) {
            throw UnableToRetrieveMetadata::create($path, 'metadata', $e->getMessage(), $e);
        }
    }

    private function assertConfigured(): void
    {
        if ($this->cloudName === '' || $this->apiKey === '' || $this->apiSecret === '') {
            throw new RuntimeException(
                'Cloudinary credentials missing. Set CLOUDINARY_CLOUD_NAME, CLOUDINARY_API_KEY, and CLOUDINARY_API_SECRET.'
            );
        }
    }
}
