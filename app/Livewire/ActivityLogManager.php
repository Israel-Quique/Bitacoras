<?php

namespace App\Livewire;

use App\Models\ActivityLog;
use Livewire\Component;
use Livewire\WithPagination;

class ActivityLogManager extends Component
{
    use WithPagination;

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('viewAny', ActivityLog::class), 403);
    }

    public function render()
    {
        $logs = ActivityLog::with('user')
            ->orderByDesc('fecha')
            ->orderByDesc('id')
            ->paginate(15);

        return view('livewire.activity-log-manager', [
            'logs' => $logs,
        ]);
    }
}

