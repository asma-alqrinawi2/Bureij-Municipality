@extends('layouts.app')
@section('title', $title)

@section('content')
  @include('partials.council-page', [
    'title' => $title,
    'type' => 'neighborhoods',
    'members' => $members,
    'activities' => $activities,
    'about' => 'تعريف مختصر بمجلس الأحياء...',
    'structure' => 'الهيكلية: ممثلي الأحياء/لجان/مهام...'
  ])
@endsection
