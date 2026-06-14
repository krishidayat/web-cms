@extends('layouts.app')

@section('title', 'Komunitas - ' . ($station?->name ?? 'KBRBaik'))

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-bold">Komunitas</h1>
        @auth
        <a href="{{ route('komunitas.buat') }}" class="bg-primary-600 text-white px-5 py-2 rounded-lg text-sm font-semibold hover:bg-primary-700 transition">
            + Buat Komunitas
        </a>
        @endauth
    </div>

    @if ($communities->isEmpty())
    <div class="text-center py-16">
        <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        <p class="text-gray-500">Belum ada komunitas.</p>
        @auth
        <a href="{{ route('komunitas.buat') }}" class="text-primary-600 hover:underline text-sm mt-2 inline-block">Buat komunitas baru</a>
        @else
        <a href="{{ route('masuk') }}" class="text-primary-600 hover:underline text-sm mt-2 inline-block">Masuk untuk membuat komunitas</a>
        @endauth
    </div>
    @else
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($communities as $community)
        <a href="{{ route('komunitas.show', $community->slug) }}" class="block bg-white rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition overflow-hidden">
            @if ($community->cover_image)
            <img src="{{ asset('storage/' . $community->cover_image) }}" alt="{{ $community->name }}" class="w-full h-36 object-cover">
            @else
            <div class="w-full h-36 bg-gradient-to-br from-primary-100 to-primary-200 flex items-center justify-center">
                <svg class="w-12 h-12 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            @endif
            <div class="p-5">
                <h3 class="font-bold mb-1">{{ $community->name }}</h3>
                <p class="text-sm text-gray-500 line-clamp-2">{{ $community->description }}</p>
                <div class="flex items-center gap-4 mt-3 text-xs text-gray-400">
                    <span>{{ $community->approvedMembers->count() }} anggota</span>
                    <span>{{ $community->projects->count() }} proyek</span>
                </div>
            </div>
        </a>
        @endforeach
    </div>
    @endif
</div>
@endsection
