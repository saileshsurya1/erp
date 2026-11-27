<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php'); //-  for header 
include_once('../../../approvalmatrixfunction.php'); // dynamic approval
include_once "../../erp_reports/all_activity/function.php";
?>
<title> Add CMC Materials User List Details</title>

<?php
$sessionId = $_SESSION['ERP_SESS_ID'];
$ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
session_start(); // Start the session
if (isset($_POST['submit'])) {
    // echo '<pre>'; print_r($_POST); exit;
    $prj = $_POST['p_id'];
    $subprj = $_POST['sub_id'];
    $material = $_POST['material_name'];
    $createdBy = $sessionId;
    $createdOn = date('Y-m-d H:i:s');

    $insertQuery = "INSERT INTO main_material_add (project_id,subproject_id,material, created_by,created_on)
    VALUES ('$prj','$subprj','$material','$createdBy','$createdOn')"; 
    $result = mysqli_query($con,$insertQuery);
    // echo $insertQuery; exit;
    $last_insert = mysqli_insert_id($con);
     $module ="Maintenance";
    $sub_module = "Add CMC Material"; 
    $sts_dtls = "Raised"; // put action status details
    $module_dtls = "maintenance/cmc_panel/cmc_material_new.php?id=" . $last_insert;
    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionId);

    if ($result) {
        echo "<script>
            alert('Data inserted successfully');
            window.location.href = 'cmc_material_new.php';
            </script>";
            // exit();
    } else {
        echo " Error inserting record: " . mysqli_error($con);

    }
    
}
?>
<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <!-- <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success my-1 p-1 text-center"> Add CMC Material New Request List </h4>
                <span class="pull-right">
                   <a href="javascript:history.back();"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                </span>
            </div>
        </div> -->
        <div class="row">
          <div class="col-lg-12">
                <h4 class="alert-success my-1 p-1 text-center">Add CMC Material  Request List
                    <span class="pull-right">
                        <a href="cmc_material_new.php"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12">
                <div class="panel tabbed-panel panel-info mt-1">
                    <form action="" method="POST"  onsubmit="return validateForm()">
                        <div class="tab-content">
                            <div class="panel-heading clearfix p-0">
                                <div class="form-row">
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group mb-1">
                                            <select name="p_id" id="p_id" class="form-control select2"  >
                                                <option value="">--Select Project--</option>
                                                <?php
                                                $getprj = mysqli_query($con, "SELECT * FROM `prj_project` WHERE status='1'");
                                                while ($ftch_prj = $getprj->fetch_object()) {
                                                    echo "<option value='" . $ftch_prj->id . "'>" . $ftch_prj->pname . "</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group mb-1">
                                            <select name="sub_id" id="sub_id" class="form-control select2">
                                                <?php
                                                // $getprj = mysqli_query($con, "SELECT * FROM prj_subproject ");
                                                echo "<option value='' >--Select Sub Project--</option>";
                                                // if ($getprj->num_rows > 0) {
                                                //     while ($ftch_prj = $getprj->fetch_object()) {
                                                //         echo "<option value='" . $ftch_prj->id . "'>" . $ftch_prj->spname . "</option>";
                                                //     }
                                                // }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group mb-1">
                                            <select name="material_name" id="material_name" class="form-control select2" onchange="load_data('',0);">
                                                <?php
                                                $getmtrl = mysqli_query($con, "SELECT * FROM  `prj_material` WHERE `status`='1'");
                                                echo "<option value='' >--Select Material Name--</option>";
                                                if ($getmtrl->num_rows > 0) {
                                                    while ($ftch_mtrl = $getmtrl->fetch_object()) {
                                                        echo "<option value='" . $ftch_mtrl->id . "'>" . $ftch_mtrl->material_name . "</option>";
                                                    }
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-2 col-sm-3 col-xs-6">
                                        <div class="form-group">
                                            <button type="submit" name="submit" class="btn btn-success">Submit</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>

<script>
$(document).ready(function() {
    $('#p_id').on('change', function() {
        var projectId = $(this).val();
        if (projectId) {
            $.ajax({
                url: 'add_cmc_material_new_ajax.php',
                type: 'POST',
                data: { 
                    p_id: projectId
                },
                success: function(data) {
                    
                    $('#sub_id').html(data);
                }
            });
        } else {
            $('#sub_id').html('<option value="">--Select Sub Project--</option>');
        }
    });
});
</script>
<script>
    function validateForm() {

        var projectName = document.getElementById('p_id').value;
        var subprojectName = document.getElementById('sub_id').value;
        var materialName = document.getElementById('material_name').value;

        if (projectName === "") {
            alert('Please select a project name.');
            return false;
        }
        if (subprojectName === "") {
            alert('Please select a subproject name.');
            return false;
        }
        if (materialName === "") {
            alert('Please select a material name.');
            return false;
        }
        return true;
    }
</script>




