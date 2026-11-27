<?php
require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php require_once('../../config.php'); ?>
 <!-- 
::Page Nomenclature::

# Module Name: RESCO Module 
# Page Name: Cleaning_module.php 
# About Page: cleaning report of a module
        
# Creation By: Manaswini Samantaray 
# Creation Date: 2021-11-26

# Modification By: Manaswini Samantaray
# Modification Date: 2021-12-13

# Linked Page(s): 
# Database Tables: resco_cleaning_followup,resco_prj_material

-->
  <?php
    $p_id = $_GET['p_id'];
    $sub_id = $_GET['sub_id'];
    $matril_id = $_GET['matril_id'];
    $unique = $_GET['unique'];
    $habitat = $_GET['habitat'];
    $material = $_GET['material'];
  ?>
<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>RESCO Cleaning Module : Suryam Group</title>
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
                <h4 class="page-header"> Cleaning Report</h4>
            </div>
            <!-- /.col-lg-12 -->
            </div>
          <!-- /.row -->
          <div class="row">
            <span>
              <button onClick='javascript:location.href="cleaning_module.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;">Back to List</button>
            </span>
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
                <label for="habitat">Habitat:</label> 
                <?php 

                echo $habitat_name = $_GET['habitat'];
                ?>
              </div>
              <div class="col-lg-6">
                <label for="material">Material:</label> 
                <?php 

                echo $material_name = $_GET['material'] ;
                ?>
              </div>
            </div>
          </div>
          <div class="row">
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
                          <th>Material</th>
                          <th>Assigned Person</th>
                          <!--  <th>No.Of Clean Done</th> -->
                          <th>No.Of Periods Comp</th>
                          <th>No.Of Clean Done</th>
                          <th>Next Due</th>
                          <th>Operation</th>
                        </tr> 
                      </thead> 
                      <tbody>
                      <?php
                      $emp_id = $_SESSION['ERP_SESS_ID'];
                      $get_dtls = mysqli_query($con,"SELECT * FROM resco_prj_material WHERE mat_unique='".$_GET['matril_id']."'"); 
                      $ftch =mysqli_fetch_object($get_dtls) ;
                      $ftch->id;

                      $result = mysqli_query($con,"SELECT x.*, y.* FROM resco_prj_material x,resco_assignment y, resco_cleaning_followup z WHERE x.unique = y.unique_id AND x.module = 'YES' AND x.id = z.material AND y.periodic_cleaning = 'yes' AND x.status = '1' AND y.status = '1' AND x.id='$ftch->id' GROUP BY x.material");
                      //echo "SELECT x.*, y.* FROM resco_prj_material x,resco_assignment y WHERE x.unique = y.unique_id AND x.module = 'YES' AND y.cleaning_person_assigned = '$emp_id' AND y.periodic_cleaning = 'yes' AND x.status = '1' AND y.status = '1' ORDER BY x.id ASC";
                                           
                                         
                      $a=1; 
                      while($fetch_prj=mysqli_fetch_object($result))
                      {
                        //echo $fetch_prj->duratn;
                        ?>
                         <tr>
                          <td><?php echo $a;?></td>
                          <td><?php echo $fetch_prj->bms; ?></td>
                          <td><?php echo "1"; ?></td>
                          <td><?php echo $fetch_prj->material;?></td>
                          <td>
                            <?php 
                            $emp_name = mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE `id`='$fetch_prj->cleaning_person_assigned'");
                            $fetch_name = mysqli_fetch_object($emp_name);
                            echo $fetch_name->fullname;?></td>
                          <td>
                            <?php
                            //$fetch_cleaningmonth = mysqli_fetch_object($cleaning_date);
                            //****************old start**************//
                            //$over_date = $fetch_prj->mode_update;

                            // $comp_date_cleaning = explode(" ", $over_date);
                            // //print_r($comp_date_cleaning);
                            // $weekdate = end($comp_date_cleaning);
                            //****************old end**************//

                            //******************************//
                            //$weekdate = '';
                            $over_date = $fetch_prj->mode_update;
                            if($over_date != '')
                            {
                              $comp_date_cleaning = explode(" ", $over_date);
                              // print_r($comp_date_cleaning);
                              $weekdate = end($comp_date_cleaning);
                            }
                            else
                            {
                              $comp_date_cleaning = array();
                              $weekdate = $fetch_prj->cleaning_month;
                            }
                            //******************************//

                            $mode = $fetch_prj->mode_cleaning;
                            if($weekdate != '')
                            {
                              $accept_date = mysqli_query($con,"SELECT created_on FROM `resco_accept` WHERE unique_id = '$fetch_prj->unique' AND status='1'");
                           
                              $fetch_date = mysqli_fetch_object($accept_date);
                              if(mysqli_num_rows($accept_date)>0)
                              {
                                $last_date = $fetch_date->created_on; 
                              }    
                              $period = mysqli_query($con,"SELECT * FROM resco_valuation_add WHERE `project_id`='$fetch_prj->prj_id' AND `subproject_id` = '$fetch_prj->subprj_id'");
                              // echo "SELECT * FROM resco_valuation_add WHERE `project_id`='fetch_prj->prj_id' AND `subproject_id` = 'fetch_prj->subprj_id'"; 
                              if(mysqli_num_rows($period)>0)
                              {   
                                $fetch_mode = mysqli_fetch_object($period);
                                $duration = $fetch_mode->resco_per;
                              }
                              else
                              {
                              $duration = '0';
                              echo "<p style='color:red;'>Project Maintainance Completion Period is Not Added</p>";
                              }
                              if($duration != '0')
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
                                    
                                    $startDate =  date('Y-m-d', strtotime($startDate. ' +'.$fetch_prj->duratn.' days'));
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
                                else
                                {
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

                            ?>
                          </td>
                          <td>
                            <?php
                            if(mysqli_num_rows($period)>0)
                            {  
                              $total= sizeof($comp_date_cleaning);
                            
                              for($w=0; $w < $total; $w++)
                              {
                                $first_date = array_values($comp_date_cleaning)[$w];

                                if(($w + 1) == $total)
                                {
                                  $next_date = $current_scedule;
                                }
                                else{
                                  $next_date = array_values($comp_date_cleaning)[$w+1];
                                }

                                $completed = mysqli_query($con,"SELECT x.*,x.material as xmaterial FROM resco_cleaning_followup x, resco_prj_material y WHERE x.unique_id=y.unique AND y.module='YES' AND y.id = x.material AND x.status ='1' AND x.unique_id = '$fetch_prj->unique' AND x.material='$ftch->id'");

                             
                                if(mysqli_num_rows($completed)>1)
                                {
                                  $b =1;
                                   $b +=  $b; 
                                   
                                    
                                }
                                else
                                {
                                   $b =1;
                                }
                             
                              }
                              echo $comp = $b;
                            }
                            else
                            {
                              echo "<p style='color:red;'>Project Maintainance Completion Period is Not Added</p>";
                            }
                           ?>                            
                          </td>
                          <td>
                            <?php 
                            if(mysqli_num_rows($period)>0)
                            {  
                              echo $scedule_date = array_values($scedule_arr)[0]; 
                            }
                            else
                            {
                              echo "<p style='color:red;'>Project Maintainance Completion Period is Not Added</p>";
                            }
                            ?>
                          </td>
                          <td> 
                              <?php if(mysqli_num_rows($period)>0)
                                {  
                                  ?>
                            <a href="cleaning_report_periodwise.php?unique=<?php echo $fetch_prj->unique; ?>&p_id=<?php echo $fetch_prj->prj_id;?>&sub_id=<?php echo $fetch_prj->subprj_id;?>&habitat=<?php echo $fetch_prj->bms; ?>&time_comp=<?php echo $complete_date;?>&scedule_date=<?php echo $scedule_date;?>&material=<?php echo $fetch_prj->material;?>" style="text-decoration:none;" class="btn btn-success btn-xs" id='view' ><b>VIEW</b></a>
                            <?php
                          }
                            ?>

                          </td>
                            
                       </tr>
                           <?php
                           $a++;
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

