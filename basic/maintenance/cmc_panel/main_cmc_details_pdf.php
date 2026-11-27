<?php 
require_once("../../config.php"); 
require_once("../../mpdf/mpdf/mpdf.php"); 
include_once('../../approvalmatrixfunction.php'); /// dynamic approval 
//print_r($_GET); exit;

$action = $_REQUEST['action'];

if($action == "main_cmc_details"){
  //print_r($_POST); exit;

  $p_id = $_REQUEST['p_id'];
  $s_id = $_REQUEST['s_id'];

  


  
  
  
  

  //print_r($arr_mainid);
  $mpdf = $mpdf = new mPDF('c',    // mode - default ''
     '',    // format - A4, for example, default ''
     0,     // font size - default 0
     '',    // default font family
     15,    // margin_left
     15,    // margin right
     16,    // margin top
     16,    // margin bottom
     9,     // margin header
     9,     // margin footer
     'P');  // L - landscape, P - portrait

    $mpdf->setFooter('{PAGENO}');    
     ob_start();  
  ?>
  <style>
    *{
      margin: 0 !important;
      box-sizing: border-box;
      font-family: sans-serif;
    }
    table {
      font-size: 10px !important;
      font-family: sans-serif;
      vertical-align: top;
      border-collapse: collapse;
      text-align: left;
      width: 100%;
      border: 1px solid #000;
    }
    .bor-0{
      border: unset !important;
    }
    th ,td{
      border: 1px solid #000 ;
      text-align: left;
      padding: 5px;
    }
    .wid-50{width: 50%;}
    .text_center{text-align: center;}
    .border-bottom-2 {
      border-bottom: 1px solid #cbcbcb !important;
    }
    .bg-gray{
      background-color: #ccc !important;
    }
    .mb-1 {
      margin-bottom: 0.25rem!important;
    }
    .border-bottom-0 {
      border-bottom: 0!important;
    }
  </style> 
  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
    <table class="mb-1">
      <tr class="success border_round border-bottom-2">
        <td class="bor-0 wid-50">
          <h3><center>CMC DETAILS List</center></h3>
        </td>
      </tr>
    </table>
    <table class="mb-1">
      <tr class="success border_round border-bottom-2">
        <th width="5%">Sl No.</th>
        <th>Dist</th>
        <th>Block</th>
        <th data-toggle="tooltip" title="Gram Panchayat">GP</th>
        <th data-toggle="tooltip" title="Village">Vill</th>
        <th >Habitat</th> 
        <th data-toggle="tooltip" title="Total Unit">Unit</th>
        <th data-toggle="tooltip" title="Last date of handover">Comp Dt</th>
        <th data-toggle="tooltip" title="Total no.of handover raised includireviews">Raised</th>
        <th data-toggle="tooltip" title="Total no.of handover accepted">Acpt</th>
        <th data-toggle="tooltip" title="Total no.of handover pending">Pend</th>
        <th>Status</th>
        <th data-toggle="tooltip" title="Operation & Maintenance Start Date">O&M Start Date</th>
        <th>Acpt</th>
        <th>Testing</th>
      </tr>
     
     
     <?php
    
     
     
     
      $ab = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,z.*,z.id as zid FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '$p_id' AND y.sp_name = '$s_id' ORDER BY z.`id` ASC ");

     if(mysqli_num_rows($ab) > 0){
                $result = "SELECT x.*,x.id as xid,y.*,z.*,z.id as zid FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '$p_id' AND y.sp_name = '$s_id'  ORDER BY z.`id` ASC  "; 
               }else{
                 $result = "SELECT *,id as zid FROM `main_prj_add` WHERE `project_id` = '$p_id' AND `subprj_id` = '$s_id' ORDER BY `id` ASC ";
                }

   
    $statement = mysqli_query($con, $result);
    
    $total_data = mysqli_num_rows($statement);

    if($total_data > 0){
        $i= 1;
        
        while($fetch = $statement->fetch_object()){
            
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
                        


                        if(isset($fetch->first_stage_approve)){
                            if($fetch->first_stage_approve == '1'){
                               $l = "Approved";
                             }
                               if($fetch->first_stage_approve == '2'){
                               $l = "Recheck";
                             }
                             if($fetch->first_stage_approve == '0'){
                               $l = "Pending";
                             }
                             if($fetch->first_stage_approve == '3'){
                               $l = "Rejected";
                             }
                         }
                         else{
                                 $l ="Approved";
                             }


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
                             } elseif ($fetch->first_stage_approve == 1) {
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


                               


                              
                        
    
                    
        
          
          //=pending with======
          // $history_fornid = 'benficary_acunt_id'; //= history table foran id
          // $histry_apvlid = 'aprvl_id'; //= history table
          // $histry_act_status = 'act_status'; //= history table
          // $histry_remrk = "remarks"; //history table 

          //= status
          // if($apvl_status == '0'){
          //     $stat = 'Request Raised';
          //     $color = 'color:Orange';
          // }else{
          //     $stat =  getstatus($con,$histrytable,$history_fornid,$id,$histry_remrk,$histry_act_status);
          //     $color = 'color:blue';
          // }
          ?>
          <tr>
                    <td><?php echo $i ?></td>
                    <td><?php echo $a ?></td>
                    <td><?php echo $b ?></td>
                    <td><?php echo $c ?></td>
                    <td><?php echo $d ?></td>
                    <td><?php echo $e ?></td>
                    <td><?php echo $f ?></td>
                    <td><?php echo $g ?></td>
                    <td><?php echo $h ?></td>
                    <td><?php echo $j ?></td>
                    <td><?php echo $k ?></td>
                    <td><?php echo $l ?></td>
                    <td><?php echo $q ?></td>
                    <td><?php echo $r ?></td>
                    <td><?php echo $m ?></td>
                    <td><?php echo $n ?></td>
                    <td><?php echo $o ?></td>
                </tr>;
          <?php
          $i++;
        }
      }else{
        echo'<tr><td colspan="15" class="text_center">No Record Found</td></tr>';
      }
      ?>
    </table>
    
  </div>
  <?php
  $content = ob_get_contents();
  ob_end_clean();
  $mpdf->WriteHTML($content);

  //save the file put which location you need folder/filname
  $mpdf->Output("CMC_DETAILS_LIST".date("Y-m-d").".pdf", 'D');

  //out put in browser below output function
  //$mpdf->Output();
  exit;
}

?>


