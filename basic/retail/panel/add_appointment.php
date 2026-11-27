<!-- 
::Page Nomenclature::

# Module Name: Retail Module <Module name for which is it used>
# Page Name: add_appointment.php <self page name>
# About Page: This page is used for adding appointment.
        
# Creation By: Sushmita Bhadra <who created the page>
# Creation Date: 2021-08-04 <page creation date>

# Modification By: Sushmita Bhadra<who recently modified this page>
# Modification Date: 2021-08-18 <page modification date>

# Linked Page(s): mng_activities_dtls.php<pages name that link with this page>
# Database Tables: rtl_add_appointment<tables name that link with this page>

-->

<?php require_once('../../config.php'); ?>


<?php
session_start(); 
if(isset($_POST['add_appoint']))
{
  $sales_executive_id = $_SESSION['ERP_SESS_ID'];
  $appointment= mysqli_real_escape_string($con,$_POST['appointment']);
  $title=mysqli_real_escape_string($con,$_POST['title']);
  $description= mysqli_real_escape_string($con,$_POST['description']);
  $client= mysqli_real_escape_string($con,$_POST['client']);
  $f_day= mysqli_real_escape_string($con,$_POST['f_day']);
  $from_date= mysqli_real_escape_string($con,$_POST['from_date']);
  $need_time= mysqli_real_escape_string($con,$_POST['need_time']);
  $to_date= mysqli_real_escape_string($con,$_POST['to_date']);
  $need_time1= mysqli_real_escape_string($con,$_POST['need_time1']);
  $wher_e= mysqli_real_escape_string($con,$_POST['wher_e']);


  
  $query=mysqli_query($con,"INSERT INTO rtl_add_appointment(sales_executive_id, appointment ,title,description,client,f_day,from_date,need_time,to_date,need_time1,wher_e,appointment_status, status) values('$sales_executive_id','$appointment','$title','$description','$client','$f_day','$from_date','$need_time','$to_date','$need_time1','$wher_e','0','1')");

  if($query)
  {
    $msg= "Appointment Made Successfully.";
  }
  else
  {
    $msg="No Appointment is made.";
  }

}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>Add Appointment : Suryam Group</title>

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

<!--<script src="../../js/bootstrap.min.js"></script> -->

        <!-- DATETIMEPICKER CDNs -->
  <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->
    
    <link rel="shortcut icon" href="images/favicon.png" />

          <link rel="shortcut icon" href="images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<script>
  $(document).ready(function() { 
    startclock ();
  })
</script>
<script type="text/javascript">
  
  if(window.history.replaceState){
    history.replaceState(null, null, window.location.href);
  }
</script>


<script type="text/javascript">
  
