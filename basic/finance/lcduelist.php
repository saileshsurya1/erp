<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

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
	  $('#dlrtbl').DataTable({
		"pagingType": "simple_numbers"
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
    $('#dollartbl,#myhold,#myreq,#mypend').DataTable({
    "pagingType": "simple_numbers"
    });
  });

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
                        <h4 class="page-header">LC Due List</h4>
                        <?php $sessionid=$_SESSION['ERP_SESS_ID'];?>
                    </div>
                    <!-- /.col-lg-12 -->
            </div>
            <div class ="row">
        <div class="col-lg-12">
          <div class="panel panel-default">
            <div class="panel-heading" style="height: 50px;">
                <div class="col-lg-4">&nbsp;</div>
                <div class="col-lg-8">
                  <table>
                    <form>
                      <tr>
                          <td style="text-align:left;" width="15%">
                              <h5>From Date</h5>
                          </td>
                          <td style="text-align:center;" width="35%">                
                              <div class="input-group"  id='datepicker1'>
                              <input type="text" name="fdt" id="fdt" class="form-control" value="<?php if (isset($_GET['fdt'])){ $fdt = $_GET['fdt']; echo $fdt;  } ?>" placeholder="From Date" autocomplete="off" required>
                              <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                              </div>
                          </td>
                          <td style="text-align:center;" width="15%">
                              <h5>To Date</h5>
                          </td>
                          <td style="text-align:center;" width="35%">
                              <?php  ?>
                              <div class="input-group"  id='datepicker2'>
                              <input type="text" name="tdt" id="tdt" class="form-control" value="<?php if (isset($_GET['tdt'])){ $tdt = $_GET['tdt']; echo $tdt;  }?>" placeholder="To Date" autocomplete="off" required>
                              <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                              </div>
                          </td>
                          <td style="text-align:center;" width="5%"></td>
                          <td style="text-align:left;" width="5%">
                              <input type="submit" name="srcbtn" id="srcbtn" value="Search" class="btn btn-success" >
                          </td>
                      
                    </form>
                      <td width="95%"></td>
                    <td>
                    <?php 
                    if(isset($_GET['fdt']) || isset($_GET['tdt']))
                    { ?>                    
                      <form name='refresh' method='get'>
                      <?php // $id=$_GET['id']; ?>
                        <input type="submit" name="refresh" id="refresh" value="refresh" class="btn btn-primary">
                      </form>
                    </td>
                    <?php 
                    } ?>
                  </tr>
                  </table>
                </div>
            </div>
<?php 
  $todaydate = date("Y-m-d");
  $prsntdate=$todaydate;

  $whr = "";
