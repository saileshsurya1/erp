<?php include("../../../config.php"); ?>

<?php
if (isset($_GET['request_num']) && strtoupper($_GET['trnsctyp']) != 'CREDIT') {
$request_no = $_GET['request_num'];
// $request_no_numeric = preg_replace('/\D/', '', $request_no);
// $req_no = substr($request_no_numeric, -1);
?>
<div class="row" style="margin-top: 20px;">
<?php
    $pr_id = $_GET['py_req_id'];
    $lcdiscqry = mysqli_query($con, "SELECT * FROM fin_lc_discunt WHERE status = '1' AND lcd_uniqueId = '" . mysqli_real_escape_string($con, $request_no) . "'");

    $fetch = mysqli_fetch_object($lcdiscqry);

    $lcnoqry = mysqli_query($con,"SELECT id,lcnum FROM fin_lce WHERE id = '$fetch->lc_no_id'");
    $fthlcno = mysqli_fetch_object($lcnoqry);

    $organqry = mysqli_query($con,"SELECT id,organisation FROM prj_organisation WHERE id = '$fetch->org_id'");
    $fthorgan = mysqli_fetch_object($organqry);

    $supplrqry = mysqli_query($con,"SELECT id,supplier_name FROM prj_supplier WHERE id = '$fetch->suplr_id'");
    $fthsupplier = mysqli_fetch_object($supplrqry);

    $projectqry = mysqli_query($con,"SELECT id,pname FROM prj_project WHERE id = '$fetch->prj_id'");
    $fthproject = mysqli_fetch_object($projectqry);

    $subprjqry = mysqli_query($con,"SELECT id,spname FROM prj_subproject WHERE id = '$fetch->subprj_id'");
    $fthsubprj = mysqli_fetch_object($subprjqry);

    $nameqry = mysqli_query($con,"SELECT id,fullname FROM mstr_emp WHERE id = '$fetch->created_by'");
    $fthname = mysqli_fetch_object($nameqry);
?>
<center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">LC Discounting Payment Details</h4></center>
<div class="col-lg-12">
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="reqno">LC Number</label>
        <select class="form-control" name="lcno" id="lcno" readonly>
          <option value="<?php echo $fthlcno->id;?>"><?php echo $fthlcno->lcnum;?></option>
        </select>
        <input type="hidden" name="pay_rqst_id" value="<?php echo $_GET['py_req_id'];?>">
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="reqno">LC Date</label>
        <input type="text" name="lcdt" id="lcdt" value="<?php echo date('d-m-Y',strtotime($fetch->lc_dt)); ?>" class="form-control" readonly>
        <input type="hidden" name="pay_rqst_id" value="<?php echo $_GET['py_req_id'];?>">
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="reqno">LC Amount</label>
        <input type="text" name="lcamnt" id="lcamnt" value="<?php echo $fetch->lc_amnt; ?>" class="form-control" readonly>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="organisation">organisation</label>
        <select class="form-control" name="organ" id="organ" readonly>
          <option value="<?php echo $fthorgan->id;?>"><?php echo $fthorgan->organisation;?></option>
        </select>
      </div>
    </div>
    
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="podate">Project</label>
        <select class="form-control" name="project" id="project" readonly>
          <option value="<?php echo $fthproject->id;?>"><?php echo $fthproject->pname;?></option>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="podate">Sub Project</label>
        <select class="form-control" name="subprj" id="subprj" readonly>
          <option value="<?php echo $fthsubprj->id;?>"><?php echo $fthsubprj->spname;?></option>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="podate">Supplier Name</label>
        <select class="form-control" name="supplier" id="supplier" readonly>
          <option value="<?php echo $fthsupplier->id;?>"><?php echo $fthsupplier->supplier_name;?></option>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="podate">Request By</label>
        <select class="form-control" name="fullname" id="fullname" readonly>
          <option value="<?php echo $fthname->id;?>"><?php echo $fthname->fullname;?></option>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="podate">Request Date</label>
        <input type="text" name="creaton" id="creaton" value="<?php echo date('d-m-Y H:i:s',strtotime($fetch->created_dt)); ?>" class="form-control" readonly>
      </div>
    </div>
    <?php if(!isset($_GET['peid'])){?>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="message">Message</label>
        <textarea name="description" id="description" class="form-control w-100" rows="2"></textarea>
      </div>
    </div>
  <div class="col-lg-12"></div>
</div>
<?php }?>
<div class="col-lg-12">
  <div class="col-lg-12">
    <legend><h5><strong>Invoice Details</strong></h5></legend>
      <div class="table-responsive">
        <table class="table table-bordered table-responsive" id="dynamic_field">
         <thead> 
           <tr> 
             <th>Slno</th>
             <th>Invoice Number</th>
             <th>Invoice Date</th>
             <th>Amount</th>
             <?php if(!isset($_GET['peid'])){?><th>Add</th><?php }?>
           </tr> 
         </thead>
         <tbody>
           <?php 
            $ttlpramnt=0;
            $sqlquery=mysqli_query($con,"SELECT `invoice_number`,`invcamnt`,`invcdt`,`reqamnt` FROM `fin_lc_discunt_invcdtls` WHERE `lc_discunt_id`='$fetch->id' ORDER BY `id` ASC"); 

            if(mysqli_num_rows($sqlquery)>0){
                $j=1; 
                while($data=mysqli_fetch_object($sqlquery)){
                    ?>
           <tr>
        <td class="text-center"><?php echo $j++; ?></td>
        <td style="color: blue;" align="center">
            <input type="text" class="form-control" name="invoice_number[]" id="invoice_number" value="<?php echo $data->invoice_number;?>" placeholder="Invoice No" readonly> 
        </td>
        <td>
            <input type="text" class="form-control" name="invcdt[]" id="invcdt" value="<?php echo date('d-m-Y',strtotime($data->invcdt));?>" placeholder="Enter Date Here" readonly>
        </td>
        <td style="color: blue;" align="center">
            <div class="input-group"><span class="input-group-addon"><i class="fa fa-rupee"></i></span><input type="text" class="form-control invcamount" name="invcamnt[]" id="invcamnt" placeholder="Enter Amount Here" value="<?php echo $data->reqamnt; ?>" readonly></div>
        </td>
    </tr>
<?php } }?>
 </tbody>
 <?php if(!isset($_GET['peid'])){?>
 <tbody>
    <tr>
    <td align="center" colspan="2">
      <label for="ltr_ctg_nm">Other :</label>
    </td>
    <td style="color:blue;" align="center">
      <select class="form-control select2" name="other_reason[]" id="other_reason">
          <option class="w3-opacity" value="">Select</option>
           <?php
            $subtype_list = mysqli_query($con, "SELECT DISTINCT id,subtypenm FROM fin_grouping_subtype WHERE lnkwith='Indivisual' ORDER BY `subtypenm` ASC");
            while ($subtype = mysqli_fetch_object($subtype_list)) {
                echo "<option value='{$subtype->id}'>{$subtype->subtypenm}</option>";
            }
        ?>
        </select>
    </td>
    <td style="color:blue;" align="center">
      <div class="input-group"><span class="input-group-addon"><i class="fa fa-rupee"></i></span><input type="text" name="other_amt[]" id="other_amt" class="form-control persum" onKeyPress="return validateNumber(this,event)" placeholder="amount"></div>
    </td>
    <td align="center" colspan="2">
      <button type="button" class="btn btn-primary btn-xs add_field_button" name="add" id="add" style="margin-top: 5px;"><i class="fa fa-plus fa-fw"></i></button>
    </td>
  </tr>
  <?php }?>
  <tr>
    <th colspan='3' class='fw-bolder text-right'>Total Requested amount</th>
     <th><div class="input-group"><span class="input-group-addon"><i class="fa fa-rupee"></i></span><input class="form-control" type="text" name="total_amount" id="all_total" value="<?php echo $fetch->totl_amt_discunt;?>" onkeyup="ttlamnt()" readonly></div></th>
     <input type="hidden" class="form-control" name="chkamt" id="chkamt" value="">
              <input type="hidden" class="form-control" name="demo" id="demo" value="">
  </tr>
  </tbody>

</table>
</div>
</div>
</div>
</div>
<?php }else if(isset($_GET['orgnm'])){ 
    $orgnm = $_GET['orgnm'];
    ?>
<div class="row" style="margin-top: 20px;">
<center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">LC Discounting Payment Details</h4></center>
<div class="col-lg-12">
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="podate">Supplier</label>
        <select class="form-control" name="supplier" id="cr_supplier">
          <option class="w3-opacity" value="">Select supplier</option>
           <?php
            $supplier_list = mysqli_query($con, "SELECT DISTINCT id,supplier_name FROM prj_supplier ORDER BY `supplier_name` DESC");
            while ($suppl = mysqli_fetch_object($supplier_list)) {
                echo "<option value='{$suppl->id}'>{$suppl->supplier_name}</option>";
            }
        ?>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="podate">Project</label>
        <select class="form-control select2" name="project" id="cr_proj">
          <option class="w3-opacity" value="">Select Project</option>
           <?php
            $prj_list = mysqli_query($con, "SELECT DISTINCT id,pname FROM prj_project WHERE status='1' AND (ptype_org='$orgnm' OR ptype='Corporate') ORDER BY `pname` ASC");
            
            while ($project_nm = mysqli_fetch_object($prj_list)) {
                echo "<option value='{$project_nm->id}'>{$project_nm->pname}</option>";
            }
        ?>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="podate">Sub Project</label>
        <select name="subprj" id="cr_subprj" class="form-control-select_subprj select2" >
          <option value=""></option>
       </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="message">Message</label>
        <textarea name="description" id="cr_description" class="form-control w-100" rows="2"></textarea>
      </div>
    </div>
  <div class="col-lg-12"></div>
</div>
</div>
<?php } ?>
<script type="text/javascript">
    $(document).ready(function () {
      $('#other_reason').select2({
      sortField: 'text',
      placeholder: '---Select Head---',
      allowEmptyOption: false,
      });
      $('#cr_supplier').select2({
      sortField: 'text',
      placeholder: '---Select Supplier---',
      allowEmptyOption: false,
      });
      $('#cr_proj').select2({
      sortField: 'text',
      placeholder: '---Select Project Name---',
      allowEmptyOption: false,
      });
      $('#cr_subprj').select2({
      sortField: 'text',
      });
   });

    //get sub project 
   $(document).ready(function () {
    $("#cr_proj").change(function () {
        getSubproject();
    });
    });

    function getSubproject() {
        var pname = $("#cr_proj").val().trim();

        if (pname !== "") {
            $.ajax({
                url: "LC_processing_pay_assign/get_data.php",
                type: "POST",
                data: { prj: pname },
                success: function (data) {
                    $("#cr_subprj").html($.trim(data));
                },
                error: function (xhr, status, error) {
                    console.error("AJAX Error:", status, error);
                }
            });
        }
    }
     function validateNumber(input, event) {
      var key = event.keyCode || event.which;
      var keyChar = String.fromCharCode(key);

      // Allow digits, backspace, delete, arrow keys, and dot (for decimal numbers)
      if (!/^\d$/.test(keyChar) && key !== 8 && key !== 46 && (key < 37 || key > 40)) {
        event.preventDefault();
      }

      // If you want to allow decimal numbers, you can add additional logic here
      var value = input.value;
      if (key === 46 && value.indexOf('.') !== -1) { // Prevent multiple dots
        event.preventDefault();
      }
    }
