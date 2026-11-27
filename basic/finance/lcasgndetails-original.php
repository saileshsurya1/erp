<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<!-- 
::Page Nomenclature::

# Module Name: Finance Module <Module name for which is it used>
# Page Name: lcentryist.php <self page name>
# About Page: This page is used for lc listing addition page.
# Creation By: Sambit Kumar Pati <who created the page>
# Creation Date: 2021-09-08 <page creation date>
# Modification By:  <who recently modified this page>
# Modification Date:  <page modification date>
# Linked Page(s): lcentry.php,   <pages name that link with this page>
# Database Tables: fin_lce, fin_lcr, prj_supplier, prj_organisation, fin_bank, mstr_emp <tables name that link with this page>

-->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>LC Assigment : Suryam Group</title>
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
                        <h4 class="page-header">LC Assigment Detail List</h4>
                        <?php $sessionid=$_SESSION['ERP_SESS_ID'];?>

<?php
if(isset($_GET['bnkid']) && isset($_GET['orgid']) && isset($_GET['lcid']) ){
  $bnkid=$_GET['bnkid'];
  $orgid=$_GET['orgid'];
  $lcid=$_GET['lcid'];

}else{
  $bnkid=0;
  $orgid=0;
  $lcid=0;
} ?>
                    </div>
                    <!-- /.col-lg-12 -->
            </div>
            <div class ="row">
        <div class="col-lg-12">
          <div class="panel panel-default">
    <div class="panel-body">
        <!-- uy -->
        
                            <div class="panel-heading clearfix">
                            </div>
                            <div class="panel-body">
                                <div class="tab-content">
                                    <div class="tab-pane fade in active" id="tab-primary-1">
<label>LC Amount : </label>
<?php 
  $result = mysqli_query($con,"SELECT lcamnt FROM `fin_lcasgn_stmt` WHERE `orgid`='$orgid' AND bnkid='$bnkid' AND lcnumid='$lcid' ORDER BY id DESC");
  $dta=mysqli_fetch_object($result);
  $lcamnt=$dta->lcamnt;
  echo $lcamnt;
?><br>

              
                <label>Supplier : </label>
<?php 
  $result = mysqli_query($con,"SELECT a.`supplier_name` FROM `fin_lcasgn_stmt` x ,`prj_supplier` a WHERE x.`orgid`='$orgid' and x.`bnkid`='$bnkid' and x.`lcnumid`='$lcid' and x.`splrid`=a.`id`");
  $dta=mysqli_fetch_object($result);
  $supplier_name=$dta->supplier_name;
  echo $supplier_name;
?>

              <br><br>
              <table  class="table table-striped table-hover table-bordered" width="100%">
                  <thead>
                      <tr> 
                          <th>Sl.No.</th>
                          <th>Date</th>
                          <th>Particulars</th>
                          <th>Invoiced</th>
                          <th>LC Balance</th>
                          <th>Paid</th>
                          <th>Pay Balance</th>
                          
                      </tr> 
                  </thead>
                  <tbody>
<?php
        $result = mysqli_query($con,"SELECT * FROM `fin_lcasgn_stmt` WHERE `orgid`='$orgid' AND `bnkid`='$bnkid' and `lcnumid`='$lcid' ORDER BY `id` DESC");
        $total_results = mysqli_num_rows($result); // df
        $st=1;
        $pyblc=0;
        $lcpaid=0;
        $lcbal=$lcamnt;
        $ttlinvc=0;
        $ttlpaid=0;
        while($fetch=mysqli_fetch_object($result))
        { $id=$fetch->id; ?>
        <tr>
            <td><?php echo $st; ?></td>
            <td><?php echo $fetch->invcdt; ?></td>
            <td><?php echo $fetch->invcno; ?></td>
            <td><?php $invcamnt=$fetch->invcamnt; echo $invcamnt; $ttlinvc=$ttlinvc+$invcamnt;?></td>
            <td><?php $lcbal=$lcbal-$invcamnt; echo $lcbal; ?></td>
            <td><?php $lcpaid=0; echo $lcpaid; $ttlpaid=$ttlpaid+$lcpaid; ?></td>
            <td><?php $pyblc=$pyblc+$invcamnt-$lcpaid; echo $pyblc; ?></td>
        </tr>
          <?php
          $st++;
        } // Error Message For Record Not Found. ?>
      </tbody>
      <tfoot>
        <th colspan="3">Total</th>
        <th><?php echo $ttlinvc; ?></th>
        <th></th>
        <th><?php echo $ttlpaid; ?></th>
        <th></th>
      </tfoot>
  </table>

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