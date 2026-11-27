<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php 
$filename = "sim_project_subwork_report_sheet.csv";
$file = fopen($filename,"w");


if(isset($_GET['id']))
    {
        $id = $_GET['id'];
        $pid = $_GET['pid'];
        $spid = $_GET['spid'];
        $habi = $_GET['habi'];
        $vendor = $_GET['vendor'];
        $sb = $_GET['sb'];
        $nwqry = mysqli_query($con, "SELECT * FROM prj_bms_work_mstr WHERE id = '$id'");
        $nwobj = mysqli_fetch_object($nwqry);

        $myqry = mysqli_query($con, "SELECT * FROM prj_dpr_subwork WHERE project_name='$pid' AND sub_prj_id='$spid' AND habitat='$habi' AND vendor_name='$vendor' AND sub_work='$sb'");
        $myobj = mysqli_fetch_object($myqry);

      }

                 $pid = $_GET['pid'];
                 $prjqry = mysqli_query($con,"SELECT * FROM prj_project WHERE status = '1' AND id = '$pid'");
                 $prjobj = mysqli_fetch_object($prjqry);
                 $prj = $prjobj->pname; 

                 $spid = $_GET['spid'];
                 $sprjqry = mysqli_query($con,"SELECT * FROM prj_subproject WHERE status = '1' AND id = '$spid'");
                 $sprjobj = mysqli_fetch_object($sprjqry);
                 $sprj = $sprjobj->spname; 

                 if(isset($nwobj->bms_work)){ $bms = $nwobj->bms_work; }
                 if(isset($nwobj->bms_work_alias)){ $desc = $nwobj->bms_work_alias; }

                 $did = $_GET['did'];
                 $dq = mysqli_query($con,"SELECT * FROM prj_district WHERE id='$did'");
                 $do = mysqli_fetch_object($dq);
                 $dist = $do->distname;

                 $bid = $_GET['bid'];
                 $bq = mysqli_query($con,"SELECT * FROM prj_block WHERE id='$bid'");
                 $bo = mysqli_fetch_object($bq);
                 $block = $bo->blockname;

                 $gid = $_GET['gid'];
                 $gq = mysqli_query($con,"SELECT * FROM prj_gpanchayat WHERE id='$gid'");
                 $go = mysqli_fetch_object($gq);
                 $gp = $go->gpname;

                 $vid = $_GET['vid'];
                 $vq = mysqli_query($con,"SELECT * FROM prj_village WHERE id='$vid'");
                 $vo = mysqli_fetch_object($vq);
                 $vill = $vo->villagename;

                 $habi = $_GET['habi'];

                 $vendor = $_GET['vendor'];
                 $venqry = mysqli_query($con, "SELECT * FROM prj_vendor WHERE id='$vendor'");
                 $venobj = mysqli_fetch_object($venqry);
                 $vend = $venobj->vendor_name;

                 $jon = $_GET['jon'];

                 $sb = $_GET['sb'];
                 $sbqry = mysqli_query($con, "SELECT * FROM prj_sub_bms WHERE id='$sb'");
                 $sbobj = mysqli_fetch_object($sbqry);
                 $sub_bms = $sbobj->sub_bms;



                  
$arr = array("Project","Sub Project","BM","Description","District","Block","GP","Village","Habitat","Vendor Name","JOB Order No.","Sub Billing Milestone");
fputcsv($file,$arr);

$arr = array($prj,$sprj,$bms,$desc,$dist,$block,$gp,$vill,$habi,$vend,$jon,$sub_bms);
fputcsv($file,$arr);

$lineData = array("SL NO.","Unit","Comp Unit","No. of Labour","Work Value","Work %","Activity","Comp Date & Time","Work Remark");
fputcsv($file,$lineData);

$ftqry = mysqli_query($con,"SELECT * FROM prj_dpr_subwork WHERE project_name='$pid' AND sub_prj_id='$spid' AND habitat='$habi' AND vendor_name='$vendor' AND sub_work='$sb'");

   $i =1;
while($fetobj=mysqli_fetch_object($ftqry))
{         
                $sl = $i;
                $qty = $_GET['qty'];
                if(isset($fetobj->cmplt_unit)){ $comp = $fetobj->cmplt_unit; }else{ $comp = 0; }
                if(isset($fetobj->no_of_labour)){ $labr = $fetobj->no_of_labour; }else{ $labr = 0; }
                if(isset($fetobj->work_value)){ $work = $fetobj->work_value; }else{ $work = 0; }
                if(isset($fetobj->work_percent)){ $per = $fetobj->work_percent; }else{ $per = 0; }
                if(isset($fetobj->activity)){ $act = $fetobj->activity; }else{ $act = 'Not Completed'; }
                if(isset($fetobj->cmpl_dt)){ $cdt = $fetobj->cmpl_dt; }else{ $cdt = 'Not Completed'; }
                if(isset($fetobj->work_remark)){ $remrk = $fetobj->work_remark; }else{ $remrk = 'Undone'; } 


$lineData = array($sl,$qty,$comp,$labr,$work,$per,$act,$cdt,$remrk);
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