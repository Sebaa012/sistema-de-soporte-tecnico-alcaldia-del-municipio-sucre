$(function(){
    console.log('JQuery funciona');

    obtenerDATO();
    setInterval(obtenerDATO, 30000);

    function obtenerDATO(){
        $.ajax ({
            url:'../controlador/con_ver_ticket.php',
            type: 'GET',
            success: function (response){
                let DATOS = JSON.parse(response);
                let template='';
                DATOS.forEach(DATO => {
                    template +=` <tr IDTicket="${DATO.ID_TICKET}"> 
                    <td class="d-block d-md-table-cell">${DATO.ID_TICKET}</td>
                    <td class="d-block d-md-table-cell">${DATO.SOLICITANTE}</td>
                    <td class="d-block d-md-table-cell">${DATO.DEPARTAMENTO}</td>
                    <td class="d-block d-md-table-cell">${DATO.OFICINA}</td> <td class="d-block d-md-table-cell">${DATO.PISO}</td>
                    <td class="d-block d-md-table-cell">${DATO.PROBLEMA}</td>
                    <td class="d-block d-md-table-cell">${DATO.DETALLE}</td>
                    <td class="d-block d-md-table-cell">${DATO.SOLICITADO}</td>
                    <td>
                        <button type="button" class="agg-ticket btn btn-primary">
                            Atender
                        </button>
                    </td>
                    </tr>`
                });
                $('#TICKET').html(template);
            }
        })
    }

    $(document).on('click','.agg-ticket' ,function(){
        if(confirm("¿Estás seguro que quieres escoger este elemento?")){
            let TICKET = $(this).closest('tr');
            let ID = $(TICKET).attr('IDTicket');
            
            $.post('../controlador/con_ticket_chose.php', {ID:ID}, function (response){
                console.log("Respuesta del servidor:", response);
                window.location.href = "../vista/vis_mis_incidentes.php"; 
            });
        };
    });
});