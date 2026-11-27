<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include('../conditionsformatrix.php'); ?>
<?php include('../functions.php'); ?>

<?php
if(isset($_GET['approve_id']))
{
    $approve_id = $_GET['approve_id'];
//if($_SESSION['ERP_SESS_ID'] == '216') {

    $sql_updateap = mysqli_query($con,"UPDATE hr_leave_app SET first_approve_status ='1',reapply_status ='0' WHERE id='$approve_id'");
    //echo mysqli_error($con);
    

  if($sql_updateap){
  ?>
<script>
 
     window.location = "../../approvals/pendingapprovals.php";

    </script>
<?php } 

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
<!-- <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> -->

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
    
    
    <div class="tabbable-panel" >
      <div class="tabbable-line" style="margin-top:10px;">
        <ul class="nav nav-tabs tabtop" >
                   
          
                 
                  <?php 

                       $sessionid=$_SESSION['ERP_SESS_ID'];
           
                       if(ReportingorNot($con,$sessionid)>0){
                            //Query for count pending request for office employee.
                                $sql_count_mypendingo = mysqli_query($con,"SELECT * FROM hr_leave_app x, hr_employee_service_register y WHERE x.srvc_id=y.id AND x.first_approve_status='0' AND x.reapply_status='0' AND x.cncl_status NOT IN ('1','2') AND y.reporting_person='$_SESSION[ERP_SESS_ID]'");
                                $count_mypendingo = mysqli_num_rows($sql_count_mypendingo);?>
                           
                                   <li class="active"> <a href="#tab_default3" data-toggle="tab">Pending&nbsp;&nbsp;&nbsp;( <?php echo  $count_mypendingo ;?> )</a></li>
                              
                          <?php }
                             
                                ?>
                
            
        </ul>
        <div class="tab-content margin-tops">
            
 
            <div class="tab-pane fade in active" id="tab_default3">
              <div class="col-md-12">
          <!----------------------------------Pending Table------------------------------------->
                 <table class="table table-striped table-hover table-bordered tbl">
                <thead>
                  <tr>
                  <th>SL.NO.</th>
                <th>NAME</th>
                <th>LOCATION</th>
                <th>START DATE</th>
                <th>END DATE</th> 
                <th>NO. OF LV DURATION</th> 
                <th>NO. OF APPLY LV</th>
                <th>OPERATION</th>
                </tr>
                </thead>
                <tbody>
                  <?php
                  $z = 1;
                  $sql_ftch3 = mysqli_query($con,"SELECT x.* FROM hr_leave_app x, hr_employee_service_register y WHERE x.srvc_id=y.id AND x.from_date >
(SELECT 
 (IF
  ((SELECT COUNT(*) FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=x.`name` GROUP BY b.hamd_req_id DESC LIMIT 1)>0,
   (SELECT LAST_DAY(CONCAT(a.`pyear`,'-',a.`pmonth`,'-01')) AS dater FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=x.`name` GROUP BY b.hamd_req_id ORDER BY b.id DESC LIMIT 1),
   ('2021-01-01')
  ))AS ldt) AND x.first_approve_status='0' AND x.reapply_status ='0' AND x.cncl_status NOT IN ('1','2') AND y.reporting_person='$_SESSION[ERP_SESS_ID]' ORDER BY x.id DESC");
                  while($fetch_list3 = mysqli_fetch_object($sql_ftch3)){
                      //--------------------------Fetching data from emoployee service register.
        $eid3=$fetch_list3->name;// Here eid means employ's mstr_emp table id.
        
        $qry3 = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$eid3'");
        $res3 = mysqli_fetch_object($qry3);
        $a3 = $res3->mstr_ref_id;
        if($a3 == 0){
			
         $ftchfrmsrvc3 = mysqli_query($con, "SELECT x.id, x.fullname, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND x.id='$eid3'");
         $mstrdata3 =mysqli_fetch_object($ftchfrmsrvc3);
          
         } else {
          
         $ftchfrmsrvc3 = mysqli_query($con, "SELECT x.id, x.fullname, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.ref_id='$a3'");
         $mstrdata3 =mysqli_fetch_object($ftchfrmsrvc3);
	
   
        }
        
        //query to fetch master data
                  ?>
                  <tr>
                    <td><?php echo $z;?></td>
                    <td><?php echo $mstrdata3->fullname;?></td>
                    <td><?php echo $mstrdata3->lname;?></td>
                    <td><?php echo $fetch_list3->from_date;?></td>
                    <td><?php echo $fetch_list3->to_date;?></td>
                    <td><?php echo $fetch_list3->lv_duration;?></td>
                    <td><?php echo $fetch_list3->t_lv_apply;?></td>
                
                    <td nowrap><a href="<?php echo SITE_URL; ?>/basic/hr/leave_view.php?view_id=<?php echo $fetch_list3->id;?>"><button  class="btn btn-warning btn-xs" style="font-weight: bold;">VIEW</button></a>
                       
                      
                       <a href="<?php echo SITE_URL; ?>/basic/approvals/hr/appliedleave.php?approve_id=<?php echo $fetch_list3->id;?>"><button  class="btn btn-primary btn-xs" style="font-weight: bold;" onClick="return confirm('Are you sure to Approve?');">Approve</button></a>
                       <button  class="btn btn-danger btn-xs" style="font-weight: bold;" id="reject<?php echo $fetch_list3->id;?>">Reject</button>
                       
                        <script>

    $(document).on('click', '#reject<?php echo $fetch_list3->id;?>', function(e) {
        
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
                             var rej_id = <?php echo $fetch_list3->id;?>;
                            //alert(msg);
                            if(msg != ''){
                                $.ajax({
                                    url:'<?php echo SITE_URL; ?>/basic/hr/check_msg.php',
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
                  title: "<b style='color:red;'>Leave Successfully Rejected!</b>",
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
$(document).ready(function() { 
  startclock ();
  $('.tbl').DataTable();
})
</script>