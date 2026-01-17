<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Tenant;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        // $tenant = Tenant::firstOrCreate([], []);

        $tenant = Tenant::firstOrCreate(
        ['slug' => 'electric-shop'],   // condition
        ['name' => 'electric shop']    // data
    );

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'role'=> 'owner',
            'password'=>'password',
            'tenant_id'=>$tenant->id
        ]);

        // Tenant::factory()->create([
        //     'name' => 'electric shop',
        //     'slug' => 'electric-shop',
        // ]);
    }
}
