<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SUsuarios extends Seeder
{
    public function run()
    {
        //1. Registro(s)
        $data = [
            [
                'apellidos' => 'Apolaya Schrader',
                'nombres' => 'Mariana Fernanda',
                'nomusuario' => 'jmariana',
                'claveacceso' => password_hash('Admin780*', PASSWORD_DEFAULT),
                'nivelacceso' => 'ADMIN',
                'create_at' => date('Y-m-d H:i:s'),
                'update_at' => null
            ],
            [
                'apellidos' => 'Apolaya Schrader',
                'nombres' => 'Brandy Marella',
                'nomusuario' => 'jbrandy',
                'claveacceso' => password_hash('User780*', PASSWORD_DEFAULT),
                'nivelacceso' => 'USER',
                'create_at' => date('Y-m-d H:i:s'),
                'update_at' => null
            ]
        ];

        //2. Insert en la tabla
        $this->db->table('usuarios')->insertBatch( $data);
    }
}
