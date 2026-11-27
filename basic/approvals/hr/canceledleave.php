<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include('../conditionsformatrix.php'); ?>
<?php include('../functions.php'); ?>


<?php
if(isset($_GET['approve_id']))
{
    $approve_id = $_GET['approve_id'];
//if($_SESSION['ERP_SESS_ID'] == '216') {

    $sql_update = mysqli_query($con,"UPDATE hr_leave_cancel SET first_approve_status ='1' WHERE id='$approve_id'");

    $sql_cnl = mysqli_query($con,"SELECT x.lv_app_req,x.id AS cid,x.created_by,y.* FROM hr_leave_cancel x,hr_chk_lv_cancel y WHERE x.unique_id = y.unique_id AND x.id='$approve_id'");
    
     while($fetch_cnl = mysqli_fetch_object($sql_cnl))
     {
     $sql_mtch_lv = mysqli_query($con,"SELECT x.unique_id,x.fullday AS fdy,x.halfday,y.* FROM hr_leave_app x,hr_chk_leave y WHERE x.unique_id = y.unique_id AND x.created_by='$fetch_cnl->created_by' AND x.req_no='$fetch_cnl->lv_app_req' AND y.dated='$fetch_cnl->dated'");
     /*s*/
     $fetch_mtch_lv = mysqli_fetch_object($sql_mtch_lv);

     /*$sq_upt_status = mysqli_query($con,"UPDATE hr_chk_leave SET cancel_status='1' WHERE dated='$fetch_mtch_lv->dated' AND unique_id='$fetch_mtch_lv->unique_id'");
        //echo "UPDATE hr_chk_leave SET cancel_status='1' WHERE dated='$fetch_mtch_lv->dated' AND unique_id='$fetch_mtch_lv->unique_id'";*/

     if($fetch_mtch_lv->fullday == 'fullday'){
     /* echo $fetch_mtch_lv->fullday;
         echo '<br>';*/
        $full = 1;
      }else{
         $full = 0;
      }
      if(($fetch_mtch_lv->first_half == '1st_half' || $fetch_mtch_lv->first_half == '0.5') || ($fetch_mtch_lv->second_half == '2nd_half' || $fetch_mtch_lv->second_half == '0.5')){
        
          $half = '0.5';
      }else{
         $half = 0;
      }
         $initial_halfday=$fetch_mtch_lv->halfday;
         $cal_hlfdy=$initial_halfday/2;
        $full_day = $fetch_mtch_lv->fdy - $full;
        $half_day = $cal_hlfdy - $half;
        //echo $full."<br>";
        //echo $full_day."<br>";
        $total = $full_day +  $half_day ;
         $aftrcal_hlfday=$half_day/0.5;
         
      $sq_upt_status = mysqli_query($con,"UPDATE hr_leave_app SET cncl_status='1',fullday='$full_day',halfday='$aftrcal_hlfday',t_lv_apply='$total' WHERE unique_id='$fetch_mtch_lv->unique_id'");
      $sq_upt_cancel_status = mysqli_query($con,"UPDATE hr_chk_leave SET cancel_status='1' WHERE id='$fetch_mtch_lv->id' AND dated='$fetch_cnl->dated'");
        /* echo $fetch_mtch_lv->fdy;
         echo '<br>';
         echo $full_day;
         echo '<br>';
         echo $fetch_mtch_lv->halfday;
         echo '<br>';
         echo $half_day;
         echo '<br>';
          echo $total;
         echo '<br>';
*/
         
       
}

      // $sq_upt_self_status = mysqli_query($con,"UPDATE hr_leave_cancel SET self_cnl_status='1' WHERE id='$fetch_cnl->id'");
//}
}
?>
<?php
if(isset($_GET['reapply_id']))
{
    $reapply_id = $_GET['reapply_id'];
//if($_SESSION['ERP_SESS_ID'] == '216') {

    $sql_update = mysqli_query($con,"UPDATE hr_leave_app SET reapply_status ='1',first_approve_status ='0' WHERE id='$reapply_id'");
//}
}
?>


