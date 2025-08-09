(function($) {
    'use strict';

    $(document).ready(function() {
        // Slider functionality
        initializeSlider();
        
        // Form validation
        $('#result_checker_form').on('submit', function(e) {
            e.preventDefault();
            
            var $form = $(this);
            var $submitBtn = $form.find('button[type="submit"]');
            var formData = $form.serialize();
            
            // Reset previous results
            $('#result_container').html('');
            
            // Show loading
            $submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Checking...');
            
            $.ajax({
                url: sms_ajax.ajax_url,
                type: 'POST',
                data: formData + '&action=sms_check_result&nonce=' + sms_ajax.nonce,
                success: function(response) {
                    if (response.success) {
                        displayResults(response.data);
                    } else {
                        $('#result_container').html(`
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-circle me-2"></i> ${response.data}
                            </div>
                        `);
                    }
                },
                error: function() {
                    $('#result_container').html(`
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle me-2"></i> An error occurred. Please try again.
                        </div>
                    `);
                },
                complete: function() {
                    $submitBtn.prop('disabled', false).html('Check Result <i class="fas fa-search ms-1"></i>');
                }
            });
        });
        
        // Print Result
        $(document).on('click', '#print_result', function() {
            const printWindow = window.open('', '_blank');
            const studentName = $(this).data('student');
            const intake = $(this).data('intake');
            const yearTerm = $(this).data('year');
            const resultTable = document.getElementById('result_table').outerHTML;
            const schoolLogo = $('#school_logo').attr('src');
            const schoolName = $('#school_name').text();
            
            printWindow.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Result Sheet - ${studentName}</title>
                    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
                    <style>
                        body {
                            font-size: 12pt;
                            padding: 20px;
                        }
                        .header {
                            text-align: center;
                            margin-bottom: 20px;
                        }
                        .logo {
                            max-height: 100px;
                            margin-bottom: 10px;
                        }
                        .school-name {
                            font-size: 24px;
                            font-weight: bold;
                            margin-bottom: 5px;
                        }
                        .title {
                            font-size: 18px;
                            margin-bottom: 10px;
                        }
                        .student-info {
                            margin-bottom: 20px;
                        }
                        @media print {
                            @page {
                                size: A4;
                                margin: 1cm;
                            }
                            body {
                                font-size: 12pt;
                            }
                        }
                    </style>
                </head>
                <body>
                    <div class="container">
                        <div class="header">
                            <img src="${schoolLogo}" alt="School Logo" class="logo">
                            <div class="school-name">${schoolName}</div>
                            <div class="title">STUDENT RESULT SHEET</div>
                        </div>
                        
                        <div class="student-info">
                            <strong>Name:</strong> ${studentName}<br>
                            <strong>Intake:</strong> ${intake}<br>
                            <strong>Year/Term:</strong> ${yearTerm}<br>
                        </div>
                        
                        ${resultTable}
                    </div>
                </body>
                </html>
            `);
            
            printWindow.document.close();
            
            setTimeout(function() {
                printWindow.print();
            }, 500);
        });
    });
    
    /**
     * Initialize the image slider
     */
    function initializeSlider() {
        const slider = document.querySelector('.result-checker-slider');
        if (!slider) return;
        
        const slides = slider.querySelectorAll('.slide');
        if (slides.length <= 1) return;
        
        let currentSlide = 0;
        
        // Hide all slides except the first one
        slides.forEach((slide, index) => {
            if (index !== 0) {
                slide.style.display = 'none';
            }
        });
        
        // Auto-slide function
        setInterval(() => {
            slides[currentSlide].style.display = 'none';
            currentSlide = (currentSlide + 1) % slides.length;
            slides[currentSlide].style.display = 'block';
        }, 5000);
    }
    
    /**
     * Display student results
     */
    function displayResults(data) {
        const student = data.student;
        const results = data.results;
        const gpa = data.gpa;
        const totalCreditUnits = data.total_credit_units;
        const intake = data.intake;
        const yearTerm = data.year_term;
        
        let resultHtml = `
            <div class="card result-card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title">Result Details</h3>
                </div>
                <div class="card-body">
                    <div class="student-info mb-4">
                        <h4>${student.full_name}</h4>
                        <p><strong>Portlet Code:</strong> ${student.portlet_code}</p>
                        <p><strong>Program:</strong> ${student.program}</p>
                        <p><strong>Department:</strong> ${student.department}</p>
                        <p><strong>Intake:</strong> ${intake} | <strong>Year/Term:</strong> ${yearTerm}</p>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="result_table">
                            <thead class="table-primary">
                                <tr>
                                    <th>Course Code</th>
                                    <th>Course Title</th>
                                    <th>Credit Units</th>
                                    <th>Score</th>
                                    <th>Grade</th>
                                </tr>
                            </thead>
                            <tbody>
        `;
        
        results.forEach(result => {
            resultHtml += `
                <tr>
                    <td>${result.course_code}</td>
                    <td>${result.course_title}</td>
                    <td>${result.credit_unit}</td>
                    <td>${result.score}</td>
                    <td><span class="badge ${result.grade === 'A' ? 'bg-success' : (result.grade === 'F' ? 'bg-danger' : 'bg-primary')}">${result.grade}</span></td>
                </tr>
            `;
        });
        
        resultHtml += `
                            </tbody>
                            <tfoot>
                                <tr class="table-info">
                                    <td colspan="2" class="text-end"><strong>Total Credit Units:</strong></td>
                                    <td>${totalCreditUnits}</td>
                                    <td colspan="2"></td>
                                </tr>
                                <tr class="table-info">
                                    <td colspan="2" class="text-end"><strong>GPA:</strong></td>
                                    <td colspan="3"><strong>${gpa}</strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    
                    <div class="mt-4 text-end">
                        <button type="button" class="btn btn-success" id="print_result" data-student="${student.full_name}" data-intake="${intake}" data-year="${yearTerm}">
                            <i class="fas fa-print me-2"></i> Print Result
                        </button>
                    </div>
                </div>
            </div>
        `;
        
        $('#result_container').html(resultHtml);
    }

})(jQuery);
