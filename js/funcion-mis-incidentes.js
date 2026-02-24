$(function(){
    console.log('Controlador de Mis Incidentes Activo');

    obtenerMISDATOS();
    setInterval(obtenerMISDATOS, 30000);

    function obtenerMISDATOS(){
        $.ajax ({
            url:'../controlador/con_mis_tickets.php',
            type: 'GET',
            success: function (response){
                let DATOS = JSON.parse(response);
                let template='';
                
                if(DATOS.message) {
                    $('#MITICKET').html('<tr><td colspan="8" class="text-center text-muted">' + DATOS.message + '</td></tr>');
                    return;
                }

                DATOS.forEach(DATO => {
                    template +=` <tr IDTicket="${DATO.ID_TICKET}"> 
                    <td class="d-block d-md-table-cell">${DATO.ID_TICKET}</td>
                    <td class="d-block d-md-table-cell">${DATO.SOLICITANTE}</td>
                    <td class="d-block d-md-table-cell">${DATO.DEPARTAMENTO}</td>
                    <td class="d-block d-md-table-cell">${DATO.OFICINA}</td>
                    <td class="d-block d-md-table-cell">${DATO.PISO}</td>
                    <td class="d-block d-md-table-cell">${DATO.PROBLEMA}</td>
                    <td class="d-block d-md-table-cell">${DATO.DETALLE}</td>
                    <td class="d-block d-md-table-cell">${DATO.SOLICITADO}</td>
                    <td>
                        <button type="button" class="aprob-ticket btn btn-success btn-sm">
                            <i class="fas fa-check me-1"></i>Solucionado
                        </button>
                        <button type="button" class="pend-ticket btn btn-warning btn-sm">
                            <i class="fas fa-check me-1"></i>Pendiente
                        </button>
                        <button type="button" class="colab-ticket btn btn-outline-primary btn-sm">
                            <i class="fas fa-users me-1"></i>Colaboradores
                        </button>
                    </td>
                    </tr>`
                });
                $('#MITICKET').html(template);
            },
            error: function() {
                console.error("No se pudieron cargar los tickets asignados.");
            }
        })
    }
    $(document).on('click', '.aprob-ticket', function(){
        if(confirm("¿Confirmas que este incidente ha sido RESUELTO?")){
            let fila = $(this).closest('tr');
            let ID = fila.attr('IDTicket');

            $.post('../controlador/con_incidente_resuelto.php', {ID: ID}, function (response){
                console.log("Respuesta del servidor:", response);
                obtenerMISDATOS();
                alert("¡Ticket marcado como resuelto!");
            });
        }
    });

    $(document).on('click', '.pend-ticket', function(){
        if(confirm("¿Marcar incidente como PENDIENTE?")){
            let fila = $(this).closest('tr');
            let ID = fila.attr('IDTicket');

            $.post('../controlador/con_incidente_pendiente.php', {ID: ID}, function (response){
                console.log("Respuesta del servidor:", response);
                obtenerMISDATOS();
                alert("¡Ticket marcado como pendiente!");
            });
        }
    });
    $(document).on('click', '.colab-ticket', function(){
    let ID = $(this).closest('tr').attr('IDTicket');
    $('#ticket_id_colab').val(ID);
    
    $.get('../controlador/con_ticket_colab.php', function(response){
        let tecnicos = JSON.parse(response);
        let options = '';
        tecnicos.forEach(t => {
            options += `<option value="${t.CEDULA}">${t.NOMBRE}</option>`;
        });
        $('#select_colaboradores').html(options);
        $('#modalColaboradores').modal('show');
    });
});

$('#btnGuardarColab').click(function(){
    let idTicket = $('#ticket_id_colab').val();
    let seleccionados = $('#select_colaboradores').val(); 
    
    if(!seleccionados || seleccionados.length === 0){
        alert("Selecciona al menos un colaborador.");
        return;
    }

    $.post('../controlador/con_ticket_colab.php', {
        ID: idTicket,
        COLABS: seleccionados
    }, function(res){
        let data = JSON.parse(res);
        if(data.success) {
            $('#modalColaboradores').modal('hide');
            obtenerMISDATOS();
            alert("¡Ticket resuelto por el equipo!");
        }
    });
});
});