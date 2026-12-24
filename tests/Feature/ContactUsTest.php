<?php

namespace Tests\Feature;

use App\Mail\ContactMessage;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactUsTest extends TestCase
{
    public function test_the_contact_us_page_renders_the_contact_form_and_details(): void
    {
        $response = $this->get('/contact-us');
        $content = $response->getContent();

        $response->assertOk();
        $response->assertSee('<title>Contact Us | Ministry of Finance Economic Planning and Decentralization</title>', false);
        $response->assertSee('<h1 class="title page-title">Contact Us</h1>', false);
        $response->assertSee('class="clearfix banner breadcrumb-banner"', false);
        $response->assertSee('For more information and enquiries about the Ministry of Finance Economic and Decentralization, please contact us using the contact details below:', false);
        $response->assertSee('4065 views', false);
        $response->assertSee('id="contact-message-feedback-form"', false);
        $response->assertSee('name="name"', false);
        $response->assertSee('name="email"', false);
        $response->assertSee('name="subject"', false);
        $response->assertSee('name="message"', false);
        $response->assertSee('value="Send message"', false);
        $response->assertSee('value="Preview"', false);
        $response->assertSee('Secretary to the Treasury', false);
        $response->assertSee('+265 1 789 355', false);
        $response->assertSee('Capital Hill', false);
        $response->assertSee('P.O. Box 30049, Capital City', false);
        $response->assertSee('<a href="http://localhost:8000/news">More News</a>', false);
        $response->assertSee('<a href="http://localhost:8000/contact-us" class="sf-depth-2">Contact Us</a>', false);
        $response->assertDontSee('finance.gov.mw', false);
        $this->assertSame(1, substr_count($content, 'name="_token"'));
    }

    public function test_a_contact_message_requires_valid_input(): void
    {
        $response = $this->from('/contact-us')->post('/contact-us', [
            'name' => '',
            'email' => 'not-an-email',
            'subject' => '',
            'message' => '',
        ]);

        $response->assertRedirect('/contact-us');
        $response->assertSessionHasErrors(['name', 'email', 'subject', 'message']);
    }

    public function test_a_valid_contact_message_is_sent_and_confirmed(): void
    {
        Mail::fake();

        $response = $this->post('/contact-us', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'subject' => 'Budget inquiry',
            'message' => 'Please share the latest budget statement.',
            'action' => 'Send message',
        ]);

        $response->assertRedirect('/contact-us');
        $response->assertSessionHas('status', 'Thank you! Your message has been sent.');

        Mail::assertSent(ContactMessage::class, function (ContactMessage $mail): bool {
            return $mail->hasTo(config('mail.from.address'))
                && $mail->hasReplyTo('jane@example.com', 'Jane Doe')
                && $mail->hasSubject('Contact Us: Budget inquiry')
                && $mail->contact['message'] === 'Please share the latest budget statement.';
        });
    }

    public function test_a_contact_message_can_be_previewed_without_sending(): void
    {
        Mail::fake();

        $response = $this->post('/contact-us', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'subject' => 'Budget inquiry',
            'message' => 'Please share the latest budget statement.',
            'action' => 'Preview',
        ]);

        $response->assertOk();
        $response->assertSee('Message preview', false);
        $response->assertSee('Jane Doe', false);
        $response->assertSee('Budget inquiry', false);
        $response->assertSee('Please share the latest budget statement.', false);
        Mail::assertNothingSent();
    }
}
