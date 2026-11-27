<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php require_once('../new_header.php');?>
<title>Resignation Details : Suryam Group</title>



<?php
   if(isset($_GET['approveid']))
   {
       //echo $_GET['approveid'];
       //echo 'hi';
       $approve_id = $_GET['approveid'];
       $act_prsn = $_SESSION['ERP_SESS_ID'];
       $act_time = date('Y-m-d H:i:s');
       $act_date = date('Y-m-d');
       //Fetching resignation details.
       $fetchresig = mysqli_query($con,"SELECT * FROM `fin_fnf` WHERE `id`='$approve_id'");
       $fetchresigrs = mysqli_fetch_object($fetchresig);
       $regndt = $fetchresigrs->regndt;
       $lastdt = $fetchresigrs->lastdt;
       $mstr_id = $fetchresigrs->emp;
       mysqli_autocommit($con,FALSE);
   
       $sql_updateap = mysqli_query($con,"UPDATE `hr_fin_fnf_appr` SET `appr_status` ='1', `act_prsn`='$act_prsn', `act_time`='$act_time' WHERE `fin_fnf_id`='$approve_id'");

       //Updating resignation date in service register...
   
           $empdtl = mysqli_query($con,"SELECT `mstr_ref_id` FROM `mstr_emp` WHERE `id`='$mstr_id'");
           $res = mysqli_fetch_object($empdtl);
           $m_ref = $res->mstr_ref_id;
           if($m_ref == 0){
   
               $ftchempdtl = mysqli_query($con,"UPDATE `hr_employee_service_register` SET `addnl_resignation_dt`='$regndt' WHERE `emp_name`='$mstr_id'");
               echo $err = mysqli_error($con);
   
                 } 
           else {
   
               $ftchempdtl = mysqli_query($con,"UPDATE `hr_employee_service_register` SET `addnl_resignation_dt`='$regndt' WHERE `ref_id`='$m_ref'");
               echo $err = mysqli_error($con);
   
                  }
   
             //Condition for updating closing status.
         
               if($regndt == $lastdt && $lastdt <= $act_date )
               {
                  $closing_status = '0'; 
               }
               else if($regndt > $lastdt)
               {
                  $closing_status = '0'; 
               }
               else if($act_date > $lastdt)
               {
                  $closing_status = '0'; 
               }
               else{
                   $closing_status = '1'; 
               }
         
             $update = mysqli_query($con,"UPDATE `fin_fnf` SET `closing_status`='$closing_status' WHERE `id` = '$approve_id'");
         
             //Condition for updating active and inactive status in mstr_emp.
             if(($regndt == $lastdt && $lastdt <= $act_date) || $regndt > $lastdt || $act_date > $lastdt)
                 {
                    $blklgin = mysqli_query($con,"UPDATE `mstr_emp` SET `status`='0' WHERE `id` = '$mstr_id'");
                 //echo mysqli_error($con);
         
         
                  //Update last working day in service register....
            
                 $empdtl = mysqli_query($con,"SELECT `mstr_ref_id` FROM `mstr_emp` WHERE `id`='$mstr_id'");
                 $res = mysqli_fetch_object($empdtl);
                 $m_ref = $res->mstr_ref_id;
                 if($m_ref == 0){
         
                     $ftchempdtl = mysqli_query($con,"UPDATE `hr_employee_service_register` SET `addnl_lst_wrking_dt`='$lastdt' WHERE `emp_name`='$mstr_id'");
                        echo $err = mysqli_error($con);                                          
         
                     } 
                  else {
         
                     $ftchempdtl = mysqli_query($con,"UPDATE `hr_employee_service_register` SET `addnl_lst_wrking_dt`='$lastdt' WHERE `ref_id`='$m_ref'");
                           echo $err = mysqli_error($con);                                            
                     }
                 }
                //Commit aND rollback...
                if($sql_updateap && $ftchempdtl && $update && $blklgin && $ftchempdtl){
                     mysqli_commit($con);
                     }
             else{
                     mysqli_rollback($con);
                     $msg = 'Approval of resignation is not sucessful.';
                  }
         
         //}
         }
         ?>

         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                 <div class="col-lg-12 col-md-12 col-sm-12">
                     <h4 class="alert-success p-3 fw-bolder">Manage Resignation Details</h4>
                     <p><span style="color:red; "><?php if(isset($msg)){ echo $msg; } ?></span></p>
                 </div>
               </div>
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <div class="panel tabbed-panel panel-info">
                         <div class="panel-heading clearfix">
                             <div class="pull-left">
                                 <ul class="nav nav-tabs">
                                    <!-- panel Navigation-->
                                    <li class="active"><a href="#all" data-toggle="tab"><b>All</b></a></li>
                                    <li><a href="#live" data-toggle="tab"><b>LIVE</b></a></li>
                                    <li><a href="#closed" data-toggle="tab"><b>CLOSED</b></a></li>
                                    <?php if($dept == '11' && $level == '1')
                                       { ?>
                                    <li><a href="#pending" data-toggle="tab"><b>PENDING</b></a></li>
                                    <?php } ?>
                                 </ul>
                             </div>
                             <div class="pull-right panel-title ">
                               <?php 
                                    //Getting details of session id.
                                    $sessionid = $_SESSION['ERP_SESS_ID'];
                                    $getdata = mysqli_query($con,"SELECT x.department_id, x.hierarchy_level FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$sessionid' UNION (SELECT x.department_id, x.hierarchy_level FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$sessionid')");
                                    //echo "SELECT x.department_id, x.hierarchy_level FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.id='$sessionid' UNION (SELECT x.id as empID, x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.id='$sessionid')";
                                    $getdatars = mysqli_fetch_object($getdata);
                                    
                                     $level = $getdatars->hierarchy_level;
                                     $dept = $getdatars->department_id;
                                    
                                     if($dept == '11' && $level != '1')
                                     {
                                    ?>
                                 <span><button onClick='javascript:location.href="resignation_entry.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD RESIGNATION DETAILS</button>
                                 </span>
                              <?php } ?>
                             </div>
                         </div>
                         <div class="panel-body">
                              <div class="tab-content">
                                 <!-- Tab content of 2nd pannel -->
                                 <!--------------------------------------- Starting of Live table panel ---------------------------------------------------------------------->  
                                 <div class="tab-pane fade " id="live">
                                    <!-- Live data table panel start-->
                                    <div class="table-responsive">
                                       <table class="table table-striped" id="live_table">
                                          <thead style="background-color:#AA4A44;color:white;">
                                             <tr>
                                                <th>#</th>
                                                <th>Name</th>
                                                <th>Department</th>
                                                <th>Location</th>
                                                <th>Date of Joining</th>
                                                <th>Date of Resignation</th>
                                                <th>Notice Period</th>
                                                <th>Last Working Date</th>
                                                <th>Operations</th>
                                             </tr>
                                          </thead>
                                          <tbody>
                                             <?php
                                                $result = mysqli_query($con,"SELECT x.*, y.fullname, k.dept_name, l.lname FROM `fin_fnf` x, `mstr_emp` y, `hr_employee_service_register` z,`hr_department` k, `hr_location` l, `hr_fin_fnf_appr` m WHERE x.`emp`=y.`id` AND x.srvc_reg_id=z.id AND z.department_id = k.id AND z.location_id=l.id AND x.id=m.fin_fnf_id AND x.`closing_status`='1' AND m.appr_status='1' order by `created_on` DESC ");
                                                
                                                
                                                    $a= 1;
                                                
                                                
                                                
                                                while($fetch=mysqli_fetch_object($result))
                                                
                                                {
                                                
                                                ?>
                                             <tr>
                                                <td><?php echo $a; ?></td>
                                                <td><?php echo $fetch->fullname; ?></td>
                                                <td><?php echo $fetch->dept_name; ?></td>
                                                <td><?php echo $fetch->lname; ?></td>
                                                <td><?php echo $fetch->joindt; ?></td>
                                                <td><?php echo $fetch->regndt; ?></td>
                                                <td><?php echo $fetch->noticeprd; ?></td>
                                                <td><?php if($fetch->extnsn_date == '0000-00-00'){echo $fetch->lastdt;}else{echo $fetch->extnsn_date;} ?></td>
                                                <td>
                                                   <a class="btn btn-danger btn-xs" onclick="window.open('widrw_extnsn_resignation.php?id=<?php echo $fetch->id;?> && btn_id=withdraw', '_blank', 'location=yes,top=100,left=400,height=325,width=750,scrollbars=yes,status=yes');" style="text-decoration:none; color:white;" class=""><b>Withdraw</b></a>
                                                   <a class="btn btn-primary btn-xs" class="btn btn-danger btn-xs" onclick="window.open('widrw_extnsn_resignation.php?id=<?php echo $fetch->id;?> && btn_id=extension&&emp_id=<?php echo $fetch->emp;?>&&srvc_reg_id=<?php echo $fetch->srvc_reg_id;?>', '_blank', 'location=yes,top=100,left=400,height=325,width=750,scrollbars=yes,status=yes');" style="text-decoration:none; color:white;" class=""><b>Extension</b></a>
                                                   <?php 
                                                      $cdate = date('Y-m-d');
                                                      if($fetch->lastdt > $cdate){ ?>
                                                   <a class="btn btn-info btn-xs" class="btn btn-danger btn-xs" href="resignation_entry.php?id=<?php echo $fetch->id; ?>&&emp_id=<?php echo $fetch->emp; ?>&&srvc_reg_id=<?php echo $fetch->srvc_reg_id;?>" class=""><b>Update</b></a>
                                                   <?php } ?>
                                                   <a href="view_resignation.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>View</b></a>
                                                   <!-- <a href="addfnf.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>-->
                                                </td>
                                             </tr>
                                             <?php $a++; } ?>
                                          </tbody>
                                       </table>
                                    </div>
                                    <!-- Table responsive tab -->
                                 </div>
                                 <!-- All data table panel end-->
                                 <!-- /.All Task Panel-->
                                 <!--------------------------------------- Starting of Closed table panel ---------------------------------------------------------------------->  
                                 <!--Closed Request Table Panel start-->
                                 <div class="tab-pane fade" id="closed">
                                    <div class="table-responsive">
                                       <table class="table table-striped" id="closed_table">
                                          <thead style="background-color:#AA4A44;color:white;">
                                             <tr>
                                                <th>#</th>
                                                <th>Name</th>
                                                <th>Department</th>
                                                <th>Location</th>
                                                <th>Date of Joining</th>
                                                <th>Date of Resignation</th>
                                                <th>Notice Period</th>
                                                <th>Last Working Date</th>
                                                <th>Operations</th>
                                             </tr>
                                          </thead>
                                          <tbody>
                                             <?php
                                                $result = mysqli_query($con,"SELECT x.*, y.fullname, k.dept_name, l.lname FROM `fin_fnf` x, `mstr_emp` y, `hr_employee_service_register` z, `hr_department` k, `hr_location` l WHERE x.`emp`=y.`id` AND x.srvc_reg_id=z.id AND z.department_id = k.id AND z.location_id=l.id AND x.`closing_status` IN ('0','2','3','4') AND date(x.created_on) < '2022-09-02'  UNION (SELECT x.*, y.fullname, k.dept_name, l.lname FROM `fin_fnf` x, `mstr_emp` y, `hr_employee_service_register` z, `hr_department` k, `hr_location` l, `hr_fin_fnf_appr` m WHERE x.`emp`=y.`id` AND x.srvc_reg_id=z.id AND z.department_id = k.id AND z.location_id=l.id AND x.id=m.fin_fnf_id AND x.`closing_status` IN ('0','2','3','4') AND date(x.created_on) >= '2022-09-02' AND m.appr_status='1') ORDER BY created_on DESC");
                                                
                                                
                                                    $b = 1;
                                                
                                                while($fetch=mysqli_fetch_object($result))
                                                
                                                {
                                                
                                                ?>
                                             <tr>
                                                <td><?php echo $b; ?></td>
                                                <td><?php echo $fetch->fullname; ?></td>
                                                <td><?php echo $fetch->dept_name; ?></td>
                                                <td><?php echo $fetch->lname; ?></td>
                                                <td><?php echo $fetch->joindt; ?></td>
                                                <td><?php echo $fetch->regndt; ?></td>
                                                <td><?php echo $fetch->noticeprd; ?></td>
                                                <td><?php if($fetch->extnsn_date == '0000-00-00'){ echo $fetch->lastdt; }else{ echo $fetch->extnsn_date; } ?></td>
                                                <td>
                                                   <?php if($fetch->closing_status == '0' && $fetch->closing_status != '4' )
                                                      {?>
                                                   <a class="btn btn-danger btn-xs mb-1" onclick="window.open('widrw_extnsn_resignation.php?id=<?php echo $fetch->id;?> && btn_id=withdraw_f', '_blank', 'location=yes,top=100,left=400,<?php IF($_SESSION['ERP_SESS_ID'] == '24'){ echo 'height=475';} else{ echo 'height=250';} ?>,width=900,scrollbars=yes,status=yes');" style="text-decoration:none; color:white;" class=""><b>Withdraw</b></a>
                                                   <?php } ?>
                                                   <a href="view_resignation.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>View</b></a>
                                                </td>
                                             </tr>
                                             <?php $b++; } ?>
                                          </tbody>
                                       </table>
                                    </div>
                                    <!-- Table responsive tag-->
                                 </div>
                                 <!-- Tab Contentof 2nd panel Ends-->
                                 <!--------------------------------------- Starting of Pending table panel ---------------------------------------------------------------------->  
                                 <!--Closed Request Table Panel start-->
                                 <div class="tab-pane fade" id="pending">
                                    <div class="table-responsive">
                                       <table class="table table-striped" id="pending_table">
                                          <thead style="background-color:#AA4A44;color:white;">
                                             <tr>
                                                <th>#</th>
                                                <th>Name</th>
                                                <th>Department</th>
                                                <th>Location</th>
                                                <th>Date of Joining</th>
                                                <th>Date of Resignation</th>
                                                <th>Notice Period</th>
                                                <th>Last Working Date</th>
                                                <th>Operations</th>
                                             </tr>
                                          </thead>
                                          <tbody>
                                             <?php
                                                $result = mysqli_query($con,"SELECT x.*, y.fullname, k.dept_name, l.lname FROM `fin_fnf` x, `mstr_emp` y, `hr_employee_service_register` z, `hr_department` k, `hr_location` l,`hr_fin_fnf_appr` m WHERE x.`emp`=y.`id` AND x.srvc_reg_id=z.id AND z.department_id = k.id AND z.location_id=l.id AND x.id=m.fin_fnf_id AND m.`appr_status`='0' order by x.`created_on` DESC ");
                                                
                                                
                                                
                                                
                                                    $b = 1;
                                                
                                                
                                                
                                                while($fetch=mysqli_fetch_object($result))
                                                
                                                {
                                                
                                                ?>
                                             <tr>
                                                <td><?php echo $b; ?></td>
                                                <td><?php echo $fetch->fullname; ?></td>
                                                <td><?php echo $fetch->dept_name; ?></td>
                                                <td><?php echo $fetch->lname; ?></td>
                                                <td><?php echo $fetch->joindt; ?></td>
                                                <td><?php echo $fetch->regndt; ?></td>
                                                <td><?php echo $fetch->noticeprd; ?></td>
                                                <td><?php if($fetch->extnsn_date == '0000-00-00'){echo $fetch->lastdt;}else{echo $fetch->extnsn_date;} ?></td>
                                                <td>
                                                   <?php 
                                                      if($dept == '11' && $level != '1')
                                                      {
                                                      ?>
                                                   <a href="view_resignation.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>View</b></a>
                                                   <?php }else{ ?>
                                                   <a href="mng_resignation.php?approveid=<?php echo $fetch->id; ?>" onClick="return confirm('Are you sure to Approve?');"  style="text-decoration:none;" class="btn btn-success btn-xs"><b>Approve</b></a>
                                                   <button  class="btn btn-danger btn-xs" style="font-weight: bold;" id="reject<?php echo $fetch->id;?>">Reject</button>
                                                   <a href="view_resignation.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>View</b></a>
                                                   <?php } ?>
                                                   <script>
                                                      $(document).on('click', '#reject<?php echo $fetch->id; ?>', function(e) {
                                                              swal({
                                                                title: 'Message',
                                                                input: 'textarea',
                                                                inputPlaceholder: 'Please type Your Message',
                                                                showCancelButton: true,
                                                                confirmButtonText: 'Submit',
                                                                showLoaderOnConfirm: true,
                                                                preConfirm: (email) => {
                                                                  return new Promise((resolve) => {
                                                                    setTimeout(() => {
                                                                      if (email === 'example@email.com') {
                                                                        swal.showValidationError(
                                                                          'This email is already taken.'
                                                                        )
                                                                      }
                                                                      resolve()
                                                                    }, 2000)
                                                                  })
                                                                },
                                                                allowOutsideClick: false
                                                              }).then((result) => {
                                                                if (result.value) {
                                                      
                                                                               var msg = result.value;
                                                                               var rej_id = <?php echo $fetch->id; ?>;
                                                                              //alert(msg);
                                                                              if(msg != ''){
                                                                                  $.ajax({
                                                                                      url:'rej_reg_msg.php',
                                                                                      data:{message:msg,reject_id:rej_id},
                                                                                      type:'POST',
                                                                                      success:function(bat){
                                                                                          var sd = $.trim(bat);
                                                                                          //$('#spid').html(sd);
                                                                                        //alert(sd);
                                                                                      }
                                                      
                                                                                  });
                                                                              }
                                                      
                                                      
                                                                  swal({
                                                                    type: 'success',
                                                                    title: "<b style='color:red;'>Resignation Successfully Rejected!</b>",
                                                                    html: 'Your Submitted Message: ' + result.value,
                                                      
                                                                  }).then(function() {
                                                                     window.location = "<?php echo SITE_URL; ?>/basic/hr/mng_resignation.php";
                                                                    });
                                                      
                                                                }
                                                              });
                                                      
                                                          });
                                                   </script>
                                                </td>
                                             </tr>
                                             <?php $b++; } ?>
                                          </tbody>
                                       </table>
                                    </div>
                                    <!-- Table responsive tag-->
                                 </div>
                                 <!-- Tab Contentof 2nd panel Ends-->
                                 <!--------------------------------------- Starting of Approved/Reject table panel ---------------------------------------------------------------------->  
                                 <!--Closed Request Table Panel start-->
                                 <div class="tab-pane fade in active" id="all">
                                    <div class="table-responsive">
                                       <table class="table table-striped" id="approved_table">
                                          <thead style="background-color:#AA4A44;color:white;">
                                             <tr>
                                                <th>#</th>
                                                <th>Name</th>
                                                <th>Department</th>
                                                <th>Location</th>
                                                <th>Date of Joining</th>
                                                <th>Date of Resignation</th>
                                                <th>Notice Period</th>
                                                <th>Last Working Date</th>
                                                <th>Status</th>
                                                <th>Operations</th>
                                             </tr>
                                          </thead>
                                          <tbody>
                                             <?php
                                                $result = mysqli_query($con,"SELECT x.*, y.fullname, k.dept_name, l.lname, m.appr_status FROM `fin_fnf` x, `mstr_emp` y, `hr_employee_service_register` z, `hr_department` k, `hr_location` l,`hr_fin_fnf_appr` m WHERE x.`emp`=y.`id` AND x.srvc_reg_id=z.id AND z.department_id = k.id AND z.location_id=l.id AND x.id=m.fin_fnf_id AND m.`appr_status` IN ('0','1','2') order by x.`created_on` DESC ");
                                                
                                                
                                                    $b = 1;
                                                
                                                
                                                
                                                while($fetch=mysqli_fetch_object($result))
                                                
                                                {
                                                
                                                ?>
                                             <tr>
                                                <td><?php echo $b; ?></td>
                                                <td><?php echo $fetch->fullname; ?></td>
                                                <td><?php echo $fetch->dept_name; ?></td>
                                                <td><?php echo $fetch->lname; ?></td>
                                                <td><?php echo $fetch->joindt; ?></td>
                                                <td><?php echo $fetch->regndt; ?></td>
                                                <td><?php echo $fetch->noticeprd; ?></td>
                                                <td><?php if($fetch->extnsn_date == '0000-00-00'){echo $fetch->lastdt;}else{echo $fetch->extnsn_date;} ?></td>
                                                <td><?php if($fetch->closing_status == '2'){ echo '<p style="color:orange;"><b>Withdraw</b></p>'; }else if($fetch->closing_status == '3'){ echo '<p style="color:orange;"><b>Withdraw</b></p>'; }else if($fetch->appr_status == '1'){ echo '<p style="color:green;"><b>Approved</b></p>'; }else if($fetch->appr_status == '0'){ echo '<p style="color:orange;"><b>Pending</b></p>'; }else{ echo '<p style="color:red;"><b>Rejected</b></p>'; }?></td>
                                                <td>
                                                   <a href="view_resignation.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>View</b></a>
                                                </td>
                                             </tr>
                                             <?php $b++; } ?>
                                          </tbody>
                                       </table>
                                    </div>
                                    <!-- Table responsive tag-->
                                 </div>
                                 <!-- Tab Contentof 2nd panel Ends-->
                              </div>
                              <!-- /.tab Content -->
                         </div>
                     </div>
                  </div>
               </div>
            </section>
         </div>
          <!-- /#page-wrapper -->
         <?php require_once('../new_footer.php');?>

      <script>
         $(document).ready(function() {
             $('#live_table').DataTable();
             $('#closed_table').DataTable(
             {
                 //table.fnPageChange(2,true);
             });
             $('#pending_table').DataTable();
             $('#approved_table').DataTable();
         } );
      </script>
