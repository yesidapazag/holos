<?php

namespace App\Repository;

use App\Models\Conversion;
use Illuminate\Pagination\LengthAwarePaginator;

class ConversionRepository
{
    private Conversion $model;

    public function __construct(Conversion $conversion)
    {
        $this->model = $conversion;
    }

    public static function getInstance(): Conversion
    {
        return new Conversion();
    }
    public function getById(int $id) : Conversion | null{
        return $this->model->find($id);
    }
    public function listPagination(string $productSearch) : LengthAwarePaginator {
        return $this->model->whereHas('producto', function($q) use ($productSearch){
            $q->when(!empty($productSearch), function($qq) use ($productSearch){
                $qq->search($productSearch);
            });
        })->with(['producto','unidadOrigen','unidadDestino'])
        ->orderBy('id', 'desc')
        ->paginate(10);
    }
}