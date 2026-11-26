@if(empty($items->program_name) && strtolower(auth()->user()->email ?? '') === 'pradeepk@iitkfirst.com')
<form action="{{ route('form/move-to-program') }}" method="POST" class="px-3 py-2 move-program-form">
    @csrf
    <input type="hidden" name="application_id" value="{{ $items->startup_id }}">
    <label class="small mb-1">Move to Program</label>
    <select name="program_name" class="form-control form-control-sm mb-2" required>
        <option value="">Select program</option>
        @foreach($programs as $program)
            <option value="{{ $program->name }}">{{ $program->name }}</option>
        @endforeach
    </select>
    <button type="submit" class="btn btn-sm btn-primary btn-block" onclick="return confirm('Move this application and reset its workflow to Incubation Manager stage?')">Move &amp; Reset Stage</button>
</form>
@endif
