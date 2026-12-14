<?php

namespace Tests\Feature;

use App\Models\CompanyProfile;
use App\Models\ContactMessage;
use App\Models\Dessert;
use App\Models\Testimonial;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UasApplicationTest extends TestCase
{
    use RefreshDatabase;

    private array $tempUploadedFiles = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    protected function tearDown(): void
    {
        foreach ($this->tempUploadedFiles as $path) {
            if (File::exists($path)) {
                File::delete($path);
            }
        }
        parent::tearDown();
    }

    public function test_all_five_public_pages_render_with_dynamic_database_content(): void
    {
        // 1. Beranda (/)
        $home = $this->get('/');
        $home->assertStatus(200);
        $home->assertSee('Crème & Co. Patisserie');
        $home->assertSee('Seni Patisserie Prancis');
        $home->assertSee('Amanda Hartono');
        $home->assertSee('UAS Rekayasa Web | Muhammad Fadel Sentosa (251011701111) - Kelas 03SIFM001 | Prodi Sistem Informasi UNPAM');

        // 2. Profil & About (/about)
        $about = $this->get('/about');
        $about->assertStatus(200);
        $about->assertSee('Chef Armand Wijaya');
        $about->assertSee('Jl. Senopati Raya No. 48');

        // 3. Katalog Menu (/menu)
        $menu = $this->get('/menu');
        $menu->assertStatus(200);
        $menu->assertSee('Burnt Basque Cheesecake');
        $menu->assertSee('Almond Croissant');

        // 4. Galeri (/gallery)
        $gallery = $this->get('/gallery');
        $gallery->assertStatus(200);
        $gallery->assertSee('Galeri Sajian Patisserie');
        $gallery->assertSee('Classic Tiramisu');

        // 5. Kontak (/contact)
        $contact = $this->get('/contact');
        $contact->assertStatus(200);
        $contact->assertSee('hello@cremeandco.id');
        $contact->assertSee('(021) 5790-4821');
    }

    public function test_menu_page_supports_search_category_status_and_price_sorting(): void
    {
        $bySearch = $this->get('/menu?q=Tiramisu');
        $bySearch->assertStatus(200);
        $bySearch->assertSee('Classic Tiramisu');
        $bySearch->assertDontSee('Pistachio Gelato');

        $byCategory = $this->get('/menu?kategori=Cheesecake');
        $byCategory->assertStatus(200);
        $byCategory->assertSee('Burnt Basque Cheesecake');
        $byCategory->assertDontSee('Almond Croissant');

        $bySort = $this->get('/menu?sort=termurah');
        $bySort->assertStatus(200);
        $bySort->assertSeeInOrder(['Almond Croissant', 'Burnt Basque Cheesecake']);
    }

    public function test_contact_form_validates_and_saves_message_to_database(): void
    {
        $invalid = $this->from('/contact')->post('/contact', [
            'nama_pengirim' => '',
            'email' => 'bukan-email',
            'subjek' => 'Hi',
            'pesan' => 'pendek',
        ]);
        $invalid->assertRedirect('/contact');
        $invalid->assertSessionHasErrors(['nama_pengirim', 'email', 'subjek', 'pesan']);

        $valid = $this->post('/contact', [
            'nama_pengirim' => 'Bima Pratama',
            'email' => 'bima.pratama@corp.id',
            'subjek' => 'Permintaan Katalog Corporate Hampers',
            'pesan' => 'Kami ingin memesan 60 box hampers patisserie untuk acara akhir tahun perusahaan.',
        ]);
        $valid->assertRedirect('/contact');
        $valid->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', [
            'nama_pengirim' => 'Bima Pratama',
            'email' => 'bima.pratama@corp.id',
            'is_read' => 0,
        ]);
    }

    public function test_admin_routes_redirect_guests_to_login(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/admin/desserts')->assertRedirect('/login');
        $this->get('/admin/desserts/create')->assertRedirect('/login');
        $this->get('/admin/desserts/export-pdf')->assertRedirect('/login');
        $this->get('/admin/desserts/export-excel')->assertRedirect('/login');
        $this->get('/admin/company-profile')->assertRedirect('/login');
        $this->get('/admin/messages')->assertRedirect('/login');
        $this->get('/admin/testimonials')->assertRedirect('/login');
        $this->get('/admin/profile')->assertRedirect('/login');
    }

    public function test_login_page_shows_demo_credentials_and_footer(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('faddelsentosa@gmail.com');
        $response->assertSee('fadel');
        $response->assertSee('password123');
        $response->assertSee('Rekayasa Web | SI UNPAM');
    }

    public function test_admin_can_login_with_email_or_username_to_dashboard_and_logout(): void
    {
        $invalid = $this->from('/login')->post('/login', [
            'login' => 'fadel',
            'password' => 'wrong-password',
        ]);
        $invalid->assertRedirect('/login');
        $invalid->assertSessionHasErrors('login');
        $this->assertGuest();

        $viaEmail = $this->post('/login', [
            'login' => 'faddelsentosa@gmail.com',
            'password' => 'password123',
        ]);
        $viaEmail->assertRedirect('/admin/dashboard');
        $this->assertAuthenticated();

        $this->get('/admin/dashboard')
            ->assertStatus(200)
            ->assertSee('Dashboard Overview')
            ->assertSee('Menu per Kategori')
            ->assertSee('Pesan Belum Dibaca')
            ->assertSee('Profil Admin')
            ->assertSee('Lihat Website')
            ->assertSee('Keluar Admin')
            ->assertDontSee('API Docs');

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();

        $viaUsername = $this->post('/login', [
            'login' => 'fadel',
            'password' => 'password123',
        ]);
        $viaUsername->assertRedirect('/admin/dashboard');
        $this->assertAuthenticated();
    }

    public function test_full_dessert_crud_lifecycle_and_validation(): void
    {
        $user = User::where('username', 'fadel')->firstOrFail();
        $this->actingAs($user);

        // Validation check
        $bad = $this->from('/admin/desserts/create')->post('/admin/desserts', [
            'nama_dessert' => '',
            'kategori' => 'InvalidCat',
            'harga' => 100,
            'komposisi' => 'short',
            'status' => 'Wrong',
        ]);
        $bad->assertRedirect('/admin/desserts/create');
        $bad->assertSessionHasErrors(['nama_dessert', 'kategori', 'harga', 'komposisi', 'status', 'gambar']);

        // Store
        $img1 = UploadedFile::fake()->image('paris-brest.jpg', 800, 600);
        $this->post('/admin/desserts', [
            'nama_dessert' => 'Paris-Brest Hazelnut',
            'kategori' => 'Choux & Eclair',
            'harga' => 49000,
            'status' => 'Tersedia',
            'deskripsi_singkat' => 'Choux ring isi praline hazelnut.',
            'komposisi' => 'Choux pastry panggang, praline hazelnut murni, diplomat cream.',
            'gambar' => $img1,
        ])->assertRedirect('/admin/desserts')->assertSessionHas('success');

        $created = Dessert::where('nama_dessert', 'Paris-Brest Hazelnut')->firstOrFail();
        $path1 = public_path('uploads/desserts/' . $created->gambar);
        $this->tempUploadedFiles[] = $path1;
        $this->assertFileExists($path1);

        // Update with replacement image
        $img2 = UploadedFile::fake()->image('paris-brest-v2.png', 800, 600);
        $this->put("/admin/desserts/{$created->id_dessert}", [
            'nama_dessert' => 'Paris-Brest Royale',
            'kategori' => 'Choux & Eclair',
            'harga' => 54000,
            'status' => 'Habis',
            'deskripsi_singkat' => 'Edisi spesial praline Piedmont.',
            'komposisi' => 'Choux pastry panggang, praline Piedmont, diplomat cream, edible gold.',
            'gambar' => $img2,
        ])->assertRedirect('/admin/desserts')->assertSessionHas('success');

        $created->refresh();
        $path2 = public_path('uploads/desserts/' . $created->gambar);
        $this->tempUploadedFiles[] = $path2;
        $this->assertFileDoesNotExist($path1);
        $this->assertFileExists($path2);

        // Destroy
        $this->delete("/admin/desserts/{$created->id_dessert}")
            ->assertRedirect('/admin/desserts')
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('desserts', ['id_dessert' => $created->id_dessert]);
        $this->assertFileDoesNotExist($path2);
    }

    public function test_export_pdf_and_excel_return_valid_corporate_downloads(): void
    {
        $user = User::where('username', 'fadel')->firstOrFail();
        $this->actingAs($user);

        $pdfRes = $this->get('/admin/desserts/export-pdf');
        $pdfRes->assertStatus(200);
        $this->assertStringContainsString('application/pdf', (string) $pdfRes->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF-', $pdfRes->getContent());

        $excelRes = $this->get('/admin/desserts/export-excel');
        $excelRes->assertStatus(200);
        $this->assertStringContainsString('application/vnd.ms-excel', (string) $excelRes->headers->get('content-type'));
    }

    public function test_admin_can_manage_company_profile_messages_testimonials_and_own_profile(): void
    {
        $user = User::where('username', 'fadel')->firstOrFail();
        $this->actingAs($user);

        // 1. Company Profile
        $this->get('/admin/company-profile')->assertStatus(200);
        $this->put('/admin/company-profile', [
            'nama_perusahaan' => 'Crème & Co. Patisserie',
            'tagline' => 'Tagline Baru Luxury Atelier Jakarta',
            'deskripsi_hero' => 'Deskripsi hero yang diperbarui oleh admin untuk pengujian.',
            'tentang_kami' => 'Cerita lengkap perusahaan yang telah diperbarui oleh administrator.',
            'visi' => 'Visi perusahaan terbaru untuk patisserie Indonesia.',
            'misi' => "Menjaga mutu bahan impor.\nMelayani korporat secara prima.",
            'tahun_berdiri' => '2019',
            'alamat' => 'Jl. Senopati Raya No. 48, Kebayoran Baru, Jakarta Selatan',
            'telepon' => '(021) 5790-4821',
            'email' => 'hello@cremeandco.id',
            'jam_operasional' => 'Senin – Minggu, 08.00 – 21.00 WIB',
            'instagram' => '@cremeandco.patisserie',
        ])->assertRedirect('/admin/company-profile')->assertSessionHas('success');

        $this->get('/')->assertSee('Tagline Baru Luxury Atelier Jakarta');
        $this->get('/about')->assertSee('Cerita lengkap perusahaan yang telah diperbarui oleh administrator.');

        // 2. Contact Messages
        $this->get('/admin/messages')->assertStatus(200)->assertSee('Nadia Kusuma');
        $unread = ContactMessage::where('is_read', false)->firstOrFail();
        $this->patch("/admin/messages/{$unread->id}/read")->assertRedirect('/admin/messages');
        $this->assertTrue($unread->fresh()->is_read);
        $this->delete("/admin/messages/{$unread->id}")->assertRedirect('/admin/messages');
        $this->assertDatabaseMissing('contact_messages', ['id' => $unread->id]);

        // 3. Testimonials
        $this->get('/admin/testimonials')->assertStatus(200);
        $this->post('/admin/testimonials', [
            'nama_klien' => 'Tania Wijaya',
            'jabatan' => 'VP Marketing, Luminance',
            'rating' => 5,
            'isi_testimoni' => 'Pelayanan dan kualitas dessert selalu melampaui ekspektasi acara direksi kami.',
        ])->assertRedirect('/admin/testimonials')->assertSessionHas('success');

        $testi = Testimonial::where('nama_klien', 'Tania Wijaya')->firstOrFail();
        $this->get('/')->assertSee('Tania Wijaya');
        $this->delete("/admin/testimonials/{$testi->id}")->assertRedirect('/admin/testimonials');
        $this->assertDatabaseMissing('testimonials', ['id' => $testi->id]);

        // 4. Admin Profile
        $this->get('/admin/profile')->assertStatus(200);
        $this->put('/admin/profile', [
            'name' => 'Muhammad Fadel Sentosa',
            'username' => 'fadel',
            'email' => 'faddelsentosa@gmail.com',
            'current_password' => 'password123',
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ])->assertRedirect('/admin/profile')->assertSessionHas('success');

        $this->assertTrue(Hash::check('newpass123', $user->fresh()->password));
    }

    public function test_menu_detail_page_and_admin_api_docs_render_properly(): void
    {
        $dessert = Dessert::firstOrFail();

        $this->get('/menu/' . $dessert->id_dessert)
            ->assertStatus(200)
            ->assertSee($dessert->nama_dessert)
            ->assertSee($dessert->komposisi);

        $this->get('/admin/api-docs')->assertRedirect('/login');

        $user = User::where('username', 'fadel')->firstOrFail();
        $this->actingAs($user)
            ->get('/admin/api-docs')
            ->assertStatus(200)
            ->assertSee('Test GET /api/desserts')
            ->assertSee('/api/company-profile');
    }

    public function test_public_rest_api_endpoints_return_standard_json(): void
    {
        // GET /api/desserts + filters + sort
        $list = $this->getJson('/api/desserts?search=Tiramisu');
        $list->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonFragment(['nama_dessert' => 'Classic Tiramisu']);

        $sorted = $this->getJson('/api/desserts?kategori=Cheesecake&status=Tersedia&sort=termurah');
        $sorted->assertStatus(200)->assertJsonPath('success', true);

        // GET /api/desserts/{id} (200 & 404)
        $first = Dessert::firstOrFail();
        $this->getJson('/api/desserts/' . $first->id_dessert)
            ->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.nama_dessert', $first->nama_dessert);

        $this->getJson('/api/desserts/999999')
            ->assertStatus(404)
            ->assertJsonPath('success', false);

        // GET /api/company-profile & /api/testimonials
        $this->getJson('/api/company-profile')
            ->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.nama_perusahaan', 'Crème & Co. Patisserie');

        $this->getJson('/api/testimonials')
            ->assertStatus(200)
            ->assertJsonPath('success', true);

        // POST /api/contact (422 & 201)
        $this->postJson('/api/contact', [])
            ->assertStatus(422)
            ->assertJsonPath('success', false);

        $this->postJson('/api/contact', [
            'nama_pengirim' => 'API Client',
            'email' => 'client@api.test',
            'subjek' => 'Testing API Contact',
            'pesan' => 'Pesan uji coba REST API contact Crème & Co.',
        ])->assertStatus(201)->assertJsonPath('success', true);

        $this->assertDatabaseHas('contact_messages', ['email' => 'client@api.test']);
    }

    public function test_protected_rest_api_auth_and_dessert_crud_lifecycle(): void
    {
        // Unauthenticated requests return 401
        $this->getJson('/api/me')->assertStatus(401)->assertJsonPath('success', false);
        $this->postJson('/api/desserts', [])->assertStatus(401)->assertJsonPath('success', false);

        // Invalid login returns 401
        $this->postJson('/api/login', [
            'login' => 'fadel',
            'password' => 'wrong',
        ])->assertStatus(401)->assertJsonPath('success', false);

        // Valid login via username returns Bearer token
        $loginRes = $this->postJson('/api/login', [
            'login' => 'fadel',
            'password' => 'password123',
        ]);
        $loginRes->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.user.username', 'fadel');

        $token = $loginRes->json('data.token');
        $this->assertNotEmpty($token);

        // GET /api/me with Bearer token
        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/me')
            ->assertStatus(200)
            ->assertJsonPath('data.email', 'faddelsentosa@gmail.com');

        // POST /api/desserts (422 then 201)
        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/desserts', [])
            ->assertStatus(422)
            ->assertJsonPath('success', false);

        $img = UploadedFile::fake()->image('api-mille.jpg', 800, 600);
        $createRes = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->post('/api/desserts', [
                'nama_dessert' => 'API Mille Feuille',
                'kategori' => 'Tart & Pastry',
                'harga' => 62000,
                'komposisi' => 'Puff pastry karamel renyah, vanilla bean diplomat cream.',
                'status' => 'Tersedia',
                'gambar' => $img,
            ], ['Accept' => 'application/json']);

        $createRes->assertStatus(201)->assertJsonPath('success', true);
        $createdId = $createRes->json('data.id_dessert');
        $createdFile = public_path('uploads/desserts/' . $createRes->json('data.gambar'));
        $this->tempUploadedFiles[] = $createdFile;
        $this->assertFileExists($createdFile);

        // PUT /api/desserts/{id}
        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->putJson('/api/desserts/' . $createdId, [
                'nama_dessert' => 'API Mille Feuille Royale',
                'harga' => 65000,
                'status' => 'Habis',
            ])->assertStatus(200)
            ->assertJsonPath('data.nama_dessert', 'API Mille Feuille Royale')
            ->assertJsonPath('data.harga', 65000);

        // DELETE /api/desserts/{id}
        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->deleteJson('/api/desserts/' . $createdId)
            ->assertStatus(200)
            ->assertJsonPath('success', true);
        $this->assertFileDoesNotExist($createdFile);

        // POST /api/logout revokes token
        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/logout')
            ->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/me')
            ->assertStatus(401);
    }

    public function test_twelve_desserts_detail_fields_gallery_slides_and_contact_prefill(): void
    {
        $this->assertSame(12, Dessert::query()->count());

        // All 12 menu detail pages return 200 OK
        foreach (Dessert::query()->orderBy('id_dessert')->get() as $dessert) {
            $this->get('/menu/' . $dessert->id_dessert)
                ->assertStatus(200)
                ->assertSee($dessert->nama_dessert)
                ->assertSee($dessert->porsi)
                ->assertSee($dessert->kalori)
                ->assertSee($dessert->ketahanan)
                ->assertSee($dessert->badge_label);
        }

        // Gallery renders 2 slides (6 per slide) and rich details
        $gallery = $this->get('/gallery');
        $gallery->assertStatus(200)
            ->assertSee('Slide 01 / 02')
            ->assertSee('Salted Caramel Mille-Feuille')
            ->assertSee('Dark Chocolate Lava Cake')
            ->assertSee('Detail Lengkap')
            ->assertSee('Pesan Sekarang');

        // Contact pre-fill via ?menu=
        $this->get('/contact?menu=' . urlencode('Burnt Basque Cheesecake'))
            ->assertStatus(200)
            ->assertSee('Pemesanan Menu: Burnt Basque Cheesecake');

        // REST API returns 12 items with detail fields
        $apiRes = $this->getJson('/api/desserts');
        $apiRes->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonCount(12, 'data')
            ->assertJsonFragment([
                'nama_dessert' => 'Dark Chocolate Lava Cake',
                'porsi' => '1 Pax (175g)',
                'kalori' => '390 kkal',
                'badge_label' => 'Terpopuler',
            ]);
    }
}
