<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
$arr_admin = array("1","2","219","215","216","83","68","174","197","190","6","287","554","272","320","544","315","89","74","615","617","320");
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>CMC Testing Issue Followup : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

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
         <!-- Data tables-->
          <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
        <!-- // -->
        
        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
        <script src="../../js/bootstrap.min.js"></script>
        
        <link rel="shortcut icon" href="../../images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
 <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
<!-- <script>
  $(document).ready(function () {
    $('#maintain_table').DataTable({
      dom: 'lBfrtip',
      //scrollX: true,
      buttons: [
        {extend: 'copy'},
        {extend: 'csv'},
        {extend: 'excel'},
        {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'LEGAL'},
        {extend: 'print',
          customize: function(win) {
            $(win.document.body).addClass('white-bg');
            $(win.document.body).css('font-size', '10px');
            $(win.document.body).find('table')
                .addClass('compact')
                .css('font-size', 'inherit');
            }
        }
      ]
    });
  });
</script> -->
<script type="text/javascript">
  $(document).ready(function () {

    var module = "Maintenance";
    var sub_module = "CMC Testing Issue";
    var module_dtls = "maintenance/cmc_panel/testingissue_followup.php";
    var sessionid = "<?php echo $_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";

    // Function to log user activity
    function allActivity(action) {
      $.ajax({
        url: '<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php',
        method: 'POST',
        data: {
          module: module,
          sub_module: sub_module,
          sts_dtls: action,
          module_dtls: module_dtls,
          ip_address: ip_address,
          sessionid: sessionid
        },
        success: function(response) {
          console.log('All Activity:', response);
        },
        error: function(xhr, status, error) {
          console.error('Error in All Activity AJAX request:', error);
        }
      });
    }

    // Initialize DataTable
    $('#maintain_table').DataTable({
      dom: 'lBfrtip',
      buttons: [
        {
          extend: 'copy',
          action: function(e, dt, button, config) {
            allActivity('Copy Data');
            $.fn.dataTable.ext.buttons.copyHtml5.action.call(this, e, dt, button, config);
          }
        },
        {
          extend: 'csv',
          action: function(e, dt, button, config) {
            allActivity('CSV Data');
            $.fn.dataTable.ext.buttons.csvHtml5.action.call(this, e, dt, button, config);
          }
        },
        {
          extend: 'excel',
          action: function(e, dt, button, config) {
            allActivity('Excel Data');
            $.fn.dataTable.ext.buttons.excelHtml5.action.call(this, e, dt, button, config);
          }
        },
        {
          extend: 'pdfHtml5',
          orientation: 'landscape',
          pageSize: 'LEGAL',
          action: function(e, dt, button, config) {
            allActivity('PDF Data');
            $.fn.dataTable.ext.buttons.pdfHtml5.action.call(this, e, dt, button, config);
          }
        },
        {
          extend: 'print',
          customize: function(win) {
            $(win.document.body).addClass('white-bg');
            $(win.document.body).css('font-size', '10px');
            $(win.document.body).find('table')
              .addClass('compact')
              .css('font-size', 'inherit');
          },
          action: function(e, dt, button, config) {
            allActivity('Print Data');
            $.fn.dataTable.ext.buttons.print.action.call(this, e, dt, button, config);
          }
        }
      ]
    });

  });
</script>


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
                        <h4 class="page-header">CMC Testing Issue</h4>
                         <span><button onClick='javascript:location.href="testing_scedule.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right; margin-bottom: 20px;">Back to List</button>
                </span>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
            
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
                
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                                     <div class="panel-heading" style="height: 40px;">
                                
                                    
                                        <span>
                             <span>
                                    <button onClick='javascript:location.href="testingissue_followup.php"' class="btn btn-default btn-md active" style="font-weight: bold;">Pending</button>
                                     </span>
                                     <span>
                                    <button onClick='javascript:location.href="testingissue_completed.php"' class="btn btn-success btn-xs" style="font-weight: bold;">Closed</button>
                                     </span>
                                   
                            </div> 
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="maintain_table">
                                        <thead> 
                                            <tr> 
                                                <th>SlNO</th>
                                                <th>Project</th>
                                                <th>SubProject</th>
                                                <th>Distict</th>
                                                <th>Block</th>
                                                <th>Grampanchayat</th>
                                                <th>Village</th>
                                                <th>Habitat</th>
                                                <th>Unit</th>
                                                <th>Issue Unit</th>
                                                <th>Assignee</th>
                                                <th>Assigned Date</th>
                                                <th>Period Completed</th>
                                                <th>Testing Done</th>
                                                
                                                <th>Follow Up</th>
                                                <!-- <th>View</th> -->
                                                
                                                
                                            </tr> 
                                        </thead> 
                                        <tbody>

