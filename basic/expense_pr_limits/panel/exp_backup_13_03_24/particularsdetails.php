<?php require_once('../../auth.php'); ?>
<?php require_once('../../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../../config.php'); ?>
<!-- 
::Page Nomenclature::
# Module Name: Finance Module <Module name for which is it used>
# Page Name: lcduelistview.php  <self page name>
# About Page: This page is used for lc add page.
# Creation By: Sambit Kumar Pati <who created the page>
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
  <title>Expense Particular Head Statement: Suryam Group</title>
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
<!-- HTML5 Shim AND Respond.js IE8 support of HTML5 elements AND media queries -->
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
  <!-- DATETIMEPICKER CDNs -->
<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
<link rel="stylesheet" href=
"https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
<!-- DATETIMEPICKER CDNs -->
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
<script>
  $(document).ready(function(){
    //Pagination numbers
  });
  $(function()
  {
    $('#datepicker1, #datepicker2').datetimepicker({
    format:'YYYY-MM-DD',
  });
  });
</script>

<script type="text/javascript">
  function gethdlist(vall)
  {
    var org = $("#org").val();
    var fdt=$("#fdt").val();
    var tdt=$("#tdt").val();
    var prid=$("#prid").val();
    var srchbox=$("#srchbox").val(); 
    var todaysdate=$("#todaysdate").val();
    if(fdt > todaysdate || tdt > todaysdate){
      //$('#rcrds').fadeOut('fast');
      $("#fdt").val(fdt);
      $("#tdt").val(tdt);
      alert("dates given are greater than present date \n\n (So, no changes in report)");
    }else if(fdt > tdt){
      //$('#rcrds').fadeOut('fast');
      $("#fdt").val(fdt);
      $("#tdt").val(tdt);
      alert("from date is greater than to date \n\n (So, no changes in report)");
    }else{
      if(org != '' && org!=0){
          if(srchbox != '' && fdt != '' && tdt != '')
          {
            $('#rcrds').load('particularsdetails_inside.php?org='+org+'&fdt='+fdt+'&tdt='+tdt+'&prid='+prid+'&srchbox='+srchbox).fadeIn('fast');
            $("#fdt").val(fdt);
            $("#tdt").val(tdt);
            $("#srchbox").val(srchbox);
          }else if(srchbox != ''){
            $('#rcrds').load('particularsdetails_inside.php?org='+org+'&prid='+prid+'&srchbox='+srchbox).fadeIn('fast');
            $("#fdt").val(fdt);
            $("#tdt").val(tdt);
            $("#srchbox").val(srchbox);
          }else if( fdt != '' && tdt != ''){
            $('#rcrds').load('particularsdetails_inside.php?org='+org+'&prid='+prid+'&fdt='+fdt+'&tdt='+tdt).fadeIn('fast');
            $("#fdt").val(fdt);
            $("#tdt").val(tdt);
            $("#srchbox").val(srchbox);
          }
      }else{
        // $('#rcrds').fadeOut('fast');
        $("#fdt").val(fdt);
        $("#tdt").val(tdt);
        $("#srchbox").val(srchbox);
        alert("Choose Organisation !!!");
      }
    }


     
  }
  function mindMove()
  {
    var org = $("#org").val();
    gethdlist(org);
  }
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
                      <div class="col-lg-8">
                      <h4 class="page-header">Expense Particular Head Statement</h4>
                      </div>
                      <div class="col-lg-4">
                      <?php $sessionid=$_SESSION['ERP_SESS_ID'];
                            $todaydate = date("Y-m-d"); //today date
                            $firstdate = date('Y-m-01');
                            if (isset($_GET['fdt'])){
                              $fdt=$_GET['fdt'];
                              $tdt=$_GET['tdt'];
                            }else{
                              $fdt=$firstdate;
                              $tdt=$todaydate;
                            }
                            if(isset($_GET['org'])){
                              $org = $_GET['org'];
                            }
                            $prid=$_GET['prid']; // month first date ?>
                              <span style="float:right;margin-top:44px">
                                <?php 
                                if(isset($_GET['org']) && isset($_GET['fdt']) && isset($_GET['srchbx'])){ ?>
                                  <a href="exporghdstmt.php?org=<?php echo $org; ?>&fdt=<?php echo $fdt; ?>&tdt=<?php echo $tdt; ?>&srchbx=<?php $srchbx= $_GET['srchbx']; echo $srchbx; ?>"  class="btn btn-warning btn-xs" style="font-weight: bold;">BACK</a>
                                <?php }else if(isset($_GET['org']) && isset($_GET['fdt'])){ ?>
                                  <a href="exporghdstmt.php?org=<?php echo $org; ?>&fdt=<?php echo $fdt; ?>&tdt=<?php echo $tdt; ?>"  class="btn btn-warning btn-xs" style="font-weight: bold;">BACK</a>
                                <?php }else{ ?>
                                  <a href="exporghdstmt.php?org=<?php echo $org; ?>" class="btn btn-warning btn-xs" style="font-weight: bold;">BACK</a>
                                <?php } ?>
                              </span>
                            </div>
                    </div>
                    <!-- /.col-lg-12 -->
            </div>
            <div class ="row">
        <div class="col-lg-12">
          <div class="panel panel-default" style="border-color:darkcyan"><!-- border-width: thick; -->
            <div class="panel-heading" style="height:50px;background-color: darkcyan;color:white;">
                <div class="col-lg-3">
                     <select name="org" id="org" class="form-control" onchange="gethdlist(this.value)" style="border-radius:20px; background-color:BlanchedAlmond;color:brown;font-weight:bold">
                        <?php
                        if(isset($_GET['org'])){
                          $org = $_GET['org'];
                          $sqlamount=mysqli_query($con,"SELECT organisation FROM `prj_organisation` where id='$org'");
                          $fch=mysqli_fetch_object($sqlamount);
                          $totlrslt = mysqli_num_rows($sqlamount);
                          if($fch->organisation!=''){
                            $organisation=$fch->organisation;
                            echo "<option value='$org'>$organisation</option>";
                          }
                        } ?>
                        <option value="">---SELECT ORGANISATION---</option>
                        <?php
                        $sqll = mysqli_query($con,"SELECT * FROM `prj_organisation` WHERE status='1'") or die(mysqli_error($con));
                        while($rr = mysqli_fetch_object($sqll))
                        {
                          $ids = $rr->id;
                          $organisation = $rr->organisation; ?>
                          <option value="<?php echo $ids; ?>"><?php echo $organisation; ?></option>
                        <?php
                        } ?>
                    </select>
                </div>
                <div class="col-lg-9">
                  <table>
                    <tr>
                      <td style="text-align:left;">
                        <h5>From Date</h5>
                      </td>
                      <td  style="text-align:center;color:brown;">
                        <div class="input-group"  id='datepicker1' style="border-radius:50px">
                          <input type="text" name="fdt" id="fdt" class="form-control" value="<?php if (isset($_GET['fdt'])){ $fdt = $_GET['fdt']; echo $fdt;  }else{ echo $firstdate; } ?>" placeholder="From Date" autocomplete="off" required style="border-radius:30px">
                          <span class="input-group-addon"  style="border-top-right-radius:100px;border-bottom-right-radius:100px"><i class="fa fa-calendar"></i></span>
                        </div>
                      </td>
                      <td style="text-align:center;">
                          <h5>To Date</h5>
                      </td>
                      <td  style="text-align:center;color:brown;">
                          <div class="input-group" id='datepicker2' style="border-radius:50px">
                            <input type="text" name="tdt" id="tdt" class="form-control" value="<?php if (isset($_GET['tdt'])){ $tdt = $_GET['tdt']; echo $tdt; }else{ echo $todaydate; }?>" placeholder="To Date" autocomplete="off" required style="border-radius:30px">
                            <span class="input-group-addon"  style="border-top-right-radius:100px;border-bottom-right-radius:100px"><i class="fa fa-calendar"></i></span>
                          </div>
                          <input type="hidden" name="prid" id="prid" class="form-control" value="<?php if (isset($_GET['prid'])){ $prid = $_GET['prid']; echo $prid;  } ?>" autocomplete="off" required>
                      </td>
                      <td style="text-align:left;" width="5%">
                        <input type="hidden" name="todaysdate" id="todaysdate" value="<?php $todaysdate = date("Y-m-d"); echo $todaysdate;  ?>" class="form-control">
                          <button onclick="mindMove()" class="btn btn-primary btn-xs" style="font-weight: bold;margin-left:10px; background-color: BlanchedAlmond;color:brown;border-radius:10px;">Search</button>
                      </td>
                      <td style="text-align:center;padding-left:3px">
                            <input type="text" name="srchbox" id="srchbox" value="<?php if(isset($_GET['srchbox'])){ $srchbox = $_GET['srchbox']; echo $srchbox; } ?>" class="form-control" placeholder="type search" autocomplete="off" onkeyup="mindMove()">
                          </td>
                    </tr>
                  </table>
                </div>
            </div>
