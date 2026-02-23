@extends('layouts.app')

@section('title', 'المجلس البلدي')

@section('content')
<section class="bg-white">
    <div class="container-page py-6">
        <div class="flex items-center gap-2 text-sm text-slate-500">
            <a href="{{ url('/') }}" class="hover:underline">الرئيسية</a>
            <span>/</span>
            <span class="text-slate-700">المجلس البلدي</span>
        </div>

        <h1 class="mt-3 text-2xl font-bold text-slate-900">المجلس البلدي</h1>
        <p class="mt-2 text-sm text-slate-600">تعرف على أعضاء المجلس وبياناتهم.</p>
    </div>
</section>

@php

    $president = $members->first(fn ($m) => $m->position && str_contains($m->position, 'رئيس'));
    $others = $president ? $members->reject(fn ($m) => $m->id === $president->id)->values() : $members;
@endphp

<section class="bg-slate-50">
    <div class="container-page py-10" dir="rtl">

        {{-- ======  بطاقة الرئيس ====== --}}
        @if($president)
            <div class="council-hero mb-10">
                <button type="button"
                        class="council-hero__card"
                        data-id="{{ $president->id }}"
                        onclick="openCouncilMember(this)">

                    <div class="council-hero__glow" aria-hidden="true"></div>

                    <div class="council-hero__content">
                        <div class="council-hero__badge">رئيس البلدية</div>

                        <h2 class="council-hero__name">{{ $president->name }}</h2>
                        <p class="council-hero__role">{{ $president->position }}</p>

                        <div class="council-hero__cta">
                            <span>عرض السيرة والبيانات</span>
                            <span aria-hidden="true">←</span>
                        </div>
                    </div>

                    <div class="council-hero__photo">
                        <img
                            src="{{ $president->photo_path ? Storage::url($president->photo_path) : asset('images/avatar.png') }}"
                            alt="{{ $president->name }}"
                        />
                    </div>
                </button>
            </div>
        @endif

        {{-- ======  بطاقات الأعضاء ====== --}}
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($others as $m)
                <button type="button"
                        class="council-card"
                        data-id="{{ $m->id }}"
                        onclick="openCouncilMember(this)">

                    <div class="council-card__shine" aria-hidden="true"></div>

                    <div class="council-card__top">
                        <div class="council-card__avatar">
                            <img
                                src="{{ $m->photo_path ? Storage::url($m->photo_path) : asset('images/avatar.png') }}"
                                alt="{{ $m->name }}"
                            />
                        </div>

                        <div class="council-card__meta">
                            <div class="council-card__name">{{ $m->name }}</div>
                            <div class="council-card__role">{{ $m->position }}</div>
                        </div>
                    </div>

                    <div class="council-card__footer">
                        <span class="council-card__hint">عرض التفاصيل</span>
                        <span class="council-card__arrow" aria-hidden="true">↗</span>
                    </div>
                </button>
            @endforeach
        </div>

    </div>
</section>

