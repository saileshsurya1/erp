<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once("../../mpdf/mpdf/mpdf.php");
//require_once("../finance/html2pdf/html2pdf.class.php");
include_once('../../approvalmatrixfunction.php');
if(isset($_GET['tabValue'])) {
  $mpdf = $mpdf = new mPDF('c',    // mode - default ''
 '',    // format - A4, for example, default ''
 '7',     // font size - default 0
 'Arial',    // default font family
 15,    // margin_left
 15,    // margin right
 16,    // margin top
 16,    // margin bottom
 9,     // margin header
 9,     // margin footer
 'P');  // L - landscape, P - portrait
 
 // Define the Header/Footer before writing anything so they appear on the first page
$mpdf->SetHTMLHeader('
<div style="text-align: center; font-weight: 600;">
    <h2>Asset Field Pdf List</h2>
</div>');
// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}');    
 ob_start();
?>
 <div id="page_print">
     <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <table border="1" cellpadding="5" cellspacing="5" style="border-collapse: collapse;font-family: Arial;" width="100%">
                   <thead>
                     <tr >
                        <td colspan="7" align="center" ><strong >WFH LIST PDF REPORT</strong></td>
                     </tr>
                      <tr>
                          <th class="sn">Slno</th>
                          <th class="invoicenum px-2">Sub Type</th>
                          <th class="invoicenum px-2">Updated On </th>
                          <th class="invoicenum px-2">Updated By</th>
                          <th class="text-center operations px-2">Status</th>
                          <th class="text-center operations px-2">Pending with</th>
                          <th class="text-center operations px-2">Operation</th>
                       </tr>
                  </thead>
                  <tbody>
                  <?php
                    $sl=1;
                    $created_by = $_SESSION['ERP_SESS_ID'];
                    $tabId = $_GET["intValue"];
                    $wherecon="";
                    if ($_GET["subtype"] == '') {
                        $wherecon .= "";
                    } else {
                        $wherecon .=" AND y.id = '".$_GET["subtype"]."' ";
                    }

                    if ($_GET["status"] == '') {
                        $wherecon .= "";
                    } else {
                        $wherecon .=" AND x.status = '".$_GET["status"]."' ";
                    }

                    if ($_GET["fromDate"] && $_GET["toDate"]) {
                        $fdate = str_replace('/', '-', $_GET["fromDate"]);
                        $tdate = str_replace('/', '-', $_GET["toDate"]);  
                        $date1 = date("Y-m-d", strtotime($fdate));
                        $date2 = date("Y-m-d", strtotime($tdate));
                        $wherecon .="  AND DATE(x.created_on) BETWEEN '$date1' AND '$date2' ";
                    }
                     
            if($_GET['tabValue'] == '1') {
                  if ($_GET["fromDate"] != '' || $_GET["toDate"] != '' || ($_GET["subtype"] != '') || ($_GET["status"] != '')) {
                    $result = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` ".$wherecon." GROUP BY x.sub_type_id ");
                 } else {
                    $result = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` GROUP BY x.sub_type_id ");
                 }
            } elseif($_GET['tabValue'] == '2') {
                  if ($_GET["fromDate"] != '' || $_GET["toDate"] != '' || ($_GET["subtype"] != '') || ($_GET["status"] != '')) {
                     $result = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` AND x.status = '1' ".$wherecon." GROUP BY x.sub_type_id");
                 } else {
                     $result = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` AND x.status = '1'  GROUP BY x.sub_type_id");
                 }
           } elseif($_GET['tabValue'] == '4') {
                    if ($_GET["fromDate"] != '' || $_GET["toDate"] != '' || ($_GET["subtype"] != '') || ($_GET["status"] != '')) {
                        $result = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` AND x.status = '6' ".$wherecon." GROUP BY x.sub_type_id");
                    } else {
                        $result = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` AND x.status = '6' GROUP BY x.sub_type_id");
                    }
           } elseif($_GET['tabValue'] == '3') {
                    if ($_GET["fromDate"] != '' || $_GET["toDate"] != '' || ($_GET["subtype"] != '') || ($_GET["status"] != '')) {
                        $result = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` AND x.status = '0' ".$wherecon." GROUP BY x.sub_type_id");
                    } else {
                         $result = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` AND x.status = '0' GROUP BY x.sub_type_id");
                    }
           } elseif($_GET['tabValue'] == '5') {
                    if ($_GET["fromDate"] != '' || $_GET["toDate"] != '' || ($_GET["subtype"] != '') || ($_GET["status"] != '')) {
                        $result = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` AND x.status = '3' ".$wherecon." GROUP BY x.sub_type_id");
                    } else {
                         $result = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` AND x.status = '3' GROUP BY x.sub_type_id");
                    }
           } elseif($_GET['tabValue'] == '6') {
                    if ($_GET["fromDate"] != '' || $_GET["toDate"] != '' || ($_GET["subtype"] != '') || ($_GET["status"] != '')) {
                        $result = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` AND x.status = '4' ".$wherecon." GROUP BY x.sub_type_id");
                    } else {
                         $result = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` AND x.status = '4' GROUP BY x.sub_type_id");
                    }
                }
            while ($fetch = mysqli_fetch_object($result)) {
                        //echo"<pre>";print_r($row);
       ?>
       <tr>
          <td><?php echo $sl++;?></td>
          <td><?php echo $fetch->subtypenm; ?></td>
          <td><?php echo $fetch->created_on;?></td>
          <td><?php  
             $createdby=$fetch->created_by;
             $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$createdby'");
               $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?></td>
          <td>  
             <?php
                $stage_no  = $fetch->stage;
                $stat      = $fetch->status;
                $url       = 'asset/asset_panel/asset_field_appr.php';
                $menuid    = getMenuById($con,$url);// provide menu id
                $table     = "aset_feild_msg_dtls";//details table name
                $fieldname = "feild_id";// parent id coulmn name in details table
                $refid     = $fetch->id;//parent id of main table
                $refcolmn  = "app_status";
                $getfield  ="stage_remark";//to fetch approved by id from details table
                if ($stat == '0') {
                $status = 'Request Raised';
                $color = 'color:Orange';
               } else {
                   $status    =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
                   $color = 'color:green';
                }
                ?>
                <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
          </td>
          <td>
             <?php
                $empid    = $fetch->created_by; 
                $url      = "asset/asset_panel/asset_field_appr.php";
                $menuid   = getMenuById($con, $url);
                $deptid   = getdeptid($con, $empid);
                $stage_no = $fetch->stage;
                $stat     = $fetch->status; 
                if ($stat == 0 || $stat == 2) {
                    $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                    $color = 'color:Red';
                } else {
                    $data = statuswithother($con, 'aset_feild_msg_dtls', 'feild_id', $fetch->id, $stat, 'emp_name');
                    $color = 'color:Green';
                } 
                ?>
             <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
          </td>
          <td><a href="asset_field_dtls_view.php?id=<?php echo $fetch->sub_type_id;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
          </td>
       </tr>
       <?php
          $i++;    
             } 
             } 
          ?>
                  </tbody>
               </table>
            </div>
         </div>
      </div>
   </div>               
<?php 
//}
 $content = ob_GET_contents();
  ob_end_clean();
 
$customCss = '
.table td, .table th {
        font-size: 11px;
    }
.bordn{
  border-bottom:none;
}
';
$mpdf->WriteHTML($customCss, 1);
$mpdf->WriteHTML($content,2);



//save the file put which location you need folder/filname
$mpdf->Output($row->pi_no.".pdf", 'I');


//out put in browser below output function
$mpdf->Output(); ?>