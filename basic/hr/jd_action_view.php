<?php require_once('../auth.php'); ?>


<?php require_once('../config.php'); ?>





<!DOCTYPE html>


<html lang="en">


<head>


	<meta charset="utf-8">


        <meta http-equiv="X-UA-Compatible" content="IE=edge">


        <meta name="viewport" content="width=device-width, initial-scale=1">


       





        <title>View Details: Suryam Group</title>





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


</head>


<body>


<div id="wrapper">


	<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">


               


			   <?php require_once('../header.php'); // include Header Portion ?>


               


			   <?php require_once('../menu.php'); // include Menu Portion ?>


              


            </nav>


            <div id="page-wrapper">


            	<div class="row">


                    <div class="col-lg-12">


                        <h4 class="page-header">View Details</h4>


                    </div>


                    <!-- /.col-lg-12 -->


                </div>


 	   


                <!-- /.row -->


                <div class="row">


                <!-- Body Starts Here -->    


		<span style="float:right;">


		<a href="mngjob_approvel.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>


		</span>	   


<fieldset>


	           <legend><h5><b>Basic info:-</b></h5></legend>





	           <?php	


					$id=$_GET['id'];


					$query = mysqli_query($con,"SELECT x.lname,y.* , z.fullname,w.dept_name FROM `hr_job_description` y , `hr_location` x , mstr_emp z ,hr_department w WHERE y.id = $id AND y.job_loc = x.id AND y.rept_per = z.id AND y.department=w.id AND x.status='1' ");


					$fetch = mysqli_fetch_object($query);


				?>		






	<div class="col-lg-12">

			<div class="col-lg-6">				

				    <div class="form-group">

					<label for="jdno">JD No.:</label>

					    <?php echo $fetch->jdno; ?>

					</div>

			</div>
		
		<div class="col-lg-6">				
					
					<?php $qry = mysqli_query($con,"SELECT * FROM `hr_manpower_requisition` WHERE `id` =". $fetch->	mnpwr_req_id);
					$ftch_gry = mysqli_fetch_object($qry);?>
					
				    <div class="form-group">

					<label for="jdno">JR No.:</label>

					    <?php echo $fetch->jrno; ?>

					</div>

			</div>		
			

	</div>	
	

	<div class="col-lg-12">


			<div class="col-lg-6">				


				    <div class="form-group">


					<label for="jureq">Company Profile: </label>


					    <?php echo $fetch->comp_prfl; ?>


					</div>


			</div>


			<div class="col-lg-6">	


            <div class="form-group">


                <label for="inpro">Job Title: </label>


                <?php echo $fetch->job_title; ?>


			</div>


			</div>


	</div>


	<div class="col-lg-12">


			<div class="col-lg-6">				


				    <div class="form-group">


					<label for="salary">Salary:</label>


					    <?php echo $fetch->salary; ?>


					</div>


			</div>


			<div class="col-lg-6">	


				<div class="form-group">


                <label for="exp">Experience: </label>


                <?php echo $fetch->experience; ?>


				</div>


			</div>


	</div>


	<div class="col-lg-12">


        <div class="col-lg-6">				


            <div class="form-group">


              <label for="created_on">Created On:</label>


              <?php echo $fetch->created_on;  ?>


            </div>


		</div>


		<div class="col-lg-6">	


            <div class="form-group">


              <label for="qulaficntn">Qualification: </label>


              <?php echo $fetch->qualification; ?>


			</div>


		</div>


	</div>


	<div class="col-lg-12">


			<div class="col-lg-6">				


				<div class="form-group">


					<label for="pname">Reporting To:</label>


					    <?php echo $fetch->fullname; ?>


				</div>


			</div>


			<div class="col-lg-6">	


				<div class="form-group">


              <label for="dept">Department: </label>


              <?php echo $fetch->dept_name; ?>


				</div>


			</div>


	</div>


	<div class="col-lg-12">


        <div class="col-lg-6">				


			<div class="form-group">


              <label for="shftym">Shift Timing:</label>


					    <?php echo $fetch->shift_time; ?>


            </div>


		</div>


		<div class="col-lg-6">	


            <div class="form-group">


              <label for="hlevel">Hierarchy Level: </label>


              <?php echo $fetch->hier_lev; ?>


			</div>


		</div>


	</div>


	<div class="col-lg-12">


			<div class="col-lg-6">				


				<div class="form-group">


              <label for="joblctn">Job Location:</label>


					    <?php echo $fetch->lname; ?>


				</div>


			</div>


          <div class="col-lg-6">  


            <div class="form-group">


              <label for="etise">Industry: </label>


              <?php echo $fetch->industry; ?>


            </div>


          </div>


					


	</div>


	<div class="col-lg-12">


        <div class="col-lg-6">        


            <div class="form-group">


              <label for="tposi">Top 3 Goals For The Position:</label>


              <?php 


                      $id = $_GET['id'];


                      $q = mysqli_query($con , "SELECT x.*,y.* FROM `hr_job_description` x , `hr_job_goal` y WHERE x.unique_id = y.unique_id AND x.id = $id AND y.status = '1'");


                          while ($rows = mysqli_fetch_assoc($q)) {


                


                      echo "<li>".$rows['goal_name']."</li>";}?>


            </div>


          </div>


        <div class="col-lg-6">        


            <div class="form-group">


              <label for="expertise">Expertise:</label>


              <?php echo $fetch->expertise; ?>


            </div>


        </div>


          


	</div>


				


	<div class="col-lg-12">


          


		<div class="col-lg-6">  


            <div class="form-group">


              <label for="skill">Skills: </label>


                <?php 


                      $id = $_GET['id'];


                      $q = mysqli_query($con , "SELECT x.*,y.* FROM `hr_job_description` y , `hr_job_skill` x WHERE y.unique_id = x.unique_id AND y.id = $id AND x.status = '1' ");


                          while ($rows = mysqli_fetch_assoc($q)) {


                


                      echo "<li>".$rows['skill_name']."</li>";}?>                      


            </div>


        </div>


            <div class="col-lg-6">       


                <div class="form-group">


                 <label for="trvl_Req">Travel Requirement:</label>


                 <?php echo $fetch->travl_reqmt; ?>


               </div>


             </div>


    </div>


        <div class="col-lg-12">


          <div class="col-lg-6">        


            <div class="form-group">


              <label for="traing_period">Training Period:</label>


              <?php echo $fetch->train_period; ?>


            </div>


          </div>


          <div class="col-lg-6">  


            <div class="form-group">


              <label for="onsite_dty">Onsite Duty: </label>


              <?php echo $fetch->onsite_duty; ?>


            </div>


          </div>


        </div>


        <div class="col-lg-12">


          <div class="col-lg-6">        


            <div class="form-group">


              <label for="jloca">Relocation:</label>


              <?php echo $fetch->relocation; ?>


            </div>


          </div>


          <div class="col-lg-6">  


            <div class="form-group">


              <label for="hqual">Prefered Sector/Companies: </label>


              <?php echo $fetch->pref_compn; ?>


            </div>


          </div>


        </div>


        <div class="col-lg-12">


          <div class="col-lg-6">        


            <div class="form-group">


              <label for="jloca">Roles & Responsibilities:</label>


              <?php 

                      $id = $_GET['id'];

                      $q = mysqli_query($con , "SELECT x.*,y.* FROM `hr_job_description` y , `hr_job_role` x WHERE y.unique_id = x.unique_id AND y.id = $id AND x.status = '1' ");

                          while ($rows = mysqli_fetch_assoc($q)) {

                

                      echo "<li>".$rows['role_name']."</li>";}?>   


            </div>


          </div>


          <div class="col-lg-6">  


            <div class="form-group">


              <label for="inpro">JR Date.: </label>
				<?php 
				//echo "SELECT jrno FROM `hr_manpower_requisition` WHERE `id` =". $fetch->mnpwr_req_id;
				$qry = mysqli_query($con,"SELECT created_on FROM `hr_manpower_requisition` WHERE `id` =". $fetch->mnpwr_req_id);
				$ftch_gry = mysqli_fetch_object($qry);
				echo $ftch_gry->created_on ; ?>


          </div>


        </div>


	





