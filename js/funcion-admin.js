$(function(){
    console.log('Panel de Administración AJAX Activo');

    obtenerTicketsAdmin();
    setInterval(obtenerTicketsAdmin, 30000);

    function obtenerTicketsAdmin(){
        $.ajax ({
            url:'../controlador/con_get_tickets_admin.php',
            type: 'GET',
            success: function (response){
                let data = JSON.parse(response);
                let template = '';
                
                if(data.tickets.length === 0) {
                    $('#ASTICKET').html('<tr><td colspan="8" class="text-center">No hay tickets pendientes</td></tr>');
                    return;
                }

                data.tickets.forEach(ticket => {
                    let opcionesTecnicos = '<option value="" disabled selected>Seleccione...</option>';
                    data.tecnicos.forEach(tec => {
                        opcionesTecnicos += `<option value="${tec.TECNICO}">${tec.TECNICO}</option>`;
                    });

                    template += `
                    <tr idTicket="${ticket.ID_TICKET}"> 
                        <td class="d-block d-md-table-cell">${ticket.ID_TICKET}</td>
                        <td class="d-block d-md-table-cell">${ticket.SOLICITANTE}</td>
                        <td class="d-block d-md-table-cell">${ticket.DEPARTAMENTO}</td>
                        <td class="d-block d-md-table-cell">${ticket.OFICINA}</td>
                        <td class="d-block d-md-table-cell">${ticket.PISO}</td>
                        <td class="d-block d-md-table-cell">${ticket.PROBLEMA}</td>
                        <td class="d-block d-md-table-cell">${ticket.DETALLE}</td>
                        <td class="d-block d-md-table-cell">${ticket.SOLICITADO}</td>
                        <td>
                            <div class="d-flex gap-2">
                                <select class="form-select form-select-sm select-tecnico">
                                    ${opcionesTecnicos}
                                </select>
                                <button type="button" class="btn-asignar btn btn-primary btn-sm">
                                    Asignar
                                </button>
                            </div>
                        </td>
                    </tr>`;
                });
                $('#ASTICKET').html(template);
            }
        });
    }

    $(document).on('click', '.btn-asignar', function(){
        let fila = $(this).closest('tr');
        let idTicket = fila.attr('idTicket');
        let nombreTecnico = fila.find('.select-tecnico').val();

        if(!nombreTecnico) {
            alert("Por favor, seleccione un técnico.");
            return;
        }

        if(confirm(`¿Deseas asignar a ${nombreTecnico} al ticket #${idTicket}?`)){
            $.post('../controlador/con_admin_asig.php', {
                ID_TICKET: idTicket, 
                TECNICO: nombreTecnico,
                esAjax: true 
            }, function (response){
                if(response.trim() === "success") {
                    alert("Técnico asignado con éxito");
                    obtenerTicketsAdmin(); 
                } else {
                    alert("Hubo un error al asignar el técnico.");
                }
            });
        }
    });
});