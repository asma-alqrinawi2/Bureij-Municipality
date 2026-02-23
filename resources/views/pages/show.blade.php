@extends('layouts.app')

@section('title', $page->title)

@section('content')

<section
  class="info-hero"
  dir="rtl"
  @if($page->hero_image_url)
    style="background-image: url('{{ $page->hero_image_url }}');"
  @endif
>
  <div class="info-hero-overlay"></div>

  <div class="container-page info-hero-inner">
    <h1 class="info-hero-title">{{ $page->title }}</h1>

    @if($page->subtitle)
      <p class="info-hero-sub">{{ $page->subtitle }}</p>
    @endif
  </div>
</section>

<section class="info-body" dir="rtl">
  <div class="container-page info-layout">

    {{-- الفهرس --}}
    <aside class="info-toc">
      <div class="info-toc-card">
        <div class="info-toc-title">فهرس الصفحة</div>

        <ul class="info-toc-list">
          @php $sections = is_array($page->sections) ? $page->sections : []; @endphp

          @foreach($sections as $i => $s)
            @if(($s['in_toc'] ?? true) && !empty($s['title']))
              <li>
                <a class="info-toc-link" href="#sec-{{ $i + 1 }}">
                  {{ $s['title'] }}
                </a>
              </li>
            @endif
          @endforeach
        </ul>
      </div>
    </aside>

    {{-- المحتوى --}}
    <main class="info-content">
      @php $sections = is_array($page->sections) ? $page->sections : []; @endphp

      @foreach($sections as $i => $s)
        <article class="info-section" id="sec-{{ $i + 1 }}">
          <h2 class="info-section-title">{{ $s['title'] ?? '' }}</h2>

          @if(!empty($s['image']))
            <div class="info-section-img">
              <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($s['image']) }}"
                   alt="{{ $s['title'] ?? '' }}">
            </div>
          @endif

          <div class="info-section-text">
            {!! nl2br(e($s['content'] ?? '')) !!}
          </div>
        </article>
      @endforeach
    </main>

  </div>
</section>

@endsection
