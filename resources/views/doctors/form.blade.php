<form class="panel form-panel" method="POST" action="{{ $action }}">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif
    <label>
        <span>Doctor Name</span>
        <input type="text" name="name" value="{{ old('name', $doctor->name ?? '') }}" required>
    </label>
    <label>
        <span>Specialization</span>
        <input type="text" name="specialization" value="{{ old('specialization', $doctor->specialization ?? '') }}" required>
    </label>
    <div class="form-actions">
        <a class="button button-ghost" href="{{ route('doctors.index') }}">Cancel</a>
        <button class="button button-primary" type="submit">Save Doctor</button>
    </div>
</form>
