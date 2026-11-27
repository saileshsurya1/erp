<?php
require_once('../../auth.php');
require_once('../../config.php'); 
error_reporting(0);
?>

<!-- 
::Page Nomenclature::

# Module Name: RESCO Module
# Page Name: cleaning_admin_view.php <self page name>
# About Page: This page is used for listing cleaning details for admin.
        
# Creation By: Manaswini Samantaray 
# Creation Date: 2021-08-16 <page creation date>

# Modification By: Manaswini Samantaray 
# Modification Date: 30-11-2021

# Linked Page(s): cleaning_scedule.php
# Database Tables: resco_cleaning_followup

-->
<?php

if(isset($_GET['unique'])) // Delete query
{
$p_id = $_GET['p_id'];
$sub_id = $_GET['sub_id'];
$unique = $_GET['unique'];
$emp_id = $_SESSION['ERP_SESS_ID'];
// $weekdate = $_GET['weekdate'];
// $last_dur = $_GET['last_dur'];
// $scedule_date = $_GET['schedule_date'];
// $current_scedule = $_GET['current_scedule'];
// $completed_dates = $_GET['time_comp'];
// $comp_date = explode(" ",$completed_dates);
// $first_date = array_values($comp_date)[0];
$emp_id = $_SESSION['ERP_SESS_ID'];
$arr_admin = array("330","74","2","215","574");
?>

<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>RESCO CheckUp Report View : Suryam Group</title>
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
              <h4 class="page-header">Material Cleanup Status</h4>
              <span>
                <button onClick='javascript:location.href="habitat_wise_checkupreport.php?unique=<?php echo $unique;?>&p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;margin-bottom: 20px;">Back to List</button>
              </span>
            </div>
            <div class="col-lg-12" style="margin-bottom: 20px;">
              <div class="col-lg-6">
                 <label for="project">Project:</label> 
                 <?php 
                  $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$p_id."'");
                  $f_prj_name = mysqli_fetch_object($prj_name);
                  echo $f_prj_name->pname;
                 ?>
              </div>
              <div class="col-lg-6">
                 <label for="sub_project">Sub Project:</label> 
                 <?php 
                  $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$sub_id."'");
                  $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                  echo $f_subprj_name->spname;
                 ?>
              </div>
              <div class="col-lg-6">
                 <label for="sub_project">Habitat:</label> 
                 <?php 
                  echo $habitat = $_GET['habitat'];
                 ?>
              </div>
          </div>
            <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->
          <div class="row">
            <!-- Body Starts Here -->    
            <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>
            <div class="col-lg-12">
              <div class="panel panel-default" >
                <!-- /.panel-heading -->
                <div class="panel-body">
                  <div class="table-responsive">
                    <table class="table table-striped" id="maintain_table">
                      <thead> 
                        <tr> 
                          <!--<th>Slno</th> -->
                          <th>Period</th>
                          <th> Date</th>
                          <th>Material</th>
                          <th>QTY</th>
                          <th>COMP QTY</th>
                          <th>PEND QTY</th> 
                          <th>NOTES</th>
                          <th>Photos</th>
                        </tr> 
                      </thead> 
                      <tbody >
                        <?php
                        if(in_array($_SESSION['ERP_SESS_ID'], $arr_admin)){
                          $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,w.* FROM prj_project x,prj_subproject y,resco_prjdetails z,resco_assignment w WHERE x.id = y.pid AND z.prj_id = x.id AND z.subprj_id = y.id AND z.unique = w.unique_id AND x.status='1' AND z.status = '1'AND y.status='1' AND w.unique_id='$unique' ");
                        }
                        else{
                          $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,w.* FROM prj_project x,prj_subproject y,resco_prjdetails z,resco_assignment w WHERE x.id = y.pid AND z.prj_id = x.id AND z.subprj_id = y.id AND z.unique = w.unique_id AND w.person_assigned = '$emp_id' AND x.status='1' AND z.status = '1'AND y.status='1' AND w.unique_id='$unique' ");
                        }
                        
                        while($fetch_prj=mysqli_fetch_object($result))
                        {
                          $accept_date = mysqli_query($con,"SELECT created_on FROM `resco_accept` WHERE unique_id = '$fetch_prj->unique' AND status='1'");
                          $fetch_date = mysqli_fetch_object($accept_date);
                          if(mysqli_num_rows($accept_date)>0)
                          {
                            $last_date = $fetch_date->created_on; 
                          }
                          ///////////////////////////
                          $project_id = $fetch_prj->xid;
                          $subprj_id = $fetch_prj->yid;
                          //////////////////////////
                          $value_period = mysqli_query($con, "SELECT * FROM prj_valuation WHERE `project_id`='$fetch_prj->xid' AND `subprj_id` = '$fetch_prj->yid'");
                          if (mysqli_num_rows($value_period) > 0)
                          {

                              $fetch_mode = mysqli_fetch_object($period);
                              $duration = $fetch_mode->main_time;
                          }
                          else
                          {

                            $period = mysqli_query($con, "SELECT * FROM resco_valuation_add WHERE `project_id`='$fetch_prj->xid' AND `subproject_id` = '$fetch_prj->yid'");
                            $mode_data = mysqli_query($con, "SELECT x.* FROM resco_assign_archive x,resco_prjdetails y WHERE x.unique_id = y.unique AND y.prj_id = $fetch_prj->xid AND y.subprj_id = $fetch_prj->yid AND y.unit ='$fetch_prj->unit'");

                            if (mysqli_num_rows($period) > 0)
                            {
                              if (mysqli_num_rows($mode_data) > 0)
                              {

                                $fetch_mode = mysqli_fetch_object($period);
                                $duration = $fetch_mode->resco_per;
                                //  while($data_mode = mysqli_fetch_object($mode_data))
                                // {
                                //     $arr_mode[]=$data_mode->mode_cleaning;
                                //  }
                                $cleaning_date = mysqli_query($con, "SELECT x.* FROM resco_assignment x,resco_prjdetails y WHERE x.unique_id = y.unique AND y.prj_id = '$fetch_prj->xid' AND y.subprj_id = '$fetch_prj->yid' AND y.unit = '$fetch_prj->unit'  ORDER BY x.id ASC LIMIT 1 ");
                                //echo "SELECT x.* FROM resco_assignment x,resco_prjdetails y WHERE x.unique_id = y.unique AND y.prj_id = '$fetch_prj->xid' AND y.subprj_id = '$fetch_prj->yid' AND y.unit = '$fetch_prj->unit'  ORDER BY x.id ASC LIMIT 1 ";

                                if (mysqli_num_rows($cleaning_date) > 0)
                                {
                                  $fetch_cleaningmonth = mysqli_fetch_object($cleaning_date);
                                  //echo $over_date = $fetch_cleaningmonth->mode_update_chkup;
                                  $over_date = $fetch_cleaningmonth->mode_update_chkup;
                                  //echo $weekdate = $fetch_cleaningmonth->month_checkup;

                                  if ($over_date != ' ')
                                  {

                                    $comp_date_cleaning = explode(" ", $over_date);
                                    
                                    //print_r($comp_date_cleaning);

                                    $weekdate = end($comp_date_cleaning);
                                  }
                                  if ($over_date = ' ')
                                  {
                                    $comp_date_cleaning = array();
                                    $weekdate = $fetch_cleaningmonth->month_checkup;
                                    //print_r($weekdate);

                                  }
                                  $mode = $fetch_cleaningmonth->mode_checkup;
                                  if (mysqli_num_rows($accept_date) > 0)
                                  {
                                    if ($last_date != '')
                                    {
                                      //echo $last_date;
                                      $date = new DateTime($last_date);
                                      $date->modify('+' . $duration . 'Year');
                                      $last_dur = $date->format('Y-m-d');
                                      // $weekdate = $fetch_prj->initial_month;
                                      $today_date = date('Y-m-d');
                                    }

                                    // echo $mode;
                                    // $i=1;
                                    //$weekdate = $fetch_cleaningmonth->month_checkup;
                                    //print_r($weekdate);

                                    //echo 'hii'.$weekdate; 
                                    while ($weekdate <= $last_dur)
                                    {
                                      if ($mode == 'Daily')
                                      {
                                        $weekdays = new DateTime($weekdate);
                                        $weekdays->modify('+1day');
                                        $next_day = $weekdays->format('Y-m-d');
                                        $arr_date[] = $next_day;
                                        $weekdate = $next_day;
                                        // echo "1";
                                          
                                      }
                                      else if ($mode == 'Weekly')
                                      {

                                        $weekdays = new DateTime($weekdate);
                                        $weekdays->modify('+7day');
                                        $next_day = $weekdays->format('Y-m-d');
                                        $arr_date[] = $next_day;
                                        $weekdate = $next_day;

                                      }
                                      else if ($mode == 'fortnight')
                                      {

                                          $weekdays = new DateTime($weekdate);
                                          $weekdays->modify('+15day');
                                          $next_day = $weekdays->format('Y-m-d');
                                          $arr_date[] = $next_day;
                                          $weekdate = $next_day;

                                      }
                                      else if ($mode == 'Monthly')
                                      {
                                          $weekdays = new DateTime($weekdate);
                                          $weekdays->modify('+1month');
                                          $next_day = $weekdays->format('Y-m-d');
                                          $arr_date[] = $next_day;
                                          $weekdate = $next_day;

                                      }
                                      else if ($mode == 'Quaterly')
                                      {
                                          $weekdays = new DateTime($weekdate);
                                          $weekdays->modify('+3month');
                                          $next_day = $weekdays->format('Y-m-d');
                                          $arr_date[] = $next_day;
                                          $weekdate = $next_day;

                                      }
                                      else if ($mode == 'Half Yearly')
                                      {
                                          $weekdays = new DateTime($weekdate);
                                          $weekdays->modify('+6month');
                                          $next_day = $weekdays->format('Y-m-d');
                                          $arr_date[] = $next_day;
                                          $weekdate = $next_day;

                                      }
                                      else if ($mode == 'Yearly')
                                      {
                                          $weekdays = new DateTime($weekdate);
                                          $weekdays->modify('+12month');
                                          $next_day = $weekdays->format('Y-m-d');
                                          $arr_date[] = $next_day;
                                          $weekdate = $next_day;

                                      }
                                      else
                                      {

                                          $weekdate = 0;
                                      }
                                      $today_date = date('Y-m-d');

                                    }
                                    //print_r($comp_date_cleaning);
                                    
                                    foreach ($arr_date as $scedule_comp)
                                    {
                                      if ($scedule_comp < $today_date)
                                      {
                                        // ${"arr" . $mode} = $scedule_comp;
                                        $comp_date_cleaning[] = $scedule_comp;

                                      }
                                      else if ($scedule_comp >= $today_date)
                                      {
                                        $scedule_arr[] = $scedule_comp;

                                      }
                                    }

                                    //echo count($comp_date_cleaning);
                                    $periodnot_complt =count($comp_date_cleaning);
                                    $current_scedule1 = end($comp_date_cleaning);
                                    $complete_date = implode(" ", $comp_date_cleaning);

                                  }
                                }
                              }
                            }
                            else
                            {
                              echo "<p style='color:red;'>Project Maintainance Completion Period is Not Added</p>";
                            }
                          }
                        }
                        $comp_date = explode(" ",$complete_date);
                        //print_r($comp_date);                           
                        $first_date = array_values($comp_date)[0];
                        if(mysqli_num_rows($accept_date)>0)
                        {
                          if(mysqli_num_rows($period)>0)
                          {
                            if(mysqli_num_rows($mode_data)>0)
                            {
                              $scedule_date = array_values($scedule_arr)[0];
                              if($current_scedule1!='')
                              {
                                $weekdays= new DateTime($current_scedule1);
                                $weekdays->modify('+1day');
                                $current_scedule = $weekdays->format('Y-m-d');
                                $comp_date = explode(" ",$complete_date);
                                $current_scedule;
                              }
                              else{
                                $current_scedule = $scedule_date;
                              }

                            }
                          }
                          else{
                            echo "";
                          }
                        }
                         
                        ?>
                        <?php
                        // Pagination
                        // $arr_color = array("#FFFFFF","#F5F5F5");
                        // $total= sizeof($comp_date);//4
                        // $x=0;
                        // //print_r($arr_color);
                        // for($a=0; $a < $total; $a++)
                        // { 
                        //   //echo $x;
                        //   if($x == 2)
                        //   {
                        //     $x=0;
                        //   }
                        //   //$first_date = array_values($comp_date)[$a];
                        //   if($first_date!=''){
                        //     $first_date = array_values($comp_date)[$a];
                        //   }
                        //   else{
                        //     $first_date = $scedule_date;
                        //   }
                        //   if(($a + 1) == $total)
                        //   {
                        //     $next_date = $scedule_date;
                        //   }
                        //   else{
                        //     $next_date = array_values($comp_date)[$a+1];
                        //   }
                          //print_r($result);
                        ///********************************************************************//
                        $arr_color = array("#FFFFFF","#F5F5F5");
                        $color_length = sizeof($arr_color); //2
                        $total= sizeof($comp_date);//2
                        //print_r($comp_date);
                        $x=0;
                        //$compqty=0;
                        for($a=0; $a < $total; $a++)
                        { 
                          $compqty=0;
                                
                          if($x == 2)
                          {
                            $x=0;
                          }
                          //$first_date = array_values($comp_date)[$a];
                          if($first_date!=''){
                            $first_date = array_values($comp_date)[$a];
                          }
                          else{
                            $first_date = $scedule_date;
                          }
                          $weekdays= new DateTime($first_date);
                          $weekdays->modify('+1day');
                          $first_date = $weekdays->format('Y-m-d');
                          if(($a + 1) == $total)
                          {
                            $next_date = $scedule_date;
                          }
                          else{
                            $next_date = array_values($comp_date)[$a+1];
                          }

                          $result = mysqli_query($con,"SELECT * FROM `resco_checkup_followup` WHERE ((`follow_date` BETWEEN '$first_date' AND '$next_date') OR (`follow_date` BETWEEN '$next_date' AND '$first_date')) AND status ='1' AND `unique_id` = '$unique' "); 
                          //$total_results = mysqli_num_rows($result);
                          $value = mysqli_num_rows($result);
                          $i = 1;
                          while($fetch=mysqli_fetch_object($result))
                          {
                            //echo "x value" .$x;
                            ?>
                            <tr style="background-color: <?php echo $arr_color[$x];?>">
                              <td <?php if($i == 1){ ?> rowspan="<?php echo $value;?>" <?php } else{
                                  ?> style="display:none;" <?php } ?>> <?php echo $first_date." to ".$next_date;?>
                              </td>
                              <td><?php echo $fetch->follow_date;?></td> 
                              <td>
                                <?php
                                $material = mysqli_query($con,"SELECT * FROM `resco_prj_material` WHERE `id`='$fetch->material'");
                                $material_details = mysqli_fetch_object($material);
                                echo $material_details->material ;
                                ?>
                              </td>
                              <td>
                                <?php 
                                //echo round($total_qty = $fetch->qty, 2) .' Kw'; 
                                if($material_details->cpty_in !='')
                                {
                                  $cpty = $material_details->cpty_in ;
                                }
                                else{
                                  $cpty = '';
                                }
                                echo round($total_qty = $fetch->qty, 2) .' '.$cpty;
                                ?>
                              </td>
                              <td>
                                <?php
                                // $qty_arr[] = $fetch->comp_qty;  
                                // echo $comp_qty =  array_sum($qty_arr) .' Kw'; 
                                echo $sum_qty = $fetch->comp_qty+$fetch->totl_sum_qty .' '.$cpty;
                                ?>
                              </td>
                              <td><?php echo $total_qty-$sum_qty .' '.$cpty;//echo $total_qty-$comp_qty .' Kw';?></td>
                              <td><?php echo $fetch->notes;?></td>
                              <td>
                                <?php
                                $data = $fetch->attach_photo;
                                $photo_arr =  explode(",",$data);
                                ?>
                                <ul> 
                                  <?php
                                  if (!empty($photo_arr))
                                  {
                                    foreach ($photo_arr as $document)
                                    {
                                    ?>
                                      <li><!-- <a href="cleaningdata/<?php //echo $document; ?>" target="_blank"><?php //echo $document; ?></a> -->
                                        <a href="download_anyimg.php?unique_id=<?php echo $fetch->unique_id;?>&&download_fil_id=imageall/checkupdata/<?php echo $document; ?>"><?php echo $document;?></a>
                                      </li>
                                    <?php
                                    }
                                  }
                                  else{
                                    echo  "<li><b>No Updates Available</b></li>";
                                  }
                                  ?>
                                </ul> 
                              </td>
                            </tr>
                            <?php
                            $i++; 
                          }
                          if($value != 0)
                          {
                            $x++;
                          }
                          unset($qty_arr); 
                        }
                        // if($total_results != 0)
                        // {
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