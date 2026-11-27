// for skeleton loader hide and form show
window.addEventListener('load', function() {
    $('#formSkeleton').fadeOut(200, function() {
        $(this).remove();
        $('#form_submit').fadeIn(200);
    });
});

// validation
$('#submit').click(function(e) {
    let isValid = true;

    $('.modal_error').text('').hide();

    const operator = $('#operator_id').val();
    const org_id = $('#org_id').val();
    const organisation = $('#organisation').val();
    const prj_id = $('#prj_id').val();
    const project = $('#project').val();
    const subprj_id = $('#subprj_id').val();
    const subproject = $('#subproject').val();
    const fromDate = $('#from_date').val().trim();
    const toDate = $('#to_date').val().trim();
    const amount = $('#amount').val();
    const remark = $('#remark').val();
    const attachment = $('#attachment')[0].files[0];

    // Operator Validation
    if (!operator) {
        $('#operator_error').text('Please select an operator.').show().delay(6000).fadeOut();
        $("#operator_id").next(".select2-container").find(".select2-selection").css("border", "1px solid #ec1313");
        setTimeout(() => {
            $("#operator_id").next(".select2-container").find(".select2-selection").css("border", "");
        }, 6000);
        $("#operator_id").select2('open');
        isValid = false;
    }

    // Organisation Validation
    else if (!org_id || !organisation) {
        $('#org_error').text('Please select an Operator to fetch Organisation.').show().delay(6000).fadeOut();
        $('#organisation').css('border', '1px solid #ec1313');
        $('#operator_id').focus();
        isValid = false;
    }

    // Project Validation
    else if (!prj_id || !project) {
        $('#prj_error').text('Please select an Operator to fetch Project.').show().delay(6000).fadeOut();
        $('#project').css('border', '1px solid #ec1313');
        if (isValid) $('#operator_id').focus();
        isValid = false;
    }

    // Sub Project Validation
    else if (!subprj_id || !subproject) {
        $('#subprj_error').text('Please select an Operator to fetch Sub Project.').show().delay(6000).fadeOut();
        $('#subproject').css('border', '1px solid #ec1313');
        if (isValid) $('#operator_id').focus();
        isValid = false;
    }

    // From Date Validation
    else if (!fromDate) {
        $('#from_date_error').text('Please select From Date.').show().delay(6000).fadeOut();
        $("#from_date").css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
            $(this).css("border", "");
            next();
        });
        isValid = false;
    } else if (!isValidDate(fromDate)) {
        $('#from_date_error').text('Please enter a valid From Date.').show().delay(6000).fadeOut();
        $("#from_date").css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
            $(this).css("border", "");
            next();
        });
        isValid = false;
    }

    // To Date Validation
    else if (!toDate) {
        $('#to_date_error').text('Please select To Date.').show().delay(6000).fadeOut();
        $("#to_date").css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
            $(this).css("border", "");
            next();
        });
        isValid = false;
    } else if (!isValidDate(toDate)) {
        $('#to_date_error').text('Please enter a valid To Date.').show().delay(6000).fadeOut();
        $("#to_date").css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
            $(this).css("border", "");
            next();
        });
        isValid = false;
    }

    // Date Comparison
    else if (isValidDate(fromDate) && isValidDate(toDate) && parseDate(fromDate) > parseDate(toDate)) {
        $('#to_date_error').text('To Date cannot be earlier than From Date.').show().delay(6000).fadeOut();
        $("#to_date").css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
            $(this).css("border", "");
            next();
        });
        isValid = false;
    }

    // Amount Validation
    else if (amount === '') {
        $('#amount_error').text('Please enter Amount.').show().delay(6000).fadeOut();
        $("#amount").css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
            $(this).css("border", "");
            next();
        });
        isValid = false;
    } else if (!isFinite(amount) || Number(amount) < 0) {
        $('#amount_error').text('Amount cannot be negative.').show().delay(6000).fadeOut();
        $("#amount").css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
            $(this).css("border", "");
            next();
        });
        isValid = false;
    }

    // Remark Validation
    else if (!remark) {
        $('#remark_error').text('Please Enter Remark.').show().delay(6000).fadeOut();
        $('#remark').css('border', '1px solid #ec1313');
        if (isValid) $('#operator_id').focus();
        isValid = false;
    }

    // Attachment Validation
    else if (attachment) {
        const allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png'];
        const extension = attachment.name.split('.').pop().toLowerCase();
        if (!allowedExtensions.includes(extension)) {
            alert('Only PDF, JPG, JPEG and PNG files are allowed.');
            $("#attachment").css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                $(this).css("border", "");
                next();
            });
            isValid = false;
        }
    }

    if (!isValid) {
        e.preventDefault();
    } else {
        e.preventDefault();

        const formData = new FormData($('#form_submit')[0]);
        const action   =  id ? 'update': 'submit';

        formData.append('action', action);
        formData.append('ocl_id', id);
        formData.append('session_id', session_id);

        $.ajax({
            url: submit_url,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',

            beforeSend: function() {
                $('#submit').prop('disabled', true).text('Submitting...');
            },

            success: function(response) {
                if (response.status == 'success') {
                    swal({
                        title: 'Success!',
                        text: response.message || 'Successfully submitted!',
                        icon: 'success',
                        confirmButtonColor: '#28a745'
                    }, function() {
                        $('#form_submit')[0].reset();
                        window.location.href = 'my_credit_limit.php';
                    });
                } else {
                    swal('Error!', response.message || 'Something went wrong.', 'error');
                }
            },

            error: function(xhr, status, error) {
                console.log('AJAX Error:', error);
                console.log('Response:', xhr.responseText);
                alert('Something went wrong. Please try again.');
            },

            complete: function() {
                $('#submit').prop('disabled', false).text('Submit');
            }
        });
    }
});

