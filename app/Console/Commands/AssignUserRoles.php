<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Spatie\Permission\Models\Role;

class AssignUserRoles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:assign-roles';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Assign roles to all users based on their user_type';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🎯 Starting role assignment for all users...');
        $this->newLine();

        // Get all roles
        $superadminRole = Role::where('name', 'superadmin')->first();
        $operatorRole = Role::where('name', 'operator')->first();
        $driverRole = Role::where('name', 'driver')->first();
        $passengerRole = Role::where('name', 'passenger')->first();

        if (!$superadminRole || !$operatorRole || !$driverRole || !$passengerRole) {
            $this->error('❌ Some roles are missing! Please run RolePermissionSeeder first.');
            return 1;
        }

        $assignedCount = 0;

        // Assign roles to superadmins
        $superadmins = User::where('user_type', 'superadmin')->get();
        $this->info("📋 Processing {$superadmins->count()} superadmin(s)...");
        foreach($superadmins as $user) {
            if (!$user->hasRole('superadmin')) {
                $user->assignRole($superadminRole);
                $this->line("  ✅ Assigned superadmin role to: {$user->email}");
                $assignedCount++;
            } else {
                $this->line("  ⏭️  {$user->email} already has superadmin role");
            }
        }

        // Assign roles to operators
        $operators = User::where('user_type', 'operator')->get();
        $this->info("📋 Processing {$operators->count()} operator(s)...");
        foreach($operators as $user) {
            if (!$user->hasRole('operator')) {
                $user->assignRole($operatorRole);
                $this->line("  ✅ Assigned operator role to: {$user->email}");
                $assignedCount++;
            } else {
                $this->line("  ⏭️  {$user->email} already has operator role");
            }
        }

        // Assign roles to drivers
        $drivers = User::where('user_type', 'driver')->get();
        $this->info("📋 Processing {$drivers->count()} driver(s)...");
        foreach($drivers as $user) {
            if (!$user->hasRole('driver')) {
                $user->assignRole($driverRole);
                $this->line("  ✅ Assigned driver role to: {$user->email}");
                $assignedCount++;
            } else {
                $this->line("  ⏭️  {$user->email} already has driver role");
            }
        }

        // Assign roles to passengers
        $passengers = User::where('user_type', 'passenger')->get();
        $this->info("📋 Processing {$passengers->count()} passenger(s)...");
        foreach($passengers as $user) {
            if (!$user->hasRole('passenger')) {
                $user->assignRole($passengerRole);
                $this->line("  ✅ Assigned passenger role to: {$user->email}");
                $assignedCount++;
            } else {
                $this->line("  ⏭️  {$user->email} already has passenger role");
            }
        }

        $this->newLine();
        $this->info("🎉 Role assignment completed!");
        $this->info("📊 Summary:");
        $this->info("   - Superadmins: {$superadmins->count()}");
        $this->info("   - Operators: {$operators->count()}");
        $this->info("   - Drivers: {$drivers->count()}");
        $this->info("   - Passengers: {$passengers->count()}");
        $this->info("   - New role assignments: {$assignedCount}");

        return 0;
    }
}