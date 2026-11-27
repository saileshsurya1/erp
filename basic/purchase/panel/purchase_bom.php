<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
if(isset($_POST['bomsbmt'])){

  $sbm = $_GET['sbm'];
  $bm_id = $_GET['bm_id'];
	$unique_id = $_POST['unq_id'];
	//$bom_dte = date('Y-m-d');

	$coun = count($_POST['bom_matid']);

		for($i=0; $i< $coun; $i++){

      $bom_tat = $_POST['bom_tat'][$i];
      $bom_kit = $_POST['bom_kit'][$i];
      $bom_item_no = $_POST['bom_item_no'][$i];
      $bom_part_no = $_POST['bom_part_no'][$i];
      $bom_matid = $_POST['bom_matid'][$i];
			$bom_supl = $_POST['bom_supl'][$i];
			$bom_bsc_amt = $_POST['bom_bsc_amt'][$i];
			$bom_ttl_bsc_amt = $_POST['bom_ttl_bsc_amt'][$i];
			$bom_gst = $_POST['bom_gst'][$i];
			$bom_gst_vlu = $_POST['bom_gst_vlu'][$i];
      $bom_ttl_amnt = $_POST['bom_ttl_amnt'][$i];

		  $qry = mysqli_query($con,"UPDATE `prj_material_info` SET `bom_tat` = '$bom_tat', `bom_kit` = '$bom_kit', `bom_item_no` = '$bom_item_no', `bom_part_no` = '$bom_part_no', `supplier`='$bom_supl',`per_pc`='$bom_bsc_amt',`total_pc`='$bom_ttl_bsc_amt',`gst_percent`='$bom_gst',`gst_value`='$bom_gst_vlu',`total_amount`='$bom_ttl_amnt',`update_status`='1' WHERE material_name = $bom_matid AND unique_id = $unique_id AND sub_work = $sbm ");

		}

?>
    <script>
      alert("BOM Updated Successfully.");
      window.close();
      window.opener.location.reload();
    </script>

<?php } ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>BOM Entry : Suryam Group</title>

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

       
		 <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="images/favicon.png" />
		
<!-- DATETIMEPICKER CDNs -->
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <!-- <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script> -->
       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
     
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->
		      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
          <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
          <link rel="shortcut icon" href="images/favicon.png" />

          <script>
    $(document).keypress(function(event){
      if (event.which == '13') {
          event.preventDefault();
      }
  });
</script>

   </head>
    <body>

        <div id="wrapper">


            <div id="page-wrapper" style="margin-left: 0;">
				<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">Bom Entry : </h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				
				
				

				<?php 
					if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>";echo "<br>"; }
				?>
			<form name="form" method="post" class="forms-sample">
				<fieldset> 
					<legend><h5><b>BOM Details:</b></h5></legend>
<?php

  $id = $_GET['bm_id'];
  $bmid = $_GET['sbm'];
  $bm_qry = mysqli_query($con,"SELECT z.`pname`, a.`spname`,x.`unique_id` FROM `prj_bill_material` x, `prj_order` y, `prj_project` z, `prj_subproject` a  WHERE x.`id`= $id AND x.`project_name` = y.`id` AND y.`project_name` = z.`id` AND x.`sub_id` = a.`id` ");

  $bm_ftch = mysqli_fetch_object($bm_qry);

?>
<div class="col-lg-12">
  <div class="col-lg-3">
    <b>Project Name: </b><?php echo $bm_ftch->pname; ?>
    <input type="hidden" name="unq_id" id="unq_id" value="<?php echo $bm_ftch->unique_id; ?>">
  </div>
  <div class="col-lg-3">
    <b>Sub-Project Name: </b><?php echo $bm_ftch->spname; ?>
  </div>
  <div class="col-lg-3">
    <b>BMS Supply: </b>
    <?php 
      $qr1 = mysqli_query($con,"SELECT sub_bms FROM prj_sub_bms WHERE id = $bmid ");
      $ft1 = mysqli_fetch_object($qr1);
      echo $ft1->sub_bms; 
    ?>
  </div>
