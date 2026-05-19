@props([
    'sidebar' => false,
])

@if($sidebar)
    <flux:sidebar.brand name="Extension Africa" {{ $attributes }}>
        <x-slot name="logo">
            <img
                src="{{ asset('logo.png') }}"
                alt="Your Company Logo"
                class="h-14 w-auto object-contain"
            >
        </x-slot>
    </flux:sidebar.brand>
@else
    <flux:brand name="Extension Africa" {{ $attributes }}>
        <x-slot name="logo">
            <img
                src="{{ asset('logo.png') }}"
                alt="Your Company Logo"
                class="size-8 rounded-md object-contain"
            >
        </x-slot>
    </flux:brand>
@endif
