<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php 
$filename = "sim_vendor_distwise_report_sheet.csv";
$file = fopen($filename,"w");


if(isset($_GET['id']))
    {
        $id = $_GET['id'];
        $bms_id = $_GET['bms_id'];
        $did = $_GET['did'];
        $bid = $_GET['bid'];
        $gid = $_GET['gid'];
        $vid = $_GET['vid'];
        $habitat = $_GET['habitat'];
        $qty = $_GET['qty'];

        $fqry = mysqli_query($con,"SELECT DISTINCT z.*, x.`pname`, x.`id` as prjid, y.`spname`, y.`pid`, y.`id` as spjid, a.`sub_proj_id`,a.`uniqcode`, a.`id` as jqid, a.`total`, d.`sub_bms` FROM `prj_vendor` b, `prj_project` x, `prj_subproject` y, `prj_joborder_req` z, `prj_joborder_req_dtls` a, `prj_sub_bms` d WHERE z.`jon` = '$id' AND x.`id`=y.`pid` AND y.`id`=a.`sub_proj_id` AND z.`first_stage_approve` = '1' AND z.`second_stage_approve` = '1' AND a.`uniqcode` = z.`uniqval` AND d.`id`=a.`bm`");
        $fobj = mysqli_fetch_object($fqry); 

                  }

                  if(isset($fobj->jon)){ $jon = $fobj->jon;}
                  if(isset($fobj->pname)){ $pname = $fobj->pname;}
                  if(isset($fobj->spname)){ $spname = $fobj->spname; }
                  $sb = mysqli_query($con,"SELECT sub_bms FROM prj_sub_bms WHERE id = '$bms_id' ");
                        $ftcsb = mysqli_fetch_object($sb);
                        $bms = $ftcsb->sub_bms;
                  $dq = mysqli_query($con,"SELECT `distname` FROM  prj_district  WHERE id='$did'");
                        $do = mysqli_fetch_object($dq);
                        $dist = $do->distname;
                  $bq = mysqli_query($con,"SELECT `blockname` FROM prj_block  WHERE id = '$bid' ");
                        $bo = mysqli_fetch_object($bq);
                        $block = $bo->blockname;
                  $gpq = mysqli_query($con,"SELECT `gpname` FROM prj_gpanchayat WHERE id = '$gid'");
                        $gpo = mysqli_fetch_object($gpq);
                        $gp = $gpo->gpname;
                  $vq = mysqli_query($con,"SELECT `villagename` FROM prj_village WHERE id = '$vid'");
                        $vo = mysqli_fetch_object($vq);
                        $vill = $vo->villagename;
                  $habitat = $habitat;
                  $qty = $qty;
                  $sumqry = mysqli_query($con,"SELECT unit_price FROM `prj_joborder_req_dtls`WHERE bm = '$bms_id' AND `uniqcode` = '$fobj->uniqval'");
                        $sumfth = mysqli_fetch_object($sumqry);
                        if(isset($sumfth->unit_price)){
                            $sum = $sumfth->unit_price*$qty; 
                        }else{
                            $sum = '0';
                        }     
                  $workqry = mysqli_query($con,"SELECT `work_value` FROM `prj_dpr_subwork` WHERE project_name = '$fobj->prjid' AND sub_prj_id = '$fobj->spjid' AND sub_work = '$bms_id' AND vendor_name = '$fobj->vendor' AND `habitat`= '$habitat'");
                        $workfth = mysqli_fetch_object($workqry);
                        if(isset($workfth->work_value)){
                              $value = $workfth->work_value;
                          }else{
                              $value = '0';
                          }
                  $pend = ($sum - $value);
                  if($sum==0){
                          $prc = 0;
                        }else{
                          $workper = (($sum - $pend)/$sum)*100;
                          $prc = round($workper,2);
                        }

$arr = array("JOB Order No.","Project","Sub Project","BMS","District","Block","GP","Village","Habitat","Unit Total","Job Value","Comp","Pend","Work %");
fputcsv($file,$arr);

$arr = array($jon,$pname,$spname,$bms,$dist,$block,$gp,$vill,$habitat,$qty,$sum,$value,$prc);
fputcsv($file,$arr);

$lineData = array("SL NO.","Date & Time","Work %","Work Val","Reported By");
fputcsv($file,$lineData);

$ftqry = mysqli_query($con,"SELECT x.*,z.`fullname` FROM prj_dpr_subwork x,prj_dpr_work y,mstr_emp z WHERE x.`habitat`='$habitat' AND x.`unique_id`=y.`unique_id` AND z.`id`=y.`report_submit_by`");

   $i =1;
while($fetch=mysqli_fetch_object($ftqry))
{         
                $sl = $i;
                $dte = $fetch->created_on;
                $work = $fetch->work_percent;
                $wrkvlu = $fetch->work_value;
                $name = $fetch->fullname;

$lineData = array($sl,$dte,$work,$wrkvlu,$name);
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