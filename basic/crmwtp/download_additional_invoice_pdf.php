<?php require_once('../auth.php');
   require_once('../config.php');
   include_once('../mpdf/mpdf/mpdf.php');
   
   $mpdf = new mPDF('c',    // mode - default ''
    '',    // format - A4, for example, default ''
    9,     // font size - default 0
    'Calibri',    // default font family
    15,    // margin_left
    15,    // margin right
    16,    // margin top
    16,    // margin bottom
    9,     // margin header
    9,     // margin footer
    'P');  // L - landscape, P - portrait
   ob_start();
?>
<style>
   table {
   border-collapse: collapse;
   }
   table, td, th {
   border: 1px solid black;
   }

   td ,th {
      padding : 5px;
   }

</style>
<div id="page_print">
   <div id="print_header">
   </div>
   <div id="print_body">
      <div class="full_page">
         <table  width="100%">
            <tr>
               <td colspan="100%" >
                  <center style="font-size: 25px;font-weight: 600;"><strong><b><?php echo strtoupper("SURYA INTERNATIONAL ENTERPRISE PRIVATE LIMITED"); ?></b></strong></center>
                  <br>
                  <center style="font-size: 25px;font-weight: 600;"><strong><b><?php echo strtoupper("INVOICE LIST"); ?></b></strong></center>
               </td>
            </tr>
          <tr style="border:2px splid black; background-color:gray;"> 
          <th class="sorting">SN</th>
            <th style="height:100%;width:100%;border: 2px solid black;">INVOICE DATE</th>
            <th style="height:100%;width:100%;border: 2px solid black;">INVOICE NO</th>
            <th style="height:100%;width:100%;border: 2px solid black;">RAISED BY</th>
            <th style="height:100%;width:100%;border: 2px solid black;">CUSTOMER</th>
            <th style="height:100%;width:100%;border: 2px solid black;">AMOUNT</th>
            <th style="height:100%;width:100%;border: 2px solid black;">TRANSPORTER</th>
            <th style="height:100%;width:100%;border: 2px solid black;">VEHICLE</th>
            <th style="height:100%;width:100%;border: 2px solid black;">DRIVER</th>
            <th style="height:100%;width:100%;border: 2px solid black;">DRIVER NO</th>
            <th style="height:100%;width:100%;border: 2px solid black;">STATUS</th>
            </tr>
              <?php
        $tabId = $_GET["intValue"];
        $wherecon="";
        if ($_GET["customerId"] == '') {
            $wherecon .= "";
        } else {
            $wherecon .=" AND a.customer = '".$_GET["customerId"]."' ";
        }

        if ($_GET["invoiceno"] == '') {
            $wherecon .= "";
        } else {
            $wherecon .=" AND a.invoice_no = '".$_GET["invoiceno"]."' ";
        }

        if ($_GET["fromDate"] && $_GET["toDate"]) {
            $fdate = str_replace('/', '-', $_GET["fromDate"]);
            $tdate = str_replace('/', '-', $_GET["toDate"]);  
            $date1 = date("Y-m-d", strtotime($fdate));
            $date2 = date("Y-m-d", strtotime($tdate));
            $wherecon .="  AND DATE(a.invoice_date) BETWEEN '$date1' AND '$date2' ";
        }


        if($tabId == '11') {
            if ($_GET["fromDate"] != '' || $_GET["toDate"] != '' || ($_GET["customerId"] != '') || ($_GET["invoiceno"] != '')) {
                $sql = mysqli_query($con, "SELECT a.*,SUM(p.total_amt) as totalAmnt,e.companynm,emp.fullname as createdBy 
                FROM crmwtp_dispatch_details as a 
                LEFT JOIN crmwtp_po_items as p on a.direct_invoice_id = p.direct_invoice_id 
                LEFT JOIN fin_customers as e on a.customer = e.id 
                LEFT JOIN mstr_emp as emp on emp.id = a.created_by 
                WHERE a.status = '1' AND a.direct_invoice_id != '0' $wherecon
                GROUP BY a.direct_invoice_id 
                ORDER BY a.direct_invoice_id DESC");
            } else {
                $sql = mysqli_query($con, "SELECT a.*,SUM(p.total_amt) as totalAmnt,e.companynm,emp.fullname as createdBy 
                FROM crmwtp_dispatch_details as a 
                LEFT JOIN crmwtp_po_items as p on a.direct_invoice_id = p.direct_invoice_id 
                LEFT JOIN fin_customers as e on a.customer = e.id 
                LEFT JOIN mstr_emp as emp on emp.id = a.created_by 
                WHERE a.status = '1' AND a.direct_invoice_id != '0' 
                GROUP BY a.direct_invoice_id 
                ORDER BY a.direct_invoice_id DESC");
            }
        } else {
            if ($_POST["fromDate"] != '' || $_GET["toDate"] != '' || ($_GET["customerId"] != '') || ($_GET["invoiceno"] != '')) {
                $sql = mysqli_query($con, "SELECT a.*,SUM(p.total_amt) as totalAmnt,e.companynm,emp.fullname as createdBy 
                FROM crmwtp_dispatch_details as a 
                LEFT JOIN crmwtp_po_items as p on a.direct_invoice_id = p.direct_invoice_id 
                LEFT JOIN fin_customers as e on a.customer = e.id 
                LEFT JOIN mstr_emp as emp on emp.id = a.created_by 
                WHERE a.dispatch_status = '$tabId' AND a.direct_invoice_id != '0' $wherecon
                GROUP BY a.direct_invoice_id ORDER BY a.direct_invoice_id DESC");
            } else {
                $sql = mysqli_query($con, "SELECT a.*,SUM(p.total_amt) as totalAmnt,e.companynm,emp.fullname as createdBy 
                FROM crmwtp_dispatch_details as a 
                LEFT JOIN crmwtp_po_items as p on a.direct_invoice_id = p.direct_invoice_id 
                LEFT JOIN fin_customers as e on a.customer = e.id 
                LEFT JOIN mstr_emp as emp on emp.id = a.created_by 
                WHERE a.dispatch_status = '$tabId' AND a.direct_invoice_id != '0' 
                GROUP BY a.direct_invoice_id 
                ORDER BY a.direct_invoice_id DESC");
            }
        }
        $i = 1;
        while($result = mysqli_fetch_object($sql)) {
        ?>
        <tr> 
            <td><?php echo $i++; ?></td>
            <td><?php echo $result->invoice_date; ?></td>
            <td><?php echo $result->invoice_no; ?></td>
            <td><?php echo $result->createdBy; ?></td>
            <td><?php echo $result->companynm; ?></td>
            <td><?php echo $result->totalAmnt; ?></td>
            <td><?php echo $result->transporter; ?></td>
            <td><?php echo $result->vehicle_no; ?></td>
            <td><?php echo $result->driver_name; ?></td>
            <td><?php echo $result->driver_contno; ?></td>
            <td>
                <?php 
                if($result->dispatch_status == '0') {
                    echo "Pending";
                } elseif($result->dispatch_status == '1') {
                    echo "Approved";
                } else {
                    echo "Rejected";
                }
                ?>
            </td>
        </tr>
 
<?php } ?>
         </table>
      </div>
   </div>
</div>
<?php
   $html = ob_get_contents();
   ob_end_clean();
   $html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');
   $mpdf->WriteHTML($html);
   $mpdf->Output('INVOICE_LIST.pdf', 'I');
   exit;
   ?>