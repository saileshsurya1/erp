<?php 
require_once('../../../auth.php'); 
require_once('../../../config.php');?>
<!--------------Script for Date timepicker------------------------------->
<link rel="stylesheet" href="<?php echo SITE_URL; ?>/basic/css/bootstrap-datetimepicker.min.css">
<script src="<?php echo SITE_URL;?>/basic/js/moment-with-locales.min.js"></script>
<script src="<?php echo SITE_URL;?>/basic/js/bootstrap-datetimepicker.min.js"></script>
<!--------------Script for Date timepicker------------------------------->

<?php
if(isset($_POST['clicked_id']) && $_POST['parameter'] == 'reporter_action') {
    $task_id = $_POST['clicked_id'];
    $output = '';
    $output.='<form class="form-row" method="POST" enctype="multipart/form-data" action="">
               <input type="hidden" name="taskId" id="taskId" value="' . $task_id . '">
               <div class="col-lg-7 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group">
                     <label for="itemcode">Message:</label>
                     <textarea name="description" id="description" class="form-control w-100" rows="2"></textarea>
                     <h5 class="messagediv " id="messagestr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
                  </div>
               </div>
               <div class="col-lg-5 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group date">
                     <label for="module">Start Date</label>
                     <div class="form-group">
                        <input type="text" name="st_dt" class="form-control datepicker" id="st_dt" value="" placeholder="From Date" >    
                     </div>
                    <h5 class="start_fromdiv " id="start_fromstr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
                  </div>
               </div>
               <div class="col-lg-5 col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label for="attachment">Attachment</label>
                        <input type="file" class="form-control" name="attach[]" id="attach" multiple>
                        <h5 class="attachmentdiv" id="attachmentstr" style="color:red;font-size:12px;font-weight:bold;"></h5>
                    </div>
                </div>
               <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label for="serial">TL Remark:</label>
                        <select name="tlstatus"  class="form-control select2" id="tlstatus" onchange="change_action(this.value);">
                            <option value="">select</option>
                            <option value="6">Return To Developer</option>
                            <option value="7">Testing Request</option>
                            <option value="8">LIVE</option>
                            <option value="20">R & D Closed</option>
                        </select>
                        <h5 class="tlstatusdiv " id="tlstatusstr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
                    </div>
                </div>
               <div class="col-lg-12 col-md-4 col-sm-6 col-xs-12 append_feild_wrapper" id="points">
                <div class="col-lg-11 col-md-4 col-sm-6 col-xs-12">
                <textarea name="checklist_type[]" class="form-control w-100 mt-2" rows="1" placeholder="Enter Points"></textarea>
            </div>
            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                <button type="button" class="btn btn-primary mt-2 add_append_button">+</button>
            </div>
               </div>
               
               <div class="col-lg-12">
                  <input type="button" value="Submit" name="itemsbmt" id="itemsbmt" class="btn btn-success mr-2" onclick="submitForm()" style="float: right; margin-top: 10px;">
               </div>
            </form>';
echo $output; ?>
<!-- For reporter part--->
<script>
    function reply_click(clicked_id) {
        $("#taskId").val(clicked_id);
    }

        $(document).ready(function() {
        $("#itemsbmt").click(function(e) {
            e.preventDefault();

            var clicked_id = $("#taskId").val();
            var tlstatus = $("#tlstatus").val();
            var message = $("#description").val();
            var start_from = $("#st_dt").val();

            var formData = new FormData();
            formData.append('id', clicked_id);
            formData.append('tlstatus', tlstatus);
            formData.append('message', message);
            formData.append('start_from', start_from);
            var files = $('#attach')[0].files;
            for (var i = 0; i < files.length; i++) {
                formData.append('attach[]', files[i]);
            }

            var hasChecklistItems = false;
            var allValid = true; 

            // Validate message
            if (message === '') {
                $("#description").css("border", "2px solid #ec1313").focus();
                $('#messagestr').text("Enter your message!");
                $('.messagediv').show().delay(4000).fadeOut();
                allValid = false; 
            } else {
                $("#description").css("border", ""); // Reset border if valid
            }

            // Validate start date
            if (start_from === '') {
                $("#st_dt").css("border", "2px solid #ec1313").focus();
                $('.start_fromdiv').show().delay(1000).fadeOut();
                allValid = false; 
            } else {
                $("#st_dt").css("border", ""); // Reset border if valid
            }

            // Validate tlstatus
            if (tlstatus === '') {
                $("#tlstatus").css("border", "2px solid #ec1313").focus();
                $('#tlstatusstr').text("Select Any Action!");
                $('.tlstatusdiv').show().delay(4000).fadeOut();
                allValid = false; 
            } else {
                $("#tlstatus").css("border", ""); // Reset border if valid
            }

            // Validate checklist items if tlstatus is 7
            if (tlstatus == 7) {
                $('textarea[name="checklist_type[]"]').each(function() {
                    var value = $(this).val().trim();
                    if (value) {
                        formData.append('checklist_type[]', value);
                        hasChecklistItems = true; 
                    } else {
                        $(this).css('border', '2px solid red');
                        allValid = false; 
                    }
                });

                if (!hasChecklistItems) {
                    alert('Please fill out all checklist items.');
                    allValid = false;
                }
            }

            // If validation fails, stop submission
            if (!allValid) {
                return;
            }

            // Reset borders if everything is valid
            $('textarea[name="checklist_type[]"]').css('border', '');

            // AJAX request
            $.ajax({
                url: "../../basic/it_development/task_module/task_function.php",
                data: formData,
                type: 'POST',
                processData: false, 
                contentType: false, 
                success: function(data) {
                    alert('Reporter action completed Successfully.');
                    document.location.href = '../../basic/approvals/pendingapprovals.php';
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', status, error);
                    alert('An error occurred while submitting points.');
                }
            });
        });
    })
    function initializeDatePicker(selector) {
       $(selector).datetimepicker({
           format: 'DD/MM/YYYY HH:mm:ss', // 24-hour format
           allowInputToggle: true,
           showClose: true,
           showClear: true,
           showTodayButton: true,
           icons: {
               time: 'fa-sharp fa-solid fa-alarm-clock',
               date: 'fa-duotone fa-calendar',
               up: 'fa fa-chevron-up',
               down: 'fa fa-chevron-down',
               previous: 'fa fa-chevron-left',
               next: 'fa fa-chevron-right',
               today: 'fa fa-calendar-check',
               clear: 'fa fa-trash',
               close: 'fa fa-close'
           }
       });
    }
    initializeDatePicker('#st_dt');
</script>
<script>
    function change_action(val) {
        var action = val;
         if (action == 7) {
            $('#points').css('display', 'block');
        }else{
            $('#points').css('display', 'none');
        }
    }
</script>
<script>
    $(document).ready(function() {
        var max_fields = 20; // Limit to how many fields can be added
        var wrapper = $(".append_feild_wrapper"); // Target the div wrapper
        var add_button = $(".add_append_button");
        var x = 0; // Initial count of fields

        $(add_button).click(function(e) {
            e.preventDefault();
            if (x < max_fields) {
                x++;
                $(wrapper).append(
                    '<div class="row mb-1">' +
                        '<div class="col-lg-11 col-md-8 col-sm-6 col-xs-12">' +
                            '<textarea name="checklist_type[]" class="form-control w-100" rows="1" placeholder="Enter Points"></textarea>' +
                        '</div>' +
                        '<div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">' +
                            '<button type="button" class="btn btn-danger remove_field">X</button>' +
                        '</div>' +
                    '</div>'
                );
            }
        });

        // Remove field functionality
        $(wrapper).on("click", ".remove_field", function(e) {
            e.preventDefault();
            $(this).closest('.row').remove();
            x--;
        });
    });
</script>   
<style>
    .append_feild_wrapper .row {
        margin: 0;
    }
    .append_feild_wrapper {
        margin-bottom: 6px; /* Adjust as needed */
    }
    .add_append_button {
        margin-bottom: 6px; /* Adjust as needed */
    }
    #points {
        display: none;
    }
