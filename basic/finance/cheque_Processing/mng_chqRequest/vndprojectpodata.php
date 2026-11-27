<?php
require_once('../../../auth.php');
require_once('../../../config.php');
?>

<script>
    $(function() {
        $('#prjnm,#subprjId1,#po1').select2();
    });
</script>
<?php
if (isset($_GET['suplr_pty'])) {
    $suplr_pty = $_GET['suplr_pty'];  //orgnsn
    $orgnsn = $_GET['orgnsn'];
}

if (isset($_GET['edit_suplr_pty'])  &&  isset($_GET['edit_id'])) {   //edit_suplr_pty   edit_ordrno
    $edit_suplr_pty = $_GET['edit_suplr_pty'];
    $orgnsn = $_GET['orgnsn'];
} ?>

<!--------OLD FOR APPEND END----------->
<input type="hidden" name="ordernumber" id="ordernumber" value="<?php if (isset($_GET['suplr_pty'])) {
                                                                    echo $suplr_pty;
                                                                } ?>">

<input type="hidden" class="form-control" name="odrno" id="odrno" value="<?php echo $odrno; ?>">
<input type="hidden" class="form-control" name="ordernoid" id="ordernoid" value="<?php if (isset($_GET['suplr_pty'])) {
                                                                                        echo $orderid;
                                                                                    }
                                                                                    if (isset($_GET['edit_suplr_pty']) && isset($_GET['edit_id'])) {
                                                                                        $odrno = $_GET['ordrno'];
                                                                                        echo $odrno;
                                                                                    }  ?>">
