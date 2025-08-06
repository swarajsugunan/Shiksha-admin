$(document).ready(function() {
    $('#teacherTable').DataTable({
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
            { orderable: true, targets: [5, 6] }  
        ],
        order: [[0, 'desc']]
    });

    if(mod != 'add'){

        const a = teacherRating.onestar || 0; 
        const b = teacherRating.twostar || 0;
        const c = teacherRating.threestar || 0;
        const d = teacherRating.fourstar || 0;
        const e = teacherRating.fivestar || 0;

        function calculateAverageRating(a, b, c, d, e) {
            const totalRatings = a + b + c + d + e;
            if (totalRatings > 0) {
                return (1 * a + 2 * b + 3 * c + 4 * d + 5 * e) / totalRatings;
            }
            return 0; 
        }
        const ratingValue = calculateAverageRating(a, b, c, d, e);
        let roundedNum = ratingValue.toFixed(2);

        function renderRating(roundedNum) {
            const ratingValueElement = document.getElementById('rating-value');
            if (ratingValueElement) {             
                ratingValueElement.textContent = `${roundedNum}/5`;
            }

            const starContainer = document.getElementById('star-rating');
            if (starContainer){
                starContainer.innerHTML = '';
                for (let i = 1; i <= 5; i++) {
                    const star = document.createElement('span');
                    if (i <= Math.floor(roundedNum)) {
                        star.classList.add('star', 'full');
                    } else if (i === Math.floor(roundedNum) + 1 && roundedNum % 1 >= 0.5) {
                        star.classList.add('star', 'half');
                    } else {
                        star.classList.add('star', 'empty');
                    }
                    star.textContent = '★';
                    starContainer.appendChild(star);
                }
            }
        }
        renderRating(roundedNum);
    }

    var readURL = function(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();

            reader.onload = function(e) {
                $('.profile-pic').attr('src', e.target.result);
            }

            reader.readAsDataURL(input.files[0]);
        }
    };

    $(".file-upload").on('change', function() {
        readURL(this);
    });

    $(".camera-icon").on('click', function() {
        $(".file-upload").click();
    });

});

