<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>LC Assingment : Suryam Group</title>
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
  if(isset($_GET['bnkid']) && isset($_GET['orgid']))
  {
   $bnkid=$_GET['bnkid'];
   $orgid=$_GET['orgid'];
   $loan_type = $_GET['loan_type'];
 }
 else
 {
  $bnkid='';
  $orgid='';
  $loan_type = '';
}  
?>
<div id="wrapper">
  <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
   <?php require_once('../../header.php'); // include Header Portion ?>
   <?php require_once('../../menu.php'); // include Menu Portion    ?>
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
                     <input type="hidden" name="loan_type" id="loan_type"  value="<?php echo $loan_type; ?>" class="form-control">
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
                          <input type="hidden" name="loan_type" id="loan_type"  value="<?php echo $loan_type; ?>" class="form-control">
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
                  $whr .= "AND CAST(y.`issudt` AS DATE) >= '" . $fdt . "' AND CAST(y.`issudt` AS DATE) <= '" . $tdt . "'";
                }
              }
                $sql = mysqli_query($con,"SELECT x.*, y.`fin_lclimit_id`, y.limit_type, y.`limits`, y.`account_no`, y.`fin_bankacc_id`, y.`sanc_id_name`, z.id AS loan_sanc_id, z.`sanc_id`, z.`org_id`, z.`fin_inst_type`, z.`bank_nbfc_id`, z.`do_exp`, a.`organisation` 
                        FROM `fin_lce` AS x
                        LEFT JOIN `lclimitentry_type` AS y ON (x.`limits_type`=y.`limits` AND x.`issuebank`=y.`fin_lclimit_id`)
                        LEFT JOIN `fin_loan_sanction` AS z ON y.`sanc_id_name`=z.`sanc_id`
                        LEFT JOIN `prj_organisation` a ON z.`org_id`=a.`id`
                        WHERE x.`issuebank`=".$bnkid." AND x.`orgid`=".$orgid." AND  x.`limits_type`='".$_GET['loan_type']."' AND
                        z.`id` IN (SELECT MAX(id) FROM fin_loan_sanction WHERE finaldd_status ='1' GROUP BY sanc_id)");

                  $res_sql = mysqli_fetch_object($sql);

                  if($res_sql->fin_inst_type=='NBFC/Others')
                  {
                    $nbfcqr = mysqli_query($con, "SELECT * FROM `fin_nbfc` WHERE `id`=".$res_sql->bank_nbfc_id." AND `status`='1'");
                    $gtnbfc = mysqli_fetch_object($nbfcqr);
                    $institutename= $gtnbfc->nbfcname;
                  }

                  if($res_sql->fin_inst_type=='Bank')
                  {
                    $bnknameqry=mysqli_query($con,"SELECT * FROM `fin_bankname` WHERE `id`=".$res_sql->bank_nbfc_id);
                    $getbnkname = mysqli_fetch_object($bnknameqry);
                    $institutename= $getbnkname->bankname;
                  }

                  if ($res_sql->account_no!='') 
                  {
                    $account_no=$res_sql->account_no;
                  }
                  else
                  {
                    $bank_account = mysqli_query($con,"SELECT * FROM `fin_bankaccount` WHERE orgid='".$res_sql->orgid."' AND id='".$res_sql->fin_bankacc_id."' AND `status`='1' ORDER BY `accnm` ASC");
                    $getbnk_acc = mysqli_fetch_object($bank_account);
                    $account_name=$getbnk_acc->accnm;
                    $account_no=$getbnk_acc->accntnum. "(".$account_name.")";
                  }
                  ?>

                  <div class="col-md-6">
                    <label>Bank :</label>
                    <?php echo $institutename;?>
                <br>
                <label>Account Number :</label>
                <?php echo $account_no; ?>
                <br>
                <label>Organisation :</label>
                <?php
                  echo $res_sql->organisation;
                ?>
            <br>
            <label>Loan Type :</label>
            <?php echo $_GET['loan_type'];?>
          </div>
          <div class="col-md-6">
            <label>Primary LIMIT :</label>
            <?php  
              if ( $res_sql->limit_type=='primary_limit' && $_GET['loan_type']=='LC' ) 
              {
                $lc_limit= mysqli_query($con, "SELECT * FROM `fin_loan_type` WHERE `loan_sanc_id`='".$res_sql->loan_sanc_id."' AND `loan_type`='LC' ");
                $res_lc_limit = mysqli_fetch_object($lc_limit);

                $limits=$res_lc_limit->loan_limit;
              }

              if ( $res_sql->limit_type=='sub_limit' ) 
              {
                if ($_GET['loan_type']=='WCDL') 
                {
                  $wcdl_limit= mysqli_query($con, "SELECT * FROM `fin_loan_type_wcdl_lc` WHERE `loan_sanc_id`='".$res_sql->loan_sanc_id."' ");
                  $res_wcdl_limit = mysqli_fetch_object($wcdl_limit);

                  $limits=$res_wcdl_limit->wcdl_lc_limit;
                }

                if ($_GET['loan_type']=='CC') 
                {
                  $cc_limit= mysqli_query($con, "SELECT * FROM `fin_loan_type_cc_lc` WHERE `loan_sanc_id`='".$res_sql->loan_sanc_id."' ");
                  $res_cc_limit = mysqli_fetch_object($cc_limit);

                  $limits=$res_cc_limit->cc_lc_limit;
                }

                if ($_GET['loan_type']=='BG') 
                {
                  $bg_limit= mysqli_query($con, "SELECT * FROM `fin_loan_type_bg_lc` WHERE `loan_sanc_id`='".$res_sql->loan_sanc_id."' ");
                  $res_bg_limit = mysqli_fetch_object($bg_limit);

                  $limits=$res_bg_limit->bg_lc_limit;
                }
              }
              echo "RS ".$limits; 
            ?>
            <br>
            <label>Availabe Used Limit :</label>
            <?php
            /*Get the LC Used Limit
            ---------------------*/
            /*$fin_lce = mysqli_query($con, "SELECT SUM(`amnt`) AS tot_limit_used FROM `fin_lce` WHERE `issuebank`='".$_GET['bnkid']."' AND `limits_type`='".$_GET['loan_type']."' AND status='1' AND aprv_status IN ('2') ");
           
            $res_fin_lce = mysqli_fetch_object($fin_lce);

            if ($res_sql->limits=='WCDL' || $res_sql->limits=='CC' || $res_sql->limits=='LC' || $res_sql->limits=='BG') 
            {

              if ( $fin_lce->num_rows > 0 ) 
              {
                $tot_LC_limit_used=$res_fin_lce->tot_limit_used;
              }
              else
              {
                $tot_LC_limit_used=0;
              }
            }

            echo number_format($tot_LC_limit_used,2);*/
          
            ?>
            <script>
              window.onload = function() {
                var storedValue = localStorage.getItem('DATA');
                if (storedValue) {
                   var res =  "RS " + new Intl.NumberFormat('en-IN').format(storedValue);
                   $('#usedvalue').html(res);
                } 
              }
            </script>
            <span id="usedvalue"></span>
            <br>
            <!-- <label>Balance :</label> -->
            <?php 
            // $balnc=$limits-$limitused;
           /* $balnc=$limits-$tot_LC_limit_used;
            echo "RS " .number_format($balnc,2);*/
            ?>
          </div>
        </div>
        <div class="panel-body">
          <div class="panel tabbed-panel panel-primary">
            <div class="panel-heading clearfix">
              <div style="margin-left:20px;">
                <ul class="nav nav-tabs" style="font-weight: bold;">
                  <li class="active"><a href="#tab-primary-1" data-toggle="tab">
                    <?php
                      $whr = "";
                      // DATE Search ###### 

                      if (isset($fdt) && isset($tdt))
                      {
                        $fdt = $_GET['fdt'];
                        $tdt = $_GET['tdt'];
                        if($fdt !== "" && $tdt !== ""){
                          $whr .= "AND CAST(y.`issudt` AS DATE) >= '" . $fdt . "' AND CAST(y.`issudt` AS DATE) <= '" . $tdt . "'";
                          
                        }
                      }
                    /*$tabresult=mysqli_query($con,"SELECT  DISTINCT z.`lcnumid`, y.`lcnum`, y.`amnt`, z.lcisuedt
                                  FROM `fin_lce` AS y 
                                  LEFT JOIN `fin_lcasgn` AS z ON z.`lcnumid`=y.`id`
                                  LEFT JOIN `fin_lcasgn_dtls` AS x ON x.`lcasgnid`=z.`id`
                                  WHERE y.`issuebank`=".$bnkid." AND y.`orgid`=".$orgid." AND y.`aprv_status`='2' AND z.`aprv_status`='2' AND y.limits_type='".$res_sql->limits."' ".$whr."  ORDER BY x.`invcdt` DESC");*/
                     $tabresult=mysqli_query($con,"SELECT  DISTINCT z.`lcnumid`, y.`lcnum`, y.`amnt`, y.issudt
                                  FROM `fin_lce` AS y 
                                  LEFT JOIN `fin_lcasgn` AS z ON z.`lcnumid`=y.`id`
                                  LEFT JOIN `fin_lcasgn_dtls` AS x ON x.`lcasgnid`=z.`id`
                                  WHERE y.`issuebank`=".$bnkid." AND y.`orgid`=".$orgid." AND y.`aprv_status`='2' AND y.limits_type='$loan_type' ".$whr."  ORDER BY x.`invcdt` DESC");
                    $count_all=mysqli_num_rows($tabresult);

                    ?>
                    All (<?php echo $count_all; ?>)</a>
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
                          <th>LC Issue Date</th>
                          <th>LC Amount</th>
                          <th>LC Used</th>
                          <th>LC Balance</th>
                          <th>Paid</th>
                          <th>Due Balance</th>
                          <th>Available Limit</th>
                          <th>Status</th>
                        </tr> 
                      </thead>
                      <tbody>
                        <?php
                        $st=1;
                        if($tabresult->num_rows>0){
                          $ttllimitused=0;
                          while($fetch=mysqli_fetch_object($tabresult))
                          { 
                          ?>
                            <tr>
                                <td><?php echo $st; ?></td>
                                <td><?php echo $fetch->lcnum; ?></td>
                                <td><?php echo date('d-m-Y',strtotime($fetch->issudt));?></td>
                                <td><?php $amount=$fetch->amnt; echo number_format($amount,2); ?></td>
                                <td>
                                  <?php 
                                    $usedshow=0;
                                    $rsltusd = mysqli_query($con,"SELECT sum(x.invcamnt) as suminvcamnt FROM `fin_lcasgn_dtls` AS x, `fin_lcasgn` AS y WHERE x.`lcasgnid`=y.`id` AND y.orgid=".$orgid." AND y.bnkid=".$bnkid." AND y.`lcnumid`=".$fetch->lcnumid." AND x.rcrdstatus!='2' AND y.`aprv_status`='2' ");
                                    $fthusd=mysqli_fetch_object($rsltusd);
                                    //$used=$fthusd->suminvcamnt; 
                                    if($fthusd->suminvcamnt!='')
                                    {
                                      $usedshow=$fthusd->suminvcamnt;
                                    }
                                    echo number_format($usedshow,2); 
                                  ?>
                                </td>
                                <td>
                                  <?php 
                                    $lcbal=$amount-$usedshow;
                                    echo number_format( $lcbal,2); 
                                  ?>
                                </td>
                                <td>
                                  <?php 
                                    $paidshow=0;
                                    $rsltpaid = mysqli_query($con,"SELECT PE_lc.payent_id, PE_lc.lc_id, PE_LC_invchrg.lcp_id, PE_LC_invchrg.inv_no, P_Entry.id, P_Entry.pay_assgn_stat, P_Entry.pay_approval_stat, LCasgn_dtl.invcno, SUM(LCasgn_dtl.invcamnt) AS paidsum FROM fin_payment_entry_lc AS PE_lc LEFT JOIN fin_payment_entry_lc_inv_charg AS PE_LC_invchrg ON PE_LC_invchrg.lcp_id = PE_lc.id LEFT JOIN fin_payment_entry AS P_Entry ON PE_lc.payent_id=P_Entry.id LEFT JOIN fin_lcasgn_dtls AS LCasgn_dtl ON PE_LC_invchrg.inv_no=LCasgn_dtl.invcno WHERE PE_lc.lc_id='".$fetch->lcnumid."' AND P_Entry.pay_assgn_stat='1' AND P_Entry.pay_approval_stat='2' AND LCasgn_dtl.aprv_status = '2' ");
                                    
                                    $fthpaid=mysqli_fetch_object($rsltpaid);
                                    //$paid=$fthpaid->paidsum;
                                    if($fthpaid->paidsum!='')
                                    {
                                      $paidshow=$fthpaid->paidsum;
                                    } 
                                    echo number_format( $paidshow,2);
                                  ?>
                                </td>
                                <td>
                                  <?php $balance=$usedshow-$paidshow;  echo number_format( $balance,2);?>
                                </td>
                                <td><?php 
                                      /*if($usedshow==$paidshow)
                                      {  
                                        $limitused=$amount-$paidshow-$lcbal;
                                        $ttllimitused=$ttllimitused+$limitused;
                                      }
                                      else
                                      {  
                                        $limitused=$amount-$paidshow;
                                        $ttllimitused=$ttllimitused+$limitused;
                                      } */
                                      if($usedshow == $amount)
                                      {  
                                        $limitused = $amount-$paidshow;
                                        $ttllimitused=$ttllimitused+$limitused;
                                      }
                                      elseif($usedshow != $amount)
                                      {  
                                        if(($usedshow != '0') && ($usedshow == $paidshow)){
                                          $limitused = $usedshow-$paidshow;
                                        }elseif(($usedshow != '0') && ($usedshow != $paidshow)){
                                          $limitused = $amount-$paidshow;
                                        }elseif($usedshow == '0'){
                                            // changed after discussion with sushant sir and janmejaya
                                          //$limitused = $amount-$paidshow;
                                          $limitused = 0;
                                        }
                                        $ttllimitused=$ttllimitused+$limitused;
                                      }

                                      echo number_format( $limitused,2);
                                    ?>
                                </td>
                                <th>
                                <?php if( ($usedshow==$paidshow) && $usedshow!=0 ){ ?>
                                  <a href="lcasgndetails.php?bnkid=<?php echo $bnkid; ?>&orgid=<?php echo $orgid; ?>&lcid=<?php echo $fetch->lcnumid; ?>&accnum=<?php echo $account_no; ?>&loan_type=<?php echo $_GET['loan_type'];?>" style="text-decoration:none;" class="btn btn-info btn-xs"><b>CLOSED</b></a>
                                <?php }else{ ?>
                                  <a href="lcasgndetails.php?bnkid=<?php echo $bnkid; ?>&orgid=<?php echo $orgid; ?>&lcid=<?php echo $fetch->lcnumid; ?>&accnum=<?php echo $account_no; ?>&loan_type=<?php echo $_GET['loan_type'];?>" style="text-decoration:none;" class="btn btn-danger btn-xs"><b>LIVE</b>
                                  <?php } ?>
                                </th>
                          </tr>
                          <?php
                          $st++;
          }// Error Message For Record Not Found.  
          echo '<script> localStorage.setItem("DATA", "' . $ttllimitused . '"); </script>';

          ?>
        </tbody>
        <tfoot>
          <tr><td colspan="8"><center><b>Total :</center></td><td><?php echo number_format( $ttllimitused,2);?></td><td></td></tr>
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
<?php require_once('../../footer.php'); ?>
</div>
<!-- /#wrapper -->
<!-- Metis Menu Plugin JavaScript -->
<script src="../../js/metisMenu.min.js"></script>
<!-- Custom Theme JavaScript -->   
<script src="../../js/startmin.js"></script>
</body>
</html>