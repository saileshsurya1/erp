<?php require_once('../../auth.php'); ?>
 <!-- ../authadmin.php Set This Page For Only Admin Accessible --> 
<?php require_once('../../config.php'); ?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Manage Daily Report : Suryam Group</title>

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

       <!-- Data tables-->
            <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <!-- // -->


        <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
<!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
		
		<link rel="shortcut icon" href="images/favicon.png" />
        <!--Clock-->
        <script src="../../js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
        <script>
        $(document).ready(function() { 
          startclock ();
          $('#proid').DataTable();
        })
        </script>
<script>
  $(document).ready(function () {
    $('#dlrtbl').DataTable({
      dom: 'lBfrtip',
      //scrollX: true,
      buttons: [
        {extend: 'copy'},
        {extend: 'csv'},
        {extend: 'excel'},
        {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'LEGAL'},
        {extend: 'print',
          customize: function(win) {
            $(win.document.body).addClass('white-bg');
            $(win.document.body).css('font-size', '10px');
            $(win.document.body).find('table')
                .addClass('compact')
                .css('font-size', 'inherit');
            }
        }
      ]
    });
  });

</script>
<script>

    $(document).ready(function () {

        $('#empname,#job,#prjct').selectize({

          sortField: 'text'

        });

    });

</script>
    </script>


    </head>
    <body>

        <div id="wrapper">
            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
			   <?php require_once('../../header.php'); // include Header Portion ?>
               
			   <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				  <div class="row">
              <div class="col-lg-12">
                  <h4 class="page-header"> Daily Report</h4>
              </div>
              <!-- /.col-lg-12 -->
          </div>

                <form action="" method="post">  
          <div class="col-lg-12">
            <div class="row">
              <div class="col-lg-2">  

                <div class="form-group"> 

                  <label for="empname">Vendor Name </label>

                  <select id="empname" name="empname" class="form-control">

                    <option value="">Select Vendor </option>

                    <?php

                      $qryorg = mysqli_query($con,"SELECT * FROM prj_vendor WHERE status = '1' ");

                    

                      while ($rorg = mysqli_fetch_object($qryorg)) { 

                        $sel = (isset($_POST['empname']) && $_POST['empname'] == $rorg->id) ? "selected" : '' ;

                        echo "<option value='". $rorg->id."' ".$sel.">" . $rorg->vendor_name."</option>";

                      }

                    ?>

                  </select>

                </div>

              </div>

           



              <div class="col-lg-2">

                <div class="form-group">

                    <label for="prjct">Project</label>

                    <select name="pct_id" id="prjct" class="form-control">

                      <option value="">Select Project</option><?php require_once('../../auth.php'); ?>
 <!-- ../authadmin.php Set This Page For Only Admin Accessible --> 
<?php require_once('../../config.php'); ?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Manage Daily Report : Suryam Group</title>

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

       <!-- Data tables-->
            <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
          <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <!-- // -->


        <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
<!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
		
		<link rel="shortcut icon" href="images/favicon.png" />
        <!--Clock-->
        <script src="../../js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
        <script>
        $(document).ready(function() { 
          startclock ();
          $('#proid').DataTable();
        })
        </script>
<script>
  $(document).ready(function () {
    $('#dlrtbl').DataTable({
      dom: 'lBfrtip',
      //scrollX: true,
      buttons: [
        {extend: 'copy'},
        {extend: 'csv'},
        {extend: 'excel'},
        {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'LEGAL'},
        {extend: 'print',
          customize: function(win) {
            $(win.document.body).addClass('white-bg');
            $(win.document.body).css('font-size', '10px');
            $(win.document.body).find('table')
                .addClass('compact')
                .css('font-size', 'inherit');
            }
        }
      ]
    });
  });

</script>
<script>

    $(document).ready(function () {

        $('#empname,#job,#prjct').selectize({

          sortField: 'text'

        });

    });

