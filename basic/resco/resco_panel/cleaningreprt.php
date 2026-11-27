<?php 
require_once('../../auth.php'); 
require_once('../../config.php'); 

require_once('../../config.php'); 
?>
 <!-- 
::Page Nomenclature::

# Module Name: RESCO Module 
# Page Name: periodwise_clean_report.php 
# About Page: shows cleaning report of period wise
        
# Creation By: Manaswini Samantaray 
# Creation Date: 2021-10-27

# Modification By: puja verma
# Modification Date: 2022-8-29

# Linked Page(s): period_wise_cleaning_report.php
# Database Tables: resco_cleaning_followup

-->
<?php
if(isset($_GET['p_id']))
{
  $p_id = $_GET['p_id'];
  $sub_id = $_GET['sub_id'];
  //$completed_dates = $_GET['time_comp'];
  $unique = $_GET['unique'];
  // $scedule_date = $_GET['scedule_date'];
  // $comp_date = explode(" ",$completed_dates);
  // $first_date = array_values($comp_date)[0];
 ?>


<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>RESCO Maintenance : Suryam Group</title>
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
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      </head>
      <script>
        $(document).ready(function() {
          $('#maintain_table').DataTable({
            responsive: true,
            pagingType: "full_numbers",
            //stateSave: true,
            "bDestroy": true,
            // sort:false,
            // searching:false
          });
        });
      </script>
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
              <h4 class="page-header"><b>Cleaning Details</b></h4>
              <span>
                <button onClick='javascript:location.href="periodwise_clean_report.php?unique=<?php echo $unique;?>&p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>&habitat=<?php echo $_GET['habitat'];?>"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;">Back to List</button>
              </span>
            </div>
            <!-- /.col-lg-12 -->
          </div>
          <div class="row">
            <fieldset>
              <legend><h4><b>Information:</b></h4></legend>
              <div class="col-lg-4">
                <label for="project">Project:</label>
                  <?php  
                  $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$p_id."'");
                  $f_prj_name = mysqli_fetch_object($prj_name);
                  echo $f_prj_name->pname; 
                  ?>
              </div>
              <div class="col-lg-4">
                <label for="sub-project">Sub-Project:</label>
                  <?php  
                  $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$sub_id."'");
                  $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                  echo $f_subprj_name->spname; 
                  ?>
              </div>
              <div class="col-lg-4">
                <label for="habitat">Habitat:</label>
                <?php  echo $_GET['habitat'] ;?>
              </div>
              <div class="col-lg-4">
                <label for="unit">Unit:</label>
                <?php  echo "1" ;?>
              </div>
              <?php
              $data = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,w.* FROM prj_project x,prj_subproject y,resco_prjdetails z,resco_assignment w WHERE x.id = y.pid AND z.prj_id = x.id AND z.subprj_id = y.id AND z.unique = w.unique_id AND w.periodic_cleaning ='yes'  AND x.status='1' AND z.status = '1'AND y.status='1' AND x.id='$p_id' AND y.id='$sub_id' AND w.unique_id = '$unique' ");
              $data_result = mysqli_fetch_object($data);
              ?>
              <div class="col-lg-4">
                <label for="assigned_person">Assigned Person:</label>
                <?php   
                $emp_name = mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE `id`='$data_result->cleaning_person_assigned'");
                $fetch_name = mysqli_fetch_object($emp_name);
                echo $fetch_name->fullname; ?>
              </div>
            </fieldset>
            <fieldset>
              <legend><h4><b>Period Information:</h5></4></legend>
              <div class="col-lg-12">
                <div class="panel panel-default" >
                  <!-- /.panel-heading -->
                  <div class="panel-body">
                    <div class="table-responsive">
                      <table class="table table-bordered" id="maintain_table">
                        <thead> 
                          <tr style="background-color:#E5AA70;"> 
                            <!--  <th>Slno</th> -->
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
                          $data1 = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,w.* FROM prj_project x,prj_subproject y,resco_prjdetails z,resco_assignment w WHERE x.id = y.pid AND z.prj_id = x.id AND z.subprj_id = y.id AND z.unique = w.unique_id AND w.periodic_cleaning ='yes'  AND x.status='1' AND z.status = '1'AND y.status='1' AND x.id='$p_id' AND y.id='$sub_id' AND w.unique_id = '$unique' ");
                          while($fetch_prj=mysqli_fetch_object($data1))
                          {
                            $accept_date = mysqli_query($con,"SELECT created_on FROM `resco_accept` WHERE unique_id = '$fetch_prj->unique' AND status='1'");
                            $fetch_date = mysqli_fetch_object($accept_date);
                            if(mysqli_num_rows($accept_date)>0)
                            {
                              $last_date = $fetch_date->created_on; 
                            }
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
                                  $cleaning_date = mysqli_query($con,"SELECT x.* FROM resco_assignment x,resco_prjdetails y WHERE x.unique_id = y.unique AND y.prj_id = '$fetch_prj->xid' AND y.subprj_id = '$fetch_prj->yid' AND y.unit = '$fetch_prj->unit' ORDER BY x.id ASC  ");
                                  if(mysqli_num_rows($cleaning_date)>0)
                                  {
                                    $fetch_cleaningmonth = mysqli_fetch_object($cleaning_date);
                                    //$weekdate = $fetch_cleaningmonth->mode_update;
                                      $over_date = $fetch_cleaningmonth->mode_update;

                                      if($over_date != '')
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
                                      //$weekdate = $up_data->cleaning_month;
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
                                      
                                      if (isset($comp_arr)) 
                                      {
                                        unset($comp_arr);
                                      }
                                      foreach ($arr_date as $scedule_comp) 
                                      {
                                        if( $scedule_comp < $today_date)
                                        {
                                          // ${"arr" . $mode} = $scedule_comp;
                                          //$comp_arr[] = $scedule_comp; 
                                          $comp_date_cleaning[]=$scedule_comp;
                                        }
                                        else if($scedule_comp >= $today_date)
                                        {
                                          $scedule_arr[] = $scedule_comp;
                                        }
                                      }
                                      //print_r($already_comp);
                                      //echo count($comp_date_cleaning);
                                      $periodnot_complt =count($comp_date_cleaning);
                                      $current_scedule1= end($comp_date_cleaning);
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
                          }
                          // $weekdays= new DateTime($current_scedule1);
                          // $weekdays->modify('+1day');
                          // $current_scedule = $weekdays->format('Y-m-d');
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
                          $arr_color = array("#FFFFFF","#F5F5F5");
                          $color_length = sizeof($arr_color); //2
                          $total= sizeof($comp_date);//2
                          //print_r($comp_date);
                          $x=0;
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
                          //   $x++;
                          // }
                          //print_r($result);
                          $result = mysqli_query($con,"SELECT * FROM `resco_cleaning_followup` WHERE `follow_date` BETWEEN '$first_date' AND '$next_date' AND status ='1' AND `unique_id` = '$unique'");      
                          //echo "SELECT * FROM `resco_cleaning_followup` WHERE `follow_date` BETWEEN '$first_date' AND '$next_date' AND status ='1' AND `unique_id` = '$unique'";
                          $value = mysqli_num_rows($result);       
                          //$total_results = mysqli_num_rows($result);
                          $i=1;
                          //echo $comp_date[0];
                          while($fetch=mysqli_fetch_object($result))
                          {
                            //echo "x value" .$x;
                            ?>
                                                           
                            <tr style="background-color: <?php echo $arr_color[$x];?>">
                              <!-- <td><?php echo $i;?></td> -->
                              <td <?php if($i == 1){ ?> rowspan="<?php  echo $value;?>" <?php } else{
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
                                // if($i==1){
                                //   $material2=$fetch->material;
                                // } 
                                // if($fetch->material!=$material2)
                                // {
                                //   $material2=$fetch->material;
                                //   $compqty=0;
                                // }
                                // $compqty += $fetch->comp_qty; 
                                // echo $compqty .' Kw';
                                //echo $sum_qty = $fetch->comp_qty+$fetch->totl_sum_qty .' Kw'; 
                                echo $sum_qty = $fetch->comp_qty+$fetch->totl_sum_qty .' '.$cpty;
                                ?>
                              </td>
                              <td><?php echo $total_qty-$sum_qty .' '.$cpty; //echo $total_qty-$sum_qty .' Kw';?></td>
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
                                    <!-- <li><a href="cleaningdata/<?php //echo $document; ?>" target="_blank"><?php //echo $document; ?></a></li> -->
                                    <li>
                                      <a href="download_anyimg.php?unique_id=<?php echo $fetch->unique_id;?>&&download_fil_id=imageall/cleaningdata/<?php echo $document; ?>"><?php echo $document;?></a>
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
                            //echo $material2;
                            // if($fetch->material!=$material2)
                            // {
                            //   $compqty=0;
                            // }
                            $i++; 
                          }
                          $x++;
                        }
                        ?>
                        </tbody>
                      </table>
                    </div>
                    <!-- /.table-responsive -->
                  </div>
                  <!-- /.panel-body -->
                </div>
              </div>
            </fieldset>
          </div>
        </div>
        <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../../js/metisMenu.min.js"></script>
      <script src="../../js/startmin.js"></script>
    </body>
  </html>
<?php
}
?>

        
