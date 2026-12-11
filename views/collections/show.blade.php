@extends('layouts.app')

@php
    require_once public_path('themes/SSPM-Larchive-Theme/src/bootstrap.php');
    $browser = (new \SSPM\Theme\ArchivePresentation)->browse($collection->items);
    $hasCover = $collection->cover_image && \Illuminate\Support\Facades\Storage::disk('local')->exists($collection->cover_image);
@endphp

@section('content')
  @include('partials.item-hero', ['title' => $collection->title])

  <div class="container">
    <a href="{{ route('collections.index') }}" class="story-back ps-4 text-grey hover-underline">Back to collections</a>
    @if($hasCover || filled($collection->description))
      <section class="collection-intro" aria-label="About this collection">
        @if($hasCover)
          <img src="{{ route('collections.cover', $collection) }}" class="collection-intro-cover" alt="">
        @endif
        @if(filled($collection->description))
          <div>
            <h2 class="fs-lg mb-2">About this collection</h2>
            <p class="fs-body text-grey mb-0">{{ $collection->description }}</p>
          </div>
        @endif
      </section>
    @endif
  </div>

  @include('partials.collection-browser', $browser + ['browserLabel' => 'Stories in this collection', 'showStoryPreview' => true])
  @include('partials.contribute')

  <script type="application/json" id="archive-data">{!! json_encode($browser['archiveCards'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_THROW_ON_ERROR) !!}</script>
@endsection
