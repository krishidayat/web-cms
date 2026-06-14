@extends('layouts.app')

@section('title', $project->name . ' - ' . ($station?->name ?? 'KBRBaik'))

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="mb-6">
        <a href="{{ route('komunitas.show', $community->slug) }}" class="text-sm text-primary-600 hover:underline">&larr; Kembali ke {{ $community->name }}</a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8">
        <h1 class="text-2xl font-bold">{{ $project->name }}</h1>
        <p class="text-gray-500 mt-1">{{ $project->description }}</p>
        <div class="flex items-center gap-4 mt-3 text-sm text-gray-400">
            <span>Tipe: {{ $project->type }}</span>
            <span>Status: {{ $project->status }}</span>
        </div>
    </div>

    {{-- Konten --}}
    <div class="space-y-4">
        <h2 class="text-xl font-bold">Konten</h2>

        @if ($posts->isEmpty() && $episodes->isEmpty())
        <p class="text-gray-400 text-center py-8">Belum ada konten untuk proyek ini.</p>
        @endif

        @foreach ($posts as $post)
        <a href="{{ route('post', $post->slug) }}" class="block bg-white rounded-xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition">
            <h3 class="font-bold">{{ $post->title }}</h3>
            <p class="text-sm text-gray-500 mt-1">{{ $post->excerpt }}</p>
        </a>
        @endforeach

        @foreach ($episodes as $episode)
        <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
            <h3 class="font-bold">{{ $episode->title }}</h3>
            @if ($episode->description)
            <p class="text-sm text-gray-500 mt-1">{{ $episode->description }}</p>
            @endif
            @if ($episode->audio_file)
            <audio controls class="w-full mt-3" preload="none">
                <source src="{{ asset('storage/' . $episode->audio_file) }}" type="audio/mpeg">
            </audio>
            @endif
        </div>
        @endforeach
    </div>
</div>
@endsection
