@extends('layouts.app')

@section('content')
  @include('partials.item-hero', ['title' => 'Collections'])

  <section class="container collection-directory" aria-label="Published collections">
    @if($collections->isNotEmpty())
      <div class="collection-directory-grid">
        @foreach($collections as $collection)
          <a class="collection-directory-card" href="{{ route('collections.show', $collection) }}" aria-labelledby="collection-title-{{ $collection->id }}">
            <div class="collection-directory-heading">
              @if($collection->cover_image && \Illuminate\Support\Facades\Storage::disk('local')->exists($collection->cover_image))
                <img class="collection-directory-cover" src="{{ route('collections.cover', $collection) }}" alt="" loading="lazy">
              @endif
              <div class="collection-directory-copy">
                <h2 id="collection-title-{{ $collection->id }}" class="collection-directory-title letters-tight mb-0">{{ $collection->title }}</h2>
                @if(filled($collection->description))
                  <p class="fs-body collection-directory-excerpt mb-0">{{ \Illuminate\Support\Str::words(\Illuminate\Support\Str::squish($collection->description), 35, '…') }}</p>
                @endif
              </div>
            </div>
            <div class="collection-directory-action">
              <span class="collection-directory-count">{{ $collection->items_count ? trans_choice('{1} :count story|[2,*] :count stories', $collection->items_count) : (auth()->user()?->isAdmin() ? 'No stories yet' : 'No published stories') }}</span>
              <span>Explore collection</span>
              <span class="collection-directory-arrow" aria-hidden="true">→</span>
            </div>
          </a>
        @endforeach
      </div>
      @if($collections->hasPages())
        <div class="mt-4">{{ $collections->links('pagination::bootstrap-5') }}</div>
      @endif
    @else
      <p class="collection-empty mb-0">No collections are available yet.</p>
    @endif
  </section>

  @include('partials.contribute')
@endsection