</script>
<script type="text/javascript">
  var i = 0;

  // Add new row when the "add" button is clicked
  $("#add").click(function() {
    ++i;
    var newRow = $('<tr class="input_fields_wrap_tc" id="append' + i + '">' +
      '<td align="center" colspan="2"><label for="ltr_ctg_nm">Other :</label></td>' +
      '<td  align="center">' +
        '<select class="form-control" name="other_reason[]" id="other_reason' + i + '">' +
          getOptionsHTML() + 
        '</select>' +
      '</td>' +
      '<td style="color:blue;" align="center">' +
        '<div class="input-group">' +
          '<span class="input-group-addon"><i class="fa fa-rupee"></i></span>' +
          '<input type="text" class="form-control persum" name="other_amt[]" id="other_amt' + i + '" onkeypress="return validateNumber(this, event);" value="" placeholder="Amount">' +
        '</div>' +
      '</td>' +
      '<td><button type="button" class="btn btn-danger remove-tr">X</button></td>' +
      '<td></td>' +
    '</tr>');

    $("#dynamic_field").append(newRow);
    $('#other_reason' + i).select2({
      placeholder: "Select",
      allowClear: true
    });

    $("#other_amt" + i).keyup(function() {
      ttlamnt();
    });
  });

  $(document).on('click', '.remove-tr', function() {
    var removedAmount = $(this).closest('tr').find('input[name="other_amt[]"]').val();
    var removedAmountInt = parseFloat(removedAmount) || 0;

    ttlamnt(removedAmountInt);

    $(this).closest('tr').remove();
  });
