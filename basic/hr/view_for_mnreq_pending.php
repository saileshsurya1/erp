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

<center><b id="myp"></b></center>

                    </div>



                    <!-- /.col-lg-12 -->



                </div>



 	   



                <!-- /.row -->



                <div class="row">



                <!-- Body Starts Here -->    



		<span style="float:right;">



		<a href="mngmpwr_approve_new.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>



		</span>	   



<fieldset>



	           <legend><h5><b>Basic info:-</b></h5></legend>







	           <?php	



					$id=$_GET['id'];



					$query = mysqli_query($con,"SELECT * FROM `hr_manpower_requisition`  WHERE id=$id AND `status`='1' ");



					$fetch = mysqli_fetch_object($query);







				?>		





         <div class="col-lg-12">



        <div class="col-lg-6">				



				    <div class="form-group">



              <label for="jureq">Job Request No.: </label>



					    <?php echo $fetch->jrno; ?>



            </div>



		</div>



			<div class="col-lg-6">	



            <div class="form-group">



                <label for="inpro">Location: </label>



               <?php echo $fetch->location; ?> 



			</div>



			</div>



				</div>





	      <div class="col-lg-12">



        <div class="col-lg-6">				



				    <div class="form-group">



              <label for="jureq">Justification For The Requirement: </label>



					    <?php echo $fetch->justi_req; ?>



            </div>



		</div>



					 <div class="col-lg-6">	



              <!-- <div class="form-group">



                <label for="inpro">Interdepartmental promotion possible or not?: </label>



                <?php 

				 if($fetch->indept_prom == 'New'){

					 echo"No";

				 } else{

					 echo "Yes";

				 }

				?>



					     </div> -->



					   </div>



				</div>



        <?php $prom = $fetch->indept_prom; 

           if($prom == "New") {?>



            <div class="col-lg-12"> 



                  <div class="col-lg-6">  



              <div class="form-group">



                <label for="dept">Department: </label>



                <?php    

                                                $dept_qry =mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);





                                                $dept_ftch = mysqli_fetch_object($dept_qry);

                                                  echo $dept_ftch->dept_name; 

				?>



              </div>



            </div>



                      <div class="col-lg-6">        



            <div class="form-group">



              <label for="pname">Reporting Person:</label>



              <?php 

                                            $query1l = mysqli_query($con,"SELECT * FROM mstr_emp WHERE status='1'  AND id=".$fetch->repo_person_id);



                                               



                                               $resul1l = mysqli_fetch_object($query1l);

                                                  echo $resul1l->fullname; 

				?>



            </div>



          </div>

        </div>





<div class="col-lg-12">

          <div class="col-lg-6">        



            <div class="form-group">



              <label for="jloca">Job Location:</label>



              <?php  $qryl = mysqli_query($con,"SELECT * FROM hr_location WHERE status='1'  AND id=".$fetch->job_loc_id);



                                               



                                               $lc_ft = mysqli_fetch_object($qryl);



                                               echo $lc_ft->lname; ?>



            </div>



          </div>

          </div>





<?php } else{?>



              <div class="col-lg-12"> 

                          <div class="col-lg-6">        



            <div class="form-group">



              <label for="promo">Who Can Be Promote?:</label>



              <?php 



              $emp = $fetch->who_promotion;



        $ft_prm = mysqli_query($con,"SELECT * FROM mstr_emp WHERE status='1'  AND id=".$fetch->who_promotion);



                                               



                                               $ec_prm = mysqli_fetch_object($ft_prm);

                                                  echo $ec_prm->fullname;



?>



            </div>



            </div>



        <div class="col-lg-6">  



            <div class="form-group">



                <label for="dept">Department: </label>



               <?php    

                                                $dept_qry =mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'  AND id=".$fetch->dept_id);





                                                $dept_ftch = mysqli_fetch_object($dept_qry);

                                                  echo $dept_ftch->dept_name; 

				?>



            </div>



        </div>





        </div>



<?php

//$emp = $fetch->who_promotion;		

//$sql = "SELECT x.*,y.dept_name,z.fullname,a.lname FROM `hr_assign_department` x, hr_department y, mstr_emp z, hr_location a WHERE //x.`empname_id`= '$emp' AND x.reporting_id=z.id AND x.costcenter_id=a.id AND x.department_id	=y.id AND x.status='1' ";



	



		//$res = mysqli_query($con, $sql);

		//$row = mysqli_fetch_object($res);

?>

<div class="col-lg-12">

        <div class="col-lg-6">        



            <div class="form-group">



              <label for="pname">Reporting Person:</label>



             <?php $query1l = mysqli_query($con,"SELECT * FROM mstr_emp WHERE status='1'  AND id=".$fetch->repo_person_id);



                                               



                                               $resul1l = mysqli_fetch_object($query1l);

                                                  echo $resul1l->fullname; 

												  ?>



            </div>



        </div>

        <div class="col-lg-6">        



            <div class="form-group">



              <label for="jloca">Job Location:</label>



              <?php  $qryl = mysqli_query($con,"SELECT * FROM hr_location WHERE status='1'  AND id=".$fetch->job_loc_id);



                                               



                                               $lc_ft = mysqli_fetch_object($qryl);



                                               echo $lc_ft->lname; ?>



            </div>



        </div>

</div>





<?php }?>



				<div class="col-lg-12">



                            <div class="col-lg-6">  



            <div class="form-group">



              <label for="jobt">Job Title: </label>



              <?php echo $fetch->job_title; ?>



            </div>



          </div>

                    <div class="col-lg-6">  



            <div class="form-group">



              <label for="pgrad">Pay Grade: </label>



              <?php echo $fetch->pay_grade; ?>



            </div>



          </div>

