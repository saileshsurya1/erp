<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
if(isset($_REQUEST['smtdown_treport'])){

	$header = ""."\t".""."\t".""."\t"."UNEXEORDER REPORT";

	$tblhead = "PROJECT "."\t"."SUBPROJECT"."\t"."SUBPROJECT VALUE"."\t"."BILL RAISED"."\t"."BILL PENDING"."\t"."COLLECTION"."\t"."COLLECTION PENDING";


      $sql = mysqli_query($con,"SELECT x.*,y.sp_name,p.pname,s.spname FROM prj_order x,prj_order_details y,prj_project p,prj_subproject s WHERE x.unique_id =y.unique_id AND x.project_name = p.id  AND y.sp_name=s.id");
      $setData = '';
      while($fetch = mysqli_fetch_object($sql)){
      
                   $prj_name = $fetch->pname;
                   $sub_name = $fetch->spname;
                   $sqlqty = mysqli_query($con,"SELECT SUM(qty) AS tqty FROM  prj_order_add WHERE unique_id='$fetch->unique_id'");
                   $fetch_qty = mysqli_fetch_object($sqlqty);
                   $totalunitycost = $fetch_qty->tqty;
                   $getbdvalue = mysqli_query($con,"SELECT db_vlu FROM `prj_valuation`  WHERE `project_id` = '$fetch->project_name' AND `subprj_id` ='$fetch->sp_name'");
                   $fetch_dbvalue = mysqli_fetch_object($getbdvalue);
                          //$totaldbcost = $fetch_dbvalue->db_vlu;
                            if(isset($fetch_dbvalue->db_vlu)){
                              $totaldbcost = $fetch_dbvalue->db_vlu;
                             }else{
                               $totaldbcost = 0;
                              ///echo $sub_prj_value;
                             }
                    $sub_prj_value =$totalunitycost*$totaldbcost;
                          
         $sql_bill_raised = mysqli_query($con,"SELECT SUM(y.amount) AS sm_amt,x.id FROM prj_billprint x,prj_amt_details y WHERE x.project_id='$fetch->project_name' AND x.sp_id='$fetch->sp_name' AND x.unique_id=y.unique_id AND first_approve_status = '1' AND second_approve_status = '1'");
         $sql_trial_bill_raised = mysqli_query($con,"SELECT SUM(y.amount) AS sm_trial_amt,x.id FROM prj_billprint x,prj_amt_trial_details y WHERE x.project_id='$fetch->project_name' AND x.sp_id='$fetch->sp_name' AND x.unique_id=y.unique_id AND first_approve_status = '1' AND second_approve_status = '1'");

                                $fetch_bill_raised = mysqli_fetch_object($sql_bill_raised);
                                $fetch_trial_bill_raised = mysqli_fetch_object($sql_trial_bill_raised);
                                if(isset($fetch_bill_raised->sm_amt)){
                                  $bill_raised = $fetch_bill_raised->sm_amt;
                                  //echo $bill_raised;
                                }else{
                                  $bill_raised = 0;
                                  //echo $bill_raised;
                                }
                                  if(isset( $fetch_trial_bill_raised->sm_trial_amt)){
                                  $trial_bill_raised = $fetch_trial_bill_raised->sm_trial_amt;
                                  //echo $trial_bill_raised;
                                }else{
                                  $trial_bill_raised = 0;
                                  //echo $trial_bill_raised;
                                }
                                  $total_bill_raised = $bill_raised + $trial_bill_raised;

                                  if(isset($sub_prj_value) || isset($bill_raised)){
                              $bill_pending = $sub_prj_value - $total_bill_raised;
                              //echo $bill_pending;
                            }

                             $sql_total_cr = mysqli_query($con,"SELECT SUM(z.`coll_amount`) AS sum_cmt,z.`coll_date` FROM prj_billprint x,  coll_collection z WHERE x.`project_id`='$fetch->project_name' AND x.`sp_id`='$fetch->sp_name' AND x.`id` = z.`bill_id` AND x.`first_approve_status` = '1' AND x.`second_approve_status` = '1'");
                                
                                  //AND x.`orgn`='$org_id' AND z.`coll_date` BETWEEN '$frmdate' AND '$todate'
                                  $fetch_total_cr = mysqli_fetch_object($sql_total_cr);
                                  $coll_amt =   $fetch_total_cr->sum_cmt;
                                 
                                  $total = $coll_amt; //collection raised total
                                  if($total!='')
                                  {
                                    $total;
                                  }else{
                                    $total=0;
                                  }

                                  $coll_pending = $total_bill_raised - $total;

            $tbldt = $prj_name."\t".$sub_name."\t".$sub_prj_value."\t".$total_bill_raised."\t".$bill_pending."\t".$total."\t".$coll_pending;

					$setData .= trim($tbldt) . "\n";             
                             
}
		header("Content-type: application/octet-stream");
		header("Content-Disposition: attachment; filename=unexe_order_report.xls");
		header("Pragma: no-cache");
		header("Expires: 0"); 
		echo $header."\n".$tblhead."\n".$setData;
	}
?>