<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php 
$filename = "sim_project_distwise_report_sheet.csv";
$file = fopen($filename,"w");


if(isset($_GET['id']))
    {
        $id = $_GET['id'];
        $pid = $_GET['pid'];
        $spid = $_GET['spid'];

        $nwqry = mysqli_query($con,"SELECT * FROM prj_bms_work_mstr WHERE id = '$id'");
        $nwobj = mysqli_fetch_object($nwqry);

                  }

                  $prjqry = mysqli_query($con,"SELECT * FROM prj_project WHERE status = '1' AND id = '$pid'");
                              $prjobj = mysqli_fetch_object($prjqry);
                              $pname = $prjobj->pname; 
                  $sprjqry = mysqli_query($con,"SELECT * FROM prj_subproject WHERE status = '1' AND id = '$spid'");
                              $sprjobj = mysqli_fetch_object($sprjqry);
                              $spname = $sprjobj->spname; 
                  if(isset($nwobj->bms_work)){ $bms = $nwobj->bms_work; }
                  if(isset($nwobj->bms_work_alias)){ $alias = $nwobj->bms_work_alias; }

$arr = array("Project","Sub Project","BM","Description");
fputcsv($file,$arr);

$arr = array($pname,$spname,$bms,$alias);
fputcsv($file,$arr);

$lineData = array("SL NO.","Dist","Block","GP","Vill","Habi","Unit","Dept Val","Comp Val","Job Val");
fputcsv($file,$lineData);

 $ftqry = mysqli_query($con,"SELECT x.*, a.`distname`, b.`blockname`, c.`gpname`, d.`villagename` FROM prj_order_add x, prj_order_details y, prj_order z, prj_district a, prj_block b, prj_gpanchayat c, prj_village d WHERE z.`project_name`='$pid' AND y.`sp_name`='$spid' AND x.`unique_id`=y.`unique_id` AND y.`unique_id`=z.`unique_id` AND a.`id`=x.`did` AND b.`id`=x.`bid` AND c.`id`=x.`gid` AND d.`id`=x.`vid`");

   $i =1;
while($fetch=mysqli_fetch_object($ftqry))
{         
                $sl = $i;
                $dist = $fetch->distname;
                $block = $fetch->blockname;
                $gp = $fetch->gpname;
                $vill = $fetch->villagename;
                $habitat = $fetch->habitatname;
                $qty = $fetch->qty;
                $myqry = mysqli_query($con,"SELECT x.* FROM prj_bms_work_valuation x, prj_bms_valuation y WHERE x.`unique_id`=y.`unique_id` AND y.`project_id`='$pid' AND y.`subprj_id`='$spid'");
                $myobj = mysqli_fetch_object($myqry);

                if(isset($myobj->comission_basic)){
                  $cmb = $myobj->comission_basic;
                }else{
                  $cmb = 0;
                }
                $ans = $cmb*$fetch->qty;
                $sqlqry = mysqli_query($con,"SELECT * FROM `prj_dpr_subwork` WHERE project_name='$pid' AND sub_prj_id='$spid' AND sub_work='$id' AND habitat='$fetch->habitatname'");
                $sqlobj = mysqli_fetch_object($sqlqry);
                if(isset($sqlobj->work_value)){
                  $work = $sqlobj->work_value;
                }else{
                  $work = 0;
                }
                 $sqqry = mysqli_query($con,"SELECT y.`unit_price` FROM prj_joborder_req x, prj_joborder_req_dtls y, prj_sub_bms z WHERE x.`proj_id`='$pid' AND y.`sub_proj_id`='$spid' AND x.`uniqval`=y.`uniqcode` AND y.`bm`=x.`id` AND z.`main_bms_id`='$id'"); 
                  $sqobj = mysqli_fetch_object($sqqry);
                  if(isset($sqobj->unit_price)){
                    $jobval = $sqobj->unit_price;
                  }else{
                    $jobval = 0;
                  }


$lineData = array($sl,$dist,$block,$gp,$vill,$habitat,$qty,$ans,$work,$jobval);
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