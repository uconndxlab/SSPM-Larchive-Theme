@extends('layouts.app')

@section('title_prefix', 'About the Project | ')

@section('content')
  @include('partials.item-hero', [
      'title' => 'About the Project',
      'image' => 'story-hero.png',
  ])

  <div class="about-project">
    <div class="container about-opening">
      <h2>Sing Sing, in their own words.</h2>
      <div>
        <p>The Sing Sing Prison Museum’s Oral Histories Project brings together firsthand accounts of life at Sing Sing Prison. Listen to one person’s story or follow a theme across interviews to hear how different people remember the same place.</p>
        <a class="full-button bg-purple text-white text-decoration-none" href="{{ route('items.index') }}">
          Explore the archive <i class="bi bi-arrow-right-short" aria-hidden="true"></i>
        </a>
      </div>
    </div>

    <section class="about-team" aria-labelledby="project-team">
      <div class="container">
      <h2 id="project-team">The team behind the project</h2>
      @foreach ([
          [
              'name' => 'Sing Sing Prison Museum',
              'logo' => 'logo.svg',
              'url' => 'https://www.singsingprisonmuseum.org/',
              'button' => 'Visit the museum',
              'bio' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris.',
          ],
          [
              'name' => 'UConn i3',
              'logo' => 'uconn-i3.png',
              'url' => 'https://i3.uconn.edu/',
              'button' => 'Learn about i3',
              'bio' => 'Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Aenean euismod, nisl eget consectetur sagittis, erat augue interdum augue, in posuere erat justo vel quam.',
          ],
          [
              'name' => 'Vinay',
              'logo' => null,
              'url' => null,
              'bio' => 'Donec ullamcorper nulla non metus auctor fringilla. Maecenas faucibus mollis interdum. Curabitur blandit tempus porttitor. Integer posuere erat a ante venenatis dapibus posuere velit aliquet.',
          ],
      ] as $team)
        <article class="about-profile">
          <div class="about-mark">
            @if ($team['logo'] && ($logo = \App\Support\Theme::asset('assets/'.$team['logo'])))
              <a href="{{ $team['url'] }}"><img src="{{ $logo }}" alt="{{ $team['name'] }}"></a>
            @elseif ($team['url'])
              <span aria-hidden="true">i3</span>
            @else
              <span aria-hidden="true">V</span>
            @endif
          </div>
          <div>
            <h3>{{ $team['name'] }}</h3>
            <p>{{ $team['bio'] }}</p>
            @if ($team['url'])
              <a class="full-button bg-purple text-white text-decoration-none" href="{{ $team['url'] }}">
                {{ $team['button'] }} <i class="bi bi-arrow-right-short" aria-hidden="true"></i>
              </a>
            @endif
          </div>
        </article>
      @endforeach
      </div>
    </section>
  </div>
@endsection
