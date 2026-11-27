<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include_once('../conditionsformatrix.php'); ?>
<?php include_once('../functions.php'); ?>
<?php
function writeLog($message)
{
    $file = "leave_CL_cron.txt";

    $text = "[" . date("Y-m-d H:i:s") . "] " . $message . PHP_EOL;

    file_put_contents($file, $text, FILE_APPEND | LOCK_EX);
}
/*"<?php echo SITE_URL; ?>/basic/hr/mngoutstation.php?msg1=$msg"*/
$apprv_dt = date('Y-m-d H:i:s');
$sid     = $_SESSION['ERP_SESS_ID'];
if(isset($_GET['hraid'])){   // CL approval by HR
$hraid = $_GET['hraid'];
$sql_update = mysqli_query($con,"UPDATE hr_outstation_duty_addnl_cl SET hr_apprv_cl ='HR Approved',is_apprv ='2',cl_hr_apprv_date='$apprv_dt' WHERE row_id='$hraid' AND is_apprv='1'");
$message =PHP_EOL.' row_id '.$hraid;
if($sql_update){
//$sql_update = mysqli_query($con,"UPDATE hr_outstation_duty_addnl_cl SET is_apprv ='1' WHERE row_id='$claid'");	
	$chkob = mysqli_query($con,"SELECT `leave_date`, SUM(leave_type) AS 'leave' FROM `hr_outstation_duty_addnl_cl` WHERE `row_id`='$hraid' AND `is_apprv`='2'");
    while($chkobrs = mysqli_fetch_object($chkob))
    {
        $dates[] = $chkobrs->leave_date;
        $totallv = $chkobrs->leave;
        
    }
    
    $chkob1 = mysqli_query($con,"SELECT `leave_date` FROM `hr_outstation_duty_addnl_cl` WHERE `row_id`='$hraid' AND `is_apprv`='2' ORDER BY `leave_date` ASC LIMIT 1");
    while($chkobrs1 = mysqli_fetch_object($chkob1))
    {
        $dates1[] = $chkobrs1->leave_date; 
    }
    $sdate = $dates[0];
    //Getting servc id from OD table.......
    $chksrvcid = mysqli_query($con,"SELECT `emp_srvc_reg_id`,`p_name` FROM `hr_outstation_duty` WHERE `id`='$hraid' AND `status`='1'");
    $chksrvcidrs = mysqli_fetch_object($chksrvcid);
    $message .=PHP_EOL.' master_id '.$chksrvcidrs->p_name;
    $message .=PHP_EOL.' srvc_reg_id '.$chksrvcidrs->emp_srvc_reg_id;
    $ddate = date('Y-m-01',strtotime($sdate));//1st day of a month......
    $ldtofm = date('Y-m-t', strtotime($sdate));
    $create_on = date('Y-m-d');
    
        if($ldtofm < $create_on)
        {$message .=PHP_EOL.' node if';
             foreach($dates1 as $dt)
            {    
                 $eachdt = $dt;
                 $stdt = date('Y-m-01', strtotime($eachdt));
                 $attMonth = date('m', strtotime($eachdt));
                 $attYear = date('Y', strtotime($eachdt));
                 $enddt1 = date('Y-m-t', strtotime($eachdt));
                 $enddt = date('Y-m-d', strtotime('+1 day', strtotime($enddt1)));

                
                    
                 $ftchlvobcb = mysqli_query($con, "SELECT `monthly_ob`, `leave_per_month`,`monthly_cb` FROM `hr_add_monthly_leave` WHERE `status`='1' AND emp_id='$chksrvcidrs->emp_srvc_reg_id' AND `per_month_1st_date`='$stdt'");
                 $ftchlvobcbrs = mysqli_fetch_object($ftchlvobcb);
                 
                 
                             
                 $ftchcl = mysqli_query($con,"SELECT SUM(a.`leave_type`) as odlv FROM `hr_outstation_duty_addnl_cl` a, `hr_outstation_duty` b WHERE a.`unique_id`=b.`unique_id` AND b.`emp_srvc_reg_id` = '$chksrvcidrs->emp_srvc_reg_id' AND a.`tl_apprv_cl`='TL Approved'  AND a.`hr_apprv_cl`='HR Approved' AND MONTH(a.`leave_date`) = '$attMonth' AND YEAR(a.`leave_date`) = '$attYear' ");
                
                 $ftchclrs = mysqli_fetch_object($ftchcl);
                 $result = mysqli_query($con,"SELECT w.addnl_lst_wrking_dt, w.date_of_joining FROM `hr_employee_service_register` w WHERE w.id = '$chksrvcidrs->emp_srvc_reg_id' and `emp_srvc_reg_update`='1'");
				
				$ftch = mysqli_fetch_object($result);
				
				$lv_strt_dt = date ("d-m-Y", strtotime ($ftch->date_of_joining ."+90 days"));
                 if(strtotime($enddt)>=strtotime($lv_strt_dt) && strtotime($stdt)<strtotime($lv_strt_dt)) {
				
				
				$lv_strt_dt_1 = date ("Y-m-d", strtotime ($ftch->date_of_joining ."+89 days"));
				 
				 $ob = $ftchlvobcbrs->monthly_ob;//ob
				
				
				$message .=PHP_EOL.' node if OB '.$ob;

				 $chk_qry2t = mysqli_query($con,"SELECT x.`fh`, y.`sh`, z.`flh` FROM (SELECT COUNT(a.`first_half`) as fh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$chksrvcidrs->p_name' AND b.`first_approve_status`='1' AND a.cancel_status<>'1' AND (a.`dated` BETWEEN '$stdt' AND '$lv_strt_dt_1') AND a.`first_half` = '1st_half') AS x, (SELECT COUNT(a.`second_half`) sh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$chksrvcidrs->p_name' AND b.`first_approve_status`='1' AND a.cancel_status<>'1' AND b.cncl_status='0' AND (a.`dated` BETWEEN '$stdt' AND '$lv_strt_dt_1') AND a.`second_half` = '2nd_half') AS y, (SELECT COUNT(a.`fullday`) AS flh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$chksrvcidrs->p_name' AND b.`first_approve_status`='1' AND a.cancel_status<>'1' AND b.cncl_status='0' AND (a.`dated` BETWEEN '$stdt' AND '$lv_strt_dt_1') AND a.`fullday`='fullday') AS z");
				 
				 $chk_res2t = mysqli_fetch_assoc($chk_qry2t);						
						
						$ftch2t= $chk_res2t['fh'];
						$ftch3t= $chk_res2t['sh'];
						$ftch4t= $chk_res2t['flh'];						
						
						if(isset($ftch2t)){
							$fthlt = (float)$ftch2t * 0.5;
						}else{
							$fthlt = 0;
						}
						if(isset($ftch3t)){
							$ftslt = (float)$ftch3t * 0.5;
						}else{
							$ftslt = 0;
						}
						if(isset($ftch4t)){
							$ftfldt = (float)$ftch4t;
						}else{
							$ftfldt = 0;
						}

						$allt = (float)$fthlt + (float)$ftslt + (float)$ftfldt;
                        $message .=PHP_EOL.' node if BF LV STRT DT FH '.$fthlt.'node if SH'.$ftslt.'node if FL'.$ftfldt;
						$chk_qry1t = mysqli_query($con,"SELECT x.`fh`, y.`sh`, z.`flh` FROM (SELECT COUNT(a.`first_half`) as fh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$chksrvcidrs->p_name' AND b.`first_approve_status`='1' AND a.cancel_status<>'1' AND (a.`dated` BETWEEN '$lv_strt_dt' AND '$enddt1') AND a.`first_half` = '1st_half') AS x, (SELECT COUNT(a.`second_half`) sh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$chksrvcidrs->p_name' AND b.`first_approve_status`='1' AND a.cancel_status<>'1' AND b.cncl_status='0' AND (a.`dated` BETWEEN '$lv_strt_dt' AND '$enddt1') AND a.`second_half` = '2nd_half') AS y, (SELECT COUNT(a.`fullday`) AS flh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$chksrvcidrs->p_name' AND b.`first_approve_status`='1' AND a.cancel_status<>'1' AND b.cncl_status='0' AND (a.`dated` BETWEEN '$lv_strt_dt' AND '$enddt1') AND a.`fullday`='fullday') AS z");
						

						
						
						
						

						$chk_res1t = mysqli_fetch_assoc($chk_qry1t);						
						
						$ftch5t= $chk_res1t['fh'];
						$ftch6t= $chk_res1t['sh'];
						$ftch7t= $chk_res1t['flh'];						
						
						if(isset($ftch5t)){
							$fthlt1 = (float)$ftch5t * 0.5;
						}else{
							$fthlt1 = 0;
						}
						if(isset($ftch6t)){
							$ftslt1 = (float)$ftch6t * 0.5;
						}else{
							$ftslt1 = 0;
						}
						if(isset($ftch7t)){
							$ftfldt1 = (float)$ftch7t;
						}else{
							$ftfldt1 = 0;
						}

						$allt1 = (float)$fthlt1 + (float)$ftslt1 + (float)$ftfldt1;
                        $message .=PHP_EOL.' node if AF LV STRT DT FH '.$fthlt1.'node if SH'.$ftslt1.'node if FL'.$ftfldt1;

				$get_dt = date('01-m-Y', strtotime($lv_strt_dt));
				$days_between = ceil(abs(strtotime($lv_strt_dt) - strtotime($get_dt)) / 86400);
				if($days_between >= 0 && $days_between < 6){
						$deduct_lv = 0;
					}
					else if($days_between >= 6 && $days_between < 16){
						$deduct_lv = 0.5;
					}
					else if($days_between >= 16 && $days_between < 26 ){
						$deduct_lv = 1;
					}
					else {
						$deduct_lv = 1.5;
					}

					//$leave_blncc1 = (float)$lvpm - (float)$deduct_lv;
					$leave_blncc1 = 1.5 - (float)$deduct_lv;
					
					$ttlob = ((float)$ftchlvobcbrs->monthly_ob + (float)$totallv);
					$leave_blncc3 = (float)$ttlob - (float)$allt;
                    if($leave_blncc3<=0){$leave_blncc3=0;}
                    $leave_blncc2 = (float)$leave_blncc3 + (float)$leave_blncc1 + (4.5);
                $ttlcb = ((float)$leave_blncc2 -(float)$allt1);
            		
					if($ttlcb<=0){
						
						$ttlcb = 0;
					}					
        $message .=PHP_EOL.' node if OB '.$ttlob.'node if CB'.$ttlcb;
				}
				else  {
                 //TOTal Leave of that month........
                 
                   //$chk_qry2t = mysqli_query($con,"SELECT x.`fh`, y.`sh`, z.`flh` FROM (SELECT COUNT(a.`first_half`) as fh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$chksrvcidrs->p_name' AND b.`first_approve_status`='1' AND a.cancel_status='0' AND b.cncl_status='0' AND MONTH(a.`dated`) = '$attMonth' AND YEAR(a.`dated`)='$attYear' AND a.`first_half` = '1st_half') AS x, (SELECT COUNT(a.`second_half`) sh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$chksrvcidrs->p_name' AND b.`first_approve_status`='1' AND a.cancel_status='0' AND b.cncl_status='0' AND MONTH(a.`dated`) = '$attMonth' AND YEAR(a.`dated`)='$attYear' AND a.`second_half` = '2nd_half') AS y, (SELECT COUNT(a.`fullday`) AS flh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$chksrvcidrs->p_name' AND b.`first_approve_status`='1' AND a.cancel_status='0' AND b.cncl_status='0' AND MONTH(a.`dated`) = '$attMonth' AND YEAR(a.`dated`)='$attYear' AND a.`fullday`='fullday') AS z");
                   
                   $chk_qry2t = mysqli_query($con,"SELECT
    SUM(CASE WHEN a.first_half = '1st_half' THEN 1 ELSE 0 END) AS fh,
    SUM(CASE WHEN a.second_half = '2nd_half' THEN 1 ELSE 0 END) AS sh,
    SUM(CASE WHEN a.fullday = 'fullday' THEN 1 ELSE 0 END) AS flh
FROM hr_chk_leave a
JOIN hr_leave_app b ON a.unique_id = b.unique_id
WHERE
    b.created_by = '$chksrvcidrs->p_name'
    AND b.first_approve_status = '1'
    AND b.cncl_status = '0'
    AND a.cancel_status = '0'
    AND MONTH(a.dated) = '$attMonth'
    AND YEAR(a.dated) = '$attYear'");
                        
                        
                        
                        $chk_res2t = mysqli_fetch_assoc($chk_qry2t);
                        
                        
                       
                        $ftch2t= $chk_res2t['fh'];
                        $ftch3t= $chk_res2t['sh'];
                        $ftch4t= $chk_res2t['flh'];
                        
                        
                        if(isset($ftch2t)){
                            $fthlt = (float)$ftch2t * 0.5;
                        }else{
                            $fthlt = 0;
                        }
                        if(isset($ftch3t)){
                            $ftslt = (float)$ftch3t * 0.5;
                        }else{
                            $ftslt = 0;
                        }
                        if(isset($ftch4t)){
                            $ftfldt = (float)$ftch4t;
                        }else{
                            $ftfldt = 0;
                        }

                        $allt = (float)$fthlt+(float)$ftslt+(float)$ftfldt;
                 
                 $message .=PHP_EOL.' node else FH '.$fthlt.'node else SH'.$ftslt.'node else fl'.$ftfldt;
                 
                 
                 
                $ttlob = ((float)$ftchlvobcbrs->monthly_ob + (float)$totallv);
                $ttlcb = (((float)$ftchlvobcbrs->monthly_ob + (float)$totallv)-(float)$allt);

                if($ttlcb<=0){
                        
                        $ttlcb = 0;
                    }
				}   $message .=PHP_EOL.' node else line 231 OB '.$ttlob.'node else line 231 CB'.$ttlcb;
               $updateob = mysqli_query($con,"UPDATE `hr_add_monthly_leave` SET `monthly_ob`='$ttlob', `monthly_cb`='$ttlcb' WHERE emp_id='$chksrvcidrs->emp_srvc_reg_id' AND `per_month_1st_date`='$stdt'");
               
                
                     $ftchlvobcbnxtm = mysqli_query($con, "SELECT `monthly_ob`, `leave_per_month`,`monthly_cb` FROM `hr_add_monthly_leave` WHERE `status`='1' AND emp_id='$chksrvcidrs->emp_srvc_reg_id' AND `per_month_1st_date`='$enddt'");
                     $ftchlvobcbnxtmrs = mysqli_fetch_object($ftchlvobcbnxtm);
                     $attMonth1 = date('m', strtotime($enddt));
                 $attYear1 = date('Y', strtotime($enddt));
                    
                     $ftchcl1 = mysqli_query($con,"SELECT SUM(a.`leave_type`) as odlv FROM `hr_outstation_duty_addnl_cl` a, `hr_outstation_duty` b WHERE a.`unique_id`=b.`unique_id` AND b.`emp_srvc_reg_id` = '$chksrvcidrs->emp_srvc_reg_id' AND a.`tl_apprv_cl`='TL Approved'  AND a.`hr_apprv_cl`='HR Approved' AND MONTH(a.`leave_date`) = '$attMonth1' AND YEAR(a.`leave_date`) = '$attYear1' ");
                 $ftchclrs1 = mysqli_fetch_object($ftchcl1);
                 
                 $result = mysqli_query($con,"SELECT w.addnl_lst_wrking_dt, w.date_of_joining FROM `hr_employee_service_register` w WHERE w.id = '$chksrvcidrs->emp_srvc_reg_id' and `emp_srvc_reg_update`='1'");
				
				$ftch = mysqli_fetch_object($result);
				
				$lv_strt_dt = date ("d-m-Y", strtotime ($ftch->date_of_joining ."+90 days"));
				
				$current_dt = date('d-m-Y');

                 $a1 = mysqli_query($con, "SELECT x.`strated_from`, y.`per_month`, y.`per_year` FROM hr_leave_master x, hr_leave_office y WHERE x.unique_id=y.unique_id AND x.`type`='office' ORDER BY `strated_from` DESC LIMIT 1;");
                $res1 = mysqli_fetch_object($a1);
                //$lvpm = $res1->per_month; 
                $lvpm = 0;
               
                 if(strtotime($current_dt)<strtotime($lv_strt_dt)) {$lvpm = 0;}
                     
                     $nwob = (float)$ttlcb + (float)$lvpm + (float)$ftchclrs1->odlv;
                     $message .=PHP_EOL.' node else line 251 OB '.$nwob;
                     $updateobnm = mysqli_query($con,"UPDATE `hr_add_monthly_leave` SET `monthly_ob`='$nwob' WHERE emp_id='$chksrvcidrs->emp_srvc_reg_id' AND `per_month_1st_date`='$enddt'");
                 
                
              }   
              
        }
        else{$message .=PHP_EOL.' node else ';
          
                $ftchlvobcb = mysqli_query($con, "SELECT `monthly_ob`, `leave_per_month`,`monthly_cb` FROM `hr_add_monthly_leave` WHERE `status`='1' AND emp_id='$chksrvcidrs->emp_srvc_reg_id' AND `per_month_1st_date`='$ddate'");
                $ftchlvobcbrs = mysqli_fetch_object($ftchlvobcb);

                $attMonth1 = date('m', strtotime($ddate));
                 $attYear1 = date('Y', strtotime($ddate));
                   
                     $ftchcl1 = mysqli_query($con,"SELECT SUM(a.`leave_type`) as odlv FROM `hr_outstation_duty_addnl_cl` a, `hr_outstation_duty` b WHERE a.`unique_id`=b.`unique_id` AND b.`emp_srvc_reg_id` = '$chksrvcidrs->emp_srvc_reg_id' AND a.`tl_apprv_cl`='TL Approved' AND a.`hr_apprv_cl`='HR Approved' AND MONTH(a.`leave_date`) = '$attMonth1' AND YEAR(a.`leave_date`) = '$attYear1' ");
                 $ftchclrs1 = mysqli_fetch_object($ftchcl1);
                $ttlob = (float)$ftchlvobcbrs->monthly_ob + (float)$totallv;
               $message .=PHP_EOL.' node main else OB '.$ttlob;
                $updateob = mysqli_query($con,"UPDATE `hr_add_monthly_leave` SET `monthly_ob`='$ttlob' WHERE emp_id='$chksrvcidrs->emp_srvc_reg_id' AND `per_month_1st_date`='$ddate'");
           
        }writeLog($message);	
	$msg = '6';
	?>
<script>window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php?msg6=$msg";</script>
<?php 	
}
}

if(isset($_GET['hrrid'])){  //CL rejection by HR
$hrrid = $_GET['hrrid'];
$sql_update = mysqli_query($con,"UPDATE `hr_outstation_duty_addnl_cl` SET `hr_apprv_cl` ='HR Rejected',`is_apprv` ='4', `cl_hr_apprv_date`='$apprv_dt',`hr_apprv_person`='$sid' WHERE `row_id`='$hrrid' AND `is_apprv`='1'");
if($sql_update){
	$msg = '7';
	?>
<script>window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php?msg7=$msg";</script>	
<?php 	
}
}
?>

<!DOCTYPE html>

<html>

<head>
<link href="../../css/startmin.css" rel="stylesheet">	
<!-- Custom CSS -->

<script>

$(document).ready(function() { 

  startclock ();

})

</script>

<script>
          $(document).ready(function() { 
            //startclock ();
            $('#all_request_table').DataTable();
			$('#my_request_table').DataTable();
			$('#pending_request_table').DataTable();
			$('#all_cl_request_table').DataTable();
			$('#my_request_cl_table').DataTable();
			$('#pending_cl_tl_request_table').DataTable();
			$('#pending_cl_hr_request_table').DataTable();
          })
</script>

<!--sweet alert start-->
<script>
<?php
  if(isset($_GET['msg1'])){
  ?>
  
  $(document).ready(function(){
  swal({
	title: "Out of Office Duty Approval!",
	text: "Approved Successfully!",
	type: "success"
	}). then(function() {
	window. location = "<?php echo SITE_URL; ?>/basic/hr/mngoutstation.php?>";
	});
	});

<?php } ?>
</script>
<script>
<?php
  if(isset($_GET['msg2'])){
  ?>
  
  $(document).ready(function(){
  swal({
	title: "Out of Office Duty Rejection!",
	text: "Rejected Successfully!",
	type: "success"
	}). then(function() {
	window. location = "<?php echo SITE_URL; ?>/basic/hr/mngoutstation.php?>";
	});
	});

<?php } ?>
</script>
<script>
<?php
  if(isset($_GET['msg3'])){
  ?>
  
  $(document).ready(function(){
  swal({
	title: "Out of Office Duty Reapply!",
	text: "Reapplied Successfully!",
	type: "success"
	}). then(function() {
	window. location = "<?php echo SITE_URL; ?>/basic/hr/mngoutstation.php?>";
	});
	});

<?php } ?>
</script>
<!--sweet alert end-->

</head>

<body>

					<div class="row">
					
					<div class="col-lg-12">

            		<div class="panel panel-default">
					
					<div class="panel-heading">

                    </div>

							<!-- panel heading ends-->

						<div class="panel-body" style="background-color:#ede3e3;">
							
							<ul class="nav nav-tabs" style="margin:10px;">
							      <?php 
									$sessionid = $_SESSION['ERP_SESS_ID'];
									if (in_array($_SESSION['ERP_SESS_ID'], array("427","24")))  {
									$a = mysqli_query($con,"SELECT COUNT(*) as cnt FROM `hr_outstation_duty` x,`mstr_emp` y,`hr_department` k,`hr_location` l, hr_outstation_duty_addnl_cl h WHERE x.p_name=y.id AND x.dept_id=k.id AND x.location_id=l.id AND h.row_id=x.id AND date(x.intime) >(SELECT IFNULL((SELECT LAST_DAY(CONCAT(`pyear`,'-',`pmonth`,'-','01')) as date FROM `hr_attendance_monthly_details` WHERE hr_attendance_monthly_details.mstr_id = x.p_name ORDER BY date DESC LIMIT 1 ),'2023-01-01') AS date) AND x.status='1' AND x.additional_cl = 'Yes' AND h.is_apprv ='1' AND h.hr_apprv_cl='Pending' AND h.tl_apprv_cl='TL Approved' GROUP BY x.id");
								     $c = mysqli_num_rows($a);
									
									if(isset($c) && $c != '0') {
									?>
									<li>
									<a href="#pendings_cl_hr" data-toggle="tab"><b>Pendings &nbsp;( <?php echo $c ;?> )</b></a>
                                    </li>
									<?php } } ?>
									
							</ul>
	
								<div class="tab-content" style="margin:10px;">
							        <!--------------------------------------Pending Request panel --start----------------------------------------------------->
                                    <div class="tab-pane active" id="pendings_cl_hr">
								 <div class="table-responsive">

								 	<table class="table table-striped" id="pending_cl_tl_request_table">

								 		<thead> 

											<tr> 

												<th>#</th>

												<th>Date</th>

												<th>Name</th>

												<th>Department</th>

												<th>Location</th>
												
												<th>OD Type</th>
												
												<th>Compensatory Leave</th>

												<th>Status</th>
												
                                                <th>Operations</th> 

											</tr> 

										</thead> 

								<tbody>

								<?php 
							
								$query = mysqli_query($con,"SELECT x.*, y.fullname, k.dept_name, l.lname, h.is_apprv FROM `hr_outstation_duty` x,`mstr_emp` y,`hr_department` k,`hr_location` l, hr_outstation_duty_addnl_cl h WHERE x.p_name=y.id AND x.dept_id=k.id AND x.location_id=l.id AND h.row_id=x.id AND date(x.intime) >(SELECT IFNULL((SELECT LAST_DAY(CONCAT(`pyear`,'-',`pmonth`,'-','01')) as date FROM `hr_attendance_monthly_details` WHERE hr_attendance_monthly_details.mstr_id = x.p_name ORDER BY date DESC LIMIT 1 ),'2023-01-01') AS date) AND x.status='1' AND x.additional_cl = 'Yes' AND h.is_apprv ='1' AND h.hr_apprv_cl='Pending' AND h.tl_apprv_cl='TL Approved' GROUP BY x.id");
								
										$i=1;

									while($fetch1=mysqli_fetch_object($query))

										{

								?>
										<tr> 

												<td><?php echo $i; ?></td> 

												
												<td>
												<?php
												$nuq = $fetch1->unique_id;
												$qry = mysqli_query($con, "SELECT y.created_on FROM `hr_outstation_duty_addnl_cl` y where y.unique_id = $nuq");
												$ftch = mysqli_fetch_object($qry);
												echo $ftch->created_on;  
												?>
												</td>
												

												<td><?php echo $fetch1->fullname;  ?></td> 
                                            
                                                <td><?php echo $fetch1->dept_name;  ?></td>
                                            
                                                <td><?php echo $fetch1->lname;  ?></td> 
                                            
                                                <td><?php echo $fetch1->od_type;  ?></td> 

												<td>
												<?php	
												$nuq = $fetch1->unique_id;
												$qry = mysqli_query($con, "SELECT y.leave_type FROM `hr_outstation_duty_addnl_cl` y where y.is_apprv ='1' AND y.unique_id = $nuq");
												
												$j = 1;
													while($fch = mysqli_fetch_object($qry))
														{
														if($fch->leave_type == '0.5'){
															$day = "Halfday";
														}
														else if($fch->leave_type == '1'){
															$day = "Fullday";
														}
															echo $j.") ".$day. "</br>";		
													$j++;	}
												?>
												</td>

												<td>
												<?php
												
												if($fetch1->is_apprv == '0'){
													echo "Pending";
												} else if($fetch1->is_apprv == '1'){
													echo "TL Approved";
												} else if($fetch1->is_apprv == '2'){
													echo "HR Approved";
												} else if($fetch1->is_apprv == '3'){
													echo "TL Rejected";
												} else if($fetch1->is_apprv == '4') {
													echo "HR Rejected";
												}
												?>
												</td>

												

												<td>
												
												<!--<a onclick="window.open('<?php echo SITE_URL; ?>/basic/approvals/hr/viewoutstation.php?id=<?php echo $fetch1->id; ?>&pgCheck=od3' , '_blank', 'location=yes,top=100,left=400,height=1000,width=1200,scrollbars=yes,status=yes')" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>-->
												
                                                <a href="<?php echo SITE_URL; ?>/basic/approvals/hr/viewoutstation.php?id=<?php echo $fetch1->id; ?>&pgCheck=od3"><button  class="btn btn-primary btn-xs" style="font-weight: bold;">VIEW</button></a>
												
												
												</td>
                                                                              
										</tr> 

								<?php $i++; } ?> 

								<?php // Error Message For Record Not Found.

								  //if(isset($Error_message1))

									//{

								  //echo "<tr align='center'><td colspan='9'> $Error_message1</td></tr>";

									//}

								?>

												</tbody>

											</table>

									</div><!-- /.table-responsive -->
							</div>
						            <!--------------------------------------Pending Request panel --end------------------------------------------------------>
	                            </div>
							</div>	

							</div>

							<!-- panel body ends-->

						</div>
						</div>
						

</body>

</html>