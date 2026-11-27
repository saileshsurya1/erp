<?php
header("Cache-Control: no-cache, must-revalidate");
header('Content-Type: application/vnd.ms-excel');
require_once('../auth.php');
require_once('../config.php');
include_once('../approvalmatrixfunction.php');
include_once('../workflownotif.php');

if(isset($_GET['so_type'])) {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $created_by = $_SESSION['ERP_SESS_ID'];
    $fromDate = $_GET["fromDate"];
    $toDate = $_GET["toDate"];
    $c_name = $_GET["c_name"];
    $o_name = $_GET["o_name"];
    $Processed_by = $_GET["Processed_by"];
    $so_no = $_GET["so_no"];
    $status = $_GET["status"];
    $so_type =$_GET["so_type"];
    $search_input_all=$_GET["search_input_all"];
    $query =$_GET["query"];

    if ($fromDate != '' && $toDate != '') {
        $query .= " AND DATE(x.created_at) BETWEEN '$fromDate' AND '$toDate' ";
    }

    if ($status != '') {
        $query .= " AND  x.`po_status` IN ($status) ";
    }

    if ($Processed_by != '') {
        $query .= " AND x.created_by ='$Processed_by' ";
    }

    if ($c_name != '') {
        $query .= " AND x.customer ='$c_name' ";
    }

    if ($o_name != '') {
        $query .= " AND x.organisation ='$o_name' ";
    }

    if ($so_no != '') {
        $query .= " AND x.ref_id ='$so_no' ";
    }

    if ($search_input_all != '') {
        $possible_formats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD', 'YYYY-MM-DD'];
        $is_date = false;
        foreach ($possible_formats as $format) {
            $date = DateTime::createFromFormat($format, $search_input_all);
            if ($date && $date->format($format) === $search_input_all) {
                $search_input_all1 = $date->format('Y-m-d');  // Correct format
                $query .= " AND DATE(x.created_at) = '" . $search_input_all1 . "'";
                $is_date = true;
                break;
            }
        }
        if (!$is_date) {
            $query .= " AND (c.companynm LIKE '%" . $search_input_all . "%' || x.po_amount LIKE '%" . $search_input_all . "%' || o.organisation LIKE '%" . $search_input_all . "%' || x.id LIKE '%" . $search_input_all . "%' || x.ref_id LIKE '%" . $search_input_all . "%'|| z.`fullname` LIKE '%" . $search_input_all . "%')";
        }
    }

    $short_by =" ORDER BY x.id DESC";
    $query .= $short_by;
    $result = mysqli_query($con, $query); 
    
    $filename = "SO_Material_Details_Excel" . time() . ".xls";
    header("Content-Disposition: attachment; filename=$filename");
?>
    <table border="1">
        <thead class="bg-dark">
            <tr>
                <th class="sn">SN</th>
                <th class="invoicenum px-2">Date</th>
                <th class="invoicenum px-2">SO NO</th>
                <th colspan='11'>Materials</th>
            </tr>
        </thead>
        <tbody>
            <?php
                $i=1;
                $j=1;
                while ($fetch = mysqli_fetch_object($result)) {
            ?>
            <tr style="background-color: #56b9c3;">
                <td><?php echo  $i++; ?></td>
                <td><?php echo date('d-m-Y',strtotime($fetch->po_date));?></td>
                <td><?php echo  $fetch->ref_id; ?></td>
                <th class="invoicenum px-2">SL.NO</th>
                <th class="invoicenum px-2">Material</th>
                <th class="text-center operations px-2">HSN</th>
                <th class="text-center operations px-2">Quantity</th>
                <th class="text-center operations px-2">UOM</th>
                <th class="text-center">Rate</th>
                <th class="text-center">IGST</th>
                <th class="text-center">CGST</th>
                <th class="text-center">SGST</th>
                <th class="text-center">GST Amount</th>
                <th class="text-center">Total Amount</th>
            </tr>
            <?php
                $id = $fetch->id;
                $total_igst = 0;
                $total_cgst = 0;
                $total_sgst = 0;
                $total_gst = 0;
                $total_amt = 0;
                $result2 = mysqli_query($con,"SELECT x.* FROM `crmwtp_po_items` x WHERE  x.`po_id`=".$id." ORDER BY x.`id` ASC ");

                $result3 = mysqli_query($con,"SELECT x.*,z.fullname,c.companynm,c.prmcontnm FROM crmwtp_po_details x,mstr_emp z,fin_customers c WHERE  x.created_by=z.id  AND c.id=x.customer AND x.id=".$id." ORDER BY x.id DESC");
                $row=mysqli_fetch_object($result3);

                $sql_fetch = mysqli_query($con,"SELECT x.*, y.fullname, z.sname,a.typenm,b.subtypenm FROM `fin_customers` x, `mstr_emp` y, `prj_state` z,fin_grouping_type a, fin_grouping_subtype b WHERE x.`created_by`=y.`id` AND x.`supplyplace`=z.`id` AND x.`status`='1' AND x.`group_type`=a.`id` AND x.`group_subtype`=b.`id` AND x.`id`=".$row->customer);
                $fetch1 = mysqli_fetch_object($sql_fetch);
                      
                while($row2=mysqli_fetch_object($result2))
                {
            ?>    
            <tr>
                <td></td>
                <td><?php echo date('d-m-Y',strtotime($fetch->po_date));?></td>
                <td><?php echo  $fetch->ref_id; ?></td>
                <td><?php echo $j++; ?></td>
                <td><?php if($row2->material_type==2){ echo  $row2->material_id;}else{ echo  getMaterialName($con,$row2->material_id);} ?></td>
                <td><?php echo  $row2->hsn; ?></td>
                <td><?php echo  $row2->qty; ?></td>
                <td><?php echo  $row2->uom; ?></td>
                <td><?php echo  $row2->rate; ?></td>
                <td><?php echo  $row2->igst; ?></td>
                <td><?php echo  $row2->cgst; ?></td>
                <td><?php echo  $row2->sgst; ?></td>
                <td><?php echo  $row2->total_gst; ?></td>
                <td><?php echo  $row2->total_amt; ?></td>
            </tr>
            <?php 
                $total_igst+=$row2->igst_amt;
                $total_cgst+=$row2->cgst_amt;
                $total_sgst+=$row2->sgst_amt;
                $total_gst+=$row2->total_gst;
                $total_amt+=$row2->total_amt;
            } ?>
            <tr>
                <td></td>
                <td><?php echo date('d-m-Y',strtotime($fetch->po_date));?></td>
                <td><?php echo  $fetch->ref_id; ?></td>
                <th colspan="9" style="text-align: right;">IGST</th>
                <td><?php echo $total_igst; ?></td>
                <td><?php echo $total_amt; ?></td>
            </tr>
            <tr>
                <td></td>
                <td><?php echo date('d-m-Y',strtotime($fetch->po_date));?></td>
                <td><?php echo  $fetch->ref_id; ?></td>
                <th colspan="9" style="text-align: right;">CGST</th>
                <td><?php echo $total_cgst; ?></td>
                <td><?php echo $total_amt; ?></td>
            </tr>
            <tr>
                <td></td>
                <td><?php echo date('d-m-Y',strtotime($fetch->po_date));?></td>
                <td><?php echo  $fetch->ref_id; ?></td>
                <th colspan="9" style="text-align: right;">SGST</th>
                <td><?php echo $total_sgst; ?></td>
                <td><?php echo $total_amt; ?></td>
            </tr>
            <tr>
                <td></td>
                <td><?php echo date('d-m-Y',strtotime($fetch->po_date));?></td>
                <td><?php echo  $fetch->ref_id; ?></td>
                <th colspan="9" style="text-align: right;">TOTAL</th>
                <td><?php echo $total_gst; ?></td>
                <td style="color: green;"><?php echo $total_amt; ?></td>
            </tr>
            <tr>
                <td></td>
                <td><?php echo date('d-m-Y',strtotime($fetch->po_date));?></td>
                <td><?php echo  $fetch->ref_id; ?></td>
                <th colspan='11'>Shipping Address</th>
            </tr>
            <tr>
                <td></td>
                <td><?php echo date('d-m-Y',strtotime($fetch->po_date));?></td>
                <td><?php echo  $fetch->ref_id; ?></td>
                <th>Customer Name:</th>
                <th>Country:</th>
                <th>Address:</th>
                <th>City:</th>
                <th>State:</th>
                <th>Zip Code:</th>
                <th>Phone:</th>
                <th>Fax:</th>
                <th>Contact Person:</th>
                <th>GSTIN:</th>
                <th>Cell:</th>
            </tr>
            <tr>
                <td></td>
                <td><?php echo date('d-m-Y',strtotime($fetch->po_date));?></td>
                <td><?php echo  $fetch->ref_id; ?></td>
                <td><?php echo $fetch1->companynm; ?></td>
                <td><?php echo $fetch1->bilcntry; ?></td>
                <td><?php echo $fetch1->biladd; ?></td>
                <td><?php echo $fetch1->bilcity; ?></td>
                <td><?php echo getStateName($con,$fetch1->bilstate); ?></td>
                <td><?php echo $fetch1->bilzip; ?></td>
                <td><?php echo $fetch1->bilphone; ?></td>
                <td><?php echo $fetch1->bilfax; ?></td>
                <td><?php echo $fetch1->prmcontnm; ?></td>
                <td><?php echo $fetch1->gstin; ?></td>
                <td><?php echo $fetch1->mobileno; ?></td>
            </tr>
            <tr>
                <td></td>
                <td><?php echo date('d-m-Y',strtotime($fetch->po_date));?></td>
                <td><?php echo  $fetch->ref_id; ?></td>
                <th colspan='11'>Billing Address</th>
            </tr>
            <tr>
                <td></td>
                <td><?php echo date('d-m-Y',strtotime($fetch->po_date));?></td>
                <td><?php echo  $fetch->ref_id; ?></td>
                <th>Customer Name:</th>
                <th>Country:</th>
                <th>Address:</th>
                <th>City:</th>
                <th>State:</th>
                <th>Zip Code:</th>
                <th>Phone:</th>
                <th>Fax:</th>
                <th>Contact Person:</th>
                <th>GSTIN:</th>
                <th>Cell:</th>
            </tr>
            <tr>
                <td></td>
                <td><?php echo date('d-m-Y',strtotime($fetch->po_date));?></td>
                <td><?php echo  $fetch->ref_id; ?></td>
                <td><?php echo $fetch1->companynm; ?></td>
                <td><?php echo $row->shipping_country; ?></td>
                <td><?php echo $row->shipping_address; ?></td>
                <td><?php echo $row->shipping_city; ?></td>
                <td><?php echo getStateName($con,$row->shipping_state); ?></td>
                <td><?php echo $row->shipping_pin; ?></td>
                <td><?php echo $row->shipping_phone; ?></td>
                <td><?php echo $row->shipping_fax; ?></td>
                <td><?php echo $row->shipping_contperson; ?></td>
                <td><?php echo $fetch1->gstin; ?></td>
                <td><?php echo $fetch1->mobileno; ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
<?php
}

  function getMaterialName($con,$id)
  {
      $query = mysqli_query($con,"SELECT model_name FROM crmwtp_product_details WHERE id='$id' ORDER BY id DESC LIMIT 1;");
      $row = mysqli_fetch_object($query);
      return $row->model_name;
  }
  function getStateName($con,$stid)
  {
    $splyqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$stid'");
    $fthst = mysqli_fetch_object($splyqr);
    return $fthst->sname;
  }
?>
