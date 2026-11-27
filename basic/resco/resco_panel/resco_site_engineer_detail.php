<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
  $slid = $_SESSION['ERP_SESS_ID'];

  $qry = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$slid'");

  $res = mysqli_fetch_object($qry);
  $m_ref = $res->mstr_ref_id;
  if($m_ref == 0)
  {
    $ftchmstrdata = mysqli_query($con,"SELECT y.department_id,z.loc_type,k.dept_name FROM mstr_emp x, hr_employee_service_register y,hr_location z,hr_department k WHERE x.id=y.emp_name AND y.department_id=k.id AND y.location_id=z.id AND x.id='$slid'");                                           
  } 
  else 
  {
    $ftchmstrdata = mysqli_query($con,"SELECT y.department_id,z.loc_type,k.dept_name FROM mstr_emp x, hr_employee_service_register y,hr_location z,hr_department k WHERE x.mstr_ref_id=y.ref_id AND y.department_id=k.id AND y.location_id=z.id AND y.ref_id='$m_ref'");
  }
  $afmstrdata =mysqli_fetch_object($ftchmstrdata);
  // echo "<pre>";
  // print_r($afmstrdata);exit();

  $admin='';
  if ( ($afmstrdata->loc_type=="office" && $afmstrdata->department_id==19) || $_SESSION['ERP_SESS_ID']=='74')
  {
    $admin=$_SESSION['ERP_SESS_ID'];
  }

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>RESCO SITE ENGINEER DETAIL: Suryam Group</title>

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

            <?php
            if($_SESSION['ERP_SESS_ID']==$admin) 
            {
              $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$_GET['userid']."' ");
              $fetch_dpr_by=mysqli_fetch_object($dpr_by);
            ?>
	            <div id="page-wrapper">
	                <div class="row">
	                    <div class="col-lg-12">
	                        <h4 class="page-header">RESCO DAILY PROGRESS REPORT OF "<?=$fetch_dpr_by->fullname;?>"</h4>
	                    </div>
	                    <!-- /.col-lg-12 -->
	                </div>
	    
	                <!-- /.row -->
	                <div class="row">
	                <!-- Body Starts Here -->  

                    <div class="col-lg-12">
                      <form method="get">
                          <input type="hidden" name="userid" value="<?=$_GET['userid'];?>">
                          <div class="col-lg-2">
                            <label>
                              From Date:
                              <input type="date" name="from_date" class="form-control" placeholder="From Date">
                            </label>
                          </div>
                          <div class="col-lg-2">
                            <label>
                              To Date:
                              <input type="date" name="to_date" class="form-control" placeholder="To Date">
                            </label>
                          </div>
                          <div class="col-lg-2">
                            <input type="submit" name="searchdpr" id="searchdpr" value="SUBMIT" class="btn btn-success mr-2" style="float: right; margin-right: 20px;">
                          </div>
                      </form>

                    </div>   
	                
	                    <div class="col-lg-12">
	                        <div class="panel panel-default">
	                            <div class="panel-heading" >
                                  <a class="btn btn-primary" href="resco_site_engineer_detail.php?userid=<?=$_GET['userid']?>">REFRESH</a>
                                  <a class="btn btn-info" href="resco_site_engineer_report.php">Back to List</a>
                                  <?php
                                  if(isset($_GET['from_date'])!='' && isset($_GET['to_date'])!='')
                                  {
                                     $formdate = $_GET['from_date'];
                                     $todate = $_GET['to_date'];
                                  }
                                  else
                                  {
                                    $formdate='';
                                    $todate='';
                                  }
                                ?>
                                <a class="btn btn-warning" href="resco_site_engineer_excel.php?fd=<?=$formdate?>&td=<?=$todate?>&usrid=<?=$_GET['userid']?>">Download</a>
	                            </div> 

	                            <!-- /.panel-heading -->
	                            <div class="panel-body">
	                                <div class="table-responsive">
	                                    <table class="table table-striped" id="maintain_table">
	                                        <thead> 
	                                            <tr> 
	                                                <th>SlNo</th>
	                                                <th>Name of Project</th>
                                                  <th>Name of Sub Project</th>
                                                  <th>Work Type</th>
                                                  <th>Notes</th>
                                                  <th>Status</th>
                                                  <th>Date</th>
	                                                <th>Operation</th>
	                                            </tr> 
	                                        </thead> 
	                                        <tbody>
                                            <?php
                                            if ( isset($_REQUEST['searchdpr']) ) 
                                            {
                                              $result = mysqli_query($con, "SELECT * FROM `resco_dpr` WHERE DATE(created_date) BETWEEN '".$_REQUEST['from_date']."' AND '".$_REQUEST['to_date']."' AND `adminId`=".$_GET['userid']." GROUP BY rescoID ");
                                            }
                                            else
                                            {
                                              $result = mysqli_query($con, "SELECT * FROM `resco_dpr`  WHERE `adminId`=".$_GET['userid']."  ORDER BY created_date DESC");
                                            }


                                            if(mysqli_num_rows($result) > 0)  
                                            {
                                              $i=0;
                                              while($fetch=mysqli_fetch_object($result))
                                              {
                                                $i++;
                                                // echo "<pre>";
                                                // print_r($fetch);
                                                ?>
                                                <tr>
                                                  <td><?php echo $i;?></td>
                                                  <td>
                                                    <?php 
                                                      $project = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`= '$fetch->projectID'");
                                                      $fetch_prj = mysqli_fetch_object($project);
                                                      echo $fetch_prj->pname;
                                                    ?>
                                                  </td>
                                                  <td>
                                                     <?php
                                                     $sub_project = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `id`= '$fetch->SubprojectID'");
                                                     $fetch_subprj = mysqli_fetch_object($sub_project);
                                                     echo $fetch_subprj->spname;
                                                     ?>
                                                  </td>
                                                  <td>
                                                     <?php
                                                     $worktype='';
                                                     if ($fetch->worktype==1) 
                                                     {
                                                       echo $worktype="Field";
                                                     }
                                                     if ($fetch->worktype==2) 
                                                     {
                                                       echo $worktype="Office";
                                                     }
                                                     ?>
                                                  </td>
                                                  <td>
                                                     <?php echo $fetch->notes;?>
                                                  </td>
                                                  <td>
                                                     <?php
                                                     $status='';
                                                     if ($fetch->status==0) 
                                                     {
                                                       echo  $status="<h5><span class='label label-default'>Pending</span></h5>";
                                                     }
                                                     if ($fetch->status==1) 
                                                     {
                                                       echo  $status="<h5><span class='label label-info'>Approved</span></h5>";
                                                     }
                                                     ?>
                                                  </td>
                                                  <td>
                                                     <?php
                                                        echo $date = date("d-m-Y", strtotime($fetch->created_date));
                                                     ?>
                                                  </td>
                                                  <td>
                                                    <a href="javascript:void(0);" data-toggle="modal" data-target="#DPRmodal<?php echo $fetch->rescoID;?>" data-id="<?php echo $fetch->rescoID;?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>View</b></a>
                                                  </td>
                                                </tr>

                                                <!-- view modal -->
                                                  <div class="modal fade" id="DPRmodal<?php echo $fetch->rescoID;?>" role="dialog">
                                                    <div class="modal-dialog modal-lg" role="document">
                                                    
                                                      <!-- Modal content-->
                                                      <div class="modal-content">
                                                        <div class="modal-header" >
                                                          <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                          <h4 class="modal-title"><?php echo $fetch_dpr_by->fullname." (".$date.")";?></h4>
                                                        </div>
                                                        <div class="modal-body">
                                                          <div class="row project_detail">
                                                              <div class="col-md-4"><b>Project: </b> <?php echo $fetch_prj->pname;?></div>
                                                              <div class="col-md-4"><b>Sub Project: </b> <?php echo $fetch_subprj->spname;?></div>
                                                              <div class="col-md-4"><b>Work Type: </b> <?php echo $worktype;?></div>
                                                              <div class="col-md-4" style="display: flex;"><b>Status: </b> <?php echo $status;?></div>
                                                              <div class="col-md-4"><b>Notes: </b> <?php echo $fetch->notes;?></div>

                                                          </div>

                                                            <div class="row heading_detail_unit">
                                                              <div class="col-md-4"><h4>Unit</h4></div>
                                                              <div class="col-md-4"><h4>Photo Before Work</h4></div>
                                                              <div class="col-md-4"><h4>Photo After Work</h4></div>
                                                            </div>
                                                            <div class="row detail_unit">
                                                              <?php
                                                                $unit_data = mysqli_query($con,"SELECT * FROM `resco_detail_dpr` WHERE  rescoID ='".$fetch->rescoID."' ");
                                                                while ($fetch_unit_data = mysqli_fetch_object($unit_data)) 
                                                                {
                                                                  //echo "<pre>";print_r($fetch_unit_data);
                                                                  ?>
                                                                  <div class="col-md-4">
                                                                    <?php 
                                                                      $result_unit_name = mysqli_query($con, "SELECT * FROM `resco_prjdetails` WHERE `id` = '$fetch_unit_data->unit' ");
                                                                      $sub_unit_name = mysqli_fetch_object($result_unit_name);
                                                                      echo $sub_unit_name->unit;
                                                                    ?>
                                                                  </div>                                                                    
                                                                  <div class="col-md-4">
                                                                    <?php 
                                                                    $pbw=explode(',', $fetch_unit_data->pbw);
                                                                    foreach ($pbw as $key => $pbw_value) 
                                                                    {
                                                                      //print_r($pbw_value);
                                                                      if ($pbw_value!=='') 
                                                                      {
                                                                        ?>
                                                                        <a href="other/resco_dpr/<?php echo $pbw_value;?>" target="_blank">
                                                                          <img src="other/resco_dpr/<?php echo $pbw_value;?>" style="width: 60px; height:60px;">
                                                                        </a>
                                                                        <?php
                                                                      }
                                                                      else
                                                                      {
                                                                        echo "No Image";
                                                                      }
                                                                    }
                                                                    ?>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                      <?php
                                                                        $paw=explode(',', $fetch_unit_data->paw);
                                                                        foreach ($paw as $key => $paw_value) 
                                                                        {
                                                                          if ($paw_value!=='') 
                                                                          {
                                                                          ?>
                                                                            <a href="other/resco_dpr/<?php echo $paw_value;?>" target="_blank">
                                                                             <img src="other/resco_dpr/<?php echo $paw_value;?>" style="width: 60px; height:60px;">
                                                                            </a>
                                                                          <?php
                                                                          }
                                                                          else
                                                                          {
                                                                            echo "No Image";
                                                                          }
                                                                        }
                                                                      ?>
                                                                    </div>
                                                                  <?php
                                                                }
                                                              ?>
                                                            </div>

                                                            <?php

                                                              if ($fetch->status==1) 
                                                              {
                                                                $apprv_by_name = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetch->by_Approve_ID."' ");
                                                                $fetch_apprv_name=mysqli_fetch_object($apprv_by_name);
                                                                ?>
                                                                  <div class="row">
                                                                    <div class="col-md-12">
                                                                      <h3><u>Approval Detail</u></h3>
                                                                      <p><b>Approve By:</b> <?php echo $fetch_apprv_name->fullname;?></p>
                                                                      <p><b>Reason of Approve:</b> <?php echo $fetch->approve_reason;?></p>
                                                                    </div>
                                                                  </div>
                                                                <?php
                                                              }


                                                              $getreview = mysqli_query($con, "SELECT * FROM `resco_dpr_review`  WHERE rescoid='".$fetch->rescoID."' ORDER BY rescoid ASC");
                                                              if ($getreview->num_rows>0) 
                                                              {
                                                                echo "<h3><u>Reviews</u></h3>";
                                                                while ($fetchreview=mysqli_fetch_object($getreview)) 
                                                                {
                                                                  $admin_user_name = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetchreview->Reviewby."' ");
                                                                  $fetch_au_name=mysqli_fetch_object($admin_user_name);

                                                                  echo "<div class='row'><div class='col-md-3'><b>".$fetch_au_name->fullname.":</b></div> <div class='col-md-3'>".$fetchreview->Reviewmsg."</div> <div class='col-md-3'>".date("d-m-Y", strtotime($fetchreview->created_date))."</div></div> <br>";
                                                                }

                                                              }
                                                             
                                                            ?>

                                                            <div class="modal-footer">
                                                              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                            </div>
                                                        </div>
                                                      </div>

                                                    </div>
                                                  </div>

                                                <?php
                                              }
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
	        <?php
	    	}
	    	else
	    	{
	    		echo "<h2>Access Denied</h2>";
	    	}
	    	?>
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

<style type="text/css">
  input[type="submit"]
  {
    margin: 10px 0;
    color: #fff;
    font-weight: bold;
    text-transform: uppercase;
  }

  b{
    color: #000;
    letter-spacing: 1px;
    font-size: 13px;
  }
  .project_detail>div
  {
    margin: 5px auto;
  }
  .project_detail h5
  {
    margin: 0 5px;
  }
  .project_detail
  {
    background: #d7d5d682;
  }
  .heading_detail_unit
  {
    background: #800000;
  }
  .project_detail, .heading_detail_unit, .detail_unit
  {
    margin: 10px auto;
  }
  .detail_unit>div
  {
   margin: 10px auto; 
  }
  .heading_detail_unit h4
  {
    font-size: 16px;
    font-weight: 500;
    letter-spacing: 1px;
    color: #fff;
  }
    .modal-header button
  {
    background: red;
    opacity: 1;
    padding: 5px;
    border-radius: 3px;
  }
</style>