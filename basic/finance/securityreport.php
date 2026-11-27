<?php 
//======================================================================================
# Module Name: Finance Module
# Page Name: securityreport.php
# About Page: This page is used for Security Reports.
# Creation By: 29.03.2022
# Creation Date: 29.03.2022
# Modification By: Gayatri Gochhayat
//======================================================================================

require_once('../auth.php');
require_once('../config.php');

$firdt = date('d-m-Y');
$firdts = date('01-m-Y', strtotime($firdt));
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Security Report : Suryam Group</title>
        <!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../css/timeline.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
            
            <link rel="shortcut icon" href="../images/favicon.png" />
        <!--Clock-->
        <script src="../js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
        <!-- jQuery -->

        <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
        
        <!-- Custom CSS -->
        <link href="../css/startmin.css" rel="stylesheet">

        <!-- date picker -->
        <link href="https://code.jquery.com/ui/1.10.4/themes/ui-lightness/jquery-ui.css" rel="stylesheet">
        <script src="https://code.jquery.com/ui/1.10.4/jquery-ui.js"></script>
        <!-- date picker -->

        <style type="text/css">
            ul.nav-justified>li{border: 1px solid #a4c1da;border-collapse: collapse;}
            ul.nav-justified>li.active{border: 1px solid #a4c1da;border-collapse: collapse;background-color: #c4e4ff;}
            ul.nav-justified>li.active>a{border: none !important;background-color: #c4e4ff;}
            .nav-tabs.nav-justified>li>a{border: none;}
            .nav>li>a:focus, .nav>li>a:hover, .nav>li.active>a:focus, .nav>li.active>a:hover {
                text-decoration: none;
                background-color: #c4e4ff;
            }

            .nav-tabs.nav-justified>li>a {
                border-radius: 0px 0px 0 0;
            }
            .alright{text-align: right;}

            body{font-size: 12px;}

            .dtt2 {
                z-index: 1600 !important; /* has to be larger than 1050 */
            }
            input, select {
                color: dimgray;
            }
        </style>
    </head>
    <body>
        <?php include("../includes/rloader.php"); ?>
        <div id="wrapper">
          <!-- Navigation -->
          <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
                <?php require_once('../header.php'); // include Header Portion ?>         
                <?php require_once('../menu.php'); // include Menu Portion ?>
          </nav>

          <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12" id="reportheading">
                    <h4 class="page-header">Security Reports</h4>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading" style="padding-bottom:0px;">
                            <div class="row">
                                <div class="col-lg-3" style="padding:0px;">
                                    <div class="col-lg-6" style="padding-left:5px;">
                                        <div class="form-group">
                                            <input type="text" name="fdts" id="fdts" value="<?php echo $firdts; ?>" class="form-control dtt" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-6" style="padding-left:5px;">
                                        <div class="form-group">
                                            <input type="text" name="tdts" id="tdts" value="<?php echo $firdt; ?>" class="form-control dtt" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3" style="padding:0px;">
                                    <div class="col-lg-6" style="padding-left:0px;">
                                        <select name="org" id="org" class="form-control" onchange="getcname(this.value)">
                                            <option value="">Select organization</option>
                                            <?php 
                                            $sqll = mysqli_query($con,"select * from `prj_organisation` where status='1'") or die(mysqli_error($con));
                                            while($rr = mysqli_fetch_object($sqll)){
                                                $ids = $rr->id;
                                                $organisation = $rr->organisation;
                                                ?><option value="<?php echo $ids; ?>"><?php echo $organisation; ?></option><?php    
                                            } ?>
                                        </select>
                                    </div>
                                    <div class="col-lg-6" style="display:none;padding-left:0px;" id="headdiv">
                                        <select name="us_type" id="us_type" class="form-control">
                                            <option value="">Select Security</option>
                                            <option value="ALL">ALL</option>
                                            <option value="FD">FD</option>
                                            <option value="DD">DD</option>
                                            <option value="BG">BG</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-6" id="downloadiv" style="display:none;padding:0px;">
                                    <form method="POST" id="excelpdfrm">
                                        <input type="hidden" name="action" id="axntype" value="fddetails">
                                        <input type="hidden" id="organisation_id" name="organisation_id" value="">
                                        <input type="hidden" id="frm_date" name="frm_date" value="">
                                        <input type="hidden" id="t_date" name="t_date" value="">
                                    </form>
                                    <div class="col-lg-5" id="printsection">
                                        <div class="col-lg-4" align="right">
                                            <button type="submit" class="btn btn-primary" style="font-weight:600" onclick="excelpdf(1)">PDF</button>
                                        </div>
                                        <div class="col-lg-4" align="right">
                                            <button type="submit" class="btn btn-warning" style="font-weight:600" onclick="excelpdf(2)">Excel</button>
                                        </div>
                                        <div class="col-lg-4" align="right">
                                            <button onclick="printlist('suppdtls','Security Finance Report')" class="btn btn-primary" style="font-weight:600">Print</button>
                                        </div>
                                    </div>
                                </div>  
                            </div>
                        </div>
                        <div class="panel-body">
                            <div class="panel panel-info" style="display:none;" id="suppdtls"></div>
                        </div>
                    </div>
                </div>
            </div>
          </div>
        <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>
        <script type="text/javascript">
            $(document).ready(function() { 
                startclock ();
                $( ".dtt" ).datepicker({
                    dateFormat:"dd-mm-yy",
                    maxDate: 0,
                    changeMonth: true,
                    changeYear: true,
                    onSelect: function(dateText) {
                       $("#suppdtls").html('<div id="loader"></div><div id="pageoverlay"></div>');
                        var orgns=$("#org").val();
                        var us_type=$("#us_type").val();
                        if(orgns ==""){
                            alert('Please Select Organisation..............');
                            $('#org').css("border","2px solid #ec1313");
                            $('#org').focus();   
                        }else{
                            var fdts = "";
                            var tdts = "";                  
                            var fdts=$("#fdts").val();
                            var tdts=$("#tdts").val();
                            $("#frm_date").val(fdts);
                            $("#t_date").val(tdts);
                            $("#organisation_id").val(orgns);
                            if(us_type== 'ALL' || us_type== 'FD' || us_type== 'BG'|| us_type== 'DD'){
                                $("#downloadiv").show();
                            }else{
                                $("#downloadiv").hide();
                            }
                            var orgname=$("#org option:selected").text();
                            var headname=$("#us_type option:selected").text();
                            var pgheading="Security Reports/ Statements";
                            if(orgns!='')pgheading+=" For "+orgname;
                            if(us_type!=''){
                                pgheading=headname+" "+pgheading;
                                if(us_type =='ALL'){//New supplier
                                    $("#suppdtls").show();                         
                                    $('#suppdtls').load('reportdtls.php?action=ALL&orgns='+orgns+'&fdts='+fdts+'&tdts='+tdts).fadeIn('fast');
                                }else if(us_type =='FD'){//New supplier
                                    $("#suppdtls").show();                         
                                    $('#suppdtls').load('reportdtls.php?action=FD&orgns='+orgns+'&fdts='+fdts+'&tdts='+tdts).fadeIn('fast');
                                }else if(us_type =='DD'){
                                    $("#suppdtls").show();                         
                                    $('#suppdtls').load('reportdtls.php?action=DD&orgns='+orgns+'&fdts='+fdts+'&tdts='+tdts).fadeIn('fast');
                                }else if(us_type =='BG'){
                                    $("#suppdtls").show();                         
                                    $('#suppdtls').load('reportdtls.php?action=BG&orgns='+orgns+'&fdts='+fdts+'&tdts='+tdts).fadeIn('fast');
                                }   
                            }else $("#suppdtls").hide();
                                $(".page-header").text(pgheading);
                        } 
                    }
                });

            });
            function getcname(vall){                         
                if(vall != '') {
                    var orgname=$("#org option:selected").text();
                    var pgheading=$(".page-header").text();
                    $(".page-header").text("Security Reports For "+orgname);
                    $("#us_type").val("");
                    $(".panel-body").show();
                    $("#headdiv").show();
                    $("#suppdtls").hide();
                    $("#downloadiv").hide();
                }else{
                    document.location="securityreport.php";
                }
            }

            $('#us_type').on('change', function() {
                $("#suppdtls").html('<div id="loader"></div><div id="pageoverlay"></div>'); 
                var orgns=$("#org").val();
                var us_type=$("#us_type").val();
                if(orgns ==""){
                    alert('Please Select Organisation..............');
                    $('#org').css("border","2px solid #ec1313");
                    $('#org').focus();   
                }else{
                    var fdts = "";
                    var tdts = "";                  
                    var fdts=$("#fdts").val();
                    var tdts=$("#tdts").val();
                    $("#frm_date").val(fdts);
                    $("#t_date").val(tdts);
                    $("#organisation_id").val(orgns);
                    if(us_type== 'FD' || us_type== 'BG'|| us_type== 'DD'){
                        $("#downloadiv").show();
                    }else{
                        $("#downloadiv").hide();
                    }
                    var orgname=$("#org option:selected").text();
                    var headname=$("#us_type option:selected").text();
                    var pgheading="Security Reports/ Statements";
                    if(orgns!='')pgheading+=" For "+orgname;
                    if(us_type!=''){
                        pgheading=headname+" "+pgheading;
                        if(us_type =='ALL'){//New supplier
                            $("#suppdtls").show();                         
                            $('#suppdtls').load('reportdtls.php?action=ALL&orgns='+orgns+'&fdts='+fdts+'&tdts='+tdts).fadeIn('fast');
                        }else if(us_type =='FD'){//New supplier
                            $("#suppdtls").show();                         
                            $('#suppdtls').load('reportdtls.php?action=FD&orgns='+orgns+'&fdts='+fdts+'&tdts='+tdts).fadeIn('fast');
                        }else if(us_type =='DD'){
                            $("#suppdtls").show();                         
                            $('#suppdtls').load('reportdtls.php?action=DD&orgns='+orgns+'&fdts='+fdts+'&tdts='+tdts).fadeIn('fast');
                        }else if(us_type =='BG'){
                            $("#suppdtls").show();                         
                            $('#suppdtls').load('reportdtls.php?action=BG&orgns='+orgns+'&fdts='+fdts+'&tdts='+tdts).fadeIn('fast');
                        }   
                    }else $("#suppdtls").hide();
                        $(".page-header").text(pgheading);
                }
            });
            function excelpdf(optn){
                var us_type=$("#us_type").val();
                if(us_type == "FD"){
                    $("#axntype").val("fddetails");
                }
                else if(us_type == "BG"){
                    $("#axntype").val("bgdetails");
                }
                else if(us_type == "DD"){
                    $("#axntype").val("dddetails");
                }
                if(optn==1 && us_type == "FD"){
                    $("#excelpdfrm").attr('action','securitypdf.php');
                    $("#excelpdfrm").submit();
                }
                else if(optn==1 && us_type== "BG"){
                    $("#excelpdfrm").attr('action','securitypdf.php');
                    $("#excelpdfrm").submit();
                }
                else if(optn==1 && us_type== "DD"){
                    $("#excelpdfrm").attr('action','securitypdf.php');
                    $("#excelpdfrm").submit();
                }else if(optn==2){
                    $("#excelpdfrm").attr('action','securityexcelexport.php');
                    $("#excelpdfrm").submit();
                }
            }
            
            

            function showledger(cust_id){
                var from_date=$("#from_date").val();
                var to_date=$("#to_date").val();
                var orgns=$("#orgns").val();
                $("#organisation_id2").val(orgns);
                $("#frm_date2").val(from_date);
                $("#t_date2").val(to_date);
                $("#c_id2").val(cust_id);
                //$("#cfr_frm").submit();
                $.ajax({
                    url: "util.php",
                    type: "POST",
                    data: {action : "showledgerstmt",cust_id:cust_id,from_date:from_date,to_date:to_date,orgns:orgns},
                    success: function(res){
                        $(".modal-body").html(res);
                    }
                });
            }

            function showsupplierledger(cust_id){
                var from_date=$("#from_date").val();
                var to_date=$("#to_date").val();
                var orgns=$("#orgns").val();
                $("#organisation_id2").val(orgns);
                $("#frm_date2").val(from_date);
                $("#t_date2").val(to_date);
                $("#c_id2").val(cust_id);
                //$("#cfr_frm").submit();
                $.ajax({
                    url: "util.php",
                    type: "POST",
                    data: {action : "showsupplierledgerstmt",cust_id:cust_id,from_date:from_date,to_date:to_date,orgns:orgns},
                    success: function(res){
                        $(".modal-title").html("Supplier's Ledger Statement");
                        $(".modal-body").html(res);
                    }
                });
            }

            function showvendorledger(cust_id){
                var from_date=$("#from_date").val();
                var to_date=$("#to_date").val();
                var orgns=$("#orgns").val();
                $("#organisation_id2").val(orgns);
                $("#frm_date2").val(from_date);
                $("#t_date2").val(to_date);
                $("#c_id2").val(cust_id);
                //$("#cfr_frm").submit();
                $.ajax({
                    url: "util2.php",
                    type: "POST",
                    data: {action : "showvendorledgerstmt",cust_id:cust_id,from_date:from_date,to_date:to_date,orgns:orgns},
                    success: function(res){
                        $(".modal-title").html("Vendor Ledger Statement");
                        $(".modal-body").html(res);
                    }
                });
            }

            function showtransledger(cust_id){
                var from_date=$("#from_date").val();
                var to_date=$("#to_date").val();
                var orgns=$("#orgns").val();
                $("#organisation_id2").val(orgns);
                $("#frm_date2").val(from_date);
                $("#t_date2").val(to_date);
                $("#c_id2").val(cust_id);
                //$("#cfr_frm").submit();
                $.ajax({
                    url: "util2.php",
                    type: "POST",
                    data: {action : "transledgerstmt",cust_id:cust_id,from_date:from_date,to_date:to_date,orgns:orgns},
                    success: function(res){
                        $(".modal-title").html("Tansporter Ledger Statement");
                        $(".modal-body").html(res);
                    }
                });
            }

            function showempledger(cust_id){
                var from_date=$("#from_date").val();
                var to_date=$("#to_date").val();
                var orgns=$("#orgns").val();
                $("#organisation_id2").val(orgns);
                $("#frm_date2").val(from_date);
                $("#t_date2").val(to_date);
                $("#c_id2").val(cust_id);
                //$("#cfr_frm").submit();
                $.ajax({
                    url: "util2.php",
                    type: "POST",
                    data: {action : "empledgerstmt",cust_id:cust_id,from_date:from_date,to_date:to_date,orgns:orgns},
                    success: function(res){
                        $(".modal-title").html("Employee's Ledger Statement");
                        $(".modal-body").html(res);
                    }
                });
            }

            function showInvDtls(type,invid){
                if(type==2){
                    viewcndetails(invid);
                }
                else if(type==1){
                    viewinvdetails(invid);
                }
                else if(type==3){
                    viewexpdtl(invid);
                }
                else if(type==5){
                    viewadjdtl(invid);
                }
                else if(type==6){
                    viewpmtdtl(invid);
                }
            }

            function showSuppInvDtls(type,invid){
                if(type==1){
                    viewsuppinvdetails(invid);
                }
                else if(type==2){
                    viewsuppdbndetails(invid);
                }
                else if(type==3){
                    viewsuppexpdetails(invid);
                }
                else if(type==5){
                    viewsuppadjdetails(invid);
                }
                else if(type==6){
                    viewsupppmtdetails(invid);
                }
            }

            /*==================Common function for all user type===================*/
                //1:supplier, 2:vendor, 3:transporter, 4: employee
                function showVendInvDtls(type,invid,usrtype){
                    if((type==1 || type==2) && usrtype==4){
                        vendexpdetails(type,invid,usrtype);
                    }
                    else if(type==1){
                        vendinvdetails(invid,usrtype);
                    }
                    else if(type==2){
                        venddbndetails(invid,usrtype);
                    }
                    else if(type==3){
                        vendexpdetails(type,invid,usrtype);
                    }
                    else if(type==5){
                        vendadjdetails(invid,usrtype);
                    }
                    else if(type==6){
                        vendpmtdetails(invid,usrtype);
                    }
                }

                function vendinvdetails(invid,usrtype){
                    $("#invdtlmodbdy").html("");
                    $("#invdtlmodhead").html("Invoice Details");
                    $.ajax({
                        url: "util2.php",
                        type: "POST",
                        data: {action : "vendInvDtls",invid:invid,usrtype:usrtype},
                        success: function(res){
                            //$(".modal-body").html(res);
                            $("#invdtlmodbdy").html(res);
                        }
                    });
                }

                function venddbndetails(debid,usrtype){
                    $("#invdtlmodbdy").html("");
                    $("#invdtlmodhead").html("Debit Note Details");
                    $.ajax({
                        url: "util2.php",
                        type: "POST",
                        //data: {action : "vendDbnDtls",debid:debid,usrtype:usrtype},
                        data: {action : "debitnotedtl",debid:debid,srch_head:usrtype},
                        success: function(res){
                            //$(".modal-body").html(res);
                            $("#invdtlmodbdy").html(res);
                        }
                    });
                }

                function vendexpdetails(type,expid,usrtype){
                    $("#invdtlmodbdy").html("");
                    if(usrtype==4 && type==1)$("#invdtlmodhead").html("Invoice Details");
                    else if(usrtype==4 && type==2)$("#invdtlmodhead").html("Payment Details");
                    else $("#invdtlmodhead").html("Expense Details");
                    $.ajax({
                        url: "util2.php",
                        type: "POST",
                        data: {action : "vendExpDtls",type:type,expid:expid,usrtype:usrtype},
                        success: function(res){
                            //$(".modal-body").html(res);
                            $("#invdtlmodbdy").html(res);
                        }
                    });
                }

                function vendadjdetails(adjid,usrtype){
                    $("#invdtlmodbdy").html("");
                    $("#invdtlmodhead").html("Adjustment Entry Details");
                    $.ajax({
                        url: "util2.php",
                        type: "POST",
                        data: {action : "vendAdjDtls",adjid:adjid,usrtype:usrtype},
                        success: function(res){
                            //$(".modal-body").html(res);
                            $("#invdtlmodbdy").html(res);
                        }
                    });
                }

                function vendpmtdetails(pmtid,usrtype){
                    $("#invdtlmodbdy").html("");
                    $("#invdtlmodhead").html("Payment Details");
                    $.ajax({
                        url: "util2.php",
                        type: "POST",
                        data: {action : "vendPmtDtls",pmtid:pmtid,usrtype:usrtype},
                        success: function(res){
                            //$(".modal-body").html(res);
                            $("#invdtlmodbdy").html(res);
                        }
                    });
                }
            /*==================Common function for all user type===================*/          

            //===========debtors==============
                function viewcndetails(credid){
                    $("#invdtlmodbdy").html("");
                    $("#invdtlmodhead").html("Credit Note Details");
                    $.ajax({
                        url: "util.php",
                        type: "POST",
                        data: {action : "creditnotedtl",credid:credid},
                        success: function(res){
                            //$(".modal-body").html(res);
                            $("#invdtlmodbdy").html(res);
                        }
                    });
                }
                function viewinvdetails(invid){
                    $("#invdtlmodbdy").html("");
                    $("#invdtlmodhead").html("Dispatch Details");
                    $.ajax({
                        url: "util.php",
                        type: "POST",
                        data: {action : "invoicedtl",invid:invid},
                        success: function(res){
                            //$(".modal-body").html(res);
                            $("#invdtlmodbdy").html(res);
                        }
                    });
                }
                function viewexpdtl(expid){
                    $("#invdtlmodbdy").html("");
                    $("#invdtlmodhead").html("Expense Details");
                    $.ajax({
                        url: "util.php",
                        type: "POST",
                        data: {action : "expdtl",expid:expid},
                        success: function(res){
                            //$(".modal-body").html(res);
                            $("#invdtlmodbdy").html(res);
                        }
                    });
                }

                function viewadjdtl(adjid){
                    $("#invdtlmodbdy").html("");
                    $("#invdtlmodhead").html("Adjustment Entry Details");
                    $.ajax({
                        url: "util.php",
                        type: "POST",
                        data: {action : "adjdtl",adjid:adjid},
                        success: function(res){
                            //$(".modal-body").html(res);
                            $("#invdtlmodbdy").html(res);
                        }
                    });
                }

                function viewpmtdtl(pmtid){
                    $("#invdtlmodbdy").html("");
                    $("#invdtlmodhead").html("Payment Details");
                    $.ajax({
                        url: "util.php",
                        type: "POST",
                        data: {action : "pmtdtl",pmtid:pmtid},
                        success: function(res){
                            //$(".modal-body").html(res);
                            $("#invdtlmodbdy").html(res);
                        }
                    });
                }
            //===========debtors==============

            //========supplier=================
                function viewsuppdbndetails(debid){
                    $("#invdtlmodbdy").html("");
                    $("#invdtlmodhead").html("Debit Note Details");
                    $.ajax({
                        url: "util.php",
                        type: "POST",
                        data: {action : "debitnotedtl",debid:debid},
                        success: function(res){
                            //$(".modal-body").html(res);
                            $("#invdtlmodbdy").html(res);
                        }
                    });
                }

                function viewsuppexpdetails(expid){
                    $("#invdtlmodbdy").html("");
                    $("#invdtlmodhead").html("Expense Details");
                    $.ajax({
                        url: "util.php",
                        type: "POST",
                        data: {action : "suppexpdtl",expid:expid},
                        success: function(res){
                            //$(".modal-body").html(res);
                            $("#invdtlmodbdy").html(res);
                        }
                    });
                }

                function viewsuppadjdetails(adjid){
                    $("#invdtlmodbdy").html("");
                    $("#invdtlmodhead").html("Adjustment Entry Details");
                    $.ajax({
                        url: "util.php",
                        type: "POST",
                        data: {action : "suppadjdtl",adjid:adjid},
                        success: function(res){
                            //$(".modal-body").html(res);
                            $("#invdtlmodbdy").html(res);
                        }
                    });
                }

                function viewsupppmtdetails(pmtid){
                    $("#invdtlmodbdy").html("");
                    $("#invdtlmodhead").html("Payment Details");
                    $.ajax({
                        url: "util.php",
                        type: "POST",
                        data: {action : "supppmtdtl",pmtid:pmtid},
                        success: function(res){
                            //$(".modal-body").html(res);
                            $("#invdtlmodbdy").html(res);
                        }
                    });
                }

                function viewsuppinvdetails(invid){
                    $("#invdtlmodbdy").html("");
                    $("#invdtlmodhead").html("Dispatch Details");
                    $.ajax({
                        url: "util.php",
                        type: "POST",
                        data: {action : "suppInvDtls",invid:invid},
                        success: function(res){
                            //$(".modal-body").html(res);
                            $("#invdtlmodbdy").html(res);
                        }
                    });
                }
            //========supplier=================

            

            function printlist(divname,heading){
                var us_type=$("#us_type").val();
                var hdng="";
                if(us_type== 'FD'){
                    hdng="Fixed Deposit Finance Report";
                }
                else if(us_type=='BG'){
                    hdng="BG Finance Report";
                }
                else if(us_type=='DD'){
                    hdng="DD Finance Report";
                }

                var divToPrint=document.getElementById(divname);
                var newWin=window.open('','Print-Window');
                newWin.document.open();
                newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint, .dataTables_length, .dataTables_filter, .dataTables_paginate, .dataTables_info{display:none;}</style><body onload="window.print()"><table width="100%" class="table table-hover table-bordered"><tr><td align="center"><strong>'+hdng+'</strong></td></tr></table>'+divToPrint.innerHTML+'</body></html>');
                newWin.document.close();
                setTimeout(function(){newWin.close();},10);
            }
        </script>

    </body>
</html>
