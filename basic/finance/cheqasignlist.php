<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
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
  <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
  <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>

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
		"pagingType": "simple_numbers"
	  });
	});
</script>
<script>
  /*$(document).ready(function(){
    //Pagination numbers
    $('#dolrtbl').DataTable({
    "pagingType": "simple_numbers"
    });
  });*/
</script>
<script>
  /*$(document).ready(function(){
    //Pagination numbers
    $('#dollartbl').DataTable({
    "pagingType": "simple_numbers"
    });
  });*/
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
                        <h4 class="page-header">Cheque Entry List</h4>
                        <?php $sessionid=$_SESSION['ERP_SESS_ID'];?>
                    </div>
                    <!-- /.col-lg-12 -->
            </div>
            <div class ="row">
        <div class="col-lg-12">
          <div class="panel panel-default">
            <div class="panel-heading" style="height: 40px;">
                <button onClick='javascript:location.href="cheqasignentry.php"' class="btn btn-success btn-xs" style="font-weight: bold;">Cheque Entry</button>
            </div>
		<div class="panel-body">
        <!-- uy -->
        <div class="panel tabbed-panel panel-info">
                            <div class="panel-heading clearfix">
                                <div style="margin-left:20px;">
                                    <ul class="nav nav-tabs" style="font-weight: bold">
                                        <li class="active"><a href="#tab-primary-1" data-toggle="tab">
                                                  <?php
                                                    $result = mysqli_query($con,"SELECT * FROM `chqissueentry` WHERE status='1'");
                                                    $total_results = mysqli_num_rows($result); ?>
                                                    All (<?php echo "$total_results"?>)</a>
                                        </li>
                                        <li><a href="#tab-primary-2" data-toggle="tab">
                                                  <?php
                                                    $result = mysqli_query($con,"SELECT * FROM `chqissueentry` WHERE status='1' and approvestatus='0'");
                                                    $total_results = mysqli_num_rows($result); ?>
                                        Live Cheques (<?php echo $total_results; ?>)</a></li>
                                        <li><a href="#tab-primary-3" data-toggle="tab">
                                                      <?php
                                                      $result = mysqli_query($con,"SELECT * FROM `chqissueentry` WHERE status='1' and approvestatus='4'");
                                                        $total_results = mysqli_num_rows($result); ?>
                                        Completed Cheques (<?php echo $total_results; ?>)</a></li>
                                        <li><a href="#tab-primary-4" data-toggle="tab">
                                                      <?php
                                                     $result = mysqli_query($con,"SELECT * FROM `chqissueentry` WHERE status='1' AND (approvestatus='1' || approvestatus='2' || approvestatus='3') ");
                                                        $total_results = mysqli_num_rows($result); ?>
                                        Expire/Cancel/Returned Cheques (<?php echo $total_results; ?>)</a></li>
                                        <li><a href="#tab-primary-5" data-toggle="tab">
                                                      <?php
                                                     $result = mysqli_query($con,"SELECT * FROM `chqissueentry` WHERE status='1' AND  approvestatus= '5' and created_by = '$sessionid' ");
                                                        $total_results = mysqli_num_rows($result); ?>
                                        Recheck (<?php echo $total_results; ?>)</a></li>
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
                          <th>Req no.</th>
                          <th>CHQ No.</th>
                          <th>Amount</th>
                          <th>Issue Dt.</th>
                    <!--  <th>Valid From</th>
                          <th>Valid Upto</th> -->
                          <th>CHQ Type</th>
                    <!--  <th>Issuing Bank</th> -->
                          <th>Department</th>
                          <th>Purpose</th>
                          <th>Party/Client</th>
                          <th>Received By</th>
                          <th>Cheque Status</th>                          
                          <th>Operations</th>
                      </tr> 
                  </thead>
                  <tbody>
