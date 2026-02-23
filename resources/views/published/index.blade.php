@extends('layouts.app')

@section('title', 'إصدارات البلدية')

@section('content')
<section class="bg-white">
    <div class="container-page py-6">
        <div class="flex items-center gap-2 text-sm text-slate-500">
            <a href="{{ url('/') }}" class="hover:underline">الرئيسية</a>
            <span>/</span>
            <span class="text-slate-700">إصدارات البلدية</span>
        </div>

        <h1 class="mt-3 text-2xl font-bold text-slate-900">إصدارات البلدية</h1>
        <p class="mt-2 text-sm text-slate-600">ملفات PDF مثل الميزانية، الخطة الاستراتيجية، دليل الخدمات…</p>
    </div>
</section>

<section class="bg-slate-50">
    <div class="container-page py-8">

        {{-- Search --}}
        <form method="GET" class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-200">
            <div class="flex flex-col gap-3 md:flex-row">
                <input name="s" value="{{ request('s') }}"
                       class="w-full rounded-xl border-slate-200 focus:border-yellow-400 focus:ring-yellow-400"
                       placeholder="ابحث بعنوان الملف..." />

                <button class="rounded-xl bg-[var(--primary)] px-4 py-2 text-white font-semibold">
                    بحث
                </button>
            </div>
        </form>

        {{-- List --}}
        <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($publications as $p)
                <div class="group rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200 transition
                            hover:-translate-y-1 hover:shadow-lg hover:ring-yellow-400">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="font-bold text-slate-900">{{ $p->title }}</h3>
                            @if($p->published_at)
                                <div class="mt-1 text-xs text-slate-500">{{ $p->published_at->format('Y-m-d') }}</div>
                            @endif
                        </div>

                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-slate-50">
                            <i class="fa-regular fa-file-pdf text-slate-700"></i>
                        </span>
                    </div>

                    <div class="mt-4 flex items-center justify-end gap-3">
                        {{-- فتح --}}
                        <a href="{{ Storage::url($p->file_path) }}"
                           target="_blank" rel="noopener noreferrer"
                           class="rounded-xl bg-yellow-400 px-4 py-2 text-sm font-semibold text-slate-900">
                            فتح
                        </a>

                        {{-- تحميل --}}
                        <a href="{{ Storage::url($p->file_path) }}"
                           download
                           class="rounded-xl bg-[var(--primary)] px-4 py-2 text-sm font-semibold text-white">
                            تحميل
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-2xl bg-white p-6 text-center text-slate-600 ring-1 ring-slate-200">
                    لا توجد ملفات منشورة حالياً.
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $publications->links() }}
        </div>
    </div>
</section>
@endsection
