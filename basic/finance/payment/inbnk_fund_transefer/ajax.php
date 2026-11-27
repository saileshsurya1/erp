<?php require_once('../../../config.php'); ?>

<?php
if ($_POST['type'] == 'orgnm') {
    if (isset($_POST['orgid'])) {
        $orgid = $_POST['orgid'];
        $sql = mysqli_query($con, "SELECT `id`, `pname` FROM `prj_project` WHERE (`ptype_org`='$orgid' OR `ptype` = 'Corporate') AND `status` = '1'");
        if (mysqli_num_rows($sql) > 0) {
            echo "<option value=''>Select Project</option>";
            while ($row = mysqli_fetch_object($sql)) {
                echo "<option value='" . $row->id . "'>" . $row->pname . "</option>";
            }
        } else {
            echo "<option value=''>NA</option>";
        }
    }
}
if ($_POST['type'] == 'prjid') {
    if (isset($_POST['prjid'])) {
        $prjid = $_POST['prjid'];
        $spqr = mysqli_query($con, "SELECT id,spname FROM `prj_subproject` WHERE `pid`='$prjid' AND `status` = '1'");
        if (mysqli_num_rows($spqr) > 0) {
            echo "<option value=''>Select Sub Project</option>";
            while ($sprjnm = mysqli_fetch_object($spqr)) {
                echo "<option value='" . $sprjnm->id . "'>" . $sprjnm->spname . "</option>";
            }
        } else {
            echo "<option value=''>NA</option>";
        }
    }
}
// if ($_POST['type'] == 'bank_name_details') {
//   if (isset($_POST['bnkid'])) {
//     $bnkid = $_POST['bnkid'];
//     $orgid = $_POST['orgid'];
//     $sql = mysqli_query($con, "SELECT `id`, `bnkname` FROM `fin_bank` WHERE `orgname`='$orgid' AND nickname = '$bnkid'");
//     if (mysqli_num_rows($sql) > 0) {
//       echo "<option value=''>Select Bank Name Details</option>";
//       while ($row = mysqli_fetch_object($sql)) {
//         echo "<option value='" . $row->id . "'>" . $row->bnkname . "</option>";
//       }
//     } else {
//       echo "<option value=''>NA</option>";
//     }
//   }
// }


if ($_POST['type'] == 'bankdetails') {
    if (isset($_POST['orgid']) && isset($_POST['actype'])) {
        $orgid = $_POST['orgid'];
        $actypeId = $_POST['actype'];
        if ($actypeId == '2') {
            $sql = mysqli_query($con, "SELECT x.id, x.bnkname FROM fin_work_capital x INNER JOIN fin_bankaccount y ON (x.id = y.bnkname) WHERE y.acc_type ='2' AND y.orgid='$orgid' AND x.scndstg_apv='1' AND y.status = '1' ");
            if (mysqli_num_rows($sql) > 0) {
                echo "<option value=''>Select Bank details name</option>";
                while ($row = mysqli_fetch_object($sql)) {
                    echo "<option value='" . $row->id . "'>" . $row->bnkname . "</option>";
                }
            } else {
                echo "<option value=''>No Record Found</option>";
            }
        } else if ($actypeId == '1') {
            $sql = mysqli_query($con, "SELECT x.id, x.bnkname, x.orgname, y.acc_type FROM `fin_bank` x INNER JOIN fin_bankaccount y ON (x.id = y.bnkname) WHERE x.orgname='$orgid' AND y.acc_type='$actypeId' AND y.status = '1' AND x.status = '1'");
            if (mysqli_num_rows($sql) > 0) {
                echo "<option value=''>Select Bank details name</option>";
                while ($row = mysqli_fetch_object($sql)) {
                    echo "<option value='" . $row->id . "'>" . $row->bnkname . "</option>";
                }
            } else {
                echo "<option value=''>No Record Found</option>";
            }
        } else {
            echo "<option value=''>In-Valid Request</option>";
        }
    }
}

