<div class="card-content" style="height:100%;">
    <div class="card-content-img">
        <img src="{{ $event->thumbnail_url }}" alt="{{ $event->title }}" loading="lazy">
        {{-- Status badge --}}
        <div style="position:absolute;top:12px;left:12px;display:flex;gap:6px;flex-wrap:wrap;">
            <span style="background:{{ $event->status_color }};color:#fff;font-size:.68rem;font-weight:700;padding:3px 10px;border-radius:50px;letter-spacing:.05em;">
                ● {{ $event->status_label }}
            </span>
            <span style="background:rgba(15,23,42,.7);color:#fff;font-size:.68rem;font-weight:600;padding:3px 10px;border-radius:50px;backdrop-filter:blur(4px);">
                {{ $event->type_label }}
            </span>
        </div>
        @if($event->status === 'done')
        <div style="position:absolute;inset:0;background:rgba(0,0,0,.35);display:flex;align-items:center;justify-content:center;">
            <span style="color:rgba(255,255,255,.8);font-size:.82rem;font-weight:700;background:rgba(0,0,0,.4);padding:6px 16px;border-radius:50px;border:1px solid rgba(255,255,255,.2);">
                <i class="bi bi-check-circle me-1"></i> Selesai
            </span>
        </div>
        @endif
    </div>
    <div class="card-content-body">
        <h4 style="font-size:.97rem;font-weight:700;color:var(--gray-900);margin-bottom:10px;line-height:1.4;">
            <a href="{{ route('events.show', $event->slug) }}" class="stretched-link" style="color:inherit;text-decoration:none;">{{ $event->title }}</a>
        </h4>
        <div class="d-flex flex-column gap-1 mb-3" style="font-size:.8rem;color:var(--gray-500);">
            @if($event->start_date)
            <span><i class="bi bi-calendar3 me-2"></i>{{ $event->start_date->translatedFormat('d F Y') }}</span>
            @endif
            @if($event->location)
            <span><i class="bi bi-geo-alt me-2"></i>{{ Str::limit($event->location, 40) }}</span>
            @endif
            @if($event->max_participants)
            <span><i class="bi bi-people me-2"></i>Kuota {{ $event->max_participants }} peserta</span>
            @endif
        </div>
        <div class="d-flex align-items-center justify-content-between mt-auto pt-2" style="border-top:1px solid var(--gray-100);">
            <span style="font-size:.78rem;font-weight:700;color:{{ $event->is_free ? '#10b981' : 'var(--navy)' }};">
                {{ $event->is_free ? '🎉 Gratis' : 'Rp ' . number_format((float) ($event->price ?? 0), 0, ',', '.') }}
            </span>
            @if($event->is_registration_open)
            <a href="{{ route('events.show', $event->slug) }}#daftar"
               style="background:var(--navy);color:#fff;font-size:.76rem;font-weight:700;padding:5px 14px;border-radius:50px;text-decoration:none;position:relative;z-index:2;">
                Daftar <i class="bi bi-arrow-right"></i>
            </a>
            @endif
        </div>
    </div>
</div>
