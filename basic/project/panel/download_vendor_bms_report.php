<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php 
$filename = "sim_vendor_bms_report_sheet.csv";
$file = fopen($filename,"w");


if(isset($_GET['id']))
    {
        $id = $_GET['id'];
        $sqlqry = mysqli_query($con,"SELECT z.*, x.`pname`, x.`id` as prjid, y.`spname`, y.`pid`, y.`id` as spjid, a.`sub_proj_id`,a.`uniqcode`, a.`id` as jqid, a.`total` FROM `prj_vendor` b, `prj_project` x, `prj_subproject` y, `prj_joborder_req` z, `prj_joborder_req_dtls` a WHERE z.`jon` = '$id' AND x.`id`=y.`pid` AND y.`id`=a.`sub_proj_id` AND z.`first_stage_approve` = '1' AND z.`second_stage_approve` = '1' AND a.`uniqcode` = z.`uniqval` GROUP BY z.`job_req_no` ASC ");
        $ftobj = mysqli_fetch_object($sqlqry);

                  }

                  if(isset($ftobj->jon)){ $jon = $ftobj->jon; }
                  $sumqry = mysqli_query($con,"SELECT SUM(`total`) as total FROM `prj_joborder_req_dtls`WHERE `uniqcode` = '$ftobj->uniqval' ");
                  $sumfth = mysqli_fetch_object($sumqry);
                  if(isset($sumfth->total)){
                      $sum = $sumfth->total;
                  }else{
                      $sum = '0';
                  }
                  if(isset($ftobj->jondt)){ $jondt = $ftobj->jondt; }
                  if(isset($ftobj->pname)){ $pname = $ftobj->pname; }
                  if(isset($ftobj->spname)){ $spname = $ftobj->spname; }
                  $workqry = mysqli_query($con,"SELECT SUM(`work_value`) as work FROM `prj_dpr_subwork` WHERE project_name = '$ftobj->prjid' AND sub_prj_id = '$ftobj->spjid'");
                  $workfth = mysqli_fetch_object($workqry);
                  if(isset($workfth->work)){
                      $value = $workfth->work;
                  }else{
                      $value = '0';
                  }
                  $pend = ($sum - $value);
                  $workper = (($sum - $pend)/$sum)*100;
                  $fre = round($workper,2);

$arr = array("JOB Order No.","Value","Date","Project","Sub Project","Comp","Pend","Work %");
fputcsv($file,$arr);

$arr = array($jon,$sum,$jondt,$pname,$spname,$value,$pend,$fre); 
fputcsv($file,$arr);

$lineData = array("SL NO.","BMS","Work Desc","Job Value","Work Value","Pending","Work %");
fputcsv($file,$lineData);

$ftqry = mysqli_query($con,"SELECT x.*,z.*, y.`sub_bms`,y.`id` as sbid FROM `prj_joborder_req` x, `prj_sub_bms` y, `prj_joborder_req_dtls` z WHERE x.`jon` = '$jon' AND z.`bm`=y.`id` AND x.`uniqval`=z.`uniqcode`");

   $i =1;
while($fetch=mysqli_fetch_object($ftqry))
{         
                $sl = $i;
                $bms = $fetch->sub_bms;
                $wd = mysqli_query($con,"SELECT alias_name FROM prj_sub_bms WHERE id = '$fetch->sbid' ");
                $fwd = mysqli_fetch_object($wd);
                $nwd =  $fwd->alias_name;
                $total = $fetch->total;
                $workqry = mysqli_query($con,"SELECT SUM(`work_value`) as work FROM `prj_dpr_subwork` WHERE project_name = '$ftobj->prjid' AND sub_prj_id = '$ftobj->spjid' AND vendor_name = '$ftobj->vendor' AND sub_work = '$fetch->sbid'");
                  $workfth = mysqli_fetch_object($workqry);
                if(isset($workfth->work)){
                  $value = $workfth->work;
                }else{
                  $value = '0';
                }
                $pend = ($fetch->total - $value);
                $workper = (($fetch->total - $pend)/$fetch->total)*100;







$lineData = array($sl,$bms,$nwd,$total,$value,$pend,$workper);
fputcsv($file,$lineData);


$i++; }

fclose($file); 


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
unlink($filename);
exit();
                                        
 


?>