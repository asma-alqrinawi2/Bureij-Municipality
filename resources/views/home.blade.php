@extends('layouts.app')

@section('title', 'الرئيسية | بلدية البريج')

@section('content')
@php
    use App\Models\Menu;
    use App\Models\ServiceCategory;
    use App\Models\ImportantLink;

    $categories = ServiceCategory::query()
        ->orderBy('sort_order')
        ->orderBy('name')
        ->get();

    $servicesFallback = [
        [
            'title' => 'وحدة الشكاوي',
            'desc'  => 'تقديم الشكاوى ومتابعتها إلكترونياً بكل سهولة وشفافية.',
            'href'  => url('/services/complaints'),
            'icon'  => 'complaints',
        ],
        [
            'title' => 'وحدة الحرف والمهن',
            'desc'  => 'طلبات الترخيص وتنظيم الحرف والمهن والمتابعة الإدارية.',
            'href'  => url('/services/crafts'),
            'icon'  => 'crafts',
        ],
        [
            'title' => 'وحدة الشؤون القانونية',
            'desc'  => 'خدمات قانونية واستشارات ومعاملات ذات علاقة بالبلدية.',
            'href'  => url('/services/legal'),
            'icon'  => 'legal',
        ],
        [
            'title' => 'وحدة الهندسة والتنظيم',
            'desc'  => 'الرخص والتنظيم ومعاملات الهندسة والمتابعة الميدانية.',
            'href'  => url('/services/engineering'),
            'icon'  => 'engineering',
        ],
        [
            'title' => 'وحدة الدائرة الفنية',
            'desc'  => 'متابعة الأعمال الفنية والصيانة والمشاريع التشغيلية.',
            'href'  => url('/services/technical'),
            'icon'  => 'technical',
        ],
        [
            'title' => 'وحدة الصحة والبيئة',
            'desc'  => 'الصحة العامة والرقابة البيئية وخدمات النظافة.',
            'href'  => url('/services/health-environment'),
            'icon'  => 'health',
        ],
    ];

    // ====== Helpers ======
    $decodeJson = function (?string $value): array {
        if (!$value) return [];
        $decoded = json_decode($value, true);
        return is_array($decoded) ? $decoded : [];
    };

    // ====== الخدمات من اللوحة (menus: location=home_services) ======
    $dbServices = Menu::query()
        ->where('is_active', true)
        ->where('location', 'home_services')
        ->whereNull('parent_id')
        ->orderBy('sort_order')
        ->get()
        ->map(function (Menu $m) use ($decodeJson) {
            $payload = $decodeJson($m->value);

            $href = $payload['href'] ?? (method_exists($m, 'resolvedUrl') ? $m->resolvedUrl() : ($m->value ?: '#'));

            return [
                'title' => $m->title,
                'desc'  => $payload['desc'] ?? '',
                'href'  => $href,
                'icon'  => $payload['icon'] ?? null,
            ];
        })
        ->filter(fn ($x) => !empty($x['title']))
        ->values()
        ->all();

    $services = count($dbServices) ? $dbServices : $servicesFallback;

    // ====== روابط مهمة من لوحة ImportantLinks (ImportantLink model) ======
    $importantLinks = ImportantLink::query()
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->get()
        ->map(function (ImportantLink $l) {
            $href = '#';

            if ($l->type === 'file' && !empty($l->file_path)) {
                $href = \Illuminate\Support\Facades\Storage::disk('public')->url($l->file_path);
            } elseif (in_array($l->type, ['site', 'link'], true) && !empty($l->url)) {
                $href = $l->url;
            }

            return [
                'title' => $l->title,
                'desc'  => $l->desc,
                'type'  => $l->type,
                'href'  => $href,
            ];
        })
        ->filter(fn ($x) => !empty($x['title']))
        ->values()
        ->all();
@endphp

