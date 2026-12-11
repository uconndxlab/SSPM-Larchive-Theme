<section class="container collection-browser" id="collections" aria-label="{{ $browserLabel ?? 'Browse stories' }}">
  <div class="archive-split">
    <div class="collection-sidebar">

      <form id="collection-search-form" method="get" class="position-relative" role="search">
        <label for="collection-search" class="visually-hidden">Search the collection</label>
        <input type="search" id="collection-search" name="q" value="{{ request('q', request('search')) }}" placeholder="Search" class="search-bar rounded-2 w-100">
        <button type="submit" class="search-btn" aria-label="Search"></button>
      </form>

      <details class="collection-filters" open>
        <summary>Filters <span class="active-filter-count" hidden></span></summary>
        <div class="collection-filter-panel">
          <fieldset class="duration-wrap">
            <legend class="visually-hidden">Duration</legend>
            <div class="filter-heading">
              <span aria-hidden="true">Duration</span>
              <button type="button" class="filter-clear" id="duration-clear" aria-label="Clear duration filter">Clear</button>
            </div>
            <div class="slider-values fs-xs">
              <label for="dur-slider-min"><span class="visually-hidden">Minimum </span><span class="dur-slider-label min">0 min</span></label>
              <label for="dur-slider-max"><span class="visually-hidden">Maximum </span><span class="dur-slider-label max">{{ $durationMax }} min</span></label>
            </div>
            <div class="slider-container">
              <div class="slider-track"></div>
              <input type="range" class="dur-range min" min="0" max="{{ $durationMax }}" step="1" value="0" id="dur-slider-min">
              <input type="range" class="dur-range max" min="0" max="{{ $durationMax }}" step="1" value="{{ $durationMax }}" id="dur-slider-max">
            </div>
          </fieldset>

          @foreach(['Category' => $categories, 'Native language' => $languages] as $heading => $options)
            @continue($options->isEmpty())
            @php($isLanguage = $heading === 'Native language')
            <fieldset>
              <legend class="visually-hidden">{{ $heading }}</legend>
              <div class="filter-heading">
                <span aria-hidden="true">{{ $heading }}</span>
                <button type="button" class="filter-clear" id="{{ $isLanguage ? 'language-clear' : 'category-clear' }}" aria-label="Clear {{ strtolower($heading) }} filters">Clear</button>
              </div>
              <div class="filter-options">
                @foreach($options as $label)
                  <label class="category {{ $isLanguage ? 'languages' : '' }}">
                    <input type="checkbox" class="category-check" value="{{ $label }}">
                    <span>{{ $label }}</span>
                  </label>
                @endforeach
              </div>
            </fieldset>
          @endforeach

          <div class="collection-filter-actions">
            <button type="button" class="clear-all">Clear all filters</button>
          </div>
        </div>
      </details>
    </div>

    <div class="collection-results">
      <div class="collection-view-tools">
        <p class="collection-count fs-xs" id="collection-count" aria-live="polite">{{ count($archiveCards) }} {{ count($archiveCards) === 1 ? 'story' : 'stories' }}</p>
        <div class="d-flex align-items-center gap-2">
          <div role="group" aria-label="Collection view" class="view-select">
            <button type="button" class="selection-wrap" id="grid" aria-pressed="true">Grid</button>
            <button type="button" class="selection-wrap" id="list" aria-pressed="false">List</button>
          </div>
          <div class="collection-shuffle-control">
            <button type="button" class="collection-shuffle" aria-label="Shuffle stories" @disabled(count($archiveCards) < 2)>
              <i class="bi bi-arrow-repeat" aria-hidden="true"></i>
            </button>
            <span class="collection-shuffle-tooltip" aria-hidden="true"><span>Shuffle stories</span></span>
          </div>
          <span class="visually-hidden collection-shuffle-status" role="status"></span>
        </div>
      </div>
      <ul class="filter-pills" aria-label="Selected filters" hidden></ul>
      <ul class="collection-ul grid{{ !empty($showStoryPreview) ? ' home-collection' : '' }}"></ul>
    </div>
  </div>
</section>
