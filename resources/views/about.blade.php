@extends('layouts.app')

@section('title', ($about->page_title ?? 'عن البلدية') . ' | بلدية البريج')

@section('content')

{{-- Breadcrumb + Title --}}
<section class="bg-white">
  <div class="container-page py-6">
    <div class="flex items-center gap-2 text-sm text-slate-500">
      <a href="{{ url('/') }}" class="hover:underline">الرئيسية</a>
      <span>/</span>
      <span class="text-slate-700">{{ $about->page_title ?? 'عن البلدية' }}</span>
    </div>

    <h1 class="mt-3 text-2xl font-bold text-slate-900">{{ $about->page_title ?? 'عن البلدية' }}</h1>
  </div>
</section>

{{-- About Hero --}}
<section class="bg-slate-50">
  <div class="container-page py-8">
    <div class="grid gap-6 lg:grid-cols-12 lg:items-start">

      {{-- Image Card --}}
      <div class="lg:col-span-5">
        <div class="group relative overflow-hidden rounded-2xl bg-slate-200 shadow-sm ring-1 ring-slate-200 transition duration-300">
          <span class="pointer-events-none absolute -left-32 top-0 h-full w-32 rotate-12 bg-blue-500/20 transition-transform duration-700 ease-out group-hover:translate-x-[520px]"></span>

          @php
            $hero = $about->hero_image
              ? \Illuminate\Support\Facades\Storage::url($about->hero_image)
              : asset('images/hero1.jpg');
          @endphp

          <img
            src="{{ $hero }}"
            alt="بلدية البريج"
            class="h-64 w-full object-cover"
          />
        </div>
      </div>

      {{-- Text Card --}}
      <div class="lg:col-span-7">
        <div class="group relative overflow-hidden rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200 transition duration-300 hover:-translate-y-1 hover:shadow-lg">
          <span class="pointer-events-none absolute -left-32 top-0 h-full w-32 rotate-12 bg-blue-500/15 transition-transform duration-700 ease-out group-hover:translate-x-[900px]"></span>

          @if(!empty($about->intro_1))
            <p class="text-sm leading-7 text-slate-700">
              {{ $about->intro_1 }}
            </p>
          @endif

          @if(!empty($about->intro_2))
            <p class="mt-4 text-sm leading-7 text-slate-700">
              {{ $about->intro_2 }}
            </p>
          @endif

          @if(empty($about->intro_1) && empty($about->intro_2))
            <p class="text-sm leading-7 text-slate-600">
              لم يتم إضافة محتوى تعريفي بعد.
            </p>
          @endif
        </div>
      </div>
    </div>

    {{-- Vision / Mission --}}
    <div class="mt-8 grid gap-6 lg:grid-cols-2">

      {{-- Vision --}}
      <div class="group relative overflow-hidden rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200 transition duration-300 hover:-translate-y-1 hover:shadow-lg">
        <span class="pointer-events-none absolute -left-32 top-0 h-full w-32 rotate-12 bg-blue-500/15 transition-transform duration-700 ease-out group-hover:translate-x-[520px]"></span>

        <h2 class="text-lg font-bold text-slate-900 text-center">{{ $about->vision_title ?? 'الرؤية' }}</h2>

        @if(!empty($about->vision_text))
          <p class="mt-4 text-sm leading-7 text-slate-700">
            {{ $about->vision_text }}
          </p>
        @else
          <p class="mt-4 text-sm leading-7 text-slate-600 text-center">
            لم يتم إضافة نص الرؤية بعد.
          </p>
        @endif
      </div>

      {{-- Mission --}}
      <div class="group relative overflow-hidden rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200 transition duration-300 hover:-translate-y-1 hover:shadow-lg">
        <span class="pointer-events-none absolute -left-32 top-0 h-full w-32 rotate-12 bg-blue-500/15 transition-transform duration-700 ease-out group-hover:translate-x-[520px]"></span>

        <h2 class="text-lg font-bold text-slate-900 text-center">{{ $about->mission_title ?? 'الرسالة' }}</h2>

        @if(!empty($about->mission_text))
          <p class="mt-4 text-sm leading-7 text-slate-700">
            {{ $about->mission_text }}
          </p>
        @else
          <p class="mt-4 text-sm leading-7 text-slate-600 text-center">
            لم يتم إضافة نص الرسالة بعد.
          </p>
        @endif
      </div>

    </div>
  </div>
</section>

