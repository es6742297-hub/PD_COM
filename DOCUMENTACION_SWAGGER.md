# 📚 Documentación Swagger - API Podología

## ✅ Cómo Acceder a la Documentación

Abre en tu navegador:
```
http://localhost:8000/api/documentation
```

---

## 🔐 Autenticación

### 1. Login para obtener Token

**Endpoint:** `POST /api/login`

**Request:**
```json
{
  "correo": "admin@example.com",
  "contrasena": "password"
}
```

**Response (200):**
```json
{
  "data": {
    "atributos": {
      "id": 1,
      "nombre": "Admin User",
      "correo": "admin@example.com"
    },
    "token": "2|EhCbSQuvacrUmX6u0bfuTemOvBxQ9GFTwMWimRDUe3d8cc04"
  }
}
```

### 2. Usar el Token en Swagger

1. Click en botón **"Authorize"** (arriba a la derecha)
2. Pega el token en el campo "Value:"
3. Click en **"Apply credentials"**
4. Ahora puedes hacer pruebas con todos los endpoints

---

## 👥 Usuarios de Prueba

| Email | Contraseña | Rol | Permisos |
|-------|-----------|-----|----------|
| `admin@example.com` | password | Administrador | CRUD todo |
| `editor@example.com` | password | Editor | Editar algunos recursos |
| `lector@example.com` | password | Lector | Solo Ver |
| `nombre.apellidos@podologo.com` | password | Podologo | Crear servicios realizados |

---

## 📋 Endpoints Disponibles

### **1. Auth - Autenticación**

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| `POST` | `/api/login` | Iniciar sesión |

---

### **2. Podologos - Gestión de Podólogos**

| Método | Endpoint | Descripción | Admin | Editor | Lector | Podologo |
|--------|----------|-------------|-------|--------|--------|----------|
| `GET` | `/api/podologo` | Listar todos | ✅ | ✅ | ✅ | ❌ |
| `POST` | `/api/podologo` | Crear | ✅ | ❌ | ❌ | ❌ |
| `GET` | `/api/podologo/{id}` | Obtener uno | ✅ | ✅ | ✅ | ❌ |
| `PUT` | `/api/podologo/{id}` | Editar | ✅ | ✅ | ❌ | ❌ |
| `DELETE` | `/api/podologo/{id}` | Eliminar | ✅ | ❌ | ❌ | ❌ |

---

### **3. Servicios Realizados - Atenciones/Servicios**

| Método | Endpoint | Descripción | Admin | Editor | Lector | Podologo |
|--------|----------|-------------|-------|--------|--------|----------|
| `GET` | `/api/atencionservicio` | Listar todos | ✅ | ✅ | ❌ | ✅ |
| `POST` | `/api/atencionservicio` | Crear | ✅ | ❌ | ❌ | ✅ |
| `GET` | `/api/atencionservicio/{id}` | Obtener uno | ✅ | ✅ | ❌ | ✅ |
| `PUT` | `/api/atencionservicio/{id}` | Editar | ✅ | ✅ | ❌ | ❌ |
| `DELETE` | `/api/atencionservicio/{id}` | Eliminar | ✅ | ❌ | ❌ | ❌ |

---

### **4. Nomina Semanal - Solo Admin**

| Método | Endpoint | Descripción | Admin | Otros |
|--------|----------|-------------|-------|-------|
| `GET` | `/api/nominasemanal` | Listar todas | ✅ | ❌ |
| `GET` | `/api/nominasemanal/{id}` | Obtener una | ✅ | ❌ |
| `PUT` | `/api/nominasemanal/{id}` | Editar | ✅ | ❌ |
| `DELETE` | `/api/nominasemanal/{id}` | Eliminar | ✅ | ❌ |

---

## 🛠️ Cómo Hacer Pruebas en Swagger

### Ejemplo: Listar Podólogos

1. ✅ Autoriza con tu token (ver **Autenticación**)
2. Ve a **Podologos** → **GET /api/podologo**
3. Click en **"Try it out"**
4. Click en **"Execute"**
5. Verás la respuesta en "Response body"

---

## 📊 Servicios con Comisiones

| Nombre | Precio | Comisión |
|--------|--------|----------|
| Corte de uñas | $170 | 20% |
| Servicio completo | $340 | 15% |
| Servicio más gel | $390 | 15% |
| Servicio tercera edad | $275 | 15% |
| Servicio más gel tercera edad | $340 | 15% |
| Gel y corte | $255 | 20% |
| Pedicure niños | $105 | 10% |
| Uña encarnada | $300 | 15% |
| Matecectomia | $1960 | 25% |
| Gel en manos | $75 | 5% |
| Gel con diseño | $150 | 7% |
| Curación | $105 | 5% |
| Laser para onicomicosis - Paquete 1 | $2350 | 20% |
| Laser para onicomicosis - Paquete 2 | $2460 | 20% |
| Laser para onicomicosis - Paquete 3 | $1590 | 15% |
| Laser para onicomicosis - Paquete 4 | $870 | 10% |

---

## 🔐 Seguridad

- ✅ Autenticación con Bearer Token (Sanctum)
- ✅ Autorización basada en Roles y Permisos
- ✅ CORS habilitado para API
- ✅ Validación de CSRF en rutas API

---

## 📝 Notas

- Todos los endpoints requieren autenticación (Bearer Token)
- La documentación se actualiza automáticamente con cambios en los controllers
- Puedes descargar el JSON de la API en: `http://localhost:8000/docs?api-docs.json`

---

**Generado:** 2026-12-03  
**Versión API:** 1.0.0  
**Estándar:** OpenAPI 3.0
