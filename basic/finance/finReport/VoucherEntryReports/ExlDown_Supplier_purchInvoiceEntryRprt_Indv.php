<?php
ob_start();
require_once('../../../config.php');
if (session_id() == "") {
      session_start();
}

function shownamefromidAlt($con, $fieldname, $table, $where)
{
      $qry = "SELECT $fieldname FROM $table WHERE $where LIMIT 1";
      $result = $con->query($qry);
      if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            return $row[$fieldname];
      }
      return '';
}

// --- Collect subtype names ---
$SubtypnmArray = [];
$getSubTypQuery = mysqli_query($con, "SELECT subtypenm FROM `fin_grouping_subtype` WHERE `status`='1'");
while ($row = mysqli_fetch_assoc($getSubTypQuery)) {
      $SubtypnmArray[] = $row['subtypenm'];
}

// Validate type
if (!isset($_GET['type'])) {
      http_response_code(400);
      echo "Missing type parameter";
      exit;
}

$type = (int) $_GET['type'];

if ($type === 0) {
      // Single Supplier
      $suplrId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
      if ($suplrId <= 0) {
            http_response_code(400);
            echo "Missing or invalid supplier ID";
            exit;
      }

      $suplrNameRaw = shownamefromidAlt($con, 'supplier_name', 'prj_supplier', "id='$suplrId'");
      $safeName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $suplrNameRaw);

      // Safe supplier ID for SQL
      $extraConditoino = " AND x.suplr_id = '$suplrId'";
} elseif ($type === 1) {
      // All Suppliers with Date Range
      $fdate = isset($_GET['fdate']) ? $_GET['fdate'] : '';
      $tdate = isset($_GET['tdate']) ? $_GET['tdate'] : '';

      // Validate date format (YYYY-MM-DD)
      if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fdate) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tdate)) {
            http_response_code(400);
            echo "Invalid date format, expected YYYY-MM-DD";
            exit;
      }

      $safeName = 'All_Supplier_Report_' . $fdate . '_to_' . $tdate;

      $extraConditoino = " AND DATE(h.created_at) BETWEEN STR_TO_DATE('" . mysqli_real_escape_string($con, $fdate) . "', '%Y-%m-%d') AND STR_TO_DATE('" . mysqli_real_escape_string($con, $tdate) . "', '%Y-%m-%d')";
} else {
      http_response_code(400);
      echo "Invalid type parameter";
      exit;
}

// Generate unique filename
$baseFilename = $safeName;
$outFilename = $baseFilename . '.csv';


$tmpDir = sys_get_temp_dir();
$tmpPath = $tmpDir . DIRECTORY_SEPARATOR . $outFilename;
$file = fopen($tmpPath, 'w');
if ($file === false) {
      http_response_code(500);
      echo "Unable to create temporary file for export.";
      exit;
}
fwrite($file, "\xEF\xBB\xBF");



$headers = ['Voucher Date', 'Voucher Type Name', 'Reference No.', 'Receipt Note No.', 'Receipt Note Date', 'Voucher Number', 'Buyer/Supplier - Country', 'Buyer/Supplier - State', 'Buyer/Supplier - GSTIN/UIN', 'Consignee - Mailing Name', 'Consignee - State', 'Consignee - Country', 'Consignee - GSTIN/UIN', 'Buyer/Supplier - Place of Supply', 'Ledger Name', 'Ledger Amount', 'Ledger Amount Dr/Cr', 'Item Allocations - Godown Name', 'Item Name', 'Billed Quantity', 'Item Rate', 'Item Rate per', 'Item Amount', 'Change Mode', 'Cost Centre/Classes', 'Voucher Narration'];
fputcsv($file, $headers);

// Main invoices

