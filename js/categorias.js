function agregarCategoria(){
    var categoria = $('#nombreCategoria').val();
        
        if(categoria == ""){
            swal("¡Se debe agregar una categoría!");
            return false;
        }else{
            $.ajax({
                type: "POST",
                data:"categoria=" + categoria,
                url: "../procesos/categorias/agregarCategoria.php",
                success:function(respuesta){
                    respuesta = respuesta.trim();
                    if(respuesta == 1){
                        $('#tablaCategorias').load("categorias/tablaCategorias.php");
                        $('#nombreCategoria').val("")
                        swal(":D", "Agregado con Éxito!", "success");
                        
                    }else{
                        swal(":(", "Fallo al Agregar!", "error");
                    }
                }
            });
        }
}
//..
function eliminarCategorias(idCategoria){
    idCategoria = parseInt(idCategoria);

    if(idCategoria < 1){
        swal("No tines ID de Categoria!");
        return false;
    }else{
        //*******************************************************************
        swal({
            title: "¿Estas Seguro de Eliminar la Categoria?",
            text: "Una vez Elimina, no podra recuperarse",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        })
        .then((willDelete) => 
        {
            if (willDelete) {
                $.ajax({
                    type: "POST",
                    data: "idCategoria=" + idCategoria,
                    url: "../procesos/categorias/eliminarCategoria.php",
                    success:function(respuesta){
                        respuesta = respuesta.trim();
                        if(respuesta == 1){
                            $('#tablaCategorias').load("categorias/tablaCategorias.php");
                            swal("¡La categoria ha sido eliminada!",{
                                icon: "success",
                            });
                        }else{
                            swal(":(", "Fallo Al Eliminar!", "error");
                        }
                    }
                });
        }
        });
        //*******************************************************************
    }

}
//..

function obtenerDatosCategoria(idCategoria){
    $.ajax({
        type:"POST",
        data:"idCategoria=" + idCategoria,
        url:"../procesos/categorias/obtenerCategoria.php",
        success:function(respuesta){
            respuesta = jQuery.parseJSON(respuesta);
            $('#idCategoria').val(respuesta['idCategoria']);
            $('#categoriaU').val(respuesta['nombreCategoria']);
        }
    });
}
//..
function actualizaCategoria(){
    if($('#categoriaU').val() == ""){
        swal("No hay Categoria!!");
        return false;
    }else{
        $.ajax({
            type: "POST",
            data: $('#frmActualizarCategoria').serialize(),
            url: "../procesos/categorias/actulizaCategoria.php", 
            success:function(respuesta){
                respuesta = respuesta.trim();
                if(respuesta == 1){
                    $('#tablaCategorias').load("categorias/tablaCategorias.php");
                    swal(":D", "¡Categoria actualizada con éxito!", "success");
                    $('#btnCerrarUpdateCategoria').click();
                }else{
                    swal(":(", "Fallo al Actualizar!", "error");
                }
            }

        });
    }
}
//..