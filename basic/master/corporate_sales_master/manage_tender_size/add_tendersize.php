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
<title>Add Project Size</title>
<?php
    if(isset($_GET['id'])){
        $id = $_GET['id'];
        
        $data = mysqli_query($con,"SELECT x.id,x.tender_size FROM mstr_tendersize x  WHERE x.id = '$id'");
        $fetch = mysqli_fetch_object($data);
        
    }
?>
<?php
    if(isset($_POST['submit'])){
        // echo'<pre>';print_r($_POST);echo '</pre>';exit;
        $tend_size =  mysqli_real_escape_string($con, trim($_POST['size']));
        $session_id = $_SESSION['ERP_SESS_ID'];
        
        $chk_sql = "SELECT * FROM mstr_tendersize WHERE tender_size= '$tend_size'";
        $chk_qry =  mysqli_query($con,$chk_sql);
        if(mysqli_num_rows($chk_qry)> 0){
            echo '<script>alert("Tender Size Already Exists...."); 
             location.href="add_tendersize.php";</script>';
            exit;
        }
        
        $sql = "INSERT INTO `mstr_tendersize`(`tender_size`,`created_by`,`created_on`,`status`) VALUES ('$tend_size', '$session_id','$created_on','1')";
        $sql_qry = mysqli_query($con,$sql);
        if($sql_qry){
            $last_id = mysqli_insert_id($con);
        
            $module ="Master Data";
            $sub_module = "CRMWTP"; 
            $sub_sub_module = "Telecalling Tender Master";
            $sub_sub_module2 = "Tender Size"; 
            $sts_dtls = "Raised"; // put action status details
            $module_dtls = "master/telecalling_tender_mst/manage_tender_size/view_tendersize.php?id=". $last_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
        } 

        if ($sql_qry) {
            echo '<script>  alert("Tender Size is created successful");
            location.href="tender_size_list.php" </script>';
        } else {
            echo '<script>  alert("Unsuccessfull Created Tender Size...retry again");
            location.href="add_tendersize.php" </script>';
        }
    
        
    }
?>
<?php
    if(isset($_POST['submitupdate'])){
        $id =  $_GET['id'];
        $prj_size =  mysqli_real_escape_string($con, trim($_POST['size']));
        $session_id = $_SESSION['ERP_SESS_ID'];

        $upd_qry = mysqli_query($con,"UPDATE mstr_tendersize SET `tender_size`='$prj_size',`created_by`='$session_id',`status`='1' WHERE `id` = '$id'");
        
        if ($upd_qry) {

            $module ="Master Data";
            $sub_module = "CRMWTP"; 
            $sub_sub_module = "Telecalling Tender Master";
            $sub_sub_module2 = "Tender Size"; 
            $sts_dtls = "Update"; // put action status details
            $module_dtls = "master/telecalling_tender_mst/manage_tender_size/view_tendersize.php?id=" . $id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
        }
        if ($upd_qry) {
            echo '<script>  alert(" Tender Size updated successfully ");
            location.href="tender_size_list.php" </script>';
        } else {
            echo '<script>  alert("Unsuccessful in updating Tender Size...retry again");
            location.href="add_prjsize.php" </script>';
        }
    }
?>
<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="alert-success my-1 p-1 text-center"><?php echo isset($_GET['id']) ? "Update Tender Size" : "Add Tender Size"; ?>
                    <span class="pull-right">
                        <a href="tender_size_list.php"><i class="fa-lg fa-duotone fa-square-left"></i></a>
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
                                        <label for="size">Tender Size :<span class="text-danger"> *</span></label>
                                        <input type="text" name="size" id="size" class="form-control" placeholder="Enter Tender Size" value="<?php echo $fetch->tender_size;?>">
                                        <div class="col-md-12" id="errorsz" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 14px;" id="szmsg"></strong>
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
            var tender_size = $("#size").val();
 
            if( tender_size ==''){
                $("#szmsg").html("! Please Enter Tender Size");
                $("#errorsz").show().delay(6000).fadeOut();
                $('#size').css("border","2px solid #ec1313").focus();
                return false;
            }else {
                return true;
            }
        
        });
    });
</script>
