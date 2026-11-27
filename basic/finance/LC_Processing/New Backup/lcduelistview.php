<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php //$todaydate = date("Y-m-d"); ?>

<!-- 
::Page Nomenclature::

# Module Name: Finance Module <Module name for which is it used>
# Page Name: lcasgnview.php <self page name>
# About Page: This page is used for LC Assign listing addition page.
# Creation By: Sambit Kumar Pati <who created the page>
# Creation Date: 2021-10-01 <page creation date>
# Modification By:  Trupti<who recently modified this page>
# Modification Date:  28/06/2022<page modification date>
# Linked Page(s): lcasgnlist.php   <pages name that link with this page>
# Database Tables: fin_lcasgn, fin_lcasgn_dtls, prj_supplier, prj_organisation, fin_bank, mstr_emp  <tables name that link with this page>
-->
<?php
if(isset($_POST['submit'])) // Add query
{  
  $id = $_GET['id'];
  //$dolrpyrqid= $id;
  $modify_by=$_SESSION['ERP_SESS_ID'];
  $dt = date("Y-m-d H:i:s");
  $spfydt = date('Y-m-d',strtotime($_POST['spfydt']));
  $msge= mysqli_real_escape_string($con, $_POST['msg']); 
  $apsts= mysqli_real_escape_string($con, $_POST['apsts']);
  $lcasgnID= mysqli_real_escape_string($con, $_POST['lcasgnID']);
  $lcnumID= mysqli_real_escape_string($con, $_POST['lcnumID']);

  if($apsts=='complete')
  { 
    $status='1';    
    $msg="LC Due List Completed Successfully ...";
  }
  if($apsts=='cancel')
  { 
    $status='2';
    $msg="LC Due List Cancelled Successfully ...";
  }

  $insertsql=mysqli_query($con,"INSERT INTO fin_lcasgn_stmt_aprv (fin_lcasgn_stmt_id,rcrdstatus,aprvr_id,dt,msg,updated_on) VALUES ('$id','$status','$modify_by','$spfydt','$msge','$dt')");
  $updatesql=mysqli_query($con,"UPDATE fin_lcasgn_dtls SET rcrdstatus='$status' WHERE id='$id'");

  //Update for LC Entry Complete
  $get_all_invoice=  mysqli_query($con,"SELECT Lcasgn_dtls.*, Lc_asgn.lcnumid
    FROM fin_lcasgn_dtls AS Lcasgn_dtls
    LEFT JOIN fin_lcasgn AS Lc_asgn ON Lcasgn_dtls.lcasgnid=Lc_asgn.id 
    WHERE Lcasgn_dtls.lcasgnid='".$lcasgnID."' AND Lc_asgn.aprv_status='2' ");
  $tot_count=0;
  foreach ($get_all_invoice as $key => $all_invoice_check) 
  {
    if ( $all_invoice_check['paid_status']==1 || $all_invoice_check['rcrdstatus']==2 ) //paid_status=paid or rcrdstatus=cancel
    {
      $tot_count += 1;
    }
    else
    {
      $tot_count=0;
    }
  }

  if ( $tot_count == ($get_all_invoice->num_rows) ) 
  {
    $updt_LCEntry = mysqli_query($con, "UPDATE `fin_lce` SET `status`='0'  WHERE `lcnum`='".$lcnumID."' ");
  } 

} 
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>LC Due : Suryam Group</title>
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
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
      <![endif]-->

       <!-- jQuery -->
       <script src="../../js/jquery.min.js"></script>
       <!-- Bootstrap Core JavaScript -->
       <script src="../../js/bootstrap.min.js"></script>
       <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
       <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
       <!-- DATETIMEPICKER CDNs -->
       <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

       <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
       <!-- DATETIMEPICKER CDNs -->

       <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
       <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
       <!--Choosen typing select style-->
       <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
       <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
       <script>
        $(function(){
          $('#issudt,#lstshipmntdt,#exprdt,#spfydt').datetimepicker({format:'YYYY-MM-DD'});
        });
      </script>

    </head>
    <body>
      <div id="wrapper">
        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
         <?php require_once('../../header.php'); // include Header Portion ?>          
         <?php require_once('../../menu.php'); // include Menu Portion ?>
       </nav>

       <script type="text/javascript">
        $(document).ready(function(){
          $("#submit").click(function()
          { 
            var apsts = $("#apsts").val();
            var spfydt = $("#spfydt").val();

            if( apsts =='')
            {
              $('#apsts').css("border","2px solid #ec1313");
              alert("Select Status Please");
              $('#apsts').focus();
              return false;
            }else if( spfydt =='')
            {
              $('#spfydt').css("border","2px solid #ec1313");
              alert("Select Specify Date");
              $('#spfydt').focus();
              return false;
            }
          })
        });
      </script>
      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h4 class="page-header">View Details</h4>
          </div><!-- 
            <?php //if(isset($msg)) { echo $msg; } ?> -->
          </div>
          <!-- /.row -->
          <div class="row">
            <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
            <?php if(isset($errmsg)) { echo "<h5><i style=color:red;><b>".$errmsg."</b></i></h5>"; } ?>
            <span style="float:right;">
              <a href="lcduelist.php"><button href="lcduelist.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button></a>
            </span>
            <?php 
            if(  isset($_GET['id']) )
            { 
              $id=$_GET["id"];
              $query = mysqli_query($con,"SELECT A.*, B.orgid, B.bnkid, B.splrid, B.cday, Org.organisation, Supl.supplier_name, LcName.lcnum, LcName.amnt, lclmtentry.fin_lclimit_id, lclmtentry.limits, lclmtentry.account_no, lclmtentry.fin_bankacc_id, lclmtentry.sanc_id_name, Ln_sanc.id, Ln_sanc.fin_inst_type, Ln_sanc.bank_nbfc_id
                FROM fin_lcasgn_dtls A 
                LEFT JOIN fin_lcasgn B ON A.lcasgnid = B.id 
                LEFT JOIN prj_organisation Org ON B.orgid = Org.id 
                LEFT JOIN prj_supplier Supl ON B.splrid = Supl.id 
                LEFT JOIN fin_lce LcName ON B.lcnumid = LcName.id 
                LEFT JOIN lclimitentry_type lclmtentry ON (LcName.issuebank = lclmtentry.fin_lclimit_id AND LcName.limits_type = lclmtentry.limits)
                LEFT JOIN fin_loan_sanction Ln_sanc ON lclmtentry.sanc_id_name = Ln_sanc.sanc_id
                WHERE A.id='".$id."' AND 
                Ln_sanc.id IN(SELECT MAX(id) FROM fin_loan_sanction WHERE finaldd_status ='1' GROUP BY sanc_id) 
                ORDER BY A.duedte DESC");

              $fetcheddata = mysqli_fetch_object($query); 

              if($fetcheddata->fin_inst_type=='NBFC/Others')
              {
                $nbfcqr = mysqli_query($con, "SELECT * FROM `fin_nbfc` WHERE `id`=".$fetcheddata->bank_nbfc_id." AND `status`='1'");
                $gtnbfc = mysqli_fetch_object($nbfcqr);
                $institutename= $gtnbfc->nbfcname;
              }

              if($fetcheddata->fin_inst_type=='Bank')
              {
                $bnknameqry=mysqli_query($con,"SELECT * FROM `fin_bankname` WHERE `id`=".$fetcheddata->bank_nbfc_id);
                $getbnkname = mysqli_fetch_object($bnknameqry);
                $institutename= $getbnkname->bankname;
              }

              if ($fetcheddata->account_no!='') 
              {
                $account_no=$fetcheddata->account_no;
              }
              else
              {
                $bank_account = mysqli_query($con,"SELECT * FROM `fin_bankaccount` WHERE orgid='".$fetcheddata->orgid."' AND id='".$fetcheddata->fin_bankacc_id."' AND `status`='1' ORDER BY `accnm` ASC");
                $getbnk_acc = mysqli_fetch_object($bank_account);
                $account_name=$getbnk_acc->accnm;
                $account_no=$getbnk_acc->accntnum. "(".$account_name.")";
              }

              $invc_no = mysqli_query($con,"SELECT * FROM prj_dispatch WHERE unique_id = '".$fetcheddata->PO_uniq_id."' AND id='".$fetcheddata->prj_dispatch_id."' order by `id` desc");
              $data_invc_no=mysqli_fetch_object($invc_no);
              ?>
              <div class="col-lg-12">
               <legend><h5><b>Basic Info:-</b></h5></legend>
               <div class="panel-body">
                <div class="table-responsive">
                  <h4><b><?php echo $fetcheddata->organisation; ?></b></h4>

                  <div class="col-lg-6">
                    <label>Bank Name :</label>
                    <?php echo $institutename; ?>
                    <br>
                    <label>Account Number :</label>
                    <?php echo $account_no; ?>
                    <br>
                    <label>LC Number :</label>
                    <?php echo $fetcheddata->lcnum; ?>
                    <br>
                    <label>LC Amount :</label>
                    &#8377;<?php echo " ".$fetcheddata->amnt; ?>
                    <br>
                    <label>Invoice Number :</label>
                    <?php echo " ".$data_invc_no->inv_no; ?>
                    <br>
                    <label>Loan Type :</label>
                    <?php echo " ".$fetcheddata->limits; ?>
                  </div>

                  <div class="col-lg-6">
                    <label>Invoice Amount :</label>
                    &#8377;<?php echo " ".$fetcheddata->invcamnt; ?>
                    <br>
                    <label>Invoice Date :</label>
                    <?php echo date('d-m-Y', strtotime($data_invc_no->invc_dte) ); ?>
                    <br>
                    <label>Due Date :</label>
                    <?php $duedte= date('d-m-Y', strtotime($data_invc_no->invc_dte. ' + '.$fetcheddata->cday.' days'));echo $duedte; ?>
                    <br>
                    <label>Credit Days :</label>
                    <?php echo $fetcheddata->cday; ?>
                    <br>
                    <label>Supplier :</label>
                    <?php echo $fetcheddata->supplier_name; ?>
                  </div>

                </div>
                <legend><h5><b>LC Due Update Details: </b></h5></legend>
                <table class="table table-bordered">
                  <thead>
                    <tr>
                      <th>Date:</th>
                      <th>Action</th>
                      <th>Actions By</th>
                      <th>Actions On</th>
                      <th>Message</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php 
                    $ttlpramnt=0;
                    //echo "SELECT x.*,y.`fullname` FROM `fin_lcasgn_stmt_aprv` x,`mstr_emp` y WHERE x.`aprvr_id`=y.`id` and x.`fin_lcasgn_stmt_id`='$id' order by x.`id` desc";
                    $sqlquery=mysqli_query($con,"SELECT x.*,y.`fullname` FROM `fin_lcasgn_stmt_aprv` x,`mstr_emp` y WHERE x.`aprvr_id`=y.`id` and x.`fin_lcasgn_stmt_id`='$id' order by x.`id` desc");
                    $cntdt=mysqli_num_rows($sqlquery); 
                    if($cntdt>0){
                      while($data=mysqli_fetch_object($sqlquery)){ ?>
                        <tr>
                          <td><?php  echo $data->updated_on; ?></td>
                          <td><?php
                          if($data->rcrdstatus=='0'){ echo "<span style='color:brown'><b>live</b></span>"; }
                          if($data->rcrdstatus=='1'){ echo "<span style='color:blue'><b>Completed</b></span>"; }
                          if($data->rcrdstatus=='2'){ echo "<span style='color:red'><b>Cancel</b></span>"; }      
                        ?></td>
                        <td><?php echo $data->fullname; ?></td>
                        <td><?php echo $data->dt; ?></td>
                        <td><?php echo $data->msg; ?></td>
                      </tr>
                    <?php  } }else{ ?>
                      <tr>
                        <th colspan='5'>No Records Found</th>
                      </tr>
                    <?php } ?>
                  </tbody>
                </table>
                
                <?php 
                if(  isset($_GET['stts']) ){
                  if( $fetcheddata->rcrdstatus=='0' AND $fetcheddata->paid_status=='0' ){ ?>
                    <form name="form" method="POST" class="forms-sample">

                      <input type="hidden" name="lcnumID" value="<?php echo $fetcheddata->lcnum; ?>">
                      <input type="hidden" name="lcasgnID" value="<?php echo $fetcheddata->lcasgnid; ?>">

                      <legend><h5><b>Update Status:</b></h5></legend>
                      <div class="col-lg-12">
                        <fieldset>
                          <div class="col-lg-6">
                            <div class="form-group">
                              <label for="ltr_ctg_nm">Update Status :</label>
                              <select class="form-control" name="apsts" id="apsts">
                                <option value="">---SELECT STATUS---</option>
                                <!-- <option value="complete">Complete</option> -->
                                <option value="cancel">Cancel</option>
                              </select>
                            </div>
                          </div>      
                          <div class="col-lg-6" id="vldupto">
                            <div class="form-group">
                              <label for="ltr_ctg_nm">Specify Date ( Initially Today's Date ) :</label>
                              <div class="input-group">
                                <input type="text" name="spfydt" id="spfydt"  class="form-control" placeholder="Select Valid Upto Date" value="<?php// echo $todaydate;  ?>" autocomplete="off">
                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                              </div>
                            </div>
                          </div>
                          <div class="col-lg-6">
                            <div class="form-group">
                              <label for="ltr_ctg_nm">Add Message :</label>
                              <textarea name="msg" id="msg" class="form-control"  rows="1" cols="40"  placeholder="Reason / Description Here" style="resize:none" required></textarea>
                            </div>
                          </div>
                          <div class="col-lg-6">
                            <div class="form-group">
                              <input type="submit" name="submit" id="submit" value="UPDATE STATUS" class="btn btn-primary" style="margin-top:20px">
                            </div>
                          </div>
                        </fieldset>
                      </div>
                    </form>
                  <?php } 
}  // new variable
?>

</div>
<!-- /.table-responsive -->
</div>
<?php } ?>
<!-- /.panel-body --><!--  -->              
</div>
<!-- /.panel -->
</div>              
<!-- //Body Ends Here sd-->      
</div>
<!-- /.row -->
</div>
<!-- /#page-wrapper sdf-->
<?php require_once('../../footer.php'); ?>
</div>
<!-- /#wrapper -->
<!-- #################################################### -->
<script type="text/javascript">

</script>
<script type="text/javascript">
  $(function(){
    $("#apsts").chosen();
  });
</script>
<!-- Metis Menu Plugin JavaScript -->
<script src="../../js/metisMenu.min.js"></script>

<!-- Custom Theme JavaScript -->
<script src="../../js/startmin.js"></script>
</body>
</html>
