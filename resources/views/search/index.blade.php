@extends('layouts.app')

@section('title', 'نتائج البحث')

@section('content')
<section class="bg-white">
  <div class="container-page py-8" dir="rtl">

    <h1 class="text-2xl font-bold text-slate-900">نتائج البحث</h1>
    <p class="mt-2 text-sm text-slate-600">
      كلمة البحث:
      <span class="font-semibold">{{ $q }}</span>
    </p>

    @if(mb_strlen($q) < 2)
      <div class="mt-6 rounded-lg bg-amber-50 p-4 text-amber-800 text-sm">
        اكتب حرفين على الأقل لعرض النتائج.
      </div>
    @else

      <div class="mt-6 space-y-3">
        @forelse($results as $r)
          <a href="{{ $r['url'] }}"
             class="block rounded-xl border border-slate-200 bg-white p-4 hover:bg-slate-50">
            <div class="text-sm text-slate-500">{{ $r['type'] }}</div>
            <div class="mt-1 font-semibold text-slate-900">{{ $r['title'] }}</div>
          </a>
        @empty
          <div class="rounded-lg bg-slate-50 p-4 text-slate-600 text-sm">
            لا توجد نتائج.
          </div>
        @endforelse
      </div>

      <div class="mt-6">
        {{ $results->links() }}
      </div>

    @endif
  </div>
</section>
@endsection
