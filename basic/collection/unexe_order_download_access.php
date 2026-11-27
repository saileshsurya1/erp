<?php 
require_once('../auth.php'); 
require_once('../config.php');
include_once('../workflownotif.php');
include_once('../approvalmatrixfunction.php'); 
require_once ('../new_header.php');

if (isset($_GET['id'])) {
  $id = $_GET['id'];
  $access_id = $_GET['access_id'];
  $menu_link = $_GET['menu_link'];

  $sessionid =  $_SESSION['ERP_SESS_ID'];
  
  $menu_lnk = substr($menu_link, strpos($menu_link, "/") + 1);

  $menu_id=getMenuById($con,$menu_link);

  $get_data1 = mysqli_query($con, "SELECT * FROM module_download_access  WHERE id = '$access_id'");
  $all_fetch = mysqli_fetch_object($get_data1);

   $emp_details_sql=mysqli_query($con,"SELECT * FROM hr_employee_service_register WHERE emp_name='$all_fetch->request_by'");
   if(mysqli_num_rows($emp_details_sql)>0){
    $emp_details_res=mysqli_fetch_object($emp_details_sql);
    $dept_id=$emp_details_res->department_id;
   }else{
    $qry = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$all_fetch->request_by'");
    $res = mysqli_fetch_object($qry);
    $m_ref = $res->mstr_ref_id;
    if($m_ref == 0){
    $ftchmstrdata = mysqli_query($con, "SELECT z.dept_name,z.id, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND x.id='$name_id'");
    } else {
    $ftchmstrdata = mysqli_query($con, "SELECT z.dept_name,z.id, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.ref_id='$m_ref'");
    }
    $afmstrdata =mysqli_fetch_object($ftchmstrdata);
    $dept_id=$afmstrdata->id;
   }

  $get_data = mysqli_query($con, "SELECT * FROM module_inputter_matrix  WHERE id = '$id'");
  $fetch = mysqli_fetch_object($get_data);
}//exit;

?>
<?php 
if(isset($_GET['page']) && isset($_GET['tab'])){
    $page_name=$_GET['page'];
    $tab_name=$_GET['tab'];
    $page="../approvals/pendingapprovals.php";
}else{
    $page=$menu_lnk;
    $tab_name="";
}//exit;