if (isset($_POST['type']) && $_POST['type'] == 'bank_names') {
    if (!empty($_POST['bnknmid']) && !empty($_POST['orgid'])) {
        $bnknmid = mysqli_real_escape_string($con, $_POST['bnknmid']);
        $orgid1  = mysqli_real_escape_string($con, $_POST['orgid']);
        $acc_type_  = mysqli_real_escape_string($con, $_POST['acc_type_']);

        if ($acc_type_ == '1') {
            $sql1 = mysqli_query($con, "SELECT `id`, `accnm` FROM `fin_bankaccount` WHERE `orgid` = '$orgid1' AND `bnkname` = '$bnknmid' AND `status`='1' ");
            $accountOptions = "";
            $bankName = "";
            if (mysqli_num_rows($sql1) > 0) {
                $accountOptions .= "<option value=''>Select Account Name</option>";
                while ($row1 = mysqli_fetch_object($sql1)) {
                    $accountOptions .= "<option value='" . $row1->id . "'>" . htmlspecialchars($row1->accnm) . "</option>";
                }
            } else {
                $accountOptions = "<option value=''>NA</option>";
            }

            $sql2 = mysqli_query($con, "SELECT nickname FROM fin_bank WHERE id = '$bnknmid' AND `status`='1' ");
            $row2 = mysqli_fetch_object($sql2);
            $sql3 = mysqli_query($con, "SELECT id,bankname FROM fin_bankname WHERE id = '$row2->nickname' AND `status`='1' ");
            $row3 = mysqli_fetch_object($sql3);
            if (mysqli_num_rows($sql3) > 0) {
                $bankName = "<option value='" . $row3->id . "'>" . $row3->bankname . "</option>";
            } else {
                $bankName = "<option value=''>NA</option>";
            }
        } else if ($acc_type_ == '2') {
            $sql = mysqli_query($con, "SELECT x.id, x.bnkname FROM fin_work_capital x  WHERE x.org_id='$orgid1' AND x.scndstg_apv='1' AND x.id ='$bnknmid' ");
            if (mysqli_num_rows($sql) > 0) {
                $accountOptions .= "<option value=''>Select Bank details name...</option>";
                $row = mysqli_fetch_object($sql);
                $accountOptions .= "<option value='" . $row->id . "'>" . $row->bnkname . "</option>";
                $bankName = "<option value='" . $row->id . "'>" . $row->bnkname . "</option>";
            } else {
                $bankName = "<option value=''>No Record Found</option>";
            }
        }



        echo json_encode([
            "accountOptions" => $accountOptions,
            "bankName" => $bankName
        ]);
    }
}
if (isset($_POST['type']) && $_POST['type'] == 'accnm') {
    if (!empty($_POST['accnm'])) {
        $accnm = mysqli_real_escape_string($con, $_POST['accnm']);
        $acc_type_ = mysqli_real_escape_string($con, $_POST['acc_type_']);


        if ($acc_type_ == '1') {
            $sql1 = mysqli_query($con, "SELECT `id`,`update_amt`, `accntnum`  FROM `fin_bankaccount`  WHERE `id` = '$accnm' AND `status`='1' ");


            if (mysqli_num_rows($sql1) > 0) {
                $row = mysqli_fetch_assoc($sql1);
                $sql1 = mysqli_query($con, "SELECT * FROM internal_fund_transfer inf LEFT JOIN internal_fund_transfer_details infd ON inf.id = infd.parent_id WHERE inf.status='1' AND infd.type = 'FROM' AND infd.acc_name_id = ''");
                // Send back as JSON
                echo json_encode([
                    "update_amt" => $row['update_amt'],
                    "accntnum"   => $row['accntnum']
                ]);
            } else {
                echo json_encode(["update_amt" => "", "accntnum" => ""]);
            }
        } else if ($acc_type_ == '2') {
            $sql = mysqli_query($con, "SELECT x.lmt_amt, x.bnkaccno FROM fin_work_capital x  WHERE  x.id ='$accnm' ");
            if (mysqli_num_rows($sql) > 0) {
                $row = mysqli_fetch_assoc($sql);
                echo json_encode([
                    "update_amt" => $row['lmt_amt'],
                    "accntnum"   => $row['bnkaccno']
                ]);
            } else {
                echo json_encode(["update_amt" => "", "accntnum" => ""]);
            }
        }
    }
}
