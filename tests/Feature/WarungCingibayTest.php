<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WarungCingibayTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);

        User::create([
            'nama' => 'Pelanggan Uji',
            'no_wa' => '081298765432',
            'email' => null,
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);

        Menu::create([
            'nama_menu' => 'Seblak Spesial Cingibay',
            'kategori' => 'Seblak',
            'harga' => 12000,
            'deskripsi' => 'Seblak kuah kencur.',
            'gambar_url' => '/images/menu-seblak.svg',
            'is_best_seller' => true,
            'is_available' => true,
        ]);

        Menu::create([
            'nama_menu' => 'Dumpling Keju',
            'kategori' => 'Topping',
            'harga' => 2000,
            'deskripsi' => 'Dumpling keju satuan.',
            'gambar_url' => '/images/menu-topping.svg',
            'is_best_seller' => false,
            'is_available' => true,
        ]);

        Menu::create([
            'nama_menu' => 'Jamur Enoki',
            'kategori' => 'Topping',
            'harga' => 3000,
            'deskripsi' => 'Jamur enoki segar.',
            'gambar_url' => '/images/menu-topping.svg',
            'is_best_seller' => false,
            'is_available' => false,
        ]);

        Menu::create([
            'nama_menu' => 'Cilor Tusuk Original',
            'kategori' => 'Cilor',
            'harga' => 5000,
            'deskripsi' => 'Cilor original.',
            'gambar_url' => '/images/menu-lain.svg',
            'is_best_seller' => false,
            'is_available' => true,
        ]);
    }

    public function test_landing_page_displays_best_seller_seblak_and_lihat_selengkapnya(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Seblak Spesial Cingibay');
        $response->assertSee('Lihat Selengkapnya');
        $response->assertDontSee('Cilor Tusuk Original');
    }

    public function test_katalog_page_filters_by_search_and_category_tab(): void
    {
        $this->get(route('katalog', ['tab' => 'topping']))
            ->assertStatus(200)
            ->assertSee('Dumpling Keju')
            ->assertDontSee('Seblak Spesial Cingibay');

        $this->get(route('katalog', ['q' => 'Cilor']))
            ->assertStatus(200)
            ->assertSee('Cilor Tusuk Original')
            ->assertDontSee('Dumpling Keju');
    }

    public function test_guest_can_add_to_cart_but_must_login_to_checkout(): void
    {
        $seblak = Menu::where('nama_menu', 'Seblak Spesial Cingibay')->firstOrFail();
        $habis = Menu::where('is_available', false)->firstOrFail();

        $this->post(route('keranjang.add'), [
            'menu_id' => $seblak->id,
            'qty' => 1,
            'catatan_item' => 'Pedas level 3',
        ])->assertRedirect();

        $this->post(route('keranjang.add'), [
            'menu_id' => $habis->id,
            'qty' => 1,
        ])->assertSessionHas('error');

        $this->post(route('checkout'))
            ->assertRedirect(route('login'));
    }

    public function test_authenticated_user_checkout_creates_order_and_whatsapp_message(): void
    {
        $user = User::where('role', 'user')->firstOrFail();
        $seblak = Menu::where('nama_menu', 'Seblak Spesial Cingibay')->firstOrFail();
        $topping = Menu::where('nama_menu', 'Dumpling Keju')->firstOrFail();

        $this->actingAs($user);

        $this->post(route('keranjang.add'), [
            'menu_id' => $seblak->id,
            'qty' => 1,
            'catatan_item' => 'Pedas level 3',
        ]);

        $this->post(route('keranjang.add'), [
            'menu_id' => $topping->id,
            'qty' => 2,
        ]);

        $response = $this->post(route('checkout'), [
            'catatan_umum' => 'Diambil jam 5 sore',
        ]);

        $order = Order::firstOrFail();
        $response->assertRedirect(route('riwayat.show', ['order' => $order->kode_pesanan, 'wa' => '1']));

        $this->assertStringStartsWith('CGB-', $order->kode_pesanan);
        $this->assertSame(16000, $order->total_harga);

        $detail = $this->get(route('riwayat.show', $order->kode_pesanan));
        $detail->assertStatus(200);
        $detail->assertSee($order->kode_pesanan);
        $detail->assertSee('[Topping] Dumpling Keju (2x)');
        $detail->assertSee('Pedas level 3');
        $detail->assertSee('https://wa.me/', false);
    }

    public function test_non_admin_cannot_access_admin_dashboard(): void
    {
        $user = User::where('role', 'user')->firstOrFail();

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_manage_menu_stock_orders_and_export_csv(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        $this->post(route('admin.login.attempt'), [
            'login' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))->assertStatus(200);

        $menu = Menu::where('nama_menu', 'Jamur Enoki')->firstOrFail();
        $this->assertFalse($menu->is_available);

        $this->patch(route('admin.menus.toggle-availability', $menu))
            ->assertRedirect();
        $this->assertTrue($menu->fresh()->is_available);

        $this->get(route('admin.reports.export'))
            ->assertStatus(200)
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }
}
