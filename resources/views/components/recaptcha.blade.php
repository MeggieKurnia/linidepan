@if (config('services.captcha.site'))
    <div class="field {{ $errors->has('g-recaptcha-response') ? 'has-error' : '' }}">
        <div class="g-recaptcha" data-sitekey="{{ config('services.captcha.site') }}"></div>
        <span class="field__error" data-field-error="g-recaptcha-response" @if(! $errors->has('g-recaptcha-response')) hidden @endif>{{ $errors->first('g-recaptcha-response') }}</span>
    </div>
@endif
