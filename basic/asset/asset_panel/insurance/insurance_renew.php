<?php 
   require_once('../../../config.php'); 
   require_once('../../../auth.php');
   include_once('../../../workflownotif.php');
   include_once('../../../approvalmatrixfunction.php');
   require_once '../../../new_header.php';
   ?>
<?php 

   if (isset($_POST['update'])) {
      //echo "<pre>";print_r($_POST);exit;
       $id = $_GET['id'];
       //$a_id = $_GET['a_id'];
       $date = $_POST['ren_date'];
       $ins_valid = $_POST['validins'];
       $ins_comp = $_POST['ins_comp'];
       $ins_no = $_POST['ins_no'];
       $created_on = date('Y-m-d H:i:s');
       $updated_by = $_SESSION['ERP_SESS_ID'];
       $ip_addrs  = $_SERVER['REMOTE_ADDR'];
       $fname2 = pathinfo($_FILES['att_ins']['name'], PATHINFO_FILENAME); // Returns Filename without extention  a
       $exn2 = pathinfo($_FILES['att_ins']['name'], PATHINFO_EXTENSION); // Returns extention without Filename   jpg
         if($_FILES['att_ins']['name'] == '') {
           $docs3 = isset($_POST['att']) ? $_POST['att'] : '';
         }
         else {
           $docs3 = $fname2.'-'.time().'.'.$exn2;
         }
   
         $target3 = "ve_ins/";
         $target = $target3 . $docs3;

         $pic=($_FILES['att_ins']['name']);
   
         if(move_uploaded_file($_FILES['att_ins']['tmp_name'], $target)) {
           echo "The file ". basename( $_FILES['att_ins']['name']). " has been uploaded, and your information has been added to the directory of ins";
         } 
         else  {
           echo "Sorry, there was a problem uploading your file of ins.";
         }
          $qry = mysqli_query($con,"UPDATE aset_update_ins SET fltr_status = '0' WHERE name_id = '$id'");
          $query = mysqli_query($con,"INSERT INTO `aset_update_ins` (`name_id`, `date`,`valid_date`,`ins_comp`,`ins_no`,`attach`,`updated_by`,`status`,`fltr_status`,`appr_status`,`stage`,`created_on`) VALUES ('$id','$date', '$ins_valid','$ins_comp', '$ins_no', '$docs3','$updated_by','1','2','0','0','$created_on')");

          $last_id = mysqli_insert_id($con);

          $query2 = "INSERT INTO `aset_update_ins_msg`(`ins_id`, `approved_by`, `status`, `app_status`, `stage_no`, `message`, `stage_remark`, `created_on`,`ip_addrs`) VALUES ('$last_id', '$updated_by', '0', '0', '0','$itemmsg', '','$created_on','$ip_addrs')";

          $result2 = mysqli_query($con, $query2);
   
         // $query3 = mysqli_query($con,"UPDATE aset_stock_entry_vechile SET`ins_valid` = '$ins_valid',`ins_file` = '$docs3',`date` = '$date',`ins_comp` = '$ins_comp',`ins_no` = '$ins_no' WHERE `name_id`= '$id'");
   
         if($qry && $query && $query2) {
             $created_on = date('Y-m-d H:i:s');
             $page_url = "asset/asset_panel/insurance/insurance_list.php";
             $menuid = getMenuById($con,$page_url);
             $sessionid      = $_SESSION['ERP_SESS_ID'];
             $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $_SESSION['ERP_SESS_ID'] . ""; 
             $efqcr = mysqli_query($con, $eqcr);
             $egqcr = mysqli_fetch_object($efqcr);
             $created_by = $egqcr->fullname;
             $stage_no = 0;
             $status = 0;
             $sessionid      = $_SESSION['ERP_SESS_ID'];
             $deptid = getdeptid($con,$sessionid);
             $reciever = getapprover($con,$menuid,$stage_no,$status,'','',$deptid,'');
              //$last_id = mysqli_insert_id($con);
             
             $qry = mysqli_query($con,"SELECT auto_serial,description FROM aset_stock_entry WHERE id = $id");
             $qryy = mysqli_fetch_object($qry);

             $notificationmsg = "Insurance of ".$qryy->description." with Asset No ".$qryy->auto_serial." raised by ".$_SESSION['ERP_SESS_FULLNAME']. " waiting for approval in your side.";

              saveNotice($con, $id,"Insurance Update", '', "asset/asset_panel/insurance/insurance_view.php?id=".$id."&a_id=".$last_id."", '', $notificationmsg, $reciever, $sessionid, $created_on);
           echo "<script>alert('Insurance Updated successfully.');window.location.replace('insurance_list.php');</script>";
         }
       } 
   ?>
<?php
   if(isset($_GET['id'])) {
   $id = $_GET['id'];
   $edit_data = mysqli_query($con,"SELECT y.*,y.id as yid,z.* FROM  aset_stock_entry y,aset_stock_entry_vechile z WHERE  y.id = z.name_id AND y.id = '$id'  order by z.id");
   
   $edit_value = mysqli_fetch_object($edit_data);
   //echo"<pre>";print_r($edit_value);
   }
   ?>
