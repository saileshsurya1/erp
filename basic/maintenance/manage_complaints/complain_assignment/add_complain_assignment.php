<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php');
include_once('../../../approvalmatrixfunction.php');
require_once('../../../new_header.php');
error_reporting(E_ALL);
ini_set('display_errors', 1);
$menulink_url = 'maintenance/manage_complaints/complain_assignment/approval_assignment.php';
$menuid = getMenuById($con, $menulink_url);
$created_by = $_SESSION['ERP_SESS_ID'];
$deptid     = getdeptid($con, $created_by);
$ip_address = $_SERVER['REMOTE_ADDR'];
$created_on = date('Y-m-d H:i:s');
$approve_datess = date('d-m-Y');
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_GET['id'])) {
    $project_name = mysqli_real_escape_string($con, $_POST['project_name']);
    $sub_prjname  = mysqli_real_escape_string($con, $_POST['sp_name']);
    $assign_to    = mysqli_real_escape_string($con, $_POST['assign_to']);
    $message      = mysqli_real_escape_string($con, $_POST['message']);
    $org_id       = mysqli_real_escape_string($con, $_POST['org_id']);
    if (empty($org_id)) {
        $org_q = mysqli_query($con, "SELECT ptype_org FROM prj_project WHERE id='$project_name'");
        $org_r = mysqli_fetch_object($org_q);
        $org_id = $org_r->ptype_org ?? 0;
    }
    $approve_status = 0;
    $apprv_stage    = 0;
    $remarkss       = 'Request Raised';
    $insert_qry = mysqli_query($con, "
        INSERT INTO main_comp_assignment
        (prj_id, subprj_id, assign_to, message, orgnn_id, created_on, status, created_by, apprv_stage)
        VALUES
        ('$project_name','$sub_prjname','$assign_to','$message','$org_id','$created_on','0','$created_by','$apprv_stage')
    ");
    if (!$insert_qry) {
        die("INSERT ERROR: " . mysqli_error($con));
    }
    $last_id = mysqli_insert_id($con);
    mysqli_query($con, "
        INSERT INTO main_comp_assignment_history
        (assign_id, approve_by, approve_date, status, remark, apvl_stage, ip_address,dtlmsg)
        VALUES
        ('$last_id','$created_by','$created_on','$approve_status','$remarkss','$apprv_stage','$ip_address','$message')
    ");
    echo "
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <script>
        Swal.fire({
            icon:'success',
            title:'Success',
            text:'CMC Complaint Assignment Request Submitted Successfully'
        }).then(()=> {
            window.location.href='user_assignment.php';
        });
    </script>";
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['id'])) {
    $comp_id = intval($_GET['id']);
    $project_name = mysqli_real_escape_string($con, $_POST['project_name']);
    $sub_prjname  = mysqli_real_escape_string($con, $_POST['sp_name']);
    $assign_to    = mysqli_real_escape_string($con, $_POST['assign_to']);
    $message      = mysqli_real_escape_string($con, $_POST['message']);
    $org_id       = mysqli_real_escape_string($con, $_POST['org_id']);
    if (empty($org_id)) {
        $org_q = mysqli_query($con, "SELECT ptype_org FROM prj_project WHERE id='$project_name'");
        $org_r = mysqli_fetch_object($org_q);
        $org_id = $org_r->ptype_org ?? 0;
    }
    $apprv_stage = 0;
    $remarkss   = 'Updated and Request Raised';
    $update_qry = mysqli_query($con, "
        UPDATE main_comp_assignment SET
        prj_id='$project_name',
        subprj_id='$sub_prjname',
        assign_to='$assign_to',
        message='$message',
        orgnn_id='$org_id',
        created_by='$created_by',
        created_on='$created_on',
        apprv_stage='$apprv_stage'
        WHERE id='$comp_id'
    ");
    if (!$update_qry) {
        die("UPDATE ERROR: " . mysqli_error($con));
    }
    mysqli_query($con, "
        INSERT INTO main_comp_assignment_history
        (assign_id, approve_by, approve_date, status, remark, apvl_stage, ip_address,dtlmsg)
        VALUES
        ('$comp_id','$created_by','$created_on','0','$remarkss','$apprv_stage','$ip_address','$message')
    ");
    echo "
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <script>
        Swal.fire({
            icon:'success',
            title:'Updated',
            text:'CMC Complaint Assignment Updated Successfully'
        }).then(()=> {
            window.location.href='user_assignment.php';
        });
    </script>";
    exit;
}
?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
.select2-container--default .select2-selection--single {
    height: 38px !important;
    padding: 6px 12px;
    border: 1px solid #ccc;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 26px !important;
    color: #555;
}
.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 36px !important;
}
</style>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 text-center">
                    <?php if(isset($_GET['id'])) { 
                        echo "Update CMC Complaint Assignment Request"; 
                    } else { 
                        echo "Add CMC Complaint Assignment Request"; 
                    } ?>
                    <span class="pull-right list_icon">
                        <a href="#" onclick="javascript:location.href=document.referrer; return false;">
                            <i class="fa-solid fa-square-left fa-2xl"></i>
                        </a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <form name="form" method="post" class="forms-sample">
                <?php if(!isset($_GET['id'])) { ?>
                <div class="col-lg-12">
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="project_name">Project Name <span style="color:red;">*</span></label>
                            <?php
                            $mat = "SELECT * FROM `prj_project` WHERE `status`= '1' ORDER BY `pname` ASC";
                            $ftchmat = mysqli_query($con, $mat); 
                            ?>
                            <select name="project_name" id="project_name" class="form-control">
                                <option value="">Select Project</option>
                                <?php while($rowm = mysqli_fetch_object($ftchmat)) { ?>
                                    <option value="<?php echo $rowm->id; ?>" data-org="<?php echo $rowm->ptype_org; ?>"><?php echo $rowm->pname; ?></option>
                                <?php } ?>
                            </select>
                            <input type="hidden" name="org_id" id="org_id" value="">
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="sp_name">Sub Project Name <span style="color:red;">*</span></label>
                            <select name="sp_name" id="sp_name" class="form-control">
                                <option value="">Select Subproject</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="assign_to">Assign To (Employee) <span style="color:red;">*</span></label>
                            <?php  
                          $mat = " SELECT 
                                        y.id,
                                        CONCAT(
                                            y.fullname,
                                            ' (',
                                            x.position,
                                            ', ',
                                            d.dept_name,
                                            ', ',
                                            x.employee_id,
                                            ' - ',
                                            CASE 
                                                WHEN y.status = '1' THEN 'Active Employee'
                                                WHEN y.status = '0' THEN 'Resigned Employee'
                                            END,
                                            ')'
                                        ) AS display_name
                                    FROM hr_employee_service_register x
                                    JOIN mstr_emp y ON x.emp_name = y.id
                                    JOIN hr_location z ON z.id = x.location_id
                                    JOIN hr_department d ON x.department_id = d.id
                                    WHERE x.ref_id = 0
                                      AND y.status IN ('0','1')
                                      AND x.department_id = 7
                                      AND z.loc_type = 'project'
                                    
                                    UNION
                                    
                                    SELECT 
                                        y.id,
                                        CONCAT(
                                            y.fullname,
                                            ' (',
                                            x.position,
                                            ', ',
                                            d.dept_name,
                                            ', ',
                                            x.employee_id,
                                            ' - ',
                                            CASE 
                                                WHEN y.status = '1' THEN 'Active Employee'
                                                WHEN y.status = '0' THEN 'Resigned Employee'
                                            END,
                                            ')'
                                        ) AS display_name
                                    FROM hr_employee_service_register x
                                    JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id
                                    JOIN hr_location z ON z.id = x.location_id
                                    JOIN hr_department d ON x.department_id = d.id
                                    WHERE x.ref_id <> 0
                                      AND y.status IN ('0','1')
                                      AND x.department_id = 7
                                      AND z.loc_type = 'project'
                                    
                                    ORDER BY display_name
                                    ";
                            $ftchmat = mysqli_query($con, $mat); 
                            ?>
                            <select name="assign_to" id="assign_to" class="form-control">
                                <option value="">Select Employee</option>
                                <?php while ($rowm = mysqli_fetch_object($ftchmat)) { ?>
                                    <option value="<?php echo $rowm->id; ?>">
                                        <?php echo $rowm->display_name; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="col-lg-12">
                        <div class="form-group">
                            <label for="message">Message / Instructions <span style="color:red;">*</span></label>
                            <textarea name="message" id="message" class="form-control" rows="4" placeholder="Enter any message or instructions for the assignment" style="resize: vertical;"></textarea>
                        </div>
                    </div>
                </div>
                <?php } else { ?>
                <div class="col-lg-12">
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="project_name">Project Name <span style="color:red;">*</span></label>
                            <?php
                            $ed_id = $_GET['id'];
                            $prjqry = mysqli_query($con, "SELECT x.*, y.* FROM `main_comp_assignment` x, `prj_project` y 
                                WHERE x.`id` = $ed_id AND x.`prj_id` = y.`id`");
                            $ftchprj = mysqli_fetch_object($prjqry);
                            $pid = $ftchprj->prj_id;
                            $current_org = $ftchprj->ptype_org;
                            ?>
                            <select name="project_name" id="project_name" class="form-control" required>
                                <option value="<?php echo $ftchprj->prj_id; ?>" data-org="<?php echo $ftchprj->ptype_org; ?>"><?php echo $ftchprj->pname; ?></option>
                                <?php
                                $all_prj = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `status`='1' AND id != '$pid' ORDER BY `pname` ASC");
                                while($row = mysqli_fetch_object($all_prj)) {
                                    echo "<option value='".$row->id."' data-org='".$row->ptype_org."'>".$row->pname."</option>";
                                }
                                ?>
                            </select>
                            <input type="hidden" name="org_id" id="org_id" value="<?php echo $current_org; ?>">
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="sp_name">Sub Project Name <span style="color:red;">*</span></label>
                            <?php 
                            $subqry = mysqli_query($con, "SELECT x.*, z.* FROM `main_comp_assignment` x, `prj_subproject` z 
                                WHERE x.`id` = $ed_id AND x.`subprj_id` = z.`id`");
                            $ftchsb = mysqli_fetch_object($subqry);
                            $spide = $ftchsb->subprj_id;
                            ?>
                            <select name="sp_name" id="sp_name" class="form-control" required>
                                <option value="<?php echo $ftchsb->subprj_id; ?>"><?php echo $ftchsb->spname; ?></option>
                                <?php
                                $sql = "SELECT * FROM `prj_subproject` WHERE `pid` = $pid AND id != '$spide' ORDER BY `spname` ASC";
                                $res = mysqli_query($con, $sql);
                                while($row = mysqli_fetch_object($res)) {
                                    echo "<option value='".$row->id."'>".$row->spname."</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="assign_to">Assign To (Employee) <span style="color:red;">*</span></label>
                            <?php
                            $empqry = mysqli_query($con, "SELECT x.*, y.* FROM `main_comp_assignment` x, `mstr_emp` y 
                                WHERE x.`id` = $ed_id AND x.`assign_to` = y.`id`");
                            $ftchemp = mysqli_fetch_object($empqry);
                            $emp_id = $ftchemp->assign_to;
                            ?>
                            <select name="assign_to" id="assign_to" class="form-control" required>
                                <option value="<?php echo $ftchemp->assign_to; ?>"><?php echo $ftchemp->fullname; ?></option>
                                <?php
                                $all_emp = mysqli_query($con, "SELECT y.id, y.fullname
                                    FROM hr_employee_service_register x
                                    JOIN mstr_emp y ON x.emp_name = y.id
                                    JOIN hr_location z ON z.id = x.location_id
                                    WHERE x.ref_id = 0 AND y.status = '1' AND x.department_id = 7 AND y.id != '$emp_id' AND z.loc_type = 'project'
                                    UNION
                                    SELECT y.id, y.fullname
                                    FROM hr_employee_service_register x
                                    JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id
                                    JOIN hr_location z ON z.id = x.location_id
                                    WHERE x.ref_id <> 0 AND y.status = '1' AND x.department_id = 7 AND y.id != '$emp_id' AND z.loc_type = 'project'
                                    ORDER BY fullname");
                                while($row = mysqli_fetch_object($all_emp)) {
                                    echo "<option value='".$row->id."'>".$row->fullname."</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="col-lg-12">
                        <div class="form-group">
                            <label for="message">Message / Instructions</label>
                            <?php
                            $msg_qry = mysqli_query($con, "SELECT `message` FROM `main_comp_assignment` WHERE `id` = $ed_id");
                            $msg_data = mysqli_fetch_object($msg_qry);
                            $existing_message = $msg_data->message;
                            ?>
                            <textarea name="message" id="message" class="form-control" rows="4" placeholder="Enter any message or instructions for the assignment" style="resize: vertical;"><?php echo $existing_message; ?></textarea>
                        </div>
                    </div>
                </div>
                <?php } ?>
                <div class="col-lg-12"><br>
                    <input type="submit" 
                        name="<?php if(isset($_GET['id'])) { echo "upratesbmt"; } else { echo "ratesbmt"; } ?>" 
                        id="<?php if(isset($_GET['id'])) { echo "upratesbmt"; } else { echo "ratesbmt"; } ?>"
                        value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "SUBMIT"; } ?>" 
                        class="btn btn-success mr-2" style="float:right;">
                </div>
            </form>
        </div>
    </section>
</div>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    var formSubmitting = false; // Flag to prevent multiple submissions
    setTimeout(function() {
        $('#project_name').select2({
            placeholder: 'Select Project',
            allowClear: true
        });
        $('#sp_name').select2({
            placeholder: 'Select Subproject',
            allowClear: true
        });
        $('#assign_to').select2({
            placeholder: 'Select Employee',
            allowClear: true
        });
    }, 500);
    $(document).on('change', '#project_name', function() {
        var p_id = $(this).val();
        var org_id = $(this).find(':selected').data('org');
        $('#org_id').val(org_id);
        if(p_id) {
            $.ajax({
                url: "get_subprojects.php",
                method: "POST",
                data: { prid: p_id },
                success: function(data) {
                    $('#sp_name').html(data).trigger('change');
                }
            });
        } else {
            $('#sp_name').html('<option value="">Select Subproject</option>').trigger('change');
            $('#org_id').val('');
        }
    });
  <?php if(isset($_GET['id'])) { ?>
    $('#org_id').val($('#project_name').find(':selected').data('org'));
    <?php } ?>
    function checkDuplicateAssignment(projectId, subprojectId, employeeId, callback) {
        var currentId = <?php echo isset($_GET['id']) ? $_GET['id'] : 0; ?>;
        if(!projectId || !subprojectId || !employeeId) {
            callback(false);
            return;
        }
        $.ajax({
            url: "check_duplicate_assignment.php",
            method: "POST",
            data: {
                project_id: projectId,
                subproject_id: subprojectId,
                employee_id: employeeId,
                current_id: currentId
            },
            dataType: 'json',
            success: function(response) {
                callback(response.exists);
            },
            error: function() {
                callback(false);
            }
        });
    }
    $('form[name="form"]').on('submit', function(e) {
        if(formSubmitting) {
            return true;
        }
        e.preventDefault(); // Prevent default form submission
        var isValid = true;
        var errorMessage = '';
        var projectName = $('#project_name').val();
        if(!projectName || projectName === '') {
            isValid = false;
            errorMessage = 'Please select a Project Name';
            $('#project_name').next('.select2-container').find('.select2-selection').css('border', '2px solid #ec1313');
        } else {
            $('#project_name').next('.select2-container').find('.select2-selection').css('border', '1px solid #ccc');
        }
        var subProjectName = $('#sp_name').val();
        if(!subProjectName || subProjectName === '') {
            isValid = false;
            if(errorMessage === '') errorMessage = 'Please select a Sub Project Name';
            $('#sp_name').next('.select2-container').find('.select2-selection').css('border', '2px solid #ec1313');
        } else {
            $('#sp_name').next('.select2-container').find('.select2-selection').css('border', '1px solid #ccc');
        }
        var assignTo = $('#assign_to').val();
        if(!assignTo || assignTo === '') {
            isValid = false;
            if(errorMessage === '') errorMessage = 'Please select an Employee to assign';
            $('#assign_to').next('.select2-container').find('.select2-selection').css('border', '2px solid #ec1313');
        } else {
            $('#assign_to').next('.select2-container').find('.select2-selection').css('border', '1px solid #ccc');
        }
        var message = $('#message').val().trim();
        if(!message || message === '') {
            isValid = false;
            if(errorMessage === '') errorMessage = 'Please enter a message or instructions';
            $('#message').css('border', '2px solid #ec1313');
        } else {
            $('#message').css('border', '1px solid #ccc');
        }
        if(!isValid) {
            Swal.fire({
                icon: 'error',
                title: 'Validation Error',
                text: errorMessage,
                confirmButtonColor: '#d33',
                confirmButtonText: 'OK'
            });
            return false;
        }
      var formElement = this;
        checkDuplicateAssignment(projectName, subProjectName, assignTo, function(isDuplicate) {
            if (isDuplicate) {

    $('#assign_to')
        .next('.select2-container')
        .find('.select2-selection')
        .css('border', '2px solid #d33');
    if ($('#duplicate-warning').length === 0) {
        $('#assign_to').parent().append(
            '<small id="duplicate-warning" style="color:#d33; display:block; margin-top:5px;">' +
            '<i class="fa fa-times-circle"></i> This employee is already assigned to this Project and Sub Project.' +
            '</small>'
        );
    }
    Swal.fire({
        icon: 'error',
        title: 'Duplicate Assignment',
        text: 'This employee is already assigned. Please select a different employee.',
        confirmButtonColor: '#d33'
    });

    return;
}else {
                Swal.fire({
                    title: 'Confirm Submission',
                    text: '<?php if(isset($_GET["id"])) { echo "Are you sure you want to update this CMC Complaint Assignment?"; } else { echo "Are you sure you want to submit this CMC Complaint Assignment?"; } ?>',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#449d44',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, <?php if(isset($_GET["id"])) { echo "Update"; } else { echo "Submit"; } ?>',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Show loading state
                        Swal.fire({
                            title: 'Processing...',
                            text: 'Please wait while we process your request',
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });
                        formSubmitting = true;
                        formElement.submit();
                    }
                });
            }
        });
        return false;
    });
    $('#assign_to').on('change', function () {
    $('#duplicate-warning').remove();
    $(this)
        .next('.select2-container')
        .find('.select2-selection')
        .css('border', '1px solid #ccc');
});
    function realtimeDuplicateCheck() {
        var projectName = $('#project_name').val();
        var subProjectName = $('#sp_name').val();
        var assignTo = $('#assign_to').val();
        if(projectName && subProjectName && assignTo) {
            checkDuplicateAssignment(projectName, subProjectName, assignTo, function(isDuplicate) {
                if(isDuplicate) {
                    $('#assign_to').next('.select2-container').find('.select2-selection').css('border', '2px solid #ff9800');
                    if($('#duplicate-warning').length === 0) {
                        $('#assign_to').parent().append('<small id="duplicate-warning" style="color: #ff9800; display: block; margin-top: 5px;"><i class="fa fa-exclamation-triangle"></i> This employee is already assigned to this project and subproject</small>');
                    }
                } else {
                    $('#duplicate-warning').remove();
                    if($('#assign_to').val()) {
                        $('#assign_to').next('.select2-container').find('.select2-selection').css('border', '1px solid #449d44');
                    }
                }
            });
        }
    }
    $('#project_name, #sp_name, #assign_to').on('change', function() {
        realtimeDuplicateCheck();
    });
    $('#project_name').on('change', function() {
        if($(this).val()) {
            $(this).next('.select2-container').find('.select2-selection').css('border', '1px solid #449d44');
        }
    });
    $('#sp_name').on('change', function() {
        if($(this).val()) {
            $(this).next('.select2-container').find('.select2-selection').css('border', '1px solid #449d44');
        }
    });
    $('#assign_to').on('change', function() {
        if($(this).val()) {
            $(this).next('.select2-container').find('.select2-selection').css('border', '1px solid #449d44');
        }
    });
    $('#message').on('input', function() {
        if($(this).val().trim()) {
            $(this).css('border', '1px solid #449d44');
        }
    });
});
</script>

<?php require_once('../../../new_footer.php'); ?>