<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\Setting;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminFixesTest extends TestCase
{
    use DatabaseTransactions;

    protected function adminSession(): array
    {
        return ['admin_ok' => true];
    }

    public function test_admin_can_login_with_configured_passkey_and_wrong_passkey_fails(): void
    {
        $this->post('/admin/masuk', ['passkey' => 'salah'])->assertSessionHasErrors('passkey');

        $this->post('/admin/masuk', ['passkey' => '55700'])
            ->assertRedirect(route('admin.menus.index'));

        $this->assertTrue(session('admin_ok'));
    }

    public function test_menu_name_must_be_unique_and_crud_toggle_bulk_work(): void
    {
        $name = 'Menu Uji ' . Str::random(6);

        $payload = [
            'name'         => $name,
            'category'     => 'bubur',
            'price_type'   => 'fixed',
            'price'        => 10000,
            'unit'         => 'Porsi',
            'sort_order'   => 1,
            'is_available' => '1',
        ];

        $this->withSession($this->adminSession())
            ->post('/admin/menu', $payload)
            ->assertRedirect(route('admin.menus.index'));

        $menu = Menu::where('name', $name)->firstOrFail();
        $this->assertSame('porsi', $menu->unit);

        $this->withSession($this->adminSession())
            ->post('/admin/menu', $payload)
            ->assertSessionHasErrors('name');

        $this->withSession($this->adminSession())
            ->put('/admin/menu/' . $menu->id, array_merge($payload, ['price' => 12000, 'is_featured' => '1']))
            ->assertRedirect(route('admin.menus.index'));
        $this->assertSame(12000, $menu->fresh()->price);

        $this->withSession($this->adminSession())
            ->postJson('/admin/menu/' . $menu->id . '/toggle')
            ->assertOk()
            ->assertJson(['available' => false]);

        $this->withSession($this->adminSession())
            ->delete('/admin/menu/' . $menu->id)
            ->assertRedirect(route('admin.menus.index'));
        $this->assertDatabaseMissing('menus', ['id' => $menu->id]);
    }

    public function test_clearing_delivery_note_stays_empty_instead_of_falling_back_to_default(): void
    {
        Setting::put(['delivery_note' => 'Info lama']);

        $this->withSession($this->adminSession())
            ->put('/admin/pengaturan', [
                'name'          => 'Warung Pagi',
                'tagline'       => 'Sarapan Hangat',
                'whatsapp'      => '081234567890',
                'address'       => 'Alamat uji',
                'maps_url'      => '',
                'open'          => '04:00',
                'close'         => '07:00',
                'announcement'  => '',
                'delivery_note' => '',
            ])
            ->assertRedirect();

        $this->assertSame('', Setting::map()['delivery_note']);
    }
}
