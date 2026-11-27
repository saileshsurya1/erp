<?php
require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>

<?php
if(isset($_GET['id'])) // Delete query
{
$id = $_GET['id'];
$del="DELETE  FROM `main_position_master` WHERE `id`=".$id;
$delsql = mysqli_query($con , $del);
if($delsql) { $delmsg="Position Name Deleted Successfully."; }
}
?>
<!-- <?php
$msg = $_GET['msg_'];

?> -->

<html lang="en">
<head>	
	<meta charset="utf-8">        
	<meta http-equiv="X-UA-Compatible" content="IE=edge">        
	<meta name="viewport" content="width=device-width, initial-scale=1">        <title>Manage Job Description : Suryam Group</title>        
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
	<!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->        <!--[if lt IE 9]>        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>        <![endif]-->				 <!-- jQuery -->        
	<script src="../js/jquery.min.js"></script>        
	<!-- Bootstrap Core JavaScript -->        
	<script src="../js/bootstrap.min.js"></script>	
		<!-- Used For Auto Typing Search -->
		<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />		
		<!-- // Used For Auto Typing Search-->			
	<!-- DATETIMEPICKER CDNs -->		
	<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>		
	<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>		
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">		
	<!-- DATETIMEPICKER CDNs -->				
	<link rel="shortcut icon" href="../images/favicon.png" />
	<!--Clock-->
	<script src="../js/clock.js" type="text/javascript"></script>
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
<script>
$(document).ready(function(){
    $('table tr').click(function(){
        window.location = $(this).attr('src');
        return false;
    });
});
</script>
<script type="text/javascript">
				$(document).ready(function () {
					$('#name_s').selectize({
						sortField: 'text'
						});
				});
				</script>
<style>
        table, th, td {
  border: 1px solid #ddd;;
        }
tr.point { cursor: pointer; }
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
                    <div class="col-lg-12">
                        <h4 class="page-header">Project wise Report</h4>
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
                            <div class="row">
                            <div class="col-lg-12">
												<div class="col-lg-3">
												<label>Project Name :</label>
                                        <!-- <input type="text" name="name_s" id="name_s"  class="form-control" placeholder="Enter Name" required/>							 -->
										<select class="form-control" name="name_s" id="name_s">			
										<option value="">--Select--</option>										
										<?php 

$sqll = mysqli_query($con,"SELECT * FROM `prj_project` WHERE status='1'") or die(mysqli_error($con));

while($rr = mysqli_fetch_object($sqll)){

$ids = $rr->id;

$name_b = $rr->pname;

?><option value="<?php echo $ids; ?>"><?php echo $name_b; ?></option><?php	

} ?>																	
										</select>						
</div>
<div class="col-lg-2">
<label>From Date :</label>
										<input type="date" value="<?php echo date('Y-m-01'); ?>" name="frmdate" id="frmdate" placeholder="From Date" class="form-control" autocomplete="off"  placeholder="From Date">	
</div>
<div class="col-lg-2">
<label>To Date :</label>						
										<input type="date" value="<?php echo date('Y-m-t'); ?>" name="todate" id="todate" placeholder="To Date" class="form-control" autocomplete="off"  placeholder="To Date" >	
</div>
<div class="col-lg-2" style="padding-top: 24px;">
<input  onclick="data_scr();" type="submit" value="Search" class="btn btn-success btn-xs"/>		

</div>
<div class="col-lg-2" style="padding-top: 24px;">
<button  onClick='dwc_report();' class="btn btn-primary btn-xs">Download</button>
<button id="refars"  style="display: none;" onClick='javascript:location.href="pj_report1.php"' class="btn btn-info btn-xs">Refresh</button>		
</div>
</div>
</div>
							</div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead> 
										<tr> 
										<th rowspan="3">Sl No</th><th rowspan="3">Project</th> <th rowspan="3">Sub project</th>
                                            <th rowspan="1" colspan="4">Clint</th> <th rowspan="1" colspan="4">Officers</th> 
										</tr> 
                                        <tr> <td>Total</td> <td>Scheduled</td> <td>Comp</td><td>Overdue</td>
										<td>Total</td> <td>Scheduled</td> <td>Comp</td><td>Overdue</td> </tr> 
										</thead> 
                                        <tbody id = "all_data_show">

<?php
// Pagination
$from_date =  date('Y-m-01');
$too_date =  date('Y-m-t'); 

    $query = mysqli_query($con, "SELECT COUNT(*) as `num` from `prj_project` where `status`='1'");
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
			   	// $result = mysqli_query($con,"SELECT * FROM `main_position_master` WHERE `position_name` LIKE '%$ename%'  AND `status`='1'  ORDER BY `position_name` asc");
                   $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid FROM prj_project x,prj_subproject y 
                   WHERE x.id = y.pid AND x.ptype = 'EPC' AND x.status='1' AND y.status ='1' AND x.pname LIKE '%$ename%'  ORDER BY x.id");
                 }
				 else // For Normal
				  {
	
        $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid FROM prj_project x,prj_subproject y 
		WHERE x.id = y.pid AND x.ptype = 'EPC' AND x.status='1' AND y.status ='1' ORDER BY x.id limit $start,$limit");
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
	                                <tr class="point" src="pj_report2.php?p_id=<?php echo $fetch->xid;?>&sub_id=<?php echo $fetch->yid;?>"> 
												<td class="tableRow"><?php echo $i; ?></td> 
												
												<td class="tableRow">
												<?php 
                            $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$fetch->xid."'AND status='1'");
                             $f_prj_name = mysqli_fetch_object($prj_name);
                             echo $f_prj_name->pname;
                             ?>
												</td> 
                                              
												<td class="tableRow">
												<?php 
                            $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$fetch->yid."'AND status='1'");

                             $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                             echo $f_subprj_name->spname;
                             ?>
												</td>
												<!-- Clint start -->
												<td class="tableRow">
                                                    <?php
                        //                         $prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
						// nxt_date BETWEEN '$from_date' AND '$too_date' AND nxt_date < '$too_date' AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
						//  $f_prj_bn = mysqli_num_rows($prj_bn);
                        //  echo $f_prj_bn;
                        $result1 = mysqli_query($con,"SELECT * FROM main_ben_project_subject_wish WHERE project_id = $fetch->xid AND sub_project_id = $fetch->yid AND assign_status = 1"); 					
                                     $fetch1=mysqli_num_rows($result1);
                                     echo $fetch1;
                         ?>
												</td>