{{-- Objectives --}}
<section class="bg-white">
  <div class="container-page py-10">
    <h2 class="relative mx-auto w-fit text-xl font-bold text-slate-900
               after:absolute after:-bottom-2 after:left-1/2 after:h-1 after:w-20 after:-translate-x-1/2 after:rounded-full after:bg-yellow-400">
      أهداف البلدية
    </h2>

    @php
      $objectives = is_array($about->objectives ?? null) ? ($about->objectives ?? []) : [];
      $objectives = array_values(array_filter($objectives, fn($it) => !empty($it['text'] ?? '')));
    @endphp

    @if(count($objectives))
      <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($objectives as $idx => $item)
          <div class="group rounded-2xl border border-slate-200 bg-slate-50 p-5 shadow-sm transition
                      duration-300 ease-out hover:-translate-y-1 hover:shadow-lg hover:border-yellow-400 hover:bg-white">
            <div class="flex items-start gap-4">
              <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white text-slate-900 ring-1 ring-slate-200 font-extrabold
                          transition duration-300 ease-out group-hover:bg-yellow-400 group-hover:ring-yellow-400 group-hover:scale-105">
                {{ $idx + 1 }}
              </div>

              <p class="text-sm leading-7 text-slate-700 transition duration-300 group-hover:text-slate-900">
                {{ $item['text'] }}
              </p>
            </div>
          </div>
        @endforeach
      </div>
    @else
      <div class="mt-8 rounded-2xl bg-slate-50 p-6 text-center text-sm text-slate-600 ring-1 ring-slate-200">
        لا توجد أهداف مضافة حالياً.
      </div>
    @endif
  </div>
</section>

{{-- Services Section (from categories like home) --}}
@if(($about->show_services_section ?? true) && ($about->is_active ?? true))

  @php
    $categories = \App\Models\ServiceCategory::query()
      ->where('show_in_website', true)
      ->where('status', 'enabled')
      ->orderBy('sort_order')
      ->orderBy('name')
      ->get();
  @endphp

  @include('partials.home-services-categories')

@endif

{{-- Important Links --}}
<section class="bg-slate-50">
  <div class="container-page py-10">
    <h2 class="relative mx-auto w-fit text-xl font-bold text-slate-900
      after:absolute after:-bottom-2 after:left-1/2 after:h-1 after:w-20 after:-translate-x-1/2 after:rounded-full after:bg-yellow-400">
      روابط مهمة
    </h2>

    @php
      $links = is_array($about->important_links ?? null) ? ($about->important_links ?? []) : [];
      $links = array_values(array_filter($links, function ($it) {
          $t = $it['type'] ?? 'external';
          if (empty($it['title'] ?? '')) return false;
          return $t === 'pdf' ? !empty($it['file'] ?? '') : !empty($it['url'] ?? '');
      }));
    @endphp

    @if(count($links))
      <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($links as $link)
          @php
            $type = $link['type'] ?? 'external';

            if ($type === 'pdf') {
              $href = \Illuminate\Support\Facades\Storage::url($link['file']);
              $target = '_blank';
              $icon = 'pdf';
            } elseif ($type === 'internal') {
              $href = $link['url'] ?? '#';
              $target = null;
              $icon = 'link';
            } else {
              $href = $link['url'] ?? '#';
              $target = '_blank';
              $icon = 'external';
            }
          @endphp

          <a href="{{ $href }}"
             class="soft-link-card group"
             @if($target) target="{{ $target }}" rel="noopener noreferrer" @endif
             @if($type === 'pdf') download @endif>

            <div class="soft-link-card__top">
              <div class="soft-link-card__icon" aria-hidden="true">
                @if($icon === 'pdf')
                  <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M8 3h8l4 4v14H8z"/>
                    <path d="M16 3v5h5"/>
                    <path d="M10 13h4"/>
                    <path d="M10 17h6"/>
                  </svg>
                @elseif($icon === 'link')
                  <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M10 13a5 5 0 0 1 0-7l1-1a5 5 0 0 1 7 7l-1 1"/>
                    <path d="M14 11a5 5 0 0 1 0 7l-1 1a5 5 0 0 1-7-7l1-1"/>
                  </svg>
                @else
                  <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M3 12h18"/>
                    <path d="M12 3a15 15 0 0 1 0 18"/>
                  </svg>
                @endif
              </div>
            </div>

            <div class="soft-link-card__body">
              <div class="soft-link-card__title">{{ $link['title'] }}</div>
            </div>

          </a>
        @endforeach
      </div>
    @else
      <div class="mt-10 rounded-2xl bg-white p-6 text-center text-sm text-slate-600 ring-1 ring-slate-200">
        لا توجد روابط مهمة مضافة حالياً.
      </div>
    @endif

  </div>
</section>