</style>
<!-- For reporter part--->
<?php
 //exit;
}
if (isset($_POST['clicked_id']) && $_POST['parameter'] == 'coordinator_pend') {
    $task_id = $_POST['clicked_id'];
    $output = '';
    $output .= '<form class="form-row" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="taskId" id="taskId" value="' . $task_id . '">
                    <div class="col-lg-7 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="itemcode">Message:</label>
                            <textarea name="description" id="description" class="form-control w-100" rows="2"></textarea>
                            <h5 class="messagediv" id="messagestr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
                        </div>
                    </div>
                    <div class="col-lg-5 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group date">
                            <label for="module">Start Date</label>
                            <div class="form-group">
                                <input type="text" name="st_dt" class="form-control datepicker" id="st_dt" value="" placeholder="From Date">
                            </div>
                            <h5 class="start_fromdiv" id="start_fromstr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
                        </div>
                    </div>
                    <div class="col-lg-5 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="attachment">Attachment</label>
                            <input type="file" class="form-control" name="attach[]" id="attach" multiple>
                            <h5 class="attachmentdiv" id="attachmentstr" style="color:red;font-size:12px;font-weight:bold;"></h5>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="serial">Coordinator Remark:</label>
                            <select name="coordinatorstatus" id="coordinatorstatus" class="form-control select2" onchange="change_action(this.value);">
                                <option value="">select</option>
                                <option value="9">Assign Testing</option>
                                <option value="10">Test by Self</option>
                                <option value="11">Return To Developer</option>
                            </select>
                            <h5 class="coordinatorstatusdiv" id="coordinatorstatusstr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12" id="tester">
                        <div class="form-group mb-1">
                            <label for="coordinator">Select Tester</label>
                            <select name="coordinator[]" id="coordinator" class="form-control select2" multiple>';

                            // Fetch the testers
                            $gstqry = "SELECT id,fullname FROM mstr_emp GROUP BY fullname ASC";
                            $fetchgstqry = mysqli_query($con, $gstqry);
                            while ($getgstin = mysqli_fetch_object($fetchgstqry)) {
                                $output .= '<option value="' . $getgstin->id . '">' . $getgstin->fullname . '</option>';
                            }
                            
    $output .= '</select>
            </div>
        </div>
        <div class="col-lg-12 col-md-4 col-sm-6 col-xs-12 append_feild_wrapper" id="reportergivenpoints">
            <h5 class="modal-title mark" id="pointsTitle">REPORTER GIVEN POINTS</h5>';
            $qry = mysqli_query($con, "SELECT testing_points FROM it_dev_task_test_points WHERE task_id=$task_id AND flow_id=2 AND action_id=5");
    if ($qry) {
        $headingNumber = 1;
        while ($row = mysqli_fetch_assoc($qry)) {
            $testingPoint = htmlspecialchars($row['testing_points']);
            $output .= '<h6>' . $headingNumber . '. ' . $testingPoint . '</h6>';
            $headingNumber++;
        }
    } 
    $output .= '</div>
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-3" id="assignpoints">
            <h5 class="modal-title mark" id="pointsTitle">POINTS FROM MASTER</h5>
                <div class="form-group">';
                    $pointsQuery = mysqli_query($con, "SELECT x.id, y.checklist_id, x.checklist_name as xcheck, y.checklist_name as ycheck
                                                        FROM it_dev_mstr_checklist x
                                                        JOIN it_dev_mstr_checklist_type y ON x.id = y.checklist_id
                                                        ORDER BY x.id ASC");

                    if ($pointsQuery) {
                        $currentXcheck = ''; 
                        $headingNumber = 1;
                        while ($row = mysqli_fetch_assoc($pointsQuery)) {
                            $xcheck = htmlspecialchars($row['xcheck']);
                            $ycheck = htmlspecialchars($row['ycheck']);
                            $value = urlencode($ycheck);

                            if ($xcheck !== $currentXcheck) {
                                if ($currentXcheck !== '') {
                                    $output .= '</div>'; 
                                }
                                $output .= '<h6><b>' . $headingNumber . '. ' . $xcheck . '</b></h6>';
                                $output .= '<div class="checkbox-group">'; 
                                $currentXcheck = $xcheck;
                                $headingNumber++; 
                            }

                            $output .= '<div class="checkbox"><label><input type="checkbox" name="assignpoints[]" value="' . $value . '"> ' . $ycheck . '</label></div>';
                        }
                        if ($currentXcheck !== '') {
                            $output .= '</div>'; 
                        }
                    } 
    $output .= '</div>
                    </div>
                    
                    <div class="col-lg-12 col-md-4 col-sm-6 col-xs-12 append_feild_wrapper" id="assignotherpoints">
                        <h5 class="modal-title mark" id="pointsTitle">OTHER POINTS</h5>
                        <div class="col-lg-10 col-md-4 col-sm-6 col-xs-12">
                            <textarea name="assignchecklist_type[]" class="form-control w-100 mt-2" rows="1" placeholder="Enter Points"></textarea>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                            <button type="button" class="btn btn-primary mt-2 assignadd_append_button">+</button>
                        </div>
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-3" id="selfpoints">
            <h5 class="modal-title mark" id="pointsTitle">POINTS FROM MASTER</h5>
                <div class="form-group">';
                    $pointsQuery = mysqli_query($con, "SELECT x.id, y.checklist_id, x.checklist_name as xcheck, y.checklist_name as ycheck
                                                        FROM it_dev_mstr_checklist x
                                                        JOIN it_dev_mstr_checklist_type y ON x.id = y.checklist_id
                                                        ORDER BY x.id ASC");

                    if ($pointsQuery) {
                        $currentXcheck = ''; 
                        $headingNumber = 1;
                        while ($row = mysqli_fetch_assoc($pointsQuery)) {
                            $xcheck = htmlspecialchars($row['xcheck']);
                            $ycheck = htmlspecialchars($row['ycheck']);
                            $value = urlencode($ycheck);

                            if ($xcheck !== $currentXcheck) {
                                if ($currentXcheck !== '') {
                                    $output .= '</div>'; 
                                }
                                $output .= '<h6><b>' . $headingNumber . '. ' . $xcheck . '</b></h6>';
                                $output .= '<div class="checkbox-group">'; 
                                $currentXcheck = $xcheck;
                                $headingNumber++; 
                            }

                            $output .= '<div class="checkbox"><label><input type="checkbox" name="selfpoints[]" value="' . $value . '"> ' . $ycheck . '</label></div>';
                        }
                        if ($currentXcheck !== '') {
                            $output .= '</div>'; 
                        }
                    } 
    $output .= '</div>
                    </div>
                    
                    <div class="col-lg-12 col-md-4 col-sm-6 col-xs-12 selfappend_feild_wrapper" id="selfotherpoints">
                        <h5 class="modal-title mark" id="pointsTitle">OTHER POINTS</h5>
                        <div class="col-lg-10 col-md-4 col-sm-6 col-xs-12">
                            <textarea name="selfchecklist_type[]" class="form-control w-100 mt-2" rows="1" placeholder="Enter Points"></textarea>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                            <button type="button" class="btn btn-primary mt-2 self_add_append_button">+</button>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-4 col-sm-6 col-xs-12">
                        <center><h5 class="validdiv" id="validstr" style="color:red;font-size: 12px;font-weight: bold;"></h5></center>
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-3">
                        <input type="submit" name="coordinatorsbmt" id="coordinatorsbmt" class="btn btn-success float-right" value="Submit">
                    </div>
                </form>';

    echo $output;


?>
<!-- For cooredinator part--->
<script>
    function reply_click(clicked_id) {
    $("#taskId").val(clicked_id);
   }

      $(document).ready(function() {
        $("#coordinatorsbmt").click(function(e) {
            e.preventDefault(); 

            var clicked_id = $("#taskId").val();
            var coordinatorstatus = $("#coordinatorstatus").val();
            var message = $("#description").val();
            var start_from = $("#st_dt").val();
            var formData = new FormData();

            formData.append('id', clicked_id);
            formData.append('coordinatorstatus', coordinatorstatus);
            formData.append('message', message);
            formData.append('start_from', start_from);
            var files = $('#attach')[0].files;
            for (var i = 0; i < files.length; i++) {
                formData.append('attach[]', files[i]);
            }

            var isValid = true;

            if (!message) {
                $("#description").css("border", "2px solid #ec1313").focus();
                $('#messagestr').text("Enter your message!");
                $('.messagediv').show().delay(4000).fadeOut();
                isValid = false;
                console.log('Validation failed: Message is empty.');
            } else {
                $("#description").css("border", "");
            }

            if (!start_from) {
                $("#st_dt").css("border", "2px solid #ec1313").focus();
                $('.start_fromdiv').show().delay(1000).fadeOut();
                isValid = false;
                console.log('Validation failed: Start date is empty.');
            } else {
                $("#st_dt").css("border", "");
            }

            if (!coordinatorstatus) {
                $("#coordinatorstatus").css("border", "2px solid #ec1313").focus();
                $('#coordinatorstatusstr').text("Select Any Action!");
                $('.coordinatorstatusdiv').show().delay(4000).fadeOut();
                isValid = false;
                console.log('Validation failed: Coordinator status is not selected.');
            } else {
                $("#coordinatorstatus").css("border", "");
            }

            if (coordinatorstatus == 9) {
            var coordinatorsSelected = false;
            var hasChecklistItems = false;
            $('select[name="coordinator[]"] option:selected').each(function() {
                var value = $(this).val().trim();
                if (value) {
                    formData.append('coordinator[]', value);
                    coordinatorsSelected = true;
                }
            });
            if (!coordinatorsSelected) {
                $('#validstr').text("Please select at least one Tester.");
                $('.validdiv').show().delay(4000).fadeOut();
                isValid = false;
                console.log('Validation failed: No coordinators selected for status 9.');
            }
            $('textarea[name="assignchecklist_type[]"]').each(function() {
                var value = $(this).val().trim();
                if (value) {
                    formData.append('assignchecklist_type[]', value);
                    hasChecklistItems = true; 
                    $(this).css('border', ''); 
                } else {
                    $(this).css('border', '2px solid red'); 
                    isValid = false; 
                    console.log('Validation failed: Checklist item is empty.');
                }
            });

            if (!hasChecklistItems) {
                $('#validstr').text("Please fill in all checklist items.");
                $('.validdiv').show().delay(4000).fadeOut();
                isValid = false;
                console.log('Validation failed: No checklist items provided.');
            }

            var pointsChecked = $('input[name="assignpoints[]"]:checked').length;
            // if (pointsChecked === 0) {
            //     $('#validstr').text("Please select at least one point.");
            //     $('.validdiv').show().delay(4000).fadeOut();
            //     isValid = false;
            //     console.log('Validation failed: No points selected.');
            // } else {
                $('input[name="assignpoints[]"]:checked').each(function() {
                    var value = $(this).val();
                    formData.append('assignpoints[]', value);
                });
            //}
        }

            if (coordinatorstatus == 10) {
                var hasChecklistItems = false;

                $('textarea[name="selfchecklist_type[]"]').each(function() {
                    var value = $(this).val().trim();
                    if (value) {
                        formData.append('selfchecklist_type[]', value);
                        hasChecklistItems = true; 
                        $(this).css('border', ''); 
                    } else {
                        $(this).css('border', '2px solid red'); 
                        isValid = false; 
                        console.log('Validation failed: Checklist item is empty.');
                    }
                });

                if (!hasChecklistItems) {
                    $('#validstr').text("Please fill in all checklist items.");
                    $('.validdiv').show().delay(4000).fadeOut();
                    isValid = false;
                    console.log('Validation failed: No checklist items provided.');
                }

                var pointsChecked = $('input[name="selfpoints[]"]:checked').length;
                // if (pointsChecked === 0) {
                //     $('#validstr').text("Please select at least one point.");
                //     $('.validdiv').show().delay(4000).fadeOut();
                //     isValid = false;
                //     console.log('Validation failed: No points selected.');
                // } else {
                    $('input[name="selfpoints[]"]:checked').each(function() {
                        var value = $(this).val();
                        formData.append('selfpoints[]', value);
                    });
                //}
            }

            if (isValid) {
                $.ajax({
                    url: "../../basic/it_development/task_module/task_function.php",
                    data: formData,
                    type: 'POST',
                    processData: false,
                    contentType: false,
                    success: function(data) {
                    alert('Data Submitted Successfully.');
                    document.location.href = '../../basic/approvals/pendingapprovals.php';
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', status, error);
                        alert('An error occurred while submitting points.');
                    }
                });
            } else {
                console.log('Form is invalid. Submission aborted.'); 
            }
        });
    });
</script>
<script>
    function initializeDatePicker(selector) {
       $(selector).datetimepicker({
           format: 'DD/MM/YYYY HH:mm:ss', 
           allowInputToggle: true,
           showClose: true,
           showClear: true,
           showTodayButton: true,
           icons: {
               time: 'fa-sharp fa-solid fa-alarm-clock',
               date: 'fa-duotone fa-calendar',
               up: 'fa fa-chevron-up',
               down: 'fa fa-chevron-down',
               previous: 'fa fa-chevron-left',
               next: 'fa fa-chevron-right',
               today: 'fa fa-calendar-check',
               clear: 'fa fa-trash',
               close: 'fa fa-close'
           }
       });
    }
    initializeDatePicker('#st_dt');

    function change_action(val) {
    var action = val;
    if (action == 9) {
        $('#tester').css('display', 'block');
        $('#assignpoints').css('display', 'block');
        $('#assignotherpoints').css('display', 'block');
        $('#reportergivenpoints').css('display', 'block');
        $('#selfpoints').css('display', 'none');
        $('#selfotherpoints').css('display', 'none');

    }else if(action == 10){
        $('#assignpoints').css('display', 'none');
        $('#assignotherpoints').css('display', 'none');
        $('#selfpoints').css('display', 'block');
        $('#selfotherpoints').css('display', 'block');
        $('#tester').css('display', 'none');
        $('#reportergivenpoints').css('display', 'block');
    }else if(action == 11){
        $('#tester').css('display', 'none');
        $('#assignpoints').css('display', 'none');
        $('#assignotherpoints').css('display', 'none');
        $('#selfpoints').css('display', 'none');
        $('#selfotherpoints').css('display', 'none');
        $('#reportergivenpoints').css('display', 'none');
    }else{
        $('#tester').css('display', 'none');
        $('#assignpoints').css('display', 'none');
        $('#assignotherpoints').css('display', 'none');
        $('#selfpoints').css('display', 'none');
        $('#selfotherpoints').css('display', 'none');
        $('#reportergivenpoints').css('display', 'none');
    }
}
</script>
<script>
        $(document).ready(function() {
        // Handling append for "selfotherpoints"
        var max_fields_self = 20; // Limit to how many fields can be added
        var wrapper_self = $("#selfotherpoints"); // Target the div wrapper for selfotherpoints
        var add_button_self = $(".self_add_append_button");
        var x_self = 0; // Initial count of fields

        $(add_button_self).click(function(e) {
            e.preventDefault();
            if (x_self < max_fields_self) {
                x_self++;
                $(wrapper_self).append(
                    '<div class="row mb-2">' +
                        '<div class="col-lg-10 col-md-8 col-sm-6 col-xs-12">' +
                            '<textarea name="selfchecklist_type[]" class="form-control w-100" rows="1" placeholder="Enter Points"></textarea>' +
                        '</div>' +
                        '<div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">' +
                            '<button type="button" class="btn btn-danger remove_field">X</button>' +
                        '</div>' +
                    '</div>'
                );
            }
        });

        // Remove field functionality for selfotherpoints
        $(wrapper_self).on("click", ".remove_field", function(e) {
            e.preventDefault();
            $(this).closest('.row').remove();
            x_self--;
        });

        // Handling append for "assignotherpoints"
        var max_fields_assign = 20; // Limit to how many fields can be added
        var wrapper_assign = $("#assignotherpoints"); // Target the div wrapper for assignotherpoints
        var add_button_assign = $(".assignadd_append_button");
        var x_assign = 0; // Initial count of fields

        $(add_button_assign).click(function(e) {
            e.preventDefault();
            if (x_assign < max_fields_assign) {
                x_assign++;
                $(wrapper_assign).append(
                    '<div class="row mb-2">' +
                        '<div class="col-lg-10 col-md-8 col-sm-6 col-xs-12">' +
                            '<textarea name="assignchecklist_type[]" class="form-control w-100" rows="1" placeholder="Enter Points"></textarea>' +
                        '</div>' +
                        '<div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">' +
                            '<button type="button" class="btn btn-danger remove_field">X</button>' +
                        '</div>' +
                    '</div>'
                );
            }
        });

        // Remove field functionality for assignotherpoints
        $(wrapper_assign).on("click", ".remove_field", function(e) {
            e.preventDefault();
            $(this).closest('.row').remove();
            x_assign--;
        });
    });
    $(function($) {
    $('#assignpoints').on('scroll', function() {
      
        if($(this).scrollTop() +          
                       $(this).innerHeight() 
                   >=  $(this)[0].scrollHeight)
         {
             //alert('bottom reached ...');
             //add your ajax for load more..
         }
     })
  }
);
    $(function($) {
    $('#selfassignpoints').on('scroll', function() {
      
        if($(this).scrollTop() +          
                       $(this).innerHeight() 
                   >=  $(this)[0].scrollHeight)
         {
             //alert('bottom reached ...');
             //add your ajax for load more..
         }
     })
  }
);
</script>   
<style>
    .append_feild_wrapper .row {
        margin: 0;
    }
    .append_feild_wrapper {
        margin-bottom: 6px; /* Adjust as needed */
    }
    .assignadd_append_button {
        margin-bottom: 6px; /* Adjust as needed */
    }
    .self_add_append_button {
        margin-bottom: 6px; /* Adjust as needed */
    }

    #assignpoints {
        display: none;
    }
    #assignotherpoints{
        display: none;
    }
    #selfpoints {
            display: none;
        }
    #selfotherpoints{
        display: none;
    }
    #tester{
        display: none;
    }
    #reason{
        display: none;
    }
    #coorpoints {
            display: none;
        }
    #coorotherpoints{
        display: none;
    }
    #coortester{
        display: none;
    }
    #coorreason{
        display: none;
    }
    #reportergivenpoints{
    display: none;
}
    .mark{
        background-color: #adaa9f;
        text-align: center;
    }
    #assignpoints{width:600px;height:200px;overflow:auto;overflow-x: hidden;}
