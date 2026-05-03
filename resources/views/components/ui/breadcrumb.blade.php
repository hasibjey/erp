<div class="header">
    <h4>{{ $title }}</h4>
    <ul class="breadcrumb">
        @foreach ($breadcrumbs as $key => $breadcrumb)
            @if (empty($breadcrumb))
                <li class="breadcrumb-item active">
                    {{ $key }}
                </li>
            @else
                <li class="breadcrumb-item">
                    <a href="{{ route($breadcrumb) }}">{{ $key }}</a>
                </li>
            @endif
        @endforeach
    </ul>
</div>
