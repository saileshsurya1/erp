<?php 
  require_once('../../auth.php'); 
  require_once('../../config.php'); 
?>
<?php
if(isset($_GET['p_id']))
{
  $p_id = $_GET['p_id'];
  $sub_id = $_GET['sub_id'];
  $bms = $_GET['bms'];
  $unique = $_GET['unique'];
  $comp_date = $_GET['comp'];
  $today = date("y-m-d");
  ?>
<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title> View Resco Details  : Suryam Group</title>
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
      <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
      <![endif]-->
      <!-- jQuery -->
      <script src="../../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../../js/bootstrap.min.js"></script>

      <link rel="shortcut icon" href="../../images/favicon.png" />

      <!-- Calendar -->
      <!-- <script type="text/javascript" src="../../calendar/datepicker.js"></script>
      <link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css"/> -->
      <!-- //Calendar -->

      <!-- Used For Auto Typing Search -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />    
      <!-- // Used For Auto Typing Search-->    
      <!--Clock-->
      <script src="../../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

      <!-- DATETIMEPICKER CDNs -->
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
              <h4 class="page-header" style="font-weight: bolder; color: #900c09; text-align: center;">Resco Project Details</h4>
              <span>
                <button onClick='javascript:location.href="deetail_listing.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>"' class="btn btn-warning" style="font-weight: bold; float: right;">Back to List</button>
              </span>
              <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
              <?php if(isset($msgel)) { echo "<i style=color:#D71313;>".$msgel."</i>"; } ?> 
            </div>
            <!-- /.col-lg-12 -->
          </div>
          <div class="row">
            <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
              <fieldset>
                <legend style="color: #5bc0de;">Project:</legend>  
                <div class="row">
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="project">Project:</label>
                      <?php 
                      $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$p_id."'");
                      $f_prj_name = mysqli_fetch_object($prj_name);
                      echo $f_prj_name->pname;
                      ?>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="subproject">Sub Project:</label>
                      <?php 
                      $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$sub_id."'");
                      $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                      echo $f_subprj_name->spname;
                      ?>
                      <!-- ID For Who given the Task -->
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="BMS">BMS:</label>
                      <?php echo $bms; ?>
                      <!-- ID For Who given the Task -->
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="comp_date">Complete:</label>
                      <?php echo $comp_date; ?>
                      <!-- ID For Who given the Task -->
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="status">Status:</label>
                      <?php 
                      $status = mysqli_query($con,"SELECT * FROM `resco_accept` WHERE unique_id = '$unique'");
                      if(mysqli_num_rows($status)>0)
                      {
                        echo "Accepted";
                      }
                      else{
                        echo "Pending";
                      }
                      ?>
                      <!-- ID For Who given the Task -->
                    </div>
                  </div>
                </div>
              </fieldset>
              <!------acceptance data start------->
              <?php
              $acptnc_data = mysqli_query($con,"SELECT * FROM `resco_accept` WHERE `unique_id` = '$unique' AND accept_status='1'");
              if(mysqli_num_rows($acptnc_data)>0)
              {
                $ftch_acptnc_data = mysqli_fetch_object($acptnc_data);
                ?> 
                <fieldset>
                  <legend style="color: #5bc0de;">Acceptance Details:</legend> 
                  <div class="row">
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label for="Warrenty Attachment">Warrenty Attachment:</label>
                        <?php 
                          $warrenty_all = $ftch_acptnc_data->attach_file; 
                          $warrenty_arr = explode(",", $warrenty_all);
                        ?>
                        <ul>
                          <?php 
                            if(!empty($warrenty_arr)){
                              foreach ($warrenty_arr as $warrenty_img) {
                                ?>
                                <li>
                                  <a href="download_anyimg.php?unique_id=<?php echo $ftch_acptnc_data->unique_id;?>&&download_fil_id=warrenty/<?php echo $warrenty_img; ?>"><?php echo $warrenty_img;?></a>
                                  <!-- <a data-toggle="modal" data-target="#ExampleModalimg<?php //echo $ftch_acptnc_data->unique_id;?>"> <?php// echo $warrenty_img;?> </a> -->
                                </li>
                                <?php
                              }
                            }
                          ?>
                          <!------------Warrenty Attachment modal----------->
                          <!-- <div class="modal fade" id="ExampleModalimg<?php //echo $ftch_acptnc_data->unique_id;?>" tabindex="-1" role="dialog">
                            <div class="modal-dialog" role="document">
                              <div class="modal-content">
                                <div class="modal-header">
                                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                  </button>
                                  <h5 class="modal-title"><b style="text-align: center;">Warrenty Attachment</b></h5>
                                </div>
                                <div class="modal-body">
                                  <div class="text-center">
                                    <img src="<?php //echo 'warrenty/'.$warrenty_img; ?>" class="rounded mx-auto d-block" height="220" width="220">
                                  </div>
                                </div>
                                <div class="modal-footer">
                                  <a href="download_anyimg.php?unique_id=<?php //echo $ftch_acptnc_data->unique_id;?>&&download_fil_id=warrenty/<?php //echo $warrenty_img;?>">
                                  <span class="btn btn-primary">Download</span></a>
                                </div>
                              </div>
                            </div>
                          </div> -->
                        </ul>
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label for="Others Attachment">Others Attachment:</label>
                        <?php 
                          $others_all = $ftch_acptnc_data->attach_other; 
                          $others_arr = explode(",", $others_all);
                        ?>
                        <ul>
                          <?php 
                            if(!empty($others_arr)){
                              foreach ($others_arr as $others_img) {
                                ?>
                                <li>
                                  <a href="download_anyimg.php?unique_id=<?php echo $ftch_acptnc_data->unique_id;?>&&download_fil_id=other/<?php echo $others_img; ?>"><?php echo $others_img;?></a>
                                </li>
                                <?php
                              }
                            }
                          ?>
                        </ul>
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label for="Remarks">Remarks:</label>
                        <?php echo $ftch_acptnc_data->remark; ?>
                      </div>
                    </div>
                  </div>
                </fieldset>
              <?php } ?>
              <!--------acceptance data end--------->
              <?php
              $detail = mysqli_query($con,"SELECT * FROM `resco_assignment` WHERE `unique_id` = '$unique'");
              if(mysqli_num_rows($detail)>0)
              {
                $fetch_detail = mysqli_fetch_object($detail);
                ?> 
      
                <fieldset>
                  <legend style="color: #5bc0de;">Cleaning Assignment:</legend> 
                  <div class="row">
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label for="project_type">Project Type:</label>
                         <?php echo $fetch_detail->project_type; ?>
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label for="cleaning_req">Periodically Cleaning Request:</label>
                        <?php 
                        echo $fetch_detail->periodic_cleaning;
                        ?>
                      </div>
                    </div>
                    <?php if($fetch_detail->cleaning_person_assigned != '')
                    {
                      ?>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="Person_assigned">Person Assigned:</label>
                          <?php 
                          $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' AND id='$fetch_detail->cleaning_person_assigned'";
                          $efq=mysqli_query($con,$eq);
                          $emp_name = mysqli_fetch_object($efq) ;
                          echo $emp_name->fullname;
                           ?>
                        </div>
                      </div>
                    <?php
                    }
                    ?>
                    <?php if($fetch_detail->mode_cleaning != '')
                    {
                      ?>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="mode">Mode:</label>
                          <?php 
                          echo $fetch_detail->mode_cleaning;
                          ?>
                        </div>
                      </div>
                    <?php
                    }
                    ?>
                    <?php if($fetch_detail->cleaning_month != '')
                    {
                      ?>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="1st_Month">1st_Month:</label>
                          <?php 
                          echo $fetch_detail->cleaning_month;
                          ?>
                        </div>
                      </div>

                    <?php
                    }
                    ?>
                  </div>  
                </fieldset> 
                <fieldset>
                  <legend style="color: #5bc0de;">Checkup Assignment:</legend> 
                  <div class="row">
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label for="cleaning_req">Periodically Cleansing Request:</label>
                        <?php 
                        echo $fetch_detail->checkup_cleaning;
                        ?>
                      </div>
                    </div>
                    <?php if($fetch_detail->person_assigned != '')
                    {
                      ?>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="Person_assigned">Person Assigned:</label>
                          <?php 
                          $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' AND id='$fetch_detail->person_assigned'";
                          $efq=mysqli_query($con,$eq);
                          $emp_name = mysqli_fetch_object($efq) ;
                          echo $emp_name->fullname;
                          ?>
                        </div>
                      </div>
                    <?php
                    }
                    ?>
                    <?php if($fetch_detail->mode_checkup != '')
                    {
                      ?>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="mode">Mode:</label>
                          <?php 
                         echo $fetch_detail->mode_checkup;
                         ?>
                        </div>
                      </div>
                    <?php
                    }
                    ?>
                    <?php if($fetch_detail->month_checkup != '')
                    {
                      ?>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="1st_Month">1st_Month:</label>
                          <?php 
                          echo $fetch_detail->month_checkup;
                          ?>
                        </div>
                      </div>
                    <?php
                    }
                    ?>
                  </div>  
                </fieldset> 
              <?php
              }
              ?>
            </form>
          </div>
          <!-- /#row -->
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

        
