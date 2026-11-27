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
 $filename="wfh_report".time().".xls";
  header("Content-Disposition: attachment; filename=$filename"); 
  header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
  header("Expires: 0");
    ?>
    <table>
      <thead class="bg-dark">
         <tr><td colspan='14' align='center'><strong>WFH EXCEL REPORT</strong></td></tr>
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
         <th class="text-center viewp">OPERATIONS</th>
      </tr>
   </thead>
      <tbody>
      <?php
         $sl=1;
         $currentdt = date("Y-m-d");
         $created_by = $_SESSION['ERP_SESS_ID'];
         if($_GET['tabValue'] == '1'){
         $result = mysqli_query($con,"SELECT x.*,y.location_id,y.department_id,y.dept_head,y.reporting_person,z.designation,z.fullname,a.extension_dt,a.termination_dt FROM hr_wfh_emp_details x,hr_employee_service_register y,mstr_emp z,hr_wfh_reconcile_hist a WHERE x.srvc_reg_id=y.id AND x.mstr_emp_id=z.id AND x.id=a.wfh_id AND x.from_dt <= '$currentdt' AND x.to_dt >= '$currentdt' AND ((x.to_dt < a.extension_dt) OR (x.to_dt > a.termination_dt)) AND x.status=1 ORDER BY x.id DESC");
          }elseif($_GET['tabValue'] == '2'){
            $result = mysqli_query($con,"SELECT x.*,y.location_id,y.department_id,y.dept_head,y.reporting_person,z.designation,z.fullname FROM hr_wfh_emp_details x,hr_employee_service_register y,mstr_emp z WHERE x.srvc_reg_id=y.id AND x.mstr_emp_id=z.id AND x.from_dt > '$currentdt' AND x.to_dt > '$currentdt' ORDER BY x.id DESC");
          }

           while ($row = mysqli_fetch_object($result)) {
            //echo"<pre>";print_r($row);exit;
         ?>
      <tr>
         <td><?php echo $sl++; ?></td>
         <td><?php echo $row->fullname;?>
         </td>
         <td>
            <?php  
               $dept_id=$row->dept_id;
               $empdetailsm = mysqli_query($con, "SELECT y.dept_name,y.id as dept_id FROM `hr_department` y WHERE y.id='$dept_id' and y.id !=0");
               $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->dept_name;?>
         </td>
         <td><?php  
            $location_id=$row->loc_id;
            $empdetailsm = mysqli_query($con, "SELECT y.lname,y.id as loc_id FROM `hr_location` y WHERE y.id='$location_id' and y.id !=0");
            $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->lname;?>
         </td>
         <td><?php  
            $dept_head=$row->dep_head;
            $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$dept_head'");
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
         <td><?php  
            $createdby=$row->created_by;
            $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$createdby'");
              $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?></td>
         <td><?php echo $row->created_on; ?></td>
         <td><?php 
          ?>
             <?php
                $stage_no = $row->stage; 
                $stat = $row->status; 
                $url = 'hr/WFH/hr_wfh_list.php';
                $menuid = getMenuById($con,$url); // provide menu id
                $array =  payliststatus($con,$menuid,$stage_no,$stat);;
                $status = $array[0];
                $color = $array[1];
             ?>
             <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
         </td>
         <td>
            <?php
            $currentdt = date("Y-m-d");
            $from_dt= $row->from_dt;
            $to_dt = $row->to_dt;
            if($from_dt <= $currentdt && $to_dt >= $currentdt){
                echo "ACTIVE";
            }else{
                echo "CLOSED";
            }
            ?>
         </td>
         <td class="text-center viewp">
           <a href="hr_wfh_view.php?id=<?php echo $row->id;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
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