<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<!-- 
::Page Nomenclature::

# Module Name: Letter Module 
# Page Name: vw_recv_letr.php 
# About Page: view page of the received letter details
        
# Creation By:Neha Mahana
# Creation Date: 2021-08-20

# Modification By: Neha Mahana
# Modification Date: 2021-08-23 

# Linked Page(s): 
# Database Tables: recv_ltr_dtls

-->
<?php include_once("mpdf/mpdf/mpdf.php"); ?>


<?php
 if(isset($_POST['itsbmt'])){
   $id = $_GET['id'];
           $reassign_to=mysqli_real_escape_string($con,$_POST['reassign_to']);
            $comments=mysqli_real_escape_string($con,$_POST['comments']);
            $recv_id=mysqli_real_escape_string($con,$_POST['recv_id']);
              $complt_dt = $_POST['complt_dt'];
               $created_on = date('Y-m-d H:i:s');
$created_by=$_SESSION['ERP_SESS_ID'];
               $sel=mysqli_query($con,"SELECT * FROM  reasgn_ltr_dtls where recv_id='$id' order by id desc LIMIT 1");
               $res=mysqli_fetch_object($sel);
               $assign_id=$res->id;
             
         $upsql = mysqli_query($con,"UPDATE `reasgn_ltr_dtls` SET `complt_dt`='$complt_dt' WHERE `id`=".$assign_id);
   $insert = mysqli_query($con,"INSERT INTO `reasgn_ltr_dtls`(`reassign_to`,`comments`,`recv_id`,`letter_date`,`created_by`,`created_on`,`status`) VALUES ('$reassign_to','$comments','$recv_id','$complt_dt','$created_by','$created_on','1')");
 
if($upsql){
$msg = " Reassign Letter Details Updated Successfully";  
}

          }
?>
<?php
 if(isset($_POST['flsbmt']))
          {
            $fl_date=$_POST['fl_date'];
             $action_taken=mysqli_real_escape_string($con,$_POST['action_taken']);
            $recv_id=mysqli_real_escape_string($con,$_POST['recv_id']);
               $created_on = date('Y-m-d H:i:s');
           $insert = mysqli_query($con,"INSERT INTO `flwup_ltr_dtls`(`fl_date`,`action_taken`,`recv_id`,`created_on`,`status`) VALUES ('$fl_date','$action_taken','$recv_id','$created_on','1')");
          // echo "INSERT INTO `flwup_ltr_dtls`(`fl_date`,`action_taken`,`comment`,`recv_id`,`created_on`,`status`) VALUES ('$fl_date','$action_taken', '$comment','$recv_id','$created_on','1')";
            if($insert)
            {
              $msg="Your Follow-Up is added successfully.";
            }
          }
?>
<?php
 if(isset($_POST['rpysbmt']))
          {
            $rpy_date=$_POST['rpy_date'];
             $rpy_ty=mysqli_real_escape_string($con,$_POST['rpy_ty']);
             if($_FILES['uphrp']['name']!= ''){

    $fpupag = pathinfo($_FILES['uphrp']['name'], PATHINFO_FILENAME); // Returns Filename without extention
   // echo  $fpupag;
    $uprpagext = pathinfo($_FILES['uphrp']['name'], PATHINFO_EXTENSION); // Returns extention  Filename
    $uphrp = $fpupag.'-'.time().'.'.$uprpagext;
    move_uploaded_file($_FILES["uphrp"]["tmp_name"], 'uploads/rpy_attc/'.$uphrp);
   }
   else{
    $uphrp="";
   }
             $comments=mysqli_real_escape_string($con,$_POST['comments']);
            $recv_id=mysqli_real_escape_string($con,$_POST['recv_id']);
               $created_on = date('Y-m-d H:i:s');
           $insert = mysqli_query($con,"INSERT INTO `rpy_ltr_dtls`(`rpy_date`,`rpy_ty`,`attachment`,`comments`,`recv_id`,`created_on`,`status`) VALUES ('$rpy_date','$rpy_ty','$uphrp','$comments','$recv_id','$created_on','1')");
         //echo "INSERT INTO `rpy_ltr_dtls`(`rpy_date`,`rpy_ty`,`attachment`,`comments`,`recv_id`,`created_on`,`status`) VALUES ('$rpy_date','$rpy_ty','$uphrp','$comments','$recv_id','$created_on','1'";
            if($insert)
            {
              $msg="Your Reply is added successfully.";
            }
          }
?>

