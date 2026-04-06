<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\MateriaService;

class MateriaController extends Controller
{
    protected MateriaService $materiaService;

    public function __construct(MateriaService $materiaService)
    {
        $this->materiaService = $materiaService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index($server = 'North-America')
    {
        $materiaList = $this->materiaService->getMateriaDetails();

        return view('materia.index', [
            'materiaList' => $materiaList,
            'server' => $server,
        ]);
    }

    public function prices(Request $request) {
        // Allow user to pass a server query param, default to North-America
        $server = $request->query('server', 'North-America');

        $materiaList = $this->materiaService->getHeavensEyeData($server);

        return view('materia.materia', [
            'materiaList' => $materiaList,
            'server' => $server,
        ]);
    }
}
