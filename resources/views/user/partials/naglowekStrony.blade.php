{{-- $naglowek, $okruszki = [['Nazwa', '/url'], ...], opcjonalnie $opis, $meta (HTML), $foto --}}
<section class="osp-hero-strony" style="--osp-hero-foto: url('{{ $foto ?? '/miniatury/1920/upload/blog/cars-burning-scaled.jpg.webp' }}');">
    <div class="container">
        <ol class="osp-okruszki" itemscope itemtype="https://schema.org/BreadcrumbList">
            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem"><a href="/" itemprop="item"><span itemprop="name">Start</span></a><meta itemprop="position" content="1"></li>
            @foreach (($okruszki ?? []) as $i => $o)
                <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                    @if (!empty($o[1]))<a href="{{ $o[1] }}" itemprop="item"><span itemprop="name">{{ $o[0] }}</span></a>@else<span itemprop="name" aria-current="page">{{ $o[0] }}</span>@endif
                    <meta itemprop="position" content="{{ $i + 2 }}">
                </li>
            @endforeach
        </ol>
        <span class="osp-kreska"></span>
        <h1>{{ $naglowek }}</h1>
        @if (!empty($opis))<p class="osp-hero-opis">{{ $opis }}</p>@endif
        @if (!empty($meta))<div class="osp-hero-meta">{!! $meta !!}</div>@endif
    </div>
</section>
