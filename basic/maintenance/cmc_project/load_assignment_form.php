<?php
require_once('../../auth.php');
require_once('../../config.php');

$row_id = $_POST['row_id'];
$habitat = mysqli_real_escape_string($con, $_POST['habitat']);
$prj_id = $_POST['prj_id'];
$subprj_id = $_POST['subprj_id'];
$dist_id = $_POST['dist_id'];
$blk_id = $_POST['blk_id'];
$gp_id = $_POST['gp_id'];
$vlg_id = $_POST['vlg_id'];

// Check existing testing assignment
$test_query = mysqli_query($con, "SELECT * FROM main_test 
    WHERE project_id = '$prj_id' AND subp_id = '$subprj_id' 
    AND habitat = '$habitat' AND status='1'");
$has_test = mysqli_num_rows($test_query) > 0;
$test_data = $has_test ? mysqli_fetch_object($test_query) : null;

// Check existing backwash assignment
$backwash_query = mysqli_query($con, "SELECT * FROM main_backwash 
    WHERE project_id = '$prj_id' AND subp_id = '$subprj_id' 
    AND habitat = '$habitat' AND status='1'");
$has_backwash = mysqli_num_rows($backwash_query) > 0;
$backwash_data = $has_backwash ? mysqli_fetch_object($backwash_query) : null;

// Get employee list
$emp_query = mysqli_query($con, "SELECT id, fullname FROM mstr_emp WHERE status='1' ORDER BY fullname");
?>

<div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title">Assignment - <?php echo $habitat; ?></h4>
        </div>
        <div class="modal-body">
            <!-- Nav tabs -->
            <ul class="nav nav-tabs" role="tablist">
                <li class="active">
                    <a href="#testing_tab_<?php echo $row_id; ?>" data-toggle="tab">Testing Assignment</a>
                </li>
                <li>
                    <a href="#backwash_tab_<?php echo $row_id; ?>" data-toggle="tab">Backwash Assignment</a>
                </li>
            </ul>

            <!-- Tab panes -->
            <div class="tab-content" style="margin-top: 15px;">
                <!-- Testing Assignment Tab -->
                <div class="tab-pane fade in active" id="testing_tab_<?php echo $row_id; ?>">
                    <form name="testing" method="POST" action="process_assignment.php" id="testingForm_<?php echo $row_id; ?>">
                        <input type="hidden" name="h1" value="<?php echo $habitat; ?>">
                        <input type="hidden" name="p_id" value="<?php echo $prj_id; ?>">
                        <input type="hidden" name="s_id" value="<?php echo $subprj_id; ?>">
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Type Of Project <span class="text-danger">*</span></label>
                                    <select name="type_project" id="type_project_<?php echo $row_id; ?>" class="form-control" 
                                        <?php echo $has_test ? 'disabled' : ''; ?>>
                                        <?php if($has_test): ?>
                                            <option value="<?php echo $test_data->project_type; ?>">
                                                <?php echo $test_data->project_type; ?>
                                            </option>
                                        <?php else: ?>
                                            <option value="">--SELECT--</option>
                                            <option value="WTP">WTP</option>
                                            <option value="STP">STP</option>
                                            <option value="Medical">Medical</option>
                                            <option value="Power Plant">Power Plant</option>
                                            <option value="Street Light">Street Light</option>
                                        <?php endif; ?>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Periodically Testing Required <span class="text-danger">*</span></label>
                                    <select name="periodically_test" id="periodically_test_<?php echo $row_id; ?>" class="form-control" 
                                        <?php echo $has_test ? 'disabled' : ''; ?>>
                                        <?php if($has_test): ?>
                                            <option value="<?php echo $test_data->req_testing; ?>">
                                                <?php echo $test_data->req_testing; ?>
                                            </option>
                                        <?php else: ?>
                                            <option value="">--SELECT--</option>
                                            <option value="Yes">YES</option>
                                            <option value="No">No</option>
                                        <?php endif; ?>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Person Assigned <span class="text-danger">*</span></label>
                                    <select name="person_assigned" id="person_assigned_<?php echo $row_id; ?>" class="form-control">
                                        <?php if($has_test): ?>
                                            <?php
                                            $emp = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '{$test_data->assign_person}'");
                                            $emp_obj = mysqli_fetch_object($emp);
                                            ?>
                                            <option value="<?php echo $test_data->assign_person; ?>">
                                                <?php echo $emp_obj->fullname; ?>
                                            </option>
                                        <?php else: ?>
                                            <option value="">--SELECT--</option>
                                        <?php endif; ?>
                                        <?php 
                                        mysqli_data_seek($emp_query, 0);
                                        while($emp_row = mysqli_fetch_object($emp_query)): 
                                        ?>
                                            <option value="<?php echo $emp_row->id; ?>">
                                                <?php echo $emp_row->fullname; ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Mode <span class="text-danger">*</span></label>
                                    <select name="mode" id="mode_test_<?php echo $row_id; ?>" class="form-control" 
                                        <?php echo $has_test ? 'disabled' : ''; ?>>
                                        <?php if($has_test): ?>
                                            <option value="<?php echo $test_data->mode; ?>">
                                                <?php echo $test_data->mode; ?>
                                            </option>
                                        <?php else: ?>
                                            <option value="">--SELECT--</option>
                                            <option value="Weekly">Weekly</option>
                                            <option value="Monthly">Monthly</option>
                                            <option value="Quaterly">Quaterly</option>
                                            <option value="Half Yearly">Half Yearly</option>
                                            <option value="Yearly">Yearly</option>
                                        <?php endif; ?>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Day <span class="text-danger">*</span></label>
                                    <input type="date" name="1st_month" id="1st_month_<?php echo $row_id; ?>" class="form-control" 
                                        value="<?php echo $has_test ? $test_data->initial_month : ''; ?>" 
                                        <?php echo $has_test ? 'readonly' : ''; ?>>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12 text-right">
                                <?php if($has_test): ?>
                                    <button type="submit" name="testupdate" class="btn btn-success">UPDATE</button>
                                <?php else: ?>
                                    <button type="submit" name="testsbmt" id="testsbmt_<?php echo $row_id; ?>" class="btn btn-success">SUBMIT</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Backwash Assignment Tab -->
                <div class="tab-pane fade" id="backwash_tab_<?php echo $row_id; ?>">
                    <form name="back_wash" method="POST" action="process_assignment.php" id="backwashForm_<?php echo $row_id; ?>">
                        <input type="hidden" name="h1" value="<?php echo $habitat; ?>">
                        <input type="hidden" name="p_id" value="<?php echo $prj_id; ?>">
                        <input type="hidden" name="s_id" value="<?php echo $subprj_id; ?>">
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Periodically Maintenance Required <span class="text-danger">*</span></label>
                                    <select name="main_periodic" id="main_periodic_<?php echo $row_id; ?>" class="form-control" 
                                        <?php echo $has_backwash ? 'disabled' : ''; ?>>
                                        <?php if($has_backwash): ?>
                                            <option value="<?php echo $backwash_data->req_testing; ?>">
                                                <?php echo $backwash_data->req_testing; ?>
                                            </option>
                                        <?php else: ?>
                                            <option value="">--SELECT--</option>
                                            <option value="yes">YES</option>
                                            <option value="no">No</option>
                                        <?php endif; ?>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Assigned Operator <span class="text-danger">*</span></label>
                                    <select name="person_operating" id="person_operating_<?php echo $row_id; ?>" class="form-control">
                                        <?php if($has_backwash): ?>
                                            <?php
                                            $emp = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '{$backwash_data->assign_person}'");
                                            $emp_obj = mysqli_fetch_object($emp);
                                            ?>
                                            <option value="<?php echo $backwash_data->assign_person; ?>">
                                                <?php echo $emp_obj->fullname; ?>
                                            </option>
                                        <?php else: ?>
                                            <option value="">--SELECT--</option>
                                        <?php endif; ?>
                                        <?php
                                        mysqli_data_seek($emp_query, 0);
                                        while($emp_row = mysqli_fetch_object($emp_query)):
                                        ?>
                                            <option value="<?php echo $emp_row->id; ?>">
                                                <?php echo $emp_row->fullname; ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Mode <span class="text-danger">*</span></label>
                                    <select name="mode_back_wash" id="mode_back_wash_<?php echo $row_id; ?>" class="form-control" 
                                        <?php echo $has_backwash ? 'disabled' : ''; ?>>
                                        <?php if($has_backwash): ?>
                                            <option value="<?php echo $backwash_data->mode; ?>">
                                                <?php echo $backwash_data->mode; ?>
                                            </option>
                                        <?php else: ?>
                                            <option value="">--SELECT--</option>
                                            <option value="Daily">Daily</option>
                                            <option value="Weekly">Weekly</option>
                                            <option value="Monthly">Monthly</option>
                                            <option value="Quaterly">Quaterly</option>
                                            <option value="Half Yearly">Half Yearly</option>
                                            <option value="Yearly">Yearly</option>
                                        <?php endif; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Day <span class="text-danger">*</span></label>
                                    <input type="date" name="weekday" id="weekday_<?php echo $row_id; ?>" class="form-control" 
                                        value="<?php echo $has_backwash ? $backwash_data->weekday : ''; ?>" 
                                        <?php echo $has_backwash ? 'readonly' : ''; ?>>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12 text-right">
                                <?php if($has_backwash): ?>
                                    <button type="submit" name="washupdate" class="btn btn-success">UPDATE</button>
                                <?php else: ?>
                                    <button type="submit" name="washsbmt" id="washsbmt_<?php echo $row_id; ?>" class="btn btn-success">SUBMIT</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    var rowId = '<?php echo $row_id; ?>';
    
    // ==================== TESTING FORM VALIDATION ====================
    $('#testingForm_' + rowId).on('submit', function(e) {
        var projectType = $('#type_project_' + rowId).val();
        var testPeriodically = $('#periodically_test_' + rowId).val();
        var assignedPerson = $('#person_assigned_' + rowId).val();
        var mode = $('#mode_test_' + rowId).val();
        var initialMonth = $('#1st_month_' + rowId).val();
        
        // Reset all borders
        $('#type_project_' + rowId + ', #periodically_test_' + rowId + ', #person_assigned_' + rowId + ', #mode_test_' + rowId + ', #1st_month_' + rowId).css("border", "1px solid #D3D3D3");
        
        if(!projectType || projectType == '' || projectType == '0') {
            e.preventDefault();
            $('#type_project_' + rowId).css("border", "2px solid #ec1313");
            alert("Please provide project type");
            $('#type_project_' + rowId).focus();
            return false;
        }
        
        if(!testPeriodically || testPeriodically == '' || testPeriodically == '0') {
            e.preventDefault();
            $('#periodically_test_' + rowId).css("border", "2px solid #ec1313");
            alert("Please provide testing required");
            $('#periodically_test_' + rowId).focus();
            return false;
        }
        
        if(!assignedPerson || assignedPerson == '' || assignedPerson == '0') {
            e.preventDefault();
            $('#person_assigned_' + rowId).css("border", "2px solid #ec1313");
            alert("Provide person name");
            $('#person_assigned_' + rowId).focus();
            return false;
        }
        
        if(!mode || mode == '' || mode == '0') {
            e.preventDefault();
            $('#mode_test_' + rowId).css("border", "2px solid #ec1313");
            alert("Provide mode");
            $('#mode_test_' + rowId).focus();
            return false;
        }
        
        if(!initialMonth || initialMonth == '') {
            e.preventDefault();
            $('#1st_month_' + rowId).css("border", "2px solid #ec1313");
            alert("Select date");
            $('#1st_month_' + rowId).focus();
            return false;
        }
        
        return true;
    });

    // ==================== BACKWASH FORM VALIDATION ====================
    $('#backwashForm_' + rowId).on('submit', function(e) {
        var testPeriodically = $('#main_periodic_' + rowId).val();
        var assignedPerson = $('#person_operating_' + rowId).val();
        var mode = $('#mode_back_wash_' + rowId).val();
        var weekday = $('#weekday_' + rowId).val();
        
        // Reset all borders
        $('#main_periodic_' + rowId + ', #person_operating_' + rowId + ', #mode_back_wash_' + rowId + ', #weekday_' + rowId).css("border", "1px solid #D3D3D3");
        
        if(!testPeriodically || testPeriodically == '' || testPeriodically == '0') {
            e.preventDefault();
            $('#main_periodic_' + rowId).css("border", "2px solid #ec1313");
            alert("Please provide maintenance required");
            $('#main_periodic_' + rowId).focus();
            return false;
        }
        
        if(!assignedPerson || assignedPerson == '' || assignedPerson == '0') {
            e.preventDefault();
            $('#person_operating_' + rowId).css("border", "2px solid #ec1313");
            alert("Provide operator name");
            $('#person_operating_' + rowId).focus();
            return false;
        }
        
        if(!mode || mode == '' || mode == '0') {
            e.preventDefault();
            $('#mode_back_wash_' + rowId).css("border", "2px solid #ec1313");
            alert("Provide mode");
            $('#mode_back_wash_' + rowId).focus();
            return false;
        }
        
        if(!weekday || weekday == '') {
            e.preventDefault();
            $('#weekday_' + rowId).css("border", "2px solid #ec1313");
            alert("Select date");
            $('#weekday_' + rowId).focus();
            return false;
        }
        
        return true;
    });
});
</script>
<?php
mysqli_close($con);
?>