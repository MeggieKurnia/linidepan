<footer class="footer">
    <div class="footer__glow" aria-hidden="true"></div>
    <div class="container">
        <div class="footer__top">
            <div class="footer__identity">
                <a class="brand brand--light" href="{{ route('home') }}" aria-label="LiniDepan — kembali ke beranda">
                    <img class="brand__mark" src="{{ asset('favicon.svg') }}" alt="LiniDepan" width="40" height="40">
                </a>
                <p class="footer__statement">Tim operational engineering yang membantu perusahaan membenahi proses bisnis melalui otomasi, integrasi sistem, dan software kustom yang siap produksi.</p>
                <a class="footer__email" href="mailto:{{ config('site.email') }}">
                    <span>{{ config('site.email') }}</span>
                    <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 16 16 4M7 4h9v9" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
            </div>

            <div class="footer__links">
                <div class="footer__column">
                    <p class="footer__heading">Jelajahi</p>
                    <a href="{{ route('work.index') }}">Karya</a>
                    <a href="{{ route('services.index') }}">Layanan</a>
                    <a href="{{ route('about') }}">Tentang</a>
                    <a href="{{ route('process') }}">Proses</a>
                    <a href="{{ route('journal.index') }}">Journal</a>
                </div>
                <div class="footer__column">
                    <p class="footer__heading">Solusi</p>
                    <a href="{{ route('services.index') }}#operational-automation">Operational automation</a>
                    <a href="{{ route('services.index') }}#enterprise-integration">Enterprise integration</a>
                    <a href="{{ route('services.index') }}#custom-software">Custom software</a>
                    <a href="{{ route('services.index') }}#data-intelligence">Data intelligence</a>
                    <a href="{{ route('contact') }}">Konsultasi awal</a>
                </div>
                <div class="footer__column">
                    <p class="footer__heading">Terhubung</p>
                    @foreach(config('site.socials') as $social)
                        <a href="{{ $social['url'] }}" target="_blank" rel="noreferrer">{{ $social['label'] }}</a>
                    @endforeach
                    <a href="mailto:{{ config('site.email') }}">Email</a>
                </div>
            </div>
        </div>

        <div class="footer__address">
            <div>
                <p class="footer__heading">Perusahaan</p>
                <p>{{ config('site.address.display') }}</p>
            </div>
            <div>
                <p class="footer__heading">Jam kerja</p>
                <p>{{ config('site.hours') }}</p>
                <p class="footer__clock"><span data-clock>--:--</span> WIB</p>
            </div>
            <div>
                <p class="footer__heading">Status</p>
                <p class="availability availability--light"><i></i> Tersedia untuk proyek baru</p>
                <p class="footer__tiny">Kami membalas dalam 1–2 hari kerja.</p>
            </div>
        </div>

        <div class="footer__word" aria-hidden="true">
            <span>L</span><span>i</span><span>n</span><span>i</span><span>D</span><span>e</span><span>p</span><span>a</span><span>n</span>
        </div>

        <div class="footer__bottom">
            <p>© {{ date('Y') }} LiniDepan. Dibangun di lapangan, dari Jakarta.</p>
            <div>
                <a href="{{ route('privacy') }}">Privasi</a>
                <a href="mailto:{{ config('site.email') }}">hello@</a>
            </div>
            <a class="footer__top-link" href="#main">Kembali ke atas ↑</a>
        </div>
    </div>
</footer>
