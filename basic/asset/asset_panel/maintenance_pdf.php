<?php
session_start();
require_once('../../config.php');
include_once('../../mpdf/mpdf/mpdf.php');
include_once('../../approvalmatrixfunction.php');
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
    <h4 colspan="7" align="center">Maintenance Request Pdf List</h4>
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
                       <th class="text-center sorting">Created On</th>
                       <th class="text-center sorting"> Req NO</th>
                       <th class="text-center sorting">Req By</th>
                       <th class="text-center sorting">Req Description</th>
                       <th class="text-center sorting">Status</th>
                       <th class="text-center sorting">Pending with</th>
                       <th class="text-center sorting">Operation</th>
                     </tr>
                  <tbody>
                  <?php
                        $search = $_GET['select_search'];
                        $tabId  = $_GET['intValue'];
                        $reqn = $_GET['reqno'];
                        $reqb = $_GET['reqby'];
                        $reqdesc = $_GET['reqdesc'];
                        $status = $_GET['status'];
                        $fromdate = $_GET['fromDate'];
                        $todate = $_GET['toDate'];
                        $query = $_GET["query"];
                        $search_input_all = $_GET['search_input_all'];
                        $sortby =  " GROUP BY x.asset_req_no ORDER BY x.id DESC";
                        $table = '';
                        $wherecon="";

                    if ($_GET["reqno"] == '') {
                        $wherecon .="";
                       }else{
                        $wherecon .=" AND x.asset_req_no = '".$_GET["reqno"]."' ";
                       }
                       if ($_GET["reqby"] == '') {
                        $wherecon .="";
                       }else{
                        $wherecon .=" AND z.fullname = '".$_GET["reqby"]."' ";
                       }
                       if ($_GET["reqdesc"] == '') {
                        $wherecon .="";
                       }
                       else{
                        $wherecon .=" AND a.fieldname = '".$_GET["reqdesc"]."' ";
                       }
                       if ($_GET["status"] == '') {
                        $wherecon .="";
                       }else{
                        $wherecon .=" AND x.appr_status = '".$_GET["status"]."' ";
                       }
                    
                    if ($_GET["fromDate"] && $_GET["toDate"]) {
                        $fdate = str_replace('/', '-', $_GET["fromDate"]);
                        $tdate = str_replace('/', '-', $_GET["toDate"]);  
                        $date1 = date("Y-m-d", strtotime($fdate));
                        $date2 = date("Y-m-d", strtotime($tdate));
                        $wherecon .="AND date(x.created_on) BETWEEN '$date1' AND '$date2'";

                    }

                    if ($search_input_all != '') {
                        $possible_formats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD', 'YYYY-MM-DD'];
                        $is_date = false;
                        foreach ($possible_formats as $format) {
                            $date = DateTime::createFromFormat($format, $search_input_all);
                            if ($date !== false && !array_sum($date::getLastErrors())) {
                                $search_input_all1 = $date->format('Y-m-d');
                                $query .= " AND DATE(a.created_on) = '" . $search_input_all1 . "'";
                                $is_date = true;
                                break;
                            }
                        }
                        if (!$is_date) {
                            $query .= " AND (x.asset_req_no LIKE '%" . $search_input_all . "%' OR y.fullname LIKE '%" . $search_input_all . "%' OR a.feild_name LIKE '%" . $search_input_all . "%' OR x.created_on LIKE '%" . $search_input_all . "%')";
                        }
                    }

                    $query.= $wherecon;
                    $query.=$sortby;
                    $result =mysqli_query($con,$query);
                  //     if($tabId== '10') {
                  //       if($_GET['fromDate'] !='' || $_GET['toDate'] !='' || $_GET['spname'] !='' || $_GET['pname'] !=''){
                  //       $sql=mysqli_query($con,"SELECT x.*,x.id as xid,x.appr_status as xstatus,x.stage_no as xstage,x.date as xdate,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z,aset_stock_entry w WHERE x.req_by = y.id AND z.req_id = x.id AND x.asset_id = w.auto_serial AND w.asset_type = 'User' $wherecon GROUP BY x.asset_req_no ORDER BY x.id DESC");
                  //     }else{
                  //       $sql=mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.appr_status as xstatus,x.stage_no as xstage,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z,aset_stock_entry w WHERE x.req_by = y.id AND z.req_id = x.id AND x.asset_id = w.auto_serial AND w.asset_type = 'User' GROUP BY x.asset_req_no ORDER BY x.id DESC");
                  //     }
                  //   }
                  //   else if($tabId == '11'){
                  //         if($_GET['fromDate'] !='' || $_GET['toDate'] !='' || $_GET['spname'] !='' || $_GET['pname'] !=''){
                  //       $sql=mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.appr_status as xstatus,x.stage_no as xstage,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z,aset_stock_entry w WHERE x.req_by = y.id AND z.req_id = x.id AND x.asset_id = w.auto_serial AND w.asset_type = 'Admin' $wherecon GROUP BY x.asset_req_no ORDER BY x.id DESC");
                  //     }else{
                  //       $sql=mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.appr_status as xstatus,x.stage_no as xstage,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z,aset_stock_entry w WHERE x.req_by = y.id AND z.req_id = x.id AND x.asset_id = w.auto_serial AND w.asset_type = 'Admin' GROUP BY x.asset_req_no ORDER BY x.id DESC");
                  //     }

                  //         }
                  //   else if($tabId== '0'){
                  //      // $sessionid = $_SESSION['ERP_SESS_ID'];
                  //      // $url = 'asset/asset_panel/maintenance_list.php';
                  //      // $menuid = getMenuById($con,$url);
                  //      // $totl = gettotal_pendingcount($con,'aset_req_details','status','stage_no',$menuid,'','req_by','aset_req_to');
                  //      // if($totl[0]>0) {
                  //      //     $peding_stg = " x.`stage_no`= '$totl[1]' AND (x.`status`= '0' OR x.`status`= '2') ";
                  //     if($_GET['fromDate'] !='' || $_GET['toDate'] !='' || $_GET['spname'] !='' || $_GET['pname'] !=''){
                  //       $sql = mysqli_query($con,"SELECT x.*,x.id as xid,x.appr_status as xstatus,x.stage_no as xstage,x.date as xdate,x.req_by as xreqby,y.*,z.fullname  FROM aset_req_details x, aset_req_to y , mstr_emp z WHERE x.id = y.req_id AND x.req_by = z.id ".$wherecon." AND (x.`appr_status`= '0' OR x.`appr_status`= '2') GROUP BY x.asset_req_no ORDER BY x.id DESC");
                  //     //}
                  // }else{
                  //        $sql = mysqli_query($con,"SELECT x.*,x.id as xid,x.appr_status as xstatus,x.stage_no as xstage,x.date as xdate,x.req_by as xreqby,y.*,z.fullname  FROM aset_req_details x, aset_req_to y , mstr_emp z WHERE x.id = y.req_id AND x.req_by = z.id AND (x.`appr_status`= '0' OR x.`appr_status`= '2') GROUP BY x.asset_req_no ORDER BY x.id DESC");
                  //     }

                  //   }else{
                  //      if($_GET['fromDate'] !='' || $_GET['toDate'] !='' || $_GET['spname'] !='' || $_GET['pname'] !=''){
                  //       $sql = mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.appr_status as xstatus,x.stage_no as xstage,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z,aset_stock_entry w WHERE x.req_by = y.id AND z.req_id = x.id AND x.asset_id = w.auto_serial AND x.appr_status='$tabId' $wherecon GROUP BY x.asset_req_no ORDER BY x.id DESC");
                  //     }else{
                  //        $sql = mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.appr_status as xstatus,x.stage_no as xstage,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z,aset_stock_entry w WHERE x.req_by = y.id AND z.req_id = x.id AND x.asset_id = w.auto_serial AND x.appr_status='$tabId' GROUP BY x.asset_req_no ORDER BY x.id DESC");
                  //     }

                  //   }
            $i=1;
            while ($fetch = mysqli_fetch_object($result)) {
                if($tabId == 0){
                    $url       = 'asset/asset_panel/maintenance_list.php';
                    $menuid    = getMenuById($con, $url); // provide menu id
                    $stage_no=$fetch->xstage;
                    $stat = $fetch->xstatus;
                    $createddate = $fetch->created_on;
                    $created_by=$fetch->xreqby;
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
                    <td><?php echo $i++; ?></td>
                    <td><?php echo $fetch->xdate; ?></td>
                    <td><?php echo $fetch->asset_req_no; ?></td>
                    <td><?php echo $fetch->fullname; ?></td>
                    <td>
                    <?php
                    $id = $fetch->xid;
                    $qry = "SELECT x.*,y.aset_id, y.feild_name FROM aset_req_details as x 
                            LEFT JOIN aset_feild_entry_maintain as y ON x.id = y.aset_id 
                            WHERE y.aset_id = '$id'";
                           
                    $query2 = mysqli_query($con, $qry);
                    $j = 1;
                    $desc = '';

                    while ($ftch_dtl = mysqli_fetch_object($query2)) {
                        $desc .= '<b>' . $j++ . '.</b> ' . $ftch_dtl->feild_name . '<br>';
                    }  
                    echo $desc;
                        ?>
                </td>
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
           <?php } }else {?>
            <tr>
                    <td><?php echo $i++; ?></td>
                    <td><?php echo $fetch->xdate; ?></td>
                    <td><?php echo $fetch->asset_req_no; ?></td>
                    <td><?php echo $fetch->fullname; ?></td>
                    <td>
                    <?php
                    $id = $fetch->xid;
                    $qry = "SELECT x.*,y.aset_id, y.feild_name FROM aset_req_details as x 
                            LEFT JOIN aset_feild_entry_maintain as y ON x.id = y.aset_id 
                            WHERE y.aset_id = '$id'";
                           
                    $query2 = mysqli_query($con, $qry);
                    $j = 1;
                    $desc = '';

                    while ($ftch_dtl = mysqli_fetch_object($query2)) {
                        $desc .= '<b>' . $j++ . '.</b> ' . $ftch_dtl->feild_name . '<br>';
                    }  
                    echo $desc;
                        ?>
                </td>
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
                 <?php } } ?>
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
$mpdf->Output('Maintenance Request.pdf', 'D'); 
exit;
?>