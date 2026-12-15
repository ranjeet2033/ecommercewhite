<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeploymentReadinessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_middleware_blocks_non_admin_customers(): void
    {
        $customerUser = User::create([
            'name' => 'Regular Customer',
            'email' => 'customer-nonadmin@example.com',
            'password' => bcrypt('secret123'),
            'is_admin' => false,
            'status' => 'active',
        ]);

        $this->get('/admin')->assertRedirect(route('admin.login'));

        $this->actingAs($customerUser)
            ->get('/admin')
            ->assertStatus(403);

        $inactiveAdmin = User::create([
            'name' => 'Inactive Admin',
            'email' => 'inactive-admin@example.com',
            'password' => bcrypt('secret123'),
            'is_admin' => true,
            'status' => 'inactive',
        ]);

        $this->actingAs($inactiveAdmin)
            ->get('/admin/settings')
            ->assertStatus(403);
    }

    public function test_health_endpoint_sitemap_xml_and_deploy_artifacts_exist(): void
    {
        $cat = Category::create([
            'name' => 'Oversized Tees',
            'slug' => 'oversized-tees',
            'gender' => 'men',
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $cat->id,
            'gender' => 'men',
            'name' => 'Server Check Tee',
            'slug' => 'server-check-tee',
            'sku' => 'JYC-SRV-01',
            'price' => 999,
            'stock' => 10,
            'is_active' => true,
            'is_approved' => true,
        ]);

        $this->get('/up')->assertStatus(200);

        $this->get('/sitemap.xml')
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'application/xml; charset=utf-8')
            ->assertSee('server-check-tee')
            ->assertSee('oversized-tees');

        $this->assertFileExists(base_path('deploy.sh'));
        $this->assertFileExists(base_path('.env.production.example'));
        $this->assertFileExists(base_path('DEPLOYMENT.md'));
        $this->assertFileExists(base_path('.htaccess'));
        $this->assertFileExists(public_path('.htaccess'));
        $this->assertFileExists(public_path('robots.txt'));
    }
}
