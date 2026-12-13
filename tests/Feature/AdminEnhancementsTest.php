<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use App\Models\Work;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;
use ZipArchive;

class AdminEnhancementsTest extends TestCase
{
    use RefreshDatabase;

    protected Category $category;
    protected User $admin;
    protected User $siswa;
    protected Work $publishedWork;
    protected Work $draftWork;

    protected function setUp(): void
    {
        parent::setUp();

        $this->category = Category::create([
            'nama_category' => 'Poster',
            'slug' => 'poster',
        ]);

        $this->admin = User::create([
            'nama_lengkap' => 'Admin Test',
            'email' => 'admin-ext@test.com',
            'username' => 'adminext',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $this->siswa = User::create([
            'nama_lengkap' => 'Budi Santoso',
            'email' => 'budi@test.com',
            'username' => 'budisantoso',
            'password' => Hash::make('password123'),
            'role' => 'siswa',
            'sekolah' => 'SMK Negeri 1',
        ]);

        $this->publishedWork = Work::create([
            'user_id' => $this->siswa->id,
            'category_id' => $this->category->id,
            'judul' => 'Poster Publikasi',
            'deskripsi' => 'Poster untuk pengujian halaman detail kategori.',
            'file_karya' => 'sample_poster.jpg',
            'thumbnail' => 'sample_poster.jpg',
            'status' => 'published',
        ]);

        $this->draftWork = Work::create([
            'user_id' => $this->siswa->id,
            'category_id' => $this->category->id,
            'judul' => 'Poster Draft Admin',
            'deskripsi' => 'Poster draft untuk pengujian admin.',
            'file_karya' => 'sample_poster.jpg',
            'thumbnail' => 'sample_poster.jpg',
            'status' => 'draft',
        ]);
    }

    public function test_admin_tables_include_datatables_assets_and_markers(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.works.index'))
            ->assertOk()
            ->assertSee('data-datatable', false)
            ->assertSee('dataTables.bootstrap5', false);

        $this->actingAs($this->admin)
            ->get(route('admin.categories.index'))
            ->assertOk()
            ->assertSee('data-datatable', false)
            ->assertSee(route('admin.categories.show', $this->category->id), false);

        $this->actingAs($this->admin)
            ->get(route('admin.users.index', ['role' => 'siswa']))
            ->assertOk()
            ->assertSee('data-datatable', false)
            ->assertSee('Export Excel');
    }

    public function test_admin_can_view_category_detail_with_related_works(): void
    {
        $otherCategory = Category::create([
            'nama_category' => 'Ilustrasi',
            'slug' => 'ilustrasi',
        ]);

        Work::create([
            'user_id' => $this->siswa->id,
            'category_id' => $otherCategory->id,
            'judul' => 'Ilustrasi Kategori Lain',
            'deskripsi' => 'Tidak boleh muncul di kategori Poster.',
            'file_karya' => 'sample_ilustrasi.jpg',
            'thumbnail' => 'sample_ilustrasi.jpg',
            'status' => 'published',
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.categories.show', $this->category->id))
            ->assertOk()
            ->assertSee('Poster')
            ->assertSee('Poster Publikasi')
            ->assertSee('Poster Draft Admin')
            ->assertDontSee('Ilustrasi Kategori Lain')
            ->assertSee('data-datatable', false);
    }

    public function test_admin_can_export_student_data_as_valid_xlsx(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.users.export', ['role' => 'siswa']));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $response->assertDownload();

        $file = $response->getFile();
        $this->assertNotFalse($file);

        $zip = new ZipArchive;
        $this->assertTrue($zip->open($file->getPathname()) === true);

        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();

        $this->assertIsString($sheetXml);
        $this->assertStringContainsString('Budi Santoso', $sheetXml);
        $this->assertStringContainsString('budi@test.com', $sheetXml);
        $this->assertStringContainsString('SMK Negeri 1', $sheetXml);
        $this->assertStringNotContainsString('admin-ext@test.com', $sheetXml);
    }

    public function test_siswa_cannot_export_users_or_view_admin_category_detail(): void
    {
        $this->actingAs($this->siswa)
            ->get(route('admin.users.export', ['role' => 'siswa']))
            ->assertForbidden();

        $this->actingAs($this->siswa)
            ->get(route('admin.categories.show', $this->category->id))
            ->assertForbidden();
    }
}
