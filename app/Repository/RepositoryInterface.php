<?php

namespace App\Repository;

interface RepositoryInterface
{
    public function getAll($perPage = 0);

    public function getById($id);

    public function create(array $content);

    public function update($id, array $content);

    public function delete($id);
}
