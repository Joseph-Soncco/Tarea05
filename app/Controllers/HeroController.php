<?php

namespace App\Controllers;

use App\Models\HeroModel;
use CodeIgniter\RESTful\ResourceController;

class HeroController extends ResourceController
{
    protected $modelName = 'App\Models\HeroModel';
    protected $format = 'json';

    /**
     * Mostrar la vista de búsqueda de superhéroes
     */
    public function index()
    {
        return view('buscar');
    }

    /**
     * Endpoint para buscar superhéroes
     * GET /hero/search?q=nombre
     */
    public function search()
    {
        try {
            $searchTerm = $this->request->getGet('q');
            
            if (empty($searchTerm)) {
                return $this->respond([
                    'status' => 'error',
                    'message' => 'El término de búsqueda es requerido',
                    'data' => []
                ], 400);
            }

            $heroModel = new HeroModel();
            $heroes = $heroModel->searchHeroesComplete($searchTerm);

            return $this->respond([
                'status' => 'success',
                'message' => 'Búsqueda completada',
                'data' => $heroes,
                'count' => count($heroes)
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error en búsqueda de superhéroes: ' . $e->getMessage());
            
            return $this->respond([
                'status' => 'error',
                'message' => 'Error interno del servidor',
                'data' => []
            ], 500);
        }
    }

    /**
     * Endpoint para obtener información de un superhéroe específico
     * GET /hero/get/{id}
     */
    public function getHero($id = null)
    {
        try {
            if (empty($id) || !is_numeric($id)) {
                return $this->respond([
                    'status' => 'error',
                    'message' => 'ID de superhéroe inválido',
                    'data' => null
                ], 400);
            }

            $heroModel = new HeroModel();
            $hero = $heroModel->getCompleteHeroInfo($id);

            if (!$hero) {
                return $this->respond([
                    'status' => 'error',
                    'message' => 'Superhéroe no encontrado',
                    'data' => null
                ], 404);
            }

            return $this->respond([
                'status' => 'success',
                'message' => 'Superhéroe encontrado',
                'data' => $hero
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error al obtener superhéroe: ' . $e->getMessage());
            
            return $this->respond([
                'status' => 'error',
                'message' => 'Error interno del servidor',
                'data' => null
            ], 500);
        }
    }

    /**
     * Endpoint para obtener solo los poderes de un superhéroe (para PDF)
     * GET /hero/powers/{id}
     */
    public function getPowers($id = null)
    {
        try {
            if (empty($id) || !is_numeric($id)) {
                return $this->respond([
                    'status' => 'error',
                    'message' => 'ID de superhéroe inválido',
                    'data' => []
                ], 400);
            }

            $heroModel = new HeroModel();
            $hero = $heroModel->getHeroById($id);
            
            if (!$hero) {
                return $this->respond([
                    'status' => 'error',
                    'message' => 'Superhéroe no encontrado',
                    'data' => []
                ], 404);
            }

            $powers = $heroModel->getHeroPowers($id);

            return $this->respond([
                'status' => 'success',
                'message' => 'Poderes obtenidos',
                'data' => [
                    'hero_name' => $hero['superhero_name'],
                    'full_name' => $hero['full_name'],
                    'powers' => $powers
                ]
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error al obtener poderes: ' . $e->getMessage());
            
            return $this->respond([
                'status' => 'error',
                'message' => 'Error interno del servidor',
                'data' => []
            ], 500);
        }
    }
}
