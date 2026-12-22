<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingsPageTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the system settings page compiles and loads for the super admin.
     */
    public function test_settings_page_compiles_and_renders_for_super_admin()
    {
        // Seed database roles, permissions, and admin user
        $this->seed(\Database\Seeders\DemoSeeder::class);

        $superAdmin = User::where('email', 'admin@cafeflow.in')->firstOrFail();

        $this->actingAs($superAdmin);

        // Fetch custom super admin settings page
        $response = $this->get('/admin/settings');
        
        // Assert compile/access works
        $response->assertStatus(200);
    }
}
