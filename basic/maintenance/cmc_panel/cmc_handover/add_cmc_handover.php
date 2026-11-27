<?php
    require_once('../../../auth.php');
    require_once('../../../config.php');
    require_once('../../../new_header.php'); //-  for header 
    include_once('../../../workflownotif.php');  // Workflow Notification 
    include_once('../../../approvalmatrixfunction.php'); // dynamic approval
    include_once "../../../erp_reports/all_activity/function.php";

  
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
    $deptid = getdeptid($con, $sessionid); //- department id
    $created_on = date('Y-m-d H:i:s');
?>
<title>CMC Handover Raise</title>

<?php
    if(isset($_POST['itemsbmt'])){
        // echo'<pre>';print_r($_POST);echo '</pre>';exit;
        $project = $_POST['project'];
        $sub_project = $_POST['sub_project'];
        $fetch_uniqueid = date("Ymdhis");

        $sql = "INSERT INTO `main_prj`(`project`,`sub_project`,`unique_id`, `status`, `created_on`) VALUES ('$project', '$sub_project','$fetch_uniqueid','1','$created_on')";
        $sql_qry = mysqli_query($con,$sql);
        if($sql_qry){
            $last_id = mysqli_insert_id($con);

            $check = $_POST['chkbox_ind'];
            $total = count($check);
            $prj_details_insert = true; //  initialize so final check doesn't warn if $total is 0

            for($i = 0; $i < $total; $i++) { 
                if(isset($_POST['chkbox_ind'][$i])){
                    $chk = $_POST['chkbox_ind'][$i];
                    $state = $_POST['state'.$chk];
                    $dist = $_POST['dist'.$chk];
                    $block = $_POST['block'.$chk];
                    $gp = $_POST['gp'.$chk];
                    $vill = $_POST['vill'.$chk];
                    $habitat = $_POST['habitat'.$chk];
                    $unit_no = $_POST['qty'.$chk];
                    $comp_unit = $_POST['comp_unit'.$chk];
                    $raise_unit =$_POST['raise_unit'.$chk];
                    $tostal = isset($_FILES['file_att'.$chk]['name']) ? count($_FILES['file_att'.$chk]['name']) : 0;
                    $filepath = array();   //reset per checkbox item instead of relying on unset at end

                    for( $x=0 ; $x < $tostal ; $x++ ) {
                        $fname8 = pathinfo($_FILES['file_att'.$chk]['name'][$x], PATHINFO_FILENAME);
                        $exn8 = pathinfo($_FILES['file_att'.$chk]['name'][$x], PATHINFO_EXTENSION); // Returns extention without Filename   jpg
                        if($_FILES['file_att'.$chk]['name'][$x]==''){ // Returns Filename without extention  a)
                            $docs8 =  '';

                        }else{
                            $docs8 = $fname8.'-'.time().'.'.$exn8;

                        }
                        $target = "../att_doc/";
                        $target = $target . $docs8;
                        $pic=($_FILES['file_att'.$chk]['name'][$x]);
                        if(move_uploaded_file($_FILES['file_att'.$chk]['tmp_name'][$x], $target)) {
                            //Tells you if its all ok
                            echo "The file ". basename( $_FILES['file_att'.$chk]['name'][$x]). " has been uploaded, and your information has been added to the directory";
                        } else {
                            //Gives and error if its not
                            echo "Sorry, there was a problem uploading your file.";
                        }
                        $filepath[]= $docs8;
                    }
                    $file_name = implode(",",$filepath);

                    $prj_details_insert = mysqli_query($con,"INSERT INTO `main_prj_details` (`p_id`,`chk_box`,`state`,`dist`,`block`, `gp`,`vill`, `habitat`,`unit_no`,`complet_unit`,`unique_id`,`raise_unit`,`comp_cert`,`approve_status`,`status`,`date`) VALUES ('$last_id','$chk','$state','$dist','$block','$gp','$vill','$habitat','$unit_no','$comp_unit','$fetch_uniqueid','$raise_unit','$file_name','0','1','$created_on')");
                    unset($filepath);
                }
            }
            
        
            $module ="Project";
            $sub_module = "CMC Handover"; 
            $sub_sub_module = "";
            $sub_sub_module2 = ""; 
            $sts_dtls = "Raised"; // put action status details
            $module_dtls = "maintenance/cmc_panel/cmc_handover/cmc_handover_dlts.php?pid=$project&sub_id=$sub_project";
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

             
    
            if ($prj_details_insert && $sql_qry) {
                echo '<script>  alert("CMC Handover is successful");
                location.href="add_cmc_handover.php" </script>';
            } else {
                echo '<script>  alert("Unsuccessfull in handover...retry again");
                 </script>';
            }
        
        }
    }
?>

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="alert-success my-1 p-1 text-center">CMC Handover
                    <span class="pull-right">
                        <a href="handover_list.php"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-body p-1">
                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" onsubmit="return validateForm()">
                            <div class="form-row">
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="project">Project Name :<span class="text-danger"> *</span></label>
                                        <select name="project" id="project" class="form-control select2">
                                            <option>--Select Project--</option>
                                            <?php
                                                $getprj = mysqli_query($con, "SELECT id,pname FROM `prj_project` WHERE `status`='1'");

                                                while ($ftch_prj = $getprj->fetch_object()) {
                                                    echo "<option value='" . $ftch_prj->id . "'>" . $ftch_prj->pname. "</option>";
                                                }
                                            ?>
                                        </select>
                                        <div class="col-md-12" id="errorprj" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 14px;" id="prjmsg"></strong>
                                        </div>
                                    </div> 
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group" id="sub">
                                        <label for="sprj">Subproject Name :<span class="text-danger"> *</span></label>
                                        <select name="sprj" id="sprj" class="form-control select2">
                                            <option>--Select SubProject --</option>
                                        </select>
                                        <div class="col-md-12" id="errorsprj" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 14px;" id="sprjmsg"></strong>
                                        </div>
                                    </div>
                                </div>
                                
                            </div> 
                            <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                                <div id="cmc_table"></div>
                            </div>                       
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once('../../../new_footer.php'); ?>
<script>
    $(document).ready(function(){
        $("#project").change(function(){
            var project = $("#project").val();
            if(project != ''){
                $.ajax({
                    url:"handover_subproject.php",
                    data:{s_id:project},
                    type:'POST',
                    success:function(data) {
                        var sd = $.trim(data);
                        $("#sub").html(sd);
                        // $('#sprj').html(data);
                    }
                });
            }
        });
    });
</script>