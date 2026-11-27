<?php include("../config.php"); ?>
<?php
// if ($_POST['sanction_id']!=='' && $_POST['orgid']!=='') 
// {
  $slt_loansanction_all=array();
  $slt_loansanction_all["loansanction_all"]=array();

  $loansanction = mysqli_query($con, "SELECT * FROM `fin_loan_sanction` WHERE `org_id`='".$_POST['orgid']."' AND sanc_id='".$_POST['sanction_id']."' AND ((`firstg_apv`='1' AND `scndstg_apv`='2') AND (`firstg_cancl`='0' AND `scndstg_cancl`='0')) ORDER BY id DESC LIMIT 1");

  if($loansanction->num_rows > 0)
  {
    while($res_loansanction= mysqli_fetch_object($loansanction))
    {

      if($res_loansanction->fin_inst_type=='NBFC/Others')
      {
        $nbfcqr = mysqli_query($con, "SELECT * FROM `fin_nbfc` WHERE `id`=".$res_loansanction->bank_nbfc_id." AND `status`='1'");
        $gtnbfc = mysqli_fetch_object($nbfcqr);
        $institutename= $gtnbfc->nbfcname;
      }

      if($res_loansanction->fin_inst_type=='Bank')
      {
        $bnknameqry=mysqli_query($con,"SELECT * FROM `fin_bankname` WHERE `id`=".$res_loansanction->bank_nbfc_id);
        $getbnkname = mysqli_fetch_object($bnknameqry);
        $institutename= $getbnkname->bankname;
      }

      /*primary limit of BG
        ********************/
      $BG_limit = mysqli_query($con, "SELECT * FROM `fin_loan_type` WHERE `loan_sanc_id`='".$res_loansanction->id."' AND  `loan_type`='BG' ");
      $result_BG_limit = mysqli_fetch_object($BG_limit);

      /*used limit of BG
        *****************/
      $tdatel= date('Y-m-d');
      $used_BG_limit = mysqli_query($con, "SELECT SUM(`bg_amnt`) AS used_BG_limit FROM `fin_bgdtls` WHERE `bgexpr_dt` > '".$tdatel."' AND `status` IN ('2', '3', '5') AND `orgnstion`='".$_POST['orgid']."' AND  `sanction_name`='".$_POST['sanction_id']."' ORDER BY `id` DESC");
      $result_used_BG_limit = mysqli_fetch_object($used_BG_limit);

      /*$used_BGLC_limit = mysqli_query($con, "SELECT z.id, z.sanc_id, y.sanc_id_name, x.* 
                                            FROM `fin_loan_sanction` AS z
                                            LEFT JOIN `fin_lclimit` AS y ON z.sanc_id=y.sanc_id_name
                                            LEFT JOIN `fin_loan_type_bg_lc` AS x  ON z.id=x.loan_sanc_id
                                            WHERE z.id IN (SELECT MAX(id) FROM `fin_loan_sanction` WHERE firstg_apv='1' AND scndstg_apv='2' GROUP BY sanc_id) 
                                            AND z.sanc_id='".$_POST['sanction_id']."' AND y.`aprv_status`='1' GROUP BY z.sanc_id "); 
      $res_used_BGLC_limit = mysqli_fetch_object($used_BGLC_limit);

      if ($used_BGLC_limit->num_rows==0) 
      {
        $used_BGLC="0";
      }
      else
      {
        $used_BGLC=$res_used_BGLC_limit->bg_lc_limit;
      }*/

      $used_BGLC_entrylimit = mysqli_query($con, "SELECT SUM(x.`amnt`) AS used_bg_lc_amnt, y.fin_lclimit_id 
                                                  FROM `fin_lce` AS x 
                                                  LEFT JOIN `lclimitentry_type` AS y ON (x.issuebank = y.fin_lclimit_id AND x.limits_type=y.limits)
                                                  WHERE x.`limits_type`='BG' AND x.aprv_status IN ('2') AND  y.sanc_id_name='".$_POST['sanction_id']."' ");
      $res_used_BGLC_entrylimit = mysqli_fetch_object($used_BGLC_entrylimit);
      if ( $res_used_BGLC_entrylimit->used_bg_lc_amnt!='' ) 
      {
        $used_BGLC=$res_used_BGLC_entrylimit->used_bg_lc_amnt;
      }
      else
      {
        $used_BGLC=0;
      }

      /*processed limit of BG
        *********************/
      $processed_limit = mysqli_query($con, "SELECT SUM(`bg_amnt`) AS processed_limit FROM `fin_bgdtls` WHERE  `status` IN ('0', '1', '8', '9') AND `orgnstion`='".$_POST['orgid']."' AND  `sanction_name`='".$_POST['sanction_id']."' ORDER BY `id` DESC");
      $result_processed_limit = mysqli_fetch_object($processed_limit);

      /*$process_BGLC_limit = mysqli_query($con, "SELECT z.id, z.sanc_id, y.sanc_id_name,x.* FROM `fin_loan_sanction` AS z, `fin_lclimit` AS y, `fin_loan_type_bg_lc` AS x WHERE z.id IN (SELECT MAX(id) FROM `fin_loan_sanction` WHERE firstg_apv='1' AND scndstg_apv='2' GROUP BY sanc_id) AND z.sanc_id='".$_POST['sanction_id']."' AND z.sanc_id=y.sanc_id_name AND z.id=x.loan_sanc_id AND y.`aprv_status` IN ('0', '2', '3') GROUP BY z.sanc_id ");  
      $res_process_BGLC_limit = mysqli_fetch_object($process_BGLC_limit);
      if ($process_BGLC_limit->num_rows==0) 
      {
        $process_BGLC="0";
      }
      else
      {
        $process_BGLC=$res_process_BGLC_limit->bg_lc_limit;
      }*/

      $process_BGLC_limit = mysqli_query($con, "SELECT SUM(x.`amnt`) AS process_BG_amnt, y.fin_lclimit_id 
                                              FROM `fin_lce` AS x 
                                              LEFT JOIN `lclimitentry_type` AS y ON (x.issuebank = y.fin_lclimit_id AND x.limits_type=y.limits)
                                              WHERE x.`limits_type`='BG' AND x.aprv_status IN ('0','1','3','4') "); //0=raise, 1=1st approve, 3&4=recheck
      $res_process_BGLC_limit = mysqli_fetch_object($process_BGLC_limit);
      if ( $res_process_BGLC_limit->process_BG_amnt!='' ) 
      {
        $process_BGLC=$res_process_BGLC_limit->process_BG_amnt;
      }
      else
      {
        $process_BGLC=0;
      }

      /*Available limit of BG
        *********************/
      $available_limit= $result_BG_limit->loan_limit-($result_used_BG_limit->used_BG_limit + $used_BGLC + $result_processed_limit->processed_limit + $process_BGLC);

      if ( $available_limit=='' ) 
      {
        $available_limit = 0;
      }

      if ( $result_used_BG_limit->used_BG_limit=='' ) 
      {
        $result_used_BG_limit->used_BG_limit = 0;
      }

      $sta_loansanction=array(
        "ID" => $res_loansanction->id,
        "sanc_name" => $res_loansanction->sanc_id,
        "institute_type" => $institutename,
        "sanc_date" => date("d-m-Y", strtotime($res_loansanction->do_sanc)),
        "total_limit" => $result_BG_limit->loan_limit,
        "available_limit" => $available_limit,
        "all_used_limit" => ($result_used_BG_limit->used_BG_limit)+$used_BGLC,
        "processed_limit" => ($result_processed_limit->processed_limit)+$process_BGLC,
        "process_BGLC" => $process_BGLC,
        "used_BGLC" => $used_BGLC,
        "nody" =>"1"
      );
      array_push($slt_loansanction_all["loansanction_all"], $sta_loansanction);

    }
  }
  else
  {
    $sta_loansanction=array(  
      "nody" =>"0"
    );
    array_push($slt_loansanction_all["loansanction_all"], $sta_loansanction);
  }
  echo json_encode($slt_loansanction_all);
// }
?>

