<?php include("../../../config.php"); ?>

<?php
    if(isset($_POST['dbtr_typ'])) {
        function getDebtorTypeDetails($con, $partyColumn, $panColumn, $tanColumn, $lnkwith, $dbtrtype) {
            $options = '<option value="">---- Select Customer Name ----</option>';

            $table = mysqli_real_escape_string($con, $lnkwith);

            $query_str = "SELECT id, `$partyColumn`, `$panColumn`, `$tanColumn`, pan_or_tan_prefer, place_of_supply, bil_phone FROM `$table` WHERE `status`='1'";

            $query = mysqli_query($con, $query_str);
	
            if ($query) {
                while ($row = mysqli_fetch_assoc($query)) {
                    $pan = '';
                    if ($row['pan_or_tan_prefer'] == 0) {
                        $pan = $row[$panColumn];
                    } elseif ($row['pan_or_tan_prefer'] == 1) {
                        $pan = $row[$tanColumn];
                    }
        
                    // Get state name
                    $state = '';
                    $getstate = mysqli_query($con, "SELECT sname FROM prj_state WHERE id='" . mysqli_real_escape_string($con, $row['place_of_supply']) . "'");
                    if ($statede = $getstate->fetch_object()) {
                        $state = $statede->sname;
                    }
        
                    $phone = htmlspecialchars($row['bil_phone']);
                    $partyName = htmlspecialchars($row[$partyColumn]);
        
                    $optionName = $partyName . ' (' . htmlspecialchars($pan) . ', ' . htmlspecialchars($state) . ', ' . $phone . ')';
        
                    $options .= '<option value="' . htmlspecialchars($row['id']) . '">' . $optionName . '</option>';
                }
            }
            
            return $options;
        }
        $dbtrtype = mysqli_real_escape_string($con, $_POST['dbtr_typ']);
		$partynm = 'comp_name';
		$pancol = 'pan';
		$tancol = 'tan';
		$lnkwith = 'tbl_dc_customer';
		echo getDebtorTypeDetails($con, $partynm,$pancol,$tancol,$lnkwith,$dbtrtype);
    }
?>