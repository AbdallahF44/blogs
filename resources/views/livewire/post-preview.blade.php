<div wire:poll.depounse.1000ms class="max-w-4xl mx-auto px-4 lg:px-0 py-10 space-y-10">
    {{-- @dump($post->image) --}}
    @include('livewire.partial.loader')
    @section('nav-btn')
        <a href="{{ route('postsList') }}" class="btn btn-sm btn-outline-primary rounded me-2">
            Posts
        </a>
    @endsection
    <x-card class="space-y-6 shadow-lg border border-base-300 p-6">

        {{-- Post Header: Author Info --}}
        <a title='Go to the {{ $post->user->name }} profile' href="{{ route('profile', ['user' => $post->user->name]) }}">
            <div class="my-3 flex items-center gap-3 text-sm text-base-content font-medium">
                <img src="{{ Storage::url($post->user->image) }}" class="w-7 h-7 rounded-full">
                <div>
                    <p>{{ $post->user->name }}</p>
                    <p class="text-xs text-gray-500">{{ $post->created_at }}</p>
                </div>
            </div>
        </a>

        {{-- Post Title --}}
        <h2 class="my-2 text-xl font-bold text-base-content">{{ $post->title }}</h2>
        {{-- @dump() --}}
        @if ($post->image !== null)
            <div>
                <img class="h-60 rounded-lg m-auto my-4" src=" {{ asset('storage/' . $post->image) }}">
            </div>
        @endif
        {{-- Post Content --}}
        <p class="my-2 text-base text-base-content leading-relaxed">
            {{ $post->body }}
        </p>
        {{-- Category --}}
        <p class="text-sm  font-semibold my-4">
            Category: <a href="{{ route('postsList', ['category' => $post->category->name]) }}" target="_blank"
                class="text-primary hover:underline">
                {{ $post->category->name }}
            </a>
        </p>
        {{-- Comments --}}
        <div>
            @auth

                @if (auth()->user()->id === $post->user->id or auth()->user()->hasRole('administrator'))
                    <x-button label="Edit Post" size="sm" primary wire:click="edit({{ $post }})" />
                @endif
            @endauth
        </div>
    </x-card>
    @include('livewire.partial.edit-post-modal')
    {{-- Add Comment Form --}}
    @auth
        <x-card class="space-y-6 shadow-lg border border-base-300 p-6">
            <form wire:submit.prevent="addComment({{ $post->id }})" class="space-y-3">
                <x-textarea wire:model.defer="newComment.{{ $post->id }}" label="Your Comment"
                    placeholder="Write your comment here..." />

                <div class="flex justify-end">
                    <x-button primary spinner label="Post Comment" type="submit" />
                </div>

                {{-- @error("newComment.$post->id")
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror --}}
            </form>
        </x-card>
    @endauth
    @guest
        <span class="text-xs my2 text-gray-500">You cannot write a comment!<br>Login or Register to write
            it!</span>
    @endguest
    <div class="space-y-3">

        @php
            $latestComments = $post->comments()->latest()->get();
        @endphp

        @if ($latestComments->isEmpty())
            <p class="text-sm text-gray-500 italic">No comments yet.</p>
        @else
            <h4 class="text-sm font-bold text-base-content">Latest Comments:</h4>
            @foreach ($latestComments as $comment)
                <x-card class="space-y-6 shadow-lg border border-base-300 p-6">
                    {{-- @if ($comment->user) --}}
                    <x-card class="bg-base-200 border border-base-300 p-3 cursor-pointer"
                        wire:click="editComment({{ $comment }})">
                        <div class="flex justify-between items-center text-xs text-gray-500 mb-1">
                            {{-- <span>{{ $comment->id }}</span> --}}
                            <span>{{ $comment->user->name }}</span>
                            <span>{{ $comment->created_at }}</span>
                        </div>
                        <div class="text-sm text-base-content">
                            {{ $comment->body }}
                        </div>
                        {{-- <x-button icon="o-pencil" size="sm" wire:click="editComment({{ $comment }})"
                                responsive class='float-end' /> --}}
                    </x-card>
                </x-card>

                {{-- @endif --}}
            @endforeach

        @endif
    </div>




</div>
