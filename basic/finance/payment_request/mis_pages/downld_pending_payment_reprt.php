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
            function getMenuById($con,$menuurl){//get menu id from url
  $getmenuid = mysqli_query($con, "SELECT * FROM `master_menu` WHERE menu_link LIKE '".$menuurl."'");
  $getmenid = mysqli_fetch_object($getmenuid);
  $menuid = $getmenid->id;
  return $menuid;

}      
                $whrcon=""; 
                                  if ($_GET['reqno']) {
                                    $req_number = $_GET['reqno'];
                                    $whrcon .=" AND x.pr_num LIKE '%".$req_number."%' ";
                                  }
                                  if ($_GET['partynm']) {
                                    $party_name = $_GET['partynm'];
                                    $whrcon .=" AND x.party_name='".$party_name."' ";
                                  }
                                  if ($_GET['prjctnm']) {
                                    $prjctnm = $_GET['prjctnm'];
                                    $whrcon .=" AND x.sub_prj='".$prjctnm."' ";
                                  }
                                  if ($_GET['prjctnm']) {
                                  $prjctnm = $_GET['prjctnm'];
                                  $whrcon .=" AND y.prjctnm='".$prjctnm."' ";
                                  }
                                  if ($_GET['from_date'] && $_GET['to_date']) {
                                    $date1 = date("Y-m-d", strtotime($_GET['from_date']));
                                    $date2 = date("Y-m-d", strtotime($_GET['to_date']));
                                    $whrcon .="  AND DATE(x.`payreq_dt`) BETWEEN '$date1' AND '$date2' ";
                                  }
                                  if ($_GET['hiddt']) {
                                    $hiddt = $_GET['hiddt'];
                                  }else{
                                    $hiddt = " ";
                                  }
                                  $paystat = "(x.`payreq_status`='0' OR x.`payreq_status`='2')";
                                  $url = 'finance/payapproval_supplier.php';
                                  $menuid = getMenuById($con,$url);
                                  $sql = "select s.`id` as mainparentid,s.`menu_id` as menuid,m.`id` as detailstableid,m.stage_no as stage_no,d.`id` as employeetableid,d.emp_id as employeeid from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '".$menuid."' AND d.emp_id = '43'";
                                  $res = mysqli_query($con, $sql);
                                  $stage_details = mysqli_fetch_object($res);
                                  $stage_no = $stage_details->stage_no;
                                  if($stage_no != 0){
                                    $sql2 = "SELECT x.*,y.`prjctnm` FROM `fin_all_pay_request` x JOIN `fin_payment_request_supplier` y ON y.`payreq_id`=x.`pay_request_id`WHERE $paystat AND x.`request_for`='Supplier'  AND x.`nxt_aprvl_stage`= ".$stage_no." ORDER BY x.`id` Desc";
                                  }else{
                                    if($_GET['hiddt']!=''){
                                      $sql2 = "SELECT x.*,y.`prjctnm` FROM `fin_all_pay_request` x JOIN `fin_payment_request_supplier` y ON y.`payreq_id`=x.`pay_request_id` WHERE $paystat AND x.`request_for`='Supplier'  AND x.`nxt_aprvl_stage`= x.`total_aprv_stage` ".$whrcon." ORDER BY x.`id` Desc";
                                    }else{
                                      $sql2 = "SELECT x.*,y.`payreq_id`,y.`prjctnm` FROM `fin_all_pay_request` x JOIN `fin_payment_request_supplier` y ON y.`payreq_id`=x.`pay_request_id` WHERE $paystat AND x.`request_for`='Supplier' AND x.`nxt_aprvl_stage`= x.`total_aprv_stage` ORDER BY x.`id` Desc";
                                    }
                                  }
                                  
                                  $res2 = mysqli_query($con, $sql2);
                                  if (mysqli_num_rows($res2) > 0 && mysqli_num_rows($res) > 0) {
                                    $i = 1;
                                while ($row = mysqli_fetch_object($res2)) { ?>
                                <tr>
                                  <td style="vertical-align: middle;"><?php echo $i; ?></td>
                                  <td style="vertical-align: middle;">
                                    <?php 
                                      if ($row->is_multiple_prnum == 0) {
                                        echo $row->pr_num;
                                      }
                                      else {
                                        $prnums = explode('#', $row->pr_num);
                                        foreach ($prnums as $key => $value) {
                                          echo $value;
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
                                      $partynm = $row->party_name;
                                      if ($row->request_for == "Supplier") {
                                        $getsuplr = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `id`='$partynm'");
                                        $suplrnm = mysqli_fetch_object($getsuplr);
                                        echo $suplrnm->supplier_name;
                                      }
                                    ?>
                                  </td>
                                  <td style="vertical-align: middle;">
                                    <?php 
                                      $projectdtls = mysqli_query($con, "SELECT * FROM `fin_payment_request_supplier` WHERE `payreq_id`='".$row->pay_request_id."'");
                                      $project = mysqli_fetch_object($projectdtls);
                                      $projectid =  $project->prjctnm;
                                      $projectdetails = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `id`='".$projectid."'");
                                      $projectnam = mysqli_fetch_object($projectdetails);
                                      echo $projectnam->pname;
                                    ?>
                                  </td>
                                  <td style="vertical-align: middle;">Not availabale</td>
                                  <?php 
                                    $rqstid = $row->pay_request_id;
                                    $msgqr = mysqli_query($con, "SELECT id FROM `fin_payreq_aprvl_msg` WHERE `payreqid`='$rqstid'");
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
                                  <td style="vertical-align: middle;">
                                    <?php 
                                      $getapprvdt = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_payreq_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`payreqid`='$rqstid' AND  x.`id`='".$apprvidss[1]."'");
                                        $getmsg = mysqli_fetch_object($getapprvdt);
                                        $secdt = $getmsg->created_on;
                                       echo $newdate = date('Y-m-d', strtotime($secdt));
                                        ?>
                                  </td>
                                  <td><?php echo $getmsg->fullname; ?></td>
                                  <td style="vertical-align: middle;">
                                    <?php 
                                     $newfdate = date('Y-m-d', strtotime($firstdt));
                                     $newsdate = date('Y-m-d', strtotime($secdt));
                                     $days = (strtotime($newsdate) - strtotime($newfdate)) / (60 * 60 * 24);
                                    print $days;
                                    ?>
                                  </td>
                                  <td style="vertical-align: middle;">
                                    <?php 
                                      $getapprvdt = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_payreq_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`payreqid`='$rqstid' AND  x.`id`='".$apprvidss[2]."'");
                                        $getmsg = mysqli_fetch_object($getapprvdt);
                                        $thirddt = $getmsg->created_on;
                                       echo $newdate = date('Y-m-d', strtotime($thirddt));
                                        ?>
                                  </td>
                                  <td><?php echo $getmsg->fullname; ?></td>
                                  <td style="vertical-align: middle;">
                                    <?php 
                                      $newsdate = date('Y-m-d', strtotime($secdt));
                                      $newtdate = date('Y-m-d', strtotime($thirddt));
                                      $days = (strtotime($newtdate) - strtotime($newsdate)) / (60 * 60 * 24);
                                      print $days;
                                    ?>
                                  </td>
                                  <td style="vertical-align: middle;">
                                    NA
                                  </td>
                                  <td style="vertical-align: middle;">
                                    NA
                                  </td>
                                  <td style="vertical-align: middle;">
                                    NA
                                  </td>
                                  <td style="vertical-align: middle;">
                                    NA
                                  </td>
                                  <td style="vertical-align: middle;">
                                    NA
                                  </td>
                                  <td style="vertical-align: middle;">
                                    NA
                                  </td>
                                  <td style="vertical-align: middle;">NA</td>
                                  <td style="vertical-align: middle;">
                                    <?php 
                                      $newtdate = date('Y-m-d', strtotime($thirddt));
                                      $todatdt = date("Y-m-d");
                                      $days = (strtotime($todatdt) - strtotime($newtdate)) / (60 * 60 * 24);
                                      print $days;
                                    ?>
                                  </td>
                                  <td style="vertical-align: middle;">Pending</td>
                                  <td style="vertical-align: middle;">&#x20B9; <?php echo $row->payreq_amt; ?></td>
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