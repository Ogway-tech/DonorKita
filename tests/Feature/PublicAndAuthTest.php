<?php

namespace Tests\Feature;

use App\Models\BloodRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PublicAndAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_shows_public_summary_without_contact_or_sensitive_data(): void
    {
        $owner = User::factory()->create(['name' => 'Pemilik Rahasia']);

        $active = BloodRequest::factory()->urgent()->create([
            'user_id' => $owner->id,
            'patient_name' => 'Pasien Rahasia',
            'hospital_name' => 'RS Aktif Publik',
            'contact_name' => 'Kontak Rahasia',
            'contact_phone' => '081299998888',
            'deadline' => now()->addDay(),
            'status' => BloodRequest::STATUS_NEEDED,
        ]);

        BloodRequest::factory()->fulfilled()->create([
            'user_id' => $owner->id,
            'hospital_name' => 'RS Sudah Terpenuhi',
            'deadline' => now()->addDays(3),
        ]);

        BloodRequest::factory()->expired()->create([
            'user_id' => $owner->id,
            'hospital_name' => 'RS Kedaluwarsa',
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Temukan Pendonor,');
        $response->assertSee('Selamatkan Nyawa.');
        $response->assertSee('RS Aktif Publik');
        $response->assertSee('Mendesak');
        $response->assertSee('Detail');

        // Data sensitif dan permintaan yang tidak aktif tidak boleh tampil di halaman publik.
        $response->assertDontSee('081299998888');
        $response->assertDontSee('Kontak Rahasia');
        $response->assertDontSee('Pasien Rahasia');
        $response->assertDontSee('Pemilik Rahasia');
        $response->assertDontSee('RS Sudah Terpenuhi');
        $response->assertDontSee('RS Kedaluwarsa');

        $this->assertSame([
            'active_requests' => 1,
            'fulfilled_requests' => 1,
            'available_donors' => 0,
            'total_requests' => 3,
        ], $response->viewData('stats'));

        $this->assertSame(1, $response->viewData('urgentCount'));
        $this->assertSame([$active->id], $response->viewData('recentRequests')->pluck('id')->all());
    }

    public function test_guest_is_redirected_to_login_from_protected_pages(): void
    {
        $protectedRoutes = [
            route('dashboard'),
            route('blood-requests.index'),
            route('blood-requests.create'),
            route('blood-requests.my'),
            route('donors.index'),
            route('donors.create'),
            route('admin.dashboard'),
            route('admin.blood-requests.index'),
            route('admin.users.index'),
            route('admin.donors.index'),
        ];

        foreach ($protectedRoutes as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }

        $this->assertGuest();
    }

    public function test_guest_can_view_login_and_register_pages(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false)
            ->assertSee('name="remember"', false);

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('name="name"', false)
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false)
            ->assertSee('name="password_confirmation"', false);
    }

    public function test_new_user_can_register_and_role_cannot_be_injected_from_form(): void
    {
        $response = $this->post(route('register.submit'), [
            'name' => 'Budi Tester',
            'email' => 'budi@example.test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'role' => User::ROLE_ADMIN,
        ]);

        $user = User::query()->where('email', 'budi@example.test')->firstOrFail();

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('success', 'Registrasi berhasil! Selamat datang di DonorKita, Budi Tester.');
        $this->assertAuthenticatedAs($user);
        $this->assertSame(User::ROLE_USER, $user->role);
        $this->assertNotSame('rahasia123', $user->password);
        $this->assertTrue(Hash::check('rahasia123', $user->password));
    }

    public function test_register_validation_rejects_invalid_and_duplicate_data(): void
    {
        User::factory()->create(['email' => 'terdaftar@example.test']);

        $this->from(route('register'))
            ->post(route('register.submit'), [
                'name' => '',
                'email' => 'terdaftar@example.test',
                'password' => '123',
                'password_confirmation' => '456',
            ])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors([
                'name' => 'Nama lengkap wajib diisi.',
                'email' => 'Email sudah terdaftar. Silakan gunakan email lain atau login.',
                'password' => 'Password minimal 8 karakter.',
            ]);

        $this->from(route('register'))
            ->post(route('register.submit'), [
                'name' => 'Budi Baru',
                'email' => 'bukan-email',
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia456',
            ])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors([
                'email' => 'Format email tidak valid.',
                'password' => 'Konfirmasi password tidak cocok dengan password.',
            ]);

        $this->assertGuest();
        $this->assertDatabaseCount('users', 1);
    }

    public function test_regular_user_can_login_and_is_redirected_to_user_dashboard(): void
    {
        $user = User::factory()->create([
            'name' => 'Rina Test',
            'email' => 'rina@example.test',
            'password' => 'rahasia123',
            'role' => User::ROLE_USER,
        ]);

        $response = $this->post(route('login.submit'), [
            'email' => 'rina@example.test',
            'password' => 'rahasia123',
            'remember' => '1',
        ]);

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('success', 'Login berhasil. Selamat datang kembali, Rina Test!');
        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_is_redirected_to_admin_dashboard_after_login(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Admin Test',
            'email' => 'admin@example.test',
            'password' => 'rahasia123',
        ]);

        $response = $this->post(route('login.submit'), [
            'email' => 'admin@example.test',
            'password' => 'rahasia123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $response->assertSessionHas('success', 'Login berhasil. Selamat datang kembali, Admin Test!');
        $this->assertAuthenticatedAs($admin);
    }

    public function test_login_fails_with_wrong_credentials_or_invalid_input(): void
    {
        User::factory()->create([
            'email' => 'rina@example.test',
            'password' => 'rahasia123',
        ]);

        $this->from(route('login'))
            ->post(route('login.submit'), [
                'email' => 'rina@example.test',
                'password' => 'password-salah',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => 'Email atau password yang dimasukkan salah.']);

        $this->from(route('login'))
            ->post(route('login.submit'), [
                'email' => 'bukan-email',
                'password' => '',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email', 'password']);

        $this->assertGuest();
    }

    public function test_authenticated_users_are_redirected_away_from_guest_pages(): void
    {
        $user = User::factory()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($user)->get(route('login'))->assertRedirect(route('dashboard'));
        $this->actingAs($user)->get(route('register'))->assertRedirect(route('dashboard'));

        $this->actingAs($admin)->get(route('login'))->assertRedirect(route('admin.dashboard'));
        $this->actingAs($admin)->get(route('register'))->assertRedirect(route('admin.dashboard'));
    }

    public function test_regular_user_login_is_not_redirected_to_previously_attempted_admin_url(): void
    {
        $user = User::factory()->create([
            'email' => 'rina@example.test',
            'password' => 'rahasia123',
            'role' => User::ROLE_USER,
        ]);

        // Tamu sempat mencoba membuka halaman admin sebelum login.
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

        $this->post(route('login.submit'), [
            'email' => 'rina@example.test',
            'password' => 'rahasia123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_user_can_logout_only_via_post(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('home'))
            ->assertSessionHas('success', 'Anda telah berhasil logout.');

        $this->assertGuest();

        $this->get('/logout')->assertStatus(405);
    }
}
