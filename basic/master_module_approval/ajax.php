<?php include("../config.php"); 
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
?>
<?php
if (isset($_GET['prj_id'])) {
	$prj_id = $_GET['prj_id'];
	$get_data = mysqli_query($con, "SELECT * FROM prj_subproject WHERE `pid` = '$prj_id'");
	$fetch = mysqli_fetch_object($get_data);
}
// Used for add_project_assign.php [Project assignment]
if (isset($_POST['pname'])) {
	$pname = mysqli_real_escape_string($con, $_POST['pname']);
	$sqlprj = "SELECT * FROM `prj_subproject` WHERE `pid`='$pname' AND `status`='1'";
	$resulto = mysqli_query($con, $sqlprj);
	echo "<option value=''>" . "--- Select---" . "</option>";
	while ($rowprj = mysqli_fetch_object($resulto)) {
		echo "<option value='$rowprj->id'>" . $rowprj->spname . "</option>";
	}
}
// Used for set_position_add.php [Project Manager & Incharge Head]
if (isset($_POST['pname2'])) {
	$pname2 = mysqli_real_escape_string($con, $_POST['pname2']);
	$sqlprj = "SELECT * FROM `prj_subproject` WHERE `pid`='$pname2' AND `status`='1'";
	$resulto = mysqli_query($con, $sqlprj);
	echo "<option value=''>" . "--- Select---" . "</option>";
	while ($rowprj = mysqli_fetch_object($resulto)) {
		echo "<option value='$rowprj->id'>" . $rowprj->spname . "</option>";
	}
}
?>

<?php
// Used for set_position_add.php [Project Manager & Incharge Head]

if (isset($_POST['parmeter']) && ($_POST['parmeter'] == 'getposition')) {
	$abbr = $_POST['abbr'];
	if ($abbr == 'IN') {
		$get_data = mysqli_query($con, "SELECT * FROM mstr_emp order by `fullname` asc");
		while ($rowpos = mysqli_fetch_object($get_data)) {
			echo "<option value='$rowpos->id'>" . $rowpos->fullname . "</option>";
		}
	} else {
		$get_data = mysqli_query($con, "SELECT * FROM module_set_position WHERE `abbreviation` = '$abbr'");
		if ($get_data->num_rows > 0) {
			echo "<option value=''>--Select Designation--</option>";
			while ($fetch = mysqli_fetch_assoc($get_data)) {
				if ($fetch['abbreviation'] == "BH") {
					$pos_table = "SELECT * FROM `module_bsns_unit` WHERE `id`= '" . $fetch['position'] . "'";
					$resulto = mysqli_query($con, $pos_table);
					while ($rowpos = mysqli_fetch_object($resulto)) {
						echo "<option value='$rowpos->id'>" . $rowpos->unit_name . "</option>";
					}
				} else if ($fetch['abbreviation'] == "ZH") {
					$pos_table = "SELECT * FROM module_zone WHERE id ='" . $fetch['position'] . "'";
					$resulto = mysqli_query($con, $pos_table);
					while ($rowpos = mysqli_fetch_object($resulto)) {
						echo "<option value='$rowpos->id'>" . $rowpos->zone_name . "</option>";
					}
				} else if ($fetch['abbreviation'] == "DH") {
					$pos_table = "SELECT * FROM hr_department WHERE id ='" . $fetch['position'] . "'";
					$resulto = mysqli_query($con, $pos_table);
					while ($rowpos = mysqli_fetch_object($resulto)) {
						echo "<option value='$rowpos->id'>" . $rowpos->dept_name . "</option>";
					}
				} else if ($fetch['abbreviation'] == "VH") {
					$pos_table = "SELECT * FROM hr_department WHERE id ='" . $fetch['position'] . "'";
					$resulto = mysqli_query($con, $pos_table);
					while ($rowpos = mysqli_fetch_object($resulto)) {
						echo "<option value='$rowpos->id'>" . $rowpos->dept_name . "</option>";
					}
				} else if ($fetch['abbreviation'] == "PM") {
					$pos_table = "SELECT * FROM prj_project WHERE id ='" . $fetch['position'] . "'";
					$resulto = mysqli_query($con, $pos_table);
					while ($rowpos = mysqli_fetch_object($resulto)) {
						echo "<option value='$rowpos->id'>" . $rowpos->pname . "</option>";
					}
				} else if ($fetch['abbreviation'] == "PI") {
					$pos_table = "SELECT * FROM prj_project WHERE id ='" . $fetch['position'] . "'";
					$resulto = mysqli_query($con, $pos_table);
					while ($rowpos = mysqli_fetch_object($resulto)) {
						echo "<option value='$rowpos->id'>" . $rowpos->pname . "</option>";
					}
				}
			}
		} else {
			echo 2;
		}
	}
}

