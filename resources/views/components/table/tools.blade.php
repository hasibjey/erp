<div class="table-tools @if($pagination == false && $search == true) !justify-end @endif">
    @if ($pagination)
        <select name="" id="" class="form-select form-select-sm !w-14">
            <option value="">10</option>
            <option value="">20</option>
            <option value="">30</option>
            <option value="">100</option>
        </select>
    @endif

    @if ($search)
        <input type="search" class="form-control form-control-sm !w-52" placeholder="Search..." wire:model.live="src">
    @endif
</div>
