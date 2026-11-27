<?php 
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../workflownotif.php');
include "dbFunctions.php";
$db = new Dbfunctions($con);
$empid = $_SESSION['ERP_SESS_ID'];
// All Activity Details || Santosh
include_once("../../erp_reports/all_activity/function.php");
$module          = "Expense";
$sub_module      = "Expense Bill Entry";
$sub_sub_module  = "Bill Entry";
$sub_sub_module2 = "Expense Bill Details";
$ip_address      = $_SERVER['REMOTE_ADDR'];
$sessionid       = $_SESSION['ERP_SESS_ID'];
// End 
if(isset($_POST['upratesbmt'])){    
    $exbid = $_POST['exbid'];
    $com_desc = $_POST['com_desc'];
    $invno = $_POST['invno'];
    $com_app_date = date('Y-m-d H:i:s');

    $query0 = mysqli_query($con,"UPDATE exp_suplr_bill_entry SET status='2',com_desc='$com_desc',com_app_date='$com_app_date',com_app_by='$empid' WHERE id=$exbid") or die(mysqli_error($con));
    if($query0){
        //=========Work Flow Notification============
            $created_on= date('Y-m-d H:i:s');
            $page_url="expense/panel/billentry_dtls.php?id=$exbid";
            $type_name="Expense Bill"; 
            $msg=$type_name." ".$invno." is Pending for Finance Approval";
            $apprv_id="765";
            saveNotice($con,$exbid,$type_name,$invno,$page_url,'',$msg,$apprv_id,$empid,$created_on);   
            // All Activity Details || Santosh
            $sts_dtls        = "Commercial Approved";
            $module_dtls     = "expense/panel/billentry_dtls.php?id=" . $exbid;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
            // end         
        //=========Work Flow Notification============
        ?>
        <script>
        alert('Expense Bill Commercial Approved Successfully.');
        document.location = "billlist.php";
        </script>
        <?php
    }
}
else if(isset($_POST['upratefinsbmt'])){    
    $exbid = $_POST['exbid'];
    $fin_desc = $_POST['fin_desc'];
    $invno = $_POST['invno'];
    $fin_app_date = date('Y-m-d H:i:s');

    $query0 = mysqli_query($con,"UPDATE exp_suplr_bill_entry SET status='1',fin_desc='$fin_desc',fin_app_date='$fin_app_date',fin_app_by='$empid' WHERE id=$exbid") or die(mysqli_error($con));
    if($query0){
        //=========Work Flow Notification============
            // $created_on= date('Y-m-d H:i:s');
            // $page_url="billentry_dtls.php?id=$exbid";
            // $type_name="Expense Bill Entry"; 
            // $msg=$type_name." ".$invno." is Pending for Finance Approval";
            // $apprv_id="765";
            // saveNotice($con,$exbid,$type_name,$invno,$page_url,'',$msg,$apprv_id,$empid,$created_on);           
        //=========Work Flow Notification============
        // All Activity Details || Santosh
        $sts_dtls        = "Final Approval";
        $module_dtls     = "expense/panel/billentry_dtls.php?id=" . $exbid;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
        // end
        ?>
        <script>
        alert('Expense Bill Approved Successfully.');
        document.location = "billlist.php";
        </script>
        <?php
    }
}
else if(isset($_POST['cnclsbmt'])){    
    $exbid = $_POST['exbid'];
    $com_desc = $_POST['com_desc'];
    $invno = $_POST['invno'];
    $com_app_date = date('Y-m-d H:i:s');

    $query0 = mysqli_query($con,"UPDATE exp_suplr_bill_entry SET cinvno=invc_no,invc_no=NULL,status='3',com_desc='$com_desc',com_app_date='$com_app_date',com_app_by='$empid' WHERE id=$exbid") or die(mysqli_error($con));
    if($query0){
        //=========Work Flow Notification============
            // $created_on= date('Y-m-d H:i:s');
            // $page_url="billentry_dtls.php?id=$exbid";
            // $type_name="Expense Bill Entry"; 
            // $msg=$type_name." ".$invno." is Pending for Finance Approval";
            // $apprv_id="765";
            // saveNotice($con,$exbid,$type_name,$invno,$page_url,'',$msg,$apprv_id,$empid,$created_on);           
        //=========Work Flow Notification============
        // All Activity Details || Santosh
        $sts_dtls        = "Cancelled";
        $module_dtls     = "expense/panel/billentry_dtls.php?id=" . $exbid;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
        // end 
        ?>
        <script>
        alert('Expense Bill Cancelled Successfully.');
        document.location = "billlist.php";
        </script>
        <?php
    }
}
else if(isset($_POST['cnclfinsbmt'])){    
    $exbid = $_POST['exbid'];
    $fin_desc = $_POST['fin_desc'];
    $invno = $_POST['invno'];
    $fin_app_date = date('Y-m-d H:i:s');

    $query0 = mysqli_query($con,"UPDATE exp_suplr_bill_entry SET cinvno=invc_no,invc_no=NULL,status='3',fin_desc='$fin_desc',fin_app_date='$fin_app_date',fin_app_by='$empid' WHERE id=$exbid") or die(mysqli_error($con));
    if($query0){
        //=========Work Flow Notification============
            // $created_on= date('Y-m-d H:i:s');
            // $page_url="billentry_dtls.php?id=$exbid";
            // $type_name="Expense Bill Entry"; 
            // $msg=$type_name." ".$invno." is Pending for Finance Approval";
            // $apprv_id="765";
            // saveNotice($con,$exbid,$type_name,$invno,$page_url,'',$msg,$apprv_id,$empid,$created_on);           
        //=========Work Flow Notification============
        // All Activity Details || Santosh
        $sts_dtls        = "Cancelled";
        $module_dtls     = "expense/panel/billentry_dtls.php?id=" . $exbid;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
        // end 
        ?>
        <script>
        alert('Expense Bill Cancelled Successfully.');
        document.location = "billlist.php";
        </script>
        <?php
    }
}

