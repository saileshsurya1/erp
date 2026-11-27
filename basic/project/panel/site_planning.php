<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
if(isset($_POST['pprsbmt'])) // Add query
{
	$project_name = mysqli_real_escape_string($con,$_POST['project_name']);
  $sub_id = $_POST['sub_id'];
	$state = $_POST['state'];
	$district = $_POST['district'];
	$bid = $_POST['bid'];
	$gid = $_POST['gid'];
	$vid = $_POST['vid'];
	$habitat = $_POST['habitat'];
	$created_on = date('Y-m-d H:i:s');
	$random = rand(10000,1000000);


	$query = "INSERT INTO `prj_site_plan` (`project_name`, `sub_id`, `state`, `district`, `bid`, `gid`,`vid`, `habitat`, `created_on`, `status`, `unique_id`) VALUES ('$project_name', '$sub_id', '$state', '$district', '$bid', '$gid','$vid','$habitat', '$created_on', '1', '$random')";

	$sql = mysqli_query($con , $query);

	if ($sql) {

		$sites = count($_POST['site_name']);
		for($i=0; $i < $sites ; $i++) { 

	        $site_name = mysqli_real_escape_string($con, $_POST['site_name'][$i]);
	        $quantity = $_POST['quantity'][$i];
			$sitedate = $_POST['sitedate'][$i];
			$sub_work = $_POST['sub_work'][$i];
			$plan_stdate = $_POST['plan_stdate'][$i];
			$plan_enddate = $_POST['plan_enddate'][$i];
			$site_incharge = $_POST['site_incharge'][$i];

			$new_query = "INSERT INTO `prj_site_subwork` (`site_name`,`sub_work`, `quantity`, `sitedate`, `plan_stdate`, `plan_enddate`, `site_incharge`, `created_on`, `status`, `unique_id`) VALUES ('$site_name','$sub_work', '$quantity', '$sitedate', '$plan_stdate', '$plan_enddate', '$site_incharge', '$created_on', '1', '$random')";

	    	$new_sql = mysqli_query($con, $new_query);
		}
	}


	if ($sql) {
		$msg="Site Planning Added Successfully.";
	}
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['unique'])) { echo "Update Site Planning :"; } else { echo "Site Planning :" ;} ?> : Suryam Group</title>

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
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="images/favicon.png" />

		<style>
			label{
				text-align: center;
			}
			.glyphicon{
				line-height: 0 !important;
			}
		</style>
		
<!-- DATETIMEPICKER CDNs -->
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
     
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->
		
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>
<!--//Clock-->
<script>
	$(document).ready(function() { 
	  startclock ();
	})
</script>



