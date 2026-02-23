@extends('layouts.app')

@section('title', 'الأنشطة والفعاليات')

@section('content')
<section class="bg-white">
    <div class="container-page py-6">
        <div class="flex items-center gap-2 text-sm text-slate-500">
            <a href="{{ url('/') }}" class="hover:underline">الرئيسية</a>
            <span>/</span>
            <span class="text-slate-700">الأنشطة والفعاليات</span>
        </div>

        <h1 class="mt-3 text-2xl font-bold text-slate-900">الأنشطة والفعاليات</h1>
        <p class="mt-2 text-sm text-slate-600">تابع آخر الأنشطة والفعاليات المضافة من لوحة التحكم.</p>
    </div>
</section>

<section class="bg-slate-50">
    <div class="container-page py-8" dir="rtl">

        {{-- Filters --}}
        <div class="activity-filters rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-200">
            <form method="GET" class="grid gap-3 lg:grid-cols-12 lg:items-center">

                <div class="lg:col-span-6">
                    <label class="sr-only" for="search">بحث</label>
                    <input id="search" name="search" value="{{ request('search') }}"
                           placeholder="ابحث بالعنوان أو الوصف أو المكان..."
                           class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm
                                  outline-none focus:border-yellow-400 focus:ring-2 focus:ring-yellow-400/30" />
                </div>

                <div class="lg:col-span-3">
                    <label class="sr-only" for="council_type">المجلس</label>
                    <select id="council_type" name="council_type"
                            class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm
                                   outline-none focus:border-yellow-400 focus:ring-2 focus:ring-yellow-400/30">
                        <option value="">كل المجالس</option>
                        <option value="municipal" @selected(request('council_type')==='municipal')>المجلس البلدي</option>
                        <option value="youth" @selected(request('council_type')==='youth')>المجلس الشبابي</option>
                        <option value="neighborhoods" @selected(request('council_type')==='neighborhoods')>مجلس الأحياء</option>
                    </select>
                </div>

                <div class="lg:col-span-3">
                    <label class="sr-only" for="sort">الترتيب</label>
                    <select id="sort" name="sort"
                            class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm
                                   outline-none focus:border-yellow-400 focus:ring-2 focus:ring-yellow-400/30">
                        <option value="latest" @selected(request('sort','latest')==='latest')>الأحدث</option>
                        <option value="oldest" @selected(request('sort')==='oldest')>الأقدم</option>
                        <option value="order"  @selected(request('sort')==='order')>حسب الترتيب</option>
                    </select>
                </div>

                <div class="lg:col-span-12 flex items-center justify-end gap-2 pt-1">
                    <button type="submit"
                            class="rounded-xl bg-[var(--primary)] px-5 py-2.5 text-sm font-bold text-white hover:opacity-90">
                        تطبيق
                    </button>

                    <a href="{{ route('activities') }}"
                       class="rounded-xl bg-slate-100 px-5 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-200">
                        إعادة ضبط
                    </a>
                </div>
            </form>
        </div>

        {{-- Grid --}}
        <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($activities as $a)
                @php
                    $dateText = $a->starts_at ? $a->starts_at->format('Y-m-d') : null;
                    $councilLabel = match($a->council_type) {
                        'municipal' => 'بلدي',
                        'youth' => 'شبابي',
                        'neighborhoods' => 'أحياء',
                        default => null
                    };
                @endphp

                <button type="button"
                        class="activity-card text-right"
                        data-id="{{ $a->id }}"
                        onclick="openActivity(this)">
                    <div class="activity-card__shine" aria-hidden="true"></div>

                    <div class="relative overflow-hidden rounded-2xl bg-slate-100 ring-1 ring-slate-200">
                        <img
                            src="{{ $a->image_path ? Storage::url($a->image_path) : asset('images/hero1.jpg') }}"
                            alt="{{ $a->title }}"
                            class="h-44 w-full object-cover"
                        />

                        <div class="absolute inset-0 pointer-events-none opacity-70"
                             style="background: linear-gradient(180deg, transparent 40%, rgba(2,6,23,.55));"></div>

                        <div class="absolute bottom-3 right-3 left-3 flex items-center justify-between gap-2">
                            <div class="inline-flex items-center gap-2 rounded-xl bg-white/15 px-3 py-1.5 text-xs font-bold text-white ring-1 ring-white/20">
                                <span>📅</span>
                                <span>{{ $dateText ?? '—' }}</span>
                            </div>

                            @if($councilLabel)
                                <div class="inline-flex items-center rounded-xl bg-yellow-400/25 px-3 py-1.5 text-xs font-extrabold text-yellow-100 ring-1 ring-yellow-300/20">
                                    {{ $councilLabel }}
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="mt-4">
                        <h3 class="text-base font-extrabold text-slate-900 activity-clamp-2">{{ $a->title }}</h3>

                        <div class="mt-2 flex flex-wrap items-center gap-2 text-xs text-slate-500">
                            @if($a->location)
                                <span class="inline-flex items-center gap-2 rounded-xl bg-slate-50 px-3 py-1.5 ring-1 ring-slate-200">
                                    <span>📍</span>
                                    <span class="activity-clamp-1">{{ $a->location }}</span>
                                </span>
                            @endif
                        </div>

                        <p class="mt-3 text-sm leading-7 text-slate-600 activity-clamp-3">
                            {{ $a->description ?: 'لا يوجد وصف.' }}
                        </p>
                    </div>

                    <div class="mt-4 flex items-center justify-between">
                        <span class="text-sm font-extrabold text-blue-700">عرض التفاصيل</span>
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-yellow-400/25 ring-1 ring-yellow-400/30 text-yellow-900">
                            ↗
                        </span>
                    </div>
                </button>

            @empty
                <div class="col-span-full rounded-2xl bg-white p-6 text-center text-sm text-slate-600 ring-1 ring-slate-200">
                    لا توجد أنشطة أو فعاليات حالياً.
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="mt-8">
            {{ $activities->links() }}
        </div>
    </div>
