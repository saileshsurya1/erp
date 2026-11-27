<?php
require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>

<?php
if(isset($_GET['p_id'])) // Fetch query w.r.t `id` 
{
$p_id = $_GET['p_id'];
}
?>
<?php
if(isset($_GET['sub_id'])) // Fetch query w.r.t `id` 
{
$sub_id = $_GET['sub_id'];
}
?>
<?php
if(isset($_GET['units'])) // Fetch query w.r.t `id` 
{
$units = $_GET['units'];
}
?>
<?php
if(isset($_GET['unik'])) // Fetch query w.r.t `id` 
{
$unik = $_GET['unik'];
}
?>
<?php
if(isset($_GET['ben_id'])) // Fetch query w.r.t `id` 
{
$ben_id = $_GET['ben_id'];
}
?>
<?php
if(isset($_GET['date'])) // Fetch query w.r.t `id` 
{
$date = $_GET['date'];
}
?>
<?php
if(isset($_GET['comment'])) // Fetch query w.r.t `id` 
{
$comment = $_GET['comment'];
}
?>
<?php
if(isset($_GET['date_nxt'])) // Fetch query w.r.t `id` 
{
$date_nxt = $_GET['date_nxt'];
}
?>
<?php
if(isset($_GET['issue_check'])) // Fetch query w.r.t `id` 
{
$issue_check = $_GET['issue_check'];
}
?>
<?php
if(isset($_POST['updatedata'])) // Add query
{
$ben_id = $_POST['ben_id'];
$unit = $_POST['unit'];
$p_id = $_POST['p_id'];
$sub_id = $_POST['sub_id'];
$unik = $_POST['unik_id'];
$date = $_POST['date'];
$comment = mysqli_real_escape_string($con,$_POST['comment']); 
$status_active = $_POST['status_active'];
$date_nxt = $_POST['date_nxt'];
$flow_by = $_SESSION['ERP_SESS_ID'];

$query_old_data="UPDATE `main_project_flow_ben_history` SET `status_update` = 1 
WHERE `project_id`='$p_id' AND unik_id = '$unik' AND `sub_project_id` = '$sub_id' AND unit = '$unit' AND ben_id = '$ben_id'";

$sql1 = mysqli_query($con , $query_old_data);

$query="INSERT INTO `main_project_flow_ben_history` (`project_id`,`sub_project_id`, `unik_id`,`message`, `follow_up_date`, `follow_up_by`,`status`,`ben_id`,`unit`,`nxt_date`) VALUES 
('$p_id','$sub_id', '$unik','$comment', '$date', '$flow_by', '$status_active', '$ben_id', '$unit','$date_nxt')";

$sql = mysqli_query($con , $query);

if(isset($_GET['issue_check']))
{
$issue_check = $_GET['issue_check'];
$inquery = "UPDATE `main_complaints` SET `status` = '1'
    WHERE id = $issue_check AND status = '0'";
    $newsql = mysqli_query($con, $inquery);
}

header( 'Location: beneficiary_followup.php?&p_id='.$p_id.'&sub_id='.$sub_id.'&unik='.$unik);
if($sql) {
    $msg="Update Successfully."; 
    }
    // $inquery = "UPDATE `main_register_comp` SET `status` = 1
    // WHERE ben_id = $ben_id AND status = 0";
    // $newsql = mysqli_query($con, $inquery);



}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Telecaller : Suryam Group</title>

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
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
<script>
// Form Validation
$(document).ready(function(){
	
$("#updatedata").click(function(){
  var date = $("#date").val();	
var comment = $("#comment").val();
var status_active = $("#status_active").val();
var date_nxt = $("#date_nxt").val();
var issue_check = $("#issue_check").val();

// Checking for Blank Fields.
if(status_active == 2 && issue_check =='')
{
$('#date').css("border","2px solid #ec1313");
alert("Rise Your Complain.");
$('#date').focus();
return false;
}
if(status_active == 1 && issue_check !='')
{
$('#date').css("border","2px solid #ec1313");
alert("Select Issue.");
$('#date').focus();
return false;
}
else if( date ==''){
$('#date').css("border","2px solid #ec1313");
alert("Select Date");
$('#date').focus();
return false;
}
else if( comment ==''){
$('#comment').css("border","1px solid #D3D3D3");

$('#comment').css("border","2px solid #ec1313");
alert("Enter Message");
$('#comment').focus();
return false;
}
else if( status_active ==''){
$('#status_active').css("border","1px solid #D3D3D3");

$('#status_active').css("border","2px solid #ec1313");
alert("Select Status");
$('#status_active').focus();
return false;
}
else if( date_nxt ==''){
$('#date_nxt').css("border","1px solid #D3D3D3");

$('#date_nxt').css("border","2px solid #ec1313");
alert("Select Next Call Date");
$('#date_nxt').focus();
return false;
}
else {
	return true;
}

});
});

