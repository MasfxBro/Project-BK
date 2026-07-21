<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PrototypeAccessTest extends TestCase
{
    use DatabaseTransactions;

    public function test_guest_can_view_public_page_without_login(): void
    {
        $this->get(route('public.index'))->assertOk();
    }

    public function test_admin_login_requires_officer_identity(): void
    {
        User::factory()->create([
            'email' => 'admin-test@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $this->post(route('login'), [
            'email' => 'admin-test@example.com',
            'password' => 'password',
        ])->assertSessionHasErrors(['officer_name', 'officer_class', 'officer_nis']);
    }

    public function test_super_admin_can_access_master_students(): void
    {
        $user = User::factory()->create(['role' => 'super_admin']);

        $this->actingAs($user)
            ->get(route('admin.students.index'))
            ->assertOk();
    }

    public function test_admin_cannot_access_super_admin_master_students(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user)
            ->get(route('admin.students.index'))
            ->assertForbidden();
    }
}