</fieldset>

<?php
$check = mysqli_query($con,"SELECT * FROM hr_job_description WHERE status='1' AND id=".$fetch->id);

$check_ftch = mysqli_fetch_object($check);

$stg1 = $check_ftch->stage_approve;
if($stg1 == 1){

$hrID = array("1","577");
if (in_array($_SESSION['ERP_SESS_ID'], $hrID)){ 
?>
<div class="row">
<div class="col-md-8">

                          </div>                    
<div class="col-md-4" style="border-style: double;">
<div class="row" style="padding:2px">
<div class="form-group" style="padding:8px">
<label for="inputPassword2" class="sr-only">Remark</label>
    <textarea name="" id="message"  placeholder="Message" class="form-control" rows="3" autocomplete="off"></textarea>
  </div>

  <div class="col-md-4">
   
  <a href="" style="text-decoration:none;" onclick="approve_data()" class="btn btn-info btn-xs"><b>Approval</b></a>
 
  </div>
  <div class="col-md-4">
  
  <a href="" style="text-decoration:none;" onclick="recheck_data()"  class="btn btn-warning btn-xs"><b>Recheck</b></a>
  
  </div>
  <div class="col-md-4">

  <a href="" style="text-decoration:none;" onclick="cancel_data()"  class="btn btn-danger btn-xs"><b>Reject</b></a>

  </div>
</div>
                          </div>
                        
                       








<?php 
}}else if($stg1 == 0){
	$hrID = array("24","577");
	if (in_array($_SESSION['ERP_SESS_ID'], $hrID)){ 
  
?>
<div class="row">
<div class="col-md-8">

                          </div>                     
<div class="col-md-4" style="border-style: double;">
<div class="row" style="padding:2px">
<div class="form-group" style="padding:8px">
<label for="inputPassword2" class="sr-only">Remark</label>
    <textarea name="" id="message"  placeholder="Message" class="form-control" rows="3" autocomplete="off"></textarea>
  </div>

  <div class="col-md-4">
    
  <a href="" style="text-decoration:none;" onclick="approve_data1st()" class="btn btn-info btn-xs"><b>Approval</b></a>

  </div>
  <div class="col-md-4">

  <a href="" style="text-decoration:none;" onclick="recheck_data()"  class="btn btn-warning btn-xs"><b>Recheck</b></a>

  </div>
  <div class="col-md-4">

  <a href="" style="text-decoration:none;" onclick="cancel_data()"  class="btn btn-danger btn-xs"><b>Reject</b></a>

  </div>
</div>

                          </div>
<?php }}?>

    </div>