{{-- Contact  --}}
@if(($about->show_contact_section ?? true) && ($about->is_active ?? true))
<section class="bg-white">
  <div class="container-page py-10">
    <h2 class="relative mx-auto w-fit text-xl font-bold text-slate-900
               after:absolute after:-bottom-2 after:left-1/2 after:h-1 after:w-20 after:-translate-x-1/2 after:rounded-full after:bg-yellow-400">
      {{ $about->contact_title ?? 'تواصل معنا' }}
    </h2>

    <p class="mt-6 text-center text-sm text-slate-600">
      نحن هنا للإجابة على جميع استفساراتك.
    </p>

    <div class="mt-8 grid gap-8 lg:grid-cols-2 lg:items-stretch">

      {{-- Image --}}
      <div class="h-full">
        <div class="h-full rounded-2xl border border-slate-200 bg-slate-50 p-6 shadow-sm">
          @php
            $contactImg = !empty($about->contact_image)
              ? \Illuminate\Support\Facades\Storage::url($about->contact_image)
              : asset('images/contact us.png');
          @endphp

          <img src="{{ $contactImg }}" alt="تواصل معنا"
               class="mx-auto h-72 w-full object-contain lg:h-[320px]" />
        </div>
      </div>

      {{-- Info + Social --}}
      <div class="h-full">
        <div class="flex h-full flex-col rounded-2xl border border-slate-200 bg-slate-50 p-5 shadow-sm text-right" dir="rtl">
          <h3 class="text-base font-bold text-slate-900">{{ $about->contact_title ?? 'تواصل معنا' }}</h3>

          <ul class="mt-5 w-full space-y-4 text-sm text-slate-700">

            @if(!empty($about->contact_address))
              <li class="flex w-full">
                <div class="ml-auto flex items-start gap-3">
                  <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[var(--primary)] text-white">
                    <i class="fa-solid fa-location-dot text-xs"></i>
                  </span>
                  <div class="leading-7 text-right">
                    <span class="font-semibold">العنوان:</span>
                    <span> {{ $about->contact_address }}</span>
                  </div>
                </div>
              </li>
            @endif

            @if(!empty($about->contact_phone))
              <li class="flex w-full">
                <div class="ml-auto flex items-start gap-3">
                  <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[var(--primary)] text-white">
                    <i class="fa-solid fa-phone text-xs"></i>
                  </span>
                  <div class="leading-7 text-right">
                    <span class="font-semibold">الهاتف:</span>
                    <span dir="ltr" class="inline-block">{{ $about->contact_phone }}</span>
                  </div>
                </div>
              </li>
            @endif

            @if(!empty($about->contact_email))
              <li class="flex w-full">
                <div class="ml-auto flex items-start gap-3">
                  <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[var(--primary)] text-white">
                    <i class="fa-solid fa-envelope text-xs"></i>
                  </span>
                  <div class="leading-7 text-right">
                    <span class="font-semibold">الإيميل:</span>
                    <span dir="ltr" class="inline-block">{{ $about->contact_email }}</span>
                  </div>
                </div>
              </li>
            @endif

            @if(!empty($about->work_hours))
              <li class="flex w-full">
                <div class="ml-auto flex items-start gap-3">
                  <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[var(--primary)] text-white">
                    <i class="fa-solid fa-clock text-xs"></i>
                  </span>
                  <div class="leading-7 text-right">
                    <span class="font-semibold">أوقات العمل:</span>
                    <span> {{ $about->work_hours }}</span>
                  </div>
                </div>
              </li>
            @endif

            @php
              $social = is_array($about->social_links ?? null) ? ($about->social_links ?? []) : [];
              $social = array_values(array_filter($social, fn($x) => !empty($x['url'] ?? '')));
            @endphp

            @if(count($social))
              <li class="flex w-full pt-2">
                <div class="ml-auto flex items-center gap-3">
                  @foreach($social as $s)
                    @php
                      $platform = strtolower($s['platform'] ?? '');
                      $icon = match(true) {
                        str_contains($platform, 'facebook') => 'fa-facebook-f',
                        str_contains($platform, 'youtube') => 'fa-youtube',
                        str_contains($platform, 'instagram') => 'fa-instagram',
                        default => 'fa-link',
                      };
                    @endphp
                    <a href="{{ $s['url'] }}"
                       target="_blank" rel="noopener noreferrer"
                       class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-[var(--accent)] text-slate-900 shadow-sm"
                       aria-label="{{ $platform ?: 'social' }}">
                      <i class="fa-brands {{ $icon }}"></i>
                    </a>
                  @endforeach
                </div>
              </li>
            @endif

          </ul>
        </div>
      </div>

    </div>
  </div>
</section>
@endif

@endsection
