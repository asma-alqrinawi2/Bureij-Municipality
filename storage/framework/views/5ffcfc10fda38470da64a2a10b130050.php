<?php $__env->startSection('title', 'الرئيسية | بلدية البريج'); ?>

<?php $__env->startSection('content'); ?>
<?php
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
?>


<section class="container-page pt-8">
    <div class="relative overflow-hidden rounded-[28px] bg-slate-200 shadow-soft" data-hero-slider>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $heroSlides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
            <div class="hero-slide <?php echo e($i ? 'hidden' : ''); ?>">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($slide->link_url): ?>
                    <a href="<?php echo e($slide->link_url); ?>" class="block">
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <img
                    src="<?php echo e(Storage::url($slide->image_path)); ?>"
                    alt="<?php echo e($slide->title ?? ''); ?>"
                    class="w-full object-cover object-center h-[220px] sm:h-[260px] md:h-[420px]"
                />

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($slide->link_url): ?>
                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($heroSlides?->count() ?? 0) > 1): ?>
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
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    </div>
</section>


<?php echo $__env->make('partials.home-services-categories', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


<section class="max-w-6xl mx-auto px-4 mt-8">
    <div class="rounded-2xl bg-white shadow-sm ring-1 ring-slate-200 p-3 sm:p-4">
        <img
            src="<?php echo e(asset('images/smart banner.png')); ?>"
            alt="البلدة الذكية"
            class="block w-full max-w-[1600px] mx-auto h-auto rounded-xl"
            loading="lazy"
            decoding="async"
        />
    </div>
</section>


<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($importantLinks)): ?>
<section class="container-page mt-12">
    <div class="section-title">
        <h2>روابط مهمة</h2>
    </div>

    <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $importantLinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
            <?php
                $type = $link['type'] ?? 'link';
                $href = $link['href'] ?? '#';
            ?>

            <a href="<?php echo e($href); ?>" class="important-link group" <?php if($type === 'site'): ?> target="_blank" rel="noopener" <?php endif; ?>>
                <div class="important-link__icon" aria-hidden="true">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php switch($type):
                        case ('file'): ?>
                            <svg viewBox="0 0 24 24" class="h-7 w-7 text-[var(--primary)]" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M8 3h8l4 4v14H8z"/>
                                <path d="M16 3v5h5"/>
                                <path d="M10 12h8M10 16h8"/>
                            </svg>
                            <?php break; ?>

                        <?php case ('link'): ?>
                            <svg viewBox="0 0 24 24" class="h-7 w-7 text-[var(--primary)]" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M10 13a5 5 0 0 1 0-7l1-1a5 5 0 0 1 7 7l-1 1"/>
                                <path d="M14 11a5 5 0 0 1 0 7l-1 1a5 5 0 0 1-7-7l1-1"/>
                            </svg>
                            <?php break; ?>

                        <?php case ('site'): ?>
                        <?php default: ?>
                            <svg viewBox="0 0 24 24" class="h-7 w-7 text-[var(--primary)]" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M3 12h18"/>
                                <path d="M12 3a15 15 0 0 1 0 18"/>
                                <path d="M12 3a15 15 0 0 0 0 18"/>
                            </svg>
                    <?php endswitch; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div class="mt-3 text-sm font-extrabold text-slate-800 group-hover:text-slate-900">
                    <?php echo e($link['title'] ?? ''); ?>

                </div>

                <p class="mt-2 text-sm leading-7 text-slate-600">
                    <?php echo e($link['desc'] ?? ''); ?>

                </p>
            </a>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </div>
</section>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


