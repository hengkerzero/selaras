<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-extrabold tracking-tight text-[#142B4F]">
            {{ __('Dashboard') }}
        </h1>
    </x-slot>

    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
            <div class="p-6 text-sm font-medium text-[#142B4F]">
                {{ __("You're logged in!") }}
            </div>
        </div>
    </div>
</x-app-layout>
