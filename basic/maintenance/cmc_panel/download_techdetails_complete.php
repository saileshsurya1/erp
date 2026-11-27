<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php 
$filename = "sim_technician_ticketstatus_report_sheet.csv";

$file = fopen($filename,"w");
$lineData = array("Slno","Raised Date","Project","Sub Project","Dist","Block","Gram Panchayat","Village","Habitat","Unit","Complete Date", "Status", "Engineer");
 fputcsv($file,$lineData);
if(isset($_GET['from_date']) || isset($_GET['to_date']) || isset($_GET['tech_id']) )
    {
        $from_date = $_GET['from_date'];
         $to_date = $_GET['to_date'];
         $tech_id = $_GET['tech_id'];
               
                if(isset($_GET['search']) || isset($_GET['spname']))
               {
                $search = $_GET['search'];
                 if($search == 1)
                {
                     $spname = mysqli_real_escape_string($con,$_GET['spname']);
                  $result = mysqli_query($con,"SELECT x.*,y.*,z.pname FROM main_complaints_assigned_to x,main_complaints y,prj_project z WHERE x.ticket_number = y.ticket_number AND y.costcent = z.id  AND x.cmplnt_assignedto = '$tech_id' AND x.status ='1' AND y.complaint_status = '5' AND DATE(y.created_on) BETWEEN '$from_date' AND '$to_date' AND z.pname LIKE'%$spname%'  ORDER BY y.created_on "); 
                }
                // else if($search == 2)
                // {
                //      $spname = mysqli_real_escape_string($con,$_GET['spname']);
                //     $result = mysqli_query($con,"SELECT x.*,y.*,z.pname FROM main_complaints_assigned_to x,main_complaints y,prj_project z WHERE x.ticket_number = y.ticket_number AND y.costcent = z.id  AND x.cmplnt_assignedto = '$tech_id' AND x.status ='1'AND DATE(y.created_on) BETWEEN '$from_date' AND '$to_date' AND z.pname LIKE'%$spname%'  ORDER BY y.created_on ");
                // }
                else if($search == 3)
                {
                     $spname = mysqli_real_escape_string($con,$_GET['spname']);
                   $result = mysqli_query($con,"SELECT x.*,y.*,z.distname FROM main_complaints_assigned_to x,main_complaints y,prj_district z WHERE x.ticket_number = y.ticket_number AND y.did = z.id  AND x.cmplnt_assignedto = '$tech_id' AND x.status ='1' AND y.complaint_status = '5' AND DATE(y.created_on) BETWEEN '$from_date' AND '$to_date' AND z.distname LIKE'%$spname%'  ORDER BY y.created_on ");
                }
                 else if($search == 4)
                {
                     $spname = mysqli_real_escape_string($con,$_GET['spname']);
                     $result = mysqli_query($con,"SELECT x.*,y.*,z.blockname FROM main_complaints_assigned_to x,main_complaints y,prj_block z WHERE x.ticket_number = y.ticket_number AND y.bid = z.id  AND x.cmplnt_assignedto = '$tech_id' AND x.status ='1' AND y.complaint_status = '5' AND DATE(y.created_on) BETWEEN '$from_date' AND '$to_date' AND z.blockname LIKE'%$spname%'  ORDER BY y.created_on ");
                }
                 else if($search == 5)
                {
                     $spname = mysqli_real_escape_string($con,$_GET['spname']);
                     $result = mysqli_query($con,"SELECT x.*,y.*,z.gpname FROM main_complaints_assigned_to x,main_complaints y,prj_gpanchayat z WHERE x.ticket_number = y.ticket_number AND y.gid = z.id  AND x.cmplnt_assignedto = '$tech_id' AND x.status ='1' AND y.complaint_status = '5' AND DATE(y.created_on) BETWEEN '$from_date' AND '$to_date' AND z.gpname LIKE'%$spname%'  ORDER BY y.created_on ");
                }
                 else if($search == 6)
                {
                     $spname = mysqli_real_escape_string($con,$_GET['spname']);
                     $result = mysqli_query($con,"SELECT x.*,y.*,z.villagename FROM main_complaints_assigned_to x,main_complaints y,prj_village z WHERE x.ticket_number = y.ticket_number AND y.vid = z.id  AND x.cmplnt_assignedto = '$tech_id' AND x.status ='1' AND y.complaint_status = '5' AND DATE(y.created_on) BETWEEN '$from_date' AND '$to_date' AND z.villagename LIKE'%$spname%'  ORDER BY y.created_on ");
                }
                }
                else{
                
                $result = mysqli_query($con,"SELECT x.*,y.* FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$tech_id' AND x.status ='1' AND DATE(y.created_on) BETWEEN '$from_date' AND '$to_date' AND y.complaint_status = '5'  ORDER BY y.created_on"); 
              }
                    } 

        $total_results = mysqli_num_rows($result);
        if($total_results == 0) // Set For Record Not Found 
        {
            $Error_message="NO RECORDS FOUND.";
        }
     
$i=1; 
while($fetch=mysqli_fetch_object($result))
{
  $slno =  $i;
 $dt = new DateTime($fetch->created_on);
 $date = $dt->format('Y-m-d');

$prj_name= mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`='$fetch->costcent' AND `status`='1'");
                          
  $fetch_prj_name = mysqli_fetch_object($prj_name);
  if(isset($fetch_prj_name->pname)){
    $project_name = $fetch_prj_name->pname;
}else{
    $project_name = '';
}

  $dist_name = mysqli_query($con,"SELECT * FROM `prj_district` WHERE id = '".$fetch->did."'");
                         
    $f_dist_name = mysqli_fetch_object($dist_name);
    $distict = $f_dist_name->distname;
  $block_name = mysqli_query($con,"SELECT * FROM `prj_block` WHERE id = '".$fetch->bid."' AND status='1'");
  $f_block_name = mysqli_fetch_object($block_name);
  if(isset($f_block_name->blockname)){
    $f_blockname = $f_block_name->blockname;
}else{
    $f_blockname = '';
}

   $gname = mysqli_query($con,"SELECT * FROM `prj_gpanchayat` WHERE id = '".$fetch->gpid."'AND status='1'");
  $f_gp_name = mysqli_fetch_object($gname);
  $grampanchat = $f_gp_name->gpname;
  $vname = mysqli_query($con,"SELECT * FROM `prj_village` WHERE id = '".$fetch->vid."'");
  
  $f_v_name = mysqli_fetch_object($vname);
  $villagename = $f_v_name->villagename;
  if($fetch->complaint_status == '5')
  {
  $close_dt = $fetch->closedt;
}
else{
 $close_dt = ''; 
}
  $status = mysqli_query($con,"SELECT y.sname FROM main_complaints x,mstr_status y WHERE x.complaint_status=y.id AND x.id='$fetch->id'");
      $fetch_status = mysqli_fetch_object($status);
      $ticket_status = $fetch_status->sname;

      $engnm = mysqli_query($con,"SELECT y.fullname FROM main_complaints_assigned_to x,  mstr_emp y WHERE x.ticket_number = '$fetch->ticket_number' AND  y.id = x.cmplnt_assignedto ");
      
      while($fteng = mysqli_fetch_object($engnm)){
        $shwen[] = $fteng->fullname;
      }

    $ts = implode(", ", $shwen);
      //echo $ts;
    unset($shwen);
    $lineData = array($slno,$date,$project_name,"",$distict,$f_blockname,$grampanchat,$villagename,"","",$close_dt,$ticket_status,$ts);
                      
                    
  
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