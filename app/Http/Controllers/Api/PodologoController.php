<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePodologoRequest;
use App\Http\Requests\UpdatePodologoRequest;
use App\Http\Resources\PodologoResource;
use App\Models\Podologo;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\Response;

#[OA\Tag(name: 'Podologos', description: 'Gestión de podólogos')]
class PodologoController extends Controller
{
    use AuthorizesRequests;

    #[OA\Get(
        path: '/api/podologo',
        summary: 'Listar todos los podólogos',
        tags: ['Podologos'],
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Lista de podólogos obtenida exitosamente'),
            new OA\Response(response: 403, description: 'No autorizado'),
        ]
    )]
    public function index()
    {
        $this->authorize('viewAny', Podologo::class);

        return PodologoResource::collection(Podologo::with('nominas')->get());
    }

    #[OA\Get(
        path: '/api/podologo/{id}',
        summary: 'Obtener un podólogo específico',
        tags: ['Podologos'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Podólogo encontrado'),
            new OA\Response(response: 404, description: 'Podólogo no encontrado'),
        ]
    )]
    public function show(Podologo $podologo)
    {
        $this->authorize('view', $podologo);

        return new PodologoResource($podologo->load('nominas'));
    }

    #[OA\Post(
        path: '/api/podologo',
        summary: 'Crear un nuevo podólogo',
        tags: ['Podologos'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['nombre', 'apellidos', 'email'],
                properties: [
                    new OA\Property(property: 'nombre', type: 'string', example: 'Juan'),
                    new OA\Property(property: 'apellidos', type: 'string', example: 'Pérez García'),
                    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'juan@example.com'),
                    new OA\Property(property: 'telefono', type: 'string', example: '1234567890', nullable: true),
                    new OA\Property(property: 'porcentaje_comision', type: 'number', format: 'float', example: 15, nullable: true),
                    new OA\Property(property: 'activo', type: 'boolean', example: true, nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Podólogo creado exitosamente'),
            new OA\Response(response: 403, description: 'No autorizado'),
        ]
    )]
    public function store(StorePodologoRequest $request)
    {
        $this->authorize('create', Podologo::class);
        $podologo = Podologo::create($request->all());

        return response()->json(new PodologoResource($podologo), Response::HTTP_CREATED);
    }

    #[OA\Put(
        path: '/api/podologo/{id}',
        summary: 'Actualizar un podólogo',
        tags: ['Podologos'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'nombre', type: 'string', example: 'Juan'),
                    new OA\Property(property: 'apellidos', type: 'string', example: 'Pérez García'),
                    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'juan@example.com'),
                    new OA\Property(property: 'telefono', type: 'string', example: '1234567890', nullable: true),
                    new OA\Property(property: 'porcentaje_comision', type: 'number', format: 'float', example: 15, nullable: true),
                    new OA\Property(property: 'activo', type: 'boolean', example: true, nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Podólogo actualizado'),
            new OA\Response(response: 403, description: 'No autorizado'),
        ]
    )]
    public function update(UpdatePodologoRequest $request, Podologo $podologo)
    {
        $this->authorize('update', $podologo);
        $podologo->update($request->all());

        return response()->json(new PodologoResource($podologo), Response::HTTP_OK);
    }

    #[OA\Delete(
        path: '/api/podologo/{id}',
        summary: 'Eliminar un podólogo',
        tags: ['Podologos'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Podólogo eliminado'),
            new OA\Response(response: 403, description: 'No autorizado'),
        ]
    )]
    public function destroy(Podologo $podologo)
    {
        $this->authorize('delete', $podologo);
        $podologo->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
