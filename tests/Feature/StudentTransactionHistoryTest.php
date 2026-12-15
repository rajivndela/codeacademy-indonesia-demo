<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentTransactionHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_see_only_their_own_transaction_history(): void
    {
        $studentRole = Role::create(['name' => 'siswa']);
        $student = User::factory()->create(['role_id' => $studentRole->id]);
        $otherStudent = User::factory()->create(['role_id' => $studentRole->id]);

        Transaction::create([
            'user_id' => $student->id,
            'invoice_number' => 'CA-STUDENT-OWN',
            'amount' => 99000,
            'status' => 'pending',
        ]);
        Transaction::create([
            'user_id' => $otherStudent->id,
            'invoice_number' => 'CA-OTHER-STUDENT',
            'amount' => 790000,
            'status' => 'paid',
        ]);

        $this->actingAs($student)
            ->get(route('student.transactions.index'))
            ->assertOk()
            ->assertSee('Riwayat transaksi')
            ->assertSee('Katalog')
            ->assertSee('Code editor')
            ->assertSee('CA-STUDENT-OWN')
            ->assertSee('Rp99.000')
            ->assertDontSee('CA-OTHER-STUDENT');
    }

    public function test_instructor_dashboard_renders_role_specific_navigation(): void
    {
        $instructorRole = Role::create(['name' => 'instruktur']);
        $instructor = User::factory()->create(['role_id' => $instructorRole->id]);

        $this->actingAs($instructor)
            ->get(route('instructor.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('Kursus saya')
            ->assertSee('Pengajaran')
            ->assertSee('class="navbar-collapse" id="appNavigation"', false);
    }

    public function test_transaction_history_is_restricted_to_students(): void
    {
        $adminRole = Role::create(['name' => 'administrator']);
        $admin = User::factory()->create(['role_id' => $adminRole->id]);

        $this->actingAs($admin)
            ->get(route('student.transactions.index'))
            ->assertForbidden();
    }
}
