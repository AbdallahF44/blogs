<div wire:poll.depounse.1000ms>
    @include('livewire.partial.loader')
    {{-- كارد إدارة الأدوار --}}
    <?php
    $head = 'Hello ' . auth()->user()->name;
    ?>
    <x-header :title="$head" separator>
        <x-slot:middle class="!justify-end">
            <x-input placeholder="Search..." wire:model.live.debounce="search" clearable icon="o-magnifying-glass" />
        </x-slot:middle>

    </x-header>
    <x-card>
        {{-- إضافة وبحث --}}
        <div class="flex items-center justify-between mb-4 gap-2 mt-2">
            <div class="flex gap-4">
                <x-input wire:model.defer="newRole" placeholder="Add Role..." />
                <x-button label="Add" color="primary" spinner wire:click="createRole" />
            </div>
            {{-- <x-input wire:model.live.debounce.300ms="search" placeholder="Searching..." class="w-full" /> --}}
        </div>

        {{-- جدول الأدوار --}}
        <x-table :headers="$headers" :rows="$roles">
            @scope('cell_name', $role)
                {{ $role->name }}
            @endscope

            @scope('cell_permissions', $role)
                <ul class="list-disc list-inside max-h-24 overflow-auto">
                    @foreach ($role->permissions as $perm)
                        @if ($loop->last)
                            {{ $perm->name }}
                        @else
                            {{ $perm->name }},
                        @endif
                    @endforeach
                </ul>
            @endscope

            @scope('cell_actions', $role)
                <div class="flex items-center gap-2">
                    <x-button icon="o-pencil" size="sm" secondary wire:click="openEditModal({{ $role->id }})" />
                    <x-button icon="o-trash" size="sm" color="danger"
                        wire:confirm.prompt='Are you sure about that?\nType yes to delete:|yes'
                        wire:click="deleteRole({{ $role->id }})" />
                    <x-button label="Add Permission" size="sm" primary
                        wire:click="openAddPermissionModal({{ $role->id }})" />
                </div>
            @endscope
        </x-table>


        {{-- Pagination --}}
        <div class="mt-4">
            {{-- {{ $roles->links() }} --}}
        </div>
    </x-card>

    {{-- كارد إدارة الصلاحيات --}}
    <x-card class="mt-6">
        <div class="flex flex-col md:flex-row md:items-center gap-4 mb-4">
            <x-input wire:model.defer="newPermission" placeholder="Permission Name..." />
            <x-button label="Add" color="primary" spinner wire:click="createPermissionGlobal" />
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2">
            @foreach ($permissions as $perm)
                <div class="flex items-center justify-between shadow-2xs p-2 rounded">
                    <span>{{ $perm->name }}</span>
                    <x-button icon="o-trash" size="xs" color="danger"
                        wire:confirm.prompt='Are you sure about that?\nType yes to delete:|yes'
                        wire:click="deletePermission({{ $perm->id }})" />
                </div>
            @endforeach
        </div>
    </x-card>

    {{-- مودال تعديل الصلاحيات --}}
    <x-modal wire:model="showEditModal" max-width="lg" separator title="Edit {{ $editRole?->name }}'s Permissions">
        <x-form>
            <div class="space-y-4">
                <div class="mb-4">
                    <x-input label="Role Name" wire:model="editRoleName" placeholder="Role Name ..." />
                </div>
            </div>
        </x-form>
        <div class="">Permissions:</div>
        <div class="flex flex-wrap gap-2 p-4 max-h-96 overflow-auto">
            @foreach ($allPermissions as $perm)
                <button type="button" wire:click="togglePermission('{{ $perm }}')"
                    class="flex items-center gap-1 px-3 py-1 rounded cursor-pointer hover:shadow-2xl text-white
                        {{ in_array($perm, $selectedPermissions) ? 'bg-green-500' : 'bg-red-500' }}">
                    @if (in_array($perm, $selectedPermissions))
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    @endif
                    {{ $perm }}
                </button>
            @endforeach
        </div>
        <x-slot:actions>
            <x-button wire:click="updateRolePermissions" label="Update" primary spinner />
        </x-slot:actions>
    </x-modal>
    {{-- مودال تعديل الصلاحيات --}}
    <x-modal wire:model="showAddPermissionModal" max-width="lg" separator
        title="Add Permission to {{ $editRole?->name }} role">

        <x-form>
            <div class="space-y-4">
                <div class="mb-4">
                    <x-input label="Permission Name" wire:model="permissionName" placeholder="Permission Name ..." />
                </div>
            </div>
        </x-form>

        <x-slot:actions>
            <x-button label="Cancel" color="secondary" @click="$wire.showAddPermissionModal = false" />
            <x-button wire:click="addPermissionToRole" label="Add" primary spinner />
        </x-slot:actions>
    </x-modal>
</div>
