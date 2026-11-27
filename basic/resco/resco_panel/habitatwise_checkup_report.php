<?php
  require_once('../../auth.php');
  require_once('../../config.php'); 
?>
<!-- 
::Page Nomenclature::

# Module Name: RESCO Module
# Page Name: cleaning_admin_view.php <self page name>
# About Page: This page is used for listing cleaning details for admin.
        
# Creation By: Manaswini Samantaray 
# Creation Date: 2021-08-16 <page creation date>

# Modification By: PUJA VERMA
# Modification Date: 29-8-2022

# Linked Page(s): cleaning_scedule.php
# Database Tables: resco_cleaning_followup

-->
<?php
if(isset($_GET['unique']))
{
  $unique = $_GET['unique'];
  $p_id=$_GET['p_id'];
  $sub_id=$_GET['sub_id'];
  $arr_admin = array("330","74","2","215","574");
?>


<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>RESCO Habitat Wise Checkup Schedule : Suryam Group</title>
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
      <script>
        $(function(){
          $('#showtxt').show();
            $('#dtshow').hide();
          $('#select_search').change(function(){
            var select_search = $('#select_search').val();
            if(select_search== '1'){
              $('#showtxt').show();
              $('#dtshow').hide();
            }
            else if(select_search== '2'){
              $('#dtshow').show();
              $('#showtxt').hide();
            }
            else{
              $('#showtxt').show();
              $('#dtshow').hide();
            }
          });
        });
      </script>
      <script>
        $(document).ready(function() { 
          $('#assign_dt').datetimepicker({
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
            "bDestroy": true,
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
              <h4 class="page-header">Habitat Wise Checkup Schedule</h4>
              <!--  <span><button onClick='javascript:location.href="cmc_material.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right; margin-bottom: 20px;">Back to List</button>
              </span> --> 
            </div>
            <!-- /.col-lg-12 -->
            <div class="col-lg-12">
              <div class="col-lg-3">
                <?php
                if (!in_array($_SESSION['ERP_SESS_ID'], $arr_admin)) 
                {
                  ?>
                  <label for='Project'><b>Assigned Operator:</b></label>
                  <?php
                  $assign_name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`='".$_SESSION['ERP_SESS_ID']."' AND `status` = '1'");
                  if(mysqli_num_rows($assign_name)>0)
                  {
                    $fetch_name=mysqli_fetch_object($assign_name);
                    echo $fetch_name->fullname;
                  }
                }
                ?>
              </div>
            </div> 
          </div>
          <fieldset>
            <?php
            // $period = mysqli_query($con,"SELECT * FROM resco_valuation_add WHERE `project_id`='$p_id' AND `subproject_id` = '$sub_id'");
            // if(mysqli_num_rows($period)>0)
            // {
            //   if(isset($_GET['spname']) && isset($_GET['select_search']))
            //   {
            //     $select = $_GET['select_search'];
            //     $spname = $_GET['spname'];
            //     if($select != '' && $spname != '')
            //     {
                  ?>
                  <!-- <a href="download_habitatcheckup.php?p_id=<?php echo $_GET['p_id']; ?>&sub_id=<?php echo $_GET['sub_id'];?>&select_search=<?php echo $select;?>&spname=<?php echo $spname;?>" class="btn btn-primary" style="text-decoration:none;float: right; margin-bottom: 5px;"><b>Download</b></a> -->
                <?php
                // } 
                // else
                // {
                ?>
                <!-- <a href="download_habitatcheckup.php?p_id=<?php echo $_GET['p_id']; ?>&sub_id=<?php echo $_GET['sub_id'];?>" class="btn btn-primary" style="text-decoration:none;float: right; margin-bottom: 5px;"><b>Download</b></a> -->
                <?php
              //   }
              // }
              // else
              // {
                ?>
               <!--  <a href="download_habitatcheckup.php?p_id=<?php echo $_GET['p_id']; ?>&sub_id=<?php echo $_GET['sub_id'];?>" class="btn btn-primary" style="text-decoration:none;float: right; margin-bottom: 5px;"><b>Download</b></a> -->
                <?php
            //   }
            // }
            ?>
            <span style="float: right; margin-bottom: 5px;">
              <form method="post" class="form-inline" action="download_habitatcheckup.php" >
                <?php if((isset($_GET['spname']) || isset($_GET['assign_dt'])) && isset($_GET['select_search'])){ ?>
                <input type="hidden" name="spname" value="<?php echo $_GET['spname']; ?>">
                <input type="hidden" name="assign_dt" value="<?php echo $_GET['assign_dt']; ?>">
                <input type="hidden" name="select_search" value="<?php echo $_GET['select_search']; ?>">
                <?php } ?>
                <input type="hidden" name="unique" id="unique" value="<?php echo $unique;?>">
                <input type="hidden" name="p_id" id="p_id" value="<?php echo $p_id;?>">
                <input type="hidden" name="sub_id" id="sub_id" value="<?php echo $sub_id;?>">
                <input type="submit" name="smtdown_report" value="Download" class="btn btn-primary">
              </form>
            </span>
            <span>
              <button onClick='javascript:location.href="project_checkup_report_operator.php?unique=<?php echo $unique;?>"' class="btn btn-warning" style="float: right; margin-right: 5px;margin-bottom: 10px;">Back to List</button>
            </span>
          </fieldset>
          <!-- /.row -->
          <div class="row">
            <!-- Body Starts Here -->    
            <div class="col-lg-12">
              <div class="panel panel-default">
                <div class="panel-heading" style="height:50px;">
                  <form name="text_search" method="GET">
                    <input type="hidden" name="unique" id="unique" value="<?php echo $unique;?>">
                    <input type="hidden" name="p_id" id="p_id" value="<?php echo $_GET['p_id'];?>">
                    <input type="hidden" name="sub_id" id="sub_id" value="<?php echo $_GET['sub_id'];?>">
                    <span style="float:right;">
                      <div class="col-lg-3">
                        <select  name="select_search" id="select_search" class="form-control">
                          <option value=''>--select by search--</option>
                          <option value="1">Habitat</option>
                          <option value = "2">Assigned-Date</option>
                        </select>
                      </div>
                      <div class="col-lg-5" id="showtxt">
                        <input type='text' name='spname' placeholder='Search Asset-Name' autocomplete="off"  class="form-control">
                      </div>
                      <div class="col-lg-5" id="dtshow">
                        <input type='text' name='assign_dt' placeholder='Search Assigned Date'  id="assign_dt" autocomplete="off"  class="form-control">
                      </div>
                      <div class="col-lg-2" >
                        <input type='submit' name="submitnm" id="submitnm" value='Search' class="btn btn-success" >
                      </div>
                      <div class="col-lg-2">
                        <?php 
                        if(isset($_GET['submitnm']))    
                        { // Show Only if Search Action Performed 
                          ?>
                          <button onClick='javascript:location.href="habitatwise_checkup_report.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>&unique=<?php echo $unique;?>"' class="btn btn-primary">Refresh</button>
                        <?php 
                        } ?>
                      </div>
                    </span>
                  </form>
                </div>  
                <!-- /.panel-heading -->
                <div class="panel-body">
                  <div class="table-responsive">
                    <table class="table table-striped" id="maintain_table">
                      <thead> 
                        <tr> 
                          <th>SlNO</th>
                          <!--<th>Project</th>
                          <th>SubProject</th> -->
                          <th>Habitat</th>
                          <th>Unit</th>
                          <th>Assigned Date</th>
                          <th>Period Complete</th>
                          <th  style="display: none;">Cleaning Completed</th>
                          <th>Scedule Date</th>
                          <th>Complete</th>
                          <th>Pending</th>
                          <th>View</th>
                          <!--  <th>Assigned</th> -->
                        </tr> 
                      </thead> 
                      <tbody>
                        <?php
                        if(isset($_GET['submitnm'])) // For Search
                        {
                          $search = $_GET['select_search'];
                          if($search == 1)
                          {
                            $spname = mysqli_real_escape_string($con,$_GET['spname']);
                            $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,w.*,w.unique_id as wunique FROM prj_project x,prj_subproject y,resco_prjdetails z,resco_assignment w WHERE x.id = y.pid AND z.prj_id = x.id AND z.subprj_id = y.id AND z.unique = w.unique_id AND x.id='$p_id' AND y.id = '$sub_id' AND w.checkup_cleaning ='yes'  AND x.status='1' AND z.status = '1'AND y.status='1' AND z.unit LIKE '%$spname%' ORDER BY x.id ASC");
                          }
                          else if($search == 2)
                          {
                            $assign_dt = mysqli_real_escape_string($con,$_GET['assign_dt']);
                            $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,w.*,w.unique_id as wunique FROM prj_project x,prj_subproject y,resco_prjdetails z,resco_assignment w WHERE x.id = y.pid AND z.prj_id = x.id AND z.subprj_id = y.id AND z.unique = w.unique_id AND x.id='$p_id' AND y.id = '$sub_id' AND w.checkup_cleaning ='yes'  AND x.status='1' AND z.status = '1'AND y.status='1' AND w.month_checkup='$assign_dt' ORDER BY x.id ASC");
                          }
                        }
                        else
                        {
                          $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,w.*,w.unique_id as wunique FROM prj_project x,prj_subproject y,resco_prjdetails z,resco_assignment w WHERE x.id = y.pid AND z.prj_id = x.id AND z.subprj_id = y.id AND z.unique = w.unique_id AND w.checkup_cleaning ='yes' AND x.id='$p_id' AND y.id = '$sub_id'  AND x.status='1' AND z.status = '1'AND y.status='1' ORDER BY x.id ASC");
                        }
                        $a=1; 
                        while($fetch_prj=mysqli_fetch_object($result))
                        {
                          ?>
                          <tr>
                            <td><?php echo $a; ?></td>
                            <!-- <td>
                              <?php 
                              // $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '$fetch_prj->xid' AND status='1'");
                              // $f_prj_name = mysqli_fetch_object($prj_name);
                              // echo $f_prj_name->pname; ?>
                            </td>
                            <td>
                              <?php  
                              // $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '$fetch_prj->yid' AND status='1'");
                              //  $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                              //  echo $f_subprj_name->spname; ?>
                            </td> -->
                            <td><?php echo $fetch_prj->unit; ?></td>
                            <td><?php echo"1";?></td>
                              <?php
                              $accept_date = mysqli_query($con,"SELECT created_on FROM `resco_accept` WHERE unique_id = '$fetch_prj->unique' AND status='1'");
                               
                              $fetch_date = mysqli_fetch_object($accept_date);
                              ?>
                            <td>
                              <?php 
                              if(mysqli_num_rows($accept_date)>0)
                              {
                                $last_date = $fetch_date->created_on; 
                              }
                                echo $fetch_prj->month_checkup;
                              ?>
                            </td>
                            <td>
                              <?php
                               $value_period = mysqli_query($con,"SELECT * FROM prj_valuation WHERE `project_id`='$fetch_prj->xid' AND `subprj_id` = '$fetch_prj->yid'");
                              if(mysqli_num_rows($value_period)>0)
                              {
                              // echo "hyyy";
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
                                    $cleaning_date = mysqli_query($con,"SELECT x.* FROM resco_assignment x,resco_prjdetails y WHERE x.unique_id = y.unique AND y.prj_id = '$fetch_prj->xid' AND y.subprj_id = '$fetch_prj->yid' AND y.unit = '$fetch_prj->unit'  ORDER BY x.id ASC LIMIT 1 ");
                                    if(mysqli_num_rows($cleaning_date)>0)
                                    {
                                      $fetch_cleaningmonth = mysqli_fetch_object($cleaning_date);
                                      $over_date = $fetch_cleaningmonth->mode_update_chkup;
                                      if($over_date != ' ')
                                      {
                                        $comp_date_cleaning = explode(" ", $over_date);
                                       //print_r($comp_date_cleaning);
                                        $weekdate = end($comp_date_cleaning);
                                      }
                                      else
                                      {
                                         $weekdate = $fetch_cleaningmonth->month_checkup;
                                         $comp_date_cleaning = array();
                                      }
                                      $mode = $fetch_cleaningmonth->mode_checkup;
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
                                        while ($weekdate <= $last_dur) 
                                        {
                                          //echo $weekdate; 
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
                                        echo $total_period = count($comp_date_cleaning);
                                        $current_scedule= end($comp_date_cleaning);
                                        $complete_date = implode(" ",$comp_date_cleaning);

                                      }
                                    }
                                  }
                                  //assiment_period over
                                }
                                else
                                {
                                  echo "<p style='color:red;'>Project Maintainance Completion Period is Not Added</p>";
                                }
                              }
                              ?>
                            </td>
                            <td  style="display: none;"></td>
                            <td>
                              <?php
                              if(mysqli_num_rows($period)>0)
                              {
                                if(mysqli_num_rows($mode_data)>0)
                                {
                                  echo $scedule_date = array_values($scedule_arr)[0];
                                }
                              }
                              ?>
                            </td>
                            <td>
                              <?php
                              if(mysqli_num_rows($period)>0)
                              {
                                if(mysqli_num_rows($mode_data)>0)
                                {
                                  $total= sizeof($comp_date_cleaning);
                                  if($total != 0)
                                  {
                                    for($a=0; $a < $total; $a++)
                                    {
                                      $first_date = array_values($comp_date_cleaning)[$a];
                                      if(($a + 1) == $total)
                                      {
                                          $next_date = $current_scedule;
                                      }
                                      else{
                                        $next_date = array_values($comp_date_cleaning)[$a+1];
                                      }

                                      $completed = mysqli_query($con,"SELECT count(*) as `num` FROM `resco_checkup_followup` WHERE `follow_date` BETWEEN '$first_date' AND '$next_date'  AND status ='1' AND `unique_id` = '$fetch_prj->unique'");

                                      $b =1;
                                      if(mysqli_num_rows($completed)>0)
                                      {
                                        $total_complete = mysqli_fetch_object($completed);
                                        echo $comp = $total_complete->num;
                                      }
                                      else
                                      {
                                        echo $comp = 0;
                                      }
                                    }
                                  }
                                  else
                                  {
                                    echo $comp = 0;
                                  }
                                }
                              }  
                              ?>                            
                            </td>
                            <td>
                              <?php
                              if(mysqli_num_rows($period)>0)
                              {
                                if(mysqli_num_rows($mode_data)>0)
                                {
                                  echo $pending = $total_period - $comp;
                                }
                              }
                              ?>
                            </td>
                            <td>
                              <?php 
                              if(mysqli_num_rows($period)>0)
                              {
                                if(mysqli_num_rows($mode_data)>0)
                                {  
                                  ?>   
                                  <!-- <a href="checkupreportview.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>&unique=<?php echo $fetch_prj->wunique; ?>&weekdate=<?php echo  $fetch_cleaningmonth->cleaning_month?>&last_dur=<?php echo $last_dur;?>&schedule_date=<?php echo $scedule_date; ?>&time_comp=<?php echo $complete_date; ?>&current_scedule=<?php echo $current_scedule;?>" style="text-decoration:none;" class="btn btn-primary btn-xs" id='update' ><b>View</b></a> -->
                                  <a href="checkupreportview.php?unique=<?php echo $fetch_prj->wunique; ?>&p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>" style="text-decoration:none;" class="btn btn-primary btn-xs" id='update' ><b>View</b></a>
                                <?php
                                }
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
