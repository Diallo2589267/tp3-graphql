<?php

namespace App\Repository\Eloquent;

use App\Repository\RepositoryInterface;
use Illuminate\Database\Eloquent\Model;

// Référence : Theorie_-_Repository(2).pdf
// Harmonisation des contributions Yvan et Mamadou
// avec l'assistance de ChatGPT.

class BaseRepository implements RepositoryInterface
{
    protected Model $model;

    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    public function getAll($perPage = 0)
    {
        if ($perPage > 0) {
            return $this->model->paginate($perPage);
        }

        return $this->model->all();
    }

    public function getById($id)
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $content)
    {
        return $this->model->create($content);
    }

    public function update($id, array $content)
    {
        $item = $this->getById($id);

        $item->update($content);

        return $item;
    }

    public function delete($id)
    {
        $item = $this->getById($id);

        return $item->delete();
    }
}
