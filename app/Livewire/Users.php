<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Attributes\Title;
use Mary\Traits\Toast;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

#[Title('Users')]
class Users extends Component
{
    use WithPagination, Toast;
    public $search = '';
    public array $sortBy = ['column' => 'created_at', 'direction' => 'asc'];
    public $edit_user_id, $edit_name, $edit_email, $edit_password, $edit_password_confirmation;
    public $confirmingUpdate = false;
    public $confirmingDelete = false;
    public $showAssignRole = false;
    public User $forAssignRoleUser;
    public $delete_user_id;
    public $userRoles = [];
    public $allRoles = [];



    public function edit($id)
    {
        $user = User::findOrFail($id);
        $this->edit_user_id = $user->id;
        $this->edit_name = $user->name;
        $this->edit_email = $user->email;
        $this->edit_password = '';
        $this->edit_password_confirmation = '';
        $this->confirmingUpdate = true;
    }

    public function update()
    {
        $this->validate([
            'edit_name' => 'required|string|max:255',
            'edit_email' => 'required|email|unique:users,email,' . $this->edit_user_id,
            'edit_password' => 'nullable|min:6|same:edit_password_confirmation',
        ]);

        $user = User::findOrFail($this->edit_user_id);
        $user->name = $this->edit_name;
        $user->email = $this->edit_email;

        if (!empty($this->edit_password)) {
            $user->password = bcrypt($this->edit_password);
        }

        $user->save();

        $this->reset('edit_user_id', 'edit_name', 'edit_email', 'edit_password', 'edit_password_confirmation', 'confirmingUpdate');

        $this->success("User Updated!", 'All Good!', 'toast-top');
        // $this->dispatch('updatedUsers', 'Hi');
    }

    public function confirmDelete($id)
    {
        $this->delete_user_id = $id;
        $this->confirmingDelete = true;
    }

    public function delete()
    {
        User::findOrFail($this->delete_user_id)->posts()->delete();
        User::findOrFail($this->delete_user_id)->delete();

        $this->confirmingDelete = false;
        $this->delete_user_id = null;
        $this->success("User Deleted!", 'All Good!', 'toast-top');
    }
    public function openAssignRoleModal(User $user)
    {
        $this->forAssignRoleUser = $user;
        $this->userRoles = $this->forAssignRoleUser->roles()->pluck('name')->toArray();
        $this->allRoles = Role::pluck('name')->toArray();
        $this->showAssignRole = true;
    }
    public function toggleRole($role)
    {
        if (in_array($role, $this->userRoles)) {
            $this->userRoles = array_diff($this->userRoles, [$role]);
        } else {
            $this->userRoles[] = $role;
        }
    }
    public function assignRolesForUser()
    {
        $userName = $this->forAssignRoleUser->name;
        $this->forAssignRoleUser->assignRole($this->userRoles);
        $this->success(title: "Roles assigned for $userName user!", position: 'toast-top');
        $this->reset(['forAssignRoleUser', 'userRoles', 'allRoles', 'showAssignRole']);
    }
    public function users()
    {
        return User::query()
            ->where('name', 'like', '%' . $this->search . '%')->orWhere('email', 'like', '%' . $this->search . '%')
            ->orderBy($this->sortBy['column'], $this->sortBy['direction'])
            ->paginate(5)

        ;
    }

    public function render()
    {
        $headers = [
            ['key' => 'id', 'label' => '#'],
            ['key' => 'image', 'label' => 'Image'],
            ['key' => 'name', 'label' => 'Name'],
            ['key' => 'email', 'label' => 'Email'],  // عمود الصورة
            ['key' => 'posts', 'label' => 'No. of Posts'],
            ['key' => 'created_at', 'label' => 'Date', 'format' => ['date', 'd/m/Y']],
            ['key' => 'actions', 'label' => 'Actions'], // عمود جديد للأزرار

        ];
        return view('livewire.users', [
            'headers' => $headers,
            'users' => $this->users(),
        ]);
    }
}
