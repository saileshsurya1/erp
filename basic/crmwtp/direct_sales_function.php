<?php require_once('../auth.php');
    require_once('../config.php');
    date_default_timezone_set("Asia/Calcutta");

    if(isset($_POST["submit"])) {
        $last_id_qry = mysqli_query($con,"SELECT id FROM crmwtp_dispatch_details order by id DESC limit 1;");
        $count = mysqli_num_rows($last_id_qry);
        
        if($count >= 1) {
            $get_last_id = mysqli_fetch_object($last_id_qry);          
            $q_no = $get_last_id->id; 
            $get_last = explode("/", $q_no);
            $inc_id= $get_last[0]+1;
        } else {
            $inc_id= 1;
        }

        if (date('m') > 3) { 
            $year = date('Y')."-".(date('y') +1);
        } else { 
            $year = (date('Y')-1)."-".date('y');
        } 

        $direct_invoice_id ='DIR/'.$year.'/INV/'.$inc_id;

        $date               = date('Y-m-d');
        $entered_by         = $_SESSION['ERP_SESS_ID'];
        $company_id         = $_POST["company_id"];
        $company_address    = $_POST["company_address"];

        $sql = mysqli_query($con, "INSERT INTO `crmwtp_po_details`(`direct_invoice_id`, `organisation`, `company_address`, `status`, `approved_by_id`, `created_at`, `created_by`) VALUES ('$direct_invoice_id','$company_id','$company_address','1','','$date','$entered_by')");
        
        $factory            = $_POST["factory"];
        $factory_contact    = $_POST["factory_contact"];
        $factory_cell       = $_POST["factory_cell"];

        $sql = mysqli_query($con, "INSERT INTO `crmwtp_solist`(`direct_invoice_id`, `factory`, `factory_contact`, `factory_cell`, `created_by`, `created_at`, `approved_by`, `status`) VALUES ('$direct_invoice_id','$factory','$factory_contact','$factory_cell','$entered_by','$date','','1')");

        $customer_id        = $_POST["customer_id"];
        $customer_contact   = $_POST["customer_contact"];
        $customer_cell      = $_POST["customer_cell"];
        $invoice_no         = $_POST["invoice_no"];
        $invoice_date       = $_POST["invoice_date"];
        $delivery_schedule  = $_POST["delivery_schedule"];
        $shipping_contperson = $_POST["shipping_contperson"];
        $shipping_country   = $_POST["shipping_country"];
        $shipping_address   = $_POST["shipping_address"];
        $shipping_city      = $_POST["shipping_city"];
        $shipping_state     = $_POST["shipping_state"];
        $shipping_pin       = $_POST["shipping_pin"];
        $shipping_phone     = $_POST["shipping_phone"];
        $shipping_fax       = $_POST["shipping_fax"];

        $transporter        = $_POST["transporter"];
        $gstin_no           = $_POST["gstin_no"];
        $lr_no              = $_POST["lr_no"];
        $vehicle_no         = $_POST["vehicle_no"];
        $rc_status          = $_POST["rc_status"];
        $mode               = $_POST["mode"];
        $driver_name        = $_POST["driver_name"];
        $driver_no          = $_POST["driver_no"];
        $alt_no             = $_POST["alt_no"];
        $dl_no              = $_POST["dl_no"];
        $dl_status          = $_POST["dl_status"];

        $attach_invoice     = ($_FILES['invoice_attach']['name'])?time().$_FILES['invoice_attach']['name']:'';
        $attach_waybill     = ($_FILES['way_bill']['name'])?time().$_FILES['way_bill']['name']:'';

        $is_tcs             = $_POST['istcs'];
        $tcs_id             = $_POST['subtypes'];
        $tcs_per            = $_POST['tcsprcnt'];
        $tcs_amt            = $_POST['tcsDiscountAmnt'];

        $sql = mysqli_query($con, "INSERT INTO `crmwtp_dispatch_details`(`direct_invoice_id`, `customer`, `invoice_no`, `invoice_date`, `shipping_contperson`, `shipping_country`, `shipping_address`, `shipping_city`, `shipping_state`, `shipping_pin`, `shipping_phone`, `shipping_fax`, `invoice_attach`, `waybill_attach`, `pay_terms`, `delivery_schedule`, `dispatch_status`, `processed_by`, `transporter`, `gstin_no`, `lr_no`, `vehicle_no`, `mode`, `rc_status`, `driver_name`, `driver_contno`, `driver_altno`, `dl_no`, `dl_status`, `process_date`,  `is_tcs`, `tcs_id`, `tcs_per`, `tcs_amt`, `status`, `approved_by_id`, `created_at`, `created_by`) VALUES ('$direct_invoice_id','$customer_id','$invoice_no','$invoice_date','$shipping_contperson','$shipping_country','$shipping_address','$shipping_city','$shipping_state','$shipping_pin','$shipping_phone','$shipping_fax','$attach_invoice','$attach_waybill','','$delivery_schedule','','','$transporter','$gstin_no','$lr_no','$vehicle_no','$mode','$rc_status','$driver_name','$driver_no','$alt_no','$dl_no','$dl_status','','$is_tcs','$tcs_id','$tcs_per','$tcs_amt','1','','$date','$entered_by')");


        $nm = count($_POST['material']);
        for ($i=0; $i <$nm ; $i++) {
            $material       = $_POST['material'][$i];
            if($material=='transport' || $material=='insurance' || $material=='others') {
                $material_type=2;
            } else {
                $material_type=1;
            }

            if($material=='others') { 
            $material = $_POST['other_name'];
            } 

            
            $hsn            = $_POST["hsn"][$i];
            $uom            = mysqli_real_escape_string($con,$_POST["uom"][$i]);
            $ordr_qnty      = $_POST["ordr_qnty"][$i];
            $rate           = $_POST["rate"][$i];
            $amnt           = $_POST["amnt"][$i];
            $igst           = $_POST["igst"][$i];
            $cgst           = $_POST["cgst"][$i];
            $sgst           = $_POST["sgst"][$i];
            $igst_amt       = $_POST["igst_amnt"][$i];
            $cgst_amt       = $_POST["cgst_amnt"][$i];
            $sgst_amt       = $_POST["sgst_amnt"][$i];
            $total_gst      = $_POST["totalgst_amnt"][$i];
            $total_amt      = $_POST["totl_amnt"][$i];

            $sql = mysqli_query($con, "INSERT INTO `crmwtp_po_items`(`direct_invoice_id`, `material_id`,`material_type`,`uom`,`hsn`, `qty`,  `rate`, `amount`, `igst`, `cgst`, `sgst`, `igst_amt`, `cgst_amt`, `sgst_amt`,`total_gst`, `total_amt`,`created_by`,`created_date`,`status`) VALUES ('$direct_invoice_id','$material','$material_type','$uom','$hsn','$ordr_qnty','$rate','$amnt','$igst','$cgst','$sgst','$igst_amt','$cgst_amt','$sgst_amt','$total_gst','$total_amt','$entered_by','$date',1)");
        }

        if($sql) {
            //attachment upload
            move_uploaded_file($_FILES['invoice_attach']['tmp_name'], 'upload/invoice_attachment/'.$attach_invoice);
            move_uploaded_file($_FILES['way_bill']['tmp_name'], 'upload/waybill-attachment/'.$attach_waybill);

            $msg = "Additional Invoice Added Successfully.";
            echo '<script> window.location = "additional_invoice.php?msg='.$msg.'";</script>';
        }  
    }
   
    if(isset($_POST["update"])) {
        //echo "<pre>";print_r($_POST);exit;
        $invoice_id         =$_POST['additional_invoice_id'];
        $updated_on         = date('Y-m-d');
        $updated_by         = $_SESSION['ERP_SESS_ID'];
        $company_id         = $_POST["company_id"];
        $company_address    = $_POST["company_address"];

        $update = mysqli_query($con, "UPDATE `crmwtp_po_details` SET `organisation`='$company_id',`company_address`='$company_address' WHERE direct_invoice_id == '$invoice_id'");
        
        $factory            = $_POST["factory"];
        $factory_contact    = $_POST["factory_contact"];
        $factory_cell       = $_POST["factory_cell"];

        $update = mysqli_query($con, "UPDATE `crmwtp_solist` SET `factory`='$factory',`factory_contact`='$factory_contact',`factory_cell`='$factory_cell' WHERE direct_invoice_id == '$invoice_id'");

        $customer_id        = $_POST["customer_id"];
        $customer_contact   = $_POST["customer_contact"];
        $customer_cell      = $_POST["customer_cell"];
        $invoice_no         = $_POST["invoice_no"];
        $invoice_date       = $_POST["invoice_date"];
        $delivery_schedule  = $_POST["delivery_schedule"];
        $shipping_contperson = $_POST["shipping_contperson"];
        $shipping_country   = $_POST["shipping_country"];
        $shipping_address   = $_POST["shipping_address"];
        $shipping_city      = $_POST["shipping_city"];
        $shipping_state     = $_POST["shipping_state"];
        $shipping_pin       = $_POST["shipping_pin"];
        $shipping_phone     = $_POST["shipping_phone"];
        $shipping_fax       = $_POST["shipping_fax"];

        $transporter        = $_POST["transporter"];
        $gstin_no           = $_POST["gstin_no"];
        $lr_no              = $_POST["lr_no"];
        $vehicle_no         = $_POST["vehicle_no"];
        $rc_status          = $_POST["rc_status"];
        $mode               = $_POST["mode"];
        $driver_name        = $_POST["driver_name"];
        $driver_no          = $_POST["driver_no"];
        $alt_no             = $_POST["alt_no"];
        $dl_no              = $_POST["dl_no"];
        $dl_status          = $_POST["dl_status"];

        $attach_invoice     = ($_FILES['invoice_attach']['name'])?time().$_FILES['invoice_attach']['name']:'';
        $attach_waybill     = ($_FILES['way_bill']['name'])?time().$_FILES['way_bill']['name']:'';

        $is_tcs             = $_POST['istcs'];
        $tcs_id             = $_POST['subtypes'];
        $tcs_per            = $_POST['tcsprcnt'];
        $tcs_amt            = $_POST['tcsDiscountAmnt'];

        $update = mysqli_query($con, "UPDATE `crmwtp_dispatch_details` SET `customer`='$customer_id',`invoice_no`='$invoice_no',`invoice_date`='$invoice_date',`shipping_contperson`='$shipping_contperson',`shipping_country`='$shipping_country',`shipping_address`='$shipping_address',`shipping_city`='$shipping_city',`shipping_state`='$shipping_state',`shipping_pin`='$shipping_pin',`shipping_phone`='$shipping_phone',`shipping_fax`='$shipping_fax',`invoice_attach`='$attach_invoice',`waybill_attach`='$attach_waybill',`delivery_schedule`='$delivery_schedule',`transporter`='$transporter',`gstin_no`='$gstin_no',`lr_no`='$lr_no',`vehicle_no`='$vehicle_no',`mode`='$mode',`rc_status`='$rc_status',`driver_name`='$driver_name',`driver_contno`='$driver_no',`driver_altno`='$alt_no',`dl_no`='$dl_no',`dl_status`='$dl_status',`is_tcs`='$is_tcs',`tcs_id`='$tcs_id',`tcs_per`='$tcs_per',`tcs_amt`=$tcs_amt,`status`='1',`updated_on`='$updated_on',`updated_by`='$updated_by' WHERE direct_invoice_id='$invoice_id'");

        if($update) {
            $deletematerial =mysqli_query($con , "DELETE FROM `crmwtp_po_items` WHERE `direct_invoice_id`='$invoice_id'");
            $nm = count($_POST['material']);
            for ($i=0; $i <$nm ; $i++) {
                $material       = $_POST['material'][$i];
                if($material=='transport' || $material=='insurance' || $material=='others') {
                    $material_type=2;
                } else {
                    $material_type=1;
                }

                if($material=='others') { 
                $material = $_POST['other_name'];
                } 
                //echo"<pre>";print_r($material_type);
                
                $hsn            = $_POST["hsn"][$i];
                $uom            = mysqli_real_escape_string($con,$_POST["uom"][$i]);
                $ordr_qnty      = $_POST["ordr_qnty"][$i];
                $rate           = $_POST["rate"][$i];
                $amnt           = $_POST["amnt"][$i];
                $igst           = $_POST["igst"][$i];
                $cgst           = $_POST["cgst"][$i];
                $sgst           = $_POST["sgst"][$i];
                $igst_amt       = $_POST["igst_amnt"][$i];
                $cgst_amt       = $_POST["cgst_amnt"][$i];
                $sgst_amt       = $_POST["sgst_amnt"][$i];
                $total_gst      = $_POST["totalgst_amnt"][$i];
                $total_amt      = $_POST["totl_amnt"][$i];

                $sql = mysqli_query($con, "INSERT INTO `crmwtp_po_items`(`direct_invoice_id`, `material_id`,`material_type`,`uom`,`hsn`, `qty`,  `rate`, `amount`, `igst`, `cgst`, `sgst`, `igst_amt`, `cgst_amt`, `sgst_amt`,`total_gst`, `total_amt`,`created_by`,`created_date`,`status`) VALUES ('$invoice_id','$material','$material_type','$uom','$hsn','$ordr_qnty','$rate','$amnt','$igst','$cgst','$sgst','$igst_amt','$cgst_amt','$sgst_amt','$total_gst','$total_amt','$updated_by','$updated_on',1)");
            }
        }
        if($update) {
            //attachment upload
            move_uploaded_file($_FILES['invoice_attach']['tmp_name'], 'upload/invoice_attachment/'.$attach_invoice);
            move_uploaded_file($_FILES['way_bill']['tmp_name'], 'upload/waybill-attachment/'.$attach_waybill);

            $msg = "Additional Invoice Updated Successfully.";
            echo '<script> window.location = "additional_invoice.php?msg='.$msg.'";</script>';
        } 
    }


    if(isset($_POST["sub"])) {
        $procesed_on = date('Y-m-d H:i:s');
        if($_POST["sub"] == "accept") {
            $update = mysqli_query($con, "UPDATE `crmwtp_dispatch_details` SET `processed_by`='".$_SESSION['ERP_SESS_ID']."',`dispatch_status`='1',`process_date`='$procesed_on' WHERE `direct_invoice_id`='".$_POST['invoiceId']."'");

            $insert = mysqli_query($con, "INSERT INTO `crmwtp_additional_invoice_approval_history`(`direct_invoice_id`, `message`, `updated_by`, `updated_date`, `status`) VALUES ('".$_POST['invoiceId']."','".$_POST['msg']."','".$_SESSION['ERP_SESS_ID']."','$procesed_on','1')");

        } else if($_POST["sub"] == "reject") {
            $update=mysqli_query($con, "UPDATE `crmwtp_dispatch_details` SET `processed_by`='".$_SESSION['ERP_SESS_ID']."',`dispatch_status`='2',`process_date`='$procesed_on' WHERE `direct_invoice_id`='".$_POST['invoiceId']."'");

            $insert = mysqli_query($con, "INSERT INTO `crmwtp_additional_invoice_approval_history`(`direct_invoice_id`, `message`, `updated_by`, `updated_date`, `status`) VALUES ('".$_POST['invoiceId']."','".$_POST['msg']."','".$_SESSION['ERP_SESS_ID']."','$procesed_on','2')");
        } else if($_POST["sub"] == "recheck") {
            $update=mysqli_query($con, "UPDATE `crmwtp_dispatch_details` SET `processed_by`='".$_SESSION['ERP_SESS_ID']."',`dispatch_status`='4',`process_date`='$procesed_on' WHERE `direct_invoice_id`='".$_POST['invoiceId']."'");

            $insert = mysqli_query($con, "INSERT INTO `crmwtp_additional_invoice_approval_history`(`direct_invoice_id`, `message`, `updated_by`, `updated_date`, `status`) VALUES ('".$_POST['invoiceId']."','".$_POST['msg']."','".$_SESSION['ERP_SESS_ID']."','$procesed_on','4')");
        }
        if($update && $insert) {
            require_once('TelegramNotification.php');
            challanApproveNotification($con,$_POST['invoiceId']);
            $msg="Dispatch  Approved Successfully."; 
            echo '<script> window.location = "additional_invoice.php?msg='.$msg.'";</script>';
        }
    }

    if (isset($_POST["intValue"])) {
        $table = '';
        $tabId      = $_POST["intValue"];

        $wherecon="";
        if ($_POST["customerId"] == '') {
            $wherecon .= "";
        } else {
            $wherecon .=" AND a.customer = '".$_POST["customerId"]."' ";
        }

        if ($_POST["invoiceno"] == '') {
            $wherecon .= "";
        } else {
            $wherecon .=" AND a.invoice_no = '".$_POST["invoiceno"]."' ";
        }

        if ($_POST["fromDate"] && $_POST["toDate"]) {
            $fdate = str_replace('/', '-', $_POST["fromDate"]);
            $tdate = str_replace('/', '-', $_POST["toDate"]);  
            $date1 = date("Y-m-d", strtotime($fdate));
            $date2 = date("Y-m-d", strtotime($tdate));
            $wherecon .="  AND DATE(a.invoice_date) BETWEEN '$date1' AND '$date2' ";
        }


        if($tabId == '11') {
            if ($_POST["fromDate"] != '' || $_POST["toDate"] != '' || ($_POST["customerId"] != '') || ($_POST["invoiceno"] != '')) {
                $sql = mysqli_query($con, "SELECT a.*,a.created_by as created,SUM(p.total_amt) as totalAmnt,e.companynm,emp.fullname as createdBy 
                FROM crmwtp_dispatch_details as a 
                LEFT JOIN crmwtp_po_items as p on a.direct_invoice_id = p.direct_invoice_id 
                LEFT JOIN fin_customers as e on a.customer = e.id 
                LEFT JOIN mstr_emp as emp on emp.id = a.created_by 
                WHERE a.status = '1' AND a.direct_invoice_id != '0' $wherecon
                GROUP BY a.direct_invoice_id 
                ORDER BY a.direct_invoice_id DESC");
            } else {
                $sql = mysqli_query($con, "SELECT a.*,a.created_by as created,SUM(p.total_amt) as totalAmnt,e.companynm,emp.fullname as createdBy 
                FROM crmwtp_dispatch_details as a 
                LEFT JOIN crmwtp_po_items as p on a.direct_invoice_id = p.direct_invoice_id 
                LEFT JOIN fin_customers as e on a.customer = e.id 
                LEFT JOIN mstr_emp as emp on emp.id = a.created_by 
                WHERE a.status = '1' AND a.direct_invoice_id != '0' 
                GROUP BY a.direct_invoice_id 
                ORDER BY a.direct_invoice_id DESC");
            }
        } else {
            if ($_POST["fromDate"] != '' || $_POST["toDate"] != '' || ($_POST["customerId"] != '') || ($_POST["invoiceno"] != '')) {
                $sql = mysqli_query($con, "SELECT a.*,a.created_by as created,SUM(p.total_amt) as totalAmnt,e.companynm,emp.fullname as createdBy 
                FROM crmwtp_dispatch_details as a 
                LEFT JOIN crmwtp_po_items as p on a.direct_invoice_id = p.direct_invoice_id 
                LEFT JOIN fin_customers as e on a.customer = e.id 
                LEFT JOIN mstr_emp as emp on emp.id = a.created_by 
                WHERE a.dispatch_status = '$tabId' AND a.direct_invoice_id != '0' $wherecon
                GROUP BY a.direct_invoice_id ORDER BY a.direct_invoice_id DESC");
            } else {
                $sql = mysqli_query($con, "SELECT a.*,a.created_by as created,SUM(p.total_amt) as totalAmnt,e.companynm,emp.fullname as createdBy 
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
            if($result->dispatch_status == '0') {
                $stat = "Pending";
                $color = "blue";
            } elseif($result->dispatch_status == '1') {
                $stat = "Approved";
                $color = "green";
            } elseif($result->dispatch_status == '4') {
                $stat = "Recheck";
                $color = "black";
            } else {
                $stat = "Rejected";
                $color = "red";
            }
             
            $table.='<tr>
            <td>'.$i++.' </td>
            <td>'.$result->invoice_date.'</td>
            <td><a href="view_additional_invoice.php?invoice_id='.$result->direct_invoice_id.'" class="fw-bolder">'.$result->invoice_no.'</a></td>
            <td>'.$result->createdBy.'</td>
            <td>'.$result->companynm.'</td>
            <td>'.$result->totalAmnt.'</td>
            <td>'.$result->transporter.'</td>
            <td>'.$result->vehicle_no.'</td>
            <td>'.$result->driver_name.'</td>
            <td>'.$result->driver_contno.'</td>
            <td style="color:'.$color.';">'.$stat.'</td>
            <td><a href="view_additional_invoice.php?invoice_id='.$result->direct_invoice_id.'" class="fw-bolder btn btn-info mr-1">View</a>';
            if($result->dispatch_status == '0' && $result->created == $_SESSION['ERP_SESS_ID']) {
            $table.='
            <a href="edit_additional_invoice.php?invoice_id='.$result->direct_invoice_id.'" class="fw-bolder btn btn-primary">Edit</a></td>';
            }
            $table.='
        </tr>';
        }
        $response = (array("status" => 1,"data" => $table, "msg" => $tabId,));
        echo json_encode($response);
    }
?>