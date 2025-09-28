<div wire:poll.depounse.1000ms>
    @include('livewire.partial.loader')
    <?php
    $head = 'Hello ' . auth()->user()->name;
    ?>
    <x-header :title="$head" separator>
        <x-slot:middle class="!justify-end">
            <x-input placeholder="Search..." wire:model.live.debounce="search" clearable icon="o-magnifying-glass" />
        </x-slot:middle>

    </x-header>
    <x-card shadow>
        @if (session()->has('success'))
            <x-alert title="Success" description="{{ session('success') }}" icon="o-check-circle" class="alert-success" />
        @endif
        @if (session()->has('danger'))
            <x-alert title="Deleted!" description="{{ session('danger') }}" icon="o-check-circle" class="alert-error" />
        @endif
        @if (session()->has('error'))
            @php
                $this->error('You cannot go there!', 'Back!', 'toast-top');
            @endphp
        @endif

        {{-- <div class="flex items-center justify-between mb-4 gap-2 mt-2">
            <x-input wire:model.live.debounce.300ms="search" placeholder="Searching..." class="w-full" />


        </div> --}}
        <x-table :headers="$headers" :rows="$users" :sort-by="$sortBy">

            @scope('cell_image', $user)
                <img src="{{ Storage::url($user->image) }}" class="w-12 h-12 rounded-full">
            @endscope
            @scope('cell_posts', $user)
                <span class="text-gray-500">{{ $user->posts->count() }}</span>
            @endscope
            @scope('cell_actions', $user)
                <div class="flex items-center gap-2">
                    <x-button lable="Edit" icon="o-pencil" size="sm" wire:click="edit({{ $user->id }})" />
                    <x-button icon="o-trash" color="danger" size="sm"
                        wire:click="confirmDelete({{ $user->id }})" />
                    @can('assign role', $user)
                        {{-- @dump(auth()->user()->id !== $user->id) --}}
                        @if (!$user->hasRole('administrator'))
                            <x-button label="Assign Role" size="sm" primary
                                wire:click="openAssignRoleModal({{ $user }})" />
                        @endif
                    @endcan
                </div>

                {{-- Modal تعديل --}}
                <x-modal wire:model="confirmingUpdate" title="Edit User" separator>
                    <x-form>
                        <div class="space-y-4">
                            <x-input label="Name" wire:model.defer="edit_name" />
                            <x-input label="Email" wire:model.defer="edit_email" />
                            <x-input label="New Password" type="password" wire:model.defer="edit_password" />
                            <x-input label="Password Confirmation" type="password"
                                wire:model.defer="edit_password_confirmation" />
                        </div>

                        <x-slot:actions>
                            <x-button label="Cancel" color="secondary" @click="$wire.confirmingUpdate = false" />
                            <x-button label="Update" color="primary" spinner wire:click="update" />
                        </x-slot:actions>
                    </x-form>
                </x-modal>
                {{-- modal delete --}}
                {{-- Modal تأكيد الحذف --}}
                <x-modal wire:model="confirmingDelete" title="Confirming for Delete:" separator>
                    <div class="text-red-600 font-semibold mb-4">
                        Are you sure to delete this Account?!
                    </div>

                    <x-slot:actions>
                        <x-button label="Cancel" flat @click="$wire.confirmingDelete = false" />
                        <x-button label="Delete" color="danger" spinner wire:click="delete" />
                    </x-slot:actions>
                </x-modal>
            @endscope

        </x-table>
        <div class="mt-4">
            {{ $users->links() }}
        </div>
        <x-modal wire:model="showAssignRole" max-width="lg" separator
            title="Assign roles for {{ $forAssignRoleUser?->name }}">

            <div class="">Roles:</div>
            <div class="flex flex-wrap gap-2 p-4 max-h-96 overflow-auto">
                @foreach ($allRoles as $role)
                    @if ($role !== 'administrator')
                        @if (auth()->user()->hasRole('administrator'))
                            <button type="button" wire:click="toggleRole('{{ $role }}')"
                                class="flex items-center gap-1 px-3 py-1 rounded cursor-pointer hover:shadow-2xl text-white
            {{ in_array($role, $userRoles) ? 'bg-green-500' : 'bg-red-500' }}">
                                @if (in_array($role, $userRoles))
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                @endif
                                {{ $role }}
                            </button>
                        @else
                            @if ($role !== 'admin')
                                <button type="button" wire:click="toggleRole('{{ $role }}')"
                                    class="flex items-center gap-1 px-3 py-1 rounded cursor-pointer hover:shadow-2xl text-white
                    {{ in_array($role, $userRoles) ? 'bg-green-500' : 'bg-red-500' }}">
                                    @if (in_array($role, $userRoles))
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                    @endif
                                    {{ $role }}
                                </button>
                            @endif
                        @endif
                    @endif
                @endforeach
            </div>
            <x-slot:actions>
                <x-button wire:click="assignRolesForUser" label="Assign" primary spinner />
            </x-slot:actions>
        </x-modal>
        {{-- {{ var_dump($allRoles) }}
        {{ var_dump($userRoles) }} --}}
    </x-card>
</div>
