function agregarArchivosGestor() {
    var formData = new FormData(document.getElementById('frmArchivos'));
    $.ajax({
        url: '../procesos/gestor/guardarArchivos.php',
        type: 'POST',
        datatype: 'html',
        data: formData,
        cache: false,
        contentType: false,
        processData: false,
        success: function (respuesta) {
            respuesta = respuesta.trim()
            if (respuesta > 0) {
                $('#frmArchivos')[0].reset();
                $('#tablaGestorArchivos').load("gestor/tablaGestor.php");
                swal(":D", "¡Agregado con Éxito!", "success");

            }else {
                swal(":(", "¡Fallo al Agregar!", "error");
            }
        }
    });

}
//..
function eliminarArchivo(idArchivo){
    swal({
        title: "Estas Seguro de Eliminar este Archivo?",
        text: "Una vez Eliminado, No Podras Recuperarlo!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    })
        .then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    type: "POST" , 
                    data: "idArchivo=" + idArchivo, 
                    url: "../procesos/gestor/eliminaArchivo.php",
                    success:function(respuesta){
                        respuesta = respuesta.trim();
                        if(respuesta == 1){
                            $('#tablaGestorArchivos').load("gestor/tablaGestor.php");
                            swal("¡Archivo Eliminado!", {
                                icon: "success",
                            });
                        }else{
                            swal("¡Error al Eliminar!", {
                                icon: "error",
                            });
                        }

                    }
                });

            }
        });
}
//..

function obtenerArchivoPorId(idArchivo) {
    $.ajax({
        type: "POST",
        data: "idArchivo=" + idArchivo,
        url: "../procesos/gestor/obtenerArchivo.php",
        success:function(respuesta){
            $('#archivoObtenido').html(respuesta);
        }
    });
}