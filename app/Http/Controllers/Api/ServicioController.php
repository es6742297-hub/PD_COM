<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Servicio;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Servicios', description: 'Gestios de servicios')]
class ServicioController extends Controller
{
    use AuthorizesRequests;

    #[OA\Get(
        path: '/api/servicio',
        summary: 'Listar todos los servicios',
        tags: ['Servicios'],
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Lista de servicios obtenida exitosamente'),
            new OA\Response(response: 403, description: 'No autorizado'),
        ]
    )]
    public function index(): Collection
    {
        $this->authorize('viewAny', Servicio::class);

        return Servicio::with([
            'detalles:id,atencion_id,servicio_id,podologo_id,cantidad,precio_unitario,subtotal,comision',
            'detalles.podologo:id,nombre,apellidos',
            'detalles.atencion:id,paciente_id,fecha',
            'detalles.atencion.paciente:id,nombre,apellidos',
        ])->get();
    }

    #[OA\Post(
        path: '/api/servicio',
        summary: 'Crear un nuevo servicio',
        tags: ['Servicios'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['nombre', 'precio', 'porcentaje_comision'],
                properties: [
                    new OA\Property(property: 'nombre', type: 'string', example: 'Corte de uñas'),
                    new OA\Property(property: 'descripcion', type: 'string', example: 'Corte y limpieza de uñas', nullable: true),
                    new OA\Property(property: 'precio', type: 'number', format: 'float', example: 170.00),
                    new OA\Property(property: 'porcentaje_comision', type: 'number', format: 'float', example: 20),
                    new OA\Property(property: 'duracion_minutos', type: 'integer', example: 30, nullable: true),
                    new OA\Property(property: 'activo', type: 'boolean', example: true, nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Servicio creado exitosamente'),
            new OA\Response(response: 403, description: 'No autorizado'),
        ]
    )]
    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', Servicio::class);

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
            'porcentaje_comision' => 'required|numeric|min:0|max:100',
            'duracion_minutos' => 'nullable|integer|min:1',
            'activo' => 'nullable|boolean',
        ]);

        $servicio = Servicio::create($validated);

        return response()->json($servicio, 201);
    }

    #[OA\Get(
        path: '/api/servicio/{id}',
        summary: 'Obtener un servicio específico',
        tags: ['Servicios'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Servicio encontrado'),
            new OA\Response(response: 404, description: 'Servicio no encontrado'),
        ]
    )]
    public function show(Servicio $servicio): Servicio
    {
        $this->authorize('view', $servicio);

        return $servicio->load([
            'detalles:id,atencion_id,servicio_id,podologo_id,cantidad,precio_unitario,subtotal,comision',
            'detalles.podologo:id,nombre,apellidos',
            'detalles.atencion:id,paciente_id,fecha',
            'detalles.atencion.paciente:id,nombre,apellidos',
        ]);
    }

    #[OA\Put(
        path: '/api/servicio/{id}',
        summary: 'Actualizar un servicio',
        tags: ['Servicios'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'nombre', type: 'string', example: 'Corte de uñas'),
                    new OA\Property(property: 'descripcion', type: 'string', example: 'Corte y limpieza de uñas', nullable: true),
                    new OA\Property(property: 'precio', type: 'number', format: 'float', example: 170.00),
                    new OA\Property(property: 'porcentaje_comision', type: 'number', format: 'float', example: 20),
                    new OA\Property(property: 'duracion_minutos', type: 'integer', example: 30, nullable: true),
                    new OA\Property(property: 'activo', type: 'boolean', example: true, nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Servicio actualizado'),
            new OA\Response(response: 403, description: 'No autorizado'),
        ]
    )]
    public function update(Request $request, Servicio $servicio): JsonResponse
    {
        $this->authorize('update', $servicio);

        $validated = $request->validate([
            'nombre' => 'nullable|string|max:255',
            'descripcion' => 'nullable|string',
            'precio' => 'nullable|numeric|min:0',
            'porcentaje_comision' => 'nullable|numeric|min:0|max:100',
            'duracion_minutos' => 'nullable|integer|min:1',
            'activo' => 'nullable|boolean',
        ]);

        $servicio->update($validated);

        return response()->json($servicio, 200);
    }

    #[OA\Delete(
        path: '/api/servicio/{id}',
        summary: 'Eliminar un servicio',
        tags: ['Servicios'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Servicio eliminado'),
            new OA\Response(response: 403, description: 'No autorizado'),
        ]
    )]
    public function destroy(Servicio $servicio): JsonResponse
    {
        $this->authorize('delete', $servicio);

        $servicio->delete();

        return response()->json(null, 204);
    }
}