<?php
        $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bnkname`,a.`dept_name`, b.`fullname` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bank` z,`hr_department` a,`mstr_emp` b   WHERE x.`reqno`=y.`id` and x.`prps_rl_nm`='1' and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`status`='1' and x.`created_by`=b.`id` order by x.`id` desc");
        $total_results = mysqli_num_rows($result); 
        $st=1;
        while($fetch=mysqli_fetch_object($result))
        { $id=$fetch->id; ?>
          <tr>
                  <td><?php  echo $st; ?></td>
                  <td>
                      <?php echo $fetch->chquniqnm;
                      ?>
                  </td>
                  <td><?php  echo $fetch->chqno; ?></td>
                  <td><?php  echo $fetch->amount; ?></td>
                  <td><?php  echo $fetch->issuedate; ?></td>
                  <!-- <td>
                    <?php // if($fetch->validfrom!="0000-00-00"){ echo $fetch->validfrom; }else{ echo "NA"; } ?> fresher
                  </td>
                  <td>
                      <?php // if($fetch->validupto!="0000-00-00"){ echo $fetch->validupto; }else{ echo "NA"; } ?>
                  </td> -->
                  <td><?php echo $fetch->chqtyp; ?></td>
                  <!-- 
                  <td><?php /*  
                      $deptmntqry=mysqli_query($con,"SELECT * FROM `fin_bank` where status='1' and id='$fetch->issuebank' ");
                      $data=mysqli_fetch_object($deptmntqry);
                      echo $data->bnkname; */
                   ?></td> -->
                  <td><?php echo $fetch->dept_name; ?>
                   </td>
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
                  <td><?php if($fetch->prps_typ==0){
                              echo $fetch->party_other_nm;
                  }else{
                    $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
                    $res = mysqli_query($con, $sql);
                    $fthsplr = mysqli_fetch_object($res);
                    $suplrnm=$fthsplr->supplier_name;
                    echo $suplrnm;
                  } ?></th>
                  <th><?php if($fetch->approvestatus=='0' ){ echo "<span style='color:red'>Live</span>"; } if($fetch->approvestatus=='1'){ echo "Expired"; } if($fetch->approvestatus=='2'){ echo "Cancelled"; } if($fetch->approvestatus=='3'){ echo "Returned"; } if($fetch->approvestatus=='4'){ echo "<span style='color:green'>Completed</span>"; } if($fetch->approvestatus=='5'){ echo "<span style='color:blue'>Recheck</span>"; }  ?></th>
                  <th>
                    <?php
                      if($fetch->rcvdby==0){ echo "<span style='color:blue'>Pending</span>"; }if($fetch->rcvdby!=0 && $fetch->approvestatus=='0'){ echo "<span style='color:red'>Issued</span>"; }if($fetch->rcvdby!=0 && $fetch->approvestatus!='0'){ echo "<span style='color:green'>Confirmed</span>"; } ?>
                  </th>
                  <td>
                    <a href="chqissueview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                  </td>
          </tr>
    <?php $st++; }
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
                          <th>Req no.</th>
                          <th>CHQ No.</th>
                          <th>Amount</th>
                          <th>Issue Dt.</th>
                     <!-- <th>Valid From</th>
                          <th>Valid Upto</th> -->
                          <th>CHQ Type</th>
                     <!-- <th>Issuing Bank</th> -->
                          <th>Department</th>
                          <th>Purpose</th>
                          <th>Party/Client</th>
                          <th>Cheque Status</th>
                          <th>Received Status</th>
                          <th>Operations</th>
                      </tr> 
                  </thead>
                  <tbody>
