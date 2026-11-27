<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); 
  error_reporting(0);
 $new_id = $_GET['id'];
  $get_ver = mysqli_query($con,"select  v_type  from `prj_bill_material` where  id =$new_id");
  $get_vers = mysqli_fetch_object($get_ver);
  $vers =  $get_vers->v_type;
  if(isset($_POST['recheck'])) /// recheck query
  {
 

  $id = $_GET['id'];
  $approve_date = date('Y-m-d H:i:s');
  $dtls_msg = mysqli_real_escape_string($con,$_POST['msg']);



  $usr = $_SESSION['ERP_SESS_ID'];

    $updt="UPDATE `prj_bill_material` SET `first_aprv_status`='2',`first_aprv_by`=$usr,`purchase_status`='1' WHERE `id`=".$new_id;
    $updsql = mysqli_query($con , $updt);
    $squeryl = mysqli_query($con,"INSERT INTO `prj_bill_mat_approve`(`prjbill_id`,`dtlmsg`,`approve_by`,approve_date,status,v_type) VALUES ('$new_id','$dtls_msg','$usr','$approve_date','3','$vers')");
    if($updt) { 
    
      echo '<script type="text/javascript">
        setTimeout(function(){location.href="bom_entry.php"} , 100)
      </script>';
   }
  
}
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
                   
     
    <span class="pull-right list_icon">
            <button onClick='javascript:history.go(-1)' class="border-0"><i class="fa-2x fa-duotone fa-square-left"></i></button>
            </span>

    <?php

             /*-- get project value  --*/
                $getproj = mysqli_query($con,"SELECT x.sub_id,y.project_name FROM `prj_bill_material` x, `prj_order` y WHERE x.`id` = '$new_id' AND x.`project_name` = y.`id` ");

                $getde = mysqli_fetch_object($getproj);
                 $subproid = $getde->sub_id;
                $projid =  $getde->project_name;

                $getpval = mysqli_query($con,"SELECT project_value,unit_cost from prj_valuation WHERE project_id='$projid' and subprj_id='$subproid'  AND first_stage_aprrove='1' AND second_stage_aprrove='1'");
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
                      $vwb = mysqli_query($con,"SELECT DISTINCT z.*,x.`project_name` FROM `prj_bill_material` x, `prj_material_info` y, `prj_sub_bms` z WHERE x.`id` = $mtid AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = z.`id`");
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

                         $resultmat = mysqli_query($con,"SELECT SUM(y.`total_amount`) AS total FROM `prj_bill_material` x, `prj_material_info` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = $ftvw->id  AND y.aprv_status!='2'");
                            $rowto = mysqli_fetch_object($resultmat); 
                            $sumtotalm = $getqty*$rowto->total;
                         
                            $get_totallls = $get_totallls+$sumtotalm ; 

                      }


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

            //$resultmat = mysqli_query($con,"SELECT SUM(y.`total_pc`) AS total, SUM(y.`gst_value`) AS gt, SUM(y.`total_amount`) AS ttlamt FROM `prj_bill_material` x, `prj_material_info` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id`");
           // $rowto = mysqli_fetch_object($resultmat); 
           // $sumtotalm = $rowto->total;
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
<table class="table table-bordered" style="border: 3px double black;margin-top: 40px;">
     <?php if($ptyp=='EPC'){?>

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
          </table>
        <fieldset>
          <legend>
           <h5><b>Material Details</b></h5>
          </legend> 

          <table class="table table-bordered" style="border: 3px double black;">
            <tr style="text-align: center;font-weight: bold;border: 3px double black;background: linear-gradient(to right, #e1eec3, #f05053);">
              <td>BMS</td>
              <td>SUB BMS</td>
              <td>UOM</td>
              <td>NAME</td>
              <td>QTY</td>
              <td>AMOUNT</td>
              <td>GST AMOUNT</td>
              <td>TOTAL AMOUNT</td>
              <td>CONTRIBUTION IN SUPPLY</td>
              <td>CONTRIBUTION IN BM</td>
            </tr>

            <?php
              $mtid = $_GET['id'];
               $totallls=0;
              $vwb = mysqli_query($con,"SELECT DISTINCT z.*,x.`project_name` FROM `prj_bill_material` x, `prj_material_info` y, `prj_sub_bms` z WHERE x.`id` = $mtid AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = z.`id` AND y.aprv_status!='2'");

              while($ftvw = mysqli_fetch_object($vwb)){ 

            ?>

              <tr style="text-align: center;">
                <td>
                  <?php
                    $mibm = mysqli_query($con,"SELECT `bms_supply`,`bms_supply_alias`,`bms_supply_uom` FROM prj_bms_supply_mstr WHERE id = '$ftvw->main_bms_id' ");
                    $ftmb = mysqli_fetch_object($mibm);
                    echo $ftmb->bms_supply;
                  ?>
                </td>
                <td>
                  <?php
                    $st1 = mysqli_query($con,"SELECT COUNT(material_name) as smat FROM prj_material_info WHERE project_id = '$ftvw->project_name' AND sub_work = $ftvw->id  AND aprv_status!='2'");
                    $ft1 = mysqli_fetch_object($st1);
                    $smt1 = $ft1->smat;

                    $st2 =  mysqli_query($con,"SELECT COUNT(material_name) as smat FROM prj_material_info WHERE project_id = '$ftvw->project_name' AND sub_work = $ftvw->id AND update_status = '1'  AND  aprv_status!='2'");
                    $ft2 = mysqli_fetch_object($st2);
                    $smt2 = $ft2->smat;

                    if($smt1 != $smt2){
                  ?>
                  <a style="color: coral;font-weight: bold;" onClick="window.open('purchase_bom.php?sbm=<?php echo $ftvw->id;?>&bm_id=<?php echo $mtid;?>', '_blank','width=900,height=900')"><?php echo $ftvw->sub_bms;?></a>
                <?php } else { ?>  <a style="color: green;font-weight: bold;" onClick="window.open('purchase_bom_edit.php?sbm=<?php echo $ftvw->id;?>&bm_id=<?php echo $mtid;?>', '_blank','width=900,height=900')"><?php echo $ftvw->sub_bms; ?></a>
              <?php } ?>
                </td>
                 <td>
                          <?php
                           
                            echo $ftmb->bms_supply_uom;
                          ?>
                        </td>
                <td><?php echo $ftvw->alias_name;?></td>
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
                <td> <?php
                    $prid = $_GET['id']; 
      
                    $results = mysqli_query($con,"SELECT SUM(y.`total_pc`) AS totalbasic FROM `prj_bill_material` x, `prj_material_info` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = $ftvw->id  AND y.aprv_status!='2'");
                    $rowbase = mysqli_fetch_object($results); 
                    $sums = $rowbase->totalbasic;
                  ?>
                  <?php echo "Rs. " . number_format($sums,2); ?></td>
                <td><?php
                    $results1 = mysqli_query($con,"SELECT SUM(y.`gst_value`) AS gsttl FROM `prj_bill_material` x, `prj_material_info` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = $ftvw->id  AND y.aprv_status!='2'");
                    $rowbase1 = mysqli_fetch_object($results1); 
                    $sums1 = $rowbase1->gsttl;
                  ?>
                  <?php echo "Rs. " . number_format($sums1,2); ?></td>
                <td> <?php
                    $resultmat = mysqli_query($con,"SELECT SUM(y.`total_amount`) AS total FROM `prj_bill_material` x, `prj_material_info` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = $ftvw->id  AND y.aprv_status!='2'");
                    $rowto = mysqli_fetch_object($resultmat); 
                    //$sumtotalm = $rowto->total;
                    $sumtotalm = ($getqty)*($rowto->total);

                    $resultmat21 = mysqli_query($con,"SELECT SUM(y.`total_amount`) AS total FROM `prj_bill_material` x, `prj_material_info` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id`  AND y.aprv_status!='2'");
                    $rowto21 = mysqli_fetch_object($resultmat21); 
                    $sumtotalm21 = $rowto21->total;
                  ?>
                  <?php echo "Rs. " .number_format($sumtotalm,2); ?>
                    <?php  
                            $totallls = $totallls+$sumtotalm ; 
                           ?>
                  </td>
                <td><?php
                    $cntr = ($sumtotalm*100)/$get_totallls;
                    echo round($cntr,2)." %";
                  ?></td>
                <td></td>
              </tr>

            <?php } ?>

             <tr style="text-align: center;">
              <td colspan="4"><h5><b>Total</b></h5></td>
              <?php
                $prid = $_GET['id'];
                $resultmat = mysqli_query($con,"SELECT SUM(y.`total_pc`) AS total, SUM(y.`gst_value`) AS gt, SUM(y.`total_amount`) AS ttlamt FROM `prj_bill_material` x, `prj_material_info` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id` AND y.aprv_status!='2'");
                $rowto = mysqli_fetch_object($resultmat); 
                $sumtotalm = $rowto->total;
                $sumtotalm1 = $rowto->gt;
                //$sumtotalm2 = $rowto->ttlamt;
              ?>
              <td></td>
              <td><h5><?php echo "<b>Rs. " .number_format($sumtotalm,2). "</b>" ; ?></h5></td>
              <td><h5><?php echo "<b>Rs. " .number_format($sumtotalm1,2). "</b>" ; ?></h5></td>
              <td><h5><?php echo "<b>Rs. " .number_format($totallls,2). "</b>" ; ?></h5></td>
              <td></td>

              <td style="text-align:right;">
                <h5>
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
                $proid = $_GET['id'];
                $sql_fetchd = mysqli_query($con,"SELECT x.*,z.project_name FROM `prj_bom_deduction` x, `prj_bill_material` z WHERE z.`id` = $proid AND  x.`unique_id` = z.`unique_id` AND x.`status` ='1'");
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


          <?php 
        
                //echo $smt2;
                if($smt1 == $smt2){
             ?>



         <a href="bom_entry.php?upid=<?php echo $mtid; ?>" style="text-decoration:none;  float: right;" class="btn btn-success btn-xs"><b>UPDATE</b></a>

         

       <?php } ?>
       <fieldset>
          <div class="col-lg-12" style="padding: 20px;">
            <?php 
                //$apvID = array("74","16","215"); //Setting Up the user id's who gonna access this.
              $gtid = $_GET['id'];
                $apst = mysqli_query($con,"SELECT * FROM prj_bill_material WHERE id = $gtid ");
                $ftcap = mysqli_fetch_object($apst);
          ?>
 

        <form method="post" action="">
                
          <textarea name="msg" id="remrks_gvn" placeholder="Message" style="width: 264px; height: 74px;" class="form-control" autocomplete="off" required=""></textarea><br>

          <input type="hidden" name="vers" value=<?=$cnt_arch+1;?>>
       <button  class="btn btn-warning btn-xs" style="font-weight: bold;"  name="recheck" type="submit">RECHECK PROJECT</button>   

          </form>

  

            
          </div>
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
