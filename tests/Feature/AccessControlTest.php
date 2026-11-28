<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use App\Models\Work;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    protected Category $category;
    protected User $siswaA;
    protected User $siswaB;
    protected User $admin;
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
            'nama_lengkap' => 'Admin DKV',
            'email' => 'admin@test.com',
            'username' => 'admin1',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $this->siswaA = User::create([
            'nama_lengkap' => 'Siswa A',
            'email' => 'siswaa@test.com',
            'username' => 'siswaa',
            'password' => Hash::make('password123'),
            'role' => 'siswa',
        ]);

        $this->siswaB = User::create([
            'nama_lengkap' => 'Siswa B',
            'email' => 'siswab@test.com',
            'username' => 'siswab',
            'password' => Hash::make('password123'),
            'role' => 'siswa',
        ]);

        $this->publishedWork = Work::create([
            'user_id' => $this->siswaA->id,
            'category_id' => $this->category->id,
            'judul' => 'Karya Publik Siswa A',
            'deskripsi' => 'Deskripsi karya publik yang sangat menarik untuk dilihat.',
            'file_karya' => 'sample_poster.jpg',
            'thumbnail' => 'sample_poster.jpg',
            'status' => 'published',
        ]);

        $this->draftWork = Work::create([
            'user_id' => $this->siswaA->id,
            'category_id' => $this->category->id,
            'judul' => 'Karya Draft Rahasia A',
            'deskripsi' => 'Deskripsi karya draft yang belum dipublikasikan.',
            'file_karya' => 'sample_poster.jpg',
            'thumbnail' => 'sample_poster.jpg',
            'status' => 'draft',
        ]);
    }

    public function test_guest_can_access_public_pages_without_login(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('Karya Publik Siswa A')->assertDontSee('Karya Draft Rahasia A');
        $this->get('/works')->assertStatus(200)->assertSee('Karya Publik Siswa A')->assertDontSee('Karya Draft Rahasia A');
        $this->get('/works?search=Publik')->assertStatus(200)->assertSee('Karya Publik Siswa A');
        $this->get('/categories')->assertStatus(200)->assertSee('Poster');
        $this->get('/categories/poster')->assertStatus(200)->assertSee('Karya Publik Siswa A')->assertDontSee('Karya Draft Rahasia A');
        $this->get('/works/' . $this->publishedWork->id)->assertStatus(200)->assertSee('Karya Publik Siswa A');
        $this->get('/user/' . $this->siswaA->username)->assertStatus(200)->assertSee('Karya Publik Siswa A')->assertDontSee('Karya Draft Rahasia A');
    }

    public function test_guest_cannot_access_draft_work_or_protected_routes(): void
    {
        $this->get('/works/' . $this->draftWork->id)->assertStatus(403);

        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->get('/works/create')->assertRedirect(route('login'));
        $this->get('/works/my')->assertRedirect(route('login'));
        $this->get('/works/' . $this->publishedWork->id . '/edit')->assertRedirect(route('login'));
        $this->get('/works/' . $this->publishedWork->id . '/download')->assertRedirect(route('login'));
        $this->post('/works/' . $this->publishedWork->id . '/like')->assertRedirect(route('login'));
        $this->get('/profile')->assertRedirect(route('login'));
        $this->get('/settings')->assertRedirect(route('login'));
        $this->get('/admin/dashboard')->assertRedirect(route('login'));
    }

    public function test_siswa_login_redirects_to_user_dashboard_and_enforces_ownership(): void
    {
        $this->post('/login', [
            'login' => 'siswaa@test.com',
            'password' => 'password123',
        ])->assertRedirect(route('dashboard'));

        // Owner can view own draft and edit own work
        $this->actingAs($this->siswaA)->get('/works/' . $this->draftWork->id)->assertStatus(200);
        $this->actingAs($this->siswaA)->get('/works/' . $this->draftWork->id . '/edit')->assertStatus(200);
        $this->actingAs($this->siswaA)->post('/works/' . $this->publishedWork->id . '/like')->assertStatus(200);

        // Siswa B cannot view Siswa A's draft, cannot edit/delete Siswa A's work, cannot access admin
        $this->actingAs($this->siswaB)->get('/works/' . $this->draftWork->id)->assertStatus(403);
        $this->actingAs($this->siswaB)->get('/works/' . $this->publishedWork->id . '/edit')->assertStatus(403);
        $this->actingAs($this->siswaB)->delete('/works/' . $this->publishedWork->id)->assertStatus(403);
        $this->actingAs($this->siswaB)->get('/admin/dashboard')->assertStatus(403);
    }

    public function test_admin_login_redirects_to_admin_dashboard_and_can_manage_everything(): void
    {
        $this->post('/login', [
            'login' => 'admin@test.com',
            'password' => 'password123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->actingAs($this->admin)->get('/admin/dashboard')->assertStatus(200);
        $this->actingAs($this->admin)->get('/admin/works')->assertStatus(200)->assertSee('Karya Draft Rahasia A');
        $this->actingAs($this->admin)->get('/admin/categories')->assertStatus(200);
        $this->actingAs($this->admin)->get('/admin/users')->assertStatus(200);

        // Admin can view & edit any user's draft
        $this->actingAs($this->admin)->get('/works/' . $this->draftWork->id)->assertStatus(200);
        $this->actingAs($this->admin)->get('/works/' . $this->draftWork->id . '/edit')->assertStatus(200);

        // Admin can toggle featured & status
        $this->actingAs($this->admin)->patch('/admin/works/' . $this->publishedWork->id . '/featured')->assertRedirect();
        $this->assertTrue($this->publishedWork->fresh()->is_featured);

        // Admin can create category
        $this->actingAs($this->admin)->post('/admin/categories', ['nama_category' => 'Tipografi'])->assertRedirect();
        $this->assertDatabaseHas('categories', ['nama_category' => 'Tipografi', 'slug' => 'tipografi']);

        // Admin can update another user's role
        $this->actingAs($this->admin)->patch('/admin/users/' . $this->siswaB->id . '/role', ['role' => 'admin'])->assertRedirect();
        $this->assertEquals('admin', $this->siswaB->fresh()->role);
    }
}
