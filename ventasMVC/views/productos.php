<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Ventas MVC</title>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="assets/estilos.css">
</head>
<body>

    <main class="app">
        <header class="hero panel animar-entrada">
            <div>
                <span class="etiqueta">Proyecto MVC</span>
                <h1>Sistema de Ventas</h1>
                <p>
                    Registra productos, controla el stock, revisa métricas y visualiza la información mediante una tabla y un gráfico dinámico.
                </p>
            </div>

            <nav class="menu-rapido">
                <a href="#registro">Registro</a>
                <a href="#metricas">Métricas</a>
                <a href="#tabla">Tabla</a>
                <a href="#graficoSeccion">Gráfico</a>
            </nav>
        </header>

        <section id="metricas" class="metricas animar-entrada">
            <article class="tarjeta-metrica">
                <span>Total productos</span>
                <strong id="totalProductos">0</strong>
                <small>Productos registrados</small>
                <em class="tendencia-metrica">Base actualizada</em>
            </article>

            <article class="tarjeta-metrica">
                <span>Stock total</span>
                <strong id="stockTotal">0</strong>
                <small>Unidades disponibles</small>
                <em class="tendencia-metrica">Promedio: 0 unidades</em>
            </article>

            <article class="tarjeta-metrica">
                <span>Valor inventario</span>
                <strong id="valorInventario">S/ 0.00</strong>
                <small>Stock por precio</small>
                <em class="tendencia-metrica">Precio prom.: S/ 0.00</em>
            </article>

            <article class="tarjeta-metrica">
                <span>Stock bajo</span>
                <strong id="stockBajo">0</strong>
                <small>Menos de 5 unidades</small>
                <em class="tendencia-metrica">Inventario estable</em>
            </article>
        </section>

        <section id="registro" class="panel layout-dos-columnas animar-entrada">
            <div class="texto-seccion">
                <span class="etiqueta">Registro</span>
                <h2>Registrar producto</h2>
                <p>
                    Completa los datos del producto para guardarlo o actualizarlo dentro del sistema.
                </p>
            </div>

            <form id="frmProducto" class="formulario-card">
                <input type="hidden" id="id" name="id">

                <div class="grupo-campo">
                    <label for="nombre">Nombre del producto</label>
                    <input type="text" id="nombre" name="nombre" placeholder="Ejemplo: Arroz superior" required>
                </div>

                <div class="fila-campos">
                    <div class="grupo-campo">
                        <label for="stock">Stock</label>
                        <input type="number" id="stock" name="stock" min="0" placeholder="0" required>
                    </div>

                    <div class="grupo-campo">
                        <label for="precio">Precio</label>
                        <input type="number" step="0.01" id="precio" name="precio" min="0" placeholder="0.00" required>
                    </div>
                </div>

                <div class="acciones-formulario">
                    <button type="submit" class="btn btn-principal">Guardar</button>
                    <button type="button" class="btn btn-secundario" onclick="actualizarProducto()">Actualizar</button>
                    <button type="button" class="btn btn-limpiar" onclick="limpiarFormulario()">Limpiar</button>
                </div>
            </form>
        </section>

        <section id="tabla" class="panel animar-entrada">
            <div class="encabezado-seccion">
                <div>
                    <span class="etiqueta">Listado</span>
                    <h2>Tabla de productos</h2>
                </div>

                <a class="btn-reporte" href="reportes/reportePDF.php" target="_blank">Generar reporte PDF</a>
            </div>

            <div id="tablaProductos" class="tabla-contenedor"></div>
        </section>

        <section id="graficoSeccion" class="panel animar-entrada">
            <div class="encabezado-seccion">
                <div>
                    <span class="etiqueta">Análisis</span>
                    <h2>Stock por producto</h2>
                </div>
            </div>

            <div class="grafico-card">
                <canvas id="grafico"></canvas>
            </div>
        </section>
    </main>

    <div id="notificacion" class="notificacion"></div>

    <script src="assets/js/producto.js"></script>
</body>
</html>
