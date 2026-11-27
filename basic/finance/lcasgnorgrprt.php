<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<!-- 
::Page Nomenclature::
# Module Name: Finance Module <Module name for which is it used>
# Page Name: lcasgnorgprt.php <self page name>
# About Page: This page is used for lc assign report addition page.
# Creation By: Sambit Kumar Pati <who created the page>
# Creation Date: 2021-10-11 <page creation date>
# Modification By:  <who recently modified this page>
# Modification Date:  <page modification date>
# Linked Page(s): lcasgnorgprt.php,lcasgndetails.php   <pages name that link with this page>
# Database Tables: fin_lce, fin_lcr, prj_supplier, prj_organisation, fin_bank, mstr_emp <tables name that link with this page>
-->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>LC Assignment : Suryam Group</title>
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
</script>
</head>
<body>
   <div id="wrapper">
    <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
     <?php require_once('../header.php'); // include Header Portion ?>
     <?php require_once('../menu.php'); // include Menu Portion    ?>
    </nav>
        <div id="page-wrapper">
            <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">LC Assignment Statement List</h4>
                        <?php $sessionid=$_SESSION['ERP_SESS_ID']; ?>
                    </div>
                    <!-- /.col-lg-12 -->
            </div>
            <div class ="row">
        <div class="col-lg-12">
          <div class="panel panel-default">
            <div class="panel-heading" style="height: 40px;">
            </div>
    <div class="panel-body">
        <!-- uy -->
        <div class="panel tabbed-panel panel-primary">
                            <div class="panel-heading clearfix">
                                <div style="margin-left:20px;">
                                    <ul class="nav nav-tabs" style="font-weight: bold">
                        <li class="active"><a href="#tab-primary-1" data-toggle="tab">
                            <?php
                              $result = mysqli_query($con,"SELECT x.*, z.`bnkname`, z.`accnum`, y.`organisation`, a.`supplier_name`,b.`fullname` FROM `fin_lcasgn` x,`prj_organisation` y,`fin_bank` z,`prj_supplier` a,`mstr_emp` b WHERE x.`orgid`=y.`id` AND x.`bnkid`=z.`id` AND x.`splrid`=a.`id` AND x.`created_by`=b.`id` AND x.`status`='1'");
                              $total_results = mysqli_num_rows($result); ?>
                              All (<?php echo "$total_results"?>)</a>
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
                          <th>Sl. No.</th>
                          <th>Organisation</th>
                          <th>Bank</th>
                          <th>A/C No.</th>
                          <th>LIMIT</th>
                          <th>USED</th>
                          <th>Balance</th>
                          <th>Details</th>
                      </tr> 
                  </thead>
                  <tbody>
<?php
        $result = mysqli_query($con,"SELECT DISTINCT x.*, z.`bnkname`, z.`accnum`,y.`organisation` FROM `fin_lclimit` x,`fin_bank` z,`prj_organisation` y WHERE x.`bnk`=z.`id` and x.`status`='1' AND x.`orgid`=y.`id` group by x.`bnk` ORDER BY x.`id` DESC ");
        $total_results = mysqli_num_rows($result); // df
        $st=1;
        while($fetch=mysqli_fetch_object($result))
        { //  $id=$fetch->id; ?>
          <tr>
              <td><?php echo $st; ?></td>
              <td><?php echo $fetch->organisation; ?></td>
              <td><?php echo $fetch->bnkname;// echo $fetch->lcisuedt; ?></td>
              <td><?php echo $fetch->accnum; ?></td>
              <td><?php echo $fetch->lmt; ?></td>
              <td>
                
                <?php
                    $usedshow=0;
                    $rsltusd = mysqli_query($con,"SELECT sum(invcamnt) AS suminvcamnt FROM `fin_lcasgn_stmt` WHERE `orgid`='$fetch->orgid' AND `bnkid`='$fetch->bnk' AND typ='invc' ");
                    $fthusd=mysqli_fetch_object($rsltusd);
                    $used=$fthusd->suminvcamnt;
                    if($used!=''){
                      $usedshow=$used;
                    }


                    $paidshow=0;
                    $rsltpaid = mysqli_query($con,"SELECT sum(invcamnt) AS paidsum FROM `fin_lcasgn_stmt` WHERE `orgid`='$fetch->orgid' AND `bnkid`='$fetch->bnk' AND typ<>'invc' ");
                    $fthpaid=mysqli_fetch_object($rsltpaid);
                    $paid=$fthpaid->paidsum;
                    if($paid!=''){
                      $paidshow=$paid;
                    }

                    $amount=0;
                    $resultamount = mysqli_query($con,"SELECT DISTINCT `lcnumid` , `lcamnt`  FROM `fin_lcasgn_stmt` WHERE `bnkid`='$fetch->bnk' and `orgid`='$fetch->orgid' ORDER BY `invcdt` DESC");
                    $total_results = mysqli_num_rows($resultamount); // df
                    $st=1;
                    if($total_results>0){
                      $ttllimitused=0;
                      while($fetchamount=mysqli_fetch_object($resultamount))
                      {
                        $amnt=$fetchamount->lcamnt;
                        $amount=$amount+$amnt;
                      }
                    }

                    $lcbal=$amount-$used;
                    if($usedshow==$paidshow){
                      $limitused=$amount-$paidshow-$lcbal;
                    }else{
                      $limitused=$amount-$paidshow;
                    }
                    echo $limitused; ?>
              </td>
              <td>
                
                <?php  
                if(isset($_GET['bnkid'])){
                $bnkid=$_GET['bnkid'];
                }  //accnum
                $resultbalance = mysqli_query($con,"SELECT lmt FROM `fin_lclimit` WHERE  `orgid`='$fetch->orgid' AND `bnk`='$fetch->bnk' AND `status`='1' ORDER BY `id` DESC");
                $total_results = mysqli_num_rows($resultbalance); // df
                if($total_results>0){
                $fetchbalance=mysqli_fetch_object($resultbalance);
                $lmt=$fetchbalance->lmt;
                }else{
                  $lmt=0;
                }
                $balnc=$lmt-$limitused;
                echo $balnc;
                ?>
              </td>
              <th>
                <a href="lcasgnoverview.php?bnkid=<?php echo $fetch->bnk; ?>&orgid=<?php echo $fetch->orgid; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>CLICK</b></a>
              </th>
          </tr>
          <?php 
          $st++;
        }  // Error Message For Record Not Found. ?>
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