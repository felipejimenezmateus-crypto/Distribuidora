# Distribuidora Andina — API REST y Consumo de APIs (Taller ADSO)

Backend en **Laravel 11** para gestión de pedidos e inventario de una PYME colombiana, cumpliendo con los 3 retos del taller ADSO:
1. **Consumo de APIs externas** (TRM de datos.gov.co y Departamentos/Ciudades de API Colombia) con caché y manejo de errores.
2. **Exposición de API REST** (`Producto`, `Cliente`, `Pedido`, `DetallePedido`) con transacciones `DB::transaction`, `API Resources` y `Form Requests`.
3. **Seguridad con Laravel Sanctum** (`auth:sanctum`) y colección lista para Postman.

## Instalación rápida

1. Crear el proyecto base en Laravel 11:
   ```bash
   composer create-project laravel/laravel distribuidora-andina
   cd distribuidora-andina
   php artisan install:api
   ```
2. Copiar los archivos de esta carpeta (`app/`, `config/`, `database/`, `resources/`, `routes/`, `.env.example`) dentro del proyecto.
3. Configurar `.env` (copiar `.env.example` a `.env` y ejecutar `php artisan key:generate`).
4. **Base de datos (dos opciones):**
   - **Opción A (Importar SQL directamente):** Importa `database/distribuidora_andina.sql` desde phpMyAdmin / MySQL Workbench.
   - **Opción B (Migraciones Laravel):** Crea la base de datos `distribuidora_andina` en MySQL y ejecuta:
     ```bash
     php artisan migrate --seed
     ```
5. Levantar el servidor:
   ```bash
   php artisan serve
   ```

## Credenciales de prueba (BD precargada)
- **Email:** `vendedor@andina.com`
- **Password:** `password`

## Tabla de Endpoints

| Método | Ruta | Descripción | Protegida |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/estado` | Verifica estado y fecha del servidor | No |
| `POST` | `/api/login` | Autentica al vendedor y devuelve el Bearer Token | No |
| `GET` | `/api/productos` | Lista productos paginados (`?buscar=` y `?precio_max=`) | Sí |
| `GET` | `/api/productos/{id}` | Muestra el detalle de un producto | Sí |
| `POST` | `/api/productos` | Crea un nuevo producto (HTTP 201) | Sí |
| `PUT` | `/api/productos/{id}` | Actualiza un producto existente | Sí |
| `DELETE` | `/api/productos/{id}` | Elimina un producto (HTTP 204) | Sí |
| `GET` | `/api/clientes` | Lista clientes paginados | Sí |
| `POST` | `/api/clientes` | Registra un cliente | Sí |
| `GET` | `/api/pedidos` | Lista los pedidos del vendedor autenticado | Sí |
| `POST` | `/api/pedidos` | Crea un pedido con detalles y descuenta stock | Sí |
| `PATCH` | `/api/pedidos/{id}/estado` | Cambia el estado (`pendiente`, `confirmado`, `despachado`, `cancelado`) | Sí |
