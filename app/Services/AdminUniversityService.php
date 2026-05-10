<?php

namespace App\Services;

use App\Models\University;

class AdminUniversityService
{
    /**
     * @return array<string, mixed>
     */
    public function getIndexData(): array
    {
        return [
            'universities' => University::query()
                ->withCount('applications')
                ->orderBy('name')
                ->paginate(10),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function store(array $data): University
    {
        return University::create($data);
    }

    public function findOrFail(int $universityId): University
    {
        return University::findOrFail($universityId);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(int $universityId, array $data): University
    {
        $university = $this->findOrFail($universityId);
        $university->update($data);

        return $university->fresh();
    }
}
