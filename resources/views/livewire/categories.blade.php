<div wire:poll.depounse.1000ms>
    @include('livewire.partial.loader')
    <x-card>

        <div class="flex items-center justify-between mb-4 gap-2 mt-2">
            <div class="flex gap-4">
                <x-input wire:model="name" placeholder="Category Name..." class="" />
                <x-button label="Create" color="primary" spinner wire:click="create" />
            </div>
            <x-input wire:model.live.debounce.300ms="search" placeholder="Searching..." class="w-full" />

        </div>
        <x-table :headers="$headers" :rows="$categories" :sort-by="$sortBy">
            @scope('cell_name', $category)
                <a href="{{ route('postsList', ['category' => $category->name]) }}" target="_blank"
                    class="text-primary hover:underline">
                    {{ $category->name }}
                </a>
            @endscope
            @scope('cell_posts', $category)
                {{ count($category->posts) }}
            @endscope
            @scope('cell_actions', $category)
                <div class="flex items-center gap-2">
                    <x-button lable="Edit" icon="o-pencil" size="sm" wire:click="edit({{ $category }})" />
                    <x-button icon="o-trash" color="danger" size="sm"
                        wire:click="confirmDelete({{ $category->id }})" />
                </div>
            @endscope

        </x-table>
        <div class="mt-4">
            {{ $categories->links() }}
        </div>
    </x-card>
    {{-- modal edit --}}
    <x-modal class="" wire:model="confirmingUpdate" title="Edit Category" separator>
        {{-- النموذج --}}
        <x-form>
            <div class="space-y-4">
                <div class="mb-4">
                    <x-input label='Category Name' wire:model="edit_category_name" placeholder="Category Name..."
                        class="" />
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
            Are you sure to delete this Category?
        </div>

        <x-slot:actions>
            <x-button label="Cancel" color="secondary" @click="$wire.confirmingDelete = false" />
            <x-button label="Delete" color="danger" spinner wire:click="delete" />
        </x-slot:actions>
    </x-modal>
</div>
