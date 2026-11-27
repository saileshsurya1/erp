<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?> 
<?php
if(isset($_POST['letterrecv']))
{
  //print_r($_FILES);
     $entered_by = $_SESSION['ERP_SESS_ID'];
       $date= mysqli_real_escape_string($con,$_POST['today_date']);
    $organisation=mysqli_real_escape_string($con,$_POST['orgnstn_id']);
    $department=mysqli_real_escape_string($con,$_POST['dept_id']);
     $letter_type=mysqli_real_escape_string($con,$_POST['letter_type']);     
     $letter_no=mysqli_real_escape_string($con,$_POST['ltr_no']);
      $letter_date=mysqli_real_escape_string($con,$_POST['letter_date']);
      $sender=mysqli_real_escape_string($con,$_POST['sender']);
      $subject=mysqli_real_escape_string($con,$_POST['subject']);
      $letter_priority=mysqli_real_escape_string($con,$_POST['ltr_pr']);

if($_FILES['uphrp']['name']!= ''){

    $fpupag = pathinfo($_FILES['uphrp']['name'], PATHINFO_FILENAME); // Returns Filename without extention
   // echo  $fpupag;
    $uprpagext = pathinfo($_FILES['uphrp']['name'], PATHINFO_EXTENSION); // Returns extention  Filename
    $uphrp = $fpupag.'-'.time().'.'.$uprpagext;
    move_uploaded_file($_FILES["uphrp"]["tmp_name"], 'uploads/'.$uphrp);
   }
   else{
    $uphrp="";
   }
         $received_through=mysqli_real_escape_string($con,$_POST['recv_th']);
     $docket_no=mysqli_real_escape_string($con,$_POST['doc_no']);     
     $received_by=mysqli_real_escape_string($con,$_POST['received_by']);
      $received_date=mysqli_real_escape_string($con,$_POST['received_date']);
     $assign_to=mysqli_real_escape_string($con,$_POST['assign_to']);
    $comments=mysqli_real_escape_string($con,$_POST['comment']);
      $notes=mysqli_real_escape_string($con,$_POST['notes']);
       //$letter_status =mysqli_real_escape_string($con,$_POST['letter_status']);
      // $reassign_to=mysqli_real_escape_string($con,$_POST['reassign_to']);
 // $recv_id=mysqli_real_escape_string($con,$_POST['recv_id']);
   $created_on = date('Y-m-d H:i:s');
   $sql = mysqli_query($con,"INSERT INTO `recv_ltr_dtls`(`entered_by`,`date`,`organisation`,`department`,`letter_type`, `letter_no`,`letter_date`,`sender`,`subject`,`letter_priority`,`attachment`,`received_through`,`docket_no`,`received_by`, `received_date`,`assign_to`,`comments`,`notes`,`created_on`,`status`) VALUES ('$entered_by','$date','$organisation','$department','$letter_type','$letter_no','$letter_date','$sender','$subject','$letter_priority','$uphrp','$received_through','$docket_no','$received_by','$received_date','$assign_to','$comments','$notes','$created_on','1')");
   $insertid=mysqli_insert_id($con);
 //Secho "INSERT INTO `recv_ltr_dtls`(`entered_by`,`date`,`organisation`,`department`,`letter_type`, `letter_no`,`letter_date`,`sender`,`subject`,`letter_priority`,`attachment`,`received_through`,`docket_no`,`received_by`, `received_date`,`assign_to`,`comments`,`notes`,`created_on`,`status`) VALUES ('$entered_by','$date','$organisation','$department','$letter_type','$letter_no','$letter_date','$sender','$subject','$letter_priority','$uphrp','$received_through','$docket_no','$received_by','$received_date','$assign_to','$comments','$notes','$created_on','1')";
   $sql = mysqli_query($con,"INSERT INTO `reasgn_ltr_dtls`(`reassign_to`,`letter_date`,`comments`,`recv_id`,`created_by`,`created_on`,`status`) VALUES ('$assign_to','$letter_date','$comments','$insertid','$entered_by','$created_on','1')");
//echo "INSERT INTO `reasgn_ltr_dtls`(`letter_date`,`created_on`,`status`) VALUES ('$letter_date','$created_on','1')";

 if($sql)
  { 
   $msg = "Received Letter Details Added Successfully";
  }
}

