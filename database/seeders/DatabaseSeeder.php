<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\DocumentType;
use App\Models\Household;
use App\Models\Resident;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Roles
        $roles = [
            ['name' => 'admin', 'display_name' => 'Administrator'],
            ['name' => 'captain', 'display_name' => 'Barangay Captain'],
            ['name' => 'staff', 'display_name' => 'Barangay Staff'],
            ['name' => 'treasurer', 'display_name' => 'Barangay Treasurer'],
            ['name' => 'resident', 'display_name' => 'Resident'],
        ];
        foreach ($roles as $role) Role::firstOrCreate(['name' => $role['name']], $role);

        $adminRole = Role::where('name', 'admin')->first();
        $staffRole = Role::where('name', 'staff')->first();
        $residentRole = Role::where('name', 'resident')->first();

        // Admin user
        $admin = User::firstOrCreate(['email' => 'admin@ebarangay.gov.ph'], [
            'name' => 'System Admin',
            'password' => bcrypt('password'),
            'role_id' => $adminRole->id,
            'email_verified_at' => now(),
        ]);

        // Staff user
        User::firstOrCreate(['email' => 'staff@ebarangay.gov.ph'], [
            'name' => 'Juan dela Cruz',
            'password' => bcrypt('password'),
            'role_id' => $staffRole->id,
            'email_verified_at' => now(),
        ]);

        // Document types
        $docTypes = [
            ['name' => 'Barangay Clearance', 'code' => 'CLEARANCE', 'fee' => 50.00, 'processing_days' => 1],
            ['name' => 'Certificate of Residency', 'code' => 'RESIDENCY', 'fee' => 50.00, 'processing_days' => 1],
            ['name' => 'Certificate of Indigency', 'code' => 'INDIGENCY', 'fee' => 0.00, 'processing_days' => 1],
            ['name' => 'Cedula (Community Tax Certificate)', 'code' => 'CEDULA', 'fee' => 25.00, 'processing_days' => 1],
            ['name' => 'Business Clearance', 'code' => 'BUSINESS', 'fee' => 200.00, 'processing_days' => 3],
        ];
        foreach ($docTypes as $dt) DocumentType::firstOrCreate(['code' => $dt['code']], $dt);

        // Sample household
        $household = Household::firstOrCreate(['household_number' => 'HH-001'], [
            'address' => '123 Rizal Street, Barangay Sample',
            'purok' => 'Purok 1',
            'member_count' => 4,
        ]);

        // Sample resident user
        $residentUser = User::firstOrCreate(['email' => 'resident@example.com'], [
            'name' => 'Maria Santos',
            'password' => bcrypt('password'),
            'role_id' => $residentRole->id,
            'email_verified_at' => now(),
        ]);

        Resident::firstOrCreate(['user_id' => $residentUser->id], [
            'household_id' => $household->id,
            'first_name' => 'Maria',
            'last_name' => 'Santos',
            'birthdate' => '1990-05-15',
            'sex' => 'Female',
            'civil_status' => 'Single',
            'address' => '123 Rizal Street, Barangay Sample',
            'purok' => 'Purok 1',
            'contact_number' => '09171234567',
            'is_voter' => true,
        ]);

        // Announcement
        Announcement::firstOrCreate(['title' => 'Welcome to E-Barangay System'], [
            'user_id' => $admin->id,
            'content' => 'Welcome to the E-Barangay Management System. You can now request barangay documents online.',
            'type' => 'general',
            'is_published' => true,
            'published_at' => now(),
        ]);
    }
}
