<?php 
require_once('../../auth.php');
require_once('../../config.php'); 
require_once('../../workflownotif.php');
require_once '../../new_header.php';
?>
<link href="<?php echo SITE_URL; ?>/basic/finance/css/common_css.css" rel="stylesheet">
<title>Loans : Suryam Group</title>
<?php
   $apprvby = $_SESSION['ERP_SESS_ID'];
   
   include "clsLoan.php";
   
   $objLoan = new clsLoan($con);
   
   
   
   if(isset($_GET['id']) && $_GET['id']!="" && isset($_GET['key']) && $_GET['key'] !="" && isset($_GET['s']) && $_GET['s'] !=""){
   
     $rowid = $_GET['id'];
   
     $loancategory = $_GET['key'];
   
     $source = $_GET['s'];
   
   }
   
   $succmsg =$errmsg =$apprvsts =$remarks ="";
   
   
   
?>

<div id="page-wrapper">
    <section class="top-sec">

        <div class="row mt-4">
            <div class="col-lg-10 col-md-10 col-sm-11 col-xs-11">
                <h5 class=""><?php if(isset($_GET['id'])){echo "Loan Details";} ?>
                </h5>
            </div>

            <div class="col-lg-2 col-md-2 col-sm-1 col-xs-1 mt-1" style="float:right;">
                <div class="list_icon text-right mt-1">
                    <button class="btn btn-info mb-2" id="emischedl"> LOAN EMI SCHEDULE </button>

                    <a href="javascript: history.go(-1)"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                </div>
            </div>
            <?php if(isset($msg)) { echo "<i style=color:#33D15B;>"."<strong>".$msg."</strong>"."</i>"; } ?>
        </div>


        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="jumbotron p-3">
                    <?php
                           if(isset($rowid) && $rowid!=""){
                           
                           $data = $objLoan->fetchReffNo($rowid);
                           
                           $ReffNo = $data->reffno;
                           
                           $loancat = $data->loan_category;
                           
                           $madeon = $data->createdon; 
                           
                           }?>
                    <label class="text-danger"> Reff No : </label>
                    <b><input type="text" id="txtreffno" value="<?=$ReffNo;?>" readonly
                            style="border:none; background:#eee" /></b>
                    <input type="hidden" id="txtloancat" value="<?=$loancat;?>" readonly
                        style="border:none; background:#eee" />

                    <fieldset id="loanRequestDetailsDIV">
                        <div id="loandlslink" class="well well-sm text-decoration-underline text-info fw-bolder bg-info"
                            data-toggle="collapse" data-target="#loandlsdiv"> <span style="cursor:pointer;"> Click here
                                to see details </span> </div>
                        <div id="loandlsdiv" class="col-lg-12 collapse"></div>
                    </fieldset>
                </div>
            </div>
        </div>
    </section>
</div>

