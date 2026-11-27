<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php require_once('function.php'); ?>
<?php 
$filename = "vendorassign_report.csv";

$file = fopen($filename,"w");

$arr = array("Vendor Name");
fputcsv($file,$arr);

$vndr = $_GET['ven_id'];
$qry = mysqli_query($con,"SELECT * FROM prj_vendor WHERE status = '1' AND id='$vndr'");
                $obj = mysqli_fetch_object($qry);
                $ven = $obj->vendor_name;

$arr = array($ven); 
fputcsv($file,$arr);

$lineData = array("SL NO.","Job No.","Project","Sub Project","Dist","Block","Gp","Village","Habitat","Bm","Unit","Status");
fputcsv($file,$lineData);

if(isset($_GET['ven_id']))
    {

      $vndr_id = $_GET['ven_id'];


 $ftqry = mysqli_query($con,"SELECT x.*, y.`did`, y.`bid`, y.`gid`, y.`vid`, y.`habitat`, a.`distname`, b.`blockname`, c.`gpname`, d.`villagename`,z.bms,z.qty,e.project_name FROM prj_vendor_assign x, prj_vndr_all_assign y,prj_vndr_bms_assign z, prj_district a, prj_block b, prj_gpanchayat c, prj_village d,prj_order e WHERE x.project_id = e.id and x.`vendor_id`='$vndr_id' AND x.`unique_id`=y.`unique_id` AND z.`habitat`=y.`habitat`AND y.`did`=a.`id` AND y.`bid`=b.`id` AND y.`gid`=c.`id` AND y.`vid`=d.`id`  GROUP BY y.habitat order by x.vendor_jo ");

}
if((isset($_GET['pct_id']))  && (isset($_GET['ven_id']))  && (!isset($_POST['spct_id']))){

     $vndr_id = $_GET['ven_id'];

     $pct_id = $_GET['pct_id'];

$ftqry = mysqli_query($con,"SELECT x.*, y.`did`, y.`bid`, y.`gid`, y.`vid`, y.`habitat`, a.`distname`, b.`blockname`, c.`gpname`, d.`villagename`,z.bms,z.qty,e.project_name FROM prj_vendor_assign x, prj_vndr_all_assign y,prj_vndr_bms_assign z, prj_district a, prj_block b, prj_gpanchayat c, prj_village d,prj_order e WHERE x.project_id = e.id and x.`vendor_id`='$vndr_id' AND x.`unique_id`=y.`unique_id` AND z.`habitat`=y.`habitat`AND y.`did`=a.`id` AND y.`bid`=b.`id` AND y.`gid`=c.`id` AND y.`vid`=d.`id` AND e.project_name='$pct_id'   GROUP BY y.habitat order by x.vendor_jo  ");

}

 if((isset($_GET['pct_id']))  && (isset($_GET['spct_id'])) && (isset($_GET['ven_id']))) {

     $vndr_id = $_GET['ven_id'];
     $pct_id = $_GET['pct_id'];
     $spct_id = $_GET['spct_id'];
  

    $ftqry = mysqli_query($con,"SELECT x.*, y.`did`, y.`bid`, y.`gid`, y.`vid`, y.`habitat`, a.`distname`, b.`blockname`, c.`gpname`, d.`villagename`,z.bms,z.qty,e.project_name FROM prj_vendor_assign x, prj_vndr_all_assign y,prj_vndr_bms_assign z, prj_district a, prj_block b, prj_gpanchayat c, prj_village d,prj_order e WHERE x.project_id = e.id and x.`vendor_id`='$vndr_id' AND x.`unique_id`=y.`unique_id` AND z.`habitat`=y.`habitat`AND y.`did`=a.`id` AND y.`bid`=b.`id` AND y.`gid`=c.`id` AND y.`vid`=d.`id` AND e.project_name='$pct_id'AND x.spj_id='$spct_id'   GROUP BY y.habitat order by x.vendor_jo  ");

    }

   $i =1;
while($fetch=mysqli_fetch_object($ftqry))
{         
                $sl = $i;
                $jon = $fetch->vendor_jo;

                $pro = $fetch->project_name; 
                $projnm = getDtls($con,'pname','prj_project','id',$pro);
                $pname = $projnm;
                $sub_proj = $fetch->spj_id;
                $get_subname = mysqli_query($con,"select * FROM prj_subproject where id='$sub_proj'") or die($con);
                $get_subprj = mysqli_fetch_object($get_subname);
                $spname =  $get_subprj->spname;
                $dist =  $fetch->distname;
                $block = $fetch->blockname;
                $gp = $fetch->gpname;
                $village = $fetch->villagename;
                $habitat =$fetch->habitat;


              $wd = mysqli_query($con,"SELECT sub_bms FROM prj_sub_bms WHERE id = '$fetch->bms' ");
              $sub_bmsname = mysqli_fetch_object($wd);
              $bm= $sub_bmsname->sub_bms;
              $qty=$fetch->qty;

              $status = $fetch->status;

            if($status =='0') {
              
               $sta = 'CANCEL';
              }
             
              if($status=='2'){

                $sta = 'CLOSE';
              }        
    
           
           if($status=='1'){

              $workqry = mysqli_query($con,"SELECT *  FROM `prj_dpr_subwork` WHERE project_name = '$pro' AND sub_prj_id = '$sub_proj' AND sub_work = '$fetch->bms' AND vendor_name = '$vndr_id' AND `habitat`= '$fetch->habitat' and did='$fetch->did' and bid='$fetch->bid' and gid='$fetch->gid'and vid='$fetch->vid' and work_percent=100"); 

               $get_data = mysqli_num_rows($workqry); 

              if($get_data>0){

               $sta = 'COMPLETED';
              }else{

                $sta = 'PROGRESS';
              }

            }
     

             

       
$lineData = array($sl,$jon,$pname,$spname,$dist,$block,$gp,$village,$habitat,$bm,$qty,$sta);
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