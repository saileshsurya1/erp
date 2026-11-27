<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); 
error_reporting(0);
function empname($con,$emp_id){
     $empname = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$emp_id'");
            $fthe = mysqli_fetch_object($empname);
            return $fthe->fullname;
 }

 $gtid=$_GET['id'];

 $sqld=mysqli_query($con,"SELECT x.sub_id,x.v_type,y.project_name,z.pname,z.ptype,a.spname FROM prj_order y,prj_bill_material x,prj_project z,prj_subproject a WHERE x.project_name=y.id and x.id ='$gtid' and z.id = y.project_name and x.sub_id=a.id");
 $fprnm = mysqli_fetch_object($sqld);
 $prname = $fprnm->project_name;
 $psupname = $fprnm->sub_id;
 $pnme = $fprnm->pname;
 $ptyp = $fprnm->ptype;
 $spnm = $fprnm->spname;

?>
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
                    <div class="col-lg-3">
                    <h5 class="page-header" style="color: brown;font-weight: bold;">BOM DETAILS</h5>
                  </div>
                  <div class="col-lg-4">
                    <h5 class="page-header" style="color: brown;font-weight: bold;">PROJECT NAME :<?php echo  $pnme;?></h5>
                  </div>
                  <div class="col-lg-5">
                    <h5 class="page-header" style="color: brown;font-weight: bold;">SUB PROJECT NAME:<?php echo  $spnm;?></h5>
                  </div>
                  </div>
                    <!-- /.col-lg-12 -->
                    <?php if(isset($delmsg)){ echo "<b>" .$delmsg. "</b>"; } ?>
              </div>     
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
                   
    <span style="float:right;">
      <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Profile</button>
    </span>   

    <div class="tabbable-panel">
            <div class="tabbable-line">
              <ul class="nav nav-tabs tabtop">
                <?php
                  $mst = $_GET['id'];

                  /*-- get project value  --*/
                $getproj = mysqli_query($con,"SELECT x.sub_id,y.project_name FROM `prj_bill_material` x, `prj_order` y WHERE x.`id` = '$mst' AND x.`project_name` = y.`id` ");

                $getde = mysqli_fetch_object($getproj);
                 $subproid = $getde->sub_id;
                $projid =  $getde->project_name;

                $getpval = mysqli_query($con,"SELECT project_value,unit_cost from prj_valuation WHERE project_id='$projid' and subprj_id='$subproid' AND first_stage_aprrove='1' AND second_stage_aprrove='1'");
                 $respval =mysqli_fetch_object($getpval);

                 $project_value = $respval->project_value;
                 $unitvalue = $respval->unit_cost;

  
                $getqtys = mysqli_query($con,"SELECT bmqty_allvill,allbill_smqty,id from prj_village_qty where project_id='$projid' and subprj_id='$subproid'and first_stage_aprrove='1' and second_stage_aprrove='1'");

                   $res = mysqli_fetch_object($getqtys);
                   $bmqtyallv = $res->bmqty_allvill;
                   $bmqtyallb = $res->allbill_smqty;
                $countvillage = mysqli_num_rows($getqtys);

                   if($countvillage>0)
                   {
                   if($bmqtyallv=="Yes" && $bmqtyallb =="Yes"){
                   $_SESSION['unit']= $unitvalue;

                  }
                  elseif($bmqtyallv=="Yes" && $bmqtyallb =="No") {
                   
                   $_SESSION['unit']= $project_value;
                  }
                  elseif($bmqtyallv=="No" && $bmqtyallb =="Yes"){
                    $_SESSION['unit']= $unitvalue;
                  }
                  elseif($bmqtyallv=="No" && $bmqtyallb =="No"){
                   $_SESSION['unit']= $project_value;
                  }
                }

                /*--end --*/

                  $ft_arch = mysqli_query($con,"SELECT y.* FROM `prj_bill_material` x, `prj_bom_archive` y WHERE x.`id` = '$mst' AND x.`project_name`  = y.`project_id` GROUP BY y.`unique_id` ");
                  $cnt_arch = mysqli_num_rows($ft_arch);


                  $ft_status = mysqli_query($con,"SELECT * FROM `prj_bill_material`WHERE `id` = '$mst' AND   ((first_aprv_status='0' OR second_aprv_status='0') OR (first_aprv_status='2' OR second_aprv_status='2'))");
                    $cnt_stus = mysqli_num_rows($ft_status);

                  //echo $cnt_arch;
                  $kl = 1;
                  while($unarch = mysqli_fetch_object($ft_arch)){
                  //for($kl = 1; $kl <= $cnt_arch; $kl++){
                ?>
                <li <?php if($cnt_stus == '0'){ ?>class="active" <?php } ?>><a href="#tab_default<?php echo $kl;?>" data-toggle="tab" style="font-weight:bold;">Version <?php echo $kl; ?></a></li>
                <?php $kl++;} ?>

           <?php if($cnt_stus != '0'){ ?>
                  <li class="active"><a href="#tab_default<?php echo $cnt_arch+1; ?>" data-toggle="tab" style="font-weight:bold;">Version<?php echo $cnt_arch+1; ?></a></li>
            
               <?php } ?>
              </ul>

              <div class="tab-content margin-tops">
              <?php 


                $msti = $_GET['id'];

                $ft_arch1 = mysqli_query($con,"SELECT y.* FROM `prj_bill_material` x, `prj_bom_archive` y WHERE x.`id` = '$msti' AND x.`project_name`  = y.`project_id` GROUP BY y.`unique_id` ");
                $km = 1;
                while($unarch1 = mysqli_fetch_object($ft_arch1)){ 
              ?>
                <div class="tab-pane fade in " id="tab_default<?php echo $km; ?>">
                  <?php
                    $new_id = $_GET['id'];
                    $qr1 = mysqli_query($con,"SELECT y.`award_value`,y.`unique_id` FROM `prj_bill_material_archive` x, `prj_order` y WHERE x.`unique_id` = '$unarch1->unique_id' AND x.`project_name` = y.`id` ");
                    $ftc1 = mysqli_fetch_object($qr1);
                    $awrd = $ftc1->award_value;

                    $qr2 = mysqli_query($con,"SELECT * FROM `prj_order_add` WHERE `unique_id` = $ftc1->unique_id");
                    $ftc2 = mysqli_num_rows($qr2);

                   if($countvillage==0){

                    $_SESSION['unit'] = $awrd/$ftc2;
                    //echo "<b>Rs. " .number_format($_SESSION['unit']). "</b>";
                    }

                    $prid = $_GET['id'];
                    $mtid = $_GET['id'];

                      $get_totallls=0;
                      $vwb = mysqli_query($con,"SELECT DISTINCT z.*,x.`project_name` FROM `prj_bill_material_archive` x, `prj_bom_archive` y, `prj_sub_bms` z WHERE x.`unique_id` = '$unarch1->unique_id' AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = z.`id`");
                      while($ftvw = mysqli_fetch_object($vwb)){ 

                      if(($ptyp!='RESCO')||($ptyp!='Powerplant')){

                         if($countvillage>0)
                           {
                          if($bmqtyallv=="Yes" && $bmqtyallb =="Yes"){
                             $mqty= 1;
                              }
                            elseif($bmqtyallv=="Yes" && $bmqtyallb =="No") {
                              $get_same = mysqli_query($con,"SELECT SUM(`qty`) as tot_qty from prj_village_qty_detail where prj_vill_id ='$res->id' and bm='$ftvw->main_bms_id' AND bm_type='Supply'");
                            $res_qty  = mysqli_fetch_object($get_same);
                            $mqty= $res_qty->tot_qty;
                            }
                            elseif($bmqtyallv=="No" && $bmqtyallb =="Yes"){
                              $mqty ='1';
                            }
                            elseif($bmqtyallv=="No" && $bmqtyallb =="No"){
                              $get_same = mysqli_query($con,"SELECT SUM(`qty`) as tot_qty from prj_village_qty_detail where prj_vill_id ='$res->id' and bm='$ftvw->main_bms_id' AND bm_type='Supply'");
                            $res_qty  = mysqli_fetch_object($get_same);
                            $mqty= $res_qty->tot_qty;
                        
                            }
                            }else{
                            $mqty='1';
                           }
                          }else{
                           if($countvillage>0){ 
                           $get_same = mysqli_query($con,"SELECT SUM(`qty`) as tot_qty from prj_village_qty_detail where prj_vill_id ='$res->id' and bm='$ftvw->main_bms_id' AND bm_type='Supply'");
                            $res_qty  = mysqli_fetch_object($get_same);
                            $mqty= $res_qty->tot_qty;
                          }
                          else{
                              $mqty='1';
                          }

                         }
                          
                          if($ptyp=='EPC'){

                            $getqty = $mqty ;
                          }else{

                            $getqty ='1';

                          }                       

                         $resultmat = mysqli_query($con,"SELECT SUM(y.`total_amount`) AS total FROM `prj_bill_material_archive` x, `prj_bom_archive` y WHERE x.`unique_id`='$unarch1->unique_id' AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = $ftvw->id ");
                            $rowto = mysqli_fetch_object($resultmat);
                            $sumtotalm = $getqty*$rowto->total;
                         
                            $get_totallls = $get_totallls+$sumtotalm ; 
                        
                            //$get_totallls++;
                      }


                      //for Labour Expenses qty differ for epc type project and resco type project

                         $getlqw = mysqli_query($con,"SELECT  SUM(y.`qty`) as wto_qty,x.`id` as prjid from prj_village_qty x,prj_village_qty_detail y where x.project_id='$projid' and x.subprj_id='$subproid'and x.first_stage_aprrove='1' and x.second_stage_aprrove='1' AND y.bm_type='Work' and x.id=y.prj_vill_id");
                            $getlqw_labqyt  = mysqli_fetch_object($getlqw);
                            $getlqw_labqyt->wto_qty; // get Labour qty.
                            $get_pr = $getlqw_labqyt->prjid;

                          // deviation add in village qty

                    $get_check = mysqli_query($con,"SELECT standard_qty from  prj_village_qty_deviation  where  prj_vill_id ='$get_pr' ");          
                     $getcount = mysqli_num_rows($get_check);

                     //
             
                    $sumtotalm2 = $get_totallls;

                    $resultmat= mysqli_query($con,"SELECT SUM(y.`vendor_rate`) AS totalrate, SUM(y.`vendor_total`) AS totalvndr FROM `prj_bill_material_archive` x, `prj_bom_labour_archive` y WHERE x.`unique_id`='$unarch1->unique_id' AND x.`unique_id` = y.`unique_id`");
                    $rowto = mysqli_fetch_object($resultmat);
                    $sumtotalvrt = $rowto->totalrate;
                     if($ptyp == 'EPC')
                      {
                     $sumtotalv = $rowto->totalvndr;
                      }else if($ptyp == 'RESCO' && $getcount>0){
                       $sumtotalv = $rowto->totalvndr;
                      }else{
                       $sumtotalv = $rowto->totalvndr*$getlqw_labqyt->wto_qty;
                      }
                    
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


          
          <table class="table table-bordered" style="border: 3px double black;margin-top: 4px;">
            <?php if(($ptyp=='EPC') || ($ptyp=='Powerplant')){?>

            <tr style="font-weight: bold;">
                <td><h5><b>Project Cost</b></h5></td>
                
                <td style="text-align:right;">
                  <h5>
                  <?php
                    
                    echo "<b>Rs. ".number_format($_SESSION['unit'],2). "</b>";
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
            <?php } ?>
              <tr>
                <td style="text-align:left;"><h5><b>Total Investment</b></h5></td>
                
                <td style="text-align:right;">
                  <h5>
                    <?php

                    $ttlcst = $sumtotalv+$sumtotalm2;
                    $cntr = ($ttlcst*100)/$_SESSION['unit'];
                    //echo "<b>Rs. " .number_format($ttlcst,2). "</b>" ;
                  
                   if($ptyp!='RESCO')
                      {
                      $_SESSION['ttldc'] = $ttlcst+$stms+$decm+$tds+$gsti+$mngexp+$secdp; 
                     }else{

                    $_SESSION['ttldc'] =  $ttlcst+($fetchd->site_transport_percent/100)*($ttlcst)+($fetchd->dept_comision_percent/100)*($ttlcst)+($fetchd->tds_it_percent/100)*($ttlcst)+($fetchd->gst_percent_other/100)*($ttlcst)+($fetchd->management_exp_percent/100)*($ttlcst)+($fetchd->security_deposit_percent/100)*($ttlcst);

                    }
                    echo "<b>Rs. ".number_format($_SESSION['ttldc'],2) ."</b>"; 
                    ?>
                  </h5>
                </td>
                <td style="text-align:right;">
                  <h5>
                  <?php
                    $cntr = ($_SESSION['ttldc']*100)/$_SESSION['unit'];
                    if($cntr){
                    echo "<b>" .round($cntr,2)." %</b>";
                      }
                  ?>
                </h5>
                </td>
              </tr>
     <?php if($ptyp=='EPC') {?>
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
        <?php } ?>
        <?php if($ptyp=='RESCO') { ?>
             <tr>
                  <td style="text-align:left;"><h5><b>Unit Per kw</b></h5></td>
                  
                  <td style="text-align:right;"><h6><?php
                       
                          echo "<b style='color:green;'>" . round($_SESSION['ttldc']/$getlqw_labqyt->wto_qty,2)."</b>";
                       
                      ?></h6></td>
                  
              </tr>
            <?php } ?>
              <?php if($ptyp =='Powerplant'){ ?>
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
            <?php } ?>
          </table>

          <fieldset style="margin-top: 25px;">
          <legend>
            <h5><b>Material Details</b></h5>
          </legend>
                  <table class="table table-bordered table-hover" style="border: 3px double black;">
                    <tr style="text-align: center;font-weight: bold;border: 3px double black;background: lightcoral;">
                      <td>BMS</td>
                      <td>SUB BMS</td>
                      <td>UOM</td>
                      <td>NAME</td>
                      <td>QTY</td>
                      <td>RATE</td>
                      <td>GST RATE</td>
                      <td>TOTAL RATE</td>
                      <td>CONTRIBUTION IN SUPPLY</td>
                      <td>CONTRIBUTION IN BM</td>
                    </tr>

                    <?php
                      $mtid = $_GET['id'];
                      $totallls=0;
                    // echo  "SELECT DISTINCT z.*,x.`project_name` FROM `prj_bill_material_archive` x, `prj_bom_archive` y, `prj_sub_bms` z WHERE x.`unique_id` = '$unarch1->unique_id' AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = z.`id`";

                      $vwb = mysqli_query($con,"SELECT DISTINCT z.*,x.`project_name` FROM `prj_bill_material_archive` x, `prj_bom_archive` y, `prj_sub_bms` z WHERE x.`unique_id` = '$unarch1->unique_id' AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = z.`id`");
                      while($ftvw = mysqli_fetch_object($vwb)){ 
                        // $arr.$mtid = 1;
                        // echo $arr.$mtid;

                    ?>

                      <tr style="text-align: center;">
                        <td>
                          <?php
                            $mibm = mysqli_query($con,"SELECT `bms_supply`,`bms_supply_alias`,`bms_supply_uom` FROM prj_bms_supply_mstr WHERE id = $ftvw->main_bms_id; ");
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
                            <a style="color: coral;font-weight: bold;" onClick="window.open('bom_bms_dtls.php?sbm=<?php echo $ftvw->id;?>&bm_id=<?php echo  $mtid ;?>', '_blank','width=700,height=600')"><?php echo $ftvw->sub_bms; ?></a>
                          <?php //} else { echo "<span style='font-weight:bold;'>" . $ftvw->sub_bms . "</span>"; } ?>
                        </td>
                         <td>
                          <?php
                           
                            echo $ftmb->bms_supply_uom;
                          ?>
                        </td>
                        <td><?php echo $ftvw->alias_name ;?></td>
                        <td>
                          <?php 
                      if(($ptyp!='RESCO') || ($ptyp!='Powerplant')){

                         if($countvillage>0)
                           {
                          if($bmqtyallv=="Yes" && $bmqtyallb =="Yes"){
                             $mqty= 1;
                              }
                            elseif($bmqtyallv=="Yes" && $bmqtyallb =="No") {
                              $get_same = mysqli_query($con,"SELECT SUM(`qty`) as tot_qty from prj_village_qty_detail where prj_vill_id ='$res->id' and bm='$ftvw->main_bms_id' AND bm_type='Supply'");
                            $res_qty  = mysqli_fetch_object($get_same);
                            $mqty= $res_qty->tot_qty;
                            }
                            elseif($bmqtyallv=="No" && $bmqtyallb =="Yes"){
                              $mqty ='1';
                            }
                            elseif($bmqtyallv=="No" && $bmqtyallb =="No"){
                              $get_same = mysqli_query($con,"SELECT SUM(`qty`) as tot_qty from prj_village_qty_detail where prj_vill_id ='$res->id' and bm='$ftvw->main_bms_id' AND bm_type='Supply'");
                            $res_qty  = mysqli_fetch_object($get_same);
                            $mqty= $res_qty->tot_qty;
                        
                            }
                            }else{
                            $mqty='1';
                           }
                          }else{
                           if($countvillage>0){ 
                           $get_same = mysqli_query($con,"SELECT SUM(`qty`) as tot_qty from prj_village_qty_detail where prj_vill_id ='$res->id' and bm='$ftvw->main_bms_id' AND bm_type='Supply'");
                            $res_qty  = mysqli_fetch_object($get_same);
                            $mqty= $res_qty->tot_qty;
                          }
                          else{
                              $mqty='1';
                          }

                        }
                          ?>
                           <?php echo $mqty;?>

                          <?php  if($ptyp=='EPC'){

                            $getqty = $mqty ;
                          }else{

                            $getqty ='1';

                          }
                          ?>
                        
                        </td>
                        <td>
                          <?php
                            $prid = $_GET['id'];
              
                            $results = mysqli_query($con,"SELECT SUM(y.`total_pc`) AS totalbasic FROM `prj_bill_material_archive` x, `prj_bom_archive` y WHERE x.`unique_id`='$unarch1->unique_id' AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = $ftvw->id ");
                            $rowbase = mysqli_fetch_object($results); 
                            $sums = $rowbase->totalbasic;
                          ?>
                          <?php echo "Rs. " . number_format($sums,2);?>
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
                             $sumtotalm = $getqty*$rowto->total;

                            $resultmat21 = mysqli_query($con,"SELECT SUM(y.`total_amount`) AS total FROM `prj_bill_material_archive` x, `prj_bom_archive` y WHERE x.`unique_id`='$unarch1->unique_id' AND x.`unique_id` = y.`unique_id`");
                            $rowto21 = mysqli_fetch_object($resultmat21);
                          // echo $mqty;
                              //$sumtotalm21 = $rowto21->total;
                          ?>
                          <?php echo "Rs. " .number_format($sumtotalm,2); ?>
                         <?php  
                            $totallls = $totallls+$sumtotalm ; 
                           ?>
                        </td>
                        <td>
                          <?php
                            $cntr = ($sumtotalm*100)/$get_totallls;
                            echo round($cntr,2)." %";
                          ?>
                        </td>
                        <td></td>
                      </tr>

                    <?php
                    
                     } 
                     ?>

                    <tr>
                      <td colspan="5" style="text-align: left;"><h6><b>Total</b></h6></td>
                      
                      <td style="text-align: right;">
                        <?php
                          $prid = $_GET['id'];

                          $resultmat= mysqli_query($con,"SELECT SUM(y.`total_pc`) AS totalrate, SUM(y.`total_amount`) AS totalvndr FROM `prj_bill_material_archive` x, `prj_bom_archive` y WHERE x.`unique_id`= '$unarch1->unique_id' AND x.`unique_id` = y.`unique_id`");
                          $rowto = mysqli_fetch_object($resultmat); 
                          $sumtotalvrt = $rowto->totalrate;
                          //$sumtotalv = ($mqty)*($rowto->totalvndr);
                        ?>
                          <h6><?php echo "<b>Rs. " .number_format($sumtotalvrt,2). "</b>" ?></h6>
                      </td>
                      <td></td>
                      <td style="text-align: right;"><h6><?php echo "<b>Rs. " .number_format($totallls,2). "</b>" ?></h6></td>
                      <td></td>
                      <td style="text-align: right;">
                        <h6>
                          <?php
                             // $cntr = ($sumtotalv*100)/$_SESSION['unit'];

                          
                          $cntr = ($get_totallls*100)/$_SESSION['ttldc'];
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
                      <td>UOM</td>
                      <td>NAME</td>
                      <td>QTY</td>
                      <td>RATE</td>
                      <td>TOTAL RATE</td>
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
                $mibm = mysqli_query($con,"SELECT `bms_work`,`bms_work_alias`,`bms_work_uom` FROM prj_bms_work_mstr WHERE id = $fetch1->main_bms_id; ");
                $ftmb = mysqli_fetch_object($mibm);
                echo $ftmb->bms_work;
              ?>
            </td>
            
            <td>
              
              <a style="color: coral;font-weight: bold;" onClick="window.open('bom_lbr_arch_dtls.php?sbm=<?php echo $fetch1->id;?>&bm_id=<?php echo $unarch1->unique_id;?>', '_blank','width=700,height=600')"><?php echo $fetch1->sub_bms; ?></a>
            </td>
                <td><?php echo $ftmb->bms_work_uom;?></td>
            <td><?php echo $fetch1->alias_name; ?></td>
          <td>
             <?php 
              if($ptyp == 'EPC')
              {
             echo $fetch1->vendor_qty;  
              }else if($ptyp == 'RESCO' && $getcount>0){
                echo $fetch1->vendor_qty;

              }else {

                echo $getlqw_labqyt->wto_qty; 
              }
            ?>
         </td>
            <td style="text-align: right;">
              <?php
                $prid = $_GET['id'];
  
                $resultvnd = mysqli_query($con,"SELECT SUM(y.`vendor_rate`) AS vrt, SUM(y.`vendor_total`) AS vrttl FROM `prj_bill_material_archive` x, `prj_bom_labour_archive` y WHERE x.`unique_id`='$unarch1->unique_id' AND x.`unique_id` = y.`unique_id` AND y.`sub_work_lbr` = $fetch1->id ");
                $rowbasvnd = mysqli_fetch_object($resultvnd);

                $resultall = mysqli_query($con,"SELECT SUM(y.`vendor_total`) AS vrttl FROM `prj_bill_material_archive` x, `prj_bom_labour_archive` y WHERE x.`unique_id`='$unarch1->unique_id' AND x.`unique_id` = y.`unique_id`");
                $rowbasall = mysqli_fetch_object($resultall);

                $sumvnd = $rowbasvnd->vrt;

                if($ptyp == 'EPC')
                 {
                $sumvndttl = $rowbasvnd->vrttl;
                $sumvndall = $rowbasall->vrttl;
                 }else if($ptyp == 'RESCO' && $getcount>0){
                  
                $sumvndttl = $rowbasvnd->vrttl;
                $sumvndall = $rowbasall->vrttl; 
              
                  }else{
                 $sumvndttl = $rowbasvnd->vrttl*$getlqw_labqyt->wto_qty;
                 $sumvndall = $rowbasall->vrttl*$getlqw_labqyt->wto_qty;
                  }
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
        <td colspan="4" style="text-align: left;"><h6><b>Total</b></h6></td>
        <td></td>
        <td style="text-align: right;">
          <?php
            $prid = $_GET['id']; 

            $resultmat= mysqli_query($con,"SELECT SUM(y.`vendor_rate`) AS totalrate, SUM(y.`vendor_total`) AS totalvndr FROM `prj_bill_material_archive` x, `prj_bom_labour_archive` y WHERE x.`unique_id`='$unarch1->unique_id' AND x.`unique_id` = y.`unique_id`");
            $rowto = mysqli_fetch_object($resultmat); 
            $sumtotalvrt = $rowto->totalrate;
          
             if($ptyp == 'EPC')
                 {
              $sumtotalv = $rowto->totalvndr;
                 }else if($ptyp == 'RESCO' && $getcount>0){
                  
               $sumtotalv = $rowto->totalvndr;
              
                  }else{
              $sumtotalv = $rowto->totalvndr*$getlqw_labqyt->wto_qty;
                }
                
          ?>
            <h6><?php echo "<b>Rs. " .number_format($sumtotalvrt,2). "</b>" ?></h6>
        </td>
        <td style="text-align: right;"><h6><?php echo "<b>Rs. " .number_format($sumtotalv,2). "</b>" ?></h6></td>
        <td></td>
        <td style="text-align: right;">
          <h6>
            <?php
                $cntr = ($sumtotalv*100)/$_SESSION['ttldc'];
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
                
                $gettotalrate =$sumtotalv+$get_totallls; //$sumtotal->TOTAL RATE of Labour Expenses and $get_totallls->TOTAL RATE of Material Details


                if($ptyp!='RESCO'){
                $ttldde =$fetchd->site_transport_amount+$fetchd->dept_comision_amount+$fetchd->tds_it_amount+$fetchd->gst_amount+$fetchd->management_exp_amount+$fetchd->security_deposit_amount;
                }else{


                $ttldde = ($fetchd->site_transport_percent/100)*($gettotalrate)+($fetchd->dept_comision_percent/100)*($gettotalrate)+($fetchd->tds_it_percent/100)*($gettotalrate)+($fetchd->gst_percent_other/100)*($gettotalrate)+($fetchd->management_exp_percent/100)*($gettotalrate)+($fetchd->security_deposit_percent/100)*($gettotalrate);

              }
              ?>
              
              <tr style="text-align: center;font-weight: bold;background: lightcoral;">
                <td></td>
                <td><b>PERCENT</b></td>
                <td><b>AMOUNT</b></td>
                <td><b>CONTRIBUTION</b></td>
                <td><b>CONTRIBUTION IN INV</b></td>
              </tr>
              <?php  if($ptyp!='RESCO'){?>
              <tr>
                <td><b>Site Misc Transport Cost</b></td>
                <td><?php if (isset($fetchd->site_transport_percent)) { echo $fetchd->site_transport_percent." %"; } ?></td>
                <td><?php if (isset($fetchd->site_transport_amount)) { $stms = $fetchd->site_transport_amount; echo "Rs. ".$fetchd->site_transport_amount; }else{$stms = '0';} ?></td>
                <td style="text-align: right;" ><?php
                    $cntrs = ($stms*100)/$ttldde;
                    echo round($cntrs,2)." %";
                  ?>
                  </td>
                <td></td>
              </tr>
              <tr>
                <td><b>Dept Comission</b></td>
                <td><?php if (isset($fetchd->dept_comision_percent)) { echo $fetchd->dept_comision_percent." %"; } ?></td>
                <td><?php if (isset($fetchd->dept_comision_amount)) { $decm = $fetchd->dept_comision_amount; echo "Rs. ".$fetchd->dept_comision_amount; }else{$decm = '0';} ?></td>
                <td style="text-align: right;" ><?php
                    $cntrd = ($decm*100)/$ttldde;
                    echo round($cntrd,2)." %";
                  ?>
                  </td>
                <td></td>
              </tr>
              <tr>
                <td><b>TDS IT</b></td>
                <td><?php if (isset($fetchd->tds_it_percent)) { echo $fetchd->tds_it_percent." %"; } ?></td>
                <td><?php if (isset($fetchd->tds_it_amount)) { $tds = $fetchd->tds_it_amount; echo "Rs. ".$fetchd->tds_it_amount; }else{$tds = '0';} ?></td>
                 <td style="text-align: right;" ><?php
                    $cntrt = ($tds*100)/$ttldde;
                    echo round($cntrt,2)." %";
                  ?>
                  </td>
                <td></td>
              </tr>
              <tr>
                <td><b>GST</b></td>
                <td><?php if (isset($fetchd->gst_percent_other)) { echo $fetchd->gst_percent_other." %"; } ?></td>
                <td><?php if (isset($fetchd->gst_amount)) { $gsti = $fetchd->gst_amount; echo "Rs. ".$fetchd->gst_amount; }else{$gsti = '0';} ?></td>
                <td style="text-align: right;" >
                  <?php
                    $cntrg = ($gsti*100)/$ttldde;
                    echo round($cntrg,2)." %";
                  ?>
                  </td>
                <td></td>
              </tr>
              <tr>
                <td><b>Management Exp</b></td>
                <td><?php if (isset($fetchd->management_exp_percent)) { echo $fetchd->management_exp_percent." %"; } ?></td>
                <td><?php if (isset($fetchd->management_exp_amount)) { $mngexp = $fetchd->management_exp_amount; echo "Rs. ".$fetchd->management_exp_amount; }else{$mngexp = '0';} ?></td>
                <td style="text-align: right;" >
                  <?php
                    $cntrm = ($mngexp*100)/$ttldde;
                    echo round($cntrm,2)." %";
                  ?></td>
                <td></td>
              </tr>
              <tr>
                <td><b>Security Deposit</b></td>
                <td><?php if (isset($fetchd->security_deposit_percent)) { echo $fetchd->security_deposit_percent." %"; } ?></td>
                <td><?php if (isset($fetchd->security_deposit_amount)) { $secdp = $fetchd->security_deposit_amount; echo "Rs. ".$fetchd->security_deposit_amount; }else{$secdp = '0';} ?></td>
                <td style="text-align: right;"><?php
                    $cntrse = ($secdp*100)/$ttldde;
                    echo round($cntrse,2)." %";
                  ?></td>
                <td></td>
              </tr>
              <tr>
                <td><b>Total</b></td>
                <td></td>
                <td><?php $ttldc = $stms+$decm+$tds+$gsti+$mngexp+$secdp; echo "<b>Rs. ".number_format($ttldc,2)."</b>"; ?></td>
                <td></td>
                <td style="text-align: right;"><b><?php
                    $cntrse = ($ttldc*100)/$_SESSION['ttldc'];
                    echo round($cntrse,2)." %";
                  ?></b></td>
              </tr>
            <?php } else{

                $gettotalrate =$sumtotalv+$get_totallls //$sumtotal->TOTAL RATE of Labour Expenses and $get_totallls->TOTAL RATE of Material Details

              ?>

                      <tr>
                        <td><b>Site Misc Transport Cost</b></td>
                        <td><?php if (isset($fetchd->site_transport_percent)) { echo $fetchd->site_transport_percent." %"; } ?></td>
                        <td><?php if (isset($fetchd->site_transport_percent)) { $stms = ($fetchd->site_transport_percent/100)*($gettotalrate); echo "Rs. ".($fetchd->site_transport_percent/100)*($gettotalrate); }else{$stms = '0';} ?></td>
                         
                        <td style="text-align: right;" ><?php
                            $cntrs = ($stms*100)/$ttldde;
                            echo round($cntrs,2)." %";
                          ?>
                        </td>
                        <td></td>
                      </tr>
                      <tr>
                        <td><b>Dept Comission</b></td>
                        <td><?php if (isset($fetchd->dept_comision_percent)) { echo $fetchd->dept_comision_percent." %"; } ?></td>
                        <td><?php if (isset($fetchd->dept_comision_percent)) { $decm = ($fetchd->dept_comision_percent/100)*($gettotalrate); echo "Rs. ".($fetchd->dept_comision_percent/100)*($gettotalrate); }else{$decm = '0';} ?></td>
                        <td style="text-align: right;" ><?php
                            $cntrd = ($decm*100)/$ttldde;
                            echo round($cntrd,2)." %";
                          ?>
                          </td>
                        <td></td>
                      </tr>
                      <tr>
                        <td><b>TDS IT</b></td>
                      <td><?php if (isset($fetchd->tds_it_percent)) { echo $fetchd->tds_it_percent." %";} ?></td>
                        <td><?php if (isset($fetchd->tds_it_percent)) {$tds = ($fetchd->tds_it_percent/100)*($gettotalrate);  echo "Rs. ".($fetchd->tds_it_percent/100)*($gettotalrate); }else{$tds = '0';} ?></td>
                        <td style="text-align: right;" ><?php
                            $cntrt = ($tds*100)/$ttldde;
                            echo round($cntrt,2)." %";
                          ?>
                          </td>
                        <td></td>
                      </tr>
                      <tr>
                        <td><b>GST</b></td>
                        <td><?php if (isset($fetchd->gst_percent_other)) { echo $fetchd->gst_percent_other." %"; } ?></td>
                        <td><?php if (isset($fetchd->gst_percent_other)) { $gsti = ($fetchd->gst_percent_other/100)*($gettotalrate); echo "Rs. ".($fetchd->gst_percent_other/100)*($gettotalrate); }else{$gsti = '0';} ?></td>
                        <td style="text-align: right;" >
                          <?php
                            $cntrg = ($gsti*100)/$ttldde;
                            echo round($cntrg,2)." %";;
                          ?>
                          </td>
                          <td></td>
                      </tr>
                      <tr>
                        <td><b>Management Exp</b></td>
                        <td><?php if (isset($fetchd->management_exp_percent)) { echo $fetchd->management_exp_percent." %"; } ?></td>
                        <td><?php if (isset($fetchd->management_exp_percent)) { $mngexp = ($fetchd->management_exp_percent/100)*($gettotalrate); echo "Rs. ".($fetchd->management_exp_percent/100)*($gettotalrate); }else{$mngexp = '0';} ?></td>
                        <td style="text-align: right;" >
                          <?php
                            $cntrm = ($mngexp*100)/$ttldde;
                            echo round($cntrm,2)." %";
                          ?></td>
                        <td></td>
                      </tr>
                      <tr>
                        <td><b>Security Deposit</b></td>
                        <td><?php if (isset($fetchd->security_deposit_percent)) { echo $fetchd->security_deposit_percent." %"; } ?></td>
                        <td><?php if (isset($fetchd->security_deposit_percent)) { $secdp =($fetchd->security_deposit_percent/100)*($gettotalrate); echo "Rs. ".($fetchd->security_deposit_percent/100)*($gettotalrate);}else{$secdp = '0';} ?></td>
                         <td style="text-align: right;"><?php
                            $cntrse = ($secdp*100)/$ttldde;
                            echo round($cntrse,2)." %";
                          ?></td>
                        <td></td>
                      </tr>
                      <tr>
                        <td><b>Total</b></td>
                        <td></td>
                        <td><?php $ttldc = $stms+$decm+$tds+$gsti+$mngexp+$secdp; echo "<b>Rs. ".number_format($ttldc,2) ."</b>"; ?></td>
                       
                        <td></td>
                         <td style="text-align: right;"><b><?php
                            $cntrse = ($ttldc*100)/$_SESSION['ttldc'];
                            echo round($cntrse,2)." %";
                          ?></b></td>
                      </tr>

            <?php } ?>
            </table>
          </fieldset>
              <table class="table table-bordered table-hover table-responsive">
              <tbody><tr id="disp1">
                <th>Sl. No</th>
                <th>Status</th>
                <th>By</th>
                <th>Date</th>
                <th>Messgae</th>  
              </tr>
          <?php 
            $resultapp = mysqli_query($con,"SELECT * from prj_bill_mat_approve where prjbill_id =".$_GET['id']." AND v_type='$km'");
            $a=1;
            while($ftchappv = mysqli_fetch_object($resultapp)){
          ?>
              <tr>
                <td><?=$a;?></td>
                <td> 
                  <?php 
                  if($ftchappv->status == '2'){
                         echo "<b style='color:green;'>Approved</b>";
                         }
                        if($ftchappv->status == '3'){
                        echo "<b style='color:orange;'>Recheck Project Department</b>";
                         }
                         if($ftchappv->status == '1'){
                         echo "<b style='color:blue;'>Passed</b>";
                         }
                        if($ftchappv->status == '4'){
                             echo "<b style='color:red;'>Rejected</b>";
                        }
                        if($ftchappv->status == '5'){
                             echo "<b style='color:red;'>Recheck Purchase Department</b>";
                        }
                        if($ftchappv->status == '0'){
                             echo "<b style='color:red;'>Raised</b>";
                        }
                  ?>    
                </td>
                <td><?=empname($con,$ftchappv->approve_by)?></td>
                <td><?=$ftchappv->approve_date;?></td>
                <td><?=$ftchappv->dtlmsg;?></td>
                   </tr>
            <?php 
            $a++;
            }
            ?>

            </tbody>
              </table>  
        </div>
                <?php $km++; } ?>

                 <!-- Only for first time BOM show -->
              
          <div class="tab-pane fade in active" id="tab_default<?php echo $cnt_arch+1; ?>">
          <?php
            $new_id = $_GET['id'];

            /*-- get project value  --*/
                $getproj = mysqli_query($con,"SELECT x.sub_id,y.project_name FROM `prj_bill_material` x, `prj_order` y WHERE x.`id` = '$new_id' AND x.`project_name` = y.`id` ");

                $getde = mysqli_fetch_object($getproj);
                 $subproid = $getde->sub_id;
                $projid =  $getde->project_name;
             


                $getpval = mysqli_query($con,"SELECT project_value,unit_cost from prj_valuation WHERE project_id='$projid' and subprj_id='$subproid' AND first_stage_aprrove='1' AND second_stage_aprrove='1' ");
                 $respval =mysqli_fetch_object($getpval);

                 $project_value = $respval->project_value;
                 $unitvalue = $respval->unit_cost;


                  // get sum of work qty form village qty for resco type project. 

                      $getlqw = mysqli_query($con,"SELECT  SUM(y.`qty`) as wto_qty,x.`id` as prjid from prj_village_qty x,prj_village_qty_detail y where x.project_id='$projid' and x.subprj_id='$subproid'and x.first_stage_aprrove='1' and x.second_stage_aprrove='1' AND y.bm_type='Work' and x.id=y.prj_vill_id");
                            $getlqw_labqyt  = mysqli_fetch_object($getlqw);
                            $getlqw_labqyt->wto_qty; // get Labour qty.
                            $get_pr = $getlqw_labqyt->prjid;
                       //

                  //check deviation in resco type project

                    $get_check = mysqli_query($con,"SELECT standard_qty from  prj_village_qty_deviation  where  prj_vill_id ='$get_pr' ");          
                     $getcount = mysqli_num_rows($get_check);



                  //

  
                $getqtys = mysqli_query($con,"SELECT bmqty_allvill,allbill_smqty,id from prj_village_qty where project_id='$projid' and subprj_id='$subproid'and first_stage_aprrove='1' and second_stage_aprrove='1'");

                  $countvillage = mysqli_num_rows($getqtys);
                   if($countvillage>0)
                   {

                   $res = mysqli_fetch_object($getqtys);
                   $bmqtyallv = $res->bmqty_allvill;
                   $bmqtyallb = $res->allbill_smqty;

                   if($bmqtyallv=="Yes" && $bmqtyallb =="Yes"){
                   $_SESSION['unit']= $unitvalue;

                    }
                  elseif($bmqtyallv=="Yes" && $bmqtyallb =="No") {
                   
                   $_SESSION['unit']= $project_value;
                  }
                  elseif($bmqtyallv=="No" && $bmqtyallb =="Yes"){
                    $_SESSION['unit']= $unitvalue;
                  }
                  elseif($bmqtyallv=="No" && $bmqtyallb =="No"){
                   $_SESSION['unit']= $project_value;
                  }

                }
                /*--end --*/
              $qr1 = mysqli_query($con,"SELECT y.`award_value`,y.`unique_id` FROM `prj_bill_material` x, `prj_order` y WHERE x.`id` = $new_id AND x.`project_name` = y.`id` ");
              $ftc1 = mysqli_fetch_object($qr1);
              $awrd = $ftc1->award_value;

              $qr2 = mysqli_query($con,"SELECT * FROM `prj_order_add` WHERE `unique_id` = $ftc1->unique_id");
              $ftc2 = mysqli_num_rows($qr2);
            
             if($countvillage==0){

                    $_SESSION['unit'] = $awrd/$ftc2;
                    //echo "<b>Rs. " .number_format($_SESSION['unit']). "</b>";
                    }

                $prid = $_GET['id'];
                $mtid = $_GET['id'];
                $get_totallls=0;
                      $vwb = mysqli_query($con,"SELECT DISTINCT z.*,x.`project_name` FROM `prj_bill_material` x, `prj_material_info` y, `prj_sub_bms` z WHERE x.`id` = $mtid AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = z.`id`");
                  while($ftvw = mysqli_fetch_object($vwb)){ 
                      if(($ptyp!='RESCO')|| ($ptyp!='Powerplant')){
                           if($countvillage>0)
                                 {
                                if($bmqtyallv=="Yes" && $bmqtyallb =="Yes"){
                                   $mqty= 1;
                                    }
                                  elseif($bmqtyallv=="Yes" && $bmqtyallb =="No") {
                                    $get_same = mysqli_query($con,"SELECT SUM(`qty`) as tot_qty from prj_village_qty_detail where prj_vill_id ='$res->id' and bm='$ftvw->main_bms_id' AND bm_type='Supply'");
                                  $res_qty  = mysqli_fetch_object($get_same);
                                  $mqty= $res_qty->tot_qty;
                                  }
                                  elseif($bmqtyallv=="No" && $bmqtyallb =="Yes"){
                                    $mqty ='1';
                                  }
                                  elseif($bmqtyallv=="No" && $bmqtyallb =="No"){
                                    $get_same = mysqli_query($con,"SELECT SUM(`qty`) as tot_qty from prj_village_qty_detail where prj_vill_id ='$res->id' and bm='$ftvw->main_bms_id' AND bm_type='Supply'");
                                  $res_qty  = mysqli_fetch_object($get_same);
                                  $mqty= $res_qty->tot_qty;
                              
                                  }
                                  }else{
                                  $mqty='1';
                                 }
                              }
                              else{
                                 if($countvillage>0){ 
                                 $get_same = mysqli_query($con,"SELECT SUM(`qty`) as tot_qty from prj_village_qty_detail where prj_vill_id ='$res->id' and bm='$ftvw->main_bms_id' AND bm_type='Supply'");
                                  $res_qty  = mysqli_fetch_object($get_same);
                                  $mqty= $res_qty->tot_qty;
                                  }
                                  else{
                                    $mqty='1';
                                  }

                               }
                               
                                if($ptyp=='EPC'){

                                  $getqty = $mqty ;
                                }else{

                                  $getqty ='1';

                                }

                                 $resultmat = mysqli_query($con,"SELECT SUM(y.`total_amount`) AS total FROM `prj_bill_material` x, `prj_material_info` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = $ftvw->id AND y.aprv_status!='2'");
                                  $rowto = mysqli_fetch_object($resultmat); 
                                  $sumtotalm = $getqty*$rowto->total;
                               
                                  $get_totallls = $get_totallls+$sumtotalm ; 

                            }
                  
                             

                          //
           // $resultmat = mysqli_query($con,"SELECT SUM(y.`total_pc`) AS total, SUM(y.`gst_value`) AS gt, SUM(y.`total_amount`) AS ttlamt FROM `prj_bill_material` x, `prj_material_info` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id`");
           // $rowto = mysqli_fetch_object($resultmat); 
            //$sumtotalm = $rowto->total;
           // $sumtotalm1 = $rowto->gt;
            $sumtotalm2 = $get_totallls;

            $resultmat= mysqli_query($con,"SELECT SUM(y.`vendor_rate`) AS totalrate, SUM(y.`vendor_total`) AS totalvndr FROM `prj_bill_material` x, `prj_bom_labour` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id`");
            $rowto = mysqli_fetch_object($resultmat); 
            $sumtotalvrt = $rowto->totalrate;
             if($ptyp == 'EPC')
              {
             $sumtotalv = $rowto->totalvndr;
              }else  if($ptyp == 'RESCO' && $getcount>0){
               $sumtotalv = $rowto->totalvndr;
             }else{

               $sumtotalv = $rowto->totalvndr*$getlqw_labqyt->wto_qty;
             }
          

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
          <div id="download"><a href="download_bom_assign.php?id=<?php echo $new_id;?>" class="btn btn-primary btn-xs" style="float: right; height:20px; margin-right: 20px; text-decoration:none;"><b>Download</b></a></div> 
          <table class="table table-bordered" style="border: 3px double black;margin-top: 2px;">
            <?php if(($ptyp=='EPC') || ($ptyp=='Powerplant')) {?>
                <tr style="font-weight: bold;">

                    <td><h5><b>Project Cost</b></h5></td>
                    
                    <td style="text-align:right;">
                      <h5>
                      <?php
                        
                        echo "<b>Rs. " .number_format(($_SESSION['unit']),2). "</b>";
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
            <?php } ?>
              <tr>
                <td style="text-align:left;"><h5><b>Total Investment</b></h5></td>
                
                <td style="text-align:right;">
                  <h5>
                    <?php

                    $ttlcst = $sumtotalv+$sumtotalm2;
                    $cntr = ($ttlcst*100)/$_SESSION['unit'];
                    //echo "<b>Rs. " .number_format($ttlcst,2). "</b>" ;
                  
                  if($ptyp!='RESCO')
                      {
                      $_SESSION['ttldc'] = $ttlcst+$stms+$decm+$tds+$gsti+$mngexp+$secdp; 
                     }else{

                    $_SESSION['ttldc'] =  $ttlcst+($fetchd->site_transport_percent/100)*($ttlcst)+($fetchd->dept_comision_percent/100)*($ttlcst)+($fetchd->tds_it_percent/100)*($ttlcst)+($fetchd->gst_percent_other/100)*($ttlcst)+($fetchd->management_exp_percent/100)*($ttlcst)+($fetchd->security_deposit_percent/100)*($ttlcst);

                    }
                    echo "<b>Rs. ".number_format($_SESSION['ttldc'],2) ."</b>"; 
                    ?>
                  </h5>
                </td>
                <td style="text-align:right;">
                  <h5>
                  <?php
                    $cntr = ($_SESSION['ttldc']*100)/$_SESSION['unit'];
                    if($cntr){
                    echo "<b>" .round($cntr,2)." %</b>";
                  }
                  ?>
                </h5>
                </td>
              </tr>

          <?php if($ptyp=='EPC') {?>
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
            <?php } ?>
       <?php if($ptyp=='RESCO') { ?>
             <tr>
                  <td style="text-align:left;"><h5><b>Unit Per kw</b></h5></td>
                  
                  <td style="text-align:right;"><h6><?php
                       
                          echo "<b style='color:green;'>" . round($_SESSION['ttldc']/$getlqw_labqyt->wto_qty,2)."</b>";
                       
                      ?></h6></td>
                  
              </tr>
            <?php } ?>

               <?php if($ptyp=='Powerplant') { ?>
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
            <?php } ?>
          </table>
          <fieldset>
            <legend><h5><b>Material Details</b></h5></legend>
                  <table class="table table-bordered table-hover" style="border: 3px double black;">
                    <tr style="text-align: center;font-weight: bold;border: 3px double black;background: lightcoral;">
                      <td>BMS</td>
                      <td>SUB BMS</td>
                      <td>UMO</td>
                      <td>NAME</td>
                      <td>QTY</td>
                      <td>RATE</td>
                      <td>GST RATE</td>
                      <td>TOTAL RATE</td>
                      <td>CONTRIBUTION IN SUPPLY</td>
                      <td>CONTRIBUTION IN BM</td>
                    </tr>

                    <?php
                      $mtid = $_GET['id'];
                        $totallls=0;
                      $vwb = mysqli_query($con,"SELECT DISTINCT z.*,x.`project_name` FROM `prj_bill_material` x, `prj_material_info` y, `prj_sub_bms` z WHERE x.`id` = $mtid AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = z.`id`");
                      while($ftvw = mysqli_fetch_object($vwb)){ 
                        // $arr.$mtid = 1;
                        // echo $arr.$mtid;

                    ?>

                      <tr style="text-align: center;">
                        <td>
                          <?php
                            $mibm = mysqli_query($con,"SELECT `bms_supply`,`bms_supply_alias`,`bms_supply_uom` FROM prj_bms_supply_mstr WHERE id = $ftvw->main_bms_id; ");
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
                          <td>
                          <?php
                           
                            echo $ftmb->bms_supply_uom;
                          ?>
                        </td>
                        <td><?php echo $ftvw->alias_name;?></td>
                         <td>
                          <?php 

                        if(($ptyp !='RESCO') || ($ptyp !='Powerplant')){
    
                         if($countvillage>0)
                           {
                          if($bmqtyallv=="Yes" && $bmqtyallb =="Yes"){
                             $mqty= 1;
                              }
                            elseif($bmqtyallv=="Yes" && $bmqtyallb =="No") {
                              $get_same = mysqli_query($con,"SELECT SUM(`qty`) as tot_qty from prj_village_qty_detail where prj_vill_id ='$res->id' and bm='$ftvw->main_bms_id' AND bm_type='Supply'");
                            $res_qty  = mysqli_fetch_object($get_same);
                            $mqty= $res_qty->tot_qty;
                            }
                            elseif($bmqtyallv=="No" && $bmqtyallb =="Yes"){
                              $mqty ='1';
                            }
                            elseif($bmqtyallv=="No" && $bmqtyallb =="No"){
                              $get_same = mysqli_query($con,"SELECT SUM(`qty`) as tot_qty from prj_village_qty_detail where prj_vill_id ='$res->id' and bm='$ftvw->main_bms_id' AND bm_type='Supply'");
                            $res_qty  = mysqli_fetch_object($get_same);
                            $mqty= $res_qty->tot_qty;
                            $mqty;
                            }
                          }else{
                            $mqty='1';
                          }
                         }else{
                           if($countvillage>0){ 
                           $get_same = mysqli_query($con,"SELECT SUM(`qty`) as tot_qty from prj_village_qty_detail where prj_vill_id ='$res->id' and bm='$ftvw->main_bms_id' AND bm_type='Supply'");
                            $res_qty  = mysqli_fetch_object($get_same);
                            $mqty= $res_qty->tot_qty;
                          }
                          else{
                              $mqty='1';
                          }

                         }


                          ?>

                           <?php  if($ptyp=='EPC'){

                            $getqty = $mqty ;
                            }else{

                            $getqty ='1';

                          }
                          ?>
                           <?php echo $mqty; ?>
                        </td>
                        <td>
                          <?php
                            $prid = $_GET['id']; 
              
                            $results = mysqli_query($con,"SELECT SUM(y.`total_pc`) AS totalbasic FROM `prj_bill_material` x, `prj_material_info` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = $ftvw->id AND aprv_status!='2'");
                            $rowbase = mysqli_fetch_object($results); 
                            $sums = $rowbase->totalbasic;
                          ?>
                          <?php echo "Rs. " . number_format($sums,2); ?>
                        </td>
                        <td>
                          <?php
                            $results1 = mysqli_query($con,"SELECT SUM(y.`gst_value`) AS gsttl FROM `prj_bill_material` x, `prj_material_info` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = $ftvw->id AND aprv_status!='2'");
                            $rowbase1 = mysqli_fetch_object($results1); 
                            $sums1 = $rowbase1->gsttl;

                          ?>
                          <?php echo "Rs. " . number_format($sums1,2); ?>
                        </td>
                        <td>
                          <?php
                            $resultmat = mysqli_query($con,"SELECT SUM(y.`total_amount`) AS total FROM `prj_bill_material` x, `prj_material_info` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = $ftvw->id AND y.aprv_status!='2'");
                            $rowto = mysqli_fetch_object($resultmat); 
                            $sumtotalm = ($getqty)*($rowto->total);

                            $resultmat21 = mysqli_query($con,"SELECT SUM(y.`total_amount`) AS total FROM `prj_bill_material` x, `prj_material_info` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id` and y.aprv_status!='2'");
                            $rowto21 = mysqli_fetch_object($resultmat21); 
                           // $sumtotalm21 = $rowto21->total;
                          ?>
                          <?php echo "Rs. " .number_format($sumtotalm,2); ?>
                          <?php  
                            $totallls = $totallls+$sumtotalm ; 
                           ?>
                        </td>
                        <td>
                          <?php
                            $cntr = ($sumtotalm*100)/$get_totallls;
                            echo round($cntr,2)." %";
                          ?>
                        </td>
                        <td></td>
                      </tr>

                    <?php } ?>

                    <tr>
                      <td colspan="5" style="text-align: left;"><h6><b>Total</b></h6></td>
                      
                      <td style="text-align: right;">
                        <?php
                          $prid = $_GET['id']; 

                          $resultmat= mysqli_query($con,"SELECT SUM(y.`total_pc`) AS totalrate, SUM(y.`total_amount`) AS totalvndr FROM `prj_bill_material` x, `prj_material_info` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id`");
                          $rowto = mysqli_fetch_object($resultmat); 
                          $sumtotalvrt = $rowto->totalrate;
                          //$sumtotalv = $rowto->totalvndr;
                        ?>
                          <h6><?php echo "<b>Rs. " .number_format($sumtotalvrt,2). "</b>" ?></h6>
                      </td>
                      <td></td>
                      <td style="text-align: right;"><h6><?php echo "<b>Rs. " .number_format($totallls,2). "</b>" ?></h6></td>
                      <td></td>
                      <td style="text-align: right;">
                        <h6>
                          <?php
                              $cntr = ($get_totallls*100)/$_SESSION['ttldc'];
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
                <td>UOM</td>
                <td>NAME</td>
                <td>QTY</td>
                <td>RATE</td>
                <td>TOTAL RATE</td>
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
                $mibm = mysqli_query($con,"SELECT `bms_work`,`bms_work_alias`,`bms_work_uom` FROM prj_bms_work_mstr WHERE id = $fetch1->main_bms_id; ");
                $ftmb = mysqli_fetch_object($mibm);
                echo $ftmb->bms_work;
              ?>
            </td>
            
            <td>
              <a style="color: coral;font-weight: bold;" onClick="window.open('bom_lbr_dtls.php?sbm=<?php echo $fetch1->id;?>&bm_id=<?php echo $ftid;?>', '_blank','width=700,height=600')"><?php echo $fetch1->sub_bms; ?></a>
            </td>
           
              <td><?php echo $ftmb->bms_work_uom;?></td>
            <td><?php echo $fetch1->alias_name; ?></td>
            <td> 
            <?php 
              if($ptyp == 'EPC')
              {
             echo $fetch1->vendor_qty;  
              }else if($ptyp == 'RESCO' && $getcount>0){
                echo $fetch1->vendor_qty;

              }else {

                echo $getlqw_labqyt->wto_qty; 
              }

            ?></td>
            <td style="text-align: right;">
              <?php
                $prid = $_GET['id'];
  
                $resultvnd = mysqli_query($con,"SELECT SUM(y.`vendor_rate`) AS vrt, SUM(y.`vendor_total`) AS vrttl FROM `prj_bill_material` x, `prj_bom_labour` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id` AND y.`sub_work_lbr` = $fetch1->id ");
                
                $rowbasvnd = mysqli_fetch_object($resultvnd);

                $resultall = mysqli_query($con,"SELECT SUM(y.`vendor_total`) AS vrttl FROM `prj_bill_material` x, `prj_bom_labour` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id`");

                $rowbasall = mysqli_fetch_object($resultall);

                $sumvnd = $rowbasvnd->vrt;
               

                if($ptyp == 'EPC')
                 {
                $sumvndttl = $rowbasvnd->vrttl;
                $sumvndall = $rowbasall->vrttl;
                 }else if($ptyp == 'RESCO' && $getcount>0){

                $sumvndttl = $rowbasvnd->vrttl;
                $sumvndall = $rowbasall->vrttl; 
              
                  }else{
                $sumvndttl = $rowbasvnd->vrttl*$getlqw_labqyt->wto_qty;
                 $sumvndall = $rowbasall->vrttl*$getlqw_labqyt->wto_qty;
                  }

                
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
        <td colspan="4" style="text-align: left;"><h6><b>Total</b></h6></td>
        <td></td>
        <td style="text-align: right;">
          <?php
            $prid = $_GET['id']; 

            $resultmat= mysqli_query($con,"SELECT SUM(y.`vendor_rate`) AS totalrate, SUM(y.`vendor_total`) AS totalvndr FROM `prj_bill_material` x, `prj_bom_labour` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id`");
            $rowto = mysqli_fetch_object($resultmat); 
            $sumtotalvrt = $rowto->totalrate;

           if($ptyp == 'EPC')
                 {
                  $sumtotalv = $rowto->totalvndr;
                 }else if($ptyp == 'RESCO' && $getcount>0){
                  
                $sumtotalv = $rowto->totalvndr;
              
                  }else{
              $sumtotalv = $rowto->totalvndr*$getlqw_labqyt->wto_qty;
                }

          
          ?>
            <h6><?php echo "<b>Rs. " .number_format($sumtotalvrt,2). "</b>"?></h6>
        </td>
        <td style="text-align: right;"><h6><?php echo "<b>Rs. " .number_format($sumtotalv,2). "</b>" ?></h6></td>
        <td></td>
        <td style="text-align: right;">
          <h6>
            <?php
                $cntr = ($sumtotalv*100)/$_SESSION['ttldc'];
                echo "<b>" .round($cntr,2)." %</b>";
              ?>
          </h6>
        </td>
      </tr>                                          
      </table>

    

          </fieldset>


          <fieldset>
            <legend><h5><b>Deduction Details</b></h5></legend>

            <?php  $sumtotalv;?>
            
            <table class="table table-bordered table-hover" style="border: 3px double black;">
              <?php
                $proid = $_GET['id'];
                $sql_fetchd = mysqli_query($con,"SELECT x.*,z.project_name FROM `prj_bom_deduction` x, `prj_bill_material` z WHERE z.`id` = $proid  AND  x.`unique_id` = z.`unique_id` AND x.`status` ='1'");
                $fetchd = mysqli_fetch_object($sql_fetchd);



                $gettotalrate =$sumtotalv+$get_totallls; //$sumtotal->TOTAL RATE of Labour Expenses and $get_totallls->TOTAL RATE of Material Details


               
               if($ptyp !='RESCO')
                 {
                $ttldde =$fetchd->site_transport_amount+$fetchd->dept_comision_amount+$fetchd->tds_it_amount+$fetchd->gst_amount+$fetchd->management_exp_amount+$fetchd->security_deposit_amount;
                }else{

                $ttldde = ($fetchd->site_transport_percent/100)*($gettotalrate)+($fetchd->dept_comision_percent/100)*($gettotalrate)+($fetchd->tds_it_percent/100)*($gettotalrate)+($fetchd->gst_percent_other/100)*($gettotalrate)+($fetchd->management_exp_percent/100)*($gettotalrate)+($fetchd->security_deposit_percent/100)*($gettotalrate);

              }
              ?>
              
              <tr style="text-align: center;font-weight: bold;background: lightcoral;">
                <td></td>
                <td><b>Percent</b></td>
                <td><b>Amount</b></td>
                <td><b>CONTRIBUTION</b></td>
                <td><b>CONTRIBUTION IN INV</b></td>
              </tr>

              <?php 
              if($ptyp !='RESCO')
                 {
                  ?>
                      <tr>
                        <td><b>Site Misc Transport Cost</b></td>
                        <td><?php if (isset($fetchd->site_transport_percent)) { echo $fetchd->site_transport_percent." %"; } ?></td>
                        <td><?php if (isset($fetchd->site_transport_amount)) { $stms = $fetchd->site_transport_amount; echo "Rs. ".$fetchd->site_transport_amount; }else{$stms = '0';} ?></td>
                         
                        <td style="text-align: right;" ><?php
                            $cntrs = ($stms*100)/$ttldde;
                            echo round($cntrs,2)." %";
                          ?>
                        </td>
                        <td></td>
                      </tr>
                      <tr>
                        <td><b>Dept Comission</b></td>
                        <td><?php if (isset($fetchd->dept_comision_percent)) { echo $fetchd->dept_comision_percent." %"; } ?></td>
                        <td><?php if (isset($fetchd->dept_comision_amount)) { $decm = $fetchd->dept_comision_amount; echo "Rs. ".$fetchd->dept_comision_amount; }else{$decm = '0';} ?></td>
                        <td style="text-align: right;" ><?php
                            $cntrd = ($decm*100)/$ttldde;
                            echo round($cntrd,2)." %";
                          ?>
                          </td>
                        <td></td>
                      </tr>
                      <tr>
                        <td><b>TDS IT</b></td>
                      <td><?php if (isset($fetchd->tds_it_percent)) { echo $fetchd->tds_it_percent." %";} ?></td>
                        <td><?php if (isset($fetchd->tds_it_amount)) { $tds = $fetchd->tds_it_amount; echo "Rs. ".$fetchd->tds_it_amount; }else{$tds = '0';} ?></td>
                        <td style="text-align: right;" ><?php
                            $cntrt = ($tds*100)/$ttldde;
                            echo round($cntrt,2)." %";
                          ?>
                          </td>
                        <td></td>
                      </tr>
                      <tr>
                        <td><b>GST</b></td>
                        <td><?php if (isset($fetchd->gst_percent_other)) { echo $fetchd->gst_percent_other." %"; } ?></td>
                        <td><?php if (isset($fetchd->gst_amount)) { $gsti = $fetchd->gst_amount; echo "Rs. ".$fetchd->gst_amount; }else{$gsti = '0';} ?></td>
                        <td style="text-align: right;" >
                          <?php
                            $cntrg = ($gsti*100)/$ttldde;
                            echo round($cntrg,2)." %";
                          ?>
                          </td>
                          <td></td>
                      </tr>
                      <tr>
                        <td><b>Management Exp</b></td>
                        <td><?php if (isset($fetchd->management_exp_percent)) { echo $fetchd->management_exp_percent." %"; } ?></td>
                        <td><?php if (isset($fetchd->management_exp_amount)) { $mngexp = $fetchd->management_exp_amount; echo "Rs. ".$fetchd->management_exp_amount; }else{$mngexp = '0';} ?></td>
                        <td style="text-align: right;" >
                          <?php
                            $cntrm = ($mngexp*100)/$ttldde;
                            echo round($cntrm,2)." %";
                          ?></td>
                        <td></td>
                      </tr>
                      <tr>
                        <td><b>Security Deposit</b></td>
                        <td><?php if (isset($fetchd->security_deposit_percent)) { echo $fetchd->security_deposit_percent." %"; } ?></td>
                        <td><?php if (isset($fetchd->security_deposit_amount)) { $secdp = $fetchd->security_deposit_amount; echo "Rs. ".$fetchd->security_deposit_amount; }else{$secdp = '0';} ?></td>
                         <td style="text-align: right;"><?php
                            $cntrse = ($secdp*100)/$ttldde;
                            echo round($cntrse,2)." %";
                          ?></td>
                        <td></td>
                      </tr>
                      <tr>
                        <td><b>Total</b></td>
                        <td></td>
                        <td><?php $ttldc = $stms+$decm+$tds+$gsti+$mngexp+$secdp; echo "<b>Rs. ".number_format($ttldc,2) ."</b>"; ?></td>
                       
                        <td></td>
                         <td style="text-align: right;"><b><?php
                            $cntrse = ($ttldc*100)/$_SESSION['ttldc'];
                            echo round($cntrse,2)." %";
                          ?></b></td>
                      </tr>
                  <?php } else{

                 ?>

                      <tr>
                        <td><b>Site Misc Transport Cost</b></td>
                        <td><?php if (isset($fetchd->site_transport_percent)) { echo $fetchd->site_transport_percent." %"; } ?></td>
                        <td><?php if (isset($fetchd->site_transport_percent)) { $stms = ($fetchd->site_transport_percent/100)*($gettotalrate); echo "Rs. ".($fetchd->site_transport_percent/100)*($gettotalrate); }else{$stms = '0';} ?></td>
                         
                        <td style="text-align: right;" ><?php
                            $cntrs = ($stms*100)/$ttldde;
                            echo round($cntrs,2)." %";
                          ?>
                        </td>
                        <td></td>
                      </tr>
                      <tr>
                        <td><b>Dept Comission</b></td>
                        <td><?php if (isset($fetchd->dept_comision_percent)) { echo $fetchd->dept_comision_percent." %"; } ?></td>
                        <td><?php if (isset($fetchd->dept_comision_percent)) { $decm = ($fetchd->dept_comision_percent/100)*($gettotalrate); echo "Rs. ".($fetchd->dept_comision_percent/100)*($gettotalrate); }else{$decm = '0';} ?></td>
                        <td style="text-align: right;" ><?php
                            $cntrd = ($decm*100)/$ttldde;
                            echo round($cntrd,2)." %";
                          ?>
                          </td>
                        <td></td>
                      </tr>
                      <tr>
                        <td><b>TDS IT</b></td>
                      <td><?php if (isset($fetchd->tds_it_percent)) { echo $fetchd->tds_it_percent." %";} ?></td>
                        <td><?php if (isset($fetchd->tds_it_percent)) {$tds = ($fetchd->tds_it_percent/100)*($gettotalrate);  echo "Rs. ".($fetchd->tds_it_percent/100)*($gettotalrate); }else{$tds = '0';} ?></td>
                        <td style="text-align: right;" ><?php
                            $cntrt = ($tds*100)/$ttldde;
                            echo round($cntrt,2)." %";
                          ?>
                          </td>
                        <td></td>
                      </tr>
                      <tr>
                        <td><b>GST</b></td>
                        <td><?php if (isset($fetchd->gst_percent_other)) { echo $fetchd->gst_percent_other." %"; } ?></td>
                        <td><?php if (isset($fetchd->gst_percent_other)) { $gsti = ($fetchd->gst_percent_other/100)*($gettotalrate); echo "Rs. ".($fetchd->gst_percent_other/100)*($gettotalrate); }else{$gsti = '0';} ?></td>
                        <td style="text-align: right;" >
                          <?php
                            $cntrg = ($gsti*100)/$ttldde;
                            echo round($cntrg,2)." %";;
                          ?>
                          </td>
                          <td></td>
                      </tr>
                      <tr>
                        <td><b>Management Exp</b></td>
                        <td><?php if (isset($fetchd->management_exp_percent)) { echo $fetchd->management_exp_percent." %"; } ?></td>
                        <td><?php if (isset($fetchd->management_exp_percent)) { $mngexp = ($fetchd->management_exp_percent/100)*($gettotalrate); echo "Rs. ".($fetchd->management_exp_percent/100)*($gettotalrate); }else{$mngexp = '0';} ?></td>
                        <td style="text-align: right;" >
                          <?php
                            $cntrm = ($mngexp*100)/$ttldde;
                            echo round($cntrm,2)." %";
                          ?></td>
                        <td></td>
                      </tr>
                      <tr>
                        <td><b>Security Deposit</b></td>
                        <td><?php if (isset($fetchd->security_deposit_percent)) { echo $fetchd->security_deposit_percent." %"; } ?></td>
                        <td><?php if (isset($fetchd->security_deposit_percent)) { $secdp =($fetchd->security_deposit_percent/100)*($gettotalrate); echo "Rs. ".($fetchd->security_deposit_percent/100)*($gettotalrate);}else{$secdp = '0';} ?></td>
                         <td style="text-align: right;"><?php
                            $cntrse = ($secdp*100)/$ttldde;
                            echo round($cntrse,2)." %";
                          ?></td>
                        <td></td>
                      </tr>
                      <tr>
                        <td><b>Total</b></td>
                        <td></td>
                        <td><?php $ttldc = $stms+$decm+$tds+$gsti+$mngexp+$secdp; echo "<b>Rs. ".number_format($ttldc,2) ."</b>"; ?></td>
                       
                        <td></td>
                         <td style="text-align: right;"><b><?php
                            $cntrse = ($ttldc*100)/$_SESSION['ttldc'];
                            echo round($cntrse,2)." %";
                          ?></b></td>
                      </tr>

            <?php } ?>
            </table>
          </fieldset>

          <fieldset>
         
            <table class="table table-bordered table-hover table-responsive">
              <tbody><tr id="disp1">
                <th>Sl. No</th>
                <th>Status</th>
                <th>By</th>
                <th>Date</th>
                <th>Messgae</th>  
              </tr>
          <?php 
            $resultapp = mysqli_query($con,"SELECT * from prj_bill_mat_approve where prjbill_id =".$_GET['id']." AND v_type='<?=$fprnm->v_type;?>'");
            $a=1;
            while($ftchappv = mysqli_fetch_object($resultapp)){
          ?>
              <tr>
                <td><?=$a;?></td>
                <td> 
                  <?php 
                  if($ftchappv->status == '2'){
                         echo "<b style='color:green;'>Approved</b>";
                         }
                        if($ftchappv->status == '3'){
                        echo "<b style='color:orange;'>Recheck Project Department</b>";
                         }
                         if($ftchappv->status == '1'){
                         echo "<b style='color:blue;'>Passed</b>";
                         }
                        if($ftchappv->status == '4'){
                             echo "<b style='color:red;'>Rejected</b>";
                        }
                        if($ftchappv->status == '5'){
                             echo "<b style='color:red;'>Recheck Purchase Department</b>";
                        }
                        if($ftchappv->status == '0'){
                             echo "<b style='color:red;'>Raised</b>";
                        }
                  ?>    
                </td>
                <td><?=empname($con,$ftchappv->approve_by)?></td>
                <td><?=$ftchappv->approve_date;?></td>
                <td><?=$ftchappv->dtlmsg;?></td>
                   </tr>
            <?php 
            $a++;
            }
            ?>

            </tbody>
              </table>  
        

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
