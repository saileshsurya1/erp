<?php 
	require_once('../../auth.php'); 
	require_once('../../config.php');
	include_once('../../approvalmatrixfunction.php'); /// dynamic approval 
	$action = $_REQUEST['action'];
?>
<?php
//== beneficiary account list filter
if($action == "cmc_project_details"){
	$filename="cmc_project_details".date("Y-m-d").".csv";
	$file = fopen($filename,"w");



	$prj_id = $_REQUEST['p_id'];
  $subprj_id = $_REQUEST['sub_id'];




  if($prj_id!=""){
    $wherecon .="AND x.id='$prj_id'";
  }else{
    $wherecon .="";
  }
  if($subprj_id!=""){
    $wherecon .="AND y.id='$subprj_id'";
  }else{
    $wherecon .="";
  }

//   echo "SELECT * FROM `resco_prjdetails` WHERE `prj_id` = '$p_id' AND `subprj_id` = '$sub_id' AND `status` ='1' AND `apvl_status`='1' $where_con ";
//   exit;
  $column_header = array("Sl.No.","Project","Sub-Project","Unit-Total","Accepted","Accept Pending","Pending","Start Date","Complete Date");
  fputcsv($file,$column_header);

  $i = 1;
  $result = mysqli_query($con, "SELECT x.*, x.id AS xid, y.*, y.id AS yid FROM prj_project x, prj_subproject y WHERE x.id = y.pid AND x.ptype = 'EPC' AND x.status='1' AND y.status ='1' $wherecon ORDER BY x.`id` ASC");

  while($fetch = $result->fetch_object()){
    $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$fetch->xid."'AND status='1'");
    $f_prj_name = mysqli_fetch_object($prj_name);
    $a = $f_prj_name->pname;



    $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$fetch->yid."'AND status='1'");
    $f_subprj_name = mysqli_fetch_object($sub_prj_name);
    $b =  $f_subprj_name->spname;

    $unit = mysqli_query($con, "SELECT x.*, x.id AS xid, y.*, z.*, z.id AS zid FROM prj_order x, prj_order_details y, prj_order_add z WHERE x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '".$fetch->xid."' AND y.sp_name = '".$fetch->yid."' ");
          if(mysqli_num_rows($unit) > 0)
                {
$last_no = mysqli_query($con, "SELECT x.*, x.id AS xid, y.*, z.*, z.id AS zid, SUM(z.qty) AS zqty FROM prj_order x, prj_order_details y, prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '".$fetch->xid."' AND y.sp_name = '".$fetch->yid."' ");
     $fetch_u = mysqli_fetch_object($last_no);
     $c =  $fetch_u->zqty;
      $unit = $fetch_u->zqty;
        } else {
     $qty = mysqli_query($con,"SELECT *, id AS zid, SUM(raise_unit) AS untall FROM `main_prj_add` WHERE `project_id` = '$fetch->xid' AND `subprj_id` = '$fetch->yid' AND `status`='1'");
            if(mysqli_num_rows($qty) > 0)
                                                    {
              $fetch_u = mysqli_fetch_object($qty);
                 $c =  $fetch_u->untall;
                 $unit = $fetch_u->untall;
         }else{
                  $unit = 0;
                 }
             }
    
              $complete = mysqli_query($con, "SELECT SUM(accept) AS sum_accept FROM `main_accept` WHERE `p_id` ='$fetch->xid'AND`s_id` = '$fetch->yid' AND status='1'");
                if(mysqli_num_rows($complete) > 0)
                    {
                     $fetch_complete = mysqli_fetch_object($complete);
                 $d =  $fetch_complete->sum_accept;
                 $accept =  $fetch_complete->sum_accept;
                    } else{
                   $d = "0";
                   $accept =  0;
                  }


                  $query = mysqli_query($con, "SELECT x.*, x.id AS xid, y.*, x.raise_unit AS xraise_unit FROM `main_prj_details` x, `main_prj` y, main_accept z WHERE x.p_id = y.id AND x.unique_id = z.unique_id AND y.project = '$fetch->xid' AND y.sub_project = '$fetch->yid'");
                                               
                  if(mysqli_num_rows($query) > 0)
                                                        {
                $detail_query = mysqli_query($con, "SELECT x.*, x.id AS xid, y.*, x.raise_unit AS xraise_unit FROM `main_prj_details` x, `main_prj` y WHERE x.p_id = y.id AND y.project = '$fetch->xid' AND y.sub_project = '$fetch->yid'");
                $arr = array();
                $accept_arr = array();
                $review_arr = array();
                                                            
                    while($fetch_accept = mysqli_fetch_object($detail_query))
                                                            {
                   $accept_query = mysqli_query($con, "SELECT * FROM `main_accept` WHERE `unique_id` = '$fetch_accept->unique_id'AND status='1'");
                    $arr[] = $fetch_accept->xraise_unit;
                       if(mysqli_num_rows($accept_query) > 0){
                    while($accept_raise = mysqli_fetch_object($accept_query))
                                                                    {
                     //echo "SELECT * FROM `main_accept` WHERE `unique_id` = '$fetch_accept->unique_id'";
                      $accept_arr[] = $accept_raise->accept;
                       $review_arr[] = $accept_raise->review;
               }
               }
               }
                         if(empty($arr) && empty($accept_arr) && empty($review_arr)){
                             $e = 0;
                        }else{
                              $raise = array_sum($arr);
                             $accept = array_sum($accept_arr);
                            $review = array_sum($review_arr);
                            $e = $acpt_pnd = $raise - ($accept+$review);
                 }
             }
             else{
                 // $e = $unit;
                 // $e = $accept;
                 $e = $acpt_pnd = $unit - $accept;
             }
        



      if(($unit != '') && ($accept != '')){
          $f = $unit-($accept + $acpt_pnd);
              }
    


        $strt = mysqli_query($con, "SELECT x.*, y.* FROM main_prj x, main_prj_details y WHERE x.id = y.p_id AND x.project = '".$fetch->xid."' AND x.sub_project = '".$fetch->yid."' ORDER BY y.id ASC LIMIT 1");
        if(mysqli_num_rows($strt) > 0){
           $fetch_start = mysqli_fetch_object($strt);
          $g = $fetch_start->date;
           }




          $last = mysqli_query($con, "SELECT x.*, y.* FROM main_prj x, main_prj_details y WHERE x.id = y.p_id AND x.project = '".$fetch->xid."' AND x.sub_project = '".$fetch->yid."' ORDER BY y.id DESC LIMIT 1");

