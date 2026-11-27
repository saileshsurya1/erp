<?php
require_once('../../auth.php');
require_once('../../authadmin.php');
require_once('../../config.php');
require_once('../../new_header.php');
// error_reporting(E_ALL);
// ini_set('display_errors', '1');


function getDtls($con, $scrchfld, $table, $where)
{
    $sqlqry = mysqli_query($con, "select $scrchfld from $table where $where") or die(mysqli_error($con));
    while ($fetchs = mysqli_fetch_object($sqlqry)) {
        $returnfld = $fetchs->$scrchfld;
    }
    return $returnfld;
}

function getheadName($con, $grptypnm){
    $headnm = getDtls($con, 'headnm', 'fin_grouping_head', "id = '$grptypnm'");
    return $headnm;
}

?>
<?php
if(isset($_POST['grpsbmt'])) // Add query
{   
    $grptypnm = mysqli_real_escape_string($con, $_POST['grptypnm']);
    $tblname = mysqli_real_escape_string($con, $_POST['tblname']);
    $col_nm = mysqli_real_escape_string($con, $_POST['col_nm']);
    $appr_col_nm = mysqli_real_escape_string($con, $_POST['appr_col_nm']);

    $headnm = getheadName($con, $grptypnm);
    

    $checkheadqry=mysqli_query($con,"SELECT count(id) AS cnt FROM fin_head_link WHERE head_name='$headnm'");
    $checkheadrec=$checkheadqry->fetch_assoc();
    $cnt=$checkheadrec['cnt'];
    if($cnt==0){
        $empid = $_SESSION['ERP_SESS_ID'];
        $created_on = date('Y-m-d H:i:s');
        $sql = mysqli_query($con , "INSERT INTO `fin_head_link` (`head_id`, `head_name`, `tbl_name`, `col_name`, `col_appr_status`, `created_by`, `created_on`) VALUES ('$grptypnm', '$headnm', '$tblname', '$col_nm', '$appr_col_nm', '$empid', '$created_on')"); 
        if($sql) {
            echo"<script>alert('Head Name Added Successfully.');window.location.replace('mnghead_link.php');</script>"; 
        }
        else{
            echo"<script>alert('! Failed to Add Head.');</script>"; 
        }
    }else{
        echo"<script>alert('! Failed to Add Head. Head Name already exist.');</script>";
    }
        
}
?>

<?php 
if(isset($_POST['upgrphdsbmt'])) // Update query
{
    $id = mysqli_real_escape_string($con, $_GET['id']);
    $grptypnm = mysqli_real_escape_string($con, $_POST['grptypnm']);
    $tblname = mysqli_real_escape_string($con, $_POST['tblname']);
    $col_nm = mysqli_real_escape_string($con, $_POST['col_nm']);
    $appr_col_nm = mysqli_real_escape_string($con, $_POST['appr_col_nm']);

    $headnm = getheadName($con, $grptypnm);

    $checkheadqry = mysqli_query($con, "SELECT count(id) AS cnt FROM fin_head_link WHERE head_name='$headnm' AND id!='$id'");
    $checkheadrec = $checkheadqry->fetch_assoc();
    $cnt = $checkheadrec['cnt'];

    if($cnt==0){
        $empid = $_SESSION['ERP_SESS_ID'];
        $updated_on = date('Y-m-d H:i:s');
        $upsql = mysqli_query($con, "UPDATE `fin_head_link` SET `head_id`='$grptypnm', `head_name`='$headnm', `tbl_name`='$tblname', `col_name`='$col_nm', `col_appr_status`='$appr_col_nm', `update_by`='$empid', `updated_on`='$updated_on' WHERE `id`='$id'");
        if($upsql) { echo"<script>alert('Head Name Updated Successfully.');window.location.replace('mnghead_link.php');</script>"; }
        else{ echo"<script>alert('! Failed to Update Head.');</script>"; }
    }else{ echo"<script>alert('! Failed to Update Head. Head Name already exist.');</script>"; }
}
?>

<?php
if(isset($_GET['id']) && !isset($_POST['upgrphdsbmt'])) // Fetch query w.r.t `id` (edit mode - pre-fill form)
{
    $id = mysqli_real_escape_string($con, $_GET['id']);
    $fetch = mysqli_query($con,"SELECT  `head_id`, `head_name`, `tbl_name`, `col_name`, `col_appr_status` FROM `fin_head_link` WHERE `id`='$id'") or die(mysqli_error($con));
    $row = mysqli_fetch_assoc($fetch);
    $grtid = $row['head_id'];
}
?>


<title><?php if (isset($_GET['id'])) {
            echo "Update Head Link Details";
        } else {
            echo "Add Head Link Details";
        } ?> : Suryam Group</title>

