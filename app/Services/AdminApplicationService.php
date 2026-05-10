<?php

namespace App\Services;

use App\Models\Application;
use Illuminate\Http\Request;

class AdminApplicationService
{
    /**
     * @return array<string, mixed>
     */
    public function getIndexData(Request $request): array
    {
        $status = $request->string('status')->toString();

        $applications = Application::query()
            ->with(['student.user', 'assistant.user', 'university'])
            ->when($status !== '', function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return [
            'applications' => $applications,
            'statusOptions' => ['draft', 'submitted', 'in_review', 'accepted', 'rejected'],
            'selectedStatus' => $status,
        ];
    }

    public function findOrFail(int $applicationId): Application
    {
        return Application::query()
            ->with(['student.user', 'assistant.user', 'university', 'documents', 'messages.sender', 'messages.receiver'])
            ->findOrFail($applicationId);
    }
}