<br>
    <div class="row">
                <!-- Body Starts Here -->    
				
					<div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                            <span><b style="font-weight: bold;color:blue">History Of Message</b>
								</span>
								
								<span style="float:right;">
								<!-- <form name='search' method='get'>
									<input type='text' name='ename' oninput="this.value = this.value.toUpperCase()" onkeydown="return /[a-z]/i.test(event.key)" placeholder='Search Name' autocomplete='off' style="width:95px;" required>
									<input type='submit' value='Search' class="btn btn-success btn-xs">
								</form> -->
								</span>
							<?php if(isset($_GET['ename']))	{ // Show Only if Search Action Performed ?>
								<span style="float:right; padding-right:10px;">
								<button onClick='javascript:location.href="view_contact.php"' class="btn btn-primary btn-xs">Refresh</button>
								</span>
							<?php } ?>
							</div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead> 
											<tr> 
												<th>#</th>
                        <th>Stage</th>
												<!-- <th>User Type</th> -->
												<th>Message By</th> 
												
												<!-- <th>Designation</th>  -->
												<th>Message</th> 
                                                <th>Date & Time</th> 
                                                <!-- <th>Email ID</th>
                                                <th>Date From</th> 
                                                <th>Date To</th> 
                                                <th>Status</th>  -->
											</tr> 
										</thead> 
                                        <tbody>

<?php
// Pagination
    
    $query = mysqli_query($con, "SELECT COUNT(*) as `num` from `main_add_official_contacts_history` where `contact_h_id`='$id'");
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
	        $id = $id;
				$ename = mysqli_real_escape_string($con,$_GET['ename']); // Prevent SQL-Injection
			   	$result = mysqli_query($con,"SELECT * FROM `main_add_official_contacts_history` WHERE `name` LIKE '%$ename%' AND `contact_h_id`='$id'  ORDER BY `id` asc");
		
                 }
				 else // For Normal
				  {
	
     
            $result = mysqli_query($con,"SELECT * FROM `hr_jd_action_msg` where `jd_id`='$fetch->jrno'  ORDER BY `id` DESC limit $start,$limit"); 
				  } 
				  
			$total_results = mysqli_num_rows($result);
		
		if($total_results == 0) // Set For Record Not Found 
		{
			$Error_message="NO RECORDS FOUND.";
		}
	 
