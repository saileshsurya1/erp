<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
include('payfunction.php');
?>
<script src="https://code.jquery.com/jquery-3.7.1.js"></script>

<link rel="stylesheet" href="https://cdn.datatables.net/2.0.3/css/dataTables.bootstrap.css">
<style>
    .table thead th {
        text-align: center;
        vertical-align: middle;
    }
</style>
<?php
$body_type = $_POST['body_type'];
echo $body_type;
if ($body_type == 'sup') {
    $statement = mysqli_query($con, "SELECT x.*,x.id as reqid, y.fullname, z.*,s.organisation FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id)  WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND z.`payment_status` ='0' AND z.request_for= 'Supplier' ORDER BY `x`.`id` DESC");
} else if ($body_type == 'vend') {
    $statement = mysqli_query($con, "SELECT x.*,x.id as reqid, y.fullname, z.*,s.organisation FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id)  WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND z.`payment_status` ='0' AND z.request_for= 'Vendor' ORDER BY `x`.`id` DESC");
} else if ($body_type == 'trans') {
    $statement = mysqli_query($con, "SELECT x.*,x.id as reqid, y.fullname, z.*,s.organisation FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id)  WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND z.`payment_status` ='0' AND z.request_for= 'Transporter' ORDER BY `x`.`id` DESC");
} else if ($body_type == 'othr') {
    $statement = mysqli_query($con, "SELECT x.*,x.id as reqid, y.fullname, z.*,s.organisation FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id)  WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND z.`payment_status` ='0' AND z.request_for= 'Others' ORDER BY `x`.`id` DESC");
}   ?>

