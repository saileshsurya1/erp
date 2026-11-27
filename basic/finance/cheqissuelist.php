<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php include_once('../workflownotif.php'); ?>
<?php 
if(isset($_GET['isueid'])){
  $isueid=$_GET['isueid'];
$rcdid=$isueid;
$updatesql=mysqli_query($con,"UPDATE  chqissueentry  SET recvdstatus='2' WHERE  id='$rcdid'");

$notmsg = "Cheque Request no. ". $fetchchq->chquniqnm. " of Rs.". $fetchchq->amount ." raised by ".$_SESSION['ERP_SESS_FULLNAME'] ." is awaiting for first stage Approval";
sendWfnotification($con,$notmsg,$rcdid,"Cheque Request Entry",$fetchchq->chquniqnm,$fetchchq->amount,"52","finance/cheqassignlist.php",$createdby);
header('location:cheqissuelist.php');
}?>
<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Cheque Entry : Suryam Group</title>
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
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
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
          $('#dlrtbl,#dolrtbl,#dollartbl,#chqrchk,#chqecr').DataTable({
             //Pagination numbers
             dom: 'lBfrtip',
             pagingType: "simple_numbers",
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
    </head>
    <body>
      <div id="wrapper">
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
         <?php require_once('../header.php'); // include Header Portion ?>
         <?php require_once('../menu.php'); // include Menu Portion ?>
        </nav>
        <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12">
                     <h4 class="page-header alert-success p-3">Cheque Entry List</h4>
                     <?php $sessionid=$_SESSION['ERP_SESS_ID'];?>
                  </div>
               </div>
               <div class ="row">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <div class="panel panel-default">
                        <div class="panel-heading">
                           <?php 
                              $pdate = date('Y-m-d');
                              $adtn="";
                              $allpendid = array("43");
                              $finhdid = array("43","87","20","74","520");    // Financial Dept Approval IDs
                              // Sambit = 328  Aurobinda sir=13  Jems sir=8 43=samarendra sangram sir Lalit Kumar Barik = 216
                              if (in_array($_SESSION['ERP_SESS_ID'], $finhdid)) {
                                  $adtn=1;
                                }
                              ?>
                           <?php
                              if($adtn==1) { ?>
                           <button onClick='javascript:location.href="cheqissueentry.php"' class="btn btn-success btn-xs" style="font-weight: bold;">Cheque Entry</button>
                           <?php } ?>
                        </div>
                        <div class="panel-body">
                           <!-- uy -->
                           <div class="border-0 m-0 panel panel-info tabbed-panel">
                              <div class="panel-heading clearfix">
                                 <ul class="nav nav-tabs" style="font-weight: bold">
                                    <li class="active"><a href="#tab-primary-1" data-toggle="tab">
                                       <?php
                                          //$result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq`,p.pay_approval_stat,q.payent_id, q.chqno FROM `chqissueentry` x LEFT JOIN fin_payment_entry_chq q ON x.id = q.chqno LEFT JOIN fin_payment_entry p ON p.id=q.payent_id INNER JOIN `chq_rqentry` y ON x.`reqno`=y.`id` INNER JOIN `fin_bankname` z ON x.`issuebank`=z.`id`INNER JOIN `hr_department` a ON x.`dprtmnt`=a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`=b.`id` INNER JOIN `chq_bkno_list` c ON x.`chqno`=c.`id` WHERE x.`status`='1' order by x.`id` desc");
                                          $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq`,p.pay_approval_stat,q.payent_id, q.chqno FROM `chqissueentry` x LEFT JOIN fin_payment_entry_chq q ON x.id = q.chqno LEFT JOIN fin_payment_entry p ON p.id=q.payent_id INNER JOIN `chq_rqentry` y ON x.`reqno`=y.`id` INNER JOIN `fin_bankname` z ON x.`issuebank`=z.`id`INNER JOIN `hr_department` a ON x.`dprtmnt`=a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`=b.`id` INNER JOIN `chq_bkno_list` c ON x.`chqno`=c.`id` WHERE x.`status`='1' order by x.`id` desc");
                                          $total_results = mysqli_num_rows($result); ?>
                                       All (<?php echo "$total_results"?>)</a>
                                    </li>
                                    <?php
                                       if ($adtn==1) { 
                                       if (in_array($_SESSION['ERP_SESS_ID'], $allpendid)) {
                                       ?>
                                    <li><a href="#pending" data-toggle="tab">
                                       <?php
                                          $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bankname` z,`hr_department` a,`mstr_emp` b,`chq_bkno_list` c WHERE x.`reqno`=y.`id` and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`status`='1' and x.`created_by`=b.`id` and x.`chqno`=c.`id` and x.`approvestatus` IN ('0', '6', '7') order by x.`id` DESC ");
                                          $total_results = mysqli_num_rows($result); ?>
                                       My Pending (<?php echo $total_results; ?>)</a>
                                    </li>
                                    <?php }
                                       else{
                                         ?>
                                    <li><a href="#pending" data-toggle="tab">
                                       <?php
                                          $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bankname` z,`hr_department` a,`mstr_emp` b,`chq_bkno_list` c WHERE x.`reqno`=y.`id` and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`status`='1' and x.`created_by`=b.`id` and x.`chqno`=c.`id` and x.`created_by`='$sessionid' and x.`approvestatus` IN ('0', '6', '7') order by x.`id` desc");
                                          $total_results = mysqli_num_rows($result); ?>
                                       My Pending (<?php echo $total_results; ?>)</a>
                                    </li>
                                    <?php  
                                       }
                                       } ?>
                                    <?php
                                       if ($adtn==1) { 
                                       ?>
                                    <li><a href="#recheck" data-toggle="tab">
                                       <?php
                                          $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bankname` z,`hr_department` a,`mstr_emp` b,`chq_bkno_list` c WHERE x.`reqno`=y.`id` and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`status`='1' and x.`created_by`=b.`id` and x.`chqno`=c.`id` and x.`approvestatus`='5' and x.`created_by`='$sessionid' order by x.`id` desc");
                                          $total_results = mysqli_num_rows($result); ?>
                                       My Recheck (<?php echo $total_results; ?>)</a>
                                    </li>
                                    <?php  
                                       } ?> 
                                    <li><a href="#tab-primary-4" data-toggle="tab">
                                       <?php
                                          $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bnkname`,a.`dept_name`, b.`fullname`, c.`no_ofchq` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bank` z,`hr_department` a,`mstr_emp` b, `chq_bkno_list` c WHERE x.`reqno`=y.`id` and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`status`='1' and x.`created_by`=b.`id` and x.`chqno`=c.`id` and ((x.approvestatus='2' || x.approvestatus='3') OR (x.approvestatus='1' AND x.validupto < '$pdate' AND x.id NOT IN(SELECT chqno FROM fin_payment_entry_chq))) order by x.`id` DESC");
                                          
                                          $total_results = mysqli_num_rows($result); ?>
                                       Expire/Cancel/Returned Cheques (<?php echo $total_results; ?>)</a>
                                    </li>
                                    <li><a href="#tab-primary-2" data-toggle="tab">
                                       <?php
                                          //$result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bankname` z,`hr_department` a,`mstr_emp` b, `chq_bkno_list` c WHERE x.`reqno`=y.`id` and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`status`='1' and x.`created_by`=b.`id` and x.`chqno`=c.`id` and x.`approvestatus`='1' AND x.`recvdstatus`='0' AND x.validupto >= '$pdate' AND NOT EXISTS (SELECT p.`id`, p.`pay_approval_stat`, q.`payent_id`, q.`chqno` FROM `fin_payment_entry` p, `fin_payment_entry_chq` q WHERE p.id= q.payent_id and p.pay_approval_stat='2' AND q.chqno=x.id ORDER BY x.id desc)");
                                          $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bankname` z,`hr_department` a,`mstr_emp` b, `chq_bkno_list` c WHERE x.`reqno`=y.`id` and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`status`='1' and x.`created_by`=b.`id` and x.`chqno`=c.`id` and x.`approvestatus`='1' AND x.validupto >= '$pdate' AND NOT EXISTS (SELECT p.`id`, p.`pay_approval_stat`, q.`payent_id`, q.`chqno` FROM `fin_payment_entry` p, `fin_payment_entry_chq` q WHERE p.id= q.payent_id and p.pay_approval_stat='2' AND q.chqno=x.id ORDER BY x.id desc)");
                                          $total_results = mysqli_num_rows($result); ?>
                                       Live Cheques (<?php echo $total_results; ?>)</a>
                                    </li>
                                    <?php
                                       if ($adtn==1) { ?>
                                    <li><a href="#tab-primary-10" data-toggle="tab">
                                       <?php
                                          //$result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq`,p.pay_approval_stat,q.payent_id, q.chqno FROM `chqissueentry` x LEFT JOIN fin_payment_entry_chq q ON x.id = q.chqno LEFT JOIN fin_payment_entry p ON p.id=q.payent_id INNER JOIN `chq_rqentry` y ON x.`reqno`=y.`id` INNER JOIN `fin_bankname` z ON x.`issuebank`=z.`id`INNER JOIN `hr_department` a ON x.`dprtmnt`=a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`=b.`id` INNER JOIN `chq_bkno_list` c ON x.`chqno`=c.`id` WHERE x.`status`='1' and x.`created_by`='$sessionid' and (x.`approvestatus`='1' OR p.pay_approval_stat='2') and x.`recvdstatus`='2' order by x.`id` desc");
                                          $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bankname` z,`hr_department` a,`mstr_emp` b,`chq_bkno_list` c WHERE x.`reqno`=y.`id` and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`status`='1' and x.`created_by`=b.`id` and x.`chqno`=c.`id` and x.`approvestatus`='1' and x.`recvdstatus`='2' and x.`created_by`='$sessionid' AND x.validupto >= '$pdate' order by x.`id` desc");
                                          $total_results = mysqli_num_rows($result); ?>
                                       My Issued Cheques (<?php echo $total_results; ?>)</a>
                                    </li>
                                    <?php } ?>                          
                                    <li><a href="#tab-primary-6" data-toggle="tab">
                                       <?php
                                          $result = mysqli_query($con, "SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bankname` z,`hr_department` a,`mstr_emp` b,`chq_bkno_list` c WHERE x.`reqno`=y.`id` and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`created_by`=b.`id` and x.`chqno`=c.`id` AND x.`status`='1' AND x.`rcvdby`= '$sessionid' AND x.`recvdstatus`='1' and x.`approvestatus`='1' AND x.validupto >= '$pdate' order by x.`id` DESC ");
                                          $total_results = mysqli_num_rows($result); ?>
                                       My Accepted Cheque (<?php echo $total_results; ?>)</a>
                                    </li>
                                    <li><a href="#tab-primary-3" data-toggle="tab">
                                       <?php
                                          //$result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bankname` z,`hr_department` a,`mstr_emp` b, `chq_bkno_list` c  WHERE x.`reqno`=y.`id` and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`status`='1' and x.`created_by`=b.`id` and x.`chqno`=c.`id` and x.`approvestatus`='4'  order by x.`id` desc");
                                          $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq`,p.`pay_approval_stat`, q.`payent_id`, q.`chqno` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bankname` z,`hr_department` a,`mstr_emp` b, `chq_bkno_list` c,`fin_payment_entry` p, `fin_payment_entry_chq` q WHERE x.`reqno`=y.`id` and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`status`='1' and x.`created_by`=b.`id` and x.`chqno`=c.`id` and x.`approvestatus`='1' and x.id=q.chqno and p.id=q.payent_id and p.pay_approval_stat='2' order by x.`id` desc"); 
                                          $total_results = mysqli_num_rows($result); ?>
                                       Completed Cheques (<?php echo $total_results; ?>)</a>
                                    </li>
                                 </ul>
                              </div>
                              <div class="panel-body border-0">
                                 <div class="tab-content">
                                    <!-------start All------>
                                    <div class="tab-pane fade in active" id="tab-primary-1">
                                       <div class="table-responsive">
                                          <table id="dlrtbl" class="table table-striped table-hover table-bordered">
                                             <thead>
                                                <tr>
                                                   <th>Sl.No.</th>
                                                   <th>Req no.</th>
                                                   <th>CHQ No.</th>
                                                   <th>Amount</th>
                                                   <th>Issue Dt.</th>
                                                   <th>CHQ Type</th>
                                                   <th>Department</th>
                                                   <th>Purpose</th>
                                                   <th>Party/Client</th>
                                                   <th>Cheque Status</th>
                                                   <th>Received Status</th>
                                                   <th>Operations</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <?php
                                                   //$result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq`,p.pay_approval_stat,q.payent_id, q.chqno FROM `chqissueentry` x LEFT JOIN fin_payment_entry_chq q ON x.id = q.chqno LEFT JOIN fin_payment_entry p ON p.id=q.payent_id INNER JOIN `chq_rqentry` y ON x.`reqno`=y.`id` INNER JOIN `fin_bankname` z ON x.`issuebank`=z.`id`INNER JOIN `hr_department` a ON x.`dprtmnt`=a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`=b.`id` INNER JOIN `chq_bkno_list` c ON x.`chqno`=c.`id` WHERE x.`status`='1' order by x.`id` desc");
                                                   
                                                   $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq`,p.pay_approval_stat,q.payent_id, q.chqno FROM `chqissueentry` x LEFT JOIN fin_payment_entry_chq q ON x.id = q.chqno LEFT JOIN fin_payment_entry p ON p.id=q.payent_id INNER JOIN `chq_rqentry` y ON x.`reqno`=y.`id` INNER JOIN `fin_bankname` z ON x.`issuebank`=z.`id`INNER JOIN `hr_department` a ON x.`dprtmnt`=a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`=b.`id` INNER JOIN `chq_bkno_list` c ON x.`chqno`=c.`id` WHERE x.`status`='1' order by x.`id` desc");
                                                   $total_results = mysqli_num_rows($result); 
                                                   $st=1;
                                                   while($fetch=mysqli_fetch_object($result))
                                                   { $id=$fetch->id; ?>
                                                <tr>
                                                   <td><?php  echo $st; ?></td>
                                                   <td><?php echo $fetch->chquniqnm; ?></td>
                                                   <td><?php  echo $fetch->no_ofchq; ?></td>
                                                   <td><?php  echo $fetch->amount; ?></td>
                                                   <td><?php  echo $fetch->issuedate; ?></td>
                                                   <td><?php echo $fetch->chqtyp; ?></td>
                                                   <td><?php echo $fetch->dept_name; ?></td>
                                                   <td>
                                                      <?php 
                                                         if($fetch->prps_rl_nm==0) {
                                                         echo "OTHERS(SPECIFY DETAILS)";
                                                         }else if($fetch->prps_rl_nm==2){  
                                                         echo "Insurance";
                                                         }else if($fetch->prps_rl_nm==3){  
                                                         echo "Finance";          
                                                         }else if($fetch->prps_rl_nm==4){  
                                                         echo "New account Opening";
                                                         }else if($fetch->prps_rl_nm==5){
                                                         echo "For Unsecured Loan";
                                                         }else if($fetch->prps_rl_nm==6){
                                                         echo "DD";
                                                         }else if($fetch->prps_rl_nm==7){
                                                         echo "FD";
                                                         }else if($fetch->prps_rl_nm==8){
                                                         echo "Vendor";
                                                         }else if($fetch->prps_rl_nm==9){
                                                         echo "Transporter";
                                                         }else if($fetch->prps_rl_nm==10){
                                                         echo "Employee";
                                                         }else if($fetch->prps_rl_nm==1){
                                                         echo "SUPPLY";
                                                         }
                                                         ?>   
                                                   </td>
                                                   <th>
                                                      <?php if($fetch->prps_typ==0){
                                                         echo $fetch->party_other_nm;
                                                         }else{
                                                         $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
                                                         $res = mysqli_query($con, $sql);
                                                         $fthsplr = mysqli_fetch_object($res);
                                                         $suplrnm=$fthsplr->supplier_name;
                                                         echo $suplrnm;
                                                         } ?>
                                                   </th>
                                                   <th>
                                                      <?php
                                                         if($fetch->approvestatus=='0'){ echo "<span style='color:orange'>Pending</span>"; } 
                                                         if($fetch->approvestatus=='5'){ echo "<span style='color:orange'>Recheck</span>"; }  
                                                         if($fetch->approvestatus=='1' && $fetch->pay_approval_stat!='2' && $fetch->validupto >= $pdate){ echo "<span style='color:green'>Live</span>"; } 
                                                         if($fetch->approvestatus=='1' && $fetch->validupto < $pdate && $fetch->pay_approval_stat!='2') { echo "<span style='color:red'>Expired</span>"; }
                                                         if($fetch->approvestatus=='2'){ echo "<span style='color:red'>Cancelled</span>"; }
                                                         if($fetch->approvestatus=='3'){ echo "<span style='color:red'>Returned</span>"; } 
                                                         if($fetch->approvestatus=='1' && $fetch->pay_approval_stat=='2' && $fetch->recvdstatus=='2'){ echo "<span style='color:green'>Completed</span>"; }
                                                         if($fetch->approvestatus=='6'){ echo "<span style='color:orange'>Pending Return</span>"; }
                                                         if($fetch->approvestatus=='7'){ echo "<span style='color:orange'>Pending Cancel</span>"; } ?>
                                                   </th>
                                                   <th>
                                                      <?php 
                                                         if($fetch->recvdstatus=='0'){ echo "<span style='color:orange'>Pending</span>"; }if($fetch->recvdstatus=='1'){ echo "<span style='color:green'>Issued</span>"; }if($fetch->recvdstatus=='2'){ echo "<span style='color:green'>Accepted </span>"; } ?>
                                                   </th>
                                                   <td>
                                                      <a href="chqissueview.php?id=<?php echo $fetch->id; ?>&view=vdata" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                   </td>
                                                </tr>
                                                <?php $st++; 
                                                   }
                                                   // Error Message For Record Not Found. 
                                                   ?>
                                             </tbody>
                                          </table>
                                       </div>
                                    </div>
                                    <!-------end All------> 
                                    <!-------start My pending------> 
                                    <div class="tab-pane fade" id="pending">
                                       <div class="table-responsive">
                                          <table id="dolrtbl" class="table table-striped table-hover table-bordered">
                                             <thead>
                                                <tr>
                                                   <th>Sl.No.</th>
                                                   <th>Req no.</th>
                                                   <th>CHQ No.</th>
                                                   <th>Amount</th>
                                                   <th>Issue Dt.</th>
                                                   <th>CHQ Type</th>
                                                   <th>Department</th>
                                                   <th>Purpose</th>
                                                   <th>Party/Client</th>
                                                   <th>Cheque Status</th>
                                                   <th>Received Status</th>
                                                   <th>Operations</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <?php
                                                   if (in_array($_SESSION['ERP_SESS_ID'], $allpendid)) {
                                                   $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bankname` z,`hr_department` a,`mstr_emp` b,`chq_bkno_list` c WHERE x.`reqno`=y.`id` and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`status`='1' and x.`created_by`=b.`id` and x.`chqno`=c.`id` and x.`approvestatus` IN ('0', '6', '7') order by x.`id` desc ");
                                                   }
                                                   else{
                                                   $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bankname` z,`hr_department` a,`mstr_emp` b,`chq_bkno_list` c WHERE x.`reqno`=y.`id` and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`status`='1' and x.`created_by`=b.`id` and x.`chqno`=c.`id` and x.`created_by`='$sessionid' and x.`approvestatus` IN ('0', '6', '7') order by x.`id` desc ");
                                                   }
                                                   $total_results = mysqli_num_rows($result);
                                                   $st=1;
                                                   while($fetch=mysqli_fetch_object($result))  
                                                   { $id=$fetch->id; ?>
                                                <tr>
                                                   <td><?php  echo $st; ?></td>
                                                   <td><?php echo $fetch->chquniqnm; ?></td>
                                                   <td><?php  echo $fetch->no_ofchq; ?></td>
                                                   <td><?php  echo $fetch->amount; ?></td>
                                                   <td><?php  echo $fetch->issuedate; ?></td>
                                                   <td><?php echo $fetch->chqtyp; ?></td>
                                                   <td><?php echo $fetch->dept_name; ?></td>
                                                   <td>
                                                      <?php 
                                                         if($fetch->prps_rl_nm==0) {
                                                         echo "OTHERS(SPECIFY DETAILS)";
                                                         }else if($fetch->prps_rl_nm==2){  
                                                         echo "Insurance";
                                                         }else if($fetch->prps_rl_nm==3){  
                                                         echo "Finance";          
                                                         }else if($fetch->prps_rl_nm==4){  
                                                         echo "New account Opening";
                                                         }else if($fetch->prps_rl_nm==5){
                                                         echo "For Unsecured Loan";
                                                         }else if($fetch->prps_rl_nm==6){
                                                         echo "DD";
                                                         }else if($fetch->prps_rl_nm==7){
                                                         echo "FD";
                                                         }else if($fetch->prps_rl_nm==8){
                                                         echo "Vendor";
                                                         }else if($fetch->prps_rl_nm==9){
                                                         echo "Transporter";
                                                         }else if($fetch->prps_rl_nm==10){
                                                         echo "Employee";
                                                         }else if($fetch->prps_rl_nm==1){
                                                         echo "SUPPLY";
                                                         }
                                                         ?>   
                                                   </td>
                                                   <th>
                                                      <?php 
                                                         if($fetch->prps_typ==0){
                                                                   echo $fetch->party_other_nm;
                                                         }else{
                                                         $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
                                                         $res = mysqli_query($con, $sql);
                                                         $fthsplr = mysqli_fetch_object($res);
                                                         $suplrnm=$fthsplr->supplier_name;
                                                         echo $suplrnm;
                                                         } ?>
                                                   </th>
                                                   <th>
                                                      <?php
                                                         if($fetch->approvestatus=='0'){ echo "<span style='color:orange'>Pending</span>"; }
                                                         if($fetch->approvestatus=='6'){ echo "<span style='color:orange'> Pending Return</span>"; }
                                                         if($fetch->approvestatus=='7'){ echo "<span style='color:orange'>Pending Cancel</span>"; } ?>
                                                   </th>
                                                   <th>
                                                      <?php 
                                                         if($fetch->recvdstatus=='0'){ echo "<span style='color:orange'>Pending</span>"; }if($fetch->recvdstatus=='1'){ echo "<span style='color:green'>Issued</span>"; }if($fetch->recvdstatus=='2'){ echo "<span style='color:green'>Accepted </span>"; } ?>
                                                   </th>
                                                   <td>
                                                      <?php 
                                                         $aprvstg=$fetch->approvestatus;
                                                         $created_by=$fetch->created_by;
                                                         ?>
                                                      <a href="chqissueview.php?id=<?php echo $fetch->id; ?>&view=vdata" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                      <?php if($created_by==$sessionid && $aprvstg==0){ ?>
                                                      <a href="cheqissueentry.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                                      <?php 
                                                         }
                                                         ?>
                                                   </td>
                                                </tr>
                                                <?php $st++;
                                                   } ?>
                                             </tbody>
                                          </table>
                                       </div>
                                    </div>
                                    <!-------end My Pending------>
                                    <!-------start My recheck------> 
                                    <div class="tab-pane fade" id="recheck">
                                       <div class="table-responsive">
                                          <table id="dolrtbl" class="table table-striped table-hover table-bordered">
                                             <thead>
                                                <tr>
                                                   <th>Sl.No.</th>
                                                   <th>Req no.</th>
                                                   <th>CHQ No.</th>
                                                   <th>Amount</th>
                                                   <th>Issue Dt.</th>
                                                   <th>CHQ Type</th>
                                                   <th>Department</th>
                                                   <th>Purpose</th>
                                                   <th>Party/Client</th>
                                                   <th>Cheque Status</th>
                                                   <th>Received Status</th>
                                                   <th>Operations</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <?php
                                                   $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bankname` z,`hr_department` a,`mstr_emp` b,`chq_bkno_list` c WHERE x.`reqno`=y.`id` and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`status`='1' and x.`created_by`=b.`id` and x.`chqno`=c.`id` and x.`approvestatus`='5' and x.`created_by`='$sessionid' order by x.`id` desc ");
                                                   
                                                   $total_results = mysqli_num_rows($result);
                                                   $st=1;
                                                   while($fetch=mysqli_fetch_object($result))  
                                                   { $id=$fetch->id; ?>
                                                <tr>
                                                   <td><?php  echo $st; ?></td>
                                                   <td><?php echo $fetch->chquniqnm; ?></td>
                                                   <td><?php  echo $fetch->no_ofchq; ?></td>
                                                   <td><?php  echo $fetch->amount; ?></td>
                                                   <td><?php  echo $fetch->issuedate; ?></td>
                                                   <td><?php echo $fetch->chqtyp; ?></td>
                                                   <td><?php echo $fetch->dept_name; ?></td>
                                                   <td>
                                                      <?php 
                                                         if($fetch->prps_rl_nm==0) {
                                                         echo "OTHERS(SPECIFY DETAILS)";
                                                         }else if($fetch->prps_rl_nm==2){  
                                                         echo "Insurance";
                                                         }else if($fetch->prps_rl_nm==3){  
                                                         echo "Finance";          
                                                         }else if($fetch->prps_rl_nm==4){  
                                                         echo "New account Opening";
                                                         }else if($fetch->prps_rl_nm==5){
                                                         echo "For Unsecured Loan";
                                                         }else if($fetch->prps_rl_nm==6){
                                                         echo "DD";
                                                         }else if($fetch->prps_rl_nm==7){
                                                         echo "FD";
                                                         }else if($fetch->prps_rl_nm==8){
                                                         echo "Vendor";
                                                         }else if($fetch->prps_rl_nm==9){
                                                         echo "Transporter";
                                                         }else if($fetch->prps_rl_nm==10){
                                                         echo "Employee";
                                                         }else if($fetch->prps_rl_nm==1){
                                                         echo "SUPPLY";
                                                         }
                                                         ?>   
                                                   </td>
                                                   <th>
                                                      <?php 
                                                         if($fetch->prps_typ==0){
                                                                   echo $fetch->party_other_nm;
                                                         }else{
                                                         $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
                                                         $res = mysqli_query($con, $sql);
                                                         $fthsplr = mysqli_fetch_object($res);
                                                         $suplrnm=$fthsplr->supplier_name;
                                                         echo $suplrnm;
                                                         } ?>
                                                   </th>
                                                   <th>
                                                      <?php if($fetch->approvestatus=='5'){ echo "<span style='color:orange'>Recheck</span>"; } ?>
                                                   </th>
                                                   <th>
                                                      <?php 
                                                         if($fetch->recvdstatus=='0'){ echo "<span style='color:orange'>Pending</span>"; }if($fetch->recvdstatus=='1'){ echo "<span style='color:green'>Issued</span>"; }if($fetch->recvdstatus=='2'){ echo "<span style='color:green'>Accepted </span>"; } ?>
                                                   </th>
                                                   <td>
                                                      <!-- <a href="chqissueview.php?id=<?php //echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View And add receive person</b></a> -->
                                                      <?php 
                                                         $aprvstg=$fetch->approvestatus;
                                                         $created_by=$fetch->created_by;
                                                         ?>
                                                      <a href="chqissueview.php?id=<?php echo $fetch->id; ?>&view=vdata" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                      <?php if($created_by==$sessionid && $aprvstg=='5'){ ?>
                                                      <a href="cheqissueentry.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                                      <?php 
                                                         }
                                                         ?>
                                                   </td>
                                                </tr>
                                                <?php $st++;
                                                   } ?>
                                             </tbody>
                                          </table>
                                       </div>
                                    </div>
                                    <!-------end My recheck------>  
                                    <!-------start Live Cheques------>
                                    <div class="tab-pane fade" id="tab-primary-2">
                                       <div class="table-responsive">
                                          <table id="dolrtbl" class="table table-striped table-hover table-bordered">
                                             <thead>
                                                <tr>
                                                   <th>Sl.No.</th>
                                                   <th>Req no.</th>
                                                   <th>CHQ No.</th>
                                                   <th>Amount</th>
                                                   <th>Issue Dt.</th>
                                                   <th>CHQ Type</th>
                                                   <th>Department</th>
                                                   <th>Purpose</th>
                                                   <th>Party/Client</th>
                                                   <th>Cheque Status</th>
                                                   <th>Received Status</th>
                                                   <th>Operations</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <?php
                                                   //$result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bnkname`,a.`dept_name`, b.`fullname`, c.`no_ofchq` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bank` z,`hr_department` a,`mstr_emp` b, `chq_bkno_list` c WHERE x.`reqno`=y.`id` and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`status`='1' and x.`created_by`=b.`id` and x.`chqno`=c.`id` and x.`approvestatus`='1' AND x.`recvdstatus`='0' AND x.validupto >= '$pdate' AND NOT EXISTS (SELECT p.`id`, p.`pay_approval_stat`, q.`payent_id`, q.`chqno` FROM `fin_payment_entry` p, `fin_payment_entry_chq` q WHERE p.id= q.payent_id and p.pay_approval_stat='2' AND q.chqno=x.id)");
                                                   $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bankname` z,`hr_department` a,`mstr_emp` b, `chq_bkno_list` c WHERE x.`reqno`=y.`id` and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`status`='1' and x.`created_by`=b.`id` and x.`chqno`=c.`id` and x.`approvestatus`='1' AND x.validupto >= '$pdate' AND NOT EXISTS (SELECT p.`id`, p.`pay_approval_stat`, q.`payent_id`, q.`chqno` FROM `fin_payment_entry` p, `fin_payment_entry_chq` q WHERE p.id= q.payent_id and p.pay_approval_stat='2' AND q.chqno=x.id ORDER BY x.id desc)");
                                                   $total_results = mysqli_num_rows($result);
                                                   $st=1;
                                                   while($fetch=mysqli_fetch_object($result))  
                                                   { $id=$fetch->id; ?>
                                                <tr>
                                                   <td><?php  echo $st; ?></td>
                                                   <td><?php echo $fetch->chquniqnm; ?></td>
                                                   <td><?php  echo $fetch->no_ofchq; ?></td>
                                                   <td><?php  echo $fetch->amount; ?></td>
                                                   <td><?php  echo $fetch->issuedate; ?></td>
                                                   <td><?php echo $fetch->chqtyp; ?></td>
                                                   <td><?php echo $fetch->dept_name; ?></td>
                                                   <td>
                                                      <?php 
                                                         if($fetch->prps_rl_nm==0) {
                                                         echo "OTHERS(SPECIFY DETAILS)";
                                                         }else if($fetch->prps_rl_nm==2){  
                                                         echo "Insurance";
                                                         }else if($fetch->prps_rl_nm==3){  
                                                         echo "Finance";          
                                                         }else if($fetch->prps_rl_nm==4){  
                                                         echo "New account Opening";
                                                         }else if($fetch->prps_rl_nm==5){
                                                         echo "For Unsecured Loan";
                                                         }else if($fetch->prps_rl_nm==6){
                                                         echo "DD";
                                                         }else if($fetch->prps_rl_nm==7){
                                                         echo "FD";
                                                         }else if($fetch->prps_rl_nm==8){
                                                         echo "Vendor";
                                                         }else if($fetch->prps_rl_nm==9){
                                                         echo "Transporter";
                                                         }else if($fetch->prps_rl_nm==10){
                                                         echo "Employee";
                                                         }else if($fetch->prps_rl_nm==1){
                                                         echo "SUPPLY";
                                                         }
                                                         ?>   
                                                   </td>
                                                   <th>
                                                      <?php if($fetch->prps_typ==0){
                                                         echo $fetch->party_other_nm;
                                                         }else{
                                                         $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
                                                         $res = mysqli_query($con, $sql);
                                                         $fthsplr = mysqli_fetch_object($res);
                                                         $suplrnm=$fthsplr->supplier_name;
                                                         echo $suplrnm; } ?>
                                                   </th>
                                                   <th>
                                                      <?php
                                                         if($fetch->approvestatus=='1'){ echo "<span style='color:green'>Live</span>"; } ?>
                                                   </th>
                                                   <th>
                                                      <?php 
                                                         if($fetch->recvdstatus=='0'){ echo "<span style='color:orange'>Pending</span>"; }if($fetch->recvdstatus=='1'){ echo "<span style='color:green'>Issued</span>"; }if($fetch->recvdstatus=='2'){ echo "<span style='color:green'>Accepted </span>"; } ?>
                                                   </th>
                                                   <td>
                                                      <?php
                                                         $aprvstg=$fetch->approvestatus;
                                                         $created_by=$fetch->created_by;
                                                         if($fetch->recvdstatus=='0' && $fetch->rcvdby=='0' && $created_by==$sessionid){ ?>
                                                      <a href="chqissueview.php?id=<?php echo $fetch->id; ?>&view=vdata" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>  
                                                      <a href="chqissueview.php?id=<?php echo $fetch->id; ?>&view=addata" style="text-decoration:none;" class="btn btn-info btn-xs"><b>Add Receive Person</b></a> 
                                                      <?php }
                                                         else if($fetch->recvdstatus=='1' && $fetch->rcvdby!='0' && $created_by==$sessionid){ ?>
                                                      <a href="chqissueview.php?id=<?php echo $fetch->id; ?>&view=vdata" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                      <a href="chqissueview.php?id=<?php echo $fetch->id; ?>&view=addata" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Re-issue Person</b></a>
                                                      <?php } else { ?>
                                                      <a href="chqissueview.php?id=<?php echo $fetch->id; ?>&view=vdata" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a> 
                                                      <?php } ?>
                                                   </td>
                                                </tr>
                                                <?php $st++;
                                                   } ?>
                                             </tbody>
                                          </table>
                                       </div>
                                    </div>
                                    <!-------end Live Cheques------>
                                    <!-------start My Issued Cheques------> 
                                    <div class="tab-pane fade" id="tab-primary-10">
                                       <div class="table-responsive">
                                          <table id="dolrtbl" class="table table-striped table-hover table-bordered">
                                             <thead>
                                                <tr>
                                                   <th>Sl.No.</th>
                                                   <th>Req no.</th>
                                                   <th>CHQ No.</th>
                                                   <th>Amount</th>
                                                   <th>Issue Dt.</th>
                                                   <th>CHQ Type</th>
                                                   <th>Department</th>
                                                   <th>Purpose</th>
                                                   <th>Party/Client</th>
                                                   <th>Cheque Status</th>
                                                   <th>Received Status</th>
                                                   <th>Operations</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <?php
                                                   //$result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bankname` z,`hr_department` a,`mstr_emp` b,`chq_bkno_list` c WHERE x.`reqno`=y.`id` and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`status`='1' and x.`created_by`=b.`id` and x.`chqno`=c.`id` and x.`approvestatus`='1' and x.`recvdstatus`='2' and x.`created_by`='$sessionid' AND x.validupto >= '$pdate' order by x.`id` desc");
                                                   $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq`,p.pay_approval_stat,q.payent_id, q.chqno FROM `chqissueentry` x LEFT JOIN fin_payment_entry_chq q ON x.id = q.chqno LEFT JOIN fin_payment_entry p ON p.id=q.payent_id INNER JOIN `chq_rqentry` y ON x.`reqno`=y.`id` INNER JOIN `fin_bankname` z ON x.`issuebank`=z.`id`INNER JOIN `hr_department` a ON x.`dprtmnt`=a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`=b.`id` INNER JOIN `chq_bkno_list` c ON x.`chqno`=c.`id` WHERE x.`status`='1' and x.`created_by`='$sessionid' and x.`approvestatus`='1' and x.`recvdstatus`='2' AND x.validupto >= '$pdate' order by x.`id` desc");
                                                   $total_results = mysqli_num_rows($result);
                                                   $st=1;
                                                   while($fetch=mysqli_fetch_object($result))  
                                                   { $id=$fetch->id; ?>
                                                <tr>
                                                   <td><?php  echo $st; ?></td>
                                                   <td><?php echo $fetch->chquniqnm; ?></td>
                                                   <td><?php  echo $fetch->no_ofchq; ?></td>
                                                   <td><?php  echo $fetch->amount; ?></td>
                                                   <td><?php  echo $fetch->issuedate; ?></td>
                                                   <td><?php echo $fetch->chqtyp; ?></td>
                                                   <td><?php echo $fetch->dept_name; ?></td>
                                                   <td>
                                                      <?php 
                                                         if($fetch->prps_rl_nm==0) {
                                                         echo "OTHERS(SPECIFY DETAILS)";
                                                         }else if($fetch->prps_rl_nm==2){  
                                                         echo "Insurance";
                                                         }else if($fetch->prps_rl_nm==3){  
                                                         echo "Finance";          
                                                         }else if($fetch->prps_rl_nm==4){  
                                                         echo "New account Opening";
                                                         }else if($fetch->prps_rl_nm==5){
                                                         echo "For Unsecured Loan";
                                                         }else if($fetch->prps_rl_nm==6){
                                                         echo "DD";
                                                         }else if($fetch->prps_rl_nm==7){
                                                         echo "FD";
                                                         }else if($fetch->prps_rl_nm==8){
                                                         echo "Vendor";
                                                         }else if($fetch->prps_rl_nm==9){
                                                         echo "Transporter";
                                                         }else if($fetch->prps_rl_nm==10){
                                                         echo "Employee";
                                                         }else if($fetch->prps_rl_nm==1){
                                                         echo "SUPPLY";
                                                         }
                                                         ?>   
                                                   </td>
                                                   <th>
                                                      <?php 
                                                         if($fetch->prps_typ==0){
                                                                   echo $fetch->party_other_nm;
                                                         }else{
                                                         $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
                                                         $res = mysqli_query($con, $sql);
                                                         $fthsplr = mysqli_fetch_object($res);
                                                         $suplrnm=$fthsplr->supplier_name;
                                                         echo $suplrnm;
                                                         } ?>
                                                   </th>
                                                   <th>
                                                      <?php
                                                         if($fetch->approvestatus=='0'){ echo "<span style='color:orange'>Pending</span>"; } 
                                                         if($fetch->approvestatus=='5'){ echo "<span style='color:orange'>Recheck</span>"; }  
                                                         if($fetch->approvestatus=='1' && $fetch->validupto >= $pdate && $fetch->pay_approval_stat!='2'){ echo "<span style='color:green'>Live</span>"; } 
                                                         if($fetch->approvestatus=='1' && $fetch->validupto < $pdate && $fetch->pay_approval_stat!='2') { echo "<span style='color:red'>Expired</span>"; }
                                                         if($fetch->approvestatus=='1' && $fetch->pay_approval_stat=='2'){ echo "<span style='color:green'>Completed</span>"; }
                                                         if($fetch->approvestatus=='2'){ echo "<span style='color:red'>Cancelled</span>"; }
                                                         if($fetch->approvestatus=='3'){ echo "<span style='color:red'>Returned</span>"; }?>
                                                   </th>
                                                   <th>
                                                      <?php 
                                                         if($fetch->recvdstatus=='0'){ echo "<span style='color:orange'>Pending</span>"; }if($fetch->recvdstatus=='1'){ echo "<span style='color:green'>Issued</span>"; }if($fetch->recvdstatus=='2'){ echo "<span style='color:green'>Accepted </span>"; } ?>
                                                   </th>
                                                   <td>
                                                      <!-- <a href="chqissueview.php?id=<?php //echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View And add receive person</b></a> -->
                                                      <?php 
                                                         $aprvstg=$fetch->approvestatus;
                                                         $created_by=$fetch->created_by;
                                                         //if($fetch->rcvdby==0 && $created_by==$sessionid){ ?>
                                                      <!-- <a href="chqissueview.php?id=<?php //echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View And add receive person</b></a> -->
                                                      <!--  <a href="cheqissueentry.php?id=<?php //echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a> -->
                                                      <?php //}else { ?>
                                                      <a href="chqissueview.php?id=<?php echo $fetch->id; ?>&view=vdata" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                      <?php //} ?>
                                                   </td>
                                                </tr>
                                                <?php $st++;
                                                   } ?>
                                             </tbody>
                                          </table>
                                       </div>
                                    </div>
                                    <!-------end My Issued Cheques------> 
                                    <!-------start Completed Cheques------>
                                    <div class="tab-pane fade" id="tab-primary-3">
                                       <div class="table-responsive">
                                          <table id="dollartbl" class="table table-striped table-hover table-bordered">
                                             <thead>
                                                <tr>
                                                   <th>Sl.No.</th>
                                                   <th>Req no.</th>
                                                   <th>CHQ No.</th>
                                                   <th>Amount</th>
                                                   <th>Issue Dt.</th>
                                                   <th>CHQ Type</th>
                                                   <th>Department</th>
                                                   <th>Purpose</th>
                                                   <th>Party/Client</th>
                                                   <th>Cheque Status</th>
                                                   <th>Received Status</th>
                                                   <th>Operations</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <?php
                                                   $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq`,p.`pay_approval_stat`, q.`payent_id`, q.`chqno` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bankname` z,`hr_department` a,`mstr_emp` b, `chq_bkno_list` c,`fin_payment_entry` p, `fin_payment_entry_chq` q WHERE x.`reqno`=y.`id` and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`status`='1' and x.`created_by`=b.`id` and x.`chqno`=c.`id` and x.`approvestatus`='1' and x.`recvdstatus`='2' and x.id=q.chqno and p.id=q.payent_id and p.pay_approval_stat='2' order by x.`id` desc");
                                                   
                                                   $total_results = mysqli_num_rows($result); 
                                                   $st=1;
                                                   while($fetch=mysqli_fetch_object($result))  
                                                   { $id=$fetch->id; ?>
                                                <tr>
                                                   <td><?php  echo $st; ?></td>
                                                   <td><?php echo $fetch->chquniqnm; ?></td>
                                                   <td><?php  echo $fetch->no_ofchq; ?></td>
                                                   <td><?php  echo $fetch->amount; ?></td>
                                                   <td><?php  echo $fetch->issuedate; ?></td>
                                                   <td><?php echo $fetch->chqtyp; ?></td>
                                                   <td><?php echo $fetch->dept_name; ?></td>
                                                   <td>
                                                      <?php 
                                                         if($fetch->prps_rl_nm==0) {
                                                         echo "OTHERS(SPECIFY DETAILS)";
                                                         }else if($fetch->prps_rl_nm==2){  
                                                         echo "Insurance";
                                                         }else if($fetch->prps_rl_nm==3){  
                                                         echo "Finance";          
                                                         }else if($fetch->prps_rl_nm==4){  
                                                         echo "New account Opening";
                                                         }else if($fetch->prps_rl_nm==5){
                                                         echo "For Unsecured Loan";
                                                         }else if($fetch->prps_rl_nm==6){
                                                         echo "DD";
                                                         }else if($fetch->prps_rl_nm==7){
                                                         echo "FD";
                                                         }else if($fetch->prps_rl_nm==8){
                                                         echo "Vendor";
                                                         }else if($fetch->prps_rl_nm==9){
                                                         echo "Transporter";
                                                         }else if($fetch->prps_rl_nm==10){
                                                         echo "Employee";
                                                         }else if($fetch->prps_rl_nm==1){
                                                         echo "SUPPLY";
                                                         }
                                                         ?>   
                                                   </td>
                                                   <td>
                                                      <?php 
                                                         if($fetch->prps_typ==0){
                                                                   echo $fetch->party_other_nm;
                                                         }else{
                                                         $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
                                                         $res = mysqli_query($con, $sql);
                                                         $fthsplr = mysqli_fetch_object($res);
                                                         $suplrnm=$fthsplr->supplier_name;
                                                         echo $suplrnm;
                                                         } ?>
                                                      </th>
                                                   <th>
                                                      <?php
                                                         if($fetch->approvestatus=='1' && $fetch->pay_approval_stat=='2'){ echo "<span style='color:green'>Completed</span>"; } ?>
                                                   </th>
                                                   <th>
                                                      <?php 
                                                         if($fetch->recvdstatus=='0'){ echo "<span style='color:orange'>Pending</span>"; }if($fetch->recvdstatus=='1'){ echo "<span style='color:green'>Issued</span>"; }if($fetch->recvdstatus=='2'){ echo "<span style='color:green'>Accepted </span>"; } ?>
                                                   </th>
                                                   <td>
                                                     <a href="chqissueview.php?id=<?php echo $fetch->id; ?>&view=vdata" class="text-decoration-none">
                                                       <button type="button" class="btn btn-primary btn-xs mb-1 mr-1"><i class="fa fa-eye"></i> View</button>
                                                    </a>
                                                      
                                                   </td>
                                                </tr>
                                                <?php $st++; 
                                                   }
                                                   // Error Message For Record Not Found.
                                                   ?>
                                             </tbody>
                                          </table>
                                       </div>
                                    </div>
                                    <!-------end Completed Cheques------>
                                    <!-------start Expire/Cancel/Returned Cheques------>
                                    <div class="tab-pane fade" id="tab-primary-4">
                                       <div class="table-responsive">
                                          <table id="chqecr" class="table table-striped table-hover table-bordered">
                                             <thead>
                                                <tr>
                                                   <th>Sl.No.</th>
                                                   <th>Req no.</th>
                                                   <th>CHQ No.</th>
                                                   <th>Amount</th>
                                                   <th>Issue Dt.</th>
                                                   <th>CHQ Type</th>
                                                   <th>Department</th>
                                                   <th>Purpose</th>
                                                   <th>Party/Client</th>
                                                   <th>Cheque Status</th>
                                                   <th>Received Status</th>
                                                   <th>Operations</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <?php
                                                   $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bnkname`,a.`dept_name`, b.`fullname`, c.`no_ofchq` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bank` z,`hr_department` a,`mstr_emp` b, `chq_bkno_list` c WHERE x.`reqno`=y.`id` and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`status`='1' and x.`created_by`=b.`id` and x.`chqno`=c.`id` and ((x.approvestatus='2' || x.approvestatus='3') OR (x.approvestatus='1' AND x.validupto < '$pdate' AND x.id NOT IN(SELECT chqno FROM fin_payment_entry_chq))) order by x.`id` DESC");
                                                   
                                                   $total_results = mysqli_num_rows($result);
                                                   $st=1;
                                                   while($fetch=mysqli_fetch_object($result))  
                                                   { $id=$fetch->id; ?>
                                                <tr>
                                                   <td><?php  echo $st; ?></td>
                                                   <td><?php echo $fetch->chquniqnm; ?></td>
                                                   <td><?php  echo $fetch->no_ofchq; ?></td>
                                                   <td><?php  echo $fetch->amount; ?></td>
                                                   <td><?php  echo $fetch->issuedate; ?></td>
                                                   <td><?php echo $fetch->chqtyp; ?></td>
                                                   <td><?php echo $fetch->dept_name; ?></td>
                                                   <td>
                                                      <?php 
                                                         if($fetch->prps_rl_nm==0) {
                                                         echo "OTHERS(SPECIFY DETAILS)";
                                                         }else if($fetch->prps_rl_nm==2){  
                                                         echo "Insurance";
                                                         }else if($fetch->prps_rl_nm==3){  
                                                         echo "Finance";          
                                                         }else if($fetch->prps_rl_nm==4){  
                                                         echo "New account Opening";
                                                         }else if($fetch->prps_rl_nm==5){
                                                         echo "For Unsecured Loan";
                                                         }else if($fetch->prps_rl_nm==6){
                                                         echo "DD";
                                                         }else if($fetch->prps_rl_nm==7){
                                                         echo "FD";
                                                         }else if($fetch->prps_rl_nm==8){
                                                         echo "Vendor";
                                                         }else if($fetch->prps_rl_nm==9){
                                                         echo "Transporter";
                                                         }else if($fetch->prps_rl_nm==10){
                                                         echo "Employee";
                                                         }else if($fetch->prps_rl_nm==1){
                                                         echo "SUPPLY";
                                                         }
                                                         ?>   
                                                   </td>
                                                   <th>
                                                      <?php 
                                                         if($fetch->prps_typ==0){
                                                                   echo $fetch->party_other_nm;
                                                         }else{
                                                         $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
                                                         $res = mysqli_query($con, $sql);
                                                         $fthsplr = mysqli_fetch_object($res);
                                                         $suplrnm=$fthsplr->supplier_name;
                                                         echo $suplrnm;
                                                         } ?>
                                                   </th>
                                                   <th>
                                                      <?php   
                                                         if($fetch->approvestatus=='1' && $fetch->validupto < $pdate){ echo "<span style='color:red'>Expired</span>"; } if($fetch->approvestatus=='2'){ echo "<span style='color:red'>Cancelled</span>"; } if($fetch->approvestatus=='3'){ echo "<span style='color:red'>Returned</span>"; } ?> 
                                                   </th>
                                                   <th>
                                                      <?php 
                                                         if($fetch->recvdstatus=='0'){ echo "<span style='color:orange'>Pending</span>"; }if($fetch->recvdstatus=='1'){ echo "<span style='color:green'>Issued</span>"; }if($fetch->recvdstatus=='2'){ echo "<span style='color:green'>Accepted </span>"; } ?>
                                                   </th>
                                                   <td>
                                                       <a href="chqissueview.php?id=<?php echo $fetch->id; ?>&view=vdata" class="text-decoration-none">
                                                          <button type="button" class="btn btn-primary btn-xs mb-1 mr-1"><i class="fa fa-eye"></i> View</button>
                                                       </a>
                                                   </td>
                                                </tr>
                                                <?php $st++;
                                                   } ?>
                                             </tbody>
                                          </table>
                                       </div>
                                    </div>
                                    <!-------end  Expire/Cancel/Returned Cheques------>
                                    <!-------start My Accept Cheque ------> 
                                    <div class="tab-pane fade" id="tab-primary-6">
                                       <div class="table-responsive">
                                          <table id="chqecr" class="table table-striped table-hover table-bordered">
                                             <thead>
                                                <tr>
                                                   <th>Sl.No.</th>
                                                   <th>Request Number</th>
                                                   <th>CHQ No.</th>
                                                   <th>Amount</th>
                                                   <th>Issue Dt.</th>
                                                   <th>CHQ Type</th>
                                                   <th>Department</th>
                                                   <th>Purpose</th>
                                                   <th>Party/Client</th>
                                                   <th>Cheque Status</th>
                                                   <th>Received Status</th>
                                                   <th>Operations</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <?php
                                                   $result = mysqli_query($con, "SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bankname` z,`hr_department` a,`mstr_emp` b,`chq_bkno_list` c WHERE x.`reqno`=y.`id` and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`created_by`=b.`id` and x.`chqno`=c.`id` AND x.`status`='1' AND x.`rcvdby`= '$sessionid' AND x.`recvdstatus`='1' and x.`approvestatus`='1' AND x.validupto >= '$pdate' order by x.`id` DESC ");;
                                                   $total_results = mysqli_num_rows($result);
                                                   $st=1;
                                                   while($fetch=mysqli_fetch_object($result))  
                                                   { 
                                                     $id=$fetch->id; ?>
                                                <tr>
                                                   <td><?php  echo $st; ?></td>
                                                   <td><?php echo $fetch->chquniqnm;?></td>
                                                   <td><?php  echo $fetch->no_ofchq; ?></td>
                                                   <td><?php  echo $fetch->amount; ?></td>
                                                   <td><?php  echo $fetch->issuedate; ?></td>
                                                   <td><?php echo $fetch->chqtyp; ?></td>
                                                   <td><?php echo $fetch->dept_name; ?></td>
                                                   <td>
                                                      <?php 
                                                         if($fetch->prps_rl_nm==0) {
                                                         echo "OTHERS(SPECIFY DETAILS)";
                                                         }else if($fetch->prps_rl_nm==2){  
                                                         echo "Insurance";
                                                         }else if($fetch->prps_rl_nm==3){  
                                                         echo "Finance";          
                                                         }else if($fetch->prps_rl_nm==4){  
                                                         echo "New account Opening";
                                                         }else if($fetch->prps_rl_nm==5){
                                                         echo "For Unsecured Loan";
                                                         }else if($fetch->prps_rl_nm==6){
                                                         echo "DD";
                                                         }else if($fetch->prps_rl_nm==7){
                                                         echo "FD";
                                                         }else if($fetch->prps_rl_nm==8){
                                                         echo "Vendor";
                                                         }else if($fetch->prps_rl_nm==9){
                                                         echo "Transporter";
                                                         }else if($fetch->prps_rl_nm==10){
                                                         echo "Employee";
                                                         }else if($fetch->prps_rl_nm==1){
                                                         echo "SUPPLY";
                                                         }
                                                         ?>   
                                                   </td>
                                                   <th>
                                                      <?php 
                                                         if($fetch->prps_typ==0){
                                                                   echo $fetch->party_other_nm;
                                                         }else{
                                                         $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
                                                         $res = mysqli_query($con, $sql);
                                                         $fthsplr = mysqli_fetch_object($res);
                                                         $suplrnm=$fthsplr->supplier_name;
                                                         echo $suplrnm;
                                                         } ?>
                                                   </th>
                                                   <th>
                                                      <?php
                                                         if($fetch->approvestatus=='0'){ echo "<span style='color:orange'>Pending</span>"; } 
                                                         if($fetch->approvestatus=='5'){ echo "<span style='color:orange'>Recheck</span>"; }  
                                                         if($fetch->approvestatus=='1' && $fetch->validupto >= $pdate){ echo "<span style='color:green'>Live</span>"; } 
                                                         if($fetch->approvestatus=='1' && $fetch->validupto < $pdate) { echo "<span style='color:red'>Expired</span>"; }
                                                         if($fetch->approvestatus=='2'){ echo "<span style='color:red'>Cancelled</span>"; }
                                                         if($fetch->approvestatus=='3'){ echo "<span style='color:red'>Returned</span>"; }  ?>
                                                   </th>
                                                   <th>
                                                      <?php 
                                                         if($fetch->recvdstatus=='0'){ echo "<span style='color:orange'>Pending</span>"; }if($fetch->recvdstatus=='1'){ echo "<span style='color:green'>Issued</span>"; }if($fetch->recvdstatus=='2'){ echo "<span style='color:green'>Accepted </span>"; } ?>
                                                   </th>
                                                   <td>
                                                      <a href="chqissueview.php?id=<?php echo $fetch->id; ?>&view=vdata" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                      <a href="cheqissuelist.php?isueid=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-info btn-xs" onclick="return confirm('Are You Sure Want To Accept ?')"><b>Accept</b></a>
                                                   </td>
                                                </tr>
                                                <?php $st++;
                                                   } ?>
                                             </tbody>
                                          </table>
                                       </div>
                                    </div>
                                    <!-------end My Accept Cheque ------>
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
            </section>
         </div><!-- /#page-wrapper -->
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




