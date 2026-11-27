<?php 
  require_once('../../auth.php');
  require_once('../../config.php'); 
?>
<!-- 
::Page Nomenclature::

# Module Name: RESCO Module
# Page Name: checkup_issue.php <self page name>
# About Page: This page is used for listing all the issue raised while testing.
        
# Creation By: Manaswini Samantaray 
# Creation Date: 2021-09-24 <page creation date>

# Modification By: puja verma
# Modification Date: 2022-08-20

# Linked Page(s): 
# Database Tables: resco_checkup_followup

-->
<?php
  $arr_admin = array("330","74","2","215","574");
  $emp_id = $_SESSION['ERP_SESS_ID']; 
?>



<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Checkup Issue: Suryam Group</title>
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
              <h4 class="page-header">Checkup Issue</h4>
              <!-- <span>
                <button onClick='javascript:location.href="cmc_material.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right; margin-bottom: 20px;">Back to List</button> 
              </span> -->
            </div>
            <!-- /.col-lg-12 -->
            <div class="col-lg-12">
            </div> 
          </div>
          <!-- /.row -->
          <div class="row">
            <!-- Body Starts Here -->    
            <div class="col-lg-12">
              <div class="panel panel-default">
                 <div class="panel-heading" style="height: 40px;">
                    <span>
                    </span>
                  </div> 
                  <!-- /.panel-heading -->
                  <div class="panel-body">
                    <div class="table-responsive">
                      <table class="table table-striped" id="maintain_table">
                        <thead> 
                          <tr> 
                            <th>SlNO</th>
                            <th>Project</th>
                            <th>SubProject</th>
                            <th>Habitat</th>
                            <th>Assigned Date</th>
                            <th>Issue Raise Date</th>
                            <th >Issue</th>
                            <th >Issue Complete Date</th>
                            <th>Aging</th>
                            <th>Follow-up</th>
                          </tr> 
                        </thead> 
                        <tbody>
                          <?php
                          if (in_array($_SESSION['ERP_SESS_ID'], $arr_admin)) 
                          {
                            $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,w.*,u.* FROM prj_project x,prj_subproject y,resco_prjdetails z,resco_assignment w,resco_checkup_followup u WHERE x.id = y.pid AND z.prj_id = x.id AND z.subprj_id = y.id AND z.unique = w.unique_id AND z.unique = u.unique_id AND w.checkup_cleaning ='yes'  AND x.status='1' AND z.status = '1'AND y.status='1' AND u.test_status IN ('1','2') ORDER BY x.id ASC");
                          }else {
                            $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,w.*,u.* FROM prj_project x,prj_subproject y,resco_prjdetails z,resco_assignment w,resco_checkup_followup u WHERE x.id = y.pid AND z.prj_id = x.id AND z.subprj_id = y.id AND z.unique = w.unique_id  AND z.unique = u.unique_id AND w.person_assigned = '$emp_id' AND x.status='1' AND z.status = '1'AND y.status='1' AND u.test_status IN ('1','2') ORDER BY x.id ASC");
                          }
                          $a=1; 
                          while($fetch_prj=mysqli_fetch_object($result))
                          {
                            ?>
                            <tr>
                              <td><?php echo $a; ?></td>
                              <td>
                                <?php 
                                $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '$fetch_prj->xid' AND status='1'");
                                // echo "SELECT * FROM `prj_project` WHERE id = '$fetch_prj->xid' AND status='1'";
                                $f_prj_name = mysqli_fetch_object($prj_name);
                                echo $f_prj_name->pname;?>
                              </td>
                              <td>
                                <?php  
                                $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '$fetch_prj->yid' AND status='1'");
                                $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                                echo $f_subprj_name->spname;?>
                              </td>
                              <td><?php echo $fetch_prj->unit; ?></td>
                              <td>
                                <?php
                                $accept_date = mysqli_query($con,"SELECT created_on FROM `resco_accept` WHERE unique_id = '$fetch_prj->unique' AND status='1'");

                                  $fetch_date = mysqli_fetch_object($accept_date);
                                 
                                if(mysqli_num_rows($accept_date)>0)
                                {
                                  $last_date = $fetch_date->created_on; 
                                }
                                  echo $fetch_prj->month_checkup;
                                ?>
                              </td>
                              <td><?php echo $raise_date = $fetch_prj->issue_date;?></td>
                              <td><?php echo $fetch_prj->issue;?></td>
                              <td>
                                <?php
                                $complete = mysqli_query($con,"SELECT * FROM `resco_issue_followup` WHERE `unique_id` = '$fetch_prj->unique' AND chekup_folw_id='$fetch_prj->id' AND `status` = 'closed'");
                                if(mysqli_num_rows($complete) > 0)
                                {
                                  $comp_date = mysqli_fetch_object($complete);
                                  echo $last_date = $comp_date->date;

                                }
                                else{
                                  $last_date = date('Y-m-d');

                                }
                                ?>
                              </td>
                              <td> 
                                <?php 
                                $diff_date =  strtotime($last_date) - strtotime($raise_date);
                                echo round($diff_date / (60 * 60 * 24));
                                ?>
                              </td>
                              <td>
                                <?php
                                if (in_array($_SESSION['ERP_SESS_ID'], $arr_admin)) {
                                ?> 
                                  <!-- <a href="rescoissue_followup.php?unique=<?php //echo $fetch_prj->unique; ?>&issue_date=<?php// echo $fetch_prj->issue_date;?>&issue=<?php //echo $fetch_prj->issue;?>" style="text-decoration:none;" class="btn btn-success btn-xs" id='view' ><b>Issue View</b></a> -->
                                  <a href="rescoissue_followup.php?unique=<?php echo $fetch_prj->unique; ?>&id=<?php echo $fetch_prj->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs" id='view' ><b>Issue View</b></a>
                                <?php
                                }
                                else
                                {
                                  if($fetch_prj->test_status =='1'){
                                  ?>
                                  <a href="rescoissue_followup.php?unique=<?php echo $fetch_prj->unique; ?>&id=<?php echo $fetch_prj->id; ?>&user=1" style="text-decoration:none;" class="btn btn-success btn-xs" id='view' ><b>Issue Followup</b></a>
                                <?php
                                  }else{
                                  ?>
                                    <a href="rescoissue_followup.php?unique=<?php echo $fetch_prj->unique; ?>&id=<?php echo $fetch_prj->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs" id='view' ><b>Issue View</b></a>
                                  <?php
                                  }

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
