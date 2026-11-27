<?php 
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../workflownotif.php');  // Workflow Notification
    include_once('../../../approvalmatrixfunction.php'); /// dynamic approval
    require_once('../../../new_header.php');
    date_default_timezone_set("Asia/Calcutta"); //- for time zone 

    //======================================================================================
    # Module Name: Finance Module
    # Page Name  : view_cheq_bkRegistr.php
    # About Page : This page is used for Cheque Book Register Details.
    # Creation By: Puja Verma
    # Creation Date: 27-05-2025
    # Modification By: puja Verma
    # Modification Date: 
    # Linked Page(s): view_cheq_bkRegistr_pdf.php,view_cheq_bkRegistr_excel.php
    # Database Tables: chq_bkentry, fin_bankname, fin_bankname, mstr_emp, prj_organisation, fin_bank,chqissueentry,fin_payment_entry_chq,fin_payment_entry etc
    //======================================================================================

?>
    <title> View Cheque Book Register Details : Suryam Group</title>
<?php
    $sessionid    = $_SESSION['ERP_SESS_ID'];
    $pdate        = date('Y-m-d');
    $id           = $_GET['id'];
    
    //------------Retrive all data------------
    $query = mysqli_query($con, "SELECT x.*,a.`bankname`,m.`fullname` AS createdbyNm, o.`organisation` AS orgNm, b.accnum FROM `chq_bkentry` x
        LEFT JOIN `fin_bankname` a ON x.`banknm`=a.`id`
        LEFT JOIN `mstr_emp` m ON x.`createdby`=m.`id`
        LEFT JOIN prj_organisation o ON x.`orgs`=o.`id`
        LEFT JOIN `fin_bank` b ON x.`bankacno`=b.`id` WHERE x.`status`='1' AND x.`apvl_status`='1' AND x.id= '$id' " );

    $fetch = mysqli_fetch_object($query);
    $main_id       = $fetch->id;
    $orgId         = $fetch->orgId;
    $orgNm         = $fetch->orgNm;
    $bankname      = $fetch->bankname;
    $accNum        = $fetch->accnum;
    $chqbk_no      = $fetch->chkbk_no;
    $totl_chqNo    = $fetch->no_of_leaf;
    $fst_chqkno    = $fetch->fst_chqkno;
    $lst_chkbkno   = $fetch->lst_chkbkno;
    $issudt        = ($fetch->issudt !='') ? date('d-m-Y',strtotime($fetch->issudt)) :'';
    
    $created_on    = ($fetch->created_on != '') ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '';
    $createdbyNm   = $fetch->createdbyNm;
    $createdby     = $fetch->createdby;
    $apvl_status   = $fetch->apvl_status;
    $stage_no      = $fetch->stage_no;
    
    $prj_id        = '';
    $subprj_id     = '';
    $reqamount     = '';
    $deptid        = getdeptid($con, $createdby); //- department id 
    
    //--total used cheque   
    $usdchq = mysqli_query($con, "SELECT COUNT(x.no_ofchq) as totlusdchq, y.chqno FROM `chq_bkno_list`x LEFT JOIN `chqissueentry` y ON x.id=y.chqno WHERE x.chqbkenty_id='$main_id' AND x.status='4' AND y.approvestatus!='6'");
    if(mysqli_num_rows($usdchq) > 0){
        $ftchchqusd = mysqli_fetch_object($usdchq);
        $totlusdchq = $ftchchqusd->totlusdchq;
    }else{
        $totlusdchq = "0";
    }
    
    //--total remaining cheque   
    $remanchq = mysqli_query($con, "SELECT COUNT(id) as totlrmainchq FROM `chq_bkno_list` WHERE `chq_bkno_list`.chqbkenty_id='$main_id' AND `chq_bkno_list`.status='1' AND NOT EXISTS (SELECT * FROM `chqissueentry` WHERE `chqissueentry`.chqno = `chq_bkno_list`.id AND chqissueentry.approvestatus!='6')");
    if(mysqli_num_rows($remanchq) > 0){
        $ftchreman_chq = mysqli_fetch_object($remanchq);
        $total_remainChq = $ftchreman_chq->totlrmainchq;
    }else{
        $total_remainChq = "0";
    }
    //--total reject cheque  
    $rejctchq = mysqli_query($con, "SELECT COUNT(x.no_ofchq) as totlrjctchq FROM `chq_bkno_list`x WHERE x.chqbkenty_id='$main_id' AND x.status='2' ");
    if(mysqli_num_rows($rejctchq) > 0){
        $ftchrejctchq = mysqli_fetch_object($rejctchq);
        $total_rejctChq = $ftchrejctchq->totlrjctchq;
    }else{
        $total_rejctChq = "0";
    } 
    
    //--toal cheque reject pending
    $rejctchqP = mysqli_query($con, "SELECT COUNT(x.no_ofchq) as totlrjctchq_pending FROM `chq_bkno_list`x WHERE x.chqbkenty_id='$main_id' AND x.status='5' ");
    if(mysqli_num_rows($rejctchqP) > 0){
        $ftchrejctchqP = mysqli_fetch_object($rejctchqP);
        $totlrjctchq_pending = $ftchrejctchqP->totlrjctchq_pending;
    }else{
        $totlrjctchq_pending = "0";
    }
                                    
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

        @media (max-width: 768px) {
            .table-responsive {
                max-height: 300px;
                overflow-x: auto;
                overflow-y: auto;
            }
            table {
                min-width: 800px; /* Forces horizontal scroll on small screens */
            }
        }
    </style>
    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h4 class="alert-success p-3 text-center">View Cheque Book Register Details  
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
                                    <?php echo $orgNm; ?>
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
                                    <label>Date Of Issue :</label>
                                    <?php echo $issudt; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Number Of Leafs : </label>
                                    <?php echo $totl_chqNo; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>1st Cheque Number :</label>
                                    <?php echo $fst_chqkno;?>
                                </div>
                            </div>
                            
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Last Cheque Number :</label>
                                    <?php echo $lst_chkbkno; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Raise By :</label>
                                    <?php echo $createdbyNm;?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label> Raise Date : </label>
                                    <?php echo $created_on; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label> No. Of Cheque Used : </label>
                                    <b style="color:blue;"><?php echo $totlusdchq; ?></b>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label> No. Of Cheque Remaining : </label>
                                    <b style="color:green;"><?php echo $total_remainChq; ?></b>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label> No. Of Cheque Reject (From Reject Cheque Book) : </label>
                                    <b style="color:red;"><?php echo $total_rejctChq; ?></b>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>No. Of Cheque Reject Pending (From Reject Cheque Book): </label>
                                    <b style="color:orange;"><?php echo $totlrjctchq_pending; ?></b>
                                </div>
                        </div>
                        <!---- Cheque book number Trail Start------->
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class="table-responsive" style="max-height:500px; overflow-y:auto; overflow-x:auto;">
                                <table class="table table-striped table-bordered" style="min-width:1000px;">
                                    <thead class="bg-dark" style="position: sticky; top: 0; z-index: 1;">
                                        <tr>
                                            <th class="text-center">Sl.No</th>
                                            <th class="text-center">Cheque Number</th>
                                            <th class="text-center">Cheque Request Number</th>
                                            <th class="text-center">Cheque Issue Date</th>
                                            <th class="text-center">Cheque Due Date	</th>
                                            <th class="text-center">Party Name</th>
                                            <th class="text-center">Amount</th>
                                            <th class="text-center">Purpose</th>
                                            <th class="text-center">Cheque Status</th>
                                            <!-- <th class="text-center">Status</th> -->
                                        </tr>
                                    </thead>
                                    <?php 
                                    $i=0;                   
                                    $getchqno = mysqli_query($con,"SELECT x.*, y.issuedate, y.validupto, y.prps_typ, y.party_other_nm, y.party_rl_nm, y.amount, y.prps_rl_nm , y.approvestatus,y.chqtyp,y.recvdstatus,y.canclRetrn_aproval_stats,y.chequ_cncl_retrnType,chqR.chquniqnm,p.pay_approval_stat FROM `chq_bkno_list` x
                                    LEFT JOIN `chqissueentry` y ON (y.chqno = x.id AND y.approvestatus!='6')
                                    LEFT JOIN `chq_rqentry` chqR ON y.reqno = chqR.id 
                                    LEFT JOIN `fin_payment_entry_chq` q ON y.id = q.chqno 
                                    LEFT JOIN `fin_payment_entry` p ON p.id=q.payent_id WHERE `chqbkenty_id`='$id' ");
                                    while ($ftchqno = mysqli_fetch_object($getchqno)){
                                        $i++;
                                        $main_status      = $ftchqno->status;
                                        $chqnumberData    = $ftchqno->no_ofchq;
                                        $prps_rl_nm       = $ftchqno->prps_rl_nm;
                                        $approvestatus    = $ftchqno->approvestatus;
                                        $pay_approval_stat= $ftchqno->pay_approval_stat;
                                        $recvdstatus      = $ftchqno->recvdstatus;
                                        $chqtyp           = $ftchqno->chqtyp;
                                        
                                        //--cheque retuen or cancle approve
                                        $canclRetrn_aproval_stats= $ftchqno->canclRetrn_aproval_stats;  

                                        //-cheque return aur cancle type  1-Return Type Request, 2- Cancel Type Request
                                        $chequ_cncl_retrnType    = $ftchqno->chequ_cncl_retrnType;

                                        //--valid upto date for checking
                                        //$check_validupto = ($ftchqno->validupto !='0000-00-00') ? $ftchqno->validupto : ''; 
                                        $forLiv          = " ";
  
                                        if($main_status == '2'){
                                            $main_status     = "<span style='color:red'>Reject</span>";
                                            $issuedate       = $main_status;
                                            $validcolorDtls  = $main_status;
                                            $suplrnm         = $main_status;
                                            $purpose_dtls    = $main_status;
                                            $chequeStatus    = $main_status;
                                            $chqRequniqnm    = $main_status;
                                            $amount_data     = $main_status;
                                        
                                            
                                        } else if($main_status == '5'){
                                            $main_status     = "<span>Not Used</span>";
                                            $issuedate       = $main_status;
                                            $validcolorDtls  = $main_status;
                                            $suplrnm         = $main_status;
                                            $purpose_dtls    = $main_status;
                                            $chequeStatus    = "<span style='color:orange'><b>Cheque Reject Pending from Reject Cheque Book</b></span>";
                                            $chqRequniqnm    = $main_status;
                                            $amount_data     = $main_status;
                                        
                                            
                                        }else{
                                            
                                            $chqRequniqnm    = $ftchqno->chquniqnm;
                                            $issuedate       = ($ftchqno->issuedate !='') ? date('d-m-Y',strtotime($ftchqno->issuedate)) :'';
                                            $validupto       = ($ftchqno->validupto !='0000-00-00' && $ftchqno->validupto !='') ? date('d-m-Y',strtotime($ftchqno->validupto)) :'';
                                            
                                            $check_validupto = ($ftchqno->validupto !='0000-00-00') ? $ftchqno->validupto : '';
                                            
                                            if(!empty($check_validupto) && strtotime($check_validupto) >= strtotime($pdate)) {
                                                $validcolorDtls = "<span style='color:green' data-toggle='tooltip' data-placement='top' title='Cheque Active'>" . htmlspecialchars($validupto) . "</span>";
                                            } else {
                                                $validcolorDtls = "<span style='color:red' data-toggle='tooltip' data-placement='top' title='Cheque Date Expired'>" . htmlspecialchars($validupto) . "</span>";
                                            }
                                            
                                            //--party Name
                                            if($ftchqno->prps_typ==0){
                                                $suplrnm     =   $ftchqno->party_other_nm;
                                            }else{
                                                $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$ftchqno->party_rl_nm' ";
                                                $res = mysqli_query($con, $sql);
                                                $fthsplr = mysqli_fetch_object($res);
                                                $suplrnm = $fthsplr->supplier_name;
                                            }

                                            //--Amount 
                                            $amount_data = $ftchqno->amount;

                                            //-- purpose 
                                            if($prps_rl_nm == ''){
                                                $purpose_dtls = '';
                                            }else{
                                                if($prps_rl_nm==0) {
                                                    $purpose_dtls = "OTHERS(SPECIFY DETAILS)";
                                                }else if($prps_rl_nm==2){  
                                                    $purpose_dtls = "Insurance";
                                                }else if($prps_rl_nm==3){  
                                                    $purpose_dtls = "Finance";          
                                                }else if($prps_rl_nm==4){  
                                                    $purpose_dtls = "New account Opening";
                                                }else if($prps_rl_nm==5){
                                                    $purpose_dtls = "For Unsecured Loan";
                                                }else if($prps_rl_nm==6){
                                                    $purpose_dtls = "DD";
                                                }else if($prps_rl_nm==7){
                                                    $purpose_dtls = "FD";
                                                }else if($prps_rl_nm==8){
                                                    $purpose_dtls = "Vendor";
                                                }else if($prps_rl_nm==9){
                                                    $purpose_dtls = "Transporter";
                                                }else if($prps_rl_nm==10){
                                                    $purpose_dtls = "Employee";
                                                }else if($prps_rl_nm==1){
                                                    $purpose_dtls = "SUPPLY";
                                                }
                                            }

                                            //for cheque status 
                                            if($approvestatus=='1' && ($chqtyp=='1' && empty($check_validupto)) && (empty($chequ_cncl_retrnType) || $chequ_cncl_retrnType=='0')){
                                                $forLiv = "<b style='color:green'>Used</b> <br/>"; 
                                            }

                                            //--check cheque expired
                                            $chqStatusDtails ='';
                                            $expireddtls     = '';
                                            $dtls            ='';
                                            if (!empty($check_validupto) && strtotime($check_validupto) >= strtotime($pdate) && $pay_approval_stat != '2' && $canclRetrn_aproval_stats!='1' ) { 
                                                $chqStatusDtails = "<b style='color:green'>Used</b>";
                                            }
                                            if (!empty($check_validupto) && strtotime($check_validupto) < strtotime($pdate) && $pay_approval_stat != '2' && $canclRetrn_aproval_stats!='1' ) { 
                                                $chqStatusDtails = "<b style='color:red'>Expired</b>";
                                            }
                                            if($approvestatus=='1' && $pay_approval_stat=='2' && $recvdstatus=='2' && $canclRetrn_aproval_stats!='1'){ 
                                                $chqStatusDtails = "<b style='color:green'>Completed</b>"; 
                                            }
                                            if($approvestatus=='1' && $pay_approval_stat!='2' && $canclRetrn_aproval_stats=='1' && !empty($chequ_cncl_retrnType) && $chequ_cncl_retrnType=='1' ){
                                                /*if(!empty($check_validupto) && strtotime($check_validupto) < strtotime($pdate) ){
                                                    $expireddtls = "<b style='color:red'>Expired</b><br/>";
                                                } */
                                                $chqStatusDtails = $expireddtls . "<b style='color:red'>Returned</b>";
                                            }
                                            if($approvestatus=='1' && $pay_approval_stat!='2' && $canclRetrn_aproval_stats=='1' && !empty($chequ_cncl_retrnType) && $chequ_cncl_retrnType=='2'){ 
                                                /*if(!empty($check_validupto) && strtotime($check_validupto) < strtotime($pdate) ){
                                                    $expireddtls = "<b style='color:red'>Expired</b><br/>";
                                                }*/ 
                                                $chqStatusDtails = $expireddtls . "<b style='color:red'>Cancelled</b>";
                                            }
                                            if($approvestatus=='1' && $pay_approval_stat!='2' && $canclRetrn_aproval_stats!='1' && !empty($chequ_cncl_retrnType) && $chequ_cncl_retrnType=='1'){

                                                if(!empty($check_validupto) && strtotime($check_validupto) >= strtotime($pdate) && $canclRetrn_aproval_stats=='6'){
                                                    $dtls = "<b style='color:green'>Used</b><br/>";
                                                }else{
                                                    $dtls = "<b style='color:orange'>Return Initiated</b>";
                                                }
                                                /*if(!empty($check_validupto) && strtotime($check_validupto) < strtotime($pdate) ){
                                                    $expireddtls = "<b style='color:red'>Expired</b><br/>";
                                                }*/   
                                                $chqStatusDtails = $expireddtls . $dtls;
                                            }
                                            if($approvestatus=='1' && $pay_approval_stat!='2' && $canclRetrn_aproval_stats!='1' && !empty($chequ_cncl_retrnType) && $chequ_cncl_retrnType=='2'){

                                                if(!empty($check_validupto) && strtotime($check_validupto) >= strtotime($pdate) && $canclRetrn_aproval_stats=='6'){
                                                    $dtls = "<b style='color:green'>Active</b><br/>";
                                                }else{
                                                    $dtls = "<b style='color:orange'>Cancel Initiated</b>";
                                                } 

                                                /*if(!empty($check_validupto) && strtotime($check_validupto) < strtotime($pdate) ){
                                                    $expireddtls = "<b style='color:red'>Expired</b><br/>";
                                                } */ 
                                                $chqStatusDtails = $expireddtls . $dtls;
                                            }
                                            
                                            
                                            $chequeStatus = $forLiv . " " . $chqStatusDtails;
                                            
                                            
                                        }
                                        ?>
                                        <tr>
                                            <td><?php echo $i;?></td>
                                            <td><?php echo $chqnumberData; ?></td>
                                            <td><?php echo $chqRequniqnm; ?></td>
                                            <td><?php echo $issuedate; ?></td>
                                            <td><?php echo $validcolorDtls; ?></td>
                                            <td><?php echo $suplrnm; ?></td>
                                            <td><?php echo $amount_data; ?></td>
                                            <td><?php echo $purpose_dtls; ?></td>
                                            <td>
                                                <?php 
                                                echo $chequeStatus;
                                                /* if($ftchqno->status=='0'){ echo "<span style='color:#bf7705'>Pending</span>"; }
                                                if($ftchqno->status=='1'){ echo "<span style='color:green'>Available</span>"; }
                                                if($ftchqno->status=='4'){ echo "<span style='color:blue'>Used</span>"; }
                                                if($ftchqno->status=='2'){ echo "<span style='color:red'>Rejected from Reject Cheque</span>"; } 
                                                if($ftchqno->status=='6'){ echo "<span style='color:red'>Rejected from Cheque Book Entry </span>"; } */
                                                ?>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                </table>
                            </div>
                        </div>
                        <!-----Cheque book number Trail End--------->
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
        $(function () {
            $('[data-toggle="tooltip"]').tooltip()
        });                     
    </script>
    <script>
        function get_excelpdf(option){
            //alert(option);
            var id= "<?php echo $id;?>";
            if(option ==1){
                var viewAll = 'viewAll';
                window.location.replace("view_cheq_bkRegistr_pdf.php?action=" + viewAll + "&id=" + id );
            }if(option ==2){
                var viewAll = 'viewAll';
                window.location.replace("view_cheq_bkRegistr_excel.php?action=" + viewAll + "&id=" + id );
            }  
        }
    </script>
   
    
