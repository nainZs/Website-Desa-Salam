{{-- Menampilkan kolom isian sesuai bentuk data. File ini memanggil dirinya sendiri untuk data bertingkat. --}}
@php
    $names = [
        'title' => 'Judul',
        'subtitle' => 'Subjudul',
        'text' => 'Deskripsi singkat',
        'body' => 'Isi artikel',
        'description' => 'Deskripsi',
        'story' => 'Cerita desa',
        'vision' => 'Visi',
        'mission' => 'Misi',
        'image' => 'Gambar',
        'icon' => 'Ikon',
        'logo' => 'Logo website',
        'name' => 'Nama',
        'tagline' => 'Keterangan lokasi',
        'district' => 'Kecamatan',
        'regency' => 'Kabupaten',
        'province' => 'Provinsi',
        'code' => 'Kode desa',
        'value' => 'Angka',
        'unit' => 'Satuan',
        'label' => 'Label',
        'category' => 'Kategori',
        'caption' => 'Keterangan foto',
        'slug' => 'Alamat artikel (slug)',
        'id' => 'Kode unik',
        'owner' => 'Pemilik usaha',
        'position' => 'Jabatan',
        'phone' => 'Telepon kantor desa',
        'whatsapp' => 'Nomor WhatsApp',
        'email' => 'Email desa',
        'maps' => 'Tautan Google Maps',
        'day' => 'Tanggal (angka)',
        'month' => 'Bulan (singkatan)',
        'location' => 'Lokasi',
        'time' => 'Jam',
        'date' => 'Tanggal publikasi',
        'requirements' => 'Persyaratan',
        'monday_days' => 'Hari pelayanan utama',
        'monday_hours' => 'Jam pelayanan utama',
        'friday_days' => 'Hari pelayanan singkat',
        'friday_hours' => 'Jam pelayanan singkat',
    ];
    $hints = [
        'position' => 'Contoh: Kepala Desa, Sekretaris Desa, Kepala Dusun.',
        'phone' => 'Contoh: (0293) 123456. Kosongkan jika belum ada.',
        'whatsapp' => 'Contoh: 081234567890. Kosongkan jika belum ada.',
        'email' => 'Kosongkan jika belum ada.',
        'maps' => 'Buka lokasi di Google Maps, pilih Bagikan, lalu salin tautannya.',
    ];
    $lastKey = last(explode('.', $keypath));
    $isImage = preg_match('/(^|\.)(image|icon|logo)$|^images\./', $keypath);
    $isLong = mb_strlen((string) (is_array($template) ? '' : $template)) > 110
        || in_array($lastKey, ['body', 'description', 'text', 'story', 'mission', 'vision']);
@endphp

