<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAtencionServicioRequest;
use App\Http\Requests\UpdateAtencionServicioRequest;
use App\Http\Resources\AtencionServicioCollection;
use App\Http\Resources\AtencionServicioResource;
use App\Models\AtencionServicio;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\Response;

#[OA\Tag(name: 'Servicios Realizados', description: 'Gestión de servicios realizados en atenciones')]
class AtencionServicioController extends Controller
{
    use AuthorizesRequests;

    #[OA\Get(
        path: '/api/atencionservicio',
        summary: 'Listar todos los servicios realizados',
        tags: ['Servicios Realizados'],
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Lista de servicios obtenida exitosamente'),
            new OA\Response(response: 403, description: 'No autorizado'),
        ]
    )]
    public function index()
    {
        $this->authorize('viewAny', AtencionServicio::class);

        return new AtencionServicioCollection(AtencionServicio::all());
    }

    #[OA\Get(
        path: '/api/atencionservicio/{id}',
        summary: 'Obtener un servicio realizado específico',
        tags: ['Servicios Realizados'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Servicio encontrado'),
            new OA\Response(response: 404, description: 'Servicio no encontrado'),
        ]
    )]
    public function show(AtencionServicio $atencionservicio)
    {
        $this->authorize('view', $atencionservicio);

        return new AtencionServicioResource($atencionservicio->load('atencion', 'servicio'));
    }

    #[OA\Post(
        path: '/api/atencionservicio',
        summary: 'Crear un nuevo servicio realizado',
        tags: ['Servicios Realizados'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['atencion_id', 'servicio_id', 'podologo_id', 'cantidad', 'precio_unitario', 'subtotal', 'comision'],
                properties: [
                    new OA\Property(property: 'atencion_id', type: 'integer', example: 1),
                    new OA\Property(property: 'servicio_id', type: 'integer', example: 1),
                    new OA\Property(property: 'podologo_id', type: 'integer', example: 1),
                    new OA\Property(property: 'cantidad', type: 'integer', example: 1),
                    new OA\Property(property: 'precio_unitario', type: 'number', format: 'float', example: 500.00),
                    new OA\Property(property: 'subtotal', type: 'number', format: 'float', example: 500.00),
                    new OA\Property(property: 'comision', type: 'number', format: 'float', example: 100.00),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Servicio creado exitosamente'),
            new OA\Response(response: 403, description: 'No autorizado'),
        ]
    )]
    public function store(StoreAtencionServicioRequest $request)
    {
        $this->authorize('create', AtencionServicio::class);
        $atencionServicio = AtencionServicio::create($request->all());

        return response()->json(new AtencionServicioResource($atencionServicio), Response::HTTP_CREATED);
    }

    #[OA\Put(
        path: '/api/atencionservicio/{id}',
        summary: 'Actualizar un servicio realizado',
        tags: ['Servicios Realizados'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['atencion_id', 'servicio_id', 'podologo_id', 'cantidad', 'precio_unitario', 'subtotal', 'comision'],
                properties: [
                    new OA\Property(property: 'atencion_id', type: 'integer', example: 1),
                    new OA\Property(property: 'servicio_id', type: 'integer', example: 1),
                    new OA\Property(property: 'podologo_id', type: 'integer', example: 1),
                    new OA\Property(property: 'cantidad', type: 'integer', example: 1),
                    new OA\Property(property: 'precio_unitario', type: 'number', format: 'float', example: 500.00),
                    new OA\Property(property: 'subtotal', type: 'number', format: 'float', example: 500.00),
                    new OA\Property(property: 'comision', type: 'number', format: 'float', example: 100.00),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Servicio actualizado'),
            new OA\Response(response: 403, description: 'No autorizado'),
        ]
    )]
    public function update(UpdateAtencionServicioRequest $request, AtencionServicio $atencionservicio)
    {
        $this->authorize('update', $atencionservicio);
        $atencionservicio->update($request->all());

        return response()->json(new AtencionServicioResource($atencionservicio), Response::HTTP_OK);
    }

    #[OA\Delete(
        path: '/api/atencionservicio/{id}',
        summary: 'Eliminar un servicio realizado',
        tags: ['Servicios Realizados'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Servicio eliminado'),
            new OA\Response(response: 403, description: 'No autorizado'),
        ]
    )]
    public function destroy(AtencionServicio $atencionservicio)
    {
        $this->authorize('delete', $atencionservicio);
        $atencionservicio->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
