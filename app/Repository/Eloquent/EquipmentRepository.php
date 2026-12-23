<?php

namespace App\Repository\Eloquent;

use App\Models\Equipment;
use App\Repository\EquipmentRepositoryInterface;
use Illuminate\Support\Facades\DB;

// Référence : Theorie_-_Repository(2).pdf
// Référence : Theorie_-_Laravel_BD_-_Partie_1(2).pdf
// Adaptation avec l'assistance de ChatGPT.

class EquipmentRepository extends BaseRepository implements EquipmentRepositoryInterface
{
    public function __construct(Equipment $equipment)
    {
        parent::__construct($equipment);
    }

    public function create(array $content)
    {
        return DB::transaction(function () use ($content) {

            $sports = $content['sports'];
            unset($content['sports']);

            $equipment = parent::create($content);

            $equipment->sports()->attach($sports);

            return $equipment;
        });
    }

    public function update($id, array $content)
    {
        return DB::transaction(function () use ($id, $content) {

            $sports = $content['sports'];
            unset($content['sports']);

            $equipment = parent::update($id, $content);

            $equipment->sports()->sync($sports);

            return $equipment;
        });
    }

    public function delete($id)
    {
        return DB::transaction(function () use ($id) {

            $equipment = $this->getById($id);

            if ($equipment->rentals()->exists()) {
                return false;
            }

            $equipment->sports()->detach();

            return parent::delete($id);
        });
    }
}
