<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dollar Payment Request : Suryam Group</title>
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
	$(document).ready(function () {
	  //Pagination numbers
	  $('#dlrtbl').DataTable({
		"pagingType": "simple_numbers"
	  });
	});
</script>dollartbl

<script>
  $(document).ready(function () {
    //Pagination numbers
    $('#dolrtbl').DataTable({
    "pagingType": "simple_numbers"
    });
  });
</script>
<script>
  $(document).ready(function () {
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
	   <?php require_once('../../header.php'); // include Header Portion ?>
	   <?php require_once('../../menu.php'); // include Menu Portion ?>
    </nav>

        <div id="page-wrapper">
            <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Dollar Payment Request List</h4>
                        <?php $sessionid=$_SESSION['ERP_SESS_ID'];?>
                    </div>
                    <!-- /.col-lg-12 -->
            </div>

            <div class ="row">
        <div class="col-lg-12">
          <div class="panel panel-default">
            <div class="panel-heading" style="height: 40px;">
                <button onClick='javascript:location.href="dolrpayrq.php"' class="btn btn-success btn-xs" style="font-weight: bold;">Payment Request Dollar</button>
            </div>
		<div class="panel-body">
        <!-- uy -->
        <div class="panel tabbed-panel panel-info">
                            <div class="panel-heading clearfix">
                                <div style="margin-left:20px;">
                                    <ul class="nav nav-tabs" style="font-weight: bold">
                                        <li class="active"><a href="#tab-primary-1" data-toggle="tab">
                                                  <?php
                                                    $result = mysqli_query($con,"SELECT x.* , y.`name` , y.`secname` , z.`fullname` , a.`ordr_no` FROM `dolr_paymnt_rqst` x,`dolr_head` y,`mstr_emp` z,`dolr_pymnt_entry` a WHERE y.`id`=x.`rcvprsn` AND z.`id`=x.`created_by` and x.`status`='1' and a.`id`=x.`odrno` ORDER BY id DESC");
                                                    $total_results = mysqli_num_rows($result); ?>
                                        All (<?php echo "$total_results"?>)</a></li>
                                        <li><a href="#tab-primary-2" data-toggle="tab">
                                                  <?php
                                                    $result = mysqli_query($con,"SELECT x.* , y.`name` , y.`secname` , z.`fullname` , a.`ordr_no` FROM `dolr_paymnt_rqst` x,`dolr_head` y,`mstr_emp` z,`dolr_pymnt_entry` a WHERE y.`id`=x.`rcvprsn` AND z.`id`=x.`created_by` and x.`status`='1' and a.`id`=x.`odrno` AND  ((x.`aprvstg`= '0' AND x.`aprvrnm`=$sessionid AND x.`holdstatus`='0') || (x.`aprvstg`= '1' AND x.`aprvrnm`='$sessionid' AND x.`holdstatus`='0' ) || (x.`aprvstg`= '2' AND x.`aprvrnm`='$sessionid'  AND x.`holdstatus`='0')) ORDER BY id DESC");
                                                    $total_results = mysqli_num_rows($result); ?>
                                        My Pendings (<?php echo $total_results; ?>)</a></li>
                                        <li><a href="#tab-primary-3" data-toggle="tab">
                                                      <?php
                                                        $result = mysqli_query($con,"SELECT x.* , y.`name` , y.`secname` , z.`fullname` , a.`ordr_no` FROM `dolr_paymnt_rqst` x,`dolr_head` y,`mstr_emp` z,`dolr_pymnt_entry` a WHERE y.`id`=x.`rcvprsn` AND z.`id`=x.`created_by` and x.`status`='1' and a.`id`=x.`odrno` AND  ((x.`aprvstg`= '0' AND x.`aprvrnm`=$sessionid AND x.`holdstatus`='1') || (x.`aprvstg`= '1' AND x.`aprvrnm`='$sessionid' AND x.`holdstatus`='1' ) || (x.`aprvstg`= '2' AND x.`aprvrnm`='$sessionid'  AND x.`holdstatus`='1')) ORDER BY id DESC");
                                                        $total_results = mysqli_num_rows($result); ?>
                                        My Holds (<?php echo $total_results; ?>)</a></li>
                                        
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
                          <th>Order No.</th>
                          <th>Request No.</th>
                          <th>Work Type</th>
                          <th>Request By</th>
                          <th>Receive Person</th>
                          <th>Against</th>
                          <th>Amount</th>
                          <th>Status</th>
                          <th>Operations</th>
                      </tr> 
                  </thead>
                  <tbody>
<?php
  $result = mysqli_query($con,"SELECT x.*, y.`name`, y.`secname`, z.`fullname`,a.`ordr_no`  FROM `dolr_paymnt_rqst` x ,`dolr_head` y,`mstr_emp` z,`dolr_ordr_gnrt` a WHERE y.`id`=x.`rcvprsn` and x.`status`='1' AND z.`id`=x.`created_by` and a.`id`=x.`odrno`");
  $total_results = mysqli_num_rows($result); 
        $st=1;
        while($fetch=mysqli_fetch_object($result))  
        { $id=$fetch->id; ?>
          <tr>
              <td><?php  echo $st; ?></td>
              <td><?php  echo $fetch->entrydate; ?></td>ordr_no
              <td><?php  echo $fetch->ordr_no; ?></td>
              <td><?php  echo $fetch->reqno; ?></td>
              <td><?php  echo $fetch->wrktp; ?></td>
              <td><?php  echo $fetch->fullname; ?></td>
              <td><?php  echo $fetch->name." ".$fetch->secname; ?></td>
              <td><?php  echo $fetch->agnst; ?></td>
              <td>
<?php
                if($fetch->agnst=='order'){ 
                  $sqlcmd=mysqli_query($con,"SELECT ordrrqst FROM `dolr_paymnt_rqst_orderdtl` WHERE dolr_py_rqid='$fetch->id' " );
                 //  $fetch->id SELECT ordrrqst FROM `dolr_paymnt_rqst_orderdtl` WHERE dolr_py_rqid='2'
                  $data=mysqli_fetch_object($sqlcmd);
                  echo "$data->ordrrqst";
                }else{
                  $sqlcmd=mysqli_query($con,"SELECT totlsum FROM `dolr_paymnt_rqst_coltndtl` WHERE dolr_py_rqid='$fetch->id' " );
                  $data=mysqli_fetch_object($sqlcmd);
                  echo "$data->totlsum"; //$data->totlsum
                }
                ?>
              </td>
              <td><?php  
              $rslt = mysqli_query($con,"SELECT a.* FROM `dolr_paymnt_rqst_aprvl` a ,`dolr_paymnt_rqst` b WHERE b.`id`=a.`dolr_py_rqid` AND a.`dolr_py_rqid`='$id' order by id desc limit 1");
              $data=mysqli_fetch_object($rslt);
              $holdstatus=$data->holdonstatus;
              if($holdstatus=='1'){ ?>                
                <button class="btn btn-danger btn-xs"><b>On Hold</b></button>
              <?php }else{ 
                $aprv=$data->aprvr_stg;
                 if($aprv=='0'){ ?>
                <button class="btn btn-link btn-xs"><b>Raised</b></button>
            <?php  } 
             if($aprv=='1'){ ?>
                <button class="btn btn-info btn-xs"><b>Passed</b></button>
            <?php  } 
             if($aprv=='2'){ ?>
                <button class="btn btn-primary btn-xs"><b>Released</b></button>
              <?php } 
               if($aprv=='3'){ ?>
                <button class="btn btn-success btn-xs"><b>Approved</b></button>
             <?php  } 
              } ?>
                </td>
              <td>

                <?php $aprvstg=$fetch->aprvstg;  $created_by=$fetch->created_by; if( $aprvstg=='0' && $created_by==$sessionid ){?>
                <a href="dolrpayrq.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
              <?php } ?>
                <a href="viewdolrpayrq.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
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
                                    <div class="tab-pane fade" id="tab-primary-2">
<div class="table-responsive">
              <table id="dolrtbl" class="table table-striped table-hover table-bordered" width="100%">
                  <thead>
                      <tr> 
                          <th>Sl.No.</th>
                          <th>Date</th>
                          <th>Order No.</th>
                          <th>Request No.</th>
                          <th>Work Type</th>
                          <th>Request By</th>
                          <th>Receive Person</th>
                          <th>Against</th>
                          <th>Amount</th>
                          <th>Status</th>
                          <th>Operations</th>
                      </tr> 
                  </thead>
                  <tbody>
<?php
  $result = mysqli_query($con,"SELECT x.* , y.`name` , y.`secname` , z.`fullname` , a.`ordr_no` FROM `dolr_paymnt_rqst` x,`dolr_head` y,`mstr_emp` z,`dolr_ordr_gnrt` a WHERE y.`id`=x.`rcvprsn` AND z.`id`=x.`created_by` and x.`status`='1' and a.`id`=x.`odrno` AND  ((x.`aprvstg`= '0' AND x.`aprvrnm`=$sessionid AND x.`holdstatus`='0') || (x.`aprvstg`= '1' AND x.`aprvrnm`='$sessionid' AND x.`holdstatus`='0' ) || (x.`aprvstg`= '2' AND x.`aprvrnm`='$sessionid'  AND x.`holdstatus`='0')) ORDER BY id DESC");
  $total_results = mysqli_num_rows($result);
        $st=1;
        while($fetch=mysqli_fetch_object($result))  
        { $id=$fetch->id; ?>
          <tr>
              <td><?php  echo $st; ?></td>
              <td><?php  echo $fetch->entrydate; ?></td>
              <td><?php  echo $fetch->ordr_no; ?></td>
              <td><?php  echo $fetch->reqno; ?></td>
              <td><?php  echo $fetch->wrktp; ?></td>
              <td><?php  echo $fetch->fullname; ?></td>
              <td><?php  echo $fetch->name." ".$fetch->secname; ?></td>
              <td><?php  echo $fetch->agnst; ?></td>
              <td>
<?php
                if($fetch->agnst=='order'){ 
                  $sqlcmd=mysqli_query($con,"SELECT ordrrqst FROM `dolr_paymnt_rqst_orderdtl` WHERE dolr_py_rqid='$fetch->id' " );
                 //  $fetch->id SELECT ordrrqst FROM `dolr_paymnt_rqst_orderdtl` WHERE dolr_py_rqid='2'
                  $data=mysqli_fetch_object($sqlcmd);
                  echo "$data->ordrrqst";
                }else{
                  $sqlcmd=mysqli_query($con,"SELECT totlsum FROM `dolr_paymnt_rqst_coltndtl` WHERE dolr_py_rqid='$fetch->id' " );
                  $data=mysqli_fetch_object($sqlcmd);
                  echo "$data->totlsum"; //$data->totlsum
                }
                ?>
              </td>
              <td><?php  
              $rslt = mysqli_query($con,"SELECT a.* FROM `dolr_paymnt_rqst_aprvl` a ,`dolr_paymnt_rqst` b WHERE b.`id`=a.`dolr_py_rqid` AND a.`dolr_py_rqid`='$id' order by id desc limit 1");
              $data=mysqli_fetch_object($rslt);
              $holdstatus=$data->holdonstatus;
              if($holdstatus=='1'){ ?>                
                <button class="btn btn-danger btn-xs"><b>On Hold</b></button>
              <?php }else{ 
                $aprv=$data->aprvr_stg;
                 if($aprv=='0'){ ?>
                <button class="btn btn-link btn-xs"><b>Raised</b></button>
            <?php  } 
             if($aprv=='1'){ ?>
                <button class="btn btn-info btn-xs"><b>Passed</b></button>
            <?php  } 
             if($aprv=='2'){ ?>
                <button class="btn btn-primary btn-xs"><b>Passed</b></button>
              <?php } 
               if($aprv=='3'){ ?>
                <button class="btn btn-success btn-xs"><b>Approved</b></button>
             <?php  } 
              } ?>
                </td>
              <td>

                <?php $aprvstg=$fetch->aprvstg;  $created_by=$fetch->created_by; if( $aprvstg=='0' && $created_by==$sessionid ){?>
                <a href="dolrpayrq.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
              <?php } ?>
                <a href="viewdolrpayrq.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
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
                                    
                                    <div class="tab-pane fade" id="tab-primary-3">
<div class="table-responsive">
              <table id="dollartbl" class="table table-striped table-hover table-bordered" width="100%">
                  <thead>
                      <tr> 
                          <th>Sl.No.</th>
                          <th>Date</th>
                          <th>Order No.</th>
                          <th>Request No.</th>
                          <th>Work Type</th>
                          <th>Request By</th>
                          <th>Receive Person</th>
                          <th>Against</th>
                          <th>Amount</th>
                          <th>Status</th>
                          <th>Operations</th>
                      </tr> 
                  </thead>
                  <tbody>
<?php
  $result = mysqli_query($con,"SELECT x.* , y.`name` , y.`secname` , z.`fullname` , a.`ordr_no` FROM `dolr_paymnt_rqst` x,`dolr_head` y,`mstr_emp` z,`dolr_ordr_gnrt` a WHERE y.`id`=x.`rcvprsn` AND z.`id`=x.`created_by` and x.`status`='1' and a.`id`=x.`odrno` AND  ((x.`aprvstg`= '0' AND x.`aprvrnm`=$sessionid AND x.`holdstatus`='1') || (x.`aprvstg`= '1' AND x.`aprvrnm`='$sessionid' AND x.`holdstatus`='1' ) || (x.`aprvstg`= '2' AND x.`aprvrnm`='$sessionid'  AND x.`holdstatus`='1')) ORDER BY id DESC");
  $total_results = mysqli_num_rows($result); 
        $st=1;
        while($fetch=mysqli_fetch_object($result))  
        { $id=$fetch->id; ?>
          <tr>
              <td><?php  echo $st; ?></td>
              <td><?php  echo $fetch->entrydate; ?></td>
              <td><?php  echo $fetch->ordr_no; ?></td>
              <td><?php  echo $fetch->reqno; ?></td>
              <td><?php  echo $fetch->wrktp; ?></td>
              <td><?php  echo $fetch->fullname; ?></td>
              <td><?php  echo $fetch->name." ".$fetch->secname; ?></td>
              <td><?php  echo $fetch->agnst; ?></td>
              <td>
<?php
                if($fetch->agnst=='order'){ 
                  $sqlcmd=mysqli_query($con,"SELECT ordrrqst FROM `dolr_paymnt_rqst_orderdtl` WHERE dolr_py_rqid='$fetch->id' " );
                 //  $fetch->id SELECT ordrrqst FROM `dolr_paymnt_rqst_orderdtl` WHERE dolr_py_rqid='2'
                  $data=mysqli_fetch_object($sqlcmd);
                  echo "$data->ordrrqst";
                }else{
                  $sqlcmd=mysqli_query($con,"SELECT totlsum FROM `dolr_paymnt_rqst_coltndtl` WHERE dolr_py_rqid='$fetch->id' " );
                  $data=mysqli_fetch_object($sqlcmd);
                  echo "$data->totlsum"; //$data->totlsum
                }
                ?>
              </td>
              <td><?php  
              $rslt = mysqli_query($con,"SELECT a.* FROM `dolr_paymnt_rqst_aprvl` a ,`dolr_paymnt_rqst` b WHERE b.`id`=a.`dolr_py_rqid` AND a.`dolr_py_rqid`='$id' order by id desc limit 1");
              $data=mysqli_fetch_object($rslt);
              $holdstatus=$data->holdonstatus;
              if($holdstatus=='1'){ ?>                
                <button class="btn btn-danger btn-xs"><b>On Hold</b></button>
              <?php }else{ 
                $aprv=$data->aprvr_stg;
                 if($aprv=='0'){ ?>
                <button class="btn btn-link btn-xs"><b>Raised</b></button>
            <?php  } 
             if($aprv=='1'){ ?>
                <button class="btn btn-info btn-xs"><b>Passed</b></button>
            <?php  } 
             if($aprv=='2'){ ?>
                <button class="btn btn-primary btn-xs"><b>Passed</b></button>
              <?php } 
               if($aprv=='3'){ ?>
                <button class="btn btn-success btn-xs"><b>Approved</b></button>
             <?php  } 
              } ?>
                </td>
              <td>

                <?php $aprvstg=$fetch->aprvstg;  $created_by=$fetch->created_by; if( $aprvstg=='0' && $created_by==$sessionid ){?>
                <a href="dolrpayrq.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
              <?php } ?>
                <a href="viewdolrpayrq.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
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



<?php require_once('../../footer.php'); ?>



   </div>

<!-- /#wrapper -->

 <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>
        <!-- Custom Theme JavaScript -->     
        <script src="../../js/startmin.js"></script>
</body>

</html>