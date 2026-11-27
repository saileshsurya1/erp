                  /*-- get project value  --*/
                  $getproj = mysqli_query($con,"SELECT x.`sub_id`, y.`project_name`, y.`unique_id` FROM `prj_bill_material` x, `prj_order` y WHERE x.`id` = '$result->id' AND x.`project_name` = y.`id` ");
               
                  $getde = mysqli_fetch_object($getproj);
                  $subproid = $getde->sub_id;
                  $projid =  $getde->project_name;
               
                  $getpval = mysqli_query($con,"SELECT `project_value`, `unit_cost` from `prj_valuation` WHERE `project_id`='$projid' and `subprj_id`='$subproid'  AND `first_stage_aprrove`='1' AND `second_stage_aprrove`='1'");
                   $respval =mysqli_fetch_object($getpval);
               
                   $project_value = $respval->project_value;
                   $unitvalue = $respval->unit_cost;
               
               
                  $getqty = mysqli_query($con,"SELECT `bmqty_allvill`, `allbill_smqty`, `id` from `prj_village_qty` WHERE `project_id`='$projid' AND `subprj_id`='$subproid'AND `first_stage_aprrove`='1' AND `second_stage_aprrove`='1'");
               
                     $countvillage = mysqli_num_rows($getqty);
                     if($countvillage>0)
                     {
                     $res = mysqli_fetch_object($getqty);
                     $bmqtyallv = $res->bmqty_allvill;
                     $bmqtyallb = $res->allbill_smqty;
               
                     if($bmqtyallv=="Yes" && $bmqtyallb =="Yes"){
                     $unitvalue = $unitvalue;
               
                      }
                    elseif($bmqtyallv=="Yes" && $bmqtyallb =="No") {
                     
                     $unitvalue= $project_value;
                    }
                    elseif($bmqtyallv=="No" && $bmqtyallb =="Yes"){
                      $unitvalue= $unitvalue;
                    }
                    elseif($bmqtyallv=="No" && $bmqtyallb =="No"){
                     $unitvalue= $project_value;
                    }
                  }

               $qr2 = mysqli_query($con,"SELECT `id` FROM `prj_order_add` WHERE `unique_id` = '$getde->unique_id'");
               $ftc2 = mysqli_num_rows($qr2);
               
               if($countvillage==0){
               
                      $unitvalue = $awrd/$ftc2;
                      
               }

               $get_totallls=0;
                        $vwb = mysqli_query($con,"SELECT DISTINCT z.*,x.`project_name` FROM `prj_bill_material` x, `prj_material_info` y, `prj_sub_bms` z WHERE x.`id` = `$result->id` AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = z.`id`");
                        while($ftvw = mysqli_fetch_object($vwb)){ 
                          if($result->ptype!='RESCO'){
                            if($countvillage>0)
                             {
                            if($bmqtyallv=="Yes" && $bmqtyallb =="Yes"){
                               $mqty= 1;
                                }
                              elseif($bmqtyallv=="Yes" && $bmqtyallb =="No") {
                                $get_same = mysqli_query($con,"SELECT SUM(`qty`) as tot_qty FROM `prj_village_qty_detail` WHERE `prj_vill_id` ='$res->id' AND `bm`='$ftvw->main_bms_id' AND bm_type='Supply'");
                              $res_qty  = mysqli_fetch_object($get_same);
                              $mqty= $res_qty->tot_qty;
                              }
                              elseif($bmqtyallv=="No" && $bmqtyallb =="Yes"){
                                $mqty ='1';
                              }
                              elseif($bmqtyallv=="No" && $bmqtyallb =="No"){
                                $get_same = mysqli_query($con,"SELECT SUM(`qty`) as tot_qty FROM `prj_village_qty_detail` WHERE `prj_vill_id` ='$res->id' AND `bm`='$ftvw->main_bms_id' AND `bm_type`='Supply'");
                              $res_qty  = mysqli_fetch_object($get_same);
                              $mqty= $res_qty->tot_qty;
                              
                              }
                            }else{
                              $mqty='1';
                            }
                          }else{
                             if($countvillage>0){ 
                             $get_same = mysqli_query($con,"SELECT SUM(`qty`) as tot_qty FROM `prj_village_qty_detail` WHERE `prj_vill_id` ='$res->id' AND `bm`='$ftvw->main_bms_id' AND `bm_type`='Supply'");
                              $res_qty  = mysqli_fetch_object($get_same);
                              $mqty= $res_qty->tot_qty;
                            }
                            else{
                                $mqty='1';
                              }
               
                           }
                           if($result->ptype=='EPC'){
               
                              $getqty = $mqty ;
                            }else{
               
                              $getqty ='1';
               
                            }
               
                           $resultmat = mysqli_query($con,"SELECT SUM(y.`total_amount`) AS total FROM `prj_bill_material` x, `prj_material_info` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = $ftvw->id  AND y.aprv_status!='2'");
                              $rowto = mysqli_fetch_object($resultmat); 
                              $sumtotalm = $getqty*$rowto->total;
                           
                              $get_totallls = $get_totallls+$sumtotalm; 
               
                        }
               
                         $getlqw = mysqli_query($con,"SELECT  SUM(y.`qty`) as wto_qty FROM `prj_village_qty` x, `prj_village_qty_detail` y WHERE x.`project_id`='$projid' AND x.`subprj_id`='$subproid' AND x.`first_stage_aprrove`='1' AND x.`second_stage_aprrove`='1' AND y.`bm_type`='Work' AND x.`id`=y.`prj_vill_id`");
                                 $getlqw_labqyt  = mysqli_fetch_object($getlqw);
                                 $getlqw_labqyt->wto_qty;
                           
                           
                           $sumtotalm2 = $get_totallls;
                           
                           $resultmat= mysqli_query($con,"SELECT SUM(y.`vendor_rate`) AS totalrate, SUM(y.`vendor_total`) AS totalvndr FROM `prj_bill_material` x, `prj_bom_labour` y WHERE x.`id`='$prid' AND x.`unique_id` = y.`unique_id`");
                           $rowto = mysqli_fetch_object($resultmat); 
                           $sumtotalvrt = $rowto->totalrate;
                           if($ptyp == 'EPC')
                            {
                           $sumtotalv = $rowto->totalvndr;
                            }else{
                             $sumtotalv = $rowto->totalvndr*$getlqw_labqyt->wto_qty;
                           }
                           
                           
                           $ttlcst = $sumtotalv+$sumtotalm2;
                           
               
               
                        $sql_fet = mysqli_query($con,"SELECT SUM(x.dedamount) as totded,SUM(x.dedpercent) as totamt,z.project_name FROM `prj_bom_deduction` x,`prj_bill_material` z WHERE z.`id` = '$result->id' AND x.`unique_id` = z.`unique_id`");
                    
                        $fetchtotde = mysqli_fetch_object($sql_fet);
                         
                        if($result->ptype!='RESCO')
                           {
                           $ttldde =$fetchtotde->totded;
                          }else{
               
                           $ttldde = ($fetchtotde->totamt/100)*($ttlcst);
                         }

                         $cntr = ($ttlcst*100)/$unitvalue;
                                    
                                    
                                    $ttldc =  $ttlcst+$ttldde;

                                    if($result->ptype=='EPC') {
                                      $prft = $unitvalue-$ttldc;
                                    }
                                    if($result->ptype=='RESCO') {

                                      $prft = $ttldc/$getlqw_labqyt->wto_qty;
                                    }


<td>Rs. ' .number_format($unitvalue,2). '</td>
      <td>Rs. '.number_format($ttldc,2) .'</td>
      <b>Rs. '.number_format($prft,2) .'</td> 