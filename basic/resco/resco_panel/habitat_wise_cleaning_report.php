<?php
  require_once('../../auth.php');
  require_once('../../config.php');
  require_once('../../config.php'); 
?>
 <!-- 
::Page Nomenclature::

# Module Name: RESCO Module 
# Page Name: habitat_wise_cleaning_report.php 
# About Page: shows cleaning report of habitat wise
        
# Creation By: Manaswini Samantaray 
# Creation Date: 2021-10-27

# Modification By: puja verma
# Modification Date: 2022-08-25

# Linked Page(s): habitat_wise_cleaning_report.php
# Database Tables: resco_cleaning_followup

-->
<?php
if(isset($_GET['p_id']))
{
 $p_id = $_GET['p_id'];
 $sub_id = $_GET['sub_id'];
 ?>


<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>RESCO Project Cleaning Report : Suryam Group</title>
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
      <script src="../../js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="../../images/favicon.png" />
      <!-- Data tables-->
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
      <!-- // -->
      <!-- Custom CSS -->
      <link href="../../css/startmin.css" rel="stylesheet">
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
              stateSave: true,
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
              <h4 class="page-header">Project Cleaning Report</h4>
            </div>
            <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->
          <div class="row">
            <span>
              <button onClick='javascript:location.href="cleaning_report.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;">Back to List</button>
            </span>
            <!-- Body Starts Here -->    
            <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>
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
            </div>
            <div class="col-lg-12">
              <div class="panel panel-default">
                <!-- /.panel-heading -->
                <div class="panel-body">
                  <div class="table-responsive">
                    <table class="table table-striped" id="maintain_table">
                      <thead> 
                        <tr> 
                          <th>SLNO.</th>
                          <th>Habitat</th>
                          <th>Unit</th>
                          <th>Assigned Person</th>
                          <th>No.Of Period Complete</th>
                          <!--  <th>No.Of Clean Done</th> -->
                          <th>Next Due</th>
                          <th>Details</th>
                        </tr> 
                      </thead> 
                      <tbody>
                        <?php 
                        $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,w.* FROM prj_project x,prj_subproject y,resco_prjdetails z,resco_assignment w WHERE x.id = y.pid AND z.prj_id = x.id AND z.subprj_id = y.id AND z.unique = w.unique_id AND w.periodic_cleaning ='yes'  AND x.status='1' AND z.status = '1'AND y.status='1' AND x.id ='$p_id' AND y.id = '$sub_id' ORDER BY x.id ASC");
                        $a=1; 
                        while($fetch_prj=mysqli_fetch_object($result))
                        {
                          ?>
                          <tr>
                            <td><?php echo $a;?></td>
                            <td><?php echo $fetch_prj->unit; ?></td>
                            <td>1</td>
                            <td>
                              <?php
                              $accept_date = mysqli_query($con,"SELECT created_on FROM `resco_accept` WHERE unique_id = '$fetch_prj->unique' AND status='1'");
                             
                              $fetch_date = mysqli_fetch_object($accept_date);
                              if(mysqli_num_rows($accept_date)>0)
                              {
                                $last_date = $fetch_date->created_on; 
                              }
                              if($fetch_prj->cleaning_person_assigned != '')
                              {
                                $emp_name = mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE `id`='$fetch_prj->cleaning_person_assigned'");
                                $fetch_name = mysqli_fetch_object($emp_name);
                                echo $fetch_name->fullname;
                              }
                              ?>
                            </td>
                            <td>
                              <?php
                               $value_period = mysqli_query($con,"SELECT * FROM prj_valuation WHERE `project_id`='$fetch_prj->xid' AND `subprj_id` = '$fetch_prj->yid'");
                              if(mysqli_num_rows($value_period)>0)
                              {
                               
                                $fetch_mode = mysqli_fetch_object($period);
                                $duration = $fetch_mode->main_time;
                              }
                              else
                              {

                                $period = mysqli_query($con,"SELECT * FROM resco_valuation_add WHERE `project_id`='$fetch_prj->xid' AND `subproject_id` = '$fetch_prj->yid'");
                                $mode_data= mysqli_query($con,"SELECT x.mode_cleaning FROM resco_assign_archive x,resco_prjdetails y WHERE x.unique_id = y.unique AND y.prj_id = $fetch_prj->xid AND y.subprj_id = $fetch_prj->yid AND y.unit ='$fetch_prj->unit'");
                             
                                if(mysqli_num_rows($period)>0)
                                {
                                  if(mysqli_num_rows($mode_data)>0)
                                  {
                                    
                                    $fetch_mode = mysqli_fetch_object($period);
                                    $duration = $fetch_mode->resco_per;
                                    //  while($data_mode = mysqli_fetch_object($mode_data))
                                    // {
                                    //     $arr_mode[]=$data_mode->mode_cleaning;

                                    //  }
                                    $cleaning_date = mysqli_query($con,"SELECT x.* FROM resco_assignment x,resco_prjdetails y WHERE x.unique_id = y.unique AND y.prj_id = '$fetch_prj->xid' AND y.subprj_id = '$fetch_prj->yid' AND y.unit = '$fetch_prj->unit'  ORDER BY x.id ASC LIMIT 1 ");
                                    if(mysqli_num_rows($cleaning_date)>0)
                                    {
                                      $fetch_cleaningmonth = mysqli_fetch_object($cleaning_date);
                                      $over_date = $fetch_cleaningmonth->mode_update;

                                      if($over_date != ' ')
                                      {
                                        $comp_date_cleaning = explode(" ", $over_date);
                                        // print_r($comp_date_cleaning);
                                        $weekdate = end($comp_date_cleaning);
                                      }
                                      else
                                      {
                                        $comp_date_cleaning = array();
                                        $weekdate = $fetch_cleaningmonth->cleaning_month;
                                      }
                                      $mode = $fetch_cleaningmonth->mode_cleaning;
                                      if(mysqli_num_rows($accept_date)>0)
                                      {
                                        if($last_date != '')
                                        {
                                                             
                                          $date = new DateTime($last_date);
                                          $date->modify('+'.$duration.'Year');
                                          $last_dur = $date->format('Y-m-d');
                                          // $weekdate = $fetch_prj->initial_month;
                                          $today_date = date('Y-m-d');
                                        }
                                        // echo $mode;
                                        // $i=1;
                                        // $weekdate = $up_data->cleaning_month;
                                        ////////////manual date//////////
                                        if($mode == 'Manually')
                                        {
                                          //echo "string";
                                          $startDate = $weekdate;

                                          $endDate = $last_dur;

                                          $diff = date_diff(date_create($startDate),date_create($endDate));
                                           $s = $diff->format("%R%a");

                                          //exit;
                                          for(; $s > 0;){
                                            
                                            $startDate =  date('Y-m-d', strtotime($startDate. ' +'.$fetch_cleaningmonth->duratn.' days'));
                                            $dayName =date("l", strtotime($startDate));
                                           
                                            if( $dayName!= "Sunday"){
                                              //echo $startDate;
                                              //echo $dayName; 
                                              //echo '<br>';
                                              $arr_date[]=$startDate;
                                              $weekdate = $startDate;
                                            }
                                            else{
                                              $weekdate = 0;
                                            }

                                            $diff = date_diff(date_create($startDate),date_create($endDate));
                                            $s = $diff->format("%R%a");
                                            $today_date = date('Y-m-d');
                                          }
                                        }
                                        else{
                                          while ($weekdate <= $last_dur) 
                                          {
                                             
                                            if( $mode == 'Daily')
                                            {

                                              $weekdays= new DateTime($weekdate);
                                              $weekdays->modify('+1day');
                                              $next_day = $weekdays->format('Y-m-d');
                                              $arr_date[]=$next_day;
                                              $weekdate = $next_day;
                                              // echo "1";
                                            }
                                            else if($mode == 'Weekly')
                                            {
                                              $weekdays= new DateTime($weekdate);
                                              $weekdays->modify('+7day');
                                              $next_day = $weekdays->format('Y-m-d');
                                              $arr_date[]=$next_day;
                                              $weekdate = $next_day;
                                            }
                                            else if($mode == 'fortnight')
                                            {

                                              $weekdays= new DateTime($weekdate);
                                              $weekdays->modify('+15day');
                                              $next_day = $weekdays->format('Y-m-d');
                                              $arr_date[]=$next_day;
                                              $weekdate = $next_day;
                                            }
                                            else if($mode == 'Monthly')
                                            {
                                              $weekdays= new DateTime($weekdate);
                                              $weekdays->modify('+1month');
                                              $next_day = $weekdays->format('Y-m-d');
                                              $arr_date[]=$next_day;
                                              $weekdate = $next_day;
                                            }
                                            else if($mode == 'Quaterly')
                                            {
                                              $weekdays= new DateTime($weekdate);
                                              $weekdays->modify('+3month');
                                              $next_day = $weekdays->format('Y-m-d');
                                              $arr_date[]=$next_day;
                                              $weekdate = $next_day;
                                            }
                                            else if($mode == 'Half Yearly')
                                            {
                                              $weekdays= new DateTime($weekdate);
                                              $weekdays->modify('+6month');
                                              $next_day = $weekdays->format('Y-m-d');
                                              $arr_date[]=$next_day;
                                              $weekdate = $next_day;

                                            }
                                            else if($mode== 'Yearly')
                                            {
                                              $weekdays= new DateTime($weekdate);
                                              $weekdays->modify('+12month');
                                              $next_day = $weekdays->format('Y-m-d');
                                              $arr_date[]=$next_day;
                                              $weekdate = $next_day;
                                              // echo "6";
                                            }
                                            else{
                                              $weekdate = 0;
                                            }
                                            $today_date = date('Y-m-d');
                                          }
                                        }
                                        

                                        foreach ($arr_date as $scedule_comp) 
                                        {
                                          if( $scedule_comp < $today_date)
                                          {
                                            // ${"arr" . $mode} = $scedule_comp;
                                            $comp_date_cleaning[] = $scedule_comp; 
                                          }
                                          else if($scedule_comp >= $today_date)
                                          {
                                            $scedule_arr[] = $scedule_comp;
                                          }
                                        }
                                        //print_r($comp_date_cleaning);
                                        echo $count_complete = count($comp_date_cleaning);
                                        $current_scedule= end($comp_date_cleaning);
                                        $complete_date = implode(" ",$comp_date_cleaning);
                                      }
                                    }
                                  }
                                }
                                else
                                {
                                  echo "<p style='color:red;'>Project Maintainance Completion Period is Not Added</p>";
                                }
                              }
                              ?>
                            </td>
                            <!-- <td>
                                <?php
                              // for($i=0; $i<$count_complete; $i++)
                              //    {
                              //        $initial_comp_date = array_values($comp_date_cleaning)[$i];
                              //        $next_comp_date = array_values($comp_date_cleaning)[$i+1];
                              //    $total_cleaning = mysqli_query($con,"SELECT * FROM `resco_cleaning_followup` WHERE `unique_id` = '$fetch_prj->unique' ");
                              //    if(mysqli_num_rows($total_cleaning) > 0)
                              //    {
                              //        echo $cleaning_completed = mysqli_num_rows($total_cleaning);
                              //    }
                              // }
                                ?>
                            </td> -->
                            <td>
                              <?php
                              if(mysqli_num_rows($accept_date)>0)
                              {
                                if(mysqli_num_rows($period)>0)
                                {
                                  if(mysqli_num_rows($mode_data)>0){
                                    echo $scedule_date = array_values($scedule_arr)[0];
                                  }
                                }
                                else
                                {
                                  echo "<p style='color:red;'>Project Maintainance Completion Period is Not Added</p>";
                                }
                              }
                              ?>
                            </td>
                            <td>
                              <?php
                              if(mysqli_num_rows($period)>0)
                              {
                                ?>
                                <!-- <a href="periodwise_clean_report.php?unique=<?php echo $fetch_prj->unique; ?>&p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>&habitat=<?php echo $fetch_prj->unit; ?>&time_comp=<?php echo $complete_date;?>&scedule_date=<?php echo $scedule_date;?>" style="text-decoration:none;" class="btn btn-success btn-xs" id='view' ><b>VIEW</b></a> -->
                                <a href="periodwise_clean_report.php?unique=<?php echo $fetch_prj->unique; ?>&p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>&habitat=<?php echo $fetch_prj->unit; ?>" style="text-decoration:none;" class="btn btn-success btn-xs" id='view' ><b>VIEW</b></a>  
                              <?php
                              }
                              ?>  
                            </td>
                          </tr>
                          <?php
                          $a++;
                          unset($comp_date_cleaning);
                          unset($arr_date);
                          unset($scedule_arr);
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
