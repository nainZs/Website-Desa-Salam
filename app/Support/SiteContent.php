<?php

namespace App\Support;

use App\Models\MediaAsset;
use App\Models\SiteContent as Content;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class SiteContent
{
    public static function definitions(): array
    {
        static $data;

        return $data ??= json_decode(file_get_contents(resource_path('data/cms-sections.json')), true, 512, JSON_THROW_ON_ERROR);
    }

    public static function labels(): array
    {
        static $data;

        return $data ??= json_decode(file_get_contents(resource_path('data/cms-labels.json')), true, 512, JSON_THROW_ON_ERROR);
    }

    public static function all(): array
    {
        $result = [];
        foreach (self::definitions() as $key => $def) {
            $result[$key] = $def['defaults'];
        }
        if (Schema::hasTable('site_contents')) {
            foreach (Content::whereIn('section', array_keys($result))->get() as $row) {
                $result[$row->section] = array_replace($result[$row->section] ?? [], $row->data);
            }
        }

        return $result;
    }

    public static function image(?string $path): string
    {
        if (! $path) {
            return asset('assets/desa-salam/images/logo-magelang.png');
        }

        return str_starts_with($path, 'cms/') ? asset('storage/'.$path) : asset('assets/desa-salam/images/'.rawurlencode($path));
    }

    /** Mengubah nomor seperti 0812-3456-7890 menjadi 6281234567890. Null bila bukan nomor yang valid. */
    public static function whatsappNumber(?string $input): ?string
    {
        $input = trim($input ?? '');
        if (! preg_match('/^\+?[\d\s().-]+$/D', $input)) {
            return null;
        }
        $digits = preg_replace('/\D/', '', $input);
        $digits = preg_replace('/^(?:0|(?=8))/', '62', $digits);

        return preg_match('/^[1-9]\d{9,14}$/D', $digits) ? $digits : null;
    }

    public static function whatsappUrl(?string $input, string $message = ''): ?string
    {
        $number = self::whatsappNumber($input);

        return $number ? 'https://wa.me/'.$number.($message === '' ? '' : '?text='.rawurlencode($message)) : null;
    }

    private static function isMapsUrl(string $url): bool
    {
        return (bool) preg_match('~^https://(?:maps\.app\.goo\.gl/|goo\.gl/maps/|maps\.google\.(?:com|co\.id)/|(?:www\.)?google\.(?:com|co\.id)/maps)\S*$~Di', $url);
    }

    /** Kontak desa yang sudah diisi, siap ditampilkan sebagai tautan. */
    public static function contactLinks(array $cms): array
    {
        $contact = array_map(fn ($value) => trim((string) $value), $cms['pengaturan']['contact'] ?? []);
        $links = [];
        if (($contact['phone'] ?? '') !== '') {
            $links[] = ['icon' => 'call', 'label' => 'Telepon', 'text' => $contact['phone'], 'url' => 'tel:'.preg_replace('/[^\d+]/', '', $contact['phone']), 'external' => false];
        }
        if ($url = self::whatsappUrl($contact['whatsapp'] ?? '')) {
            $links[] = ['icon' => 'chat', 'label' => 'WhatsApp', 'text' => $contact['whatsapp'], 'url' => $url, 'external' => true];
        }
        if (($contact['email'] ?? '') !== '') {
            $links[] = ['icon' => 'mail', 'label' => 'Email', 'text' => $contact['email'], 'url' => 'mailto:'.$contact['email'], 'external' => false];
        }
        if (self::isMapsUrl($contact['maps'] ?? '')) {
            $links[] = ['icon' => 'pin', 'label' => 'Lokasi', 'text' => 'Buka di Google Maps', 'url' => $contact['maps'], 'external' => true];
        }

        return $links;
    }

    /** Baris perangkat desa yang masih kosong dibuang; baris yang terisi wajib punya nama. */
    private static function filledOfficials(array $officials, array $blank): array
    {
        $officials = array_filter($officials, fn (array $item) => array_map('trim', $item) !== $blank);
        foreach ($officials as $item) {
            if (trim($item['name']) === '') {
                throw ValidationException::withMessages(['data' => 'Nama perangkat desa tidak boleh kosong.']);
            }
        }

        return array_values($officials);
    }

    /** Kolom kontak boleh kosong, tetapi bila diisi formatnya harus benar. */
    private static function validateContacts(array $data): void
    {
        $contact = array_map('trim', $data['contact'] ?? []);
        $errors = [];
        if (($contact['phone'] ?? '') !== '' && ! preg_match('/^(?=(?:\D*\d){6,15}\D*$)\+?[\d\s().-]+$/D', $contact['phone'])) {
            $errors[] = 'Nomor telepon desa tidak valid. Contoh: (0293) 123456.';
        }
        if (($contact['whatsapp'] ?? '') !== '' && ! self::whatsappNumber($contact['whatsapp'])) {
            $errors[] = 'Nomor WhatsApp desa tidak valid. Contoh: 081234567890.';
        }
        if (($contact['email'] ?? '') !== '' && ! filter_var($contact['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Alamat email desa tidak valid.';
        }
        if (($contact['maps'] ?? '') !== '' && ! self::isMapsUrl($contact['maps'])) {
            $errors[] = 'Tautan peta harus disalin dari tombol Bagikan di Google Maps.';
        }
        foreach ($data['products'] ?? [] as $product) {
            if (trim($product['whatsapp']) !== '' && ! self::whatsappNumber($product['whatsapp'])) {
                $errors[] = 'Nomor WhatsApp pada produk "'.$product['title'].'" tidak valid. Contoh: 081234567890.';
            }
        }
        if ($errors) {
            throw ValidationException::withMessages(['data' => $errors]);
        }
    }

    public static function publicData(): array
    {
        $cms = self::all();
        $data = ['cms' => $cms];
        foreach ($cms as $section) {
            foreach ($section as $key => $value) {
                if (! in_array($key, ['texts', 'images', 'identity', 'contact', 'schedule'])) {
                    $data[$key] = $value;
                }
            }
        }
        $news = $data['news'] ?? [];
        $isNotice = static fn (array $item): bool => in_array(
            mb_strtolower(trim($item['category'])),
            ['pengumuman', 'papan informasi', 'kegiatan', 'agenda', 'informasi'],
            true
        );
        $data['announcements'] = array_values(array_filter($news, $isNotice));
        $data['homeNews'] = array_slice(array_filter($news, static fn (array $item): bool => ! $isNotice($item)), 0, 4);
        $data['coconuts'] = $data['products'] ?? [];

        return $data;
    }

    /** Only operational content is exposed in the editor. Layout copy stays intact. */
    public static function editorTemplate(string $section): array
    {
        $full = self::definitions()[$section]['defaults'];
        $groups = [
            'pengaturan' => ['identity', 'contact', 'texts' => ['text_1', 'text_17']],
            'beranda' => ['stats', 'images', 'texts' => ['text_5', 'text_8']],
            'profil' => ['village', 'officials', 'images'],
            'potensi' => ['potentials', 'images'],
            'berita' => ['news', 'images'],
            'galeri' => ['gallery'],
            'umkm' => ['products'],
            'layanan' => ['services', 'schedule', 'images' => ['image_1'], 'texts' => ['text_12', 'text_14', 'text_33', 'text_34']],
        ];
        $result = [];
        foreach ($groups[$section] as $key => $value) {
            if (is_int($key)) {
                $result[$value] = $full[$value];
            } else {
                $result[$key] = array_intersect_key($full[$key], array_flip($value));
            }
        }
        if ($section === 'beranda') {
            $result['stats'] = array_map(fn ($stat) => ['value' => $stat['value']], $full['stats']);
        }

        return $result;
    }

    public static function editableData(string $section, array $stored): array
    {
        $select = function ($template, $value) use (&$select) {
            if (! is_array($template)) {
                return $value;
            }
            if (array_is_list($template)) {
                return array_map(fn ($item) => $select($template[0], $item), $value);
            }
            $out = [];
            foreach ($template as $key => $child) {
                $out[$key] = $select($child, $value[$key] ?? $child);
            }

            return $out;
        };

        return $select(self::editorTemplate($section), $stored);
    }

    public static function mergeEditable(string $section, array $input, array $current): array
    {
        $template = self::editorTemplate($section);
        // Statistics have a fixed meaning; only the four values can change.
        if ($section === 'beranda' && (! isset($input['stats']) || ! is_array($input['stats']) || count($input['stats']) !== count($template['stats']))) {
            throw ValidationException::withMessages(['data' => 'Isi keempat angka statistik desa.']);
        }
        if ($section === 'beranda') {
            foreach ($input['stats'] as $stat) {
                if (! is_array($stat) || ! is_string($stat['value'] ?? null) || ! preg_match('/^\d+(?:[.,]\d+)*$/D', trim($stat['value']))) {
                    throw ValidationException::withMessages(['data' => 'Statistik harus berupa angka. Contoh: 7150, 7.150, atau 892,5.']);
                }
            }
        }
        $merge = function ($shape, $incoming, $existing, $path = '') use (&$merge) {
            if (is_array($shape)) {
                if (array_is_list($shape) && $incoming === '__EMPTY_LIST__') {
                    return [];
                }
                if (! is_array($incoming)) {
                    throw ValidationException::withMessages(['data' => 'Struktur isian tidak valid.']);
                }
                if (array_is_list($shape)) {
                    if (! array_is_list($incoming) || count($incoming) > 100) {
                        throw ValidationException::withMessages(['data' => 'Daftar tidak valid atau melebihi 100 item.']);
                    }
                    $out = [];
                    foreach ($incoming as $i => $item) {
                        $out[] = $merge($shape[0], $item, $existing[$i] ?? $shape[0], $path.'.'.$i);
                    }

                    return $out;
                }
                if (array_diff(array_keys($incoming), array_keys($shape)) || array_diff(array_keys($shape), array_keys($incoming))) {
                    throw ValidationException::withMessages(['data' => 'Isian tidak lengkap atau mencoba mengubah teks tampilan yang terkunci.']);
                }
                $out = is_array($existing) ? $existing : [];
                foreach ($shape as $key => $child) {
                    $out[$key] = $merge($child, $incoming[$key], $out[$key] ?? $child, $path.'.'.$key);
                }

                return $out;
            }

            return $incoming;
        };
        $merged = $merge($template, $input, array_replace(self::definitions()[$section]['defaults'], $current));

        return self::validateData($section, $merged);
    }

    public static function validateData(string $section, mixed $input): array
    {
        $default = self::definitions()[$section]['defaults'];
        $walk = function ($template, $value, $path) use (&$walk, $section) {
            if (is_array($template)) {
                if (array_is_list($template) && $value === '__EMPTY_LIST__') {
                    $value = [];
                }
                if (! is_array($value)) {
                    throw ValidationException::withMessages(['data.'.$path => 'Struktur isian tidak valid.']);
                }
                if (array_is_list($template)) {
                    if (! array_is_list($value) || count($value) > 100) {
                        throw ValidationException::withMessages(['data.'.$path => 'Maksimal 100 item per daftar.']);
                    }

                    return array_map(fn ($v) => $walk($template[0], $v, $path), $value);
                }
                if (array_diff(array_keys($value), array_keys($template))) {
                    throw ValidationException::withMessages(['data.'.$path => 'Kolom tidak dikenal.']);
                }
                $out = [];
                foreach ($template as $k => $v) {
                    if (! array_key_exists($k, $value)) {
                        throw ValidationException::withMessages(['data.'.$path => 'Kolom wajib belum lengkap.']);
                    }
                    $out[$k] = $walk($v, $value[$k], $path.'.'.$k);
                }

                return $out;
            }
            if ($value === null) {
                $value = '';
            }
            if (! is_string($value) || mb_strlen($value) > 20000) {
                throw ValidationException::withMessages(['data.'.$path => 'Isian harus berupa teks maksimal 20.000 karakter.']);
            }
            if (preg_match('/\.(image|icon|logo)$|(^|\.)images\./', $path)) {
                $exists = preg_match('/^[a-zA-Z0-9._-]+$/D', $value) && is_file(public_path('assets/desa-salam/images/'.$value));
                $upload = str_starts_with($value, 'cms/') && MediaAsset::where('path', $value)->where('section', $section)->exists();
                if (! $exists && ! $upload) {
                    throw ValidationException::withMessages(['data.'.$path => 'Pilih gambar yang tersedia atau unggah gambar baru pada modul ini.']);
                }
            }

            return $value;
        };
        $out = $walk($default, $input, '');
        self::validateContacts($out);
        if (isset($out['officials'])) {
            $out['officials'] = self::filledOfficials($out['officials'], $default['officials'][0]);
        }
        foreach (['news', 'potentials', 'products', 'gallery', 'services'] as $list) {
            if (isset($out[$list])) {
                $seen = [];
                foreach ($out[$list] as &$item) {
                    $label = $list === 'gallery' ? 'caption' : 'title';
                    if (trim($item[$label] ?? '') === '') {
                        throw ValidationException::withMessages(['data' => 'Judul / keterangan item tidak boleh kosong.']);
                    }
                    $idKey = $list === 'news' ? 'slug' : (isset($item['id']) ? 'id' : null);
                    if ($idKey) {
                        $id = $item[$idKey];
                        if (($list === 'news' && $id === 'terkini') || ! preg_match('/^[a-zA-Z0-9_-]+$/D', $id) || isset($seen[$id])) {
                            throw ValidationException::withMessages(['data' => 'Kode atau slug harus unik dan hanya berisi huruf, angka, tanda hubung, atau garis bawah.']);
                        }
                        $seen[$id] = true;
                    }
                }
                unset($item);
            }
        }

        return $out;
    }
}
