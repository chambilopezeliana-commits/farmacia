<p align="center">
  <strong style="font-size: 2rem; color: #0f766e;">Farmacia Vital</strong><br>
  <span>Sistema de gestión integral para farmacias</span>
</p>

## Descripción

**Farmacia Vital** es una aplicación web construida con **Laravel 12** que permite administrar el inventario de medicamentos por lotes, registrar clientes, gestionar ventas (punto de venta) y controlar el acceso por roles. Cuenta con un sitio público de marketing y un blog.

## Características

- **Panel de administración** con métricas de ventas del día (ingresos, ticket promedio) e indicadores de inventario.
- **Inventario de medicamentos** por lotes con salidas **FEFO** (primero que expira, primero que sale), control de stock mínimo y caducidad, y carga de imágenes.
- **Clientes** con historial de compras y bloqueo de borrado si tienen ventas.
- **Ventas (POS)**: punto de venta rápido, búsqueda de medicamentos, carrito, métodos de pago, ticket imprimible y anulación con reintegración automática de stock.
- **Roles**: `admin` y `cashier` (cajero), con navegación y permisos según el rol.
- **Sitio público**: landing, características, precios, aliados, contacto, preguntas frecuentes y blog (Markdown).
- **Autenticación** con verificación de correo (Laravel Breeze).

## Requisitos

- PHP >= 8.2
- Composer
- SQLite (por defecto) u otro motor soportado por Laravel

## Instalación

```bash
# 1. Instalar dependencias
composer install

# 2. Configurar entorno
copy .env.example .env        # Windows
php artisan key:generate

# 3. Base de datos (SQLite por defecto)
#    Asegúrate de que exista database/database.sqlite (tocar archivo vacío en Windows):
type nul > database\database.sqlite

# 4. Migrar y sembrar datos de demostración
php artisan migrate:fresh --seed

# 5. Servidor local
php artisan serve
```

## Credenciales de demostración

| Rol                  | Correo                   | Contraseña |
| -------------------- | ------------------------ | ---------- |
| Administrador        | `elu@gmail.com`          | `elu123`   |
| Administrador        | `admin@farmacia-vital.com` | `admin123` |
| Farmacéutico vendedor | `edu@gmail.com`          | `edu123`   |

> Cambia las credenciales de los usuarios demo antes de usar el sistema en producción.

## Roles y permisos

| Módulo                       | Admin | Cajero |
| ---------------------------- | :---: | :----: |
| Panel / dashboard            | ✓     | ✓      |
| Ventas (registrar, listar)   | ✓     | ✓      |
| Anular ventas                | ✓     | ✗      |
| Inventario (medicamentos)    | ✓     | ✗      |
| Clientes                     | ✓     | ✗      |
| Categorías                   | ✓     | ✗      |

## Rutas principales

- `/` — sitio público (home, características, blog, contacto, etc.)
- `/dashboard` — panel de administración
- `/medicamentos` — inventario (solo admin)
- `/clientes` — clientes (solo admin)
- `/categorias` — categorías (solo admin)
- `/ventas` — listado de ventas
- `/ventas/nueva` — punto de venta

## Pruebas

```bash
php artisan test
```

La suite cubre autenticación, roles, inventario FEFO, clientes, categorías y el flujo completo de ventas y anulación.

## Stack

Laravel 12 · Blade · Tailwind CSS · Alpine.js · SQLite · PHPUnit · Pint