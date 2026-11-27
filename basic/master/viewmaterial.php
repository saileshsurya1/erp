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

                        <h4 class="page-header">View Details Of Material :</h4>

                    </div>

                    <!-- /.col-lg-12 -->

                </div>

                <?php	

$id=$_GET['p_id'];

$query = mysqli_query($con,"SELECT * FROM prj_material WHERE id = $id");

$fetch = mysqli_fetch_object($query);



?>	

                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here -->    

		<span style="float:right;">

		<a href='mngmaterial.php' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>

		</span>	   

<fieldset>
<div class="col-lg-12">
 <div class="col-lg-6">
	           <legend><h5><b>Basic info:-</b></h5></legend>
</div>
   <div class="col-lg-6">
   <legend>
   <?php 
if((($fetch->status) == '0') && (($fetch->update_status) == 0) ) { echo "<b style='color:#0b86f1'>Waiting For Approve</b>";}
else if((($fetch->update_status) == 1) && (($fetch->status) == '0') ) { echo "<b style='color:#fca10d'>Frist Stage Approved</b>" ;}
else if(($fetch->status) == '1' ) { echo "<b style='color:green'>All Stage Approved</b>" ;}
else if(($fetch->update_status) == 4 ) { echo "<b style='color:#fc0d37'>Reject</b>" ;}
else if(($fetch->update_status) == 3 ) { echo "<b style='color:#d5b406'>Recheck</b>" ;}
?>
</legend>
</div>
</div>

	         	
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

                <label for="inpro">Name: </label>

               <?php echo $fetch->material_name; ?> 

			</div>

			</div>
      <div class="col-lg-4">				

<div class="form-group">

  <label for="jureq">Unit Of Measurement : </label>

  <?php echo $fetch->uom; ?>

</div>

</div>
<div class="col-lg-4">	

<div class="form-group">

  <label for="inpro">Code: </label>

  <?php echo $fetch->code; ?> 

 </div>

</div>
<div class="col-lg-4">	

<div class="form-group">

  <label for="inpro">HSN Code : </label>

  <?php echo $fetch->hsn_code; ?> 

 </div>

</div>
<div class="col-lg-4">	

<div class="form-group">

  <label for="inpro">Last Purchased Price : </label> 

  <?php echo $fetch->lpp; ?> 

 </div>

</div>
<div class="col-lg-4">	

<div class="form-group">

  <label for="inpro">Last Purchased Date : </label>

  <?php 
   $category = mysqli_query($con,"SELECT x.name FROM prj_category x,prj_subgroup y WHERE y.id = $fetch->id AND x.id = y.category_id");
   $category_s = mysqli_fetch_object($category);
   ?>  

  <?php echo $fetch->lpd; ?> 

 </div>

</div>
<div class="col-lg-4">				

<div class="form-group">

  <label for="jureq">Under: </label>

  <?php 
if(($fetch->subcategory_id) == 'Primary'){
   echo  'Primary';

}else{
    $category = mysqli_query($con,"SELECT x.name FROM prj_subcategory x,prj_material y WHERE y.id = $fetch->id AND x.id = y.subcategory_id");
    $category_s = mysqli_fetch_object($category);
    echo $category_s->name;  
}
?>

</div>

</div>
<div class="col-lg-4">	

<div class="form-group">

  <label for="inpro">Category: </label>


  <?php 
  if(($fetch->category_id) != ''){
if(($fetch->category_id) == 'Primary'){
   echo  'Primary';

}else{
    $category = mysqli_query($con,"SELECT x.name FROM prj_category x,prj_material y WHERE y.id = $fetch->id AND x.id = y.category_id");
    $category_s = mysqli_fetch_object($category);
    echo $category_s->name;  
}
  }
?>

 </div>

</div>
<div class="col-lg-4">	

