<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php require_once('../workflownotif.php'); ?>
<?php require_once('../approvalmatrixfunction.php'); ?>

<?php
error_reporting(0);
$sesuserid = $_SESSION['ERP_SESS_ID'];

include "siteSettingFun.php";
$objSiteSetting = new Settingfun($con);

if(isset($_POST['savebtn']))
{
  $succmsg = "";

  $btn_name = ucfirst(trim($_POST['txtbtnname']));
  $d_name = strtolower($btn_name);
  //$btn_color = ucfirst(trim($_POST['txtbtncolor']));
  $btn_color = $_POST['txtbtncolor'];
  $aprvl_type = $_POST['selaprvltype'];
  $btn_status = $_POST['radstatus'];
  $sts_button = $_POST['sts_button'];
  $rowid = $_POST['hidrowid'];

  if($aprvl_type=="pre"){
    $aprvl_type = strtoupper($_POST['selaprvltype']);
    $aprvl_code = "pre";
  }
  if($aprvl_type=="post"){
    $aprvl_type = strtoupper($_POST['selaprvltype']);
    $aprvl_code = "post";
  }
  if($aprvl_type=="during"){
    $aprvl_type = strtoupper($_POST['selaprvltype']);
    $aprvl_code = "during";
  }
  if($aprvl_type=="all"){
    $aprvl_type = strtoupper($_POST['selaprvltype']);
    $aprvl_code = "all";
  }
  
  if($rowid==""){
    //Code for Duplicate record checking
    $chk_duplicate = mysqli_query($con, "SELECT * FROM `approval_layout` WHERE (`d_name` = '$d_name' OR `sts_button`='$sts_button')");
    $fetchData = mysqli_fetch_object($chk_duplicate);
    $numrows = mysqli_num_rows($chk_duplicate);
    if($numrows > 0){
      $succmsg = "Record already available with this name or Status value.";
      echo "<script>document.location='approval_layout_view.php?existmsg=$succmsg'</script>";
      exit;
    }
    else{
      $insertqry = mysqli_query($con, "INSERT INTO approval_layout (`name`, `d_name`, `sts_button`, `color`, `apprv_type`, `apprv_code`, `created_date`, `created_by`, `status`)
                              VALUES('$btn_name', '$d_name', '$sts_button', '$btn_color', '$aprvl_type', '$aprvl_code', NOW(), '$sesuserid', '$btn_status')");
      if($insertqry){
        //$succmsg = "Data saved successfully";
        echo "<script>alert('Data saved successfully')</script>";
        echo "<script>window.location.href='approval_layout_view.php'</script>";
      }
      else{
        //$succmsg = "Failed to save details. Try again !";
        echo "<script>alert('Failed to save details. Try again !')</script>";
        echo "<script>window.location.href='approval_layout_view.php'</script>";
      }
    }
  }
  else{
   
    $chk_duplicate = mysqli_query($con, "SELECT * FROM `approval_layout` WHERE (`d_name` = '$d_name' OR `sts_button`='$sts_button') AND `id`!='$rowid'");
    $fetchData = mysqli_fetch_object($chk_duplicate);
    $numrows = mysqli_num_rows($chk_duplicate);
    if($numrows > 0){
      $succmsg = "Record already available with this name";
      echo "<script>document.location='approval_layout_view.php?existmsg=$succmsg'</script>";
      exit;
    }else{
      
      $updateqry = mysqli_query($con, "UPDATE approval_layout SET 
                                      `name`='$btn_name', `d_name`='$d_name',`sts_button`='$sts_button', `color`='$btn_color', `apprv_type`='$aprvl_type', `apprv_code`='$aprvl_code', `created_date`=NOW(), 
                                      `created_by`='$sesuserid', `status`='$btn_status' WHERE id='$rowid'");
      if($updateqry){
        //$succmsg = "Data updated successfully";
        echo "<script>alert('Data updated successfully')</script>";
        echo "<script>window.location.href='approval_layout_view.php'</script>";
      }
      else{
        //$succmsg = "Failed to updated details. Try again !";
        echo "<script>alert('Failed to update details. Try again !')</script>";
        echo "<script>window.location.href='approval_layout_view.php'</script>";
      }
    }
  }
}
?>

<?php
if(isset($_GET['id']) && $_GET['id']!="")
{
  $row_id = $_GET['id'];
 
  $getrecord = mysqli_query($con, "SELECT * FROM `approval_layout` WHERE id='$row_id'");
  $numrows = mysqli_num_rows($getrecord);
  if($numrows==1){
    $fetchData = mysqli_fetch_object($getrecord);
    $btn_name = $fetchData->name;
    $btn_color = $fetchData->color;
    $apprvtype = $fetchData->apprv_type;
    $apprvcode = $fetchData->apprv_code;
    $btn_status = $fetchData->status;
    $sts_button = $fetchData->sts_button;
  }
}?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>: : Suryam Group : :</title>

    <!-- Bootstrap Core CSS -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">

    <!-- MetisMenu CSS -->
    <link href="../css/metisMenu.min.css" rel="stylesheet">

    <!-- Timeline CSS -->
    <link href="../css/timeline.css" rel="stylesheet">

    <!-- Morris Charts CSS -->
    <link href="../css/morris.css" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
    
    <!-- jQuery -->
    <script src="../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../js/bootstrap.min.js"></script>
    
    <link rel="shortcut icon" href="../images/favicon.png" />
    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->

    <!-- Data tables-->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Custom CSS -->
    <link href="../css/startmin.css" rel="stylesheet">
    <link href="../css/custom-menu.css" rel="stylesheet">

    <style type="text/css">
      .form-control {border-radius: 0px;}
      label{font-weight:100} 
      .bg-heading{
        background:#31708f; 
        color:#fff;
        padding:5px;
      }
      .succmsg{
        background-color:#009900;
        color:#fff;
      }
    </style>
  </head>

  <body>

    <div id="wrapper">

      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
        <?php require_once('../header.php'); // include Header Portion ?>
        <?php require_once('../menu.php'); // include Menu Portion ?>
      </nav>

      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-11"><h4 class="page-header text-primary"> APPROVAL LAYOUT SETTINGS </h4></div>
          <div class="col-lg-1"><h4 class="page-header"> <a href="approval_layout_view.php" class="btn btn-xs btn-info"> Back </a></h4></div>
        </div>

        <div class="row">
          <div class="col-lg-12">
            <?php
            if(isset($succmsg)){
              echo "<div class='alert alert-success succmsg'><strong> $succmsg </strong></div>";
            }?>
          </div>
        </div>
         
        <div class="row">
          <div class="col-lg-12">
            <h6 class="bg-heading">Approval Information</h6>
          </div>
        </div>

        <?php
        // Code to fetch all site setting information
        $fetchAll = mysqli_query($con, "SELECT id, value FROM site_setting_tbl ORDER BY id");
        $arrCart = array();
        while($getData = mysqli_fetch_assoc($fetchAll)){
          $ID = $getData['id'];
          $imagename = $getData['value'];
          array_push($arrCart, $imagename);
        }?>
        <section class="well well-sm">
          <!-- Fav Icon Form -->
          <form method="post" style="border:1px solid #CCC; padding:8px;">

            <div class="row">
              <div class="col-sm-2">
                <div class="form-group"><label for="favicon">Button Name</label></div>
              </div>
              <div class="col-sm-5">
                <input type="text" class="form-control" placeholder="Button Name" name="txtbtnname"  
                      value="<?php if(isset($_GET['id']) && $_GET['id']!=''){echo $btn_name;}?>" required />
                <span style="color:#aaa"> Hints: Value shows in Button </span>
              </div>
            </div>

            <div class="row">
              <div class="col-sm-2">
                <div class="form-group"><label for="favicon">Status Button</label></div>
              </div>
              <div class="col-sm-5">
                  <select name="sts_button" class="form-control" required>
                    <option value="">--Select--</option>
                    <?php
                    $result_sts = mysqli_query($con,"SELECT * FROM `mstr_status`");
                    while($fetch_sts=mysqli_fetch_object($result_sts))
                    {
                    ?>
                    <option value="<?php echo $fetch_sts->id;?>" <?php if(isset($_GET['id']) && $_GET['id']!=''){ if($fetch_sts->id==$sts_button){echo "selected";}}?>><?php echo $fetch_sts->sname;?></option>
                    <?php }?>
                  </select>
              </div>
            </div>

            <div class="row mt-2">
              <div class="col-sm-2">
                <div class="form-group"><label for="favicon">Color</label></div>
              </div>
              <div class="col-sm-5">
                <input type="color" class="form-control" placeholder="Button Color" name="txtbtncolor" id="txtbtncolor"
                        value="<?php if(isset($_GET['id']) && $_GET['id']!=''){echo $btn_color;}?>" required readonly />
                <span style="color:#aaa"> Hints: Button Colour </span>
              </div>
            </div>

            <div class="row mt-2">
              <div class="col-sm-2">
                <div class="form-group"><label for="favicon">Approval Type</label></div>
              </div>
              <div class="col-sm-5">
                <!-- <input type="text" class="form-control" placeholder="Approval Type" name="txtaprvltype"
                                  value="<?php //if(isset($_GET['id']) && $_GET['id']!=''){echo $apprvtype;}?>" required /> -->
                <?php 
                if(isset($_GET['id']) && $_GET['id']!='')
                {?>
                  <select name="selaprvltype" class="form-control" required>
                    <option value="">--Select--</option>
                    <?php 
                    $master_type="APPROVAL TYPE";
                    $selaprvltype_sql=getmaster_typedetails($con,$master_type);
                    while($type_fetch=mysqli_fetch_object($selaprvltype_sql)){
                    ?>
                    <option value="<?php echo $type_fetch->mstr_type_value;?>" <?php if($type_fetch->mstr_type_value==$apprvcode){echo "selected";}?>><?php echo $type_fetch->mstr_type_name;?></option>
                    <?php
                    }
                    ?>
                  </select>
                <?php
                }
                else{?>
                  <select name="selaprvltype" class="form-control" required>
                  <option value="">--Select--</option>
                  <?php 
                    $master_type="APPROVAL TYPE";
                    $selaprvltype_sql=getmaster_typedetails($con,$master_type);
                    while($type_fetch=mysqli_fetch_object($selaprvltype_sql)){
                    ?>
                    <option value="<?php echo $type_fetch->mstr_type_value;?>"><?php echo $type_fetch->mstr_type_name;?></option>
                    <?php
                    }
                    ?>
                </select>
                <?php
                }?>
                <span style="color:#aaa"> Hints: All, Post, During </span>
              </div>
            </div>

            <div class="row mt-2">
              <div class="col-sm-2">
                <div class="form-group"><label for="favicon">Status</label></div>
              </div>
              <div class="col-sm-5">
                <?php 
                if(isset($_GET['id']) && $_GET['id']!=""){
                  if($btn_status==1){
                    echo '<input type="radio" class="form-check-input" id="radtrue" name="radstatus" value="1" checked="checked"> Active &nbsp; &nbsp;'; 
                    echo '<input type="radio" class="form-check-input" id="radfalse" name="radstatus" value="0"> Inactive'; 
                  }
                  if($btn_status==0){
                    echo '<input type="radio" class="form-check-input" id="radtrue" name="radstatus" value="1"> Active &nbsp; &nbsp;'; 
                    echo '<input type="radio" class="form-check-input" id="radfalse" name="radstatus" value="0" checked="checked"> Inactive'; 
                  }
                }
                else{
                  echo '<input type="radio" class="form-check-input" id="radtrue" name="radstatus" value="1"> Active &nbsp; &nbsp;'; 
                  echo '<input type="radio" class="form-check-input" id="radfalse" name="radstatus" value="0"> Inactive'; 
                }?>
              </div>
            </div>

            <div class="row">
              <div class="col-sm-2">
                <button type='submit' class='btn btn-info btn-xs mt-3' name='savebtn'> Save Details </button>
                <input type="hidden" name="hidrowid" value="<?= $row_id;?>" />
              </div>
            </div>

          </form>
        </section>
      </div>
    </div>
      <!-- /#page-wrapper -->
      <?php require_once('../footer.php'); ?>
      <!-- /#wrapper -->
   
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>

      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>

  </body>

  <script language="javascript">
    $(document).ready(function(){
      startclock();
      $('.succmsg').delay(2500).fadeOut();
    });
  </script>
</html>
