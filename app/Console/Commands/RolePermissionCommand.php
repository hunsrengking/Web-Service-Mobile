<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolePermissionCommand extends Command
{
    protected $signature = 'permission:manage
                            {action : list|create|assign|revoke|sync}
                            {--role= : Role name}
                            {--permission= : Permission name}
                            {--user= : User ID}';

    protected $description = 'Manage roles and permissions';

    public function handle()
    {
        $action = $this->argument('action');

        switch ($action) {
            case 'list':
                $this->listRolesAndPermissions();
                break;
            case 'create':
                $this->createRoleOrPermission();
                break;
            case 'assign':
                $this->assignRoleOrPermission();
                break;
            case 'revoke':
                $this->revokeRoleOrPermission();
                break;
            case 'sync':
                $this->syncRoles();
                break;
            default:
                $this->error('Invalid action. Available actions: list, create, assign, revoke, sync');
        }
    }

    protected function listRolesAndPermissions()
    {
        $this->info('Roles:');
        $this->table(
            ['Name', 'Permissions'],
            Role::with('permissions')->get()->map(function ($role) {
                return [
                    $role->name,
                    $role->permissions->pluck('name')->join(', ')
                ];
            })
        );

        $this->info('Permissions:');
        $this->table(
            ['Name'],
            Permission::all()->map(function ($permission) {
                return [$permission->name];
            })
        );
    }

    protected function createRoleOrPermission()
    {
        if ($this->option('role')) {
            Role::create(['name' => $this->option('role')]);
            $this->info("Role '{$this->option('role')}' created successfully.");
        } elseif ($this->option('permission')) {
            Permission::create(['name' => $this->option('permission')]);
            $this->info("Permission '{$this->option('permission')}' created successfully.");
        } else {
            $this->error('Please specify --role or --permission option');
        }
    }

    protected function assignRoleOrPermission()
    {
        if (!$this->option('user')) {
            $this->error('Please specify --user option');
            return;
        }

        $user = User::find($this->option('user'));
        if (!$user) {
            $this->error("User with ID {$this->option('user')} not found");
            return;
        }

        if ($this->option('role')) {
            $user->assignRole($this->option('role'));
            $this->info("Role '{$this->option('role')}' assigned to user {$user->id}.");
        } elseif ($this->option('permission')) {
            $user->givePermissionTo($this->option('permission'));
            $this->info("Permission '{$this->option('permission')}' assigned to user {$user->id}.");
        } else {
            $this->error('Please specify --role or --permission option');
        }
    }

    protected function revokeRoleOrPermission()
    {
        if (!$this->option('user')) {
            $this->error('Please specify --user option');
            return;
        }

        $user = User::find($this->option('user'));
        if (!$user) {
            $this->error("User with ID {$this->option('user')} not found");
            return;
        }

        if ($this->option('role')) {
            $user->removeRole($this->option('role'));
            $this->info("Role '{$this->option('role')}' revoked from user {$user->id}.");
        } elseif ($this->option('permission')) {
            $user->revokePermissionTo($this->option('permission'));
            $this->info("Permission '{$this->option('permission')}' revoked from user {$user->id}.");
        } else {
            $this->error('Please specify --role or --permission option');
        }
    }

    protected function syncRoles()
    {
        if (!$this->option('user')) {
            $this->error('Please specify --user option');
            return;
        }

        $user = User::find($this->option('user'));
        if (!$user) {
            $this->error("User with ID {$this->option('user')} not found");
            return;
        }

        if ($this->option('role')) {
            $user->syncRoles(explode(',', $this->option('role')));
            $this->info("Roles synced for user {$user->id}.");
        } else {
            $this->error('Please specify --role option');
        }
    }
}
