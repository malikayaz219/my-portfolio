<?php

use App\Mail\ContactReceived;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Mail;

$valid = ['name' => 'Sara', 'email' => 'sara@example.com', 'message' => 'I need a CRM for my consultancy.'];

it('stores a message and emails the owner', function () use ($valid) {
    Mail::fake();
    $this->post('/contact', $valid + ['budget' => '$2,000+'])->assertRedirect()->assertSessionHas('success');

    expect(ContactMessage::count())->toBe(1);
    Mail::assertSent(ContactReceived::class, fn ($m) => $m->hasTo('aibraintechnologies@gmail.com'));
});

it('validates required fields', function () {
    $this->post('/contact', [])->assertSessionHasErrors(['name', 'email', 'message']);
    $this->post('/contact', ['name' => 'a', 'email' => 'bad', 'message' => 'short'])->assertSessionHasErrors(['email', 'message']);
    $this->post('/contact', ['name' => 'a', 'email' => 'a@b.co', 'message' => 'long enough message', 'budget' => 'Free'])->assertSessionHasErrors('budget');
});

it('silently drops honeypot submissions', function () use ($valid) {
    Mail::fake();
    $this->post('/contact', $valid + ['website' => 'http://spam.test'])->assertSessionHasErrors('website');
    expect(ContactMessage::count())->toBe(0);
    Mail::assertNothingSent();
});

it('keeps the message even if mail sending fails', function () use ($valid) {
    Mail::shouldReceive('to')->andThrow(new RuntimeException('smtp down'));
    $this->post('/contact', $valid)->assertSessionHas('success');
    expect(ContactMessage::count())->toBe(1);
});

it('throttles to 5 submissions per minute per IP', function () use ($valid) {
    Mail::fake();
    foreach (range(1, 5) as $i) {
        $this->post('/contact', $valid)->assertRedirect();
    }
    $this->post('/contact', $valid)->assertStatus(429);
});
