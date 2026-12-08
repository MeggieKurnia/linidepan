<footer class="footer">
    <div class="footer__glow" aria-hidden="true"></div>
    <div class="container">
        <div class="footer__top">
            <div class="footer__identity">
                <a class="brand brand--light" href="{{ route('home') }}" aria-label="Linidepan — kembali ke beranda">
                    <img class="brand__mark" src="{{ asset('favicon.svg') }}" alt="Linidepan" width="40" height="40">
                </a>
                <p class="footer__statement">Studio independen milik Meggi Kurnia Putra—Senior Fullstack &amp; Mobile Engineer. Web app, mobile app, modernisasi sistem, dan integrasi AI, dikerjakan langsung tanpa perantara.</p>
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
                    <p class="footer__heading">Layanan</p>
                    <a href="{{ route('services.web') }}">Web application</a>
                    <a href="{{ route('services.mobile') }}">Mobile app</a>
                    <a href="{{ route('services.system') }}">Modernisasi sistem</a>
                    <a href="{{ route('services.ai') }}">AI workflow</a>
                    <a href="{{ route('contact') }}">Konsultasi proyek</a>
                </div>
                <div class="footer__column">
                    <p class="footer__heading">Terhubung</p>
                    @foreach(config('site.socials') as $social)
                        <a href="{{ $social['url'] }}" target="_blank" rel="noreferrer">{{ $social['label'] }}</a>
                    @endforeach
                    <a href="https://wa.me/{{ config('site.whatsapp') }}" target="_blank" rel="noreferrer">WhatsApp</a>
                    <a href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a>
                </div>
            </div>
        </div>

        <div class="footer__address">
            <div>
                <p class="footer__heading">Studio</p>
                <p>{{ config('site.address.display') }}</p>
                <p class="footer__tiny">{{ config('site.website') }}</p>
            </div>
            <div>
                <p class="footer__heading">Jam kerja</p>
                <p>{{ config('site.hours') }}</p>
                <p class="footer__clock"><span data-clock>--:--</span> WIB</p>
            </div>
            <div>
                <p class="footer__heading">Status</p>
                <p class="availability availability--light"><i></i> Tersedia untuk proyek baru</p>
                <p class="footer__tiny">Saya membalas dalam 1–2 hari kerja.</p>
            </div>
        </div>

        <div class="footer__word" aria-hidden="true">
            <span>L</span><span>i</span><span>n</span><span>i</span><span>d</span><span>e</span><span>p</span><span>a</span><span>n</span>
        </div>

        <div class="footer__bottom">
            <p>© {{ date('Y') }} Linidepan. Dikerjakan langsung oleh Meggi Kurnia Putra.</p>
            <div>
                <a href="{{ route('privacy') }}">Privasi</a>
                <a href="mailto:{{ config('site.email') }}">Email</a>
            </div>
            <a class="footer__top-link" href="#main">Kembali ke atas ↑</a>
        </div>
    </div>
</footer>
