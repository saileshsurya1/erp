<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); 
include_once('../../workflownotif.php');
?>
<?php
   error_reporting(0);
	   if (isset($_POST['unitsbmt'])) 
	      { 
	        if($_SESSION['ChkGPS'] == 0 && $_SESSION['ChkInter'] == 0 && $_SESSION['ChkStop'] == 0)
	           {	
								  $rdate =$_POST['rdate'];
								  $total =count($_POST['project']);
				                     for($i=0 ; $i<$total ; $i++)
				                         {
					                        $project =$_POST['project'][$i];
					                        $sub_project =$_POST['sub_proj'][$i];
										    $work_type =$_POST['work_type'][$i];
										    $message = mysqli_real_escape_string($con,$_POST['msg'][$i]);
										    $prjproblemss = mysqli_real_escape_string($con, $_POST['prjproblemss'][$i]);
										    $unit_id =$_POST['unit_name'][$i];
											  if($_FILES['bfrwrkpic']['name'] != ''){
											      $bflnm = pathinfo($_FILES['bfrwrkpic']['name'][$i], PATHINFO_FILENAME); // Returns Filename reswithout extention
											      $bextn = pathinfo($_FILES['bfrwrkpic']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
											      $bdocs = $_FILES['bfrwrkpic']['name'][$i];
											      $movebfl = move_uploaded_file($_FILES["bfrwrkpic"]["tmp_name"][$i], 'other/resco_dpr/'.$bdocs);
											    }
											    if($_FILES['aftrwrkpic']['name'] != ''){
											      $aflnm = pathinfo($_FILES['aftrwrkpic']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
											      $aextn = pathinfo($_FILES['aftrwrkpic']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
											      $adocs = $_FILES['aftrwrkpic']['name'][$i];
											      $moveafl = move_uploaded_file($_FILES["aftrwrkpic"]["tmp_name"][$i], 'other/resco_dpr/'.$adocs);
											    }  
											      $asset_no = $_POST['asset_no'];
			                                      $asset_name = $_POST['vechilename'];
			                                      $vechileno = $_POST['vechileno'];
			                                      $project_site = $_POST['projectst'];
			                                      $date = $_POST['date'];
			                                      $preading = $_POST['pr_reading'];
			                                      $reading = $_POST['reading'];
			                                      $id = $_POST['asset_id'];
			                                      $created_time = date('Y-m-d H:i:s'); 
	                                              $updated_by = $_SESSION['ERP_SESS_ID'];
	                                          $sql=  "INSERT INTO resco_dpr (`rdate`,`projectID`,`SubprojectID`, `worktype`, `notes`, `adminId`,`prjproblemss`) VALUES ('$rdate','$project','$sub_project','$work_type', '$message','$updated_by','$prjproblemss')";
											      $result = mysqli_query($con, $sql);
											      $last_insert = mysqli_insert_id($con);
											     $sql=  "INSERT INTO resco_detail_dpr (`rescoID`,`unit`,`pbw`,`paw`) VALUES ('$last_insert','$unit_id','$bdocs','$adocs')";
											   		$result = mysqli_query($con, $sql);
											   		if($prjproblemss!= '')
						                                {
						                                  $created_date=date('Y-m-d H:i:s');
						                                  $raised_by = $_SESSION['ERP_SESS_ID'];
						                                   $sql3="INSERT INTO resco_dpr_problem (`dpr_id`,`raised_by`, `created_on`,`status`) VALUES ('$last_insert','$raised_by', '$created_date', '0')";
						                                  $sql4 = mysqli_query($con, $sql3);  
						                                }
						                                if($_POST['vechileno']!=''){						                                      
						                                      $sql3="INSERT INTO aset_vehicle_report (`aset_no`,`vname`, `vserial`,`date`,`location`,`pr_reading`,`reading`,`updated_by`, `asset_id`,`status`,`created_time`) VALUES ('$asset_no', '$asset_name','$vechileno', '$date', '$project_site', '$preading', '$reading','$updated_by','$id', '1','$created_time')";
						                                      $sql4 = mysqli_query($con, $sql3); 
						                                        }
												   		if ($result) 
												   		{
												   		      $msg="RESCO DPR Added Successfully";
												   		      echo '<script>location.href="resco_dpr_list.php"</script>';
												   		}
												   		else
												   		{
												   		    $msgel="DPR Failed";
												   		}
												    }
											         $eqr =mysqli_query($con,"SELECT created_date FROM `resco_dpr` WHERE `rescoID`=".$last_insert);
											         $efqj=mysqli_fetch_object($eqr);
											         $dprdate=$efqj->created_date;
													 $eq =mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`=".$project);
												     $efq=mysqli_fetch_object($eq);
												     $prj_name=$efq->pname;
											         $esq =mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `id`=".$sub_project);
											         $efqs=mysqli_fetch_object($esq);
											         $sprj_name=$efqs->spname;
	                               $ftchmstrdata = mysqli_query($con,"SELECT y.id as empID, y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='19' AND (x.location_id='1'||x.location_id='2'||x.location_id='3') UNION (SELECT y.id as empID, x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='19' AND (x.location_id='1'||x.location_id='2'||x.location_id='3'))");
									   while($rows = mysqli_fetch_object($ftchmstrdata))
									    {
									       $get_data[] = $rows->empID;
									    }
									      $get_data[] = '1,615';
									      $frstapprvr= implode(",",$get_data);
									      $status_type = "Added";
												 $notmsg = "New DPR ".$status_type ." By ".$_SESSION['ERP_SESS_FULLNAME'] ." for Project ". $prj_name ." and SubProject ". $sprj_name ." Submitted on ". $dprdate;
												sendWfnotification($con,$notmsg,$last_insert,"Resco Add DPR",$project ,"",$frstapprvr,"resco/resco_panel/resco_dpr_list.php",$updated_by);
                            }
												else{
												     echo '<script>location.href="resco_dpr.php"
												 alert("Please Give the GPS/Internet off and Unplanned Stoppage Details First");
												     </script>'; 
												    }
                }
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>RESCO DPR Form: Suryam Group</title>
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
        <script src="//cdnjs.cloudflare.com/ajax/libs/moment.js/2.17.1/moment.min.js"></script>
        <link rel="shortcut icon" href="../images/favicon.png" />
				<!-- Calendar Date Picker-->
				<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
         <!--    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script> -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
				<!-- //Calendar -->
				<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> 
				<!-- Used For Auto Typing Search -->
			      
				<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>  
		    <script src="../../js/clock.js" type="text/javascript"></script>
						<script>
						$(document).ready(function() { 
							startclock ();
						})
					  </script>
						<script>
								  function sum()
								 {
								  var from_date = document.getElementById('datepicker').value;
								  if(from_date != '')
								      {
								         $.ajax({
								                  url:"daily_rescotravel.php",
								                  data:{s_d:from_date},
								                  type:'POST',
								                  success:function(data) {
								                  var sd = $.trim(data);
								                  $("#vn2").html(sd);
								          }
								        });
								      }
								    }
						 </script>
<?php               
$slid = $_SESSION['ERP_SESS_ID'];
$qry = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$slid'");
$res = mysqli_fetch_object($qry);
$m_ref = $res->mstr_ref_id;
if($m_ref == 0){
$ftchmstrdata = mysqli_query($con,"SELECT x.id, x.fullname,y.id as srvcid,y.date_of_joining, y.total_ctc, y.org_nm, y.department_id, y.location_id, y.hierarchy_level, y.access_type, y.reporting_person, l.organisation, k.loc_type,z.dept_name FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k, prj_organisation l WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND y.org_nm=l.id AND x.id='$slid'");
}else{
$ftchmstrdata = mysqli_query($con,"SELECT x.id, x.fullname,y.id as srvcid,y.date_of_joining, y.total_ctc, y.org_nm, y.department_id, y.location_id, y.hierarchy_level, y.access_type, y.reporting_person, l.organisation, k.loc_type,z.dept_name FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k, prj_organisation l WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.org_nm=l.id AND y.ref_id='$m_ref'");
}
                $afmstrdata =mysqli_fetch_object($ftchmstrdata);
                $loc_id = $afmstrdata->location_id; 
                $dept_id = $afmstrdata->department_id;
                $location_type = $afmstrdata->loc_type;
                $curmonth = date('m');
                $lastmonth = date('m', strtotime('-1 month'));
                $current_year = date('Y');
                $unique_id= $dept_id.'-'.$location_type.'-'.$current_year.'-'.$lastmonth;
                $ftchatdmonth = mysqli_query($con,"SELECT id, fyear, fmonth FROM hr_attendance_appr_details WHERE hamd_req_id='$unique_id' AND (hr_actn='0' OR hr_actn='1') AND (f_actn='0' OR f_actn='1') AND (m_actn='0' OR m_actn='1') ORDER BY id DESC LIMIT 1");
                $ftchatdmonthrw = mysqli_num_rows($ftchatdmonth);
                $ftchatdmonthrs = mysqli_fetch_object($ftchatdmonth);
                 if($ftchatdmonthrw>0 && $ftchatdmonthrs->id != NULL && $ftchatdmonthrs->fyear != NULL && $ftchatdmonthrs->fmonth !=NULL )
                {
                  $month = $ftchatdmonthrs->fyear.'-'.$ftchatdmonthrs->fmonth;
                  $month;
                  $date = new DateTime($month);
                  $date->modify('last day of this month');
                  $ldt1 = $date->format('Y-m-d');
                  $ldt = $ldt1;
                }
                else{
                    $ldt = '2020-12-31';
                }
								$disable_date = array();
								$att_date = array();
								$resultarr= array();
								  $link_attendance=mysqli_query($con,"SELECT x.created_by,y.pdate FROM prj_dpr x,hr_attendance_mstr y WHERE y.mstr_emp_id='$_SESSION[ERP_SESS_ID]' AND y.loc_type='office'");
								  while($fetch_link_attendance = mysqli_fetch_object($link_attendance)){
								  $att_date[] = $fetch_link_attendance->pdate;
								  }
								$sql_disble_date = mysqli_query($con,"SELECT * FROM resco_dpr WHERE adminId='$_SESSION[ERP_SESS_ID]' AND status !='3'  GROUP BY rdate");
								if(mysqli_num_rows($sql_disble_date) >= 0){
								while($fetch_disble_date = mysqli_fetch_object($sql_disble_date)){
								  $disable_date[] = $fetch_disble_date->rdate;
								}
								$resultarr = array_merge($att_date, $disable_date);
								?>
								<script>
								 $(document).ready(function(){
								  var dates = <?php echo json_encode($resultarr);?>;
								$('.date1').datetimepicker({format:'YYYY-MM-DD',disabledDates:dates,minDate: new Date('<?php echo $ldt;?>') , maxDate: new Date(),useCurrent: false });
								});
								</script>
								<?php
								}else{
								 $resultarr[] = '';
								  ?>
								  <script>
								 $(document).ready(function(){
								 $('.date1').datetimepicker({format:'YYYY-MM-DD', minDate: new Date('<?php echo $ldt;?>') , maxDate: new Date(),useCurrent: false});
								// $('.dateto').datetimepicker({format:'YYYY-MM-DD'});
								});
								</script>
								<script> 
								$(function() {
								    $( "#datepicker" ).datepicker({   format: 'mm-dd-yyyy',
								        endDate: '+0d',
								        autoclose: true });
								  });
							  </script> 
								<?php 
								}
								?>
                   <script type="text/javascript">
                    $(document).ready(function () {
                        $("#wsmt").hide();
                        $("#vechilenameed").change(function(){
                          var name = $("#vechilenameed").val();
                          console.log(name);
                          if(name != '1')
                          {
                            $.ajax({
                                  url:"vechilereportdata.php",
                                  data:{s_id:name},
                                  type:'POST',
                                  success:function(data) {

                                  var sd = $.trim(data);
                                  $("#used_details_data").html(sd);
                                  $("#wsmt").show();

                                  }
                                });
                          }
                          else{

                            $("#used_details_data").html('');
                             $("#wsmt").hide();
                          }

                    });

                    });
                </script>
					<script type="text/javascript">
					$(document).ready(function(){
						$("#unitsbmt").click(function(){
						 	var date = $("#date").val();
					    var project = $("#project").val();
							var sub_proj =   $("#sub_proj").val();
							var work_type =   $("#work_type").val();
							var unit_name =   $("#unit_name").val();
					    var bfrwrkpic =   $("#bfrwrkpic").val();
					    var aftrwrkpic =   $("#aftrwrkpic").val();
							var error = 0;
					     if( date =='')
							{
								 error += 1;
								$('#date').css("border","1px solid red");
							}
							else
							{
								$('#date').css("border","1px solid green");
							}
							if( project =='')
							{
								 error += 1;
								$('#project').css("border","1px solid red");
							}
							else
							{
								$('#project').css("border","1px solid green");
							}
							if( sub_proj =='')
							{
								 error += 1;
								$('#sub_proj').css("border","1px solid red");
							}
							else
							{
								$('#sub_proj').css("border","1px solid green");
							}
							if( work_type =='')
							{
								 error += 1;
								$('#work_type').css("border","1px solid red");
							}
							else
							{
								$('#work_type').css("border","1px solid green");
							}

							if( work_type =='')
							{
								 error += 1;
								$('#work_type').css("border","1px solid red");
							}
							else
							{
								$('#work_type').css("border","1px solid green");
							}
							if( unit_name =='')
							{
								 error += 1;
								$('#unit_name').css("border","1px solid red");
							}
							else
							{
								$('#unit_name').css("border","1px solid green");
							}
							 if( bfrwrkpic =='')
							{
								 error += 1;
								$('#bfrwrkpic').css("border","1px solid red");
							}
							else
							{
								$('#bfrwrkpic').css("border","1px solid green");
							}
							if( aftrwrkpic =='')
							{
								 error += 1;
								$('#aftrwrkpic').css("border","1px solid red");
							}
							else
							{
								$('#aftrwrkpic').css("border","1px solid green");
							}
					    if(error > 0)
					  	{
					    	return false; 
					  	}
						});
					});
					</script>
					<script type="text/javascript">
					function loadSubProject(project)
					{
					  let subprojhtml='';	
						if(project != '')
						{
						    $.ajax({
						        url:"resco_load_sub_project.php",
						        data:{s_id:project},
						        dataType: "json",
						        type:'POST',
						        success:function(data) 
						        {
						          	subprojhtml+='<option value="">--SELECT SUB PROJECT--</option>';
						            $.each(data.arr_subproj_all, function() 
								    {
							            if(this.nody == "1")
							            {
											subprojhtml+='<option value="'+this.subproj_id+'">'+this.subproj_name+'</option>';
							            }

							            if(this.nody == "0")
							            {
							              subprojhtml+='<option value="">No Data Found...</option>';
							            }
								    });
						           	$('#sub_proj').html(subprojhtml);
							  	}
						    });
						 }
					}
					function resco_units(i)
					{
						  let unithtml='';
					  	var project = $("#project").val();
					  	var subproject = $("#sub_proj").val();
					  	if(project != '')
					  	  {
					 		$.ajax({
					          url:"resco_dpr_unit.php",
					          data:{m_id:project, sub_proj:subproject},
					          dataType: "json",
					          type:'POST',
					          success:function(data) 
					          {
					          	unithtml+='<option value="">--SELECT UNIT--</option>';
					            $.each(data.arr_unit_all, function() 
							        {
						            if(this.nody == "1")
						            {
										       unithtml+='<option value="'+this.unitid+'">'+this.unitname+'</option>';
						            }
						            if(this.nody == "0")
						            {
						              unithtml+='<option value="">No Data Found...</option>';
						            }
					            	if (i===undefined) 
						            {
							            $('#unit_name').html(unithtml);
						            }
						            else
						            {
						            	$('#unit_name'+i).html(unithtml);
						            }
							        });
							      }
					        });
					  	  }
					}
			    $(document).ready(function(){
			    $("#prjproblems").click(function(){
			      if($("#prjproblems").is(":checked")){
			        $("#prjproble").show(); 
			      }
			      else {
			        $("#prjproble").hide();

			      }
			      });
			  });
			</script>
<script type="text/javascript">
				  $(document).ready(function() {
				    var maxfields      = 15; //Maximum input boxes allowed
				    var wrapper         = $(".addMaterial"); //Fields wrapper
				    var addbtn      = $(".Add"); //Add button ID
				    var i = 1; //initlal text box count
				    var z = 2;
				    $(addbtn).click(function(e){ //on add input button click
				      e.preventDefault();
				      if(i < maxfields){ //max input box allowed
				        i++; //text box increment
		                $(wrapper).append('<div class="col-lg-12" id= "append" style="margin-top:20px;"><div class="col-lg-4"><div class="form-group"><label for="project">Select Project</label><select name="project[]" id="project'+i+'"  data-id="'+i+'" class="form-control project" onchange="return myloadSubProject(this.value);"><option value="">------ SELECT ------</option><?php $efq=mysqli_query($con,"SELECT * FROM `prj_project` WHERE `status`='1'AND `ptype`='RESCO'");  while ($getqry = mysqli_fetch_object($efq)) { echo '<option value="'. $getqry->id . '">' . $getqry->pname .'</option>'; }?></select></div></div><div class="col-lg-4"><div class="form-group" id="sub" ><label for="sub_project">Sub Project</label><select name="sub_proj[]" id="sub_proj'+i+'" data-id="'+i+'" class="form-control" onchange="return resco_unitsa();"><option value="">--No Data--</option></select></div></div><div class="col-lg-3"><div class="form-group"><label for="project">Work Type</label><select name="work_type[]" id="work_type" class="form-control work_type"><option value="">--SELECT WORK TYPE--</option><option value="1">Field</option><option value="2">Office</option></select></div></div><label>Action</label><br><button class="btn btn-danger remove_material">X</button> <div class="col-lg-12"><div class="col-lg-4"><div class="form-group" id="units"><label for="message">Unit</label><select name="unit_name[]" id="unit_name'+i+'" data-id="'+i+'" class="form-control unit_name"><option value="">No Data</option></select></div></div><div class="col-lg-4"><div class="form-group"><label for="message">Photo Before Work</label><input type="file" name="bfrwrkpic[]" id="bfrwrkpic" class="bfrwrkpic" multiple="multiple" accept=".png, .jpg, .jpeg"></div></div><div class="col-lg-4"><div class="form-group"><label for="message">Photo After Work</label><input type="file" name="aftrwrkpic[]" class="aftrwrkpic" id="aftrwrkpic" multiple="multiple" accept=".png, .jpg, .jpeg"></div></div></div>	<div class="col-lg-12"><div class="col-lg-6"><div class="form-group"><label for="message">Notes</label><textarea name="msg[]" id="msg" class="form-control" rows="2" ></textarea></div></div><div class="col-lg-12" style=" color: red;"><label for="prjproblems">Having any payment related issue or material issue or any other problems(If Yes):</label><input type="checkbox" class="form-check-input" id="prjproblems'+i+'" data-id="'+i+'" name="prjproblems[]"></div> <div class="col-lg-12" id="prjproble'+i+'"  style="display: none;"><div class="form-group"><label for="prjproblemss"></label><textarea name="prjproblemss[]" rows="3" autocomplete="off" id="prjproblemss'+i+'" data-id="'+i+'" placeholder="Enter Problems" class="form-control" ></textarea></div></div></div></div></div>'); //add input box
      }
											$("#project"+z).change(function() { 
											  var dataId = $(this).attr("data-id");
										    var project = $("#project"+dataId).val();
										    let subprojhtml='';	
											if(project != '')
											{
											    $.ajax({
											        url:"resco_load_sub_project.php",
											        data:{s_id:project},
											        dataType: "json",
											        type:'POST',
											        success:function(data) 
											        {
											          	subprojhtml+='<option value="">--SELECT SUB PROJECT--</option>';
											            $.each(data.arr_subproj_all, function() 
													    {
												            if(this.nody == "1")
												            {
																subprojhtml+='<option value="'+this.subproj_id+'">'+this.subproj_name+'</option>';
												            }
												            if(this.nody == "0")
												            {
												              subprojhtml+='<option value="">No Data Found...</option>';
												            }
													    });
											           	$('#sub_proj'+dataId).html(subprojhtml);
													   }
											    });
											   }
											 });
											 $("#sub_proj"+z).change(function() { 
												    var dataid = $(this).attr("data-id");
											  	  var project = $("#project"+dataid).val();
											  	  var subproject = $("#sub_proj"+dataid).val();
											      let unithtml='';
											  	if(project != '')
											  	{
											 		$.ajax({
											          url:"resco_dpr_unit.php",
											          data:{m_id:project, sub_proj:subproject},
											          dataType: "json",
											          type:'POST',
											          success:function(data) 
											          {
											          	unithtml+='<option value="">--SELECT UNIT--</option>';
											            $.each(data.arr_unit_all, function() 
													       {
												            if(this.nody == "1")
												            {
																unithtml+='<option value="'+this.unitid+'">'+this.unitname+'</option>';
												            }
												            if(this.nody == "0")
												            {
												              unithtml+='<option value="">No Data Found...</option>';
												            }
											            	if (i===undefined) 
												            {
													            $('#unit_name'+dataid).html(unithtml);
												            }
												            else
												            {
												            	$('#unit_name'+i).html(unithtml);
												            }
													    });
													  }
											      });
											  	}
											});
									     $(document).ready(function(){
									    $("#prjproblems"+z).click(function(){
									      var clck = $(this).attr("data-id");
									      if($("#prjproblems"+clck).is(":checked")){
									        $("#prjproble"+clck).show(); 
									      }
									      else {
									        $("#prjproble"+clck).hide();
									      }
									      });
									  });
					     z++;
					    });
			    $(wrapper).on("click",".remove_material", function(e){ //user click on remove text
			        e.preventDefault(); 
			    $(this).parent('#append').remove(); i--;
			    });
			  });
		</script>
</head>
<body>
			<div id="wrapper">
				<!-- Navigation -->
					<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
						<?php require_once('../../header.php'); // include Header Portion ?>
						<?php require_once('../../menu.php'); // include Menu Portion ?>
					</nav>
				  <div id="page-wrapper">
							<div class="row">
								<div class="col-lg-12" >
									<h3 class="page-header" style="font-weight: bolder; color: #7c8788; text-align: center;">ADD RESCO DPR</h3>
								</div>
							</div>
					<div class="row">
									<span style="float:right;">
										<button onClick='javascript:location.href="resco_dpr_list.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back To List</button>
									</span> 
												<?php if(isset($msg)) 
												{ 
													echo "<i style=color:#33D15B;>".$msg."</i>";
												}
												?>
						<?php if(isset($msgel)) { echo "<i style=color:#D71313;>".$msgel."</i>"; } ?> 
					<form name="dprform" method="post" class="forms-sample" enctype="multipart/form-data">
										<div class="container-fluid">
					            <div class="row">
					              <div class="col-lg-3 alert-info p-3">  
					                <div class="form-group"> 
					                  <label>
					                   DPR Date:
					                    </label>
					                     <div class='input-group date1'>
									                <input type="text" id="datepicker" name="rdate" class="form-control" placeholder="DPR Date" onblur="sum()">
									                 <span class="input-group-addon">
									                      <span class="glyphicon glyphicon-calendar"></span>
									                 </span>
					                     </div>
					                </div>
					              </div>
					            </div>
					          </div>
				            <div class="col-lg-12" style="border: 3px double #07bef5;border-radius: 15px 30px;">
				              <div class="panel-heading">
				                <h4><i><b>Site Details</b></i></h4>
				              </div>
						            <div class="addMaterial">
						             <div class="col-lg-12">
													<div class="col-lg-4">
														<div class="form-group">
															<label for="project">Project <span>*</span></label>
															<select name="project[]" id="project" class="form-control select2" onchange="return loadSubProject(this.value);">
																<option value=''>--SELECT PROJECT--</option>
																<?php
																	$efq=mysqli_query($con,"SELECT * FROM `prj_project` WHERE `status`='1'AND `ptype`='RESCO'");   //for all project in loop
																		while($egq = mysqli_fetch_object($efq))
																		{
																			?>
																				<option value="<?php echo $egq->id ?>" ><?php echo $egq->pname ?></option>
																			<?php
																		}
																?>
															</select> 
														</div>
													</div>
													<div class="col-lg-4">  
														<div class="form-group" id="sub" > 
															<label for="sub_project">Sub Project</label>
															<select name="sub_proj[]" id="sub_proj" class="form-control select2" onchange="return resco_units();">
																<option value="">--No Data--</option>
															</select> 
														</div>
												  </div>
												  <div class="col-lg-3">
														<div class="form-group">
															<label for="project">Work Type</label>
																<select name="work_type[]" id="work_type" class="form-control work_type">
																	<option value="">--SELECT WORK TYPE--</option>
																	<option value="1">Field</option>
																	<option value="2">Office</option>
																</select> 
														</div>
													</div>
													<div class="col-lg-1">
						                <div class="form-group">
						                  <label>Add</label>
						                    <div id="Add">
						                      <a href="javascript:void(0)" class="btn btn-primary Add" id="Add">+</a>
						                    </div>
						                </div>
						              </div>
												</div>
							          <div class="col-lg-12">
														<div class="col-lg-4">
																	<div class="form-group" id="units">
																			<label for="message">Unit</label>
																				<select name="unit_name[]" id="unit_name" class="form-control select2">
																					<option value="">No Data</option>
																				</select>
																	</div>
															</div>
															<div class="col-lg-4">
																 <div class="form-group">
																	<label for="message">Photo Before Work</label>
																	<input type="file" name="bfrwrkpic[]" id="bfrwrkpic" class="bfrwrkpic" multiple="multiple" accept=".png, .jpg, .jpeg">
																</div>
															</div>
															<div class="col-lg-4">
																<div class="form-group">
																	<label for="message">Photo After Work</label>
																	<input type="file" name="aftrwrkpic[]" class="aftrwrkpic" id="aftrwrkpic" multiple="multiple" accept=".png, .jpg, .jpeg">
																</div>
															</div>
											  </div>				
											  <div class="col-lg-12">
															<div class="col-lg-6">
																<div class="form-group">
																	<label for="message">Notes</label>
																	<textarea name="msg[]" id="msg" class="form-control" rows="2" ></textarea>
																</div>
															</div>
											  </div>
												<div class="col-lg-12" style=" color: red;">
								             <label for="prjproblems">Having any payment related issue or material issue or any other problems(If Yes):</label>
								              <input type="checkbox" class="form-check-input" id="prjproblems" name="prjproblems">
								        </div>
								        <div class="col-lg-12" id="prjproble"  style="display: none;">
								          <div class="form-group">
								            <label for="prjproblemss"></label>
								            <textarea name="prjproblemss[]" rows="3" autocomplete="off" id="prjproblemss" placeholder="Enter Problems" class="form-control" ></textarea>
								          </div>
								        </div> 
						        </div>
                 </div>
                 <div class="row">
             <div class="col-lg-12" >
                 <legend><h5><b style="color: #752c2c;">Asset Performance:</b></h5></legend>
                 <!-- <form name="form" method="post" class="forms-sample"> -->
                <fieldset>
                   <!--  <legend><h5><b>&nbsp;</b></h5></legend>   -->
                    <?php
                    $user_id =  $_SESSION['ERP_SESS_ID'];
                    // echo"SELECT x.*,x.id as xid,y.*,y.description as ydesc,z.*,w.km_reading  FROM aset_stock_assaignment x,aset_stock_entry y,aset_item_creation z,aset_km_reading w WHERE x.assaign_to =  '$user_id' AND x.status = '1' AND x.asset_no = y.auto_serial AND y.item_name = z.id  AND x.id = w.asset_no_id AND z.sub_type = '6' ORDER BY x.id ";
                        $query = mysqli_query($con, "SELECT x.*,x.id as xid,y.*,y.description as ydesc,z.*,w.km_reading  FROM aset_stock_assaignment x,aset_stock_entry y,aset_item_creation z,aset_km_reading w WHERE x.assaign_to =  '$user_id' AND x.status = '1' AND x.asset_no = y.auto_serial AND y.item_name = z.id  AND x.id = w.asset_no_id AND z.sub_type = '6' ORDER BY x.id ");
                              if(mysqli_num_rows($query) > 0)
                      {
                  ?>
                  <div class="row">
                    <div class="col-lg-4">
                        <div class="form-group">
                          <label for="vechilename">Vehicle Name:</label>
                            <select name="vechilenameed" id="vechilenameed" class="form-control" >
                                <option value="1">--SELECT--</option>
                                    <?php
                                        $abs = mysqli_query($con, "SELECT x.*,x.id as xid,y.*,y.description as ydesc,z.*,w.km_reading  FROM aset_stock_assaignment x,aset_stock_entry y,aset_item_creation z,aset_km_reading w WHERE x.assaign_to =  '$user_id' AND x.status = '1' AND x.asset_no = y.auto_serial AND y.item_name = z.id  AND x.id = w.asset_no_id AND z.sub_type = '6' ORDER BY x.id ");
                                      while ($ftab = mysqli_fetch_object($abs))
                                      {
                                        $auto_serial = $ftab->auto_serial;
                                        $query1 = mysqli_query($con,"SELECT * FROM `aset_stock_assaignment` WHERE  `asset_no` = '$auto_serial' ORDER BY `id`DESC LIMIT 1");
                                        while($fetch_id = mysqli_fetch_object($query1))
                                        {
                                            if($user_id == $fetch_id->assaign_to)
                                            {
                                            echo "<option value='".$ftab->auto_serial."'>".$ftab->ydesc."</option>";
                                            }
                                        }
                                      }
                              ?>
                            </select>
                        </div>
                      </div> 
                    </div>
                    <div id="used_details_data"></div> 
                    <?php
                        }
                    else{
                           echo "<i style=color:#D71313;>NO VEHICLE ALLOTTED</i>";
                        }
                        ?>                         
                      </fieldset>  
                   </div>
                  </div>
              </div>
							 <div id="vn2">
							 </div>
							  <div class="col-lg-12">
							    <input type="submit" name="unitsbmt" id="unitsbmt" value="ADD" class="btn btn-success mr-2" style="float:right;margin-right: 20px;">
							  </div>
	         </form>
	          <p style="padding-top:20px;">&nbsp;</p>
          </div>
       </div>
       <?php require_once('../../footer.php'); ?>
     </div>
			<!-- Metis Menu Plugin JavaScript -->
			<script src="../../js/metisMenu.min.js"></script>
			<!-- Custom Theme JavaScript -->
			<script src="../../js/startmin.js"></script>
</body>
</html>
<script>
  // Initialize Select2 for the dropdowns
  $(document).ready(function() {
    $('.select2').select2();
  });
</script>
<script type="text/javascript">
function isNumber(evt) {
evt = (evt) ? evt : window.event;
var charCode = (evt.which) ? evt.which : evt.keyCode;
if (charCode > 31 && (charCode < 48 || charCode > 57)) {
return false;
}
return true;
}
</script>
 



