<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); 
error_reporting(0);
$gtid=$_GET['id'];

 $sqld=mysqli_query($con,"SELECT x.sub_id,y.project_name,z.pname,z.ptype,a.spname FROM prj_order y,prj_bill_material x,prj_project z,prj_subproject a WHERE x.project_name=y.id and x.id ='$gtid' and z.id = y.project_name and x.sub_id=a.id");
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
              </div>     
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
    <span style="float:right;">
      <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Profile</button>
    </span>  
        <?php
            $new_id = $_GET['id'];

             /*-- get project value  --*/
                $getproj = mysqli_query($con,"SELECT x.sub_id,y.project_name FROM `prj_bill_material` x, `prj_order` y WHERE x.`id` = '$new_id' AND x.`project_name` = y.`id` ");

                $getde = mysqli_fetch_object($getproj);
                 $subproid = $getde->sub_id;
                $projid =  $getde->project_name;

                $getpval = mysqli_query($con,"SELECT project_value,unit_cost from prj_valuation WHERE project_id='$projid' and subprj_id='$subproid'  AND first_stage_aprrove='1' AND second_stage_aprrove='1' ");
                 $respval =mysqli_fetch_object($getpval);

                 $project_value = $respval->project_value;
                 $unitvalue = $respval->unit_cost;

  
                $getqty = mysqli_query($con,"SELECT bmqty_allvill,allbill_smqty,id from prj_village_qty where project_id='$projid' and subprj_id='$subproid'and first_stage_aprrove='1' and second_stage_aprrove='1'");
                  $countvillage = mysqli_num_rows($getqty);

                   if($countvillage>0)
                   {
                   $res = mysqli_fetch_object($getqty);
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
                      $vwb = mysqli_query($con,"SELECT DISTINCT z.*,x.`project_name` FROM `prj_bill_material` x, `prj_material_info` y, `prj_sub_bms` z WHERE x.`id` = $mtid AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = z.`id` ");
                      while($ftvw = mysqli_fetch_object($vwb)){ 
                      if($ptyp!='RESCO'){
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
                         if($ptyp=='EPC'){

                            $getqty = $mqty ;
                          }else{

                            $getqty ='1';

                          }

                         $resultmat = mysqli_query($con,"SELECT SUM(y.`total_amount`) AS total FROM `prj_bill_material` x, `prj_material_info` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = $ftvw->id  and y.aprv_status!='2'");
                            $rowto = mysqli_fetch_object($resultmat); 
                            $sumtotalm = $getqty*$rowto->total;
                         
                            $get_totallls = $get_totallls+$sumtotalm ; 

                     
                          }


                   $getlqw = mysqli_query($con,"SELECT  SUM(y.`qty`) as wto_qty from prj_village_qty x,prj_village_qty_detail y where x.project_id='$projid' and x.subprj_id='$subproid'and x.first_stage_aprrove='1' and x.second_stage_aprrove='1' AND y.bm_type='Work' and x.id=y.prj_vill_id");
                               $getlqw_labqyt  = mysqli_fetch_object($getlqw);
                               $getlqw_labqyt->wto_qty;

          
           // $resultmat = mysqli_query($con,"SELECT SUM(y.`total_pc`) AS total, SUM(y.`gst_value`) AS gt, SUM(y.`total_amount`) AS ttlamt FROM `prj_bill_material` x, `prj_material_info` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id`");
            //$rowto = mysqli_fetch_object($resultmat); 
           // $sumtotalm = $rowto->total;
            //$sumtotalm1 = $rowto->gt;
            $sumtotalm2 = $get_totallls;

            $resultmat= mysqli_query($con,"SELECT SUM(y.`vendor_rate`) AS totalrate, SUM(y.`vendor_total`) AS totalvndr FROM `prj_bill_material` x, `prj_bom_labour` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id`");
            $rowto = mysqli_fetch_object($resultmat); 
            $sumtotalvrt = $rowto->totalrate;
             if($ptyp == 'EPC')
              {
             $sumtotalv = $rowto->totalvndr;
              }else{
               $sumtotalv = $rowto->totalvndr*$getlqw_labqyt->wto_qty;
             }
             $proid = $_GET['id'];
             $ttlcst = $sumtotalv+$sumtotalm2;

                      $sql_fet = mysqli_query($con,"SELECT SUM(x.dedamount) as totded,SUM(x.dedpercent) as totamt,z.project_name FROM `prj_bom_deduction` x,`prj_bill_material` z WHERE z.`id` = $proid AND x.`unique_id` = z.`unique_id`");
                  
                      $fetchtotde = mysqli_fetch_object($sql_fet);
                       
                      if($ptyp!='RESCO')
                         {
                         $ttldde =$fetchtotde->totded;
                        }else{

                        $ttldde = ($fetchtotde->totamt/100)*($ttlcst);
                       }
          ?>
<table class="table table-bordered" style="border: 3px double black;margin-top: 40px;">
            <tr style="font-weight: bold;">
            <?php if($ptyp=='EPC'){?>
                <td><h5><b>Project Cost</b></h5></td>
                
                <td style="text-align:right;">
                  <h5>
                  <?php
                    
                    echo "<b>Rs. " .number_format($_SESSION['unit'],2). "</b>";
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

                   
                    $cntr = ($ttlcst*100)/$_SESSION['unit'];
                    //echo "<b>Rs. " .number_format($ttlcst,2). "</b>" ;
                  
                    $_SESSION['ttldc']  =  $ttlcst+$ttldde;
                   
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
          </table> 
        <fieldset>
          <legend>
             <h5><b>Material Details</b></h5>
          </legend> 

          <table class="table table-bordered" style="border: 3px double black;">
            <tr style="text-align: center;font-weight: bold;border: 3px double black;background: linear-gradient(to right, #833ab4, #fd1d1d, #fcb045);">
              <td>BMS</td>
              <td>SUB BMS</td>
              <td>UOM</td>
              <td>NAME</td>
              <td>QTY</td>
              <td>AMOUNT</td>
              <td>GST AMOUNT</td>
              <td>TOTAL AMOUNT</td>
              <td>CONTRIBUTION</td>
              <td>CONTRIBUTION IN INV</td>
            </tr>

            <?php
              $mtid = $_GET['id'];
              $vwb = mysqli_query($con,"SELECT DISTINCT z.* FROM `prj_bill_material` x, `prj_material_info` y, `prj_sub_bms` z WHERE x.`id` = $mtid AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = z.`id`");
              while($ftvw = mysqli_fetch_object($vwb)){ 
            ?>
            <?php
            $new_id = $_GET['id'];
            $qr1 = mysqli_query($con,"SELECT y.`award_value`,y.`unique_id` FROM `prj_bill_material` x, `prj_order` y WHERE x.`id` = $new_id AND x.`project_name` = y.`id` ");
            $ftc1 = mysqli_fetch_object($qr1);
            $awrd = $ftc1->award_value;

            $qr2 = mysqli_query($con,"SELECT * FROM `prj_order_add` WHERE `unique_id` = $ftc1->unique_id");
            $ftc2 = mysqli_num_rows($qr2);
            
            $_SESSION['unit'] = $awrd/$ftc2;
            //echo "<b>Rs. " .number_format($_SESSION['unit']). "</b>";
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
                  <a style="color: lightgreen;font-weight: bold;" onClick="window.open('mat_details.php?sbm=<?php echo $ftvw->id;?>&bm_id=<?php echo $mtid;?>', '_blank','width=700,height=600')"><?php echo $ftvw->sub_bms; ?></a>
                </td>
                 <td>
                    <?php
                           
                            echo $ftmb->bms_supply_uom;
                          ?>
                        </td>
                <td><?php echo  $ftvw->alias_name;?></td>
                <td>
                          <?php 
                             if($ptyp!='RESCO'){ 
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
                          if($ptyp=='EPC'){

                            $getqty = $mqty ;
                            }else{

                            $getqty ='1';

                          }
                          echo $mqty;
                          ?>

                           
                        </td>
                <td>
                  <?php
                    $prid = $_GET['id']; 
      
                    $results = mysqli_query($con,"SELECT SUM(y.`total_pc`) AS totalbasic FROM `prj_bill_material` x, `prj_material_info` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = $ftvw->id and y.aprv_status!='2'");
                    $rowbase = mysqli_fetch_object($results); 
                    $sums = $rowbase->totalbasic;
                  ?>
                  <?php echo "Rs. " . number_format($sums,2); ?>
                </td>
                <td>
                  <?php
                    $results1 = mysqli_query($con,"SELECT SUM(y.`gst_value`) AS gsttl FROM `prj_bill_material` x, `prj_material_info` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = $ftvw->id and y.aprv_status!='2'");
                    $rowbase1 = mysqli_fetch_object($results1); 
                    $sums1 = $rowbase1->gsttl;
                  ?>
                  <?php echo "Rs. " . number_format($sums1,2); ?>
                </td>
                <td>
                  <?php
                    $resultmat = mysqli_query($con,"SELECT SUM(y.`total_amount`) AS total FROM `prj_bill_material` x, `prj_material_info` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = $ftvw->id and y.aprv_status!='2'");
                    $rowto = mysqli_fetch_object($resultmat); 
                    $sumtotalm = ($getqty)*($rowto->total);

                    $resultmat21 = mysqli_query($con,"SELECT SUM(y.`total_amount`) AS total FROM `prj_bill_material` x, `prj_material_info` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id`and y.aprv_status!='2'");
                    $rowto21 = mysqli_fetch_object($resultmat21); 
                    $sumtotalm21 = $rowto21->total;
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

            <tr style="text-align: center;">
              <td colspan="4"><h5><b>Total</b></h5></td>
              <?php
                $prid = $_GET['id'];
                $resultmat = mysqli_query($con,"SELECT SUM(y.`total_pc`) AS total, SUM(y.`gst_value`) AS gt, SUM(y.`total_amount`) AS ttlamt FROM `prj_bill_material` x, `prj_material_info` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id` and y.aprv_status!='2'");
                $rowto = mysqli_fetch_object($resultmat); 
                $sumtotalm = $rowto->total;
                $sumtotalm1 = $rowto->gt;
                //$sumtotalm2 = $rowto->ttlamt;
              ?>
              <td><h5><?php echo "<b>Rs. " .number_format($sumtotalm,2). "</b>" ; ?></h5></td>
              <td><h5><?php echo "<b>Rs. " .number_format($sumtotalm1,2). "</b>" ; ?></h5></td>
              <td><h5><?php echo "<b>Rs. " .number_format($totallls,2). "</b>" ; ?></h5></td>
              <td></td>
              <td style="text-align: right;">
                <h5 >
                <?php
                     //$cntr = ($sumtotalm2*100)/$_SESSION['ttldc'];
                    $cntr = ($get_totallls*100)/$_SESSION['ttldc'];
                              echo "<b>" .round($cntr,2)." %</b>";
                  ?>
                </h5>
              </td>
            </tr>
          </table> 

          

        </fieldset><br>


           <fieldset>
            <legend><h5><b>Labour Expenses</b></h5></legend>

            

            <table class="table table-bordered table-hover" style="border: 3px double black;">
              <tr style="text-align: center;font-weight: bold;border: 3px double black;background: lightcoral;">
                <td>BMS</td>
                <td>SUB BMS</td>
                 <td>UOM</td>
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
                $mibm = mysqli_query($con,"SELECT `bms_work`,`bms_work_alias`,`bms_work_uom` FROM prj_bms_work_mstr WHERE id = $fetch1->main_bms_id; ");
                $ftmb = mysqli_fetch_object($mibm);
                echo $ftmb->bms_work;
              ?>
            </td>
            <td>
              <a style="color: coral;font-weight: bold;" onClick="window.open('../../project/panel/bom_lbr_dtls.php?sbm=<?php echo $fetch1->id;?>&bm_id=<?php echo $ftid;?>', '_blank','width=700,height=600')"><?php echo $fetch1->sub_bms; ?></a>
            </td>
               <td><?php echo $ftmb->bms_work_uom;?></td>
            <td><?php echo $fetch1->alias_name; ?></td>
            <td><?php 
              if($ptyp == 'EPC')
              {
             echo $fetch1->vendor_qty;  
              }else{
                echo $getlqw_labqyt->wto_qty;;

              }?></td>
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
</fieldset></br>
<fieldset>
            <legend><h5><b>Deduction Details</b></h5></legend>
            
            <table class="table table-bordered table-hover" style="border: 3px double black;">
              <?php
                 $sql_fetchd = mysqli_query($con,"SELECT x.*,y.decut_name,z.project_name FROM `prj_bom_deduction` x,`prj_bomdeduction_mstr` y,`prj_bill_material` z WHERE z.`id` = $proid  AND  x.`unique_id` = z.`unique_id` AND x.`status` ='1' AND  y.id=x.deduction_name");
              ?>
              
              <tr style="text-align: center;font-weight: bold;background: lightcoral;">
                <td></td>
                <td><b>Percent</b></td>
                <td><b>Amount</b></td>
                 <td><b>CONTRIBUTION</b></td>
                <td><b>CONTRIBUTION IN INV</b></td>
              </tr>
                <?php 
          
               if($ptyp !='RESCO'){

             while ($fetchd = mysqli_fetch_object($sql_fetchd))
                 {
                  
                  ?>
                      <tr>
                        <td><b><?=$fetchd->decut_name;?></b></td>
                        <td><?php if (isset($fetchd->dedpercent)) { echo $fetchd->dedpercent." %"; } ?></td>
                        <td><?php if (isset($fetchd->dedamount)) { $stms = $fetchd->dedamount; echo "Rs. ".$fetchd->dedamount; }else{$stms = '0';} ?></td>
                         
                        <td style="text-align: right;" ><?php
                            $cntrs = ($stms*100)/$ttldde;
                            echo round($cntrs,2)." %";   
                          ?>
                        </td>
                        <td></td>
                      </tr> 
                       <?php 
                         } 
                        ?>                       
                       <tr>
                        <td><b>Total</b></td>
                        <td></td>
                        <td><?php  echo "<b>Rs. ".number_format($ttldde,2) ."</b>"; ?></td>
                       
                        <td></td>
                         <td style="text-align: right;"><b><?php
                            $cntrse = ($ttldde*100)/$_SESSION['ttldc'];
                            echo round($cntrse,2)." %";
                          ?></b></td>
                      </tr>


                    <?php 
                     }

                     else{

                      $gettotalrate =$sumtotalv+$get_totallls;
                     
                       while ($fetchd = mysqli_fetch_object($sql_fetchd))
                
                      {
                  
                      ?>
                       <tr>
                        <td><b><?=$fetchd->decut_name;?></b></td>
                        <td><?php if (isset($fetchd->dedpercent)) { echo $fetchd->dedpercent." %"; } ?></td>
                       <td><?php if (isset($fetchd->dedpercent)) { $stms = ($fetchd->dedpercent/100)*($gettotalrate); echo "Rs. ".($fetchd->dedpercent/100)*($gettotalrate); }else{$stms = '0';} ?></td>
                         
                        <td style="text-align: right;" ><?php
                            $cntrs = ($stms*100)/$ttldde;
                            echo round($cntrs,2)." %";
                              

                          ?>
                        </td>
                        <td></td>
                      </tr>               
                    
                  <?php  
                    } 
                    ?>
                    <tr>
                        <td><b>Total</b></td>
                        <td></td>
                        <td><?php  echo "<b>Rs. ".number_format($ttldde,2) ."</b>"; ?></td>
                       
                        <td></td>
                         <td style="text-align: right;"><b><?php
                            $cntrse = ($ttldde*100)/$_SESSION['ttldc'];
                            echo round($cntrse,2)." %";
                          ?></b></td>
                      </tr>

            <?php 
          
                 } 
              ?>

            </table>
          </fieldset>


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
