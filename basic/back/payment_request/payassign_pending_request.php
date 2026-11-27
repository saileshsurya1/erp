<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php 

$whrcon=""; 
if ($_GET['req_for']) {
$req_for = $_GET['req_for'];
$whrcon .=" AND x.trnscto LIKE '%".$req_for."%' ";
}
if ($_GET['orgpdfrm']) {
$orgpdfrm = $_GET['orgpdfrm'];
$whrcon .=" AND x.orgnsn_name='".$orgpdfrm."' ";
}
if ($_GET['bnkaccnt']) {
$bnkaccnt = $_GET['bnkaccnt'];
$whrcon .=" AND z.bnkacc_id='".$bnkaccnt."' ";
}
if ($_GET['from_date'] && $_GET['to_date']) {
$date1 = date("Y-m-d", strtotime($_GET['from_date']));
$date2 = date("Y-m-d", strtotime($_GET['to_date']));
$whrcon .="  AND DATE(y.`transac_dt`) BETWEEN '$date1' AND '$date2' ";
}
if ($_GET['hiddt']) {
$hiddt = $_GET['hiddt'];
}else{
$hiddt = " ";
}
if($_GET['hiddt']!=''){
  $result1 = mysqli_query($con,"SELECT x.*, x.id as payentid, y.*, y.id as bnkimpid, z.* FROM `fin_payment_entry` x, `fin_banking_imports` y, `fin_statement_preview` z WHERE x.`bnkimprt_id`=y.`id` AND x.`statement_id`=z.`id` AND x.`pay_approval_stat`='1' AND z.`status`='1' ".$whrcon." ORDER BY y.`transac_dt` DESC");
}else{
  $result1 = mysqli_query($con,"SELECT x.*, x.id as payentid, y.*, y.id as bnkimpid, z.* FROM `fin_payment_entry` x, `fin_banking_imports` y, `fin_statement_preview` z WHERE x.`bnkimprt_id`=y.`id` AND x.`statement_id`=z.`id` AND x.`pay_approval_stat`='1' AND z.`status`='1' ORDER BY y.`transac_dt` DESC");
}
//$result1 = mysqli_query($con,"SELECT x.*, x.id as payentid, y.*, y.id as bnkimpid, z.* FROM `fin_payment_entry` x, `fin_banking_imports` y, `fin_statement_preview` z WHERE x.`bnkimprt_id`=y.`id` AND x.`statement_id`=z.`id` AND x.`pay_approval_stat`='1' AND z.`status`='1' ORDER BY y.`transac_dt` DESC");
$total_creamount = 0;
$total_debamount = 0;
while($fetch1=mysqli_fetch_object($result1))
{
  if($fetch1->transac_type == 'Credit'){
    $total_creamount += $fetch1->transac_amt;
    }
    if($fetch1->transac_type == 'Debit'){
    $total_debamount += $fetch1->transac_amt;
  }
}
$totpend = mysqli_num_rows($result1);
?>
<!DOCTYPE html>
  <html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Finance Pending Request : Suryam Group</title>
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
    <link rel="shortcut icon" href="../images/favicon.png" />
    <!-- Data tables-->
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
    <link href="../../css/startmin.css" rel="stylesheet">
    <!--Clock-->
    <script src="../../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
    <script>
      $(document).ready(function(){
        startclock ();
      })
    </script>
    <!-- <script>
      $(document).ready(function(){
        //Pagination numbers
        $('#suplpeyreqtbl,#vendpeyreqtbl,#transpeyreqtbl,#gstpeyreqtbl,#cashwdpeyreqtbl,#collpeyreqtbl,#rentpeyreqtbl,#othrpeyreqtbl').DataTable({
        "pagingType": "simple_numbers"
        });
      });
    </script> -->

    <!-- <script>
      $(document).ready(function() {
        $('#suplpeyreqtbl,#vendpeyreqtbl,#transpeyreqtbl,#gstpeyreqtbl,#cashwdpeyreqtbl,#collpeyreqtbl,#rentpeyreqtbl,#othrpeyreqtbl').DataTable( {
        dom: 'lBfrtip'
        } );
      } );
    </script> -->

    <script>
      $(function(){
        $('#datepicker1, #datepicker2').datetimepicker({
          format:'YYYY-MM-DD',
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
          <div class="row">
            <div class="col-lg-12">
              <h4 class="page-header">Pending Payment Assigns</h4>
            </div>
          <!-- /.col-lg-12 -->
          </div>
          <div class ="row">
            <div class="col-lg-12">
              <div class="panel panel-default">
                <div class="panel-body">
                  <h6 style="color: red;">Total Pending : <?php echo $totpend; ?></h6>
                  <div class="panel tabbed-panel panel-primary">
                    <div class="panel-body">
                      <div class="tab-content">
                        <div class="tab-pane fade in active" id="Supplier">
                          <div class="table-responsive">
                            <div class="row">
                              <form name="form" method="get" class="forms-sample">
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="pname">Request Form</label>
                                    <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date" />
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="pname">Request To</label>
                                    <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" />
                                 </div>
                              </div>

                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="pname">Organisation</label>
                                    <select class="form-control" name="orgpdfrm" id="orgpdfrm">
                                    <option value="">--- Select Organisation ---</option>
                                    <?php
                                      $orgnsnqr = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `status`='1'");
                                      while ($fthorgnsn = mysqli_fetch_object($orgnsnqr)) {
                                        echo "<option value='".$fthorgnsn->id."'>".$fthorgnsn->organisation."</option>";
                                      }
                                    ?>
                                  </select>
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="pname">Bank Account</label>
                                    <select class="form-control" name="bnkaccnt" id="bnkaccnt">
                                      <option value="">--- Select Bank Account ---</option>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="pname">Request For</label>
                                    <input type="text" name="req_for" id="req_for" class="form-control" placeholder="Enter Request For">
                                 </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6 mt-4">
                                 <input type="submit" name="search" id="search" value="Filter" class="btn btn-info" /> 
                                 <input type="button" onClick="window.location.reload();" value="Refresh" class="btn btn-info" /> 
                                <input type="hidden" name="hiddt" value="1">
                              </div>
                            </form>
                           </div>
                           <?php 
                            if(isset($_GET['req_for'])){ 
                              $req_for = $_GET['req_for']; 
                            }
                            if(isset($_GET['orgpdfrm'])){ 
                              $orgpdfrm = $_GET['orgpdfrm']; 
                            }
                            if(isset($_GET['bnkaccnt'])){ 
                              $bnkaccnt = $_GET['bnkaccnt']; 
                            }
                            if(isset($_GET['from_date'])){ 
                              $from_date = $_GET['from_date']; 
                            }
                            if(isset($_GET['to_date'])){ 
                              $to_date = $_GET['to_date']; 
                            }
                            if(isset($_GET['hiddt'])){ 
                              $hiddt = $_GET['hiddt']; 
                            }
                           ?>
                           <div class="col-md-12">
                            <form method="post" class="form-inline" action="mis_pages/downld_pending_assign_payment_reprt.php?req_for=<?php echo $req_for ?>&orgpdfrm=<?php echo $orgpdfrm ?>&bnkaccnt=<?php echo $bnkaccnt ?>&from_date=<?php echo $from_date ?>&to_date=<?php echo $to_date ?>&hiddt=<?php echo $hiddt ?>"><input type="submit" name="smtdown_treport" style="margin-left: 10px;" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
                          </form>
                          <form method="post" class="form-inline" action="mis_pages/downld_pending_assign_payment_reprt_xlxs.php?req_for=<?php echo $req_for ?>&orgpdfrm=<?php echo $orgpdfrm ?>&bnkaccnt=<?php echo $bnkaccnt ?>&from_date=<?php echo $from_date ?>&to_date=<?php echo $to_date ?>&hiddt=<?php echo $hiddt ?>"> 
                            <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
                          </form>
                           </div>
                            <table id="suplpeyreqtbl" class="table table-striped table-hover table-bordered" width="100%">
                              <h6 style="color: red;">Total Credit Amount : &#x20B9;  <?php echo $total_creamount; ?></h6>
                              <h6 style="color: red;">Total Debit Amount : &#x20B9;  <?php echo $total_debamount; ?></h6>
                              <thead>
                                <tr class="bg-dark">   
                                  <th>#</th>
                                  <th>Organisation Name</th>
                                  <th>Account Name</th>
                                  <th>Account Number</th>
                                  <th>Bank Name</th>
                                  <th>Branch Name</th>
                                  <th>Upload By</th>
                                  <th>Request For</th>
                                  <th>PR No.</th>
                                  <th>Payee Name.</th>
                                  <th>Transaction Type</th>
                                  <th>Credit</th>
                                  <th>Debit</th>
                                  <th>Upload Date</th>
                                  <th>Transaction Date</th>
                                  <th>Delay</th>
                                  <th>STG-1 APV DATE</th>
                                  <th>Delay</th>
                                  <th>Pending With</th>
                                </tr> 
                              </thead>
                              <tbody>
                                <?php
                                  $whrcon=""; 
                                  if ($_GET['req_for']) {
                                  $req_for = $_GET['req_for'];
                                  $whrcon .=" AND x.trnscto LIKE '%".$req_for."%' ";
                                  }
                                  if ($_GET['orgpdfrm']) {
                                  $orgpdfrm = $_GET['orgpdfrm'];
                                  $whrcon .=" AND x.orgnsn_name='".$orgpdfrm."' ";
                                  }
                                  if ($_GET['bnkaccnt']) {
                                  $bnkaccnt = $_GET['bnkaccnt'];
                                  $whrcon .=" AND z.bnkacc_id='".$bnkaccnt."' ";
                                  }
                                  if ($_GET['from_date'] && $_GET['to_date']) {
                                  $date1 = date("Y-m-d", strtotime($_GET['from_date']));
                                  $date2 = date("Y-m-d", strtotime($_GET['to_date']));
                                  $whrcon .="  AND DATE(y.`transac_dt`) BETWEEN '$date1' AND '$date2' ";
                                  }
                                  if ($_GET['hiddt']) {
                                  $hiddt = $_GET['hiddt'];
                                  }else{
                                  $hiddt = " ";
                                  }

                                  if($_GET['hiddt']!=''){
                                      $result1 = mysqli_query($con,"SELECT x.*, x.id as payentid, y.*, y.id as bnkimpid, z.* FROM `fin_payment_entry` x, `fin_banking_imports` y, `fin_statement_preview` z WHERE x.`bnkimprt_id`=y.`id` AND x.`statement_id`=z.`id` AND x.`pay_approval_stat`='1' AND z.`status`='1' ".$whrcon." ORDER BY y.`transac_dt` DESC");
                                    }else{
                                      $result1 = mysqli_query($con,"SELECT x.*, x.id as payentid, y.*, y.id as bnkimpid, z.* FROM `fin_payment_entry` x, `fin_banking_imports` y, `fin_statement_preview` z WHERE x.`bnkimprt_id`=y.`id` AND x.`statement_id`=z.`id` AND x.`pay_approval_stat`='1' AND z.`status`='1' ORDER BY y.`transac_dt` DESC");
                                    }
                                  $total_results = mysqli_num_rows($result1); 
                                  $total_pages = mysqli_fetch_array($result1);
                                  $total_pages = $total_results;
                                  $limit = 30;                                // How many items to show per page        
                                  if(isset($_GET['page'])) { 
                                  $page = $_GET['page'];
                                  } else {
                                  $page = 1;
                                  }        
                                  if($page) 
                                  $start = ($page - 1) * $limit;          // First item to display on this page
                                  else
                                  $start = 1;                             // If no page var is given, set start to 

                                  /* Setup page vars for display. */
                                  if ($page == 1) $page = 1;                  // If no page var is given, default to 1.
                                  $prev = $page - 1;                         // Previous page is page - 1        
                                  $first_number = $prev+1;                    // Mid Portion 
                                  $showing_limit = $first_number+2;           // Pagination        
                                  $next = $showing_limit + 1;                 // Next page is page + 1        
                                  $lastpage = ceil($total_pages/$limit);      // Lastpage is = total pages / items per page, rounded up.
                                  $last_number = $lastpage-2;
                                  $pagination = "";
                                  if($lastpage > 1)
                                  {   
                                  $pagination .= "<div class=\"pagination\">";           
                                  // Previous button
                                  if ($page > 1) 
                                  {
                                    if ($_GET['hiddt']) {
                                      $pagination.= "<a href=\"?page=1&req_for=$req_for&orgpdfrm=$orgpdfrm&bnkaccnt=$bnkaccnt&from_date=$from_date&to_date=$to_date&hiddt=$hiddt\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
                                      $pagination.= "<a href=\"?page=$prev&req_for=$req_for&orgpdfrm=$orgpdfrm&bnkaccnt=$bnkaccnt&from_date=$from_date&to_date=$to_date&hiddt=$hiddt\">« Previous</a> &nbsp;&nbsp;&nbsp;";
                                    }else{
                                      $pagination.= "<a href=\"?page=1\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
                                      $pagination.= "<a href=\"?page=$prev\">« Previous</a> &nbsp;&nbsp;&nbsp;";
                                    }
                                  }
                                  else
                                  {
                                  $pagination.= "<span class=\"disabled\">|« First</span> &nbsp;&nbsp;&nbsp;"; 
                                  $pagination.= "<span class=\"disabled\">« Previous</span> &nbsp;&nbsp;&nbsp;"; 
                                  }           

                                  if ($page > $last_number)
                                  {
                                  for($i = $last_number; $i <= $last_number+2; $i++)         
                                  {
                                    if ($_GET['hiddt']) {
                                      $pagination .= '<a href="?page='.$i.'&req_for='.$req_for.'&orgpdfrm='.$orgpdfrm.'&bnkaccnt='.$bnkaccnt.'&from_date='.$from_date.'&to_date='.$to_date.'&hiddt='.$hiddt.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                                    }else{
                                      $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                                    }
                                  }
                                  }        
                                  else
                                  {
                                  for($i = $first_number; $i <= $showing_limit; $i++)
                                  {
                                    if ($_GET['hiddt']) {
                                      $pagination .= '<a href="?page='.$i.'&req_for='.$req_for.'&orgpdfrm='.$orgpdfrm.'&bnkaccnt='.$bnkaccnt.'&from_date='.$from_date.'&to_date='.$to_date.'&hiddt='.$hiddt.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                                    }else{
                                        $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                                    }
                                  }
                                  }        
                                  // Next button
                                  if ($page < $last_number)
                                  {  
                                    if ($_GET['hiddt']) {
                                      $pagination.= "<a href=\"?page=$next&req_for=$req_for&orgpdfrm=$orgpdfrm&bnkaccnt=$bnkaccnt&from_date=$from_date&to_date=$to_date&hiddt=$hiddt\">Next »</a> &nbsp;&nbsp;&nbsp;";
                                      $pagination.= "<a href=\"?page=$lastpage&req_for=$req_for&orgpdfrm=$orgpdfrm&bnkaccnt=$bnkaccnt&from_date=$from_date&to_date=$to_date&hiddt=$hiddt\">Last »|</a>";
                                    }else{
                                      $pagination.= "<a href=\"?page=$next\">Next »</a> &nbsp;&nbsp;&nbsp;";
                                      $pagination.= "<a href=\"?page=$lastpage\">Last »|</a>";
                                    }
                                  }
                                  else
                                  {
                                  $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";
                                  $pagination.= "<span class=\"disabled\">Last »|</span>";
                                  } 
                                  $pagination.= "</div>\n";       
                                  }

                                  $i=$start;
                                  // $result = mysqli_query($con,"SELECT x.*, x.id as payentid, y.*, y.id as bnkimpid, z.* FROM `fin_payment_entry` x, `fin_banking_imports` y, `fin_statement_preview` z WHERE x.`bnkimprt_id`=y.`id` AND x.`statement_id`=z.`id` AND x.`pay_approval_stat`='1' AND z.`status`='1' ORDER BY y.`transac_dt` DESC");
                                  if($_GET['hiddt']!=''){
                                    $result = mysqli_query($con,"SELECT x.*, x.id as payentid, y.*, y.id as bnkimpid, z.* FROM `fin_payment_entry` x, `fin_banking_imports` y, `fin_statement_preview` z WHERE x.`bnkimprt_id`=y.`id` AND x.`statement_id`=z.`id` AND x.`pay_approval_stat`='1' AND z.`status`='1' ".$whrcon." ORDER BY y.`transac_dt` DESC limit $start,$limit");
                                  }else{
                                    $result = mysqli_query($con,"SELECT x.*, x.id as payentid, y.*, y.id as bnkimpid, z.* FROM `fin_payment_entry` x, `fin_banking_imports` y, `fin_statement_preview` z WHERE x.`bnkimprt_id`=y.`id` AND x.`statement_id`=z.`id` AND x.`pay_approval_stat`='1' AND z.`status`='1' ORDER BY y.`transac_dt` DESC limit $start,$limit");
                                  }
                                  $st=1;
                                 while($fetch=mysqli_fetch_object($result))
                                 {
                                  $bankresult = mysqli_query($con,"SELECT * FROM `fin_bankaccount` x WHERE `id`= ".$fetch->bnkacc_id);
                                  $fetchbank = mysqli_fetch_object($bankresult);
                                  if ($fetchbank->acc_type=='1') 
                                  {
                                    $tablename = "fin_bank";
                                  }else if($fetchbank->acc_type=='2'){
                                    $tablename = "fin_work_capital";
                                  }
                                  $bnkqr = mysqli_query($con, "SELECT x.*, y.organisation FROM ".$tablename." x, `prj_organisation` y WHERE x.`orgname`=y.`id` AND x.`id`= '".$fetchbank->bnkname."'");
                                  $bankdetails = mysqli_fetch_object($bnkqr);
                                  $orgns=$bankdetails->organisation ? $bankdetails->organisation:'Not Available';
                                  $bnkname = $bankdetails->bnkname ? $bankdetails->bnkname:'Not Available';
                                  $branchname = $bankdetails->branch ? $bankdetails->branch:'Not Available';
                                  $accntname=$fetchbank->accnm ? $fetchbank->accnm:'Not Available';//account name
                                  $accntnumber=$fetchbank->accntnum ? $fetchbank->accntnum:'Not Available';//account name
                                  $empresult = mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE `id`= ".$fetch->upload_by);
                                  $empdetails=mysqli_fetch_object($empresult);
                                 ?>
                                <tr>
                                 <td><?php echo $i+1; ?></td>
                                 <td><?php echo $orgns; ?></td>
                                 <td><?php echo $accntname; ?></td>
                                 <td><?php echo $accntnumber; ?></td>
                                 <td><?php echo $bnkname; ?></td>
                                 <td><?php echo $branchname; ?></td>
                                 <td><?php echo $empdetails->fullname; ?></td>
                                 <td><?php echo $fetch->trnscto; ?></td>
                                 <td><?php echo $fetch->pr_num ? $fetch->pr_num:"Not Given"; ?></td>
                                 <td><?php echo $fetch->payee_name ? $fetch->payee_name:"Not Given"; ?></td>
                                 <td><?php echo $fetch->transac_type ? $fetch->transac_type:"Not Given"; ?></td>
                                 <td><?php if($fetch->transac_type == 'Credit'){ echo $fetch->transac_amt;}else{echo '0.00' ;} ?></td>
                                  <td><?php if($fetch->transac_type == 'Debit'){ echo $fetch->transac_amt;}else{echo '0.00' ;} ?></td>
                                 <td><?php echo $fetch->upload_dt ? $fetch->upload_dt:"Not Given"; ?></td>
                                 <td><?php echo $fetch->transac_dt ? $fetch->transac_dt:"Not Given"; ?></td>
                                 <td>
                                   <?php 
                                    $uploaddt = date('Y-m-d', strtotime($fetch->upload_dt));
                                    $transcdt = date('Y-m-d', strtotime($fetch->transac_dt));
                                    $days = (strtotime($uploaddt) - strtotime($transcdt)) / (60 * 60 * 24);
                                    print $days;
                                   ?>
                                 </td>
                                 <td><?php echo $fetch->frst_apprv_date ? $fetch->frst_apprv_date:"Not Given"; ?></td>
                                 <td>
                                   <?php 
                                    $todatdt = date("Y-m-d");
                                    $newsdate = date('Y-m-d', strtotime($fetch->frst_apprv_date));
                                    $days = (strtotime($todatdt) - strtotime($newsdate)) / (60 * 60 * 24);
                                    print $days;
                                   ?>

                                 </td>
                                 <td style="color:red"><?php if($fetch->is_pay_aprvd == '0'){ echo "Pending With Rohit Mallik And Umesh chandra rout";}elseif($fetch->is_pay_aprvd == '1'){ echo "Pending With Samarendra Sangram Singh"; } ?></td>
                              </tr>
                              <?php $i++; } ?>
                              </tbody>
                            </table>
                            <?php
                            //Displaying Pagination.
                            if(!isset($_GET['colname']) || isset($_GET['fname']))
                            {
                            echo $pagination;
                            }
                            ?>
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
      <?php require_once('../../footer.php'); ?>
      </div>
      <script type="text/javascript">
        $(function(){    
        $("#org").chosen();
        });
        function excelpdf(optn){
          if(optn==1){
            $("#excelpdfrm").attr('action', 'chqpdfdownload.php');
            $("#excelpdfrm").submit();
          }
          else if(optn==2){
            $("#excelpdfrm").attr('action', 'chqexcelexport.php');
            $("#excelpdfrm").submit();
          }
        }
      </script>
      <script>
      $(document).ready(function() {
        $("#orgpdfrm").change(function() {
          var orgnstn = $(this).val();
          
          if(orgnstn != "") {
            $.ajax({
              url:"../get_bankacc.php",
              data:{orgpdfrm:orgnstn},
              type:'POST',
              success:function(response) {
                var resp = $.trim(response);
                $("#bnkaccnt").html(resp);
              }
            });
          }
          else {
            $("#bnkaccnt").html('<option value="">Pick A Valid Organisation</option>');
          }
        });
      });
    </script>
      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->   
      <script src="../../js/startmin.js"></script>
    </body>
  </html>