<?php 
	require_once('../../auth.php'); 
	require_once('../../config.php');
?>
<?php
if(isset($_GET['id'])){
	$id=$_GET['id'];
	$query = mysqli_query($con,"select * from dolr_pymnt_entry where ordr_no='$id'");
	$fetch = mysqli_fetch_object($query);
	$orderid=$fetch->id;
}
if(isset($_GET['eid'])  &&  isset($_GET['ordrno'])  ){
	$eid=$_GET['eid'];
	$query = mysqli_query($con,"SELECT * FROM `dolr_expense_coltn` WHERE dolr_exp_id='$eid'");
	$fetch = mysqli_fetch_object($query);
} ?>

<script>
  $(function(){
    $('#datepicker1').datetimepicker({
      format:'YYYY-MM-DD',
    });
  });
</script>
<script type="text/javascript">
	var y =100;
	$(".add_field_button").click(function(e){ //on add input button click
	e.preventDefault();
	$("#dlrtbl > tbody:nth-last-child(2)").append('<tr id="append">'
		+'<td><select class="form-control"  id="positn'+y+'" data-id="'+y+'" name="positn[]" required><?php echo '<option value="">'."--Select Position--".'</option>'; if(isset($_GET['id'])){ $sqlqwerty=mysqli_query($con,"SELECT x.`id`,x.`postn` FROM `dolr_postn` x,`dolr_pymnt_entry_detls` y WHERE x.`id`=y.`postn` and y.`dlr_pymnt_entry_id`='$orderid'"); while($fetchpostn=mysqli_fetch_object($sqlqwerty)){ echo '<option value="'.$fetchpostn->id.'">'.$fetchpostn->postn.'</option>'; } } if(isset($_GET['eid'])  &&  isset($_GET['ordrno'])  ){ $eid=$_GET['eid'];  $ordrno=$_GET['ordrno'];  $sqlqwerty=mysqli_query($con,"SELECT x.`id`,x.`postn` FROM `dolr_postn` x,`dolr_pymnt_entry_detls` y WHERE x.`id`=y.`postn` and y.`dlr_pymnt_entry_id`='$ordrno'");  while($fetchpostn=mysqli_fetch_object($sqlqwerty)){ echo '<option value="'.$fetchpostn->id.'">'.$fetchpostn->postn.'</option>'; }   } ?> </select></td>'
		+'<td><input class="form-control" type="text" name="prsnnm[]" id="prsnnm'+y+'" readonly></td>'
		+'<td><div class="input-group"><span class="input-group-addon"><i class="fa fa-rupee"></i></span><input class="form-control  calalwd" type="text" name="amount[]"  autocomplete="off" id="amount'+y+'" data-id="'+y+'" value="" required></div></td>'
		+'<td><div class="input-group"  id="datepicker1'+y+'" data-id="'+y+'"><input type="text"  name="dte[]" id="dte" class="form-control" class="form-control" required><span class="input-group-addon"><i class="fa fa-calendar"></i></span></div></td>'
		+'<td align="center"><button class="btn btn-danger btn-xs" id="remove_field" style="margin-top:3px;"> X </button> </td></tr>');
		
		$(function(){
		    $("#datepicker1"+y).datetimepicker({
		      format:'YYYY-MM-DD',
		    });
		  });

		$("#amount"+y).keyup(function()
		{
		 ttlamnt();
		});

		$("#positn"+y).change(function()
		{ 
             var did = $(this).attr("data-id");
             var pstn = $("#positn"+did).val();

             var ordrid = $("#ordernoid").val();
             
            if( pstn != ''){
              $.ajax(
              {
                url:"postnordr.php",
                data:{position:pstn,ordernumber:ordrid},
                type:'POST',
                success:function(hulk)
                {
                  var sd = $.trim(hulk);
                  $("#prsnnm"+did).val(sd);
                }
              });
            }
          });
		y++;
	});

	$("#dlrtbl").on("click","#remove_field", function(e){ //user click on remove text
    e.preventDefault();
    $(this).closest('tr').remove();
    ttlamnt();
	});
</script>

 <input type="hidden" name="ordernumber" id="ordernumber" value="<?php if(isset($_GET['id'])){ echo $id; } ?>"  >

<input type="hidden" class="form-control" name="odrno" id="odrno"  value="<?php  echo $odrno;   ?>">
<input type="hidden" class="form-control" name="ordernoid" id="ordernoid"  value="<?php  if(isset($_GET['id']))	{  echo $orderid; } if(isset($_GET['eid']) && isset($_GET['ordrno']) ) { $odrno=$_GET['ordrno']; echo $odrno; }  ?>">
<input type="hidden" class="form-control" name="coltn" id="coltn"  value="<?php  echo $coltn;   ?>">

<table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
	<thead>
		<tr>
			<th>Position</th>
			<th>Person Name</th>
			<th>Amounts</th>
			<th>Date</th>
			<th> Actions </th>
		</tr>
	</thead><?php
	 ?>
	<tbody class="input_fields_wrap">
		<?php 	
		if(isset($_GET['id'])){?>
		<tr>
			<td>

				<select class="form-control" name="positn[]" id="positn" required>
					<?php	
					echo '<option value="">'."--Select Position--".'</option>';
					$sqlqwerty=mysqli_query($con,"SELECT x.`id`,x.`postn` FROM `dolr_postn` x,`dolr_pymnt_entry_detls` y WHERE x.`id`=y.`postn` and y.`dlr_pymnt_entry_id`='$orderid'");
					while($fetchpostn=mysqli_fetch_object($sqlqwerty)){
					echo '<option value="'.$fetchpostn->id.'">'.$fetchpostn->postn.'</option>';
					} ?>
            	</select>
            </td>
            <td>
            	<input class="form-control" type="text" name="prsnnm[]" id="prsnnm"  readonly>
            </td>
			<td>
				<div class="input-group">
					<span class="input-group-addon"><i class="fa fa-rupee"></i></span>
					<input class="form-control  calalwd" type="text" name="amount[]"  autocomplete="off" id="amount" required>
				</div>
			</td>

			<td><!-- new -->
				<div class="input-group"  id="datepicker1">
                  <input type="text"  name="dte[]" id="dte" class="form-control" class="form-control" required>
                  <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                </div>
			</td>
			<td align="center">
				<button class="btn btn-primary btn-xs add_field_button">+</button>
            </td>
        </tr>
<?php } ?>