// DATE Search ######    
if (isset($fdt) && isset($tdt))
{
  $fdt = $_GET['fdt'];
  $tdt = $_GET['tdt'];
  if($fdt !== "" && $tdt !== ""){
    $whr .= "AND x.`duedte` >= '" . $fdt . "' AND x.`duedte` <= '" . $tdt . "'";
    $prsntdate=$fdt;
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
                                          <a href="#tab-primary-1" data-toggle="tab">
                                            <?php
                                            $result = mysqli_query($con,"SELECT x.*, y.`organisation`,c.`lcnum`, z.`bnkname`, z.`accnum`, a.`supplier_name` FROM `fin_lcasgn_stmt` x,`prj_organisation` y,`fin_lce` c ,`fin_bank` z,`prj_supplier` a WHERE x.`orgid`=y.`id`  ".$whr." AND x.`lcnumid`=c.`id` AND x.`bnkid`=z.`id` AND x.`splrid`=a.`id` and x.`rcrdstatus`='0' ORDER BY x.`id` DESC");
                                            $total_results = mysqli_num_rows($result); ?>
                                            Live (<?php echo "$total_results"; ?>)
                                          </a>
                                        </li>
                                        <li>
                                          <a href="#tab-primary-99" data-toggle="tab">
                                          <?php
                                          $result = mysqli_query($con,"SELECT x.*, y.`organisation`,c.`lcnum`, z.`bnkname`, z.`accnum`, a.`supplier_name` FROM `fin_lcasgn_stmt` x,`prj_organisation` y,`fin_lce` c ,`fin_bank` z,`prj_supplier` a WHERE x.`orgid`=y.`id`  ".$whr." AND x.`lcnumid`=c.`id` AND x.`bnkid`=z.`id` AND x.`splrid`=a.`id` and x.`rcrdstatus`<>'0'  ORDER BY x.`id` DESC");
                                          $total_results = mysqli_num_rows($result); ?>
                                          Close (<?php echo "$total_results"; ?>)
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
                  $sqlqry=mysqli_query($con,"SELECT sum(x.`invcamnt`) as sumamnt FROM `fin_lcasgn_stmt` x,`prj_organisation` y,`fin_lce` c ,`fin_bank` z,`prj_supplier` a WHERE x.`orgid`=y.`id`  ".$whr." AND x.`lcnumid`=c.`id` AND x.`bnkid`=z.`id` AND x.`splrid`=a.`id` and x.`rcrdstatus`='0'");
                  //echo 
                  $fch=mysqli_fetch_object($sqlqry);
                  $totlrslt = mysqli_num_rows($sqlqry);
                  if($fch->sumamnt!=''){
                    $amnt=$fch->sumamnt;
                  }else{
                    $amnt=0;
                  }
                  ?>
                  <h5>Total Amount = <span style="color:blue"><b><?php echo $amnt; ?></b></span></h5>
                  <span style="float:right;margin-bottom: 10px;">
                    <form method="post" class="form-inline" action="lcduelistdwnlod.php">
                      <?php if($whr!=''){ ?>
                      <input type="hidden" name="fdt" value="<?php echo $fdt; ?>">
                      <input type="hidden" name="tdt" value="<?php echo $tdt; ?>">
                      <?php } ?>
                      <input type="hidden" name="live" value="live">
                      <input type="submit" name="smtdown_treport" value="Download List" class="btn btn-primary btn-xs">
                    </form>
                  </span>
              </div>
              <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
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
        $result = mysqli_query($con,"SELECT x.*, y.`organisation`,c.`lcnum`, z.`bnkname`, z.`accnum`, a.`supplier_name` FROM `fin_lcasgn_stmt` x,`prj_organisation` y,`fin_lce` c ,`fin_bank` z,`prj_supplier` a WHERE x.`orgid`=y.`id`  ".$whr." AND x.`lcnumid`=c.`id` AND x.`bnkid`=z.`id` AND x.`splrid`=a.`id` and x.`rcrdstatus`='0' ORDER BY x.`duedte` DESC");
        $total_results = mysqli_num_rows($result); 
        $st=1;
        while($fetch=mysqli_fetch_object($result))
        { $id=$fetch->id; ?>
          <tr>
              <td><?php  echo $st; ?></td>
              <td><?php  echo $fetch->organisation; ?></td>
              <td><?php  echo $fetch->invcno; ?></td>
              <td><?php  $duedte=$fetch->duedte; echo $fetch->duedte; ?></td>
              <td><?php  $invcdt=$fetch->invcdt; echo $invcdt; ?></td>
              <td><?php  echo $fetch->invcamnt; ?></td>
              <td><?php  echo $fetch->supplier_name; ?></td>
              <td><?php  echo $fetch->lcnum; ?></td>  
              <td><?php  echo $fetch->cday; ?></td>
              <td>
                <?php
                if($fetch->rcrdstatus=='0'){
                  if($duedte < $prsntdate){
                    echo "<span style=color:red><b>OVERDUE</b></span>";
                  }else{
                    echo "<span style=color:blue><b>LIVE</b></span>";
                  }
                }else{
                  if($fetch->rcrdstatus=='1'){
                    echo "Complete";
                  }else{
                    echo "Closed";
                  }
                } ?>
              </td>
              <td>
                <a href="lcduelistview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                <?php if($fetch->rcrdstatus=='0' && $fetch->created_by==$sessionid){ ?>
                     <a href="lcduelistview.php?id=<?php echo $fetch->id; ?>&stts=<?php echo $fetch->rcrdstatus; ?>" style="text-decoration:none;" class="btn btn-info btn-xs"><b>Update Status</b></a>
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
    $sqlqry=mysqli_query($con,"SELECT sum(x.`invcamnt`) as sumamnt FROM `fin_lcasgn_stmt` x,`prj_organisation` y,`fin_lce` c ,`fin_bank` z,`prj_supplier` a WHERE x.`orgid`=y.`id`  ".$whr." AND x.`lcnumid`=c.`id` AND x.`bnkid`=z.`id` AND x.`splrid`=a.`id` AND x.`rcrdstatus`<>'0' ORDER BY x.`duedte` DESC");
    $fch=mysqli_fetch_object($sqlqry);
    $totlrslt = mysqli_num_rows($sqlqry);
    if($fch->sumamnt!=''){
      $amnt=$fch->sumamnt;
    }else{
      $amnt=0;
    }
    ?>
    <h5>Total Amount = <span style="color:blue"><b><?php echo $amnt; ?></b></span></h5>
    <span style="float:right;margin-bottom: 10px;">
      <form method="post" class="form-inline" action="lcduelistdwnlod.php">
        <?php if($whr!=''){ ?>
          <input type="hidden" name="fdt" value="<?php echo $fdt; ?>">
          <input type="hidden" name="tdt" value="<?php echo $tdt; ?>">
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
  $result = mysqli_query($con,"SELECT x.*, y.`organisation`,c.`lcnum`, z.`bnkname`, z.`accnum`, a.`supplier_name` FROM `fin_lcasgn_stmt` x,`prj_organisation` y,`fin_lce` c ,`fin_bank` z,`prj_supplier` a WHERE x.`orgid`=y.`id`  ".$whr." AND x.`lcnumid`=c.`id` AND x.`bnkid`=z.`id` AND x.`splrid`=a.`id` AND x.`rcrdstatus`<>'0' ORDER BY x.`duedte` DESC");
  
        $st=1;
        while($fetch=mysqli_fetch_object($result))
        { 
          $id=$fetch->id; ?>
          <tr>
              <td><?php  echo $st; ?></td>
              <td><?php  echo $fetch->organisation; ?></td>
              <td><?php  echo $fetch->invcno; ?></td>
              <td><?php  $duedte=$fetch->duedte; echo $fetch->duedte; ?></td>
              <td><?php  echo $fetch->invcdt; ?></td>
              <td><?php  echo $fetch->invcamnt; ?></td>
              <td><?php  echo $fetch->supplier_name; ?></td>
              <td><?php  echo $fetch->lcnum; ?></td>  
              <td><?php  echo $fetch->cday; ?></td>
              <td>
                <?php
                if($fetch->rcrdstatus=='0'){
                  if($duedte < $prsntdate){
                    echo "<span style=color:red><b>OVERDUE</b></span>";
                  }else{
                    echo "<span style=color:blue><b>LIVE</b></span>";
                  }
                }else{
                  if($fetch->rcrdstatus=='1'){
                    echo "<span style=color:green><b>Complete</b></span>";
                  }else{
                    echo "<span style=color:brown><b>Closed</b></span>";
                  }
                } ?>
              </td>
              <td>
                <a href="lcduelistview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                <?php if($fetch->rcrdstatus=='0' && $fetch->created_by==$sessionid ){ ?>
                     <a href="lcduelistview.php?id=<?php echo $fetch->id; ?>&stts=<?php echo $fetch->rcrdstatus; ?>" style="text-decoration:none;" class="btn btn-info btn-xs"><b>Update Status</b></a>
                <?php } ?>
               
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