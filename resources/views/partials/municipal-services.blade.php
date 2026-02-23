@php
  $services = [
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
@endphp

<section class="bg-slate-50" dir="rtl">
  <div class="container-page py-10">

    {{-- العنوان + الخط الأصفر مثل الصورة --}}
    <div class="text-center">
      <h2 class="text-2xl font-extrabold text-slate-900">خدمات البلدية</h2>
      <div class="mx-auto mt-3 h-1 w-20 rounded-full bg-amber-400"></div>
    </div>

    <div class="mt-10 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
      @foreach($services as $item)
        <a href="{{ $item['href'] }}"
           class="group block relative rounded-3xl bg-white px-6 pt-10 pb-7 text-center
                  shadow-soft ring-1 ring-slate-200 transition
                  hover:-translate-y-1 hover:shadow-md hover:ring-slate-300
                  focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-300">

          {{-- الأيقونة الدائرية فوق الكرت (floating) --}}
          <div class="absolute left-1/2 -top-6 -translate-x-1/2">
            <div class="h-12 w-12 rounded-full bg-blue-600 text-white flex items-center justify-center shadow-md">
              @switch($item['icon'])
                @case('complaints')
                  <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 15a4 4 0 0 1-4 4H9l-6 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z"/>
                    <path d="M12 8v5"/>
                    <path d="M12 16h.01"/>
                  </svg>
                  @break

                @case('crafts')
                  <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M14 7l3 3"/>
                    <path d="M5 21l7-7"/>
                    <path d="M16 3l5 5-3 3-5-5z"/>
                    <path d="M12 10l2 2"/>
                    <path d="M8 14l2 2"/>
                  </svg>
                  @break

                @case('legal')
                  <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M14 4l6 6"/>
                    <path d="M12 6l6 6"/>
                    <path d="M3 21l9-9"/>
                    <path d="M9 3l3 3-6 6-3-3z"/>
                    <path d="M13 13l3 3"/>
                  </svg>
                  @break

                @case('engineering')
                  <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 2a2 2 0 0 0-2 2c0 .7.36 1.3.9 1.65L6 20h2l1.2-3h5.6L16 20h2L13.1 5.65A2 2 0 0 0 14 4a2 2 0 0 0-2-2z"/>
                    <path d="M9 14h6"/>
                  </svg>
                  @break

                @case('technical')
                  <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 15.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z"/>
                    <path d="M19.4 15a7.9 7.9 0 0 0 .1-2l2-1.2-2-3.4-2.3.7a8 8 0 0 0-1.7-1L15 4h-6l-.5 3.1a8 8 0 0 0-1.7 1l-2.3-.7-2 3.4 2 1.2a7.9 7.9 0 0 0 .1 2l-2 1.2 2 3.4 2.3-.7a8 8 0 0 0 1.7 1L9 20h6l.5-3.1a8 8 0 0 0 1.7-1l2.3.7 2-3.4z"/>
                  </svg>
                  @break

                @case('health')
                  <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 3s-7 1-11 5-5 11-5 11 7-1 11-5 5-11 5-11z"/>
                    <path d="M10 14c2-2 6-4 11-5"/>
                  </svg>
                  @break
              @endswitch
            </div>
          </div>

          <h3 class="text-lg font-extrabold text-slate-900">
            {{ $item['title'] }}
          </h3>

          <p class="mt-2 text-sm leading-7 text-slate-600">
            {{ $item['desc'] }}
          </p>

        </a>
      @endforeach
    </div>

  </div>
</section>
