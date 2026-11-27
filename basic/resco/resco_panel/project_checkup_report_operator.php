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

# Modification By: puja verma
# Modification Date: 29-8-2022

# Linked Page(s): cleaning_scedule.php
# Database Tables: resco_cleaning_followup

-->
<?php
if(isset($_GET['unique']))
{
  $unique = $_GET['unique'];
  $emp_id = $_SESSION['ERP_SESS_ID'];
  $arr_admin = array("330","74","2","215","574");
?>
<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>RESCO Project Checkup Report Operator : Suryam Group</title>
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
              <h4 class="page-header">PROJECT CHECKUP OPERATOR REPORT</h4>
            </div>
            <!-- /.col-lg-12 -->
          </div>
          <frameset>
            <?php
            // if(isset($_GET['spname']) && isset($_GET['select_search']))
            // {
            //   $select = $_GET['select_search'];
            //   $spname = $_GET['spname'];
            //   if($select != '' && $spname != '')
            //   {
            //     ?>
            <!-- //     <a href="download_projectcheckup.php?unique=<?php echo $unique;?>&emp_id=<?php echo $emp_id;?>&select_search=<?php echo $select;?>&spname=<?php echo $spname;?>" class="btn btn-primary" style="text-decoration:none;float: right; margin-bottom: 5px;"><b>Download</b></a> -->
              <?php
            //   }
            //   else
            //   {
            //     ?>
               <!--  <a href="download_projectcheckup.php?unique=<?php echo $unique;?>&emp_id=<?php echo $emp_id;?>" class="btn btn-primary" style="text-decoration:none;float: right; margin-bottom: 5px;"><b>Download</b></a> -->
               <?php
            //   }
               
            // }
            // else
            // {
            //   ?>
            <!-- //   <a href="download_projectcheckup.php?unique=<?php echo $unique;?>&emp_id=<?php echo $emp_id;?>" class="btn btn-primary" style="text-decoration:none;float: right; margin-bottom: 5px;"><b>Download</b></a> -->
             <?php
            // }
            ?>
            <span style="float: right; margin-bottom: 5px;">
              <form method="post" class="form-inline" action="download_projectcheckup.php" >
                <?php if(isset($_GET['spname']) && isset($_GET['select_search'])){ ?>
                <input type="hidden" name="spname" value="<?php echo $_GET['spname']; ?>">
                <input type="hidden" name="select_search" value="<?php echo $_GET['select_search']; ?>">
                <?php } ?>
                <input type="hidden" name="unique" value="<?php echo $unique; ?>">
                <input type="hidden" name="emp_id" value="<?php echo $emp_id; ?>">
                <input type="submit" name="smtdown_report" value="Download" class="btn btn-primary">
              </form>
            </span>
            <span>
              <button onClick='javascript:location.href="checkup_report_operator.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right; margin-right: 5px; margin-bottom: 20px;">Back to List</button>
            </span>
          </frameset>
          <!-- /.row -->
          <div class="row">
            <!-- Body Starts Here -->    
            <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>
            <div class="col-lg-12">
              <div class="panel panel-default">
                <div class="panel-heading" style="height:50px;">
                  <form name="text_search" method="GET">
                    <input type="hidden" name="unique" id="unique" value="<?php echo $unique;?>">
                    <span style="float:right;">
                      <div class="col-lg-3">
                        <select  name="select_search"  id="select_search" class="form-control" required>
                          <option value>--select by search--</option>
                          <option value="1">Project</option>
                          <option value = "2">Sub-Project</option>
                        </select>
                      </div>
                      <div class="col-lg-5" >
                        <div id="ldt">
                          <input type='text' name='spname' placeholder='Search Asset-Name'  id="spname" autocomplete="off" class="form-control" required>
                        </div>
                      </div>
                      <div class="col-lg-2">
                        <input type='submit' name="submitnm" id="submitnm" value='Search' class="btn btn-success" >
                      </div>
                      <div class="col-lg-2">
                        <?php 
                        if(isset($_GET['submitnm']))    
                        { // Show Only if Search Action Performed 
                          ?>
                          <button onClick='javascript:location.href="project_checkup_report_operator.php?unique=<?php echo $unique;?>"' class="btn btn-primary">Refresh</button>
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
                          <th>Project</th>
                          <th>Sub Project</th>
                          <th>Habitat</th>
                          <th>Unit/BMS</th>
                          <th>View </th>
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
                            if(in_array($_SESSION['ERP_SESS_ID'], $arr_admin))
                            {
                              $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,w.* FROM prj_project x,prj_subproject y,resco_prjdetails z,resco_assignment w WHERE x.id = y.pid AND z.prj_id = x.id AND z.subprj_id = y.id AND z.unique = w.unique_id AND w.checkup_cleaning ='yes'  AND x.status='1' AND z.status = '1'AND y.status='1' AND x.pname LIKE '%$spname%' GROUP BY yid ORDER BY x.id ASC");
                            }
                            else{
                              $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,w.* FROM prj_project x,prj_subproject y,resco_prjdetails z,resco_assignment w WHERE x.id = y.pid AND z.prj_id = x.id AND z.subprj_id = y.id AND z.unique = w.unique_id AND  w.person_assigned = '$emp_id' AND w.checkup_cleaning ='yes'  AND x.status='1' AND z.status = '1'AND y.status='1' AND x.pname LIKE '%$spname%' GROUP BY yid ORDER BY x.id ASC");
                            }
                            
                          }
                          else if($search == 2)
                          {
                            $spname = mysqli_real_escape_string($con,$_GET['spname']);
                            if(in_array($_SESSION['ERP_SESS_ID'], $arr_admin))
                            {
                              $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,w.* FROM prj_project x,prj_subproject y,resco_prjdetails z,resco_assignment w WHERE x.id = y.pid AND z.prj_id = x.id AND z.subprj_id = y.id AND z.unique = w.unique_id AND w.checkup_cleaning ='yes'  AND x.status='1' AND z.status = '1'AND y.status='1' AND y.spname LIKE '%$spname%' GROUP BY yid ORDER BY x.id ASC");
                            }
                            else{
                              $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,w.* FROM prj_project x,prj_subproject y,resco_prjdetails z,resco_assignment w WHERE x.id = y.pid AND z.prj_id = x.id AND z.subprj_id = y.id AND z.unique = w.unique_id AND w.person_assigned = '$emp_id' AND w.checkup_cleaning ='yes'  AND x.status='1' AND z.status = '1'AND y.status='1' AND y.spname LIKE '%$spname%' GROUP BY yid ORDER BY x.id ASC");
                            }
                            
                          }
                        }
                        else{
                          //$result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,w.* FROM prj_project x,prj_subproject y,resco_prjdetails z,resco_assignment w WHERE x.id = y.pid AND z.prj_id = x.id AND z.subprj_id = y.id AND z.unique = w.unique_id AND w.person_assigned = '$emp_id' AND w.checkup_cleaning ='yes'  AND x.status='1' AND z.status = '1'AND y.status='1'GROUP BY w.unique_id ORDER BY x.id ASC");
                          if(in_array($_SESSION['ERP_SESS_ID'], $arr_admin))
                          {
                            $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,w.* FROM prj_project x,prj_subproject y,resco_prjdetails z,resco_assignment w WHERE x.id = y.pid AND z.prj_id = x.id AND z.subprj_id = y.id AND z.unique = w.unique_id  AND w.checkup_cleaning ='yes'  AND x.status='1' AND z.status = '1'AND y.status='1' GROUP BY yid ORDER BY x.id ASC");
                          }else{
                            $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,w.* FROM prj_project x,prj_subproject y,resco_prjdetails z,resco_assignment w WHERE x.id = y.pid AND z.prj_id = x.id AND z.subprj_id = y.id AND z.unique = w.unique_id AND w.person_assigned = '$emp_id' AND w.checkup_cleaning ='yes'  AND x.status='1' AND z.status = '1'AND y.status='1'GROUP BY yid ORDER BY x.id ASC");
                          }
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
                              $f_prj_name = mysqli_fetch_object($prj_name);
                              echo $f_prj_name->pname;?>
                            </td>
                            <td>
                              <?php  
                              $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '$fetch_prj->yid' AND status='1'");
                              $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                              echo $f_subprj_name->spname;?>
                            </td>
                            <td>
                              <?php
                              $unit_total = mysqli_query($con,"SELECT COUNT(*) as `num`FROM`resco_prjdetails` WHERE `prj_id` = '$fetch_prj->xid' AND `subprj_id` = '$fetch_prj->yid' AND `status` ='1'");
                              $total_unit = mysqli_fetch_object($unit_total);
                              echo $unit = $total_unit->num;
                              ?>
                            </td>
                            <td><?php echo $unit; ?></td>
                            <td>
                              <a href="habitatwise_checkup_report.php?p_id=<?php echo $fetch_prj->xid; ?>&sub_id=<?php echo $fetch_prj->yid;?>&unique=<?php echo $unique;?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>VIEW</b></a>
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
<?php
}
?>  