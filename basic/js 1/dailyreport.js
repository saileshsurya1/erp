<script>
		    $(document).ready(function() {
		      $("#project_name").change(function() { 
		        var project_id = $(this).val();
		        // var url = "daily_progress_report.php";
		        //   	window.location.href.replace(/\?.*/g,'').replace(/\/$/g,'');
        		// 	history.replaceState({},'',url+'?id='+project_id);
		        if(project_id != "") {
		          $.ajax({
		           url:"getdistrict.php", 
		            data:{p_id:project_id},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#did").html(resp);
		            }
		          });
		        } else {
		          $("#did").html("<p>NO RECORDS FOUND</p>");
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
		           url:"getblocknew.php", 
		            data:{p_id:project_id},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#bid").html(resp);
		            }
		          });
		        } else {
		          $("#bid").html("<p>NO RECORDS FOUND</p>");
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
		            url:"getgpanchayatnew.php",
		            data:{p_id:project_id},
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
      $("#project_name").change(function() { 
        var project_id = $(this).val();
        if(project_id != "") {
          $.ajax({
            url:"getvillage.php",
            data:{p_id:project_id},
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
      $("#project_name").change(function() { 
        var project_id = $(this).val();
        if(project_id != "") {
          $.ajax({
            url:"gethabitat.php",
            data:{p_id:project_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#habitat").html(resp);
            }
          });
        } else {
          $("#habitat").html("<option value=''>------- Select --------</option>");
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
            url:"getsite.php",
            data:{p_id:project_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#site_name").html(resp);
            }
          });
        } else {
          $("#site_name").html("<option value=''>------- Select --------</option>");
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
              $("#sub_work").html(resp);
            }
          });
        } else {
          $("#sub_work").html("<option value=''>------- Select --------</option>");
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
            url:"getvendor.php",
            data:{p_id:project_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#vendor_name").html(resp);
            }
          });
        } else {
          $("#vendor_name").html("<option value=''>------- Select --------</option>");
        }
      });
    });
</script>
<script>
    $(document).ready(function() {

      $("#sub_work").change(function() { 

      	var sub_id = $(this).val();
      	var url = "daily_progress_report.php";

		window.location.href.replace(/\?.*/g,'').replace(/\/$/g,'');
       	history.replaceState({},'',url+'?id='+sub_id);
       // alert(sub_id);
        if(sub_id != "") {
          $.ajax({
            url:"getmaterial.php",
            data:{s_id:sub_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#material").html(resp);
            }
          });
        } else {
          $("#material").html("<option value=''>------- Select --------</option>");
        }
      });
    });
</script>


	<?php 
	if(isset($_GET['id']))  {
	    $id = $_GET['id'];                 
	                          
	    $sql_fetchs = mysqli_query($con,"SELECT x.*,y.* FROM `tbl_material_info` x , `tbl_material` y WHERE x.sub_work = $id AND x.material_name = y.id AND x.status='1'");
	        
	        }
	    ?>
 <script>
	$(document).ready(function() {
    var max_field      = 10; //Maximum input boxes allowed
    var wrap         = $(".fieldGroup"); //Fields wrapper
    var add_material      = $(".add"); //Add button ID
   
    var y = 1; //initlal text box count
    $(add_material).click(function(f){ //on add input button click
        f.preventDefault();
        if(y < max_field){ //max input box allowed
            y++; //text box increment
			
			$(wrap).append('<div class="col-lg-12 fieldGroup newappend"><div class="col-lg-2" id="material"><div class="form-group"><label for="mname">Material Name</label><select name="mname[]" id="mname" class="form-control"><option value="">Select Material Name</option><?php while ($row = mysqli_fetch_array($sql_fetchs)) { echo '<option value="' . $row['material_name'] .'">' . $row['material_name'].'</option>';} ?></select></div></div><div class="col-lg-2" id="material"><div class="form-group"><label for="mat_qty">Quantity</label><input type="text" name="mat_qty[]" id="mat_qty" class="form-control"></div></div><div class="col-lg-2 remove"><br><div class="form-group" id="remove"><button id="addrem" class="btn btn-danger remove">Remove</button></div></div></div>');
		  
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
	// Form Validation
	$(document).ready(function(){
		
	$("#dailysbmt").click(function(){
		
	var project_name = $("#project_name").val();
	var site_name = $("#site_name").val();
	var sub_work = $("#sub_work").val();
	var vendor_name = $("#vendor_name").val();
	var activity = $("#activity").val();
	var work_value = $("#work_value").val();
	var site_pic = $("#site_pic").val();
	var mname = $("#mname").val();
	var mat_qty = $("#mat_qty").val();
	

	//sDate = new Date(sdate); // For validating which date is greater than.
	//cDate = new Date(cdate); // For validating which date is greater than.

	// Checking for Blank Fields.

	if( project_name ==''){
	$('#project_name').css("border","2px solid #ec1313");
	alert("Select Project Name");
	$('#project_name').focus();
	return false;
	}
	else if( site_name ==''){
	$('#project_name').css("border","1px solid #D3D3D3");

	$('#site_name').css("border","2px solid #ec1313");
	alert("Select Site Name");
	$('#site_name').focus();
	return false;
	}
	else if( sub_work ==''){
	$('#project_name,#site_name').css("border","1px solid #D3D3D3");

	$('#sub_work').css("border","2px solid #ec1313");
	alert("Select Sub Work");
	$('#sub_work').focus();
	return false;
	}
	else if( vendor_name ==''){
	$('#project_name,#site_name,#sub_work').css("border","1px solid #D3D3D3");

	$('#vendor_name').css("border","2px solid #ec1313");
	alert("Select Vendor Name");
	$('#vendor_name').focus();
	return false;
	}
	else if( activity ==''){
	$('#project_name,#site_name,#sub_work,#vendor_name').css("border","1px solid #D3D3D3");

	$('#activity').css("border","2px solid #ec1313");
	alert("Select Activity");
	$('#activity').focus();
	return false;
	}
	else if( work_value ==''){
	$('#project_name,#site_name,#sub_work,#vendor_name,#activity').css("border","1px solid #D3D3D3");

	$('#work_value').css("border","2px solid #ec1313");
	alert("Enter Value");
	$('#work_value').focus();
	return false;
	}
	else if( site_pic ==''){
	$('#project_name,#site_name,#sub_work,#vendor_name,#activity,#work_value').css("border","1px solid #D3D3D3");

	$('#site_pic').css("border","2px solid #ec1313");
	alert("Select Site Pic");
	$('#site_pic').focus();
	return false;
	}
	else if( mname ==''){
	$('#project_name,#site_name,#sub_work,#vendor_name,#activity,#work_value,#site_pic').css("border","1px solid #D3D3D3");

	$('#mname').css("border","2px solid #ec1313");
	alert("Select Material Name");
	$('#mname').focus();
	return false;
	}
	else if( mat_qty ==''){
	$('#project_name,#site_name,#sub_work,#vendor_name,#activity,#work_value,#site_pic,#mname').css("border","1px solid #D3D3D3");

	$('#mat_qty').css("border","2px solid #ec1313");
	alert("Enter Quantity");
	$('#mat_qty').focus();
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
</script>