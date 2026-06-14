<form class="panel form-panel" method="POST" action="{{ $action }}">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif
    <label>
        <span>Patient Name</span>
        <input type="text" name="name" value="{{ old('name', $patient->name ?? '') }}" required>
    </label>
    <label>
        <span>Phone</span>
        <input type="text" name="phone" value="{{ old('phone', $patient->phone ?? '') }}" required>
    </label>
    <div class="form-actions">
        <a class="button button-ghost" href="{{ route('patients.index') }}">Cancel</a>
        <button class="button button-primary" type="submit">Save Patient</button>
    </div>
</form>
