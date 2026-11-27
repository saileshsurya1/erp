<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<!--
::Page Nomenclature::
# Module Name: Finance Module <Module name for which is it used>
# Page Name: lcasgnoverview.php <self page name>
# About Page: This page is used for LC listing addition page.
# Creation By: Sambit Kumar Pati <who created the page>
# Creation Date: 2021-09-08 <page creation date>
# Modification By:  <who recently modified this page>
# Modification Date:  <page modification date>
# Linked Page(s): lcasgnorgprt.php,lcasgndetails.php   <pages name that link with this page>
# Database Tables:  fin_bank , prj_organisation ,  fin_lclimit  , fin_lcasgn_stmt , fin_lcasgn <tables name that link with this page>
-->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>LC Assingment : Suryam Group</title>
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

<!-- DATETIMEPICKER CDNs -->
<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
<link rel="stylesheet" href=
"https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
<!-- DATETIMEPICKER CDNs -->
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

<?php
  if(isset($_GET['bnkid']) && isset($_GET['orgid'])){
 $bnkid=$_GET['bnkid'];
 $orgid=$_GET['orgid'];
}else{
  $bnkid='';
 $orgid='';
} ?>
   <div id="wrapper">
    <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
     <?php require_once('../header.php'); // include Header Portion ?>
     <?php require_once('../menu.php'); // include Menu Portion    ?>
    </nav>
        <div id="page-wrapper">
            <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">LC Assingment List</h4>
                        <?php $sessionid=$_SESSION['ERP_SESS_ID'];?>
                    </div>
                    <!-- /.col-lg-12 -->
            </div>
            <div class="row">
              <div class="col-lg-12">
             <span style="float:right;">
                         <a href="lcasgnorgrprt.php" class="btn btn-warning btn-xs" style="font-weight: bold;"> Back </a>
                     </span>             
             </div>
             <div class="col-lg-12">
                          
             </div>
           </div>
            <div class ="row">
        <div class="col-lg-12">
          <div class="panel panel-default">
            <div class="panel-heading" style="height: 50px;">
              <div class="col-lg-4">&nbsp;</div>
              <div class="col-lg-8">
              <form name='search' method='get'>
                <table>
                  <tr>
                    <?php //$amnttype='';
                     //$id=$_GET['id']; ?>                                     
                    <input type="hidden" name="bnkid" id="bnkid"  value="<?php echo $bnkid; ?>" class="form-control">
                    <input type="hidden" name="orgid" id="orgid"  value="<?php echo $orgid; ?>" class="form-control">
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
                <?php 
                  if(isset($_GET['fdt']) || isset($_GET['tdt']))
                  { ?>
                      <td width="95%"></td>
                      <td>
                        <form name='refresh' method='get'>
                          <?php // $id=$_GET['id']; ?>                                     
                          <input type="hidden" name="bnkid" id="bnkid"  value="<?php echo $bnkid; ?>" class="form-control">
                          <input type="hidden" name="orgid" id="orgid"  value="<?php echo $orgid; ?>" class="form-control">
                          <input type="submit" name="refresh" id="refresh" value="refresh" class="btn btn-primary">
                        </form>
                    </td>
                  <?php } ?>
                  </tr>
                </table>
              </div>
            </div>
    <div class="panel-body">
        <!-- uy -->
<?php
$whr = "";
// DATE Search ######    
if (isset($fdt) && isset($tdt))
{
  $fdt = $_GET['fdt'];
  $tdt = $_GET['tdt'];
  if($fdt !== "" && $tdt !== ""){
    $whr .= "AND `invcdt` >= '" . $fdt . "' AND `invcdt` <= '" . $tdt . "'";
  }
}




if(isset($_GET['bnkid']) && isset($_GET['orgid'])){
 $bnkid=$_GET['bnkid'];
 $orgid=$_GET['orgid'];
}else{
  $bnkid='';
 $orgid='';
}  ?>

<label>Bank :</label>
            <?php
            if(isset($_GET['bnkid'])){
             $bnkid=$_GET['bnkid'];
            }  //accnum
            $result = mysqli_query($con,"SELECT bnkname,accnum FROM `fin_bank` WHERE `id`='$bnkid' and `status`='1' ");
            $total_results = mysqli_num_rows($result); // df
            if($total_results>0){
             $fetch=mysqli_fetch_object($result);
             $bnkname=$fetch->bnkname;
             $accnum=$fetch->accnum;
            }else{
              $bnkname="NA";
              $accnum="NA";
            }
            echo $bnkname; ?>
