@if ($count < $total)
    <div x-data x-intersect="$wire.loadMore()" class="h-10 flex justify-center items-center mt-6">
        <span class="text-gray-400">Loading...</span>
    </div>
@endif
