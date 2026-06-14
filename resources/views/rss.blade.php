@php
    $feedUrl = url('podcasts.rss');
    $siteUrl = url('/');
    $updated = $episodes?->first()?->published_at ?? now();
@endphp<?xml version="1.0" encoding="UTF-8"?>
<rss version="2.0"
     xmlns:itunes="http://www.itunes.com/dtds/podcast-1.0.dtd"
     xmlns:content="http://purl.org/rss/1.0/modules/content/"
     xmlns:atom="http://www.w3.org/2005/Atom">
    <channel>
        <title>{{ $station?->name ?? 'Podcast' }}</title>
        <link>{{ $siteUrl }}</link>
        <description>{{ $station?->description ?? 'Podcast terbaru' }}</description>
        <language>id</language>
        <lastBuildDate>{{ $updated->format('r') }}</lastBuildDate>
        <atom:link href="{{ $feedUrl }}" rel="self" type="application/rss+xml"/>
        <itunes:author>{{ $station?->name ?? 'Pojok' }}</itunes:author>
        <itunes:summary>{{ $station?->description ?? '' }}</itunes:summary>

        @foreach ($episodes as $episode)
        <item>
            <title>{{ $episode->title }}</title>
            <description>{{ $episode->description ?? '' }}</description>
            <link>{{ $siteUrl }}</link>
            <guid isPermaLink="false">{{ $episode->id }}-{{ $episode->slug ?? $episode->id }}</guid>
            <pubDate>{{ $episode->published_at?->format('r') ?? $episode->created_at->format('r') }}</pubDate>
            <enclosure url="{{ asset('storage/' . $episode->audio_file) }}" length="0" type="audio/mpeg"/>
            <itunes:duration>{{ $episode->duration ?? 0 }}</itunes:duration>
        </item>
        @endforeach
    </channel>
</rss>
