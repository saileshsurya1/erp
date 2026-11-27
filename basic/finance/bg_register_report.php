<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); 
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
  <title>BG REPORT : Suryam Group</title>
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
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.12.1/datatables.min.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css"/>
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
    <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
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
         $('#srch_org_id').select2();
         });
  $(document).ready(function() {
  $('#state_id').select2();
  });
  $(document).ready(function() {
        $('#dlrtbl').DataTable({
          dom: 'lBfrtip',
              scrollY: 300,
              scrollX: true,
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
        <h4 class="page-header mark  alert-success p-3">BG Register Report</h4>
        <?php $sessionid=$_SESSION['ERP_SESS_ID'];?>
      </div>
      <div class="col-lg-12 col-md-12 col-xs-12 col-sm-12">
             
                <form name='search' method='get'>
                    <div class="form-group col-xs-12 col-sm-12 col-lg-4">
                      <label for="pid"><b>Organisation</b></label>
                          <select name="srch_org_id" id="srch_org_id" class="form-control ">
                          <option value="">--All Organisation--</option>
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
                  <div class="col-xs-12 col-sm-12 col-lg-4">
                  <div class="form-group">
                    <label for="pid"><b>From Date</b></label>
                    <div class='input-group date' id='datepicker1'>
                    <input type="text" class="form-control" placeholder="From Date" autocomplete="off" value="<?php echo isset($_GET['date1']) ? $_GET['date1'] : '' ?>" name="date1" id="date1">
                          <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                    </div>
                  </div>
                  </div>
                  <div class="col-xs-12 col-sm-12 col-lg-4">
                  <div class="form-group">
                  <label for="pid"><b>To Date</b></label>
                    <div class='input-group date' id='datepicker2'>
                    <input type="text" class="form-control" placeholder="To Date" autocomplete="off" value="<?php echo isset($_GET['date2']) ? $_GET['date2'] : '' ?>" name="date2" id="date2">
                      <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                    </div>
                  </div>
                  </div>
                  <div class="col-xs-12 col-sm-12 col-lg-4">
                      <label for="pid"><b>Select State</b></label>
                          <select name="state_id" id="state_id" class="form-control ">
                          <option value="">--Select Any State--</option>
                          <?php
                          $pq = "SELECT id,sname FROM prj_state"; 
                          $pfq=mysqli_query($con,$pq); 
                          
                          while ($pgq = mysqli_fetch_object($pfq))
                                  { 
                              $selected = ( $pgq->id==$_GET['state_id'] ? ' selected' : '' );
                              echo '<option value="'.$pgq->id.'"'.$selected.'>'.$pgq->sname.'</option>';
                              // echo '<option value="'. $pgq->id . '">' . $pgq->sname .'</option>';
                                  }
                          ?>
                      </select>
                  </div>
                  <div class="form-group col-sm-12 col-lg-4">
                          <label for="pid"><b>Status&nbsp;&nbsp;<span style="color:red;">(Please Choose your staus first)</span></b></label>
                           <select name="status" id="status" class="form-control mycng">
                           <option value="ALL">ALL</option>
														<option  value="Live" <?=$_GET['status'] == 'Live' ? ' selected="selected"' : '';?>>Live</option>
														<option value="Expired" <?=$_GET['status'] == 'Expired' ? ' selected="selected"' : '';?>>Expired</option>
														<option value="Cancelled" <?=$_GET['status'] == 'Cancelled' ? ' selected="selected"' : '';?>>Cancelled</option>
														<option value="Encashed" <?=$_GET['status'] == 'Encashed' ? ' selected="selected"' : '';?>>Encashed</option>
													</select>
                  </div>
                  <div class="col-xs-12 col-sm-12 col-lg-1">
                  <input type="submit" id="srcbtn" value="Search" class="btn btn-success" style="margin-top: 20px;">
                  </div>
                  <div class="col-xs-12 col-sm-12 col-lg-1">
                    <a href="bg_register_report.php" type="button" class="btn btn-info" style="margin-top: 20px;"><span class = "glyphicon glyphicon-refresh"><span></a>
                  </div>
                </form>
             
    
                    </div>
      <!-- /.col-lg-12 -->
    </div></br>
      <div class="col-lg-12">
        <div class="panel panel-default">
          <div class="panel-heading" style="height: 50px;">
                    <?php 
                          if(isset($_GET['srch_org_id'])){ 
                              $emid = $_GET['srch_org_id'];
                              $state_id = $_GET['state_id'];
                              $status = $_GET['status'];
                              $date_1 = $_GET['date1'];
                              $date_2 = $_GET['date2'];
                      ?>    

                      <form method="post" class="form-inline" action="bg_register_pdfdownload.php?srch_org_id=<?php echo $emid ?>&date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>&state_id=<?php echo $state_id ?>&status=<?php echo $status ?>"> 
                          <input type="hidden" id="type" value="#tab-primary-1" name="type">
                          <input type="submit" name="smtdown_treport" style="margin-left: 10px;" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
                      </form>
                      <form method="post" class="form-inline" action="bg_register_excelexport.php?srch_org_id=<?php echo $emid ?>&date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>&state_id=<?php echo $state_id ?>&status=<?php echo $status ?>"> 
                          <input type="hidden" id="type2" value="#tab-primary-1" name="type2">
                          <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
                      </form>
                  <?php } ?>  
            </div>
             <div class="panel-body">
              <!-- uy -->
              <div class="panel tabbed-panel panel-primary">
                
                <div class="panel-body">
                  <div class="tab-content">
                    <div class="tab-pane fade in active" id="tab-primary-1">
                      <div class="table-responsive">
                        <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
                          <thead>
                            <tr> 
                                    <th>#</th>
                                    <th>Organisation</th>
                                    <th>Issued To</th>
                                    <th>State</th>
                                    <th>Type</th>
                                    <th>BG Amount</th>
                                    <th>FD Amount Against BG</th>
                                    <th>Claim Expire Date</th>
                                    <th>Purpose</th>
                                    <th>BG Number</th>
                                    <th>FD Number Against BG</th>
                                    <th>Bank Name</th>
                                    <th>Prepare Date</th>
                                    <th>Expired Date</th>
                                    <th>Cancel Date</th>
                                    <th>Prepared By</th>
                                    <th>Dept.</th>
                                    <th>Status</th>
                            </tr> 
                          </thead>
                          <tbody>
                          <?php
                  $tdatel= date('Y-m-d');
                  
                  $srch_org_id = $_GET['srch_org_id'];
                  $state_id = $_GET['state_id'];
                  $status = $_GET['status'];
                  //echo $srch_org_id;exit;
                  $date1 = date("Y-m-d", strtotime($_GET['date1']));
                  $date2 = date("Y-m-d", strtotime($_GET['date2']));    
                  $edt = date('Y-m-d');
                  $bf1year=date('Y-m-d', strtotime('-365 day', strtotime($edt)));


                  if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
                    //echo "hii";exit;
                    $date1=$_GET['date1'];
                    $date2=$_GET['date2'];
                  }else{
                    $date1=$bf1year;
                    $date2=$edt;	
                  }
                  $dtstmt="AND DATE(A.bgd_dt) BETWEEN '$date1' AND '$date2'";

                  if(isset($_GET['srch_org_id']) && $_GET['srch_org_id']!=''){
                    $srch_org_id=$_GET['srch_org_id'];
                    $orgstmt=" A.orgnstion=".$srch_org_id."";
                  }else $orgstmt="1=1";
                  
                  if(isset($_GET['state_id']) && $_GET['state_id']!=''){
                    $state_id=$_GET['state_id'];
                    $statesrch="AND A.state_bg=".$state_id."";
                  }else $statesrch="AND 1=1";

                  $tdatel= date('Y-m-d');

                     $query = mysqli_query($con, "SELECT A.*,B.amount_used as amountused,C.fd_no as fdnumber,D.canceldt as canceldate
                     FROM fin_bgdtls A
                     LEFT JOIN fin_bgapndtls B ON A.id = B.bg_id
                     LEFT JOIN fin_fddtls C ON B.document_number = C.id
                     LEFT JOIN fin_emdgregister_status D ON A.id = D.emd_id
                     LEFT JOIN prj_organisation Org ON A.orgnstion = Org.id
                     WHERE $orgstmt $statesrch $dtstmt 
                     ORDER BY A.id DESC");


                     
                        
                     $i=1;
                     while($fetch=mysqli_fetch_object($query))
                     {          
                      $date1=date_create(date("Y-m-d"));
                      $date2=date_create($fetch->bgexpr_dt);
                      $diff=date_diff($date1,$date2);
                      $expirediff=$diff->format("%R%a");
                      $diffrencedate=$fetch->bgexpr_dt < $expirediff;
                      $finstatus=$fetch->status;     
                           
                     ?> 
                     <?php   
                     if(isset($_GET['status']) && $_GET['status']== "Live" ) { 
                            if($expirediff >= 0 && $fetch->status != 7 && $fetch->status != 6 && $fetch->status != 5){
                              ?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php 
                          $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnstion'");
                              $ftporg= mysqli_fetch_object($orgp);
                          
                          echo $ftporg->organisation; 
                            ?></td>
                        <td><?php echo $fetch->isuedto; ?></td>
                        <td><?php 
                          $bds=$fetch->state_bg;
                          
                          $sqry= mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$bds'");
                          
                          $fetchst = mysqli_fetch_object($sqry);
                          
                          echo $fetchst->sname;
                          
                            ?></td>
                        <td><?php echo "BG"; ?></td>
                        <td class="lvtol">
                          <?php echo $fetch->bg_amnt; ?>  
                        </td>
                        <td class="lvtol">
                          <?php echo $fetch->amountused; ?>  
                        </td>
                        <td class="lvtol">
                          <?php if($fetch->bgclaim_dt == "0000-00-00"){?>
                            <?php echo ""; }else{?>
                          <?php echo $fetch->bgclaim_dt; ?>  
                          <?php } ?>
                        </td>
                        <td class="lvtol">
                          <?php echo $fetch->purpose_bg; ?>  
                        </td>
                        <td><?php echo $fetch->bgdoc_no; ?></td>
                        <td class="lvtol">
                          <?php echo $fetch->fdnumber; ?>  
                        </td>
                        <td><?php echo $fetch->bg_bnknm; ?></td>
                        <td><?php echo $fetch->bgd_dt; ?></td>
                        <td><?php echo $fetch->bgexpr_dt; ?></td>
                        <td><?php echo $fetch->canceldate; ?></td>   
                        
                        <td><?php 
                          $emps= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                          $fetche= mysqli_fetch_object($emps);
                          
                          echo $fetche->fullname;
                            ?></td>
                        <td><?php echo $fetch->dept_bg; ?></td>

                        <td>
                          <?php echo "<span style='color:green;'><b>LIVE</b></span>"; ?>
                        <?php
                                  // if($finstatus == 0){
                                  //   echo "<span style='color:red;'><b>Inactive</b></span>";
                                  // }
                                  // if($finstatus == 1){
                                  //   echo "<span style='color:green;'><b>1st Approve</b></span>";
                                  // }
                                  // if($finstatus == 2){
                                  //   echo "<span style='color:green;'><b>2nd Approve</b></span>";
                                  // }
                                  // if($finstatus == 3){
                                  //   echo "<span style='color:green;'><b>Used</b></span>";
                                  // }
                                  // if($finstatus == 4){
                                  //   echo "<span style='color:green;'><b>Return</b></span>";
                                  // }
                                  // if($finstatus == 5){
                                  //   echo "<span style='color:red;'><b>Enchashed</b></span>";
                                  // }
                                  // if($finstatus == 6){
                                  //   echo "<span style='color:red;'><b>1st Cancel</b></span>";
                                  // }
                                  // if($finstatus == 7){
                                  //   echo "<span style='color:red;'><b>2nd Cancel</b></span>";
                                  // }
                                  // if($finstatus == 8){
                                  //   echo "<span style='color:green;'><b>Recheck</b></span>";
                                  // }
                                  // if($finstatus == 9){
                                  //   echo "<span style='color:green;'><b>2nd Recheck</b></span>";
                                  // }
                                  ?>    
                        </td>
                    </tr>
                    <?php $i++;
                            }
                          }
                      if(isset($_GET['status']) && $_GET['status']== "Expired" ) { 
                        if($expirediff < 0 && $fetch->status != 7 && $fetch->status != 6 && $fetch->status != 5){
                          ?>
                          <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php 
                          $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnstion'");
                              $ftporg= mysqli_fetch_object($orgp);
                          
                          echo $ftporg->organisation; 
                            ?></td>
                        <td><?php echo $fetch->isuedto; ?></td>
                        <td><?php 
                          $bds=$fetch->state_bg;
                          
                          $sqry= mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$bds'");
                          
                          $fetchst = mysqli_fetch_object($sqry);
                          
                          echo $fetchst->sname;
                          
                            ?></td>
                        <td><?php echo "BG"; ?></td>
                        <td class="lvtol">
                          <?php echo $fetch->bg_amnt; ?>  
                        </td>
                        <td class="lvtol">
                          <?php echo $fetch->amountused; ?>  
                        </td>
                        <td class="lvtol">
                          <?php if($fetch->bgclaim_dt == "0000-00-00"){?>
                            <?php echo ""; }else{?>
                          <?php echo $fetch->bgclaim_dt; ?>  
                          <?php } ?>
                        </td>
                        <td class="lvtol">
                          <?php echo $fetch->purpose_bg; ?>  
                        </td>
                        <td><?php echo $fetch->bgdoc_no; ?></td>
                        <td class="lvtol">
                          <?php echo $fetch->fdnumber; ?>  
                        </td>
                        <td><?php echo $fetch->bg_bnknm; ?></td>
                        <td><?php echo $fetch->bgd_dt; ?></td>
                        <td><?php echo $fetch->bgexpr_dt; ?></td>
                        <td><?php echo $fetch->canceldate; ?></td>   
                        
                        <td><?php 
                          $emps= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                          $fetche= mysqli_fetch_object($emps);
                          
                          echo $fetche->fullname;
                            ?></td>
                        <td><?php echo $fetch->dept_bg; ?></td>
                        <td>
                          <?php echo "<span style='color:red;'><b>Expired</b></span>"; ?>
                        <?php
                                  // if($finstatus == 0){
                                  //   echo "<span style='color:red;'><b>Inactive</b></span>";
                                  // }
                                  // if($finstatus == 1){
                                  //   echo "<span style='color:green;'><b>1st Approve</b></span>";
                                  // }
                                  // if($finstatus == 2){
                                  //   echo "<span style='color:green;'><b>2nd Approve</b></span>";
                                  // }
                                  // if($finstatus == 3){
                                  //   echo "<span style='color:green;'><b>Used</b></span>";
                                  // }
                                  // if($finstatus == 4){
                                  //   echo "<span style='color:green;'><b>Return</b></span>";
                                  // }
                                  // if($finstatus == 5){
                                  //   echo "<span style='color:red;'><b>Enchashed</b></span>";
                                  // }
                                  // if($finstatus == 6){
                                  //   echo "<span style='color:red;'><b>1st Cancel</b></span>";
                                  // }
                                  // if($finstatus == 7){
                                  //   echo "<span style='color:red;'><b>2nd Cancel</b></span>";
                                  // }
                                  // if($finstatus == 8){
                                  //   echo "<span style='color:green;'><b>Recheck</b></span>";
                                  // }
                                  // if($finstatus == 9){
                                  //   echo "<span style='color:green;'><b>2nd Recheck</b></span>";
                                  // }
                                  ?>    
                        </td>
                    </tr>
                    <?php $i++;
                            }
                          }
                        if(isset($_GET['status']) && $_GET['status']== "Cancelled" ) { 
                          if($fetch->status == 6 || $fetch->status == 7){
                            ?>
                           <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php 
                          $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnstion'");
                              $ftporg= mysqli_fetch_object($orgp);
                          
                          echo $ftporg->organisation; 
                            ?></td>
                        <td><?php echo $fetch->isuedto; ?></td>
                        <td><?php 
                          $bds=$fetch->state_bg;
                          
                          $sqry= mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$bds'");
                          
                          $fetchst = mysqli_fetch_object($sqry);
                          
                          echo $fetchst->sname;
                          
                            ?></td>
                        <td><?php echo "BG"; ?></td>
                        <td class="lvtol">
                          <?php echo $fetch->bg_amnt; ?>  
                        </td>
                        <td class="lvtol">
                          <?php echo $fetch->amountused; ?>  
                        </td>
                        <td class="lvtol">
                          <?php if($fetch->bgclaim_dt == "0000-00-00"){?>
                            <?php echo ""; }else{?>
                          <?php echo $fetch->bgclaim_dt; ?>  
                          <?php } ?>
                        </td>
                        <td class="lvtol">
                          <?php echo $fetch->purpose_bg; ?>  
                        </td>
                        <td><?php echo $fetch->bgdoc_no; ?></td>
                        <td class="lvtol">
                          <?php echo $fetch->fdnumber; ?>  
                        </td>
                        <td><?php echo $fetch->bg_bnknm; ?></td>
                        <td><?php echo $fetch->bgd_dt; ?></td>
                        <td><?php echo $fetch->bgexpr_dt; ?></td>
                        <td><?php echo $fetch->canceldate; ?></td>   
                        
                        <td><?php 
                          $emps= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                          $fetche= mysqli_fetch_object($emps);
                          
                          echo $fetche->fullname;
                            ?></td>
                        <td><?php echo $fetch->dept_bg; ?></td>
                        <td>
                              <?php echo "<span style=color:red><b>Cancelled</b></span>";?>
                        </td>
                    </tr>
                    <?php $i++;
                            }
                          }
                        if(isset($_GET['status']) && $_GET['status']== "Encashed" ) { 
                          if($fetch->status == 5){
                            ?>
                               <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php 
                          $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnstion'");
                              $ftporg= mysqli_fetch_object($orgp);
                          
                          echo $ftporg->organisation; 
                            ?></td>
                        <td><?php echo $fetch->isuedto; ?></td>
                        <td><?php 
                          $bds=$fetch->state_bg;
                          
                          $sqry= mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$bds'");
                          
                          $fetchst = mysqli_fetch_object($sqry);
                          
                          echo $fetchst->sname;
                          
                            ?></td>
                        <td><?php echo "BG"; ?></td>
                        <td class="lvtol">
                          <?php echo $fetch->bg_amnt; ?>  
                        </td>
                        <td class="lvtol">
                          <?php echo $fetch->amountused; ?>  
                        </td>
                        <td class="lvtol">
                          <?php if($fetch->bgclaim_dt == "0000-00-00"){?>
                            <?php echo ""; }else{?>
                          <?php echo $fetch->bgclaim_dt; ?>  
                          <?php } ?>
                        </td>
                        <td class="lvtol">
                          <?php echo $fetch->purpose_bg; ?>  
                        </td>
                        <td><?php echo $fetch->bgdoc_no; ?></td>
                        <td class="lvtol">
                          <?php echo $fetch->fdnumber; ?>  
                        </td>
                        <td><?php echo $fetch->bg_bnknm; ?></td>
                        <td><?php echo $fetch->bgd_dt; ?></td>
                        <td><?php echo $fetch->bgexpr_dt; ?></td>
                        <td><?php echo $fetch->canceldate; ?></td>   
                        
                        <td><?php 
                          $emps= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                          $fetche= mysqli_fetch_object($emps);
                          
                          echo $fetche->fullname;
                            ?></td>
                        <td><?php echo $fetch->dept_bg; ?></td>
                        <td>
                              <?php echo "<span style=color:red><b>Encashed</b></span>";?>
                        </td>
                    </tr>
                    <?php $i++;
                            }
                          }
                          if(isset($_GET['status']) && $_GET['status']== "ALL" ) { 
                          
                              ?>
                                 <tr>
                          <td><?php echo $i; ?></td>
                          <td><?php 
                            $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnstion'");
                                $ftporg= mysqli_fetch_object($orgp);
                            
                            echo $ftporg->organisation; 
                              ?></td>
                          <td><?php echo $fetch->isuedto; ?></td>
                          <td><?php 
                            $bds=$fetch->state_bg;
                            
                            $sqry= mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$bds'");
                            
                            $fetchst = mysqli_fetch_object($sqry);
                            
                            echo $fetchst->sname;
                            
                              ?></td>
                          <td><?php echo "BG"; ?></td>
                          <td class="lvtol">
                            <?php echo $fetch->bg_amnt; ?>  
                          </td>
                          <td class="lvtol">
                            <?php echo $fetch->amountused; ?>  
                          </td>
                          <td class="lvtol">
                            <?php if($fetch->bgclaim_dt == "0000-00-00"){?>
                              <?php echo ""; }else{?>
                            <?php echo $fetch->bgclaim_dt; ?>  
                            <?php } ?>
                          </td>
                          <td class="lvtol">
                            <?php echo $fetch->purpose_bg; ?>  
                          </td>
                          <td><?php echo $fetch->bgdoc_no; ?></td>
                          <td class="lvtol">
                            <?php echo $fetch->fdnumber; ?>  
                          </td>
                          <td><?php echo $fetch->bg_bnknm; ?></td>
                          <td><?php echo $fetch->bgd_dt; ?></td>
                          <td><?php echo $fetch->bgexpr_dt; ?></td>
                          <td><?php echo $fetch->canceldate; ?></td>   
                          
                          <td><?php 
                            $emps= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                            $fetche= mysqli_fetch_object($emps);
                            
                            echo $fetche->fullname;
                              ?></td>
                          <td><?php echo $fetch->dept_bg; ?></td>
                          <td>
                          <?php
                                  if($finstatus == 0){
                                    echo "<span style='color:red;'><b>Inactive</b></span>";
                                  }
                                  if($finstatus == 1){
                                    echo "<span style='color:green;'><b>1st Approve</b></span>";
                                  }
                                  if($finstatus == 2){
                                    echo "<span style='color:green;'><b>2nd Approve</b></span>";
                                  }
                                  if($finstatus == 3){
                                    echo "<span style='color:green;'><b>Used</b></span>";
                                  }
                                  if($finstatus == 4){
                                    echo "<span style='color:green;'><b>Return</b></span>";
                                  }
                                  if($finstatus == 5){
                                    echo "<span style='color:red;'><b>Enchashed</b></span>";
                                  }
                                  if($finstatus == 6){
                                    echo "<span style='color:red;'><b>1st Cancel</b></span>";
                                  }
                                  if($finstatus == 7){
                                    echo "<span style='color:red;'><b>2nd Cancel</b></span>";
                                  }
                                  if($finstatus == 8){
                                    echo "<span style='color:green;'><b>Recheck</b></span>";
                                  }
                                  if($finstatus == 9){
                                    echo "<span style='color:green;'><b>2nd Recheck</b></span>";
                                  }
                              ?>  
                          </td>
                      </tr>
                      <?php $i++;
                              
                            }

                         } ?>
              
              
               
                           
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