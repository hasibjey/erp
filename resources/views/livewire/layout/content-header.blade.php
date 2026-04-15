<div class="content-header">
    <h4>{{ $title }}</h4>
    <ul class="breadcrumb">
        @foreach ($bredcrumbs as $bredcrumb => $url)
            @empty($url)
                <li class="breadcrumb-item active">
                    {{ $bredcrumb }}
                </li>
            @else
                <li class="breadcrumb-item">
                    <a href="{{ route($url) }}">{{ $bredcrumb }}</a>
                </li>
            @endempty
        @endforeach
    </ul>
</div>