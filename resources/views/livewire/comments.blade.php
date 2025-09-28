<div wire:poll.depounse.1000ms>
    @include('livewire.partial.loader')
    <x-card>
        @if (session()->has('success'))
            <x-alert title="Success" description="{{ session('success') }}" icon="o-check-circle" class="alert-success" />
        @endif
        @if (session()->has('danger'))
            <x-alert title="Deleted!" description="{{ session('danger') }}" icon="o-check-circle" class="alert-error" />
        @endif

        <div class="flex items-center justify-between mb-4 gap-2 mt-2">
            <x-input wire:model.live.debounce.300ms="search" placeholder="Searching..." class="w-full" />


        </div>
        <x-table :headers="$headers" :rows="$comments" :sort-by="$sortBy">
            @scope('cell_body', $comment)
                {{ \Illuminate\Support\Str::limit($comment->body, 20) }}
            @endscope
            @scope('cell_post', $comment)
                <span class="text-gray-500"> {{ \Illuminate\Support\Str::limit($comment->post->title, 20) }}</span>
            @endscope
            @scope('cell_user', $comment)
                <span class="text-gray-500">{{ $comment->user->name }}</span>
            @endscope
            @scope('cell_actions', $comment)
                <div class="flex items-center gap-2">

                    <x-button icon="o-eye" size="sm" wire:click="show({{ $comment }})" />

                    <x-button lable="Edit" icon="o-pencil" size="sm" wire:click="edit({{ $comment }})" />
                    <x-button icon="o-trash" color="danger" size="sm"
                        wire:click="confirmDelete({{ $comment->id }})" />
                </div>
            @endscope

        </x-table>
        <div class="mt-4">
            {{ $comments->links() }}
        </div>
    </x-card>

    {{-- modal show --}}
    <x-modal class="backdrop-blur" wire:model="showComment" title="Comment: {{ $commentInShow->post->title ?? '' }}"
        separator>
        {{-- النموذج --}}
        <x-form>
            <div class="space-y-4">
                <div class="mb-4">
                    <x-textarea label="Body" readonly wire:model="show_comment_body" placeholder="Comment Body ..."
                        rows="5" />
                </div>
            </div>

            {{-- الأزرار --}}
            <x-slot:actions>
                <x-button label="Cancel" color="secondary" @click="$wire.showComment = false" />

                <x-button label="Edit" color="primary" spinner wire:click="edit({{ $commentInShow }})" />
            </x-slot:actions>
        </x-form>

    </x-modal>
    {{-- modal edit --}}
    <x-modal class="backdrop-blur" wire:model="confirmingUpdate" title="Edit Comment: {{ $edit_comment_post }}"
        separator>
        {{-- النموذج --}}
        <x-form>
            <div class="space-y-4">
                <div class="mb-4">
                    <x-textarea label="Body" wire:model="edit_comment_body" placeholder="Comment Body ..."
                        rows="5" />
                </div>
            </div>

            {{-- الأزرار --}}
            <x-slot:actions>
                <x-button label="Cancel" color="secondary" @click="$wire.confirmingUpdate = false" />

                <x-button label="Update" color="primary" spinner wire:click="update" />
            </x-slot:actions>
        </x-form>

    </x-modal>
    {{-- modal delete --}}
    <x-modal wire:model="confirmingDelete" title="Confirming for Delete:" separator>
        <div class="text-red-600 font-semibold mb-4">
            Are you sure to delete this Comment?
        </div>

        <x-slot:actions>
            <x-button label="Cancel" color="secondary" @click="$wire.confirmingDelete = false" />
            <x-button label="Delete" color="danger" spinner wire:click="delete" />
        </x-slot:actions>
    </x-modal>
</div>
