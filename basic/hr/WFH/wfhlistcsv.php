<?php
  header("Cache-Control: no-cache, must-revalidate");
  header("Content-type: application/x-msdownload");
  header('Content-Type: application/vnd.ms-excel');
  header('Content-Type: application/x-msexcel');
  require_once('../../auth.php');
  require_once('../../config.php');
  include_once('../../approvalmatrixfunction.php');

  if(isset($_GET['tabValue'])) {
   $tabid = $_GET['id'];
   //print_r($_GET); exit;
      //==============use function=========
 $filename="wfh_list".time().".xls";
 //print_r($filename);
  header("Content-Disposition: attachment; filename=$filename"); 
  header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
  header("Expires: 0");
?>
    <table>
      <thead class="bg-dark">
         <tr><td colspan='14' align='center'><strong>WFH LIST EXCEL REPORT</strong></td></tr>
         <tr>
            <th class=>S/N</th>
            <th class="invoicenum">EMPLOYEE NAME</th>
            <th class="text-center rwqno">DEPARTMENT</th>
            <th class="text-center pi">LOCATION</th>
            <th class="invoicenum">DEPARTMENT HEAD</th>
            <th class="text-center rwqno">REPORTING AUTHORITY</th>
            <th class="text-center rwqno">EMPLOYEE CODE</th>
            <th class="text-center status">DESIGNATION</th>
            <th class="text-center operations">WFH FROM DATE</th>
            <th class="text-center operations">WFH TO DATE</th>
            <th class="text-center operations">RAISED BY </th>
            <th class="text-center operations">RAISED DATE</th>
            <th class="text-center operations">WFH STATUS</th>
            <th class="text-center operations">APPROVAL STATUS</th>
         </tr>
      </thead>
      <tbody>
         <?php
            $sl=1;
            $created_by = $_SESSION['ERP_SESS_ID'];
            if($_GET['tabValue'] == '1'){
            $result = mysqli_query($con,"SELECT x.*,y.location_id,y.department_id,y.dept_head,y.reporting_person,z.designation,z.fullname FROM hr_wfh_emp_details x,hr_employee_service_register y,mstr_emp z WHERE x.srvc_reg_id=y.id AND x.mstr_emp_id=z.id ORDER BY id DESC");
            
            }elseif($_GET['tabValue'] == '2') {
            $result = mysqli_query($con,"SELECT x.*,y.location_id,y.department_id,y.dept_head,y.reporting_person,z.designation,z.fullname FROM hr_wfh_emp_details x,hr_employee_service_register y,mstr_emp z WHERE x.srvc_reg_id=y.id AND x.mstr_emp_id=z.id AND x.status='1' ORDER BY id DESC");
        
           }elseif($_GET['tabValue'] == '3'){
              $result = mysqli_query($con,"SELECT x.*,z.fullname,z.designation,y.lname, a.dept_name from hr_wfh_emp_details x, mstr_emp z,hr_location y, hr_department a WHERE x.mstr_emp_id=z.id AND x.loc_id=y.id AND x.dept_id=a.id AND ((x.`stage`= '0' AND (x.`status`= '0' OR x.`status`= '2')) OR (x.`reconcile_stage`= '0' AND (x.`reconcile_status`= '0' OR x.`reconcile_stage`= '2'))) GROUP BY x.unique_id ORDER BY id DESC");
            
            }elseif($_GET['tabValue'] == '4'){
              $result = mysqli_query($con,"SELECT x.*,y.location_id,y.department_id,y.dept_head,y.reporting_person,z.designation,z.fullname FROM hr_wfh_emp_details x,hr_employee_service_register y,mstr_emp z WHERE x.srvc_reg_id=y.id AND x.mstr_emp_id=z.id AND x.status='6' ORDER BY id DESC");
            
            }elseif($_GET['tabValue'] == '5'){
             $result = mysqli_query($con,"SELECT x.*,y.location_id,y.department_id,y.dept_head,y.reporting_person,z.designation,z.fullname FROM hr_wfh_emp_details x,hr_employee_service_register y,mstr_emp z WHERE x.srvc_reg_id=y.id AND x.mstr_emp_id=z.id AND x.status='3' ORDER BY id DESC");
            
            }elseif($_GET['tabValue'] == '6'){
               $currentdt = date("Y-m-d");
            $result = mysqli_query($con,"SELECT x.*,y.location_id,y.department_id,y.dept_head,y.reporting_person,z.designation,z.fullname from hr_wfh_emp_details x, hr_employee_service_register y,mstr_emp z WHERE x.srvc_reg_id=y.id AND x.mstr_emp_id=z.id AND x.to_dt > '$currentdt' AND x.stage ='11' ORDER BY x.id DESC");
            }
              while ($row = mysqli_fetch_object($result)) {
               //echo"<pre>";print_r($row);
            ?>
         <tr>
            <td><?php echo $sl++; ?></td>

            <td><?php echo $row->fullname;?></td>
            <td>
               <?php  
                  $dept_id=$row->dept_id;
                  $empdetailsm = mysqli_query($con, "SELECT y.dept_name,y.id as dept_id FROM `hr_department` y WHERE y.id='$dept_id' and id !=0");
                  $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->dept_name;?>
            </td>
            <td><?php  
               $location_id=$row->loc_id;
               $empdetailsm = mysqli_query($con, "SELECT y.lname,y.id as loc_id FROM `hr_location` y WHERE y.id='$location_id' and id !=0");
               $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->lname;?>
            </td>
            <td><?php  
               $dept_head=$row->dep_head;
               $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$dept_head'");
               //echo "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$dept_head'";
               $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?></td>
            <td><?php  
               $reporting_person=$row->ra;
               $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$reporting_person'");
               $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>
            </td>
            <td><?php echo $row->employee_id; ?></td>
            <td><?php echo $row->designation;?></td>
            <td><?php echo $row->from_dt; ?></td>
            <td><?php echo $row->to_dt; ?></td>
             <td>
              <?php
                  $table = "hr_wfh_msg_details"; //details table name
                  $fieldname = "wfh_id"; // parent id coulmn name in details table
                  $getfield = "stage_remark";
                  $refid = $row->id; //parent id of main table
                  $refcolmn = "app_status";
                  $stat = $row->status;
               if ($stat == '0') {
                   $status = 'Request Raised';
                   $color = 'color:Orange';
               } else {
                   $status =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn);
                   $color = 'color:blue';
               }
                  ?>
               <span style="<?php echo $color; ?>"><b><?php echo $status; ?></b></span>
                   </td>
            <td><?php  
               $createdby=$row->created_by;
               $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$createdby'");
                 $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?></td>
            <td><?php echo $row->created_on; ?></td>
            <td>
              <?php
                 $empid = $row->created_by;
                 $url = "hr/WFH/hr_wfh_list.php";
                 $menuid = getMenuById($con, $url);
                 $deptid = getdeptid($con, $empid);
                 $stage_no = $row->stage;
                 $stat = $row->status;
                 if ($stat == 0 || $stat == 2) {
                     $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                     $color = 'color:Red';
                 } else {
                     $data = statuswithother($con, 'hr_wfh_msg_details', 'wfh_id', $row->id, $stat, 'emp_name');
                     $color = 'color:Green';
                 } 
              ?>
         <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
          </td>
         </tr>
         <?php
               } 
            ?> 
      </tbody>
    </table>
  <?php 
  } 
  ?>