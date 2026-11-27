<?php
  require_once('../../auth.php');
require_once('../../config.php');
include_once("../../mpdf/mpdf/mpdf.php");
//require_once("../finance/html2pdf/html2pdf.class.php");
include_once('../../approvalmatrixfunction.php');
if(isset($_GET['tabValue'])) {   //print_r($_POST); exit;
     $mpdf = $mpdf = new mPDF('c','', 0,'Arial',5,5,8,8,5,5,'P');
     $mpdf->setFooter('{PAGENO}');      
     ob_start();
     $sl=1;
      $currentdt = date("Y-m-d");
      $created_by = $_SESSION['ERP_SESS_ID'];
      $sql = mysqli_query($con,"SELECT x.*,y.location_id,y.department_id,y.dept_head,y.reporting_person,z.designation,z.fullname,a.extension_dt,a.termination_dt FROM hr_wfh_emp_details x,hr_employee_service_register y,mstr_emp z,hr_wfh_reconcile_hist a WHERE x.srvc_reg_id=y.id AND x.mstr_emp_id=z.id AND x.id=a.wfh_id AND x.from_dt <= '$currentdt' AND x.to_dt >= '$currentdt' AND ((x.to_dt < a.extension_dt) OR (x.to_dt > a.termination_dt)) AND x.status=1 ORDER BY id DESC");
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
                        <td colspan="15" align="center" ><strong >WFH PDF REPORT</strong></td>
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
                                 $currentdt = date("Y-m-d");
                                 $created_by = $_SESSION['ERP_SESS_ID'];
                                 if($_GET['tabValue'] == '1'){
                                 $result = mysqli_query($con,"SELECT x.*,y.location_id,y.department_id,y.dept_head,y.reporting_person,z.designation,z.fullname,a.extension_dt,a.termination_dt FROM hr_wfh_emp_details x,hr_employee_service_register y,mstr_emp z,hr_wfh_reconcile_hist a WHERE x.srvc_reg_id=y.id AND x.mstr_emp_id=z.id AND x.id=a.wfh_id AND x.from_dt <= '$currentdt' AND x.to_dt >= '$currentdt' AND ((x.to_dt < a.extension_dt) OR (x.to_dt > a.termination_dt)) AND x.status=1 ORDER BY id DESC");
                              }elseif($_GET['tabValue'] == '2'){
                                 $result = mysqli_query($con,"SELECT x.*,y.location_id,y.department_id,y.dept_head,y.reporting_person,z.designation,z.fullname FROM hr_wfh_emp_details x,hr_employee_service_register y,mstr_emp z WHERE x.srvc_reg_id=y.id AND x.mstr_emp_id=z.id AND x.from_dt > '$currentdt' AND x.to_dt > '$currentdt' ORDER BY x.id DESC");
                              }
         
                                   while ($row = mysqli_fetch_object($result)) {
                                 ?>
                              <tr>
                                 <td><?php echo $sl++; ?></td>
                                 <td><?php echo $row->fullname;?>
                                 </td>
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
 //$mpdf->Output('Target_list'.time().'.pdf','I'); 
 $mpdf->Output('wfh_report'.time().'.pdf','D');
 exit();
?>
<?php
}
?>  