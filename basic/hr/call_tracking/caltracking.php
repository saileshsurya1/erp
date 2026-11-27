<?php
require_once('../../auth.php');
 require_once('../../config.php');
 require_once('../../new_header.php');
?>
<title>Call Tracking Record Store : Suryam Group</title>
<?php
	$sesid = $_SESSION['ERP_SESS_ID'];
	$history="-1";
    $ip_address = $_SERVER['REMOTE_ADDR'];
	if(isset($_POST['cltrcsubmit'])){
		// echo '<pre>';print_r($_POST);exit;
	  $jd_no = $_POST['jd_no'];
	  $job_title =  mysqli_real_escape_string($con , $_POST['job_title']);
	  $ctname = mysqli_real_escape_string($con, $_POST['ctname']);

	  $contact = $_POST['contact'];

	  $email = mysqli_real_escape_string($con , $_POST['email']);

	  $experience = mysqli_real_escape_string($con , $_POST['experience']);

	  $location = mysqli_real_escape_string($con , $_POST['location']);

	  $ctc = mysqli_real_escape_string($con , $_POST['ctc']);

	  $remark = mysqli_real_escape_string($con , $_POST['remarks']);

	  $created_on = date('Y-m-d H:i:s');

	  $is_shortlisted = "Pending";

	  $is_mail_sent = "Pending";

	  $mstr_type = $_POST['mstr_type'];

	  ob_start();
	  system('ipconfig /all');
	  $mycomsys=ob_get_contents();
	  ob_clean();
	  $find_mac = "Physical";
	  $pmac = strpos($mycomsys, $find_mac);
	  $macaddress=substr($mycomsys,($pmac+36),17);

	  $insquery = "INSERT INTO hr_call_tracking (jd_no, job_title, name, contact, email, experience, location, ctc, remarks, status, created_on, is_shortlisted, is_mail_sent, inserted_by, mstr_type_dtl_id) VALUES ('$jd_no','$job_title','$ctname','$contact','$email','$experience','$location','$ctc','$remark','1','$created_on', '$is_shortlisted', '$is_mail_sent', '$sesid', '$mstr_type')";
	  $sql = mysqli_query($con , $insquery);
  	  $last_ins_id = mysqli_insert_id($con);

	  if($sql) {
	  	$hstry_insquery = "INSERT INTO hr_call_tracking_history (cl_trcking_id, raise_prsn, message, created_on, status, ip_address, device_id) VALUES ('$last_ins_id','$sesid','new record created','$created_on','1','$ip_address','$macaddress')";

	  	$hstry_sql = mysqli_query($con , $hstry_insquery) or die (mysqli_error($con));
	  	if($hstry_sql){
	  		echo '<script language="javascript" type="text/javascript">alert("Record Inserted Successfully...");window.location ="call_tracking_list.php";</script>';
	  	}
	  }
	}
?>
<script>
   $(function () {

    $('#datetimepicker1').datetimepicker({

      format:'YYYY-MM-DD',

    });

  });

