<div wire:poll.depounse.1000ms>
    @include('livewire.partial.loader')

    <?php
    $head = 'Hello ' . auth()->user()->name;
    ?>
    <x-header :title="$head" separator>
        <x-slot:actions>
            @can('create post in dashboard')
                <x-button label="Create Post" @click="$wire.createPost = true" />
            @endcan
            <x-dropdown label="Categories">
                <x-menu-item title="All" wire:click="selectCategory({{ 0 }})" />
                @foreach ($categories as $category)
                    <x-menu-item title="{{ $category->name }}" wire:click="selectCategory({{ $category }})" />
                @endforeach
            </x-dropdown>
            @can('restore posts')
                <x-button wire:navigate label="Deleted Posts" wire:click='deletedPosts()' />
            @endcan
        </x-slot:actions>
        <x-slot:middle class="!justify-end">
            <x-input placeholder="Search..." wire:model.live.debounce="search" clearable icon="o-magnifying-glass" />
        </x-slot:middle>
    </x-header>
    <x-card>
        @if (session()->has('success'))
            <x-alert title="Success" description="{{ session('success') }}" icon="o-check-circle"
                class="alert-success" />
        @endif
        @if (session()->has('danger'))
            <x-alert title="Deleted!" description="{{ session('danger') }}" icon="o-check-circle" class="alert-error" />
        @endif


        <x-table :headers="$headers" :rows="$posts" :sort-by="$sortBy">
            @scope('cell_title', $post)
                {{ \Illuminate\Support\Str::limit($post->title, 20) }}
            @endscope
            @scope('cell_category', $post)
                <a class="text-primary cursor-pointer hover:underline" wire:click="selectCategory({{ $post->category }})">
                    {{ $post->category->name }}
                </a>
                {{-- {{ \Illuminate\Support\Str::limit($post->category->name, 40) }} --}}
            @endscope
            @scope('cell_user', $post)
                <span class="text-gray-500">{{ $post->user->name }}</span>
            @endscope
            @scope('cell_actions', $post)
                <div class="flex items-center gap-2">
                    @can('show post', $post)
                        <x-button icon="o-eye" size="sm" wire:click="show({{ $post }})" />
                    @endcan
                    @can('edit post', $post)
                        <x-button lable="Edit" icon="o-pencil" size="sm" wire:click="edit({{ $post }})" />
                    @endcan
                    @can('delete post', $post)
                        <x-button icon="o-trash" color="danger" size="sm"
                            wire:click="confirmDelete({{ $post->id }})" />
                    @endcan
                </div>
            @endscope

        </x-table>
        <div class="mt-4">
            {{-- {{ $posts->links() }} --}}
        </div>
    </x-card>
    {{-- modal create --}}
    <x-modal class="backdrop-blur" wire:model="createPost" title="Create Post" separator>
        {{-- النموذج --}}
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
                <div class="mb-4 text-gray-400 font-medium">
                    <x-dropdown label="Categories">
                        @foreach ($categories as $category)
                            <x-menu-item title="{{ $category->name }}"
                                wire:click="selectCategoryForCreata({{ $category }})" />
                        @endforeach
                    </x-dropdown>
                    <span class="text-gray-400 "> Category: </span>
                    <span class="text-blue-400">{{ $categoryCreate['name'] ?? 'No Category Yet!' }}</span>
                    <br>
                    @error('categoryCreate')
                        <span class="text-sm text-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            {{-- الأزرار --}}
            <x-slot:actions>
                <x-button label="Cancel" color="secondary" @click="$wire.createPost = false" />

                <x-button label="Create" color="primary" spinner wire:click="create" />
            </x-slot:actions>
        </x-form>

    </x-modal>
    @include('livewire.partial.edit-post-modal')
    {{-- modal delete --}}
    <x-modal wire:model="confirmingDelete" title="Confirming for Delete:" separator>
        <div class="text-red-600 font-semibold mb-4">
            Are you sure to delete this Post?
        </div>

        <x-slot:actions>
            <x-button label="Cancel" color="secondary" @click="$wire.confirmingDelete = false" />
            <x-button label="Delete" color="danger" spinner wire:click="delete" />
        </x-slot:actions>
    </x-modal>
    {{-- modal show --}}
    <x-modal wire:model="showingPost" title="Post Details" separator>
        <div x-data x-init="$nextTick(() => { $el.scrollTop = 0 })" class="space-y-6 overflow-y-auto max-h-[70vh]">
            <div class="space-y-6">

                {{-- معلومات البوست --}}
                <div class="space-y-2">
                    <div class="text-sm text-gray-700">Bublished by:
                        <span class="font-semibold text-gray-700">{{ $show_post_user }}
                        </span>
                    </div>
                    <div class="text-sm text-gray-700">Category:
                        <a href="{{ route('postsList', ['category' => $post->category->name ?? '']) }}" target="_blank"
                            class="font-bold text-blue-700">
                            {{ $post->category->name ?? '' }}
                        </a>
                    </div>
                    <div class="p-4 bg-base-200 rounded shadow-sm">
                        <div class="text-ءl font-bold text-base-content">
                            {{ $show_post_title }}
                        </div>
                        @if ($show_post_image)
                            <img src="{{ Storage::url($show_post_image) }}" alt="post image"
                                class=" my-3 m-auto h-auto rounded">
                        @endif
                        <div class="text-base-content mt-2 leading-relaxed p-2 rounded bg-base-100">
                            {{ $show_post_body }}
                        </div>
                    </div>
                </div>

                {{-- التعليقات --}}
                <div class="space-y-3">
                    <h3 class="text-lg font-semibold text-base-content">Comments:</h3>

                    @forelse ($show_post_comments as $comment)
                        <div class="p-4 bg-base-200 rounded shadow-sm">
                            <div class="flex justify-between items-center mb-1">
                                <span class="text-sm font-semibold text-gray-700">{{ $comment['user'] }}</span>
                                <span class="text-xs text-gray-500">{{ $comment['created_at'] }}</span>
                            </div>
                            <div class="text-base-content text-sm mt-2 leading-relaxed p-2 rounded bg-base-100">
                                {{ $comment['body'] }}
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500">There is no comments yet.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <x-slot:actions>
            <x-button label="Close" color="secondary" @click="$wire.showingPost = false" />
        </x-slot:actions>
    </x-modal>
</div>
