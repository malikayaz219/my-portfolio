<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_form_submits_successfully()
    {
        $response = $this->post('/contact', [
            'name' => 'Test Sender',
            'email' => 'test@example.com',
            'subject' => 'Test Subject',
            'message' => 'This is a test contact message body content.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Test Sender',
            'email' => 'test@example.com',
            'subject' => 'Test Subject',
            'message' => 'This is a test contact message body content.',
        ]);
    }

    public function test_contact_form_validation_requires_fields()
    {
        $response = $this->post('/contact', [
            'name' => '',
            'email' => 'not-an-email',
            'message' => '',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'message']);
    }
}
