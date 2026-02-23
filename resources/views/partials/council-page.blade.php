@php
    $president = $members->first(fn ($m) => $m->position && str_contains($m->position, 'رئيس'));
    $others = $president ? $members->reject(fn ($m) => $m->id === $president->id)->values() : $members;
@endphp

{{-- Header --}}
<section class="bg-white">
    <div class="container-page py-6">
        <div class="flex items-center gap-2 text-sm text-slate-500">
            <a href="{{ url('/') }}" class="hover:underline">الرئيسية</a>
            <span>/</span>
            <span class="text-slate-700">{{ $title }}</span>
        </div>

        <h1 class="mt-3 text-2xl font-bold text-slate-900">{{ $title }}</h1>
        <p class="mt-2 text-sm text-slate-600">تعريف بالمجلس، الأعضاء، والأنشطة والفعاليات.</p>
    </div>
</section>

<section class="bg-slate-50">
    <div class="container-page py-10" dir="rtl">

        {{-- تعريف + هيكلية --}}
        <div class="grid gap-6 lg:grid-cols-2 lg:items-stretch">
            <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <h2 class="text-lg font-extrabold text-slate-900">عن المجلس</h2>
                <p class="mt-3 text-sm leading-7 text-slate-700">{{ $about }}</p>
            </div>

            <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <h2 class="text-lg font-extrabold text-slate-900">الهيكلية</h2>
                <p class="mt-3 text-sm leading-7 text-slate-700">{{ $structure }}</p>
            </div>
        </div>

        {{-- الأعضاء --}}
        <div class="mt-10">
            <div class="flex items-end justify-between gap-3">
                <h2 class="text-lg font-extrabold text-slate-900">الأعضاء</h2>
                <span class="text-sm text-slate-500">عدد الأعضاء: {{ $members->count() }}</span>
            </div>

            @if($president)
                <div class="mt-5">
                    <button type="button"
                            class="w-full rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200 transition hover:-translate-y-1 hover:shadow-lg"
                            data-id="{{ $president->id }}"
                            onclick="openCouncilMember(this)">
                        <div class="flex items-center justify-between gap-6">
                            <div class="text-right">
                                <div class="inline-flex rounded-full bg-yellow-400/20 px-3 py-1 text-xs font-extrabold text-yellow-800 ring-1 ring-yellow-400/30">
                                    رئيس
                                </div>
                                <div class="mt-3 text-2xl font-extrabold text-slate-900">{{ $president->name }}</div>
                                <div class="mt-1 text-sm text-slate-600">{{ $president->position }}</div>
                                <div class="mt-4 inline-flex items-center gap-2 rounded-full bg-blue-600/10 px-4 py-2 text-sm font-extrabold text-blue-700 ring-1 ring-blue-600/20">
                                    عرض البيانات ←
                                </div>
                            </div>

                            <div class="h-24 w-24 overflow-hidden rounded-2xl bg-slate-100 ring-1 ring-slate-200 shrink-0">
                                <img
                                    src="{{ $president->photo_path ? Storage::url($president->photo_path) : asset('images/avatar.png') }}"
                                    alt="{{ $president->name }}"
                                    class="h-full w-full object-cover"
                                />
                            </div>
                        </div>
                    </button>
                </div>
            @endif

            <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @forelse($others as $m)
                    <button type="button"
                            class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200 transition hover:-translate-y-1 hover:shadow-lg hover:ring-blue-300 text-right"
                            data-id="{{ $m->id }}"
                            onclick="openCouncilMember(this)">
                        <div class="flex items-center gap-4">
                            <div class="h-14 w-14 overflow-hidden rounded-2xl bg-slate-100 ring-1 ring-slate-200 shrink-0">
                                <img
                                    src="{{ $m->photo_path ? Storage::url($m->photo_path) : asset('images/avatar.png') }}"
                                    alt="{{ $m->name }}"
                                    class="h-full w-full object-cover"
                                />
                            </div>

                            <div class="min-w-0">
                                <div class="font-extrabold text-slate-900 truncate">{{ $m->name }}</div>
                                <div class="mt-1 text-sm text-slate-600 truncate">{{ $m->position }}</div>
                            </div>
                        </div>

                        <div class="mt-4 flex items-center justify-between">
                            <span class="text-sm font-extrabold text-blue-700">عرض التفاصيل</span>
                            <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-yellow-400/20 ring-1 ring-yellow-400/30 text-yellow-900">↗</span>
                        </div>
                    </button>
                @empty
                    <div class="col-span-full rounded-2xl bg-white p-6 text-center text-sm text-slate-600 ring-1 ring-slate-200">
                        لا يوجد أعضاء بعد.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- الأنشطة والفعاليات --}}
        <div class="mt-10">
            <h2 class="text-lg font-extrabold text-slate-900">الأنشطة والفعاليات</h2>

            <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @forelse($activities as $a)
                    <button type="button"
                            class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200 transition hover:-translate-y-1 hover:shadow-lg hover:ring-blue-300 text-right"
                            data-id="{{ $a->id }}"
                            onclick="openActivity(this)">

                        <div class="overflow-hidden rounded-2xl bg-slate-100 ring-1 ring-slate-200">
                            @php
                                $paths = $a->image_paths;

                                // لو رجعت كنص JSON لأي سبب
                                if (is_string($paths)) {
                                    $paths = json_decode($paths, true) ?: [];
                                }

                                $firstImage = (is_array($paths) && count($paths))
                                    ? $paths[0]
                                    : ($a->image_path ?? null);
                            @endphp

                            <img
                                src="{{ $firstImage ? Storage::url($firstImage) : asset('images/hero1.jpg') }}"
                                alt="{{ $a->title }}"
                                class="h-44 w-full object-cover"
                            />
                        </div>

                        <h3 class="mt-4 text-base font-extrabold text-slate-900">{{ $a->title }}</h3>

                        <p class="mt-2 text-sm leading-7 text-slate-600">
                            {{ $a->description ? \Illuminate\Support\Str::limit($a->description, 110) : '—' }}
                        </p>

                        <div class="mt-4 flex items-center justify-between text-sm">
                            <span class="font-extrabold text-blue-700">عرض التفاصيل</span>
                            <span class="text-slate-500" dir="ltr">
                                {{ $a->starts_at ? $a->starts_at->format('Y-m-d') : '' }}
                            </span>
                        </div>
                    </button>
                @empty
                    <div class="col-span-full rounded-2xl bg-white p-6 text-center text-sm text-slate-600 ring-1 ring-slate-200">
                        لا توجد فعاليات بعد.
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</section>

