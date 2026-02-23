@extends('layouts.app')

@section('title', $category->name . ' - خدمات البلدية')

@section('content')
<section class="bg-white" dir="rtl">
  <div class="container-page py-8">
    <div class="flex items-center gap-2 text-sm text-slate-500">
      <a href="{{ url('/') }}" class="hover:underline">الرئيسية</a>
      <span>/</span>
      <a href="{{ route('services.index') }}" class="hover:underline">خدمات البلدية</a>
      <span>/</span>
      <span class="text-slate-700">{{ $category->name }}</span>
    </div>

    <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
      <h1 class="text-2xl font-extrabold text-slate-900">{{ $category->name }}</h1>

      <a href="{{ route('services.index') }}" class="btn-accent">
        رجوع للتصنيفات
      </a>
    </div>

    <form method="GET" action="{{ route('services.category', $category->slug) }}" class="mt-5">
      <div class="flex items-center gap-2">
        <input name="q" value="{{ request('q') }}"
               class="w-full rounded-2xl bg-slate-100 px-4 py-3 text-sm outline-none ring-1 ring-slate-200 focus:ring-2 focus:ring-slate-300"
               placeholder="ابحث داخل خدمات هذا التصنيف..." />
        <button class="btn-accent btn-accent--yellow shrink-0" type="submit">بحث</button>
      </div>
    </form>
  </div>
</section>

<section class="bg-slate-50" dir="rtl">
  <div class="container-page py-10">

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
      @forelse($services as $service)
        @php
          $serviceSlug = (string) ($service->slug ?? '');
          $hasSlug = trim($serviceSlug) !== '';
        @endphp

        <article class="rounded-2xl bg-white p-5 ring-1 ring-slate-200 shadow-soft">
          <h3 class="text-base font-extrabold text-slate-900 line-clamp-2">
            {{ $service->name }}
          </h3>

          @if(!empty($service->description))
            <p class="mt-2 text-sm text-slate-600 line-clamp-3">
              {{ \Illuminate\Support\Str::limit(strip_tags((string)$service->description), 150) }}
            </p>
          @endif

          <div class="mt-4 flex items-center justify-between text-xs text-slate-500">
            <span>مدة التنفيذ: {{ (int)($service->work_days ?? 0) }} يوم</span>
            <span>الرسوم: {{ $service->service_fees ?? 0 }}</span>
          </div>

          @if($hasSlug)
            <a href="{{ route('services.show', ['category' => $category->slug, 'serviceSlug' => $serviceSlug]) }}"
               class="btn-accent mt-4 inline-flex w-full justify-center">
              تفاصيل الخدمة
            </a>
          @else
            <button type="button"
                    class="mt-4 inline-flex w-full justify-center rounded-xl bg-slate-200 px-4 py-2 text-sm font-semibold text-slate-500 cursor-not-allowed">
              تفاصيل الخدمة غير متاحة
            </button>
          @endif
        </article>
      @empty
        <div class="rounded-2xl bg-white p-6 text-center text-sm text-slate-600 ring-1 ring-slate-200 sm:col-span-2 lg:col-span-3">
          لا توجد خدمات داخل هذا التصنيف حالياً.
        </div>
      @endforelse
    </div>

    @if($services instanceof \Illuminate\Contracts\Pagination\Paginator || $services instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator)
      <div class="mt-8">
        {{ $services->links() }}
      </div>
    @endif

  </div>
</section>
@endsection
