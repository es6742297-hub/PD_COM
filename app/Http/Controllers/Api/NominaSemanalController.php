<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNominaSemanalRequest;
use App\Http\Requests\UpdateNominaSemanalRequest;
use App\Models\NominaSemanal;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\Response;

#[OA\Tag(name: 'Nomina Semanal', description: 'Gestión de nómina semanal (Solo Admin)')]
class NominaSemanalController extends Controller
{
    use AuthorizesRequests;

    #[OA\Get(
        path: '/api/nominasemanal',
        summary: 'Listar todas las nóminas semanales',
        tags: ['Nomina Semanal'],
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Lista de nóminas obtenida exitosamente'),
            new OA\Response(response: 403, description: 'No autorizado - Solo Admin'),
        ]
    )]
    public function index()
    {
        $this->authorize('viewAny', NominaSemanal::class);

        return NominaSemanal::with('podologo')->get();
    }

    #[OA\Get(
        path: '/api/nominasemanal/{id}',
        summary: 'Obtener una nómina semanal específica',
        tags: ['Nomina Semanal'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Nómina encontrada'),
            new OA\Response(response: 403, description: 'No autorizado - Solo Admin'),
            new OA\Response(response: 404, description: 'Nómina no encontrada'),
        ]
    )]
    public function show(NominaSemanal $nominasemanal)
    {
        $this->authorize('view', $nominasemanal);

        return $nominasemanal->load('podologo');
    }

    #[OA\Post(
        path: '/api/nominasemanal',
        summary: 'Crear una nueva nómina semanal',
        tags: ['Nomina Semanal'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['podologo_id', 'fecha_inicio', 'fecha_fin', 'total_servicios', 'total_ventas', 'total_comisiones', 'total_pagar'],
                properties: [
                    new OA\Property(property: 'podologo_id', type: 'integer', example: 1),
                    new OA\Property(property: 'fecha_inicio', type: 'string', format: 'date', example: '2026-12-01'),
                    new OA\Property(property: 'fecha_fin', type: 'string', format: 'date', example: '2026-12-07'),
                    new OA\Property(property: 'total_servicios', type: 'integer', example: 10),
                    new OA\Property(property: 'total_ventas', type: 'number', format: 'float', example: 2500.00),
                    new OA\Property(property: 'total_comisiones', type: 'number', format: 'float', example: 1875.00),
                    new OA\Property(property: 'bonos', type: 'number', format: 'float', example: 0, nullable: true),
                    new OA\Property(property: 'descuentos', type: 'number', format: 'float', example: 0, nullable: true),
                    new OA\Property(property: 'total_pagar', type: 'number', format: 'float', example: 1875.00),
                    new OA\Property(property: 'estado', type: 'string', enum: ['pendiente', 'pagado'], example: 'pendiente', nullable: true),
                    new OA\Property(property: 'pagado_en', type: 'string', format: 'date-time', example: null, nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Nómina creada exitosamente'),
            new OA\Response(response: 403, description: 'No autorizado - Solo Admin'),
        ]
    )]
    public function store(StoreNominaSemanalRequest $request)
    {
        $this->authorize('create', NominaSemanal::class);
        $nominaSemanal = NominaSemanal::create($request->all());

        return response()->json($nominaSemanal->load('podologo'), Response::HTTP_CREATED);
    }

    #[OA\Put(
        path: '/api/nominasemanal/{id}',
        summary: 'Actualizar una nómina semanal',
        tags: ['Nomina Semanal'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['podologo_id', 'fecha_inicio', 'fecha_fin', 'total_servicios', 'total_ventas', 'total_comisiones', 'total_pagar'],
                properties: [
                    new OA\Property(property: 'podologo_id', type: 'integer', example: 1),
                    new OA\Property(property: 'fecha_inicio', type: 'string', format: 'date', example: '2026-12-01'),
                    new OA\Property(property: 'fecha_fin', type: 'string', format: 'date', example: '2026-12-07'),
                    new OA\Property(property: 'total_servicios', type: 'integer', example: 10),
                    new OA\Property(property: 'total_ventas', type: 'number', format: 'float', example: 2500.00),
                    new OA\Property(property: 'total_comisiones', type: 'number', format: 'float', example: 1875.00),
                    new OA\Property(property: 'bonos', type: 'number', format: 'float', example: 0, nullable: true),
                    new OA\Property(property: 'descuentos', type: 'number', format: 'float', example: 0, nullable: true),
                    new OA\Property(property: 'total_pagar', type: 'number', format: 'float', example: 1875.00),
                    new OA\Property(property: 'estado', type: 'string', enum: ['pendiente', 'pagado'], example: 'pendiente', nullable: true),
                    new OA\Property(property: 'pagado_en', type: 'string', format: 'date-time', example: null, nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Nómina actualizada'),
            new OA\Response(response: 403, description: 'No autorizado - Solo Admin'),
        ]
    )]
    public function update(UpdateNominaSemanalRequest $request, NominaSemanal $nominasemanal)
    {
        $this->authorize('update', $nominasemanal);
        $nominasemanal->update($request->all());

        return response()->json($nominasemanal->load('podologo'), Response::HTTP_OK);
    }

    #[OA\Delete(
        path: '/api/nominasemanal/{id}',
        summary: 'Eliminar una nómina semanal',
        tags: ['Nomina Semanal'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Nómina eliminada'),
            new OA\Response(response: 403, description: 'No autorizado - Solo Admin'),
        ]
    )]
    public function destroy(NominaSemanal $nominasemanal)
    {
        $this->authorize('delete', $nominasemanal);
        $nominasemanal->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
