<?php require_once('../../auth.php'); ?>

<?php require_once('../../workflownotif.php'); ?>

<?php require_once('../../config.php'); 

$from=$_GET['from'];
?>

<?php
if(isset($_POST['approvedata1'])){ 
	$id=$_POST['approve1_id'];

    $message = mysqli_real_escape_string($con , $_POST['message']);

	$created_on = date('Y-m-d H:i:s');

	$user_id = $_SESSION['ERP_SESS_ID'];
	
    $upqry="UPDATE fin_charity_details SET status = '2',in_app_by = '$user_id',	in_app_time = '$created_on',in_app_desc = '$message' WHERE id =".$id;
    $sql1 = mysqli_query($con , $upqry);

    $created_by = $_SESSION['ERP_SESS_ID'];
	$req_no = 'NA';
	$apprv_id = 1;
	$created_id = $_SESSION['ERP_SESS_ID'];
	$stge = 'Initially Approved';
	$type_name = "Charity.";
	$amount = "NA";
	$last_id = $id;

	
	$msg = "Charity Pending for Final Approval";
	
	$page_url = "finance/charity/ch_view.php?p_id=$id";

	sendWfnotification($con,$msg, $last_id, $type_name, $req_no, $amount, $apprv_id, $page_url, $created_id);

    if($from == 1){

        echo "<script>window.location.href = 'ch_list.php'</script>";
    
        }else if($from == 2){
    
            echo "<script>window.location.href = '../../approvals/pendingapprovals.php'</script>";
        }
}
	?>
    <?php
    if(isset($_POST['approvedata'])){

        $id=$_POST['approve_id2'];

        $message = mysqli_real_escape_string($con , $_POST['message']);

        $created_on = date('Y-m-d H:i:s');

        $user_id = $_SESSION['ERP_SESS_ID'];
        
        $upqry="UPDATE fin_charity_details SET status = '1',app_by = '$user_id',app_time = '$created_on',app_desc = '$message' WHERE id =".$id;
        $sql1 = mysqli_query($con , $upqry);

        $result = mysqli_query($con,"SELECT * FROM fin_charity_details ORDER BY `id` DESC");
        $fetch=mysqli_fetch_object($result);
    
        $created_by = $_SESSION['ERP_SESS_ID'];
        $req_no = 'NA';
        $apprv_id = $fetch->created_by;
        $created_id = $_SESSION['ERP_SESS_ID'];
        $stge = 'Approved';
        $type_name = "Charity.";
        $amount = "NA";
        $last_id = $id;
    
        
        $msg = "Charity was Approved.";
       
        $page_url = "finance/charity/ch_view.php?p_id=$id";
    
        sendWfnotification($con,$msg, $last_id, $type_name, $req_no, $amount, $apprv_id, $page_url, $created_id);
    
        if($from == 1){

        echo "<script>window.location.href = 'ch_list.php'</script>";
    
        }else if($from == 2){
    
            echo "<script>window.location.href = '../../approvals/pendingapprovals.php'</script>";
        }
}
	?>
<?php
if(isset($_POST['rejectdata'])){

	$id=$_POST['reject_id'];

    $message = mysqli_real_escape_string($con , $_POST['message']);

	$created_on = date('Y-m-d H:i:s');

	$user_id = $_SESSION['ERP_SESS_ID'];

	$upqry="UPDATE fin_charity_details SET status = '3',cancel_by = '$user_id',cancel_time = '$created_on',cancel_desc = '$message' WHERE id =".$id;
    $sql1 = mysqli_query($con , $upqry);

    $result = mysqli_query($con,"SELECT * FROM fin_charity_details ORDER BY `id` DESC");
    $fetch=mysqli_fetch_object($result);

    $created_by = $_SESSION['ERP_SESS_ID'];
	$req_no = 'NA';
	$apprv_id = $fetch->created_by;
	$created_id = $_SESSION['ERP_SESS_ID'];
	$stge = 'Cancelled';
	$type_name = "Charity.";
	$amount = "NA";
	$last_id = $id;

	
	$msg = "Charity Cancelled";
	
	$page_url = "finance/charity/ch_view.php?p_id=$id";

	sendWfnotification($con,$msg, $last_id, $type_name, $req_no, $amount, $apprv_id, $page_url, $created_id);
   
	if($from == 1){

        echo "<script>window.location.href = 'ch_list.php'</script>";
    
        }else if($from == 2){
    
            echo "<script>window.location.href = '../../approvals/pendingapprovals.php'</script>";
        }
}
	?>
	<?php
