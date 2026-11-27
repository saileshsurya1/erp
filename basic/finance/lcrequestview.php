<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>



<!-- 

::Page Nomenclature::



# Module Name: Finance Module <Module name for which is it used>

# Page Name: lcrequestview.php  <self page name>

# About Page: This page is used for lc add page.

        

# Creation By: Saheb sir <who created the page>

# Creation Date: 2021-08-02 <page creation date>



# Modification By: Sambit Kumar Pati <who recently modified this page>

# Modification Date: 2021-08-31 <page modification date>



# Linked Page(s): lcentry.php,lcreqlist.php <pages name that link with this page>

# Database Tables: lcr, lcr_req_aprv,lcr_other_terms, lcr_po_dtls <tables name that link with this page>



-->

<?php

if(isset($_POST['approve'])) // Add query      

{  

  $id = $_GET['id'];

  $dolrpyrqid= $id;

  $modify_by=$_SESSION['ERP_SESS_ID'];

  $dt = date("Y-m-d H:i:s");

  $msge= mysqli_real_escape_string($con, $_POST['msg']); 

  $apsts= mysqli_real_escape_string($con, $_POST['apsts']);



$aprvl_status= "" ;

$commhdid = array("327","18","328","338");       // Commercial Dept Approval IDs   

                                      // Ashutosh=327 Sambit = 328  sisir sir = 18

$finempid = array("281","74","395");   // Financial Dept Approval IDs  

                              //     Bikash Sir=281   Sushant sir=74 

$finhdid = array("13","8","216","89");    // Financial Dept Approval IDs

/*  lalit sir =216  Aurobinda sir=13  Jems sir=8     43=samarendra sangram sir*/



if (in_array($_SESSION['ERP_SESS_ID'], $commhdid)) {

  $aprvl_status= "1" ;

  $hold_aprvl_status= "0" ;

}

else if (in_array($_SESSION['ERP_SESS_ID'], $finempid)) {

  $aprvl_status= "2";

  $hold_aprvl_status= "1";

}

else if (in_array($_SESSION['ERP_SESS_ID'], $finhdid)) {

//$adtn=" AND x.`aprvl_status`= '2' ";

  $aprvl_status= "3";

  $hold_aprvl_status= "2";

}



  if($apsts == 'hold')

  { 

    $insertsql=mysqli_query($con,"INSERT INTO fin_lcr_req_aprv (lc_rq_id,aprvr_stg,holdonstatus,aprvr_id,msg,updated_on) VALUES ('$id','$hold_aprvl_status','1','$modify_by','$msge','$dt')");

    $updatesql=mysqli_query($con,"UPDATE  fin_lcr  SET hold_status='1',recheck_status='0' WHERE  id='$id' ");

    $msg="LC Request on Hold ...";

  }

  if($apsts=='cancel')

  {

    

    $status='0';

    $insertsql=mysqli_query($con,"INSERT INTO fin_lcr_req_aprv (lc_rq_id,aprvr_stg,holdonstatus,aprvr_id,msg,updated_on) VALUES ('$id','4','0','$modify_by','$msge','$dt')");

    $updatesql=mysqli_query($con,"UPDATE fin_lcr SET aprv_status='4',hold_status='0',recheck_status='0' WHERE id='$id'");

    $msg="LC Request Cancelled Successfully ...";

  }

  if($apsts=='approve')

  { 

    $insertsql=mysqli_query($con,"INSERT INTO fin_lcr_req_aprv (lc_rq_id,aprvr_stg,holdonstatus,aprvr_id,msg,updated_on) VALUES ('$id','$aprvl_status','0','$modify_by','$msge','$dt')");

    $updatesql=mysqli_query($con,"UPDATE  fin_lcr  SET hold_status='0', aprv_status='$aprvl_status',recheck_status='0' WHERE  id='$id' ");

    $msg="Approval done ...";

  }

  if($apsts=='recheck')

  {

    $datamove=mysqli_query($con,"DELETE FROM fin_lcr_req_aprv WHERE lc_rq_id='$id' AND aprvr_stg<>'0' ");

    $qweqlqry=mysqli_query($con,"UPDATE  fin_lcr  SET hold_status='0', aprv_status='0',recheck_status='1' WHERE  id='$id'");

  }

} ?>

