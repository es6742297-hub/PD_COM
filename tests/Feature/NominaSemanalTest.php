<?php

use App\Models\NominaSemanal;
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

    // Crear podólogos y nómina semanal con diferentes fechas
    $podologo1 = Podologo::factory()->create();
    $podologo2 = Podologo::factory()->create();
    $podologo3 = Podologo::factory()->create();
    
    NominaSemanal::factory()->create(['podologo_id' => $podologo1->id, 'fecha_inicio' => now()->startOfWeek()]);
    NominaSemanal::factory()->create(['podologo_id' => $podologo2->id, 'fecha_inicio' => now()->startOfWeek()]);
    NominaSemanal::factory()->create(['podologo_id' => $podologo3->id, 'fecha_inicio' => now()->startOfWeek()]);

    $response = $this->getJson('/api/nominasemanal');  // Realiza una solicitud GET a la ruta /api/nominasemanal

    $response->assertStatus(Response::HTTP_OK);  // Verificar que el estado de la respuesta sea 200 OK
});

test('show', function () {  // Muestra una nómina semanal específica
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);  // Ejecuta el seeder de roles

    Sanctum::actingAs(User::factory()->create()->assignRole('Administrador'));  // Simula un usuario autenticado con el rol de Administrador

    // Crear podólogo y nómina semanal
    $podologo = Podologo::factory()->create();
    $nominaSemanal = NominaSemanal::factory()->create(['podologo_id' => $podologo->id]);

    $response = $this->getJson("/api/nominasemanal/{$nominaSemanal->id}");  // Realiza una solicitud GET a la ruta /api/nominasemanal/{id}

    $response->assertStatus(Response::HTTP_OK);  // Verificar que el estado de la respuesta sea 200 OK
});

test('store', function () {  // Crea una nueva nómina semanal
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);  // Ejecuta el seeder de roles

    Sanctum::actingAs(User::factory()->create()->assignRole('Administrador'));  // Simula un usuario autenticado con el rol de Administrador

    // Crear podólogo
    $podologo = Podologo::factory()->create();

    $data = [   // Datos de la nueva nómina semanal
        'podologo_id' => $podologo->id,
        'fecha_inicio' => now()->startOfWeek()->format('Y-m-d'),
        'fecha_fin' => now()->endOfWeek()->format('Y-m-d'),
        'total_servicios' => 10,
        'total_ventas' => 2500.00,
        'total_comisiones' => 1875.00,
        'total_pagar' => 1875.00,
    ];

    $response = $this->postJson('/api/nominasemanal/', $data);  // Realiza una solicitud POST a la ruta /api/nominasemanal

    $response->assertStatus(Response::HTTP_CREATED);  // Verificar que el estado de la respuesta sea 201 Created

    // Verificar que se haya creado el registro
    $this->assertDatabaseHas('nomina_semanals', [
        'podologo_id' => $podologo->id,
        'total_servicios' => 10,
    ]);
});

test('update', function () {
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);  // Ejecuta el seeder de roles

    Sanctum::actingAs(User::factory()->create()->assignRole('Administrador'));  // Simula un usuario autenticado con el rol de Administrador

    // Crear podólogo y nómina semanal
    $podologo = Podologo::factory()->create();
    $nominaSemanal = NominaSemanal::factory()->create(['podologo_id' => $podologo->id]);

    $data = [   // Datos actualizados de la nómina semanal
        'podologo_id' => $nominaSemanal->podologo_id,
        'fecha_inicio' => $nominaSemanal->fecha_inicio,
        'fecha_fin' => $nominaSemanal->fecha_fin,
        'total_servicios' => 15,
        'total_ventas' => 3500.00,
        'total_comisiones' => 2500.00,
        'total_pagar' => 2500.00,
    ];

    $response = $this->putJson("/api/nominasemanal/{$nominaSemanal->id}", $data);  // Realiza una solicitud PUT a la ruta /api/nominasemanal/{id}

    $response->assertStatus(Response::HTTP_OK);  // Verificar que el estado de la respuesta sea 200 OK
});

test('destroy', function () {  // Elimina una nómina semanal
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);  // Ejecuta el seeder de roles

    Sanctum::actingAs(User::factory()->create()->assignRole('Administrador'));  // Simula un usuario autenticado con el rol de Administrador

    // Crear podólogo y nómina semanal
    $podologo = Podologo::factory()->create();
    $nominaSemanal = NominaSemanal::factory()->create(['podologo_id' => $podologo->id]);

    $response = $this->deleteJson("/api/nominasemanal/{$nominaSemanal->id}");  // Realiza una solicitud DELETE a la ruta /api/nominasemanal/{id}

    $response->assertStatus(Response::HTTP_NO_CONTENT);  // Verificar que el estado de la respuesta sea 204 No Content
});

test('destroy_editor', function () {  // Intenta eliminar una nómina semanal con un usuario con rol Editor
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);  // Ejecuta el seeder de roles

    Sanctum::actingAs(User::factory()->create()->assignRole('Editor'));  // Simula un usuario autenticado con el rol de Editor

    // Crear podólogo y nómina semanal
    $podologo = Podologo::factory()->create();
    $nominaSemanal = NominaSemanal::factory()->create(['podologo_id' => $podologo->id]);

    $response = $this->deleteJson("/api/nominasemanal/{$nominaSemanal->id}");  // Realiza una solicitud DELETE a la ruta /api/nominasemanal/{id}

    $response->assertStatus(Response::HTTP_FORBIDDEN);  // Verificar que el estado de la respuesta sea 403 Forbidden
});

test('destroy_podologo', function () {  // Intenta eliminar una nómina semanal con un usuario con rol Podologo
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);  // Ejecuta el seeder de roles

    Sanctum::actingAs(User::factory()->create()->assignRole('Podologo'));  // Simula un usuario autenticado con el rol de Podologo

    // Crear podólogo y nómina semanal
    $podologo = Podologo::factory()->create();
    $nominaSemanal = NominaSemanal::factory()->create(['podologo_id' => $podologo->id]);

    $response = $this->deleteJson("/api/nominasemanal/{$nominaSemanal->id}");  // Realiza una solicitud DELETE a la ruta /api/nominasemanal/{id}

    $response->assertStatus(Response::HTTP_FORBIDDEN);  // Verificar que el estado de la respuesta sea 403 Forbidden
});

test('index_podologo_cannot_see_nomina', function () {  // Verifica que un podólogo no puede ver la nómina semanal
    $this->artisan('db:seed', ['--class' => 'RolSeeder']);  // Ejecuta el seeder de roles

    Sanctum::actingAs(User::factory()->create()->assignRole('Podologo'));  // Simula un usuario autenticado con el rol de Podologo

    $response = $this->getJson('/api/nominasemanal');  // Realiza una solicitud GET a la ruta /api/nominasemanal

    $response->assertStatus(Response::HTTP_FORBIDDEN);  // Verificar que el estado de la respuesta sea 403 Forbidden
});
