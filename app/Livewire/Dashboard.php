<?php

namespace App\Livewire;

use App\Services\DashboardService;
use Livewire\Component;

class Dashboard extends Component
{
    public array $stats = [];
    public array $chartData = [];
    public array $todayAppointments = [];
    public array $alerts = [];
    public int $totalPatients = 0;

    public function mount(DashboardService $service): void
    {
        $user = auth()->user();
        $this->stats             = $service->getMonthlyStats($user);
        $this->chartData         = $service->getLast30DaysChart($user);
        $this->todayAppointments = $service->getTodayAppointments($user)->toArray();
        $pendingAlerts           = $service->getPendingAlerts($user);
        $this->alerts            = [
            'pending_requests' => $pendingAlerts['pending_requests']->toArray(),
            'unconfirmed'  => $pendingAlerts['unconfirmed']->toArray(),
            'recent_confirmed' => $pendingAlerts['recent_confirmed']->toArray(),
            'today_missed' => $pendingAlerts['today_missed']->toArray(),
        ];
        $this->totalPatients = $service->getTotalPatients($user);
    }

    public function filterAgenda(string $status): void
    {
        $this->redirect(route('agenda', ['status' => $status]));
    }

    public function render(): \Illuminate\View\View
    {
        return view('livewire.dashboard')
            ->layout('layouts.app', ['title' => 'Dashboard']);
    }
}