<?php
              $i = 1;
                 
               
                $result = mysqli_query($con,"SELECT x.*,y.*,y.id as yid FROM main_test x,main_issue y WHERE x.unique_id = y.unique_id AND y.status='1'");
               
     
    
     
    while($fetch=mysqli_fetch_object($result))
        {
?>
                                   
                    <tr>  
                <td><?php echo $i; ?></td>
   <td><?php $prj_name = mysqli_query($con,"SELECT pname FROM `prj_project` WHERE id = '$fetch->project_id' AND status='1'");
                             $f_prj_name = mysqli_fetch_object($prj_name);
                             echo $f_prj_name->pname;?></td>
   <td><?php  $sub_prj_name = mysqli_query($con,"SELECT spname FROM `prj_subproject` WHERE id = '$fetch->subp_id' AND status='1'");
                             $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                             echo $f_subprj_name->spname;?></td>
                             <?php
                             $data_detail = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,z.*,z.id as zid FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '$fetch->project_id' AND y.sp_name = '$fetch->subp_id' ORDER BY z.`id`");
                             if(mysqli_num_rows($data_detail)>0)
                             {
                              $fetch_data = mysqli_fetch_object($data_detail);
                             }
                             else{
                               $alt_detail = mysqli_query($con,"SELECT * FROM `main_prj_add` WHERE `project_id` = '$fetch->project_id' AND `subprj_id` = '$fetch->subp_id' AND `status`='1'");
                               //echo"SELECT * FROM `main_prj_add` WHERE `project_id` = '$fetch->project_id' AND `subprj_id` = '$fetch->subp_id' AND `status`='1'";
                               if(mysqli_num_rows($alt_detail)>0)
                               {
                                $fetch_data = mysqli_fetch_object($alt_detail);
                               }
                             }
                             ?>
   <td><?php 
   $dist_name = mysqli_query($con,"SELECT distname FROM `prj_district` WHERE id = '".$fetch_data->did."' AND status='1'");
    $f_dist_name = mysqli_fetch_object($dist_name);
    echo $f_dist_name->distname;
   ?></td>
   <td><?php 
  $block_name = mysqli_query($con,"SELECT blockname FROM `prj_block` WHERE id = '".$fetch_data->bid."' AND status='1'");
  $f_block_name = mysqli_fetch_object($block_name);
    echo $f_block_name->blockname;
   ?></td>
   <td><?php
 
  $gname = mysqli_query($con,"SELECT gpname FROM `prj_gpanchayat` WHERE id = '".$fetch_data->gid."'AND status='1'");
  $f_gp_name = mysqli_fetch_object($gname);
  echo $f_gp_name->gpname;
  ?></td>
   <td> <?php
 
  $vname = mysqli_query($con,"SELECT villagename FROM `prj_village` WHERE id = '".$fetch_data->vid."'AND status='1'");
  $f_v_name = mysqli_fetch_object($vname);
  echo $f_v_name->villagename;
  ?></td>
 
   <td><?php echo $fetch->habitat; ?></td>
                    <td><?php echo $fetch_data->qty; ?></td>   
                    <td><?php 
                    $unit_no = mysqli_query($con,"SELECT unit_no as zunit_no FROM `main_test_report` WHERE unique_id = '$fetch->unique_id' AND `scedule_date`='$fetch->scedule_date'");
                  $fetch_unit = mysqli_fetch_object($unit_no);
                    
                    echo $fetch_unit->zunit_no;
                  
                     ?></td>
                    <td>
                      <?php
                      $person_id = mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE `id`='$fetch->assign_person' AND `status`='1'");
if(mysqli_num_rows($person_id)>0)
{
  $person_name = mysqli_fetch_object($person_id);
  echo $person_name->fullname;
}
?>
                    </td>
                    <td><?php echo $assign_dt = $fetch->initial_month;?></td>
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
                                 else{
                                  
                                  $duration = 0;
                                 }
                                  }
                                  else{
                                    
                                  $duration = 0;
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
                          
                           $last_dt = '0000-00-00';
                            $last_date = '0000-00-00';
                        }
                        if($last_date != '0000-00-00')
                        {
                         
                          $date = new DateTime($last_date);
                            $date->modify('+'.$duration.'Year');
                            $last_dur = $date->format('Y-m-d');
                           $weekdate = $fetch->initial_month;
                           $today_date = date('Y-m-d');
                         if($today_date > $last_dur)
                         {
                          $query_update = mysqli_query($con,"UPDATE  main_test SET `validity_status` = '0' WHERE `assign_person`='$fetch_prj->assign_person' AND `project_id`='$fetch->project_id' AND `subp_id` = '$fetch->subp_id' AND `habitat` ='$fetch->habitat' AND `status` = '1'");
                                                  }
                                                  else{
                                                    $query_update = mysqli_query($con,"UPDATE  main_test SET `validity_status` = '1' WHERE `assign_person`='$fetch->assign_person' AND `project_id`='$fetch->project_id' AND `subp_id` = '$fetch->subp_id' AND `habitat` ='$fetch->habitat' AND `status` = '1'");
                                                  }
                          }
                          else{
                             $last_dur = '0000-00-00';
                             $weekdate = $fetch->initial_month;
                            $query_update = mysqli_query($con,"UPDATE  main_test SET `validity_status` = '0' WHERE `assign_person`='$fetch->assign_person' AND `project_id`='$fetch->project_id' AND `subp_id` = '$fetch->subp_id' AND `habitat` ='$fetch->habitat' AND `status` = '1'");


                          }

                          $arr_date = array();
                           ?>
                        
                            
   <?php 

   while ($weekdate <= $last_dur) {

   if( $fetch->mode == 'Daily')
    {
 
      $weekdays= new DateTime($weekdate);
      $weekdays->modify('+1day');
     $next_day = $weekdays->format('Y-m-d');
     $arr_date[]=$next_day;
 $weekdate = $next_day;
    }
    else if($fetch->mode == 'Weekly')
    {
      
      $weekdays= new DateTime($weekdate);
      $weekdays->modify('+7day');
       $next_day = $weekdays->format('Y-m-d');
       $arr_date[]=$next_day;
       $weekdate = $next_day;

    }
    else if($fetch->mode == 'Monthly')
    {
$weekdays= new DateTime($weekdate);
      $weekdays->modify('+1month');
       $next_day = $weekdays->format('Y-m-d');
       $arr_date[]=$next_day;
      $weekdate = $next_day;
    }
    else if($fetch->mode == 'Quaterly')
    {
      $weekdays= new DateTime($weekdate);
      $weekdays->modify('+3month');
       $next_day = $weekdays->format('Y-m-d');
       $arr_date[]=$next_day;
       $weekdate = $next_day;
    }
    else if($fetch->mode == 'Half Yearly')
    {
      $weekdays= new DateTime($weekdate);
      $weekdays->modify('+6month');
       $next_day = $weekdays->format('Y-m-d');
       $arr_date[]=$next_day;
       $weekdate = $next_day;
    }
    else if($fetch->mode == 'Yearly')
    {
      $weekdays= new DateTime($weekdate);
      $weekdays->modify('+12month');
       $next_day = $weekdays->format('Y-m-d');
       $arr_date[]=$next_day;
       $weekdate = $next_day;
    }
    else{
     
      $weekdate = 0;
    }
   
}
//print_r($arr_date);
$today_date =date('Y-m-d');
$time_comp = array();
$next_day = array();
if(!empty($arr_date))
{
foreach($arr_date as $date)
{
  // echo $date;
  // echo $today_date;
  if($date < $today_date)
  {
    $time_comp[] = $date;

  }
  else{
    $next_day[] = $date;
  }
  
}
if(!empty($next_day))
{
$scedule_date = array_values($next_day)[0];
}
else if(!empty($time_comp))
{
$last_date = array_values($time_comp)[0];
}
}
else{
  
  $scedule_date = 0;
  $last_date = '0000-00-00';
}
$last = end($time_comp);