<?php $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bnkname`,a.`dept_name`, b.`fullname` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bank` z,`hr_department` a,`mstr_emp` b   WHERE  x.`reqno`=y.`id` and x.`prps_rl_nm`='1' and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`status`='1' and x.`created_by`=b.`id` and x.`approvestatus`='0' order by x.`id` desc");
  $total_results = mysqli_num_rows($result);
        $st=1;
        while($fetch=mysqli_fetch_object($result))  
        { $id=$fetch->id; ?>
          <tr>
              
                  <td><?php  echo $st; ?></td>
                  <td>
                      <?php
                      echo $fetch->chquniqnm;
                      ?>
                  </td>
                  <td><?php  echo $fetch->chqno; ?></td>
                  <td><?php  echo $fetch->amount; ?></td>
                  <td><?php  echo $fetch->issuedate; ?></td>
                  <!-- <td>
                    <?php // if($fetch->validfrom!="0000-00-00"){ echo $fetch->validfrom; }else{ echo "NA"; } ?>
                  </td>
                  <td>
                      <?php // if($fetch->validupto!="0000-00-00"){ echo $fetch->validupto; }else{ echo "NA"; } ?>
                  </td> -->
                  <td><?php echo $fetch->chqtyp; ?></td>
                  <!-- <td><?php /*  
                      $deptmntqry=mysqli_query($con,"SELECT * FROM `fin_bank` where status='1' and id='$fetch->issuebank' ");
                      $data=mysqli_fetch_object($deptmntqry);
                      echo $data->bnkname; */
                   ?></td> -->
                  <td><?php echo $fetch->dept_name; ?>
                   </td>
                  <td><?php 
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
                    ?></td>
                  <td><?php if($fetch->prps_typ==0){
                              echo $fetch->party_other_nm;
                  }else{
                    $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
                    $res = mysqli_query($con, $sql);
                    $fthsplr = mysqli_fetch_object($res);                
                    $suplrnm=$fthsplr->supplier_name;
                    echo $suplrnm;
                  } ?></th>
                  <th><?php if($fetch->approvestatus=='0' ){ echo "<span style='color:red'>Live</span>"; } if($fetch->approvestatus=='1'){ echo "Expired"; } if($fetch->approvestatus=='2'){ echo "Cancelled"; } if($fetch->approvestatus=='3'){ echo "Returned"; } if($fetch->approvestatus=='4'){ echo "<span style='color:green'>Completed</span>"; } if($fetch->approvestatus=='5'){ echo "<span style='color:blue'>Recheck</span>"; } ?></th>
                  <th>
                    <?php 
                      if($fetch->rcvdby==0){ echo "<span style='color:blue'>Pending</span>"; }if($fetch->rcvdby!=0 && $fetch->approvestatus=='0'){ echo "<span style='color:red'>Issued</span>"; }if($fetch->rcvdby!=0 && $fetch->approvestatus!='0'){ echo "<span style='color:green'>Confirmed</span>"; } ?>
                  </th>
                  <td>
                    <?php
                      $aprvstg=$fetch->approvestatus;
                      $created_by=$fetch->created_by;
                      if($fetch->rcvdby==0 && $created_by==$sessionid){ ?>
                    <a href="cheqissueentry.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                    <?php  } ?> 
                    <a href="chqissueview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                  </td>
          </tr>
    <?php $st++;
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
                          <th>Req no.</th>
                          <th>CHQ No.</th>
                          <th>Amount</th>
                          <th>Issue Dt.</th>
                         <!--  <th>Valid From</th>
                          <th>Valid Upto</th> -->
                          <th>CHQ Type</th>
                          <!-- <th>Issuing Bank</th> -->
                          <th>Department</th>
                          <th>Purpose</th>
                          <th>Party/Client</th>
                          <th>Cheque Status</th>
                          <th>Received Status</th>
                          <th>Operations</th>
                      </tr>  
                  </thead>
                  <tbody>
<?php  $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bnkname`,a.`dept_name`, b.`fullname` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bank` z,`hr_department` a,`mstr_emp` b   WHERE x.`reqno`=y.`id` and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`status`='1' and x.`created_by`=b.`id` and approvestatus='4' order by x.`id` desc");
  $total_results = mysqli_num_rows($result); 
        $st=1;
        while($fetch=mysqli_fetch_object($result))  
        { $id=$fetch->id; ?>
          <tr>
              <td><?php  echo $st; ?></td>
                  <td>
                      <?php
                      echo $fetch->chquniqnm;
                      ?>
                  </td>
                  <td><?php  echo $fetch->chqno; ?></td>
                  <td><?php  echo $fetch->amount; ?></td>
                  <td><?php  echo $fetch->issuedate; ?></td>
                  <!-- <td>
                    <?php // if($fetch->validfrom!="0000-00-00"){ echo $fetch->validfrom; }else{ echo "NA"; } ?>
                  </td>
                  <td>
                      <?php // if($fetch->validupto!="0000-00-00"){ echo $fetch->validupto; }else{ echo "NA"; } ?>
                  </td> -->
                  <td><?php echo $fetch->chqtyp; ?></td>
                  <!-- <td><?php /*  
                      $deptmntqry=mysqli_query($con,"SELECT * FROM `fin_bank` where status='1' and id='$fetch->issuebank' ");
                      $data=mysqli_fetch_object($deptmntqry);
                      echo $data->bnkname; */
                   ?></td> -->
                  <td><?php echo $fetch->dept_name; ?>
                   </td>
                  <td><?php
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
                    ?></td>
                  <td><?php if($fetch->prps_typ==0){
                              echo $fetch->party_other_nm;
                  }else{
                    $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
                    $res = mysqli_query($con, $sql);
                    $fthsplr = mysqli_fetch_object($res);                
                    $suplrnm=$fthsplr->supplier_name;
                    echo $suplrnm;
                  } ?></th>
                  <th><?php if($fetch->approvestatus=='0' ){ echo "<span style='color:red'>Live</span>"; } if($fetch->approvestatus=='1'){ echo "Expired"; } if($fetch->approvestatus=='2'){ echo "Cancelled"; } if($fetch->approvestatus=='3'){ echo "Returned"; } if($fetch->approvestatus=='4'){ echo "<span style='color:green'>Completed</span>"; } if($fetch->approvestatus=='5'){ echo "<span style='color:blue'>Recheck</span>"; } ?></th>
                  <th>
                    <?php 
                      if($fetch->rcvdby==0){ echo "<span style='color:blue'>Pending</span>"; }if($fetch->rcvdby!=0 && $fetch->approvestatus=='0'){ echo "<span style='color:red'>Issued</span>"; }if($fetch->rcvdby!=0 && $fetch->approvestatus!='0'){ echo "<span style='color:green'>Confirmed</span>"; } ?>
                  </th>
                  <td>
                    <?php
                      $aprvstg=$fetch->approvestatus;
                      $created_by=$fetch->created_by;
                      if($aprvstg=='0' && $created_by==$sessionid){ ?>
                    <a href="cheqissueentry.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                    <?php  } ?> 
                    <a href="chqissueview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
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


<div class="tab-pane fade" id="tab-primary-4">
<div class="table-responsive">
              <table id="chqecr" class="table table-striped table-hover table-bordered" width="100%">
                  <thead>
                     <tr> 
                          <th>Sl.No.</th>
                          <th>Req no.</th>
                          <th>CHQ No.</th>
                          <th>Amount</th>
                          <th>Issue Dt.</th>
                         <!--  <th>Valid From</th>
                          <th>Valid Upto</th> -->
                          <th>CHQ Type</th>
                          <!-- <th>Issuing Bank</th> -->
                          <th>Department</th>
                          <th>Purpose</th>
                          <th>Party/Client</th>
                          <th>Cheque Status</th>
                          <th>Received Status</th>
                          <th>Operations</th>
                      </tr> 
                  </thead>
                  <tbody>
<?php $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bnkname`,a.`dept_name`, b.`fullname` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bank` z,`hr_department` a,`mstr_emp` b   WHERE x.`reqno`=y.`id` and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`status`='1' and x.`created_by`=b.`id` AND (x.`approvestatus`='1' || x.`approvestatus`='2' || x.`approvestatus`='3') order by x.`id` desc");
  $total_results = mysqli_num_rows($result);
        $st=1;
        while($fetch=mysqli_fetch_object($result))  
        { $id=$fetch->id; ?>
          <tr>
              <td><?php  echo $st; ?></td>
                  <td>
                      <?php
                      echo $fetch->chquniqnm;
                      ?>
                  </td>
                  <td><?php  echo $fetch->chqno; ?></td>
                  <td><?php  echo $fetch->amount; ?></td>
                  <td><?php  echo $fetch->issuedate; ?></td>
                  <!-- <td>
                    <?php // if($fetch->validfrom!="0000-00-00"){ echo $fetch->validfrom; }else{ echo "NA"; } ?>
                  </td>
                  <td>
                      <?php // if($fetch->validupto!="0000-00-00"){ echo $fetch->validupto; }else{ echo "NA"; } ?>
                  </td> -->
                  <td><?php echo $fetch->chqtyp; ?></td>
                  <!-- <td><?php /*  
                      $deptmntqry=mysqli_query($con,"SELECT * FROM `fin_bank` where status='1' and id='$fetch->issuebank' ");
                      $data=mysqli_fetch_object($deptmntqry);
                      echo $data->bnkname; */
                   ?></td> -->
                  <td><?php echo $fetch->dept_name; ?>
                   </td>
                  <td><?php 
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
                    ?></td>
                  <td><?php if($fetch->prps_typ==0){
                              echo $fetch->party_other_nm;
                  }else{
                    $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
                    $res = mysqli_query($con, $sql);
                    $fthsplr = mysqli_fetch_object($res);                
                    $suplrnm=$fthsplr->supplier_name;
                    echo $suplrnm;
                  } ?></th>
                  <th><?php if($fetch->approvestatus=='0' ){ echo "<span style='color:red'>Live</span>"; } if($fetch->approvestatus=='1'){ echo "Expired"; } if($fetch->approvestatus=='2'){ echo "Cancelled"; } if($fetch->approvestatus=='3'){ echo "Returned"; } if($fetch->approvestatus=='4'){ echo "<span style='color:green'>Completed</span>"; } if($fetch->approvestatus=='5'){ echo "<span style='color:blue'>Recheck</span>"; } ?></th>
                  <th>
                    <?php 
                      if($fetch->rcvdby==0){ echo "<span style='color:blue'>Pending</span>"; }if($fetch->rcvdby!=0 && $fetch->approvestatus=='0'){ echo "<span style='color:red'>Issued</span>"; }if($fetch->rcvdby!=0 && $fetch->approvestatus!='0'){ echo "<span style='color:green'>Confirmed</span>"; } ?>
                  </th>
                  <td>
                    <?php
                      $aprvstg=$fetch->approvestatus;
                      $created_by=$fetch->created_by;
                      if($aprvstg=='0' && $created_by==$sessionid){ ?>
                    <a href="cheqissueentry.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                    <?php  } ?> 
                    <a href="chqissueview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                  </td>
          </tr>
    <?php $st++;
        } ?>
      </tbody>
  </table>
</div>
</div>



<div class="tab-pane fade" id="tab-primary-5">
  <div class="table-responsive">
      <table id="chqrchk" class="table table-striped table-hover table-bordered" width="100%">
                  <thead>
                     <tr>
                         <th>Sl.No.</th>
                          <th>Req no.</th>
                          <th>CHQ No.</th>
                          <th>Amount</th>
                          <th>Issue Dt.</th>
                         <!--  <th>Valid From</th>
                          <th>Valid Upto</th> -->
                          <th>CHQ Type</th>
                          <!-- <th>Issuing Bank</th> -->
                          <th>Department</th>
                          <th>Purpose</th>
                          <th>Party/Client</th>
                          <th>Cheque Status</th>
                          <th>Received Status</th>
                          <th>Operations</th>
                      </tr>  
                  </thead>
                  <tbody>
<?php  $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bnkname`,a.`dept_name`, b.`fullname` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bank` z,`hr_department` a,`mstr_emp` b   WHERE x.`reqno`=y.`id` and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`status`='1' and x.`created_by`=b.`id` AND x.`approvestatus`='5' and x.`created_by` = '$sessionid' order by x.`id` desc");
  $total_results = mysqli_num_rows($result); 
        $st=1;
        while($fetch=mysqli_fetch_object($result))  
        { $id=$fetch->id; ?>
          <tr>
              <td><?php  echo $st; ?></td>
                  <td>
                      <?php
                      echo $fetch->chquniqnm;
                      ?>
                  </td>
                  <td><?php  echo $fetch->chqno; ?></td>
                  <td><?php  echo $fetch->amount; ?></td>
                  <td><?php  echo $fetch->issuedate; ?></td>
                  <!-- 
                  <td>
                    <?php // if($fetch->validfrom!="0000-00-00"){ echo $fetch->validfrom; }else{ echo "NA"; } ?>
                  </td>
                  <td>
                      <?php // if($fetch->validupto!="0000-00-00"){ echo $fetch->validupto; }else{ echo "NA"; } ?>
                  </td> -->
                  <td><?php echo $fetch->chqtyp; ?></td>
                  <!-- <td><?php /*  
                      $deptmntqry=mysqli_query($con,"SELECT * FROM `fin_bank` where status='1' and id='$fetch->issuebank' ");
                      $data=mysqli_fetch_object($deptmntqry);
                      echo $data->bnkname; */
                   ?></td> -->
                  <td><?php echo $fetch->dept_name; ?>
                   </td>
                  <td><?php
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
                    ?></td>
                  <td><?php if($fetch->prps_typ==0){
                              echo $fetch->party_other_nm;
                  }else{
                    $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
                    $res = mysqli_query($con, $sql);
                    $fthsplr = mysqli_fetch_object($res);                
                    $suplrnm=$fthsplr->supplier_name;
                    echo $suplrnm;
                  } ?></th>
                  <th><?php if($fetch->approvestatus=='0' ){ echo "<span style='color:red'>Live</span>"; } if($fetch->approvestatus=='1'){ echo "Expired"; } if($fetch->approvestatus=='2'){ echo "Cancelled"; } if($fetch->approvestatus=='3'){ echo "Returned"; } if($fetch->approvestatus=='4'){ echo "<span style='color:green'>Completed</span>"; } if($fetch->approvestatus=='5'){ echo "<span style='color:blue'>Recheck</span>"; } ?></th>
                  <th>
                    <?php 
                      if($fetch->rcvdby==0){ echo "<span style='color:blue'>Pending</span>"; }if($fetch->rcvdby!=0 && $fetch->approvestatus=='0'){ echo "<span style='color:red'>Issued</span>"; }if($fetch->rcvdby!=0 && $fetch->approvestatus!='0'){ echo "<span style='color:green'>Confirmed</span>"; } ?>
                  </th>
                  <td>
                    <?php
                      $aprvstg=$fetch->approvestatus;
                      $created_by=$fetch->created_by;
                      if($aprvstg=='5' && $created_by==$sessionid){ ?>
                    <a href="cheqissueentry.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                    <?php  } ?> 
                    <a href="chqissueview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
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