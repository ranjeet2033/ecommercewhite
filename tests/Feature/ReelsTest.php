<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Reel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class ReelsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
    }

    public function test_admin_can_crud_video_reels_and_home_renders_gender_specific_scroll_feed(): void
    {
        $admin = User::create([
            'name' => 'Reel Admin',
            'email' => 'reel-admin@example.com',
            'password' => bcrypt('secret123'),
            'is_admin' => true,
        ]);

        $menCat = Category::create([
            'name' => 'Oversized Tees',
            'slug' => 'oversized-tees',
            'gender' => 'men',
            'is_active' => true,
        ]);

        $menProduct = Product::create([
            'category_id' => $menCat->id,
            'gender' => 'men',
            'name' => 'Cobalt Cyber Tee',
            'slug' => 'cobalt-cyber-tee',
            'sku' => 'JYC-CCT-01',
            'price' => 1199,
            'stock' => 20,
            'is_active' => true,
            'is_approved' => true,
        ]);

        // 1. Admin index page renders cleanly
        $this->actingAs($admin)
            ->get(route('admin.reels.index'))
            ->assertStatus(200)
            ->assertSee('Homepage Video Reels');

        // 2. Create Men reel via direct MP4 URL + linked product
        $this->actingAs($admin)
            ->post(route('admin.reels.store'), [
                'title' => 'Men Acid Wash Drop Reel',
                'caption' => '240 GSM Fit Check',
                'video_url' => 'https://cdn.example.com/reels/men-drop.mp4',
                'product_id' => $menProduct->id,
                'gender' => 'men',
                'badge_text' => 'NEW DROP',
                'sort_order' => 1,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.reels.index'));

        $menReel = Reel::where('title', 'Men Acid Wash Drop Reel')->firstOrFail();

        // 3. Create Women reel via uploaded video file + YouTube embed test
        $fakeMp4 = UploadedFile::fake()->create('women-fit.mp4', 256, 'video/mp4');
        $this->actingAs($admin)
            ->post(route('admin.reels.store'), [
                'title' => 'Women Crop Hoodie Reel',
                'caption' => 'Sculpted Fleece',
                'video_file' => $fakeMp4,
                'gender' => 'women',
                'badge_text' => 'WOMEN DROP',
                'sort_order' => 2,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.reels.index'));

        $womenReel = Reel::where('title', 'Women Crop Hoodie Reel')->firstOrFail();
        $this->assertStringStartsWith('/uploads/reels/videos/', $womenReel->video_path);
        $uploadedFull = public_path(ltrim($womenReel->video_path, '/'));
        $this->assertFileExists($uploadedFull);

        // 4. Create Universal ('all') reel via YouTube Shorts link
        Reel::create([
            'title' => 'Studio Behind The Scenes',
            'video_path' => 'https://www.youtube.com/shorts/dQw4w9WgXcQ',
            'gender' => 'all',
            'badge_text' => 'STUDIO',
            'is_active' => true,
        ]);

        // 5. Home in Men section renders Men + All reels, NOT Women reel
        $this->withSession(['store_gender' => 'men'])
            ->get(route('home'))
            ->assertStatus(200)
            ->assertSee('Streetwear Reels')
            ->assertSee('Men Acid Wash Drop Reel')
            ->assertSee('Cobalt Cyber Tee')
            ->assertSee('Studio Behind The Scenes')
            ->assertDontSee('Women Crop Hoodie Reel');

        // 6. Home in Women section renders Women + All reels, NOT Men reel
        $this->withSession(['store_gender' => 'women'])
            ->get(route('home'))
            ->assertStatus(200)
            ->assertSee('Streetwear Reels')
            ->assertSee('Women Crop Hoodie Reel')
            ->assertSee('Studio Behind The Scenes')
            ->assertDontSee('Men Acid Wash Drop Reel');

        // 7. Admin update + toggle status + delete cleans up uploaded video
        $this->actingAs($admin)
            ->put(route('admin.reels.update', $menReel), [
                'title' => 'Men Heavyweight Boxy Reel',
                'caption' => 'Updated Fit',
                'gender' => 'men',
                'badge_text' => 'TRENDING',
                'sort_order' => 1,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.reels.index'));

        $this->assertEquals('Men Heavyweight Boxy Reel', $menReel->fresh()->title);

        $this->actingAs($admin)
            ->post(route('admin.reels.toggle-status', $menReel))
            ->assertRedirect(route('admin.reels.index'));
        $this->assertFalse($menReel->fresh()->is_active);

        $this->actingAs($admin)
            ->delete(route('admin.reels.destroy', $womenReel))
            ->assertRedirect(route('admin.reels.index'));
        $this->assertDatabaseMissing('reels', ['id' => $womenReel->id]);
        if (File::exists($uploadedFull)) {
            $this->fail('Uploaded reel video file should be deleted when reel is destroyed.');
        }
    }
}
