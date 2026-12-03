<?php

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

    Servicio::factory(3)->create();  // Crear 3 servicios

    $response = $this->getJson('/api/servicio');  // Realiza una solicitud GET a la ruta /api/servicio

    $response->assertStatus(Response::HTTP_OK)  // Verificar que el estado de la respuesta sea 200 OK
        ->assertJsonCount(3);  // Verificar que haya 3 servicios en la respuesta (sin estructura de 'data')
});

test('show', function () {  // Muestra un servicio específico
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);  // Ejecuta el seeder de roles

    Sanctum::actingAs(User::factory()->create()->assignRole('Administrador'));  // Simula un usuario autenticado con el rol de Administrador

    $servicio = Servicio::factory()->create();  // Crear un servicio

    $response = $this->getJson("/api/servicio/{$servicio->id}");  // Realiza una solicitud GET a la ruta /api/servicio/{id}

    $response->assertStatus(Response::HTTP_OK);  // Verificar que el estado de la respuesta sea 200 OK
});

test('store', function () {  // Crea un nuevo servicio
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);  // Ejecuta el seeder de roles

    Sanctum::actingAs(User::factory()->create()->assignRole('Administrador'));  // Simula un usuario autenticado con el rol de Administrador

    $data = [  // Datos del nuevo servicio
        'nombre' => $this->faker->sentence(3),
        'precio' => $this->faker->numberBetween(100, 2500),
        'porcentaje_comision' => $this->faker->numberBetween(5, 25),
        'descripcion' => $this->faker->sentence,
    ];

    $response = $this->postJson('/api/servicio/', $data);  // Realiza una solicitud POST a la ruta /api/servicio

    $response->assertStatus(Response::HTTP_CREATED);  // Verificar que el estado de la respuesta sea 201 Created

    // Verificar que se haya creado el registro
    $this->assertDatabaseHas('servicios', ['nombre' => $data['nombre']]);
});

test('update', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);  // Ejecuta el seeder de roles

    Sanctum::actingAs(User::factory()->create()->assignRole('Administrador'));  // Simula un usuario autenticado con el rol de Administrador

    $servicio = Servicio::factory()->create();  // Crear un servicio

    $data = [   // Datos actualizados del servicio
        'nombre' => 'Servicio Actualizado',
        'precio' => 500,
        'porcentaje_comision' => 20,
    ];

    $response = $this->putJson("/api/servicio/{$servicio->id}", $data);  // Realiza una solicitud PUT a la ruta /api/servicio/{id}

    $response->assertStatus(Response::HTTP_OK);  // Verificar que el estado de la respuesta sea 200 OK

    // Verificar que se haya actualizado el registro
    $this->assertDatabaseHas('servicios', [
        'nombre' => 'Servicio Actualizado',
        'precio' => 500,
    ]);
});

test('destroy', function () {  // Elimina un servicio
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);  // Ejecuta el seeder de roles

    Sanctum::actingAs(User::factory()->create()->assignRole('Administrador'));  // Simula un usuario autenticado con el rol de Administrador

    $servicio = Servicio::factory()->create();  // Crear un servicio

    $response = $this->deleteJson("/api/servicio/{$servicio->id}");  // Realiza una solicitud DELETE a la ruta /api/servicio/{id}

    $response->assertStatus(Response::HTTP_NO_CONTENT);  // Verificar que el estado de la respuesta sea 204 No Content

    // Verificar que se haya eliminado el registro
    $this->assertDatabaseMissing('servicios', ['id' => $servicio->id]);
});

test('destroy_editor', function () {  // Intenta eliminar un servicio con un usuario con rol Editor
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);  // Ejecuta el seeder de roles

    Sanctum::actingAs(User::factory()->create()->assignRole('Editor'));  // Simula un usuario autenticado con el rol de Editor

    $servicio = Servicio::factory()->create();  // Crear un servicio

    $response = $this->deleteJson("/api/servicio/{$servicio->id}");  // Realiza una solicitud DELETE a la ruta /api/servicio/{id}

    $response->assertStatus(Response::HTTP_FORBIDDEN);  // Verificar que el estado de la respuesta sea 403 Forbidden
});

test('destroy_lector', function () {  // Intenta eliminar un servicio con un usuario con rol Lector
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);  // Ejecuta el seeder de roles

    Sanctum::actingAs(User::factory()->create()->assignRole('Lector'));  // Simula un usuario autenticado con el rol de Lector

    $servicio = Servicio::factory()->create();  // Crear un servicio

    $response = $this->deleteJson("/api/servicio/{$servicio->id}");  // Realiza una solicitud DELETE a la ruta /api/servicio/{id}

    $response->assertStatus(Response::HTTP_FORBIDDEN);  // Verificar que el estado de la respuesta sea 403 Forbidden
});
