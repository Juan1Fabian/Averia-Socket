<?php

namespace App\Models;

use CodeIgniter\Model;

class AveriasModel extends Model
{
    protected $table = 'averias';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'cliente',
        'problema', 
        'fecha_hora',
        'status'
    ];

    // Dates
    protected $useTimestamps = false;

    // Validation
    protected $validationRules = [
        'cliente' => 'required|max_length[50]',
        'problema' => 'required|max_length[100]',
        'fecha_hora' => 'required|valid_date',
        'status' => 'required|in_list[pendiente,solucionado]'
    ];
    protected $validationMessages = [
        'cliente' => [
            'required' => 'El nombre del cliente es obligatorio',
            'max_length' => 'El nombre del cliente no puede exceder 50 caracteres'
        ],
        'problema' => [
            'required' => 'La descripción del problema es obligatoria',
            'max_length' => 'La descripción del problema no puede exceder 100 caracteres'
        ],
        'fecha_hora' => [
            'required' => 'La fecha y hora son obligatorias',
            'valid_date' => 'Debe proporcionar una fecha válida'
        ],
        'status' => [
            'required' => 'El estado es obligatorio',
            'in_list' => 'El estado debe ser pendiente o solucionado'
        ]
    ];
    protected $skipValidation = false;
    protected $cleanValidationRules = true;



    public function getAverisPendientes()
    {
        return $this->where('status', 'pendiente')
                   ->orderBy('fecha_hora', 'DESC')
                   ->findAll();
    }


    public function getAveriasSolucionadas()
    {
        return $this->where('status', 'solucionado')
                   ->orderBy('fecha_hora', 'DESC')
                   ->findAll();
    }



    public function marcarSolucionado($id)
    {
        return $this->update($id, ['status' => 'solucionado']);
    }
}
