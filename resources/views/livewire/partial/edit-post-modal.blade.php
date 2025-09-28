    {{-- modal edit --}}
    <x-modal class="backdrop-blur" wire:model="confirmingUpdate" title="Edit Post" separator>
        @auth

            @if (auth()->user()->id === $edit_post_user_id or auth()->user()->can('delete post'))
                <x-button class="my-3" label="Delete This Post" color="primary" spinner
                    wire:confirm.prompt='Are you sure about that?\nType yes to delete:|yes' wire:click="delete()" />
                <x-menu-separator />
            @endif
        @endauth
        <x-form>
            <div class="space-y-4">
                <div class="mb-4">
                    <x-input label="Title" wire:model="edit_post_title" placeholder="Post Title ..." />
                </div>
                <x-file wire:model="image" accept="image/png, image/jpeg">
                    <x-button label="Edit Photo" />
                </x-file>
                @if ($image)
                    <div>
                        <img class="h-40 rounded-lg m-auto" src=" {{ $image->temporaryUrl() ?? '' }}">
                    </div>
                @else
                    <div>
                        <img class="h-40 rounded-lg m-auto"
                            src=" {{ is_string($editPostImage) ? asset('storage/' . $editPostImage) : '' }}">
                    </div>
                @endif

                <div class="mb-4">
                    <x-textarea label="Body" wire:model="edit_post_body" placeholder="Post Body ..." rows="5" />
                </div>
                <div class="mb-4 font-medium">
                    <x-dropdown label="Categories">
                        @foreach ($categories as $category)
                            @if ($edit_post_category === $category)
                                <x-menu-item selected title="{{ $category->name }}"
                                    wire:click="selectCategoryForEdit({{ $category }})" />
                            @else
                                <x-menu-item title="{{ $category->name }}"
                                    wire:click="selectCategoryForEdit({{ $category }})" />
                            @endif
                        @endforeach
                    </x-dropdown>

                    <span class="text-gray-400 "> Category: </span><span
                        class="text-blue-400">{{ $edit_post_category->name ?? 'No Category Yet!' }}</span>
                    {{-- @dump($edit_post_category->name ?? '') --}}
                    <div class="">
                        @error('edit_post_category')
                            <span class="text-sm text-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="mb-4">

                    <x-input value="User Cannot Changed!!!" disabled />
                </div>
            </div>

            {{-- الأزرار --}}
            <x-slot:actions>
                <x-button label="Cancel" color="secondary" @click="$wire.confirmingUpdate = false" />

                <x-button label="Update" color="primary" spinner wire:click="update" />
            </x-slot:actions>
        </x-form>

    </x-modal>
