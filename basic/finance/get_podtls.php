<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>		                         

<!-- 
::Page Nomenclature::

# Module Name: Finance Module <Module name for which is it used>
# Page Name: get_podtl.php   <self page name>
# About Page: This page is used for lc add page.
        
# Creation By: Saheb sir <who created the page>
# Creation Date: 2021-08-02 <page creation date>

# Modification By: Sambit Kumar Pati <who recently modified this page>
# Modification Date: 2021-08-31 <page modification date>

# Linked Page(s): lcentry.php <pages name that link with this page>
# Database Tables:  lcr_po_dtls,prj_po_order <tables name that link with this page>

-->
<?php
if(isset($_REQUEST['pr_id'])){
  $pr_id = $_REQUEST['pr_id'];
  $org = $_REQUEST['org'];
  $party = $_REQUEST['party'];
}


if(isset($_REQUEST['pr_idedit'])){
  $pr_id = $_REQUEST['pr_idedit'];
  $org = $_REQUEST['orgedit'];
  $party = $_REQUEST['partyedit'];
  $id = $_REQUEST['id'];
}

?>
<script type="text/javascript">
  
  $(document).ready(function()
   {
    var max_fields      = 100; //Maximum input boxes allowed
    var wrapper         = $(".input_fields_wrap"); //Fields wrapper
    var add_button      = $(".add_field_button"); //Add button ID
    var x = 1; //initlal text box count
    var y =100;
      $(add_button).click(function(e){ //on add input button click
          e.preventDefault(); //max input box allowed
      var pono = $("#pono").val();

        if(x < max_fields){ //max input box allowed
          x++;
          $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-3"><div class="form-group"><select name="pono[]" id="pono'+y+'" data-id="'+y+'"   class="form-control"  required><option value="">---Select PO ---</option><?php $sqs = mysqli_query($con,"select * from prj_po_order where prj_id='$pr_id' and org_id='$org' and supl_name='$party' and status='1'") or die(mysqli_error($con)); while($rsm = mysqli_fetch_array($sqs)) { $poid = $rsm['id']; $po_no = $rsm['po_no']; ?> <option value="<?php echo $poid; ?>"><?php echo $po_no; ?></option> <?php } ?> </select></div></div><div class="col-lg-2"><div class="form-group"><div class="amnts'+x+'"><input type="text" readonly name="amnt[]" id="amnt'+y+'" class="form-control calalwd"></div></div></div><div class="col-lg-2"><button class="btn btn-danger btn-xs" id="remove_field"style="margin-top:3px;">X</button></div></div>'); //add input box


$("#pono"+y).change(function(){
  var did = $(this).attr("data-id");
  var rcrdid = $("#pono"+did).val();
  if( rcrdid != ''){
    $.ajax(
    {
      url:"get_amount.php",
      data:{id:rcrdid},
      type:'POST',
      success:function(hulk)
      {
        var sd = $.trim(hulk);
        $("#amnt"+did).val(sd);
        ttlamnt();
      }
    });
    
  }
});
          y++;
		    }
      });
  $(wrapper).on("click","#remove_field", function(e){ //user click on remove text
       e.preventDefault();
      $(this).closest('#append').remove();
       ttlamnt();
    });
  });

</script>

