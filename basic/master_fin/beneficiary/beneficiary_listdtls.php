<?php
    require_once('../../auth.php');
    require_once('../../config.php'); 
    require_once('../../new_header.php');
?>
<!-- 
::Page Nomenclature::

# Module Name: RESCO Module 
# Page Name: add_material_detail.php 
# About Page: Beneficiary List details
# Creation By: Puja Verma 
# Creation Date: 2022-07-04
# Modification By: PUJA VERMA
# Modification Date: 2023-10-04
# Database Tables: fin_beneficiary_accuntdtls, fin_grouping_subtype, prj_supplier, prj_vendor, prj_transport, mstr_emp 
-->
<title>Beneficiary List Details : Suryam Group</title>

<?php
$sessionid = $_SESSION['ERP_SESS_ID']; 
$fst_stgapl_admin = array("43"); //43=samarendra sangram sir 
$scnd_stgapl_admin = array("1","42","12"); // 1= KK Sir, 42=babita maam, 12-akhilesh sir 
/////////////////get id //////////////////////////
$sbtyp_id = $_GET['btyp_id'];
$bnm_id = $_GET['bnm_id']; 
$created_at = date('Y-m-d H:i:s');
$ip_address = $_SERVER['REMOTE_ADDR'];
?>
<?php 
if (isset($_GET['actid'])) {
    $actid = $_GET['actid'];
    $status = $_GET['status'];
    if($status =='1'){
        $inactvequry = mysqli_query($con,"UPDATE `fin_beneficiary_accuntdtls` SET `status`='$status', primry_ac_stus='0' WHERE `id`='$actid'");
        if($inactvequry){
            $insertHistory = mysqli_query($con, "INSERT INTO `beneficiary_primary_history` (`bene_id`, `created_by`, `created_at`,`ipaddress`,`remark`) VALUES ('$actid', '$sessionid', '$created_at','$ip_address','Beneficiary Account Activated')");
            header("location:beneficiary_listdtls.php?btyp_id=$sbtyp_id&bnm_id=$bnm_id");
           
        }
    }
    if($status =='0'){
        $actqry = mysqli_query($con,"UPDATE `fin_beneficiary_accuntdtls` SET `status`='$status', primry_ac_stus='0' WHERE `id`='$actid'");
        if($actqry){
            $insertHistory = mysqli_query($con, "INSERT INTO `beneficiary_primary_history` (`bene_id`, `created_by`, `created_at`,`ipaddress`,`remark`) VALUES ('$actid', '$sessionid', '$created_at','$ip_address','Beneficiary Account Deactivated')");
            header("location:beneficiary_listdtls.php?btyp_id=$sbtyp_id&bnm_id=$bnm_id");
            
        }
    }
}
?>
<?php
if (isset($_GET['selectValueBox'])) {
    $primry_ac_id = $_GET['selectValueBox'];
    $created_at = date('Y-m-d H:i:s');
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $get = mysqli_query($con, "SELECT primry_ac_stus FROM `fin_beneficiary_accuntdtls` WHERE status='1' AND subtype='$sbtyp_id' AND beneficiary_nm='$bnm_id' AND apvl_status='1' AND entry_stats='1' ");
    while ($ftch = $get->fetch_object()){
        $primry_ac_stus = $ftch->primry_ac_stus;
        if($primry_ac_stus == '1'){
           $qury1 = mysqli_query($con,"UPDATE `fin_beneficiary_accuntdtls` SET `primry_ac_stus`='0' WHERE subtype='$sbtyp_id' AND beneficiary_nm='$bnm_id'");
           $qury = mysqli_query($con,"UPDATE `fin_beneficiary_accuntdtls` SET `primry_ac_stus`='1' WHERE `id`='$primry_ac_id'");  
        }
        if($primry_ac_stus == '0'){
            $qury = mysqli_query($con,"UPDATE `fin_beneficiary_accuntdtls` SET `primry_ac_stus`='1' WHERE `id`='$primry_ac_id'");
        }
        $insertHistory = mysqli_query($con, "INSERT INTO `beneficiary_primary_history` (`bene_id`, `created_by`, `created_at`,`ipaddress`,`remark`) VALUES ('$primry_ac_id', '$sessionid', '$created_at','$ip_address','Primary Account Setup')");
        
    }
    if($qury){
        header("location:beneficiary_listdtls.php?btyp_id=$sbtyp_id&bnm_id=$bnm_id");
        //$msg = "<p style='color:#1578a5;'><strong>Successfully Added </strong></p>";
    }
}