?>
                    <td>
                      <?php
                      echo count($time_comp);
                      ?>
                    </td>
                    <?php
                      $data = mysqli_query($con,"SELECT count(*) as `num` FROM `main_test_report` WHERE `unique_id` = '$fetch->unique_id' AND `status`='1' GROUP BY `scedule_date`");
                      $fetch_count = mysqli_fetch_object($data);

                    ?>

              
                      
                    <td><?php echo $comp = $fetch_count->num; ?></td>
                     <?php
                        if (!in_array($_SESSION['ERP_SESS_ID'], $arr_admin)) {  
                          ?>
                    
                    <td>    <a href="testissue_followuo.php?unique=<?php echo $fetch->unique_id;?>&id=<?php echo $fetch->yid;?>&issue_date=<?php echo $fetch->issue_date;?>&unit=<?php echo $fetch_unit->zunit_no;?>&follow=<?php echo "1";?>&issue=<?php echo $fetch->issue;?>&p_id=<?php echo $fetch->project_id;?>&sp_id=<?php echo $fetch->subp_id;?>&assignee=<?php echo $fetch->assign_person;?>&habitat=<?php echo $fetch->habitat;?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>FOLLOW UP</b></a></td>
                    <?php
                  }
                  else
                  {
                    ?>
                    <td><a href="testissue_followuo.php?unique=<?php echo $fetch->unique_id;?>&id=<?php echo $fetch->yid;?>&issue_date=<?php echo $fetch->issue_date;?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>VIEW</b></a></td>
                    <?php
                  }
                  ?>
                   <!--  <td><a href="testissue_followuo.php?unique=<?php echo $fetch->unique_id;?>&issue_date=<?php echo $fetch->issue_date;?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>VIEW</b></a></td> -->
              
                    
                    </tr>
<?php $i++; }


 ?>


                      </tbody>
                                    </table>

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
