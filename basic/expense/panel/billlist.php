<?php require_once('../../auth.php'); ?>
<?php require_once('../../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../../config.php');
include "dbFunctions.php";
$db = new Dbfunctions($con);

 ?>

<?php   $enteredid=$_SESSION['ERP_SESS_ID']; ?>
<!DOCTYPE html>

<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Supplier Bill Entry : Suryam Group<</title>
        <link href="../../css/bootstrap.min.css" rel="stylesheet">
        <link href="../../css/metisMenu.min.css" rel="stylesheet">
        <link href="../../css/timeline.css" rel="stylesheet">
        <link href="../../css/startmin.css" rel="stylesheet">
        <link href="../../css/morris.css" rel="stylesheet">
        <!-- <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css"> -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

        <link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/dataTables.bootstrap.min.css">
        <script src="../../js/jquery.min.js"></script>
        <!-- <script src="https://code.jquery.com/jquery-1.12.4.min.js"></script> -->
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
        <!-- Data tables-->
        <script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.11.3/js/dataTables.bootstrap.min.js"></script>
        <!-- Data tables-->
        <link rel="shortcut icon" href="../../images/favicon.png" />
        <!--Clock-->
        <script src="../../js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
        <script>
        $(document).ready(function() { 

        startclock ();

        })
        </script>
        <script type="text/javascript">    
        $(function () {
        $("#cltrackselect").change(function () {
        if ($(this).val() !== "") {
        $("#cltrckfname").show(); 
        } else {
        $("#cltrckfname").hide();
        }        
        }); 
        });
		function downloadexcel() {
            window.location.replace("<?php echo SITE_URL; ?>/basic/expense/panel/mngbilllist_excel.php");
            // AJAX function to all activity || Santosh
            allActivity('Excel Data');
            // End
        }
        function downloadexcel_all() {
            window.location.replace("<?php echo SITE_URL; ?>/basic/expense/panel/mngbilllist_all_excel.php");
            // AJAX function to all activity || Santosh
            allActivity('All Excel Data');
            // End
        }
        // AJAX function to all activity
        var module = "Expense";
        var sub_module = "Expense Bill Entry";
        var sub_sub_module = "Bill Entry";
        var sub_sub_module2 = "Expense Bill List";
        var module_dtls = "expense/panel/billlist.php";
        var sessionid = "<?= $_SESSION['ERP_SESS_ID']; ?>";
        var ip_address = "<?= $_SERVER['REMOTE_ADDR']; ?>";

        function allActivity(action) {
            $.ajax({
                url: '<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php',
                method: 'POST',
                data: {
                    module: module,
                    sub_module: sub_module,
                    sub_sub_module: sub_sub_module,
                    sub_sub_module2: sub_sub_module2,
                    sts_dtls: action,
                    module_dtls: module_dtls,
                    ip_address: ip_address,
                    sessionid: sessionid
                },
                success: function(response) {
                    console.log('All Activity:', response);
                },
                error: function(xhr, status, error) {
                    console.error('Error in All Activity AJAX request:', error);
                }
            });
        }
        </script>
    </head>
    <body>
        <div id="wrapper">
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               <?php require_once('../../header.php'); // include Header Portion ?> 
               <?php require_once('../../menu.php'); // include Menu Portion ?>
            </nav>
            <div id="page-wrapper">            
             <section class="top-sec">
                <div class="row pt-2">
                  <div class="col-lg-10">
                     <h4 class="float-left"><b>Expense Bill List</b></h4>
                  </div>
                  <div lass="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <div class="list_icon text-right mr-1">
                        <a onclick="downloadexcel_all()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" onclick="downloadexcel()"></i></a>
                        <a href="billentry.php" class="btn btn-primary btn-xs fw-bolder">Add Expense Bill</a>
                        <a href="javascript:history.back(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                    </div>
                </div>
				  
               </div>
               <!-- /.row -->
                   <!-- <div class="row">
                      <div class="col-lg-12 col-md-12">
                         <div class="billentry-topsec">
                            <div class="float-left mb-2">
                               <button onClick='javascript:location.href="billentry.php"' class="btn btn-success btn-xs" style="font-weight: bold;">Add Bill Entry</button>
                            </div> 
                            <div class="float-right mb-2">
                               <form name='search' method='get'>
                                  <input type='text' name='lname' placeholder='Search Category' autocomplete='off' style="width:95px;" required>
                                  <input type='submit' value='Search' class="btn btn-success btn-xs">
                               </form>
                            </div>
                            <?php if(isset($_GET['lname'])) { // Show Only if Search Action Performed ?>
                            <span style="float:right; padding-right:10px;">
                            <button onClick='javascript:location.href="billlist.php"' class="btn btn-primary btn-xs">Refresh</button>
                            </span>
                            <?php } ?>
                         </div>
                      </div>
                   </div> -->
                   <div class ="row">
                      <div class="col-lg-12 col-md-12">
                            
                            <div class="panel-body p-2">
                               <div class="table-responsive">
                                    <table class="table table-bordered table-hover" id="example">
                                        <thead class="bg-info">
                                            <tr class="success">
                                                <th>S/N</th>
                                                <th>Ref No.</th>
                                                <th>Invoice No.</th>
                                                <th>Invoice Date</th>
                                                <th>Invoice Amnt</th>
                                                <th>Supplier</th>
                                                <th>Organisation</th>
                                                <th>Doc</th>
                                                <th>Created</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $ebeqry=$db->getRecordsfromDatabase("*","exp_suplr_bill_entry","","id DESC","");
                                            $ebecnt=$ebeqry->num_rows;
                                            if($ebecnt>0){
                                                $sn=0;
                                                while($eberec=$ebeqry->fetch_object()){
                                                    $id=$eberec->id;
                                                    $orgid=$eberec->orgid;
                                                    $doc_path=$eberec->doc_path;
                                                    if($doc_path!='' && $doc_path!=NULL){
                                                        //$doclink='<a href="'.$doc_path.'" target="_blank"><i class="fa fa-file-text-o" style="font-size: 20px;color: brown;"></i></a>';
                                                        $doclink='<a href="'.$doc_path.'" target="_blank"><img src="images/doc.png" height="20"></a>';
                                                    }else $doclink="";
                                                    $refno=$eberec->refno;
                                                    $invc_no=$eberec->invc_no;
                                                    $suplr_comp_nm=$eberec->suplr_comp_nm;
                                                    $suplr_dt=$eberec->suplr_dt;
                                                    $created_by=$eberec->created_by;
                                                    $created_on=$eberec->created_on;
                                                    $ttl_qty=$eberec->ttl_qty;
                                                    $total_amount=$eberec->total_amount;
                                                    $status=$eberec->status;
                                                    if($status==0)$stsname='<strong style="color:orange;">Pending</strong>';
                                                    else if($status==3){
                                                        $stsname='<strong style="color:red;">Cancelled</strong>';
                                                        $invc_no=$eberec->cinvno;
                                                    }else if($status==2)$stsname='<strong style="color:yellowgreen">Commercial Approved</strong>';
                                                    else if($status==1)$stsname='<strong style="color:green;">Approved</strong>';
                                                    $invdate=date("d-m-Y",strtotime($suplr_dt));
                                                    $crtddate=date("d-m-Y",strtotime($created_on));
                                                    $companynm=$db->shownamefromidAlt("companynm","fin_local_supplier","id=$suplr_comp_nm");
                                                    $organisation=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgid");
                                                    $sn++;
                                                    ?>
                                                    <tr>
                                                        <td><?=$sn?></td>
                                                        <td><?=$refno?></td>
                                                        <td><?=$invc_no?></td>
                                                        <td><?=$invdate?></td>
                                                        <td><?=$total_amount?></td>
                                                        <td><?=$companynm?></td>
                                                        <td><?=$organisation?></td>
                                                        <td><?=$doclink?></td>
                                                        <td><?=$crtddate?></td>
                                                        <td><?=$stsname?></td>
                                                        <td>
                                                            <a href="billentry_dtls.php?id=<?=$id?>" class="text-decoration-none">
                                                             <button type="button" class="btn btn-success btn-xs mb-1">Details</button>
                                                          </a>
                                                            <?php /*if($enteredid==$created_by && $status==0){ ?>
                                                                <a href="billentry.php?id=<?=$id?>" class="text-decoration-none"><button type="button" class="btn btn-warning btn-xs mb-1">Edit</button></a>
                                                            <?php }*/ ?>
                                                        </td>
                                                    </tr>
                                                <?php }
                                            }else{ ?>
                                                <tr>
                                                    <td colspan="11" align="center"><strong style="color:red;">! No Record Found</strong></td>
                                                </tr>
                                            <?php } ?>    
                                        </tbody>
                                    </table>
                               </div>
                               <!-- /.table-responsive -->
                            </div>
                      </div>
                   </div>
                </section>
            </div>
            <!-- /#page-wrapper -->
            <?php require_once('../../footer.php'); ?>
        </div>
        
        <script src="../../js/metisMenu.min.js"></script>
        <script src="../../js/startmin.js"></script>
        <script type="text/javascript">
            $("#example").DataTable();
        </script>
    </body>
</html>