<section class="container-page mt-14" data-media>
    <div class="section-title">
        <h2>المركز الإعلامي</h2>
    </div>

    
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

    
    <div class="mt-8">
        
        <?php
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
        ?>

        <div data-media-panel="news">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($mainNews): ?>
                <div class="grid gap-8 lg:grid-cols-12 lg:grid-rows-2 lg:items-stretch">
                    <div class="lg:col-span-8 lg:row-span-2">
                        <article class="media-main-card h-full flex flex-col">
                            <div class="flex-1 min-h-[420px] overflow-hidden rounded-2xl">
                                <img src="<?php echo e($mainNews['img']); ?>" alt="" class="h-full w-full object-cover" />
                            </div>

                            <div class="mt-5">
                                <div class="text-xs text-slate-500"><?php echo e($mainNews['date']); ?></div>

                                <h3 class="mt-2 text-lg font-extrabold leading-7 text-slate-900 line-clamp-2">
                                    <?php echo e($mainNews['title']); ?>

                                </h3>

                                <p class="mt-3 text-sm leading-7 text-slate-600 line-clamp-4">
                                    <?php echo e($mainNews['excerpt']); ?>

                                </p>

                                <a href="<?php echo e($mainNews['url']); ?>" class="btn-accent mt-5 inline-flex">
                                    تفاصيل الخبر
                                </a>
                            </div>
                        </article>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = collect($smallNews)->take(2); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <div class="lg:col-span-4">
                            <article class="media-card h-full">
                                <img src="<?php echo e($item['img']); ?>" alt="" class="h-56 w-full rounded-xl object-cover" />

                                <div class="mt-4">
                                    <div class="text-xs text-slate-500"><?php echo e($item['date']); ?></div>

                                    <h3 class="mt-2 line-clamp-2 text-sm font-extrabold leading-6 text-slate-900">
                                        <?php echo e($item['title']); ?>

                                    </h3>

                                    <p class="mt-2 line-clamp-3 text-sm leading-7 text-slate-600">
                                        <?php echo e($item['excerpt']); ?>

                                    </p>

                                    <a href="<?php echo e($item['url']); ?>" class="btn-accent mt-4 inline-flex">
                                        تفاصيل الخبر
                                    </a>
                                </div>
                            </article>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            <?php else: ?>
                <div class="rounded-2xl bg-white p-6 text-center text-sm text-slate-600 ring-1 ring-slate-200">
                    لا توجد أخبار بعد.
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        
        <?php
            $latestEvents = \App\Models\Event::query()
                ->visible()
                ->orderBy('sort_order')
                ->orderByDesc('starts_at')
                ->limit(6)
                ->get();
        ?>

        <div class="hidden" data-media-panel="events">
            <div class="media-grid">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $latestEvents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <?php
                        $img = $e->cover_image ?? $e->image_path ?? null;

                        $url = $e->slug
                            ? route('events.show', $e->slug)
                            : route('events.show', $e->id);
                    ?>

                    <article class="media-card text-right" dir="rtl">
                        <img
                            src="<?php echo e($img ? \Illuminate\Support\Facades\Storage::url($img) : asset('images/media/media-1.jpg')); ?>"
                            alt="<?php echo e($e->title); ?>"
                            class="h-44 w-full rounded-xl object-cover"
                        />

                        <div class="mt-4">
                            <div class="text-xs text-slate-500">
                                <?php echo e($e->starts_at ? $e->starts_at->format('Y-m-d') : ''); ?>

                            </div>

                            <h3 class="mt-2 line-clamp-2 text-sm font-extrabold leading-6 text-slate-900">
                                <?php echo e($e->title); ?>

                            </h3>

                            <a href="<?php echo e($url); ?>" class="btn-accent mt-4 inline-flex">
                                تفاصيل
                            </a>
                        </div>
                    </article>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <div class="rounded-2xl bg-white p-6 text-center text-sm text-slate-600 ring-1 ring-slate-200">
                        لا توجد فعاليات بعد.
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        
        <?php
            $latestAlbums = \App\Models\PhotoAlbum::query()
                ->visible()
                ->orderBy('sort_order')
                ->orderByDesc('album_date')
                ->limit(6)
                ->get();
        ?>

        <div class="hidden" data-media-panel="photos">
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $latestAlbums; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <?php
                        $img = $a->first_image ? Storage::url($a->first_image) : asset('images/hero1.jpg');
                    ?>

                    <a
                        href="<?php echo e(route('photos.show', $a->slug)); ?>"
                        class="group relative overflow-hidden rounded-2xl bg-slate-200 shadow-sm ring-1 ring-slate-200 transition hover:-translate-y-1 hover:shadow-lg"
                    >
                        <img
                            src="<?php echo e($img); ?>"
                            alt="<?php echo e($a->title); ?>"
                            class="h-52 w-full object-cover transition duration-500 group-hover:scale-[1.03]"
                        />

                        <div class="pointer-events-none absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-black/65 via-black/25 to-transparent"></div>

                        <div class="absolute bottom-4 right-4 text-right text-white">
                            <div class="text-base font-extrabold drop-shadow"><?php echo e($a->title); ?></div>
                            <div class="mt-1 text-xs text-white/90">
                                <?php echo e($a->album_date ? $a->album_date->format('Y-m-d') : ''); ?>

                            </div>
                        </div>
                    </a>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>

        
        <?php
            $latestVideos = \App\Models\Video::query()
                ->visible()
                ->orderBy('sort_order')
                ->orderByDesc('published_at')
                ->limit(6)
                ->get();
        ?>

        <div class="hidden" data-media-panel="videos">
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3" dir="rtl">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $latestVideos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <?php
                        $thumb = $v->thumbnail ?? asset('images/hero1.jpg');
                        $date  = $v->published_at ? $v->published_at->format('Y-m-d') : '';
                    ?>

                    <a href="<?php echo e(route('videos.show', $v)); ?>" class="video-card">
                        <div class="video-card__img">
                            <img src="<?php echo e($thumb); ?>" alt="<?php echo e($v->title); ?>" class="h-56 w-full object-cover" />
                            <div class="video-card__overlay"></div>
                            <div class="video-card__play" aria-hidden="true">▶</div>
                        </div>

                        <div class="video-card__body">
                            <div class="video-card__title"><?php echo e($v->title); ?></div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($date): ?>
                                <div class="video-card__date" dir="ltr"><?php echo e($date); ?></div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </a>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>

            <div class="mt-6 text-center">
                <a href="<?php echo e(route('videos.index')); ?>" class="btn-accent inline-flex">عرض كل الفيديوهات</a>
            </div>
        </div>
    </div>
