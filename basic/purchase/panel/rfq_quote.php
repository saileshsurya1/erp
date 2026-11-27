<?php 
error_reporting(E_ALL);
require_once('../../config.php'); 
//session_start();
?>

<?php
if(isset($_POST['quotesbmt'])) // Add query
{
         $last_id_qry = mysqli_query($con,"SELECT `quote_no` FROM `prj_cs_quotation` order by `id` DESC limit 1;");
                            $count = mysqli_num_rows($last_id_qry);
                             
                             if($count >= 1) {
                            $get_last_id = mysqli_fetch_object($last_id_qry);
                            $quote_no = $get_last_id->quote_no+1;
                             } else {
                            $quote_no = 1;
                             }
  //$quote_no = $quote_no;
  $rfq_no = $_POST['rfq_no'];
  $prj_id = $_POST['prj_id'];
  //$sp_id = $_POST['sp_id'];
  $org_id = $_POST['org_id'];
  $gst_no = $_POST['gst_no'];
  $project_contact = $_POST['project_contact'];
  $phone_no = $_POST['phone_no'];
  $mail_id = $_POST['mail_id'];
  $supl_name = $_POST['supl_name'];
  $supl_address = mysqli_real_escape_string($con,$_POST['supl_address']);
  $supl_gst = $_POST['supl_gst'];
  $supl_mail = $_POST['supl_mail'];
  $supl_contact = $_POST['supl_contact'];
  $transport = $_POST['transport'];
  $transport_rate = $_POST['transport_rate'];
  $transport_gst_rate = $_POST['transport_gst_rate'];
  $transport_amount = $_POST['transport_amount'];
  $transport_gst_amount = $_POST['transport_gst_amount'];
  $transport_total = $_POST['transport_total'];
  $inspection = $_POST['inspection'];
  $inspection_rate = $_POST['inspection_rate'];
  $inspection_gst_rate = $_POST['inspection_gst_rate'];
  $inspection_amount = $_POST['inspection_amount'];
  $inspection_gst_amount = $_POST['inspection_gst_amount'];
  $inspection_total = $_POST['inspection_total'];
  $total_sum_amount = $_POST['total_sum_amount'];
  $total_sum_gst = $_POST['total_sum_gst'];
  $total_sum_all = $_POST['total_sum_all'];
  $warranty = $_POST['warranty'];
  $warranty_days = $_POST['warranty_days'];
  $billing_address_name = $_POST['billing_address_name'];
  $billing_address = $_POST['billing_address'];
  $shipping_address_name = $_POST['shipping_address_name'];
  $shipping_address = $_POST['shipping_address'];
  $other_terms = $_POST['other_terms'];
  $delivery_schedule = $_POST['delivery_schedule'];
  $created_on = date('Y-m-d H:i:s');
  $random = date('Ymdhis');

  $query = "INSERT INTO `prj_cs_quotation` (`unique_id`,`po_type`,`quote_no`,`rfq_no`,`prj_id`,`org_id`,`gst_no`,`project_contact`,`phone_no`,`mail_id`,`supl_name`,`supl_address`,`supl_gst`,`supl_mail`,`supl_contact`,`transport`,`transport_rate`,`transport_gst_rate`,`transport_amount`,`transport_gst_amount`,`transport_total`,`inspection`,`inspection_rate`,`inspection_gst_rate`,`inspection_amount`,`inspection_gst_amount`,`inspection_total`,`total_sum_amount`,`total_sum_gst`,`total_sum_all`,`warranty`,`warranty_days`,`billing_address_name`,`billing_address`,`shipping_address_name`,`shipping_address`,`other_terms`,`delivery_schedule`,`created_on`,`status`) VALUES ('$random','po_order','$quote_no','$rfq_no','$prj_id','$org_id','$gst_no','$project_contact','$phone_no','$mail_id','$supl_name','$supl_address','$supl_gst','$supl_mail','$supl_contact','$transport','$transport_rate','$transport_gst_rate','$transport_amount','$transport_gst_amount','$transport_total','$inspection','$inspection_rate','$inspection_gst_rate','$inspection_amount','$inspection_gst_amount','$inspection_total','$total_sum_amount','$total_sum_gst','$total_sum_all','$warranty','$warranty_days','$billing_address_name','$billing_address','$shipping_address_name','$shipping_address','$other_terms','$delivery_schedule','$created_on','1')";




  $sql = mysqli_query($con , $query);
$last_id = mysqli_insert_id($con);
   
  if ($sql) {
    
    $mat_id = count($_POST['matid']);
    for ($i=0; $i < $mat_id ; $i++) { 

          $matid = $_POST['matid'][$i];
          $specs = $_POST['specs'][$i];
          $hsn_code = $_POST['hsn_code'][$i];
          $qty = $_POST['qty'][$i];
          $rate = $_POST['rate'][$i];
          $gst_rate = $_POST['gst_rate'][$i];
          $amount = $_POST['amount'][$i];
          $gst_amount = $_POST['gst_amount'][$i];
          $total_amount = $_POST['total_amount'][$i];

        $new_query = "INSERT INTO `prj_cs_quotation_material` (`matid`, `specs`, `hsn_code`, `qty`, `rate`, `gst_rate`, `amount`, `gst_amount`, `total_amount`, `unique_id`, `status`) VALUES ('$matid' , '$specs', '$hsn_code', '$qty', '$rate', '$gst_rate', '$amount', '$gst_amount', '$total_amount', '$random', '1')";


        $new_sql = mysqli_query($con, $new_query);
    }

    $pay = count($_POST['pay_terms']);
    for ($j=0; $j < $pay ; $j++) { 

          $pay_terms = $_POST['pay_terms'][$j];

        $new_query_pay = "INSERT INTO `prj_cs_quotation_payterm` (`pay_terms`, `unique_id`, `status`) VALUES ('$pay_terms' , '$random', '1')";

        $new_sql_pay = mysqli_query($con, $new_query_pay);
    }
  }


  if($sql) {
 include_once('purchseqtcn.php'); 

    $msg="Your Quotation Submitted Successfully."; 


     } 
}
?>
<?php 
if(isset($_POST['upquotesbmt'])){

$id = $_GET['id'];
  $supl_name = $_POST['supl_name'];
  $supl_address = mysqli_real_escape_string($con,$_POST['supl_address']);
  $supl_gst = $_POST['supl_gst'];
  $supl_mail = $_POST['supl_mail'];
  $supl_contact = $_POST['supl_contact'];
  $transport = $_POST['transport'];
  $transport_rate = $_POST['transport_rate'];
  $transport_gst_rate = $_POST['transport_gst_rate'];
  $transport_amount = $_POST['transport_amount'];
  $transport_gst_amount = $_POST['transport_gst_amount'];
  $transport_total = $_POST['transport_total'];
  $inspection = $_POST['inspection'];
  $inspection_rate = $_POST['inspection_rate'];
  $inspection_gst_rate = $_POST['inspection_gst_rate'];
  $inspection_amount = $_POST['inspection_amount'];
  $inspection_gst_amount = $_POST['inspection_gst_amount'];
  $inspection_total = $_POST['inspection_total'];
  $total_sum_amount = $_POST['total_sum_amount'];
  $total_sum_gst = $_POST['total_sum_gst'];
  $total_sum_all = $_POST['total_sum_all'];
  $warranty = $_POST['warranty'];
  $warranty_days = $_POST['warranty_days'];

  $other_terms = $_POST['other_terms'];
  $delivery_schedule = $_POST['delivery_schedule'];


$upqry = "UPDATE `prj_cs_quotation` SET `supl_name`='$supl_name',`supl_address`='$supl_address',`supl_gst`='$supl_gst',`supl_mail`='$supl_mail',`supl_contact`='$supl_contact',`transport`='$transport',`transport_rate`='$transport_rate',`transport_gst_rate`='$transport_gst_rate',`transport_amount`='$transport_amount',`transport_gst_amount`='$transport_gst_amount',`transport_total`='$transport_total',`inspection`='$inspection',`inspection_rate`='$inspection_rate',`inspection_gst_rate`='$inspection_gst_rate',`inspection_amount`='$inspection_amount',`inspection_gst_amount`='$inspection_gst_amount',`inspection_total`='$inspection_total',`total_sum_amount`='$total_sum_amount',`total_sum_gst`='$total_sum_gst',`total_sum_all`='$total_sum_all',`warranty`='$warranty',`warranty_days`='$warranty_days',`other_terms`='$other_terms',`delivery_schedule`='$delivery_schedule' WHERE `id`=".$id;

$upsql = mysqli_query($con,$upqry);

if($upsql){


     $deleteqry1 =mysqli_query($con , "DELETE from `prj_cs_quotation_material` where `unique_id`='$_POST[unique_id]'");

   // $deleteqry2 =mysqli_query($con , "DELETE from `prj_quotation_pr_no` where `unique_id`='$_POST[unique_id]'");

    $deleteqry3 =mysqli_query($con , "DELETE from `prj_cs_quotation_payterm` where `unique_id`='$_POST[unique_id]'");

    $mat_id = count($_POST['matid']);
    for ($i=0; $i < $mat_id ; $i++) { 

       $unique_id= $_POST['unique_id'];

          $matid = $_POST['matid'][$i];
          $specs = $_POST['specs'][$i];
          $hsn_code = $_POST['hsn_code'][$i];
          $qty = $_POST['qty'][$i];
          $rate = $_POST['rate'][$i];
          $gst_rate = $_POST['gst_rate'][$i];
          $amount = $_POST['amount'][$i];
          $gst_amount = $_POST['gst_amount'][$i];
          $total_amount = $_POST['total_amount'][$i];

        $new_query = "INSERT INTO `prj_cs_quotation_material` (`matid`, `specs`, `hsn_code`, `qty`, `rate`, `gst_rate`, `amount`, `gst_amount`, `total_amount`, `unique_id`, `status`) VALUES ('$matid' , '$specs', '$hsn_code', '$qty', '$rate', '$gst_rate', '$amount', '$gst_amount', '$total_amount', '$unique_id', '1')";


        $new_sql = mysqli_query($con, $new_query);
    }

    $pay = count($_POST['pay_terms']);
    for ($j=0; $j < $pay ; $j++) { 

       $unique_id= $_POST['unique_id'];

          $pay_terms = $_POST['pay_terms'][$j];

        $new_query_pay = "INSERT INTO `prj_cs_quotation_payterm` (`pay_terms`, `unique_id`, `status`) VALUES ('$pay_terms' , '$unique_id', '1')";

        $new_sql_pay = mysqli_query($con, $new_query_pay);
    }
  
}

if($upsql){

  $msg="Your Quotation Updated Successfully.";
}

}



