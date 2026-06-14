@extends('layouts.app')

@section('title', $community->name . ' - ' . ($station?->name ?? 'KBRBaik'))

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    {{-- Header --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-8">
        @if ($community->cover_image)
        <img src="{{ asset('storage/' . $community->cover_image) }}" alt="" class="w-full h-48 object-cover">
        @else
        <div class="w-full h-48 bg-gradient-to-br from-primary-100 to-primary-200"></div>
        @endif
        <div class="p-6">
            <div class="flex items-start justify-between">
                <div>
                    <h1 class="text-2xl font-bold">{{ $community->name }}</h1>
                    <p class="text-gray-500 mt-1">{{ $community->description }}</p>
                </div>
                <div class="flex gap-2">
                    @auth
                        @if ($isMember)
                        <span class="px-4 py-2 bg-green-50 text-green-700 text-sm font-semibold rounded-lg">Anggota</span>
                        @elseif ($isPending)
                        <span class="px-4 py-2 bg-yellow-50 text-yellow-700 text-sm font-semibold rounded-lg">Menunggu</span>
                        @else
                        <form method="POST" action="{{ route('komunitas.join', $community->slug) }}">
                            @csrf
                            <button type="submit" class="px-5 py-2 bg-primary-600 text-white rounded-lg text-sm font-semibold hover:bg-primary-700 transition">
                                + Gabung
                            </button>
                        </form>
                        @endif
                    @else
                    <a href="{{ route('masuk') }}" class="px-5 py-2 bg-primary-600 text-white rounded-lg text-sm font-semibold hover:bg-primary-700 transition">
                        Masuk untuk Gabung
                    </a>
                    @endauth
                </div>
            </div>
            <div class="flex items-center gap-6 mt-4 text-sm text-gray-400">
                <span>{{ $community->approvedMembers->count() }} anggota</span>
                <span>{{ $community->projects->count() }} proyek</span>
                <span>Dibuat oleh {{ $community->creator->name }}</span>
            </div>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-8">
        {{-- Proyek --}}
        <div class="lg:col-span-2 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold">Proyek</h2>
                @auth
                    @if ($isMember)
                    <a href="{{ route('komunitas.proyek.buat', $community->slug) }}" class="text-primary-600 hover:underline text-sm font-semibold">+ Buat Proyek</a>
                    @endif
                @endauth
            </div>

            @if ($community->projects->isEmpty())
            <p class="text-gray-400 text-center py-8">Belum ada proyek.</p>
            @else
                @foreach ($community->projects as $project)
                <a href="{{ route('komunitas.proyek.show', [$community->slug, $project->slug]) }}" class="block bg-white rounded-xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition">
                    <h3 class="font-bold">{{ $project->name }}</h3>
                    <p class="text-sm text-gray-500 mt-1">{{ $project->description }}</p>
                    <div class="flex items-center gap-4 mt-3 text-xs text-gray-400">
                        <span>Tipe: {{ $project->type }}</span>
                        <span>{{ $project->posts->count() + $project->episodes->count() }} konten</span>
                    </div>
                </a>
                @endforeach
            @endif
        </div>

        {{-- Anggota --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h2 class="font-bold mb-4">Anggota ({{ $community->approvedMembers->count() }})</h2>
            <div class="space-y-3">
                @forelse ($community->approvedMembers as $member)
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-primary-100 flex items-center justify-center text-xs font-bold text-primary-600">
                        {{ substr($member->user->name, 0, 2) }}
                    </div>
                    <div>
                        <p class="text-sm font-medium">{{ $member->user->name }}</p>
                        <p class="text-xs text-gray-400">{{ $member->role }}</p>
                    </div>
                </div>
                @empty
                <p class="text-sm text-gray-400">Belum ada anggota.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