$i=$start;
    while($fetch1=mysqli_fetch_object($result))
	    {
?>
	                                    <tr> 
												<td><?php echo $i; ?></td> 
												 <td>
                          <?php
                          if(($fetch1->stage) == 1){echo "1st Stage";}else if(($fetch1->stage) == 2){echo "2nd Stage";}
                          ?>
                        </td>
                        <td>
                      <?php 
                      $prj_name = mysqli_query($con,"SELECT x.*,y.* FROM mstr_emp x,hr_jd_action_msg y WHERE y.id = $fetch1->id AND x.id = y.message_by");
                      $f_prj_name = mysqli_fetch_object($prj_name);
                      echo $f_prj_name->fullname;
                      ?>
                        </td>

												<td><?php echo $fetch1->message; ?></td> 
                                               
                                                <!-- Date formate -->
												<td><?php
                                            echo  $fetch1->created_on;  
                                                ?></td>
												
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
 if(!isset($_GET['ename']))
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





 <!--row ends here-->




            </div>



 </div>





 <!--row ends here-->


           
 <input type="hidden" id="user_id" value="<?php echo $fetch->jrno ?>">

	
 




<?php require_once('../footer.php'); ?>

<script>    

function approve_data1st()

{
  var message = $('#message').val();
    if(message != ''){
    if (confirm('Are you sure you want to Approve this?')) {
var approval = 1;
var stage = 1;
var id = $('#user_id').val();
var message = $('#message').val();
console.log(message);
$.ajax({

url:"aj_approve_ajax.php", 

data:{approval : approval,id:id,message:message,stage : stage},
type:'POST',
success:function(response) {
    window.location.reload();

}

});

} }else{
$('#message').css("border","1px solid #D3D3D3");
$('#message').css("border","2px solid #ec1313");
alert("Enter Message");
$('#message').focus();
return false;
}          

} 

</script>

<script>    

function approve_data()

{
  var message = $('#message').val();
    if(message != ''){
    if (confirm('Are you sure you want to Approve this?')) {
var approval = 'Approved';
var stage = 2;
var id = $('#user_id').val();
var message = $('#message').val();
$.ajax({

url:"aj_approve_ajax.php",

data:{approval : approval,id:id,message:message,stage : stage},
type:'POST',
success:function(response) {
  window.location.href = 'mngjob_approvel.php';

}

});

} }else{
$('#message').css("border","1px solid #D3D3D3");
$('#message').css("border","2px solid #ec1313");
alert("Enter Message");
$('#message').focus();
return false;
}          

} 

</script>

<script>    

function recheck_data()

{
  var message = $('#message').val();
    if(message != ''){
    
    if (confirm('Are you sure you want to Recheck this?')) {
var approval = 2;
var id = $('#user_id').val();
var message = $('#message').val();
$.ajax({

url:"aj_approve_ajax.php",

data:{approval : approval,id:id,message:message},
type:'POST',
success:function(response) {
window.location.reload();
}

});

} }else{
$('#message').css("border","1px solid #D3D3D3");
$('#message').css("border","2px solid #ec1313");
alert("Enter Message");
$('#message').focus();
return false;
}          

} 

</script>
<script>    

function cancel_data()

{
  var message = $('#message').val();
    if(message != ''){
    
    if (confirm('Are you sure you want to Reject this?')) {
var approval = 3;
var id = $('#user_id').val();
var message = $('#message').val();
$.ajax({

url:"aj_approve_ajax.php",

data:{approval : approval,id:id,message:message},
type:'POST',
success:function(response) {
window.location.reload();
}

});

}  }else{
$('#message').css("border","1px solid #D3D3D3");
$('#message').css("border","2px solid #ec1313");
alert("Enter Message");
$('#message').focus();
return false;
}            

} 

</script>
<script>

window.onload = function()
    {
        timedHide(document.getElementById('myp'), 10);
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



</div> 


<!-- /#wrapper -->








<!-- Metis Menu Plugin JavaScript -->


        <script src="../js/metisMenu.min.js"></script>





        <!-- Custom Theme JavaScript -->


        <script src="../js/startmin.js"></script>


</body>


</html>








         





          