<x-app-layout>
    <x-slot name="header"><div class="flex flex-wrap items-center justify-between gap-4"><div><p class="text-sm font-medium text-indigo-600">{{ __('Usuarios') }}</p><h2 class="text-xl font-semibold leading-tight text-slate-900">{{ __('Nuevo empleado') }}</h2></div><a href="{{ route('usuarios.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">{{ __('Volver') }}</a></div></x-slot>
    <div class="ag-page py-8"><div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8"><div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm"><form method="POST" action="{{ route('usuarios.store') }}" enctype="multipart/form-data">@csrf @include('usuarios._form', ['user' => null])</form></div></div></div>
</x-app-layout>