</script>
	<div id="page-wrapper">
		<section class="top-sec">
			<div class="row">
	            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
	                <h4 class="alert-success p-3 fw-bolder text-center">
	                 	<?php if(isset($_GET['id'])) { echo "Update Details "; } else { echo "Call Tracking Format " ;} ?>
	                 	<span class="float-right list_icon mt-1">
		                  <a href="#" onClick="javascript:history.go(-1)"><i class="fa-duotone fa-square-left fa-xl"></i></a>
		                </span>
	                </h4>
	            </div>
            </div>
	        <div class="row">
	        	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		        	<div class="panel panel-default">
	               		<div class="panel-body p-1">
			        		<!-- <h5 class="border-bottom fw-bolder m-0">Call Tracking Details:</h5> -->
				            <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
				            	<fieldset>

			                        <button id="reload" style="display: none;" onClick='javascript:location.href="jobdes.php?id=<?php echo $_GET["id"]; ?>"' class="btn btn-info btn-xs">Refresh</button>
		                        	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-2">
				                        <div class="form-group" id="main_sc">
				                            <label for="record_type">Select Type</label>
				                            <select name="record_type" id="record_type" class="form-control select2" onchange="select_type()">
				                                <option value="">--Select Type--</option>
				                                <option value="new">New</option>
				                                <option value="old">Already Existed</option>
				                            </select>
				                        </div>
			                        </div>

		                        	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					            		<div class="form-group" id="show_jd_data" style="display: none;">
											<div class="form-row">

						                		<div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">

						                			<div class="form-group">

						                				<label for="jd_num">Select JD Number :</label>

						                				<select name="jd_no" id="jd_no" class="form-control select2">

						                                </select>

						                			</div>

						                		</div>

												<div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">

						                			<div class="form-group">

						                				<label for="job_title">Job Title :</label>

						                				<input type="text" name="job_title" id="job_title" class="form-control"  placeholder="Job Title" autocomplete="off" readonly="">

													</div>

						                		</div>

						                	</div>
					                    </div>

					            		<div class="form-group" id="show_new_data" style="display: none;">
						                	<div class="form-row">
						                		<div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">

						                			<div class="form-group">

						                				<label for="namee">Name :</label>

						                				<input type="text" name="ctname" id="ctname" class="form-control"  placeholder="Name" autocomplete="off">

						                			</div>
						                		</div>

						                		<div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">

						                			<div class="form-group">

						                				<label for="contact">Contact :</label>

						                				<input type="text" name="contact" id="contact" class="form-control"  placeholder="Contact" autocomplete="off" maxlength="10">

													</div>

						                		</div>

						                		<div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">

						                			<div class="form-group">

						                				<label for="email">Email :</label>

						                				<input type="email" name="email" id="email" class="form-control" placeholder="Email" autocomplete="off">

						                			</div>

						                		</div>

						                		<div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">

						                			<div class="form-group">

						                				<label for="experience">Experience :</label>

						                				<input type="text" name="experience" id="experience" class="form-control" placeholder="Experience" autocomplete="off">

						                			</div>

						                		</div>

						                		<div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">

						                			<div class="form-group">
						                				<label for="location">Location</label>
						                				<input type="text" name="location" id="location" class="form-control" placeholder="Enter location" autocomplete="off">
						                			</div>

						                		</div>

						                		<div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">

						                			<div class="form-group">

						                				<label for="ctc">Expected CTC :</label>

						                				<input type="text" name="ctc" id="ctc" class="form-control"  placeholder="CTC" autocomplete="off">

						                			</div>

						                		</div>

						                		<div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">

						                			<div class="form-group">

						                				<label for="remarks">Remarks :</label>

						                				<textarea name="remarks" id="remarks" class="form-control" placeholder="Remarks" autocomplete="off"></textarea>

						                			</div>

						                		</div>
						                		<div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
							                        <div class="form-group">
							                            <?php
							                              $src_type = mysqli_fetch_object(mysqli_query($con,"SELECT `id`,`mstr_type` FROM `master_type` WHERE `mstr_type`='RECRUITMENT SOURCES'"));
							                            ?>
							                            <label for="mstr_type"><?= $src_type->mstr_type ?> :</label>
							                            <select name="mstr_type" id="mstr_type" class="form-control select2">
							                              <option value="">--Select Source Type--</option>
							                                <?php
							                               		$mstr_type_data =mysqli_query ($con , "SELECT `id`,`parent_id`,`mstr_type_value`,`status` FROM  `master_type_dtls` WHERE `parent_id`='".$src_type->id."' AND `status`='1' ");
							                                    while ($res_mstr_data = mysqli_fetch_object($mstr_type_data))
							                                    {
							                                      echo '<option value="'. $res_mstr_data->id .'">'.$res_mstr_data->mstr_type_value.'</option> ';
							                                    }
							                                ?>
							                            </select>
							                        </div>
						                        </div>

											</div>

						                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-right">
												<input type="submit" name="cltrcsubmit" id ="cltrcsubmit" value="Submit" class="btn btn-success">
											</div>

										</div>
										<div id="display_candidate" style="display :none;">
			                                <div id="can_name"></div>
			                                <div id="can_data"></div>
										</div>
									</div>

				                </fieldset>
							</form>
						</div>
					</div>
				</div>
			</div>
		</section>
	</div><!--page wrapper-->
<?php require_once('../../new_footer.php'); ?>
<script type="text/javascript">
    function select_type() {
        var record_type = document.getElementById("record_type").value;
        if (record_type == 'old') {
            document.getElementById("show_new_data").style.display = 'none';
            document.getElementById("show_jd_data").style.display = 'block';
        } else if (record_type == 'new') {
            document.getElementById("show_jd_data").style.display = 'block';
            document.getElementById("show_new_data").style.display = 'block';
            document.getElementById("display_candidate").style.display = 'none';
        }
        selectJD();
    }
</script>

