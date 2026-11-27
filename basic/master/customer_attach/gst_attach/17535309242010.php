<?php
require_once('../../auth.php');
require_once('../../config.php');


$action = $_REQUEST['action'];


if (isset($_REQUEST['ityp']) || $action == "getnm") {
    $ityp = mysqli_real_escape_string($con, $_REQUEST['ityp']);

    $matt = mysqli_query($con, "SELECT lnkwith, col_nm FROM fin_grouping_subtype WHERE id = '$ityp'");
    $res = mysqli_fetch_object($matt);

    if (!$res) {
        echo "<option value=''>Invalid subtype ID</option>";
        exit;
    }

    $lnkwith = $res->lnkwith;
    $col_nm = $res->col_nm;

    if ($lnkwith === 'mstr_emp') { ?>
        <select name="nm[]" id="nm" class="form-control select2">
            <option value=""> Select type Names </option>
            <?php
            $query = "
                SELECT x.position, x.employee_id, y.id, y.fullname AS name, d.dept_name
                FROM hr_employee_service_register x
                JOIN mstr_emp y ON x.emp_name = y.id
                JOIN hr_department d ON x.department_id = d.id
                WHERE x.ref_id = 0 AND y.status = '1'
                UNION
                SELECT x.position, x.employee_id, y.id, y.fullname AS name, d.dept_name
                FROM hr_employee_service_register x
                JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id
                JOIN hr_department d ON x.department_id = d.id
                WHERE x.ref_id <> 0 AND y.status = '1'
                ORDER BY id ASC
            ";

            $sqs = mysqli_query($con, $query);

            while ($rsm = mysqli_fetch_assoc($sqs)) {
                $idds = $rsm['id'];
                $fullname = $rsm['name'];
                $position = $rsm['position'];
                $dept_name = $rsm['dept_name'];
                $employee_id = $rsm['employee_id'];

                if (!empty($fullname)) {
                    echo "<option value='$idds'>" . htmlspecialchars("$fullname - $position ($employee_id) ($dept_name)") . "</option>";
                }
            }
            ?>
        </select>
    <?php
    } else {
    ?>
        <select name="nm[]" id="nm" class="form-control select2">
            <option value=""> Select type Names </option>
            <?php
            if (!empty($col_nm)) {
                $pan_col = $tan_col = $tin_col = '';

                $result = mysqli_query($con, "SHOW COLUMNS FROM `$lnkwith`");
                while ($col = mysqli_fetch_assoc($result)) {
                    $colname = strtolower($col['Field']);
                    if (in_array($colname, ['pan', 'supplier_pan', 'vendor_pan']) && !$pan_col) $pan_col = $col['Field'];
                    if (in_array($colname, ['tan', 'supplier_tan', 'tsnprt_tan', 'vendor_tan']) && !$tan_col) $tan_col = $col['Field'];
                    if (in_array($colname, ['gstin', 'sup_tin_no', 'tin_no']) && !$tin_col) $tin_col = $col['Field'];
                }

                if (!$pan_col || !$tan_col) {
                    echo '<option value="">PAN/TAN columns not found</option>';
                    exit;
                }

                $ids = [];
                $companynm = mysqli_real_escape_string($con, $companynm); // assuming $companynm is defined earlier
                $ids_query = mysqli_query($con, "SELECT id FROM fin_grouping_subtype WHERE col_nm LIKE '%$companynm%'");
                while ($id_row = mysqli_fetch_assoc($ids_query)) {
                    $ids[] = $id_row['id'];
                }

                $othrhead = mysqli_real_escape_string($con, $othrhead); // assuming $othrhead is defined earlier
                $where = (!empty($ids) && in_array($othrhead, $ids)) ? "AND group_subtype = '$othrhead'" : "";

                $query = mysqli_query($con, "
                    SELECT id, `$col_nm`, `$pan_col` AS pan, `$tan_col` AS tan, 
                           `$tin_col` AS tin, pan_or_tan_prefer, supplyplace, bilphone, dprtmnt 
                    FROM `$lnkwith` 
                    WHERE status = '1' $where
                ");

                while ($row = mysqli_fetch_assoc($query)) {
                    $partyName = htmlspecialchars($row[$col_nm]);
                    $pan = $row['pan_or_tan_prefer'] == 0 ? $row['pan'] : $row['tan'];
                    $tin = htmlspecialchars($row['tin']);

                    $state = '';
                    $state_id = mysqli_real_escape_string($con, $row['supplyplace']);
                    $state_query = mysqli_query($con, "SELECT sname FROM prj_state WHERE id = '$state_id'");
                    if ($state_row = mysqli_fetch_object($state_query)) {
                        $state = $state_row->sname;
                    }

                    $phone = htmlspecialchars($row['bilphone']);
                    $dept  = htmlspecialchars($row['dprtmnt']);

                    $label = "$partyName (PAN: $pan / TIN: $tin / State: $state / Phone: $phone / Dept: $dept)";
                    echo "<option value='" . $row['id'] . "'>" . htmlspecialchars($label) . "</option>";
                }
            } else {
                echo "<option value='0'>NA</option>";
            }
            ?>
        </select>
<?php
    }
}


else if ($action == "show_prjdtls") {     ///get project
      $headnm = $_POST['headnm'];
      $orgns = $_POST['orgns'];

      $get_clientnm = mysqli_query($con, "SELECT * FROM `fin_customers` WHERE `status`='1' AND group_subtype='12' AND id='$headnm' ORDER BY `companynm` ASC");
      $ftch_clnt = mysqli_fetch_object($get_clientnm);
      $clnt_nm = $ftch_clnt->companynm;

      $get_clntprj = mysqli_query($con, "SELECT * from (SELECT prj.id AS prjid,prj.pname AS prj_nm, clnt.prj_id FROM `resco_add_client` clnt LEFT JOIN `prj_project` prj ON (clnt.`prj_id`= prj.id AND prj.ptype='RESCO') WHERE clnt.apval_status IN ('1') AND prj.ptype_org='$orgns' AND clnt.client_id='$headnm' UNION ALL SELECT prj.id AS prjid,prj.pname AS prj_nm, prj_or.project_name FROM `prj_order` prj_or  LEFT JOIN `prj_project` prj ON prj_or.project_name=prj.id  WHERE prj.ptype='RESCO' AND prj.ptype_org='$orgns' AND (prj_or.client_name='$clnt_nm' OR prj_or.client_name='$headnm') AND (prj_or.first_stage_aprrove='2' AND prj_or.sec_stage_approve='1') ) AS result GROUP BY prjid ORDER BY prj_nm ASC");

      if ($get_clntprj->num_rows > 0) {
            echo "<option value=''>--Select Project--</option>";

            while ($ftchprj = mysqli_fetch_object($get_clntprj)) {

                  echo '<option value="' . $ftchprj->prjid . '">' . $ftchprj->prj_nm . '</option>';
            }
      } else {

            echo "<option value=''>Data Not Available</option>";
      }
} else if ($action == "show_subprjdtls") { ///get sub project
      $client_id = $_POST['client_id'];
      $project_id = $_POST['project_id'];
      $get_clntprj = '';
      $get_clientnm = mysqli_query($con, "SELECT * FROM `fin_customers` WHERE `status`='1' AND group_subtype='12' AND id='$client_id' ORDER BY `companynm` ASC");
      $ftch_clnt = mysqli_fetch_object($get_clientnm);
      $clnt_nm = $ftch_clnt->companynm;

      $get_clntprj = mysqli_query($con, "SELECT * from (SELECT subprj.id AS subprjid,subprj.spname AS sub_prjname,clnt.subprj_id FROM `resco_add_client` clnt 
        	LEFT JOIN `prj_subproject` subprj ON clnt.`subprj_id`= subprj.id 
        	WHERE clnt.client_id='$client_id' AND clnt.prj_id='$project_id' AND clnt.apval_status='1'
            UNION ALL  SELECT subprj.id AS subprjid,subprj.spname AS sub_prjname, prjor_dtls.sp_name FROM `prj_order` prj_or 
            LEFT JOIN `prj_order_details` prjor_dtls ON prj_or.unique_id=prjor_dtls.unique_id 
            LEFT JOIN `prj_subproject` subprj ON prjor_dtls.`sp_name`=subprj.id 
            WHERE prj_or.project_name='$project_id' AND (prj_or.client_name='$clnt_nm' OR prj_or.client_name='$client_id' AND (prj_or.first_stage_aprrove='1' AND prj_or.sec_stage_approve='1'))) AS result ORDER BY sub_prjname ASC");

      if (mysqli_num_rows($get_clntprj) > 0) {
            echo "<option value=''>--Select Sub Project--</option>";

            while ($ftchprj = mysqli_fetch_object($get_clntprj)) {

                  echo '<option value="' . $ftchprj->subprjid . '">' . $ftchprj->sub_prjname    . '</option>';
            }
      } else {

            echo "<option value=''>Data Not Available</option>";
      }
} else if ($action == "show_unitdtls") {  ///get Unit Name
      $project_id = $_POST['project_id'];
      $subprj_id = $_POST['subprj_id'];

      $get_untdtls = mysqli_query($con, "SELECT `id`, `unitname` FROM `resco_unitbill` WHERE `proj`='$project_id' AND `subpr_name`='$subprj_id' AND `approval1st_status`='1' AND `approval2nd_status`='1' ORDER by unitname ASC");
      if ($get_untdtls->num_rows > 0) {
            echo "<option value=''>--Select UNIT Name--</option>";

            while ($ftch_untdtls = mysqli_fetch_object($get_untdtls)) {

                  echo '<option value="' . $ftch_untdtls->id . '">' . $ftch_untdtls->unitname . '</option>';
            }
      } else {

            echo "<option value=''>Data Not Available</option>";
      }
} 