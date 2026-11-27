<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php 
   error_reporting(E_ALL);
   
   $filename = "vehicle_report.csv";
   
   $file = fopen($filename,"w");
   $lineData = array("Slno","Asset No.","Asset Name","Date","Present Reading","Reading","Project site","Used By");
    fputcsv($file,$lineData);

    if(isset($_GET['intValue'])) {
    $search = $_GET['select_search'];
    $tabId = $_GET['intValue'];
    $spname = $_GET['spname'];
    $fromdate = $_GET['fromDate'];
    $todate = $_GET['toDate'];
    $table = '';
    $wherecon="";

    if ($search ==21) {
     $wherecon .=" AND x.aset_no = '".$spname."' ";
    }else if($search ==22){
      $wherecon .=" AND x.vname = '".$spname."' ";
    }else if($search ==23){
      $wherecon .=" AND x.location = '".$spname."' ";
    }else if($search ==24){
      $wherecon .=" AND z.fullname = '".$spname."' ";
    }

    if ($_GET["fromDate"] && $_GET["toDate"]) {
        $fdate = str_replace('/', '-', $_GET["fromDate"]);
        $tdate = str_replace('/', '-', $_GET["toDate"]);  
        $date1 = date("Y-m-d", strtotime($fdate));
        $date2 = date("Y-m-d", strtotime($tdate));
        $wherecon .="  AND date(x.created_time) BETWEEN '$date1' AND '$date2' ";
    }
    if($tabId == '1'){
    if ($_GET["fromDate"] != '' || $_GET["toDate"] != '' || $_GET["spname"] !='' || $_GET["select_search"] !='') {
    $result = mysqli_query($con,"SELECT x. *,y.*,z.fullname  FROM aset_vehicle_report x,aset_stock_assaignment y, mstr_emp z  WHERE x.aset_no = y.asset_no AND x.updated_by = y.assaign_to AND y.assaign_to = z.id AND x.status='1' $wherecon");
     
    }else{
    $result = mysqli_query($con,"SELECT x. *,y.*,z.fullname  FROM aset_vehicle_report x,aset_stock_assaignment y, mstr_emp z  WHERE x.aset_no = y.asset_no AND x.updated_by = y.assaign_to AND y.assaign_to = z.id AND x.status='1'");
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
     $asset_no = $fetch->aset_no;
     $vname = $fetch->vname;
     $date = $fetch->date;
     $pr_reading = $fetch->pr_reading;
     $reading = $fetch->reading;
     $location = $fetch->location;
     $updated_by = $fetch->updated_by;
     $assname = mysqli_query($con,"SELECT x. *,y.*,z.fullname  FROM aset_vehicle_report x,aset_stock_assaignment y, mstr_emp z  WHERE x.aset_no = y.asset_no AND x.updated_by = '$updated_by' AND x.updated_by = y.assaign_to AND y.assaign_to = z.id ORDER BY y.id");
         $ftch_name = mysqli_fetch_object($assname);
         $name = $ftch_name->fullname;
    $lineData = array($slno,$asset_no,$vname,$date,$pr_reading,$reading,$location,$name);
            
   fputcsv($file,$lineData);
   $i++;
     }                 
    $total_results = mysqli_num_rows($abs);
     if($x==1) // Set For Record Not Found 
     {
         $Error_message="NO RECORDS FOUND.";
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
 }
   ?>