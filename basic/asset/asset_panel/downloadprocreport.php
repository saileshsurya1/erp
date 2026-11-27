<?php require_once('../../auth.php'); 
 require_once('../../config.php'); 
 ?>
<?php 
   error_reporting(E_ALL);
   
   $filename = "procurement_report_sheet.csv";
   
   $file = fopen($filename,"w");
   $lineData = array("Slno","Asset PR No.","Date","Placed By","Cost Center","Location","Position","Status","Sdate");
    fputcsv($file,$lineData);
  
    if($_GET['empid']) {
     $user_id = $_GET['empid'];
      $assetID = array("2","74","316","215","1","55","330");
      if (in_array($_SESSION['ERP_SESS_ID'], $assetID)) {
            if($_GET['spname'] !="")  {
              $search = $_GET['select_search'];
               if($search == 1) {
                    $spname = mysqli_real_escape_string($con,$_GET['spname']);
                    $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name ,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w,prj_project v WHERE x.id = y.last_id AND x.req_by = z.id AND y.aset_name = w.id AND x.project = v.id AND x.aset_pr_no = '$spname' GROUP BY x.aset_pr_no ORDER BY x.aset_pr_no ASC");
                } else if($search == 3) { 
                    $spname = mysqli_real_escape_string($con,$_GET['spname']);                           
                    $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name,u.*,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w ,aset_pr_req_to u,prj_project v WHERE x.id = y.last_id AND y.aset_name = w.id AND x.id = u.pr_id  AND u.req_to = z.id AND x.project = v.id  AND z.fullname LIKE '%$spname%' AND u.status = '0' GROUP BY x.aset_pr_no ORDER BY u.pr_id DESC");
                } else if($search == 6) {
                    $spname = mysqli_real_escape_string($con,$_GET['spname']);
                    $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name ,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w,prj_project v WHERE x.id = y.last_id AND x.req_by = z.id AND y.aset_name = w.id AND x.project = v.id AND x.created_on = '$spname' GROUP BY x.aset_pr_no ORDER BY x.created_on DESC ");
                } else if($search == 7) {
                    $spname = mysqli_real_escape_string($con,$_GET['spname']);
                    $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name ,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w,prj_project v WHERE x.id = y.last_id AND x.req_by = z.id AND y.aset_name = w.id AND x.project = v.id AND x.godown LIKE '%$spname%' GROUP BY x.aset_pr_no ORDER BY x.created_on DESC");
                } else if($search == 8) {
                    $spname = mysqli_real_escape_string($con,$_GET['spname']);
                    $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name ,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w,prj_project v WHERE x.id = y.last_id AND x.req_by = z.id AND y.aset_name = w.id AND x.project = v.id AND v.pname LIKE '%$spname%' GROUP BY x.aset_pr_no ORDER BY x.created_on DESC");
                } else if($search == 9) {
                    $spname = mysqli_real_escape_string($con,$_GET['spname']);

                    $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name ,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w,prj_project v WHERE x.id = y.last_id AND x.req_by = z.id AND y.aset_name = w.id AND x.project = v.id AND z.fullname LIKE '%$spname%' GROUP BY x.aset_pr_no ORDER BY x.created_on DESC");
                } else if($search == 10) {
                    $spname = mysqli_real_escape_string($con,$_GET['spname']);
                    if($spname == 'approved') {
                        $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name ,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w,prj_project v WHERE x.id = y.last_id AND x.req_by = z.id AND y.aset_name = w.id AND x.project = v.id AND x.status = '1' GROUP BY x.aset_pr_no ORDER BY x.created_on DESC");
                    } else if($spname == 'rejected') {
                        $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name ,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w,prj_project v WHERE x.id = y.last_id AND x.req_by = z.id AND y.aset_name = w.id AND x.project = v.id AND x.status = '2' GROUP BY x.aset_pr_no ORDER BY x.created_on DESC");
                    } else {
                        $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name ,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w,prj_project v WHERE x.id = y.last_id AND x.req_by = z.id AND y.aset_name = w.id AND x.project = v.id AND x.status = '0' GROUP BY x.aset_pr_no ORDER BY x.created_on DESC");
                    }
                } else if($search == 11) {
                    $spname = mysqli_real_escape_string($con,$_GET['spname']);
                    $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name,u.*,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w ,aset_pr_req_to u,prj_project v WHERE x.id = y.last_id AND y.aset_name = w.id AND x.id = u.pr_id  AND u.req_to = z.id AND x.project = v.id  AND u.date=' $spname' AND u.status = '0' GROUP BY x.aset_pr_noORDER BY x.created_on DESC");
                } else {
                    $spname = mysqli_real_escape_string($con,$_GET['spname']);
                    $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name ,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w,prj_project v WHERE x.id = y.last_id AND x.req_by = z.id AND y.aset_name = w.id AND x.project = v.id AND x.aset_pr_no = '$spname' GROUP BY x.aset_pr_no ORDER BY x.created_on DESC "); 
                }
            } else {
                $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name ,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w,prj_project v WHERE x.id = y.last_id AND x.req_by = z.id AND y.aset_name = w.id AND x.project = v.id  ORDER BY x.aset_pr_no DESC"); 
            }

           $total_results = mysqli_num_rows($result);
           if($total_results == 0) // Set For Record Not Found 
           {
               $Error_message="NO RECORDS FOUND.";
           }
        
   $i=1; 
   while($fetch=mysqli_fetch_object($result))  {
     $slno =  $i;
     $asset_pr_no = $fetch->aset_pr_no;
     $date = $fetch->created_on;
     $id = $fetch->xid;
     $query1 = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_pr x, mstr_emp y WHERE x.id = '$id' AND x.req_by = y.id ");
     $fetch_name = mysqli_fetch_object( $query1);
     $name = $fetch_name->fullname;
     $cost_center = $fetch->pname;
     $godown = $fetch->godown;
     $id = $fetch->xid;
     $query = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_pr_req_to x, mstr_emp y WHERE x.pr_id = '$id' AND x.req_to = y.id AND y.fullname != 'Others' ORDER BY x.id DESC");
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
     
     $sdate = $fetch_position->date;
     $lineData = array($slno,$asset_pr_no,$date,$name,$cost_center,$godown,$position,$status,$sdate);
   fputcsv($file,$lineData);
  $i++; 
} 
} else{
        $emp_id = $_SESSION['ERP_SESS_ID'];
        $query = mysqli_query($con, "SELECT x.*,x.id as xid,y.* FROM aset_pr x,aset_pr_req_to y WHERE x.id = y.pr_id AND x.req_by = '$emp_id'  OR y.req_to = '$emp_id'");
        $query_array =  array();
        $x =1;
        $i=1; 
        while($query_ftch = mysqli_fetch_object($query)) {
            $id =$query_ftch->req_to;
            if($_GET['spname'] !="")  {
                $search = $_GET['select_search'];
                if($search == 1) {
                    $spname = mysqli_real_escape_string($con,$_GET['spname']);
                    $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name,u.*,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w ,aset_pr_req_to u,prj_project v WHERE x.id = y.last_id AND y.aset_name = w.id AND x.id = u.pr_id AND u.req_to = z.id AND x.project = v.id AND (u.req_to = '$emp_id' OR x.req_by = '$emp_id')  AND x.aset_pr_no = '$spname'  GROUP BY x.aset_pr_no  ASC");
                } else if($search == 3) {
                    $spname = mysqli_real_escape_string($con,$_GET['spname']);
                    $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name,u.*,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w ,aset_pr_req_to u,prj_project v WHERE x.id = y.last_id AND y.aset_name = w.id AND x.id = u.pr_id AND u.req_to = z.id AND x.project = v.id AND (u.req_to = '$emp_id' OR x.req_by = '$emp_id') AND z.fullname LIKE '$spname' AND u.status = '0' GROUP BY x.aset_pr_no ORDER BY x.aset_pr_no ASC");
                } else if($search == 6) {
                    $spname = mysqli_real_escape_string($con,$_GET['spname']);
                    $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name,u.*,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w ,aset_pr_req_to u,prj_project v WHERE x.id = y.last_id AND y.aset_name = w.id AND x.id = u.pr_id AND u.req_to = z.id AND x.project = v.id AND (u.req_to = '$emp_id' OR x.req_by = '$emp_id')  AND x.created_on = '$spname' GROUP BY x.aset_pr_no ORDER BY x.aset_pr_no ASC ");
                } else if($search == 7) {
                    $spname = mysqli_real_escape_string($con,$_GET['spname']);
                    $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name,u.*,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w ,aset_pr_req_to u,prj_project v WHERE x.id = y.last_id AND y.aset_name = w.id AND x.id = u.pr_id AND u.req_to = z.id AND x.project = v.id AND (u.req_to = '$emp_id' OR x.req_by = '$emp_id')  AND x.godown LIKE '%$spname%' GROUP BY x.aset_pr_no ORDER BY x.aset_pr_no ASC");
                } else if($search == 8) {
                    $spname = mysqli_real_escape_string($con,$_GET['spname']);
                    $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name,u.*,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w ,aset_pr_req_to u,prj_project v WHERE x.id = y.last_id AND y.aset_name = w.id AND x.id = u.pr_id AND u.req_to = z.id AND x.project = v.id AND (u.req_to = '$emp_id' OR x.req_by = '$emp_id')  AND v.pname LIKE '%$spname%' GROUP BY x.aset_pr_no ORDER BY x.aset_pr_no ASC");
                } else if($search == 9) {
                    $spname = mysqli_real_escape_string($con,$_GET['spname']);
                    $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name,u.*,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w ,aset_pr_req_to u,prj_project v WHERE x.id = y.last_id AND y.aset_name = w.id AND x.id = u.pr_id AND u.req_to = z.id AND x.project = v.id AND (u.req_to = '$emp_id' OR x.req_by = '$emp_id')  AND z.fullname LIKE '%$spname%' GROUP BY x.aset_pr_no ORDER BY x.aset_pr_no ASC");
                } else if($search == 10) {
                    $spname = mysqli_real_escape_string($con,$_GET['spname']);
                    if($spname == 'approved') {
                        $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name,u.*,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w ,aset_pr_req_to u,prj_project v WHERE x.id = y.last_id AND y.aset_name = w.id AND x.id = u.pr_id AND u.req_to = z.id AND x.project = v.id AND (u.req_to = '$emp_id' OR x.req_by = '$emp_id')  AND x.status = '1' GROUP BY x.aset_pr_no ORDER BY x.aset_pr_no ASC");
                    } else if($spname == 'rejected') {
                        $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name,u.*,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w ,aset_pr_req_to u,prj_project v WHERE x.id = y.last_id AND y.aset_name = w.id AND x.id = u.pr_id AND u.req_to = z.id AND x.project = v.id AND (u.req_to = '$emp_id' OR x.req_by = '$emp_id') AND x.status = '2' GROUP BY x.aset_pr_no ORDER BY x.aset_pr_no ASC");
                    } else {
                        $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name,u.*,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w ,aset_pr_req_to u,prj_project v WHERE x.id = y.last_id AND y.aset_name = w.id AND x.id = u.pr_id AND u.req_to = z.id AND x.project = v.id AND (u.req_to = '$emp_id' OR x.req_by = '$emp_id') AND x.status = '0' GROUP BY x.aset_pr_no ORDER BY x.aset_pr_no ASC");
                    }
                } else if($search == 11) {

                    $spname = mysqli_real_escape_string($con,$_GET['spname']);

                    $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name,u.*,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w ,aset_pr_req_to u,prj_project v WHERE x.id = y.last_id AND y.aset_name = w.id AND x.id = u.pr_id AND u.req_to = z.id AND x.project = v.id AND (u.req_to = '$emp_id' OR x.req_by = '$emp_id')  AND u.date=' $spname' AND u.status = '0' GROUP BY x.aset_pr_no ORDER BY u.pr_id DESC");
                } else {

                    $spname = mysqli_real_escape_string($con,$_GET['spname']);
                    $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name,u.*,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w ,aset_pr_req_to u,prj_project v WHERE x.id = y.last_id AND y.aset_name = w.id AND x.id = u.pr_id AND u.req_to = z.id AND x.project = v.id AND (u.req_to = '$emp_id' OR x.req_by = '$emp_id') AND x.aset_pr_no = '$spname' GROUP BY x.aset_pr_no ORDER BY x.aset_pr_no ASC ");
                }

            } else {

                $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name,u.*,v.pname FROM aset_pr x, aset_pr_detail y, mstr_emp z,aset_item_creation w ,aset_pr_req_to u,prj_project v WHERE x.id = y.last_id AND y.aset_name = w.id AND x.id = u.pr_id AND u.req_to = z.id AND x.project = v.id AND (u.req_to = '$emp_id' OR x.req_by = '$emp_id')   GROUP BY x.aset_pr_no ");
            }
            
            while($fetch=mysqli_fetch_object($result)) {
                $x++;
     $slno =  $i;
     $asset_pr_no = $fetch->aset_pr_no;
     $date = $fetch->created_on;
     $id = $fetch->xid;
     $query1 = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_pr x, mstr_emp y WHERE x.id = '$id' AND x.req_by = y.id ");
     $fetch_name = mysqli_fetch_object( $query1);
     $name = $fetch_name->fullname;
     $cost_center = $fetch->pname;
     $godown = $fetch->godown;
     $id = $fetch->xid;
     $query = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_pr_req_to x, mstr_emp y WHERE x.pr_id = '$id' AND x.req_to = y.id AND y.fullname != 'Others' ORDER BY x.id DESC");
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
     
     $sdate = $fetch_position->date;
     $lineData = array($slno,$asset_pr_no,$date,$name,$cost_center,$godown,$position,$status,$sdate);
   fputcsv($file,$lineData);
  $i++; 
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

   ?>