?>


    <script>
        $(document).ready(function(){
            $('#dlrtbl1').DataTable({
                "pagingType": "simple_numbers"
            });
        });
    </script>
    <script>
        function saveToDatabase() {
            var selectValue = $('#primry_ac').val();
            //alert(selectValue);
            // post to php script
            $.ajax({
                url: "beneficiary_listdtls.php?btyp_id=<?php echo $sbtyp_id;?>&bnm_id=<?php echo $bnm_id;?>",
                data: {selectValueBox: selectValue },
                type: 'GET',
                success:function(data){
                    alert('Are you Sure Want To Set Primary A/C ?');
                    window.location = "beneficiary_listdtls.php?btyp_id=<?php echo $sbtyp_id;?>&bnm_id=<?php echo $bnm_id;?>";
                }
            });
        }
    </script>
    <div id="page-wrapper">
        <section class="top-sec" id="pageContent">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h4 class="alert-success p-3">Beneficiary List Details
                        <span class="float-right list_icon mt-1">
                            <a href="#" onclick="javascript:location.href='beneficiary_list.php'"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                        </span>
                    </h4>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel panel-default">
                        <div class="panel-heading clearfix">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <label>Beneficiary Type:</label> 
                                <?php 
                                $bneficrytype = mysqli_query($con,"SELECT subtypenm FROM `fin_grouping_subtype` WHERE id='$sbtyp_id' ");
                                    $ftch_ben_styp = mysqli_fetch_object($bneficrytype);
                                    echo $ftch_ben_styp->subtypenm;
                               ?>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <label>Beneficiary Name:</label> 
                                <?php
                                $sql = mysqli_query($con,"SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$sbtyp_id'");
                                $res = mysqli_fetch_object($sql);
                                $lnkwith=$res->lnkwith;
                                $col_nm=$res->col_nm;

                                $gtbnficiary = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$bnm_id'");
                                $fthbnficiary = mysqli_fetch_object($gtbnficiary);
                                echo $fthbnficiary->$col_nm; 
                               ?>
                            </div>
                            <?php  
                            if(in_array($sessionid, $fst_stgapl_admin) || in_array($sessionid, $scnd_stgapl_admin)){ 
                                ?>
                                <div class="col-lg-1">
                                    <label for="primry_ac">Primary A/C:</label>
                                </div>
                                <div class="col-lg-4 col-md-3 col-sm-6 col-xs-12 form-group">
                                    <select class="form-control" name="primry_ac" id="primry_ac" onchange="saveToDatabase();">
                                        <?php
                                        $getprimry_ac = mysqli_query($con, "SELECT `id`,`account_no` FROM `fin_beneficiary_accuntdtls` WHERE `entry_stats`='1' AND `status`='1' AND `apvl_status`='1' AND subtype='$sbtyp_id' AND beneficiary_nm='$bnm_id' ORDER BY account_no ASC");
                                        echo "<option value=''>-- Select Primary A/C --</option>";
                                        while ($fthprimry = mysqli_fetch_object($getprimry_ac)) {
                                            echo "<option value='".$fthprimry->id."'>".$fthprimry->account_no."</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                                <?php
                            }
                            ?>
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table id="dlrtbl1" class="table table-striped table-hover table-bordered" width="100%">
                                    <thead> 
                                        <tr> 
                                            <th>Sl.No.</th>
                                            <th>Account Type</th>
                                            <th>Account Number</th>
                                            <th>Bank Name</th>
                                            <th>IFSC/SWIFT Code</th>
                                            <th>Branch Name</th>
                                            <th>Status</th>
                                            <th>Primary A/C</th>
                                            <th>View</th>
                                        </tr> 
                                    </thead> 
                                    <tbody>
                                    <?php
                                    $result = mysqli_query($con,"SELECT * FROM `fin_beneficiary_accuntdtls` WHERE subtype='$sbtyp_id' AND beneficiary_nm='$bnm_id' AND `entry_stats`='1' AND `apvl_status`='1' ORDER BY id DESC");
                                    if($result->num_rows > 0){
                                        $i= 0;
                                        while($fetch=$result->fetch_object()){ 
                                            $i++;
                                            $id=$fetch->id;
                                            $accunt_type = $fetch->accunt_type; 
                                            $account_no = $fetch->account_no;
                                            $banknm = $fetch->banknm;
                                            $branchnam = $fetch->branchnam;
                                            $status = $fetch->status;
                                            $primry_ac_stus = $fetch->primry_ac_stus;

                                            //==IFSC/Swift Code
                                            if($fetch->accunt_type == 'Domestic')$code = $fetch->domtic_ifsc;
                                            if($fetch->accunt_type == 'International')$code =$fetch->swift_code;
                                            ?>
                                            <tr>
                                                <td><?php  echo $i; ?></td>
                                                <td><?php echo $accunt_type; ?></td>
                                                <td><?php echo $account_no; ?></td>
                                                <td><?php echo $banknm; ?></td>
                                                <td><?php echo $code;?></td>
                                                <td><?php echo $branchnam; ?></td>
                                                <td>
                                                    <?php  
                                                    if(in_array($sessionid, $fst_stgapl_admin) || in_array($sessionid, $scnd_stgapl_admin)){
                                                        if($fetch->status == '1'){ 
                                                            ?>
                                                            <a href="beneficiary_listdtls.php?btyp_id=<?php echo $sbtyp_id;?>&bnm_id=<?php echo $bnm_id;?>&actid=<?php echo $id;?>&status=0 " class="btn btn-success btn-xs" onclick="return confirm('Are you Sure To Inactive')">Active</a>
                                                           <?php
                                                        }else{ 
                                                            ?>
                                                            <a href="beneficiary_listdtls.php?btyp_id=<?php echo $sbtyp_id;?>&bnm_id=<?php echo $bnm_id;?>&actid=<?php echo $id;?>&status=1 " class="btn btn-danger btn-xs" onclick="return confirm('Are you Sure To Active')">Inactive</a>    
                                                            <?php 
                                                        } 
                                                    }else{ 
                                                        if($status == '1'){ 
                                                            ?>
                                                            <button class="btn btn-success btn-xs">Active</button>
                                                            <?php 
                                                        } else{ 
                                                            ?>
                                                            <button class="btn btn-danger btn-xs">Inactive</button>
                                                           <?php  
                                                        } 
                                                    }
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php
                                                    if($primry_ac_stus == '1')echo "<b style='color:blue'>Primary Account</b>"; 
                                                    ?>
                                                </td>
                                                <td>
                                                  <a href="view_beneficiary_listdtls.php?id=<?php echo $id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                </td>
                                            </tr>
                                            <?php
                                         }
                                    }
                                    ?>
                                    </tbody>
                                </table>
                            </div>
                            <!-- /.table-responsive -->
                        </div>
                        <!-- /.panel-body -->
                    </div>
                </div>
            </div>
        </section>
    </div>
    <!-- /#page-wrapper -->
    <?php require_once('../../new_footer.php'); ?>
        

