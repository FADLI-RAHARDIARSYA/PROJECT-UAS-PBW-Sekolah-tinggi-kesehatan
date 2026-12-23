<?php

namespace Tests\Feature;

use App\Models\PracticeSite;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPracticeSiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_practice_site_with_image(): void
    {
        Storage::fake(config('portal.media_disk'));

        $admin = User::factory()->admin()->create();
        $program = StudyProgram::factory()->create();

        $response = $this->actingAs($admin)->post(route('admin.practice-sites.store'), [
            'study_program_id' => $program->id,
            'name' => 'RSUD Sehat Sentosa',
            'slug' => '',
            'type' => 'Rumah Sakit Pendidikan Tipe B',
            'address' => 'Jl. Kesehatan No. 1',
            'city' => 'Banjarmasin',
            'contact' => '(0511) 123456',
            'capacity' => 25,
            'description' => 'Lahan praktik klinik untuk mahasiswa.',
            'image' => UploadedFile::fake()->image('lahan.jpg', 800, 600)->size(500),
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.practice-sites.index'));

        $site = PracticeSite::query()->where('name', 'RSUD Sehat Sentosa')->firstOrFail();

        $this->assertSame('rsud-sehat-sentosa', $site->slug);
        $this->assertSame($program->id, $site->study_program_id);
        $this->assertTrue($site->is_active);
        $this->assertNotNull($site->image);
        $this->assertStringStartsWith('practice-sites/', $site->image);
        Storage::disk(config('portal.media_disk'))->assertExists($site->image);
    }

    public function test_validation_rejects_empty_practice_site_data(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.practice-sites.index'))
            ->post(route('admin.practice-sites.store'), [])
            ->assertRedirect(route('admin.practice-sites.index'))
            ->assertSessionHasErrors([
                'study_program_id',
                'name',
                'slug',
                'type',
                'address',
                'city',
                'contact',
                'capacity',
                'description',
            ]);

        $this->assertDatabaseCount('practice_sites', 0);
    }

    public function test_slug_must_be_unique_when_creating(): void
    {
        $admin = User::factory()->admin()->create();
        $program = StudyProgram::factory()->create();
        $existing = PracticeSite::factory()->create([
            'study_program_id' => $program->id,
            'slug' => 'rumah-sakit-utama',
        ]);

        $this->actingAs($admin)
            ->from(route('admin.practice-sites.index'))
            ->post(route('admin.practice-sites.store'), [
                'study_program_id' => $program->id,
                'name' => 'Rumah Sakit Utama',
                'slug' => $existing->slug,
                'type' => 'Rumah Sakit',
                'address' => 'Jl. Utama',
                'city' => 'Banjarmasin',
                'contact' => '0511',
                'capacity' => 10,
                'description' => 'Deskripsi.',
                'is_active' => '1',
            ])
            ->assertSessionHasErrors('slug');
    }

    public function test_image_validation_rejects_oversized_and_non_image_files(): void
    {
        Storage::fake(config('portal.media_disk'));

        $admin = User::factory()->admin()->create();
        $program = StudyProgram::factory()->create();

        $payload = [
            'study_program_id' => $program->id,
            'name' => 'Klinik Uji Gambar',
            'slug' => 'klinik-uji-gambar',
            'type' => 'Klinik Pratama',
            'address' => 'Jl. Uji',
            'city' => 'Banjarmasin',
            'contact' => '0511',
            'capacity' => 10,
            'description' => 'Deskripsi.',
            'is_active' => '1',
        ];

        $this->actingAs($admin)
            ->from(route('admin.practice-sites.index'))
            ->post(route('admin.practice-sites.store'), $payload + [
                'image' => UploadedFile::fake()->image('besar.jpg')->size(2049),
            ])
            ->assertSessionHasErrors('image');

        $this->actingAs($admin)
            ->from(route('admin.practice-sites.index'))
            ->post(route('admin.practice-sites.store'), $payload + [
                'image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHasErrors('image');

        $this->assertDatabaseMissing('practice_sites', ['slug' => 'klinik-uji-gambar']);
    }

    public function test_admin_can_update_practice_site_and_keep_old_image(): void
    {
        Storage::fake(config('portal.media_disk'));

        $admin = User::factory()->admin()->create();
        $program = StudyProgram::factory()->create();
        $oldPath = UploadedFile::fake()->image('lama.jpg')->store('practice-sites', config('portal.media_disk'));
        $site = PracticeSite::factory()->create([
            'study_program_id' => $program->id,
            'image' => $oldPath,
            'slug' => 'lahan-lama',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.practice-sites.update', $site), [
                'study_program_id' => $program->id,
                'name' => 'Lahan Baru',
                'slug' => 'lahan-baru',
                'type' => $site->type,
                'address' => $site->address,
                'city' => $site->city,
                'contact' => $site->contact,
                'capacity' => 30,
                'description' => $site->description,
                'is_active' => '0',
            ])
            ->assertRedirect(route('admin.practice-sites.index'));

        $site->refresh();

        $this->assertSame('Lahan Baru', $site->name);
        $this->assertSame('lahan-baru', $site->slug);
        $this->assertFalse($site->is_active);
        $this->assertSame($oldPath, $site->image);
        Storage::disk(config('portal.media_disk'))->assertExists($oldPath);
    }

    public function test_admin_can_delete_practice_site_and_remove_uploaded_image(): void
    {
        Storage::fake(config('portal.media_disk'));

        $admin = User::factory()->admin()->create();
        $program = StudyProgram::factory()->create();
        $path = UploadedFile::fake()->image('hapus.jpg')->store('practice-sites', config('portal.media_disk'));
        $site = PracticeSite::factory()->create([
            'study_program_id' => $program->id,
            'image' => $path,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.practice-sites.destroy', $site))
            ->assertRedirect(route('admin.practice-sites.index'));

        $this->assertDatabaseMissing('practice_sites', ['id' => $site->id]);
        Storage::disk(config('portal.media_disk'))->assertMissing($path);
    }
}
