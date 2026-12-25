<footer class="footer">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4 col-md-6">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <img src="{{ asset('assets/images/logo/logo.png') }}" alt="Logo HIMASIKOM" style="width:50px;height:50px;">
                    <span class="footer-name">HIMASIKOM</span>
                </div>
                <p class="footer-desc">Berkolaborasi, berbagi ilmu, dan mengembangkan potensi teknologi bersama anggota Himpunan Mahasiswa Sistem Komputer.</p>
                <div class="footer-social">
                    @if($globalSettings['social_instagram'] ?? false)
                    <a href="{{ $globalSettings['social_instagram'] }}" class="footer-soc-btn" target="_blank" rel="noopener" title="Instagram"><i class="bi bi-instagram"></i></a>
                    @endif
                    @if($globalSettings['social_tiktok'] ?? false)
                    <a href="{{ $globalSettings['social_tiktok'] }}" class="footer-soc-btn" target="_blank" rel="noopener" title="TikTok"><i class="bi bi-tiktok"></i></a>
                    @endif
                    @if($globalSettings['contact_email'] ?? false)
                    <a href="mailto:{{ $globalSettings['contact_email'] }}" class="footer-soc-btn" title="Email"><i class="bi bi-envelope"></i></a>
                    @endif
                </div>
            </div>

            <div class="col-lg-2 col-md-3 col-6">
                <p class="footer-heading">Navigasi</p>
                <a href="{{ route('home') }}" class="footer-link">Beranda</a>
                <a href="{{ route('about.index') }}" class="footer-link">Tentang</a>
                <a href="{{ route('contact.index') }}" class="footer-link">Kontak</a>
            </div>

            <div class="col-lg-2 col-md-3 col-6">
                <p class="footer-heading">Kegiatan</p>
                <a href="{{ route('events.index') }}" class="footer-link">Event</a>
                <a href="{{ route('programs.index') }}" class="footer-link">Program Kerja</a>
                <a href="{{ route('prestasi.index') }}" class="footer-link">Prestasi</a>
                <a href="{{ route('news.index') }}" class="footer-link">Berita</a>
                <a href="{{ route('gallery.index') }}" class="footer-link">Galeri</a>
                <a href="{{ route('projects.index') }}" class="footer-link">Project</a>
            </div>

            <div class="col-lg-4 col-md-6">
                <p class="footer-heading">Kontak</p>
                @if($globalSettings['contact_address'] ?? false)
                <div class="footer-contact-item">
                    <i class="bi bi-geo-alt"></i>
                    <span>{{ $globalSettings['contact_address'] }}</span>
                </div>
                @endif
                @if($globalSettings['contact_email'] ?? false)
                <div class="footer-contact-item">
                    <i class="bi bi-envelope"></i>
                    <a href="mailto:{{ $globalSettings['contact_email'] }}" style="color:inherit;">{{ $globalSettings['contact_email'] }}</a>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span>&copy; {{ date('Y') }} HIMASIKOM UR. All Rights Reserved.</span>
            <span>Made with <span style="color:#ef4444;">❤</span> and passion | Litbang HIMASIKOM UR</span>
        </div>
    </div>
</footer>
