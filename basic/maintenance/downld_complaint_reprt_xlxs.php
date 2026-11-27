<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php error_reporting(E_ERROR | E_PARSE);?>

<?php
$filename="cmc_complaint_report_excel".date("Y-m-d").".csv";
$file = fopen($filename,"w");
$sqlquery="";
      
    $whrcon="";
                         $enteredid=$_SESSION['ERP_SESS_ID'];
                          // $orgnstn = $_GET['orgnstn'];
                          $projectnm = $_GET['projectnm'];
                          $subproject = $_GET['subproject'];
                           $status = $_GET['status'];
                      $emid = $_GET['eid'];
                          $date1 = date("Y-m-d", strtotime($_GET['date1']));
                          $date2 = date("Y-m-d", strtotime($_GET['date2']));
                                  if(isset($_GET['projectnm']) && $_GET['projectnm']!=''){
// if ($_GET['projectnm']) {
        $projectnm = $_GET['projectnm'];
        $whrcon .=" AND x.costcent='".$projectnm."' ";
      }
                                    if(isset($_GET['subproject']) && $_GET['subproject']!=''){

      // if ($_GET['subproject']) {
        $subproject = $_GET['subproject'];
        $whrcon .=" AND x.sub_proj='".$subproject."' ";
      }
                                    if(isset($_GET['eid']) && $_GET['eid']!=''){

      // if ($_GET['eid']) {
        $eid = $_GET['eid'];
        $whrcon .=" AND k.cmplnt_assignedto='".$eid."' ";
      }
                                    if(isset($_GET['status']) && $_GET['status']!=''){

      // if ($_GET['status']) {
        $status = $_GET['status'];
        $whrcon .=" AND x.complaint_status='".$status."' ";
      }
      if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
      // if ($_GET['date1'] && $_GET['date1']) {
        $date1 = date("Y-m-d", strtotime($_GET['date1']));
        $date2 = date("Y-m-d", strtotime($_GET['date2']));
        $whrcon .="  AND DATE(x.`created_on`) BETWEEN '$date1' AND '$date2' ";
      }
      if ($_GET['hiddt']) {
        $hiddt = $_GET['hiddt'];
      }else{
        $hiddt = " ";
      }  
      $enteredid=$_SESSION['ERP_SESS_ID'];

      if($hiddt!=''){
        $result = mysqli_query($con,"SELECT x.*,y.pname,c.spname,z.sname as status ,e.sname,f.distname,g.blockname,h.gpname,i.villagename,j.cname , k.cmplnt_assignedto FROM `main_complaints` x, `prj_project` y, `mstr_status` z,`prj_subproject` c ,`prj_state` e ,`prj_district` f,`prj_block` g,`prj_gpanchayat` h,`prj_village` i,`main_complain_mstr` j ,`main_complaints_assigned_to` k WHERE x.`costcent`= y.`id` AND x.`sid`=e.`id` AND x.`did`=f.`id` AND x.`bid`=g.`id`  AND x.`gpid`=h.`id` AND x.`vid`=i.`id` AND x.`complaint_status`= z.`id` AND x.`cid`=j.`id` AND x.`sub_proj`=c.`id` AND x.`status`='1' AND x.ticket_number=k.ticket_number " . $whrcon . " ORDER BY x.`created_on` DESC ");

      }
      else{
        $result = mysqli_query($con,"SELECT x.*,y.pname,c.spname,z.sname as status ,e.sname,f.distname,g.blockname,h.gpname,i.villagename,j.cname , k.cmplnt_assignedto FROM `main_complaints` x, `prj_project` y, `mstr_status` z,`prj_subproject` c ,`prj_state` e ,`prj_district` f,`prj_block` g,`prj_gpanchayat` h,`prj_village` i,`main_complain_mstr` j ,`main_complaints_assigned_to` k WHERE x.`costcent`= y.`id` AND x.`sid`=e.`id` AND x.`did`=f.`id` AND x.`bid`=g.`id`  AND x.`gpid`=h.`id` AND x.`vid`=i.`id` AND x.`complaint_status`= z.`id` AND x.`cid`=j.`id` AND x.`sub_proj`=c.`id` AND x.`status`='1' AND x.ticket_number=k.ticket_number ORDER BY x.`created_on`");
      }
    
    $lineData = array("#","DOI","Responsible Person","Project","Subproject ","State ","District","Block","Grampampanchayat","Village","Habitat","Complain Details","Major Problem","Ticket Number","TAT","Status","Solve Date");


