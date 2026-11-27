<?php require_once('../auth.php'); ?>
<?php require_once('../config.php');?>

<!DOCTYPE html>
<html lang="en">
	<head>
	    <meta charset="utf-8">
	    <meta http-equiv="X-UA-Compatible" content="IE=edge">
	    <meta name="viewport" content="width=device-width, initial-scale=1">

	    <title>Finance Report : Suryam Group</title>

	    <!-- Bootstrap Core CSS -->
	    <link href="../css/bootstrap.min.css" rel="stylesheet">

	    <!-- MetisMenu CSS -->
	    <link href="../css/metisMenu.min.css" rel="stylesheet">

	    <!-- Timeline CSS -->
	    <link href="../css/timeline.css" rel="stylesheet">

	    <!-- Morris Charts CSS -->
	    <link href="../css/morris.css" rel="stylesheet">

	    <!-- Custom Fonts -->
	    <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

	    <!-- jQuery -->
	    <script src="../js/jquery.min.js"></script>
	    <!-- Bootstrap Core JavaScript -->
	    <script src="../js/bootstrap.min.js"></script>
			
		<link rel="shortcut icon" href="../images/favicon.png">
	    <!--Clock-->
	    <script src="../js/clock.js" type="text/javascript"></script>
	    <!--//Clock-->
		<!-- jQuery -->

	    <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

	    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
		<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
		
		<!-- Custom CSS -->
	    <link href="../css/startmin.css" rel="stylesheet">

	    <!-- date picker -->
	    <link href="https://code.jquery.com/ui/1.10.4/themes/ui-lightness/jquery-ui.css" rel="stylesheet">
	    <script src="https://code.jquery.com/ui/1.10.4/jquery-ui.js"></script>
	    <!-- date picker -->

	    <style type="text/css">
	    	ul.nav-justified>li{border: 1px solid #a4c1da;border-collapse: collapse;}
	    	ul.nav-justified>li.active{border: 1px solid #a4c1da;border-collapse: collapse;background-color: #c4e4ff;}
	    	ul.nav-justified>li.active>a{border: none !important;background-color: #c4e4ff;}
	    	.nav-tabs.nav-justified>li>a{border: none;}
	    	.nav>li>a:focus, .nav>li>a:hover, .nav>li.active>a:focus, .nav>li.active>a:hover {
	    	    text-decoration: none;
	    	    background-color: #c4e4ff;
	    	}

	    	.nav-tabs.nav-justified>li>a {
	    	    border-radius: 0px 0px 0 0;
	    	}
	    	.alright{text-align: right;}

	    	body{font-size: 12px;}

	    	.dtt2 {
    	      	z-index: 1600 !important; /* has to be larger than 1050 */
    	    }

    	    /*button, input, optgroup, select, textarea {
    	        color: dimgray;
    	    }*/

    	    input, select {
    	        color: dimgray;
    	    }
	    </style>
	</head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
            	<div class="row">
            		<div class="col-lg-12">
            			<h4 class="page-header">Sales Report</h4>
            		</div>
            	</div>
				<div class="row">
                    <div class="col-lg-6">
						<span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while assigning the form.</span>
                    </div>
                    <div class="col-lg-6">
						<div class="col-lg-4" align="right">
							<input type="date" name="" id="fromdate" class="form-control" placeholder="From Date"/>
						</div>
						<div class="col-lg-4" align="right">
							<input type="date" name="" id="todate" class="form-control" placeholder="To Date" value=""/>
						</div>
						<div class="col-lg-1" align="right">
							<button onclick="return getTableValue()" id="date_checker" class="btn btn-primary" style="font-weight:600">Check</button>
						</div>
                    </div>
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
	                	<div class="col-lg-12">
							<div class="panel panel-default">
								<div class="panel-heading" style="padding-bottom:0px;">
									<div class="row" style="margin-bottom: 10px;">
										<div class="col-lg-6">
											<div class="col-lg-3" style="padding-left:0px;">
												<?php
													$sql = "SELECT id,organisation FROM prj_organisation";
													$res = mysqli_query($con,$sql);
												?>
												<select name="org" id="org" class="form-control" onchange="getprojectname(this.value);">
													<option value="">Select organization</option>
													<?php
														while ($fetch_org = mysqli_fetch_object($res)) 
														{
															?>
																<option value="<?php echo $fetch_org->id;?>"><?php echo $fetch_org->organisation;?></option>
															<?php
														}
													?>									
												</select>
											</div>
											<div class="col-lg-3"  id="projectdiv" style="padding-left:0px;">
												<select id="project" class="form-control" onchange="getSubproject(this.value);">
													<option value="">No Project</option>
												</select>
											</div>
											<div class="col-lg-3"  id="subprojectdiv" style="padding-left:0px;">
												<select id="subproject" class="form-control" onchange="return getTableValue();">
													<option value="">No Sub Project</option>
												</select>
											</div>
											<div class="col-lg-3"  id="billtype" style="padding-left:0px;">
												<select name="bill_type" id="bill_type" class="form-control" onchange="return getTableValue();">
													<option value="">SELECT Bill Type</option>
													<option value="1">Work</option>
													<option value="2">Supply</option>
													<option value="3">Trial run</option>
													<option value="4">CMC</option>
												</select>
											</div>
										</div>
										<div class="col-lg-6" id="downloadiv" style="padding:0px;">
											<div class="col-lg-2" align="right">
												<a  href="javascript:void(0);" class="btn btn-primary" style="font-weight:600" onclick="downloadExcelPrint('excel')">Excel</a>
											</div>
											<div class="col-lg-2" align="right">
												<form action="salesreportPDFdownload.php" method="post">
													<input type="hidden" name="pdf_fromdate">
													<input type="hidden" name="pdf_todate">
													<input type="hidden" name="organisation_id">
													<input type="hidden" name="pdf_project">
													<input type="hidden" name="pdf_subproject">
													<input type="hidden" name="pdf_billtype">
													<button type="submit" class="btn btn-warning"  style="font-weight:600;">PDF</button>
												</form>
											</div>
											<div class="col-lg-2" align="right">
												<button onclick="downloadExcelPrint('print')" class="btn btn-primary" style="font-weight:600">Print</button>
											</div>
										</div>	
									</div>
								</div>
								<div class="panel-body">
									<div class="panel panel-info" >
										<input type="hidden" name="" id="row_report">
										<table class="table table-hover table-bordered" id="table_salesreport" width="100%" style="overflow: scroll;display: block;">
											<thead>
												<tr class="info">
													<th>S/N</th>
													<th>Organisation</th>
													<th>Date</th>
													<th>Invoice No.</th>
													<th>Party Name</th>
													<th>PAN No.</th>
													<th>GSTIN</th>
													<th>Bill Type</th>
													<th>Project</th>
													<th>Sub Project</th>
													<th>Basic Value</th>
													<th>CGST Amount</th>
													<th>SGST Amount</th>
													<th>IGST Amount</th>
													<th>Total Tax</th>
													<th>Total Value</th>
													<th>Action</th>
												</tr>
											</thead>
											<tbody id="salesreport_table">
												
											</tbody>
	 										<!--<tbody id="cmcreporttable">
												
											</tbody> -->
										</table>
									</div>
								</div>
							</div>
						</div>
					
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        	<?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

        <script type="text/javascript">
        	$(document).ready(function () {
        		getTableValue();
        		// getCmcTableValue();
		  	});

        	function getprojectname(org_id)
        	{
        		// alert(org_id);
    			let projecthtml='';

			 	$.ajax({
		          url:"get_project_org.php",
		          data:{orgid:org_id},
		          dataType: "json",
		          type:'POST',
  		          beforeSend: function() {
		          	//alert(this.data);return false;
		          },
		          success:function(data) 
		          {
		            $.each(data.arr_project_all, function() 
				    {
			            if(this.nody == "1")
			            {
							projecthtml+='<option value="'+this.projectid+'">'+this.projectname+'</option>';
			            }

			            if(this.nody == "0")
			            {
			              	projecthtml+='<option value="">No Data Found...</option>';
			            }

			            $('#projectdiv #project').html('<option value="">--Select Project--</option>'+projecthtml); 

			            $('#subproject').html('<option value="">No Sub Project</option>');
				    });

            		getTableValue();
				  }
			    });
        	}

        	function getSubproject(prj_id)
        	{
        		 // alert(prj_id);
    			let subprojecthtml='';
		 		$.ajax({
		          url:"load_sub_project.php",
		          data:{prjid:prj_id},
		          dataType: "json",
		          type:'POST',
		          success:function(data) 
		          {
		            $.each(data.arr_subproj_all, function() 
				    {
			            if(this.nody == "1")
			            {
							subprojecthtml+='<option value="'+this.subproj_id+'">'+this.subproj_name+'</option>';
			            }

			            if(this.nody == "0" )
			            {
			              	subprojecthtml+='<option value="">No Sub Project Found..</option>';
			            }

			            $('#subprojectdiv #subproject').html('<option value="">--Select Sub Project--</option>'+subprojecthtml);
				    });

            		getTableValue();
				  }
		       });
        	}

        	function getTableValue()
        	{
    			var organization=$('#org').val(), project=$('#project').val(), subproject=$('#subproject').val(), billtype=$('#bill_type').val(), fromdate=$('#fromdate').val(), todate=$('#todate').val(), i=0;
    			// alert(organization);

		 		$.ajax({
		          url:"ajax_salesreport_table.php",
		          data:{organ_id:organization, project_id:project, subproject_id:subproject, bill_type:billtype, from_date:fromdate, to_date:todate},
		          dataType: "html",
		          type:'POST',
		          beforeSend: function() {

		          },
		          success:function(data) 
		          {
				    $('#salesreport_table').html(data);

				    //for form pdf download
				    $('input[name="pdf_fromdate"]').val(fromdate);
				    $('input[name="pdf_todate"]').val(todate);
				    $('input[name="organisation_id"]').val(organization);
				    $('input[name="pdf_project"]').val(project);
				    $('input[name="pdf_subproject"]').val(subproject);
				    $('input[name="pdf_billtype"]').val(billtype);
				  }
		      	});
        	}


        	function downloadExcelPrint(getval)
        	{
    			var organization=$('#org').val(), project=$('#project').val(), subproject=$('#subproject').val(), billtype=$('#bill_type').val(), fromdate=$('#fromdate').val(), todate=$('#todate').val(), i=0;
    			// alert(organization);
	           $.ajax({
				    type: "POST",
				    url: "downloadExcelPrint.php",
				    data:{organ_id:organization, project_id:project, subproject_id:subproject, bill_type:billtype, from_date:fromdate, to_date:todate, getvaltype:getval},
				    success: function (result) 
				    {
				    	if (getval=='excel') 
				    	{
				    		// window.open('data:application/vnd.ms-excel,' +  encodeURIComponent(result));
				    		var a = document.createElement('a');
		    		        var data_type = "data:application/vnd.ms-excel,"+  encodeURIComponent(result);
					        a.href = data_type;
					        a.download = "Sales Report.xls";
					        a.click();
				    	}

				    	/*if (getval=='pdf') 
				    	{
				    		var blob = new Blob([result], { type: 'application/pdf' });
							var a = document.createElement('a');
							a.href = window.URL.createObjectURL(blob);
							a.download = 'salesreport.pdf';
							a.click();
							window.URL.revokeObjectURL(blob.data);
							window.open();
				    	}*/

				    	if (getval=='print')
				    	{
	    			        var hdng="Sales Report";      

					        var divToPrint=document.getElementById('table_salesreport'); 
					        var newWin=window.open('', '_blank', 'width=300,height=300');
					        newWin.document.open();
					        newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;width: 100%;} .noprint, .dataTables_length, .dataTables_filter, .dataTables_paginate, .dataTables_info{display:none;}</style><body onload="window.print()"><table width="100%" class="table table-hover table-bordered"><tr><td align="center"><strong>'+hdng+'</strong></td></tr></table>'+result+'</body></html>');
					        newWin.document.close();
				    	}
				    }
				});
        	}
        </script>

        <script type="text/javascript">
		    $('#date_checker').click(function(e){ 
		        e.preventDefault();
		        let fromdate=$('#fromdate').val(), todate=$('#todate').val(), error=0;
		        if (fromdate=='') 
		        {
		        	error += 1;
			  		$( "#fromdate" ).css('border','1px solid red');	        
			  	}
			  	else
			  	{
			  		$( "#fromdate" ).css('border','1px solid green');	
			  	}

		        if (todate=='') 
		        {
		        	error += 1;
			  		$( "#todate" ).css('border','1px solid red');	        
			  	}
			  	else
			  	{
			  		$( "#todate" ).css('border','1px solid green');	
			  	}

		        if(error > 0)
		      	{
		        	return false; 
		      	}
		    });
    	</script>

    </body>
</html>

<style type="text/css">
	table tr th
	{
		font-size: 11px;
	}
	table tr td
	{
		font-size: 10px;
	}
</style>