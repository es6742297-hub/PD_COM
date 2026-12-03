<?php

namespace Database\Seeders;

use App\Models\Atencion;
use App\Models\AtencionServicio;
use App\Models\NominaSemanal;
use App\Models\Paciente;
use App\Models\Podologo;
use App\Models\Servicio;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Crear roles
        $this->call(RolSeeder::class);

        // Crear usuarios con roles
        User::factory()->create([
            'name' => 'Samantha Lopez',
            'email' => 'Admin@gmail.com',
        ])->assignRole('Administrador');

        User::factory()->create([
            'name' => 'Claudio Olvera',
            'email' => 'editor@gmail.com',
        ])->assignRole('Editor');

        User::factory()->create([
            'name' => 'Andrea',
            'email' => 'lector@gmail.com',
        ])->assignRole('Lector');

        // Crear servicios con nombre, precio y porcentaje de comisión
        $servicios = [
            ['nombre' => 'Corte de uñas', 'precio' => 170, 'comision' => 20],
            ['nombre' => 'Servicio completo', 'precio' => 340, 'comision' => 15],
            ['nombre' => 'Servicio más gel', 'precio' => 390, 'comision' => 15],
            ['nombre' => 'Servicio tercera edad', 'precio' => 275, 'comision' => 15],
            ['nombre' => 'Servicio más gel tercera edad', 'precio' => 340, 'comision' => 15],
            ['nombre' => 'Gel y corte', 'precio' => 255, 'comision' => 20],
            ['nombre' => 'Pedicure niños', 'precio' => 105, 'comision' => 10],
            ['nombre' => 'Uña encarnada', 'precio' => 300, 'comision' => 15],
            ['nombre' => 'Matecectomia', 'precio' => 1960, 'comision' => 25],
            ['nombre' => 'Gel en manos', 'precio' => 75, 'comision' => 5],
            ['nombre' => 'Gel con diseño', 'precio' => 150, 'comision' => 7],
            ['nombre' => 'Curación', 'precio' => 105, 'comision' => 5],
            ['nombre' => 'Laser para onicomicosis - Paquete 1', 'precio' => 2350, 'comision' => 20],
            ['nombre' => 'Laser para onicomicosis - Paquete 2', 'precio' => 2460, 'comision' => 20],
            ['nombre' => 'Laser para onicomicosis - Paquete 3', 'precio' => 1590, 'comision' => 15],
            ['nombre' => 'Laser para onicomicosis - Paquete 4', 'precio' => 870, 'comision' => 10],
            // Servicios adicionales
            ['nombre' => 'Masaje de pies relajante', 'precio' => 200, 'comision' => 15],
            ['nombre' => 'Tratamiento humectante intensivo', 'precio' => 185, 'comision' => 12],
            ['nombre' => 'Exfoliación de pies', 'precio' => 150, 'comision' => 10],
            ['nombre' => 'Aplicación de esmalte permanente', 'precio' => 220, 'comision' => 18],
            ['nombre' => 'Remoción de esmalte gel', 'precio' => 85, 'comision' => 8],
            ['nombre' => 'Tratamiento antiinflamatorio', 'precio' => 180, 'comision' => 15],
            ['nombre' => 'Pedicure deportivo', 'precio' => 175, 'comision' => 15],
            ['nombre' => 'Servicio de manicura completa', 'precio' => 280, 'comision' => 15],
            ['nombre' => 'Tratamiento regenerador de talones', 'precio' => 210, 'comision' => 16],
            ['nombre' => 'Servicio de spa para pies', 'precio' => 350, 'comision' => 18],
        ];

        foreach ($servicios as $servicio) {
            Servicio::create([
                'nombre' => $servicio['nombre'],
                'descripcion' => $servicio['nombre'],
                'precio' => $servicio['precio'],
                'porcentaje_comision' => $servicio['comision'],
                'duracion_minutos' => 30,
                'activo' => true,
            ]);
        }

        // Crear podólogos con roles de Podologo
        $podologos = Podologo::factory(3)->create();
        foreach ($podologos as $podologo) {
            User::factory()->create([
                'name' => $podologo->nombre.' '.$podologo->apellidos,
                'email' => strtolower(str_replace(' ', '.', $podologo->nombre.' '.$podologo->apellidos)).'@podologo.com',
            ])->assignRole('Podologo');
        }

        // Crear pacientes
        $pacientes = Paciente::factory(30)->create();

        // Crear atenciones con servicios realizados
        $serviciosAll = Servicio::all();
        foreach (range(1, 60) as $_) {
            $atencion = Atencion::factory()->create(['paciente_id' => $pacientes->random()->id]);
            $total = 0;

            foreach ($serviciosAll->random(rand(1, 3)) as $servicio) {
                $podologo = $podologos->random();
                $cantidad = rand(1, 2);
                $subtotal = $servicio->precio * $cantidad;
                $total += $subtotal;

                AtencionServicio::create([
                    'atencion_id' => $atencion->id,
                    'servicio_id' => $servicio->id,
                    'podologo_id' => $podologo->id,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $servicio->precio,
                    'subtotal' => $subtotal,
                    'comision' => round($subtotal * $servicio->porcentaje_comision / 100, 2),
                ]);
            }

            $atencion->update(['total' => $total]);
        }

        // Crear nóminas semanales
        foreach ($podologos as $podologo) {
            NominaSemanal::factory()->create(['podologo_id' => $podologo->id]);
        }
    }
}
