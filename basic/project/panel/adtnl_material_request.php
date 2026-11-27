<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
   require_once('function.php')
   
    ?>
<?php require_once('../../workflownotif.php'); ?>
<!-- 
   ::Page Nomenclature::
   
   # Module Name: Project Module <Module name for which is it used>
   # Page Name: material_request.php <self page name>
   # About Page: This page is used to raise Material Request from Godown.
           
   # Creation By: Prabhat Pani 
   # Creation Date: 2020-11-20
   
   # Modification By: Jyotirani Panda
   # Modification Date: 2021-12-15
   
   # Linked Page(s): getmat_req.php, get_matprj.php, getrq_sp.php, getbm_mat.php,getmat_org.php
   # Database Tables: prj_material_rqst, prj_mtrl_all_rqst
   
   -->

<?php
   $sessemp_id = $_SESSION['ERP_SESS_ID'];
   $history="-1";
      if(isset($_POST['reqsbmt'])) // Add query
      {
         $reqn = mysqli_query($con,"SELECT req_no FROM prj_material_rqst WHERE status = '1' ORDER BY req_no DESC ");
         $ftcr = mysqli_fetch_object($reqn);
         if(isset($ftcr->req_no)){
            $req_no = $ftcr->req_no+1;
         }else{
            $req_no = '1';
         }
         
         $date_req = $_POST['date_req'];
         $req_by = $_POST['req_by'];
         $orgn_id = $_POST['orgn_id'];
         $vndr_id = $_POST['vndr_id'];
         $prj_id = $_POST['prj_id'];
         $sp_id = $_POST['sp_id'];
         $bms = $_POST['bms'];
         $godown = $_POST['godown'];
         $random = date("Ymdhis");
         $created_on = date('Y-m-d H:i:s');
         $prsnid = $_SESSION['ERP_SESS_ID'];

         $query = "INSERT INTO `prj_material_rqst`(`unique_id`, `req_no`, `date_req`, `req_by`, `orgn_id`, `vndr_id`, `prj_id`, `sp_id`, `bms`, `godown`, `created_on`, `status`,`matrl_status`) VALUES ('$random','$req_no','$date_req','$req_by', '$orgn_id', '$vndr_id','$prj_id','$sp_id','$bms','$godown','$created_on','1','1')";

         $sql = mysqli_query($con , $query);
         $getid=mysqli_insert_id($con);

         if ($sql) {
            //Entry to approval history
            $squeryl = mysqli_query($con,"INSERT INTO `prj_material_rqst_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$getid','Raised','$prsnid','$created_on','0')");

            $choose_mat = count($_POST['choose_mat']);

            for($i=0; $i < $choose_mat ; $i++) { 
               $numat = $_POST['choose_mat'][$i];
                 $mat_id = $_POST["mat_id$numat"];
                 $avl_qty = $_POST["avl_qty$numat"];
                 $apv_qty = $_POST["apv_qty$numat"];
               $rcv_qty = $_POST["rcv_qty$numat"];
               $cnsm_qty = $_POST["cnsm_qty$numat"];
               $reqd_qty =$_POST["reqd_qty$numat"];

               $new_query = "INSERT INTO `prj_mtrl_all_rqst` (`mat_id`, `avl_qty`, `apv_qty` , `rcv_qty`, `cnsm_qty`, `reqd_qty`, `unique_id`) VALUES ('$mat_id', '$avl_qty', '$apv_qty' , '$rcv_qty', '$cnsm_qty', '$reqd_qty', '$random')"; 
               $new_sql = mysqli_query($con, $new_query);

               //stock update in godown
                     /*$query_chk2="SELECT * FROM `prj_godown_stock` WHERE `godown_id`='$godown' AND `material_id`='$mat_id'  and `org_id`='$orgn_id' and status='1' ";
                     $result_chk2=mysqli_query($con , $query_chk2);
                     if(mysqli_num_rows($result_chk2) > 0) 
                     {
                        $row_chk2=mysqli_fetch_object($result_chk2);
                        $updatedstk=$row_chk2->stock_qty-$stock_qty;

                        $query2="UPDATE `prj_godown_stock` SET `stock_qty`='$updatedstk',`modified_on`='$created_on' WHERE`godown_id`='$godown' AND `material_id`='$mat_id'  and `org_id`='$orgn_id'  and status='1'";
                        $result2=mysqli_query($con , $query2);

                     }
                     else{
                        $query2="INSERT `prj_godown_stock` SET `godown_id`='$godown' , `material_id`='$mat_id' ,  `org_id`='$orgn_id' , status='1',`stock_qty`='$stock_qty',`created_on`='$created_on' ";
                        $result2=mysqli_query($con , $query2);
                     }*/



            }

         }

         if ($sql) {

            //WF Notification added
            $appfirstid=[];
               $slq2=mysqli_query($con,"SELECT y.id as empID FROM hr_employee_service_register x, mstr_emp y , hr_location z WHERE ref_id = 0 AND x.emp_name = y.id AND x.`location_id`=z.`id` AND y.status='1' AND x.department_id='6' AND z.`loc_type`='office'  UNION (SELECT y.id as empID FROM hr_employee_service_register x, mstr_emp y, hr_location z WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND x.`location_id`=z.`id` AND y.status='1' AND x.department_id='6' AND z.`loc_type`='office')");
                  if(mysqli_num_rows($slq2)>0)
                  {
                      while($rows=mysqli_fetch_array($slq2)){
                       $entryemp[]  = $rows['empID'];
                       }
                      $appfirstid=implode(',', $entryemp);
                  }
              $proj_nm = getDtls($con,'pname','prj_project','id',$prj_id);
              $sub_proj_nm = getDtls($con,'spname','prj_subproject','id',$sp_id);

              $notmsg = "New Material request Raised For Project: ". $proj_nm. " and Sub project: ".$sub_proj_nm." Req No:". $req_no. " and Req date:".$date_req." Added by:".$_SESSION['ERP_SESS_FULLNAME']." is pending for approval";
              sendWfnotification($con,$notmsg,$getid,"Material Request",$req_no,'',$appfirstid,"project/panel/vw_material_pending.php",$prsnid);
              //End Notification

            $msg="Material Requested Successfully.";
            $history="-2";
         }
      }
      ?>