{{-- Hero --}}
<section class="container-page pt-8">
    <div class="relative overflow-hidden rounded-[28px] bg-slate-200 shadow-soft" data-hero-slider>

        @foreach($heroSlides as $i => $slide)
            <div class="hero-slide {{ $i ? 'hidden' : '' }}">
                @if($slide->link_url)
                    <a href="{{ $slide->link_url }}" class="block">
                @endif

                <img
                    src="{{ Storage::url($slide->image_path) }}"
                    alt="{{ $slide->title ?? '' }}"
                    class="w-full object-cover object-center h-[220px] sm:h-[260px] md:h-[420px]"
                />

                @if($slide->link_url)
                    </a>
                @endif
            </div>
        @endforeach

        @if(($heroSlides?->count() ?? 0) > 1)
            <button type="button" class="hero-arrow hero-arrow--prev" aria-label="السابق" data-hero-prev>
                <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 18l6-6-6-6"/>
                </svg>
            </button>

            <button type="button" class="hero-arrow hero-arrow--next" aria-label="التالي" data-hero-next>
                <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M15 18l-6-6 6-6"/>
                </svg>
            </button>
        @endif

    </div>
</section>

{{-- Services --}}
@include('partials.home-services-categories')

{{-- Smart banner --}}
<section class="max-w-6xl mx-auto px-4 mt-8">
    <div class="rounded-2xl bg-white shadow-sm ring-1 ring-slate-200 p-3 sm:p-4">
        <img
            src="{{ asset('images/smart banner.png') }}"
            alt="البلدة الذكية"
            class="block w-full max-w-[1600px] mx-auto h-auto rounded-xl"
            loading="lazy"
            decoding="async"
        />
    </div>
</section>

{{-- Important links (from ImportantLinks panel) --}}
@if(count($importantLinks))
<section class="container-page mt-12">
    <div class="section-title">
        <h2>روابط مهمة</h2>
    </div>

    <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        @foreach($importantLinks as $link)
            @php
                $type = $link['type'] ?? 'link';
                $href = $link['href'] ?? '#';
            @endphp

            <a href="{{ $href }}" class="important-link group" @if($type === 'site') target="_blank" rel="noopener" @endif>
                <div class="important-link__icon" aria-hidden="true">
                    @switch($type)
                        @case('file')
                            <svg viewBox="0 0 24 24" class="h-7 w-7 text-[var(--primary)]" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M8 3h8l4 4v14H8z"/>
                                <path d="M16 3v5h5"/>
                                <path d="M10 12h8M10 16h8"/>
                            </svg>
                            @break

                        @case('link')
                            <svg viewBox="0 0 24 24" class="h-7 w-7 text-[var(--primary)]" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M10 13a5 5 0 0 1 0-7l1-1a5 5 0 0 1 7 7l-1 1"/>
                                <path d="M14 11a5 5 0 0 1 0 7l-1 1a5 5 0 0 1-7-7l1-1"/>
                            </svg>
                            @break

                        @case('site')
                        @default
                            <svg viewBox="0 0 24 24" class="h-7 w-7 text-[var(--primary)]" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M3 12h18"/>
                                <path d="M12 3a15 15 0 0 1 0 18"/>
                                <path d="M12 3a15 15 0 0 0 0 18"/>
                            </svg>
                    @endswitch
                </div>

                <div class="mt-3 text-sm font-extrabold text-slate-800 group-hover:text-slate-900">
                    {{ $link['title'] ?? '' }}
                </div>

                <p class="mt-2 text-sm leading-7 text-slate-600">
                    {{ $link['desc'] ?? '' }}
                </p>
            </a>
        @endforeach
    </div>
</section>
@endif

