<form class="panel form-panel" method="POST" action="{{ $action }}">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif
    <div class="form-grid">
        <label>
            <span>Patient</span>
            <select name="patient_id" required>
                <option value="">Select patient</option>
                @foreach ($patients as $patient)
                    <option value="{{ $patient->patient_id }}" @selected((int) old('patient_id', $appointment->patient_id ?? 0) === $patient->patient_id)>
                        {{ $patient->name }}
                    </option>
                @endforeach
            </select>
        </label>
        <label>
            <span>Doctor</span>
            <select name="doctor_id" required>
                <option value="">Select doctor</option>
                @foreach ($doctors as $doctor)
                    <option value="{{ $doctor->doctor_id }}" @selected((int) old('doctor_id', $appointment->doctor_id ?? 0) === $doctor->doctor_id)>
                        {{ $doctor->name }} - {{ $doctor->specialization }}
                    </option>
                @endforeach
            </select>
        </label>
        <label>
            <span>Date</span>
            <input type="date" name="appointment_date" value="{{ old('appointment_date', optional($appointment?->appointment_date)->format('Y-m-d')) }}" required>
        </label>
        <label>
            <span>Time</span>
            <input type="time" name="appointment_time" value="{{ old('appointment_time', $appointment ? substr($appointment->appointment_time, 0, 5) : '') }}" required>
        </label>
        <label>
            <span>Status</span>
            <select name="status" required>
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" @selected(old('status', $appointment->status ?? 'Pending') === $status)>{{ $status }}</option>
                @endforeach
            </select>
        </label>
    </div>
    <div class="form-actions">
        <a class="button button-ghost" href="{{ route('appointments.index') }}">Cancel</a>
        <button class="button button-primary" type="submit">Save Appointment</button>
    </div>
</form>
