@if ($type == 'modal')
    <form wire:submit.prevent="{{ $action }}" :isButton="false" enctype="multipart/form-data">
        {{ $slot }}

        @if ($isButton)
            <div class="btn-group justify-center mt-10">
                <button type="submit" class="btn btn-success w-full">{{ $isUpdated ? 'Update' : 'Save ' }}</button>
                <button type="reset" class="btn btn-danger w-full" wire:click="resetForm">Clear</button>
            </div>
        @endif
    </form>
@else
    <div class="card col-span-1">
        <div class="card-header">
            <h4>{{ $title }} {{ $isUpdated ? 'Update' : ($isDisabled ? 'View' : 'Insert') }}</h4>
        </div>
        <div class="card-body">
            <form wire:submit.prevent="{{ $action }}" :isButton="false">
                {{ $slot }}

                @if ($isButton)
                    <div class="btn-group justify-center mt-10">
                        <button type="submit"
                            class="btn btn-success w-full">{{ $isUpdated ? 'Update' : 'Save ' }}</button>
                        <button type="reset" class="btn btn-danger w-full" wire:click="resetForm">Clear</button>
                    </div>
                @endif
            </form>
        </div>
    </div>

@endif
