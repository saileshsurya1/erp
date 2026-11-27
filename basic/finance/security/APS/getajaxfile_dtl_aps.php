<?php 
require_once('../../../auth.php'); 
include("../../../config.php"); 
?>
<?php 
if(isset($_POST['fdid']) && $_POST['parameter']=="FD" ){
    $fdnumb= $_POST['fdid'];
    $selctfdtl= mysqli_query($con, "SELECT `fd_amt`,`remaingfd_amt` FROM `fin_fddtls` WHERE `id`='$fdnumb'");
    $selctfdtl= mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id`='$fdnumb'");
    $fetchfdamt = mysqli_fetch_object($selctfdtl);
    echo $fetchfdamt->fd_amt .'#'. $fetchfdamt->remaingfd_amt;
    echo json_encode(array("fd_amt"=>$fetchfdamt->fd_amt,"remaingfd_amt"=>$fetchfdamt->remaingfd_amt,"fd_banknm"=>$fetchfdamt->fd_banknm,"fdexpr_date"=>$fetchfdamt->fdexpr_date,"bank_ifsc"=>$fetchfdamt->bank_ifsc,"fd_attach"=>$fetchfdamt->fd_attch));

}
if(isset($_POST['bgid']) && $_POST['parameter']=="BG" ){
    $bgid = $_POST['bgid'];
    $selctfdtl= mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `id`='$bgid'");
    $fetchfdamt = mysqli_fetch_object($selctfdtl);
    echo json_encode(array("bg_amnt"=>$fetchfdamt->bg_amnt,"bgexpr_dt"=>$fetchfdamt->bgexpr_dt,"bg_bnknm"=>$fetchfdamt->bg_bnknm,"bgdoc_no"=>$fetchfdamt->bgdoc_no,"bg_attch"=>$fetchfdamt->bg_attch));
}
if(isset($_POST['ddid']) && $_POST['parameter']=="DD" ){
    $ddid = $_POST['ddid'];
    $selctfdtl= mysqli_query($con, "SELECT * FROM `fin_ddtls` WHERE `id`='$ddid'");
    $fetchfdamt = mysqli_fetch_object($selctfdtl);
    echo json_encode(array("amtdd_emd"=>$fetchfdamt->dd_amt,"ddexpr_date"=>$fetchfdamt->ddexpr_date,"dd_banknm"=>$fetchfdamt->dd_banknm,"dd_attch"=>$fetchfdamt->dd_attch));
}
if(isset($_POST['tenderno'])){
    $tenderid =  $_POST['tenderno'];
    /*$getdprt = mysqli_query($con, "SELECT x.*, y.fullname, z.sname FROM `tend_searching` x, `mstr_emp` y, `tend_state` z WHERE x.`searchby`=y.`id` AND x.`state`=z.`id` AND x.`status`='1' AND x.`id`='$tenderid'");
    $getnmdprt = mysqli_fetch_object($getdprt);
    $dprtid = $getnmdprt->dprtmnt;
    $stateis = mysqli_query($con, "SELECT `id` FROM `prj_state` WHERE `sname`='$getnmdprt->sname'");
    $statedet = mysqli_fetch_object($stateis);
    $stateid = $statedet->id;
    $getdpr = mysqli_query($con, "SELECT `department` FROM `tend_department` WHERE `id`='$dprtid'");
    $getnmdprts = mysqli_fetch_object($getdpr);
    $department = $getnmdprts->department;
    $statename = $getnmdprt->sname;*/
    $getdetails = mysqli_query($con, "SELECT * FROM `tend_techbid` WHERE  id='$tenderid'");
    $getdtls = mysqli_fetch_object($getdetails);
    $stateid = $getdtls->state;
    $stateis = mysqli_query($con, "SELECT `id`,`sname` FROM `tend_state` WHERE `id`='$stateid'");
    $statedet = mysqli_fetch_object($stateis);
    $stateid = $statedet->id;
    $tendersearching = mysqli_query($con, "SELECT `tndrcode`,`tndrid`,`wrkloct`,`dprtmnt` FROM `tend_searching` WHERE `unique_code`= '".$getdtls->unique_code."'");
    $tendedetails = mysqli_fetch_object($tendersearching);
    $tendercode = $tendedetails->tndrcode;
    $tndrid = $tendedetails->tndrid;
    $wrkloct = $tendedetails->wrkloct;
    $dprtid = $tendedetails->dprtmnt;
    $getdpr = mysqli_query($con, "SELECT `department` FROM `tend_department` WHERE `id`='$dprtid'");
    $getnmdprts = mysqli_fetch_object($getdpr);
    $department = $getnmdprts->department;
    $statename = $statedet->sname;
    
    echo json_encode(array("state"=>$statename,"stateid"=>$stateid,"department"=>$department,"departmentid"=>$dprtid,"tendercode"=>$tendercode,"tenderid"=>$tndrid,"wrkloct"=>$wrkloct));
}
if(isset($_POST['cpbgtenderno']) && ($_POST['action'] == "cpbgtender")){
    $tenderid =  $_POST['cpbgtenderno'];
    $getdprt = mysqli_query($con, "SELECT x.*, y.fullname, z.sname FROM `tend_searching` x, `mstr_emp` y, `tend_state` z WHERE x.`searchby`=y.`id` AND x.`state`=z.`id` AND x.`status`='1' AND x.`id`='$tenderid'");
    $getnmdprt = mysqli_fetch_object($getdprt);
    $dprtid = $getnmdprt->dprtmnt;
    $stateis = mysqli_query($con, "SELECT `id` FROM `prj_state` WHERE `sname`='$getnmdprt->sname'");
    $statedet = mysqli_fetch_object($stateis);
    $stateid = $statedet->id;
    $getdpr = mysqli_query($con, "SELECT `department` FROM `tend_department` WHERE `id`='$dprtid'");
    $getnmdprts = mysqli_fetch_object($getdpr);
    $department = $getnmdprts->department;
    $statename = $getnmdprt->sname;
    $getorg = mysqli_query($con, "SELECT `bidcmpny` FROM `tend_techbid` WHERE `srch_id`='$tenderid'");
    $getorgdtls = mysqli_fetch_object($getorg);
    if(!empty($count_com)){
        $bidcompany = $getorgdtls->bidcmpny;
        $sqlforg = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$bidcompany'");
        $getsqlforg = mysqli_fetch_object($sqlforg);
        $organisation = $getsqlforg->organisation;
    }else{
        $organisation = 1;
    }
    echo json_encode(array("state"=>$statename,"stateid"=>$stateid,"department"=>$department,"departmentid"=>$dprtid,"organisation"=>$organisation));
}
if(isset($_POST['spbgtenderno']) && ($_POST['action'] == "spbgtender")){
    $tenderid =  $_POST['spbgtenderno'];
    $getdprt = mysqli_query($con, "SELECT x.*, y.fullname, z.sname FROM `tend_searching` x, `mstr_emp` y, `tend_state` z WHERE x.`searchby`=y.`id` AND x.`state`=z.`id` AND x.`status`='1' AND x.`id`='$tenderid'");
    $getnmdprt = mysqli_fetch_object($getdprt);
    $dprtid = $getnmdprt->dprtmnt;
    $stateis = mysqli_query($con, "SELECT `id` FROM `prj_state` WHERE `sname`='$getnmdprt->sname'");
    $statedet = mysqli_fetch_object($stateis);
    $stateid = $statedet->id;
    $getdpr = mysqli_query($con, "SELECT `department` FROM `tend_department` WHERE `id`='$dprtid'");
    $getnmdprts = mysqli_fetch_object($getdpr);
    $department = $getnmdprts->department;
    $statename = $getnmdprt->sname;
    $getorg = mysqli_query($con, "SELECT `bidcmpny` FROM `tend_techbid` WHERE `srch_id`='$tenderid'");
    $getorgdtls = mysqli_fetch_object($getorg);
    $count_com = mysqli_num_rows($getorg);  
    if(!empty($count_com)){
        $organisationid = $getorgdtls->bidcmpny;
        $sqlforg = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$organisationid'");
        $getsqlforg = mysqli_fetch_object($sqlforg);
        $organisation = $getsqlforg->organisation."_".$organisationid;
    }else{
        $organisation = 1;
    }
    echo json_encode(array("state"=>$statename,"stateid"=>$stateid,"department"=>$department,"departmentid"=>$dprtid,"organisation"=>$organisation));
}
if(isset($_POST['apstenderno']) && ($_POST['action'] == "apstender")){
    $tenderid =  $_POST['apstenderno'];
    $getdprt = mysqli_query($con, "SELECT x.*, y.fullname, z.sname FROM `tend_searching` x, `mstr_emp` y, `tend_state` z WHERE x.`searchby`=y.`id` AND x.`state`=z.`id` AND x.`status`='1' AND x.`id`='$tenderid'");
    $getnmdprt = mysqli_fetch_object($getdprt);
    $dprtid = $getnmdprt->dprtmnt;
    $stateis = mysqli_query($con, "SELECT `id` FROM `tend_state` WHERE `sname`='$getnmdprt->sname'");
    $statedet = mysqli_fetch_object($stateis);
    $stateid = $statedet->id;
    $getdpr = mysqli_query($con, "SELECT `department` FROM `tend_department` WHERE `id`='$dprtid'");
    $getnmdprts = mysqli_fetch_object($getdpr);
    $department = $getnmdprts->department;
    $statename = $getnmdprt->sname;
    $getorg = mysqli_query($con, "SELECT `bidcmpny` FROM `tend_techbid` WHERE `srch_id`='$tenderid'");
    $getorgdtls = mysqli_fetch_object($getorg);
    $getamt = mysqli_query($con, "SELECT emd_amount FROM `tend_loi` WHERE id='$tenderid'");
    $getamtdtls = mysqli_fetch_object($getamt);
    $amount = $getamtdtls->emd_amount;
    if(!empty($count_com)){
        $bidcompany = $getorgdtls->bidcmpny;
        $sqlforg = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$bidcompany'");
        $getsqlforg = mysqli_fetch_object($sqlforg);
        $organisation = $getsqlforg->organisation;
    }else{
        $organisation = 1;
    }
    echo json_encode(array("state"=>$statename,"stateid"=>$stateid,"department"=>$department,"departmentid"=>$dprtid,"organisation"=>$organisation,"amount"=>$amount));
}
if(isset($_POST['parameter']) && ($_POST['parameter'] == "deleteaction")){
    $sql = "DELETE FROM fin_emdapndtls WHERE id =".$_POST['val'];
    if (mysqli_query($con, $sql)) {
      echo 1;
    } else {
      echo 2;
    }
}
if(isset($_POST['parameter']) && ($_POST['parameter'] == "deletecpbgaction")){
    $sql = "DELETE FROM fin_cpbgapndtls WHERE id =".$_POST['val'];
    if (mysqli_query($con, $sql)) {
      echo 1;
    } else {
      echo 2;
    }
}
if(isset($_POST['parameter']) && ($_POST['parameter'] == "deleteapsaction")){
    //echo 6;exit;
    $slctqrmn = mysqli_query($con, "SELECT `totl_amnt` FROM `fin_apsdtls` WHERE `id`='".$_POST['apsid']."'");
    $rmnvl = mysqli_fetch_object($slctqrmn);
    $totl_amnt = $rmnvl->totl_amnt;
    $totlamnt = $totl_amnt - $_POST['amt'];
    $apsid = $_POST['apsid'];
    $updtfde = mysqli_query($con, "UPDATE `fin_apsdtls` SET `totl_amnt`='$totlamnt' WHERE `id`='".$apsid."'");
    if($updtfde){
        $sql = "DELETE FROM `fin_apsapndtls` WHERE id =".$_POST['val'];
        if (mysqli_query($con, $sql)) {
            if($_POST['type'] == 'FD'){
                $slctfdd = mysqli_query($con, "SELECT `fdusd_amt`,`remaingfd_amt` FROM `fin_fddtls` WHERE `id`='".$_POST['typeid']."'");
                $rmnvalue = mysqli_fetch_object($slctfdd);
                $usedamut = $rmnvalue->fdusd_amt;
                $usedamount = $usedamut - $_POST['amt'];
                $rmamount = $rmnvalue->remaingfd_amt + $_POST['amt'];
                $typeid = $_POST['typeid'];
                $updtfd = mysqli_query($con, "UPDATE `fin_fddtls` SET `fdusd_amt`='$usedamount',`remaingfd_amt`='$rmamount' WHERE `id`='$typeid'");
                echo 1;
            }elseif($_POST['type'] == 'BG'){
                $updtfd = mysqli_query($con, "UPDATE `fin_bgdtls` SET `status`='2' WHERE `id`='$typeid'");
                echo 1;
            }
        } else {
          echo 2;
        }
    }
}
if(isset($_POST['parameter']) && ($_POST['parameter'] == "deletebgaction")){
    $slct = mysqli_query($con, "SELECT `bg_id` FROM `fin_bgapndtls` WHERE `id`='".$_POST['val']."'");
    $rmnvl = mysqli_fetch_object($slct);
    $bgid = $rmnvl->bg_id;
    $slctqrmn = mysqli_query($con, "SELECT `totl_amnt` FROM `fin_bgdtls` WHERE `id`='".$bgid."'");
    $cntfdr = mysqli_num_rows($slctqrmn);
    $rmnvl = mysqli_fetch_object($slctqrmn);
    $totl_amnt = $rmnvl->totl_amnt;
    if($cntfdr == 1){
        $totlamnt = $totl_amnt - $_POST['amt'];
        $sql = "DELETE FROM `fin_bgapndtls` WHERE id =".$_POST['val'];
        $sql1 = "DELETE FROM `fin_fd_useddetail` WHERE id =".$_POST['val'];
        $value = $_POST['val'];
        $updtfde= mysqli_query($con, "UPDATE `fin_bgdtls` SET `totl_amnt`='$totlamnt' WHERE `id`='$value'");
        if ($con->query($sql) === TRUE) {
          if ($con->query($sql1) === TRUE) {
              echo 1;
            }
        }
    }else {
      echo 2;
    }
}
if(isset($_POST['parameter']) && ($_POST['parameter'] == "deleteemdaction")){
    $slctqrmn = mysqli_query($con, "SELECT `totl_amnt` FROM `fin_emddtls` WHERE `id`='".$_POST['emdid']."'");
    $rmnvl = mysqli_fetch_object($slctqrmn);
    $totl_amnt = $rmnvl->totl_amnt;
    $totlamnt = $totl_amnt - $_POST['amt'];
    $emdid = $_POST['emdid'];
    $updtfde = mysqli_query($con, "UPDATE `fin_emddtls` SET `totl_amnt`='$totlamnt' WHERE `id`='$emdid'");
    if($updtfde){
        $sql = "DELETE FROM `fin_emdapndtls` WHERE id =".$_POST['val'];
        if (mysqli_query($con, $sql)) {
            if($_POST['type'] == 'FD'){
                $slctfdd = mysqli_query($con, "SELECT `fdusd_amt`,`remaingfd_amt` FROM `fin_fddtls` WHERE `id`='".$_POST['typeid']."'");
                $rmnvalue = mysqli_fetch_object($slctfdd);
                $usedamut = $rmnvalue->fdusd_amt;
                $usedamount = $usedamut - $_POST['amt'];
                $rmamount = $rmnvalue->remaingfd_amt + $_POST['amt'];
                $typeid = $_POST['typeid'];
                $updtfd = mysqli_query($con, "UPDATE `fin_fddtls` SET `fdusd_amt`='$usedamount',`remaingfd_amt`='$rmamount' WHERE `id`='$typeid'");
                echo 1;
            }elseif($_POST['type'] == 'BG'){
                $updtfd = mysqli_query($con, "UPDATE `fin_bgdtls` SET `status`='2' WHERE `id`='$typeid'");
                echo 1;
            }
        } else {
          echo 2;
        }
    }
}
?>