<table class="table table-striped table-bordered finpay" id="finpay">
    <thead style="text-align: center; vertical-align:middle;padding:0px">
        <tr>
            <th >Sl No</th>
            <th >Request No</th>
            <th >Request By</th>
            <th >Project Name</th>
            <th >Creditor Name</th>
            <th >Request Date</th>
            <th >Total Amount</th>
            <th >Transaction Date</th>
            <th >Payment From</th>
            <th >Payment Mode</th>
            <th >Payment Status</th>
            <th >Operations</th>
        </tr>
    </thead>
    <tbody id="subbody">

        <?php
        $total_data = mysqli_num_rows($statement);

        if ($total_data > 0) {
            $i = $start + 1;
            while ($result = mysqli_fetch_object($statement)) {

                $stat = $result->payreq_status;
                $requestfor = $result->payreqfor;
                if ($result->currency == '' || $result->currency == 'INR') {
                    $currency =  'Rs';
                } else if ($result->currency == 'USD') {
                    $currency =  '$';
                } else if ($result->currency == 'EURO') {
                    $currency = '€';
                } else if ($result->currency == 'GBP') {
                    $currency = '£';
                } else if ($result->currency == 'CNY') {
                    $currency = '¥';
                }
                if ($requestfor == "Supplier") {
                    $splrqr = mysqli_query($con, "SELECT x.*,y.supplier_name,z.pname FROM `fin_payment_request_supplier` x, `prj_supplier` y, `prj_project` z WHERE x.`splrnm`=y.`id` AND x.`prjctnm`=z.`id` AND x.`payreq_id`='$result->pay_request_id'");
                    $fthsplr = mysqli_fetch_object($splrqr);
                    $cre_to = $fthsplr->supplier_name;
                    $prjname = $fthsplr->pname;
                    if ($result->organisation_id == '0') {
                        $po_num = $fthsplr->po_num;
                        $organisation_id = getDtls($con, 'org_id', 'prj_po_order', 'po_no', $po_num);
                    } else {
                        $organisation_id = $result->organisation_id;
                    }
                    $url = 'finance/payapproval_supplier.php';
                } elseif ($requestfor == "Vendor") {
                    $jobreqdtls = mysqli_query($con, "SELECT * FROM `prj_joborder_req` WHERE `jon`='$result->order_num'");
                    $jobdtls = mysqli_fetch_object($jobreqdtls);
                    $job_type = $jobdtls->joborder_type;
                    if ($job_type == 2 || $job_type == 3 || $job_type == 6) {
                        $bmstable = 'prj_sub_bms_rate';
                    } else {
                        $bmstable = 'prj_sub_bms';
                    }
                    $vnqr = mysqli_query($con, "SELECT x.*,y.*,z.vendor_name,a.pname,b.spname,c.sub_bms FROM `fin_payment_request_vendor` x, `fin_payment_request_vendor_subprj` y, `prj_vendor` z, `prj_project` a, `prj_subproject` b, $bmstable c WHERE x.`id`=y.`vndr_req_id` AND x.`vendornm`=z.`id` AND x.`prjnm`=a.`id` AND y.`subprjid`=b.`id` AND y.`bmsid`=c.`id` AND x.`payreq_id`='$result->pay_request_id'");
                    $fthvndrs = mysqli_fetch_object($vnqr);
                    $cre_to = $fthvndrs->vendor_name;
                    $prjname = $fthvndrs->pname;
                    if ($result->organisation_id == '0') {
                        $organisation_id = getDtls($con, 'orgn', 'prj_joborder_req', 'jon', $result->order_num);
                    } else {
                        $organisation_id = $result->organisation_id;
                    }
                    $url = 'finance/payapproval_vendor.php';
                } elseif ($requestfor == "Transporter") {
                    $tnsprtqr = mysqli_query($con, "SELECT x.*, y.transport_name, z.pname, a.spname, b.sub_bms FROM `fin_payment_request_transporter` x, `prj_transport` y, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE x.`trnsprtnm`=y.`id` AND x.`prjid`=z.`id` AND x.`subprj_id`=a.`id` AND x.`bms_id`=b.`id` AND x.`payreq_id`='$result->pay_request_id'");
                    $fthtrns = mysqli_fetch_object($tnsprtqr);
                    $cre_to = $fthtrns->transport_name;
                    $prjname = $fthtrns->pname;
                    if ($result->organisation_id == '0') {
                        $po_num = $fthtrns->po_no;
                        $organisation_id = getDtls($con, 'org_id', 'prj_po_order', 'po_no', $po_num);
                    } else {
                        $organisation_id = $result->organisation_id;
                    }
                    $url = 'finance/payapproval_transporter.php';
                } elseif ($requestfor == "GST") {
                    $cre_to = "Not Available";
                    $prjname = "Not Available";
                    $organisation_id = getDtls($con, 'orgnstn', 'fin_payment_request_gst', 'payreq_id', $result->pay_request_id);
                    $url = 'finance/payapproval_gst.php';
                } elseif ($requestfor == "Withdraw") {
                    $cre_to = "Not Available";
                    $prjname = "Not Available";
                    $organisation_id = $result->organisation_id;
                    $url = 'finance/payapproval_withdraw.php';
                } elseif ($requestfor == "Collection") {
                    $clnqr = mysqli_query($con, "SELECT x.*, y.companynm, z.subtypenm FROM `fin_payment_request_collection` x, `fin_customers` y, `fin_grouping_subtype` z WHERE x.`client_nm`=y.`id` AND x.`dbtr_typ`=z.`id` AND x.`payreq_id`='$result->pay_request_id'");
                    $fthcln = mysqli_fetch_object($clnqr);
                    $cre_to = $fthcln->companynm;
                    $prjname = "Not Available";
                    $organisation_id = $result->organisation_id;
                    $url = 'finance/payapproval_collection.php';
                } elseif ($requestfor == "Rent") {
                    $cre_to = "Show In View Section";
                    $rentprtqr = mysqli_query($con, "SELECT x.*, z.pname, a.spname FROM `fin_payment_request_rent_details` x, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE  x.`p_id`= z.`id` AND x.`sp_id`= a.`id` AND x.`payreq_id`='$result->pay_request_id'");
                    $fthtrns = mysqli_fetch_object($rentprtqr);
                    $prjname = $fthtrns->pname;
                    $organisation_id = $result->organisation_id;
                    $url = 'finance/payapproval_rent.php';
                } elseif ($requestfor == "Operator") {
                    $cre_to = "Operator";
                    $prjqry = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE id ='$result->sub_prj'");
                    $fthtrns = mysqli_fetch_object($prjqry);
                    $prjname = $fthtrns->spname;
                    $organisation_id = $result->organisation_id;
                    $url = 'finance/payapproval_operator.php';
                } elseif ($requestfor == "Others") {
                    $othrqr = mysqli_query($con, "SELECT x.*,z.pname,y.subtypenm FROM `fin_payment_request_others` x,`prj_project` z, `fin_grouping_subtype` y WHERE x.`othrhead`=y.`id`AND x.`prjid`= z.`id` AND x.`payreq_id`='$result->pay_request_id'");
                    $fthothr = mysqli_fetch_object($othrqr);
                    if ($fthothr->prtclr != 0) {
                        $sql = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$fthothr->othrhead'");
                        $res = mysqli_fetch_object($sql);
                        $lnkwith = $res->lnkwith;
                        $col_nm = $res->col_nm;

                        $prclrid = $fthothr->prtclr;
                        $gtprtclr = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$prclrid'");
                        $fthprtclr = mysqli_fetch_object($gtprtclr);
                        $cre_to = $fthprtclr->$col_nm;
                    } else {
                        $cre_to = "Not Available";
                    }
                    $prjname = $fthothr->pname ? $fthothr->pname : "Not Available";
                    $organisation_id = $result->organisation_id;
                    $url = 'finance/payapproval_others.php';
                }
                $organ_name = getDtls($con, 'organisation', 'prj_organisation', 'id', $organisation_id); //get organisation name

                if ($result->is_multiple_prnum == 0) {
                    $pr_num = $result->pr_num;
                } else {
                    $prnums = explode('#', $result->pr_num);
                    $pr_num =  $prnums[0] . ' - ' . end($prnums);
                }

            ?>
                <tr class="text-center">
                    <td class="text-center"><?php echo $i; ?> </td>
                    <td> <?php echo $pr_num; ?></td>
                    <td><?php echo $result->fullname; ?></td>
                    <td><?php if ($prjname == '') echo 'Not Found';
                        else echo $prjname ?></td>
                    <td><?php if ($cre_to == '') echo "Not Found";
                        else echo $cre_to; ?></td>
                    <td><?php echo  $result->payreqdt; ?></td>
                    <td class="text-right"><?php echo  $currency . '.' . $result->payreq_amt ?></td>
                    <td>Not Available</td>
                    <td>Not Available</td>
                    <td>Not Available</td>
                    <td>Not Available</td>
                    <td>
                        <?php if ($fetch->payment_status == '0') { ?>
                            <a class="btn btn-primary" data-toggle="modal" data-target="#payment_request_details" onclick="paymentDetailsfunction('<?php echo $fetch->mainid; ?>','Expense','online')" style="cursor:pointer; font-size:12px">Pay Now</a>
                        <?php } else { ?>
                            <a class="btn btn-warning" onclick="checkstatusfunction('<?php echo $iblr; ?>','<?php echo $customer_id; ?>')" style="cursor:pointer; font-size:12px">Check Payment Status</a>
                        <?php } ?>
                        <a class="btn btn-info" data-toggle="modal" data-target="#payment_request_details" onclick="paymentDetailsfunction('<?php echo $fetch->mainid; ?>','Expense','offline')" style="cursor:pointer; font-size:12px">Manual</a>

                    </td>
                </tr>
        <?php
                $i++;
            }
        }
        ?>

    </tbody>
</table>



<script>
    $(document).ready(function() {
        $(".finpay").dataTable();
    });
</script>

<?php
