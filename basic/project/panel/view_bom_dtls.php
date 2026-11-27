<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>BOM Details: Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">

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
    
    <link rel="shortcut icon" href="images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

<style>
  #disp th{
    text-align: center;
  }
  @import url(https://fonts.googleapis.com/css?family=Lato:400,900,700,300);
  .heading4{font-size:18px;font-weight:400;font-family:'Lato', sans-serif;color:#111111;margin:0px 0px 5px 0px;}
  .heading1{font-size:30px;line-height:20px;font-family:'Lato', sans-serif;text-transform:uppercase;color:#1b2834;font-weight:900;}
  .content-quality{float:left;width:193px;}
  .content-quality p{margin-left:10px;font-family:'Open Sans', sans-serif;font-size:14px;font-weight:600;line-height:17px;}
  .content-quality p span{display:block;}
  .tabtop li a{font-family:'Lato', sans-serif;font-weight:700;color:#1b2834;border-radius:0px;margin-right:22.008px;border:1px solid #ebebeb !important;}
  .tabtop .active a:before{content:"";position:absolute;top:15px;left:82px;color:#e31837;font-size:30px;}
  .tabtop li a:hover{color:#e31837 !important;text-decoration:none;}
  .tabtop .active a:hover{color:#fff !important;}
  .tabtop .active a{background-color:#e31837 !important;color:#FFF !important;}
  .margin-tops{margin-top:30px;}
  .tabtop li a:last-child{padding:10px 22px;}
  .thbada{padding:10px 28px !important;}
  section p{font-family:'Lato', sans-serif;}
  .margin-tops4{margin-top:20px;}
  .tabsetting{border-top:5px solid #ebebeb;padding-top:6px;}
  .services{background-color:#d4d4d4;min-height:710px;padding:65px 0 27px 0;}
  .services a:hover{color:#000;}
  .services h1{margin-top:0px !important;}
  .heading-container p{font-family:'Lato', sans-serif;text-align:center;font-size:16px !important;text-transform:uppercase;}
</style>
    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">   
               
         <?php require_once('../../header.php'); // include Header Portion ?>
               
         <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
              <div class="row">
                <div class="col-lg-12">
                    <h5 class="page-header" style="color: brown;font-weight: bold;">BOM DETAILS</h5>
                  </div>
                    <!-- /.col-lg-12 -->
              </div>     
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
                   
    <span style="float:right;">
      <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Profile</button>
    </span>  

    <fieldset style="width:100%;">

    </fieldset> 
        <div class="tabbable-panel">
            <div class="tabbable-line">
              <ul class="nav nav-tabs tabtop">
                <?php
                  $mst = $_GET['id'];
                  $ft_arch = mysqli_query($con,"SELECT y.* FROM `prj_bill_material` x, `prj_bom_archive` y WHERE x.`id` = '$mst' AND x.`project_name`  = y.`project_id` GROUP BY y.`unique_id` ");
                  $cnt_arch = mysqli_num_rows($ft_arch);
                  //echo $cnt_arch;
                  $kl = 1;
                  while($unarch = mysqli_fetch_object($ft_arch)){
                  //for($kl = 1; $kl <= $cnt_arch; $kl++){
                ?>
                <li <?php if($kl == 1){ ?>class="active" <?php } ?>>
                  <a href="#tab_default<?php echo $kl; ?>" data-toggle="tab" style="font-weight:bold;">Version <?php echo $kl; ?></a>
                </li>
                <?php $kl++; } ?>

                <?php if($cnt_arch == '0'){ ?>

                  <li class="active">
                    <a href="#tab_default<?php echo $cnt_arch+1; ?>" data-toggle="tab" style="font-weight:bold;">Version <?php echo $cnt_arch+1; ?></a>
                  </li>

                <?php } ?>
              </ul>

              <div class="tab-content margin-tops">
              <?php
                $msti = $_GET['id'];
                $ft_arch1 = mysqli_query($con,"SELECT y.* FROM `prj_bill_material` x, `prj_bom_archive` y WHERE x.`id` = '$msti' AND x.`project_name`  = y.`project_id` GROUP BY y.`unique_id` ");
                $km = 1;
                while($unarch1 = mysqli_fetch_object($ft_arch1)){
              ?>
                <div class="tab-pane fade in <?php if($km == 1){ echo 'active'; } ?>" id="tab_default<?php echo $km; ?>">
                  <?php
                    $new_id = $_GET['id'];
                    $qr1 = mysqli_query($con,"SELECT y.`award_value`,y.`unique_id` FROM `prj_bill_material_archive` x, `prj_order` y WHERE x.`unique_id` = '$unarch1->unique_id' AND x.`project_name` = y.`id` ");
                    $ftc1 = mysqli_fetch_object($qr1);
                    $awrd = $ftc1->award_value;

                    $qr2 = mysqli_query($con,"SELECT * FROM `prj_order_add` WHERE `unique_id` = $ftc1->unique_id");
                    $ftc2 = mysqli_num_rows($qr2);
                    
                    $_SESSION['unit'] = $awrd/$ftc2;
                    //echo "<b>Rs. " .number_format($_SESSION['unit']). "</b>";

                    $prid = $_GET['id'];
                    $resultmat = mysqli_query($con,"SELECT SUM(y.`total_pc`) AS total, SUM(y.`gst_value`) AS gt, SUM(y.`total_amount`) AS ttlamt FROM `prj_bill_material_archive` x, `prj_bom_archive` y WHERE x.`unique_id`='$unarch1->unique_id' AND x.`unique_id` = y.`unique_id`");
                    $rowto = mysqli_fetch_object($resultmat); 

                    $sumtotalm = $rowto->total;
                    $sumtotalm1 = $rowto->gt;
                    $sumtotalm2 = $rowto->ttlamt;

                    $resultmat= mysqli_query($con,"SELECT SUM(y.`vendor_rate`) AS totalrate, SUM(y.`vendor_total`) AS totalvndr FROM `prj_bill_material_archive` x, `prj_bom_labour_archive` y WHERE x.`unique_id`='$unarch1->unique_id' AND x.`unique_id` = y.`unique_id`");
                    $rowto = mysqli_fetch_object($resultmat);

                    $sumtotalvrt = $rowto->totalrate;
                    $sumtotalv = $rowto->totalvndr;

                    $proid = $_GET['id'];
                    $sql_fetchd = mysqli_query($con,"SELECT y.* FROM `prj_bill_material_archive` x, `prj_bom_deduction_archive` y WHERE x.`unique_id`= '$unarch1->unique_id' AND x.`unique_id` = y.`unique_id`");
                    $fetchd = mysqli_fetch_object($sql_fetchd);

                    if (isset($fetchd->site_transport_amount)) { $stms = $fetchd->site_transport_amount; }else{$stms = '0';}
                    if (isset($fetchd->dept_comision_amount)) { $decm = $fetchd->dept_comision_amount; }else{$decm = '0';}
                    if (isset($fetchd->tds_it_amount)) { $tds = $fetchd->tds_it_amount; }else{$tds = '0';}
                    if (isset($fetchd->gst_amount)) { $gsti = $fetchd->gst_amount; }else{$gsti = '0';}
                    if (isset($fetchd->management_exp_amount)) { $mngexp = $fetchd->management_exp_amount; }else{$mngexp = '0';}
                    if (isset($fetchd->security_deposit_amount)) { $secdp = $fetchd->security_deposit_amount; }else{$secdp = '0';}
                  ?>
          
          <table class="table table-bordered" style="border: 3px double black;margin-top: 40px;">
            <tr style="font-weight: bold;">
                <td><h5><b>Project Cost</b></h5></td>
                
                <td style="text-align:right;">
                  <h5>
                    <?php
                      echo "<b>Rs. " .number_format($_SESSION['unit']). "</b>";
                    ?>
                  </h5>
                </td>
                <td style="text-align:right;">
                  <h5>
                    <?php
                      $prprcnt = '100.00%' ;
                      echo "<b>".$prprcnt."</b>"; 
                    ?>
                  </h5>
                </td>
              </tr>

              <tr>
                <td style="text-align:left;"><h5><b>Total Investment</b></h5></td>
                
                <td style="text-align:right;">
                  <h5>
                    <?php
                      $ttlcst = $sumtotalv+$sumtotalm2;
                      $cntr = ($ttlcst*100)/$_SESSION['unit'];
                      //echo "<b>Rs. " .number_format($ttlcst,2). "</b>" ;
                  
                      $_SESSION['ttldc'] = $ttlcst+$stms+$decm+$tds+$gsti+$mngexp+$secdp; echo "<b>Rs. ".number_format($_SESSION['ttldc'],2) ."</b>"; 
                    ?>  
                  </h5>
                </td>
                <td style="text-align:right;">
                  <h5>
                    <?php
                      $cntr = ($_SESSION['ttldc']*100)/$_SESSION['unit'];
                      echo "<b>" .round($cntr,2)." %</b>";
                    ?>
                  </h5>
                </td>
              </tr>

              <tr>
                <td style="text-align:left;"><h5><b>Profit OR Loss</b></h5></td>
                
                <td style="text-align:right;"><h6><?php $prft = $_SESSION['unit']-$_SESSION['ttldc']; echo "<b>Rs. ".number_format($prft,2) ."</b>"; ?></h6></td>
                <td  style="text-align:right;">
                  <h5>
                    <?php
                      $cal = $prprcnt - $cntr;
                      if($prft > 0){
                        echo "<b style='color:green;'>" .round($cal,2)." %</b>";
                      }else{
                        echo "<b style='color:red;'>" .round($cal,2)." %</b>";
                      }
                    ?>
                  </h5>
                </td>
              </tr>
          </table>

          <fieldset style="margin-top: 25px;">
          <legend>
            <h5><b>Material Details</b></h5>
          </legend>
                  <table class="table table-bordered table-hover" style="border: 3px double black;">
                    <tr style="text-align: center;font-weight: bold;border: 3px double black;background: lightcoral;">
                      <td>BMS</td>
                      <td>SUB BMS</td>
                      <td>NAME</td>
                      <td>AMOUNT</td>
                      <td>GST AMOUNT</td>
                      <td>TOTAL AMOUNT</td>
                      <td>CONTRIBUTION IN SUPPLY</td>
                      <td>CONTRIBUTION IN BM</td>
                    </tr>

                    <?php
                      $mtid = $_GET['id'];
                      $vwb = mysqli_query($con,"SELECT DISTINCT z.*,x.`project_name` FROM `prj_bill_material_archive` x, `prj_bom_archive` y, `prj_sub_bms` z WHERE x.`unique_id` = '$unarch1->unique_id' AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = z.`id`");
                      while($ftvw = mysqli_fetch_object($vwb)){ 
                        // $arr.$mtid = 1;
                        // echo $arr.$mtid;


                    ?>

                      <tr style="text-align: center;">
                        <td>
                          <?php
                            $mibm = mysqli_query($con,"SELECT `bms_supply`,`bms_supply_alias` FROM prj_bms_supply_mstr WHERE id = $ftvw->main_bms_id; ");
                            $ftmb = mysqli_fetch_object($mibm);
                            echo $ftmb->bms_supply;
                          ?>
                        </td>
                        <td>
                          <?php
                            $st1 = mysqli_query($con,"SELECT COUNT(material_name) as smat FROM prj_bom_archive WHERE project_id = '$ftvw->project_name' AND sub_work = $ftvw->id");
                            $ft1 = mysqli_fetch_object($st1);
                            $smt1 = $ft1->smat;

                            $st2 =  mysqli_query($con,"SELECT COUNT(material_name) as smat FROM prj_bom_archive WHERE project_id = '$ftvw->project_name' AND sub_work = $ftvw->id AND update_status = '1' ");
                            $ft2 = mysqli_fetch_object($st2);
                            $smt2 = $ft2->smat;

                            // if($smt1 != $smt2){
                          ?>
                            <a style="color: coral;font-weight: bold;" onClick="window.open('bom_bmsarc_dtls.php?sbm=<?php echo $ftvw->id;?>&bm_id=<?php echo $unarch1->unique_id;?>', '_blank','width=700,height=600')"><?php echo $ftvw->sub_bms; ?></a>
                          <?php //} else { echo "<span style='font-weight:bold;'>" . $ftvw->sub_bms . "</span>"; } ?>
                        </td>
                        <td><?php echo $ftmb->bms_supply_alias ;?></td>
                        <td>
                          <?php
                            $prid = $_GET['id'];
              
                            $results = mysqli_query($con,"SELECT SUM(y.`total_pc`) AS totalbasic FROM `prj_bill_material_archive` x, `prj_bom_archive` y WHERE x.`unique_id`='$unarch1->unique_id' AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = $ftvw->id ");
                            $rowbase = mysqli_fetch_object($results); 
                            $sums = $rowbase->totalbasic;
                          ?>
                          <?php echo "Rs. " . number_format($sums,2); ?>
                        </td>
                        <td>
                          <?php
                            $results1 = mysqli_query($con,"SELECT SUM(y.`gst_value`) AS gsttl FROM `prj_bill_material_archive` x, `prj_bom_archive` y WHERE x.`unique_id`= '$unarch1->unique_id' AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = $ftvw->id ");
                            $rowbase1 = mysqli_fetch_object($results1); 
                            $sums1 = $rowbase1->gsttl;

                          ?>
                          <?php echo "Rs. " . number_format($sums1,2); ?>
                        </td>
                        <td>
                          <?php
                            $resultmat = mysqli_query($con,"SELECT SUM(y.`total_amount`) AS total FROM `prj_bill_material_archive` x, `prj_bom_archive` y WHERE x.`unique_id`='$unarch1->unique_id' AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = $ftvw->id ");
                            $rowto = mysqli_fetch_object($resultmat);
                            $sumtotalm = $rowto->total;

                            $resultmat21 = mysqli_query($con,"SELECT SUM(y.`total_amount`) AS total FROM `prj_bill_material_archive` x, `prj_bom_archive` y WHERE x.`unique_id`='$unarch1->unique_id' AND x.`unique_id` = y.`unique_id`");
                            $rowto21 = mysqli_fetch_object($resultmat21);
                            $sumtotalm21 = $rowto21->total;
                          ?>
                          <?php echo "Rs. " .number_format($sumtotalm,2); ?>
                        </td>
                        <td>
                          <?php
                            $cntr = ($sumtotalm*100)/$sumtotalm21;
                            echo round($cntr,2)." %";
                          ?>
                        </td>
                        <td></td>
                      </tr>

                    <?php } ?>

                    <tr>
                      <td colspan="3" style="text-align: left;"><h6><b>Total</b></h6></td>
                      
                      <td style="text-align: right;">
                        <?php
                          $prid = $_GET['id'];

                          $resultmat= mysqli_query($con,"SELECT SUM(y.`total_pc`) AS totalrate, SUM(y.`total_amount`) AS totalvndr FROM `prj_bill_material_archive` x, `prj_bom_archive` y WHERE x.`unique_id`= '$unarch1->unique_id' AND x.`unique_id` = y.`unique_id`");
                          $rowto = mysqli_fetch_object($resultmat); 
                          $sumtotalvrt = $rowto->totalrate;
                          $sumtotalv = $rowto->totalvndr;
                        ?>
                          <h6><?php echo "<b>Rs. " .number_format($sumtotalvrt,2). "</b>" ?></h6>
                      </td>
                      <td></td>
                      <td style="text-align: right;"><h6><?php echo "<b>Rs. " .number_format($sumtotalv,2). "</b>" ?></h6></td>
                      <td></td>
                      <td style="text-align: right;">
                        <h6>
                          <?php
                              $cntr = ($sumtotalv*100)/$_SESSION['unit'];
                              echo "<b>" .round($cntr,2)." %</b>";
                            ?>
                        </h6>
                      </td>
                    </tr>
                  </table> 
                </fieldset>

                <fieldset>
                  <legend><h5><b>Labour Expenses</b></h5></legend>
                  <table class="table table-bordered table-hover" style="border: 3px double black;">
                    <tr style="text-align: center;font-weight: bold;border: 3px double black;background: lightcoral;">
                      <td>BMS</td>
                      <td>SUB BMS</td>
                      <td>NAME</td>
                      <td>QTY</td>
                      <td>AMOUNT</td>
                      <td>TOTAL AMOUNT</td>
                      <td>CONTRIBUTION</td>
                      <td>CONTRIBUTION IN INV</td>
                    </tr>

              <?php
              //echo $unarch1->unique_id;
                $ftid = $_GET['id'];
                $ftqry1 = mysqli_query($con,"SELECT z.*,y.`vendor_qty` FROM `prj_bill_material_archive` x,`prj_bom_labour_archive` y, `prj_sub_bms` z WHERE x.`unique_id` = '$unarch1->unique_id' AND x.`unique_id` = y.`unique_id` AND y.`sub_work_lbr` = z.`id` GROUP BY z.`sub_bms` ");
                $j = 1;
                while ($fetch1= mysqli_fetch_object($ftqry1)) {

              ?>
              
        <tbody>
          <tr>
            <td>
              <?php
                $mibm = mysqli_query($con,"SELECT `bms_work`,`bms_work_alias` FROM prj_bms_work_mstr WHERE id = $fetch1->main_bms_id; ");
                $ftmb = mysqli_fetch_object($mibm);
                echo $ftmb->bms_work;
              ?>
            </td>
            <td>
              <a style="color: coral;font-weight: bold;" onClick="window.open('bom_lbr_arch_dtls.php?sbm=<?php echo $fetch1->id;?>&bm_id=<?php echo $unarch1->unique_id;?>', '_blank','width=700,height=600')"><?php echo $fetch1->sub_bms; ?></a>
            </td>
            <td><?php echo $ftmb->bms_work_alias; ?></td>
            <td><?php echo $fetch1->vendor_qty; ?></td>
            <td style="text-align: right;">
              <?php
                $prid = $_GET['id'];
  
                $resultvnd = mysqli_query($con,"SELECT SUM(y.`vendor_rate`) AS vrt, SUM(y.`vendor_total`) AS vrttl FROM `prj_bill_material_archive` x, `prj_bom_labour_archive` y WHERE x.`unique_id`='$unarch1->unique_id' AND x.`unique_id` = y.`unique_id` AND y.`sub_work_lbr` = $fetch1->id ");
                $rowbasvnd = mysqli_fetch_object($resultvnd);

                $resultall = mysqli_query($con,"SELECT SUM(y.`vendor_total`) AS vrttl FROM `prj_bill_material_archive` x, `prj_bom_labour_archive` y WHERE x.`unique_id`='$unarch1->unique_id' AND x.`unique_id` = y.`unique_id`");
                $rowbasall = mysqli_fetch_object($resultall);

                $sumvnd = $rowbasvnd->vrt;
                $sumvndttl = $rowbasvnd->vrttl;
                $sumvndall = $rowbasall->vrttl;
              ?>
              <?php echo "Rs. " . number_format($sumvnd,2); ?>
            </td>
            <td style="text-align: right;"><?php echo "Rs. " . number_format($sumvndttl,2); ?></td>
            <td style="text-align: right;">
              <?php
                $cntr1 = ($sumvndttl*100)/$sumvndall;
                echo round($cntr1,2)." %";
              ?>
            </td>
            <td></td>
          </tr>   
        </tbody>

      <?php $j++; } ?>

      <tr>
        <td colspan="3" style="text-align: left;"><h6><b>Total</b></h6></td>
        <td></td>
        <td style="text-align: right;">
          <?php
            $prid = $_GET['id']; 

            $resultmat= mysqli_query($con,"SELECT SUM(y.`vendor_rate`) AS totalrate, SUM(y.`vendor_total`) AS totalvndr FROM `prj_bill_material_archive` x, `prj_bom_labour_archive` y WHERE x.`unique_id`='$unarch1->unique_id' AND x.`unique_id` = y.`unique_id`");
            $rowto = mysqli_fetch_object($resultmat); 
            $sumtotalvrt = $rowto->totalrate;
            $sumtotalv = $rowto->totalvndr;
          ?>
            <h6><?php echo "<b>Rs. " .number_format($sumtotalvrt,2). "</b>" ?></h6>
        </td>
        <td style="text-align: right;"><h6><?php echo "<b>Rs. " .number_format($sumtotalv,2). "</b>" ?></h6></td>
        <td></td>
        <td style="text-align: right;">
          <h6>
            <?php
                $cntr = ($sumtotalv*100)/$_SESSION['unit'];
                echo "<b>" .round($cntr,2)." %</b>";
              ?>
          </h6>
        </td>
      </tr>              
      </table>

          </fieldset>


          <fieldset>
            <legend><h5><b>Deduction Details</b></h5></legend>
            
            <table class="table table-bordered table-hover" style="border: 3px double black;">
              <?php
                $proid = $_GET['id'];
                $sql_fetchd = mysqli_query($con,"SELECT x.*,z.project_name FROM `prj_bom_deduction_archive` x, `prj_bill_material_archive` z WHERE z.`unique_id` = '$unarch1->unique_id' AND z.`purchase_status` = '1' AND  x.`unique_id` = z.`unique_id` AND x.`status` ='1'");
                $fetchd = mysqli_fetch_object($sql_fetchd);
              ?>
              
              <tr style="text-align: center;font-weight: bold;background: lightcoral;">
                <td></td>
                <td><b>Percent</b></td>
                <td><b>Amount</b></td>
              </tr>
              <tr>
                <td><b>Site Misc Transport Cost</b></td>
                <td><?php if (isset($fetchd->site_transport_percent)) { echo $fetchd->site_transport_percent." %"; } ?></td>
                <td><?php if (isset($fetchd->site_transport_amount)) { $stms = $fetchd->site_transport_amount; echo "Rs. ".$fetchd->site_transport_amount; }else{$stms = '0';} ?></td>
              </tr>
              <tr>
                <td><b>Dept Comission</b></td>
                <td><?php if (isset($fetchd->dept_comision_percent)) { echo $fetchd->dept_comision_percent." %"; } ?></td>
                <td><?php if (isset($fetchd->dept_comision_amount)) { $decm = $fetchd->dept_comision_amount; echo "Rs. ".$fetchd->dept_comision_amount; }else{$decm = '0';} ?></td>
              </tr>
              <tr>
                <td><b>TDS IT</b></td>
                <td><?php if (isset($fetchd->tds_it_percent)) { echo $fetchd->tds_it_percent." %"; } ?></td>
                <td><?php if (isset($fetchd->tds_it_amount)) { $tds = $fetchd->tds_it_amount; echo "Rs. ".$fetchd->tds_it_amount; }else{$tds = '0';} ?></td>
              </tr>
              <tr>
                <td><b>GST</b></td>
                <td><?php if (isset($fetchd->gst_percent_other)) { echo $fetchd->gst_percent_other." %"; } ?></td>
                <td><?php if (isset($fetchd->gst_amount)) { $gsti = $fetchd->gst_amount; echo "Rs. ".$fetchd->gst_amount; }else{$gsti = '0';} ?></td>
              </tr>
              <tr>
                <td><b>Management Exp</b></td>
                <td><?php if (isset($fetchd->management_exp_percent)) { echo $fetchd->management_exp_percent." %"; } ?></td>
                <td><?php if (isset($fetchd->management_exp_amount)) { $mngexp = $fetchd->management_exp_amount; echo "Rs. ".$fetchd->management_exp_amount; }else{$mngexp = '0';} ?></td>
              </tr>
              <tr>
                <td><b>Security Deposit</b></td>
                <td><?php if (isset($fetchd->security_deposit_percent)) { echo $fetchd->security_deposit_percent." %"; } ?></td>
                <td><?php if (isset($fetchd->security_deposit_amount)) { $secdp = $fetchd->security_deposit_amount; echo "Rs. ".$fetchd->security_deposit_amount; }else{$secdp = '0';} ?></td>
              </tr>
              <tr>
                <td><b>Total</b></td>
                <td></td>
                <td><?php $ttldc = $stms+$decm+$tds+$gsti+$mngexp+$secdp; echo "<b>Rs. ".$ttldc ."</b>"; ?></td>
              </tr>

            </table>
          </fieldset>
                </div>
                <?php $km++; } ?>


                <!-- Only for first time BOM show -->

              <?php
                $mt_id = $_GET['id'];
                $ft_arch_mat = mysqli_query($con,"SELECT y.* FROM `prj_bill_material` x, `prj_bill_material_archive` y WHERE x.`id` = '$mt_id' AND x.`project_name`  = y.`project_name` ");
                $cnt_arch_mat = mysqli_num_rows($ft_arch_mat); 

                if($cnt_arch_mat == '0' ){
              ?>                

                <div class="tab-pane fade in active" id="tab_default<?php echo $cnt_arch+1; ?>">
          <?php
            $new_id = $_GET['id'];
            $qr1 = mysqli_query($con,"SELECT y.`award_value`,y.`unique_id` FROM `prj_bill_material` x, `prj_order` y WHERE x.`id` = $new_id AND x.`project_name` = y.`id` ");
            $ftc1 = mysqli_fetch_object($qr1);
            $awrd = $ftc1->award_value;

            $qr2 = mysqli_query($con,"SELECT * FROM `prj_order_add` WHERE `unique_id` = $ftc1->unique_id");
            $ftc2 = mysqli_num_rows($qr2);
            
            $_SESSION['unit'] = $awrd/$ftc2;
            //echo "<b>Rs. " .number_format($_SESSION['unit']). "</b>";

            $prid = $_GET['id'];
            $resultmat = mysqli_query($con,"SELECT SUM(y.`total_pc`) AS total, SUM(y.`gst_value`) AS gt, SUM(y.`total_amount`) AS ttlamt FROM `prj_bill_material` x, `prj_material_info` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id`");
            $rowto = mysqli_fetch_object($resultmat); 
            $sumtotalm = $rowto->total;
            $sumtotalm1 = $rowto->gt;
            $sumtotalm2 = $rowto->ttlamt;

            $resultmat= mysqli_query($con,"SELECT SUM(y.`vendor_rate`) AS totalrate, SUM(y.`vendor_total`) AS totalvndr FROM `prj_bill_material` x, `prj_bom_labour` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id`");
            $rowto = mysqli_fetch_object($resultmat); 
            $sumtotalvrt = $rowto->totalrate;
            $sumtotalv = $rowto->totalvndr;

            $proid = $_GET['id'];
            $sql_fetchd = mysqli_query($con,"SELECT y.* FROM `prj_bill_material` x, `prj_bom_deduction` y WHERE x.`id`= $proid AND x.`unique_id` = y.`unique_id`");
            $fetchd = mysqli_fetch_object($sql_fetchd);

            if (isset($fetchd->site_transport_amount)) { $stms = $fetchd->site_transport_amount; }else{$stms = '0';}
            if (isset($fetchd->dept_comision_amount)) { $decm = $fetchd->dept_comision_amount; }else{$decm = '0';}
            if (isset($fetchd->tds_it_amount)) { $tds = $fetchd->tds_it_amount; }else{$tds = '0';}
            if (isset($fetchd->gst_amount)) { $gsti = $fetchd->gst_amount; }else{$gsti = '0';}
            if (isset($fetchd->management_exp_amount)) { $mngexp = $fetchd->management_exp_amount; }else{$mngexp = '0';}
            if (isset($fetchd->security_deposit_amount)) { $secdp = $fetchd->security_deposit_amount; }else{$secdp = '0';}
          ?>
          <table class="table table-bordered" style="border: 3px double black;margin-top: 40px;">
            <tr style="font-weight: bold;">
                <td><h5><b>Project Cost</b></h5></td>
                
                <td style="text-align:right;">
                  <h5>
                  <?php
                    
                    echo "<b>Rs. " .number_format($_SESSION['unit']). "</b>";
                  ?>
                  </h5>
                </td>
                <td style="text-align:right;">
                  <h5>
                    <?php
                      $prprcnt = '100.00%' ;
                      echo "<b>".$prprcnt."</b>"; 
                    ?>
                  </h5>
                  
                </td>
              </tr>

              <tr>
                <td style="text-align:left;"><h5><b>Total Investment</b></h5></td>
                
                <td style="text-align:right;">
                  <h5>
                    <?php

                    $ttlcst = $sumtotalv+$sumtotalm2;
                    $cntr = ($ttlcst*100)/$_SESSION['unit'];
                    //echo "<b>Rs. " .number_format($ttlcst,2). "</b>" ;
                  
                     $_SESSION['ttldc'] = $ttlcst+$stms+$decm+$tds+$gsti+$mngexp+$secdp; echo "<b>Rs. ".number_format($_SESSION['ttldc'],2) ."</b>"; 
                    ?>
                  </h5>
                </td>
                <td style="text-align:right;">
                  <h5>
                    <?php
                      $cntr = ($_SESSION['ttldc']*100)/$_SESSION['unit'];
                      echo "<b>" .round($cntr,2)." %</b>";
                    ?>
                  </h5>
                </td>
              </tr>

              <tr>
                <td style="text-align:left;"><h5><b>Profit OR Loss</b></h5></td>
                
                <td style="text-align:right;"><h6><?php $prft = $_SESSION['unit']-$_SESSION['ttldc']; echo "<b>Rs. ".number_format($prft,2) ."</b>"; ?></h6></td>
                <td  style="text-align:right;">
                  <h5>
                    <?php
                      $cal = $prprcnt - $cntr;
                      if($prft > 0){
                        echo "<b style='color:green;'>" .round($cal,2)." %</b>";
                      }else{
                        echo "<b style='color:red;'>" .round($cal,2)." %</b>";
                      }
                    ?>
                  </h5>
                </td>
              </tr>
          </table>
          <fieldset>
            <legend><h5><b>Material Details</b></h5></legend>
                  <table class="table table-bordered table-hover" style="border: 3px double black;">
                    <tr style="text-align: center;font-weight: bold;border: 3px double black;background: lightcoral;">
                      <td>BMS</td>
                      <td>SUB BMS</td>
                      <td>NAME</td>
                      <td>AMOUNT</td>
                      <td>GST AMOUNT</td>
                      <td>TOTAL AMOUNT</td>
                      <td>CONTRIBUTION IN SUPPLY</td>
                      <td>CONTRIBUTION IN BM</td>
                    </tr>

                    <?php
                      $mtid = $_GET['id'];
                      $vwb = mysqli_query($con,"SELECT DISTINCT z.*,x.`project_name` FROM `prj_bill_material` x, `prj_material_info` y, `prj_sub_bms` z WHERE x.`id` = $mtid AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = z.`id`");
                      while($ftvw = mysqli_fetch_object($vwb)){ 
                        // $arr.$mtid = 1;
                        // echo $arr.$mtid;


                    ?>

                      <tr style="text-align: center;">
                        <td>
                          <?php
                            $mibm = mysqli_query($con,"SELECT `bms_supply`,`bms_supply_alias` FROM prj_bms_supply_mstr WHERE id = $ftvw->main_bms_id; ");
                            $ftmb = mysqli_fetch_object($mibm);
                            echo $ftmb->bms_supply;
                          ?>
                        </td>
                        <td>
                          <?php
                            $st1 = mysqli_query($con,"SELECT COUNT(material_name) as smat FROM prj_material_info WHERE project_id = '$ftvw->project_name' AND sub_work = $ftvw->id");
                            $ft1 = mysqli_fetch_object($st1);
                            $smt1 = $ft1->smat;

                            $st2 =  mysqli_query($con,"SELECT COUNT(material_name) as smat FROM prj_material_info WHERE project_id = '$ftvw->project_name' AND sub_work = $ftvw->id AND update_status = '1' ");
                            $ft2 = mysqli_fetch_object($st2);
                            $smt2 = $ft2->smat;

                            // if($smt1 != $smt2){
                          ?>
                          <a style="color: coral;font-weight: bold;" onClick="window.open('bom_bms_dtls.php?sbm=<?php echo $ftvw->id;?>&bm_id=<?php echo $mtid;?>', '_blank','width=700,height=600')"><?php echo $ftvw->sub_bms; ?></a>
                        <?php //} else { echo "<span style='font-weight:bold;'>" . $ftvw->sub_bms . "</span>"; } ?>
                        </td>
                        <td><?php echo $ftmb->bms_supply_alias ;?></td>

                        <td>
                          <?php
                            $prid = $_GET['id']; 
              
                            $results = mysqli_query($con,"SELECT SUM(y.`total_pc`) AS totalbasic FROM `prj_bill_material` x, `prj_material_info` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = $ftvw->id ");
                            $rowbase = mysqli_fetch_object($results); 
                            $sums = $rowbase->totalbasic;
                          ?>
                          <?php echo "Rs. " . number_format($sums,2); ?>
                        </td>
                        <td>
                          <?php
                            $results1 = mysqli_query($con,"SELECT SUM(y.`gst_value`) AS gsttl FROM `prj_bill_material` x, `prj_material_info` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = $ftvw->id ");
                            $rowbase1 = mysqli_fetch_object($results1);
                            $sums1 = $rowbase1->gsttl;
                          ?>
                          <?php echo "Rs. " . number_format($sums1,2); ?>
                        </td>
                        <td>
                          <?php
                            $resultmat = mysqli_query($con,"SELECT SUM(y.`total_amount`) AS total FROM `prj_bill_material` x, `prj_material_info` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = $ftvw->id ");
                            $rowto = mysqli_fetch_object($resultmat); 
                            $sumtotalm = $rowto->total;

                            $resultmat21 = mysqli_query($con,"SELECT SUM(y.`total_amount`) AS total FROM `prj_bill_material` x, `prj_material_info` y WHERE x.`id` = $prid AND x.`unique_id` = y.`unique_id`");
                            $rowto21 = mysqli_fetch_object($resultmat21); 
                            $sumtotalm21 = $rowto21->total;
                          ?>
                          <?php echo "Rs. " .number_format($sumtotalm,2); ?>
                        </td>
                        <td>
                          <?php
                            $cntr = ($sumtotalm*100)/$sumtotalm21;
                            echo round($cntr,2)." %";
                          ?>
                        </td>
                        <td></td>
                      </tr>

                    <?php } ?>

                    <tr>
                      <td colspan="3" style="text-align: left;"><h6><b>Total</b></h6></td>
                      
                      <td style="text-align: right;">
                        <?php
                          $prid = $_GET['id']; 

                          $resultmat= mysqli_query($con,"SELECT SUM(y.`total_pc`) AS totalrate, SUM(y.`total_amount`) AS totalvndr FROM `prj_bill_material` x, `prj_material_info` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id`");
                          $rowto = mysqli_fetch_object($resultmat); 
                          $sumtotalvrt = $rowto->totalrate;
                          $sumtotalv = $rowto->totalvndr;
                        ?>
                          <h6><?php echo "<b>Rs. " .number_format($sumtotalvrt,2). "</b>" ?></h6>
                      </td>
                      <td></td>
                      <td style="text-align: right;"><h6><?php echo "<b>Rs. " .number_format($sumtotalv,2). "</b>" ?></h6></td>
                      <td></td>
                      <td style="text-align: right;">
                        <h6>
                          <?php
                              $cntr = ($sumtotalv*100)/$_SESSION['unit'];
                              echo "<b>" .round($cntr,2)." %</b>";
                            ?>
                        </h6>
                      </td>
                    </tr>
                  </table>
                  </fieldset> 

                  <fieldset>
            <legend><h5><b>Labour Expenses</b></h5></legend>

            

            <table class="table table-bordered table-hover" style="border: 3px double black;">
              <tr style="text-align: center;font-weight: bold;border: 3px double black;background: lightcoral;">
                <td>BMS</td>
                <td>SUB BMS</td>
                <td>NAME</td>
                <td>QTY</td>
                <td>AMOUNT</td>
                <td>TOTAL AMOUNT</td>
                <td>CONTRIBUTION</td>
                <td>CONTRIBUTION IN INV</td>
              </tr>

  <?php

    $ftid = $_GET['id'];
    $ftqry1 = mysqli_query($con,"SELECT z.*,y.`vendor_qty` FROM `prj_bill_material` x,`prj_bom_labour` y, `prj_sub_bms` z WHERE x.`id` = $ftid AND x.`unique_id` = y.`unique_id` AND y.`sub_work_lbr` = z.`id` GROUP BY z.`sub_bms` ");
    $j = 1;
    while ($fetch1= mysqli_fetch_object($ftqry1)) {

  ?>
                            
        <tbody>
          <tr>
            <td>
              <?php
                $mibm = mysqli_query($con,"SELECT `bms_work`,`bms_work_alias` FROM prj_bms_work_mstr WHERE id = $fetch1->main_bms_id; ");
                $ftmb = mysqli_fetch_object($mibm);
                echo $ftmb->bms_work;
              ?>
            </td>
            <td>
              <a style="color: coral;font-weight: bold;" onClick="window.open('bom_lbr_dtls.php?sbm=<?php echo $fetch1->id;?>&bm_id=<?php echo $ftid;?>', '_blank','width=700,height=600')"><?php echo $fetch1->sub_bms; ?></a>
            </td>
            <td><?php echo $ftmb->bms_work_alias; ?></td>
            <td><?php echo $fetch1->vendor_qty; ?></td>
            <td style="text-align: right;">
              <?php
                $prid = $_GET['id'];
  
                $resultvnd = mysqli_query($con,"SELECT SUM(y.`vendor_rate`) AS vrt, SUM(y.`vendor_total`) AS vrttl FROM `prj_bill_material` x, `prj_bom_labour` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id` AND y.`sub_work_lbr` = $fetch1->id ");
                $rowbasvnd = mysqli_fetch_object($resultvnd);

                $resultall = mysqli_query($con,"SELECT SUM(y.`vendor_total`) AS vrttl FROM `prj_bill_material` x, `prj_bom_labour` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id`");
                $rowbasall = mysqli_fetch_object($resultall);

                $sumvnd = $rowbasvnd->vrt;
                $sumvndttl = $rowbasvnd->vrttl;
                $sumvndall = $rowbasall->vrttl;
              ?>
              <?php echo "Rs. " . number_format($sumvnd,2); ?>
            </td>
            <td style="text-align: right;"><?php echo "Rs. " . number_format($sumvndttl,2); ?></td>
            <td style="text-align: right;">
              <?php
                $cntr1 = ($sumvndttl*100)/$sumvndall;
                echo round($cntr1,2)." %";
              ?>
            </td>
            <td></td>
          </tr>   
        </tbody>

      <?php $j++; } ?>

      <tr>
        <td colspan="3" style="text-align: left;"><h6><b>Total</b></h6></td>
        <td></td>
        <td style="text-align: right;">
          <?php
            $prid = $_GET['id']; 

            $resultmat= mysqli_query($con,"SELECT SUM(y.`vendor_rate`) AS totalrate, SUM(y.`vendor_total`) AS totalvndr FROM `prj_bill_material` x, `prj_bom_labour` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id`");
            $rowto = mysqli_fetch_object($resultmat); 
            $sumtotalvrt = $rowto->totalrate;
            $sumtotalv = $rowto->totalvndr;
          ?>
            <h6><?php echo "<b>Rs. " .number_format($sumtotalvrt,2). "</b>" ?></h6>
        </td>
        <td style="text-align: right;"><h6><?php echo "<b>Rs. " .number_format($sumtotalv,2). "</b>" ?></h6></td>
        <td></td>
        <td style="text-align: right;">
          <h6>
            <?php
                $cntr = ($sumtotalv*100)/$_SESSION['unit'];
                echo "<b>" .round($cntr,2)." %</b>";
              ?>
          </h6>
        </td>
      </tr>       
  </table>  
</fieldset>

          <fieldset>
            <legend><h5><b>Deduction Details</b></h5></legend>
            
            <table class="table table-bordered table-hover" style="border: 3px double black;">
              <?php
                $proid = $_GET['id'];
                $sql_fetchd = mysqli_query($con,"SELECT x.*,z.project_name FROM `prj_bom_deduction` x, `prj_bill_material` z WHERE z.`id` = $proid AND z.`purchase_status` = '1' AND  x.`unique_id` = z.`unique_id` AND x.`status` ='1'");
                $fetchd = mysqli_fetch_object($sql_fetchd);
              ?>
              
              <tr style="text-align: center;font-weight: bold;background: lightcoral;">
                <td></td>
                <td><b>Percent</b></td>
                <td><b>Amount</b></td>
              </tr>
              <tr>
                <td><b>Site Misc Transport Cost</b></td>
                <td><?php if (isset($fetchd->site_transport_percent)) { echo $fetchd->site_transport_percent." %"; } ?></td>
                <td><?php if (isset($fetchd->site_transport_amount)) { $stms = $fetchd->site_transport_amount; echo "Rs. ".$fetchd->site_transport_amount; }else{$stms = '0';} ?></td>
              </tr>
              <tr>
                <td><b>Dept Comission</b></td>
                <td><?php if (isset($fetchd->dept_comision_percent)) { echo $fetchd->dept_comision_percent." %"; } ?></td>
                <td><?php if (isset($fetchd->dept_comision_amount)) { $decm = $fetchd->dept_comision_amount; echo "Rs. ".$fetchd->dept_comision_amount; }else{$decm = '0';} ?></td>
              </tr>
              <tr>
                <td><b>TDS IT</b></td>
                <td><?php if (isset($fetchd->tds_it_percent)) { echo $fetchd->tds_it_percent." %"; } ?></td>
                <td><?php if (isset($fetchd->tds_it_amount)) { $tds = $fetchd->tds_it_amount; echo "Rs. ".$fetchd->tds_it_amount; }else{$tds = '0';} ?></td>
              </tr>
              <tr>
                <td><b>GST</b></td>
                <td><?php if (isset($fetchd->gst_percent_other)) { echo $fetchd->gst_percent_other." %"; } ?></td>
                <td><?php if (isset($fetchd->gst_amount)) { $gsti = $fetchd->gst_amount; echo "Rs. ".$fetchd->gst_amount; }else{$gsti = '0';} ?></td>
              </tr>
              <tr>
                <td><b>Management Exp</b></td>
                <td><?php if (isset($fetchd->management_exp_percent)) { echo $fetchd->management_exp_percent." %"; } ?></td>
                <td><?php if (isset($fetchd->management_exp_amount)) { $mngexp = $fetchd->management_exp_amount; echo "Rs. ".$fetchd->management_exp_amount; }else{$mngexp = '0';} ?></td>
              </tr>
              <tr>
                <td><b>Security Deposit</b></td>
                <td><?php if (isset($fetchd->security_deposit_percent)) { echo $fetchd->security_deposit_percent." %"; } ?></td>
                <td><?php if (isset($fetchd->security_deposit_amount)) { $secdp = $fetchd->security_deposit_amount; echo "Rs. ".$fetchd->security_deposit_amount; }else{$secdp = '0';} ?></td>
              </tr>
              <tr>
                <td><b>Total</b></td>
                <td></td>
                <td><?php $ttldc = $stms+$decm+$tds+$gsti+$mngexp+$secdp; echo "<b>Rs. ".$ttldc ."</b>"; ?></td>
              </tr>

            </table>
          </fieldset>
                </div>
              <?php } ?>
              </div>
            
        

        </div>
          </div>

        

         <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->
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