</script>
    </script>


    </head>
    <body>

        <div id="wrapper">
            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
			   <?php require_once('../../header.php'); // include Header Portion ?>
               
			   <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				  <div class="row">
              <div class="col-lg-12">
                  <h4 class="page-header"> Daily Report</h4>
              </div>
              <!-- /.col-lg-12 -->
          </div>

                <form action="" method="post">  
          <div class="col-lg-12">
            <div class="row">
              <div class="col-lg-2">  

                <div class="form-group"> 

                  <label for="empname">Vendor Name </label>

                  <select id="empname" name="empname" class="form-control">

                    <option value="">Select Vendor </option>

                    <?php

                      $qryorg = mysqli_query($con,"SELECT * FROM prj_vendor WHERE status = '1' ");

                    

                      while ($rorg = mysqli_fetch_object($qryorg)) { 

                        $sel = (isset($_POST['empname']) && $_POST['empname'] == $rorg->id) ? "selected" : '' ;

                        echo "<option value='". $rorg->id."' ".$sel.">" . $rorg->vendor_name."</option>";

                      }

                    ?>

                  </select>

                </div>

              </div>

           



              <div class="col-lg-2">

                <div class="form-group">

                    <label for="prjct">Project</label>

                    <select name="pct_id" id="prjct" class="form-control">

                      <option value="">Select Project</option>

                      <?php

                        $qryprj = mysqli_query($con,"SELECT * FROM prj_project WHERE status = '1' ");

                      

                        while ($rprj = mysqli_fetch_object($qryprj)) { 

                          $sel = (isset($_POST['pct_id']) && $_POST['pct_id'] == $rprj->id) ? "selected" : '' ;

                          echo "<option value='". $rprj->id."' ".$sel.">" . $rprj->pname."</option>";

                        }

                      ?>

                    </select>

                </div>

              </div>

            

              <div class="col-lg-2">   

                <div class="form-group"> 

                    <label for="job">JOB ORDER NO.</label>

                    <select name="job_id" id="job" class="form-control">

                           <option value="">Select job order NO.</option>

                      <?php

                        

                          $sql = "SELECT * from `prj_joborder_req` where `first_stage_approve`= '1' and `second_stage_approve`= '1'  ";

                          $res = mysqli_query($con, $sql);

                          if(mysqli_num_rows($res) > 0) {

                            

                            while($row = mysqli_fetch_object($res)) {

                              $sel = (isset($_POST['job_id']) && $_POST['job_id'] == $row->jon) ? "selected" : '' ;  

                              echo "<option value='".$row->jon."' ".$sel.">".$row->jon."</option>";

                            }

                          }

                

                       
                      ?>

                    </select>

                </div>
              </div>
            
              <div class="col-lg-2">   

                  <div class="form-group"> 

                      <label for="fdate">From Date</label>

                      <input type="date" name="fdate" id="fdate" class="form-control" value="<?php if(isset($_POST['fdate']) && $_POST['fdate']!=""){echo $_POST['fdate'];}?>">
                  </div>
              </div>
              <div class="col-lg-2">   

                  <div class="form-group"> 

                      <label for="tdate">To Date</label>

                      <input type="date" name="tdate" id="tdate" class="form-control" value="<?php if(isset($_POST['tdate']) && $_POST['tdate']!=""){echo $_POST['tdate'];}?>">
                  </div>
              </div>
            

              <div class="col-md-2 text-right" style="padding-top:20px;"><button type="submit" class="btn btn-success" name="search">Search</button>

                <a href="workprogress_report.php"><button type="button" class="btn btn-primary" name="refresh">Refresh</button></a></div>
              </div>
            </div>
     </form>
            <br><br><br><br><br>
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
			<?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>		
					<div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <span>
                                    <!-- <button onClick='javascript:location.href="daily_progress_report.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD DAILY REPORT</button> -->
                                <a href="workprogress_report.php" class="btn btn-success">Approved</a>
                                <a href="pending_workprogress_report.php" class="btn btn-danger">Pending</a>
								</span>
								
								
								
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="dlrtbl">
                                        <thead> 
											      <tr> 
												                        <th>Sl.no</th>
										                        		<th>DPR Date</th>
                                                <th>Creation Date</th>
                                                <th>Employee Name</th>
                                                <th>Cost Center</th>                                              
                                                <th>Sub Project</th>
                                                <th>District</th>
                                                <th>Site / Habitat Name</th>
                                                <th>vendor</th>
                                                <th>jobno</th>
                                                <th>work type</th> 
                                                <th>UOM</th>
                                                <th>No Of Labor Used</th>
                                                <th>Assign Qty</th> 
                                                <th>Unit Rate</th>
                                                <th>Complete Qty</th> 
                                                <th>acv %</th>
                                                <th>acv amount</th>
                                                <th>Remarks</th>
										      	</tr> 
										</thead> 
                                        <tbody>
                         <?php	

                                $WhereCondition = '1=1';

                       if(isset($_POST['search'])){ 

                           extract($_POST);

                                  $pct_id;
                                  $job_id;
                                  $fdate;
                                  $tdate;

                          $WhereCondition .= ($pct_id != '') ? ' AND y.project_name IN ('.$pct_id.')' : '';
                          $WhereCondition .= ($job_id != '') ? ' AND y.jo_no IN ('.$job_id.')' : '';
                          $WhereCondition .= ($empname != '') ? ' AND y.vendor_name IN ('.$empname.')' : '';

                          if($fdate!=""  && $tdate!=""){
                            $WhereCondition .= " AND (k.dpr_date BETWEEN '$fdate' AND '$tdate')";
                          }

                        }
                
                            $usid = $_SESSION['ERP_SESS_ID'];
                            // $test = "SELECT x.id as viewid, x.approve,x.created_on as report_date,d.fullname FROM `prj_dpr_work` x , `mstr_emp` d WHERE x.report_submit_by = $usid AND x.report_submit_by = d.id AND x.status ='1' limit $start,$limit";

                           // echo "SELECT DISTINCT z.pname,e.alias_name,e.uom, x.created_on as report_date,d.fullname,a.vendor_name as vanm, f.spname,h.distname ,y.* FROM `prj_dpr_work` x , `prj_dpr_subwork` y, `prj_district` h, `prj_project` z, `mstr_emp` d ,`prj_subproject` f ,`prj_vendor` a,`prj_sub_bms` e WHERE x.report_submit_by = d.id AND x.unique_id = y.unique_id AND y.project_name = z.id AND y.did = h.id AND y.vendor_name = a.id AND  y.sub_prj_id = f.id AND x.status ='1' AND y.sub_work = e.id AND $WhereCondition  ORDER BY x.`id` DESC ";

                             $test = "SELECT DISTINCT 
                                        z.pname,
                                        e.alias_name,
                                        e.uom, 
                                        x.created_on AS report_date,
                                        d.fullname,
                                        a.vendor_name AS vanm, 
                                        f.spname,
                                        k.dpr_date,
                                        h.distname,
                                        y.*
                                    FROM 
                                        prj_dpr_work x
                                    JOIN 
                                        prj_dpr_subwork y ON x.unique_id = y.unique_id
                                    LEFT JOIN 
                                        prj_dpr k ON x.last_dpr_id = k.id 
                                    JOIN 
                                        prj_district h ON y.did = h.id
                                    JOIN 
                                        prj_project z ON y.project_name = z.id
                                    JOIN 
                                        mstr_emp d ON x.report_submit_by = d.id
                                    JOIN 
                                        prj_subproject f ON y.sub_prj_id = f.id
                                    JOIN 
                                        prj_vendor a ON y.vendor_name = a.id
                                    JOIN 
                                        prj_sub_bms e ON y.sub_work = e.id
                                    WHERE 
                                        x.status = '1' 
                                        AND x.approve = '1' AND $WhereCondition GROUP BY y.id 
                                    ORDER BY 
                                        x.id DESC ";

                            $result = mysqli_query($con,$test);
            
					
                            $i=1; 
                                while($fetchp=mysqli_fetch_object($result))
                            	    {
                            ?>
	                                    <tr> 
                                                <td><?php echo $i; ?></td>
                                                <td><?php echo $fetchp->dpr_date;?></td>
                                                
                                                <td><?php echo $fetchp->report_date;?></td>
                                                <td><?php echo $fetchp->fullname; ?></td>
                                                <td>
                                                    <?php echo $fetchp->pname; ?>
                                                </td>
                                                <td>
                                                    <?php echo $fetchp->spname; ?>
                                                </td>
                                                <td><?php echo $fetchp->distname;?></td>
                                                
                                                <td><?php echo $fetchp->habitat;?></td>
                                                <td><?php echo $fetchp->vanm;?></td>  
                                                <td><?php echo $fetchp->jo_no;?></td>
											                        	<td><?php echo $fetchp->alias_name;?></td>
                                                <td><?php echo $fetchp->uom;?></td>
                                                <td><?php echo $fetchp->no_of_labour;?></td>
                                                <td><?php $qry = mysqli_query($con,"SELECT SUM(y.`qty`) as asqty FROM `prj_vendor_assign` x, `prj_vndr_bms_assign` y WHERE x.`vendor_id` = '$fetchp->vendor_name' AND x.`unique_id` = y.`unique_id` AND y.`habitat` = '$fetchp->habitat' AND y.`bms` = '$fetchp->sub_work' and x.`vendor_jo`='$fetchp->jo_no' ");

                                                     $ftch_qry = mysqli_fetch_object($qry);
                                                    echo  $allqty = $ftch_qry->asqty;

                                                     ?>
                
                                                 </td>
                                                <td>
                                             <?php 
                                                  $selb = "SELECT y.`total`,y.`qty` FROM `prj_joborder_req` x, `prj_joborder_req_dtls` y WHERE x.`jon` = $fetchp->jo_no AND x.`uniqval` = y.`uniqcode` AND y.`bm` ='$fetchp->sub_work' AND x.`first_stage_approve` = '1' AND x.`second_stage_approve` = '1'";

                                                    $resb = mysqli_query($con,$selb);
                                                    $fetc = mysqli_fetch_object($resb);

                                                    echo $unitval = $fetc->total/$fetc->qty;
                                                   


                                                  ?></td>
                                                <td><?php echo $fetchp->wrkng_unit;?></td>

                                                <td><?php echo  $fetchp->work_percent;?></td>
                                                <td>
                                                    <?php

                                                    $wrkvalqry = mysqli_query($con,"SELECT SUM(a.work_value) as work_value FROM prj_dpr_subwork a  WHERE  a.sub_work=$fetchp->sub_work AND a.jo_no=$fetchp->jo_no AND a.status='1' AND a.activity LIKE '%Completed%' ");
                                                    //$testing=2;
                                                    $wrkvalress = mysqli_fetch_assoc($wrkvalqry);
                                                    $avwrkval=$wrkvalress['work_value'];
                                                    if (is_null($avwrkval)) {
                                                        //$testing=4;
                                                        $wrkvalqry2 = mysqli_query($con,"SELECT SUM(a.work_value) as work_value FROM prj_dpr_subwork a  WHERE  a.sub_work=$fetchp->sub_work AND a.jo_no=$fetchp->jo_no AND a.status='1' ");
                                                        $wrkvalress2 = mysqli_fetch_assoc($wrkvalqry2);
                                                        $avwrkval=$wrkvalress2['work_value'];
                                                    }
                                                    ?>

                                                  <?php echo  $fetchp->work_value;?></td>
                                                   <td><?php echo $fetchp->work_remark;?></td>
										</tr> 
                                  <?php $i++; } ?>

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
        <center> <?php require_once('../../footer.php'); ?> </center>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>


                      <?php

                        $qryprj = mysqli_query($con,"SELECT * FROM prj_project WHERE status = '1' ");

                      

                        while ($rprj = mysqli_fetch_object($qryprj)) { 

                          $sel = (isset($_POST['pct_id']) && $_POST['pct_id'] == $rprj->id) ? "selected" : '' ;

                          echo "<option value='". $rprj->id."' ".$sel.">" . $rprj->pname."</option>";

                        }

                      ?>

                    </select>

                </div>

              </div>

            

              <div class="col-lg-2">   

                <div class="form-group"> 

                    <label for="job">JOB ORDER NO.</label>

                    <select name="job_id" id="job" class="form-control">

                           <option value="">Select job order NO.</option>

                      <?php

                        

                          $sql = "SELECT * from `prj_joborder_req` where `first_stage_approve`= '1' and `second_stage_approve`= '1'  ";

                          $res = mysqli_query($con, $sql);

                          if(mysqli_num_rows($res) > 0) {

                            

                            while($row = mysqli_fetch_object($res)) {

                              $sel = (isset($_POST['job_id']) && $_POST['job_id'] == $row->jon) ? "selected" : '' ;  

                              echo "<option value='".$row->jon."' ".$sel.">".$row->jon."</option>";

                            }

                          }

                

                       
                      ?>

                    </select>

                </div>
              </div>
            
              <div class="col-lg-2">   

                  <div class="form-group"> 

                      <label for="fdate">From Date</label>

                      <input type="date" name="fdate" id="fdate" class="form-control" value="<?php if(isset($_POST['fdate']) && $_POST['fdate']!=""){echo $_POST['fdate'];}?>">
                  </div>
              </div>
              <div class="col-lg-2">   

                  <div class="form-group"> 

                      <label for="tdate">To Date</label>

                      <input type="date" name="tdate" id="tdate" class="form-control" value="<?php if(isset($_POST['tdate']) && $_POST['tdate']!=""){echo $_POST['tdate'];}?>">
                  </div>
              </div>
            

              <div class="col-md-2 text-right" style="padding-top:20px;"><button type="submit" class="btn btn-success" name="search">Search</button>

                <a href="workprogress_report.php"><button type="button" class="btn btn-primary" name="refresh">Refresh</button></a></div>
              </div>
            </div>
     </form>
            <br><br><br><br><br>
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
			<?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>		
					<div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <span>
                                    <!-- <button onClick='javascript:location.href="daily_progress_report.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD DAILY REPORT</button> -->
                                <a href="workprogress_report.php" class="btn btn-success">Approved</a>
                                <a href="pending_workprogress_report.php" class="btn btn-danger">Pending</a>
								</span>
								
								
								
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="dlrtbl">
                                        <thead> 
											      <tr> 
												                        <th>Sl.no</th>
										                        		<th>DPR Date</th>
                                                <th>Creation Date</th>
                                                <th>Employee Name</th>
                                                <th>Cost Center</th>                                              
                                                <th>Sub Project</th>
                                                <th>District</th>
                                                <th>Site / Habitat Name</th>
                                                <th>vendor</th>
                                                <th>jobno</th>
                                                <th>work type</th> 
                                                <th>UOM</th>
                                                <th>No Of Labor Used</th>
                                                <th>Assign Qty</th> 
                                                <th>Unit Rate</th>
                                                <th>Complete Qty</th> 
                                                <th>acv %</th>
                                                <th>acv amount</th>
                                                <th>Remarks</th>
										      	</tr> 
										</thead> 
                                        <tbody>
                         <?php	

                                $WhereCondition = '1=1';

                       if(isset($_POST['search'])){ 

                           extract($_POST);

                                  $pct_id;
                                  $job_id;
                                  $fdate;
                                  $tdate;

                          $WhereCondition .= ($pct_id != '') ? ' AND y.project_name IN ('.$pct_id.')' : '';
                          $WhereCondition .= ($job_id != '') ? ' AND y.jo_no IN ('.$job_id.')' : '';
                          $WhereCondition .= ($empname != '') ? ' AND y.vendor_name IN ('.$empname.')' : '';

                          if($fdate!=""  && $tdate!=""){
                            $WhereCondition .= " AND (k.dpr_date BETWEEN '$fdate' AND '$tdate')";
                          }

                        }
                
                            $usid = $_SESSION['ERP_SESS_ID'];
                            // $test = "SELECT x.id as viewid, x.approve,x.created_on as report_date,d.fullname FROM `prj_dpr_work` x , `mstr_emp` d WHERE x.report_submit_by = $usid AND x.report_submit_by = d.id AND x.status ='1' limit $start,$limit";

                           // echo "SELECT DISTINCT z.pname,e.alias_name,e.uom, x.created_on as report_date,d.fullname,a.vendor_name as vanm, f.spname,h.distname ,y.* FROM `prj_dpr_work` x , `prj_dpr_subwork` y, `prj_district` h, `prj_project` z, `mstr_emp` d ,`prj_subproject` f ,`prj_vendor` a,`prj_sub_bms` e WHERE x.report_submit_by = d.id AND x.unique_id = y.unique_id AND y.project_name = z.id AND y.did = h.id AND y.vendor_name = a.id AND  y.sub_prj_id = f.id AND x.status ='1' AND y.sub_work = e.id AND $WhereCondition  ORDER BY x.`id` DESC ";

                             $test = "SELECT DISTINCT 
                                        z.pname,
                                        e.alias_name,
                                        e.uom, 
                                        x.created_on AS report_date,
                                        d.fullname,
                                        a.vendor_name AS vanm, 
                                        f.spname,
                                        k.dpr_date,
                                        h.distname,
                                        y.*
                                    FROM 
                                        prj_dpr_work x
                                    JOIN 
                                        prj_dpr_subwork y ON x.unique_id = y.unique_id
                                    LEFT JOIN 
                                        prj_dpr k ON x.last_dpr_id = k.id 
                                    JOIN 
                                        prj_district h ON y.did = h.id
                                    JOIN 
                                        prj_project z ON y.project_name = z.id
                                    JOIN 
                                        mstr_emp d ON x.report_submit_by = d.id
                                    JOIN 
                                        prj_subproject f ON y.sub_prj_id = f.id
                                    JOIN 
                                        prj_vendor a ON y.vendor_name = a.id
                                    JOIN 
                                        prj_sub_bms e ON y.sub_work = e.id
                                    WHERE 
                                        x.status = '1' 
                                        AND x.approve = '1' AND $WhereCondition GROUP BY y.id 
                                    ORDER BY 
                                        x.id DESC ";

                            $result = mysqli_query($con,$test);
            
					
                            $i=1; 
                                while($fetchp=mysqli_fetch_object($result))
                            	    {
                            ?>
	                                    <tr> 
                                                <td><?php echo $i; ?></td>
                                                <td><?php echo $fetchp->dpr_date;?></td>
                                                
                                                <td><?php echo $fetchp->report_date;?></td>
                                                <td><?php echo $fetchp->fullname; ?></td>
                                                <td>
                                                    <?php echo $fetchp->pname; ?>
                                                </td>
                                                <td>
                                                    <?php echo $fetchp->spname; ?>
                                                </td>
                                                <td><?php echo $fetchp->distname;?></td>
                                                
                                                <td><?php echo $fetchp->habitat;?></td>
                                                <td><?php echo $fetchp->vanm;?></td>  
                                                <td><?php echo $fetchp->jo_no;?></td>
											                        	<td><?php echo $fetchp->alias_name;?></td>
                                                <td><?php echo $fetchp->uom;?></td>
                                                <td><?php echo $fetchp->no_of_labour;?></td>
                                                <td><?php $qry = mysqli_query($con,"SELECT SUM(y.`qty`) as asqty FROM `prj_vendor_assign` x, `prj_vndr_bms_assign` y WHERE x.`vendor_id` = '$fetchp->vendor_name' AND x.`unique_id` = y.`unique_id` AND y.`habitat` = '$fetchp->habitat' AND y.`bms` = '$fetchp->sub_work' and x.`vendor_jo`='$fetchp->jo_no' ");

                                                     $ftch_qry = mysqli_fetch_object($qry);
                                                    echo  $allqty = $ftch_qry->asqty;

                                                     ?>
                
                                                 </td>
                                                <td>
                                             <?php 
                                                  $selb = "SELECT y.`total`,y.`qty` FROM `prj_joborder_req` x, `prj_joborder_req_dtls` y WHERE x.`jon` = $fetchp->jo_no AND x.`uniqval` = y.`uniqcode` AND y.`bm` ='$fetchp->sub_work' AND x.`first_stage_approve` = '1' AND x.`second_stage_approve` = '1'";

                                                    $resb = mysqli_query($con,$selb);
                                                    $fetc = mysqli_fetch_object($resb);

                                                    echo $unitval = $fetc->total/$fetc->qty;
                                                   


                                                  ?></td>
                                                <td><?php echo $fetchp->wrkng_unit;?></td>

                                                <td><?php echo  $fetchp->work_percent;?></td>
                                                <td>
                                                    <?php

                                                    $wrkvalqry = mysqli_query($con,"SELECT SUM(a.work_value) as work_value FROM prj_dpr_subwork a  WHERE  a.sub_work=$fetchp->sub_work AND a.jo_no=$fetchp->jo_no AND a.status='1' AND a.activity LIKE '%Completed%' ");
                                                    //$testing=2;
                                                    $wrkvalress = mysqli_fetch_assoc($wrkvalqry);
                                                    $avwrkval=$wrkvalress['work_value'];
                                                    if (is_null($avwrkval)) {
                                                        //$testing=4;
                                                        $wrkvalqry2 = mysqli_query($con,"SELECT SUM(a.work_value) as work_value FROM prj_dpr_subwork a  WHERE  a.sub_work=$fetchp->sub_work AND a.jo_no=$fetchp->jo_no AND a.status='1' ");
                                                        $wrkvalress2 = mysqli_fetch_assoc($wrkvalqry2);
                                                        $avwrkval=$wrkvalress2['work_value'];
                                                    }
                                                    ?>

                                                  <?php echo  $fetchp->work_value;?></td>
                                                   <td><?php echo $fetchp->work_remark;?></td>
										</tr> 
                                  <?php $i++; } ?>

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
        <center> <?php require_once('../../footer.php'); ?> </center>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>
