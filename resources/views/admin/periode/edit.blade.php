<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Edit Periode</h2></x-slot>
    <div class="py-8"><div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8"><form method="POST" action="{{ route('admin.periode.update', $periode) }}" class="bg-white p-6 shadow sm:rounded-lg">@method('PUT') @include('admin.periode.form')</form></div></div>
</x-app-layout>
