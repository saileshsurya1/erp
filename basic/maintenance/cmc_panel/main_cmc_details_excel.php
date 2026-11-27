<?php 
	require_once('../../auth.php'); 
	require_once('../../config.php');
	include_once('../../approvalmatrixfunction.php'); /// dynamic approval 
	$action = $_REQUEST['action'];
?>
<?php
//== beneficiary account list filter
if($action == "main_cmc_details"){
	$filename="main_cmc_details_list".date("Y-m-d").".csv";
	$file = fopen($filename,"w");



	$p_id = $_GET['p_id'];
    $s_id = $_GET['s_id']; 
    

   

//   echo "SELECT * FROM `resco_prjdetails` WHERE `prj_id` = '$p_id' AND `subprj_id` = '$sub_id' AND `status` ='1' AND `apvl_status`='1' $where_con ";
//   exit;
  $column_header = array("Sl.No.","Dist","Block","GP","Vill","Habitat","Unit","Comp Dt","Raised","Acpt","Pend","Status","Status With","Approval Date","O&M Start Date","Acpt","Testing");
  fputcsv($file,$column_header);

  $i = 1;
  $ab = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,z.*,z.id as zid FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '$p_id' AND y.sp_name = '$s_id' ORDER BY z.`id` ASC ");

     if(mysqli_num_rows($ab) > 0){
                $query = "SELECT x.*,x.id as xid,y.*,z.*,z.id as zid FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '$p_id' AND y.sp_name = '$s_id'  ORDER BY z.`id` ASC  "; 
               }else{
                 $query = "SELECT *,id as zid FROM `main_prj_add` WHERE `project_id` = '$p_id' AND `subprj_id` = '$s_id' ORDER BY `id` ASC ";
                }
                $result = mysqli_query($con , $query);

  while($fetch = $result->fetch_object()){
           
    
    
            $dist_name = mysqli_query($con,"SELECT * FROM `prj_district` WHERE id = '".$fetch->did."' AND status='1'");
            $f_dist_name = mysqli_fetch_object($dist_name);
            $a =  $f_dist_name->distname;
          



            $block_name = mysqli_query($con,"SELECT * FROM `prj_block` WHERE id = '".$fetch->bid."' AND status='1'");
            $f_block_name = mysqli_fetch_object($block_name);
              $b = $f_block_name->blockname;

            $gname = mysqli_query($con,"SELECT * FROM `prj_gpanchayat` WHERE id = '".$fetch->gid."'AND status='1'");
            $f_gp_name = mysqli_fetch_object($gname);
            $c = $f_gp_name->gpname;

            $vname = mysqli_query($con,"SELECT * FROM `prj_village` WHERE id = '".$fetch->vid."'AND status='1'");
            $f_v_name = mysqli_fetch_object($vname);
            $d = $f_v_name->villagename;

            $e = $fetch->habitatname;

            $f =    $fetch->qty;


            $comp_date = mysqli_query($con,"SELECT * FROM `main_accept` WHERE  `p_id` = '$p_id' AND`s_id` = '$s_id' AND `habitat` = '$fetch->habitatname' ORDER BY `id` DESC LIMIT 1");
                        if(mysqli_num_rows($comp_date) > 0)
                        {
                            $fetch_date = mysqli_fetch_object($comp_date);
                            // if($fetch_date->accept )
                            // {
                                $g = $fetch_date->raise_date;
                            // }
                        }



                        if(mysqli_num_rows($ab) > 0)
                        {
                          // echo"SELECT x.*,x.id as xid,sum(raise_unit) as sum_raise_unit,y.* FROM `main_prj_details` x, `main_prj` y WHERE x.p_id = y.id AND y.project = '$p_id' AND y.sub_project = '$s_id' AND x.habitat = '$fetch->habitatname' GROUP BY x.habitat";
                        $raise = mysqli_query($con,"SELECT x.*,x.id as xid,sum(raise_unit) as sum_raise_unit,y.* FROM `main_prj_details` x, `main_prj` y WHERE x.p_id = y.id AND y.project = '$p_id' AND y.sub_project = '$s_id' AND x.habitat = '$fetch->habitatname' GROUP BY x.habitat");
                        if (mysqli_num_rows($raise)>0) {
                          $fetch_raise = mysqli_fetch_object($raise);
                          $h = $fetch_raise->sum_raise_unit;
                          $raise_unit = $fetch_raise->sum_raise_unit;
                        }
                        else{
                          $raise_unit = 0;
                          $h = "No Raised Units";
                        }
                       }
                        else{
                          $h = $fetch->raise_unit;
                          $raise_unit = $fetch->raise_unit;
                        }
                

                        $accept = mysqli_query($con,"SELECT sum(accept) as sum_accept,sum(review) as sum_review FROM `main_accept` WHERE  `p_id` = '$p_id' AND`s_id` = '$s_id' AND `habitat` = '$fetch->habitatname'AND status='1' GROUP BY habitat");
                        if(mysqli_num_rows($accept) > 0){
                             $fetch_accept = mysqli_fetch_object($accept);
                            $j = $fetch_accept->sum_accept;
                            $sum_accept = $fetch_accept->sum_accept;
                            $sum_review = $fetch_accept->sum_review;
                        }
                        else{
                          $j = "0";
                          $sum_accept = 0;
                          $sum_review = 0;
                        }

                        $pend = $raise_unit - $sum_accept ;
                        if($pend != '')
                        {
                          $k = $pend;
                        }
                        else
                        {
                          $k = "0";
                        }
                        


                        // if(isset($fetch->first_stage_approve)){
                        //     if($fetch->first_stage_approve == '1'){
                        //        $l = "Approved";
                        //      }
                        //        if($fetch->first_stage_approve == '2'){
                        //        $l = "Recheck";
                        //      }
                        //      if($fetch->first_stage_approve == '0'){
                        //        $l = "Pending";
                        //      }
                        //      if($fetch->first_stage_approve == '3'){
                        //        $l = "Rejected";
                        //      }
                        //  }
                        //  else{
                        //          $l ="Approved";
                        //      }


                        if($fetch->approve_status == "0"){
                          $l =  "Raised";
                      }else{
                         $getsts =  getstatus($con, "main_cmc_approval","prjm_id", $fetch->id ,"remarks","status");
                         if($fetch->approve_status == "2"){
                          $l =  $getsts;
                         }
                         if($fetch->approve_status == "6"){
                          $l =  $getsts;
                         }
                         if($fetch->approve_status == "1"){
                          $l = $getsts;
                         }
                      }



                        
                                   //echo "SELECT * from main_cmc_approval where prjm_id ='$fetch->id'";  
                                    $resultapp = mysqli_query($con,"SELECT * from main_cmc_approval where prjm_id ='$fetch->id' ORDER BY id DESC");
                                      
                                      if (mysqli_num_rows($resultapp)>0) {
                                        $ftchappv = mysqli_fetch_object($resultapp);
                                        
                                      
                                         $action_by = $ftchappv->approve_by;
                                         $stage_no = $fetch->stage_no;
                                         $status_app = $fetch->approve_status;
                                         $approve_date = $ftchappv->approve_date;
                                         
                                      
                                      
                                      
                                        $id = $ftchappv->prjm_id;
                                      
                                           
                                           $url = "maintenance/cmc_panel/main_prj.php";
                                           $menuid = getMenuById($con , $url) ;
                                           $create_by = $fetch->create_by;
                                                     
                                         
                                           if($create_by == 0){
                                             $created_by = "";
                                           }else{
                                             $created_by = $create_by;
                                           }
                                         
                                          $dept_id = getdeptid($con , $created_by);
                                          //$request_amount = "";
                                      
                                          if($status_app=='0' || $status_app=='2'){
                                            //echo $dept_id;
                                           $approval_emp = getapprover($con, $menuid,$stage_no,$status_app,$p_id,$s_id,$dept_id,"",$created_by);
                                           $emp_array = explode(',', $approval_emp);
                                           
                                        //    print_r($emp_array);
                                      
                                    //        $count_emp = count($emp_array);
        
                                            $Pending_name="";
                                           foreach ($emp_array as $count_emp) {
        
                                            $emp_id = $count_emp;
                                            $sql  = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = $emp_id");
                                            //"SELECT fullname FROM mstr_emp WHERE id = $emp_id"; 
                                            $sqlfetch =  mysqli_fetch_object($sql);
                                      
                                            $Pending_name .= $sqlfetch->fullname;
                                          }
                                      
                                    //        for($j = 0; $j<$count_emp; $j++){
                                    //         $emp_id = $emp_array[$j];
                                            
                                    //         $sql  = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = $emp_id");
                                      
                                    //         $sqlfetch =  mysqli_fetch_object($sql);
                                      
                                    //         $Pending_name .= $sqlfetch->fullname;
                                    //     }
                                        
                                    }else{
                                        
                                            $sql1  = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = $action_by");
                                            
                                            $sqlfetch1 =  mysqli_fetch_object($sql1);
                                            
                                             $Approve_name = $sqlfetch1->fullname;
                                            
                                        }
                                        
                                        
                                        
                                           if($ftchappv->status == 0 || $ftchappv->status == 2){
                                            $sts = "Pending with ".$Pending_name;
                                           }
                                           else if($ftchappv->status == 1){
                                            
                                            $sts = "Approved by ".$Approve_name;
                                           }else if($ftchappv->status == 6){
                                            $sts = "Rejected by ".$Approve_name;
                                           }
                                      $q = $sts;
                                      
                                      }
                                     
                        
        
                        $r = $approve_date;  



                             $comp_dat = mysqli_query($con,"SELECT * FROM `main_accept` WHERE  `p_id` = '$p_id' AND`s_id` = '$s_id' AND `habitat` = '$fetch->habitatname' ORDER BY `id` DESC LIMIT 1");
                             

                             
                             if(mysqli_num_rows($comp_dat) > 0)
                             {
                                 $fetch_date = mysqli_fetch_object($comp_dat);
                                 if($fetch_date->omdate!='0000-00-00')
                                 {
                                     $m = $fetch_date->omdate;
                                 }
                                  elseif($fetch_date->omdate=='0000-00-00'){
                                    $m ="O&M Not Start Yet";
                                 }
                             }



                            if(mysqli_num_rows($ab) > 0){ 
                               $n = "Accept";
                             } elseif ($fetch->approve_status == 1 || $fetch->first_stage_approve == 1) {
                               $n = "Accept";
                             }else{
                                $n = "";
 
                             }
                             
                             
                             
                             $test_query = mysqli_query($con,"SELECT * FROM `main_test` WHERE `project_id` = '$p_id' AND `subp_id` = '$s_id' AND `habitat` = '$fetch->habitatname'AND status='1'");
                          
                             $backwash_query = mysqli_query($con,"SELECT * FROM `main_backwash` WHERE `project_id` = '$p_id' AND `subp_id` = '$s_id' AND `habitat` = '$fetch->habitatname'AND status='1'");
                               if(mysqli_num_rows($comp_date) > 0)
                               {
                                  if(mysqli_num_rows($test_query)>0 || mysqli_num_rows($backwash_query) >0) {$z = "Re-assign";} else{ $z =  "Assign";} ;
                            $o = $z;
                             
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
    $Data = array($i,$a,$b,$c,$d,$e,$f,$g,$h,$j,$k,$l,$q,$r,$m,$n,$o);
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





