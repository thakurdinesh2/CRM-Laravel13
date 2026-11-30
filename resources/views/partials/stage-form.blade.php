<form method="post" action="{{ route('placements.move', $placement) }}" class="stage-form">
    @csrf
    <label>Stage
        <select class="form-select" name="stage">
            @foreach (Office::stages() as $value => $label)
                <option value="{{ $value }}" @selected($placement->stage === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </label>
    <label>Note <input class="form-control" name="note" maxlength="500" placeholder="Note"></label>
    <button class="btn btn-primary btn-sm" type="submit">Save stage</button>
</form>
