<?php

use App\Http\Controllers\AppointmentConfirmationController;
use App\Http\Controllers\PreConsultationController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\PublicBookingController;
use App\Livewire\Agenda;
use App\Livewire\Dashboard;
use App\Livewire\PatientList;
use App\Livewire\PatientShow;
use App\Livewire\PrescriptionForm;
use App\Livewire\Settings;
use Illuminate\Support\Facades\Route;

// Root
Route::redirect('/', '/login');

// Public routes
Route::get('/confirm/{token}', [AppointmentConfirmationController::class, 'show'])->name('confirm.show');
Route::post('/confirm/{token}/confirm', [AppointmentConfirmationController::class, 'confirm'])->name('confirm.confirm');
Route::post('/confirm/{token}/reschedule', [AppointmentConfirmationController::class, 'reschedule'])->name('confirm.reschedule');

Route::get('/pre-consulta/{token}', [PreConsultationController::class, 'show'])->name('pre-consultation.show');
Route::post('/pre-consulta/{token}', [PreConsultationController::class, 'submit'])->name('pre-consultation.submit');
Route::get('/agendar/{slug}', [PublicBookingController::class, 'show'])->name('public.booking.show');
Route::post('/agendar/{slug}', [PublicBookingController::class, 'store'])->name('public.booking.store');

// Auth-protected routes
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::get('/agenda', Agenda::class)->name('agenda');

    // Patients
    Route::get('/pacientes', PatientList::class)->name('patients.index');
    Route::get('/pacientes/{id}', PatientShow::class)->name('patients.show');

    // Prescriptions
    Route::get('/receituario', [PrescriptionController::class, 'index'])->name('prescriptions.index');
    Route::get('/receituario/nova', PrescriptionForm::class)->name('prescriptions.create');
    Route::get('/receituario/{prescription}', [PrescriptionController::class, 'show'])->name('prescriptions.show');
    Route::get('/receituario/{prescription}/pdf', [PrescriptionController::class, 'pdf'])->name('prescriptions.pdf');

    // Settings
    Route::get('/configuracoes', Settings::class)->name('settings');

    // Profile
    Route::view('/perfil', 'profile')->name('profile');
});

require __DIR__.'/auth.php';
