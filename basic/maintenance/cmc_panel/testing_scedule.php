<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
$arr_admin = array("1","2","219","215","216","83","68","174","197","190","6","287","272","330","544","315","89","74","615","617","320");
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>CMC Testing : Suryam Group</title>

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
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <!-- // -->
        
        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
        <script src="../../js/bootstrap.min.js"></script>
        
        <link rel="shortcut icon" href="../../images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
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
    var sub_module = "Testing Schedule";
    var module_dtls = "maintenance/cmc_panel/testing_scedule.php";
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
                        <h4 class="page-header">Testing Schedule</h4>
                        <!--  <span><button onClick='javascript:location.href="cmc_material.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right; margin-bottom: 20px;">Back to List</button> -->
                </span>
                    </div>
                    <!-- /.col-lg-12 -->
              
            <div class="col-lg-12">
                      <div class="col-lg-3">
                        
                        <label for='Project'><b>Assigned Operator:</b></label>
                        <?php
                        $assign_name = mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE `id`='".$_SESSION['ERP_SESS_ID']."' AND `status` = '1'");
                        if(mysqli_num_rows($assign_name)>0)
                        {
                          $fetch_name=mysqli_fetch_object($assign_name);
                          echo $fetch_name->fullname;
                        }
                      
                        ?>
                      </div>
                    </div> 
                      </div>
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
                
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                                     <div class="panel-heading" style="height: 40px;">
                                
                                    
                                        <span>
                                    <!-- <button onClick='javascript:location.href="addvalue.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD VALUE</button> -->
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
                                                <th>Dist</th>
                                                <th>Block</th>
                                                <th>Gp</th>
                                                <th>Village</th>
                                                <th>Habitat</th>
                                                <th>Unit</th>
                                                <th>Assigned Date</th>
                                                <th>Period Complete</th>
                                                <th>Assigned Date</th>
                                                <th>Raw Water Value</th>
                                                <th>Treated Water Value</th>
                                                <th>Sample Number</th>
                                                <th>Test Status</th>
                                                <th>Assigned</th>
                                                <th>Operations</th>
                                             
                                                
                                                
                                            </tr> 
                                        </thead> 
                                        <tbody>
                                          <?php
     if (in_array($_SESSION['ERP_SESS_ID'], $arr_admin)) {
                        
         $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,z.unique_id as zunique,a.*,b.*,c.*,k.* FROM prj_project x,prj_subproject y,main_test z,prj_order a,prj_order_details b,prj_order_add c,main_test_report k WHERE x.id = y.pid AND z.project_id = x.id AND z.subp_id = y.id AND a.unique_id = b.unique_id AND a.unique_id = c.unique_id AND a.project_name = x.id AND z.unique_id = k.unique_id AND b.sp_name = y.id AND c.habitatname = z.habitat AND x.ptype = 'EPC' AND x.status='1' AND z.status = '1'AND y.status='1' ORDER BY x.id ASC");
                                           
                 }
     else{
        $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,z.unique_id as zunique,a.*,b.*,c.*,k.* FROM prj_project x,prj_subproject y,main_test z,prj_order a,prj_order_details b,prj_order_add c,main_test_report k WHERE x.id = y.pid AND z.project_id = x.id AND z.subp_id = y.id AND a.unique_id = b.unique_id AND a.unique_id = c.unique_id AND a.project_name = x.id AND z.unique_id = k.unique_id AND b.sp_name = y.id AND c.habitatname = z.habitat AND x.ptype = 'EPC' AND z.assign_person = '".$_SESSION['ERP_SESS_ID']."' AND x.status='1' AND z.status = '1'AND y.status='1' ORDER BY x.id ASC");
                                         
         }
       $a=1; 
        while($fetch_prj=mysqli_fetch_object($result))
             {
         ?>
    <tr>
   <td><?php echo $a; ?></td>
   <td><?php $prj_name = mysqli_query($con,"SELECT pname FROM `prj_project` WHERE id = '$fetch_prj->xid' AND status='1'");
                             $f_prj_name = mysqli_fetch_object($prj_name);
                             echo $f_prj_name->pname;?></td>
   <td><?php  $sub_prj_name = mysqli_query($con,"SELECT spname FROM `prj_subproject` WHERE id = '$fetch_prj->yid' AND status='1'");
                             $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                             echo $f_subprj_name->spname;?></td>
   <td><?php 
   $dist_name = mysqli_query($con,"SELECT distname FROM `prj_district` WHERE id = '".$fetch_prj->did."' AND status='1'");
    $f_dist_name = mysqli_fetch_object($dist_name);
    echo $f_dist_name->distname;
   ?></td>
   <td><?php 
  $block_name = mysqli_query($con,"SELECT blockname FROM `prj_block` WHERE id = '".$fetch_prj->bid."' AND status='1'");
  $f_block_name = mysqli_fetch_object($block_name);
    echo $f_block_name->blockname;
   ?></td>
   <td><?php
 
  $gname = mysqli_query($con,"SELECT gpname FROM `prj_gpanchayat` WHERE id = '".$fetch_prj->gid."'AND status='1'");
  $f_gp_name = mysqli_fetch_object($gname);
  echo $f_gp_name->gpname;
  ?></td>
   <td> <?php
 
  $vname = mysqli_query($con,"SELECT villagename FROM `prj_village` WHERE id = '".$fetch_prj->vid."'AND status='1'");
  $f_v_name = mysqli_fetch_object($vname);
  echo $f_v_name->villagename;
  ?></td>
 
   <td><?php echo $fetch_prj->habitatname; ?></td>
   <td><?php echo $fetch_prj->qty; ?></td>
   <td><?php echo $assign_dt = $fetch_prj->initial_month; ?></td>
   <?php
       $mode = mysqli_query($con,"SELECT main_time FROM `prj_valuation` WHERE `project_id`='$fetch_prj->xid' AND `subprj_id` = '$fetch_prj->yid'");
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
                                $mode_alt = mysqli_query($con,"SELECT cmc_per FROM main_valuation_add WHERE `project_id`='$fetch_prj->xid' AND `subproject_id` = '$fetch_prj->yid' AND status = '1'");
                               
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
                                  $last = mysqli_query($con,"SELECT x.*,y.* FROM main_prj x,main_prj_details y WHERE x.id = y.p_id AND x.project = '$fetch_prj->xid' AND x.sub_project = '$fetch_prj->yid' AND y.habitat = '$fetch_prj->habitatname' AND x.status = '1'ORDER BY y.id DESC LIMIT 1");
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
                           $weekdate = $fetch_prj->initial_month;
                           $today_date = date('Y-m-d');
                         if($today_date > $last_dur)
                         {
                          $query_update = mysqli_query($con,"UPDATE  main_test SET `validity_status` = '0' WHERE `assign_person`='$fetch_prj->assign_person' AND `project_id`='$fetch_prj->xid' AND `subp_id` = '$fetch_prj->yid' AND `habitat` ='$fetch_prj->habitatname' AND `status` = '1'");
                                                  }
                                                  else{
                        $query_update = mysqli_query($con,"UPDATE  main_test SET `validity_status` = '1' WHERE `assign_person`='$fetch_prj->assign_person' AND `project_id`='$fetch_prj->xid' AND `subp_id` = '$fetch_prj->yid' AND `habitat` ='$fetch_prj->habitatname' AND `status` = '1'");
                                                  }
                          }
                          else{
                             $last_dur = '0000-00-00';
                             $weekdate = $fetch_prj->initial_month;
                            $query_update = mysqli_query($con,"UPDATE  main_test SET `validity_status` = '0' WHERE `assign_person`='$fetch_prj->assign_person' AND `project_id`='$fetch_prj->xid' AND `subp_id` = '$fetch_prj->yid' AND `habitat` ='$fetch_prj->habitatname' AND `status` = '1'");


                          }

                          $arr_date = array();
                           ?>
                        
                            
   <?php 

   while ($weekdate <= $last_dur) {

   if( $fetch_prj->mode == 'Daily')
    {
 
      $weekdays= new DateTime($weekdate);
      $weekdays->modify('+1day');
     $next_day = $weekdays->format('Y-m-d');
     $arr_date[]=$next_day;
 $weekdate = $next_day;
    }
    else if($fetch_prj->mode == 'Weekly')
    {
      
      $weekdays= new DateTime($weekdate);
      $weekdays->modify('+7day');
       $next_day = $weekdays->format('Y-m-d');
       $arr_date[]=$next_day;
       $weekdate = $next_day;   

    }
    else if($fetch_prj->mode == 'Monthly')
    {
$weekdays= new DateTime($weekdate);
      $weekdays->modify('+1month');
       $next_day = $weekdays->format('Y-m-d');
       $arr_date[]=$next_day;
      $weekdate = $next_day;
    }
    else if($fetch_prj->mode == 'Quaterly')
    {
      $weekdays= new DateTime($weekdate);
      $weekdays->modify('+3month');
       $next_day = $weekdays->format('Y-m-d');
       $arr_date[]=$next_day;
       $weekdate = $next_day;
    }
    else if($fetch_prj->mode == 'Half Yearly')
    {
      $weekdays= new DateTime($weekdate);
      $weekdays->modify('+6month');
       $next_day = $weekdays->format('Y-m-d');
       $arr_date[]=$next_day;
       $weekdate = $next_day;
    }
    else if($fetch_prj->mode == 'Yearly')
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
  if($date <= $today_date)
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

?><td><?php  if($last_date != '0000-00-00')
                        {
         echo count($time_comp);} ?>
</td>
  
  
   <td> <?php
    if($last_date != '0000-00-00')
                        { 
   if( $scedule_date != 0)
   {
   echo $scedule = $scedule_date ;
 }
 
}
   ?></td>
    <td><?php echo $fetch_prj->raw_water_value; ?></td>
   <td><?php echo $fetch_prj->treated_water_value; ?></td>
   <td><?php echo $sample_no = $fetch_prj->sample_no; ?></td>
   <!-- <th>Raw Water Value</th>
                                                <th>Treated Water Value</th>
                                                <th>Sample Number</th> -->
   <td>
    <?php
     if($last_date != '0000-00-00')
                        {
  $test_status = mysqli_query($con,"SELECT `testing_status` FROM `main_test_report` WHERE `scedule_date`<='$scedule' AND `status`='1' AND `unique_id` = '$fetch_prj->zunique' ORDER BY id ");



  if(mysqli_num_rows($test_status)>0)
  {
    while($fetch_status = mysqli_fetch_object($test_status))
    {
     $status_date[]=$fetch_status->testing_status;
     
  }

  if (in_array("Issue", $status_date))
    {
      echo "<p style='color:red'>Issue</p>";
    }
    else{
echo "OK";
    }
    unset($status_date);
  }
//   else{
//      $test_status = mysqli_query($con,"SELECT `testing_status` FROM `main_test_report` WHERE `scedule_date`='$last_date' AND `status`='1' ORDER BY id DESC LIMIT 1");
// if(mysqli_num_rows($test_status)>0)
//   {
//     $fetch_status = mysqli_fetch_object($test_status);
//     echo $fetch_status->testing_status;
//   }
 
//   }
}
   ?>
   </td>
 
   <td><?php
    if($last_date != '0000-00-00')
                        {
$person_id = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`='$fetch_prj->assign_person' AND `status`='1'");
if(mysqli_num_rows($person_id)>0)
{
  $person_name = mysqli_fetch_object($person_id);
  echo $person_name->fullname;
}
}
    ?></td>
   
    <td nowrap="nowrap">
      <?php

     if($last_date != '0000-00-00')
                        {
                           if (!in_array($_SESSION['ERP_SESS_ID'], $arr_admin)) {
if($fetch_prj->project_type == 'WTP')
{
    $query = mysqli_query($con,"SELECT COUNT(*) as `num` from `main_test_report` where `status`='1' AND `unique_id` ='$fetch_prj->zunique'AND `scedule_date`='$scedule_date'");
                      $fetch_num = mysqli_fetch_object($query);
                      $total = $fetch_num->num;
                      if($fetch_prj->qty != $total)
                      {
?>
    <a href="water_testing_form.php?unique=<?php echo $fetch_prj->zunique; ?>&unit=<?php echo $fetch_prj->qty;?>&mode=<?php echo $fetch_prj->mode;?>&weekdate=<?php echo  $fetch_prj->initial_month;?>&last_dur=<?php echo $last_dur;?>&schedule_date=<?php echo $scedule_date; ?>&p_id=<?php echo $fetch_prj->xid?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>TESTING</b></a>
     <?php
 }
}
}
}
   ?>
   <?php if($last_date != '0000-00-00')
                        {?><a href="viewwatertesting.php?unique=<?php echo $fetch_prj->zunique; ?>" style="text-decoration:none;" class="btn btn-success btn-xs" id='view' ><b>VIEW</b></a><?php } ?>
     <?php if($last_date != '0000-00-00')
                        {
                           if (!in_array($_SESSION['ERP_SESS_ID'], $arr_admin)) {
if($fetch_prj->project_type == 'WTP')
{
                          $query_update = mysqli_query($con,"SELECT * from `main_test_report` where `status`='1' AND `unique_id` ='$fetch_prj->zunique'");
                      if(mysqli_num_rows($query_update)>0)
                      {
                          ?><a href="testing_update.php?unique=<?php echo $fetch_prj->zunique; ?>&unit=<?php echo $fetch_prj->qty;?>&mode=<?php echo $fetch_prj->mode;?>&p_id=<?php echo $fetch_prj->xid;?>&s_id=<?php echo $fetch_prj->yid;?>&habitat=<?php echo $fetch_prj->habitatname;?>&weekdate=<?php echo  $fetch_prj->initial_month;?>&last_dur=<?php echo $last_dur;?>&schedule_date=<?php echo $scedule_date; ?>&time_comp=<?php echo htmlentities(serialize($time_comp)); ?>" style="text-decoration:none;" class="btn btn-primary btn-xs" id='update' ><b>UPDATE</b></a><?php
                          } } } } ?>
                      
                      </td>
</tr>


                                        <?php

                                        $a++;
                                         unset($next_day); unset($time_comp);unset($arr_date);
                                      }

                                     
                                    
                                  
                                          ?>
                                          <?php
                 if (in_array($_SESSION['ERP_SESS_ID'], $arr_admin)) 
                 {
          $result1 = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,z.unique_id as zunique,z.mode as xmode,a.*,k.* FROM prj_project x,prj_subproject y,main_test z,main_prj_add a ,main_test_report k WHERE x.id = y.pid AND z.project_id = x.id AND z.subp_id = y.id AND a.project_id = x.id AND a.subprj_id = y.id AND a.habitatname = z.habitat AND x.status='1' AND z.unique_id = k.unique_id AND z.status = '1'AND y.status='1' ORDER BY x.id ASC ");
                                           
                }
             else{
         $result1 = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,z.unique_id as zunique,z.mode as xmode,a.*,k.* FROM prj_project x,prj_subproject y,main_test z,main_prj_add a,main_test_report k  WHERE x.id = y.pid AND z.project_id = x.id AND z.subp_id = y.id AND a.project_id = x.id AND a.subprj_id = y.id AND z.unique_id = k.unique_id AND a.habitatname = z.habitat AND z.assign_person = '".$_SESSION['ERP_SESS_ID']."' AND x.status='1' AND z.status = '1'AND y.status='1' ORDER BY x.id ASC");
                }
        if(mysqli_num_rows($result1)>0)
                { 
            while($fetch_prj1=mysqli_fetch_object($result1))
                 {
       ?>
    <tr>
   <td><?php echo $a; ?></td>
   <td><?php $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '$fetch_prj1->xid' AND status='1'");
                             $f_prj_name = mysqli_fetch_object($prj_name);
                             echo $f_prj_name->pname;?></td>
                                <td><?php  $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '$fetch_prj1->yid' AND status='1'");
                             $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                             echo $f_subprj_name->spname;?></td>
   <td><?php 
   $dist_name = mysqli_query($con,"SELECT * FROM `prj_district` WHERE id = '".$fetch_prj1->did."' AND status='1'");
    $f_dist_name = mysqli_fetch_object($dist_name);
    echo $f_dist_name->distname;
   ?></td>
   <td><?php 
  $block_name = mysqli_query($con,"SELECT * FROM `prj_block` WHERE id = '".$fetch_prj1->bid."' AND status='1'");
  $f_block_name = mysqli_fetch_object($block_name);
    echo $f_block_name->blockname;
   ?></td>
   <td><?php
 
  $gname = mysqli_query($con,"SELECT * FROM `prj_gpanchayat` WHERE id = '".$fetch_prj1->gid."'AND status='1'");
  $f_gp_name = mysqli_fetch_object($gname);
  echo $f_gp_name->gpname;
  ?></td>
   <td> <?php
 
  $vname = mysqli_query($con,"SELECT * FROM `prj_village` WHERE id = '".$fetch_prj1->vid."'AND status='1'");
  $f_v_name = mysqli_fetch_object($vname);
  echo $f_v_name->villagename;
  ?></td>
 
   <td><?php echo $fetch_prj1->habitatname; ?></td>
   <td><?php echo $fetch_prj1->qty; ?></td>
   <td><?php echo $assign_dt = $fetch_prj1->initial_month; ?></td>
     <?php
       $mode = mysqli_query($con,"SELECT * FROM `prj_valuation` WHERE `project_id`='$fetch_prj1->xid' AND `subprj_id` = '$fetch_prj1->yid'");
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
                                $mode_alt = mysqli_query($con,"SELECT * FROM main_valuation_add WHERE `project_id`='$fetch_prj1->xid' AND `subproject_id` = '$fetch_prj1->yid' AND status = '1'");
                               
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
                                $last = mysqli_query($con,"SELECT * FROM `main_prj_add` WHERE `project_id` ='$fetch_prj1->xid' AND `subprj_id`='$fetch_prj1->yid' AND `habitatname`='$fetch_prj1->habitatname'");
                            if(mysqli_num_rows($last) > 0)
                            {    
                                              
                            $fetch_last = mysqli_fetch_object($last);
                           $last_date = $fetch_last->start_date ;
                            $last_dt = $fetch_last->start_date;
                            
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
                           $weekdate = $fetch_prj1->initial_month;
                           $today_date = date('Y-m-d');
                         if($today_date > $last_dur)
                         {
                          $query_update = mysqli_query($con,"UPDATE  main_test SET `validity_status` = '0' WHERE `assign_person`='$fetch_prj1->assign_person' AND `project_id`='$fetch_prj1->xid' AND `subp_id` = '$fetch_prj1->yid' AND `habitat` ='$fetch_prj1->habitatname' AND `status` = '1'");
                                                  }
                          }
                          else{
                             $last_dur = '0000-00-00';
                             $weekdate = $fetch_prj1->initial_month;
                            $query_update = mysqli_query($con,"UPDATE  main_test SET `validity_status` = '0' WHERE `assign_person`='$fetch_prj1->assign_person' AND `project_id`='$fetch_prj1->xid' AND `subp_id` = '$fetch_prj1->yid' AND `habitat` ='$fetch_prj1->habitatname' AND `status` = '1'");


                          }
                          
                                
                          $arr_date = array();
                           ?>
                           <?php 

   while ($weekdate <= $last_dur) {

   if( $fetch_prj1->xmode == 'Daily')
    {
 
      $weekdays= new DateTime($weekdate);
      $weekdays->modify('+1day');
     $next_day = $weekdays->format('Y-m-d');
     $arr_date[]=$next_day;
 $weekdate = $next_day;
    }

    else if($fetch_prj1->xmode == 'Weekly')
    { 
        // echo "123";
      
      $weekdays= new DateTime($weekdate);
      $weekdays->modify('+7day');
       $next_day = $weekdays->format('Y-m-d');
       $arr_date[]=$next_day;
       $weekdate = $next_day;

    }
    else if($fetch_prj1->xmode == 'Monthly')
    {
        
$weekdays= new DateTime($weekdate);
      $weekdays->modify('+1month');
       $next_day = $weekdays->format('Y-m-d');
       $arr_date[]=$next_day;
      $weekdate = $next_day;
    }
    else if($fetch_prj1->xmode == 'Quaterly')
    {
      $weekdays= new DateTime($weekdate);
      $weekdays->modify('+3month');
       $next_day = $weekdays->format('Y-m-d');
       $arr_date[]=$next_day;
       $weekdate = $next_day;
    }
    else if($fetch_prj1->xmode == 'Half Yearly')
    {
      $weekdays= new DateTime($weekdate);
      $weekdays->modify('+6month');
       $next_day = $weekdays->format('Y-m-d');
       $arr_date[]=$next_day;
       $weekdate = $next_day;
    }
    else if($fetch_prj1->xmode == 'Yearly')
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
 <td><?php  if($last_date != '0000-00-00')
                        {
                          echo count($time_comp);} ?>

  
  
   <td> <?php
    if($last_date != '0000-00-00')
                        { 
   if( $scedule_date != 0)
   {
   echo $scedule = $scedule_date ;
 }
 
}
   ?></td>
    <td><?php echo $fetch_prj1->raw_water_value; ?></td>
   <td><?php echo $fetch_prj1->treated_water_value; ?></td>
   <td><?php echo $sample_no = $fetch_prj1->sample_no; ?></td>
   <td>
    <?php
     if($last_date != '0000-00-00')
                        {
  $test_status = mysqli_query($con,"SELECT `testing_status` FROM `main_test_report` WHERE `scedule_date`<='$scedule' AND `status`='1' AND `unique_id` = '$fetch_prj1->zunique' ORDER BY id ");
 
  if(mysqli_num_rows($test_status)>0)
  {
    while($fetch_status = mysqli_fetch_object($test_status))
    {
     $status_date[]=$fetch_status->testing_status;
     
  }

  if (in_array("Issue", $status_date))
    {
      echo "<p style='color:red'>Issue</p>";
    }
    else{
echo "OK";
    }
    unset($status_date);
  }
//   else{
//      $test_status = mysqli_query($con,"SELECT `testing_status` FROM `main_test_report` WHERE `scedule_date`='$last_date' AND `status`='1' ORDER BY id DESC LIMIT 1");
// if(mysqli_num_rows($test_status)>0)
//   {
//     $fetch_status = mysqli_fetch_object($test_status);
//     echo $fetch_status->testing_status;
//   }
 
//   }
}
   ?>
   </td>
 
   <td><?php
    if($last_date != '0000-00-00')
                        {
$person_id = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`='$fetch_prj1->assign_person' AND `status`='1'");
if(mysqli_num_rows($person_id)>0)
{
  $person_name = mysqli_fetch_object($person_id);
  echo $person_name->fullname;
}
}
    ?></td>
   
    <td nowrap="nowrap">
      <?php
     if($last_date != '0000-00-00')
                        {
                           if (!in_array($_SESSION['ERP_SESS_ID'], $arr_admin)) {
if($fetch_prj1->project_type == 'WTP')
{
    $query = mysqli_query($con,"SELECT COUNT(*) as `num` from `main_test_report` where `status`='1' AND `unique_id` ='$fetch_prj1->zunique'AND `scedule_date`='$scedule_date'");
                      $fetch_num = mysqli_fetch_object($query);
                      $total = $fetch_num->num;
                      if($fetch_prj1->qty != $total)
                      {
?>
    <a href="water_testing_form.php?unique=<?php echo $fetch_prj1->zunique; ?>&unit=<?php echo $fetch_prj1->qty;?>&mode=<?php echo $fetch_prj1->mode;?>&weekdate=<?php echo  $fetch_prj1->initial_month;?>&last_dur=<?php echo $last_dur;?>&schedule_date=<?php echo $scedule_date; ?>&p_id=<?php echo $fetch_prj1->xid?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>TESTING</b></a>
     <?php
 }
}
}
}
   ?>
   <?php if($last_date != '0000-00-00')
                        {?><a href="viewwatertesting.php?unique=<?php echo $fetch_prj1->zunique; ?>" style="text-decoration:none;" class="btn btn-success btn-xs" id='view' ><b>VIEW</b></a><?php } ?>
     <?php if($last_date != '0000-00-00')
                        {
                           if (!in_array($_SESSION['ERP_SESS_ID'], $arr_admin)) {
if($fetch_prj1->project_type == 'WTP')
{
                          $query_update = mysqli_query($con,"SELECT * from `main_test_report` where `status`='1' AND `unique_id` ='$fetch_prj1->zunique'");
                      if(mysqli_num_rows($query_update)>0)
                      {
                          ?><a href="testing_update.php?unique=<?php echo $fetch_prj1->zunique; ?>&unit=<?php echo $fetch_prj1->qty;?>&mode=<?php echo $fetch_prj1->mode;?>&p_id=<?php echo $fetch_prj1->xid;?>&s_id=<?php echo $fetch_prj1->yid;?>&habitat=<?php echo $fetch_prj1->habitatname;?>&weekdate=<?php echo  $fetch_prj1->initial_month;?>&last_dur=<?php echo $last_dur;?>&schedule_date=<?php echo $scedule_date; ?>&time_comp=<?php echo htmlentities(serialize($time_comp)); ?>" style="text-decoration:none;" class="btn btn-primary btn-xs" id='update' ><b>UPDATE</b></a><?php
                          } } }  }?>
                      
                      </td>                       
                            
   
</tr>


                                        <?php

                                        $a++;
                                        //unset($next_day); unset($time_comp);unset($arr_date);
                                      }

                                     
                                    
                                  
                                          
                                            
                                       
                                           }

                                     
                                    
                                  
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