<?php
if(isset($_GET['id'])) // Fetch query w.r.t id 
{
$id = $_GET['id'];
$query= mysqli_query($con,"SELECT x.*,y.fullname as assign_to_nm,z.dept_name as dept_nm,p.organisation as o_nm,(select y.fullname from  mstr_emp y  WHERE y.id = x.entered_by) as entr_by_nm  FROM recv_ltr_dtls x,mstr_emp y,hr_department z,prj_organisation p WHERE y.id = x.assign_to AND x.organisation=p.id AND x.department = z.id  AND x.status='1'AND x.id=".$id);
 $fetch = mysqli_fetch_object($query);
}
?>
<?php
 if(isset($_POST['sbmt'])){
   $id = $_GET['id'];
     $comptdt=date('Y-m-d');       
           
             $letter_status=mysqli_real_escape_string($con,$_POST['letter_status']);
             
         $upsql = mysqli_query($con,"UPDATE `recv_ltr_dtls` SET `comptdt`='$comptdt',`letter_status`='$letter_status' WHERE `id`=".$id);
 
if($upsql){
$msg = " Received Letter Details Updated Successfully";  
}

          }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">       

        <title>View Details : Suryam Group</title>
 <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">
        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet"> 
        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">
        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">
        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
     <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
    <link rel="shortcut icon" href="images/favicon.png" />
<!-- DATETIMEPICKER CDNs -->
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>
     <script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>
        <!-- <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script> -->
       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->
           <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css"> 
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
  <link href="../../css/startmin.css" rel="stylesheet">
    <link rel="shortcut icon" href="images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<script>
$(document).ready(function() { 
  startclock ();
});
</script>

<script>
   $(document).ready(function(){
           
             $("#assign").hide();
            
          $('#re-assign').click(function(){
              $("#assign").show();
             $("#follow").hide();
               $("#rpy").hide();
              });

});
</script>
<script>
   $(document).ready(function(){
           
             $("#follow").hide();

            $('#follow-up').click(function(){
              $("#follow").show();
            $("#assign").hide();
              $("#rpy").hide();
              });

});
</script>
<script>
   $(document).ready(function(){
           
             $("#rpy").hide();
            $('#reply').click(function(){
              $("#rpy").show();
            $("#assign").hide();
             $("#follow").hide();
              });

});
</script>
<script>
$(document).ready(function() {
   $('#pro_id').DataTable({
    pagingType: "full_numbers",
    stateSave: true
   });
} );
</script>
<script>
$(document).ready(function() {
   $('#pro_id1').DataTable({
    pagingType: "full_numbers",
    stateSave: true
   });
} );
</script>
<script>
$(document).ready(function() {
   $('#pro_id2').DataTable({
    pagingType: "full_numbers",
    stateSave: true
   });
} );
</script>
<script>
$(document).ready(function() {
   $('#pro_id3').DataTable({
    pagingType: "full_numbers",
    stateSave: true
   });
} );
</script>
    </head>

    <body>
        <div id="wrapper">
            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">     
               <?php require_once('../../header.php'); // include Header Portion ?>  
               <?php require_once('../../menu.php'); // include Menu Portion ?>  
            </nav>

            <div id="page-wrapper">
                 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"></h4>
<!-- <span style="float:right;">
      <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