?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Quotation: Suryam Group</title>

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

        <style>
          .glyphicon{
            line-height: 0 !important;
          }
        </style>
    
     <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>

        <!-- DATETIMEPICKER CDNs -->
          <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
          <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
          <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
       
          <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->
    
    <link rel="shortcut icon" href="images/favicon.png" />

<script>
  // Form Validation
  $(document).ready(function(){
    
  $("#quotesbmt").click(function(){
    
  var supl_name = $("#supl_name").val();
  var supl_address = $("#supl_address").val();
  var supl_gst = $("#supl_gst").val();
  var supl_mail = $("#supl_mail").val();
  var supl_contact = $("#supl_contact").val();
  var phoneno = /^\d{10}$/;
  // Checking for Blank Fields.

  if( supl_name ==''){
  $('#supl_name').css("border","2px solid #ec1313");
  alert("Enter Name");
  $('#supl_name').focus();
  return false;
  }
  else if( supl_address ==''){
  $('#supl_name').css("border","1px solid #D3D3D3");

  $('#supl_address').css("border","2px solid #ec1313");
  alert("Enter Address");
  $('#supl_address').focus();
  return false;
  }

  else if( supl_gst ==''){
  $('#supl_name,#supl_address').css("border","1px solid #D3D3D3");

  $('#supl_gst').css("border","2px solid #ec1313");

  alert("Enter GST No");
  $('#supl_gst').focus();
  return false;
  }
  else if(supl_gst.length != 15) {
    alert("GST No must be exactly 15 characters");
    $('#supl_gst').focus();
    return false;
  }
  
  else if( supl_mail ==''){
  $('#supl_name,#supl_address,#supl_gst').css("border","1px solid #D3D3D3");

  $('#supl_mail').css("border","2px solid #ec1313");
  alert("Enter Mail Id");
  $('#supl_mail').focus();
  return false;
  }
  else if(supl_contact == '' || isNaN(supl_contact)){
  $('#supl_name,#supl_address,#supl_gst,#supl_mail').css("border","1px solid #D3D3D3");

  $('#supl_contact').css("border","2px solid #ec1313");
  alert("Enter Phone No");
  $('#supl_contact').focus();
  return false;
  }
  else if(!supl_contact.match(phoneno)){
  $('#supl_name,#supl_address,#supl_gst,#supl_mail').css("border","1px solid #D3D3D3");

  $('#supl_contact').css("border","2px solid #ec1313");
  alert("Only 10 digits allowed");
  $('#supl_contact').focus();
  return false;
  }
  else{
  return true;
}

  });
  });

</script>
<!-- <script type="text/javascript">
window.open ("URL",
"mywindow","status=1,toolbar=0");
</script> -->
<script>
  $(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".addnew"); //Fields wrapper
    var add_button      = $(".addv"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
      
           $(wrapper).append('<div id="append"><table class="table table-bordered table-hover table-responsive" style="width:75%;border:2px solid grey;"><tr><th>Pay Terms</th><td><select name="pay_terms[]" id="pay_terms" class="form-control" required><option value="">Select</option><option value="10%">10%</option><option value="20%">20%</option><option value="30%">30%</option><option value="40%">40%</option><option value="50%">50%</option><option value="60%">60%</option><option value="70%">70%</option><option value="80%">80%</option><option value="90%">90%</option><option value="100%">100%</option><option value="no_advance">No Advance</option></select></td></tr></table><button id="addrem" class="pull-right btn btn-danger btn-xs remove_field" style="margin-top: -52px;margin-right: 132px;">X</button></div>');
      
    }else{
      alert('Maximum '+max_fields+' groups are allowed.');
    }
    });
   
    $(wrapper).on("click",".remove_field", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append').remove(); x--;
    });
});
  
</script>

<script>
  $(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".addnew1"); //Fields wrapper
    var add_button      = $(".addv1"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
      
           $(wrapper).append('<div id="append1"><table class="table table-bordered table-hover table-responsive" style="width:75%;border:2px solid grey;"><tr><th>Pay Terms</th><td><select name="pay_terms[]" id="pay_terms" class="form-control" required><option value="">Select</option><option value="10%">10%</option><option value="20%">20%</option><option value="30%">30%</option><option value="40%">40%</option><option value="50%">50%</option><option value="60%">60%</option><option value="70%">70%</option><option value="80%">80%</option><option value="90%">90%</option><option value="100%">100%</option><option value="no_advance">No Advance</option></select></td></tr></table><button id="addrem" class="pull-right btn btn-danger btn-xs remove_field1" style="margin-top: -52px;margin-right: 132px;">X</button></div>');
      
    }else{
      alert('Maximum '+max_fields+' groups are allowed.');
    }
    });
   
    $(wrapper).on("click",".remove_field1", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append1,#append123').remove(); x--;
    });


});
  