// Used for set_position_add.php [Project Manager & Incharge Head] //for cash range

if (isset($_POST['parmeter2']) && ($_POST['parmeter2'] == 'getposition2')) {
	$cas_abbr = $_POST['cas_abbr'];
	if ($cas_abbr == 'IN') {
		$get_data = mysqli_query($con, "SELECT * FROM mstr_emp order by `fullname` asc");
		while ($rowpos = mysqli_fetch_object($get_data)) {
			echo "<option value='$rowpos->id'>" . $rowpos->fullname . "</option>";
		}
	} else {
		$get_data2 = mysqli_query($con, "SELECT * FROM module_set_position WHERE `abbreviation` = '$cas_abbr'");
		if ($get_data2->num_rows > 0) {
			echo "<option value=''>--Select Designation--</option>";
			while ($fetch2 = mysqli_fetch_assoc($get_data2)) {
				if ($fetch2['abbreviation'] == "BH") {
					$pos_table2 = "SELECT * FROM `module_bsns_unit` WHERE `id`= '" . $fetch2['position'] . "'";
					$resulto2 = mysqli_query($con, $pos_table2);
					while ($rowpos2 = mysqli_fetch_object($resulto2)) {
						echo "<option value='$rowpos2->id'>" . $rowpos2->unit_name . "</option>";
					}
				} else if ($fetch2['abbreviation'] == "ZH") {
					$pos_table2 = "SELECT * FROM module_zone WHERE id ='" . $fetch2['position'] . "'";
					$resulto2 = mysqli_query($con, $pos_table2);
					while ($rowpos2 = mysqli_fetch_object($resulto2)) {
						echo "<option value='$rowpos2->id'>" . $rowpos2->zone_name . "</option>";
					}
				} else if ($fetch2['abbreviation'] == "DH") {
					$pos_table2 = "SELECT * FROM hr_department WHERE id ='" . $fetch2['position'] . "'";
					$resulto2 = mysqli_query($con, $pos_table2);
					while ($rowpos2 = mysqli_fetch_object($resulto2)) {
						echo "<option value='$rowpos2->id'>" . $rowpos2->dept_name . "</option>";
					}
				} else if ($fetch2['abbreviation'] == "VH") {
					$pos_table2 = "SELECT * FROM hr_department WHERE id ='" . $fetch2['position'] . "'";
					$resulto2 = mysqli_query($con, $pos_table2);
					while ($rowpos2 = mysqli_fetch_object($resulto2)) {
						echo "<option value='$rowpos2->id'>" . $rowpos2->dept_name . "</option>";
					}
				} else if ($fetch2['abbreviation'] == "PM") {
					$pos_table2 = "SELECT * FROM prj_project WHERE id ='" . $fetch2['position'] . "'";
					$resulto2 = mysqli_query($con, $pos_table2);
					while ($rowpos2 = mysqli_fetch_object($resulto2)) {
						echo "<option value='$rowpos2->id'>" . $rowpos2->pname . "</option>";
					}
				} else if ($fetch2['abbreviation'] == "PI") {
					$pos_table2 = "SELECT * FROM prj_project WHERE id ='" . $fetch2['position'] . "'";
					$resulto2 = mysqli_query($con, $pos_table2);
					while ($rowpos2 = mysqli_fetch_object($resulto2)) {
						echo "<option value='$rowpos2->id'>" . $rowpos2->pname . "</option>";
					}
				}
			}
		} else {
			echo 2;
		}
	}
} ?>

	<?php
	// Get-Head in approval matrix form -->

	if (isset($_POST['parmeter']) && ($_POST['parmeter'] == 'gethead')) {
		$abbr = $_POST['abbr'];
		$designated = $_POST['designated'];
		$get_data = mysqli_query($con, "SELECT `head_name` FROM module_set_position WHERE abbreviation = '$abbr' AND position = '$designated'");
		if ($get_data->num_rows > 0) {
			$fetch = mysqli_fetch_array($get_data);
			$resulto = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`= '" . $fetch['head_name'] . "'");
			$rowhead = mysqli_fetch_object($resulto);
			$response = array(
				'empid' => $rowhead->id,
				'empname'  => $rowhead->fullname,
			);
			echo json_encode($response);
		}
	}

	// Get-Head in approval matrix form --> for cash range

	if (isset($_POST['parmeter4']) && ($_POST['parmeter4'] == 'gethead2')) {
		$cas_abbr = $_POST['cas_abbr'];
		$cas_designated = $_POST['cas_designated'];
		$get_data2 = mysqli_query($con, "SELECT * FROM module_set_position WHERE abbreviation = '$cas_abbr' AND `position` = '$cas_designated'");
		if ($get_data2->num_rows > 0) {
			while ($fetch2 = mysqli_fetch_assoc($get_data2)) {
				if ($fetch2['position'] != '') {
					$resulto2 = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`= '" . $fetch2['head_name'] . "'");
					$rowhead2 = mysqli_fetch_array($resulto2);
					echo $rowhead2->fullname . '*' . $rowhead2->id;
				}
			}
		}
	}
	?>
