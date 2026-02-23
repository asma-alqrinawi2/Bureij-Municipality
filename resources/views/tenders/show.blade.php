@extends('layouts.app')

@section('title', $tender->title)

@section('content')

<section class="bg-white" dir="rtl">
  <div class="container-page py-6">
    <div class="breadcrumbs">
      <a href="{{ url('/') }}">الرئيسية</a>
      <span>/</span>
      <a href="{{ route('tenders.index') }}">العطاءات</a>
      <span>/</span>
      <span>{{ $tender->title }}</span>
    </div>
  </div>
</section>

<section class="tnd-show" dir="rtl">
  <div class="container-page">
    <div class="tnd-show-card">
      <div class="tnd-show-top">
        <h1 class="tnd-show-title">{{ $tender->title }}</h1>
        <div class="tnd-show-badges">
          <span class="tnd-badge">{{ $tender->status_badge }}</span>
          @if($tender->tender_number)
            <span class="tnd-pill">رقم العطاء: {{ $tender->tender_number }}</span>
          @endif
        </div>
      </div>

      <div class="tnd-info">
        <div class="tnd-info-row"><span>آخر موعد للتسليم:</span><b>{{ $tender->submission_deadline?->format('Y-m-d H:i') ?? '—' }}</b></div>
        <div class="tnd-info-row"><span>موعد فتح المظاريف:</span><b>{{ $tender->opening_at?->format('Y-m-d H:i') ?? '—' }}</b></div>
        <div class="tnd-info-row"><span>مكان التسليم:</span><b>{{ $tender->submission_location ?? '—' }}</b></div>
        <div class="tnd-info-row"><span>مكان الفتح:</span><b>{{ $tender->opening_location ?? '—' }}</b></div>
        <div class="tnd-info-row"><span>سعر الكراسة:</span><b>{{ $tender->document_fee_text ?? '—' }}</b></div>
        <div class="tnd-info-row"><span>الكفالة/الضمان:</span><b>{{ $tender->bid_bond_text ?? '—' }}</b></div>
      </div>

      @if(!empty($tender->content))
        <h2 class="tnd-sec">نص العطاء</h2>
        <div class="tnd-text">{!! nl2br(e($tender->content)) !!}</div>
      @endif

      <h2 class="tnd-sec mt-24">الملفات</h2>
      <div class="tnd-files">
        @if($tender->announcement_file_url)
          <a class="tnd-file" href="{{ $tender->announcement_file_url }}" target="_blank" rel="noopener">📄 تحميل إعلان العطاء</a>
        @endif
        @if($tender->tender_document_file_url)
          <a class="tnd-file" href="{{ $tender->tender_document_file_url }}" target="_blank" rel="noopener">📘 تحميل كراسة الشروط</a>
        @endif
        @foreach($tender->attachments_urls as $i => $url)
          <a class="tnd-file" href="{{ $url }}" target="_blank" rel="noopener">📎 مرفق إضافي {{ $i + 1 }}</a>
        @endforeach

        @if(!$tender->announcement_file_url && !$tender->tender_document_file_url && empty($tender->attachments_urls))
          <div class="empty-box">لا توجد ملفات مرفقة.</div>
        @endif
      </div>

      @if(!empty($tender->external_url))
        <div class="mt-24">
          <a href="{{ $tender->external_url }}" target="_blank" rel="noopener" class="btn-accent">زيارة الرابط</a>
        </div>
      @endif

      <div class="mt-24">
        <a href="{{ route('tenders.index') }}" class="btn-back">← الرجوع إلى العطاءات</a>
      </div>
    </div>
  </div>
</section>

@endsection
