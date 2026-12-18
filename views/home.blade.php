@extends('layouts.app')

@php
    require_once public_path('themes/SSPM-Larchive-Theme/src/bootstrap.php');
    $data = (new \SSPM\Theme\ArchivePresentation)->home();
    $archiveCards = $data['archiveCards'];
    $featuredExhibit = $data['featuredExhibit'];
    $categories = $data['categories'];
    $languages = $data['languages'];
    $durationMax = $data['durationMax'];
@endphp

@section('content')
  <section class="hero home-hero">
    <img class="hero-img" src="{{ \App\Support\Theme::asset('assets/hero-bg.png') }}" alt="">
    <div class="hero-text-wrap">
      <h1 class="home-hero-title fs-head text-uppercase mb-2">Oral Histories Project</h1>
      <p class="hero-subtitle mb-0 letters-spaced text-uppercase ">The stories of Sing Sing Prison</p>
    </div>
    <img class="hero-paper" src="{{ \App\Support\Theme::asset('assets/hero-paper.png') }}" alt="">
  </section>


  @if($featuredExhibit)
  <section class="container featured-exhibition">
    <div class="archive-split">
      <div class="religion-text">
        <h2 class="fs-xl letters-tight religion-head">{{ $featuredExhibit['title'] }}</h2>
        <p class="fs-body mb-0">{{ $featuredExhibit['description'] }}</p>
        <a href="{{ $featuredExhibit['url'] }}" class="full-button bg-purple text-white text-decoration-none">View full exhibition <i class="bi bi-arrow-right-short" aria-hidden="true"></i></a>
      </div>
      @if($featuredExhibit['items']->isNotEmpty() || $featuredExhibit['cover'])
        <div class="religion-people">
          @forelse($featuredExhibit['items']->take(5) as $card)
            <a class="portrait {{ $loop->first ? 'active' : '' }}" href="{{ $card['url'] }}">
              @if($card['image'])<img class="portrait-img" src="{{ $card['image'] }}" alt="">@endif
              <span class="portrait-caption">
                <span>{{ $card['title'] }}</span>
                @if($card['collection'])<small>{{ $card['collection'] }}</small>@endif
              </span>
            </a>
          @empty
            <a class="portrait active" href="{{ $featuredExhibit['url'] }}" aria-label="{{ $featuredExhibit['title'] }}"><img class="portrait-img" src="{{ $featuredExhibit['cover'] }}" alt=""></a>
          @endforelse
        </div>
      @endif
    </div>
  </section>
  @endif

  @include('partials.collection-browser', ['showStoryPreview' => true])

  @include('partials.contribute')

  <script type="application/json" id="archive-data">{!! json_encode($archiveCards, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_THROW_ON_ERROR) !!}</script>
@endsection
