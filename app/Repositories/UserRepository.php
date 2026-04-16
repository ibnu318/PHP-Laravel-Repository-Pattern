<?php

namespace App\Repositories;

use App\Models\Project;
use \Illuminate\Database\Eloquent\Collection;

class UserRepository implements UserRepositoryInterface
{
    public function all(): Collection
    {
        return Project::all();
    }

    public function create(array $data): ?Project
    {
        return Project::create($data);
    }

    public function update(array $data, int $id): int
    {
        $project = Project::findOrFail($id);

        return $project->update($data);
    }

    public function delete(int $id): bool
    {
        $project = Project::findOrFail($id);

        return $project->delete();
    }

    public function find(int $id): ?Project
    {
        return Project::find($id);
    }
}