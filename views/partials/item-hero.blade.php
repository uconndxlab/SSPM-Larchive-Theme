<section class="hero home-hero item-hero">
  <img class="hero-img" src="{{ \App\Support\Theme::asset('assets/' . ($image ?? 'hero-bg.png')) }}" alt="">
  <div class="hero-text-wrap">
    <h1 class="fs-head letters-tight mb-0">{{ $title }}</h1>
    @if(!empty($subtitle))
      <p class="hero-subtitle mt-2 mb-0">{{ $subtitle }}</p>
    @endif
  </div>
  <img class="hero-paper" src="{{ \App\Support\Theme::asset('assets/hero-paper.png') }}" alt="">
</section>
