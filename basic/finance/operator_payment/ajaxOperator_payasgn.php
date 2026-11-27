<?php require_once('../../config.php'); ?>

<?php require_once('../../auth.php'); ?>



<?php

include "clsOperatorPayment.php";

$objOptrPayment = new clsOperatorPayment($con);

?>



<style type="text/css">

	.optrtxtfld{

		border:none;

		background-color:#eee;

		pointer-events: none;

	}



	.table-responsive::-webkit-scrollbar {

  		background: #CCC;

		border-radius:10px;

		height:8px;

	}

	.table-responsive::-webkit-scrollbar-track {

	  background: #efefefe6;

	}

	.table-responsive::-webkit-scrollbar-thumb {

	  background: #c5bfbf;

	}

	.table-responsive::-webkit-scrollbar-thumb:hover {

	  background: #555;

	}

</style>



<?php

if(isset($_GET['bimpid']) && $_GET['bimpid']!="")

{

	$bnkimprt_id = $_GET['bimpid'];

?>

	<div class="row" style="margin-top: 10px;">

		<center><h5 style="text-decoration: underline; font-weight: bold; color: #37909e;">Operator Payment Details</h5></center>

		

		<div class="col-lg-12">

			<div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">

				<div class="form-group">

					<label for="prjnm">Project Name</label>

					<select class="form-control" name="prjnm" id="prjnm">

						<option value="">--Select Project--</option>

						<?php

						$sql = "SELECT * FROM `prj_project` WHERE status='1' ORDER BY pname";

						$gtpnm = mysqli_query($con, $sql);

						while($fthpnm = mysqli_fetch_object($gtpnm)){
							echo "<option value='$fthpnm->id'> $fthpnm->pname </option>";
						}

						# Update Case

						if(isset($_GET['id']) && $_GET['id']!="N"){

							$gtpnm = mysqli_query($con, "SELECT * FROM `prj_project` WHERE id='$projectid'");

							$fthpnm = mysqli_fetch_object($gtpnm);

							echo "<option value='$fthpnm->id' selected> $fthpnm->pname </option>";
						}
						?>
					</select>

				</div>

			</div>


			<div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">

				<div class="form-group">

					<label for="sub project name">Sub Project</label>

					<select class="form-control" name="subprjnm" id="subprjnm">

						<?php

						# Update Case

						if(isset($_GET['id']) && $_GET['id']!="N"){

							$gtpnm1 = mysqli_query($con, "SELECT * FROM `prj_subproject` WHERE pid='$projectid' AND id='$subprojectid'");

							$fthpnm1 = mysqli_fetch_object($gtpnm1);

							echo "<option value='$fthpnm1->id' selected> $fthpnm1->spname </option>";

						}?>

						<option value="">--Select Subproject--</option>

					</select>

				</div>

			</div>



			<div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">

				<div class="form-group">

					<label for="statename">State</label>

					<select class="form-control" name="selstate" id="selstate">

						<option value="">--Select State--</option>

					</select>

				</div>

			</div>



			<div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">

				<div class="form-group">

					<label for="dist">District</label>

					<select class="form-control" name="seldistrict" id="seldistrict">

						<option value="">--Select District--</option>

					</select>

				</div>

			</div>

		</div>



		<div class="col-lg-12">

			<div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">

				<div class="form-group">

					<label for="block">Block</label>

					<select class="form-control" name="selblock" id="selblock">

						<option value="">--Select Block--</option>

					</select>

				</div>

			</div>



			<div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">

				<div class="form-group">

					<label for="gp">GP</label>

					<select class="form-control" name="selgp" id="selgp">

						<option value="">--Select GP--</option>

					</select>

				</div>

			</div>



			<input type="hidden" id="edtid" value="<?php //if(isset($_GET['id']) && $_GET['id']!="N"){echo $rowid;}?>" readonly />

		</div>



		<div class="col-lg-12" id="optr_tbl_data">

			<div class="table-responsive well well-sm">

				<table class="table table-bordered table-condensed">

					<thead>

						<tr class="bg-primary">

							<th class="text-center">Sl</th>

							<th class="text-center"> Select</th>

							<th class="text-center">Operator Name</th>

							<th class="text-center">Contact No</th>

							<th class="text-center">A/C Holder Name</th>


							<th class="text-center">Relationship</th>

							<th class="text-center">Bank Name</th> 

							<th class="text-center">A/C No</th>

							<th class="text-center">IFSC Code</th>

							<th class="text-center">Dist</th>


							<th class="text-center">Block</th>

							<th class="text-center">GP</th>

							<th class="text-center">Village</th>

							<th class="text-center">No of Months Covered</th>

							<th class="text-center">No of Months Paid</th>


							<th class="text-center">No of Months Pending</th>

							<th class="text-center">Total Amount Paid</th>

							<th class="text-center">Total Requested Month</th>

							<th class="text-center">Operator Rate</th>

							<th class="text-center">Initial Requested Amount</th>


							<th class="text-center">No of Month to be Pay</th>

							<th class="text-center">Amount to be Pay</th>

						</tr>
					</thead>

					<tbody id="tbodydata"></tbody>

				</table>

			</div>

		</div>

	</div>

<?php	

}?>



