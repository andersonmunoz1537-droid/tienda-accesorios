# Tienda de Accesorios — Facturación y Control de Stock

Proyecto aplicativo desarrollado en PHP + MySQL para el curso de DESARROLLO DE APLICACIONES BACKEND.
Sistema de facturación y control de stock adaptado a una tienda de accesorios,
separada en categorías **Hombre** y **Mujer** con subcategorías por tipo de accesorio.

## Integrantes del equipo

| Rol | Nombres y Apellidos |
|---|---|
| Jefe de Proyecto | Muñoz Condori, Andersson Piero |
| Programador 1 | Huanca Apaza, Yack |
| Programador 2 | Cisneros Chambi, Alejandro Adrian |
| Documentación y Pruebas | Nina Parillo, Geraldine Adriana |

## Requerimientos funcionales cubiertos

1. Registro de ventas (contado / crédito)
2. Mantenimiento de clientes
3. Mantenimiento de productos
4. Mantenimiento de proveedores
5. Clasificación de productos en categorías (jerárquicas: género → subcategoría)
6. Control de stock (se descuenta automáticamente al vender)
7. Listado de ventas por día y entre fechas
8. Consulta de ventas por cliente
9. Consulta de ventas por producto
10. Ranking de ventas por importe

## Tecnologías

- **Backend:** PHP (PDO para acceso a datos)
- **Base de datos:** MySQL (XAMPP / phpMyAdmin)
- **Frontend:** Bootstrap 5, plantilla Start Bootstrap "Agency" adaptada
- **Entorno de desarrollo:** Visual Studio Code

## Procedimiento de desarrollo
 
El proyecto se desarrolló siguiendo estas etapas:
 
**1. Análisis de requerimientos**
Se partió de los 10 requerimientos funcionales entregados por el docente (registro de
ventas, mantenimiento de clientes/productos/proveedores, categorización, control de
stock, listados y consultas) y del diseño de base de datos base (tablas Clientes,
Facturas, DetalleFactura, Productos, Proveedores, Categorias, Usuarios, CondicionVenta).
 
**2. Adaptación del dominio al caso de negocio**
Se decidió aplicar estos requerimientos a una tienda de accesorios, separada en dos
categorías raíz (Hombre / Mujer) con subcategorías por tipo de accesorio (relojes,
aretes, collares, bolsos, etc.). Para esto se modificó la tabla `Categorias` original
(de un solo nivel) agregándole una columna `idcategoriapadre`, convirtiéndola en una
estructura jerárquica de dos niveles sin romper ninguno de los requerimientos pedidos.
 
**3. Diseño e implementación de la base de datos**
Se escribió el script `db/tienda_accesorios.sql` con las 8 tablas, sus relaciones
(claves foráneas) y datos de prueba (10 clientes, 10 productos, 10 proveedores,
categorías jerárquicas, condiciones de venta y usuarios), para importar en MySQL
mediante phpMyAdmin (XAMPP).
 
**4. Definición de la arquitectura del proyecto**
Se organizó el backend en PHP plano (sin framework) en carpetas por módulo,
replicando la estructura del "Menú de Opciones" pedido por el docente
(Archivos, Procesos, Consultas, Herramientas), con una capa de conexión centralizada
(`config/conexion.php` vía PDO) y componentes reutilizables (`includes/header.php`,
`navbar.php`, `footer.php`).
 
**5. Desarrollo de los módulos CRUD**
Se construyeron los mantenimientos de Categorías, Productos, Proveedores, Clientes y
Usuarios (listar / agregar / editar / eliminar), validando en cada eliminación que no
existan registros dependientes (por ejemplo, no se puede borrar una categoría con
subcategorías o productos asociados).
 
**6. Proceso de ventas**
Se implementó `ventas/registrar.php`: un formulario con detalle dinámico (varios
productos por venta) que calcula el valor de venta e IGV, y registra la factura y su
detalle dentro de una transacción SQL (`beginTransaction` / `commit` / `rollBack`),
descontando el stock de forma segura para evitar inconsistencias si falla algún ítem.
 
**7. Autenticación**
Se agregó `auth/login.php` y `logout.php` con sesiones PHP y contraseñas hasheadas
(`password_hash` / `password_verify`), protegiendo todas las páginas internas mediante
una verificación de sesión centralizada en `includes/header.php`.
 
**8. Consultas y reportes**
Se desarrollaron las 6 consultas pedidas: stock de productos, ventas por día, ventas
entre fechas, ventas por cliente, ventas por producto y ranking de ventas por importe.
 
**9. Diseño visual**
Se adaptó la plantilla Bootstrap "Agency" (proporcionada como referencia de diseño)
al sistema: navbar oscuro con menús desplegables, pantalla de login tipo "masthead"
con imagen de fondo, y un dashboard con indicadores clave (productos activos, clientes,
stock crítico, ventas del día).
 
**10. Documentación y control de versiones**
Se documentó el código con comentarios explicativos en los archivos con lógica propia
(transacción de ventas, jerarquía de categorías, autenticación), se redactó este
README y se publicó el proyecto en un repositorio público de GitHub.

## Estructura del proyecto

```
tienda_accesorios/
├── db/                  → script SQL (base de datos + datos de prueba)
├── config/              → conexión PDO
├── includes/            → header, navbar, footer reutilizables
├── auth/                → login / logout
├── categorias/          → CRUD de categorías (jerarquía Hombre/Mujer)
├── productos/           → CRUD de productos (accesorios)
├── proveedores/         → CRUD de proveedores
├── clientes/            → CRUD de clientes
├── usuarios/            → CRUD de usuarios del sistema
├── ventas/              → registro de ventas (descuenta stock)
├── consultas/           → reportes (stock, ventas por día/fecha/cliente/producto, ranking)
├── herramientas/        → cambio de contraseña
└── assets/              → CSS, JS, imágenes
```

## Diseño de la base de datos

El modelo: `Clientes`, `Usuarios`, `CondicionVenta`, `Facturas`, `DetalleFactura`,
`Productos`, `Categorias` y `Proveedores`.

La tabla `Categorias` es **jerárquica** (columna `idcategoriapadre`): las categorías raíz
(`Hombre`, `Mujer`) no tienen padre, y cada subcategoría (Relojes, Aretes, Collares, etc.)
apunta a su categoría raíz. Esto permite clasificar cada accesorio por género y tipo.

![alt text](<assets/img/Diagrama ER.png>)


## Instalación y ejecución local

1. Clonar este repositorio dentro de `htdocs` de tu instalación de XAMPP:
   ```
   git clone <https://github.com/andersonmunoz1537-droid/tienda-accesorios.git> tienda_accesorios
   ```
2. Iniciar Apache y MySQL desde el panel de XAMPP.
3. Abrir phpMyAdmin (`http://localhost/phpmyadmin`) e importar `db/tienda_accesorios.sql`.
4. Abrir `http://localhost/tienda_accesorios/db/hashear_passwords_iniciales.php` **una sola vez**
   (convierte las contraseñas semilla a formato seguro) y luego eliminar ese archivo.
5. Ingresar a `http://localhost/tienda_accesorios/` — usuario: `admin`, contraseña: `admin123`.

## Capturas de pantalla

![alt text](assets/img/usuarios.png) ![alt text](<assets/img/registrar venta.png>) ![alt text](assets/img/login.png) ![alt text](assets/img/index.png) ![alt text](<assets/img/herramienta contraseña.png>) ![alt text](<assets/img/consulta de stock.png>) ![alt text](assets/img/categorias.png)

## Autores

Ver tabla de integrantes al inicio de este documento.