#selfpoints{width:600px;height:200px;overflow:auto;overflow-x: hidden;}
</style>
<!-- For coordinator part--->
<?php
}

if (isset($_POST['clicked_id']) && $_POST['parameter'] == 'coor_pend') {
    $task_id = $_POST['clicked_id'];
    $output = '';
    $output .= '<form class="form-row" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="taskid" id="taskid" value="' . htmlspecialchars($task_id) . '">
        <div class="col-lg-7 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
                <label for="itemcode">Message:</label>
                <textarea name="description1" id="description1" class="form-control w-100" rows="2"></textarea>
                <h5 class="messagediv" id="messagestr1" style="color:red;font-size: 12px;font-weight: bold;"></h5>
            </div>
        </div>
        <div class="col-lg-5 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group date">
                <label for="module">Start Date</label>
                <div class="form-group">
                    <input type="text" name="st_dt1" class="form-control datepicker" id="st_dt1" value="" placeholder="From Date">
                </div>
                <h5 class="start_fromdiv" id="start_fromstr1" style="color:red;font-size: 12px;font-weight: bold;"></h5>
            </div>
        </div>
        <div class="col-lg-5 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
                <label for="attachment">Attachment</label>
                <input type="file" class="form-control" name="attach[]" id="attach" multiple>
                <h5 class="attachmentdiv" id="attachmentstr" style="color:red;font-size:12px;font-weight:bold;"></h5>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="form-group">
                <label for="serial">Coordinator Remark:</label>
                <select name="coorstatus" id="coorstatus" class="form-control select2" onchange="change_action1(this.value);">
                    <option value="">select</option>
                    <option value="15">Testing Reassign</option>
                    <option value="17">Live</option>
                </select>
                <h5 class="coorstatusdiv" id="coorstatusstr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12" id="coortester">
            <div class="form-group mb-1">
                <label for="coordinator">Select Tester</label>
                <select name="coor[]" id="coor" class="form-control select2" multiple>';

                // Fetch the testers
                $gstqry = "SELECT id, fullname FROM mstr_emp GROUP BY fullname ASC";
                $fetchgstqry = mysqli_query($con, $gstqry);

                while ($getgstin = mysqli_fetch_object($fetchgstqry)) {
                    $output .= '<option value="' . $getgstin->id . '">' . $getgstin->fullname . '</option>';
                }
                
    $output .= '</select>
            </div>
        </div>
        <h5 class="coordiv" id="coorstr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-3" id="coorpoints">
            <h5 class="modal-title mark" id="pointsTitle">POINTS FROM MASTER</h5>
            <div class="form-group">';
            
                // Fetch checklist points
                $pointsQuery = mysqli_query($con, "SELECT x.id, y.checklist_id, x.checklist_name as xcheck, y.checklist_name as ycheck
                                                   FROM it_dev_mstr_checklist x
                                                   JOIN it_dev_mstr_checklist_type y ON x.id = y.checklist_id
                                                   ORDER BY x.id ASC");

                // Check if query was successful
                if ($pointsQuery) {
                    $currentXcheck = '';  // To keep track of the current xcheck heading
                    $headingNumber = 1;   // Counter for serial numbers
                    while ($row = mysqli_fetch_assoc($pointsQuery)) {
                        $xcheck = htmlspecialchars($row['xcheck']);
                        $ycheck = htmlspecialchars($row['ycheck']);
                        $value = urlencode($ycheck);
                        
                        // Check if we need to print a new heading
                        if ($xcheck !== $currentXcheck) {
                            if ($currentXcheck !== '') {
                                $output .= '</div>'; // Close previous div for points
                            }
                            // Print the new heading with serial number
                            $output .= '<h6><b>' . $headingNumber . '. ' . $xcheck . '</b></h6>';
                            $output .= '<div class="checkbox-group">'; // Start a new group for checkboxes
                            $currentXcheck = $xcheck;
                            $headingNumber++; // Increment the serial number
                        }
                        
                        // Print the checkbox for the current ycheck
                        $output .= '<div class="checkbox">';
                        $output .= '<label><input type="checkbox" name="points1[]" value="' . $value . '"> ' . $ycheck . '</label>';
                        $output .= '</div>';
                    }
                    
                    // Close the last heading section
                    if ($currentXcheck !== '') {
                        $output .= '</div>'; // Close the last div for points
                    }
                } else {
                    $output .= '<div class="alert alert-danger">Failed to load checklist items.</div>';
                }
                
    $output .= '</div>
        </div>
        <div class="col-lg-12 col-md-4 col-sm-6 col-xs-12 append_feild_wrapper" id="coorotherpoints">
            <h5 class="modal-title mark" id="pointsTitle">OTHER POINTS</h5>
            <div class="col-lg-11 col-md-4 col-sm-6 col-xs-12">
                <textarea name="checklist_type[]" class="form-control w-100 mt-2" rows="1" placeholder="Enter Points"></textarea>
            </div>
            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                <button type="button" class="btn btn-primary mt-2 add_append_button">+</button>
            </div>
        </div>
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-3">
            <input type="submit" name="coorsbmt" id="coorsbmt" class="btn btn-success float-right" value="Submit">
        </div>
    </form>';

    // Return the form HTML as a response
    echo $output;
?>

<!-- For coordinator 2nd part--->
<script>
   function reply_click1(clicked_id) {
     $("#taskid").val(clicked_id);
    }
    $(document).ready(function() {
        $("#coorsbmt").click(function(e) {
            e.preventDefault(); 

            var clicked_id = $("#taskid").val();
            var coorstatus = $("#coorstatus").val();
            var message = $("#description1").val();
            var start_from = $("#st_dt1").val();
            var coor = $("#coor").val(); 

            var formData = new FormData();
            formData.append('id', clicked_id);
            formData.append('coorstatus', coorstatus);
            formData.append('message', message);
            formData.append('start_from', start_from);
            var files = $('#attach')[0].files;
            for (var i = 0; i < files.length; i++) {
                formData.append('attach[]', files[i]);
            }

            if (!message) {
                $("#description1").css("border", "2px solid #ec1313").focus();
                $('#messagestr1').text("Enter your message!");
                $('.messagediv').show().delay(4000).fadeOut();
                return; 
            } else {
                $("#description1").css("border", ""); 
            }

            if (!start_from) {
                $("#st_dt1").css("border", "2px solid #ec1313").focus();
                $('.start_fromdiv').show().delay(1000).fadeOut();
                return;
            } else {
                $("#st_dt1").css("border", ""); 
            }

            if (!coorstatus) {
                $("#coorstatus").css("border", "2px solid #ec1313").focus();
                $('#coorstatusstr').text("Select Any Action!");
                $('.coorstatusdiv').show().delay(4000).fadeOut();
                return; 
            } else {
                $("#coorstatus").css("border", ""); 
            }

            if (coorstatus == 15 && !coor) {
                $("#coor").css("border", "2px solid red").focus();
                $('#coorstr').text("Select a coordinator!");
                $('.coordiv').show().delay(4000).fadeOut();
                return; 
            } else {
                $("#coor").css("border", ""); 
            }

            if(coorstatus == 15){
                $('select[name="coor[]"]').each(function() {
                    $(this).find('option:selected').each(function() {
                        var value = $(this).val().trim();
                        if (value) {
                            formData.append('coor[]', value);
                        }
                    });
                });
            }

            $.ajax({
                url: "../../basic/it_development/task_module/task_function.php",
                data: formData,
                type: 'POST',
                processData: false, 
                contentType: false, 
                success: function(data) {
                    alert('Data Submitted Successfully.');
                    document.location.href = '../../basic/approvals/pendingapprovals.php';
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', status, error);
                    alert('An error occurred while submitting points.');
                }
            });
        });
    });
</script>
<script>
    function initializeDatePicker(selector) {
       $(selector).datetimepicker({
           format: 'DD/MM/YYYY HH:mm:ss', 
           allowInputToggle: true,
           showClose: true,
           showClear: true,
           showTodayButton: true,
           icons: {
               time: 'fa-sharp fa-solid fa-alarm-clock',
               date: 'fa-duotone fa-calendar',
               up: 'fa fa-chevron-up',
               down: 'fa fa-chevron-down',
               previous: 'fa fa-chevron-left',
               next: 'fa fa-chevron-right',
               today: 'fa fa-calendar-check',
               clear: 'fa fa-trash',
               close: 'fa fa-close'
           }
       });
    }
    initializeDatePicker('#st_dt1');

    function change_action1(val) {
    var action = val;
    if (action == 15) {
        $('#coortester').css('display', 'block');
        $('#coorpoints').css('display', 'none');
        $('#coorotherpoints').css('display', 'block');
        $('#coorreason').css('display', 'none');
    }else if(action == 16){
        $('#coorpoints').css('display', 'block');
        $('#coorotherpoints').css('display', 'none');
        $('#coortester').css('display', 'none');
        $('#coorreason').css('display', 'none');
    }else if(action == 17){
        $('#coorreason').css('display', 'none');
        $('#coortester').css('display', 'none');
        $('#coorpoints').css('display', 'none');
        $('#coorotherpoints').css('display', 'none');
    }else{
        $('#coortester').css('display', 'none');
        $('#coorpoints').css('display', 'none');
        $('#coorotherpoints').css('display', 'none');
        $('#coorreason').css('display', 'none');
    }
}
</script>
<script>
    $(document).ready(function() {
        var max_fields = 20; // Limit to how many fields can be added
        var wrapper = $(".append_feild_wrapper"); // Target the div wrapper
        var add_button = $(".add_append_button");
        var x = 0; // Initial count of fields

        $(add_button).click(function(e) {
            e.preventDefault();
            if (x < max_fields) {
                x++;
                $(wrapper).append(
                    '<div class="row mb-1">' +
                        '<div class="col-lg-11 col-md-8 col-sm-6 col-xs-12">' +
                            '<textarea name="checklist_type[]" class="form-control w-100" rows="1" placeholder="Enter Points"></textarea>' +
                        '</div>' +
                        '<div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">' +
                            '<button type="button" class="btn btn-danger remove_field">X</button>' +
                        '</div>' +
                    '</div>'
                );
            }
        });

        // Remove field functionality
        $(wrapper).on("click", ".remove_field", function(e) {
            e.preventDefault();
            $(this).closest('.row').remove();
            x--;
        });
    });
</script>
<style>
    .append_feild_wrapper .row {
        margin: 0;
    }
    .append_feild_wrapper {
        margin-bottom: 6px; /* Adjust as needed */
    }
    .add_append_button {
        margin-bottom: 6px; /* Adjust as needed */
    }
    #coorpoints {
        display: none;
    }
   #coorotherpoints{
        display: none;
    }
    #coortester{
        display: none;
    }
    #coorreason{
        display: none;
    }
    .mark{
        background-color: #adaa9f;
        text-align: center;
    }
