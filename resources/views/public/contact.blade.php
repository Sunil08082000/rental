@extends('layouts.app')

@section('title', 'Contact Us - RentHub Platform')

@section('content')
<div class="py-16 bg-slate-950">
    <div class="max-w-6xl mx-auto px-4">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <h1 class="text-4xl font-extrabold text-white">Get in Touch</h1>
            <p class="text-slate-400 text-sm mt-2">Have questions about subscription plans, room listings, or tenant billing?</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
            <div class="glass-card p-8">
                <h3 class="text-xl font-bold text-white mb-6">Send Us a Message</h3>
                <form action="{{ route('public.contact.submit') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Your Name</label>
                        <input type="text" name="name" required class="w-full bg-slate-900 border border-slate-700/80 rounded-xl px-4 py-3 text-sm text-slate-100" placeholder="Amit Patel">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Email Address</label>
                        <input type="email" name="email" required class="w-full bg-slate-900 border border-slate-700/80 rounded-xl px-4 py-3 text-sm text-slate-100" placeholder="amit@example.com">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Subject</label>
                        <input type="text" name="subject" required class="w-full bg-slate-900 border border-slate-700/80 rounded-xl px-4 py-3 text-sm text-slate-100" placeholder="Inquiry about Owner Trial Plan">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Message</label>
                        <textarea name="message" rows="4" required class="w-full bg-slate-900 border border-slate-700/80 rounded-xl px-4 py-3 text-sm text-slate-100" placeholder="Type your message here..."></textarea>
                    </div>
                    <button type="submit" class="btn-rent-primary w-full py-3.5 rounded-xl font-bold text-sm">
                        Submit Message <i class="fa-solid fa-paper-plane ml-2"></i>
                    </button>
                </form>
            </div>

            <div class="space-y-6">
                <div class="glass-card p-8">
                    <h3 class="text-xl font-bold text-white mb-4">Contact Details</h3>
                    <ul class="space-y-4 text-sm text-slate-300">
                        <li class="flex items-center gap-3"><i class="fa-solid fa-location-dot text-indigo-400 text-lg"></i> 102 Bandra Heights, Mumbai, Maharashtra 400050</li>
                        <li class="flex items-center gap-3"><i class="fa-solid fa-phone text-emerald-400 text-lg"></i> +91 98765 43210 / +91 98200 11223</li>
                        <li class="flex items-center gap-3"><i class="fa-solid fa-envelope text-purple-400 text-lg"></i> support@renthub-platform.com</li>
                        <li class="flex items-center gap-3"><i class="fa-solid fa-clock text-amber-400 text-lg"></i> Monday - Saturday: 9:00 AM - 8:00 PM</li>
                    </ul>
                </div>

                <div class="h-64 rounded-2xl overflow-hidden border border-slate-800 bg-slate-900 relative flex items-center justify-center">
                    <div class="text-center p-4">
                        <i class="fa-solid fa-map-pin text-4xl text-indigo-500 mb-2"></i>
                        <span class="block font-bold text-white text-sm">Headquarters Location</span>
                        <span class="text-xs text-slate-400">Bandra West, Mumbai</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