<script>

    $(document).ready(function(){

		$("#optr_tbl_data").hide();

	  	//Fetching Sub project name according to Project Name

      	$("#prjnm").change(function(){

			$('#tbodydata').empty();

			$("#optr_tbl_data").hide();


			$('#selstate,#seldistrict,#selblock,#selgp').empty();

			$('#selstate').append('<option value=""> --Select State-- </option>');

			$('#seldistrict').append('<option value=""> --Select District-- </option>');

			$('#selblock').append('<option value=""> --Select Block-- </option>');

			$('#selgp').append('<option value=""> --Select GP-- </option>');


			if($("#prjnm").val()!=""){

				$.ajax({

					url:"operator_payment/ajaxprojdetails.php",

					type:'GET',

					data:{proj_id:$('#prjnm').val()},

					success:function(response){

						var resp = $.trim(response);

						$("#subprjnm").html(resp);

					}

				});

			}

      	});



		//Fetching State, District, Block, GP according to Project and Sub-Project Name

		$("#subprjnm").change(function(){

			if($("#prjnm").val()!="" && $("#subprjnm").val()!=""){

				var prjid = $("#prjnm").val();

				var subprjid = $("#subprjnm").val();

				createPayForm(prjid,subprjid);

			}

      	});



		//Fetching Operators details when State changed

		/*$("#selstate").change(function(){

			$('#tbodydata').empty();



			$('#seldistrict,#selblock,#selgp').prop('selectedIndex',0);

			//$('#selblock').prop('selectedIndex',0);

			//$('#selgp').prop('selectedIndex',0);



			var pj = $('#prjnm').val();

			var spj = $('#subprjnm').val();

			var state = $('#selstate').val();

			var str = pj +'#'+ spj +'#'+ 'S'+ state;

			fetchOptrData(str);

      	});*/



      	//Fetching Operators details when State changed

	    $("#selstate").change(function(){

	        $('#tbodydata').empty();



	        $('#seldistrict,#selblock,#selgp').prop('selectedIndex',0);

	        //$('#selblock').prop('selectedIndex',0);

	        //$('#selgp').prop('selectedIndex',0);



	        var pj = $('#prjnm').val();

	        var spj = $('#subprjnm').val();

	        var state = $('#selstate').val();

	        var str = pj +'#'+ spj +'#'+ 'S'+ state;

	        fetchOptrData(str);

	        getDistrict();

	    });



      	//Fetching Operators details when District changed

      	$("#seldistrict").change(function(){

			$('#tbodydata').empty();



			$('#selstate,#selblock,#selgp').prop('selectedIndex',0);



			var pj = $('#prjnm').val();

			var spj = $('#subprjnm').val();

			var dist = $('#seldistrict').val();

			var str = pj +'#'+ spj +'#'+ 'D'+ dist;

			fetchOptrData(str);

			getBlock();

      	});



      	//Fetching Operators details when Block changed

      	$("#selblock").change(function(){

			$('#tbodydata').empty();



			$('#selstate,#seldistrict,#selgp').prop('selectedIndex',0);



			var pj = $('#prjnm').val();

			var spj = $('#subprjnm').val();

			var block = $('#selblock').val();

			var str = pj +'#'+ spj +'#'+ 'B'+ block;

			fetchOptrData(str);

			getPanchayat();

      	});



      	//Fetching Operators details when GP changed

      	$("#selgp").change(function(){

			$('#tbodydata').empty();



			$('#selstate,#seldistrict,#selblock').prop('selectedIndex',0);



			var pj = $('#prjnm').val();

			var spj = $('#subprjnm').val();

			var gp = $('#selgp').val();

			var str = pj +'#'+ spj +'#'+ 'G'+ gp;

			fetchOptrData(str);

      	});



		// Function to Set All State, District, Block and GP Name according to Project and Subproject ID

		/*function createPayForm(prjid,subprjid)

		{

			$.ajax({

				url:"operator_payment/ajax_optr_payment.php",

				type:'GET',

				data:{proj_id:prjid, subproj_id:subprjid},

				success:function(response)

				{

					var obj = JSON.parse(response);

					//console.log(obj);

					if(obj[0].result !=0){

						for(var i=0; i<obj.length; i++){

							$('#selstate').append('<option value="'+obj[i].stateid+'">' +obj[i].statename+ '</option>');

							$('#seldistrict').append('<option value="'+obj[i].distid+'">' +obj[i].distname+ '</option>');

							$('#selblock').append('<option value="'+obj[i].blockid+'">' +obj[i].blockname+ '</option>');

							$('#selgp').append('<option value="'+obj[i].gpid+'">' +obj[i].gpname+ '</option>');

						}



						//Fetch all operators according to Project and Subproject ID

						var pj = $('#prjnm').val();

						var spj = $('#subprjnm').val();

						var str = pj +'#'+ spj;

						fetchOptrData(str);

					}

					else{

						alert('Data not available');

						$("#optr_tbl_data").hide();

						$('#tbodydata').empty();

					}

				}

			});

		}*/



		// Function to Set All State, District, Block and GP Name according to Project and Subproject ID

	    function createPayForm(prjid,subprjid)
	    {

	      $.ajax({

	        url:"operator_payment/ajax_optr_payment.php",

	        type:'GET',

	        data:{proj_id:prjid, subproj_id:subprjid},

	        success:function(response)
	        {

	          //Fetch all operators according to Project and Subproject ID

	          var pj = $('#prjnm').val();

	          var spj = $('#subprjnm').val();

	          var str = pj +'#'+ spj;


	          // Function to Create Operator Payment Table Structure

	          fetchOptrData(str);

	          $('#selstate').html(response);

	        }

	      });

	    }



		// Function to fetch All Operators According to Project & Subproject Name in Table view for Payment

		function fetchOptrData(str)

		{

			$.ajax({

				type:"GET",

				url:"operator_payment/ajaxOperators_pay.php",

				data:{data:str},

				success:function(response){

					//if(response!=null){

						$("#optr_tbl_data").show();

						$('#tbodydata').append(response);

					//}

				}

			});

		}



		// For fetching District Name According to State Name

	    function getDistrict(){

	    	var pj = $('#prjnm').val();

	      	var spj = $('#subprjnm').val();

	      	var stateid = $('#selstate').val();



	      	var keystr = pj +'#'+ spj +'#'+ stateid;



	      	$.ajax({

		        type:"GET",

		        url:"operator_payment/ajax_optr_payment.php",

		        data:{distsrch:keystr},

		        success:function(response){

		        	$('#seldistrict').html(response);

		        }

	      	});

	    }



	    // For fetching Block Name According to State and District Name

	    function getBlock(){

	      var pj = $('#prjnm').val();

	      var spj = $('#subprjnm').val();

	      var stateid = $('#selstate').val();

	      var distid = $('#seldistrict').val();



	      var keystr = pj +'#'+ spj +'#'+ stateid +'#'+ distid;



	      $.ajax({

	        type:"GET",

	        url:"operator_payment/ajax_optr_payment.php",

	        data:{blksrch:keystr},

	        success:function(response){

	          $('#selblock').html(response);

	        }

	      });

	    }



	    // For fetching Panchayat Name According to State, District And Block Name

	    function getPanchayat(){

	      var pj = $('#prjnm').val();

	      var spj = $('#subprjnm').val();

	      var stateid = $('#selstate').val();

	      var distid = $('#seldistrict').val();

	      var blockid = $('#selblock').val();



	      var keystr = pj +'#'+ spj +'#'+ stateid +'#'+ distid +'#'+ blockid;



	      $.ajax({

	        type:"GET",

	        url:"operator_payment/ajax_optr_payment.php",

	        data:{gpsrch:keystr},

	        success:function(response){

	          $('#selgp').html(response);

	        }

	      });

	    }

	});

</script>

