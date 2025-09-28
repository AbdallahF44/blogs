<div wire:poll.depounse.1000ms>
    @include('livewire.partial.loader')

    <?php
    $head = 'Hello ' . auth()->user()->name;
    ?>
    <x-header :title="$head" separator>
        @if ($posts->count() !== 0 or $this->selectedCategory)
            <x-slot:actions>
                <x-dropdown label="Categories">
                    <x-menu-item title="All" wire:click="selectCategory({{ 0 }})" />
                    @foreach ($categories as $category)
                        <x-menu-item title="{{ $category->name }}" wire:click="selectCategory({{ $category }})"
                            spinner="delete2" />
                    @endforeach
                </x-dropdown>
                @can('restore all posts')
                    <x-button label="Rtstore All Posts" @click="$wire.confirmingRestoreAll = true" />
                @endcan
            </x-slot:actions>
            <x-slot:middle class="!justify-end">
                <x-input placeholder="Search..." wire:model.live.debounce="search" clearable icon="o-magnifying-glass" />
            </x-slot:middle>
        @endif
    </x-header>
    <x-card>
        @if (session()->has('success'))
            <x-alert title="Success" description="{{ session('success') }}" icon="o-check-circle"
                class="alert-success" />
        @endif
        @if (session()->has('danger'))
            <x-alert title="Deleted!" description="{{ session('danger') }}" icon="o-check-circle" class="alert-error" />
        @endif

        {{-- @dump($posts->count()) --}}
        @if ($selectedCategoryName)
            <div class="text-blue-400 font-bold">Selected Category: {{ $selectedCategoryName }}</div>
            <x-menu-separator />
        @endif
        @if ($posts->count() !== 0)
            <x-table :headers="$headers" :rows="$posts" :sort-by="$sortBy">
                @scope('cell_title', $post)
                    {{ \Illuminate\Support\Str::limit($post->title, 20) }}
                @endscope
                @scope('cell_category', $post)
                    <a class="text-primary cursor-pointer hover:underline"
                        wire:click="selectCategory({{ $post->category }})">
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
                            <x-button icon="o-eye" size="sm" wire:click="show({{ $post->id }})" />
                        @endcan
                        @can('delete post', $post)
                            <x-button icon="o-trash" color="danger" size="sm"
                                wire:click="confirmDelete({{ $post->id }})" />
                        @endcan
                        @can('restore post', $post)
                            <x-button label="Restore" color="danger" size="sm"
                                wire:click="confirmRestore({{ $post->id }})" />
                        @endcan
                    </div>
                @endscope

            </x-table>
        @else
            @if (!$selectedCategoryName)
                There is No Deleted Posts Yet!
            @endif
        @endif
        <div class="mt-4">
            {{-- {{ $posts->links() }} --}}
        </div>
    </x-card>

    {{-- modal delete --}}
    <x-modal wire:model="confirmingDelete" title="Confirming for Delete:" separator>
        <div class="text-red-600 font-semibold mb-4">
            Are you sure to delete this Post Permanently?
        </div>

        <x-slot:actions>
            <x-button label="Cancel" color="secondary" @click="$wire.confirmingDelete = false" />
            <x-button label="Delete" color="danger" spinner wire:click="delete" />
        </x-slot:actions>
    </x-modal>
    {{-- modal delete --}}
    <x-modal wire:model="confirmingRestore" title="Confirming for Restore:" separator>
        <div class="text-red-600 font-semibold mb-4">
            Are you sure to Restore this Post?
        </div>

        <x-slot:actions>
            <x-button label="Cancel" color="secondary" @click="$wire.confirmingRestore = false" />
            <x-button label="Restore" color="danger" spinner wire:click="restore" />
        </x-slot:actions>
    </x-modal>
    {{-- modal delete --}}
    <x-modal wire:model="confirmingRestoreAll" title="Confirming for Restore:" separator>
        <div class="text-red-600 font-semibold mb-4">
            Are you sure to Restore All Post?<br>
            All Posts will Publish again!!
        </div>

        <x-slot:actions>
            <x-button label="Cancel" color="secondary" @click="$wire.confirmingRestoreAll = false" />
            <x-button label="Restore" color="danger" spinner wire:click="restoreAllPosts()" />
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