</section>


<section class="container-page mt-14">
    <div class="map-split">
        <div class="map-split__media">
            <img src="<?php echo e(asset('images/map1.png')); ?>" alt="الخريطة التفاعلية" class="map-split__img" />
        </div>

        <div class="map-split__content">
            <p class="map-split__text">
                نسعى عبر الخريطة التفاعلية إلى تسهيل الوصول للمعلومات المكانية، وتعزيز الشفافية،
                وتحسين تجربة المستخدم، بما يدعم جودة الحياة داخل نطاق البلدية.
            </p>

            <a href="<?php echo e(url('https://citizens.burije.com/map')); ?>" class="map-split__cta">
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


<section class="container-page mt-14">
    <div class="section-title">
        <h2>مشاريع البلدية</h2>
    </div>

    <div class="projects-grid mt-12">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
            <article class="project-showcase-card">
                <img
                    src="<?php echo e($project->image_url); ?>"
                    alt="<?php echo e($project->title); ?>"
                    class="project-showcase-img"
                />

                <div class="project-showcase-body">
                    <h3 class="project-showcase-title"><?php echo e($project->title); ?></h3>

                    <p class="project-showcase-desc">
                        <?php echo e($project->excerpt ?? \Illuminate\Support\Str::limit(strip_tags($project->description ?? ''), 150)); ?>

                    </p>

                    <a href="<?php echo e(route('projects.show', $project->slug)); ?>"
                       class="btn-accent mt-6 inline-flex justify-center">
                        تفاصيل المشروع
                    </a>
                </div>
            </article>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            <div class="rounded-2xl bg-white p-8 text-center" style="box-shadow: var(--soft);">
                لا توجد مشاريع حالياً.
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <div class="mt-8 flex justify-center">
        <a href="<?php echo e(route('projects.index')); ?>" class="btn-outline">مشاهدة كل المشاريع</a>
    </div>
</section>


<section class="max-w-6xl mx-auto px-4 mt-8">
    <div class="relative rounded-3xl bg-white ring-1 ring-slate-200 shadow-sm overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-b from-slate-50 to-white"></div>

        <div class="relative p-3 sm:p-4">
            <div class="relative overflow-hidden rounded-2xl bg-white ring-1 ring-slate-200">
                <div class="pointer-events-none absolute -top-24 -right-24 h-56 w-56 rounded-full bg-slate-100/70 blur-2xl"></div>

                <div class="w-full aspect-[1600/354] flex items-center justify-center bg-slate-50">
                    <img
                        src="<?php echo e(asset('images/emergency.jfif')); ?>"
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

<?php $__env->stopSection(); ?>
</body>
 </html>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\dev\municipality\resources\views/home.blade.php ENDPATH**/ ?>