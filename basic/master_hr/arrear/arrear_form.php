<?php require_once('../../config.php'); 
 require_once '../../new_header.php';
?>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                <h4 class="m-1">Arrear Form</h4>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                <div class="list_icon text-right mt-2">
                    <a href="arrear_list.php"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-body p-1">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <form class="form-row" action="function.php" name="form" method="POST" class="forms-sample" onsubmit="return valid()">
                                <div class="col-lg-4">
									<div class="form-group">
										<label for="arrear">Arrear Name:</label>
										<select name="arrear" id="arrear" class="form-control select2">
											<option value="<?php if(isset($_GET['id'])) {  echo $fetch->arrear_id; } ?>">---- Select ----</option>
												<?php
												echo $sql = "SELECT id,mstr_type_value FROM `master_type_dtls` WHERE `status`='1' and `parent_id`='23'";
												$result = mysqli_query($con, $sql);

												while ($row = mysqli_fetch_object($result)) {
													echo '<option value="' . $row->id . '">' . $row->mstr_type_value . '</option>';
												}
												?>
										</select>
                                        <div class="col-lg-10">
                                            <h6 class="arreardiv " id="arrearstr" style="color:red"></h6>
                                        </div>
									</div>
								</div>
                                <div class="col-lg-4">
									<div class="form-group">
										<label for="ltr_ctg_nm">  Arrear Calculation On :</label>
			                            <select name="arr_c" id="arr_c" class="form-control select2">
			                                <option value="<?php if(isset($_GET['id'])) {  echo $fetch->arrear_calculation_id; } ?>">---- Select ----</option>
												<?php
												echo $sql = "SELECT id,mstr_type_value FROM `master_type_dtls` WHERE `status`='1' and `parent_id`='24'";
												$result = mysqli_query($con, $sql);

												while ($row = mysqli_fetch_object($result)) {
													echo '<option value="' . $row->id . '">' . $row->mstr_type_value . '</option>';
												}
												?>
			                            </select>
                                        <div class="col-lg-10">
                                            <h6 class="arr_cdiv " id="arr_cstr" style="color:red"></h6>
                                        </div>
									</div>
								</div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="date">Applicable Date</label>
                                        <div class="input-group" id="datetimepicker1">
                                            <input type="text" class="form-control date" name="from_date" id="id_1" placeholder="Select Date" value="" autocomplete="off">
                                                <span class="input-group-addon">
                                                <i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i>
                                        </div>
                                        <div class="col-lg-10">
                                            <h6 class="datediv " id="datestr" style="color:red"></h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
									<div class="form-group">
										<label for="ltr_ctg_nm1"> Description : </label>
		                            	<textarea  id="desc" name="desc" class="form-control" rows="3"   value="" style="resize:none" placeholder="Enter Description Here" ></textarea>
                                        <div class="col-lg-10">
                                            <h6 class="descdiv " id="descstr" style="color:red"></h6>
                                        </div>
									</div>
								</div>
								<div class="col-lg-6">
									<div class="form-group">
										<label for="ltr_ctg_nm">Remarks : </label>
		                            	<textarea id="myCheck" name="myCheck" class="form-control" rows="3" value="" style="resize:none" placeholder="Enter Your Remarks"></textarea>
                                        <div class="col-lg-10">
                                            <h6 class="mychkdiv" id="mychkstr" style="color:red"></h6>
                                        </div>
									</div>
								</div>
								<div class="col-lg-4">
                                    <button type="submit" name="submit" value="submit" class="btn btn-primary btn-md " id="submit" >SUBMIT</button>
                                </div>
                            </form>
                        </div> 
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
    <!-- /#page-wrapper -->
         <!-- /#page-wrapper -->
    <?php require_once('../../new_footer.php'); ?>
   <script>
    //Form Validation
    $(document).ready(function(){
        $("#submit").click(function(){
             var arrear = $("#arrear").val();
             var arr_c = $("#arr_c").val();
             var date = $("#id_1").val();
             var desc = $("#desc").val();
             var checked = $("#myCheck").val();
             if (arrear == "") {
                $('#arrear').css("border", "1px solid #ec1313");
                $('#arrear').focus();
                $("#arrearstr").text("! Select Arrear Type ");
                $(".arreardiv").show().delay(4000).fadeOut();
                return false;
            }else if(arr_c == ""){
                $('#arr_c').css("border", "1px solid #ec1313");
                $('#arrear').css("border", "1px solid grey");
                $('#arr_c').focus();
                $("#arr_cstr").text("! Select Arrear Calculation on ");
                $(".arr_cdiv").show().delay(4000).fadeOut();
                return false;
            }else if(date == ""){
                $('#id_1').css("border", "1px solid #ec1313");
                 $('#arr_c').css("border", "1px solid grey");
                $('#id_1').focus();
                $("#datestr").text("! Select Date ");
                $(".datediv").show().delay(4000).fadeOut();
                return false;
            }else if(desc == ""){
                $('#desc').css("border", "1px solid #ec1313");
                $('#id_1').css("border", "1px solid grey");
                $('#arr_c').css("border", "1px solid grey");
                $('#desc').focus();
                $("#descstr").text("! Add Description ");
                $(".descdiv").show().delay(4000).fadeOut();
                return false;
            }else if(checked == ""){
                $('#myCheck').css("border", "1px solid #ec1313");
                $('#desc').css("border", "1px solid grey");
                $('#myCheck').focus();
                $("#mychkstr").text("! Add Remark ");
                $(".mychkdiv").show().delay(4000).fadeOut();
                return false;
            }
            else{
                return true;
            }
        })
    })
   </script>
  