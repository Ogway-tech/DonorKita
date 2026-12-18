<?php

namespace Tests\Feature;

use App\Models\Donor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DonorTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'blood_type' => 'O',
            'rhesus' => '+',
            'contact_phone' => '0812-3456-7890',
            'city' => 'Surabaya',
            'availability' => Donor::AVAILABILITY_AVAILABLE,
            'notes' => 'Bersedia donor kapan saja.',
        ], $overrides);
    }

    public function test_guest_cannot_access_donor_pages(): void
    {
        $donor = Donor::factory()->create();

        $this->get(route('donors.index'))->assertRedirect(route('login'));
        $this->get(route('donors.create'))->assertRedirect(route('login'));
        $this->get(route('donors.edit', $donor))->assertRedirect(route('login'));
        $this->post(route('donors.store'), $this->validPayload())->assertRedirect(route('login'));
        $this->put(route('donors.update', $donor), $this->validPayload())->assertRedirect(route('login'));
        $this->delete(route('donors.destroy', $donor))->assertRedirect(route('login'));

        $this->assertDatabaseCount('donors', 1);
    }

    public function test_user_can_register_only_one_donor_profile_with_server_assigned_user_id(): void
    {
        $user = User::factory()->create(['name' => 'Pendonor Baru']);
        $other = User::factory()->create();

        $this->actingAs($user)
            ->get(route('donors.create'))
            ->assertOk()
            ->assertSee('Daftar')
            ->assertSee('name="blood_type"', false)
            ->assertSee('name="rhesus"', false)
            ->assertSee('name="contact_phone"', false)
            ->assertSee('name="city"', false)
            ->assertSee('name="availability"', false);

        $response = $this->actingAs($user)->post(route('donors.store'), $this->validPayload([
            'user_id' => $other->id,
            'contact_phone' => '+62 812 3456 7890',
        ]));

        $donor = Donor::query()->firstOrFail();

        $response->assertRedirect(route('donors.index'));
        $response->assertSessionHas('success', 'Profil pendonor berhasil didaftarkan. Terima kasih telah bergabung!');

        $this->assertSame($user->id, $donor->user_id);
        $this->assertNotSame($other->id, $donor->user_id);
        $this->assertSame('O', $donor->blood_type);
        $this->assertSame('+', $donor->rhesus);
        $this->assertSame('+6281234567890', $donor->contact_phone);
        $this->assertSame('Surabaya', $donor->city);
        $this->assertSame(Donor::AVAILABILITY_AVAILABLE, $donor->availability);
        $this->assertSame('O+', $donor->blood_label);
        $this->assertSame('Bersedia Donor', $donor->availability_label);

        // Profil kedua untuk akun yang sama ditolak (403) oleh policy.
        $this->actingAs($user)->get(route('donors.create'))->assertForbidden();
        $this->actingAs($user)
            ->post(route('donors.store'), $this->validPayload(['blood_type' => 'A']))
            ->assertForbidden();

        $this->assertDatabaseCount('donors', 1);

        // Database unik per user_id juga menolak duplikasi di level SQL.
        $this->expectException(\Illuminate\Database\UniqueConstraintViolationException::class);
        DB::table('donors')->insert([
            'user_id' => $user->id,
            'blood_type' => 'B',
            'rhesus' => '+',
            'contact_phone' => '081234567890',
            'city' => 'Bandung',
            'availability' => Donor::AVAILABILITY_AVAILABLE,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_donor_store_validation_rejects_invalid_fields(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('donors.create'))
            ->post(route('donors.store'), [])
            ->assertRedirect(route('donors.create'))
            ->assertSessionHasErrors(['blood_type', 'rhesus', 'contact_phone', 'city', 'availability']);

        $this->actingAs($user)
            ->from(route('donors.create'))
            ->post(route('donors.store'), $this->validPayload([
                'blood_type' => 'Z',
                'rhesus' => 'x',
                'contact_phone' => '12345',
                'city' => str_repeat('a', 256),
                'availability' => 'mungkin',
                'notes' => str_repeat('a', 2001),
            ]))
            ->assertRedirect(route('donors.create'))
            ->assertSessionHasErrors([
                'blood_type' => 'Golongan darah tidak valid.',
                'rhesus' => 'Rhesus tidak valid.',
                'contact_phone' => 'Nomor WhatsApp harus berupa nomor seluler Indonesia yang valid (contoh: 081234567890).',
                'availability' => 'Status ketersediaan tidak valid.',
                'city',
                'notes',
            ]);

        $this->assertDatabaseCount('donors', 0);
    }

    public function test_donor_index_shows_filters_search_and_whatsapp_link(): void
    {
        $viewer = User::factory()->create(['name' => 'Pencari Pendonor']);
        $available = User::factory()->create(['name' => 'Budi Pendonor']);
        $unavailable = User::factory()->create(['name' => 'Citra Pemulihan']);

        $donorAvailable = Donor::factory()->available()->create([
            'user_id' => $available->id,
            'blood_type' => 'O',
            'rhesus' => '+',
            'contact_phone' => '081234567890',
            'city' => 'Surabaya',
        ]);
        $donorUnavailable = Donor::factory()->unavailable()->create([
            'user_id' => $unavailable->id,
            'blood_type' => 'A',
            'rhesus' => '-',
            'contact_phone' => '081298765432',
            'city' => 'Bandung',
        ]);

        $response = $this->actingAs($viewer)->get(route('donors.index'));

        $response->assertOk();
        $response->assertSee('Pendonor Darah');
        $response->assertSee('Budi Pendonor');
        $response->assertSee('Citra Pemulihan');
        $response->assertSee('Surabaya');
        $response->assertSee('Bandung');
        $response->assertSee('O+');
        $response->assertSee('A-');
        $response->assertSee('Bersedia Donor');
        $response->assertSee('Tidak Bersedia');
        $response->assertSee('Hubungi via WhatsApp');
        $response->assertSee('Daftar Sebagai Pendonor');

        $expectedUrl = 'https://wa.me/6281234567890?text='.rawurlencode(
            'Halo Budi Pendonor, saya melihat profil pendonor Anda di DonorKita. Apakah Anda bersedia untuk donor darah?'
        );
        $response->assertSee($expectedUrl, false);

        // Hanya pemilik yang melihat tombol edit/hapus pada kartu pendonornya.
        $response->assertDontSee(route('donors.edit', $donorAvailable), false);
        $response->assertDontSee(route('donors.destroy', $donorAvailable), false);

        $ownerResponse = $this->actingAs($available)->get(route('donors.index'));
        $ownerResponse->assertOk();
        $ownerResponse->assertSee('Profil Pendonor Saya');
        $ownerResponse->assertSee(route('donors.edit', $donorAvailable), false);
        $ownerResponse->assertSee(route('donors.destroy', $donorAvailable), false);
        $ownerResponse->assertSee('name="_method" value="DELETE"', false);
        $ownerResponse->assertDontSee(route('donors.edit', $donorUnavailable), false);

        // Pendonor tersedia ditampilkan lebih dahulu.
        $this->assertSame(
            [$donorAvailable->id, $donorUnavailable->id],
            $response->viewData('donors')->pluck('id')->all()
        );

        $filtered = $this->actingAs($viewer)->get(route('donors.index', [
            'q' => 'Budi',
            'blood_type' => 'O',
            'rhesus' => '+',
            'availability' => 'available',
        ]));
        $filtered->assertOk();
        $filtered->assertSee('Budi Pendonor');
        $filtered->assertDontSee('Citra Pemulihan');
        $this->assertSame([$donorAvailable->id], $filtered->viewData('donors')->pluck('id')->all());
    }

    public function test_only_owner_or_admin_can_update_or_delete_donor_profile(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $admin = User::factory()->admin()->create();

        $donor = Donor::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($other)->get(route('donors.edit', $donor))->assertForbidden();
        $this->actingAs($other)
            ->put(route('donors.update', $donor), $this->validPayload(['city' => 'Diretas']))
            ->assertForbidden();
        $this->actingAs($other)->delete(route('donors.destroy', $donor))->assertForbidden();

        $this->assertSame($donor->city, $donor->fresh()->city);
        $this->assertDatabaseHas('donors', ['id' => $donor->id]);

        $this->actingAs($owner)
            ->get(route('donors.edit', $donor))
            ->assertOk()
            ->assertSee('name="_method" value="PUT"', false);

        $this->actingAs($owner)
            ->put(route('donors.update', $donor), $this->validPayload([
                'blood_type' => 'AB',
                'rhesus' => '-',
                'contact_phone' => '0813 1111 2222',
                'city' => 'Yogyakarta',
                'availability' => Donor::AVAILABILITY_UNAVAILABLE,
                'notes' => 'Sedang pemulihan.',
            ]))
            ->assertRedirect(route('donors.index'))
            ->assertSessionHas('success', 'Profil pendonor berhasil diperbarui.');

        $donor->refresh();
        $this->assertSame('AB', $donor->blood_type);
        $this->assertSame('-', $donor->rhesus);
        $this->assertSame('081311112222', $donor->contact_phone);
        $this->assertSame('Yogyakarta', $donor->city);
        $this->assertSame(Donor::AVAILABILITY_UNAVAILABLE, $donor->availability);
        $this->assertSame($owner->id, $donor->user_id);

        // Admin juga boleh mengelola profil pendonor pengguna lain.
        $this->actingAs($admin)
            ->put(route('donors.update', $donor), $this->validPayload(['city' => 'Semarang']))
            ->assertRedirect(route('donors.index'));
        $this->assertSame('Semarang', $donor->fresh()->city);

        $this->actingAs($owner)
            ->delete(route('donors.destroy', $donor))
            ->assertRedirect(route('donors.index'))
            ->assertSessionHas('success', 'Profil pendonor berhasil dihapus.');

        $this->assertDatabaseMissing('donors', ['id' => $donor->id]);
    }

    public function test_admin_can_manage_donors_and_regular_user_gets_forbidden(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();
        $owner = User::factory()->create(['name' => 'Pendonor Dikelola']);

        $donor = Donor::factory()->available()->create([
            'user_id' => $owner->id,
            'blood_type' => 'B',
            'rhesus' => '+',
            'contact_phone' => '081211112222',
            'city' => 'Malang',
        ]);

        $adminRoutes = [
            route('admin.donors.index'),
            route('admin.donors.edit', $donor),
        ];

        foreach ($adminRoutes as $url) {
            $this->actingAs($user)->get($url)->assertForbidden();
        }

        $this->actingAs($user)
            ->put(route('admin.donors.update', $donor), $this->validPayload())
            ->assertForbidden();
        $this->actingAs($user)
            ->delete(route('admin.donors.destroy', $donor))
            ->assertForbidden();

        $response = $this->actingAs($admin)->get(route('admin.donors.index'));

        $response->assertOk();
        $response->assertSee('Kelola Pendonor');
        $response->assertSee('Pendonor Dikelola');
        $response->assertSee('Malang');
        $response->assertSee('B+');
        $response->assertSee(route('admin.donors.edit', $donor), false);
        $response->assertSee(route('admin.donors.destroy', $donor), false);

        $this->assertSame([
            'total_donors' => 1,
            'available_donors' => 1,
            'unavailable_donors' => 0,
        ], $response->viewData('stats'));

        $filtered = $this->actingAs($admin)->get(route('admin.donors.index', [
            'q' => 'Dikelola',
            'availability' => 'available',
        ]));
        $filtered->assertOk();
        $filtered->assertSee('Pendonor Dikelola');
        $this->assertSame([$donor->id], $filtered->viewData('donors')->pluck('id')->all());

        $empty = $this->actingAs($admin)->get(route('admin.donors.index', ['q' => 'Tidak-Ada']));
        $empty->assertOk();
        $empty->assertDontSee('Pendonor Dikelola');
        $this->assertSame(0, $empty->viewData('donors')->total());

        $this->actingAs($admin)
            ->get(route('admin.donors.edit', $donor))
            ->assertOk()
            ->assertSee('Edit Data Pendonor')
            ->assertSee('Pendonor Dikelola')
            ->assertSee('Malang');

        $this->actingAs($admin)
            ->put(route('admin.donors.update', $donor), $this->validPayload([
                'blood_type' => 'A',
                'rhesus' => '-',
                'contact_phone' => '0813 9999 0000',
                'city' => 'Surabaya',
                'availability' => Donor::AVAILABILITY_UNAVAILABLE,
                'notes' => 'Diperbarui admin.',
            ]))
            ->assertRedirect(route('admin.donors.index'))
            ->assertSessionHas('success', 'Data pendonor berhasil diperbarui.');

        $donor->refresh();
        $this->assertSame('A', $donor->blood_type);
        $this->assertSame('-', $donor->rhesus);
        $this->assertSame('081399990000', $donor->contact_phone);
        $this->assertSame('Surabaya', $donor->city);
        $this->assertSame(Donor::AVAILABILITY_UNAVAILABLE, $donor->availability);
        $this->assertSame($owner->id, $donor->user_id);

        $this->actingAs($admin)
            ->delete(route('admin.donors.destroy', $donor))
            ->assertRedirect(route('admin.donors.index'))
            ->assertSessionHas('success', 'Data pendonor berhasil dihapus.');

        $this->assertDatabaseMissing('donors', ['id' => $donor->id]);

        // Profil pendonor ikut terhapus otomatis saat akun pemiliknya dihapus.
        $cascadeDonor = Donor::factory()->create(['user_id' => $owner->id]);
        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $owner))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success', 'Akun Pendonor Dikelola berhasil dihapus.');
        $this->assertDatabaseMissing('donors', ['id' => $cascadeDonor->id]);
        $this->assertDatabaseMissing('users', ['id' => $owner->id]);
    }
}
