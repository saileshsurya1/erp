<?php require_once('../auth.php'); ?>
<?php require_once('../config.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
?>
<?php
  if(isset($_REQUEST['submit']))
  {
    $date_followup = $_REQUEST['date_followup'];
    $location = $_REQUEST['location'];
    $file_arrival = $_REQUEST['file_arrival'];
    //$aging = $_REQUEST['aging'];
    $unique = date("YmdHis");
    $t_date = date('Y-m-d');
    $bill_approve_id = $_REQUEST['bill_approve_id'];

    

    $sql_folowup = mysqli_query($con,"INSERT INTO coll_cmc_bill_followup(tdate,next_followup,location,arrival_date,unique_id,bill_approve_id)VALUES('$date_followup','$t_date','$location','$file_arrival','$unique','$bill_approve_id')");

    $bill_sql=mysqli_query($con,"SELECT * FROM coll_cmc_billprint WHERE id='$bill_approve_id' AND followup_date!='' AND followup_date<='$file_arrival'");
    $bill_num=mysqli_num_rows($bill_sql);
    if($bill_num==0){
    $sql_bill = mysqli_query($con,"UPDATE coll_cmc_billprint SET followup_date='$t_date' WHERE id='$bill_approve_id'");
	}

    if($sql_folowup){
      $msg = "CMC Collection Followup Sucessfuly Done";
      echo "<script>window.location.href = 'bill_followup_cmc.php?msg=$msg'</script>";
	  	}else{
	      $msg="Network Error... Kindly Try Again.";
	      echo "<script>window.location.href = 'bill_followup_cmc.php?msg=$msg'</script>";
	    }

  }

  if(isset($_REQUEST['cmc_insert']))
  {
    $file_followup = $_REQUEST['file_followup'];
    $followup_id = $_REQUEST['followup_id'];
    
    $remark = $_REQUEST['remark'];
    $sts = $_REQUEST['sts'];
    $action_taken = $_REQUEST['action_taken'];
    $t_date = date('Y-m-d');
    $unique = date("YmdHis");
    //echo "INSERT INTO coll_cmc_bill_followup_clear(followup_id,tdate,followup_date,remark,action_taken)VALUES('$followup_id','$t_date','$file_followup','$remark','$action_taken')";exit;
    if($sts==1){
    $sql_folowup = mysqli_query($con,"INSERT INTO coll_cmc_bill_followup_clear(followup_id,t_date,followup_date,remark,action_taken)VALUES('$followup_id','$t_date','$file_followup','$remark','$action_taken')");	
	}else{
	$sql_folowup = mysqli_query($con,"INSERT INTO coll_cmc_bill_followup_clear(followup_id,t_date,clear_date,followup_date,remark,action_taken)VALUES('$followup_id','$t_date','$file_followup','$file_followup','$remark','$action_taken')");	
	}

    

	$sql_folowup1 = mysqli_query($con,"UPDATE coll_cmc_bill_followup SET next_followup='$file_followup' WHERE id='$followup_id'");

    $bill_id = $_REQUEST['bill_id'];

    

	$sql_bill = mysqli_query($con,"UPDATE coll_cmc_billprint SET followup_date='$file_followup' WHERE id='$bill_id'");

	if(isset($_POST['location1'])){
		$location = $_REQUEST['location1'];
		$t1 = $_REQUEST['t1'];
		
		$sql_folowup1 = mysqli_query($con,"INSERT INTO coll_cmc_bill_followup(tdate,next_followup,location,arrival_date,unique_id,bill_approve_id)VALUES('$t_date','$file_followup','$location','$file_followup','$unique','$bill_id')");
	}
	

    if($sql_folowup){
      $msg = "Followup Sucessfuly Done";
      echo "<script>window.location.href = 'bill_followup_cmc.php?msg=$msg'</script>";
    }else{
      $msg="Network Error... Kindly Try Again.";
      echo "<script>window.location.href = 'bill_followup_cmc.php?msg=$msg'</script>";
    }

  }
 ?>

<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>CMC BILL FOLLOWUP : Suryam Group</title>
      <!-- Bootstrap Core CSS -->
      <link href="../css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../css/timeline.css" rel="stylesheet">
      <!-- Custom CSS -->
      <link href="../css/startmin.css" rel="stylesheet">
    
      <!-- Morris Charts CSS -->
      <link href="../css/morris.css" rel="stylesheet">
      <!-- Custom Fonts -->
      <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
      <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
      <![endif]-->
      <!-- jQuery -->
      <script src="../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="../images/favicon.png" />
      <!-- Calendar Date Picker-->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <!--    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script> -->
      <!-- select2 -->
	  <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
	  <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
	  <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
	  <!-- select2 -->
      <!-- //Calendar -->
      <!-- Used For Auto Typing Search -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
      <!-- // Used For Auto Typing Search-->
      <script type="text/javascript" charset="utf8" src="//cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

      <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">		
      
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script>
         $(document).ready(function() { 
           startclock ();
         })
      </script>
      <!-- <script>
         $(document).ready(function() { 
         
         $('#collection_exe').chosen();
         $('#proj').chosen();
         $('#billing_from').chosen();
         
         });
         </script> -->
      

<style>
     @import url(https://fonts.googleapis.com/css?family=Lato:400,900,700,300);
  .heading4{font-size:18px;font-weight:400;font-family:'Lato', sans-serif;color:#111111;margin:0px 0px 5px 0px;}
  .heading1{font-size:30px;line-height:20px;font-family:'Lato', sans-serif;text-transform:uppercase;color:#1b2834;font-weight:900;}
  .content-quality{float:left;width:193px;}
  .content-quality p{margin-left:10px;font-family:'Open Sans', sans-serif;font-size:14px;font-weight:600;line-height:17px;}
  .content-quality p span{display:block;}
  .tabtop li a{font-family:'Lato', sans-serif;font-weight:700;color:#1b2834;border-radius:0px;margin-right:22.008px;border:1px solid #ebebeb !important;}
  .tabtop .active a:before{content:"";position:absolute;top:15px;left:82px;color:#e31837;font-size:30px;}
  .tabtop li a:hover{color:#e31837 !important;text-decoration:none;}
  .tabtop .active a:hover{color:#fff !important;}
  .tabtop .active a{background-color:#e31837 !important;color:#FFF !important;}
  .margin-tops{margin-top:30px;}
  .tabtop li a:last-child{padding:10px 22px;}
  .thbada{padding:10px 28px !important;}
  section p{font-family:'Lato', sans-serif;}
  .margin-tops4{margin-top:20px;}
  .tabsetting{border-top:5px solid #ebebeb;padding-top:6px;}
  .services{background-color:#d4d4d4;min-height:710px;padding:65px 0 27px 0;}
  .services a:hover{color:#000;}
  .services h1{margin-top:0px !important;}
  .heading-container p{font-family:'Lato', sans-serif;text-align:center;font-size:16px !important;text-transform:uppercase;}
</style>
<script type="text/javascript">
function Validate(val,a,z){
	//alert("#file_followup"+z+a+val);
	//var insert = $("#insert"+a+val).val();
	var file_followup = $(".file_followup"+z+a+val).val();
	var remark = $("#remark"+z+a+val).val();
	var action_taken = $("#action_taken"+z+a+val).val();

	var flwup_date = $("#flwup_date"+z+a+val).val();
	var arvl_date = $("#arvl_date"+z+a+val).val();

	//alert(file_followup);
	if(file_followup==""){
		alert("Please enter Next followup OR Clear Date!");
			return false;
	}
	if(remark==""){
		alert("Please enter Remark!");
			return false;
	}
	if(action_taken==""){
		alert("Please enter Action Taken!");
			return false;
	}
}
</script>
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
				<h4 class="page-header">CMC Bill Followup</h4>

				</div>
				<!-- /.col-lg-12 --><?php if(isset($_GET['msg'])) { echo $_GET['msg']; } ?>
			</div>
         
                <!-- /.row -->
            <div class="row">
                <!-- Body Starts Here -->    
				<div class="col-lg-12">
                    <div class="panel panel-default">
                            
                        <div class="panel-body">
                            <div class="col-lg-12">
   	<section class="home-content-top">

    <!--our-quality-shadow-->
       
    <div class="tabbable-panel">
    <div class="tabbable-line">
    	<div class="row">
    		<div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
		        <ul class="nav nav-tabs tabtop" style="border-bottom:0px !important;">
					<li class="active"> <a href="#tab_default1" data-toggle="tab" onclick="cm_bill_followup('all_followup','');">ALL</a></li>
					<!-- <li> <a href="#tab_default2" data-toggle="tab">Pending</a></li> -->
					<li> <a href="#tab_default3" data-toggle="tab" onclick="cm_bill_followup('today_followup','');">Today Followup</a></li>
					<li> <a href="#tab_default4" data-toggle="tab" onclick="cm_bill_followup('overdue_followup','');">Overdue</a></li>
					<li> <a href="#tab_default5" data-toggle="tab" onclick="cm_bill_followup('completed_followup','');">Completed</a></li>
		        </ul>
	        </div>
	        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4" style="text-align:right;">
		        <button class="btn btn-warning" onclick="Dwnld_Followup(2)">Excel</button>
		        <input type="hidden" name="tb_type" id="tb_type" value="all_followup">
		    </div>
        </div>
        <div class="tab-content margin-tops">
        	<form name='search'>
				<div class="form-row">
					<div class="col-lg-3 col-md-3 col-sm-4 col-xs-12">
                        <div class="form-group mb-1">
                           <label for="p_id"><b>PROJECT NAME:</b></label>
                           <select name="p_id" id="p_id" class="form-control select2" onchange="callFunc(1);">
                           <?php
                              $getprj = mysqli_query($con, "SELECT * FROM `prj_project` WHERE status='1'");
                              echo "<option value='' >--Select Project--</option>";
                              if($getprj->num_rows > 0){
                                while ($ftch_prj = $getprj->fetch_object()) {
                                  echo "<option value='".$ftch_prj->id."'>".$ftch_prj->pname."</option>";
                                }
                              }
                              ?>
                           </select>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-4 col-xs-12">
                        <div class="form-group mb-1">
                           <label for="sub_id"><b>SUBPROJECT NAME:</b></label>
                           <select name="sub_id" id="sub_id" class="form-control select2" onchange="callFunc(2);">
                           <?php
                              $getsprj = mysqli_query($con, "SELECT  * FROM `prj_subproject` WHERE status='1' ");
                              echo "<option value='' >--Select Subproject--</option>";
                              if($getsprj->num_rows > 0){
                                while ($ftch_sprj = $getsprj->fetch_object()) {
                                  echo "<option value='".$ftch_sprj->id."'>".$ftch_sprj->spname."</option>";
                                }
                              }
                              ?>
                           </select>
                        </div>
                    </div>
                    <div class="col-lg-1 col-md-1 col-sm-4 col-xs-2">
                        <a  type="button" class="btn btn-info mt-2" onClick="history.go(0);"><span class="glyphicon glyphicon-refresh"></span></a>
                    </div>
				</div>
				</form>
				<input type="hidden" name="tname" id="tname" value="">
			<div class="tab-pane fade in active" id="tab_default1">
				
				<div class="col-md-12 table-responsive">
					<table class="table table-striped">

						<thead> 
						<tr> 
							<th>SL.NO.</th>
							<th>DATE</th>
							<th>BILL NO</th>
							<th>BILL Type</th>
							<th>INSTRUMENT DATE</th> 
							<th>FOLLOWUP DATE</th> 
							<th>VALUE</th> 
							<th>PROJ</th> 
							<th>SUB PROJ</th> 
							<th>COLL EXE</th>
              <th>CLOSING DATE</th>
							<th>Operation</th>
						</tr> 
						</thead> 
						<tbody id="followup_data">
						

						</tbody>
					</table>

					<?php // Error Message For Record Not Found.
					if(isset($Error_message))
					{
					echo "<tr align='center'><td colspan='14'> $Error_message </td></tr>";
					}
					?>

				</div>

			</div>
			<script type="text/javascript">
				function Get_Next_loc(loc,project_id,sp_id,sl_no,flwup_id,t){
					var t1 = $("#t1"+t+sl_no+flwup_id).val();
					//alert(t1);
					if(loc==2){
						$.ajax({
	                    url:'next_followup_loc.php',
	                    data:{loc:loc,project_id:project_id,sp_id:sp_id,t:t1},
	                    type:'POST',
	                    success:function(bat){
                    	var sd = $.trim(bat);
                    	//alert(t1);
	                    	if(t1==1){
		                    $('#next_loci'+sl_no+flwup_id).html(sd);
		                    ///alert(sd);
		                    }else if(t1==2){
		                    $('#next_loca'+sl_no+flwup_id).html(sd);
		                    }else if(t1==3){
		                    $('#next_locb'+sl_no+flwup_id).html(sd);
		                    }else if(t1==4){
		                    $('#next_locc'+sl_no+flwup_id).html(sd);
		                    }
		                }
	                   });
					}else{
						if(t1==1){
	                    $('#next_loci'+sl_no+flwup_id).html("");
	                    ///alert(sd);
	                    }else if(t1==2){
	                    $('#next_loca'+sl_no+flwup_id).html("");
	                    }else if(t1==3){
	                    $('#next_locb'+sl_no+flwup_id).html("");
	                    }else if(t1==4){
	                    $('#next_locc'+sl_no+flwup_id).html("");
	                    }
					}
				}
			</script>
              
        </div>
    </div>
    </div>
	</section>
                            </div>
    
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>              
         <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->


<script type="text/javascript">
  function callFunc(opt){
     if(opt == 1)
     {
      var p_id = $('#p_id').val();
      getSubProject(p_id);
      $('#sub_id').val("");
     }
     if(opt == 2)
     {
      var p_id = $('#p_id').val();
     }
     flwup_data('', 0);
    }

    function getSubProject(p_id){
        if(p_id!=""){
          var sub_id = $('#sub_id').val();
          $.ajax({
           url:"ajax_Collection/getsubproject_ajax.php", 
           method:"POST",                   
           data:{p_id:p_id},
                            
           success:function(data)
           {
             // alert(data);
             $('#sub_id').html(data);
            
           }
         });
        }
    }

    function flwup_data(current, start){ 
    
     var limit = 10;
     //alert(start);
     
   
     
     var p_id = $('#p_id').val();

     if(p_id != ""){
      if(sub_id == ""){
         getSubProject(p_id);  
      }       
     }else{
      getSubProject(p_id); 
     }

     var p_id = $('#p_id').val();
     var sub_id = $('#sub_id').val();
     var tab_type = $('#tb_type').val();

     if(tab_type=="all_followup"){
        var lnk="get_bill_followup_cmc.php";
     }else if(tab_type=="today_followup"){
        var lnk = "get_bill_t_followup_cmc.php"
     }else if(tab_type=="overdue_followup"){
        var lnk = "get_bill_o_followup_cmc.php"
     }else if(tab_type=="completed_followup"){
        var lnk = "get_bill_c_followup_cmc.php"
     }


     //alert(tab_type);
     $.ajax({
       url:lnk, 
       method:"POST",                   
       data:{page:current,limit:limit,start:start,p_id:p_id,sub_id:sub_id,tab_type:tab_type},
                       
       success:function(data)
       {
         //alert(data);
         $('#followup_data').html(data);
       }
     });
    }
  function cm_bill_followup(tab_type, search_id){
  	$('#tb_type').val(tab_type);
  	flwup_data("",0);
  }

  function Dwnld_Followup(d_type){
        tb_type = $('#tb_type').val();
        //search_id = $('#tname').val();
        

           window.location.replace("<?php echo SITE_URL; ?>/basic/collection/dwnld_cmc_followup_xlxs.php?tab_type=" + tb_type);

        
    }
  $(document).ready(function(){
     $("#p_id").select2();
     $("#sub_id").select2();            
   	 flwup_data("",0);
   }); 
</script>

        <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>
<!-- /#wrapper -->

    </body>
</html>
<script>
</script>
