@extends('layouts.app')

@section('title', $item->title)

@section('content')
@php
    $url = url()->current();
    $shareUrl = urlencode($url);
    $shareTitle = urlencode($item->title);

    $gallery = $item->image_paths ?? [];
    if (is_string($gallery)) {
        $gallery = json_decode($gallery, true) ?: [];
    }
@endphp

<section class="bg-white">
    <div class="container-page py-6">
        <div class="flex items-center gap-2 text-sm text-slate-500">
            <a href="{{ url('/') }}" class="hover:underline">الرئيسية</a>
            <span>/</span>
            <a href="{{ route('events.index') }}" class="hover:underline">فعاليات البلدية</a>
            <span>/</span>
            <span class="text-slate-700">تفاصيل الفعالية</span>
        </div>

        <h1 class="mt-3 text-2xl font-extrabold text-slate-900">{{ $item->title }}</h1>

        <div class="mt-2 w-full text-right text-xs text-slate-500" dir="rtl">
            <div class="inline-flex flex-wrap items-center justify-end gap-3">
                @if($item->starts_at)
                    <span class="inline-flex items-center gap-2" dir="ltr">
                        <i class="fa-regular fa-calendar"></i>
                        {{ $item->starts_at->format('Y-m-d') }}
                    </span>
                @endif

                @if($item->location)
                    <span class="inline-flex items-center gap-2">
                        <i class="fa-solid fa-location-dot"></i>
                        {{ $item->location }}
                    </span>
                @endif
            </div>
        </div>
    </div>
</section>

<section class="bg-slate-50">
    <div class="container-page py-8" dir="rtl">

        {{-- غلاف أكبر --}}
        <div class="overflow-hidden rounded-2xl bg-slate-100 ring-1 ring-slate-200 shadow-sm">
            <img
                src="{{ $item->cover_image ? Storage::url($item->cover_image) : asset('images/hero1.jpg') }}"
                alt="{{ $item->title }}"
                class="h-[420px] w-full object-cover sm:h-[520px]"
            />
        </div>

        {{-- وصف/محتوى --}}
        <div class="mt-6 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            @if($item->excerpt)
                <p class="text-sm leading-8 text-slate-700">{{ $item->excerpt }}</p>
            @endif

            <div class="mt-4 prose max-w-none prose-p:leading-8" dir="rtl">
                {!! $item->content !!}
            </div>
        </div>

        {{-- معرض الصور --}}
        @if(is_array($gallery) && count($gallery))
            <div class="mt-8">
                <h2 class="text-lg font-extrabold text-slate-900">صور الفعالية</h2>

                <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($gallery as $i => $img)
                        <button type="button"
                                class="group overflow-hidden rounded-2xl bg-slate-100 ring-1 ring-slate-200 shadow-sm"
                                onclick="openGallery({{ $i }})">
                            <img src="{{ Storage::url($img) }}"
                                 alt="صورة {{ $i + 1 }}"
                                 class="h-52 w-full object-cover transition duration-300 group-hover:scale-[1.03]">
                        </button>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- مشاركة --}}
        <div class="mt-8 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <h2 class="text-lg font-extrabold text-slate-900">مشاركة الفعالية</h2>

            <div class="mt-4 flex flex-wrap items-center justify-end gap-3">
                <a target="_blank" rel="noopener noreferrer"
                   href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}"
                   class="share-btn">
                    <i class="fa-brands fa-facebook-f"></i> فيسبوك
                </a>

                <a target="_blank" rel="noopener noreferrer"
                   href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}"
                   class="share-btn">
                    <i class="fa-brands fa-x-twitter"></i> X
                </a>

                <a target="_blank" rel="noopener noreferrer"
                   href="https://api.whatsapp.com/send?text={{ $shareTitle }}%20{{ $shareUrl }}"
                   class="share-btn">
                    <i class="fa-brands fa-whatsapp"></i> واتساب
                </a>

                <a target="_blank" rel="noopener noreferrer"
                   href="https://t.me/share/url?url={{ $shareUrl }}&text={{ $shareTitle }}"
                   class="share-btn">
                    <i class="fa-brands fa-telegram"></i> تيليجرام
                </a>

                <button type="button" onclick="copyEventLink()" class="share-btn">
                    <i class="fa-regular fa-copy"></i> نسخ الرابط
                </button>
            </div>

            <div id="copyToast" class="mt-3 hidden text-sm font-bold text-green-700">

            </div>
        </div>

{{-- Lightbox --}}
@if(is_array($gallery) && count($gallery))
<div id="galleryModal" class="fixed inset-0 z-[90] hidden">
    <div class="absolute inset-0 bg-black/70" onclick="closeGallery()"></div>

    <div class="relative mx-auto mt-10 w-[95%] max-w-5xl">
        <div class="rounded-2xl bg-white shadow-xl overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-200 p-3" dir="rtl">
                <div class="text-sm font-extrabold text-slate-900">معرض الصور</div>
                <button type="button" class="rounded-xl bg-slate-100 px-3 py-2 text-slate-700 hover:bg-slate-200"
                        onclick="closeGallery()">إغلاق ✕</button>
            </div>

            <div class="p-4">
                <img id="galleryImage" src="" class="w-full max-h-[75vh] object-contain rounded-xl bg-slate-50">
                <div class="mt-4 flex items-center justify-between" dir="rtl">
                    <button type="button" class="rounded-xl bg-slate-100 px-4 py-2 hover:bg-slate-200"
                            onclick="prevGallery()">السابق</button>
                    <button type="button" class="rounded-xl bg-slate-100 px-4 py-2 hover:bg-slate-200"
                            onclick="nextGallery()">التالي</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<style>
.share-btn{
    display:inline-flex;
    align-items:center;
    gap:.55rem;
    padding:.7rem 1rem;
    border-radius: 14px;
    background: rgba(59,130,246,.10);
    border: 1px solid rgba(59,130,246,.22);
    color:#1d4ed8;
    font-weight: 800;
    font-size: .9rem;
    transition: .2s ease;
}
.share-btn:hover{
    transform: translateY(-2px);
    background: rgba(59,130,246,.16);
    box-shadow: 0 10px 24px rgba(15,23,42,.10);
}
</style>

<script>
    function copyEventLink(){
        const text = "{{ $url }}";
        navigator.clipboard.writeText(text).then(() => {
            const toast = document.getElementById('copyToast');
            toast.classList.remove('hidden');
            setTimeout(() => toast.classList.add('hidden'), 1500);
        });
    }

    const gallery = @json($gallery ?? []);
    let galleryIndex = 0;

    function openGallery(i){
        galleryIndex = i;
        const modal = document.getElementById('galleryModal');
        const img = document.getElementById('galleryImage');
        img.src = "{{ url('/storage') }}/" + gallery[galleryIndex];
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
    function closeGallery(){
        const modal = document.getElementById('galleryModal');
        if(modal) modal.classList.add('hidden');
        document.body.style.overflow = '';
    }
    function nextGallery(){
        if(!gallery.length) return;
        galleryIndex = (galleryIndex + 1) % gallery.length;
        document.getElementById('galleryImage').src = "{{ url('/storage') }}/" + gallery[galleryIndex];
    }
    function prevGallery(){
        if(!gallery.length) return;
        galleryIndex = (galleryIndex - 1 + gallery.length) % gallery.length;
        document.getElementById('galleryImage').src = "{{ url('/storage') }}/" + gallery[galleryIndex];
    }
    document.addEventListener('keydown', (e) => {
        if(e.key === 'Escape') closeGallery();
    });
</script>
@endsection
