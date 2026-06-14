<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();

        $appointments = Appointment::with(['patient', 'doctor'])
            ->when($search, fn ($query) => $query
                ->whereHas('patient', fn ($patient) => $patient->where('name', 'like', "%{$search}%"))
                ->orWhereHas('doctor', fn ($doctor) => $doctor->where('name', 'like', "%{$search}%"))
                ->orWhere('status', 'like', "%{$search}%"))
            ->orderByDesc('appointment_date')
            ->orderBy('appointment_time')
            ->paginate(8)
            ->withQueryString();

        return view('appointments.index', compact('appointments', 'search'));
    }

    public function create(): View
    {
        return view('appointments.create', [
            'patients' => Patient::orderBy('name')->get(),
            'doctors' => Doctor::orderBy('name')->get(),
            'statuses' => $this->statuses(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Appointment::create($this->validated($request));

        return redirect()->route('appointments.index')->with('success', 'Appointment scheduled successfully.');
    }

    public function edit(Appointment $appointment): View
    {
        return view('appointments.edit', [
            'appointment' => $appointment,
            'patients' => Patient::orderBy('name')->get(),
            'doctors' => Doctor::orderBy('name')->get(),
            'statuses' => $this->statuses(),
        ]);
    }

    public function update(Request $request, Appointment $appointment): RedirectResponse
    {
        $appointment->update($this->validated($request, $appointment));

        return redirect()->route('appointments.index')->with('success', 'Appointment updated successfully.');
    }

    public function destroy(Appointment $appointment): RedirectResponse
    {
        $appointment->delete();

        return redirect()->route('appointments.index')->with('success', 'Appointment deleted successfully.');
    }

    private function validated(Request $request, ?Appointment $appointment = null): array
    {
        return $request->validate([
            'patient_id' => ['required', 'exists:patients,patient_id'],
            'doctor_id' => [
                'required',
                'exists:doctors,doctor_id',
                Rule::unique('appointments')
                    ->where('appointment_date', $request->input('appointment_date'))
                    ->where('appointment_time', $request->input('appointment_time'))
                    ->ignore($appointment?->appointment_id, 'appointment_id'),
            ],
            'appointment_date' => ['required', 'date'],
            'appointment_time' => ['required', 'date_format:H:i'],
            'status' => ['required', Rule::in($this->statuses())],
        ], [
            'doctor_id.unique' => 'This doctor already has an appointment at that date and time.',
        ]);
    }

    private function statuses(): array
    {
        return ['Pending', 'Completed', 'Cancelled'];
    }
}
