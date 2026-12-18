<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SkillPathCoreTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        $admin = User::factory()->create();
        DB::table('users')->where('user_id', $admin->user_id)->update(['role' => 'admin']);
        return $admin->fresh();
    }

    public function test_security_headers_are_present_on_responses(): void
    {
        $response = $this->get('/robots.txt');

        $response->assertStatus(200);
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $this->assertStringContainsString("object-src 'none'", (string) $response->headers->get('Content-Security-Policy'));
        $this->assertStringContainsString("form-action 'self'", (string) $response->headers->get('Content-Security-Policy'));
    }

    public function test_sitemap_only_lists_public_root_url(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertStatus(200);
        $response->assertSee('<loc>' . url('/') . '</loc>', false);
        $response->assertDontSee('/professions');
        $response->assertDontSee('/lesson/');
    }

    public function test_student_cannot_access_admin_panel_and_gets_flash_danger(): void
    {
        $student = User::factory()->create();

        $response = $this->actingAs($student)->get('/admin');

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('flash_danger');
    }

    public function test_admin_can_access_dashboard_pagination_and_tabs(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)->get('/admin')
            ->assertStatus(200)
            ->assertSee('Dashboard Admin');

        $this->actingAs($admin)->get('/admin/users?sort=name&dir=asc&per_page=10')
            ->assertStatus(200)
            ->assertSee('Pengguna Terdaftar');

        $this->actingAs($admin)->get('/admin/master?type=skills')
            ->assertStatus(200)
            ->assertSee('Kategori Profesi')
            ->assertSee('Keterampilan')
            ->assertSee('Aktivitas')
            ->assertSee('Perangkat');

        $this->actingAs($admin)->get('/admin/mappings?type=activity')
            ->assertStatus(200)
            ->assertSee('Profesi ↔ Keterampilan')
            ->assertSee('Aktivitas ↔ Keterampilan');
    }

    public function test_user_mass_assignment_cannot_escalate_role(): void
    {
        $user = User::create([
            'name' => 'Regular Student',
            'email' => 'student.role.check@example.com',
            'password_hash' => bcrypt('SkillPath2026!'),
            'role' => 'admin',
        ]);

        $fresh = $user->fresh();
        $this->assertSame('user', $fresh->role);
    }

    public function test_experience_rejects_end_date_before_start_date(): void
    {
        $student = User::factory()->create();
        $actId = DB::table('activities')->insertGetId(['name' => 'Analisis Data Uji', 'description' => 'Test']);

        $response = $this->actingAs($student)->post('/experience-form', [
            'title' => 'Proyek Uji Tanggal',
            'experience_type' => 'Academic Project',
            'institution' => 'UMN',
            'start_date' => '2026-06-10',
            'end_date' => '2026-05-01',
            'activity_ids' => [$actId],
        ]);

        $response->assertSessionHasErrors('end_date');
    }

    public function test_bookmark_remove_from_saved_professions_redirects_back_to_saved_page(): void
    {
        $student = User::factory()->create();
        $catId = DB::table('profession_categories')->insertGetId(['name' => 'Data Test']);
        $profId = DB::table('professions')->insertGetId([
            'category_id' => $catId,
            'title' => 'Data Analyst Test',
            'description' => 'Desc',
            'source' => 'SkillsCommons',
        ]);
        DB::table('assessment_professions')->insert([
            'profession_id' => $profId,
            'is_active' => 1,
            'curriculum_provider' => 'SkillsCommons (CC BY)',
            'curriculum_url' => 'https://www.skillscommons.org',
        ]);
        DB::table('bookmarked_professions')->insert([
            'user_id' => $student->user_id,
            'profession_id' => $profId,
        ]);

        $response = $this->actingAs($student)->post('/bookmark', [
            'profession_id' => $profId,
            'intent' => 'remove',
            'return_to' => 'saved-professions',
        ]);

        $response->assertRedirect('/saved-professions');
    }

    public function test_pathy_ai_endpoint_returns_json_404_for_unknown_lesson(): void
    {
        $student = User::factory()->create();

        $response = $this->actingAs($student)->postJson('/lesson/UNKNOWN-L99/tutor', [
            'question' => 'Apa isi materi ini?',
        ]);

        $response->assertStatus(404);
        $response->assertJson(['ok' => false]);
    }

    public function test_admin_mappings_rejects_unsafe_source_url(): void
    {
        $admin = $this->createAdmin();
        $catId = DB::table('profession_categories')->insertGetId(['name' => 'Cat Map Test']);
        $profId = DB::table('professions')->insertGetId([
            'category_id' => $catId,
            'title' => 'Prof Map Test',
            'description' => 'Desc',
            'source' => 'SkillsCommons',
        ]);
        $skillId = DB::table('skills')->insertGetId(['name' => 'Skill Map Test']);

        $response = $this->actingAs($admin)->post('/admin/mappings', [
            'type' => 'profession',
            'item_id' => $profId,
            'skill_ids' => [$skillId],
            'source_urls' => [$skillId => 'javascript:alert(1)'],
        ]);

        $response->assertSessionHas('flash_danger');
        $this->assertDatabaseMissing('profession_skills', [
            'profession_id' => $profId,
            'skill_id' => $skillId,
        ]);
    }

    public function test_mark_lesson_complete_rejects_unknown_lesson_code(): void
    {
        $student = User::factory()->create();

        $response = $this->actingAs($student)->post('/lesson/UNKNOWN-L99', [
            'action' => 'complete',
        ]);

        $response->assertRedirect(route('learning'));
        $response->assertSessionHas('flash_danger');
    }
}
