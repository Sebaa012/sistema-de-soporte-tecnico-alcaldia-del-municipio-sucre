$(function(){
    cargarPendientes();

    function cargarPendientes(){
        $.get('../controlador/con_ver_pendientes.php', function(response){
            let data = JSON.parse(response);
            let template = '';
            
            data.pendientes.forEach(p => {
                let opciones = '<option value="" disabled selected>Reasignar a...</option>';
                data.tecnicos.forEach(tec => {
                    opciones += `<option value="${tec.TECNICO}">${tec.TECNICO}</option>`;
                });

                template += `
                    <tr idTicket="${p.ID_TICKET}" idResol="${p.ID_RESOL}">
                        <td class="d-block d-md-table-cell"><b>#${p.ID_TICKET}</b></td>
                        <td class="d-block d-md-table-cell">${p.SOLICITANTE}</td>
                        <td class="d-block d-md-table-cell">${p.DEPARTAMENTO}</td>
                        <td class="d-block d-md-table-cell">${p.OFICINA}</td>
                        <td class="d-block d-md-table-cell">${p.PISO}</td> <td class="d-block d-md-table-cell">${p.PROBLEMA}</td>
                        <td class="d-block d-md-table-cell">${p.DETALLE}</td> <td class="d-block d-md-table-cell">${p.FECHA_PENDIENTE}</td>
                        <td>
                            <div class="d-flex gap-2">
                                <select class="form-select form-select-sm select-nuevo-tecnico">${opciones}</select>
                                <button class="btn btn-success btn-sm btn-reasignar">Aceptar</button>
                            </div>
                        </td>
                    </tr>`;
            });
            $('#ASPENDIENTES').html(template || '<tr><td colspan="6" class="text-center">No hay delegaciones pendientes</td></tr>');
        });
    }

    $(document).on('click', '.btn-reasignar', function(){
        let fila = $(this).closest('tr');
        let idTicket = fila.attr('idTicket');
        let tecnico = fila.find('.select-nuevo-tecnico').val();

        if(!tecnico) return alert("Seleccione un técnico");

        $.post('../controlador/con_admin_asig.php', {
            ID_TICKET: idTicket,
            TECNICO: tecnico,
            esAjax: true
        }, function(res){
            if(res.trim() === "success"){
                alert("Ticket reasignado correctamente");
                cargarPendientes();
            }
        });
    });
});