</script>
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
                    <div class="col-lg-12">
                        <h4 class="page-header">Followup Beneficiary History</h4>
                    </div>
                    <div style="padding-left: 90%;">
                    <button onClick='javascript:location.href="beneficiary_followup.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>&unik=<?php echo $unik;?>"' class="btn btn-warning btn-xs">Back</button>
                    <!-- /.col-lg-12 -->
</div>
                    <?php if(isset($delmsg)) { echo "<i style=color:#D71313; id='massage_view'>".$delmsg."</i>"; } ?>
            <?php if(isset($msg)) { echo "<i style=color:#33D15B; id='massage_view'>".$msg."</i>"; } ?>		
                </div>
			   


                <form name="form" method="POST">

<div class="modal-body">

    <input type="hidden" name="ben_id" value="<?php echo $ben_id;?>">
    <input type="hidden" name="unit" value="<?php echo $units;?>">
    <input type="hidden" name="p_id" value="<?php echo $p_id;?>">
    <input type="hidden" name="sub_id" value="<?php echo $sub_id;?>">
    <input type="hidden" name="unik_id" value="<?php echo $unik;?>">
    <?php if((isset($issue_check)) == ''){ ?>
    <input type="hidden" id="issue_check" name="issue_check" value="">
    <?php }else{?>
        <input type="hidden" id="issue_check" name="issue_check" value="<?php echo $issue_check;?>">
    <?php }?>
    <div class="row">
    <div class="col-lg-12">
            <div class="col-lg-6">
    <div class="form-group">
        <label> Date </label>
        <input type="date"  name="date" id="date" class="form-control"
            placeholder="Enter  Name" value="<?php if(isset($_GET['date'])) { echo $date; }else{ echo date('Y-m-d');}?>" min="<?php echo date("Y-m-d"); ?>" readonly="readonly">
    </div>
</div>
</div>
</div>
<div class="row">
    <div class="col-lg-12">
            <div class="col-lg-6">
    <div class="form-group">
        <label> Message </label>
        <input type="text" rows="2" name="comment" id="comment" class="form-control" value="<?php if(isset($_GET['comment'])) { echo $comment; }?>">
    </div>
</div>
</div>
</div>
    <div class="row">
    <div class="col-lg-12">
            <div class="col-lg-6">
    <div class="form-group">
        
        <label>Status </label>
        <select name="status_active" id="status_active" class="form-control" onchange="statusactive(this.value)">
            <option value="">Select Status</option>
            <option value="1">No Issue</option>
            <option value="2">Issue</option>
            
    </select>
</div>
</div>
<div class="col-lg-2" style="display: none;" id="issuee">
<div class="form-group">

<label></label>
<?php if((isset($issue_check)) == ''){ ?>
<label></label>
<!-- <a href="complain.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>&unik=<?php echo $unik;?>&ben_id=<?php echo $ben_id;?>&units=<?php echo $units;?>" type="button"  class="form-control" style="background-color:#A52A2A;color:white">Click For Complain</a> -->
<button onclick="complain()" type="button"  class="form-control" style="background-color:#A52A2A;color:white">Click For Complain</button>
<?php }else{?>
    <a href="complain.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>&unik=<?php echo $unik;?>&ben_id=<?php echo $ben_id;?>&units=<?php echo $units;?>&issue_check=<?php echo $issue_check;?>&date=<?php echo $date;?>&comment=<?php echo $comment;?>&date_nxt=<?php echo $date_nxt;?>" type="button"  class="form-control" style="background-color:#A52A2A;color:white">Click For Complain Update</a>
    <?php }?>


</div>
    </div>