</div>
					<div class="col-lg-12" style="margin-top: 30px;"> <b>Material Details:</b>

						<table class="table table-bordered table-hover">
              <thead>
                <tr style="text-align: center;">
                  <th>Sl. No.</th>
                  <th>TAT</th>
                  <th>KIT Type</th>
                  <th>Item No</th>
                  <th>Part No</th>
							    <th>Materials</th>
							    <th>UOM</th>
                  <th>Specs</th>
                  <th style="width: 250px;">Supplier</th>
							    <th>Qty</th>
							    <th>Basic Amount</th>
							    <th>Total Basic Amount</th>
                  <th>GST%</th>
                  <th>GST Value</th>
                  <th>Total Amount</th>
                  <th>LPP</th>
                </tr>
              </thead>

  <?php

    $ftqry = mysqli_query($con,"SELECT y.*,a.`material_name`,a.`uom`,a.`id` as mtide FROM `prj_bill_material` x,`prj_material_info` y,`prj_material` a WHERE x.`id` = $id AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = $bmid AND y.`material_name` = a.`id`  ");
    $i = 1;
    while ($fetch= mysqli_fetch_object($ftqry)) {
      $upd_st = $fetch->update_status;

  ?>
                            
        <tbody>
          <tr>
            <td><?php echo $i; ?></td>
            <td><input type="text" name="bom_tat[]" id="bom_tat" class="form-control" value="<?php if(isset($fetch->bom_tat)){ echo $fetch->bom_tat;}else{echo "";} ?>" <?php if($upd_st == '1'){echo "readonly";} ?>></td>
            <td><input type="text" name="bom_kit[]" id="bom_kit" class="form-control" value="<?php if(isset($fetch->bom_kit)){ echo $fetch->bom_kit;}else{echo "";} ?>" <?php if($upd_st == '1'){echo "readonly";} ?>></td>
            <td><input type="text" name="bom_item_no[]" id="bom_item_no" class="form-control" value="<?php if(isset($fetch->bom_item_no)){ echo $fetch->bom_item_no;}else{echo "";} ?>" <?php if($upd_st == '1'){echo "readonly";} ?>></td>
            <td><input type="text" name="bom_part_no[]" id="bom_part_no" class="form-control" value="<?php if(isset($fetch->bom_part_no)){ echo $fetch->bom_part_no;}else{echo "";} ?>" <?php if($upd_st == '1'){echo "readonly";} ?>></td>
            <td><input type="hidden" name="bom_matid[]" id="bom_matid" value="<?php echo $fetch->mtide; ?>"><?php echo $fetch->material_name; ?></td>
            <td><?php echo $fetch->uom; ?></td>
            <td><?php echo $fetch->tech_spec; ?></td>
            <td>
              <select name="bom_supl[]" id="bom_supl<?php echo $i; ?>" class="form-control" <?php if($upd_st == '1'){echo "readonly";} ?>>
                <?php 
                //if($upd_st == '1'){
                  $ftqry1 = mysqli_query($con,"SELECT * FROM `prj_supplier` WHERE `id` = $fetch->supplier ");
                  //echo "SELECT * FROM `prj_supplier` WHERE `id` = $fetch->supplier";
                  $fetch1= mysqli_fetch_object($ftqry1);
                  echo "<option value='" . $fetch1->id ."'>" . $fetch1->supplier_name."</option>";
                //} 
                ?>
                <?php
                  //if($upd_st == '0'){
                    $sels = "SELECT * from `prj_supplier` WHERE status= '1' ORDER BY `supplier_name` ASC";
                    $ress = mysqli_query($con,$sels);
                  //}
                ?>
                <option value="">Select Supplier Name</option>
                <?php
                  //if($upd_st == '0'){ 
                  while($rows = mysqli_fetch_object($ress)) { 
                    echo "<option value='" . $rows->id ."'>" . $rows->supplier_name."</option>";
                } 
                //}
                ?>
              </select>
            </td>
            <td>
              <?php
                $value=$fetch->qty;
$bad_symbols = array(",", ".");
$value = str_replace($bad_symbols, "", $value);


//echo $value; 
              ?>
              <input type="text" name="bom_qty[]" id="bom_qty" value="<?php echo $value; ?>" autocomplete="off" class="form-control" readonly>
            </td>
            <td><input type="text" name="bom_bsc_amt[]" id="bom_bsc_amt" class="form-control" onkeyup="getValues();" value="<?php if(isset($fetch->per_pc)){ echo $fetch->per_pc;}else{echo "";} ?>" <?php if($upd_st == '1'){echo "readonly";} ?>required></td>
            <td><input type="text" name="bom_ttl_bsc_amt[]" id="bom_ttl_bsc_amt" class="form-control" readonly value="<?php if(isset($fetch->total_pc)){ echo $fetch->total_pc;}else{echo "";} ?>" <?php if($upd_st == '1'){echo "readonly";} ?>></td>
            <td>
              <select name="bom_gst[]" id="bom_gst" class="form-control" onchange="getValues();" <?php if($upd_st == '1'){echo "readonly";} ?>required>

                <?php
                  if(isset($fetch->gst_percent)){
                    echo "<option value='" . $fetch->gst_percent ."'>" . $fetch->gst_percent."</option>"; 
                }?>
                <?php
                  //if($upd_st == '0'){ 
                    ?>
                <option value="">Select GST%</option>
                <option value="5">5%</option>
                <option value="12">12%</option>
                <option value="18">18%</option>
                <option value="28">28%</option>
              <?php //} ?>
              </select>
            </td>
            <td>
              <input type="text" name="bom_gst_vlu[]" id="bom_gst_vlu" class="form-control" readonly value="<?php if(isset($fetch->gst_value)){ echo $fetch->gst_value;}else{echo "";} ?>" <?php if($upd_st == '1'){echo "readonly";} ?>>
            </td>
            <td>
              <input type="text" name="bom_ttl_amnt[]" id="bom_ttl_amnt" class="form-control" readonly value="<?php if(isset($fetch->total_amount)){ echo $fetch->total_amount;}else{echo "";} ?>" <?php if($upd_st == '1'){echo "readonly";} ?>>
            </td>
            <td>
              <div class="accordion">
                <a data-toggle="collapse" data-parent="#accordion" href="#collapse6-<?php echo $i;?>" style="text-decoration: none;">
                  <?php
                    $mtrl_fetch = mysqli_query($con,"SELECT MAX(L.created_on) as yy FROM (SELECT z.created_on FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetch->mtide' UNION SELECT s.created_on FROM pur_rate_request s,pur_rate_request_materials t WHERE s.unique_id=t.unique_id AND s.no_of_stgs=s.current_no_of_stages and s.status='1' and t.material_id='$fetch->mtide' ) as L  ORDER BY L.created_on DESC "); 
                      //echo "SELECT MAX(L.created_on) as yy FROM (SELECT z.created_on FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetch->mtide' UNION SELECT s.created_on FROM pur_rate_request s,pur_rate_request_materials t WHERE s.unique_id=t.unique_id AND s.no_of_stgs=s.current_no_of_stages and s.status='1' and t.material_id='$fetch->mtide' ) as L  ORDER BY L.created_on DESC";
                    if($rw = mysqli_num_rows($mtrl_fetch) > 0){

                      $fetchp2=mysqli_fetch_object($mtrl_fetch);
                         // echo $fetchp2->yy; 


                      $rate_ft = mysqli_query($con,"SELECT a.id,a.matid,a.rate,z.created_on,z.supl_name,z.prj_id FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.created_on='$fetchp2->yy' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetch->mtide' UNION SELECT t.id,t.material_id,t.rate,s.created_on,s.supplier,s.prj_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.unique_id=t.unique_id and s.created_on='$fetchp2->yy' and s.no_of_stgs=s.current_no_of_stages and t.material_id='$fetch->mtide'");

                      //echo "SELECT a.id,a.matid,a.rate,z.created_on,z.supl_name,z.prj_id FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.created_on='$fetchp2->yy' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetch->mtide' UNION SELECT t.id,t.material_id,t.rate,s.created_on,s.supplier,s.prj_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.unique_id=t.unique_id and s.created_on='$fetchp2->yy' and s.no_of_stgs=s.current_no_of_stages and t.material_id='$fetch->mtide'";
                         
                      $rt=mysqli_fetch_object($rate_ft);
                      if(isset($rt->rate)){
                        echo "<b style='color:orange;font-weight:bold;font-size:15px;'>" .$rt->rate. "</b>";
                      }else{
                        echo "Click Here to check LPP";
                      }

                    } 
                  ?>
                </a>
              </div>
            </td>
          </tr>

          <tr class="inner_content">
            <td colspan='16'>
              <div id="collapse6-<?php echo $i;?>" class="panel-collapse collapse"><br>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="project_name">Project Name</label>
                    <select name="project_name" id="project_name<?php echo $i;?>" class="form-control">
                      <?php
                        if(isset($rt->prj_id)){ 
                          $qrt = mysqli_query($con,"SELECT * FROM prj_project WHERE id = '$rt->prj_id' ");
                          $rtw = mysqli_fetch_object($qrt);
                            echo "<option value='$rtw->id'>$rtw->pname</option>";
                          
                        }
                      ?>
                      <option value="">Select Project</option>
                      <?php
                        $slprj = mysqli_query($con,"SELECT * FROM prj_project WHERE status = '1' ");
                        while($ftprj = mysqli_fetch_object($slprj)){
                          echo "<option value='" . $ftprj->id ."'>" . $ftprj->pname."</option>"; 
                        }
                      ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="lpp_vlu">LPP</label>
                    <input type="text" name="lpp_vlu" id="lpp_vlu<?php echo $i; ?>" class="form-control" placeholder="LPP Value" value="<?php if(isset($rt->rate)){ echo $rt->rate;}else{echo "" ;} ?>" readonly>
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="lpp_date">LPP Date</label>
                    <input type="text" name="lpp_date" id="lpp_date<?php echo $i; ?>" class="form-control" placeholder="LPP Date" value="<?php if(isset($rt->created_on)){ echo $rt->created_on;}else{echo "" ;} ?>" readonly>
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="lpp_date">Supplier</label>
                    <input type="text" name="lpp_suplr" id="lpp_suplr<?php echo $i; ?>" class="form-control" placeholder="Supplier" value="<?php if(isset($rt->supl_name)){ echo $rt->supl_name;}else{echo "" ;} ?>" readonly>
                    <input type="hidden" name="lpp_mat" id="lpp_mat<?php echo $i; ?>" class="form-control" placeholder="Supplier" value="<?php echo $fetch->mtide; ?>">
                  </div>
                </div>
              </div>
            </td>
          </tr>

          

<script>
  $(document).ready(function() {
    var m = '<?php echo $i; ?>';
    $("#project_name"+m).change(function() { 
      var pj = $(this).val();
      var mat = $("#lpp_mat"+m).val();
      if(pj != "") {
        $.ajax({
          url:"get_lpp_dtls.php",
          data:{prj_id:pj,mtr_id:mat},
          type:'POST',

          success:function(response) {

            var resp = $.trim(response);

            var str = resp;
            var bms_id = str.split("*");
            //alert(str);

            document.getElementById("lpp_vlu"+m).value = bms_id[0];
            document.getElementById("lpp_date"+m).value = bms_id[1];
            document.getElementById("lpp_suplr"+m).value = bms_id[2];

          }
        });
      } 
    });
  });
</script>

          <script>
            $(document).ready(function () { 
              var idc = '<?php echo $i; ?>';
              $('#bom_supl'+idc).selectize({
                sortField: 'text'
              });
            });
          </script>

          <script>
            function getValues() {
              var qty = 0;
              var rate = 0;
              var gst_percent=0;
              var obj = document.querySelectorAll('input,select');
              
              for(var i=0; i<obj.length; i++) {
                if(obj[i].name == "bom_qty[]"){ 
                  var qty = obj[i].value;
                }

                if(obj[i].name == "bom_bsc_amt[]"){
                  var rate = obj[i].value;
                }

                if(obj[i].name == "bom_gst[]"){
                  var gst_percent= obj[i].value;
                }

                if(obj[i].name == "bom_ttl_bsc_amt[]") {
                  if(qty > 0 && rate > 0){
                    obj[i].value = (qty*rate).toFixed(2);
                  }
                  else{
                    obj[i].value = 0;
                  }
                }

                if(obj[i].name == "bom_gst_vlu[]") {
                  if(qty > 0 && rate > 0){
                    obj[i].value = ((qty*rate*gst_percent)/100).toFixed(2);
                  }
                  else{
                    obj[i].value = 0;
                  }
                }

                if(obj[i].name == "bom_ttl_amnt[]") {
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

        </tbody>

      <?php $i++; } ?>                 
                    
      </table>

		</div>
					  
	</fieldset>

		<div class="col-lg-12" id="sbmfrm">
		   <input type="submit" name= "bomsbmt" id="bomsbmt" value="UPDATE" class="btn btn-success mr-2" style="float:right;">
		</div>                              
</form>
				<p style="padding-top:20px;">&nbsp;</p>
							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
       
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

		


    </body>
</html>
