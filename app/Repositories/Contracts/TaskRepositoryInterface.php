<?php

namespace App\Repositories\Contracts;

interface TaskRepositoryInterface
{
    public function allWithFilters(array $filters);
    public function findById(int $id);
    public function create(array $data);
    public function update(int $id, array $data);
    public function updateStatus(int $id, string $status);
    public function attachDependencies(int $taskId, array $dependencyIds);
    public function dependenciesCompleted(int $taskId): bool;
}
