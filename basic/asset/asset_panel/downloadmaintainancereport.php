<?php require_once('../../auth.php'); 
   require_once('../../config.php'); 
   ?>
<?php 
   error_reporting(E_ALL);
   
   $filename = "maintainance_report_sheet.csv";
   
   $file = fopen($filename,"w");
   $lineData = array("Slno","Date","Req no.","Req By","Position","Status");
    fputcsv($file,$lineData);
   
    if($_GET['empid']) {
     $user_id = $_GET['empid'];
   
      $assetID = array("2","74","316","215","1","55","330");
   
      if (in_array($_SESSION['ERP_SESS_ID'], $assetID)) {
          $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.status as xstatus,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z,aset_stock_entry w WHERE x.req_by = y.id AND z.req_id = x.id AND x.asset_id = w.auto_serial AND w.asset_type = 'User' GROUP BY x.asset_req_no ORDER BY x.date DESC ");
            
           $total_results = mysqli_num_rows($result);
           if($total_results == 0) // Set For Record Not Found 
           {
               $Error_message="NO RECORDS FOUND.";
           }
        
   $i=0; 
   while($fetch=mysqli_fetch_object($result)) {
   
     $slno =  $i;
     $date = $fetch->xdate;
     $req_no = $fetch->asset_req_no;
     $req_by = $fetch->fullname;
     $id_req = $fetch->xid;
   // echo $id_req;
   $query = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_req_to x, mstr_emp y WHERE x.req_id = '$id_req' AND x.req_to = y.id AND y.fullname != 'Others' ORDER BY x.id DESC LIMIT 1");
   $fetch_position = mysqli_fetch_object( $query);
   $position = $fetch_position->fullname;
   $status = $fetch->xstatus;
     
   $lineData = array($slno,$date,$req_no,$req_by,$position,$status);
           
   fputcsv($file,$lineData);
   $i++;
   }
   } else{
        $emp_id = $_SESSION['ERP_SESS_ID'];
        $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.status as xstatus,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z WHERE x.req_by = y.id AND (z.req_to = '$emp_id' OR x.req_by = '$emp_id') AND z.req_id = x.id  GROUP BY x.asset_req_no");
        
   $i=0;     
   while($fetch=mysqli_fetch_object($result))
   {
     
     $slno   =  $i;
     $date   = $fetch->xdate;
     $req_no = $fetch->asset_req_no;
     $req_by = $fetch->fullname;
     $id_req = $fetch->xid;
   // echo $id_req;
   $query = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_req_to x, mstr_emp y WHERE x.req_id = '$id_req' AND x.req_to = y.id ORDER BY x.id DESC LIMIT 1");
   $fetch_position = mysqli_fetch_object( $query);
   $position = $fetch_position->fullname;
   $status = $fetch->xstatus;
     if($fetch->xstatus == '2') {
        $status= "rejected";
    } else if($fetch->xstatus == '1') {
        $status= "approved";
    } else {
        $status= "pending";
    }
   $lineData = array($slno,$date,$req_no,$req_by,$position,$status);
           
   fputcsv($file,$lineData);
   $i++;
   }
   } 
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