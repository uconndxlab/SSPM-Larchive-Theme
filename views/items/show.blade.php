@extends('layouts.app')

@php
    require_once public_path('themes/SSPM-Larchive-Theme/src/bootstrap.php');
    $presentation = (new \SSPM\Theme\ArchivePresentation)->item($item);
    $displayTitle = $presentation['title'];
    $recordedDate = $presentation['date'];
    $creator = $presentation['creator'];
    $segments = collect($presentation['segments']);
    $transcriptText = $presentation['transcriptText'];
    $subjects = collect($presentation['subjects']);
    $primary = $presentation['primary'];
    $recordings = $presentation['recordings'];
    $indexedRecordings = $recordings->filter(fn ($recording) => $recording['chapters']);
    $first = $recordings->first();
    $active = $indexedRecordings->isNotEmpty() ? ($recordings->firstWhere('available') ?? $first) : $first;
    $activeAvailable = $active['available'] ?? false;
    $audioActive = ($active['kind'] ?? null) === 'audio';
    $transcriptDownloads = auth()->check() ? $presentation['transcripts'] : collect();
    $hasChapterList = $indexedRecordings->isNotEmpty() || $segments->isNotEmpty();
    $isRecording = in_array($item->item_type, ['audio', 'video']);
    $storySubtitle = collect([$presentation['image'] ? null : $presentation['collection'], $recordedDate])->filter()->implode(' · ');
    $participants = collect(['Interviewer' => 'oh.interviewer', 'Narrator' => 'oh.interviewee'])
        ->map(fn ($key) => $item->metadata->where('key', $key)->pluck('value')->map(fn ($value) => trim((string) $value))->filter()->unique()->implode(', '))
        ->filter();
@endphp

