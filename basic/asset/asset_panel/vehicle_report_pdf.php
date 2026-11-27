<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once("../../mpdf/mpdf/mpdf.php");
//require_once("../finance/html2pdf/html2pdf.class.php");
include_once('../../approvalmatrixfunction.php');
if(isset($_GET['intValue'])) {
    //$tabId = $_GET['tabValue'];
  $mpdf = $mpdf = new mPDF('c','', 0,'Arial',5,5,8,8,5,5,'P');
  $mpdf->setFooter('{PAGENO}');      
  ob_start();
   $sl=1;
   $created_by = $_SESSION['ERP_SESS_ID'];
?>
<div id="page_print">
     <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <table width="100%">
                   <thead class='bg-dark'>
                     <tr bgcolor="#bce8f1;" style="font-size:5%;">
                        <td colspan="8" align="center" ><strong >VEHICLE PDF REPORT</strong></td>
                     </tr>
                      <tr bgcolor="#bce8f1;">
                           <th class="sorting">SN</th>
                           <th class="text-center sorting">ASSET NO</th>
                           <th class="text-center sorting">ASSET NAME</th>
                           <th class="text-center sorting">DATE</th>
                           <th class="text-center sorting">PRESENT READING</th>
                           <th class="text-center sorting">READING</th>
                           <th class="text-center sorting">PROJECT SITE</th>
                           <th class="text-center sorting">USED BY</th>
                      </tr>
                  </thead>
                  <tbody>
                    <?php
                    $sl=1;
                   $wherecon = "";
                    $search = $_GET['select_search'];
                    $tabId = $_GET['intValue'];
                    $spname = $_GET['spname'];
                    $fromdate = $_GET['fromDate'];
                    $todate = $_GET['toDate'];
                    $table = '';
                    $wherecon="";

                    if ($search ==21) {
                     $wherecon .=" AND x.aset_no = '".$spname."' ";
                    }else if($search ==22){
                      $wherecon .=" AND x.vname = '".$spname."' ";
                    }else if($search ==23){
                      $wherecon .=" AND x.location = '".$spname."' ";
                    }else if($search ==24){
                      $wherecon .=" AND z.fullname = '".$spname."' ";
                    }

                    if ($_GET["fromDate"] && $_GET["toDate"]) {
                        $fdate = str_replace('/', '-', $_GET["fromDate"]);
                        $tdate = str_replace('/', '-', $_GET["toDate"]);  
                        $date1 = date("Y-m-d", strtotime($fdate));
                        $date2 = date("Y-m-d", strtotime($tdate));
                        $wherecon .="  AND date(x.created_time) BETWEEN '$date1' AND '$date2' ";
                    }
                    if($tabId == '1'){
                    if ($_GET["fromDate"] != '' || $_GET["toDate"] != '' || $_GET["spname"] !='' || $_GET["select_search"] !='') {
                    $result = mysqli_query($con,"SELECT x. *,y.*,z.fullname  FROM aset_vehicle_report x,aset_stock_assaignment y, mstr_emp z  WHERE x.aset_no = y.asset_no AND x.updated_by = y.assaign_to AND y.assaign_to = z.id AND x.status='1' $wherecon");
                     
                    }else{
                    $result = mysqli_query($con,"SELECT x. *,y.*,z.fullname  FROM aset_vehicle_report x,aset_stock_assaignment y, mstr_emp z  WHERE x.aset_no = y.asset_no AND x.updated_by = y.assaign_to AND y.assaign_to = z.id AND x.status='1'");
                    } 
                  }
                   $total_results = mysqli_num_rows($result);
                   if($total_results == 0) // Set For Record Not Found 
                   {
                       $Error_message="NO RECORDS FOUND.";
                   }
                   
                      while ($fetch = mysqli_fetch_object($result)) {
                       //echo"<pre>";print_r($row);
                    ?>
                    <tr>  
                        <td><?php echo $sl; ?></td> 
                        <td><?php echo $fetch->aset_no;   ?></td>
                        <td><?php echo $fetch->vname; ?></td>
                        <td><?php echo $fetch->date; ?></td>
                        <td><?php echo $fetch->pr_reading; ?></td>
                        <td><?php echo $fetch->reading; ?></td>
                        <td><?php echo $fetch->location; ?></td>
                        <?php
                        $updated_by = $fetch->updated_by;
                         $assname = mysqli_query($con,"SELECT x. *,y.*,z.fullname  FROM aset_vehicle_report x,aset_stock_assaignment y, mstr_emp z  WHERE x.aset_no = y.asset_no AND x.updated_by = '$updated_by' AND x.updated_by = y.assaign_to AND y.assaign_to = z.id ORDER BY y.id");
                         $ftch_name = mysqli_fetch_object($assname);
                         ?>
                        <td><?php echo $ftch_name->fullname; ?></td>
                    </tr> 
                   <?php $sl++; } ?>
                   </tbody>
            </table>
            </div>
         </div>
      </div>
   </div>               
<?php
  $content = ob_get_contents(); // Get the buffered HTML content
  ob_end_clean(); // Clean (erase) the output buffer

  $customCss = '
    .table td, .table th {
        font-size: 11px;
    }
    .bordn{
        border-bottom:none;
    }
  ';

  $mpdf->WriteHTML($customCss, 1);
  $mpdf->WriteHTML($content, 2);

  $mpdf->Output("VEHICLE_REPORT.pdf", 'D');
  $mpdf->Output();
}
?>