<?php
$file = __DIR__ . '/../basic/finance/payment/operator_payment/clsOperatorPayment.php';
$content = file_get_contents($file);

$target = "// 11-10-2026 end by sailesh";
$pos = strpos($content, $target);
if ($pos === false) {
    die("Target not found in clsOperatorPayment.php\n");
}

$newMethod = <<<'EOD'
// 11-10-2026 end by sailesh

	public function fetchOperatorCostDetails($optrid='', $projid='', $subprojid='', $stateid='', $distid='', $blockid='', $gpid='', $from_date=null, $to_date=null, $optr_master_id=''){
		try{
			if($optrid != '' || $optr_master_id != ''){
				if($optr_master_id != ''){
					$optrCond = "(operatorid='$optrid' OR operatorid='$optr_master_id')";
				}else{
					$optrCond = "(operatorid='$optrid' OR operatorid IN (SELECT id FROM `prj_optr_master` WHERE operatorid='$optrid'))";
				}

				$locCond = "";
				if($stateid != '') $locCond .= " AND stateid='$stateid'";
				if($distid != '')  $locCond .= " AND distid='$distid'";
				if($blockid != '') $locCond .= " AND blockid='$blockid'";
				if($gpid != '')    $locCond .= " AND gpid='$gpid'";

				$indSql = "SELECT optrrate, fromdate, todate FROM `fin_individual_operator_rate` 
				           WHERE $optrCond AND projectid='$projid' AND subprojectid='$subprojid' $locCond 
				           AND aprvstatus='1' AND is_renew='1' 
				           ORDER BY id DESC LIMIT 1";
				$indResult = $this->conn->query($indSql);

				if($indResult && $indResult->num_rows > 0){
					$indData = mysqli_fetch_object($indResult);
					if($from_date !== null || $to_date !== null){
						if($from_date != '' && $to_date != '' && $indData->fromdate != '' && $indData->todate != ''){
							$reqFromTs = strtotime($from_date);
							$reqToTs   = strtotime($to_date);
							$indFromTs = parseRateBoundaryTimestamp($indData->fromdate, false);
							$indToTs   = parseRateBoundaryTimestamp($indData->todate, true);
							if($reqFromTs !== false && $reqToTs !== false && $indFromTs !== false && $indToTs !== false && $reqFromTs <= $reqToTs && $reqFromTs >= $indFromTs && $reqToTs <= $indToTs){
								$rate = ($indData->optrrate != "" && $indData->optrrate != null && $indData->optrrate > 0) ? (float)$indData->optrrate : 0.00;
								return ['rate' => $rate, 'source' => 'Individual Operator Rate'];
							}
						}
					}else{
						$rate = ($indData->optrrate != "" && $indData->optrrate != null && $indData->optrrate > 0) ? (float)$indData->optrrate : 0.00;
						return ['rate' => $rate, 'source' => 'Individual Operator Rate'];
					}
				}
			}

			$sql1 = "SELECT optrrate FROM `prj_optr_rate` 
			WHERE projectid='$projid' AND subprojectid='$subprojid' AND aprvstatus='2'";

			$result1 = $this->conn->query($sql1);

			if($result1 && $result1->num_rows > 0){
				$optrdata = mysqli_fetch_object($result1);
				$optrrate = $optrdata->optrrate;
				$rate = ($optrrate!="" && $optrrate!=null && $optrrate > 0) ? (float)$optrrate : 0.00;
				return ['rate' => $rate, 'source' => 'Project / Subproject Rate'];
			}else{
				$sql2 = "SELECT optrrate FROM `prj_optr_rate` 
				WHERE projectid='$projid' AND subprojectid='$subprojid' AND status='1' LIMIT 1";
				$result2 = $this->conn->query($sql2);
				if($result2 && $result2->num_rows > 0){
					$optrdata2 = mysqli_fetch_object($result2);
					$optrrate2 = $optrdata2->optrrate;
					$rate2 = ($optrrate2!="" && $optrrate2!=null && $optrrate2 > 0) ? (float)$optrrate2 : 0.00;
					return ['rate' => $rate2, 'source' => 'Project / Subproject Rate'];
				}
				return ['rate' => 0.00, 'source' => 'Project / Subproject Rate'];
			}
		}catch(Exception $ex){
			return ['rate' => 0.00, 'source' => 'Error: ' . $ex->getMessage()];
		}
	}
EOD;

$content = substr_replace($content, $newMethod, $pos, strlen($target));
file_put_contents($file, $content);
echo "clsOperatorPayment.php updated successfully\n";
