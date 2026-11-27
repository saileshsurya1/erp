<?php require_once('../../config.php'); ?>
<?php require_once('../../auth.php'); ?>

<?php
include "clsOperatorPayment.php";
$objOptrPayment = new clsOperatorPayment($con);
?>

<?php
if(isset($_GET['proj_id']) && isset($_GET['subproj_id']))
{
  $sql = "SELECT pop.id, pop.stateid, ps.sname, pop.distid, pd.distname, pop.blockid, pb.blockname, pop.gpid, pg.gpname
  FROM prj_optr_prjdetails pop, prj_state ps, prj_district pd, prj_block pb, prj_gpanchayat pg
  WHERE pop.stateid=ps.id AND pop.distid=pd.id AND pop.blockid=pb.id AND pop.gpid=pg.id
  AND pop.prjid='".$_GET['proj_id']."' AND pop.subprjid='".$_GET['subproj_id']."'
  GROUP BY pop.stateid, ps.sname, pop.distid, pd.distname, pop.blockid, pb.blockname, pop.gpid, pg.gpname";

	$prjqr = mysqli_query($con, $sql);
	if(mysqli_num_rows($prjqr) > 0)
  {
		while($prjdtls = mysqli_fetch_object($prjqr))
    {
			$stateid = $prjdtls->stateid;
      $statename = $prjdtls->sname;

      $distid = $prjdtls->distid;
      $distname = $prjdtls->distname;

      $blockid = $prjdtls->blockid;
      $blockname = $prjdtls->blockname;

      $gpid = $prjdtls->gpid;
      $gpname = $prjdtls->gpname;

      $final_data[] = array("stateid"=>$stateid,"statename"=>$statename,
                          "distid"=>$distid,"distname"=>$distname,
                          "blockid"=>$blockid,"blockname"=>$blockname,
                          "gpid"=>$gpid,"gpname"=>$gpname);
		}
	}
  else{
    $final_data[] = array("result"=>0);
  }
  echo json_encode($final_data);
}?>

<?php
if(isset($_GET['data']) && $_GET['data']!="")
{
  $rqstdata = $_GET['data'];
  $count = substr_count($rqstdata,"#");

  if($count==1){
    $getdata = explode("#",$rqstdata);
    $projid = $getdata[0];
    $subprojid = $getdata[1];
  }

  if($count==2){
    $getdata = explode("#",$rqstdata);
    $projid = $getdata[0];
    $subprojid = $getdata[1];
    $keydata = $getdata[2];
    
    $key = substr($keydata,0,1);
    $keyid = filter_var($keydata, FILTER_SANITIZE_NUMBER_INT);
  }

  $sql = "SELECT 
  pom.operatorid, pom.operatorname, pom.operatorcontact, pom.operatorname AS ACCHOLDERNAME,
  pob.relationship, pob.bankname, pob.bankaccntno, pob.bankifsc, pop.stateid, pop.distid, pop.blockid, pop.gpid, pop.villageid, pop.fromdate, pop.todate
  FROM prj_optr_master pom 
  JOIN prj_optr_bankdetails pob ON pom.operatorid=pob.optrid
  JOIN prj_optr_prjdetails pop ON pom.operatorid=pop.optrid
  WHERE pom.approvalstatus='2' AND pom.status='1' AND pop.prjid='$projid' AND pop.subprjid='$subprojid' ";
  
  if($projid!='' && $subprojid!=''){
    $query = $sql;
  }

  # For Stateid
  if(isset($key) && $key=='S'){
    $query = $sql." AND pop.stateid='$keyid' ";
  }

  # For Districtid
  if(isset($key) && $key=='D'){
    $query = $sql." AND pop.distid='$keyid' ";
  }

  # For Blockid
  if(isset($key) && $key=='B'){
    $query = $sql." AND pop.blockid='$keyid' ";
  }

  # For GPid
  if(isset($key) && $key=='G'){
    $query = $sql." AND pop.gpid='$keyid' ";
  }

  //echo $query;

  $fetchdata = mysqli_query($con, $query);
  $numrows = mysqli_num_rows($fetchdata);
  
  if($numrows > 0)
  {
    $i = 1;
    while($resultData = mysqli_fetch_object($fetchdata))
    {
      $optr_ID = $resultData->operatorid;
      $bankaccntno = base64_decode($resultData->bankaccntno);
      $distname = $objOptrPayment->getDistrictName($resultData->distid, $resultData->stateid);
      $blockname = $objOptrPayment->getBlockName($resultData->blockid, $resultData->stateid, $resultData->distid);
      $gpname = $objOptrPayment->getPanchayatName($resultData->gpid, $resultData->stateid, $resultData->distid, $resultData->blockid);
      $villagename = $objOptrPayment->getVillageName($resultData->villageid, $resultData->stateid, $resultData->distid, $resultData->blockid, $resultData->gpid);

      $optrcost = $objOptrPayment->fetchOperatorCost($optr_ID, $projid, $subprojid);

      if($optrcost!="" || $optrcost!=null){
        $optrcost = $optrcost;
      }
      else{
        $optrcost = "0.00";
      }

      $fromdate = $resultData->fromdate;
      $todate = $resultData->todate;
      
      $ts1 = strtotime($fromdate);
      $ts2 = strtotime($todate);

      $year1 = date('Y', $ts1);
      $year2 = date('Y', $ts2);

      $month1 = date('m', $ts1);
      $month2 = date('m', $ts2);

      $noofmonths = (($year2 - $year1) * 12) + ($month2 - $month1);

      echo "<tr>
              <td> $i </td>
              <td> <input type='checkbox' name='optrcode[]' id='optrID$i' data-id='$i' value='$optr_ID' onclick='addOptrAmount(this.id)' /> </td>
              <td> $resultData->operatorname </td>
              <td> $resultData->operatorcontact </td>
              <td> $resultData->ACCHOLDERNAME </td>

              <td> $resultData->relationship </td>
              <td> $resultData->bankname </td>
              <td> <input type='text' name='optracntno[]' id='optracntno$i' value='$bankaccntno' readonly style='border:0px; pointer-events:none;' /> </td>
              <td> $resultData->bankifsc </td>

              <td> $distname </td>
              <td> $blockname </td>
              <td> $gpname </td>
              <td> $villagename </td>
              <td> <input type='text' name='totmonth' class='totmonth' value='$noofmonths' readonly style='width:35px' /> </td>

              <td> </td>
              <td> </td>
              <td> </td>
              <td> <input type='text' name='totrqstmonth[]' id='rqstmonth$i' class='rqstmonth' readonly style='width:35px' /> </td>
              <td> <input type='text' name='ratepermonth[]' id='permonthrate$i' class='permonthrate' value='$optrcost' readonly style='width:60px' /> </td>
              <td> <input type='text' name='totrqstamount[]' id='rqstamount$i' class='rqstamount' readonly style='width:70px' /> </td>
            </tr>";
		$i++;
    }
    echo "<tr> <td colspan='18'></td> <td>Net Amount</td> <td><input type='text' name='nettotamount' id='nettotamount' value='0' readonly style='width:70px' /></td> </tr>";
  }
  else{
    echo "<tr><td colspan='20'> No records found </td></tr>";
  }
}?>

