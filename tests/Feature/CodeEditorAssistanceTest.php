<?php

namespace Tests\Feature;

use App\Models\Plan;
use App\Models\Role;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CodeEditorAssistanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_shows_one_language_editor_and_free_clue_quota(): void
    {
        $student = $this->makeStudent();

        $this->actingAs($student)
            ->get('/siswa/editor')
            ->assertOk()
            ->assertSee('id="codeEditor"', false)
            ->assertSee('class="editor-sidebar"', false)
            ->assertSee('Penjelasan materi')
            ->assertSee('Live Preview')
            ->assertSee('Output Console')
            ->assertSee('Latihan praktik')
            ->assertSee('editor-section-nav', false)
            ->assertSee('aria-current="location"', false)
            ->assertSee('3 clue tersisa bulan ini')
            ->assertSee('value="typescript"', false)
            ->assertSee('value="sql"', false)
            ->assertSee('value="bash"', false)
            ->assertSee('value="dart"', false)
            ->assertDontSee('id="htmlEditor"', false)
            ->assertDontSee('id="cssEditor"', false)
            ->assertDontSee('id="jsEditor"', false);
    }

    public function test_free_students_can_request_three_clues_per_month(): void
    {
        $student = $this->makeStudent();

        foreach (range(1, 3) as $used) {
            $this->actingAs($student)
                ->postJson('/siswa/editor/clue', $this->cluePayload($used))
                ->assertOk()
                ->assertJson([
                    'limit' => 3,
                    'used' => $used,
                    'remaining' => 3 - $used,
                ])
                ->assertJsonPath('title', 'Periksa sintaks kode')
                ->assertJsonPath('clue', fn (string $clue): bool => $clue !== '');
        }

        $this->actingAs($student)
            ->postJson('/siswa/editor/clue', $this->cluePayload(4))
            ->assertTooManyRequests()
            ->assertJson([
                'status' => 'quota_exceeded',
                'limit' => 3,
                'used' => 3,
                'remaining' => 0,
            ]);
    }

    public function test_monthly_premium_has_fifty_clues_per_month(): void
    {
        $student = $this->makeStudent();
        $this->subscribe($student, 'monthly');

        foreach (range(1, 50) as $used) {
            $response = $this->actingAs($student)
                ->postJson('/siswa/editor/clue', $this->cluePayload($used));

            $response->assertOk();
            if ($used === 50) {
                $response->assertJson([
                    'limit' => 50,
                    'used' => 50,
                    'remaining' => 0,
                ]);
            }
        }

        $this->actingAs($student)
            ->postJson('/siswa/editor/clue', $this->cluePayload(51))
            ->assertTooManyRequests()
            ->assertJson(['limit' => 50, 'used' => 50, 'remaining' => 0]);
    }

    public function test_yearly_premium_clue_usage_is_unlimited(): void
    {
        $student = $this->makeStudent();
        $this->subscribe($student, 'yearly');

        foreach (range(1, 55) as $used) {
            $response = $this->actingAs($student)
                ->postJson('/siswa/editor/clue', $this->cluePayload($used));

            $response->assertOk();
            if ($used === 55) {
                $response->assertJson([
                    'limit' => null,
                    'used' => 55,
                    'remaining' => null,
                ]);
            }
        }
    }

    public function test_each_error_context_has_three_progressive_clues(): void
    {
        $student = $this->makeStudent();
        $this->subscribe($student, 'monthly');
        $payload = $this->cluePayload();

        foreach (range(1, 3) as $used) {
            $this->actingAs($student)
                ->postJson('/siswa/editor/clue', $payload)
                ->assertOk()
                ->assertJsonPath('context_clues_used', $used);
        }

        $this->actingAs($student)
            ->postJson('/siswa/editor/clue', $payload)
            ->assertUnprocessable()
            ->assertJson([
                'status' => 'context_exhausted',
                'used' => 3,
                'context_clues_used' => 3,
            ]);

        $this->actingAs($student)
            ->postJson('/siswa/editor/clue', $this->cluePayload(2))
            ->assertOk()
            ->assertJson([
                'used' => 4,
                'context_clues_used' => 1,
            ]);
    }

    public function test_course_languages_can_request_clues(): void
    {
        $student = $this->makeStudent();
        $this->subscribe($student, 'monthly');
        $examples = [
            'typescript' => 'const answer: number = 42;',
            'sql' => 'SELECT 42;',
            'bash' => 'printf "42\\n"',
            'dart' => "void main() { print('42'); }",
        ];

        foreach ($examples as $language => $code) {
            $this->actingAs($student)
                ->postJson('/siswa/editor/clue', [
                    'language' => $language,
                    'code' => $code,
                    'diagnostic' => '',
                ])
                ->assertOk()
                ->assertJsonPath('status', 'success')
                ->assertJsonPath('clue', fn (string $clue): bool => $clue !== '');
        }
    }

    public function test_free_clue_quota_resets_at_the_start_of_a_new_month(): void
    {
        $student = $this->makeStudent();
        $this->travelTo(now()->startOfMonth()->addDays(10));

        foreach (range(1, 3) as $unused) {
            $this->actingAs($student)
                ->postJson('/siswa/editor/clue', $this->cluePayload($unused))
                ->assertOk();
        }

        $this->travelTo(now()->addMonthNoOverflow()->startOfMonth());

        $this->actingAs($student)
            ->postJson('/siswa/editor/clue', $this->cluePayload(4))
            ->assertOk()
            ->assertJson(['limit' => 3, 'used' => 1, 'remaining' => 2]);
    }

    private function makeStudent(): User
    {
        $role = Role::create(['name' => 'siswa']);

        return User::factory()->create([
            'role_id' => $role->id,
            'email_verified_at' => now(),
        ]);
    }

    private function subscribe(User $student, string $billingCycle): void
    {
        $plan = Plan::create([
            'name' => $billingCycle === 'yearly' ? 'Premium Tahunan' : 'Premium Bulanan',
            'slug' => 'premium-'.$billingCycle,
            'billing_cycle' => $billingCycle,
            'price' => $billingCycle === 'yearly' ? 500000 : 50000,
            'duration_days' => $billingCycle === 'yearly' ? 365 : 30,
            'is_active' => true,
        ]);

        Subscription::create([
            'user_id' => $student->id,
            'plan_id' => $plan->id,
            'status' => 'active',
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addDays($plan->duration_days),
        ]);
    }

    /**
     * @return array{language: string, code: string, diagnostic: string, line: int}
     */
    private function cluePayload(int $revision = 1): array
    {
        return [
            'language' => 'javascript',
            'code' => 'const answer = '.$revision.';',
            'diagnostic' => 'SyntaxError: Unexpected token',
            'line' => 1,
        ];
    }
}