</span>  -->
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
  
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
<span style="float:right;">
          <button onClick='javascript:location.href="mng_dept_ltr.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
        </span>
                 <fieldset>
                      <div>
                       <label for="org" style="padding-left:9%;">Organisation: </label>
                                  <?php echo $fetch->o_nm; ?>
                        <b style="padding-left:32%">Date: <?php echo date("Y-m-d");?></b>
                    </div>
                      <br>
                   
                   <div class="col-lg-12" style="padding-left:8%;">
                    <div class="col-lg-6">              
                    <div class="form-group">
                    
                       <label for="enter_by">Entered By: </label>
                      <?php echo $fetch->entr_by_nm;?>
                      </div>
                    </div>
                    <div class="col-lg-6">              
                    <div class="form-group">
                        <label for="assign_dep">Assigned Department: </label>
                      <?php echo $fetch->dept_nm;?>
                      </div>
                    </div>
                  </div>

                <div class="col-lg-12" style="padding-left:8%;">
                    <div class="col-lg-6">              
                        <div class="form-group">
                      <label for="assign_per">Assigned Person: </label>
                      <?php echo $fetch->assign_to_nm;?>
                      </div>
                    </div>


                  <div class="col-lg-6">              
                    <div class="form-group">
                      <label for="ltr_no" >Letter Number: </label>
                      <?php echo $fetch->letter_no;?>
                      </div>
                    </div> 
                  </div>

                   <div class="col-lg-12" style="padding-left:8%;">
                    <div class="col-lg-6">              
                        <div class="form-group">

                      <label for="ltr_dt">Letter Date: </label>
                      <?php echo $fetch->letter_date;?>
                      </div>
                    </div>

                    <div class="col-lg-6">              
                        <div class="form-group">
                      <label for="ltr_ty" >Letter Type: </label>
                      <?php echo $fetch->letter_type;?>
                      </div>
                    </div>  
                  </div>

                     <div class="col-lg-12" style="padding-left:8%;">
                    <div class="col-lg-6">              
                        <div class="form-group">                    
                       <label for="snd">Sender: </label>
                      <?php echo $fetch->sender;?>
                      </div>
                    </div>

                    <div class="col-lg-6">              
                        <div class="form-group">
                      <label for="ltr_pro" >Letter Priority: </label>
                      <?php echo $fetch->letter_priority;?>
                        </div>
                      </div>
                    </div>


                      <div class="col-lg-12" style="padding-left:8%;">
                    <div class="col-lg-6">              
                        <div class="form-group">
                     <label for="sub">Subject: </label>
                      <?php echo $fetch->subject;?>
                      </div>
                    </div>
                     
                   <div class="col-lg-6">              
                        <div class="form-group">
                       <label for="att">Attachment: </label>
               
                       <a href="uploads/<?php echo $fetch->attachment; ?>" target="_blank"><?php echo $fetch->attachment; ?></a>
                      </div>
                </div>

</div>
                

                  <div class="col-lg-12" style="padding-left:8%;">
                    <div class="col-lg-6">              
                        <div class="form-group">
                       <label for="nt">Notes: </label>
                      <?php echo $fetch->notes;?>
                      </div>
                    </div>

                    <div class="col-lg-6">              
                        <div class="form-group">
                      <label for="recv_by" >Received By: </label>
                      <?php echo $fetch->received_by;?>
                    </div>
                        </div>
                     
                </div>
                       <div class="col-lg-12" style="padding-left:8%;">
                    <div class="col-lg-6">              
                        <div class="form-group">
                       <label for="recv_th">Received Through: </label>
                      <?php echo $fetch->received_through;?>
                      </div>
                    </div>

                    <div class="col-lg-6">              
                        <div class="form-group">
                       <label for="recv_th">Receiving Date: </label>
                      <?php echo $fetch->received_date;?>
                      </div>
                    </div>
                     
                </div>
                       <div class="col-lg-12" style="padding-left:8%;">
                    <div class="col-lg-6">              
                        <div class="form-group">
                       <label for="ass_to">Assigned To: </label>
                      <?php echo $fetch->assign_to_nm;?>
                      </div>
                    </div>
                     
                </div>
                <div class="col-lg-12" style="padding-left:8%;">
                     <div class="col-lg-6">              
                        <div class="form-group">
                      <label for="comm">Comments: </label>
                      <?php echo $fetch->comments;?>
                    </div>
                        </div>
                        <div class="col-lg-6" id="hd">
                          
                          <form name='insert' method='POST' >
                            <div class="form-group">
                             <label for="ltr_st">Letter Status</label>
                           <select name="letter_status" class="form-control" id="letter_status">
                             
                                                     <option value="">--Select--</option>   
                                                         <option value="0" <?php if($fetch->letter_status=='0'){ echo 'selected'; } ?>>Pending</option> 
                                                         <option value="2" <?php if($fetch->letter_status=='2'){ echo 'selected'; } ?>>Complete</option> 
                                                         <option value="1" <?php if($fetch->letter_status=='1'){ echo 'selected'; } ?>>In Progress</option> 
                                                        <option value="3" <?php if($fetch->letter_status=='3') { echo 'selected'; } ?>>On Hold</option> 
                            </select>
                                                           </div>
                                                             <input type="submit" name="sbmt"  id="sbmt" value="SUBMIT"   class="btn btn-success mr-2" style="float: right; margin-right: 20px;" > 
                          </form>
                      
                        </div>
 
                </div>
                 </fieldset>

    <script>
       $(document).ready(function(){
          var letter_status=$("#letter_status").val();
          //alert(letter_status);
          if(letter_status == '2'){
             $(".comp_h").hide();

            }
        else{
           $(".comp_h").show();
            }
    });
    </script>
     <script>
       $(document).ready(function(){
          var letter_status=$("#letter_status").val();
          //alert(letter_status);
          if(letter_status == '2'){
             $("#hd").hide();

            }
        else{
           $("#hd").show();
            }
    });
    </script>
