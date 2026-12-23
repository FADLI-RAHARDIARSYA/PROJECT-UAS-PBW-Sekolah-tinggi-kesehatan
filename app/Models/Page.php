<?php

namespace App\Models;

use App\Support\Media;
use Database\Factories\PageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

#[Fillable(['slug', 'title', 'content', 'image'])]
class Page extends Model
{
    /** @use HasFactory<PageFactory> */
    use HasFactory;

    public const SLUG_VISI_MISI = 'visi-misi';

    public const SLUG_SAMBUTAN = 'sambutan-pimpinan';

    public const EDITABLE_SLUGS = [self::SLUG_SAMBUTAN, self::SLUG_VISI_MISI];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getImageUrlAttribute(): ?string
    {
        return Media::url($this->image);
    }

    /**
     * @return array{label: string, text: string, footer: string, missions: array<int, string>}
     */
    public function visionData(): array
    {
        $vision = '';
        $footer = '';
        $missions = [];
        $inMissions = false;

        foreach (preg_split('/\r\n|\r|\n/', (string) $this->content) as $line) {
            $trim = trim($line);
            $lower = Str::lower($trim);

            if (Str::startsWith($lower, 'visi:')) {
                $vision = trim(Str::after($trim, ':'));
                $inMissions = false;

                continue;
            }

            if (Str::startsWith($lower, 'footer:')) {
                $footer = trim(Str::after($trim, ':'));
                $inMissions = false;

                continue;
            }

            if (Str::startsWith($lower, 'misi:')) {
                $inMissions = true;

                continue;
            }

            if ($inMissions && $trim !== '') {
                $missions[] = trim((string) preg_replace('/^\s*(?:\d+[\.\)]|-)\s*/', '', $trim));
            }
        }

        return [
            'label' => 'Visi Institusi',
            'text' => $vision,
            'footer' => $footer,
            'missions' => array_values(array_filter($missions)),
        ];
    }

    /**
     * @return array{label: string, title: string, paragraphs: array<int, string>, name: string, role: string, image: ?string, image_alt: string}
     */
    public function welcomeData(): array
    {
        $paragraphs = [];
        $buffer = [];
        $name = '';
        $role = '';

        foreach (preg_split('/\r\n|\r|\n/', (string) $this->content) as $line) {
            $trim = trim($line);
            $lower = Str::lower($trim);

            if (Str::startsWith($lower, 'nama:')) {
                $name = trim(Str::after($trim, ':'));
                $buffer = [];

                continue;
            }

            if (Str::startsWith($lower, 'jabatan:')) {
                $role = trim(Str::after($trim, ':'));
                $buffer = [];

                continue;
            }

            if ($trim === '') {
                if ($buffer !== []) {
                    $paragraphs[] = implode(' ', $buffer);
                    $buffer = [];
                }

                continue;
            }

            $buffer[] = $trim;
        }

        if ($buffer !== []) {
            $paragraphs[] = implode(' ', $buffer);
        }

        return [
            'label' => 'Sambutan Pimpinan',
            'title' => $this->title,
            'paragraphs' => $paragraphs,
            'name' => $name,
            'role' => $role,
            'image' => $this->image_url,
            'image_alt' => 'Sambutan Pimpinan STIKes Banua Sehat',
        ];
    }

    public static function formatVisiMisiContent(string $vision, ?string $footer, string $missions): string
    {
        $lines = [
            'Visi: '.trim($vision),
            '',
            'Footer: '.trim((string) $footer),
            '',
            'Misi:',
        ];

        $number = 1;

        foreach (preg_split('/\r\n|\r|\n/', $missions) as $mission) {
            $clean = trim((string) preg_replace('/^\s*(?:\d+[\.\)]|-)\s*/', '', trim($mission)));

            if ($clean === '') {
                continue;
            }

            $lines[] = $number.'. '.$clean;
            $number++;
        }

        return implode("\n", $lines);
    }

    public static function formatWelcomeContent(string $paragraphs, string $name, string $role): string
    {
        $items = array_values(array_filter(array_map(
            fn (string $item) => trim($item),
            preg_split('/\r\n\r\n|\r\r|\n\n/', trim($paragraphs))
        )));

        return implode("\n\n", $items)."\n\nNama: ".trim($name)."\n"."Jabatan: ".trim($role);
    }
}
