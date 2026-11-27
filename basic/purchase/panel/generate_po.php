<?php 
error_reporting(E_ALL);
require_once('../../config.php'); 
//session_start();
?>
<?php require_once('../../auth.php'); ?>

<?php
if(isset($_POST['quotesbmt'])) // Add query
{
  
  $po_no = $_POST['po_no'];
  $po_type = $_POST['po_type'];
  $prj_id = $_POST['project_name'];
  $sp_id = $_POST['sp_name'];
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
  $other_terms = $_POST['other_terms'];
  $delivery_schedule = $_POST['delivery_schedule'];
  $created_on = date('Y-m-d H:i:s');
  $random = rand(100000,999999);

  $query = "INSERT INTO `prj_po_order` (`po_no`,`po_type`, `prj_id`, `sp_id`,`org_id`, `gst_no`, `project_contact`,`phone_no`,`mail_id`,`supl_name`, `supl_address`, `supl_gst`, `supl_mail`, `supl_contact`, `transport`, `transport_rate`, `transport_gst_rate`, `transport_amount`, `transport_gst_amount`, `transport_total`, `inspection`, `inspection_rate`, `inspection_gst_rate`, `inspection_amount`, `inspection_gst_amount`, `inspection_total`, `total_sum_amount`, `total_sum_gst`, `total_sum_all`, `warranty`, `warranty_days`, `other_terms`, `delivery_schedule`, `unique_id`, `created_on`,`approve`, `status`) VALUES ('$po_no', '$po_type', '$prj_id', '$sp_id','$org_id', '$gst_no','$project_contact','$phone_no','$mail_id' ,'$supl_name', '$supl_address', '$supl_gst', '$supl_mail', '$supl_contact', '$transport', '$transport_rate', '$transport_gst_rate', '$transport_amount', '$transport_gst_amount', '$transport_total', '$inspection', '$inspection_rate', '$inspection_gst_rate', '$inspection_amount', '$inspection_gst_amount', '$inspection_total', '$total_sum_amount','$total_sum_gst', '$total_sum_all', '$warranty', '$warranty_days', '$other_terms', '$delivery_schedule', '$random' ,'$created_on','0', '1')";

  $sql = mysqli_query($con , $query);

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

        $new_query = "INSERT INTO `prj_quotation_material` (`matid`, `specs`, `hsn_code`, `qty`, `rate`, `gst_rate`, `amount`, `gst_amount`, `total_amount`, `unique_id`, `status`, `created_on`) VALUES ('$matid' , '$specs', '$hsn_code', '$qty', '$rate', '$gst_rate', '$amount', '$gst_amount', '$total_amount', '$random', '1', '$created_on')";

        $new_sql = mysqli_query($con, $new_query);
    }

    $pay = count($_POST['pay_terms']);
    for ($j=0; $j < $pay ; $j++) { 

          $pay_terms = $_POST['pay_terms'][$j];

        $new_query_pay = "INSERT INTO `prj_quotation_payterm` (`pay_terms`, `unique_id`, `status`, `created_on`) VALUES ('$pay_terms' , '$random', '1', '$created_on')";

        $new_sql_pay = mysqli_query($con, $new_query_pay);
    }
  }


  if($sql) {
    $msg="Your Order Submitted Successfully.";
    //header( "refresh:3;url=view_orders.php" );
  } 
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Raise PO: Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">
        <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.12.1/../../css/bootstrap-select.css" /> -->

        <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.11/../../css/bootstrap-select.css" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.11/../../js/bootstrap-select.js"></script> -->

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
        <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.12.1/../../js/bootstrap-select.js"></script> -->

        <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
        
    
    <link rel="shortcut icon" href="images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