</section>

{{-- Modal تفاصيل النشاط --}}
<div id="activityModal" class="fixed inset-0 z-[80] hidden" aria-hidden="true">
    <div class="absolute inset-0 bg-black/50" onclick="closeActivityModal()"></div>

    <div class="relative mx-auto mt-10 w-[95%] max-w-5xl">
        <div class="overflow-hidden rounded-2xl bg-white shadow-xl ring-1 ring-slate-200" dir="rtl">

            <div class="flex items-center justify-between gap-3 border-b border-slate-200 p-4">
                <div>
                    <div id="amTitle" class="text-lg font-extrabold text-slate-900"></div>
                    <div class="mt-1 flex flex-wrap items-center gap-2 text-xs text-slate-500">
                        <span id="amDateWrap" class="hidden rounded-xl bg-slate-50 px-3 py-1.5 ring-1 ring-slate-200">
                            <span class="font-bold">📅</span> <span id="amDate" dir="ltr"></span>
                        </span>
                        <span id="amLocWrap" class="hidden rounded-xl bg-slate-50 px-3 py-1.5 ring-1 ring-slate-200">
                            <span class="font-bold">📍</span> <span id="amLoc"></span>
                        </span>
                        <span id="amCouncilWrap" class="hidden rounded-xl bg-yellow-400/20 px-3 py-1.5 ring-1 ring-yellow-400/30 text-yellow-900 font-extrabold">
                            <span id="amCouncil"></span>
                        </span>
                    </div>
                </div>

                <button type="button"
                        class="rounded-xl bg-slate-100 px-3 py-2 text-slate-700 hover:bg-slate-200"
                        onclick="closeActivityModal()">
                    إغلاق ✕
                </button>
            </div>

            <div class="max-h-[75vh] overflow-y-auto p-6">
                <div class="grid gap-6 lg:grid-cols-12">
                    <div class="lg:col-span-5">
                        <div class="overflow-hidden rounded-2xl bg-slate-100 ring-1 ring-slate-200">
                            <img id="amImage" src="" alt="" class="h-64 w-full object-cover">
                        </div>
                    </div>

                    <div class="lg:col-span-7">
                        <div class="rounded-2xl bg-slate-50 p-5 ring-1 ring-slate-200">
                            <h3 class="mb-3 font-extrabold text-slate-900">الوصف</h3>
                            <p id="amDesc" class="text-sm leading-7 text-slate-700"></p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<style>

