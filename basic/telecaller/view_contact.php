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

                        <h4 class="page-header">View Details Of Official Contacts</h4>

                    </div>

                    <!-- /.col-lg-12 -->

                </div>

 	   

                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here -->    

		<span style="float:right;">

		<a href='ac_view.php' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>

		</span>	   

<fieldset>

	           <legend><h5><b>Basic info:-</b></h5></legend>



	           <?php	

					$id=$_GET['id'];

					$query = mysqli_query($con,"SELECT main_add_official_contacts.*, main_position_master.position_name,prj_state.sname,prj_district.distname,prj_block.blockname,prj_gpanchayat.gpname,prj_village.villagename,prj_habitat.habitatname
          FROM
          (((((((`main_add_official_contacts`
          LEFT JOIN main_position_master ON main_add_official_contacts.position_id = main_position_master.id)
          LEFT JOIN prj_state ON main_add_official_contacts.state_id = prj_state.id)
          LEFT JOIN prj_district ON main_add_official_contacts.dist_id = prj_district.id)
          LEFT JOIN prj_block ON main_add_official_contacts.block_id = prj_block.id)
          LEFT JOIN prj_gpanchayat ON main_add_official_contacts.gp_id = prj_gpanchayat.id)
          LEFT JOIN prj_village ON main_add_official_contacts.vill_id = prj_village.id)
          LEFT JOIN prj_habitat ON main_add_official_contacts.habitat = prj_habitat.id) WHERE main_add_official_contacts.id = $id");

					$fetch = mysqli_fetch_object($query);



				?>		
 <!-- <center><?php if(($fetch->status)== '1'){echo "<b class='btn btn-success btn-xs'>Approved</b>";}else if(($fetch->status)== '3'){echo "<b class='btn btn-danger btn-xs'>Reject</b>";}else if(($fetch->status)== '2'){echo "<b class='btn btn-warning btn-xs'>Pending</b>";}?><br>
<?php if(($fetch->update_on)== '0000-00-00 00:00:00'){echo "";}else{ echo "Update On : $fetch->update_on";}?></center> -->
         <div class="col-lg-12">

        <!-- <div class="col-lg-4">				

				    <div class="form-group">

            <label for="inpro">Name: </label>

<?php echo $fetch->name; ?> <a href="hist_view_contact.php?id=<?php echo $fetch->id;?>" class='btn btn-success btn-xs'>History</a>

            </div>
     

		</div> -->




    
			<div class="col-lg-4">	

            <div class="form-group">

                <label for="inpro">Position Name: </label>

               <?php echo $fetch->position_name; ?> 

			</div>

			</div>
      <div class="col-lg-4">				

<div class="form-group">

  <label for="jureq">Lavel: </label>

  <?php echo $fetch->level; ?>

</div>

</div>
<div class="col-lg-4">	

<div class="form-group">

  <label for="inpro">State: </label>

  <?php echo $fetch->sname; ?> 

 </div>

</div>
				</div>


	      <div class="col-lg-12">

             <div class="col-lg-4">  

<div class="form-group">

  <label for="dept">District: </label>

  <?php if(($fetch->distname) != ''){ echo $fetch->distname;}else{ echo "No Record Found.";}?>

</div>

</div>
<div class="col-lg-4">        

<div class="form-group">

  <label for="pname">Block:</label>

  <?php if(($fetch->blockname) != ''){ echo $fetch->blockname;}else{ echo "No Record Found.";}?>

</div>

</div>
<div class="col-lg-4">        

<div class="form-group">

  <label for="jloca">Gram Panchayat:</label>
  <?php if(($fetch->gpname) != ''){ echo $fetch->gpname;}else{ echo "No Record Found.";}?>



</div>

</div>
				</div>

       

            <div class="col-lg-12"> 
           
                
<div class="col-lg-4">        

<div class="form-group">

  <label for="promo">Village:</label>
  <?php if(($fetch->villagename) != ''){ echo $fetch->villagename;}else{ echo "No Record Found.";}?>


</div>

</div>
<div class="col-lg-4">  

<div class="form-group">

    <label for="dept">Habitat: </label>
    <?php if(($fetch->habitatname) != ''){ echo $fetch->habitatname;}else{ echo "No Record Found.";}?>
  

</div>

</div>
                     
        </div>



</div>
</fieldset>







 <!--row ends here-->

            
          
            <!-- /# page wrapper -->

           
			
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
				
					<div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                            <span><b style="font-weight: bold;color:blue">History Of Position Holder's</b>
								</span>
								
								<!-- <span style="float:right;">
								<form name='search' method='get'>
									<input type='text' name='ename' oninput="this.value = this.value.toUpperCase()" onkeydown="return /[a-z]/i.test(event.key)" placeholder='Search Name' autocomplete='off' style="width:95px;" required>
									<input type='submit' value='Search' class="btn btn-success btn-xs">
								</form>
								</span> -->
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
												<th>Sl No</th>
												<!-- <th>User Type</th> -->
												<th>Name</th> 
												
												<!-- <th>Designation</th>  -->
												<th>Contact No</th> 
                                                <th>Alternative Contact No</th> 
                                                <th>Email ID</th>
                                                <th>Date From</th> 
                                                <th>Date To</th> 
                                                <th>Status</th> 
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
	        
				$ename = mysqli_real_escape_string($con,$_GET['ename']); // Prevent SQL-Injection
			   	$result = mysqli_query($con,"SELECT * FROM `main_add_official_contacts_history` WHERE `name` LIKE '%$ename%'  ORDER BY `id` asc");
		
                 }
				 else // For Normal
				  {
	
        $result = mysqli_query($con,"SELECT * FROM `main_add_official_contacts_history` where `contact_h_id`='$id'  ORDER BY `id` DESC limit $start,$limit"); 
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
												<td><?php echo $i; ?></td> 
												
												<td><?php echo $fetch->name; ?></td> 
                                                <td><?php echo $fetch->contact; ?></td> 
                                                <td><?php if(($fetch->alt_contact) != ''){ echo $fetch->alt_contact;}else{ echo "No Record Found";}?></td>
                                                <!-- <td><?php echo $fetch->alt_contact; ?></td>  -->
                                                <td><?php echo $fetch->email; ?></td> 
                                                <!-- Date formate -->
												<td><?php
                                                $newDate = date("d/m/y", strtotime($fetch->assine_date));  
                                                echo $newDate; ?></td>
												<td>
                          <?php  $newDate1 = date("d/m/y", strtotime($fetch->end_date));  
                                                ?>
                          <?php if(($fetch->end_date) == 0000-00-00){ echo "New";}else{ echo
                                                $newDate1;} ?></td>

         <td><?php if(($fetch->status) == 1){echo "<b style='color:green'>Approved</b>";}else if(($fetch->status) == 2){echo "<b style='color:#e3b408'>Pending</b>";}
         else if(($fetch->status) == 3){echo "<b style='color:red'>Reject</b>";}?></td> 
												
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



<?php require_once('../footer.php'); ?>



</div> 

<!-- /#wrapper -->





<!-- Metis Menu Plugin JavaScript -->

        <script src="../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../js/startmin.js"></script>

</body>

</html>