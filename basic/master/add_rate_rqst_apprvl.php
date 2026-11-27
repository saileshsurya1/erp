<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
   if(isset($_POST['raterqstaprvl'])){
   
   $prj_type = mysqli_real_escape_string($con,$_POST['prj_type']);
    $created_on = date('Y-m-d H:i:s');
   $stage_nmm = count($_POST['stage_nm']);
   $unique_id= date('Ymdhis');
   
   $sql = mysqli_query($con,"INSERT INTO `mstr_rate_rqst_type`(`prj_type`,`no_of_stages`,`created_on`, `unique_id`, `status`) VALUES ('$prj_type','$stage_nmm' ,'$created_on', '$unique_id', '1')");
   
   
   
   if($sql){
   
   
   
           for ($i=0; $i < $stage_nmm; $i++) { 
           $stage_nm = mysqli_real_escape_string($con, $_POST['stage_nm'][$i]);
   
           $cnt_emp = $i+1;
           $no_of_id = 'apprvl_emp_id'.$cnt_emp; 
           $totl_emp_id = count($_POST[$no_of_id]); 
   
           for ($j=0; $j < $totl_emp_id; $j++) { 
             $emp_id = mysqli_real_escape_string($con, $_POST[$no_of_id][$j]);
             $qry = mysqli_query($con, "INSERT INTO `mstr_rate_rqst_stg_aaprvl`(`stage_nm`, `apprvl_emp_id`, `unique_id`, `status`) VALUES ('$stage_nm', '$emp_id', '$unique_id', '1')");
           }
         }
   
   }
   
   if($sql){
   
     $msg = "Rate Request Approval Added Successfully.";
   }
   
   }
   
   
   
     ?>
<?php
   if(isset($_POST['upraterqstaprvl'])){
   
   $id = $_GET['id'];
   $stage_nmm = count($_POST['stage_nm']);
   
   $sql = mysqli_query($con,"UPDATE `mstr_rate_rqst_type` SET `no_of_stages`='$stage_nmm' WHERE `id`=".$id);
   
   
   
   if($sql){
   
    $dltqr = mysqli_query($con, "DELETE FROM `mstr_rate_rqst_stg_aaprvl` WHERE `unique_id`='$_POST[unique_id]'");
    $unique_id = $_POST['unique_id'];
   
           for ($i=0; $i < $stage_nmm; $i++) { 
           $stage_nm = mysqli_real_escape_string($con, $_POST['stage_nm'][$i]);
   
           $cnt_emp = $i+1;
           $no_of_id = 'apprvl_emp_id'.$cnt_emp; 
           $totl_emp_id = count($_POST[$no_of_id]); 
   
           for ($j=0; $j < $totl_emp_id; $j++) { 
             $emp_id = mysqli_real_escape_string($con, $_POST[$no_of_id][$j]);
             $qry = mysqli_query($con, "INSERT INTO `mstr_rate_rqst_stg_aaprvl`(`stage_nm`, `apprvl_emp_id`, `unique_id`, `status`) VALUES ('$stage_nm', '$emp_id', '$unique_id', '1')");
           }
         }
   
   }
   
   if($sql){
   
     $msg = "Rate Request Approval Updated Successfully.";
   }
   
   }
   
   
   
     ?>
