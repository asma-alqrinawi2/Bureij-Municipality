@extends('layouts.app')

@section('title', $service->name . ' - ' . $category->name)

@section('content')
<section class="bg-white" dir="rtl">
  <div class="container-page py-8">
    <div class="flex items-center gap-2 text-sm text-slate-500">
      <a href="{{ url('/') }}" class="hover:underline">الرئيسية</a>
      <span>/</span>
      <a href="{{ route('services.index') }}" class="hover:underline">خدمات البلدية</a>
      <span>/</span>
      <a href="{{ route('services.category', $category->slug) }}" class="hover:underline">{{ $category->name }}</a>
      <span>/</span>
      <span class="text-slate-700">{{ $service->name }}</span>
    </div>

    <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
      <h1 class="text-2xl font-extrabold text-slate-900">{{ $service->name }}</h1>

      <a href="{{ route('services.category', $category->slug) }}" class="btn-accent">
        رجوع للخدمات
      </a>
    </div>

    @if(!empty($service->description))
      <p class="mt-3 text-sm leading-7 text-slate-600">
        {{ $service->description }}
      </p>
    @endif
  </div>
</section>

<section class="bg-slate-50" dir="rtl">
  <div class="container-page py-10">

    <div class="grid gap-6 lg:grid-cols-12">
      {{-- بطاقة بيانات الخدمة --}}
      <aside class="lg:col-span-4">
        <div class="rounded-2xl bg-white p-5 ring-1 ring-slate-200 shadow-soft">
          <div class="space-y-3 text-sm">
            <div class="flex items-center justify-between">
              <span class="text-slate-500">مدة التنفيذ</span>
              <span class="font-semibold text-slate-900">{{ (int)($service->work_days ?? 0) }} يوم</span>
            </div>

            <div class="flex items-center justify-between">
              <span class="text-slate-500">رسوم الخدمة</span>
              <span class="font-semibold text-slate-900">{{ $service->service_fees ?? 0 }}</span>
            </div>

            <div class="flex items-center justify-between">
              <span class="text-slate-500">الحالة</span>

              @php
                $statusLabel = match ($service->status) {
                    'enabled'  => 'مفعل',
                    'disabled' => 'غير مفعل',
                    default    => $service->status ?? '-',
                };

                $statusColor = match ($service->status) {
                    'enabled'  => 'bg-emerald-100 text-emerald-700 ring-emerald-200',
                    'disabled' => 'bg-red-100 text-red-700 ring-red-200',
                    default    => 'bg-slate-100 text-slate-700 ring-slate-200',
                };
              @endphp

              <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold ring-1 {{ $statusColor }}">
                {{ $statusLabel }}
              </span>
            </div>

            {{-- زر اطلب الخدمة) --}}
            <div class="pt-3">
              <a href="https://citizens.burije.com/login"
                 target="_blank"
                 rel="noopener noreferrer"
                 class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-yellow-400 px-4 py-3 text-sm font-extrabold text-slate-900 ring-1 ring-yellow-300 transition hover:bg-yellow-500 hover:ring-yellow-400">
                اطلب الخدمة
              </a>

              <div class="mt-2 text-[12px] text-slate-500 leading-5">
                سيتم تحويلك إلى بوابة المواطنين لتقديم الطلب.
              </div>
            </div>

          </div>
        </div>
      </aside>

      {{-- محتوى التفاصيل --}}
      <div class="lg:col-span-8">
        <div class="rounded-2xl bg-white p-6 ring-1 ring-slate-200 shadow-soft">
          <h2 class="text-base font-extrabold text-slate-900">تفاصيل الخدمة</h2>

          @if(!empty($service->details))
            <div class="prose prose-slate mt-4 max-w-none leading-8">
              {!! $service->details !!}
            </div>
          @else
            <div class="mt-4 text-sm text-slate-600">
              لا توجد تفاصيل إضافية لهذه الخدمة حالياً.
            </div>
          @endif

          @if(!empty($service->additional_data_form))
            <hr class="my-6" />
            <h3 class="text-base font-extrabold text-slate-900">بيانات إضافية</h3>
            <div class="prose prose-slate mt-4 max-w-none leading-8">
              {!! $service->additional_data_form !!}
            </div>
          @endif

          <hr class="my-6" />
          @php
            $items = ($service->pathSteps ?? collect())->sortBy('step_no')->values();

            $steps = $items->map(function ($s) {
              $place = $s->jobPlace?->name ?? $s->job_place_name ?? null;
              $place = $place ? trim($place) : null;

              $title = isset($s->name) && trim((string)$s->name) !== '' ? trim((string)$s->name) : null;

              return [
                'no'    => (int)($s->step_no ?? 0),
                'place' => $place,
                'title' => $title,
              ];
            })->filter(fn ($x) => ! empty($x['place']))->values();

            $arrowLine = $steps->pluck('place')->implode(' ← ');
          @endphp

          <div class="flex items-center justify-between gap-3">
            <h3 class="text-base font-extrabold text-slate-900">مسار الخدمة</h3>

            @if($steps->isNotEmpty())
              <span class="hidden sm:inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs text-slate-700 ring-1 ring-slate-200">
                {{ $steps->count() }} خطوة
              </span>
            @endif
          </div>

          @if($steps->isEmpty())
            <div class="mt-4 rounded-xl bg-slate-50 p-4 text-sm text-slate-600 ring-1 ring-slate-200">
              لا يوجد مسار لهذه الخدمة حالياً.
            </div>
          @else
            <div class="mt-4 rounded-2xl bg-white p-5 ring-1 ring-slate-200 shadow-soft">

              <div class="relative overflow-x-auto">
                <div class="min-w-max px-2 py-3">
                  <ol class="flex items-stretch gap-7">
                    @foreach($steps as $i => $s)
                      <li class="relative flex items-start gap-3 shrink-0">
                        {{-- خط الربط --}}
                        @if(!$loop->first)
                          <span class="absolute -right-7 top-6 h-1 w-7 rounded-full bg-slate-200"></span>
                        @endif

                        {{-- دائرة الرقم --}}
                        <div class="mt-1 flex h-11 w-11 items-center justify-center rounded-full bg-[var(--accent)] text-slate-900 text-sm font-extrabold shadow ring-1 ring-black/5">
                          {{ $s['no'] > 0 ? $s['no'] : ($i + 1) }}
                        </div>

                        {{-- النص --}}
                        <div class="min-w-[200px]">
                          <div class="text-sm font-extrabold text-slate-900 leading-6">
                            {{ $s['place'] }}
                          </div>

                          @if(!empty($s['title']))
                            <div class="mt-1 text-xs text-slate-600 leading-5">
                              {{ $s['title'] }}
                            </div>
                          @else
                            <div class="mt-1 text-xs text-slate-400">
                              —
                            </div>
                          @endif
                        </div>
                      </li>
                    @endforeach
                  </ol>
                </div>
              </div>

              {{-- سطر متسلسل --}}
              <div class="mt-4 rounded-xl bg-slate-50 p-4 text-sm text-slate-700 ring-1 ring-slate-200">
                <span class="font-semibold">المسار:</span>
                <span class="mx-2">—</span>
                {{ $arrowLine }}
              </div>

            </div>
          @endif

        </div>
      </div>
    </div>

  </div>
</section>
@endsection
