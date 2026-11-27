<?php 
    require_once('../../auth.php'); 
    require_once('../../authadmin.php'); // Set This Page For Only Admin Accessible
    require_once('../../config.php');     
    include('mng_loc_count_fuction.php'); 
    include_once('../../approvalmatrixfunction.php');
    include_once('../../workflownotif.php');
    require_once '../../new_header.php'; 
?>

<?php
    if(isset($_POST['banknm'])) // Add query
    {
        $bnkname = mysqli_real_escape_string($con,$_POST['bnkname']);
        $created_by= $_SESSION['ERP_SESS_ID'];
        $created_on = date('Y-m-d H:i:s');
        $result = mysqli_query($con, "SELECT * FROM `fin_bankname`  WHERE bankname LIKE '%$bnkname%'");
        if ((mysqli_num_rows($result)) > 0 ) {
            $existmsg = "Bank Name Already Exists.";
        }else{
            $query="INSERT INTO `fin_bankname` (`bankname`, `created_by`, `created_on`, `status`) VALUES ('$bnkname','$created_by','$created_on','1')";
        
            $sql = mysqli_query($con , $query);
            if($sql) { 
            
            $msg="Bank Name Added Successfully."; 
            
            }
            else{
            
             $msg="Bank Name Can NOt Added Successfully.";  
            
            }
        }
    }
    ?>
<?php 
    if(isset($_POST['upbanknm'])) // Update query
    {
        $id = $_GET['id'];
        $bnkname = $_POST['bnkname'];
        
        $up="UPDATE `fin_bankname` SET `bankname`='$bnkname' WHERE `id`=".$id;
        
        $upsql = mysqli_query($con , $up);
        
        if($upsql) { 
        
        $msg="Bank Name Updated Successfully."; 
        
        }
        else{
           $msg="Bank Name Can Not Updated Successfully.";  
        }
    
    }
    ?>
<?php
    if(isset($_GET['id'])) // Fetch query w.r.t `id` 
    {
        $id = $_GET['id'];
        $fetch = mysqli_query($con,"SELECT * FROM `fin_bankname` where `id`=".$id);
        $row = mysqli_fetch_array($fetch);
    }
    ?>

        <script>
            $(document).ready(function() { 
              startclock ();
            });
        </script>
        <script>
            // Form Validation
            $(document).ready(function(){
                $("#banknm").click(function(){
                    var bnknm = $("#bnkname").val();
                    var letters = /^[A-Za-z]+$/;
                    // Checking for Blank Fields.
                    if(bnknm ==''){
                        $("#bnknamemsg").html("! Enter the Bank Name");
                        $("#errorbnkname").show().delay(6000).fadeOut();
                        $('#bnkname').css("border","1px solid #ec1313");
                        $('#bnkname').focus();
                        return false;
                    }else if(!bnknm.match(letters)){
                        $("#bnknamemsg").html("! Please input alphabet characters only");
                        $("#errorbnkname").show().delay(6000).fadeOut();
                        $('#bnkname').css("border","1px solid #ec1313");
                        $('#bnkname').focus();
                        return false;
                    }else {
                        return true;
                    }
            
                });
            });
            $(function() {
                $("#bnkname").autocomplete({
                    source: "<?php echo SITE_URL; ?>/basic/master_fin/fetchbankData.php",
                    select: function( event, ui ) {
                        $("#bnkname").val(ui.item.id);
                    }
                });
            });
        </script>
   
        <div id="page-wrapper">
            <section class="top-sec">
                <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                            <h4 class="m-1"><?php if(isset($_GET['id'])) { echo "Update Bank Name:"; } else { echo "Add Bank Name" ;} ?></h4>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                            <div class="list_icon text-right mt-1">
                                <a href="mng_bankname.php"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                </div>
                <div><?php echo $msg; ?></div>
                <!-- /.row -->
                <div class="row"> 
                    <!-- Body Starts Here -->
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="panel panel-default">
                            <div class="panel-body p-1">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <div id="message">
                                            <?php
                                            if (!empty($msg)) {
                                                echo "<p style='color: " . ($sql ? 'green' : 'red') . ";'><strong>$msg</strong></p>";
                                            }
                                            ?>
                                        </div>
                                    <form name="form" id="userForm" class="forms-sample" enctype="multipart/form-data">
                                
                                        <!-- START OF Bank DETAILS -->
                                        <fieldset style="margin-left: 10px;">
                                        <legend><h5><b style="color: #752c2c;">&nbsp;</b></h5></legend>
                                            <div class="col-lg-12">
                                                <div class="col-lg-4 col-md-6 col-sm-4">
                                                    <div class="form-group">
                                                
                                                        <input type="hidden" id="action" name="action" value="<?php if(isset($_GET['id'])) { echo "updatesbmt"; } else { echo "usrsbmt";} ?>">

                                                        <div class="form-group">
                                                            <label for="bnkname">Bank Name</label>
                                                            <input type="text" class="form-control" name="bnkname" id="bnkname" placeholder="Enter Bank Name" autocomplete="off" value="<?php echo $row['bankname'];  ?>">
                                                        
                                                            <span id="bankname-error" class="error-message" style="color: red;"></span>
                                                                <div class="col-md-12" id="errororg_id" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 12px;" id="bnk_idmsg"></strong>
                                                                </div>
                                                        </div>
                                                    </div>
                                                </div>
                                        
                                                                        
                                                        <?php
                                                            if(isset($_GET['id'])){
                                                            // echo $_GET['id'];
                                                                echo '<input type="button" class="btn btn-success mr-2" value="UPDATE" style="float:right;" onclick="editvalidatefunction();">';
                                                            } else {
                                                                echo '<input type="button" class="btn btn-success mr-2" value="ADD" style="float:right;" onclick="validatefunction();">';
                                                            }
                                                        ?>
                                                            </fieldset>
                                                                            
                                                    <!-- END OF DEPARTMENT DETAILS -->
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                        <p style="padding-top:20px;">&nbsp;</p>
                </div>
            </section>   
        </div>
            <!-- /#page-wrapper -->
        <?php
            require_once('../../new_footer.php');
        ?>
       