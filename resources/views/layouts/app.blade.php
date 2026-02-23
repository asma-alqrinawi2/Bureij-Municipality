<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <title>@yield('title', 'بلدية البريج - المنظومة الذكية')</title>

    {{-- خط عربي مناسب --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

   <style>
  :root{ --header-h: 72px; }

  .site-header{
    position: sticky;
    top: 0; right: 0; left: 0;
    z-index: 50;
    overflow: visible;
    box-shadow: var(--soft);
  }


  body{ padding-top: 0 !important; }

  header{ overflow: visible !important; }


  .nav-link:hover{
    background: var(--primary);
    color: #fff;
  }
  .dropdown-item:hover{
    background: rgba(15, 23, 42, .06);
  }


  .mobile-drawer__panel{ max-height: 100vh; overflow:auto; }
</style>
</head>

<body class="min-h-screen bg-slate-50 text-slate-900">
    <a href="#content"
       class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:right-4 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:shadow">
        تخطّي إلى المحتوى
    </a>

    {{-- Header --}}
    <header id="siteHeader" class="site-header bg-white">
        <div class="container-page py-3">
            <div class="flex items-center gap-3 justify-between lg:justify-start">

                {{-- Logo (يمين) --}}
                <a href="{{ url('/') }}" class="shrink-0">
                    <img src="{{ asset('images/logo.png') }}"
                         alt="شعار البلدية"
                         class="h-14 w-14 lg:h-16 lg:w-16 object-contain" />
                </a>

                {{-- Desktop Nav --}}
                <nav class="hidden lg:flex flex-1 min-w-0 flex-nowrap items-center justify-center gap-1 whitespace-nowrap overflow-visible text-[13px] font-semibold text-slate-800">
                    @php
                        use App\Models\Menu;

                        $headerMenus = Menu::query()
                            ->where('is_active', true)
                            ->where('location', 'header')
                            ->whereNull('parent_id')
                            ->with('children')
                            ->orderBy('sort_order')
                            ->get();

                        $currentPath = trim(request()->path(), '/');

                        $urlIsActive = function (?string $url) use ($currentPath): bool {
                            if (!$url || $url === '#') return false;

                            $targetPath = trim(parse_url($url, PHP_URL_PATH) ?? '', '/');
                            if ($targetPath === '') return $currentPath === '';

                            return $currentPath === $targetPath || str_starts_with($currentPath, $targetPath . '/');
                        };

                        $menuIsActive = function ($menu) use ($urlIsActive): bool {
                            if ($menu->children?->isNotEmpty()) {
                                foreach ($menu->children as $child) {
                                    $childUrl = method_exists($child, 'resolvedUrl') ? $child->resolvedUrl() : ($child->value ?: '#');
                                    if ($urlIsActive($childUrl)) return true;
                                }
                            }
                            $url = method_exists($menu, 'resolvedUrl') ? $menu->resolvedUrl() : ($menu->value ?: '#');
                            return $urlIsActive($url);
                        };
                    @endphp

                    @forelse($headerMenus as $item)
                        @php
                            $hasChildren = $item->children->isNotEmpty();
                            $url = method_exists($item, 'resolvedUrl') ? $item->resolvedUrl() : ($item->value ?: '#');
                            $isActive = $menuIsActive($item);
                        @endphp

                        @if(!$hasChildren)
                            <a href="{{ $url }}" class="nav-link {{ $isActive ? 'is-active' : '' }}">
                                {{ $item->title }}
                            </a>
                        @else
                            <div class="dropdown {{ $isActive ? 'is-active' : '' }}" data-dropdown>

                                <button type="button"
                                        class="nav-link dropdown-toggle {{ $isActive ? 'is-active' : '' }}"
                                        data-dropdown-toggle
                                        aria-expanded="false">
                                    {{ $item->title }} <span class="nav-caret">▾</span>
                                </button>

                                <div class="dropdown-menu" data-dropdown-menu role="menu" aria-label="{{ $item->title }}">
                                    @foreach($item->children as $child)
                                        @php
                                            $childUrl = method_exists($child, 'resolvedUrl') ? $child->resolvedUrl() : ($child->value ?: '#');
                                            $childActive = $urlIsActive($childUrl);
                                        @endphp
                                        <a href="{{ $childUrl }}" class="dropdown-item {{ $childActive ? 'is-active' : '' }}" role="menuitem">
                                            {{ $child->title }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @empty
                        <span class="text-sm text-slate-500">لا توجد قوائم مُفعلة (لوحة التحكم → القوائم).</span>
                    @endforelse
                </nav>

                {{-- Desktop Search --}}
                <form action="{{ route('search') }}" method="GET" class="hidden lg:flex items-center shrink-0">
                    <div class="flex items-center overflow-hidden rounded-2xl bg-slate-100">
                        <input type="search" name="q" value="{{ request('q') }}" placeholder="ابحث هنا"
                               class="w-32 lg:w-40 xl:w-44 bg-transparent px-3 py-2 text-sm outline-none placeholder:text-slate-500" />
                        <button type="submit"
                                class="inline-flex h-10 w-10 items-center justify-center bg-[var(--accent)] text-slate-900"
                                aria-label="بحث">
                            <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 21l-4.3-4.3"/>
                                <circle cx="11" cy="11" r="7"/>
                            </svg>
                        </button>
                    </div>
                </form>

                {{-- Mobile Menu Button --}}
                <button type="button"
                        class="lg:hidden inline-flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-800 shrink-0"
                        data-mobile-open
                        aria-label="فتح القائمة">
                    <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

            </div>
        </div>

        {{-- Mobile Drawer --}}
        <div class="mobile-drawer" data-mobile-drawer aria-hidden="true">
            <div class="mobile-drawer__backdrop" data-mobile-close></div>

            <aside class="mobile-drawer__panel" role="dialog" aria-modal="true" aria-label="القائمة">
                <div class="p-4">

                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-2">
                            <img src="{{ asset('images/logo.png') }}" alt="" class="h-10 w-10 object-contain" />
                            <div>
                                <div class="text-sm font-extrabold text-slate-900">بلدية البريج</div>
                                <div class="text-xs text-slate-500">القائمة الرئيسية</div>
                            </div>
                        </div>

                        <button type="button"
                                class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-slate-100 text-slate-800"
                                data-mobile-close
                                aria-label="إغلاق">
                            ✕
                        </button>
                    </div>

                    <form action="{{ route('search') }}" method="GET" class="mt-4">
                        <div class="flex items-center overflow-hidden rounded-2xl bg-slate-100">
                            <button type="submit"
                                    class="inline-flex h-10 w-10 items-center justify-center bg-[var(--accent)] text-slate-900"
                                    aria-label="بحث">
                                <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 21l-4.3-4.3"/>
                                    <circle cx="11" cy="11" r="7"/>
                                </svg>
                            </button>
                            <input type="search" name="q" value="{{ request('q') }}" placeholder="ابحث هنا"
                                   class="w-full bg-transparent px-3 py-2 text-sm outline-none placeholder:text-slate-500" />
                        </div>
                    </form>

                    <div class="mt-4 space-y-2">
                        @foreach($headerMenus as $m)
                            @php
                                $mUrl = method_exists($m, 'resolvedUrl') ? $m->resolvedUrl() : ($m->value ?: '#');
                                $mActive = $menuIsActive($m);
                                $hasKids = $m->children->isNotEmpty();
                            @endphp

                            @if(!$hasKids)
                                <a href="{{ $mUrl }}"
                                   class="mobile-link {{ $mActive ? 'text-[var(--primary)] font-extrabold' : '' }}">
                                    {{ $m->title }}
                                </a>
                            @else
                                <div class="mobile-acc {{ $mActive ? 'is-open' : '' }}" data-mobile-acc>
                                    <button type="button"
                                            class="mobile-acc__btn"
                                            data-mobile-acc-btn
                                            aria-expanded="{{ $mActive ? 'true' : 'false' }}">
                                        <span class="{{ $mActive ? 'text-[var(--primary)]' : '' }}">{{ $m->title }}</span>
                                        <span class="mobile-acc__caret">▾</span>
                                    </button>

                                    <div class="mobile-acc__panel" data-mobile-acc-panel>
                                        @foreach($m->children as $c)
                                            @php
                                                $cUrl = method_exists($c, 'resolvedUrl') ? $c->resolvedUrl() : ($c->value ?: '#');
                                                $cActive = $urlIsActive($cUrl);
                                            @endphp

                                            <a href="{{ $cUrl }}" class="mobile-sublink {{ $cActive ? 'text-[var(--primary)]' : '' }}">
                                                {{ $c->title }}
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>

                </div>
            </aside>
        </div>

    </header>

    {{-- Ticker data --}}
    @php
        $tickerItems = \App\Models\TickerItem::query()
            ->orderBy('sort_order')
            ->get(['text','url','open_in_new_tab','is_active']);
        $items = $tickerItems ?? collect();
    @endphp

    {{-- Ticker --}}
    <div class="bg-slate-200/70">
        <div class="container-page overflow-hidden py-2">
            <div class="ticker">
                <div class="ticker__track">
                    @forelse($items as $item)
                        <div class="ticker__item">
                            <img src="{{ asset('images/logo.png') }}" alt="" class="h-6 w-6 object-contain" />
                            @if(!empty($item->url))
                                <a href="{{ $item->url }}" class="hover:underline"
                                   @if($item->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif>
                                    <span>{{ $item->text }}</span>
                                </a>
                            @else
                                <span>{{ $item->text }}</span>
                            @endif
                        </div>
                    @empty
                        <div class="ticker__item">
                            <img src="{{ asset('images/logo.png') }}" alt="" class="h-6 w-6 object-contain" />
                            <span>لا توجد أخبار في الشريط حالياً</span>
                        </div>
                    @endforelse
                </div>

                <div class="ticker__track" aria-hidden="true">
                    @forelse($items as $item)
                        <div class="ticker__item">
                            <img src="{{ asset('images/logo.png') }}" alt="" class="h-6 w-6 object-contain" />
                            @if(!empty($item->url))
                                <a href="{{ $item->url }}" class="hover:underline"
                                   @if($item->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif>
                                    <span>{{ $item->text }}</span>
                                </a>
                            @else
                                <span>{{ $item->text }}</span>
                            @endif
                        </div>
                    @empty
                        <div class="ticker__item">
                            <img src="{{ asset('images/logo.png') }}" alt="" class="h-6 w-6 object-contain" />
                            <span>لا توجد أخبار في الشريط حالياً</span>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <main id="content">
        @yield('content')
    </main>

@php
  $footer = \App\Models\Footer::singleton();

  $footerLinks1 = \App\Models\Footer::normalizeLinks($footer?->links_1);
  $footerLinks2 = \App\Models\Footer::normalizeLinks($footer?->links_2);

  $footerSocial = \App\Models\Footer::normalizeLinks($footer?->social_links);
@endphp

<footer dir="rtl" class="mt-10 bg-[var(--primary)] text-white">
  <div class="container-page py-12">

    <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-12 lg:gap-0">
      <div class="lg:col-span-4 lg:border-l lg:border-white/20 lg:px-8">
        <h3 class="footer-title">{{ $footer->about_title }}</h3>
        <p class="mt-4 text-sm leading-6 text-white/90 max-w-none">
          {!! nl2br(e($footer->about_text)) !!}
        </p>

        <div class="mt-6 flex items-center gap-3">

          @foreach($footerSocial as $s)
            @php
              $url   = $s['url']   ?? '#';
              $icon  = $s['icon']  ?? 'fa-solid fa-link';
              $label = $s['label'] ?? 'social';
            @endphp

            <a href="{{ $url }}"
               class="social-btn"
               aria-label="{{ $label }}"
               target="_blank"
               rel="noopener noreferrer">
              <span class="sr-only">{{ $label }}</span>
              <i class="{{ $icon }}"></i>
            </a>
          @endforeach

          @if(count($footerSocial) === 0)
            @if($footer->facebook)
              <a href="{{ $footer->facebook }}" class="social-btn" aria-label="Facebook" target="_blank" rel="noopener noreferrer">
                <span class="sr-only">facebook</span><i class="fa-brands fa-facebook"></i>
              </a>
            @endif
            @if($footer->youtube)
              <a href="{{ $footer->youtube }}" class="social-btn" aria-label="youtube" target="_blank" rel="noopener noreferrer">
                <span class="sr-only">youtube</span><i class="fa-brands fa-youtube"></i>
              </a>
            @endif
            @if($footer->instagram)
              <a href="{{ $footer->instagram }}" class="social-btn" aria-label="Instagram" target="_blank" rel="noopener noreferrer">
                <span class="sr-only">instagram</span><i class="fa-brands fa-instagram"></i>
              </a>
            @endif
          @endif

        </div>
      </div>

      {{-- روابط مهمة --}}
      <div class="lg:col-span-2 lg:border-l lg:border-white/20 lg:px-8">
        <h3 class="footer-title">{{ $footer->links_1_title }}</h3>

        <ul class="mt-4 space-y-3 text-sm text-white/90">
          @foreach($footerLinks1 as $item)
            @php $url = \App\Models\Footer::resolveFooterLink($item); @endphp
            <li>
              <a class="footer-link font-semibold" href="{{ $url }}">
                {{ $item['title'] ?? '' }}
              </a>
            </li>
          @endforeach
        </ul>
      </div>

      {{-- صفحات تعريفية --}}
      <div class="lg:col-span-2 lg:border-l lg:border-white/20 lg:px-8">
        <h3 class="footer-title">{{ $footer->links_2_title }}</h3>

        <ul class="mt-4 space-y-3 text-sm text-white/90">
          @foreach($footerLinks2 as $item)
            @php $url = \App\Models\Footer::resolveFooterLink($item); @endphp
            <li>
              <a class="footer-link font-semibold" href="{{ $url }}">
                {{ $item['title'] ?? '' }}
              </a>
            </li>
          @endforeach
        </ul>
      </div>

      {{-- تواصل معنا (أعرض) --}}
      <div class="lg:col-span-4 lg:px-8">
        <h3 class="footer-title">{{ $footer->contact_title }}</h3>

        <ul class="mt-4 space-y-4 text-sm text-white/90">
          @if($footer->address)
            <li class="flex items-start gap-3">
              <span class="mt-0.5 inline-flex h-6 w-6 items-center justify-center rounded-lg bg-white/10">
                <i class="fa-solid fa-location-dot text-xs"></i>
              </span>
              <span>{{ $footer->address }}</span>
            </li>
          @endif

          @if($footer->phone)
            <li class="flex items-start gap-3">
              <span class="mt-0.5 inline-flex h-6 w-6 items-center justify-center rounded-lg bg-white/10">
                <i class="fa-solid fa-phone text-xs"></i>
              </span>
              <span>{{ $footer->phone }}</span>
            </li>
          @endif

          @if($footer->email)
            <li class="flex items-start gap-3">
              <span class="mt-0.5 inline-flex h-6 w-6 items-center justify-center rounded-lg bg-white/10">
                <i class="fa-solid fa-envelope text-xs"></i>
              </span>
              <span>{{ $footer->email }}</span>
            </li>
          @endif
        </ul>
      </div>

    </div>
  </div>

  <div class="border-t border-white/15 py-4">
    <div class="container-page text-center text-xs text-white/80">
      {{ $footer->copyright }}
    </div>
  </div>

  <button type="button" id="backToTop" class="back-to-top" aria-label="العودة للأعلى">↑</button>
</footer>
    {{-- ضبط padding-top حسب ارتفاع الهيدر --}}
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

   <script>
(function () {
  const SELECTORS = {
    drawer: '[data-mobile-drawer]',
    open: '[data-mobile-open]',
    close: '[data-mobile-close]',
    acc: '[data-mobile-acc]',
    accBtn: '[data-mobile-acc-btn]',
  };

  function lockScroll(lock) {
    document.documentElement.classList.toggle('overflow-hidden', lock);
    document.body.classList.toggle('overflow-hidden', lock);
  }

  function getDrawer() {
    return document.querySelector(SELECTORS.drawer);
  }

  function openDrawer() {
    const drawer = getDrawer();
    if (!drawer) return;

    drawer.classList.add('is-open');
    drawer.setAttribute('aria-hidden', 'false');
    document.body.classList.add('mobile-menu-open');
    lockScroll(true);
  }

  function closeDrawer() {
    const drawer = getDrawer();
    if (!drawer) return;

    drawer.classList.remove('is-open');
    drawer.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('mobile-menu-open');
    lockScroll(false);
  }

  document.addEventListener('click', function (e) {
    const openBtn = e.target.closest(SELECTORS.open);
    if (openBtn) {
      e.preventDefault();
      openDrawer();
      return;
    }

    const closeBtn = e.target.closest(SELECTORS.close);
    if (closeBtn) {
      e.preventDefault();
      closeDrawer();
      return;
    }

    const accBtn = e.target.closest(SELECTORS.accBtn);
    if (accBtn) {
      e.preventDefault();
      e.stopPropagation();

      const acc = accBtn.closest(SELECTORS.acc);
      if (!acc) return;

      const willOpen = !acc.classList.contains('is-open');

      const drawer = getDrawer();
      if (drawer) {
        drawer.querySelectorAll(`${SELECTORS.acc}.is-open`).forEach((openAcc) => {
          if (openAcc !== acc) {
            openAcc.classList.remove('is-open');
            const b = openAcc.querySelector(SELECTORS.accBtn);
            if (b) b.setAttribute('aria-expanded', 'false');
          }
        });
      }

      acc.classList.toggle('is-open', willOpen);
      accBtn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
      return;
    }
  }, true);

  // ESC
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeDrawer();
  });

  document.addEventListener('click', function (e) {
    const drawer = getDrawer();
    if (!drawer || !drawer.classList.contains('is-open')) return;

    const backdrop = e.target.closest('.mobile-drawer__backdrop');
    if (backdrop) {
      e.preventDefault();
      closeDrawer();
    }
  }, true);

})();
</script>
<script>
document.addEventListener('keydown', function(e){
  const input = e.target.closest('input[type="search"]');
  if (!input) return;
  if (e.key === 'Enter') {
    const form = input.closest('form');
    if (form) form.submit();
  }
}, true);
</script>
</body>
</html>
