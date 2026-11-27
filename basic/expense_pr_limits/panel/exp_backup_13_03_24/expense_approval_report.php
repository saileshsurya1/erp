<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php error_reporting(E_ERROR | E_PARSE);?>
<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Journal Approval List : : Suryam Group</title>
      <!-- Bootstrap Core CSS -->
      <link href="../../css/bootstrap.min.css" rel="stylesheet">
      <link href="../../css/responsive.css" rel="stylesheet">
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
      <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
      <![endif]-->
      <!-- jQuery -->
      <script src="../../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../../js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="../../images/favicon.png" />
      <!-- Data tables-->
	  <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
        <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
		<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
     
        

<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
      <!-- Custom CSS -->;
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
	  $(document).ready(function () {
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
    </head>
    <body>
      <div id="wrapper">
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
          <?php require_once('../../header.php'); // include Header Portion ?>
          <?php require_once('../../menu.php'); // include Menu Portion ?>
        </nav>
        <div id="page-wrapper">
          <section class="top-sec">
          <div class="row">
            <div class="col-lg-12">
              <h4 class="page-header mark  alert-success p-3">Journal Approval List</h4>
            </div>
			
          <!-- /.col-lg-12 -->
          <div class="col-lg-12 col-md-12 col-sm-12">
                           <form name="form" method="get">
                              <div class="form-row">
                                 <div class="form-group col-xs-12 col-sm-6 col-lg-3">
                                    <label for="pid"><b>Expense For</b></label>
                                    <select name="efor" id="efor"  class="form-control select2">
                                        <option value="">------------Select Employee-------------</option>
                                          <?php
                                              $pq = "SELECT id,fullname FROM mstr_emp"; 
                                              $pfq=mysqli_query($con,$pq); 

                                              while ($pgq = mysqli_fetch_object($pfq))
                                                      { 
                                                  $selected = ( $pgq->id==$_GET['efor'] ? ' selected' : '' );
                                                  echo '<option value="'.$pgq->id.'"'.$selected.'>'.$pgq->fullname.'</option>';
                                                  // echo '<option value="'. $pgq->id . '">' . $pgq->fullname .'</option>';
                                                      }
                                          ?>
                                  </select>
                                 </div>
                                 <div class="form-group col-xs-12 col-sm-6 col-lg-3">
                                    <label for="pid"><b>Created By</b></label>
                                    <select name="eby" id="eby"  class="form-control select2">
                                        <option value="">------------Select Employee-------------</option>
                                            <?php
                                                $pq = "SELECT id,fullname FROM mstr_emp"; 
                                                $pfq=mysqli_query($con,$pq); 

                                                while ($pgq = mysqli_fetch_object($pfq))
                                                        { 
                                                    $selected = ( $pgq->id==$_GET['eby'] ? ' selected' : '' );
                                                    echo '<option value="'.$pgq->id.'"'.$selected.'>'.$pgq->fullname.'</option>';
                                                        }
                                            ?>
                                  </select>
                                 </div>
                                 <div class="form-group col-xs-12 col-sm-6 col-lg-2">
                                    <label for="frm_dt">From Date</label>
                                    <div class='input-group date' id='datetimepicker1'>
                                    <input type="text" class="form-control" placeholder="From Date" autocomplete="off" value="<?php echo isset($_GET['date1']) ? $_GET['date1'] : '' ?>" name="date1" id="date1">
                                    <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar"></span>
                                    </span>
                                    </div>
                                 </div>
                                 <div class="form-group col-xs-12 col-sm-6 col-lg-2">
                                    <label for="to_dt">To Date</label>
                                    <div class='input-group date' id='datetimepicker2'>
                                    <input type="text" class="form-control" placeholder="To Date" autocomplete="off" value="<?php echo isset($_GET['date2']) ? $_GET['date2'] : '' ?>" name="date2" id="date2">
                                    <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar"></span>
                                    </span>
                                    </div>
                                 </div> 
                                  <div class="form-group col-xs-12 col-sm-6 col-lg-2 text-right">
                                    <div style="margin-top: 23px;">
                                      <input type="submit" id="search"  value="SEARCH" class="btn btn-primary btn-xs">
                                       <a href="expense_approval_report.php" type="button" class="btn btn-info"><span class = "glyphicon glyphicon-refresh"><span></a>
                                    </div>
                                  </div>
                              </div>
                           </form>
                        </div>
      
        </div>
          <div class ="row">
            <div class="col-lg-12">
              <div class="panel panel-default">
                <div class="panel-heading" style="height: 40px;">
					<?php 
						if(isset($_GET['efor'])){
							$efor = $_GET['efor'];
							$eby = $_GET['eby'];
							$date_1 = $_GET['date1'];
							$date_2 = $_GET['date2']; 
					?>  
					
						<form method="post" class="form-inline" action="expense_approval_pdf_reprt.php?efor=<?php echo $efor ?>&eby=<?php echo $eby ?>&date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>"> 
							<input type="submit" style="margin-left: 10px;" name="smtdown_treport" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
						</form>
						<form method="post" class="form-inline" action="Expense_Approval_reprt_xlxs.php?efor=<?php echo $efor ?>&eby=<?php echo $eby ?>&date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>">
							<input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
						</form>
						</br>
					<?php } ?>
			    </div>
				
                <div class="panel-body">
                <div class="table-responsive">
                <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
                <thead>
                <tr> 
                <th>Slno</th>
                <th>Ref No.</th> 
                <th>Expense date</th>
                <th>Expense Sheet Number</th>             
                <th>Expense For</th>
                <th>Total Amount</th>
                <th>Status</th>
                <th>Created By</th>
                <th>Created On</th>
                <th>Operations</th>
                </tr>
                </thead>
                <tbody>
                <?php  

                $enteredid=$_SESSION['ERP_SESS_ID'];
                $adtn='';
                $commempid = array("287","548","385","611","536");   // Commercial Dept Approval IDs   
                $commhdid = array("72");       // Commercial Dept Approval IDs
                $finempid = array("541","528");   // Financial Dept Approval IDs
                $finhdid = array("18");    // Financial Dept Approval IDs

                $efor = $_GET['efor'];
                $eby = $_GET['eby'];
                $date1 = date("Y-m-d", strtotime($_GET['date1']));
                $date2 = date("Y-m-d", strtotime($_GET['date2']));

                if (in_array($_SESSION['ERP_SESS_ID'], $commempid)) {
                $adtn=" OR (y.`pro_co_status`='1' AND y.`depthd_status`='1' AND y.`comm_emp_status`='0') ";
                }
                else if (in_array($_SESSION['ERP_SESS_ID'], $commhdid)) {
                $adtn = " OR (y.`pro_co_status`='1' AND y.`depthd_status`='1' AND  y.`comm_emp_status`='1' AND y.`comm_hd_status`='0')";
                }
                else if (in_array($_SESSION['ERP_SESS_ID'], $finempid)) {
                $adtn = " OR (y.`pro_co_status`='1' AND y.`depthd_status`='1' AND   y.`comm_emp_status`='1' AND y.`comm_hd_status`='1' AND   y.`fin_emp_status`='0' )";
                }   
                else if (in_array($_SESSION['ERP_SESS_ID'], $finhdid)) {
                $adtn = " OR (y.`pro_co_status`='1' AND y.`depthd_status`='1' AND   y.`comm_emp_status`='1' AND y.`comm_hd_status`='1' AND   y.`fin_emp_status`='1' AND y.`fin_hd_status`='0')";
                }
				
				if(isset($_GET['efor'])&&$_GET['efor']!= "" &&isset($_GET['eby'])&&$_GET['eby']!= ""&&isset($_GET['date1']) && isset($_GET['date2'])&&$_GET['date1']!=""&&$_GET['date2']!=""){
          $result = mysqli_query($con,"SELECT x.* FROM exp_journal_entry x ,exp_journal_approval y , mstr_emp_type z WHERE x.employee_name=z.emp_id AND x.status='1' AND z.status='1' AND x.id= y.journal_id AND      (  ( y.pro_co_status='0' AND $enteredid=z.prj_co) or ( y.depthd_status='0' AND y.pro_co_status='1' AND $enteredid=z.dept_head ) ".$adtn.") AND x.`employee_name`=$efor AND x.`entered_by`=$eby AND DATE (x.`dt`) BETWEEN '$date1' AND '$date2' ORDER BY x.id desc");
					}
          else if(isset($_GET['efor'])&&$_GET['efor']!= "" && isset($_GET['eby'])&&$_GET['eby']!= ""){
            $result = mysqli_query($con,"SELECT x.* FROM exp_journal_entry x ,exp_journal_approval y , mstr_emp_type z WHERE x.employee_name=z.emp_id AND x.status='1' AND z.status='1' AND x.id= y.journal_id AND      (  ( y.pro_co_status='0' AND $enteredid=z.prj_co) or ( y.depthd_status='0' AND y.pro_co_status='1' AND $enteredid=z.dept_head ) ".$adtn.") AND x.`employee_name`=$efor AND x.`entered_by`=$eby ORDER BY x.id desc");
            }
					else if(isset($_GET['efor'])&&$_GET['efor']!= ""){
            $result = mysqli_query($con,"SELECT x.* FROM exp_journal_entry x ,exp_journal_approval y , mstr_emp_type z WHERE x.employee_name=z.emp_id AND x.status='1' AND z.status='1' AND x.id= y.journal_id AND      (  ( y.pro_co_status='0' AND $enteredid=z.prj_co) or ( y.depthd_status='0' AND y.pro_co_status='1' AND $enteredid=z.dept_head ) ".$adtn.")AND x.`employee_name`=$efor ORDER BY x.id desc");
						}
           
					else if(isset($_GET['eby'])&&$_GET['eby']!= ""){
            $result = mysqli_query($con,"SELECT x.* FROM exp_journal_entry x ,exp_journal_approval y , mstr_emp_type z WHERE x.employee_name=z.emp_id AND x.status='1' AND z.status='1' AND x.id= y.journal_id AND      (  ( y.pro_co_status='0' AND $enteredid=z.prj_co) or ( y.depthd_status='0' AND y.pro_co_status='1' AND $enteredid=z.dept_head ) ".$adtn.")AND x.`entered_by`=$eby ORDER BY x.id desc");
						}
					else if($_GET['efor']=="" &&$_GET['eby']=="" && isset($_GET['date1']) && isset($_GET['date2'])){
						$result = mysqli_query($con,"SELECT x.* FROM exp_journal_entry x ,exp_journal_approval y , mstr_emp_type z WHERE x.employee_name=z.emp_id AND x.status='1' AND z.status='1' AND x.id= y.journal_id AND      (  ( y.pro_co_status='0' AND $enteredid=z.prj_co) or ( y.depthd_status='0' AND y.pro_co_status='1' AND $enteredid=z.dept_head ) ".$adtn.")AND DATE (x.`dt`) BETWEEN '$date1' AND '$date2' ORDER BY x.id desc");
						} 
					else{
                    $result = mysqli_query($con,"SELECT x.* FROM exp_journal_entry x ,exp_journal_approval y , mstr_emp_type z WHERE x.employee_name=z.emp_id AND x.status='1' AND z.status='1' AND x.id= y.journal_id AND      (  ( y.pro_co_status='0' AND $enteredid=z.prj_co) or ( y.depthd_status='0' AND y.pro_co_status='1' AND $enteredid=z.dept_head ) ".$adtn.") ORDER BY x.id desc");
                    
					     }
				//echo"<pre>"; print_r($result); exit;
                //  while($row = mysqli_fetch_array($result))
                // {
                //    print_r($row);exit;
                // } 

                $total_results = mysqli_num_rows($result); 
                $st=1;
                while($fetch=mysqli_fetch_object($result))  
                { ?>
                <tr>
                <td><?php  echo $st; ?></td>                                
                <?php           
                //$empname=mysqli_query($con,"select fullname from `mstr_emp` where id = '$fetch->entered_by' and status='1'");
				$empname=mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE id='$fetch->entered_by'");
                $fetchempname=mysqli_fetch_object($empname);  ?>
                <td><?php echo $fetch->ref_no; ?></td>
                <td><?php $dt = $fetch->dt; echo $dt; ?></td>
                <td><?php echo $fetch->shtno; ?></td>
                <?php 
                $qry = mysqli_query($con,"SELECT mstr_ref_id,fullname FROM mstr_emp WHERE id='$fetch->employee_name'");
                $res = mysqli_fetch_object($qry);
                if(mysqli_num_rows($qry) > 0){
                $prj_co = $res->fullname;
                }else{
                $qry = mysqli_query($con,"SELECT ref_id,emp_name FROM hr_employee_service_register WHERE id='$fetch->employee_name'");
                $res = mysqli_fetch_object($qry);
                $prj_co = $res->emp_name;
                }
                ?>
                <td><?php echo $prj_co; ?></td>
                <td>&#x20B9;<?php echo $fetch->total_amount; ?></td>
                <td>
                <?php    
                if($fetch->apprvl_stg=='1'){
                echo '<span style="color:red"><b>Pending</b>(Project Coordinator)</span>';
                }else if($fetch->apprvl_stg=='2' && $fetch->finl_aprvl=='0'){
                echo '<span style="color:red"><b>Pending</b>(Department Head)';
                }else if($fetch->apprvl_stg=='3' && $fetch->finl_aprvl=='0'){
                echo '<span style="color:red"><b>Pending</b>(Commercial Employee)</span>';
                }else if($fetch->apprvl_stg=='4' && $fetch->finl_aprvl=='0'){
                echo '<span style="color:red"><b>Pending</b>(Commercial Head)<span>';
                }else if($fetch->apprvl_stg=='5' && $fetch->finl_aprvl=='0'){
                echo '<span style="color:red"><b>Pending</b>(Financial Employee)<span>';
                }else if($fetch->apprvl_stg=='6' && $fetch->finl_aprvl=='0'){
                echo '<span style="color:red"><b>Pending</b>(Financial Head)';
                }else if($fetch->finl_aprvl=='1'){
                echo '<span style="color:green"><b>Approved</b></span';
                } ?>
                </td>
                <td><?php  echo  $fetchempname->fullname;  ?></td>                                                
                <td><?php $crtd=$fetch->created_on; echo date('Y-m-d',strtotime($crtd)); ?></td>
                <th>
                <a href="viewjournalentry.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View and Approval</b></a>
                </th>
                </tr> 
                <?php $st++; 
                }
                // Error Message For Record Not Found.
                ?>
                </tbody>
                </table>
                </div>
                <!-- /.table-responsive -->
                </div>
              <!-- panel body ends-->

              </div>
            </div>
          </div></section>
        <!-- /row ends here -->
        </div>

      <!-- /#page-wrapper -->
      <?php require_once('../../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
		<script>
			$(document).ready(function() {
			$('.select2').select2();
			});
		</script>
		<script>
		$(function () {
			$('#datetimepicker1,#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});
		});
		</script>
      <script src="../../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->     
      <script src="../../js/startmin.js"></script>
    </body>
  </html>