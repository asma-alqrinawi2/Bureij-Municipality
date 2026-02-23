@extends('layouts.app')

@section('title', $project->title)

@section('content')

{{-- BREADCRUMB --}}
<section class="bg-white" dir="rtl">
  <div class="container-page py-6">
    <div class="breadcrumbs">
      <a href="{{ url('/') }}">الرئيسية</a>
      <span>/</span>
      <a href="{{ route('projects.index') }}">المشاريع</a>
      <span>/</span>
      <span>{{ $project->title }}</span>
    </div>
  </div>
</section>

{{-- HERO IMAGE --}}
<section class="project-hero" dir="rtl">
  <img src="{{ $project->image_url }}" alt="{{ $project->title }}" class="project-hero-img">
  <div class="project-hero-overlay"></div>
  <div class="project-hero-inner container-page">
    <h1 class="project-hero-title">{{ $project->title }}</h1>
  </div>
</section>

<section class="project-details" dir="rtl">
  <div class="container-page">
    <div class="project-details-grid">

      {{-- INFO CARD (مثل الصورة الثانية) --}}
   <aside class="project-info-card">
  <div class="info-row">
    <div class="info-head">
      <span class="info-ico">🏛️</span>
      <span class="info-label">التمويل من:</span>
    </div>
    <div class="info-value">
      @if($project->funding_source)
        <span class="info-badge">{{ $project->funding_source }}</span>
      @else
        —
      @endif
    </div>
  </div>

  <div class="info-sep"></div>

  <div class="info-row">
    <div class="info-head">
      <span class="info-ico">💰</span>
      <span class="info-label">ميزانية المشروع:</span>
    </div>
    <div class="info-value strong">
      {{ $project->budget_display ?? '—' }}
    </div>
  </div>

  <div class="info-sep"></div>

  <div class="info-row">
    <div class="info-head">
      <span class="info-ico">📅</span>
      <span class="info-label">تاريخ البدء:</span>
    </div>
    <div class="info-value">
      {{ $project->start_date ? $project->start_date->format('Y-m-d') : '—' }}
    </div>
  </div>

  <div class="info-sep"></div>

  <div class="info-row">
    <div class="info-head">
      <span class="info-ico">📅</span>
      <span class="info-label">تاريخ الانتهاء:</span>
    </div>
    <div class="info-value">
      {{ $project->end_date ? $project->end_date->format('Y-m-d') : '—' }}
    </div>
  </div>
</aside>



      {{-- CONTENT --}}
      <main class="project-content-card">

        <h2 class="project-section-title">وصف المشروع:</h2>
        <div class="project-text">
          {!! nl2br(e($project->description ?? '')) !!}
        </div>

        @if(!empty($project->goals_list) && count($project->goals_list))
          <h2 class="project-section-title mt-24">أهداف المشروع:</h2>
          <ol class="project-goals">
            @foreach($project->goals_list as $goal)
              <li>{{ $goal }}</li>
            @endforeach
          </ol>
        @endif

        @php $gallery = $project->gallery_urls ?? []; @endphp
        @if(count($gallery))
          <h2 class="project-section-title mt-24">صور المشروع:</h2>

          <div class="project-gallery" dir="ltr">
            <div id="projectGalleryTrack" class="gallery-track">
              @foreach($gallery as $url)
                <div class="gallery-item">
                  <img src="{{ $url }}" alt="صورة مشروع" loading="lazy">
                </div>
              @endforeach
            </div>

            <button type="button" class="gallery-nav prev" data-nav="prev">‹</button>
            <button type="button" class="gallery-nav next" data-nav="next">›</button>
          </div>

          <script>
            document.addEventListener('click', function (e) {
              const btn = e.target.closest('.gallery-nav');
              if (!btn) return;

              const track = document.getElementById('projectGalleryTrack');
              if (!track) return;

              const step = Math.max(320, Math.floor(track.clientWidth * 0.9));
              const dir = btn.getAttribute('data-nav');

              track.scrollBy({ left: dir === 'next' ? step : -step, behavior: 'smooth' });
            });
          </script>
        @endif

        <div class="mt-24">
<a href="{{ route('projects.index') }}" class="btn-back">← الرجوع إلى المشاريع</a>
        </div>

      </main>

    </div>
  </div>
</section>

@endsection
