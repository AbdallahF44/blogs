<?php

namespace App\Livewire;

use App\Models\User;
use Mary\Traits\Toast;
use Livewire\Component;
use Livewire\Attributes\Title;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

#[Title('Roles & Permissions')]
class RolesPermissions extends Component
{
    use Toast;
    public $roles, $permissions;
    public $newRole = '', $newPermission = '', $permissionName, $editRoleName;
    public $editRole = null;
    public $selectedPermissions = [];
    public $allPermissions = [];
    public $showEditModal = false;
    public $search = '';
    public $showAddPermissionModal = false;

    public function mount()
    {
        $this->loadData();
    }
    public function updatingSearch()
    {
        $this->roles();
    }
    public function loadData()
    {
        $this->roles();
        // $this->roles = Role::with('permissions')->get();
        $this->permissions = Permission::all();
    }

    public function createRole()
    {
        $this->validate(['newRole' => 'required|string|unique:roles,name']);
        Role::create(['name' => $this->newRole]);
        $this->reset('newRole');
        $this->loadData();
        $this->success(title: 'Role Created!', position: 'toast-top');
    }

    public function deleteRole($id)
    {
        Role::find($id)?->delete();
        $this->loadData();
        $this->success(title: 'Role Deleted!', position: 'toast-top');
    }

    public function createPermissionGlobal()
    {
        $this->validate(['newPermission' => 'required|string|unique:permissions,name']);
        Permission::create(['name' => $this->newPermission]);
        $this->reset('newPermission');
        $this->loadData();
        $this->success(title: 'Permission Created!', position: 'toast-top');
    }

    public function deletePermission($id)
    {
        Permission::find($id)?->delete();
        $this->loadData();
        $this->success(title: 'Permission Deleted!', position: 'toast-top');
    }

    public function openAddPermissionModal($roleId)
    {
        $this->editRole = Role::findOrFail($roleId);
        $this->showAddPermissionModal = true;
    }
    public function addPermissionToRole()
    {
        $this->validate(['permissionName' => 'required|string|unique:permissions,name']);
        $permission = Permission::create(['name' => $this->permissionName]);
        $this->editRole->givePermissionTo($permission);
        $roleName = $this->editRole->name;
        $this->success(title: "Permission $this->permissionName assigned to $roleName role!", position: 'toast-top');
        $this->reset(['editRole', 'permissionName', 'showAddPermissionModal']);
        $this->loadData();
    }

    public function openEditModal($roleId)
    {
        $this->editRole = Role::with('permissions')->findOrFail($roleId);
        $this->editRoleName = $this->editRole->name;
        $this->selectedPermissions = $this->editRole->permissions->pluck('name')->toArray();
        $this->allPermissions = Permission::pluck('name')->toArray();
        $this->showEditModal = true;
    }
    public function togglePermission($permissionName)
    {
        if (in_array($permissionName, $this->selectedPermissions)) {
            $this->selectedPermissions = array_diff($this->selectedPermissions, [$permissionName]);
        } else {
            $this->selectedPermissions[] = $permissionName;
        }
    }

    public function updateRolePermissions()
    {
        $this->validate(['editRoleName' => 'required|string|unique:roles,name,' . $this->editRole->id]);
        $this->editRole->update([
            'name' => $this->editRoleName
        ]);
        $this->editRole->syncPermissions($this->selectedPermissions);
        $roleName = $this->editRole->name;
        $this->success(title: "Permissions for $roleName role updated!", position: 'toast-top');
        $this->reset(['editRole', 'selectedPermissions', 'showEditModal']);
        $this->loadData();
    }
    public function roles()
    {
        $this->roles = Role::with('permissions')->where('name', 'like', "%{$this->search}%")->get();
    }
    public function render()
    {
        $headers = [
            ['key' => 'id', 'label' => '#'],
            ['key' => 'name', 'label' => 'Name'],
            ['key' => 'permissions', 'label' => 'Permissions'],
            ['key' => 'created_at', 'label' => 'Date', 'format' => ['date', 'd/m/Y']],
            ['key' => 'actions', 'label' => 'Actions'], // عمود جديد للأزرار

        ];
        $this->roles();
        return view('livewire.roles-permissions', [
            'headers' => $headers,
            'roles' => $this->roles
        ]);
    }
}
