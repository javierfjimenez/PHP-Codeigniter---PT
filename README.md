# RentCar - Sistema de Gestión de Alquiler de Vehículos

Sistema construido con **CodeIgniter 4** (PHP 8.2+) + **SQLite** como prueba técnica.

## Características

- **Gestión de usuarios** con roles (`admin` / `client`)
- **Inventario de vehículos** con estados: `available` / `rented` / `maintenance`
- **Alquileres** con fechas de inicio/fin, costo calculado automáticamente e historial completo
- **API REST** protegida con **JWT** (`/api/v1/`)
- **Panel web** con autenticación por sesión

---

## Instalación y ejecución

### 1. Instalar dependencias

```bash
composer install
```

### 2. Configurar entorno

El archivo `.env` ya está configurado para usar SQLite. Si necesitas ajustar la URL base:

```
app.baseURL = 'http://localhost:8080/'
```

### 3. Crear la base de datos y cargar datos de prueba

```bash
php spark migrate
php spark db:seed MainSeeder
```

### 4. Iniciar el servidor de desarrollo

```bash
php spark serve
```

La app estará disponible en: **http://localhost:8080**

---

## Credenciales de prueba

| Rol    | Email                   | Contraseña  |
|--------|-------------------------|-------------|
| Admin  | admin@rentcar.com       | admin123    |
| Client | carlos@example.com      | client123   |
| Client | laura@example.com       | client123   |

---

## Panel Web

| Ruta                | Descripción                              |
|---------------------|------------------------------------------|
| `/login`            | Inicio de sesión                         |
| `/dashboard`        | Resumen general con estadísticas         |
| `/vehicles`         | Lista de vehículos (con filtro por estado)|
| `/vehicles/create`  | Crear vehículo (admin)                   |
| `/vehicles/{id}`    | Detalle + historial del vehículo         |
| `/rentals`          | Lista de alquileres                      |
| `/rentals/create`   | Crear nuevo alquiler                     |

---

## API REST

### Autenticación

```bash
# Login → devuelve JWT
POST /api/v1/auth/login
{ "email": "admin@rentcar.com", "password": "admin123" }

# Registro
POST /api/v1/auth/register
{ "name": "...", "email": "...", "password": "...", "role": "client" }

# Perfil del token actual
GET /api/v1/auth/me
Authorization: Bearer <token>
```

### Vehículos

```bash
GET    /api/v1/vehicles              # Listar (filtro: ?status=available)
GET    /api/v1/vehicles/{id}         # Detalle
POST   /api/v1/vehicles              # Crear (admin)
PUT    /api/v1/vehicles/{id}         # Actualizar (admin)
DELETE /api/v1/vehicles/{id}         # Eliminar (admin)
```

### Alquileres

```bash
GET  /api/v1/rentals                  # Listar (admin: todos | client: propios)
GET  /api/v1/rentals/{id}             # Detalle
POST /api/v1/rentals                  # Crear alquiler
POST /api/v1/rentals/{id}/return      # Devolver vehículo
POST /api/v1/rentals/{id}/cancel      # Cancelar alquiler
```

### Usuarios (admin only)

```bash
GET    /api/v1/users
GET    /api/v1/users/{id}
POST   /api/v1/users
PUT    /api/v1/users/{id}
DELETE /api/v1/users/{id}
```

---

## Ejemplo de flujo API

```bash
# 1. Login
TOKEN=$(curl -s -X POST http://localhost:8080/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@rentcar.com","password":"admin123"}' | python3 -c "import sys,json; print(json.load(sys.stdin)['token'])")

# 2. Listar vehículos disponibles
curl -s http://localhost:8080/api/v1/vehicles?status=available \
  -H "Authorization: Bearer $TOKEN"

# 3. Crear alquiler
curl -s -X POST http://localhost:8080/api/v1/rentals \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"vehicle_id":2,"start_date":"2026-05-26","end_date":"2026-05-29"}'

# 4. Devolver vehículo
curl -s -X POST http://localhost:8080/api/v1/rentals/1/return \
  -H "Authorization: Bearer $TOKEN"
```

---

## Estructura del proyecto

```
app/
├── Config/
│   ├── Filters.php        # Registro de filtros JWT, admin, webauth
│   └── Routes.php         # Rutas web (/dashboard) y API (/api/v1/)
├── Controllers/
│   ├── Api/
│   │   ├── AuthController.php
│   │   ├── UserController.php
│   │   ├── VehicleController.php
│   │   └── RentalController.php
│   └── Web/
│       ├── WebAuthController.php
│       ├── DashboardController.php
│       ├── WebVehicleController.php
│       └── WebRentalController.php
├── Database/
│   ├── Migrations/        # Tablas: users, vehicles, rentals
│   └── Seeds/             # Datos de prueba
├── Filters/
│   ├── AuthFilter.php     # Valida JWT en cabecera Authorization
│   ├── AdminFilter.php    # Verifica rol admin en el payload JWT
│   └── WebAuthFilter.php  # Verifica sesión PHP para rutas web
├── Models/
│   ├── UserModel.php
│   ├── VehicleModel.php
│   └── RentalModel.php
└── Views/
    ├── auth/login.php
    ├── layouts/main.php
    ├── dashboard/index.php
    ├── vehicles/{index,show,form}.php
    └── rentals/{index,form}.php
```

## Lógica de negocio

- Al **crear un alquiler**: el vehículo pasa a estado `rented` automáticamente
- Al **devolver**: pasa a `available` y se registra la fecha real de devolución
- Al **cancelar**: pasa a `available`
- **Costo**: calculado como `días × tarifa_diaria` (mínimo 1 día)
- Un vehículo en estado `rented` no puede ser eliminado
- Los clientes solo ven sus propios alquileres en la API