</style>
<!-- For coordinator 2nd part--->
<?php
//exit;
}

if(isset($_POST['clicked_id']) && $_POST['parameter'] == 'tester_action') {
    $task_id = $_POST['clicked_id'];
    $output = '';
    $output.='<form class="form-row" method="POST" enctype="multipart/form-data" action="task_function.php">
          <input type="hidden" name="taskId" id="taskId" value="' . htmlspecialchars($task_id) . '">';

    // $assetID = ["74", "545", "579", "809"];
    // if (in_array($_SESSION["ERP_SESS_ID"], $assetID)) {
        $output .= '
        <div class="col-lg-7 col-md-4 col-sm-6 col-xs-12">
          <div class="form-group">
             <label for="itemcode">Message:</label>
             <textarea name="description" id="description" class="form-control w-100" rows="2"></textarea>
             <h5 class="messagediv " id="messagestr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
          </div>
       </div>
       <div class="col-lg-5 col-md-4 col-sm-6 col-xs-12">
          <div class="form-group date">
             <label for="module">Start Date</label>
             <div class="form-group">
                <input type="text" name="st_dt" class="form-control datepicker" id="st_dt" value="" placeholder="From Date" >    
             </div>
            <h5 class="start_fromdiv " id="start_fromstr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
          </div>
       </div>
       <div class="col-lg-5 col-md-4 col-sm-6 col-xs-12" >
            <div class="form-group">
               <label for="attachment">Attachment</label>
               <input type="file" class="form-control" name="attach[]" id="attach" multiple>
               <span style="color: #13168e;"></span>
               <h5 class="attachmentdiv " id="attachmentstr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
            </div>
        </div>
        <div class="col-lg-3">
          <div class="form-group">
            <label for="testerstatus">Tester Remark:</label>
            <select name="testerstatus" id="testerstatus" class="form-control select2" onchange="change_action(this.value)">
              <option value="">Select</option>
              <option value="12">Testing Completed</option>
              <option value="13">Raise Testing Bug</option>
              <option value="14">Testing Reassign</option>
            </select>
            <h5 class="testerstatusdiv " id="testerstatusstr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
          </div>
        </div>';
    //}

    $output .= '<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12" id="testperson">
            <div class="form-group mb-1">
              <label for="coordinator">Tester Name</label>
              <input type="text" class="form-control" value="' . htmlspecialchars($_SESSION['ERP_SESS_FULLNAME']) . '" readonly>
              <input type="hidden" class="form-control" name="assigned_by" id = "assigned_by" value="' . htmlspecialchars($_SESSION['ERP_SESS_ID']) . '">
            </div>
          </div>
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-3" id="testcompletepoints">
      <table class="table">
        <thead>
          <tr><th colspan="5"><b>Points To Be Checked</b></th></tr>
          <tr>
            <th>SL. No.</th>
            <th>Mandatory Points</th>
            <th>Pass Or Fail</th>
            <th>Remark</th>
          </tr>
        </thead>
        <tbody>';

$test_points = mysqli_query($con, "SELECT id,task_id, testing_points FROM it_dev_task_test_points WHERE task_id = '" . mysqli_real_escape_string($con, $task_id) . "' AND flow_id IN(2,3,5) AND action_id IN(5,7,8,13)");

$i = 1;
while ($points = mysqli_fetch_object($test_points)) {
    $output .= '
        <tr>
          <td>' . $i . '</td>
          <td>' . htmlspecialchars($points->testing_points) . '</td>
          <input type = "hidden" name = "completed_points[]" id = "completed_points" value = "'.$points->testing_points.'">
          <td><select class="form-control select2" name="pass_fail[]" id="pass_fail[]">
          <option value="">Select</option>
          <option value="1">Pass</option>
          <option value="2">Fail</option>
          </select></td>
          <td><textarea name="desc1[]" id="desc1" class="form-control w-100" rows="1"></textarea></td>
          <input type="hidden" name="point_row_id[]" value="'.$points->id.'">
        </tr>';
    $i++;
}

$output .= '
        </tbody>
      </table>
    </div>
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-3" id="checkpoints">
      <table class="table">
        <thead>
          <tr><th colspan="5"><b>Points To Be Checked</b></th></tr>
          <tr>
            <th>SL. No.</th>
            <th>Mandatory Points</th>
            <th>Remark</th>
            <th>Check if not working</th>
            
          </tr>
        </thead>
        <tbody>';

    $test_points = mysqli_query($con, "SELECT task_id, testing_points FROM it_dev_task_test_points WHERE task_id = '" . mysqli_real_escape_string($con, $task_id) . "' AND flow_id IN(2,3,5) AND action_id IN(5,7,8,13)");
    $i = 1;
    while ($points = mysqli_fetch_object($test_points)) {
        $output .= '
            <tr>
              <td>' . $i . '</td>
              <td>' . htmlspecialchars($points->testing_points) . '</td>
              <input type = "hidden" name = "mand_points[]" id = "mand_points" value = "'.$points->testing_points.'">
              <td><textarea name="description2[]" id="description2" class="form-control w-100" rows="1"></textarea></td>
              <td><input type="checkbox" name="porf[]" class="passfail-input" data-row="' . $i . '"></td>
            </tr>';
        $i++;
    }

    $output .= '
            </tbody>
          </table>
        </div>

            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-3" id="testbugs">
              <table class="table table1">
                <thead>
                  <tr>
                    <th>Testing Issue Details</th>
                    <th>Attachment</th>
                    <th>Add</th>
                  </tr>
                </thead>
                <tbody id="testbugs-body">
                  <tr>
                    <td><textarea name="description1[]" class="form-control w-100" rows="1"></textarea></td>
                    <td><input type="file" class="form-control" name="attach1[]"></td>
                    <td><button type="button" class="btn btn-primary add-attachment">+</button></td>
                  </tr>
                </tbody>
              </table>
            </div>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" id="testreassign">
                <label for="coordinator">Select Tester</label>
                <select name="coordinator[]" id="coordinator" class="form-control select2" multiple>';
                $tester_id_query = mysqli_query($con, "SELECT tester_id FROM it_dev_task_test_assign WHERE task_id = $task_id AND flag = 1");
                $tester_ids = [];

                while ($tester_emp = mysqli_fetch_object($tester_id_query)) {
                    $tester_ids[] = $tester_emp->tester_id;
                }

                $exclude_ids = implode(',', array_map('intval', $tester_ids)); 

                $gstqry = "SELECT id, fullname FROM mstr_emp WHERE id NOT IN ($exclude_ids) ORDER BY fullname ASC";
                $fetchgstqry = mysqli_query($con, $gstqry);

                while ($getgstin = mysqli_fetch_object($fetchgstqry)) {
                    $output .= '<option value="' . htmlspecialchars($getgstin->id) . '">' . htmlspecialchars($getgstin->fullname) . '</option>';
                }

        $output .= '
                </select>
              </div>
              <h5 class="validdiv" id="validstr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-3">
                <input type="submit" name="testersbmt" id="testersbmt" class="btn btn-success float-right" value="Submit">
              </div>
            </form>';
    echo $output; ?>
<!-- For tester part--->
<script>
    $(document).ready(function() {
      
      $(document).on('click', '.add-attachment', function() {
        // Create a new table row
        const newRow = `
          <tr>
            <td><textarea name="description1[]" class="form-control w-100" rows="1"></textarea></td>
            <td><input type="file" class="form-control" name="attach1[]"></td>
            <td><button type="button" class="btn btn-danger remove-attachment">x</button></td>
          </tr>
        `;

        // Append the new row to the table body
        $('#testbugs-body').append(newRow);
      });

      // Event delegation for dynamically added "Remove" buttons
      $(document).on('click', '.remove-attachment', function() {
        // Remove the row containing the clicked "Remove" button
        $(this).closest('tr').remove();
      });
    });
</script>
<script>
   $(document).ready(function() {
    $("#testersbmt").click(function(e) {
        e.preventDefault(); 

        var formData = new FormData(); // Create a single FormData object at the beginning
        var isValid = true; // Flag for general validation

        // Gather all the necessary fields
        var clicked_id = $("#taskId").val();
        var testerstatus = $("#testerstatus").val();
        var coordinator = $("#coordinator").val();
        var description = $("#description").val();
        var assigned_by = $("#assigned_by").val();
        var message = description; // You already have this as the "description" value
        var start_from = $("#st_dt").val();

        formData.append('id', clicked_id);
        formData.append('testerstatus', testerstatus);
        formData.append('coordinator', coordinator);
        formData.append('description', description);
        formData.append('assigned_by', assigned_by);
        formData.append('message', message);
        formData.append('start_from', start_from);
        var files = $('#attach')[0].files;
            for (var i = 0; i < files.length; i++) {
                formData.append('attach[]', files[i]);
            }

        // Validation for message field
        if (!message) {
            $("#description").css("border", "2px solid #ec1313").focus();
            $('#messagestr').text("Enter your message!");
            $('.messagediv').show().delay(4000).fadeOut();
            isValid = false;
        } else {
            $("#description").css("border", "");
        }

        // Validation for start date
        if (!start_from) {
            $("#st_dt").css("border", "2px solid #ec1313").focus();
            $('.start_fromdiv').show().delay(1000).fadeOut();
            isValid = false;
        } else {
            $("#st_dt").css("border", "");
        }

        // Validation for tester status
        if (!testerstatus) {
            $("#testerstatus").css("border", "2px solid #ec1313").focus();
            $('#testerstatusstr').text("Select Any Action!");
            $('.testerstatusdiv').show().delay(4000).fadeOut();
            isValid = false;
        } else {
            $("#coordinatorstatus").css("border", ""); 
        }

        if (!isValid) {
            return; // Stop execution if validation fails
        }

        // Process for testerstatus 12 (Test Completion)
        if (testerstatus == 12) {
            var completedPoints = [];
            var passfailValues = [];
            var descriptionValues = [];

            $("#testcompletepoints tbody tr").each(function() {
                var completedPoint = $(this).find("input[name='completed_points[]']").val();
                var passFail = $(this).find("select[name='pass_fail[]']").val();
                var desc = $(this).find("textarea[name='desc1[]']").val();

                if (!completedPoint || !passFail || !desc) {
                    isValid = false;
                    $(this).find("input[name='completed_points[]']").addClass('error');
                    $(this).find("select[name='pass_fail[]']").addClass('error');
                    $(this).find("textarea[name='desc1[]']").addClass('error');
                }

                completedPoints.push(completedPoint);
                passfailValues.push(passFail);
                descriptionValues.push(desc);
            });

            if (!isValid) {
                alert('Please make sure all fields are filled correctly.');
                return; 
            }

            formData.append('completed_points', JSON.stringify(completedPoints)); 
            formData.append('pass_fail', JSON.stringify(passfailValues));  
            formData.append('desc1', JSON.stringify(descriptionValues));  
        }

        // Process for testerstatus 13 (Mandatory Points)
        if (testerstatus == 13) {
            var mandPoints = [];
            var passfailValues = [];
            var descriptionValues = [];

            $("#checkpoints tbody tr").each(function() {
                var mandPoint = $(this).find("input[name='mand_points[]']").val();
                var isChecked = $(this).find("input[name='porf[]']").is(":checked");
                var desc = $(this).find("textarea[name='description2[]']").val();

                if (isChecked) {
                    if (!mandPoint) {
                        isValid = false;
                        $('#validstr').text('Mandatory point is required for checked items.').show().delay(4000).fadeOut();
                        return false; // Exit early if validation fails
                    }
                    if (!desc) {
                        isValid = false;
                        $('#validstr').text('Description is required for the checked item: "' + mandPoint + '".').show().delay(4000).fadeOut();
                        return false; // Exit early if validation fails
                    }

                    mandPoints.push(mandPoint);
                    passfailValues.push("Checked");
                    descriptionValues.push(desc);
                }
            });

            if (!isValid) {
                return; // Stop if validation failed
            }

            formData.append('mand_points', JSON.stringify(mandPoints));
            formData.append('passfail', JSON.stringify(passfailValues));
            formData.append('description2', JSON.stringify(descriptionValues));

            // Loop through test bugs and append to formData
            $('#testbugs-body tr').each(function(index, row) {
                var bugDesc = $(row).find("textarea[name='description1[]']").val();
                var fileInput = $(row).find("input[name='attach1[]']")[0];
                var file = fileInput.files[0];

                if (!bugDesc) {
                    isValid = false;
                    $('#validstr').text('Testing issue details are required for each entry.').show().delay(4000).fadeOut();
                    return false; // Exit early if validation fails
                }

                formData.append('description1[]', bugDesc);

                if (file) {
                    formData.append('attach1[]', file);
                }
            });

            if (!isValid) {
                return; // Stop if validation failed
            }
        }

        // Process for testerstatus 14 (Coordinator Selection)
        if (testerstatus == 14) {
            var hasSelectedCoordinator = false;
            $('select[name="coordinator[]"] option:selected').each(function() {
                var value = $(this).val().trim();
                if (value) {
                    formData.append('coordinator[]', value);
                    hasSelectedCoordinator = true;
                }
            });

            if (!hasSelectedCoordinator) {
                alert('At least one coordinator must be selected.');
                return; 
            }
        }

        // Append point row IDs
        $("input[name='point_row_id[]']").each(function() {
            formData.append('point_row_id[]', $(this).val());
        });

        // Make the AJAX request
        $.ajax({
            url: "../../basic/it_development/task_module/task_function.php",
            data: formData,
            type: 'POST',
            processData: false, // Don't process data as form data
            contentType: false, // Don't set content type, let FormData handle it
            success: function(data) {
                alert('Data Submitted Successfully.');
                document.location.href = '../../basic/approvals/pendingapprovals.php';
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', status, error);
                alert('An error occurred while submitting the form.');
            }
        });
    });
});

     function initializeDatePicker(selector) {
       $(selector).datetimepicker({
           format: 'DD/MM/YYYY HH:mm:ss', 
           allowInputToggle: true,
           showClose: true,
           showClear: true,
           showTodayButton: true,
           icons: {
               time: 'fa-sharp fa-solid fa-alarm-clock',
               date: 'fa-duotone fa-calendar',
               up: 'fa fa-chevron-up',
               down: 'fa fa-chevron-down',
               previous: 'fa fa-chevron-left',
               next: 'fa fa-chevron-right',
               today: 'fa fa-calendar-check',
               clear: 'fa fa-trash',
               close: 'fa fa-close'
           }
       });
    }
    initializeDatePicker('#st_dt');

    function change_action(val) {
    var action = val;
    if (action == 12) {
        $('#testperson').css('display', 'block');
        $('#testcompletepoints').css('display', 'block');
        $('#checkpoints').css('display', 'none');
        $('#testbugs').css('display', 'none');
        $('#testreassign').css('display', 'none');
    }else if(action == 13){
        $('#testperson').css('display', 'none');
        $('#testcompletepoints').css('display', 'none');
        $('#checkpoints').css('display', 'block');
        $('#testbugs').css('display', 'block');
        $('#testreassign').css('display', 'none');
    }else if(action == 14){
        $('#testperson').css('display', 'none');
        $('#testcompletepoints').css('display', 'none');
        $('#checkpoints').css('display', 'none');
        $('#testbugs').css('display', 'none');
        $('#testreassign').css('display', 'block');
    }else{
        $('#testperson').css('display', 'none');
        $('#testcompletepoints').css('display', 'none');
        $('#checkpoints').css('display', 'none');
        $('#testbugs').css('display', 'none');
        $('#testreassign').css('display', 'none');
    }
}
$(function($) {
    $('#testcompletepoints').on('scroll', function() {
      
        if($(this).scrollTop() +          
                       $(this).innerHeight() 
                   >=  $(this)[0].scrollHeight)
         {
             //alert('bottom reached ...');
             //add your ajax for load more..
         }
     })
  }
);
$(function($) {
    $('#checkpoints').on('scroll', function() {
      
        if($(this).scrollTop() +          
                       $(this).innerHeight() 
                   >=  $(this)[0].scrollHeight)
         {
             //alert('bottom reached ...');
             //add your ajax for load more..
         }
     })
  }
);
</script>
<style>
    table, th, td {
        border: 1px solid black;
        border-collapse: collapse;
        text-align: center; /* Centers text horizontally */
        vertical-align: middle; /* Centers text vertically */
    }
    #testperson{
    display: none;
    }
    #checkpoints{
        display: none;
    }
    #testbugs{
        display: none;
    }
    #testreassign{
        display: none;
    }
    #testcompletepoints{
        display: none;
    }
    #testcompletepoints{width:600px;height:300px;overflow:auto;overflow-x: hidden;}
    #checkpoints{width:600px;height:300px;overflow:auto;overflow-x: hidden;}
</style>
<?php 
}
?>
<!-- For select--->
<script type="text/javascript">
$(document).ready(function() {
$(".select2").select2();
});
</script>
