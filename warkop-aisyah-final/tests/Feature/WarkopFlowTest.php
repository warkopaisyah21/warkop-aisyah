<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WarkopFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_submit_an_order_from_the_cart(): void
    {
        $product = Product::create([
            'name' => 'Kopi Susu',
            'category' => 'Minuman',
            'description' => 'Kopi susu dingin',
            'price' => 12000,
            'emoji' => '☕',
            'is_available' => true,
        ]);

        $response = $this->withSession(['keranjang' => [$product->id => 2]])
            ->followingRedirects()
            ->post(route('checkout.store'), [
                'customer_name' => 'Ayu',
                'table_number' => '03',
                'payment_method' => 'qris',
            ]);

        $response->assertOk()->assertSee('Pesanan Diterima')->assertSee('Kopi Susu');
        $this->assertDatabaseHas('orders', [
            'customer_name' => 'Ayu',
            'table_number' => '03',
            'payment_method' => 'qris',
            'total' => 24000,
        ]);
        $this->assertDatabaseHas('order_items', [
            'product_id' => $product->id,
            'quantity' => 2,
            'subtotal' => 24000,
        ]);
        $this->assertDatabaseCount('orders', 1);
    }

    public function test_customer_can_add_hot_and_cold_drinks_without_refreshing_and_checkout_their_prices(): void
    {
        $product = Product::create([
            'name' => 'Kopi',
            'category' => 'Minuman',
            'price' => 8000,
            'cold_price' => 10000,
            'is_available' => true,
        ]);

        $this->postJson(route('cart.add', $product), ['temperature' => 'hot'])
            ->assertOk()
            ->assertJsonPath('temperature', 'hot')
            ->assertJsonPath('quantity', 1);
        $this->postJson(route('cart.add', $product), ['temperature' => 'cold'])
            ->assertOk()
            ->assertJsonPath('temperature', 'cold')
            ->assertJsonPath('quantity', 1)
            ->assertJsonPath('cart_count', 2);

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Kopi · Panas')
            ->assertSee('Kopi · Dingin')
            ->assertSee(route('cart.update', $product->id.':cold'))
            ->assertSee('Rp18.000');

        $this->post(route('checkout.store'), ['payment_method' => 'cash'])
            ->assertRedirect();

        $this->assertDatabaseHas('orders', ['total' => 18000]);
        $this->assertDatabaseHas('order_items', [
            'product_id' => $product->id,
            'temperature' => 'hot',
            'price' => 8000,
            'quantity' => 1,
        ]);
        $this->assertDatabaseHas('order_items', [
            'product_id' => $product->id,
            'temperature' => 'cold',
            'price' => 10000,
            'quantity' => 1,
        ]);
    }

    public function test_cart_page_shows_product_photo_quantity_total_and_checkout_action(): void
    {
        $product = Product::create([
            'name' => 'Mie Goreng',
            'category' => 'Makanan',
            'price' => 15000,
            'image_path' => 'products/mie-goreng.jpg',
            'is_available' => true,
        ]);

        $this->withSession(['keranjang' => [$product->id => 2]])
            ->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Mie Goreng')
            ->assertSee('storage/products/mie-goreng.jpg')
            ->assertSee('2 item')
            ->assertSee('value="2"', false)
            ->assertSee('Rp30.000')
            ->assertSee(route('checkout'))
            ->assertSee('Ringkasan belanja');
    }

    public function test_table_qr_renders_a_real_svg_code(): void
    {
        $this->get(route('tables.qr', '01'))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/svg+xml')
            ->assertSee('<svg', false);
    }

    public function test_scanned_table_number_is_carried_into_customer_order(): void
    {
        $product = Product::create([
            'name' => 'Teh Manis',
            'category' => 'Minuman',
            'price' => 5000,
            'is_available' => true,
        ]);

        $this->withSession(['keranjang' => [$product->id => 1]])
            ->get(route('tables.enter', '04'))
            ->assertRedirect(route('menu'))
            ->assertSessionHas('table_number', '04');

        $this->get(route('checkout'))
            ->assertOk()
            ->assertSee('value="04"', false);

        $this->post(route('checkout.store'), [
            'customer_name' => 'Sari',
            'payment_method' => 'cash',
        ])->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'customer_name' => 'Sari',
            'table_number' => '04',
        ]);
    }

    public function test_admin_can_open_printable_table_qr_sheet(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.table-qrs'))
            ->assertOk()
            ->assertSee('Cetak QR untuk meja')
            ->assertSee('MEJA 01')
            ->assertSee('MEJA 12');
    }

    public function test_menu_shows_available_database_products(): void
    {
        Product::create([
            'name' => 'Roti Bakar',
            'category' => 'Makanan',
            'price' => 9000,
            'emoji' => '🍞',
            'is_available' => true,
        ]);
        Product::create([
            'name' => 'Menu Habis',
            'category' => 'Makanan',
            'price' => 1000,
            'emoji' => '🍽️',
            'is_available' => false,
        ]);

        $this->get(route('menu'))
            ->assertOk()
            ->assertSee('Roti Bakar')
            ->assertDontSee('Menu Habis');
    }

    public function test_adding_a_product_shows_a_cart_bubble_with_product_and_cart_link(): void
    {
        $product = Product::create([
            'name' => 'Mie Goreng',
            'category' => 'Makanan',
            'price' => 15000,
            'emoji' => '🍜',
            'is_available' => true,
        ]);

        $this->from(route('menu'))
            ->followingRedirects()
            ->post(route('cart.add', $product))
            ->assertOk()
            ->assertSee('Mie Goreng masuk keranjang')
            ->assertSee('Keranjang →')
            ->assertSee('Jumlah sekarang: 1');
    }

    public function test_cashier_can_manage_orders_but_not_products(): void
    {
        $cashier = User::factory()->create(['role' => 'kasir']);
        $this->actingAs($cashier)->get(route('admin.dashboard'))->assertOk();
        $this->get(route('admin.products'))->assertForbidden();
    }

    public function test_staff_can_update_profile_name_and_email(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.profile'))
            ->assertOk()
            ->assertSee('Profil akun');

        $this->patch(route('admin.profile.update'), [
            'name' => 'Aisyah Admin',
            'email' => 'aisyah@warkop.test',
            'current_password' => 'password',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'name' => 'Aisyah Admin',
            'email' => 'aisyah@warkop.test',
        ]);
    }

    public function test_staff_must_verify_current_password_before_changing_it(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->from(route('admin.profile'))
            ->patch(route('admin.profile.update'), [
                'name' => $admin->name,
                'email' => $admin->email,
                'current_password' => 'wrong-password',
                'password' => 'New-Secure-Password9!',
                'password_confirmation' => 'New-Secure-Password9!',
            ])
            ->assertSessionHasErrors('current_password');

        $this->patch(route('admin.profile.update'), [
            'name' => $admin->name,
            'email' => $admin->email,
            'current_password' => 'password',
            'password' => 'New-Secure-Password9!',
            'password_confirmation' => 'New-Secure-Password9!',
        ])->assertRedirect();

        $this->assertTrue(Hash::check('New-Secure-Password9!', $admin->fresh()->password));
    }

    public function test_profile_password_confirmation_error_is_explained_in_indonesian(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->from(route('admin.profile'))
            ->patch(route('admin.profile.update'), [
                'name' => $admin->name,
                'email' => $admin->email,
                'current_password' => 'password',
                'password' => 'New-Secure-Password9!',
                'password_confirmation' => 'Different-Password8!',
            ])
            ->assertSessionHasErrors([
                'password' => 'Konfirmasi kata sandi baru tidak sama.',
            ]);
    }

    public function test_profile_rejects_weak_new_password(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->from(route('admin.profile'))
            ->patch(route('admin.profile.update'), [
                'name' => $admin->name,
                'email' => $admin->email,
                'current_password' => 'password',
                'password' => 'weak-pass',
                'password_confirmation' => 'weak-pass',
            ])
            ->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check('password', $admin->fresh()->password));
    }

    public function test_admin_can_delete_an_order_and_its_items(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $order = Order::create([
            'order_number' => 'WA-DELETE-TEST',
            'payment_status' => 'unpaid',
            'payment_method' => 'cash',
            'total' => 5000,
        ]);
        $order->items()->create([
            'product_name' => 'Teh Manis',
            'price' => 5000,
            'quantity' => 1,
            'subtotal' => 5000,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.orders.delete', $order))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('orders', ['id' => $order->id]);
        $this->assertDatabaseMissing('order_items', ['order_id' => $order->id]);
    }

    public function test_cashier_cannot_delete_an_order(): void
    {
        $cashier = User::factory()->create(['role' => 'kasir']);
        $order = Order::create([
            'order_number' => 'WA-KEEP-TEST',
            'payment_status' => 'unpaid',
            'payment_method' => 'cash',
            'total' => 5000,
        ]);

        $this->actingAs($cashier)
            ->delete(route('admin.orders.delete', $order))
            ->assertForbidden();

        $this->assertDatabaseHas('orders', ['id' => $order->id]);
    }

    public function test_cashier_can_create_a_point_of_sale_transaction(): void
    {
        $cashier = User::factory()->create(['role' => 'kasir']);
        $product = Product::create([
            'name' => 'Roti Bakar',
            'category' => 'Makanan',
            'price' => 10000,
            'emoji' => '🍞',
            'is_available' => true,
        ]);

        $this->actingAs($cashier)
            ->post(route('admin.pos.store'), [
                'customer_name' => 'Budi',
                'table_number' => '02',
                'payment_method' => 'cash',
                'payment_status' => 'paid',
                'items' => [$product->id => ['quantity' => 2]],
            ])
            ->assertRedirect(route('admin.orders'));

        $this->assertDatabaseHas('orders', [
            'customer_name' => 'Budi',
            'total' => 20000,
            'payment_status' => 'paid',
        ]);
        $this->assertNotNull(Order::where('customer_name', 'Budi')->firstOrFail()->paid_at);
    }

    public function test_cashier_can_charge_the_cold_price_for_a_drink(): void
    {
        $cashier = User::factory()->create(['role' => 'kasir']);
        $product = Product::create([
            'name' => 'Kopi',
            'category' => 'Minuman',
            'price' => 8000,
            'cold_price' => 10000,
            'is_available' => true,
        ]);

        $this->actingAs($cashier)
            ->post(route('admin.pos.store'), [
                'payment_method' => 'cash',
                'payment_status' => 'paid',
                'items' => [$product->id => ['quantity' => 2, 'temperature' => 'cold']],
            ])
            ->assertRedirect(route('admin.orders'));

        $this->assertDatabaseHas('orders', ['total' => 20000]);
        $this->assertDatabaseHas('order_items', [
            'product_id' => $product->id,
            'temperature' => 'cold',
            'price' => 10000,
            'subtotal' => 20000,
        ]);
    }

    public function test_cashier_menu_has_category_filters_for_food_and_drinks(): void
    {
        $cashier = User::factory()->create(['role' => 'kasir']);
        Product::create([
            'name' => 'Mie Goreng',
            'category' => 'Makanan',
            'price' => 15000,
            'is_available' => true,
        ]);
        Product::create([
            'name' => 'Kopi',
            'category' => 'Minuman',
            'price' => 8000,
            'cold_price' => 10000,
            'is_available' => true,
        ]);

        $this->actingAs($cashier)
            ->get(route('admin.pos'))
            ->assertOk()
            ->assertSee('Filter kategori menu')
            ->assertSee('Makanan')
            ->assertSee('Minuman')
            ->assertSee('data-category="Makanan"', false)
            ->assertSee('data-category="Minuman"', false);
    }

    public function test_revenue_uses_order_day_when_payment_happens_after_midnight(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $order = Order::create([
            'order_number' => 'WA-TEST-MIDNIGHT',
            'customer_name' => 'Mie goreng',
            'table_number' => '01',
            'payment_method' => 'cash',
            'payment_status' => 'unpaid',
            'status' => 'pending',
            'total' => 15000,
        ]);
        \Illuminate\Support\Facades\DB::table('orders')->where('id', $order->id)->update([
            'created_at' => '2026-10-09 23:58:00',
            'updated_at' => '2026-10-09 23:58:00',
        ]);

        Carbon::setTestNow('2026-10-10 00:04:00');
        try {
            $this->actingAs($admin)
                ->patch(route('admin.orders.update', $order), [
                    'status' => 'completed',
                    'payment_status' => 'paid',
                ])
                ->assertRedirect();

            $order->refresh();
            $this->assertSame('2026-10-10 00:04:00', $order->paid_at->format('Y-m-d H:i:s'));

            $this->get(route('admin.dashboard'))
                ->assertOk()
                ->assertSeeTextInOrder(['Omzet pesanan hari ini', 'Rp0'])
                ->assertSee('Pesanan dibuat hari ini')
                ->assertSee('Perlu diproses');

            $this->get(route('admin.report', ['from' => '2026-10-10', 'to' => '2026-10-10']))
                ->assertOk()
                ->assertSeeTextInOrder(['Omzet pesanan lunas', 'Rp0']);

            $this->get(route('admin.report', ['from' => '2026-10-09', 'to' => '2026-10-09']))
                ->assertOk()
                ->assertSeeTextInOrder(['Omzet pesanan lunas', 'Rp15.000']);
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_admin_can_open_menu_and_sales_reports(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('admin.products'))->assertOk()->assertSee('Tambah menu');
        $this->get(route('admin.report'))->assertOk()->assertSee('Laporan penjualan');
        $this->get(route('admin.pos'))->assertOk()->assertSee('Transaksi kasir');
    }

    public function test_admin_can_create_product_with_formatted_rupiah_and_listed_category(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Storage::fake('public');
        $image = UploadedFile::fake()->image('mie-goreng.jpg');

        $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'name' => 'Teh Tarik',
                'category' => 'Minuman',
                'price' => '10.000',
                'cold_price' => '12.000',
                'image' => $image,
                'description' => 'Teh susu tarik',
                'is_available' => '1',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('products', [
            'name' => 'Teh Tarik',
            'category' => 'Minuman',
            'price' => 10000,
            'cold_price' => 12000,
        ]);
        $product = Product::where('name', 'Teh Tarik')->firstOrFail();
        $this->assertNotNull($product->image_path);
        Storage::disk('public')->assertExists($product->image_path);

        $this->get(route('menu'))->assertSee('storage/'.$product->image_path);
    }

    public function test_admin_product_form_lists_categories_and_formats_existing_prices(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Product::create([
            'name' => 'Teh Tarik',
            'category' => 'Minuman',
            'price' => 10000,
            'emoji' => '🧋',
            'is_available' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.products'))
            ->assertOk()
            ->assertSee('Pilih kategori')
            ->assertSee('Foto menu')
            ->assertSee('value="10.000"', false)
            ->assertSee('Minuman')
            ->assertDontSee('value="Kopi"', false);
    }

    public function test_product_images_are_served_from_the_public_storage_disk(): void
    {
        Storage::fake('public');
        $imagePath = UploadedFile::fake()->image('kopi.jpg')->store('products', 'public');

        $this->get(route('storage.products', basename($imagePath)))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/jpeg');
    }

    public function test_admin_cannot_save_the_removed_coffee_category(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->from(route('admin.products'))
            ->post(route('admin.products.store'), [
                'name' => 'Kopi Baru',
                'category' => 'Kopi',
                'price' => '10.000',
                'is_available' => '1',
            ])
            ->assertSessionHasErrors('category');

        $this->assertDatabaseMissing('products', ['name' => 'Kopi Baru']);
    }

    public function test_guest_is_redirected_from_staff_panel(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_login_is_rate_limited_after_five_failed_attempts(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->from(route('login'))->post(route('login.store'), [
                'email' => 'unknown@warkop.test',
                'password' => 'incorrect-password',
            ])->assertRedirect(route('login'));
        }

        $this->from(route('login'))->post(route('login.store'), [
            'email' => 'unknown@warkop.test',
            'password' => 'incorrect-password',
        ])->assertTooManyRequests();
    }

    public function test_uploaded_product_image_falls_back_to_database_when_disk_file_is_missing(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $image = UploadedFile::fake()->image('es-cendol.jpg', 200, 200);

        $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'name' => 'Es Cendol',
                'category' => 'Minuman',
                'price' => '8.000',
                'cold_price' => '10.000',
                'image' => $image,
                'is_available' => '1',
            ])
            ->assertRedirect();

        $product = Product::where('name', 'Es Cendol')->firstOrFail();
        $this->assertNotNull($product->image_data);
        $this->assertNotNull($product->image_mime);

        Storage::disk('public')->delete($product->image_path);
        Storage::disk('public')->assertMissing($product->image_path);

        $this->get(route('storage.products', basename($product->image_path)))
            ->assertOk()
            ->assertHeader('Content-Type', $product->image_mime);
    }

    public function test_csrf_mismatch_redirects_gracefully_instead_of_showing_419_page(): void
    {
        $request = \Illuminate\Http\Request::create(route('admin.products.store'), 'POST');
        $handler = app(\Illuminate\Contracts\Debug\ExceptionHandler::class);

        $response = $handler->render($request, new \Illuminate\Session\TokenMismatchException('CSRF token mismatch.'));

        $this->assertSame(302, $response->getStatusCode());
    }

    public function test_admin_orders_page_uses_single_clickable_status_and_payment_pills(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $order = Order::create([
            'order_number' => 'WA-261229152737-GCCJ',
            'customer_name' => 'Rapli',
            'table_number' => null,
            'payment_method' => 'qris',
            'payment_status' => 'paid',
            'paid_at' => now(),
            'status' => 'pending',
            'total' => 10000,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.orders'));

        $response->assertOk()
            ->assertSee('WA-261229152737-GCCJ')
            ->assertSee('data-cycle-status', false)
            ->assertSee('data-toggle-payment', false)
            ->assertDontSee('Keterangan Status:')
            ->assertDontSee('Keterangan Pembayaran:');

        $this->actingAs($admin)
            ->patch(route('admin.orders.update', $order), [
                'status' => 'completed',
                'payment_status' => 'unpaid',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'completed',
            'payment_status' => 'unpaid',
        ]);
    }
}