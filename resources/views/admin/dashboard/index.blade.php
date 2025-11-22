{{-- resources/views/admin/dashboard/index.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-slate-800">Dashboard</h1>
        <p class="text-sm text-slate-500 mt-1">
            Tasbih অ্যাপের সারাংশ এক নজরে।
        </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8">
        {{-- Total Categories --}}
        <div class="rounded-xl bg-white border border-slate-200 shadow-sm p-4 flex items-center justify-between">
            <div>
                <p class="text-xs uppercase tracking-wide text-slate-400 font-semibold">
                    Total Categories
                </p>
                <p class="mt-1 text-2xl font-semibold text-slate-800">
                    {{ $totalCategories }}
                </p>
            </div>
            <div class="h-10 w-10 rounded-full bg-sky-50 border border-sky-200 flex items-center justify-center">
                <span class="text-sky-500 text-lg">📂</span>
            </div>
        </div>

        {{-- Active Categories --}}
        <div class="rounded-xl bg-white border border-slate-200 shadow-sm p-4 flex items-center justify-between">
            <div>
                <p class="text-xs uppercase tracking-wide text-slate-400 font-semibold">
                    Active Categories
                </p>
                <p class="mt-1 text-2xl font-semibold text-emerald-700">
                    {{ $activeCategories }}
                </p>
            </div>
            <div class="h-10 w-10 rounded-full bg-emerald-50 border border-emerald-200 flex items-center justify-center">
                <span class="text-emerald-600 text-lg">✅</span>
            </div>
        </div>

        {{-- Total Duas --}}
        <div class="rounded-xl bg-white border border-slate-200 shadow-sm p-4 flex items-center justify-between">
            <div>
                <p class="text-xs uppercase tracking-wide text-slate-400 font-semibold">
                    Total Duas
                </p>
                <p class="mt-1 text-2xl font-semibold text-slate-800">
                    {{ $totalDuas }}
                </p>
            </div>
            <div class="h-10 w-10 rounded-full bg-indigo-50 border border-indigo-200 flex items-center justify-center">
                <span class="text-indigo-600 text-lg">📜</span>
            </div>
        </div>

        {{-- Active Duas --}}
        <div class="rounded-xl bg-white border border-slate-200 shadow-sm p-4 flex items-center justify-between">
            <div>
                <p class="text-xs uppercase tracking-wide text-slate-400 font-semibold">
                    Active Duas
                </p>
                <p class="mt-1 text-2xl font-semibold text-emerald-700">
                    {{ $activeDuas }}
                </p>
            </div>
            <div class="h-10 w-10 rounded-full bg-emerald-50 border border-emerald-200 flex items-center justify-center">
                <span class="text-emerald-600 text-lg">🌙</span>
            </div>
        </div>
        {{-- Total Visitors --}}
        <div class="rounded-xl bg-white border border-slate-200 shadow-sm p-4 flex items-center justify-between">
            <div>
                <p class="text-xs uppercase tracking-wide text-slate-400 font-semibold">
                    Total Visitors
                </p>
                <p class="mt-1 text-2xl font-semibold text-slate-800">
                    {{ number_format($totalVisits) }}
                </p>
                <p class="text-xs text-slate-400 mt-1">
                    কতবার ক্লায়েন্ট সাইট ভিজিট হয়েছে
                </p>
            </div>
            <div class="h-10 w-10 rounded-full bg-rose-50 border border-rose-200 flex items-center justify-center">
                <span class="text-rose-500 text-lg">👥</span>
            </div>
        </div>

    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        {{-- Quick Actions --}}
        <div class="md:col-span-2 rounded-xl bg-white border border-slate-200 shadow-sm p-4">
            <h2 class="text-sm font-semibold text-slate-700 mb-3">
                Quick Actions
            </h2>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.categories.index') }}"
                    class="inline-flex items-center rounded-lg bg-sky-600 px-4 py-2 text-xs font-medium text-white shadow hover:bg-sky-700">
                    Manage Categories
                </a>
                <a href="{{ route('admin.duas.index') }}"
                    class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-xs font-medium text-white shadow hover:bg-indigo-700">
                    Manage Duas
                </a>
            </div>
        </div>
    </div>
@endsection
