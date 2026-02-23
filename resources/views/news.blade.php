@extends('layouts.app')

@section('title', 'الأخبار')

@section('content')
<section class="bg-white">
    <div class="container-page py-6">
        <div class="flex items-center gap-2 text-sm text-slate-500">
            <a href="{{ url('/') }}" class="hover:underline">الرئيسية</a>
            <span>/</span>
            <span class="text-slate-700">الأخبار</span>
        </div>

        <h1 class="mt-3 text-2xl font-bold text-slate-900">الأخبار</h1>
        <p class="mt-2 text-sm text-slate-600">آخر أخبار البلدية وتحديثاتها.</p>
    </div>
</section>

<section class="bg-slate-50">
    <div class="container-page py-10" dir="rtl">

        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($items as $n)
                <div class="rounded-2xl bg-white shadow-sm ring-1 ring-slate-200 overflow-hidden transition hover:-translate-y-1 hover:shadow-lg hover:ring-blue-300 text-right">
                    <div class="flex h-full flex-col">

                        {{-- صورة الخبر --}}
                        <div class="overflow-hidden bg-slate-100 ring-1 ring-slate-200">
                            <img
                                src="{{ $n->cover_image ? Storage::url($n->cover_image) : asset('images/hero1.jpg') }}"
                                alt="{{ $n->title }}"
                                class="h-44 w-full object-cover"
                            />
                        </div>

                        {{-- محتوى الخبر --}}
                        <div class="flex-1 p-5">
                            <h3 class="text-base font-extrabold text-slate-900">
                                {{ $n->title }}
                            </h3>

                            {{-- ميتا: مدة القراءة + التاريخ --}}
                            <div class="mt-2 w-full text-right text-xs text-slate-500">
    <div class="inline-flex flex-wrap items-center justify-end gap-3">
        <span class="inline-flex items-center gap-2">
            <i class="fa-regular fa-clock"></i>
            مدة القراءة: {{ $n->reading_time ?? 1 }} دقيقة
        </span>

        @if($n->published_at)
            <span class="inline-flex items-center gap-2" dir="ltr">
                <i class="fa-regular fa-calendar"></i>
                {{ $n->published_at->format('Y-m-d') }}
            </span>
        @endif
    </div>
</div>


                            <p class="mt-3 text-sm leading-7 text-slate-600">
                                {{ $n->excerpt
                                    ? \Illuminate\Support\Str::limit($n->excerpt, 110)
                                    : \Illuminate\Support\Str::limit(strip_tags($n->content ?? ''), 110)
                                }}
                            </p>
                        </div>

                        {{-- زر تفاصيل الخبر بعرض كامل --}}
                        <a href="{{ route('news.show', $n->slug) }}"
   class="group relative inline-flex w-full items-center justify-center overflow-hidden rounded-xl
          bg-[var(--primary)] px-4 py-3 text-sm font-extrabold text-white
          shadow-sm ring-1 ring-black/5 transition
          hover:-translate-y-0.5 hover:shadow-lg hover:ring-2 hover:ring-blue-400
          focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500">


    <span class="pointer-events-none absolute -left-1/2 top-0 h-full w-1/2
                 -skew-x-12 bg-white/25 opacity-0 transition
                 group-hover:left-[120%] group-hover:opacity-100"></span>

    <span class="relative inline-flex items-center gap-2">
        تفاصيل الخبر
        <span class="transition group-hover:translate-x-0.5" aria-hidden="true">↗</span>
    </span>
</a>


                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-2xl bg-white p-6 text-center text-sm text-slate-600 ring-1 ring-slate-200">
                    لا توجد أخبار بعد.
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $items->links() }}
        </div>

    </div>
</section>
@endsection
