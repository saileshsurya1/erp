<?php require_once('../../config.php'); ?>
<!-- 
::Page Nomenclature::

# Module Name: Retail Module <Module name for which is it used>
# Page Name: mng_activities_dtls.php <self page name>
# About Page: This page is used for product add page.
        
# Creation By: Sushmita Bhadra <who created the page>
# Creation Date: 2021-08-02 <page creation date>

# Modification By:  Sushmita Bhadra<who recently modified this page>
# Modification Date: 2021-08-19 <page modification date>

# Linked Page(s): open.php, completed.php, overdue.php, search_by_date.php, search_by_employee.php, search_by_tasktype.php, view_for_activity_task.php, view_for_appointment.php <pages name that link with this page>
# Database Tables: rtl_add_appointment, rtl_add_activity_task, mstr_emp, rtl_add_retailer<tables name that link with this page>

-->


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Manage Visitor Details : Suryam Group</title>

    <!-- Bootstrap Core CSS -->

        <link href="../../css/bootstrap.min.css" rel="stylesheet">
        <!-- MetisMenu CSS -->

        <link href="../../css/metisMenu.min.css" rel="stylesheet">
        <!-- Timeline CSS -->

        <link href="../../css/timeline.css" rel="stylesheet">
        <!-- Custom CSS -->

      
        <!-- Morris Charts CSS -->

        <link href="../../css/morris.css" rel="stylesheet">
        <!-- Custom Fonts -->

        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">


        <!-- jQuery -->

        <script src="../../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

         <script src="../../js/bootstrap.min.js"></script> 


       
    

        <link rel="shortcut icon" href="images/favicon.png" />

        <!--Clock-->

        <script src="../../js/clock.js" type="text/javascript"></script>

          <!-- DATETIMEPICKER CDNs -->
          <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <!--   <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script> -->
          <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
       
          <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->


<!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css"> 
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<!-- // -->
  <link href="../../css/startmin.css" rel="stylesheet">

<!--modal cdn-->

<!-- // -->

<script>
$(document).ready(function() { 
  startclock ();
})
</script>

             <script>
$(document).ready(function() {
   
   
   $('#pro_id,#pr_id').DataTable({
   
    pagingType: "full_numbers",
    stateSave: true
   
   
   });
   
   
} );
</script>
<script type="text/javascript">
  
  if(window.history.replaceState){
    history.replaceState(null, null, window.location.href);
  }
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
                        <h4 class="page-header">Manage  Details</h4>
                   
                    </div>
                </div>
               
                <div class="row">
                <!-- Body Starts Here -->    
                 <?php if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>"; } ?>    
                <div class="col-lg-12">
                      <div class="panel panel-default">
                            <div class="panel-heading">



                    <div class="col-lg-12">
               
                         <form name="search" method="POST">

                             <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                                
               
                                     <div class="form-group">
                                         <label>Task Type</label>
                                         <select name="task_type" id="task_type" class="form-control">
                                          <option value="ALL ACTIVITY">ALL ACTIVITY</option>
                                           <option value="FOLLOW UP">FOLLOW UP</option>
                                           <option value="CALL REMINDER">CALL REMINDER</option>
                                           <option value="EMAIL REMINDER">EMAIL REMINDER</option>
                                           <option value="APPOINTMENT">APPOINTMENT</option>
                                          
                                         </select>
                     
                                 </div>

                                              
                            </div>  

       <script>
                           $(document).ready(function(){
                                $("#task_type").change(function()
                                {

                                     //$("#sales_owner").attr('disabled',true);
                                   var date_val=$("#dat_e").val();
                                   var task_val=$("#task_type").val();
                                   var sales_owner_val=$("#sales_owner").val();
                                   // alert( date_val);
                                   // alert( task_val);
                                   //   alert( sales_owner_val);

                      
                                         $.ajax({
                                                      url:"search_by_tasktype.php",
                                                      data:{task:task_val,executive:sales_owner_val, d_ate:date_val},
                                                       type:'POST',
                                                       success:function(response) {
                                                         var resp = $.trim(response);
                                                         $("#result").html(resp);
                                                                                }
                                                  });
                       
                                  
                        
                                }); 
                             });
                       </script>
         <script>
