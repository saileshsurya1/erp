<?php
   require_once('../../config.php');
   include_once('../../mpdf/mpdf/mpdf.php');
   
   $mpdf = new mPDF('c',    // mode - default ''
    '',    // format - A4, for example, default ''
    9,     // font size - default 0
    'Calibri',    // default font family
    15,    // margin_left
    15,    // margin right
    16,    // margin top
    16,    // margin bottom
    9,     // margin header
    9,     // margin footer
    'P');  // L - landscape, P - portrait
   ob_start();
   require_once('../../approvalmatrixfunction.php');
?>
<style>
   table {
   border-collapse: collapse;
   }
   table, td, th {
   border: 1px solid black;
   }

   td ,th {
      padding : 5px;
   }

</style>
<div id="page_print">
   <div id="print_header">
   </div>
   <div id="print_body">
      <div class="full_page">
         <table  width="100%">
            <tr>
               <td colspan="100%" >
                  <center style="font-size: 25px;font-weight: 600;"><strong><b><?php echo strtoupper("SURYA INTERNATIONAL ENTERPRISE PRIVATE LIMITED"); ?></b></strong></center>
                  <br>
                  <center style="font-size: 25px;font-weight: 600;"><strong><b><?php echo strtoupper("ARREAR LIST"); ?></b></strong></center>
               </td>
            </tr>
          <tr style="border:2px splid black; background-color:gray;"> 
                <th style="height:100%;width:100%;border: 2px solid black;">SL NO</th>
                <th style="height:100%;width:100%;border: 2px solid black;">REQUEST DATE</th>
                <th style="height:100%;width:100%;border: 2px solid black;">EMPLOYEE NAME</th>
                <th style="height:100%;width:100%;border: 2px solid black;">ORGANIZATION NAME</th>
                <th style="height:100%;width:100%;border: 2px solid black;">DEPARTMENT NAME</th>
                <th style="height:100%;width:100%;border: 2px solid black;">YEAR</th>
                <th style="height:100%;width:100%;border: 2px solid black;">MONTH</th>
                <th style="height:100%;width:100%;border: 2px solid black;">LEAVE BLANCE FPRWARDED</th>
                <th style="height:100%;width:100%;border: 2px solid black;">LEAVE BALANCE</th>
                <th style="height:100%;width:100%;border: 2px solid black;">NO OF LEAVE APPLIED</th>
                 <th style="height:100%;width:100%;border: 2px solid black;">STATUS</th>
                <th style="height:100%;width:100%;border: 2px solid black;">PENDING WITH</th>
            </tr>
              <?php
    $tab = $_GET['tab_id'];
    if($tab == 1){
    $query = mysqli_query($con,"SELECT * FROM hr_arrear_enrty ORDER BY `id` DESC");
    }else if($tab == 2){
        $peding_stg = "(status = '0' OR status= '2')";
        $query = mysqli_query($con,"SELECT * FROM hr_arrear_enrty where $peding_stg  ORDER BY `id` DESC");
    }else if($tab == 3){
       $query = mysqli_query($con,"SELECT * FROM hr_arrear_enrty where status = 1  ORDER BY `id` DESC"); 
    }else if($tab == 5){
        $query = mysqli_query($con,"SELECT * FROM hr_arrear_enrty where status = 5  ORDER BY `id` DESC");
    }
    ?>
    <?php
    $i=1; 
    while($fetch=mysqli_fetch_object($query))

  {
      ?>
      <tr>
 <td> <?php echo $i = $i; ?></td>  

<td><?php echo $new_date_created_on = date('d-m-y g:i A', strtotime($fetch->created_on));?></td>

<td><?php $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fetch->emp_id'");

$empdtls = mysqli_fetch_object($empdetails);

 echo $name = $empdtls->fullname;?></td>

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

<td><?php echo $year = $fetch->year;?></td>

<td><?php echo $month = date("F", mktime(null, null, null, $fetch->month));?></td>

<td><?php $empid = $afmstrdata->empID;
                                                $date = $fetch->year.'.'.$fetch->month.'.'.'01';
                                                $qry_leave_frwd = mysqli_query($con, "SELECT * FROM `hr_add_monthly_leave` WHERE `emp_id`='$empid' AND `per_month_1st_date` < '$date'  ORDER BY `id` DESC LIMIT 1");
                                                $obj= mysqli_fetch_object($qry_leave_frwd);
echo $cb = $obj->monthly_cb;?></td>

 <td><?php $qry_ob = mysqli_query($con, "SELECT * FROM `hr_add_monthly_leave` WHERE `emp_id`='$empid' ORDER BY `id` DESC LIMIT 1");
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
 echo $lv_blnc = $monthly_ob - $total_leave_data;?></td>
 
 <td><?php $arrear_apply = mysqli_query($con , "SELECT * FROM hr_arrear_detail WHERE arrear_id= '$fetch->id'");
echo $no_arrear = mysqli_num_rows($arrear_apply);?></td>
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
                                                    </tr>
 
<?php $i++; }?>
         </table>
      </div>
   </div>
</div>
<?php
   $html = ob_get_contents();
   ob_end_clean();
   $html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');
   $mpdf->WriteHTML($html);
   $mpdf->Output('Arrear.pdf', 'I');
   exit;
   ?>