{{-- مودال العضو --}}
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
                        onclick="closeCouncilModal()">إغلاق ✕</button>
            </div>

            <div class="max-h-[75vh] overflow-y-auto p-6">
                <div class="grid gap-6 md:grid-cols-2">
                    <div class="rounded-2xl bg-slate-50 p-5 ring-1 ring-slate-200">
                        <h3 class="font-bold text-slate-900 mb-3">المعلومات</h3>
                        <div class="space-y-2 text-sm text-slate-700">
                            <div><span class="font-semibold">جوال:</span> <span id="cmPhone" dir="ltr">—</span></div>
                            <div><span class="font-semibold">إيميل:</span> <span id="cmEmail" dir="ltr">—</span></div>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-slate-50 p-5 ring-1 ring-slate-200">
                        <h3 class="font-bold text-slate-900 mb-3">تفاصيل</h3>
                        <div class="space-y-2 text-sm text-slate-700">
                            <div><span class="font-semibold">العنوان:</span> <span id="cmAddress">—</span></div>
                            <div><span class="font-semibold">تاريخ الميلاد:</span> <span id="cmBirth" dir="ltr">—</span></div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 grid gap-6 md:grid-cols-3">
                    <div class="rounded-2xl bg-slate-50 p-5 ring-1 ring-slate-200">
                        <h3 class="font-bold text-slate-900 mb-3">المؤهلات</h3>
                        <pre id="cmEducation" class="whitespace-pre-wrap text-sm text-slate-700">—</pre>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-5 ring-1 ring-slate-200">
                        <h3 class="font-bold text-slate-900 mb-3">الخبرات</h3>
                        <pre id="cmExperience" class="whitespace-pre-wrap text-sm text-slate-700">—</pre>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-5 ring-1 ring-slate-200">
                        <h3 class="font-bold text-slate-900 mb-3">العضويات</h3>
                        <pre id="cmMemberships" class="whitespace-pre-wrap text-sm text-slate-700">—</pre>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

