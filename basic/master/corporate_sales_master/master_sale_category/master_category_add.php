<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../workflownotif.php');

date_default_timezone_set("Asia/Kolkata");

include_once('../../../corporate_sales/commonFunction.php');
include_once('../../../approvalmatrixfunction.php');
require_once '../../../new_header.php';
// require_once('dbFun.php'); 
// $db = new Dbfun($con);


$sessionid = $_SESSION['ERP_SESS_ID'];
$ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
$deptid = getdeptid($con, $sessionid); //- department id
$created_on = date('Y-m-d H:i:s');
// echo "ip_address-----".$ip_address; die; 

?>
<title>Add Category: Suryam Group</title>
<?php
if(isset($_GET['mastcatid'])){
    $mastcatid = $_GET['mastcatid'];
    $dataCatgrysql = mysqli_query($con,"SELECT * FROM bidder_categorymaster  WHERE id = '$mastcatid'");
    $fetch = mysqli_fetch_object($dataCatgrysql);
}
?>
<?php
    if(isset($_POST['saveCategory'])){
        // print_r($_POST);
        // echo "string"; die;

        $categoryNametxt = $_POST['categoryNametxt'];
        $categoryCodetxt = $_POST['categoryCodetxt'];

        $chk_sql = "SELECT * FROM bidder_categorymaster WHERE `mastcategory_name`='$categoryNametxt' AND `mastcategory_code`='$categoryCodetxt'";
        $chk_qry =  mysqli_query($con, $chk_sql);
        if(mysqli_num_rows($chk_qry)> 0){
            echo '<script>alert("Category Already Exists...."); 
              location.href="master_category_add.php";</script>';
            exit;
        }else{
            $sql = "INSERT INTO bidder_categorymaster(`mastcategory_name`,`mastcategory_code`,`created_by`,`created_date`)VALUES('$categoryNametxt','$categoryCodetxt','$sessionid','$created_on')";
            $sql_qry = mysqli_query($con,$sql);

            if ($sql_qry) {
                
                echo '<script>  alert("Category Added successfully ");
                location.href="master_category_manage.php" </script>';
            } else {
                echo '<script>  alert("Category Added Unsuccessful... Try again");
                location.href="master_category_add.php" </script>';
            }
        }
        
    }
?>
<?php
    if(isset($_POST['updateCategory'])){
        $mastcatid = $_POST['mastcatid'];
        $categoryNametxt = $_POST['categoryNametxt'];
        $categoryCodetxt = $_POST['categoryCodetxt'];
        

        $chk_sql = "SELECT * FROM bidder_categorymaster WHERE `mastcategory_name`='$categoryNametxt' AND `mastcategory_code`='$categoryCodetxt' AND `id`!='$mastcatid'"; 
        $chk_qry =  mysqli_query($con, $chk_sql);
        if(mysqli_num_rows($chk_qry)> 0){
            echo '<script>alert("Category Already Exists...."); 
                location.href="master_category_add.php?mastcatid='.$mastcatid.'";</script>';
            exit;
        }else{
            $upd_qry = mysqli_query($con,"UPDATE bidder_categorymaster SET `mastcategory_name`='$categoryNametxt',`mastcategory_code`='$categoryCodetxt',`updated_by`='$sessionid' WHERE `id` = '$mastcatid'");

            if ($upd_qry) {
                
                echo '<script>  alert(" Category Updated successfully ");
                location.href="master_category_manage.php" </script>';
            } else {
                echo '<script>  alert("Unsuccessful in Updating Category ...Try Again");
                location.href="master_category_add.php" </script>';
            }
        }

        
    }