<script>
	// Form Validation
	$(document).ready(function(){
		
	$("#pprsbmt").click(function(){
		
	var project_name = $("#project_name").val();

	if( project_name ==''){
	$('#project_name').css("border","1px solid #D3D3D3");

	$('#project_name').css("border","2px solid #ec1313");
	alert("Enter Project Name");
	$('#project_name').focus();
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
    var max_field      = 10; //Maximum input boxes allowed
  
    var wrap         = $(".siteAdd"); //Fields wrapper
    var add_material      = $(".add"); //Add button ID
   
    var y = 1; //initlal text box count
    var z = 20;
    $(add_material).click(function(f){ //on add input button click
        f.preventDefault();
        if(y < max_field){ //max input box allowed
            y++; //text box increment
      
           $(wrap).append('<div class="col-lg-12 newappend"><div class="col-lg-3"><div class="form-group"><label for="manpower">Manpower Skill</label><select name="manpower[]" id="manpower'+z+'" class="form-control"><option value="">Select Manpower</option><?php while ($row = mysqli_fetch_object($res)) { echo '<option value="'.$row->id.'">' . $row->mname .'</option>';} ?></select></div></div><div class="col-lg-2"><div class="form-group"><label for="manqty">Quantity</label><input type="text" name="manqty[]" id="manqty" class="form-control"></div></div><div class="col-lg-2 remove"><div class="form-group remove" id="remove"><br><button id="addrem" class="btn btn-danger btn-xs remove">X</button></div><br></div></div>'); //add input box
      
    }else{
      alert('Maximum '+max_field+' groups are allowed.');
    }
    });
   
    $(wrap).on("click",".remove", function(f){ //user click on remove text
        f.preventDefault(); 
    $(this).parent('.newappend').remove(); y--;
    });
  
});
</script>


		<script>
    $(document).ready(function() {
      $("#state").change(function() { 
        var state_id = $(this).val();
        if(state_id != "") {
          $.ajax({
            url:"get_districts.php",
            data:{s_id:state_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#district").html(resp);
            }
          });
        } else {
          $("#district").html("<option value=''>------- Select --------</option>");
        }
      });
    });
</script>

<script>
    $(document).ready(function() {
      $("#district").change(function() { 
        var district_id = $(this).val();
        if(district_id != "") {
          $.ajax({
            url:"get_blocks.php",
            data:{d_id:district_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#bid").html(resp);
            }
          });
        }
      });
    });
</script>

<script>
    $(document).ready(function() {
      $("#bid").change(function() { 
        var gp_id = $(this).val();
        if(gp_id != "") {
          $.ajax({
            url:"get_gpanchayat.php",
            data:{g_id:gp_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#gid").html(resp);
            }
          });
        } else {
          $("#gid").html("<option value=''>------- Select --------</option>");
        }
      });
    });
</script>
<script>
    $(document).ready(function() {
      $("#gid").change(function() { 
        var vi_id = $(this).val();
        if(vi_id != "") {
          $.ajax({
            url:"getvil.php",
            data:{v_id:vi_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#vid").html(resp);
            }
          });
        } else {
          $("#vid").html("<option value=''>------- Select --------</option>");
        }
      });
    });
</script>
<script>
    $(document).ready(function() {
      $("#vid").change(function() { 
        var project_id = $("#vid").val();
        if(project_id != "") {
          $.ajax({
            url:"gethabitat.php",
            data:{v_id:project_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#habitat").html(resp);
            }
          });
        }
     });
    });
</script>

<script type="text/javascript">
    $(document).ready(function(){
        $(".load").click(function(){
            location.reload(true);
        });
    });
</script>

	<?php 
	if(isset($_GET['id']))  {
	    $id = $_GET['id'];                 
	                          
	    $sql_fetchs = mysqli_query($con,"SELECT x.*,y.* FROM `prj_material_info` x , `prj_material` y WHERE x.sub_work = $id AND x.material_name = y.id AND x.status='1'");
	        
	        }
	    ?>

<!-- <script>
    $(document).ready(function() {
      $("#dist").change(function() { 
        var district_id = $(this).val();
        if(district_id != "") {
          $.ajax({
            url:"get_blocks.php",
            data:{d_id:district_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#block").html(resp);
            }
          });
        } else {
          $("#block").html("<option value=''>------- Select --------</option>");
        }
      });
    });
</script> -->

   </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
			   <?php require_once('../../header.php'); // include Header Portion ?>
			   <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Site Planning</h4>
						<!-- <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while submitting the daily report.</span><br> -->
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				<!-- <span style="float:right;">
					<button onClick='javascript:location.href="mytask.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">MY TASK</button>
				</span> -->	
				
				<span style="float:right;">
					<button onClick='javascript:location.href="vw_ppr.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span>

				<?php 
					if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }
				?>
			<form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
				<fieldset>
					<legend><h5><b><?php if(isset($_GET['unique'])) {echo"Update Site Planning Details";}else{echo "Site Planning Details";}?></b></h5></legend>
				</fieldset>
				<div class="col-lg-12" style="padding-bottom: 20px;">
					<div class="col-lg-2">
						<?php if(isset($_GET['plan_id'])){
	            $prid = $_GET['plan_id'];

							$new = "SELECT * from `prj_project` WHERE `id` = $prid AND `status`= '1'";
                $ress = mysqli_query($con,$new);

						}?>
						<div class="form-group">
							<label for="project_name">Cost Center</label>
							<select name="project_name" id="project_name" class="form-control" required readonly >

								<?php
                  if(isset($_GET['unique'])) { // Only for Update Purpose

                    $uid = $_GET['unique'];
                    $pname=mysqli_query($con,"SELECT x.*, y.`pname`, z.`id`, y.`id` as prjid FROM `prj_site_plan` x, `prj_project` y, `prj_order` z WHERE x.`unique_id` = $uid AND x.`project_name` = z.`project_name` AND z.`project_name` = y.`id` AND x.`status`='1'");
                    $getproject = mysqli_fetch_object($pname);

                    echo '<option value="'. $getproject->prjid . '">' . $getproject->pname .'</option>';
                  }
                ?>
									<?php if(!isset($_GET['unique'])){ ?>
									
									<?php while ($row = mysqli_fetch_array($ress)) { 
										 echo "<option value='" . $row['id'] ."'>" . $row['pname']."</option>";
									} } ?>
							</select>
						</div>
					</div>

          <div class="col-lg-2">
                        <?php if(isset($_GET['plan_id'])){
                          $sid = $_GET['sub_id'];

                $new = "SELECT * from `prj_subproject` WHERE `id` = $sid AND `status`= '1'";
                $ress = mysqli_query($con,$new); 

              }?>

              <div class="form-group">
                          <label for="sub_id">Sub Project</label>
                  <select name="sub_id" id="sub_id" class="form-control" required readonly>

                    <?php
                                    if(isset($_GET['unique'])) { // Only for Update Purpose

                                      $uid = $_GET['unique'];
                                      $pname=mysqli_query($con,"SELECT y.spname,y.id FROM `prj_site_plan` x, `prj_subproject` y WHERE x.unique_id = '$uid' AND x.sub_id = y.id");
                                      $getproject = mysqli_fetch_object($pname);

                                      echo '<option value="'. $getproject->id . '">' . $getproject->spname .'</option>';
                                    }
                                ?>
                                  <?php if(!isset($_GET['unique'])){ ?>
                    <?php while ($row = mysqli_fetch_array($ress)) { 
                     echo "<option value='" . $row['id'] ."'>" . $row['spname']."</option>";
                  } }?>
                </select>
                        </div>
            </div>

					<div class="col-lg-2" id="sid">
						<div class="form-group">
							<label for="state">State</label>
							<select name="state" id="state" class="form-control">
								<?php
                                    if(isset($_GET['unique'])) { // Only for Update Purpose

                                    $uid = $_GET['unique'];
                                    $name=mysqli_query($con,"SELECT x.*, y.`sname`, y.`id` as stid FROM `prj_site_plan` x, `prj_state` y WHERE x.`unique_id` = $uid AND x.`state` = y.`id` AND x.`status`='1'");
                                    $getname = mysqli_fetch_object($name);

                                    echo '<option value="'. $getname->stid . '">' . $getname->sname .'</option>';
                                    }
                                ?>
								<option value="">Select State</option>
								<?php
										$prjqry = "SELECT * FROM `prj_state` where `status`='1' ORDER BY `sname` ASC"; 
										$fetprjqry=mysqli_query($con,$prjqry); 

										while ($getprj = mysqli_fetch_object($fetprjqry))
											{ 
												echo '<option value="'. $getprj->id . '">' . $getprj->sname .'</option>';
											}
									?>
							</select>
						</div>
					</div>
					<div class="col-lg-2" id="did">
						<div class="form-group">
							<label for="district">District Name</label>
							<select name="district" id="district" class="form-control">

								<?php
                                    if(isset($_GET['unique'])) { // Only for Update Purpose

                                    $uid = $_GET['unique'];
                                    $name=mysqli_query($con,"SELECT x.*, y.`distname`, y.`id` as distid FROM `prj_site_plan` x, `prj_district` y WHERE x.`unique_id` = $uid AND x.`district` = y.`id` AND x.`status`='1'");
                                    $getname = mysqli_fetch_object($name);

                                    echo '<option value="'. $getname->distid . '">' . $getname->distname .'</option>';
                                    }
                                ?>

								<option value="">Select District</option>
							</select>
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="bid">Block Name</label>
							<select name="bid" id="bid" class="form-control">

								<?php
                                    if(isset($_GET['unique'])) { // Only for Update Purpose

                                    $uid = $_GET['unique'];
                                    $name=mysqli_query($con,"SELECT x.*, y.`blockname`, y.`id` as blkid FROM `prj_site_plan` x, `prj_block` y WHERE x.`unique_id` = $uid AND x.`bid` = y.`id` AND x.`status`='1'");
                                    $getname = mysqli_fetch_object($name);

                                    echo '<option value="'. $getname->blkid . '">' . $getname->blockname .'</option>';
                                    }
                                ?>

								<option value="">Select Block</option>
							</select>
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="gid">Gram Panchayat</label>
							<select name="gid" id="gid" class="form-control">

								<?php
                                    if(isset($_GET['unique'])) { // Only for Update Purpose

                                    $uid = $_GET['unique'];
                                    $name=mysqli_query($con,"SELECT x.*, y.`gpname`, y.`id` as gpid FROM `prj_site_plan` x, `prj_gpanchayat` y WHERE x.`unique_id` = $uid AND x.`gid` = y.`id` AND x.`status`='1'");
                                    $getname = mysqli_fetch_object($name);

                                    echo '<option value="'. $getname->gpid . '">' . $getname->gpname .'</option>';
                                    }
                                ?>

								<option value="">Select Grampanchayat</option>
							</select>
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="vid">Village Name</label>
							<select name="vid" id="vid" class="form-control">

								<?php
                                    if(isset($_GET['unique'])) { // Only for Update Purpose

                                    $uid = $_GET['unique'];
                                    $name=mysqli_query($con,"SELECT x.*, y.`villagename`, y.`id` as vlgid FROM `prj_site_plan` x, `prj_village` y WHERE x.`unique_id` = $uid AND x.`vid` = y.`id` AND x.`status`='1'");
                                    $getname = mysqli_fetch_object($name);

                                    echo '<option value="'. $getname->vlgid . '">' . $getname->villagename .'</option>';
                                    }
                                ?>

								<option value="">Select Village</option>
							</select>
						</div>
					</div>
					<div class="col-lg-2" id="habitat">
						<div class="form-group">
							<label for="habitat">Habitat Name</label>

							<select name="habitat" id="habitat" class="form-control">

								<?php
                                    if(isset($_GET['unique'])) { // Only for Update Purpose

                                    $uid = $_GET['unique'];
                                    $name=mysqli_query($con,"SELECT habitat FROM `prj_site_plan` WHERE `unique_id` = $uid AND `status`='1'");
                                    $getname = mysqli_fetch_object($name);

                                    echo '<option value="'. $getname->habitat . '">' . $getname->habitat .'</option>';
                                    }
                                ?>

								<option value="">Select Habitat</option>
							</select>
							
							
						</div>
					</div>
				</div>



<script>
    $(document).ready(function() {
      //$("#project_name").change(function() { 
        var project_id = $("#project_name").val();
        if(project_id != "") {
          $.ajax({
            url:"getsite.php",
            data:{p_id:project_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
            
              $("[id='site_name']").html(resp);
           
            }
          });
        }
      //});
    });
</script>

<script>
    $(document).ready(function() {
      //$("#project_name").change(function() { 

        var project_id = $("#project_name").val();
        if(project_id != "") {
          $.ajax({
            url:"getsubwork.php",
            data:{p_id:project_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("[id='sub_work']").html(resp);
            }
          });
        }
      //});
    });
</script>
<script>
    $(document).ready(function() {
      $("#site_name<?php echo $i; ?>").change(function() { 

        var sub_id = $(this).val();
        var project_id = $("#project_name").val();
        if(sub_id != "") {
          $.ajax({
            url:"getsite_incharge.php",
            data:{s_id:sub_id, pid:project_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("[id='site_incharge']").val(resp);
            }
          });
        } 
      });
    });
</script>

<script>
    $(document).ready(function() {
      $("[id='sub_work<?php echo $i; ?>']").change(function() { 

        var su_id = $(this).val();
        var project_id = $("#project_name").val();
        if(su_id != "") {
          $.ajax({
            url:"getadd.php",
            data:{s_id:su_id, pid:project_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
			  
             $("[id='daystoadd']").val(resp);
			  
            }
          });
        }  
      });
    });
</script>

<script>
    $(document).ready(function() {
        $("#sub_work").on('click',function(){
    		$("#plan_stdate").val($('#sitedate').val());
		});
    }); 
	
/* $(document).ready(function() {
        $("#sub_work10").on('click',function(){
			alert('hi');
    		$("#plan_stdate10").val($('#sitedate10').val());
		});
    }); */
</script>

<script>
   $(function () {
    $('#datetimepicker1, #datetimepicker2, #datetimepicker3').datetimepicker({format:'YYYY-MM-DD'});
  });
</script>

<script>
    function add(){
		var tt = document.getElementById('plan_stdate').value;
		var dayst = parseInt(document.getElementById("daystoadd").value);
		var newdate = new Date(tt);

		newdate.setDate(newdate.getDate() + dayst);
				    
		var dd = newdate.getDate();
		//alert(dd);
		var mm = newdate.getMonth() + 1;
		var y = newdate.getFullYear();

		var someFormattedDate = y + '-' + mm + '-' + dd;
		document.getElementById('plan_enddate').value = someFormattedDate;
	}
</script>

<script>
    function addactual<?php echo $i; ?>(){
		var news = document.getElementById('actual_stdate').value
		var daysto = parseInt(document.getElementById("daystoadd").value);
		var actualadd = new Date(news);

		actualadd.setDate(actualadd.getDate() + daysto);
				    
		var dt = actualadd.getDate();
		//alert(dd);
		var mo = actualadd.getMonth() + 1;
		var yy = actualadd.getFullYear();

		var someFormattedDt = yy + '-' + mo + '-' + dt;
		document.getElementById('actual_enddate').value = someFormattedDt;
	}
</script>

<script>
	function deviate()
	{
	//alert("hi");
	var iTime = document.getElementById('actual_stdate').value;
	var oTime = document.getElementById('plan_stdate').value;

	let inTime = moment(iTime, 'YYYY-MM-DD');
	let outTime = moment(oTime, 'YYYY-MM-DD');

	let durate = moment.duration(inTime.diff(outTime));
	 
	//document.writeln("Time difference: ", duration.format("d [days], h [hrs], m [min]"));

	 let diff = durate.format("M [months] d [days]");

	document.getElementById('deviation').value = diff;
	
	}
</script>

				<?php
          if(isset($_GET['plan_id'])){ ?>


<div class="siteAdd">
          <div class="col-lg-12" style="border: 2px dashed darkgrey;padding: 10px;margin-bottom: 20px;">
            <div class="col-lg-2" id="site_name_block">
              <div class="form-group">
                <label for="site_name">Site Name</label>
                <select name="site_name[]" id="site_name" class="form-control" required>
                  <option value="">--------</option>
                </select>
              </div>
            </div>
            <div class="col-lg-2">
              <div class="form-group">
                <label for="quantity">Quantity</label>
                <input type="number" name="quantity[]" id="quantity" class="form-control" required>
              </div>
            </div>
            <div class="col-lg-2">  
              <div class="form-group"> 
                <label for="date">Date</label>
                <div class='input-group date' id='datetimepicker1'>
                  <input type="text" class="form-control" name="sitedate[]" id="sitedate" required>
                  <span class="input-group-addon">
                                  <span class="glyphicon glyphicon-calendar"></span>
                              </span>
                          </div>
              </div>
            </div> 
            <div class="col-lg-2" id="sub_work_block">
              <div class="form-group">
                <label for="sub_work">Sub Work</label>
                <select name="sub_work[]" id="sub_work" class="form-control" required onblur="add()">
                  <option value="">------</option>
                </select>
              </div>
            </div>
            <div class="col-lg-2">
              <div class="form-group">
                <label for="plan_stdate">Plan Start Date</label>
                <div class='input-group date' id='datetimepicker2'>
                  <input type="text" class="form-control" name="plan_stdate[]" id="plan_stdate" required onblur="return add();">
                  <span class="input-group-addon">
                                  <span class="glyphicon glyphicon-calendar"></span>
                              </span>
                          </div>
              </div>
            </div>

            <div id="adddays">
              <input type="hidden" name="daystoadd[]" id="daystoadd" class="form-control" value="10">
            </div>
            
            <div class="col-lg-2">
              <div class="form-group">
                <label for="plan_enddate">Plan End Date</label>
                <div class='input-group date' id='datetimepicker3'>
                  <input type="text" class="form-control" name="plan_enddate[]" id="plan_enddate" required readonly onblur="return add();">
                  <span class="input-group-addon">
                    <span class="glyphicon glyphicon-calendar"></span>
                  </span>
                </div>
              </div>
            </div>
            
            <?php 
              if(isset($_GET['unique'])){ ?>
            <div class="col-lg-2">
              <div class="form-group">
                <label for="actual_stdate">Actual Start Date</label>
                <input type="text" class="form-control datepicker" name="actual_stdate[]" id="actual_stdate">
              </div>
            </div>
            <div class="col-lg-2">
              <div class="form-group">
                <label for="actual_enddate">Actual End Date</label>
                <input type="text" class="form-control datepicker" name="actual_enddate[]" id="actual_enddate" onclick="addactual()">
              </div>
            </div>

            <div class="col-lg-2">
              <div class="form-group">
                <label for="deviation">Deviation</label>
                <input type="text" class="form-control" name="deviation[]" id="deviation" onclick="deviate()">
              </div>
            </div> <?php } ?>
            <div class="col-lg-2">
              <div class="form-group" id="site_in">
                <input type="hidden" class="form-control" name="site_incharge[]" id="site_incharge" readonly placeholder="Site Incharge">
              </div>
            </div>
          </div>    
        </div>


         <?php } 
        ?>

		
			<div class="fieldapp">
				
			</div>
			
<?php if(isset($_GET['plan_id'])){
	
	$idprj = $_GET['plan_id'];

	$findnew = mysqli_query($con, "SELECT x.* FROM `prj_site_assign` x, `prj_order` y WHERE x.`project_id` = y.`id` AND y.`project_name` = $idprj AND x.`status` = '1' ");

	$findsub = mysqli_query($con, "SELECT z.* FROM `prj_manpower_tow` z WHERE z.`project_id` = $idprj AND z.`status` = '1' ");
?>

<script>
	$(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".fieldapp"); //Fields wrapper
    var add_button      = $(".addv"); //Add button ID
   
    var x = 1; //initlal text box count
    var y = 10;
	
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
			
           $(wrapper).append('<div class="col-lg-12 append" style="border: 2px dashed darkgrey;padding: 10px;margin-bottom: 20px;"><div class="col-lg-2" id="site_name_block"><div class="form-group"><label for="site_name">Site Name</label><select name="site_name[]" id="site_name'+y+'" class="form-control" required><option value="">Select Site Name</option><?php while ($row = mysqli_fetch_object($findnew)){ echo '<option value="'.$row->id.'">' . $row->site_name .'</option>';} ?></select></div></div><div class="col-lg-2"><div class="form-group"><label for="quantity">Quantity</label><input type="number" name="quantity[]" id="quantity'+y+'" class="form-control" required></div></div><div class="col-lg-2"><div class="form-group"><label for="date">Date</label><div class="input-group date" id="datetimepicker1'+y+'"><input type="text" class="form-control" name="sitedate[]" id="sitedate'+y+'" required><span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span></div></div></div><div class="col-lg-2" id="sub_work_block"><div class="form-group"><label for="sub_work">Sub Work</label><select name="sub_work[]" id="sub_work'+y+'" class="form-control" required><option value="">Select Sub Work</option><?php while ($rows = mysqli_fetch_object($findsub)){ echo '<option value="'.$rows->id.'">' . $rows->type_of_work .'</option>';} ?></select></div></div><div class="col-lg-2"><div class="form-group"><label for="plan_stdate">Plan Start Date</label><div class="input-group date" id="datetimepicker2'+y+'"><input type="text" class="form-control" name="plan_stdate[]" id="plan_stdate'+y+'" required><span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span></div></div></div><div id="adddays"><input type="hidden" name="daystoadd[]" id="daystoadd'+y+'" class="form-control"></div><div class="col-lg-2"><div class="form-group"><label for="plan_enddate">Plan End Date</label><div class="input-group date" id="datetimepicker3'+y+'"><input type="text" class="form-control" name="plan_enddate[]" id="plan_enddate'+y+'" required readonly><span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span></div></div></div><?php if(isset($_GET["unique"])){ ?><div class="col-lg-2"><div class="form-group"><label for="actual_stdate">Actual Start Date</label><input type="text" class="form-control datepicker" name="actual_stdate[]" id="actual_stdate"></div></div><div class="col-lg-2"><div class="form-group"><label for="actual_enddate">Actual End Date</label><input type="text" class="form-control datepicker" name="actual_enddate[]" id="actual_enddate" onclick="addactual()"></div></div><div class="col-lg-2"><div class="form-group"><label for="deviation">Deviation</label><input type="text" class="form-control" name="deviation[]" id="deviation" onclick="deviate()"></div></div> <?php } ?><div class="col-lg-2"><div class="form-group" id="site_in"><input type="hidden" class="form-control" name="site_incharge[]" id="site_incharge'+y+'" readonly placeholder="Site Incharge"></div></div><div class="col-lg-2 remove_field"><br><button class="btn btn-danger btn-xs remove_field">X</button></div></div>'); //add input box
		  
		}else{
			alert('Maximum '+max_fields+' groups are allowed.');
		}
	
		// For Datepicker

		$('#datetimepicker1'+y).datetimepicker({ format:'YYYY-MM-DD'});
		$('#datetimepicker2'+y).datetimepicker({ format:'YYYY-MM-DD'});
		$('#datetimepicker3'+y).datetimepicker({ format:'YYYY-MM-DD'});
		// ---
			//alert(y); // 10
		// For Assigning Plan start date
		
		$('#sub_work'+y).on('click',function(){
			var z = y - 1;
			//alert('#sub_work'+z);
		//	alert('#plan_stdate'+y-1);
    		$('#plan_stdate'+z).val($('#sitedate'+z).val());
			//alert(y); // 11
			
			}); 
		
		//---
	//	alert(y); // 10

	$('#site_name'+y).change(function() { 
		var z = y - 1;
        var sub_id = $(this).val();
        var project_id = $("#project_name").val();
        if(sub_id != "") {
          $.ajax({
            url:"getsite_incharge.php",
            data:{s_id:sub_id, pid:project_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $('#site_incharge'+z).val(resp);
            }
          });
        } 
      });
		
		// For Days Count
		
		
	$('#sub_work'+y).change(function() { 
	var z = y - 1;
        var su_id = $(this).val();
        var project_id = $("#project_name").val();
        if(su_id != "") {
          $.ajax({
            url:"getadd.php",
            data:{s_id:su_id, pid:project_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
			  
             $('#daystoadd'+z).val(resp);
						  
            }
          });
        }  
      });

	
		
		
		//---
		
	//	alert(y); //10
		
		// For plan end w.r.t plan start date + no. of days
		
				
		$('#plan_enddate'+y).on('click',function(){
	//function add10(){
		//alert('#plan_enddate'+y);
			var z = y - 1;
		var tt = document.getElementById('plan_stdate'+z).value;
		var dayst = parseInt(document.getElementById('daystoadd'+z).value);
		var newdate = new Date(tt);

		newdate.setDate(newdate.getDate() + dayst);
				    
		var dd = newdate.getDate();
		//alert(dd);
		var mm = newdate.getMonth() + 1;
		var yy = newdate.getFullYear();

		var someFormattedDate = yy + '-' + mm + '-' + dd;
		document.getElementById('plan_enddate'+z).value = someFormattedDate;
//	}
		
	 });	
		
		//--
		
		y++;
    });
   
	    $(wrapper).on("click",".remove_field", function(e){ //user click on remove text
	        e.preventDefault(); 
			$(this).parent('.append').remove(); x--;
	    });
	});
