<?php
  require_once('../../auth.php');
  require_once('../../config.php'); 
?>
<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>RESCO Checkup Operator Report: Suryam Group</title>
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
              <h4 class="page-header">CHECKUP OPERATOR REPORT</h4>
            </div>
            <!-- /.col-lg-12 -->
          </div>
          <?php
          if(isset($_GET['spname']))
          {
            $spname = $_GET['spname'];
            if($spname != '')
            { 
              ?>
              <a href="download_checkupreport.php?spname=<?php echo $spname; ?>" class="btn btn-warning" style="text-decoration:none;float: right; margin-bottom: 5px;"><b>Download</b></a>
            <?php
            }
            else
            {  
              ?>
              <a href="download_checkupreport.php" class="btn btn-warning" style="text-decoration:none;float: right; margin-bottom: 5px;"><b>Download</b></a>
            <?php
            }
          }
          else
          {
            ?>
            <a href="download_checkupreport.php" class="btn btn-warning" style="text-decoration:none;float: right; margin-bottom: 5px;"><b>Download</b></a>
          <?php
          }
          ?>
          <!-- /.row -->
          <div class="row">
            <!-- Body Starts Here -->    
            <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>
            <div class="col-lg-12">
              <div class="panel panel-default">
                <div class="panel-heading" style="height: 50px;">
                  <div class="col-lg-4">&nbsp;</div>
                  <div class="col-lg-8">    
                    <span style="float:right;">
                      <form name='search' method='get'>
                        <div class="col-lg-8">
                          <input type='text' name='spname' placeholder='Search Operator-Name' autocomplete='off' required class="form-control">
                        </div>
                        <div class="col-lg-2">
                          <input type='submit' name="search_sbmt" value='Search' class="btn btn-success">
                        </div>
                      </form> 
                    </span>
                    <?php 
                    if(isset($_GET['spname']))    
                    { // Show Only if Search Action Performed 
                      ?>
                      <div class="col-lg-2" style="float:right;" >
                        <button onClick='javascript:location.href="checkup_report_operator.php"' class="btn btn-primary">Refresh</button>
                      </div>
                    <?php 
                    } ?>
                  </div>
                </div>
                <!-- /.panel-heading -->
                <div class="panel-body">
                  <div class="table-responsive">
                    <table class="table table-striped" id="maintain_table">
                      <thead> 
                        <tr> 
                          <th>SlNO</th>
                          <th>Assigned Operator</th>
                          <th>Assigned Sites</th>
                          <th>Total Unit</th>
                          <th>View</th>
                        </tr> 
                      </thead> 
                      <tbody>
                        <?php
                        if(isset($_GET['search_sbmt']))
                        {
                          $spname = mysqli_real_escape_string($con,$_GET['spname']);
                          $result = mysqli_query($con,"SELECT x.* FROM resco_assignment x,mstr_emp y WHERE x.checkup_cleaning ='yes' AND x.status ='1' AND x.person_assigned = y.id AND y.fullname LIKE '%$spname%' GROUP BY x.person_assigned");
                        }
                        else{
                          $result = mysqli_query($con,"SELECT * FROM `resco_assignment` WHERE `checkup_cleaning` ='yes' AND `status` ='1' GROUP BY `person_assigned`");
                        }  
                        $a=1; 
                        while($fetch_prj=mysqli_fetch_object($result))
                        {
                          ?>
                          <tr>
                            <td><?php echo $a; ?></td>
                            <td>
                              <?php 
                              $emp_name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id` = '$fetch_prj->person_assigned' AND `status` = '1'");
                              $fetch_emp_name = mysqli_fetch_object($emp_name);
                              echo $fetch_emp_name->fullname;
                              ?>
                            </td>
                            <td>
                              <?php
                              $total_site = mysqli_query($con,"SELECT * FROM `resco_assignment` WHERE `checkup_cleaning` ='yes' AND `person_assigned` = '$fetch_prj->person_assigned' AND `status` ='1'");
                              echo $total_count = mysqli_num_rows($total_site);

                              ?>
                            </td>
                            <td><?php echo $total_count;?> </td>
                            <td> 
                              <a href="project_checkup_report_operator.php?unique=<?php echo $fetch_prj->unique_id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs" id='view' ><b>VIEW</b></a>
                            </td>
                          </tr>
                          <?php $a++; 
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
