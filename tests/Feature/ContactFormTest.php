<?php

namespace Tests\Feature;

use App\Mail\ContactConfirmation;
use App\Mail\ContactMessage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    public function test_contact_form_sends_notification_email(): void
    {
        Mail::fake();
        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::response(['success' => true]),
        ]);

        $response = $this->post(route('contact.send'), [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'company' => 'PT Contoh',
            'service' => 'Custom web application',
            'message' => 'Kami ingin membangun aplikasi internal untuk memantau stok gudang.',
            'g-recaptcha-response' => 'test-token',
        ]);

        $response->assertRedirect(route('contact'));
        $response->assertSessionHas('contact_status');

        Mail::assertSent(ContactMessage::class, function (ContactMessage $mail): bool {
            return $mail->hasTo(config('site.email'))
                && $mail->hasReplyTo('budi@example.com')
                && $mail->contact['name'] === 'Budi Santoso';
        });

        Mail::assertSent(ContactConfirmation::class, function (ContactConfirmation $mail): bool {
            return $mail->hasTo('budi@example.com')
                && $mail->contact['name'] === 'Budi Santoso';
        });
    }

    public function test_contact_form_strips_html_tags_and_scripts_from_input(): void
    {
        Mail::fake();
        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::response(['success' => true]),
        ]);

        $this->post(route('contact.send'), [
            'name' => '<b>Budi</b> <script>alert("xss")</script>Santoso',
            'email' => 'budi@example.com',
            'company' => '<i>PT</i> Contoh',
            'service' => 'Custom <em>web</em> application',
            'message' => '<p>Kami ingin membangun</p> <script>alert("xss")</script>aplikasi internal untuk memantau stok.',
            'g-recaptcha-response' => 'test-token',
        ]);

        Mail::assertSent(ContactMessage::class, function (ContactMessage $mail): bool {
            return $mail->contact['name'] === 'Budi alert("xss")Santoso'
                && $mail->contact['company'] === 'PT Contoh'
                && $mail->contact['service'] === 'Custom web application'
                && str_contains($mail->contact['message'], 'Kami ingin membangun')
                && ! str_contains($mail->contact['message'], '<p>')
                && ! str_contains($mail->contact['message'], '<script>');
        });
    }

    public function test_contact_confirmation_email_renders_professional_content(): void
    {
        $rendered = (new ContactConfirmation([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'company' => 'PT Contoh',
            'service' => 'Custom web application',
            'message' => 'Kami ingin membangun aplikasi internal.',
        ]))->render();

        $this->assertStringContainsString('Budi Santoso', $rendered);
        $this->assertStringContainsString('Terima kasih', $rendered);
        $this->assertStringContainsString('Custom web application', $rendered);
        $this->assertStringContainsString('1–2 hari kerja', $rendered);
    }

    public function test_contact_message_email_renders_the_submitted_details(): void
    {
        $rendered = (new ContactMessage([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'company' => 'PT Contoh',
            'service' => 'Custom web application',
            'message' => 'Kami ingin membangun aplikasi internal.',
        ]))->render();

        $this->assertStringContainsString('Budi Santoso', $rendered);
        $this->assertStringContainsString('budi@example.com', $rendered);
        $this->assertStringContainsString('PT Contoh', $rendered);
        $this->assertStringContainsString('Custom web application', $rendered);
        $this->assertStringContainsString('Kami ingin membangun aplikasi internal.', $rendered);
    }

    public function test_contact_form_does_not_send_email_when_validation_fails(): void
    {
        Mail::fake();
        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::response(['success' => true]),
        ]);

        $response = $this->post(route('contact.send'), [
            'name' => '',
            'email' => 'bukan-email',
            'service' => '',
            'message' => 'Terlalu singkat',
            'g-recaptcha-response' => 'test-token',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'service', 'message']);

        Mail::assertNothingSent();
    }

    public function test_contact_form_fails_when_recaptcha_is_invalid(): void
    {
        Mail::fake();
        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::response(['success' => false]),
        ]);

        $response = $this->post(route('contact.send'), [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'company' => 'PT Contoh',
            'service' => 'Custom web application',
            'message' => 'Kami ingin membangun aplikasi internal untuk memantau stok gudang.',
            'g-recaptcha-response' => 'invalid-token',
        ]);

        $response->assertSessionHasErrors(['g-recaptcha-response']);

        Mail::assertNothingSent();
    }

    public function test_home_form_redirects_back_to_the_lead_section(): void
    {
        Mail::fake();
        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::response(['success' => true]),
        ]);

        $response = $this->post(route('contact.send'), [
            'source' => 'home',
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'company' => 'PT Contoh',
            'service' => 'Custom web application',
            'message' => 'Kami ingin membangun aplikasi internal untuk memantau stok gudang.',
            'g-recaptcha-response' => 'test-token',
        ]);

        $response->assertRedirect(route('home').'#bedah-masalah');
        $response->assertSessionHas('contact_status');

        Mail::assertSent(ContactMessage::class);
        Mail::assertSent(ContactConfirmation::class);
    }

    public function test_home_form_validation_errors_redirect_back_to_the_lead_section(): void
    {
        Mail::fake();
        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::response(['success' => true]),
        ]);

        $response = $this->post(route('contact.send'), [
            'source' => 'home',
            'name' => '',
            'email' => 'bukan-email',
            'service' => '',
            'message' => 'Terlalu singkat',
            'g-recaptcha-response' => 'test-token',
        ]);

        $response->assertRedirect(route('home').'#bedah-masalah');
        $response->assertSessionHasErrors(['name', 'email', 'service', 'message']);

        Mail::assertNothingSent();
    }

    public function test_contact_form_returns_json_errors_for_ajax_requests(): void
    {
        Mail::fake();
        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::response(['success' => true]),
        ]);

        $response = $this->postJson(route('contact.send'), [
            'name' => '',
            'email' => 'bukan-email',
            'service' => '',
            'message' => 'Terlalu singkat',
            'g-recaptcha-response' => 'test-token',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['name', 'email', 'service', 'message']);

        Mail::assertNothingSent();
    }
}
