@extends('layouts.app')

@section('title', 'Frequently Asked Questions - RentHub')

@section('content')
<div class="py-16 bg-slate-950 max-w-4xl mx-auto px-4">
    <div class="text-center mb-12">
        <h1 class="text-4xl font-extrabold text-white">Frequently Asked Questions</h1>
        <p class="text-slate-400 text-sm mt-2">Find quick answers to common questions about room booking and SaaS owner subscriptions</p>
    </div>

    <div class="space-y-4">
        @foreach($faqs as $faq)
            <div class="glass-card p-6">
                <h3 class="font-bold text-white text-base mb-2 flex items-center gap-2">
                    <i class="fa-solid fa-circle-question text-indigo-400"></i> {{ $faq->question }}
                </h3>
                <p class="text-slate-300 text-xs leading-relaxed pl-6 border-l-2 border-slate-700">
                    {{ $faq->answer }}
                </p>
            </div>
        @endforeach
    </div>
</div>
@endsection