<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Expenses : Suryam Group</title>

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

        <link rel="shortcut icon" href="images/favicon.png"/>

        <!--Clock-->

        <script src="../js/clock.js" type="text/javascript"></script>

        <!--//Clock-->

        <script>

        $(document).ready(function() { 

          startclock ();

        })

        </script>

        <!--Choosen typing select style-->

        <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">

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

            <!-- Navigation -->

            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">

         <?php require_once('../header.php'); // include Header Portion ?>          

         <?php require_once('../menu.php'); // include Menu Portion ?>

            </nav>









<script type="text/javascript">

$(document).ready(function(){

    $("#submit").click(function()

    { 

      var apsts = $("#apsts").val();

      if( apsts =='')

      {

        $('#apsts').css("border","2px solid #ec1313");

        alert("Select Status Please");

        $('#apsts').focus();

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

            <?php    

            $id=$_GET['id'];

            // echo "$id";

          $query = mysqli_query($con,"SELECT x.*,y.`organisation`,z.`supplier_name`,a.`pname`,c.`fullname` FROM `fin_lcr` x,`prj_organisation` y,`prj_supplier` z ,`prj_project` a,`mstr_emp` c WHERE x.`org`=y.`id` and x.`status`='1' and x.`party`=z.`id` and x.`pr_id`=a.`id` and x.`enter_by`=c.`id` and x.`id`='$id'");

          $fetch = mysqli_fetch_object($query); ?>

                <!-- /.row -->

                <div class="row">

                  <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>

                    <span style="float:right;">

                    <?php if(isset($msg)){ ?>

                       <button onClick='javascript:history.go(-2)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>

                     <?php }else{ ?>

                      <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>

                    <?php } ?>

                   </span>    

          <div class="col-lg-12">

             <legend><h5><font size="3"><b>Basic Info:-</b></font></h5></legend>

              <div class="panel-body">

                <div class="table-responsive">

                   <div class="col-lg-12">



                        <h5><font size="3"><b><?php echo $fetch->organisation; ?></b></font></h5>

                        <div class="col-lg-6">

                          <div class="form-group">

                            <label>Purpose :</label>

                            <?php echo $fetch->purpose; ?>

                          </div>

                        </div>

                        <div class="col-lg-6">

                          <div class="form-group">

                            <label>Credit Days :</label>

                            <?php echo $fetch->cday; ?>

                          </div>

                        </div>

                        <div class="col-lg-6">

                          <div class="form-group">

                          <label>Expected Supply Date :</label>

                          <?php echo $fetch->esd; ?>

                          </div>

                        </div>

                        <div class="col-lg-6">

                          <div class="form-group">

                            <label>Expected Expire Date :</label>

                            <?php echo $fetch->eed; ?>

                          </div>

                        </div>

                        <div class="col-lg-6">

                          <div class="form-group">

                            <label>Status :</label>

                            <?php if($fetch->hold_status=='1'){

                              echo "<span style='color:red'><b>On Hold</b></span>";

                            }else{

                              if($fetch->aprv_status=='0'){ echo "<span style='color:brown'><b>Raised</b></span>"; }

                              if($fetch->aprv_status=='1'){ echo "<span style='color:blue'><b>Passed</b></span>"; }

                              if($fetch->aprv_status=='2'){ echo "<span style='color:aqua'><b>Approved</b></span>"; }

                              if($fetch->aprv_status=='3'){ echo "<span style='color:green'><b>Generated</b></span>"; }

                              if($fetch->aprv_status=='4'){ echo "<span style='color:green'><b>Cancel</b></span>"; }

                            }

                            ?>

                          </div>

                        </div>

                  </div>



<legend><h5><b>PO Details: </b></h5></legend>

<div class="col-lg-12">            

<div class="col-lg-6">

<table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">

  <thead>

    <tr>

        <th style="text-align: center;">PO No.</th>

        <th style="text-align: center;">Amount</th>

    </tr>

  </thead>

  <tbody>

<?php

$ttlpramnt=0;

$sqlquery=mysqli_query($con,"SELECT x.*,y.`po_no` as ponoorginal FROM `fin_lcr_po_dtls` x,`prj_po_order` y WHERE x.`po_no`=y.`id` and x.`status`='1' and x.`lcr_id`='$id'  ");

while($data=mysqli_fetch_object($sqlquery)){ ?>

    <tr>

      <td style="text-align: center;">

        <?php echo $data->ponoorginal;

          ?>

      </td>

      <td style="text-align: center;">

            <?php echo $data->amnt; 

            ?>

      </td>

    </tr>

<?php } ?>

  </tbody>

</table> 

</div>

</div>





<legend><h5><b>Other Terms Details: </b></h5></legend>

<div class="col-lg-12">

<div class="col-lg-3">

<table id="dlrtbl" class="table table-striped table-hover table-bordered">

  <thead>

    <tr>

        <th>Other Terms</th>

    </tr>

  </thead>

  <tbody>

<?php

$ttlpramnt=0;

$sqlquery=mysqli_query($con,"SELECT * FROM `fin_lcr_other_terms` WHERE lcr_id='$id'  ");



while($data=mysqli_fetch_object($sqlquery)){ ?>

    <tr>

      <td>

        <?php echo $data->txt;

          ?>

      </td>



    </tr>

<?php } ?>

  </tbody>

</table>

</div>



</div>



</div>

                <legend><h5><b>Approval Details: </b></h5></legend>

                <table class="table table-bordered">

                <thead>

                      <tr>

                        <th>Date:</th>

                        <th>Approval Stage Status</th>

                        <th>Approved By</th>

                        <th>Message</th>

                      </tr>

                </thead>

                <tbody>

                      <?php 

$ttlpramnt=0;



$sqlquery=mysqli_query($con,"SELECT x.* , y.`fullname` FROM `fin_lcr_req_aprv` x , mstr_emp y WHERE x.`aprvr_id`=y.`id` and x.`lc_rq_id`='$id' order by x.`id` desc");

$cntdt=mysqli_num_rows($sqlquery); 

if($cntdt>0){

while($data=mysqli_fetch_object($sqlquery)){ ?>

                        <tr>

                          <td><?php  echo $data->updated_on; ?></td>

                          <td><?php  

                          if($data->holdonstatus=='1'){

                            echo "<span style='color:red'><b>On Hold</b></span>";

                          }else{

                            if($data->aprvr_stg=='0'){ echo "<span style='color:brown'><b>Raised</b></span>"; }

                            if($data->aprvr_stg=='1'){ echo "<span style='color:blue'><b>Passed</b></span>"; }

                            if($data->aprvr_stg=='2'){ echo "<span style='color:aqua'><b>Approved</b></span>"; }

                            if($data->aprvr_stg=='3'){ echo "<span style='color:green'><b>Generated</b></span>"; }

                            if($data->aprvr_stg=='4'){ echo "<span style='color:green'><b>Cancel</b></span>"; }

                          }

                          ?></td>

                          <td><?php  echo $data->fullname; ?></td>

                          <td><?php  echo $data->msg; ?></td>

                        </tr>

<?php  } }else{ ?>

<tr>

  <td colspan='4'>No Records Found</td>

</tr>

<?php } ?>

                      </tbody>

                </table>

<!-- only when approval needed ... !!! --> 





<?php

$aprvl_status= '';

$commhdid = array("327","18","328","338");// Commercial Dept Approval IDs

// Ashutosh=327 Sambit = 328  sisir sir = 18

$finempid = array("281","74","395"); // Financial Dept Approval IDs 

//     Bikash Sir=281   Sushant sir=74

$finhdid = array("13","8","216","89");    // Financial Dept Approval IDs

/*  lalit sir =216  Aurobinda sir=13  Jems sir=8     43=samarendra sangram sir */

if (in_array($_SESSION['ERP_SESS_ID'], $commhdid)) {

  $aprvl_status= '0';

}

else if (in_array($_SESSION['ERP_SESS_ID'], $finempid)) {

//$adtn=" AND x.`aprvl_status`= '1' ";

  $aprvl_status= '1';

}

else if (in_array($_SESSION['ERP_SESS_ID'], $finhdid)) {

//$adtn=" AND x.`aprvl_status`= '2' ";

  $aprvl_status= '2' ;

}

        // $sql=mysqli_query($con,"SELECT * FROM `chq_asgn_po` WHERE `chq_isue_id`='$id' ORDER BY id DESC LIMIT 1");

        // $cnt=mysqli_num_rows($sql);

        // if($cnt>0){

        //   $data=mysqli_fetch_object($sql);

        //   $asgnid=$data->id;

          $aprvlstg=$fetch->aprv_status;



          

                //$aprvrid = array("215","287","74","216"); // Approval IDs

          if($aprvlstg==$aprvl_status){ ?>

            <form name="form" method="POST" class="forms-sample">

          <fieldset>

                    <legend><h5><b>Update Cheque Assign Status:</b></h5></legend> 

                      <div class="col-lg-12">

                        <div class="col-lg-4">

                            <div class="form-group">

                              <label for="ltr_ctg_nm">Update Status :</label>

                              <select class="form-control" name="apsts" id="apsts">

                                <option value="">---SELECT STATUS---</option>

                                <option value="approve">Approve</option>



                                <?php if($aprvlstg!='0'){ ?>

                                <option value="recheck">Recheck</option>

                                <?php } ?>

                                <option value="cancel">Cancel</option>

                                <option value="hold">Hold</option>

                              </select>

                            </div>

                        </div>

                        <div class="col-lg-4">

                            <div class="form-group">

                              <label for="ltr_ctg_nm">Add Message :</label>

                              <textarea name="msg" id="msg" class="form-control"  rows="1" cols="40"  placeholder=" description of expenses" style="resize:none" required></textarea>

                              <input type="hidden" name="asgnid" id="asgnid" value="<?php echo $asgnid; ?>">

                              <input type="hidden" name="chq_rq_id" id="chq_rq_id" value="<?php echo $chq_rq_id; ?>">

                            </div>

                        </div>

                        <div class="col-lg-4">

                          <div class="form-group">

                            <input type="submit" name="approve" id="submit" value="APPR0VE" class="btn btn-success" style="margin-top:20px">

                          </div>

                        </div>

                  </div>

          </fieldset>

        </form>

<?php }  ?>

                                </div>

                                <!-- /.table-responsive -->

                            </div>

                            <!-- /.panel-body --><!--  -->

              

                        </div>

                        <!-- /.panel -->

                    </div>              

         <!-- //Body Ends Here -->      

                </div>

                <!-- /.row -->

            </div>

            <!-- /#page-wrapper -->

        <?php require_once('../footer.php'); ?>

        </div>

        <!-- /#wrapper -->

        <!-- #################################################### -->

        <script type="text/javascript">

             

        </script>

          <script type="text/javascript">

          $(function(){    

          $("#apsts").chosen();

          //$("#isuebnk").chosen();

          //$("#subproj").chosen();

          });

          </script>

        <!-- Metis Menu Plugin JavaScript -->

        <script src="../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../js/startmin.js"></script>

    </body>

</html>

