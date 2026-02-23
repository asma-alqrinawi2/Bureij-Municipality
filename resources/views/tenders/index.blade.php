@extends('layouts.app')

@section('title', 'العطاءات')

@section('content')

<section class="tnd-hero" dir="rtl">
  <div class="container-page">
    <h1 class="tnd-hero-title">العطاءات</h1>
    <p class="tnd-hero-subtitle">استعراض عطاءات البلدية والملفات المرتبطة بها.</p>
  </div>
</section>

<section class="tnd-filters-wrap" dir="rtl">
  <div class="container-page">
    <form action="{{ route('tenders.index') }}" method="GET" class="tnd-filters">
      <div class="tnd-search">
        <input type="text" name="q" value="{{ request('q') }}" class="tnd-input" placeholder="ابحث بعنوان العطاء">
        <button type="submit" class="tnd-search-btn" aria-label="بحث">🔍</button>
      </div>

      <div class="tnd-row">
        <select name="category" class="tnd-select">
          <option value="">التصنيف</option>
          @foreach(($categories ?? collect()) as $c)
            <option value="{{ $c }}" @selected(request('category') == $c)>{{ $c }}</option>
          @endforeach
        </select>

        <select name="status" class="tnd-select">
          <option value="">الحالة</option>
          @foreach(($statuses ?? collect()) as $s)
            <option value="{{ $s }}" @selected(request('status') == $s)>{{ $s }}</option>
          @endforeach
        </select>

        <select name="year" class="tnd-select">
          <option value="">السنة</option>
          @foreach(($years ?? collect()) as $y)
            <option value="{{ $y }}" @selected((string)request('year') === (string)$y)>{{ $y }}</option>
          @endforeach
        </select>
      </div>

      <div class="tnd-actions tnd-actions-center">
        <button type="submit" class="btn-accent">تطبيق</button>
      </div>
    </form>
  </div>
</section>

<section class="tnd-list" dir="rtl">
  <div class="container-page">
    <div class="tnd-grid">
      @forelse($tenders as $t)
        <article class="tnd-card">
          <div class="tnd-card-head">
            <div class="tnd-badge">{{ $t->status_badge }}</div>
            <div class="tnd-number">{{ $t->tender_number ? 'رقم: '.$t->tender_number : '' }}</div>
          </div>

          <h3 class="tnd-title">{{ $t->title }}</h3>

          <div class="tnd-meta">
            <span>📅 آخر موعد: {{ $t->submission_deadline ? $t->submission_deadline->format('Y-m-d H:i') : '—' }}</span>
            <span>🏷️ {{ $t->category ?? '—' }}</span>
          </div>

          <p class="tnd-desc">
            {{ $t->summary ?: \Illuminate\Support\Str::limit(strip_tags($t->content ?? ''), 120) }}
          </p>

          <a href="{{ route('tenders.show', $t->slug) }}" class="btn-accent tnd-btn">تفاصيل العطاء</a>
        </article>
      @empty
        <div class="empty-box">لا توجد عطاءات حالياً.</div>
      @endforelse
    </div>

    {{-- Pagination مخصص --}}
    @if($tenders instanceof \Illuminate\Pagination\LengthAwarePaginator && $tenders->hasPages())
      <nav class="pager" dir="rtl" aria-label="Pagination">
        <a class="pager-btn {{ $tenders->onFirstPage() ? 'is-disabled' : '' }}"
           href="{{ $tenders->previousPageUrl() ?? '#' }}">السابق</a>

        <div class="pager-pages">
          @php
            $start = max(1, $tenders->currentPage() - 2);
            $end   = min($tenders->lastPage(), $tenders->currentPage() + 2);
          @endphp

          @if($start > 1)
            <a class="pager-page" href="{{ $tenders->url(1) }}">1</a>
            @if($start > 2) <span class="pager-dots">…</span> @endif
          @endif

          @for($p = $start; $p <= $end; $p++)
            <a class="pager-page {{ $p === $tenders->currentPage() ? 'is-active' : '' }}"
               href="{{ $tenders->url($p) }}">{{ $p }}</a>
          @endfor

          @if($end < $tenders->lastPage())
            @if($end < $tenders->lastPage() - 1) <span class="pager-dots">…</span> @endif
            <a class="pager-page" href="{{ $tenders->url($tenders->lastPage()) }}">{{ $tenders->lastPage() }}</a>
          @endif
        </div>

        <a class="pager-btn {{ $tenders->hasMorePages() ? '' : 'is-disabled' }}"
           href="{{ $tenders->nextPageUrl() ?? '#' }}">التالي</a>
      </nav>
    @endif
  </div>
</section>

@endsection
