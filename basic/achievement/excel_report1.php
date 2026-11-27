<?php 
require_once('../auth.php');
require_once('../config.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
include "dbFun.php";
$db = new Dbfun($con);
?>
<?php
$action = $_POST['action'];
  if (isset($action) && $action == "targetlist_report") 
  {

    //print_r($_POST);exit();
    $filename = "targetlist_report.csv";

    $file = fopen($filename,"w");
    $lineData = array("sl","Target No","Category","Employee","Supervisor","Quantity","Amount","Timeline","Wtg Achvmt","Target Created","Achvmt Updated");
    fputcsv($file,$lineData);

    $tcat = $_POST["tcat"];
    $fromdt=$_POST['fdate'];
    $todt=$_POST['tdate'];
    $fdt=$fromdt." 00:00:00";
    $tdt=$todt." 23:59:59";
    $tar = $_POST["tar"];
    $emp = $_POST["emp"];
    $dept=$_POST['dept'];
    $wgt_ach_end=$_POST['wgt_ach'];
     
    
    if($wgt_ach_end!=''){
        $wgt_ach_st=$wgt_ach_end-20;
        $wtstmt="AND (e.phy_wt_ach_cent+e.fin_wt_ach_cent+e.tat_wt_ach_cent)>$wgt_ach_st AND (e.phy_wt_ach_cent+e.fin_wt_ach_cent+e.tat_wt_ach_cent)<=$wgt_ach_end";
    }else $wtstmt="";

    if($tcat!=''){
        $catstmt="AND a.tar_cat='$tcat'";
    }else $catstmt='';

    if($tar!=''){
        $tarstmt=" AND a.tar_no='$tar'";
    }else $tarstmt='';

    if($emp!=''){
        $empstmt=" AND b.id ='$emp'";
    }else $empstmt='';

    if($dept!=''){
        $deptstmt=" AND c.id ='$dept'";
    }else $deptstmt='';

    if($fromdt!='' && $todt!=''){
        $dtstmt="AND a.created BETWEEN '$fdt' AND '$tdt'";
    }else $dtstmt='';

    if($tcat==4)$colspn=20;
    else $colspn=12;
  
    $sql = mysqli_query($con, "SELECT b.id FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) LEFT JOIN hr_department c ON c.id=a.department_id WHERE a.department_id=5 AND b.status='1'");
    if (mysqli_num_rows($sql) > 0) {
      while ($ress = mysqli_fetch_assoc($sql)) {
        $mgmtemp[] = $ress['id'];
      }
      //$mgmtemp[]=484;
    }
    //echo"<br>sessionid=".$sessionid;
    if (in_array($sessionid, $mgmtemp)) {
        $sql = "SELECT a.id,a.tar_no,a.tar_cat,a.supervisor,a.created as tr_created,d.created as ach_created,e.phy_wt_ach_cent,e.fin_wt_ach_cent,e.tat_wt_ach_cent,b.fullname,SUM(c.frequency) as frequency,SUM(c.amnt) as amnt,SUM(c.qnty) as qnty,SUM(c.tat) as tat FROM target a LEFT JOIN mstr_emp b ON a.emp_id=b.id LEFT JOIN target_dtls c ON c.tar_id=a.id LEFT JOIN target_achieved d on d.tar_id=a.id LEFT JOIN target_totals e ON e.tar_id=a.id where a.tar_no IS NOT NULL $catstmt $tarstmt $empstmt $deptstmt $wtstmt $dtstmt GROUP BY a.tar_no DESC";
    }
    else{
        $sql = "SELECT a.id,a.tar_no,a.tar_cat,a.supervisor,a.created as tr_created,d.created as ach_created,e.phy_wt_ach_cent,e.fin_wt_ach_cent,e.tat_wt_ach_cent,b.fullname,SUM(c.frequency) as frequency,SUM(c.amnt) as amnt,SUM(c.qnty) as qnty,SUM(c.tat) as tat FROM target a LEFT JOIN mstr_emp b ON a.emp_id=b.id LEFT JOIN target_dtls c ON c.tar_id=a.id LEFT JOIN target_achieved d on d.tar_id=a.id LEFT JOIN target_totals e ON e.tar_id=a.id where a.emp_id=$sessionid AND a.tar_no IS NOT NULL $catstmt $tarstmt  $empstmt $deptstmt $wtstmt $dtstmt GROUP BY a.tar_no DESC";
    }
    //echo $sql;exit();
    $result = $con->query($sql);
    ?>
    <!-- <script>
       $(document).ready(function() {
          $('#example').DataTable();
       });
    </script> -->
    <!-- <table class="table table-bordered table-hover" id="example" style="width:100%">
        <thead>   
            <tr>
              <th style="width:5%;">S/N</th>
              <th style="width:2%;">Target No</th>
              <th style="width:2%;">Category</th>
              <th>Employee</th>
              <th>Supervisor</th>
              <th>Quantity</th>
              <th>Amount</th>
              
              <th>Timeline</th>
              <th>Wtg Achievement</th>
              
              <th>Target Created</th>
              <th>Achmt Updated</th>
              <th style="width:15%;">Operation</th>
           </tr>
        </thead>
        <tbody> -->
      <?php
      $sl = 0;
      while ($row = $result->fetch_assoc()) {
        $total_wt_ach_cent = 0;
        $id = $row['id'];
        $is_ach_added = $db->shownamefromidAlt("COUNT(id)", "target_achieved", "tar_id='$id' LIMIT 1");
        $tar_no = $row['tar_no'];
        $tar_cat = $row['tar_cat'];
        $tarcatname = $db->getCatName($tar_cat);
        $fullname = $row['fullname'];
        $lvl=0;
                 $supervisor = $row['supervisor'];
        $de_supervisor = json_decode($supervisor);
        foreach($de_supervisor as $value){
          $lvl++;
                    
          $usedby1=$db->shownamefromidAlt("fullname", "mstr_emp", "id=$value");
        }
        $qnty = $row['qnty'];
        $amnt = $row['amnt'];
        $tat = $row['tat'];
                 
        $tr_created = $row['tr_created'];
        $tr_created = date('d M Y, h:i a', strtotime($tr_created));
        $ach_created = $row['ach_created'];
                 
        if($ach_created!==null){
          $ach_created = date('d M Y, h:i a', strtotime($ach_created));
        }
        else{
          $ach_created="";
        }
        $phy_wt_ach_cent = $row['phy_wt_ach_cent'];
        $fin_wt_ach_cent = $row['fin_wt_ach_cent'];
        $tat_wt_ach_cent = $row['tat_wt_ach_cent'];
        $total_wt_ach_cent = $phy_wt_ach_cent + $fin_wt_ach_cent + $tat_wt_ach_cent;
        $lineData = array($sl,$tar_no,$tarcatname,$fullname, $usedby1,$qnty,$amnt,$tat,$total_wt_ach_cent,$tr_created,$ach_created);
        fputcsv($file,$lineData);
        $sl++; 
      }
      fclose($file); 


      // Download
      header("Content-Description: File Transfer");
      header("Content-Disposition: attachment; filename=".$filename);
      header("Content-Type: application/csv"); 

      readfile($filename);

      // deleting file
      //unlink($filename);
      exit();
  }
  ?>