<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
include "fin_loan/clsLoan.php";
$objLoan = new clsLoan($con);
$sesid = $_SESSION['ERP_SESS_ID'];
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Loans : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../css/startmin.css" rel="stylesheet">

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
        <script>
        $(document).ready(function(){ 
            startclock();
        });
        </script>

        <style type="text/css">
            .table-responsive {
                overflow-x: scroll;
            }
        </style>

        <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
        <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
		<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
		<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
		<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
		<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
		<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
		<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
        <script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
    </head>

    <body>
        <div id="wrapper">
            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               <?php require_once('../header.php'); // include Header Portion ?>
               <?php require_once('../menu.php'); // include Menu Portion ?>
            </nav>

            <div id="page-wrapper">
                <h4 class="page-header mark  alert-success p-3">Registered Loan Details</h4>
               
                <div class="row" id="errdiv">   
                    <div class="col-lg-12">
                        <div class="alert alert-danger text-center">
                            <strong> Alert ! </strong> Please Select Organization.
                        </div>
                    </div>
                </div>

                <div class="row" id="msgDiv">   
                    <div class="col-lg-12">
                        <div class="alert alert-info text-center">
                            <strong> Info ! </strong> This facility will come soon.
                        </div>
                    </div>
                </div>
                
                <div class="row">   
                    <div class="col-lg-12">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="slctorg">Oraganisation:</label>
                                <select name="slctorg" id="slctorg" class="form-control">
                                    <option value="">--Select--</option>
                                    <?php
                                    $query = "SELECT DISTINCT flm.orgid AS orgid, po.organisation AS orgname 
                                    FROM fin_loan_master flm, prj_organisation po WHERE flm.orgid=po.id AND flm.status='1'";
                                    $getdata = mysqli_query($con, $query);
                                    $numrows = mysqli_num_rows($getdata);
                                    if($numrows > 0){
                                        while($orgData = mysqli_fetch_object($getdata)){
                                            $orgid = $orgData->orgid;
                                            $orgname = $orgData->orgname;
                                            echo "<option value='$orgid'> $orgname </option>";
                                        }
                                    }else{
                                        echo "<option value=''> Not Available </option>";
                                    }?>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <label>Loan Status:</label> <br/>
                            <button class="btn btn-xs btn-success stsbtn" id="livedata" onclick="fetchData()"> Live </button>
                            <button class="btn btn-xs btn-danger stsbtn" id="closedata"> Close </button>
                            <a href="loanregister_report.php" type="button"  class="btn btn-info btn-xs stsbtn"><span class = "glyphicon glyphicon-refresh"><span></a>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-12" id="showdlsDataDiv">
                       
                        <hr/>
                        <div class="col-md-12">
	            <div class="panel panel-default">
				<div class="panel-heading" style="height: 40px;">
               
                      <form method="post" class="form-inline" action="downld_loan_register_reprt.php?srch_org_id=<?php echo $orgid ?>"> 
						<input type="submit" style="margin-left: 10px;" name="smtdown_treport" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
					</form>
                    <form method="post" class="form-inline" action="downld_loan_register_xlxs.php?srch_org_id=<?php echo $orgid ?>"> 
						<input type="submit" style="margin-left: 10px;" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
					</form>
					<!-- <button class="btn btn-xs btn-success pull-right" style="margin-left: 10px;" id="excelbtn"> Excel </button>
                    <button class="btn btn-xs btn-info pull-right" id="csvbtn"> CSV </button> -->
				</div>
							
					
					<div class="panel-body" id="divtoprint2">
                        <div class="table-responsive">
                            <table class="table table-bordered table-condensed table-striped" id="loan_tbl_dls">
                                <thead>
                                    <tr class="bg-info">
                                        <th class="text-center">Sl No</th>
                                        <th class="text-center">Reff No</th>
                                        <th class="text-center">Loan Type</th>
                                        <th class="text-center">Institution Type</th>
                                        <th class="text-center">Institution Name</th>
                                        <th class="text-center">Loan Acc No</th>
                                        <th class="text-center">Sanction Date</th>
                                        <th class="text-center">Loan Amount</th>
                                        <th class="text-center">Interest Rate(%)</th>
                                        <th class="text-center">No. of EMI</th>
                                        <th class="text-center">EMI Amount</th>
                                        <th class="text-center">No. of EMI PAID</th>
                                        <th class="text-center">Principal Outstanding</th>
                                        <th class="text-center">Created By</th>
                                        <th class="text-center">Loan Status</th>
                                        <th class="text-center">Coming Due</th>
                                        <th class="text-center dtlsclmn">Details</th>
                                    </tr>
                                </thead>
                                <tbody id="tbodydata"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
                </div>
                </div>

                <?php require_once('../footer.php'); ?>
            </div>
        </div>

        <!--Modal Data-->
        <div class="modal" id="myModal" role="dialog" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog" style="width:80%">
                <div class="modal-content"> <!-- Modal content-->
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" id="mdlclose"> &times; </button>
                        <h6 class="modal-title">Registered Loan Details</h6>
                    </div>

                    <h6 class="modal-title text-danger text-center">Refference No : 
                        <input type="text" id="modalmsg" style="border:none" readonly /> 
                    </h6> 
                    
                    <button type="button" class="btn btn-link" id="emibtn"> Click to See EMI Details </button>
                    <div class="modal-body" id="modalbody"></div>

                    <div id="emidatadetails"></div>
                </div>
            </div>
        </div>

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>
    </body>
    
    <script type="text/javascript">
        $(document).ready(function(){
            //$('#loan_tbl_dls').DataTable();
            $('#loan_tbl_dls').DataTable({
                dom: 'lBfrtip',
                scrollY: 300,
                scrollX: true,
                buttons: [
                    
                ]
      		});

            $('#errdiv,#msgDiv').hide();
            $('#showdlsDataDiv').hide();

            $('.stsbtn').click(function(){
                var sts = $('#slctorg').val();
                if(sts==''){
                    $('#errdiv').show();
                    $("#slctorg").focus();
                }else{
                    $('#errdiv').hide();
                }
            });

            $('#livedata').click(function(){
                var org = $('#slctorg').val();
                if(org!=''){
                    $('#msgDiv').hide();
                    $('#showdlsDataDiv').show();
                    //$('#hidorgid').val(org);
                }
            });

            $('#closedata').click(function(){
                var org = $('#slctorg').val();
                if(org!=''){
                    $('#errdiv').hide();
                    $('#msgDiv').show();

                    $('#showdlsDataDiv').hide();
                    $('#tbodydata').empty();
                }
            });

            $('#excelbtn,#csvbtn').click(function(){
                $("#loan_tbl_dls").table2excel({
                    filename: "loan_register_excel",
                    extend: 'csv'
                });
            });

            $('#emibtn').click(function(){
                var refno = $('#modalmsg').val();
                $.ajax({
                    url:"fin_loan/EMIDataDetails.php",
                    data:{key:refno},
                    type:'POST',
                    success:function(resp){
                        $('#emidatadetails').html(resp);
                    }
                });
            });

            $('#mdlclose').click(function(){
                $('#emidatadetails').empty();
            });
        });

        function fetchDetails(refno, category){
            $('#myModal').modal('show');
            $.ajax({
                url:"fin_loan/ajaxloandetails.php",
                data:{id:refno,key:category},
                type:'POST',
                success:function(resp){
                    //$('#modalmsg').text('Refference No : '+refno);
                    $('#modalmsg').val(refno);
                    $('#modalbody').html(resp);
                }
            });
        }

        function fetchData(){
            var org = $('#slctorg').val();
            if(org!=''){
                $.ajax({
                    url:"fin_loan/ajaxApprovedDataDetails.php",
                    data:{orgid:org},
                    type:'GET',
                    success:function(response){
                        $('#tbodydata').html(response);
                    }
                });
            }
            else{
                $('#errdiv').show();
                $("#slctorg").focus();
                $('#tbodydata').empty();
            }
        }
    </script>
</html>