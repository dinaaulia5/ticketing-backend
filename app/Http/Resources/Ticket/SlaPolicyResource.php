<?php

namespace App\Http\Resources\Ticket;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SlaPolicyResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'priority' => $this->priority,
            'response_time' => $this->response_time,
            'response_time_formatted' => $this->formatMinutes($this->response_time),
            'resolution_time' => $this->resolution_time,
            'resolution_time_formatted' => $this->formatMinutes($this->resolution_time),
            'is_active' => (bool) $this->is_active,
            'total_tickets_count' => $this->whenCounted('trackings'),
            'running_tickets_count' => $this->trackings()->where('status', 'running')->count(),
            'breached_tickets_count' => $this->trackings()->where('status', 'breached')->count(),
            'achieved_tickets_count' => $this->trackings()->where('status', 'achieved')->count(),
            'created_at' => $this->created_at?->format('d/m/Y H:i'),
            'updated_at' => $this->updated_at?->format('d/m/Y H:i'),
        ];
    }

    protected function formatMinutes(?int $minutes): string
    {
        if (empty($minutes)) {
            return '-';
        }

        if ($minutes < 60) {
            return "{$minutes} Menit";
        }

        $hours = floor($minutes / 60);
        $remainingMinutes = $minutes % 60;

        if ($hours >= 24 && $remainingMinutes === 0) {
            $days = floor($hours / 24);
            return "{$hours} Jam ({$days} Hari Kerja)";
        }

        if ($remainingMinutes === 0) {
            return "{$hours} Jam";
        }

        return "{$hours} Jam {$remainingMinutes} Menit";
    }
}
