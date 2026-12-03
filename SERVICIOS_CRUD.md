# Servicios CRUD Implementation - Resumen de Cambios

## ¿Qué se agregó?

Se implementó un **CRUD completo para Servicios** con:
- ✅ **Crear** (POST /api/servicio) - Solo Administrador
- ✅ **Leer** (GET /api/servicio y GET /api/servicio/{id}) - Admin, Editor, Lector
- ✅ **Actualizar** (PUT /api/servicio/{id}) - Solo Administrador  
- ✅ **Eliminar** (DELETE /api/servicio/{id}) - Solo Administrador

## Archivos Modificados

### 1. [app/Policies/ServicioPolicy.php](/C:/laragon/www/PD_COM/app/Policies/ServicioPolicy.php)
- Implementó métodos de autorización basados en permisos de Spatie
- Métodos: viewAny, view, create, update, delete
- Cada método valida el permiso correspondiente del usuario

### 2. [app/Http/Controllers/Api/ServicioController.php](/C:/laragon/www/PD_COM/app/Http/Controllers/Api/ServicioController.php)
- Agregó método `store()` para crear servicios
- Agregó método `update()` para modificar servicios
- Agregó método `destroy()` para eliminar servicios
- Agregó llamadas `$this->authorize()` en todos los métodos
- Agregó documentación OpenAPI/Swagger completa para cada endpoint
- Se incluyeron esquemas de request/response detallados

### 3. [routes/api.php](/C:/laragon/www/PD_COM/routes/api.php)
- Agregó ruta: `Route::apiResource('servicio', ServicioController::class);`
- Importó ServicioController

### 4. [database/seeders/RolSeeder.php](/C:/laragon/www/PD_COM/database/seeders/RolSeeder.php)
- Agregó 4 permisos de servicios:
  - `crear servicios` → Administrador
  - `editar servicios` → Administrador
  - `eliminar servicios` → Administrador
  - `ver servicios` → Administrador, Editor, Lector

## Permisos por Rol

| Rol | Crear | Leer | Editar | Eliminar |
|-----|-------|------|--------|----------|
| **Administrador** | ✅ | ✅ | ✅ | ✅ |
| **Editor** | ❌ | ✅ | ❌ | ❌ |
| **Lector** | ❌ | ✅ | ❌ | ❌ |
| **Podologo** | ❌ | ❌ | ❌ | ❌ |

## Endpoints Disponibles

### GET /api/servicio
Listar todos los servicios con sus detalles (atenciones realizadas)

**Respuesta:**
```json
[
  {
    "id": 1,
    "nombre": "Corte de uñas",
    "descripcion": "Corte de uñas",
    "precio": 170,
    "porcentaje_comision": 20,
    "duracion_minutos": 30,
    "activo": true,
    "detalles": [...]
  }
]
```

### POST /api/servicio
Crear un nuevo servicio (Solo Administrador)

**Body:**
```json
{
  "nombre": "Nuevo servicio",
  "descripcion": "Descripción opcional",
  "precio": 250,
  "porcentaje_comision": 15,
  "duracion_minutos": 45,
  "activo": true
}
```

### GET /api/servicio/{id}
Obtener detalles de un servicio específico

### PUT /api/servicio/{id}
Actualizar un servicio (Solo Administrador)

**Body:** (todos los campos son opcionales)
```json
{
  "nombre": "Nombre actualizado",
  "precio": 300,
  "porcentaje_comision": 20
}
```

### DELETE /api/servicio/{id}
Eliminar un servicio (Solo Administrador)

**Respuesta:** 204 No Content

## Cómo Probar en Swagger

1. Ir a http://localhost:8000/api/documentation
2. Hacer login con:
   - Email: `Admin@gmail.com`
   - Contraseña: `password`
3. Copiar el Bearer token
4. Hacer clic en "Authorize" y pegar el token
5. Expandir la sección "Servicios" y probar los endpoints

## Validaciones

- `nombre`: Requerido, máximo 255 caracteres
- `precio`: Requerido, numérico, mínimo 0
- `porcentaje_comision`: Requerido, numérico, entre 0-100
- `duracion_minutos`: Opcional, entero, mínimo 1
- `descripcion`: Opcional, texto libre
- `activo`: Opcional, booleano (default true)

## Cambios en la Base de Datos

Se agregaron 4 nuevos permisos a la tabla `permissions`:
- crear servicios
- editar servicios
- eliminar servicios
- ver servicios

Estos se sincronizaron con los roles correspondientes en la tabla `role_has_permissions`.