// Check if the query returned results
if (mysqli_num_rows($last) > 0) {
// Fetch the data from the result set
$fetch_last = mysqli_fetch_object($last);

// Query to fetch data from prj_valuation table
$time = mysqli_query($con, "SELECT * FROM `prj_valuation` WHERE `project_id`='".$fetch->xid."' AND `subprj_id` = '".$fetch->yid."' AND status='1'");

// Check if the second query returned results
if (mysqli_num_rows($time) > 0) {
// Fetch the data from the result set
$fetch_tyme = mysqli_fetch_object($time);
$time_period = $fetch_tyme->main_time;
$last_date = $fetch_last->date;

// Create a DateTime object and add the time period in years
$date = new DateTime($last_date);
$date->modify('+'.$time_period.' year');
$k = $date->format('Y-m-d');
} else {
// Query for an alternative time period from main_valuation_add table
$time_alt = mysqli_query($con, "SELECT * FROM main_valuation_add WHERE `project_id`='".$fetch->xid."' AND `subproject_id` = '".$fetch->yid."' AND status='1'");

// Check if the alternative query returned results
if (mysqli_num_rows($time_alt) > 0) {
    // Fetch the data from the result set
    $fetch_tyme = mysqli_fetch_object($time_alt);
    $time_period = $fetch_tyme->cmc_per;
    $last_date = $fetch_last->date;

    // Create a DateTime object and add the time period in years
    $date = new DateTime($last_date);
    $date->modify('+'.$time_period.' year');
    $k = $date->format('Y-m-d');
}
}
}
    
    
    //=pending with======
    // $history_fornid = 'benficary_acunt_id'; //= history table foran id
    // $histry_apvlid = 'aprvl_id'; //= history table
    // $histry_act_status = 'act_status'; //= history table
    // $histry_remrk = "remarks"; //history table 

    //= status
    // if($apvl_status == '0'){
    //   $stat = 'Request Raised';
    //   $color = 'color:Orange';
    // }else{
    //   $stat =  getstatus($con,$histrytable,$history_fornid,$id,$histry_remrk,$histry_act_status);
    //   $color = 'color:blue';
    // }
    $Data = array($i,$a,$b,$c,$d,$e,$f,$g,$k);
    fputcsv($file,$Data);

    $i++;
  }

  //=after loop close
  fclose($file);

  header("Content-Description: File Transfer");
  header("Content-Disposition: attachment; filename=" . $filename);
  header("Content-Type: application/csv");
  header("Content-Type: text/html");

  readfile($filename);
  unlink($filename);
  exit();

}


?>





