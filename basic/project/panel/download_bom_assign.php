<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
error_reporting(0);
if( isset($_GET['id']) )
{
$_SESSION['ttldc'];
$_SESSION['unit'];
$mtid = $_GET['id'];
$sqld=mysqli_query($con,"SELECT x.sub_id,x.v_type,y.project_name,z.pname,z.ptype,a.spname FROM prj_order y,prj_bill_material x,prj_project z,prj_subproject a WHERE x.project_name=y.id and x.id ='$mtid' and z.id = y.project_name and x.sub_id=a.id");
 $fprnm = mysqli_fetch_object($sqld);
$projid= $fprnm->project_name;
$subproid = $fprnm->sub_id;
 $pnme = $fprnm->pname;
 $ptyp = $fprnm->ptype;
 $spnm = $fprnm->spname;

 $getqtys = mysqli_query($con,"SELECT bmqty_allvill,allbill_smqty,id from prj_village_qty where project_id='$projid' and subprj_id='$subproid'and first_stage_aprrove='1' and second_stage_aprrove='1'");

$countvillage = mysqli_num_rows($getqtys);

 $res = mysqli_fetch_object($getqtys);


    $output='';
    $header = ""."\t".""."\t".""."\t"."<b>Material Details</b>";
    $i=1;
    $output.= 
        
        '<table border=1>
            <thead>
                <tr>
                    <td>SL NO</td>
                    <td>BMS</td>
                    <td>SUB BMS</td>
                    <td>SUB WORK</td>
                    <td>UOM</td>
                    <td>NAME</td>
                    <td>qty</td>
                    <th>Materials</th>
                    <th>UOM</th>
                    <th>Specs</th>
                    <th>Supplier</th>
                    <th>Materials Qty</th>
                    <th>Basic Amount</th>
                    <th>Total Basic Amount</th>
                    <th>GST%</th>
                    <th>GST Value</th>
                    <th>Total Amount</th>
                    <th>Total Rate</th>
                    <th>CONTRIBUTION IN BM</th>
            </tr>
            </thead>';
        
        $totallls=0;

        $vwb = mysqli_query($con,"SELECT y.*,c.main_bms_id,c.alias_name,c.id as sid ,c.sub_bms,a.`material_name`,a.`uom`,a.`id` as mtide,z.`supplier_name` FROM `prj_bill_material` x,`prj_material_info` y,`prj_material` a, `prj_supplier` z, `prj_sub_bms` c WHERE x.`id` ='$mtid' AND x.`unique_id` = y.`unique_id`  AND y.`material_name` = a.`id` AND y.`supplier` = z.`id` AND y.`sub_work` = c.`id` AND  y.aprv_status!='2' order by c.main_bms_id");
        while($ftvw = mysqli_fetch_object($vwb)){ 
  
        
            $mibm = mysqli_query($con,"SELECT `bms_supply`,`bms_supply_alias`,`bms_supply_uom` FROM prj_bms_supply_mstr WHERE id = $ftvw->main_bms_id; ");
                            $ftmb = mysqli_fetch_object($mibm);


            $mibw = mysqli_query($con,"SELECT `sub_bms` as subwork FROM prj_sub_bms WHERE id = $ftvw->sub_work_new; ");
                            $ftmbw = mysqli_fetch_object($mibw);



            if($ptyp!='RESCO'){
                
              if($countvillage>0)
               {

                   $bmqtyallv = $res->bmqty_allvill;
                   $bmqtyallb = $res->allbill_smqty;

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


                $resultmat = mysqli_query($con,"SELECT SUM(y.`total_amount`) AS total FROM `prj_bill_material` x, `prj_material_info` y WHERE x.`id`=$mtid AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = $ftvw->sid ");
                            $rowto = mysqli_fetch_object($resultmat); 
                            $sumtotalm = ($getqty)*($rowto->total);

                            $resultmat21 = mysqli_query($con,"SELECT SUM(y.`total_amount`) AS total FROM `prj_bill_material` x, `prj_material_info` y WHERE x.`id`=$mtid AND x.`unique_id` = y.`unique_id` and y.aprv_status!='2'");
                            $rowto21 = mysqli_fetch_object($resultmat21); 
                           // $sumtotalm21 = $rowto21->total;
                      
               
                     

                   $total_rate = ($ftvw->total_amount * $mqty);
                   $totallls = $totallls+$total_rate; 

                   $cntr = ($totallls *100)/$_SESSION['ttldc'];

            $output.=
            '<tr>
                <td>'.$i.'</td>
                <td>'.$ftmb->bms_supply.'</td>
                <td>'.$ftvw->sub_bms.'</td>
                <td>'.$ftmbw->subwork.'</td>
                <td>'.$ftmb->bms_supply_uom.'</td>
                <td>'.$ftvw->alias_name.'</td>             
                <td>'.$mqty.'</td>
                <td>'.$ftvw->material_name.'</td>
                <td>'.$ftvw->uom.'</td>
                <td>'.$ftvw->tech_spec.'</td>
                <td>'.$ftvw->supplier_name.'</td>
                <td>'.$ftvw->qty.'</td>
                <td>'.$ftvw->per_pc.'</td>
                <td>'.$ftvw->total_pc.'</td>
                <td>'.$ftvw->gst_percent.'</td>
                <td>'.$ftvw->gst_value.'</td>
                <td>'.$ftvw->total_amount.'</td>
                <td>'.$total_rate.'</td>
                <td> </td>

            </tr>';

        $i++;
        }


            $output.=
            '<tr>
                 <td colspan="18" >'.$totallls.'</td>
                  <td >'.$cntr .'</td>
            </tr>';

 $output.='</table>';



    $outputs='';
    $headers = ""."\t".""."\t".""."\t"."<b>Labour Expenses</b>";
    $i=1;
    $outputs.= 
        
        '<table border=1>
            <thead>
             <tr>
                <td>SL NO</td>
                <td>BMS</td>
                <td>UOM</td>
                <td>NAME</td>
                <td>QTY</td>
                <td>AMOUNT</td>
                <td>TOTAL AMOUNT</td>
                <td>CONTRIBUTION</td>
                <td>CONTRIBUTION IN INV</td>
            </tr>
            </thead>';
            $j=1;
              $ftid = $_GET['id'];
                 $ftqry1 = mysqli_query($con,"SELECT z.*,y.`vendor_qty` FROM `prj_bill_material` x,`prj_bom_labour` y, `prj_sub_bms` z WHERE x.`id` = $ftid AND x.`unique_id` = y.`unique_id` AND y.`sub_work_lbr` = z.`id` GROUP BY z.`sub_bms` ");
                $j = 1;
                $totalllsw =0;
                while ($fetch1= mysqli_fetch_object($ftqry1)) {

               $mibm = mysqli_query($con,"SELECT `bms_work`,`bms_work_alias`,`bms_work_uom` FROM prj_bms_work_mstr WHERE id = $fetch1->main_bms_id; ");
                $ftmb = mysqli_fetch_object($mibm);

                 $getlqw = mysqli_query($con,"SELECT  SUM(y.`qty`) as wto_qty from prj_village_qty x,prj_village_qty_detail y where x.project_id='$projid' and x.subprj_id='$subproid'and x.first_stage_aprrove='1' and x.second_stage_aprrove='1' AND y.bm_type='Work' and x.id=y.prj_vill_id");
                               $getlqw_labqyt  = mysqli_fetch_object($getlqw);
                               $getlqw_labqyt->wto_qty;
             if($ptyp == 'EPC')
              {
             $get_qty =$fetch1->vendor_qty;  
              }else{
             $get_qty = $getlqw_labqyt->wto_qty;

              }

               $resultvnd = mysqli_query($con,"SELECT SUM(y.`vendor_rate`) AS vrt, SUM(y.`vendor_total`) AS vrttl FROM `prj_bill_material` x, `prj_bom_labour` y WHERE x.`id`= $ftid AND x.`unique_id` = y.`unique_id` AND y.`sub_work_lbr` = $fetch1->id ");
                $rowbasvnd = mysqli_fetch_object($resultvnd);

                $resultall = mysqli_query($con,"SELECT SUM(y.`vendor_total`) AS vrttl FROM `prj_bill_material` x, `prj_bom_labour` y WHERE x.`id`=$ftid AND x.`unique_id` = y.`unique_id`");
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

         $totalllsw = $totalllsw+$sumvndttl; 

         $cntrs = ($sumvndttl*100)/$sumvndall; 
        $cntr = ($sumvndall*100)/$_SESSION['ttldc'];                      


     $outputs.=
            '<tr>
                <td>'.$j.'</td>
                <td>'.$ftmb->bms_work.'</td>
                <td>'.$ftmb->bms_work_uom.'</td>
                <td>'.$fetch1->alias_name.'</td>
                <td>'.$get_qty.'</td>
                <td>'.$sumvnd.'</td>
                <td>'.$sumvndttl.'</td> 
                <td>'.$cntrs.'</td> 
                <td></td>                  
                

            </tr>';

        $j++;
        }
         $outputs.=
            '<tr>
                 <td colspan="7" >'. $totalllsw.'</td>
                 <td></td>
                  <td >'.$cntr .'</td>
            </tr>';

 $outputs.='</table>';



 $outputsd='';
    $headersd = ""."\t".""."\t".""."\t"."<b>Deduction Details</b>";
    $i=1;
    $outputsd.= 
        
        '<table border=1>
            <thead>
             <tr>
                <td></td>
                <td><b>Percent</b></td>
                <td><b>Amount</b></td>
                <td><b>CONTRIBUTION</b></td>
                <td><b>CONTRIBUTION IN INV</b></td>
            </tr>
            </thead>';

            $proid = $_GET['id'];
                $sql_fetchd = mysqli_query($con,"SELECT x.*,z.project_name FROM `prj_bom_deduction` x, `prj_bill_material` z WHERE z.`id` = $proid AND x.`unique_id` = z.`unique_id` AND x.`status` ='1'");
                $fetchd = mysqli_fetch_object($sql_fetchd);
              $gettotalrate =$sumvndall+$totallls; //$sumtotal->TOTAL RATE of Labour Expenses and $get_totallls->TOTAL RATE of Material Details

               
              if($ptyp !='RESCO')
                 {
                $ttldde =$fetchd->site_transport_amount+$fetchd->dept_comision_amount+$fetchd->tds_it_amount+$fetchd->gst_amount+$fetchd->management_exp_amount+$fetchd->security_deposit_amount;
                }else{


                $ttldde = ($fetchd->site_transport_percent/100)*($gettotalrate)+($fetchd->dept_comision_percent/100)*($gettotalrate)+($fetchd->tds_it_percent/100)*($gettotalrate)+($fetchd->gst_percent_other/100)*($gettotalrate)+($fetchd->management_exp_percent/100)*($gettotalrate)+($fetchd->security_deposit_percent/100)*($gettotalrate);

            }

             if($ptyp !='RESCO')
                 {
                    if (isset($fetchd->site_transport_percent)) { $site = $fetchd->site_transport_percent." %"; }

                    if (isset($fetchd->site_transport_amount)) { $stms = $fetchd->site_transport_amount;  "Rs. ".$fetchd->site_transport_amount; }else{$stms = '0';}

                    $cntrs = ($stms*100)/$ttldde;
                    $cntrsss = round($cntrs,2)." %";

                    if (isset($fetchd->dept_comision_percent)) { $dept = $fetchd->dept_comision_percent." %";}

                    if (isset($fetchd->dept_comision_amount)) { $decm = $fetchd->dept_comision_amount;  "Rs. ".$fetchd->dept_comision_amount; }else{$decm = '0';} 

                    $cntrd = ($decm*100)/$ttldde;
                    $cntrdd = round($cntrd,2)." %";
                    if (isset($fetchd->tds_it_percent)) { $tdst = $fetchd->tds_it_percent." %";} 

                    if (isset($fetchd->tds_it_amount)) { $tds = $fetchd->tds_it_amount;  "Rs. ".$fetchd->tds_it_amount; }else{$tds = '0';}

                      $cntrt = ($tds*100)/$ttldde;
                     $cntrtt = round($cntrt,2)." %";

                     if (isset($fetchd->gst_percent_other)) { $gst = $fetchd->gst_percent_other." %"; } 

                     if (isset($fetchd->gst_amount)) { $gsti = $fetchd->gst_amount;  "Rs. ".$fetchd->gst_amount; }else{$gsti = '0';}

                       $cntrg = ($gsti*100)/$ttldde;
                     $cntrgg =  round($cntrg,2)." %";

                     if (isset($fetchd->management_exp_percent)) { $mang =  $fetchd->management_exp_percent." %"; } 

                     if (isset($fetchd->management_exp_amount)) { $mngexp = $fetchd->management_exp_amount;  "Rs. ".$fetchd->management_exp_amount; }else{$mngexp = '0';} 

                     $cntrm = ($mngexp*100)/$ttldde;
                     $cntrmm = round($cntrm,2)." %";

                     if (isset($fetchd->security_deposit_percent)) { $sec= $fetchd->security_deposit_percent." %";}

                     if (isset($fetchd->security_deposit_amount)) { $secdp = $fetchd->security_deposit_amount;  "Rs. ".$fetchd->security_deposit_amount; }else{$secdp = '0';}

                      $cntrse = ($secdp*100)/$ttldde;
                      $cntrsee = round($cntrse,2)." %";

                      $ttldc = $stms+$decm+$tds+$gsti+$mngexp+$secdp;

                   $cntrse = ($ttldc*100)/$_SESSION['ttldc'];
                   $cntrsee = round($cntrse,2)." %";

            
        
           }
           if($ptyp =='RESCO')
                 {
                    if (isset($fetchd->site_transport_percent)) { $site = $fetchd->site_transport_percent." %"; }

                    if (isset($fetchd->site_transport_amount)) { $stms =  ($fetchd->site_transport_percent/100)*($gettotalrate);  "Rs. ".$fetchd->site_transport_amount; }else{$stms = '0';}

                    $cntrs = ($stms*100)/$ttldde;
                    $cntrsss = round($cntrs,2)." %";

                    if (isset($fetchd->dept_comision_percent)) { $dept = $fetchd->dept_comision_percent." %";}

                    if (isset($fetchd->dept_comision_amount)) { $decm = ($fetchd->dept_comision_percent/100)*($gettotalrate);  "Rs. ".$fetchd->dept_comision_amount; }else{$decm = '0';} 

                    $cntrd = ($decm*100)/$ttldde;
                    $cntrdd = round($cntrd,2)." %";
                    if (isset($fetchd->tds_it_percent)) { $tdst = $fetchd->tds_it_percent." %";} 

                    if (isset($fetchd->tds_it_amount)) { $tds =($fetchd->tds_it_percent/100)*($gettotalrate);  "Rs. ".$fetchd->tds_it_amount; }else{$tds = '0';}

                      $cntrt = ($tds*100)/$ttldde;
                     $cntrtt = round($cntrt,2)." %";

                     if (isset($fetchd->gst_percent_other)) { $gst = $fetchd->gst_percent_other." %"; } 

                     if (isset($fetchd->gst_amount)) { $gsti = ($fetchd->gst_percent_other/100)*($gettotalrate);  "Rs. ".$fetchd->gst_amount; }else{$gsti = '0';}

                       $cntrg = ($gsti*100)/$ttldde;
                     $cntrgg =  round($cntrg,2)." %";

                     if (isset($fetchd->management_exp_percent)) { $mang =  $fetchd->management_exp_percent." %"; } 

                     if (isset($fetchd->management_exp_amount)) { $mngexp = ($fetchd->management_exp_percent/100)*($gettotalrate); "Rs. ".$fetchd->management_exp_amount; }else{$mngexp = '0';} 

                     $cntrm = ($mngexp*100)/$ttldde;
                     $cntrmm = round($cntrm,2)." %";

                     if (isset($fetchd->security_deposit_percent)) { $sec= $fetchd->security_deposit_percent." %";}

                     if (isset($fetchd->security_deposit_amount)) { $secdp = ($fetchd->security_deposit_percent/100)*($gettotalrate); "Rs. ".$fetchd->security_deposit_amount; }else{$secdp = '0';}

                      $cntrse = ($secdp*100)/$ttldde;
                      $cntrsee = round($cntrse,2)." %";

                      $ttldc = $stms+$decm+$tds+$gsti+$mngexp+$secdp;

                   $cntrse = ($ttldc*100)/$_SESSION['ttldc'];
                   $cntrsee = round($cntrse,2)." %";

            
        
           }

     $outputsd.=
            '<tr>
                <td>Site Misc Transport Cost</td>
                <td>'.$site.'</td>
                <td>'.$stms.'</td>
                <td>'.$cntrsss .'</td>
                <td></td>
            </tr>';

    $outputsd.=
            '<tr>
                <td>Dept Comission</td>
                <td>'.$dept.'</td>
                <td>'.$decm.'</td>
                <td>'.$cntrdd .'</td>
                <td></td>
            </tr>';

    $outputsd.=
            '<tr>
                <td>TDS IT</td>
                <td>'.$tdst.'</td>
                <td>'.$tds.'</td>
                <td>'.$cntrt.'</td>
                <td></td>
            </tr>';

     $outputsd.=
            '<tr>
                <td>GST</td>
                <td>'.$gst.'</td>
                <td>'.$gsti.'</td>
                <td>'.$cntrgg.'</td>
                <td></td>
            </tr>';

     $outputsd.=
            '<tr>
                <td>Management Exp</td>
                <td>'.$mang.'</td>
                <td>'.$mngexp.'</td>
                <td>'.$cntrmm .'</td>
                <td></td>
            </tr>';
     $outputsd.=
            '<tr>
                <td>Security Deposit</td>
                <td>'.$sec.'</td>
                <td>'.$secdp.'</td>
                <td>'.$cntrsee.'</td>
                <td></td>
            </tr>';

  $outputsd.=
            '<tr>
                <td>Total</td>
                <td></td>
                <td>'.$ttldc.'</td>
                <td></td>
                <td>'.$cntrsee.'</td>
              
              
            </tr>';



         
 $outputsd.='</table>';


    header("Content-type: application/octet-stream");
    header("Content-Disposition: attachment; filename=Bom details.xls");
    header("Pragma: no-cache");
    header("Expires: 0"); 
    echo $header."\n".$output;
    echo $headers."\n".$outputs;
    echo $headersd."\n".$outputsd;
}
?>