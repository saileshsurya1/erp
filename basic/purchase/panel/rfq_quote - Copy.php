<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
if(isset($_POST['rfqsbmt'])) // Add query
{
  $need_date = $_POST['need_date'];
  $organisation = $_POST['organisation'];
  $sup_loc = $_POST['sup_loc'];
  $prj_id = $_POST['prj_id'];
  $req_no = $_POST['req_no'];
  $gst_no = $_POST['gst_no'];
  $created_on = date('Y-m-d H:i:s');
  $random = rand(100000,999999);

  $query = "INSERT INTO `prj_rfq` (`need_date`, `organisation`, `sup_loc`,`prj_id`, `req_no`, `gst_no`, `unique_id`, `created_on`, `status`) VALUES ('$need_date', '$organisation', '$sup_loc','$prj_id', '$req_no', '$gst_no', '$random' ,'$created_on', '1')";

  $sql = mysqli_query($con , $query);

  if ($sql) {
    
    $suplml = count($_POST['supl_mail']);
    for ($i=0; $i < $suplml ; $i++) { 

          $supl_mail = $_POST['supl_mail'][$i];
          $req_no = $_POST['req_no'];

        $new_query = "INSERT INTO `prj_rfq_supl_mail` (`supl_mail`, `req_no`, `unique_id`, `status`, `created_on`) VALUES ('$supl_mail' , '$req_no', '$random', '1', '$created_on')";

        $new_sql = mysqli_query($con, $new_query);
    }
  }

  if($sql) {
    $msg="RFQ Added Successfully.";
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
          <script src="https://cdn.jsdelivr.net/moment../../js/2.14.1/moment.min.js"></script>
          <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/../../js/bootstrap.min.js"></script>
         <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/../../js/bootstrap-datetimepicker.min.js"></script>
       
          <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/../../css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->
		
		<link rel="shortcut icon" href="images/favicon.png" />

<script>
  // Form Validation
  $(document).ready(function(){
    
  $("#rfqsbmt").click(function(){
    
  var need_date = $("#need_date").val();
  var supl_mail = $("#supl_mail").val();

  // Checking for Blank Fields.

  if( need_date ==''){
  $('#need_date').css("border","2px solid #ec1313");
  alert("Enter Need By Date");
  $('#need_date').focus();
  return false;
  }
  else if( supl_mail ==''){
  $('#need_date').css("border","1px solid #D3D3D3");

  $('#supl_mail').css("border","2px solid #ec1313");
  alert("Enter Supplier Mail ID");
  $('#supl_mail').focus();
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
      
           $(wrapper).append('<div class="append"><table class="table table-bordered table-hover table-responsive" style="border: 2px solid grey;"><tr><th>Pay Terms</th><td><select name="pay_terms" id="pay_terms" class="form-control"><option value="">Select</option></select></td></tr></table><button id="addrem" class="btn btn-danger btn-xs remove_field">X</button></div>');
      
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

    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">   
               
			    <div class="navbar-header">
            <img src="../panel/images/logo.png" class="navbar-brand" style="height: 70px; width: 175px;">
          </div>
               
			   
              
            </nav>

            <div id="page-wrapper" style="margin-top:75px;margin-left: 0px; ">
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
        ?>	 -->		   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
                   
		<!-- <span style="float:right;">
		  <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
		</span> -->	 	
				
				
				<form name="form" method="POST" class="forms-sample">
          <fieldset>
           <?php 
                  $rfq_no = $_GET['rfq_no'];
                  $sql_fetchs = mysqli_query($con,"SELECT x.*,y.`pname`,y.`id` as prid,z.`req_phone`,a.`fullname`,a.`uemail` FROM `prj_rfq` x, `prj_project` y, `prj_requisition` z, `mstr_emp` a WHERE x.`rfq_no` = $rfq_no AND x.`prj_id` = y.`id` AND x.`req_no` = z.`reqno` AND z.`req_person` = a.`id` AND x.`status` = '1' ");

                  $i = 1;
                  

                  while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?> 

                    <legend><h5><b>RFQ Details info:-</b></h5></legend>

                    <div class="addnew">

                    <table class="table table-bordered table-hover table-responsive" style="border: 2px solid grey;">
                      <!-- <thead> -->
                        <tr>
                          <th colspan="2">RFQ No</th>
                          <td colspan="3">
                            <?php echo $fetchs->rfq_no;  ?>
                            <input type="hidden" name="req_no" id="req_no" value="<?php echo $fetchs->rfq_no; ?>">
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
                        </td>
                      </tr>
                      <tr>
                        <th colspan="2">Supply Location</th>
                        <td colspan="8"></td>
                      </tr>

                      <tr>
                        <th colspan="2">Project GST No</th>
                        <td colspan="8"><?php echo $fetchs->gst_no;  ?></td>
                      </tr>

                      <tr>
                        <th colspan="2">Project Contact</th>
                        <td colspan="2"><?php echo $fetchs->fullname;  ?></td>
                        <th>Phone No</th>
                        <td colspan="2"><?php echo $fetchs->req_phone;  ?></td>
                        <th>Email</th>
                        <td colspan="2"><?php echo $fetchs->uemail;  ?></td>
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
                          <input type="number" name="supl_contact" id="supl_contact" class="form-control" placeholder="Enter Contact No">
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
                        $sql_fetchm = mysqli_query($con,"SELECT y.specs, c.material_name as mname FROM `prj_rfq` x, `prj_requisition_bom` y, `prj_material` c WHERE x.rfq_no= $rfqid AND x.req_no = y.reqno AND y.material_name = c.id AND x.status='1'");
                          $j = 1;
                        while($show = mysqli_fetch_object($sql_fetchm)){
                      ?>

                      <tr>
                        <td><?php echo $j;?></td>
                        <td><?php echo $show->mname;?></td>
                        <td><?php echo $show->specs;?></td>
                        <td>
                          <input type="text" name="hsn_code" id="hsn_code" class="form-control" placeholder="Enter HSN Code">
                        </td>
                        <td>
                          <input type="number" name="qty[]" id="qty" class="form-control" placeholder="Enter Quantity" onkeyup="return getValues()">
                        </td>
                        <td>
                          <input type="number" name="rate[]" id="rate" class="form-control" placeholder="Enter Rate" onkeyup="return getValues()">
                        </td>
                        <td>
                          <input type="number" name="gst_rate[]" id="gst_rate" class="form-control" placeholder="Enter GST Rate" onkeyup="return getValues()">
                        </td>
                        <td>
                          <input type="number" name="amount[]" id="amount" class="form-control" placeholder="Enter Amount" onkeyup="return getValues()" readonly>
                        </td>
                        <td>
                          <input type="number" name="gst_amount[]" id="gst_amount" class="form-control" placeholder="Enter GST Amount" onkeyup="return getValues()" readonly>
                        </td>
                        <td>
                          <input type="number" name="total_amount[]" id="total_amount" class="form-control" placeholder="Enter Total Amount" onkeyup="return getValues()" readonly>
                        </td>
                      </tr>

                      <?php $j++; } ?>

                      <tr>
                        <th colspan="2">Transportation</th>
                        <td colspan="2">
                          <input type="radio" name="transport" id="transport" value="Yes"> Yes &nbsp; &nbsp;
                          <input type="radio" name="transport" id="transport" value="No"> No
                        </td>
                        <td colspan="1"></td>
                        <td>
                          <div style="display: none;" id="displayform">
                            <input type="number" name="transport_rate" id="transport_rate" class="form-control" placeholder="Enter Rate" onkeyup="return gettrns()">
                          </div>
                        </td>
                        <td>
                          <div style="display: none;" id="displayform">
                            <input type="number" name="transport_gst_rate" id="transport_gst_rate" class="form-control" placeholder="Enter GST Rate" onkeyup="return gettrns()">
                          </div>
                        </td>
                        <td>
                          <div style="display: none;" id="displayform">
                            <input type="number" name="transport_amount" id="transport_amount" class="form-control" placeholder="Enter Amount" onkeyup="return gettrns()">
                          </div>
                        </td>
                        <td>
                          <div style="display: none;" id="displayform">
                            <input type="number" name="transport_gst_amount" id="transport_gst_amount" class="form-control" placeholder="Enter GST Amount" onkeyup="return gettrns()" readonly>
                          </div>
                        </td>
                        <td>
                          <div style="display: none;" id="displayform">
                            <input type="number" name="transport_total" id="transport_total" class="form-control" placeholder="Enter Total Amount" onkeyup="return gettrns()" readonly>
                          </div>
                        </td>

                      </tr>

                      <tr>
                        <th colspan="2">Inspection</th>
                        <td colspan="2">
                          <input type="radio" name="inspection" id="inspection" value="Yes"> Yes &nbsp; &nbsp;
                          <input type="radio" name="inspection" id="inspection" value="No"> No
                        </td>
                        <td colspan="1"></td>
                        <td>
                          <div style="display: none;" id="displaynewform">
                            <input type="number" name="inspection_rate" id="inspection_rate" class="form-control" placeholder="Enter Rate" >
                          </div>
                        </td>
                        <td>
                          <div style="display: none;" id="displaynewform">
                            <input type="number" name="inspection_gst_rate" id="inspection_gst_rate" class="form-control" placeholder="Enter GST Rate" >
                          </div>
                        </td>
                        <td>
                          <div style="display: none;" id="displaynewform">
                            <input type="number" name="inspection_amount" id="inspection_amount" class="form-control" placeholder="Enter Amount" >
                          </div>
                        </td>
                        <td>
                          <div style="display: none;" id="displaynewform">
                            <input type="number" name="inspection_gst_amount" id="inspection_gst_amount" class="form-control" placeholder="Enter GST Amount" >
                          </div>
                        </td>
                        <td>
                          <div style="display: none;" id="displaynewform">
                            <input type="number" name="inspection_total" id="inspection_total" class="form-control" placeholder="Enter Total Amount" >
                          </div>
                        </td>

                      </tr>

                      <tr>
                        <td colspan="6"></td>
                        <th>TOTAL</th>
                        <td>
                          <input type="number" name="total_sum_amount" id="total_sum_amount" class="form-control" readonly>
                        </td>
                        <td>
                          <input type="number" name="total_sum_gst" id="total_sum_gst" class="form-control" readonly>
                        </td>
                        <td>
                          <input type="number" name="total_sum_all" id="total_sum_all" class="form-control" readonly>
                        </td>
                      </tr>

                      <tr>
                        <th colspan="2">Warranty</th>
                        <td colspan="2">
                          <input type="radio" name="warranty" id="warranty" value="Yes"> Yes &nbsp; &nbsp;
                          <input type="radio" name="warranty" id="warranty" value="No"> No
                        </td>
                        <td>
                          <div style="display: none;" id="displaywarranty">
                            <input type="number" name="warranty_days" id="warranty_days" class="form-control" placeholder="Enter Warranty Period in No" >
                          </div>
                        </td>
                        <td colspan="5"></td>
                      </tr>

                      <tr>
                        <th colspan="2">Pay Terms</th>
                        <td colspan="2">
                          <select name="pay_terms" id="pay_terms" class="form-control">
                            <option value="">Select</option>
                            <option value="10%">10%</option>
                            <option value="30%">30%</option>
                            <option value="50%">50%</option>
                          </select>
                        </td>
                        <td>
                          <button id="addrem" class="btn btn-primary btn-xs addv">+</button>
                        </td>
                        <td colspan="5"></td>
                      </tr>
                      <!-- <tr>
                        <th colspan="2">Pay Terms</th>
                        <td colspan="2">
                          <select name="pay_terms" id="pay_terms" class="form-control">
                            <option value="">Select</option>
                          </select>
                        </td>
                        <td>
                          <button id="addrem" class="btn btn-primary btn-xs addv">+</button>
                        </td>
                        <td colspan="5"></td>
                      </tr> -->

                      <tr>
                        <th colspan="2">Other Terms</th>
                        <td colspan="8">
                          <input type="text" name="other_terms" id="other_terms" class="form-control">
                        </td>
                      </tr>

                      <tr>
                        <th colspan="2">Delivery Schedule</th>
                        <td colspan="8">
                          <input type="text" name="delivery_schedule" id="delivery_schedule" class="form-control">
                        </td>
                      </tr>

                    </table>
                    </div>
                    <?php
                      $i++; 
                    } ?> 
        </fieldset>
        
        <!-- <fieldset>
          <div class="addSupplier">
            <div class="col-lg-12">
              <div class="col-lg-3">
                <div class="form-group">
                  <label for="supl_mail">Supplier Mail Id</label>
                  <input type="email" name="supl_mail[]" id="supl_mail" class="form-control">
                </div>
              </div>
              <button id="addrem" class="btn btn-primary btn-xs addv" style="margin-top: 25px;">+</button>
            </div>
          </div>
        </fieldset> -->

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
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

        <script>
          var netamt = 0;
          function getValues()
            {
                  var qty = 0;
                  var rate = 0;
                  var total_pc=0;
                  var gst_percent=0;
                  var gst_value=0;
                  var obj = document.getElementsByTagName("input");
                  for(var i=0; i<obj.length; i++)
                  {
                   if(obj[i].name == "qty[]"){var qty = obj[i].value;}
                   if(obj[i].name == "rate[]"){var rate = obj[i].value;}
               if(obj[i].name == "amount[]")
                {
                  if(qty > 0 && rate > 0) {

                    obj[i].value = (qty*rate).toFixed(2);netamt+=eval((obj[i].value*1));
                    var total_pc = obj[i].value;
                  }
                        else {

                          obj[i].value = 0;netamt+=(obj[i].value*1);
                        }
                }
               if(obj[i].name == "gst_rate[]"){var gst_percent= obj[i].value;}
               if(obj[i].name == "gst_amount[]")
                {
                  if(total_pc > 0 && gst_percent > 0) {

                    obj[i].value = ((total_pc*gst_percent)/100).toFixed(2);netamt+=eval((obj[i].value*1));
                    var gst_value = obj[i].value;
                  }
                        else {
                          obj[i].value = 0;netamt+=(obj[i].value*1);
                        }
                }
                   if(obj[i].name == "total_amount[]")
                   {
                if(total_pc > 0 && gst_value > 0) {
                  obj[i].value =((qty*rate)+((qty*rate)*gst_percent/100)).toFixed(2);netamt+=eval((obj[i].value*1));
                }
                    else {
                      obj[i].value = 0;netamt+=(obj[i].value*1);
                    }
                  }
              }
                  
                  netamt=0;
              }
        </script>

        <script>
          var netamt = 0;
          function gettrns()
            {
                  var qty = 0;
                  var rate = 0;
                  var total_pc=0;
                  var gst_percent=0;
                  var gst_value=0;
                  var obj = document.getElementsByTagName("input");
                  for(var i=0; i<obj.length; i++)
                  {
                   
                   if(obj[i].name == "transport_rate"){var rate = obj[i].value;}
               if(obj[i].name == "transport_amount")
                {
                  if(rate > 0) {

                    obj[i].value = (rate).toFixed(2);netamt+=eval((obj[i].value));
                    var total_pc = obj[i].value;
                  }
                        else {

                          obj[i].value = 0;netamt+=(obj[i].value*1);
                        }
                }
               if(obj[i].name == "transport_gst_rate"){var gst_percent= obj[i].value;}
               if(obj[i].name == "transport_gst_amount")
                {
                  if(total_pc > 0 && gst_percent > 0) {

                    obj[i].value = ((total_pc*gst_percent)/100).toFixed(2);netamt+=eval((obj[i].value*1));
                    var gst_value = obj[i].value;
                  }
                        else {
                          obj[i].value = 0;netamt+=(obj[i].value*1);
                        }
                }
                   if(obj[i].name == "transport_total[]")
                   {
                if(total_pc > 0 && gst_value > 0) {
                  obj[i].value =((qty*rate)+((qty*rate)*gst_percent/100)).toFixed(2);netamt+=eval((obj[i].value*1));
                }
                    else {
                      obj[i].value = 0;netamt+=(obj[i].value*1);
                    }
                  }
              }
                  
                  netamt=0;
              }
        </script>

    </body>
</html>