<script>
    $(document).ready(function() {
    	selectJD();
	    $("#jd_no").change(function() {
	    	$('#can_data').hide();

	        var record_type = $("#record_type").val();
	        if (record_type == 'new') {
            	$("#display_candidate").hide();
	        } else {
            	$("#display_candidate").show();
	        }

	        var jdno = $("#jd_no").val();
	        if(jdno != "") {
	          $.ajax({
	            url:"caltracking_bind_job_title.php",
	            data:{jd_no:jdno},
	            type:'POST',
	            success:function(response) {
		    console.log('response :- '+response);
	              	var resp = $.trim(response);
				  	var str = resp;
	            	var info = str.split(",");
					document.getElementById("job_title").value = info[0];
					document.getElementById("can_name").innerHTML = info[1];
					$('.select2').select2();
	            }
	          });
	        }
	    });
	});

    function selectJD(){
		$.ajax({
			url:"caltracking_bind_job_title.php",
			data:{jd_select:'jd_select'},
			type:'POST',
			success:function(response) {
				document.getElementById("jd_no").innerHTML = (response);
				document.getElementById("job_title").value = '';
            	document.getElementById("display_candidate").style.display = 'none';
            	$('.select2').select2();
			}
		});
	};

</script>

<script type="text/javascript">

	$(document).ready(function(){

		$("#ctc").keyup(function() {
		   var $this = $(this);
		   $this.val($this.val().replace(/[^\d.]/g, ''));
		});

		$("#cltrcsubmit").click(function(){

			var jd_no = $("#jd_no").val();

			//var job_title = $("#job_title").val();

			var ctname = $("#ctname").val();

			var contact = $("#contact").val();

			var email = $("#email").val();

			var experience = $("#experience").val();

			var location = $("#location").val();

			var ctc = $("#ctc").val();

			var remarks = $("#remarks").val();

			var mstr_type = $("#mstr_type").val();

			var no = /^[0-9]+\.?[0-9]*$/;


			if (jd_no == ''){

				$('#jd_no').css("border","2px solid #ec1313");

				alert("Select Jd Number");

				$('#jd_no').focus();

				return false;

			}

			else if (ctname == ''){

				$('#jd_no').css("border","1px solid #D3D3D3");

				$('#ctname').css("border","2px solid #ec1313");

				alert("Enter Your Name");

				$('#ctname').focus();

				return false;

			}

			else if(contact == ''){

				$('#jd_no, #ctname').css("border","1px solid #D3D3D3");

				$('#contact').css("border","2px solid #ec1313");

				alert("Enter Contact Number");

				$('#contact').focus();

				return false;

			}

			else if(isNaN(contact)){

				$('#jd_no, #ctname').css("border","1px solid #D3D3D3");

				$('#contact').css("border","2px solid #ec1313");

				alert("Enter Contact in Number Format");

				$('#contact').focus();

				return false;

			}

			else if(email == ''){

				$('#jd_no, #ctname, #contact').css("border","1px solid #D3D3D3");

				$('#email').css("border","2px solid #ec1313");

				alert("Enter email Address");

				$('#email').focus();

				return false;

			}

			else if(!email.match(/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/)){

				alert("Enter email Address in Proper Format");

				document.getElementById("email").focus();

				return false;

			}

			else if(experience == ''){

				$('#jd_no, #ctname, #contact, #email').css("border","1px solid #D3D3D3");

				$('#experience').css("border","2px solid #ec1313");

				alert("Enter Experience");

				$('#experience').focus();

				return false;

			}

			else if(location == ''){

				$('#jd_no, #ctname, #contact, #email, #experience').css("border","1px solid #D3D3D3");

				$('#location').css("border","2px solid #ec1313");

				alert("Enter Location");

				$('#location').focus();

				return false;

			}

			else if(ctc == ''){

				$('#jd_no, #ctname, #contact, #email, #experience, #location').css("border","1px solid #D3D3D3");

				$('#ctc').css("border","2px solid #ec1313");

				alert("Enter CTC");

				$('#ctc').focus();

				return false;

			}

			else if(remarks == ''){

				$('#jd_no, #ctname, #contact, #email, #experience, #location, #ctc').css("border","1px solid #D3D3D3");

				$('#remarks').css("border","2px solid #ec1313");

				alert("Enter Remarks");

				$('#remarks').focus();

				return false;

			}
			else if(mstr_type == ''){

				$('#jd_no, #ctname, #contact, #email, #experience, #location, #ctc, #mstr_type').css("border","1px solid #D3D3D3");

				$('#mstr_type').css("border","2px solid #ec1313");

				alert("Enter master type details");

				$('#mstr_type').focus();

				return false;

			}

			else {

				return true;

			}

		});

	});

</script>
<script type="text/javascript">
  function getCandDetail(cand_id){
    $.ajax({
		url:"caltracking_bind_job_title.php",
		data:{cand_data:'cand_data',cand_id:cand_id},
		type:'POST',
		success:function(response) {
		    console.log('response :- '+response);
			$('#can_data').show();
			document.getElementById("can_data").innerHTML = (response);
			$('.select2').select2();
		}
	});
  }
</script>

















