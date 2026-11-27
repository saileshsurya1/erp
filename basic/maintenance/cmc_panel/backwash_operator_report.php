<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>




<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title> CMC backwash operator report : Suryam Group</title>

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

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
        
         <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
        
        <link rel="shortcut icon" href="../../images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->


<!-- DATETIMEPICKER CDNs -->

        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>


       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

     

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <!-- DATETIMEPICKER CDNs -->
        <script>
$(document).ready(function() { 
  startclock ();
})
</script>
<script type="text/javascript">
                                $(document).ready(function () {
                                $('#byear').datetimepicker({

                                    format:'YYYY',
                                    
                                    
                                    widgetPositioning:{
                                      horizontal: 'auto',
                                      vertical: 'bottom'
                                     
                                  }
                                   
                                  });
                                });
                                </script>
                               <script>
  function sum()
 {
  var selyear = document.getElementById('byear').value;

 if(selyear != '')
      {
         $.ajax({
                  url:"get_week.php",
                  data:{s_id:selyear},
                  type:'POST',
                  success:function(data) {

                  var sd = $.trim(data);
                 
                  $("#weekload").html(sd);
                  
                 
      
       }

                });
       }

}
</script>



<!--   --><!-- <script type="text/javascript">
  $(document).ready(function(){
    $("#sweek").change(function(){
      // alert("hyyy");
      var year = $("#byear").val();
      alert(year);
      // var week = $("#sweek").val();
      // alert(week);
      // $('hyear').val(year);
      // $('hweek').val(week);
     
      
      // console.log(project);
    
    });

  });
</script> -->
                               



    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
               <?php require_once('../../header.php'); // include Header Portion ?>
               
               <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
                <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Backwash Operator Report(Weekly)</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                
                <!-- Body Starts Here --> 
                            <!-- <span style="float:right;"> --> 
                                               
                                                       
                           <!--  </span> -->
                    
                    <div class="row">
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading" style="height:40px;">

                             <span>
                                 <button type="button"onClick='javascript:location.href="backwash_report_daily.php"' class="btn btn-success" style="font-weight: bold;">Daily</button>
                                 <button type="button"onClick='javascript:location.href="backwash_operator_report.php"' class="btn btn-default btn-md active" style="font-weight: bold;">Weekly</button>
                                  <button type="button" onClick='javascript:location.href="backwash_report_monthly.php"' class="btn btn-success btn-xs" style="font-weight: bold;">Monthly</button>
                                  <button type="button"onClick='javascript:location.href="backwash_report_quaterly.php"' class="btn btn-success btn-xs" style="font-weight: bold;">Quaterly</button>
                                  <button type="button"onClick='javascript:location.href="backwash_report_halfyearly.php"' class="btn btn-success btn-xs" style="font-weight: bold;">HalfYearly</button>
                                  <button type="button"onClick='javascript:location.href="backwash_report_yearly.php"' class="btn btn-success btn-xs" style="font-weight: bold;">Yearly</button>
                                </span>
                                           <span style="float:right;">
                                <form name='search' method='get'>
                                    <input type='text' name='spname' placeholder='Search Operator-Name' autocomplete='off' style="width:105px;" >
                                    <input type='submit' value='Search' class="btn btn-success btn-xs">
                                </form>
                                </span>
                            <?php if(isset($_GET['spname']))    { // Show Only if Search Action Performed ?>
                                <span style="float:right; padding-right:10px;">
                                <button onClick='javascript:location.href="backwash_operator_report.php"' class="btn btn-primary btn-xs">Refresh</button>
                                </span>
                            <?php } ?>
                            </div>
                           
                            <!-- /.panel-heading -->
                            <div class="panel-body">

                                <div class="row"> 
                       <form name='search' method='POST'>  
                                    <div class="col-lg-3">  
                                        <div class="form-group"> 

                    <label for="byear">Year</label>

                  <input type="text" name="byear" id="byear" class="form-control" onblur="sum()" autocomplete="off" >
                  
                            </div>
                                     </div>
                                      <div class="col-lg-3">  
                                          <div class="form-group" id="weekload" > 

                    <label for="weekload">Week</label>
                    <input type="text" name="bweek" id="bweek" class="form-control"  >
                     
                
              

                  
                            </div>
                                     </div>
                                     
                                           <!-- <div class="col-lg-3">  
                                                <div class="form-group"> 
                                                    <input type='submit' name="submitdt" id="submitdt" value='Search' class="btn btn-success btn-xs">
                                                </div>
                                            </div>
                                        -->
                                        
                                           <!--  -->
                                  </form>
                                </div>
                                <div class="table-responsive" id="vn2">
                                    <table class="table table-striped">
                                        <thead> 
                                            <tr> 
                                              <th>Slno</th>
                <th>Operator</th>
                <th>Assign Sites</th>
                <th>Total Units</th>
                <th>Comp  Units</th>
               
                <th>Pending Units</th>
                <th>Operations</th>
                                            </tr> 
                                        </thead> 
                                        <tbody>