<script>
  // Form Validation
  $(document).ready(function(){
    
  $("#quotesbmt").click(function(){
    
  var supl_name = $("#supl_name").val();
  var supl_address = $("#supl_address").val();
  var supl_gst = $("#supl_gst").val();
  var supl_mail = $("#supl_mail").val();
  var supl_contact = $("#supl_contact").val();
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
  else if( supl_mail ==''){
  $('#supl_name,#supl_address,#supl_gst').css("border","1px solid #D3D3D3");

  $('#supl_mail').css("border","2px solid #ec1313");
  alert("Enter Mail Id");
  $('#supl_mail').focus();
  return false;
  }
  else if( supl_contact ==''){
  $('#supl_name,#supl_address,#supl_gst,#supl_mail').css("border","1px solid #D3D3D3");

  $('#supl_contact').css("border","2px solid #ec1313");
  alert("Enter Contact No");
  $('#supl_contact').focus();
  return false;
  }
  else {
    return true;
  }

  });
  });

</script>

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
      
           $(wrapper).append('<div class="append"><table class="table table-bordered table-hover table-responsive" style="width:75%;border:2px solid grey;"><tr><th>Pay Terms</th><td><select name="pay_terms[]" id="pay_terms" class="form-control" required><option value="">Select</option><option value="10%">10%</option><option value="30%">30%</option><option value="50%">50%</option></select></td></tr></table><button id="addrem" class="pull-right btn btn-danger btn-xs remove_field" style="margin-top: -52px;margin-right: 132px;">X</button></div>');
      
    }else{
      alert('Maximum '+max_fields+' groups are allowed.');
    }
    });
   
    $(wrapper).on("click",".remove_field", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('.append').remove(); x--;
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
    $(document).ready(function() {
      $("#project_name").change(function() { 
        var p_id = $(this).val();
        if(p_id != "") {
          $.ajax({
            url:"getsp.php",
            data:{prid:p_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#sp_name").html(resp);
            }
          });
        } else {
          $("#sp_name").html("<option value=''>------- Select --------</option>");
        }
      });
    });
</script>
<script>
    $(document).ready(function() {
      $("#stid").change(function() { 
        var org = $("#org_id").val();
        var state = $("#stid").val();
        if(state != "") {
          $.ajax({
            url:"getgst_po.php",
            data:{org_id:org, stid:state},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#gst_no").html(resp);
            }
          });
        }
      });
    });
</script>

<?php 
  $mat = "SELECT * FROM `prj_material` WHERE `status`= '1'"; 
  $ftchmat = mysqli_query($con,$mat); 
?>

<script>
  $(document).ready(function() {
    var max_field      = 40; //Maximum input boxes allowed
    var wrap         = $(".addMaterial"); //Fields wrapper
    var add_material      = $(".add"); //Add button ID
   
    var y = 1; //initlal text box count
    var z = 10;
    $(add_material).click(function(f){ //on add input button click
        f.preventDefault();
        if(y < max_field){ //max input box allowed
            y++; //text box increment
      
           $(wrap).append('<div class="appendMaterial col-lg-12" style="border: 2px dashed darkgrey;padding: 10px;margin-bottom: 20px;"><div class="col-lg-3"><div class="form-group"> <label for="matid">Material Name</label><select name="matid[]" id="matid'+z+'" class="form-control"><option value="">Select Material</option> <?php while ($rowm = mysqli_fetch_object($ftchmat)) { echo '<option value="' . $rowm->id .'">'. $rowm->material_name.'</option>'; } ?> </select></div></div><div class="col-lg-3"><div class="form-group"> <label for="specs">Specifications</label><textarea name="specs[]" id="specs" class="form-control" placeholder="Enter Specification" style="height:50px;"></textarea></div></div><div class="col-lg-2"><div class="form-group"> <label for="hsn_code">HSN Code</label> <input type="text" name="hsn_code[]" id="hsn_code" class="form-control" placeholder="Enter HSN Code"></div></div><div class="col-lg-2"><div class="form-group"> <label for="qty">Quantity</label> <input type="text" name="qty[]" id="qty" class="form-control" placeholder="Enter Quantity" onkeyup="return getValues()"></div></div><div class="col-lg-2"><div class="form-group"> <label for="rate">Rate</label> <input type="text" name="rate[]" id="rate" class="form-control" placeholder="Enter Rate" onkeyup="return getValues()"></div></div><br><br><br><br><br><div class="col-lg-2"><div class="form-group"> <label for="gst_rate">GST</label> <input type="text" name="gst_rate[]" id="gst_rate" class="form-control" placeholder="Enter GST Rate" onkeyup="return getValues()"></div></div><div class="col-lg-2"><div class="form-group"> <label for="amount">Amount</label> <input type="text" name="amount[]" id="amount" class="form-control" placeholder="Enter Amount" onkeyup="return getValues()"></div></div><div class="col-lg-2"><div class="form-group"> <label for="gst_amount">GST Amount</label> <input type="text" name="gst_amount[]" id="gst_amount" class="form-control" placeholder="Enter GST Amount" onkeyup="return getValues()"></div></div><div class="col-lg-2"><div class="form-group"> <label for="total_amount">Total Amount</label> <input type="text" name="total_amount[]" id="total_amount" class="form-control" placeholder="Enter Total Amount" onkeyup="return getValues()"></div></div><button id="addrem" class="btn btn-danger btn-xs removenew" style="margin-top:25px;">X</button></div>'); //add input box
      
    }else{
      alert('Maximum '+max_field+' groups are allowed.');
    }

      
      $('#matid'+z).selectize({
          sortField: 'text'
      });
    
      z++;
    });
   
    $(wrap).on("click",".removenew", function(f){ //user click on remove text
        f.preventDefault(); 
    $(this).parent('.appendMaterial').remove(); y--;
    });
});
</script>