@section('content')
  @include('partials.item-hero', ['title' => $displayTitle, 'subtitle' => $storySubtitle, 'image' => 'story-hero.png'])

  <section class="container story-wrap">
    <a href="{{ route('home') }}#collections" class="story-back ps-4 text-grey hover-underline">Back to the collection</a>
    <div class="story-media">
      @if($presentation['image'])
        <figure class="story-profile">
          <img class="story-cover" src="{{ $presentation['image'] }}" alt="">
          <figcaption>
            <span class="story-profile-title">{{ $displayTitle }}</span>
            @if($presentation['collection'])<span class="story-byline">{{ $presentation['collection'] }}</span>@endif
          </figcaption>
        </figure>
      @endif

      <div class="story-player">
        <h2 class="{{ $activeAvailable ? 'visually-hidden' : 'fs-lg mb-0' }}">{{ $isRecording ? 'Recording' : 'Media' }}</h2>
        @if($isRecording)
          @if($recordings->count() > 1)
            <label for="recording-select" class="visually-hidden">Choose a recording</label>
            <select id="recording-select" class="form-select">
              @foreach($recordings as $recording)
                <option value="{{ $recording['url'] }}" data-media-id="{{ $recording['media']->id }}" data-kind="{{ $recording['kind'] }}"
                  data-available="{{ $recording['available'] ? '1' : '0' }}" @selected($recording['media']->id === $active['media']->id)>{{ $recording['media']->metadata['label'] ?? $recording['media']->filename }}</option>
              @endforeach
            </select>
          @endif
          <p id="playback-status" class="playback-status" role="status" aria-live="polite">{{ !$active ? 'No recording is available for this record.' : ($activeAvailable ? '' : 'The original recording is missing.') }}</p>
          @if($activeAvailable)
            @if($recordings->contains('kind', 'video'))
              <video id="story-player" @if(!$audioActive) controls @endif @if($audioActive) hidden @endif
                class="w-100 rounded-2" preload="metadata" data-available="1" data-media-id="{{ $active['media']->id }}" src="{{ $active['url'] }}"></video>
            @else
              <audio id="story-player" preload="metadata" data-available="1" data-media-id="{{ $active['media']->id }}" src="{{ $active['url'] }}"></audio>
            @endif
            @if($recordings->contains('kind', 'audio'))
              <div class="story-audio" @if(!$audioActive) hidden @endif>
                <div class="story-waveform">@include('partials.audio-waveform')</div>
                <label for="audio-dur-slider" class="visually-hidden">Recording position</label>
                <input id="audio-dur-slider" type="range" class="audio-dur-slider" value="0" step=".25" min="0" max="100" disabled>
                <div class="audio-times">
                  <span class="audio-time curr">0:00</span>
                  <span class="audio-time full">—</span>
                </div>
              </div>
              <div class="audio-settings" @if(!$audioActive) hidden @endif>
                <button type="button" class="audio-btn audio-reverse position-relative" aria-label="Back 30 seconds" disabled>
                  <span class="audio-skip-text fs-xs position-absolute">-30</span>
                  <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="currentColor" class="bi bi-arrow-clockwise back" viewBox="0 0 16 16" aria-hidden="true">
                    <path fill-rule="evenodd" d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2z"/>
                    <path d="M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466"/>
                  </svg>
                </button>
                <button type="button" class="audio-btn audio-toggle" aria-label="Play" aria-pressed="false"><span class="audio-toggle-icon" aria-hidden="true"><i class="bi bi-play-circle"></i></span></button>
                <button type="button" class="audio-btn audio-forward position-relative" aria-label="Forward 30 seconds" disabled>
                  <span class="audio-skip-text fs-xs position-absolute">+30</span>
                  <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="currentColor" class="bi bi-arrow-clockwise forward" viewBox="0 0 16 16" aria-hidden="true">
                    <path fill-rule="evenodd" d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2z"/>
                    <path d="M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466"/>
                  </svg>
                </button>
              </div>
            @endif
          @endif
          <div class="recording-downloads">
            @foreach($recordings as $recording)
              @if($recording['download'])<a href="{{ $recording['download'] }}" download="{{ $recording['media']->filename }}">Download original recording: {{ $recording['media']->filename }}</a>@endif
            @endforeach
          </div>
        @else
          @forelse($primary as $attachment)
            @if(\SSPM\Theme\MediaAccess::exists($attachment))
              @if(\SSPM\Theme\MediaAccess::kind($attachment) === 'image')
                <img class="w-100 rounded-2 mb-3" src="{{ \SSPM\Theme\MediaAccess::url($attachment) }}" alt="{{ $attachment->alt_text ?: $attachment->filename }}">
              @endif
              <a href="{{ \SSPM\Theme\MediaAccess::url($attachment, true) }}" download="{{ $attachment->filename }}">Download {{ $attachment->filename }}</a>
            @else
              <p>Original file missing: {{ $attachment->filename }}</p>
            @endif
          @empty
            <p>Media for this record is not available.</p>
          @endforelse
        @endif
      </div>
    </div>
    <div class="story-summary">
      <div class="story-description">
        <h2 class="fs-md mb-2">Summary</h2>
        <p class="fs-body mb-0">{{ $presentation['description'] ?: 'No description is available for this record.' }}</p>
        @if($creator && !$participants->contains($creator))
          <p class="story-byline mt-2 mb-0">Recorded by {{ $creator }}</p>
        @endif
        @if(!$hasChapterList && $subjects->isNotEmpty())
          <div class="tags-wrap d-flex flex-wrap gap-2 mt-3">
            @foreach($subjects->take(4) as $subject)<span class="tag">{{ $subject }}</span>@endforeach
          </div>
        @endif
        @can('update', $item)
          <a href="{{ route('items.edit', $item) }}" class="story-link d-inline-block mt-3">Edit this record</a>
        @endcan
      </div>
      @if($participants->isNotEmpty())
        <div class="story-participants">
          @foreach($participants as $role => $name)
            <details>
              <summary><span class="story-disclosure-icon" aria-hidden="true"></span>About the {{ strtolower($role) }}</summary>
              <p>{{ $name }}</p>
            </details>
          @endforeach
        </div>
      @endif
    </div>
  </section>

  <section class="container story-content my-5">
    <div class="selections story-tabs" role="tablist" aria-label="Story sections">
      <button type="button" class="selected" role="tab" aria-selected="true">Narrative</button>
      <button type="button" role="tab" aria-selected="false">Resources</button>
    </div>

    <div class="story-panel selected" role="tabpanel">
      <div class="story-narrative">
        @if($hasChapterList)
          <div class="story-chapters">
            <h2 class="fs-md mb-3">{{ $indexedRecordings->isNotEmpty() ? 'Chapters' : 'Segments' }}</h2>
            <div class="overview-items">
              @if($indexedRecordings->isNotEmpty())
                @foreach($indexedRecordings as $recording)
                  @if($indexedRecordings->count() > 1)
                    <h3 class="chapter-recording-name fs-xs">{{ $recording['media']->metadata['label'] ?? $recording['media']->filename }}</h3>
                  @endif
                  @foreach($recording['chapters'] as $chapter)
                    <button type="button" class="overview-item chapter-item" data-chapter-recording="{{ $recording['media']->id }}"
                      data-start="{{ $chapter['start'] }}" data-end="{{ $chapter['end'] }}" @disabled(!$recording['available'])>
                      <span class="item-timestamp">[{{ gmdate('H:i:s', (int) $chapter['start']) }}]</span>
                      <span class="chapter-title">{{ $chapter['title'] }}</span>
                      @if($chapter['keywords'])
                        <span class="tags-wrap mt-2 d-flex flex-wrap gap-1">
                          @foreach($chapter['keywords'] as $keyword)<span class="tag">{{ $keyword }}</span>@endforeach
                        </span>
                      @endif
                    </button>
                  @endforeach
                @endforeach
              @else
                @foreach($segments as $segment)
                  @if($segment['start'] !== null)
                    <button type="button" class="overview-item" data-start="{{ $segment['start'] }}">
                      <span class="item-timestamp">[{{ gmdate('H:i:s', (int) $segment['start']) }}]</span>
                  @else
                    <div class="overview-item">
                  @endif
                      <span class="chapter-title">{{ $segment['title'] ?? 'Transcript segment' }}</span>
                      @if(!empty($segment['synopsis']))<span class="quote">{{ $segment['synopsis'] }}</span>@endif
                  @if($segment['start'] !== null)</button>@else</div>@endif
                @endforeach
              @endif
            </div>
          </div>
        @endif
        <div class="story-transcript">
          <h2 class="fs-xl mb-3">Transcript</h2>
          @if($transcriptText || $segments->isNotEmpty())
            <div class="transcript-panel">
              <div class="transcript-wrap" tabindex="0" role="region" aria-label="Transcript text">
                @if($transcriptText)
                  <article class="transcript-item">
                    <p class="fs-body transcript-text">{{ $transcriptText }}</p>
                  </article>
                @endif
                @foreach($segments as $segment)
                  <article class="transcript-item">
                    @if($segment['start'] !== null)<button type="button" class="segment-seek" data-start="{{ $segment['start'] }}">[{{ gmdate('H:i:s', (int) $segment['start']) }}]</button>@endif
                    @if(!empty($segment['title']))<h3 class="fs-md mt-2">{{ $segment['title'] }}</h3>@endif
                    @if(!empty($segment['text']))<p class="fs-body transcript-text">{{ $segment['text'] }}</p>@endif
                    @if(!empty($segment['synopsis']))<p>{{ $segment['synopsis'] }}</p>@endif
                    @if(!empty($segment['keywords']))<p>{{ is_array($segment['keywords']) ? implode(', ', $segment['keywords']) : $segment['keywords'] }}</p>@endif
                  </article>
                @endforeach
              </div>
            </div>
          @endif
          <div class="transcript-downloads">
            @foreach($transcriptDownloads as $transcript)
              @if(\SSPM\Theme\MediaAccess::exists($transcript))
                <a class="story-link" href="{{ \SSPM\Theme\MediaAccess::url($transcript, true) }}" download="{{ $transcript->filename }}">Download transcript: {{ $transcript->filename }}</a>
              @else
                <p class="story-message">Transcript original missing: {{ $transcript->filename }}</p>
              @endif
            @endforeach
            @if(!$transcriptText && $segments->isEmpty() && $transcriptDownloads->isEmpty())<p class="story-message">No transcript is available for this record.</p>@endif
          </div>
        </div>
      </div>
    </div>

    <div class="story-panel" role="tabpanel" hidden>
      <h2 class="fs-xl mb-3">Resources</h2>
      @if($presentation['transcriptDownload'])
        <a class="story-link d-inline-block mb-3" href="{{ $presentation['transcriptDownload'] }}" download>Download original transcript</a>
      @endif
      <div class="resource-downloads">
        @forelse($presentation['resources'] as $resource)
          @php
            $resourceAvailable = \SSPM\Theme\MediaAccess::exists($resource);
            $resourceImage = $resourceAvailable && \SSPM\Theme\MediaAccess::kind($resource) === 'image';
            $resourceFormat = strtoupper(pathinfo($resource->filename, PATHINFO_EXTENSION)) ?: 'FILE';
            $resourceTitle = $resource->metadata['label'] ?? pathinfo($resource->filename, PATHINFO_FILENAME);
            $resourceDescription = $resource->metadata['description'] ?? $resource->filename;
          @endphp
          <{{ $resourceAvailable ? 'a' : 'div' }} class="story-resource"
            @if($resourceAvailable) href="{{ \SSPM\Theme\MediaAccess::url($resource, true) }}" download="{{ $resource->filename }}" @endif>
            @if($resourceImage)
              <img class="resource-thumbnail" src="{{ \SSPM\Theme\MediaAccess::url($resource) }}" alt="{{ $resource->alt_text ?? '' }}" loading="lazy">
            @endif
            <div class="story-resource-details">
              <span class="story-resource-format">{{ $resourceAvailable ? $resourceFormat : 'File unavailable' }}</span>
              <h3 class="fs-md mb-1">{{ $resourceTitle }}</h3>
              <p class="fs-xs mb-0">{{ $resourceAvailable ? $resourceDescription : 'Original file missing: ' . $resource->filename }}</p>
            </div>
            @if($resourceAvailable)<i class="bi bi-download story-resource-icon" aria-hidden="true"></i>@endif
          </{{ $resourceAvailable ? 'a' : 'div' }}>
        @empty
          <p class="story-message">No supplemental resources are available for this record.</p>
        @endforelse
      </div>
    </div>
  </section>
  @include('partials.contribute')
@endsection

@push('scripts')
  <script src="{{ \App\Support\Theme::asset('js/story.js') }}?v={{ filemtime(public_path('themes/SSPM-Larchive-Theme/js/story.js')) }}"></script>
@endpush
