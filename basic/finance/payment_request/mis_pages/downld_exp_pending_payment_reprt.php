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
              <th>Delay</th>
              <th>STG-2 APV DATE</th>
              <th>Delay</th>
              <th>STG-3 APV DATE</th>
              <th>Delay</th>
              <th>STG-4 APV DATE</th>
              <th>Delay</th>
              <th>STG-5 APV DATE</th>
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
            $whrcon .=" AND x.req_no LIKE '%".$req_number."%' ";
            }
            if ($_GET['prjctnm']) {
            $prjctnm = $_GET['prjctnm'];
            $whrcon .=" AND x.project_id='".$prjctnm."' ";
            }
            if ($_GET['from_date'] && $_GET['to_date']) {
            $date1 = date("Y-m-d", strtotime($_GET['from_date']));
            $date2 = date("Y-m-d", strtotime($_GET['to_date']));
            $whrcon .=" AND DATE(x.`req_time`) BETWEEN '$date1' AND '$date2' ";
            }
            if ($_GET['hiddt']) {
            $hiddt = $_GET['hiddt'];
            }else{
            $hiddt = " ";
            }

          if($_GET['hiddt']!=''){
            $sql2 = "SELECT x.* FROM `exp_payment_request` x,`exp_pyrq_payaprv_emp` z WHERE (x.`is_approve_show`!='4' AND x.`is_approve_show`!='5' AND x.`is_approve_show`!='6') AND z.`pyrq_amtid`=x.`amt_range_id` AND x.`nxt_aprvl_stage`=z.`pyrq_stage` AND z.`pyrq_empnm`='43' ".$whrcon." ORDER BY x.`id` DESC";
          }else{
            $sql2 = "SELECT x.* FROM `exp_payment_request` x,`exp_pyrq_payaprv_emp` z WHERE (x.`is_approve_show`!='4' AND x.`is_approve_show`!='5' AND x.`is_approve_show`!='6') AND z.`pyrq_amtid`=x.`amt_range_id` AND x.`nxt_aprvl_stage`=z.`pyrq_stage` AND z.`pyrq_empnm`='43' ORDER BY x.`id` DESC";
          }
          $res = mysqli_query($con, $sql2);
          if (mysqli_num_rows($res) > 0) {
          $i = 1;
          while ($row = mysqli_fetch_object($res)) { ?>
          <tr class="bg-org">
          <td style="vertical-align: middle;"><?php echo $i; ?></td>
          <td style="vertical-align: middle;">
            <?php 
            echo $row->req_no;
            ?>
          </td>
          <td style="vertical-align: middle;">
            <?php 
            $req_byid = $row->req_by;
            $empqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$req_byid'");
            $empnm = mysqli_fetch_object($empqr);

            $req_bynm=$empnm->fullname; 
            echo $req_bynm;
            ?>
          </td>
          <td style="vertical-align: middle;"><?php echo $row->req_time; ?></td>
          <td style="vertical-align: middle;"><?php echo $row->total_amount; ?></td>
          <td style="vertical-align: middle;"><?php echo $row->amt_type; ?></td>
          <td style="vertical-align: middle;">
            NA
          </td>
          <td style="vertical-align: middle;">
            <?php 
              $sqlprojnm=mysqli_query($con,"SELECT pname,id from `prj_project` where id=$row->project_id");
              $prjnm = mysqli_fetch_object($sqlprojnm);
              echo $prjnm->pname; 
            ?>
          </td>
          <td style="vertical-align: middle;">
            <?php
                $sqlsubprojnm=mysqli_query($con,"SELECT `spname` FROM `prj_subproject` WHERE `id`= $row->sub_project_id");
              $subprjnm = mysqli_fetch_object($sqlsubprojnm);
              echo $subprjnm->spname; 
            ?>
          </td>
          <?php 
            $msgqr = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `exp_pyrq_aprvl_rcrd` x,`mstr_emp` y WHERE exp_pyrq_id='$row->id'  and x.`aprvr_id`=y.`id` order by x.`created_on`");
            $apprvidss = array();
            while ($approvaldet=mysqli_fetch_array($msgqr)){
              $apprvidss[] = $approvaldet['id'];
            }
            $sqlapprv=mysqli_query($con,"SELECT x.fullname,y.* from `mstr_emp` x, `exp_pyrq_aprvl_rcrd` y where x.id=y.aprvr_id and y.id='$apprvidss[0]'");
            $fetchqwerty=mysqli_fetch_object($sqlapprv);
            $firstdt = date('Y-m-d', strtotime($fetchqwerty->created_on));

            $sqlapprv1=mysqli_query($con,"SELECT x.fullname,y.* from `mstr_emp` x, `exp_pyrq_aprvl_rcrd` y where x.id=y.aprvr_id and y.id='$apprvidss[1]'");
            $fetchqwerty1=mysqli_fetch_object($sqlapprv1);
            $secnddt = date('Y-m-d', strtotime($fetchqwerty1->created_on));

            ?>
          <td style="vertical-align: middle;">
            <?php echo $firstdt; ?>
          </td>
          <td><?php echo $fetchqwerty->fullname; ?></td>
          <td style="vertical-align: middle;">
          <?php 
            $newfdate = date('Y-m-d', strtotime($firstdt));
            $newsdate = date('Y-m-d', strtotime($row->req_time));
            $days = (strtotime($newfdate) - strtotime($newsdate)) / (60 * 60 * 24);
            print $days;
          ?>
          </td>
          <td style="vertical-align: middle;">
            <?php echo date('Y-m-d', strtotime($fetchqwerty1->created_on)); ?>
          </td>
          <td><?php echo $fetchqwerty1->fullname; ?></td>
          <td style="vertical-align: middle;">
            <?php 
              $newsdate = date('Y-m-d', strtotime($row->req_time));
              $days = (strtotime($secnddt) - strtotime($firstdt)) / (60 * 60 * 24);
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
          <td style="vertical-align: middle;">
          <?php 
          $newtdate = date('Y-m-d', strtotime($firstdt));
          $todatdt = date("Y-m-d");
          $days = (strtotime($todatdt) - strtotime($secnddt)) / (60 * 60 * 24);
          print $days;
          ?>
          </td>
          <td style="vertical-align: middle;">Pending
          </td>
          <td style="vertical-align: middle;"><?php echo $row->total_amount; ?>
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