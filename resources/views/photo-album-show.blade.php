@extends('layouts.app')

@section('title', $album->title)

@section('content')
<section class="bg-white">
  <div class="container-page py-6">
    <div class="flex items-center gap-2 text-sm text-slate-500">
      <a href="{{ url('/') }}" class="hover:underline">الرئيسية</a>
      <span>/</span>
      <a href="{{ route('photos.index') }}" class="hover:underline">مكتبة الصور</a>
      <span>/</span>
      <span class="text-slate-700">{{ $album->title }}</span>
    </div>

    <h1 class="mt-3 text-2xl font-bold text-slate-900">{{ $album->title }}</h1>
    <p class="mt-2 text-sm text-slate-600">
      {{ $album->album_date ? $album->album_date->format('Y-m-d') : '' }}
    </p>
  </div>
</section>

@php
  $paths = $album->image_paths ?? [];
  $urls = array_map(fn($p) => Storage::url($p), $paths);
@endphp

<section class="bg-slate-50">
  <div class="container-page py-10" dir="rtl">

    @if($album->description)
      <div class="mb-6 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200 text-sm leading-7 text-slate-700">
        {{ $album->description }}
      </div>
    @endif

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
      @forelse($urls as $i => $u)
        <button type="button"
                class="group overflow-hidden rounded-2xl bg-slate-200 ring-1 ring-slate-200 shadow-sm"
                onclick="openLightbox({{ $i }})">
          <img src="{{ $u }}" alt=""
               class="h-52 w-full object-cover transition duration-500 group-hover:scale-[1.03]" />
        </button>
      @empty
        <div class="col-span-full rounded-2xl bg-white p-6 text-center text-sm text-slate-600 ring-1 ring-slate-200">
          لا توجد صور داخل هذا الألبوم.
        </div>
      @endforelse
    </div>

  </div>
</section>

{{-- Lightbox --}}
<div id="lightbox" class="fixed inset-0 z-[90] hidden">
  <div class="absolute inset-0 bg-black/70" onclick="closeLightbox()"></div>

  <div class="relative mx-auto mt-10 w-[95%] max-w-5xl">
    <div class="overflow-hidden rounded-2xl bg-white shadow-xl ring-1 ring-slate-200">
      <div class="flex items-center justify-between border-b border-slate-200 p-3">
        <div class="text-sm text-slate-600">عرض الصورة</div>
        <button class="rounded-xl bg-slate-100 px-3 py-2 text-slate-700 hover:bg-slate-200" onclick="closeLightbox()">إغلاق ✕</button>
      </div>

      <div class="relative bg-black">
        <button class="absolute left-3 top-1/2 -translate-y-1/2 rounded-xl bg-white/80 px-3 py-2" onclick="prevImg()">‹</button>
        <button class="absolute right-3 top-1/2 -translate-y-1/2 rounded-xl bg-white/80 px-3 py-2" onclick="nextImg()">›</button>

        <img id="lbImg" src="" class="max-h-[75vh] w-full object-contain" alt="">
      </div>
    </div>
  </div>
</div>

<script>
  const albumImages = @json($urls);
  let lbIndex = 0;

  function openLightbox(i){
    lbIndex = i;
    document.getElementById('lbImg').src = albumImages[lbIndex] || '';
    document.getElementById('lightbox').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
  }
  function closeLightbox(){
    document.getElementById('lightbox').classList.add('hidden');
    document.body.style.overflow = '';
  }
  function prevImg(){
    if(!albumImages.length) return;
    lbIndex = (lbIndex - 1 + albumImages.length) % albumImages.length;
    document.getElementById('lbImg').src = albumImages[lbIndex];
  }
  function nextImg(){
    if(!albumImages.length) return;
    lbIndex = (lbIndex + 1) % albumImages.length;
    document.getElementById('lbImg').src = albumImages[lbIndex];
  }
  document.addEventListener('keydown', (e) => {
    if(e.key === 'Escape') closeLightbox();
    if(e.key === 'ArrowLeft') prevImg();
    if(e.key === 'ArrowRight') nextImg();
  });
</script>
@endsection