<div class="form-group">

  <label for="inpro">Sub Group: </label>

  <?php 
  if(($fetch->subgroup_id) != ''){
if(($fetch->subgroup_id) == 'Primary'){
   echo  'Primary';

}else{
    $subgroup = mysqli_query($con,"SELECT x.name FROM prj_subgroup x,prj_material y WHERE y.id = $fetch->id AND x.id = y.subgroup_id");
    $subgroups = mysqli_fetch_object($subgroup);
    echo $subgroups->name;  
}
  }
?>

 </div>

</div>
<div class="col-lg-4">	
<div class="form-group">

  <label for="jureq">Group : </label>

  <?php 
  if(($fetch->group_id) != ''){
if(($fetch->group_id) == 'Primary'){
   echo  'Primary';

}else{
    $category = mysqli_query($con,"SELECT x.name FROM prj_group x,prj_material y WHERE y.id = $fetch->id AND x.id = y.group_id");
    $category_s = mysqli_fetch_object($category);
    echo $category_s->name;  
}
  }
?>

</div>

</div>
				</div>
</div>




<div class="row">

<div class="col-lg-12">

    <div class="panel panel-default">

        <!-- .panel-heading -->

        <div class="panel-body">

            <div class="panel-group" id="accordion">

                <div class="panel panel-default">

                    <div class="panel-heading" style="background:yellow">

                        <h4 class="panel-title">

                            <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">Creator Message</a>

                        </h4>

                    </div>

                    <div id="collapseOne" class="panel-collapse collapse">

                        <div class="panel-body">

               <div class="col-lg-10">

                <div class="form-group">

                    <!-- <label style="text-decoration: underline;">Creator Message</label> -->

                    <?php echo $fetch->comment ?>

                </div>

            </div> 

                       </div>

                    </div>

                </div>

                         

            

                

                

              

            </div>

        </div>

        <!-- .panel-body -->

    </div>

    <!-- /.panel -->

</div>

<!-- /.col-lg-12 -->

</div>

<!-- /.row -->



</fieldset>







 <!--row ends here-->

            
          
            <!-- /# page wrapper -->

           
			
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
				
					<div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading" style="background:#19d8c7">
                            <span><b style="font-weight: bold;color:blue">History Of Approve</b>
								</span>
								
								
							</div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead> 
											<tr> 
												<th>#</th>
												<!-- <th>User Type</th> -->
												<th>Stage</th> 
												
												<!-- <th>Designation</th>  -->
												<th>Created By</th> 
                                                <th>Comments</th> 
                                                <th>Created On</th> 
											</tr> 
										</thead> 
                                        <tbody>

<?php
// Pagination
    
    $query = mysqli_query($con, "SELECT COUNT(*) as `num` from `prj_material_message_history` where `meterial_id`='$id'");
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
			   	$result = mysqli_query($con,"SELECT * FROM `prj_subcategory_message_history` WHERE `name` LIKE '%$ename%' AND `subcategory_id`='$id'  ORDER BY `id` asc");
		
                 }
				 else // For Normal
				  {
	
        $result = mysqli_query($con,"SELECT * FROM `prj_material_message_history` where `meterial_id`='$id'  ORDER BY `id` DESC limit $start,$limit"); 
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
												
												<td><?php if(($fetch->stage) == 4){ echo "Reject" ;} 
                                                else if(($fetch->stage) == 1){ echo "Frist Stage" ;}
                                                else if(($fetch->stage) == 2){ echo "Second Stage" ;}
                                                else if(($fetch->stage) == 3){ echo "Recheck" ;}?></td> 
                                                <td>
                                                <?php 
                                                $prj_name = mysqli_query($con,"SELECT x.*,y.* FROM mstr_emp x,prj_subcategory_message_history y WHERE y.id = $fetch->id AND x.id = y.message_by");
                                                $f_prj_name = mysqli_fetch_object($prj_name);
                                                echo $f_prj_name->fullname;
                                                ?>
                                                </td> 
                                            
                                                <td><?php echo $fetch->message; ?></td> 
                                                <td><?php echo $fetch->created_on; ?></td> 
                                                <!-- Date formate -->
												
												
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