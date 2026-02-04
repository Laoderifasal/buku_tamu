$(document).ready(function () {

    var table = $('#laporan').DataTable({

        buttons: ['excel', 'pdf', 'print']

    });

    $('#mySelect').on('change', function () {
        // Update DataTables search input
        table.search($(this).val()).draw();
    });


    table.buttons().container()
        .appendTo('#btn');

});