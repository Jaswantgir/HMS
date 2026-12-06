{{--
  Partial: page header for inner public pages
  Expected: $title (string), $subtitle (string|null), $breadcrumbs (array|null) e.g. [['label'=>'Home','url'=>route('home')]]
--}}
<section class="page-header">
    <div class="container">
        <h1>{{ $title }}</h1>
        @if (!empty($subtitle))
            <p class="mb-2 opacity-75">{{ $subtitle }}</p>
        @endif
        @if (!empty($breadcrumbs) && is_array($breadcrumbs))
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    @foreach ($breadcrumbs as $crumb)
                        @if ($loop->last || empty($crumb['url']))
                            <li class="breadcrumb-item active" aria-current="page">{{ $crumb['label'] }}</li>
                        @else
                            <li class="breadcrumb-item"><a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a></li>
                        @endif
                    @endforeach
                </ol>
            </nav>
        @endif
    </div>
</section>
