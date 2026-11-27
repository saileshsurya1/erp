<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); 
error_reporting(E_ERROR | E_CORE_ERROR | E_COMPILE_ERROR | E_USER_ERROR | E_RECOVERABLE_ERROR | E_PARSE);

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');

// Your code goes here...
$first_approver=array('43'); //samarendrA
?>
<?php error_reporting(E_ERROR | E_PARSE);?>
<!-- 
::Page Nomenclature::

# Module Name: Finance Module <Module name for which is it used>
# Page Name: lcduelistview.php  <self page name>
# About Page: This page is used for lc add page.
        
# Creation By: Saheb sir <who created the page>
# Creation Date: 2021-08-02 <page creation date>

# Modification By: Sambit Kumar Pati <who recently modified this page>
# Modification Date: 2021-08-31 <page modification date>

# Linked Page(s): lcreqentry.php,lcreqlist.php <pages name that link with this page>
# Database Tables: lcr, lcr_req_aprv,lcr_other_terms, lcr_po_dtls,prj_po_order <tables name that link with this page>

-->

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>LC Due : Suryam Group</title>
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
<!-- HTML5 Shim AND Respond.js IE8 support of HTML5 elements AND media queries -->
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
  <!-- DATETIMEPICKER CDNs -->
<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
<link rel="stylesheet" href=
"https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
<!-- DATETIMEPICKER CDNs -->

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
   $(document).ready(function(){
	  //Pagination numbers
	  $(' #myreq').DataTable({
      "pagingType": "simple_numbers"
    });
    
	});
  $(document).ready(function() {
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
            function gettype(){
              var attributeValue=  document.getElementById("livetab").getAttribute("href");
              if(attributeValue == "#tab-primary-1"){
                $("#type").val(attributeValue);
                $("#type2").val(attributeValue);
              }
            
            }
            function gettype2(){
              var attributeValue=  document.getElementById("closetab").getAttribute("href");
              if(attributeValue == "#tab-primary-99"){
                $("#type").val(attributeValue);
                $("#type2").val(attributeValue);
              }
            }

      </script>
<script>
  $(function()
  {
    $('#datepicker1, #datepicker2').datetimepicker({
      format:'YYYY-MM-DD',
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
        <h4 class="page-header mark  alert-success p-3">LC Due List</h4>
        <?php $sessionid=$_SESSION['ERP_SESS_ID'];?>
      </div>
      <div class="col-lg-12 col-md-12 col-xs-12 col-sm-12">
              <div class="col-lg-10">
                <form name='search' method='get'>
                    <div class="form-group col-xs-12 col-sm-6 col-lg-4">
                      <label for="pid"><b>Organisation</b></label>
                          <select name="srch_org_id" id="srch_org_id" class="form-control ">
                          <option value="">--Select Organisation--</option>
                          <?php
                          $pq = "SELECT id,organisation FROM prj_organisation"; 
                          $pfq=mysqli_query($con,$pq); 
                          
                          while ($pgq = mysqli_fetch_object($pfq))
                                  { 
                              $selected = ( $pgq->id==$_GET['srch_org_id'] ? ' selected' : '' );
                              echo '<option value="'.$pgq->id.'"'.$selected.'>'.$pgq->organisation.'</option>';
                              // echo '<option value="'. $pgq->id . '">' . $pgq->organisation .'</option>';
                                  }
                          ?>
                      </select>
                    </div>
                  <div class="col-xs-12 col-sm-6 col-lg-3">
                  <div class="form-group">
                    <label for="pid"><b>From Date</b></label>
                    <div class='input-group date' id='datepicker1'>
                    <input type="text" class="form-control" placeholder="From Date" autocomplete="off" value="<?php echo isset($_GET['date1']) ? $_GET['date1'] : '' ?>" name="date1" id="date1">
                          <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                    </div>
                  </div>
                  </div>
                  <div class="col-xs-12 col-sm-6 col-lg-3">
                  <div class="form-group">
                  <label for="pid"><b>To Date</b></label>
                    <div class='input-group date' id='datepicker2'>
                    <input type="text" class="form-control" placeholder="To Date" autocomplete="off" value="<?php echo isset($_GET['date2']) ? $_GET['date2'] : '' ?>" name="date2" id="date2">
                      <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                    </div>
                  </div>
                  </div>
                  <div class="col-xs-12 col-sm-6 col-lg-1">
                  <input type="submit" id="srcbtn" value="Search" class="btn btn-success" style="margin-top: 20px;">
                  </div>
                  <div class="col-xs-12 col-sm-6 col-lg-1">
                    <a href="lc_due_report.php" type="button" class="btn btn-info" style="margin-top: 20px;"><span class = "glyphicon glyphicon-refresh"><span></a>
                  </div>
                </form>
              </div>
    
                    </div>
      <!-- /.col-lg-12 -->
    </div>
      <div class="col-lg-12">
        <div class="panel panel-default">
          <div class="panel-heading" style="height: 50px;">
                    <?php 
                          if(isset($_GET['srch_org_id'])){ 
                              $emid = $_GET['srch_org_id'];
                              $date_1 = $_GET['date1'];
                              $date_2 = $_GET['date2'];
                      ?>    

                      <form method="post" class="form-inline" action="lc_due_report_pdfdownload.php?srch_org_id=<?php echo $emid ?>&date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>"> 
                          <input type="hidden" id="type" value="#tab-primary-1" name="type">
                          <input type="submit" name="smtdown_treport" style="margin-left: 10px;" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
                      </form>
                      <form method="post" class="form-inline" action="lc_due_report_excelexport.php?srch_org_id=<?php echo $emid ?>&date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>"> 
                          <input type="hidden" id="type2" value="#tab-primary-1" name="type2">
                          <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
                      </form>
                  <?php } ?>  
            </div>
            <?php 
            $todaydate = date("Y-m-d");
            $prsntdate=$todaydate;

            $whr = "";
// DATE Search ######    
            $srch_org_id = $_GET['srch_org_id'];
           // echo $srch_org_id;exit;
            if (isset($date1) || isset($date2)||isset($srch_org_id))
            {
              $date1 = $_GET['date1'];
              $date2 = $_GET['date2'];
              //echo $srch_org_id;exit;
              if($date1 !== "" && $date2 !== ""){
                //$whr .= "AND A.`duedte` >= '" . $date1 . "' AND A.`duedte` <= '" . $date2 . "'";
                $whr .= "AND A.duedte BETWEEN '" . $date1 . "' AND '" . $date2 . "' ";
                //echo $whr;exit;
                $prsntdate=$date1;
              }
            }else{
              $prsntdate=$todaydate;
 // echo "without date filter prsntdate = $prsntdate";
            } ?>

            <div class="panel-body">
              <!-- uy -->
              <div class="panel tabbed-panel panel-primary">
                <div class="panel-heading clearfix">
                  <div style="margin-left:20px;">
                    <ul class="nav nav-tabs" style="font-weight: bold">
                      <li class="active">
                        <a href="#tab-primary-1" onclick="gettype();" id="livetab" data-toggle="tab">
                          <?php
                          $live_num=mysqli_query($con,"SELECT COUNT(A.id) AS live, sum(A.invcamnt) AS tot_live_amnt
                                  FROM fin_lcasgn_dtls A
                                  WHERE A.paid_status='0' AND A.rcrdstatus IN ('0') ".$whr."  ");
                          $fch_live_num=mysqli_fetch_object($live_num);
                          ?>
                          Live (<?php echo $fch_live_num->live; ?>)
                        </a>
                      </li>
                      <li>
                        <a href="#tab-primary-99" onclick="gettype2();" id="closetab" data-toggle="tab">
                          <?php
                          $close_num=mysqli_query($con,"SELECT COUNT(A.id) AS close, sum(A.invcamnt) AS tot_close_amnt
                                  FROM fin_lcasgn_dtls A
                                  WHERE A.paid_status='1' OR A.rcrdstatus='2' ".$whr." ");
                          $fch_close_num=mysqli_fetch_object($close_num);
                          ?>
                          Close (<?php echo $fch_close_num->close; ?>)
                        </a>
                      </li>
                    </ul>
                  </div>
                </div>
                <div class="panel-body">
                  <div class="tab-content">
                    <div class="tab-pane fade in active" id="tab-primary-1">
                      <div class="table-responsive">
                        <div>
                          <?php
                            $live_amnt= ($fch_live_num->tot_live_amnt!='') ? $fch_live_num->tot_live_amnt : 0;
                          ?>
                          <h5>Total Amount = <span style="color:blue"><b><?php echo number_format($live_amnt,2); ?></b></span></h5>
                          <!-- <span style="float:right;margin-bottom: 10px;">
                            <form method="post" class="form-inline" action="lcduelistdwnlod.php">
                              <?php if($whr!=''){ ?>
                                <input type="hidden" name="date1" value="<?php echo $date1; ?>">
                                <input type="hidden" name="date2" value="<?php echo $date2; ?>">
                              <?php } ?>
                              <input type="hidden" name="live" value="live">
                              <input type="submit" name="smtdown_treport" value="Download List" class="btn btn-primary btn-xs">
                            </form>
                          </span> -->
                        </div>
                        <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
                          <thead>
                            <tr> 
                              <th>Sl. No.</th>
                              <th>Organisation</th>
                              <th>Loan Type</th>
                              <th>Invoice No.</th>
                              <th>Due date</th>
                              <th>Invoice Date</th>
                              <th>Amount</th>
                              <th>Supplier</th>
                              <th>LC No.</th>
                              <th>Credit Days</th>
                              <th>Status</th>
                              <th>Action</th>
                            </tr> 
                          </thead>
                          <tbody>
                            <?php
                              $st=1;
                              $srch_org_id = $_GET['srch_org_id'];
                              //echo $srch_org_id;exit;
                              $date1 = date("Y-m-d", strtotime($_GET['date1']));
                              $date2 = date("Y-m-d", strtotime($_GET['date2']));    

                              if(isset($_GET['srch_org_id'])&&isset($_GET['date1']) && isset($_GET['date2'])&&$_GET['srch_org_id']!= ""&&$_GET['date1']!=""&&$_GET['date2']!=""){
                                $live_result = mysqli_query($con,"SELECT A.*, B.splrid, B.cday, Org.organisation,org.id,prjdispatch.invc_dte as invcdt, Supl.supplier_name, LcName.lcnum, LcName.limits_type
                                    FROM fin_lcasgn_dtls A 
                                    LEFT JOIN fin_lcasgn B ON A.lcasgnid = B.id
                                    LEFT JOIN prj_organisation Org ON B.orgid = Org.id
                                    LEFT JOIN prj_supplier Supl ON B.splrid = Supl.id
                                    LEFT JOIN fin_lce LcName ON B.lcnumid = LcName.id
                                    LEFT JOIN prj_dispatch prjdispatch ON A.PO_uniq_id = prjdispatch.unique_id
                                    WHERE A.paid_status='0' AND org.id=".$srch_org_id." AND DATE(invcdt) BETWEEN '$date1' AND '$date2' AND A.rcrdstatus IN ('0')
                                    ORDER BY A.id DESC");
                
                              }
                              else if(isset($_GET['srch_org_id']) && $_GET['srch_org_id']!= "" &&$_GET['date1']== ""&&$_GET['date2']== "" ) 
                              {  
                                  
                                $live_result = mysqli_query($con,"SELECT A.*, B.splrid, B.cday, Org.organisation,,org.id,prjdispatch.invc_dte as invcdt, Supl.supplier_name, LcName.lcnum, LcName.limits_type
                                    FROM fin_lcasgn_dtls A
                                    LEFT JOIN fin_lcasgn B ON A.lcasgnid = B.id
                                    LEFT JOIN prj_organisation Org ON B.orgid = Org.id
                                    LEFT JOIN prj_supplier Supl ON B.splrid = Supl.id
                                    LEFT JOIN fin_lce LcName ON B.lcnumid = LcName.id
                                    LEFT JOIN prj_dispatch prjdispatch ON A.PO_uniq_id = prjdispatch.unique_id
                                    WHERE A.paid_status='0' AND org.id=".$srch_org_id." AND A.rcrdstatus IN ('0')
                                    ORDER BY A.id DESC");
              
                              }
                              else if($_GET['srch_org_id']=="" && isset($_GET['date1']) && isset($_GET['date2'])){
                                $live_result = mysqli_query($con,"SELECT A.*, B.splrid, B.cday, Org.organisation,,org.id,prjdispatch.invc_dte as invcdt, Supl.supplier_name, LcName.lcnum, LcName.limits_type
                                    FROM fin_lcasgn_dtls A
                                    LEFT JOIN fin_lcasgn B ON A.lcasgnid = B.id
                                    LEFT JOIN prj_organisation Org ON B.orgid = Org.id
                                    LEFT JOIN prj_supplier Supl ON B.splrid = Supl.id
                                    LEFT JOIN fin_lce LcName ON B.lcnumid = LcName.id
                                    LEFT JOIN prj_dispatch prjdispatch ON A.PO_uniq_id = prjdispatch.unique_id
                                    WHERE A.paid_status='0' AND DATE(invcdt) BETWEEN '$date1' AND '$date2' AND A.rcrdstatus IN ('0')
                                    ORDER BY A.id DESC");
                              }
                              else{
                                $live_result = mysqli_query($con,"SELECT A.*, B.splrid, B.cday, Org.organisation,,org.id,prjdispatch.invc_dte as invcdt, Supl.supplier_name, LcName.lcnum, LcName.limits_type
                                    FROM fin_lcasgn_dtls A
                                    LEFT JOIN fin_lcasgn B ON A.lcasgnid = B.id
                                    LEFT JOIN prj_organisation Org ON B.orgid = Org.id
                                    LEFT JOIN prj_supplier Supl ON B.splrid = Supl.id
                                    LEFT JOIN fin_lce LcName ON B.lcnumid = LcName.id
                                    LEFT JOIN prj_dispatch prjdispatch ON A.PO_uniq_id = prjdispatch.unique_id
                                    WHERE A.paid_status='0' AND A.rcrdstatus IN ('0')
                                    ORDER BY A.id DESC");
          
                              }
                              
                              while( $fetch_live=mysqli_fetch_object($live_result) )
                              { 
                                $invc_no = mysqli_query($con,"SELECT * FROM prj_dispatch WHERE unique_id = '".$fetch_live->PO_uniq_id."' order by `id` desc");
                                $data_invc_no=mysqli_fetch_object($invc_no);
                              ?>
                                <tr>
                                  <td><?php  echo $st; ?></td>
                                  <td><?php  echo $fetch_live->organisation; ?></td>
                                  <td><?php  echo $fetch_live->limits_type; ?></td>  
                                  <td>
                                    <?php  
                                      echo $data_invc_no->inv_no; 
                                    ?>
                                  </td>
                                  <td>
                                    <?php  
                                    $duedte= date('d-m-Y', strtotime($data_invc_no->invc_dte. ' + '.$fetch_live->cday.' days'));
                                    echo $duedte; 
                                    ?>
                                  </td>
                                  <td><?php  $invcdt=$data_invc_no->invc_dte; echo date('d-m-Y', strtotime($invcdt)); ?></td>
                                  <td><?php  echo $fetch_live->invcamnt; ?></td>
                                  <td><?php  echo $fetch_live->supplier_name; ?></td>
                                  <td><?php  echo $fetch_live->lcnum; ?></td>  
                                  <td><?php  echo $fetch_live->cday; ?></td>
                                  <td>
                                    <?php
                                    if($fetch_live->rcrdstatus=='0')
                                    {
                                      if($duedte > $prsntdate)
                                      {
                                        echo "<span style=color:red><b>OVERDUE</b></span>";
                                      }
                                      else
                                      {
                                        echo "<span style=color:blue><b>LIVE</b></span>";
                                      }
                                    }
                                    else
                                    {
                                      if($fetch_live->rcrdstatus=='1'){
                                        echo "<span style='color:green;'>Complete</span>";
                                      }else{
                                        echo "<span style='color:red;'>CANCELLED</span>";
                                      }
                                    } 
                                    ?>
                                  </td>
                                  <td>
                                    <a href="lcduelistview.php?id=<?php echo $fetch_live->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                    <?php if($fetch_live->rcrdstatus=='0' && in_array($sessionid, $first_approver)){ ?>
                                     <a href="lcduelistview.php?id=<?php echo $fetch_live->id; ?>&stts=<?php echo $fetch_live->rcrdstatus; ?>" style="text-decoration:none;" class="btn btn-info btn-xs"><b>Update Status</b></a>
                                   <?php } ?>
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
                     <!-- new update start -->
                     <div class="tab-pane fade" id="tab-primary-99">
                      <div class="table-responsive">
                        <div>
                          <?php
                          $close_amnt= ($fch_close_num->tot_close_amnt!='') ? $fch_close_num->tot_close_amnt : 0;
                          ?>
                          <h5>Total Amount = <span style="color:blue"><b><?php echo $close_amnt; ?></b></span></h5>
                          <span style="float:right;margin-bottom: 10px;">
                            <form method="post" class="form-inline" action="lcduelistdwnlod.php">
                              <?php if($whr!=''){ ?>
                                <input type="hidden" name="date1" value="<?php echo $date1; ?>">
                                <input type="hidden" name="date2" value="<?php echo $date2; ?>">
                              <?php } ?>
                              <input type="hidden" name="close" value="close">
                              <input type="submit" name="smtdown_treport" value="Download List" class="btn btn-primary btn-xs">
                            </form>
                          </span>
                        </div>
                        <table id="myreq" class="table table-striped table-hover table-bordered" width="100%">
                          <thead>
                           <tr>
                            <th>Sl. No.</th>
                            <th>Organisation</th>
                            <th>Invoice No.</th>
                            <th>Due date</th>
                            <th>Invoice Date</th>
                            <th>Amount</th>
                            <th>Supplier</th>
                            <th>LC No.</th>
                            <th>Credit Days</th>
                            <th>Status</th>
                            <th>Action</th>
                          </tr> 
                        </thead>
                        <tbody>
                          <?php 
                           if(isset($_GET['srch_org_id'])&&isset($_GET['date1']) && isset($_GET['date2'])&&$_GET['srch_org_id']!= ""&&$_GET['date1']!=""&&$_GET['date2']!=""){
                            $close_result = mysqli_query($con,"SELECT A.*, B.splrid, B.cday, Org.organisation,org.id,prjdispatch.invc_dte as invcdt, Supl.supplier_name, LcName.lcnum, LcName.limits_type
                                    FROM fin_lcasgn_dtls A
                                    LEFT JOIN fin_lcasgn B ON A.lcasgnid = B.id
                                    LEFT JOIN prj_organisation Org ON B.orgid = Org.id
                                    LEFT JOIN prj_supplier Supl ON B.splrid = Supl.id
                                    LEFT JOIN fin_lce LcName ON B.lcnumid = LcName.id
                                    LEFT JOIN prj_dispatch prjdispatch ON A.PO_uniq_id = prjdispatch.unique_id
                                    WHERE A.paid_status='1' OR A.rcrdstatus='2'
                                    AND org.id=".$srch_org_id." AND DATE(invcdt) BETWEEN '$date1' AND '$date2'
                                    ORDER BY A.id DESC");
            
                          }
                          else if(isset($_GET['srch_org_id']) && $_GET['srch_org_id']!= "" &&$_GET['date1']== ""&&$_GET['date2']== "" ) 
                          {  
                            $close_result = mysqli_query($con,"SELECT A.*, B.splrid, B.cday, Org.organisation,org.id,prjdispatch.invc_dte as invcdt, Supl.supplier_name, LcName.lcnum, LcName.limits_type
                                    FROM fin_lcasgn_dtls A
                                    LEFT JOIN fin_lcasgn B ON A.lcasgnid = B.id
                                    LEFT JOIN prj_organisation Org ON B.orgid = Org.id
                                    LEFT JOIN prj_supplier Supl ON B.splrid = Supl.id
                                    LEFT JOIN fin_lce LcName ON B.lcnumid = LcName.id
                                    LEFT JOIN prj_dispatch prjdispatch ON A.PO_uniq_id = prjdispatch.unique_id
                                    WHERE A.paid_status='1' AND org.id=".$srch_org_id." OR A.rcrdstatus='2'
                                    ORDER BY A.id DESC");
          
                          }
                          else if($_GET['srch_org_id']=="" && isset($_GET['date1']) && isset($_GET['date2'])){
                           
                            $close_result = mysqli_query($con,"SELECT A.*, B.splrid, B.cday, Org.organisation,org.id,prjdispatch.invc_dte as invcdt, Supl.supplier_name, LcName.lcnum, LcName.limits_type
                            FROM fin_lcasgn_dtls A
                            LEFT JOIN fin_lcasgn B ON A.lcasgnid = B.id
                            LEFT JOIN prj_organisation Org ON B.orgid = Org.id
                            LEFT JOIN prj_supplier Supl ON B.splrid = Supl.id
                            LEFT JOIN fin_lce LcName ON B.lcnumid = LcName.id
                            LEFT JOIN prj_dispatch prjdispatch ON A.PO_uniq_id = prjdispatch.unique_id
                            WHERE A.paid_status='1' OR A.rcrdstatus='2'
                            AND DATE(invcdt) BETWEEN '$date1' AND '$date2'
                            ORDER BY A.id DESC");
                          
                          }
                          else{
                            $close_result = mysqli_query($con,"SELECT A.*, B.splrid, B.cday, Org.organisation,org.id,prjdispatch.invc_dte as invcdt, Supl.supplier_name, LcName.lcnum, LcName.limits_type
                                    FROM fin_lcasgn_dtls A
                                    LEFT JOIN fin_lcasgn B ON A.lcasgnid = B.id
                                    LEFT JOIN prj_organisation Org ON B.orgid = Org.id
                                    LEFT JOIN prj_supplier Supl ON B.splrid = Supl.id
                                    LEFT JOIN fin_lce LcName ON B.lcnumid = LcName.id
                                    LEFT JOIN prj_dispatch prjdispatch ON A.PO_uniq_id = prjdispatch.unique_id
                                    WHERE A.paid_status='1' OR A.rcrdstatus='2'
                                    ORDER BY A.id DESC");
                            
                          }
                          $st=1;
                          while($fetch_close=mysqli_fetch_object($close_result))
                          { 
                            $id=$fetch_close->id; 
                            $invc_no = mysqli_query($con,"SELECT * FROM prj_dispatch WHERE unique_id = '".$fetch_close->PO_uniq_id."' order by `id` desc");
                            $data_invc_no=mysqli_fetch_object($invc_no);
                            ?>
                            <tr>
                              <td><?php  echo $st; ?></td>
                              <td><?php  echo $fetch_close->organisation; ?></td>
                              <td><?php  echo $data_invc_no->inv_no; ?></td>
                              <td><?php  $duedte= date('d-m-Y', strtotime($data_invc_no->invc_dte. ' + '.$fetch_close->cday.' days'));echo $duedte;  ?></td>
                              <td><?php  echo date('d-m-Y', strtotime($data_invc_no->invc_dte))?></td>
                              <td><?php  echo $fetch_close->invcamnt; ?></td>
                              <td><?php  echo $fetch_close->supplier_name; ?></td>
                              <td><?php  echo $fetch_close->lcnum; ?></td>  
                              <td><?php  echo $fetch_close->cday; ?></td>
                              <td>
                                <?php
                                if($fetch_close->rcrdstatus=='0'){
                                  if($duedte > $prsntdate){
                                    echo "<span style=color:red><b>OVERDUE</b></span>";
                                  }else{
                                    echo "<span style=color:blue><b>LIVE</b></span>";
                                  }
                                }else{
                                  if($fetch_close->rcrdstatus=='1')
                                  {
                                    echo "<span style=color:green><b>Complete</b></span>";
                                  }
                                  else
                                  {
                                    echo "<span style=color:brown><b>Cancel</b></span>";
                                  }
                                } ?>
                              </td>
                              <td>
                                <a href="lcduelistview.php?id=<?php echo $fetch_close->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                             </td>
                           </tr>  
                           <?php $st++; 
                         }  ?>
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