</script>

<script type="text/javascript">
  $(document).ready(function(){
    $("[id='transport']").click(function(){
      //alert(this.value);
      if($(this).val()=="Yes"){
        $("[id='displayform']").show();
      }
      else {
        $("[id='displayform']").hide();
        $("#transport_rate,#transport_gst_rate,#transport_amount,#transport_gst_amount,#transport_total").val("0");
      }
      });
  });
</script>

<script type="text/javascript">
  $(document).ready(function(){
    $("[id='inspection']").click(function(){
      //alert(this.value);
      if($(this).val()=="Yes"){
        $("[id='displaynewform']").show();
      }
      else {
        $("[id='displaynewform']").hide();
        $("#inspection_rate,#inspection_gst_rate,#inspection_amount,#inspection_gst_amount,#inspection_total").val("0");
      }
      });
  });
</script>

<script type="text/javascript">
  $(document).ready(function(){
    $("[id='warranty']").click(function(){
      //alert(this.value);
      if($(this).val()=="Yes"){
        $("[id='displaywarranty']").show();
      }
      else {
        $("[id='displaywarranty']").hide();
      }
      });
  });
</script>

    <script>
       $(function () {
        $('#datetimepicker1').datetimepicker({format:'YYYY-MM-DD'});
      });
    </script>
<script type="text/javascript">
  
  if(window.history.replaceState){
    history.replaceState(null, null, window.location.href);
  }
