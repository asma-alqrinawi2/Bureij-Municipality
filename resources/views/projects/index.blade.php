@extends('layouts.app')

@section('title', 'مشاريع البلدية')

@section('content')

{{-- HERO --}}
<section class="projects-hero" dir="rtl">
  <div class="container-page">
    <h1 class="projects-hero-title">مشاريع البلدية</h1>
    <p class="projects-hero-subtitle">
      نستعرض هنا المشاريع التنموية والخدمية التي تعمل البلدية على تنفيذها لخدمة المواطنين.
    </p>
  </div>
</section>

{{-- FILTERS --}}
<section class="projects-filters-wrap" dir="rtl">
  <div class="container-page">
    <form action="{{ route('projects.index') }}" method="GET" class="projects-filters">
      <div class="filters-search">
        <input
          type="text"
          name="q"
          value="{{ request('q') }}"
          class="filters-input"
          placeholder="ابحث باسم المشروع"
        />

        <button type="submit" class="filters-search-btn" aria-label="بحث">
          🔍
        </button>
      </div>

      <div class="filters-row">
        <select name="type" class="filters-select">
          <option value="">نوع المشروع</option>
          @foreach(($types ?? collect()) as $t)
            <option value="{{ $t }}" @selected(request('type') == $t)>{{ $t }}</option>
          @endforeach
        </select>

        <select name="status" class="filters-select">
          <option value="">حالة المشروع</option>
          @foreach(($statuses ?? collect()) as $s)
            <option value="{{ $s }}" @selected(request('status') == $s)>{{ $s }}</option>
          @endforeach
        </select>

        <select name="year" class="filters-select">
          <option value="">السنة</option>
          @foreach(($years ?? collect()) as $y)
            <option value="{{ $y }}" @selected((string)request('year') === (string)$y)>{{ $y }}</option>
          @endforeach
        </select>

        <select name="area" class="filters-select">
          <option value="">الحي / المنطقة</option>
          @foreach(($areas ?? collect()) as $a)
            <option value="{{ $a }}" @selected(request('area') == $a)>{{ $a }}</option>
          @endforeach
        </select>
      </div>

     <div class="filters-actions filters-actions-center">
  <button type="submit" class="btn-accent">تطبيق</button>
</div>


    </form>
  </div>
</section>

{{-- LIST --}}
<section class="projects-list" dir="rtl">
  <div class="container-page">
    <div class="projects-grid">
      @forelse($projects as $project)
        <article class="project-showcase-card">
          <img
            src="{{ $project->image_url }}"
            alt="{{ $project->title }}"
            class="project-showcase-img"
            loading="lazy"
          />

          <div class="project-showcase-body">
            <h3 class="project-showcase-title">المشروع: {{ $project->title }}</h3>

            <div class="project-meta">
              <span>📍 {{ $project->neighborhood ?? $project->region ?? '—' }}</span>
              <span>📅 {{ $project->card_date ?? '—' }}</span>
            </div>

            <a href="{{ route('projects.show', $project->slug) }}"
               class="btn-accent mt-6 inline-flex justify-center">
              تفاصيل المشروع
            </a>
          </div>
        </article>
      @empty
        <div class="empty-box">
          لا توجد مشاريع حالياً.
        </div>
      @endforelse
    </div>

    @if($projects instanceof \Illuminate\Pagination\LengthAwarePaginator && $projects->hasPages())
  <nav class="pager" dir="rtl" aria-label="Pagination">
    <a class="pager-btn {{ $projects->onFirstPage() ? 'is-disabled' : '' }}"
       href="{{ $projects->previousPageUrl() ?? '#' }}">
      السابق
    </a>

    <div class="pager-pages">
      @php
        $start = max(1, $projects->currentPage() - 2);
        $end   = min($projects->lastPage(), $projects->currentPage() + 2);
      @endphp

      @if($start > 1)
        <a class="pager-page" href="{{ $projects->url(1) }}">1</a>
        @if($start > 2)
          <span class="pager-dots">…</span>
        @endif
      @endif

      @for($page = $start; $page <= $end; $page++)
        <a class="pager-page {{ $page === $projects->currentPage() ? 'is-active' : '' }}"
           href="{{ $projects->url($page) }}">
          {{ $page }}
        </a>
      @endfor

      @if($end < $projects->lastPage())
        @if($end < $projects->lastPage() - 1)
          <span class="pager-dots">…</span>
        @endif
        <a class="pager-page" href="{{ $projects->url($projects->lastPage()) }}">
          {{ $projects->lastPage() }}
        </a>
      @endif
    </div>

    <a class="pager-btn {{ $projects->hasMorePages() ? '' : 'is-disabled' }}"
       href="{{ $projects->nextPageUrl() ?? '#' }}">
      التالي
    </a>
  </nav>
@endif

  </div>

</section>

@endsection
