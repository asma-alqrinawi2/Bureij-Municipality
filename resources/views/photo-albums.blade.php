@extends('layouts.app')

@section('title', 'مكتبة الصور')

@section('content')
<section class="bg-white">
  <div class="container-page py-6">
    <div class="flex items-center gap-2 text-sm text-slate-500">
      <a href="{{ url('/') }}" class="hover:underline">الرئيسية</a>
      <span>/</span>
      <span class="text-slate-700">مكتبة الصور</span>
    </div>

    <h1 class="mt-3 text-2xl font-bold text-slate-900">مكتبة الصور</h1>
    <p class="mt-2 text-sm text-slate-600">أحدث الألبومات والصور من أنشطة البلدية.</p>
  </div>
</section>

<section class="bg-slate-50">
  <div class="container-page py-10" dir="rtl">

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
      @forelse($albums as $a)
        @php
          $img = $a->first_image ? Storage::url($a->first_image) : asset('images/hero1.jpg');
        @endphp

        <a href="{{ route('photos.show', $a->slug) }}"
           class="group relative overflow-hidden rounded-2xl bg-slate-200 shadow-sm ring-1 ring-slate-200 transition hover:-translate-y-1 hover:shadow-lg">

          <img src="{{ $img }}" alt="{{ $a->title }}"
               class="h-56 w-full object-cover transition duration-500 group-hover:scale-[1.03]" />

          {{-- تدرّج سفلي + نص مثل الصورة --}}
          <div class="pointer-events-none absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-black/65 via-black/25 to-transparent"></div>

          <div class="absolute bottom-4 right-4 text-right text-white">
            <div class="text-base font-extrabold drop-shadow">{{ $a->title }}</div>
            <div class="mt-1 text-xs text-white/90">
              {{ $a->album_date ? $a->album_date->format('Y-m-d') : '' }}
            </div>
          </div>
        </a>
      @empty
        <div class="col-span-full rounded-2xl bg-white p-6 text-center text-sm text-slate-600 ring-1 ring-slate-200">
          لا توجد ألبومات بعد.
        </div>
      @endforelse
    </div>

    <div class="mt-8">
      {{ $albums->links() }}
    </div>

  </div>
</section>
@endsection
