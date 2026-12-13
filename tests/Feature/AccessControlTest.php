<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Comment;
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
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Dashboard')
            ->assertSee('name="search"', false)
            ->assertDontSee('Total Karya')
            ->assertSee('Karya Publik Siswa A')
            ->assertDontSee('Karya Draft Rahasia A');
        $this->get('/works')->assertStatus(200)->assertSee('Karya Publik Siswa A')->assertDontSee('Karya Draft Rahasia A');
        $this->get('/works?search=Publik')->assertStatus(200)->assertSee('Karya Publik Siswa A');
        $this->get('/categories')->assertStatus(200)->assertSee('Poster');
        $this->get('/categories/poster')->assertStatus(200)->assertSee('Karya Publik Siswa A')->assertDontSee('Karya Draft Rahasia A');
        $this->get('/works/' . $this->publishedWork->id)->assertStatus(200)->assertSee('Karya Publik Siswa A');
        $this->get('/user/' . $this->siswaA->username)->assertStatus(200)->assertSee('Karya Publik Siswa A')->assertDontSee('Karya Draft Rahasia A');
    }

    public function test_work_comments_are_paginated_and_total_count_is_preserved(): void
    {
        foreach (range(1, 12) as $number) {
            $comment = Comment::create([
                'work_id' => $this->publishedWork->id,
                'user_id' => $this->siswaB->id,
                'body' => "Komentar {$number}",
            ]);
            $comment->forceFill([
                'created_at' => now()->subMinutes($number),
                'updated_at' => now()->subMinutes($number),
            ])->save();
        }

        $this->get('/works/' . $this->publishedWork->id)
            ->assertOk()
            ->assertSee('Komentar & Umpan Balik (12)', false)
            ->assertSee('Komentar 1')
            ->assertDontSee('Komentar 12')
            ->assertSee('page=2', false);

        $this->get('/works/' . $this->publishedWork->id . '?page=2')
            ->assertOk()
            ->assertSee('Komentar 12');
    }

    public function test_work_statistics_are_shown_on_my_works_page_for_the_current_user(): void
    {
        $this->publishedWork->update(['likes_count' => 3, 'views_count' => 7]);
        $this->draftWork->update(['likes_count' => 2, 'views_count' => 5]);

        Work::create([
            'user_id' => $this->siswaB->id,
            'category_id' => $this->category->id,
            'judul' => 'Karya Siswa B',
            'deskripsi' => 'Deskripsi karya milik siswa B.',
            'file_karya' => 'sample_poster.jpg',
            'thumbnail' => 'sample_poster.jpg',
            'status' => 'published',
            'likes_count' => 100,
            'views_count' => 200,
        ]);

        $this->actingAs($this->siswaA)
            ->get('/works/my')
            ->assertOk()
            ->assertSee('Total Karya')
            ->assertSee('Apresiasi')
            ->assertSee('Total Kunjungan')
            ->assertSee('<h3 class="fw-bold mb-0 text-dark">2</h3>', false)
            ->assertSee('<h3 class="fw-bold mb-0 text-dark">5</h3>', false)
            ->assertSee('<h3 class="fw-bold mb-0 text-dark">12</h3>', false)
            ->assertDontSee('<h3 class="fw-bold mb-0 text-dark">105</h3>', false)
            ->assertDontSee('<h3 class="fw-bold mb-0 text-dark">212</h3>', false);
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

        $this->post('/logout');

        $this->post('/login', [
            'login' => ' siswaa ',
            'password' => 'password123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($this->siswaA);

        $this->actingAs($this->siswaA)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('<aside class="student-sidebar"', false)
            ->assertDontSee('<aside class="admin-sidebar"', false);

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

    public function test_student_sidebar_is_used_across_authenticated_site_pages(): void
    {
        $this->actingAs($this->siswaA);

        foreach ([
            route('dashboard'),
            route('home'),
            route('works.index'),
            route('works.my'),
            route('works.create'),
            route('profile.show'),
            route('profile.edit'),
            route('settings.index'),
            route('bookmarks.index'),
        ] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('<aside class="student-sidebar"', false)
                ->assertDontSee('href="' . route('dashboard') . '"', false)
                ->assertDontSee('Moderasi Karya')
                ->assertDontSee('Dashboard Admin');
        }
    }

    public function test_admin_login_redirects_to_admin_dashboard_and_can_manage_everything(): void
    {
        $this->post('/login', [
            'login' => 'admin@test.com',
            'password' => 'password123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->actingAs($this->admin)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('Manajemen Karya')
            ->assertSee('Kategori')
            ->assertSee('Data Siswa')
            ->assertDontSee('Moderasi Karya')
            ->assertSee('Pengaturan Akun')
            ->assertDontSee('Lihat Website')
            ->assertSee('Logout');
        $this->actingAs($this->admin)->get('/admin/works')->assertStatus(200)->assertSee('Karya Draft Rahasia A');
        $this->actingAs($this->admin)->get('/admin/categories')->assertStatus(200);
        $this->actingAs($this->admin)->get('/admin/users')->assertStatus(200);
        $this->actingAs($this->admin)->get('/settings')->assertOk()->assertSee('admin-sidebar');
        $this->actingAs($this->admin)->get('/profile/edit')->assertOk()->assertSee('admin-sidebar');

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

    public function test_registration_forces_siswa_role_and_comments_bookmarks_work(): void
    {
        $this->post('/register', [
            'nama_lengkap' => 'Siswa Baru',
            'email' => 'baru@test.com',
            'username' => 'siswabaru',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
        ])->assertRedirect(route('dashboard'));

        $newUser = User::where('email', 'baru@test.com')->firstOrFail();
        $this->assertEquals('siswa', $newUser->role);

        // Comment & bookmark on published work
        $this->actingAs($this->siswaB)
            ->post('/works/' . $this->publishedWork->id . '/comments', ['body' => 'Karya bagus sekali!'])
            ->assertRedirect();
        $this->assertDatabaseHas('comments', ['work_id' => $this->publishedWork->id, 'body' => 'Karya bagus sekali!']);

        $this->actingAs($this->siswaB)
            ->post('/works/' . $this->publishedWork->id . '/bookmark')
            ->assertOk()
            ->assertJson(['saved' => true]);
        $this->actingAs($this->siswaB)
            ->get('/bookmarks')
            ->assertOk()
            ->assertSee($this->publishedWork->judul);

        // Sort and static pages
        $this->get('/works?sort=terpopuler')->assertOk();
        $this->get('/syarat-ketentuan')->assertOk();
        $this->get('/kontak')->assertOk();
    }
}