{{-- Media Center --}}
<section class="container-page mt-14" data-media>
    <div class="section-title">
        <h2>المركز الإعلامي</h2>
    </div>

    {{-- Tabs --}}
    <div class="media-tabs" role="tablist" aria-label="تبويبات المركز الإعلامي">
        <button type="button" class="media-tab is-active" role="tab" aria-selected="true" tabindex="0" data-media-tab="news">
            الأخبار
        </button>

        <button type="button" class="media-tab" role="tab" aria-selected="false" tabindex="-1" data-media-tab="events">
            الفعاليات
        </button>

        <button type="button" class="media-tab" role="tab" aria-selected="false" tabindex="-1" data-media-tab="videos">
            مكتبة الفيديو
        </button>
    </div>

    {{-- Panels --}}
    <div class="mt-8">
        {{-- NEWS --}}
        @php
            use App\Models\News;
            use Illuminate\Support\Str;

            $news = News::query()
                ->where('is_active', true)
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->take(3)
                ->get();

            $main = $news->first();

            $mainNews = $main ? [
                'img' => $main->cover_image
                    ? \Illuminate\Support\Facades\Storage::url($main->cover_image)
                    : asset('images/hero1.jpg'),

                'date' => $main->published_at
                    ? $main->published_at->format('Y-m-d')
                    : ($main->created_at?->format('Y-m-d') ?? ''),

                'title' => $main->title,

                'excerpt' => $main->excerpt
                    ? Str::limit($main->excerpt, 170)
                    : Str::limit(strip_tags($main->content ?? ''), 170),

                'url' => route('news.show', $main->slug),
            ] : null;

            $smallNews = $news->skip(1)->map(function ($n) {
                return [
                    'img' => $n->cover_image
                        ? \Illuminate\Support\Facades\Storage::url($n->cover_image)
                        : asset('images/hero1.jpg'),

                    'date' => $n->published_at
                        ? $n->published_at->format('Y-m-d')
                        : ($n->created_at?->format('Y-m-d') ?? ''),

                    'title' => $n->title,

                    'excerpt' => $n->excerpt
                        ? Str::limit($n->excerpt, 120)
                        : Str::limit(strip_tags($n->content ?? ''), 120),

                    'url' => route('news.show', $n->slug),
                ];
            })->values();
        @endphp

        <div data-media-panel="news">
            @if($mainNews)
                <div class="grid gap-8 lg:grid-cols-12 lg:grid-rows-2 lg:items-stretch">
                    <div class="lg:col-span-8 lg:row-span-2">
                        <article class="media-main-card h-full flex flex-col">
                            <div class="flex-1 min-h-[420px] overflow-hidden rounded-2xl">
                                <img src="{{ $mainNews['img'] }}" alt="" class="h-full w-full object-cover" />
                            </div>

                            <div class="mt-5">
                                <div class="text-xs text-slate-500">{{ $mainNews['date'] }}</div>

                                <h3 class="mt-2 text-lg font-extrabold leading-7 text-slate-900 line-clamp-2">
                                    {{ $mainNews['title'] }}
                                </h3>

                                <p class="mt-3 text-sm leading-7 text-slate-600 line-clamp-4">
                                    {{ $mainNews['excerpt'] }}
                                </p>

                                <a href="{{ $mainNews['url'] }}" class="btn-accent mt-5 inline-flex">
                                    تفاصيل الخبر
                                </a>
                            </div>
                        </article>
                    </div>

                    @foreach(collect($smallNews)->take(2) as $item)
                        <div class="lg:col-span-4">
                            <article class="media-card h-full">
                                <img src="{{ $item['img'] }}" alt="" class="h-56 w-full rounded-xl object-cover" />

                                <div class="mt-4">
                                    <div class="text-xs text-slate-500">{{ $item['date'] }}</div>

                                    <h3 class="mt-2 line-clamp-2 text-sm font-extrabold leading-6 text-slate-900">
                                        {{ $item['title'] }}
                                    </h3>

                                    <p class="mt-2 line-clamp-3 text-sm leading-7 text-slate-600">
                                        {{ $item['excerpt'] }}
                                    </p>

                                    <a href="{{ $item['url'] }}" class="btn-accent mt-4 inline-flex">
                                        تفاصيل الخبر
                                    </a>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="rounded-2xl bg-white p-6 text-center text-sm text-slate-600 ring-1 ring-slate-200">
                    لا توجد أخبار بعد.
                </div>
            @endif
        </div>

        {{-- EVENTS --}}
        @php
            $latestEvents = \App\Models\Event::query()
                ->visible()
                ->orderBy('sort_order')
                ->orderByDesc('starts_at')
                ->limit(6)
                ->get();
        @endphp

        <div class="hidden" data-media-panel="events">
            <div class="media-grid">
                @forelse($latestEvents as $e)
                    @php
                        $img = $e->cover_image ?? $e->image_path ?? null;

                        $url = $e->slug
                            ? route('events.show', $e->slug)
                            : route('events.show', $e->id);
                    @endphp

                    <article class="media-card text-right" dir="rtl">
                        <img
                            src="{{ $img ? \Illuminate\Support\Facades\Storage::url($img) : asset('images/media/media-1.jpg') }}"
                            alt="{{ $e->title }}"
                            class="h-44 w-full rounded-xl object-cover"
                        />

                        <div class="mt-4">
                            <div class="text-xs text-slate-500">
                                {{ $e->starts_at ? $e->starts_at->format('Y-m-d') : '' }}
                            </div>

                            <h3 class="mt-2 line-clamp-2 text-sm font-extrabold leading-6 text-slate-900">
                                {{ $e->title }}
                            </h3>

                            <a href="{{ $url }}" class="btn-accent mt-4 inline-flex">
                                تفاصيل
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="rounded-2xl bg-white p-6 text-center text-sm text-slate-600 ring-1 ring-slate-200">
                        لا توجد فعاليات بعد.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- PHOTOS --}}
        @php
            $latestAlbums = \App\Models\PhotoAlbum::query()
                ->visible()
                ->orderBy('sort_order')
                ->orderByDesc('album_date')
                ->limit(6)
                ->get();
        @endphp

        <div class="hidden" data-media-panel="photos">
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($latestAlbums as $a)
                    @php
                        $img = $a->first_image ? Storage::url($a->first_image) : asset('images/hero1.jpg');
                    @endphp

                    <a
                        href="{{ route('photos.show', $a->slug) }}"
                        class="group relative overflow-hidden rounded-2xl bg-slate-200 shadow-sm ring-1 ring-slate-200 transition hover:-translate-y-1 hover:shadow-lg"
                    >
                        <img
                            src="{{ $img }}"
                            alt="{{ $a->title }}"
                            class="h-52 w-full object-cover transition duration-500 group-hover:scale-[1.03]"
                        />

                        <div class="pointer-events-none absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-black/65 via-black/25 to-transparent"></div>

                        <div class="absolute bottom-4 right-4 text-right text-white">
                            <div class="text-base font-extrabold drop-shadow">{{ $a->title }}</div>
                            <div class="mt-1 text-xs text-white/90">
                                {{ $a->album_date ? $a->album_date->format('Y-m-d') : '' }}
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- VIDEOS --}}
        @php
            $latestVideos = \App\Models\Video::query()
                ->visible()
                ->orderBy('sort_order')
                ->orderByDesc('published_at')
                ->limit(6)
                ->get();
        @endphp

        <div class="hidden" data-media-panel="videos">
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3" dir="rtl">
                @foreach($latestVideos as $v)
                    @php
                        $thumb = $v->thumbnail ?? asset('images/hero1.jpg');
                        $date  = $v->published_at ? $v->published_at->format('Y-m-d') : '';
                    @endphp

                    <a href="{{ route('videos.show', $v) }}" class="video-card">
                        <div class="video-card__img">
                            <img src="{{ $thumb }}" alt="{{ $v->title }}" class="h-56 w-full object-cover" />
                            <div class="video-card__overlay"></div>
                            <div class="video-card__play" aria-hidden="true">▶</div>
                        </div>

                        <div class="video-card__body">
                            <div class="video-card__title">{{ $v->title }}</div>
                            @if($date)
                                <div class="video-card__date" dir="ltr">{{ $date }}</div>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-6 text-center">
                <a href="{{ route('videos.index') }}" class="btn-accent inline-flex">عرض كل الفيديوهات</a>
            </div>
        </div>
    </div>
