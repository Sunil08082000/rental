@extends('layouts.app')

@section('title', $blog->title . ' - RentHub Blog')

@section('content')
<div class="py-16 bg-slate-950">
    <div class="max-w-4xl mx-auto px-4">
        <span class="text-xs text-indigo-400 font-bold uppercase tracking-wider block mb-2">{{ $blog->published_at->format('M d, Y') }} &bull; By {{ $blog->author }}</span>
        <h1 class="text-3xl sm:text-4xl font-black text-white mb-6">{{ $blog->title }}</h1>

        <div class="h-80 rounded-2xl overflow-hidden mb-8">
            <img src="{{ $blog->image }}" class="w-full h-full object-cover">
        </div>

        <div class="glass-card p-8 text-slate-300 text-sm leading-relaxed space-y-4">
            {!! $blog->content !!}
        </div>
    </div>
</div>
@endsection
