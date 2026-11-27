<?php
session_start();
require_once('../../config.php');
include_once("../../mpdf/mpdf/mpdf.php");
include_once('../../approvalmatrixfunction.php');
if(isset($_GET['tabValue'])) {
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

$mpdf->SetHTMLHeader('
<div style="text-align: center; font-weight: 500;">
    <h4 colspan="7" align="center">Godown List Pdf</h4>
</div>');
$mpdf->setFooter('{PAGENO}'); 
ob_start();
?> 
<div id="page_print">
     <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <table border="1" cellpadding="10" cellspacing="5" style="border-collapse: collapse;font-family: Arial;">
                      <tr bgcolor="#bce8f1;">
                         <th id="id" class="sorting">Slno</th>
                         <th id="godown" class="text-center sorting">Godown Name</th>
                         <th id="godownty" class="text-center sorting">Godown Type</th>
                         <th id="godownin" class="text-center sorting">Godown Incharge</th>
                         <th id="godownman" class="text-center sorting">Manager</th>
                         <th id="godownkeep" class="text-center sorting">Storekeeper</th>
                         <th id="cretb" class="text-center sorting">Created By</th>
                         <th id="cret" class="text-center sorting">Created On</th>
                         <th id="stat" class="text-center sorting">Status</th>
                         <th id="pend" class="text-center sorting">Pending with</th>
                      </tr>
                  </thead>
                  <tbody>
                    <?php
                    $sl=1;
                    $tabId = $_GET["tabValue"];
                    $query = $_GET["query"];
                    $search_input_all = $_GET['search_input_all'];
                    $sortby =  " ORDER BY x.`id` DESC";
                    $wherecon = "";
                   if ($_GET["godown"] == '') {
                    $wherecon .="";
                   }else{
                    $wherecon .=" AND x.id = '".$_GET["godown"]."' ";
                   }
                   if ($_GET["godowntype"] == '') {
                    $wherecon .="";
                   }else{
                    $wherecon .=" AND x.godown_type = '".$_GET["godowntype"]."' ";
                   }
                    if ($_GET["godownincharge"] == '') {
                        $wherecon .= "";
                    } else {
                        $wherecon .=" AND x.godown_incharge = '".$_GET["godownincharge"]."' ";
                    }
                    if ($_GET["godownmanager"] == '') {
                        $wherecon .= "";
                    } else {
                        $wherecon .=" AND x.godown_mngr = '".$_GET["godownmanager"]."' ";
                    }
                    if ($_GET["godownkeeper"] == '') {
                        $wherecon .= "";
                    } else {
                        $wherecon .=" AND x.godown_keeper = '".$_GET["godownkeeper"]."' ";
                   
                    }if ($_GET["createby"] == '') {
                        $wherecon .= "";
                    }else {
                        $wherecon .=" AND x.created_by = '".$_GET["createby"]."' ";
                    }
                    if ($_GET["status"] == '') {
                        $wherecon .= "";
                    }else {
                        $wherecon .=" AND x.status = '".$_GET["status"]."' ";
                    }
                    
                    if ($_GET["fromDate"] && $_GET["toDate"]) {
                        $fdate = str_replace('/', '-', $_GET["fromDate"]);
                        $tdate = str_replace('/', '-', $_GET["toDate"]);  
                        $date1 = date("Y-m-d", strtotime($fdate));
                        $date2 = date("Y-m-d", strtotime($tdate));
                        $wherecon .="  AND DATE(x.created_on) BETWEEN '$date1' AND '$date2' ";
                        //echo "$wherecon";exit;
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
                                    // break;
                                }
                            }
                            if (!$is_date) {
                                $query .= " AND (x.inventory_name LIKE '%" . $search_input_all . "%' || a.fullname LIKE '%" . $search_input_all . "%' || b.fullname LIKE '%" . $search_input_all . "%' || c.fullname LIKE '%" . $search_input_all . "%' || y.fullname LIKE '%" . $search_input_all . "%' || z..mstr_type_name LIKE '%" . $search_input_all . "%')";


                            }
                        }


    $query.= $wherecon;
    $query.=$sortby;
    $result =mysqli_query($con,$query);
                   
      while ($fetch = mysqli_fetch_object($result)) {
       //echo"<pre>";print_r($fetch);exit;

            $qry = mysqli_query($con,"SELECT parent_name,mstr_type_name FROM master_type_dtls WHERE id=$fetch->godown_type AND parent_name='master-godowntype'");
                $qry1 = mysqli_fetch_object($qry);
                $godown =  $qry1->mstr_type_name;
        
            $id = $fetch->xid;
            $query1 = mysqli_query($con, "SELECT x.*,y.fullname FROM prj_inventory x, mstr_emp y WHERE x.id = '$id' AND x.godown_incharge = y.id");
            $fetch_name = mysqli_fetch_object($query1);
            $godown_in = $fetch_name->fullname;

            $id = $fetch->xid;
            $query = mysqli_query($con, "SELECT x.*,y.fullname FROM prj_inventory x, mstr_emp y WHERE x.id = '$id' AND x.godown_mngr = y.id");

            $fetch_name = mysqli_fetch_object($query);
            $godown_man = $fetch_name->fullname;

            $id = $fetch->xid;
            $query = mysqli_query($con, "SELECT x.*,y.fullname FROM prj_inventory x, mstr_emp y WHERE x.id = '$id' AND x.godown_keeper = y.id");

            $fetch_name = mysqli_fetch_object($query);
            $godown_keep = $fetch_name->fullname;

            if($tabId == '0') {
            $url = 'master/manage_godown/pendinggodown.php';
            $menuid = getMenuById($con,$url);
            $stage_no=$fetch->stage;
            $stat = $fetch->status;
            $createddate = $fetch->created_on;
            $created_by=$fetch->created_by;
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
                     <td><?php echo $fetch->inventory_name; ?></td>
                     <td><?php echo $godown; ?></td>
                     <td><?php echo $godown_in; ?></td>
                     <td><?php echo $godown_man; ?></td>
                     <td><?php echo $godown_keep; ?></td>
                     <td><?php echo $fetch->created; ?></td>
                     <td><?php echo $fetch->created_on; ?></td>
                     <td><?php
                          $stage_no  = $fetch->stage;
                          $stat      = $fetch->status;
                          $url       = 'master/manage_godown/pendinggodown.php';
                          $menuid    = getMenuById($con,$url);// provide menu id
                          $table     = "prj_inventory_histry";//details table name
                          $fieldname = "inventory_id";// parent id coulmn name in details table
                          $refid     = $fetch->xid;//parent id of main table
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
                <td><?php
                     $empid = $fetch->created_by; 
                     $url = "master/manage_godown/pendinggodown.php";
                     $menuid = getMenuById($con, $url);
                     $deptid = getdeptid($con, $empid);
                     $stage_no = $fetch->stage;
                     $stat = $fetch->status; 
                     //echo "<pre>";print_r($fetch);

                     if ($stat == 0 || $stat == 2) {
                         $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                         $color = 'color:Red';
                    } else {
                         $data = statuswithother($con, 'prj_inventory_histry', 'inventory_id', $fetch->xid, $stat, 'approved_by');
                         $color = 'color:Green';
                    } 
                ?>
             <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b>
                </td>
                  </tr>
                  <?php
                   $i++;    
                     } }else{ ?>
                    <tr>
                     <td><?php echo $sl++; ?></td>
                     <td><?php echo $fetch->inventory_name; ?></td>
                     <td><?php echo $godown; ?></td>
                     <td><?php echo $godown_in; ?></td>
                     <td><?php echo $godown_man; ?></td>
                     <td><?php echo $godown_keep; ?></td>
                     <td><?php echo $fetch->created; ?></td>
                     <td><?php echo $fetch->created_on; ?></td>
                     <td><?php
                          $stage_no  = $fetch->stage;
                          $stat      = $fetch->status;
                          $url       = 'master/manage_godown/pendinggodown.php';
                          $menuid    = getMenuById($con,$url);// provide menu id
                          $table     = "prj_inventory_histry";//details table name
                          $fieldname = "inventory_id";// parent id coulmn name in details table
                          $refid     = $fetch->xid;//parent id of main table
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
                <td><?php
                     $empid = $fetch->created_by; 
                     $url = "master/manage_godown/pendinggodown.php";
                     $menuid = getMenuById($con, $url);
                     $deptid = getdeptid($con, $empid);
                     $stage_no = $fetch->stage;
                     $stat = $fetch->status; 
                     //echo "<pre>";print_r($fetch);

                     if ($stat == 0 || $stat == 2) {
                         $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                         $color = 'color:Red';
                    } else {
                         $data = statuswithother($con, 'prj_inventory_histry', 'inventory_id', $fetch->xid, $stat, 'approved_by');
                         $color = 'color:Green';
                    } 
                ?>
             <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b>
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
$mpdf->Output('Godown List.pdf', 'D'); 
exit;
?>