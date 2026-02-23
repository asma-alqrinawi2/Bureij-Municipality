@extends('layouts.app')
@section('title', $title)

@section('content')

  @include('partials.council-page', [
  'title' => $title,
  'type' => 'youth',
  'members' => $members,
  'activities' => $activities,
  'about' => $about,
  'structure' => $structure,
])
@endsection