<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center"><?php if (isset($_GET['id'])) {
                                                                        echo "Update Head Link Details";
                                                                    } else {
                                                                        echo "Add Head Link Details";
                                                                    } ?>
                    <span class="float-right list_icon mt-1">
                        <a href="javascript: history.go(-1)"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <?php if (isset($msg)) {
                echo "<i style=color:#33D15B;>" . $msg . "</i>";
            } ?>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-body p-1">
                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" autocomplete="off" onsubmit="return validateForm();">
                            <div class="form-row">
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="grptypnm">Under Head Name:</label>
                                        <select class="form-control select2" name="grptypnm" id="grptypnm">
                                            <option value="">--- Select Under Name ---</option>
                                            <?php
                                                $hdqr = mysqli_query($con, "SELECT `id`, `headnm`,`status` FROM `fin_grouping_head` WHERE `status`='1'");
                                                echo "<option value=''>--- Select Head ---</option>";
                                                while ($fthhd = mysqli_fetch_object($hdqr)) {
                                                    $slct = ($grtid == $fthhd->id) ? "selected" : "";
                                                    echo "<option value='".$fthhd->id."' ".$slct.">".$fthhd->headnm."</option>";
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="tblname">Enter Table Name:</label>
                                        <input type="text" class="form-control" name="tblname" id="tblname" value="<?php echo isset($row) ? htmlspecialchars($row['tbl_name']) : ''; ?>" placeholder="Enter the table name..." autocomplete="off">
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="col_nm">Enter Column Name:</label>
                                        <input type="text" class="form-control" name="col_nm" id="col_nm" value="<?php echo isset($row) ? htmlspecialchars($row['col_name']) : ''; ?>" placeholder="Enter the column name..." autocomplete="off">
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="appr_col_nm">Enter Approval Column Name:</label>
                                        <input type="text" class="form-control" name="appr_col_nm" id="appr_col_nm" value="<?php echo isset($row) ? htmlspecialchars($row['col_appr_status']) : ''; ?>" placeholder="Enter the approval column name..." autocomplete="off">
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <input type="submit" name="<?php if (isset($_GET['id'])) {
                                                                        echo "upgrphdsbmt";
                                                                    } else {
                                                                        echo "grpsbmt";
                                                                    } ?>" id="grpsbmt" value="<?php if (isset($_GET['id'])) {
                                                                                                    echo "UPDATE";
                                                                                                } else {
                                                                                                    echo "ADD";
                                                                                                } ?>" class="btn btn-success mr-2" style="margin-top: 24px;">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once('../../new_footer.php'); ?>
<script>
    function validateForm() {
        var grptypnm = document.getElementById('grptypnm').value;
        var tblname = document.getElementById('tblname').value.trim();
        var col_nm = document.getElementById('col_nm').value.trim();
        var appr_col_nm = document.getElementById('appr_col_nm').value.trim();
        // DB identifiers: letters, numbers, underscores only, must start with a letter/underscore
        var identifierRegex = /^[a-zA-Z_][a-zA-Z0-9_]*$/;

        clearError('grptypnm');
        clearError('tblname');
        clearError('col_nm');
        clearError('appr_col_nm');


        if (grptypnm == '') {
            showError('grptypnm', 'Please select an Under Groupping Type Name.');
            return false;
        }
        if (tblname == '') {
            showError('tblname', 'Please enter the table name.');
            return false;
        }
        if (col_nm == '') {
            showError('col_nm', 'Please enter the column name.');
            return false;
        }
        if (appr_col_nm == '') {
            showError('appr_col_nm', 'Please enter the approval column name.');
            return false;
        }
        return true;
    }

    function showError(fieldId, errorMessage) {
        var field = document.getElementById(fieldId);
        field.style.borderColor = 'red';
        field.focus();

        var errorContainer = field.parentNode.querySelector('.error-message');
        if (errorContainer) {
            field.parentNode.removeChild(errorContainer);
        }

        errorContainer = document.createElement('span');
        errorContainer.className = 'error-message';
        errorContainer.style.color = 'red';
        errorContainer.innerHTML = errorMessage;
        field.parentNode.appendChild(errorContainer);
    }

    function clearError(fieldId) {
        var field = document.getElementById(fieldId);
        field.style.borderColor = '';


        var errorContainer = field.parentNode.querySelector('.error-message');
        if (errorContainer) {
            field.parentNode.removeChild(errorContainer);
        }
    }

    $('#grptypnm, #lnkwith,#subtype_nm').on('input', function() {
        var fieldId = $(this).attr('id');
        clearError(fieldId);
    });
</script>