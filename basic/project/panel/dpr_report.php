<?php require_once('../../config.php'); ?>
 

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>DPR Work Report : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="images/favicon.png" />

        <!-- DATETIMEPICKER CDNs -->
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
     
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <style>
            label{
                text-align: center;
            }
            .glyphicon{
                line-height: 0 !important;
            }
        </style>

        <!-- DATETIMEPICKER CDNs -->
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
<script>
   $(function () {
    $('#datetimepicker1').datetimepicker({format:'YYYY-MM-DD'});
  });
</script>
    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color:#2e5f77;">
               
			   <?php require_once('../../header.php'); // include Header Portion ?>
               
			   <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">DPR Work Report</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
                <span style="float:right; padding-right:10px;">
                                
                                <!-- <form method="post" class="form-inline" action="downld_reprt.php"> 
                                    
                                    <input type="submit" name="smtdown_treport" value="Download ALL" class="btn btn-warning btn-xs"> 
                                
                                </form>  -->
                                
                </span>  
				
			<form name="form" method="get" class="forms-sample">							
				<div class="col-lg-12">
                   
				   <div class="col-lg-3">   
                        <div class="form-group"> 
                            <label for="date">Date</label>
                            <div class='input-group date' id='datetimepicker1'>
                                <input type="text" class="form-control" name="dpr_date" id="dpr_date" required placeholder="Select Date">
                                <span class="input-group-addon">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                </span>
                            </div>
                        </div>
                    </div>
					
					
					<input type="submit" id="search" value="Get Details" class="btn btn-success btn-xs" style="margin-top:23px;">
												 
				</div>
			</form>	
<?php 
if(isset($_GET['dpr_date'])) // Show only if `search` is made
{ ?>
   
				<div>
                                    <table class="table table-striped">
                                        <thead> 
											<tr style="color: white;background-color: #2e5f77;"> 
												<th>Employee Name</th>
												<th>DPR Status</th>
                                                <th>Store DPR Status</th>
                                                <th>Site Visit DPR Status</th>	
											</tr> 
										</thead> 
										
                                        <tbody>
<?php  
$dpr_date = $_GET['dpr_date'];
//echo $dpr_date;

// $dpr_dt = mysqli_query($con,"SELECT DATE(`created_on`) as dtdpr FROM `prj_dpr_work`" );
// $fetchdt = mysqli_fetch_object($dpr_dt);
// $new_dt = $fetchdt->dtdpr;


$dpr_emp_id = mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1' and `id` IN ('124','121','99','159','146','182','217','126','181','179','96','131','122','21','95','119','115','130','139','233','234','235','106','145','204','135','103','110','236','205','111','114','156','169','128','144','163','240','161','241','109','242','230','138','136','149','38','94','244','154','116','108','150','98','89','152','118','171','155','105','88','120','64','66','249','212','180','252','170','153','185','253','206','184','186','192','188','224','258','259','260','261','262','209','208','210','211','228','202','265','266','222','221','199','269','134','215')");
while($fetch_name = mysqli_fetch_object($dpr_emp_id))
    {
        
        $empid = $fetch_name->id;
        //echo $empid;

        $dpr_status="SELECT count(*) as `dpr_total` FROM `prj_dpr_work` WHERE `report_submit_by`=$empid AND DATE(`created_on`) = '$dpr_date'" ;
        $dpr_status1="SELECT count(*) as `dpr_total` FROM `prj_store_dpr_work` WHERE `report_submit_by`=$empid AND DATE(`created_on`) = '$dpr_date'" ;
        $dpr_status2="SELECT count(*) as `dpr_total` FROM `prj_site_dpr_work` WHERE `report_submit_by`=$empid AND DATE(`created_on`) = '$dpr_date'" ;

        //echo "SELECT count(*) as `dpr_total` FROM `prj_dpr_work` WHERE `report_submit_by`=$empid AND DATE(`created_on`) = '$dpr_date'";

        $dpr_qry = mysqli_query($con,$dpr_status);
        $dpr_qry1 = mysqli_query($con,$dpr_status1);
        $dpr_qry2 = mysqli_query($con,$dpr_status2);
        $fetch_qry = mysqli_fetch_object($dpr_qry);
        $fetch_qry1 = mysqli_fetch_object($dpr_qry1);
        $fetch_qry2 = mysqli_fetch_object($dpr_qry2);
        $stats = $fetch_qry->dpr_total;
        $stats1 = $fetch_qry1->dpr_total;
        $stats2 = $fetch_qry2->dpr_total;

?>



<tr> 
                                                <td><?php echo $fetch_name->fullname; ?></td>
                                                <td><?php  if ( $stats > 0) { echo "<b style='color:green;'>Yes</b>" ; }else{echo "<b style='color:red;'>No</b>" ;} ?></td>
                                                <td><?php  if ( $stats1 > 0) { echo "<b style='color:green;'>Yes</b>" ; }else{echo "<b style='color:red;'>No</b>" ;} ?></td>
                                                <td><?php  if ( $stats2 > 0) { echo "<b style='color:green;'>Yes</b>" ; }else{echo "<b style='color:red;'>No</b>" ;} ?></td>

                                        </tr> 


<?php } }?>			
									
                                    </tbody>
                                    </table>
                </div>

                                <!-- /.table-responsive -->
							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>