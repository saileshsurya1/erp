<?php 
require_once('../auth.php');
require_once('../config.php');
include "dbFun.php";
$db = new Dbfun($con);
?>
<?php
if (isset($_POST['targetlist_report']))
{
$filename = "targetlist_report.csv";

$file = fopen($filename,"w");


    $lineData = array("sl","Target No","Category","Employee","Supervisor","Quantity","Amount","Timeline","Wtg Achvmt","Target Created","Achvmt Updated");
    fputcsv($file,$lineData);


$sql = mysqli_query($con,"SELECT a.id,a.tar_no,a.tar_cat,a.supervisor,a.created as tr_created,d.created as ach_created,e.phy_wt_ach_cent,e.fin_wt_ach_cent,e.tat_wt_ach_cent,b.fullname,SUM(c.frequency) as frequency,SUM(c.amnt) as amnt,SUM(c.qnty) as qnty,SUM(c.tat) as tat FROM target a LEFT JOIN mstr_emp b ON a.emp_id=b.id LEFT JOIN target_dtls c ON c.tar_id=a.id LEFT JOIN target_achieved d on d.tar_id=a.id LEFT JOIN target_totals e ON e.tar_id=a.id where a.tar_no IS NOT NULL  GROUP BY a.tar_no ASC");

$i = 1 ; 
while($fetch = mysqli_fetch_object($sql))
{ 
$total_wt_ach_cent = 0;
 $sl=$i;
$TargetNo = $fetch->tar_no; 
$tarcatname=$fetch->tar_cat;
$tarcatname=$db->getCatName($tarcatname);
$Employee = $fetch->fullname; 

$lvl=0;
 $supervisor = $fetch->supervisor;
 $de_supervisor = json_decode($supervisor);
 foreach($de_supervisor as $value){
    $lvl++;
    
    $usedby1=$db->shownamefromidAlt("fullname", "mstr_emp", "id=$value");
}


 // $ftchnm=mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$de_supervisor'");
 // $ftchnmrs=mysqli_fetch_object($ftchnm);
 // $usedby1=$ftchnmrs->fullname;

$Quantity = $fetch->qnty;
$Amount    = $fetch->amnt; 
$Timeline  = $fetch->tat;  

 $phy_wt_ach_cent = $fetch->phy_wt_ach_cent;
 $fin_wt_ach_cent = $fetch->fin_wt_ach_cent;
 $tat_wt_ach_cent = $fetch->tat_wt_ach_cent;
 $total_wt_ach_cent = $phy_wt_ach_cent + $fin_wt_ach_cent + $tat_wt_ach_cent; 

$tr_created = $fetch->tr_created;
$tr_created = date('d M Y, h:i a', strtotime($tr_created));
$ach_created = $fetch->ach_created;
if($ach_created!==null){
    $ach_created = date('d M Y, h:i a', strtotime($ach_created));
    }
    else{
        $ach_created="";
        }

   
$lineData = array($sl,$TargetNo,$tarcatname,$Employee, $usedby1,$Quantity,$Amount,$Timeline,$total_wt_ach_cent,$tr_created,$ach_created);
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
//unlink($filename);
exit();
                                        
}
?>