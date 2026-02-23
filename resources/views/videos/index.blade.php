@extends('layouts.app')

@section('title', 'مكتبة الفيديو')

@section('content')
<section class="bg-white">
  <div class="container-page py-6">
    <div class="flex items-center gap-2 text-sm text-slate-500">
      <a href="{{ url('/') }}" class="hover:underline">الرئيسية</a>
      <span>/</span>
      <span class="text-slate-700">مكتبة الفيديو</span>
    </div>

    <h1 class="mt-3 text-2xl font-bold text-slate-900">مكتبة الفيديو</h1>
    <p class="mt-2 text-sm text-slate-600">فيديوهات بلدية البريج من اليوتيوب.</p>
  </div>
</section>

<section class="bg-slate-50">
  <div class="container-page py-10" dir="rtl">

    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
      @forelse($items as $v)
        @php
          $thumb = $v->thumbnail ?? asset('images/hero1.jpg');
          $date = $v->published_at ? $v->published_at->format('Y-m-d') : '';
        @endphp

        <button type="button"
                class="video-card"
                data-id="{{ $v->id }}"
                onclick="openVideo(this)">
          <div class="video-card__img">
            <img src="{{ $thumb }}" alt="{{ $v->title }}" class="h-56 w-full object-cover" />
            <div class="video-card__overlay"></div>

            <div class="video-card__play" aria-hidden="true">▶</div>

            <div class="video-card__meta">
              <div class="text-sm font-extrabold text-white line-clamp-1">{{ $v->title }}</div>
              @if($date)
                <div class="mt-1 text-xs text-white/80" dir="ltr">{{ $date }}</div>
              @endif
            </div>
          </div>
        </button>
      @empty
        <div class="col-span-full rounded-2xl bg-white p-6 text-center text-sm text-slate-600 ring-1 ring-slate-200">
          لا توجد فيديوهات بعد.
        </div>
      @endforelse
    </div>

    <div class="mt-8">
      {{ $items->links() }}
    </div>

  </div>
</section>

<style>
.video-card{
  width:100%;
  text-align:right;
  border-radius:22px;
  overflow:hidden;
  background:#fff;
  border:1px solid rgba(148,163,184,.35);
  box-shadow:0 12px 35px rgba(15,23,42,.08);
  transition:transform .22s ease, box-shadow .22s ease;
  position:relative;
}
.video-card:hover{
  transform:translateY(-3px);
  box-shadow:0 18px 45px rgba(15,23,42,.12);
}
.video-card::before{
  content:"";
  position:absolute;
  top:-40%;
  left:-70%;
  width:55%;
  height:180%;
  transform:skewX(-18deg);
  background:rgba(59,130,246,.18);
  transition:left .45s ease;
  pointer-events:none;
  z-index:2;
}
.video-card:hover::before{ left:135%; }

.video-card__img{ position:relative; }
.video-card__overlay{
  position:absolute; inset:0;
  background:linear-gradient(to top, rgba(15,23,42,.70), rgba(15,23,42,.0) 60%);
}
.video-card__meta{
  position:absolute; right:16px; bottom:14px;
  text-align:right;
  z-index:3;
}
.video-card__play{
  position:absolute;
  left:16px;
  bottom:16px;
  width:44px; height:44px;
  border-radius:16px;
  display:flex; align-items:center; justify-content:center;
  background:rgba(234,179,8,.92);
  color:#0f172a;
  font-weight:900;
  z-index:3;
  box-shadow:0 12px 25px rgba(15,23,42,.18);
  transition:transform .22s ease;
}
.video-card:hover .video-card__play{ transform:scale(1.06); }
</style>

@php
  $videosForJs = $items->getCollection()
    ->map(function ($v) {
      return [
        'id' => $v->id,
        'title' => $v->title,
        'youtube_id' => $v->youtube_id,
        'date' => $v->published_at ? $v->published_at->format('Y-m-d') : '',
      ];
    })
    ->keyBy('id');
@endphp

{{-- Video Modal --}}
<div id="videoModal" class="fixed inset-0 z-[90] hidden" aria-hidden="true">
  <div class="absolute inset-0 bg-black/60" onclick="closeVideoModal()"></div>

  <div class="relative mx-auto mt-10 w-[95%] max-w-4xl" dir="rtl">
    <div class="rounded-2xl bg-white shadow-xl ring-1 ring-slate-200 overflow-hidden">
      <div class="flex items-center justify-between gap-3 border-b border-slate-200 p-4">
        <div>
          <div id="vmTitle" class="text-lg font-extrabold text-slate-900"></div>
          <div id="vmDate" class="mt-1 text-xs text-slate-500" dir="ltr"></div>
        </div>

        <button type="button"
                class="rounded-xl bg-slate-100 px-3 py-2 text-slate-700 hover:bg-slate-200"
                onclick="closeVideoModal()">إغلاق ✕</button>
      </div>

      <div class="p-4">
        <div class="overflow-hidden rounded-2xl bg-slate-100 ring-1 ring-slate-200">
          <div class="aspect-video w-full">
            <iframe id="vmFrame"
                    class="h-full w-full"
                    src=""
                    title="YouTube video player"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    allowfullscreen></iframe>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<script>
  const videos = @json($videosForJs);

  function openVideo(btn){
    const id = btn.getAttribute('data-id');
    const v = videos[id];
    if(!v || !v.youtube_id) return;

    document.getElementById('vmTitle').textContent = v.title ?? '';
    document.getElementById('vmDate').textContent = v.date ?? '';

    document.getElementById('vmFrame').src =
      `https://www.youtube.com/embed/${v.youtube_id}?autoplay=1&rel=0`;

    document.getElementById('videoModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
  }

  function closeVideoModal(){
    document.getElementById('videoModal').classList.add('hidden');
    document.getElementById('vmFrame').src = '';
    document.body.style.overflow = '';
  }

  document.addEventListener('keydown', (e)=>{
    if(e.key === 'Escape') closeVideoModal();
  });
</script>
@endsection
