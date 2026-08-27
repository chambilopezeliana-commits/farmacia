<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold leading-tight text-slate-900">{{ __('Nuevo medicamento') }}</h2></x-slot>
    <div class="min-h-[calc(100vh-9rem)] bg-slate-50 py-8"><div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8"><div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm"><form method="POST" action="{{ route('medicines.store') }}">@csrf @include('medicines._form', ['medicine' => null])</form></div></div></div>
</x-app-layout>
