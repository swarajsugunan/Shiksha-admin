$(document).ready(function() {
    $('#enquiryTable').DataTable({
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
            { orderable: false, targets: [8] }  
        ],
        order: [[0, 'desc']]
    });
});