<?php
// Fetch [2nd-tbl] Content into MODAL in Listing Section --> for approval satge view


if (isset($_POST['parameter']) && ($_POST['parameter'] == 'stage_modal')) {
	$stgid = $_POST['id'];
	$query = "SELECT * FROM module_approval_matrix  WHERE id = '" . $stgid . "'";
	$fetch = mysqli_query($con, $query);
	$result = mysqli_fetch_object($fetch);
	$getmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$result->main_menu_id'");
	$ftchmod = mysqli_fetch_object($getmod);
	$mainmenu = $ftchmod->menu_nme;

	$getsubsubmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$result->parent_menu_id'");
	$ftchsubmod = mysqli_fetch_object($getsubsubmod);
	$submodule = $ftchsubmod->menu_nme;

	$getsubsubmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$result->menu_id'");
	$ftchsubmod = mysqli_fetch_object($getsubsubmod);
	$menu = $ftchsubmod->menu_nme;

	$approval_stage = mysqli_query($con, "SELECT `financial_status`,`cash_range_req` FROM module_approval_matrix WHERE id = '" . $stgid . "'");
	$getapprovalstage = mysqli_fetch_object($approval_stage);
	$approval_stage_qry = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $stgid . "' ORDER BY stage_no ASC");
	if ($approval_stage_qry->num_rows > 0) {
		$output = '';
		$output .= '<div class="panel panel-info"><div class="panel-heading"><h5>Stages Of :- ' . $mainmenu . '->' . $submodule . '->' . $menu . ' </h5></div><div class="panel-body">
	 </div><table class="table table-hover table-bordered" id="appstage" style="margin-bottom: 0px;" width="100%"><thead><tr><th>Sl.No.</th><th>Stage Number</th><th>Stage Name</th><th>Position</th><th>Approver</th><th>Status</th><th>Type</th></tr></thead><tbody></div></div>';
		if (($getapprovalstage->financial_status == '1') && ($getapprovalstage->cash_range_req == '1')) {
			$sl = 0;
			$approval_stage_qry = mysqli_query($con, "SELECT DISTINCT min_amt , max_amt  FROM module_approval_matrix_details WHERE parent_id = '" . $stgid . "' ");
			while ($getapproval = mysqli_fetch_object($approval_stage_qry)) {
				$sl++;
				$output .= '<tr style="background-color:#f1e4e8;"><th colspan="2">Min Amount</th><th colspan="2">' . $getapproval->min_amt . '</th><th>Max Amount</th><th colspan="3">' . $getapproval->max_amt . '</th></tr>';
				$i = 0;
				$appr_stages = mysqli_query($con, "SELECT *  FROM module_approval_matrix_details WHERE parent_id = '" . $stgid . "' AND min_amt = '" . $getapproval->min_amt . "' AND max_amt = '" . $getapproval->max_amt . "' ");
				$stagecount = mysqli_num_rows($appr_stages);
				while ($getstages = mysqli_fetch_array($appr_stages)) {
					//print_r($getstages);
					$i++;

					$stg_name = $getstages['stage'];
					$emp_type = $getstages['emp_type'];
					$emparray = array();
					if ($emp_type == 'IN') {
						$approval_emp_qry = mysqli_query($con, "SELECT * FROM module_approval_employee_details WHERE parent_id = '" . $getstages['id'] . "'");
						while ($getappremp = mysqli_fetch_array($approval_emp_qry)) {
							$empappid = $getappremp['emp_id'];
							$empdtlsqry = mysqli_query($con, "SELECT * FROM mstr_emp WHERE id = '" . $empappid . "'");
							$fetchempdtls = mysqli_fetch_object($empdtlsqry);
							$emparray[] = $fetchempdtls->fullname;
						}
						$approver = implode(", ", $emparray);
					} else if ($emp_type == 'JP' || $emp_type == 'CP') {

						$approval_emp_qry = mysqli_query($con, "SELECT * FROM module_approval_matrix_jp_details WHERE parent_id = '" . $getstages['id'] . "'");

						$abbr_array = [];
						$name_array = [];

						while ($getappremp = mysqli_fetch_array($approval_emp_qry)) {
							$abbr_type = $getappremp['abbr_type'];
							$emp_id = $getappremp['emp_id'];

							// Convert abbr_type to full name
							switch ($abbr_type) {
								case 'DH':
									$emply_type = "Department Head";
									break;
								case 'VH':
									$emply_type = "Vertical Head";
									break;
								case 'BH':
									$emply_type = "Business Unit Head";
									break;
								case 'RA':
									$emply_type = "Reporting Authority";
									break;
								case 'PM':
									$emply_type = "Project Manager";
									break;
								case 'PI':
									$emply_type = "Project Incharge";
									break;
								case 'ZH':
									$emply_type = "Zonal Head";
									break;
								case 'SM':
									$emply_type = "Segment Manager";
									break;
								case 'FM':
									$emply_type = "Factory Manager";
									break;
								case 'LM':
									$emply_type = "Location Manager";
									break;
							case 'OM':
									$emply_type = "Organisation Manager";
									break;
								case 'JP':
									$emply_type = "Joint Parallel";
									break;
								case 'SP':
									$emply_type = "Sequence Parallel";
									break;
								case 'CP':
									$emply_type = "Common Parallel";
									break;
								default:
									$emply_type = "Unknown Type";
									break;
							}

							// Skip 'IN' and any other you don't want to display
							if ($abbr_type != 'IN') {
								$abbr_array[] = $emply_type;
							}

							$empdtlsqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '$emp_id' AND id != '0'");
							$fetchempdtls = mysqli_fetch_object($empdtlsqry);

							if ($fetchempdtls) {
								$name_array[] = $fetchempdtls->fullname;
							}
						}

						$approver = implode(", ", array_merge($abbr_array, $name_array));
					} else if ($emp_type == 'SP') {
                        $approver = getSequenceParallelApprovers(
                            $con,
                            $getstages['id']
                        );
                    } else {
                        $approver = '----';
                    }
					$remarks = $getstages['remarks'];
					$tat = $getstages['tat'];
					if ($getstages['is_parallel'] == 1) {
						$parallel = 'Parallel';
					} else if($getstages['is_parallel'] == 2) {
						$parallel = 'Joint Parallel';
					} else if($getstages['is_parallel'] == 3) {
						$parallel = 'Sequence Parallel';
					} else if($getstages['is_parallel'] == 4) {
						$parallel = 'Common Parallel';
					}else{
						$parallel = 'Non Parallel';
					}

					if ($getstages['stage_no'] == 0) {
						$stagenumber = 'Final Stage';
					}
					if ($getstages['stage_no'] == 1) {
						$stagenumber = '1st Stage';
					}
					if ($getstages['stage_no'] == 2) {
						$stagenumber = '2nd Stage';
					}
					if ($getstages['stage_no'] == 3) {
						$stagenumber = '3rd Stage';
					}
					if ($getstages['stage_no'] == 4) {
						$stagenumber = '4th Stage';
					}
					if ($getstages['stage_no'] == 5) {
						$stagenumber = '5th Stage';
					}
					if ($getstages['stage_no'] == 6) {
						$stagenumber = '6th Stage';
					}
					if ($getstages['stage_no'] == 7) {
						$stagenumber = '7th Stage';
					}
					if ($getstages['stage_no'] == 8) {
						$stagenumber = '8th Stage';
					}
					if ($getstages['stage_no'] == 9) {
						$stagenumber = '9th Stage';
					}
					if ($getstages['stage_no'] == 10) {
						$stagenumber = '10th Stage';
					}




					$output .= '<tr><td>' . $i . '</td><td>' . $stagenumber . '</td><td>' . $stg_name . '</td><td>' . $emp_type . '</td><td>' . $approver . '</td><td>' . $remarks . '</td><td>' . $parallel . '</tr>';
				}
			}
		} else {
			$approval_stage_qry = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $stgid . "' ORDER BY stage_no ASC");
			$n = 1;
			while ($getapproval = mysqli_fetch_array($approval_stage_qry)) {
				if (($getapprovalstage->financial_status == '1') && ($getapprovalstage->cash_range_req == '1')) {
					$min_amt = $getapproval['min_amt'];
					$max_amt = $getapproval['max_amt'];
				} else {
					$min_amt = 'Not Avaialble';
					$max_amt = 'Not Avaialble';
				}
				$stg_name = $getapproval['stage'];
				$emp_type = $getapproval['emp_type'];
				$emparray = array();
				if ($emp_type == 'IN') {
					$approval_emp_qry = mysqli_query($con, "SELECT * FROM module_approval_employee_details WHERE parent_id = '" . $getapproval['id'] . "'");
					while ($getappremp = mysqli_fetch_array($approval_emp_qry)) {
						$empappid = $getappremp['emp_id'];
						$empdtlsqry = mysqli_query($con, "SELECT * FROM mstr_emp WHERE id = '" . $empappid . "'");
						$fetchempdtls = mysqli_fetch_object($empdtlsqry);
						$emparray[] = $fetchempdtls->fullname;
					}
					$approver = implode(", ", $emparray);
				} else if ($emp_type == 'JP' || $emp_type == 'CP') {

					$approval_emp_qry = mysqli_query($con, "SELECT * FROM module_approval_matrix_jp_details WHERE parent_id = '" . $getapproval['id'] . "'");

					$abbr_array = [];
					$name_array = [];

					while ($getappremp = mysqli_fetch_array($approval_emp_qry)) {
						$abbr_type = $getappremp['abbr_type'];
						$emp_id = $getappremp['emp_id'];

						// Convert abbr_type to full name
						switch ($abbr_type) {
							case 'DH':
								$emply_type = "Department Head";
								break;
							case 'VH':
								$emply_type = "Vertical Head";
								break;
							case 'BH':
								$emply_type = "Business Unit Head";
								break;
							case 'RA':
								$emply_type = "Reporting Authority";
								break;
							case 'PM':
								$emply_type = "Project Manager";
								break;
							case 'PI':
								$emply_type = "Project Incharge";
								break;
							case 'ZH':
								$emply_type = "Zonal Head";
								break;
							case 'SM':
								$emply_type = "Segment Manager";
								break;
							case 'FM':
								$emply_type = "Factory Manager";
								break;
							case 'LM':
								$emply_type = "Location Manager";
								break;
							case 'OM':
								$emply_type = "Organisation Manager";
								break;
							case 'JP':
								$emply_type = "Joint Parallel";
								break;
							case 'SP':
								$emply_type = "Sequence Parallel";
								break;
							case 'CP':
								$emply_type = "Common Parallel";
								break;
							default:
								$emply_type = "Unknown Type";
								break;
						}

						// Skip 'IN' and any other you don't want to display
						if ($abbr_type != 'IN') {
							$abbr_array[] = $emply_type;
						}

						$empdtlsqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '$emp_id' AND id != '0'");
						$fetchempdtls = mysqli_fetch_object($empdtlsqry);

						if ($fetchempdtls) {
							$name_array[] = $fetchempdtls->fullname;
						}
					}

					$approver = implode(", ", array_merge($abbr_array, $name_array));
				} else if ($emp_type == 'SP') {

                    $approver = getSequenceParallelApprovers(
                        $con,
                        $getapproval['id']
                    );
                } else {
                    $approver = '----';
                }
				$remarks = $getapproval['remarks'];
				$tat = $getapproval['tat'];
				if ($getapproval['is_parallel'] == 1) {
					$parallel = 'Parallel';
				} else if($getapproval['is_parallel'] == 2) {
					$parallel = 'Joint Parallel';
				} else if($getapproval['is_parallel'] == 3) {
					$parallel = 'Sequence Parallel';
				} else if($getapproval['is_parallel'] == 4) {
					$parallel = 'Common Parallel';
				}else{
					$parallel = 'Non Parallel';
				}

				if ($getapproval['stage_no'] == 0) {
					$stagenumber = 'Final Stage';
				}
				if ($getapproval['stage_no'] == 1) {
					$stagenumber = '1st Stage';
				}
				if ($getapproval['stage_no'] == 2) {
					$stagenumber = '2nd Stage';
				}
				if ($getapproval['stage_no'] == 3) {
					$stagenumber = '3rd Stage';
				}
				if ($getapproval['stage_no'] == 4) {
					$stagenumber = '4th Stage';
				}
				if ($getapproval['stage_no'] == 5) {
					$stagenumber = '5th Stage';
				}
				if ($getapproval['stage_no'] == 6) {
					$stagenumber = '6th Stage';
				}
				if ($getapproval['stage_no'] == 7) {
					$stagenumber = '7th Stage';
				}
				if ($getapproval['stage_no'] == 8) {
					$stagenumber = '8th Stage';
				}
				if ($getapproval['stage_no'] == 9) {
					$stagenumber = '9th Stage';
				}
				if ($getapproval['stage_no'] == 10) {
					$stagenumber = '10th Stage';
				}

				$output .= '<tr><td>' . $n . '</td><td>' . $stagenumber . '</td><td>' . $stg_name . '</td><td>' . $emp_type . '</td><td>' . $approver . '</td><td>' . $remarks . '</td><td>' . $parallel . '</tr>';
				$n++;
			}
		}
	}
	echo $output;
}


