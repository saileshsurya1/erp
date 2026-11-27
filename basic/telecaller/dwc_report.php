<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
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
					<h4 class="page-header">Date wise Calling Report</h4>  </div>                    
					<!-- /.col-lg-12 -->            
				</div>            
				<div class ="row">            	
					<div class="col-lg-12">            
						<div class="panel panel-default">            	
							<div class="panel-heading">                    
							<div class="row">
											<div class="col-lg-12">
												<div class="col-lg-3">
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
<button id="refars"  style="display: none;" onClick='javascript:location.href="dwc_report.php"' class="btn btn-info btn-xs">Refresh</button>		
</div>
</div>
</div>
										<!-- panel heading ends-->
										<div class="panel-body">	
										<div class="table-responsive">
                                        

                                        <table class="table table-striped">
                                        <thead> 
											<tr> 
											
												<th>Date</th> 
                                                 <th>Overdue</th>
												<th>Scheduled</th>
												<th>Comp</th>
												<th>Pending</th> 
												<th>Operation</th> 
											</tr> 
										</thead> 
                                        <tbody id = "all_data_show">

										<?php
for ($x = (date('Y-m-01')); $x <= (date('Y-m-t')); $x++) {
	?>		

	                                    <tr> 
											
                                     
									 <td><?php echo $x; ?></td> 
<td>
	<?php
						
						$prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
						`nxt_date` < '$x' AND `status_update` != 1");
						 $f_prj_bn = mysqli_num_rows($prj_bn);
						 $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
						`nxt_date` < '$x' AND `status_update` != 1");
						 $f_prj_of = mysqli_num_rows($prj_of);
						 $t_o = ($f_prj_bn + $f_prj_of);
						 echo $t_o;
	?>
</td>
<td>
	<?php
$prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
						`nxt_date` = '$x' AND `status_update` != 1");
						 $f_prj_bn = mysqli_num_rows($prj_bn);
						 $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
						`nxt_date` = '$x' AND `status_update` != 1");
						 $f_prj_of = mysqli_num_rows($prj_of);
						 $t_o = ($f_prj_bn + $f_prj_of);
						 echo $t_o;
?>
</td>
<td>
	<?php
$prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
						`status_update` = 1 AND nxt_date = '$x'");
						 $f_prj_bn = mysqli_num_rows($prj_bn);
						 $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
						`status_update` = 1 AND nxt_date = '$x'");
						 $f_prj_of = mysqli_num_rows($prj_of);
						 $t_o = ($f_prj_bn + $f_prj_of);
						 echo $t_o;
?>
</td>
<td>
	<?php
$prj_bn = mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE
						`nxt_date` = '$x' AND `status_update` != 1");
						 $f_prj_bn = mysqli_num_rows($prj_bn);
						 $prj_of = mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE
						`nxt_date` = '$x' AND `status_update` != 1");
						 $f_prj_of = mysqli_num_rows($prj_of);
						 $t_o = ($f_prj_bn + $f_prj_of);
						 echo $t_o;
?>
</td>
<td>
<a href="dwc_person_report.php?date=<?php echo $x;?>"
  style='text-decoration:none' class='btn btn-info btn-xs'><b>Next</b></a>
</td>
									
										</tr> 
										<?php }?>
</tbody>
<tbody id = "table_show">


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

<!-- /#page-wrapper --><?php require_once('../footer.php'); ?>   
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
	url:"dwc_report_ajax.php",
	data:{todate : todate,name_s : name_s,fr_date : fr_date},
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
	var todate = document.getElementById("todate").value;
var name_s =  document.getElementById("name_s").value;
var fr_date =  document.getElementById("frmdate").value;
  $.ajax({
	url:"dwc_report_ajax2.php",
	data:{todate : todate,name_s : name_s,fr_date : fr_date},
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
              downloadLink.download = "Date_wise_Calling_Report.csv";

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
</div><!-- /#wrapper --> 
<!-- Metis Menu Plugin JavaScript -->        
<script src="../js/metisMenu.min.js"></script>        
<!-- Custom Theme JavaScript -->        
<script src="../js/startmin.js"></script>
</body>
</html>