<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); 

$first_approver=array('802','520'); //samarendrA

?>



<!-- 

::Page Nomenclature::



# Module Name: Finance Module <Module name for which is it used>

# Page Name: lcduelistview.php  <self page name>

# About Page: This page is used for lc add page.

        

# Creation By: Saheb sir <who created the page>

# Creation Date: 2021-08-02 <page creation date>



# Modification By: Sambit Kumar Pati, Trupti <who recently modified this page>

# Modification Date: 2021-08-31, 28/06/22 <page modification date>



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

<script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>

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

	  $('#dlrtbl, #myreq').DataTable({

      "pagingType": "simple_numbers"

    });

	});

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

    <?php require_once('../../header.php'); // include Header Portion ?>

    <?php require_once('../../menu.php'); // include Menu Portion ?>

  </nav>

  <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <h4 class="page-header alert-success p-3">LC Due List</h4>
                     <?php $sessionid=$_SESSION['ERP_SESS_ID'];?>
                  </div>
                  <!-- /.col-lg-12 -->
               </div>
               <div class ="row">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <div class="panel panel-default">
                        <div class="panel-heading clearfix">
                         <div class="panel-title pull-left"></div>
                         <div class="pull-right">
                            <form class="form-inline">
                                <div class="form-group">
                                  <label>From Date</label>
                                   <div class="input-group"  id='datepicker1'>
                                       <input type="text" name="fdt" id="fdt" class="form-control" value="<?php if (isset($_GET['fdt'])){ $fdt = $_GET['fdt']; echo $fdt;  } ?>" placeholder="From Date" autocomplete="off" required>
                                       <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                    </div>
                                </div>
                                <div class="form-group">
                                   <label>To Date</label>
                                     <?php  ?>
                                    <div class="input-group"  id='datepicker2'>
                                       <input type="text" name="tdt" id="tdt" class="form-control" value="<?php if (isset($_GET['tdt'])){ $tdt = $_GET['tdt']; echo $tdt;  }?>" placeholder="To Date" autocomplete="off" required>
                                       <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                    </div>
                                </div>
                                <input type="submit" name="srcbtn" id="srcbtn" value="Search" class="btn btn-success" >
                                 <?php 
                                    if(isset($_GET['fdt']) || isset($_GET['tdt']))
                                      { ?>                    
                                 <?php // $id=$_GET['id']; ?>
                                 <input type="button" onClick='javascript:location.href="lcduelist.php"' name="refresh" id="refresh" value="refresh" class="btn btn-primary">
                                 <?php 
                                    } ?>
                            </form>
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
                               //$whr .= "AND A.`duedte` >= '" . $fdt . "' AND A.`duedte` <= '" . $tdt . "'";
                               $whr .= "AND CAST(A.invcdt AS DATE) >= '" . $fdt . "' AND CAST(A.invcdt AS DATE) <= '" . $tdt . "' ";
                               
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
                                             $live_num=mysqli_query($con,"SELECT COUNT(A.id) AS live, sum(A.invcamnt) AS tot_live_amnt

                                                     FROM fin_lcasgn_dtls A INNER JOIN fin_lcasgn B ON A.lcasgnid = B.id

                                                     WHERE A.paid_status='0' AND (A.rcrdstatus='0' OR A.rcrdstatus='1') AND B.aprv_status = '2' AND A.aprv_status = '2' ".$whr."  ");

                                             $fch_live_num=mysqli_fetch_object($live_num);
                                             ?>
                                          Live (<?php echo $fch_live_num->live; ?>)
                                          </a>
                                       </li>
                                       <li>
                                          <a href="#tab-primary-99" data-toggle="tab">
                                          <?php
                                             $close_num=mysqli_query($con,"SELECT COUNT(A.id) AS close, sum(A.invcamnt) AS tot_close_amnt FROM fin_lcasgn_dtls A INNER JOIN fin_lcasgn B ON A.lcasgnid = B.id WHERE (A.paid_status='1' OR A.rcrdstatus='2') AND B.aprv_status = '2' AND A.aprv_status = '2' ".$whr." ");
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
                                             <span style="float:right;margin-bottom: 10px;">
                                                <form method="GET" class="form-inline" >
                                                   <?php if($whr!=''){ ?>
                                                   <input type="hidden" id="fdt" name="fdt" value="<?php echo $fdt; ?>">
                                                   <input type="hidden" id="tdt" name="tdt" value="<?php echo $tdt; ?>">
                                                   <?php } ?>
                                                   <input type="hidden" id="type_dwnld" name="live" value="live">
                                                    <button type="button" class="btn btn-warning btn-xs" title="Download LC Due Excel" onclick="downloadexcel_LC_Due('live')" style="float:right;margin:5px;">Download LC Due</button>

                                                </form>
                                             </span>
                                          </div>
                                          <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
                                             <thead>
                                                <tr>
                                                   <th>Sl. No.</th>
                                                   <th>Organisation</th>
                                                   <!--<th>Loan Type</th>-->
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
                                                   $live_result = mysqli_query($con,"SELECT A.*, B.splrid, B.cday, Org.organisation, Supl.supplier_name, LcName.lcnum, LcName.limits_type FROM fin_lcasgn_dtls A LEFT JOIN fin_lcasgn B ON A.lcasgnid = B.id LEFT JOIN prj_organisation Org ON B.orgid = Org.id LEFT JOIN prj_supplier Supl ON B.splrid = Supl.id LEFT JOIN fin_lce LcName ON B.lcnumid = LcName.id WHERE A.paid_status='0' AND (A.rcrdstatus='0' OR A.rcrdstatus='1') AND B.aprv_status = '2' AND A.aprv_status = '2' ".$whr." ORDER BY A.id DESC");
                                                   while( $fetch_live=mysqli_fetch_object($live_result) )
                                                   { 
                                                     $invc_no = mysqli_query($con,"SELECT * FROM prj_dispatch WHERE unique_id = '".$fetch_live->PO_uniq_id."' AND id='".$fetch_live->prj_dispatch_id."' order by `id` desc");
                                                     $data_invc_no=mysqli_fetch_object($invc_no);
                                                   ?>
                                                <tr>
                                                   <td><?php  echo $st; ?></td>
                                                   <td><?php  echo $fetch_live->organisation; ?></td>
                                                   <!--<td><?php  echo $fetch_live->limits_type; ?></td>-->
                                                   <td>
                                                      <?php  
                                                         echo $data_invc_no->inv_no; 
                                                         ?>
                                                   </td>
                                                   <td>
                                                      <?php  
                                                         $duedte= date('Y-m-d', strtotime($data_invc_no->invc_dte. ' + '.$fetch_live->cday.' days'));echo $duedte; 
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
                                                           if($duedte < date('Y-m-d'))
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
                                                <form method="GET" class="form-inline">
                                                   <?php if($whr!=''){ ?>
                                                   <input type="hidden" name="fdt" id="fdt" value="<?php echo $fdt; ?>">
                                                   <input type="hidden" name="tdt" id="tdt" value="<?php echo $tdt; ?>">
                                                   <?php } ?>
                                                   <input type="hidden" id="type_dwnld" name="close" value="close">
                                                   <button type="button" class="btn btn-warning btn-xs" title="Download LC Due Excel" onclick="downloadexcel_LC_Due('close')" style="float:right;margin:5px;">Download LC Due</button>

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
                                                   $close_result = mysqli_query($con,"SELECT A.*, B.splrid, B.cday, Org.organisation, Supl.supplier_name, LcName.lcnum, LcName.limits_type
                                                             FROM fin_lcasgn_dtls A
                                                             LEFT JOIN fin_lcasgn B ON A.lcasgnid = B.id
                                                             LEFT JOIN prj_organisation Org ON B.orgid = Org.id
                                                             LEFT JOIN prj_supplier Supl ON B.splrid = Supl.id
                                                             LEFT JOIN fin_lce LcName ON B.lcnumid = LcName.id
                                                             WHERE (A.paid_status='1' OR A.rcrdstatus='2') AND B.aprv_status = '2' ".$whr."
                                                             ORDER BY A.id DESC");
                                                   $st=1;
                                                   while($fetch_close=mysqli_fetch_object($close_result))
                                                   { 
                                                     $id=$fetch_close->id; 
                                                     $invc_no = mysqli_query($con,"SELECT * FROM prj_dispatch WHERE unique_id = '".$fetch_close->PO_uniq_id."' AND id='".$fetch_close->prj_dispatch_id."' order by `id` desc");
                                                     $data_invc_no=mysqli_fetch_object($invc_no);
                                                     ?>
                                                <tr>
                                                   <td><?php  echo $st; ?></td>
                                                   <td><?php  echo $fetch_close->organisation; ?></td>
                                                   <td><?php  echo $data_invc_no->inv_no; ?></td>
                                                   <td><?php  $duedte= date('Y-m-d', strtotime($data_invc_no->invc_dte. ' + '.$fetch_close->cday.' days'));echo $duedte;  ?></td>
                                                   <td><?php  echo date('d-m-Y', strtotime($data_invc_no->invc_dte))?></td>
                                                   <td><?php  echo $fetch_close->invcamnt; ?></td>
                                                   <td><?php  echo $fetch_close->supplier_name; ?></td>
                                                   <td><?php  echo $fetch_close->lcnum; ?></td>
                                                   <td><?php  echo $fetch_close->cday; ?></td>
                                                   <td>
                                                      <?php
                                                         if($fetch_close->rcrdstatus=='0'){
                                                           if($duedte < date('Y-m-d')){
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
               </div>
               <!-- /row ends here -->
            </section>
         </div>

 <!-- /#page-wrapper -->

 <?php require_once('../../footer.php'); ?>

</div>
<script type="text/javascript">
function downloadexcel_LC_Due(type_downld) {
    // Get from and to dates
    var fdt = "<?php echo isset($_GET['fdt']) ? $_GET['fdt'] : ''; ?>";
    var tdt = "<?php echo isset($_GET['tdt']) ? $_GET['tdt'] : ''; ?>";

    // Build URL for download
    var url = "<?php echo SITE_URL; ?>/basic/finance/LC_Processing/lcduelistdwnlod.php";
    url += "?type_downld=" + encodeURIComponent(type_downld);
    if (fdt) url += "&fdt=" + encodeURIComponent(fdt);
    if (tdt) url += "&tdt=" + encodeURIComponent(tdt);

    // Redirect to trigger file download
    window.location.href = url;
}
</script>


<!-- /#wrapper -->

<!-- Metis Menu Plugin JavaScript -->

<script src="../../js/metisMenu.min.js"></script>

<!-- Custom Theme JavaScript -->   

<script src="../../js/startmin.js"></script>

</body>

</html>