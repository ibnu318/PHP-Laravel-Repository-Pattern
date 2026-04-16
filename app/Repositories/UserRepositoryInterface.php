<?php

namespace App\Repositories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Collection;

interface UserRepositoryInterface
{
    public function all(): Collection;

    public function create(array $data): ?Project;

    public function update(array $data, int $id): int;

    public function delete(int $id): bool;

    public function find(int $id): ?Project;
}