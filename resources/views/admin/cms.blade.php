@extends('layouts.dashboard')

@section('title', 'CMS & Templates - RentHub Admin')
@section('header_title', 'Content Management & Templates')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-bold text-white">Content & Template Controls</h2>
    </div>

    <!-- CMS Tabs -->
    <ul class="nav nav-pills mb-6 bg-slate-900 p-1 rounded-xl border border-slate-800" id="cmsTab" role="tablist">
        <li class="nav-item">
            <button class="nav-link active rounded-lg text-xs font-bold py-2.5 text-slate-300" id="blogs-tab" data-bs-toggle="tab" data-bs-target="#blogs-pane" type="button">
                <i class="fa-solid fa-pen-to-square mr-1"></i> Articles & Blogs ({{ $blogs->count() }})
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link rounded-lg text-xs font-bold py-2.5 text-slate-300" id="faqs-tab" data-bs-toggle="tab" data-bs-target="#faqs-pane" type="button">
                <i class="fa-solid fa-circle-question mr-1"></i> FAQs ({{ $faqs->count() }})
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link rounded-lg text-xs font-bold py-2.5 text-slate-300" id="banners-tab" data-bs-toggle="tab" data-bs-target="#banners-pane" type="button">
                <i class="fa-solid fa-images mr-1"></i> Promotional Banners ({{ $banners->count() }})
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link rounded-lg text-xs font-bold py-2.5 text-slate-300" id="templates-tab" data-bs-toggle="tab" data-bs-target="#templates-pane" type="button">
                <i class="fa-solid fa-envelope-open-text mr-1"></i> Notification Templates ({{ $templates->count() }})
            </button>
        </li>
    </ul>

    <div class="tab-content">
        <!-- Blogs Pane -->
        <div class="tab-pane fade show active" id="blogs-pane">
            <div class="glass-card p-6">
                <h3 class="font-bold text-white text-base mb-4">Blog Articles List</h3>
                <div class="space-y-3">
                    @foreach($blogs as $b)
                        <div class="p-3 rounded-xl bg-slate-900 border border-slate-800 flex items-center justify-between">
                            <div>
                                <span class="font-bold text-white text-sm block">{{ $b->title }}</span>
                                <span class="text-xs text-slate-400">By {{ $b->author }} &bull; {{ $b->published_at->format('d M Y') }}</span>
                            </div>
                            <span class="px-2.5 py-1 rounded-full bg-emerald-500/20 text-emerald-400 text-[10px] font-bold">Published</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- FAQs Pane -->
        <div class="tab-pane fade" id="faqs-pane">
            <div class="glass-card p-6">
                <h3 class="font-bold text-white text-base mb-4">Frequently Asked Questions</h3>
                <div class="space-y-3">
                    @foreach($faqs as $f)
                        <div class="p-3 rounded-xl bg-slate-900 border border-slate-800">
                            <span class="font-bold text-white text-sm block">{{ $f->question }}</span>
                            <p class="text-xs text-slate-400 mt-1">{{ $f->answer }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Banners Pane -->
        <div class="tab-pane fade" id="banners-pane">
            <div class="glass-card p-6">
                <h3 class="font-bold text-white text-base mb-4">Homepage Promo Banners</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($banners as $ban)
                        <div class="rounded-xl overflow-hidden bg-slate-900 border border-slate-800 p-3">
                            <img src="{{ $ban->image_url }}" class="h-32 w-full object-cover rounded-lg mb-2">
                            <span class="font-bold text-white text-sm block">{{ $ban->title }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Templates Pane -->
        <div class="tab-pane fade" id="templates-pane">
            <div class="glass-card p-6">
                <h3 class="font-bold text-white text-base mb-4">Automated WhatsApp / Email Templates</h3>
                <div class="space-y-3">
                    @foreach($templates as $t)
                        <div class="p-3 rounded-xl bg-slate-900 border border-slate-800">
                            <span class="font-bold text-indigo-400 text-xs uppercase block">{{ $t->type }} &bull; {{ $t->title }}</span>
                            <p class="text-slate-300 font-mono text-xs mt-1 bg-slate-950 p-2 rounded-lg">{{ $t->body }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