?>
<?php
if(isset($_POST['upletterrecv'])){
  $id = $_GET['id'];
   $entered_by = $_SESSION['ERP_SESS_ID'];
       $date= mysqli_real_escape_string($con,$_POST['today_date']);
    $organisation=mysqli_real_escape_string($con,$_POST['orgnstn_id']);
    $department=mysqli_real_escape_string($con,$_POST['dept_id']);
     $letter_type=mysqli_real_escape_string($con,$_POST['letter_type']);     
     $letter_no=mysqli_real_escape_string($con,$_POST['ltr_no']);
      $letter_date=mysqli_real_escape_string($con,$_POST['letter_date']);
      $sender=mysqli_real_escape_string($con,$_POST['sender']);
      $subject=mysqli_real_escape_string($con,$_POST['subject']);
      $letter_priority=mysqli_real_escape_string($con,$_POST['ltr_pr']);
    if( $_FILES['uphrp']['name'] == '')
    {

            $uphrp = $_POST['olduphrp']; // hidden value

    }

else {

     $fpupag = pathinfo($_FILES['uphrp']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    //echo  $fpupag;
    $uprpagext = pathinfo($_FILES['uphrp']['name'], PATHINFO_EXTENSION); // Returns extention  Filename
    $uphrp = $fpupag.'-'.time().'.'.$uprpagext;
    move_uploaded_file($_FILES["uphrp"]["tmp_name"], 'uploads/'.$uphrp);
  }

   $received_through=mysqli_real_escape_string($con,$_POST['recv_th']);
     $docket_no=mysqli_real_escape_string($con,$_POST['doc_no']);     
     $received_by=mysqli_real_escape_string($con,$_POST['received_by']);
      $received_date=mysqli_real_escape_string($con,$_POST['received_date']);
     $assign_to=mysqli_real_escape_string($con,$_POST['assign_to']);
    $comments=mysqli_real_escape_string($con,$_POST['comment']);
    $notes=mysqli_real_escape_string($con,$_POST['notes']);
    // $letter_status = mysqli_real_escape_string($con,$_POST['letter_status']);
$upsql = mysqli_query($con,"UPDATE `recv_ltr_dtls` SET `entered_by`='$entered_by',`date`='$date',`organisation`='$organisation',`department`='$department',`letter_type`='$letter_type',`letter_no`='$letter_no',`letter_date`='$letter_date',`sender`='$sender',`subject`='$subject',`letter_priority`='$letter_priority',`attachment`='$uphrp',`received_through`='$received_through',`docket_no`='$docket_no',`received_by`='$received_by',`received_date`='$received_date',`assign_to`='$assign_to',`comments`='$comments',`notes`='$notes' WHERE `id`=".$id);
if($upsql){
$msg = " Received Letter Details Updated Successfully";  
}
}
?>
 <?php
if(isset($_GET['id'])){
$id = $_GET['id'];
$up_ftch= mysqli_query($con,"SELECT x.*,y.fullname ,z.`dept_name`,p.`organisation` as `o_nm` FROM recv_ltr_dtls x,mstr_emp y,hr_department z,prj_organisation p WHERE y.id = x.assign_to AND x.`department`= z.`id` and x.`organisation`=p.`id` and x.`status`='1' and x.`id`=".$id);
$fetch = mysqli_fetch_object($up_ftch);

}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?php if(isset($_GET['id'])) { echo "Update Details "; } else { echo "Received Letter Details " ;} ?> : Suryam Group</title>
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
        <!-- <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script> -->
       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->
           <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
          <link rel="shortcut icon" href="images/favicon.png" />
          
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
  $(document).ready(function() { 
    startclock ();
  });
</script>
<script type="text/javascript">
  
$(document).ready(function(){
 $("#letterrecv").click(function(){

var organisation = $("#orgnstn_id").val();
 var department = $("#dept_id").val();
 var letter_type = $("#letter_type").val();
var letter_no = $("#ltr_no").val();
 var letter_date= $("#letter_date").val();
 var sender=$("#sender").val();
var subject=$("#subject").val();
var letter_priority=$("#ltr_pr").val();
var attachment=$("#uphrp").val();
var olduphrp=$("#olduphrp").val();
var received_through = $("#recv_th").val();
var docket_no = $("#doc_no").val();
 var received_by= $("#received_by").val();
 var received_date=$("#received_date").val();
 var assign_to=$("#assign_to").val();
            if(organisation ==''){
            $('#orgnstn_id').css("border","2px solid #ec1313");
            alert("select organisation.");
            $('#orgnstn_id').focus();
            return false;
            }
            else if(department ==''){
           $('#orgnstn_id').css("border","1px solid #D3D3D3");

            $('#dept_id').css("border","2px solid #ec1313");
            alert("select department.");
            $('#dept_id').focus();
            return false;
            }
            else if(letter_type ==''){
           $('#orgnstn_id,#dept_id').css("border","1px solid #D3D3D3");
            $('#letter_type').css("border","2px solid #ec1313");
            alert("Enter letter type.");
            $('#letter_type').focus();
            return false;
            }    
          else if(letter_no ==''){
           $('#orgnstn_id,#dept_id,#letter_type').css("border","1px solid #D3D3D3");
            $('#ltr_no').css("border","2px solid #ec1313");
            alert("Enter letter number.");
            $('#ltr_no').focus();
            return false;
            } 
           
              else if(letter_date ==''){
           $('#orgnstn_id,#dept_id,#letter_type,#ltr_no').css("border","1px solid #D3D3D3");
            $('#letter_date').css("border","2px solid #ec1313");
            alert("Select letter date.");
            $('#letter_no').focus();
            return false;
            }
             else if(sender ==''){
           $('#orgnstn_id,#dept_id,#letter_type,#ltr_no,#letter_date').css("border","1px solid #D3D3D3");
            $('#sender').css("border","2px solid #ec1313");
            alert("Enter Sender.");
            $('#sender').focus();
            return false;
            }
            else if(subject ==''){
           $('#orgnstn_id,#dept_id,#letter_type,#ltr_no,#letter_date,#sender').css("border","1px solid #D3D3D3");
            $('#subject').css("border","2px solid #ec1313");
            alert("Enter Subject.");
            $('#subject').focus();
            return false;
          }
              else if(letter_priority ==''){
           $('#orgnstn_id,#dept_id,#letter_type,#ltr_no,#letter_date,#sender,#subject').css("border","1px solid #D3D3D3");
            $('#ltr_pr').css("border","2px solid #ec1313");
            alert("Select letter priority.");
            $('#ltr_pr').focus();
            return false;
            }
               else if(attachment =='' && olduphrp == ''){
           $('#orgnstn_id,#dept_id,#letter_type,#ltr_no,#letter_date,#sender,#subject,#ltr_pr').css("border","1px solid #D3D3D3");
            $('#uphrp').css("border","2px solid #ec1313");
            alert("Insert attachment.");
            $('#uphrp').focus();
            return false;
            }
            else if(received_through ==''){
           $('#orgnstn_id,#dept_id,#letter_type,#ltr_no,#letter_date,#sender,#subject,#ltr_pr,#uphrp').css("border","1px solid #D3D3D3");
            $('#recv_th').css("border","2px solid #ec1313");
            alert("Enter received through.");
            $('#recv_th').focus();
            return false;
            }
            else if(docket_no ==''){
           $('#orgnstn_id,#dept_id,#letter_type,#ltr_no,#letter_date,#sender,#subject,#ltr_pr,#uphrp,#recv_th').css("border","1px solid #D3D3D3");
            $('#doc_no').css("border","2px solid #ec1313");
            alert("Enter Docket Number.");
            $('#doc_no').focus();
            return false;
          }
              else if(received_by ==''){
           $('#orgnstn_id,#dept_id,#letter_type,#ltr_no,#letter_date,#sender,#subject,#ltr_pr,#uphrp,#recv_th,#doc_no').css("border","1px solid #D3D3D3");
            $('#received_by').css("border","2px solid #ec1313");
            alert("Enter received by.");
            $('#received_by').focus();
            return false;
            }   
          else if(received_date ==''){
           $('#orgnstn_id,#dept_id,#letter_type,#ltr_no,#letter_date,#sender,#subject,#ltr_pr,#uphrp,#recv_th,#doc_no,received_by').css("border","1px solid #D3D3D3");
            $('#received_date').css("border","2px solid #ec1313");
            alert("Enter received date.");
            $('#received_date').focus();
            return false;
            }  
           
            else if(assign_to ==''){
           $('#orgnstn_id,#dept_id,#letter_type,#ltr_no,#letter_date,#sender,#subject,#ltr_pr,#uphrp,#recv_th,#doc_no,#received_by,#received_date').css("border","1px solid #D3D3D3");
            $('#assign_to').css("border","2px solid #ec1313");
            alert("Select assign to.");
            $('#assign_to').focus();
            return false;
          }
             
             else{

            return true;
    } 
     });

});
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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Received Letter Details :" ;} ?></h4>
            <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while submitting the form.</span>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
         
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  

<span style="float:right;">
          <button onClick='javascript:location.href="mng_dept_ltr.php"' class="btn btn-warning btn-xs" style="font-weight:bold;">Back to List</button>
        </span>

        <?php 
          if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>";echo "<br>"; }
        ?>
      <form name="form" method="post" class="forms-sample" enctype="multipart/form-data"> 
      

        <div class="col-lg-12">
         <div class="col-lg-6">
                      <div class="form-group">
                          <label> Date </label>
                           <div class='input-group date' id='datepicker3'>
                            <input type="text" class="form-control" name="today_date" id="today_date"  readonly="" value="<?php echo date('Y-m-d'); ?>" placeholder="YYYY-MM-DD">
                            <span class="input-group-addon">
                          <span class="glyphicon glyphicon-calendar"></span>
                           </span>
                         </div>
                    </div>
 <script>
$(document).ready(function(){
$('#datepicker3').datetimepicker({
  format:'YYYY-MM-DD'});

});
</script>
                 </div>
                             
         <div class="col-lg-6">
                          <div class="form-group">
                               <label for="orgnstn_id">Organisation</label>
                                <select name="orgnstn_id" class="form-control" id="orgnstn_id">
                                  <?php
                                    if(isset($_GET['id'])) {
                              echo "<option value='" .$fetch->organisation."'>" .$fetch->o_nm."</option>";

                                    }?>
                                 <option value="">--Select--</option>
                                   <?php $orgn = mysqli_query($con,"SELECT * FROM `prj_organisation` WHERE `status` = '1' ");
                 while ($roworg = mysqli_fetch_object($orgn)) { 
                     echo "<option value='" . $roworg->id ."'>" . $roworg->organisation."</option>";
                  } ?>     
                                  </select>
                          </div>
                   </div>
                   
        </div>
                    
                     
        <div class="col-lg-12">
           <div class="col-lg-6">
                          <div class="form-group">
                               <label for="dept_id">Department</label>
         <select name="dept_id" class="form-control" id="dept_id">
           <?php
                                    if(isset($_GET['id'])) {
                              echo "<option value='" .$fetch->department."'>" .$fetch->dept_name."</option>";

                                    }?>
                  <option value="">--Select--</option>
               <?php $dept_qry = mysqli_query($con,"SELECT * FROM `hr_department` WHERE `status` = '1' ");
                   while ($dept_ft = mysqli_fetch_object($dept_qry)) { 
                     echo "<option value='" . $dept_ft->id ."'>" . $dept_ft->dept_name."</option>";
                          } ?>     
          </select>
                          </div>
                   </div>
        <div class="col-lg-6">
                          <div class="form-group">
                                  <label for="letter_type">Letter Type</label>
                          <input type="text" name="letter_type" id="letter_type" class="form-control" placeholder="Letter Type" autocomplete="off" value="<?php if(isset($_GET['id'])){echo $fetch->letter_type;} ?>">
                            </div>
        </div>
        
        </div>
          <div class="col-lg-12">
              <div class="col-lg-6">
                           <div class="form-group">
                                  <label for="ltr_no">Letter Number</label>
                          <input type="text" name="ltr_no" id="ltr_no" class="form-control" placeholder="Letter Number" autocomplete="off" value="<?php if(isset($_GET['id'])){echo $fetch->letter_no;} ?>">
                           </div>
                   
         </div>
      
          <div class="col-lg-6">
                      <div class="form-group">
                          <label>letter Date </label>
                           <div class='input-group date' id='datepicker1'>
                            <input type="text" class="form-control" name="letter_date" id="letter_date" autocomplete="off" value="<?php if(isset($_GET['id'])){echo $fetch->letter_date;} ?>" placeholder="YYYY-MM-DD">
                            <span class="input-group-addon">
                          <span class="glyphicon glyphicon-calendar"></span>
                           </span>
                         </div>
                    </div>
          </div>

<script>
$(document).ready(function(){
  var today = new Date();
$('#datepicker1').datetimepicker({
  format:'YYYY-MM-DD',
  
maxDate:today
 });
});
</script>

       
        </div>     
           <div class="col-lg-12">
              <div class="col-lg-6">
                           <div class="form-group">
                                  <label for="send">Sender</label>
                          <input type="text" name="sender" id="sender" class="form-control" placeholder="Sender" autocomplete="off" value="<?php if(isset($_GET['id'])){echo $fetch->sender;} ?>">
                           </div>
                   
         </div>
        <div class="col-lg-6">
                          <div class="form-group">
                                  <label for="subject">Subject</label>
                           <textarea name="subject" id="subject"class="form-control"><?php if(isset($_GET['id'])){echo $fetch->subject;} ?></textarea>
                            </div>
        </div>
        
        </div>              
             <div class="col-lg-12">
               <div class="col-lg-6">
                           <div class="form-group">
                              <label for="ltr_pr">Letter Priority</label>
                                 <select name="ltr_pr" class="form-control" id="ltr_pr"> 
                                      <?php
                                    if(isset($_GET['id'])) {
                              echo "<option value='" .$fetch->letter_priority."'>" .$fetch->letter_priority."</option>";
                                    }?>
                                            <option value="">--Select--</option>  
                                          <option value="Very High">Very High</option> 
                                          <option value="High">High</option>  
                                          <option value="Moderate">Moderate</option> 
                                          <option value="Less">Less</option>  
                                          <option value="Very Less">Very Less</option> 
                                    </select>
                           </div>
                   
         </div>
        <div class="col-lg-6">
                          <div class="form-group">
                                  <label for="attc">Attachment</label>
                          
                               <?php
                                        if(isset($_GET['id'])){
                                        if($fetch->attachment!='')
                                                { 
                                                ?>
                                        <input type="text" class="form-control" name="olduphrp" id="olduphrp" value="<?php echo $fetch->attachment; ?>" readonly>
                                         <?php } ?>

                                        <?php    }   ?>
                                    
                                  <input type="file" name="uphrp" id="uphrp" class="form-control">
                               
                         </div>
                            </div>
        </div>
         
       
          <div class="col-lg-12">
            <div class="col-lg-6">
                           <div class="form-group">
                              <label for="recv_th">Received Through</label>
                                 <select name="recv_th" class="form-control" id="recv_th"> 
                                  <?php
                                    if(isset($_GET['id'])) {
                              echo "<option value='" .$fetch->received_through."'>" .$fetch->received_through."</option>";
                                    }?>
                                            <option value="">--Select--</option>  
                                          <option value="By Mail">By Mail</option> 
                                          <option value="By Courier">By Courier</option>  
                                          <option value="By Post">By Post</option> 
                                          <option value="By Hand">By Hand</option>  
                                    </select>
                           </div>
                   
         </div>
        <div class="col-lg-6">
                          <div class="form-group">
                                  <label for="doc_no">Docket Number</label>
                         
                               <input type="text" name="doc_no" id="doc_no" class="form-control" placeholder="Docket Number" autocomplete="off"  value="<?php if(isset($_GET['id'])){ echo $fetch->docket_no;} ?>">
                            </div>
        </div>
     
        </div>  
          <div class="col-lg-12">
           <div class="col-lg-6">
                           <div class="form-group">
                            <label for="received_by">Received By</label>
                          <input type="text" name="received_by" id="received_by" class="form-control" placeholder="Received By" autocomplete="off" value="<?php if(isset($_GET['id'])){echo $fetch->received_by;} ?>">
                           </div>
                   
         </div>
        <div class="col-lg-6">
                      <div class="form-group">
                          <label>Received Date </label>
                           <div class='input-group date' id='datepicker2'>
                            <input type="text" class="form-control" name="received_date" id="received_date" autocomplete="off" value="<?php if(isset($_GET['id'])){echo $fetch->received_date;} ?>" placeholder="YYYY-MM-DD">
                            <span class="input-group-addon">
                          <span class="glyphicon glyphicon-calendar"></span>
                           </span>
                         </div>
                    </div>
                 </div>
                 <script>
$(document).ready(function(){
$('#datepicker2').datetimepicker({
  format:'YYYY-MM-DD'});

});
</script>
        </div>  
         <div class="col-lg-12">
            <div class="col-lg-6">
                           <div class="form-group">
                            <label for="Assign_to">Assign To</label>
                          <select name="assign_to" class="form-control" id="assign_to">
                               <?php
                                    if(isset($_GET['id'])) {
                              echo "<option value='" .$fetch->assign_to."'>" .$fetch->fullname."</option>";

                                    }?>
                        <option value="">--Select--</option>                                          
                        <?php $to_qry = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `status` = '1' ");
                         while ($row_to = mysqli_fetch_object($to_qry)) { 
                          echo "<option value='" . $row_to->id ."'>" . $row_to->fullname."</option>";
                            } ?>     
                                    </select>
                           </div>
                   
         </div>
        <div class="col-lg-6">
                          <div class="form-group">
                                  <label for="comment">Comments</label>
                          <textarea name="comment" id="comment" class="form-control"><?php if(isset($_GET['id'])){echo $fetch->comments;} ?></textarea>
                            </div>
        </div>
       
         </div>
         <div class="col-lg-12">
            <div class="col-lg-6">
                           <div class="form-group">
                            <label for="notes">Notes</label>
                              <textarea name="notes" id="notes" class="form-control"><?php if(isset($_GET['id'])){echo $fetch->notes;} ?></textarea>
                            </div>
                          </div>
                          
        </div>                                           
           </fieldset>
      <div class="col-lg-12" >
           <input type="submit" name="<?php if(isset($_GET['id'])){echo "upletterrecv";} else{echo "letterrecv";}?>" id="letterrecv" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">
        </div> 
                        
      </form>
   <!-- //Body Ends Here -->      
                </div>

              </div>
            <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
                     <!-- /.row -->
            </div>
        <!-- /#wrapper -->
        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    


    </body>
</html>
