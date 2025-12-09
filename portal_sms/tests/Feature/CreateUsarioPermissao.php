<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class CreateUserAndAssignRoleTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_create_user_and_assign_role_with_permissions()
    {
        // 1. Criar permissões
        $permission1 = Permission::create(['name' => 'ver artigos']);
        $permission2 = Permission::create(['name' => 'criar artigos']);

        // 2. Criar role e atribuir permissões
        $role = Role::create(['name' => 'admin']);
        $role->givePermissionTo([$permission1, $permission2]);

        // 3. Criar usuário
        $user = User::factory()->create([
            'name' => 'Julio Samba',
            'email' => 'julio@example.com',
            'password' => bcrypt('password'),
        ]);

        // 4. Atribuir role ao usuário
        $user->assignRole('admin');

        // 5. Validar se o usuário tem o role
        $this->assertTrue($user->hasRole('admin'));

        // 6. Validar se o usuário herdou as permissões do role
        $this->assertTrue($user->can('ver artigos'));
        $this->assertTrue($user->can('criar artigos'));
    }
}