$(document).ready(function(){
 $("#appointment_add").click(function(){

var title = $("#title").val();
var titleExp = /^[a-zA-Z\s]*$/;
var description = $("#description").val();
var client = $("#client").val();
var f_day = $("#f_day").val();
var from_date= $("#from_date").val();
var need_time=$("#need_time").val();

var to_date=$("#to_date").val();
var need_time1=$("#need_time1").val();
var wher_e=$("#wher_e").val();

    

  if( title ==''){
            $('#title').css("border","2px solid #ec1313");
            alert("Enter Title.");
            $('#title').focus();
            return false;
            }
   else if( !titleExp.test(title)){
            $('#title').css("border","2px solid #ec1313");
            alert("Only alphabets are allowed.");
            $('#title').focus();
            return false;
            }
    else if( description ==''){
           $('#title').css("border","1px solid #D3D3D3");
           $('#description').css("border","2px solid #ec1313");
            alert("Enter Description.");
            $('#description').focus();
            return false;
            }
    else if( client ==''){
           $('#title,#description').css("border","1px solid #D3D3D3");

            $('#client').css("border","2px solid #ec1313");
            alert("Select Client.");
            $('#client').focus();
            return false;
            }    
   else if( f_day ==''){
           $('#title,#description,#client').css("border","1px solid #D3D3D3");

            $('#f_day').css("border","2px solid #ec1313");
            alert("Select Yes/No for Full day.");
            $('#f_day').focus();
            return false;
            } 


  else if( from_date ==''){
           $('#title, #description, #client, #f_day').css("border","1px solid #D3D3D3");

            $('#from_date').css("border","2px solid #ec1313");
            alert("Select From Date.");
            $('#from_date').focus();
            return false;
            } 

else if(f_day=='NO'){
 if( need_time ==''){
           $('#title, #description, #client, #f_day,#from_date').css("border","1px solid #D3D3D3");

            $('#need_time').css("border","2px solid #ec1313");
            alert("Select the Appointment Start Time .");
            $('#need_time').focus();
            return false;
            } 
          }

  else if( to_date ==''){
           $('#title, #description, #client, #f_day,#from_date,#need_time').css("border","1px solid #D3D3D3");

            $('#to_date').css("border","2px solid #ec1313");
            alert("Select To Date.");
            $('#to_date').focus();
            return false;
            } 
  else if(f_day=='NO'){
      if( need_time1 ==''){
           $('#title, #description, #client, #f_day,#from_date,#need_time,#to_date').css("border","1px solid #D3D3D3");

            $('#need_time1').css("border","2px solid #ec1313");
            alert("Select the Appointment End Time.");
            $('#need_time1').focus();
            return false;
            } 
          }
else if( wher_e ==''){
           $('#title, #description, #client, #f_day,#from_date,#need_time,#to_date,#need_time1').css("border","1px solid #D3D3D3");

            $('#wher_e').css("border","2px solid #ec1313");
            alert("Enter the Appointment Location.");
            $('#wher_e').focus();
            return false;
            } 
      
    
      else
      {

        return true;
      }            

 })

})
</script>-->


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
                        <h4 class="page-header">Appointment Details : </h4>
            <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while submitting the form.</span>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
         
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
        
        <span style="float:right;">
          <button onClick='javascript:location.href="mng_activities_dtls.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
        </span>

        <?php 
          if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>";echo "<br>"; }
        ?>
      <form name="form" method="post" class="forms-sample" >
        <fieldset> 
          <legend><h5><b>Details:</b></h5></legend>

        <div class="col-lg-12">
               <div class="col-lg-6">
                          <div class="form-group">
                               <label for="retailer">Task Type </label>
                                   <input type="text" id="appointment" name="appointment" value="APPOINTMENT" class="form-control" autocomplete="off" readonly>
                                    
                            </div>
                   </div>

        </div>
        <div class="col-lg-12">
                 <div class="col-lg-6">
                          <div class="form-group">
                               <label for="retailer">Title </label>
                                   <input type="text" id="title" name="title" placeholder="Enter Title" class="form-control" autocomplete="off">
                                    
                            </div>
                   </div>
          </div>
       
         
         <div class="col-lg-12">
                    <div class="col-lg-6" id="rou_te">
                          <div class="form-group">
                               <label for="fr_om">Description </label>
                                  <textarea class="form-control" id="description" name="description" rows="4" cols="50"></textarea>
                            </div>
                   </div>
        </div>
        

        <div class="col-lg-12">
                    <div class="col-lg-6" id="loc_ation">
                          <div class="form-group">
                               <label>Client </label>
                                  <select name="client" class="form-control" id="client">
                                   <option value="">--Select Client/Retailer--</option>
                                    <?php
                                    $retailer="SELECT * FROM `rtl_add_retailer` where firm_type='Retailer' and status='1' ORDER BY firm";
                                    $query=mysqli_query($con,$retailer);
                                    while($fetch=mysqli_fetch_object($query))
                                    {
                                        echo '<option value="'.$fetch->id.'">'.$fetch->firm.'</option>';
                                    }


                                    ?>
                                  </select>

                      </div>
                    </div>
          </div>

          <div class="col-lg-12">
                    <div class="col-lg-6" id="loc_ation">
                          <div class="form-group">
                               <label>Full Day </label>
                                  <select name="f_day" class="form-control" id="f_day">
                                  <option value="">--Select--</option>
                                  <option value="YES">YES</option>
                                  <option value="NO">NO</option>
                                  </select>

                      </div>
                    </div>
          </div>


               <script>
$(document).ready(function(){
$('#datepicker1,#datepicker2').datetimepicker({
  format:'YYYY-MM-DD'});
$('#timepicker1,#timepicker2').datetimepicker({
  format:'LT'});
});
          </script>

