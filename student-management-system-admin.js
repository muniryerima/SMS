(function($) {
    'use strict';

    $(document).ready(function() {
        // Initialize feather icons
        if (typeof feather !== 'undefined') {
            feather.replace();
        }
        
        // File upload for student passport
        $('#passport_upload').on('click', function(e) {
            e.preventDefault();
            
            var mediaUploader = wp.media({
                title: 'Select Student Passport',
                button: {
                    text: 'Use this image'
                },
                multiple: false
            });
            
            mediaUploader.on('select', function() {
                var attachment = mediaUploader.state().get('selection').first().toJSON();
                $('#passport').val(attachment.url);
                $('#passport_preview').attr('src', attachment.url).show();
            });
            
            mediaUploader.open();
        });
        
        // File upload for school logo
        $('#school_logo_upload').on('click', function(e) {
            e.preventDefault();
            
            var mediaUploader = wp.media({
                title: 'Select School Logo',
                button: {
                    text: 'Use this logo'
                },
                multiple: false
            });
            
            mediaUploader.on('select', function() {
                var attachment = mediaUploader.state().get('selection').first().toJSON();
                $('#school_logo').val(attachment.url);
                $('#school_logo_preview').attr('src', attachment.url).show();
            });
            
            mediaUploader.open();
        });
        
        // Add slider image
        $('#add_slider_image').on('click', function(e) {
            e.preventDefault();
            
            var mediaUploader = wp.media({
                title: 'Select Slider Image',
                button: {
                    text: 'Use this image'
                },
                multiple: false
            });
            
            mediaUploader.on('select', function() {
                var attachment = mediaUploader.state().get('selection').first().toJSON();
                var imageHtml = `
                    <div class="slider-image-item mb-2">
                        <img src="${attachment.url}" width="150" class="me-2">
                        <input type="hidden" name="slider_images[]" value="${attachment.url}">
                        <button type="button" class="btn btn-sm btn-danger remove-slider-image">Remove</button>
                    </div>
                `;
                $('#slider_images_container').append(imageHtml);
            });
            
            mediaUploader.open();
        });
        
        // Remove slider image
        $(document).on('click', '.remove-slider-image', function() {
            $(this).closest('.slider-image-item').remove();
        });
        
        // Add Student Form
        $('#add_student_form').on('submit', function(e) {
            e.preventDefault();
            
            var $form = $(this);
            var $submitBtn = $form.find('button[type="submit"]');
            var formData = $form.serialize();
            
            $submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Processing...');
            
            $.ajax({
                url: sms_ajax.ajax_url,
                type: 'POST',
                data: formData + '&action=sms_add_student&nonce=' + sms_ajax.nonce,
                success: function(response) {
                    if (response.success) {
                        // Show success message
                        $('#response_message').html(`
                            <div class="alert alert-success">
                                Student added successfully with Portlet Code: <strong>${response.data.portlet_code}</strong>
                            </div>
                        `);
                        
                        // Generate print view
                        generatePrintView(response.data);
                        
                        // Reset form
                        $form[0].reset();
                        $('#passport_preview').attr('src', '').hide();
                    } else {
                        $('#response_message').html(`
                            <div class="alert alert-danger">
                                Error: ${response.data}
                            </div>
                        `);
                    }
                },
                error: function() {
                    $('#response_message').html(`
                        <div class="alert alert-danger">
                            Error: Server error occurred.
                        </div>
                    `);
                },
                complete: function() {
                    $submitBtn.prop('disabled', false).html('Save Student');
                    $('html, body').animate({
                        scrollTop: $("#response_message").offset().top - 50
                    }, 500);
                }
            });
        });
        
        // Update Student Form
        $('#update_student_form').on('submit', function(e) {
            e.preventDefault();
            
            var $form = $(this);
            var $submitBtn = $form.find('button[type="submit"]');
            var formData = $form.serialize();
            
            $submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Processing...');
            
            $.ajax({
                url: sms_ajax.ajax_url,
                type: 'POST',
                data: formData + '&action=sms_update_student&nonce=' + sms_ajax.nonce,
                success: function(response) {
                    if (response.success) {
                        $('#response_message').html(`
                            <div class="alert alert-success">
                                Student updated successfully.
                            </div>
                        `);
                        
                        // Generate print view
                        generatePrintView(response.data);
                    } else {
                        $('#response_message').html(`
                            <div class="alert alert-danger">
                                Error: ${response.data}
                            </div>
                        `);
                    }
                },
                error: function() {
                    $('#response_message').html(`
                        <div class="alert alert-danger">
                            Error: Server error occurred.
                        </div>
                    `);
                },
                complete: function() {
                    $submitBtn.prop('disabled', false).html('Update Student');
                    $('html, body').animate({
                        scrollTop: $("#response_message").offset().top - 50
                    }, 500);
                }
            });
        });
        
        // Delete Student
        $(document).on('click', '.delete-student', function() {
            if (!confirm('Are you sure you want to delete this student? This action cannot be undone.')) {
                return false;
            }
            
            var $btn = $(this);
            var studentId = $btn.data('id');
            
            $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');
            
            $.ajax({
                url: sms_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'sms_delete_student',
                    student_id: studentId,
                    nonce: sms_ajax.nonce
                },
                success: function(response) {
                    if (response.success) {
                        $btn.closest('tr').fadeOut(400, function() {
                            $(this).remove();
                        });
                    } else {
                        alert('Error: ' + response.data);
                        $btn.prop('disabled', false).html('<i class="fas fa-trash"></i>');
                    }
                },
                error: function() {
                    alert('Error: Server error occurred.');
                    $btn.prop('disabled', false).html('<i class="fas fa-trash"></i>');
                }
            });
        });
        
        // Add Course Form
        $('#add_course_form').on('submit', function(e) {
            e.preventDefault();
            
            var $form = $(this);
            var $submitBtn = $form.find('button[type="submit"]');
            var formData = $form.serialize();
            
            $submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Processing...');
            
            $.ajax({
                url: sms_ajax.ajax_url,
                type: 'POST',
                data: formData + '&action=sms_add_course&nonce=' + sms_ajax.nonce,
                success: function(response) {
                    if (response.success) {
                        $('#course_response_message').html(`
                            <div class="alert alert-success">
                                Course added successfully.
                            </div>
                        `);
                        
                        // Add course to table
                        var newRow = `
                            <tr id="course-${response.data.id}">
                                <td>${response.data.course_code}</td>
                                <td>${response.data.course_title}</td>
                                <td>${response.data.credit_unit}</td>
                                <td>
                                    <button class="btn btn-sm btn-primary edit-course" data-id="${response.data.id}" 
                                            data-code="${response.data.course_code}" data-title="${response.data.course_title}" 
                                            data-unit="${response.data.credit_unit}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger delete-course" data-id="${response.data.id}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        `;
                        $('#courses_table tbody').prepend(newRow);
                        
                        // Reset form
                        $form[0].reset();
                    } else {
                        $('#course_response_message').html(`
                            <div class="alert alert-danger">
                                Error: ${response.data}
                            </div>
                        `);
                    }
                },
                error: function() {
                    $('#course_response_message').html(`
                        <div class="alert alert-danger">
                            Error: Server error occurred.
                        </div>
                    `);
                },
                complete: function() {
                    $submitBtn.prop('disabled', false).html('Add Course');
                }
            });
        });
        
        // Edit Course (populate form)
        $(document).on('click', '.edit-course', function() {
            var courseId = $(this).data('id');
            var courseCode = $(this).data('code');
            var courseTitle = $(this).data('title');
            var creditUnit = $(this).data('unit');
            
            $('#edit_course_id').val(courseId);
            $('#edit_course_code').val(courseCode);
            $('#edit_course_title').val(courseTitle);
            $('#edit_credit_unit').val(creditUnit);
            
            $('#edit_course_modal').modal('show');
        });
        
        // Update Course Form
        $('#edit_course_form').on('submit', function(e) {
            e.preventDefault();
            
            var $form = $(this);
            var $submitBtn = $form.find('button[type="submit"]');
            var formData = $form.serialize();
            var courseId = $('#edit_course_id').val();
            
            $submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Processing...');
            
            $.ajax({
                url: sms_ajax.ajax_url,
                type: 'POST',
                data: formData + '&action=sms_update_course&nonce=' + sms_ajax.nonce,
                success: function(response) {
                    if (response.success) {
                        // Update course in table
                        var $row = $(`#course-${courseId}`);
                        $row.find('td:eq(0)').text(response.data.course_code);
                        $row.find('td:eq(1)').text(response.data.course_title);
                        $row.find('td:eq(2)').text(response.data.credit_unit);
                        $row.find('.edit-course')
                            .data('code', response.data.course_code)
                            .data('title', response.data.course_title)
                            .data('unit', response.data.credit_unit);
                        
                        $('#edit_course_modal').modal('hide');
                        
                        // Show success message
                        $('#course_response_message').html(`
                            <div class="alert alert-success">
                                Course updated successfully.
                            </div>
                        `);
                    } else {
                        $('#edit_course_error').html(`
                            <div class="alert alert-danger">
                                Error: ${response.data}
                            </div>
                        `);
                    }
                },
                error: function() {
                    $('#edit_course_error').html(`
                        <div class="alert alert-danger">
                            Error: Server error occurred.
                        </div>
                    `);
                },
                complete: function() {
                    $submitBtn.prop('disabled', false).html('Update Course');
                }
            });
        });
        
        // Delete Course
        $(document).on('click', '.delete-course', function() {
            if (!confirm('Are you sure you want to delete this course? This action cannot be undone.')) {
                return false;
            }
            
            var $btn = $(this);
            var courseId = $btn.data('id');
            
            $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');
            
            $.ajax({
                url: sms_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'sms_delete_course',
                    course_id: courseId,
                    nonce: sms_ajax.nonce
                },
                success: function(response) {
                    if (response.success) {
                        $btn.closest('tr').fadeOut(400, function() {
                            $(this).remove();
                        });
                    } else {
                        alert('Error: ' + response.data);
                        $btn.prop('disabled', false).html('<i class="fas fa-trash"></i>');
                    }
                },
                error: function() {
                    alert('Error: Server error occurred.');
                    $btn.prop('disabled', false).html('<i class="fas fa-trash"></i>');
                }
            });
        });
        
        // Single Result Upload Form
        $('#upload_result_form').on('submit', function(e) {
            e.preventDefault();
            
            var $form = $(this);
            var $submitBtn = $form.find('button[type="submit"]');
            var formData = $form.serialize();
            
            $submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Processing...');
            
            $.ajax({
                url: sms_ajax.ajax_url,
                type: 'POST',
                data: formData + '&action=sms_upload_result&nonce=' + sms_ajax.nonce,
                success: function(response) {
                    if (response.success) {
                        $('#result_response_message').html(`
                            <div class="alert alert-success">
                                Result uploaded successfully for ${response.data.student_name}.
                            </div>
                        `);
                        
                        // Add result to table
                        var newRow = `
                            <tr>
                                <td>${response.data.student_name}</td>
                                <td>${response.data.course_code} - ${response.data.course_title}</td>
                                <td>${response.data.score}</td>
                                <td>${response.data.grade}</td>
                                <td>${response.data.intake} - ${response.data.year_term}</td>
                            </tr>
                        `;
                        $('#recent_results_table tbody').prepend(newRow);
                        
                        // Reset form fields but keep intake and year_term
                        var intake = $('#intake').val();
                        var yearTerm = $('#year_term').val();
                        $form[0].reset();
                        $('#intake').val(intake);
                        $('#year_term').val(yearTerm);
                    } else {
                        $('#result_response_message').html(`
                            <div class="alert alert-danger">
                                Error: ${response.data}
                            </div>
                        `);
                    }
                },
                error: function() {
                    $('#result_response_message').html(`
                        <div class="alert alert-danger">
                            Error: Server error occurred.
                        </div>
                    `);
                },
                complete: function() {
                    $submitBtn.prop('disabled', false).html('Upload Result');
                }
            });
        });
        
        // Bulk Results Upload
        $('#upload_bulk_results_form').on('submit', function(e) {
            e.preventDefault();
            
            var $form = $(this);
            var $submitBtn = $form.find('button[type="submit"]');
            var csvData = $('#csv_data').val();
            var intake = $('#bulk_intake').val();
            var yearTerm = $('#bulk_year_term').val();
            
            if (!csvData) {
                $('#bulk_result_response_message').html(`
                    <div class="alert alert-danger">
                        Please enter CSV data.
                    </div>
                `);
                return;
            }
            
            $submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Processing...');
            
            $.ajax({
                url: sms_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'sms_upload_bulk_results',
                    csv_data: csvData,
                    intake: intake,
                    year_term: yearTerm,
                    nonce: sms_ajax.nonce
                },
                success: function(response) {
                    if (response.success) {
                        var successCount = response.results.length;
                        var errorCount = response.errors.length;
                        
                        var successMessage = '';
                        if (successCount > 0) {
                            successMessage = `<div class="alert alert-success mb-3">
                                Successfully uploaded ${successCount} results.
                            </div>`;
                            
                            // Add results to table
                            var tableRows = '';
                            response.results.forEach(function(result) {
                                tableRows += `
                                    <tr>
                                        <td>${result.student_name}</td>
                                        <td>${result.portlet_code}</td>
                                        <td>${result.course_code} - ${result.course_title}</td>
                                        <td>${result.score}</td>
                                        <td>${result.grade}</td>
                                    </tr>
                                `;
                            });
                            
                            successMessage += `
                                <div class="table-responsive mb-4">
                                    <h5>Uploaded Results</h5>
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Student Name</th>
                                                <th>Portlet Code</th>
                                                <th>Course</th>
                                                <th>Score</th>
                                                <th>Grade</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            ${tableRows}
                                        </tbody>
                                    </table>
                                </div>
                            `;
                        }
                        
                        var errorMessage = '';
                        if (errorCount > 0) {
                            errorMessage = `<div class="alert alert-warning">
                                There were ${errorCount} errors during upload:
                                <ul>
                                    ${response.errors.map(err => `<li>${err}</li>`).join('')}
                                </ul>
                            </div>`;
                        }
                        
                        $('#bulk_result_response_message').html(successMessage + errorMessage);
                        
                        // Clear CSV data
                        $('#csv_data').val('');
                    } else {
                        $('#bulk_result_response_message').html(`
                            <div class="alert alert-danger">
                                Error: ${response.data}
                            </div>
                        `);
                    }
                },
                error: function() {
                    $('#bulk_result_response_message').html(`
                        <div class="alert alert-danger">
                            Error: Server error occurred.
                        </div>
                    `);
                },
                complete: function() {
                    $submitBtn.prop('disabled', false).html('Upload Bulk Results');
                }
            });
        });
        
        // School Settings Form
        $('#school_settings_form').on('submit', function(e) {
            e.preventDefault();
            
            var $form = $(this);
            var $submitBtn = $form.find('button[type="submit"]');
            
            var sliderImages = [];
            $('input[name="slider_images[]"]').each(function() {
                sliderImages.push($(this).val());
            });
            
            var formData = $form.serialize() + '&' + $.param({ 'slider_images': sliderImages });
            
            $submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');
            
            $.ajax({
                url: sms_ajax.ajax_url,
                type: 'POST',
                data: formData + '&action=sms_save_settings&nonce=' + sms_ajax.nonce,
                success: function(response) {
                    if (response.success) {
                        $('#settings_response_message').html(`
                            <div class="alert alert-success">
                                ${response.data}
                            </div>
                        `);
                    } else {
                        $('#settings_response_message').html(`
                            <div class="alert alert-danger">
                                Error: ${response.data}
                            </div>
                        `);
                    }
                },
                error: function() {
                    $('#settings_response_message').html(`
                        <div class="alert alert-danger">
                            Error: Server error occurred.
                        </div>
                    `);
                },
                complete: function() {
                    $submitBtn.prop('disabled', false).html('Save Settings');
                    $('html, body').animate({
                        scrollTop: $("#settings_response_message").offset().top - 50
                    }, 500);
                }
            });
        });
        
        // Generate print view for student registration
        function generatePrintView(student) {
            var printContent = `
                <div id="print_view" class="mt-4 mb-4 p-4 border">
                    <h3 class="text-center mb-4">Student Registration Form</h3>
                    <div class="text-end mb-3">
                        <button id="print_button" class="btn btn-primary">
                            <i class="fas fa-print"></i> Print Registration Form
                        </button>
                    </div>
                    <div class="row mb-4">
                        <div class="col-md-8">
                            <h4>Student Details</h4>
                            <p><strong>Portlet Code:</strong> ${student.portlet_code}</p>
                            <p><strong>Full Name:</strong> ${student.full_name}</p>
                            <p><strong>Program:</strong> ${student.program}</p>
                            <p><strong>Intake:</strong> ${student.intake}</p>
                            <p><strong>Department:</strong> ${student.department}</p>
                            <p><strong>Phone Number:</strong> ${student.phone_number}</p>
                            <p><strong>Email:</strong> ${student.email}</p>
                            <p><strong>WhatsApp:</strong> ${student.whatsapp_contact}</p>
                        </div>
                        <div class="col-md-4 text-center">
                            <img src="${student.passport}" alt="Student Passport" style="max-width: 150px; max-height: 150px;">
                        </div>
                    </div>
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <p><strong>Sex:</strong> ${student.sex}</p>
                            <p><strong>Date of Birth:</strong> ${student.date_of_birth}</p>
                            <p><strong>Place of Birth:</strong> ${student.place_of_birth}</p>
                            <p><strong>Nationality:</strong> ${student.nationality}</p>
                            <p><strong>State of Origin:</strong> ${student.state_of_origin}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>City:</strong> ${student.city}</p>
                            <p><strong>Address:</strong> ${student.address}</p>
                            <p><strong>Occupation:</strong> ${student.occupation}</p>
                            <p><strong>Marital Status:</strong> ${student.marital_status}</p>
                            <p><strong>Sponsor Type:</strong> ${student.sponsor_type}</p>
                            <p><strong>NRC/Passport:</strong> ${student.nrc_passport}</p>
                        </div>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-12">
                            <h4>Registered Courses</h4>
                            <div id="student_courses_container" class="mt-2">
                                <p class="text-muted">Loading courses...</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mt-5">
                        <div class="col-md-6">
                            <p>___________________________</p>
                            <p>Student Signature</p>
                        </div>
                        <div class="col-md-6 text-end">
                            <p>___________________________</p>
                            <p>Administrator's Signature</p>
                        </div>
                    </div>
                </div>
            `;
            
            $('#print_container').html(printContent);
            
            // Fetch and display student courses
            $.ajax({
                url: window.location.href,
                data: {
                    action: 'get_student_courses',
                    student_id: student.id
                },
                success: function(response) {
                    $('#student_courses_container').html(response);
                },
                error: function() {
                    $('#student_courses_container').html('<p class="text-danger">Failed to load courses</p>');
                }
            });
            
            // Print functionality
            $('#print_button').on('click', function() {
                var printWindow = window.open('', '_blank');
                var printContent = $('#print_view').clone();
                
                // Remove print button from print view
                printContent.find('#print_button').remove();
                
                printWindow.document.write(`
                    <!DOCTYPE html>
                    <html>
                    <head>
                        <title>Student Registration Form</title>
                        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
                        <style>
                            body {
                                font-size: 12pt;
                                padding: 20px;
                            }
                            @media print {
                                @page {
                                    size: A4;
                                    margin: 1cm;
                                }
                            }
                        </style>
                    </head>
                    <body>
                        ${printContent.html()}
                    </body>
                    </html>
                `);
                
                printWindow.document.close();
                
                setTimeout(function() {
                    printWindow.print();
                }, 500);
            });
        }
        
        // CSV file sample download
        $('#download_csv_sample').on('click', function(e) {
            e.preventDefault();
            
            var csvContent = "Portlet Code,Course Code,Score\nABC12345,CS101,85\nDEF67890,MTH202,72\n";
            var blob = new Blob([csvContent], { type: 'text/csv' });
            var url = window.URL.createObjectURL(blob);
            
            var a = document.createElement('a');
            a.href = url;
            a.download = 'results_sample.csv';
            document.body.appendChild(a);
            a.click();
            
            setTimeout(function() {
                document.body.removeChild(a);
                window.URL.revokeObjectURL(url);
            }, 100);
        });
    });
})(jQuery);
