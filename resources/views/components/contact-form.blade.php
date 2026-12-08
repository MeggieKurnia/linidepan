@props([
    'source' => 'contact',
    'ajax' => false,
    'submitLabel' => 'Kirim pesan',
])

@push('head')
    @if (config('services.captcha.site'))
        <link rel="preconnect" href="https://www.google.com">
        <link rel="preconnect" href="https://www.gstatic.com" crossorigin>
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    @endif
@endpush

<form class="contact-form" action="{{ route('contact.send') }}" method="POST" @if ($ajax) data-contact-form @endif>
    @csrf
    <input type="hidden" name="source" value="{{ $source }}">

    <div class="form-row">
        <div class="field {{ $errors->has('name') ? 'has-error' : '' }}">
            <label for="{{ $source }}-name">Nama <span>*</span></label>
            <input id="{{ $source }}-name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" maxlength="80" required placeholder="Nama Anda" @error('name') aria-invalid="true" @enderror>
            <span class="field__error" data-field-error="name" @if(! $errors->has('name')) hidden @endif>{{ $errors->first('name') }}</span>
        </div>
        <div class="field {{ $errors->has('email') ? 'has-error' : '' }}">
            <label for="{{ $source }}-email">Email <span>*</span></label>
            <input id="{{ $source }}-email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" maxlength="120" required placeholder="nama@perusahaan.com" @error('email') aria-invalid="true" @enderror>
            <span class="field__error" data-field-error="email" @if(! $errors->has('email')) hidden @endif>{{ $errors->first('email') }}</span>
        </div>
    </div>

    <div class="form-row">
        <div class="field {{ $errors->has('company') ? 'has-error' : '' }}">
            <label for="{{ $source }}-company">Perusahaan <span class="field__optional">(opsional)</span></label>
            <input id="{{ $source }}-company" name="company" type="text" value="{{ old('company') }}" autocomplete="organization" maxlength="100" placeholder="Nama perusahaan atau brand" @error('company') aria-invalid="true" @enderror>
            <span class="field__error" data-field-error="company" @if(! $errors->has('company')) hidden @endif>{{ $errors->first('company') }}</span>
        </div>
        <div class="field {{ $errors->has('service') ? 'has-error' : '' }}">
            <label for="{{ $source }}-service">Yang Anda butuhkan <span>*</span></label>
            <div class="select-wrap">
                <select id="{{ $source }}-service" name="service" required @error('service') aria-invalid="true" @enderror>
                    <option value="" disabled {{ old('service') ? '' : 'selected' }}>Pilih kebutuhan</option>
                    @foreach(['Custom web application', 'Mobile app development', 'System modernization & bug fixing', 'AI workflow & automation', 'Konsultasi / technical audit', 'Belum tahu, ingin berdiskusi'] as $service)
                        <option value="{{ $service }}" {{ old('service') === $service ? 'selected' : '' }}>{{ $service }}</option>
                    @endforeach
                </select>
                <span aria-hidden="true">↓</span>
            </div>
            <span class="field__error" data-field-error="service" @if(! $errors->has('service')) hidden @endif>{{ $errors->first('service') }}</span>
        </div>
    </div>

    <div class="field {{ $errors->has('message') ? 'has-error' : '' }}">
        <label for="{{ $source }}-message">Ceritakan proyek atau masalah Anda <span>*</span></label>
        <textarea id="{{ $source }}-message" name="message" rows="6" minlength="20" maxlength="3000" required placeholder="Apa yang ingin dibangun atau diperbaiki? Sistem apa yang dipakai? Apa dampaknya pada tim atau bisnis?" @error('message') aria-invalid="true" @enderror>{{ old('message') }}</textarea>
        <span class="field__error" data-field-error="message" @if(! $errors->has('message')) hidden @endif>{{ $errors->first('message') }}</span>
    </div>

    <x-recaptcha />

    <div class="contact-form__foot">
        <p>Dengan mengirim formulir ini, Anda setuju saya menggunakan informasi tersebut untuk membalas pesan Anda.</p>
        <button class="btn btn--dark btn--submit" type="submit" data-magnetic data-submit-button>
            <span class="btn__label" data-submit-label>{{ $submitLabel }}</span>
            <span class="btn__spinner" aria-hidden="true"></span>
            <span class="btn__icon" aria-hidden="true">
                <svg viewBox="0 0 16 16" fill="none"><path d="M3 13 13 3M5 3h8v8" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </span>
        </button>
    </div>
</form>
