$(document).ready(function(){
    listarProductos();
    acomodarSecciones();
    activarSeccionVisible();

    $(window).on("scroll resize", activarSeccionVisible);
    $(".menu-rapido a").on("click", function(){
        const destino = $(this).attr("href");
        setTimeout(function(){
            marcarSeccion(destino);
        }, 300);
    });
});

function acomodarSecciones(){
    $(".animar-entrada").each(function(indice){
        $(this).css("animation-delay", (indice * 0.10) + "s");
    });
}

function marcarSeccion(idSeccion){
    $(".panel, .metricas").removeClass("seccion-activa");
    $(".menu-rapido a").removeClass("activo");

    $(idSeccion).addClass("seccion-activa");
    $('.menu-rapido a[href="' + idSeccion + '"]').addClass("activo");
}

function activarSeccionVisible(){
    const secciones = ["#registro", "#metricas", "#tabla", "#graficoSeccion"];
    const puntoReferencia = $(window).scrollTop() + ($(window).height() * 0.38);
    let seccionActual = "#metricas";

    secciones.forEach(function(id){
        const elemento = $(id);
        if(elemento.length && elemento.offset().top <= puntoReferencia){
            seccionActual = id;
        }
    });

    marcarSeccion(seccionActual);
}

function mostrarNotificacion(mensaje){
    const caja = $("#notificacion");
    caja.text(mensaje).addClass("activa");

    setTimeout(function(){
        caja.removeClass("activa");
    }, 2300);
}

function limpiarFormulario(){
    $("#frmProducto")[0].reset();
    $("#id").val("");
    $("#nombre").focus();
}

function escaparTexto(texto){
    return String(texto ?? "")
        .replaceAll("&", "&amp;")
        .replaceAll("<", "&lt;")
        .replaceAll(">", "&gt;")
        .replaceAll('"', "&quot;")
        .replaceAll("'", "&#039;");
}

function formatoMoneda(valor){
    return new Intl.NumberFormat('es-PE', {
        style:'currency',
        currency:'PEN'
    }).format(Number(valor) || 0);
}

// REGISTRAR PRODUCTO
$("#frmProducto").submit(function(e){
    e.preventDefault();

    $.ajax({
        url:'ajax/productoAjax.php',
        type:'POST',
        data:{
            accion:'guardar',
            nombre:$("#nombre").val(),
            stock:$("#stock").val(),
            precio:$("#precio").val()
        },
        success:function(){
            limpiarFormulario();
            listarProductos();
            mostrarNotificacion("Producto registrado correctamente");
        }
    });
});

// LISTAR PRODUCTOS
function listarProductos(){
    $.ajax({
        url:'ajax/productoAjax.php',
        type:'POST',
        data:{accion:'listar'},
        success:function(respuesta){
            let datos = JSON.parse(respuesta || "[]");
            renderizarMetricas(datos);
            renderizarTabla(datos);
            generarGrafico(datos);
            acomodarSecciones();
            activarSeccionVisible();
        }
    });
}

function renderizarMetricas(datos){
    const totalProductos = datos.length;
    const stockTotal = datos.reduce((suma, producto) => suma + Number(producto.stock || 0), 0);
    const valorInventario = datos.reduce((suma, producto) => suma + (Number(producto.stock || 0) * Number(producto.precio || 0)), 0);
    const stockBajo = datos.filter(producto => Number(producto.stock || 0) < 5).length;

    const promedioStock = totalProductos > 0 ? Math.round(stockTotal / totalProductos) : 0;
    const precioPromedio = totalProductos > 0 ? valorInventario / Math.max(stockTotal, 1) : 0;
    const estadoStock = stockBajo > 0 ? stockBajo + " producto(s) por revisar" : "Inventario estable";

    $("#totalProductos").text(totalProductos).closest(".tarjeta-metrica").find(".tendencia-metrica").text("Base actualizada");
    $("#stockTotal").text(stockTotal).closest(".tarjeta-metrica").find(".tendencia-metrica").text("Promedio: " + promedioStock + " unidades");
    $("#valorInventario").text(formatoMoneda(valorInventario)).closest(".tarjeta-metrica").find(".tendencia-metrica").text("Precio prom.: " + formatoMoneda(precioPromedio));
    $("#stockBajo").text(stockBajo).closest(".tarjeta-metrica").find(".tendencia-metrica").text(estadoStock);
}