<td class="tableRow">
<?php 
                            $prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                            nxt_date BETWEEN '$from_date' AND '$too_date' AND `status_update` != 1
                            AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                             $f_prj_bn = mysqli_num_rows($prj_bn);
                             echo $f_prj_bn;
                             ?>

</td>
<td class="tableRow">
<?php 
                           $prj_bn_c = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                           `status_update` = 1 AND nxt_date BETWEEN '$from_date' AND '$too_date'
                           AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                            $f_prj_bn_c = mysqli_num_rows($prj_bn_c);
                            echo $f_prj_bn_c;
                             ?>


</td>
<td class="tableRow">
<?php 
                            $prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
                            nxt_date BETWEEN '$from_date' AND '$too_date' AND `status_update` != 1
                            AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                             $f_prj_bn = mysqli_num_rows($prj_bn);
                             echo $f_prj_bn;
                             ?>

</td>
<!-- clint end -->
<!-- officer start -->
<td class="tableRow">
<?php 
                            // $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                            // nxt_date BETWEEN '$from_date' AND '$too_date' AND nxt_date < '$too_date'
                            // AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                            //  $f_prj_of = mysqli_num_rows($prj_of);
                            //  echo $f_prj_of;
                            $result1 = mysqli_query($con,"SELECT * FROM main_officer_contact WHERE project_id = $fetch->xid AND sub_project_id = $fetch->yid AND assign_status = 1"); 					
                                       $fetch1=mysqli_num_rows($result1);
                                       echo $fetch1;
                             ?>
		</td>
<td class="tableRow">

<?php 
                             $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                             nxt_date BETWEEN '$from_date' AND '$too_date' AND `status_update` != 1
                             AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                              $f_prj_of = mysqli_num_rows($prj_of);
                              echo $f_prj_of;
                             ?>
</td>
<td class="tableRow">

<?php 
                            $prj_of_c = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                            `status_update` = 1 AND nxt_date BETWEEN '$from_date' AND '$too_date'
                            AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                             $f_prj_of_c = mysqli_num_rows($prj_of_c);
                             echo $f_prj_of_c;
                             ?>
</td>
<td class="tableRow">

<?php 
                             $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
                             nxt_date BETWEEN '$from_date' AND '$too_date' AND `status_update` != 1
                             AND project_id = $fetch->xid AND sub_project_id = $fetch->yid");
                              $f_prj_of = mysqli_num_rows($prj_of);
                              echo $f_prj_of;
                             ?>
</td>

<!-- officer end -->





										</tr>
<?php $i++; } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='6'> $Error_message </td></tr>";
    }
?>
                                        </tbody>
  

                                        <tbody id = "table_show">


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
            <!-- /#page-wrapper -->
        <?php require_once('../footer.php'); ?>
        </div>
        <script>    
        function data_scr()
  {
	document.getElementById("all_data_show").style.display = 'none';
    document.getElementById("refars").style.display = 'block';
var todate = document.getElementById("todate").value;
var name_s =  document.getElementById("name_s").value;
var fr_date =  document.getElementById("frmdate").value;
console.log(name_s);
  $.ajax({
	url:"pj_report1_ajax.php",
	data:{todate : todate,name_s : name_s,fr_date : fr_date},
	type:'POST',
	success:function(response) {
		console.log(response);
		var resp = $.trim(response);                  
		$("#table_show").html(resp);
	}

  });
        } 
</script>
<script>    
        function dwc_report()
  {
	var todate = document.getElementById("todate").value;
var name_s =  document.getElementById("name_s").value;
var fr_date =  document.getElementById("frmdate").value;
  $.ajax({
	url:"pj_report1_ajax2.php",
	data:{todate : todate,name_s : name_s,fr_date : fr_date},
	type:'POST',
	success:function(response) {
		// alert("Report is downloaded.");
             /*
               * Make CSV downloadable
               */
              var downloadLink = document.createElement("a");
              var fileData = ['\ufeff'+response];

              var blobObject = new Blob(fileData,{
                 type: "text/csv;charset=utf-8;"
               });

              var url = URL.createObjectURL(blobObject);
              downloadLink.href = url;
              downloadLink.download = "Project_Wish_Reports.csv";

              /*
               * Actually download CSV
               */
              document.body.appendChild(downloadLink);
              downloadLink.click();
              document.body.removeChild(downloadLink);

        
	}

  });
        } 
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

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>
<!-- 
            ::Page Nomenclature::

            # Module Name: Telecaller
            # Page Name: pj_report1.php
            # About Page: Project wish Telecaller report.
        
            # Creation By: Subhankar Tripathy
            # Creation Date: 2022-10-06 

            # Modification By: 
            # Modification Date: 

            # Linked Page(s): 
            # Database Tables: main_project_flow_ben_history,main_project_flow_contact_history
        -->