<?php
   if(isset($_GET['id'])){
   
   $id = $_GET['id'];
   $ftqry = mysqli_query($con, "SELECT * FROM `mstr_rate_rqst_type` WHERE `id`=".$id);
   $result = mysqli_fetch_object($ftqry);
   }
   
   
    ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title><?php if (isset($_GET['id'])) { echo "Update Rate Request Approval : Suryam Group";} else { echo "Add Rate Request Approval : Suryam Group";} ?></title>
      <!-- Bootstrap Core CSS -->
      <link href="../css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../css/timeline.css" rel="stylesheet">
      <!-- Custom CSS -->
      <link href="../css/startmin.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="../css/morris.css" rel="stylesheet">
      <!-- Custom Fonts -->
      <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
      <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
      <![endif]-->
      <!-- jQuery -->
      <script src="../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../js/bootstrap.min.js"></script>
      <!-- Selectize -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
      <!-- Selectize -->
      <link rel="shortcut icon" href="../images/favicon.png" />
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <script>
         $(document).ready(function() { 
           startclock ();
         
         $('#apprvl_emp_id').selectize({ sortField: 'text'});
         
         })
      </script>
      <script type="text/javascript">
         if(window.history.replaceState){
           history.replaceState(null, null, window.location.href);
         }
      </script>
      <script>
         $(document).ready(function() {
           var max_fields = 10; 
           var wrapper = $("#newEmp"); 
           var add_button = $("#addEmp"); 
          
           
           var x = 1; 
           $(add_button).click(function(e){ 
             if(x < max_fields){ 
               x++; 
               
               $(wrapper).append('<div class="row" id="append"><div class="col-lg-9"><div class="form-group"><select class="form-control" name="apprvl_emp_id1[]" id="apprvl_emp_id" required><option value="">--Select--</option> <?php $feqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC"); while($fthem = mysqli_fetch_object($feqr)) { echo '<option value="'.$fthem->id.'">'.$fthem->fullname.'</option>'; } ?></select></div></div><button class="btn btn-danger btn-xs" id="rmv_list" style="margin-left: 15px;"><strong>X</strong></button></div>');
             }
           });
         
           $(wrapper).on("click","#rmv_list", function(e){ 
             $(this).parent('#append').remove(); x--;
           });
         });
      </script>
      <?php if (!isset($_GET['id'])) { ?>
      <script>
         $(document).ready(function() {
           var no_stages = 5; 
           var wrapper = $("#newStage"); 
           var add_button = $("#addStg"); 
           
           var x = 1; 
           var a= 80;
           $(add_button).click(function(e){ 
             if(x < no_stages){ 
               x++; 
               
               $(wrapper).append('<div class="col-lg-12" id="append2"><div class="col-lg-10" style="border: 3px double #1f5d4b; border-radius: 10px; margin-bottom: 20px;"><div class="row" style="margin-top: 10px;"><div class="col-lg-4"><div class="form-group"> <label for="stage_nm">Stage</label> <select class="form-control" name="stage_nm[]" id="stage_nm" required><option value="">--Select--</option><option value="Stage 1">Stage 1</option><option value="Stage 2">Stage 2</option><option value="Stage 3">Stage 3</option><option value="Stage 4">Stage 4</option><option value="Stage 5">Stage 5</option> </select></div></div><div class="col-lg-8"><div id="newEmp'+a+'"><div class="row"><div class="col-lg-9"><div class="form-group" required> <label for="apprvl_emp_id">Employee</label> <select class="form-control" name="apprvl_emp_id'+x+'[]" id="apprvl_emp_id"><option value="">--Select--</option> <?php $empqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC"); while ($getemp = mysqli_fetch_object($empqr)) { echo '<option value="'.$getemp->id.'">'.$getemp->fullname.'</option>'; } ?> </select></div></div><div class="col-lg-3"><div class="form-group"> <label>Add</label><div> <button type="button" class="btn btn-primary btn-xs" id="addEmp'+a+'"><strong>+</strong></button></div></div></div></div></div></div></div></div><button class="btn btn-danger" id="rmv_stg" style="margin-left: 40px;margin-top: 25px;"><strong>X</strong></button></div>');
         
         
                   var max_fields = 10;
                   var wrap = $("#newEmp"+a);
                   var add_btn = $("#addEmp"+a);
         
                   var l = 1;
         
                   $(add_btn).click(function(e){ 
                     if(l < max_fields){ 
                       l++; 
         
                       $(wrap).append('<div class="row" id="append3"><div class="col-lg-9"><div class="form-group"><select class="form-control" name="apprvl_emp_id'+x+'[]" id="apprvl_emp_id" required><option value="">--Select--</option> <?php $feqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC"); while($fthem = mysqli_fetch_object($feqr)) { echo '<option value="'.$fthem->id.'">'.$fthem->fullname.'</option>'; } ?></select></div></div><button class="btn btn-danger btn-xs" id="rmv_emp" style="margin-left: 15px;"><strong>X</strong></button></div>');
                     }
                   });
         
                   $(wrap).on("click","#rmv_emp", function(e){
                     $(this).parent('#append3').remove(); 
                     l--;
                   });
                   
         
               a++;
             }
           });
         
           $(wrapper).on("click","#rmv_stg", function(e){ //user click on remove text
             $(this).parent('#append2').remove(); x--;
           });
         });
      </script>
      <?php } else {
         $id_nw = $_GET['id'];
         $gtstgqr = mysqli_query($con, "SELECT DISTINCT x.`stage_nm` FROM `mstr_rate_rqst_stg_aaprvl` x,`mstr_rate_rqst_type` y WHERE x.`unique_id` = y.`unique_id` AND y.`id`='$id_nw' ");
         
         $cnt_rows = mysqli_num_rows($gtstgqr);
         ?>
      <script>
         $(document).ready(function() {
           var no_stages = 5; 
           var wrapper = $("#newStage"); 
           var add_button = $("#addStg"); 
           
           var x = <?php echo $cnt_rows; ?>; 
           var a= 80;
           $(add_button).click(function(e){ 
             if(x < no_stages){ 
               x++; 
               
               $(wrapper).append('<div class="col-lg-12" id="append2"><div class="col-lg-10" style="border: 3px double #1f5d4b; border-radius: 10px; margin-bottom: 20px;"><div class="row" style="margin-top: 10px;"><div class="col-lg-4"><div class="form-group"> <label for="stage_nm">Stage</label> <select class="form-control" name="stage_nm[]" id="stage_nm" required="required" ><option value="">--Select--</option><option value="Stage 1">Stage 1</option><option value="Stage 2">Stage 2</option><option value="Stage 3">Stage 3</option><option value="Stage 4">Stage 4</option><option value="Stage 5">Stage 5</option> </select></div></div><div class="col-lg-8"><div id="newEmp'+a+'"><div class="row"><div class="col-lg-9"><div class="form-group"> <label for="apprvl_emp_id">Employee</label> <select class="form-control" name="apprvl_emp_id'+x+'[]" id="apprvl_emp_id" required="required" ><option value="">--Select--</option> <?php $empqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC"); while ($getemp = mysqli_fetch_object($empqr)) { echo '<option value="'.$getemp->id.'">'.$getemp->fullname.'</option>'; } ?> </select></div></div><div class="col-lg-3"><div class="form-group"> <label>Add</label><div> <button type="button" class="btn btn-primary btn-xs" id="addEmp'+a+'" data-id="'+x+'"><strong>+</strong></button></div></div></div></div></div></div></div></div><button class="btn btn-danger" id="rmv_stg" style="margin-left: 40px;margin-top: 25px;"><strong>X</strong></button></div>');
         
         
                   var max_fields = 10;
                   var wrap = $("#newEmp"+a);
                   var add_btn = $("#addEmp"+a);
         
                   var y = 1;
         
                   $(add_btn).click(function(e){ 
                     if(y < max_fields){ 
                       y++; 
                        var di=$(this).data('id');
                        //alert(di);
         
                       $(wrap).append('<div class="row" id="append3"><div class="col-lg-9"><div class="form-group"><select class="form-control" name="apprvl_emp_id'+di+'[]" id="apprvl_emp_id" required="required" ><option value="">--Select--</option> <?php $feqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC"); while($fthem = mysqli_fetch_object($feqr)) { echo '<option value="'.$fthem->id.'">'.$fthem->fullname.'</option>'; } ?></select></div></div><button class="btn btn-danger btn-xs" id="rmv_emp" style="margin-left: 15px;"><strong>X</strong></button></div>');
                     }
                   });
         
                   $(wrap).on("click","#rmv_emp", function(e){
                     $(this).parent('#append3').remove(); 
                     y--;
                   });
                   
         
               a++;
             }
           });
         
           $(wrapper).on("click","#rmv_stg", function(e){ //user click on remove text
             $(this).parent('#append2').remove(); x--;
           });
         });
      </script>
      <script type="text/javascript">
         $(document).ready(function() {
           /* Append of Employees */
           var a = 60;
           var as = 1;
         
           $('.asd').click(function(e){ //on add input button click
               var addid=$(this).attr('id');
               var ds=$(this).data('id');
               var wrp='#newEmp'+addid.substr(6);
         
               $(wrp).append('<div class="row" id="append3"><div class="col-lg-9"><div class="form-group"><select class="form-control" name="apprvl_emp_id'+ds+'[]" id="apprvl_emp_id" required="required" ><option value="">--Select--</option> <?php $feqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC"); while($fthem = mysqli_fetch_object($feqr)) { echo '<option value="'.$fthem->id.'">'.$fthem->fullname.'</option>'; } ?></select></div></div><button class="btn btn-danger btn-xs" id="rmv_emp" style="margin-left: 15px;"><strong>X</strong></button></div>');
         
                as++; //text box increment
           });
         
           
           var maxstg = <?php echo $cnt_rows; ?>;
           for (var x=1; x<=maxstg; x++) {
            
             var wrap = $("#newEmp"+a);
             $(wrap).on("click","#rmv_emp", function(e){
               $(this).parent('#append3').remove(); 
               y--;
             });
             a++;
           }
           /* End of Append of Employees */
         });
      </script>
      <?php } ?>
      <script>
         $(document).ready(function(){
         
         $("#raterqstaprvl").click(function(){
         
         
           var prj_type = $("#prj_type").val();
           var stage_nm = $("#stage_nm").val();
           var apprvl_emp_id = $("#apprvl_emp_id").val();
         
            if(prj_type =='' ){
             $('#prj_type').css("border","2px solid #ec1313");
             alert("Select Project Type.");
             $('#prj_type').focus();
             return false;
           }
         
           else if (stage_nm == '' ) {
             $('#prj_type').css("border","1px solid #D3D3D3");
         
             $('#prj_type').css("border","2px solid #ec1313");
             alert("Select Stage.");
             $('#stage_nm').focus();
             return false;
           }
                   else if (apprvl_emp_id == '' ) {
             $('#prj_type,#stage_nm').css("border","1px solid #D3D3D3");
         
             $('#prj_type').css("border","2px solid #ec1313");
             alert("Select Employee.");
             $('#apprvl_emp_id').focus();
             return false;
           }
           else {
         
             return true;
           }
         
         
         
         
         });
         
         
         });
         
      </script>
   </head>
   <body>
      <div id="wrapper">
         <!-- Navigation -->
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <div class="row">
               <div class="col-lg-12">
                  <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Rate Request Approval :"; } else { echo "Add Rate Request Approval" ;} ?></h4>
               </div>
               <!-- /.col-lg-12 -->
               <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
            </div>
            <!-- /.row -->
            <div class="row">
               <!-- Body Starts Here -->
               <span style="float:right;">
               <a href="mng_rate_rqst_aaprvl.php"><button class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button></a>
               </span><br><br>
               <form name="form" method="post" class="forms-sample">
                  <fieldset>
                     <legend>
                        <h5><strong>Basic :</strong></h5>
                     </legend>
                     <div class="col-lg-12">
                        <div class="col-lg-6">
                           <div class="form-group">
                              <label for="prj_type">Project Type</label>
                              <select name="prj_type" class="form-control" id="prj_type"  required="">
                                 <?php 
                                    if(isset($_GET['id'])){?>
                                 <script>
                                    $("#prj_type").css("pointer-events","none");
                                 </script>
                                 <?php } ?> 
                                 <?php if(isset($_GET['id'])){
                                    echo '<option value="'.$result->prj_type.'">'.$result->prj_type.'</option>';
                                    } ?>
                                 <option value="">--Select--</option>
                                 <option value="EPC">EPC</option>
                                 <option value="CMC">CMC</option>
                                 <option value="ASSET">ASSET</option>
                                 <option value="MANUFACTURING">MANUFACTURING</option>
                                 <option value="RESCO">RESCO</option>
                                 <option value="Corporate">Corporate</option>
                                 <option value="RENT">RENT</option>
                              </select>
                           </div>
                        </div>
                     </div>
                  </fieldset>
                  <fieldset>
                     <legend>
                        <h5><strong>Approval Stage :</strong></h5>
                     </legend>
                     <div class="col-lg-12">
                        <div id="newStage">
                           <div class="col-lg-12">
                              <?php if (!isset($_GET['id'])) { ?>
                              <div class="col-lg-10" style="border: 3px double #1f5d4b; border-radius: 10px; margin-bottom: 20px;">
                                 <div class="row" style="margin-top: 10px;">
                                    <div class="col-lg-4">
                                       <div class="form-group">
                                          <label for="stage_nm">Stage</label>
                                          <select class="form-control" name="stage_nm[]" id="stage_nm">
                                             <option value="">--Select--</option>
                                             <option value="Stage 1">Stage 1</option>
                                             <option value="Stage 2">Stage 2</option>
                                             <option value="Stage 3">Stage 3</option>
                                             <option value="Stage 4">Stage 4</option>
                                             <option value="Stage 5">Stage 5</option>
                                          </select>
                                       </div>
                                    </div>
                                    <div class="col-lg-8">
                                       <div id="newEmp">
                                          <div class="row">
                                             <div class="col-lg-9">
                                                <div class="form-group">
                                                   <label for="apprvl_emp_id">Employee</label>
                                                   <select class="form-control" name="apprvl_emp_id1[]" id="apprvl_emp_id">
                                                   <?php
                                                      $empqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC");
                                                      while ($getemp = mysqli_fetch_object($empqr)) {
                                                        echo "<option value='".$getemp->id."'>".$getemp->fullname."</option>";
                                                      }
                                                      ?>
                                                   </select>
                                                </div>
                                             </div>
                                             <div class="col-lg-3">
                                                <div class="form-group">
                                                   <label>Add</label>
                                                   <div>
                                                      <button type="button" class="btn btn-primary btn-xs" id="addEmp"><strong>+</strong></button>
                                                   </div>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <?php } ?>
                              <div class="col-lg-2" style="padding-left: 40px; padding-top: 15px;">
                                 <div class="form-group">
                                    <label>Add Stage</label>
                                    <div>
                                       <button type="button" class="btn btn-primary" id="addStg"><strong>+</strong></button>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <?php if(isset($_GET['id'])) {?>
                           <input type="hidden" name="unique_id" id="unique_id" value="<?php echo $result->unique_id; ?>">
                           <?php }?>
                           <?php
                              if (isset($_GET['id'])) {
                                $id = $_GET['id'];
                                $gtstgqr = mysqli_query($con, "SELECT DISTINCT x.`stage_nm` FROM `mstr_rate_rqst_stg_aaprvl` x,`mstr_rate_rqst_type` y WHERE x.`unique_id` = y.`unique_id` AND y.`id`='$id' ORDER BY x.`id` ASC");
                              
                                $cnt_rows = mysqli_num_rows($gtstgqr);
                              //echo $cnt_rows;
                                if ($cnt_rows > 0) {
                                  $x = 1;
                                  $z = 60;
                                  while ($fthstg = mysqli_fetch_object($gtstgqr)) {
                              ?>
                           <div class="col-lg-12" id="append2">
                              <div class="col-lg-10" style="border: 3px double #1f5d4b; border-radius: 10px; margin-bottom: 20px;">
                                 <div class="row" style="margin-top: 10px;">
                                    <div class="col-lg-4">
                                       <div class="form-group"> 
                                          <label for="stage_nm">Stage</label> 
                                          <select class="form-control" name="stage_nm[]" id="stage_nm">
                                          <?php echo '<option value="'.$fthstg->stage_nm.'">'.$fthstg->stage_nm.'</option>';  ?>
                                          </select>
                                       </div>
                                    </div>
                                    <div class="col-lg-8">
                                       <div id="newEmp<?php echo $z; ?>">
                                          <div class="row">
                                             <div class="col-lg-9">
                                                <div class="form-group"> 
                                                   <label for="apprvl_emp_id">Employee</label>
                                                </div>
                                             </div>
                                             <div class="col-lg-3">
                                                <div class="form-group">
                                                   <label>Add</label>
                                                   <div> <button type="button" class="btn btn-primary btn-xs asd" id="addEmp<?php echo $z; ?> " data-id="<?php echo $x; ?>"><strong>+</strong></button></div>
                                                </div>
                                             </div>
                                          </div>
                                          <?php
                                             $stg = $fthstg->stage_nm;
                                             $eqr = mysqli_query($con, "SELECT x.* FROM `mstr_rate_rqst_stg_aaprvl` x,`mstr_rate_rqst_type` y WHERE x.`unique_id`=y.`unique_id` AND  x.`stage_nm`='$stg' AND y.`id`='$id' ");
                                             
                                             $c = 1;
                                             $ttlemp = mysqli_num_rows($eqr);
                                             //echo $ttlemp;
                                             if ($ttlemp > 0) {
                                               while ($emps = mysqli_fetch_object($eqr)) {
                                             ?>
                                          <div class="row" id="append3">
                                             <div class="col-lg-9">
                                                <div class="form-group">
                                                   <select class="form-control" name="apprvl_emp_id<?php echo $x; ?>[]" id="apprvl_emp_id" required>
                                                      <?php
                                                         $enmqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`=".$emps->apprvl_emp_id);
                                                         $getenm = mysqli_fetch_object($enmqr);
                                                         
                                                         echo "<option value='".$emps->apprvl_emp_id."'>".$getenm->fullname."</option>";
                                                         ?>
                                                      <option value="">--Select--</option>
                                                      <?php 
                                                         $feqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC"); 
                                                         while($fthem = mysqli_fetch_object($feqr))
                                                          { echo '<option value="'.$fthem->id.'">'.$fthem->fullname.'</option>'; }
                                                           ?>
                                                   </select>
                                                </div>
                                             </div>
                                             <?php if ($c > 1) { ?>
                                             <button class="btn btn-danger btn-xs" id="rmv_emp" style="margin-left: 15px;"><strong>X</strong></button>
                                             <?php } ?>
                                          </div>
                                          <?php $c++;} }  ?>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <?php if ($x > 1) { ?>
                              <button class="btn btn-danger" id="rmv_stg" style="margin-left: 40px;margin-top: 25px;"><strong>X</strong></button>
                              <?php } ?>
                           </div>
                           <?php $z++; $x++; } } } ?>
                        </div>
                     </div>
                  </fieldset>
                  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upraterqstaprvl"; } else { echo "raterqstaprvl" ;} ?>" id="raterqstaprvl" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD";} ?>" class="btn btn-success mr-2" style="float:right;">
               </form>
               <p style="padding-top:20px;">&nbsp;</p>
               <!-- //Body Ends Here -->
            </div>
            <!-- /.row -->
         </div>
         <!-- /#page-wrapper -->
         <?php require_once('../footer.php'); ?>
      </div>
      <!-- /#wrapper -->      
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
   </body>
</html>