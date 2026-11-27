<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php error_reporting(E_ERROR | E_PARSE);?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cheque request : Suryam Group</title>
    <!-- Bootstrap Core CSS -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <!-- MetisMenu CSS -->
    <link href="../css/metisMenu.min.css" rel="stylesheet">
    <!-- Timeline CSS -->
    <link href="../css/timeline.css" rel="stylesheet">
    <!-- Morris Charts CSS -->
    <link href="../css/morris.css" rel="stylesheet">
    <!-- Custom Fonts -->
    <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
    <![endif]-->
    <!-- jQuery -->
    <script src="../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../js/bootstrap.min.js"></script>
    <link rel="shortcut icon" href="../images/favicon.png" />
    <!-- Data tables-->
    <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
    <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
    <!--Choosen typing select style-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
    <!-- DATETIMEPICKER CDNs -->
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
    <link rel="stylesheet" href=
    "https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

    <!-- Custom CSS -->
    <link href="../css/startmin.css" rel="stylesheet">
    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>

    <!--//Clock-->

    <script>
    $(document).ready(function(){
      startclock ();
    })
    </script>
    <script>
      $(function(){
        $('#datepicker1, #datepicker2').datetimepicker({
          format:'YYYY-MM-DD',
        });
      });
    </script>
    <script>
      $(document).ready(function(){
        //Pagination numbers
        $('#dlrtbl').DataTable({
            dom: 'lBfrtip',
              scrollY: 300,
              scrollX: true,
              buttons: [
                  'csv', 'excel', 'pdf', 'print'
              ]
        });
      });
    </script>
    <script>
      $(document).ready(function(){
        //Pagination numbers
        $('#dolrtbl').DataTable({
        "pagingType": "simple_numbers"
        });
      });
    </script>
    <script>
      $(document).ready(function(){
        //Pagination numbers
        $('#dollartbl').DataTable({
        "pagingType": "simple_numbers"
        });
      });
    </script>
  </head>
  <body>
    <div id="wrapper">
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
         <?php require_once('../header.php'); // include Header Portion ?>
         <?php require_once('../menu.php'); // include Menu Portion ?>
      </nav>
      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h4 class="page-header mark  alert-success p-3">Cheque Request List</h4>
            <?php $sessionid=$_SESSION['ERP_SESS_ID'];?>
          </div>
          <!-- /.col-lg-12 -->
          <div class="col-lg-12 col-md-12 col-sm-12">
                      <div class="col-lg-10">
                        <form name='search' method='get'>
                          <div class="col-lg-4">
                          <div class="form-group">
                            <div class='input-group datetimepicker1' id='datepicker1'> 
                              <input type="text" class="form-control" placeholder="From Date" autocomplete="off" value="<?php echo isset($_GET['date1']) ? $_GET['date1'] : '' ?>" name="date1" id="date1">
                              <span class="input-group-addon">                          
                                <span class="glyphicon glyphicon-calendar"></span>
                              </span>               
                            </div>
                          </div>
                          </div>
                          <div class="col-lg-4">
                          <div class="form-group">
                            <div class='input-group datetimepicker1' id='datepicker2'> 
                            <input type="text" class="form-control" placeholder="To Date" autocomplete="off" value="<?php echo isset($_GET['date2']) ? $_GET['date2'] : '' ?>" name="date2" id="date2">
                               <span class="input-group-addon">                          
                                <span class="glyphicon glyphicon-calendar"></span>                        
                              </span>               
                            </div>
                          </div>
                          </div>
                          <div class="col-lg-1">
                          <input type="submit" name="srcbtn" id="srcbtn" value="Search" class="btn btn-success">
                          </div>
                          <div class="col-lg-1">
                            <a href="cheque_requestreport.php" type="button" class="btn btn-info"><span class = "glyphicon glyphicon-refresh"><span></a>
                          </div>
                        </form>
                      </div>
                      <div class="col-lg-2">
                        
                      </div>
                    </div>
        </div>
        <div class ="row">
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">
              <div class="panel-heading" style="height: 40px;">
              <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
              
                <button onClick='javascript:location.href="cheqrequestentry.php"' class="btn btn-success btn-xs" style="font-weight: bold;">Cheque Request Entry</button>
              </div>
              <div class="col-lg-9 col-md-9 col-sm-9 col-xs-9">
                    <?php 
							$todt = $_GET['date2'];
							$fromdt = $_GET['date1'];

					?>
                    <form method="post" class="form-inline" action="downld_cheque_request_reprt.php?todt=<?php echo $todt ?>&fromdt=<?php echo $fromdt ?>"> 
						<input type="submit" style="margin-left: 10px;" name="smtdown_treport" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
					</form>
					<form method="post" class="form-inline" action="downld_cheque_request_reprt_xlxs.php?todt=<?php echo $todt ?>&fromdt=<?php echo $fromdt ?>">
						<input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
					</form>
              </div>
              </div>
              <div class="panel-body">
                <!-- uy -->
                <div class="panel tabbed-panel panel-info">
                  <div class="panel-heading clearfix">
                    <div style="margin-left:20px;" id="tabs_div">
                      <ul class="nav nav-tabs" style="font-weight: bold">
                        <li class="active"><a href="#tab-primary-1" data-toggle="tab" id="all">
                          <?php
                            $erpidsession = $_SESSION['ERP_SESS_ID'];

                            //$result = mysqli_query($con,"SELECT x.*,y.`id` FROM `chq_rqentry` x,`mstr_emp` y WHERE x.`enteredby`=y.`id` ORDER BY x.`id` DESC");
                            $result = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `chq_rqentry` x,`mstr_emp` y WHERE x.enteredby=y.id ORDER BY x.`id` DESC");
                            $total_results = mysqli_num_rows($result); ?>
                            All (<?php echo "$total_results"?>)</a>
                        </li>

                        <li><a href="#tab-primary-2" data-toggle="tab" id="pending" class="tab_a">
                          <?php 
                          $adtn=''; 
                          $getdtls = mysqli_query($con, "SELECT deparment_hed FROM `chq_rqentry` WHERE `status`='1' ");
                          while($ftch_depthed = mysqli_fetch_object($getdtls)){

                            $dept_headapvl = $ftch_depthed->deparment_hed; 
                            ///// Department Head Approval --1st stage approval
                            if ($erpidsession == $dept_headapvl) { 
                              
                              $adtn=" AND x.`aprvl_status`= '0' AND x.`deparment_hed`='$erpidsession'";
                            }
                          }
                          ///// Department Head Approval --1st stage approval

                          $finempid = array("1"); // kk sir = 216 --2nd stage approval
                          $finhdid = array("43"); //43=samarendra sangram sir -- 3rd stage approval
                          if (in_array($_SESSION['ERP_SESS_ID'], $finempid)) {
                            $adtn=" AND x.`aprvl_status`= '1' ";
                         
                          }
                          if (in_array($_SESSION['ERP_SESS_ID'], $finhdid)) {
                            $adtn=" AND x.`aprvl_status`= '2' ";
                          }
                          $result = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `chq_rqentry` x
                           LEFT JOIN `mstr_emp` y ON y.`id`= x.`enteredby` 
                           WHERE x.`holdstatus`='0' ".$adtn." ORDER BY x.`id` DESC ");
                         
                          if($adtn!='') {
                            $total_results = mysqli_num_rows($result);
                          } else {
                            $total_results = 0;
                          } 

                            
                          //////////////////////////////////////////////////
                          ?>
                            My Pendings (<?php echo $total_results; ?>)</a>
                        </li>
                        

                        <li><a href="#tab-primary-3" data-toggle="tab" id="hold">
                          <?php
                          $result = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `chq_rqentry` x
                            LEFT JOIN `mstr_emp` y ON y.`id`= x.`enteredby` 
                            WHERE x.`holdstatus`='1' ".$adtn." ORDER BY x.`id` DESC ");
                          if($adtn!=''){
                            $total_results = mysqli_num_rows($result);
                          }else{
                            $total_results = 0;
                          } ?>
                          My Holds (<?php echo $total_results; ?>)</a>
                        </li>
                      </ul>
                    </div>
                  </div>
                  <div class="panel-body">
                    <div class="tab-content">
                      <div class="tab-pane fade in active" id="tab-primary-1">
                        <div class="table-responsive">
                          <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
                            <thead>
                              <tr> 
                                <th>Sl.No.</th>
                                <th>Date</th>
                                <th>Cheques Request Number</th>
                                <th>Purpose</th>
                                <th>Cheque Type</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Operations</th>
                              </tr> 
                            </thead>
                            <tbody>
                            <?php
                             $date1 = date("Y-m-d", strtotime($_GET['date1']));
                             $date2 = date("Y-m-d", strtotime($_GET['date2']));
                             if(isset($_GET['date1']) && isset($_GET['date2'])){
                                $result = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `chq_rqentry` x,`mstr_emp` y WHERE x.enteredby=y.id AND DATE(DATE_FORMAT (x.`entrydate`,'%Y-%m-%d')) BETWEEN '$date1' AND '$date2' ORDER BY x.`id` DESC");
                             }
                             else{
                                $result = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `chq_rqentry` x,`mstr_emp` y WHERE x.enteredby=y.id ORDER BY x.`id` DESC");
                                }
                            $total_results = mysqli_num_rows($result); 
                            $st=1;
                            while($fetch=mysqli_fetch_object($result))  
                            { $id=$fetch->id; ?>
                              <tr>
                                <td><?php  echo $st; ?></td>
                                <td><?php  echo $fetch->entrydate; ?></td>
                                <td><?php  echo $fetch->chquniqnm; ?></td>
                                <td>
                                  <?php 
                                  if($fetch->propstyp=='1') {
                                    echo "SUPPLY";
                                  }
                                  else
                                  {
                                    if($fetch->prpsnm==0) {
                                      echo "OTHERS(SPECIFY DETAILS)";
                                    }else if($fetch->prpsnm==2){  
                                      echo "Insurance";
                                    }else if($fetch->prpsnm==3){  
                                      echo "Finance";                       
                                    }else if($fetch->prpsnm==4){  
                                      echo "New account Opening";                       
                                    }else if($fetch->prpsnm==5){  
                                      echo "For Unsecured Loan";                     
                                    }else if($fetch->prpsnm==6){  
                                      echo "DD";                       
                                    }else if($fetch->prpsnm==7){  
                                      echo "FD";                       
                                    }else if($fetch->prpsnm==8){  
                                      echo "Vendor";                       
                                    }else if($fetch->prpsnm==9){  
                                      echo "Transporter";                       
                                    }else if($fetch->prpsnm==10){ 
                                      echo "Employee";                      
                                    }
                                  } ?> 
                                </td>
                                <td><?php  echo $fetch->chqtyp; ?></td>
                                <td><?php  echo $fetch->amount; ?></td>
                                <td>
                                  <?php 
                                  $holdstatus=$fetch->holdstatus;
                                  if($holdstatus=='1'){ ?>                
                                  <button class="btn btn-danger btn-xs"><b>On Hold</b></button>
                                  <?php }else{ 
                                  $aprv=$fetch->aprvl_status;
                                  if($aprv=='0'){ ?>
                                  <button class="btn btn-link btn-xs"><b>Raised</b></button>
                                  <?php  } 
                                  if($aprv=='1'){ ?>
                                  <button class="btn btn-info btn-xs"><b>Passed</b></button>
                                  <?php  } 
                                  if($aprv=='2'){ ?>
                                  <button class="btn btn-primary btn-xs"><b>Approved</b></button>
                                  <?php } 
                                  if($aprv=='3'){ ?>
                                  <button class="btn btn-success btn-xs"><b>Released</b></button>
                                  <?php  }
                                  if($aprv=='4'){ ?>
                                    <button class="btn btn-secondary btn-xs"><b>Cancel</b></button>
                                  <?php }
                                  } ?>
                                </td>
                                <td>
                                  <?php $aprvstg=$fetch->aprvl_status;  $created_by=$fetch->created_by; if( $aprvstg=='0' && $created_by==$sessionid ){?> 
                                  <a href="cheqrequestentry.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                  <?php } ?>
                                  <a href="chqentryview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                </td>
                              </tr>
                            <?php
                            $st++;
                            }
                            // Error Message For Record Not Found.
                            ?>
                            </tbody>
                          </table>
                        </div>
                      </div>
                      <div class="tab-pane fade" id="tab-primary-2">
                        <div class="table-responsive">
                          <table id="dolrtbl" class="table table-striped table-hover table-bordered" width="100%">
                            <thead>
                              <tr> 
                                <th>Sl.No.</th>
                                <th>Date</th>
                                <th>Cheques Request Number</th>
                                <th>Purpose</th>
                                <th>Cheque Type</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Operations</th>
                              </tr> 
                            </thead>
                            <tbody>
                            <?php
                             $date1 = date("Y-m-d", strtotime($_GET['date1']));
                             $date2 = date("Y-m-d", strtotime($_GET['date2']));
                             if(isset($_GET['date1']) && isset($_GET['date2'])){
                                $result = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `chq_rqentry` x
                                LEFT JOIN `mstr_emp` y ON y.`id`= x.`enteredby` 
                                WHERE x.`holdstatus`='0' ".$adtn." AND DATE(DATE_FORMAT (x.`entrydate`,'%Y-%m-%d')) BETWEEN '$date1' AND '$date2' ORDER BY x.`id` DESC ");
                             }
                             else{
                                $result = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `chq_rqentry` x
                                LEFT JOIN `mstr_emp` y ON y.`id`= x.`enteredby` 
                                WHERE x.`holdstatus`='0' ".$adtn." ORDER BY x.`id` DESC ");
                                }
                            if($adtn!=''){
                              $total_results = mysqli_num_rows($result);
                            }else{
                              $total_results = 0;
                            }

                            if($total_results>0)
                            {
                              $st=1;
                              while($fetch=mysqli_fetch_object($result))  
                              { 
                                $id=$fetch->id; ?>
                                <tr>
                                  <td><?php  echo $st; ?></td>
                                  <td><?php  echo $fetch->entrydate; ?></td>
                                  <td><?php  echo $fetch->chquniqnm; ?></td>
                                  <td>
                                  <?php 
                                  if($fetch->propstyp=='1') {
                                      echo "SUPPLY</option>";
                                  }else{
                                    if($fetch->prpsnm==0) {
                                      echo "OTHERS(SPECIFY DETAILS)";
                                    }else if($fetch->prpsnm==2){  
                                      echo "Insurance";
                                    }else if($fetch->prpsnm==3){  
                                      echo "Finance";                       
                                    }else if($fetch->prpsnm==4){  
                                      echo "New account Opening";                       
                                    }else if($fetch->prpsnm==5){  
                                      echo "For Unsecured Loan";                     
                                    }else if($fetch->prpsnm==6){  
                                      echo "DD";                       
                                    }else if($fetch->prpsnm==7){  
                                      echo "FD";                       
                                    }else if($fetch->prpsnm==8){  
                                      echo "Vendor";                       
                                    }else if($fetch->prpsnm==9){  
                                      echo "Transporter";                       
                                    }else if($fetch->prpsnm==10){ 
                                      echo "Employee";                      
                                    }
                                  }
                                  ?> 
                                  </td>
                                  <td><?php  echo $fetch->chqtyp; ?></td>
                                  <td><?php  echo $fetch->amount; ?></td>
                                  <td>
                                    <?php 
                                    $holdstatus=$fetch->holdstatus;
                                    if($holdstatus=='1'){ ?>                
                                    <button class="btn btn-danger btn-xs"><b>On Hold</b></button>
                                    <?php }else{ 
                                    $aprv=$fetch->aprvl_status;
                                    if($aprv=='0'){ ?>
                                    <button class="btn btn-link btn-xs"><b>Raised</b></button>
                                    <?php  } 
                                    if($aprv=='1'){ ?>
                                    <button class="btn btn-info btn-xs"><b>Passed</b></button>
                                    <?php  } 
                                    if($aprv=='2'){ ?>
                                    <button class="btn btn-primary btn-xs"><b>Approved</b></button>
                                    <?php } 
                                    if($aprv=='3'){ ?>
                                    <button class="btn btn-success btn-xs"><b>Released</b></button>
                                    <?php  }
                                    if($aprv=='4'){ ?>
                                      <button class="btn btn-secondary btn-xs"><b>Cancel</b></button>
                                    <?php } 
                                    } ?>
                                  </td>
                                  <td>
                                    <?php 
                                    $aprvstg=$fetch->aprvl_status;  
                                    $created_by=$fetch->created_by; 
                                    if( $aprvstg=='0' && $created_by==$sessionid ){?> 
                                    <a href="cheqrequestentry.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                    <?php } ?> 
                                    <a href="chqentryview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                  </td>
                                </tr>  
                              <?php $st++; 
                              }
                            } ?>
                          </tbody>
                        </table>
                      </div>
                    </div>                                    
                    <div class="tab-pane fade" id="tab-primary-3">
                      <div class="table-responsive">
                        <table id="dollartbl" class="table table-striped table-hover table-bordered" width="100%">
                          <thead>
                            <tr> 
                              <th>Sl.No.</th>
                              <th>Date</th>
                              <th>Cheques Request Number</th>
                              <th>Purpose</th>
                              <th>Cheque Type</th>
                              <th>Amount</th>
                              <th>Status</th>
                              <th>Operations</th>
                            </tr>  
                          </thead>
                          <tbody>
                          <?php 
                          //$result = mysqli_query($con,"SELECT x.*,y.`id` FROM `chq_rqentry` x,`mstr_emp` y WHERE x.`enteredby`=y.`id` AND x.`holdstatus`='1' ".$adtn." ORDER BY x.`id` DESC");
                          if(isset($_GET['date1']) && isset($_GET['date2'])){
                            $result = mysqli_query($con,"SELECT x.*,y.`fullname`,z.`department_id` FROM `chq_rqentry` x
                            LEFT JOIN `mstr_emp` y ON y.`id`= x.`enteredby` 
                            LEFT JOIN hr_employee_service_register z ON z.emp_name=y.id 
                            WHERE x.`holdstatus`='1' ".$adtn." AND DATE(DATE_FORMAT (x.`entrydate`,'%Y-%m-%d')) BETWEEN '$date1' AND '$date2' ORDER BY x.`id` DESC ");
                         }
                         else{
                            $result = mysqli_query($con,"SELECT x.*,y.`fullname`,z.`department_id` FROM `chq_rqentry` x
                            LEFT JOIN `mstr_emp` y ON y.`id`= x.`enteredby` 
                            LEFT JOIN hr_employee_service_register z ON z.emp_name=y.id 
                            WHERE x.`holdstatus`='1' ".$adtn." ORDER BY x.`id` DESC ");
                            }
                          
                          $total_results = mysqli_num_rows($result); 

                          if($adtn!=''){
                            $total_results = mysqli_num_rows($result);
                          }else{
                            $total_results = 0;
                          }
                          $st=1;
                          if($total_results>0)
                          {
                            while($fetch=mysqli_fetch_object($result))  
                            { $id=$fetch->id; ?>
                              <tr>
                                <td><?php  echo $st; ?></td>
                                <td><?php  echo $fetch->entrydate; ?></td>
                                <td><?php  echo $fetch->chquniqnm; ?></td>
                                <td>
                                  <?php 
                                  if($fetch->propstyp=='1') {
                                    echo "SUPPLY</option>";
                                  }else{
                                    if($fetch->prpsnm==0) {
                                      echo "OTHERS(SPECIFY DETAILS)";
                                    }else if($fetch->prpsnm==2){  
                                      echo "Insurance";
                                    }else if($fetch->prpsnm==3){  
                                      echo "Finance";                       
                                    }else if($fetch->prpsnm==4){  
                                      echo "New account Opening";                       
                                    }else if($fetch->prpsnm==5){  
                                      echo "For Unsecured Loan";                     
                                    }else if($fetch->prpsnm==6){  
                                      echo "DD";                       
                                    }else if($fetch->prpsnm==7){  
                                      echo "FD";                       
                                    }else if($fetch->prpsnm==8){  
                                      echo "Vendor";                       
                                    }else if($fetch->prpsnm==9){  
                                      echo "Transporter";                       
                                    }else if($fetch->prpsnm==10){ 
                                      echo "Employee";                      
                                    }
                                  }
                                  ?> 
                                </td>
                                <td><?php  echo $fetch->chqtyp; ?></td>
                                <td><?php  echo $fetch->amount; ?></td>
                                <td>
                                  <?php 
                                  $holdstatus=$fetch->holdstatus;
                                  if($holdstatus=='1'){ ?>                
                                  <button class="btn btn-danger btn-xs"><b>On Hold</b></button>
                                  <?php }else{ 
                                  $aprv=$fetch->aprvl_status;
                                  if($aprv=='0'){ ?>
                                  <button class="btn btn-link btn-xs"><b>Raised</b></button>
                                  <?php  } 
                                  if($aprv=='1'){ ?>
                                  <button class="btn btn-info btn-xs"><b>Passed</b></button>
                                  <?php  } 
                                  if($aprv=='2'){ ?>
                                  <button class="btn btn-primary btn-xs"><b>Approved</b></button>
                                  <?php } 
                                  if($aprv=='3'){ ?>
                                  <button class="btn btn-success btn-xs"><b>Released</b></button>
                                  <?php  }
                                  if($aprv=='4'){ ?>
                                    <button class="btn btn-secondary btn-xs"><b>Cancel</b></button>
                                  <?php } 
                                  } ?>
                                </td>
                                <td>
                                  <?php $aprvstg=$fetch->aprvl_status;  $created_by=$fetch->created_by; if( $aprvstg=='0' && $created_by==$sessionid ){?> 
                                  <a href="cheqrequestentry.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                  <?php } ?> 
                                  <a href="chqentryview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                </td>
                              </tr>              
                            <?php $st++;
                            } 
                          }
                          // Error Message For Record Not Found.
                          ?>
                          </tbody>
                        </table>
                      </div>
                    </div>                                 
                   
                  </div>
                </div>
              </div>
              <!-- uy -->
              <!-- /.table-responsive -->
            </div>
            <!-- panel body ends-->
          </div>
        </div>
      </div>
      <!-- /row ends here -->
    </div>
    <!-- /#page-wrapper -->
    <?php require_once('../footer.php'); ?>
    </div>
    <!-- /#wrapper -->
    <!-- Metis Menu Plugin JavaScript -->
    <script src="../js/metisMenu.min.js"></script>
    <!-- Custom Theme JavaScript -->   
    <script src="../js/startmin.js"></script>
  </body>
</html>
<script>
  
   // $(function(){
   //  $("a[data-toggle='tab']").click(function() {
   //    alert($(this).attr("id"));
   // });
  //}); 
  /////////////////////////////
    // $(function () {
    //   $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
    //   //var target = $(e.target).attr("href");
    //   var target = $(this).attr("href");
    //   alert(target);
    //   });
    // });

    ////////////////////////////

//     $( "#tabs_div" ).tabs({
//    select: function(event, ui) {
//         if(ui.index == myTabIndex) {
//             $.post(URL, function(data){
//               ...
//             });
//         }
//    }
// });
 
</script>