.activity-card{
    position: relative;
    width: 100%;
    border-radius: 22px;
    padding: 18px;
    background: rgba(255,255,255,.78);
    border: 1px solid rgba(148,163,184,.35);
    box-shadow: 0 12px 35px rgba(15,23,42,.08);
    backdrop-filter: blur(10px);
    overflow: hidden;
    transition: transform .22s ease, box-shadow .22s ease;
}
.activity-card:hover{
    transform: translateY(-3px);
    box-shadow: 0 18px 45px rgba(15,23,42,.12);
}
.activity-card__shine{
    position:absolute;
    top:-40%;
    left:-70%;
    width: 55%;
    height: 180%;
    transform: skewX(-18deg);
    background: rgba(59,130,246,.16);
    transition: left .45s ease;
    pointer-events:none;
}
.activity-card:hover .activity-card__shine{ left: 135%; }

.activity-card::after{
    content:"";
    position:absolute;
    inset:0;
    border-radius: 22px;
    pointer-events:none;
    box-shadow: 0 0 0 0 rgba(59,130,246,0);
    transition: box-shadow .22s ease;
}
.activity-card:hover::after{
    box-shadow: 0 0 0 4px rgba(59,130,246,.13);
}

.activity-clamp-1, .activity-clamp-2, .activity-clamp-3{
    display: -webkit-box;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.activity-clamp-1{ -webkit-line-clamp: 1; }
.activity-clamp-2{ -webkit-line-clamp: 2; }
.activity-clamp-3{ -webkit-line-clamp: 3; }
</style>

<script>

    const activities = @json($activities->getCollection()->keyBy('id'));

    function councilLabel(type) {
        switch (type) {
            case 'municipal': return 'بلدي';
            case 'youth': return 'شبابي';
            case 'neighborhoods': return 'أحياء';
            default: return '';
        }
    }

    function openActivity(btn) {
        const id = btn.getAttribute('data-id');
        const a = activities[id];
        if (!a) return;

        document.getElementById('amTitle').textContent = a.title ?? '';

        // Date / Location / Council
        const dateWrap = document.getElementById('amDateWrap');
        const locWrap = document.getElementById('amLocWrap');
        const councilWrap = document.getElementById('amCouncilWrap');

        if (a.starts_at) {
            dateWrap.classList.remove('hidden');
            document.getElementById('amDate').textContent = String(a.starts_at).slice(0, 10);
        } else dateWrap.classList.add('hidden');

        if (a.location) {
            locWrap.classList.remove('hidden');
            document.getElementById('amLoc').textContent = a.location;
        } else locWrap.classList.add('hidden');

        const cLabel = councilLabel(a.council_type);
        if (cLabel) {
            councilWrap.classList.remove('hidden');
            document.getElementById('amCouncil').textContent = cLabel;
        } else councilWrap.classList.add('hidden');

        // Image
        document.getElementById('amImage').src = a.image_path
            ? "{{ url('/storage') }}/" + a.image_path
            : "{{ asset('images/hero1.jpg') }}";

        // Desc
        document.getElementById('amDesc').textContent = a.description || '—';

        const modal = document.getElementById('activityModal');
        modal.classList.remove('hidden');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closeActivityModal() {
        const modal = document.getElementById('activityModal');
        modal.classList.add('hidden');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeActivityModal();
    });
</script>
@endsection