<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title><?php if(isset($_GET['id'])) { echo "Material Request "; } else { echo "Material Request Form :" ;} ?> Suryam Group</title>

      <link rel="shortcut icon" href="images/favicon.png" />
      <!-- Bootstrap Core CSS -->
      <link href="../../css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="../../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../../css/timeline.css" rel="stylesheet">
      <link href="../../css/startmin.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="../../css/morris.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/custom-menu.css" rel="stylesheet">
      <!-- Social Buttons CSS -->
      <link href="<?php echo SITE_URL; ?>/basic/css/responsive.css" rel="stylesheet">
      <!-- Custom Fonts -->
      <link href="https://kit-pro.fontawesome.com/releases/v6.2.0/css/pro.min.css" rel="stylesheet">
      <!-- jQuery -->
      <script src="../../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../../js/bootstrap.min.js"></script>

      <!-- Calendar -->
      <script type="text/javascript" src="../../calendar/datepicker.js"></script>
      <link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css"/>
      <!-- Calendar -->
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <!-- DATETIMEPICKER CDNs -->

      <!-- select2 CDN-->
      <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
      <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
      <!--End select2 CDN-->

      <!--Clock-->
      <script src="../../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script>
         $(document).ready(function() { 
           startclock ();
         })
      </script>
      <script>
         $(document).keypress(function(event){
          	if (event.which == '13') {
            		event.preventDefault();
          	}
         });
      </script>
      <script>
          $(document).ready(function() {
            $("#godown").change(function() { 
              var project_id = $("#prj_id").val();
              var sp_name = $("#sp_id").val();
              var bms = $("#bms").val();
              var vndr_nm = $("#vndr_id").val();
              var godown = $("#godown").val();
              var orgn_id = $("#orgn_id").val();
              if(project_id != "") {
                $.ajax({
                  url:"get_adtnl_mat_req.php",
                  data:{p_id:project_id, sp_id:sp_name, bms_id:bms, vndr_id:vndr_nm, gdwn_id:godown,orgn_id:orgn_id},
                  type:'POST',
                  success:function(response) {
                    var resp = $.trim(response);
                    $("#isid").html(resp);
                  }
                });
              } else {
                $("#isid").html(" ");
              }
            });
          });
      </script>
      <script>
       $(document).ready(function() {
         $("#prj_id").change(function() { 
           var prj_id = $(this).val();
           if(prj_id != "") {
             $.ajax({
               url:"get_matprj.php",
               data:{prj_id:prj_id},
               type:'POST',
               success:function(response) {
                 var resp = $.trim(response);
                 $("#vndr_id").html(resp);
               }
             });
           } else {
             $("#vndr_id").html(" ");
           }
         });
       });
      </script>
      <script>
          $(document).ready(function() {
            $("#vndr_id").change(function() { 
              var p_id = $("#prj_id").val();
              var vndr_id = $(this).val();
              if(p_id != "") {
                $.ajax({
                  url:"getrq_sp.php",
                  data:{prid:p_id,vndrid:vndr_id},
                  type:'POST',
                  success:function(response) {
                    var resp = $.trim(response);
                    $("#sp_id").html(resp);
                  }
                });

              } else {
                $("#sp_id").html(" ");
              }
            });
          });
      </script>
      <script>
          $(document).ready(function() {
            $("#sp_id").change(function() { 
              var p_id = $('#prj_id').val();
              var spj = $(this).val();
              if(p_id != "") {
               $.ajax({
                  url:"getmat_org.php",
                  data:{prid:p_id,sp_id:spj},
                  type:'POST',
                  success:function(response) {
                    var resp = $.trim(response);
                    $("#orgn_id").html(resp);
                  }
                });
                $.ajax({
                  url:"getbm_mat.php",
                  data:{prid:p_id,sp_id:spj},
                  type:'POST',
                  success:function(response) {
                    var resp = $.trim(response);
                    $("#bms").html(resp);
                  }
                });
              } else {
                $("#bms").html("<option value=''>------- Select --------</option>");
              }
            });
          });
      </script>
   <!-- <script>
         $(document).ready(function () {
         	$('#vndr_id,#rcvd_by,#godown').selectize({
         	    sortField: 'text'
         	});
         });
      </script> -->

   <!----deenabandhu Select2 09/10/23---->
     <script>
         $(function(){    
          $('#vndr_id,#rcvd_by,#godown,#bms').select2();
            });
      </script>
   <!----deenabandhu End Select2 09/10/23---->

      <script>
         // Form Validation
         $(document).ready(function(){
         	$("#reqsbmt").click(function(){
         		//var req_no = $('#req_no').val();	
         		var vndr_id = $("#vndr_id").val();
         		var prj_id = $("#prj_id").val();
         		var sp_id = $("#sp_id").val();
         		var bms = $("#bms").val();
         		var godown = $("#godown").val();
         
         		// Checking for Blank Fields.
         		if( vndr_id ==''){
         		$('#vndr_id').css("border","1px solid #D3D3D3")
         
         		$('#vndr_id').css("border","2px solid #ec1313");
         		alert("Select Vendor");
         		$('#vndr_id').focus();
         		return false;
         		}
         		else if( prj_id ==''){
         		$('#vndr_id').css("border","1px solid #D3D3D3");
         
         		$('#prj_id').css("border","2px solid #ec1313");
         		alert("Select Project Name");
         		$('#prj_id').focus();
         		return false;
         		}
         		else if( sp_id ==''){
         		$('#vndr_id,#prj_id').css("border","1px solid #D3D3D3");
         
         		$('#sp_id').css("border","2px solid #ec1313");
         		alert("Select Sub Project");
         		$('#sp_id').focus();
         		return false;
         		}
         		else if( bms ==''){
         		$('#vndr_id,#prj_id,#sp_id').css("border","1px solid #D3D3D3");
         
         		$('#bms').css("border","2px solid #ec1313");
         		alert("Select BMS");
         		$('#bms').focus();
         		return false;
         		}
         		else if( godown ==''){
         		$('#vndr_id,#prj_id,#sp_id,#bms').css("border","1px solid #D3D3D3");
         
         		$('#godown').css("border","2px solid #ec1313");
         		alert("Select Godown");
         		$('#godown').focus();
         		return false;
         		}
         		else {
         			return true;
         		}
         	});
         });
      </script>
      <script>
         $(function () {
          $('#datetimepicker1').datetimepicker({format:'YYYY-MM-DD'});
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
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <h3 class="alert-success p-3">
                        <?php if(isset($_GET['id'])) { echo "Material Request Details :"; } else { echo "Materials Request :" ;} ?>
                     </h3>
                  </div>
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <p class="text-danger pull-left">* Kindly don't refresh the page while submitting the materials request form.</p>
                     <div class="list_icon pull-right">
                        <a onClick='javascript:history.go(<?php echo $history; ?>)'><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                     </div>
                  </div>
               </div>
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <?php 
                        if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }
                        ?>
                     <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                        <fieldset>
                           <legend>
                              <h5><b>Materials Request Form:</b></h5>
                           </legend>
                           <div class="form-row">
                              <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="date_req">Date</label>
                                    <input type="text" class="form-control" name="date_req" id="date_req" placeholder="Enter Date" value="<?php echo date('Y-m-d'); ?>" readonly>
                                 </div>
                              </div>
                              <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="req_by">Req By</label>
                                    <input type="text" name="req_by_name" id="req_by_name" readonly class="form-control" value="<?php echo $_SESSION['ERP_SESS_FULLNAME']; ?>">
                                    <input type="hidden" name="req_by" id="req_by" readonly class="form-control" value="<?php echo $_SESSION['ERP_SESS_ID']; ?>">
                                 </div>
                              </div>
                              <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                 <?php
                                    $psel = "SELECT DISTINCT a.* FROM `prj_manpower` x,`prj_supervisor_assign` y,`prj_project` a,`prj_order` z WHERE x.`unique_id`=y.`unique_id` AND y.`company_supervisor`='$sessemp_id' AND x.`prj_id`=z.`id` AND z.`project_name` = a.`id`";
                                    $resp = mysqli_query($con,$psel); 
                                    ?>
                                 <div class="form-group">
                                    <label for="vndr_id">Project Name</label>
                                 <select name="prj_id" id="prj_id" class="form-control">
                                       <option value="">Select Project Name</option>
                                       <?php
                                          while($getp = mysqli_fetch_object($resp)){
                                             echo '<option value="'. $getp->id. '">' . $getp->pname .'</option>';
                                          }
                                          ?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                 <?php
                                    $sel = "SELECT * from prj_vendor WHERE status = '1' ";
                                    $res = mysqli_query($con,$sel); 
                                    ?>
                                 <div class="form-group">
                                    <label for="vndr_id">Vendor Name</label>
                                    <select name="vndr_id" id="vndr_id" class="form-control">
                                       <option value="">Select Vendor Name</option>
                                       <?php
                                          while($getunitor = mysqli_fetch_object($res)){
                                          	echo '<option value="'. $getunitor->id. '">' . $getunitor->vendor_name .'</option>';
                                          }
                                          ?>
                                    </select>
                                 </div>
                              </div>
                        
                         
                              <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="sp_id">Sub Project Name</label>
                                    <select name="sp_id" id="sp_id" class="form-control">
                                       <option value="">------------------</option>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="bms">BMS</label>
                                    <select name="bms" id="bms" class="form-control">
                                       <option value="">-----------------</option>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                 <?php
                                    $sel1 = "SELECT * from prj_organisation WHERE status = '1' ";
                                    $res1 = mysqli_query($con,$sel1); 
                                    ?>
                                 <div class="form-group">
                                    <label for="orgn_id">Organisation Name</label>
                                    <select name="orgn_id" id="orgn_id" class="form-control">
                                       <option value="">Select Organisation Name</option>
                                       <?php
                                          while($getunitor1 = mysqli_fetch_object($res1)){
                                          	echo '<option value="'. $getunitor1->id. '">' . $getunitor1->organisation .'</option>';
                                          }
                                          ?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                 <?php
                                    $sel1 = "SELECT * from prj_inventory WHERE status = '1' ";
                                    $res1 = mysqli_query($con,$sel1); 
                                    ?>
                                 <div class="form-group">
                                    <label for="godown">Godown</label>
                                    <select name="godown" id="godown" class="form-control">
                                       <option value="">Select Godown</option>
                                       <?php
                                          while($getunitor1 = mysqli_fetch_object($res1)){
                                          	echo '<option value="'. $getunitor1->id. '">' . $getunitor1->inventory_name .'</option>';
                                          }
                                          ?>
                                    </select>
                                 </div>
                              </div>
                           </div>
                        </fieldset>
                        <br>
                        <fieldset id="isid">
                           <div class="isid" id="isid">
                           </div>
                        </fieldset>
                        <br>
                        <!-- <fieldset>
                           <div class="col-lg-4">
                           	<legend><h5>Materials Per Unit Site:</h5></legend>
                           	<div class="form-group">
                           		<label for="site_name">Site Name</label>
                           		<select name="site_name" id="site_name" class="form-control">
                           			<option value="">----Select----</option>
                           		</select>
                           	</div>
                           </div>
                           </fieldset> -->
                        <fieldset id="deid">
                           <!-- // Code will bind from getname.php-->
                        </fieldset>
                        
                     </form>
                  </div>
               </div>
            </section>
         </div>
         <!-- /#page-wrapper -->
         <?php require_once('../../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <script src="<?php echo SITE_URL;?>/basic/js/custom-menu.js"></script>
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../../js/startmin.js"></script>
      <script>
         $(function() 
         { 
           $( "#datepicker" ).datepicker({
           changeMonth:true,
           changeYear:true,
           yearRange:"-100:+0",
           dateFormat:"dd MM yy"
          });
         });
      </script>
   </body>
</html>