?>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Supplier Bill Entry : Suryam Group</title>
        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
        <![endif]-->

        <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>

        <link rel="shortcut icon" href="images/favicon.png"/>
        <!--Clock-->
        <script src="../../js/clock.js" type="text/javascript"></script>
        <!--//Clock-->

        <style type="text/css">
            table.table-bordered>tbody>tr>td, table.table-bordered>tbody>tr>th{ padding-left: 3px;padding-right: 3px; }
        </style>
        <script>
        $(document).ready(function() { 
        startclock ();
        })
        </script>

        <script type="text/javascript">
        function calc() {
        //   alert("boom");
        var totalsum= 0;
        $(".sum").each(function() 
        {
        totalsum += +$(this).val();
        });
        $("#total_amount").val(totalsum);
        }
        </script>




        <!-- JS CHECK on submit starts ###### -->
        <script>
        // Form Validation
        $(document).ready(function(){

        $("#updatesbmt").click(function()
        {
        var empnm = $("#orgnstn").val();    
        // Checking for Blank Fields.
        if( empnm ==''){ 
        $('#orgnstn').css("border","2px solid red");
        alert("Choose Organisation");
        $('#orgnstn').focus();
        return false;
        }

        });
        });

        </script>

        <!-- JS CHECK on submit ends ##### -->
    </head>
    <body>
        <div id="wrapper">
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
                <?php require_once('../../header.php'); // include Header Portion ?>               
                <?php require_once('../../menu.php'); // include Menu Portion ?>
            </nav>
            <div id="page-wrapper">
                <section class="sec-viewpayreq">
                    <div class="row">
                        <div class="col-lg-6 col-md-6">
                            <!-- <h4 class="page-header"><b>Debit Note List</b></h4> -->
                            <h4 class="page-header p-2">Expense Bill Details</h4>
                        </div>
                        <div class="col-lg-6 col-md-6" style="padding-top: 35px;" align="right">
                            <!-- <a class="btn btn-primary" href="billlist.php">Expense Bill List</a> -->
                            <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
                        </div>
                      <!-- <div class="col-lg-12 col-md-12">
                         <h4 class="bg-info p-2 page-header">View Details</h4>
                      </div> -->
                      <!-- 
                         <?php //if(isset($msg)) { echo $msg; } ?> -->
                    </div>
                    <!-- <div class="row">
                      <div class="col-lg-12 col-md-12">
                         <div class="float-left">
                            <h5><b>Basic Info:-</b></h5>
                         </div>
                         <div class="float-right">
                            <?php if(isset($msg)){ ?>
                                <button onClick='javascript:history.go(-2)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
                            <?php }else{ ?>
                                <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
                            <?php } ?>
                         </div>
                      </div>
                    </div> -->
                    <?php 
                    $id=$_GET['id'];
                    $query = mysqli_query($con,"SELECT * FROM exp_suplr_bill_entry WHERE id='$id'");
                    $fetch = mysqli_fetch_object($query);
                    if($fetch->com_app_by!='' && $fetch->com_app_by!=NULL){
                        $com_app_by=$fetch->com_app_by;
                        $com_app_date=date("h:i a, d-m-Y",strtotime($fetch->com_app_date));
                        $com_app_byname=$db->shownamefromidAlt("fullname","mstr_emp","id=$com_app_by"); 
                    }
                    if($fetch->fin_app_by!='' && $fetch->fin_app_by!=NULL){
                        $fin_app_by=$fetch->fin_app_by;
                        $fin_app_byname=$db->shownamefromidAlt("fullname","mstr_emp","id=$fin_app_by");
                        $fin_app_date=date("h:i a, d-m-Y",strtotime($fetch->fin_app_date)); 
                    }

                    $doc_path=$fetch->doc_path;
                    if($doc_path!='' && $doc_path!=NULL){
                        //$doclink='<a href="'.$doc_path.'" target="_blank"><i class="fa fa-file-text-o" style="font-size: 15px;color: brown;"></i></a>';
                        $doclink='<a href="'.$doc_path.'" target="_blank"><img src="images/doc.png" height="15"></a>';
                    }else $doclink="N/A";
                    ?>
                    <div class="row">
                        <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>                          
                        <div class="col-lg-12 col-md-12">
                            <div class="panel-body">
                               <div class="table-responsive pt-2">
                                  <form class="form">
                                     <div class="form-body">
                                        <div class="form-row">
                                           <div class="col-xs-6 col-lg-4">
                                              <div class="form-group">
                                                 <label>Invoice Number :  </label>
                                                 <?php if($fetch->status=='3')echo $fetch->cinvno;else echo $fetch->invc_no; ?>
                                              </div>
                                           </div>
                                           <div class="col-xs-6 col-lg-4">
                                              <div class="form-group">
                                                 <label>organisation  : </label>
                                                 <?php     
                                                    $sqlqwerty=mysqli_query($con,"select organisation from `prj_organisation` where id='$fetch->orgid'");
                                                     $cntorg=mysqli_num_rows($sqlqwerty);
                                                     if($cntorg>0){
                                                      $fetchorg=mysqli_fetch_object($sqlqwerty);
                                                      $org=$fetchorg->organisation;
                                                     }else{
                                                      $org="NA";
                                                     } ?>
                                                 <?php  echo $org; ?>
                                              </div>
                                           </div>
                                           <div class="col-xs-6 col-lg-4">
                                              <div class="form-group">
                                                 <label>Supplier Company:  </label>
                                                 <?php    
                                                    $sqlprojnm=mysqli_query($con,"select companynm,id from `fin_local_supplier` where id='$fetch->suplr_comp_nm' and status='1'");
                                                    $fetchprojnm=mysqli_fetch_object($sqlprojnm); 
                                                    echo $fetchprojnm->companynm; ?>
                                              </div>
                                           </div>
                                        </div>
                                        <div class="form-row">
                                           <div class="col-xs-6 col-lg-4">
                                              <div class="form-group">
                                                 <label>Reference No. : </label>
                                                 <?php echo $fetch->refno; ?>
                                              </div>
                                           </div>
                                           <div class="col-xs-6 col-lg-4">
                                              <div class="form-group">
                                                 <label>State :  </label>
                                                 <?php     
                                                    $sqlqwerty=mysqli_query($con,"select sname from `prj_state` where id='$fetch->stateid'");
                                                    
                                                     $cntstate=mysqli_num_rows($sqlqwerty);
                                                     if($cntstate>0){
                                                      $fetchstate=mysqli_fetch_object($sqlqwerty);
                                                      $state=$fetchstate->sname;
                                                     }else{
                                                      $state="NA";
                                                     } ?>
                                                 <?php  echo $state;
                                                    ?>                         
                                              </div>
                                           </div>
                                           <div class="col-xs-6 col-lg-4">
                                              <div class="form-group">
                                                 <label>Supplier Name : </label>
                                                 <?php echo $fetch->suplr_cnct_nm; ?>
                                              </div>
                                           </div>
                                        </div>
                                        <div class="form-row">
                                           <div class="col-xs-6 col-lg-4">
                                              <div class="form-group">
                                                 <label>Invoice Type:  </label>
                                                 <?php echo $fetch->invc_typ; ?>
                                              </div>
                                           </div>
                                           <div class="col-xs-6 col-lg-4">
                                              <div class="form-group">
                                                 <label>GSTIN : </label>
                                                 <?php echo $fetch->gstin; ?>
                                              </div>
                                           </div>
                                           <div class="col-xs-6 col-lg-4">
                                              <div class="form-group">
                                                 <label>Supplier GST No : </label>
                                                 <?php echo $fetch->sulpr_gstno; ?>
                                              </div>
                                           </div>
                                        </div>
                                        <div class="form-row">
                                           <div class="col-xs-6 col-lg-4">
                                              <div class="form-group">
                                                 <label>Invoice Date : </label>
                                                 <?php echo $fetch->suplr_dt; ?>
                                              </div>
                                           </div>
                                           <div class="col-xs-6 col-lg-4">
                                              <div class="form-group">
                                                 <label>Created By : </label>
                                                 <?php     
                                                    $sqlqwerty=mysqli_query($con,"select fullname from `mstr_emp` where id='$fetch->created_by'");
                                                    $fetchqwerty=mysqli_fetch_object($sqlqwerty);    ?>
                                                 <?php echo "$fetchqwerty->fullname"; ?>
                                              </div>
                                           </div>
                                           <div class="col-xs-6 col-lg-4">
                                              <div class="form-group">
                                                 <label>Supplier Email ID: </label>
                                                 <?php echo $fetch->sulpr_mail; ?>
                                              </div>
                                           </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="col-xs-6 col-lg-4">
                                              <div class="form-group">
                                                 <label>Invoice Amount : </label>
                                                 &#x20B9; <?php echo $fetch->total_amount; ?>
                                              </div>
                                           </div>
                                           <div class="col-xs-6 col-lg-4">
                                              <div class="form-group">
                                                 <label>Created on: </label>
                                                 <?php echo $fetch->created_on; ?>
                                              </div>
                                           </div>
                                           <div class="col-xs-6 col-lg-4">
                                              <div class="form-group">
                                                 <label>Supplier Contact No : </label>
                                                 <?php if($fetch->suplr_cnct_no!=0)
                                                    {
                                                       echo $fetch->suplr_cnct_no;
                                                    }else{
                                                       echo "NA";
                                                    } ?>
                                              </div>
                                           </div>
                                        </div>
                                        <div class="form-row">
                                            <!-- Supplier Entity :---------------------Supplier HSN : Supplier Quantity : Supplier Rate :Supplier IGST : Supplier CGST :  Supplier SGST : Supplier Amount : Supplier Project : Supplier SUB PROJECT : Supplier BMS : -->
                                            <div class="col-xs-6 col-lg-4">
                                              <div class="form-group">
                                                 <label>Invoice Attachment : </label>
                                                 <?php echo $doclink; ?>
                                              </div>
                                           </div>
                                           <div class="col-xs-6 col-lg-4">
                                              <div class="form-group">
                                                 <label>Status : </label>
                                                 <?php 
                                                 if($fetch->status=='0')$stsname='<strong style="color:orange;">Pending</strong>';
                                                 else if($fetch->status=='3')$stsname='<strong style="color:red;">Cancelled</strong>';
                                                 else if($fetch->status=='2')$stsname='<strong style="color:yellowgreen">Commercial Approved</strong>';
                                                 else if($fetch->status=='1')$stsname='<strong style="color:green;">Approved</strong>';
                                                 echo $stsname; ?>
                                              </div>
                                           </div>
                                           <div class="col-xs-6 col-lg-4">
                                              <div class="form-group">
                                                 <label>Supplier Address : </label>
                                                 <?php echo $fetch->suplr_add; ?>
                                              </div>
                                           </div>
                                        </div>
                                     </div>
                                  </form>
                               </div>
                            </div><!--panel-body -->
                        </div>                         
                        <div class="col-lg-12 col-md-12">
                            <legend>
                            <h5 class="px-2"><b>Expense Info:-</b></h5>
                            </legend>
                            <div class="table-responsive">
                               <table class="table table-bordered" style="font-size: 11px;font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;">
                                    <tr class="active">
                                        <th width="15%">Entity</th>
                                        <th width="5%">HSN/SAC</th>
                                        <th width="4%" style="text-align: right;">QTY</th>
                                        <th width="6%" style="text-align: right;">Rate</th>
                                        <th width="3%">UOM</th>
                                        <th width="7%" style="text-align: right;">Amount</th>
                                        <th width="3%" style="text-align: right;">IGST</th>
                                        <th width="5%" style="text-align: right;">IGST Amnt</th>
                                        <th width="3%" style="text-align: right;">CGST</th>
                                        <th width="5%" style="text-align: right;">CGST Amnt</th>
                                        <th width="3%" style="text-align: right;">SGST</th>
                                        <th width="5%" style="text-align: right;">SGST Amnt</th>
                                        <!-- <th width="5%">Total GST Amount</th> -->
                                        <th width="7%" style="text-align: right;">Final Amnt</th>
                                        <th width="5%">Project</th>
                                        <th width="5%">Sub Project</th>
                                        <th width="5%">BMS</th>
                                    </tr>
                                    <?php
                                    $jrnlid=$fetch->id;                      
                                    $sqlquery=mysqli_query($con,"SELECT * from exp_splrbill_amount_dtl WHERE splrbllentryid='$id'");
                                    while($data=mysqli_fetch_object($sqlquery)){ ?>
                                        <tr>
                                            <td><?php 
                                                $entityqry=mysqli_query($con,"select * from prj_material where id='$data->entity'");
                                                $entitydt=mysqli_fetch_object($entityqry);
                                                echo ucwords(strtolower($entitydt->material_name)); ?>
                                            </td>
                                            <td><?php  echo $data->hsn;   ?></td>
                                            <td align="right"> <?php  echo $data->qty;  ?></td>
                                            <td align="right">&#x20B9;<?php  echo $data->rate;  ?></td>
                                            <td><?php 
                                            if($data->uom!=0){
                                            $entityqry=mysqli_query($con,"select uom from prj_material where id='$data->uom'");
                                            $entitydt=mysqli_fetch_object($entityqry);
                                            echo $entitydt->uom;
                                            }else{
                                            echo "NA";
                                            } ?></td>
                                            <td align="right">&#x20B9;<?php   echo $data->amount;   ?></td>
                                            <td align="right"><?php   echo $data->igstprcnt."%";   ?></td>
                                            <td align="right">&#x20B9;<?php echo $data->igstamnt; ?></td>
                                            <!-- new -->
                                            <td align="right"> <?php   echo $data->cgstprcnt."%";   ?></td>
                                            <td align="right">&#x20B9;<?php echo $data->cgstamnt; ?></td>
                                            <!-- new -->
                                            <td align="right"> <?php   echo $data->sgstprcnt."%";   ?></td>
                                            <td align="right">&#x20B9;<?php echo $data->sgstamnt; ?></td>
                                            <!-- new -->
                                            <!-- <td>&#x20B9;<?php   //echo $data->ttlgstamnt;   ?></td> -->
                                            <!-- new -->
                                            <td align="right">&#x20B9;<?php   echo $data->finalamnt;   ?></td>
                                            <td>
                                                <?php if($data->prj!=0){
                                                $sqlprojnm=mysqli_query($con,"SELECT pname,id FROM `prj_project` WHERE id='$data->prj' AND status='1'");
                                                $fetchprojnm=mysqli_fetch_object($sqlprojnm);
                                                echo $fetchprojnm->pname; 
                                                }else{
                                                echo "NA";
                                                } ?>                  
                                            </td>
                                            <td>
                                                <?php
                                                if($data->prj_sub!=0){
                                                $sqlprojnm=mysqli_query($con,"select spname,id from `prj_subproject` where id='$data->prj_sub'");
                                                $fetchprojnm=mysqli_fetch_object($sqlprojnm);
                                                echo $fetchprojnm->spname;
                                                }else{
                                                echo "NA";
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <?php 
                                                if($data->bms!=0){
                                                $sqlprojnm=mysqli_query($con,"select sub_bms,id from `prj_sub_bms` where id='$data->bms'");
                                                $fetchprojnm=mysqli_fetch_object($sqlprojnm);
                                                echo $fetchprojnm->sub_bms;
                                                }else{
                                                echo "NA";
                                                }?>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                    <tr>
                                        <th colspan="2" style="text-align:right;"> <?php echo "Total" ?></th>
                                        <th style="text-align:right;"><?php echo (int)$fetch->ttl_qty; ?></th>
                                        <td colspan="9">&nbsp;</td>
                                        <th style="text-align:right;">&#x20B9;<?php echo $fetch->total_amount; ?></th>
                                        <td colspan="3">&nbsp;</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12">
                            <div class="table-responsive">
                                <?php if($fetch->status=='0' && ($empid==536)){ ?>
                                    <legend><h5 class="px-2"><b>Approval Info:-</b></h5></legend>
                                    <div class="col-lg-12">              
                                        <div class="form-group">
                                            <label for="joborder">Commercial Description: </label>
                                        </div>
                                    </div>
                                    <form method="post" action="">     
                                        <div class="col-lg-12">
                                            <textarea name="com_desc" id="com_desc" class="form-control" style="float:right;"></textarea>
                                        </div>
                                        <div class="col-lg-9" style="padding-top:20px;">
                                            <div id="errordiv">
                                                <strong style="float:right;color:red;font-size:14px;margin-top:5px;" id="errormsg"></strong>
                                            </div>
                                        </div>
                                        <div class="col-lg-3" style="padding-top:20px;">
                                            <div class="form-group" style="padding-top:10px;">
                                                <input type="hidden" name="invno" value="<?=$fetch->invc_no?>">                
                                                <input type="hidden" name="exbid" value="<?=$fetch->id?>">                
                                                <input type="submit" name="cnclsbmt" id="cnclsbmt" value="Cancel" class="btn btn-danger" style="float:right;margin-left:5px;" onclick="return cnfrmcncl()">            
                                                <input type="submit" name="upratesbmt" id="upratesbmt" value="Approve" class="btn btn-success mr-2" style="float:right;" onclick="return cnfrmupdt()"> 
                                            </div>     
                                        </div>
                                    </form>
                                <?php }else if($fetch->status=='2'){ ?>
                                    <legend><h5 class="px-2"><b>Approval Info:-</b></h5></legend>
                                    <div class="col-lg-12"><label for="joborder">Commercial Description :</label></div>
                                    <div class="col-lg-12" style="margin-bottom: 15px;">
                                        <div class="form-group">
                                            <textarea name="com_desc" id="com_desc" class="form-control" style="float:right;" readonly><?=$fetch->com_desc?></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="alert alert-warning">
                                            <strong>Commercial Approval By <?=$com_app_byname?> at <?=$com_app_date?></strong>.
                                        </div>
                                    </div>
                                    <?php if($empid==765){ ?>
                                        <div class="col-lg-12"><label for="joborder">Finance Description :</label></div>
                                        <form method="post" action="">     
                                            <div class="col-lg-12">              
                                                <div class="form-group">
                                                    <textarea name="fin_desc" id="fin_desc" class="form-control" style="float:right;"><?php echo $fin_desc; ?></textarea>
                                                </div>
                                            </div>
                                            <div class="col-lg-9" style="padding-top:20px;">
                                                <div id="errordiv">
                                                    <strong style="float:right;color:red;font-size:14px;margin-top:5px;" id="errormsg"></strong>
                                                </div>
                                            </div>
                                            <div class="col-lg-3" style="padding-top:20px;">
                                                <div class="form-group" style="padding-top:10px;">
                                                    <input type="hidden" name="invno" value="<?=$fetch->invc_no?>">                
                                                    <input type="hidden" name="exbid" value="<?=$fetch->id?>">                
                                                    <input type="submit" name="cnclfinsbmt" id="cnclfinsbmt" value="Cancel" class="btn btn-danger" style="float:right;margin-left:5px;" onclick="return cnfrmfincncl()">            
                                                    <input type="submit" name="upratefinsbmt" id="upratefinsbmt" value="Approve" class="btn btn-success mr-2" style="float:right;" onclick="return cnfrmfinupdt()"> 
                                                </div>     
                                            </div>
                                        </form>
                                    <?php }
                                }else if($fetch->status=='1'){ ?>
                                    <legend><h5 class="px-2"><b>Approval Info:-</b></h5></legend> 
                                    <div class="col-lg-12"><label for="joborder">Commercial Description :</label></div>
                                    <div class="col-lg-12" style="margin-bottom: 15px;">
                                        <div class="form-group">
                                            <textarea name="com_desc" id="com_desc" class="form-control" style="float:right;" readonly><?=$fetch->com_desc?></textarea>
                                        </div>
                                    </div>                                   
                                    <div class="col-lg-12">
                                        <div class="alert alert-warning">
                                            <strong>Commercial Approval By <?=$com_app_byname?> at <?=$com_app_date?></strong>.
                                        </div>
                                    </div>
                                    <div class="col-lg-12"><label for="joborder">Finance Description :</label></div>
                                    <div class="col-lg-12" style="margin-bottom: 15px;">
                                        <div class="form-group">
                                            <textarea name="fin_desc" id="fin_desc" class="form-control" style="float:right;" readonly><?=$fetch->fin_desc?></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="alert alert-success">
                                            <strong>Finance Approval By <?=$fin_app_byname?> at <?=$fin_app_date?></strong>.
                                        </div>
                                    </div>
                                <?php }else if($fetch->status=='3'){
                                    ?><legend><h5 class="px-2"><b>Approval Info:-</b></h5></legend><?php
                                    if(isset($fin_app_byname) && $fin_app_byname!=''){ ?>
                                        <div class="col-lg-12"><label for="joborder">Commercial Description :</label></div>
                                        <div class="col-lg-12" style="margin-bottom: 15px;">
                                            <div class="form-group">
                                                <textarea name="com_desc" id="com_desc" class="form-control" style="float:right;" readonly><?=$fetch->com_desc?></textarea>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="alert alert-warning">
                                                <strong>Commercial Approval By <?=$com_app_byname?> at <?=$com_app_date?></strong>.
                                            </div>
                                        </div>
                                        <div class="col-lg-12"><label for="joborder">Finance Description :</label></div>
                                        <div class="col-lg-12" style="margin-bottom: 15px;">
                                            <div class="form-group">
                                                <textarea name="fin_desc" id="fin_desc" class="form-control" style="float:right;" readonly><?=$fetch->fin_desc?></textarea>
                                            </div>
                                        </div> 
                                        <div class="col-lg-12">
                                            <div class="alert alert-danger">
                                                <strong style="color:red">Cancelled By <?=$fin_app_byname?> (Finance End) at <?=$fin_app_date?></strong>.
                                            </div>
                                        </div>
                                    <?php }else{ ?>
                                        <div class="col-lg-12"><label for="joborder">Commercial Description :</label></div>
                                        <div class="col-lg-12" style="margin-bottom: 15px;">
                                            <div class="form-group">
                                                <textarea name="com_desc" id="com_desc" class="form-control" style="float:right;" readonly><?=$fetch->com_desc?></textarea>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="alert alert-warning">
                                                <strong style="color:red">Cancelled By <?=$com_app_byname?> (Commercial End) at <?=$com_app_date?></strong>.
                                            </div>
                                        </div>
                                    <?php }
                                } ?>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
        <?php require_once('../../footer.php'); ?>
        <script type="text/javascript">
            function cnfrmupdt(){
                var descps=$("#com_desc").val();
                if(descps ==''){
                    $("#errormsg").html("! Please Enter Description.");
                    $("#errordiv").show().delay(6000).fadeOut();
                    $("#com_desc").focus();
                    return false;
                }else return true;
            }

            function cnfrmcncl(){
                var descps=$("#com_desc").val();
                if(descps ==''){
                    $("#errormsg").html("! Please Enter Description.");
                    $("#errordiv").show().delay(6000).fadeOut();
                    $("#com_desc").focus();
                    return false;
                }else if(confirm("Are you sure to Cancel the Bill ?")){
                    return true;
                }else{
                    return false;
                }
            }
            function cnfrmfinupdt(){
                var descps=$("#fin_desc").val();
                if(descps ==''){
                    $("#errormsg").html("! Please Enter Description.");
                    $("#errordiv").show().delay(6000).fadeOut();
                    $("#fin_desc").focus();
                    return false;
                }else return true;
            }

            function cnfrmfincncl(){
                var descps=$("#fin_desc").val();
                if(descps ==''){
                    $("#errormsg").html("! Please Enter Description.");
                    $("#errordiv").show().delay(6000).fadeOut();
                    $("#fin_desc").focus();
                    return false;
                }else if(confirm("Are you sure to Cancel the Bill ?")){
                    return true;
                }else{
                    return false;
                }
            }
        </script>
        <script src="../../js/metisMenu.min.js"></script>
        <script src="../../js/startmin.js"></script>
    </body>
</html>
