<?php

namespace App\Controllers;

use App\Models\AveriasModel;
use CodeIgniter\Controller;

class AveriasController extends BaseController
{
    protected $averiasModel;

    public function __construct()
    {
        $this->averiasModel = new AveriasModel();
    }

    /**
     * Mostrar lista de averías pendientes
     */
    public function index()
    {
        // Obtener solo las averías pendientes
        $averias = $this->averiasModel->getAverisPendientes();
        
        $data = [
            'title' => 'Averías Pendientes',
            'averias' => $averias
        ];

        return view('averias/listar', $data);
    }


    /**
     * Mostrar averías solucionadas
     */
    public function solucionadas()
    {
        return view('averias/solucionado');
    }




    /**
     * API: Registrar nueva avería (JSON)
     */
    public function agregarRegistro()
    {
        $this->response->setContentType('application/json');
        $data = $this->request->getJSON();

        // Validación de datos
        if (empty($data->cliente) || empty($data->problema) || empty($data->fecha_hora)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Todos los campos son obligatorios'
            ]);
        }

        $newRecord = [
            'cliente'    => trim($data->cliente),
            'problema'   => trim($data->problema),
            'fecha_hora' => $data->fecha_hora,
            'status'     => 'pendiente'
        ];

        try {
            $this->averiasModel->insert($newRecord);
            $insertedId = $this->averiasModel->getInsertID();
            
            // Preparar respuesta JSON
            $response = [
                'success' => true,
                'id'      => $insertedId,
                'message' => 'Avería registrada correctamente'
            ];
            
            
            return $this->response->setJSON($response);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error al guardar la avería: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * API: Obtener averías pendientes en formato JSON
     */
    public function listarAverias()
    {
        $this->response->setContentType('application/json');
        $averias = $this->averiasModel->getAverisPendientes();
        
        return $this->response->setJSON($averias);
    }

    /**
     * API: Obtener averías solucionadas en formato JSON
     */
    public function listarSolucionadas()
    {
        $this->response->setContentType('application/json');
        $averias = $this->averiasModel->getAveriasSolucionadas();
        
        return $this->response->setJSON($averias);
    }

    /**
     * API: Marcar avería como solucionada (JSON)
     */
    public function marcarAtendida($id)
    {
        $this->response->setContentType('application/json');
        
        try {
            $result = $this->averiasModel->marcarSolucionado($id);
            
            if ($result) {
                
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Avería marcada como solucionada'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'No se pudo actualizar la avería'
                ]);
            }
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error al actualizar la avería: ' . $e->getMessage()
            ]);
        }
    }

}
