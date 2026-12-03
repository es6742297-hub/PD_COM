<?php

use App\Models\Podologo;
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

    Podologo::factory(3)->create();  // Crear 3 podólogos

    $response = $this->getJson('/api/podologo');  // Realiza una solicitud GET a la ruta /api/podologo

    $response->assertStatus(Response::HTTP_OK)  // Verificar que el estado de la respuesta sea 200 OK
        ->assertJsonCount(3, 'data');  // Verificar que haya 3 podólogos en la respuesta
});

test('show', function () {  // Muestra un podólogo específico
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);  // Ejecuta el seeder de roles

    Sanctum::actingAs(User::factory()->create()->assignRole('Administrador'));  // Simula un usuario autenticado con el rol de Administrador

    $podologo = Podologo::factory()->create();  // Crear un podólogo

    $response = $this->getJson("/api/podologo/{$podologo->id}");  // Realiza una solicitud GET a la ruta /api/podologo/{id}

    $response->assertStatus(Response::HTTP_OK);  // Verificar que el estado de la respuesta sea 200 OK
});

test('store', function () {  // Crea un nuevo podólogo
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);  // Ejecuta el seeder de roles

    Sanctum::actingAs(User::factory()->create()->assignRole('Administrador'));  // Simula un usuario autenticado con el rol de Administrador

    $data = [  // Datos del nuevo podólogo
        'nombre' => $this->faker->firstName,
        'apellidos' => $this->faker->lastName,
        'email' => $this->faker->unique()->safeEmail,
        'telefono' => $this->faker->phoneNumber,
    ];

    $response = $this->postJson('/api/podologo/', $data);  // Realiza una solicitud POST a la ruta /api/podologo

    $response->assertStatus(Response::HTTP_CREATED);  // Verificar que el estado de la respuesta sea 201 Created

    // Verificar que se haya creado el registro
    $this->assertDatabaseHas('podologos', ['email' => $data['email']]);
});

test('update', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);  // Ejecuta el seeder de roles

    Sanctum::actingAs(User::factory()->create()->assignRole('Administrador'));  // Simula un usuario autenticado con el rol de Administrador

    $podologo = Podologo::factory()->create();  // Crear un podólogo

    $data = [   // Datos actualizados del podólogo
        'nombre' => 'Nombre Actualizado',
        'apellidos' => 'Apellido Actualizado',
        'email' => $this->faker->unique()->safeEmail,
        'telefono' => '1234567890',
    ];

    $response = $this->putJson("/api/podologo/{$podologo->id}", $data);  // Realiza una solicitud PUT a la ruta /api/podologo/{id}

    $response->assertStatus(Response::HTTP_OK);  // Verificar que el estado de la respuesta sea 200 OK

    // Verificar que se haya actualizado el registro
    $this->assertDatabaseHas('podologos', [
        'nombre' => 'Nombre Actualizado',
        'apellidos' => 'Apellido Actualizado',
    ]);
});

test('destroy', function () {  // Elimina un podólogo
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);  // Ejecuta el seeder de roles

    Sanctum::actingAs(User::factory()->create()->assignRole('Administrador'));  // Simula un usuario autenticado con el rol de Administrador

    $podologo = Podologo::factory()->create();  // Crear un podólogo

    $response = $this->deleteJson("/api/podologo/{$podologo->id}");  // Realiza una solicitud DELETE a la ruta /api/podologo/{id}

    $response->assertStatus(Response::HTTP_NO_CONTENT);  // Verificar que el estado de la respuesta sea 204 No Content

    // Verificar que se haya eliminado el registro
    $this->assertDatabaseMissing('podologos', ['id' => $podologo->id]);
});

test('destroy_editor', function () {  // Intenta eliminar un podólogo con un usuario con rol Editor
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);  // Ejecuta el seeder de roles

    Sanctum::actingAs(User::factory()->create()->assignRole('Editor'));  // Simula un usuario autenticado con el rol de Editor

    $podologo = Podologo::factory()->create();  // Crear un podólogo

    $response = $this->deleteJson("/api/podologo/{$podologo->id}");  // Realiza una solicitud DELETE a la ruta /api/podologo/{id}

    $response->assertStatus(Response::HTTP_FORBIDDEN);  // Verificar que el estado de la respuesta sea 403 Forbidden
});

test('destroy_lector', function () {  // Intenta eliminar un podólogo con un usuario con rol Lector
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);  // Ejecuta el seeder de roles

    Sanctum::actingAs(User::factory()->create()->assignRole('Lector'));  // Simula un usuario autenticado con el rol de Lector

    $podologo = Podologo::factory()->create();  // Crear un podólogo

    $response = $this->deleteJson("/api/podologo/{$podologo->id}");  // Realiza una solicitud DELETE a la ruta /api/podologo/{id}

    $response->assertStatus(Response::HTTP_FORBIDDEN);  // Verificar que el estado de la respuesta sea 403 Forbidden
});
