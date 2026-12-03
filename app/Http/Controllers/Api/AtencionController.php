<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAtencionRequest;
use App\Http\Requests\UpdateAtencionRequest;
use App\Models\Atencion;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\Response;

#[OA\Tag(name: 'Atenciones', description: 'Gestión de atenciones')]
class AtencionController extends Controller
{
    use AuthorizesRequests;

    #[OA\Get(
        path: '/api/atencion',
        summary: 'Listar todas las atenciones',
        tags: ['Atenciones'],
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Lista de atenciones obtenida exitosamente'),
            new OA\Response(response: 403, description: 'No autorizado'),
        ]
    )]
    public function index()
    {
        $this->authorize('viewAny', Atencion::class);

        return Atencion::with('paciente', 'detalles.servicio', 'detalles.podologo')->get();
    }

    #[OA\Get(
        path: '/api/atencion/{id}',
        summary: 'Obtener una atención específica',
        tags: ['Atenciones'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Atención encontrada'),
            new OA\Response(response: 404, description: 'Atención no encontrada'),
        ]
    )]
    public function show(Atencion $atencion)
    {
        $this->authorize('view', $atencion);

        return $atencion->load('paciente', 'detalles.servicio', 'detalles.podologo');
    }

    #[OA\Post(
        path: '/api/atencion',
        summary: 'Crear una nueva atención',
        tags: ['Atenciones'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['paciente_id', 'fecha', 'total'],
                properties: [
                    new OA\Property(property: 'paciente_id', type: 'integer', example: 1),
                    new OA\Property(property: 'fecha', type: 'string', format: 'date-time', example: '2026-12-03T10:30:00'),
                    new OA\Property(property: 'total', type: 'number', format: 'float', example: 1500.00),
                    new OA\Property(property: 'metodo_pago', type: 'string', enum: ['efectivo', 'tarjeta', 'transferencia'], example: 'efectivo', nullable: true),
                    new OA\Property(property: 'estado', type: 'string', enum: ['completada', 'pendiente', 'cancelada'], example: 'completada', nullable: true),
                    new OA\Property(property: 'observaciones', type: 'string', example: 'Notas sobre la atención', nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Atención creada exitosamente'),
            new OA\Response(response: 403, description: 'No autorizado'),
        ]
    )]
    public function store(StoreAtencionRequest $request)
    {
        $this->authorize('create', Atencion::class);
        $atencion = Atencion::create($request->all());

        return response()->json($atencion->load('paciente', 'detalles.servicio', 'detalles.podologo'), Response::HTTP_CREATED);
    }

    #[OA\Put(
        path: '/api/atencion/{id}',
        summary: 'Actualizar una atención',
        tags: ['Atenciones'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['paciente_id', 'fecha', 'total'],
                properties: [
                    new OA\Property(property: 'paciente_id', type: 'integer', example: 1),
                    new OA\Property(property: 'fecha', type: 'string', format: 'date-time', example: '2026-12-03T10:30:00'),
                    new OA\Property(property: 'total', type: 'number', format: 'float', example: 1500.00),
                    new OA\Property(property: 'metodo_pago', type: 'string', enum: ['efectivo', 'tarjeta', 'transferencia'], example: 'efectivo', nullable: true),
                    new OA\Property(property: 'estado', type: 'string', enum: ['completada', 'pendiente', 'cancelada'], example: 'completada', nullable: true),
                    new OA\Property(property: 'observaciones', type: 'string', example: 'Notas sobre la atención', nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Atención actualizada'),
            new OA\Response(response: 403, description: 'No autorizado'),
        ]
    )]
    public function update(UpdateAtencionRequest $request, Atencion $atencion)
    {
        $this->authorize('update', $atencion);
        $atencion->update($request->all());

        return response()->json($atencion->load('paciente', 'detalles.servicio', 'detalles.podologo'), Response::HTTP_OK);
    }

    #[OA\Delete(
        path: '/api/atencion/{id}',
        summary: 'Eliminar una atención',
        tags: ['Atenciones'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Atención eliminada'),
            new OA\Response(response: 403, description: 'No autorizado'),
        ]
    )]
    public function destroy(Atencion $atencion)
    {
        $this->authorize('delete', $atencion);
        $atencion->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
