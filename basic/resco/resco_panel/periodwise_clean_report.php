<?php
require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
 <!-- 
::Page Nomenclature::

# Module Name: RESCO Module 
# Page Name: periodwise_clean_report.php 
# About Page: shows cleaning report of period wise
        
# Creation By: Manaswini Samantaray 
# Creation Date: 2021-10-25

# Modification By: puja verma
# Modification Date: 2022-12-03

# Linked Page(s): habitat_wise_cleaning_report.php,cleaningreport.php
# Database Tables: resco_cleaning_followup

-->
<?php
if(isset($_GET['p_id']))
{
  $p_id = $_GET['p_id'];
  $sub_id = $_GET['sub_id'];
  //$completed_dates = $_GET['time_comp'];
  $unique = $_GET['unique'];
  //$scedule_date = $_GET['scedule_date'];
  // $comp_date = explode(" ",$completed_dates);
  // $first_date = array_values($comp_date)[0];
  $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,w.* FROM prj_project x,prj_subproject y,resco_prjdetails z,resco_assignment w WHERE x.id = y.pid AND z.prj_id = x.id AND z.subprj_id = y.id AND z.unique = w.unique_id AND w.periodic_cleaning ='yes'  AND x.status='1' AND z.status = '1'AND y.status='1' AND x.id ='$p_id' AND y.id = '$sub_id' AND w.unique_id='$unique' ");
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

      <!-- DATETIMEPICKER CDNs -->
      <script>
      $(document).ready(function() { 
        startclock ();
      })
      </script>
      <!-- <script type="text/javascript">

      function getPic()
      {
         var select_search = document.getElementById('select_search').value;
         if(select_search == '1')
         {

           // $('#spname').datetimepicker();
           showDate();
         }
         else if(select_search == '2')
         {
          $('#ldt').load('datefeild.php').fadeIn('fast');
         }
         else
         {
          //alert(select_search);
         $('#ldt').load('txtfeild.php').fadeIn('fast');
         }
      }
      function showDate()
      {
          $('#spname').datetimepicker({

              format:'YYYY-MM-DD',

              widgetPositioning:{
                  horizontal: 'auto',
                  vertical: 'bottom'

              }
          });
      }
      </script> -->
      <script>
        $(function(){
          $('#showtxt').show();
            $('#cleandt1').hide();
            $('#dtshow').hide();
          $('#select_search').change(function(){
            var select_search = $('#select_search').val();
            if(select_search== '1'){
              $('#cleandt1').show();
              $('#showtxt').hide();
              $('#dtshow').hide();
            }
            else if(select_search== '2'){
              $('#dtshow').show();
              $('#showtxt').hide();
              $('#cleandt1').hide();
            }
            else{
              $('#showtxt').show();
              $('#cleandt1').hide();
              $('#dtshow').hide();
            }
          });
        });
      </script>
      <script>
        $(document).ready(function() { 
          $('#spname_first, #spname_last,#cleandt').datetimepicker({
            format:'YYYY-MM-DD',
            widgetPositioning:{
              horizontal: 'auto',
              vertical: 'bottom'
            }
          });
        });
      </script>
      <script>
        $(document).ready(function() {
          $('#maintain_table').DataTable({
              responsive: true,
              pagingType: "full_numbers",
              //stateSave: true,
              "bDestroy": true,
              sort:false,
              searching:false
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
              <h4 class="page-header">Period Wise Cleaning Report</h4>
            </div>
            <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->
          <div class="row">
            <span>
              <button onClick='javascript:location.href="habitat_wise_cleaning_report.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;">Back to List</button>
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
              <div class="col-lg-6">
                <label for="habitat">Habitat:</label> 
                  <?php 
                  echo $habitat_name = $_GET['habitat'];
                 ?>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-12">
                <div class="panel panel-default">
                  <div class="panel-heading" style="height:50px;">
                    <!--   <div class="row"> -->
                    <span>
                      <form name="text_search" method="GET">
                        <div class="col-lg-3">
                          <input type="hidden" name="unique" id="unique" value="<?php echo $unique;?>">
                          <input type="hidden" name="p_id" id="p_id" value="<?php echo $p_id;?>">
                          <input type="hidden" name="sub_id" id="sub_id" value="<?php echo $sub_id;?>">
                          <input type="hidden" name="habitat" id="habitat" value="<?php echo $habitat_name;?>">
                          <input type="hidden" name="time_comp" id="time_comp" value="<?php echo $completed_dates;?>">
                          <input type="hidden" name="scedule_date" id="scedule_date" value="<?php echo $scedule_date;?>">
                          <select  name="select_search"  id="select_search" class="form-control">
                          <option value =''>--select by search--</option>
                          <option value="1">Clean Date</option>
                          <!-- <option value = "2">Period</option> -->
                          <option value = "3">Material</option>
                          <option value = "4">Total Qty</option>
                          <option value = "5">QTY Cleaned</option>
                          <option value="6">Pending Qty</option>
                          </select>
                        </div>
                        <div class="col-lg-3" id="showtxt">
                          <input type='text' name='spname' placeholder='Search Asset-Name' autocomplete="off"  class="form-control">
                        </div>
                        <div class="col-lg-3" id="cleandt1">
                          <input type='text' name='cleandt' placeholder='Search Clean Date'  id="cleandt" autocomplete="off"  class="form-control">
                        </div>
                        <div class="col-lg-3" id="dtshow">
                          <div class="col-lg-6">
                            <input type='text' id="spname_first" name='spname_first' placeholder='Period-start' autocomplete="off" class="form-control" >
                          </div>
                          <div class="col-lg-6">
                            <input type='text' id="spname_last" name='spname_last' placeholder='Period-end' autocomplete="off" class="form-control" >
                          </div>
                        </div>
                        <!--   <div class="col-lg-4" style="float: right;"> -->
                        <div class="col-lg-2" >
                          <input type='submit' name="submitnm" id="submitnm" style="margin-left: 5px;" value='Search' class="btn btn-success" >
                          <!--   </div> -->
                        </div>
                      </form>
                      <div class="col-lg-2">
                        <?php 
                        if(isset($_GET['submitnm']))
                        { // Show Only if Search Action Performed ?>
                          <button onClick='javascript:location.href="periodwise_clean_report.php?unique=<?php echo $unique;?>&p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>&habitat=<?php echo $habitat_name;?>"' class="btn btn-primary">Refresh</button>
                        <?php 
                        } ?>
                      </div>
                    </span>               
                  </div>
                  <!-- /.panel-heading -->
                  <div class="panel-body">
                    <div class="table-responsive">
                      <table class="table table-bordered" id="maintain_table">
                        <thead> 
                          <tr style="background-color:#E5AA70;"> 
                            <th>SLNO.</th>
                            <th>Clean Date</th>
                            <th>Period</th>
                            <th>Material</th>
                            <th>Total QTY</th>
                            <th>QTY Cleaned</th>
                            <!--  <th>No.Of Clean Done</th> -->
                            <th>Pending Qty</th>
                            <th>Cleaning Photo/Vedio</th>
                            <th>Details</th>
                            <th>View</th>
                          </tr> 
                        </thead> 
                      <tbody>

                        <?php 
                        while($fetch_prj=mysqli_fetch_object($result))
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
                        // echo $limit;
                        //print_r($comp_date);
                        $x=0;
                        // $k = $limit;
                        // $i=1;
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
                          //print_r($result);
                          if(isset($_GET['submitnm'])) // For Search
                          {
                            $search = $_GET['select_search'];
                            if($search == 1)
                            {
                              $spname = mysqli_real_escape_string($con,$_GET['cleandt']);
                              $result = mysqli_query($con,"SELECT *,`material` as xmaterial FROM `resco_cleaning_followup` WHERE `follow_date`='$spname' AND`follow_date` BETWEEN '$first_date' AND '$next_date' AND status ='1' AND `unique_id` = '$unique'");  

                              $value = mysqli_num_rows($result);
                            }
                            else if($search == 2)
                            {
                              $first_date = mysqli_real_escape_string($con,$_GET['spname_first']);
                              $next_date = mysqli_real_escape_string($con,$_GET['spname_last']);
                              $result = mysqli_query($con,"SELECT *,`material` as xmaterial FROM `resco_cleaning_followup` WHERE `follow_date` BETWEEN '$first_date' AND '$next_date' AND status ='1' AND `unique_id` = '$unique' ");  
                              $value = mysqli_num_rows($result);       
                              
                            }
                            else if($search == 3)
                            {

                              $spname = mysqli_real_escape_string($con,$_GET['spname']);
                              $result = mysqli_query($con,"SELECT x.*,y.*,x.material as xmaterial FROM resco_cleaning_followup x,resco_prj_material y WHERE x.material = y.id AND y.material LIKE '%$spname%'  AND x.follow_date BETWEEN '$first_date' AND '$next_date' AND x.status ='1' AND x.unique_id = '$unique' ");  
                              
                              $value = mysqli_num_rows($result);       
                            }
                            else if($search == 4)
                            {
                              $spname = mysqli_real_escape_string($con,$_GET['spname']);
                              $result = mysqli_query($con,"SELECT *,`material` as xmaterial FROM `resco_cleaning_followup` WHERE `qty`='$spname'AND`follow_date` BETWEEN '$first_date' AND '$next_date' AND status ='1' AND `unique_id` = '$unique'");  

                              $value = mysqli_num_rows($result);

                            }
                            else if($search == 5)
                            {
                              $spname = mysqli_real_escape_string($con,$_GET['spname']);
                              $result = mysqli_query($con,"SELECT *,`material` as xmaterial FROM `resco_cleaning_followup` WHERE `comp_qty`='$spname'AND`follow_date` BETWEEN '$first_date' AND '$next_date' AND status ='1' AND `unique_id` = '$unique' ");  

                              $value = mysqli_num_rows($result);
                            }
                            else if($search == 6)
                            {
                              $spname = mysqli_real_escape_string($con,$_GET['spname']);
                              $rest = mysqli_query($con,"SELECT *,`material` as xmaterial FROM `resco_cleaning_followup` WHERE `follow_date` BETWEEN '$first_date' AND '$next_date' AND status ='1' AND `unique_id` = '$unique'");
                              while($rest_data = mysqli_fetch_object($rest))
                              {
                                $total_qty = $rest_data->qty;
                                $comp_qty = $rest_data->comp_qty;
                                $pending = $total_qty - $comp_qty;
                                if($pending == $spname)
                                {
                                  $result = mysqli_query($con,"SELECT *,`material` as xmaterial FROM `resco_cleaning_followup` WHERE `follow_date` BETWEEN '$first_date' AND '$next_date' AND status ='1' AND `unique_id` = '$unique' AND `qty`='$rest_data->qty' AND `comp_qty`='$rest_data->comp_qty'");  

                                  $value = mysqli_num_rows($result); 
                                }

                              }
                            }
                          }    
                          else{   

                            $result = mysqli_query($con,"SELECT *,`material` as xmaterial FROM `resco_cleaning_followup` WHERE ((`follow_date` BETWEEN '$first_date' AND '$next_date') OR (`follow_date` BETWEEN '$next_date' AND '$first_date')) AND status ='1' AND `unique_id` = '$unique'  ");  
                     
                            $value = mysqli_num_rows($result);       
                          }
                          //$total_results = mysqli_num_rows($result);
                          $i=1;
                          //echo $comp_date[0];
                          if(isset($result))
                          {
                            // if(!isset($_GET['spname']) || isset())
                            // {
                            // if ($a == $limit) {
                            //       break;
                            //     }
                            //   }
                            while($fetch=mysqli_fetch_object($result))
                            {
                              //echo "hyy".$m;
                              ?>
                              <tr style="background-color: <?php echo $arr_color[$x];?>">
                                <td><?php echo $i;?></td> 

                                <td>
                                    <?php echo $fetch->follow_date;?>
                                </td> 
                                <td <?php if($i == 1){ ?> rowspan="<?php  echo $value;?>" <?php } else{
                                    ?> style="display:none;" <?php

                                  } ?>> <?php echo $first_date." to ".$next_date;?></td>
                                               <td>
                                    <?php
                                   $material = mysqli_query($con,"SELECT * FROM `resco_prj_material` WHERE `id`='$fetch->xmaterial'");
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
                                <td>
                                  <?php echo $total_qty-$sum_qty .' '.$cpty; //echo $total_qty-$sum_qty .' Kw'; ?>
                                </td>
                                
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
                                      <li><a href="cleaningdata/<?php echo $document; ?>" target="_blank"><?php echo $document; ?></a></li>
                                      <?php
                                      }
                                    
                                    }
                                    else{
                                      echo  "<li><b>No Updates Available</b></li>";
                                    }
                                    ?>
                                  </ul> 
                                </td>
                                <td>
                                  <?php echo $fetch->notes;?>
                                </td>
                                <td> 
                                  <a href="cleaningreprt.php?unique=<?php echo $unique; ?>&p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>&habitat=<?php echo $habitat_name; ?>" style="text-decoration:none;" class="btn btn-success btn-xs" id='view' ><b>VIEW</b></a>
                                </td>
                              </tr>
                              <?php
                              $i++; 
                            }
                          }
                                        
                          $x++;

                          unset($qty_arr);  
                                    
                        }
                        ?>
                        <?php // Error Message For Record Not Found.
                          if(isset($Error_message))
                          {
                            echo "<tr align='center'><td colspan='12'> $Error_message </td></tr>";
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