<!-- <?php //if($fetch->letter_status !=2){

  ?> -->
 
<div id="seperate_form">
    
        <button type="button" class="btn btn-primary" style="margin-bottom: 5px;" id="re-assign">Re-Assign</button>       
        <button type="button" class="btn btn-success " style="margin-bottom: 5px;" id="follow-up">Follow-Up</button>
          <button type="button" class="btn btn-info btn-md active" style="margin-bottom: 5px;" id="reply">Reply</button>       

     <span><?php 
           if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>";echo "<br>"; }
                                                ?></span>
        <div class="table-responsive" id="assign">
          <table class="table table-striped comp_h" >
              <thead> 
                                            <tr> 
                                                <th>re-assign</th>
                                                <th>Comments</th>
                                                <th>Date</th>
                                            </tr> 
                                        </thead>
                                         <tbody>
                                           <tr>
                                            <form name='insert' method='POST'>
 
                                               
                                                <td>
                                                      <select name="reassign_to" class="form-control" id="reassign_to">
                              
                        <option value="">--Select--</option>                                          
                        <?php $to_qry = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `status` = '1' ");
                         while ($row_to = mysqli_fetch_object($to_qry)) { 
                          echo "<option value='" . $row_to->id ."'>" . $row_to->fullname."</option>";
                            } ?>     
                                    </select>
                                                </td>
                                                <td>
                                                    <input type="text" name="comments" id="comments" autocomplete="off" class="form-control">
                                                    <input type="hidden" name="recv_id" id="recv_id" value="<?php echo $_GET['id'];  ?>"class="form-control" >
                                                </td>
                                                  <td>
                                                    <div class="form-group">
                         
                        
                          <div class='input-group date' id='datepicker2'>
                            <input type="text" class="form-control" name="complt_dt" id="complt_dt" value=""
                           placeholder="YYYY-MM-DD">
                            <span class="input-group-addon">
                          <span class="glyphicon glyphicon-calendar"></span>
                           </span>
                         </div>
                            
 

<script>
$(document).ready(function(){
  var today = new Date();
$('#datepicker2').datetimepicker({
  format:'YYYY-MM-DD',
 widgetPositioning:{
      horizontal: 'auto',
      vertical: 'bottom',
                                
        },
         maxDate:today    
 });
});
</script>        

                                                </td>
                                             
                                                  <td >
                                           <input type="submit" name="itsbmt"  id="itsbmt" value="SUBMIT"   class="btn btn-success mr-2" style="float: right; margin-right: 20px;" > 
                                          </td>
                                                </form>
                                                </tr>

                                                </tbody> 
          </table>
       
                                              
<?php
 if(isset($_GET['id'])){
$id = $_GET['id'];
 
  $query= mysqli_query($con,"SELECT x.*,y.fullname as reassign_to_nm FROM  reasgn_ltr_dtls x ,mstr_emp y WHERE y.id = x.reassign_to AND x.`recv_id`='$id' AND x.`status`='1' ORDER BY x.`id` DESC");
  //echo "SELECT x.*,y.fullname as reassign_to_nm FROM  reasgn_ltr_dtls x ,mstr_emp y WHERE y.id = x.reassign_to AND x.`recv_id`='$id' AND x.`status`='1' ORDER BY x.`id` DESC";
   // $fetch=mysqli_fetch_object($query);
   // print_r($fetch);
}?>
                                             <div class="table-responsive">
                                 
                                    <table class="table table-striped" id='pro_id' style="width:100%;" border='2'>
                                        <thead> 
                                            <tr style="background-color:#a2fc8b;"> 
                                                <th>Sl. No.</th>
                                               
                                                <th>re-assign</th>
                                                <th>Comments</th>
                                                <th>Date</th>

                                            </tr> 
                                        </thead> 
                                         <tbody>                                       
                                    <?php

                                      $i=1;
                                      while($fetch=mysqli_fetch_object($query)){
                                       ?>

                                        <tr style="background-color:#f5f0f4;"> 

                                            <td><?php echo $i; ?></td>
                                            
                                            <td><?php echo $fetch->reassign_to_nm; ?></td>
                                            <td><?php echo $fetch->comments; ?></td>
                                            <td><?php echo $fetch->letter_date; ?></td>
                                           

                                        </tr> 
                              <?php $i++; }  ?>
                                  </tbody>
                                    </table>
                                     </div>
 </div>
 
                                           <div class="table-responsive" id="follow" >
                                            <table class="table table-striped comp_h" >
                                             <thead> 
                                            <tr>  
                                              
                                                <th>Date</th>
                                                <th>Action Taken</th>
                                            </tr> 
                                        </thead>
                                         <tbody>
                                           <tr>
                                            <form name='insert' method='POST'>
 
                                               
                                                <td>
                                                      <div class="form-group">                        
                                                <div class='input-group date' id='datepicker3'>
                                                  <input type="text" class="form-control" name="fl_date" id="fl_date" value="<?php echo date('Y-m-d'); ?>" readonly="" placeholder="YYYY-MM-DD">
                                                  <span class="input-group-addon">
                                               <span class="glyphicon glyphicon-calendar"></span>
                                                 </span>
                                              </div>
                            
 <script>
