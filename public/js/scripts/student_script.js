$(document).ready(function() {
    $('#studentTable').DataTable({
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
            { orderable: false, targets: [5] }  
        ],
        order: [[0, 'desc']]
    });
});

const saveSubjects = document.querySelector('#saveSubjects');
    if (saveSubjects) {
        saveSubjects.addEventListener('click', function () {
            const selectedSubjects = [];
            document.querySelectorAll('.subject-checkbox:checked').forEach(function (checkbox) {
                selectedSubjects.push(checkbox.value);
            });
            
            if (selectedSubjects.length > 0) {
        
                const parts = window.location.pathname.split('/');
                const id = parts[parts.length - 1];
                const apiUrl = "/update-student-subject/" + id;
        
                $.ajax({
                    url: apiUrl,
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        'Content-Type': 'application/json'
                    },
                    data: JSON.stringify({
                        subjects: selectedSubjects
                    }), 
                    success: function (response) {
                        if (response.success) {
                            Swal.fire({
                                title: 'Success!',
                                text: 'Student Subject updated successfully',
                                icon: 'success',
                                confirmButtonText: 'OK',
                                allowOutsideClick: false
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                title: 'Error',
                                text: response.message || 'Error updating data',
                                icon: 'error',
                                confirmButtonText: 'OK',
                                allowOutsideClick: false
                            });
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error('Error:', error);
                        Swal.fire({
                            title: 'Error',
                            text: 'An error occurred while updating the subject.',
                            icon: 'error',
                            confirmButtonText: 'OK',
                            allowOutsideClick: false
                        });
                    }
                });
            } else {
                Swal.fire({
                    title: 'Warning!',
                    text: 'Please select at least one subject.',
                    icon: 'warning',
                    confirmButtonText: 'OK',
                    allowOutsideClick: false
                });
            }
        });
    }