<style>
/* ====== Council New Design ====== */
.council-hero{ position: relative; }
.council-hero__card{
    position: relative;
    width: 100%;
    border-radius: 28px;
    padding: 26px;
    background: radial-gradient(1200px 400px at 20% 10%, rgba(59,130,246,.18), transparent 55%),
                radial-gradient(900px 360px at 90% 70%, rgba(234,179,8,.18), transparent 55%),
                linear-gradient(180deg, #ffffff, #f8fafc);
    border: 1px solid rgba(148,163,184,.35);
    box-shadow: 0 18px 50px rgba(15,23,42,.10);
    overflow: hidden;
    display: grid;
    grid-template-columns: 1.2fr .8fr;
    gap: 18px;
    text-align: right;
    transition: transform .25s ease, box-shadow .25s ease;
}
.council-hero__card:hover{
    transform: translateY(-4px);
    box-shadow: 0 26px 70px rgba(15,23,42,.16);
}
.council-hero__glow{
    position:absolute;
    inset:-2px;
    border-radius: 30px;
    pointer-events:none;
    opacity: 0;
    transition: opacity .25s ease;
    background: radial-gradient(600px 200px at 40% 0%, rgba(59,130,246,.35), transparent 60%);
}
.council-hero__card:hover .council-hero__glow{ opacity: 1; }

.council-hero__card::before{
    content:"";
    position:absolute;
    top:-35%;
    left:-70%;
    width: 45%;
    height: 180%;
    transform: skewX(-18deg);
    background: rgba(255,255,255,.22);
    transition: left .5s ease;
    pointer-events:none;
}
.council-hero__card:hover::before{ left: 135%; }

.council-hero__content{ align-self: center; }
.council-hero__badge{
    display:inline-flex;
    align-items:center;
    gap:8px;
    font-size: 12px;
    font-weight: 800;
    padding: 8px 12px;
    border-radius: 9999px;
    background: rgba(234,179,8,.20);
    color: #854d0e;
    border: 1px solid rgba(234,179,8,.35);
}
.council-hero__name{
    margin-top: 14px;
    font-size: 26px;
    font-weight: 900;
    color: #0f172a;
    letter-spacing: .2px;
}
.council-hero__role{
    margin-top: 6px;
    font-size: 14px;
    color: #475569;
    line-height: 1.8;
}
.council-hero__cta{
    margin-top: 18px;
    display:inline-flex;
    align-items:center;
    gap:10px;
    font-size: 13px;
    font-weight: 800;
    color: #1d4ed8;
    padding: 10px 14px;
    border-radius: 9999px;
    background: rgba(59,130,246,.10);
    border: 1px solid rgba(59,130,246,.22);
}

.council-hero__photo{
    display:flex;
    align-items:center;
    justify-content:center;
}
.council-hero__photo img{
    width: 160px;
    height: 160px;
    object-fit: cover;
    border-radius: 28px;
    border: 1px solid rgba(148,163,184,.35);
    box-shadow: 0 14px 40px rgba(15,23,42,.14);
}

/* Responsive */
@media (max-width: 900px){
    .council-hero__card{ grid-template-columns: 1fr; }
    .council-hero__photo{ justify-content:flex-start; }
    .council-hero__photo img{ width: 140px; height: 140px; }
}

/* Cards */
.council-card{
    position: relative;
    width: 100%;
    border-radius: 22px;
    padding: 18px;
    text-align: right;
    background: rgba(255,255,255,.78);
    border: 1px solid rgba(148,163,184,.35);
    box-shadow: 0 12px 35px rgba(15,23,42,.08);
    backdrop-filter: blur(10px);
    overflow: hidden;
    transition: transform .22s ease, box-shadow .22s ease;
}
.council-card:hover{
    transform: translateY(-3px);
    box-shadow: 0 18px 45px rgba(15,23,42,.12);
}

/* Shine effect */
.council-card__shine{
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
.council-card:hover .council-card__shine{ left: 135%; }

/* glow ring */
.council-card::after{
    content:"";
    position:absolute;
    inset:0;
    border-radius: 22px;
    pointer-events:none;
    box-shadow: 0 0 0 0 rgba(59,130,246,0);
    transition: box-shadow .22s ease;
}
.council-card:hover::after{
    box-shadow: 0 0 0 4px rgba(59,130,246,.15);
}

.council-card__top{
    display:flex;
    align-items:center;
    gap: 12px;
}
.council-card__avatar{
    width: 56px;
    height: 56px;
    border-radius: 18px;
    overflow:hidden;
    background:#f1f5f9;
    border: 1px solid rgba(148,163,184,.35);
    box-shadow: 0 10px 24px rgba(15,23,42,.10);
    flex-shrink:0;
}
.council-card__avatar img{
    width:100%;
    height:100%;
    object-fit:cover;
}
.council-card__meta{ min-width:0; }
.council-card__name{
    font-weight: 900;
    color:#0f172a;
    font-size: 16px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.council-card__role{
    margin-top: 4px;
    font-size: 13px;
    color:#475569;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.council-card__footer{
    margin-top: 14px;
    display:flex;
    align-items:center;
    justify-content: space-between;
    color:#334155;
    font-size: 13px;
}
.council-card__hint{ font-weight: 800; color:#1d4ed8; }
.council-card__arrow{
    width: 34px;
    height: 34px;
    border-radius: 12px;
    display:flex;
    align-items:center;
    justify-content:center;
    background: rgba(234,179,8,.18);
    border: 1px solid rgba(234,179,8,.28);
    color:#854d0e;
}
</style>

{{-- Modal واحد لكل الأعضاء --}}
<div id="councilModal" class="fixed inset-0 z-[80] hidden" aria-hidden="true">
    <div class="absolute inset-0 bg-black/50" onclick="closeCouncilModal()"></div>

    <div class="relative mx-auto mt-10 w-[95%] max-w-5xl">
        <div class="rounded-2xl bg-white shadow-xl ring-1 ring-slate-200 overflow-hidden" dir="rtl">
            <div class="flex items-center justify-between gap-3 border-b border-slate-200 p-4">
                <div class="flex items-center gap-3">
                    <div class="h-14 w-14 overflow-hidden rounded-2xl bg-slate-100 ring-1 ring-slate-200">
                        <img id="cmPhoto" src="" alt="" class="h-full w-full object-cover">
                    </div>
                    <div>
                        <div id="cmName" class="text-lg font-extrabold text-slate-900"></div>
                        <div id="cmPosition" class="text-sm text-slate-600"></div>
                    </div>
                </div>

                <button type="button" class="rounded-xl bg-slate-100 px-3 py-2 text-slate-700 hover:bg-slate-200"
                        onclick="closeCouncilModal()">
                    إغلاق ✕
                </button>
            </div>

            <div class="max-h-[75vh] overflow-y-auto p-6">
                {{-- تواصل --}}
                <div class="mb-6 flex flex-wrap items-center gap-3 text-sm">
                    <span id="cmPhoneWrap" class="hidden rounded-xl bg-slate-50 px-3 py-2 ring-1 ring-slate-200">
                        <span class="font-semibold">جوال:</span>
                        <span id="cmPhone" dir="ltr"></span>
                    </span>

                    <span id="cmEmailWrap" class="hidden rounded-xl bg-slate-50 px-3 py-2 ring-1 ring-slate-200">
                        <span class="font-semibold">إيميل:</span>
                        <span id="cmEmail" dir="ltr"></span>
                    </span>
                </div>

                <div class="grid gap-6 md:grid-cols-2">
                    {{-- المعلومات الأساسية --}}
                    <div class="rounded-2xl bg-slate-50 p-5 ring-1 ring-slate-200">
                        <h3 class="font-bold text-slate-900 mb-3">المعلومات الأساسية</h3>
                        <div class="space-y-2 text-sm text-slate-700">
                            <div id="cmNationalIdRow" class="hidden"><span class="font-semibold">رقم الهوية:</span> <span id="cmNationalId"></span></div>
                            <div id="cmAddressRow" class="hidden"><span class="font-semibold">عنوان الإقامة:</span> <span id="cmAddress"></span></div>
                            <div id="cmBirthRow" class="hidden"><span class="font-semibold">تاريخ الميلاد:</span> <span id="cmBirth"></span></div>
                        </div>
                    </div>

                    {{-- المؤهلات --}}
                    <div class="rounded-2xl bg-slate-50 p-5 ring-1 ring-slate-200">
                        <h3 class="font-bold text-slate-900 mb-3">المؤهلات العلمية</h3>
                        <ul id="cmEducation" class="list-disc pr-5 space-y-2 text-sm text-slate-700"></ul>
                    </div>

                    {{-- الخبرات --}}
                    <div class="rounded-2xl bg-slate-50 p-5 ring-1 ring-slate-200">
                        <h3 class="font-bold text-slate-900 mb-3">الخبرات العملية</h3>
                        <ul id="cmExperience" class="list-disc pr-5 space-y-2 text-sm text-slate-700"></ul>
                    </div>

                    {{-- العضويات --}}
                    <div class="rounded-2xl bg-slate-50 p-5 ring-1 ring-slate-200">
                        <h3 class="font-bold text-slate-900 mb-3">العضوية في جمعيات ونقابات</h3>
                        <ul id="cmMemberships" class="list-disc pr-5 space-y-2 text-sm text-slate-700"></ul>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    const councilMembers = @json($members->keyBy('id'));

    function setList(targetId, text) {
        const el = document.getElementById(targetId);
        el.innerHTML = '';
        const lines = (text || '').split(/\r?\n/).map(s => s.trim()).filter(Boolean);
        if (!lines.length) {
            const li = document.createElement('li');
            li.textContent = '—';
            el.appendChild(li);
            return;
        }
        lines.forEach(line => {
            const li = document.createElement('li');
            li.textContent = line;
            el.appendChild(li);
        });
    }

    function openCouncilMember(btn) {
        const id = btn.getAttribute('data-id');
        const m = councilMembers[id];
        if (!m) return;

        document.getElementById('cmName').textContent = m.name ?? '';
        document.getElementById('cmPosition').textContent = m.position ?? '';

        document.getElementById('cmPhoto').src = m.photo_path
            ? "{{ url('/storage') }}/" + m.photo_path
            : "{{ asset('images/avatar.png') }}";

        const phoneWrap = document.getElementById('cmPhoneWrap');
        const emailWrap = document.getElementById('cmEmailWrap');

        if (m.phone) {
            phoneWrap.classList.remove('hidden');
            document.getElementById('cmPhone').textContent = m.phone;
        } else phoneWrap.classList.add('hidden');

        if (m.email) {
            emailWrap.classList.remove('hidden');
            document.getElementById('cmEmail').textContent = m.email;
        } else emailWrap.classList.add('hidden');

        const nidRow = document.getElementById('cmNationalIdRow');
        const adrRow = document.getElementById('cmAddressRow');
        const birRow = document.getElementById('cmBirthRow');

        if (m.national_id) { nidRow.classList.remove('hidden'); document.getElementById('cmNationalId').textContent = m.national_id; }
        else nidRow.classList.add('hidden');

        if (m.address) { adrRow.classList.remove('hidden'); document.getElementById('cmAddress').textContent = m.address; }
        else adrRow.classList.add('hidden');

        if (m.birth_date) { birRow.classList.remove('hidden'); document.getElementById('cmBirth').textContent = m.birth_date; }
        else birRow.classList.add('hidden');

        setList('cmEducation', m.education);
        setList('cmExperience', m.experience);
        setList('cmMemberships', m.memberships);

        const modal = document.getElementById('councilModal');
        modal.classList.remove('hidden');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closeCouncilModal() {
        const modal = document.getElementById('councilModal');
        modal.classList.add('hidden');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeCouncilModal();
    });
</script>
@endsection
