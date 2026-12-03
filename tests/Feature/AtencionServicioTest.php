<?php

use App\Models\Atencion;
use App\Models\AtencionServicio;
use App\Models\Paciente;
use App\Models\Podologo;
use App\Models\Servicio;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Sanctum\Sanctum;
use Symfony\Component\HttpFoundation\Response;

uses(RefreshDatabase::class);
uses(WithFaker::class);

test('index', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);  // Ejecuta el seeder de roles

    Sanctum::actingAs(User::factory()->create()->assignRole('Administrador'));  // Simula un usuario autenticado con el rol de Administrador

    // Crear datos relacionados
    $servicio = Servicio::factory()->create();
    $paciente = Paciente::factory()->create();
    $atencion = Atencion::factory()->create(['paciente_id' => $paciente->id]);

    // Crear servicios realizados
    AtencionServicio::factory(3)->create([
        'atencion_id' => $atencion->id,
        'servicio_id' => $servicio->id,
    ]);

    $response = $this->getJson('/api/atencionservicio');  // Realiza una solicitud GET a la ruta /api/atencionservicio

    $response->assertStatus(Response::HTTP_OK)  // Verificar que el estado de la respuesta sea 200 OK
        ->assertJsonCount(3, 'data');  // Verificar que haya 3 servicios realizados en la respuesta
});

test('show', function () {  // Muestra un servicio realizado específico
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);  // Ejecuta el seeder de roles

    Sanctum::actingAs(User::factory()->create()->assignRole('Administrador'));  // Simula un usuario autenticado con el rol de Administrador

    // Crear datos relacionados
    $servicio = Servicio::factory()->create();
    $paciente = Paciente::factory()->create();
    $atencion = Atencion::factory()->create(['paciente_id' => $paciente->id]);

    $atencionServicio = AtencionServicio::factory()->create([
        'atencion_id' => $atencion->id,
        'servicio_id' => $servicio->id,
    ]);

    $response = $this->getJson("/api/atencionservicio/{$atencionServicio->id}");  // Realiza una solicitud GET a la ruta /api/atencionservicio/{id}

    $response->assertStatus(Response::HTTP_OK);  // Verificar que el estado de la respuesta sea 200 OK
});

test('store', function () {  // Crea un nuevo servicio realizado
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);  // Ejecuta el seeder de roles

    Sanctum::actingAs(User::factory()->create()->assignRole('Podologo'));  // Simula un usuario autenticado con el rol de Podologo

    // Crear datos relacionados
    $podologo = Podologo::factory()->create();
    $servicio = Servicio::factory()->create();
    $paciente = Paciente::factory()->create();
    $atencion = Atencion::factory()->create(['paciente_id' => $paciente->id]);

    $data = [  // Datos del nuevo servicio realizado
        'atencion_id' => $atencion->id,
        'servicio_id' => $servicio->id,
        'podologo_id' => $podologo->id,
        'cantidad' => 1,
        'precio_unitario' => 500,
        'subtotal' => 500,
        'comision' => 100,
    ];

    $response = $this->postJson('/api/atencionservicio/', $data);  // Realiza una solicitud POST a la ruta /api/atencionservicio

    $response->assertStatus(Response::HTTP_CREATED);  // Verificar que el estado de la respuesta sea 201 Created

    // Verificar que se haya creado el registro
    $this->assertDatabaseHas('atencion_servicios', [
        'atencion_id' => $atencion->id,
        'servicio_id' => $servicio->id,
    ]);
});

