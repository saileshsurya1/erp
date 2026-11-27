<?php
  $filename = "invoice_report.csv";
  header("Content-Description: File Transfer");
  header("Content-Disposition: attachment; filename=".$filename);
  header("Content-Type: application/csv");
  require_once('../../auth.php');
  require_once('../../config.php');
  include_once('../../approvalmatrixfunction.php');

  function amountCalcultion($con, $unique_id, $invNo){
      $total_amount = 0;
      $qrt12 = mysqli_query($con,"SELECT y.`dispatched_qty` as dsq, y.`modl_id` as matId, y.`po_no` FROM `prj_dispatch_initial_po_material` y, `prj_dispatch` a WHERE a.`status`='1' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id` AND  a.`unique_id` = '$unique_id' AND y.`ref_inv_no` = '$invNo'");
      while($ftc12 = mysqli_fetch_object($qrt12)){
          $ftch_mat = mysqli_query($con,"SELECT y.* FROM `prj_quotation_material` y, `prj_po_order` z WHERE y.`unique_id` = z.`unique_id` AND y.`matid` = '$ftc12->matId' AND z.`po_no` = '$ftc12->po_no' AND y.`status`='1'");
          $fetchmat = mysqli_fetch_object($ftch_mat);
          $amount = $ftc12->dsq*$fetchmat->rate;
          $gst_amount = ($ftc12->dsq*$fetchmat->rate*$fetchmat->gst_rate)/100;
          $total_amount = $total_amount + ($amount+$gst_amount);
      }
     return 'Rs. ' .round($total_amount);
  }

        $file = fopen($filename, "w");

        $lineData = array("Sl No","Invoice Date","Invoice Name","PO No","Organisation","Godown Name","Supplier Name","Amount");
        fputcsv($file, $lineData);

        if(isset($_GET['query'])){
            $query = $_GET['query'];
            $newfrmDate = $_GET['fromDate'];
            $newtoDate = $_GET['toDate'];
            $inv_no = $_GET['inv_no'];
            $searchorg = $_GET['searchorg'];
            $searchgodown = $_GET['searchgodown'];
            $searchsupplier = $_GET['searchsupplier'];
            $po_no = $_GET['po_no'];

            if ($newfrmDate !== 'null' && $newtoDate !== 'null') {
                $query .= " AND a.`invc_dte` BETWEEN '$newfrmDate' AND '$newtoDate'";
            } else if ($newfrmDate !== 'null') {
                $query .= " AND a.`invc_dte` LIKE '%$newfrmDate%'";
            } else if ($newtoDate !== 'null') {
                $query .= " AND a.`invc_dte` LIKE '%$newtoDate%'";
            }

            if ($inv_no != '') {
                $query .= " AND a.`inv_no` LIKE '%$inv_no%'";
            }

            if ($searchorg != '') {
                $query .= " AND a.`org_name_id`='$searchorg'";
            }

            if ($searchgodown != '') {
                $query .= " AND x.`godwn_id`='$searchgodown'";
            }

            if ($searchsupplier != '') {
                $query .= " AND x.`suplr_name_id`='$searchsupplier'";
            }

            $grpby = " GROUP BY x.`inv_no`, y.`inventory_name`, z.`supplier_name`, a.`invc_dte`, c.`organisation`, a.`unique_id`";
            $query .= $grpby;

            if ($po_no != '') {
                $query .= " HAVING `po_numbers` LIKE '%$po_no%'";
            }
            $sortby = " ORDER BY a.`invc_dte` DESC ";
            $query .= $sortby;

            $result = mysqli_query($con,$query);
        } else {
            $result = mysqli_query($con, "SELECT po.`id` AS pid,x.`inv_no`, y.`inventory_name`, z.`supplier_name`, a.`invc_dte`, c.`organisation`, a.`unique_id` AS unqId, GROUP_CONCAT(DISTINCT po.`po_no` SEPARATOR ',') AS po_numbers FROM prj_mrn x LEFT JOIN prj_supplier z ON x.`suplr_name_id` = z.`id` LEFT JOIN prj_inventory y ON x.`godwn_id` = y.`id` LEFT JOIN prj_dispatch a ON a.`inv_no` = x.`inv_no` AND a.`suplr_name_id` = x.`suplr_name_id` AND a.`ordr_dte` = x.`ordr_dt` LEFT JOIN prj_organisation c ON a.`org_name_id` = c.`id` LEFT JOIN (SELECT DISTINCT(`po_no`), `ref_inv_no`, `unique_id` FROM  `prj_dispatch_initial_po_material` WHERE `dispatched_qty` > 0) po_mat ON po_mat.`ref_inv_no` = x.`inv_no` AND po_mat.`unique_id` = a.`unique_id` LEFT JOIN `prj_po_order` po ON po.`po_no` = po_mat.`po_no` AND po.`status` = '1' WHERE x.`status` = '1' AND a.`status` = '1' GROUP BY x.`inv_no`, y.`inventory_name`, z.`supplier_name`, a.`invc_dte`, c.`organisation`, a.`unique_id` ORDER BY a.`invc_dte` DESC");
        }
        $i=1;
        while ($fetch = mysqli_fetch_object($result))
        {
            $slno = $i;
            $unqId=$fetch->unqId;
            $invc_dte=$fetch->invc_dte;
            $inv_no=$fetch->inv_no;
            $po_strings=$fetch->po_numbers;
            $organisation=$fetch->organisation;
            $inventory_name=$fetch->inventory_name;
            $supplier_name=$fetch->supplier_name;
            $amount=amountCalcultion($con, $unqId, $inv_no);
            $lineData = array($slno, $invc_dte, $inv_no, $po_strings, $organisation, $inventory_name, $supplier_name, $amount);
            fputcsv($file, $lineData);
            $i++;
        }

   fclose($file);
    readfile($filename);
     // deleting file
    unlink($filename);
    exit();

?>