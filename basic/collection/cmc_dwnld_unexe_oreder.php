<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
if(isset($_REQUEST['smtdown_treport'])){

	$header = ""."\t".""."\t".""."\t"."UNEXEORDER REPORT";

	$tblhead = "PROJECT "."\t"."SUBPROJECT"."\t"."SUBPROJECT VALUE"."\t"."BILL RAISED"."\t"."BILL PENDING"."\t"."COLLECTION"."\t"."COLLECTION PENDING";

      $sql_cmc = mysqli_query($con,"SELECT x.*,p.pname,s.spname FROM  prj_project p,prj_subproject s,prj_valuation x WHERE x.maintenance='Yes' AND x.project_id=p.id AND x.subprj_id=s.id");
      $sql_cmc1 = mysqli_query($con,"SELECT x.*,p.pname,s.spname FROM  prj_project p,prj_subproject s,main_valuation_add x WHERE  x.project_id=p.id AND x.subproject_id=s.id");
              $setData = '';
                     while($getval = mysqli_fetch_object($sql_cmc))
                        {
                        
                          $prj_name=$getval->pname;
                          $sub_name=$getval->spname;

                           $results = mysqli_query($con,"SELECT x.*,y.sp_name FROM prj_order x,prj_order_details y WHERE x.unique_id =y.unique_id AND x.project_name ='$getval->project_id'  AND y.sp_name='$getval->subprj_id'");
                           $fetch_data = mysqli_fetch_object($results);
                           
                           if(isset($fetch_data->unique_id))
                           {
                           $sqlcmcqty = mysqli_query($con,"SELECT SUM(qty) AS cqty FROM  prj_order_add WHERE unique_id='$fetch_data->unique_id'");
                           $fetch_cmcqty = mysqli_fetch_object($sqlcmcqty);
                            $totalcmc_qty =  $fetch_cmcqty->cqty; 
                           }
                           else{
                            $totalcmc_qty=0;
                           }
                      
                        $sub_val=$getval->main_vlu; 
                        $sub_prj_value = $totalcmc_qty*$sub_val;
                        
                                 $sql_cmcbill_raised = mysqli_query($con,"SELECT SUM(y.amount) AS sm_amts,x.id FROM coll_cmc_billprint x,coll_cmc_amt_details y WHERE x.project_id='$getval->project_id' AND x.sp_id='$getval->subprj_id' AND x.unique_id=y.unique_id AND first_approve_status = '1' AND second_approve_status = '1'");
                                //echo "SELECT SUM(y.amount) AS sm_amt,x.id FROM coll_cmc_billprint x,coll_cmc_amt_details y WHERE x.project_id='$getval->project_id' AND x.sp_id='$getval->subprj_id' AND x.unique_id=y.unique_id AND first_approve_status = '1' AND second_approve_status = '1'";exit;
                                $fetch_cmcbill_raised = mysqli_fetch_object($sql_cmcbill_raised);
                                
                                if(isset($fetch_cmcbill_raised->sm_amts)){
                                  $cmcbill_raised = $fetch_cmcbill_raised->sm_amts;
                                  //echo $bill_raised;
                                   }else{
                                  $cmcbill_raised = 0;
                                  //echo $bill_raised;
                                   }
                             
                              if(isset($sub_prj_value) || isset($cmcbill_raised)){
                              $cmcbill_pending = $sub_prj_value - $cmcbill_raised;
                             
                              }
                            
                               $sql_total_coll = mysqli_query($con,"SELECT SUM(z.`coll_amount`) AS sum_collmt,z.`coll_date` FROM coll_cmc_billprint x,cmc_coll_collection z WHERE x.`project_id`='$getval->project_id' AND x.`sp_id`='$getval->subprj_id' AND x.`id` = z.`bill_id` AND x.`first_approve_status` = '1' AND x.`second_approve_status` = '1'");
                                 
                                  //AND x.`orgn`='$org_id' AND z.`coll_date` BETWEEN '$frmdate' AND '$todate'
                                  $fetch_total_coll = mysqli_fetch_object($sql_total_coll);
                                  $totalcoll_amt =   $fetch_total_coll->sum_collmt;
                                  $totalcollected = $totalcoll_amt;
                                  if($totalcollected!='')
                                  {
                                     $totalcollected = $totalcoll_amt;
                                  }else{
                                    $totalcollected=0;
                                  }
                                  
                            $cmccoll_pending = $cmcbill_raised - $totalcollected;
                        

          $tbldt = $prj_name."\t".$sub_name."\t".$sub_prj_value."\t".$cmcbill_raised."\t".$cmcbill_pending."\t".$totalcollected."\t".$cmccoll_pending;
					$setData .= trim($tbldt) . "\n";             
                             
     }

if(mysqli_num_rows($sql_cmc1) >0){
                        
                       while($getval_main = mysqli_fetch_object($sql_cmc1))
                            {
                              $prj_name=$getval_main->pname;
                              $sub_name= $getval_main->spname;
                         
                          $cmc_results = mysqli_query($con,"SELECT sum(qty) as cmc_qty FROM main_prj_add WHERE project_id='$getval_main->project_id' AND subprj_id='$getval_main->subproject_id'");
                             $get_fetch_qty = mysqli_fetch_object($cmc_results);

                            if(isset($get_fetch_qty->cmc_qty))
                             {

                            $allquty = $get_fetch_qty->cmc_qty;

                             }else{

                              $allquty=0;  
                             }
                                 $total_cmc_cost=$getval_main->unit_value*$allquty;
                          
                               
                        
                                 $sql_cmcbill_raised1 = mysqli_query($con,"SELECT SUM(y.amount) AS tot_amts,x.id FROM coll_cmc_billprint x,coll_cmc_amt_details y WHERE x.project_id='$getval_main->project_id' AND x.sp_id='$getval_main->subproject_id' AND x.unique_id=y.unique_id AND first_approve_status = '1' AND second_approve_status = '1'");
                                //echo "SELECT SUM(y.amount) AS sm_amt,x.id FROM coll_cmc_billprint x,coll_cmc_amt_details y WHERE x.project_id='$getval->project_id' AND x.sp_id='$getval->subprj_id' AND x.unique_id=y.unique_id AND first_approve_status = '1' AND second_approve_status = '1'";exit;
                                $fetch_cmcbill_raised1 = mysqli_fetch_object($sql_cmcbill_raised1);
                                
                                if(isset($fetch_cmcbill_raised1->tot_amts)){
                                  $cmcbill_raised1 = $fetch_cmcbill_raised1->tot_amts;
                                  //echo $bill_raised;
                                   }else{
                                  $cmcbill_raised1= 0;
                                  //echo $bill_raised;
                                   }
                                  //echo $total_bill_raised;
                           
                           
                              if(isset($total_cmc_cost) || isset($cmcbill_raised1)){
                              $cmcbill_pending1 = $total_cmc_cost - $cmcbill_raised1;
                             
                              }
                               $sql_total_colls = mysqli_query($con,"SELECT SUM(z.`coll_amount`) AS sum_collmts,z.`coll_date` FROM coll_cmc_billprint x,cmc_coll_collection z WHERE x.`project_id`='$getval_main->project_id' AND x.`sp_id`='$getval_main->subproject_id' AND x.`id` = z.`bill_id` AND x.`first_approve_status` = '1' AND x.`second_approve_status` = '1'");
                                 
                                  //AND x.`orgn`='$org_id' AND z.`coll_date` BETWEEN '$frmdate' AND '$todate'
                                  $fetch_total_colls = mysqli_fetch_object($sql_total_colls);
                                  $totalcoll_amts =   $fetch_total_colls->sum_collmts;
                                  
                                  $totalcollect= $totalcoll_amts;
                                  if($totalcollect!='')
                                  {
                                     $totalcollect = $totalcoll_amts;
                                  }else{
                                    $totalcollect=0;
                                  }
                                   //$total = $coll_amt + $noncllt_amt + $collt_amt;
                                   //echo $total;
                               
                            
                              echo $cmccoll_pendings = $cmcbill_raised1 - $totalcollect;
                               //echo round($coll_pending,2);
                             
        $tbldt = $prj_name."\t".$sub_name."\t".$total_cmc_cost."\t".$cmcbill_raised1."\t".$cmcbill_pending1."\t".$totalcollect."\t".$cmccoll_pendings;
          $setData .= trim($tbldt) . "\n";       
                         }
                         }


		header("Content-type: application/octet-stream");
		header("Content-Disposition: attachment; filename=unexe_order_report.xls");
		header("Pragma: no-cache");
		header("Expires: 0"); 
		echo $header."\n".$tblhead."\n".$setData;
	}
?>