<?php
if(isset($_GET['eid'])  &&  isset($_GET['ordrno'])  ){

$eid=$_GET['eid'];
$ordrno=$_GET['ordrno'];
$sqlquery=mysqli_query($con,"SELECT x.*,y.`postn` as posname FROM `dolr_expense_coltn_apnd` x,`dolr_postn` y WHERE x.`postn`=y.`id` and x.`dolr_exp_id`='$eid'");
$i=1;
$t=200;
$z=1;
while($data=mysqli_fetch_object($sqlquery)){
?>
		<tr id="append">
			<td>
				<select class="form-control" name="positn[]" id='<?php echo "positn$t"; ?>' required>
					<?php
					echo '<option value="'.$data->postn.'">'.$data->posname.'</option>';
					echo '<option value="">'."--Select Position--".'</option>';


					


					$sqlqwerty=mysqli_query($con,"SELECT x.`id`,x.`postn` FROM `dolr_postn` x,`dolr_pymnt_entry_detls` y WHERE x.`id`=y.`postn` and y.`dlr_pymnt_entry_id`='$ordrno' ");
					while($fetchpostn=mysqli_fetch_object($sqlqwerty)){
					echo '<option value="'.$fetchpostn->id.'">'.$fetchpostn->postn.'</option>';
					} ?>
            	</select>
            </td>
            <td>
            	<input class="form-control" type="text" name="prsnnm[]" id='<?php echo "prsnnm$t"; ?>' value=" <?php echo "$data->prsnnm"; ?>" readonly>
            </td>
			<td>
				<div class="input-group">
					<span class="input-group-addon"><i class="fa fa-rupee"></i></span>
					<input class="form-control  calalwd" type="text" name="amount[]"  autocomplete="off" id='<?php echo "amount$t"; ?>' value=" <?php echo "$data->amount"; ?>" required>
				</div>
			</td>

	<script type="text/javascript">
		$("#amount<?php echo  $t; ?>").keyup(function()
		{
			ttlamnt();
		});

		$("#positn<?php echo $t; ?>").change(function(){ 
      var pstn = $("#positn<?php echo $t; ?>").val();
      var ordrid = $("#ordernoid").val();
      //alert("bring data"+pstn);
       if( pstn != ''){
              $.ajax(
              {
                url:"postnordr.php",
                data:{position:pstn,ordernumber:ordrid},
                type:'POST',
                success:function(hulk)
                {
                  var sd = $.trim(hulk);
                  $("#prsnnm<?php echo $t; ?>").val(sd);
                }
              });
            }
      });
	</script>
			<td><!-- <div class="input-group">
					<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
					<input type="date" class="form-control"name="dte[]" id="dte" value="<?php // echo $data->date; ?>" required>
				</div> -->
				<div class="input-group"  id='datepicker1'>
                  <input type="text"  name="dte[]" id="dte" class="form-control" class="form-control" value="<?php echo $data->date; ?>" required>
                  <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                </div>
			</td>
			<td align="center">
				<?php if($z==1){ ?>
				<button class="btn btn-primary btn-xs add_field_button"> + </button>
				<?php }else{ ?>
				<button class="btn btn-danger btn-xs" id="remove_field" style="margin-top:3px;"> X </button>
				<?php } ?>
            </td>
        </tr>
<?php  
$t++;
$z++; } } 
 ?>		
	</tbody>
	<tfoot>
		<tr>
			<th colspan="2">Total</th>
			<td>
				<div class="input-group">
				<span class="input-group-addon"><i class="fa fa-rupee"></i></span>
				<input class="form-control" type="text" name="totlamnt" id="totlamnt" value="<?php if(isset($_GET['eid'])) { if($fetch->totlamnt!=''){ echo "$fetch->totlamnt"; } else{ echo "0";} }  ?>" readonly>
				</div>
			</td>
			<td>				
			</td>
			<td>				
			</td> 
		</tr>
	</tfoot>
</table>
<script>
/// calculate  % , ADL , Amount , Total , amount starts here
function ttlamnt(){
	//alert(" inside totalpercentage function");
  var getdata= 0;
  $(".calalwd").each(function()
  {
    getdata += +$(this).val();
    //alert(getdata);
  });
  $("#totlamnt").val(getdata);
  //alert(getdata);
}
$("#amount").keyup(function(){
	ttlamnt();
});


$("#positn").change(function(){
  var pstn = $("#positn").val();
  var ordrid = $("#ordernoid").val();
  if( pstn != ''){
    $.ajax(
    {
      url:"postnordr.php",
      data:{position:pstn,ordernumber:ordrid},
      type:'POST',
      success:function(hulk)
      {
        var sd = $.trim(hulk);
        $("#prsnnm").val(sd);
      }
    });
  }
});
</script>