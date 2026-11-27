<?php 
  require_once('../auth.php');
  require_once('../config.php'); 
?>

            <?php 
                if(isset($_GET['uname'])){
                    $uname = $_GET['uname'];
                    echo "Unit Name : $uname";
                }
            ?>
            <?php 
                if(isset($_GET['prps'])){
                    $prps = $_GET['prps'];
                    echo "Purpose : $prps";
                }
            ?>
            <?php 
                if(isset($_GET['cby'])){
                    $cby = $_GET['cby'];
                    $qry= mysqli_query($con, "SELECT * FROM mstr_emp WHERE id = '$cby'");
                    $row=mysqli_fetch_object($qry);
                    echo "Created By :  $row->fullname";
                }
            ?>
            <?php
                if(isset($_GET['date1']) && isset($_GET['date2'])){
                    $date1 = $_GET['date1'];
                    $date2 = $_GET['date2'];
                    echo "Date Range of : $date1 _&_ $date2";
                }
            ?>
            
<?php
$filename = "Mst_Approval-BusinessUnit.csv";

$file = fopen($filename,"w");
$lineData = array("Sl.No.","Unit Name","Purpose","Created On","Created BY");
fputcsv($file,$lineData);

//!-- <<<<--- CONDITION --->>>>
if(isset($_GET['date1']) && isset($_GET['date2']) && $_GET['date1'] != "" && $_GET['date2'] != ""){ //c1
    $date1=$_GET['date1'];
    $date2=$_GET['date2'];
    $dateS = "CAST(created_on AS date) BETWEEN '$date1' AND '$date2'"; 
}
else{$dateS = '1=1';}

if(isset($_GET['uname']) && $_GET['uname'] !=""){ //c2
    $uname=$_GET['uname'];
    $unameS = "unit_name = '$uname'";
}else{$unameS = '1=1';}

if(isset($_GET['prps']) && $_GET['prps'] !=""){ //c5
    $prps=$_GET['prps'];
    $prpsS = "purpose = '$prps'";
}else{$prpsS = '1=1';}

  if(isset($_GET['cby']) && $_GET['cby'] !=""){ //c5
    $cby=$_GET['cby'];
    $cbyS = "created_by = '$cby'";
}else{$cbyS = '1=1';}
////////////////////////////////////////////////////////////////////

$sql= "SELECT * FROM `module_bsns_unit` WHERE $dateS AND $unameS AND $prpsS AND $cbyS AND`status` = '1' ORDER BY id DESC";
$query= mysqli_query($con, $sql);

$i=1; 
$result = mysqli_num_rows($query);
if($result == 0){ // Set For Record Not Found
    $Error_message="NO RECORDS FOUND.";
}

while($fetch=mysqli_fetch_object($query))
{ 
    $a = $fetch->unit_name;
    $b = $fetch->purpose;
    $c = $fetch->created_on;

        $unit_created = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE id ='$fetch->created_by'");
        $fetch_bsns_unit = mysqli_fetch_object($unit_created);
    $d = $fetch_bsns_unit->fullname;

    $lineData = array($i,$a,$b,$c,$d);
    fputcsv($file,$lineData);
    $i++;
} 

fclose($file); 
  // Download
  header("Content-Description: File Transfer");
  header("Content-Disposition: attachment; filename=".$filename);
  header("Content-Type: application/csv");
  header("Content-Type: text/html"); 

//   $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'html');

  readfile($filename);

  // deleting file
  unlink($filename);
  exit();
//}
?>