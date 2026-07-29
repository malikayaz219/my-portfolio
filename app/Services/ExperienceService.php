<?php

namespace App\Services;

use App\Models\Experience;

class ExperienceService
{
    public function getAllExperiences()
    {
        return Experience::orderBy('start_date', 'desc')->get();
    }

    public function createExperience(array $data): Experience
    {
        return Experience::create($data);
    }

    public function updateExperience(Experience $experience, array $data): Experience
    {
        $experience->update($data);
        return $experience;
    }

    public function deleteExperience(Experience $experience): bool
    {
        return $experience->delete();
    }
}