<?php
if(isset($_POST['stringDatas']) && $_POST['stringDatas']!="")
{
  $reqbyid = $_SESSION['ERP_SESS_ID'];
  $jsonData = json_decode($_POST['stringDatas'],true);

  $rqstdate = $jsonData['request_date'];
  $rqstby = $jsonData['request_by'];
  $empcode = $jsonData['emp_code'];

  $projectid = $jsonData['project_id'];
  $subprojectid = $jsonData['subproject_id'];

  $noofmonth = $jsonData['totmonth'];
  $rqstamount = $jsonData['request_amount'];
  $totalopids = count($jsonData['opids']);

  $btnval = $jsonData['btnValue'];
  $editID = $jsonData['eid'];

  if($btnval=="ADD")
  {
    if($totalopids==1){
      $multiple_prnum = "0";
    }
    else{
      $multiple_prnum = "1";
    }

    $noofStages = mysqli_query($con, "SELECT `id`, `total_stage` FROM `fin_payaprv_amount_optr` WHERE '$rqstamount' BETWEEN `minamt` AND `maxamt`");
    $getStage = mysqli_fetch_object($noofStages);
    $stageID = $getStage->id;
    $totStage = $getStage->total_stage;

    mysqli_query($con,"BEGIN");

    $masterqry = "INSERT INTO `fin_payment_request`(`payreqdt`, `reqbyid`, `reqby`, `empcode`, `payreqfor`, `created_on`, `status`)
                  VALUES('$rqstdate', '$reqbyid', '$rqstby', '$empcode', 'Operator', NOW(), '1')";
    $insertmaster = mysqli_query($con, $masterqry);

    if($insertmaster)
    {
      $last_id = mysqli_insert_id($con);

      # -------------Block Start for Creating Refference Number------------------
      $sql = mysqli_query($con, "SELECT * FROM prj_optr_payrqst ORDER BY id DESC LIMIT 1");
      $numrows = mysqli_num_rows($sql);
      if($numrows==0){
        $snmbr = 1;
      }
      else{
        $sql1 = mysqli_query($con, "SELECT `rqstno` FROM prj_optr_payrqst ORDER BY id DESC LIMIT 1");
        $rslt = mysqli_fetch_object($sql1);
        $data = explode("#",$rslt->rqstno);
        $opt2 = $data[1];
        $lastno = filter_var($opt2, FILTER_SANITIZE_NUMBER_INT);
        $snmbr = $lastno+1;
      }
      # -------------Block End------------------

      # Block for Inserting data in `prj_optr_payrqst` Table
      $rnums = array();
      foreach($jsonData['opids'] as $val){
        $opid = $val;
        $prexpld = explode("#", $opid);
        $op_id = $prexpld[0];
        $op_amnt = $prexpld[1];
        $op_acntno = $prexpld[2];

        $totalamnt = $noofmonth * $op_amnt;

        $op_reqnum = 'OP/PR'.$snmbr;

        $subchildqry = "INSERT INTO `prj_optr_payrqst`(`pay_request_id`, `rqstno`, `rqst_date`, `rqstfor`, `operatorid`, `optr_acntno`, `noofmonth`, `optramount`, `totalamnt`, `rqst_by`, `creditor_name`, `projectid`, `subprojectid`, `status`, `is_paid`)
                      VALUES('$last_id', '$op_reqnum', '$rqstdate', 'Operator', '$op_id', '$op_acntno', '$noofmonth', '$op_amnt', '$totalamnt', '$rqstby', 'NA', '$projectid', '$subprojectid', '0', '0')";
        $insertsubchild = mysqli_query($con, $subchildqry);

        $rnums[] = $op_reqnum;
        $snmbr++;
      }

      $all_op_reqno = implode('#', $rnums);
      
      $childqry = "INSERT INTO `fin_all_pay_request`(`pay_request_id`, `payreq_by_id`, `is_multiple_prnum`, `pr_num`, `payreq_dt`, 
      `request_for`, `rqst_for_form_id`, `party_name`,`order_num`, `sub_prj`, `bms`, `payreq_amt`, `amt_range_id`, `amt_type`, 
      `total_aprv_stage`, `current_aprvl_stage`,`nxt_aprvl_stage`,`payreq_status`,`status`)
      VALUES('$last_id', '$reqbyid', '$multiple_prnum', '$all_op_reqno', '$rqstdate', 'Operator', '0', 'NA', 'NA', '$subprojectid', 'NA', '$rqstamount', '$stageID', 'Credit', '$totStage', '0', '1', '1', '1')";
      $insertchild = mysqli_query($con, $childqry);
      if($insertchild){
        $allpayreqid = mysqli_insert_id($con);
      }

      $insertAprvlQry = "INSERT INTO `fin_payreq_aprvl_msg`(`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`, `payreq_status`, `stat_msg_by`, `created_on`)
      VALUES('$last_id', '$allpayreqid', 'Raised', '1', '1', '$reqbyid', NOW())";
      $insertAprvl = mysqli_query($con, $insertAprvlQry);
    }

    if($insertmaster && $insertsubchild && $insertchild && $insertAprvl){
      mysqli_query($con,"COMMIT");
      $result = 1;
    }
    else{
      $result = 0;
    }
    echo $result;
  }

  if($btnval=="UPDATE"){
    $updateqry = "UPDATE `fin_all_pay_request` SET 
                is_multiple_prnum='$multiple_prnum', pr_num='$rqstno', request_for=''Operator'', sub_prj='$subprojectid', 
                payreq_amt='$rqstamount', amt_range_id='$stageID',
                total_aprv_stage='$totStage', current_aprvl_stage='0'
                WHERE pay_request_id='$editID'";

    $updatefinallpay = mysqli_query($con, $updateqry);
    if($updatefinallpay){
      $result = 1;
    }else{
      $result = 0;
    }
    echo $result;
  }
}?>

