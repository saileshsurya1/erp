<!--
   ::Page Nomenclature::
   # Module Name: HR - ARREAR
   # Page Name:  Arrear Rquest (vwarrear.php)
   # About Page: This page is used arrear request view.
   # Creation By: Subhankar Tripathy
   # Creation Date: 
   # Modification By:    ---/.Not Yet./---
   # Modification Date: ---/.Not Yet./---
   # Linked Page(s):
   # Database Tables:
   -->
<?php require_once('../../config.php'); ?>
<?php require_once '../../new_header.php' ?>
<title>Arrear View : Suryam Group</title>
<?php  include('../attendance_function.php'); ?>
<?php include('../../workflownotif.php'); ?>
<?php include('../../approvalmatrixfunction.php'); ?>
<?php
$id = $_GET['id'];
$view_data = mysqli_query($con, "SELECT * FROM `hr_arrear_enrty` WHERE `id`='$id'");
$arrear = mysqli_fetch_object($view_data);
?>

    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
               <div class="col-lg-2 col-md-2 col-sm-3 col-xs-3">
                  <h4 class="">View Page Arrear</h4>
              </div>
              <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
                 <!--<h6 class="fw-bolder m text-center text-danger">* Kindly don't refresh the page while Entering the Details.</h6>-->
              </div>
              <div class="col-lg-2 col-md-2 col-sm-1 col-xs-1">
                 <div class="list_icon text-right mt-1">
                     <a onClick="javascript:history.go(-1)"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                   </div>
              </div>
           </div>
           <div class="row">
         
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"> 
                   <h5 class="fw-bolder border-bottom">Basic:</h5>
                   <form name="form" method="post" class="forms-sample">
                      <div class="form-row mt-1">
                         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="cmpny_nme">Request By : </label>
                               <?php  $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$arrear->emp_id'");
                                                   $empdtls = mysqli_fetch_object($empdetails); echo $empdtls->fullname;?>                          
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="po_no">Organisation : </label>
                                <?php
                                                    $qry = mysqli_query($con, "SELECT x.id as empID, y.fullname as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type FROM hr_employee_service_register x, mstr_emp y, hr_department z, hr_location k,prj_organisation p WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$arrear->emp_id' 
                                                       UNION (SELECT x.id as empID, x.emp_name as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_department z, hr_location k,prj_organisation p WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$arrear->emp_id');");
                                                       $afmstrdata = mysqli_fetch_object($qry);
                                                   $org = $afmstrdata->organisation;
                                                   $loc_id = $afmstrdata->loc_id;
                                                   $loc_type = $afmstrdata->loc_type;
                                                   echo $org;
                                                    ?>                          
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="cmpny_nme">Department Name : </label>
                                <?php
                                                   $dept = $afmstrdata->dept_name;
                                                   echo $dept;    ?>                     
                            </div>
                         </div>
                          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="po_no">Year : </label>
                               <?php echo $arrear->year;?>                          
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="date">Month : </label>
                               <?php echo date("F", mktime(null, null, null, $arrear->month)) ;?>                         
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="customer_id">Leave Forwarded : </label>
                               <?php
                               $qryf = mysqli_query($con, "SELECT x.id as empID, y.fullname as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type FROM hr_employee_service_register x, mstr_emp y, hr_department z, hr_location k,prj_organisation p WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$arrear->emp_id' 
                                                   UNION (SELECT x.id as empID, x.emp_name as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_department z, hr_location k,prj_organisation p WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$arrear->emp_id');");
                                                   $afmstrdataf = mysqli_fetch_object($qryf);
                                                   $empidf = $afmstrdataf->empID;
                                                   $date = date('Y-m-d', strtotime(date("$arrear->year-$arrear->month")." +1 month"));
                                                // $date = $arrear->year.'-'.$arrear->month.'-'.'01';
                                                $qry_leave_frwd = mysqli_query($con, "SELECT * FROM `hr_add_monthly_leave` WHERE `emp_id`='$empidf' AND `per_month_1st_date` < '$date'  ORDER BY `id` DESC LIMIT 1");
                                                $obj= mysqli_fetch_object($qry_leave_frwd);
                                                echo $obj->monthly_cb;
                                                ?>                           
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="po_date">Leave Balance : </label>
                                 <?php
                                       $qry_l = mysqli_query($con, "SELECT x.id as empID, y.fullname as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type FROM hr_employee_service_register x, mstr_emp y, hr_department z, hr_location k,prj_organisation p WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$arrear->emp_id' 
                                       UNION (SELECT x.id as empID, x.emp_name as name,z.dept_name, k.lname,p.organisation,k.id as loc_id,k.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_department z, hr_location k,prj_organisation p WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id= z.id AND x.location_id=k.id AND x.org_nm = p.id AND y.id='$arrear->emp_id');");
                                       $afmstrdata_l = mysqli_fetch_object($qry_l);
                                       $empid = $afmstrdata_l->empID;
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
                            </div>
                         </div>
                          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="customer_id">Status : </label>
                               <?php
                                if($arrear->status == 1){echo "Approved";}else if($arrear->status == 2 || $arrear->status == 0){ echo "Pending For Approve";}else if($arrear->status == 4){echo "Hold";}else if($arrear->status == 6){echo "Reject";}else if($arrear->status == 3){echo "Recheck";}
                                                ?>                           
                            </div>
                         </div>
                      </div>
                   </form>
                </div>
              <!-- table Design -->  
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover">
                       <thead class="bg-dark">
                          <tr>                  <th>Sl No</th>
												<th>Date of Absents</th>
												<th>Type of Leave</th>
												<th>Manual/Auto</th>
												<th>Punch In</th>
												<th>Punch OUT</th>
												<th>Deduction Type</th>
                                                <th>Leave Adjustment</th>
                                                <th>Remarks</th> 
                          </tr>
                       </thead>
                       <tbody>
                            <?php
                                        $query = mysqli_query($con , "SELECT * FROM hr_arrear_detail WHERE arrear_id = '$id' ORDER BY `id` ASC");
										$i=1;
									    while($fetch=mysqli_fetch_object($query)){
									        ?>
                          <tr>
                             <td><?php echo $i; ?></td>
                             <td><?php echo $fetch->date;?></td>
                             <td><?php
                             $sf_date = $fetch->date;
                             $sf_year = $arrear->year;
                             $sf_emp = $arrear->emp_id;
                             $loc_id = $afmstrdata->loc_id;
                             $loc_type = $afmstrdata->loc_type;
                             $lcdcnt=0;
                             $egdcnt=0;
                              $array = attStatus($con,$sf_date,$sf_year, $loc_id, $loc_type,$sf_emp,$lcdcnt,$egdcnt);
                                  $lcdcnt=$array['ltcnt'];
                                      $egdcnt=$array['egocnt'];
                                      
                                $tdatacnt= count($array['status']);
                                for($j=0;$j<=$tdatacnt;$j++)
                                {
										 
										 
										  if($array['status'][$j] == A){echo "Full Day Deduction";}else if($array['status'][$j] == HD){echo "Half Day Deduction";}else if($array['status'][$j] == FHD){echo "1ST Half Deduction";}else if($array['status'][$j] == SHD){echo "2ND Half Deduction";}else if($array['status'][$j] == SHP){echo "1ST Half Deduction";}else if($array['status'][$j] == FHP){echo "2ND Half Deduction";}
										 
										 }?></td> 
                             <td><?php
										     $morp=mysqli_query($con,"SELECT * FROM hr_attendance_mstr WHERE mstr_emp_id='$arrear->emp_id' AND pdate = '$fetch->date' AND status='1'");
										     $morp_e = mysqli_fetch_object($morp);
										     $entydatatype = $morp_e->in_status;
										     $location_status = $morp_e->loc_type;
										     if($location_status == 'office'){
										     if($entydatatype == '1'){
										         echo "Bio Entry";
										     }else if($entydatatype == '2'){
										         echo "Manual Entry";
										     }else{
										         echo "NA";
										     }
										     }else{
										        echo "DPR"; 
										     }
										     ?></td>
                             <td> <?php
										      $ftch=mysqli_query($con,"SELECT * FROM hr_attendance_mstr WHERE mstr_emp_id='$arrear->emp_id' AND pdate = '$fetch->date' AND status='1'");
										      $row=mysqli_fetch_array($ftch);
										      $newDate = $row['pdate']; 
										      
										      
										         if($loc_type == 'office')
                                                {
                                                $ftchtm = mysqli_query($con,"SELECT in_time FROM hr_timing WHERE office='$loc_id' AND dated = '$newDate'");
                                                $ftchtmrs = mysqli_fetch_object($ftchtm);
                                                $mstrin = $ftchtmrs->in_time;
                                                $mstrin2 =date('H:i:s',strtotime($mstrin));
                                                //echo $row['p_in_time'];
                                                       if($row['f_in_time'] != '0000-00-00 00:00:00' )
                                                       {
                                                          //echo 'hi';
                                                           $fptm=$row['f_in_time'];
                                                              $oin=date('H:i:s',strtotime($fptm));
                                                              echo $oin;
                                                       }
                                                     else if($row['p_in_time'] != '00:00:00' && $row['p_in_time']==$mstrin2)
                                                           {
                                                         //echo 'hlo';
                                                              $ptm=$row['p_in_time'];
                                                              $oin=date('H:i:s',strtotime($ptm));
                                                              echo $oin;
                                                    
                                                             }
                                                      else if($row['p_in_time'] != '00:00:00' && $row['p_in_time']>$mstrin2)
                                                            {
                                                            //echo 'df';
                                                                 $chkod = mysqli_query($con,"SELECT id FROM hr_outstation_duty WHERE p_name = '$emp_id' AND od_status='Approved' AND ((od_type='Onduty' AND date(intime)='$newDate' AND ofc_intime='Before') OR (od_type='Outstation Duty' AND date(outtime)='$newDate' AND ofc_outtime='Before'))");
                                                                 $chkodrw = mysqli_num_rows($chkod);
                                                                 if($chkodrw>0)
                                                                   {
                                                           
                                                                     $oin =$mstrin2;
                                                                      echo $oin;
                                                        
                                                                    }
                                                                 else{
                                                                     $ptm=$row['p_in_time'];
                                                                     $oin=date('H:i:s',strtotime($ptm));
                                                                      echo $oin;
                                                                      }
                                                    
                                                    
                                                            }
                                                       else if($row['p_in_time'] != '00:00:00' && $row['p_in_time']<$mstrin2)
                                                            {
                                                           //echo 'gh';
                                                                 $ptm=$row['p_in_time'];
                                                                $oin=date('H:i:s',strtotime($ptm));
                                                                 echo $oin;
                                                            }
                                                      else if($row['m_in_time'] != '00:00:00' && $row['m_in_time']==$mstrin2)
                                                             {
                                                          //echo 'kl';
                                                                 $mtm=$row['m_in_time'];
                                                                 $oin=date('H:i:s',strtotime($mtm));
                                                                echo $oin;
                                                             } 
                                                      else if($row['m_in_time'] != '00:00:00' && $row['m_in_time']>$mstrin2)
                                                             {
                                                          //echo 'jk';
                                                     
                                                                 $chkodmin = mysqli_query($con,"SELECT id FROM hr_outstation_duty WHERE '$newDate' BETWEEN intime AND outtime AND ofc_intime='Before' AND od_status='Approved' and p_name = '$emp_id'");
                                                                 $chkodminrw = mysqli_num_rows($chkodmin);
                                                                 if($chkodminrw>0)
                                                                   {
                                                         
                                                                      $oin =$mstrin2;
                                                                      echo $oin;
                                                                     }
                                                                 else{
                                                                     $mtm=$row['m_in_time'];
                                                                     $oin=date('H:i:s',strtotime($mtm));
                                                                     echo $oin;
                                                                     }
                                                
                                                                }
                                                      else if($row['m_in_time'] != '00:00:00' && $row['m_in_time']<$mstrin2)
                                                                {
                                                         // echo 'lm';
                                                                   $mtm=$row['m_in_time'];
                                                                   $oin=date('H:i:s',strtotime($mtm));
                                                                    echo $oin;
                                                                  }
                                                      else {
                                                              $oin='00:00:00';
                                                              echo $oin;
                                                            }
                                                }
                                                else
                                                {
                                                    $oin='00:00:00';
                                                    echo $oin;
                                                }
                                                ?></td>
                             <td> <?php 
										      $ftch=mysqli_query($con,"SELECT * FROM hr_attendance_mstr WHERE mstr_emp_id='$arrear->emp_id' AND pdate = '$arrear->date' AND status='1'");
										      $row=mysqli_fetch_array($ftch);
										      $newDate = $row['pdate']; 
                                                if($loc_type == 'office')
                                                {
                                                  if($row['in_app_status'] == '1' || $row['in_app_status'] == '3' )
                                                   {
                                                    //echo $row['p_out_time'].'<br>';
                                                    $ftchotm = mysqli_query($con,"SELECT out_time FROM hr_timing WHERE office='$loc_id'");
                                                    $ftchotmrs = mysqli_fetch_object($ftchotm);
                                                    $mstrout=$ftchotmrs->out_time;
                                                    $mstrout2 =date('H:i:s',strtotime($mstrout));
                                                    //echo $mstrout2;
                                                    if($row['f_out_time'] != '0000-00-00 00:00:00' )
                                                   {
                                                     $fotm=$row['f_out_time'];
                                                     $oout=date('H:i:s',strtotime($fotm));
                                                     echo $oout;
                                                
                                                    } 
                                                    else if($row['p_out_time'] != '00:00:00' && $row['p_out_time']==$mstrout2 )
                                                    {
                                                              $potm=$row['p_out_time'];
                                                                $oout=date('H:i:s',strtotime($potm));
                                                                echo $oout;
                                                    }
                                                    else if($row['p_out_time'] != '00:00:00' && $row['p_out_time']<$mstrout2)
                                                      {
                                                        $chkodotm = mysqli_query($con,"SELECT id FROM hr_outstation_duty WHERE '$newDate'=DATE(outtime) AND ofc_outtime='After' AND od_status='Approved' and p_name = '$emp_id'");
                                                        $chkodotmrw = mysqli_num_rows($chkodotm);
                                                           if($chkodotmrw>0)
                                                              {
                                                               
                                                                $oout =$mstrout2;
                                                                echo $oout;
                                                            
                                                              }
                                                           else{
                                                                 
                                                                $potm=$row['p_out_time'];
                                                                $oout=date('H:i:s',strtotime($potm));
                                                                echo $oout;
                                                               }
                                                        
                                                        
                                                      }
                                                    else if($row['p_out_time'] != '00:00:00' && $row['p_out_time']==$mstrout2)
                                                      {
                                                          
                                                        $potm=$row['p_out_time'];
                                                                $oout=date('H:i:s',strtotime($potm));
                                                                echo $oout;
                                                    }
                                                    else if($row['p_out_time'] != '00:00:00' && $row['p_out_time']>$mstrout2)
                                                      {
                                                          
                                                        $potm=$row['p_out_time'];
                                                                $oout=date('H:i:s',strtotime($potm));
                                                                echo $oout;
                                                    }
                                                    else if($row['m_out_time'] != '0000-00-00 00:00:00' && $row['m_out_time']==$mstrout2 && $row['out_app_status'] == '3')
                                                      {
                                                         
                                                         $motm=$row['m_out_time'];
                                                             $oout=date('H:i:s',strtotime($motm));
                                                             echo $oout;
                                                     }
                                                    else if($row['m_out_time'] != '0000-00-00 00:00:00' && $row['m_out_time']<$mstrout2 && $row['out_app_status'] == '3')
                                                       {
                                                        
                                                         $chkodmout = mysqli_query($con,"SELECT id FROM hr_outstation_duty WHERE '$newDate' BETWEEN intime AND outtime AND ofc_outtime='After' AND od_status='Approved' and p_name = '$emp_id'");
                                                        $chkodmoutrw = mysqli_num_rows($chkodmout);
                                                         if($chkodmoutrw>0)
                                                         {
                                                                $oout =$mstrout2;
                                                                echo $oout;
                                                         }
                                                         else{
                                                             $motm=$row['m_out_time'];
                                                             $oout=date('H:i:s',strtotime($motm));
                                                             echo $oout;
                                                             }
                                                         //echo 'hi';
                                                
                                                        }
                                                    else if($row['m_out_time'] != '0000-00-00 00:00:00' && $row['m_out_time']>$mstrout2 && $row['out_app_status'] == '3')
                                                      {
                                                         
                                                             $motm=$row['m_out_time'];
                                                             $oout=date('H:i:s',strtotime($motm));
                                                             echo $oout;
                                                    }
                                                    else if($row['p_out_time'] == '00:00:00' && $row['m_out_time'] == '0000-00-00 00:00:00')
                                                       {
                                                         
                                                        $chkodotm = mysqli_query($con,"SELECT id FROM hr_outstation_duty WHERE '$newDate'=DATE(intime) AND ofc_outtime='After' AND od_status='Approved' and p_name = '$emp_id'");
                                                        $chkodotmrw = mysqli_num_rows($chkodotm);
                                                           if($chkodotmrw>0)
                                                              {
                                                                 $oout =$mstrout2;
                                                                echo $oout;
                                                            
                                                              }
                                                           else{
                                                                
                                                                $potm=$row['p_out_time'];
                                                                $oout=date('H:i:s',strtotime($potm));
                                                                echo $oout;
                                                               }
                                                       }
                                                    else {
                                                        $oout='00:00:00';
                                                       echo $oout;
                                                      }
                                                
                                                }
                                                  else
                                                   {
                                                    echo '00:00:00';
                                                   }
                                                }
                                                else
                                                {
                                                  echo '00:00:00';   
                                                }
                                                ?></td>
                             <td>
                              <?php 
                            //   $array = attStatus($con, $x, $year, $loc_id, $loc_type,$emp_id,$lcdcnt,$egdcnt);
                            //           $lcdcnt=$array['ltcnt'];
                            //           $egdcnt=$array['egocnt'];
                                      
                            //     $tdatacnt= count($array['status']);
                            //     for($j=0;$j<=$tdatacnt;$j++)
                            //     {
                             
                             echo $message = $fetch->message;?></td>
                             <td><?php echo $fetch->leave_adjest;?></td>
                             <td><?php echo $fetch->remarks?></td>
                          </tr>
                         <?php $i++; }?>
                    </table>

         
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"> 
                      <div class="form-row mt-1">
                         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="cmpny_nme">Total Arrear Days : </label>
                               <?php echo $arrear->total_count_leave;
                               ?>                        
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="po_no">Leave Adjusted : </label>
                                   <?php echo $arrear->l_adjast; ?>                    
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="cmpny_nme">Absent : </label>
                                   <?php echo $arrear->absent; ?>              
                            </div>
                         </div>
                          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="po_no">Without Leave Adjustment : </label>
                                  <?php echo $arrear->wol; ?>                      
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="date">Arrear Alow : </label>
                               <?php
                            //   $query_count = mysqli_query($con , "SELECT * FROM hr_arrear_detail WHERE arrear_id = '$id'");
                            //   $t_no = mysqli_num_rows($query_count);
                            //   echo $t_no;
                            echo $arrear->total_no;
                               ?>                         
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="customer_id">Remarks  : </label>
                               <?php echo $arrear->remarks;?>                           
                            </div>
                         </div>
                      </div>
                 </div>
              </div>
            
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <div class="panel panel-default">
                      <div class="panel-heading bg-dark">
                          <h5 class="fw-bolder m-0">Approver Action Message:</h5>
                      </div>
                      <div class="panel-body">
                          <div class="panel-group" id="accordion">
                              <div class="panel panel-default">
                                  <div class="panel-heading">
                                      <h4 class="panel-title">
                                          <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" class="text-decoration-none"> <i class="fa-duotone fa-rectangle-list fa-beat"></i> Status Details :</a>
                                      </h4>
                                  </div>
                                  <div id="collapseOne" class="panel-collapse collapse in">
                                       <div class="panel-body">
                                             <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                               <div class="table-responsive">
                                                   <table class="table table-striped table-bordered table-hover">
                                                      <thead>
                                                         <tr class="bg-success">
                                                            <th style="width: 73px;">Sl.NO</th>
                                                            <th>Status</th>
                                                            <th>By</th>
                                                            <th>Date</th>
                                                            <th>Message</th>
                                                         </tr>
                                                      </thead>
                                                      <tbody>
                                                          <?php
                                                          $query_action = mysqli_query($con , "SELECT * FROM hr_arrear_message WHERE arrear_id = '$id' ORDER BY `id` DESC");
                    										$i=1;
                    									    while($fatch=mysqli_fetch_object($query_action)){
									                        ?>
                                                         <tr>
                                                            <td><?php echo $i;?></td>
                                                            <td class="text-warning2 fw-bolder"><?php
                                                            if($fatch->status == 4){ echo "Hold";
                                                            }else if($fatch->status == 6){ echo "Reject";
                                                            }else if($fatch->status == 3){ echo "Recheck Request";
                                                            }else { echo $fatch->stage_remark; }?></td>
                                                            <td><?php  $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->emp_id'");
                                                                $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>   </td>
                                                            <td><?php $new_date_created_on = date('d-m-y g:i A', strtotime($fatch->created_on)); echo $new_date_created_on ?></td>
                                                            <td><?php echo $fatch->message;?></td>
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
                  </div>
                            <?php
                            $created_by = $arrear->created_by;
                            $url = 'hr/arrear/mngarrear.php';
                            $menuid = getMenuById($con,$url);
                            $deptid = getdeptid($con,$created_by);
                            $stage = $arrear->stage_no;
                            $status = $arrear->status;
                            $action_button_show = checkbutton($con,$menuid,$stage,$status,'','',$deptid,'','','','','','',$created_by);
                            $empdtls = explode(',',$action_button_show);
                            if($status != '4' && $status != '3' && in_array($sessionid, $empdtls)){
                            ?>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                  <div class="panel-heading clearfix p-1 bg-dark">
                      <div class="pull-left">
                           <div class="nav nav-pills">
                              <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false">Approvel</a>
                              <a class="btn btn-info" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false">Recheck</a>
                              <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false">Reject</a>
                              <!--<a class="btn btn-primary" href="#query-pills" role="button" data-toggle="tab" aria-expanded="false">query</a>-->
                              <!--<a class="btn btn-primary2" href="#audit-pills" role="button" data-toggle="tab" aria-expanded="false">Audit</a>-->
                              <!--<a class="btn btn-secondary" href="#objecter-pills" role="button" data-toggle="tab" aria-expanded="false">Object</a>-->
                              <a class="btn btn-warning" href="#hold-pills" role="button" data-toggle="tab" aria-expanded="false">Hold</a>
                              <strong style="color:red;font-size: 10px;" class="reqaprvlmsgmsg"></strong>
                           </div>
                     </div>
                  </div>
                  <!-- /.panel-heading -->
                  <div class="panel-body p-1">
                     <div class="tab-content p-0">
                        <div class="tab-pane fade active in" id="approvel-pills">
                           <div class="row">
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="cancel_rf"><h5 class="fw-bolder m-0">Approver Reason</h5></label>
                                    <textarea class="form-control" name="cancel_rf" id="reqaprvlmsg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Cancel it"></textarea>
                                 </div>
                              </div>
                               <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                 <input type="button" onclick="actionfunction('approved','<?php echo $id;?>','<?php echo $arrear->stage_no;?>','<?php echo $status;?>','<?php echo $menuid?>','<?php echo $deptid ;?>')" value="Submit" class="btn btn-success mr-2 mt-4">
                              </div>
                           </div>
                        </div>
                      <div class="tab-pane fade" id="recheck-pills">
                            <div class="row">
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="cancel_rf"><h5 class="fw-bolder m-0">Recheck Reason</h5></label>
                                    <textarea class="form-control" name="cancel_rf" id="reqcheckmsg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Cancel it"></textarea>
                                 </div>
                              </div>
                               <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                 <input type="button" onclick="actionfunction('recheck','<?php echo $id;?>','<?php echo $arrear->stage_no;?>','<?php echo $status;?>','<?php echo $menuid?>','<?php echo $deptid ;?>')" value="Submit" class="btn btn-success mr-2 mt-4">
                              </div>
                           </div>
                        </div>
                        <div class="tab-pane fade" id="reject-pills">
                           <div class="row">
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="cancel_rf"><h5 class="fw-bolder m-0">Reject Reason</h5></label>
                                    <textarea class="form-control" name="cancel_rf" id="reqrejlmsg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Cancel it"></textarea>
                                 </div>
                              </div>
                               <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                 <input type="button"  onclick="actionfunction('reject','<?php echo $id;?>','<?php echo $arrear->stage_no;?>','<?php echo $status;?>','<?php echo $menuid?>','<?php echo $deptid ;?>')" value="Submit" class="btn btn-success mr-2 mt-4">
                              </div>
                           </div>
                        </div>
                       
                     
                      
                        <div class="tab-pane fade" id="hold-pills">
                              <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                  <div class="form-group">
                                    <label for="cancel_rf">Hold Message</label>
                                    <textarea class="form-control" name="cancel_rf" id="reqholdlmsg" rows="3" style="resize: none;" required="" placeholder="Message"></textarea>
                                 </div>
                              </div>
                              <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                 <input type="button" onclick="actionfunction('hold','<?php echo $id;?>','<?php echo $arrear->stage_no;?>','<?php echo $status;?>','<?php echo $menuid?>','<?php echo $deptid ;?>')" value="Submit" class="btn btn-success mr-2 mt-4">
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                           <!--   <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">-->
                           <!--      <div class="form-group">-->
                                    
                           <!--         <textarea class="form-control" id="reqaprvlmsg" name="cancel_rf" id="cancel_rf" rows="3" style="resize: none;" required="" placeholder="Remarks"></textarea>-->
                           <!--      </div>-->
                           <!--      <strong style="color:red;font-size: 10px;" class="reqaprvlmsgmsg"></strong>-->
                           <!--   </div>-->
                           <!--    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">-->
                           <!--   <button class="btn btn-success" onclick="actionfunction('approved','<?php echo $id;?>','<?php echo $arrear->stage_no;?>','<?php echo $status;?>','<?php echo $menuid?>')">Approvel</button>-->
                           <!--   <button class="btn btn-info" onclick="actionfunction('recheck','<?php echo $id;?>','<?php echo $arrear->stage_no;?>','<?php echo $status;?>','<?php echo $menuid?>')">Recheck</button>-->
                           <!--   <button class="btn btn-warning" onclick="actionfunction('hold','<?php echo $id;?>','<?php echo $arrear->stage_no;?>','<?php echo $status;?>','<?php echo $menuid?>')">Hold</button>-->
                           <!--   <button class="btn btn-danger"  onclick="actionfunction('reject','<?php echo $id;?>','<?php echo $arrear->stage_no;?>','<?php echo $status;?>','<?php echo $menuid?>')">Reject</button>-->
                           <!--   </div>-->
                           <!--</div>-->
                           
                           <?php } else if($status == '4' && $status != '3' && in_array($sessionid, $empdtls)){?>
                           
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                  <div class="panel-heading clearfix p-1 bg-dark">
                      <div class="pull-left">
                           <div class="nav nav-pills">
                              <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false">Approvel</a>
                              <a class="btn btn-info" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false">Recheck</a>
                              <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false">Reject</a>
                              <!--<a class="btn btn-primary" href="#query-pills" role="button" data-toggle="tab" aria-expanded="false">query</a>-->
                              <!--<a class="btn btn-primary2" href="#audit-pills" role="button" data-toggle="tab" aria-expanded="false">Audit</a>-->
                              <!--<a class="btn btn-secondary" href="#objecter-pills" role="button" data-toggle="tab" aria-expanded="false">Object</a>-->
                              <!--<a class="btn btn-warning" href="#hold-pills" role="button" data-toggle="tab" aria-expanded="false">Hold</a>-->
                              <strong style="color:red;font-size: 10px;" class="reqaprvlmsgmsg"></strong>
                           </div>
                     </div>
                  </div>
                  <!-- /.panel-heading -->
                  <div class="panel-body p-1">
                     <div class="tab-content p-0">
                        <div class="tab-pane fade active in" id="approvel-pills">
                           <div class="row">
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="cancel_rf"><h5 class="fw-bolder m-0">Approver Reason</h5></label>
                                    <textarea class="form-control" name="cancel_rf" id="reqaprvlmsg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Cancel it"></textarea>
                                 </div>
                              </div>
                               <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                 <input type="button" onclick="actionfunction('approved','<?php echo $id;?>','<?php echo $arrear->stage_no;?>','<?php echo $status;?>','<?php echo $menuid?>','<?php echo $deptid ;?>')" value="Submit" class="btn btn-success mr-2 mt-4">
                              </div>
                           </div>
                        </div>
                      <div class="tab-pane fade" id="recheck-pills">
                            <div class="row">
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="cancel_rf"><h5 class="fw-bolder m-0">Recheck Reason</h5></label>
                                    <textarea class="form-control" name="cancel_rf" id="reqcheckmsg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Cancel it"></textarea>
                                 </div>
                              </div>
                               <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                 <input type="button" onclick="actionfunction('recheck','<?php echo $id;?>','<?php echo $arrear->stage_no;?>','<?php echo $status;?>','<?php echo $menuid?>','<?php echo $deptid ;?>')" value="Submit" class="btn btn-success mr-2 mt-4">
                              </div>
                           </div>
                        </div>
                        <div class="tab-pane fade" id="reject-pills">
                           <div class="row">
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="cancel_rf"><h5 class="fw-bolder m-0">Reject Reason</h5></label>
                                    <textarea class="form-control" name="cancel_rf" id="reqrejlmsg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Cancel it"></textarea>
                                 </div>
                              </div>
                               <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                 <input type="button"  onclick="actionfunction('reject','<?php echo $id;?>','<?php echo $arrear->stage_no;?>','<?php echo $status;?>','<?php echo $menuid?>','<?php echo $deptid ;?>')" value="Submit" class="btn btn-success mr-2 mt-4">
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                           
                           <!--   <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">-->
                           <!--      <div class="form-group">-->
                           <!--         <textarea class="form-control" id="reqaprvlmsg" name="cancel_rf" id="cancel_rf" rows="3" style="resize: none;" required="" placeholder="Remarks"></textarea>-->
                           <!--      </div>-->
                           <!--      <strong style="color:red;font-size: 10px;" class="reqaprvlmsgmsg"></strong>-->
                           <!--   </div>-->
                           <!--    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">-->
                           <!--    <button class="btn btn-success" onclick="actionfunction('approved','<?php echo $id;?>','<?php echo $arrear->stage_no;?>','<?php echo $status;?>','<?php echo $menuid?>')" role="button" data-toggle="tab" aria-expanded="false">Approvel</button>-->
                           <!--   <button class="btn btn-info" onclick="actionfunction('recheck','<?php echo $id;?>','<?php echo $arrear->stage_no;?>','<?php echo $status;?>','<?php echo $menuid?>')">Recheck</button>-->
                           <!--   <button class="btn btn-danger" onclick="actionfunction('reject','<?php echo $id;?>','<?php echo $arrear->stage_no;?>','<?php echo $status;?>','<?php echo $menuid?>')" role="button" data-toggle="tab" aria-expanded="false">Reject</button>-->
                           <!--   </div>-->
                           <!--</div>-->
                           <?php } ?>
                        </div>
                      
                  <!-- /.panel-body -->
               </div>
              </div>
              </div>
            </div>
        </section>
    </div>
    <!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>

  <!--  <div class="modal fade" id="imagemodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
     <div class="modal-dialog">
       <div class="modal-content">              
         <div class="modal-body">
            <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
           <img src="" class="imagepreview" style="width: 100%;" >
         </div>
       </div>
     </div>
   </div> -->
     <script>
   // Form Validation
          function actionfunction(action,id,stageno,status,menuid,deptid){
              if (confirm(action) == true) {
                  if(action == 'approved'){
              var reqaprvlmsg = $("#reqaprvlmsg").val();
              if(reqaprvlmsg =='') {
                $(".reqaprvlmsgmsg").html("! Kindly provide your desired instructions or message");
                $(".reqaprvlmsgmsg").delay(4000).fadeOut();
                $('#reqaprvlmsg').css("border","1px solid #ec1313");
                $('#reqaprvlmsg').focus();
                return false;
              }else{
                  $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/hr/arrear/arrearapprovalajax.php",
                    data: {
                         'reqaprvlmsg': reqaprvlmsg,
                         'id': id,
                         'action': action,
                         'status':status,
                         'stageno':stageno,
                         'menuid':menuid,
                         'dep_id':deptid
                    },
                    type: 'POST',
                    success: function(data) {
                                window.location.href = "<?php echo SITE_URL; ?>/basic/hr/arrear/mngarrear.php";
                             }
                          });
                      }
                  }else if(action == 'reject'){
                       var reqaprvlmsg = $("#reqrejlmsg").val();
              if(reqaprvlmsg =='') {
                $(".reqaprvlmsgmsg").html("! Kindly provide your desired instructions or message");
                $(".reqaprvlmsgmsg").delay(4000).fadeOut();
                $('#reqrejlmsg').css("border","1px solid #ec1313");
                $('#reqrejlmsg').focus();
                return false;
              }else{
                  $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/hr/arrear/arrearapprovalajax.php",
                    data: {
                         'reqaprvlmsg': reqaprvlmsg,
                         'id': id,
                         'action': action,
                         'status':status,
                         'stageno':stageno,
                         'menuid':menuid
                    },
                    type: 'POST',
                    success: function(data) {
                                window.location.href = "<?php echo SITE_URL; ?>/basic/hr/arrear/mngarrear.php";
                             }
                          });
                      }
                  }else if(action == 'recheck'){
                       var reqaprvlmsg = $("#reqcheckmsg").val();
              if(reqaprvlmsg =='') {
                $(".reqaprvlmsgmsg").html("! Kindly provide your desired instructions or message");
                $(".reqaprvlmsgmsg").delay(4000).fadeOut();
                $('#reqcheckmsg').css("border","1px solid #ec1313");
                $('#reqcheckmsg').focus();
                return false;
              }else{
                  $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/hr/arrear/arrearapprovalajax.php",
                    data: {
                         'reqaprvlmsg': reqaprvlmsg,
                         'id': id,
                         'action': action,
                         'status':status,
                         'stageno':stageno,
                         'menuid':menuid
                    },
                    type: 'POST',
                    success: function(data) {
                                window.location.href = "<?php echo SITE_URL; ?>/basic/hr/arrear/mngarrear.php";
                             }
                          });
                      }
                  }else if(action == 'hold'){
                     var reqaprvlmsg = $("#reqholdlmsg").val();
              if(reqaprvlmsg =='') {
                $(".reqaprvlmsgmsg").html("! Kindly provide your desired instructions or message");
                $(".reqaprvlmsgmsg").delay(4000).fadeOut();
                $('#reqholdlmsg').css("border","1px solid #ec1313");
                $('#reqholdlmsg').focus();
                return false;
              }else{
                  $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/hr/arrear/arrearapprovalajax.php",
                    data: {
                         'reqaprvlmsg': reqaprvlmsg,
                         'id': id,
                         'action': action,
                         'status':status,
                         'stageno':stageno,
                         'menuid':menuid
                    },
                    type: 'POST',
                    success: function(data) {
                                window.location.href = "<?php echo SITE_URL; ?>/basic/hr/arrear/mngarrear.php";
                             }
                          });
                      }  
                  }
            
              }else{
                  
              }
          }
                  
      </script>
  <script>
   // Form Validation
        //   function actionfunction(action,id,stageno,status,menuid){
        //       if (confirm(action) == true) {
        //       var reqaprvlmsg = $("#reqaprvlmsg").val();
        //       if(reqaprvlmsg =='') {
        //         $(".reqaprvlmsgmsg").html("! Kindly provide your desired instructions or message");
        //         $(".reqaprvlmsgmsg").delay(4000).fadeOut();
        //         $('#reqaprvlmsg').css("border","1px solid #ec1313");
        //         $('#reqaprvlmsg').focus();
        //         return false;
        //       }else{
        //           $.ajax({
        //             url: "<?php echo SITE_URL; ?>/basic/hr/arrear/arrearapprovalajax.php",
        //             data: {
        //                  'reqaprvlmsg': reqaprvlmsg,
        //                  'id': id,
        //                  'action': action,
        //                  'status':status,
        //                  'stageno':stageno,
        //                  'menuid':menuid
        //             },
        //             type: 'POST',
        //             success: function(data) {
        //                         window.location.href = "<?php echo SITE_URL; ?>/basic/hr/arrear/mngarrear.php";
        //                      }
        //                   });
        //               }
        //       }else{
                  
        //       }
        //   }
                  
      </script>
<script>
   $(function () {
      $('[data-toggle="tooltip"]').tooltip()
   });

// modalimages js
// $(function() {
//       $('.pop').on('click', function() {
//          $('.imagepreview').attr('src', $(this).find('img').attr('src'));
//          $('#imagemodal').modal('show');   
//       });      
// });


</script>
   
 <script type="text/javascript">
         $(document).ready(function(){
      ezoom.onInit($('#imgDiv img'), {
         hideControlBtn: false,
         onClose: function (result) {
            console.log(result);
         },
         onRotate: function (result) {
            console.log(result);
         },
      });
   
   });
</script>


