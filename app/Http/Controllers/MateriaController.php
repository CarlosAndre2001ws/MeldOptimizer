<?php

namespace App\Http\Controllers;

use App\Services\MateriaService;

class MateriaController extends Controller
{
    public function __construct(protected MateriaService $materiaService) {}

    /**
     * Lista os 7 tipos base de matéria.
     */
    public function index()
    {
        $base = $this->materiaService->getBaseMateriaList();

        // Converte para array de valores para o template
        $materiaList = array_values($base);

        return view('materia.index', compact('materiaList'));
    }

    /**
     * Exibe todos os grades de um tipo com preços de mercado.
     * Rota: GET /materia/{server}/{id}
     * {id} = ID do Grade I do tipo (ex: 5664 para Heaven's Eye)
     */
    public function prices(string $server, string $id)
    {
        $typeKey = $this->materiaService->resolveTypeKey((int) $id);

        if (!$typeKey) {
            abort(404, 'Materia type not found for ID: ' . $id);
        }

        $materiaList = $this->materiaService->getMateriaTypeData($typeKey, $server);

        return view('materia.materia', compact('materiaList', 'server', 'typeKey', 'id'));
    }
}
