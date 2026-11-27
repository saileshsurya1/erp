<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php 
$filename = "sim_project_vendorwise_report_sheet.csv";
$file = fopen($filename,"w");


if(isset($_GET['id']))
    {
        $id = $_GET['id'];

        $nwqry = mysqli_query($con,"SELECT * FROM prj_bms_work_mstr WHERE id = '$id'");
        $nwobj = mysqli_fetch_object($nwqry);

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
                   $qty = $_GET['qty'];
                   
                  
$arr = array("Project","Sub Project","BM","Description","District","Block","GP","Village","Habitat","Unit");
fputcsv($file,$arr);

$arr = array($prj,$sprj,$bms,$desc,$dist,$block,$gp,$vill,$habi,$qty);
fputcsv($file,$arr);

$lineData = array("SL NO.","Vendor","JOB No.","Sub Bms","Comp Unit","Job Val","Job Com","Work %");
fputcsv($file,$lineData);

$ftqry = mysqli_query($con, "SELECT c.vendor_name, x.*, b.sub_bms, b.id as bid FROM prj_vendor_assign x, prj_order y, prj_vndr_bms_assign a, prj_sub_bms b, prj_vendor c WHERE y.project_name='$pid' AND x.spj_id='$spid' AND x.project_id=y.id AND x.vendor_id=c.id AND x.unique_id=a.unique_id AND a.habitat='$habi' AND a.bms=b.id AND b.main_bms_id='$id'");

   $i =1;
while($ftobj=mysqli_fetch_object($ftqry))
{         
                $sl = $i;
                $vendor = $ftobj->vendor_name;
                $jon = $ftobj->vendor_jo;
                $sbms = $ftobj->sub_bms;
                $cqry = mysqli_query($con,"SELECT cmplt_unit FROM prj_dpr_subwork WHERE project_name='$pid' AND sub_prj_id='$spid' AND habitat='$habi' AND vendor_name='$ftobj->vendor_id' AND sub_work='$ftobj->bid'");
                $cobj = mysqli_fetch_object($cqry);
                if(isset($cobj->cmplt_unit)){
                  $comp = $cobj->cmplt_unit;
                }else{
                  $comp = 0;
                }
                $sqqry = mysqli_query($con,"SELECT y.`unit_price` FROM prj_joborder_req x, prj_joborder_req_dtls y WHERE x.`proj_id`='$pid' AND y.`sub_proj_id`='$spid' AND x.`uniqval`=y.`uniqcode` AND y.`bm`='$ftobj->bid' AND x.vendor='$ftobj->vendor_id'"); 
                $sqobj = mysqli_fetch_object($sqqry);
                if(isset($sqobj->unit_price)){
                  $jobval = $sqobj->unit_price;
                }else{
                  $jobval = 0;
                }
                  $total = $jobval*$qty;
                if(isset($cobj->cmplt_unit)){
                  $comp=$cobj->cmplt_unit;
                }else{
                  $comp=0;
                } 
                  $jobcom = $jobval*$comp;
                if(($jobval*$qty)==0){
                  $workper=0;
                }else{
                  $workper = ((($jobval*$qty)-$jobcom)/($jobval*$qty))*100;
                }                


$lineData = array($sl,$vendor,$jon,$sbms,$comp,$total,$jobcom,$workper);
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