$mainSql = "SELECT  x.id AS InvoiceId, x.org_id, z.organisation, x.mrnid, x.challan_no, x.suplr_id, y.supplier_name, y.sup_tin_no, y.supplier_address, y.bilstate,y.bilcntry, x.po_no, x.challan_dt, x.is_tcs, x.subtypes, q.subtypenm, x.tcsprcnt, x.tcstot, t.billed_val, t.billed_gst, t.billed_tcs, t.billed_tot, h.id AS HistoryId, h.message AS finlApproveRemarks, h.created_at AS finlApprovedDate,  h.act_status
FROM fin_inv_proc_supplier x
INNER JOIN fin_inv_proc_supplier_tcs t  ON x.id = t.sup_id
LEFT JOIN prj_supplier y  ON x.suplr_id = y.id
LEFT JOIN prj_organisation z ON x.org_id = z.id
LEFT JOIN fin_grouping_subtype q ON x.subtypes = q.id
LEFT JOIN ( SELECT fh.* FROM fin_inv_proc_supplier_history fh INNER JOIN ( SELECT fin_inv_sup_id, MAX(id) AS max_id FROM fin_inv_proc_supplier_history WHERE act_status = 1 GROUP BY fin_inv_sup_id ) latest ON fh.id = latest.max_id ) h ON h.fin_inv_sup_id = x.id
WHERE x.apv_status = '1' $extraConditoino ORDER BY x.created_on ASC ";