<div id="rcrds">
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
$(document).ready(function () {
    loadmypage();
  });

function loadmypage()
{
  var org = $("#org").val();
  var fdt=$("#fdt").val();
  var tdt=$("#tdt").val();
  var prid=$("#prid").val();
  if(org != '' && org!=0){
        if(fdt != '' && tdt != '')
        {
          $('#rcrds').load('particularsdetails_inside.php?org='+org+'&fdt='+fdt+'&tdt='+tdt+'&prid='+prid).fadeIn('fast');
          $("#fdt").val(fdt);
          $("#tdt").val(tdt);
        }else{
          $('#rcrds').load('particularsdetails_inside.php?org='+org+'&prid='+prid).fadeOut('fast');
          $("#fdt").val(fdt);
          $("#tdt").val(tdt);
        }
    }else{
      $('#rcrds').load('particularsdetails_inside.php?org='+org+'&prid='+prid).fadeOut('fast');
      $("#fdt").val(fdt);
      $("#tdt").val(tdt);
      alert("Choose Organisation !!!");
    }
} 
</script>
<!-- /#wrapper -->
<!-- Metis Menu Plugin JavaScript -->
<script src="../../js/metisMenu.min.js"></script>
<!-- Custom Theme JavaScript -->
<script src="../../js/startmin.js"></script>
</body>
</html>