$(document).ready(function(){
$('#datepicker').datetimepicker({
  format:'YYYY-MM-DD'});

});
          </script>


                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                                  <label for="D_ate">Select Date</label>
               
                                  <div class='input-group date' id='datepicker'>
                                        <input type="text" class="form-control" name="dat_e" id="dat_e" value="<?php echo date('y-m-d');?>" placeholder="YYYY-MM-DD">
                                        <span class="input-group-addon">
                                      <span class="glyphicon glyphicon-calendar"></span>
                                        </span>
                                </div>
                                              
                            </div>


       <script>
$(document).ready(function(){
                     $("#dat_e").blur(function(){ 
                                  var date_val=$("#dat_e").val();
                                   var task_val=$("#task_type").val();
                                   var sales_owner_val=$("#sales_owner").val();
                                  
                                         $.ajax({
                                                      url:"search_by_date.php",
                                                      data:{task:task_val,executive:sales_owner_val, d_ate:date_val},
                                                       type:'POST',
                                                       success:function(response) {
                                                         var resp = $.trim(response);
                                                         $("#result").html(resp);
                                                                                }
                                                  });
                       
                  });
       });
       </script> 
                                 
                                             <!--To show the Search Button-->
                       

                        
                <div id="emp1" class="col-lg-6 col-md-6 col-sm-6 col-xs-6" >
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-5" >
                                              <label for="year">Sales Owner </label>
                                             <select name="sales_owner" class="form-control" id="sales_owner">
                                                    <option value="">---Select Employee---</option>
                                                      <?php 
                $sql = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE status='1' ");

                        while ($fetch = mysqli_fetch_object($sql)) {
                           echo "<option value='" . $fetch->id."'>" . $fetch->fullname."</option>"; 
                         }
                           ?>
                                                </select>
                       </div>


                      <script>
                           $(document).ready(function(){
                                $("#sales_owner").change(function()
                                {

                                     //$("#sales_owner").attr('disabled',true);
                                   var date_val=$("#dat_e").val();
                                   var task_val=$("#task_type").val();
                                   var sales_owner_val=$("#sales_owner").val();
                                   // alert( date_val);
                                   // alert( task_val);
                                   //   alert( sales_owner_val);

                      
                                         $.ajax({
                                                      url:"search_by_employee.php",
                                                      data:{task:task_val,executive:sales_owner_val, d_ate:date_val},
                                                       type:'POST',
                                                       success:function(response) {
                                                         var resp = $.trim(response);
                                                         $("#result").html(resp);
                                                                                }
                                                  });
                       
                                  
                        
                                }); 
                             });
                       </script>



                  <div class="col-lg-1">
                                                 <span><button  type="button" id="refresh"  onClick='javascript:location.href="mng_activities_dtls.php"' class="btn btn-primary btn-xs"> Refresh</button></span>
                        </div>
                 </div>
                

                          

                </form>
            </div>

            <div>

                   <span style="float:right"> <button type="button" class="btn btn-warning" data-toggle="modal" data-id="1"  data-target="#modalfollowup">Today's Summary</button>
                   
<div class="modal fade" id="modalfollowup" tabindex="-1" role="dialog" aria-labelledby="followupmodal" aria-hidden="true">
 <div class="modal-dialog" role="document">
  <div class="modal-content" style="width: 850px;">
   <div class="modal-header">
    <h5 class="modal-title" id="followupmodal"><p style="color: darkred;font-size:25px;">Today's Task Summary</p></h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
      <span aria-hidden="true">&times;</span>
    </button>
  </div>
  <div class="modal-body">
           
                                
              
                        <table class="table table-striped"  class="col-lg-6" id='pro_id' style="width:100%;" border='2'>

                                        <thead> 

                                            <tr style="background-color:#a2fc8b;"> 

                                               <th>Sl.No.</th>
                                               <th>TASK TYPE</th>
                                                <th>OPEN</th>
                                                <th>COMPLETED</th>
                                             
                                            </tr> 

                                        </thead>
                                         <tbody> 

                            <?php 
                                           

           $date_date = date('Y-m-d');
         $mng_query= mysqli_query($con,"SELECT distinct(L.task_type) as task_type,(SELECT count(*) FROM `rtl_add_activity_task` q WHERE DATE(q.need_date)='$date_date' and q.task_status ='0' and L.task_type=q.task_type GROUP BY q.task_type ) as OPEN , ( SELECT count(*) from rtl_add_activity_task p WHERE task_cmpltd_dt='$date_date' and task_status ='1' and L.task_type=p.task_type  GROUP BY p.task_type) as COMPLETED from rtl_add_activity_task L");
                            

                             $i=1;

                    while($fetch=mysqli_fetch_object($mng_query))

                        {
                            ?>
                            <tr>
                                <td><?php echo $i;?></td>
                                <td><?php echo $fetch->task_type;?></td>
                                <td><?php echo ($fetch->OPEN)?$fetch->OPEN:0;?></td>
                                <td><?php echo ($fetch->COMPLETED)?$fetch->COMPLETED:0;?></td>
                                
                            
                            </tr>



                            <?php



                   $i++;     }  
                            ?>

                            <!--When we employees only for today's date  -->
            
                                     </tbody>                                         

                                    </table>

  </div>