// Get Organisation , Project , Sub-project 
$('#operator_id').on('change', function() {
    let optr_id = $(this).val();

    // Clear previous operator details
    $('#organisation, #project, #subproject').val('');
    $('#org_id, #prj_id, #subprj_id').val('');

    if (optr_id == '') return;

    $.ajax({
        url: fetch_orgprjsubprj_url,
        type: 'GET',
        data: {
            action: 'operator_details',
            optr_id: optr_id
        },
        dataType: 'json',
        beforeSend: function() {
            $(".erp-loader").html(`
            <div id="preloader-background">
                <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div>
                <svg id="centre-logo" width="0.833in" height="0.931in">
                    <image x="0px" y="0px" width="70px" height="70px" xlink:href="${SITE_URL}/basic/settings/images/logo2.png" />
                </svg>
            </div>
        `);
        },
        success: function(response) {
            if (response.status === 'success') {
                $('#organisation').val(response.data.organisation || '');
                $('#org_id').val(response.data.orgid || '');

                $('#project').val(response.data.pname || '');
                $('#prj_id').val(response.data.prjid || '');

                $('#subproject').val(response.data.spname || '');
                $('#subprj_id').val(response.data.subprjid || '');
            } else {
                swal('Error!', response.message || 'Operator details not found.', 'error');
            }
        },
        error: function(xhr) {
            console.error('AJAX Error:', xhr.responseText);
            swal('Error!', 'Unable to fetch operator details.', 'error');
        },
        complete: function() {
            $('.erp-loader').html('');
        }
    });
});

// Validate YYYY-MM-DD format
function isValidDate(date) {
    if (!/^\d{4}-\d{2}-\d{2}$/.test(date)) return false;

    const [year, month, day] = date.split('-').map(Number);
    const parsedDate = new Date(year, month - 1, day);

    return parsedDate.getFullYear() === year &&
        parsedDate.getMonth() === month - 1 &&
        parsedDate.getDate() === day;
}

// Convert YYYY-MM-DD to comparable date
function parseDate(date) {
    const [day, month, year] = date.split('-').map(Number);
    return new Date(year, month - 1, day);
}