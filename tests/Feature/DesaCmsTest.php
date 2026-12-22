<?php

namespace Tests\Feature;

use App\Models\SiteContent as Content;
use App\Models\User;
use App\Support\SiteContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DesaCmsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->artisan('desa:install')->assertExitCode(0);
    }

    private function account(): User
    {
        return User::factory()->create(['role' => 'administrator', 'is_active' => true, 'auth_version' => 1, 'password' => 'UjiPassword12345']);
    }

    private function loginAs(User $user): static
    {
        $this->actingAs($user)->withSession(['admin_auth_version' => $user->auth_version]);

        return $this;
    }

    public function test_guests_cannot_open_any_admin_endpoint_or_legacy_preview(): void
    {
        foreach (['/admin', '/admin/konten/berita', '/admin/pengguna', '/pratinjau-admin', '/pratinjau-admin/pengguna-admin', '/pratinjau-admin/penduduk'] as $url) {
            $this->get($url)->assertRedirect('/admin/login');
        }
        $this->put('/admin/konten/berita', [])->assertRedirect('/admin/login');
        $this->post('/admin/media/berita', [])->assertRedirect('/admin/login');
    }

    public function test_every_public_page_and_each_authorized_editor_render(): void
    {
        foreach (['/', '/profil', '/potensi', '/layanan', '/berita', '/umkm', '/galeri', '/ulasan', '/berita/musyawarah-pembangunan', '/admin/login'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/berita/tidak-ada')->assertNotFound();
        $this->loginAs($this->account());
        $this->get('/admin')->assertOk();
        $this->get('/admin/pengguna')->assertOk();
        foreach (array_keys(SiteContent::definitions()) as $key) {
            $this->get('/admin/konten/'.$key)->assertOk();
        }
    }

    public function test_all_admins_can_read_write_upload_and_manage_accounts(): void
    {
        $this->loginAs($this->account());
        foreach (SiteContent::definitions() as $key => $def) {
            $this->get('/admin/konten/'.$key)->assertOk();
            $this->put('/admin/konten/'.$key, [
                'revision' => 1,
                'data' => SiteContent::editableData($key, $def['defaults']),
            ])->assertRedirect()->assertSessionHasNoErrors();
            $this->assertDatabaseHas('site_contents', ['section' => $key, 'revision' => 2]);
            $this->post('/admin/media/'.$key, [])->assertSessionHasErrors('image');
        }
        $this->get('/admin/pengguna')->assertOk()->assertDontSee('name="role"', false)->assertDontSee('Operator layanan');
        $this->get('/admin/ulasan')->assertOk();
        $this->get('/admin')->assertDontSee('Antrian')->assertDontSee('Antrean')->assertDontSee('Tambah Kegiatan');
    }

    public function test_old_links_redirect_without_registration_or_a_separate_agenda(): void
    {
        $this->get('/layanan/antrian')->assertRedirect('/layanan');
        $this->post('/layanan/antrian', [])->assertStatus(405);
        $this->get('/kegiatan')->assertRedirect('/berita#papan-informasi');
        $this->get('/berita/terkini')->assertRedirect('/berita');
        $this->get('/layanan')->assertSee('Magelang Smart Service')
            ->assertSee('https://play.google.com/store/apps/details?id=com.magelangkab.magelang_smart_service')
            ->assertSee('mss-google-play.svg')->assertDontSee('queue-form')->assertDontSee('Ambil Nomor');
        foreach (['/', '/profil', '/layanan', '/berita', '/galeri', '/ulasan'] as $page) {
            $this->get($page)->assertDontSee('/layanan/antrian')->assertDontSee('Agenda Desa')->assertDontSee('/kegiatan"', false);
        }
        $this->loginAs($this->account());
        $this->get('/admin/konten/kegiatan')->assertRedirect('/admin/konten/berita');
        $this->put('/admin/konten/kegiatan', [])->assertNotFound();
        $this->post('/admin/media/kegiatan', [])->assertNotFound();
        $this->get('/pratinjau-admin/kegiatan')->assertRedirect('/admin/konten/berita');
        $this->get('/pratinjau-admin/antrian-online')->assertNotFound();
    }

    public function test_notices_use_the_news_editor_board_and_article(): void
    {
        $this->loginAs($this->account());
        $this->get('/admin/konten/berita')->assertSee('Buat pengumuman');
        $row = Content::where('section', 'berita')->firstOrFail();
        $data = SiteContent::editableData('berita', $row->data);
        $data['news'][0]['title'] = 'Pertemuan warga di balai desa';
        $data['news'][0]['category'] = 'Pengumuman';
        $this->put('/admin/konten/berita', ['revision' => 1, 'data' => $data])->assertSessionHasNoErrors();
        foreach (['/', '/berita'] as $page) {
            $this->get($page)->assertSeeInOrder(['id="papan-informasi"', 'Pertemuan warga di balai desa'], false);
        }
        $this->get('/berita/musyawarah-pembangunan')->assertSee('Pertemuan warga di balai desa');
    }

    public function test_login_logout_inactive_account_and_throttling(): void
    {
        $u = $this->account();
        $this->post('/admin/login', ['email' => $u->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->post('/admin/login', ['email' => $u->email, 'password' => 'UjiPassword12345'])->assertRedirect('/admin');
        $this->assertAuthenticatedAs($u);
        $this->post('/admin/logout')->assertRedirect('/admin/login');
        $this->assertGuest();
        $u->is_active = false;
        $u->save();
        $this->post('/admin/login', ['email' => $u->email, 'password' => 'UjiPassword12345'])->assertSessionHasErrors('email');
        $this->assertGuest();
        for ($i = 0; $i < 6; $i++) {
            $this->post('/admin/login', ['email' => 'unknown@example.test', 'password' => 'bad'])->assertSessionHasErrors('email');
        }
    }

    public function test_saved_news_updates_home_listing_and_article_without_raw_html(): void
    {
        $this->loginAs($this->account());
        $row = Content::where('section', 'berita')->first();
        $data = SiteContent::editableData($row->section, $row->data);
        $data['news'][0]['title'] = 'Berita Baru <script>alert(1)</script>';
        $this->put('/admin/konten/berita', ['revision' => $row->revision, 'data' => $data])->assertSessionHasNoErrors();
        foreach (['/', '/berita', '/berita/musyawarah-pembangunan'] as $url) {
            $this->get($url)->assertSee('Berita Baru &lt;script&gt;alert(1)&lt;/script&gt;', false)->assertDontSee('<script>alert(1)</script>', false);
        }
        $this->assertDatabaseHas('audit_logs', ['section' => 'berita', 'action' => 'update']);
    }

    public function test_stale_revisions_and_unknown_fields_are_rejected(): void
    {
        $this->loginAs($this->account());
        $row = Content::where('section', 'beranda')->first();
        $data = SiteContent::editableData($row->section, $row->data);
        $this->put('/admin/konten/beranda', ['revision' => 99, 'data' => $data])->assertSessionHasErrors('revision');
        $data['role'] = 'administrator';
        $this->put('/admin/konten/beranda', ['revision' => 1, 'data' => $data])->assertSessionHasErrors();
        $this->assertSame(1, $row->fresh()->revision);
    }

    public function test_images_validate_upload_scope_and_render_saved_upload(): void
    {
        Storage::fake('public');
        $this->loginAs($this->account());
        $response = $this->postJson('/admin/media/berita', ['image' => UploadedFile::fake()->image('foto.jpg', 100, 100)]);
        $response->assertOk();
        $path = $response->json('path');
        Storage::disk('public')->assertExists($path);
        $row = Content::where('section', 'berita')->first();
        $data = SiteContent::editableData($row->section, $row->data);
        $data['news'][0]['image'] = $path;
        $this->put('/admin/konten/berita', ['revision' => 1, 'data' => $data])->assertSessionHasNoErrors();
        $this->get('/')->assertSee('/storage/'.$path, false);
        $data['news'][0]['image'] = '../../.env';
        $this->put('/admin/konten/berita', ['revision' => 2, 'data' => $data])->assertSessionHasErrors();
        $data['news'][0]['image'] = 'https://evil.test/a.jpg';
        $this->put('/admin/konten/berita', ['revision' => 2, 'data' => $data])->assertSessionHasErrors();
        $this->postJson('/admin/media/berita', ['image' => UploadedFile::fake()->createWithContent('bad.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>')])->assertUnprocessable();
        $other = Content::where('section', 'galeri')->first();
        $g = SiteContent::editableData($other->section, $other->data);
        $g['gallery'][0]['image'] = $path;
        $this->put('/admin/konten/galeri', ['revision' => 1, 'data' => $g])->assertSessionHasErrors();
    }

    public function test_deleting_all_news_is_supported_and_installer_never_resets_content(): void
    {
        $this->loginAs($this->account());
        $row = Content::where('section', 'berita')->first();
        $data = SiteContent::editableData($row->section, $row->data);
        $data['news'] = '__EMPTY_LIST__';
        $this->put('/admin/konten/berita', ['revision' => 1, 'data' => $data])->assertSessionHasNoErrors();
        $this->artisan('desa:install');
        foreach (['/', '/berita'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->assertSame([], Content::where('section', 'berita')->first()->data['news']);
        $this->get('/berita/musyawarah-pembangunan')->assertNotFound();
    }

    public function test_new_account_has_full_access_and_no_role_selector_or_override(): void
    {
        $this->loginAs($this->account());
        $payload = ['name' => 'Admin Desa', 'email' => 'desa@example.test', 'is_active' => 1, 'password' => 'AkunUjiBaru123', 'password_confirmation' => 'AkunUjiBaru123'];
        $this->post('/admin/pengguna', $payload + ['role' => 'operator'])->assertSessionHasErrors('role');
        $this->post('/admin/pengguna', $payload)->assertRedirect()->assertSessionHasNoErrors();
        $user = User::where('email', $payload['email'])->firstOrFail();
        $this->assertTrue(Hash::check($payload['password'], $user->password));
        $this->assertSame('administrator', $user->role);
        $this->loginAs($user);
        foreach (['/admin/konten/pengaturan', '/admin/pengguna', '/admin/ulasan', '/admin/konten/layanan'] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_admin_cannot_disable_self_and_old_sessions_are_revoked(): void
    {
        $admin = $this->account();
        $this->loginAs($admin);
        $this->put('/admin/pengguna/'.$admin->id, ['name' => $admin->name, 'email' => $admin->email, 'is_active' => 0])->assertSessionHasErrors('is_active');
        $other = $this->account();
        $this->put('/admin/pengguna/'.$other->id, ['name' => $other->name, 'email' => $other->email, 'is_active' => 0])->assertSessionHasNoErrors();
        $this->assertFalse($other->fresh()->is_active);
        $this->assertSame(2, $other->fresh()->auth_version);
        $this->actingAs($other->fresh())->withSession(['admin_auth_version' => 1]);
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->assertGuest();
    }

    public function test_required_fields_duplicate_slugs_and_empty_arrays_are_validated(): void
    {
        $this->loginAs($this->account());
        $data = SiteContent::editableData('berita', Content::where('section', 'berita')->first()->data);
        $data['news'][1]['slug'] = $data['news'][0]['slug'];
        $this->put('/admin/konten/berita', ['revision' => 1, 'data' => $data])->assertSessionHasErrors();
        unset($data['news']);
        $this->put('/admin/konten/berita', ['revision' => 1, 'data' => $data])->assertSessionHasErrors();
    }

    public function test_editor_focuses_on_important_content_and_preserves_locked_copy(): void
    {
        $this->loginAs($this->account());
        $row = Content::where('section', 'beranda')->first();
        $original = $row->data;
        $data = SiteContent::editableData('beranda', $original);
        $this->get('/admin/konten/beranda')->assertOk()
            ->assertDontSee('name="data[texts][text_2]"', false)
            ->assertDontSee('name="data[stats][0][icon]"', false)
            ->assertDontSee('name="data[pageTitle]"', false)
            ->assertSee('name="data[stats][0][value]"', false);
        $data['stats'][0]['value'] = '8.125';
        $data['texts']['text_5'] = 'Deskripsi desa yang diperbarui';
        $this->put('/admin/konten/beranda', ['revision' => 1, 'data' => $data])->assertSessionHasNoErrors();
        $this->get('/')->assertSee('8.125')->assertSee('Deskripsi desa yang diperbarui')->assertSee('Selamat Datang');
        $saved = $row->fresh()->data;
        $this->assertSame($original['texts']['text_2'], $saved['texts']['text_2']);
        $this->assertSame($original['stats'][0]['icon'], $saved['stats'][0]['icon']);
        $data['texts']['text_2'] = 'Perubahan label yang terkunci';
        $this->put('/admin/konten/beranda', ['revision' => 2, 'data' => $data])->assertSessionHasErrors();
        $this->assertSame(2, $row->fresh()->revision);
        $row = Content::where('section', 'pengaturan')->first();
        $data = SiteContent::editableData('pengaturan', $row->data);
        $data['identity']['name'] = 'Desa Salam Sejahtera';
        $data['identity']['logo'] = 'pertanian.webp';
        $this->put('/admin/konten/pengaturan', ['revision' => 1, 'data' => $data])->assertSessionHasNoErrors();
        $this->get('/')->assertSee('Desa Salam Sejahtera')->assertSee('assets/desa-salam/images/pertanian.webp', false);
    }

    public function test_admin_updates_shared_hours_and_accesses_settings(): void
    {
        $this->loginAs($this->account());
        $row = Content::where('section', 'layanan')->first();
        $data = SiteContent::editableData($row->section, $row->data);
        $data['schedule']['monday_hours'] = '09.00 – 13.00 WIB';
        $this->put('/admin/konten/layanan', ['revision' => 1, 'data' => $data])->assertSessionHasNoErrors();
        foreach (['/', '/layanan'] as $url) {
            $this->get($url)->assertSee('09.00 – 13.00 WIB');
        }
        $this->get('/pratinjau-admin/berita')->assertRedirect('/admin/konten/berita');
        $this->get('/pratinjau-admin/pengguna-admin')->assertRedirect('/admin/pengguna');
        $this->get('/admin/pengguna')->assertOk();
    }

    public function test_csrf_is_required_outside_the_testing_environment(): void
    {
        $this->app->detectEnvironment(fn () => 'local');
        $this->post('/admin/login', ['email' => 'account@example.test', 'password' => 'Invalid12345'])->assertStatus(419);
    }

    public function test_profile_updates_keep_fixed_labels_and_statistics_reject_non_numbers(): void
    {
        $this->loginAs($this->account());
        $row = Content::where('section', 'profil')->first();
        $before = $row->data;
        $data = SiteContent::editableData('profil', $before);
        $data['village']['vision'] = 'Visi desa yang diperbarui';
        $data['village']['mission'] = 'Misi desa yang diperbarui';
        $this->put('/admin/konten/profil', ['revision' => 1, 'data' => $data])->assertSessionHasNoErrors();
        $this->get('/profil')->assertSee('Visi desa yang diperbarui')->assertSee('Misi desa yang diperbarui');
        $this->assertSame($before['texts'], $row->fresh()->data['texts']);
        $data = SiteContent::editableData('beranda', Content::where('section', 'beranda')->first()->data);
        $data['stats'][0]['value'] = 'bukan angka';
        $this->put('/admin/konten/beranda', ['revision' => 1, 'data' => $data])->assertSessionHasErrors();
    }

    public function test_contacts_and_product_whatsapp_are_optional_validated_and_linked(): void
    {
        $this->loginAs($this->account());
        // Produk lama yang tersimpan sebelum kolom WhatsApp ada tetap dapat dibuka dan disimpan.
        $umkm = Content::where('section', 'umkm')->first();
        $old = $umkm->data;
        foreach ($old['products'] as &$product) {
            unset($product['whatsapp']);
        }
        unset($product);
        $umkm->update(['data' => $old]);
        $settings = Content::where('section', 'pengaturan')->first();
        $settings->update(['data' => array_diff_key($settings->data, ['contact' => true])]);
        foreach (['/', '/umkm', '/layanan'] as $url) {
            $this->get($url)->assertOk()->assertDontSee('https://wa.me/', false)->assertDontSee('contact-links', false);
        }
        $this->get('/admin/konten/umkm')->assertOk()->assertSee('name="data[products][0][whatsapp]"', false);

        $products = SiteContent::editableData('umkm', $old);
        $products['products'][0]['whatsapp'] = 'bukan nomor';
        $this->put('/admin/konten/umkm', ['revision' => 1, 'data' => $products])->assertSessionHasErrors();
        $products['products'][0]['whatsapp'] = '0812-0000-0000';
        $this->put('/admin/konten/umkm', ['revision' => 1, 'data' => $products])->assertSessionHasNoErrors();
        $html = $this->get('/umkm')->assertSee('https://wa.me/6281200000000?text=Halo', false)->getContent();
        $this->assertSame(1, substr_count($html, 'https://wa.me/'));
        // Produk tanpa nomor tetap menampilkan tombol, tetapi tidak menautkan ke nomor mana pun.
        $this->assertSame(count($old['products']) - 1, substr_count($html, 'data-no-whatsapp='));

        $data = SiteContent::editableData('pengaturan', $settings->fresh()->data);
        foreach (['phone' => 'abc', 'whatsapp' => '123', 'email' => 'salah', 'maps' => 'javascript:alert(1)'] as $key => $value) {
            $bad = $data;
            $bad['contact'][$key] = $value;
            $this->put('/admin/konten/pengaturan', ['revision' => 1, 'data' => $bad])->assertSessionHasErrors();
        }
        $data['contact'] = ['phone' => '(0293) 000000', 'whatsapp' => '+62 812 0000 0000', 'email' => 'desa@example.test', 'maps' => 'https://maps.app.goo.gl/contoh'];
        $this->put('/admin/konten/pengaturan', ['revision' => 1, 'data' => $data])->assertSessionHasNoErrors();
        foreach (['/', '/layanan'] as $url) {
            $this->get($url)->assertSee('tel:0293000000', false)->assertSee('https://wa.me/6281200000000', false)
                ->assertSee('mailto:desa@example.test', false)->assertSee('https://maps.app.goo.gl/contoh', false);
        }
    }

    public function test_search_engines_are_only_allowed_in_production(): void
    {
        $this->get('/')->assertSee('noindex,nofollow', false)->assertDontSee('rel="canonical"', false);
        $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml')
            ->assertSee(route('desa-salam.umkm'))->assertSee(route('desa-salam.artikel', 'musyawarah-pembangunan'))
            ->assertDontSee('/admin');
        $this->app->detectEnvironment(fn () => 'production');
        $this->get('/')->assertDontSee('noindex', false)->assertSee('rel="canonical"', false);
        $this->get('/tidak-ada')->assertNotFound()->assertSee('Halaman tidak ditemukan')->assertSee('noindex,nofollow', false);
        $this->get('/admin/login')->assertSee('noindex,nofollow', false);
    }

    public function test_village_officials_appear_only_after_they_are_filled(): void
    {
        $this->loginAs($this->account());
        $row = Content::where('section', 'profil')->first();
        // Konten lama belum memiliki daftar perangkat desa.
        $row->update(['data' => array_diff_key($row->data, ['officials' => true])]);
        $this->get('/profil')->assertOk()->assertDontSee('id="perangkat-desa"', false);
        $this->get('/admin/konten/profil')->assertOk()->assertSee('name="data[officials][0][name]"', false);

        $data = SiteContent::editableData('profil', $row->fresh()->data);
        $blank = ['name' => '', 'position' => '', 'image' => 'foto-perangkat.svg'];
        $data['officials'] = [['position' => 'Kepala Desa'] + $blank];
        $this->put('/admin/konten/profil', ['revision' => 1, 'data' => $data])->assertSessionHasErrors();
        $data['officials'] = [['name' => 'Contoh Nama', 'position' => 'Kepala Desa'] + $blank, $blank, ['name' => '<b>Nama Kedua</b>'] + $blank];
        $this->put('/admin/konten/profil', ['revision' => 1, 'data' => $data])->assertSessionHasNoErrors();
        $this->assertCount(2, $row->fresh()->data['officials']);
        $this->get('/profil')->assertSee('id="perangkat-desa"', false)
            ->assertSeeInOrder(['Contoh Nama', 'Kepala Desa', '<b>Nama Kedua</b>'])->assertDontSee('<b>Nama Kedua</b>', false);
        $data['officials'] = '__EMPTY_LIST__';
        $this->put('/admin/konten/profil', ['revision' => 2, 'data' => $data])->assertSessionHasNoErrors();
        $this->get('/profil')->assertOk()->assertDontSee('id="perangkat-desa"', false);
    }
}
