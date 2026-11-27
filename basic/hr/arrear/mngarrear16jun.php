
<?php require_once('../../config.php'); ?>
<?php require_once ('../../new_header.php'); ?>
<?php include('../../approvalmatrixfunction.php'); ?>
<!-- Data tables start-->
		<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
		<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
		<!--  Data tables end// -->
<script>
            $(document).ready(function() { 
            $('#all_request_table').DataTable();
			$('#my_pending_table').DataTable();
			$('#approve_table').DataTable();
			$('#cancel_table').DataTable();
          })
</script>
<style type="text/css">
    .toggles {
        display: flex;
        flex-direction: column;
        position: absolute;
        background: #efefef;
        min-width: 200px;
        padding: 10px 20px;
        border-radius: 10px;
        right: 0;
        box-shadow: 0 10px 20px -10px rgba(0, 0, 0, 0.1);
    }
    .dropdown-menu{
        right: 0;
        padding: 0;
        box-shadow: unset;
        border: unset;
        top: 60px;
    }   

    #listing_tableID th,
    #listing_tableID td {
        display: none;
    }

    #listing_tableID th.actv,
    #listing_tableID td.actv {
        display: table-cell;
    }

</style>
    <div id="page-wrapper"> 
        <section class="top-sec animatePageIn" id="pageContent">
            <div class="row">
                 <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                  <div class="panel tabbed-panel panel-info">
                     <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                           <ul class="nav nav-tabs">
                              <li class="active"><a href="#listing_reqtab" data-toggle="tab" aria-expanded="true">All</a></li>
                              <li class=""><a href="#listing_reqtab2" data-toggle="tab" aria-expanded="false">Pending</a></li>
                              <li class=""><a href="#tab-info-3" data-toggle="tab" aria-expanded="false">Approved</a></li>
                              <li class=""><a href="#tab-info-4" data-toggle="tab" aria-expanded="false">Cancel</a></li>
                           </ul>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h5 class="fw-bolder text-center">Arrear Leave Apply List</h5>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                           <div class="list_icon text-right mr-1">
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a href="new_report.php" class="btn btn-primary btn-xs fw-bolder">Report page</a>
                               <a href="<?php echo SITE_URL; ?>/basic/hr/arrear/addarrear.php" class="btn btn-primary btn-xs fw-bolder">Raise</a>
                                <!--<a href="new_index.php"><i class="fa-duotone fa-square-left fa-2xl"></i></a>-->
                            </div>
                        </div>
                     </div>
                     <div class="panel-body p-0">
                        <div class="tab-content">
                             <div class="panel-heading">
                                   <div class="row">
                                      <form class="" name="search" method="get" action="">
                                           <div class="form-row">
                                             <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                 <!--<div class="form-group mb-1">-->
                                                 <!--   <label>Department</label> -->
                                                 <!--  <select class="form-control">-->
                                                 <!--      <option>Department</option>-->
                                                 <!--      <option>2</option>-->
                                                 <!--      <option>3</option>-->
                                                 <!--      <option>4</option>-->
                                                 <!--      <option>5</option>-->
                                                 <!--  </select>-->
                                                 <!--</div>-->
                                             </div>
                                             <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <!--<div class="form-group mb-1">-->
                                                <!--    <label for="pname">Form Date</label> -->
                                                <!--   <div class="input-group">-->
                                                <!--      <input type="text" name="ddate" class="form-control" id="id_0" value="" placeholder="Form Date">-->
                                                <!--      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>-->
                                                <!--   </div>-->
                                                <!--</div>-->
                                             </div>
                                             <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <!--<div class="form-group mb-1">-->
                                                <!--    <label for="pname">To Date</label> -->
                                                <!--   <div class="input-group">-->
                                                <!--      <input type="text" name="ddate" class="form-control" id="id_0" value="" placeholder="To Date">-->
                                                <!--      <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>-->
                                                <!--   </div>-->
                                                <!--</div>-->
                                             </div>
                                             <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <!--<div class="form-group mb-1">-->
                                                <!--    <label for="pname">Assigned By</label> -->
                                                <!--   <select name="assignby" class="form-control selectized">-->
                                                <!--      <option value="" selected="selected">Assigned By</option>-->
                                                <!--   </select>-->
                                                <!--</div>-->
                                             </div>
                                             <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <!--<div class="form-group mb-1">-->
                                                <!--    <label for="pname">Assigned To</label> -->
                                                <!--   <select name="assignto" class="form-control selectized">-->
                                                <!--      <option value="" selected="selected">Assigned To</option>-->
                                                <!--   </select>-->
                                                <!--</div>-->
                                             </div>
                                             <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4">
                                                <!--<div class="text-center">-->
                                                <!--    <input type="submit" name="srcbtn" value="Search" class="btn btn-success form-control">-->
                                                <!--</div>-->
                                             </div>
                                              <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4">
                                                <div class="text-center">
                                                    <a href="<?php echo SITE_URL; ?>/basic/hr/arrear/mngarrear.php" class="btn btn-bitbucket"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                                </div>
                                             </div>
                                             
                                           </div>
                                      </form>
                                   </div>
                                   
                               </div>
                           <div class="tab-pane fade active in" id="listing_reqtab">
                              
                                <div class="table-responsive">
                                      
                                    <table class="table table-striped table-bordered table-hover w-100 table-one" id="all_request_table">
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
                                        $query = mysqli_query($con , "SELECT * FROM hr_arrear_enrty ORDER BY `id` DESC");
										$i=1;
									    while($fetch=mysqli_fetch_object($query)){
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
                                                    $stage_no = $fetch->stage_no;
                                                    $stat = $fetch->status;
                                                       $url = 'hr/arrear/mngarrear.php';
                                                       $menuid = getMenuById($con,$url);// provide menu id
                                                       $array =  payliststatus($con,$menuid,$stage_no,$stat);
                                                       $status = $array[0];
                                                       $color = $array[1];
                                                    ?>
                                                    <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                                                </td>
                                                <td>
                                                    <?php
                                                    $stage_no = $fetch->stage_no;
                                                    $stat = $fetch->status;
                                                    if($stat == '4'){
                                                        $query_action = mysqli_query($con , "SELECT * FROM hr_arrear_message WHERE arrear_id = '$fetch->id' ORDER BY `id` DESC limit 1");
                                                        $fatch=mysqli_fetch_object($query_action);
                                                        $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->emp_id'");
                                                        $empdtlsm = mysqli_fetch_object($empdetailsm); 
                                                        echo "Hold By ". $empdtlsm->fullname;
                                                    }
                                                     if($stat == '6'){
                                                        $query_action = mysqli_query($con , "SELECT * FROM hr_arrear_message WHERE arrear_id = '$fetch->id' ORDER BY `id` DESC limit 1");
                                                        $fatch=mysqli_fetch_object($query_action);
                                                        $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->emp_id'");
                                                        $empdtlsm = mysqli_fetch_object($empdetailsm); 
                                                        echo "Reject By ". $empdtlsm->fullname;
                                                    }
                                                     if($stat == '3'){
                                                        $query_action = mysqli_query($con , "SELECT * FROM hr_arrear_message WHERE arrear_id = '$fetch->id' ORDER BY `id` DESC limit 1");
                                                        $fatch=mysqli_fetch_object($query_action);
                                                        $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->emp_id'");
                                                        $empdtlsm = mysqli_fetch_object($empdetailsm); 
                                                        echo "Recheck Request By ". $empdtlsm->fullname;
                                                    }
                                                    if(($stat == '0') || ($stat == '2') || ($stat == '1')){
                                                    $url = 'hr/arrear/mngarrear.php';
                                                    $menuid = getMenuById($con,$url);// provide menu id
                                                    $data =  payliststatuswith($con,$menuid,$stage_no,$stat);
                                                    echo $data;
                                                    }
                                                    ?>
                                                    
                                                </td>
                                                <td class="text-center viewp">
                                                   <a href="vwarrear.php?id=<?php echo $fetch->id;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                   <?php if($fetch->status == 0 && $fetch->emp_id == $name_id){
                                                   echo  "<a href='addarrear.php?id=$fetch->id' class='btn btn-info btn-xs fw-bolder'>Edit</a>" ;
                                                   }else if($fetch->status == 3 && $fetch->emp_id == $name_id){
                                                    echo  "<a href='addarrear.php?id=$fetch->id' class='btn btn-info btn-xs fw-bolder'>Recheck</a>" ;
                                                   }?>
                                                </td>
                                            </tr>
                                            <?php $i++; } ?>
                                        </tbody>
                                    </table>
                                     
                                </div>
                           </div>
                           <div class="tab-pane fade" id="listing_reqtab2">
                           <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover w-100 table-one" id="my_pending_table">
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
                                        $query = mysqli_query($con , "SELECT * FROM hr_arrear_enrty WHERE (status= 2 || status = 0) ORDER BY `id` DESC");
										$i=1;
									    while($fetch=mysqli_fetch_object($query)){
									                $stage_no = $fetch->stage_no;
                                                    $stat = $fetch->status;
                                                    $url = 'hr/arrear/mngarrear.php';
                                                    $menuid = getMenuById($con,$url);// provide menu id
                                                    $action_button_show = checkbutton($con,$menuid,$stage_no,$stat);
                                                    $empdtls = explode(',',$action_button_show);
                                                    if(in_array($sessionid, $empdtls)){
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
                                                    $stage_no = $fetch->stage_no;
                                                    $stat = $fetch->status;
                                                       $url = 'hr/arrear/mngarrear.php';
                                                       $menuid = getMenuById($con,$url);// provide menu id
                                                       $array =  payliststatus($con,$menuid,$stage_no,$stat);
                                                       $status = $array[0];
                                                       $color = $array[1];
                                                    
                                                    ?>
                                                    <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                                                </td>
                                                <td>
                                                    <?php
                                                    $stage_no = $fetch->stage_no;
                                                    $stat = $fetch->status;
                                                    if($stat == '4'){
                                                        $query_action = mysqli_query($con , "SELECT * FROM hr_arrear_message WHERE arrear_id = '$fetch->id' ORDER BY `id` DESC limit 1");
                                                        $fatch=mysqli_fetch_object($query_action);
                                                        $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->emp_id'");
                                                        $empdtlsm = mysqli_fetch_object($empdetailsm); 
                                                        echo "Hold By ". $empdtlsm->fullname;
                                                    }
                                                     if($stat == '6'){
                                                        $query_action = mysqli_query($con , "SELECT * FROM hr_arrear_message WHERE arrear_id = '$fetch->id' ORDER BY `id` DESC limit 1");
                                                        $fatch=mysqli_fetch_object($query_action);
                                                        $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->emp_id'");
                                                        $empdtlsm = mysqli_fetch_object($empdetailsm); 
                                                        echo "Reject By ". $empdtlsm->fullname;
                                                    }
                                                    if(($stat == '0') || ($stat != '6')){
                                                    $url = 'hr/arrear/mngarrear.php';
                                                    $menuid = getMenuById($con,$url);// provide menu id
                                                    $data =  payliststatuswith($con,$menuid,$stage_no,$stat);
                                                    echo $data;
                                                    }
                                                    ?>
                                                    
                                                </td>
                                                <td class="text-center viewp">
                                                   <a href="vwarrear.php?id=<?php echo $fetch->id;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
                                                </td>
                                            </tr>
                                            <?php } $i++; } ?>
                                        </tbody>
                                    </table>
                             </div>
                           </div>
                           <div class="tab-pane fade" id="tab-info-3">
                               <div class="table-responsive">
                               <table class="table table-striped table-bordered table-hover w-100 table-one" id="approve_table">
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
                                        $query = mysqli_query($con , "SELECT * FROM hr_arrear_enrty WHERE status= 1 ORDER BY `id` DESC");
										$i=1;
									    while($fetch=mysqli_fetch_object($query)){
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
                                                    $stage_no = $fetch->stage_no;
                                                    $stat = $fetch->status;
                                                       $url = 'hr/arrear/mngarrear.php';
                                                       $menuid = getMenuById($con,$url);// provide menu id
                                                       $array =  payliststatus($con,$menuid,$stage_no,$stat);
                                                       $status = $array[0];
                                                       $color = $array[1];
                                                    
                                                    ?>
                                                    <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                                                </td>
                                                <td>
                                                    <?php
                                                    $stage_no = $fetch->stage_no;
                                                    $stat = $fetch->status;
                                                    if($stat == '4'){
                                                        $query_action = mysqli_query($con , "SELECT * FROM hr_arrear_message WHERE arrear_id = '$fetch->id' ORDER BY `id` DESC limit 1");
                                                        $fatch=mysqli_fetch_object($query_action);
                                                        $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->emp_id'");
                                                        $empdtlsm = mysqli_fetch_object($empdetailsm); 
                                                        echo "Hold By ". $empdtlsm->fullname;
                                                    }
                                                     if($stat == '6'){
                                                        $query_action = mysqli_query($con , "SELECT * FROM hr_arrear_message WHERE arrear_id = '$fetch->id' ORDER BY `id` DESC limit 1");
                                                        $fatch=mysqli_fetch_object($query_action);
                                                        $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->emp_id'");
                                                        $empdtlsm = mysqli_fetch_object($empdetailsm); 
                                                        echo "Reject By ". $empdtlsm->fullname;
                                                    }
                                                    if(($stat == '0') || ($stat != '6')){
                                                    $url = 'hr/arrear/mngarrear.php';
                                                    $menuid = getMenuById($con,$url);// provide menu id
                                                    $data =  payliststatuswith($con,$menuid,$stage_no,$stat);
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

                               </div>
                           </div>
                           <div class="tab-pane fade" id="tab-info-4">
                               <div class="table-responsive">
                               <table class="table table-striped table-bordered table-hover w-100 table-one" id="cancel_table">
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
                                        $query = mysqli_query($con , "SELECT * FROM hr_arrear_enrty WHERE status= 6 ORDER BY `id` DESC");
										$i=1;
									    while($fetch=mysqli_fetch_object($query)){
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
                                                    $stage_no = $fetch->stage_no;
                                                    $stat = $fetch->status;
                                                       $url = 'hr/arrear/mngarrear.php';
                                                       $menuid = getMenuById($con,$url);// provide menu id
                                                       $array =  payliststatus($con,$menuid,$stage_no,$stat);
                                                       $status = $array[0];
                                                       $color = $array[1];
                                                    
                                                    ?>
                                                    <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                                                </td>
                                                <td>
                                                    <?php
                                                    $stage_no = $fetch->stage_no;
                                                    $stat = $fetch->status;
                                                    if($stat == '4'){
                                                        $query_action = mysqli_query($con , "SELECT * FROM hr_arrear_message WHERE arrear_id = '$fetch->id' ORDER BY `id` DESC limit 1");
                                                        $fatch=mysqli_fetch_object($query_action);
                                                        $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->emp_id'");
                                                        $empdtlsm = mysqli_fetch_object($empdetailsm); 
                                                        echo "Hold By ". $empdtlsm->fullname;
                                                    }
                                                     if($stat == '6'){
                                                        $query_action = mysqli_query($con , "SELECT * FROM hr_arrear_message WHERE arrear_id = '$fetch->id' ORDER BY `id` DESC limit 1");
                                                        $fatch=mysqli_fetch_object($query_action);
                                                        $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->emp_id'");
                                                        $empdtlsm = mysqli_fetch_object($empdetailsm); 
                                                        echo "Reject By ". $empdtlsm->fullname;
                                                    }
                                                    if(($stat == '0') || ($stat != '6')){
                                                    $url = 'hr/arrear/mngarrear.php';
                                                    $menuid = getMenuById($con,$url);// provide menu id
                                                    $data =  payliststatuswith($con,$menuid,$stage_no,$stat);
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
                               </div>
                           </div>
                        </div>
                     </div>
                  </div>
             </div>
           </div>
           
        </section>
    </div>
    <!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>

<script>
$(function () {
   $('[data-toggle="tooltip"]').tooltip()
});
// $("#data_Tbl").dataTable();
 $('.checkAll').change(function() {
            if (this.checked) {
                $('#listing_tableID th, #listing_tableID td').addClass('actv');
                $('.toggles :checkbox').prop('checked', false);
                
            } else {
                $('#listing_tableID th, #listing_tableID td').removeClass('actv');
                $('.toggles :checkbox').prop('checked', true); 
            }
        });
        $(document).ready(function () {
            $('#listing_tableID th, #listing_tableID td').addClass('actv');
            $('.toggles :checkbox').prop('checked', true);
          
            let $form = $('.toggles');

            function toggleColumn(event) {
                let $checkbox = $(event.target);
                let value = $checkbox.val();
                let $target = $(`.${value}`);
                if ($checkbox.is(':checked')) {
                    $target.addClass('actv');
                } else {
                    $target.removeClass('actv');
                    $('.checkAll:checkbox').prop('checked', false);
                }
            }
            $form.on('change', toggleColumn);
        });

</script>


