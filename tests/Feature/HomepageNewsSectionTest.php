<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\HomepageNewsSection;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomepageNewsSectionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->artisan('db:seed', ['--class' => 'DatabaseSeeder']);
    }

    public function test_public_beranda_renders_news_sections_with_real_posts_and_fallback(): void
    {
        $response = $this->get(route('beranda'));
        $response->assertStatus(200);
        $response->assertViewHas('newsSections');

        $newsSections = $response->viewData('newsSections');
        $this->assertNotEmpty($newsSections);

        foreach ($newsSections as $section) {
            $this->assertArrayHasKey('category', $section);
            $this->assertArrayHasKey('topPosts', $section);
            $this->assertArrayHasKey('bottomPosts', $section);
            $this->assertNotEmpty($section['category']->name);
        }
    }

    public function test_editor_beranda_shows_news_section_builder(): void
    {
        $editorRole = Role::firstOrCreate(['name' => 'editor']);
        $editor = User::factory()->create(['role_id' => $editorRole->id]);

        $response = $this->actingAs($editor)->get(route('editor.beranda.index'));
        $response->assertStatus(200);
        $response->assertSee('Tampilkan Berita');
        $response->assertSee('Kategori yang tersedia');
        $response->assertSee('Simpan Pengaturan Berita');
        $response->assertViewHas('selectedNewsCategories');
        $response->assertViewHas('availableNewsCategories');
    }

    public function test_editor_can_update_news_sections_order_and_selection(): void
    {
        $editorRole = Role::firstOrCreate(['name' => 'editor']);
        $editor = User::factory()->create(['role_id' => $editorRole->id]);

        $cat1 = Category::firstOrCreate(['slug' => 'berita-artikel'], ['name' => 'Artikel', 'is_active' => true]);
        $cat2 = Category::firstOrCreate(['slug' => 'berita-kegiatan'], ['name' => 'Berita Kegiatan', 'is_active' => true]);

        $response = $this->actingAs($editor)->post(route('editor.beranda.news-sections.update'), [
            'categories' => [$cat2->id, $cat1->id],
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $activeSections = HomepageNewsSection::orderBy('order')->get();
        $this->assertCount(2, $activeSections);
        $this->assertEquals($cat2->id, $activeSections[0]->category_id);
        $this->assertEquals(1, $activeSections[0]->order);
        $this->assertEquals($cat1->id, $activeSections[1]->category_id);
        $this->assertEquals(2, $activeSections[1]->order);

        // Check that public beranda now displays Berita Kegiatan first, then Artikel
        $publicResponse = $this->get(route('beranda'));
        $publicResponse->assertStatus(200);
        $newsSections = $publicResponse->viewData('newsSections');
        $this->assertCount(2, $newsSections);
        $this->assertEquals($cat2->id, $newsSections[0]['category']->id);
        $this->assertEquals($cat1->id, $newsSections[1]['category']->id);
    }
}
