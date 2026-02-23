@extends('layouts.app')

@section('title', $announcement->title)

@section('content')

<section class="bg-white" dir="rtl">
  <div class="container-page py-6">
    <div class="breadcrumbs">
      <a href="{{ url('/') }}">الرئيسية</a>
      <span>/</span>
      <a href="{{ route('announcements.index') }}">الإعلانات</a>
      <span>/</span>
      <span>{{ $announcement->title }}</span>
    </div>
  </div>
</section>

<section class="ann-show-hero" dir="rtl">
  <img src="{{ $announcement->image_url }}" alt="{{ $announcement->title }}" class="ann-show-img">
  <div class="ann-show-overlay"></div>
  <div class="container-page ann-show-inner">
    <h1 class="ann-show-title">{{ $announcement->title }}</h1>
    <div class="ann-show-meta">
      <span>📅 {{ optional($announcement->published_at)->format('Y-m-d') ?? '—' }}</span>
      <span>🏷️ {{ $announcement->category ?? '—' }}</span>
    </div>
  </div>
</section>

<section class="ann-show-body" dir="rtl">
  <div class="container-page">
    <div class="ann-show-card">
      <h2 class="ann-section-title">نص الإعلان</h2>
      <div class="ann-text">
        {!! nl2br(e($announcement->content ?? '')) !!}
      </div>

      @if(!empty($announcement->attachments_urls) && count($announcement->attachments_urls))
        <h2 class="ann-section-title mt-24">المرفقات</h2>
        <div class="ann-files">
          @foreach($announcement->attachments_urls as $i => $url)
            <a class="ann-file" href="{{ $url }}" target="_blank" rel="noopener">
              📎 تحميل المرفق {{ $i + 1 }}
            </a>
          @endforeach
        </div>
      @endif

      @if(!empty($announcement->external_url))
        <div class="mt-24">
          <a href="{{ $announcement->external_url }}" target="_blank" rel="noopener" class="btn-accent">
            زيارة الرابط
          </a>
        </div>
      @endif

      <div class="mt-24">
        <a href="{{ route('announcements.index') }}" class="btn-back">← الرجوع إلى الإعلانات</a>
      </div>
    </div>
  </div>
</section>

@endsection