function getSequenceParallelApprovers($con, $parentId)
{
    $groups = [];

    $query = mysqli_query(
        $con,
        "SELECT group_id, abbr_type, emp_id
         FROM module_approval_matrix_sp_details
         WHERE parent_id = '" . (int)$parentId . "'
         ORDER BY group_id, id"
    );

    while ($row = mysqli_fetch_assoc($query)) {
        $groupId = $row['group_id'] ?: 'Ungrouped';

        $abbrNames = [
            'DH' => 'Department Head',
            'VH' => 'Vertical Head',
            'BH' => 'Business Unit Head',
            'RA' => 'Reporting Authority',
            'PM' => 'Project Manager',
            'PI' => 'Project Incharge',
            'ZH' => 'Zonal Head',
            'SM' => 'Segment Manager',
            'FM' => 'Factory Manager',
            'LM' => 'Location Manager',
            'OM' => 'Organisation Manager'
        ];

        if (!isset($groups[$groupId])) {
            $groups[$groupId] = [];
        }

        if ($row['abbr_type'] !== 'IN' && isset($abbrNames[$row['abbr_type']])) {
            $groups[$groupId][] = $abbrNames[$row['abbr_type']];
        }

        if (!empty($row['emp_id'])) {
            $employeeQuery = mysqli_query(
                $con,
                "SELECT fullname FROM mstr_emp
                 WHERE id = '" . (int)$row['emp_id'] . "'"
            );

            $employee = mysqli_fetch_object($employeeQuery);

            if ($employee) {
                $groups[$groupId][] = $employee->fullname;
            }
        }
    }

    $result = [];

    foreach ($groups as $groupId => $approvers) {
        $result[] = '<b>Group ' . htmlspecialchars($groupId) . ':</b> '
            . htmlspecialchars(implode(', ', array_unique($approvers)));
    }

    return implode('<br>', $result);
}
?>
