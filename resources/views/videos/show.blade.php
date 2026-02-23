@extends('layouts.app')

@section('title', $video->title)

@section('content')
<section class="bg-white">
  <div class="container-page py-6" dir="rtl">
    <div class="flex items-center gap-2 text-sm text-slate-500">
      <a href="{{ url('/') }}" class="hover:underline">الرئيسية</a>
      <span>/</span>
      <a href="{{ route('videos.index') }}" class="hover:underline">مكتبة الفيديو</a>
      <span>/</span>
      <span class="text-slate-700">{{ $video->title }}</span>
    </div>

    <div class="mt-4 flex items-start justify-between gap-3">
      <div>
        <h1 class="text-2xl font-bold text-slate-900">{{ $video->title }}</h1>
        @if($video->published_at)
          <div class="mt-1 text-xs text-slate-500" dir="ltr">{{ $video->published_at->format('Y-m-d') }}</div>
        @endif
      </div>

      <a href="{{ route('videos.index') }}"
         class="rounded-xl bg-slate-100 px-3 py-2 text-slate-700 hover:bg-slate-200">
        رجوع
      </a>
    </div>
  </div>
</section>

<section class="bg-slate-50">
  <div class="container-page py-10" dir="rtl">
    <div class="overflow-hidden rounded-2xl bg-white shadow-xl ring-1 ring-slate-200">
      <div class="aspect-video w-full">
        <iframe class="h-full w-full"
                src="https://www.youtube.com/embed/{{ $video->youtube_id }}?rel=0"
                title="{{ $video->title }}"
                frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                allowfullscreen></iframe>
      </div>
    </div>
  </div>
</section>
@endsection