</div>

<div class="col-lg-12">

					<div class="col-lg-6">	



            <div class="form-group">



              <label for="hqual">Highest Qualification: </label>



              <?php echo $fetch->high_qual; ?>



					  </div>



					</div>



          <div class="col-lg-6">        



            <div class="form-group">



              <label for="created_on">Created On:</label>



              <?php echo $fetch->created_on; ?>



            </div>



          </div>



				</div>



				<div class="col-lg-12">



          <div class="col-lg-6">				



				    <div class="form-group">



              <label for="expe">Experience:</label>



					    <?php echo $fetch->experience; ?>



            </div>



					</div>



					<div class="col-lg-6">	



            <div class="form-group">



              <label for="skill">Skills: </label>



                <?php 



                      $id = $_GET['id'];



                      $q = mysqli_query($con , "SELECT x.*,y.* FROM `hr_manpower_requisition` y , `hr_manpower_skill` x WHERE y.unique_id = x.unique_id AND y.id = $id AND x.status = '1' ");



                          while ($rows = mysqli_fetch_assoc($q)) {



			        	



			        	      echo "<li>".$rows['skill_name']."</li>";}?>                      



					  </div>



					</div>



				</div>



	<div class="col-lg-12">



        



		<div class="col-lg-6">	



            <div class="form-group">



              <label for="etise">Expertise: </label>



              <?php echo $fetch->expertise; ?>



			</div>



		</div>

		

		<div class="col-lg-6">				



		    <div class="form-group">



              <label for="tposi">Top 3 Goals For The Position:</label>



					    <?php 



                      $id = $_GET['id'];



					            $q = mysqli_query($con , "SELECT x.*,y.* FROM `hr_manpower_requisition` x , `hr_manpower_goal` y WHERE x.unique_id = y.unique_id AND x.id = $id AND y.status = '1'");



                          while ($rows = mysqli_fetch_assoc($q)) {



			        	



			        				echo "<li>".$rows['goal_name']."</li>";}?>



            </div>



		</div>



	</div>



	<div class="col-lg-12">



        <div class="col-lg-6">				



			<!-- <div class="form-group">



              <label for="hilev">Hierarchy Level:</label>



					    <?php echo $fetch->hier_level; ?>



            </div> -->



		</div>



		<div class="col-lg-6">	



            <div class="form-group">



              <label for="Roles">Roles: </label>



                <?php 



                      $id = $_GET['id'];



                      $q = mysqli_query($con , "SELECT x.*,y.* FROM `hr_manpower_requisition` x , `hr_manpower_role` y WHERE x.unique_id = y.unique_id AND x.id = $id AND y.status = '1'");



                          while ($rows = mysqli_fetch_assoc($q)) {



			        	



			        				echo "<li>".$rows['role_name']."</li>";}?>



			</div>



		</div>



	


 




</fieldset>
<?php
$check = mysqli_query($con,"SELECT * FROM hr_manpower_requisition WHERE status='1' AND id=".$fetch->id);

$check_ftch = mysqli_fetch_object($check);

$data_check = $check_ftch->aprove_stage; 
if($data_check == 1){
$hrID = array("1","577");
if (in_array($_SESSION['ERP_SESS_ID'], $hrID)){ 
  $query_check = mysqli_query($con,"SELECT * FROM hr_manpower_requisition WHERE status='1' AND id=".$fetch->id);                                       
$result_check = mysqli_fetch_object($query_check);
   $status_check = $result_check->apprv_status; 
?>
<div class="row">
<div class="col-md-8">

                          </div>
   <?php if($status_check == 'Pending'){?>                       
<div class="col-md-4" style="border-style: double;">
<div class="row" style="padding:2px">
<div class="form-group" style="padding:8px">
<label for="inputPassword2" class="sr-only">Remark</label>
    <textarea name="" id="message"  placeholder="Message" class="form-control" rows="3" autocomplete="off"></textarea>
  </div>

  <div class="col-md-4">
    <?php if((($status_check) == 'Pending')){?>
  <a href="" style="text-decoration:none;" onclick="approve_data()" class="btn btn-info btn-xs"><b>Approval</b></a>
  <?php }?>
  </div>
  <div class="col-md-4">
  <?php if((($status_check) != 'Recheck') && (($status_check) != 'Approved')){?>
  <a href="" style="text-decoration:none;" onclick="recheck_data()"  class="btn btn-warning btn-xs"><b>Recheck</b></a>
  <?php } ?>
  </div>
  <div class="col-md-4">
  <?php if(($status_check) != 'Cancelled'){?>
  <a href="" style="text-decoration:none;" onclick="cancel_data()"  class="btn btn-danger btn-xs"><b>Reject</b></a>
  <?php } ?>
  </div>
</div>
<?php }?>
                          </div>
                        
                       

<?php } }?>






