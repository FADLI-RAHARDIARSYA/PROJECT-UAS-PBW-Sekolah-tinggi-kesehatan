<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminModulesTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_is_forbidden_from_admin_only_modules(): void
    {
        $editor = User::factory()->editor()->create();
        Page::create([
            'slug' => Page::SLUG_VISI_MISI,
            'title' => 'Visi',
            'content' => Page::formatVisiMisiContent('Visi.', 'Footer.', 'Misi.'),
        ]);
        Page::create([
            'slug' => Page::SLUG_SAMBUTAN,
            'title' => 'Sambutan',
            'content' => Page::formatWelcomeContent('Sambutan.', 'Nama', 'Jabatan'),
        ]);

        foreach ([
            '/admin/practice-sites',
            '/admin/study-programs',
            '/admin/facilities',
            '/admin/hero-slides',
            '/admin/users',
            '/admin/pages/visi-misi/edit',
            '/admin/pages/sambutan-pimpinan/edit',
        ] as $url) {
            $this->actingAs($editor)->get($url)->assertForbidden();
        }
    }

    public function test_editor_can_manage_news_and_announcements(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get('/admin/posts')->assertOk();

        $this->actingAs($editor)->post(route('admin.posts.store'), [
            'type' => Post::TYPE_BERITA,
            'title' => 'Berita Baru Editor',
            'slug' => '',
            'category' => 'Akademik',
            'excerpt' => 'Ringkasan berita.',
            'body' => 'Isi berita lengkap.',
        ])->assertRedirect(route('admin.posts.index'));

        $post = Post::query()->where('slug', 'berita-baru-editor')->firstOrFail();
        $this->assertSame($editor->id, $post->user_id);
        $this->assertSame(Post::TYPE_BERITA, $post->type);

        $this->actingAs($editor)->get('/admin/posts?q=Editor&type=berita')
            ->assertOk()
            ->assertSee('Berita Baru Editor');

        $this->actingAs($editor)->put(route('admin.posts.update', $post), [
            'type' => Post::TYPE_BERITA,
            'title' => 'Berita Editor Diperbarui',
            'slug' => 'berita-editor-diperbarui',
            'category' => 'Akademik',
            'excerpt' => 'Ringkasan diperbarui.',
            'body' => 'Isi diperbarui.',
        ])->assertRedirect(route('admin.posts.index'));

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'title' => 'Berita Editor Diperbarui',
            'slug' => 'berita-editor-diperbarui',
        ]);

        $this->actingAs($editor)->delete(route('admin.posts.destroy', $post))
            ->assertRedirect(route('admin.posts.index'));

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }

    public function test_admin_can_manage_study_programs(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.study-programs.store'), [
            'name' => 'S1 Farmasi Klinik',
            'slug' => '',
            'degree' => 'S.Farm',
            'accreditation' => 'Akreditasi Baik Sekali',
            'duration' => '8 Semester',
            'icon' => 'medication',
            'description' => 'Deskripsi prodi.',
        ])->assertRedirect(route('admin.study-programs.index'));

        $program = StudyProgram::query()->where('slug', 's1-farmasi-klinik')->firstOrFail();

        $this->actingAs($admin)->get('/admin/study-programs?q=Farmasi')
            ->assertOk()
            ->assertSee('S1 Farmasi Klinik');

        $this->actingAs($admin)->put(route('admin.study-programs.update', $program), [
            'name' => 'S1 Farmasi Klinik Baru',
            'slug' => 's1-farmasi-klinik-baru',
            'degree' => 'S.Farm',
            'accreditation' => 'Akreditasi Unggul',
            'duration' => '8 Semester',
            'icon' => 'medication',
            'description' => 'Deskripsi baru.',
        ])->assertRedirect(route('admin.study-programs.index'));

        $this->assertDatabaseHas('study_programs', [
            'id' => $program->id,
            'name' => 'S1 Farmasi Klinik Baru',
            'slug' => 's1-farmasi-klinik-baru',
        ]);

        $this->actingAs($admin)->delete(route('admin.study-programs.destroy', $program))
            ->assertRedirect(route('admin.study-programs.index'));

        $this->assertDatabaseMissing('study_programs', ['id' => $program->id]);
    }

    public function test_admin_can_manage_facilities_and_hero_slides(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.facilities.store'), [
            'name' => 'Lab Farmasi Baru',
            'slug' => 'lab-farmasi-baru',
            'category' => 'Laboratorium Klinik',
            'icon' => 'science',
            'description' => 'Deskripsi fasilitas.',
        ])->assertRedirect(route('admin.facilities.index'));

        $facility = Facility::query()->where('slug', 'lab-farmasi-baru')->firstOrFail();

        $this->actingAs($admin)->get('/admin/facilities?q=Farmasi')->assertOk()->assertSee('Lab Farmasi Baru');

        $this->actingAs($admin)->put(route('admin.facilities.update', $facility), [
            'name' => 'Lab Farmasi Diperbarui',
            'slug' => 'lab-farmasi-diperbarui',
            'category' => 'Laboratorium Klinik',
            'icon' => 'science',
            'description' => 'Deskripsi diperbarui.',
        ])->assertRedirect(route('admin.facilities.index'));

        $this->assertDatabaseHas('facilities', ['id' => $facility->id, 'name' => 'Lab Farmasi Diperbarui']);

        $this->actingAs($admin)->delete(route('admin.facilities.destroy', $facility))
            ->assertRedirect(route('admin.facilities.index'));
        $this->assertDatabaseMissing('facilities', ['id' => $facility->id]);

        $this->actingAs($admin)->post(route('admin.hero-slides.store'), [
            'badge' => 'Badge Uji',
            'title' => 'Hero Slide Uji',
            'description' => 'Deskripsi hero.',
            'sort_order' => 2,
            'is_active' => '1',
        ])->assertRedirect(route('admin.hero-slides.index'));

        $slide = HeroSlide::query()->where('title', 'Hero Slide Uji')->firstOrFail();

        $this->actingAs($admin)->get('/admin/hero-slides?q=Hero')->assertOk()->assertSee('Hero Slide Uji');

        $this->actingAs($admin)->put(route('admin.hero-slides.update', $slide), [
            'badge' => 'Badge Baru',
            'title' => 'Hero Slide Diperbarui',
            'description' => 'Deskripsi hero baru.',
            'sort_order' => 3,
            'is_active' => '0',
        ])->assertRedirect(route('admin.hero-slides.index'));

        $this->assertDatabaseHas('hero_slides', [
            'id' => $slide->id,
            'title' => 'Hero Slide Diperbarui',
            'is_active' => false,
        ]);

        $this->actingAs($admin)->delete(route('admin.hero-slides.destroy', $slide))
            ->assertRedirect(route('admin.hero-slides.index'));
        $this->assertDatabaseMissing('hero_slides', ['id' => $slide->id]);
    }

    public function test_admin_can_update_vision_missions_and_welcome_pages(): void
    {
        $admin = User::factory()->admin()->create();
        $visionPage = Page::create([
            'slug' => Page::SLUG_VISI_MISI,
            'title' => 'Visi dan Misi',
            'content' => Page::formatVisiMisiContent('Visi lama.', 'Footer lama.', 'Misi lama.'),
        ]);
        $welcomePage = Page::create([
            'slug' => Page::SLUG_SAMBUTAN,
            'title' => 'Sambutan Pimpinan',
            'content' => Page::formatWelcomeContent('Sambutan lama.', 'Nama Lama', 'Jabatan Lama'),
        ]);

        $this->actingAs($admin)->get(route('admin.pages.edit', $visionPage))->assertOk()->assertSee('Teks Visi');
        $this->actingAs($admin)->get(route('admin.pages.edit', $welcomePage))->assertOk()->assertSee('Paragraf Sambutan');

        $this->actingAs($admin)->put(route('admin.pages.update', $visionPage), [
            'title' => 'Visi dan Misi Baru',
            'vision' => 'Visi baru dari admin.',
            'footer' => 'Footer baru.',
            'missions' => "Misi baru satu.\nMisi baru dua.",
        ])->assertRedirect(route('admin.pages.edit', $visionPage));

        $vision = $visionPage->fresh()->visionData();
        $this->assertSame('Visi baru dari admin.', $vision['text']);
        $this->assertSame('Footer baru.', $vision['footer']);
        $this->assertSame(['Misi baru satu.', 'Misi baru dua.'], $vision['missions']);

        $this->actingAs($admin)->put(route('admin.pages.update', $welcomePage), [
            'title' => 'Sambutan Baru',
            'paragraphs' => "Paragraf satu baru.\n\nParagraf dua baru.",
            'name' => 'Nama Baru',
            'role' => 'Jabatan Baru',
        ])->assertRedirect(route('admin.pages.edit', $welcomePage));

        $welcome = $welcomePage->fresh()->welcomeData();
        $this->assertSame(['Paragraf satu baru.', 'Paragraf dua baru.'], $welcome['paragraphs']);
        $this->assertSame('Nama Baru', $welcome['name']);
        $this->assertSame('Jabatan Baru', $welcome['role']);
    }

    public function test_admin_can_manage_users_but_cannot_delete_self(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Editor Baru',
            'email' => 'editor.baru@example.com',
            'role' => User::ROLE_EDITOR,
            'password' => 'password-baru',
            'password_confirmation' => 'password-baru',
        ])->assertRedirect(route('admin.users.index'));

        $user = User::query()->where('email', 'editor.baru@example.com')->firstOrFail();
        $this->assertTrue(Hash::check('password-baru', $user->password));

        $this->actingAs($admin)->get('/admin/users?q=Editor&role=editor')
            ->assertOk()
            ->assertSee('Editor Baru');

        $this->actingAs($admin)->put(route('admin.users.update', $user), [
            'name' => 'Editor Diperbarui',
            'email' => 'editor.diperbarui@example.com',
            'role' => User::ROLE_EDITOR,
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Editor Diperbarui',
            'email' => 'editor.diperbarui@example.com',
        ]);

        $this->actingAs($admin)->delete(route('admin.users.destroy', $user))
            ->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseMissing('users', ['id' => $user->id]);

        $this->actingAs($admin)->from(route('admin.users.index'))
            ->delete(route('admin.users.destroy', $admin))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHasErrors('user');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }
}