</div>
</div>
<div class="row">
    <div class="col-lg-12">
            <div class="col-lg-6">
    <div class="form-group">
        <label> Next Followup Date </label>
        <input type="date"  name="date_nxt" id="date_nxt" class="form-control"
            placeholder="Enter  Name" value="<?php if(isset($_GET['date_nxt'])) { echo $date_nxt; }?>" min="<?php echo date("Y-m-d"); ?>">
    </div>
</div>
</div>
</div>
</div>
<div class="row">
    <div class="col-lg-12">
            <div class="col-lg-6">
                <div style="margin-left: 90%;" >
    <button type="submit" id="updatedata" name="updatedata" class="btn btn-primary">Submit</button>
</div>
</div>
</div>
</div>
</form>
<br>





                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
			
					<div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <!-- <span><button onClick='javascript:location.href="p_add.php"' class="btn btn-light btn-xs" style="font-weight: bold;"></button> -->
								<!-- </span> -->
								
								<span style="float:right;">
								<!-- <form name='search' method='get'>
									<input type='text' name='ename' oninput="this.value = this.value.toUpperCase()" onkeydown="return /[a-z]/i.test(event.key)" placeholder='Search Name' autocomplete='off' style="width:95px;" required>
									<input type='submit' value='Search' class="btn btn-success btn-xs">
								</form> -->
                                
								</span>
							<?php if(isset($_GET['ename']))	{ // Show Only if Search Action Performed ?>
								<span style="float:right; padding-right:10px;">
								<button onClick='javascript:location.href="#"' class="btn btn-primary btn-xs">Refresh</button>
								</span>
							<?php } ?>
							</div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead> 
											<tr> 
												<th>Sl No</th>
												<th>Follow up date</th>
												<th>Message</th> 
                                                 <th>Follow up By</th>
												<th>Status</th>
												<th>Next</th> 
												
											</tr> 
										</thead> 
                                        <tbody>

<?php

	
        $result = mysqli_query($con,"SELECT x.*,y.fullname FROM main_project_flow_ben_history x ,mstr_emp y
        WHERE x.project_id='$p_id' AND x.unik_id = '$unik' AND x.sub_project_id = '$sub_id' AND x.unit = '$units' AND x.ben_id = '$ben_id' AND x.follow_up_by = y.id 
         "); 
			
				  
		
	 
$i=0;
    while($fetch=mysqli_fetch_object($result))
	    {
?>
	                                    <tr> 
												
                                        <td><?php echo $i;?></td>
                                        <td><?php
                                        $f_Date = date("d/m/y", strtotime($fetch->follow_up_date));
                                        echo $f_Date;                                        
                                        ?></td>
                                       <td><?php echo $fetch->message;?></td>
                                       <td><?php echo $fetch->fullname;?></td>
                                       <td>
                                        <?php if(($fetch->status) == 2){
                                            echo "Issue";
                                        }else if(($fetch->status) == 1){
                                            echo "No Issue";
                                        }
                                        ?>
                                    </td>
                                       <td><?php $f_Date1 = date("d/m/y", strtotime($fetch->nxt_date));
                                        echo $f_Date1; ?></td>
                                       
                                       
                                
										</tr> 
<?php $i++; } ?>

                                        </tbody>
                                    </table>

                                </div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../footer.php'); ?>
        </div>
        	
        <!-- /#wrapper -->
<!-- msg time manage -->
<script>

function complain(){
    var date = document.getElementById("date").value;
    var comment = document.getElementById("comment").value;
    var nxt_date = document.getElementById("date_nxt").value; 
   
if(date != '' && comment != '' && nxt_date != ''){
    
	window.location.href = "complain.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>&unik=<?php echo $unik;?>&ben_id=<?php echo $ben_id;?>&units=<?php echo $units;?>&date=" + date +"&date_nxt="+ nxt_date +"&comment="+comment ; 
}else{
    alert("Insert all the Data.");
}

}
    </script>
        <script>

window.onload = function()
    {
        timedHide(document.getElementById('massage_view'), 10);
        function timedHide(element, seconds)
    {
        if (element) {
            setTimeout(function() {
                element.style.display = 'none';
            }, seconds*1000);
        }
    }
    }
</script>
<script>
function statusactive(){
    var status_active = document.getElementById("status_active").value;
    if(status_active == 2){
        document.getElementById("issuee").style.display = 'block';
    }else{
        document.getElementById("issuee").style.display = 'none';  
    }
}

</script>
        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>
