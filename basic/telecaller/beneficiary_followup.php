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
if($sql) {
    $msg="Update Successfully."; 
    }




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


// Checking for Blank Fields.

if( date ==''){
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
                        <h4 class="page-header">Followup Beneficiary</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
			<?php if(isset($delmsg)) { echo "<i style=color:#D71313; id='massage_view'>".$delmsg."</i>"; } ?>
            <?php if(isset($msg)) { echo "<i style=color:#33D15B; id='massage_view'>".$msg."</i>"; } ?>		
					<div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <span><button onClick='javascript:location.href="p_add.php"' class="btn btn-light btn-xs" style="font-weight: bold;"></button>
								</span>
								
								<span style="float:right;">
								<!-- <form name='search' method='get'>
									<input type='text' name='ename' oninput="this.value = this.value.toUpperCase()" onkeydown="return /[a-z]/i.test(event.key)" placeholder='Search Name' autocomplete='off' style="width:95px;" required>
									<input type='submit' value='Search' class="btn btn-success btn-xs">
								</form> -->
                                <button onClick='javascript:location.href="bo_flowup.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>"' class="btn btn-warning btn-xs">Back</button>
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
                                                <th style="display:none;"></th>
												<th>Unit</th>
												<th> Name</th> 
                                                 <th>Contact</th>
												<th>Alt Contact</th>
												<th>Position</th> 
												<th>Follow up</th> 
                                                <th>Status</th>
                                                <th>Next</th>
											</tr> 
										</thead> 
                                        <tbody>

<?php
// Pagination
    
    $query = mysqli_query($con, "SELECT COUNT(*) FROM `main_ben_project_subject_wish` WHERE
    `project_id` = $p_id  AND `sub_project_id`=$sub_id AND oder_add_u_id = '$unik' AND assign_status = 1");
    $total_pages = mysqli_fetch_array($query);
    $total_pages = $total_pages['num'];
	
    $limit = 10;                                 // How many items to show per page
    
	
	if(isset($_GET['page'])) { 
		$page = $_GET['page'];
	} else {
		$page = 0;
	}
	
    if($page) 
        $start = ($page - 1) * $limit;          // First item to display on this page
    else
        $start = 0;                             // If no page var is given, set start to 
   
   
    /* Setup page vars for display. */
    if ($page == 0) $page = 1;                  // If no page var is given, default to 1.
    $prev = $page - 1;                          // Previous page is page - 1
	
	$first_number = $prev+1;                    // Mid Portion 
	$showing_limit = $first_number+2;           // Pagination
	
    $next = $showing_limit + 1;            		// Next page is page + 1
	
    $lastpage = ceil($total_pages/$limit);      // Lastpage is = total pages / items per page, rounded up.
    $last_number = $lastpage-2;

    $pagination = "";

    if($lastpage > 1)
    {   
        $pagination .= "<div class=\"pagination\">";
       
		// Previous button
        if ($page > 1) 
		 {
			$pagination.= "<a href=\"?page=1\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
			$pagination.= "<a href=\"?page=$prev\">« Previous</a> &nbsp;&nbsp;&nbsp;";
		 }
        else
		 {
            $pagination.= "<span class=\"disabled\">|« First</span> &nbsp;&nbsp;&nbsp;"; 
            $pagination.= "<span class=\"disabled\">« Previous</span> &nbsp;&nbsp;&nbsp;"; 

		 }
		
		
		if ($page > $last_number)
		     {
				  for($i = $last_number; $i <= $last_number+2; $i++)
             
        	    {
                  $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
			    }
             }
		
		else
		  {
		         for($i = $first_number; $i <= $showing_limit; $i++)
             
        	    {
                 $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
			    }
		  }
		
        // Next button
        if ($page < $last_number)
		     {
            $pagination.= "<a href=\"?page=$next\">Next »</a> &nbsp;&nbsp;&nbsp;";
		    $pagination.= "<a href=\"?page=$lastpage\">Last »|</a>";
		     }
        else
		   {
            $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";
		    $pagination.= "<span class=\"disabled\">Last »|</span>";
		   }
		
      
	   $pagination.= "</div>\n";       
    }
	
		if(isset($_GET['ename'])) // For Search
                 {
	        
				$ename = mysqli_real_escape_string($con,$_GET['ename']); // Prevent SQL-Injection
			   	$result = mysqli_query($con,"SELECT * FROM `main_position_master` WHERE `position_name` LIKE '%$ename%'  AND `status`='1'  ORDER BY `position_name` asc");
		
                 }
				 else // For Normal
				  {
	
        $result = mysqli_query($con,"SELECT * FROM `main_ben_project_subject_wish` WHERE
        `project_id` = $p_id  AND `sub_project_id`=$sub_id AND oder_add_u_id = '$unik' AND assign_status = 1 ORDER BY `id` asc limit $start,$limit"); 
				  } 
				  
			$total_results = mysqli_num_rows($result);
		
		if($total_results == 0) // Set For Record Not Found 
		{
			$Error_message="NO RECORDS FOUND.";
		}
	 
$i=$start;
    while($fetch=mysqli_fetch_object($result))
	    {
?>
	                                    <tr> 
												
                                        <td><?php echo $i;?></td>
                                        <td style="display:none;"><?php echo $fetch->id;?></td>
                                        <td><?php echo $fetch->sl_no;?></td>
                                       <td><?php echo $fetch->name;?></td>
                                       <td><?php echo $fetch->contact;?></td>
                                       <td><?php echo $fetch->alt_contact;?></td>
                                       <td><?php echo $fetch->position;?></td>
                                       <td>
                                       <?php 

$f_up = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history`
 WHERE `project_id`='$p_id' AND unik_id = '$unik' AND `sub_project_id` = '$sub_id' AND unit = ' $fetch->sl_no' 
 AND ben_id = '$fetch->id' AND status_update = 0");
$f_up = mysqli_num_rows($f_up);
if($f_up != 0){
    $f_up = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history`
    WHERE `project_id`='$p_id' AND unik_id = '$unik' AND `sub_project_id` = '$sub_id' AND unit = ' $fetch->sl_no' 
    AND ben_id = '$fetch->id' AND status_update = 0");
   
   $f_up = mysqli_fetch_object($f_up);
   $f_Date = date("d/m/y", strtotime($f_up->follow_up_date));
    echo $f_Date;
}
// $f_Date = date("d/m/y", strtotime($f_up->follow_up_date));
// if(($f_up->follow_up_date) != ''){
//     echo $f_Date;
// }else{;}


?>

                                       </td>
                                       <td>
                                       <?php 

$statuss = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history`
 WHERE `project_id`='$p_id' AND unik_id = '$unik' AND `sub_project_id` = '$sub_id' AND unit = ' $fetch->sl_no' 
 AND ben_id = '$fetch->id' AND status_update = 0");

$statuss = mysqli_num_rows($statuss);
if($statuss != 0){
    $statuss = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history`
    WHERE `project_id`='$p_id' AND unik_id = '$unik' AND `sub_project_id` = '$sub_id' AND unit = ' $fetch->sl_no' 
    AND ben_id = '$fetch->id' AND status_update = 0");
   
   $statuss = mysqli_fetch_object($statuss);
   $new_status = $statuss->status;
if($new_status == 2){
echo "Issue";
}else if($new_status == 1){
    echo "No Issue";
}

}
// $new_status = $statuss->status;
// if($new_status == 2){
// echo "Issue";
// }else if($new_status == 1){
//     echo "No Issue";
// }else{echo "NA";}

?>

                                       </td>
                                       <td>
                                        <!-- <button style='text-decoration:none' class='btn btn-warning btn-xs editbtn'>Follow Up</button> -->
                                        <a href="scheduled_beneficiary_list.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>&unik=<?php echo $unik;?>&ben_id=<?php echo $fetch->id;?>&units=<?php echo $fetch->sl_no;?>" style='text-decoration:none' class='btn btn-info btn-xs'>Follow up Details</a>
                                    </td>
										</tr> 
<?php $i++; } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='6'> $Error_message </td></tr>";
    }
