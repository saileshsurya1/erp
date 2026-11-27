<?php
    require_once('../../../auth.php');
    require_once('../../../config.php');
    require_once('../../../new_header.php'); //-  for header 
    include_once('../../../workflownotif.php');  // Workflow Notification 
    include_once('../../../approvalmatrixfunction.php'); // dynamic approval
    include_once "../../../erp_reports/all_activity/function.php";

  
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
    $deptid = getdeptid($con, $sessionid); //- department id
    $created_on = date('Y-m-d H:i:s');
?>
<title>Add Purpose</title>
<?php
    if(isset($_GET['id'])){
        $id = $_GET['id'];
        
        $data = mysqli_query($con,"SELECT x.id,x.purpose FROM mstr_purpose x  WHERE x.id = '$id'");
        $fetch = mysqli_fetch_object($data);
        
    }
?>
<?php
    if(isset($_POST['submit'])){
        // echo'<pre>';print_r($_POST);echo '</pre>';exit;
        $purpose =  mysqli_real_escape_string($con, trim($_POST['purpose']));
        $session_id = $_SESSION['ERP_SESS_ID'];
        
        $chk_sql = "SELECT * FROM mstr_purpose WHERE purpose= '$purpose'";
        $chk_qry =  mysqli_query($con,$chk_sql);
        if(mysqli_num_rows($chk_qry)> 0){
            echo '<script>alert("Purpose Already Exists...."); 
             location.href="add_purpose.php";</script>';
            exit;
        }
        
        $sql = "INSERT INTO `mstr_purpose`(`purpose`,`created_by`,`created_on`,`status`) VALUES ('$purpose', '$session_id','$created_on','1')";
        $sql_qry = mysqli_query($con,$sql);
        if($sql_qry){
            $last_id = mysqli_insert_id($con);
        
            $module ="Master Data";
            $sub_module = "CRMWTP"; 
            $sub_sub_module = "Telecalling Tender Master";
            $sub_sub_module2 = "Purpose Master"; 
            $sts_dtls = "Raised"; // put action status details
            $module_dtls = "master/telecalling_tender_mst/manage_purpose/view_purpose.php?id=". $last_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
        } 

        if ($sql_qry) {
            echo '<script>  alert("Purpose is created successful");
            location.href="purpose_list.php" </script>';
        } else {
            echo '<script>  alert("Unsuccessfull created Purpose...retry again");
            location.href="add_purpose.php" </script>';
        }
    
        
    }
?>
<?php
    if(isset($_POST['submitupdate'])){
        $id =  $_GET['id'];
        $purpose =  mysqli_real_escape_string($con, trim($_POST['purpose']));
        $session_id = $_SESSION['ERP_SESS_ID'];

        $upd_qry = mysqli_query($con,"UPDATE mstr_purpose SET `purpose`='$purpose',`created_by`='$session_id',`status`='1' WHERE `id` = '$id'");
        
        if ($upd_qry) {

            $module ="Master Data";
            $sub_module = "Telecalling"; 
            $sub_sub_module = "Purpose";
            $sub_sub_module2 = "";
            $sts_dtls = "Updated"; // put action status details
            $module_dtls = "master/telecalling_tender_mst/manage_purpose/view_purpose.php?id=" . $id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
        }
        if ($upd_qry) {
            echo '<script>  alert(" Purpose updated successfully ");
            location.href="purpose_list.php" </script>';
        } else {
            echo '<script>  alert("Unsuccessful in updating Purpose...retry again");
            location.href="add_purpose.php" </script>';
        }
    }
?>
<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="alert-success my-1 p-1 text-center"><?php echo isset($_GET['id']) ? "Update Purpose" : "Add Purpose"; ?>
                    <span class="pull-right">
                        <a href="purpose_list.php"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-body p-1">
                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" onsubmit="return validateForm()">
                            <div class="form-row">
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="purpose">Purpose :<span class="text-danger"> *</span></label>
                                        <input type="text" name="purpose" id="purpose" class="form-control" placeholder="Enter Purpose" value="<?php echo $fetch->purpose ;?>">
                                        <div class="col-md-12" id="errorpur" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 14px;" id="purmsg"></strong>
                                        </div>
                                    </div> 
                                </div>
                            </div>                    
                            <div class="col-lg-12">
                                <input type="submit" name="<?php if (isset($_GET['id'])) { echo "submitupdate"; } else { echo "submit";} ?>" id="submit" value="<?php if (isset($_GET['id'])) { echo "UPDATE";} else { echo "SUBMIT";} ?>" class="btn btn-success mr-2" style="float: right; margin-right: 20px;">
                            </div>
                            
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once('../../../new_footer.php'); ?>
<script>
    $(document).ready(function(){
        $("#submit").click(function(){  
            var purpose = $("#purpose").val();
 
            if( purpose ==''){
                $("#purmsg").html("! Please Enter Purpose");
                $("#errorpur").show().delay(6000).fadeOut();
                $('#purpose').css("border","2px solid #ec1313").focus();
                return false;
            }else {
                return true;
            }
        
        });
    });
</script>