</div>
</div>
</div>     

 <button type="button" class="btn btn-warning" data-toggle="modal" data-id="1"  data-target="#modal2">Today's Appointment</button>
<!-- Modal-2 starts -->

<div class="modal fade" id="modal2" tabindex="-1" role="dialog" aria-labelledby="followupmodal" aria-hidden="true">
 <div class="modal-dialog" role="document">
  <div class="modal-content" style="width: 850px;">
   <div class="modal-header">
    <h5 class="modal-title" id="followupmodal"><p style="color: darkred;font-size:25px;">Today's Appointment</p></h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
      <span aria-hidden="true">&times;</span>
    </button>
  </div>
  <div class="modal-body">
                        
                        <table class="table table-striped"  class="col-lg-6" id='pro_id' style="width:100%;" border='2'>

                                        <thead> 

                                            <tr style="background-color:#a2fc8b;"> 

                                              
                                               <th>Start Time</th>
                                              
                                                <th>Client / Retailer</th>
                                               
                                             
                                            </tr> 

                                        </thead>
                                         <tbody> 

                            <?php 
                                           

           $current_date = date('Y-m-d');
         $mng_query= mysqli_query($con,"SELECT x.*,y.firm as `firm` FROM rtl_add_appointment x, rtl_add_retailer y WHERE from_date<='$current_date' and to_date>='$current_date' and appointment_status='0' and x.client=y.id and y.firm_type='RETAILER' ORDER BY x.need_time");
                            

                             $i=1;

                    while($fetch=mysqli_fetch_object($mng_query))

                        {
                            ?>
                            <tr>
                              
                                <td><?php 

                                if($fetch->f_day=='NO')
                                  {
                                    echo date('h:i A', strtotime($fetch->need_time));
                                  }
                                else
                                  {
                                    echo 'Full Day';
                                  }

                                  ?></td>
                             
                                <td><?php echo $fetch->firm;?></td>
                                
                            </tr>



                            <?php



                   $i++;     }  
                            ?>

                            <!--When we employees only for today's date  -->
            
                                     </tbody>                                         

                                    </table>

 </div>


</div>
</div>
</div><!-- modal -2 ends-->
                            <span><button onClick='javascript:location.href="add_activity_task.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD TASK </button></span> 
                            <span><button onClick='javascript:location.href="add_appointment.php"' class="btn btn-success btn-xs" style="font-weight: bold;"> ADD APPOINTMENT</button></span></span>




            </div>
                  <!-- class="col-lg-12"-->
