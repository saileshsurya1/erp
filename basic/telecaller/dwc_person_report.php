<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
if(isset($_GET['date'])) // Fetch query w.r.t `id` 
{
$gdate = $_GET['date'];
}
?>
<!DOCTYPE html>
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
	<!--//Clock-->
	<script>
	$(document).ready(function() {   startclock ();})
</script>
<script>      
$(function () {$('#datepicker1').datetimepicker({format:'YYYY-MM-DD',});});</script>
<script>  
$(function () {        
$('#datepicker2').datetimepicker({
	format:'YYYY-MM-DD',        
});      
	});
</script>
<script type="text/javascript">
    $(function () {
        $("#cltrackselect").change(function () {
            if ($(this).val() !== "") {
                $("#cltrckfname").show();
            } else {
                $("#cltrckfname").hide();
            }
        });
    });
</script>
<script type="text/javascript">
    $(function () {
        $("#cltrackselect").change(function () {
            if ($(this).val() !== "") {
                document.getElementById("submitdt").style.position = "absolute";
            } 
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
					<h4 class="page-header">Date Calling Report Name Wise</h4>  </div> 
					<span style="float:right">
					<a href="dwc_report.php"   class="btn btn-warning btn-xs">Back</a>    
</span>               
					<!-- /.col-lg-12 -->            
				</div>  
				<br>          
				<div class ="row">            	
					<div class="col-lg-12">            
						<div class="panel panel-default">            	
							<div class="panel-heading" style="height: 70px;">                    
								<div class="col-lg-12">						<div class="col-lg-3">						
								<!--<button onClick='javascript:location.href="manpreq.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD MANPOWER REQUISITION</button>-->	
								</div>							
								<div class="col-lg-9 col-md-12 col-sm-12 col-xs-12">						
									<div class="col-lg-12">				
										<div class="col-lg-3 col-md-5 col-sm-5 col-xs-5">						
											<from>
											<label>Name :</label>
                                        <!-- <input type="text" name="name_s" id="name_s"  class="form-control" placeholder="Enter Name" required/>							 -->
										<select class="form-control" name="name_s" id="name_s">			
										<option value="">--Select--</option>										
										<?php 

$sqll = mysqli_query($con,"SELECT x.* FROM mstr_emp x WHERE x.status='1'") or die(mysqli_error($con));

while($rr = mysqli_fetch_object($sqll)){

$ids = $rr->id;

$name_b = $rr->fullname;

?><option value="<?php echo $ids; ?>"><?php echo $name_b; ?></option><?php	

} ?>																	
										</select>						
										</div>								
																																			
										<div class="col-lg-3 col-md-5 col-sm-5 col-xs-5">								
										<div class='input-group date' id='datepicker1'>	
										<label>Date :</label>
										<input type="text" value="<?php echo $gdate; ?>" name="frmdate" id="frmdate" placeholder="From Date" class="form-control" autocomplete="off"  placeholder="From Date" disabled>	
				
										</div>								
										</div>				
										<!-- <div class="col-lg-3 col-md-5 col-sm-5 col-xs-5">
                                        <?php 
$date = date('Y-m-d');
$str = strtotime($date);
$date = strtotime("+7 day", $str);
$after30days = date('Y-m-d', $date);
?>								
										<div class='input-group date' id='datepicker2' >
										<label>To Date :</label>						
										<input type="date" value="<?php echo date('Y-m-t'); ?>" name="todate" id="todate" placeholder="To Date" class="form-control" autocomplete="off"  placeholder="To Date" >	
																	
										</div>								
										</div>					 -->
										
										<div class="col-lg-3 col-md-5 col-sm-5 col-xs-5" style="padding-top: 24px">
														
										<input  onclick="data_scr();" type="submit" value="Search" class="btn btn-success btn-xs"/>		
												
										</div>			
										
										</from>						
										
										<span>							
										
										</span>	
										
                                        <span style="float:right">
								<button  onClick='dwc_report();' class="btn btn-primary btn-xs">Download</button><br>
								<a id="refars"  style="display: none;" onClick='javascript:location.href="dwc_person_report.php?date=<?php echo $gdate;?>"' class="btn btn-info btn-xs">Refresh</a>
                                <!-- <a href="dwc_report.php"   class="btn btn-warning btn-xs">Back</a> -->
								</span>		
</div>								
										</div>	
                                    			
										</div>
                                 			
										</div>		
										</div>			
										<!-- panel heading ends-->
										<div class="panel-body">	
										<div class="table-responsive">
                                        

                                        <table class="table table-striped">
                                        <thead> 
											<tr> 
												
												<th>Sl No</th> 
                                                 <th>Persons</th>
                                                 <th>Overdue</th>
												<th>Scheduled</th>
												<th>Comp</th> 
                                                <th>Pending</th> 
												<th>Operation</th> 
											</tr> 
										</thead> 
                                        <tbody id="all_data_show">

<?php
// Pagination
    
    // $query = mysqli_query($con, "SELECT COUNT(*) as `num` from `main_position_master` where `status`='1'");
	$query = mysqli_query($con, "SELECT COUNT(follow_up_by) as `num` FROM main_project_flow_ben_history WHERE nxt_date <= '$gdate' GROUP BY id
	UNION 
	SELECT COUNT(follow_up_by) as `num` FROM main_project_flow_contact_history WHERE nxt_date <= '$gdate' GROUP BY id");
    $total_pages = mysqli_fetch_array($query);
	if($total_pages != 0){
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
	
        $result = mysqli_query($con,"SELECT follow_up_by FROM main_project_flow_ben_history WHERE nxt_date <= '$gdate' 
        UNION 
        SELECT follow_up_by FROM main_project_flow_contact_history WHERE nxt_date <= '$gdate' limit $start,$limit"); 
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
												
                                        <td><?php 
                                         $c_name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE id = '".$fetch->follow_up_by."'AND status='1'");
                                         $c_name = mysqli_fetch_object($c_name);
                                         echo $c_name->fullname;
                                        
                                        ?></td>
                                        <td>
                                        <?php
						
						$prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
						`nxt_date` < '$gdate' AND `status_update` != 1 AND follow_up_by = $fetch->follow_up_by");
						 $f_prj_bn = mysqli_num_rows($prj_bn);
						 $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
						`nxt_date` < '$gdate' AND `status_update` != 1 AND follow_up_by = $fetch->follow_up_by");
						 $f_prj_of = mysqli_num_rows($prj_of);
						 $t_o = ($f_prj_bn + $f_prj_of);
						 echo $t_o;
	?>
                                        </td>
                                        <td>
	<?php
$prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
						`nxt_date` = '$gdate' AND follow_up_by = $fetch->follow_up_by  AND `status_update` != 1");
						 $f_prj_bn = mysqli_num_rows($prj_bn);
						 $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
						`nxt_date` = '$gdate' AND follow_up_by = $fetch->follow_up_by  AND `status_update` != 1");
						 $f_prj_of = mysqli_num_rows($prj_of);
						 $t_o = ($f_prj_bn + $f_prj_of);
						 echo $t_o;
?>
</td>
<td>
	<?php
$prj_bn_c = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
						`status_update` = 1 AND follow_up_by = $fetch->follow_up_by AND `nxt_date` = '$gdate'");
						 $f_prj_bn_c = mysqli_num_rows($prj_bn_c);
						 $prj_of_c = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
						`status_update` = 1 AND follow_up_by = $fetch->follow_up_by AND `nxt_date` = '$gdate'");
						 $f_prj_of_c = mysqli_num_rows($prj_of_c);
						 $t_o_c = ($f_prj_bn_c + $f_prj_of_c);
						 echo $t_o_c;
?>
</td>
<td>
	<?php
$prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
						`nxt_date` = '$gdate' AND `status_update` != 1 AND follow_up_by = $fetch->follow_up_by");
						 $f_prj_bn = mysqli_num_rows($prj_bn);
						 $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
						`nxt_date` = '$gdate' AND `status_update` != 1 AND follow_up_by = $fetch->follow_up_by");
						 $f_prj_of = mysqli_num_rows($prj_of);
						 $t_o = ($f_prj_bn + $f_prj_of);
						 echo $t_o;
?>
</td>
<td>
<a href="dwc_project_report.php?date=<?php echo $gdate;?>&u_id=<?php echo $fetch->follow_up_by;?>"
  style='text-decoration:none' class='btn btn-info btn-xs'><b>Next</b></a>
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

<tbody id = "table_show">
</tbody>


                                    </table>
<?php 
//Displaying Pagination. 
 if(!isset($_GET['ename']))
    {
   echo $pagination;
    } 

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
        	
							
        <!-- /#wrapper -->

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>
<script>    
        function data_scr()
  {
	document.getElementById("all_data_show").style.display = 'none';
    document.getElementById("refars").style.display = 'block';
var name_s =  document.getElementById("name_s").value;
var fr_date =  document.getElementById("frmdate").value;
console.log(name_s);
  $.ajax({
	url:"dwc_person_report_ajax.php",
	data:{name_s : name_s,fr_date : fr_date},
	type:'POST',
	success:function(response) {
		var resp = $.trim(response);                  
		$("#table_show").html(resp);
	}

  });
        } 
</script>
<script>    
        function dwc_report()
  {
var name_s =  document.getElementById("name_s").value;
var fr_date =  document.getElementById("frmdate").value;
  $.ajax({
	url:"dwc_person_report_ajax2.php",
	data:{name_s : name_s,fr_date : fr_date},
	type:'POST',
	success:function(response) {
		// alert("Report is downloaded.");
		var downloadLink = document.createElement("a");
              var fileData = ['\ufeff'+response];

              var blobObject = new Blob(fileData,{
                 type: "text/csv;charset=utf-8;"
               });

              var url = URL.createObjectURL(blobObject);
              downloadLink.href = url;
              downloadLink.download = "Date_Calling_Report_Name_Wish.csv";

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

<!-- 
            ::Page Nomenclature::

            # Module Name: Telecaller
            # Page Name: dwc_person_report.php
            # About Page: .
        
            # Creation By: Subhankar Tripathy
            # Creation Date: 2022-09-22 

            # Modification By: 
            # Modification Date: 

            # Linked Page(s): 
            # Database Tables: main_officer_contact,main_position_master,
        -->