</section>

{{-- Map Section --}}
<section class="container-page mt-14">
    <div class="map-split">
        <div class="map-split__media">
            <img src="{{ asset('images/map1.png') }}" alt="الخريطة التفاعلية" class="map-split__img" />
        </div>

        <div class="map-split__content">
            <p class="map-split__text">
                نسعى عبر الخريطة التفاعلية إلى تسهيل الوصول للمعلومات المكانية، وتعزيز الشفافية،
                وتحسين تجربة المستخدم، بما يدعم جودة الحياة داخل نطاق البلدية.
            </p>

            <a href="{{ url('https://citizens.burije.com/map') }}" class="map-split__cta">
                <span class="map-split__cta-label">اضغط على الخريطة</span>
                <span class="map-split__cta-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 21s7-4.5 7-11a7 7 0 1 0-14 0c0 6.5 7 11 7 11z"/>
                        <path d="M12 10.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5z"/>
                    </svg>
                </span>
            </a>

            <p class="map-split__hint">
                وابدأ الآن باستكشاف مدينتك وخدماتها بكل سهولة.
            </p>
        </div>
    </div>
</section>

{{-- Projects --}}
<section class="container-page mt-14">
    <div class="section-title">
        <h2>مشاريع البلدية</h2>
    </div>

    <div class="projects-grid mt-12">
        @forelse($projects as $project)
            <article class="project-showcase-card">
                <img
                    src="{{ $project->image_url }}"
                    alt="{{ $project->title }}"
                    class="project-showcase-img"
                />

                <div class="project-showcase-body">
                    <h3 class="project-showcase-title">{{ $project->title }}</h3>

                    <p class="project-showcase-desc">
                        {{ $project->excerpt ?? \Illuminate\Support\Str::limit(strip_tags($project->description ?? ''), 150) }}
                    </p>

                    <a href="{{ route('projects.show', $project->slug) }}"
                       class="btn-accent mt-6 inline-flex justify-center">
                        تفاصيل المشروع
                    </a>
                </div>
            </article>
        @empty
            <div class="rounded-2xl bg-white p-8 text-center" style="box-shadow: var(--soft);">
                لا توجد مشاريع حالياً.
            </div>
        @endforelse
    </div>

    <div class="mt-8 flex justify-center">
        <a href="{{ route('projects.index') }}" class="btn-outline">مشاهدة كل المشاريع</a>
    </div>
</section>

{{-- emergency-number --}}
<section class="max-w-6xl mx-auto px-4 mt-8">
    <div class="relative rounded-3xl bg-white ring-1 ring-slate-200 shadow-sm overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-b from-slate-50 to-white"></div>

        <div class="relative p-3 sm:p-4">
            <div class="relative overflow-hidden rounded-2xl bg-white ring-1 ring-slate-200">
                <div class="pointer-events-none absolute -top-24 -right-24 h-56 w-56 rounded-full bg-slate-100/70 blur-2xl"></div>

                <div class="w-full aspect-[1600/354] flex items-center justify-center bg-slate-50">
                    <img
                        src="{{ asset('images/emergency.jfif') }}"
                        alt=""
                        class="w-full h-full object-contain block"
                        loading="lazy"
                    />
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    (function(){
        const header = document.getElementById('siteHeader');
        const sync = () => {
            if (!header) return;
            document.documentElement.style.setProperty('--header-h', header.offsetHeight + 'px');
        };
        sync();
        window.addEventListener('resize', sync);
    })();
</script>

@endsection
</body>
 </html>