?>
<script>
$(document).ready(function() {

<?php
    $da_appr_query=mysqli_query($con,"SELECT * FROM module_download_right_appr WHERE da_id='$access_id'");
    $appr_code="during";   
    


    $layout_sql=mysqli_query($con,"SELECT * FROM approval_layout WHERE (apprv_code='$appr_code' OR apprv_code='all') AND sts_button!=3");

    if(mysqli_num_rows($layout_sql)>0){
    while($layout_row=mysqli_fetch_object($layout_sql))
    {
    ?>
   $('#<?php echo $layout_row->d_name?>_Submit').on('click', function(event) {
    var msg = $('#<?php echo $layout_row->d_name?>_msg').val();
    //alert(msg);
    var aprform = $('#<?php echo $layout_row->d_name?>formdata');
    
    if (msg == '') {
        $('#<?php echo $layout_row->d_name?>_msg').css("border", "2px solid #ec1313");
        $('#<?php echo $layout_row->d_name?>_msg').focus();
        return false;
    }
    $.ajax({
        url: "ajax_dld_access_status_updt.php",
         //   data: {
         //     'msg': msg,'apprdate': apprdate,'foodid' : foodid,'menu_id':menu_id,'action': 'approve'
         //   },
        data:aprform.serialize()+"&action=<?php echo $layout_row->d_name?>",
        type: 'POST',
        success: function(data) {
        //alert(data);
          if (data == 1) {
            swal({
              title: 'Download Right',
              text: 'Successfully Approved !',
              type: 'success',
              confirmButtonColor: '#27934b'
             },function(){ 
               window.location = "<?php echo $page; ?>";
            });
          }
        }
      });
  });
<?php
  }}
?>


 
  $('#rply_submit').on('click', function(event) {
    var msg = $('#query_msg').val();
    var aprform = $('#query_reply');
    if (msg == '') {
        $('#msg').css("border", "2px solid #ec1313");
        $('#msg').focus();
        return false;
    }
    $.ajax({
        url: "ajax_dld_access_status_updt.php",
         //   data: {
         //     'msg': msg,'apprdate': apprdate,'foodid' : foodid,'menu_id':menu_id,'action': 'approve'
         //   },
        data:aprform.serialize()+"&action=query_reply",
        type: 'POST',
        success: function(data) {
        //alert(data);
          if (data == 1) {
            swal({
              title: 'Download Right',
              text: 'Successfully Replyed!',
              type: 'success',
              confirmButtonColor: '#27934b'
             },function(){ 
               window.location = "<?php echo $page; ?>";
            });
          }
        }
      });
  });


 $('#releasesubmit').on('click', function(event) {
    var msg = $('#relmsg').val();
    var aprform = $('#releaseformdata1');
    //alert(msg);
    if (msg == '') {
       $('#relmsg').css("border", "2px solid #ec1313");
       $('#relmsg').focus();
       return false;
    }else{
    $.ajax({
        url: "ajax_dld_access_status_updt.php",
         //   data: {
         //     'msg': msg,'apprdate': apprdate,'foodid' : foodid,'menu_id':menu_id,'action': 'approve'
         //   },
        data:aprform.serialize()+"&action=release",
        type: 'POST',
        success: function(data) {
        //alert(data);
          if (data == 1) {
            swal({
              title: 'Download Right',
              text: 'Successfully Released !',
              type: 'success',
              confirmButtonColor: '#27934b'
             },function(){ 
               window.location = "<?php echo $page; ?>";
            });
          }
        }
      });
     }
  });  

});
</script>
    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
              <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
                 <!-- <h6 class="fw-bolder m text-center text-danger">* Kindly don't refresh the page while Entering the Details.</h6> -->
              </div>
              <div class="col-lg-2 col-md-2 col-sm-1 col-xs-1">
                 <div class="list_icon text-right mt-1">
                     <!-- <a href="new_index.php"><i class="fa-solid fa-square-left fa-2xl"></i></a> -->
                   </div>
              </div>
           </div>
           <div class="row">
                 <?php if(isset($_GET['page']) && $_GET['page']=='pending_approval'){?>
                 <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-right">
                   <button onClick='javascript:location.href="<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php"' class="btn btn-warning btn-xs">Back</button>
                 </div>
                 <?php }else{?>
                 <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-right">
                   <button onClick='javascript:location.href="<?php echo $menu_lnk;?>"' class="btn btn-warning btn-xs">Back</button>
                 </div>
                 <?php }?>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"> 
                   <h5 class="fw-bolder border-bottom">APPROVAL DETAILS:</h5>
                   <form name="form" method="post" class="forms-sample">
                      <div class="form-row mt-1">
                         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                              <label for="cmpny_nme">Module : </label>
                              <?php
                              $getmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->main_menu_id'");
                              $ftchmod = mysqli_fetch_object($getmod);
                              echo $ftchmod->menu_nme;
                              ?>                         
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="po_no">Sub-Module </label>
                              <?php
                              $getsubmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->parent_menu_id'");
                              $ftchsubmod = mysqli_fetch_object($getsubmod);
                              echo $ftchsubmod->menu_nme;
                              ?>                     
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="cmpny_nme">Next Menu : </label>
                              <?php
                              $getsubsubmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->menu_id'");
                              $ftchsubsubmod = mysqli_fetch_object($getsubsubmod);
                              echo $ftchsubsubmod->menu_nme;
                              ?>                       
                            </div>
                         </div>
                          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="po_no">Category : </label>
                              <?php
                              $getcat = mysqli_query($con, "SELECT * FROM module_inputter_matrix_details WHERE parent_id = '$fetch->id'");
                              if (mysqli_num_rows($getcat) > 0) {
                              $ftchcat = mysqli_fetch_assoc($getcat);
                              $cat = $ftchcat['category'];
                              echo $cat;
                              } else {
                              echo "Not Available";
                              }
                              ?>                      
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="date">Category Type : </label>
                              <?php
                              $getcattpe = mysqli_query($con, "SELECT category_type FROM module_inputter_matrix_details WHERE parent_id = '$fetch->id'");
                              $fetchdept = mysqli_fetch_assoc($getcattpe);
                              $dept = $fetchdept['category_type'];
                              if ($dept == 0) {
                              $getdept = mysqli_query($con, "SELECT dept_name FROM hr_department WHERE id = '$fetch->id'");
                              $ftchcattpe = mysqli_fetch_assoc($getdept);
                              $cattpe = $ftchcattpe['dept_name'];
                              echo $cattpe;
                              } elseif ($dept == 1) {

                              echo "OFFICE";
                              } elseif ($dept == 2) {

                              echo "SITE";
                              } else {
                              echo "Not Available";
                              }
                              ?>                      
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="customer_id">Request By : </label>
                              <?php
                              $getcreator = mysqli_query($con, "SELECT * FROM mstr_emp WHERE id = '$all_fetch->request_by'");
                              // echo "SELECT * FROM mstr_emp WHERE id = '$fetch->created_by'";
                              if (mysqli_num_rows($getcreator) > 0) {
                              $fetch_creator = mysqli_fetch_assoc($getcreator);
                              $crtr = $fetch_creator['fullname'];
                              echo $crtr;
                              } else {
                              echo "Not Available";
                              }
                              ?>                        
                            </div>
                         </div>
                         <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="po_date">Status : </label>
                           <?php
                           if($all_fetch->approve_status!=0 && $all_fetch->approve_status!=2 && $all_fetch->approve_status!=6 && $all_fetch->approve_status!=4){

                           $sql_query=mysqli_query($con,"SELECT * FROM module_download_right_appr WHERE da_id='$access_id' AND status='1' ORDER BY id DESC LIMIT 0,1");
                           $dwnld_fetch=mysqli_fetch_object($sql_query);
                           $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=$dwnld_fetch->action_by";
                           $efqcr = mysqli_query($con, $eqcr);
                           $egqcr = mysqli_fetch_object($efqcr);
                           $message=$dwnld_fetch->message;
                           echo "Approved by:" .$egqcr->fullname."(Stage-".$all_fetch->stage_no.")";
                           }else if($all_fetch->approve_status==6){

                           $sql_query=mysqli_query($con,"SELECT * FROM module_download_right_appr WHERE da_id='$access_id' AND status='6' ORDER BY id DESC LIMIT 0,1");
                           $dwnld_fetch=mysqli_fetch_object($sql_query);
                           $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=$dwnld_fetch->action_by";
                           $efqcr = mysqli_query($con, $eqcr);
                           $egqcr = mysqli_fetch_object($efqcr);
                           $message=$dwnld_fetch->message;
                           echo "Canceled by:".$egqcr->fullname."(Stage-".$all_fetch->stage_no.")";
                           }else if($all_fetch->approve_status==4){

                           $sql_query=mysqli_query($con,"SELECT * FROM master_hold_details WHERE table_id='$access_id' AND status_table='module_download_access' ORDER BY id DESC LIMIT 0,1");
                           $dwnld_fetch=mysqli_fetch_object($sql_query);
                           $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=$dwnld_fetch->hold_by";
                           $efqcr = mysqli_query($con, $eqcr);
                           $egqcr = mysqli_fetch_object($efqcr);
                           $message=$dwnld_fetch->message;
                           $stage_no=$all_fetch->stage_no+1;
                           echo "Hold by:".$egqcr->fullname."(Stage-".$stage_no.")";
                           }else{

                           $sql_query=mysqli_query($con,"SELECT * FROM module_download_right_appr WHERE da_id='$access_id' AND status='1' ORDER BY id DESC LIMIT 0,1");
                           if(mysqli_num_rows($sql_query)>0){
                           $dwnld_fetch=mysqli_fetch_object($sql_query);
                           $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=$dwnld_fetch->action_by";
                           $efqcr = mysqli_query($con, $eqcr);
                           $egqcr = mysqli_fetch_object($efqcr);
                           $message=$dwnld_fetch->message;

                           }else{
                           $message="";
                           }
                           $pend_stage_no=$all_fetch->stage_no+1;
                           $currentstage=$all_fetch->stage_no;
                           $status=$all_fetch->approve_status;
                           $tot_stage=getTotalapprovalstage($con,$menu_id,"","");
                           if($tot_stage!=$pend_stage_no){
                           echo "Pending at:"."Stage-".$pend_stage_no;
                           }else{
                           echo "Pending at:"."Final Stage";
                           }
                           $creat_by=$all_fetch->request_by;
                           $dept_id=getdeptid($con,$creat_by);
                            $gettable = 'module_download_right_appr';
                            $colfield1 = 'da_id';
                            $colfield2 = 'action_by';
                            $colfield3 = 'status';
                            $refdata1 = $_GET['id'];
                           if($dept_id!=""){
                           $emp_ids = checkbutton($con,$menu_id,$currentstage,$status,"","",$dept_id,"",$gettable,$colfield1,$refdata1,$colfield2,$colfield3,$creat_by);

                           if($emp_ids!=0){
                           $emp_array=explode(",", $emp_ids);

                           }else{
                           $emp_array=array();
                           }
                           }else{
                           $emp_ids=0;
                           $emp_array=array();
                           }
                           $count_employee=count($emp_array);
                           if($count_employee<5){
                           echo "(";
                           for($i=0;$i<$count_employee;$i++){
                           $emp_id=$emp_array[$i];
                           $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`='$emp_id'";
                           $efqcr = mysqli_query($con, $eqcr);
                           $egqcr = mysqli_fetch_object($efqcr);
                           $act_by = $egqcr->fullname;
                           $last_emp_cnt=$count_employee-1;
                           if($last_emp_cnt==$i){
                           echo $act_by;
                           }else{
                           echo $act_by." OR ";
                           }
                           }   
                           echo ")";
                           }
                           }
                           ?>                        
                            </div>
                         </div>
                         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group">
                               <label for="customer_id">Message : </label>
                              <?php
                              if($all_fetch->stage_no!=""){
                              echo $all_fetch->access_message;
                              }
                              ?>                           
                            </div>
                         </div>
                      </div>
                   </form>
                </div>
               <?php
               $sessionid =  $_SESSION['ERP_SESS_ID'];

               $emptype =  '';
               //$totalstage =  $all_fetch->totalapprovalstage;
               $stage_no =  $all_fetch->stage_no;
               $currentstage=$all_fetch->stage_no;
               //$nextstage =  $all_fetch->nextapprovalstage;
               $status = $all_fetch->approve_status;
               $act_by = $all_fetch->act_by;
               $access_time = $all_fetch->access_time;
               $access_time_type = $all_fetch->access_time_type;
               $menuid=$menu_id;
               $creat_by=$all_fetch->request_by;
               $dept_id=getdeptid($con,$creat_by);

                $gettable = 'module_download_right_appr';
                $colfield1 = 'da_id';
                $colfield2 = 'action_by';
                $colfield3 = 'status';
                $refdata1 = $_GET['id'];

               $sql_query=mysqli_query($con,"SELECT * FROM module_download_right_appr WHERE action_by='$sessionid' AND da_id='$access_id' AND (status='1' OR status='2')");

               $da_appr_query=mysqli_query($con,"SELECT * FROM module_download_right_appr WHERE da_id='$access_id'");



               if($dept_id!=""){
               $emp_ids = checkbutton($con,$menuid,$currentstage,$status,"","",$dept_id,"",$gettable,$colfield1,$refdata1,$colfield2,$colfield3,$creat_by);

               if($emp_ids!=0){
               $emp_id_array=explode(",", $emp_ids);
               }else{
               $emp_id_array=array();
               }
               }else{
               $emp_ids=0;
               $emp_id_array=array();
               }

               //print_r($emp_id_array);
               if($tab_name!="intimation"){
               ?>
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                  <?php if($status!=6) { ?>
                  <div class="panel-heading clearfix p-1 bg-dark">
                      <div class="pull-left">
                        <div class="nav nav-pills">
                        <?php 
                        if($status!=6 && $status!=4 && $status!=1) { 
                            $appr_code="during"; 

                            if($emp_ids!=0 && in_array($sessionid, $emp_id_array)){


                            $layout_sql=mysqli_query($con,"SELECT layout.*,mstr_st.id as mstr_sts_id,mstr_st.svalue as mstr_sts_value FROM `approval_layout` layout,`mstr_status` mstr_st WHERE (layout.apprv_code='$appr_code' OR layout.apprv_code='all') AND layout.sts_button!='3' AND mstr_st.id=layout.sts_button ORDER BY layout.sts_button");

                            if(mysqli_num_rows($layout_sql)>0){
                            while($layout_row=mysqli_fetch_object($layout_sql))
                            {
                        ?>
                            <a href="#<?php echo $layout_row->d_name;?>-pills" role="button" data-toggle="tab" aria-expanded="false"><button class="btn btn lg" style="background-color: <?php echo $layout_row->color; ?>;color: white;"><?php echo strtoupper($layout_row->name);?></button></a>

                        <?php }}}else{
                            $layout_sql=mysqli_query($con,"SELECT * FROM approval_layout WHERE apprv_code='all' AND sts_button!=3");

                            if(mysqli_num_rows($layout_sql)>0){
                            while($layout_row=mysqli_fetch_object($layout_sql))
                            {
                        ?>
                            <a href="#<?php echo $layout_row->d_name;?>-pills" role="button" data-toggle="tab" aria-expanded="false"><button class="btn btn lg" style="background-color: <?php echo $layout_row->color; ?>;color: white;"><?php echo strtoupper($layout_row->name);?></button></a>
                        <?php }}}}?>
                        <?php 
                        if($status!=6 && $status!=1 && $status==4 && in_array($sessionid, $emp_id_array))
                        { 
                        ?>
                            <a class="btn btn-primary" href="#release-pills" role="button" data-toggle="tab" aria-expanded="false">Release</a>
                        <?php }?>

                        <!--  <a class="btn btn-primary" href="#intimation-pills" role="button" data-toggle="tab" aria-expanded="false">Intimation</a>
                        <a class="btn btn-primary act2" href="#query-pills" role="button" data-toggle="tab" aria-expanded="false">Query</a>
                        <a class="btn btn-primary" href="#audit-pills" role="button" data-toggle="tab" aria-expanded="false">Audit</a>
                        <a class="btn btn-primary" href="#objecter-pills" role="button" data-toggle="tab" aria-expanded="false">Object</a> -->
                        </div>
                     </div>
                      <div class="panel-title pull-right p-0">
                        <div class="list_icon text-right">
                            
                        </div>
                      </div>
                  </div>
                  <!-- /.panel-heading -->
                  <div class="panel-body p-1">
                     <div class="tab-content p-0">
                        <?php 
                        if($status!=6 && $status!=4 && $status!=1) { 
                        $da_appr_query=mysqli_query($con,"SELECT * FROM module_download_right_appr WHERE da_id='$access_id'");
                        $appr_code="during";

                        if($emp_ids!=0 && in_array($sessionid, $emp_id_array)){
                        $layout_sql=mysqli_query($con,"SELECT layout.*,mstr_st.id as mstr_sts_id,mstr_st.svalue as mstr_sts_value FROM `approval_layout` layout,`mstr_status` mstr_st WHERE (layout.apprv_code='$appr_code' OR layout.apprv_code='all') AND layout.sts_button!='3' AND mstr_st.id=layout.sts_button ORDER BY layout.sts_button");
                        }else{
                        $layout_sql=mysqli_query($con,"SELECT * FROM approval_layout WHERE apprv_code='all' AND sts_button!=3"); 
                        }

                        if(mysqli_num_rows($layout_sql)>0){
                        $layout_sl=1;
                        while($layout_row=mysqli_fetch_object($layout_sql))
                        {
                        $mstr_sts_sql=mysqli_query($con,"SELECT * FROM mstr_status WHERE id='$layout_row->sts_button'");
                        if(mysqli_num_rows($mstr_sts_sql)>0){
                            $mstr_sts_row=mysqli_fetch_object($mstr_sts_sql);
                            $mstr_status=$mstr_sts_row->svalue;
                            
                        if($mstr_status==1 || $mstr_status==6 || $mstr_status==7 || $mstr_status==9){
                        if($layout_sl==1){
                        $act="active in";
                        }else{
                        $act="";   
                        }
                        ?>
                        <div class="tab-pane fade <?php echo $act;?>" id="<?php echo $layout_row->d_name;?>-pills">
                           <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="<?php echo $layout_row->d_name;?>formdata">
                           <div class="row">
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="cancel_rf"><h5 class="fw-bolder m-0"><?php echo $mstr_sts_row->sname;?> Message</h5></label>
                                    <textarea class="form-control" name="<?php echo $layout_row->d_name;?>_msg" id="<?php echo $layout_row->d_name;?>_msg" rows="3" style="resize: none;" required="" placeholder=""></textarea>
                                 </div>
                              </div>
                               <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                 <input type="hidden" name="f_id" value="<?= $access_id; ?>" id="f_id">
                                 <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                                 <input type="hidden" name="custage" value="<?= $all_fetch->stage_no; ?>" id="custage">
                                 <input type="hidden" name="status" value="<?= $all_fetch->approve_status; ?>" id="status">
                                 <input type="hidden" name="creator" value="<?= $all_fetch->request_by; ?>" id="creator">
                                 <input type="hidden" name="access_time" value="<?= $access_time ?>" id="access_time">
                                 <input type="hidden" name="access_time_type" value="<?= $access_time_type ?>" id="access_time_type">
                                 <input type="hidden" name="mstr_status" value="<?= $mstr_status ?>" id="mstr_status">
                                 <button type="button" name="<?php echo $layout_row->d_name;?>_Submit" id="<?php echo $layout_row->d_name;?>_Submit" value="SUBMIT" class="btn btn-success mr-2 mt-4" >SUBMIT</button>
                              </div>
                           </div>
                           </form>
                        </div>
                        <?php 
                        }else if($mstr_status==4){
                        if($layout_sl==1){
                        $act="active in";
                        }else{
                        $act="";   
                        }
                        ?>
                        <div class="tab-pane fade <?php echo $act;?>" id="<?php echo $layout_row->d_name;?>-pills">
                           <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="<?php echo $layout_row->d_name;?>formdata">
                           <div class="row">
                              <div class="col-lg-5 col-md-6 col-sm-6 col-xs-12">
                                  <div class="form-group">
                                     <label>Hold Days</label>
                                     <input type="number" class="form-control" name="hold_days" id="hold_days">
                                   </div>
                              </div>
                              <div class="col-lg-5 col-md-6 col-sm-6 col-xs-12">
                                  <div class="form-group">
                                    <label for="cancel_rf">Hold Message</label>
                                    <textarea class="form-control" name="<?php echo $layout_row->d_name?>_msg" id="<?php echo $layout_row->d_name?>_msg" rows="3" style="resize: none;" required="" placeholder="Message"></textarea>
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                 <button type="button" name="<?php echo $layout_row->d_name?>_Submit" id="<?php echo $layout_row->d_name?>_Submit" value="SUBMIT" class="btn btn-warning mr-2 mt-4" >SUBMIT</button>
                                <input type="hidden" name="f_id" value="<?= $_GET['access_id']; ?>" id="f_id">
                                <input type="hidden" name="menu_id" value="<?= $menu_id; ?>" id="menu_id2">
                                <input type="hidden" name="custage" value="<?= $all_fetch->stage_no; ?>" id="custage">
                                <input type="hidden" name="status" value="<?= $all_fetch->approve_status; ?>" id="status">
                                <input type="hidden" name="creator" value="<?= $all_fetch->request_by; ?>" id="creator">
                                <input type="hidden" name="access_time" value="<?= $access_time ?>" id="access_time">
                                <input type="hidden" name="mstr_status" value="<?= $mstr_status ?>" id="mstr_status">
                                <input type="hidden" name="access_time_type" value="<?= $access_time_type ?>" id="access_time_type">
                              </div>
                           </div>
                           </form>
                        </div>
                        <?php 
                        }else if($mstr_status==8){
                        if($layout_sl==1){
                        $act="active in";
                        }else{
                        $act="";   
                        }
                        ?>
                        <div class="tab-pane fade <?php echo $act;?>" id="<?php echo $layout_row->d_name;?>-pills">
                           <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="<?php echo $layout_row->d_name;?>formdata">
                           <div class="row">
                              <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                  <div class="form-group">
                                     <label>Employee Name</label>
                                     <select class="form-control select2" multiple="multiple" id="emp_id1" name="emp_id1[]">
                                          <option value="">---Select---</option>
                                          <?php
                                          $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                                          $efq = mysqli_query($con, $eq);
                                          while ($egq = mysqli_fetch_object($efq)) {
                                          ?>
                                          <option value="<?php echo $egq->id;?>"><?php echo $egq->fullname;?></option>
                                          <?php } ?>
                                     </select>
                                  </div>
                              </div>
                              <script>
                                  $('#emp_id1').select2();
                              </script>
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="cancel_rf">Audit Message</label>
                                    <textarea class="form-control" name="<?php echo $layout_row->d_name;?>_msg" id="<?php echo $layout_row->d_name;?>_msg" rows="3" style="resize: none;" required="" placeholder=""></textarea>
                                 </div>
                              </div>
                               <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                 <input type="hidden" name="f_id" value="<?= $access_id; ?>" id="f_id">
                                 <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                                 <input type="hidden" name="custage" value="<?= $all_fetch->stage_no; ?>" id="custage">
                                 <input type="hidden" name="status" value="<?= $all_fetch->approve_status; ?>" id="status">
                                 <input type="hidden" name="creator" value="<?= $all_fetch->request_by; ?>" id="creator">
                                 <input type="hidden" name="mstr_status" value="<?= $mstr_status ?>" id="mstr_status">
                                 <button type="button" name="<?php echo $layout_row->d_name;?>_Submit" id="<?php echo $layout_row->d_name;?>_Submit" value="SUBMIT" class="btn btn-success mr-2 mt-4" >SUBMIT</button>
                              </div>
                           </div>
                           </form>
                        </div>
                        <?php
                        }
                        $layout_sl++;
                        }}}}else if($status!=1 && $status!=6 && $status==4 && in_array($sessionid, $emp_id_array)) { ?>
                        <div class="tab-pane fade active in" id="release-pills">
                            <form method="post" enctype="multipart/form-data" id="releaseformdata1">
                            <div class="row">
                               <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="cancel_rf"><h5 class="fw-bolder m-0">Release Message</h5></label>
                                    <textarea class="form-control" name="relmsg" id="relmsg" rows="3" style="resize: none;" required="" placeholder="Message"></textarea>
                                 </div>
                               </div>
                               <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                 <button type="button" name="releasesubmit" id="releasesubmit" value="SUBMIT" class="btn btn-success mr-2 mt-4" >Release</button>
                                 </div>
                                 <input type="hidden" name="f_id" value="<?= $_GET['access_id']; ?>" id="f_id">
                                 <input type="hidden" name="menu_id" value="<?= $menu_id; ?>" id="menu_id2">
                                 <input type="hidden" name="custage" value="<?= $all_fetch->stage_no; ?>" id="custage">
                                 <input type="hidden" name="status" value="<?= $all_fetch->approve_status; ?>" id="status">
                                 <input type="hidden" name="creator" value="<?= $all_fetch->request_by; ?>" id="creator">
                                 <input type="hidden" name="access_time" value="<?= $access_time ?>" id="access_time">
                                 <input type="hidden" name="access_time_type" value="<?= $access_time_type ?>" id="access_time_type">
                              </div>
                            </form>
                        </div>
                        <?php }?>
                     </div>
                  </div>

                <?php }?>
                  <!-- /.panel-body -->
               </div>
              </div>
              
               <?php 
               $sql_query=mysqli_query($con,"SELECT * FROM module_download_right_appr WHERE da_id='$access_id'");
               if(mysqli_num_rows($sql_query)>0){
               ?>
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
               <div class="panel panel-default">
                   <div class="panel-heading bg-dark">
                      <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approval Details:</h5>
                   </div>
                   <!-- /.panel-heading -->
                   <div class="panel-body">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                          <div class="table-responsive">
                              <table class="table table-striped table-bordered table-hover">
                                 <thead>
                                    <tr class="bg-success">
                                       <th style="width: 73px;">Sl.NO</th>
                                       <th>Status</th>
                                       <th>Action By</th>
                                       <th>Message</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php 
                                    $sql_query=mysqli_query($con,"SELECT * FROM module_download_right_appr WHERE da_id='$access_id'");
                                    $sl=0;
                                    while($dwnld_fetch=mysqli_fetch_object($sql_query)){
                                    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=$dwnld_fetch->action_by";
                                    $efqcr = mysqli_query($con, $eqcr);
                                    $egqcr = mysqli_fetch_object($efqcr);
                                    ?>
                                    <tr>
                                       <td><?php echo ++$sl;?></td>
                                       <td><?php if($dwnld_fetch->status==1){echo "Approved";}elseif($dwnld_fetch->status==6){echo "Canceled";}elseif($dwnld_fetch->status==4){echo "Hold";}elseif($dwnld_fetch->status==0){echo "Released";}elseif($dwnld_fetch->status==7){echo "Intimation";}elseif($dwnld_fetch->status==8){echo "Query";}?></td>
                                       <td><?php echo $egqcr->fullname;?></td> 
                                       <td><?php echo $dwnld_fetch->message;?></td>
                                    </tr>
                                    <?php }?>
                                 </tbody>
                            
                              </table>
                           </div>
                        </div>
                        
                   </div>
               </div>
              </div>
              <?php } ?>
              <?php if($tab_name=="query"){
              $sql_query_q=mysqli_query($con,"SELECT * FROM master_query_details WHERE table_id='$access_id' AND menuid='$menuid'");?>
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
               <div class="panel panel-default">
                   <div class="panel-heading bg-dark">
                      <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Query Details:</h5>
                   </div>
                   <!-- /.panel-heading -->
                   <div class="panel-body">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                          <div class="table-responsive">
                              <table class="table table-striped table-bordered table-hover">
                                 <thead>
                                    <tr class="bg-success">
                                       <th style="width: 73px;">Sl.NO</th>
                                       <th>Date</th>
                                       <th>Action By</th>
                                       <th>Reply</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php 
                                    
                                    $sql_query_q=mysqli_query($con,"SELECT * FROM master_query_details WHERE table_id='$access_id' AND menuid='$menuid'");
                                    $sl=0;
                                    while($dwnld_fetch_q=mysqli_fetch_object($sql_query_q)){
                                    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=$dwnld_fetch_q->query_by";
                                    $efqcr = mysqli_query($con, $eqcr);
                                    $egqcr = mysqli_fetch_object($efqcr);
                                    ?>
                                    <tr>
                                       <td><?php echo ++$sl;?></td>
                                       <td><?php echo $dwnld_fetch_q->query_date;?></td>
                                       <td><?php echo $egqcr->fullname;?></td>
                                       <td><button type="button" name="rply" id="rply<?php echo $dwnld_fetch_q->id;?>" class="btn btn-success btn-xs">Reply</button></td>
                                    </tr>
                                    <script>

                                    // This Script is Dynamic Hide/Show for "Message Box" Table.

                                    $(document).ready(function(){

                                    $("#cmc_showdetaili<?php echo $dwnld_fetch_q->id;?>").hide();

                                    $("#rply<?php echo $dwnld_fetch_q->id;?>").click(function(){

                                    $("#cmc_showdetaili<?php echo $dwnld_fetch_q->id;?>").slideToggle();

                                    });
                                    });

                                    </script>
                                    <tr>
                                        <td colspan="5">
                                        <table class="table table-striped" id="cmc_showdetaili<?php echo $dwnld_fetch_q->id;?>"style="border: 3px double darkred;">
                                        
                                        <tr>
                                            <td colspan="5">
                                            <form method="POST" name="query_reply" id="query_reply">
                                                <div class="col-lg-8">
                                                    <div class="form-group">
                                                    <label for="msg">Massage</label>
                                                    <textarea name="query_msg" id="query_msg" class="form-control"></textarea>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="form-group">
                                                    <button type="button" name="rply_submit" id="rply_submit" value="Reply" class="btn btn-success mr-2 mt-4" >Submit</button>
                                                    <input type="hidden" name="f_id" value="<?= $_GET['access_id']; ?>" id="f_id">
                                                    <input type="hidden" name="menu_id" value="<?= $menu_id; ?>" id="menu_id2">
                                                    <input type="hidden" name="custage" value="<?= $all_fetch->stage_no; ?>" id="custage">
                                                    <input type="hidden" name="status" value="<?= $all_fetch->approve_status; ?>" id="status">
                                                    <input type="hidden" name="creator" value="<?= $all_fetch->request_by; ?>" id="creator">
                                                    <input type="hidden" name="query_id" value="<?php echo $dwnld_fetch_q->id;?>" id="access_time">
                                                    </div>
                                                </div>
                                            </form>
                                            </td>
                                        </tr>
                                        </table>
                                        </td>
                                    </tr>
                                    <?php }?>
                                 </tbody>
                            
                              </table>
                           </div>
                        </div>
                        
                   </div>
               </div>
              </div>
              <?php }}else{?>
              <?php 
              $sql_query_intimation=mysqli_query($con,"SELECT * FROM master_intimation_details WHERE table_id='$access_id' AND menuid='$menuid'");
              if(mysqli_num_rows($sql_query_intimation)){
              ?>
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
               <div class="panel panel-default">
                   <div class="panel-heading bg-dark">
                      <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Intimation Details:</h5>
                   </div>
                   <!-- /.panel-heading -->
                   <div class="panel-body">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                          <div class="table-responsive">
                              <table class="table table-striped table-bordered table-hover">
                                 <thead>
                                    <tr class="bg-success">
                                       <th style="width: 73px;">Sl.NO</th>
                                       <th>Intimation By</th>
                                       <th>Date</th>
                                       <th>Message</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php 
                                    $sql_query_intimation=mysqli_query($con,"SELECT * FROM master_intimation_details WHERE table_id='$access_id' AND menuid='$menuid'");
                                    $sl=0;
                                    while($dwnld_fetch_intimation=mysqli_fetch_object($sql_query_intimation)){
                                    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=$dwnld_fetch_intimation->intimation_by";
                                    $efqcr = mysqli_query($con, $eqcr);
                                    $egqcr = mysqli_fetch_object($efqcr);
                                    ?>
                                    <tr>
                                       <td><?php echo ++$sl;?></td>
                                       <td><?php echo $egqcr->fullname;?></td> 
                                       <td><?php echo $dwnld_fetch_intimation->intimation_date;?></td> 
                                       <td><?php echo $dwnld_fetch_intimation->message;?></td>
                                    </tr>
                                    <?php }?>
                                 </tbody>
                            
                              </table>
                           </div>
                        </div>
                        
                   </div>
               </div>
              </div>
            <?php }}?>
            </div>
        </section>
    </div>
    <!-- /#page-wrapper -->
<?php require_once('../new_footer.php'); ?>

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
  

   
 