$mainInvQuery = mysqli_query($con, $mainSql);
if (!$mainInvQuery) {
      fputcsv($file, ["ERROR", "SQL error: " . mysqli_error($con)]);
      fclose($file);
      header('Content-Type: text/csv; charset=utf-8');
      header('Content-Disposition: attachment; filename="' . $outFilename . '"');
      readfile($tmpPath);
      unlink($tmpPath);
      exit;
}
if (mysqli_num_rows($mainInvQuery) > 0) {
      $slNo = 1;
      while ($rowQuery1 = mysqli_fetch_object($mainInvQuery)) {
            $InvoiceId        = $rowQuery1->InvoiceId;
            $supplier_name    = $rowQuery1->supplier_name ?? '';
            $sup_tin_no       = $rowQuery1->sup_tin_no ?? '';
            $supplier_address = $rowQuery1->supplier_address ?? '';
            $billState        = shownamefromidAlt($con, 'sname', 'prj_state', "id='" . ($rowQuery1->bilstate ?? 0) . "'");
            $supplierCountry  = $rowQuery1->bilcntry ?? 'Not Available';
            $organisation     = $rowQuery1->organisation ?? '';
            $is_tcs     = $rowQuery1->is_tcs;
            // $po_no            = $rowQuery1->po_no ?? '';
            // $po_date        = shownamefromidAlt($con, 'created_on', 'prj_po_order', "po_no='" . $po_no . "'");

            $finlApproveRemarks     = $rowQuery1->finlApproveRemarks ?? '';
            $po_no = $rowQuery1->po_no ?? '';

            $po_numbers = [];
            $po_dates   = [];

            $po_array = explode(',', $po_no);
            $forOrgDtlsFind = $po_array[0] ?? '';

            $org_gst = '';
            $org_state = '';
            $gstt = mysqli_query($con, "SELECT s.sname as org_state, y.gst_no as org_gst, x.supl_address FROM prj_po_order x, pur_address y , prj_state s WHERE x.bill_addrss_id = y.id AND y.sid = s.id AND x.po_no = '$forOrgDtlsFind'") or die(mysqli_error($con));
            while ($fe = mysqli_fetch_object($gstt)) {
                  $org_gst    = $fe->org_gst;
                  $org_state  = $fe->org_state;
                  $supl_address  = $fe->supl_address;
            }
            $supl_gsts = substr($sup_tin_no, 0, 2);
            $org_gsts = substr($org_gst, 0, 2);
            if ($org_gsts != $supl_gsts) {
                  $PurType = 'Interstate  Purchase @ ';
                  $PurType2 = 'IGST ';
            } else {
                  $PurType = 'Intrastate Purchase @ ';
                  $PurType2 = 'CGST & SGST ';
            }



            if (!empty($po_no)) {
                  foreach ($po_array as $po) {
                        $po = trim($po);
                        if ($po === '') continue;
                        $po_numbers[] = $po;
                        $po_date_val = shownamefromidAlt($con, 'created_on', 'prj_po_order', "po_no='" . mysqli_real_escape_string($con, $po) . "'");
                        if (!empty($po_date_val)) {
                              $po_dates[] = $po_date_val;
                        }
                  }
            }
            $po_no   = implode(", ", $po_numbers);
            $po_date = implode(", ", $po_dates);


            $mrnid            = $rowQuery1->mrnid ?? '';

            $mrn_dte = $spname = $inventory_name = '';
            if (!empty($mrnid)) {
                  $subquery1 = mysqli_query($con, "SELECT mrnTbl.sp_id, mrnTbl.mrn_dte, mrnTbl.mrn_no, inv.inventory_name, spj.spname FROM prj_mrn mrnTbl LEFT JOIN prj_inventory inv ON (mrnTbl.godwn_id = inv.id) LEFT JOIN prj_subproject spj ON (mrnTbl.sp_id = spj.id) WHERE mrnTbl.id = '$mrnid' LIMIT 1");
                  if ($subquery1 && mysqli_num_rows($subquery1) > 0) {
                        $subqueryRow1 = mysqli_fetch_object($subquery1);
                        $mrn_dte = $subqueryRow1->mrn_dte ?? '';
                        $spname = $subqueryRow1->spname ?? '';
                        $mrn_no = $subqueryRow1->mrn_no ?? '';
                        $inventory_name = $subqueryRow1->inventory_name ?? '';
                  }
            }

            $challan_no = $rowQuery1->challan_no ?? '';
            $challan_dt = $rowQuery1->challan_dt ?? '';
            $postingDt  = $rowQuery1->challan_dt ?? '';
            $subtypenm  = $rowQuery1->subtypenm ?? '';
            $tcsprcnt   = $rowQuery1->tcsprcnt ?? 0;

            // narration


            $createNarration = '';
            $sqlforCrNr = mysqli_query($con,  "SELECT message  FROM fin_inv_proc_supplier_history  WHERE fin_inv_sup_id = '$InvoiceId' AND act_status ='0'  ORDER BY id ASC LIMIT 1");

            if ($sqlforCrNr && mysqli_num_rows($sqlforCrNr) > 0) {
                  $createNarration = mysqli_fetch_object($sqlforCrNr)->message ?? '';
            }

            if ($createNarration === '') {
                  $fallbackQuery = mysqli_query($con, "SELECT descp_for_commercial  FROM fin_inv_proc_supplier  WHERE id = '$InvoiceId' LIMIT 1");
                  if ($fallbackQuery && mysqli_num_rows($fallbackQuery) > 0) {
                        $createNarration = mysqli_fetch_object($fallbackQuery)->descp_for_commercial ?? '';
                  }
            }

            // totals from invoice
            $billed_val = $rowQuery1->billed_val ?? 0;
            $billed_gst = $rowQuery1->billed_gst ?? 0;
            $billed_tcs = $rowQuery1->billed_tcs ?? 0;
            $billed_tot = $rowQuery1->billed_tot ?? 0;

            $sumCgst = $sumSgst = $sumIgst = $sumGross = 0;
            $firstRow = true;


            $detailsQuery = mysqli_query($con, "SELECT matrialId, descp, type, hsn, uom, qty_billed, rate, total,   igst, igstamnt, cgst, cgstamnt, sgst, sgstamnt, gstamnt, totl   FROM fin_inv_proc_meterial   WHERE inv_supplier_id = '$InvoiceId'   ORDER BY id ASC");

            if ($detailsQuery) {
                  $gstGroups = [];

                  while ($rowQuery2 = mysqli_fetch_object($detailsQuery)) {
                        $isIGST = ($org_gsts != $supl_gsts);

                        $matrialId = $rowQuery2->matrialId;
                        $matrialName = $rowQuery2->descp;
                        $gstPercent = (float)($rowQuery2->igst ?: ($rowQuery2->cgst + $rowQuery2->sgst));

                        // -------- Handle Extra Added Items -------- //
                        if (in_array($matrialName, $SubtypnmArray)) {
                              if ($matrialId == '' || $matrialId == 0) {
                                    $gstGroups[$gstPercent]['extraAddedItems'][] = [
                                          'type'  => ($rowQuery2->type == 1 ? 'DR' : 'CR'),
                                          'desc'  => $rowQuery2->descp,
                                          'qty'   => $rowQuery2->qty_billed,
                                          'rate'  => $rowQuery2->rate,
                                          'rate2' => $rowQuery2->rate,
                                          'total' => $rowQuery2->total,
                                    ];
                              }

                              $sign = ($rowQuery2->type == 1) ? 1 : -1;

                              $gstGroups[$gstPercent]['gstTotal']  = ($gstGroups[$gstPercent]['gstTotal'] ?? 0) + ($sign * $rowQuery2->gstamnt);
                              $gstGroups[$gstPercent]['igstTotal'] = ($gstGroups[$gstPercent]['igstTotal'] ?? 0) + ($sign * $rowQuery2->igstamnt);
                              $gstGroups[$gstPercent]['cgstTotal'] = ($gstGroups[$gstPercent]['cgstTotal'] ?? 0) + ($sign * $rowQuery2->cgstamnt);
                              $gstGroups[$gstPercent]['sgstTotal'] = ($gstGroups[$gstPercent]['sgstTotal'] ?? 0) + ($sign * $rowQuery2->sgstamnt);

                              // store gst percents also for later label use
                              $gstGroups[$gstPercent]['cgstPercent'] = $rowQuery2->cgst;
                              $gstGroups[$gstPercent]['sgstPercent'] = $rowQuery2->sgst;
                              $gstGroups[$gstPercent]['igstPercent'] = $rowQuery2->igst;
                        }
                        // -------- Regular Items -------- //
                        else {
                              $gstGroups[$gstPercent]['items'][] = [
                                    'type'  => 'DR',
                                    'desc'  => $rowQuery2->descp,
                                    'qty'   => $rowQuery2->qty_billed,
                                    'rate'  => $rowQuery2->rate,
                                    'rate2' => $rowQuery2->rate,
                                    'total' => $rowQuery2->total
                              ];

                              $gstGroups[$gstPercent]['rowTotal']  = ($gstGroups[$gstPercent]['rowTotal'] ?? 0) + $rowQuery2->total;
                              $gstGroups[$gstPercent]['gstTotal']  = ($gstGroups[$gstPercent]['gstTotal'] ?? 0) + $rowQuery2->gstamnt;
                              $gstGroups[$gstPercent]['igstTotal'] = ($gstGroups[$gstPercent]['igstTotal'] ?? 0) + $rowQuery2->igstamnt;
                              $gstGroups[$gstPercent]['cgstTotal'] = ($gstGroups[$gstPercent]['cgstTotal'] ?? 0) + $rowQuery2->cgstamnt;
                              $gstGroups[$gstPercent]['sgstTotal'] = ($gstGroups[$gstPercent]['sgstTotal'] ?? 0) + $rowQuery2->sgstamnt;

                              $gstGroups[$gstPercent]['cgstPercent'] = $rowQuery2->cgst;
                              $gstGroups[$gstPercent]['sgstPercent'] = $rowQuery2->sgst;
                              $gstGroups[$gstPercent]['igstPercent'] = $rowQuery2->igst;
                        }
                  }

                  // ---------- Header Row ---------- //
                  fputcsv($file, [$challan_dt, 'Purchase', $challan_no, $mrn_no, $mrn_dte, $challan_no, $supplierCountry, $billState, $sup_tin_no, $organisation, $org_state, 'India', $org_gst, $supl_address, $supplier_name, $billed_tot, 'CR', '', '', '', '', '', '', 'Item Invoice', $spname, $createNarration]);

                  // ---------- Item Rows ---------- //
                  foreach ($gstGroups as $gstPercent => $grp) {

                        // ✅ Calculate display GST percentage for printing
                        if ($isIGST) {
                              $displayGST = rtrim(rtrim((string)$grp['igstPercent'], '0'), '.');
                              if ($displayGST == '') $displayGST = 0;
                        } else {
                              $displayGST = $grp['cgstPercent'] + $grp['sgstPercent']; // combine for state GST
                              $displayGST = rtrim(rtrim((string)$displayGST, '0'), '.');

                              if ($displayGST == '') $displayGST = 0;
                        }

                        if (!empty($grp['items'])) {
                              $first = true;
                              foreach ($grp['items'] as $item) {
                                    if ($first) {
                                          fputcsv($file, ['', '', '', '', '', '', '', '', '', '', '', '', '', '', $PurType . $displayGST . '%', $grp['rowTotal'], $item['type'], $inventory_name, $item['desc'], $item['qty'], $item['rate'], $item['rate2'], $item['total'], '', '', '']);
                                          $first = false;
                                    } else {
                                          fputcsv($file, ['', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', $inventory_name, $item['desc'], $item['qty'], $item['rate'], $item['rate2'], $item['total'], '', '', '']);
                                    }
                              }
                        }
                  }

                  // ---------- Extra Added Items ---------- //
                  foreach ($gstGroups as $gstPercent => $grp) {
                        if (!empty($grp['extraAddedItems'])) {
                              foreach ($grp['extraAddedItems'] as $item) {
                                    fputcsv($file, ['', '', '', '', '', '', '', '', '', '', '', '', '', '', $item['desc'], $item['total'], $item['type']]);
                              }
                        }
                  }

                  // ---------- GST Summary ---------- //
                  foreach ($gstGroups as $gstPercent => $grp) {
                        if ($isIGST && !empty($grp['igstTotal'])) {
                              $typeTr = ($grp['igstTotal'] < 0) ? 'CR' : 'DR';
                              fputcsv($file, ['', '', '', '', '', '', '', '', '', '', '', '', '', '', 'Input IGST ' . $grp['igstPercent'] . '%', abs($grp['igstTotal']), $typeTr]);
                        }

                        if (!$isIGST) {
                              if (!empty($grp['cgstTotal'])) {
                                    $typeTr = ($grp['cgstTotal'] < 0) ? 'CR' : 'DR';
                                    fputcsv($file, ['', '', '', '', '', '', '', '', '', '', '', '', '', '', 'Input CGST ' . $grp['cgstPercent'] . '%', abs($grp['cgstTotal']), $typeTr]);
                              }

                              if (!empty($grp['sgstTotal'])) {
                                    $typeTr = ($grp['sgstTotal'] < 0) ? 'CR' : 'DR';
                                    fputcsv($file, ['', '', '', '', '', '', '', '', '', '', '', '', '', '', 'Input SGST ' . $grp['sgstPercent'] . '%', abs($grp['sgstTotal']), $typeTr]);
                              }
                        }
                  }
            }



            // Finally, TDS OR TCS
            if ($is_tcs == '1') {
                  fputcsv($file, ['', '', '', '', '', '', '', '', '', '', '', '', '', '', $subtypenm, $billed_tcs, 'DR']);
            }

      }
} else {
      fputcsv($file, ["No records found for the selected criteria."]);
}

fclose($file);
if (ob_get_length()) {
      @ob_end_clean();
}
header('Content-Description: File Transfer');
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $outFilename . '"');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($tmpPath));
readfile($tmpPath);
@unlink($tmpPath);
exit;