<!-- if yes then time field is shown -->
<script>
        $(document).ready(function()
          {
              $('#timetime,#timetime1').hide();
              $('#f_day').change(function(){

              value=$('#f_day').val();
              //alert($value);
                if(value=='NO')//no
                {
                  $('#timetime').show();
                  $('#timetime1').show();

                 $("#from_date").blur(function(){
                
                  fromdate=$('#from_date').val();
                  $('#to_date').val(fromdate);
                   $("#to_date").attr('readonly',true);
                });

              }
              else//yes
              {

                $('#timetime').hide();
                $('#timetime1').hide();
                 $("#to_date").attr('readonly',false);
                $('#to_date').blur(function(){
               
                  fromdate=$('#from_date').val();
                  todate=$('#to_date').val();

                   if(fromdate==todate)
                   {
                    alert("Both From and To date should be different.");
                   }
                   else if(fromdate>todate)
                  {
                    alert("From date should be less than to date.");
                  }
                });
              }
               });
          });
   </script> 

          
        <div class="col-lg-12">
                   <div class="col-lg-6">
                      <div class="form-group">
                          <label>From Date </label>
                           <div class='input-group date' id='datepicker1'>
                            <input type="text" class="form-control" name="from_date" id="from_date" value="" placeholder="YYYY-MM-DD">
                            <span class="input-group-addon">
                          <span class="glyphicon glyphicon-calendar"></span>
                           </span>
                         </div>
                    </div>
                 </div>
                 <div class="col-lg-3" id="timetime">
                  <div class="form-group">
                          <label>Time </label>
                           <div class='input-group date' id='timepicker1'>
                            <input type="text" class="form-control" name="need_time" id="need_time" value="" placeholder="HH:MM">
                            <span class="input-group-addon">
                          <span class="glyphicon glyphicon-time"></span>
                           </span>
                         </div>
                    </div>
                 </div>
                  
        </div>

         <div class="col-lg-12">
                   <div class="col-lg-6">
                      <div class="form-group">
                          <label>To Date </label>
                           <div class='input-group date' id='datepicker2'>
                            <input type="text" class="form-control" name="to_date" id="to_date" value="" placeholder="YYYY-MM-DD">
                            <span class="input-group-addon">
                          <span class="glyphicon glyphicon-calendar"></span>
                           </span>
                         </div>
                    </div>
                 </div>
                 <div class="col-lg-3" id="timetime1">
                  <div class="form-group">
                    <label>Time </label>
                     <div class='input-group date' id='timepicker2'>
                       <input type="text" class="form-control" name="need_time1" id="need_time1" value="" placeholder="HH:MM">
                       <span class="input-group-addon">
                        <span class="glyphicon glyphicon-time"></span>
                       </span>
                      </div>
                   </div>
              </div>
                  
        </div>

        <div class="col-lg-12">
                 <div class="col-lg-6">
                          <div class="form-group">
                               <label for="retailer">Where </label>
                                   <input type="text" id="wher_e" name="wher_e" placeholder="" class="form-control" autocomplete="off">
                                    
                            </div>
                   </div>
          </div>


        <!--<div class="col-lg-12">
                 <div class="col-lg-6">
                          <div class="form-group">
                               <label for="retailer">Comments </label>
                                   <input type="text" id="comment" name="comment" placeholder="Enter Comments" class="form-control" autocomplete="off">
                                    
                            </div>
                   </div>
          </div>

          <div class="col-lg-12">
                        <div class="col-lg-6">
                        <div class="form-group">
                            <label>Outcome</label>
                            <select name="task_type" id="task_type" class="form-control">
                              <option value="">--Select Outcome--</option>
                              <option value="1">INTERESTED</option>
                              <option value="2">NOT INTERESTED</option>
                              <option value="3">LEFT MESSAGE</option>
                              <option value="3">NO RESPONSE</option>
                            </select>
                        </div>
                    </div>

        </div>

      -->
                   
 
            </fieldset>
        
        <div class="col-lg-12" >
           <input type="submit" name="add_appoint" id="appointment_add" value="ADD APPOINTMENT"  class="btn btn-success mr-2" style="float:right;">
        </div> 
                        
      </form>
        <p style="padding-top:20px;">&nbsp;</p>
              
         <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->
        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>
 </body>
</html>
