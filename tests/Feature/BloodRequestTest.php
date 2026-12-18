<?php

namespace Tests\Feature;

use App\Models\BloodRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BloodRequestTest extends TestCase
{
    use RefreshDatabase;

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'patient_name' => 'Siti Aminah',
            'blood_type' => 'O',
            'rhesus' => '+',
            'bags_needed' => 3,
            'hospital_name' => 'RSUD Dr. Soetomo',
            'hospital_address' => 'Jl. Mayjen Prof. Dr. Moestopo No. 6-8, Surabaya',
            'deadline' => now()->addDays(2)->format('Y-m-d\TH:i'),
            'urgency' => BloodRequest::URGENCY_URGENT,
            'contact_name' => 'Budi Santoso',
            'contact_phone' => '0812-3456-7890',
            'notes' => 'Mohon segera menghubungi keluarga pasien.',
        ], $overrides);
    }

    private function makeRequest(User $owner, array $overrides = []): BloodRequest
    {
        return BloodRequest::factory()->create(array_merge([
            'user_id' => $owner->id,
            'deadline' => now()->addDays(2),
            'status' => BloodRequest::STATUS_NEEDED,
            'urgency' => BloodRequest::URGENCY_NORMAL,
        ], $overrides));
    }

    public function test_request_index_paginates_ten_items_and_keeps_query_string(): void
    {
        $viewer = User::factory()->create();

        BloodRequest::factory()->count(12)->create([
            'deadline' => now()->addDays(3),
            'status' => BloodRequest::STATUS_NEEDED,
            'urgency' => BloodRequest::URGENCY_URGENT,
        ]);

        $response = $this->actingAs($viewer)->get(route('blood-requests.index'));

        $response->assertOk();
        $response->assertSee('Permintaan Darah');
        $response->assertSee('Mendesak');

        $requests = $response->viewData('requests');
        $this->assertSame(12, $requests->total());
        $this->assertCount(10, $requests->items());
        $this->assertTrue($requests->hasMorePages());

        $filtered = $this->actingAs($viewer)->get(route('blood-requests.index', [
            'urgency' => 'urgent',
            'sort' => 'deadline',
        ]));

        $filtered->assertOk();
        $filteredRequests = $filtered->viewData('requests');
        $this->assertSame(12, $filteredRequests->total());
        $this->assertStringContainsString('urgency=urgent', $filteredRequests->url(2));
        $this->assertStringContainsString('sort=deadline', $filteredRequests->url(2));

        $pageTwo = $this->actingAs($viewer)->get(route('blood-requests.index', [
            'urgency' => 'urgent',
            'sort' => 'deadline',
            'page' => 2,
        ]));

        $pageTwo->assertOk();
        $this->assertCount(2, $pageTwo->viewData('requests')->items());
    }

    public function test_request_index_supports_search_filter_and_deadline_sort(): void
    {
        $viewer = User::factory()->create();

        $r1 = $this->makeRequest($viewer, [
            'patient_name' => 'Andi Wijaya',
            'blood_type' => 'O',
            'rhesus' => '+',
            'hospital_name' => 'RS Harapan Sehat',
            'urgency' => BloodRequest::URGENCY_NORMAL,
            'deadline' => now()->addDays(6),
        ]);
        $r2 = $this->makeRequest($viewer, [
            'patient_name' => 'Budi Santoso',
            'blood_type' => 'A',
            'rhesus' => '-',
            'hospital_name' => 'RS Melati',
            'urgency' => BloodRequest::URGENCY_URGENT,
            'deadline' => now()->addDays(2),
        ]);
        $r3 = $this->makeRequest($viewer, [
            'patient_name' => 'Citra Dewi',
            'blood_type' => 'O',
            'rhesus' => '+',
            'hospital_name' => 'RS Harapan Sehat',
            'urgency' => BloodRequest::URGENCY_URGENT,
            'deadline' => now()->addDays(4),
        ]);
        $r4 = $this->makeRequest($viewer, [
            'patient_name' => 'Dedi Kurnia',
            'blood_type' => 'B',
            'rhesus' => '+',
            'hospital_name' => 'RS Melati',
            'urgency' => BloodRequest::URGENCY_NORMAL,
            'status' => BloodRequest::STATUS_FULFILLED,
            'deadline' => now()->addDays(7),
        ]);
        $r5 = $this->makeRequest($viewer, [
            'patient_name' => 'Eka Putri',
            'blood_type' => 'O',
            'rhesus' => '+',
            'hospital_name' => 'RS Melati',
            'urgency' => BloodRequest::URGENCY_URGENT,
            'status' => BloodRequest::STATUS_NEEDED,
            'deadline' => now()->subDays(2),
        ]);

        $searchByPatient = $this->actingAs($viewer)->get(route('blood-requests.index', ['q' => 'Andi']));
        $searchByPatient->assertOk()->assertSee('Andi Wijaya')->assertDontSee('Budi Santoso')->assertDontSee('Citra Dewi');
        $this->assertSame([$r1->id], $searchByPatient->viewData('requests')->pluck('id')->all());

        $searchByHospital = $this->actingAs($viewer)->get(route('blood-requests.index', ['q' => 'Harapan']));
        $searchByHospital->assertOk();
        $this->assertEqualsCanonicalizing(
            [$r1->id, $r3->id],
            $searchByHospital->viewData('requests')->pluck('id')->all()
        );

        $neededOPlus = $this->actingAs($viewer)->get(route('blood-requests.index', [
            'blood_type' => 'O',
            'rhesus' => '+',
            'status' => 'needed',
        ]));
        $neededOPlus->assertOk();
        $this->assertEqualsCanonicalizing(
            [$r1->id, $r3->id],
            $neededOPlus->viewData('requests')->pluck('id')->all()
        );

        $fulfilled = $this->actingAs($viewer)->get(route('blood-requests.index', ['status' => 'fulfilled']));
        $fulfilled->assertOk();
        $this->assertSame([$r4->id], $fulfilled->viewData('requests')->pluck('id')->all());

        $expired = $this->actingAs($viewer)->get(route('blood-requests.index', ['status' => 'expired']));
        $expired->assertOk();
        $this->assertSame([$r5->id], $expired->viewData('requests')->pluck('id')->all());

        $hospital = $this->actingAs($viewer)->get(route('blood-requests.index', ['hospital' => 'RS Melati']));
        $hospital->assertOk();
        $this->assertEqualsCanonicalizing(
            [$r2->id, $r4->id, $r5->id],
            $hospital->viewData('requests')->pluck('id')->all()
        );

        $urgent = $this->actingAs($viewer)->get(route('blood-requests.index', ['urgency' => 'urgent']));
        $urgent->assertOk();
        $this->assertEqualsCanonicalizing(
            [$r2->id, $r3->id, $r5->id],
            $urgent->viewData('requests')->pluck('id')->all()
        );

        $sorted = $this->actingAs($viewer)->get(route('blood-requests.index', ['sort' => 'deadline']));
        $sorted->assertOk();
        $this->assertSame(
            [$r5->id, $r2->id, $r3->id, $r1->id, $r4->id],
            $sorted->viewData('requests')->pluck('id')->all()
        );
    }

    public function test_authenticated_user_can_view_detail_with_contact_and_whatsapp_link(): void
    {
        $owner = User::factory()->create(['name' => 'Pemilik Permintaan']);
        $viewer = User::factory()->create();
        $bloodRequest = $this->makeRequest($owner, [
            'patient_name' => 'Pasien Detail',
            'blood_type' => 'AB',
            'rhesus' => '-',
            'bags_needed' => 4,
            'hospital_name' => 'RSUP Dr. Kariadi',
            'hospital_address' => 'Jl. Dr. Sutomo No. 16, Semarang',
            'deadline' => now()->addDays(3),
            'urgency' => BloodRequest::URGENCY_URGENT,
            'contact_name' => 'Budi Santoso',
            'contact_phone' => '081234567890',
            'notes' => 'Catatan penting untuk pendonor.',
            'status' => BloodRequest::STATUS_NEEDED,
        ]);

        $expectedWhatsappUrl = 'https://wa.me/6281234567890?text='.rawurlencode(
            'Halo Budi Santoso, saya melihat permintaan darah untuk pasien Pasien Detail di RSUP Dr. Kariadi melalui DonorKita. Saya ingin membantu.'
        );

        $response = $this->actingAs($viewer)->get(route('blood-requests.show', $bloodRequest));

        $response->assertOk();
        $response->assertSee('Pasien Detail');
        $response->assertSee('AB-');
        $response->assertSee('4 kantong darah');
        $response->assertSee('RSUP Dr. Kariadi');
        $response->assertSee('Jl. Dr. Sutomo No. 16, Semarang');
        $response->assertSee('Mendesak');
        $response->assertSee('Catatan penting untuk pendonor.');
        $response->assertSee('Kontak Pemohon');
        $response->assertSee('Budi Santoso');
        $response->assertSee('081234567890');
        $response->assertSee('Pemilik Permintaan');
        $response->assertSee('Hubungi via WhatsApp');
        $response->assertSee($expectedWhatsappUrl, false);

        // Bukan pemilik dan bukan admin: tidak ada tombol edit/hapus.
        $response->assertDontSee(route('blood-requests.edit', $bloodRequest), false);
        $response->assertDontSee(route('blood-requests.destroy', $bloodRequest), false);

        $ownerResponse = $this->actingAs($owner)->get(route('blood-requests.show', $bloodRequest));
        $ownerResponse->assertOk();
        $ownerResponse->assertSee(route('blood-requests.edit', $bloodRequest), false);
        $ownerResponse->assertSee(route('blood-requests.destroy', $bloodRequest), false);
        $ownerResponse->assertSee('name="_method" value="DELETE"', false);
    }

    public function test_user_can_create_request_with_server_assigned_owner_and_initial_status(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($owner)
            ->get(route('blood-requests.create'))
            ->assertOk()
            ->assertSee('Tambah Permintaan Darah')
            ->assertSee('name="patient_name"', false)
            ->assertSee('name="contact_phone"', false);

        $response = $this->actingAs($owner)->post(route('blood-requests.store'), $this->validPayload([
            'user_id' => $other->id,
            'status' => BloodRequest::STATUS_FULFILLED,
        ]));

        $bloodRequest = BloodRequest::query()->firstOrFail();

        $response->assertRedirect(route('blood-requests.show', $bloodRequest));
        $response->assertSessionHas('success', 'Permintaan darah berhasil ditambahkan.');

        $this->assertDatabaseHas('blood_requests', [
            'id' => $bloodRequest->id,
            'user_id' => $owner->id,
            'patient_name' => 'Siti Aminah',
            'blood_type' => 'O',
            'rhesus' => '+',
            'bags_needed' => 3,
            'hospital_name' => 'RSUD Dr. Soetomo',
            'contact_phone' => '081234567890',
            'urgency' => BloodRequest::URGENCY_URGENT,
            'status' => BloodRequest::STATUS_NEEDED,
        ]);

        $this->assertNotSame($other->id, $bloodRequest->user_id);
    }

    public function test_store_validation_rejects_invalid_fields(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('blood-requests.create'))
            ->post(route('blood-requests.store'), [])
            ->assertRedirect(route('blood-requests.create'))
            ->assertSessionHasErrors([
                'patient_name',
                'blood_type',
                'rhesus',
                'bags_needed',
                'hospital_name',
                'deadline',
                'urgency',
                'contact_name',
                'contact_phone',
            ]);

        $this->actingAs($user)
            ->from(route('blood-requests.create'))
            ->post(route('blood-requests.store'), $this->validPayload([
                'blood_type' => 'C',
                'rhesus' => 'x',
                'bags_needed' => 0,
                'deadline' => now()->subDay()->format('Y-m-d\TH:i'),
                'urgency' => 'low',
                'contact_phone' => '12345',
                'hospital_address' => str_repeat('a', 501),
                'notes' => str_repeat('a', 2001),
            ]))
            ->assertRedirect(route('blood-requests.create'))
            ->assertSessionHasErrors([
                'blood_type',
                'rhesus',
                'bags_needed' => 'Jumlah kantong darah minimal 1 kantong.',
                'deadline' => 'Batas waktu harus setelah waktu sekarang.',
                'urgency',
                'contact_phone',
                'hospital_address',
                'notes',
            ]);

        $this->actingAs($user)
            ->from(route('blood-requests.create'))
            ->post(route('blood-requests.store'), $this->validPayload([
                'bags_needed' => 101,
            ]))
            ->assertSessionHasErrors([
                'bags_needed' => 'Jumlah kantong darah maksimal 100 kantong.',
            ]);

        $this->assertDatabaseCount('blood_requests', 0);
    }

    public function test_owner_can_update_request_without_changing_owner(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $bloodRequest = $this->makeRequest($owner, [
            'patient_name' => 'Pasien Lama',
            'hospital_name' => 'RS Lama',
            'contact_phone' => '081111111111',
        ]);

        $this->actingAs($owner)
            ->get(route('blood-requests.edit', $bloodRequest))
            ->assertOk()
            ->assertSee('Edit Permintaan Darah')
            ->assertSee('Pasien Lama')
            ->assertSee('name="_method" value="PUT"', false);

        $response = $this->actingAs($owner)->put(route('blood-requests.update', $bloodRequest), $this->validPayload([
            'patient_name' => 'Pasien Baru',
            'blood_type' => 'B',
            'rhesus' => '-',
            'bags_needed' => 5,
            'hospital_name' => 'RS Baru',
            'urgency' => BloodRequest::URGENCY_NORMAL,
            'contact_name' => 'Kontak Baru',
            'contact_phone' => '+62 812 9999 8888',
            'notes' => null,
            'status' => BloodRequest::STATUS_FULFILLED,
            'user_id' => $other->id,
        ]));

        $response->assertRedirect(route('blood-requests.show', $bloodRequest));
        $response->assertSessionHas('success', 'Permintaan darah berhasil diperbarui.');

        $bloodRequest->refresh();

        $this->assertSame($owner->id, $bloodRequest->user_id);
        $this->assertSame('Pasien Baru', $bloodRequest->patient_name);
        $this->assertSame('B', $bloodRequest->blood_type);
        $this->assertSame('-', $bloodRequest->rhesus);
        $this->assertSame(5, $bloodRequest->bags_needed);
        $this->assertSame('RS Baru', $bloodRequest->hospital_name);
        $this->assertSame('+6281299998888', $bloodRequest->contact_phone);
        $this->assertSame(BloodRequest::STATUS_FULFILLED, $bloodRequest->status);
        $this->assertNull($bloodRequest->notes);
    }

    public function test_update_validation_rejects_invalid_status_and_fields(): void
    {
        $owner = User::factory()->create();
        $bloodRequest = $this->makeRequest($owner, ['patient_name' => 'Pasien Tetap']);

        $this->actingAs($owner)
            ->from(route('blood-requests.edit', $bloodRequest))
            ->put(route('blood-requests.update', $bloodRequest), $this->validPayload([
                'patient_name' => '',
                'status' => 'expired',
                'contact_phone' => 'abc',
            ]))
            ->assertRedirect(route('blood-requests.edit', $bloodRequest))
            ->assertSessionHasErrors([
                'patient_name',
                'status' => 'Status permintaan tidak valid.',
                'contact_phone',
            ]);

        $this->assertSame('Pasien Tetap', $bloodRequest->fresh()->patient_name);
        $this->assertSame(BloodRequest::STATUS_NEEDED, $bloodRequest->fresh()->status);
    }

    public function test_other_user_cannot_edit_update_change_status_or_delete_request(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $bloodRequest = $this->makeRequest($owner, [
            'patient_name' => 'Pasien Dilindungi',
            'status' => BloodRequest::STATUS_NEEDED,
        ]);

        $this->actingAs($other)->get(route('blood-requests.edit', $bloodRequest))->assertForbidden();

        $this->actingAs($other)
            ->put(route('blood-requests.update', $bloodRequest), $this->validPayload([
                'patient_name' => 'Diretas',
                'status' => BloodRequest::STATUS_FULFILLED,
            ]))
            ->assertForbidden();

        $this->actingAs($other)
            ->patch(route('blood-requests.status', $bloodRequest), [
                'status' => BloodRequest::STATUS_FULFILLED,
            ])
            ->assertForbidden();

        $this->actingAs($other)
            ->delete(route('blood-requests.destroy', $bloodRequest))
            ->assertForbidden();

        $bloodRequest->refresh();

        $this->assertSame($owner->id, $bloodRequest->user_id);
        $this->assertSame('Pasien Dilindungi', $bloodRequest->patient_name);
        $this->assertSame(BloodRequest::STATUS_NEEDED, $bloodRequest->status);
        $this->assertDatabaseHas('blood_requests', ['id' => $bloodRequest->id]);
    }

    public function test_owner_and_admin_can_delete_request(): void
    {
        $owner = User::factory()->create();
        $admin = User::factory()->admin()->create();

        $ownRequest = $this->makeRequest($owner, ['patient_name' => 'Akan Dihapus Pemilik']);
        $otherRequest = $this->makeRequest($owner, ['patient_name' => 'Akan Dihapus Admin']);

        $this->actingAs($owner)
            ->delete(route('blood-requests.destroy', $ownRequest))
            ->assertRedirect(route('blood-requests.index'))
            ->assertSessionHas('success', 'Permintaan darah berhasil dihapus.');

        $this->assertDatabaseMissing('blood_requests', ['id' => $ownRequest->id]);

        $this->actingAs($admin)
            ->delete(route('blood-requests.destroy', $otherRequest))
            ->assertRedirect(route('blood-requests.index'))
            ->assertSessionHas('success', 'Permintaan darah berhasil dihapus.');

        $this->assertDatabaseMissing('blood_requests', ['id' => $otherRequest->id]);
    }

    public function test_my_requests_page_only_shows_authenticated_users_requests(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $this->makeRequest($user, ['patient_name' => 'Pasien Milik Saya Satu']);
        $this->makeRequest($user, ['patient_name' => 'Pasien Milik Saya Dua']);
        $this->makeRequest($other, ['patient_name' => 'Pasien Milik Orang Lain']);

        $response = $this->actingAs($user)->get(route('blood-requests.my'));

        $response->assertOk();
        $response->assertSee('Permintaan Saya');
        $response->assertSee('Pasien Milik Saya Satu');
        $response->assertSee('Pasien Milik Saya Dua');
        $response->assertDontSee('Pasien Milik Orang Lain');
        $this->assertSame(2, $response->viewData('requests')->total());
    }

    public function test_owner_can_change_status_with_validation(): void
    {
        $owner = User::factory()->create();
        $bloodRequest = $this->makeRequest($owner, ['status' => BloodRequest::STATUS_NEEDED]);

        $this->actingAs($owner)
            ->from(route('blood-requests.show', $bloodRequest))
            ->patch(route('blood-requests.status', $bloodRequest), [
                'status' => BloodRequest::STATUS_FULFILLED,
            ])
            ->assertRedirect(route('blood-requests.show', $bloodRequest))
            ->assertSessionHas('success', 'Status permintaan berhasil diubah menjadi Terpenuhi.');

        $this->assertSame(BloodRequest::STATUS_FULFILLED, $bloodRequest->fresh()->status);

        $this->actingAs($owner)
            ->from(route('blood-requests.show', $bloodRequest))
            ->patch(route('blood-requests.status', $bloodRequest), [
                'status' => BloodRequest::STATUS_NEEDED,
            ])
            ->assertRedirect(route('blood-requests.show', $bloodRequest))
            ->assertSessionHas('success', 'Status permintaan berhasil diubah menjadi Dibutuhkan.');

        $this->assertSame(BloodRequest::STATUS_NEEDED, $bloodRequest->fresh()->status);

        $this->actingAs($owner)
            ->from(route('blood-requests.show', $bloodRequest))
            ->patch(route('blood-requests.status', $bloodRequest), ['status' => 'expired'])
            ->assertRedirect(route('blood-requests.show', $bloodRequest))
            ->assertSessionHasErrors(['status' => 'Status permintaan tidak valid.']);

        $this->assertSame(BloodRequest::STATUS_NEEDED, $bloodRequest->fresh()->status);
    }

    public function test_expired_requests_are_computed_without_deleting_history(): void
    {
        $owner = User::factory()->create();

        $expired = $this->makeRequest($owner, [
            'patient_name' => 'Pasien Kedaluwarsa',
            'status' => BloodRequest::STATUS_NEEDED,
            'deadline' => now()->subDay(),
        ]);
        $active = $this->makeRequest($owner, [
            'patient_name' => 'Pasien Aktif',
            'status' => BloodRequest::STATUS_NEEDED,
            'deadline' => now()->addDay(),
        ]);
        $fulfilledPast = $this->makeRequest($owner, [
            'patient_name' => 'Pasien Terpenuhi Lampau',
            'status' => BloodRequest::STATUS_FULFILLED,
            'deadline' => now()->subDay(),
        ]);

        $this->assertTrue($expired->isExpired());
        $this->assertSame('expired', $expired->effective_status);
        $this->assertSame('Kedaluwarsa', $expired->effective_status_label);

        $this->assertFalse($active->isExpired());
        $this->assertSame('needed', $active->effective_status);
        $this->assertSame('Dibutuhkan', $active->effective_status_label);

        $this->assertFalse($fulfilledPast->isExpired());
        $this->assertSame('fulfilled', $fulfilledPast->effective_status);
        $this->assertSame('Terpenuhi', $fulfilledPast->effective_status_label);

        $this->assertSame([$active->id], BloodRequest::active()->pluck('id')->all());
        $this->assertSame([$fulfilledPast->id], BloodRequest::fulfilled()->pluck('id')->all());
        $this->assertSame([$expired->id], BloodRequest::expired()->pluck('id')->all());

        $this->actingAs($owner)
            ->get(route('blood-requests.show', $expired))
            ->assertOk()
            ->assertSee('Kedaluwarsa')
            ->assertSee('Sudah melewati batas waktu');

        $expiredList = $this->actingAs($owner)->get(route('blood-requests.index', ['status' => 'expired']));
        $expiredList->assertOk();
        $this->assertSame([$expired->id], $expiredList->viewData('requests')->pluck('id')->all());

        $this->assertDatabaseHas('blood_requests', ['id' => $expired->id, 'status' => BloodRequest::STATUS_NEEDED]);
    }
}
