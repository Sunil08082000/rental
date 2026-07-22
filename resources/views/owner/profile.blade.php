@extends('layouts.dashboard')

@section('title', 'My Profile - RentHub')
@section('header_title', 'My Profile')

@section('content')
<div class="max-w-3xl mx-auto glass-card p-8">
    <div class="flex items-center gap-4 mb-8 pb-6 border-b border-slate-800">
        <div class="w-20 h-20 rounded-full bg-slate-900 border border-slate-700 flex items-center justify-center overflow-hidden shrink-0">
            @if(auth()->user()->avatar)
                <img src="{{ Str::startsWith(auth()->user()->avatar, 'http') ? auth()->user()->avatar : asset('storage/' . auth()->user()->avatar) }}" class="w-full h-full object-cover">
            @else
                <span class="text-2xl font-bold text-white">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
            @endif
        </div>
        <div>
            <h2 class="text-xl font-bold text-white">{{ auth()->user()->name }}</h2>
            <p class="text-slate-400 text-sm flex items-center gap-2 mt-1">
                <i class="fa-solid fa-envelope text-indigo-400"></i> {{ auth()->user()->email }}
            </p>
            <span class="inline-block mt-2 px-2.5 py-0.5 rounded-full bg-indigo-600/20 text-indigo-400 font-bold text-[10px] uppercase border border-indigo-500/30">
                {{ ucfirst(auth()->user()->role) }} Account
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-sm font-bold flex items-center gap-2">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('owner.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="md:col-span-2">
                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Profile Photo</label>
                <div id="image-preview" class="mb-3 hidden">
                    <img src="" class="h-20 w-20 object-cover rounded-full border border-slate-700" alt="Preview">
                </div>
                <input type="file" name="avatar" accept="image/*" onchange="previewImage(event, 'image-preview')" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-base md:text-xs text-white file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Full Name *</label>
                <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-base md:text-xs text-white">
                @error('name')<span class="text-rose-400 text-xs mt-1">{{ $message }}</span>@enderror
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Email Address *</label>
                <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-base md:text-xs text-white">
                @error('email')<span class="text-rose-400 text-xs mt-1">{{ $message }}</span>@enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Mobile Number</label>
                <input type="text" name="mobile" value="{{ old('mobile', auth()->user()->mobile) }}" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-base md:text-xs text-white" placeholder="+91 ...">
                @error('mobile')<span class="text-rose-400 text-xs mt-1">{{ $message }}</span>@enderror
            </div>
        </div>

        <button type="submit" class="btn-rent-primary w-full py-3.5 rounded-xl font-bold text-sm shadow-lg mt-4 flex items-center justify-center gap-2">
            <i class="fa-solid fa-floppy-disk"></i> Save Profile Changes
        </button>
    </form>
</div>
@endsection

@section('scripts')
<script>
    function previewImage(event, previewId) {
        const reader = new FileReader();
        reader.onload = function(){
            const output = document.getElementById(previewId);
            output.querySelector('img').src = reader.result;
            output.classList.remove('hidden');
        };
        if(event.target.files[0]) {
            reader.readAsDataURL(event.target.files[0]);
        }
    }
</script>
@endsection
