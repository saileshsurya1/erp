<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if (isset($_GET['p_id']) && isset($_GET['sub_id'])) {
 $p_id=$_GET['p_id'];
 $sub_id = $_GET['sub_id'];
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

<script>
  $(document).ready(function() {
    $('#maintain_table').DataTable({
        responsive: true,
        pagingType: "full_numbers",
        
        "bDestroy": true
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
                        <h4 class="page-header">Back Wash Report Data</h4>
                        <span><button onClick='javascript:location.href="backwashreport.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;margin-bottom: 20px;">Back to List</button>
                  </span>
                        <!--  <span><button onClick='javascript:location.href="cmc_material.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right; margin-bottom: 20px;">Back to List</button> -->
                </span>
                    </div>
                    <!-- /.col-lg-12 -->
              
            <div class="col-lg-12">
                      <div class="col-lg-3">
                    
                          <label for="project">Project:</label>
                        <?php
                        $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '$p_id' AND status='1'");
                             $f_prj_name = mysqli_fetch_object($prj_name);
                             echo $f_prj_name->pname;?>
                        
                      
                        </div>
                    
                                   <div class="col-lg-3">
                        
                          <label for="sub project">Sub Project:</label>
                        <?php
                       $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '$sub_id' AND status='1'");
                             $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                             echo $f_subprj_name->spname;
                        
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
                                                <!-- <th>Project</th>
                                                <th>SubProject</th> -->
                                                <th>Dist</th>
                                                <th>Block</th>
                                                <th>Gp</th>
                                                <th>Village</th>
                                                <th>Habitat</th>
                                               
                                                <th>Unit</th>
                                                <th>Operator</th>
                                                <th>Assign Date</th>
                                                <th>Period Complete</th>
                                                <th>Period Test</th>
                                                <th>period Pending</th>
                                                <th>Details</th>
                                             
                                                
                                                
                                            </tr> 
                                        </thead> 
                                        <tbody>
                                          <?php

                                         

                                          $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,z.unique_id as zunique,a.*,b.*,c.* FROM prj_project x,prj_subproject y,main_backwash z,prj_order a,prj_order_details b,prj_order_add c WHERE x.id = y.pid AND z.project_id = x.id AND z.subp_id = y.id AND a.unique_id = b.unique_id AND a.unique_id = c.unique_id AND a.project_name = x.id AND b.sp_name = y.id AND c.habitatname = z.habitat AND z.project_id = '$p_id'AND z.subp_id = '$sub_id'  AND x.status='1' AND z.status = '1'AND y.status='1' ORDER BY x.id ASC");
                                      
                                         


                                           
                                        $a=1; 
                                        if(mysqli_num_rows($result)>0)
                                        {
                                            while($fetch_prj=mysqli_fetch_object($result))
                                                {

                                                 ?>
                                        
    <tr>
   <td><?php echo $a; ?></td>
  
   <td><?php 
   $dist_name = mysqli_query($con,"SELECT * FROM `prj_district` WHERE id = '".$fetch_prj->did."' AND status='1'");
    $f_dist_name = mysqli_fetch_object($dist_name);
    echo $f_dist_name->distname;
   ?></td>
   <td><?php 
  $block_name = mysqli_query($con,"SELECT * FROM `prj_block` WHERE id = '".$fetch_prj->bid."' AND status='1'");
  $f_block_name = mysqli_fetch_object($block_name);
    echo $f_block_name->blockname;
   ?></td>
   <td><?php
 
  $gname = mysqli_query($con,"SELECT * FROM `prj_gpanchayat` WHERE id = '".$fetch_prj->gid."'AND status='1'");
  $f_gp_name = mysqli_fetch_object($gname);
  echo $f_gp_name->gpname;
  ?></td>
   <td> <?php
 
  $vname = mysqli_query($con,"SELECT * FROM `prj_village` WHERE id = '".$fetch_prj->vid."'AND status='1'");
  $f_v_name = mysqli_fetch_object($vname);
  echo $f_v_name->villagename;
  ?></td>
 
   <td><?php echo $fetch_prj->habitatname; ?></td>
   <td><?php echo $fetch_prj->qty; ?></td>
      <td><?php
  
$person_id = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`='$fetch_prj->assign_person' AND `status`='1'");
if(mysqli_num_rows($person_id)>0)
{
  $person_name = mysqli_fetch_object($person_id);
  echo $person_name->fullname;
}

    ?></td>
   
   <td><?php echo $fetch_prj->weekday;?></td>
   <?php
       $mode = mysqli_query($con,"SELECT * FROM `prj_valuation` WHERE `project_id`='$fetch_prj->xid' AND `subprj_id` = '$fetch_prj->yid'");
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
                                $mode_alt = mysqli_query($con,"SELECT * FROM main_valuation_add WHERE `project_id`='$fetch_prj->xid' AND `subproject_id` = '$fetch_prj->yid' AND status = '1'");
                               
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
                           $weekdate = $fetch_prj->weekday;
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
                             $weekdate = $fetch_prj->weekday;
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
$arr_total= count($arr_date);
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


}

?>
   <td>
     <?php echo $period_complete = count($time_comp);?>
   </td>
   <td><?php

   $test_query = mysqli_query($con,"SELECT count(*)as num FROM `main_backwash_update` WHERE `unique_id`='$fetch_prj->zunique' GROUP BY `scedule_date`");
  
   if(mysqli_num_rows($test_query)>0)
   {
$num_val=mysqli_fetch_object($test_query);
echo $scedule_tested = $num_val->num;
   }
   ?>
     
   </td>
   <td><?php echo $period_complete-$scedule_tested;?></td>
   <td><a href="backwashreprtdetaildata.php?unique=<?php echo $fetch_prj->zunique;?>&unit=<?php echo  $fetch_prj->qty;  ?>&project=<?php echo $p_id;?>&subproject=<?php echo $sub_id;?>&dist=<?php echo $fetch_prj->did; ?>&block=<?php echo $fetch_prj->bid;?>&gp=<?php echo $fetch_prj->gid; ?>&village=<?php echo $fetch_prj->vid;?>&habitat=<?php echo $fetch_prj->habitatname;?>&commison_date=<?php echo $fetch_prj->weekday;?>&time_comp=<?php echo htmlentities(serialize($time_comp)); ?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>DETAILS</b></a></td>
</tr>


                                        <?php

                                        $a++;
                                         unset($next_day); unset($time_comp);unset($arr_date);
                                      }

                                     
                                    
                                  
                                          ?>
                                          <?php
                                          }
                                          else{
                                          $result1 = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,z.unique_id as zunique,z.mode as xmode,a.* FROM prj_project x,prj_subproject y,main_backwash z,main_prj_add a WHERE x.id = y.pid AND z.project_id = x.id AND z.subp_id = y.id AND a.project_id = x.id AND a.subprj_id = y.id AND a.habitatname = z.habitat  AND x.status='1' AND z.status = '1'AND y.status='1' ORDER BY x.id ASC");
                                         
                                         
                                        

                                          if(mysqli_num_rows($result1)>0)
                                          { 

                                            while($fetch_prj1=mysqli_fetch_object($result1))
                                                {

                                                 ?>
    <tr>
   <td><?php echo $a; ?></td>
   <!--  -->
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
      <td><?php
   
$person_id = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`='$fetch_prj1->assign_person' AND `status`='1'");
if(mysqli_num_rows($person_id)>0)
{
  $person_name = mysqli_fetch_object($person_id);
  echo $person_name->fullname;
}

    ?></td>
   
    <td><?php echo $fetch_prj1->weekday;?></td>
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
                                  $last = mysqli_query($con,"SELECT x.*,y.* FROM main_prj x,main_prj_details y WHERE x.id = y.p_id AND x.project = '$fetch_prj1->xid' AND x.sub_project = '$fetch_prj1->yid' AND y.habitat = '$fetch_prj1->habitatname' AND x.status = '1'ORDER BY y.id DESC LIMIT 1");
                                  
                                   if(mysqli_num_rows($last) > 0)
                            {      
                                               
                            $fetch_last = mysqli_fetch_object($last);
                            $last_date = $fetch_last->date ;
                            $last_dt = $fetch_last->date;
                            
                        }
                        else{
                          
                          $last_1 = mysqli_query($con,"SELECT * FROM `main_prj_add` WHERE `project_id` ='$p_id' AND `subprj_id`='$sub_id' AND `habitatname`='$fetch_prj1->habitatname'");
                         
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
                         
                          $date = new DateTime($last_date);
                            $date->modify('+'.$duration.'Year');
                            $last_dur = $date->format('Y-m-d');
                           $weekdate = $fetch_prj1->weekday;
                           $today_date = date('Y-m-d');
                         if($today_date > $last_dur)
                         {
                          $query_update = mysqli_query($con,"UPDATE  main_test SET `validity_status` = '0' WHERE `assign_person`='$fetch_prj->assign_person' AND `project_id`='$fetch_prj1->xid' AND `subp_id` = '$fetch_prj1->yid' AND `habitat` ='$fetch_prj1->habitatname' AND `status` = '1'");
                                                  }
                                                  else{
                                                    $query_update = mysqli_query($con,"UPDATE  main_test SET `validity_status` = '1' WHERE `assign_person`='$fetch_prj1->assign_person' AND `project_id`='$fetch_prj1->xid' AND `subp_id` = '$fetch_prj1->yid' AND `habitat` ='$fetch_prj1->habitatname' AND `status` = '1'");
                                                  }
                          }
                          else{
                             $last_dur = '0000-00-00';
                             $weekdate = $fetch_prj1->weekday;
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
$arr_total= count($arr_date);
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


}

?>
    <td>
     <?php  echo $period_complete = count($time_comp);?>
   </td>
   <td><?php



   $test_query = mysqli_query($con,"SELECT count(*)as num FROM `main_backwash_update` WHERE `unique_id`='$fetch_prj1->zunique'");
  
   if(mysqli_num_rows($test_query)>0)
   {
$num_val=mysqli_fetch_object($test_query);
echo $scedule_tested = $num_val->num;

   }
   ?>
     
   </td>
   <td><?php echo $period_complete-$scedule_tested;?></td>
   <td><a href="backwashreprtdetaildata.php?unique=<?php echo $fetch_prj1->zunique;?>&unit=<?php echo  $fetch_prj1->qty;  ?>&project=<?php echo $p_id;?>&subproject=<?php echo $sub_id;?>&dist=<?php echo $fetch_prj1->did; ?>&block=<?php echo $fetch_prj1->bid;?>&gp=<?php echo $fetch_prj1->gid; ?>&village=<?php echo $fetch_prj1->vid;?>&habitat=<?php echo $fetch_prj1->habitatname;?>&commison_date=<?php echo $fetch_prj1->weekday;?>&time_comp=<?php echo htmlentities(serialize($time_comp)); ?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>DETAILS</b></a></td>
</tr>


                                        <?php

                                        $a++;
                                        unset($next_day); unset($time_comp);unset($arr_date);
                                      }

                                     
                                    
                                  
                                          
                                            
                                       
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
<?php
}
?>
