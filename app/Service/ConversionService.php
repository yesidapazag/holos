<?php

namespace App\Service;

use App\Models\Conversion;
use App\Repository\ConversionRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class ConversionService
{
    private ConversionRepository $conversionRepository;

    public function __construct(ConversionRepository $conversionRepository)
    {
        $this->conversionRepository = $conversionRepository;
    }

    public function getInstance() : Conversion {
        return $this->conversionRepository->getInstance();
    }
    public function getById(int $id) : Conversion | null{
        return $this->conversionRepository->getById($id);
    }
    public function listPagination(string $search) : LengthAwarePaginator {
        return $this->conversionRepository->listPagination(productSearch : $search);
    }
    public function store(Conversion $conversion) : array {
        DB::beginTransaction();

        try {

            if(!is_null($conversion->id) && $conversion->id != ""){
                $message = "Actualizado con exito";
            }else{
                $message = "Registrado con exito";
            }

            $conversion->save();

            $resp["type"] = 'success';
            $resp["message"] = $message;

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $resp["type"] = 'error';
            $resp["message"] = 'No se pudo guardar los datos'. $e->getMessage();
        }
        return $resp;
        
    }
}