<br><br>

                  <div>
                    <span><button  type="button" id="refresh"  onClick='javascript:location.href="mng_activities_dtls.php"' class="btn btn-info" style="font-weight: bold;"> ALL </button></span>
                 
                  <span><button type="button" id="open" class="btn btn-info" style="font-weight: bold;"> OPEN </button></span>
                
                  <span><button  type="button" id="overdue" class="btn btn-info"style="font-weight: bold;"> OVERDUE </button></span>
                
                  <span><button type="button"  id="completed"  class="btn btn-info" style="font-weight: bold;"> COMPLETED </button></span>

                
                  </div>

                  <script>
                    $(document).ready(function(){
                         $("#open").click(function()
                               { 
                               
                                     var date_val=$("#dat_e").val();
                                     var task_val=$("#task_type").val();
                                   var sales_owner_val=$("#sales_owner").val();
                                    //alert(date_val);
                                  $.ajax({
                                               url:"open.php",
                                               data:{task:task_val, d_ate:date_val, executive:sales_owner_val},
                                               type:'POST',
                                               success:function(response) {
                                                 var resp = $.trim(response);
                                                  $("#result").html(resp);
                                                                                }
                                             });
                                });
                          $("#overdue").click(function()
                               { 
                                     var date_val=$("#dat_e").val();
                                     var task_val=$("#task_type").val();
                                   var sales_owner_val=$("#sales_owner").val();
                                 
                                   $.ajax({
                                              url:"overdue.php",
                                              data:{task:task_val, d_ate:date_val, executive:sales_owner_val},
                                              type:'POST',
                                              success:function(response) {
                                             var resp = $.trim(response);
                                               $("#result").html(resp);
                                                                                }
                                             });
                                });
                           $("#completed").click(function()
                               { 
                                     var date_val=$("#dat_e").val();
                                     var task_val=$("#task_type").val();
                                   var sales_owner_val=$("#sales_owner").val();
                                   
                                   $.ajax({
                                             url:"completed.php",
                                              data:{task:task_val, d_ate:date_val, executive:sales_owner_val},
                                              type:'POST',
                                              success:function(response) {
                                              var resp = $.trim(response);
                                              $("#result").html(resp);
                                                                                }
                                             });
                                });
                           $("#all").click(function()
                               { 
                                     var date_val=$("#dat_e").val();
                                   
                                   $("#result").html(resp);
                                });

                    });
                  </script>
               
            
                            </div>
                 <div class="row">
                    <div class="col-lg-12">
                        <h5 class="page-header"><b>Manage Activity/Task Details</b></h5>
                   
                    </div>
                </div>
               
             <!-- /.panel-heading -->
                            <div class="panel-body" id="result"><!-- Result of all activities of todays date-->
                                <div class="table-responsive">
              
                        <table class="table table-striped" id='pro_id' style="width:100%;" border='2'>

                                        <thead> 

                                            <tr style="background-color:#a2fc8b;"> 

                                               <th>Sl.No.</th>
                                               <th>Sales Executive</th>
                                                <th>Title</th>
                                                <th>Client</th>
                                                <th>Task Type</th>
                                                <th>Outcome</th>
                                               
                                                <th>Status</th>
                                                <th>Due Date</th>
                                                 <th>Operation</th>
                                                

                                            </tr> 

                                        </thead>
                                         <tbody> 

                            <?php 
                                           

           $date_date = date('Y-m-d');
         $mng_query= mysqli_query($con,"SELECT x.*,DATE(x.need_date) as `only_date`,y.fullname as `Sales_executive`, z.firm as `retailer_firm` FROM rtl_add_activity_task x, mstr_emp y, rtl_add_retailer z where x.sales_executive_id= y.id and x.client_retailer= z.id and DATE(x.need_date)<='$date_date' AND x.`task_status`='0' ORDER BY x.id DESC");
                            


                            //$mng_query= mysqli_query($con,"SELECT x.*,DATE(x.need_date) as `only_date`,y.fullname as `Sales_executive`, z.firm as `retailer_firm` FROM rtl_add_activity_task x, mstr_emp y, rtl_add_retailer z where x.sales_executive_id= y.id and x.client_retailer= z.id and DATE(x.need_date) <='$date_date' AND x.`task_status`='0' ORDER BY x.id DESC");
                             $i=1;

                    while($fetch=mysqli_fetch_object($mng_query))

                        {
                            ?>
                            <tr>
                                <td><?php echo $i;?></td>
                                <td><?php echo $fetch->Sales_executive;?></td>
                                <td><?php echo $fetch->title;?></td>
                                <td><?php echo $fetch->retailer_firm;?></td>
                                <td><?php echo $fetch->task_type;?></td>
                                <td><?php echo $fetch->outcome;?></td>
                               
                                
                            <td><?php 
                 
                         
                          if($fetch->task_cmpltd_dt == $date_date && $fetch->task_status=='1')
                                  { echo '<span  class="btn btn-info" style="font-weight: bold;"> COMPLETED </span>';}
                               else if($fetch->only_date == $date_date && $fetch->task_status =='0')
                                  { echo '<span  class="btn btn-info" style="font-weight: bold;"> OPEN </span>';}
                              else if($fetch->only_date < $date_date && $fetch->task_status=='0')
                                  {
                                    echo '<span class="btn btn-info" style="font-weight: bold;"> OVERDUE </span>';
                                  }  ?>
                                    
                              </td>
                                <td><?php echo $fetch->need_date;?></td>
                                 <td><a href="view_for_activity_task.php?id=<?php echo $fetch->id;?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View More</b></a>
                               </td>
                            </tr>



                            <?php



                   $i++;     }  
                            ?>

                            <!--When we employees only for today's date  -->
            
                                     </tbody>                                         

                                    </table>

                                </div>

                                
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->

                            <br><br>

                        </div>
                        <!-- /.panel -->
                    </div>                          
                 <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
        </div>
        <!--wrapper ends -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>

</html>

