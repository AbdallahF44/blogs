<div wire:poll.depounse.1000ms class="max-w-4xl mx-auto px-4 lg:px-0 py-10 space-y-10">
    @section('nav-btn')
        <a href="{{ route('postsList') }}" class="btn btn-sm btn-outline-primary rounded me-2">
            Posts
        </a>
    @endsection
    @include('livewire.partial.loader')
    @if (session()->has('deleted'))
        @php
            $this->success('Post Deleted!', 'All Good!', 'toast-top');
        @endphp
    @endif
    <x-card class="space-y-6 shadow-lg border border-base-300 p-6">

        {{-- Post Header: Author Info --}}
        <div class="my-3 flex items-center justify-between gap-3 text-2xl text-base-content font-medium">
            <div class="flex items-center"> <img src="{{ Storage::url($user->image) }}" class="w-40 h-40 rounded">
                <div class="ml-3">
                    <p>{{ $user->name }}</p>
                    @php
                        // جلب أسماء الرولز كأراي ثم تحويلها لسترينج مفصول بفاصلة ومسافة
                        $rolesString = $user->roles->pluck('name')->implode(', ');
                    @endphp
                    <p class="text-sm text-gray-500">{{ $rolesString }}</p>
                    <p class="text-sm">No. of Posts: {{ count($user->posts) }}</p>
                </div>
            </div>
            <div>
                @auth
                    @if (auth()->user()->id === $user->id)
                        <x-dropdown label="Settings">
                            <x-menu-item title="Change Profile Photo"
                                wire:click="openChangePhotoModal({{ $user }})" />
                            <x-menu-item title="Change Name or Email"
                                wire:click="openChangeNameEmailModal({{ $user }})" />
                            <x-menu-item title="Change Password"
                                wire:click="openChangePasswordModal({{ $user }})" />
                            <x-menu-item title="Logout" wire:click="logout()" />
                        </x-dropdown>
                    @endif
                @endauth
            </div>
        </div>
    </x-card>
    <div x-data="{ open: @entangle('open') }">
        <x-card class="space-y-6 shadow-lg border border-base-300 p-6">
            <div class="mb-4 font-medium float-start">
                <x-dropdown label="Categories">
                    <x-menu-item title="All" wire:click="selectCategoryForFillter({{ 0 }})" />
                    @foreach ($categories as $cate)
                        <x-menu-item title="{{ $cate->name }}"
                            wire:click="selectCategoryForFillter({{ $cate->id }})" />
                    @endforeach
                </x-dropdown>
                <span class="text-gray-400 "> Category: </span>
                <span class="text-blue-400">{{ $selectedCategory ?? 'No Category Yet!' }}</span>
                @error('categoryCreate')
                    <span class="text-sm text-error">{{ $message }}</span>
                @enderror
            </div>

            @auth
                <x-button label="Create Post" x-on:click="open = !open" class="float-end" />
            @endauth
        </x-card>

        <x-card x-show="open" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-4"
            class="space-y-6 shadow-lg border border-base-300 p-6 my-10">

            <x-form>
                <div class="space-y-4">
                    <x-file wire:model="image" accept="image/png, image/jpeg">

                        <x-button label="Add Photo" />
                    </x-file>
                    @if ($image)
                        <div>
                            <img class="h-40 rounded-lg m-auto"
                                src=" {{ is_string($image) ? asset('storage/' . $image) : $image->temporaryUrl() }}">
                        </div>
                    @endif

                    <div class="mb-4">
                        <x-input label="Title" wire:model="title" placeholder="Post Title ..." />
                    </div>
                    <div class="mb-4">
                        <x-textarea label="Body" wire:model="body" placeholder="Post Body ..." rows="5" />
                    </div>
                    <div class="mb-4 font-medium">
                        <x-dropdown label="Categories">
                            @foreach ($categories as $category)
                                <x-menu-item title="{{ $category->name }}"
                                    wire:click="selectCategoryForCreata({{ $category }})" />
                            @endforeach
                        </x-dropdown>

                        <span class="text-gray-400 "> Category: </span><span
                            class="text-blue-400">{{ $categoryCreate['name'] ?? 'No Category Yet!' }}</span>
                        <div class="">
                            @error('categoryCreate')
                                <span class="text-sm text-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- الأزرار --}}
                <x-slot:actions>
                    <x-button label="Cancel" color="secondary" x-on:click="open = !open" />

                    <x-button label="Create" color="primary" spinner wire:click="create" />
                </x-slot:actions>
            </x-form>
        </x-card>
    </div>
    {{-- @dump($selectedCategory) --}}
    @php
        $posts = $user->posts->reverse();
    @endphp
    @foreach ($posts as $post)
        @if (!$selectedCategory)
            @include('livewire.partial.post-card', $post)
        @elseif ($selectedCategory === $post->category->name)
            @include('livewire.partial.post-card', $post)
        @endif
    @endforeach

    @include('livewire.partial.all-comments-modal')
    @include('livewire.partial.edit-post-modal')
    {{-- modal edit --}}
    <x-modal class="backdrop-blur" wire:model="changePhotoModal" title="Update Profile Photo" separator>
        <x-form>
            <div class="space-y-4">

                <x-file wire:model="image" accept="image/png, image/jpeg">
                    <x-button label="Choose Photo" />
                </x-file>
                @if ($image)
                    <div>
                        <img class="h-40 rounded-lg m-auto" src=" {{ $image->temporaryUrl() ?? '' }}">
                    </div>
                @else
                    <div>
                        <img class="h-40 rounded-lg m-auto"
                            src=" {{ is_string($edit_user_image) ? asset('storage/' . $edit_user_image) : '' }}">
                    </div>
                @endif

            </div>

            {{-- الأزرار --}}
            <x-slot:actions>
                <x-button label="Cancel" color="secondary" @click="$wire.changePhotoModal = false" />

                <x-button label="Update" color="primary" spinner wire:click="updatePhoto" />
            </x-slot:actions>
        </x-form>

    </x-modal>
    {{-- Modal تعديل --}}
    <x-modal wire:model="changeNameEmailModal" title="Edit User" separator>
        <x-form>
            <div class="space-y-4">
                <x-input label="Name" wire:model.defer="edit_user_name" />
                <x-input label="Email" wire:model.defer="edit_user_email" />

            </div>

            <x-slot:actions>
                <x-button label="Cancel" color="secondary" @click="$wire.changeNameEmailModal = false" />
                <x-button label="Update" color="primary" spinner wire:click="updateNameAndEmail" />
            </x-slot:actions>
        </x-form>
    </x-modal>
    {{-- Modal تعديل --}}
    <x-modal wire:model="changePasswordModal" title="Edit Password" separator>
        <x-form>
            <div class="space-y-4">
                <x-input label="Old Password" type="password" wire:model.defer="old_password" />


                <span class="text-sm  text-error">{{ $msg_error }}</span>

                <x-input label="Password" type="password" wire:model.defer="password" name="password" />
                <x-input label="Confirm Password" type="password" wire:model.defer="password_confirmation"
                    name="password_confirmation" />
            </div>

            <x-slot:actions>
                <x-button label="Cancel" color="secondary" @click="$wire.changePasswordModal = false" />
                <x-button label="Update" color="primary" spinner wire:click="updatePassword" />
            </x-slot:actions>
        </x-form>
    </x-modal>

</div>