test('update', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);  // Ejecuta el seeder de roles

    Sanctum::actingAs(User::factory()->create()->assignRole('Editor'));  // Simula un usuario autenticado con el rol de Editor

    // Crear datos relacionados
    $atencionServicio = AtencionServicio::factory()->create();

    $data = [   // Datos actualizados del servicio realizado
        'atencion_id' => $atencionServicio->atencion_id,
        'servicio_id' => $atencionServicio->servicio_id,
        'podologo_id' => $atencionServicio->podologo_id,
        'cantidad' => 2,
        'precio_unitario' => 600,
        'subtotal' => 1200,
        'comision' => 240,
    ];

    $response = $this->putJson("/api/atencionservicio/{$atencionServicio->id}", $data);  // Realiza una solicitud PUT a la ruta /api/atencionservicio/{id}

    $response->assertStatus(Response::HTTP_OK);  // Verificar que el estado de la respuesta sea 200 OK

    // Verificar que se haya actualizado el registro
    $this->assertDatabaseHas('atencion_servicios', [
        'id' => $atencionServicio->id,
        'cantidad' => 2,
    ]);
});

test('destroy', function () {  // Elimina un servicio realizado
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);  // Ejecuta el seeder de roles

    $user = User::factory()->create()->assignRole('Administrador');  // Crear usuario con rol Administrador
    Sanctum::actingAs($user);  // Simula un usuario autenticado con el rol de Administrador

    // Crear datos relacionados
    $servicio = Servicio::factory()->create();
    $paciente = Paciente::factory()->create();
    $atencion = Atencion::factory()->create(['paciente_id' => $paciente->id]);

    $atencionServicio = AtencionServicio::factory()->create([
        'atencion_id' => $atencion->id,
        'servicio_id' => $servicio->id,
    ]);

    $atencionServicioId = $atencionServicio->id;

    $response = $this->deleteJson("/api/atencionservicio/{$atencionServicioId}");  // Realiza una solicitud DELETE a la ruta /api/atencionservicio/{id}

    if ($response->status() !== Response::HTTP_NO_CONTENT) {
        $this->fail("Expected status 204 but got {$response->status()}. Response: ".$response->getContent());
    }

    // Verificar que se haya eliminado el registro buscándolo en la base de datos
    $this->assertNull(AtencionServicio::find($atencionServicioId));
});

test('destroy_podologo', function () {  // Intenta eliminar un servicio realizado con un usuario con rol Podologo
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);  // Ejecuta el seeder de roles

    Sanctum::actingAs(User::factory()->create()->assignRole('Podologo'));  // Simula un usuario autenticado con el rol de Podologo

    // Crear datos relacionados
    $servicio = Servicio::factory()->create();
    $paciente = Paciente::factory()->create();
    $atencion = Atencion::factory()->create(['paciente_id' => $paciente->id]);

    $atencionServicio = AtencionServicio::factory()->create([
        'atencion_id' => $atencion->id,
        'servicio_id' => $servicio->id,
    ]);

    $response = $this->deleteJson("/api/atencionservicio/{$atencionServicio->id}");  // Realiza una solicitud DELETE a la ruta /api/atencionservicio/{id}

    $response->assertStatus(Response::HTTP_FORBIDDEN);  // Verificar que el estado de la respuesta sea 403 Forbidden
});

test('destroy_lector', function () {  // Intenta eliminar un servicio realizado con un usuario con rol Lector
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);  // Ejecuta el seeder de roles

    Sanctum::actingAs(User::factory()->create()->assignRole('Lector'));  // Simula un usuario autenticado con el rol de Lector

    // Crear datos relacionados
    $servicio = Servicio::factory()->create();
    $paciente = Paciente::factory()->create();
    $atencion = Atencion::factory()->create(['paciente_id' => $paciente->id]);

    $atencionServicio = AtencionServicio::factory()->create([
        'atencion_id' => $atencion->id,
        'servicio_id' => $servicio->id,
    ]);

    $response = $this->deleteJson("/api/atencionservicio/{$atencionServicio->id}");  // Realiza una solicitud DELETE a la ruta /api/atencionservicio/{id}

    $response->assertStatus(Response::HTTP_FORBIDDEN);  // Verificar que el estado de la respuesta sea 403 Forbidden
});
