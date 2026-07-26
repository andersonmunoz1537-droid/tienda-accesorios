<nav class="navbar navbar-expand-lg navbar-dark navbar-shrink" id="mainNav">
  <div class="container">
    <a class="navbar-brand" href="/tienda_accesorios/index.php">Tienda de Accesorios</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
      Menu
      <i class="fas fa-bars ms-1"></i>
    </button>
    <div class="collapse navbar-collapse" id="navbarResponsive">
      <ul class="navbar-nav text-uppercase ms-auto py-4 py-lg-0">

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Archivos</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/tienda_accesorios/productos/listar.php">Productos</a></li>
            <li><a class="dropdown-item" href="/tienda_accesorios/clientes/listar.php">Clientes</a></li>
            <li><a class="dropdown-item" href="/tienda_accesorios/proveedores/listar.php">Proveedores</a></li>
            <li><a class="dropdown-item" href="/tienda_accesorios/categorias/listar.php">Categorías</a></li>
            <li><a class="dropdown-item" href="/tienda_accesorios/usuarios/listar.php">Usuarios</a></li>
          </ul>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Procesos</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/tienda_accesorios/ventas/registrar.php">Registrar Ventas</a></li>
          </ul>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Consultas</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/tienda_accesorios/consultas/stock_productos.php">Stock Productos</a></li>
            <li><a class="dropdown-item" href="/tienda_accesorios/consultas/ventas_dia.php">Ventas por Día</a></li>
            <li><a class="dropdown-item" href="/tienda_accesorios/consultas/ventas_fecha.php">Ventas por Fecha</a></li>
            <li><a class="dropdown-item" href="/tienda_accesorios/consultas/venta_cliente.php">Venta por Cliente</a></li>
            <li><a class="dropdown-item" href="/tienda_accesorios/consultas/venta_producto.php">Venta por Producto</a></li>
            <li><a class="dropdown-item" href="/tienda_accesorios/consultas/ranking_ventas.php">Ranking de Ventas</a></li>
          </ul>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Herramientas</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/tienda_accesorios/herramientas/cambiar_password.php">Cambiar Password</a></li>
          </ul>
        </li>

        <li class="nav-item">
          <span class="nav-link"><?= htmlspecialchars($_SESSION['nomusuario'] ?? '') ?></span>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/tienda_accesorios/auth/logout.php">Salir</a>
        </li>

      </ul>
    </div>
  </div>
</nav>