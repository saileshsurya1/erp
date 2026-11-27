<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');  // Workflow Notification 
include_once('../../approvalmatrixfunction.php'); /// dynamic approval
require_once('../../new_header.php'); //-  for header
?>

<?php 
	if(isset($_POST['upcmplntsbmt'])) // Update query
	{
		$id = $_GET['id'];
		$complaintby_id = $_POST['complaintby_id'];
		$complaint = mysqli_real_escape_string($con,$_POST['complaint']);
		$clsdur = $_POST['clsdur'];

		$up="UPDATE `main_complaints` SET `complaint`='$complaint', `clsdur`='$clsdur' WHERE `id`=".$id;

		$upsql = mysqli_query($con , $up);

		if($upsql)
		{
			// First Flush Table `main_complaints_assigned_to` Then Insert.
		    $delete_qry = mysqli_query($con , "DELETE from `main_complaints_assigned_to` WHERE `ticket_number`='$_POST[tktno]'"); 
			
			$num_results = count($_POST['cmplnto']);
			
			for($i = 0; $i < $num_results;  $i++)
			{
			    $tktno = $_POST['tktno'];
				$cmplnto = $_POST['cmplnto'][$i];
				$created_on = date('Y-m-d H:i:s');
			   	
				$insQry = mysqli_query($con, "INSERT INTO `main_complaints_assigned_to` (`ticket_number`, `cmplnt_assignedto`, `created_on`, `status`) VALUES ('$tktno','$cmplnto','$created_on','1')");
			}	  
	  
			$sqlqry = mysqli_query($con, "INSERT INTO `main_complaints_assigned_to` (`ticket_number`, `cmplnt_assignedto`, `created_on`, `status`) VALUES ('$_POST[tktno]','$complaintby_id','$created_on','1')");
		}

            	if ($upsql && $insQry) {
                echo "<script>
                        alert('Complaint Registration Updated Successfully.');
                        window.location.href = 'givencomplaints.php';
                      </script>";
                exit(); // Stop further script execution
            } else { 
                echo "<script>
                        alert(\"Complaint details can't be updated.\");
                      </script>";
            }
	}
?>
<?php
	if(isset($_GET['id'])) // Fetch query w.r.t `id`
	{
		$id = $_GET['id'];
		$fetch = mysqli_query($con,"SELECT complaintby_id,clsdur,ticket_number,complaint FROM `main_complaints` where `id`=".$id);
		$row = mysqli_fetch_object($fetch);
	}
?>
	<title>Update Complaint : Suryam Group</title>

	<script>
		 $(document).ready(function () {
			$("#clsdur").on("input", function () {
				var clsdur = $(this).val();

				// If it's not a positive whole number (i.e., negative, decimal, or invalid input)
				if (clsdur !== '' && !/^[1-9]\d*$/.test(clsdur)) {
				alert('Provide the duration in a positive number format (no decimals or negatives)');
				$(this).val(''); // Optionally clear the field
				$(this).focus();
				}
			});
			});
		// Form Validation
		$(document).ready(function() {

			$("#upcmplntsbmt").click(function() {

				var complaint = $("#complaint").val();
				var clsdur = $("#clsdur").val();
				var cmplnt_assignedto = $("cmplnt_assignedto").val();
			
				// Checking for Blank Fields.
				var numbers = /^[0-9]+\.?[0-9]*$/;

				if (complaint == '') {
					$('#complaint').css("border", "2px solid #ec1313");
					alert("Provide Complaint Details");
					$('#complaint').focus();
					return false;
				} else if (clsdur == '') {
					$('#complaint').css("border", "1px solid #D3D3D3");

					$('#clsdur').css("border", "2px solid #ec1313");
					alert("Provide Closing Duration of The Complaint");
					$('#clsdur').focus();
					return false;
				} else if (!clsdur.match(numbers)) {
					$('#clsdur').css("border", "2px solid #ec1313");
					alert("Provide The Duration In Number Format");
					$('#clsdur').focus();
					return false;
				} else {
					return true;
				}

			});
		});
		function setmatvalue(str, id){
		var data=[];
		$('.item').each(function () {
			var mid=$(this).data('value');
			data.push(mid);
		});
       
    var sttr=str.value;
    var chckvl= findValueInArray(sttr,data);
    if(chckvl>1) { 
      $('#cmplnt_assignedto_'+id).siblings().css("border","2px solid #ec1313");

      alert('Duplicate value found! Please select another value.');
     $('#cmplnt_assignedto_'+id).closest('.assign-row').remove();
      $('#cmplnt_assignedto_'+id).siblings().focus();
      return false;
    }
    else{
      $('#cmplnt_assignedto_'+id).siblings().css("border","1px solid #D3D3D3");
      return true;

    }
  }
    function findValueInArray(value,arr){
  var result = 0;
  for(var i=0; i<arr.length; i++){

    var name = arr[i];

    if(name == value){

      result =result+1;
      //break;
    }
  }
  return result;

}
</script>

<script>
	// Form Validation
	$(document).ready(function(){
		
		$("#upcmplntsbmt").click(function(){
			
			var complaint = $("#complaint").val();
			var clsdur = $("#clsdur").val();

			// Checking for Blank Fields.
			var numbers = /^[0-9]+\.?[0-9]*$/;

			if( complaint ==''){
				$('#complaint').css("border","2px solid #ec1313");
				alert("Provide Complaint Details");
				$('#complaint').focus();
				return false;
			}
			else if( clsdur ==''){
				$('#complaint').css("border","1px solid #D3D3D3");

				$('#clsdur').css("border","2px solid #ec1313");
				alert("Provide Closing Duration of The Complaint");
				$('#clsdur').focus();
				return false;
			}
			else if (!clsdur.match(numbers)) {
		        $('#clsdur').css("border","2px solid #ec1313");
		        alert("Provide The Duration In Number Format");
		        $('#clsdur').focus();
		        return false;
		      }
			else {
				return true;
			}

		});
	});
</script>

<?php 
$eq = "SELECT y.id as empID, y.fullname as name ,z.loc_type,x.contact_no,y.designation,x.employee_id FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='7'  AND x.location_id=z.id AND z.loc_type='project' UNION SELECT y.id as empID, x.emp_name as name, z.loc_type, x.contact_no, y.designation, x.employee_id FROM hr_employee_service_register x, mstr_emp y, hr_location z WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='7' AND x.location_id=z.id AND z.loc_type='project'";

$efq = mysqli_query($con, $eq);
?>
<script type="text/javascript">
$(document).ready(function() {
    var max_fields = 10; // Maximum input boxes allowed
    var wrapper = $(".input_fields_wrap"); // Fields wrapper
    var add_button = $(".add_field_button"); // Add button ID
    var x = 1; // Initial text box count

    // Add more functionality
$(add_button).click(function(e) {
    e.preventDefault();
    if (x < max_fields) {
        x++; // Increment text box count

        // Append new dropdown
        $(wrapper).append(`
            <div id="append" style="margin-top:20px;">
                <div class="col-lg-10 col-xs-10">
                    <div class="form-group">
                        <input type="hidden" name="ticket_number" id="ticket_number" value="<?php echo $row->ticket_number; ?>">
                        <select class="form-control cmplnto-select select2" name="cmplnto[]" id="cmplnto">
                          <option>Select Employee</option>
                            <?php while ($egq = mysqli_fetch_object($efq)) { ?>
                                <option value="<?php echo $egq->empID; ?>">
                                    <?php echo $egq->name; ?> (<?php echo $egq->contact_no; ?>) (<?php echo $egq->designation; ?>) (<?php echo $egq->employee_id; ?>) (Maintenance)
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <button class="btn btn-danger remove_field" style="margin-top: 42px;">X</button>
            </div>
        `);

        // Initialize select2 on the newly added select
        $(wrapper).find('.cmplnto-select').last().select2({
            width: '100%'
        });

        // Trigger option disabling logic
        updateDropdownOptions();
    }
});

    // Remove field functionality
    $(wrapper).on("click", ".remove_field", function(e) {
        e.preventDefault();
        $(this).parent('#append').remove();
        x--;
        updateDropdownOptions();
    });

    // Update dropdown options to disable already selected values
    function updateDropdownOptions() {
        let selectedValues = $('.cmplnto-select').map(function() {
            return $(this).val();
        }).get();

        $('.cmplnto-select').each(function() {
            let $select = $(this);
            let currentValue = $select.val();
            $select.find('option').prop('disabled', false); // Re-enable all options

            selectedValues.forEach(function(value) {
                if (value && value !== currentValue) {
                    $select.find(`option[value="${value}"]`).prop('disabled', true);
                }
            });
        });
    }

    // Trigger update on change of any select
    $(wrapper).on("change", ".cmplnto-select", function() {
        updateDropdownOptions();
    });
});
</script>

   
	<div id="page-wrapper">
		<section class="top-sec" id="pageContent">
			<div class="row">
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<h4 class="alert-success my-1 p-1 text-center"> Complaint Details
						<span class="float-right list_icon mt-1">
							<a href="givencomplaints.php" onclick="javascript:location.href = document.referrer; return false;"><i class="fa-solid fa-square-left fa-xl"></i></a>
						</span>
					</h4>
				</div>
			</div>
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->					
				<div class="col-lg-6">
						<form name="uptask" method="post">
							<div class="form-group">
								<label for="complaint">Complaint</label>
								<textarea name="complaint" id="complaint" class="form-control" rows="3" style="resize: none;"><?php echo $row->complaint; ?></textarea>
							</div>					
							
							<div class="form-group">
								<label for="clsdur">Closing Duration</label>
								<div class="input-group">
									<input type="text" class="form-control" name="clsdur" id="clsdur" placeholder="Complaint Closing Duration" autocomplete="off" value="<?php echo $row->clsdur; ?>">
									<span class="input-group-addon" style="font-weight: bolder;">Days</span>
								</div>	
							</div>						
                                    <div class="input_fields_wrap">
                                        <div class="col-lg-12" style="margin-top: 20px;">
                                            <div class="form-group">
                                                <button class="btn btn-primary btn-xs add_field_button">+</button>
                                                <b>Assign More</b>
                                            </div>
                                        </div>
                                    
                                        <label for="cmplnto" style="margin-top:10px;">Assign Complaint To</label>
                                        <?php
                                            $ticket_number = $row->ticket_number;
                                            $complaintby_id = $row->complaintby_id;
                                    
                                            $qryCmpTo = mysqli_query($con, "SELECT x.*,y.`fullname` FROM `main_complaints_assigned_to` x, `mstr_emp` y WHERE x.cmplnt_assignedto = y.id AND x.cmplnt_assignedto != ".$complaintby_id." AND x.ticket_number = '".$ticket_number."'");
                                      $k = 1;
while ($ftchCmpTo = mysqli_fetch_object($qryCmpTo)) {
?>
<div id="append" style="margin-top:20px;">
    <div class="col-lg-10 col-xs-10">
        <div class="form-group">
            <input type="hidden" name="tktno" id="tktno" value="<?php echo $row->ticket_number; ?>">
            <select class="form-control cmplnto-select select2" name="cmplnto[]" id="cmplnto<?php echo $k; ?>">
                <option value="<?php echo $ftchCmpTo->cmplnt_assignedto; ?>"><?php echo $ftchCmpTo->fullname; ?></option>
                <?php
             $qry = "SELECT y.id as empID, y.fullname as name, z.loc_type, x.contact_no,y.designation,x.employee_id FROM hr_employee_service_register x, mstr_emp y, hr_location z WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='7' AND x.location_id=z.id AND z.loc_type='project' UNION SELECT y.id as empID, x.emp_name as name, z.loc_type, x.contact_no,y.designation,x.employee_id FROM hr_employee_service_register x, mstr_emp y, hr_location z WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='7' AND x.location_id=z.id AND z.loc_type='project'";

                $fqry = mysqli_query($con, $qry);
                while ($getqry = mysqli_fetch_object($fqry)) {
                    echo '<option value="'. $getqry->empID . '">' . $getqry->name . ' (' . $getqry->contact_no . ') (' . $getqry->designation . ') (' . $getqry->employee_id . ') (Maintenance)</option>';
                }
                ?>
            </select>
        </div>
    </div>    
    <?php if ($k > 1) { ?>
        <button class="btn btn-danger remove_field" style="margin-top: 42px;">X</button>
    <?php } ?>
</div>
<?php $k++; } ?>
                                        <input type="hidden" name="complaintby_id" value="<?php echo $complaintby_id; ?>">
                                    </div>

						
									<div class="col-lg-12">
							<input type="submit" name="upcmplntsbmt" id="upcmplntsbmt" value="UPDATE" class="btn btn-success mr-2" style="margin-bottom:20px;">
						</div>
					</form>
				</div>
			</div>

			<!-- //Body Ends Here -->
	</div>
<script>
    $(document).ready(function() {
        $('.cmplnto-select').select2({
        width: '100%'
    });
    // Event handler for change on any select box
    $(document).on('change', '.cmplnto-select', function() {
        // Get all selected values
        let selectedValues = $('.cmplnto-select').map(function() {
            return $(this).val();
        }).get();

        // Iterate over all select boxes to update their options
        $('.cmplnto-select').each(function() {
            let $select = $(this);

            // Store the current value of the select
            let currentValue = $select.val();

            // Enable all options first
            $select.find('option').prop('disabled', false);

            // Disable options based on selected values
            selectedValues.forEach(function(value) {
                if (value && value !== currentValue) {
                    $select.find('option[value="' + value + '"]').prop('disabled', true);
                }
            });
        });
    });
});

</script>
	<!-- /#page-wrapper -->
	<?php require_once('../../new_footer.php'); ?>
	</div>

