<?php 
  require_once('../../auth.php');
  require_once('../../config.php'); 
?>
<?php 
//print_r($_GET['unique']); exit();
if(isset($_GET['id']) )
{
  $id = $_GET['id'];
  $unique = $_GET['unique'];
  $get_dtls = mysqli_query($con,"SELECT * FROM `resco_checkup_followup` WHERE `id`='$id'");
  //echo "SELECT * FROM `resco_checkup_followup` WHERE `id`='$id' AND `test_status` ='1'";
  $fetch = mysqli_fetch_object($get_dtls);
  //$unique = $_GET['unique'];
  // $s_id = $_GET['sub_id'];
  // $habitat = $_GET['habitat'];
  // $id = $_GET['id'];
  // $issue_date = $_GET['issue_date'];
  // $issue = $_GET['issue'];
  if(isset($_POST['unitsbmt']))
  {
    $unique_id = $_POST['unique_id'];
    $issue = $_POST['issue'];
    $issue_date = $_POST['issue_date'];
    $date = $_POST['d1'];
    $action_taken = mysqli_real_escape_string($con,$_POST['action']);
    $status = $_POST['i_status'];
    // $unit = $_POST['unit'];
    if($status == 'closed')
    {
      $update = mysqli_query($con,"UPDATE resco_checkup_followup SET `test_status`='2' WHERE id='$id' AND `unique_id`='$fetch->unique_id' ");
    	// $update = mysqli_query($con,"UPDATE  main_test_report SET `testing_status` = 'OK' WHERE `unique_id`='$unique'");
    }
    $issue_update = mysqli_query($con,"INSERT INTO `resco_issue_followup` (`chekup_folw_id`,`unique_id`,`issue`,`date`,`action_taken`,`status`,`present_date`) VALUES ('$id', '$unique_id','$issue','$issue_date','$action_taken','$status','$date')");
    if($issue_update)
    {
      $msg="Issue Update Is Success";
      ?>
      <script type="text/javascript">
        setTimeout(function(){location.href="rescoissue_followup.php?msg=<?php echo $msg;?>&unique=<?php echo $unique;?>&id=<?php echo $id;?>"} , 100);
      </script>
      <?php
    }
    else {
      $msgel="Unsuccessfull In Issue Update...Retry Again";
    }
  }
  ?>
<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Checkup Issue Followup : Suryam Group</title>
      <!-- Bootstrap Core CSS -->
      <link href="../../css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="../../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../../css/timeline.css" rel="stylesheet">
      <!-- Custom CSS -->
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
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css"/>    
      <!-- // Used For Auto Typing Search-->    

      <!--Clock-->
      <script src="../../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <!-- Data tables-->
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
      <link href="../../css/startmin.css" rel="stylesheet">
      <!-- // -->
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
        $(document).ready(function() {
          $('#maintaintable').DataTable({
              responsive: true,
              pagingType: "full_numbers",
              "bDestroy": true
          });
        });
      </script>  
      <script>
        $(document).ready(function () {
          $('#d1').datetimepicker({
            format:'YYYY-MM-DD',
            widgetPositioning:{
              horizontal: 'auto',
              vertical: 'bottom'
            }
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
              <h4 class="page-header">Checkup Issue Followup</h4>
              <span>
                <button onClick='javascript:location.href="checkup_issue.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;">Back to List</button>
              </span>
              <?php
              if(isset($_GET['msg'])) { 
                $msg = $_GET['msg'];
                echo "<i style=color:#33D15B;>".$msg."</i>";
              } ?>
              <?php if(isset($msgel)) { echo "<i style=color:#D71313;>".$msgel."</i>"; } ?> 
            </div>
            <!-- /.col-lg-12 -->
          </div>
          <div class="row">
          	<div class="col-lg-12">
          		<h5><?php echo "<b>ISSUE:</b>" .$fetch->issue; ?></h5>
         	  </div>
            <?php
            if(isset($_GET['user']))
            {
              ?>
              <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                <input type="hidden" name="unique_id" value="<?php echo $fetch->unique_id;?>">
                <input type="hidden" name="issue" value="<?php echo $fetch->issue;?>">
                <input type="hidden" name="issue_date" value="<?php echo $fetch->issue_date;?>">
                <div class="col-lg-12">
                  <div class="col-lg-3">
                    <div class="form-group"> 
                      <label for="date">Date:</label>
                      <input type="text" name="d1" id="d1" class= "form-control" value="<?php echo date('Y-m-d'); ?>">
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group"> 
                      <label for="action">Action Taken:</label>
                      <textarea id="action" name="action" rows="2" class="form-control"></textarea>
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group"> 
                      <label for="i_status">Issue Status:</label>
                      <select id="i_status" name="i_status" class="form-control">
                        <option value="">--SELECT--</option>
                        <option value="open">OPEN</option>
                        <option value="closed">CLOSED</option>
                      </select>
                    </div>
                  </div>
                 <!--  <div class="col-lg-3"> 
                    <div class="form-group"> 
                      <label for="unit">Unit No:</label>
                      <input type="text" name= "unit" id="unit" name="unit"  class="form-control" readonly="" value="<?php //echo $_GET['unit'];?>"></textarea>
                    </div>
                  </div> -->
                </div>
            
                <div class="col-lg-12">
                  <input type="submit" name="unitsbmt"  id="unitsbmt" value="SUBMIT"   class="btn btn-success mr-2" style="float: right; margin-right: 20px;margin-bottom: 20px;" >    
                </div>
              </form>
            <?php
            }
            ?>
            <div class="col-lg-12">
              <div class="table-responsive">
                <table class="table table-striped" id="maintaintable">
                  <thead> 
                    <tr> 
                      <th>SlNO</th>
                      <th>Date</th>
                      <th>Action Taken</th>
                      <!--  <th>Unit</th> -->
                      <th>Status</th>
                    </tr> 
                  </thead> 
                  <tbody>
                    <?php
                    $present_update = mysqli_query($con,"SELECT * FROM `resco_issue_followup` WHERE `unique_id`='$unique' AND chekup_folw_id='$id' ");
                    $i=1;
                    while($fetch_data = mysqli_fetch_object($present_update))
                    {
                    ?>
                      <tr>
                        <td><?php echo $i;?></td>
                        <td><?php echo $fetch_data->present_date; ?></td>
                        <td><?php echo $fetch_data->action_taken; ?></td>
                        <!--  <td><?php //echo $fetch_data->unit; ?></td> -->
                        <td><?php echo $fetch_data->status; ?></td>
                      </tr>
                    <?php
                    $i++;
                    }
                    ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
        <!-- /#page-wrapper -->
      </div>
      <!-- /#wrapper -->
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
        
