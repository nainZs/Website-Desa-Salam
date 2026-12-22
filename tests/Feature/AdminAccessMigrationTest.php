<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class AdminAccessMigrationTest extends TestCase
{
    use DatabaseMigrations;

    private function account(string $role): User
    {
        return User::factory()->create(['role' => $role, 'is_active' => true, 'auth_version' => 1]);
    }

    private function loginAs(User $user): static
    {
        return $this->actingAs($user)->withSession(['admin_auth_version' => $user->auth_version]);
    }

    public function test_migration_upgrades_only_existing_admin_roles_and_preserves_inactive_status(): void
    {
        $migration = require database_path('migrations/2026_12_14_133014_unify_admin_access.php');
        $migration->down();
        $editor = $this->account('editor');
        $operator = $this->account('operator');
        $inactive = User::factory()->create(['role' => 'editor', 'is_active' => false]);
        $unknown = $this->account('unknown');
        $migration->up();
        foreach ([$editor, $operator] as $user) {
            $this->assertSame('administrator', $user->fresh()->role);
            $this->assertSame(2, $user->fresh()->auth_version);
            $this->loginAs($user->fresh())->get('/admin/pengguna')->assertOk();
        }
        $this->assertFalse($inactive->fresh()->is_active);
        $this->assertSame('unknown', $unknown->fresh()->role);
        $this->loginAs($unknown)->get('/admin')->assertRedirect('/admin/login');
        $migration->down();
        $this->assertSame('editor', $editor->fresh()->role);
        $this->assertSame('operator', $operator->fresh()->role);
        $migration->up();
    }
}
