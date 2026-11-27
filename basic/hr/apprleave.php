<?php require_once('../auth.php'); ?>
<?php //require_once('authSadmin.php'); ?>
<?php require_once('../config.php'); ?>

<?php 
if (isset($_GET['id'])) {
    $id=$_GET['id'];

    $qryy = mysqli_query($con,"SELECT x.*,y.`leave_balance`,y.`leave_used`,y.`paid_lv_balnc` FROM `hr_leave_application` x,`hr_leave_entitled` y WHERE x.`name_id`=y.`emp_id` AND x.`id`='$id'");

    $result = mysqli_fetch_object($qryy);
    
	$leave_used = $result->leave_used;
    $res = $result->leave_balance;
	$resu = $result->noof_paid_lv;
	$name_id = $result->name_id;
    $balnc = $result->paid_lv_balnc;

}


?>

<?php 

if (isset($_POST['approvel'])) {
    $id=$_GET['id'];


    $approval = $_POST['approval'];
    if ($approval == 'Approved') // This only for status 'approved'
    

      {
	
    $new_leave_balance = $res - $resu;
	$new_used = $leave_used + $resu; 
    $duration = $balnc - $resu;

		$leave_status_qry = mysqli_query($con,"UPDATE `hr_leave_application` SET `l_status`='$approval'  WHERE id=".$id);
	
	 // if ($approval == 'Approved') // This only for status 'approved'
	

  //    {
		$leave_entitled_qry = mysqli_query($con,"UPDATE `hr_leave_entitled` SET `leave_used`='$new_used', paid_lv_balnc ='$duration',
	`leave_balance`='$new_leave_balance' WHERE `emp_id`=".$name_id);
	
	//$upqry = mysqli_query($con,  $qry);

    if ($leave_entitled_qry)
	{

        // echo '<script>alert("Given Leave Status is Approved.")</script>';
        $msg ="Given Leave Status is $approval.";
        header("refresh:1;url=mngapproveleave.php");
    }
	
	  }
	
	if ($approval == 'Cancelled' || $approval == 'Pending')  {// This only for status 'Cancelled'
        $leave_status_qry = mysqli_query($con,"UPDATE `hr_leave_application` SET `l_status`='$approval' WHERE id=".$id);
		if ($leave_status_qry)
    {

        $msg ="Given Leave Status is $approval.";
        header("refresh:1;url=mngapproveleave.php");
    }
	}
	
		
}


?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Leave Approval : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="../images/favicon.png" />
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
<script>
    function test(){
    var leave_remain= document.forms["approve"]["leave_remain"];
    var leave_duration= document.forms["approve"]["leave_duration"];
        //var leave_remain = $("#leave_remain").val();
        //

        if(parseInt(leave_remain.value) < parseInt(leave_duration.value)){
            alert("leave Can't be Approved Due To Insufficient Leave Balance")
           leave_remain.focus();
            return false;
        }
        else{
            return true;
        }


}
    


</script>
 


    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
           

            <div id="page-wrapper">
				 <div class="row">
                    <div class="col-lg-12">
                        <span style="float:right;"><button onClick='javascript:window.location.href="mngapproveleave.php"; return false;' class="btn btn-primary btn-xs"><strong>Back</strong></button></span>
                        <h4 class="page-header">Leave Approval</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>";  } ?>
                <form name="approve" method="post" onsubmit="return test()">
                     <div class="col-lg-12">
                    
                  <div class="col-lg-4">

                                <div class="form-group">
                                    <label for="approval">Approval</label>
                                    <select name="approval" id="approval" class="form-control">
                                        <?php 
                                        if (isset($_GET['id'])) {

                                            echo '<option value="'. $result->l_status .'">'. $result->l_status .'</option> ';
                                            
                                        }


                                        ?> 
                                    
                                    <option value="">--Select--</option>
                                    <option value="Approved">Approved</option>
                                    <option value="Cancelled">Cancelled</option>
                                   
                                    </select>

                                </div>
                            </div>
                            <div class="col-lg-2">
                             <div class="form-group">
                                <label for="leave_remain">Leave Remaining</label>
                                
                                   <input type="text" name="leave_remain" id="leave_remain" value="<?php if(isset($_GET['id'])) { echo $result->leave_balance; } ?>"  class="form-control"  readonly placeholder="Leave Remaining"> 
                               

                             </div> 
                          </div>
                          <div class="col-lg-2">
                             <div class="form-group">
                                <label for="leave_duration">New Leave Duration</label>
                                
                                   <input type="text" name="leave_duration" id="leave_duration" value="<?php if(isset($_GET['id'])) { echo $result->le_dura; } ?>" class="form-control" autocomplete="off" readonly="" placeholder="Leave Remaining"> 
                               

                             </div> 
                          </div>
                          <div class="col-lg-2">
                             <div class="form-group">
                                <label for="paid_leave">No. Of Paid Leave</label>
                                
                                   <input type="text" name="paid_leave" id="paid_leave" value="<?php if(isset($_GET['id'])) { echo $result->noof_paid_lv; } ?>" class="form-control" autocomplete="off" readonly="" placeholder="Leave Remaining"> 
                               

                             </div> 
                          </div>
                          <div class="col-lg-2">
                             <div class="form-group">
                                <label for="unpaid_leave">No. Of Unpaid Leave</label>
                                
                                   <input type="text" name="unpaid_leave" id="unpaid_leave" value="<?php if(isset($_GET['id'])) { echo $result->noof_unpaid_lv; } ?>" class="form-control" autocomplete="off" readonly="" placeholder="Leave Remaining"> 
                               

                             </div> 
                          </div>

                        </div>
                        <div class="col-lg-12">
                    
                  <div class="col-lg-4">

                                <div class="form-group">
                                
                                <input type="submit" name="approvel" id="approvel"  value="SUBMIT" class="btn btn-success mr-2" style="margin-bottom:20px;">
                                </div>
                            </div>
                    
                </form>
					
					
							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
       
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>