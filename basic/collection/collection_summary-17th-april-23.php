<?php require_once('../auth.php'); ?>
<?php require_once('../config.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
?>
<?php
if(isset($_POST['jccflowsbmt'])) // Add query
{
   $cmcmatchid = date("YmdHis"); // Used only for map the data of jcc flow department.
   $pid = $_POST['pid'];
   $spid = $_POST['spid'];
   $rspnsble_prsn_id = $_POST['rspnsble_prsn_id'];
   $bill_id = $_POST['bill_id'];
   $bill_type = $_POST['bill_type'];
   $followup_date = $_POST['followup_date'];
   
   $prjmngrid = $_POST['prjmngrid'];
   $created_on = date('Y-m-d H:i:s');

  
   $get_sid= mysqli_query($con,"SELECT * FROM `coll_cmc_master` WHERE `spid`= '$spid' AND bill_id='$bill_id' AND bill_type='$bill_type' limit 0,1");
    $count = mysqli_num_rows($get_sid);
   if($count>0)
   {
		$cmcmstr_row=mysqli_fetch_object($get_sid);
		$inser_id=$cmcmstr_row->id;

		$get_sql= mysqli_query($con,"UPDATE `coll_cmc_master` SET followup_date='$followup_date' WHERE `id`= '$inser_id'");
		if($get_sql){
		$num_results = count($_POST['jccflowdept']);
		for($i = 0; $i < $num_results;  $i++)
		{
		$jccmatchid = date("YmdHis"); // Used only for map the data of jcc flow department.
		$jccflowdept = mysqli_real_escape_string($con,$_POST['jccflowdept'][$i]);
		$trgt_days = mysqli_real_escape_string($con, $_POST['trgt_days'][$i]);
		$remrks_gvn = mysqli_real_escape_string($con, $_POST['remrks_gvn'][$i]);

		$flow_entry="INSERT INTO `coll_cmcflowloc`(`master_id`,`cmcflow_match_id`, `followup_date`, `cmcflowloc`,`trgt_days`,`remrks_gvn`,`status`) VALUES ('$inser_id','$jccmatchid', '$followup_date', '$jccflowdept','$trgt_days','$remrks_gvn','1')";	
		$sql2 = mysqli_query($con,$flow_entry);



		$default_flow_value[] = "0";   //* Hold the '0' value on array.
		}

		$default_flow_value = implode(",", $default_flow_value);   //* Implode with comma value and insert into the column.

		if($sql2) { $msg="CMC Location  Flow  Successfully.";}

		$refno=$pid.$spid.$jccmatchid;

		$qry3 = "INSERT INTO `coll_cmcbillingstatus` (`refno`, `pid`, `spid`,`cmcmngrid`,`cmcflowdeptval`, `created_on`, `status`) VALUES ('$refno', '$pid', '$spid','$prjmngrid','$default_flow_value', '$created_on', '1')";

		$sql3 = mysqli_query($con , $qry3);
		echo "<script>window.location.href = 'bill_followup_cmc.php'</script>";
		}
		else {
		$msgs="Network Error... Kindly Try Again.";
		}
   
   }else{
   
   
   $query="INSERT INTO `coll_cmc_master`(`cmcflow_match_id`, `bill_id`, `bill_type`, `followup_date`, `pid`, `spid`,`cmcmngrid`, `created_on`,`rspnsble_prsn_id`, `status`) VALUES ('$cmcmatchid', '$bill_id', '$bill_type', '$followup_date', '$pid', '$spid','$prjmngrid', '$created_on', '$rspnsble_prsn_id', '1')";
   $sql = mysqli_query($con, $query);
   
   
   
   $inser_id=mysqli_insert_id($con);
   		
   $num_results = count($_POST['jccflowdept']);
   for($i = 0; $i < $num_results;  $i++)
     {
     $jccmatchid = date("YmdHis"); // Used only for map the data of jcc flow department.
     $jccflowdept = mysqli_real_escape_string($con,$_POST['jccflowdept'][$i]);
     $trgt_days = mysqli_real_escape_string($con, $_POST['trgt_days'][$i]);
     $remrks_gvn = mysqli_real_escape_string($con, $_POST['remrks_gvn'][$i]);
   	
     $flow_entry="INSERT INTO `coll_cmcflowloc`(`master_id`,`cmcflow_match_id`, `followup_date`, `cmcflowloc`,`trgt_days`,`remrks_gvn`,`status`) VALUES ('$inser_id','$jccmatchid', '$followup_date', '$jccflowdept','$trgt_days','$remrks_gvn','1')";	
     $sql2 = mysqli_query($con,$flow_entry);
   
   
   
     $default_flow_value[] = "0";   //* Hold the '0' value on array.
     }
     
   $default_flow_value = implode(",", $default_flow_value);   //* Implode with comma value and insert into the column.
     
   if($sql2) { $msg="CMC Location  Flow  Successfully.";}
   
   $refno=$pid.$spid.$jccmatchid;
    
    $qry3 = "INSERT INTO `coll_cmcbillingstatus` (`refno`, `pid`, `spid`,`cmcmngrid`,`cmcflowdeptval`, `created_on`, `status`) VALUES ('$refno', '$pid', '$spid','$prjmngrid','$default_flow_value', '$created_on', '1')";
   
   $sql3 = mysqli_query($con , $qry3);
   if($sql3) {
   echo "<script>window.location.href = 'bill_followup_cmc.php'</script>";
   }
   else {
   	$msgs="Network Error... Kindly Try Again.";
   }
   
   }
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title> Monthly Summary: Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../css/timeline.css" rel="stylesheet">

        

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
 <!-- <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> -->
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.min.css">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.all.min.js"></script>

        <!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<!-- // -->

<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

<!-- Custom CSS -->
        <link href="../css/startmin.css" rel="stylesheet">
    
    <link rel="shortcut icon" href="../images/favicon.png" />
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
<style>
     @import url(https://fonts.googleapis.com/css?family=Lato:400,900,700,300);
  .heading4{font-size:18px;font-weight:400;font-family:'Lato', sans-serif;color:#111111;margin:0px 0px 5px 0px;}
  .heading1{font-size:30px;line-height:20px;font-family:'Lato', sans-serif;text-transform:uppercase;color:#1b2834;font-weight:900;}
  .content-quality{float:left;width:193px;}
  .content-quality p{margin-left:10px;font-family:'Open Sans', sans-serif;font-size:14px;font-weight:600;line-height:17px;}
  .content-quality p span{display:block;}
  .tabtop li a{font-family:'Lato', sans-serif;font-weight:700;color:#1b2834;border-radius:0px;margin-right:22.008px;border:1px solid #ebebeb !important;}
  .tabtop .active a:before{content:"";position:absolute;top:15px;left:82px;color:#e31837;font-size:30px;}
  .tabtop li a:hover{color:#e31837 !important;text-decoration:none;}
  .tabtop .active a:hover{color:#fff !important;}
  .tabtop .active a{background-color:#e31837 !important;color:#FFF !important;}
  .margin-tops{margin-top:30px;}
  .tabtop li a:last-child{padding:10px 22px;}
  .thbada{padding:10px 28px !important;}
  section p{font-family:'Lato', sans-serif;}
  .margin-tops4{margin-top:20px;}
  .tabsetting{border-top:5px solid #ebebeb;padding-top:6px;}
  .services{background-color:#d4d4d4;min-height:710px;padding:65px 0 27px 0;}
  .services a:hover{color:#000;}
  .services h1{margin-top:0px !important;}
  .heading-container p{font-family:'Lato', sans-serif;text-align:center;font-size:16px !important;text-transform:uppercase;}
</style>

<script>
$(document).ready(function() { 
  startclock ();
  $('.tbl').DataTable();
});
</script>
<script type="text/javascript">
	$(function () {
    $('#datetimepicker1,#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});
  });
</script>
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
				<h4 class="page-header">Monthly Summary</h4>

				</div>
				<!-- /.col-lg-12 --><?php if(isset($msg)) { echo $msg; } ?>
			</div>
         	<div class="row">
         		<form action="" method="get">
				<div class="col-lg-12">
					<div class="col-lg-3">
						<div class="form-group">
						<label for="amount">ORGANISATION</label>
						<select class="form-control" name="organisation" id="organisation">
						<option value="">SELECT ORGANISATION</option>
						<?php
						$sql_org = mysqli_query($con,"SELECT id,organisation FROM prj_organisation");
						while($fetch_org = mysqli_fetch_object($sql_org)){ ?>
						<option value="<?php echo $fetch_org->id;?>" <?php if(isset($_GET['organisation']) && $fetch_org->id==$_GET['organisation']){echo "selected";}?>><?php echo $fetch_org->organisation;?></option>

						<?php }
						?>

						</select>
						
						</div>
					</div>


					<div class="form-group col-xs-12 col-sm-6 col-lg-3">
                        <label for="frm_dt">From Date</label>
                        <div class='input-group date' id='datetimepicker1'>
                           <input type="text" class="form-control" placeholder="From Date" autocomplete="off" value="<?php echo isset($_GET['frmdate']) ? $_GET['frmdate'] : '' ?>" name="frmdate" id="frmdate">
                           <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                        </div>
                    </div>
                    <div class="form-group col-xs-12 col-sm-6 col-lg-3">
                        <label for="to_dt">To Date</label>
                        <div class='input-group date' id='datetimepicker2'>
                           <input type="text" class="form-control" placeholder="To Date" autocomplete="off" value="<?php echo isset($_GET['todate']) ? $_GET['todate'] : '' ?>" name="todate" id="todate">
                           <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                        </div>
                    </div>

					<div class="col-lg-1" style="padding-top: 10px;">    
						<input type="submit" name="submitd" id="submitdt" value="Search" class="btn btn-success btn-xs"/>      
					</div> 

					<?php if(isset($_GET['frmdate'])){ ?>  
					<div class="col-lg-1" style="padding-top: 10px;"> 
					<span>  

					<a href="collection_summary.php" class="btn btn-primary btn-xs">Refresh</a> 
					</span> 
					</div>
					<?php } ?>
				</div>
        		</form>
        	</div>

            <!-- /.row -->
            <div class="row">
                <!-- Body Starts Here -->    
				<div class="col-lg-12">
                    <div class="panel panel-default">
                            
                        <div class="panel-body">
                            <div class="col-lg-12">
                            	
   	<section class="home-content-top">

    <!--our-quality-shadow-->
       
    <div class="tabbable-panel">
      <div class="tabbable-line">
        <ul class="nav nav-tabs tabtop">
			<li class="active"> <a href="#tab_default1" data-toggle="tab">CMC</a></li>
			<li> <a href="#tab_default2" data-toggle="tab">PROJECT</a></li>
        </ul>
        
        <div class="tab-content margin-tops">
        	<div class="tab-pane fade in active" id="tab_default1">
        		<?php 
        		if(isset($_GET['frmdate']) && $_GET['frmdate']!= "" && isset($_GET['todate']) && $_GET['todate']!= ""){
					$frmdate=$_GET['frmdate'];
					$todate=$_GET['todate'];
  				}else{
					$frmdate="";
					$todate="";
  				}

  				if(isset($_GET['organisation']) && $_GET['organisation']!= ""){
      			$org_id=$_GET['organisation'];
      			}else{
      			$org_id="";	
      			}
        		?>
        		<div class="row">
                  <div class="col-lg-12">
                  <span style="float:right; padding-right:10px;margin-bottom:5px;">
                  <a href="cmc_summary_dwnld_excel.php?type=1&frmdate=<?php echo $frmdate;?>&todate=<?php echo $todate;?>&org_id=<?php echo $org_id;?>" class="btn btn-primary btn-xs">Excel</a>
                  </span>
                  <span style="float:right; padding-right:10px;margin-bottom:5px;">
                  <a href="cmc_summary_dwnld_pdf.php?type=1&frmdate=<?php echo $frmdate;?>&todate=<?php echo $todate;?>&org_id=<?php echo $org_id;?>" class="btn btn-warning btn-xs">PDF</a>
                  </span>
                  </div>
                </div>
				<div class="col-md-12 table-responsive">
					<table class="table table-striped table-hover table-bordered tbl">
						<thead>
							<tr>
								<th>SL.NO.</th>
								<th>ORGANISATION</th>
								<th>PROJECT</th>
								<th>SUB PROJECT</th>
								<th>BILLING AMOUNT</th>
								<th>COLLECTED AMOUNT</th>
								<th>OUTSTANDING</th>
							</tr>
						</thead>
						<tbody id="org_list">
							<?php 
							$i = 1;
                        	$whr = "";
                            $whr1 = "";
                        	 if(isset($_GET['frmdate']) && $_GET['frmdate']!= "" && isset($_GET['todate']) && $_GET['todate']!= ""){
                        	 	  $frmdate=$_GET['frmdate'];
                        	 	  $todate=$_GET['todate'];
                        	 	  $whr .= "AND x.`dated` BETWEEN '".$frmdate."' AND '".$todate."' ";
                                  //$whr1 .= "AND x.`coll_date` BETWEEN '".$frmdate."' AND '".$todate."' "; 
                  				}
                  			if(isset($_GET['organisation']) && $_GET['organisation']!= ""){
                  			$org_id=$_GET['organisation'];
                  			$whr1 = "AND x.`orgn`='$org_id'";
                  			}
                        	

                        	$sql = mysqli_query($con,"SELECT x.*,y.spname,z.pname FROM coll_cmc_billprint x,prj_subproject y,prj_project z WHERE x.project_id=z.id AND x.sp_id=y.id $whr $whr1 GROUP BY x.sp_id");

                        	

                        	while ($fetch = mysqli_fetch_object($sql)) {
                        	$tot_col=0;
                        	//echo "SELECT x.id,y.unique_id FROM coll_cmc_billprint x,coll_cmc_amt_details y WHERE x.unique_id=y.unique_id $whr AND x.sp_id='$fetch->sp_id' GROUP BY y.unique_id";
                        	$sql1 = mysqli_query($con,"SELECT x.id,y.unique_id FROM coll_cmc_billprint x,coll_cmc_amt_details y WHERE x.unique_id=y.unique_id $whr $whr1 AND x.sp_id='$fetch->sp_id' GROUP BY y.unique_id");
                        	if(mysqli_num_rows($sql1)>0){
                        	while ($fetch1 = mysqli_fetch_object($sql1)) {
                        		$evr_unq_amount=mysqli_query($con,"SELECT SUM(amount) AS col_amt FROM coll_cmc_amt_details WHERE unique_id='$fetch1->unique_id'");

                        		$fetch2 = mysqli_fetch_object($evr_unq_amount);
                        		$tot_col=$tot_col+$fetch2->col_amt;//echo "  ";
                        		}
                        	}

							$sql_org=mysqli_query($con,"SELECT organisation FROM prj_organisation WHERE id='".$fetch->orgn."'");
							$fetch3 = mysqli_fetch_object($sql_org);
							$organisation_name=$fetch3->organisation;



							$test = "SELECT x.*,y.`pname`,z.`spname` FROM `prj_valuation` x, `prj_project` y, `prj_subproject` z WHERE x.`project_id` = y.`id` AND x.`subprj_id` = z.`id` AND x.`status` = '1' AND z.`id`='$fetch->sp_id' AND y.id='$fetch->project_id' AND x.maintenance='YES' ORDER BY x.`id` DESC";
							$result = mysqli_query($con,$test);
							if(mysqli_num_rows($result)>0){
								$fetchp=mysqli_fetch_object($result);

								$results = mysqli_query($con,"SELECT x.*,y.sp_name FROM prj_order x,prj_order_details y WHERE x.unique_id =y.unique_id AND x.project_name ='$fetch->project_id' AND y.sp_name='$fetch->sp_id'");
								$fetch_data = mysqli_fetch_object($results);

								if(isset($fetch_data->unique_id))
								{
								//echo "SELECT SUM(qty) AS cqty FROM  prj_order_add WHERE unique_id='$fetch_data->unique_id'";
								$sqlcmcqty = mysqli_query($con,"SELECT SUM(qty) AS cqty FROM  prj_order_add WHERE unique_id='$fetch_data->unique_id'");
								$fetch_cmcqty = mysqli_fetch_object($sqlcmcqty);
								$totalcmc_qty =  $fetch_cmcqty->cqty; 
								}
								else{
								$totalcmc_qty=0;
								}
								?>

								<?php 
								$sub_val=$fetchp->main_vlu;
								$main_time=$fetchp->main_time;
								$main_mode=$fetchp->select_main_mode;
								if($main_mode=="Monthly"){
								$unit_time=$main_time*12;
								}elseif($main_mode=="Quarterly"){
								$unit_time=$main_time*4;
								}
								elseif($main_mode=="Half Yearly"){
								$unit_time=$main_time*2;
								}
								elseif($main_mode=="Yearly"){
								$unit_time=$main_time;
								} 
								$total_cost = ($totalcmc_qty*$sub_val)*$unit_time;
								

								$out_sta=$total_cost-$tot_col;


							}else{
							$test = "SELECT x.*,y.`pname`,z.`spname` FROM `main_valuation_add` x, `prj_project` y, `prj_subproject` z WHERE x.`project_id` = y.`id` AND x.`subproject_id` = z.`id` AND x.`status` = '1' AND z.`id`='$fetch->sp_id' AND y.id='$fetch->project_id' AND x.maintenance='YES' ORDER BY x.`id` DESC";
								$result = mysqli_query($con,$test);
								$fetchp=mysqli_fetch_object($result);

								$results = mysqli_query($con,"SELECT x.*,y.sp_name FROM prj_order x,prj_order_details y WHERE x.unique_id =y.unique_id AND x.project_name ='$fetch->project_id' AND y.sp_name='$fetch->sp_id'");
								$fetch_data = mysqli_fetch_object($results);

								if(isset($fetch_data->unique_id))
								{
								//echo "SELECT SUM(qty) AS cqty FROM  prj_order_add WHERE unique_id='$fetch_data->unique_id'";
								$sqlcmcqty = mysqli_query($con,"SELECT SUM(qty) AS cqty FROM  prj_order_add WHERE unique_id='$fetch_data->unique_id'");
								$fetch_cmcqty = mysqli_fetch_object($sqlcmcqty);
								$totalcmc_qty =  $fetch_cmcqty->cqty; 
								}
								else{
								$totalcmc_qty=0;
								}
								?>

								<?php 
								$sub_val=$fetchp->unit_value;
								$main_time=$fetchp->cmc_per;
								$main_mode=$fetchp->mode;
								if($main_mode=="Monthly"){
								$unit_time=$main_time*12;
								}elseif($main_mode=="Quarterly"){
								$unit_time=$main_time*4;
								}
								elseif($main_mode=="Half Yearly"){
								$unit_time=$main_time*2;
								}
								elseif($main_mode=="Yearly"){
								$unit_time=$main_time;
								} 
								$total_cost = ($totalcmc_qty*$sub_val)*$unit_time;
								

								$out_sta=$total_cost-$tot_col;

							}
							
							
							
							?>
							<tr>
								<td><?php echo $i++;?></td>
								<td><?php echo $organisation_name;?></td>
								<td><?php echo $fetch->pname;?></td>
								<td>
									<a href="cmc_bill_statement.php?orgn_id=<?php echo $fetch->orgn;?>&prj_id=<?php echo $fetch->project_id;?>&sub_prj=<?php echo $fetch->sp_id;?>&frmdate=<?php if(isset($_GET['frmdate']) && isset($_GET['todate'])){echo $_GET['frmdate'];}?>&todate=<?php if(isset($_GET['frmdate']) && isset($_GET['todate'])){echo $_GET['todate'];}?>" style="text-decoration: none;">
										<?php echo $fetch->spname;?>
									<a>
								</td>
								<td><?php echo "Rs.". number_format($total_cost,2); ?></td>
								<td><?php echo number_format($tot_col,2);?></td>
								<td><?php echo number_format($out_sta,2);?></td>
							</tr>
							<?php }?>
						</tbody>
					</table>
				</div>
			</div>

			<div class="tab-pane fade in" id="tab_default2">
				<div class="row">
                  <div class="col-lg-12">
                  <span style="float:right; padding-right:10px;margin-bottom:5px;">
                  <a href="prj_dwnld_unexe_oreder_excel.php?type=1" class="btn btn-primary btn-xs">Excel</a>
                  </span>
                  <span style="float:right; padding-right:10px;margin-bottom:5px;">
                  <a href="prj_dwnld_unexe_oreder_pdf.php?type=1" class="btn btn-warning btn-xs">PDF</a>
                  </span>
                  </div>
                </div>
				<div class="col-md-12 table-responsive">
					<table class="table table-striped table-hover table-bordered tbl">
						<thead>
							<tr>
								<th>SL.NO.</th>
								<th>ORGANISATION</th>
								<th>PROJECT</th>
								<th>SUB PROJECT</th>
								<th>BILLING AMOUNT</th>
								<th>COLLECTED AMOUNT</th>
								<th>OUTSTANDING</th>
							</tr>
						</thead>
						<tbody id="org_list">
							<?php 
							$i = 1;
                        	$whr = "";
                            $whr1 = "";
                        	 if(isset($_GET['frmdate']) && $_GET['frmdate']!= "" && isset($_GET['todate']) && $_GET['todate']!= ""){
                        	 	  $frmdate=$_GET['frmdate'];
                        	 	  $todate=$_GET['todate'];
                        	 	  $whr .= "AND x.`dated` BETWEEN '".$frmdate."' AND '".$todate."' ";
                                  //$whr1 .= "AND x.`coll_date` BETWEEN '".$frmdate."' AND '".$todate."' "; 
                  				}
                  			if(isset($_GET['organisation']) && $_GET['organisation']!= ""){
                  			$org_id=$_GET['organisation'];
                  			$whr1 = "AND x.`orgn`='$org_id'";
                  			}
                        	

                        	$sql = mysqli_query($con,"SELECT x.*,y.spname,z.pname FROM coll_cmc_billprint x,prj_subproject y,prj_project z WHERE x.project_id=z.id AND x.sp_id=y.id $whr $whr1 GROUP BY x.sp_id");

                        	

                        	while ($fetch = mysqli_fetch_object($sql)) {
                        	$tot_col=0;
                        	//echo "SELECT x.id,y.unique_id FROM coll_cmc_billprint x,coll_cmc_amt_details y WHERE x.unique_id=y.unique_id $whr AND x.sp_id='$fetch->sp_id' GROUP BY y.unique_id";
                        	$sql1 = mysqli_query($con,"SELECT x.id,y.unique_id FROM coll_cmc_billprint x,coll_cmc_amt_details y WHERE x.unique_id=y.unique_id $whr $whr1 AND x.sp_id='$fetch->sp_id' GROUP BY y.unique_id");
                        	if(mysqli_num_rows($sql1)>0){
                        	while ($fetch1 = mysqli_fetch_object($sql1)) {
                        		$evr_unq_amount=mysqli_query($con,"SELECT SUM(amount) AS col_amt FROM coll_cmc_amt_details WHERE unique_id='$fetch1->unique_id'");

                        		$fetch2 = mysqli_fetch_object($evr_unq_amount);
                        		$tot_col=$tot_col+$fetch2->col_amt;//echo "  ";
                        		}
                        	}

							$sql_org=mysqli_query($con,"SELECT organisation FROM prj_organisation WHERE id='".$fetch->orgn."'");
							$fetch3 = mysqli_fetch_object($sql_org);
							$organisation_name=$fetch3->organisation;



							$test = "SELECT x.*,y.`pname`,z.`spname` FROM `prj_valuation` x, `prj_project` y, `prj_subproject` z WHERE x.`project_id` = y.`id` AND x.`subprj_id` = z.`id` AND x.`status` = '1' AND z.`id`='$fetch->sp_id' AND y.id='$fetch->project_id' ORDER BY x.`id` DESC";
							$result = mysqli_query($con,$test);
							$fetchp=mysqli_fetch_object($result);



							
							?>
							<tr>
								<td><?php echo $i++;?></td>
								<td><?php echo $organisation_name;?></td>
								<td><?php echo $fetch->pname;?></td>
								<td>
									<a href="bill_statement.php?orgn_id=<?php echo $fetch->orgn;?>&prj_id=<?php echo $fetch->project_id;?>&sub_prj=<?php echo $fetch->sp_id;?>" style="text-decoration: none;">
										<?php echo $fetch->spname;?>
									<a>
								</td>
								<td><?php echo "Rs.". number_format($fetchp->main_value,2); ?></td>
								<td><?php echo number_format($tot_col,2); $out_sta=$fetchp->main_value-$tot_col;?></td>
								<td><?php echo number_format($out_sta,2);?></td>
							</tr>
							<?php }?>
						</tbody>
					</table>
				</div>
			</div>
              
        </div>
      </div>
    </div>
	</section>
                            </div>
    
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
<!-- /#wrapper -->
<script type="text/javascript">
  
  var max_fields      = 20; //Maximum input boxes allowed
  // var wrapper         = $(".input_fields_wrap"); //Fields wrapper
  // var add_button      = $(".add_field_button"); //Add button ID

  var x = 1; //initlal text box count
  var y = 15;
  var z = 60;
  function adr(sl_no){ //on add input button click
  event.preventDefault();
  if(x < max_fields){ //max input box allowed
  x++; //text box increment

  $(".input_fields_wrap"+sl_no).append("<div id='append"+sl_no+"' class='col-lg-12'><div class='col-lg-4'> <div class='form-group'> <label for='jccflowdept'>CMC Flow Location</label> <input type='text' name='jccflowdept[]' id='jccflowdept' placeholder='Enter CMC Flow Location' class='form-control' required autocomplete='off'> </div></div><div class='col-lg-3'> <div class='form-group'> <label for='trgt_days'>Target Days</label> <input type='text' name='trgt_days[]' id='trgt_days' placeholder='Enter Target Days' class='form-control' required autocomplete='off' onkeyup='return getValues();'> </div></div><div class='col-lg-3'></div><div class='col-lg-4'> <div class='form-group'> <label for='remrks_gvn'>Remarks</label> <textarea name='remrks_gvn[]' id='remrks_gvn' placeholder='Remarks' class='form-control' autocomplete='off'></textarea> </div></div><button class='btn btn-danger btn-xs remove_field"+sl_no+"' style='margin-top:3px;margin-bottom:5px;' onclick='return rdr("+sl_no+");'>X</button></div>"); //add input box

  }



  y++;
  z++;


  };

  function rdr(sl_no){ //user click on remove text
  event.preventDefault();
  $('#append'+sl_no).remove(); x--;
  }
</script>

    </body>
</html>
<script>
</script>