<div class="row">
  <div class="col-lg-12">


      <div class="col-lg-3">              
          <div class="form-group">
            <label for="pono">PO No. :</label>
          </div>
      </div>
       <div class="col-lg-2">              
          <div class="form-group">
            <label for="amnt">Amount :</label>
          </div>
      </div>
      <div class="col-lg-2">
        <div class="form-group">
          <button class="btn btn-primary btn-xs add_field_button">+</button>
        </div>
   </div>
  </div>

  <div class="input_fields_wrap">

  <?php
  if(isset($_REQUEST['pr_idedit']))
    {
    $t=200;                                       
    $ttlsngleamnt=0;
      $sqlquery=mysqli_query($con,"SELECT x.*,y.`po_no` as ponoorginal FROM `fin_lcr_po_dtls` x,`prj_po_order` y WHERE x.`po_no`=y.`id` and x.`status`='1' and x.`lcr_id`='$id'");
      while($data=mysqli_fetch_object($sqlquery)){ ?>
  <div class="col-lg-12"  id="append">

    <div class="col-lg-3">
      <div class="form-group">
          <select name="pono[]" id='<?php echo "pono$t"; ?>' required class="form-control" >
            <option value="<?php echo $data->po_no; ?>"><?php echo $data->ponoorginal; ?></option>";
            <option value="">---Select PO ---</option>
            <?php 
            $sqs = mysqli_query($con,"SELECT * from prj_po_order where prj_id='$pr_id' and org_id='$org' and supl_name='$party' and status='1'") or die(mysqli_error($con));
            while($rsm = mysqli_fetch_array($sqs))
            {
              $poid = $rsm['id'];
              $po_no = $rsm['po_no']; ?>
            <option value="<?php echo $poid; ?>"><?php echo $po_no; ?></option>
            <?php
            }
            ?>
          </select>   
      </div>
<script type="text/javascript">

  $("#pono<?php echo $t; ?>").change(function(){
  var rcrdid = $("#pono<?php echo $t; ?>").val();
  if( rcrdid != '')
  {
    $.ajax(
    {
      url:"get_amount.php",
      data:{id:rcrdid},
      type:'POST',
      success:function(hulk)
      {
        var sd = $.trim(hulk);
        $("#amnt<?php echo $t; ?>").val(sd);
        ttlamnt();
      }
    });
  }
});

</script>
      </div>
      <div class="col-lg-2">   
        <div class="form-group">
          <div class="amnts1">
            <input type="text" readonly name="amnt[]" id='<?php echo "amnt$t"; ?>' value="<?php echo $data->amnt; $snglmnt=$data->amnt; $ttlsngleamnt=$ttlsngleamnt+$snglmnt; ?>" class="form-control calalwd">
          </div>
        </div>
      </div>
      <div class="col-lg-2"><button class="btn btn-danger btn-xs" id="remove_field"style="margin-top:3px;">X</button></div>

  </div>
   <?php $t++; }
    }else{
  ?>
    <div class="col-lg-12 ">
      <div class="col-lg-3">
        <div class="form-group">
            <select name="pono[]" id="pono" class="form-control" required>
              <option value="">---Select PO ---</option>
              <?php 
              $sqs = mysqli_query($con,"SELECT * from prj_po_order where prj_id='$pr_id' and org_id='$org' and supl_name='$party' and status='1'") or die(mysqli_error($con));
              while($rsm = mysqli_fetch_array($sqs))
              {
                $poid = $rsm['id'];
                $po_no = $rsm['po_no']; ?>
              <option value="<?php echo $poid; ?>"><?php echo $po_no; ?></option>
              <?php
              }
              ?>
            </select>   
          </div>
        </div>
        <div class="col-lg-2">   
          <div class="form-group">
            <div class="amnts1">
              <input type="text" readonly name="amnt[]" id="amnt" class="form-control calalwd">
            </div>
          </div>
        </div>
  </div>
  <?php } ?>                                  
  </div>
  <div class="col-lg-12 ">
    <div class="col-lg-3" style="text-align:right;">
      <div class="form-group"><br>
       <label for="tot">Total :</label> 
      </div>
    </div>
    <div class="col-lg-2">   
      <div class="form-group">
        <input type="text" readonly name="amntt" id="amntt" value="<?php if(isset($_REQUEST['pr_idedit']))
    { echo $ttlsngleamnt; } ?>" class="form-control">
      </div>
    </div>
  </div>
</div>

<script>
function ttlamnt()
{
  var getdata= 0;
  $(".calalwd").each(function()
  {
    getdata += +$(this).val();
  });
  var getdata = getdata.toFixed(2);
  $("#amntt").val(getdata);
}

$("#pono").change(function(){
  var rcrdid = $("#pono").val();
  if( rcrdid != '')
  {
    $.ajax(
    {
      url:"get_amount.php",
      data:{id:rcrdid},
      type:'POST',
      success:function(hulk)
      {
        var sd = $.trim(hulk);
        $("#amnt").val(sd);
        ttlamnt();
      }
    });
  }
});
</script>