@extends('layouts.app')

@section('title', 'Buat Proyek - ' . ($station?->name ?? 'KBRBaik'))

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">
    <div class="mb-6">
        <a href="{{ route('komunitas.show', $community->slug) }}" class="text-sm text-primary-600 hover:underline">&larr; Kembali ke {{ $community->name }}</a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
        <h1 class="text-2xl font-bold mb-6">Buat Proyek Baru</h1>

        @if ($errors->any())
        <div class="bg-red-50 text-red-600 text-sm p-3 rounded-lg mb-4">
            @foreach ($errors->all() as $err)
            <p>{{ $err }}</p>
            @endforeach
        </div>
        @endif

        <form method="POST" action="{{ route('komunitas.proyek.store', $community->slug) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">Nama Proyek</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Deskripsi</label>
                <textarea name="description" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 outline-none">{{ old('description') }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Tipe Proyek</label>
                <select name="type" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 outline-none">
                    <option value="content">Konten</option>
                    <option value="podcast">Podcast</option>
                    <option value="series">Series</option>
                    <option value="campaign">Kampanye</option>
                </select>
            </div>
            <button type="submit" class="w-full bg-primary-600 text-white py-2.5 rounded-lg font-semibold hover:bg-primary-700 transition">
                Buat Proyek
            </button>
        </form>
    </div>
</div>
@endsection