$(document).ready(function(){

$('#datepicker3').datetimepicker({
  format:'YYYY-MM-DD',
  widgetPositioning:{
      horizontal: 'auto',
      vertical: 'bottom'
                                     
        }
});

});
</script>            
                                                </td>
                                                <td>
                                                    <input type="text" name="action_taken" id="action_taken" autocomplete ="off" class="form-control">
                                                    <input type="hidden" name="recv_id" id="recv_id" value="<?php echo $_GET['id'];  ?>"class="form-control" >
                                                </td>
                                                  
                                             
                                                  <td >
                                           <input type="submit" name="flsbmt"  id="flsbmt" value="SUBMIT"   class="btn btn-success mr-2" style="float: right; margin-right: 20px;" > 
                                          </td>
                                                </form>
                                                </tr>

                                                </tbody> 
          </table>
  <?php
 if(isset($_GET['id'])){
$id = $_GET['id'];
 
  $query= mysqli_query($con,"SELECT x.* FROM  flwup_ltr_dtls x  WHERE  x.`recv_id`='$id' AND x.`status`='1' ORDER BY x.`id` DESC");
   // $fetch=mysqli_fetch_object($query);
   // print_r($fetch);
}?>
                                             <div class="table-responsive" >
                                 
                                    <table class="table table-striped" id='pro_id1' style="width:100%;" border='2'>
                                        <thead> 
                                            <tr style="background-color:#a2fc8b;"> 
                                                <th>Sl. No.</th>
                                               <th>fl_date</th>
                                                <th>action_taken</th>
                                                

                                            </tr> 
                                        </thead> 
                                         <tbody>                                       
                                    <?php

                                      $i=1;
                                      while($fetch=mysqli_fetch_object($query)){
                                       ?>

                                        <tr style="background-color:#f5f0f4;"> 

                                            <td><?php echo $i; ?></td>
                                             <td><?php echo $fetch->fl_date; ?></td>
                                            <td><?php echo $fetch->action_taken; ?></td>
                                          

                                        </tr> 
                              <?php $i++; }  ?>
                                  </tbody>
                                    </table>
                                     </div>
 </div>






  <div class="table-responsive" id="rpy" >
                                            <table class="table table-striped comp_h"  >
                                             <thead> 
                                            <tr>  
                                              
                                                <th>Date</th>
                                                <th>Reply Type</th>
                                                <th>Attachments</th>
                                                <th>Comments</th>
                                            </tr> 
                                        </thead>
                                         <tbody>
                                           <tr>
                                            <form name='insert' method='POST' enctype="multipart/form-data">
 
                                               
                                                <td>
                                                      <div class="form-group">                        
                                                <div class='input-group date' id='datepicker4'>
                                                  <input type="text" class="form-control" name="rpy_date" id="rpy_date" value="<?php echo date('Y-m-d'); ?>" readonly="" placeholder="YYYY-MM-DD">
                                                  <span class="input-group-addon">
                                               <span class="glyphicon glyphicon-calendar"></span>
                                                 </span>
                                              </div>
                            
 <script>
