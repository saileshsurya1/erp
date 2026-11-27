
<?php require_once('../config.php'); 
// if ($_POST['sanction_id']!=='' && $_POST['orgid']!=='') 
// {
  $slt_loansanction_all=array();
  $slt_loansanction_all["arr_loansanction_all"]=array();

  $loansanction = mysqli_query($con, "SELECT * FROM `fin_loan_sanction` WHERE `org_id`='".$_POST['orgid']."' AND id='".$_POST['sanction_id']."' AND ((`firstg_apv`='1' AND `scndstg_apv`='2') AND (`firstg_cancl`='0' AND `scndstg_cancl`='0')) ORDER BY sanc_id ASC");
  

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

      $sta_loansanction=array(
        "ID" => $res_loansanction->id,
        "sanc_name" => $res_loansanction->sanc_id,
        "institute_type" => $institutename,
        "sanc_date" => date("d-m-Y", strtotime($res_loansanction->do_sanc)),
        "nody" =>"1"
      );
      array_push($slt_loansanction_all["arr_loansanction_all"], $sta_loansanction);

    }
  }
  else
  {
    $sta_loansanction=array(  
      "nody" =>"0"
    );
    array_push($slt_loansanction_all["arr_loansanction_all"], $sta_loansanction);
  }
  echo json_encode($slt_loansanction_all);
// }
?>