//to calculate total amount
    function ttlamnt() {
        var total = 0; 
        var totalsum = 0;  

        var invoiceAmounts = document.querySelectorAll('input[name^="invcamnt"]');
        invoiceAmounts.forEach(function(input) {
            total += parseFloat(input.value) || 0; 
        });

        var persumAmounts = document.querySelectorAll('.persum');
        persumAmounts.forEach(function(input) {
            totalsum += parseFloat(input.value) || 0; 
        });

        total += totalsum;

        document.getElementById('all_total').value = total.toFixed(2); 
    }

    document.querySelectorAll('input[name^="invcamnt"], .persum').forEach(function(input) {
    input.addEventListener('input', ttlamnt);  
    });

</script>

<script type="text/javascript">
  var subtypeOptions = <?php
    $subtype_list = mysqli_query($con, "SELECT DISTINCT id, subtypenm FROM fin_grouping_subtype WHERE lnkwith='Indivisual' ORDER BY subtypenm ASC");
    $options = [];
    while ($subtype = mysqli_fetch_object($subtype_list)) {
        $options[] = ['id' => $subtype->id, 'subtypenm' => $subtype->subtypenm];
    }
    echo json_encode($options);
  ?>;

  function getOptionsHTML() {
    var optionsHTML = '<option class="w3-opacity" value="">Select</option>';
    subtypeOptions.forEach(function(subtype) {
      optionsHTML += '<option value="' + subtype.id + '">' + subtype.subtypenm + '</option>';
    });
    return optionsHTML;
  }

</script>
