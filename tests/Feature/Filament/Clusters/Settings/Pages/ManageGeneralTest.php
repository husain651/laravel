<?php

use App\Models\User;
use App\Filament\Clusters\Settings\SettingsCluster;
use App\Filament\Clusters\Settings\Pages\ManageGeneral;
use App\Actions\SendProductNotification;
use App\Models\Product;
use App\Models\SiteSetting;
use Livewire\Livewire;

test('authenticated users can see general settings', function () {
    config(['app.env' => 'local']);

    $this->actingAs(User::factory()->create());

    $this->get(route('filament.admin.settings.pages.manage-general'))
        ->assertOk()
        ->assertSee('Shop name')
        ->assertSee('Localization')
        ->assertSee('Branding')
        ->assertSee('Opening hours')
        ->assertSee('Holiday closures')
        ->assertSee('Social links')
        ->assertSee('Notifications')
        ->assertSee('General Settings')
        ->assertSee('href="'.route('filament.admin.settings.pages.manage-general').'"', false);
});

test('guests are redirected to the admin login page from general settings', function () {
    $this->get(route('filament.admin.settings.pages.manage-general'))
        ->assertRedirect(route('filament.admin.auth.login'));
});

test('the settings cluster opens its general settings page', function () {
    config(['app.env' => 'local']);

    $this->actingAs(User::factory()->create());

    $this->get(route('filament.admin.settings'))
        ->assertRedirect(route('filament.admin.settings.pages.manage-general'));
});

test('the settings cluster is not registered in the sidebar navigation', function () {
    expect(SettingsCluster::shouldRegisterNavigation())->toBeFalse();
});

test('general settings are saved for use across requests', function () {
    config(['app.env' => 'local']);

    $this->actingAs(User::factory()->create());

    Livewire::test(ManageGeneral::class)
        ->set('data.site_name', 'Moka Coffee Roasters')
        ->set('data.currency', 'PKR')
        ->set('data.social_links.instagram', 'https://instagram.com/moka')
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('site_settings', [
        'id' => 1,
        'site_name' => 'Moka Coffee Roasters',
        'currency' => 'PKR',
    ]);

    expect(SiteSetting::current()->site_name)->toBe('Moka Coffee Roasters');
    expect(SiteSetting::current()->social_links['instagram'])->toBe('https://instagram.com/moka');
});

test('product database alerts can be disabled in settings', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    SiteSetting::query()->create([
        ...SiteSetting::defaults(),
        'product_notifications_enabled' => false,
    ]);

    $product = Product::create([
        'name' => 'House Blend',
        'price' => 8.50,
        'status' => 'draft',
    ]);

    (new SendProductNotification)->execute($product);

    $this->assertDatabaseCount('notifications', 0);
});
