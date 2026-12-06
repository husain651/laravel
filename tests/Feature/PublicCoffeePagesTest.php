<?php

use App\Models\ContactMessage;
use App\Mail\NewContactMessage;
use App\Models\Product;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Mail;

test('public coffee pages are reachable', function () {
    $this->get(route('home'))->assertOk();
    $this->get(route('products.index'))->assertOk();
    $this->get(route('about'))->assertOk();
    $this->get(route('branches'))->assertOk();
    $this->get(route('contact'))->assertOk();
});

test('published product can be searched and viewed', function () {
    $product = Product::create([
        'name' => 'Golden Moka',
        'description' => 'Chocolate and espresso',
        'category' => 'Coffee',
        'price' => 8.50,
        'status' => 'published',
        'is_featured' => true,
    ]);

    $this->get(route('products.index', ['search' => 'Golden']))
        ->assertOk()
        ->assertSee('Golden Moka');

    $this->get(route('products.show', $product))
        ->assertOk()
        ->assertSee('Golden Moka');
});

test('draft product has no public detail page', function () {
    $product = Product::create([
        'name' => 'Hidden Drink',
        'price' => 5,
        'status' => 'draft',
    ]);

    $this->get(route('products.show', $product))->assertNotFound();
});

test('site settings are reflected in public contact and branches pages', function () {
    $this->travelTo('2026-12-05 12:00:00');

    SiteSetting::query()->create([
        ...SiteSetting::defaults(),
        'site_name' => 'Moka Roasters',
        'support_email' => 'hello@example.com',
        'business_phone' => '+1 555 0100',
        'business_address' => '42 Coffee Lane',
        'opening_hours' => [[
            'day' => 'Monday',
            'is_closed' => false,
            'opens_at' => '08:00',
            'closes_at' => '17:00',
        ]],
        'holiday_closures' => [[
            'name' => 'Winter closure',
            'date' => now()->addDay()->toDateString(),
        ]],
        'social_links' => [
            'instagram' => 'https://instagram.com/moka',
        ],
    ]);

    $this->get(route('contact'))
        ->assertOk()
        ->assertSee('Moka Roasters')
        ->assertSee('hello@example.com')
        ->assertSee('+1 555 0100');

    $this->get(route('branches'))
        ->assertOk()
        ->assertSee('42 Coffee Lane')
        ->assertSee('Monday: 8:00 AM – 5:00 PM')
        ->assertSee('Winter closure')
        ->assertSee('https://instagram.com/moka', false);
});

test('contact form validates and stores a message', function () {
    Mail::fake();

    $this->post(route('contact.store'), [])
        ->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

    $this->post(route('contact.store'), [
        'name' => 'Samira',
        'email' => 'samira@example.com',
        'subject' => 'Catering',
        'message' => 'Can you cater our event?',
    ])
        ->assertRedirect()
        ->assertSessionHas('success');

    $this->assertDatabaseHas('contact_messages', [
        'name' => 'Samira',
        'email' => 'samira@example.com',
        'subject' => 'Catering',
    ]);

    Mail::assertSent(NewContactMessage::class, fn (NewContactMessage $mail): bool => $mail->hasTo('husainqutab65@gmail.com'));
});

test('contact messages are still stored when email alerts are disabled', function () {
    Mail::fake();

    SiteSetting::query()->create([
        ...SiteSetting::defaults(),
        'contact_form_notifications_enabled' => false,
    ]);

    $this->post(route('contact.store'), [
        'name' => 'Samira',
        'email' => 'samira@example.com',
        'subject' => 'Catering',
        'message' => 'Can you cater our event?',
    ])
        ->assertRedirect()
        ->assertSessionHas('success');

    $this->assertDatabaseHas('contact_messages', [
        'email' => 'samira@example.com',
        'subject' => 'Catering',
    ]);

    Mail::assertNothingSent();
});