@if(is_array($template) && array_is_list($template))
    {{-- Daftar yang bisa ditambah, diurutkan, dan dihapus --}}
    @php
        $fixedStats = $keypath === 'stats';
        $simple = ! is_array($template[0]);
        $token = '__NEW_'.substr(md5($path), 0, 8).'__';
        $noun = ['news' => 'Publikasi', 'officials' => 'Perangkat', 'requirements' => 'Persyaratan'][$lastKey] ?? 'Item';
        $itemClass = 'cms-item'.($simple ? ' cms-item-simple' : '');
    @endphp

    @if($lastKey === 'requirements')
        <h3 class="cms-list-title">Persyaratan</h3>
    @endif

    <div class="cms-list {{ $fixedStats ? 'cms-list-stats' : '' }}" data-list data-prefix="{{ $path }}" data-token="{{ $token }}">
        <div data-items>
            @foreach(is_array($value) ? $value : [] as $i => $item)
                @php
                    $heading = is_array($item) ? ($item['title'] ?? $item['caption'] ?? $item['name'] ?? null) : null;
                    $legend = $fixedStats
                        ? (\App\Support\SiteContent::definitions()['beranda']['defaults']['stats'][$i]['label'] ?? 'Statistik')
                        : $noun.' '.((int) $i + 1).(is_string($heading) && $heading !== '' ? ' · '.$heading : '');
                @endphp
                <fieldset class="{{ $itemClass }}" data-item>
                    <legend>{{ $legend }}</legend>
                    @include('desa-salam.cms.fields', [
                        'template' => $template[0],
                        'value' => $item,
                        'path' => $path.'['.$i.']',
                        'keypath' => $keypath.'.'.$i,
                        'fieldLabel' => $simple ? $noun : '',
                        'depth' => $depth + 1,
                    ])
                    @unless($fixedStats)
                        @include('desa-salam.cms.item-actions', ['simple' => $simple])
                    @endunless
                </fieldset>
            @endforeach
        </div>

        {{-- Contoh kosong yang disalin saat tombol tambah ditekan --}}
        <template data-template>
            <fieldset class="{{ $itemClass }}" data-item>
                <legend>Item baru</legend>
                @include('desa-salam.cms.fields', [
                    'template' => $template[0],
                    'value' => $template[0],
                    'path' => $path.'['.$token.']',
                    'keypath' => $keypath.'.'.$token,
                    'fieldLabel' => $simple ? $noun : '',
                    'depth' => $depth + 1,
                ])
                @unless($fixedStats)
                    @include('desa-salam.cms.item-actions', ['simple' => $simple])
                @endunless
            </fieldset>
        </template>

        <input type="hidden" data-empty-list name="{{ $path }}" value="__EMPTY_LIST__" @disabled(is_array($value) && count($value) > 0)>
        @unless($fixedStats)
            <button type="button" class="button button-outline" data-add>+ {{ $keypath === 'news' ? 'Buat berita' : 'Tambah '.mb_strtolower($noun) }}</button>
        @endunless
    </div>
@elseif(is_array($template))
    {{-- Kelompok kolom --}}
    <div class="cms-fields">
        @foreach($template as $k => $child)
            @include('desa-salam.cms.fields', [
                'template' => $child,
                'value' => $value[$k] ?? $child,
                'path' => $path.'['.$k.']',
                'keypath' => $keypath.'.'.$k,
                'fieldLabel' => ($keypath === 'stats' || str_starts_with($keypath, 'stats.'))
                    ? 'Jumlah / luas'
                    : ($labels[$section.'.'.$keypath.'.'.$k] ?? ($names[$k] ?? ucfirst($k))),
                'depth' => $depth + 1,
            ])
        @endforeach
    </div>
@elseif(in_array($lastKey, ['id', 'slug']))
    <input type="hidden" name="{{ $path }}" value="{{ $value }}" data-auto-id>
@else
    {{-- Satu kolom --}}
    @php($fieldId = 'f-'.md5($path))
    <div class="cms-field">
        <label for="{{ $fieldId }}">{{ $fieldLabel ?: 'Isian' }}</label>
        @if($isImage)
            <img class="cms-image-preview" src="{{ \App\Support\SiteContent::image($value) }}" alt="Pratinjau gambar" data-preview>
            <select name="{{ $path }}" id="{{ $fieldId }}" data-image-select>
                @foreach($originals as $filename)
                    <option value="{{ $filename }}" @selected($value === $filename)>{{ $filename }}</option>
                @endforeach
                @foreach($media as $asset)
                    <option value="{{ $asset->path }}" @selected($value === $asset->path) data-url="{{ \App\Support\SiteContent::image($asset->path) }}">{{ $asset->name }}</option>
                @endforeach
            </select>
        @elseif($isLong)
            <textarea id="{{ $fieldId }}" name="{{ $path }}" rows="{{ mb_strlen((string) $template) > 300 ? 5 : 3 }}" maxlength="20000">{{ $value }}</textarea>
        @else
            <input
                id="{{ $fieldId }}"
                type="text"
                name="{{ $path }}"
                value="{{ $value }}"
                maxlength="20000"
                @if($section === 'berita' && str_ends_with($keypath, '.category')) list="news-categories" @endif
                @required($section === 'berita' && str_ends_with($keypath, '.title'))
                @isset($hints[$lastKey]) aria-describedby="{{ $fieldId }}-petunjuk" @endisset
            >
            @isset($hints[$lastKey])
                <small id="{{ $fieldId }}-petunjuk">{{ $hints[$lastKey] }}</small>
            @endisset
        @endif
    </div>
@endif
