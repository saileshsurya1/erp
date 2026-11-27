<?php require_once('../../config.php'); ?>
<!-- 
::Page Nomenclature::

# Module Name: Retail Module <Module name for which is it used>
# Page Name: add_activity_task.php <self page name>
# About Page: This page is used for adding activities/task.
        
# Creation By: Sushmita Bhadra <who created the page>
# Creation Date: 2021-08-02 <page creation date>

# Modification By: Ajit Singh <who recently modified this page>
# Modification Date: 2021-08-18 <page modification date>

# Linked Page(s): mng_activities_dtls.php<pages name that link with this page>
# Database Tables: rtl_add_activity_task <tables name that link with this page>

-->
<?php 
session_start();
if(isset($_POST['add_task']))
{
  $sales_executive_id = $_SESSION['ERP_SESS_ID'];
  $title=mysqli_real_escape_string($con,$_POST['title']);
  $description=mysqli_real_escape_string($con,$_POST['description']);
  $client_retailer=mysqli_real_escape_string($con,$_POST['client_retailer']);
  $task_type=mysqli_real_escape_string($con,$_POST['task_type']);
  $need_date= date("Y-m-d H:i:s", strtotime($_POST['need_date']));

  

   $query=mysqli_query($con,"INSERT INTO rtl_add_activity_task(sales_executive_id,title,description,client_retailer,task_type,need_date, task_status,status) values ('$sales_executive_id','$title',' $description','$client_retailer','$task_type','$need_date','0','1')");

        if($query)
        {
            $msg= "Data entered successfully";
        }


}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>Add New Activity : Suryam Group</title>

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
<!--//Clock-->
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
 $("#activity_add").click(function(){

var title = $("#title").val();
var titleExp = /^[a-zA-Z\s]*$/;
var description = $("#description").val();
var client_retailer = $("#client_retailer").val();
var task_type = $("#task_type").val();
var need_date= $("#need_date").val();

var demands=$("#demands").val();

    

    if( title ==''){
            $('#title').css("border","2px solid #ec1313");
            alert("Enter Title.");
            $('#title').focus();
            return false;
            }
    else if(!titleExp.test(title)){
            $('#title').css("border","2px solid #ec1313");
            alert("Only alphabets are allowed.");
            $('#title').focus();
            return false;
            }
    else if( description ==''){
           $('#title').css("border","1px solid #D3D3D3");

            $('#description').css("border","2px solid #ec1313");
            alert("Give task description.");
            $('#description').focus();
            return false;
            }
    else if( client_retailer ==''){
           $('#title,#description').css("border","1px solid #D3D3D3");

            $('#client_retailer').css("border","2px solid #ec1313");
            alert("Select Client Or Retailer.");
            $('#client_retailer').focus();
            return false;
            }    
    else if( task_type ==''){
           $('#title,#description,#client_retailer').css("border","1px solid #D3D3D3");

            $('#task_type').css("border","2px solid #ec1313");
            alert("Select Task type.");
            $('#task_type').focus();
            return false;
            } 


    else if( need_date ==''){
           $('#title, #description, #client_retailer, #task_type').css("border","1px solid #D3D3D3");

            $('#need_date').css("border","2px solid #ec1313");
            alert("Select task due date.");
            $('#need_date').focus();
            return false;
            } 



      else
      {

        return true;
      }            

 })

})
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
                        <h4 class="page-header">Task/Activity Details : </h4>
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
                                  <select name="client_retailer" class="form-control" id="client_retailer">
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


                <script>
$(document).ready(function(){
              $('#datetimepicker1').datetimepicker({format:'YYYY-MM-DD LT'});
});
          </script>

           <div class="col-lg-12">
                        <div class="col-lg-6">
                        <div class="form-group">
                            <label>Task Type</label>
                            <select name="task_type" id="task_type" class="form-control">
                              <option value="">--Select Task Type--</option>
                              <option value="FOLLOW UP">FOLLOW UP</option>
                              <option value="CALL REMINDER">CALL REMINDER</option>
                              <option value="EMAIL REMINDER">EMAIL REMINDER</option>
                            </select>
                        </div>
                    </div>

        </div>
        <div class="col-lg-12">
                   <div class="col-lg-6">
                      <div class="form-group">
                          <label>Date </label>
                           <div class='input-group date' id='datetimepicker1'>
                            <input type="text" class="form-control" name="need_date" id="need_date" value="" placeholder="YYYY-MM-DD">
                            <span class="input-group-addon">
                          <span class="glyphicon glyphicon-calendar"></span>
                           </span>
                         </div>
                    </div>
                 </div>
                  
        </div>

       

        <!-- <div class="col-lg-12">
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
           <input type="submit" name="add_task" id="activity_add" value="ADD TASK"  class="btn btn-success mr-2" style="float:right;">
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
