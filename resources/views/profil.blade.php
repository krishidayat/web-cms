@extends('layouts.app')

@section('title', 'Profil - ' . ($station?->name ?? 'KBRBaik'))

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
        <div class="flex items-center gap-4 mb-6">
            <div class="w-16 h-16 rounded-full bg-primary-100 flex items-center justify-center text-xl font-bold text-primary-600">
                {{ substr(auth()->user()->name, 0, 2) }}
            </div>
            <div>
                <h1 class="text-xl font-bold">{{ auth()->user()->name }}</h1>
                <p class="text-sm text-gray-500">{{ auth()->user()->email }}</p>
            </div>
        </div>

        <div class="space-y-4 text-sm">
            <div class="flex justify-between py-3 border-b border-gray-100">
                <span class="text-gray-500">Nama</span>
                <span>{{ auth()->user()->name }}</span>
            </div>
            <div class="flex justify-between py-3 border-b border-gray-100">
                <span class="text-gray-500">Email</span>
                <span>{{ auth()->user()->email }}</span>
            </div>
            <div class="flex justify-between py-3 border-b border-gray-100">
                <span class="text-gray-500">No. WA</span>
                <span>{{ auth()->user()->phone ?? '-' }}</span>
            </div>
            <div class="flex justify-between py-3 border-b border-gray-100">
                <span class="text-gray-500">Role</span>
            <div class="flex justify-between py-3 border-b border-gray-100">                <span class="text-gray-500">Studio</span>                <span>{{ auth()->user()->studio->name ?? "-" }}</span>            </div>
                <span>{{ auth()->user()->role ?? 'user' }}</span>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}" class="mt-6">
            @csrf
            <button type="submit" class="w-full bg-gray-100 text-gray-700 py-2 rounded-lg font-medium hover:bg-gray-200 transition">
                Keluar
            </button>
        </form>
    </div>
</div>
@endsection