</div>
<!--Modal Data-->
<div class="modal" id="myModal" role="dialog" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <!-- Modal content-->
            <div class="modal-header bg-primary">
                <button type="button" class="close" data-dismiss="modal" id="mdlclose"> &times; </button>
                <h6 class="modal-title text-center">LOAN EMI SCHEDULE</h6>
            </div>
            <div class="modal-body" id="modalbody">
                <ul class="nav nav-tabs">
                    <li class="active"><a data-toggle="tab" href="#home"> INSTITUTION DETAILS </a></li>
                    <li><a data-toggle="tab" href="#tab1"> DEDUCTIONS </a></li>
                    <li><a data-toggle="tab" href="#tab2"> EMI DETAILS </a></li>
                    <li><a data-toggle="tab" href="#tab3"> LOAN SCHEDULE </a></li>
                </ul>
                <?php 
                     $sql = "SELECT * FROM fin_loan_master WHERE reffno='$ReffNo'";
                     
                     $fetchdetails = mysqli_query($con, $sql);
                     
                     while($arrDatas = mysqli_fetch_object($fetchdetails)){
                     
                     $insttype = $arrDatas->inst_type;
                     
                     if($insttype == 'BANK'){
                     
                     $insttype = "BANK";
                     
                     
                     
                     $bankcode = $arrDatas->bankname;
                     
                     $bankdata = $objLoan->getBankName($bankcode);
                     
                     $bankname = $bankdata->bankname;
                     
                     
                     
                     $location = $arrDatas->banklocation;
                     
                     $ifsc = $arrDatas->bankifsc;
                     
                     
                     
                     }else{
                     
                     $insttype = "NBFC";
                     
                     
                     
                     $nbfccode = $arrDatas->nbfcname;
                     
                     $nbfcdata = $objLoan->getNBFCName($nbfccode);
                     
                     $bankname = $nbfcdata->nbfcname;
                     
                     
                     
                     $location = $arrDatas->nbfclocation;
                     
                     $ifsc = "NA";
                     
                     }
                     
                     
                     
                     $loanaccntno = $arrDatas->loan_accntno;
                     
                     $sanctiondate = $arrDatas->sancdate;
                     
                     
                     
                     $processingfee = $arrDatas->processfee;
                     
                     $insurancefee = $arrDatas->insrncamnt;
                     
                     $otheramount = $arrDatas->otheramnt;
                     
                     $totalamount = $arrDatas->totalamnt;
                     
                     
                     
                     $loanamnt = $arrDatas->loanamnt;
                     
                     $receivedamnt = $arrDatas->rcvamnt;
                     
                     }?>
                <div class="tab-content">
                    <div id="home" class="tab-pane fade in active jumbotron"
                        style="border:1px solid #00CC99; padding:10px;">
                        <div class="table-responsive">
                            <table class="table table-bordered table-condensed">
                                <tbody>
                                    <tr style="background-color:#00CC99; color:#FFF">
                                        <td class="text-center" colspan="8"> BANK / NBFC DETAILS </td>
                                    </tr>
                                    <tr class="text-center">
                                        <td>Institution Type </td>
                                        <td> <?php echo $insttype;?> </td>
                                        <td>Institution Name </td>
                                        <td> <?php echo $bankname;?> </td>
                                        <td>Location </td>
                                        <td> <?php echo $location;?> </td>
                                        <td>IFSC </td>
                                        <td> <?php echo $ifsc;?> </td>
                                    </tr>
                                    <tr class="text-center">
                                        <td> Loan Account No. </td>
                                        <td> <?php echo $loanaccntno;?> </td>
                                        <td> Date Of Sanction </td>
                                        <td> <?php echo $sanctiondate;?> </td>
                                        <td> Sanction Amount </td>
                                        <td> <?php echo $loanamnt;?> </td>
                                        <td> Received Amount </td>
                                        <td> <?php echo $receivedamnt;?> </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div id="tab1" class="tab-pane fade jumbotron" style="border:1px solid #00CC99; padding:10px;">
                        <div class="table-responsive">
                            <table class="table table-bordered table-condensed">
                                <tbody>
                                    <tr style="background-color:#00CC99; color:#FFF">
                                        <td class="text-center" colspan="8"> DEDUCTION DETAILS </td>
                                    </tr>
                                    <tr class="text-center">
                                        <td> Processing Fee </td>
                                        <td> Rs <?php echo $processingfee;?> </td>
                                        <td> Insurance Fee </td>
                                        <td> Rs <?php echo $insurancefee;?> </td>
                                        <td> Other Fee </td>
                                        <td> Rs <?php echo $otheramount;?> </td>
                                        <td> Total Deduction </td>
                                        <td> Rs <?php echo $totalamount;?> </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div id="tab2" class="tab-pane fade jumbotron" style="border:1px solid #00CC99; padding:10px;">
                        <?php 
                           $sql1 = "SELECT * FROM fin_loan_emi_details WHERE flmreffno='$ReffNo'";
                           
                           $fetchemidetails = mysqli_query($con, $sql1);
                           
                           while($arrEMIDatas = mysqli_fetch_object($fetchemidetails)){
                           
                           $tenure = $arrEMIDatas->tenure;
                           
                           $emitype = $arrEMIDatas->emi_type;
                           
                           $totemi = $arrEMIDatas->noofemi;
                           
                           $intrstrate = $arrEMIDatas->intrst_rate;
                           
                           
                           
                           $emiamount = $arrEMIDatas->emi_amount;
                           
                           $totalinterest = $arrEMIDatas->total_interest;
                           
                           $emiaccntno = $arrEMIDatas->emi_pay_accnt;
                           
                           $emipaybank = $objLoan->getEMIPayBankName($emiaccntno);
                           
                           $emipaymode = $arrEMIDatas->emi_paymode;
                           
                           $emistartdate = $arrEMIDatas->emi_startdate;
                           
                           $emienddate = $arrEMIDatas->emi_enddate;
                           
                           }?>
                        <div class="table-responsive">
                            <table class="table table-bordered table-condensed">
                                <tbody>
                                    <tr style="background-color:#00CC99; color:#FFF">
                                        <td class="text-center" colspan="8"> EMI DETAILS </td>
                                    </tr>
                                    <tr class="text-center">
                                        <td> Tenure </td>
                                        <td> <?php echo $tenure;?> Years </td>
                                        <td> Mode </td>
                                        <td> <?php echo ucfirst($emitype);?> </td>
                                        <td> No. of EMI </td>
                                        <td> <?php echo $totemi;?> - Installment </td>
                                        <td> Rate of Interest </td>
                                        <td> <?php echo $intrstrate;?> % </td>
                                    </tr>
                                    <tr class="text-center">
                                        <td> EMI Amount </td>
                                        <td> Rs <?php echo $emiamount;?> </td>
                                        <td> Total Interest </td>
                                        <td> Rs <?php echo $totalinterest;?> </td>
                                        <td> EMI Payment Account </td>
                                        <td> <?php echo $emipaybank;?> </td>
                                        <td> Payment Mode </td>
                                        <td> <?php echo $emipaymode;?> </td>
                                    </tr>
                                    <tr class="text-center">
                                        <td> EMI Start Date </td>
                                        <td> <?php echo $emistartdate;?> </td>
                                        <td> EMI End Date </td>
                                        <td> <?php echo $emienddate;?> </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div id="tab3" class="tab-pane fade jumbotron" style="border:1px solid #00CC99; padding:10px;">
                        <div class="table-responsive">
                            <table class="table table-bordered table-condensed">
                                <tbody>
                                    <tr style="background-color:#00CC99; color:#FFF">
                                        <td class="text-center" colspan="10"> LOAN SCHEDULE </td>
                                    </tr>
                                    <tr style="background-color:#DDD">
                                        <td class="text-center"> <b>Loan Account No </b></td>
                                        <td class="text-center" colspan="9"> <b><?php echo $loanaccntno;?></b> </td>
                                    </tr>
                                    <?php
                                    $getqry = mysqli_query($con,"SELECT SUM(`emi_amt`) AS sumemi,SUM(`emi_interest`) AS sumint,SUM(`emi_principal`) AS sumprincipal FROM `fin_payment_entry_term_loan` WHERE `loan_id`='$ReffNo' AND paid_status='1'");
                                    
                                    $row = mysqli_fetch_object($getqry);
                                    
                                    
                                    
                                    $getqryout = mysqli_query($con,"SELECT * FROM `fin_payment_entry_term_loan`  WHERE `loan_id`='$ReffNo' AND paid_status='1' ORDER BY id DESC LIMIT 1");
                                    
                                    $rowout = mysqli_fetch_object($getqryout);
                                    
                                    
                                    
                                    $getsum = mysqli_query($con,"SELECT * FROM `fin_payment_entry_term_loan` WHERE `loan_id`='$ReffNo' AND paid_status='1'");
                                    
                                    $total_results = mysqli_num_rows($getsum);
                                    
                                    ?>
                                    <tr class="text-center">
                                        <td> Loan Amount </td>
                                        <td> Rs <?php echo $loanamnt;?> </td>
                                        <td> EMI Amount </td>
                                        <td> Rs <?php echo $emiamount;?> </td>
                                        <td> Rate of Interest </td>
                                        <td> <?php echo $intrstrate;?> % </td>
                                        <td> Total Payable </td>
                                        <td> Rs <?php echo $emiamount*$totemi;?> </td>
                                        <td> Total Principal Paid </td>
                                        <td> Rs
                                            <?php if ($total_results==0) { echo "0.00"; }else{ echo $row->sumprincipal; } ?>
                                        </td>
                                    </tr>
                                    <tr class="text-center">
                                        <td> Total Interest Paid </td>
                                        <td> Rs
                                            <?php if ($total_results==0) { echo "0.00"; }else{ echo $row->sumint; } ?>
                                        </td>
                                        <td> Principal Outstanding </td>
                                        <td> Rs
                                            <?php if ($total_results==0) { echo "0.00"; }else{ echo $rowout->emi_outstanding; } ?>
                                        </td>
                                        <td> No of EMI </td>
                                        <td> <?php echo $totemi;?> </td>
                                        <td> EMI Paid </td>
                                        <td> <?php echo $total_results;?> </td>
                                        <td> Pending EMI </td>
                                        <td>
                                            <?php
                                          echo $totemi-$total_results;
                                          
                                          ?>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div style="overflow-y:scroll; height:250px;">
                            <div class="table-responsive">
                                <table class="table table-bordered table-condensed table-striped">
                                    <thead>
                                        <tr style="background-color:#00CC99; color:#FFF">
                                            <td class="text-center" colspan="10"> EMI Table </td>
                                        </tr>
                                        <tr>
                                            <th class="text-center">Sl No</th>
                                            <th class="text-center">EMI Date</th>
                                            <th class="text-center">Interest</th>
                                            <th class="text-center">Principal</th>
                                            <th class="text-center">Total</th>
                                            <th class="text-center">Outstanding</th>
                                            <th class="text-center">Paid Amount</th>
                                            <th class="text-center">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr style="display:none">
                                            <td colspan="5"></td>
                                            <td class="text-right"> <?php echo $loanamnt;?> </td>
                                            <td colspan="2"></td>
                                        </tr>
                                        <?php
                                       $emimonth = explode("-", $emistartdate);
                                       
                                       $fixedDateEveryMonth = $emimonth[2];
                                       
                                       $start = new DateTime(date('Y-m-') . $fixedDateEveryMonth);
                                       
                                       $outstanding = $latestoutstanding = "";
                                       
                                       //$P = $T = $R ="";
                                       
                                       for($i=1; $i<=$totemi; $i++)
                                       
                                       {?>
                                        <tr>
                                            <td class="text-center"> <?php echo $i;?> </td>
                                            <!--EMI Date Block-->
                                            <td class="text-center">
                                                <?php
                                             if($i==1){
                                             
                                             $LoanDate = $emistartdate;
                                             
                                             }
                                             
                                             if($i!=1){
                                             
                                             if($emitype=='monthly'){
                                             
                                             /* $start->add(new DateInterval("P1M"));
                                             
                                             $LoanDate = $start->format('Y-m-d'); */
                                             
                                             
                                             
                                             $LoanDate = date('Y-m-d', strtotime( '+1 month', strtotime($LoanDate) ));
                                             
                                             }
                                             
                                             if($emitype=='quaterly'){
                                             
                                             /* $start->add(new DateInterval("P3M"));
                                             
                                             $LoanDate = $start->format('Y-m-d'); */
                                             
                                             
                                             
                                             $LoanDate = date('Y-m-d', strtotime( '+3 month', strtotime($LoanDate) ));
                                             
                                             }
                                             
                                             }
                                             
                                             echo $LoanDate;
                                             
                                             ?>
                                            </td>
                                            <!--Interest Block-->
                                            <td class="text-center">
                                                <?php
                                             if($i==1){
                                             
                                             $P = $loanamnt;
                                             
                                             }
                                             
                                             else if($i==2){
                                             
                                             $P = $outstanding;
                                             
                                             }
                                             
                                             else{
                                             
                                             $P = $latestoutstanding;
                                             
                                             }
                                             
                                             $T = $tenure;
                                             
                                             $R = $intrstrate;
                                             
                                             $instrt = ($P*$R)/100;
                                             
                                             
                                             
                                             if($emitype=='monthly'){
                                             
                                             $mnthlyintrst = sprintf('%.2f', $instrt/12);
                                             
                                             }
                                             
                                             if($emitype=='quaterly'){
                                             
                                             $mnthlyintrst = sprintf('%.2f', $instrt/4);
                                             
                                             }
                                             
                                             echo $mnthlyintrst;
                                             
                                             ?>
                                            </td>
                                            <!--Principal Block-->
                                            <td class="text-center">
                                                <?php 
                                             $principl = $emiamount-$mnthlyintrst;
                                             
                                             echo $prncplamnt = sprintf('%.2f', $principl);
                                             
                                             ?>
                                            </td>
                                            <!--Total Block-->
                                            <td class="text-center">
                                                <?php 
                                             $totalprnclamnt = $mnthlyintrst + $prncplamnt;
                                             
                                             echo sprintf('%.2f', $totalprnclamnt);
                                             
                                             ?>
                                            </td>
                                            <!--Outstanding Block-->
                                            <td class="text-center">
                                                <?php
                                             if($i==1){
                                             
                                             $outstandingamnt = $loanamnt-$prncplamnt;
                                             
                                             }
                                             
                                             else if($i==2){
                                             
                                             $outstandingamnt = $outstanding-$prncplamnt;
                                             
                                             }
                                             
                                             else{
                                             
                                             $outstandingamnt = $latestoutstanding-$prncplamnt;
                                             
                                             }
                                             
                                             echo sprintf('%.2f', $outstandingamnt);
                                             
                                             ?>
                                            </td>
                                            <!--Paid Amount-->
                                            <td class="text-center">
                                                <?php
                                             $os = array($LoanDate);
                                             
                                             $result = mysqli_query($con,"SELECT * FROM `fin_payment_entry_term_loan` WHERE `loan_id`='$ReffNo' AND paid_status='1'");
                                             
                                             while($fetch=mysqli_fetch_object($result))
                                             
                                             {
                                             
                                               if (in_array("$fetch->emi_dt", $os)) {
                                             
                                                 echo $fetch->emi_amt;
                                             
                                               }
                                             
                                             }
                                             
                                             ?>
                                            </td>
                                            <!--Paid Status-->
                                            <td class="text-center">
                                                <?php
                                             $os = array($LoanDate);
                                             
                                             $result = mysqli_query($con,"SELECT * FROM `fin_payment_entry_term_loan` WHERE `loan_id`='$ReffNo' AND paid_status='1'");
                                             
                                             while($fetch=mysqli_fetch_object($result))
                                             
                                             {
                                             
                                               if (in_array("$fetch->emi_dt", $os)) { ?>
                                                <span style="color: #5cb85c">Paid</span>
                                                <?php }
                                             }
                                             
                                             ?>
                                            </td>
                                        </tr>
                                        <?php
                                       if($i==1){
                                       
                                       $outstanding = $loanamnt-$prncplamnt;
                                       
                                       }
                                       
                                       /* else if($i==2)
                                       
                                       $latestoutstanding = $outstandingamnt;
                                       
                                       } */
                                       
                                       else{
                                       
                                       $latestoutstanding = $outstandingamnt;
                                       
                                       }
                                       
                                       }?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="modal-footer bg-success"></div>
        </div>
    </div>
</div>


<?php require_once('../../new_footer.php'); ?>

<script type="text/javascript">
$(document).ready(function() {

    //$(".msg").show().delay(3000).fadeOut();

    $('#loandlslink').click(function() {

        var refno = $("#txtreffno").val();

        var loancat = $("#txtloancat").val();

        $.ajax({

            url: "ajaxloandetails.php",

            data: {
                id: refno,
                key: loancat
            },

            type: 'POST',

            success: function(resp) {

                $('#loandlsdiv').html(resp);

            }

        });

    });



    $('#emischedl').click(function() {

        $('#myModal').show();

        $("#myModal").draggable();

    });



    $('#mdlclose').click(function() {

        $('#myModal').hide();

    });

});
</script>