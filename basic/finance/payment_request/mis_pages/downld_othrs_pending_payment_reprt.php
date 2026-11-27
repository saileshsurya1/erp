<?php 
 error_reporting(0);
 require_once('../../../auth.php');
 require_once('../../../config.php');
 require_once("../../../tender/mpdf/mpdf.php");
 ?>
<?php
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
 
 // Define the Header/Footer before writing anything so they appear on the first page
$mpdf->SetHTMLHeader('
<div style="text-align: center; font-weight: bold;">
    Pending Payment Report
</div>');
// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}');    
 ob_start();       
?>
<html lang="en">
    <head>
</head>
<!-- <body onload="window.print();"> -->
    <body>
    <div class="panel-body">
         <div class="table-responsive">
         <table class="table table-striped table-bordered" id="tm_table">
                    <thead>
                        <tr> 
                        <th>#</th>
                        <th>Request Number</th>
                        <th>Request By</th>
                        <th>Request Date</th>
                        <th>Request Amount</th>
                        <th>Amount Type</th>
                        <th>Party Name</th>
                        <th>Project</th>
                        <th>Sub Project</th>
                        <th>STG-1 APV DATE</th>
                        <th>Approver</th>
                        <th>Delay</th>
                        <th>STG-2 APV DATE</th>
                        <th>Approver</th>
                        <th>Delay</th>
                        <th>STG-3 APV DATE</th>
                        <th>Approver</th>
                        <th>Delay</th>
                        <th>STG-4 APV DATE</th>
                        <th>Approver</th>
                        <th>Delay</th>
                        <th>STG-5 APV DATE</th>
                        <th>Approver</th>
                        <th>Delay</th>
                        <th>Final Stage APV DATE</th>
                        <th>Delay</th>
                        <th>Payment Status</th>
                        <th>Final APV AMT</th>
                      </tr> 
                    </thead>
                    <tbody>
            <?php     
            
                $whrconothr=""; 
                                  if ($_GET['req_number']) {
                                    $req_number = $_GET['req_number'];
                                    $whrconothr .=" AND x.pr_num LIKE '%".$req_number."%' ";
                                  }
                                  if ($_GET['party_name']) {
                                    $party_name = $_GET['party_name'];
                                    $whrconothr .=" AND x.party_name='".$party_name."' ";
                                  }
                                  if ($_GET['prjctnm']) {
                                  $prjctnm = $_GET['prjctnm'];
                                  $whrcon .=" AND z.prjid='".$prjctnm."' ";
                                  }
                                  if ($_GET['from_date'] && $_GET['to_date']) {
                                    $date1 = date("Y-m-d", strtotime($_GET['from_date']));
                                    $date2 = date("Y-m-d", strtotime($_GET['to_date']));
                                    $whrconothr .="  AND DATE(x.`payreq_dt`) BETWEEN '$date1' AND '$date2' ";
                                  }
                                  if ($_GET['hiddt']) {
                                    $hiddt = $_GET['hiddt'];
                                  }else{
                                    $hiddt = " ";
                                  }

                              $paystat = "(x.`payreq_status`!='4' AND x.`payreq_status`!='5' AND x.`payreq_status`!='6')";
                              if($_GET['hiddt']!=''){
                              $sql2 = "SELECT x.*,y.`empnm`,z.`payreq_id`,z.`prjid` FROM `fin_all_pay_request` x, `fin_payaprv_emp_others` y, `fin_payment_request_others` z WHERE $paystat AND x.`request_for`='Others' AND z.`payreq_id`=x.`pay_request_id` AND x.`amt_range_id`=y.`amtid` AND x.`nxt_aprvl_stage`=y.`stage` AND y.`empnm`='43' ".$whrcon." ORDER BY x.`id` ASC";

                            }else{
                              $sql2 = "SELECT x.*,y.`empnm`,z.`payreq_id`,z.`prjid` FROM `fin_all_pay_request` x, `fin_payaprv_emp_others` y, `fin_payment_request_others` z WHERE $paystat AND x.`request_for`='Others' AND z.`payreq_id`=x.`pay_request_id` AND x.`amt_range_id`=y.`amtid` AND x.`nxt_aprvl_stage`=y.`stage` AND y.`empnm`='43' ORDER BY x.`id` ASC";
                            }
                              $res = mysqli_query($con, $sql2);
                              if (mysqli_num_rows($res) > 0) {
                                    $i = 1;
                                while ($row = mysqli_fetch_object($res)) { ?>
                                  <tr class="bg-org">
          <td style="vertical-align: middle;"><?php echo $i; ?></td>
          <td style="vertical-align: middle;">
            <?php 
              if ($row->is_multiple_prnum == 0) {
                echo $row->pr_num;
              }
              else {
                $prnums = explode('#', $row->pr_num);
                foreach ($prnums as $key => $value) {
                  echo "<li>".$value."</li>";
                }
              }
            ?>
          </td>
          <td style="vertical-align: middle;">
            <?php 
              $rbid = $row->payreq_by_id;
              $empqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$rbid'"); 
              $empnm = mysqli_fetch_object($empqr);
              echo $empnm->fullname;
            ?>
          </td>
          <td style="vertical-align: middle;"><?php echo $row->payreq_dt; ?></td>
          <td style="vertical-align: middle;">&#x20B9; <?php echo $row->payreq_amt; ?></td>
          <td style="vertical-align: middle;"><?php echo $row->amt_type; ?></td>
          <td style="vertical-align: middle;">
            <?php 
              $othertype = mysqli_query($con, "SELECT * FROM `fin_payment_request_others` WHERE `payreq_id`='$row->pay_request_id'");
                $fthothr = mysqli_fetch_object($othertype);
                if ($fthothr->prtclr != 0) {
                  $sql = mysqli_query($con,"SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='".$fthothr->othrhead."'");
                  $otherres = mysqli_fetch_object($sql);
                  $lnkwith=$otherres->lnkwith;
                  $col_nm=$otherres->col_nm;
                  $prclrid = $fthothr->prtclr;
                  $gtprtclr = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='".$prclrid."'");
                  $fthprtclr = mysqli_fetch_object($gtprtclr);
                 $cre_to = $fthprtclr->$col_nm;
                }else{
                  $cre_to = "Not Available";
                }
                echo $cre_to;
            ?>
          </td>
          <td style="vertical-align: middle;">
            <?php
            if ($row->is_multiple_prnum == 0) {
                echo $row->sub_prj;
              }
              else {
                $sbprjs = explode('#', $row->sub_prj);
                foreach ($sbprjs as $key => $value) {
                  echo "<li>".$value."</li>";
                }
              }
            ?>
          </td>
          <td style="vertical-align: middle;">
            <?php
              if ($row->is_multiple_prnum == 0) {
                echo $row->bms;
              }
              else {
                $bmss = explode('#', $row->bms);
                foreach ($bmss as $key => $value) {
                  echo "<li>".$value."</li>";
                }
              }
            ?>
          </td>
          <?php 
          $rqstid = $row->pay_request_id;
          $msgqr = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_payreq_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`payreqid`='$rqstid'");
          $apprvidss = array();
          while ($approvaldet=mysqli_fetch_array($msgqr)){
          $apprvidss[] = $approvaldet['id'];
          }
          ?>
          <td style="vertical-align: middle;">
            <?php 
            $getapprvdt = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_payreq_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`payreqid`='$rqstid' AND  x.`id`='".$apprvidss[0]."'");
            $getmsg = mysqli_fetch_object($getapprvdt);
            $firstdt = $getmsg->created_on;
            echo $newdate = date('Y-m-d', strtotime($firstdt));
            ?>
          </td>
          <td><?php echo $getmsg->fullname; ?></td>
          <td style="vertical-align: middle;">
          <?php 
          $newfdate = date('Y-m-d', strtotime($firstdt));
          $newsdate = date('Y-m-d', strtotime($row->payreq_dt));
          $days = (strtotime($newfdate) - strtotime($newsdate)) / (60 * 60 * 24);
          print $days;
          ?>
          </td>
          <td style="vertical-align: middle;">NA</td>
          <td style="vertical-align: middle;">NA</td>
          <td style="vertical-align: middle;">NA</td>
          <td style="vertical-align: middle;">NA</td>
          <td style="vertical-align: middle;">NA</td>
          <td style="vertical-align: middle;">NA</td>
          <td style="vertical-align: middle;">NA</td>
          <td style="vertical-align: middle;">NA</td>
          <td style="vertical-align: middle;">NA</td>
          <td style="vertical-align: middle;">NA</td>
          <td style="vertical-align: middle;">NA</td>
          <td style="vertical-align: middle;">NA</td>
          <td style="vertical-align: middle;">NA</td>
          <td style="vertical-align: middle;">
          <?php 
          $newtdate = date('Y-m-d', strtotime($firstdt));
          $todatdt = date("Y-m-d");
          $days = (strtotime($todatdt) - strtotime($newtdate)) / (60 * 60 * 24);
          print $days;
          ?>
          </td>
          <td style="vertical-align: middle;">Pending
          </td>
          <td style="vertical-align: middle;">&#x20B9; <?php echo $row->payreq_amt; ?>
          </td>
        </tr>     

            <?php $i++; } } ?>
           
                </tbody>
        </table>
     </div>
 </div>
 </body>

</html>
<?php
$content = ob_get_contents();
ob_end_clean();

//call watermark content aand image
$mpdf->SetWatermarkText('Surya International');
$mpdf->showWatermarkText = true;
$mpdf->watermarkTextAlpha = 0.1;
$mpdf->WriteHTML($content);



//save the file put which location you need folder/filname
$mpdf->Output("Payment_report_live".date("Y-m-d").".pdf", 'D');

//out put in browser below output function
$mpdf->Output();


?>