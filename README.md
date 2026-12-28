# SIPRO: sistema de ventas y reparaciones

Proyecto integrador. SIPRO es una aplicación web para administrar los clientes, empleados, productos, ventas y reparaciones de un negocio de equipo de cómputo, Soluciones Informáticas Profesionales de Toluca.

## Qué hace

- **Acceso:** inicio de sesión con correo y contraseña, y recuperación de contraseña por correo.
- **Roles:** el administrador usa todo el sistema; el vendedor usa todo menos la gestión de usuarios.
- **Usuarios, clientes, empleados, productos y categorías:** alta, consulta, modificación y eliminación.
- **Ventas:** cada venta registra un cliente, el empleado que atiende y uno o varios productos. El folio y el total se generan solos.
- **Inventario:** al vender se descuentan las existencias; al eliminar la venta se regresan. No se puede vender más de lo que hay.
- **Reparaciones:** registra el equipo de un cliente, su falla, el costo y el estado: Recibido, En reparación, Terminado o Entregado.
- **Reportes:** todos los módulos, menos categorías, se exportan a PDF y a Excel.
- **Diseño adaptable:** funciona en celulares, tablets y computadoras, en vertical y en horizontal.

## Tecnologías

| Parte | Herramienta |
|---|---|
| Lenguaje | PHP 8.5 |
| Framework | Laravel 13 |
| Base de datos | MySQL / MariaDB |
| Vistas | Blade, Bootstrap 4 y DataTables |
| Reportes | laravel-dompdf (PDF) y Laravel Excel |
| Pruebas | Pest |

## Base de datos

| Tabla | Qué guarda | Con qué se relaciona |
|---|---|---|
| `usuarios` | Cuentas para entrar al sistema y su rol | Una cuenta puede ser de un empleado |
| `empleados` | Personas que atienden | Atienden muchas ventas y reparaciones |
| `clientes` | Personas que compran o traen equipos | Tienen muchas ventas y reparaciones |
| `categorias` | Tipos de producto: laptops, redes, etc. | Agrupan muchos productos |
| `productos` | Lo que se vende, su precio y existencias | Pertenecen a una categoría |
| `ventas` | Folio, cliente y empleado de cada venta | Tienen uno o varios detalles |
| `detalle_ventas` | Producto, cantidad y precio de cada renglón de la venta | Une `ventas` con `productos` |
| `reparaciones` | Equipo, falla, estado y costo | Son de un cliente y las atiende un empleado |

En el diagrama, `PK` es la llave primaria, `FK` la llave foránea (el `id` de otra tabla) y `UK` un dato que no se puede repetir.

```mermaid
erDiagram
    USUARIOS  |o--o| EMPLEADOS : "accede como"
    CLIENTES  ||--o{ VENTAS : "realiza"
    EMPLEADOS ||--o{ VENTAS : "atiende"
    VENTAS    ||--|{ DETALLE_VENTAS : "contiene"
    PRODUCTOS ||--o{ DETALLE_VENTAS : "aparece en"
    CATEGORIAS ||--o{ PRODUCTOS : "agrupa"
    CLIENTES  ||--o{ REPARACIONES : "solicita"
    EMPLEADOS ||--o{ REPARACIONES : "atiende"

    USUARIOS {
        bigint id PK
        string nombre
        string usuario UK
        string email UK
        string password
        string rol
    }
    CATEGORIAS {
        bigint id PK
        string nombre UK
    }
    EMPLEADOS {
        bigint id PK
        bigint usuario_id FK, UK
        string nombre
        string apellido_paterno
        string apellido_materno
        string telefono
        string direccion
    }
    CLIENTES {
        bigint id PK
        string nombre
        string apellido_paterno
        string apellido_materno
        string email
        string telefono
        string direccion
    }
    PRODUCTOS {
        bigint id PK
        bigint categoria_id FK
        string producto
        string serie
        string caracteristicas
        int cantidad
        decimal precio
    }
    VENTAS {
        bigint id PK
        string folio UK
        bigint cliente_id FK
        bigint empleado_id FK
        string descripcion
    }
    DETALLE_VENTAS {
        bigint id PK
        bigint venta_id FK
        bigint producto_id FK
        int cantidad
        decimal precio_unitario
    }
    REPARACIONES {
        bigint id PK
        string folio UK
        bigint cliente_id FK
        bigint empleado_id FK
        string equipo
        string serie
        string falla
        string estado
        decimal costo
    }
```

