<?php
require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>

<?php
if(isset($_GET['p_id']))
{
$p_id = $_GET['p_id'];
}
?>
<?php
if(isset($_GET['sub_id']))
{
$sub_id = $_GET['sub_id'];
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
$(document).ready(function(){
    $('table tr').click(function(){
        window.location = $(this).attr('src');
        return false;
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
                        <h4 class="page-header">Project Date Wish Reports</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
			<?php if(isset($delmsg)) { echo "<i style=color:#D71313; id='massage_view'>".$delmsg."</i>"; } ?>
            <?php if(isset($msg)) { echo "<i style=color:#33D15B; id='massage_view'>".$msg."</i>"; } ?>	
            <span style="float:right; padding-right:10px;">					
								<button onClick='javascript:location.href="pj_report1.php"' class="btn btn-warning btn-xs">Back</button>
    </span>	
					<div class="col-lg-12">
                        
                        <div class="panel panel-default">
                        <div class="panel-heading" style="height: 70px;">                    
								<div class="col-lg-12">						<div class="col-lg-6">	
  
								</div>							
								<div class="col-lg-9 col-md-12 col-sm-12 col-xs-12">						
									<div class="col-lg-12">				
										<div class="col-lg-5 col-md-5 col-sm-5 col-xs-5">						
											<from>
											<p><label>Project-Name :</label>
                                        <b><?php
                                         $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$p_id."'AND status='1'");
                                         $f_prj_name = mysqli_fetch_object($prj_name);
                                         echo $f_prj_name->pname;
                                        
                                        ?></b>
</p>			
										</div>								
																																			
										<div class="col-lg-5 col-md-5 col-sm-5 col-xs-5">								
										<div class='input-group date' id='datepicker1'>	
										<p><label>Sub-Project-Name :</label>
	<b><?php 
    $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$sub_id."'AND status='1'");

    $f_subprj_name = mysqli_fetch_object($sub_prj_name);
    echo $f_subprj_name->spname;
    ?></b>									
</p>
										</div>								
										</div>				
										<!-- <div class="col-lg-3 col-md-5 col-sm-5 col-xs-5">
							
										<div class='input-group date' id='datepicker2' >
										<label>To Date :</label>						
										<input type="date" value="<?php echo date('Y-m-t'); ?>" name="todate" id="todate" placeholder="To Date" class="form-control" autocomplete="off"  placeholder="To Date" >	
																	
										</div>								
										</div>					 -->
                                        <input type="hidden" value="<?php echo $gdate; ?>" name="todate" id="todate" placeholder="To Date" class="form-control" autocomplete="off"  placeholder="To Date" >	
										<div>
                                        <input type="hidden" value="<?php echo $u_id; ?>" name="u_id" id="u_id" placeholder="To Date" class="form-control" autocomplete="off"  placeholder="To Date" >				
										<!-- <input  onclick="data_scr();" type="submit" value="Search" class="btn btn-success btn-xs"/>			 -->
										</div>			
										
										</from>						
										
										<span>							
										<button id="refars"  style="display: none;" onClick='javascript:location.href="dwc_report.php"' class="btn btn-primary btn-xs">Refresh</button>	
										</span>	

    
								
										</div>	
                                    			
										</div>
                                 			
										</div>	
                                        <div style="float:right;">
								<button  onClick='dwc_report();' class="btn btn-primary btn-xs">Download</button>
                                <!-- <a href="dwc_person_report.php?date=<?php echo $gdate;?>"   class="btn btn-warning btn-xs">Back</a> -->
</div>	
										</div>		


<br>

                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead> 
										<tr> 
										<th rowspan="3">Date</th>
                                            <th rowspan="1" colspan="4">Clint</th> <th rowspan="1" colspan="4">Officers</th> 
										</tr> 
                                        <tr> <td>Total</td> <td>Scheduled</td> <td>Comp</td><td>Overdue</td>
										<td>Total</td> <td>Scheduled</td> <td>Comp</td><td>Overdue</td> </tr> 
										</thead> 
                                        <tbody>

										<?php
                                        $from_date =  date('Y-m-01');
                                        $too_date =  date('Y-m-t'); 

for ($x = (date('Y-m-01')); $x <= (date('Y-m-t')); $x++) {
	?>	


<tr class="point" src="pj_report3.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>&date=<?php echo $x ;?>"> 
                                     
									 <td><?php echo $x; ?></td> 
                                     <!-- clint start -->
                                     <td><?php
                                     $result1 = mysqli_query($con,"SELECT * FROM main_ben_project_subject_wish WHERE project_id = $p_id AND sub_project_id = $sub_id AND assign_status = 1"); 					
                                     $fetch1=mysqli_num_rows($result1);
                                     echo $fetch1;
                                     ?></td>
                                     <td><?php 
                                     $prj_bn = mysqli_query($con,"SELECT * FROM main_project_flow_ben_history WHERE
                                     nxt_date = '$x' AND `status_update` != 1 AND project_id = $p_id AND sub_project_id = $sub_id");
                                      $f_prj_bn = mysqli_num_rows($prj_bn);
                                      echo $f_prj_bn;
                                     ?></td>
                                     <td><?php 
                                     $prj_bn = mysqli_query($con,"SELECT * FROM main_project_flow_ben_history WHERE
                                     status_update = 1 AND nxt_date = '$x' AND project_id = $p_id AND sub_project_id = $sub_id");
                                      $f_prj_bn = mysqli_num_rows($prj_bn);
                                      echo $f_prj_bn;
                                     ?></td>
                                     <td><?php
                                     $prj_bn = mysqli_query($con,"SELECT * FROM main_project_flow_ben_history WHERE
                                     nxt_date < '$x' AND status_update != 1 AND project_id = $p_id AND sub_project_id = $sub_id");
                                      $f_prj_bn = mysqli_num_rows($prj_bn);
                                      echo $f_prj_bn;
                                     ?></td>
                                     <!-- clint end -->
                                     <!-- officer Start -->
                                     <td><?php
                                       $result1 = mysqli_query($con,"SELECT * FROM main_officer_contact WHERE project_id = $p_id AND sub_project_id = $sub_id AND assign_status = 1"); 					
                                       $fetch1=mysqli_num_rows($result1);
                                       echo $fetch1;
                                     ?></td>
                                     <td><?php 
                                      $prj_of = mysqli_query($con,"SELECT * FROM main_project_flow_contact_history WHERE
                                      nxt_date = '$x' AND `status_update` != 1 AND project_id = $p_id AND sub_project_id = $sub_id");
                                       $f_prj_of = mysqli_num_rows($prj_of);
                                       echo $f_prj_of;
                                     ?></td>
                                     <td><?php 
                                     $prj_of = mysqli_query($con,"SELECT * FROM main_project_flow_contact_history WHERE
                                     status_update = 1 AND nxt_date = '$x' AND project_id = $p_id AND sub_project_id = $sub_id");
                                      $f_prj_of = mysqli_num_rows($prj_of);
                                      echo $f_prj_of;
                                     ?></td>
                                     <td><?php
                                     $prj_of = mysqli_query($con,"SELECT * FROM main_project_flow_contact_history WHERE
                                     nxt_date < '$x' AND status_update != 1 AND project_id = $p_id AND sub_project_id = $sub_id");
                                      $f_prj_of = mysqli_num_rows($prj_of);
                                      echo $f_prj_of;
                                     ?></td>


</tr>
<?php }?>
    
  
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
            <input type="hidden" id="p_id" value="<?php echo $p_id;?>">
            <input type="hidden" id="sub_id" value="<?php echo $sub_id;?>">
            <!-- /#page-wrapper -->
        <?php require_once('../footer.php'); ?>
        </div>
        <script>    
        function dwc_report()
  {
	var p_id = document.getElementById("p_id").value;
var sub_id =  document.getElementById("sub_id").value;
  $.ajax({
	url:"pj_report2_ajax.php",
	data:{p_id : p_id,sub_id : sub_id},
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
              downloadLink.download = "Project_Date_Wish_Reports.csv";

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