<input type="hidden" class="form-control" name="coltn" id="coltn" value="<?php echo $coltn;   ?>">
<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
    <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
        <thead>
            <tr>
                <th width="25%">Project</th>
                <th width="25%">Sub Project</th>
                <th width="25%">JO No.</th>
                <th width="25%">JO Amount</th>
                <!-- <th width="5%">Actions</th> -->
            </tr>
        </thead>
        <tbody class="input_fields_wrap">
            <?php
            if (isset($_GET['suplr_pty'])) { ?>
                <tr>
                    <td width="25%">
                        <select class="form-control prjnm" name="prjnm[]" id="prjnm" required onchange="get_subProject(1);loadSubProjectFinancials();">
                            <!--<select class="form-control prjnm" name="prjnm[]" id="prjnm" required onchange="get_subProject(1);">-->
                            <?php
                            //$sql_fetchs = mysqli_query($con, "SELECT x.*,y.`pname` FROM `prj_po_order` x,`prj_project` y WHERE x.`status`='1' AND x.`prj_id`=y.`id` AND x.`supl_name`='$suplr_pty' AND x.org_id='$orgnsn' GROUP BY y.`id`");

                            $sql_fetchs = mysqli_query($con, "SELECT x.`proj_id`, y.`pname`, y.`id` as pid FROM `prj_joborder_req` x, `prj_project` y WHERE x.`proj_id`=y.`id` AND x.vendor = '$suplr_pty' AND x.`orgn`='$orgnsn' GROUP BY y.`pname`");

                            if (mysqli_num_rows($sql_fetchs) > 0) {
                                echo "<option value=''>--- Pick A Project ---</option>";
                                while ($row = mysqli_fetch_object($sql_fetchs)) {
                                    echo "<option value='" . $row->proj_id . "'>" . $row->pname . "</option>";
                                }
                            } else {
                                echo '<option value="">--No Project--</option>';
                            }
                            ?>
                        </select>
                    </td>
                    <td width="25%">
                        <select class="form-control subprjId" name="subprjId[]" id="subprjId1" required onchange="get_PoDtls(1);">
                            <option value="">--Select Sub Project--</option>
                        </select>
                    </td>
                    <td width="25%">
                        <select class="form-control po" name="po[]" id="po1" required onchange="get_PoAmount_Dtls(1);">
                            <option value="">--Select PO--</option>
                        </select>
                        <input type="hidden" name="prj_po_order_pounid[]" id="prj_po_order_pounid1">
                    </td>
                    <td width="25%">
                        <input type="text" class="form-control calalamnt totl_po_amnt" name="totl_po_amnt[]" id="totl_po_amnt1" readonly required>
                    </td>
                    <!-- <td align="center" style="display: none;" width="5%">
						<button class="btn btn-primary btn-xs add_field_button">+</button>
		            </td> -->
                </tr>
                <?php
            }

            if (isset($_GET['edit_suplr_pty'])  &&  isset($_GET['edit_id'])) {

                $edit_suplr_pty = $_GET['edit_suplr_pty'];
                $edit_id = $_GET['edit_id'];
                $sqlquery = mysqli_query($con, "SELECT x.*,y.`pname` FROM `chq_rqentry_apnd` x,prj_project y WHERE x.`chq_rqentryid`='$edit_id' and x.`project`=y.`id` ");
                $i = 1;
                $t = 200;
                $z = 1;
                $totlsngleamnt = 0;
                while ($data = mysqli_fetch_object($sqlquery)) {
                    $prj_id   = $data->project;
                    $subprjId = $data->subprjId;
                    $pono    = $data->pono;
                    $poUniqval = $data->prj_po_order_pounid;
                ?>
                    <tr id="append">
                        <td>
                            <select class="form-control prjnm" name="prjnm[]" id="prjnm" required onchange="get_subProject(<?php echo $t; ?>); loadSubProjectFinancials();">
                                
                                <?php
                                $sqlqwerty = mysqli_query($con, "SELECT x.*,y.`pname` FROM `prj_joborder_req` x,`prj_project` y WHERE x.`status`='1' AND x.`proj_id`=y.`id` AND x.`vendor`='$edit_suplr_pty' AND x.orgn='$orgnsn' GROUP BY y.`pname` ");
                                if (mysqli_num_rows($sqlqwerty) > 0) {
                                    echo "<option value=''>--- Pick A Project ---</option>";
                                    while ($row = mysqli_fetch_object($sqlqwerty)) {
                                        $selected = ($row->proj_id == $prj_id) ? 'selected' : '';
                                        echo "<option value='" . $row->proj_id . "' $selected>" . $row->pname . "</option>";
                                    }
                                } else {
                                    echo '<option value="">--No Project--</option>';
                                }
                                ?>
                            </select>
                        </td>
                        <td>
                            <select class="form-control subprjId" name="subprjId[]" id="subprjId<?php echo $t; ?>" required onchange="get_PoDtls(<?php echo $t; ?>);">
                                <?php
                                $getsprj = mysqli_query($con, "SELECT x.proj_id,y.id,z.subprjId,y.`spname` FROM `prj_joborder_req` x,`prj_subproject` y , chq_rqentry_apnd z WHERE x.`status`='1' AND x.`proj_id`='$prj_id' AND x.`vendor`='$edit_suplr_pty' AND z.project = '$prj_id' AND z.chq_rqentryid = '$edit_id' AND z.subprjId = y.id GROUP BY y.spname");
                                echo "<option value=''>---Select Sub Project---</option>";
                                if (mysqli_num_rows($getsprj) > 0) {
                                    while ($row = mysqli_fetch_object($getsprj)) {
                                        $selected = ($row->subprjId == $subprjId) ? 'selected' : '';
                                        echo "<option value='" . htmlspecialchars($row->id, ENT_QUOTES, 'UTF-8') . "' $selected>" . htmlspecialchars($row->spname, ENT_QUOTES, 'UTF-8') . "</option>";
                                    }
                                } else {
                                    echo "<option value=''>No Record Found</option>";
                                }
                                ?>
                            </select>
                        </td>
                        <td>

                            <select class="form-control po" name="po[]" id='<?php echo "po$t"; ?>' required onchange="get_PoAmount_Dtls(<?php echo $t; ?>);">
                                <?php

                                $sql = mysqli_query($con, "SELECT prj_pord.uniqval,prj_pord.jon, pur_poturm.chque_amnt FROM `prj_joborder_req` prj_pord 
								            LEFT JOIN `prj_joborder_lc` pur_poturm ON prj_pord.uniqval=pur_poturm.uniqcode
								            WHERE pur_poturm.chque_amnt!='0' AND prj_pord.jo_acceptance = '1' AND prj_pord.proj_id='$prj_id' AND prj_pord.vendor='$edit_suplr_pty' AND prj_pord.orgn='$orgnsn'");

                                echo "<option value=''>--- Select PO ---</option>";
                                while ($row = mysqli_fetch_object($sql)) {
                                    if ($row->uniqval == $data->prj_po_order_pounid) $selected = 'selected';
                                    else $selected = '';
                                    echo "<option value='" . $row->jon . "' " . $selected . ">" . $row->jon . "</option>";
                                }

                                ?>

                            </select>
                            <input type="hidden" name="prj_po_order_pounid[]" id="prj_po_order_pounid<?php echo "$t"; ?>" value="<?= $data->prj_po_order_pounid ?>">
                        </td>
                        <td>
                            <input type="text" class="form-control calalamnt totl_po_amnt" name="totl_po_amnt[]" id="totl_po_amnt<?php echo $t; ?>" value="<?php echo $data->totl_po_amnt;
                                                                                                                                                            $snglamnt = $data->totl_po_amnt;
                                                                                                                                                            $totlsngleamnt = $totlsngleamnt + $snglamnt; ?>" readonly required>
                        </td>
                        <td align="center" style="display: none;">
                            <?php if ($z == 1) { ?>
                                <button class="btn btn-primary btn-xs add_field_button">+</button>
                            <?php } else { ?>
                                <button class="btn btn-danger btn-xs" id="remove_field" style="margin-top:3px;"> X </button>
                            <?php } ?>
                        </td>
                    </tr>
                    <script>
                        $(function() {
                            //$('#prjnm<?php echo $t; ?>,#subprjId<?php echo $t; ?>,#po<?php echo $t; ?>').select2();
                            $('#prjnm,#subprjId<?php echo $t; ?>,#po<?php echo $t; ?>').select2();
                        });
                    </script>
            <?php
                    $totl_chqe_amnt = $data->totl_po_amnt;

                    //- get used ammount of chequest request


                    $get_chq_usdamt = mysqli_query($con, "SELECT SUM(x.`amount`) AS allamount,x.`prtynm`,y.pono FROM `chq_rqentry` x LEFT JOIN `chq_rqentry_apnd` y ON x.id=y.chq_rqentryid WHERE x.`aprvl_status`!='6' AND x.`prpsnm`='1' AND y.project='$prj_id' AND y.subprjId='$subprjId' AND y.prj_po_order_pounid='$data->prj_po_order_pounid' AND x.id!='$edit_id' ");
                    if ($get_chq_usdamt->num_rows > 0) {
                        $ftch_chq_usdamt = $get_chq_usdamt->fetch_object();
                        if ($ftch_chq_usdamt->allamount != '') $used_amnt = $ftch_chq_usdamt->allamount;
                        else $used_amnt = '0';
                    } else {
                        $used_amnt = '0';
                    }
                    $remain_amnt = $totl_chqe_amnt - $used_amnt;
                    $t++;
                    $z++;
                }
            }
            ?>
        </tbody>
        <tfoot>
            <tr>
                <td>
                    <p>Cheque Amount</p><input type="text" class="form-control" name="totl_chqe_amnt" id="totl_chqe_amnt" readonly value="<?php echo $totl_chqe_amnt; ?>">
                </td>
                <td>
                    <p>Already Request Amount</p><input type="text" class="form-control" name="totl_used_amt" id="totl_used_amt" readonly value="<?php echo $used_amnt; ?>">
                </td>
                <td>
                    <p>Remaining Cheque Amount</p><input type="text" class="form-control" name="remen_chqe_amt" id="remen_chqe_amt" readonly value="<?php echo $remain_amnt; ?>">
                </td>
                <!-- <td colspan="4">
						<div style="float: right;"><p>Total</p><input type="text" name="ttleamnt" id="ttleamnt" readonly ></div>
					</td> -->
            </tr>
        </tfoot>
    </table>
</div>
<script>
    function ttlamnt() {
        var getdata = 0;
        $(".calalamnt").each(function() {
            getdata += +$(this).val();
        });
        var getdata = getdata.toFixed(2);
        $("#ttleamnt").val(getdata);
    }
</script>
<script>
    //--Get sub Project
    function get_subProject(str) {
        //var prjnm = $('#prjnm' + str).val();
        var prjnm = $('#prjnm').val();
        var suplr_pty = "";
        var org = "";

        <?php
        if (isset($_GET['suplr_pty'])) {
            echo "suplr_pty = '" . $_GET['suplr_pty'] . "';";
            echo "org = '" . ($orgnsn ?? '') . "';";
        } elseif (isset($_GET['edit_suplr_pty']) && isset($_GET['edit_id'])) {
            echo "suplr_pty = '" . $_GET['edit_suplr_pty'] . "';";
            echo "org = '" . ($orgnsn ?? '') . "';";
        }
        ?>

        if (prjnm !== '' && suplr_pty !== '') {
            $.ajax({
                url: "Get_subProject_vendor.php",
                type: 'POST',
                data: {
                    prjj: prjnm,
                    supl: suplr_pty,
                    org: org
                },
                success: function(response) {
                    $('#subprjId' + str).html(response);
                    resetRelatedFields(str); // Call function to reset other fields
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error:", error);
                    console.log("XHR Response:", xhr.responseText);
                }
            });
        } else {
            resetAllFields(str); // Call function to reset everything when no project is selected
        }
    }

    //--Get PO Details
    function get_PoDtls(str) {
        //var prjnm     = $('#prjnm'+str).val();
        var prjnm = $('#prjnm').val();
        var subprjId = $('#subprjId' + str).val();
        var suplr_pty = "";
        var org = "";
        <?php
        if (isset($_GET['suplr_pty'])) {
            echo "suplr_pty = '" . $_GET['suplr_pty'] . "';";
            echo "org = '" . ($orgnsn ?? '') . "';";
        } elseif (isset($_GET['edit_suplr_pty']) && isset($_GET['edit_id'])) {
            echo "suplr_pty = '" . $_GET['edit_suplr_pty'] . "';";
            echo "org = '" . ($orgnsn ?? '') . "';";
        }
        ?>
        //if( prjnm != '' && suplr_pty != '' && subprjId!=''){
        if (subprjId != '') {
            $.ajax({
                url: "get_jo.php",
                data: {
                    prjj: prjnm,
                    subprjId: subprjId,
                    supl: suplr_pty,
                    org: org
                },
                type: 'POST',
                success: function(response) {
                    var resp = $.trim(response);
                    $('#po' + str).html(resp);
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error:", error);
                    console.log("XHR Response:", xhr.responseText);
                }
            })
        } else {
            resetRelatedFields(str); // Call function to reset other fields
            //$('#ttleamnt").val('');
        }
    }

    //--Get PO Amount Details
    function get_PoAmount_Dtls(str) {
        //var prjnm     = $('#prjnm'+str).val();
        var prjnm = $('#prjnm').val();
        var subprjId = $('#subprjId' + str).val();
        var po_num = $('#po' + str).val();
        var suplr_pty = "";
        var org = "";
        var edit_id = "";
        <?php
        if (isset($_GET['suplr_pty']) && !empty($_GET['suplr_pty'])) {
            echo "suplr_pty = '" . $_GET['suplr_pty'] . "';";
            echo "org = '" . ($orgnsn ?? '') . "';";
        } elseif (isset($_GET['edit_suplr_pty']) && (isset($_GET['edit_id']) && !empty($_GET['edit_id']))) {
            echo "suplr_pty = '" . $_GET['edit_suplr_pty'] . "';";
            echo "org = '" . ($orgnsn ?? '') . "';";
            echo "edit_id = '" . $_GET['edit_id'] . "';";
        }
        ?>
        if (prjnm != '' && subprjId != '' && po_num != '') {
            ;
            //if(po_num != ''){
            var requestData = {
                action: "get_po_usedamnt",
                po_num: po_num,
                prj_id: prjnm,
                subprjId: subprjId,
                party_nm: suplr_pty,
                org: org
            };

            if (edit_id !== "") {
                requestData.edit_id = edit_id;
            }
            $.ajax({
                url: "get_jo_amntdtls.php",
                type: 'POST',
                data: requestData,
                success: function(response) {
                    var resp = $.trim(response);

                    if (resp.includes("*")) {
                        var orderinfo = resp.split("*");
                        console.log("Parsed Data:", orderinfo);

                        $('#totl_po_amnt' + str).val(orderinfo[0]);
                        $("#totl_chqe_amnt").val(orderinfo[0]);
                        $('#prj_po_order_pounid' + str).val(orderinfo[1]);
                        $('#totl_used_amt').val(orderinfo[2]);
                        $('#remen_chqe_amt').val(orderinfo[0] - orderinfo[2]);
                        ttlamnt();
                    } else {
                        console.error("Invalid response format:", resp);
                    }
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error:", error);
                    console.log("XHR Response:", xhr.responseText);
                }
            });
        } else {
            $('#totl_po_amnt' + str).val('');
            $('#prj_po_order_pounid' + str).val('');
            $('#totl_chqe_amnt').val('');
            $('#totl_used_amt').val('');
            $('#remen_chqe_amt').val('');
            //$('#ttleamnt").val('');
        }
    }
</script>
<script>
    $(document).ready(function() {
        ttlamnt();
    });

    // Function to reset all related fields when project changes
    function resetRelatedFields(str) {
        $('#po' + str).html('<option value="">--- Select PO ---</option>');
        $('#totl_po_amnt' + str).val('');
        $('#prj_po_order_pounid' + str).val('');
        $('#totl_chqe_amnt').val('');
        $('#totl_used_amt').val('');
        $('#remen_chqe_amt').val('');
    }

    // Function to reset everything when no project is selected
    function resetAllFields(str) {
        $('#subprjId' + str).html('<option value="">--Select Sub Project--</option>');
        resetRelatedFields(str);
    }
</script>