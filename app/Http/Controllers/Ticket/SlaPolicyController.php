<?php

namespace App\Http\Controllers\Ticket;

use App\Enums\MessageType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Ticket\SlaPolicyRequest;
use App\Http\Resources\Ticket\SlaPolicyResource;
use App\Models\Ticket\SlaPolicy;
use App\Models\Ticket\TicketSlaTracking;
use App\Supports\Pages\Ticket\SlaPolicyPage;
use Illuminate\Http\RedirectResponse;
use Inertia\Response;
use Throwable;

class SlaPolicyController extends Controller
{
    /**
     * Display a listing of the SLA policies and monitoring summary.
     */
    public function index(): Response
    {
        $priorityOrder = ['critical', 'high', 'medium', 'low'];

        $policies = SlaPolicy::query()
            ->withCount('trackings')
            ->get()
            ->sortBy(function ($policy) use ($priorityOrder) {
                $pos = array_search($policy->priority, $priorityOrder);
                return $pos !== false ? $pos : 99;
            })
            ->values();

        // Statistik SLA Perusahaan
        $totalRunning = TicketSlaTracking::where('status', 'running')->count();
        $totalBreached = TicketSlaTracking::where('status', 'breached')->count();
        $totalAchieved = TicketSlaTracking::where('status', 'achieved')->count();
        $totalClosedOrResolved = $totalAchieved + $totalBreached;

        $complianceRate = $totalClosedOrResolved > 0
            ? round(($totalAchieved / $totalClosedOrResolved) * 100, 1)
            : 100.0;

        return inertia('Tickets/SlaPolicy/Index', [
            'pageSettings' => fn() => SlaPolicyPage::index(),
            'items' => fn() => SlaPolicyPage::breadcrumbs(),
            'policies' => fn() => SlaPolicyResource::collection($policies),
            'stats' => fn() => [
                'total_policies' => $policies->count(),
                'active_policies' => $policies->where('is_active', true)->count(),
                'total_running' => $totalRunning,
                'total_breached' => $totalBreached,
                'total_achieved' => $totalAchieved,
                'compliance_rate' => $complianceRate,
            ],
        ]);
    }

    /**
     * Update the specified SLA policy.
     */
    public function update(SlaPolicyRequest $request, string $id): RedirectResponse
    {
        try {
            $policy = SlaPolicy::query()->findOrFail($id);

            $policy->update([
                'name' => $request->name,
                'description' => $request->description,
                'priority' => $request->priority,
                'response_time' => (int) $request->response_time,
                'resolution_time' => (int) $request->resolution_time,
                'is_active' => $request->boolean('is_active', true),
            ]);

            flashMessage(MessageType::UPDATED->message('Kebijakan SLA'));

            return to_route('sla-policies.index');
        } catch (Throwable $e) {
            flashMessage(MessageType::ERROR->message(error: $e->getMessage()), 'error');
            return to_route('sla-policies.index');
        }
    }

    /**
     * Toggle the active status of the SLA policy.
     */
    public function toggle(string $id): RedirectResponse
    {
        try {
            $policy = SlaPolicy::query()->findOrFail($id);
            $policy->update([
                'is_active' => !$policy->is_active,
            ]);

            $statusText = $policy->is_active ? 'diaktifkan' : 'dinonaktifkan';
            flashMessage("Kebijakan SLA {$policy->name} berhasil {$statusText}.");

            return to_route('sla-policies.index');
        } catch (Throwable $e) {
            flashMessage(MessageType::ERROR->message(error: $e->getMessage()), 'error');
            return to_route('sla-policies.index');
        }
    }
}