<script>
  $(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".addTerms"); //Fields wrapper
    var add_button      = $(".addv"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
      
           $(wrapper).append('<div class="append col-lg-12"><div class="col-lg-3"><div class="form-group"><select name="pay_terms[]" id="pay_terms" class="form-control" required><option value="">Select</option><option value="10%">10%</option><option value="30%">30%</option><option value="50%">50%</option></select></div></div><button id="addrem" class="btn btn-danger btn-xs remove_field" style="margin-top: 5px;">X</button></div>');
      
    }else{
      alert('Maximum '+max_fields+' groups are allowed.');
    }
    });
   
    $(wrapper).on("click",".remove_field", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('.append').remove(); x--;
    });
});
  
</script>

<script>
  $(document).ready(function () {
      $('#matid').selectize({
          sortField: 'text'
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
  $(document).ready(function() {
    $("#supl_name").change(function() { 
      var suplr = $(this).val();
      
      if(suplr != "") {
        $.ajax({
          url:"getsuplrpo.php",
          data:{suplr_id:suplr},
          type:'POST',
          success:function(response) {
            var resp = $.trim(response);
            var str = resp;
            var bms_id = str.split("*");

            document.getElementById("supl_address").value = bms_id[0];
            document.getElementById("supl_gst").value = bms_id[1];
            document.getElementById("supl_mail").value = bms_id[2];
            document.getElementById("supl_contact").value = bms_id[3];

          }
        });
      } 
        else if(suplr == ""){
    
            document.getElementById("supl_address").value = '';
            document.getElementById("supl_gst").value = '';
            document.getElementById("supl_mail").value = '';
            document.getElementById("supl_contact").value = '';
        }
    });
  });

</script>

    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">   
              <?php require_once('../../header.php'); // include Header Portion ?>
               
              <?php require_once('../../menu.php'); // include Menu Portion ?>
			   
              
            </nav>

            <div id="page-wrapper">
				 <div class="row">
                    <div class="col-lg-12">
                        <h5 class="page-header" style="color: brown;font-weight: bold;text-align: center;font-size: 17px;">RAISE PO</h5>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
        <!-- <?php	
          //$id=$_GET['id'];
          //$sql_fetch = mysqli_query($con,"SELECT x.*,y.*, x.id as mat_id FROM `prj_order` x , `prj_project` y WHERE x.id = $id AND x.project_name = y.id AND x.status='1' ");
          //$fetch = mysqli_fetch_object($sql_fetch);
        ?>	 -->		   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
                   
		<span style="float:right;">
		  <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
		</span>	 	
				<?php 
          if(isset($msg)) { 
            echo "<b style=color:green;>".$msg."</b>";echo "<br>"; 
          }
        ?>
				
				<form name="form" method="POST" class="forms-sample">
          <fieldset>
                  
            <?php
              $last_id_qry = mysqli_query($con,"SELECT `po_no` FROM `prj_po_order` order by `id` DESC limit 1;");
              $count = mysqli_num_rows($last_id_qry);
                             
              if($count >= 1) {
                $get_last_id = mysqli_fetch_object($last_id_qry);
                $req_auto_id = $get_last_id->po_no+1;
              } else {
                $req_auto_id = 1;
              }
            ?>                        
            <input type="hidden" class="form-control" name="po_no" id="po_no" value="<?php echo $req_auto_id; ?>" readonly>
                            
                         
          <div class="col-lg-12">
            <div class="col-lg-4">
              <div class="form-group">
                <label for="po_type">PO Type</label>
                <select name="po_type" id="po_type" class="form-control">
                  <option value="">Select Type</option>
                  <option value="po_order">Purchase Order</option>
                  <option value="job_order">Job Order</option>
                  <option value="asset_purchase_order">Asset Purchase Order</option>
                </select>
              </div>
            </div>
            <div class="col-lg-4">
              <?php
                $sel = "SELECT * from prj_project WHERE status= '1' ORDER BY `pname` ASC  ";
                $res = mysqli_query($con,$sel); 
              ?>
              <div class="form-group">
                  <label for="project_name">Project Name</label>
                  <select name="project_name" id="project_name" class="form-control">
                    <option value="">Select Project Name</option>
                  <?php while ($row = mysqli_fetch_array($res)) { ?>
                    <?php echo "<option value='" . $row['id'] ."'>" . $row['pname']."</option>";
                  } ?>
                </select>
            </div>
          </div>

          <div class="col-lg-4">
              <?php
                $sel = "SELECT * from prj_subproject WHERE `status` = '1'";
                $res = mysqli_query($con,$sel); 
              ?>
              <div class="form-group">
                <label for="sp_name">Sub Project Name</label>
                <select name="sp_name" id="sp_name" class="form-control">
                  <option value="">---------------</option>
                </select>
              </div>
            </div>
          </div>

          <div class="col-lg-12">
            <div class="col-lg-2">
              <div class="form-group">
                <label for="org_name">Organisation Name</label>
                <?php
                  $sel = "SELECT * from prj_organisation WHERE status= '1' ORDER BY `organisation` ASC  ";
                  $res = mysqli_query($con,$sel); 
                ?>
                <div class="form-group">
                  <select name="org_id" id="org_id" class="form-control">
                    <option value="">Select Organisation Name</option>
                      <?php while ($row = mysqli_fetch_array($res)) { ?>
                      <?php echo "<option value='" . $row['id'] ."'>" . $row['organisation']."</option>";
                      } ?>
                  </select>
                </div>
              </div>
            </div>

            <div class="col-lg-2">
              <div class="form-group">
                <label for="stid">State</label>
                <?php
                  $sel = "SELECT y.`sname`,y.`id` FROM `prj_gst` x, `prj_state` y WHERE x.`state_id` = y.`id` AND x.`status`= '1'";
                  $res = mysqli_query($con,$sel); 
                ?>
                <div class="form-group">
                  <select name="stid" id="stid" class="form-control">
                    <option value="">Select State</option>
                      <?php while ($row = mysqli_fetch_array($res)) { ?>
                      <?php echo "<option value='" . $row['id'] ."'>" . $row['sname']."</option>";
                      } ?>
                  </select>
                </div>
              </div>
            </div>

            <div class="col-lg-2">
              <div class="form-group" id="gst_no">
                <label for="gst">GST No</label>
                <input type="text" class="form-control" readonly>
              </div>
            </div>

            <div class="col-lg-2">
              <div class="form-group">
                <label for="project_contact">Project Contact</label>
                <?php
                  $sel = "SELECT * FROM `mstr_emp` WHERE `status`= '1'";
                  $res = mysqli_query($con,$sel); 
                ?>
                
                  <select name="project_contact" id="project_contact" class="form-control">
                    <option value="">Select Contact</option>
                      <?php while ($row = mysqli_fetch_array($res)) { ?>
                      <?php echo "<option value='" . $row['id'] ."'>" . $row['fullname']."</option>";
                      } ?>
                  </select>
                
              </div>
            </div>

            <div class="col-lg-2">
              <div class="form-group">
                <label for="phone_no">Phone No</label>
                <input type="number" name="phone_no" id="phone_no" class="form-control" placeholder="Enter Phone No">
              </div>
            </div>

            <div class="col-lg-2">
              <div class="form-group">
                <label for="mail_id">Email ID</label>
                <input type="email" name="mail_id" id="mail_id" class="form-control" placeholder="Enter Mail ID">
              </div>
            </div>
          </div>

          <div class="col-lg-12">
            <div class="col-lg-3">
              <?php
                  $sel = "SELECT * from prj_supplier WHERE status= '1' ORDER BY `id` ASC ";
                  $res = mysqli_query($con,$sel); 
                ?>
                <div class="form-group">
                  <label for="suplr">Supplier Name</label>
                  <select name="supl_name" id="supl_name" class="form-control">
                    <option value="">Select Supplier Name</option>
                      <?php while ($row = mysqli_fetch_array($res)) { ?>
                      <?php echo "<option value='" . $row['id'] ."'>" . $row['supplier_name']."</option>";
                      } ?>
                  </select>
                </div>
            </div>

            <div class="col-lg-3">
              <div class="form-group">
                <label for="supl_address">Supplier Address</label>
                <textarea name="supl_address" id="supl_address" placeholder="Enter Supplier Address" class="form-control" readonly></textarea>
              </div>
            </div>

            <div class="col-lg-2">
              <div class="form-group">
                <label for="supl_gst">Supplier GST No</label>
                <input type="text" name="supl_gst" id="supl_gst" placeholder="Enter Supplier GST" class="form-control" readonly>
              </div>
            </div>

            <div class="col-lg-2">
              <div class="form-group">
                <label for="supl_mail">Supplier Mail ID</label>
                <input type="text" name="supl_mail" id="supl_mail" placeholder="Enter Supplier Mail ID" class="form-control" readonly>
              </div>
            </div>

            <div class="col-lg-2">
              <div class="form-group">
                <label for="supl_contact">Supplier Contact No</label>
                <input type="number" name="supl_contact" id="supl_contact" placeholder="Enter Supplier Phone Number" class="form-control" readonly>
              </div>
            </div>
          </div>

          <h5><b>Material Details</b></h5><br>    

          <div class="addMaterial">
            <div class="col-lg-12" style="border: 2px dashed darkgrey;padding: 10px;margin-bottom: 20px;">
              <div class="col-lg-3">
                <div class="form-group">
                  <label for="matid">Material Name</label>
                  <?php
                    $mat = "SELECT * FROM `prj_material` WHERE `status`= '1'";
                    $ftchmat = mysqli_query($con,$mat); 
                  ?>
                  <select name="matid[]" id="matid" class="form-control">
                    <option value="">Select Material</option>
                    <?php while ($rowm = mysqli_fetch_array($ftchmat)) { ?>
                      <?php echo "<option value='" . $rowm['id'] ."'>" . $rowm['material_name']."</option>";
                    } ?>
                  </select>
                </div>
              </div>

              <div class="col-lg-3">
                <div class="form-group">
                  <label for="specs">Specifications</label>
                  <textarea name="specs[]" id="specs" class="form-control" placeholder="Enter Specification" style="height: 50px;"></textarea>
                </div>
              </div>

              <div class="col-lg-2">
                <div class="form-group">
                  <label for="hsn_code">HSN Code</label>
                  <input type="text" name="hsn_code[]" id="hsn_code" class="form-control" placeholder="Enter HSN Code">
                </div>
              </div>

              <div class="col-lg-2">
                <div class="form-group">
                  <label for="qty">Quantity</label>
                  <input type="text" name="qty[]" id="qty" class="form-control" placeholder="Enter Quantity" onkeyup="return getValues()">
                </div>
              </div>

              <div class="col-lg-2">
                <div class="form-group">
                  <label for="rate">Rate</label>
                  <input type="text" name="rate[]" id="rate" class="form-control" placeholder="Enter Rate" onkeyup="return getValues()">
                </div>
              </div><br><br><br><br><br>

              <div class="col-lg-2">
                <div class="form-group">
                  <label for="gst_rate">GST</label>
                  <input type="text" name="gst_rate[]" id="gst_rate" class="form-control" placeholder="Enter GST Rate" onkeyup="return getValues()">
                </div>
              </div>

              <div class="col-lg-2">
                <div class="form-group">
                  <label for="amount">Amount</label>
                  <input type="text" name="amount[]" id="amount" class="form-control" placeholder="Enter Amount" onkeyup="return getValues()">
                </div>
              </div>

              <div class="col-lg-2">
                <div class="form-group">
                  <label for="gst_amount">GST Amount</label>
                  <input type="text" name="gst_amount[]" id="gst_amount" class="form-control" placeholder="Enter GST Amount" onkeyup="return getValues()">
                </div>
              </div>

              <div class="col-lg-2">
                <div class="form-group">
                  <label for="total_amount">Total Amount</label>
                  <input type="text" name="total_amount[]" id="total_amount" class="form-control" placeholder="Enter Total Amount" onkeyup="return getValues()">
                </div>
              </div>

              <div class="col-lg-2" style="margin-top: 25px;">
                <div class="form-group" id="add">
                  <button id="addrem" class="btn btn-xs btn-primary add">+</button>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-12">
            <div class="col-lg-3">
              <label for="transport">Transportation</label>&nbsp; &nbsp;
              <input type="radio" name="transport" id="transport" value="Yes"> Yes &nbsp; &nbsp;
              <input type="radio" name="transport" id="transport" value="No" checked> No
            </div>
            <div class="col-lg-2" style="display: none;" id="displayform">
              <label for="transport_rate">Transport Rate</label>
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                <input type="number" name="transport_rate" value="0" id="transport_rate" class="form-control" placeholder="Enter Rate">
              </div>
            </div>
            <div class="col-lg-1" style="display: none;" id="displayform">
              <label for="transport_gst_rate">GST</label>
              <div class="input-group">
                <input type="number" name="transport_gst_rate" value="0" id="transport_gst_rate" class="form-control" placeholder="Enter GST Rate">
                <!-- <span class="input-group-addon"><i class="fa fa-percent"></i></span> -->
              </div>
            </div>
            <div class="col-lg-2" style="display: none;" id="displayform">
              <label for="transport_amount">Amount</label>
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                <input type="number" name="transport_amount" value="0" id="transport_amount" class="form-control" placeholder="Enter Amount" readonly>
              </div>
            </div>
            <div class="col-lg-2" style="display: none;" id="displayform">
              <label for="transport_gst_amount">GST Amount</label>
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                <input type="number" name="transport_gst_amount" value="0" id="transport_gst_amount" class="form-control" placeholder="Enter GST Amount" readonly>
              </div>
            </div>
            <div class="col-lg-2" style="display: none;" id="displayform">
              <label for="transport_total">Total</label>
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                <input type="number" name="transport_total" value="0" id="transport_total" class="form-control" placeholder="Enter Total Amount" readonly>
              </div>
            </div>
          </div>

          <div class="col-lg-12" style="margin-top: 20px;">
            <div class="col-lg-3">
              <label for="inspection">Inspection</label>&nbsp; &nbsp;
              <input type="radio" name="inspection" id="inspection" value="Yes"> Yes &nbsp; &nbsp;
              <input type="radio" name="inspection" id="inspection" value="No" checked> No
            </div>
            <div class="col-lg-2" style="display: none;" id="displaynewform">
              <label for="inspection_rate">Inspection Rate</label>
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                <input type="number" name="inspection_rate" value="0" id="inspection_rate" class="form-control" placeholder="Enter Rate">
              </div>
            </div>
            <div class="col-lg-1" style="display: none;" id="displaynewform">
              <label for="inspection_gst_rate">GST</label>
              <div class="input-group">
                <input type="number" name="inspection_gst_rate" value="0" id="inspection_gst_rate" class="form-control" placeholder="Enter GST Rate">
                <!-- <span class="input-group-addon"><i class="fa fa-percent"></i></span> -->
              </div>
            </div>
            <div class="col-lg-2" style="display: none;" id="displaynewform">
              <label for="inspection_amount">Amount</label>
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                <input type="number" name="inspection_amount" value="0" id="inspection_amount" class="form-control" placeholder="Enter Amount" readonly>
              </div>
            </div>
            <div class="col-lg-2" style="display: none;" id="displaynewform">
              <label for="inspection_gst_amount">GST Amount</label>
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                <input type="number" name="inspection_gst_amount" value="0" id="inspection_gst_amount" class="form-control" placeholder="Enter GST Amount" readonly>
              </div>
            </div>
            <div class="col-lg-2" style="display: none;" id="displaynewform">
              <label for="inspection_total">Total</label>
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                <input type="number" name="inspection_total" value="0" id="inspection_total" class="form-control" placeholder="Enter Total Amount" readonly>
              </div>
            </div>
          </div>

          <div class="col-lg-12" style="margin-top: 20px;">
            <div class="col-lg-3" style="margin-top: 20px;">
              <button id="calculate" class="btn btn-success btn-xs">CLICK FOR CALCULATE TOTAL</button>
            </div>
            <div class="col-lg-2">
              <label for="total_sum_amount">Total Amount</label>
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                <input type="number" name="total_sum_amount" id="total_sum_amount" class="form-control" readonly>
              </div>
            </div>
            <div class="col-lg-2">
              <label for="total_sum_gst">Total GST Amount</label>
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                <input type="number" name="total_sum_gst" id="total_sum_gst" class="form-control" readonly>
              </div>
            </div>
            <div class="col-lg-2">
              <label for="total_sum_all">Total</label>
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                <input type="number" name="total_sum_all" id="total_sum_all" class="form-control" readonly>
              </div>
            </div>
          </div>

          <div class="col-lg-12" style="margin-top: 20px;">
            <div class="col-lg-3">
              <label for="warranty">Warranty</label>&nbsp; &nbsp;
              <input type="radio" name="warranty" id="warranty" value="Yes"> Yes &nbsp; &nbsp;
              <input type="radio" name="warranty" id="warranty" value="No" checked> No
            </div>

            <div class="col-lg-2">
              <div style="display: none;" id="displaywarranty" class="input-group">
                <input type="number" name="warranty_days" id="warranty_days" class="form-control" placeholder="Enter Warranty Period in No" >
                <span class="input-group-addon">Yrs</span>
              </div>
            </div>
          </div>

          <div class="addTerms">
            <div class="col-lg-12" style="margin-top: 20px;">
              <div class="col-lg-3">
                <div class="form-group">
                  <label for="pay_terms">Pay Terms</label>
                  <select name="pay_terms[]" id="pay_terms" class="form-control" required>
                    <option value="">Select</option>
                    <option value="10%">10%</option>
                    <option value="30%">30%</option>
                    <option value="50%">50%</option>
                  </select>
                </div>
              </div>
              <button id="addrem" class="btn btn-primary btn-xs addv" style="margin-top: 25px;">+</button>
            </div>
          </div>

          <div class="col-lg-12" style="margin-top: 20px;">
            <div class="col-lg-3">
              <div class="form-group">
                <label for="other_terms">Other Terms</label>
                <textarea name="other_terms" id="other_terms" placeholder="Enter Other Terms" class="form-control"></textarea>
              </div>
            </div>
            <div class="col-lg-3">
              <div class="form-group">
                <label for="delivery_schedule">Delivery Schedule</label>
                <textarea name="delivery_schedule" id="delivery_schedule" placeholder="Enter Delivery Schedule" class="form-control"></textarea>
              </div>
            </div>
          </div>
        </fieldset>

        <div class="col-lg-12">
          <div class="form-group">
            <input type="submit" name="quotesbmt" id="quotesbmt" value="SUBMIT" class="btn btn-success mr-2" style="float:right;">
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
