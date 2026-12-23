<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\Page;
use App\Models\Post;
use App\Models\PracticeSite;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_practice_sites_can_be_filtered_by_study_program(): void
    {
        $programA = StudyProgram::factory()->create(['name' => 'S1 Ilmu Keperawatan', 'slug' => 's1-ilmu-keperawatan']);
        $programB = StudyProgram::factory()->create(['name' => 'D3 Kebidanan', 'slug' => 'd3-kebidanan']);

        $siteA = PracticeSite::factory()->create([
            'study_program_id' => $programA->id,
            'name' => 'RSUD Khusus Keperawatan',
            'slug' => 'rsud-khusus-keperawatan',
            'is_active' => true,
        ]);

        $siteB = PracticeSite::factory()->create([
            'study_program_id' => $programB->id,
            'name' => 'Puskesmas Khusus Kebidanan',
            'slug' => 'puskesmas-khusus-kebidanan',
            'is_active' => true,
        ]);

        $response = $this->get('/lahan-praktik?prodi=s1-ilmu-keperawatan');

        $response->assertOk();
        $response->assertSee($siteA->name);
        $response->assertDontSee($siteB->name);
    }

    public function test_inactive_practice_site_is_not_shown_publicly_and_returns_not_found(): void
    {
        $program = StudyProgram::factory()->create();
        $active = PracticeSite::factory()->create([
            'study_program_id' => $program->id,
            'name' => 'Lahan Aktif Uji',
            'slug' => 'lahan-aktif-uji',
            'is_active' => true,
        ]);
        $inactive = PracticeSite::factory()->create([
            'study_program_id' => $program->id,
            'name' => 'Lahan Nonaktif Uji',
            'slug' => 'lahan-nonaktif-uji',
            'is_active' => false,
        ]);

        $this->get('/lahan-praktik')
            ->assertOk()
            ->assertSee($active->name)
            ->assertDontSee($inactive->name);

        $this->get(route('lahan-praktik.show', $inactive->slug))->assertNotFound();
        $this->get(route('lahan-praktik.show', $active->slug))->assertOk()->assertSee($active->name);
    }

    public function test_public_news_pages_read_from_database_and_support_search(): void
    {
        $author = User::factory()->admin()->create();
        $post = Post::factory()->create([
            'user_id' => $author->id,
            'type' => Post::TYPE_BERITA,
            'title' => 'Berita Database Terbaru',
            'slug' => 'berita-database-terbaru',
            'category' => 'Akademik',
            'body' => "Paragraf pertama.\n\nParagraf kedua.",
        ]);
        $other = Post::factory()->create([
            'user_id' => $author->id,
            'type' => Post::TYPE_BERITA,
            'title' => 'Berita Lain',
            'slug' => 'berita-lain',
            'category' => 'Kegiatan',
        ]);

        $this->get('/berita')->assertOk()->assertSee($post->title)->assertSee($other->title);
        $this->get('/berita?q=Database')->assertOk()->assertSee($post->title)->assertDontSee($other->title);
        $this->get(route('berita.show', $post->slug))
            ->assertOk()
            ->assertSee($post->title)
            ->assertSee('Paragraf pertama.')
            ->assertSee('Paragraf kedua.');
        $this->get('/berita/tidak-ada')->assertNotFound();
    }

    public function test_homepage_displays_database_content(): void
    {
        $author = User::factory()->admin()->create();
        Post::factory()->create([
            'user_id' => $author->id,
            'type' => Post::TYPE_PENGUMUMAN,
            'title' => 'Pengumuman Dari Database',
            'slug' => 'pengumuman-dari-database',
        ]);
        StudyProgram::factory()->create(['name' => 'Prodi Dari Database', 'slug' => 'prodi-dari-database']);
        Facility::factory()->create(['name' => 'Fasilitas Dari Database']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Pengumuman Dari Database')
            ->assertSee('Prodi Dari Database')
            ->assertSee('Fasilitas Dari Database');
    }

    public function test_profile_page_reads_vision_and_missions_from_database(): void
    {
        Page::create([
            'slug' => Page::SLUG_VISI_MISI,
            'title' => 'Visi Misi Uji',
            'content' => Page::formatVisiMisiContent('Visi uji dari database.', 'Catatan uji.', "Misi pertama uji.\nMisi kedua uji."),
        ]);

        $this->get('/profil')
            ->assertOk()
            ->assertSee('Visi uji dari database.')
            ->assertSee('Catatan uji.')
            ->assertSee('Misi pertama uji.')
            ->assertSee('Misi kedua uji.');
    }
}