document.querySelectorAll('.slot-checkbox').forEach(checkbox => {
    checkbox.addEventListener('change', function () {
        console.log(`Slot: ${this.value}, Checked: ${this.checked}`);
    });
});


    document.addEventListener('DOMContentLoaded', function () {
        const tableBody = document.querySelector('#Table tbody');
    
        const addRowBtn = document.querySelector('#add-row');
    
        // Add Row
        if (addRowBtn) {
            addRowBtn.addEventListener('click', function () {
                const noSubjectRow = tableBody.querySelector('tr');
                if (noSubjectRow && noSubjectRow.textContent.trim() === "No subject found for this teacher.") {
                    noSubjectRow.remove(); // Remove the row
                }
                const newRow = `
                    <tr>
                        <td>
                            <select class="form-control subject-name" id="Newsize" style="width:150px !important" required>
                                <option value="">Select subject</option>
                            </select>
                        </td>
                        <td>
                            <select class="form-control category" id="Newsize" style="width:150px !important" required>
                                <option value="">Select category</option>
                            </select>
                        </td>
                        <td><input type="text" class="form-control class" id="Newsize" placeholder="Class" disabled></td>
                        <td><input type="number" class="form-control hourly-one" id="Newsize" placeholder="Hourly Rate (One-One)" required></td>
                        <td><input type="number" class="form-control hourly-group" id="Newsize" placeholder="Hourly Rate (Group)" required></td>
                        <td></td>
                        <td>
                            <span class="save-row" id="Newsize" title="Save" style="cursor: pointer;">
                                    <i class="fa fa-check text-success"></i>
                            </span>
                            <span class="close-row" id="Newsize" title="Close" style="cursor: pointer;">
                                    <i class="fa fa-times text-danger"></i>
                            </span>
                        </td>
                    </tr>`;
                tableBody.insertAdjacentHTML('beforeend', newRow);
        
                const subjectSelect = tableBody.querySelector('tr:last-child .subject-name');
                const classInput = tableBody.querySelector('tr:last-child .class');
                subjects.forEach(subject => {
                    const option = document.createElement('option');
                    option.value = subject.id;
                    option.textContent = subject.subjectname;
                    subjectSelect.appendChild(option);
                });
        
                const categorySelect = tableBody.querySelector('tr:last-child .category');
                categories.forEach(category => {
                    const option = document.createElement('option');
                    option.value = category.id;
                    option.textContent = category.categoryname;
                    categorySelect.appendChild(option);
                });
                // const statusSelect = tableBody.querySelector('tr:last-child .status');
                // statuses.forEach(status => {
                //     const option = document.createElement('option');
                //     option.value = status.id;
                //     option.textContent = status.status;
                //     statusSelect.appendChild(option);
                // });
        
                subjectSelect.addEventListener('change', function () {
                    const selectedSubjectId = parseInt(this.value);
                    const selectedSubject = subjects.find(subject => subject.id === selectedSubjectId);
        
                    if (selectedSubject) {
                        document.querySelector('.class').value = selectedSubject.class;
                    } else {
                        document.querySelector('.class').value = ''; 
                    }
                });
            });
        }
    
         // Edit Row
        if (tableBody){
    
            const originalTableHTML = tableBody.innerHTML;
    
            tableBody.addEventListener('click', function (e) {
                if (e.target.closest('.close-row')) {  // Notice the dot before 'close-row'
                    tableBody.innerHTML = originalTableHTML;
                }
            });
    
            tableBody.addEventListener('click', function (e) {
                const editButton = e.target.closest('.edit-row');
                if (editButton) {
                    const row = editButton.closest('tr');
                    const cells = row.querySelectorAll('td');
                    const id = row.dataset.id;
            
                    if (!cells || cells.length < 6) {
                        console.error('Invalid table structure or missing cells', cells);
                        return;
                    }
            
                    const currentSubjectValue = cells[0].innerText.trim();
                    const currentCategoryValue = cells[1].innerText.trim();
                    const currentClassValue = cells[2].innerText.trim();
                    const currentHourlyOneValue = parseFloat(cells[3].innerText.replace('$', '').replace(/,/g, '').trim());
                    const currentHourlyGroupValue = parseFloat(cells[4].innerText.replace('$', '').replace(/,/g, '').trim());
                    const currentStatusValue = cells[5].innerText.trim();
            
                    cells[0].innerHTML = `
                        <select class="form-control subject-name" id="Newsize" style="width:140px !important" disabled>
                            <option value="">--Select subject--</option>
                        </select>`;
                    cells[1].innerHTML = `
                        <select class="form-control category" id="Newsize" style="width:140px !important" disabled>
                            <option value="">--Select category--</option>
                        </select>`;
                    cells[2].innerHTML = `<input type="text" class="form-control class" id="Newsize" placeholder="Class" value="${currentClassValue}" disabled>`;
                    cells[3].innerHTML = `<input type="number" class="form-control hourly-one" id="Newsize" placeholder="Hourly Rate (One-One)" value="${currentHourlyOneValue}" required>`;
                    cells[4].innerHTML = `<input type="number" class="form-control hourly-group" id="Newsize" placeholder="Hourly Rate (Group)" value="${currentHourlyGroupValue}" required>`;
                    cells[5].innerHTML = `
                        <select class="form-control status" id="Newsize">
                            <option value="">--Select status--</option>
                        </select>`;
            
                    const subjectSelect = cells[0].querySelector('select');
                    const categorySelect = cells[1].querySelector('select');
                    const statusSelect = cells[5].querySelector('select');
            
                    subjects.forEach(subject => {
                        const option = document.createElement('option');
                        option.value = subject.id;
                        option.textContent = subject.subjectname;
                        subjectSelect.appendChild(option);
                    });
            
                    categories.forEach(category => {
                        const option = document.createElement('option');
                        option.value = category.id;
                        option.textContent = category.categoryname;
                        categorySelect.appendChild(option);
                    });
            
                    statuses.forEach(status => {
                        const option = document.createElement('option');
                        option.value = status.id;
                        option.textContent = status.status;
                        statusSelect.appendChild(option);
                    });
            
                    const subjectOption = Array.from(subjectSelect.options).find(opt => opt.textContent === currentSubjectValue);
                    if (subjectOption) subjectOption.selected = true;
                    const categoryOption = Array.from(categorySelect.options).find(opt => opt.textContent === currentCategoryValue);
                    if (categoryOption) categoryOption.selected = true;
                    const statusOption = Array.from(statusSelect.options).find(opt => opt.textContent === currentStatusValue);
                    if (statusOption) statusOption.selected = true;
            
                    cells[6].innerHTML = `<span class="update-row" data-id="1" id="Newsize" title="Save" style="cursor: pointer;">
                                                    <i class="fa fa-check text-success"></i>
                                          </span>
                                          <span class="close-row" id="Newsize" title="Close" style="cursor: pointer;">
                                                    <i class="fa fa-times text-danger"></i>
                                          </span>`;
                }
            });
    
            // Save Row
            tableBody.addEventListener('click', function (e) {
                if (e.target.closest('.save-row')) {
        
                    const parts = window.location.pathname.split('/');
                    const teacherId = parts[parts.length - 1];
        
                    const row = e.target.closest('tr');
                    const formData = {
                        subject_id: row.querySelector('.subject-name').value,
                        category: row.querySelector('.category').value,
                        class: row.querySelector('.class').value,
                        hourly_rate_onetoone: row.querySelector('.hourly-one').value,
                        hourly_rate_group: row.querySelector('.hourly-group').value,
                        teacher_id : teacherId
                    };
        
                    var apiUrl = "/add-teacher-subject/" + teacherId; 
                    $.ajax({
                        url: apiUrl,  
                        method: 'POST',
                        data: JSON.stringify(formData), 
                        contentType: 'application/json', 
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') 
                        },
                        success: function(response) {
                            Swal.fire({
                                title: 'Success!',
                                text: 'Teacher Subject saved successfully',
                                icon: 'success',
                                confirmButtonText: 'OK',
                                allowOutsideClick: false
                            }).then(() => {
                                location.reload();
                            });
                        },
                        error: function(xhr, status, error) {
                            console.error('Error:', error);
                            Swal.fire({
                                title: 'Error!',
                                text: response.message || 'Error updating data',
                                icon: 'error',
                                confirmButtonText: 'OK',
                                allowOutsideClick: false
                            });
                        }
                    });
                    
                }
            });    
            
            // Update Row
            tableBody.addEventListener('click', function (e) {
                if (e.target.closest('.update-row')) {
                    const row = e.target.closest('tr');    
                    const id = row.dataset.id;  // Get the data-id from the row
                    const apiUrl = "/update-teacher-subject/" + id;
            
                    const parts = window.location.pathname.split('/');
                    const teacherId = parts[parts.length - 1];
            
                    const formData = {
                        subject_id: row.querySelector('.subject-name').value,
                        hourly_rate_onetoone: row.querySelector('.hourly-one').value,
                        hourly_rate_group: row.querySelector('.hourly-group').value,
                        teacher_id: teacherId,
                        status: row.querySelector('.status').value,
                    };
            
                    $.ajax({
                        url: apiUrl,
                        method: 'POST',
                        data: JSON.stringify(formData), 
                        contentType: 'application/json',  
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')  
                        },
                        success: function (response) {
                            Swal.fire({
                                title: 'Success!',
                                text: 'Teacher Subject updated successfully',
                                icon: 'success',
                                confirmButtonText: 'OK',
                                allowOutsideClick: false
                            }).then(() => {
                                location.reload(); 
                            });
                        },
                        error: function (xhr, status, error) {
                            Swal.fire({
                                title: 'Error!',
                                text: xhr.responseJSON.message || 'Error updating data',
                                icon: 'error',
                                confirmButtonText: 'OK',
                                allowOutsideClick: false
                            });
                        }
                    });
                }
            });
            
            
            // Delete Row
            tableBody.addEventListener('click', function (e) {
                if (e.target.closest('.delete-row')) {
                    const row = $(e.target).closest('tr');
                    const id = row.data('id'); 
                    var apiUrl = "/delete-teacher-subject/" + id; 
                    Swal.fire({
                        title: 'Are you sure?',
                        text: 'Do you really want to delete this row?',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, delete it!',
                        cancelButtonText: 'Cancel',
                        allowOutsideClick: false
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                url: apiUrl, 
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') 
                                },
                                data: { id: id },
                                success: function(response) {
                                    if (response.success) {
                                        Swal.fire({
                                            title: 'Success!',
                                            text: 'Teacher Subject deleted successfully',
                                            icon: 'success',
                                            confirmButtonText: 'OK',
                                            allowOutsideClick: false
                                        }).then(() => {
                                            location.reload();
                                        });
                                    } else {
                                        Swal.fire({
                                            title: 'Error!',
                                            text: response.message || 'Error deleting data',
                                            icon: 'error',
                                            confirmButtonText: 'OK',
                                            allowOutsideClick: false
                                        });
                                    }
                                },
                                error: function(xhr, status, error) {
                                    Swal.fire({
                                        title: 'Error!',
                                        text: 'An error occurred while deleting the subject.',
                                        icon: 'error',
                                        confirmButtonText: 'OK',
                                        allowOutsideClick: false
                                    });
                                }
                            });
                        }
                    });                
                }
                
            });
        }
        
    });
    
    const saveBoards = document.querySelector('#saveBoards');
    if (saveBoards) {
        saveBoards.addEventListener('click', function () {
            const selectedBoards = [];
            document.querySelectorAll('.board-checkbox:checked').forEach(function (checkbox) {
                selectedBoards.push(checkbox.value);
            });
            
            if (selectedBoards.length > 0) {
                console.log(selectedBoards);
        
                const parts = window.location.pathname.split('/');
                const id = parts[parts.length - 1];
                const apiUrl = "/update-teacher-board/" + id;
        
                $.ajax({
                    url: apiUrl,
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        'Content-Type': 'application/json'
                    },
                    data: JSON.stringify({
                        boards: selectedBoards
                    }), 
                    success: function (response) {
                        if (response.success) {
                            Swal.fire({
                                title: 'Success!',
                                text: 'Teacher Board updated successfully',
                                icon: 'success',
                                confirmButtonText: 'OK',
                                allowOutsideClick: false
                            }).then(() => {
                                location.reload();
                            })
                        } else {
                            Swal.fire({
                                title: 'Error!',
                                text: response.message || 'Error updating data',
                                icon: 'error',
                                confirmButtonText: 'OK',
                                allowOutsideClick: false
                            });
                        }
                    },
                    error: function (xhr, status, error) {
                        Swal.fire({
                            title: 'Error!',
                            text: 'An error occurred while updating the board.',
                            icon: 'error',
                            confirmButtonText: 'OK',
                            allowOutsideClick: false
                        });
                    }
                });
            } else {
                Swal.fire({
                    title: 'Warning!',
                    text: 'Please select at least one board.',
                    icon: 'warning',
                    confirmButtonText: 'OK',
                    allowOutsideClick: false
                });
            }
        });
    }
    
    const saveSlots = document.querySelector('#saveSlots');
    if (saveSlots) {
        saveSlots.addEventListener('click', function () {
            const selectedSlots = [];
            document.querySelectorAll('.slot-checkbox:checked').forEach(function (checkbox) {
                selectedSlots.push(checkbox.value);
            });
                
            if (selectedSlots.length > 0) {
        
                const parts = window.location.pathname.split('/');
                const id = parts[parts.length - 1];
                const apiUrl = "/update-teacher-slot/" + id;
        
                $.ajax({
                    url: apiUrl,
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        'Content-Type': 'application/json'
                    },
                    data: JSON.stringify({
                        slots: selectedSlots
                    }), 
                    success: function (response) {
                        if (response.success) {
                            Swal.fire({
                                title: 'Success!',
                                text: 'Teacher Slots updated successfully',
                                icon: 'success',
                                confirmButtonText: 'OK',
                                allowOutsideClick: false
                            }).then(() => {
                                location.reload();
                            })
                        } else {
                            Swal.fire({
                                title: 'Error!',
                                text: response.message || 'Error updating data',
                                icon: 'error',
                                confirmButtonText: 'OK',
                                allowOutsideClick: false
                            });
                        }
                    },
                    error: function (xhr, status, error) {
                        Swal.fire({
                            title: 'Error!',
                            text: 'An error occurred while updating the board.',
                            icon: 'error',
                            confirmButtonText: 'OK',
                            allowOutsideClick: false
                        });
                    }
                });
            } else {
                Swal.fire({
                    title: 'Warning!',
                    text: 'Please select at least one slot.',
                    icon: 'warning',
                    confirmButtonText: 'OK',
                    allowOutsideClick: false
                });
            }
        });
    }