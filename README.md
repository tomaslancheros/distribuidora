<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Distribuidora Tomás Lancheros

Aplicación Laravel para consultar repuestos Bajaj NS 200, mantener inventario y registrar pedidos. Integra API Colombia para departamentos/ciudades y datos.gov.co para la TRM. Expone una API REST JSON protegida con tokens Sanctum.

### Instalación local (Windows)

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Configura en `.env` la conexión de base de datos de tu entorno. No subas ese archivo al repositorio; está excluido por `.gitignore`. Las URLs predeterminadas de las APIs están en `.env.example` y pueden ajustarse mediante `API_COLOMBIA_URL` y `TRM_URL`.

El seeder carga categorías y productos de ejemplo. Para crear un administrador/vendedor que pueda obtener un token de la API, ejecuta `php artisan tinker`:

```php
\App\Models\User::create([
    'name' => 'Administrador',
    'email' => 'admin@tudominio.com',
    'password' => 'usa-una-contrasena-segura',
    'is_admin' => true,
]);
```

El registro web (`/registro`) crea cuentas de cliente, no administradores. Si ya existe un usuario que deba administrar, promuévelo manualmente en Tinker con `\App\Models\User::where('email', 'correo@dominio.com')->update(['is_admin' => true]);`.

### API REST

La versión recomendada es `/api/v1`. También se mantienen las mismas rutas sin versión (`/api/...`) para compatibilidad con los ejemplos del taller. Envía `Accept: application/json`; para rutas protegidas agrega `Authorization: Bearer <token>`.

| Método | Endpoint | Acceso | Función |
|---|---|---|---|
| POST | `/api/v1/login` | Público, limitado | Valida credenciales de administrador/vendedor y entrega token Sanctum |
| GET | `/api/v1/estado` | Público | Estado del servicio y fecha |
| POST | `/api/v1/logout` | Token | Revoca el token actual |
| GET | `/api/v1/productos?buscar=&precio_max=` | Token | Lista paginada y filtra productos activos |
| GET | `/api/v1/productos/{id}` | Token | Consulta un producto |
| POST | `/api/v1/productos` | Token | Crea producto (201); valida datos |
| PUT/PATCH | `/api/v1/productos/{id}` | Token | Actualiza producto |
| DELETE | `/api/v1/productos/{id}` | Token | Elimina producto (204) |
| GET | `/api/v1/clientes` | Token | Lista clientes paginados |
| GET | `/api/v1/clientes/{id}` | Token | Consulta cliente |
| POST | `/api/v1/clientes` | Token | Registra cliente |
| GET | `/api/v1/pedidos` | Token | Lista pedidos del vendedor autenticado |
| POST | `/api/v1/pedidos` | Token | Crea pedido con varios productos y descuenta stock en una transacción |
| PATCH | `/api/v1/pedidos/{id}/estado` | Token | Cambia estado; al cancelar devuelve existencias |

Estados permitidos: `pendiente`, `confirmado`, `despachado`, `cancelado`. Los productos de un pedido no se pueden borrar, para conservar el historial.

### Consumo de APIs externas

- `/departamentos` consulta y muestra departamentos; los selectores cargan las ciudades al elegir un departamento.
- El catálogo consulta y muestra la TRM y precios aproximados en USD.
- Ambas integraciones usan `Http`, timeout de 10 segundos, caché de 10 minutos y respuesta amigable cuando falla el servicio.

### Postman y pruebas

Importa [Distribuidora API.postman_collection.json](./Distribuidora%20API.postman_collection.json). Antes de ejecutar la colección, configura las variables `adminEmail`, `adminPassword` y `categoriaId`. La colección incluye login, catálogo, CRUD, validación 422, clientes, pedidos, cancelación y logout.

Ejecuta `php artisan test` para las pruebas de autenticación, APIs, pedidos y manejo/caché de servicios externos.

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Acceso administrativo

El registro de clientes está disponible en `/registro`. Las cuentas registradas no tienen acceso al panel administrativo. El panel requiere una cuenta administradora; para crear una manualmente, ejecuta `php artisan tinker`:

Antes de usar el login o el registro por primera vez, aplica la migración con `php artisan migrate`.

```php
\App\Models\User::create([
    'name' => 'Administrador',
    'email' => 'admin@tudominio.com',
    'password' => 'usa-una-contrasena-segura',
    'is_admin' => true,
]);
```
