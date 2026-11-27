<?php require_once('../../config.php'); ?>
<?php include('../../approvalmatrixfunction.php'); ?>
<?php require_once('../../auth.php');?>

<?php
  
  $emp = $_POST['emp'];
  $org = $_POST['org'];
  $dep = $_POST['dep'];
  $year = $_POST['year'];
  $month = $_POST['month'];
//   $tab = $_POST['tab_id'];
  ?>
  <!-- Data tables start-->
		<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
		<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
		<!--  Data tables end// -->
  <script>
            $(document).ready(function() { 
            $('#serach_table').DataTable();
          })
</script>
  
   <table class="table table-striped table-bordered table-hover w-100 table-one" id = "serach_table">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th class="sn">Sl No</th>
                                                <th class="text-center pi">Request Date</th>
                                                <th class="invoicenum">Employee name</th>
                                                <th class="text-center rwqno">Organization</th>
                                                <th class="text-center piinvoicedate">Department</th>
                                                <th class="text-center status">Year</th>
                                                <th class="text-center platform">Month</th>
                                                <th class="text-center engineversion">Leave Balance Forwarded</th>
                                                <th class="text-center operations">Leave balance</th>
                                                <th class="text-center viewp">No. of Leave Applied</th>
                                                <th class="text-center engineversion">Status</th>
                                                <th class="text-center operations">Pending With</th>
                                                <th class="text-center viewp">Operation</th>
                                            </tr>
                                        </thead>
                                        <tbody>
  
  <?php
    if($emp){
     $wherecon.=" AND a.emp_id ='".$emp."' ";
  }
  if($org)
  {
  $wherecon.=" AND a.org_id ='".$org."' ";
  }
  if($dep)
  {
  $wherecon.=" AND a.dep_id ='".$dep."' ";
  }
  if($year)
  {
  $wherecon.=" AND a.year ='".$year."' ";
  }
  if($month)
  {
  $wherecon.=" AND a.month ='".$month."' ";
  }
