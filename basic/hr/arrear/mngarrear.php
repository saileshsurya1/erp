<?php require_once('../../auth.php');?>
<?php require_once('../../config.php'); ?><!--
   ::Page Nomenclature::
   # Module Name: HR - ARREAR
   # Page Name:  Arrear Rquest (mngarrear.php)
   # About Page: This page is used arrear list.
   # Creation By: Subhankar Tripathy
   # Creation Date: 
   # Modification By:    ---/.Not Yet./---
   # Modification Date: ---/.Not Yet./---
   # Linked Page(s):
   # Database Tables:
   -->
<?php include('../../approvalmatrixfunction.php'); ?>
<?php require_once '../../new_header.php' ?>
<title>Arrear List : Suryam Group</title>
<!--<?php $tab_id = $_POST['tabtype']?>-->
<!-- Data tables start-->
		<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
		<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
		<!--  Data tables end// -->
		<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
<script>
    $(document).ready(function () {
      $('#emp,#org,#dep,#year,#month,#status').selectize({
        sortField: 'text'
      });
    });
</script>
<script>
    $(document).ready(function() { 
    $('#all_request_table').DataTable();
	$('#my_pending_table').DataTable();
	$('#approve_table').DataTable();
	$('#cancel_table').DataTable();
  })
</script>
  <script>
         $(document).ready(function() { 
           startclock ();
         })
      </script>

