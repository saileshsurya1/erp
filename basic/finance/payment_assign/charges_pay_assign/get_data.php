<?php require_once('../../../config.php'); ?>

<?php
if ($_POST['type'] == 'head') {
  if (isset($_POST['othrhead'])) {
    $othrhead = $_POST['othrhead'];

    $othrhead = $_POST['othrhead'];
    $headsql = mysqli_query($con, "SELECT `linkhead_id` FROM `fin_grouping_subtype` WHERE `id`='$othrhead'");
    $headres = mysqli_fetch_object($headsql);
    $linkhead_id = $headres->linkhead_id;
    $sql = mysqli_query($con, "SELECT `tbl_name`, `col_name`, `head_name`, col_appr_status FROM `fin_head_link` WHERE `head_id`='$linkhead_id'");
    $res = mysqli_fetch_object($sql);
    $lnkwith = $res->tbl_name;
    $col_nm = $res->col_name;
    $head_name = $res->head_name;
    $col_appr_status = $res->col_appr_status;
?>
    <option value=''>--- Select <?php echo $head_name; ?> No.---</option>";
<?php
    if ($col_nm != '') {
      $where = " WHERE `$col_appr_status` != '6'";
      $qury = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith" . $where);
      while ($row = mysqli_fetch_object($qury)) {
        echo "<option value='" . $row->$col_nm . "'>" . $row->$col_nm . "</option>";
      }
    } else {
      echo "<option value='0'>NA</option>";
    }
  }
} else if ($_POST['type'] == 'orderno') {
  if (isset($_POST['pjordno'])) {
    $orderno = $_POST['pjordno'];
    $othrhead = $_POST['othrhead'];
    $headsql = mysqli_query($con, "SELECT `linkhead_id`, `linkhead_name` FROM `fin_grouping_subtype` WHERE `id`='$othrhead'");
    $headres = mysqli_fetch_object($headsql);
    $linkhead_id = $headres->linkhead_id;
    $linkhead_name = $headres->linkhead_name;



    if($linkhead_name == 'LC Processing'){
      $lcidres = mysqli_fetch_object(mysqli_query($con, "SELECT `id` FROM `fin_lce` WHERE `lcnum`='$orderno'"));
      $lcid = $lcidres->id;
      $bankaccQry = mysqli_query($con, "SELECT CONCAT(bnk.bnkname, ' - ' ,bnk.accnum) as assignCreto FROM fin_lcasgn x LEFT JOIN fin_bank bnk ON x.bnkid = bnk.id WHERE x.lcnumid = '{$lcid}' GROUP BY bnk.accnum");
      // $assignCreto = $bankaccRes->assignCreto ?? $assignCreto;
    }elseif($linkhead_name == 'DD'){
      $bankaccQry = mysqli_query($con, "SELECT CONCAT(dd_banknm, ' - ' ,dd_accntno) as assignCreto FROM fin_ddtls WHERE dd_no = '{$orderno}' GROUP BY dd_accntno");
    }elseif($linkhead_name == 'FD'){
      $bankaccQry = mysqli_query($con, "SELECT CONCAT(fd_banknm, ' - ' ,accntno) as assignCreto FROM fin_fddtls WHERE fd_no = '{$orderno}' GROUP BY accntno");
    }else{

    }


    
    if (mysqli_num_rows($bankaccQry) > 0) {
      echo "<option value=''>--- Select Sub Project ---</option>";
      while ($bankaccRes = mysqli_fetch_object($bankaccQry)) {
        echo "<option value='" . $bankaccRes->assignCreto . "'>" . $bankaccRes->assignCreto . "</option>";
      }
    } else {
      echo "<option value=''>No Sub Project Found</option>";
    }
  }
} else if ($_POST['type'] == 'prjnm') {
  if (isset($_POST['prjid'])) {
    $prjid = $_POST['prjid'];
    $spqr = mysqli_query($con, "SELECT id,spname FROM `prj_subproject` WHERE `pid`='$prjid'");
    if (mysqli_num_rows($spqr) > 0) {
      echo "<option value=''>--- Select Sub Project ---</option>";
      while ($sprjnm = mysqli_fetch_object($spqr)) {
        echo "<option value='" . $sprjnm->id . "'>" . $sprjnm->spname . "</option>";
      }
    } else {
      echo "<option value=''>No Sub Project Found</option>";
    }
  }
}
?>