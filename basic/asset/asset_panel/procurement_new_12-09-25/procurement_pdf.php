<?php
session_start();
require_once('../../../config.php');
include_once('../../../mpdf/mpdf/mpdf.php');
include_once('../../../approvalmatrixfunction.php');
if(isset($_GET['intValue'])) {
$mpdf = new mPDF('c',    // mode - default ''
 'A4-L',    // format - A4, for example, default ''
 11,     // font size - default 0
 'Calibri',    // default font family
 10,    // margin_left
 10,    // margin right
 10,    // margin top
 10,    // margin bottom
 5,     // margin header
 5,     // margin footer
 'L');  // L - landscape, P - portrait

 // Define the Header/Footer before writing anything so they appear on the first page
$mpdf->SetHTMLHeader('
<div style="text-align: center; font-weight: 500;">
    <h4 colspan="7" align="center">Procurement Pdf List</h4>
</div>');
// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}'); 
ob_start();
?>
 <div id="page_print">
     <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <table border="1" cellpadding="11" cellspacing="5" style="border-collapse: collapse;font-family: Arial;">
                      <tr>
                        <th class="sorting">SN</th>
                           <th class="text-center sorting">Asset PR No</th>
                           <th class="text-center sorting">Creation Date</th>
                           <th class="text-center sorting"> Request By</th>
                           <th class="text-center sorting"> Request For</th>
                           <th class="text-center sorting"> Item Details</th>
                           <th class="text-center sorting">Cost Center</th>
                           <th class="text-center sorting">Sub Project</th>
                           <th class="text-center sorting">Location</th>
                           <th class="text-center sorting">Status</th>
                           <th class="text-center sorting">Pending With</th>
                           <th class="text-center sorting">Approval Date</th>
                           <th class="text-center sorting">Operation</th>
                     </tr>
                  <tbody>
                  <?php
                    $sl=1;
                    if(isset($_GET['intValue'])) {
                     // echo "<pre>"; print_r($_GET); exit;
                        $tabId  = $_GET['intValue'];
                        $fromdate = $_GET['fromDate'];
                        $todate = $_GET['toDate'];
                        $asetpr = $_GET['asetpr'];
                        $reqby = $_GET['reqby'];
                        $reqfor = $_GET["reqfor"];
                        $item = $_GET['item'];
                        $costcent = $_GET['costcent'];
                        $loc = $_GET["loc"];
                        $subprj = $_GET['subprj'];
                        $status = $_GET["status"];
                        // $pend = $_GET["pend"];
                        $query = $_GET["query"];
                        $search_input_all = $_GET['search_input_all'];
                        $sortby =  " GROUP BY x.aset_pr_no ORDER BY x.`id` DESC";
                        $table = '';
                        $wherecon="";

                        if ($_GET['pname']) {
                            $dop = str_replace('/', '-', $_GET["pname"]);  
                            $date1 = date("Y-m-d", strtotime($dop));
                            if ($search ==4) {
                            $wherecon .="AND date(x.created_on) = '".$date1."'";
                            }
                        }
                        if ($_GET["asetpr"] == '') {
                            $wherecon .="";
                           }else{
                            $wherecon .=" AND x.aset_pr_no = '".$_GET["asetpr"]."' ";
                           }
                            if ($_GET["reqby"] == '') {
                                $wherecon .= "";
                            } else {
                                $wherecon .=" AND x.req_by = '".$_GET["reqby"]."' ";
                            }
                            if ($_GET["reqfor"] == '') {
                                $wherecon .= "";
                            } else {
                                $wherecon .=" AND a.req_for = '".$_GET["reqfor"]."' ";
                            }
                            if ($_GET["item"] == '') {
                                $wherecon .= "";
                            } else {
                                $wherecon .=" AND w.id = '".$_GET["item"]."' ";
                            }
                            if ($_GET["costcent"] == '') {
                                $wherecon .= "";
                            }else {
                                $wherecon .=" AND v.id = '".$_GET["costcent"]."' ";
                            }
                            if ($_GET["loc"] == '') {
                                $wherecon .= "";
                            }else {
                                $wherecon .=" AND x.godown = '".$_GET["loc"]."' ";
                            }
                            if ($_GET["subprj"] == '') {
                                $wherecon .= "";
                            }else {
                                $wherecon .=" AND b.id = '".$_GET["subprj"]."' ";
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
                            $wherecon .=" AND date(x.created_on) BETWEEN '$date1' AND '$date2'";

                        }

                        if ($search_input_all != '') {
                        $possible_formats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD', 'YYYY-MM-DD'];
                        $is_date = false;
                        foreach ($possible_formats as $format) {
                            $date = DateTime::createFromFormat($format, $search_input_all);
                            if ($date !== false && !array_sum($date::getLastErrors())) {
                                $search_input_all1 = $date->format('Y-m-d');
                                $query .= " AND DATE(x.created_on) = '" . $search_input_all1 . "'";
                                $is_date = true;
                                break;
                            }
                        }
                        if (!$is_date) {
                            $query .= " AND (
                        x.`aset_pr_no` LIKE '%" . $search_input_all . "%' || 
                        x.`created_on` LIKE '%" . $search_input_all . "%' || 
                        z.`fullname` LIKE '%" . $search_input_all . "%' || 
                        w.`name` LIKE '%" . $search_input_all . "%' || 
                        b.`spname` LIKE '%" . $search_input_all . "%' || 
                        x.`godown` LIKE '%" . $search_input_all . "%' || 
                        x.`status` LIKE '%" . $search_input_all . "%' || 
                        x.`created_on` LIKE '%" . $search_input_all . "%'
                    )";
                        }
                    }
                        
                    $query.= $wherecon;
                    $query.=$sortby;
                    $result =mysqli_query($con,$query);
                        
            while ($fetch = mysqli_fetch_object($result)) {
                if($tabId == 0){
            $url = 'asset/asset_panel/procurement_new/procurement_list.php';
            $menuid = getMenuById($con,$url);
            $stage_no=$fetch->xstage;
            $stat = $fetch->xstatus;
            $createddate = $fetch->created_on;
            $created_by=$fetch->req_by;
            $approval_sqry = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");
            $getapproval=mysqli_fetch_object($approval_sqry);
            $parent_id = $getapproval->id;
            $approval_sqrydtls1 = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");

            $stage_number = mysqli_num_rows($approval_sqrydtls1);
            if($stage_number==0){
                $approval_sqrydtls_final = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '0' LIMIT 1");
                $getapproval_final=mysqli_fetch_object($approval_sqrydtls_final);
                $dtls_emp_type = $getapproval_final->emp_type;
            }else{
                $approval_emp = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                $getapproval_emp=mysqli_fetch_object($approval_emp);
                $dtls_emp_type = $getapproval_emp->emp_type;

            }
            $dept_id=getdeptid($con,$created_by);
            $approvar=getapprover($con,$menuid,$stage_no,$stat,$prj_id,$subprj_id,$dept_id,$requestamt,$created_by);
            $appr_arr=explode(",",$approvar);
            $emp_id = $_SESSION['ERP_SESS_ID'];
            if(in_array($emp_id,$appr_arr)){
            ?>
            <tr>
                <td><?php echo $sl++; ?></td>
                <td><?php echo $fetch->aset_pr_no; ?></td>
                <td><?php echo date('d-m-Y H:i:s A', strtotime($fetch->created_on)); ?></td>
                <?php 
                       $id=$fetch->xid;
                        $query1 = mysqli_query($con,"SELECT x.id,x.req_by,y.fullname FROM aset_pr x, mstr_emp y WHERE x.id = '$id' AND x.req_by = y.id");
                        $fetch_name = mysqli_fetch_object( $query1);
                        ?>
                <td><?php echo $fetch_name->fullname; ?></td>
                <?php 
                       $id=$fetch->xid;
                        $query2 = mysqli_query($con,"SELECT x.id,x.last_id,x.req_for,y.fullname FROM aset_pr_to x, mstr_emp y WHERE x.last_id = '$id' AND x.req_for = y.id");
                        $fetch_name1 = mysqli_fetch_object( $query2);
                        ?>
                <td><?php echo $fetch_name1->fullname; ?></td>
                <td width='100px'>
                    <?php
                    $id = $fetch->xid; // Assuming $fetch->xid is sanitized and safe
                    $qry = "SELECT x.*, y.name, z.pr_id, z.amount 
                            FROM aset_pr_detail as x 
                            LEFT JOIN aset_item_creation as y ON x.aset_name = y.id 
                            LEFT JOIN aset_pr_req_to as z ON x.last_id = z.pr_id 
                            WHERE z.pr_id = '$id' 
                            GROUP BY x.id";
                    
                    $query2 = mysqli_query($con, $qry);
                    $j = 1;
                    $output = ''; // Initialize an empty string to accumulate the output
                    
                    while ($ftch_dtl = mysqli_fetch_object($query2)) {
                        $output .= $j++ . '. ' . htmlspecialchars($ftch_dtl->name) . '<br>';
                    }
                    
                    echo $output; // Output the accumulated result
                    ?>
                </td>
                <td><?php echo $fetch->pname;?></td>
                <td><?php echo $fetch->spname;?></td>
                <td><?php echo $fetch->godown; ?></td>
                <td>
                   <?php
                      $stage_no  = $fetch->stage_no;
                      $stat      = $fetch->xstatus;
                      $url       = 'asset/asset_panel/procurement_new/procurement_list.php';
                      $menuid    = getMenuById($con,$url);// provide menu id
                      $table     = "aset_pr_req_to";//details table name
                      $fieldname = "pr_id";// parent id coulmn name in details table
                      $refid     = $fetch->xid;//parent id of main table
                      $refcolmn  = "status";
                      $getfield  ="stage_remark";//to fetch approved by id from details table
                      if ($stat == '0') {
                      $status = 'Request Raised';
                      $color = 'color:Orange';
                     } else {
                         $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn); 
                         $color = 'color:green';
                      }
                      ?>
                      <b style="<?php echo $color; ?>"><?php echo $status; ?></b></td>
                <td>
                   <?php
                        // $empid = $fetch->req_by; 
                        $url = "asset/asset_panel/procurement_new/procurement_list.php";
                        $menuid = getMenuById($con, $url);
                        $stage_no= $fetch->xstage;
                        $stat = $fetch->xstatus;
                        $prj_id = $fetch->project;
                        $subproj_id = $fetch->sub_prj;
                        $created_by= $fetch->xreqby;
                        $dept_id= getdeptid($con,$created_by);
                        $request_amount = $fetch->amount;
                        $rec_id = $fetch->xid;
                        $orgn_id = $fetch->organization_id;
                        $table = "aset_pr_req_to";  /// history table
                        $fieldname = "pr_id"; // parent id column name in details table
                        $refid = $fetch->xid; // parent id of main table
                        $getfield  = "stage_remark"; /// status remark
                        $refcolmn  = "status";  ///// history table status colunm name
                        $dtlsapprovercol = "req_to";  //// approver id colunm name in history table
                        $hstg_nm = "stage_no"; 
                        if ($stat == 1) { 
                        // Fetch the latest approver from aset_pr_req_to history table for this PR record
                            $upfetch = mysqli_fetch_object(mysqli_query($con,"SELECT m.fullname FROM aset_pr_req_to h LEFT JOIN mstr_emp m ON h.req_to = m.id WHERE h.pr_id = '$refid' AND h.status = '1' ORDER BY h.id DESC LIMIT 1"));

                            if ($upfetch && !empty($upfetch->fullname)) {
                                $data = "Approved By $upfetch->fullname";
                            } else {
                                $data = "Approved by other"; // fallback if no match
                            }

                        } else {
                            $data = ($stat == 0 || $stat == 2)
                                ? payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subproj_id, $dept_id, $request_amount, $created_by, $table, $fieldname, $dtlsapprovercol, $refcolmn, $refid, $refid, $hstg_nm, $orgn_id)
                                : statuswithother($con, $table, $fieldname, $rec_id, $stat, $dtlsapprovercol, $refcolmn);
                        }
                    ?>
                 <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></td></span>
                 <?php
                    $id = $fetch->xid;
                    $query = mysqli_query($con,"SELECT x.* FROM aset_pr x WHERE x.id = '$id' AND x.status = 1 ORDER BY x.id DESC LIMIT 1");
                    $fetch_position = mysqli_fetch_object( $query);
                    if($fetch->xstatus == 1){
                    $date = date('d-m-Y',strtotime($fetch_position->created_on));
                    }else{
                        $date = '';
                    }
                ?>
                <td><?php echo $date;?></td>
                <td nowrap>
                    <?php if (in_array($fetch_ass_data->xstatus, ["0", "3"])) { ?>
                        <a href="procurement_edit.php?id=<?php echo $fetch_ass_data->xid; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs mb-1 mr-1">
                            <b>Edit</b>
                        </a>
                    <?php } ?>

                    <a href="procurement_view.php?id=<?php echo $fetch_ass_data->xid; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs mb-1">
                        <b>View</b>
                    </a>
                </td>
               </tr>
           <?php } }else{ ?>
             <tr>
                <td><?php echo $sl++; ?></td>
                <td><?php echo $fetch->aset_pr_no; ?></td>
                <td><?php echo date('d-m-Y H:i:s A', strtotime($fetch->created_on)); ?></td>
                <?php 
                       $id=$fetch->xid;
                        $query1 = mysqli_query($con,"SELECT x.id,x.req_by,y.fullname FROM aset_pr x, mstr_emp y WHERE x.id = '$id' AND x.req_by = y.id");
                        $fetch_name = mysqli_fetch_object( $query1);
                        ?>
                <td><?php echo $fetch_name->fullname; ?></td>
                <?php 
                       $id=$fetch->xid;
                      $query2 = mysqli_query($con,"SELECT x.id,x.last_id,x.req_for,y.fullname FROM aset_pr_to x, mstr_emp y WHERE x.last_id = '$id' AND x.req_for = y.id");
                      $fetch_name1 = mysqli_fetch_object( $query2);
                        ?>
                <td><?php echo $fetch_name1->fullname; ?></td>
                <td width='100px'>
                    <?php
                    $id = $fetch->xid; // Assuming $fetch->xid is sanitized and safe
                    $qry = "SELECT x.*, y.name, z.pr_id, z.amount 
                            FROM aset_pr_detail as x 
                            LEFT JOIN aset_item_creation as y ON x.aset_name = y.id 
                            LEFT JOIN aset_pr_req_to as z ON x.last_id = z.pr_id 
                            WHERE z.pr_id = '$id' 
                            GROUP BY x.id";
                    
                    $query2 = mysqli_query($con, $qry);
                    $j = 1;
                    $output = ''; // Initialize an empty string to accumulate the output
                    
                    while ($ftch_dtl = mysqli_fetch_object($query2)) {
                        $output .= $j++ . '. ' . htmlspecialchars($ftch_dtl->name) . '<br>';
                    }
                    
                    echo $output; // Output the accumulated result
                    ?>
                </td>
                <td><?php echo $fetch->pname;?></td>
                <td><?php echo $fetch->spname;?></td>
                <td><?php echo $fetch->godown; ?></td>
                <td>
                   <?php
                      $stage_no  = $fetch->stage_no;
                      $stat      = $fetch->xstatus;
                      $url       = 'asset/asset_panel/procurement_new/procurement_list.php';
                      $menuid    = getMenuById($con,$url);// provide menu id
                      $table     = "aset_pr_req_to";//details table name
                      $fieldname = "pr_id";// parent id coulmn name in details table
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
                      <b style="<?php echo $color; ?>"><?php echo $status; ?></b></td>
                <td>
                   <?php
                        // $empid = $fetch->req_by; 
                        $url = "asset/asset_panel/procurement_new/procurement_list.php";
                        $menuid = getMenuById($con, $url);
                        $stage_no= $fetch->xstage;
                        $stat = $fetch->xstatus;
                        $prj_id = $fetch->project;
                        $subproj_id = $fetch->sub_prj;
                        $created_by= $fetch->xreqby;
                        $dept_id= getdeptid($con,$created_by);
                        $request_amount = $fetch->amount;
                        $rec_id = $fetch->xid;
                        $orgn_id = $fetch->organization_id;
                        $table = "aset_pr_req_to";  /// history table
                        $fieldname = "pr_id"; // parent id column name in details table
                        $refid = $fetch->xid; // parent id of main table
                        $getfield  = "stage_remark"; /// status remark
                        $refcolmn  = "status";  ///// history table status colunm name
                        $dtlsapprovercol = "req_to";  //// approver id colunm name in history table
                        $hstg_nm = "stage_no"; 
                        if ($stat == 1) { 
                        // Fetch the latest approver from aset_pr_req_to history table for this PR record
                            $upfetch = mysqli_fetch_object(mysqli_query($con,"SELECT m.fullname FROM aset_pr_req_to h LEFT JOIN mstr_emp m ON h.req_to = m.id WHERE h.pr_id = '$refid' AND h.status = '1' ORDER BY h.id DESC LIMIT 1"));

                            if ($upfetch && !empty($upfetch->fullname)) {
                                $data = "Approved By $upfetch->fullname";
                            } else {
                                $data = "Approved by other"; // fallback if no match
                            }

                        } else {
                            $data = ($stat == 0 || $stat == 2)
                                ? payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subproj_id, $dept_id, $request_amount, $created_by, $table, $fieldname, $dtlsapprovercol, $refcolmn, $refid, $refid, $hstg_nm, $orgn_id)
                                : statuswithother($con, $table, $fieldname, $rec_id, $stat, $dtlsapprovercol, $refcolmn);
                        }
                    ?>
                 <span ><b><?php echo $data; ?></b></td></span>
                 <?php
                    // $id = $fetch->xid;
                    // $query = mysqli_query($con,"SELECT x.* FROM aset_pr x WHERE x.id = '$id' AND x.status = 1 ORDER BY x.id DESC LIMIT 1");
                    // $fetch_position = mysqli_fetch_object( $query);
                    // if($fetch->xstatus == 1){
                    // $date = date('d-m-Y',strtotime($fetch_position->created_on));
                    // }else{
                    //     $date = '';
                    // }

                    $query = mysqli_query($con,"SELECT x.id,x.pr_id,x.req_to,x.date,y.fullname FROM aset_pr_req_to x, mstr_emp y WHERE x.pr_id = '$id' AND x.req_to = y.id ORDER BY x.id DESC LIMIT 1");
                    $fetch_position = mysqli_fetch_object( $query);
                    if($fetch->xstatus == 1){
                    $date = date('d-m-Y',strtotime($fetch_position->date));
                    }else{
                        $date = '';
                    }
                ?>
                <td><?php echo $date;?></td>
                <td nowrap>
                    <?php if (in_array($fetch_ass_data->xstatus, ["0", "3"])) { ?>
                        <a href="procurement_edit.php?id=<?php echo $fetch_ass_data->xid; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs mb-1 mr-1">
                            <b>Edit</b>
                        </a>
                        <a href="procurement_view.php?id=<?php echo $fetch_ass_data->xid; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs mb-1">
                        <b>View</b>
                        </a>
                    <?php } ?>

                    <a href="procurement_view.php?id=<?php echo $fetch_ass_data->xid; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs mb-1">
                        <b>View</b>
                    </a>
                </td>
               </tr>
                <?php } } }?>
                  </tbody>
               </table>
            </div>
         </div>
      </div>
   </div>               
<?php
}
$html = ob_get_contents();
ob_end_clean();
$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8'); // By Jitendra
$stylesheet = '<style>.table td, .table th {
        font-size: 11px;
    }
.bordn{
  border-bottom:none;
}</style>';
$mpdf->WriteHTML($stylesheet,1);
// send the captured HTML from the output buffer to the mPDF class for processing.
$mpdf->WriteHTML($html, 2);
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output('Procurement.pdf', 'D'); 
exit;
?>