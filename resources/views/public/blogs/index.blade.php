@extends('layouts.app')

@section('title', 'Rental Advice & Property Insights Blog - RentHub')

@section('content')
<div class="py-16 bg-slate-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <h1 class="text-4xl font-extrabold text-white">Rental Advice & Tech Insights</h1>
            <p class="text-slate-400 text-sm mt-2">Latest tips, legal guidelines, and SaaS management strategies for room owners & tenants</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($blogs as $blog)
                <div class="glass-card overflow-hidden group">
                    <div class="h-48 overflow-hidden">
                        <img src="{{ $blog->image }}" alt="{{ $blog->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="p-6">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-indigo-400 block mb-2">{{ $blog->published_at->format('M d, Y') }} &bull; {{ $blog->author }}</span>
                        <h3 class="font-bold text-lg text-white group-hover:text-indigo-400 transition-colors mb-2 line-clamp-2">{{ $blog->title }}</h3>
                        <p class="text-slate-400 text-xs line-clamp-3 mb-4">{{ $blog->excerpt }}</p>
                        <a href="{{ route('public.blogs.show', $blog->slug) }}" class="text-xs font-bold text-indigo-400 hover:underline flex items-center gap-1">
                            Read Full Article <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
