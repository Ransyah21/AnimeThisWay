@php
  $isAdultAnime = $anime['is_adult'] ?? false;
  $trailerId    = $anime['trailer_id'] ?? null;
  $genresStr    = implode(', ', array_slice($anime['genres'] ?? [], 0, 2));
  $synopsisStr  = Str::limit($anime['synopsis'] ?? '', 100);
  $airingInfo   = $anime['next_airing_episode'] ?? null;
@endphp

<div class="anime-item {{ $isAdultAnime ? 'is-adult-item' : '' }}"
     data-slug="{{ $anime['slug'] }}"
     data-title="{{ $anime['title'] }}"
     data-image="{{ $anime['image'] }}"
     data-score="{{ $anime['score'] }}"
     data-genres="{{ $genresStr }}"
     data-synopsis="{{ $synopsisStr }}"
     data-trailer="{{ $trailerId }}">

  <button type="button" class="btn-bookmark" onclick="toggleBookmark('{{ $anime['slug'] }}', '{{ addslashes($anime['title']) }}', '{{ $anime['image'] }}')">
    <i class="fas fa-bookmark"></i>
  </button>

  <a href="/anime/{{ $anime['slug'] }}" class="anime-image-link" onclick="return handleAnimeClick(event, '{{ $anime['slug'] }}', {{ $isAdultAnime ? 'true' : 'false' }});">
    <img src="{{ $anime['image'] }}" alt="{{ $anime['title'] }}" onerror="this.onerror=null;this.src='https://s4.anilist.co/file/anilistcdn/media/anime/cover/large/bx21710-C31TspuRylC1.png';">

    @if(!empty($airingInfo))
      <div class="airing-schedule-tag">
        <i class="fas fa-clock"></i> Eps {{ $airingInfo['episode'] }} Rilis: {{ $airingInfo['time'] }}
      </div>
    @endif

    @if($isAdultAnime)
      <div class="nsfw-overlay-badge">
        <i class="fas fa-exclamation-triangle"></i>
        <span>18+ Dewasa</span>
      </div>
    @endif
  </a>

  <div class="anime-details">
    <h3 class="anime-title">
      <a href="/anime/{{ $anime['slug'] }}" onclick="return handleAnimeClick(event, '{{ $anime['slug'] }}', {{ $isAdultAnime ? 'true' : 'false' }});">{{ $anime['title'] }}</a>
    </h3>

    <div class="anime-meta-info">
      <p>
        <i class="fas fa-play"></i>
        @if($anime['has_local_video'])
          <span style="color: #28a745; font-weight: bold;"> Tersedia ({{ $anime['total_episodes'] }} Eps)</span>
        @else
          <span style="color: #888;"> Katalog Luar</span>
        @endif
      </p>
    </div>

    <div class="list-extra-content">
      <div class="list-genres-row">
        @if(isset($anime['score']) && $anime['score'] !== 'Lokal')
          <span class="badge-score-pill"><i class="fas fa-star"></i> {{ $anime['score'] }}</span>
        @else
          <span class="badge-score-pill"><i class="fas fa-folder"></i> Penyimpanan Lokal</span>
        @endif

        @foreach($anime['genres'] ?? [] as $g)
          <span class="genre-chip-mini">{{ $g }}</span>
        @endforeach
      </div>

      <p class="list-synopsis">
        {{ !empty($anime['synopsis']) ? Str::limit($anime['synopsis'], 140, '...') : 'Silakan klik tombol detail untuk membaca ringkasan sinopsis anime ini.' }}
      </p>
    </div>
  </div>

  <a href="/anime/{{ $anime['slug'] }}" class="btn-detail-link" onclick="return handleAnimeClick(event, '{{ $anime['slug'] }}', {{ $isAdultAnime ? 'true' : 'false' }});">Lihat Detail →</a>
</div>