<?php
  # Block to Update Form Data
  if( isset($_GET['pjid']) && isset($_GET['sbpjid']) && isset($_GET['eid']))
  {
    $projid = $_GET['pjid'];
    $subprojid = $_GET['sbpjid'];
    $eid = $_GET['eid'];
    
    $sql = "SELECT 
    pom.operatorid, pom.operatorname, pom.operatorcontact, pom.operatorname AS ACCHOLDERNAME,
    pob.relationship, pob.bankname, pob.bankaccntno, pob.bankifsc, pop.stateid, pop.distid, pop.blockid, pop.gpid, pop.villageid, pop.fromdate, pop.todate
    FROM prj_optr_master pom 
    JOIN prj_optr_bankdetails pob ON pom.operatorid=pob.optrid
    JOIN prj_optr_prjdetails pop ON pom.operatorid=pop.optrid
    WHERE pom.approvalstatus='2' AND pom.status='1' AND pop.prjid='$projid' AND pop.subprjid='$subprojid' ";
    
    if($projid!='' && $subprojid!=''){
      $query = $sql;
    }

    /* # For Stateid
    if(isset($key) && $key=='S'){
      $query = $sql." AND pop.stateid='$keyid' ";
    }

    # For Districtid
    if(isset($key) && $key=='D'){
      $query = $sql." AND pop.distid='$keyid' ";
    }

    # For Blockid
    if(isset($key) && $key=='B'){
      $query = $sql." AND pop.blockid='$keyid' ";
    }

    # For GPid
    if(isset($key) && $key=='G'){
      $query = $sql." AND pop.gpid='$keyid' ";
    } */

    //echo $query;

    $fetchdata = mysqli_query($con, $query);
    $numrows = mysqli_num_rows($fetchdata);
    
    if($numrows > 0)
    {
      $i = 1;
      $finalAmount = 0;
      while($resultData = mysqli_fetch_object($fetchdata))
      {
        $optr_ID = $resultData->operatorid;
        $bankaccntno = base64_decode($resultData->bankaccntno);
        $distname = $objOptrPayment->getDistrictName($resultData->distid, $resultData->stateid);
        $blockname = $objOptrPayment->getBlockName($resultData->blockid, $resultData->stateid, $resultData->distid);
        $gpname = $objOptrPayment->getPanchayatName($resultData->gpid, $resultData->stateid, $resultData->distid, $resultData->blockid);
        $villagename = $objOptrPayment->getVillageName($resultData->villageid, $resultData->stateid, $resultData->distid, $resultData->blockid, $resultData->gpid);

        $optrcost = $objOptrPayment->fetchOperatorCost($optr_ID, $projid, $subprojid);

        if($optrcost!="" || $optrcost!=null){
          $optrcost = $optrcost;
        }
        else{
          $optrcost = "0.00";
        }

        $fromdate = $resultData->fromdate;
        $todate = $resultData->todate;
        
        $ts1 = strtotime($fromdate);
        $ts2 = strtotime($todate);

        $year1 = date('Y', $ts1);
        $year2 = date('Y', $ts2);

        $month1 = date('m', $ts1);
        $month2 = date('m', $ts2);

        $noofmonths = (($year2 - $year1) * 12) + ($month2 - $month1);

        $amntqry = "SELECT operatorid, noofmonth, optramount, totalamnt FROM prj_optr_payrqst 
                    WHERE operatorid='$optr_ID' AND projectid='$projid' AND subprojectid='$subprojid' AND pay_request_id='$eid'";
        $fetchpaydata = mysqli_query($con, $amntqry);
        $payData = mysqli_fetch_object($fetchpaydata);
        $edtoptrid = $payData->operatorid;

        if($optr_ID==$edtoptrid){
          $checked = "checked";
          $edttotmnth = $payData->noofmonth;
          $edtoptramnt = $payData->optramount;
          $edttotamnt = $payData->totalamnt;
        }
        else{
          $checked = "";
          $edttotmnth = "";
          $edtoptramnt = "";
          $edttotamnt = "";
        }
        $finalAmount = $finalAmount + $edttotamnt;
        if($finalAmount > 0){
          $finalAmount = sprintf('%.2f', $finalAmount);
        }else{
          $finalAmount = "0.00";
        }

        echo "<tr>
          <td> $i </td>
          <td><input type='checkbox' name='optrcode[]' id='optrID$i' data-id='$i' value='$optr_ID' onclick='addOptrAmount(this.id)' $checked /></td>
          <td> $resultData->operatorname </td>
          <td> $resultData->operatorcontact </td>
          <td> $resultData->ACCHOLDERNAME </td>

          <td> $resultData->relationship </td>
          <td> $resultData->bankname </td>
          <td> $bankaccntno </td>
          <td> $resultData->bankifsc </td>

          <td> $distname </td>
          <td> $blockname </td>
          <td> $gpname </td>
          <td> $villagename </td>
          <td> <input type='text' name='totmonth' class='totmonth' value='$noofmonths' readonly style='width:35px' /> </td>

          <td> </td>
          <td> </td>
          <td> </td>
          <td> <input type='text' name='totrqstmonth[]' id='rqstmonth$i' class='rqstmonth' readonly style='width:35px' value='$edttotmnth' /> </td>
          <td> <input type='text' name='ratepermonth[]' id='permonthrate$i' class='permonthrate' value='$optrcost' readonly style='width:60px' /> </td>
          <td> <input type='text' name='totrqstamount[]' id='rqstamount$i' class='rqstamount' readonly style='width:70px' value='$edttotamnt' /> </td>
        </tr>";
      $i++;
      }
      echo "<tr> <td colspan='18'></td> <td>Net Amount</td> <td><input type='text' name='nettotamount' id='nettotamount' value='$finalAmount' readonly style='width:70px' /></td> </tr>";
    }
  }
?>