?>
<div id="page-wrapper">
    <section class="top-sec">
    <div class="row">
            <div class="col-lg-12">
                <h4 class="alert-success my-1 p-1 text-center"><?php if (isset($_GET['mastcatid'])) { echo " Edit";} else { echo " Add";} ?> Category
                    <span class="pull-right">
                        <a href="master_category_manage.php"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                    </span>
                </h4>
            </div>
        </div>


        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <form id="categoryMasterForm" action="" method="POST" autocomplete="off">
                    
                    <div class="form-section">
               
                        <div class="form-section-body">
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                                    <div class="form-group">
                                        <label class="control-label">
                                            Category Name
                                            <span class="required">*</span>
                                        </label>
                                        <input type="text" class="form-control" id="categoryName" name="categoryNametxt" placeholder="Enter Category Name" required value="<?php echo $fetch->mastcategory_name;?>">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                                    <div class="form-group">

                                        <label class="control-label">
                                            Category Code
                                            <span class="required">*</span>
                                        </label>
                                        <input type="text" class="form-control" id="categoryCode" name="categoryCodetxt" placeholder="Enter Category Code" required value="<?php echo $fetch->mastcategory_code;?>">
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="float-right mt-3">
                                        <a href="#" onclick="location.reload(); return false;" class="btn btn-default btn-sm">
                                            <i class="fa-solid fa-xmark"></i> Cancel
                                        </a>
                                        <input type="hidden" name="mastcatid" value="<?=$mastcatid;?>">
                                        <button type="submit" class="btn-success btn btn-sm" id="saveCategory" name="<?php if (isset($_GET['mastcatid'])) { echo "updateCategory"; } else { echo "saveCategory";} ?>" value="<?php if (isset($_GET['mastcatid'])) { echo "Update";} else { echo "Submit";} ?>">
                                            <?php if (isset($_GET['mastcatid'])) { echo " Update";} else { echo " Submit";} ?>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
<?php require_once('../../../new_footer.php'); ?>
<script>
    $(function() {
        const categoryCSS = `
            
                    .page-header-erp {
                        background: #fff;
                        border: 1px solid #ddd;
                        padding: 14px 18px;
                        margin: 15px 0;
                        box-shadow: 0 1px 3px rgba(0,0,0,.05);
                    }
            
                    .page-title {
                        margin: 0;
                        font-size: 20px;
                        font-weight: 600;
                        color: #263238;
                    }
            
                    .page-title i {
                        color: #e66526;
                        margin-right: 8px;
                    }
            
                    .btn-orange {
                        background: #e66526;
                        border-color: #e66526;
                        color: #fff;
                    }
            
                    .btn-orange:hover,
                    .btn-orange:focus {
                        background: #cf541b;
                        border-color: #cf541b;
                        color: #fff;
                    }
            
                    .form-section {
                        background: #fff;
                        border: 1px solid #ddd;
                        margin-bottom: 15px;
                        box-shadow: 0 1px 3px rgba(0,0,0,.04);
                    }
            
                    .form-section-header {
                        display: flex;
                        align-items: center;
                        justify-content: space-between;
                        background: #386199;
                        color: #fff;
                        padding: 11px 14px;
                        font-size: 14px;
                        font-weight: 600;
                    }
            
                    .form-section-header i {
                        color: #ffff;
                        margin-right: 7px;
                    }
            
                    .form-section-body {
                        padding: 15px;
                    }
            
                    .contact-body {
                        padding: 0;
                    }
            
                    .control-label {
                        font-size: 12px;
                        font-weight: 600;
                        color: #555;
                    }
            
                    .required {
                        color: #d32f2f;
                    }
            
                    .form-control {
                        font-size: 12px;
                        border-radius: 3px;
                        box-shadow: none;
                    }
            
                    .form-group {
                        margin-bottom: 15px;
                    }
            
                    .contact-table {
                        margin-bottom: 0;
                    }
            
                    .contact-table thead th {
                        background: #ffffff;
                        color: #181818;
                        border-color: #546e7a !important;
                        font-size: 11px;
                        padding: 8px;
                        white-space: nowrap;
                    }
            
                    .contact-table tbody td {
                        padding: 5px;
                        border-color: #ddd !important;
                        vertical-align: middle;
                    }
            
                    .contact-table .form-control {
                        height: 30px;
                        font-size: 11px;
                    }
            
                    .form-actions {
                        background: #fff;
                        border: 1px solid #ddd;
                        padding: 12px 15px;
                        text-align: right;
                        margin-bottom: 20px;
                    }
            
                    .form-actions .btn {
                        margin-left: 5px;
                    }
            
                    @media (max-width: 767px) {
            
                        .page-title {
                            font-size: 17px;
                        }
            
                        .page-header-erp .text-right {
                            text-align: left;
                            margin-top: 10px;
                        }
            
                        .form-section-header {
                            font-size: 13px;
                        }
            
                        .form-actions {
                            text-align: center;
                        }
            
                        .form-actions .btn {
                            margin: 3px;
                        }
            
                    }
            
                `;

        $("<style>", {
            type: "text/css",
            text: categoryCSS
        }).appendTo("head");

    });
</script>