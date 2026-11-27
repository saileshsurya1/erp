<?php require_once('../../../auth.php'); ?>
<?php require_once('../../../config.php'); ?>
<?php
$perpose = $_REQUEST['purpose'];



if ($perpose == '1') { ?>
    <option value="">-- Select Supplier --</option>
    <?php
    $sql_fetchs = mysqli_query($con, "SELECT * FROM prj_supplier where status='1' AND sup_status = '1' order by supplier_name");

    while ($rowm = mysqli_fetch_object($sql_fetchs)) {
        $sid = $rowm->id;
        $supplier_name = $rowm->supplier_name;

        //for edit part
        if ($_REQUEST['rcrdid'] != '') {
            $supp_select = ($party_id == $sid) ? 'selected' : '';
        }

    ?>

        <option value="<?php echo $sid; ?>" <?php echo $supp_select; ?>><?php echo $supplier_name; ?></option>
    <?php
    }
}

if ($perpose == '8') { ?>
    <option value="">-- Select Vendor --</option>
    <?php
    $sql_fetchs = mysqli_query($con, "SELECT * FROM prj_vendor where status='1' AND vendor_status = '1' order by vendor_name");

    while ($rowm = mysqli_fetch_object($sql_fetchs)) {
        $vid = $rowm->id;
        $vendor_name = $rowm->vendor_name;

        //for edit part
        if ($_REQUEST['rcrdid'] != '') {
            $vend_select = ($party_id == $vid) ? 'selected' : '';
        }

    ?>

        <option value="<?php echo $vid; ?>" <?php echo $vend_select; ?>><?php echo $vendor_name; ?></option>
<?php

    }
}




?>
</select>