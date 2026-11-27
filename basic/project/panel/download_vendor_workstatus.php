<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php 
$filename = "sim_vendor_work_value_report_sheet.csv";

$file = fopen($filename,"w");

$arr = array("Vendor Name");
fputcsv($file,$arr);

$vndr = $_GET['ven_id'];
$qry = mysqli_query($con,"SELECT * FROM prj_vendor WHERE status = '1' AND id='$vndr'");
                $obj = mysqli_fetch_object($qry);
                $ven = $obj->vendor_name;

$arr = array($ven); 
fputcsv($file,$arr);

if(isset($_GET['ven_id']))
    {
        
        $result = mysqli_query($con,"SELECT DISTINCT z.*, x.`pname`, x.`id` as prjid, y.`spname`, y.`pid`, y.`id` as spjid, a.`sub_proj_id`,a.`uniqcode`, a.`id`, a.`total` FROM `prj_vendor` b, `prj_project` x, `prj_subproject` y, `prj_joborder_req` z, `prj_joborder_req_dtls` a WHERE z.`vendor` = '$vndr' AND x.`id`=y.`pid` AND y.`id`=a.`sub_proj_id` AND z.`first_stage_approve` = '1' AND z.`second_stage_approve` = '1' AND a.`uniqcode` = z.`uniqval` GROUP BY z.`job_req_no` ASC ");

                  }

   $i =1;
while($fetch=mysqli_fetch_object($result))
{         
                $sl = $i;
                $jon = $fetch->jon;
                $pname = $fetch->pname;
                $spname = $fetch->spname;
                $sumqry = mysqli_query($con,"SELECT SUM(`total`) as total FROM `prj_joborder_req_dtls` WHERE `uniqcode` = '$fetch->uniqval' ");
                $sumfth = mysqli_fetch_object($sumqry);
                  if(isset($sumfth->total)){
                $sum = $sumfth->total; 
                  }else{
                $sum = '0';
                  }
                $workqry = mysqli_query($con,"SELECT SUM(`work_value`) as work FROM `prj_dpr_subwork` WHERE project_name = '$fetch->prjid' AND sub_prj_id = '$fetch->spjid'");
                $workfth = mysqli_fetch_object($workqry);
                if(isset($workfth->work)){
                  $value = $workfth->work;
                }else{
                  $value = '0';
                }
                $pend = ($sum - $value);
                $workper = (($sum - $pend)/$sum)*100;
                $fre = round($workper,2);





$lineData = array("SL NO.","Job No.","Project","Sub Project","Job Value","Work Value","Pending Value","Work %");
fputcsv($file,$lineData);
       
$lineData = array($sl,$jon,$pname,$spname,$sum,$value,$pend,$fre);
fputcsv($file,$lineData);

$i++;

}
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