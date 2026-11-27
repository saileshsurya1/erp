<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once("../../mpdf/mpdf/mpdf.php");
//require_once("../finance/html2pdf/html2pdf.class.php");
include_once('../../approvalmatrixfunction.php');
if(isset($_GET['tabValue'])) {
  $mpdf = $mpdf = new mPDF('c','', 0,'Arial',5,5,8,8,5,5,'P');
  $mpdf->setFooter('{PAGENO}');      
  ob_start();
   $sl=1;
   $created_by = $_SESSION['ERP_SESS_ID'];
   $sql = mysqli_query($con,"SELECT x.*,y.location_id,y.department_id,y.dept_head,y.reporting_person,z.designation,z.fullname FROM hr_wfh_emp_details x,hr_employee_service_register y,mstr_emp z WHERE x.srvc_reg_id=y.id AND x.mstr_emp_id=z.id ORDER BY id DESC");
   $result = $con->query($sql);
?>
 <style type='text/css'>
   table {
       border-collapse: collapse;
       font-size: 12px;
     }

     table, td, th {
       border: 1px solid lightgrey;
     }

     table>tbody>tr>td{
         padding-top: 15px !important;padding-bottom: 15px !important;
     }
</style>
 <div id="page_print">
     <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <table width="100%">
                   <thead class='bg-dark'>
                     <tr bgcolor="#bce8f1;" style="font-size:5%;">
                        <td colspan="15" align="center" ><strong >WFH LIST PDF REPORT</strong></td>
                     </tr>
                      <tr bgcolor="#bce8f1;">
                         <th style="width:5%;">S/N</th>
                         <th style="width:2%;">EMPLOYEE NAME</th>
                         <th style="width:2%;">DEPARTMENT</th>
                         <th class=>LOCATION</th>
                         <th class=>DEPARTMENT HEAD</th>
                         <th class=>REPORTING AUTHORITY</th>
                         <th class=>EMPLOYEE CODE</th>
                         <th class=>DESIGNATION</th>
                         <th class=>WFH FROM DATE</th>
                         <th class=>WFH TO DATE</th>
                         <th class=>RAISED BY </th>
                         <th class=>RAISED DATE</th>
                         <th class=>WFH STATUS</th>
                         <th class=>APPROVAL STATUS</th>
                         <th class=>OPERATIONS</th>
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
                        <td class="text-center viewp">
                          <a href="hr_wfh_view.php?id=<?php echo $row->id;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
                        <?php if($row->status == 0 && $row->created_by == $created_by){
                        echo  "<a href='hr_wfh_edit.php?id=$row->id' class='btn btn-info btn-xs fw-bolder'>Edit</a>" ;
                        }else if($row->appr_status == 3 && $row->created_by == $created_by){
                        echo  "<a href='hr_wfh_edit.php?id=$row->id' class='btn btn-info btn-xs fw-bolder'>Recheck</a>" ;
                        }?>
                        </td>
                     </tr>
                     <?php
                        $i++;    
                           } 
                        ?> 
                  </tbody>
               </table>
            </div>
         </div>
      </div>
   </div>               
<?php
 $html = ob_get_contents();
 ob_end_clean();
 $mpdf->WriteHTML($html);
 //$mpdf->Output('wfh_report_list'.time().'.pdf','I'); 
 $mpdf->Output('wfh_list'.time().'.pdf','D');
 exit();
?>
<?php
}
?>  