function renderizarTabla(datos){
    if(datos.length === 0){
        $("#tablaProductos").html('<div class="estado-vacio">Aún no hay productos registrados.</div>');
        return;
    }

    let tabla = `
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Producto</th>
                    <th>Stock</th>
                    <th>Precio</th>
                    <th>Valor total</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
    `;

    datos.forEach(producto => {
        const id = Number(producto.id);
        const nombre = escaparTexto(producto.nombre);
        const stock = Number(producto.stock || 0);
        const precio = Number(producto.precio || 0);
        const valorTotal = stock * precio;
        const claseStock = stock < 5 ? "badge-bajo" : "badge-ok";

        tabla += `
            <tr>
                <td>#${id}</td>
                <td>${nombre}</td>
                <td><span class="badge ${claseStock}">${stock}</span></td>
                <td>${formatoMoneda(precio)}</td>
                <td>${formatoMoneda(valorTotal)}</td>
                <td>
                    <div class="acciones-tabla">
                        <button class="btn-tabla btn-editar" onclick="editarProducto(${id})">Editar</button>
                        <button class="btn-tabla btn-eliminar" onclick="eliminar(${id})">Eliminar</button>
                    </div>
                </td>
            </tr>
        `;
    });

    tabla += `
            </tbody>
        </table>
    `;

    $("#tablaProductos").html(tabla);
}

// EDITAR PRODUCTOS
function editarProducto(id){
    $.ajax({
        url:'ajax/productoAjax.php',
        type:'POST',
        data:{
            accion:'buscar',
            id:id
        },
        success:function(respuesta){
            const producto = JSON.parse(respuesta || "{}");

            $("#id").val(producto.id);
            $("#nombre").val(producto.nombre);
            $("#stock").val(producto.stock);
            $("#precio").val(producto.precio);

            document.getElementById("registro").scrollIntoView({behavior:"smooth", block:"start"});
            mostrarNotificacion("Producto listo para actualizar");
        }
    });
}

// ACTUALIZAR PRODUCTOS
function actualizarProducto(){
    if(!$("#id").val()){
        mostrarNotificacion("Selecciona un producto de la tabla");
        return;
    }

    $.ajax({
        url:'ajax/productoAjax.php',
        type:'POST',
        data:{
            accion:'actualizar',
            id:$("#id").val(),
            nombre:$("#nombre").val(),
            stock:$("#stock").val(),
            precio:$("#precio").val()
        },
        success:function(){
            limpiarFormulario();
            listarProductos();
            mostrarNotificacion("Producto actualizado correctamente");
        }
    });
}

// ELIMINAR PRODUCTOS
function eliminar(id){
    if(confirm("¿Desea eliminar el producto?")){
        $.ajax({
            url:'ajax/productoAjax.php',
            type:'POST',
            data:{
                accion:'eliminar',
                id:id
            },
            success:function(){
                listarProductos();
                mostrarNotificacion("Producto eliminado correctamente");
            }
        });
    }
}

let grafico;

function generarGrafico(datos){
    const nombres = datos.map(producto => producto.nombre);
    const stock = datos.map(producto => Number(producto.stock || 0));

    const ctx = document.getElementById('grafico');

    if(grafico){
        grafico.destroy();
    }

    grafico = new Chart(ctx,{
        type:'bar',
        data:{
            labels:nombres,
            datasets:[{
                label:'Stock disponible',
                data:stock,
                borderWidth:1,
                borderRadius:12,
                backgroundColor:'rgba(37, 99, 235, 0.78)',
                hoverBackgroundColor:'rgba(20, 184, 166, 0.86)'
            }]
        },
        options:{
            responsive:true,
            maintainAspectRatio:false,
            animation:{
                duration:900,
                easing:'easeOutQuart'
            },
            plugins:{
                legend:{
                    display:true,
                    labels:{
                        font:{weight:'bold'}
                    }
                }
            },
            scales:{
                y:{
                    beginAtZero:true,
                    ticks:{precision:0},
                    title:{
                        display:true,
                        text:'Cantidad en stock'
                    }
                },
                x:{
                    title:{
                        display:true,
                        text:'Productos registrados'
                    }
                }
            }
        }
    });
}