</script>
    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
          <!-- <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">   
            <div class="navbar-header">
              <img src="../panel/images/logo.png" class="navbar-brand" style="height: 70px; width: 175px;">
            </div>
          </nav> -->

            <div id="page-wrapper" style="margin-top:0px;margin-left: 0px; ">
              <div class="row" style="margin-top: -55px;">
                <div class="col-lg-12">
                  <h5 class="page-header" style="color: brown;font-weight: bold;text-align: center;font-size: 17px;">QUOTATION</h5>
                </div>
                    <!-- /.col-lg-12 -->
              </div>
        <!-- <?php  
          //$id=$_GET['id'];
          //$sql_fetch = mysqli_query($con,"SELECT x.*,y.*, x.id as mat_id FROM `prj_order` x , `prj_project` y WHERE x.id = $id AND x.project_name = y.id AND x.status='1' ");
          //$fetch = mysqli_fetch_object($sql_fetch);
        ?>   -->       
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
                   
    <!-- <span style="float:right;">
      <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
    </span> -->   
        <?php 
          if(isset($msg)) { 
            echo "<b style=color:green;>".$msg."</b>";echo "<br>"; 
          }
        ?>
        
        <form name="form" method="POST" class="forms-sample" >
          <fieldset>
           <?php 
           if(!isset($_GET['id'])){
                  $rfq_no = $_GET['rfq_no'];
                  $sql_fetchs = mysqli_query($con,"SELECT x.*,y.`pname`,y.`id` as prid,z.`req_person`,z.`req_phone`,a.`fullname`,a.`uemail`  FROM `prj_rfq` x, `prj_project` y, `prj_requisition` z, `mstr_emp` a WHERE x.`rfq_no` = $rfq_no AND x.`prj_id` = y.`id` AND x.`req_no` = z.`reqno` AND z.`req_person` = a.`id` AND x.`status` = '1' ");

            
                  $i = 1;
                  

                  while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>

  
                        <?php
                            $reqs_no = $fetchs->req_no;

                            $sel_add = mysqli_query($con,"SELECT x.*, y.* FROM `pur_address` x, `prj_requisition` y WHERE y.`reqno` = $reqs_no AND y.`billing_address_name` = x.`id` ");
                            $que = mysqli_fetch_object($sel_add);

                            $sel_sadd = mysqli_query($con,"SELECT x.*, y.* FROM `pur_address` x, `prj_requisition` y WHERE y.`reqno` = $reqs_no AND y.`shipping_address_name` = x.`id` ");
                            $ques = mysqli_fetch_object($sel_sadd); 
                          ?>
                          <input type="hidden" name="billing_address_name" id="billing_address_name" value="<?php echo $que->billing_address_name; ?>">
                          <input type="hidden" name="billing_address" id="billing_address" value="<?php echo $que->billing_address; ?>">

                          <input type="hidden" name="shipping_address_name" id="shipping_address_name" value="<?php echo $ques->shipping_address_name; ?>">
                          <input type="hidden" name="shipping_address" id="shipping_address" value="<?php echo $ques->shipping_address; ?>">

                    <legend><h5><b>RFQ Details info:-</b></h5></legend>



                    <?php
                      $rfq = $_GET['rfq_no'];
                      $qry = mysqli_query($con,"SELECT `organisation` FROM `prj_rfq` WHERE rfq_no=$rfq");
                      $ftch = mysqli_fetch_object($qry); 
                    ?>

                    <input type="hidden" name="org_id" id="org_id" value="<?php echo $ftch->organisation; ?>">

                    <table class="table table-bordered table-hover table-responsive" style="border: 2px solid grey;">
                      <!-- <thead> -->
                        <tr>
                          <th colspan="2">RFQ No</th>
                          <td colspan="3">
                            <?php echo $fetchs->rfq_no;  ?>
                            <input type="hidden" name="rfq_no" id="rfq_no" value="<?php echo $fetchs->rfq_no; ?>">
                          </td>

                          <th colspan="2">RFQ Date</th>
                          <td colspan="3">
                            <?php 
                              $dt=new DateTime($fetchs->created_on);
                              echo $dt->format('Y-m-d'); 
                            ?>
                          </td>
                        </tr>
                     <!--  </thead> -->

                      <tr>
                        <th colspan="2">Project Name</th>
                        <td colspan="8">
                          <?php echo $fetchs->pname;  ?>
                          <input type="hidden" name="prj_id" id="prj_id" value="<?php echo $fetchs->prid; ?>">
                          <input type="hidden" name="sp_id" id="sp_id" value="<?php echo $fetchs->sp_id; ?>">
                        </td>
                      </tr>
                      <tr>
                        <th colspan="2">Supply Location</th>
                        <td colspan="8"><?php echo $fetchs->shipping_address;  ?></td>
                      </tr>

                      <tr>
                        <th colspan="2">Project GST No</th>
                        <td colspan="8">
                          <?php echo $fetchs->gst_no;  ?>
                          <input type="hidden" name="gst_no" id="gst_no" value="<?php echo $fetchs->gst_no; ?>">
                        </td>
                      </tr>

                      <tr>
                        <th colspan="2">Project Contact</th>
                        <td colspan="2">
                          <?php echo $fetchs->fullname;?>
                          <input type="hidden" name="project_contact" id="project_contact" value="<?php echo $fetchs->req_person; ?>">
                        </td>
                        
                        <th>Phone No</th>
                        <td colspan="2">
                          <?php echo $fetchs->req_phone; ?>
                          <input type="hidden" name="phone_no" id="phone_no" value="<?php echo $fetchs->req_phone; ?>"> 
                        </td>
                        <th>Email</th>
                        <td colspan="2">
                          <?php echo $fetchs->uemail; ?>
                          <input type="hidden" name="mail_id" id="mail_id" value="<?php echo $fetchs->uemail; ?>"> 
                        </td>
                      </tr>

                      <tr>
                        <th colspan="2">Supplier Name</th>
                        <td colspan="8">
                          <input type="text" name="supl_name" id="supl_name" class="form-control" placeholder="Enter Name">
                        </td>
                      </tr>

                      <tr>
                        <th colspan="2">Address</th>
                        <td colspan="8">
                          <textarea name="supl_address" id="supl_address" class="form-control" placeholder="Enter Address" style="resize: none;"></textarea>
                        </td>
                      </tr>

                      <tr>
                        <th colspan="2">GST No</th>
                        <td colspan="8">
                          <input type="text" name="supl_gst" id="supl_gst" class="form-control" placeholder="Enter GST No">
                        </td>
                      </tr>

                      <tr>
                        <th colspan="2">Mail Id</th>
                        <td colspan="3">
                          <input type="email" name="supl_mail" id="supl_mail" class="form-control" placeholder="Enter Mail ID">
                        </td>
                        <th colspan="2">Contact No</th>
                        <td colspan="3">
                          <input type="text" name="supl_contact" id="supl_contact" class="form-control" placeholder="Enter Contact No">
                        </td>
                      </tr>

                      <tr>
                        
                        <td colspan="10">
                          
                        </td>
                        
                      </tr>

                      <tr>
                        <th>Sl. No</th>
                        <th>Materials</th>
                        <th>Specification</th>
                        <th>HSN Code</th>
                        <th>Qty</th>
                        <th>Rate</th>
                        <th>GST Rate</th>
                        <th>Amount</th>
                        <th>GST Amount</th>
                        <th>Total Amount</th>
                      </tr>

                      <?php 
                        $rfqid = $_GET['rfq_no'];
                        if(isset($_GET['unique_id'])){
                          $unq = $_GET['unique_id'];

                          $sql_fetchm = mysqli_query($con,"SELECT c.material_name as mname, c.id as matid,y.qty,a.specs FROM `prj_rfq` x, `prj_item_req_all` y, `prj_material` c, `prj_requisition_bom` a WHERE x.rfq_no= $rfqid AND x.unique_id=$unq AND x.unique_id = y.unique_id AND x.`req_no` = a.`reqno` AND y.`material_id` = a.`material_name` AND y.material_id = c.id AND x.status='1'");
                        }else{

                          $sql_fetchm = mysqli_query($con,"SELECT c.material_name as mname, c.id as matid,y.qty,a.specs FROM `prj_rfq` x, `prj_item_req_all` y, `prj_material` c, `prj_requisition_bom` a WHERE x.rfq_no= $rfqid AND x.unique_id = y.unique_id AND x.`req_no` = a.`reqno` AND y.`material_id` = a.`material_name` AND y.material_id = c.id AND x.status='1'");
                        }

                          $j = 1;
                        while($show = mysqli_fetch_object($sql_fetchm)){
                      ?>

                      <tr>
                        <td><?php echo $j;?></td>
                        <td>
                          <?php echo $show->mname;?>
                          <input type="hidden" name="matid[]" id="matid" value="<?php echo $show->matid;?>">
                        </td>

                        <td>
                          <?php echo $show->specs;?>
                          <input type="hidden" name="specs[]" id="specs" value="<?php echo $show->specs;?>">
                        </td>
                        <td>
                          <input type="text" name="hsn_code[]" id="hsn_code" class="form-control" placeholder="Enter HSN Code" autocomplete="off">
                        </td>
                        <td>
                          <div class="input-group">
                            <input type="text" name="qty[]" id="qty" class="form-control" placeholder="Enter Quantity" value="<?php echo $show->qty;?>" onkeyup="return getValues()" required readonly>
                            <span class="input-group-addon">Nos</span>
                          </div>
                        </td>
                        <td>
                          <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="text" name="rate[]" id="rate" class="form-control" placeholder="Enter Rate" onkeyup="return getValues()" autocomplete="off" required>
                          </div>
                        </td>
                        <td>
                          <div class="input-group">
                            <input type="text" name="gst_rate[]" id="gst_rate" class="form-control" placeholder="Enter GST Rate" autocomplete="off" onkeyup="return getValues()" required>
                            <span class="input-group-addon"><i class="fa fa-percent"></i></span>
                          </div>
                        </td>
                        <td>
                          <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="text" name="amount[]" id="amount" class="form-control" placeholder="Enter Amount" onkeyup="return getValues()" readonly>
                          </div>
                        </td>
                        <td>
                          <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="text" name="gst_amount[]" id="gst_amount" class="form-control" placeholder="Enter GST Amount" onkeyup="return getValues()" readonly>
                          </div>
                        </td>
                        <td>
                          <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="text" name="total_amount[]" id="total_amount" class="form-control" placeholder="Enter Total Amount" onkeyup="return getValues()" readonly>
                          </div>
                        </td>
                      </tr>

                      <?php $j++; } ?>

                      <tr>
                        <th colspan="2">Transportation</th>
                        <td colspan="2">
                          <input type="radio" name="transport" id="transport" value="Yes"> Yes &nbsp; &nbsp;
                          <input type="radio" name="transport" id="transport" value="No" checked> No
                        </td>
                        <td colspan="1"></td>
                        <td>
                          <div style="display: none;" id="displayform" class="input-group">
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="text" name="transport_rate" value="0" id="transport_rate" class="form-control" placeholder="Enter Rate">
                          </div>
                        </td>
                        <td>
                          <div style="display: none;" id="displayform" class="input-group">
                            <input type="text" name="transport_gst_rate" value="0" id="transport_gst_rate" class="form-control" placeholder="Enter GST Rate">
                            <span class="input-group-addon"><i class="fa fa-percent"></i></span>
                          </div>
                        </td>
                        <td>
                          <div style="display: none;" id="displayform" class="input-group">
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="text" name="transport_amount" value="0" id="transport_amount" class="form-control" placeholder="Enter Amount" readonly>
                          </div>
                        </td>
                        <td>
                          <div style="display: none;" id="displayform" class="input-group">
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="text" name="transport_gst_amount" value="0" id="transport_gst_amount" class="form-control" placeholder="Enter GST Amount" readonly>
                          </div>
                        </td>
                        <td>
                          <div style="display: none;" id="displayform" class="input-group">
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="text" name="transport_total" value="0" id="transport_total" class="form-control" placeholder="Enter Total Amount" readonly>
                          </div>
                        </td>
                      </tr>

                      <tr>
                        <th colspan="2">Inspection</th>
                        <td colspan="2">
                          <input type="radio" name="inspection" id="inspection" value="Yes"> Yes &nbsp; &nbsp;
                          <input type="radio" name="inspection" id="inspection" value="No" checked> No
                        </td>
                        <td colspan="1"></td>
                        <td>
                          <div style="display: none;" id="displaynewform" class="input-group">
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="text" name="inspection_rate" value="0" id="inspection_rate" class="form-control" placeholder="Enter Rate" >
                          </div>
                        </td>
                        <td>
                          <div style="display: none;" id="displaynewform" class="input-group">
                            <input type="text" name="inspection_gst_rate" value="0" id="inspection_gst_rate" class="form-control" placeholder="Enter GST Rate">
                            <span class="input-group-addon"><i class="fa fa-percent"></i></span>
                          </div>
                        </td>
                        <td>
                          <div style="display: none;" id="displaynewform" class="input-group">
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="text" name="inspection_amount" value="0" id="inspection_amount" class="form-control" placeholder="Enter Amount" readonly>
                          </div>
                        </td>
                        <td>
                          <div style="display: none;" id="displaynewform" class="input-group">
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="text" name="inspection_gst_amount" value="0" id="inspection_gst_amount" class="form-control" placeholder="Enter GST Amount" readonly>
                          </div>
                        </td>
                        <td>
                          <div style="display: none;" id="displaynewform" class="input-group">
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="text" name="inspection_total" value="0" id="inspection_total" class="form-control" placeholder="Enter Total Amount" readonly>
                          </div>
                        </td>
                      </tr>

                      <tr>
                        <td colspan="6"></td>
                        <th>
                          <button id="calculate" class="btn btn-success btn-xs" value="CLICK FOR CALCULATE TOTAL">CLICK FOR CALCULATE TOTAL</button>
                        </th>
                        <td>
                          <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="text" name="total_sum_amount" id="total_sum_amount" class="form-control" readonly>
                          </div>
                        </td>
                        <td>
                          <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="text" name="total_sum_gst" id="total_sum_gst" class="form-control" readonly>
                          </div>
                        </td>
                        <td>
                          <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="text" name="total_sum_all" id="total_sum_all" class="form-control" readonly>
                          </div>
                        </td>
                      </tr>

                      <tr>
                        <th colspan="2">Warranty</th>
                        <td colspan="2">
                          <input type="radio" name="warranty" id="warranty" value="Yes"> Yes &nbsp; &nbsp;
                          <input type="radio" name="warranty" id="warranty" value="No" checked> No
                        </td>
                        <td>
                          <div style="display: none;" id="displaywarranty" class="input-group">
                            <input type="text" name="warranty_days" id="warranty_days" class="form-control" placeholder="Enter Warranty Period in No" >
                            <span class="input-group-addon">Yrs</span>
                          </div>
                        </td>
                        <td colspan="5"></td>
                      </tr>
                    </table>
                    <div class="col-lg-6 addnew" >
                      <table class="table table-bordered table-hover table-responsive" style="width: 90%;border: 2px solid grey;">
                        <tr>
                          <th>Pay Terms</th>
                          <td>
                            <select name="pay_terms[]" id="pay_terms" class="form-control" required>

                              <option value="">Select</option>
                              <option value="10%">10%</option>
                              <option value="20%">20%</option>
                              <option value="30%">30%</option>
                              <option value="40%">40%</option>
                              <option value="50%">50%</option>
                              <option value="60%">60%</option>
                              <option value="70%">70%</option>
                              <option value="80%">80%</option>
                              <option value="90%">90%</option>
                              <option value="100%">100%</option>
                              <option value="no_advance">No Advance</option>
                            </select>
                          </td>
                          <td>
                            <button id="addrem" class="btn btn-primary btn-xs addv">+</button>
                          </td>
                        </tr>
                      </table>
                    </div>

                    <table class="table table-bordered table-hover table-responsive" style="border: 2px solid grey;">
                      <tr>
                        <th colspan="2">Other Terms</th>
                        <td colspan="8">
                          <textarea name="other_terms" id="other_terms" rows="5" class="form-control"></textarea>
                        </td>
                      </tr>

                      <tr>
                        <th colspan="2">Delivery Schedule</th>
                        <td colspan="8">
                          <input type="text" name="delivery_schedule" id="delivery_schedule" class="form-control">
                        </td>
                      </tr>
                    </table>
                   
                    <?php
                      $i++; 
                    } }?> 



              <?php 
                if(isset($_GET['id'])){
                  $rfq_no = $_GET['id'];
                  $sql_fetchs = mysqli_query($con,"SELECT x.*,y.`pname`,y.`id` as prid,z.`req_person`,z.`req_phone`,a.`fullname`,a.`uemail`, b.`req_no`  FROM `prj_cs_quotation` x, `prj_project` y, `prj_requisition` z, `prj_rfq` b, `mstr_emp` a WHERE x.`id` = $rfq_no AND x.`prj_id` = y.`id` AND x.rfq_no = b.rfq_no AND b.`req_no` = z.`reqno` AND z.`req_person` = a.`id` AND x.`status` = '1' ");

            
                  $i = 1;
                  

                  while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>


                        <?php
                            $reqs_no = $fetchs->req_no;
                            $sel_add = mysqli_query($con,"SELECT x.*, y.* FROM `pur_address` x, `prj_requisition` y WHERE y.`reqno` = $reqs_no AND y.`billing_address_name` = x.`id` ");
                            $que = mysqli_fetch_object($sel_add);

                            $sel_sadd = mysqli_query($con,"SELECT x.*, y.* FROM `pur_address` x, `prj_requisition` y WHERE y.`reqno` = $reqs_no AND y.`shipping_address_name` = x.`id` ");
                            $ques = mysqli_fetch_object($sel_sadd); 
                          ?>
                          <input type="hidden" name="billing_address_name" id="billing_address_name" value="<?php echo $que->address_name; ?>">
                          <input type="hidden" name="billing_address" id="billing_address" value="<?php echo $que->billing_address; ?>">

                          <input type="hidden" name="shipping_address_name" id="shipping_address_name" value="<?php echo $ques->address_name; ?>">
                          <input type="hidden" name="shipping_address" id="shipping_address" value="<?php echo $ques->shipping_address; ?>">

                    <legend><h5><b>RFQ Details info:-</b></h5></legend>

                     

                    <?php
                      $rfq = $_GET['id'];
                      $qry = mysqli_query($con,"SELECT y.`organisation` FROM `prj_cs_quotation` x, `prj_rfq` y WHERE x.id=$rfq AND x.rfq_no = y.rfq_no");
                      $ftch = mysqli_fetch_object($qry); 
                    ?>

                    <input type="hidden" name="org_id" id="org_id" value="<?php echo $ftch->organisation; ?>">

                    <table class="table table-bordered table-hover table-responsive" style="border: 2px solid grey;">
                      <!-- <thead> -->
                        <tr>
                          <th colspan="2">RFQ No</th>
                          <td colspan="3">
                            <?php echo $fetchs->rfq_no;  ?>
                            <input type="hidden" name="rfq_no" id="rfq_no" value="<?php echo $fetchs->rfq_no; ?>">
                          </td>

                          <th colspan="2">RFQ Date</th>
                          <td colspan="3">
                            <?php 
                              $dt=new DateTime($fetchs->created_on);
                              echo $dt->format('Y-m-d'); 
                            ?>
                          </td>
                        </tr>
                     <!--  </thead> -->

                      <tr>
                        <th colspan="2">Project Name</th>
                        <td colspan="8">
                          <?php echo $fetchs->pname;  ?>
                          <input type="hidden" name="prj_id" id="prj_id" value="<?php echo $fetchs->prid; ?>">
                          <input type="hidden" name="sp_id" id="sp_id" value="<?php echo $fetchs->sp_id; ?>">
                        </td>
                      </tr>
                      <tr>
                        <th colspan="2">Supply Location</th>
                        <td colspan="8"><?php echo $fetchs->shipping_address;  ?></td>
                      </tr>

                      <tr>
                        <th colspan="2">Project GST No</th>
                        <td colspan="8">
                          <?php echo $fetchs->gst_no;  ?>
                          <input type="hidden" name="gst_no" id="gst_no" value="<?php echo $fetchs->gst_no; ?>">
                        </td>
                      </tr>

                      <tr>
                        <th colspan="2">Project Contact</th>
                        <td colspan="2">
                          <?php echo $fetchs->fullname;?>
                          <input type="hidden" name="project_contact" id="project_contact" value="<?php echo $fetchs->req_person; ?>">
                        </td>
                        
                        <th>Phone No</th>
                        <td colspan="2">
                          <?php echo $fetchs->req_phone; ?>
                          <input type="hidden" name="phone_no" id="phone_no" value="<?php echo $fetchs->req_phone; ?>"> 
                        </td>
                        <th>Email</th>
                        <td colspan="2">
                          <?php echo $fetchs->uemail; ?>
                          <input type="hidden" name="mail_id" id="mail_id" value="<?php echo $fetchs->uemail; ?>"> 
                        </td>
                      </tr>

                      <tr>
                        <th colspan="2">Supplier Name</th>
                        <td colspan="8">
                          <input type="text" name="supl_name" id="supl_name" class="form-control" placeholder="Enter Name" value="<?php echo $fetchs->supl_name; ?>">
                        </td>
                      </tr>

                      <tr>
                        <th colspan="2">Address</th>
                        <td colspan="8">
                          <textarea name="supl_address" id="supl_address" class="form-control" placeholder="Enter Address" style="resize: none;"><?php echo $fetchs->supl_address; ?></textarea>
                        </td>
                      </tr>

                      <tr>
                        <th colspan="2">GST No</th>
                        <td colspan="8">
                          <input type="text" name="supl_gst" id="supl_gst" class="form-control" placeholder="Enter GST No" value="<?php echo $fetchs->supl_gst; ?>">
                        </td>
                      </tr>

                      <tr>
                        <th colspan="2">Mail Id</th>
                        <td colspan="3">
                          <input type="email" name="supl_mail" id="supl_mail" class="form-control" placeholder="Enter Mail ID" value="<?php echo $fetchs->supl_mail; ?>">
                        </td>
                        <th colspan="2">Contact No</th>
                        <td colspan="3">
                          <input type="text" name="supl_contact" id="supl_contact" class="form-control" placeholder="Enter Contact No" value="<?php echo $fetchs->supl_contact; ?>">
                           <input type="hidden" name="unique_id" id="unique_id"  value="<?php echo $fetchs->unique_id; ?>">

                          
                        </td>
                      </tr>

                      <tr>
                        <td colspan="10">
                          
                        </td>
                      </tr>

                      <tr>
                        <th>Sl. No</th>
                        <th>Materials</th>
                        <th>Specification</th>
                        <th>HSN Code</th>
                        <th>Qty</th>
                        <th>Rate</th>
                        <th>GST Rate</th>
                        <th>Amount</th>
                        <th>GST Amount</th>
                        <th>Total Amount</th>
                      </tr>

                      <?php 
                        
                        if(isset($_GET['id'])){
                          $rfqid = $_GET['id'];

                          $sql_fetchm = mysqli_query($con,"SELECT c.material_name as mname, c.id as matid,y.qty,a.specs,y.*,z.id FROM `prj_rfq` x, `prj_cs_quotation` z, `prj_item_req_all` y, `prj_material` c, `prj_requisition_bom` a WHERE z.id= $rfqid AND z.rfq_no = x.rfq_no AND x.unique_id = y.unique_id AND x.`req_no` = a.`reqno` AND y.`material_id` = a.`material_name` AND y.material_id = c.id AND x.status='1'");
                        

                          $j = 1;
                        while($show = mysqli_fetch_object($sql_fetchm)){
                      ?>

                      <tr>
                        <td><?php echo $j;?></td>
                        <td>
                          <?php echo $show->mname;?>
                          <input type="hidden" name="matid[]" id="matid" value="<?php echo $show->matid;?>">


                        </td>

                        <td>
                          <?php echo $show->specs;?>
                          <input type="hidden" name="specs[]" id="specs" value="<?php echo $show->specs;?>">
                        </td>

                        <?php
                          $rfqid = $_GET['id'];
                          //echo $show->id;
                          $hsnq = mysqli_query($con,"SELECT y.* FROM `prj_cs_quotation` x, `prj_cs_quotation_material` y WHERE x.id= $rfqid AND y.matid = $show->matid AND x.unique_id = y.unique_id AND x.status='1'");

                          $fths = mysqli_fetch_object($hsnq); 
                        ?>
                        <td>
                          <input type="text" name="hsn_code[]" id="hsn_code" class="form-control" placeholder="Enter HSN Code" value="<?php echo $fths->hsn_code; ?>">
                        </td>
                        <td>
                          <div class="input-group">
                            <input type="text" name="qty[]" id="qty" class="form-control" placeholder="Enter Quantity" value="<?php echo $show->qty;?>" onkeyup="return getValues()" required readonly>
                            <span class="input-group-addon">Nos</span>
                          </div>
                        </td>
                        <td>
                          <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="text" name="rate[]" id="rate" class="form-control" placeholder="Enter Rate" onkeyup="return getValues()" required value="<?php echo $fths->rate;?>">
                          </div>
                        </td>
                        <td>
                          <div class="input-group">
                            <input type="text" name="gst_rate[]" id="gst_rate" class="form-control" placeholder="Enter GST Rate" onkeyup="return getValues()" required value="<?php echo $fths->gst_rate;?>">
                            <span class="input-group-addon"><i class="fa fa-percent"></i></span>
                          </div>
                        </td>
                        <td>
                          <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="text" name="amount[]" id="amount" class="form-control" placeholder="Enter Amount" onkeyup="return getValues()" readonly value="<?php echo $fths->amount;?>">
                          </div>
                        </td>
                        <td>
                          <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="text" name="gst_amount[]" id="gst_amount" class="form-control" placeholder="Enter GST Amount" onkeyup="return getValues()" readonly value="<?php echo $fths->gst_amount;?>">
                          </div>
                        </td>
                        <td>
                          <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="text" name="total_amount[]" id="total_amount" class="form-control" placeholder="Enter Total Amount" onkeyup="return getValues()" readonly value="<?php echo $fths->total_amount;?>">
                          </div>
                        </td>
                      </tr>

                      <?php $j++; }  ?>

                      <tr>
                        <?php $trns = $fetchs->transport; ?>
                        <th colspan="2">Transportation</th>
                        <td colspan="2">
                          <input type="radio" name="transport" id="transport" value="Yes" <?php echo ($trns=='Yes')?'checked':'' ?>> Yes &nbsp; &nbsp;
                          <input type="radio" name="transport" id="transport" value="No" <?php echo ($trns=='No')?'checked':'' ?>> No
                        </td>
                        <td colspan="1"></td>
                        <?php  //echo $fetchs->transport_rate; ?>
                        <?php
                          if($trns == 'Yes'){
                        ?>
                        <td>
                          <div id="displayform" class="input-group">
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="text" name="transport_rate" id="transport_rate" class="form-control" placeholder="Enter Rate" value="<?php echo $fetchs->transport_rate; ?>">
                          </div>
                        </td>
                        <td>
                          <div id="displayform" class="input-group">
                            <input type="text" name="transport_gst_rate" value="<?php echo $fetchs->transport_gst_rate; ?>" id="transport_gst_rate" class="form-control" placeholder="Enter GST Rate">
                            <span class="input-group-addon"><i class="fa fa-percent"></i></span>
                          </div>
                        </td>
                        <td>
                          <div id="displayform" class="input-group">
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="text" name="transport_amount" value="<?php echo $fetchs->transport_amount; ?>" id="transport_amount" class="form-control" placeholder="Enter Amount" readonly>
                          </div>
                        </td>
                        <td>
                          <div id="displayform" class="input-group">
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="text" name="transport_gst_amount" value="<?php echo $fetchs->transport_gst_amount; ?>" id="transport_gst_amount" class="form-control" placeholder="Enter GST Amount" readonly>
                          </div>
                        </td>
                        <td>
                          <div id="displayform" class="input-group">
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="text" name="transport_total" value="<?php echo $fetchs->transport_total; ?>" id="transport_total" class="form-control" placeholder="Enter Total Amount" readonly>
                          </div>
                        </td>
                      <?php }else{ ?>
                        <td>
                          <div style="display: none;" id="displayform" class="input-group">
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="text" name="transport_rate" value="0" id="transport_rate" class="form-control" placeholder="Enter Rate">
                          </div>
                        </td>
                        <td>
                          <div style="display: none;" id="displayform" class="input-group">
                            <input type="text" name="transport_gst_rate" value="0" id="transport_gst_rate" class="form-control" placeholder="Enter GST Rate">
                            <span class="input-group-addon"><i class="fa fa-percent"></i></span>
                          </div>
                        </td>
                        <td>
                          <div style="display: none;" id="displayform" class="input-group">
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="text" name="transport_amount" value="0" id="transport_amount" class="form-control" placeholder="Enter Amount" readonly>
                          </div>
                        </td>
                        <td>
                          <div style="display: none;" id="displayform" class="input-group">
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="text" name="transport_gst_amount" value="0" id="transport_gst_amount" class="form-control" placeholder="Enter GST Amount" readonly>
                          </div>
                        </td>
                        <td>
                          <div style="display: none;" id="displayform" class="input-group">
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="text" name="transport_total" value="0" id="transport_total" class="form-control" placeholder="Enter Total Amount" readonly>
                          </div>
                        </td>
                      <?php } ?>
                      </tr>

                      <tr>
                        <?php $insp = $fetchs->inspection; ?>
                        <th colspan="2">Inspection</th>
                        <td colspan="2">
                          <input type="radio" name="inspection" id="inspection" value="Yes" <?php echo ($insp=='Yes')?'checked':'' ?>> Yes &nbsp; &nbsp;
                          <input type="radio" name="inspection" id="inspection" value="No" <?php echo ($insp=='No')?'checked':'' ?>> No
                        </td>
                        <td colspan="1"></td>
                        
                        <?php if($insp == 'Yes'){ ?>

                          <td>
                          <div id="displaynewform" class="input-group">
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="text" name="inspection_rate" value="<?php echo $fetchs->inspection_rate; ?>" id="inspection_rate" class="form-control" placeholder="Enter Rate" >
                          </div>
                        </td>
                        <td>
                          <div id="displaynewform" class="input-group">
                            <input type="text" name="inspection_gst_rate" value="<?php echo $fetchs->inspection_gst_rate; ?>" id="inspection_gst_rate" class="form-control" placeholder="Enter GST Rate">
                            <span class="input-group-addon"><i class="fa fa-percent"></i></span>
                          </div>
                        </td>
                        <td>
                          <div id="displaynewform" class="input-group">
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="text" name="inspection_amount" value="<?php echo $fetchs->inspection_amount; ?>" id="inspection_amount" class="form-control" placeholder="Enter Amount" readonly>
                          </div>
                        </td>
                        <td>
                          <div id="displaynewform" class="input-group">
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="text" name="inspection_gst_amount" value="<?php echo $fetchs->inspection_gst_amount; ?>" id="inspection_gst_amount" class="form-control" placeholder="Enter GST Amount" readonly>
                          </div>
                        </td>
                        <td>
                          <div id="displaynewform" class="input-group">
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="text" name="inspection_total" value="<?php echo $fetchs->inspection_total; ?>" id="inspection_total" class="form-control" placeholder="Enter Total Amount" readonly>
                          </div>
                        </td>
                      <?php }else{ ?>

                        <td>
                          <div style="display: none;" id="displaynewform" class="input-group">
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="text" name="inspection_rate" value="0" id="inspection_rate" class="form-control" placeholder="Enter Rate" >
                          </div>
                        </td>
                        <td>
                          <div style="display: none;" id="displaynewform" class="input-group">
                            <input type="text" name="inspection_gst_rate" value="0" id="inspection_gst_rate" class="form-control" placeholder="Enter GST Rate">
                            <span class="input-group-addon"><i class="fa fa-percent"></i></span>
                          </div>
                        </td>
                        <td>
                          <div style="display: none;" id="displaynewform" class="input-group">
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="text" name="inspection_amount" value="0" id="inspection_amount" class="form-control" placeholder="Enter Amount" readonly>
                          </div>
                        </td>
                        <td>
                          <div style="display: none;" id="displaynewform" class="input-group">
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="text" name="inspection_gst_amount" value="0" id="inspection_gst_amount" class="form-control" placeholder="Enter GST Amount" readonly>
                          </div>
                        </td>
                        <td>
                          <div style="display: none;" id="displaynewform" class="input-group">
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="text" name="inspection_total" value="0" id="inspection_total" class="form-control" placeholder="Enter Total Amount" readonly>
                          </div>
                        </td>
                      <?php } ?>
                      </tr>
                    
                      <tr>
                        <td colspan="6"></td>
                        <th>
                          <button id="calculate" class="btn btn-success btn-xs" value="CLICK FOR CALCULATE TOTAL">CLICK FOR CALCULATE TOTAL</button>
                        </th>
                        <td>
                          <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="text" name="total_sum_amount" id="total_sum_amount" class="form-control" readonly value="<?php echo $fetchs->total_sum_amount; ?>">
                          </div>
                        </td>
                        <td>
                          <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="text" name="total_sum_gst" id="total_sum_gst" class="form-control" readonly value="<?php echo $fetchs->total_sum_gst; ?>">
                          </div>
                        </td>
                        <td>
                          <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="text" name="total_sum_all" id="total_sum_all" class="form-control" readonly value="<?php echo $fetchs->total_sum_all; ?>">
                          </div>
                        </td>
                      </tr>

                      <tr>
                        <?php $wrnt = $fetchs->warranty; ?>
                        <th colspan="2">Warranty</th>
                        <td colspan="2">
                          <input type="radio" name="warranty" id="warranty" value="Yes" <?php echo ($wrnt=='Yes')?'checked':'' ?>> Yes &nbsp; &nbsp;
                          <input type="radio" name="warranty" id="warranty" value="No" <?php echo ($wrnt=='No')?'checked':'' ?>> No
                        </td>
                        
                        <?php if($wrnt == 'Yes'){ ?>
                          <td>
                          <div id="displaywarranty" class="input-group">
                            <input type="text" name="warranty_days" id="warranty_days" class="form-control" placeholder="Enter Warranty Period in No" value="<?php echo $fetchs->warranty_days; ?>">
                            <span class="input-group-addon">Yrs</span>
                          </div>
                        </td>
                      <?php }else{ ?>
                        <td>
                          <div style="display: none;" id="displaywarranty" class="input-group">
                            <input type="text" name="warranty_days" id="warranty_days" class="form-control" placeholder="Enter Warranty Period in No" >
                            <span class="input-group-addon">Yrs</span>
                          </div>
                        </td>
                      <?php } ?>
                        <td colspan="5"></td>
                      </tr>
                    </table>

                     <div class="col-lg-1">
                     
                            <button id="addrem" class="btn btn-primary btn-xs addv1">+</button>
                    
                    </div> 
     
                    <div class="col-lg-6 addnew1" id="append1">
 <?php          
                    $id_nw = $_GET['id'];

                          $pytrm_ftch = mysqli_query($con,"SELECT x.* FROM `prj_cs_quotation` y,`prj_cs_quotation_payterm` x WHERE x.`unique_id`=y.`unique_id` AND y.`id`=".$id_nw);
                        

                         $c = 1;
                        while($pytrm = mysqli_fetch_object($pytrm_ftch)){ 

                           // echo "<option value='" . $pytrm->pay_terms ."'>" . $pytrm->pay_terms."</option>";

                        ?> 
                        <div id="append123">
    <table class="table table-bordered table-hover table-responsive" style="width: 75%; border: 2px solid grey;" >
        <tr>

            <th>Pay Terms</th>

            <td>

                <select name="pay_terms[]" id="pay_terms" class="form-control" required>
                       <?php echo "<option value='" . $pytrm->pay_terms ."'>" . $pytrm->pay_terms."</option>"; ?>
                                        <option value="">Select</option>
                              <option value="10%">10%</option>
                              <option value="20%">20%</option>
                              <option value="30%">30%</option>
                              <option value="40%">40%</option>
                              <option value="50%">50%</option>
                              <option value="60%">60%</option>
                              <option value="70%">70%</option>
                              <option value="80%">80%</option>
                              <option value="90%">90%</option>
                              <option value="100%">100%</option>
                              <option value="no_advance">No Advance</option>
                </select>
                
            </td>


        </tr>

    </table> 
  
    <?php  if ($c > 1){?>
    <button id="addrem" class="pull-right btn btn-danger btn-xs remove_field1" style="margin-top: -52px; margin-right: 132px;">X</button>
    
   <?php   } $c++; ?>
   </div>
<?php } ?>
</div>

                    <table class="table table-bordered table-hover table-responsive" style="border: 2px solid grey;">
                      <tr>
                        <th colspan="2">Other Terms</th>
                        <td colspan="8">
                          <textarea name="other_terms" id="other_terms" rows="5" class="form-control"><?php echo $fetchs->other_terms; ?></textarea>
                        </td>
                      </tr>

                      <tr>
                        <th colspan="2">Delivery Schedule</th>
                        <td colspan="8">
                          <input type="text" name="delivery_schedule" id="delivery_schedule" class="form-control"value="<?php echo $fetchs->delivery_schedule; ?>">
                        </td>
                      </tr>
                    </table>
                   
                    <?php
                      $i++; 
                    } } }?> 
        </fieldset>

        <div class="col-lg-12">
          <div class="form-group">
            <?php if(isset($_GET['id'])){ ?>
              <input type="submit" name="upquotesbmt" id="upquotesbmt" value="UPDATE" class="btn btn-success mr-2" style="float:right;">
            <?php }else{ ?>
              <input type="submit" name="quotesbmt" id="quotesbmt" value="SUBMIT" class="btn btn-success mr-2" style="float:right;">
            <?php } ?>
          </div>
        </div>
        
        </form>

        
          </div>
        </div>
              
         <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
            <!-- Footer Section -->
        <footer class="footer" style="height: 40px; left: 0; bottom: 0; width: 100%; text-align: center;">
          <div class="container-fluid clearfix">
              <center><p style="margin-top: 15px;"><b>&copy; <?php echo date('Y'); ?> All Rights Reserved | Developed by <a style="text-decoration:none;" href="http://www.groupsurya.co.in" target="_blank">Suryam Group</a></b></p></center>
          </div>
        </footer>
            <!-- //End Footer Section -->
        </div>
        <!-- /#wrapper -->

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

        <script>
          
          function getValues() {
            var qty = 0;
            var rate = 0;
            var gst_percent=0;
            var obj = document.getElementsByTagName("input");
            
            for(var i=0; i<obj.length; i++) {
              if(obj[i].name == "qty[]"){ 
                var qty = obj[i].value;
              }

              if(obj[i].name == "rate[]"){
                var rate = obj[i].value;
              }

              if(obj[i].name == "gst_rate[]"){
                var gst_percent= obj[i].value;
              }
              if(obj[i].name == "amount[]") {
                if(qty > 0 && rate > 0){
                  obj[i].value = (qty*rate).toFixed(2);
                }
                else{
                  obj[i].value = 0;
                }
              }

              if(obj[i].name == "gst_amount[]") {
                if(qty > 0 && rate > 0){
                  obj[i].value = ((qty*rate*gst_percent)/100).toFixed(2);
                }
                else{
                  obj[i].value = 0;
                }
              }

              if(obj[i].name == "total_amount[]") {
                if(qty > 0 && rate > 0){
                  obj[i].value = ((qty*rate)+((qty*rate)*gst_percent/100)).toFixed(2);
                }
                else{
                  obj[i].value = 0;
                }
              }
            }
          }
        </script>

        <script>
          $(document).ready(function() {
            $("#transport_rate").keyup(function() {
              
              $b = $("#transport_rate").val();
             // alert(b);
            $tnsamt = parseFloat($b).toFixed(2);
             
              $("#transport_amount").val($tnsamt);
            });

            $("#transport_gst_rate").keyup(function() {
              $amount = $("#transport_amount").val();
              $gst = $("#transport_gst_rate").val();
              $new = (($amount*$gst)/100).toFixed(2);
              $("#transport_gst_amount").val($new);
            });

            $("#transport_gst_rate").keyup(function() {
              $gsa = parseFloat($("#transport_gst_amount").val());
              $amounts = parseFloat($("#transport_amount").val());
              $mix = ($amounts+$gsa).toFixed(2);
              $("#transport_total").val($mix);
            });
          });
        </script>

        <script>
          $(document).ready(function() {
            $("#inspection_rate").keyup(function() {
              $b = $("#inspection_rate").val();
              $insamt = parseFloat($b).toFixed(2);
              $("#inspection_amount").val($insamt);
            });

            $("#inspection_gst_rate").keyup(function() {
              $amount = $("#inspection_amount").val();
              $gst = $("#inspection_gst_rate").val();
              $new = (($amount*$gst)/100).toFixed(2);
              $("#inspection_gst_amount").val($new);
            });

            $("#inspection_gst_rate").keyup(function() {
              $gsa = parseFloat($("#inspection_gst_amount").val());
              $amounts = parseFloat($("#inspection_amount").val());
              $mix = ($amounts+$gsa).toFixed(2);
              $("#inspection_total").val($mix);
            });
          });
        </script>

        <script>
          $(document).ready(function() {
            $("#calculate").click(function(a) {
              a.preventDefault();
              $totalnew=0;
              $totalgst=0;
              $totalsum =0;
              $trns=0;
              $insp=0;

              $("[id='amount']").each(function() {
                
                $totalnew += parseFloat($(this).val()); 
              });

              //alert(totalnew);
              $trns = parseFloat($("#transport_amount").val());
              $insp = parseFloat($("#inspection_amount").val());

              $sumnew = ($totalnew+$trns+$insp).toFixed(2);
             // alert($totalnew);
              $("#total_sum_amount").val($sumnew);

              $("[id='gst_amount']").each(function() {
                
                $totalgst += parseFloat($(this).val()); 
              });

              //alert(totalnew);
              $trnsgst = parseFloat($("#transport_gst_amount").val());
              $inspgst = parseFloat($("#inspection_gst_amount").val());

              $sumnew = ($totalgst+$trnsgst+$inspgst).toFixed(2);
             // alert($totalnew);
              $("#total_sum_gst").val($sumnew);

              $("[id='total_amount']").each(function() {
                
                $totalsum += parseFloat($(this).val()); 
              });

              //alert(totalnew);
              $trnstotal = parseFloat($("#transport_total").val());
              $insptotal = parseFloat($("#inspection_total").val());

              $sumnew = ($totalsum+$trnstotal+$insptotal).toFixed(2);
             // alert($totalnew);
              $("#total_sum_all").val($sumnew);
            });
          });
        </script>

    </body>
</html>