<?php
// Pagination
    
    $query = mysqli_query($con, "SELECT COUNT(id) as `num` from  `main_backwash` WHERE `status`= '1'");
    $total_pages = mysqli_fetch_array($query);
    $total_pages = $total_pages['num'];
    
    $limit = 15;                                 // How many items to show per page
    
    
    if(isset($_GET['page'])) { 
        $page = $_GET['page'];
    } else {
        $page = 0;
    }
    
    if($page) 
        $start = ($page - 1) * $limit;          // First item to display on this page
    else
        $start = 0;                             // If no page var is given, set start to 
   
   
    /* Setup page vars for display. */
    if ($page == 0) $page = 1;                  // If no page var is given, default to 1.
    $prev = $page - 1;                          // Previous page is page - 1
    
    $first_number = $prev+1;                    // Mid Portion 
    $showing_limit = $first_number+2;           // Pagination
    
    $next = $showing_limit + 1;                 // Next page is page + 1
    
    $lastpage = ceil($total_pages/$limit);      // Lastpage is = total pages / items per page, rounded up.
    $last_number = $lastpage-2;

    $pagination = "";

    if($lastpage > 1)
    {   
        $pagination .= "<div class=\"pagination\">";
       
        // Previous button
        if ($page > 1) 
         {
            $pagination.= "<a href=\"?page=1\"testj\" id=\"testj\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
            $pagination.= "<a href=\"?page=$prev\"testj\" id=\"testj\">« Previous</a> &nbsp;&nbsp;&nbsp;";
         }
        else
         {
            $pagination.= "<span class=\"disabled\">|« First</span> &nbsp;&nbsp;&nbsp;"; 
            $pagination.= "<span class=\"disabled\">« Previous</span> &nbsp;&nbsp;&nbsp;"; 

         }
        
        
        if ($page > $last_number)
             {
                  for($i = $last_number; $i <= $last_number+2; $i++)
             
                {
                  $pagination .= '<a href="?page='.$i.'"class="testj" id="testj">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                }
             }
        
        else
          {
                 for($i = $first_number; $i <= $showing_limit; $i++)
             
                {
                 $pagination .= '<a href="?page='.$i.'"class="testj" id="testj">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                }
          }
        
        // Next button
        if ($page < $last_number)
            {
            $pagination.= "<a href=\"?page=$next\"testj\" id=\"testj\">Next »</a> &nbsp;&nbsp;&nbsp;";
            $pagination.= "<a href=\"?page=$lastpage\"testj\" id=\"testj\">Last »|</a>";
            }
        else
            {
            $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";
            $pagination.= "<span class=\"disabled\">Last »|</span>";
            }
        
      
       $pagination.= "</div>\n";       
    }
               
                
                 if(isset($_GET['spname'])) // For Search
                    {
               
               
                  
                
                    $spname = mysqli_real_escape_string($con,$_GET['spname']);
                $result = mysqli_query($con,"SELECT x.* FROM main_backwash x,mstr_emp y WHERE x.status = 1 AND x.mode = 'Weekly'  AND x.assign_person = y.id AND y.fullname LIKE '%$spname%'  GROUP BY `assign_person` ORDER BY id"); 
               
                }
                    else // For Normal
                    {
                $result = mysqli_query($con,"SELECT * FROM `main_backwash` WHERE `status`= '1' AND `mode` = 'Weekly' GROUP BY `assign_person` ORDER BY id limit $start,$limit"); 
     
               
                }

        $total_results = mysqli_num_rows($result);
        if($total_results == 0) // Set For Record Not Found 
        {
            $Error_message="NO RECORDS FOUND.";
        }
     
$i=$start; 
    while($fetch=mysqli_fetch_object($result))
        {
?>
                              
                                               <tr>
<td><?php echo $i; ?></td>
<td><?php
$person_id = mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE `id`='$fetch->assign_person' AND `status`='1'");
if(mysqli_num_rows($person_id)>0)
{
  $person_name = mysqli_fetch_object($person_id);
  echo $person_name->fullname;
}
    ?></td>
    <?php
      $mode = mysqli_query($con,"SELECT main_time FROM `prj_valuation` WHERE `project_id`='$fetch->project_id' AND `subprj_id` = '$fetch->subp_id'");

                                if(mysqli_num_rows($mode)>0)
                                {
                                  $fetch_mode = mysqli_fetch_object($mode);
                                     if($fetch_mode->main_time != '')
                                  {
                                   $duration = $fetch_mode->main_time;
                                 }
                                 else{
                                  $duration = 0;
                                 }

                                }
                                else{
                                  
                                $mode_alt = mysqli_query($con,"SELECT cmc_per FROM main_valuation_add WHERE `project_id`='$fetch->project_id' AND `subproject_id` = '$fetch->subp_id' AND status = '1'");
                                  if(mysqli_num_rows($mode_alt)>0)
                                  {
                                    
                                    $fetch_mode = mysqli_fetch_object($mode_alt);
                                     if($fetch_mode->cmc_per != '')
                                  {
                                    
                                  $duration = $fetch_mode->cmc_per;
                                 }
                               } 
                                 else{
                                  $duration = '0';
                                 }
                                
                                  


                                }
                                  $last = mysqli_query($con,"SELECT x.*,y.* FROM main_prj x,main_prj_details y WHERE x.id = y.p_id AND x.project = '$fetch->project_id' AND x.sub_project = '$fetch->subp_id' AND y.habitat = '$fetch->habitat' AND x.status = '1'ORDER BY y.id DESC LIMIT 1");
                            if(mysqli_num_rows($last) > 0)
                            {      
                                               
                            $fetch_last = mysqli_fetch_object($last);
                            $last_date = $fetch_last->date ;
                            $last_dt = $fetch_last->date;
                            
                        }
                        else{
                           $last_1 = mysqli_query($con,"SELECT * FROM `main_prj_add` WHERE `project_id` ='$fetch->project_id' AND `subprj_id`='$fetch->subp_id' AND `habitatname`='$fetch->habitat'");
                          if(mysqli_num_rows($last_1)>0)
                          {
                            $fetch_last = mysqli_fetch_object($last_1);
                            $last_date = $fetch_last->start_date ;
                            $last_dt = $fetch_last->start_date;
                           
                          }
                          else{

                           
                           $last_dt = 0;
                             $last_date = '0000-00-00';
                           }
                        }
                        if($last_date != '0000-00-00')
                        {
                       //new DateTime($last_date)

                          $date = new DateTime($last_date);
                            $date->modify('+'.$duration.'Year');
                            $last_dur = $date->format('Y-m-d');
                              $date = date('Y-m-d');
                             if($date > $last_dur)
                             {
                              $query_update = mysqli_query($con,"UPDATE  main_backwash SET `prj_status` = '0' WHERE `assign_person`='$fetch->assign_person' AND `project_id`='$fetch->project_id' AND `subp_id` = '$fetch->subp_id' AND `habitat` ='$fetch->habitat' AND `status` = '1'");
                            }
                            else{
                              $query_update = mysqli_query($con,"UPDATE  main_backwash SET `prj_status` = '1' WHERE `assign_person`='$fetch->assign_person' AND `project_id`='$fetch->project_id' AND `subp_id` = '$fetch->subp_id' AND `habitat` ='$fetch->habitat' AND `status` = '1'");

                            }
                          }
                            else
                            {

                             
                              $query_update = mysqli_query($con,"UPDATE  main_backwash SET `prj_status` = '0' WHERE `assign_person`='$fetch->assign_person' AND `project_id`='$fetch->project_id' AND `subp_id` = '$fetch->subp_id' AND `habitat` ='$fetch->habitat' AND `status` = '1'");

                              }
                                
                                ?>
                            
                        

    <td>
      <?php
      //$date = date('Y-m-d');
     
      $assign_site = mysqli_query($con,"SELECT COUNT(id) as `num` FROM main_backwash  WHERE `assign_person`='$fetch->assign_person' AND prj_status = '1' AND `status`='1' AND `mode`='Weekly'");
      $fetch_total = mysqli_fetch_object($assign_site);
      echo $total = $fetch_total->num;
  
      ?>
    </td>
    <td>

    <?php
    $arr = array();
    $all_unit = mysqli_query($con,"SELECT * FROM `main_backwash` WHERE `status`= '1'AND `assign_person` = '$fetch->assign_person' AND `mode` = 'Weekly' AND `prj_status` = '1' AND `status`='1'");
    $arr = array();
      while($fetch_unit_total = mysqli_fetch_object($all_unit))
      {
    $unit_val = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,z.*,z.id as zid,z.qty as zqty FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '$fetch_unit_total->project_id' AND y.sp_name = '$fetch_unit_total->subp_id' AND z.habitatname = '$fetch_unit_total->habitat'");

    
    $unit_total = mysqli_fetch_object($unit_val);
      if(mysqli_num_rows($unit_val)>0)
      {
        
        $arr[]=$unit_total->zqty;
      }
      else{
         $unit_val1 = mysqli_query($con,"SELECT * FROM `main_prj_add` WHERE `project_id` ='$fetch_unit_total->project_id' AND `subprj_id`='$fetch_unit_total->subp_id' AND `habitatname`='$fetch_unit_total->habitat'");
         if(mysqli_num_rows($unit_val1)>0)
         {
           $unit_total1 = mysqli_fetch_object($unit_val1);
           $arr[] = $unit_total1->qty;
         }
       }

    }
  
       echo $qty_total = array_sum($arr);
    
       //unset($arr); 
    ?>
  </td>
    <td>
      <?php
     $arr_comp = array(); 
   $comp_total = mysqli_query($con,"SELECT * FROM `main_backwash` WHERE `status`= '1'AND `assign_person` = '$fetch->assign_person' AND `mode` = 'Weekly' AND prj_status = '1' AND `status`='1'");
      while($fetch_unit = mysqli_fetch_object($comp_total))
      {
        
  
          $comp_unit = mysqli_query($con,"SELECT SUM(`comp_unit`) AS complete_unit FROM  main_backwash_update WHERE `unique_id` ='$fetch_unit->unique_id'   AND status='1' GROUP BY `scedule_date`");
      if(mysqli_num_rows($comp_unit)>0)
      {
      $fetch_comp = mysqli_fetch_object($comp_unit);
      $arr_comp[]= $fetch_comp->complete_unit;
    }
        }
      
      echo $qty_comp = array_sum($arr_comp);
    
      ?>
    </td>
    <td><?php echo $qty_total-$qty_comp ;?></td>
    <td><a href="operator_report_details.php?p_id=<?php echo $fetch->project_id; ?>&sub_id=<?php echo $fetch->subp_id;?>&habitat=<?php echo $fetch->habitat; ?>&updator=<?php echo $fetch->assign_person;?>&mode=<?php echo $fetch->mode;?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>Details</b></a></td>
</tr>
<?php $i++;unset($arr_comp); unset($arr); } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='11'> $Error_message </td></tr>";
    }
?>
                                        </tbody>
                                    </table>
<?php 
//Displaying Pagination. 
 if(!isset($_GET['spname']))
    {
   echo $pagination;
    } 
?>
                                </div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>                          
                 <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->
              </div>
            
              </form>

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
