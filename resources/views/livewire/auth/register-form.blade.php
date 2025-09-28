<div>
    @include('livewire.partial.loader')
    @section('authBTN')
        <a href="{{ route('login') }}" class="btn btn-sm btn-outline-primary rounded me-2">
            Login
        </a>
    @endsection
    <div class="max-w-md mx-auto mt-10 p-6 rounded-xl shadow-lg bg-base-100 text-base-content">
        @if (session()->has('error'))
            <div class="alert alert-error shadow-lg mb-4">
                <x-icon name="o-x-circle" class="w-5 h-5" />
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <form wire:submit.prevent="register" class="space-y-4">
            <x-file wire:model="image" accept="image/png, image/jpeg">
                <x-button label="Add Photo" />
            </x-file>
            @if ($image)
                <div>
                    <img class="h-40 rounded-lg m-auto"
                        src=" {{ is_string($image) ? asset('storage/' . $image) : $image->temporaryUrl() }}">
                </div>
            @endif
            <x-input label="Name" wire:model.defer="name" name="name" />
            <x-input label="Email Address" wire:model.defer="email" name="email" />
            <x-input label="Password" type="password" wire:model.defer="password" name="password" />
            <x-input label="Confirm Password" type="password" wire:model.defer="password_confirmation"
                name="password_confirmation" />
            <x-button type="submit" label="Register" spinner class="mt-4 w-full" />
        </form>
    </div>
</div>
