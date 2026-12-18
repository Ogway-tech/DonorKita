<?php

namespace Tests\Feature;

use App\Models\BloodRequest;
use App\Models\Donor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'patient_name' => 'Pasien Admin',
            'blood_type' => 'AB',
            'rhesus' => '+',
            'bags_needed' => 2,
            'hospital_name' => 'RSUP Dr. Sardjito',
            'hospital_address' => 'Jl. Kesehatan No. 1, Sleman, Yogyakarta',
            'deadline' => now()->addDays(2)->format('Y-m-d\TH:i'),
            'urgency' => BloodRequest::URGENCY_NORMAL,
            'contact_name' => 'Kontak Admin',
            'contact_phone' => '0812 7777 8888',
            'notes' => 'Dibuat oleh administrator.',
        ], $overrides);
    }

    public function test_admin_can_login_and_is_redirected_to_admin_dashboard(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Admin Utama',
            'email' => 'admin.utama@example.test',
            'password' => 'Admin12345',
        ]);

        $user = User::factory()->create();

        // Halaman login dapat diakses publik dan tetap menampilkan form email/password.
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false);

        // Kredensial salah ditolak untuk akun admin maupun pengguna biasa.
        $this->from(route('login'))
            ->post(route('login.submit'), [
                'email' => $admin->email,
                'password' => 'salah-total',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => 'Email atau password yang dimasukkan salah.']);
        $this->assertGuest();

        // Login admin diarahkan ke dashboard admin, bukan dashboard user.
        $response = $this->post(route('login.submit'), [
            'email' => 'admin.utama@example.test',
            'password' => 'Admin12345',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $response->assertSessionHas('success', 'Login berhasil. Selamat datang kembali, Admin Utama!');
        $this->assertAuthenticatedAs($admin);

        $dashboard = $this->get(route('admin.dashboard'));
        $dashboard->assertOk();
        $dashboard->assertSee('Dashboard Admin');
        $dashboard->assertSee('Halo, Admin Utama!');
        $dashboard->assertSee('Kelola Permintaan Darah');
        $dashboard->assertSee('Kelola Pengguna');
        $dashboard->assertSee('Kelola Pendonor');

        // Admin juga tidak diarahkan ke halaman guest ketika sudah login.
        $this->get(route('login'))->assertRedirect(route('admin.dashboard'));

        // Logout via POST.
        $this->post(route('logout'))
            ->assertRedirect(route('home'))
            ->assertSessionHas('success', 'Anda telah berhasil logout.');
        $this->assertGuest();

        // Pengguna biasa tetap diarahkan ke dashboard user.
        $this->post(route('login.submit'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_regular_user_gets_403_on_all_admin_area_routes(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $bloodRequest = BloodRequest::factory()->create([
            'user_id' => $other->id,
            'deadline' => now()->addDays(2),
            'status' => BloodRequest::STATUS_NEEDED,
        ]);
        $donor = Donor::factory()->create(['user_id' => $other->id]);

        $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.blood-requests.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.blood-requests.create'))->assertForbidden();
        $this->actingAs($user)->post(route('admin.blood-requests.store'), $this->validPayload())->assertForbidden();
        $this->actingAs($user)->get(route('admin.blood-requests.show', $bloodRequest))->assertForbidden();
        $this->actingAs($user)->get(route('admin.blood-requests.edit', $bloodRequest))->assertForbidden();
        $this->actingAs($user)->put(route('admin.blood-requests.update', $bloodRequest), $this->validPayload(['status' => 'fulfilled']))->assertForbidden();
        $this->actingAs($user)->patch(route('admin.blood-requests.status', $bloodRequest), ['status' => 'fulfilled'])->assertForbidden();
        $this->actingAs($user)->delete(route('admin.blood-requests.destroy', $bloodRequest))->assertForbidden();

        $this->actingAs($user)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($user)->delete(route('admin.users.destroy', $other))->assertForbidden();

        $this->actingAs($user)->get(route('admin.donors.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.donors.edit', $donor))->assertForbidden();
        $this->actingAs($user)->put(route('admin.donors.update', $donor), [
            'blood_type' => 'A',
            'rhesus' => '+',
            'contact_phone' => '081234567890',
            'city' => 'Bandung',
            'availability' => Donor::AVAILABILITY_AVAILABLE,
        ])->assertForbidden();
        $this->actingAs($user)->delete(route('admin.donors.destroy', $donor))->assertForbidden();

        $this->assertDatabaseHas('blood_requests', ['id' => $bloodRequest->id, 'status' => BloodRequest::STATUS_NEEDED]);
        $this->assertDatabaseHas('donors', ['id' => $donor->id]);
        $this->assertDatabaseHas('users', ['id' => $other->id]);
    }

    public function test_admin_can_create_update_change_status_and_delete_any_blood_request(): void
    {
        $admin = User::factory()->admin()->create();
        $owner = User::factory()->create(['name' => 'Pemilik Asli']);
        $otherRequest = BloodRequest::factory()->create([
            'user_id' => $owner->id,
            'patient_name' => 'Pasien Milik Orang Lain',
            'hospital_name' => 'RS Hasan Sadikin',
            'deadline' => now()->addDays(2),
            'status' => BloodRequest::STATUS_NEEDED,
        ]);

        $index = $this->actingAs($admin)->get(route('admin.blood-requests.index'));
        $index->assertOk();
        $index->assertSee('Kelola Permintaan Darah');
        $index->assertSee('Pasien Milik Orang Lain');
        $index->assertSee('Pemilik Asli');

        $filtered = $this->actingAs($admin)->get(route('admin.blood-requests.index', [
            'q' => 'Orang Lain',
            'status' => 'needed',
        ]));
        $filtered->assertOk();
        $this->assertSame([$otherRequest->id], $filtered->viewData('requests')->pluck('id')->all());

        $this->actingAs($admin)
            ->get(route('admin.blood-requests.create'))
            ->assertOk()
            ->assertSee('Tambah Permintaan Darah')
            ->assertSee('name="patient_name"', false);

        $store = $this->actingAs($admin)->post(route('admin.blood-requests.store'), $this->validPayload([
            'user_id' => $owner->id,
            'status' => BloodRequest::STATUS_FULFILLED,
        ]));

        $created = BloodRequest::query()->where('patient_name', 'Pasien Admin')->firstOrFail();

        $store->assertRedirect(route('admin.blood-requests.show', $created));
        $store->assertSessionHas('success', 'Permintaan darah berhasil ditambahkan.');
        $this->assertSame($admin->id, $created->user_id);
        $this->assertSame(BloodRequest::STATUS_NEEDED, $created->status);
        $this->assertSame('081277778888', $created->contact_phone);

        $show = $this->actingAs($admin)->get(route('admin.blood-requests.show', $created));
        $show->assertOk();
        $show->assertSee('Detail Permintaan Darah');
        $show->assertSee('Pasien Admin');
        $show->assertSee('Kontak Admin');
        $show->assertSee('081277778888');
        $show->assertSee(route('admin.blood-requests.edit', $created), false);
        $show->assertSee(route('admin.blood-requests.destroy', $created), false);

        $this->actingAs($admin)
            ->get(route('admin.blood-requests.edit', $otherRequest))
            ->assertOk()
            ->assertSee('Edit Permintaan Darah')
            ->assertSee('Pasien Milik Orang Lain')
            ->assertSee('Pemilik Asli')
            ->assertSee('name="_method" value="PUT"', false)
            ->assertSee('name="status"', false);

        $update = $this->actingAs($admin)->put(route('admin.blood-requests.update', $otherRequest), $this->validPayload([
            'patient_name' => 'Pasien Diperbarui Admin',
            'status' => BloodRequest::STATUS_FULFILLED,
            'urgency' => BloodRequest::URGENCY_URGENT,
        ]));

        $update->assertRedirect(route('admin.blood-requests.show', $otherRequest));
        $update->assertSessionHas('success', 'Permintaan darah berhasil diperbarui.');

        $otherRequest->refresh();
        $this->assertSame('Pasien Diperbarui Admin', $otherRequest->patient_name);
        $this->assertSame(BloodRequest::STATUS_FULFILLED, $otherRequest->status);
        $this->assertSame(BloodRequest::URGENCY_URGENT, $otherRequest->urgency);
        $this->assertSame($owner->id, $otherRequest->user_id);

        $this->actingAs($admin)
            ->from(route('admin.blood-requests.show', $otherRequest))
            ->patch(route('admin.blood-requests.status', $otherRequest), [
                'status' => BloodRequest::STATUS_NEEDED,
            ])
            ->assertRedirect(route('admin.blood-requests.show', $otherRequest))
            ->assertSessionHas('success', 'Status permintaan berhasil diubah menjadi Dibutuhkan.');

        $this->assertSame(BloodRequest::STATUS_NEEDED, $otherRequest->fresh()->status);

        $this->actingAs($admin)
            ->from(route('admin.blood-requests.show', $otherRequest))
            ->patch(route('admin.blood-requests.status', $otherRequest), ['status' => 'invalid'])
            ->assertRedirect(route('admin.blood-requests.show', $otherRequest))
            ->assertSessionHasErrors(['status' => 'Status permintaan tidak valid.']);

        $this->actingAs($admin)
            ->delete(route('admin.blood-requests.destroy', $otherRequest))
            ->assertRedirect(route('admin.blood-requests.index'))
            ->assertSessionHas('success', 'Permintaan darah berhasil dihapus.');

        $this->assertDatabaseMissing('blood_requests', ['id' => $otherRequest->id]);
    }

    public function test_admin_users_page_search_stats_and_delete_protections(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Admin Penjaga']);
        $otherAdmin = User::factory()->admin()->create(['name' => 'Admin Kedua']);
        $user = User::factory()->create(['name' => 'Budi Pengguna', 'email' => 'budi.user@example.test']);

        $request = BloodRequest::factory()->create(['user_id' => $user->id]);
        $donor = Donor::factory()->create(['user_id' => $user->id]);

        $index = $this->actingAs($admin)->get(route('admin.users.index'));
        $index->assertOk();
        $index->assertSee('Kelola Pengguna');
        $index->assertSee('Budi Pengguna');
        $index->assertSee('Admin Penjaga');
        $index->assertSee('Admin Kedua');

        $this->assertSame([
            'total_users' => 3,
            'admins' => 2,
            'regular_users' => 1,
        ], $index->viewData('stats'));

        // Akun sendiri dan admin lain tidak memiliki tombol hapus.
        $this->assertStringNotContainsString(
            route('admin.users.destroy', $admin),
            $index->getContent()
        );
        $this->assertStringNotContainsString(
            route('admin.users.destroy', $otherAdmin),
            $index->getContent()
        );
        $this->assertStringContainsString(
            route('admin.users.destroy', $user),
            $index->getContent()
        );

        $search = $this->actingAs($admin)->get(route('admin.users.index', ['q' => 'budi.user']));
        $search->assertOk();
        $search->assertSee('Budi Pengguna');
        $search->assertDontSee('Admin Kedua');
        $this->assertSame([$user->id], $search->viewData('users')->pluck('id')->all());

        $empty = $this->actingAs($admin)->get(route('admin.users.index', ['q' => 'tidak-ada-xyz']));
        $empty->assertOk();
        $empty->assertSee('Pengguna tidak ditemukan');
        $this->assertSame(0, $empty->viewData('users')->total());

        // Admin tidak dapat menghapus akun sendiri.
        $this->actingAs($admin)
            ->from(route('admin.users.index'))
            ->delete(route('admin.users.destroy', $admin))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        // Admin tidak dapat menghapus admin lain dari halaman kelola pengguna.
        $this->actingAs($admin)
            ->from(route('admin.users.index'))
            ->delete(route('admin.users.destroy', $otherAdmin))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('error', 'Akun administrator tidak dapat dihapus melalui halaman ini.');
        $this->assertDatabaseHas('users', ['id' => $otherAdmin->id]);

        // Menghapus pengguna biasa juga menghapus permintaan dan profil pendonornya (cascade).
        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $user))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success', 'Akun Budi Pengguna berhasil dihapus.');

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
        $this->assertDatabaseMissing('blood_requests', ['id' => $request->id]);
        $this->assertDatabaseMissing('donors', ['id' => $donor->id]);
    }

    public function test_admin_dashboard_shows_latest_urgent_requests_and_newest_users(): void
    {
        $admin = User::factory()->admin()->create();
        $owner = User::factory()->create(['name' => 'Pemohon Terbaru']);

        BloodRequest::factory()->urgent()->create([
            'user_id' => $owner->id,
            'patient_name' => 'Pasien Mendesak Dashboard',
            'hospital_name' => 'RSUD Dr. Soetomo',
            'deadline' => now()->addDay(),
            'status' => BloodRequest::STATUS_NEEDED,
        ]);
        BloodRequest::factory()->fulfilled()->create([
            'user_id' => $owner->id,
            'patient_name' => 'Pasien Terpenuhi Dashboard',
            'deadline' => now()->addDays(3),
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('Permintaan Darah Terbaru');
        $response->assertSee('Mendesak Aktif');
        $response->assertSee('Pengguna Terbaru');
        $response->assertSee('Pasien Mendesak Dashboard');
        $response->assertSee('Pasien Terpenuhi Dashboard');
        $response->assertSee('Pemohon Terbaru');

        $this->assertCount(2, $response->viewData('latestRequests'));
        $this->assertCount(1, $response->viewData('urgentRequests'));
        $this->assertSame('Pasien Mendesak Dashboard', $response->viewData('urgentRequests')->first()->patient_name);
        $this->assertTrue($response->viewData('latestUsers')->pluck('id')->contains($owner->id));
    }
}
