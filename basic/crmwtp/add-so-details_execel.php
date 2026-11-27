<?php
  header("Cache-Control: no-cache, must-revalidate");
  header("Content-type: application/x-msdownload");
  header('Content-Type: application/vnd.ms-excel');
  header('Content-Type: application/x-msexcel');
  require_once('../auth.php');
  require_once('../config.php');
  include_once('../approvalmatrixfunction.php');

  if(isset($_GET['so_type'])) {
      $sessionid = $_SESSION['ERP_SESS_ID'];
      $created_by = $_SESSION['ERP_SESS_ID'];
      $fromDate = $_GET["fromDate"];
      $toDate = $_GET["toDate"];
      $c_name = $_GET["c_name"];
      $o_name = $_GET["o_name"];
      $Processed_by = $_GET["Processed_by"];
      $so_no = $_GET["so_no"];
      $status = $_GET["status"];
      $so_type =$_GET["so_type"];
      $search_input_all=$_GET["search_input_all"];
      $query =$_GET["query"];

      if ($fromDate != '' && $toDate != '') {
          $query .= " AND DATE(x.created_at) BETWEEN '$fromDate' AND '$toDate' ";
      }

      if ($status != '') {
          $query .= " AND  x.`po_status` IN ($status) ";
      }

      if ($Processed_by != '') {
          $query .= " AND x.created_by ='$Processed_by' ";
      }

      if ($c_name != '') {
          $query .= " AND x.customer ='$c_name' ";
      }

      if ($o_name != '') {
          $query .= " AND x.organisation ='$o_name' ";
      }

      if ($so_no != '') {
          $query .= " AND x.ref_id ='$so_no' ";
      }

      if ($search_input_all != '') {
        $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
          $is_date = false;
          foreach ($possible_formats as $format) {
            
              $date = DateTime::createFromFormat($format, $search_input_all);
              if ($date !== false) {
                  $search_input_all1 = $date->format('Y-m-d');
                  $query .= " AND DATE(x.created_at) = '" . $search_input_all1 . "'";
                  $is_date = true;
                  break;
              }
          }
          if (!$is_date) {
              $query .= " AND (c.companynm LIKE '%" . $search_input_all . "%' || x.po_amount LIKE '%" . $search_input_all . "%' || o.organisation LIKE '%" . $search_input_all . "%' || x.id LIKE '%" . $search_input_all . "%' || x.ref_id LIKE '%" . $search_input_all . "%'|| z.`fullname` LIKE '%" . $search_input_all . "%')";
          }
      }

      $short_by =" ORDER BY x.id DESC";
      $query .= $short_by;
      
      $result = mysqli_query($con, $query); 
      
 $filename="SO_ Details_Excel".time().".xls";
  header("Content-Disposition: attachment; filename=$filename"); 
  header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
  header("Expires: 0");
?>
    <table  border="1">
      <thead class="bg-dark">
         <tr><td colspan='11' ><h2><b><center>SO Details Excel</center></b></h2></td></tr>
          <tr>
            <th class="sn">SN</th>
            <th class="invoicenum px-2">Date</th>
            <th class="invoicenum px-2">SO NO</th>
            <th class="invoicenum px-2">Processed By</th>
            <th class="text-center operations px-2">Customer</th>
            <th class="text-center operations px-2">Organisation</th>
            <th class="text-center operations px-2">SO Amount</th>
            <th class="text-center sorting">Status</th>
            <th class="text-center sorting">Created on</th>
            <th class="text-center sorting">Stage</th>
            <th class="text-center sorting">Action</th>
         </tr>
      </thead>
      <tbody>
               <?php
                  $i=1;
                  $j=1;
                    $url = "crmwtp/add_so_details.php";
                    $menuid = getMenuById($con, $url);
                      while ($fetch = mysqli_fetch_object($result)) {
                        $sessionid = $_SESSION['ERP_SESS_ID'];
                        $stat = $fetch->po_status;
                        $stage_no = $fetch->stage;
                        $dt = $fetch->created_at;
                        $datefomat = getdateformat($con); //D-M-Y
                        $dts = date($datefomat, strtotime($dt));
                        $table = "crmwtp_po_details_history";
                        $fieldname = "so_id";
                        $refid = $fetch->id;
                        $refcolmn = "app_status";
                        $getfield = "stage_remark";
                        $empid = $fetch->created_by;
                        $deptid = getdeptid($con, $empid);
                        $approver_array = array();
                        $project_id = '';
                        $subproj_id = '';
                        $request_amount ='';
                        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                        $approver_array[] = $employeeid;   
                        //for status...                            
                            if ($stat == '0') {
                                $status = 'Raised';
                            } else {
                                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                            }
                          //for stage...
                             if ($stat == 0 || $stat == 2) {
                                  $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                 
                              } else {
                                  $data = statuswithother($con, 'crmwtp_po_details_history', 'so_id', $fetch->id, $stat, 'action_by');
                              }  
                if ($so_type == 'pending'){
                  $approver_values = explode(',', $approver_array[0]);
                  if (in_array($sessionid, $approver_values) ) {   
                  ?>
                       <tr>
                          <td><?php echo $i++; ?></td>
                          <td><?php echo $fetch->date; ?></td>
                          <td><?php echo $fetch->ref_id; ?></td>
                          <td><?php echo $fetch->fullname; ?></td>
                          <td><?php echo $fetch->companynm; ?></td>
                          <td><?php echo $fetch->organisation; ?></td>
                          <td><?php echo $fetch->po_amount; ?></td>
                          <td>
                              <?php if ($stat == '0'): ?>
                                  <span style="color:#cf8e09"><b><?php echo $status; ?></b></span>
                              <?php elseif ($stat == '6'): ?>
                                  <span style="color:red"><b><?php echo $status; ?></b></span>
                              <?php elseif ($stat == '3'): ?>
                                  <span style="color:#a74402"><b><?php echo $status; ?></b></span>
                              <?php elseif ($stat == '1'): ?>
                                  <span style="color:#419f0f"><b><?php echo $status; ?></b></span>
                              <?php else: ?>
                                  <span style="color:#696cff"><b><?php echo $status; ?></b></span>
                              <?php endif; ?>
                          </td>
                          <td><?php echo $fetch->created_at;?></td>
                          <td>
                              <?php if ($stat == '0'): ?>
                                  <span style="color:#cf8e09"><b><?php echo $data; ?></b></span>
                              <?php elseif ($stat == '6'): ?>
                                  <span style="color:red"><b><?php echo $data; ?></b></span>
                              <?php elseif ($stat == '3'): ?>
                                  <span style="color:#a74402"><b><?php echo $data; ?></b></span>
                              <?php elseif ($stat == '1'): ?>
                                  <span style="color:#419f0f"><b><?php echo $data; ?></b></span>
                              <?php else: ?>
                                  <span style="color:#696cff"><b><?php echo $data; ?></b></span>
                              <?php endif; ?>
                          </td>
                          <td nowrap=""> 
                              <a href="new_view_podetails_list.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                          </td>
                       </tr>
                  <?php
                     } 
                   }else{?>
                        <tr>
                          <td><?php echo $j++; ?></td>
                          <td><?php echo $fetch->date; ?></td>
                          <td><?php echo $fetch->ref_id; ?></td>
                          <td><?php echo $fetch->fullname; ?></td>
                          <td><?php echo $fetch->companynm; ?></td>
                          <td><?php echo $fetch->organisation; ?></td>
                          <td><?php echo $fetch->po_amount; ?></td>
                          <td>
                              <?php if ($stat == '0'): ?>
                                  <span style="color:#cf8e09"><b><?php echo $status; ?></b></span>
                              <?php elseif ($stat == '6'): ?>
                                  <span style="color:red"><b><?php echo $status; ?></b></span>
                              <?php elseif ($stat == '3'): ?>
                                  <span style="color:#a74402"><b><?php echo $status; ?></b></span>
                              <?php elseif ($stat == '1'): ?>
                                  <span style="color:#419f0f"><b><?php echo $status; ?></b></span>
                              <?php else: ?>
                                  <span style="color:#696cff"><b><?php echo $status; ?></b></span>
                              <?php endif; ?>
                          </td>
                          <td><?php echo $fetch->created_at;?></td>
                          <td>
                              <?php if ($stat == '0'): ?>
                                  <span style="color:#cf8e09"><b><?php echo $data; ?></b></span>
                              <?php elseif ($stat == '6'): ?>
                                  <span style="color:red"><b><?php echo $data; ?></b></span>
                              <?php elseif ($stat == '3'): ?>
                                  <span style="color:#a74402"><b><?php echo $data; ?></b></span>
                              <?php elseif ($stat == '1'): ?>
                                  <span style="color:#419f0f"><b><?php echo $data; ?></b></span>
                              <?php else: ?>
                                  <span style="color:#696cff"><b><?php echo $data; ?></b></span>
                              <?php endif; ?>
                          </td>
                          <td nowrap=""> 
                              <a href="new_view_podetails_list.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                          </td>
                        </tr>
              <?php
               } } ?>
      </tbody>
    </table>
  <?php 
  } 
  ?>