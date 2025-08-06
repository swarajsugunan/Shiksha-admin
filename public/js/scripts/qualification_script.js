$(document).ready(function() {
    $('#qualificationTable').DataTable({
        paging: true,
        searching: true,
        info: true,
        lengthChange: true,
        pageLength: 10,
        scrollX: true,          
        fixedHeader: true,     
        responsive: true,       
        bAutoWidth: false,     
        columnDefs: [
            { orderable: false, targets: [3] }  
        ],
        order: [[0, 'desc']]
    });
});