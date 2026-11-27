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
                <table border="1" cellpadding="5" cellspacing="5" style="border-collapse: collapse;font-family: Arial;">
                      <tr>
                        <th class="sorting">SN</th>
                        <th class="text-center sorting">ASSET NO</th>
                        <th class="text-center sorting">SERIAL NO</th>
                        <th class="text-center sorting">NAME OF ASSET</th>
                        <th class="text-center sorting">CATEGORY</th>
                        <th class="text-center sorting">SUB CATEGORY</th>
                        <th class="text-center sorting">DATE OF PURCHASE</th>
                        <th class="text-center sorting">SUPPLIER</th>
                        <th class="text-center sorting">INVOICE NO</th>
                        <th class="text-center sorting">QTY</th>
                        <th class="text-center sorting">ITEM SUBTYPE</th>
                        <th class="text-center sorting">CURRENT LOCATION</th>
                        <th class="text-center sorting">USED BY</th>
                        <th class="text-center sorting">FROM DATE</th>
                        <th class="text-center sorting">APPROVAL STATUS</th>
                        <th class="text-center sorting">PENDING WITH</th>
                        <th class="text-center sorting">STATUS</th>
                        <th class="text-center sorting">OPERATION</th>
                     </tr>
                  <tbody>
                  <?php
                    $sl=1;
                    $created_by = $_SESSION['ERP_SESS_ID'];
                    $search = $_GET['select_search'];
                    $tabId  = $_GET["intValue"];
                   if(($_GET['spname'] !="") || ($tabId = '1')){
                       if($search == 1) {
                            $spname = mysqli_real_escape_string($con,$_GET['spname']);
                            $result = mysqli_query($con,"SELECT * FROM aset_stock_entry WHERE auto_serial LIKE '%$spname%'");
                          } else if($search == 2) {
                            $spname = mysqli_real_escape_string($con,$_GET['spname']);
                            $result = mysqli_query($con,"SELECT * FROM aset_stock_entry WHERE serial_no LIKE '%$spname%'");
                          } else if($search == 3) {
                            $spname = mysqli_real_escape_string($con,$_GET['spname']);
                            $result = mysqli_query($con,"SELECT * FROM aset_stock_entry WHERE description LIKE '%$spname%' ");
                          } else if($search == 4) {
                            $spname = mysqli_real_escape_string($con,$_GET['spname']);
                            $result = mysqli_query($con,"SELECT * FROM aset_stock_entry WHERE date_purchase LIKE '%$spname%'");
                          } else if($search == 5) {
                            $spname = mysqli_real_escape_string($con,$_GET['spname']);
                            $result = mysqli_query($con,"SELECT * FROM aset_stock_entry WHERE supplier LIKE '%$spname%'");
                          } else if($search == 6) {
                            $spname = mysqli_real_escape_string($con,$_GET['spname']);
                            $result = mysqli_query($con,"SELECT * FROM aset_stock_entry WHERE inv_no LIKE '%$spname%' ");
                          } else if($search == 7) {
                            $spname = mysqli_real_escape_string($con,$_GET['spname']);
                            $result = mysqli_query($con,"SELECT * FROM aset_stock_entry WHERE  qty LIKE '%$spname%' ");
                          } else if($search == 8) {
                            $spname = mysqli_real_escape_string($con,$_GET['spname']);
                            $abc = mysqli_query($con,"SELECT x.*, x.id as xid, y.*, y.id as id FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = y.asset_no AND y.project_site LIKE '%$spname%' AND x.asset_type = 'User' GROUP BY x.auto_serial");
                            if(mysqli_num_rows($abc) >1) {
                              $result = mysqli_query($con,"SELECT x.*, x.id as xid, y.*, y.id as id FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = y.asset_no AND y.project_site LIKE '%$spname%' AND x.asset_type = 'User' GROUP BY x.auto_serial");
                            } else {
                              $result = mysqli_query($con,"SELECT x.*, x.id as xid, y.*, y.id as id FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = y.asset_no AND x.godowo LIKE '%$spname%'  AND x.asset_type = 'User' GROUP BY x.auto_serial");
                            }
                          } else if($search == 9) {
                            $spname = mysqli_real_escape_string($con,$_GET['spname']);
                            $result = mysqli_query($con,"SELECT x.*, y.* FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = y.asset_no AND y.fullname LIKE '%$spname%' AND x.asset_type = 'User' GROUP BY x.auto_serial ");
                          } else if($search == 10) {
                            $spname = mysqli_real_escape_string($con,$_GET['spname']);
                            $result = mysqli_query($con,"SELECT x.*, y.* FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = y.asset_no AND y.assaign_dt LIKE '%$spname%' AND x.asset_type = 'User' GROUP BY x.auto_serial");
                          } else if($search == 11) {
                            $spname = mysqli_real_escape_string($con,$_GET['spname']);
                            $result = mysqli_query($con,"SELECT x.*, y.* FROM aset_stock_entry  x, aset_item_creation y WHERE x.item_name = y.id AND y.name LIKE '%$spname%' AND x.asset_type = 'User' GROUP BY x.auto_serial");
                          } else if($search == 15) {
                            $spname = mysqli_real_escape_string($con,$_GET['spname']);
                            $result = mysqli_query($con,"SELECT x.*,x.id as xid, y.*, y.id as yid FROM  aset_stock_entry  x, vw_aset_stock_assaignment y WHERE y.status = '$spname' AND x.asset_type = 'User' GROUP BY auto_serial");
                          } else if($search == 12) {
                            $spname = $_GET['spname'];
                            if($spname == '1')
                            {
                              $result = mysqli_query($con,"SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE  x.auto_serial = y.asset_no AND x.asset_type = 'User' GROUP BY x.auto_serial");
                            } else if($spname == '2') {
                              $result = mysqli_query($con,"SELECT  *  from   aset_stock_entry  WHERE `auto_serial`  NOT IN (SELECT asset_no from aset_stock_assaignment GROUP BY asset_no)");
                            }
                          } else if($search == 13) {
                            $spname = mysqli_real_escape_string($con,$_GET['spname']);
                            $result = mysqli_query($con,"SELECT x.*, y.* FROM aset_stock_entry  x, aset_item_creation y WHERE x.item_name = y.id AND x.aset_category LIKE '%$spname%' AND x.asset_type = 'User' GROUP BY x.auto_serial");
                          } else if($search == 14) {
                            $spname = mysqli_real_escape_string($con,$_GET['spname']);
                            $result = mysqli_query($con,"SELECT x.*, y.* FROM aset_stock_entry  x, aset_item_creation y WHERE x.item_name = y.id AND x.aset_subcatagory LIKE '%$spname%' AND x.asset_type = 'User' GROUP BY x.auto_serial");
                          } else {
                            $spname = mysqli_real_escape_string($con,$_GET['spname']);
                            $result = mysqli_query($con,"SELECT * FROM aset_stock_entry WHERE description LIKE '%$spname%' AND `asset_type` = 'User'  ");
                          }

                        } else {
                          $result = mysqli_query($con," SELECT * FROM aset_stock_entry WHERE `asset_type` = 'User' ORDER BY id DESC");
                        }
                        
            while ($fetch = mysqli_fetch_object($result)) {
                        //echo"<pre>";print_r($row);
       ?>
       <tr>
                <td><?php echo $sl++; ?></td>
                <td><?php echo $fetch->auto_serial ?></td>
                <td><?php echo $fetch->serial_no; ?></td>
                <td><?php echo $fetch->description; ?></td>
                <td>
                   <?php
                      if( $fetch->aset_category != '') {
                        echo $fetch->aset_category;
                      }
                      ?>
                </td>
                <td>
                   <?php
                      if( $fetch->aset_subcatagory != '') {
                        echo $fetch->aset_subcatagory;
                      }
                      ?>
                </td>
                <td><?php echo $fetch->date_purchase; ?></td>
                <td><?php echo $fetch->supplier; ?></td>
                <td><?php echo $fetch->inv_no; ?></td>
                <td><?php echo $fetch->qty; ?></td>
                <td>
                   <?php
                      $serial = $fetch->item_name;
                      $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, aset_item_creation y WHERE x.item_name = '$serial' AND x.item_name = y.id ORDER BY y.id DESC LIMIT 1") ;
                      if(mysqli_num_rows($ass_data) > 0) {
                        while($fetch_ass_data = mysqli_fetch_object($ass_data)) {
                          $fetch_ass_data->name;
                        }
                      }
                      ?>
                </td>
                <?php
                   $serial = $fetch->auto_serial;
                   $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = '$serial' AND x.auto_serial = y.asset_no  ORDER BY y.id DESC LIMIT 1") ;

                   $co = mysqli_num_rows($ass_data);
                   if(mysqli_num_rows($ass_data) > 0) {
                     while($fetch_ass_data = mysqli_fetch_object($ass_data)) {
                   ?>
                <td><?php echo $fetch_ass_data->project_site; ?></td>
                <td><?php echo $fetch_ass_data->fullname; ?></td>
                <td><?php echo $fetch_ass_data->assaign_dt; ?></td>
                <td>
                   <?php 
                      if ($fetch_ass_data->status == 1) {
                        echo 'Approved';
                      }elseif ($fetch_ass_data->status == 0) {
                        echo 'Rejected';
                      }else{
                        echo 'Pending';
                      }
                      ?>
                </td>
                <td></td>
                <td>Assigned</td>
                <td nowrap>
                   <a href="view_stock.php?id=<?php echo $fetch_ass_data->xid;?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>View</b></a>
                   <?php
                      $approver_qry = mysqli_query($con,"SELECT * FROM `asset_approval_matrix` WHERE `aprv_form`='Stock Entry'");
                      $apprver_list = mysqli_fetch_object($approver_qry);
                      if ($apprver_list->scstgemp == $_SESSION['ERP_SESS_ID']) {
                      ?>
                   <a href="stock_entry.php?id=<?php echo $fetch_ass_data->xid;?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>Edit</b></a>
                   <?php } ?>
                </td>
                <?php 
                   }
                   } else {
                   ?>
                <td><?php echo $fetch->godowo; ?></td>
                <td></td>
                <td></td>
                <td>
                   <?php 
                      // if ($fetch->status == 1) {
                      //   echo 'Approved';
                      // }elseif ($fetch->status == 0) {
                      //   echo 'Pending';
                      // }else{
                      //   echo 'Rejected';
                      // }
                      ?>
                      <?php
                         $stage_no  = $fetch->stage;
                         $stat      = $fetch->status;
                         $url       = 'asset/asset_panel/stock_list.php';
                         $menuid    = getMenuById($con,$url);// provide menu id
                         $table     = " stock_entry_msg_dtls";//details table name
                         $fieldname = "stock_entry_id";// parent id coulmn name in details table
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
                         $url      = "asset/asset_panel/stock_list.php";
                         $menuid   = getMenuById($con, $url);
                         $deptid   = getdeptid($con, $empid);
                         $stage_no = $fetch->stage;
                         $stat     = $fetch->status; 
                         if ($stat == 0 || $stat == 2) {
                             $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                             $color = 'color:Red';
                         } else {
                             $data = statuswithother($con, 'stock_entry_msg_dtls', 'stock_entry_id', $fetch->id, $stat, 'emp_name');
                             $color = 'color:Green';
                         } 
                         ?>
                      <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                </td>
                <td>Not assigned</td>
                <td><a href="view_stock.php?id=<?php echo $fetch->id;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
                <?php if($fetch->status == 0 && $fetch->created_by == $created_by){
                   echo  "<a href='' class='btn btn-info btn-xs fw-bolder'>Edit</a>" ;
                   }else if($fetch->status == 3 && $fetch->created_by == $created_by){
                   echo  "<a href='' class='btn btn-info btn-xs fw-bolder'>Recheck</a>" ;
                   }?> 
                   </td>
                <?php } ?>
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
$mpdf->Output($row->pi_no.".pdf", 'I');


//out put in browser below output function
$mpdf->Output(); ?>