</script>

			<div class="col-lg-5">
				<div class="form-group" id="addv"><br>
					<button id="addrem" class="btn btn-primary btn-xs addv">+</button>
				</div><br>
			</div>
<?php } ?>

			<!-- UPDATE SECTION -->

			<?php 
						
	if (isset($_GET['unique'])) { //COUNT SITE ASSIGN ROWS FOR UPDATE
		$uid = $_GET['unique'];
		$fetchs = mysqli_query($con,"SELECT x.*, y.`type_of_work`, y.`id` as subid, z.`site_name` as sname, z.`id` as siid, z.`site_incharge` FROM `prj_site_subwork` x, `prj_manpower_tow` y, `prj_site_assign` z WHERE x.`unique_id` = $uid AND x.`sub_work` = y.`id` AND x.`site_name` = z.`id` AND x.`status` = '1'");
																			
		$cnt_row = mysqli_num_rows($fetchs);
		
	}

	if (isset($_GET['unique'])){
		
$j = 0;	
		while($newfetch = mysqli_fetch_object($fetchs)){					
?>

<script>
    $(document).ready(function() {
      $("#project_name").change(function() { 
        var project_id = $(this).val();
        if(project_id != "") {
          $.ajax({
            url:"getsite.php",
            data:{p_id:project_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
            
              $("[id='site_name<?php echo $j; ?>']").html(resp);
           
            }
          });
        } else {
          $("[id='site_name<?php echo $j; ?>']").html("<option value=''>------- Select --------</option>");
        }
      });
    });
</script>

<script>
    $(document).ready(function() {
      $("#project_name").change(function() { 

        var project_id = $(this).val();
        if(project_id != "") {
          $.ajax({
            url:"getsubwork.php",
            data:{p_id:project_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("[id='sub_work<?php echo $j; ?>']").html(resp);
            }
          });
        } else {
          $("[id='sub_work<?php echo $j; ?>']").html("<option value=''>------- Select --------</option>");
        }
      });
    });
</script>

<script>
    $(document).ready(function() {
      //$("#plan_stdate<?php //echo $j; ?>").click(function() { 

        var su_id = $("#sub_work<?php echo $j; ?>").val();
        var project_id = $("#project_name").val();
        if(su_id != "") {
          $.ajax({
            url:"getnewadd.php",
            data:{subn_id:su_id, pid:project_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
			  
             $("#daystoadd<?php echo $j; ?>").val(resp);
			  
			  //$("#daystoadd<?php echo $j; ?>").attr("value",resp);
            }
          });
        }  
      //});
    });
</script>

<script>
    $(document).ready(function() {
        $("#plan_stdate<?php echo $j; ?>").focusin(function(){
    		$("#plan_stdate<?php echo $j; ?>").val($('#sitedate<?php echo $j; ?>').val());
		});
    });
</script>

<script>
   $(function () {
    $('#datetimepicker5<?php echo $j; ?>, #datetimepicker6<?php echo $j; ?>, #datetimepicker7<?php echo $j; ?>').datetimepicker({

      format:'YYYY-MM-DD',
    });
  });
</script>

<script>
    function adds<?php echo $j; ?>(){
		var tt = document.getElementById('plan_stdate<?php echo $j; ?>').value
		var dayst = parseInt(document.getElementById("daystoadd<?php echo $j; ?>").value);
		var newdate = new Date(tt);

		newdate.setDate(newdate.getDate() + dayst);
				    
		var dd = newdate.getDate();
		//alert(dd);
		var mm = newdate.getMonth() + 1;
		var y = newdate.getFullYear();

		var someFormattedDate = y + '-' + mm + '-' + dd;
		document.getElementById('plan_enddate<?php echo $j; ?>').value = someFormattedDate;
	}
</script>

<script>
    function addactuals<?php echo $j; ?>(){
		var news = document.getElementById('actual_stdate<?php echo $j; ?>').value
		var daysto = parseInt(document.getElementById("daystoadd<?php echo $j; ?>").value);
		var actualadd = new Date(news);

		actualadd.setDate(actualadd.getDate() + daysto);
				    
		var dt = actualadd.getDate();
		//alert(dd);
		var mo = actualadd.getMonth() + 1;
		var yy = actualadd.getFullYear();

		var someFormattedDt = yy + '-' + mo + '-' + dt;
		document.getElementById('actual_enddate<?php echo $j; ?>').value = someFormattedDt;
	}
</script>

<script>
	function deviates<?php echo $j; ?>()
	{
	//alert("hi");
	var iTime = document.getElementById('actual_stdate<?php echo $j; ?>').value;
	var oTime = document.getElementById('plan_stdate<?php echo $j; ?>').value;

	let inTime = moment(iTime, 'YYYY-MM-DD');
	let outTime = moment(oTime, 'YYYY-MM-DD');

	let durate = moment.duration(inTime.diff(outTime));
	 
	//document.writeln("Time difference: ", duration.format("d [days], h [hrs], m [min]"));

	 let diff = durate.format("M [months] d [days]");

	document.getElementById('deviation<?php echo $j; ?>').value = diff;
	
	}
</script>

				<div class="col-lg-12" style="border: 2px dashed darkgrey;padding: 20px;margin-bottom: 20px;">
					<div class="col-lg-2" id="site_name_block">
						<div class="form-group">
							<label for="site_name">Site Name</label>
							<select name="site_name[]" id="site_name<?php echo $j; ?>" class="form-control" required readonly>

								<?php
									
									echo '<option value="'. $newfetch->siid . '">' . $newfetch->sname .'</option>';
								?>

								<option value="">--------</option>
							</select>
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="quantity">Quantity</label>
							<input type="number" name="quantity[]" id="quantity<?php echo $j; ?>" class="form-control" required value="<?php if(isset($_GET['unique'])){ echo $newfetch->quantity;} ?>">
						</div>
					</div>
					<div class="col-lg-2">	
						<div class="form-group"> 
							<label for="date">Date</label>
							<div class='input-group date' id='datetimepicker5<?php echo $j; ?>'>
								<input type="text" class="form-control" name="sitedate[]" id="sitedate<?php echo $j; ?>" required value="<?php if(isset($_GET['unique'])){echo $newfetch->sitedate;} ?>">
								<span class="input-group-addon">
	                          		<span class="glyphicon glyphicon-calendar"></span>
	                        	</span>
                    		</div>
						</div>
					</div> 
					<div class="col-lg-2" id="sub_work_block">
						<div class="form-group">
							<label for="sub_work">Sub Work</label>
							<select name="sub_work[]" id="sub_work<?php echo $j; ?>" class="form-control" required readonly>

								<?php
									
									echo '<option value="'. $newfetch->subid . '">' . $newfetch->type_of_work .'</option>';
								?>

								<option value="">------</option>
							</select>
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="plan_stdate">Plan Start Date</label>
							<div class='input-group date' id='datetimepicker6<?php echo $j; ?>'>
								<input type="text" class="form-control" name="plan_stdate[]" id="plan_stdate<?php echo $j; ?>" required value="<?php if(isset($_GET['unique'])){echo $newfetch->plan_stdate;} ?>" onblur="adds<?php echo $j; ?>()">
								<span class="input-group-addon">
	                          		<span class="glyphicon glyphicon-calendar"></span>
	                        	</span>
                    		</div>
						</div>
					</div>

					<div id="adddays<?php echo $j; ?>">
						<input type="hidden" name="daystoadd[]" id="daystoadd<?php echo $j; ?>" class="form-control">
					</div>
					
					<div class="col-lg-2">
						<div class="form-group">
							<label for="plan_enddate">Plan End Date</label>
							<input type="text" class="form-control datepicker" name="plan_enddate[]" id="plan_enddate<?php echo $j; ?>" required value="<?php if(isset($_GET['unique'])){echo $newfetch->plan_enddate;} ?>" readonly>
						</div>
					</div>

					<div class="col-lg-3">
						<div class="form-group">
							<label for="plan_enddate">Reason For Plan Change</label>
							<textarea name="reason[]" id="reason<?php echo $j; ?>" class="form-control" placeholder="Enter the Reason"><?php if(isset($_GET['unique'])){echo $newfetch->reason;} ?></textarea>
						</div>
					</div>

					<div class="col-lg-2">
						<div class="form-group">
							<label for="actual_stdate">Actual Start Date</label>
							<div class='input-group date' id='datetimepicker7<?php echo $j; ?>'>
								<input type="text" class="form-control" name="actual_stdate[]" id="actual_stdate<?php echo $j; ?>" required onblur="addactuals<?php echo $j; ?>()" value="<?php if(isset($_GET['unique'])){echo $newfetch->actual_stdate;} ?>">
								<span class="input-group-addon">
	                          		<span class="glyphicon glyphicon-calendar"></span>
	                        	</span>
                    		</div>
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group">
							<label for="actual_enddate">Actual End Date</label>
							<input type="text" class="form-control datepicker" name="actual_enddate[]" id="actual_enddate<?php echo $j; ?>" value="<?php if(isset($_GET['unique'])){echo $newfetch->actual_enddate;} ?>">
						</div>
					</div>

					<div class="col-lg-2">
						<div class="form-group">
							<label for="deviation">Deviation</label>
							<input type="text" class="form-control" name="deviation[]" id="deviation<?php echo $j; ?>" onclick="deviates<?php echo $j; ?>()" value="<?php if(isset($_GET['unique'])){echo $newfetch->deviation;} ?>">
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group" id="reasonold<?php echo $j; ?>">
							<input type="hidden" class="form-control" name="reasonold[]" id="reasonold<?php echo $j; ?>" readonly value="<?php if(isset($_GET['unique'])){echo $newfetch->reason;} ?>">
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group" id="site_in<?php echo $j; ?>">
							<input type="hidden" class="form-control" name="site_incharge[]" id="site_incharge<?php echo $j; ?>" readonly placeholder="Site Incharge" value="<?php if(isset($_GET['unique'])){echo $newfetch->site_incharge;} ?>">
						</div>
					</div>
				</div>

<?php 
	if(isset($_POST['uppprsbmt'])) {

		$start = $newfetch->plan_stdate; 
		$end =  $newfetch->plan_enddate;
		$reason = $newfetch->reason;
		$sitename = $newfetch->site_name;
		$subname = $newfetch->sub_work; 			
		$unique_id = $_GET['unique'];
						
		$newquery = mysqli_query($con, "INSERT INTO `prj_site_plandate` (`unique_id`, `site_name`, `sub_work`, `plan_stdate`, `plan_enddate`, `reason`)VALUES ('$unique_id', '$sitename', '$subname', '$start', '$end', '$reason')");

		if($newquery){
		
		$delete1 = mysqli_query($con, "DELETE FROM `prj_site_subwork` WHERE `unique_id` = '$_GET[unique]'");

		$num_results = count($_POST['site_name']);
		for($i = 0; $i < $num_results;  $i++){

			$unique_id = $_GET['unique'];
			$site_name = mysqli_real_escape_string($con, $_POST['site_name'][$i]);
	        $quantity = $_POST['quantity'][$i];
			$sitedate = $_POST['sitedate'][$i];
			$sub_work = $_POST['sub_work'][$i];
			$plan_stdate = $_POST['plan_stdate'][$i];
			$plan_enddate = $_POST['plan_enddate'][$i];
			$reason = $_POST['reason'][$i];
			$actual_stdate = $_POST['actual_stdate'][$i];
			$actual_enddate = $_POST['actual_enddate'][$i];
			$deviation = $_POST['deviation'][$i];
			$site_incharge = $_POST['site_incharge'][$i];
			$created_on = date('Y-m-d H:i:s');

			$new_query = "INSERT INTO `prj_site_subwork` (`site_name`,`sub_work`, `quantity`, `sitedate`, `plan_stdate`, `plan_enddate`, `reason`, `actual_stdate`, `actual_enddate`, `deviation`, `site_incharge`, `created_on`, `status`, `unique_id`) 
			VALUES ('$site_name','$sub_work', '$quantity', '$sitedate', '$plan_stdate', '$plan_enddate', '$reason', '$actual_stdate', '$actual_enddate', '$deviation', '$site_incharge', '$created_on', '1', '$unique_id')";

	    	$new_sql = mysqli_query($con, $new_query);
	    }
		}

		if($new_sql){
			$msg="Site Planning Updated Successfully.";
		}
	}
?>

				<?php $j++; } } ?>

				<!-- UPDATE SECTION END -->

				<div class="col-lg-12">
				   <input type="submit" name="<?php if(isset($_GET['unique'])){echo "uppprsbmt";}else{echo "pprsbmt";} ?>" id="pprsbmt"
				   value="<?php if(isset($_GET['unique'])){echo "UPDATE";}else{echo "SUBMIT";} ?>" class="btn btn-success mr-2" class="btn btn-success mr-2" style="float:right;">
				</div>                              
			</form>
				<p style="padding-top:20px;">&nbsp;</p>
							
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

<!-- <script>
	$(document).ready(function(){
  $("#addDays").click(function(event){
    event.preventDefault();
  });
});
</script>  -->

    </body>
</html>
