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
      $assetID = array("2","74","316","215","1","55","330","84");
      if (in_array($_SESSION['ERP_SESS_ID'], $assetID)) {
        if(isset($_GET['sdate']) || isset($_GET['tdate']) || isset($_GET['spname'])) {
            if(($_GET['sdate']  != "") && ($_GET['tdate']  != "")) {
               $spdate = $_GET['sdate'];
               $SESSION['spdate']= $spdate;
               $pdate = $_GET['tdate'];
               $SESSION['pdate']= $pdate;
               $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.status as xstatus,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z,aset_stock_entry w WHERE x.req_by = y.id AND z.req_id = x.id AND x.date BETWEEN '$spdate' AND '$pdate' AND x.asset_id = w.auto_serial AND w.asset_type = 'User' GROUP BY x.asset_req_no ORDER BY x.id"); 
            } else if($_GET['spname'] !="")  {
                  $search = $_GET['select_search'];
                    if($search == '1')
                    {
                      $spname = mysqli_real_escape_string($con,$_GET['spname']);
                      $qut = "x.date = '$spname'";
                    }
                    else if($search == '2')
                    {
                      $spname = mysqli_real_escape_string($con,$_GET['spname']);
                      $qut = "x.asset_req_no = '$spname'";
                    }
                    else if($search == '3')
                    {
                      $spname = mysqli_real_escape_string($con,$_GET['spname']);
                      $qut = " y.fullname LIKE '%$spname%'";
                    }
                     else if($search == '4')
                     {
                      $spname = mysqli_real_escape_string($con,$_GET['spname']);
                      $qut ="y.fullname LIKE'%$spname%'";
                      
                    }
                      else if($search == '5')
                      {
                        $spname = mysqli_real_escape_string($con,$_GET['spname']);
                            if($spname == 'approved')
                            {
                              $qut = "x.status = '1' ";
                            }
                            else if($spname == 'rejected')
                            {
                              $qut = "x.status = '2' ";
                            }
                            else if($spname == 'pending')
                            {
                              $qut = "x.status = '0' ";
                            }
                       }
                  if($search != 4)
                  {
                    $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.status as xstatus,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z,aset_stock_entry w WHERE x.req_by = y.id AND z.req_id = x.id AND $qut AND x.asset_id = w.auto_serial AND w.asset_type = 'User' GROUP BY x.asset_req_no ORDER BY x.id"); 
                  }
                  else{
                    $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.status as xstatus,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z,aset_stock_entry w WHERE z.req_to = y.id  AND z.req_id = x.id AND $qut  AND z.status = '0' AND x.asset_id = w.auto_serial AND w.asset_type = 'User' GROUP BY x.asset_req_no ORDER BY x.id "); 
                  }
                }
                
                else // For Normal
                {
            $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.status as xstatus,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z,aset_stock_entry w WHERE x.req_by = y.id AND z.req_id = x.id AND x.asset_id = w.auto_serial AND w.asset_type = 'User' GROUP BY x.asset_req_no ORDER BY x.date DESC "); 

           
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
   }
   else{
    $emp_id = $_SESSION['ERP_SESS_ID'];
    $query = mysqli_query($con, "SELECT x.*,x.id as xid,y.* FROM aset_req_details  x,aset_req_to y WHERE x.id = y.req_id AND( x.req_by = '$emp_id'  OR y.req_to = '$emp_id') GROUP BY x.`asset_req_no`");
    $query_array =  array();
        $x =1;
        $i=1; 
        while($query_ftch = mysqli_fetch_object($query)) {
            $id =$query_ftch->req_to;
        // if(isset($_GET['sdate']) || isset($_GET['tdate']) || isset($_GET['spname'])) {
        //     if(($_GET['sdate']  != "") && ($_GET['tdate']  != "")) {
        //          $spdate = $_GET['sdate'];
        //          $SESSION['spdate']= $spdate;
        //          $pdate = $_GET['tdate'];
        //          $SESSION['pdate']= $pdate;
        //          $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.status as xstatus,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z,aset_stock_entry w WHERE x.req_by = y.id AND z.req_id = x.id AND x.date BETWEEN '$spdate' AND '$pdate' AND x.asset_id = w.auto_serial AND w.asset_type = 'User' GROUP BY x.asset_req_no ORDER BY x.id"); 
            
        //    } else 
           if($_GET['spname'] !="")  {
       
            $search = $_GET['select_search'];
        // Prevent SQL-Injection
            if($search == '1')
            {
              $spname = mysqli_real_escape_string($con,$_GET['spname']);
              $qut = "x.date = '$spname'";
            }
            else if($search == '2')
            {
              $spname = mysqli_real_escape_string($con,$_GET['spname']);
              $qut = "x.asset_req_no = '$spname'";
            }
            else if($search == '3')
            {
              $spname = mysqli_real_escape_string($con,$_GET['spname']);
              $qut = " y.fullname LIKE '%$spname%'";
            }
             else if($search == '4')
             {
              $spname = mysqli_real_escape_string($con,$_GET['spname']);
              $qut ="y.fullname LIKE'%$spname%'";
              
             }
              else if($search == '5')
              {
                $spname = mysqli_real_escape_string($con,$_GET['spname']);
                if($spname == 'approved')
                {
                  $qut = "x.status = '1' ";
                }
                else if($spname == 'rejected')
                {
                  $qut = "x.status = '2' ";
                }
                else if($spname == 'pending')
                {
                  $qut = "x.status = '0' ";
                }
              }
              if($search != 4)
              {
                $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.status as xstatus,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z WHERE x.req_by = y.id AND (z.req_to = '330' OR x.req_by = '330') AND z.req_id = x.id AND $qut  GROUP BY x.asset_req_no ORDER BY x.id"); 
              }
              else{
                $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.status as xstatus,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z WHERE z.req_to = y.id  AND z.req_id = x.id AND $qut  AND z.status = '0' GROUP BY x.asset_req_no ORDER BY x.id "); 
              }
            }
            else // For Normal
            {
        $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.status as xstatus,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z WHERE x.req_by = y.id AND (z.req_to = '$emp_id' OR x.req_by = '$emp_id') AND z.req_id = x.id  GROUP BY x.asset_req_no ");

        }
   while($fetch=mysqli_fetch_object($result))
   {
     $x++;
     $slno   =  $i;
     $date   = $fetch->xdate;
     $req_no = $fetch->asset_req_no;
     $req_by = $fetch->fullname;
     $id_req = $fetch->xid;
   // echo $id_req;
   $query = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_req_to x, mstr_emp y WHERE x.req_id = '$id_req' AND x.req_to = y.id AND y.fullname != 'Others' ORDER BY x.id DESC LIMIT 1");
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