<?php 
if($data_check == 0){
	$hrID = array("24","577");
	if (in_array($_SESSION['ERP_SESS_ID'], $hrID)){ 
  $query_check = mysqli_query($con,"SELECT * FROM hr_manpower_requisition WHERE status='1' AND id=".$fetch->id);                                       
$result_check = mysqli_fetch_object($query_check);
   $status_check = $result_check->apprv_status; 
?>
<div class="row">
<div class="col-md-8">

                          </div>
   <?php if($status_check == 'Pending'){?>                       
<div class="col-md-4" style="border-style: double;">
<div class="row" style="padding:2px">
<div class="form-group" style="padding:8px">
<label for="inputPassword2" class="sr-only">Remark</label>
    <textarea name="" id="message"  placeholder="Message" class="form-control" rows="3" autocomplete="off"></textarea>
  </div>

  <div class="col-md-4">
    <?php if((($status_check) == 'Pending')){?>
  <a href="" style="text-decoration:none;" onclick="approve_data1st()" class="btn btn-info btn-xs"><b>Approval</b></a>
  <?php }?>
  </div>
  <div class="col-md-4">
  <?php if((($status_check) != 'Recheck') && (($status_check) != 'Approved')){?>
  <a href="" style="text-decoration:none;" onclick="recheck_data()"  class="btn btn-warning btn-xs"><b>Recheck</b></a>
  <?php } ?>
  </div>
  <div class="col-md-4">
  <?php if(($status_check) != 'Cancelled'){?>
  <a href="" style="text-decoration:none;" onclick="cancel_data()"  class="btn btn-danger btn-xs"><b>Reject</b></a>
  <?php } ?>
  </div>
</div>
<?php }?>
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
	
     
            $result = mysqli_query($con,"SELECT * FROM `hr_manpowerreq_message` where `manpwr_id`='$fetch->jrno'  ORDER BY `id` DESC limit $start,$limit"); 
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
                      $prj_name = mysqli_query($con,"SELECT x.*,y.* FROM mstr_emp x,hr_manpowerreq_message y WHERE y.id = $fetch1->id AND x.id = y.message_by");
                      $f_prj_name = mysqli_fetch_object($prj_name);
                      echo $f_prj_name->fullname;
                      ?>
                        </td>

												<td><?php echo $fetch1->massages; ?></td> 
                                               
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



            <!-- /# page wrapper -->



	
            <input type="hidden" id="user_id" value="<?php echo $fetch->jrno ?>">






<?php require_once('../footer.php'); ?>

<script>    

function approve_data1st()

{
  var message = $('#message').val();
    if(message != ''){
    if (confirm('Are you sure you want to Approve this?')) {
var approval = 1;
var id = $('#user_id').val();
var message = $('#message').val();
console.log(message);
$.ajax({

url:"manpreq_approval.php",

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

function approve_data()

{
  var message = $('#message').val();
    if(message != ''){
    if (confirm('Are you sure you want to Approve this?')) {
var approval = 'Approved';
var id = $('#user_id').val();
var message = $('#message').val();
$.ajax({

url:"manpreq_approval.php",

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

function recheck_data()

{
  var message = $('#message').val();
    if(message != ''){
    
    if (confirm('Are you sure you want to Recheck this?')) {
var approval = 'Recheck';
var id = $('#user_id').val();
var message = $('#message').val();
$.ajax({

url:"manpreq_approval.php",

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
var approval = 'Cancelled';
var id = $('#user_id').val();
var message = $('#message').val();
$.ajax({

url:"manpreq_approval.php",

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
<!-- 
            ::Page Nomenclature::

            # Module Name: HR
            # Page Name: view_for_mnreq_pending.php
            # About Page: 
        
            # Creation By: Subhankar Tripathy
            # Creation Date: 14/11/22 

            # Modification By: 
            # Modification Date: 

            # Linked Page(s): 
            # Database Tables: hr_manpower_requisition,hr_department,hr_manpowerreq_message
        -->