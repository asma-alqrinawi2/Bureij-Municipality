@extends('layouts.app')

@section('title', 'إعلانات البلدية')

@section('content')

<section class="ann-hero" dir="rtl">
  <div class="container-page">
    <h1 class="ann-hero-title">إعلانات البلدية</h1>
    <p class="ann-hero-subtitle">إعلانات وبلاغات البلدية للمواطنين.</p>
  </div>
</section>

<section class="ann-filters-wrap" dir="rtl">
  <div class="container-page">
    <form action="{{ route('announcements.index') }}" method="GET" class="ann-filters">

      <div class="ann-search">
        <input type="text" name="q" value="{{ request('q') }}" class="ann-input" placeholder="ابحث بعنوان الإعلان">
        <button type="submit" class="ann-search-btn" aria-label="بحث">🔍</button>
      </div>

      <div class="ann-row">
        <select name="category" class="ann-select">
          <option value="">التصنيف</option>
          @foreach(($categories ?? collect()) as $c)
            <option value="{{ $c }}" @selected(request('category') == $c)>{{ $c }}</option>
          @endforeach
        </select>

        <select name="year" class="ann-select">
          <option value="">السنة</option>
          @foreach(($years ?? collect()) as $y)
            <option value="{{ $y }}" @selected((string)request('year') === (string)$y)>{{ $y }}</option>
          @endforeach
        </select>
      </div>

      <div class="ann-actions ann-actions-center">
        <button type="submit" class="btn-accent">تطبيق</button>
      </div>

    </form>
  </div>
</section>

<section class="ann-list" dir="rtl">
  <div class="container-page">

    <div class="ann-grid">
      @forelse($announcements as $a)
        <article class="ann-card">
          <img src="{{ $a->image_url }}" alt="{{ $a->title }}" class="ann-img" loading="lazy">

          <div class="ann-body">
            <h3 class="ann-title">{{ $a->title }}</h3>

            <div class="ann-meta">
              <span>📅 {{ optional($a->published_at)->format('Y-m-d') ?? '—' }}</span>
              <span>🏷️ {{ $a->category ?? '—' }}</span>
            </div>

            <p class="ann-desc">
              {{ $a->summary ?: \Illuminate\Support\Str::limit(strip_tags($a->content ?? ''), 120) }}
            </p>

            <a href="{{ route('announcements.show', $a->slug) }}" class="btn-accent ann-btn">
              عرض الإعلان
            </a>
          </div>
        </article>
      @empty
        <div class="empty-box">لا توجد إعلانات حالياً.</div>
      @endforelse
    </div>

    {{-- Pagination مخصص مثل مشاريع --}}
    @if($announcements instanceof \Illuminate\Pagination\LengthAwarePaginator && $announcements->hasPages())
      <nav class="pager" dir="rtl" aria-label="Pagination">
        <a class="pager-btn {{ $announcements->onFirstPage() ? 'is-disabled' : '' }}"
           href="{{ $announcements->previousPageUrl() ?? '#' }}">السابق</a>

        <div class="pager-pages">
          @php
            $start = max(1, $announcements->currentPage() - 2);
            $end   = min($announcements->lastPage(), $announcements->currentPage() + 2);
          @endphp

          @if($start > 1)
            <a class="pager-page" href="{{ $announcements->url(1) }}">1</a>
            @if($start > 2) <span class="pager-dots">…</span> @endif
          @endif

          @for($p = $start; $p <= $end; $p++)
            <a class="pager-page {{ $p === $announcements->currentPage() ? 'is-active' : '' }}"
               href="{{ $announcements->url($p) }}">{{ $p }}</a>
          @endfor

          @if($end < $announcements->lastPage())
            @if($end < $announcements->lastPage() - 1) <span class="pager-dots">…</span> @endif
            <a class="pager-page" href="{{ $announcements->url($announcements->lastPage()) }}">
              {{ $announcements->lastPage() }}
            </a>
          @endif
        </div>

        <a class="pager-btn {{ $announcements->hasMorePages() ? '' : 'is-disabled' }}"
           href="{{ $announcements->nextPageUrl() ?? '#' }}">التالي</a>
      </nav>
    @endif

  </div>
</section>
@endsection
