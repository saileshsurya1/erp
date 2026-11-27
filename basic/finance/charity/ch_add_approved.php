<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>

<?php require_once('../../workflownotif.php'); ?>

<?php
  if(isset($_POST['Amount'])) // Add query
  {
    $id = $_GET['id'];

    $upqry = mysqli_query($con,"SELECT * FROM fin_charity_details WHERE id = '$id' ");
	$rowupd = mysqli_fetch_object($upqry);

    $approver[] = $rowupd->in_app_by;
    $approver[] = $rowupd->app_by;
    $approver[] = $_SESSION['ERP_SESS_ID'];

    $approver_stage[] = 1;
    $approver_stage[] = 2;
    $approver_stage[] = $_POST['amount'];

    $approver_stage_old[] = '';
    $approver_stage_old[] = '';
    $approver_stage_old[] = $_POST['amount_old'];

    $approver_desc[] = $rowupd->in_app_desc;
    $approver_desc[] = $rowupd->app_desc;
    $approver_desc[] = mysqli_real_escape_string($con,$_POST['message']);

    $approver_time[] = $rowupd->in_app_time;
    $approver_time[] = $rowupd->app_time;
    $approver_time[] = date('Y-m-d H:i:s');

    $approver_fild[] = 'approve_stage';
    $approver_fild[] = 'approve_stage';
    $approver_fild[] = 'amount';


    $cnt_id = count($approver);

    for ($i=0; $i < $cnt_id; $i++){ 

        $charityadd = mysqli_query($con, "INSERT INTO `fin_charity_history` (`charity_id`, `field`,`pre_val`,`new_val`,`datetime`,`modify_by`,`remarks`) VALUES 
        ('$id', '$approver_fild[$i]','$approver_stage_old[$i]','$approver_stage[$i]','$approver_time[$i]','$approver[$i]','$approver_desc[$i]')");

    }


    $charityadd = mysqli_query($con, "UPDATE fin_charity_details SET `status` = '0',`amount` = '$approver_stage[2]',`in_app_by` = '',`in_app_time` = '',`in_app_desc` = '',
    `app_by` = '',`app_time` = '',`app_desc`= '' WHERE id = $id");

    $created_by = $_SESSION['ERP_SESS_ID'];
    $req_no = 'NA';
    $apprv_id = 43;
    $created_id = $_SESSION['ERP_SESS_ID'];
    $stge = 'Initially Approved';
    $type_name = "Charity.";
    $amount = "NA";
    $last_id = $id;

    
    $msg = "Modify Charity Pending for Initial Approval";
   
    $page_url = "finance/charity/ch_view.php?p_id=$id";

    sendWfnotification($con,$msg, $last_id, $type_name, $req_no, $amount, $apprv_id, $page_url, $created_id);

    echo "<script>window.location.href = 'ch_list.php'</script>";

}
?>
<?php
  if(isset($_POST['Terminate'])) // Add query
  {
   
    $id = $_GET['id'];

    $upqry = mysqli_query($con,"SELECT * FROM fin_charity_details WHERE id = '$id' ");
	$rowupd = mysqli_fetch_object($upqry);

    $approver[] = $rowupd->in_app_by;
    $approver[] = $rowupd->app_by;
    $approver[] = $_SESSION['ERP_SESS_ID'];

    $approver_stage[] = 1;
    $approver_stage[] = 2;
    $approver_stage[] = 1;

    $approver_desc[] = $rowupd->in_app_desc;
    $approver_desc[] = $rowupd->app_desc;
    $approver_desc[] = mysqli_real_escape_string($con,$_POST['message']);

    $approver_time[] = $rowupd->in_app_time;
    $approver_time[] = $rowupd->app_time;
    $approver_time[] = date('Y-m-d H:i:s');

    $approver_fild[] = 'approve_stage';
    $approver_fild[] = 'approve_stage';
    $approver_fild[] = 'is_close';


    $cnt_id = count($approver);

    for ($i=0; $i < $cnt_id; $i++){ 

        $charityadd = mysqli_query($con, "INSERT INTO `fin_charity_history` (`charity_id`, `field`,`new_val`,`datetime`,`modify_by`,`remarks`) VALUES 
        ('$id', '$approver_fild[$i]','$approver_stage[$i]','$approver_time[$i]','$approver[$i]','$approver_desc[$i]')");

    }


    $charityadd = mysqli_query($con, "UPDATE fin_charity_details SET `status` = '0',`is_close` = '1',`in_app_by` = '',`in_app_time` = '',`in_app_desc` = '',
    `app_by` = '',`app_time` = '',`app_desc`= '' WHERE id = $id");

    $created_by = $_SESSION['ERP_SESS_ID'];
    $req_no = 'NA';
    $apprv_id = 43;
    $created_id = $_SESSION['ERP_SESS_ID'];
    $stge = 'Terminate';
    $type_name = "Charity.";
    $amount = "NA";
    $last_id = $id;

    
    $msg = "Modify Charity Pending for Initial Approval";
    
    $page_url = "finance/charity/ch_view.php?p_id=$id";

    sendWfnotification($con,$msg, $last_id, $type_name, $req_no, $amount, $apprv_id, $page_url, $created_id);



    echo "<script>window.location.href = 'ch_list.php'</script>";


}
?>
<?php
  if(isset($_POST['Reopen'])) // Add query
  {
    $id = $_GET['id'];

    $upqry = mysqli_query($con,"SELECT * FROM fin_charity_details WHERE id = '$id' ");
	$rowupd = mysqli_fetch_object($upqry);

    $approver[] = $rowupd->in_app_by;
    $approver[] = $rowupd->app_by;
    $approver[] = $_SESSION['ERP_SESS_ID'];

    $approver_stage[] = 1;
    $approver_stage[] = 2;
    $approver_stage[] = '';

    $approver_desc[] = $rowupd->in_app_desc;
    $approver_desc[] = $rowupd->app_desc;
    $approver_desc[] = mysqli_real_escape_string($con,$_POST['message']);

    $approver_time[] = $rowupd->in_app_time;
    $approver_time[] = $rowupd->app_time;
    $approver_time[] = date('Y-m-d H:i:s');

    $approver_fild[] = 'approve_stage';
    $approver_fild[] = 'approve_stage';
    $approver_fild[] = 'reopen';


    $cnt_id = count($approver);

    for ($i=0; $i < $cnt_id; $i++){ 

        $charityadd = mysqli_query($con, "INSERT INTO `fin_charity_history` (`charity_id`, `field`,`new_val`,`datetime`,`modify_by`,`remarks`) VALUES 
        ('$id', '$approver_fild[$i]','$approver_stage[$i]','$approver_time[$i]','$approver[$i]','$approver_desc[$i]')");

    }

    $charityadd = mysqli_query($con, "UPDATE fin_charity_details SET `status` = '0',`is_close` = '0',`in_app_by` = '',`in_app_time` = '',`in_app_desc` = '',
    `app_by` = '',`app_time` = '',`app_desc`= '' WHERE id = $id");


        $created_by = $_SESSION['ERP_SESS_ID'];
        $req_no = 'NA';
        $apprv_id = 43;
        $created_id = $_SESSION['ERP_SESS_ID'];
        $stge = 'Reopen';
        $type_name = "Charity.";
        $amount = "NA";
        $last_id = $id;

        
        $msg = "Modify Charity Pending for Initial Approval";
        
        $page_url = "finance/charity/ch_view.php?p_id=$id";

        sendWfnotification($con,$msg, $last_id, $type_name, $req_no, $amount, $apprv_id, $page_url, $created_id);

    echo "<script>window.location.href = 'ch_list.php'</script>";

}
?>
<?php
  if(isset($_POST['Fix'])) // Add query
  {
  
    $id = $_GET['id'];

    $upqry = mysqli_query($con,"SELECT * FROM fin_charity_details WHERE id = '$id' ");
	$rowupd = mysqli_fetch_object($upqry);

    $new_value[] =  $_POST['charity_subtype'];

    $new_value[] =  $_POST['to_date'];

    $new_value[] =  1;

    $new_value[] =  2;

    $all_new_value = implode(',',$new_value);

    $old_value[] =  $_POST['charity_subtype_old'];

    $old_value[] =  $_POST['to_date_old'];

    $old_value[] =  '';

    $old_value[] =  '';

    $all_old_value = implode(',',$old_value);

    $name[] =  'charity_subtype';

    $name[] =  'to_date';

    $name[] =  'approve_stage';

    $name[] =  'approve_stage';

    $name_value = implode(',',$name);

    $approver_desc[] = mysqli_real_escape_string($con,$_POST['message']);
    $approver_desc[] = mysqli_real_escape_string($con,$_POST['message']);
    $approver_desc[] = $rowupd->in_app_desc;
    $approver_desc[] = $rowupd->app_desc;
    

    $approver_time[] = date('Y-m-d H:i:s');
    $approver_time[] = date('Y-m-d H:i:s');
    $approver_time[] = $rowupd->in_app_time;
    $approver_time[] = $rowupd->app_time;
    
    $approver[] = $_SESSION['ERP_SESS_ID'];
    $approver[] = $_SESSION['ERP_SESS_ID'];
    $approver[] = $rowupd->in_app_by;
    $approver[] = $rowupd->app_by;
    

    $arry_new_value = preg_split("/\,/", $all_new_value); 

    $arry_old_value = preg_split("/\,/", $all_old_value); 

    $arry_name_value = preg_split("/\,/", $name_value); 

    $cnt_id = count($arry_new_value);

    for ($i=0; $i < $cnt_id; $i++){ 

        $charityadd = mysqli_query($con, "INSERT INTO `fin_charity_history` (`charity_id`, `field`,`pre_val`,`new_val`,`datetime`,`modify_by`,`remarks`) VALUES 
        ('$id', '$arry_name_value[$i]','$arry_old_value[$i]','$arry_new_value[$i]','$approver_time[$i]','$approver[$i]','$approver_desc[$i]')");

    }


    $charityadd = mysqli_query($con, "UPDATE fin_charity_details SET `status` = '0',`charity_subtype` = '$new_value[0]',
    `to_date` = '$new_value[1]',`in_app_by` = '',`in_app_time` = '',`in_app_desc` = '',
    `app_by` = '',`app_time` = '',`app_desc`= '' WHERE id = $id");

    $created_by = $_SESSION['ERP_SESS_ID'];
    $req_no = 'NA';
    $apprv_id = 43;
    $created_id = $_SESSION['ERP_SESS_ID'];
    $stge = 'Fix';
    $type_name = "Charity.";
    $amount = "NA";
    $last_id = $id;

    
    $msg = "Modify Charity Pending for Initial Approval";
    
    $page_url = "finance/charity/ch_view.php?p_id=$id";

    sendWfnotification($con,$msg, $last_id, $type_name, $req_no, $amount, $apprv_id, $page_url, $created_id);

    echo "<script>window.location.href = 'ch_list.php'</script>";

}
?>

<?php
  if(isset($_POST['Infinite'])) // Add query
  {
  
    $id = $_GET['id'];

    $upqry = mysqli_query($con,"SELECT * FROM fin_charity_details WHERE id = '$id' ");
	$rowupd = mysqli_fetch_object($upqry);

    $new_value[] =  $_POST['charity_subtype'];

    $new_value[] =  '';

    $new_value[] =  1;

    $new_value[] =  2;

    $all_new_value = implode(',',$new_value);

    $old_value[] =  $_POST['charity_subtype_old'];

    $old_value[] =  $_POST['to_date_old'];

    $old_value[] =  '';

    $old_value[] =  '';


    $all_old_value = implode(',',$old_value);

    $name[] =  'charity_subtype';

    $name[] =  'to_date';

    $name[] =  'approve_stage';

    $name[] =  'approve_stage';

    $name_value = implode(',',$name);

    $approver_desc[] = mysqli_real_escape_string($con,$_POST['message']);
    $approver_desc[] = mysqli_real_escape_string($con,$_POST['message']);
    $approver_desc[] = $rowupd->in_app_desc;
    $approver_desc[] = $rowupd->app_desc;
    

    $approver_time[] = date('Y-m-d H:i:s');
    $approver_time[] = date('Y-m-d H:i:s');
    $approver_time[] = $rowupd->in_app_time;
    $approver_time[] = $rowupd->app_time;
    
    $approver[] = $_SESSION['ERP_SESS_ID'];
    $approver[] = $_SESSION['ERP_SESS_ID'];
    $approver[] = $rowupd->in_app_by;
    $approver[] = $rowupd->app_by;

    $arry_new_value = preg_split("/\,/", $all_new_value); 

    $arry_old_value = preg_split("/\,/", $all_old_value); 

    $arry_name_value = preg_split("/\,/", $name_value); 

    $cnt_id = count($arry_new_value);

    for ($i=0; $i < $cnt_id; $i++){ 

        $charityadd = mysqli_query($con, "INSERT INTO `fin_charity_history` (`charity_id`, `field`,`pre_val`,`new_val`,`datetime`,`modify_by`,`remarks`) VALUES 
        ('$id', '$arry_name_value[$i]','$arry_old_value[$i]','$arry_new_value[$i]','$approver_time[$i]','$approver[$i]','$approver_desc[$i]')");

    }


    $charityadd = mysqli_query($con, "UPDATE fin_charity_details SET `status` = '0',`charity_subtype` = '$new_value[0]',
    `to_date` = '$new_value[1]',`in_app_by` = '',`in_app_time` = '',`in_app_desc` = '',
    `app_by` = '',`app_time` = '',`app_desc`= '' WHERE id = $id");


    $created_by = $_SESSION['ERP_SESS_ID'];
    $req_no = 'NA';
    $apprv_id = 43;
    $created_id = $_SESSION['ERP_SESS_ID'];
    $stge = 'Infinity';
    $type_name = "Charity.";
    $amount = "NA";
    $last_id = $id;

   
    $msg = "Modify Charity Pending for Initial Approval";
    
    $page_url = "finance/charity/ch_view.php?p_id=$id";

    sendWfnotification($con,$msg, $last_id, $type_name, $req_no, $amount, $apprv_id, $page_url, $created_id);

    echo "<script>window.location.href = 'ch_list.php'</script>";

}
?>

<?php
  if(isset($_POST['Irr_charity_submit'])) // Add query
  {
  
    $id = $_GET['id'];

    $upqry = mysqli_query($con,"SELECT * FROM fin_charity_details WHERE id = '$id' ");
	$rowupd = mysqli_fetch_object($upqry);

    $new_value[] =  $_POST['charity_type'];

    $new_value[] =  1;

    $new_value[] =  2;

    $all_new_value = implode(',',$new_value);

    $old_value[] =  $_POST['charity_type_old'];

    $old_value[] =  '';

    $old_value[] =  '';

    $all_old_value = implode(',',$old_value);

    $name[] =  'charity_type';

    $name[] =  'approve_stage';

    $name[] =  'approve_stage';

    $name_value = implode(',',$name);

    $approver_desc[] = mysqli_real_escape_string($con,$_POST['message']);
    $approver_desc[] = $rowupd->in_app_desc;
    $approver_desc[] = $rowupd->app_desc;
    
    $approver_time[] = date('Y-m-d H:i:s');
    $approver_time[] = $rowupd->in_app_time;
    $approver_time[] = $rowupd->app_time;
    
    $approver[] = $_SESSION['ERP_SESS_ID'];
    $approver[] = $rowupd->in_app_by;
    $approver[] = $rowupd->app_by;

    $arry_new_value = preg_split("/\,/", $all_new_value); 

    $arry_old_value = preg_split("/\,/", $all_old_value); 

    $arry_name_value = preg_split("/\,/", $name_value); 

    $cnt_id = count($arry_new_value);

    for ($i=0; $i < $cnt_id; $i++){ 

        $charityadd = mysqli_query($con, "INSERT INTO `fin_charity_history` (`charity_id`, `field`,`pre_val`,`new_val`,`datetime`,`modify_by`,`remarks`) VALUES 
        ('$id', '$arry_name_value[$i]','$arry_old_value[$i]','$arry_new_value[$i]','$approver_time[$i]','$approver[$i]','$approver_desc[$i]')");

    }


    $charityadd = mysqli_query($con, "UPDATE fin_charity_details SET `status` = '0',`charity_subtype` = '',
    `from_date` = '',`to_date` = '',`amount` = '',`mode` = '',`charity_type` = '$new_value[0]',`in_app_by` = '',`in_app_time` = '',`in_app_desc` = '',
    `app_by` = '',`app_time` = '',`app_desc`= '' WHERE id = $id");

    $created_by = $_SESSION['ERP_SESS_ID'];
    $req_no = 'NA';
    $apprv_id = 43;
    $created_id = $_SESSION['ERP_SESS_ID'];
    $stge = 'Irregular Charity';
    $type_name = "Charity";
    $amount = "NA";
    $last_id = $id;

  
    $msg = "Modify Charity Pending for Initial Approval";
    
    $page_url = "finance/charity/ch_view.php?p_id=$id";

    sendWfnotification($con,$msg, $last_id, $type_name, $req_no, $amount, $apprv_id, $page_url, $created_id);

    echo "<script>window.location.href = 'ch_list.php'</script>";

}
?>

<?php
  if(isset($_POST['Regular_charity'])) // Add query
  {
  
    $id = $_GET['id'];

    $upqry = mysqli_query($con,"SELECT * FROM fin_charity_details WHERE id = '$id' ");
	$rowupd = mysqli_fetch_object($upqry);

    $new_value[] =  $_POST['charity_subtype'];

    $new_value[] =  $_POST['from_date'];

    $new_value[] =  $_POST['to_date'];

    $new_value[] =  $_POST['amount'];

    $new_value[] =  $_POST['mode'];

    $new_value[] =  $_POST['charity_type'];

    $new_value[] =  1;

    $new_value[] =  2;

    $all_new_value = implode(',',$new_value);

    $old_value[] =  $_POST['charity_subtype_old'];

    $old_value[] =  $_POST['from_date_old'];

    $old_value[] =  $_POST['to_date_old'];

    $old_value[] =  $_POST['amount_old'];

    $old_value[] =  $_POST['mode_old'];

    $old_value[] =  $_POST['charity_type_old'];

    $old_value[] =  '';

    $old_value[] =  '';

    $all_old_value = implode(',',$old_value);

    $name[] =  'charity_subtype';

    $name[] =  'from_date';

    $name[] =  'to_date';

    $name[] =  'amount';

    $name[] =  'mode';

    $name[] =  'charity_type';

    $name[] =  'approve_stage';

    $name[] =  'approve_stage';

    $name_value = implode(',',$name);

    $approver_desc[] = mysqli_real_escape_string($con,$_POST['message']);
    $approver_desc[] = mysqli_real_escape_string($con,$_POST['message']);
    $approver_desc[] = mysqli_real_escape_string($con,$_POST['message']);
    $approver_desc[] = mysqli_real_escape_string($con,$_POST['message']);
    $approver_desc[] = mysqli_real_escape_string($con,$_POST['message']);
    $approver_desc[] = mysqli_real_escape_string($con,$_POST['message']);
    $approver_desc[] = $rowupd->in_app_desc;
    $approver_desc[] = $rowupd->app_desc;

    $approver_time[] = date('Y-m-d H:i:s');
    $approver_time[] = date('Y-m-d H:i:s');
    $approver_time[] = date('Y-m-d H:i:s');
    $approver_time[] = date('Y-m-d H:i:s');
    $approver_time[] = date('Y-m-d H:i:s');
    $approver_time[] = date('Y-m-d H:i:s');
    $approver_time[] = $rowupd->in_app_time;
    $approver_time[] = $rowupd->app_time;

    $approver[] = $_SESSION['ERP_SESS_ID'];
    $approver[] = $_SESSION['ERP_SESS_ID'];
    $approver[] = $_SESSION['ERP_SESS_ID'];
    $approver[] = $_SESSION['ERP_SESS_ID'];
    $approver[] = $_SESSION['ERP_SESS_ID'];
    $approver[] = $_SESSION['ERP_SESS_ID'];
    $approver[] = $rowupd->in_app_by;
    $approver[] = $rowupd->app_by;

    $arry_new_value = preg_split("/\,/", $all_new_value); 

    $arry_old_value = preg_split("/\,/", $all_old_value); 

    $arry_name_value = preg_split("/\,/", $name_value); 

    $cnt_id = count($arry_new_value);

    for ($i=0; $i < $cnt_id; $i++){ 

        $charityadd = mysqli_query($con, "INSERT INTO `fin_charity_history` (`charity_id`, `field`,`pre_val`,`new_val`,`datetime`,`modify_by`,`remarks`) VALUES 
        ('$id', '$arry_name_value[$i]','$arry_old_value[$i]','$arry_new_value[$i]','$approver_time[$i]','$approver[$i]','$approver_desc[$i]')");

    }


    $charityadd = mysqli_query($con, "UPDATE fin_charity_details SET `status` = '0',`charity_subtype` = '$new_value[0]',
    `from_date` = '$new_value[1]',`to_date` = '$new_value[2]',`amount` = '$new_value[3]',`mode` = '$new_value[4]',`charity_type` = '$new_value[5]',`in_app_by` = '',`in_app_time` = '',`in_app_desc` = '',
    `app_by` = '',`app_time` = '',`app_desc`= '' WHERE id = $id");

    $created_by = $_SESSION['ERP_SESS_ID'];
    $req_no = 'NA';
    $apprv_id = 43;
    $created_id = $_SESSION['ERP_SESS_ID'];
    $stge = 'Regular Charity';
    $type_name = "Charity";
    $amount = "NA";
    $last_id = $id;

   
    $msg = "Modify Charity Pending for Initial Approval";
   
    $page_url = "finance/charity/ch_view.php?p_id=$id";

    sendWfnotification($con,$msg, $last_id, $type_name, $req_no, $amount, $apprv_id, $page_url, $created_id);

    echo "<script>window.location.href = 'ch_list.php'</script>";

}
?>


<!DOCTYPE html>

<html lang="en">



<head>

<meta charset="utf-8">

<meta http-equiv="X-UA-Compatible" content="IE=edge">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title><?php if(isset($_GET['id'])) { echo "Update Details Charity :"; } else { echo "Charity Details Add:" ;} ?> : Suryam Group</title>

<!-- Bootstrap Core CSS -->

<link href="../../css/bootstrap.min.css" rel="stylesheet">

<!-- MetisMenu CSS -->

<link href="../../css/metisMenu.min.css" rel="stylesheet">

<!-- Timeline CSS -->

<link href="../../css/timeline.css" rel="stylesheet">

<!-- Custom CSS -->

<link href="../../css/startmin.css" rel="stylesheet">

<!-- Morris Charts CSS -->

<link href="../../css/morris.css" rel="stylesheet">

<!-- Custom Fonts -->

<link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

<!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->

<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->

<!--[if lt IE 9]>



<script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>



<script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>



<![endif]-->

<!-- jQuery -->

<script src="../../js/jquery.min.js"></script>

<!-- Bootstrap Core JavaScript -->

<script src="../../js/bootstrap.min.js"></script>

<link rel="shortcut icon" href="../../images/favicon.png" />

<style>

	label {

		text-align: center;

	}

	

	.glyphicon {

		line-height: 0 !important;

	}

</style>

<!-- DATETIMEPICKER CDNs -->

<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

<!-- DATETIMEPICKER CDNs -->

<!--Clock-->

<script src="../../js/clock.js" type="text/javascript"></script>

<!--//Clock-->

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>

<!-- SELECTIZE CDNs -->

<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

<!-- SELECTIZE CDNs -->

<script>

	$(document).ready(function() {

		startclock();

	})

</script>

			

</head>



			<body>

				<div id="wrapper">

					<!-- Navigation -->

					<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">

						<?php require_once('../../header.php'); // include Header Portion ?>

						<?php require_once('../../menu.php'); // include Menu Portion ?> 

					</nav>

					<div id="page-wrapper">

						<div class="row">

							<div class="col-lg-12">

								<h4 class="page-header">

								Modify Charity : </h4> 

															

							</div>

							<!-- /.col-lg-12 -->

						</div>
						

						<div class="row">

							<!-- Body Starts Here -->


				<span style="float:right;">



					<button onClick='javascript:location.href="ch_list.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>



				</span>

					<?php 

						// if(isset($msg)) { 

						// 	echo "<b id='error_message' style=color:red;>".$msg."</b>";echo "<br>"; 

						// }



						if(isset($_GET['id'])){

							$gtw = $_GET['id'];

							$upqry = mysqli_query($con,"SELECT * FROM fin_charity_details WHERE id = '$gtw' ");

							$rowupd = mysqli_fetch_object($upqry);

                            $creditor = mysqli_query($con,"SELECT * FROM prj_creditor WHERE id = $rowupd->creditor_id");
                            $creditordet = mysqli_fetch_object($creditor);

						}

					?>

			<!-- <form name="form" method="post" class="forms-sample" enctype="multipart/form-data"> -->

		    <fieldset>

<div class="col-lg-12">
 <div class="col-lg-5">
	           <legend><h5><b>Charity Details :-</b></h5></legend>
</div>
</div>
<div class="col-lg-12">

			<div class="col-lg-4">	

            <div class="form-group">

                <label for="inpro">Name of Person/Organization : </label>

               <?php echo $creditordet->companynm; ?> 

			</div>

			</div>
      <div class="col-lg-4">				

<div class="form-group">

  <label for="jureq">Location : </label>

  <?php echo $creditordet->bilattn; ?> 

</div>

</div>
<div class="col-lg-4">	

<div class="form-group">

  <label for="inpro">Address : </label>

  <?php echo $creditordet->biladd; ?> 

 </div>

</div>

<div class="col-lg-4">	

<div class="form-group">

  <label for="inpro">Contact : </label>

  <?php echo $creditordet->bilphone; ?> 

 </div>

</div>
<div class="col-lg-4">	

<div class="form-group">

  <label for="inpro">Charity Type : </label>

  <?php if(($rowupd->charity_type) == 1){ echo "Regular Charity" ;}else if(($rowupd->charity_type)== 2){echo "Irregular Charity" ;} ?>
 </div>

</div>
<?php
if(($rowupd->charity_type) == 1){?>
<div class="col-lg-4">	

<div class="form-group">

  <label for="inpro">Charity Sub Type : </label>

  <?php if(($rowupd->charity_subtype) == 1){ echo "Infinity" ;}else if(($rowupd->charity_subtype)== 2){echo "Fixed" ;} ?>


 </div>

</div>

<div class="col-lg-4">	

<div class="form-group">

  <label for="inpro">From Date: </label>

  <?php 
if(($rowupd->from_date) != '0000-00-00'){
	$newDate = date("d-m-y", strtotime($rowupd->from_date));  
   echo $newDate;
}?>

 </div>

</div>
<?php
if(($rowupd->charity_subtype) == 2){?>
<div class="col-lg-4">	

<div class="form-group">

  <label for="inpro">To Date : </label>

  <?php 
  
    $newDate = date("d-m-y", strtotime($rowupd->to_date));  
    echo $newDate; 
  ?> 

 </div>
<?php }?>
</div>
<div class="col-lg-4">	

<div class="form-group">

  <label for="inpro">Amount : </label>

   <?php echo '₹'. $rowupd->amount; ?> 

 </div>

</div>
<div class="col-lg-4">	

<div class="form-group">

  <label for="inpro">Mode : </label>

  <?php if(($rowupd->mode) == 1){ echo "Monthly" ;}else if(($rowupd->mode)== 2){echo "Yearly" ;} ?>

 </div>

</div>
<?php } ?>
<div class="col-lg-8">	

<div class="form-group">

  <label for="inpro">Remarks : </label>

  <?php echo $rowupd->message ?>

 </div>

</div>

</div>
        </div>
				</fieldset>
                <hr>
                <!-- modification add part-->

                <fieldset>
               <?php if ((($rowupd->is_close)== 0) && (($rowupd->status)== 1)) { ?>

                <?php if (($rowupd->charity_subtype) == 1) { ?>  
                <div class="col-lg-12">
                <div class="col-lg-2">  
                <b>Do you want to fix the period? :-</b>
                                    </div>
                                  <div class="col-lg-10">
                                    <div class="col-lg-3">  
                                    <div class="form-group">

<select name="fix_period_data" id="fix_period_data" class="form-control fix_period">

      <option value="">Select Fix Period</option>

      <option value="1">YES</option>
      <option value="2">NO</option>


</select>

</div>
                                    </div>


</div>
                               </div>
                               <?php } else if(($rowupd->charity_subtype) == 2) { ?>

<div class="col-lg-12">
                <div class="col-lg-2">  
                <b>Do you want to Infinite the period? :-</b>
                                    </div>
                                  <div class="col-lg-10">
                                    <div class="col-lg-3">  
                                    <div class="form-group">

<select name="inf_period_data" id="inf_period_data" class="form-control inf_period_popup">

      <option value="">Select Infinite Period</option>

      <option value="1">YES</option>
      <option value="2">NO</option>


</select>

</div>
                                    </div>


</div>

                                    </div>

<?php } ?>

<?php if(($rowupd->charity_type) != '2') { ?>
<div class="col-lg-12">
                <div class="col-lg-2">  
                <b>Do you want to change the amount? :-</b>
                                    </div>
                                  <div class="col-lg-10">
                                    <div class="col-lg-3">  
                                    <div class="form-group">

<select name="amount_change_data" id="amount_change_data" class="form-control amount_change_popup">

      <option value="">Select Amount</option>

      <option value="1">YES</option>
      <option value="2">NO</option>


</select>

</div>
                                    </div>


</div>

                                    </div>
                                    <?php } ?>
                                    <?php if (($rowupd->charity_type) == 1) { ?> 

                                    <div class="col-lg-12">
                <div class="col-lg-2">  
                <b>Do you want to change to Irregular Charity? :-</b>
                                    </div>
                                  <div class="col-lg-10">
                                    <div class="col-lg-3">  
                                    <div class="form-group">

<select name="irr_data" id="irr_data" class="form-control irr_popup">

      <option value="">Select Irregular Charity</option>

      <option value="1">YES</option>
      <option value="2">NO</option>


</select>

</div>
                                    </div>


</div>

                                    </div>
<?php } else if(($rowupd->charity_type) == 2) { ?>

                                    <div class="col-lg-12">
                <div class="col-lg-2">  
                <b>Do you want to change to Regular Charity? :-</b>
                                    </div>
                                  <div class="col-lg-10">
                                    <div class="col-lg-3">  
                                    <div class="form-group">

<select name="reg_data" id="reg_data" class="form-control reg_popup" onchange="reg_charity()">

      <option value="">Select Regular Charity</option>

      <option value="1">YES</option>
      <option value="2">NO</option>


</select>

</div>
                                    </div>


</div>

                                    </div>

<?php } ?>



                                    <div class="col-lg-12">
                <div class="col-lg-2">  
                <b>Do you want to terminate charity? :-</b>
                                    </div>
                                  <div class="col-lg-10">
                                    <div class="col-lg-3">  
                                    <div class="form-group">

<select name="terminate_data" id="terminate_data" class="form-control terminate_popup">

      <option value="">Select terminate</option>

      <option value="1">YES</option>
      <option value="2">NO</option>


</select>

</div>
                                    </div>
<!-- <div class="col-lg-7 terminate_hide" style="display: none;">

    <textarea class="form-control" name="terminate_data_comment" id="terminate_data_comment" placeholder="Comment"></textarea>

    </div> -->

</div>

                                    </div>


<?php } else if((($rowupd->is_close)== 1) && (($rowupd->status)== 1)) { ?>

                                    <div class="col-lg-12">
                <div class="col-lg-2">  
                <b>Do you want to reopen charity? :-</b>
                                    </div>
                                  <div class="col-lg-10">
                                    <div class="col-lg-3">  
                                    <div class="form-group">

<select name="reopen_data" id="reopen_data" class="form-control reopen_popup">

      <option value="">Select Reopen</option>

      <option value="1">YES</option>
      <option value="2">NO</option>


</select>

</div>
                                    </div>
<!-- <div class="col-lg-7 reopen_hide" style="display: none;">

    <textarea class="form-control" name="reopen_data_comment" id="reopen_data_comment" placeholder="Comment"></textarea>

    </div> -->

</div>

                                    </div>
<?php } ?>
                                    </fieldset>

<!-- modifaction add page end -->

				<!-- <div class="col-lg-12"> 
				<div id="errch_message" style="display:none;float:right;">
                                    <strong style="color:red;font-size: 12px;" id="ch_message"></strong>
                                 </div><br><br>
				<input type="submit" name="<?php if(isset($_GET['id'])){echo "updrwsbmt";} else{echo "charitymt";}?>" id="drwsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float:right;"> </div>

			</form> -->



			<p style="padding-top:20px;">&nbsp;</p>

							<!-- //Body Ends Here -->

		</div>

	<!-- /.row -->

</div>
<!-- reopen -->
<div class="modal fade" id="reopen_popup" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">

                <form name="form" method="POST">

                    <div class="modal-body">

						<div class="form-group">
                            <label>Comments</label>
							<textarea name="message" id="message"  class="form-control" rows="3" autocomplete="off" placeholder="Comments" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" onclick="javascript:window.location.reload()" data-dismiss="modal">Close</button>
                        <button type="submit" id="Reopen" name="Reopen" class="btn btn-primary">Update</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

	<script>
        $(document).ready(function () {

            $('.reopen_popup').on('change', function () {

                var reopen = $('#reopen_data').val();

                if(reopen == 1){

                $('#reopen_popup').modal('show');

				// var data = this.getAttribute('data-type');

                // console.log(data);

                // $('#approve_id2').val(data);

                }
                
            });
        });
    </script>







<!-- Terminate -->
<div class="modal fade" id="terminate_popup" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">

                <form name="form" method="POST">

                    <div class="modal-body">

						<div class="form-group">
                            <label>Comments</label>
							<textarea name="message" id="message"  class="form-control" rows="3" autocomplete="off" placeholder="comments" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" onclick="javascript:window.location.reload()" data-dismiss="modal">Close</button>
                        <button type="submit" id="Terminate" name="Terminate" class="btn btn-primary">Update</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

	<script>
        $(document).ready(function () {

            $('.terminate_popup').on('change', function () {

                var ter = $('#terminate_data').val();

                if(ter == 1){

                $('#terminate_popup').modal('show');

				// var data = this.getAttribute('data-type');

                // console.log(data);

                // $('#approve_id2').val(data);

                }
                
            });
        });
    </script>








<!-- reg Type change popup -->
<div class="modal fade" id="reg_popup" tabindex="-1" data-keyboard="false" data-backdrop="static" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">

                <form name="form" method="POST">

                    <div class="modal-body">

                    <div class="col-lg-12">

                    <div class="col-lg-5">
                    <input type = "hidden" class="form-control" name="charity_type_old" value="<?php if(isset($_GET['id'])){echo $rowupd->charity_type;} ?>">
    <div class="form-group"> <label for="project_name">Charity Type <span style="color:red">*</span></label> 

        <select name="charity_type" id="charity_type" class="form-control" onchange="charity_type_change()" required>

<?php

if(isset($_GET['id'])) { ?>
<option value= "<?php echo $rowupd->charity_type ?>" >
	<?php if(($rowupd->charity_type) == 1){ echo "Regular Charity" ;}else if(($rowupd->charity_type)== 2){echo "Irregular Charity" ;} ?>
</option>
<?php if(($rowupd->charity_type) == 1){?>
	<option value="2">Irregular Charity</option>
<?php }else{ ?>
	<option value="1">Regular Charity</option>
	<?php } ?>
<?php }else{ ?>



              <option value="">Select Charity Type</option>

              <option value="1">Regular Charity</option>
              <option value="2">Irregular Charity</option>

<?php } ?>
        </select>

    </div>

</div>
<?php if((isset($_GET['id'])) && (($rowupd->charity_type) == '1')) { ?>
		<div class="col-lg-5 charity_type">
									<?php }else { ?>
										<div class="col-lg-5 charity_type" style="display: none">
								<?php }?>
    <input type = "hidden" name="charity_subtype_old" value="<?php if(isset($_GET['id'])){echo $rowupd->charity_subtype;} ?>">

    <div class="form-group"> <label for="project_name">Charity Sub Type</label> 

        <select name="charity_subtype" id="charity_subtype" class="form-control" onchange="charity_subtype_change()" required>



              <?php

                if(isset($_GET['id']) && (($rowupd->charity_type) == '1')) { ?>
                <option value= "<?php echo $rowupd->charity_subtype ?>" >
					<?php if(($rowupd->charity_subtype) == 1){ echo "Infinity" ;}else if(($rowupd->charity_subtype)== 2){echo "Fixed" ;} ?>
				</option>
                <?php if(($rowupd->charity_subtype) == 1){?>
					<option value="2">Fixed</option>
			    <?php }else{ ?>
					<option value="1">Infinity</option>
				<?php } ?>
                <?php }else{ ?>

				

              <option value="">Select Charity Sub Type</option>

              <option value="2">Fixed</option>
              <option value="1">Infinity</option>

<?php } ?>
        </select>

    </div>

</div>

        </div>

		<?php if((isset($_GET['id'])) && (($rowupd->charity_type) == 1)) { ?>
			<div class="col-lg-12 charity_subtype">
									<?php }else { ?>
										<div class="col-lg-12 charity_subtype" style="display: none">
								<?php }?>

<div class="col-lg-3">
<input type = "hidden" class="form-control" name="from_date_old" value="<?php if(isset($_GET['id'])){echo $rowupd->from_date;} ?>">
    <div class="form-group"> 

        <label for="drawing_name">From Date</label> 

        <input type = "date" class="form-control" name="from_date" id="from_date" value="<?php if(isset($_GET['id'])){echo $rowupd->from_date;} ?>" required>

    </div>

</div>
<?php if((isset($_GET['id'])) && (($rowupd->to_date) != '0000-00-00')) { ?>
	<div class="col-lg-3 infinity">
									<?php }else { ?>
										<div class="col-lg-3 infinity" style="display: none">
								<?php }?>

    <div class="form-group">
    <input type = "hidden" class="form-control" name="to_date_old" value="<?php if(isset($_GET['id'])){echo $rowupd->to_date;} ?>">
        <label for="drawing_desc">To Date</label> 

        <input type = "date" class="form-control" name="to_date" id="to_date" onchange="date_check()" value="<?php if(isset($_GET['id'])){echo $rowupd->to_date;} ?>" required>

    </div>

</div>

<div class="col-lg-3">
<input type = "hidden" class="form-control" name="amount" value="<?php if(isset($_GET['id'])){echo $rowupd->amount;} ?>">
    <div class="form-group">

        <label for="draw_attach">Amount</label>

        <input type = "number" class="form-control" name="amount" id="amount" value="<?php if(isset($_GET['id'])){echo $rowupd->amount;} ?>" required>

    </div>

</div>



<div class="col-lg-3">

<input type = "hidden" class="form-control" name="mode" value="<?php if(isset($_GET['id'])){echo $rowupd->mode;} ?>">

    <div class="form-group"> <label for="project_name">Mode</label> 

        <select name="mode" id="mode" class="form-control" required>

			<?php
			 if(isset($_GET['id']) && (($rowupd->mode) != 0)) { ?>
                <option value= "<?php echo $rowupd->mode ?>" >
					<?php if(($rowupd->mode) == 1){ echo "Monthly" ;}else if(($rowupd->mode)== 2){echo "Yearly" ;} ?>
				</option>
                <?php if(($rowupd->mode) == 1){?>
					<option value="2">Yearly</option>
			    <?php }else{ ?>
					<option value="1">Monthly</option>
				<?php } ?>
                <?php }else{ ?>



              <option value="0">Select Mode</option>

              <option value="1">Monthly</option>
              <option value="2">Yearly</option>

<?php } ?>
        </select>

    </div>

</div>

</div>
						<div class="form-group">
                            <label>Comments</label>
							<textarea name="message" id="message"  class="form-control" rows="3" autocomplete="off" placeholder="comments" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" onclick="javascript:window.location.reload()" data-dismiss="modal">Close</button>
                        <button type="submit" id="Regular_charity" name="Regular_charity" class="btn btn-primary">Update</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

	<script>
        $(document).ready(function () {

            $('.reg_popup').on('change', function () {

                var reg = $('#reg_data').val();

                if(reg == 1){

                $('#reg_popup').modal('show');

				// var data = this.getAttribute('data-type');

                // console.log(data);

                // $('#approve_id2').val(data);

                }
                
            });
        });
    </script>





<!-- irr Type change popup -->
<div class="modal fade" id="irr_popup" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">

                <form name="form" method="POST">

                    <div class="modal-body">

                    <div class="col-lg-12">

                    <div class="col-lg-5">
                    <input type = "hidden" class="form-control" name="charity_type_old" value="<?php if(isset($_GET['id'])){echo $rowupd->charity_type;} ?>">
                    <div class="form-group"> <label for="project_name">Charity Type <span style="color:red">*</span></label> 

<select name="charity_type" id="charity_type_irr" class="form-control" onchange="charity_type_change_irr()" required>

<?php

if(isset($_GET['id'])) { ?>
<option value= "<?php echo $rowupd->charity_type ?>" >
<?php if(($rowupd->charity_type) == 1){ echo "Regular Charity" ;}else if(($rowupd->charity_type)== 2){echo "Irregular Charity" ;} ?>
</option>
<?php if(($rowupd->charity_type) == 1){?>
	<option value="2">Irregular Charity</option>
<?php }else{ ?>
	<option value="1">Regular Charity</option>
	<?php } ?>
<?php }else{ ?>



      <option value="">Select Charity Type</option>

      <option value="1">Regular Charity</option>
      <option value="2">Irregular Charity</option>

<?php } ?>
</select>

</div>

</div>
<?php if((isset($_GET['id'])) && (($rowupd->charity_type) == '1')) { ?>
<div class="col-lg-5 charity_type">
                            <?php }else { ?>
                                <div class="col-lg-5 charity_type" style="display: none">
                        <?php }?>
    <input type = "hidden" name="charity_subtype_old" value="<?php if(isset($_GET['id'])){echo $rowupd->charity_subtype;} ?>">
<div class="form-group"> <label for="project_name">Charity Sub Type</label> 

<select name="charity_subtype" id="charity_subtype_irr" class="form-control" onchange="charity_subtype_change_irr()" disabled>



      <?php

        if(isset($_GET['id'])) { ?>
        <option value= "<?php echo $rowupd->charity_subtype ?>" >
            <?php if(($rowupd->charity_subtype) == 1){ echo "Infinity" ;}else if(($rowupd->charity_subtype)== 2){echo "Fixed" ;} ?>
        </option>

        <?php } ?>

        

      <option value="">Select Charity Sub Type</option>

      <option value="2">Fixed</option>
      <option value="1">Infinity</option>


</select>

</div>

</div>

</div>

<?php if((isset($_GET['id'])) && (($rowupd->charity_type) == 1)) { ?>
    <div class="col-lg-12 charity_subtype">
                            <?php }else { ?>
                                <div class="col-lg-12 charity_subtype" style="display: none">
                        <?php }?>

<div class="col-lg-3">
<input type = "hidden" class="form-control" name="from_date_old" value="<?php if(isset($_GET['id'])){echo $rowupd->from_date;} ?>" >
<div class="form-group"> 

<label for="drawing_name">From Date</label> 

<input type = "date" class="form-control" name="from_date" id="from_date" value="<?php if(isset($_GET['id'])){echo $rowupd->from_date;} ?>" disabled>

</div>

</div>
<?php if((isset($_GET['id'])) && (($rowupd->to_date) != '0000-00-00')) { ?>
<div class="col-lg-3 infinity">
                            <?php }else { ?>
                                <div class="col-lg-3 infinity" style="display: none">
                        <?php }?>

<div class="form-group">
<input type = "hidden" class="form-control" name="to_date_old" value="<?php if(isset($_GET['id'])){echo $rowupd->to_date;} ?>">
<label for="drawing_desc">To Date</label> 

<input type = "date" class="form-control" name="to_date" id="to_date" onchange="date_check()" value="<?php if(isset($_GET['id'])){echo $rowupd->to_date;} ?>" disabled>

</div>

</div>

<div class="col-lg-3">
<input type = "hidden" class="form-control" name="amount_old" value="<?php if(isset($_GET['id'])){echo $rowupd->amount;} ?>">
<div class="form-group">

<label for="draw_attach">Amount</label>

<input type = "number" class="form-control" name="amount" id="amount" value="<?php if(isset($_GET['id'])){echo $rowupd->amount;} ?>" disabled>

</div>

</div>



<div class="col-lg-3">

<input type = "hidden" class="form-control" name="mode_old" value="<?php if(isset($_GET['id'])){echo $rowupd->mode;} ?>">
<div class="form-group"> <label for="project_name">Mode</label> 

<select name="mode" id="mode" class="form-control" disabled>

    <?php
     if(isset($_GET['id'])) { ?>
        <option value= "<?php echo $rowupd->mode ?>" >
            <?php if(($rowupd->mode) == 1){ echo "Monthly" ;}else if(($rowupd->mode)== 2){echo "Yearly" ;} ?>
        </option>

        <?php } ?>



      <option value="0">Select Mode</option>

      <option value="1">Monthly</option>
      <option value="2">Yearly</option>


</select>

</div>

</div>

</div>

						<div class="form-group">
                            <label>Comments</label>
							<textarea name="message" id="message"  class="form-control" rows="3" autocomplete="off" placeholder="Comments" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" onclick="javascript:window.location.reload()" data-dismiss="modal">Close</button>
                        <button type="submit" id="Irr_charity_submit" name="Irr_charity_submit" class="btn btn-primary">Update</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

	<script>
        $(document).ready(function () {

            $('.irr_popup').on('change', function () {

                var irr = $('#irr_data').val();

                if(irr == 1){

                $('#irr_popup').modal('show');

				// var data = this.getAttribute('data-type');

                // console.log(data);

                // $('#approve_id2').val(data);

                }
                
            });
        });
    </script>




<!-- Amount period -->
<div class="modal fade" id="amount_popup" tabindex="-1" data-keyboard="false" data-backdrop="static" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">

            <div class="modal-content">

                <form name="form" method="POST">

                    <div class="modal-body">

			<div class="col-lg-12">

<div class="col-lg-6">

    <div class="form-group">

        <label for="draw_attach">Amount</label>
        <input type = "hidden" class="form-control" name="amount_old" value="<?php if(isset($_GET['id'])){echo $rowupd->amount;} ?>">
        <input type = "number" class="form-control" name="amount" id="amount" value="<?php if(isset($_GET['id'])){echo $rowupd->amount;} ?>" required>

    </div>

</div>





</div>
						<div class="form-group">
                            <label>Comments</label>
							<textarea name="message" id="message"  class="form-control" rows="3" autocomplete="off" placeholder="comments" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" onclick="javascript:window.location.reload()" data-dismiss="modal">Close</button>
                        <button type="submit" id="Amount" name="Amount" class="btn btn-primary">Update</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

	<script>
        $(document).ready(function () {

            $('.amount_change_popup').on('change', function () {

                var amount = $('#amount_change_data').val();

                if(amount == 1){

                $('#amount_popup').modal('show');

				// var data = this.getAttribute('data-type');

                // console.log(data);

                // $('#approve_id2').val(data);

                }
                
            });
        });
    </script>






<!-- Inf period -->
<div class="modal fade" id="inf_period_popup" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">

                <form name="form" method="POST">

                    <div class="modal-body">

                    <div class="col-lg-12">

		<div class="col-lg-5">
        <input type = "hidden" name="charity_subtype_old" value="<?php if(isset($_GET['id'])){echo $rowupd->charity_subtype;} ?>">
    <div class="form-group"> <label for="project_name">Charity Sub Type</label> 

        <select name="charity_subtype" id="charity_subtype_ini" class="form-control" onchange="charity_subtype_change_ini()" required>



              <?php

                if(isset($_GET['id'])) { ?>
                <option value= "<?php echo $rowupd->charity_subtype ?>" >
					<?php if(($rowupd->charity_subtype) == 1){ echo "Infinity" ;}else if(($rowupd->charity_subtype)== 2){echo "Fixed" ;} ?>
				</option>
                <?php if(($rowupd->charity_subtype) == 1){?>
					<option value="2">Fixed</option>
			    <?php }else{ ?>
					<option value="1">Infinity</option>
				<?php } ?>
                <?php }else{ ?>

				

              <option value="">Select Charity Sub Type</option>

              <option value="2">Fixed</option>
              <option value="1">Infinity</option>

<?php } ?>
        </select>

    </div>

</div>

        </div>

		<?php if((isset($_GET['id'])) && (($rowupd->charity_type) == 1)) { ?>
			<div class="col-lg-12 charity_subtype">
									<?php }else { ?>
										<div class="col-lg-12 charity_subtype" style="display: none">
								<?php }?>

<div class="col-lg-3">
<input type = "hidden" name="from_date_old" value="<?php if(isset($_GET['id'])){echo $rowupd->from_date;} ?>">
    <div class="form-group"> 

        <label for="drawing_name">From Date</label> 

        <input type = "date" class="form-control" name="from_date" id="from_date" value="<?php if(isset($_GET['id'])){echo $rowupd->from_date;} ?>" disabled>

    </div>

</div>
<?php if((isset($_GET['id'])) && (($rowupd->to_date) != '0000-00-00')) { ?>
	<div class="col-lg-3 infinity">
									<?php }else { ?>
										<div class="col-lg-3 infinity" style="display: none">
								<?php }?>

    <div class="form-group">
    <input type = "hidden" name="to_date_old" value="<?php if(isset($_GET['id'])){echo $rowupd->to_date;} ?>">
        <label for="drawing_desc">To Date</label> 

        <input type = "date" class="form-control" name="to_date" id="to_date" onchange="date_check()" value="<?php if(isset($_GET['id'])){echo $rowupd->to_date;} ?>" disabled>

    </div>

</div>

<div class="col-lg-3">
<input type = "hidden" name="amount" value="<?php if(isset($_GET['id'])){echo $rowupd->amount;} ?>">
    <div class="form-group">

        <label for="draw_attach">Amount</label>

        <input type = "number" class="form-control" name="amount" id="amount" value="<?php if(isset($_GET['id'])){echo $rowupd->amount;} ?>" disabled>

    </div>

</div>



<div class="col-lg-3">

<input type = "hidden" name="mode_old" value="<?php if(isset($_GET['id'])){echo $rowupd->mode;} ?>">

    <div class="form-group"> <label for="project_name">Mode</label> 

        <select name="mode" id="mode" class="form-control" disabled>

			<?php
			 if(isset($_GET['id'])) { ?>
                <option value= "<?php echo $rowupd->mode ?>" >
					<?php if(($rowupd->mode) == 1){ echo "Monthly" ;}else if(($rowupd->mode)== 2){echo "Yearly" ;} ?>
				</option>

                <?php } ?>

              <option value="0">Select Mode</option>

              <option value="1">Monthly</option>
              <option value="2">Yearly</option>


        </select>

    </div>

</div>

</div>
						<div class="form-group">
                            <label>Comments</label>
							<textarea name="message" id="message"  class="form-control" rows="3" autocomplete="off" placeholder="Comments" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" onclick="javascript:window.location.reload()" data-dismiss="modal">Close</button>
                        <button type="submit" id="Infinite" name="Infinite" class="btn btn-primary">Update</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

	<script>
        $(document).ready(function () {

            $('.inf_period_popup').on('change', function () {

                var period = $('#inf_period_data').val();

                if(period == 1){

                $('#inf_period_popup').modal('show');

				// var data = this.getAttribute('data-type');

                // console.log(data);

                // $('#approve_id2').val(data);

                }
                
            });
        });
    </script>


<!-- Fix period -->
<div class="modal fade" id="fix_period_popup" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">

                <form name="form" method="POST">

                    <div class="modal-body">

                    <div class="col-lg-12">

		<div class="col-lg-5">
        <input type = "hidden" name="charity_subtype_old" value="<?php if(isset($_GET['id'])){echo $rowupd->charity_subtype;} ?>">
    <div class="form-group"> <label for="project_name">Charity Sub Type</label> 

        <select name="charity_subtype" id="charity_subtype_fix" class="form-control" onchange="charity_subtype_change_fix()" required>



              <?php

                if(isset($_GET['id'])) { ?>
                <option value= "<?php echo $rowupd->charity_subtype ?>" >
					<?php if(($rowupd->charity_subtype) == 1){ echo "Infinity" ;}else if(($rowupd->charity_subtype)== 2){echo "Fixed" ;} ?>
				</option>
                <?php if(($rowupd->charity_subtype) == 1){?>
					<option value="2">Fixed</option>
			    <?php }else{ ?>
					<option value="1">Infinity</option>
				<?php } ?>
                <?php }else{ ?>

				

              <option value="">Select Charity Sub Type</option>

              <option value="2">Fixed</option>
              <option value="1">Infinity</option>

<?php } ?>
        </select>

    </div>

</div>

        </div>

		<?php if((isset($_GET['id'])) && (($rowupd->charity_type) == 1)) { ?>
			<div class="col-lg-12 charity_subtype">
									<?php }else { ?>
										<div class="col-lg-12 charity_subtype" style="display: none">
								<?php }?>

<div class="col-lg-3">
<input type = "hidden" name="from_date_old" value="<?php if(isset($_GET['id'])){echo $rowupd->from_date;} ?>">
    <div class="form-group"> 

        <label for="drawing_name">From Date</label> 

        <input type = "date" class="form-control" name="from_date" id="from_date" value="<?php if(isset($_GET['id'])){echo $rowupd->from_date;} ?>" disabled>

    </div>

</div>
<?php if((isset($_GET['id'])) && (($rowupd->to_date) != '0000-00-00')) { ?>
	<div class="col-lg-3 infinity">
									<?php }else { ?>
										<div class="col-lg-3 infinity" style="display: none">
								<?php }?>

    <div class="form-group">
    <input type = "hidden" name="to_date_old" value="<?php if(isset($_GET['id'])){echo $rowupd->to_date;} ?>">
        <label for="drawing_desc">To Date</label> 

        <input type = "date" class="form-control" name="to_date" id="to_date" min='<?php if(isset($_GET['id'])){echo $rowupd->from_date;} ?>' value="<?php if(isset($_GET['id'])){echo $rowupd->to_date;} ?>" required>

    </div>

</div>

<div class="col-lg-3">
<input type = "hidden" name="amount_old" value="<?php if(isset($_GET['id'])){echo $rowupd->amount;} ?>">
    <div class="form-group">

        <label for="draw_attach">Amount</label>

        <input type = "number" class="form-control" name="amount" id="amount" value="<?php if(isset($_GET['id'])){echo $rowupd->amount;} ?>" disabled>

    </div>

</div>



<div class="col-lg-3">

<input type = "hidden" name="mode_old" value="<?php if(isset($_GET['id'])){echo $rowupd->mode;} ?>">
    <div class="form-group"> <label for="project_name">Mode</label> 

        <select name="mode" id="mode" class="form-control" disabled>

			<?php
			 if(isset($_GET['id'])) { ?>
                <option value= "<?php echo $rowupd->mode ?>" >
					<?php if(($rowupd->mode) == 1){ echo "Monthly" ;}else if(($rowupd->mode)== 2){echo "Yearly" ;} ?>
				</option>

                <?php } ?>



              <option value="0">Select Mode</option>

              <option value="1">Monthly</option>
              <option value="2">Yearly</option>


        </select>

    </div>

</div>

</div>
						<div class="form-group">
                            <label>Comments</label>
							<textarea name="message" id="message"  class="form-control" rows="3" autocomplete="off" placeholder="Comments" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" onclick="javascript:window.location.reload()" data-dismiss="modal">Close</button>
                        <button type="submit" id="Fix" name="Fix" class="btn btn-primary">Update</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

	<script>
        $(document).ready(function () {

            $('.fix_period').on('change', function () {

                var period = $('#fix_period_data').val();

                if(period == 1){

                $('#fix_period_popup').modal('show');

				// var data = this.getAttribute('data-type');

                // console.log(data);

                // $('#approve_id2').val(data);

                }
                
            });
        });
    </script>
<script>

function charity_type_change(){

var charity_type = $('#charity_type').val();
if(charity_type == '1'){
$(".charity_type").css("display","block")
}else if(charity_type == '2'){
    $(".charity_type").css("display","none")
	$(".charity_subtype").css("display","none")
	document.getElementById('charity_subtype').value = ''
	document.getElementById('from_date').value = ''
	document.getElementById('to_date').value = ''
	document.getElementById('mode').value = ''
	document.getElementById('amount').value = ''
}else{
	document.getElementById('charity_subtype').value = ''
	document.getElementById('from_date').value = ''
	document.getElementById('to_date').value = ''
	document.getElementById('mode').value = ''
	document.getElementById('amount').value = ''
    $(".charity_type").css("display","none") 
	$(".charity_subtype").css("display","none")
}

}
function charity_subtype_change(){

var charity_subtype = $('#charity_subtype').val();
console.log(charity_subtype);
if(charity_subtype == 1){
	document.getElementById('to_date').value = ''
$(".charity_subtype").css("display","block")
$(".infinity").css("display","none")
}else if(charity_subtype == 2){
    $(".charity_subtype").css("display","block")
	$(".infinity").css("display","block")
}else{
    $(".charity_subtype").css("display","none") 
	document.getElementById('to_date').value = ''
}

}
function charity_type_change_irr(){

var charity_type = $('#charity_type_irr').val();
if(charity_type == '1'){
$(".charity_type").css("display","block")
}else if(charity_type == '2'){
    $(".charity_type").css("display","none")
	$(".charity_subtype").css("display","none")
	document.getElementById('charity_subtype').value = ''
	document.getElementById('from_date').value = ''
	document.getElementById('to_date').value = ''
	document.getElementById('mode').value = ''
	document.getElementById('amount').value = ''
}else{
	document.getElementById('charity_subtype').value = ''
	document.getElementById('from_date').value = ''
	document.getElementById('to_date').value = ''
	document.getElementById('mode').value = ''
	document.getElementById('amount').value = ''
    $(".charity_type").css("display","none") 
	$(".charity_subtype").css("display","none")
}

}
function charity_subtype_change_irr(){

var charity_subtype = $('#charity_subtype_irr').val();
console.log(charity_subtype);
if(charity_subtype == 1){
	document.getElementById('to_date').value = ''
$(".charity_subtype").css("display","block")
$(".infinity").css("display","none")
}else if(charity_subtype == 2){
    $(".charity_subtype").css("display","block")
	$(".infinity").css("display","block")
}else{
    $(".charity_subtype").css("display","none") 
	document.getElementById('to_date').value = ''
}

}
function charity_subtype_change_fix(){

var charity_subtype = $('#charity_subtype_fix').val();
if(charity_subtype == 1){
	document.getElementById('to_date').value = ''
$(".charity_subtype").css("display","block")
$(".infinity").css("display","none")
}else if(charity_subtype == 2){
    $(".charity_subtype").css("display","block")
	$(".infinity").css("display","block")
}else{
    $(".charity_subtype").css("display","none") 
	document.getElementById('to_date').value = ''
}

}
function charity_subtype_change_ini(){

var charity_subtype = $('#charity_subtype_ini').val();
if(charity_subtype == 1){
	document.getElementById('to_date').value = ''
$(".charity_subtype").css("display","block")
$(".infinity").css("display","none")
}else if(charity_subtype == 2){
    $(".charity_subtype").css("display","block")
	$(".infinity").css("display","block")
}else{
    $(".charity_subtype").css("display","none") 
	document.getElementById('to_date').value = ''
}

}
// function fix_period(){

// var period = $('#fix_period_data').val();

// if(period == 1) {
//     $(".fix_period_hide").css("display","block")
//     $("#charity_subtype, #from_date, #to_date, #amount, #mode").removeAttr("disabled", false);
// }else if(period == 2){
// 	$(".fix_period_hide").css("display","none")
//     $("#charity_subtype, #from_date, #to_date, #amount, #mode").prop("disabled", true); 
// }else{
//     $(".fix_period_hide").css("display","none")
//     $("#charity_subtype, #from_date, #to_date, #amount, #mode").prop("disabled", true);
// }
// }
// function inf_period(){

// var period = $('#inf_period_data').val();

// if(period == 1) {
//     $(".inf_period_hide").css("display","block")
//     $("#charity_subtype, #from_date, #to_date, #amount, #mode").removeAttr("disabled", false);
// }else if(period == 2){
// 	$(".inf_period_hide").css("display","none")
//     $("#charity_subtype, #from_date, #to_date, #amount, #mode").prop("disabled", true); 
// }else{
//     $(".inf_period_hide").css("display","none")
//     $("#charity_subtype, #from_date, #to_date, #amount, #mode").prop("disabled", true);
// }
// }
// function amount_change(){

// var amount = $('#amount_change_data').val();

// if(amount == 1) {
//     $(".amount_hide").css("display","block")
//     $("#from_date, #to_date, #amount, #mode").removeAttr("disabled", false);
// }else if(amount == 2){
// 	$(".amount_hide").css("display","none")
//     $("#from_date, #to_date, #amount, #mode").prop("disabled", true); 
// }else{
//     $(".inf_period_hide").css("display","none")
//     $("#from_date, #to_date, #amount, #mode").prop("disabled", true);
// }
// }
// function irr_charity(){

// var irr = $('#irr_data').val();

// if(irr == 1) {
//     $(".irr_hide").css("display","block")
//     $("#charity_type").removeAttr("disabled", false);
// }else if(irr == 2){
// 	$(".irr_hide").css("display","none")
//     $("#charity_type").prop("disabled", true); 
// }else{
//     $(".irr_hide").css("display","none")
//     $("#charity_type").prop("disabled", true);
// }
// }
// function reg_charity(){

// var reg = $('#reg_data').val();

// if(reg == 1) {
//     $(".reg_hide").css("display","block")
//     $("#charity_type,#charity_subtype,#from_date, #to_date, #amount, #mode").removeAttr("disabled", false);
// }else if(reg == 2){
// 	$(".reg_hide").css("display","none")
//     $("#charity_type,#charity_subtype,#from_date, #to_date, #amount, #mode").prop("disabled", true); 
// }else{
//     $(".reg_hide").css("display","none")
//     $("#charity_type,#charity_subtype,#from_date, #to_date, #amount, #mode").prop("disabled", true);
// }
// }
// function terminate(){

// var terminate = $('#terminate_data').val();

// if(terminate == 1) {
//     $(".terminate_hide").css("display","block")
// }else if(terminate == 2){
// 	$(".terminate_hide").css("display","none")
// }else{
//     $(".terminate_hide").css("display","none")
// }
// }
// function reopen(){

// var reopen = $('#reopen_data').val();

// if(reopen == 1) {
//     $(".reopen_hide").css("display","block")
// }else if(reopen == 2){
// 	$(".reopen_hide").css("display","none")
// }else{
//     $(".reopen_hide").css("display","none")
// }
// }
</script>
<!-- <script>

window.onload = function()
    {
        timedHide(document.getElementById('error_message'), 10);
        function timedHide(element, seconds)
    {
        if (element) {
            setTimeout(function() {
                element.style.display = 'none';
            }, seconds*1000);
        }
    }
    }
</script> -->
				<!-- /#page-wrapper -->

				<?php require_once('../../footer.php'); ?> </div>

				<!-- /#wrapper -->

				<!-- Metis Menu Plugin JavaScript -->

				<script src="../../js/metisMenu.min.js"></script>

				<!-- Custom Theme JavaScript -->

				<script src="../../js/startmin.js"></script>

				<!-- Check both the address same as billing_details -->

				

			</body>



			</html>
			<!-- 
            ::Page Nomenclature::

            # Module Name: Charity
            # Page Name: ch_add_approved.php
            # About Page: After charity final approved you can Modify some details.
        
            # Creation By: Subhankar Tripathy
            # Creation Date: 2023-02-09 

            # Modification By: 
            # Modification Date: 

            # Linked Page(s): ch_list.php
            # Database Tables: fin_charity_details,fin_charity_history
        -->