//   if($tab == 2){
//       $status = "(status = 2 OR status = 0)";
//      $query = ("SELECT a.*,b.date FROM hr_arrear_enrty a,hr_arrear_detail b where a.status = $status AND a.id = b.arrear_id ".$wherecon);
//   }else if($tab == 1){
//       $query = ("SELECT a.*,b.date FROM hr_arrear_enrty a,hr_arrear_detail b where a.id = b.arrear_id ".$wherecon);
//   }else if($tab == 4){
//       $query = ("SELECT a.*,b.date FROM hr_arrear_enrty a,hr_arrear_detail b where a.status = 5 AND a.id = b.arrear_id ".$wherecon);
//   }else if($tab == 3){
//       $query = ("SELECT a.*,b.date FROM hr_arrear_enrty a,hr_arrear_detail b where a.status = 1 AND a.id = b.arrear_id ".$wherecon);
//   }
    $query = ("SELECT a.*,b.date FROM hr_arrear_enrty a,hr_arrear_detail b where a.id = b.arrear_id ".$wherecon);
    $data_scarch = mysqli_query($con,$query); 
  ?>
  <?php
  $i =1;
  while($fetch=mysqli_fetch_object($data_scarch))
{
  ?>
                                            <tr>
                                                <td class="sn"><?php echo $i; ?></td>
                                                <td class="pi"><?php $new_date_created_on = date('d-m-y g:i A', strtotime($fetch->created_on)); echo $new_date_created_on ?></td>
                                                <td class="invoicenum"><?php  $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fetch->emp_id'");
                                                   $empdtls = mysqli_fetch_object($empdetails); echo $empdtls->fullname;?></td>
                                                <td class="rwqno">
                                                    <?php
                                                    $qry = mysqli_query($con, "SELECT x.id as empID, y.fullname as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type FROM hr_employee_service_register x, mstr_emp y, hr_department z, hr_location k,prj_organisation p WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$fetch->emp_id' 
                                       UNION (SELECT x.id as empID, x.emp_name as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_department z, hr_location k,prj_organisation p WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$fetch->emp_id');");
                                       $afmstrdata = mysqli_fetch_object($qry);
                                                   $org = $afmstrdata->organisation;
                                                   echo $org;
                                                    ?>
                                                </td>
                                                <td class="piinvoicedate">
                                                     <?php
                                                    $qry = mysqli_query($con, "SELECT x.id as empID, y.fullname as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type FROM hr_employee_service_register x, mstr_emp y, hr_department z, hr_location k,prj_organisation p WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$fetch->emp_id' 
                                       UNION (SELECT x.id as empID, x.emp_name as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_department z, hr_location k,prj_organisation p WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$fetch->emp_id');");
                                       $afmstrdata = mysqli_fetch_object($qry);
                                                   $dept = $afmstrdata->dept_name;
                                                   echo $dept;
                                                    ?>
                                                </td>
                                                <td class="status"><?php echo $fetch->year;?></td>
                                                <td class="platform"><?php echo date("F", mktime(null, null, null, $fetch->month)) ;?></td>
                                               <td class="engineversion"><?php
                                                $qry = mysqli_query($con, "SELECT x.id as empID, y.fullname as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type FROM hr_employee_service_register x, mstr_emp y, hr_department z, hr_location k,prj_organisation p WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$fetch->emp_id' 
                                                   UNION (SELECT x.id as empID, x.emp_name as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_department z, hr_location k,prj_organisation p WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$fetch->emp_id');");
                                                   $afmstrdata = mysqli_fetch_object($qry);
                                                   $empid = $afmstrdata->empID;
                                                $date = $fetch->year.'.'.$fetch->month.'.'.'01';
                                                $qry_leave_frwd = mysqli_query($con, "SELECT * FROM `hr_add_monthly_leave` WHERE `emp_id`='$empid' AND `per_month_1st_date` < '$date'  ORDER BY `id` DESC LIMIT 1");
                                                $obj= mysqli_fetch_object($qry_leave_frwd);
                                                echo $obj->monthly_cb;
                                                ?></td>
                                                <td class="operations">
                                                    <?php
                                                    $qry = mysqli_query($con, "SELECT x.id as empID, y.fullname as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type FROM hr_employee_service_register x, mstr_emp y, hr_department z, hr_location k,prj_organisation p WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$fetch->emp_id' 
                                       UNION (SELECT x.id as empID, x.emp_name as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_department z, hr_location k,prj_organisation p WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$fetch->emp_id');");
                                       $afmstrdata = mysqli_fetch_object($qry);
                                       $empid = $afmstrdata->empID;
                                                     $qry_ob = mysqli_query($con, "SELECT * FROM `hr_add_monthly_leave` WHERE `emp_id`='$empid' ORDER BY `id` DESC LIMIT 1");
                                         $ob_data = mysqli_fetch_object($qry_ob);
                                         $monthly_ob = $ob_data->monthly_ob;
                                         $f_date = date('Y-m-01');
                                         $l_date = date('Y-m-t');
                                         $qry_fullday_leave = mysqli_query($con, "SELECT DISTINCT y.dated FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$empid' AND ((x.from_date BETWEEN '$f_date' AND '$l_date') OR (x.to_date BETWEEN '$f_date' AND '$l_date')) AND x.unique_id=y.unique_id AND y.dated BETWEEN '$f_date' AND '$l_date' AND 
                                         (y.fullday='fullday' OR y.fullday='1' ) AND x.first_approve_status='1' AND y.cancel_status='0'");
                                         $full_leave = mysqli_num_rows($qry_fullday_leave);
                                       
                                           $qry_halfday_leave = mysqli_query($con, "SELECT DISTINCT y.dated FROM hr_leave_app x, hr_chk_leave y WHERE x.name='$empid' AND x.from_date BETWEEN '$f_date' AND '$l_date' AND x.unique_id=y.unique_id AND 
                                           y.dated BETWEEN '$f_date' AND '$l_date' AND ((y.first_half='1st_half' OR y.first_half='0.5') OR (y.second_half='2nd_half' OR y.second_half='0.5')) AND x.first_approve_status='1' AND (x.cncl_status='0' OR x.cncl_status='2')");
                                           $half_leave = mysqli_num_rows($qry_halfday_leave); 
                                           $half_leave_data = $half_leave * 0.5;
                                           $total_leave_data = $half_leave_data + $full_leave;
                                           $lv_blnc = $monthly_ob - $total_leave_data;
                                                  echo $lv_blnc;
                                                    ?>
                                                    
                                                </td>
                                                <td>
                                                    <?php
                                                    $arrear_apply = mysqli_query($con , "SELECT * FROM hr_arrear_detail WHERE arrear_id= '$fetch->id'");
                                                    $no_arrear = mysqli_num_rows($arrear_apply);
                                                    echo $no_arrear;
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php
                                                    // $stage_no = $fetch->stage_no;
                                                    // $stat = $fetch->status;
                                                    //   $url = 'hr/arrear/mngarrear.php';
                                                    //   $menuid = getMenuById($con,$url);// provide menu id
                                                    //   $array =  payliststatus($con,$menuid,$stage_no,$stat);
                                                    //   $status = $array[0];
                                                    //   $color = $array[1];
                                                    
                                                    ?>
                                                     <?php
                                                    $stage_no = $fetch->stage_no;
                                                    $stat = $fetch->status;
                                                       $url = 'hr/arrear/mngarrear.php';
                                                       $menuid = getMenuById($con,$url);// provide menu id
                                                    $table = "hr_arrear_message";//details table name
                                                    $fieldname = "arrear_id";// parent id coulmn name in details table
                                                    $refid = $fetch->id;//parent id of main table
                                                    $refcolmn = "status";
                                                    if($stat == '0'){
                                                      $status = 'Request Raised';
                                                      $color = 'color:orange';
                                                    }else if($stat == 1 || $stat == 2){
                                                        $getfield ="stage_remark";//to fetch approved by id from details table
                                                       $status =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
                                                       $color = 'color:green';
                                                    }else{
                                                        $getfield = "status"; //to fetch approved by id from details table
                                                        $array =  getstatusdetails($con, $table, $fieldname, $refid,$stat,$getfield);
                                                        $status = $array[0];
                                                        $color = $array[1];
                                                    }
                                                    
                                                    ?>
                                                    <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                                                </td>
                                                <td>
                                                    <?php
                                                    // $stage_no = $fetch->stage_no;
                                                    // $stat = $fetch->status;
                                                    // if($stat == '4'){
                                                    //     $query_action = mysqli_query($con , "SELECT * FROM hr_arrear_message WHERE arrear_id = '$fetch->id' ORDER BY `id` DESC limit 1");
                                                    //     $fatch=mysqli_fetch_object($query_action);
                                                    //     $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->emp_id'");
                                                    //     $empdtlsm = mysqli_fetch_object($empdetailsm); 
                                                    //     echo "Hold By ". $empdtlsm->fullname;
                                                    // }
                                                    //  if($stat == '6'){
                                                    //     $query_action = mysqli_query($con , "SELECT * FROM hr_arrear_message WHERE arrear_id = '$fetch->id' ORDER BY `id` DESC limit 1");
                                                    //     $fatch=mysqli_fetch_object($query_action);
                                                    //     $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->emp_id'");
                                                    //     $empdtlsm = mysqli_fetch_object($empdetailsm); 
                                                    //     echo "Reject By ". $empdtlsm->fullname;
                                                    // }
                                                    // if(($stat == '0') || ($stat != '6')){
                                                    // $url = 'hr/arrear/mngarrear.php';
                                                    // $menuid = getMenuById($con,$url);// provide menu id
                                                    // $data =  payliststatuswith($con,$menuid,$stage_no,$stat);
                                                    // echo $data;
                                                    // }
                                                    ?>
                                                     <?php
                                                    $stage_no = $fetch->stage_no;
                                                    $stat = $fetch->status;
                                                    $created_by = $fetch->created_by;
                                                    if(($stat == '0') || ($stat == '2') || ($stat == '1')){
                                                    $url = 'hr/arrear/mngarrear.php';
                                                    $menuid = getMenuById($con,$url);// provide menu id
                                                    $deptid = getdeptid($con,$created_by);
                                                    $data =  payliststatuswith($con,$menuid,$stage_no,$stat,'','',$deptid,'',$created_by);
                                                    echo $data;
                                                    }
                                                    else if($stat == '5' || $stat == '3' || $stat == '4'){
                                                    $table = "hr_arrear_message";
                                                    $fieldname = "arrear_id";
                                                    $refid = $fetch->id;
                                                    $getfield ="emp_id";
                                                    $refcolmn = "status";
                                                      $data = statuswithother($con, $table,$fieldname, $refid, $stat ,$getfield);
                                                      echo $data;
                                                    }
                                                    ?>
                                                </td>
                                                <td class="text-center viewp">
                                                   <a href="vwarrear.php?id=<?php echo $fetch->id;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                            <?php $i++; } ?>
                                        </tbody>
                                    </table>