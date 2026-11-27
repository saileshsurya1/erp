<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
if(isset($_GET['smtdown_treport']))
{
	if(isset($_GET['types'])){
			$a = $_GET['types'];
			//echo $a;
			if($a == 1){
				//echo $a;
				$header = ""."\t".""."\t".""."\t"."BILL RAISED DETAILS";

				$tblhead = "SL NO "."\t"."BILL NO"."\t"."DATE"."\t"."VALUE";

				$i = 1;
                     $sql = mysqli_query($con,"SELECT id,unique_id,dated FROM prj_billprint WHERE first_approve_status = '1' AND second_approve_status = '1' AND project_id='$_REQUEST[prj_id]' AND sp_id='$_REQUEST[sub_prj_id]'");
                     $setData = '';
                     while($fetch = mysqli_fetch_object($sql)){
                     	$slno = $i;
                     	$bill = $fetch->id;
                     	$date = $fetch->dated;
                     	 $sql_amt = mysqli_query($con,"SELECT SUM(amount) AS sm FROM prj_amt_details WHERE unique_id='$fetch->unique_id'");
                                  $fetch_sum = mysqli_fetch_object($sql_amt);
                                  $sql_trial_amt = mysqli_query($con,"SELECT SUM(amount) AS trial_sm FROM prj_amt_trial_details WHERE unique_id='$fetch->unique_id'");
                                  $fetch_trial_sum = mysqli_fetch_object($sql_trial_amt);
                                  if(isset($fetch_sum->sm)){
                                    $amt = $fetch_sum->sm;
                                  }else{
                                    $amt = 0;
                                  }
                                  if(isset($fetch_trial_sum->trial_sm)){
                                  $trail_amt = $fetch_trial_sum->trial_sm;
                                }else{
                                  $trail_amt = 0;
                                }
                                  $total_amt = $amt + $trail_amt;
                                  //echo $total_amt;
                                
            $tbldt = $slno."\t".$bill."\t".$date."\t".$total_amt;

					$setData .= trim($tbldt) . "\n";  

                     $i++;}


			}elseif ($a == 2) {
				//echo $a;
				$header = ""."\t".""."\t".""."\t"."COLLECTION DETAILS";

				$tblhead = "SL NO. "."\t"."REF NO"."\t"."DATE"."\t"."AMOUNT";
				$i = 1;
                     $sql_total_coll = mysqli_query($con,"SELECT z.`id`,z.`coll_amount`,z.`non_collt_total`,z.`collt_total`,z.`coll_date` FROM prj_billprint x, coll_collection z WHERE x.`project_id`='$_REQUEST[prj_id]' AND x.`sp_id`='$_REQUEST[sub_prj_id]' AND x.`id` = z.`bill_id`");
                     $setData = '';
                     while($fetch_total_coll = mysqli_fetch_object($sql_total_coll)){
                     	$slno = $i;
                     	$ref_no = $fetch_total_coll->id;
                     	$date =$fetch_total_coll->coll_date;
                     	$coll_amt =   $fetch_total_coll->coll_amount;
                                        $noncllt_amt = $fetch_total_coll->non_collt_total;
                                        $collt_amt = $fetch_total_coll->collt_total;
                                        $total_coll = $coll_amt;
                                        //echo $total_coll;

            $tbldt = $slno."\t".$ref_no."\t".$date."\t".$total_coll;

					$setData .= trim($tbldt) . "\n";  

                     $i++;}

			}else{
					$header = ""."\t".""."\t".""."\t"."COLLECTION PENDING DETAILS";

					$tblhead = "SL NO."."\t"."BILL NO"."\t"."AMOUNT"."\t"."COLLECTED"."\t"."PENDING";
					 $i = 1;
                     $sql_coll_pending = mysqli_query($con,"SELECT id,unique_id,dated FROM prj_billprint WHERE first_approve_status = '1' AND second_approve_status = '1' AND project_id='$_REQUEST[prj_id]' AND sp_id='$_REQUEST[sub_prj_id]'"); 
                     	$setData = '';
                      while($fetch_coll_pending = mysqli_fetch_object($sql_coll_pending)){
                      	$slno = $i;
                      	$bill_no =  $fetch_coll_pending->id;
                      	$sql_amt = mysqli_query($con,"SELECT SUM(amount) AS sm FROM prj_amt_details WHERE unique_id='$fetch_coll_pending->unique_id'");
                                  $fetch_sum = mysqli_fetch_object($sql_amt);
                                  $sql_trial_amt = mysqli_query($con,"SELECT SUM(amount) AS trial_sm FROM prj_amt_trial_details WHERE unique_id='$fetch_coll_pending->unique_id'");
                                  $fetch_trial_sum = mysqli_fetch_object($sql_trial_amt);
                                  if(isset($fetch_sum->sm)){
                                    $amt = $fetch_sum->sm;
                                  }else{
                                    $amt = 0;
                                  }
                                  if(isset($fetch_trial_sum->trial_sm)){
                                  $trail_amt = $fetch_trial_sum->trial_sm;
                                }else{
                                  $trail_amt = 0;
                                }
                                  $total_amt = $amt + $trail_amt; //bill amount
                                  //echo $total_amt;
                                  $sql_coll_amt = mysqli_query($con,"SELECT  coll_amount,non_collt_total,collt_total,coll_date FROM coll_collection WHERE bill_id='$fetch_coll_pending->id'");
                                    
                                    if(mysqli_num_rows($sql_coll_amt) > 0){

                                    $fetch_coll_lln = mysqli_fetch_object($sql_coll_amt);

                              $coll_amt =  $fetch_coll_lln->coll_amount;
                                        $noncllt_amt = $fetch_coll_lln->non_collt_total;
                                        $collt_amt = $fetch_coll_lln->collt_total;
                                        $total_coll = $coll_amt;
                                        //echo $total_coll;
                                      }else{
                                          $total_coll = '0'; //collected amount
                                          //echo $total_coll;
                                      }
                                       $collection_pending = $total_amt - $total_coll;
                                $cll_pending =  round($collection_pending,2);
                      
                      $tbldt = $slno."\t".$bill_no."\t".$total_amt."\t".$total_coll."\t".$cll_pending;

					$setData .= trim($tbldt) . "\n"; 
					$i++;
                  }


			}
	}

	 header("Content-type: application/octet-stream");
		header("Content-Disposition: attachment; filename=unexe_order_details.xls");
		header("Pragma: no-cache");
		header("Expires: 0"); 
		echo $header."\n".$tblhead."\n".$setData;
	
}
?>