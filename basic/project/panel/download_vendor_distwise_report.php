<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php 
$filename = "sim_vendor_distwise_report_sheet.csv";
$file = fopen($filename,"w");


if(isset($_GET['id']))
    {
        $id = $_GET['id'];
        $bms_id = $_GET['bms_id'];
        $nwqry = mysqli_query($con,"SELECT DISTINCT z.*, x.`pname`, x.`id` as prjid, y.`spname`, y.`pid`, y.`id` as spjid, a.`sub_proj_id`,a.`uniqcode`, a.`id` as jqid, a.`total`, d.`sub_bms` FROM `prj_vendor` b, `prj_project` x, `prj_subproject` y, `prj_joborder_req` z, `prj_joborder_req_dtls` a, `prj_sub_bms` d WHERE z.`jon` = '$id' AND x.`id`=y.`pid` AND y.`id`=a.`sub_proj_id` AND z.`first_stage_approve` = '1' AND z.`second_stage_approve` = '1' AND a.`uniqcode` = z.`uniqval` AND d.`id`=a.`bm` GROUP BY z.`job_req_no` ASC ");
        $nwobj = mysqli_fetch_object($nwqry); 

                  }

                  if(isset($nwobj->jon)){ $jon = $nwobj->jon;}
                  $sumqry = mysqli_query($con,"SELECT SUM(`total`) as total FROM `prj_joborder_req_dtls`WHERE `uniqcode` = '$nwobj->uniqval' ");
                  $sumfth = mysqli_fetch_object($sumqry);
                  if(isset($sumfth->total)){
                      $sum = $sumfth->total; 
                  }else{
                      $sum = '0';
                  }    
                  if(isset($nwobj->jondt)){ $jondt = $nwobj->jondt; }
                  if(isset($nwobj->pname)){ $pname = $nwobj->pname; }
                  if(isset($nwobj->spname)){ $spname = $nwobj->spname; }
                  $sb = mysqli_query($con,"SELECT sub_bms FROM prj_sub_bms WHERE id = '$bms_id' ");
                  $ftcsb = mysqli_fetch_object($sb);
                  $sub_bms = $ftcsb->sub_bms;
                  $sumqry1 = mysqli_query($con,"SELECT total FROM `prj_joborder_req_dtls`WHERE bm = '$bms_id' AND `uniqcode` = '$nwobj->uniqval'");
                  $sumfth1 = mysqli_fetch_object($sumqry1);
                  if(isset($sumfth1->total)){
                      $sum1 = $sumfth1->total;
                  }else{
                      $sum1 = '0';
                  }
                  $workqry = mysqli_query($con,"SELECT work_value FROM `prj_dpr_subwork` WHERE project_name = '$nwobj->prjid' AND sub_prj_id = '$nwobj->spjid' AND sub_work = '$bms_id' AND vendor_name = '$nwobj->vendor' ");
                  $workfth = mysqli_fetch_object($workqry);
                  if(isset($workfth->work_value)){
                      $value = $workfth->work_value;
                  }else{
                      $value = '0';
                  }
                  $pend = ($sum1 - $value);
                  $workper = (($sum1 - $pend)/$sum1)*100;

$arr = array("JOB Order No.","Total JobValue","Date","Project","Sub Project","BMS","BMS Job Value","Comp","Pend","Work %");
fputcsv($file,$arr);

$arr = array($jon,$sum,$jondt,$pname,$spname,$sub_bms,$sum1,$value,$pend,$workper);
fputcsv($file,$arr);

$lineData = array("SL NO.","Dist","Block","GP","Village","Habitat","Unit","Job Val","Work Val","Pend Val","Work %");
fputcsv($file,$lineData);

$ftqry = mysqli_query($con,"SELECT x.*, y.`did`, y.`bid`, y.`gid`, y.`vid`, y.`habitat`, a.`distname`, b.`blockname`, c.`gpname`, d.`villagename` FROM prj_vendor_assign x, prj_vndr_all_assign y, prj_district a, prj_block b, prj_gpanchayat c, prj_village d WHERE x.`vendor_jo`='$id' AND x.`unique_id`=y.`unique_id` AND y.`did`=a.`id` AND y.`bid`=b.`id` AND y.`gid`=c.`id` AND y.`vid`=d.`id` GROUP BY y.`habitat`");

   $i =1;
while($fetch=mysqli_fetch_object($ftqry))
{         
                $sl = $i;
                $dist = $fetch->distname;
                $block = $fetch->blockname;
                $gp = $fetch->gpname;
                $village = $fetch->villagename;
                $habitat = $fetch->habitat;
                $bmq = mysqli_query($con,"SELECT SUM(qty) as smqt FROM prj_vndr_bms_assign WHERE unique_id = '$fetch->unique_id' AND habitat = '$fetch->habitat' AND bms = '$bms_id' ");
                $ftbmq = mysqli_fetch_object($bmq);
                $smqt = $ftbmq->smqt;
                $sumqry = mysqli_query($con,"SELECT unit_price FROM `prj_joborder_req_dtls` WHERE bm = '$bms_id' AND `uniqcode` = '$nwobj->uniqval'");
                $sumfth = mysqli_fetch_object($sumqry);
                if(isset($sumfth->unit_price)){
                    $sum1 = $sumfth->unit_price*$ftbmq->smqt; 
                }else{
                    $sum1 = '0';
                }
                $workqry = mysqli_query($con,"SELECT `work_value` FROM `prj_dpr_subwork` WHERE project_name = '$nwobj->prjid' AND sub_prj_id = '$nwobj->spjid' AND sub_work = '$bms_id' AND vendor_name = '$nwobj->vendor' AND `habitat`= '$fetch->habitat'");
                $workfth = mysqli_fetch_object($workqry);
                if(isset($workfth->work_value)){
                      $value = $workfth->work_value;
                }else{
                      $value = '0';
                }
                $pend = ($sum1 - $value);
                if($sum1==0){
                          $prc = 0;
                        }else{
                          $workper = (($sum1 - $pend)/$sum1)*100;
                          $prc = round($workper,2);
                        }
                        







$lineData = array($sl,$dist,$block,$gp,$village,$habitat,$smqt,$sum1,$value,$pend,$prc);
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