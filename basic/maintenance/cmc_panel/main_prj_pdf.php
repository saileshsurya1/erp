<?php 
require_once("../../config.php"); 
require_once("../../mpdf/mpdf/mpdf.php"); 
include_once('../../approvalmatrixfunction.php'); /// dynamic approval 
//print_r($_GET); exit;

$action = $_REQUEST['action'];
//== beneficiary account list filter
if($action == "cmc_project_details"){
  //print_r($_POST); exit;

  $where_con = '';
  //===
  // $maintable = "fin_beneficiary_accuntdtls";
  // $histrytable = "fin_beneficiary_accunt_apvl";
  // $mainstatus = "apvl_status"; //= main table
  // $mainstage = "stage_no"; //= main table
  // $maincreated_by = "created_by";
  //===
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
          <h3><center>CMC Project List</center></h3>
        </td>
      </tr>
    </table>
    <table class="mb-1">
      <tr class="success border_round border-bottom-2">
        <th>SlNO</th>
        <th>Project</th>
        <th>Sub-Project</th>
        <th>Unit-Total</th>
        <th>Accepted</th>
        <th>Accept Pending</th>
        <th id="rp" data-toggle="tooltip" title="Pending To Raise">Pending</th> 
        <th>Start Date</th>
        <th>Complete Date</th>
      </tr>
      <?php
      $j = 0;
     
     
     
      $result = mysqli_query($con, "SELECT x.*, x.id AS xid, y.*, y.id AS yid FROM prj_project x, prj_subproject y WHERE x.id = y.pid AND x.ptype = 'EPC' AND x.status='1' AND y.status ='1' $wherecon ORDER BY x.`id` ASC");
      if($result->num_rows > 0){
        while($fetch = $result->fetch_object()){
        	$j++;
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


                 
          ?>
          <tr>
            <td><?php echo $j;?></td>
            <td><?php echo $a;?></td>
            <td><?php echo $b;?></td>
            <td><?php echo $c;?></td>
            <td><?php echo $d;?></td>
            <td><?php echo $e;?></td>
            <td><?php echo $f;?></td>
            <td><?php echo $g;?></td>
            <td><?php echo $k;?></td>
          </tr>
          <?php
        }
      }else{
        echo'<tr><td colspan="9" class="text_center">No Record Found</td></tr>';
      }
      ?>
    </table>
    
  </div>
  <?php
  $content = ob_get_contents();
  ob_end_clean();
  $mpdf->WriteHTML($content);

  //save the file put which location you need folder/filname
  $mpdf->Output("CMC_Project_List_Details".date("Y-m-d").".pdf", 'D');

  //out put in browser below output function
  //$mpdf->Output();
  exit;
}

?>


