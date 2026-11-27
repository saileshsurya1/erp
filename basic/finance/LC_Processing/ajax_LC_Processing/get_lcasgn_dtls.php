<?php require_once('../../../config.php');

$today_date = date("Y-m-d"); ?>

<?php

/*::Page Nomenclature::
::Page Nomenclature::

# Module Name: Finance Module <Module name for which is it used>

# Page Name: lcasgnentry.php <self page name>

# About Page: This page is used for lc assign listing addition page.

# Creation By: Sambit Kumar Pati <who created the page>

# Creation Date: 2021-10-01 <page creation date>

# Modification By:  Trupti <who recently modified this page>

# Modification Date:  28/6/22 <page modification date>

# Linked Page(s): lcentry.php   <pages name that link with this page>

# Database Tables: fin_lce, fin_lcr, prj_supplier, prj_organisation, fin_bank, mstr_emp <tables name that link with this page>

*/

?>



<?php

$lcasgn_dtls = array();

$lcasgn_dtls["arr_lcasgn_dtls"] = array();



if (isset($_POST['lcnumid'])) {

  $lcnumid = $_POST['lcnumid'];
  $rcrdid = $_POST['rcrdid'];

  $res = mysqli_query($con, "SELECT x.*,Lcr.`lcrno`,Lcr.`pr_id`,Lcr.`spr_id`,Lcr.`purpose`,y.`organisation`,p.`pname`,sp.`spname`,z.`sanc_id_name`,z.`account_no`,z.`fin_bankacc_id`, a.*,
    CASE 
        WHEN Lcr.`purpose` = 'Supplier' THEN s.`supplier_name`
        WHEN Lcr.`purpose` = 'Vendor' THEN v.`vendor_name`
    END AS party_name FROM `fin_lce` x
    LEFT JOIN `fin_lcr` Lcr ON x.`lcrreqnum` = Lcr.`id`
    LEFT JOIN `prj_organisation` y ON x.`orgid` = y.`id`
    LEFT JOIN `prj_project` p ON Lcr.`pr_id` = p.`id`
    LEFT JOIN `prj_subproject` sp ON Lcr.`spr_id` = sp.`id`
    LEFT JOIN `lclimitentry_type` z ON (x.`issuebank` = z.`fin_lclimit_id` AND x.`limits_type` = z.`limits`)
    LEFT JOIN `fin_loan_sanction` a ON z.`sanc_id_name` = a.`sanc_id`
    LEFT JOIN `prj_supplier` s ON x.`partyid` = s.`id` AND Lcr.`purpose` = 'Supplier'
    LEFT JOIN `prj_vendor` v ON x.`partyid` = v.`id` AND Lcr.`purpose` = 'Vendor'
    WHERE x.`id` = '" . $lcnumid . "' AND x.`status` = '1' AND a.`finaldd_status` = '1' ORDER BY x.`id` DESC");

  if ($res->num_rows > 0) {

    $row = mysqli_fetch_object($res);



    if ($row->fin_inst_type == 'NBFC/Others') {

      $nbfcqr = mysqli_query($con, "SELECT * FROM `fin_nbfc` WHERE `id`=" . $row->bank_nbfc_id . " AND `status`='1'");

      $gtnbfc = mysqli_fetch_object($nbfcqr);

      $institutename = $gtnbfc->nbfcname;
    }



    if ($row->fin_inst_type == 'Bank') {

      $bnknameqry = mysqli_query($con, "SELECT * FROM `fin_bankname` WHERE `id`=" . $row->bank_nbfc_id);

      $getbnkname = mysqli_fetch_object($bnknameqry);

      $institutename = $getbnkname->bankname;
    }



    if ($row->account_no != '') {

      $account_no = $row->account_no;
    } else {

      $bank_account = mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE orgid='" . $row->orgid . "' AND id='" . $row->fin_bankacc_id . "' AND `status`='1' ORDER BY `accnm` ASC");

      $getbnk_acc = mysqli_fetch_object($bank_account);

      $account_name = $getbnk_acc->accnm;

      $account_no = $getbnk_acc->accntnum . "(" . $account_name . ")";
    }



    $rslt = mysqli_query($con, "SELECT sum(totalinvcamnt) as myamnt FROM `fin_lcasgn` WHERE lcnumid='$lcnumid' AND aprv_status IN ('0','1','2') AND id != '$rcrdid'");

    $rw = mysqli_fetch_object($rslt);

    if ($rw->myamnt != '') {

      $prvslcamnt = $rw->myamnt;
    } else {

      $prvslcamnt = 0;
    }



    $sta_lcasgn = array(

      "orgnm" => $row->organisation,

      "orgid" => $row->orgid,

      "pname" => $row->pname,

      "pid" => $row->pr_id,

      "spname" => $row->spname,

      "spid" => $row->spr_id,

      "bnknm" => $institutename,

      "bnkid" => $row->issuebank,

      "accnm" => $account_no,

      "accid" => $row->accnoid,

      "dte" => $row->issudt,

      "lcsplrnm" => $row->party_name,

      "lcsplrid" => $row->partyid,

      "amnt" => $row->amnt,

      "cday" => $row->cday,

      "lcreqID" => $row->lcrreqnum,

      "lcreqName" => $row->lcrno,

      "amnt_before" => $prvslcamnt,

      "party_purpose" => $row->purpose,

      "nody" => "1"

    );

    array_push($lcasgn_dtls["arr_lcasgn_dtls"], $sta_lcasgn);
  } else {



    $sta_lcasgn = array(

      "nody" => "0"

    );

    array_push($lcasgn_dtls["arr_lcasgn_dtls"], $sta_lcasgn);
  }



  echo json_encode($lcasgn_dtls);
}

?>