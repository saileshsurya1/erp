<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once("../../mpdf/mpdf/mpdf.php");
//require_once("../finance/html2pdf/html2pdf.class.php");
include_once('../../approvalmatrixfunction.php');
if(isset($_GET['intValue'])) {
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
    <h2 colspan="7" align="center">Asset Field Pdf List</h2>
</div>');
// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}');    
 ob_start();
?>
 <div id="page_print">
     <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <table border="1" cellpadding="10" cellspacing="5" style="border-collapse: collapse;font-family: Arial;">
                      <tr>
                        <th class="sorting">Slno</th>
                       <th class="text-center sorting">Date</th>
                       <th class="text-center sorting"> Req NO</th>
                       <th class="text-center sorting">Req By</th>
                       <th class="text-center sorting">Status</th>
                       <th class="text-center sorting">Pending with</th>
                       <th class="text-center sorting">Operation</th>
                     </tr>
                  <tbody>
                  <?php
                    $search = $_GET['select_search'];
                    $tabId  = $_GET['intValue'];
                    $spname = $_GET['spname'];
                    $pname = $_GET['pname'];
                    $fromdate = $_GET['fromDate'];
                    $todate = $_GET['toDate'];
                    $table = '';
                    $wherecon="";

                    if ($_GET['pname']) {
                        $dop = str_replace('/', '-', $_GET["pname"]);  
                        $date1 = date("Y-m-d", strtotime($dop));
                        if ($search ==4) {
                        $wherecon .="AND date(x.created_on) = '".$date1."'";
                        }
                    }
                    if ($search ==2) {
                     $wherecon .="AND x.asset_req_no = '".$spname."' ";
                    }else if($search ==3){
                      $wherecon .="AND x.req_by = '".$spname."' ";
                    }else if($search ==4){
                      $wherecon .="AND x.status= '".$spname."' ";
                    }
                    
                    if ($_GET["fromDate"] && $_GET["toDate"]) {
                        $fdate = str_replace('/', '-', $_GET["fromDate"]);
                        $tdate = str_replace('/', '-', $_GET["toDate"]);  
                        $date1 = date("Y-m-d", strtotime($fdate));
                        $date2 = date("Y-m-d", strtotime($tdate));
                        $wherecon .="AND date(x.created_on) BETWEEN '$date1' AND '$date2'";

                    }
                      if($tabId== '10') {
                        if($_GET['fromDate'] !='' || $_GET['toDate'] !='' || $_GET['spname'] !='' || $_GET['pname'] !=''){
                        $sql=mysqli_query($con,"SELECT x.*,x.id as xid,x.status as xstatus,x.stage_no as xstage,x.date as xdate,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z,aset_stock_entry w WHERE x.req_by = y.id AND z.req_id = x.id AND x.asset_id = w.auto_serial AND w.asset_type = 'User' $wherecon GROUP BY x.asset_req_no ORDER BY x.id DESC");
                      }else{
                        $sql=mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.status as xstatus,x.stage_no as xstage,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z,aset_stock_entry w WHERE x.req_by = y.id AND z.req_id = x.id AND x.asset_id = w.auto_serial AND w.asset_type = 'User' GROUP BY x.asset_req_no ORDER BY x.id DESC");
                      }
                    }
                    else if($_POST['intValue'] == '11'){
                          if($_GET['fromDate'] !='' || $_GET['toDate'] !='' || $_GET['spname'] !='' || $_GET['pname'] !=''){
                        $sql=mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.status as xstatus,x.stage_no as xstage,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z,aset_stock_entry w WHERE x.req_by = y.id AND z.req_id = x.id AND x.asset_id = w.auto_serial AND w.asset_type = 'Admin' $wherecon GROUP BY x.asset_req_no ORDER BY x.id DESC");
                      }else{
                        $sql=mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.status as xstatus,x.stage_no as xstage,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z,aset_stock_entry w WHERE x.req_by = y.id AND z.req_id = x.id AND x.asset_id = w.auto_serial AND w.asset_type = 'Admin' GROUP BY x.asset_req_no ORDER BY x.id DESC");
                      }

                          }
                    else if($tabId== '0'){
                        $sessionid = $_SESSION['ERP_SESS_ID'];
                                           $url = 'asset/asset_panel/maintenance_list.php';
                                           $menuid = getMenuById($con,$url);
                                           $totl = gettotal_pendingcount($con,'aset_req_details','status','stage_no',$menuid,'','req_by','aset_req_to');
                                           if($totl[0]>0) {
                                                  $peding_stg = " x.`stage_no`= '$totl[1]' AND (x.`status`= '0' OR x.`status`= '2') ";
                      if($_GET['fromDate'] !='' || $_GET['toDate'] !='' || $_GET['spname'] !='' || $_GET['pname'] !=''){
                        $sql = mysqli_query($con,"SELECT x.*,x.id as xid,x.status as xstatus,x.stage_no as xstage,x.date as xdate ,y.*,z.fullname  FROM aset_req_details x, aset_req_to y , mstr_emp z WHERE ".$peding_stg." AND x.id = y.req_id AND x.req_by = z.id $wherecon GROUP BY x.asset_req_no ORDER BY x.id DESC");
                      }
                  }else{
                         $sql = mysqli_query($con,"SELECT x.*,x.id as xid,x.status as xstatus,x.stage_no as xstage,x.date as xdate ,y.*,z.fullname  FROM aset_req_details x, aset_req_to y , mstr_emp z WHERE ".$peding_stg." AND x.id = y.req_id AND x.req_by = z.id GROUP BY x.asset_req_no ORDER BY x.id DESC");
                      }

                    }else{
                       if($_GET['fromDate'] !='' || $_GET['toDate'] !='' || $_GET['spname'] !='' || $_GET['pname'] !=''){
                        $sql = mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.status as xstatus,x.stage_no as xstage,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z,aset_stock_entry w WHERE x.req_by = y.id AND z.req_id = x.id AND x.asset_id = w.auto_serial AND x.status='$tabId' $wherecon GROUP BY x.asset_req_no ORDER BY x.id DESC");
                      }else{
                         $sql = mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.status as xstatus,x.stage_no as xstage,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z,aset_stock_entry w WHERE x.req_by = y.id AND z.req_id = x.id AND x.asset_id = w.auto_serial AND x.status='$tabId' GROUP BY x.asset_req_no ORDER BY x.id DESC");
                      }

                    }
                        $i=1;
            while ($fetch = mysqli_fetch_object($sql)) {
            ?>
            <tr>
                    <td><?php echo $i++; ?></td>
                    <td><?php echo $fetch->xdate; ?></td>
                    <td><?php echo $fetch->asset_req_no; ?></td>
                    <td><?php echo $fetch->fullname; ?></td>
                    <?php
                       $id_req = $fetch->xid;
                       // echo $id_req;
                       $query = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_req_to x, mstr_emp y WHERE x.req_id = '$id_req' AND x.req_to = y.id AND y.fullname != 'Others' ORDER BY x.id DESC LIMIT 1");
                       $fetch_position = mysqli_fetch_object( $query);
                       
                       ?>
                   <td>
                       <?php
                          $stage_no  = $fetch->xstage;
                          $stat      = $fetch->xstatus;
                          $url       = 'asset/asset_panel/maintenance_list.php';
                          $menuid    = getMenuById($con,$url);// provide menu id
                          $table     = "aset_req_to";//details table name
                          $fieldname = "req_id";// parent id coulmn name in details table
                          $refid     = $fetch->xid;//parent id of main table
                          $refcolmn  = "status";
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
                    <td><?php //echo $fetch_position->fullname; ?>
                       <?php
                             $empid = $fetch->req_by;
                             $url = "asset/asset_panel/maintenance_list.php";
                             $menuid = getMenuById($con, $url);
                             $deptid = getdeptid($con, $empid);
                             $stage_no = $fetch->xstage;
                             $stat = $fetch->xstatus; 

                             if ($stat == 0 || $stat == 2) {
                                 $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '','', $deptid, '', $empid);
                                 $color = 'color:Red';
                            } else {
                                 $data = statuswithother($con, 'aset_req_to', 'req_id', $fetch->xid, $stat, 'req_by');
                                 $color = 'color:Green';
                            } 
                        ?>
                     <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b>
                    </td>

                    <td>
                       <a href="maintenance_dtls_view.php?id=<?php echo $fetch->xid; ?>&a_id=<?php echo $fetch->asset_id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>view</b></a>
                       <?php if($fetch->xstatus == 0 && $fetch->req_by == $created_by){
                         echo "<a href='maintenance_edit.php?id=$fetch->xid' class='btn btn-info btn-xs fw-bolder'>Edit</a>" ;
                        }?> 
                    </td>
                 </tr>
           <?php } }?>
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
$mpdf->Output($row->pi_no."maintenance.pdf", 'D');


//out put in browser below output function
$mpdf->Output(); ?>