Reglas principales:

- Una venta puede llevar varios productos y un producto puede estar en varias ventas. `detalle_ventas` es la tabla intermedia de esa relación.
- `precio_unitario` guarda el precio del momento de la venta, así que un cambio de precio no altera las ventas anteriores.
- El total no se guarda: se calcula sumando `cantidad × precio_unitario`.
- No se puede eliminar un cliente o empleado con ventas o reparaciones, un producto vendido ni una categoría con productos.
- La cuenta de usuario de un empleado es opcional.

### Dónde cambiar algo

Para agregar un campo, por ejemplo `marca` en productos, se modifica en este orden:

1. **Migración:** agrega la columna en `create_productos_table.php`.
2. **Modelo:** agrega `'marca'` a `$fillable` en `Producto.php`.
3. **Seeder:** agrega el dato en `ProductoSeeder.php`, si la columna es obligatoria.
4. **Controlador:** en `ProductosController.php`, agrega la regla en `validate` y la línea `$producto->marca = $request->marca;`, tanto al guardar como al editar.
5. **Vistas:** agrega el campo en `nuevo` y `editar`, y la columna en `productos` y `detalle`. Si debe salir en los reportes, también en `pdf` y `export`.
6. **Base de datos:** ejecuta `php artisan migrate:fresh --seed`. **Este comando borra todos los datos** y crea las tablas de nuevo.
7. **Pruebas:** si el campo es obligatorio, agrégalo también a los datos de `tests/Feature/SistemaTest.php` y ejecuta `php artisan test`.

## Instalación

Necesitas PHP 8.5 con las extensiones `gd`, `zip` y `pdo_mysql`, Composer y MySQL o MariaDB (por ejemplo, con XAMPP).

1. Descarga el proyecto e instala las dependencias:

   ```sh
   git clone https://github.com/AlexisMG200500/proyecto_integrador.git
   cd proyecto_integrador
   composer install
   ```

2. Crea el archivo de configuración. En Windows usa `copy` en lugar de `cp`:

   ```sh
   cp .env.example .env
   php artisan key:generate
   ```

3. Crea en MySQL una base de datos llamada `proyecto_integrador` y configura la conexión en `.env`:

   ```ini
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=proyecto_integrador
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. Crea las tablas con datos de ejemplo e inicia el servidor:

   ```sh
   php artisan migrate --seed
   php artisan serve
   ```

5. Abre <http://localhost:8000> y entra con un usuario de ejemplo:

   | Rol | Correo | Contraseña |
   |---|---|---|
   | Administrador | `maria.lopez@example.com` | `12345` |
   | Vendedor | `juan.perez@example.com` | `12345` |

   Estas cuentas son solo para pruebas; no las uses en un servidor público.

Para que la recuperación de contraseña envíe correos reales, configura las variables `MAIL_*` en `.env`. `APP_URL` debe ser la dirección real del sitio, porque con ella se arma el enlace del correo. Con el valor inicial, `MAIL_MAILER=log`, el mensaje se escribe en `storage/logs`.

## Pruebas

```sh
php artisan test
```

Usan una base de datos temporal en memoria (requiere la extensión `pdo_sqlite`), por lo que no modifican los datos de MySQL.

## Estructura

| Carpeta | Contenido |
|---|---|
| `app/Http/Controllers` | Lógica de cada módulo |
| `app/Models` | Modelos y sus relaciones |
| `app/Exports` | Reportes de Excel |
| `database/migrations` | Estructura de las tablas |
| `database/seeders` | Datos de ejemplo |
| `resources/views` | Pantallas y plantillas de PDF |
| `public/css/responsive.css` | Ajustes para celulares y tablets |
| `routes/web.php` | Rutas |
| `tests/Feature` | Pruebas automáticas |