<!-- Custom CSS -->
<link href="../css/startmin.css" rel="stylesheet">


<div class ="row" style="margin-top:10px;">
  <div class="col-lg-12">
    <div class="panel panel-default">
      <div class="panel-body" style="margin:10px;">
      <!-- uy -->
        <div class="panel tabbed-panel panel-info">
          
          
                            <div class="panel-body">
                            <div class="col-lg-12">
                                   <section class="home-content-top">

    
    <!--our-quality-shadow-->
    
    
    <div class="tabbable-panel">
      <div class="tabbable-line" style="margin:10px;">
       <ul class="nav nav-tabs tabtop" >
                  
            
                  <?php 
    
                       $sessionid=$_SESSION['ERP_SESS_ID'];
           
                       if(ReportingorNot($con,$sessionid)>0){
                            //Query for count pending request for office employee.
                                $sql_count_mypendingo = mysqli_query($con,"SELECT DISTINCT y.*,x.lv_app_req,x.id AS cnl_id,x.self_cnl_status,x.first_approve_status AS first FROM hr_leave_cancel x,hr_leave_app y, hr_employee_service_register z WHERE x.lv_app_req=y.req_no AND x.first_approve_status ='0' AND y.from_date >
(SELECT 
 (IF
  ((SELECT COUNT(*) FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=y.`name` GROUP BY b.hamd_req_id DESC LIMIT 1)>0,
   (SELECT LAST_DAY(CONCAT(a.`pyear`,'-',a.`pmonth`,'-01')) AS dater FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=y.`name` GROUP BY b.hamd_req_id ORDER BY b.id DESC LIMIT 1),
   ('2021-01-01')
  ))AS ldt) AND  x.self_cnl_status !='1'  AND y.cncl_status NOT IN('2') AND y.srvc_id=z.id AND z.reporting_person='$sessionid' ORDER BY x.id DESC");
                                $count_mypendingo = mysqli_num_rows($sql_count_mypendingo);?>
                           
                                   <li> <a href="#tab_default3" data-toggle="tab">Pending&nbsp;&nbsp;&nbsp;( <?php echo  $count_mypendingo ;?> )</a></li>
                            
                          <?php }
                                ?>
                
            
        </ul>
        <div class="tab-content margin-tops margin-bottom">
       
         <div class="tab-pane fade in active" id="tab_default3">
           <div class="col-md-12">
<!---------------------pending tab----------------------> 
<div class="table-responsive">       
<table class="table table-striped table-hover table-bordered tblc">
                <thead>
                  <tr>
                  <th style="text-align: center;">SL.NO.office</th>
                <th style="text-align: center;">NAME</th>
                <th style="text-align: center;">LOCATION</th>
                <th style="text-align: center;">REQ NO.</th>
                <th>START DATE</th>
                <th>END DATE</th> 
                <!-- <th>NO. OF LV DURATION</th> 
                <th>NO. OF AAPLY LV</th> -->
                <th style="text-align: center;">Operation</th>
                </tr>
                </thead>
                <tbody>
                  <?php
                  $z = 1;
                  $ra = $_SESSION['ERP_SESS_ID'];
                  $sql_ftchpn = mysqli_query($con,"SELECT DISTINCT y.*,x.lv_app_req,x.id AS cnl_id,x.self_cnl_status,x.first_approve_status AS first FROM hr_leave_cancel x,hr_leave_app y, hr_employee_service_register z WHERE x.lv_app_req=y.req_no AND x.first_approve_status ='0' AND y.from_date >
(SELECT 
 (IF
  ((SELECT COUNT(*) FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=y.`name` GROUP BY b.hamd_req_id DESC LIMIT 1)>0,
   (SELECT LAST_DAY(CONCAT(a.`pyear`,'-',a.`pmonth`,'-01')) AS dater FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=y.`name` GROUP BY b.hamd_req_id ORDER BY b.id DESC LIMIT 1),
   ('2021-01-01')
  ))AS ldt) AND  x.self_cnl_status !='1'  AND y.cncl_status NOT IN('2') AND y.srvc_id=z.id AND z.reporting_person='$ra' ORDER BY x.id DESC");
                  while($fetch_listpn = mysqli_fetch_object($sql_ftchpn)){  
    //--------------------------------------------------Fetching full name and location name.
         $eidpn=$fetch_listpn->name;// Here eid means employ's mstr_emp table id.
        
        $qrypn = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$eidpn'");
        $respn = mysqli_fetch_object($qrypn);
        $apn = $respn->mstr_ref_id;
        if($apn == 0){
			
         $ftchfrmsrvcpn = mysqli_query($con, "SELECT x.id, x.fullname, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND x.id='$eidpn'");
         $mstrdatapn =mysqli_fetch_object($ftchfrmsrvcpn);
        
         } else {
          
         $ftchfrmsrvcpn = mysqli_query($con, "SELECT x.id, x.fullname, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.ref_id='$apn'");
         $mstrdatapn =mysqli_fetch_object($ftchfrmsrvcpn);
	
   
        }
        
        //query to fetch master data
                  
                  ?>
                  <tr>
                    <td style="text-align: center;"><?php echo $z;?></td>
                    <td style="text-align: center;"><?php echo $mstrdatapn->fullname;?></td>
                    <td style="text-align: center;"><?php echo $mstrdatapn->lname;?></td>
                    <td style="text-align: center;"><?php echo $fetch_listpn->req_no;?></td>
                     <td><?php echo $fetch_listpn->from_date;?></td>
                    <td><?php echo $fetch_listpn->to_date;?></td>
                   <!-- <td><?php echo $fetch_list->lv_duration;?></td>
                    <td><?php echo $fetch_list->t_lv_apply;?></td> -->
                
                    <td  style="text-align: center;" nowrap><a href="<?php echo SITE_URL; ?>/basic/hr/leave_cnl_view.php?view_id=<?php echo $fetch_listpn->cnl_id;?>&req=<?php echo $fetch_listpn->lv_app_req;?>"><button  class="btn btn-warning btn-xs" style="font-weight: bold;">VIEW</button></a>
                        
                        
                       <a href="<?php echo SITE_URL; ?>/basic/approvals/hr/canceledleave.php?approve_id=<?php echo $fetch_listpn->cnl_id;?>"><button  class="btn btn-primary btn-xs" style="font-weight: bold;" onClick="return confirm('Are you sure to Approve?');">Approve</button></a>
                        <button  class="btn btn-danger btn-xs" style="font-weight: bold;" id="reject<?php echo $fetch_listpn->cnl_id;?>">Reject</button>
                      
                       
                         <script>

    $(document).on('click', '#reject<?php echo $fetch_listpn->cnl_id;?>', function(e) {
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
                             var rej_id = <?php echo $fetch_listpn->cnl_id;?>;
                            //alert(msg);
                            if(msg != ''){
                                $.ajax({
                                    url:'<?php echo SITE_URL; ?>/basic/hr/check_cnl_msg.php',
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
                  title: "<b style='color:red;'>Leave Cancel Successfully Rejected!</b>",
                  html: 'Your Submitted Message: ' + result.value
                }).then(function() {
                   window.location = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
                  });

              }
            });
        });
</script>

                    </td>
                  </tr>
                <?php $z++;} ?>
                 
                </tbody>
              </table>
           
 </div>
               </div>
  
          </div>
             
        </div>
          </div>
        </div>
</section>
                            </div>
    
                  </div>
              </div>
<!-- uy -->
<!-- /.table-responsive -->
      </div>
    <!-- panel body ends-->
           </div>
      </div>
  </div>
<!-- /row ends here -->


<script>
<?php
  if($sq_upt_cancel_status){
  ?>
 
    window.location = "../../approvals/pendingapprovals.php";

<?php } ?>
</script>
<script>
$(document).ready(function() { 
 
  $('.tbla').DataTable();
    $('.tblb').DataTable();
    $('.tblc').DataTable();
     $('#tbl').DataTable();
});
</script>