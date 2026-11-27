<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
    if(isset($_REQUEST['ei_inv_no']))
    {
        $ei_inv_no = $_REQUEST['ei_inv_no'];
        $paymnt_id = $_REQUEST['paymnt_id'];
        $pay_collec_id = $_REQUEST['pay_collec_id'];
    } 
?>
<?php
    /*if(isset($_POST['tsksbmt'])) // Add query
    {
        $invoice_amount = $_POST['invoice_amount'];
        $basic_value = $_POST['basic_value'];
        $gst_value = $_POST['gst_value'];
        $coll_amount = $_POST['coll_amount'];
        //$matchid = $_POST['matchid']; // Used only for map the data to whom the task given.
        $deduction = $_POST['deduction'];
        $bank = $_POST['bank'];
        $pay_mode = $_POST['pay_mode'];
        $cheq = $_POST['cheq'];
        $unique = date("YmdHis");
        $total =    $_POST['total'];
        $total1 =   $_POST['total1'];
        $datee =$_POST['datee'];
        $cash_recievd =$_POST['cash_recievd'];
        $query="INSERT INTO `coll_collection` (`unique_id`, `amount`,`basi_value`, `gst_value`, `coll_amount`,`cash_rcv` ,`deduction`, `bank`, `paymode`, `chq_no`,`non_collt_total`,`collt_total`,`coll_date`,`bill_id`) VALUES ('$unique', '$invoice_amount','$basic_value', '$gst_value', '$coll_amount','$cash_recievd','$deduction', '$bank', '$pay_mode', '$cheq','$total','$total1','$datee','$bill_id')";
    
    
    $sql = mysqli_query($con,$query);
    
    
    $sql_check = mysqli_query($con,"SELECT bill_type,unique_id FROM prj_billprint WHERE id = '$bill_id' ");
    $ftch_type = mysqli_fetch_object($sql_check);
    
    if($ftch_type != '3'){
        $sql_check1 = mysqli_query($con,"SELECT SUM(amount) AS total_amt FROM prj_amt_details WHERE unique_id='$ftch_type->unique_id'");   
    //echo "SELECT SUM(amount) AS total_amt FROM prj_amt_details WHERE unique_id='$ftch_type->unique_id'";
    }else{
        $sql_check1 = mysqli_query($con,"SELECT SUM(amount) AS total_amt FROM prj_amt_trial_details  WHERE unique_id='$ftch_type->unique_id'");
        //echo "SELECT SUM(amount) AS total_amt FROM prj_amt_trial_details  WHERE unique_id='$ftch_type->unique_id'";
    }
    $ftch_bill_amt = mysqli_fetch_object($sql_check1);
    $sql_total_collection  = mysqli_query($con,"SELECT SUM(coll_amount) AS total_coll_amt FROM coll_collection WHERE bill_id='$bill_id'");
    //echo "SELECT SUM(coll_amount) AS total_coll_amt FROM coll_collection WHERE bill_id='$bill_id'";
    $ftch_coll = mysqli_fetch_object($sql_total_collection);
    if(isset($ftch_coll->total_coll_amt)){
        $final_coll = $ftch_coll->total_coll_amt;
    }else{
         $final_coll = 0;
    }
    $total_coll = $final_coll;
    //echo $total_coll;
    if($total_coll == $ftch_bill_amt->total_amt){
        $sql_update_bill = mysqli_query($con,"UPDATE prj_billprint SET final_coll_status='1' WHERE id='$bill_id'");
        //echo "UPDATE prj_billprint SET final_coll_status='1' WHERE id='$bill_id'";
    }
    //exit();
    //$last_id = mysqli_insert_id($con); // Getting Last inserted record ID , for Telegram purpose `TelegramTask.php`
    
    if($sql) {
    // This Entry for 'task to list' itself who given the task.
    
        $sql_update_bill = mysqli_query($con,"UPDATE prj_billprint SET coll_status='1' WHERE id='$bill_id'");
    $num_results = count($_POST['amount']);
    for($i = 0; $i < $num_results;  $i++)
      {
        
        $amount = $_POST['amount'][$i];
        $noncoll = $_POST['noncoll'][$i];
        
    $sql2 = mysqli_query($con, "INSERT INTO `coll_non_cllt_deduction` (`unique_id`, `non_collt_deduction`, `amount`) VALUES ('$unique','$noncoll','$amount')");
      }
      //echo "INSERT INTO `coll_non_cllt_deduction` (`unique_id`, `non_collt_deduction`, `amount`) VALUES ('$unique','$noncoll','$amount')";
     // include_once('TelegramTask.php'); // Telegram Notification
      
      if($sql2) { 
      //include_once('TelegramTask.php'); // Telegram Notification
        $num_results1 = count($_POST['amount1']);
    for($i = 0; $i < $num_results1;  $i++)
      {
        
        $amount1 = $_POST['amount1'][$i];
        $coll = $_POST['coll'][$i];
        
    $sql3 = mysqli_query($con, "INSERT INTO `coll_cllt_deduction` (`unique_id`, `collt_deduction`, `amount`) VALUES ('$unique','$coll','$amount1')");
    
      }
        //$msg="Task Assignment Has Been Successfully."; 
      
      }
       if($sql3) { 
      //include_once('TelegramTask.php'); // Telegram Notification
      $msg="Collection Has Been Successfully."; 
      }
    }
    
    
    else {
        $msg="Data already exist... Kindly Try with newer one.";
    }
    
    }*/
    ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Collection :" ;} ?> : Suryam Group</title>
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
        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
        <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
        <link rel="shortcut icon" href="../images/favicon.png" />
        <!-- Calendar Date Picker-->
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <!--    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script> -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- //Calendar -->
        <!-- Used For Auto Typing Search -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
        <!-- // Used For Auto Typing Search-->      
        <!--Clock-->
        <script src="../js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
        <script>
            $(document).ready(function() { 
              startclock ();
            })
        </script>
        <?php 
            $eq = "SELECT * FROM `fin_grouping_subtype` WHERE `status`='1'  order by `subtypenm` ASC";
            $efq=mysqli_query($con,$eq); 
            ?>
        <script type="text/javascript">
            $(document).ready(function() {
                var max_fields      = 5; //Maximum input boxes allowed
                var wrapper         = $(".input_fields_wrap"); //Fields wrapper
                var add_button      = $(".add_field_button"); //Add button ID
               
                var x = 1; //initlal text box count
                $(add_button).click(function(e){ //on add input button click
                    e.preventDefault();
                    if(x < max_fields){ //max input box allowed
                        x++; //text box increment
                        
                       $(wrapper).append('<div id="append" class="col-lg-12 col-md-12"><div><div class="col-lg-3 col-md-3"><div class="form-group"><select name="noncoll[]" id="noncoll'+x+'" class="form-control" required><option value="">Non Collectable Deduction</option><?php while ($egq = mysqli_fetch_object($efq))  { echo '<option value="'. $egq->id . '">' . $egq->subtypenm .'</option>';} ?></select></div></div><div class="col-lg-3 col-md-3"><input type="text" name="amount[]" class="form-control am" autocomplete="off" placeholder="Amount"></div></div><button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></div>'); //add input box
                    }   
                    
                    $('#noncoll'+x).selectize({
                            sortField: 'text'
                                });
            
            $('.am').keyup(function () {
                //var sum = $('#amt').val();
                var sum = 0;
                $('.am').each(function() {
                    sum += Number($(this).val());
                    //alert(sum);
                    $('#noncollectble_total').val(sum);
                });
            
                });
                    
                });
               
                $(wrapper).on("click",".remove_field", function(e){ //user click on remove text
                    e.preventDefault(); 
            
                    $(this).parent('#append').remove(); x--;
                var sum = 0;
                $('.am').each(function() {
                    sum += Number($(this).val());
                    //alert(sum);
                    $('#noncollectble_total').val(sum);
                });
                });
            });
        </script>
        <script>
            $(document).ready(function(){
            
            
              $('.am').keyup(function () {
              //var sum = $('#amt').val();
              var sum = 0;
              $('.am').each(function() {
                  sum += Number($(this).val());
                  //alert(sum);
                  $('#noncollectble_total').val(sum);
              });
            
              });
              $('.amt').keyup(function () {
              //var sum = $('#amt1').val();
              var sum = 0;
              $('.amt').each(function() {
                  sum += Number($(this).val());
                  //alert(sum);
                  $('#collectble_total').val(sum);
              });
            
              });
            });
              
        </script>
        <?php 
            $eq1 = "SELECT * FROM `fin_grouping_subtype` WHERE `status`='1'  order by `subtypenm` ASC";
            $efq1=mysqli_query($con,$eq1); 
            ?>
        <script type="text/javascript">
            $(document).ready(function() {
                var max_fields      = 5; //Maximum input boxes allowed
                var wrapper         = $(".input_fields_wrap1"); //Fields wrapper
                var add_button      = $(".add_field_button1"); //Add button ID
               
                var x = 1; //initlal text box count
                $(add_button).click(function(e){ //on add input button click
                    e.preventDefault();
                    if(x < max_fields){ //max input box allowed
                        x++; //text box increment
                        
                       $(wrapper).append('<div id="append" class="col-lg-12 col-md-12"><div><div class="col-lg-3 col-md-3"><div class="form-group"><select name="coll[]" id="coll'+x+'" class="form-control" required><option value=""> Collectable Deduction</option><?php while ($egq1 = mysqli_fetch_object($efq1)) { echo '<option value="'. $egq1->id . '">' . $egq1->subtypenm .'</option>';} ?></select></div></div><div class="col-lg-3 col-md-3"><input type="text" name="collectble_amount[]" class="form-control amt" autocomplete="off" placeholder="Amount"></div></div><button class="btn btn-danger btn-xs remove_field1" style="margin-top:3px;">X</button></div>'); //add input box
                    }   
                    
                    $('#coll'+x).selectize({
                            sortField: 'text'
                                });
                    $('.amt').keyup(function () {
                    //var sum = $('#amt1').val();
                    var sum = 0;
                $('.amt').each(function() {
                    sum += Number($(this).val());
                    //alert(sum);
                    $('#collectble_total').val(sum);
                });
            
                    });
                    
                });
               
                $(wrapper).on("click",".remove_field1", function(e){ //user click on remove text
                    e.preventDefault(); 
                    $(this).parent('#append').remove(); x--;
                  var sum = 0;
                $('.amt').each(function() {
                    sum += Number($(this).val());
                    //alert(sum);
                    $('#collectble_total').val(sum);
                });
                })
            });
        </script>

        <script>
            $(function () {
            
                $('#datetimepicker1').datetimepicker({format:'YYYY-MM-DD'});
            
            });
        </script>
    </head>
    <body>
        <div id="wrapper">
            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
                <?php require_once('../header.php'); // include Header Portion ?>
                <?php require_once('../menu.php'); // include Menu Portion ?>
            </nav>
            <div id="page-wrapper">
                <!-- /.row -->
                <div class="row">
                    <div class="col-lg-12 col-md-12">
                        <span style="float:right;">
                        <button onClick="window.location.href='all_ei_paid_client.php'" class="btn btn-warning btn-xs" style="font-weight: bold;margin-top:20px ;">Back To List</button>
                        </span> 
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "COLLECTION :" ;} ?></h4>
                        <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page.</span>
                    </div>
                    <!-- /.col-lg-12 col-md-12 -->
                </div>
                <!-- /.row -->
                <?php
                $sql = mysqli_query($con,"SELECT bpr_ei.EI_inv_no, bpr_ei.EI_invoice_date, bpr_ei.tot_EI_amnt, bpr_ei.client_id, bpr_ei.org_id, prj.pname, subprj.spname
                            FROM prj_billprint_ei AS bpr_ei
                            LEFT JOIN prj_project AS prj ON bpr_ei.project_id = prj.id
                            LEFT JOIN prj_subproject AS subprj ON bpr_ei.sp_id = subprj.id
                            WHERE bpr_ei.EI_inv_no='".$ei_inv_no."' ");
                $fetch = mysqli_fetch_object($sql);
                $client_id = $fetch->client_id;
                $org_id = $fetch->org_id;

                $orgn_sql = mysqli_query($con,"SELECT * FROM prj_organisation WHERE id='".$org_id."' ");
                $fetch_orgn = mysqli_fetch_object($orgn_sql);
                $org_name = $fetch_orgn->organisation;
                ?>
                <div class="row">
                    <div class="col-lg-12 col-md-12">
                        <div class="col-lg-3 col-md-3">
                            <h6 style="font-weight: bold;">Project: &nbsp;<?php echo $fetch->pname;?></h6>
                        </div>
                        <div class="col-lg-3 col-md-3">
                            <h6 style="font-weight: bold;">Subproject: &nbsp;<?php echo $fetch->spname;?></h6>
                        </div>
                        <div class="col-lg-3 col-md-3">
                            <h6 style="font-weight: bold;">EI Invoice No: &nbsp;<?php echo $fetch->EI_inv_no;?></h6>
                        </div>
                        <div class="col-lg-3 col-md-3">
                            <h6 style="font-weight: bold;">EI Invoice Date: &nbsp;<?php echo $fetch->EI_invoice_date;?></h6>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <!-- Body Starts Here -->  
                    <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                    <form name="form" action="collection_webapi/deduction_collec_submit.php" method="post" class="forms-sample">
                        <fieldset>
                            <legend>
                                <h5><b>Collection:</b></h5>
                            </legend>

                            <input type="hidden" name="ei_inv_no" value="<?= $ei_inv_no ?>">
                            <input type="hidden" name="paymnt_id" value="<?= $paymnt_id ?>">
                            <input type="hidden" name="pay_collec_id" value="<?= $pay_collec_id ?>">

                            <!-- <div class="col-lg-12 col-md-12"> -->
                            <div class="col-lg-8 col-md-8">

                                <div class="col-lg-12 col-md-12">
                                    <?php 
                                    //for work supply total EI amount 
                                    $EI_WS_gst = mysqli_query($con,"SELECT bpr_ei.unique_id, SUM(amt_ei.gst_val) AS WS_gst
                                        FROM prj_billprint_ei_dtl AS bpr_ei
                                        RIGHT JOIN prj_amt_details_ei AS amt_ei ON bpr_ei.unique_id = amt_ei.unique_id
                                        WHERE bpr_ei.EI_inv_no='".$ei_inv_no."' ");
                                    $fetch_WSgst = mysqli_fetch_object($EI_WS_gst);

                                    //for trial run total EI amount 
                                    $EI_trl_gst = mysqli_query($con,"SELECT bpr_ei_dtl.unique_id, SUM(trlamt_ei.gst_val) AS TR_gst
                                        FROM prj_billprint_ei_dtl AS bpr_ei_dtl
                                        RIGHT JOIN prj_amt_trial_details_ei AS trlamt_ei ON bpr_ei_dtl.unique_id = trlamt_ei.unique_id
                                        WHERE bpr_ei_dtl.EI_inv_no='".$ei_inv_no."' ");
                                    $fetch_TRgst = mysqli_fetch_object($EI_trl_gst);

                                    $WS_gst = ($fetch_WSgst->WS_gst!='') ? $fetch_WSgst->WS_gst : 0;
                                    $TR_gst = ($fetch_WSgst->WS_gst!='') ? $fetch_TRgst->TR_gst : 0;

                                    $tot_invoice =  $fetch->tot_EI_amnt;
                                    $tot_gstval =  $WS_gst+$TR_gst;
                                    $tot_basicval = $tot_invoice - $tot_gstval;
                                    ?>
                                    <div class="col-lg-3 col-md-3">
                                        <div class="form-group">
                                            <label for="amount">Invoice Value</label>
                                            <input type="text" name="invoice_amount" id="invoice_amount"  value="<?= $tot_invoice;?>" class="form-control" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3">
                                        <div class="form-group">
                                            <label for="amount">Basic Value</label>
                                            <input type="text" name="basic_value" id="basic_value"  value="<?= $tot_basicval;?>" class="form-control" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3">
                                        <div class="form-group">
                                            <label for="amount">GST Value</label>
                                            <input type="text" name="gst_value" id="gst_value"  class="form-control" value="<?= $tot_gstval;?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3">
                                        <div class="form-group">
                                            <label for="amount">Organization</label>
                                            <input type="text" class="form-control" value="<?= $org_name;?>" readonly>
                                            <input type="hidden" name="org_id" id="org_id"  class="form-control" value="<?= $fetch->org_id;?>" readonly>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-12 col-md-12">
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>SL.NO.</th>
                                                    <th>DATE</th>
                                                    <th>COLL AMT</th>
                                                    <th>CASH</th>
                                                    <th>DEDUC</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    $tot_colection=0;
                                                    $sql_payment = mysqli_query($con,"SELECT * FROM fin_payment_entry_collection WHERE id='".$pay_collec_id."'");
                                                    $payment_fetch=mysqli_fetch_object($sql_payment);
                                                    $payment_amt=$payment_fetch->paid_col_amt;

                                                    $sql_collect =  mysqli_query($con,"SELECT cash_rcv FROM coll_collection WHERE collection_approve='0' AND payment_id='".$paymnt_id."' AND pay_collec_id='".$pay_collec_id."'");
                                                        $collect_num=mysqli_num_rows($sql_collect);
                                                        
                                                        foreach ($sql_collect as $key => $collect_amt) 
                                                        {
                                                            $tot_colection += $collect_amt['cash_rcv'];
                                                        }

                                                    $i = 1;
                                                    $sql = mysqli_query($con,"SELECT * FROM coll_collection WHERE EI_invoice_no='".$ei_inv_no."' ");
                                                    while($fetch_qry = mysqli_fetch_object($sql)){?>
                                                <tr>
                                                    <td><?php echo $i;?></td>
                                                    <td><?php echo $fetch_qry->coll_date;?></td>
                                                    <td><?php  echo $fetch_qry->coll_amount;?></td>
                                                    <td><?php echo $fetch_qry->cash_rcv;?></td>
                                                    <td><?php echo $fetch_qry->deduction;?></td>
                                                </tr>
                                                <?php $i++; }?>
                                                <tr>
                                                    <?php
                                                        $sql_total = mysqli_query($con,"SELECT  SUM(coll_amount) AS total_coll_amt,SUM(cash_rcv) AS total_cash_rcv,SUM(deduction) AS total_deduction FROM coll_collection WHERE EI_invoice_no='".$ei_inv_no."' ");
                                                        $fetch_total = mysqli_fetch_object($sql_total);
                                                        ?>
                                                    <th>TOTAL</th>
                                                    <th></th>
                                                    <th><?php $total_coll_amt = $fetch_total->total_coll_amt;echo  $total_coll_amt;?></th>
                                                    <th><?php echo  $fetch_total->total_cash_rcv;?></th>
                                                    <th><?php echo  $fetch_total->total_deduction;?></th>
                                                </tr>
                                                <tr>
                                                    <th>PENDING</th>
                                                    <th>
                                                        <?php
                                                        // $peding  = $tot_invoice - $total_coll_amt;
                                                        $peding  = $tot_invoice - ($fetch_total->total_cash_rcv + $fetch_total->total_deduction);
                                                        echo  number_format((float)$peding, 2, '.', '');
                                                        ?>
                                                        <input type="hidden" name="pending" id="pending" value="<?php echo $peding;?>">
                                                    </th>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                            </div>

                            <div class="col-lg-4 col-md-4">

                                <?php 
                                $transac_detl = mysqli_query($con,"SELECT PE_collec.*, PE.bnkimprt_id, PE.statement_id, PE.bankacc_id
                                                FROM `fin_payment_entry_collection` AS PE_collec
                                                LEFT JOIN `fin_payment_entry` AS PE ON PE_collec.payent_id = PE.id
                                                WHERE PE_collec.clientnm='".$client_id."' AND PE_collec.id='".$pay_collec_id."' AND PE_collec.payent_id='".$paymnt_id."' ");
                                $res_transac_detl = mysqli_fetch_object($transac_detl);

                                $bnkimprt_id = $res_transac_detl->bnkimprt_id;
                                $accnt_id = $res_transac_detl->bankacc_id;

                                $sql_transac_date = mysqli_query($con,"SELECT * FROM `fin_banking_imports` WHERE id='".$bnkimprt_id."' ");
                                $res_transac_dt = mysqli_fetch_object($sql_transac_date);

                                $transac_date = $res_transac_dt->transac_dt;

                                $accqr = mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE `id`='".$accnt_id."' ");
                                $fthacc = mysqli_fetch_object($accqr);
                                $accnt_name = $fthacc->accnm;

                                //for received amount (first check in PI table to know direct EI or not)
                                $EI_rcvd_amt = mysqli_query($con,"SELECT SUM(EI_rcvd_amt) AS rcvd_amnt, SUM(EI_deduct_amt) AS deduct_amnt FROM prj_billprint_ei_dtl WHERE EI_inv_no='".$ei_inv_no."' ");
                                $fetch_rd_amnt = mysqli_fetch_object($EI_rcvd_amt);

                                $tot_rcvd = ($fetch_rd_amnt->rcvd_amnt!='') ? $fetch_rd_amnt->rcvd_amnt : 0 ;
                                $tot_deduct = ($fetch_rd_amnt->deduct_amnt!='') ? $fetch_rd_amnt->deduct_amnt : 0 ;

                                ?>
                                <div class="col-lg-12 col-md-12">
                                    <div class="col-lg-6 col-md-6">
                                        <input type="hidden" name="paid_col_amt" id="paid_col_amt" value="<?php echo $payment_amt;?>">
                                        <input type="hidden" name="ttl_paid_col" id="ttl_paid_col" value="<?php echo $tot_colection;?>"> 
                                        <div class="form-group">
                                            <label for="taskto"> Date</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6">
                                        <div class='input-group date' id='datetimepicker1'>
                                            <input type="text" class="form-control" name="transac_datee" id="transac_datee"  value="<?= $transac_date ?>" required readonly>
                                            <span class="input-group-addon">
                                                <span class="glyphicon glyphicon-calendar"></span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <?php 
                                $check_dirct_EI = mysqli_query($con, "SELECT * FROM `prj_billprint_ei_dtl` WHERE `EI_inv_no`='".$ei_inv_no."' ");
                                $fetch_dirct_EI = mysqli_fetch_object($check_dirct_EI);

                                $readonly = ( $check_dirct_EI->num_rows>=1 && $fetch_dirct_EI->PI_inv_no!='' ) ? 'readonly' : ''; 
                                $cash_rcvd = ( $check_dirct_EI->num_rows>0 ) ? $res_transac_detl->paid_col_amt : '';
                                $dedction_amnt = ( $check_dirct_EI->num_rows>0 ) ? $tot_deduct : 0;
                                $collection_amnt = ( $check_dirct_EI->num_rows>0 ) ? $tot_invoice : 0;
                                ?>
                                <div class="col-lg-12 col-md-12">
                                    <div class="col-lg-6 col-md-6">
                                        <div class="form-group">
                                            <label for="amount">Collection Amount</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6">
                                        <div class="form-group">
                                            <?php 
                                            if ($fetch_dirct_EI->PI_inv_no=='') 
                                            {
                                                ?>
                                                <input type="text" name="coll_amount" id="coll_amount"  class="form-control" value="" onkeypress="return isNumberKey(event)" required>
                                                <?php
                                            }
                                            else
                                            {
                                                ?>
                                                <input type="text" name="coll_amount" id="coll_amount"  class="form-control" value="<?= number_format((float)$peding, 2, '.', '') ?>" readonly>
                                                <?php
                                            }
                                            ?>                                            
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12">
                                    <div class="col-lg-6 col-md-6">
                                        <div class="form-group">
                                            <label for="amount">Cash Recieved</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6">
                                        <div class="form-group">
                                            <input type="text" name="cash_recievd" id="cash_recievd"  class="form-control" autocomplete="off" value="<?php if($fetch_dirct_EI->PI_inv_no!=''){echo $tot_rcvd;} ?>" <?= $readonly ?> onkeypress="return isNumberKey(event)" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12">
                                    <div class="col-lg-6 col-md-6">
                                        <div class="form-group">
                                            <label for="amount">Deduction</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6">
                                        <div class="form-group">
                                            <input type="text" name="deduction" id="deduction"  class="form-control" value="<?php if($fetch_dirct_EI->PI_inv_no!=''){echo $tot_deduct;} ?>" readonly  required >
                                        </div>
                                    </div>
                                    <!-- <div class="col-lg-6 col-md-6">
                                        <div class="form-group">
                                                <label for="amount">Bank</label>
                                            <input type="text" name="bank" id="bank"   class="form-control " autocomplete="off">
                                        </div>
                                        </div> -->
                                </div>
                                <div class='col-lg-12 col-md-12'>
                                    <div class="col-lg-6 col-md-6">
                                        <div class="form-group">
                                            <label for="amount">Bank</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6">
                                        <div class="form-group">
                                            <input type="text" name="bank" id="bank" class="form-control " value="<?= $accnt_name ?>" required readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class='col-lg-12 col-md-12'>
                                    <div class="col-lg-6 col-md-6">
                                        <div class="form-group">
                                            <label for="amount">Pay Mode</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6">
                                        <div class="form-group">
                                            <input type="text" name="pay_mode" id="pay_mode"   class="form-control" autocomplete="off" required>
                                        </div>
                                    </div>
                                    <!--     <div class="col-lg-6 col-md-6">
                                        <div class="form-group">
                                                <label for="amount">CHEQUE/RTGS NO.</label>
                                            <input type="text" name="cheq" id="cheq"   class="form-control" autocomplete="off">
                                        </div>
                                        </div> -->
                                </div>
                                <div class='col-lg-12 col-md-12'>
                                    <div class="col-lg-6 col-md-6">
                                        <div class="form-group">
                                            <label for="amount">CHEQUE/RTGS NO.</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6">
                                        <div class="form-group">
                                            <input type="text" name="cheq" id="cheq"   class="form-control" autocomplete="off">
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <!--  </div> -->
                        </fieldset>
                        <fieldset>
                            <legend>
                                <h5><b>Non Collectable Deduction:</b></h5>
                            </legend>
                            <div class="input_fields_wrap">
                                <div class="col-lg-12 col-md-12">
                                    <!--  <div class="col-lg-6 col-md-6">
                                        <div class="form-group"> -->
                                    <!--   <label for="taskbyname">Task By </label> -->
                                    <input type="hidden" class="form-control" name="taskbyname" id="taskbyname" value="<?php echo $_SESSION['ERP_SESS_FULLNAME']; ?>" readonly>
                                    <input type="hidden" name="taskby" value="<?php echo $_SESSION['ERP_SESS_ID']; ?>"> <!-- ID For Who given the Task -->
                                    <!--    </div>
                                        </div> -->
                                    <!-- Used For Auto Typing Search -->                  
                                    <script type="text/javascript">
                                        $(document).ready(function () {
                                            $('#noncoll').selectize({
                                                sortField: 'text'
                                            });
                                        });
                                    </script>   
                                    <!-- //Used For Auto Typing Search -->            
                                    <div class="col-lg-3 col-md-3">
                                        <div class="form-group">
                                            <label for="noncoll">Non Collectable Deduction</label>
                                            <input type="hidden" name="matchid" id="matchid" value="<?php echo rand(10,99).time().rand(100,999); ?>"> <!-- ID For Who given the Task to noncollMatchId -->
                                            <select name="noncoll[]" id="noncoll" class="form-control" >
                                                <option value=''>Non Collectable Deduction</option>
                                                <?php
                                                    $eq = "SELECT * FROM `fin_grouping_subtype` WHERE `status`='1'  order by `subtypenm` ASC";
                                                    $efq=mysqli_query($con,$eq); 
                                                    
                                                    while ($egq = mysqli_fetch_object($efq))
                                                            { 
                                                        echo '<option value="'. $egq->id . '">' . $egq->subtypenm .'</option>';
                                                            }
                                                     ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3">
                                        <div class="form-group">
                                            <label for="taskto">Amount</label>
                                            <input type="text" name="non_collectble_amount[]" class="form-control am" autocomplete="off" placeholder="Amount" id="amount" onkeypress="return isNumberKey(event)" > <!-- ID For Who given the Task to TaskToMatchId -->
                                        </div>
                                    </div>
                                    <div class="col-lg-2">
                                        <div class="form-group">
                                            <button class="btn btn-primary btn-xs add_field_button">+</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12">
                                <div class="col-lg-3 col-md-3">
                                    <div class="form-group">    
                                        <label for="amt">Total</label>
                                        <input type="text" name="noncollectble_total" class="form-control" autocomplete="off" placeholder="Amount" id="noncollectble_total" value="0" readonly> 
                                    </div>
                                </div>
                            </div>
                        </fieldset>
                        <fieldset>
                            <legend>
                                <h5><b> Collectable Deduction:</b></h5>
                            </legend>
                            <div class="input_fields_wrap1">
                                <div class="col-lg-12 col-md-12">
                                    <!--  <div class="col-lg-6 col-md-6">
                                        <div class="form-group"> -->
                                    <!--   <label for="taskbyname">Task By </label> -->
                                    <input type="hidden" class="form-control" name="taskbyname" id="taskbyname" value="<?php echo $_SESSION['ERP_SESS_FULLNAME']; ?>" readonly>
                                    <input type="hidden" name="taskby" value="<?php echo $_SESSION['ERP_SESS_ID']; ?>"> <!-- ID For Who given the Task -->
                                    <!--    </div>
                                        </div> -->
                                    <!-- Used For Auto Typing Search -->                  
                                    <script type="text/javascript">
                                        $(document).ready(function () {
                                            $('#coll').selectize({
                                                sortField: 'text'
                                            });
                                        });
                                    </script>   
                                    <!-- //Used For Auto Typing Search -->            
                                    <div class="col-lg-3 col-md-3">
                                        <div class="form-group">
                                            <label for="coll"> Collectable Deduction</label>
                                            <input type="hidden" name="matchid" id="matchid" value="<?php echo rand(10,99).time().rand(100,999); ?>"> <!-- ID For Who given the Task to noncollMatchId -->
                                            <select name="coll[]" id="coll" class="form-control">
                                                <option value=''> Collectable Deduction</option>
                                                <?php
                                                    $eq = "SELECT * FROM `fin_grouping_subtype` WHERE `status`='1'  order by `subtypenm` ASC";
                                                    $efq=mysqli_query($con,$eq); 
                                                    
                                                    while ($egq = mysqli_fetch_object($efq))
                                                            { 
                                                        echo '<option value="'. $egq->id . '">' . $egq->subtypenm .'</option>';
                                                            }
                                                    ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3">
                                        <div class="form-group">
                                            <label for="ammt">Amount</label>
                                            <input type="text" name="collectble_amount[]" class="form-control amt" autocomplete="off" placeholder="Amount" id="amount1[]"  onkeypress="return isNumberKey(event)"> <!-- ID For Who given the Task to TaskToMatchId -->
                                        </div>
                                    </div>
                                    <div class="col-lg-2">
                                        <div class="form-group">
                                            <button class="btn btn-primary btn-xs add_field_button1">+</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </fieldset>
                        <div class="col-lg-12 col-md-12">
                            <div class="col-lg-3 col-md-3">
                                <div class="form-group">    
                                    <label for="amt">Total</label>
                                    <input type="text" name="collectble_total" class="form-control" autocomplete="off" placeholder="Amount" id="collectble_total" value="0" readonly> 
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12">
                            <?php                          
                            if ( $total_coll_amt < $tot_invoice) 
                            {
                                ?>
                                <input type="submit" name="tsksbmt" id="tsksbmt" value="ASSIGN" class="btn btn-success mr-2" style="float:right;">
                                <?php
                            }
                            ?>                            
                        </div>
                    </form>
                    <p style="padding-top:20px;">&nbsp;</p>
                    <!-- //Body Ends Here -->       
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
            <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->
        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>
        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>
        <script>
            function isNumberKey(evt)
            {
            
              var charCode = (evt.which) ? evt.which : evt.keyCode;
              if (charCode != 46 && charCode > 31 
                && (charCode < 48 || charCode > 57))
                 return false;
            
              return true;
            }
        </script>

        <script>
            $(document).ready(function(){
            
                /*$('#deduction,#cash_recievd').keyup(function(){

                    let cash_recievd= ( $('#cash_recievd').val() ) ? $('#cash_recievd').val():0 ,
                        deduction= ( $('#deduction').val() ) ? $('#deduction').val():0,
                        pending_amnt= $('#pending').val();

                    let tot_coll_amnt = parseFloat(cash_recievd)+parseFloat(deduction);

                    if ( parseFloat(tot_coll_amnt) > parseFloat(pending_amnt) )
                    {
                        alert("Cash received must be less than OR equal to Invoice value");
                        $('#cash_recievd, #deduction').val('');
                    }
                    // else
                    // {
                    //     $('#coll_amount').val(tot_coll_amnt.toFixed(2));
                    // }

                });*/

                $('#coll_amount,#cash_recievd').keyup(function(){

                    let cash_recievd= ( $('#cash_recievd').val() ) ? $('#cash_recievd').val():0 ,
                        deduction= ( $('#deduction').val() ) ? $('#deduction').val():0,
                        paid_col_amt= ( $('#paid_col_amt').val() ) ? $('#paid_col_amt').val():0,
                        ttl_paid_col= ( $('#ttl_paid_col').val() ) ? $('#ttl_paid_col').val():0,
                        pending_amnt= $('#pending').val(),
                        coll_amount= $('#coll_amount').val();

                    let total_coll_amnt = parseFloat(cash_recievd)+parseFloat(ttl_paid_col);

                    if(parseFloat(total_coll_amnt) > parseFloat(paid_col_amt)){

                        alert("Collection Amount must be less than OR equal to Payment Value");
                        $('#coll_amount').val('');
                        $('#deduction,#cash_recievd').val('');

                    }

                    if ( parseFloat(coll_amount) > parseFloat(pending_amnt) )
                    {
                        alert("Collection amount must be less than OR equal to Pending amount");
                        $('#coll_amount').val('');
                    }

                    if (cash_recievd!='' && coll_amount!='') 
                    {
                        deduction = parseFloat(coll_amount)-parseFloat(cash_recievd);
                        $('#deduction').val(deduction.toFixed(2));
                    }
                    else
                    {
                        $('#deduction').val('');
                    }

                });
            
            });
        </script>

        <script>
            $(document).ready(function(){
            
                    $('#tsksbmt').click(function(){
                        var noncollectble_total = $('#noncollectble_total').val();
                            totals = parseFloat(noncollectble_total); 
                        var collectble_total = $('#collectble_total').val();
                        var deduc = $('#deduction').val();
                        deductn = parseFloat(deduc).toFixed(2);
                        total1s = parseFloat(collectble_total);
                        sum_total = totals + total1s;
                        final_sum = parseFloat(sum_total).toFixed(2);

                        let paid_col_amt= ( $('#paid_col_amt').val() ) ? $('#paid_col_amt').val():0,
                            ttl_paid_col= ( $('#ttl_paid_col').val() ) ? $('#ttl_paid_col').val():0,
                            cash_recievd= ( $('#cash_recievd').val() ) ? $('#cash_recievd').val():0 ,
                            coll_amount= $('#coll_amount').val();

                        let total_coll_amnt = parseFloat(cash_recievd)+parseFloat(ttl_paid_col);
                        
                        if(parseFloat(total_coll_amnt) > parseFloat(paid_col_amt)){

                            alert("Collection Amount must be less than OR equal to Payment Value");
                            
                            return false;
                        } 
            
                        if(final_sum != deductn)
                        {
                            alert("Deduction Value = Total Collectable Deduction + Total Non-collectable Deduction");
                            return false;
                        }
                        else
                        {
                            return true;
                        }
                        
            
                    });
            
            
                });
        </script>
    </body>
</html>