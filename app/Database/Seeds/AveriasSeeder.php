<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AveriasSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'cliente'    => 'Juan Pérez',
                'problema'   => 'No funciona el aire acondicionado en la oficina principal',
                'fecha_hora' => '2024-10-17 09:30:00',
                'status'     => 'pendiente',
            ],
            [
                'cliente'    => 'María González',
                'problema'   => 'Falla en el sistema eléctrico del segundo piso',
                'fecha_hora' => '2024-10-17 11:15:00',
                'status'     => 'pendiente',
            ],
            [
                'cliente'    => 'Carlos Rodríguez',
                'problema'   => 'Problema con la conexión de internet en sala de juntas',
                'fecha_hora' => '2024-10-16 14:45:00',
                'status'     => 'solucionado',
            ],
        ];

        // Insertar los datos
        $this->db->table('averias')->insertBatch($data);
    }
}