<style type="text/css">
      .panel-body {
          background: #f4f6f9 !important;
          border: 1px solid #f4f6f9 !important;
        }
         .ten-vertical ul li a {
            padding: 6px 20px;
         }
         .fancy-button {
            background: linear-gradient(to right, #25aae1, #4481eb, #04befe, #3f86ed);
            color: #fff;
            margin: 3px;
            padding: 17px 60px;
            text-align: center;
            background-size: 300% 100%;
            overflow: hidden;
            position: relative;
            box-shadow: 0 5px 15px rgb(0 0 0 / 20%);
            width: 117px;
         }
         .fancy-button:after {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            height: 490%;
            width: 140%;
            color: #fff;
            background: #2467d9;
            -webkit-transition: all .5s ease-in-out;
            transition: all .5s ease-in-out;
            -webkit-transform: translateX(-98%) translateY(-25%) rotate(8deg);
            transform: translateX(-99%) translateY(-13%) rotate(56deg);
         }
         .fancy-button:hover:after{
            -webkit-transform: translateX(-9%) translateY(-25%) rotate(45deg);
            transform: translateX(-9%) translateY(-25%) rotate(45deg);
         }
         .fancy-button span {
            position: relative; 
            z-index: 1;
            color: #fff;
         }
         .btn-vertical {
            background: linear-gradient(to right, #503b8f, #684cb7, #04befe, #3f86ed);
            font-size: 13px;
            color: #fff;
            margin: 3px;
            padding: 17px 60px;
            text-align: center;
            background-size: 300% 100%;
            overflow: hidden;
            position: relative;
            box-shadow: 0 5px 15px rgb(0 0 0 / 20%);
            /*width: 117px;*/
         }

         .btn-vertical:after {
             content: "";
             position: absolute;
             left: 0;
             top: 0;
             height: 538%;
             width: 320%;
             color: #fff;
             background: #2467d9;
             -webkit-transition: all .5s ease-in-out;
             transition: all .5s ease-in-out;
             -webkit-transform: translateX(-98%) translateY(-25%) rotate(8deg);
             transform: translateX(-111%) translateY(-13%) rotate(60deg);
         }

        /* .btn-vertical:hover:after{
            -webkit-transform: translateX(-9%) translateY(-25%) rotate(45deg);
            transform: translateX(-9%) translateY(-25%) rotate(45deg);
         }*/
         .btn-vertical span {
            position: relative; 
            z-index: 1;
            color: #fff;
         }
         .p-0{
            padding: 0 !important;
         }
         .mb-2{
            margin-bottom: 0.5rem!important;
         }
         .nav-pills li.active a{
            background: #333 !important;
         }
         .backto-main-menu {
          /*  display: inline-block;
            float: left;*/
            background: hsl(256deg 41% 49%);
            padding: 7px 11px;
            color: #fff;
            cursor: pointer;
            border-radius: 50%;
         }
         /*.approval_topsec {
            position: relative;
         }*/
         .p-1 {
            padding:4px!important;
         }
         .p-2 {
            padding:8px!important;
         }
         .pt-1 {
            padding-top: 4px!important;
         }
         .px-2 {
            padding-right: 8px!important;
            padding-left: 8px!important;
         }
         .py-2 {
            padding-top: 8px!important;
            padding-bottom: 8px!important;
         }
         .backto-top-menu,.backto-top-menutwo,.backto-top-menuthree,.backto-top-menufour,.backto-top-menufive {
             position: absolute;
             right: 18px;
             top: 7px;
             display: inline-block;
             float: left;
             background: hsl(256deg 41% 49%);
             padding: 7px 11px;
             color: #fff;
             cursor: pointer;
         }
         span.badge {
            background-color: #b34747;
         }
         .btn-outline {
          color: #4fbfa8;
          background-color: #ffffff;
          border-color: #4fbfa8;
          font-weight: bold;
          border-radius: 0;
         }
      </style>

    <div id="page-wrapper"> 
     <section class="top-sec">
       
         <div class="row">
                 <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                  <div class="panel tabbed-panel panel-info">
                     <div class="panel-heading clearfix p-0" id="tab_hide">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                           <ul class="nav nav-tabs main_table" id="tabselect">
                              <li class="active" data-interest="1"><a href="#listing_reqtab" data-toggle="tab" aria-expanded="true">All</a></li>
                              <li data-interest="2"><a href="#listing_reqtab2" data-toggle="tab" aria-expanded="false">Pending</a></li>
                              <li data-interest="3"><a href="#tab-info-3" data-toggle="tab" aria-expanded="false">Approved</a></li>
                              <li data-interest="4"><a href="#tab-info-4" data-toggle="tab" aria-expanded="false">Cancel</a></li>
                           </ul>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h5 class="fw-bolder text-center">Arrear Leave Apply List</h5>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                           <div class="list_icon text-right mr-1">
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="pdf_download()" target=”_blank”><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field" onclick="excel_download_allfild()";><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a class="btn btn-social-icon main_table" data-toggle="tooltip" data-placement="top" title="Download Excel" onclick="excel_download()";><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <!--<a href="new_report.php" class="btn btn-primary btn-xs fw-bolder">Report page</a>-->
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
                                                 <div class="form-group mb-1">
                                                    <label>Employee</label> 
                                                   <select class="form-control" onchange="data_search()" id="emp">
                                                      <option value="">Select</option>
                                    <?php
                                    $employee = mysqli_query($con, "SELECT b.id as empId,b.fullname FROM mstr_emp b where b.status='1'");
                                    while($result = mysqli_fetch_object($employee)) {
                                    ?>
                                    <option value="<?php echo $result->empId; ?>"><?php echo $result->fullname; ?></option>
                                    <?php } ?>
                                
                                                   </select>
                                                 </div>
                                             </div>
                                             <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label>Organization</label> 
                                                   <select class="form-control" onchange="data_search()" id="org">
                                                      <option value="">Select</option>
                                    <?php
                                    $employee = mysqli_query($con, "SELECT b.id,b.organisation FROM prj_organisation b where b.status='1'");
                                    while($result = mysqli_fetch_object($employee)) {
                                    ?>
                                    <option value="<?php echo $result->id; ?>"><?php echo $result->organisation; ?></option>
                                    <?php } ?>
                                
                                                   </select>
                                                </div>
                                             </div>
                                             <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label>Department</label> 
                                                   <select class="form-control" onchange="data_search()" id="dep">
                                                      <option value="">Select</option>
                                    <?php
                                    $employee = mysqli_query($con, "SELECT b.id,b.dept_name FROM hr_department b where b.status='1'");
                                    while($result = mysqli_fetch_object($employee)) {
                                    ?>
                                    <option value="<?php echo $result->id; ?>"><?php echo $result->dept_name; ?></option>
                                    <?php } ?>
                                
                                                   </select>
                                                </div>
                                             </div>
                                             <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label>Year</label> 
                                                   <select class="form-control" onchange="data_search()" id="year">
                                                      <option value="">Select</option>
                                   
                                 <?php
                                               foreach(range(2022, (int)date("Y")) as $year) {
                                                    echo "<option value='".$year."'>".$year."</option>";
                                                } ?>
                                                   </select>
                                                </div>
                                             </div>
                                             <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label>Month</label> 
                                                   <select class="form-control" onchange="data_search()" id="month">
                                                      <option value="">Select</option>
                                   <?php
                                     for ($x = 1; $x <= 12; $x++){
                                                 $label =  date('F', mktime(0, 0, 0, $x, 10));
                                                    echo "<option value='$x'>$label</option>";
                                                    }
                                     ?>
                                
                                                   </select>
                                                </div>
                                             </div>
                                             
                                             <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4">
                                                <!--<div class="text-center">-->
                                                <!--    <input type="submit" name="srcbtn" value="Search" class="btn btn-success form-control">-->
                                                <!--</div>-->
                                             </div>
                                              <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4" style="display: none;" id="reload_id">
                                                <div class="text-center">
                                                    <a href="<?php echo SITE_URL; ?>/basic/hr/arrear/mngarrear.php" class="btn btn-bitbucket"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                                </div>
                                             </div>
                                             
                                           </div>
                                      </form>
                                   </div>
                                   
                               </div>
                               <!--<div id="main_table">-->
                               <div class="table-responsive" id="table_search">
                           </div>
                           <div class="tab-pane fade active in main_table" id="listing_reqtab">
                              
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
                                                //$date = $fetch->year.'.'.$fetch->month.'.'.'01';
                                                $date = date('Y-m-d', strtotime(date("$fetch->year-$fetch->month")." +1 month"));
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
                                                    $table = "hr_arrear_message";//details table name
                                                    $fieldname = "arrear_id";// parent id coulmn name in details table
                                                    $refid = $fetch->id;//parent id of main table
                                                    $refcolmn = "status";
                                                    // if($stat == '0'){
                                                    //   $status = 'Request Raised';
                                                    //   $color = 'color:orange';
                                                    // }else if($stat == 1 || $stat == 2){
                                                        $getfield ="stage_remark";//to fetch approved by id from details table
                                                       $status =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
                                                       $color = 'color:green';
                                                    // }else{
                                                    //     $getfield = "status"; 
                                                    //     $array =  getstatusdetails($con, $table, $fieldname, $refid,$stat,$getfield);
                                                    //     $status = $array[0];
                                                    //     $color = $array[1];
                                                    // }
                                                    
                                                    ?>
                                                    <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                                                </td>
                                                <td>
                                                    <?php
                                                    $stage_no = $fetch->stage_no;
                                                    $stat = $fetch->status;
                                                    $created_by = $fetch->created_by;
                                                    if(($stat == '0') || ($stat == '2')){
                                                    $url = 'hr/arrear/mngarrear.php';
                                                    $menuid = getMenuById($con,$url);// provide menu id
                                                    $deptid = getdeptid($con,$created_by);
                                                    $data =  payliststatuswith($con,$menuid,$stage_no,$stat,'','',$deptid,'',$created_by);
                                                    echo $data;
                                                    }
                                                    else{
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
                                                   <?php if($fetch->status == 0 && $fetch->emp_id == $_SESSION['ERP_SESS_ID']){
                                                   echo  "<a href='addarrear.php?id=$fetch->id' class='btn btn-info btn-xs fw-bolder'>Edit</a>" ;
                                                   }else if($fetch->status == 3 && $fetch->emp_id == $_SESSION['ERP_SESS_ID']){
                                                    echo  "<a href='addarrear.php?id=$fetch->id' class='btn btn-info btn-xs fw-bolder'>Recheck</a>" ;
                                                   }?>
                                                </td>
                                            </tr>
                                            <?php $i++; } ?>
                                        </tbody>
                                    </table>
                                     
                                </div>
                           </div>
                           <div class="tab-pane fade main_table" id="listing_reqtab2">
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
                                            $url = "hr/arrear/mngarrear.php";
                                          $history_table = 'hr_arrear_message';
                                          $menuid = getMenuById($con, $url);
                                          $totl = gettotal_pendingcount($con,'hr_arrear_enrty','status','stage_no',$menuid,'','created_by','hr_arrear_message');
                                          if($totl[0]>0)
                                          {
                                        
                                         $peding_stg = "(status = '0' OR status= '2')  AND stage_no = $totl[1]";
                                          
                                        $query = mysqli_query($con , "SELECT * FROM hr_arrear_enrty WHERE $peding_stg ORDER BY `id` DESC");
										$i=1;
									    while($fetch=mysqli_fetch_object($query)){
									               // $stage_no = $fetch->stage_no;
                        //                             $stat = $fetch->status;
                        //                             $created_by = $fetch->created_by;
                        //                             $deptid = getdeptid($con,$created_by);
                        //                             $url = 'hr/arrear/mngarrear.php';
                        //                             $menuid = getMenuById($con,$url);
                        //                             $action_button_show = checkbutton($con,$menuid,$stage_no,$stat,'','',$deptid,'','','','','','',$created_by);
                        //                             $empdtls = explode(',',$action_button_show);
                        //                             $sessionid = $_SESSION['ERP_SESS_ID'];
                        //                             if(in_array($sessionid, $empdtls)){
									        ?>
                                            <tr>
                                                <td class="sn"><?php echo $i; ?></td>
                                                <td class="pi"><?php $new_date_created_on = date('d-m-y g:i A', strtotime($fetch->created_on)); echo $new_date_created_on; ?></td>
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
                                                    // if($stat == '0'){
                                                    //   $status = 'Request Raised';
                                                    //   $color = 'color:orange';
                                                    // }else if($stat == 1 || $stat == 2){
                                                        $getfield ="stage_remark";//to fetch approved by id from details table
                                                       $status =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
                                                       $color = 'color:green';
                                                    // }else{
                                                    //     $getfield = "status";
                                                    //     $array =  getstatusdetails($con, $table, $fieldname, $refid,$stat,$getfield);
                                                    //     $status = $array[0];
                                                    //     $color = $array[1];
                                                    // }
                                                    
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
                                                    if(($stat == '0') || ($stat == '2')){
                                                    $url = 'hr/arrear/mngarrear.php';
                                                    $menuid = getMenuById($con,$url);// provide menu id
                                                    $deptid = getdeptid($con,$created_by);
                                                    $data =  payliststatuswith($con,$menuid,$stage_no,$stat,'','',$deptid,'',$created_by);
                                                    echo $data;
                                                    }
                                                    else{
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
                                            <?php $i++; } }else{}?>
                                        </tbody>
                                    </table>
                             </div>
                           </div>
                           <div class="tab-pane fade main_table" id="tab-info-3">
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
                                                    // if($stat == '0'){
                                                    //   $status = 'Request Raised';
                                                    //   $color = 'color:orange';
                                                    // }else if($stat == 1 || $stat == 2){
                                                        $getfield ="stage_remark";//to fetch approved by id from details table
                                                       $status =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
                                                       $color = 'color:green';
                                                    // }else{
                                                    //     $getfield = "status"; 
                                                    //     $array =  getstatusdetails($con, $table, $fieldname, $refid,$stat,$getfield);
                                                    //     $status = $array[0];
                                                    //     $color = $array[1];
                                                    // }
                                                    
                                                    ?>
                                                    <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                                                </td>
                                                <td>
                                                   
                                                     <?php
                                                    $stage_no = $fetch->stage_no;
                                                    $stat = $fetch->status;
                                                    $created_by = $fetch->created_by;
                                                    $table = "hr_arrear_message";
                                                    $fieldname = "arrear_id";
                                                    $refid = $fetch->id;
                                                    $getfield ="emp_id";
                                                    $refcolmn = "status";
                                                      $data = statuswithother($con, $table,$fieldname, $refid, $stat ,$getfield);
                                                      echo $data;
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
                           <div class="tab-pane fade main_table" id="tab-info-4">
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
                                                    // if($stat == '0'){
                                                    //   $status = 'Request Raised';
                                                    //   $color = 'color:orange';
                                                    // }else if($stat == 1 || $stat == 2){
                                                        $getfield ="stage_remark";//to fetch approved by id from details table
                                                       $status =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
                                                       $color = 'color:green';
                                                    // }else{
                                                    //     $getfield = "status"; 
                                                    //     $array =  getstatusdetails($con, $table, $fieldname, $refid,$stat,$getfield);
                                                    //     $status = $array[0];
                                                    //     $color = $array[1];
                                                    // }
                                                    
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
                                                    if(($stat == '0') || ($stat == '2')){
                                                    $url = 'hr/arrear/mngarrear.php';
                                                    $menuid = getMenuById($con,$url);// provide menu id
                                                    $deptid = getdeptid($con,$created_by);
                                                    $data =  payliststatuswith($con,$menuid,$stage_no,$stat,'','',$deptid,'',$created_by);
                                                    echo $data;
                                                    }
                                                    else{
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
                               </div>
                           </div>
                           
                           
                           <!--</div>-->
                          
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
function listview(tabtype){
    var tabtype = tabtype;
    console.log(tabtype);
        $('#example_load').show();
        if(tabtype == 169){
$.ajax({
  url:"<?php echo SITE_URL; ?>/basic/hr/arrear/mngarrearleave.php",
  data:{tabtype:tabtype},
  type:'POST',
  success:function(response) {
      $('#example_load').hide();
      var resp = $.trim(response); 
      $("#list_data").html(resp);
  }
});
}else{
    $('#example_load').hide();
    $("#list_data").html("No Data Found");
}
}
function data_search(){
//   if (tab_id == undefined) {
        // var tab_id = $('ul#tabselect').find('li.active').data('interest');
//     }
    var emp    = $("#emp").val();
    var org      = $("#org").val();
    var dep    = $("#dep").val();
    var year    = $("#year").val();
    var month   = $("#month").val();
    document.getElementById('reload_id').style.display = 'block';
    var x = document.getElementsByClassName("main_table");
    var i;
    for (i = 0; i < x.length; i++) {
        x[i].style.display = 'none';
    }
    $.ajax({
	url:"arrear_list_search.php",
	data:{emp : emp,org : org,dep : dep,year : year,month : month},
	type:'POST',
	success:function(response) {
	    var resp = $.trim(response); 
	    $("#table_search").html(resp);
	}
    });
}
function excel_download_allfild(){
    var tab_id = 1;
  $.ajax({
	url:"arrear_list_excel.php",
	data:{tab_id : tab_id},
	type:'POST',
	success:function(response) {
		var downloadLink = document.createElement("a");
              var fileData = ['\ufeff'+response];

              var blobObject = new Blob(fileData,{
                 type: "text/csv;charset=utf-8;"
              });

              var url = URL.createObjectURL(blobObject);
              downloadLink.href = url;
              downloadLink.download = "Arrear.csv";

              
              document.body.appendChild(downloadLink);
              downloadLink.click();
              document.body.removeChild(downloadLink);
	}

  });
}
function excel_download(){
    var tab_id = $('ul#tabselect').find('li.active').data('interest');
  $.ajax({
	url:"arrear_list_excel.php",
	data:{tab_id : tab_id},
	type:'POST',
	success:function(response) {
		var downloadLink = document.createElement("a");
              var fileData = ['\ufeff'+response];

              var blobObject = new Blob(fileData,{
                 type: "text/csv;charset=utf-8;"
              });

              var url = URL.createObjectURL(blobObject);
              downloadLink.href = url;
              downloadLink.download = "Arrear.csv";

              
              document.body.appendChild(downloadLink);
              downloadLink.click();
              document.body.removeChild(downloadLink);
	}

  });
}
function pdf_download(){
    // href="arrear_list_pdf.php"
   var tab_id = $('ul#tabselect').find('li.active').data('interest');
  window.location.replace("<?php echo SITE_URL; ?>/basic/hr/arrear/arrear_list_pdf.php?tab_id="+tab_id);
}
    </script>


