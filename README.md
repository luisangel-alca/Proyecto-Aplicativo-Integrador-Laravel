# Sistema de Facturación y Control de Inventarios

Proyecto Aplicativo Integrador del curso **Desarrollo Web Integrado** (IV semestre). Carrera de Desarrollo de Sistemas de Información, IESTP "Pedro P. Díaz", Arequipa.

Es una aplicación web en **Laravel 12** y **MySQL/MariaDB** (XAMPP). Permite registrar clientes, proveedores y artículos, actualizar el stock con un kardex, emitir facturas con cálculo automático del IGV, registrar devoluciones y anular facturas. También genera consultas y reportes en **PDF** y **Excel**, tiene control de acceso por **roles y permisos** y una **API REST** con tokens.

## Entregables

- 📄 **Informe técnico:** [`INFORME DEL PROYECTO.pdf`](./INFORME%20DEL%20PROYECTO.pdf)
- 🗄️ **Script de la base de datos:** [`database/sql/facturacion_laravel.sql`](./database/sql/facturacion_laravel.sql) (estructura y datos de prueba, importable en phpMyAdmin)
- 👥 **Integrantes:** [`integrantes.txt`](./integrantes.txt)

## Equipo

| Integrante | Función |
|---|---|
| Alvarez Calloapaza, Luis Angel | Jefe de proyecto |
| Velásquez Quille, Juaquín David | Programador |
| Araujo Chavez, Aldair Alexander | Programador |
| Choque Vargas, Aaron Stef | Documentación y pruebas |

Docente: Ing. Duilio Andre Chavez Cuarite

## Tecnologías

- PHP 8.2 y Laravel 12 (arquitectura MVC, Eloquent ORM, Blade)
- MySQL / MariaDB 10.4 (XAMPP 8.2)
- Bootstrap 5.3, Bootstrap Icons y Chart.js, guardados localmente en `public/vendor` (funcionan sin internet)
- `spatie/laravel-permission`: roles y permisos
- `laravel/sanctum`: autenticación de la API REST con tokens
- `barryvdh/laravel-dompdf`: reportes PDF
- `maatwebsite/excel`: exportación a Excel

## Instalación en XAMPP (Windows)

1. Inicie **Apache** y **MySQL** desde el panel de XAMPP.
2. Copie el proyecto en `C:\xampp\htdocs\facturacion-laravel`.
3. Cree la base de datos `facturacion_laravel` (utf8mb4) en phpMyAdmin. Si prefiere no usar las migraciones, importe directamente `database/sql/facturacion_laravel.sql`.
4. En una terminal, dentro de la carpeta del proyecto:

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
```

5. Abra **http://localhost/facturacion-laravel/public**.

Para reiniciar la base de datos con los datos de demostración, ejecute `php artisan migrate:fresh --seed`.

## Usuarios de prueba

La contraseña de todos es `password`.

| Correo | Rol |
|---|---|
| admin@facturacion.test | Administrador |
| jvelasquez@facturacion.test | Vendedor |
| aaraujo@facturacion.test | Vendedor |
| achoque@facturacion.test | Almacenero |

## Roles

- **Administrador:** tiene acceso total. Gestiona usuarios, roles y catálogos, anula facturas y exporta reportes.
- **Vendedor:** registra clientes, factura, registra devoluciones y consulta sus propias ventas. No ve los costos ni las facturas de otros vendedores.
- **Almacenero:** gestiona proveedores y artículos, actualiza el stock (entradas, salidas y ajustes) y consulta el inventario valorizado.

Los permisos de cada rol se pueden cambiar desde **Administración → Roles y permisos**.

## Módulos

| Requerimiento del docente | Implementación |
|---|---|
| Registro y búsqueda de clientes | `ClienteController`: CRUD, búsqueda, borrado lógico y exportación a Excel |
| Registro y lista de artículos | `ArticuloController`: CRUD con imagen, filtros y alerta de stock bajo |
| Registro y lista de proveedores | `ProveedorController`: CRUD y artículos de cada proveedor |
| Actualizar stock de artículos | `InventarioController`: entradas, salidas y ajustes, con kardex |
| Realizar venta (facturar) | `FacturaController` + `FacturacionService`: transacción, IGV del 18 % y factura en PDF |
| Devoluciones | `DevolucionController`: devolución parcial que repone el stock |
| Consultas | `ReporteController`: ventas, artículos más vendidos e inventario valorizado (PDF y Excel) |

## API REST

Prefijo: `/api`. Envíe la cabecera `Accept: application/json`.

| Método | Ruta | Descripción |
|---|---|---|
| POST | `/api/login` | Recibe `email` y `password`; devuelve el token |
| GET | `/api/me` | Usuario autenticado, su rol y sus permisos |
| POST | `/api/logout` | Revoca el token |
| GET / POST | `/api/articulos` | Lista (`?buscar=`, `?stock_bajo=1`) / crea |
| GET / PUT / DELETE | `/api/articulos/{id}` | Muestra / actualiza / elimina |
| GET / POST | `/api/clientes` | Lista / crea |
| GET / PUT / DELETE | `/api/clientes/{id}` | Muestra / actualiza / elimina |
| GET / POST | `/api/facturas` | Lista (`?desde=&hasta=`) / registra una venta |
| GET | `/api/facturas/{id}` | Detalle de la factura |

Ejemplo:

```bash
curl -X POST http://localhost/facturacion-laravel/public/api/login \
     -H "Accept: application/json" -d "email=admin@facturacion.test&password=password"

curl http://localhost/facturacion-laravel/public/api/articulos \
     -H "Accept: application/json" -H "Authorization: Bearer <TOKEN>"
```

## Pruebas automatizadas

```bash
php artisan test
```

Son 37 pruebas: autenticación, permisos por rol, CRUD, facturación, devoluciones, anulación, exportaciones y API. Usan SQLite en memoria, así que no modifican la base de datos real.