$(document).ready(function(){
$('#datepicker4').datetimepicker({
  format:'YYYY-MM-DD',
  widgetPositioning:{
      horizontal: 'auto',
      vertical: 'bottom'
                                     
        }
});

});
</script>            
                                                </td>
                                                 <td>
                                                    <select name="rpy_ty" id="rpy_ty" class="form-control">
                                                        <option value="">--SELECT--</option>
                                                        <option value="in">In</option>
                                                        <option value="out">Out</option>
                                                    </select>
                                                </td>
                                                 <td>
                                                    <input type="file" name="uphrp" id="uphrp" class="form-control">
                                                </td>
                                                <td>
                                                    <input type="text" name="comments" id="comments" class="form-control" autocomplete="off">
                                                    <input type="hidden" name="recv_id" id="recv_id" value="<?php echo $_GET['id'];  ?>"class="form-control" >
                                                </td>
                                                  
                                             
                                                  <td >
                                           <input type="submit" name="rpysbmt"  id="rpysbmt" value="SUBMIT"   class="btn btn-success mr-2" style="float: right; margin-right: 20px;" > 
                                          </td>
                                                </form>
                                                </tr>
                                                 </tbody> 
                                                </table> 
<?php
if(isset($_GET['id'])) // Fetch query w.r.t id 
{
$id = $_GET['id'];
 $query= mysqli_query($con, "SELECT x.* FROM rpy_ltr_dtls x WHERE  x.status='1'AND x.recv_id=".$id);
 //$fetch = mysqli_fetch_object($query);
}
?>                                         <div class="table-responsive">
                                 
                                    <table class="table table-striped" id='pro_id2' style="width:100%;" border='2'>
                                        <thead> 
                                            <tr style="background-color:#a2fc8b;"> 
                                                <th>Sl. No.</th>
                                               <th>Reply_date</th>
                                                <th>Reply_type</th>
                                                 <th>Attachment</th>
                                                <th>Comments</th>
                                            </tr> 
                                        </thead> 
                                         <tbody>                                       
                                    <?php

                                      $i=1;
                                      while($fetch=mysqli_fetch_object($query)){
                                       ?>

                                        <tr style="background-color:#f5f0f4;"> 

                                            <td><?php echo $i; ?></td>
                                             <td><?php echo $fetch->rpy_date; ?></td>
                                            <td><?php echo $fetch->rpy_ty; ?></td>
                                           <td> 
                            <a href="uploads/rpy_attc/<?php echo $fetch->attachment; ?>" target="_blank"><?php echo $fetch->attachment; ?></a></td>
                                             <td><?php echo $fetch->comments; ?></td>
                                           

                                        </tr> 
                              <?php $i++; }  ?>
                                  </tbody>
                                    </table>
           
                
                    </div>
</div>

                
                                           
</div><!--separate div ends here -->
<!--  -->
 <?php
 if(isset($_GET['id'])){
$id = $_GET['id'];
$todate=date('Y-m-d');
 
  $query= mysqli_query($con,"SELECT x.*,y.fullname as reassign_to_nm  FROM reasgn_ltr_dtls x,mstr_emp y WHERE x.reassign_to=y.id and   x.`status`='1' AND x.recv_id=".$id);
   // $fetch=mysqli_fetch_object($query);
   // print_r($fetch);
}?>
                                             <div class="table-responsive">
                                 
                                    <table class="table table-striped" id='pro_id3' style="width:100%;" border='2'>
                                        <thead> 
                                            <tr style="background-color:#a2fc8b;"> 
                                                <th>Sl. No.</th>
                                                <th>Reassign</th>
                                               <th>Start date</th>
                                                <th>Completion date</th>
                                                 <th>Ageing</th>
                                                <th>Comments</th>
                                               

                                            </tr> 
                                        </thead> 
                                         <tbody>                                       
                                    <?php

                                      $i=1;
                                      while($fetch=mysqli_fetch_object($query)){

                                        $cmpdt_date=($fetch->complt_dt=='0000-00-00')?$todate:$fetch->complt_dt;
                                        $age= ceil(abs(strtotime($cmpdt_date) - strtotime($fetch->letter_date)) / 86400);

                                       ?>

                                        <tr style="background-color:#f5f0f4;"> 

                                            <td><?php echo $i; ?></td>
                                            <td><?php echo $fetch->reassign_to_nm ?></td>
                                             <td><?php echo $fetch->letter_date; ?></td>
                                            <td><?php echo $fetch->complt_dt; ?></td>
                                           <td>

                                                   <?php echo $age; ?>
 
                                                </td></td>
                                             <td><?php echo $fetch->comments; ?></td>
                                           

                                        </tr> 
                              <?php $i++; }  ?>
                                  </tbody>
                                    </table>
           
                       </div>
                     </div>

                 <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
           <?php require_once('../../footer.php'); ?>
        </div>

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>

