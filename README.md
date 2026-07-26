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