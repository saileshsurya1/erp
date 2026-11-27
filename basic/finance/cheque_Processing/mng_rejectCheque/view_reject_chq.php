<?php 
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../workflownotif.php');  // Workflow Notification
    include_once('../../../approvalmatrixfunction.php'); /// dynamic approval
    require_once('../../../new_header.php');
    date_default_timezone_set("Asia/Calcutta"); //- for time zone 

    //======================================================================================
    # Module Name: Finance Module
    # Page Name  : view_reject_chq.php
    # About Page : This page is used for Reject Cheque Details.
    # Creation By: Puja Verma
    # Creation Date: 16-06-2025
    # Modification Date: 
    # Linked Page(s): view_reject_chq_pdf.php,view_reject_chq_excel.php
    # Database Tables: chq_rejectdtls,chq_bkentry, chq_rejectdtls_history, fin_bankname, mstr_emp, prj_organisation, fin_bank etc
    //======================================================================================

?>
    <title> View Reject Cheque Details : Suryam Group</title>
<?php
    $menulink_url = 'finance/cheque_Processing/mng_rejectCheque/reject_chq_Apvr_list.php';
    $menuid       = getMenuById($con,$menulink_url);// provide menu id
    $sessionid    = $_SESSION['ERP_SESS_ID'];
   
    $id           = $_GET['id'];
    
    //------------Retrive all data------------
    $query = mysqli_query($con, "SELECT x.*,a.`bankname`,m.`fullname` AS createdbyNm, o.`organisation` AS orgName, b.accnum, cbk.`chkbk_no`,cbkN.no_ofchq AS cheque_Number FROM `chq_rejectdtls` x
        LEFT JOIN `fin_bankname` a ON x.`bankname`=a.`id`
        LEFT JOIN `mstr_emp` m ON x.`createdby`=m.`id`
        LEFT JOIN `prj_organisation` o ON x.`orgnm`=o.`id`
        LEFT JOIN `chq_bkentry` cbk ON x.`chqbk_no`=cbk.`id`
        LEFT JOIN `chq_bkno_list` cbkN ON x.`chq_no`=cbkN.`id`
        LEFT JOIN `fin_bank` b ON x.`bank_acno`=b.`id` WHERE x.`status`='1' AND x.id= '$id' " );

    $fetch = mysqli_fetch_object($query);
    $main_id       = $fetch->id;
    $orgId         = $fetch->orgnm;
    $orgName       = $fetch->orgName;
    $bankname      = $fetch->bankname;
    $accNum        = $fetch->accnum;
    $chqbk_no      = $fetch->chkbk_no;
    $cheque_Number = $fetch->cheque_Number;
    $totl_chqNo    = $fetch->leaf_no;
    $chqkno_1st    = $fetch->chqkno_1st;
    $lstchqno      = $fetch->lstchqno;
    $issudate      = ($fetch->issudate !='') ? date('d-m-Y',strtotime($fetch->issudate)) :'';
    
    $create_on     = ($fetch->create_on != '') ? date('d-m-Y H:i:s', strtotime($fetch->create_on)) : '';
    $createdbyNm1  = $fetch->createdbyNm;
    $createdby     = $fetch->createdby;
    $apvlstatus    = $fetch->apvlstatus;
    $stage_no      = $fetch->stage_no;
    $atach_img     = $fetch->atach_img;
    
    $prj_id        = '';
    $subprj_id     = '';
    $reqamount     = '';
    $deptid        = getdeptid($con, $createdby); //- department id 
    $createdbyNm   = getAllemployeedetails($con, $createdby); 

    //- status with
    $main_id_name      = "id";
    $histrytable       = "chq_rejectdtls_history"; //- history table 
    $history_fornid    = "chq_reject_id";
    $histry_apvlid     = "aprvr_id"; //= history table aproval_status by id
    $histry_act_status = 'approval_status'; //= history table where aproval_status status store
    $histry_remrk      = "remarks"; //history table 
    $stagenocol        = "history_stage_no"; //- history table stage no
    
?>

    <style>
        /* Highlight the input fields that have errors */
        .error {
            border: 2px solid red;
        }

        /* Style the error message */
        .error-message {
            color: red;
            font-size: 12px;
            margin-top: 5px;
        }
    </style>
    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h4 class="alert-success p-3 text-center">View Reject Cheque Details 
                        <span class="float-right list_icon mt-1">
                            <a href="#" onclick="javascript:location.href = document.referrer; return false;"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                        </span>
                    </h4> 
                </div>
            </div> 
            <div class="row">   
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="panel-body p-2">
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class=" col-lg-3 col-md-3 col-sm-3 col-xs-12 panel-title pull-right p-0">
                                <div class="list_icon text-right mr-1">
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="get_excelpdf(1)" id="datapdfformat" title="" data-original-title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="get_excelpdf(2)" title="" data-original-title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                </div>
                            </div>
                            <h5 class="fw-bolder border-bottom" style="color:rgb(185, 14, 98);">Basic:</h5>
                        </div>
                        
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Organization : </label>
                                    <?php echo $orgName; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Bank Name :</label>
                                    <?php echo $bankname; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Bank A/C Number : </label>
                                    <?php echo $accNum; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Cheque Book Number :</label>
                                    <?php echo $chqbk_no; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Cheque Number :</label>
                                    <?php echo $cheque_Number; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Date Of Issue :</label>
                                    <?php echo $issudate; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Number Of Leafs : </label>
                                    <?php echo $totl_chqNo; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>1st Cheque Number :</label>
                                    <?php echo $chqkno_1st;?>
                                </div>
                            </div>
                            
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Last Cheque Number :</label>
                                    <?php echo $lstchqno; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Raise By :</label>
                                    <?php echo $createdbyNm;?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label> Raise Date : </label>
                                    <?php echo $create_on; ?>
                                </div>
                            </div>
                        </div>
                        <?php 
                        if($atach_img !=''){ 
                            ?>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Attachment: </label>
                                    <strong>
                                        <?php
                                        $supported_img = array(
                                            'gif','jpeg','jpg','png'
                                        );

                                        $img_file_name = $atach_img;
                                        $ext = strtolower(pathinfo($img_file_name, PATHINFO_EXTENSION)); // Using strtolower to overcome case sensitive
                                        if (in_array($ext, $supported_img)) {
                                            echo '<div class="form-group mb-0" id="imgDiv">
                                            <img src="cheq_reject_attachmt/' . $atach_img . '" class="thumbnail" alt="Image"  width="150" class="thumbnail" height="100" style="margin:0px"></div>';
                                        }else {
                                            echo '<div class="form-group mb-0"><a href="cheq_reject_attachmt/' . $atach_img . '" target="_blank">
                                            <img src="pdf_or_excel.png" width="100" height="100" style="margin:0px"> </a>
                                            </div>';
                                        }
                                        ?>
                                    </strong> 
                                </div>
                            </div>
                            <?php 
                        } 
                        ?>
                        <!---- Approval Trail Start------->
                        <?php
                        $resultapp = mysqli_query($con,"SELECT x.*,y.`fullname` FROM chq_rejectdtls_history x LEFT JOIN mstr_emp y ON y.`id`= x.`aprvr_id` WHERE x.`chq_reject_id`='$id' ORDER BY x.id DESC");
                        if($resultapp->num_rows == 0){
                            ?>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-2">
                                <div class="panel panel-default">
                                    <div class="panel-heading bg-dark">
                                        <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i>Approval Trail:</h5>
                                    </div>
                                    <!-- /.panel-heading -->
                                    <div class="panel-body">
                                        <div class="table-responsive" style="max-height:230px">
                                            <table class="table table-striped table-bordered table-hover" style="overflow-x:auto;">
                                                <thead class="bg-dark" style="position: sticky; top: 0; z-index: 1;">
                                                    <tr class="bg-success">
                                                        <th style="width: 73px;">Sl.NO</th>
                                                        <th>Status</th>
                                                        <th>Action By</th>
                                                        <th>Created Date</th>
                                                        <th>Message</th>
                                                        <th>IP Address</th>
                                                    </tr>
                                                </thead>
                                                <tbody>

                                                    <?php
                                                    if($fetch->aprovalby!=''){
                                                        /* $result = mysqli_query($con,"SELECT `fullname` FROM  mstr_emp WHERE `id`='$fetch->aprovalby' ");
                                                        $ftch_d = mysqli_fetch_object($result);
                                                        $action_by = $ftch_d->fullname; */
                                                        $action_by = getAllemployeedetails($con, $fetch->aprovalby);
                                                    
                                                        if ($apvlstatus == '1') {
                                                            $status     = "Approved";
                                                            $color      = "green";
                                                            $messageall = $fetch->reason_for;
                                                        }elseif ($apvlstatus == '6') { 
                                                            $status     = "Reject";
                                                            $color      = "red";
                                                            $messageall = $fetch->reason_for;
                                                        } else {
                                                            $status     = "";
                                                            $color      = "black";
                                                            $messageall = '';
                                                        }
                                                        $updated_on = ($fetch->apvl_date !='0000-00-00') ? date('d-m-Y',strtotime($fetch->apvl_date)) :'';
                                                        ?>
                                                        <tr> 
                                                            <td><?php echo '1'; ?></td>
                                                            <td style="color:<?= $color ?>"><b><i><?php echo $status; ?></i></b></td>
                                                            <td><?php echo $action_by;?></td>
                                                            <td><?php echo $updated_on; ?></td>
                                                            <td><?php echo $messageall; ?></td>
                                                            <td><?php echo 'Not Available'; ?></td>
                                                        </tr>
                                                        <?php
                                                    }else{
                                                        echo '<tr><td colspan="6" style="color:red;"><center>Record Not Found</center></td></tr>';
                                                    }
                                                    ?>
                                                    
                                                </tbody>
                                            </table>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                        }else{
                            ?>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-2">
                                <div class="panel panel-default">
                                    <div class="panel-heading bg-dark">
                                        <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i>Approval Trail:</h5>
                                    </div>
                                    <!-- /.panel-heading -->
                                    <div class="panel-body">
                                        <div class="table-responsive" style="max-height:230px">
                                            <table class="table table-striped table-bordered table-hover" style="overflow-x:auto;">
                                                <thead class="bg-dark" style="position: sticky; top: 0; z-index: 1;">
                                                    <tr class="bg-success">
                                                        <th style="width: 73px;">Sl.NO</th>
                                                        <th>Status</th>
                                                        <th>Action By</th>
                                                        <th>Created Date</th>
                                                        <th>Message</th>
                                                        <th>IP Address</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php 
                                                    $i = 1; 
                                                    while ($row = mysqli_fetch_object($resultapp)) {
                                                        $stats        = $row->approval_status;
                                                        $remarks      = $row->remarks;
                                                        $message_all  = $row->msg;
                                                        $updated_on   = ($row->updated_on != '') ? date('d-m-Y H:i:s', strtotime($row->updated_on)) : '';
                                                        $remark_stat  = $remarks;
                                                        $action_by    = getAllemployeedetails($con, $row->aprvr_id);
                                                        ?>
                                                        <tr>
                                                            <td><?php echo $i; ?></td>
                                                            <td><?php echo $remark_stat;?></td>
                                                            <td><?php echo $action_by;?></td>
                                                            <td><?php echo $updated_on; ?></td>
                                                            <td><?php echo $message_all; ?></td>
                                                            <td><?php echo $row->ip_address ? $row->ip_address : 'Not Available'; ?></td>
                                                        </tr>
                                                        <?php
                                                        $i++;
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                        } 
                        ?>
                        <!-----Approval Trail End--------->
                    </div>
                    <!-- /.panel -->
                </div>
                <!--// Body Ends Here -->
            </div>
        </section>
    </div>
    <!-- /#page-wrapper -->
    <?php require_once('../../../new_footer.php'); ?>
    <script>
        $(document).ready(function() {
            ezoom.onInit($('#imgDiv img'), {
                hideControlBtn: false,
                onClose: function(result) {
                    console.log(result);
                },
                onRotate: function(result) {
                    console.log(result);
                },
            });
        });
    </script>
    <script>
        function get_excelpdf(option){
            //alert(option);
            var id= "<?php echo $id;?>";
            if(option ==1){
                var viewAll = 'viewAll';
                window.location.replace("view_reject_chq_pdf.php?action=" + viewAll + "&id=" + id );
            }if(option ==2){
                var viewAll = 'viewAll';
                window.location.replace("view_reject_chq_excel.php?action=" + viewAll + "&id=" + id );
            }  
        }
    </script>
   
    
