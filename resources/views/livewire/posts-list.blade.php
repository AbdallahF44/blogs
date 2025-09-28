<div wire:poll.depounse.1000ms class="max-w-4xl mx-auto px-4 lg:px-0 py-10 space-y-10">
    @if (session()->has('not-found'))
        @php
            $this->error('User Not Found!', 'Back!', 'toast-top');
        @endphp
    @endif
    @if (session()->has('not-found-post'))
        @php
            $this->error('Post Not Found!', 'Back!', 'toast-top');
        @endphp
    @endif
    {{-- @dump($category) --}}
    @include('livewire.partial.loader')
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
            </div>

            @auth
                <x-button label="Create Post" x-on:click="open = !open" class="float-end" />
            @endauth
        </x-card>
        @if (session()->has('created'))
            {{-- {{ $open = !$open }} --}}
            {{-- @dump('hi') --}}
        @endif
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

    @foreach ($posts as $post)
        @include('livewire.partial.post-card', $post)
    @endforeach
    <div class="mt-4">
        {{-- {{ $posts->links() }} --}}
    </div>
    @include('livewire.partial.all-comments-modal')
    @include('livewire.partial.edit-post-modal')
</div>
