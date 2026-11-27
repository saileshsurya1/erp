<?php require_once('../../../config.php'); ?>
<?php
/*::Page Nomenclature::

# Module Name: Finance Module <Module name for which is it used>
# Page Name: get_lcr_dtls.php <self page name>
# About Page: This page is used to get lcr details for lc entry ajax page.
# Creation By: Sambit Kumar Pati <who created the page>
# Creation Date: 2021-09-08 <page creation date>
# Modification By: trupti <who recently modified this page>
# Modification Date: 24/5/2022 <page modification date>
# Linked Page(s): lcentry.php,   <pages name that link with this page>
# Database Tables: fin_lcr , prj_organisation , prj_supplier , fin_bank <tables name that link with this page>
*/
?>

<?php
if (isset($_POST['reqnumber'])) {
  $nm = $_POST['reqnumber'];
  $parameter_id = $_POST['parameter_id'];
  $res = mysqli_query($con, "SELECT x.id,x.org,x.party,x.cday,x.purpose,y.organisation,
            CASE 
                WHEN x.purpose = 'Supplier' THEN s.supplier_name
                WHEN x.purpose = 'Vendor' THEN v.vendor_name
            END AS party_name FROM fin_lcr x LEFT JOIN prj_organisation y ON x.org = y.id LEFT JOIN prj_supplier s ON x.party = s.id AND x.purpose = 'Supplier' LEFT JOIN prj_vendor v ON x.party = v.id AND x.purpose = 'Vendor' WHERE x.status = '1' AND x.id = '" . $_POST['reqnumber'] . "' ");

  if (mysqli_num_rows($res) > 0) {
    $row = mysqli_fetch_object($res);

    //to get total LCR amount
    $lcr_amnt = mysqli_query($con, "SELECT SUM(amnt) AS sum_lcr_PO_amnt FROM `fin_lcr_po_dtls` WHERE lcr_id='" . $row->id . "' ");
    $res_lcr_amnt = mysqli_fetch_object($lcr_amnt);

    //to get Process LCR amount in LC entry
    $process_lcr_amnt = mysqli_query($con, "SELECT SUM(amnt) AS process_lcr_amnt FROM `fin_lce` WHERE lcrreqnum='" . $row->id . "' AND aprv_status NOT IN ('5','6','8') AND status IN ('0','1') AND id != '$parameter_id' ");
    $res_process_lcr_amnt = mysqli_fetch_object($process_lcr_amnt);

    $orgid = $row->org;
    $orgnm = $row->organisation;
    $paryid = $row->party;
    $partynm = $row->party_name;
    $lcr_cday = $row->cday;

    $tot_lcr_amnt = $res_lcr_amnt->sum_lcr_PO_amnt;
    $process_lcr_amnt = $res_process_lcr_amnt->process_lcr_amnt;
    $avail_lcr_amnt = $tot_lcr_amnt - $process_lcr_amnt;

    $deptmntqry = mysqli_query($con, "SELECT x.id AS lc_limit_id, x.orgid, x.sanctionID, x.sanc_id_name, z.org_id, z.sanc_id, z.fin_inst_type, z.bank_nbfc_id FROM fin_lclimit x INNER JOIN fin_loan_sanction z ON x.sanctionID = z.id AND x.orgid = z.org_id INNER JOIN ( SELECT sanc_id_name, MAX(id) AS latest_lc_limit_id FROM fin_lclimit GROUP BY sanc_id_name ) t ON x.id = t.latest_lc_limit_id WHERE x.orgid = '" . $orgid . "' AND x.status = '1' AND z.status = '1'");

    // "SELECT DISTINCT x.id AS lc_limit_id, x.`orgid`, x.sanctionID, x.sanc_id_name, z.`org_id`, z.sanc_id, z.fin_inst_type, z.bank_nbfc_id FROM `fin_lclimit` x,`fin_loan_sanction` z WHERE x.sanctionID=z.id AND x.orgid=z.org_id AND x.`orgid`='".$orgid."' AND x.`status`='1' AND z.`status`='1' ORDER BY x.`id` DESC"


    if ($deptmntqry->num_rows > 0) {
      $isuebnk = "<option value=''>--Select Bank--</option>";
      while ($data = mysqli_fetch_object($deptmntqry)) {
        // echo "<pre>";print_r($data);
        if ($data->fin_inst_type == 'NBFC/Others') {
          $nbfcqr = mysqli_query($con, "SELECT * FROM `fin_nbfc` WHERE `id`=" . $data->bank_nbfc_id . " AND `status`='1'");
          $gtnbfc = mysqli_fetch_object($nbfcqr);

          $bank_nbfc = $gtnbfc->nbfcname;
          $bank_nbfc_id = $gtnbfc->id;
        }

        if ($data->fin_inst_type == 'Bank') {
          $bnknameqry = mysqli_query($con, "SELECT * FROM `fin_bankname` WHERE `id`=" . $data->bank_nbfc_id);
          $getbnkname = mysqli_fetch_object($bnknameqry);

          $bank_nbfc = $getbnkname->bankname;
          $bank_nbfc_id = $getbnkname->id;
        }

        //for edit part
        if ($_POST['parameter_id'] != '') {
          $fin_lce = mysqli_query($con, "SELECT * FROM fin_lce  WHERE id='" . $_POST['parameter_id'] . "' ");
          $res_fin_lce = mysqli_fetch_object($fin_lce);
          if (($res_fin_lce->issuebank) == ($data->lc_limit_id)) {
            $selected = "selected";
          } else {
            $selected = "";
          }
          //$isuebnk.="<option value='" . $data->lc_limit_id . "#" . $data->sanc_id . "' ".$selected." >".$bank_nbfc." (".$data->fin_inst_type.")</option>";
          $isuebnk .= "<option value='" . $data->lc_limit_id . "#" . $data->sanc_id . "' " . $selected . " >" . $bank_nbfc . " (" . $data->fin_inst_type . ") (" . $data->sanc_id . ")</option>";
        } else {
          //$isuebnk.="<option value='" . $data->lc_limit_id . "#" . $data->sanc_id . "'>".$bank_nbfc." (".$data->fin_inst_type.")</option>";
          $isuebnk .= "<option value='" . $data->lc_limit_id . "#" . $data->sanc_id . "'>" . $bank_nbfc . " (" . $data->fin_inst_type . ") (" . $data->sanc_id . ")</option>";
        }
      }
    } else {
      $isuebnk = "<option value=''>No Records Found</option>";
    }
  } else {
    $tot_lcr_amnt = '0';
    $process_lcr_amnt = '0';
    $avail_lcr_amnt = '0';
    $lcr_cday = '';

    $orgid = '';
    $orgnm = "NA";
    $paryid = '';
    $partynm = "NA";
    $isuebnk = "<option value=''>No Records Found</option>";
  }
  echo $orgid . "*" . $orgnm . "*" . $paryid . "*" . $partynm . "*" . $isuebnk . "*" . $tot_lcr_amnt . "*" . $process_lcr_amnt . "*" . $avail_lcr_amnt . "*" . $lcr_cday;
}
?>