{{-- مودال الفعالية --}}
<div id="activityModal" class="fixed inset-0 z-[80] hidden" aria-hidden="true">
    <div class="absolute inset-0 bg-black/50" onclick="closeActivityModal()"></div>
    <div class="relative mx-auto mt-10 w-[95%] max-w-5xl">
        <div class="rounded-2xl bg-white shadow-xl ring-1 ring-slate-200 overflow-hidden" dir="rtl">
            <div class="flex items-center justify-between gap-3 border-b border-slate-200 p-4">
                <div>
                    <div id="amTitle" class="text-lg font-extrabold text-slate-900"></div>
                    <div id="amMeta" class="mt-1 text-xs text-slate-500"></div>
                </div>
                <button type="button" class="rounded-xl bg-slate-100 px-3 py-2 text-slate-700 hover:bg-slate-200"
                        onclick="closeActivityModal()">إغلاق ✕</button>
            </div>

            <div class="max-h-[75vh] overflow-y-auto p-6">
                <div class="grid gap-6 lg:grid-cols-12">
                    <div class="lg:col-span-5">
                        {{-- صورة رئيسية + مصغرات --}}
                        <div class="overflow-hidden rounded-2xl bg-slate-100 ring-1 ring-slate-200">
                            <img id="amMainImage" src="" alt="" class="h-64 w-full object-cover">
                        </div>
                        <div id="amThumbs" class="mt-3 flex gap-2 overflow-x-auto pb-1"></div>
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

<script>
    const members = @json($members->keyBy('id'));
    const activities = @json($activities->keyBy('id'));

    const storageBase = @json(asset('storage'));
    const fallbackActivityImage = @json(asset('images/hero1.jpg'));

    function normalizeImagePaths(a) {
        let paths = a.image_paths ?? [];

        if (typeof paths === 'string') {
            try { paths = JSON.parse(paths); } catch (e) { paths = []; }
        }

        if (!Array.isArray(paths)) paths = [];

        if (!paths.length && a.image_path) paths = [a.image_path];

        return paths;
    }

    function openCouncilMember(btn){
        const id = btn.getAttribute('data-id');
        const m = members[id];
        if(!m) return;

        document.getElementById('cmName').textContent = m.name ?? '';
        document.getElementById('cmPosition').textContent = m.position ?? '';

        document.getElementById('cmPhoto').src = m.photo_path
            ? "{{ url('/storage') }}/" + m.photo_path
            : "{{ asset('images/avatar.png') }}";

        document.getElementById('cmPhone').textContent = m.phone ?? '—';
        document.getElementById('cmEmail').textContent = m.email ?? '—';
        document.getElementById('cmAddress').textContent = m.address ?? '—';
        document.getElementById('cmBirth').textContent = m.birth_date ? String(m.birth_date).slice(0,10) : '—';

        document.getElementById('cmEducation').textContent = m.education ?? '—';
        document.getElementById('cmExperience').textContent = m.experience ?? '—';
        document.getElementById('cmMemberships').textContent = m.memberships ?? '—';

        const modal = document.getElementById('councilModal');
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeCouncilModal(){
        document.getElementById('councilModal').classList.add('hidden');
        document.body.style.overflow = '';
    }

    function openActivity(btn){
        const id = btn.getAttribute('data-id');
        const a = activities[id];
        if(!a) return;

        document.getElementById('amTitle').textContent = a.title ?? '';
        const date = a.starts_at ? String(a.starts_at).slice(0,10) : '';
        document.getElementById('amMeta').textContent =
            (date ? `📅 ${date}` : '') + (a.location ? `   📍 ${a.location}` : '');

        document.getElementById('amDesc').textContent = a.description ?? '—';

        const paths = normalizeImagePaths(a);

        const mainImg = document.getElementById('amMainImage');
        const thumbs = document.getElementById('amThumbs');
        thumbs.innerHTML = '';

        mainImg.src = paths.length ? `${storageBase}/${paths[0]}` : fallbackActivityImage;

        paths.forEach((p) => {
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'shrink-0 h-16 w-16 overflow-hidden rounded-xl ring-1 ring-slate-200 bg-slate-100 hover:ring-blue-300 transition';
            b.innerHTML = `<img src="${storageBase}/${p}" class="h-full w-full object-cover" alt="">`;
            b.addEventListener('click', () => {
                mainImg.src = `${storageBase}/${p}`;
            });
            thumbs.appendChild(b);
        });

        const modal = document.getElementById('activityModal');
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeActivityModal(){
        document.getElementById('activityModal').classList.add('hidden');
        document.body.style.overflow = '';
    }

    document.addEventListener('keydown', (e) => {
        if(e.key === 'Escape'){
            closeCouncilModal();
            closeActivityModal();
        }
    });
</script>