<br>
<label>Account Number :</label>
            <?php echo $accnum; ?>
<br>
<label>Organisation :</label>
            <?php
            if(isset($_GET['orgid'])){
             $orgid=$_GET['orgid'];
             $result = mysqli_query($con,"SELECT organisation FROM `prj_organisation` WHERE `id`='$orgid' and `status`='1' ");
            $total_results = mysqli_num_rows($result); // df
            if($total_results>0){
             $fetch=mysqli_fetch_object($result);
             $organisation=$fetch->organisation;
            }else{
              $organisation="NA";
            }
            echo $organisation;
            } ?>

<br>
<label>LIMIT :</label>
            <?php  
                if(isset($_GET['bnkid'])){
                 $bnkid=$_GET['bnkid'];
                }  //accnum
                $result = mysqli_query($con,"SELECT lmt FROM `fin_lclimit` WHERE  `orgid`='$orgid' AND `bnk`='$bnkid' AND `status`='1' ORDER BY `id` DESC");
                $total_results = mysqli_num_rows($result); // df
                if($total_results>0){
                  $fetch=mysqli_fetch_object($result);
                  $lmt=$fetch->lmt;
                }else{
                  $lmt=0;
                }
                echo $lmt; 
            ?>
<br>
<label>Used :</label>
          <?php
          $usedshow=0;  
          $rsltusd = mysqli_query($con,"SELECT sum(invcamnt) AS suminvcamnt FROM `fin_lcasgn_stmt` WHERE `orgid`='$orgid' AND `bnkid`='$bnkid' AND typ='invc'  ".$whr." ");
          $fthusd=mysqli_fetch_object($rsltusd);
          $used=$fthusd->suminvcamnt;
          if($used!=''){
            $usedshow=$used;
          }


          $paidshow=0;   // 
          $rsltpaid = mysqli_query($con,"SELECT sum(invcamnt) AS paidsum FROM `fin_lcasgn_stmt` WHERE `orgid`='$orgid' AND `bnkid`='$bnkid' AND typ<>'invc'  ".$whr."");
          $fthpaid=mysqli_fetch_object($rsltpaid);
          $paid=$fthpaid->paidsum;
          if($paid!=''){
          $paidshow=$paid;
          }

          $amount=0;
          $result = mysqli_query($con,"SELECT DISTINCT `lcnumid` , `lcamnt`  FROM `fin_lcasgn_stmt` WHERE `bnkid`='$bnkid' and `orgid`='$orgid'  ".$whr." ORDER BY `invcdt` DESC");
          $total_results = mysqli_num_rows($result); // df
          $st=1;
          if($total_results>0){
            $ttllimitused=0;
            while($fetch=mysqli_fetch_object($result))
            {
              $amnt=$fetch->lcamnt;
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
<br>
<label>Balance :</label>
          <?php 
            $balnc=$lmt-$limitused;
            echo $balnc;
          ?>
<br><br>
        <div class="panel tabbed-panel panel-primary">
                            <div class="panel-heading clearfix">
                                <div style="margin-left:20px;">
                                    <ul class="nav nav-tabs" style="font-weight: bold">
                        <li class="active"><a href="#tab-primary-1" data-toggle="tab">
                            <?php
                              $result = mysqli_query($con,"SELECT DISTINCT x.`lcnumid`,y.`lcnum` FROM `fin_lcasgn_stmt` x ,fin_lce y WHERE x.`bnkid`='$bnkid' AND x.`orgid`='$orgid' AND x.`lcnumid`=y.`id` ORDER BY x.`id` DESC");
                              $total_results = mysqli_num_rows($result); ?>
                              All (<?php echo "$total_results"; ?>)</a>
                        </li>
                                  </ul>
                                </div>
                            </div>
                            <div class="panel-body">
                                <div class="tab-content">
                                    <div class="tab-pane fade in active" id="tab-primary-1">
            <div class="table-responsive">
              <table class="table table-striped table-hover table-bordered" width="100%">
                  <thead>
                      <tr> 
                          <th>Sl. No.</th>
                          <th>LC Number</th>
                          <th>Date</th>
                          <th>Amount</th>
                          <th>Used</th>
                          <th>LC Balance</th>
                          <th>Paid</th>
                          <th>Balance</th>
                          <th>Limit Used</th>
                          <th>Status</th>
                      </tr> 
                  </thead>
                  <tbody>
<?php
$whr = "";
// DATE Search ###### 

if (isset($fdt) && isset($tdt))
{
  $fdt = $_GET['fdt'];
  $tdt = $_GET['tdt'];
  if($fdt !== "" && $tdt !== ""){
    $whr .= "AND x.`invcdt` >= '" . $fdt . "' AND x.`invcdt` <= '" . $tdt . "'";
  }
}

         $result = mysqli_query($con,"SELECT DISTINCT x.`lcnumid` , y.`lcnum`,x.`lcamnt`  FROM `fin_lcasgn_stmt` x ,fin_lce y WHERE x.`bnkid`='$bnkid' and x.`orgid`='$orgid' and x.`lcnumid`=y.`id` ".$whr." ORDER BY x.`invcdt` DESC");
        $total_results = mysqli_num_rows($result); // 
        $st=1;
        if($total_results>0){
          $ttllimitused=0;
        while($fetch=mysqli_fetch_object($result))
        { //$id=$fetch->id; ?>
          <tr>
              <td><?php echo $st; ?></td>
              <td><?php echo $fetch->lcnum; ?></td>
              <td><?php       //  
              $rslt = mysqli_query($con,"SELECT `lcisuedt` FROM `fin_lcasgn`  WHERE lcnumid='$fetch->lcnumid'");
              $fth=mysqli_fetch_object($rslt);
              $lcdte=$fth->lcisuedt;
              echo $lcdte; ?></td>
              <td><?php $amount=$fetch->lcamnt; echo $amount; ?></td>
              <td><?php 
                  $usedshow=0;
                  $rsltusd = mysqli_query($con,"SELECT sum(invcamnt) as suminvcamnt FROM `fin_lcasgn_stmt` WHERE `orgid`='$orgid' AND `bnkid`='$bnkid' AND `lcnumid`='$fetch->lcnumid' and typ='invc'");
                  $fthusd=mysqli_fetch_object($rsltusd);
                  $used=$fthusd->suminvcamnt;
                  if($used!=''){
                        $usedshow=$used;
                      }
                  echo $usedshow; ?>
             </td>
              <td><?php 
                      $lcbal=$amount-$used;
                      echo $lcbal; 
                  ?>
              </td>
              <td>
              <?php 
                  $paidshow=0;
                  $rsltpaid = mysqli_query($con,"SELECT sum(invcamnt) as paidsum FROM `fin_lcasgn_stmt` WHERE `orgid`='$orgid' AND `bnkid`='$bnkid' AND `lcnumid`='$fetch->lcnumid' and typ<>'invc'");
                  $fthpaid=mysqli_fetch_object($rsltpaid);
                  $paid=$fthpaid->paidsum;
                  if($paid!=''){
                    $paidshow=$paid;
                  }
                  echo $paidshow; 
              ?>
              </td>
              <td><?php $balance=$used-$paidshow; echo $balance; ?></td>
              <td><?php if($usedshow==$paidshow){  
                        $limitused=$amount-$paidshow-$lcbal;
                        $ttllimitused=$ttllimitused+$limitused;
               }else{  
                        $limitused=$amount-$paidshow;
                        $ttllimitused=$ttllimitused+$limitused;
                } 
              echo $limitused; ?>
              </td>
              <th>
                <?php if($usedshow==$paidshow){ ?>
                      <a href="lcasgndetails.php?bnkid=<?php echo $bnkid; ?>&orgid=<?php echo $orgid; ?>&lcid=<?php echo $fetch->lcnumid; ?>" style="text-decoration:none;" class="btn btn-info btn-xs"><b>CLOSED</b></a>
                <?php }else{ ?>
                      <a href="lcasgndetails.php?bnkid=<?php echo $bnkid; ?>&orgid=<?php echo $orgid; ?>&lcid=<?php echo $fetch->lcnumid; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs"><b>LIVE</b>
                <?php } ?>
              </th>
          </tr>
          <?php
            $st++;
          }// Error Message For Record Not Found.  
        ?>
      </tbody>
      <tfoot>
        <tr><td colspan="8"><center><b>Total :</center></td><td><?php echo $ttllimitused; ?></td><td></td></tr>
      </tfoot>
    <?php }else{ ?>
      <tr>
            <th colspan="10">No Records Found...</th>
          </tr>
    <?php } ?>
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