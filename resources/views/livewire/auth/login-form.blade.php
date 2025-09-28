<div>
    @include('livewire.partial.loader')
    @section('authBTN')
        <a href="{{ route('register') }}" class="btn btn-sm btn-outline-primary rounded me-2">
            Register
        </a>
    @endsection
    <div class="max-w-md mx-auto mt-10 p-6 rounded-xl shadow-lg bg-base-100 text-base-content">
        @if (session()->has('error'))
            <div class="alert alert-error shadow-lg mb-4">
                <x-icon name="o-x-circle" class="w-5 h-5" />
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <form wire:submit.prevent="login" class="space-y-4">
            <x-input label="Email Address" wire:model.defer="email" name="email" />
            <x-input label="Password" type="password" wire:model.defer="password" name="password" />

            <x-button type="submit" label="Login" spinner class="mt-4 w-full" />
        </form>
    </div>
</div>