fputcsv($file,$lineData);
 
  $z=1;      
  while($fetch=mysqli_fetch_object($result))
  { 
    $b = date('Y-m-d', strtotime($fetch->created_on)); 

            $qry = mysqli_query($con, "SELECT x.*,y.`fullname` FROM `main_complaints_assigned_to` x, `mstr_emp` y WHERE x.`cmplnt_assignedto`= y.`id` AND x.`ticket_number`= '$fetch->ticket_number' AND x.`cmplnt_assignedto`!=".$fetch->complaintby_id);
           $fch = mysqli_fetch_object($qry);
            $p=$fch->fullname;?>
             <?php $c=$fetch->pname; ?>
            <?php  $d=$fetch->spname; ?>
            <?php  $e=$fetch->sname; ?>
            <?php  $f=$fetch->distname; ?>
            <?php  $g=$fetch->blockname; ?>
            <?php  $h=$fetch->gpname; ?>
            <?php  $i=$fetch->villagename; ?>
            <?php  $j=$fetch->hid;?>

            <?php  $k=$fetch->complaint; ?>
            <?php  $l=$fetch->cname; ?>
             <?php  $m=$fetch->ticket_number; ?>
                         <?php $q="$fetch->clsdur".Days; ?>

            <?php if($fetch->complaint_status=='1'){
    $n="Pending"; 
    }else if($fetch->complaint_status=='5'){
    $n="Solved";
    } ?>                                 
      <?php
             $fthclsdt = mysqli_query($con, "SELECT `created_on` FROM `main_sitereports` WHERE `ticket_number`='$fetch->ticket_number' AND `complaint_status`='5' ORDER BY `created_on` DESC");
               $getclsdt = mysqli_fetch_object($fthclsdt);
              $count = mysqli_num_rows($fthclsdt);
              if ($getclsdt== TRUE) {
                $o= date("Y-m-d", strtotime($getclsdt->created_on));
                      }else{
                        "";
                      }
              
    

     @$lineData = array($z,$b,$p,$c,$d,$e,$f,$g,$h,$i,$j,$k,$l,$m,$q,$n,$o);
    @$eid = $fch->cmplnt_assignedto;          
    $date1 = date("Y-m-d", strtotime($_GET['date1']));
    $date2 = date("Y-m-d", strtotime($_GET['date2']));
$qryes = mysqli_query($con, "SELECT x.*,y.`fullname` FROM `main_complaints_assigned_to` x, `mstr_emp` y WHERE x.`cmplnt_assignedto`= y.`id` AND x.`ticket_number`= '$fetch->ticket_number' AND x.`cmplnt_assignedto`!=".$fetch->complaintby_id);
  $fches = mysqli_fetch_object($qryes); 
  $sst=$fches->fullname;
  $date1 = date("Y-m-d", strtotime($_GET['date1']));
    $date2 = date("Y-m-d", strtotime($_GET['date2']));
  fputcsv($file,$lineData); 
  $z++; 
      }
    fclose($file);

  header("Content-Description: File Transfer");
  
  header("Content-Disposition: attachment; filename=".$filename);
  header("Content-Type: application/csv"); 
  header("Content-Type: text/html");
  if(isset($_GET['eid'])&&$_GET['date1']==""&&$_GET['date2']=="" )
         {$a="Displaying Data Of : ($sst)";} 
        else if(isset($_GET['date1']) && isset($_GET['date2']) && $_GET['eid']=="" ) 
        {
          $a= "Displaying From Date : ($date1) To Date : ($date2) ";
        }
        else if(isset($_GET['eid'])&&isset($_GET['date1'])&&isset($_GET['date2'])){
          $a= "Displaying Data Of : ($sst) From Date :($date1) To :($date2)";
        }else{
          $a= "No data to show";
        }
  $contents = "$a \t \n";
  echo $contents;
  readfile($filename); 
  unlink($filename);
exit();
?>

