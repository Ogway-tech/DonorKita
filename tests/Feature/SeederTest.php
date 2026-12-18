<?php

namespace Tests\Feature;

use App\Models\BloodRequest;
use App\Models\Donor;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_schema_matches_required_tables_and_columns(): void
    {
        $this->assertTrue(Schema::hasTable('users'));
        $this->assertTrue(Schema::hasColumns('users', [
            'id', 'name', 'email', 'password', 'role', 'remember_token', 'created_at', 'updated_at',
        ]));

        $this->assertTrue(Schema::hasTable('blood_requests'));
        $this->assertTrue(Schema::hasColumns('blood_requests', [
            'id', 'user_id', 'patient_name', 'blood_type', 'rhesus', 'bags_needed',
            'hospital_name', 'hospital_address', 'deadline', 'urgency', 'contact_name',
            'contact_phone', 'notes', 'status', 'created_at', 'updated_at',
        ]));

        $this->assertTrue(Schema::hasTable('donors'));
        $this->assertTrue(Schema::hasColumns('donors', [
            'id', 'user_id', 'blood_type', 'rhesus', 'contact_phone', 'city',
            'availability', 'notes', 'created_at', 'updated_at',
        ]));

        // Kolom role tidak boleh mass-assignable.
        $this->assertNotContains('role', (new User)->getFillable());
        // Kolom user_id pada blood_requests dan donors tidak boleh mass-assignable.
        $this->assertNotContains('user_id', (new BloodRequest)->getFillable());
        $this->assertNotContains('user_id', (new Donor)->getFillable());
    }

    public function test_database_seeder_creates_required_demo_data_with_hashed_passwords(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(1, User::query()->where('role', User::ROLE_ADMIN)->count());
        $this->assertSame(5, User::query()->where('role', User::ROLE_USER)->count());
        $this->assertSame(6, User::query()->count());

        $this->assertSame(15, BloodRequest::query()->count());
        $this->assertSame(3, BloodRequest::fulfilled()->count());
        $this->assertSame(2, BloodRequest::expired()->count());
        $this->assertSame(10, BloodRequest::active()->count());
        $this->assertSame(4, BloodRequest::active()->where('urgency', BloodRequest::URGENCY_URGENT)->count());
        $this->assertSame(6, BloodRequest::active()->where('urgency', BloodRequest::URGENCY_NORMAL)->count());

        $this->assertSame(4, Donor::query()->count());
        $this->assertSame(3, Donor::query()->where('availability', Donor::AVAILABILITY_AVAILABLE)->count());
        $this->assertSame(1, Donor::query()->where('availability', Donor::AVAILABILITY_UNAVAILABLE)->count());

        // Variasi golongan darah, rhesus, dan urgensi.
        $this->assertSame(
            ['A', 'AB', 'B', 'O'],
            BloodRequest::query()->distinct()->orderBy('blood_type')->pluck('blood_type')->all()
        );
        $this->assertSame(
            ['+', '-'],
            BloodRequest::query()->distinct()->orderBy('rhesus')->pluck('rhesus')->all()
        );
        $this->assertSame(
            [BloodRequest::URGENCY_NORMAL, BloodRequest::URGENCY_URGENT],
            BloodRequest::query()->distinct()->orderBy('urgency')->pluck('urgency')->all()
        );

        // Semua password tersimpan sebagai hash, bukan teks biasa.
        foreach (User::all() as $user) {
            $this->assertNotSame('Admin12345', $user->password);
            $this->assertNotSame('password', $user->password);
            $this->assertTrue(Hash::isHashed($user->password));
        }

        $admin = User::query()->where('email', 'admin@donorkita.test')->firstOrFail();
        $this->assertSame(User::ROLE_ADMIN, $admin->role);
        $this->assertTrue(Hash::check('Admin12345', $admin->password));

        for ($i = 1; $i <= 5; $i++) {
            $user = User::query()->where('email', "user{$i}@donorkita.test")->firstOrFail();
            $this->assertSame(User::ROLE_USER, $user->role);
            $this->assertTrue(Hash::check('password', $user->password));
        }

        // Setiap akun maksimal memiliki satu profil pendonor.
        $this->assertSame(
            Donor::query()->count(),
            Donor::query()->distinct()->count('user_id')
        );

        // Admin demo dapat login dan diarahkan ke dashboard admin.
        $this->post(route('login.submit'), [
            'email' => 'admin@donorkita.test',
            'password' => 'Admin12345',
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        $this->post(route('logout'))->assertRedirect(route('home'));

        // User demo dapat login dan diarahkan ke dashboard user.
        $this->post(route('login.submit'), [
            'email' => 'user1@donorkita.test',
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));
    }

    public function test_running_seeder_twice_does_not_duplicate_data(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(6, User::query()->count());
        $this->assertSame(15, BloodRequest::query()->count());
        $this->assertSame(4, Donor::query()->count());
    }

    public function test_admin_dashboard_reflects_seeded_stats(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('Dashboard Admin');

        $this->assertSame([
            'total_users' => 6,
            'total_requests' => 15,
            'active_requests' => 10,
            'fulfilled_requests' => 3,
            'expired_requests' => 2,
            'urgent_requests' => 4,
            'total_donors' => 4,
            'available_donors' => 3,
        ], $response->viewData('stats'));

        $user = User::query()->where('email', 'user1@donorkita.test')->firstOrFail();

        $userDashboard = $this->actingAs($user)->get(route('dashboard'));
        $userDashboard->assertOk();
        $userStats = $userDashboard->viewData('stats');
        $this->assertSame(10, $userStats['active_requests']);
        $this->assertSame(3, $userStats['fulfilled_requests']);
        $this->assertSame($user->bloodRequests()->count(), $userStats['my_requests']);
        $this->assertSame($user->bloodRequests()->active()->count(), $userStats['my_active_requests']);
        $this->assertSame($user->bloodRequests()->fulfilled()->count(), $userStats['my_fulfilled_requests']);
        $this->assertSame($user->bloodRequests()->expired()->count(), $userStats['my_expired_requests']);
        $this->assertSame(4, $userStats['urgent_requests']);
    }
}
