@if(strtolower(auth()->user()->email ?? '') === 'pradeepk@iitkfirst.com')
<form action="{{ route('form/change-program') }}" method="POST" class="px-3 py-2" style="min-width: 240px;">
    @csrf
    <input type="hidden" name="application_id" value="{{ $items->startup_id }}">
    <label class="small font-weight-bold mb-1">Change Program</label>
    <select name="program_name" class="form-control form-control-sm mb-2" required>
        @foreach($programs as $program)
            <option value="{{ $program->name }}" {{ $items->program_name === $program->name ? 'selected' : '' }}>
                {{ $program->name }}
            </option>
        @endforeach
    </select>
    <button type="submit" class="btn btn-sm btn-primary btn-block" onclick="return confirm('Change this application program? Application stage will remain unchanged.')">
        <i class="fa fa-exchange"></i> Update Program
    </button>
</form>
@endif
