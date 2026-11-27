<?php 
  require_once('../auth.php');
  require_once('../config.php'); 
?>
<?php 
    if(isset($_GET['date1']) && isset($_GET['date2'])){
        $date1 = $_GET['date1'];
        $date2 = $_GET['date2'];
        echo "Date Range of : $date1 _&_ $date2";
    }
?>
<?php
$filename = 'Approval Matrix.csv';
$file = fopen($filename,'w');
$column_headers = array("Sl.No.","Module","Sub-Module","Form Menu","Auditor Req","Priority","Cash Related","Financial Status","Cash Range","Stages","Min.Amt.","Mix.Amt.","Stage Name","Position","Approver","Status","TAT","Aging","Created On","Created By");
fputcsv($file,$column_headers);

// CONDITION
if(isset($_GET['date1']) && isset($_GET['date2']) && $_GET['date1'] != "" && $_GET['date2'] != ""){ //c1
    $date1=$_GET['date1'];
    $date2=$_GET['date2'];
    $dateS = "CAST(created_on AS date) BETWEEN '$date1' AND '$date2'"; 
}
else{$dateS = '1=1';}

if(isset($_GET['mod']) && $_GET['mod'] !=""){ //c5
    $mod=$_GET['mod'];
    $modS = "main_menu_id = '$mod'";
}else{$modS = '1=1';}

if(isset($_GET['sbmod']) && $_GET['sbmod'] !=""){ //c5
    $sbmod=$_GET['sbmod'];
    $sbmodS = "menu_id = '$sbmod'";
}else{$sbmodS = '1=1';}

if(isset($_GET['assn_by']) && $_GET['assn_by'] !=""){ //c5
    $assn_by=$_GET['assn_by'];
    $assn_byS = "created_by = '$assn_by'";
}else{$assn_byS = '1=1';}

  //query
  $sql = "SELECT x.*,y.* FROM module_approval_matrix x INNER JOIN module_approval_matrix_details y ON x.id = y.parent_id WHERE $dateS AND $modS AND $sbmodS AND $assn_byS";
  $query= mysqli_query($con, $sql);
  $i=1; 
$result = mysqli_num_rows($query);
if($result == 0){ // Set For Record Not Found
    $Error_message="NO RECORDS FOUND.";
}

while($fetch=mysqli_fetch_object($query))
{ 
    $getmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->main_menu_id'");
    $ftchmod = mysqli_fetch_object($getmod);
    $a = $ftchmod->menu_nme;

    $getsubsubmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->parent_menu_id'");
    $ftchsubmod = mysqli_fetch_object($getsubsubmod);
    $b = $ftchsubmod->menu_nme;

    $getsubsubmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->menu_id'");
    $ftchsubmod = mysqli_fetch_object($getsubsubmod);
    $c = $ftchsubmod->menu_nme;

    if ($fetch->audit_req == '1'){ $d = "Yes"; }
    else if ($fetch->audit_req == '0'){ $d = "No"; }
    else{ $d = "Not Required"; }

    if ($fetch->priority_req == '1'){ $e = "High"; }
    else if($fetch->priority_req == '2'){ $e = "Medium"; }
    else if($fetch->priority_req == '3'){ $e = "Low"; }
    else{ $e = "Not Required"; }

    if ($fetch->final_stage_req == '1'){ $f = "Yes"; }
    else if($fetch->final_stage_req == '0'){ $f = "No"; }
    else{ $f = "Not Required"; }

    if ($fetch->financial_status == '1'){ $g = "Yes"; }
    else if($fetch->financial_status == '0'){ $g = "No"; }
    else{ $g = "Not Required"; }

    if ($fetch->cash_range_req == '1'){ $h = "Yes"; }
    else if($fetch->cash_range_req == '0'){ $h = "No"; }
    else if($fetch->cash_range_req == ''){ $h = "Not Required"; }

    $getstage = mysqli_query($con, "SELECT count('parent_id') FROM module_approval_matrix_details WHERE parent_id ='".$fetch->id."'");
    $row = $getstage->fetch_assoc();
    $count = $row["count('parent_id')"];
    $j = $count.' - Stage';

    $k = $fetch->min_amt;

    $l = $fetch->max_amt;

    $m = $fetch->stage;

    $n = $fetch->emp_type;

    $o = $fetch->approver;

    $p = $fetch->remarks;

    $q = $fetch->tat;
    
    $r = $fetch->aging;

    $s = $fetch->created_on;

    $getcreator = mysqli_query($con, "SELECT * FROM mstr_emp  WHERE id = '".$fetch->created_by."'");
    $fetch_creator = mysqli_fetch_object($getcreator);
    $t = $fetch_creator->fullname;
     

    $data = array($i,$a,$b,$c,$d,$e,$f,$g,$h,$j,$k,$l,$m,$n,$o,$p,$q,$r,$s,$t);
    fputcsv($file,$data);
    $i++;
}

fclose($file); 
  // Download
  header("Content-Description: File Transfer");
  header("Content-Disposition: attachment; filename=".$filename);
  header("Content-Type: application/csv");
  header("Content-Type: text/html"); 

  readfile($filename);

  // deleting file
  unlink($filename);
  exit();
//}
?>