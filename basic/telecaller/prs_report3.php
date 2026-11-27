<?php
require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>

<?php
if(isset($_GET['date'])) // Fetch query w.r.t `id` 
{
$gdate = $_GET['date'];
}
?>
<?php
if(isset($_GET['u_id'])) // Fetch query w.r.t `id` 
{
$u_id = $_GET['u_id'];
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
                        <h4 class="page-header">Todays Followup Report Person</h4>
                        <span style="float:right">
                        <a href="prs_report2.php?date=<?php echo $gdate;?>&u_id=<?php echo $u_id;?>"   class="btn btn-warning btn-xs">Back</a>
</span>  
                    </div>
    
                    <!-- /.col-lg-12 -->
                    <div class ="row">            	
					<div class="col-lg-12">            
						<div class="panel panel-default">            	
							<div class="panel-heading" style="height: 70px;">                    
								<div class="col-lg-12">						<div class="col-lg-6">						
								<!--<button onClick='javascript:location.href="manpreq.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD MANPOWER REQUISITION</button>-->	
								</div>							
								<div class="col-lg-9 col-md-12 col-sm-12 col-xs-12">						
									<div class="col-lg-12">				
										<div class="col-lg-5 col-md-5 col-sm-5 col-xs-5">						
											<from>
											<p><label>Name :</label>
                                        <b><?php
                                         $c_name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE id = '".$u_id."'AND status='1'");
                                         $c_name = mysqli_fetch_object($c_name);
                                         echo $c_name->fullname;
                                        
                                        ?></b>
</p>			
										</div>								
																																			
										<div class="col-lg-3 col-md-5 col-sm-5 col-xs-5">								
										<div class='input-group date' id='datepicker1'>	
										<p><label>Date :</label>
	<b><?php echo $gdate;?></b>									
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

										<!-- panel heading ends-->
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
                                        <tbody>

<?php
        $result = mysqli_query($con,"SELECT project_id,sub_project_id FROM main_project_flow_ben_history WHERE EXISTS 
        (SELECT id FROM main_project_flow_ben_history WHERE nxt_date <= '$gdate' AND follow_up_by = $u_id) 
        UNION 
        SELECT project_id,sub_project_id FROM main_project_flow_contact_history WHERE EXISTS
         (SELECT id FROM main_project_flow_contact_history WHERE nxt_date <= '$gdate' AND follow_up_by = $u_id)");
		
$i=1;
    while($fetch=mysqli_fetch_object($result))
	    {
?>
	                                <tr class="point" src="prs_report4.php?u_id=<?php echo $u_id;?>&date=<?php echo $gdate;?>&p_id=<?php echo $fetch->project_id;?>&sub_id=<?php echo $fetch->sub_project_id;?>"> 
												<td class="tableRow"><?php echo $i; ?></td> 
												
												<td class="tableRow">
												<?php 
                            $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$fetch->project_id."'AND status='1'");
                             $f_prj_name = mysqli_fetch_object($prj_name);
                             echo $f_prj_name->pname;
                             ?>
												</td> 
                                              
												<td class="tableRow">
												<?php 
                            $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$fetch->sub_project_id."'AND status='1'");

                             $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                             echo $f_subprj_name->spname;
                             ?>
												</td>
												<!-- Clint start -->
												<td class="tableRow">


                                                <?php 
                            $result1 = mysqli_query($con,"SELECT * FROM main_ben_project_subject_wish WHERE project_id = $fetch->project_id AND sub_project_id = $fetch->sub_project_id AND assign_status = 1"); 					
                            $fetch1=mysqli_num_rows($result1); 
                            echo $fetch1;
                             ?>


												<!-- <?php 
                                             $resultqx= mysqli_query($con,"SELECT * FROM main_project_flow_ben_history 
                                             WHERE project_id = $fetch->project_id AND sub_project_id = $fetch->sub_project_id AND nxt_date <= '$gdate' AND follow_up_by = $u_id GROUP BY ben_id;");
$fetchx=mysqli_num_rows($resultqx);
if($fetchx > 0){

                                                $resultq = mysqli_query($con,"SELECT * FROM main_project_flow_ben_history 
                                                WHERE project_id = $fetch->project_id AND sub_project_id = $fetch->sub_project_id AND nxt_date <= '$gdate' AND follow_up_by = $u_id GROUP BY ben_id;");
$fetchq=mysqli_fetch_object($resultq);
                           
                           if(($fetchq->unik_id) != ''){
                            $prj_bn = mysqli_query($con,"SELECT * FROM main_ben_project_subject_wish 
                            WHERE project_id = $fetch->project_id AND sub_project_id = $fetch->sub_project_id AND assign_status = 1
                            AND oder_add_u_id = '$fetchq->unik_id' AND id = '$fetchq->ben_id';");
                             $f_prj_bn = mysqli_num_rows($prj_bn);
                              echo $f_prj_bn;  
                           }else{

                           }
                        }else{
                            echo '0';
                        }
                             ?> -->
												</td>
<td class="tableRow">
<?php 
                            $prj_bn_sc = mysqli_query($con,"SELECT * FROM main_project_flow_ben_history 
                            WHERE nxt_date = '$gdate' AND follow_up_by = $u_id AND project_id = $fetch->project_id 
                            AND sub_project_id = $fetch->sub_project_id AND status_update = 0;");
                             $f_prj_bn_sc = mysqli_num_rows($prj_bn_sc);
                             echo $f_prj_bn_sc;
                             ?>

</td>
<td class="tableRow">
<?php 
                            $prj_bn_com = mysqli_query($con,"SELECT * FROM main_project_flow_ben_history 
                            WHERE nxt_date <= '$gdate' AND follow_up_by = $u_id AND project_id = $fetch->project_id 
                            AND sub_project_id = $fetch->sub_project_id AND status_update = 1;");
                             $f_prj_bn_com = mysqli_num_rows($prj_bn_com);
                             echo $f_prj_bn_com;
                             ?>


</td>
<td class="tableRow">
<?php 
                            $prj_bn_ovr = mysqli_query($con,"SELECT * FROM main_project_flow_ben_history 
                            WHERE nxt_date = '$gdate' AND follow_up_by = $u_id AND project_id = $fetch->project_id 
                            AND sub_project_id = $fetch->sub_project_id AND status_update = 0;");
                             $f_prj_bn_ovr = mysqli_num_rows($prj_bn_ovr);
                             echo $f_prj_bn_ovr;
                             ?>

</td>
<!-- clint end -->
<!-- officer start -->
<td class="tableRow">
<?php 
                            // $prj_of = mysqli_query($con,"SELECT * FROM main_project_flow_contact_history 
                            // WHERE nxt_date <= '$gdate' AND follow_up_by = $u_id AND project_id = $fetch->project_id AND sub_project_id = $fetch->sub_project_id;");
                            //  $f_prj_of = mysqli_num_rows($prj_of);
                            //  echo $f_prj_of;

                            $prj_of = mysqli_query($con,"SELECT * FROM main_officer_contact 
                            WHERE  project_id = $fetch->project_id AND sub_project_id = $fetch->sub_project_id;");
                             $f_prj_of = mysqli_num_rows($prj_of);
                             echo $f_prj_of;
                             ?>
		</td>
<td class="tableRow">

<?php 
                            $prj_bn_sc = mysqli_query($con,"SELECT * FROM main_project_flow_contact_history 
                            WHERE nxt_date = '$gdate' AND follow_up_by = $u_id AND project_id = $fetch->project_id 
                            AND sub_project_id = $fetch->sub_project_id AND status_update = 0;");
                             $f_prj_bn_sc = mysqli_num_rows($prj_bn_sc);
                             echo $f_prj_bn_sc;
                             ?>
</td>
<td class="tableRow">

<?php 
                            $prj_bn_com = mysqli_query($con,"SELECT * FROM main_project_flow_contact_history 
                            WHERE nxt_date = '$gdate' AND follow_up_by = $u_id AND project_id = $fetch->project_id 
                            AND sub_project_id = $fetch->sub_project_id AND status_update = 1;");
                             $f_prj_bn_com = mysqli_num_rows($prj_bn_com);
                             echo $f_prj_bn_com;
                             ?>
</td>
<td class="tableRow">

<?php 
                            $prj_bn_ovr = mysqli_query($con,"SELECT * FROM main_project_flow_contact_history 
                            WHERE nxt_date = '$gdate' AND follow_up_by = $u_id AND project_id = $fetch->project_id 
                            AND sub_project_id = $fetch->sub_project_id AND status_update = 0;");
                             $f_prj_bn_ovr = mysqli_num_rows($prj_bn_ovr);
                             echo $f_prj_bn_ovr;
                             ?>
</td>

<!-- officer end -->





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
        </div>
            <!-- /#page-wrapper -->
        <?php require_once('../footer.php'); ?>
        </div>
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
        function dwc_report()
  {
	var todate = document.getElementById("todate").value;
var u_id =  document.getElementById("u_id").value;
  $.ajax({
	url:"prs_report3_ajax.php",
	data:{todate : todate,u_id : u_id},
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
              downloadLink.download = "Todays_Followup_Report_Person.csv";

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
        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>
<!-- 
            ::Page Nomenclature::

            # Module Name: Telecaller
            # Page Name: prs_report3.php
            # About Page: .
        
            # Creation By: Subhankar Tripathy
            # Creation Date: 2022-09-29 

            # Modification By: 
            # Modification Date: 

            # Linked Page(s): 
            # Database Tables: main_project_flow_contact_history,main_project_flow_ben_history,prj_subproject,prj_project
        -->