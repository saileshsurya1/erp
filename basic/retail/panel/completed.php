<?php require_once('../../config.php'); ?>
<!-- 
::Page Nomenclature::

# Module Name: Retail Module <Module name for which is it used>
# Page Name: completed.php <self page name>
# About Page: This page is used for product add page.
        
# Creation By: Sushmita BHadra <who created the page>
# Creation Date: 2021-08-10 <page creation date>

# Modification By: <who recently modified this page>
# Modification Date: <page modification date>

# Linked Page(s): mng_activities_dtls.php<pages name that link with this page>
# Database Tables:  rtl_add_appointment, rtl_add_activity_task, mstr_emp, rtl_add_retailer <tables name that link with this page>

-->

  <?php session_start();  ?>
            <script>
$(document).ready(function() {
   $('#pr_id').DataTable({
    pagingType: "full_numbers",
    stateSave: true
   });
} );
</script>

 

                            <?php 
$task = mysqli_real_escape_string($con, $_POST["task"]);
$DATE = mysqli_real_escape_string($con, $_POST["d_ate"]);
$Sales_executive = mysqli_real_escape_string($con, $_POST["executive"]);
             
       if( $task!='APPOINTMENT' &&  $task!='ALL ACTIVITY' && $DATE !='')//if 1
                 {  
                     if($Sales_executive == '')
                     {

                               ?>

                                <p>                                     
                 
                                <h6><span>Task Type : <b><?php 
                                echo $task; ?></b></span>&nbsp;
                                <span>Date : <b><?php 
                                 echo $DATE; ?></b></span>&nbsp;
                                <span>Executive : <b><?php 


                                echo $Sales_executive; ?></b></span>
                                <br>
                                <span>Task is : COMPLETED</span>
                                </h6>
                                </p>

                                 <div class="table-responsive">
                               
                                    <table class="table table-striped" id='pr_id' style="width:100%;" border='2'>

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
                                         <tbody>   <?php

                                 
              

                     $mng_query= mysqli_query($con,"SELECT x.*,y.fullname as `Sales_executive`, z.firm as `retailer_firm` FROM rtl_add_activity_task x, mstr_emp y, rtl_add_retailer z where x.sales_executive_id= y.id and x.client_retailer= z.id and x.task_type= '$task'  and x.task_cmpltd_dt='$DATE' and task_status='1' ");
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
                                 <td><span  class="btn btn-info" style="font-weight: bold;"> COMPLETED </span>
                              </td>
                                <td><?php echo $fetch->need_date;?></td>
                                <td><a href="view_for_activity_task.php?id=<?php echo $fetch->id;?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View More</b></a>
                               </td>
                            </tr>



                            <?php



                   $i++;    

                    }

                    ?>


                                         </tbody>                                         

                                    </table>

                                </div><?php 
            }//if  


            else{

                               ?>

                                <p>                                     
                 
                                <h6><span>Task Type : <b><?php 
                                echo $task; ?></b></span>&nbsp;
                                <span>Date : <b><?php 
                                 echo $DATE; ?></b></span>&nbsp;
                                <span>Executive : <b><?php 


                                echo $Sales_executive; ?></b></span>
                                <br>
                                <span>Task is : COMPLETED</span>
                                </h6>
                                </p>

                                 <div class="table-responsive">
                               
                                    <table class="table table-striped" id='pr_id' style="width:100%;" border='2'>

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
                                         <tbody>   <?php

                                 
              

                     $mng_query= mysqli_query($con,"SELECT x.*,y.fullname as `Sales_executive`, z.firm as `retailer_firm` FROM rtl_add_activity_task x, mstr_emp y, rtl_add_retailer z where x.sales_executive_id= y.id and x.client_retailer= z.id and x.task_type= '$task'  and x.task_cmpltd_dt='$DATE' and task_status='1' and x.sales_executive_id='$Sales_executive'");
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
                               <td><span  class="btn btn-info" style="font-weight: bold;"> COMPLETED </span>
                              </td>
                                <td><?php echo $fetch->need_date;?></td>
                                <td><a href="view_for_activity_task.php?id=<?php echo $fetch->id;?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View More</b></a>
                               </td>
                            </tr>



                            <?php



                   $i++;    

                    }

                    ?>


                                         </tbody>                                         

                                    </table>

                                </div><?php 
            }//else

    }//if 1



   else  if($task=='ALL ACTIVITY' && $DATE !=''  )//else if 1
   {
             if($Sales_executive=='')
             {
                ?>
                                                    
                 
                             <p>                                     
                 
                                <h6><span>Task Type : <b><?php 
                                echo $task; ?></b></span>&nbsp;
                                <span>Date : <b><?php 
                                 echo $DATE; ?></b></span>&nbsp;
                                <span>Executive : <b><?php 


                                echo $Sales_executive; ?></b></span>
                                <br>
                                <span>Task is : COMPLETED</span>
                                </h6>
                                </p>

                 <div class="table-responsive">
                               
                                    <table class="table table-striped" id='pr_id' style="width:100%;" border='2'>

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

                      

                     $mng_query= mysqli_query($con,"SELECT x.*,y.fullname as `Sales_executive`, z.firm as `retailer_firm` FROM rtl_add_activity_task x, mstr_emp y, rtl_add_retailer z where x.sales_executive_id= y.id and x.client_retailer= z.id   and x.task_cmpltd_dt='$DATE' and task_status='1' ");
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
                                <td><span  class="btn btn-info" style="font-weight: bold;"> COMPLETED </span>
                              </td>
                                <td><?php echo $fetch->need_date;?></td>
                                <td><a href="view_for_activity_task.php?id=<?php echo $fetch->id;?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View More</b></a>
                               </td>
                            </tr>



                            <?php



                   $i++;     }


                   ?>

                                         </tbody>                                         

                                    </table>

                                </div><?php 
                 } 

                 else{
                    ?>
                                  <p>                                     
                 
                                <h6><span>Task Type : <b><?php 
                                echo $task; ?></b></span>&nbsp;
                                <span>Date : <b><?php 
                                 echo $DATE; ?></b></span>&nbsp;
                                <span>Executive : <b><?php 


                                echo $Sales_executive; ?></b></span>
                                <br>
                                <span>Task is : COMPLETED</span>
                                </h6>
                                </p>
                                 <div class="table-responsive">
                               
                                    <table class="table table-striped" id='pr_id' style="width:100%;" border='2'>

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
                                         <tbody>   <?php

                                 
              

                     $mng_query= mysqli_query($con,"SELECT x.*,y.fullname as `Sales_executive`, z.firm as `retailer_firm` FROM rtl_add_activity_task x, mstr_emp y, rtl_add_retailer z where x.sales_executive_id= y.id and x.client_retailer= z.id and x.task_type= '$task'  and x.task_cmpltd_dt='$DATE' and task_status='1'  and x.sales_executive_id='$Sales_executive'");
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
                                
                                <td><span  class="btn btn-info" style="font-weight: bold;"> COMPLETED </span>
                              </td>
                                <td><?php echo $fetch->need_date;?></td>
                                <td><a href="view_for_activity_task.php?id=<?php echo $fetch->id;?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View More</b></a>
                               </td>
                            </tr>



                            <?php



                   $i++;    

                    }

                    ?>


                                         </tbody>                                         

                                    </table>

                                </div>

                    <?php
                 } //else 
             }  //else if 1

     else if($task=='APPOINTMENT' && $DATE !='')  //else if 2
                {

                    if($Sales_executive != ''  )
                    {


                    ?>
                              <p>                                     
                 
                                <h6><span>Task Type : <b><?php 
                                echo $task; ?></b></span>&nbsp;
                                <span>Date : <b><?php 
                                 echo $DATE; ?></b></span>&nbsp;
                                <span>Executive : <b><?php 


                                echo $Sales_executive; ?></b></span>
                                <br>
                                <span>Task is : COMPLETED</span>
                                </h6>
                                </p>
                    <div class="table-responsive">
                                    <table class="table table-striped" id='pr_id' style="width:100%;" border='2'>

                                        <thead> 

                                            <tr style="background-color:#a2fc8b;"> 

                                               <th>Sl.No.</th>
                                               <th>Sales Executive</th>
                                                <th>Title</th>
                                                <th>Client/Retailer</th>
                                            
                                                <th>Outcome</th>
                                                
                                                <th>Full Day (yes/no)</th>
                                                <th>From Date</th>
                                                <th>From Time</th>
                                                <th>To Date</th>
                                                <th>To Time</th>
                                                <th>Where</th>
                                                  <th>Appointment Status</th>
                                                <th>Operation</th>

                                                

                                            </tr> 

                                        </thead>
                                         <tbody> 
                    <?php

                     $mng_query1= mysqli_query($con,"SELECT x.*,y.fullname as `Sales_executive`, z.firm as `retailer_firm` FROM rtl_add_appointment x, mstr_emp y, rtl_add_retailer z where x.sales_executive_id= y.id and x.client= z.id and x.appointment='$task' and  x.sales_executive_id='$Sales_executive'  and x.appoint_cmpltd_dt BETWEEN x.from_date and x.to_date  and x.appointment_status='1'");
                             $i=1;

                    while($fetch1=mysqli_fetch_object($mng_query1))

                        {
                            ?>
                            <tr>
                                <td><?php echo $i;?></td>
                                <td><?php echo $fetch1->Sales_executive; ?></td>
                                <td><?php echo $fetch1->title?></td>
                                <td><?php echo $fetch1->retailer_firm;?></td>
                                <td><?php echo $fetch1->outcome;?></td>
                                
                                <td><?php echo $fetch1->f_day;?></td>
                                <td><?php echo $fetch1->from_date;?></td>
                                <td><?php echo $fetch1->need_time;?></td>
                                <td><?php echo $fetch1->to_date;?></td>
                                <td><?php echo $fetch1->need_time1;?></td> 
                                <td><?php echo $fetch1->wher_e;?></td>
                                <td><span  class="btn btn-info" style="font-weight: bold;"> COMPLETED </span>
                              </td>
                                <td><a href="view_for_appointment.php?id=<?php echo $fetch1->id;?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View More</b></a>
                               </td>
                            </tr>



                            <?php



                   $i++;     }

                  ?>



                                         </tbody>                                         

                                    </table>

                                </div><?php


                  } //if


                   else

                   {


                    ?>
                                  <p>                                     
                 
                                <h6><span>Task Type : <b><?php 
                                echo $task; ?></b></span>&nbsp;
                                <span>Date : <b><?php 
                                 echo $DATE; ?></b></span>&nbsp;
                                <span>Executive : <b><?php 


                                echo $Sales_executive; ?></b></span>
                                <br>
                                <span>Task is : COMPLETED</span>
                                </h6>
                                </p>
                    <div class="table-responsive">
                                    <table class="table table-striped" id='pr_id' style="width:100%;" border='2'>

                                        <thead> 

                                            <tr style="background-color:#a2fc8b;"> 

                                               <th>Sl.No.</th>
                                               <th>Sales Executive</th>
                                                <th>Title</th>
                                                <th>Client/Retailer</th>
                                            
                                                <th>Outcome</th>
                                                
                                                <th>Full Day (yes/no)</th>
                                                <th>From Date</th>
                                                <th>From Time</th>
                                                <th>To Date</th>
                                                <th>To Time</th>
                                                <th>Where</th>
                                                  <th>Appointment Status</th>
                                                <th>Operation</th>

                                                

                                            </tr> 

                                        </thead>
                                         <tbody> 
                    <?php

                     $mng_query1= mysqli_query($con,"SELECT x.*,y.fullname as `Sales_executive`, z.firm as `retailer_firm` FROM rtl_add_appointment x, mstr_emp y, rtl_add_retailer z where x.sales_executive_id= y.id and x.client= z.id and x.appointment='$task'  and x.appoint_cmpltd_dt BETWEEN x.from_date AND x.to_date  and x.appointment_status='1'");
                             $i=1;

                    while($fetch1=mysqli_fetch_object($mng_query1))

                        {
                            ?>
                            <tr>
                                <td><?php echo $i;?></td>
                                <td><?php echo $fetch1->Sales_executive; ?></td>
                                <td><?php echo $fetch1->title?></td>
                                <td><?php echo $fetch1->retailer_firm;?></td>
                                <td><?php echo $fetch1->outcome;?></td>
                                
                                <td><?php echo $fetch1->f_day;?></td>
                                <td><?php echo $fetch1->from_date;?></td>
                                <td><?php echo $fetch1->need_time;?></td>
                                <td><?php echo $fetch1->to_date;?></td>
                                <td><?php echo $fetch1->need_time1;?></td> 
                                <td><?php echo $fetch1->wher_e;?></td>
                                <td><span  class="btn btn-info" style="font-weight: bold;"> COMPLETED </span>
                              </td>
                                <td><a href="view_for_appointment.php?id=<?php echo $fetch1->id;?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View More</b></a>
                               </td>
                            </tr>



                            <?php



                   $i++;     }

                  ?>



                                         </tbody>                                         

                                    </table>

                                </div><?php


                   }//else
                    }// else if 3?>



                 
    