if(isset($_POST['recheckdata'])){

	$id=$_POST['recheck_id'];

    $recheck_stage=$_POST['recheck_stage'];

    $message = mysqli_real_escape_string($con , $_POST['message']);

	$created_on = date('Y-m-d H:i:s');

	$user_id = $_SESSION['ERP_SESS_ID'];

	$upqry="UPDATE fin_charity_details SET status = '4' WHERE id =".$id;
    $sql1 = mysqli_query($con , $upqry);

    $charityadd = mysqli_query($con, "INSERT INTO `fin_charity_history` (`charity_id`, `field`,`pre_val`,`new_val`,`datetime`,`modify_by`,`remarks`) VALUES 
    ('$id', 'recheck','$recheck_stage','1','$created_on','$user_id','$message')");

    $result = mysqli_query($con,"SELECT * FROM fin_charity_details ORDER BY `id` DESC");
    $fetch=mysqli_fetch_object($result);

    $created_by = $_SESSION['ERP_SESS_ID'];
    $req_no = 'NA';
    $apprv_id = $fetch->created_by;
    $created_id = $_SESSION['ERP_SESS_ID'];
    $stge = 'Recheck';
    $type_name = "Charity";
    $amount = "NA";
    $last_id = $id;

    
    $msg = "Kindly Recheck the Charity";
    
    $page_url = "finance/charity/ch_view.php?p_id=$id";

    sendWfnotification($con,$msg, $last_id, $type_name, $req_no, $amount, $apprv_id, $page_url, $created_id);

if($from == 1){

    echo "<script>window.location.href = 'ch_list.php'</script>";

    }else if($from == 2){

        echo "<script>window.location.href = '../../approvals/pendingapprovals.php'</script>";
    }
	
}
	?>


<!DOCTYPE html>

<html lang="en">

<head>

	<meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>View Details: Suryam Group</title>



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

        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>

        <![endif]-->

		

		 <!-- jQuery -->

        <script src="../../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

        <script src="../../js/bootstrap.min.js"></script>

		

		<link rel="shortcut icon" href="../../images/favicon.png" />

<!--Clock-->

<script src="../../js/clock.js" type="text/javascript"></script>

<!--//Clock-->

<script>

$(document).ready(function() { 

  startclock ();

})

</script>

</head>

<body>

<div id="wrapper">

	<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">

               

			   <?php require_once('../../header.php'); // include Header Portion ?>

               

			   <?php require_once('../../menu.php'); // include Menu Portion ?>

              

            </nav>
            <?php	

$id=$_GET['p_id'];

$query = mysqli_query($con,"SELECT * FROM fin_charity_details WHERE id = $id");

$fetch = mysqli_fetch_object($query);

$creditor = mysqli_query($con,"SELECT * FROM prj_creditor WHERE id = $fetch->creditor_id");
$creditordet = mysqli_fetch_object($creditor);
?>	
            <div id="page-wrapper">

            	<div class="row">
        
                    <div class="col-lg-12">

                       <center> <h4 class="page-header" style="padding:5px;background:#dff0d8">  <?php 
$status_data = mysqli_query($con,"SELECT * FROM fin_charity_details_message WHERE charity_id = $fetch->id");
$status = mysqli_fetch_object($status_data);

if(($fetch->status) == 0 ) { echo "<b style='color:orange'>Pending</b>";}
else if((($fetch->status) == 1 ) && (($fetch->is_close) == 0 )) { echo "<b style='color:green'>Approved</b>" ;}
else if(($fetch->status) == 2 ) { echo "<b style='color:brown'>Initially Approved</b>" ;}
else if(($fetch->status) == 4 ) { echo "<b style='color:#0b86f1'>Recheck</b>" ;}
else if((($fetch->status) == 1 ) && (($fetch->is_close) == 1 )) { echo "<b style='color:red'>Closed</b>" ;}
else if(($fetch->status) == 3 ) { echo "<b style='color:red'>Cancelled</b>" ;}
?></h4></center>

                    </div>

                    <!-- /.col-lg-12 -->

                </div>



                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here -->    

		<span style="float:right;">
         <?php if($from != ''){?>
		<a onClick="<?php echo 'javascript:history.go(-1)'?>" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
         <?php } ?>
		</span>	   

<fieldset>

<div class="col-lg-12">
 <div class="col-lg-5">
	           <legend><h5><b>Charity Details :-</b></h5></legend>
</div>
</div>
<div class="col-lg-12">

			<div class="col-lg-3">	

            <div class="form-group">

                <label for="inpro">Person/Organization : </label>

               <?php echo $creditordet->companynm; ?> 

			</div>

			</div>
      <div class="col-lg-3">				

<div class="form-group">

  <label for="jureq">Location : </label>

  <?php echo $creditordet->bilattn; ?> 

</div>

</div>
<div class="col-lg-3">	

<div class="form-group">

  <label for="inpro">Address : </label>

  <?php echo $creditordet->biladd; ?> 

 </div>

</div>

<div class="col-lg-3">	

<div class="form-group">

  <label for="inpro">Contact : </label>

  <?php echo $creditordet->bilphone; ?> 

 </div>

</div>
<div class="col-lg-3">	

<div class="form-group">

  <label for="inpro">Charity Type : </label>

  <?php if(($fetch->charity_type) == 1){ echo "Regular Charity" ;}else if(($fetch->charity_type)== 2){echo "Irregular Charity" ;} ?>
 </div>

</div>
<?php
if(($fetch->charity_type) == 1){?>
<div class="col-lg-3">	

<div class="form-group">

  <label for="inpro">Charity Sub Type : </label>

  <?php if(($fetch->charity_subtype) == 1){ echo "Infinity" ;}else if(($fetch->charity_subtype)== 2){echo "Fixed" ;} ?>


 </div>

</div>

<div class="col-lg-3">	

<div class="form-group">

  <label for="inpro">From Date: </label>

  <?php 
if(($fetch->from_date) != '0000-00-00'){
	$newDate = date("d-m-Y", strtotime($fetch->from_date));  
   echo $newDate;
}?>

 </div>

</div>
<?php
if(($fetch->charity_subtype) == 2){?>
<div class="col-lg-3">	

<div class="form-group">

  <label for="inpro">To Date : </label>

  <?php 
  
    $newDate = date("d-m-Y", strtotime($fetch->to_date));  
    echo $newDate; 
  ?> 

 </div>
<?php }?>
</div>
<div class="col-lg-3">	

<div class="form-group">

  <label for="inpro">Amount : </label>

   <?php echo '₹'. $fetch->amount; ?> 

 </div>

</div>
<div class="col-lg-3">	

<div class="form-group">

  <label for="inpro">Mode : </label>

  <?php if(($fetch->mode) == 1){ echo "Monthly" ;}else if(($fetch->mode)== 2){echo "Yearly" ;} ?>

 </div>

</div>
<?php } ?>
<!-- <div class="col-lg-8">	

<div class="form-group">

  <label for="inpro">Remarks : </label>

  <?php echo $fetch->message ?>

 </div>

</div> -->
<div class="col-lg-12">
<div class="col-lg-9">

   </div>
<div class="col-lg-3">
    <div style="float:right;">
<?php if((($fetch->status) == 0) && (in_array($_SESSION['ERP_SESS_ID'], array("43")))){?>
    <button class="btn btn-warning btn-xs approve_stage1" data-type="<?php echo $fetch->id ?>">Initial Approve</button>
    <button style="text-decoration:none;" data-type="<?php echo $fetch->id ?>" data-interest="0" class="btn btn-primary btn-xs recheck"><b>Recheck</b></button>
    <button style="text-decoration:none;" data-type="<?php echo $fetch->id ?>" class="btn btn-danger btn-xs reject"><b>Cancel</b></button>
	<?php }else if((($fetch->status) == 2) && (in_array($_SESSION['ERP_SESS_ID'], array("1")))){?>     
        <button class="btn btn-warning btn-xs approve_2nd" data-type="<?php echo $fetch->id ?>">Approve</button>
    <button style="text-decoration:none;" data-type="<?php echo $fetch->id ?>" data-interest="2" class="btn btn-primary btn-xs recheck"><b>Recheck</b></button>
    <button style="text-decoration:none;" data-type="<?php echo $fetch->id ?>" class="btn btn-danger btn-xs reject"><b>Cancel</b></button>
    <?php } ?>
</div>
    </div>
   
    
</fieldset>


<br>




 <!--row ends here-->

          
          
    <div class="row" style="padding: 0px 30px 0px;">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-body">
            <div class="panel panel-success">
            <div class="panel-heading">
            <b>Entry/Cancel/Approvals :</b> 
            </div>
            <div class="panel-body">
            <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12">
            <div class="form-group">

            <table class="table table-bordered table-hover">
            <thead>
            <tr class="success">
            <th scope="col">Stage</th>
            <th scope="col">By</th>
            <th scope="col">Message/Instructions</th>
            <th scope="col">Date</th>
            <th scope="col">Time</th>
            </tr>
            </thead>
            <tbody>

            <?php
            $created = mysqli_query($con,"SELECT * FROM mstr_emp  WHERE id = '$fetch->created_by'");
            $created_data = mysqli_fetch_object($created);
            $timestamp_create = strtotime($fetch->created_on);
            $date_create = date('d-m-Y', $timestamp_create);
            $time_create = date('g:i A', $timestamp_create);
            ?>

            <tr>
            <th scope="row">Entry</th>
            <td><?php echo $created_data->fullname; ?></td>
            <td><?php echo $fetch->message; ?></td>
            <td><?php echo $date_create; ?></td>
            <td><?php echo $time_create; ?></td>
            </tr>


            <?php
            if((($fetch->status) == 1) OR (($fetch->status) == 2)) {
            $prj_name = mysqli_query($con,"SELECT * FROM mstr_emp  WHERE id = '$fetch->in_app_by'");
            $f_prj_name = mysqli_fetch_object($prj_name);
            $timestamp = strtotime($fetch->in_app_time);
            $date = date('d-m-Y', $timestamp);
            $time = date('g:i A', $timestamp);
            ?>

            <tr>
            <th scope="row"><?php if(($f_prj_name->fullname) != ''){echo "Initial Approval" ;}?></th>
            <td><?php echo $f_prj_name->fullname; ?></td>
            <td><?php echo $fetch->in_app_desc; ?></td>
            <td><?php echo $date; ?></td>
            <td><?php echo $time; ?></td>
            </tr>
            <?php } if(($fetch->status) == 1) {
            $prj_name_2 = mysqli_query($con,"SELECT * FROM mstr_emp  WHERE id = '$fetch->app_by'");
            $f_prj_name_2 = mysqli_fetch_object($prj_name_2);
            $timestamp1 = strtotime($fetch->app_time);
            $date1 = date('d-m-Y', $timestamp1);
            $time1 = date('g:i A', $timestamp1);
            ?>
            <tr>
            <th scope="row"><?php if(($f_prj_name_2->fullname) != ''){echo "Final Approval" ;}?></th>
            <td><?php echo $f_prj_name_2->fullname; ?></td>
            <td><?php echo $fetch->app_desc; ?></td>
            <td><?php echo $date1; ?></td>
            <td><?php echo $time1; ?></td>
            </tr>
            <?php }else if(($fetch->status) == 3){ 
            $cancel_status = mysqli_query($con,"SELECT * FROM mstr_emp  WHERE id = '$fetch->cancel_by'");
            $cancel = mysqli_fetch_object($cancel_status);
            $timestampc = strtotime($fetch->cancel_time);
            $datec = date('d-m-Y', $timestampc);
            $timec = date('g:i A', $timestampc);
            ?>
            <tr>
            <th scope="row"><?php if(($cancel->fullname) != ''){echo "Cancelled" ;}?></th>
            <td><?php echo $cancel->fullname; ?></td>
            <td><?php echo $fetch->cancel_desc; ?></td>
            <td><?php echo $datec; ?></td>
            <td><?php echo $timec; ?></td>
            </tr>
            <?php } ?>
            </tbody>
            </table>
            </div>
            </div>
            </div>
            </div>
            </div>
      
                     
        
           <div class="panel panel-danger">
                 <div class="panel-heading">
                 <b>Modify History :</b> 
            </div>
                    <div class="row">
                       <div class="col-lg-12 col-md-12 col-sm-12">
                     <div class="panel-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-hover">
                                                <thead> 
        											<tr class="danger"> 
                                                        <th scope="col">Sl No</th>
                                                        <th scope="col">Field Name</th>
                                                        <th scope="col">Changes</th>
                                                        <th scope="col">Changes By</th>
                                                        <th scope="col">Date & Time</th>
                                                        <th scope="col">Remarks</th>
        											</tr> 
        										</thead> 
                                                <tbody>

                <?php
               $result = mysqli_query($con,"SELECT * FROM `fin_charity_history` where charity_id = $id ORDER BY `datetime` DESC"); 

                $i=1;
                while($fetch_history=mysqli_fetch_object($result))
                {
                ?>
        	                                    <tr> 
        												<td><?php echo $i; ?></td> 
        												
        												<td><?php
                                                        if($fetch_history->field == 'charity_type'){
                                                            echo 'Charity Type';}
                                                            else if($fetch_history->field == 'charity_subtype'){
                                                            echo 'Charity Sub Type';}else if($fetch_history->field == 'mode') {
                                                            echo 'Mode';}else if($fetch_history->field == 'from_date'){   
                                                            echo 'From Date';}else if($fetch_history->field == 'to_date'){   
                                                            echo 'To Date';}else if($fetch_history->field == 'amount'){   
                                                            echo 'Amount';}else if($fetch_history->field == 'is_close'){   
                                                            echo 'Status';}else if($fetch_history->field == 'approve_stage'){   
                                                            echo 'Status';}else if($fetch_history->field == 'reopen'){   
                                                            echo 'Status';}else if($fetch_history->field == 'recheck'){   
                                                            echo 'Status';}
                                                        ?></td> 
                                                        <td>
                                                        <?php
                                                        if($fetch_history->field == 'charity_type' && $fetch_history->pre_val == 1){
                                                        echo 'Regular Charity';}else if($fetch_history->field == 'charity_type' && $fetch_history->pre_val == 2){
                                                        echo 'Irregular Charity';}else if($fetch_history->field == 'charity_subtype' && $fetch_history->pre_val == 1){
                                                        echo 'Infinity';}else if($fetch_history->field == 'charity_subtype' && $fetch_history->pre_val == 2){
                                                        echo 'Fixed';}else if($fetch_history->field == 'mode' && $fetch_history->pre_val == 1) {
                                                        echo 'Monthly';}else if($fetch_history->field == 'mode' && $fetch_history->pre_val == 2){   
                                                        echo 'Yearly';}else if($fetch_history->field == 'is_close' && $fetch_history->pre_val == ''){
                                                        echo 'Approved';}else if($fetch_history->field == 'approve_stage' && $fetch_history->new_val == '1'){
                                                        echo 'Pending';}else if($fetch_history->field == 'approve_stage' && $fetch_history->new_val == '2'){
                                                        echo 'Initial Approved';}else if($fetch_history->field == 'reopen'){
                                                        echo 'Closed';}else if($fetch_history->field == 'recheck' && $fetch_history->pre_val == '0'){
                                                        echo 'Pending';}else if($fetch_history->field == 'recheck' && $fetch_history->pre_val == '2'){
                                                        echo 'Initial Approved';}else{ echo $fetch_history->pre_val ;} 
                                                        ?>
                                                            
                                                        =>  
                                                            <?php
                                                        if($fetch_history->field == 'charity_type' && $fetch_history->new_val == 1){
                                                        echo 'Regular Charity';}else if($fetch_history->field == 'charity_type' && $fetch_history->new_val == 2){
                                                        echo 'Irregular Charity';}else if($fetch_history->field == 'charity_subtype' && $fetch_history->new_val == 1){
                                                        echo 'Infinity';}else if($fetch_history->field == 'charity_subtype' && $fetch_history->new_val == 2){
                                                        echo 'Fixed';}else if($fetch_history->field == 'mode' && $fetch_history->new_val == 1) {
                                                        echo 'Monthly';}else if($fetch_history->field == 'mode' && $fetch_history->new_val == 2){   
                                                        echo 'Yearly';}else if($fetch_history->field == 'is_close' && $fetch_history->new_val == '1'){
                                                        echo 'closed(pending)';}else if($fetch_history->field == 'approve_stage' && $fetch_history->new_val == '1'){
                                                        echo 'Initial Approved';}else if($fetch_history->field == 'approve_stage' && $fetch_history->new_val == '2'){
                                                        echo 'Final Approved';}else if($fetch_history->field == 'reopen'){
                                                        echo 'Pending';}else if($fetch_history->field == 'recheck' && $fetch_history->new_val == '1'){
                                                        echo 'Recheck';}else { echo $fetch_history->new_val ;} 
                                                        ?></td> 
                                                        <td><?php $modify_name = mysqli_query($con,"SELECT * FROM mstr_emp  WHERE id = '$fetch_history->modify_by'");
                                                         $modify_name_data = mysqli_fetch_object($modify_name);
                                                         echo $modify_name_data->fullname; ?>
                                                         </td>
        												<td><?php
                                                        $newDate = date("d-m-Y g:i A", strtotime($fetch_history->datetime));  
                                                        echo $newDate; ?></td>
        												<td><?php echo $fetch_history->remarks; ?></td> 
        												
        										</tr> 
            <?php $i++; } ?>
           
                                                    </tbody>
                                                </table>
            
                                          
                                            <!-- /.table-responsive -->
                                        </div>
                                 </div>
                           </div>
                        </div>
                   </div>
        
        
               </div>
            </div>
        </div>
    </div>
 <!-- Approve 1st POP UP FORM (Bootstrap MODAL) -->
 <div class="modal fade" id="approve1modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <!-- <h5 class="modal-title" id="exampleModalLabel"> Approve And Reject Pop up </h5> -->
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form name="form"  onSubmit="if(!confirm('Do you want to Initially Approve this?')){return false;}" method="POST">

                    <div class="modal-body">

                        <input type="hidden" name="approve1_id" id="approve1_id">
						<div class="form-group">
                            <label>Message</label>
							<textarea name="message" id="message"  class="form-control" rows="3" autocomplete="off" placeholder="Message" required=""></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" id="approvedata1" name="approvedata1" class="btn btn-primary">Approve</button>
						<!-- <button type="submit" id="rejectdata" name="rejectdata" class="btn btn-danger">Reject</button> -->
                    </div>
                </form>

            </div>
        </div>
    </div>

	<script>
        $(document).ready(function () {

            $('.approve_stage1').on('click', function () {

                $('#approve1modal').modal('show');

                // $tr = $(this).closest('tr');

                // var data = $tr.children("td").map(function () {
                //     return $(this).text();
                // }).get();

				var data = this.getAttribute('data-type');

                $('#approve1_id').val(data);
                
            });
        });
    </script>
 <!-- Approve 2st POP UP FORM (Bootstrap MODAL) -->
 <div class="modal fade" id="approvemodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <!-- <h5 class="modal-title" id="exampleModalLabel"> Approve And Reject Pop up </h5> -->
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form name="form"  onSubmit="if(!confirm('Do you want to Final Approve this?')){return false;}" method="POST">

                    <div class="modal-body">

                        <input type="hidden" name="approve_id2" id="approve_id2">
						<div class="form-group">
                            <label>Message</label>
							<textarea name="message" id="message"  class="form-control" rows="3" autocomplete="off" placeholder="Message" required=""></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" id="approvedata" name="approvedata" class="btn btn-primary">Approve</button>
						<!-- <button type="submit" id="rejectdata" name="rejectdata" class="btn btn-danger">Reject</button> -->
                    </div>
                </form>

            </div>
        </div>
    </div>

	<script>
        $(document).ready(function () {

            $('.approve_2nd').on('click', function () {

                $('#approvemodal').modal('show');

                // $tr = $(this).closest('tr');

                // var data = $tr.children("td").map(function () {
                //     return $(this).text();
                // }).get();

				var data = this.getAttribute('data-type');

                console.log(data);

                $('#approve_id2').val(data);
                
            });
        });
    </script>
	<!-- Reject POP UP FORM (Bootstrap MODAL) -->
	<div class="modal fade" id="rejectmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <!-- <h5 class="modal-title" id="exampleModalLabel"> Approve And Reject Pop up </h5> -->
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form name="form" onSubmit="if(!confirm('Do you want to Cancel this?')){return false;}" method="POST">

                    <div class="modal-body">

                        <input type="hidden" name="reject_id" id="reject_id">
                        <div class="form-group">
                            <label>Message</label>
							<textarea name="message" id="message"  class="form-control" rows="3" autocomplete="off" placeholder="Message" required=""></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <!-- <button type="submit" id="approvedata" name="approvedata" class="btn btn-primary">Approve</button> -->
						<button type="submit" id="rejectdata" name="rejectdata" class="btn btn-danger">Cancel</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

	<script>
        $(document).ready(function () {

            $('.reject').on('click', function () {

                $('#rejectmodal').modal('show');

                // $tr = $(this).closest('tr');

                // var data = $tr.children("td").map(function () {
                //     return $(this).text();
                // }).get();

				var data = this.getAttribute('data-type');

                $('#reject_id').val(data);
                
            });
        });
    </script>	

	<!-- Recheck POP UP FORM (Bootstrap MODAL) -->
	<div class="modal fade" id="recheckmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <!-- <h5 class="modal-title" id="exampleModalLabel"> Approve And Reject Pop up </h5> -->
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form name="form" onSubmit="if(!confirm('Do you want to Recheck this?')){return false;}"  method="POST">

                    <div class="modal-body">

                    <input type="hidden" name="recheck_id" id="recheck_id">

                    <input type="hidden" name="recheck_stage" id="recheck_stage">
                    <div class="form-group">
                        <label>Message</label>
                        <textarea name="message" id="message"  class="form-control" rows="3" autocomplete="off" placeholder="Message" required=""></textarea>
                    </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <!-- <button type="submit" id="approvedata" name="approvedata" class="btn btn-primary">Approve</button> -->
						<button type="submit" id="recheckdata" name="recheckdata" class="btn btn-success">Recheck</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

	<script>
        $(document).ready(function () {

            $('.recheck').on('click', function () {

                $('#recheckmodal').modal('show');

                var data = this.getAttribute('data-type');

                var stage = this.getAttribute('data-interest');

                $('#recheck_stage').val(stage);

                $('#recheck_id').val(data);
                
            });
        });
    </script>	
<?php require_once('../../footer.php'); ?>





<!-- /#wrapper -->





<!-- Metis Menu Plugin JavaScript -->

        <script src="../../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../../js/startmin.js"></script>

</body>

</html>
<!-- 
            ::Page Nomenclature::

            # Module Name: Project under Master
            # Page Name: viewsubcategory.php
            # About Page: view Sub Category Data.
        
            # Creation By: Subhankar Tripathy
            # Creation Date: 2023-01-4

            # Modification By: 
            # Modification Date: 

            # Linked Page(s): 
            # Database Tables: prj_subcategory,prj_subcategory_message_history
        -->