<div id="page-wrapper">
   <section class="top-sec">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3 fw-bolder text-center">Update Insurance
               <span class="float-right list_icon mt-1">
               <a href="insurance_list.php" ><i class="fa-duotone fa-square-left fa-xl"></i></a>
               </span>
            </h4>
         </div>
      </div>
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">
               <div class="panel-body p-1">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <form class="form-row" name="form" method="POST" class="forms-sample" enctype="multipart/form-data">
                        <div class="col-lg-3">
                           <div class="form-group">
                              <?php
                              $qry = mysqli_query($con,"SELECT * FROM aset_update_ins WHERE name_id = $id ORDER BY id DESC LIMIT 1");
                              $qry1 = mysqli_fetch_object($qry);
                              ?>
                              <label for="ins_no">Date:</label>
                              <input type="text" class="form-control" name="ins_no" id="ins_no" value="<?php if($edit_value->date != '0000-00-00'){echo $qry1->date;}?>" placeholder="YYYY-MM-DD" disabled>  
                              <input type="hidden" class="form-control" name="ins_id" id="ins_id" value="<?php echo $edit_value->name_id;?>" >
                           </div>
                        </div>
                        <div class="col-lg-3">
                           <div class="form-group">
                              <label for="ins_no">Ins No:</label>
                              <input type="text" class="form-control" name="ins_no" id="ins_no" value = '<?php if($edit_value->ins_no != ' '){echo $edit_value->ins_no;}?>'>
                           </div>
                        </div>
                        <div class="col-lg-3">
                           <div class="form-group">
                              <label for="valid_ins">Current Valid upto:</label>
                              <input type="text" class="form-control" name="valid_ins" id="valid_ins" placeholder="YYYY-MM-DD" value = '<?php if($edit_value->ins_valid != ' '){echo $qry1->valid_date;}?>'  disabled> 
                           </div>
                        </div>
                        <div class="col-lg-3">
                           <div class="form-group">
                              <label for="ins_no">Insurance Company:</label>
                              <input type="text" class="form-control" name="ins_comp" id="ins_comp" value = '<?php if($edit_value->ins_comp != ' '){echo $edit_value->ins_comp;}?>'>
                           </div>
                        </div>
                        <?php
                           if($edit_value->ins_file != '')
                           {
                             ?>
                        <div class="col-lg-3">
                           <div class="form-group">
                              <label for="att_ins">Attached Document:</label>
                              <a href="ve_ins/<?php echo $qry1->ins_file; ?>" target="_blank"><?php echo $qry1->attach; ?></a>  
                           </div>
                        </div>
                        <?php } ?> 
                        <div class="col-lg-3">
                           <div class="form-group date">
                              <label for="ins_no">Renew Date:</label>
                              <input type="text" class="form-control" name="ren_date" id="ren_date" placeholder="YYYY-MM-DD" >   
                           </div>
                        </div>
                        <div class="col-lg-3">
                           <div class="form-group date">
                              <label for="valid_ins">Valid upto:</label>
                              <input type="text" class="form-control" name="validins" id="validins" placeholder="YYYY-MM-DD"  > 
                           </div>
                        </div>
                        <div class="col-lg-3">
                           <div class="form-group">
                              <label for="att_ins">Attach:</label>
                              <input type="file" class="form-control" name="att_ins" id="att_ins"  value="ve_ins/*"  >  
                              <input type="hidden" class="form-control" name="att" id="att" value="<?php echo $qry1->attach; ?>">
                           </div>
                        </div>
                        <div class="col-lg-12" >
                           <input type="submit" name="update"  id="update" value="update" class="btn btn-success mr-2"  class="btn btn-success mr-2" style="float: right;" >  
                           <input type="button" name="insurance_history"  id="insurance_history" value="Insurance Histoty" class="btn btn-success mr-2"  class="btn btn-success mr-2" style="float: left;" >  
                        </div>
                        <div class="col-lg-12" style="margin-top: 10px;">
                           <div id="ins_history"></div>
                        </div>
                     </form>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>
</div>
<?php require_once('../../../new_footer.php'); ?>
<script type="text/javascript">
   $(document).ready(function(){
   
     $("#insurance_history").click(function(){
       var idm = $("#ins_id").val();
       if( idm != '') {
         $.ajax({
           url:"insurance_history.php",
           data:{s_id:idm},
           type:'POST',
           success:function(data) {
             var sd = $.trim(data);
             $("#ins_history").html(sd);
           }
         });
         // $("#asset_history").show();
       }
     });
   
   });
</script>
<script type="text/javascript">
   $(document).ready(function(){
   
     $("#update").click(function(){
       var date = $('#ren_date').val();
       var valid = $('#validins').val();
       console.log(valid);
       console.log(date);
   
       if(date ==  '')
       {
         $('#ren_date').css("border","2px solid #ec1313");
         alert("Please provide the renew date");
         $('#ren_date').focus();
         return false;
       } 
       if(valid ==  '')
       {
         console.log(valid);
         $('#validins').css("border","2px solid #ec1313");
         $('#ren_date').css("border","1px solid #D3D3D3");
         alert("Please provide the valid upto date");
         $('#validins').focus();
         return false;
       } 
       else 
       {
         return true;
       }
   
     });
   
   });
   
   
   
   $('.date').datetimepicker({
     allowInputToggle: true,
     showClose: true,
     showClear: true,
     showTodayButton: true,
     format:'YYYY-MM-DD',
     icons: {
      time:'fa-sharp fa-solid fa-alarm-clock',
      date:'fa-duotone fa-trash-can',
      up:'fa fa-chevron-up',
      down:'fa fa-chevron-down',
      previous:'fa fa-chevron-left',
      next:'fa fa-chevron-right',
      today:'fa fa-chevron-up',
      clear:'fa fa-trash',
      close:'fa fa-close'
    },
   });
</script>