?>
                                        </tbody>
                                    </table>
<?php 
//Displaying Pagination. 
 if(isset($_GET['ename']))
    {
   echo $pagination;
    } 
?>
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
        	 <!-- EDIT POP UP FORM (Bootstrap MODAL) -->
     <div class="modal fade" id="editmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"> Status Create </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form name="form" method="POST">

                    <div class="modal-body">

                        <input type="hidden" name="ben_id" id="update_id">
                        <input type="hidden" name="unit" id="unit">
                        <input type="hidden" name="p_id" value="<?php echo $p_id;?>">
                        <input type="hidden" name="sub_id" value="<?php echo $sub_id;?>">
                        <input type="hidden" name="unik_id" value="<?php echo $unik;?>">

                        <div class="form-group">
                            <label> Date </label>
                            <input type="date"  name="date" id="date" class="form-control"
                                placeholder="Enter  Name">
                        </div>

                        <div class="form-group">
                            <label> Message </label>
                            <textarea rows="2" name="comment" id="comment" class="form-control"></textarea>
                        </div>
                        <div class="row">
                        <div class="col-lg-12">
                                <div class="col-lg-6">
                        <div class="form-group">
                            
                            <label>Status </label>
                            <select name="status_active" id="status_active" class="form-control" onchange="statusactive(this.value)" />
                                <option value="">Select Status</option>
                                <option value="1">No Issue</option>
								<option value="2">Issue</option>
								
						</select>
</div>
</div>
<div class="col-lg-6" style="display: none;" id="issuee">
<div class="form-group">

<label></label>
<a href="" type="button"  class="form-control" style="background-color:#A52A2A;color:white">Click For Complain</a>

</div>
                        </div>
</div>
</div>

						<div class="form-group">
                            <label> Next Followup Date </label>
                            <input type="date"  name="date_nxt" id="date_nxt" class="form-control"
                                placeholder="Enter  Name">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" id="updatedata" name="updatedata" class="btn btn-primary">Submit</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
						<script>
        $(document).ready(function () {

            $('.editbtn').on('click', function () {

                $('#editmodal').modal('show');

                $tr = $(this).closest('tr');

                var data = $tr.children("td").map(function () {
                    return $(this).text();
                }).get();

                console.log(data);

                $('#update_id').val(data[1]);
                $('#unit').val(data[2]);
            });
        });
    </script>		
        <!-- /#wrapper -->
<!-- msg time manage -->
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
