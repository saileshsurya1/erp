<?php require_once ('../auth.php'); ?>
<?php require_once ('../config.php'); ?>
<!-- 
   ::Page Nomenclature::
   
   # Module Name: HR
   # Page Name: fnfsettlement_appr_entry.php
   # About Page: This page is used for enter approvals and details from different admins.
   
   # Creation By: Sradha Suman Behera
   # Creation Date: 2021-08-11 
   
   # Modification By: Sradha Suman Behera
   # Modification Date: 2021-08-31
   
   # Linked Page(s): mng_fnfsettlement_statement.php,get_empdata_resign.php(AJAX)
   # Database Tables: mstr_emp,hr_employee_service_register,fin_fnf,hr_department,hr_location,hr_fnf_hrentry,hr_fnf_deptentry,hr_fnf_adminentry,hr_fnf_financeentry,hr_fnf_supadmentry
   
   -->
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>FnF Settlement Approval : Suryam Group</title>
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
      <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
      <![endif]-->
      <link rel="shortcut icon" href="../images/favicon.png" />
      <!-- jQuery -->
      <script src="../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <!-- <script src="../js/bootstrap.min.js"></script> -->
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <script src="js/test.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <!-- DATETIMEPICKER CDNs -->
      <!-- moment.js CDNs -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>
      <!-- moment.js CDNs -->
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Script For Date Time Picker-->
      <script>//Code for date time picker. 
         $(document).ready(function() {
         $('#datetimepicker1,#datetimepicker2').datetimepicker({
         format:'YYYY-MM',
         });
         $('#datetimepicker6,#datetimepicker7').datetimepicker({
         format:'YYYY-MM-DD',
         });
         });
         
      </script>
      <!--//Script For Date Time Picker-->
      <script>
         $(document).ready(function() { 
         
           startclock ();
         
         })
         
      </script>
      <!------------------------------------------Script for Append field in hr entry(Salary Entry)-->
      <script type="text/javascript">// Append Script for hr form.
         $(document).ready(function() {
         var max_fields3      = 10; //Maximum input boxes allowed
         var wrapper3         = $(".input_fields_wrap3"); //Fields wrapper
         var add_button3     = $(".add_field_button3"); //Add button ID
         
         var x = 1; //initlal text box count
         $(add_button3).click(function(e){ //on add input button click
         
          var q = 10;
         e.preventDefault();
         if(x < max_fields3){ //max input box allowed
             x++; //text box increment
         
              $(wrapper3).append('<div class="col-lg-12" id="append3"><div class="col-lg-2 col-md-6"></div><div class="col-lg-3 col-md-4"><div class="form-group"><div class="input-group date" id="datepicker1'+q+'"><input type="text" name="months[]" id="datepicker1" class="form-control xyz" placeholder="mm-yyyy" autocomplete="off" ><span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span></div></div></div><div class="col-lg-3 col-md-4"><div class="form-group"><input type="text" name="amounts[]" id="amounts" class="form-control" placeholder="Amounts"></div></div><button class="btn btn-danger btn-xs remove_field3" style="margin-top:3px;">X</button></div>'); //add input box
            }
            $('#datepicker1'+q,).datetimepicker({ format:'YYYY-MM',  });
            q++;
            });
         
           $(wrapper3).on("click",".remove_field3", function(e){ //user click on remove text
           e.preventDefault(); 
           $(this).parent('#append3').remove(); x--;
           })
           });
      </script>
      <!----------------------------------------------Script for Append field in hr update Salary Details------------------->      
      <script>
         $(document).ready(function() {
            var max_fields4      = 10; //Maximum input boxes allowed
            var wrapper4         = $(".addSal"); //Fields wrapper
            var add_button4      = $(".hrupadd"); //Add button ID
           
            var z = 1; //initlal text box count
           
            $(add_button4).on('click',function(e){ //on add input button click
                var r = 10;
                e.preventDefault();
                if(z < max_fields4){ //max input box allowed
                    z++; //text box increment
         
                   $(wrapper4).append('<div class="col-lg-12 append4" ><div class="col-lg-3"><div class="form-group"><label for="suplr_id">Month</label><div class="input-group date" id="datetimepicker2'+r+'"><input type="text" name="months[]" id="datepicker2" class="form-control" placeholder="mm-yyyy(Enter Month)" value="" autocomplete="off" ><span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span></div></div></div><div class="col-lg-3"><div class="form-group"><label for="suplr_id">Amount</label><input type="text" name="amounts[]" id="documents" class="form-control" placeholder="Amounts" value=""></div></div><button id="hrdel" class="btn btn-xs btn-danger hrdel" style="margin-top: 25px;">X</button></div>'); //add //input box
                    
              
            }
         
            $('#datetimepicker2'+r,).datetimepicker({ format:'YYYY-MM',  });
                      r++;
                      });
           
           
            $(wrapper4).on("click","#hrdel", function(e){ //user click on remove text
                e.preventDefault(); 
            $(this).parent('.append4').remove(); z--;
            })
         });
         
      </script>
      <!----------------------------------------------Script for Append field in hr update Salary Details------------------->
      <!----------------------------------------------Script for Append field in dept update documents------------------->
      <script>
         $(document).ready(function() {
            var max_fields5      = 100; //Maximum input boxes allowed
            var wrapper5         = $(".input_fields_wrap5"); //Fields wrapper
            var add_button5      = $(".add_field_button5"); //Add button ID
           
            var a = 1; //initlal text box count
           
            $(add_button5).click(function(e){ //on add input button click
                e.preventDefault();
                if(a < max_fields5){ //max input box allowed
                    a++; //text box increment
         
                
                   $(wrapper5).append('<div class="col-lg-10 append5"><div class="col-lg-3 col-md-6"></div><div class="col-lg-4 col-md-4"><div class="form-group"><textarea name="documents[]" id="documents" class="form-control" placeholder="Documents Details" rows="1" ></textarea></div></div><button id="remove_field5" class="btn btn-xs btn-danger remove_field5" style="margin-top:5px;">X</button></div>'); //add input box
              
            }else{
                alert('Maximum '+max_fields5+' groups are allowed.');
            }
         
            
            });
           
            $(wrapper5).on("click","#remove_field5", function(e){ //user click on remove text
                e.preventDefault(); 
            $(this).parent('.append5').remove(); a--;
            });
         });
         
      </script>
      <!----------------------------------------------Script for Append field in dept update Document------------------->
      <!----------------------------------------------Script for Append field in dept update Pending Work------------------->
      <script>
         $(document).ready(function() {
            var max_fields6      = 100; //Maximum input boxes allowed
            var wrapper6      = $(".input_fields_wrap6"); //Fields wrapper
            var add_button6      = $(".add_field_button6"); //Add button ID
           
            var b = 1; //initlal text box count
           
            $(add_button6).click(function(e){ //on add input button click
                e.preventDefault();
                if(b < max_fields6){ //max input box allowed
                    b++; //text box increment
         
                
                   $(wrapper6).append('<div class="col-lg-10 append6"><div class="col-lg-3 col-md-6"></div><div class="col-lg-4 col-md-4"><div class="form-group"><textarea name="pndngworks[]" id="pndngworks" class="form-control" placeholder="Pending Work Details" rows="1" ></textarea></div></div><button id="remove_field6" class="btn btn-xs btn-danger remove_field6" style="margin-top:5px;">X</button></div>'); //add input box
              
            }else{
                alert('Maximum '+max_fields6+' groups are allowed.');
            }
         
            
            });
           
            $(wrapper6).on("click","#remove_field6", function(e){ //user click on remove text
                e.preventDefault(); 
            $(this).parent('.append6').remove(); a--;
            });
         });
         
      </script>
      <!----------------------------------------------Script for Append field in dept update Pending Work------------------->
      <script>
         function dfrncsa()
           {
           
           var lwdDate = document.getElementById('lwdsa').value;
           var alwdDate = document.getElementById('alwdsa').value;
          //alert(lwdDate);
           let lwddt = moment(lwdDate, 'YYYY-MM-DD');
           let alwdt = moment(alwdDate, 'YYYY-MM-DD');
           
           let diffPeriod = moment.duration(lwddt.diff(alwdt));
           
         
           let difftime = diffPeriod.format("d");
           
         
           document.getElementById('dif').value = difftime;
          
         
           }
          
      </script>
      <!--//Script For Duration Calculation-->
      <!--Script to show append field in department.-->
      <script>
         $(document).ready(function(){
         $('#dochndover2').on('change', function() {
             var xyz = $("#dochndover2").val();
            
         if ( xyz == 'yes')
          {
             
             
         $("#fst_append2").show();
          }
         else
          {
               
         $("#fst_append2").hide();
          }
         });
         });
         
      </script>
      <!--Script to show append field in department.-->
      <script>
         $(document).ready(function(){
         $('#dochndover1').on('change', function() {
             var xyz = $("#dochndover1").val();
            
         if ( xyz == 'yes')
          {
             
             
         $("#fst_append1").show();
          }
         else
          {
               
         $("#fst_append1").hide();
          }
         });
         });
         
      </script>
      <!--Script for waiver_acpt calculation .-->
      <script>
         $(document).ready(function(){
         $('#waiver_acpt').on('change', function() {
           
            var diff = $("#dif").val();
            
            
            var pdsf = $("#pds").val();

            var month=parseInt($("#sal_amount").val());
           
               
                  
              
         
                var fin_dues=parseInt($("#fin_due").val());
         
                var adm_dues=parseInt($("#adm_due").val());

            var lv_encsh = parseInt($("#lv_encsh").val());
              
         if ( this.value == 'no')
         {
            
         var total = diff * pdsf;
             var totalf = (month + lv_encsh) - ( fin_dues + adm_dues + total);
           
         }
         else if( this.value == 'yes')
         {
         var total = 0;
         var totalf = (month + lv_encsh) - (fin_dues + adm_dues);
         }
            else{
                var total = 0;
                var totalf = (month + lv_encsh) - (fin_dues + adm_dues);
            }
            
             $("#ded").val(total);
              if (isNaN(totalf)) totalf = 0;
            $("#fnl_payment").val(totalf);
         });
         });
         
      </script>
      <!--Script for waiver_acpt calculation .-->
      <script>
         $(document).ready(function(){
           //
         
                var month=parseInt($("#sal_amount").val());
           
                var lv_encshs=parseInt($("#lv_encsh").val());
                  
                var deds=parseInt($("#ded").val());
                if (isNaN(deds)) deds = 0;
         
                var fin_dues=parseInt($("#fin_due").val());
         
                var adm_dues=parseInt($("#adm_due").val());
           
               
                var balance = month+lv_encshs;

         
                var coll= fin_dues + adm_dues + deds;
         
                var pay= balance - coll;
           //.toFixed() method will roundoff the final sum to 2 decimal places
                if (isNaN(pay)) pay = 0;
                  $("#fnl_payment").val(pay);
         
             //
              });
          
      </script>
      <!-------------------------------------------Script for Append field in department head entry(Documents)-->
      <script type="text/javascript">
         $(document).ready(function() {
             var max_fields1      = 10; //Maximum input boxes allowed
             var wrapper1         = $(".input_fields_wrap1"); //Fields wrapper
             var add_button1      = $(".add_field_button1"); //Add button ID
            
             var x = 1; //initlal text box count
             $(add_button1).click(function(e){ //on add input button click
                 e.preventDefault();
                 if(x < max_fields1){ //max input box allowed
                     x++; //text box increment
               
                    $(wrapper1).append('<div id="append1" class="col-lg-10"><div class="col-lg-3 col-md-6"></div><div class="col-lg-4 col-md-4"><div class="form-group"><textarea name="documents[]" id="documents" class="form-control" rows="1"></textarea></div></div><button class="btn btn-danger btn-xs remove_field1" style="margin-top:3px;">X</button></div>'); //add input box
                }
             });
            
             $(wrapper1).on("click",".remove_field1", function(e){ //user click on remove text
                 e.preventDefault(); 
             $(this).parent('#append1').remove(); x--;
             })
         });
      </script>
      <!------------------------------------------Script for Append field in department head entry(Pending Works)-->
      <script type="text/javascript">// Append Script for department form.
         $(document).ready(function() {
             var max_fields2      = 10; //Maximum input boxes allowed
             var wrapper2         = $(".input_fields_wrap2"); //Fields wrapper
             var add_button2     = $(".add_field_button2"); //Add button ID
            
             var x = 1; //initlal text box count
             $(add_button2).click(function(e){ //on add input button click
                 e.preventDefault();
                 if(x < max_fields2){ //max input box allowed
                     x++; //text box increment
               
                    $(wrapper2).append('<div id="append2" class="col-lg-10"><div class="col-lg-3 col-md-6"></div><div class="col-lg-4 col-md-4"><div class="form-group"><textarea name="pndngworks[]" id="pndngworks" class="form-control" rows="1"></textarea></div></div><button class="btn btn-danger btn-xs remove_field2" style="margin-top:3px;">X</button></div>'); //add input box
                }
             });
            
             $(wrapper2).on("click",".remove_field2", function(e){ //user click on remove text
                 e.preventDefault(); 
             $(this).parent('#append2').remove(); x--;
             })
         });
      </script>
      <style>
         .tabs-left, .tabs-right {
         border-bottom: none;
         padding-top: 2px;
         }
         .tabs-left {
         border-right: 1px solid #ddd;
         }
         .tabs-right {
         border-left: 1px solid #ddd;
         }
         .tabs-left>li, .tabs-right>li {
         float: none;
         margin-bottom: 2px;
         }
         .tabs-left>li {
         margin-right: -1px;
         }
         .tabs-right>li {
         margin-left: -1px;
         }
         .tabs-left>li.active>a, .tabs-left>li.active>a:hover, .tabs-left>li.active>a:focus {
         border-bottom-color: #ddd;
         border-right-color: transparent;
         }
         .tabs-right>li.active>a, .tabs-right>li.active>a:hover, .tabs-right>li.active>a:focus {
         border-bottom: 1px solid #ddd;
         border-left-color: transparent;
         }
         .tabs-left>li>a {
         border-radius: 4px 0 0 4px;
         margin-right: 0;
         display:block;
         }
         .tabs-right>li>a {
         border-radius: 0 4px 4px 0;
         margin-right: 0;
         }
         .vertical-text {
         margin-top:50px;
         border: none;
         position: relative;
         }
         .vertical-text>li {
         height: 20px;
         width: 120px;
         margin-bottom: 100px;
         }
         .vertical-text>li>a {
         border-bottom: 1px solid #ddd;
         border-right-color: transparent;
         text-align: center;
         border-radius: 4px 4px 0px 0px;
         }
         .vertical-text>li.active>a, .vertical-text>li.active>a:hover, .vertical-text>li.active>a:focus {
         border-bottom-color: transparent;
         border-right-color: #ddd;
         border-left-color: #ddd;
         }
         .vertical-text.tabs-left {
         left: -50px;
         }
         .vertical-text.tabs-right {
         right: -50px;
         }
         .vertical-text.tabs-right>li {
         -webkit-transform: rotate(90deg);
         -moz-transform: rotate(90deg);
         -ms-transform: rotate(90deg);
         -o-transform: rotate(90deg);
         transform: rotate(90deg);
         }
         .vertical-text.tabs-left>li {
         -webkit-transform: rotate(-90deg);
         -moz-transform: rotate(-90deg);
         -ms-transform: rotate(-90deg);
         -o-transform: rotate(-90deg);
         transform: rotate(-90deg);
         }
      </style>
   </head>
   <body>
      <div id="wrapper">
         <!-- Navigation -->
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <?php require_once ('../header.php'); // include Header Portion
 ?>
            <?php require_once ('../menu.php'); // include Menu Portion
 ?>
         </nav>
         <div id="page-wrapper">
            <div class="row">
               <div class="col-lg-12">
                  <h4 class="page-header">Full And Final Settlement Approval</h4>
               </div>
               <!-- /.col-lg-12 -->
            </div>
            <div class="row">
               <!-- /.row -->
               <!-- Body Starts Here -->
               <span style="float:right;">
               <a href="javascript:void(0)" onclick="history.back()"><button class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button></a>
               </span>
               <?php if (isset($msg))
{
    echo "<i style=color:#33D15B;>" . $msg . "</i>";
} ?>
            </div>
            <!--Row for tab content-->             
            <div class="row" style="min-height:600px; margin-top:20px;">
               <div class="col-sm-12">
                  <div class="col-xs-2">
                     <!-- required for floating -->
                     <!-- Nav tabs -->
                     <ul class="nav nav-tabs tabs-left">
                        <li class="active"><a href="#hr" data-toggle="tab"><b>HR</b></a>
                        </li>
                        <li><a href="#dept_head" data-toggle="tab"><b>Dept Head</b></a>
                        </li>
                        <li><a href="#admin" data-toggle="tab"><b>Admin</b></a>
                        </li>
                        <li><a href="#finance" data-toggle="tab"><b>Finance</b></a>
                        </li>
                        <li><a href="#super_admin" data-toggle="tab"><b>Super Admin</b></a>
                        </li>
                     </ul>
                  </div>
                  <div class="col-xs-10">
                     <!-- Tab panes -->
                     <div class="tab-content">
                        <!---------------HR entry Form-------->                            
                        <div class="tab-pane active" id="hr">
                           <!--cHECKING WHETHER RESIGNATION ID EXIST OR NOT-->
                           <?php $fnf_id = $_GET['id'];
$memp_id = $_GET['memp_id'];

$srvc_reg_id = $_GET['srvc_id'];
$exst = mysqli_query($con, "SELECT `resig_id`, `hr_clearance` FROM `hr_fnf_hrentry` WHERE `resig_id` = '$fnf_id'");
//echo mysqli_error($con);
$hr_rw = mysqli_num_rows($exst);
//**************Exist .
if ($hr_rw > 0)
{

    $clrnc_rs = mysqli_fetch_object($exst);
    // checking for clearance
    //**************Exist but have clearance
    if ($clrnc_rs->hr_clearance == 'no')
    {

?>
                           <!--View part of after clearance-->                                    
                           <!--If data not exist then show the form with fetching data with no messages-->
                           <!-- START OF OFFICIAL DETAILS -->
                           <div class="panel panel-default">
<?php $hrID1 = array("24"); //--------------------- Setting Up the user id's for HR.
        if (!in_array($_SESSION['ERP_SESS_ID'], $hrID1))
        {
            $propertyhrup = 'readonly';

        }
        else
        {
            $propertyhrup = '';

        }
?>
                              <div class="panel-body">
                                 <fieldset style="margin-left: 10px;">
                                    <legend>
                                       <h5><b style="color: #752c2c;">HR Details:</b></h5>
                                    </legend>
                                    <form action="fnfsettlement_appr_pro.php" method="post">
                                       <?php $fnf_id = $_GET['id'];
        $memp_id = $_GET['memp_id'];

        $srvc_reg_id = $_GET['srvc_id'];
        //$ftchdata = mysqli_query($con,"SELECT x.*,y.id as memp_id, y.fullname, k.dept_name, l.lname FROM `fin_fnf` x, `mstr_emp` y, `hr_department` k, `hr_location` l WHERE x.`emp`=y.`id` AND x.dept_id = k.id AND x.loc_id=l.id AND x.`id`='$fnf_id'");
        $ftchdata = mysqli_query($con, "SELECT x.*, a.`lname`, a.`deptId`, a.`dept_name`, a.`fullname`, a.`gross` FROM `fin_fnf` x, (SELECT k.`dept_name`, k.`id` as deptId, l.`lname`, y.`id`, y.`fullname`, z.`gross` FROM `hr_employee_service_register` z, `mstr_emp` y, `hr_department` k, `hr_location` l WHERE z.`ref_id` = 0 AND z.`emp_name` = y.`id` AND z.`department_id` = k.`id` AND z.`location_id`=l.`id` AND y.`id` = '$memp_id' UNION ALL SELECT k.`dept_name`, k.`id` as deptId, l.`lname`, y.`id`, y.`fullname`, z.`gross` FROM `hr_employee_service_register` z, `mstr_emp` y, `hr_department` k, `hr_location` l WHERE z.`ref_id` <> 0 AND y.`mstr_ref_id` = z.`ref_id` AND z.`department_id` = k.`id` AND z.`location_id`=l.`id` AND y.`id` = '$memp_id') AS a WHERE x.`emp` = a.`id` AND x.`id` = '$fnf_id'");

        $ftchdata_rs = mysqli_fetch_object($ftchdata);

?>
                                       <div class="col-lg-12">
                                          <div class="col-lg-4 col-md-6">
                                             <div class="form-group">
                                                <label for="emp">Name</label>
                                                <input type="text" name="fullname" id="fullname" class="form-control" value="<?php echo $ftchdata_rs->fullname; ?>" readonly>
                                                <input type="hidden" name="emp" id="emp" class="form-control" value="<?php echo $memp_id; ?>" readonly>
                                                <input type="hidden" name="resig_id" id="resig_id" class="form-control" value="<?php echo $fnf_id; ?>" readonly>
                                                <input type="hidden" name="srvc_reg_id" id="srvc_reg_id" class="form-control" value="<?php echo $srvc_reg_id; ?>" readonly>
                                             </div>
                                          </div>
                                          <div class="col-lg-4 col-md-6">
                                             <div class="form-group">
                                                <label for="doj">Date of Joing</label>
                                                <input type="text" name="doj" id="doj" class="form-control" placeholder="Date of Joining" autocomplete="off" value="<?php echo $ftchdata_rs->joindt; ?>" readonly>
                                             </div>
                                          </div>
                                          <div class="col-lg-4 col-md-6">
                                             <div class="form-group">
                                                <label for="dept_id">Department</label>
                                                <input type="text" name="dept_name" id="dept_name" class="form-control" placeholder="Department" autocomplete="off" value="<?php echo $ftchdata_rs->dept_name; ?>" readonly>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-12">
                                          <div class="col-lg-4 col-md-6">
                                             <div class="form-group">
                                                <label for="loc_id">Location</label>
                                                <input type="text" name="loc_name" id="loc_name" class="form-control" value="<?php echo $ftchdata_rs->lname; ?>" readonly>
                                             </div>
                                          </div>
                                          <div class="col-lg-3 col-md-6">
                                             <div class="form-group">
                                                <label for="resigndt">Date of Resignation</label>
                                                <input type="text" name="resigndt" id="resigndt" class="form-control" placeholder="Resignation Date" autocomplete="off" value="<?php echo $ftchdata_rs->regndt; ?>"readonly>
                                             </div>
                                          </div>
                                          <div class="col-lg-5 col-md-8">
                                             <div class="form-group">
                                                <label for="lwd">Last Working Day</label>
                                                <input type="text" name="lwd" id="lwd" class="form-control" placeholder="Resignation Date" autocomplete="off" value="<?php echo $ftchdata_rs->lastdt; ?>" readonly>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-12">
                                          <div class="col-lg-4 col-md-6">
                                             <div class="form-group">
                                                <label for="twd">Total Working Day</label>
                                                <div class="input-group">
                                                   <input type="text" name="twd" id="twd" class="form-control" value="<?php echo $ftchdata_rs->totalprd; ?>" readonly>
                                                   <span class="input-group-addon" style="font-weight: bolder;">Days</span>
                                                </div>
                                             </div>
                                          </div>
                                          <?php
        /*$lvresig_id = $_GET['id'];
                                             $lv_dtls = mysqli_query($con,"SELECT `lv_balance`,`lv_encash` FROM `hr_fnf_hrentry` WHERE `resig_id`='$lvresig_id'");
                                             $lv_row = mysqli_num_rows($lv_dtls);
                                             $lv_dtls_rs = mysqli_fetch_object($lv_dtls);*/
?>
                                          <?php
        $ftchlb = mysqli_query($con, "SELECT per_month_1st_date, monthly_ob FROM hr_add_monthly_leave WHERE emp_id='$srvc_reg_id' ORDER BY `id` DESC");
        $ftchlbrw = mysqli_num_rows($ftchlb);
        $ftchlbrs = mysqli_fetch_object($ftchlb);
        if ($ftchlbrw > 0)
        {
            $lb = $ftchlbrs->monthly_ob;
            $cdate_formated = $ftchlbrs->per_month_1st_date;

        }
        else
        {
            $lb = 0;
            $cdate_formated = date('Y-m-d');
        }

        $c_year = date('Y', strtotime($cdate_formated));
        $c_month = date('m', strtotime($cdate_formated));

        $chk_qry2t = mysqli_query($con, "SELECT x.`fh`, y.`sh`, z.`flh` FROM (SELECT COUNT(a.`first_half`) as fh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$memp_id' AND b.`first_approve_status`='1' AND a.cancel_status <> '1' AND MONTH(a.`dated`) = '$c_month' AND YEAR(a.`dated`) = '$c_year' AND a.`first_half` = '1st_half') AS x, (SELECT COUNT(a.`second_half`) sh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$memp_id' AND b.`first_approve_status`='1' AND a.cancel_status <> '1' AND MONTH(a.`dated`) = '$c_month' AND YEAR(a.`dated`) = '$c_year' AND a.`second_half` = '2nd_half') AS y, (SELECT COUNT(a.`fullday`) AS flh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$memp_id' AND b.`first_approve_status`='1' AND a.cancel_status <> '1' AND MONTH(a.`dated`) = '$c_month' AND YEAR(a.`dated`) = '$c_year' AND a.`fullday`='fullday') AS z");

        $chk_res2t = mysqli_fetch_assoc($chk_qry2t);

        $ftch2t = $chk_res2t['fh'];
        $ftch3t = $chk_res2t['sh'];
        $ftch4t = $chk_res2t['flh'];

        if (isset($ftch2t))
        {
            $fthlt = $ftch2t * 0.5;
        }
        else
        {
            $fthlt = 0;
        }
        if (isset($ftch3t))
        {
            $ftslt = $ftch3t * 0.5;
        }
        else
        {
            $ftslt = 0;
        }
        if (isset($ftch4t))
        {
            $ftfldt = $ftch4t;
        }
        else
        {
            $ftfldt = 0;
        }

        $allt = $fthlt + $ftslt + $ftfldt;

        $avl_blnc1 = ($lb) - $allt;

        if ($avl_blnc1 <= 0)
        {
            $avl_blnc1 = 0;
        }

        $total_gross_amt = $ftchdata_rs->gross;
        $gross_amt = round($total_gross_amt / 30 * $avl_blnc1);

        $diff = $ftchdata_rs->noticeprd_apc - $ftchdata_rs->noticeprd;
        $pds = round($total_gross_amt / 30);

?>
                                          <div class="col-lg-4 col-md-6">
                                             <div class="form-group">
                                                <label for="lvb">Leave Balance</label>
                                                <div class="input-group">
                                                   <input type="text" name="lvb" id="lvb" class="form-control" placeholder="Leave Balance" autocomplete="off" value="<?php echo $avl_blnc1; ?>" <?php echo $propertyhrup; ?> readonly>
                                                   <span class="input-group-addon" style="font-weight: bolder;">Days</span>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="col-lg-4 col-md-6">
                                             <div class="form-group">
                                                <label for="lvencshmnt">Leave Encashment</label>
                                                <input type="text" name="lvec" id="lvencshmnt" class="form-control" placeholder="Leave Encashment" autocomplete="off" value="<?php echo $gross_amt; ?>" <?php echo $propertyhrup; ?>>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-12">
                                          <div class="col-lg-4 col-md-6">
                                             <div class="form-group">
                                                <label for="noticeprd">Notice Period</label>
                                                <div class="input-group">
                                                   <input type="text" name="noticeprd" id="noticeprd" class="form-control" value="<?php echo $ftchdata_rs->noticeprd; ?>" readonly>
                                                   <span class="input-group-addon" style="font-weight: bolder;">Days</span>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="col-lg-4 col-md-6">
                                             <div class="form-group">
                                                <label for="noticeprd_apc">Notice Period(APC)</label>
                                                <div class="input-group">
                                                   <input type="text" name="noticeprdapc" id="noticeprd_apc" class="form-control" placeholder="Notice Period(APC)" autocomplete="off" value="<?php echo $ftchdata_rs->noticeprd_apc; ?>" readonly>
                                                   <span class="input-group-addon" style="font-weight: bolder;">Days</span>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="col-lg-4 col-md-6">
                                             <div class="form-group">
                                                <label for="hr_clearance">Clearance</label>
                                                <div class="form-group">
                                                   <?php
        $clresig_id = $_GET['id'];
        $cl_dtls = mysqli_query($con, "SELECT `hr_clearance`,`comm_details` FROM `hr_fnf_hrentry` WHERE `resig_id`='$clresig_id'");
        $cl_row = mysqli_num_rows($cl_dtls);
        $cl_dtls_rs = mysqli_fetch_object($cl_dtls); ?>
                                                   <select class="form-control" name="hr_clearance" id="hr_clearance" <?php echo $propertyhrup; ?> required>
                                                      <option value="<?php echo $cl_dtls_rs->hr_clearance; ?>"><?php echo $cl_dtls_rs->hr_clearance; ?></option>
                                                      <option >----------</option>
                                                      <option value="yes">Yes</option>
                                                      <option value="no">No</option>
                                                   </select>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-12">
                                          <div class="col-lg-4 col-md-6">
                                             <div class="form-group">
                                                <label for="leaversn">Reason of Leave</label>
                                                <textarea name="leaversn" id="leaversn" class="form-control" rows="4" placeholder="Explain the reason of leave" style="resize: none;" readonly><?php echo $ftchdata_rs->leaversn; ?></textarea>
                                             </div>
                                          </div>
                                          <div class="col-lg-4 col-md-6">
                                             <div class="form-group">
                                                <label for="comm_details">Communication Address</label>
                                                <textarea name="comm_details" id="comm_details" class="form-control" rows="4" placeholder="Enter communication Address" style="resize: none;" <?php echo $propertyhrup; ?>><?php echo $cl_dtls_rs->comm_details; ?></textarea>
                                             </div>
                                          </div>
                                          <div class="col-lg-4 col-md-6">
                                             <div class="form-group">
                                                <label for="hr_message">Message</label>
                                                <textarea name="hr_message" id="hr_message" class="form-control" rows="4" placeholder="Enter Message" style="resize: none;" <?php echo $propertyhrup; ?> required></textarea>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-12">
                                       </div>
                                       <div class="addSal">
                                          <?php $sal_resig = $_GET['id'];
        $sal_dtlexst = mysqli_query($con, "SELECT `id` FROM `hr_fnf_hrsalbalance_entry` WHERE `resig_id` = '$sal_resig'");
        if (mysqli_num_rows($sal_dtlexst) <= 0)
        { ?>
                                          <div class="col-lg-12 " >
                                             <div class="col-lg-3">
                                                <div class="form-group">
                                                   <label for="month">Month</label>
                                                   <div class='input-group date' id='datetimepicker2'>
                                                      <input type="text" name="months[]" id="datepicker2" class="form-control" placeholder="mm-yyyy(Enter Month)" value="" autocomplete="off" >
                                                      <span class="input-group-addon">
                                                      <span class="glyphicon glyphicon-calendar"></span>
                                                      </span>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="col-lg-3">
                                                <div class="form-group">
                                                   <label for="amount">Amount</label>
                                                   <input type="text" name="amounts[]" id="amount" class="form-control" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  placeholder="Amounts" value="">
                                                </div>
                                             </div>
                                             <div class="col-lg-1" style="margin-top: 10px;">
                                                <div class="form-group" id="addv"><br>
                                                   <?php $hrID = array("24"); //--------------------- Setting Up the user id's for HR.
            if (in_array($_SESSION['ERP_SESS_ID'], $hrID))
            { ?>
                                                   <button id="addrem" class="btn btn-xs btn-primary hrupadd">+</button>
                                                   <?php
            } ?>
                                                </div>
                                                <br>
                                             </div>
                                          </div>
                                          <?php
        }
        else
        { ?>
                                          <div class="col-lg-1" style="margin-top: 10px;">
                                             <div class="form-group" id="addv"><br>
                                                <?php $hrID = array("24"); //--------------------- Setting Up the user id's for HR.
            if (in_array($_SESSION['ERP_SESS_ID'], $hrID))
            { ?>
                                                <button id="addrem" class="btn btn-xs btn-primary hrupadd">+</button>
                                                <?php
            } ?>
                                             </div>
                                          </div>
                                          <?php
            $mdresig_id = $_GET['id'];
            $md_ftch = mysqli_query($con, "SELECT * FROM `hr_fnf_hrsalbalance_entry` WHERE `resig_id` = '$mdresig_id'");
            $m = 1;
            $md_row = mysqli_num_rows($md_ftch);

            for ($i = 0;$i < $md_row;$i++)
            {

                $md_ftch_rs = mysqli_fetch_object($md_ftch);
?>
                                          <div class="col-lg-12 append4" >
                                             <div class="col-lg-3">
                                                <div class="form-group">
                                                   <label for="month">Month</label>
                                                   <div class='input-group date' id='datetimepicker2'>
                                                      <input type="text" name="months[]" id="datepicker2" class="form-control" placeholder="mm-yyyy(Enter Month)" value="<?php echo $md_ftch_rs->months; ?>" autocomplete="off" >
                                                      <span class="input-group-addon">
                                                      <span class="glyphicon glyphicon-calendar"></span>
                                                      </span>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="col-lg-3">
                                                <div class="form-group">
                                                   <label for="amount">Amount</label>
                                                   <input type="text" name="amounts[]" id="amount" class="form-control" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  placeholder="Amounts" value="<?php echo $md_ftch_rs->amount; ?>">
                                                </div>
                                             </div>
                                             <input type="hidden" name="uniid" id="uniid" value="<?php echo $ftch->unique_id; ?>">
                                             <?php $hrID = array("24"); //--------------------- Setting Up the user id's for HR.
                if (in_array($_SESSION['ERP_SESS_ID'], $hrID))
                { ?>
                                             <button id="hrdel" class="btn btn-xs btn-danger remove_field4" style="margin-top: 25px;">X</button>
                                             <?php
                } ?>
                                          </div>
                                          <?php $m++;
            }
        } ?>
                                       </div>
                                       <div class="col-lg-12" style="margin-bottom: 20px; margin-right: 20px;">
                                          <?php $hrID1 = array("24"); //--------------------- Setting Up the user id's for HR.
        if (in_array($_SESSION['ERP_SESS_ID'], $hrID1))
        { ?>
                                          <input type="submit" name="submit_hr" id="submit_hr" value="UPDATE" class="btn btn-success mr-2" style="float:right;">
                                          <?php
        } ?>
                                       </div>
                                       <!--Checking Row Id to display Message.-->
                                       <div class="col-lg-12" style="margin-bottom:20px;">
                                          <?php ?>
                                          <div class="col-lg-6 col-md-4">
                                             <lable>
                                                <h5><b style="color: #752c2c;"><u>Message Details</u></b></h5>
                                             </lable>
                                             <table class="table table-dark table-hover table-striped" style="border:1px;border-color:#D0D3D4; ">
                                                <thead class="thead-dark" style="background-color: darkgray;" >
                                                   <tr>
                                                      <th>Sl no.</th>
                                                      <th>Date</th>
                                                      <th>Message</th>
                                                   </tr>
                                                </thead>
                                                <tbody>
                                                   <?php
        $hrentry_msg = mysqli_query($con, "SELECT `hr_message`, `message_on` FROM  `hr_fnf_hrentrymsg` WHERE `resig_id` = '$fnf_id'");
        $i = 1;
        while ($hrentry_msg_rs = mysqli_fetch_object($hrentry_msg))
        {
?>
                                                   <tr>
                                                      <td><?php echo $i; ?></td>
                                                      <td>
                                                         <?php $mdate = $hrentry_msg_rs->message_on;
            $vdate = date('Y-m-d', strtotime($mdate));
            echo $vdate; ?>
                                                      </td>
                                                      <td><?php echo $hrentry_msg_rs->hr_message; ?></td>
                                                   </tr>
                                                   <?php $i++;
        } ?>
                                                </tbody>
                                             </table>
                                          </div>
                                       </div>
                                    </form>
                                 </fieldset>
                                 <!-- END OF OFFICIAL DETAILS -->
                              </div>
                              <!-- END OF PANEL BODY -->
                           </div>
                           <!-- END OF PANEL DEFAULT -->
                           <?php
    } //Closing of Inner If.
    else
    { ?>
                           <div class="panel panel-default">
                              <div class="panel-body">
                                 <fieldset style="margin-left: 10px;">
                                    <legend>
                                       <h5><b style="color: #752c2c;">HR Details:</b></h5>
                                    </legend>
                                    <?php $fnf_id = $_GET['id'];
        $memp_id = $_GET['memp_id'];

        $srvc_reg_id = $_GET['srvc_id'];
        //$ftchdata = mysqli_query($con,"SELECT x.*,y.id as memp_id, y.fullname, k.dept_name, l.lname FROM `fin_fnf` x, `mstr_emp` y, `hr_department` k, `hr_location` l WHERE x.`emp`=y.`id` AND x.dept_id = k.id AND x.loc_id=l.id AND y.`id`='$memp_id' ");
        $ftchdata = mysqli_query($con, "SELECT x.*, a.`lname`, a.`deptId`, a.`dept_name`, a.`fullname`, a.`gross` FROM `fin_fnf` x, (SELECT k.`dept_name`, k.`id` as deptId, l.`lname`, y.`id`, y.`fullname`, z.`gross` FROM `hr_employee_service_register` z, `mstr_emp` y, `hr_department` k, `hr_location` l WHERE z.`ref_id` = 0 AND z.`emp_name` = y.`id` AND z.`department_id` = k.`id` AND z.`location_id`=l.`id` AND y.`id` = '$memp_id' UNION ALL SELECT k.`dept_name`, k.`id` as deptId, l.`lname`, y.`id`, y.`fullname`, z.`gross` FROM `hr_employee_service_register` z, `mstr_emp` y, `hr_department` k, `hr_location` l WHERE z.`ref_id` <> 0 AND y.`mstr_ref_id` = z.`ref_id` AND z.`department_id` = k.`id` AND z.`location_id`=l.`id` AND y.`id` = '$memp_id') AS a WHERE x.`emp` = a.`id` AND x.`id` = '$fnf_id'");
        $ftchdata_rs = mysqli_fetch_object($ftchdata);
?>
                                    <div class="col-lg-12">
                                       <div class="col-lg-4 col-md-6">
                                          <div class="form-group">
                                             <label for="emp">Name</label>
                                             <input type="text" name="fullname" id="fullname" class="form-control" value="<?php echo $ftchdata_rs->fullname; ?>" readonly>
                                             <input type="hidden" name="emp" id="emp" class="form-control" value="<?php echo $ftchdata_rs->memp_id; ?>" readonly>
                                             <input type="hidden" name="resig_id" id="resig_id" class="form-control" value="<?php echo $ftchdata_rs->id; ?>" readonly>
                                             <input type="hidden" name="srvc_reg_id" id="srvc_reg_id" class="form-control" value="<?php echo $srvc_reg_id; ?>" readonly>
                                          </div>
                                       </div>
                                       <div class="col-lg-4 col-md-6">
                                          <div class="form-group">
                                             <label for="doj">Date of Joing</label>
                                             <input type="text" name="doj" id="doj" class="form-control" placeholder="Date of Joining" autocomplete="off" value="<?php echo $ftchdata_rs->joindt; ?>" readonly>
                                          </div>
                                       </div>
                                       <div class="col-lg-4 col-md-6">
                                          <div class="form-group">
                                             <label for="dept_id">Department</label>
                                             <input type="text" name="dept_name" id="dept_name" class="form-control" placeholder="Department" autocomplete="off" value="<?php echo $ftchdata_rs->dept_name; ?>" readonly>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-lg-12">
                                       <div class="col-lg-4 col-md-6">
                                          <div class="form-group">
                                             <label for="loc_id">Location</label>
                                             <input type="text" name="loc_name" id="loc_name" class="form-control" value="<?php echo $ftchdata_rs->lname; ?>" readonly>
                                          </div>
                                       </div>
                                       <div class="col-lg-3 col-md-6">
                                          <div class="form-group">
                                             <label for="resigndt">Date of Resignation</label>
                                             <input type="text" name="resigndt" id="resigndt" class="form-control" placeholder="Resignation Date" autocomplete="off" value="<?php echo $ftchdata_rs->regndt; ?>"readonly>
                                          </div>
                                       </div>
                                       <div class="col-lg-5 col-md-8">
                                          <div class="form-group">
                                             <label for="lwd">Last Working Day</label>
                                             <input type="text" name="lwd" id="lwd" class="form-control" placeholder="Resignation Date" autocomplete="off" value="<?php echo $ftchdata_rs->lastdt; ?>" readonly>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-lg-12">
                                       <div class="col-lg-4 col-md-6">
                                          <div class="form-group">
                                             <label for="twd">Total Working Day</label>
                                             <div class="input-group">
                                                <input type="text" name="twd" id="twd" class="form-control" value="<?php echo $ftchdata_rs->totalprd; ?>" readonly>
                                                <span class="input-group-addon" style="font-weight: bolder;">Days</span>
                                             </div>
                                          </div>
                                       </div>
                                       <?php
        $lvresig_id = $_GET['id'];
        $lv_dtls = mysqli_query($con, "SELECT `lv_balance`,`lv_encash` FROM `hr_fnf_hrentry` WHERE `resig_id`='$lvresig_id'");
        $lv_row = mysqli_num_rows($lv_dtls);
        $lv_dtls_rs = mysqli_fetch_object($lv_dtls); ?>
                                       <?php
        $ftchlb = mysqli_query($con, "SELECT per_month_1st_date, monthly_ob FROM hr_add_monthly_leave WHERE emp_id='$srvc_reg_id' ORDER BY `id` DESC");
        $ftchlbrw = mysqli_num_rows($ftchlb);
        $ftchlbrs = mysqli_fetch_object($ftchlb);
        if ($ftchlbrw > 0)
        {
            $lb = $ftchlbrs->monthly_ob;
            $cdate_formated = $ftchlbrs->per_month_1st_date;

        }
        else
        {
            $lb = 0;
            $cdate_formated = date('Y-m-d');
        }

        $c_year = date('Y', strtotime($cdate_formated));
        $c_month = date('m', strtotime($cdate_formated));

        $chk_qry2t = mysqli_query($con, "SELECT x.`fh`, y.`sh`, z.`flh` FROM (SELECT COUNT(a.`first_half`) as fh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$memp_id' AND b.`first_approve_status`='1' AND a.cancel_status <> '1' AND MONTH(a.`dated`) = '$c_month' AND YEAR(a.`dated`) = '$c_year' AND a.`first_half` = '1st_half') AS x, (SELECT COUNT(a.`second_half`) sh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$memp_id' AND b.`first_approve_status`='1' AND a.cancel_status <> '1' AND MONTH(a.`dated`) = '$c_month' AND YEAR(a.`dated`) = '$c_year' AND a.`second_half` = '2nd_half') AS y, (SELECT COUNT(a.`fullday`) AS flh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$memp_id' AND b.`first_approve_status`='1' AND a.cancel_status <> '1' AND MONTH(a.`dated`) = '$c_month' AND YEAR(a.`dated`) = '$c_year' AND a.`fullday`='fullday') AS z");

        $chk_res2t = mysqli_fetch_assoc($chk_qry2t);

        $ftch2t = $chk_res2t['fh'];
        $ftch3t = $chk_res2t['sh'];
        $ftch4t = $chk_res2t['flh'];

        if (isset($ftch2t))
        {
            $fthlt = $ftch2t * 0.5;
        }
        else
        {
            $fthlt = 0;
        }
        if (isset($ftch3t))
        {
            $ftslt = $ftch3t * 0.5;
        }
        else
        {
            $ftslt = 0;
        }
        if (isset($ftch4t))
        {
            $ftfldt = $ftch4t;
        }
        else
        {
            $ftfldt = 0;
        }

        $allt = $fthlt + $ftslt + $ftfldt;

        $avl_blnc1 = ($lb) - $allt;

        if ($avl_blnc1 <= 0)
        {
            $avl_blnc1 = 0;
        }

        $total_gross_amt = $ftchdata_rs->gross;
        $gross_amt = round($total_gross_amt / 30 * $avl_blnc1);
        $diff = $ftchdata_rs->noticeprd_apc - $ftchdata_rs->noticeprd;
        $pds = round($total_gross_amt / 30);

?>
                                       <div class="col-lg-4 col-md-6">
                                          <div class="form-group">
                                             <label for="lvb">Leave Balance</label>
                                             <div class="input-group">
                                                <input type="text" name="lvb" id="lvb" class="form-control" placeholder="Leave Balance" autocomplete="off" value="<?php echo $avl_blnc1; ?>" readonly>
                                                <span class="input-group-addon" style="font-weight: bolder;">Days</span>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-4 col-md-6">
                                          <div class="form-group">
                                             <label for="lvencshmnt">Leave Encashment</label>
                                             <input type="text" name="lvec" id="lvencshmnt" class="form-control" placeholder="Leave Encashment" autocomplete="off" value="<?php echo $gross_amt; ?>" readonly>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-lg-12">
                                       <div class="col-lg-4 col-md-6">
                                          <div class="form-group">
                                             <label for="loc_id">Notice Period</label>
                                             <div class="input-group">
                                                <input type="text" name="noticeprd" id="noticeprd" class="form-control" value="<?php echo $ftchdata_rs->noticeprd; ?>" readonly>
                                                <span class="input-group-addon" style="font-weight: bolder;">Days</span>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-4 col-md-6">
                                          <div class="form-group">
                                             <label for="resigndt">Notice Period(APC)</label>
                                             <div class="input-group">
                                                <input type="text" name="noticeprdapc" id="noticeprd_apc" class="form-control" placeholder="Notice Period(APC)" autocomplete="off" value="<?php echo $ftchdata_rs->noticeprd_apc; ?>" readonly>
                                                <span class="input-group-addon" style="font-weight: bolder;">Days</span>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-4 col-md-6">
                                          <div class="form-group">
                                             <label for="hr_clearance">Clearance</label>
                                             <div class="form-group">
                                                <?php
        $clresig_id = $_GET['id'];
        $cl_dtls = mysqli_query($con, "SELECT `hr_clearance`,`comm_details` FROM `hr_fnf_hrentry` WHERE `resig_id`='$clresig_id'");
        $cl_row = mysqli_num_rows($cl_dtls);
        $cl_dtls_rs = mysqli_fetch_object($cl_dtls); ?>
                                                <select class="form-control" name="hr_clearance" id="hr_clearance" readonly>
                                                   <option value="<?php echo $cl_dtls_rs->hr_clearance; ?>"><?php echo $cl_dtls_rs->hr_clearance; ?></option>
                                                   <option >----------</option>
                                                   <option value="yes">Yes</option>
                                                   <option value="no">No</option>
                                                </select>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-lg-12">
                                       <div class="col-lg-4 col-md-6">
                                          <div class="form-group">
                                             <label for="leaversn">Reason of Leave</label>
                                             <textarea name="leaversn" id="leaversn" class="form-control" rows="4" placeholder="Explain the reason of leave" style="resize: none;" readonly><?php echo $ftchdata_rs->leaversn; ?></textarea>
                                          </div>
                                       </div>
                                       <div class="col-lg-4 col-md-6">
                                          <div class="form-group">
                                             <label for="comm_details">Communication Address</label>
                                             <textarea name="comm_details" id="comm_details" class="form-control" rows="4" placeholder="Enter communication Address" style="resize: none;" readonly><?php echo $cl_dtls_rs->comm_details; ?></textarea>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-lg-12">
                                    </div>
                                    <div class="addSal">
                                       <?php $sal_resig = $_GET['id'];
        $sal_dtlexst = mysqli_query($con, "SELECT `id` FROM `hr_fnf_hrsalbalance_entry` WHERE `resig_id` = '$sal_resig'");
        if (mysqli_num_rows($sal_dtlexst) <= 0)
        { ?>
                                       <div class="col-lg-12 " >
                                          <div class="col-lg-3">
                                             <div class="form-group">
                                                <label for="suplr_id">Month</label>
                                                <div class='input-group date' id='datetimepicker2'>
                                                   <input type="text" name="months[]" id="datepicker2" class="form-control" placeholder="mm-yyyy(Enter Month)" value="" autocomplete="off" readonly>
                                                   <span class="input-group-addon">
                                                   <span class="glyphicon glyphicon-calendar"></span>
                                                   </span>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="col-lg-3">
                                             <div class="form-group">
                                                <label for="suplr_id">Amount</label>
                                                <input type="text" name="amounts[]" id="documents" class="form-control" placeholder="Amounts" value="" readonly>
                                             </div>
                                          </div>
                                          
                                       </div>
                                       <?php
        }
        else
        { ?>
                                       
                                       <?php
            $mdresig_id = $_GET['id'];
            $md_ftch = mysqli_query($con, "SELECT * FROM `hr_fnf_hrsalbalance_entry` WHERE `resig_id` = '$mdresig_id'");
            $m = 1;
            $md_row = mysqli_num_rows($md_ftch);

            for ($i = 0;$i < $md_row;$i++)
            {

                $md_ftch_rs = mysqli_fetch_object($md_ftch);
?>
                                       <div class="col-lg-12 append4" >
                                          <div class="col-lg-3">
                                             <div class="form-group">
                                                <label for="suplr_id">Month</label>
                                                <div class='input-group date' id='datetimepicker2'>
                                                   <input type="text" name="months[]" id="datepicker2" class="form-control" placeholder="mm-yyyy(Enter Month)" value="<?php echo $md_ftch_rs->months; ?>" autocomplete="off" readonly>
                                                   <span class="input-group-addon">
                                                   <span class="glyphicon glyphicon-calendar"></span>
                                                   </span>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="col-lg-3">
                                             <div class="form-group">
                                                <label for="suplr_id">Amount</label>
                                                <input type="text" name="amounts[]" id="documents" class="form-control" placeholder="Amounts" value="<?php echo $md_ftch_rs->amount; ?>" readonly>
                                             </div>
                                          </div>
                                          <input type="hidden" name="uniid" id="uniid" value="<?php echo $ftch->unique_id; ?>">
                                          
                                       </div>
                                       <?php $m++;
            }
        } ?>
                                    </div>
                                    <div class="col-lg-12" style="margin-bottom: 20px; margin-right: 20px;">
                                    </div>
                                    <!--Checking Row Id to display Message.-->
                                    <div class="col-lg-12" style="margin-bottom:20px;">
                                       <?php ?>
                                       <div class="col-lg-6 col-md-4">
                                          <table class="table table-dark table-hover table-striped" style="border:1px;border-color:#D0D3D4; ">
                                             <thead class="thead-dark" style="background-color: darkgray;" >
                                                <tr>
                                                   <th>Sl no.</th>
                                                   <th>Date</th>
                                                   <th>Message</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <?php
        $hrentry_msg = mysqli_query($con, "SELECT `hr_message`, `message_on` FROM  `hr_fnf_hrentrymsg` WHERE `resig_id` = '$fnf_id'");
        $i = 1;
        while ($hrentry_msg_rs = mysqli_fetch_object($hrentry_msg))
        {
?>
                                                <tr>
                                                   <td><?php echo $i; ?></td>
                                                   <td>
                                                      <?php $mdate = $hrentry_msg_rs->message_on;
            $vdate = date('Y-m-d', strtotime($mdate));
            echo $vdate; ?>
                                                   </td>
                                                   <td><?php echo $hrentry_msg_rs->hr_message; ?></td>
                                                </tr>
                                                <?php $i++;
        } ?>
                                             </tbody>
                                          </table>
                                       </div>
                                    </div>
                                 </fieldset>
                                 <!-- END OF OFFICIAL DETAILS -->
                              </div>
                              <!-- END OF PANEL BODY -->
                           </div>
                           <!-- END OF PANEL DEFAULT -->
                           <?php
    } //Closing of Inner else.
    
} //closing of first if/main if of hr form.
//***************Not exist.
else
{
?>
                           <!--If data not exist then show the form with fetching data with no messages-->
                           <!-- START OF OFFICIAL DETAILS -->
                           <div class="panel panel-default">
                              <?php $hrID = array("24"); //--------------------- Setting Up the user id's for HR.
    if (!in_array($_SESSION['ERP_SESS_ID'], $hrID))
    {

        $property1 = 'readonly';

    }
    else
    {
        $property1 = '';
    } ?>
                              <div class="panel-body">
                                 <fieldset style="margin-left: 10px;">
                                    <legend>
                                       <h5><b style="color: #752c2c;">HR Details:</b></h5>
                                    </legend>
                                    <form action="fnfsettlement_appr_pro.php" method="post">
                                       <?php $fnf_id = $_GET['id'];
    $memp_id = $_GET['memp_id'];

    $srvc_reg_id = $_GET['srvc_id'];
    //$ftchdata = mysqli_query($con,"SELECT x.*,y.id as memp_id, y.fullname, k.dept_name, l.lname FROM `fin_fnf` x, `mstr_emp` y, `hr_department` k, `hr_location` l WHERE x.`emp`=y.`id` AND x.dept_id = k.id AND x.loc_id=l.id AND y.`id`='$memp_id' ");
    

    $ftchdata = mysqli_query($con, "SELECT x.*, a.`lname`, a.`deptId`, a.`dept_name`, a.`fullname`, a.`gross` FROM `fin_fnf` x, (SELECT k.`dept_name`, k.`id` as deptId, l.`lname`, y.`id`, y.`fullname`, z.`gross` FROM `hr_employee_service_register` z, `mstr_emp` y, `hr_department` k, `hr_location` l WHERE z.`ref_id` = 0 AND z.`emp_name` = y.`id` AND z.`department_id` = k.`id` AND z.`location_id`=l.`id` AND y.`id` = '$memp_id' UNION ALL SELECT k.`dept_name`, k.`id` as deptId, l.`lname`, y.`id`, y.`fullname`, z.`gross` FROM `hr_employee_service_register` z, `mstr_emp` y, `hr_department` k, `hr_location` l WHERE z.`ref_id` <> 0 AND y.`mstr_ref_id` = z.`ref_id` AND z.`department_id` = k.`id` AND z.`location_id`=l.`id` AND y.`id` = '$memp_id') AS a WHERE x.`emp` = a.`id` AND x.`id` = '$fnf_id'");
    $ftchdata_rs = mysqli_fetch_object($ftchdata);
?>
                                       <div class="col-lg-12">
                                          <div class="col-lg-4 col-md-6">
                                             <div class="form-group">
                                                <label for="emp">Name</label>
                                                <input type="text" name="fullname" id="fullname" class="form-control" value="<?php echo $ftchdata_rs->fullname; ?>" readonly>
                                                <input type="hidden" name="emp" id="emp" class="form-control" value="<?php echo $memp_id; ?>" readonly>
                                                <input type="hidden" name="resig_id" id="resig_id" class="form-control" value="<?php echo $fnf_id; ?>" readonly>
                                                <input type="hidden" name="srvc_reg_id" id="srvc_reg_id" class="form-control" value="<?php echo $srvc_reg_id; ?>" readonly>
                                             </div>
                                          </div>
                                          <div class="col-lg-4 col-md-6">
                                             <div class="form-group">
                                                <label for="doj">Date of Joing</label>
                                                <input type="text" name="doj" id="doj" class="form-control" placeholder="Date of Joining" autocomplete="off" value="<?php echo $ftchdata_rs->joindt; ?>" readonly>
                                             </div>
                                          </div>
                                          <div class="col-lg-4 col-md-6">
                                             <div class="form-group">
                                                <label for="dept_id">Department</label>
                                                <input type="text" name="dept_name" id="dept_name" class="form-control" placeholder="Department" autocomplete="off" value="<?php echo $ftchdata_rs->dept_name; ?>" readonly>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-12">
                                          <div class="col-lg-4 col-md-6">
                                             <div class="form-group">
                                                <label for="loc_id">Location</label>
                                                <input type="text" name="loc_name" id="loc_name" class="form-control" value="<?php echo $ftchdata_rs->lname; ?>" readonly>
                                             </div>
                                          </div>
                                          <div class="col-lg-3 col-md-6">
                                             <div class="form-group">
                                                <label for="resigndt">Date of Resignation</label>
                                                <input type="text" name="resigndt" id="resigndt" class="form-control" placeholder="Resignation Date" autocomplete="off" value="<?php echo $ftchdata_rs->regndt; ?>"readonly>
                                             </div>
                                          </div>
                                          <div class="col-lg-5 col-md-8">
                                             <div class="form-group">
                                                <label for="lwd">Last Working Day</label>
                                                <input type="text" name="lwd" id="lwd" class="form-control" placeholder="Resignation Date" autocomplete="off" value="<?php echo $ftchdata_rs->lastdt; ?>" readonly>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-12">
                                          <div class="col-lg-4 col-md-6">
                                             <div class="form-group">
                                                <label for="twd">Total Working Day</label>
                                                <div class="input-group">
                                                   <input type="text" name="twd" id="twd" class="form-control" value="<?php echo $ftchdata_rs->totalprd; ?>" readonly>
                                                   <span class="input-group-addon" style="font-weight: bolder;">Days</span>
                                                </div>
                                             </div>
                                          </div>
                                          <?php
    $ftchlb = mysqli_query($con, "SELECT per_month_1st_date, monthly_ob FROM hr_add_monthly_leave WHERE emp_id='$srvc_reg_id' ORDER BY `id` DESC");
    $ftchlbrw = mysqli_num_rows($ftchlb);
    $ftchlbrs = mysqli_fetch_object($ftchlb);
    if ($ftchlbrw > 0)
    {
        $lb = $ftchlbrs->monthly_ob;
        $cdate_formated = $ftchlbrs->per_month_1st_date;

    }
    else
    {
        $lb = 0;
        $cdate_formated = date('Y-m-d');
    }

    $c_year = date('Y', strtotime($cdate_formated));
    $c_month = date('m', strtotime($cdate_formated));

    $chk_qry2t = mysqli_query($con, "SELECT x.`fh`, y.`sh`, z.`flh` FROM (SELECT COUNT(a.`first_half`) as fh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$memp_id' AND b.`first_approve_status`='1' AND a.cancel_status <> '1' AND MONTH(a.`dated`) = '$c_month' AND YEAR(a.`dated`) = '$c_year' AND a.`first_half` = '1st_half') AS x, (SELECT COUNT(a.`second_half`) sh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$memp_id' AND b.`first_approve_status`='1' AND a.cancel_status <> '1' AND MONTH(a.`dated`) = '$c_month' AND YEAR(a.`dated`) = '$c_year' AND a.`second_half` = '2nd_half') AS y, (SELECT COUNT(a.`fullday`) AS flh FROM `hr_chk_leave` a, `hr_leave_app` b WHERE a.`unique_id`=b.`unique_id` AND b.`created_by` = '$memp_id' AND b.`first_approve_status`='1' AND a.cancel_status <> '1' AND MONTH(a.`dated`) = '$c_month' AND YEAR(a.`dated`) = '$c_year' AND a.`fullday`='fullday') AS z");

    $chk_res2t = mysqli_fetch_assoc($chk_qry2t);

    $ftch2t = $chk_res2t['fh'];
    $ftch3t = $chk_res2t['sh'];
    $ftch4t = $chk_res2t['flh'];

    if (isset($ftch2t))
    {
        $fthlt = $ftch2t * 0.5;
    }
    else
    {
        $fthlt = 0;
    }
    if (isset($ftch3t))
    {
        $ftslt = $ftch3t * 0.5;
    }
    else
    {
        $ftslt = 0;
    }
    if (isset($ftch4t))
    {
        $ftfldt = $ftch4t;
    }
    else
    {
        $ftfldt = 0;
    }

    $allt = $fthlt + $ftslt + $ftfldt;

    $avl_blnc1 = ($lb) - $allt;

    if ($avl_blnc1 <= 0)
    {
        $avl_blnc1 = 0;
    }

    $total_gross_amt = $ftchdata_rs->gross;
     $gross_amt = round($total_gross_amt / 30 * $avl_blnc1);
    $diff = $ftchdata_rs->noticeprd_apc - $ftchdata_rs->noticeprd;
        $pds = round($total_gross_amt / 30);

?>
                                          <div class="col-lg-4 col-md-6">
                                             <div class="form-group">
                                                <label for="lvb">Leave Balance</label>
                                                <div class="input-group">
                                                   <input type="text" name="lvb" id="lvb" class="form-control" placeholder="Leave Balance" autocomplete="off" value="<?php echo $avl_blnc1; ?>" readonly>
                                                   <span class="input-group-addon" style="font-weight: bolder;">Days</span>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="col-lg-4 col-md-6">
                                             <div class="form-group">
                                                <label for="lvencshmnt">Leave Encashment</label>
                                                <input type="text" name="lvec" id="lvencshmnt" class="form-control" placeholder="Leave Encashment" autocomplete="off" value="<?php echo  $gross_amt; ?>" readonly>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-12">
                                          <div class="col-lg-4 col-md-6">
                                             <div class="form-group">
                                                <label for="loc_id">Notice Period</label>
                                                <div class="input-group">
                                                   <input type="text" name="noticeprd" id="noticeprd" class="form-control" value="<?php echo $ftchdata_rs->noticeprd; ?>" readonly>
                                                   <span class="input-group-addon" style="font-weight: bolder;">Days</span>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="col-lg-4 col-md-6">
                                             <div class="form-group">
                                                <label for="resigndt">Notice Period(APC)</label>
                                                <div class="input-group">
                                                   <input type="text" name="noticeprdapc" id="noticeprd_apc" class="form-control" placeholder="Notice Period(APC)" autocomplete="off" value="<?php echo $ftchdata_rs->noticeprd_apc; ?>" readonly>
                                                   <span class="input-group-addon" style="font-weight: bolder;">Days</span>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="col-lg-4 col-md-6">
                                             <div class="form-group">
                                                <label for="hr_clearance">Clearance</label>
                                                <div class="form-group">
                                                   <select class="form-control" name="hr_clearance" id="hr_clearance" <?php echo $property1; ?> required>
                                                      <option value="yes">Yes</option>
                                                      <option value="no">No</option>
                                                   </select>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-12">
                                          <div class="col-lg-4 col-md-6">
                                             <div class="form-group">
                                                <label for="leaversn">Reason of Leave</label>
                                                <textarea name="leaversn" id="leaversn" class="form-control" rows="4" placeholder="Explain the reason of leave" style="resize: none;" readonly><?php echo $ftchdata_rs->leaversn; ?></textarea>
                                             </div>
                                          </div>
                                          <div class="col-lg-4 col-md-6">
                                             <div class="form-group">
                                                <label for="comm_details">Communication Address</label>
                                                <textarea name="comm_details" id="comm_details" class="form-control" rows="4" placeholder="Enter communication Address" style="resize: none;" <?php echo $property1; ?> required></textarea>
                                             </div>
                                          </div>
                                          <div class="col-lg-4 col-md-6">
                                             <div class="form-group">
                                                <label for="hr_message">Message</label>
                                                <textarea name="hr_message" id="hr_message" class="form-control" rows="4" placeholder="Enter Message" style="resize: none;" <?php echo $property1; ?> required></textarea>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-12">
                                       </div>
                                      <?php  $chk_salbid = mysqli_query($con,"SELECT m.* FROM (SELECT x.`mstr_id`, x.`pmonth`, x.`pyear`, x.`pd`  FROM  `hr_attendance_monthly_details` x, `hr_attendance_appr_details` y WHERE y.`m_actn`='1' AND y.`hamd_req_id` = x.`unique_id` AND x.`mstr_id` = '$memp_id') AS m LEFT JOIN (SELECT x.*  FROM  `hr_employee_salary_report` x, `hr_employee_salary_processing` y WHERE x.`unique_id` = y.`id` AND y.`status`='0' AND x.`emp_id` = '$memp_id') AS n ON  n.`emp_id` = m.`mstr_id`");                  
if (mysqli_num_rows($chk_salbid) > 0) {
?>
                                       <div class="input_fields_wrap3" id="fst_append">
                                          <div class="col-lg-12">
                                             <div class="col-lg-2 col-md-6">
                                                <label for="documents">Salary Balance</label>
                                             </div>
                                             <div class="col-lg-10 col-md-6">
                                             <?php
    
    while ($hrentry_salb_rs = mysqli_fetch_object($chk_salbid)) {

         $monthdt = $hrentry_salb_rs->pyear.'-'.$hrentry_salb_rs->pmonth;

         $working_days =  $hrentry_salb_rs->pd;
                       

      $year = $hrentry_salb_rs->pyear;
      $month = $hrentry_salb_rs->pmonth;

      $d=cal_days_in_month(CAL_GREGORIAN,$month,$year);
      $last_date = $year.'-'.$month.'-'.$d.' 00:00:00';

      $monthdt = $year.'-'.$month;

      $sql_fetchm = mysqli_query($con,"SELECT * FROM `hr_employee_service_register` WHERE  `id` = '$srvc_reg_id' AND `emp_srvc_reg_update` = '1'");

      $fetchm = mysqli_fetch_object($sql_fetchm);

      $query9 = mysqli_query($con, "SELECT `basic`, `inc_present_ctc`, `consolidated_or_not` FROM `hr_assignment_increment_archive` WHERE `inc_final_status`='Raised' AND `row_id` = '$srvc_reg_id' AND `from_dt` >= '$monthdt' ORDER BY `id` DESC");                          
                           $count4 = mysqli_num_rows($query9);
        if ($count4 > 0)
        {
        $exp = mysqli_fetch_object($query9);
        $basic = $exp->basic;
        $ca = $exp->ca; 
        $ma = $exp->ma;
        $hra = $exp->hra;
        $ctc = $exp->inc_present_ctc;
        $consolidated=$exp->consolidated_or_not;
        }
        else{
         $basic = $fetchm->basic; 
         $ca = $fetchm->ca; 
         $ma = $fetchm->ma;
         $hra = $fetchm->hra;
         $ctc = $fetchm->total_ctc;
         $consolidated=$fetchm->consolidated_or_not;  
        } 


                           $ctc_pay = $ctc/$d*$working_days;                        
                          if (isset($consolidated) && ($consolidated=='No' || $consolidated=='n/a')) {
                            $query1 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'EPF EMPLOYEE' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                          $exp1 = mysqli_fetch_object($query1);
                          $epf_rate = $exp1->value;
                         $epf = $basic*$epf_rate/100;                           
                          $query2 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI EMPLOYER' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                          $exp2 = mysqli_fetch_object($query2);
                          $esi_rate = $exp2->value;                         
                          $gross =  ($ctc - $epf) * 100 / (100 + $esi_rate);
                          $query3 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI APPLICABLE UPTO' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                          $exp3 = mysqli_fetch_object($query3);
                          $esi_upto = $exp3->value;
                          if($gross>$esi_upto) {                            
                            $total_gross = $ctc - $epf;
                            $esi_appli = 'No';
                            $esi_emye = 0;
                            $esi_empr=0;
                          }  else {
                            $total_gross = $gross;
                            $esi_appli = 'Yes';
                            $query4 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI EMPLOYEE' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                          $exp4 = mysqli_fetch_object($query4);
                          $esi_emye = $total_gross * $exp4->value/100;
                          $esi_empr = $gross*$esi_rate/100;         
                          }
                          } else{ $epf = 0; $esi = 0; $total_gross = $ctc;$esi_emye=0; $esi_empr=0; }
                          $basic1 = $basic/$d*$working_days; 
                          $ca = $ca/$d*$working_days; 
                          $ma = $ma/$d*$working_days;
                          $hra = $hra/$d*$working_days;
                          $sp = $ctc_pay - ( $basic1 + $hra + $ca + $ma ); 
                                                                                                   
                          /*$result = mysqli_query($con,"SELECT SUM(z.emi) as paid  FROM  `hr_earlysalary_request` x, `hr_earlysalary_emi_details` z WHERE x.`early_sal_req_id` = z.`early_sal_req_id` AND x.`fullname_id` = '$memp_id' AND z.`espay_status` IN('1','3') AND x.`esadv_id` != '' AND z.month= '$monthdt' GROUP BY z.`early_sal_req_id`");
                           $rs =mysqli_fetch_object($result); 
                           $result1 = mysqli_query($con,"SELECT SUM(z.emi_amount) as paid  FROM  `hr_advanceloan_request` x, `hr_advloan_emi_month_details` z WHERE x.`req_id` = z.`req_id` AND x.`fullname_id` = '$memp_id' AND z.`pay_status`  IN('1','3')AND z.`my_details`= '$monthdt' GROUP BY z.`req_id`");
                           $rs1 =mysqli_fetch_object($result1); 
                           $result2 = mysqli_query($con,"SELECT SUM(z.amount_paid) as paid  FROM  `hr_assetfinance_request` x, `hr_assetfinance_emi_month_details` z WHERE x.`af_req_id` = z.`af_req_id` AND x.`name_id` = '$memp_id' AND z.`pay_status` IN('1','3')AND z.`my_details`= '$monthdt' GROUP BY z.`req_id`");
                           $rs2 =mysqli_fetch_object($result2); */
                           $total_gross1 = $total_gross/$d*$working_days;
                           $esi_emye1 = $esi_emye/$d*$working_days;
                           $epf1 = $epf/$d*$working_days;
                           $net = $total_gross1 - ($esi_emye1 + $epf1);

                           $result2 = mysqli_query($con,"SELECT x.* FROM `hr_mstr_deductions` x, `hr_monthly_deduction` y WHERE y.`deduction_id` = x.`id` AND y.month = '$monthdt' AND x.`status` = '1' GROUP BY x.`id` ");
                                   $total_appr_amount = 0; 
                                  while($fetch2=mysqli_fetch_object($result2))
      {  

                            $emidetails = mysqli_query($con , "SELECT SUM(y.`appr_amount`) as amount FROM `hr_monthly_deduction` x, `hr_monthly_deduction_list` y WHERE x.`uniqueid` = y.`uniqueid` AND x.`deduction_id` = '$fetch2->id' AND x.`month` = '$monthdt' AND x.`approval_status` = '2' AND y.`emp_srvc_reg_id` = '$srvc_reg_id' GROUP BY y.`emp_srvc_reg_id`");
                   $fetchemidetails = mysqli_fetch_object($emidetails);
$appr_amount = $fetchemidetails->amount;
               
 $total_appr_amount = $total_appr_amount + round($appr_amount);       
    } $total_net = $net - $total_appr_amount; 
?>
<div class="row">
                                             <div class="col-lg-5 col-md-4">
                                                <div class="form-group">
                                                   <div class='input-group date' id='datetimepicker1'>
                                                      <input type="text" name="months[]" id="datepicker1" class="form-control" placeholder="mm-yyyy(Enter Month)" autocomplete="off" value="<?php echo $monthdt;?>" readonly>
                                                      <span class="input-group-addon">
                                                      <span class="glyphicon glyphicon-calendar"></span>
                                                      </span>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="col-lg-5 col-md-4">
                                                <div class="form-group">
                                                   <input type="text" name="amounts[]" id="documents" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only" value="<?php echo round($total_net);?>" class="form-control" placeholder="Amounts" readonly>
                                                </div>
                                             </div>
                                         </div>
                                             <?php }?>
                                         </div>
                                          </div>
                                       </div><?php
                                       } ?>
                                       <div class="col-lg-12" style="margin-bottom: 20px; margin-right: 20px;">
                                          <?php $hrID = array("24"); //--------------------- Setting Up the user id's for HR.
    if (in_array($_SESSION['ERP_SESS_ID'], $hrID))
    { ?>
                                          <input type="submit" name="submit_hr" id="submit_hr" value="SUBMIT" class="btn btn-success mr-2" style="float:right;">
                                          <?php
    } ?>
                                       </div>
                                    </form>
                                 </fieldset>
                                 <!-- END OF OFFICIAL DETAILS -->
                              </div>
                              <!-- END OF PANEL BODY -->
                           </div>
                           <!-- END OF PANEL DEFAULT -->
                           <?php
} // ending of hr main else part
 ?>
                           <!------------------End  OF HR Tab-->                                  
                        </div>
                        <!------------------Start OF Department Head Tab-->                 
                        <div class="tab-pane" id="dept_head">
                           <?php $fnf_iddp = $_GET['id'];
$memp_iddp = $_GET['memp_id'];

$srvc_reg_iddp = $_GET['srvc_id'];
$exst2 = mysqli_query($con, "SELECT `resig_id`, `dept_clearance` FROM `hr_fnf_deptentry` WHERE `resig_id` = '$fnf_iddp'");
$dept_rw = mysqli_num_rows($exst2);
//**************Exist .
if ($dept_rw > 0)
{

    $clrnc_rs2 = mysqli_fetch_object($exst2);
    // checking for clearance
    //**************Exist but have clearance
    if ($clrnc_rs2->dept_clearance == 'no')
    {
?>
                           <div class="panel panel-default">
                              <div class="panel-body">
                                 <!-- START OF OFFICIAL DETAILS -->
                                 <?php
        $fnf_resigid = $_GET['id'];

        $memp_iddh = $_GET['memp_id'];

        $srvc_reg_iddh = $_GET['srvc_id'];
?>
                                 <?php
        $deptId = $ftchdata_rs->deptId;
        $result1 = mysqli_query($con, "SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` = 0 AND x.`emp_name`= y.`id` AND y.`status`='1' AND x.department_id='$deptId' AND x.`hierarchy_level`='1' UNION ALL SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` <> 0 AND y.`mstr_ref_id` = x.`ref_id` AND y.`status`='1' AND x.department_id='$deptId' AND x.`hierarchy_level`='1'");

        while ($prfq = mysqli_fetch_object($result1))
        {
            $deptID[] = $prfq->empID;

        } //$deptID1 = array("2","16","18","19","53","82","89","174","175","345","312","427","74"); //--------------------- Setting Up the user id's for Dept.
        if (!in_array($_SESSION['ERP_SESS_ID'], $deptID1))
        {
            $propertydeptup = 'readonly';

        }
        else
        {
            $propertydeptup = '';

        }
?>
                                 <?php $ftchdept = mysqli_query($con, "SELECT * FROM `hr_fnf_deptentry` WHERE `resig_id`= '$fnf_resigid'");
        $ftchdept_rs = mysqli_fetch_object($ftchdept); ?>
                                 <fieldset style="margin-left: 10px;">
                                    <legend>
                                       <h5><b style="color: #752c2c;">Department Details:</b></h5>
                                    </legend>
                                    <form action="fnfsettlement_appr_pro.php" method="post">
                                       <div class="col-lg-10">
                                          <div class="col-lg-3 col-md-6">
                                             <label for="dochndover">Documents Handover?</label>
                                          </div>
                                          <div class="col-lg-2 col-md-6">
                                             <div class="form-group">
                                                <input type="hidden" name="emp" id="emp" class="form-control" value="<?php echo $memp_iddh; ?>" readonly>
                                                <input type="hidden" name="resig_id" id="resig_id" class="form-control" value="<?php echo $fnf_resigid; ?>" readonly>
                                                <input type="hidden" name="service" id="service" class="form-control" value="<?php echo $srvc_reg_iddh; ?>" readonly>
                                                <select class="form-control" name="dochndover" id="dochndover1" <?php echo $propertydeptup; ?>>
                                                   <option value="<?php echo $ftchdept_rs->dochndover; ?>"><?php echo $ftchdept_rs->dochndover; ?></option>
                                                   <option >----------</option>
                                                   <option value="yes">Yes</option>
                                                   <option value="no">No</option>
                                                </select>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="input_fields_wrap5" id="fst_append1">
                                          <?php $doc_resig = $_GET['id'];
        $doc_dtlexst = mysqli_query($con, "SELECT `id` FROM `hr_fnf_dept_dochndover` WHERE `resig_id` = '$doc_resig'");
        if (mysqli_num_rows($doc_dtlexst) <= 0)
        { ?>
                                          <div class="col-lg-10">
                                             <div class="col-lg-3 col-md-6">
                                                <label for="documents">If Yes</label>
                                             </div>
                                             <div class="col-lg-4 col-md-4">
                                                <div class="form-group">
                                                   <textarea name="documents[]" id="documents" class="form-control" placeholder="Documents Details" rows="1" <?php echo $propertydeptup; ?>></textarea>
                                                </div>
                                             </div>
                                             <div class="col-lg-2 col-md-2">
                                                <div class="form-group">
                                                   <?php
            $deptId = $ftchdata_rs->deptId;
            $result1 = mysqli_query($con, "SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` = 0 AND x.`emp_name`= y.`id` AND y.`status`='1' AND x.department_id='$deptId' AND x.`hierarchy_level`='1' UNION ALL SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` <> 0 AND y.`mstr_ref_id` = x.`ref_id` AND y.`status`='1' AND x.department_id='$deptId' AND x.`hierarchy_level`='1'");

            while ($prfq = mysqli_fetch_object($result1))
            {
                $deptID1[] = $prfq->empID;

            } //$deptID1 = array("2","16","18","19","53","82","89","174","175","345","312","427","74"); //--------------------- Setting Up the user id's for Dept.
            if (in_array($_SESSION['ERP_SESS_ID'], $deptID1))
            { ?>
                                                   <button class="btn btn-primary btn-xs add_field_button5">+</button>
                                                   <?php
            } ?>
                                                </div>
                                             </div>
                                          </div>
                                          <?php
        }
        else
        { ?>
                                          <div class="col-lg-10">
                                             <div class="col-lg-3 col-md-6">
                                                <label for="documents">Documents:</label>
                                             </div>
                                             <div class="col-lg-1" style="margin-top: 10px;">
                                                <div class="form-group" id="addv"><br>
                                                   <?php
            $deptId = $ftchdata_rs->deptId;
            $result1 = mysqli_query($con, "SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` = 0 AND x.`emp_name`= y.`id` AND y.`status`='1' AND x.department_id='$deptId' AND x.`hierarchy_level`='1' UNION ALL SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` <> 0 AND y.`mstr_ref_id` = x.`ref_id` AND y.`status`='1' AND x.department_id='$deptId' AND x.`hierarchy_level`='1'");

            while ($prfq = mysqli_fetch_object($result1))
            {
                $deptID1[] = $prfq->empID;

            }

            //$deptID1 = array("2","16","18","19","53","82","89","174","175","345","312","427","74"); //--------------------- Setting Up the user id's for Dept.
            if (in_array($_SESSION['ERP_SESS_ID'], $deptID1))
            { ?>
                                                   <button id="addrem" class="btn btn-xs btn-primary add_field_button5">+</button>
                                                   <?php
            } ?>
                                                </div>
                                             </div>
                                          </div>
                                          <?php
            $doc_resig = $_GET['id'];
            $doc_ftch = mysqli_query($con, "SELECT * FROM `hr_fnf_dept_dochndover` WHERE `resig_id` = '$doc_resig'");
            $s = 1;
            $doc_row = mysqli_num_rows($doc_ftch);

            for ($i = 0;$i < $doc_row;$i++)
            {

                $doc_ftch_rs = mysqli_fetch_object($doc_ftch);
?>
                                          <div class="col-lg-10 append5" >
                                             <div class="col-lg-3 col-md-6">
                                             </div>
                                             <div class="col-lg-4 col-md-4">
                                                <div class="form-group">
                                                   <textarea name="documents[]" id="documents" class="form-control" placeholder="Documents Details" rows="1" <?php echo $propertydeptup; ?>><?php echo $doc_ftch_rs->document ?></textarea>
                                                </div>
                                             </div>
                                             <?php
                $deptId = $ftchdata_rs->deptId;
                $result1 = mysqli_query($con, "SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` = 0 AND x.`emp_name`= y.`id` AND y.`status`='1' AND x.department_id='$deptId' AND x.`hierarchy_level`='1' UNION ALL SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` <> 0 AND y.`mstr_ref_id` = x.`ref_id` AND y.`status`='1' AND x.department_id='$deptId' AND x.`hierarchy_level`='1'");

                while ($prfq = mysqli_fetch_object($result1))
                {
                    $deptID1[] = $prfq->empID;

                }
                //$deptID1 = array("2","16","18","19","53","82","89","174","175","345","312","427","74"); //--------------------- Setting Up the user id's for Dept.
                if (in_array($_SESSION['ERP_SESS_ID'], $deptID1))
                { ?>
                                             <button id="remove_field5" class="btn btn-xs btn-danger remove_field5" style="margin-top: 5px;">X</button>
                                             <?php
                } ?>
                                          </div>
                                          <?php $s++;
            }
        } ?>
                                       </div>
                                       <div class="input_fields_wrap6" id="6th_append">
                                          <?php $pndng_resig = $_GET['id'];
        $pndng_dtlexst = mysqli_query($con, "SELECT `id` FROM `hr_fnf_dept_pndngwork` WHERE `resig_id` = '$pndng_resig'");
        if (mysqli_num_rows($pndng_dtlexst) <= 0)
        { ?>
                                          <div class="col-lg-10">
                                             <div class="col-lg-3 col-md-6">
                                                <label for="pendworks">Pending Work:</label>
                                             </div>
                                             <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                   <textarea name="pndngworks[]" id="pndngworks" class="form-control" placeholder="Pending Details" rows="1" <?php echo $propertydeptup; ?>></textarea>
                                                </div>
                                             </div>
                                             <div class="col-lg-2 col-md-2">
                                                <div class="form-group">
                                                   <?php
            $deptId = $ftchdata_rs->deptId;
            $result1 = mysqli_query($con, "SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` = 0 AND x.`emp_name`= y.`id` AND y.`status`='1' AND x.department_id='$deptId' AND x.`hierarchy_level`='1' UNION ALL SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` <> 0 AND y.`mstr_ref_id` = x.`ref_id` AND y.`status`='1' AND x.department_id='$deptId' AND x.`hierarchy_level`='1'");

            while ($prfq = mysqli_fetch_object($result1))
            {
                $deptID1[] = $prfq->empID;

            }
            //$deptID1 = array("2","16","18","19","53","82","89","174","175","345","312","427","74"); //--------------------- Setting Up the user id's for Dept.
            if (in_array($_SESSION['ERP_SESS_ID'], $deptID1))
            { ?>
                                                   <button class="btn btn-primary btn-xs add_field_button6">+</button>
                                                   <?php
            } ?>
                                                </div>
                                             </div>
                                          </div>
                                          <?php
        }
        else
        { ?>
                                          <div class="col-lg-10">
                                             <div class="col-lg-3 col-md-6">
                                                <label for="pending_work">Pending Work:</label>
                                             </div>
                                             <div class="col-lg-1" style="margin-top: 10px;">
                                                <div class="form-group" id="addv"><br>
                                                   <?php
            $deptId = $ftchdata_rs->deptId;
            $result1 = mysqli_query($con, "SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` = 0 AND x.`emp_name`= y.`id` AND y.`status`='1' AND x.department_id='$deptId' AND x.`hierarchy_level`='1' UNION ALL SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` <> 0 AND y.`mstr_ref_id` = x.`ref_id` AND y.`status`='1' AND x.department_id='$deptId' AND x.`hierarchy_level`='1'");
            while ($prfq = mysqli_fetch_object($result1))
            {
                $deptID1[] = $prfq->empID;

            }
            //$deptID1 = array("2","16","18","19","53","82","89","174","175","345","312","427","74"); //--------------------- Setting Up the user id's for Dept.
            if (in_array($_SESSION['ERP_SESS_ID'], $deptID1))
            { ?>
                                                   <button id="addrem" class="btn btn-xs btn-primary add_field_button6">+</button>
                                                   <?php
            } ?>
                                                </div>
                                             </div>
                                          </div>
                                          <?php
            $pndng_resig2 = $_GET['id'];
            $pndng_ftch = mysqli_query($con, "SELECT * FROM `hr_fnf_dept_pndngwork` WHERE `resig_id` = '$pndng_resig2'");
            $s = 1;
            $pndng_row = mysqli_num_rows($pndng_ftch);

            for ($i = 0;$i < $pndng_row;$i++)
            {

                $pndng_ftch_rs = mysqli_fetch_object($pndng_ftch);
?>
                                          <div class="col-lg-10 append6">
                                             <div class="col-lg-3 col-md-6">
                                             </div>
                                             <div class="col-lg-4 col-md-4">
                                                <div class="form-group">
                                                   <textarea name="pndngworks[]" id="pndngworks" class="form-control" placeholder="Pending Work Details" rows="1" <?php echo $propertydeptup; ?>><?php echo $pndng_ftch_rs->pndngwork; ?></textarea>
                                                </div>
                                             </div>
                                             <?php
                $deptId = $ftchdata_rs->deptId;
                $result1 = mysqli_query($con, "SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` = 0 AND x.`emp_name`= y.`id` AND y.`status`='1' AND x.department_id='$deptId' AND x.`hierarchy_level`='1' UNION ALL SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` <> 0 AND y.`mstr_ref_id` = x.`ref_id` AND y.`status`='1' AND x.department_id='$deptId' AND x.`hierarchy_level`='1'");

                while ($prfq = mysqli_fetch_object($result1))
                {
                    $deptID1[] = $prfq->empID;

                }
                //$deptID1 = array("2","16","18","19","53","82","89","174","175","345","312","427","74"); //--------------------- Setting Up the user id's for Dept.
                if (in_array($_SESSION['ERP_SESS_ID'], $deptID1))
                { ?>
                                             <button id="remove_field6" class="btn btn-xs btn-danger remove_field6" >X</button>
                                             <?php
                } ?>
                                          </div>
                                          <?php $s++;
            }
        } ?>
                                       </div>
                                       <div class="col-lg-10">
                                          <div class="col-lg-3 col-md-6">
                                             <label for="dept_message">Message:</label>
                                          </div>
                                          <div class="col-lg-6 col-md-6">
                                             <div class="form-group">
                                                <textarea name="dept_message" id="dept_message" class="form-control" rows="4" placeholder="Enter Message." style="resize: none;" <?php echo $propertydeptup; ?> required></textarea>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-10">
                                          <div class="col-lg-3 col-md-6">
                                             <label for="dept_clearance">Clearance:</label>
                                          </div>
                                          <div class="col-lg-2 col-md-6">
                                             <div class="form-group">
                                                <select class="form-control" name="dept_clearance" id="dept_clearance" <?php echo $propertydeptup; ?> required>
                                                   <option value="<?php echo $ftchdept_rs->dept_clearance; ?>"><?php echo $ftchdept_rs->dept_clearance; ?></option>
                                                   <option >-----------</option>
                                                   <option value="yes">Yes</option>
                                                   <option value="no">No</option>
                                                </select>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-10" style="margin-bottom:20px; margin-right:100px;">
                                          <?php
        $deptId = $ftchdata_rs->deptId;
        $result1 = mysqli_query($con, "SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` = 0 AND x.`emp_name`= y.`id` AND y.`status`='1' AND x.department_id='$deptId' AND x.`hierarchy_level`='1' UNION ALL SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` <> 0 AND y.`mstr_ref_id` = x.`ref_id` AND y.`status`='1' AND x.department_id='$deptId' AND x.`hierarchy_level`='1'");

        while ($prfq = mysqli_fetch_object($result1))
        {
            $deptID1[] = $prfq->empID;

        }

        //$deptID1 = array("2","16","18","19","53","82","89","174","175","345","312","427","74"); //--------------------- Setting Up the user id's for Dept.
        if (in_array($_SESSION['ERP_SESS_ID'], $deptID1))
        { ?>
                                          <input type="submit" name="submit_dept" id="submit_dept" value="UPDATE" class="btn btn-success mr-2" style="float:right;">
                                          <?php
        } ?>
                                       </div>
                                       <div class="col-lg-12" style="margin-bottom:20px;">
                                          <div class="col-lg-9 col-md-4">
                                             <lable>
                                                <h5><b style="color: #752c2c;"><u>Message Details:</u></b></h5>
                                             </lable>
                                             <table class="table table-dark table-hover table-striped" style="border:1px;border-color:#D0D3D4; ">
                                                <thead>
                                                   <tr>
                                                      <th>Sl no.</th>
                                                      <th>Date</th>
                                                      <th>Message</th>
                                                   </tr>
                                                </thead>
                                                <tbody>
                                                   <?php
        $resig_id = $_GET['id'];
        $deptentry_msg = mysqli_query($con, "SELECT `dept_message`, `msg_on` FROM  `hr_fnf_deptentrymsg` WHERE `resig_id` = '$resig_id'");
        $i = 1;
        //echo mysqli_error($con);
        while ($deptentry_msg_rs = mysqli_fetch_object($deptentry_msg))
        {
?>
                                                   <tr>
                                                      <td><?php echo $i; ?></td>
                                                      <td><?php $nomsgdt = $deptentry_msg_rs->msg_on;
            $nomsgdt1 = date('Y-m-d', strtotime($nomsgdt));
            echo $nomsgdt1; ?></td>
                                                      <td><?php echo $deptentry_msg_rs->dept_message; ?></td>
                                                   </tr>
                                                   <?php $i++;
        } ?>
                                                </tbody>
                                             </table>
                                          </div>
                                       </div>
                                    </form>
                                 </fieldset>
                                 <!-- END OF OFFICIAL DETAILS -->
                              </div>
                              <!-- END OF PANEL BODY -->
                           </div>
                           <!-- END OF PANEL DEFAULT -->
                           <?php
    } //End of Inner If
    else
    { ?>
                           <div class="panel panel-default">
                              <div class="panel-body">
                                 <!-- START OF OFFICIAL DETAILS -->
                                 <?php
        $fnf_resigid = $_GET['id'];

        $memp_iddh = $_GET['memp_id'];

        $srvc_reg_iddh = $_GET['srvc_id'];
?>
                                 <?php $ftchdept = mysqli_query($con, "SELECT * FROM `hr_fnf_deptentry` WHERE `resig_id`= '$fnf_resigid'");
        $ftchdept_rs = mysqli_fetch_object($ftchdept); ?>
                                 <fieldset style="margin-left: 10px;">
                                    <legend>
                                       <h5><b style="color: #752c2c;">Department Details:</b></h5>
                                    </legend>
                                    <div class="col-lg-10">
                                       <div class="col-lg-3 col-md-6">
                                          <label for="dochndover">Documents Handover?</label>
                                       </div>
                                       <div class="col-lg-2 col-md-6">
                                          <div class="form-group">
                                             <input type="hidden" name="emp" id="emp" class="form-control" value="<?php echo $memp_iddh; ?>" readonly>
                                             <input type="hidden" name="resig_id" id="resig_id" class="form-control" value="<?php echo $fnf_resigid; ?>" readonly>
                                             <input type="hidden" name="service" id="service" class="form-control" value="<?php echo $srvc_reg_iddh; ?>" readonly>
                                             <select class="form-control" name="dochndover" id="dochndover" readonly>
                                                <option value="<?php echo $ftchdept_rs->dochndover; ?>"><?php echo $ftchdept_rs->dochndover; ?></option>
                                                <option >----------</option>
                                                <option value="yes">Yes</option>
                                                <option value="no">No</option>
                                             </select>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="input_fields_wrap5" id="fst_append">
                                       <?php $doc_resig = $_GET['id'];
        $doc_dtlexst = mysqli_query($con, "SELECT `id` FROM `hr_fnf_dept_dochndover` WHERE `resig_id` = '$doc_resig'");
        if (mysqli_num_rows($doc_dtlexst) <= 0)
        { ?>
                                       <div class="col-lg-10">
                                          <div class="col-lg-3 col-md-6">
                                             <label for="documents">If Yes</label>
                                          </div>
                                          <div class="col-lg-4 col-md-4">
                                             <div class="form-group">
                                                <textarea name="documents[]" id="documents" class="form-control" placeholder="Documents Details" rows="1" readonly></textarea>
                                             </div>
                                          </div>
                                          
                                       </div>
                                       <?php
        }
        else
        { ?>
                                       <div class="col-lg-10">
                                          <div class="col-lg-3 col-md-6">
                                             <label for="documents">Documents</label>
                                          </div>
                                          
                                       </div>
                                       <?php
            $doc_resig = $_GET['id'];
            $doc_ftch = mysqli_query($con, "SELECT * FROM `hr_fnf_dept_dochndover` WHERE `resig_id` = '$doc_resig'");
            $s = 1;
            $doc_row = mysqli_num_rows($doc_ftch);

            for ($i = 0;$i < $doc_row;$i++)
            {

                $doc_ftch_rs = mysqli_fetch_object($doc_ftch);
?>
                                       <div class="col-lg-10 append5" >
                                          <div class="col-lg-3 col-md-6">
                                          </div>
                                          <div class="col-lg-4 col-md-4">
                                             <div class="form-group">
                                                <textarea name="documents[]" id="documents" class="form-control" placeholder="Documents Details" rows="1" readonly><?php echo $doc_ftch_rs->document ?></textarea>
                                             </div>
                                          </div>
                                         
                                       </div>
                                       <?php $s++;
            }
        } ?>
                                    </div>
                                    <div class="input_fields_wrap6" id="6th_append">
                                       <?php $pndng_resig = $_GET['id'];
        $pndng_dtlexst = mysqli_query($con, "SELECT `id` FROM `hr_fnf_dept_pndngwork` WHERE `resig_id` = '$pndng_resig'");
        if (mysqli_num_rows($pndng_dtlexst) <= 0)
        { ?>
                                       <div class="col-lg-10">
                                          <div class="col-lg-3 col-md-6">
                                             <label for="pendworks">Pending Work</label>
                                          </div>
                                          <div class="col-lg-4 col-md-6">
                                             <div class="form-group">
                                                <textarea name="pndngworks[]" id="pndngworks" class="form-control" placeholder="Pending Details" rows="1" readonly></textarea>
                                             </div>
                                          </div>
                                          
                                       </div>
                                       <?php
        }
        else
        { ?>
                                       <div class="col-lg-10">
                                          <div class="col-lg-3 col-md-6">
                                             <label for="pending_work">Pending Work</label>
                                          </div>
                                          
                                       </div>
                                       <?php
            $pndng_resig2 = $_GET['id'];
            $pndng_ftch = mysqli_query($con, "SELECT * FROM `hr_fnf_dept_pndngwork` WHERE `resig_id` = '$pndng_resig2'");
            $s = 1;
            $pndng_row = mysqli_num_rows($pndng_ftch);

            for ($i = 0;$i < $pndng_row;$i++)
            {

                $pndng_ftch_rs = mysqli_fetch_object($pndng_ftch);
?>
                                       <div class="col-lg-10 append6">
                                          <div class="col-lg-3 col-md-6">
                                          </div>
                                          <div class="col-lg-4 col-md-4">
                                             <div class="form-group">
                                                <textarea name="pndngworks[]" id="pndngworks" class="form-control" placeholder="Pending Work Details" rows="1" readonly><?php echo $pndng_ftch_rs->pndngwork; ?></textarea>
                                             </div>
                                          </div>
                                          
                                       </div>
                                       <?php $s++;
            }
        } ?>
                                    </div>
                                    <div class="col-lg-10">
                                       <div class="col-lg-3 col-md-6">
                                          <label for="dept_clearance">Clearance</label>
                                       </div>
                                       <div class="col-lg-2 col-md-6">
                                          <div class="form-group">
                                             <select class="form-control" name="dept_clearance" id="dept_clearance" readonly>
                                                <option value="<?php echo $ftchdept_rs->dept_clearance; ?>"><?php echo $ftchdept_rs->dept_clearance; ?></option>
                                                <option >-----------</option>
                                                <option value="yes">Yes</option>
                                                <option value="no">No</option>
                                             </select>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-lg-10" style="margin-bottom:20px; margin-right:100px;">
                                    </div>
                                    <div class="col-lg-12" style="margin-bottom:20px;">
                                       <?php ?>
                                       <lable>
                                          <h5><b style="color: #752c2c;"><u>Message Details:</u></b></h5>
                                       </lable>
                                       <div class="col-lg-9 col-md-4">
                                          <table class="table table-dark table-hover table-striped" style="border:1px;border-color:#D0D3D4; ">
                                             <thead>
                                                <tr>
                                                   <th>Sl no.</th>
                                                   <th>Date</th>
                                                   <th>Message</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <?php
        $resig_id = $_GET['id'];
        $deptentry_msg = mysqli_query($con, "SELECT `dept_message`, `msg_on` FROM  `hr_fnf_deptentrymsg` WHERE `resig_id` = '$resig_id'");
        $i = 1;
        //echo mysqli_error($con);
        while ($deptentry_msg_rs = mysqli_fetch_object($deptentry_msg))
        {
?>
                                                <tr>
                                                   <td><?php echo $i; ?></td>
                                                   <td><?php $yesdeptmsgdt = $deptentry_msg_rs->msg_on;
            $yesdeptmsgdt1 = date('Y-m-d', strtotime($yesdeptmsgdt));

            echo $yesdeptmsgdt1; ?></td>
                                                   <td><?php echo $deptentry_msg_rs->dept_message; ?></td>
                                                </tr>
                                                <?php $i++;
        } ?>
                                             </tbody>
                                          </table>
                                       </div>
                                    </div>
                                 </fieldset>
                                 <!-- END OF OFFICIAL DETAILS -->
                              </div>
                              <!-- END OF PANEL BODY -->
                           </div>
                           <!-- END OF PANEL DEFAULT -->
                           <?php
    }
} // End of main If.
else
{
    //Start of main else part
    
?>
                           <div class="panel panel-default">
                              <div class="panel-body">
                                 <!-- START OF OFFICIAL DETAILS -->
                                 <?php
    $deptId = $ftchdata_rs->deptId;

    $result1 = mysqli_query($con, "SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` = 0 AND x.`emp_name`= y.`id` AND y.`status`='1' AND x.department_id='$deptId' AND x.`hierarchy_level`='1' UNION ALL SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` <> 0 AND y.`mstr_ref_id` = x.`ref_id` AND y.`status`='1' AND x.department_id='$deptId' AND x.`hierarchy_level`='1'");

    while ($prfq = mysqli_fetch_object($result1))
    {
        $deptID[] = $prfq->empID;

    }

    //$deptID = array("2","16","18","19","53","82","89","174","175","345","312","427","74"); //--------------------- Setting Up the user id's for Dept.
    if (!in_array($_SESSION['ERP_SESS_ID'], $deptID))
    {

        $property2 = 'readonly';

    }
    else
    {
        $property2 = '';
    } ?>
                                 <?php
    $fnf_iddh = $_GET['id'];

    $memp_iddh = $_GET['memp_id'];

    $srvc_reg_iddh = $_GET['srvc_id']; ?>
                                 <fieldset style="margin-left: 10px;">
                                    <legend>
                                       <h5><b style="color: #752c2c;">Department Details:</b></h5>
                                    </legend>
                                    <form action="fnfsettlement_appr_pro.php" method="post">
                                       <div class="col-lg-10">
                                          <div class="col-lg-3 col-md-6">
                                             <label for="dochndover">Documents Handover?</label>
                                          </div>
                                          <div class="col-lg-2 col-md-6">
                                             <div class="form-group">
                                                <input type="hidden" name="emp" id="emp" class="form-control" value="<?php echo $memp_iddh; ?>" readonly>
                                                <input type="hidden" name="resig_id" id="resig_id" class="form-control" value="<?php echo $fnf_iddh; ?>" readonly>
                                                <input type="hidden" name="service" id="srvc_id" class="form-control" value="<?php echo $srvc_reg_iddh; ?>" readonly>
                                                <select class="form-control" name="dochndover" id="dochndover2" <?php echo $property2; ?>>
                                                   <option value="yes">Yes</option>
                                                   <option value="no">No</option>
                                                </select>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="input_fields_wrap1" id="fst_append2">
                                          <div class="col-lg-10">
                                             <div class="col-lg-3 col-md-6">
                                                <label for="documents">If Yes</label>
                                             </div>
                                             <div class="col-lg-4 col-md-4">
                                                <div class="form-group">
                                                   <textarea name="documents[]" id="documents" class="form-control" placeholder="Documents Details" rows="1" <?php echo $property2; ?>></textarea>
                                                </div>
                                             </div>
                                             <div class="col-lg-2 col-md-2">
                                                <div class="form-group">
                                                   <?php
    $deptId = $ftchdata_rs->deptId;
    $result1 = mysqli_query($con, "SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` = 0 AND x.`emp_name`= y.`id` AND y.`status`='1' AND x.department_id='$deptId' AND x.`hierarchy_level`='1' UNION ALL SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` <> 0 AND y.`mstr_ref_id` = x.`ref_id` AND y.`status`='1' AND x.department_id='$deptId' AND x.`hierarchy_level`='1'");;

    while ($prfq = mysqli_fetch_object($result1))
    {
        $deptID[] = $prfq->empID;

    }

    //$deptID = array("2","16","18","19","53","82","89","174","175","345","312","427","74"); //--------------------- Setting Up the user id's for Dept.
    if (in_array($_SESSION['ERP_SESS_ID'], $deptID))
    { ?>
                                                   <button class="btn btn-primary btn-xs add_field_button1">+</button>
                                                   <?php
    } ?>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="input_fields_wrap2">
                                          <div class="col-lg-10">
                                             <div class="col-lg-3 col-md-6">
                                                <label for="pendworks">Pending Work</label>
                                             </div>
                                             <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                   <textarea name="pndngworks[]" id="pndngworks" class="form-control" placeholder="Pending Details" rows="1" <?php echo $property2; ?>></textarea>
                                                </div>
                                             </div>
                                             <div class="col-lg-2 col-md-2">
                                                <div class="form-group">
                                                   <?php
    $deptId = $ftchdata_rs->deptId;
    $result1 = mysqli_query($con, "SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` = 0 AND x.`emp_name`= y.`id` AND y.`status`='1' AND x.department_id='$deptId' AND x.`hierarchy_level`='1' UNION ALL SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` <> 0 AND y.`mstr_ref_id` = x.`ref_id` AND y.`status`='1' AND x.department_id='$deptId' AND x.`hierarchy_level`='1'");

    while ($prfq = mysqli_fetch_object($result1))
    {
        $deptID[] = $prfq->empID;

    }

    //$deptID = array("2","16","18","19","53","82","89","174","175","345","312","427","74"); //--------------------- Setting Up the user id's for Dept.
    if (in_array($_SESSION['ERP_SESS_ID'], $deptID))
    { ?>
                                                   <button class="btn btn-primary btn-xs add_field_button2">+</button>
                                                   <?php
    } ?>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-10">
                                          <div class="col-lg-3 col-md-6">
                                             <label for="dept_message">Message</label>
                                          </div>
                                          <div class="col-lg-6 col-md-6">
                                             <div class="form-group">
                                                <textarea name="dept_message" id="dept_message" class="form-control" rows="4" placeholder="Enter Message." style="resize: none;" <?php echo $property2; ?> required></textarea>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-10">
                                          <div class="col-lg-3 col-md-6">
                                             <label for="dept_clearance">Clearance</label>
                                          </div>
                                          <div class="col-lg-2 col-md-6">
                                             <div class="form-group">
                                                <select class="form-control" name="dept_clearance" id="dept_clearance" <?php echo $property2; ?> required>
                                                   <option value="yes">Yes</option>
                                                   <option value="no">No</option>
                                                </select>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-10" style="margin-bottom:20px; margin-right:100px;">
                                          <?php
    $deptId = $ftchdata_rs->deptId;
    $result1 = mysqli_query($con, "SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` = 0 AND x.`emp_name`= y.`id` AND y.`status`='1' AND x.department_id='$deptId' AND x.`hierarchy_level`='1' UNION ALL SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` <> 0 AND y.`mstr_ref_id` = x.`ref_id` AND y.`status`='1' AND x.department_id='$deptId' AND x.`hierarchy_level`='1'");

    while ($prfq = mysqli_fetch_object($result1))
    {
        $deptID[] = $prfq->empID;

    }

    //$deptID = array("2","16","18","19","53","82","89","174","175","345","312","427","74"); //--------------------- Setting Up the user id's for Dept.
    if (in_array($_SESSION['ERP_SESS_ID'], $deptID))
    { ?>
                                          <input type="submit" name="submit_dept" id="submit_dept" value="SUBMIT" class="btn btn-success mr-2" style="float:right;">
                                          <?php
    } ?>
                                       </div>
                                    </form>
                                 </fieldset>
                                 <!-- END OF OFFICIAL DETAILS -->
                              </div>
                              <!-- END OF PANEL BODY -->
                           </div>
                           <!-- END OF PANEL DEFAULT -->
                           <!--End of Main else part-->                      <?php
} ?>
                           <!------------------End  OF Dept Head Tab-->                                 
                        </div>
                        <!------------------End  OF Admin Tab-->                           
                        <div class="tab-pane" id="admin">
                           <!--cHECKING WHETHER RESIGNATION ID EXIST OR NOT-->
                           <?php $fnf_id3 = $_GET['id'];
$memp_id = $_GET['memp_id'];

$srvc_reg_id = $_GET['srvc_id'];
$exst = mysqli_query($con, "SELECT `resig_id` FROM `hr_fnf_adminentry` WHERE `resig_id` = '$fnf_id3'");
//**************Exist .
if (mysqli_fetch_row($exst) > 0)
{

    $resig_id3 = $_GET['id'];
    $chkclrnc = mysqli_query($con, "SELECT `admin_clearance` FROM `hr_fnf_adminentry` WHERE `resig_id` = '$resig_id3'");
    $clrnc_rs = mysqli_fetch_object($chkclrnc);
    // checking for clearance
    //**************Exist but have clearance only view
    if ($clrnc_rs->admin_clearance == 'no')
    { ?>
                           <div class="panel panel-default">
                              <div class="panel-body">
                                 <!-- START OF OFFICIAL DETAILS -->
                                 <fieldset style="margin-left: 10px;">
                                    <legend>
                                       <h5><b style="color: #752c2c;">Admin Details:</b></h5>
                                    </legend>
                                    <form action="fnfsettlement_appr_pro.php" method="post">
                                       <?php $adminID1 = array(
            "55"
        ); //--------------------- Setting Up the user id's for Admin.
        if (!in_array($_SESSION['ERP_SESS_ID'], $adminID1))
        {

            $propertyadmnup = 'readonly';

        }
        else
        {
            $propertyadmnup = '';

        }
?>
                                       <div class="col-lg-12">
                                          <div class="col-lg-2 col-md-6">
                                             <div class="form-group">
                                                <label for="">Asset Used:</label>
                                             </div>
                                          </div>
                                          <div class="col-lg-4 col-md-6">
                                             <div class="form-group">
                                                <label for="asset_no">Asset Name</label>
                                             </div>
                                          </div>
                                          <div class="col-lg-3 col-md-6">
                                             <div class="form-group">
                                                <label for="reco_status">Recovery Status</label>
                                             </div>
                                          </div>
                                          <div class="col-lg-3 col-md-6">
                                             <div class="form-group">
                                                <label for="charges">Charges</label>
                                             </div>
                                          </div>
                                       </div>
                                       <?php
        $resig_up = $_GET['id'];
        $memp_id3 = $_GET['memp_id'];
        $srvc_reg_id3 = $_GET['srvc_id'];
        $ftchasset_up = mysqli_query($con, "SELECT * FROM `hr_fnf_adminassetdtls` WHERE `resig_id`='$resig_up' ");
        //echo mysqli_error($con);
        $ia = 1;
        while ($ftchasset_up_rs = mysqli_fetch_object($ftchasset_up))
        {
?>
                                       <div class="col-lg-12">
                                          <div class="col-lg-2 col-md-6">
                                             <div class="form-group">
                                                <label for="emp" style="float: right"><?php echo $ia; ?></label>
                                             </div>
                                          </div>
                                          <div class="col-lg-4 col-md-6">
                                             <div class="form-group">
                                                <input type="hidden" name="asset_id[]" id="asset_id" class="form-control" value="<?php echo $ftchasset_up_rs->id ?>" readonly>
                                                <input type="hidden" name="asset_no[]" id="asset_no" class="form-control" value="<?php echo $ftchasset_up_rs->asset_no ?>" readonly>
                                                <?php
            $memp_id3 = $_GET['memp_id'];
            $srvc_reg_id3 = $_GET['srvc_id'];
            $ftchasset_name = mysqli_query($con, "SELECT z.`name`, y.`description` FROM `aset_stock_assaignment` x, `aset_stock_entry` y, `aset_item_creation` z WHERE x.`asset_no` = y.`auto_serial` AND y.`item_name` = z.`id` AND `assaign_to`='$memp_id3' ");
            //echo mysqli_error($con);
            $asset_name_rs = mysqli_fetch_object($ftchasset_name); ?>
                                                <input type="text" name="" id="" class="form-control" value="<?php echo $asset_name_rs->name . '(' . $asset_name_rs->description . ')' ?>" readonly>
                                             </div>
                                          </div>
                                          <div class="col-lg-3 col-md-6">
                                             <div class="form-group">
                                                <input type="text" name="" id="reco_status" class="form-control" value="<?php if ($ftchasset_up_rs->reco_status == 0)
            {
                echo 'recovered';
            }
            else
            {
                echo 'Not recovered';
            } ?>" readonly>
                                                <input type="hidden" name="reco_status[]" id="reco_status" class="form-control" value="<?php echo $ftchasset_up_rs->reco_status; ?>" readonly>
                                             </div>
                                          </div>
                                          <div class="col-lg-3 col-md-6">
                                             <div class="form-group">
                                                <input type="text" name="charges[]" id="charges" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  onkeyup="Calculation()" class="form-control charges" value="<?php echo $ftchasset_up_rs->charges; ?>" <?php echo $propertyadmnup; ?>>
                                             </div>
                                          </div>
                                       </div>
                                       <script>
                                          $(document).on("keyup", ".charges", function() {
                                                 var sum = 0;
                                          $(".charges").each(function() {
                                           sum += +$(this).val();
                                           });
                                          $("#sum_total").val(sum);
                                          
                                           });
                                       </script>
                                       <?php $ia++;
        } ?>
                                       <div class="col-lg-12">
                                          <div class="col-lg-6 col-md-6">
                                          </div>
                                          <div class="col-lg-3 col-md-6">
                                             <div class="form-group">
                                                <label for="sum_total">Sum Total</label>
                                             </div>
                                          </div>
                                          <?php
        $resig_up1 = $_GET['id'];
        $ftch_clrnc = mysqli_query($con, "SELECT `admin_clearance`,`asset_pen_charges` FROM `hr_fnf_adminentry` WHERE `RESIG_ID` = '$resig_up1'");
        $ftch_clrnc_rs = mysqli_fetch_object($ftch_clrnc); ?>
                                          <div class="col-lg-3 col-md-6">
                                             <div class="form-group">
                                                <input type="text" name="sum_total" id="sum_total" class="form-control" value="<?php echo $ftch_clrnc_rs->asset_pen_charges; ?>" readonly>
                                                <input type="hidden" name="emp" id="emp" class="form-control" value="<?php echo $_GET['memp_id']; ?>" >
                                                <input type="hidden" name="resig_id" id="resig_id" class="form-control" value="<?php echo $_GET['id']; ?>" >
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-12">
                                          <div class="col-lg-2 col-md-6">
                                             <div class="form-group">
                                                <label for="admin_clearance" >Clearance</label>
                                             </div>
                                          </div>
                                          <div class="col-lg-2 col-md-6">
                                             <div class="form-group">
                                                <div class="input-group">
                                                   <select class="form-control" name="admin_clearance" id="admin_clearance" <?php echo $propertyadmnup; ?> required>
                                                      <option value="<?php echo $ftch_clrnc_rs->admin_clearance; ?>"><?php echo $ftch_clrnc_rs->admin_clearance; ?></option>
                                                      <option value="">---------</option>
                                                      <option value="yes">Yes</option>
                                                      <option value="no">No</option>
                                                   </select>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="col-lg-2 col-md-6">
                                             <div class="form-group">
                                                <label for="admin_message" >Message</label>
                                             </div>
                                          </div>
                                          <div class="col-lg-5 col-md-6">
                                             <div class="form-group">
                                                <textarea type="text" name="admin_message" id="admin_message" class="form-control" value="" <?php echo $propertyadmnup; ?> required></textarea>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-12" style="margin-bottom: 20px; margin-right: 20px;">
                                          <?php $adminID1 = array("55"); //--------------------- Setting Up the user id's for Admin.
        if (in_array($_SESSION['ERP_SESS_ID'], $adminID1))
        { ?>
                                          <input type="submit" name="submit_admin" id="submit_admin" value="Update" class="btn btn-success mr-2" style="float:right;">
                                          <?php
        } ?>
                                       </div>
                                       <!--Checking Row Id to display Message.-->
                                       <?php $resig_id = $_GET['id'];
        $ftchrw1 = mysqli_query($con, "SELECT * FROM hr_fnf_adminentry WHERE resig_id='$resig_id'");
        if (mysqli_fetch_row($ftchrw1))
        { ?>
                                       <lable>
                                          <h5><u><b style="color: #752c2c;">Message Details:</b></u></h5>
                                       </lable>
                                       <div class="col-lg-12" style="margin-bottom:20px;">
                                          <div class="col-lg-9 col-md-4">
                                             <table class="table table-dark table-hover table-striped" style="border:1px;border-color:#D0D3D4; ">
                                                <thead>
                                                   <tr>
                                                      <th>Sl no.</th>
                                                      <th>Date</th>
                                                      <th>Message</th>
                                                   </tr>
                                                </thead>
                                                <tbody>
                                                   <?php
            $resig_id = $_GET['id'];
            $deptentry_msg = mysqli_query($con, "SELECT `admin_message`, `msg_on` FROM  `hr_fnf_adminentrymsg` WHERE `resig_id` = '$resig_id'");
            //echo mysqli_error($con);
            $i = 1;
            while ($deptentry_msg_rs = mysqli_fetch_object($deptentry_msg))
            {
?>
                                                   <tr>
                                                      <td><?php echo $i; ?></td>
                                                      <td><?php $noadmmsgdt = $deptentry_msg_rs->msg_on;
                $noadmmsgdt1 = date('Y-m-d', strtotime($noadmmsgdt));
                echo $noadmmsgdt1; ?></td>
                                                      <td><?php echo $deptentry_msg_rs->admin_message; ?></td>
                                                   </tr>
                                                   <?php $i++;
            } ?>
                                                </tbody>
                                             </table>
                                          </div>
                                       </div>
                                       <?php
        } ?>  
                                    </form>
                                 </fieldset>
                                 <!-- END OF OFFICIAL DETAILS -->
                              </div>
                              <!-- END OF PANEL BODY -->
                           </div>
                           <!-- END OF PANEL DEFAULT -->
                           <?php
    } //Closing of Inner if
    else
    { ?>
                           <!--cHECKING WHETHER RESIGNATION ID EXIST OR NOT-->
                           <?php $adm_resig_id = $_GET['id'];
        $memp_id = $_GET['memp_id'];

        $srvc_reg_id = $_GET['srvc_id'];
        $adm_ftch = mysqli_query($con, "SELECT * FROM `hr_fnf_adminentry` WHERE `resig_id` = '$adm_resig_id'");
        //**************Exist .
        $adm_row_count = mysqli_fetch_row($adm_ftch);
        $adm_ftch_rs = mysqli_fetch_object($adm_ftch);
?>
                           <div class="panel panel-default">
                              <div class="panel-body">
                                 <!-- START OF OFFICIAL DETAILS -->
                                 <fieldset style="margin-left: 10px;">
                                    <legend>
                                       <h5><b style="color: #752c2c;">Admin Details:</b></h5>
                                    </legend>
                                    <div class="col-lg-12">
                                       <div class="col-lg-2 col-md-6">
                                          <div class="form-group">
                                             <label for="">Asset Used:</label>
                                          </div>
                                       </div>
                                       <div class="col-lg-4 col-md-6">
                                          <div class="form-group">
                                             <label for="asset_no">Asset Name</label>
                                          </div>
                                       </div>
                                       <div class="col-lg-3 col-md-6">
                                          <div class="form-group">
                                             <label for="reco_status">Recovery Status</label>
                                          </div>
                                       </div>
                                       <div class="col-lg-3 col-md-6">
                                          <div class="form-group">
                                             <label for="dept_id">Charges</label>
                                          </div>
                                       </div>
                                    </div>
                                    <?php
        if ($adm_row_count > 0)
        {
            $adm_resig_id1 = $_GET['id'];
            $ftchasset = mysqli_query($con, "SELECT * FROM `hr_fnf_adminassetdtls` WHERE `resig_id`='$adm_resig_id1' ");
            if (mysqli_num_rows($ftchasset) > 0)
            {
                $n = 1;
                while ($ftchasset_rs = mysqli_fetch_object($ftchasset))
                {
?>
                                    <div class="col-lg-12">
                                       <div class="col-lg-2 col-md-6">
                                          <div class="form-group">
                                             <label for="emp" style="float: right"><?php echo $n; ?></label>
                                          </div>
                                       </div>
                                       <?php
                    $asset_no = $ftchasset_rs->asset_no;
                    $ftchasset_name = mysqli_query($con, "SELECT DISTINCT z.`name`, y.`description` FROM `aset_stock_assaignment` x, `aset_stock_entry` y, `aset_item_creation` z WHERE x.`asset_no` = y.`auto_serial` AND y.`item_name` = z.`id` AND x.`asset_no` = '$asset_no' ");
                    $ftchasset_name_rs = mysqli_fetch_object($ftchasset_name);
?>
                                       <div class="col-lg-4 col-md-6">
                                          <div class="form-group">
                                             <input type="text" name="asset_no" id="asset_no" class="form-control" value="<?php echo $ftchasset_name_rs->name . '(' . $ftchasset_name_rs->description . ')' ?>" readonly>
                                          </div>
                                       </div>
                                       <div class="col-lg-3 col-md-6">
                                          <div class="form-group">
                                             <input type="text" name="reco_status" id="reco_status" class="form-control" value="<?php if ($ftchasset_rs->reco_status == 0)
                    {
                        echo 'Recovered';
                    }
                    else
                    {
                        echo 'Not Recovered';
                    } ?>" readonly>
                                          </div>
                                       </div>
                                       <div class="col-lg-3 col-md-6">
                                          <div class="form-group">
                                             <input type="text" name="charges" id="charges"  onkeyup="Calculation()" class="form-control charges" value="<?php echo $ftchasset_rs->charges; ?>" <?php if ($ftchasset_rs->reco_status == 0)
                    {
                        echo 'readonly';
                    } ?>>
                                          </div>
                                       </div>
                                    </div>
                                    <?php $n++;
                }
            }
        }
        else
        { ?>
                                    <?php
            $memp_id3 = $_GET['memp_id'];
            $srvc_reg_id3 = $_GET['srvc_id'];
            $ftchasset = mysqli_query($con, "SELECT z.`name`, y.`description`, x.`recovery_date`, x.`status`, x.`asset_no` FROM `aset_stock_assaignment` x, `aset_stock_entry` y, `aset_item_creation` z WHERE x.`asset_no` = y.`auto_serial` AND y.`item_name` = z.`id` AND `assaign_to`='$memp_id3' ");
            //echo mysqli_error($con);
            $i = 1;
            while ($ftchasset_rs = mysqli_fetch_object($ftchasset))
            {
?>
                                    <div class="col-lg-12">
                                       <div class="col-lg-2 col-md-6">
                                          <div class="form-group">
                                             <label for="emp" style="float: right"><?php echo $i; ?></label>
                                          </div>
                                       </div>
                                       <div class="col-lg-4 col-md-6">
                                          <div class="form-group">
                                             <input type="hidden" name="asset_no[]" id="asset_no" class="form-control" value="<?php echo $ftchasset_rs->asset_no ?>" readonly>
                                             <input type="text" name="" id="asset_no" class="form-control" value="<?php echo $ftchasset_rs->name . '(' . $ftchasset_rs->description . ')' ?>" readonly>
                                          </div>
                                       </div>
                                       <div class="col-lg-3 col-md-6">
                                          <div class="form-group">
                                             <input type="text" name="" id="reco_status" class="form-control" value="<?php if ($ftchasset_rs->status == 0)
                {
                    echo 'recovered';
                }
                else
                {
                    echo 'Not recovered';
                } ?>" readonly>
                                             <input type="hidden" name="reco_status[]" id="reco_status" class="form-control" value="<?php $ftchasset_rs->status; ?>" readonly>
                                          </div>
                                       </div>
                                       <div class="col-lg-3 col-md-6">
                                          <div class="form-group">
                                             <input type="text" name="charges[]" id="charges"  onkeyup="Calculation()" class="form-control charges" value="" readonly>
                                          </div>
                                       </div>
                                    </div>
                                    <?php $i++;
            } ?>  
                                    <?php
        }
?>
                                    <?php
        $adm_resig_idys = $_GET['id'];
        $admn_dtl = mysqli_query($con, "SELECT * FROM `hr_fnf_adminentry` WHERE `resig_id` ='$adm_resig_idys'");
        $admn_dtl_rw = mysqli_num_rows($admn_dtl);
        $admn_dtl_rs = mysqli_fetch_object($admn_dtl);
        //echo mysqli_error($con);
        
?>
                                    <div class="col-lg-12">
                                       <div class="col-lg-6 col-md-6">
                                       </div>
                                       <div class="col-lg-3 col-md-6">
                                          <div class="form-group">
                                             <label for="sum_total">Sum Total</label>
                                          </div>
                                       </div>
                                       <div class="col-lg-3 col-md-6">
                                          <div class="form-group">
                                             <input type="text" name="sum_total" id="sum_total" class="form-control" value="<?php
        if ($admn_dtl_rw > 0)
        {
            echo $admn_dtl_rs->asset_pen_charges;
        }
        else
        {
            echo '';
        } ?>" readonly>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-lg-12">
                                       <div class="col-lg-2 col-md-6">
                                          <div class="form-group">
                                             <label for="admin_clearance" >Clearance</label>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-6">
                                          <div class="form-group">
                                             <div class="input-group">
                                                <input type="text" name="resig_id" id="resig_id" class="form-control" value="<?php
        if ($admn_dtl_rw > 0)
        {
            echo $admn_dtl_rs->admin_clearance;
        }
        else
        {
            echo '';
        } ?>" readonly>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                    <lable>
                                       <h5><b style="color: #752c2c;"><u>Message Details:</u></b></h5>
                                    </lable>
                                    <!--Checking Row Id to display Message.-->
                                    <?php $adm_resig_id3 = $_GET['id'];
        $ftchrwadm = mysqli_query($con, "SELECT * FROM `hr_fnf_adminentry` WHERE `resig_id`='$adm_resig_id3'");
        if (mysqli_num_rows($ftchrwadm) > 0)
        { ?>
                                    <div class="col-lg-12" style="margin-bottom:20px;">
                                       <div class="col-lg-9 col-md-4">
                                          <table class="table table-dark table-hover table-striped" style="border:1px;border-color:#D0D3D4; ">
                                             <thead>
                                                <tr>
                                                   <th>Sl no.</th>
                                                   <th>Date</th>
                                                   <th>Message</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <?php
            $adm_resig_id4 = $_GET['id'];
            $finentry_msg = mysqli_query($con, "SELECT `admin_message`, `msg_on` FROM  `hr_fnf_adminentrymsg` WHERE `resig_id` = '$adm_resig_id4'");

            $o = 1;
            while ($finentry_msg_rs = mysqli_fetch_object($finentry_msg))
            {
?>
                                                <tr>
                                                   <td><?php echo $o; ?></td>
                                                   <td><?php $admmsgdt = $finentry_msg_rs->msg_on;
                $admmsgdt3 = date('Y-m-d', strtotime($admmsgdt));
                echo $admmsgdt3; ?></td>
                                                   <td><?php echo $finentry_msg_rs->admin_message; ?></td>
                                                </tr>
                                                <?php $o++;
            } ?>
                                             </tbody>
                                          </table>
                                       </div>
                                    </div>
                                    <?php
        } ?>  
                                 </fieldset>
                                 <!-- END OF OFFICIAL DETAILS -->
                              </div>
                              <!-- END OF PANEL BODY -->
                           </div>
                           <!-- END OF PANEL DEFAULT -->
                           <?php
    }
} //closing of main if of admin.
else
{ ?>
                           <div class="panel panel-default">
                              <div class="panel-body">
                                 <!-- START OF OFFICIAL DETAILS -->
                                 <fieldset style="margin-left: 10px;">
                                    <legend>
                                       <h5><b style="color: #752c2c;">Admin Details:</b></h5>
                                    </legend>
                                    <form action="fnfsettlement_appr_pro.php" method="post">
                                       <?php $adminID = array(
        "55"
    ); //--------------------- Setting Up the user id's for Admin.
    if (!in_array($_SESSION['ERP_SESS_ID'], $adminID))
    {

        $property3 = 'readonly';

    }
    else
    {
        $property3 = '';
    } ?>
                                       <div class="col-lg-12">
                                          <div class="col-lg-2 col-md-6">
                                             <div class="form-group">
                                                <label for="">Asset Used:</label>
                                             </div>
                                          </div>
                                          <div class="col-lg-4 col-md-6">
                                             <div class="form-group">
                                                <label for="asset_no">Asset Name</label>
                                             </div>
                                          </div>
                                          <div class="col-lg-3 col-md-6">
                                             <div class="form-group">
                                                <label for="reco_status">Recovery Status</label>
                                             </div>
                                          </div>
                                          <div class="col-lg-3 col-md-6">
                                             <div class="form-group">
                                                <label for="dept_id">Charges</label>
                                             </div>
                                          </div>
                                       </div>
                                       <?php
    $memp_id3 = $_GET['memp_id'];
    $srvc_reg_id3 = $_GET['srvc_id'];
    $ftchasset = mysqli_query($con, "SELECT z.`name`, y.`description`, x.`recovery_date`, x.`status`, x.`asset_no` FROM `aset_stock_assaignment` x, `aset_stock_entry` y, `aset_item_creation` z WHERE x.`asset_no` = y.`auto_serial` AND y.`item_name` = z.`id` AND `assaign_to`='$memp_id3' ");
    //echo mysqli_error($con);
    $i = 1;
    while ($ftchasset_rs = mysqli_fetch_object($ftchasset))
    {
?>
                                       <div class="col-lg-12">
                                          <div class="col-lg-2 col-md-6">
                                             <div class="form-group">
                                                <label for="emp" style="float: right"><?php echo $memp_id3; ?></label>
                                             </div>
                                          </div>
                                          <div class="col-lg-4 col-md-6">
                                             <div class="form-group">
                                                <input type="hidden" name="asset_no[]" id="asset_no" class="form-control" value="<?php echo $ftchasset_rs->asset_no ?>" readonly>
                                                <input type="text" name="" id="asset_no" class="form-control" value="<?php echo $ftchasset_rs->name . '(' . $ftchasset_rs->description . ')' ?>" readonly>
                                             </div>
                                          </div>
                                          <div class="col-lg-3 col-md-6">
                                             <div class="form-group">
                                                <input type="text" name="" id="reco_status" class="form-control" value="<?php if ($ftchasset_rs->status == 0)
        {
            echo 'recovered';
        }
        else
        {
            echo 'Not recovered';
        } ?>" readonly>
                                                <input type="hidden" name="reco_status[]" id="reco_status" class="form-control" value="<?php echo $ftchasset_rs->status; ?>" readonly>
                                             </div>
                                          </div>
                                          <div class="col-lg-3 col-md-6">
                                             <div class="form-group">
                                                <input type="text" name="charges[]" id="charges" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  onkeyup="Calculation()" class="form-control charges" value="" <?php echo $property3; ?> <?php if ($ftchasset_rs->status == 0)
        {
            echo 'readonly';
        } ?>>
                                             </div>
                                          </div>
                                       </div>
                                       <script>
                                          $(document).on("keyup", ".charges", function() {
                                                 var sum = 0;
                                          $(".charges").each(function() {
                                           sum += +$(this).val();
                                           });
                                          $("#sum_total").val(sum);
                                          
                                           });
                                       </script>
                                       <?php $i++;
    } ?>
                                       <div class="col-lg-12">
                                          <div class="col-lg-6 col-md-6">
                                          </div>
                                          <div class="col-lg-3 col-md-6">
                                             <div class="form-group">
                                                <label for="sum_total">Sum Total</label>
                                             </div>
                                          </div>
                                          <div class="col-lg-3 col-md-6">
                                             <div class="form-group">
                                                <input type="text" name="sum_total" id="sum_total" class="form-control" value="" readonly >
                                                <input type="hidden" name="resig_id" id="resig_id" class="form-control" value="<?php echo $fnf_id3 = $_GET['id']; ?>" readonly>
                                                <input type="hidden" name="emp" id="memp_id" class="form-control" value="<?php echo $memp_id = $_GET['memp_id']; ?>" readonly>
                                                <input type="hidden" name="srvc_id" id="memp_id" class="form-control" value="<?php echo $srvc_id = $_GET['srvc_id']; ?>" readonly>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-12">
                                          <div class="col-lg-2 col-md-6">
                                             <div class="form-group">
                                                <label for="admin_clearance" >Clearance</label>
                                             </div>
                                          </div>
                                          <div class="col-lg-2 col-md-6">
                                             <div class="form-group">
                                                <div class="input-group">
                                                   <select class="form-control" name="admin_clearance" id="admin_clearance"  <?php echo $property3; ?> required>
                                                      <option value="yes">Yes</option>
                                                      <option value="no">No</option>
                                                   </select>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="col-lg-2 col-md-6">
                                             <div class="form-group">
                                                <label for="message" >Message</label>
                                             </div>
                                          </div>
                                          <div class="col-lg-5 col-md-6">
                                             <div class="form-group">
                                                <textarea type="text" name="admin_message" id="admin_message" class="form-control" value=""  <?php echo $property3; ?> required></textarea>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-12" style="margin-bottom: 20px; margin-right: 20px;">
                                          <?php $adminID = array("55"); //--------------------- Setting Up the user id's for Admin.
    if (in_array($_SESSION['ERP_SESS_ID'], $adminID))
    { ?>
                                          <input type="submit" name="submit_admin" id="submit_admin" value="SUBMIT" class="btn btn-success mr-2" style="float:right;">
                                          <?php
    } ?>
                                       </div>
                                    </form>
                                 </fieldset>
                                 <!-- END OF OFFICIAL DETAILS -->
                              </div>
                              <!-- END OF PANEL BODY -->
                           </div>
                           <!-- END OF PANEL DEFAULT -->
                           <?php
} ?>
                           <!------------------End  OF Admin Tab-->                          
                        </div>
                        <!------------------Start of Finance Tab-->                            
                        <div class="tab-pane" id="finance">
                           <!--CHECKING WHETHER RESIGNATION ID EXIST OR NOT-->
                           <?php $fnf_id4 = $_GET['id'];
$memp_id4 = $_GET['memp_id'];

$srvc_reg_id4 = $_GET['srvc_id'];

//-----------------------------Checking loan id present in table or not
// Fetching sum of total credit amount.
$creditamt = mysqli_query($con, "SELECT SUM(x.`l_amount`) as creditamount FROM `fin_payment_entry_loan_adv` x, `fin_payment_entry` y, `hr_advanceloan_request` l WHERE l.`req_id` = x.`req_id` AND l.`fullname_id` = '$memp_id4' AND l.`loan_id` != '' AND x.`payent_id`=y.`id` AND y.`trnsc_type`='Credit' AND y.`pay_approval_stat`='2' AND l.`status` = '1' AND l.`f_app` = '4' GROUP BY l.`req_id`");
$creditamtrw = mysqli_num_rows($creditamt);
$creditamtrs = mysqli_fetch_object($creditamt);
$creditamount = $creditamtrs->creditamount;

// Fetching sum of total paid amount from monthly EMI payment.
$emipaidamt = mysqli_query($con, "SELECT SUM(x.`amount_paid`) as emipaidamount FROM `hr_advloan_emi_month_details` x, `hr_advanceloan_request` l WHERE l.`req_id` = x.`req_id` AND l.`fullname_id` = '$memp_id4' AND l.`loan_id` != '' AND x.`pay_status`='3' AND l.`status` = '1' GROUP BY l.`req_id`");
$emipaidamtrw = mysqli_num_rows($emipaidamt);
$emipaidamtrs = mysqli_fetch_object($emipaidamt);
$emipaidamount = $emipaidamtrs->emipaidamount;

// Fetching sum of total debit amount.
$disbursamt = mysqli_query($con, "SELECT SUM(x.`l_amount`) as disburseamount FROM `fin_payment_entry_loan_adv` x, `fin_payment_entry` y, `hr_advanceloan_request` l WHERE l.`req_id` = x.`req_id` AND l.`fullname_id` = '$memp_id4' AND l.`loan_id` != '' AND x.`payent_id`=y.`id` AND y.`trnsc_type`='Debit' AND y.`pay_approval_stat`='2' AND l.`status` = '1' AND l.`f_app` = '4'    GROUP BY l.`req_id`");
$disbursamtrw = mysqli_num_rows($disbursamt);
$disbursamtrs = mysqli_fetch_object($disbursamt);
$disbursamount = $disbursamtrs->disburseamount;

if ($creditamtrw > 0)
{
    $creditamount = $creditamount;
}
else
{
    $creditamount = 0;
}

if ($emipaidamtrw > 0)
{
    $emipaidamount = $emipaidamount;
}
else
{
    $emipaidamount = 0;
}

$paidamount = $creditamount + $emipaidamount;

$balance = $disbursamount - $paidamount;

// Fetching sum of total debit amount which is disburse amount.
$disbursamt = mysqli_query($con, "SELECT SUM(x.`afl_amount`) as disburseamount FROM `fin_payment_entry_asset_fin` x, `fin_payment_entry` y, `hr_assetfinance_request` z WHERE x.`payent_id`=y.`id` AND x.`astfinl_id`=z.`astfinl_id` AND z.`name_id` = '$memp_id4' AND z.`status`='1' AND y.`trnsc_type`='Debit' AND y.`pay_approval_stat`='2' AND z.`f_app` = '4' GROUP BY z.`astfinl_id`");

$disbursamtrw = mysqli_num_rows($disbursamt);
if ($disbursamtrw > 0)
{
    $disbursamtrs = mysqli_fetch_object($disbursamt);
    $disbursamount = $disbursamtrs->disburseamount;
}
else
{
    $disbursamount = 0;
}

// Fetching sum of total credit amount.
$creditamt = mysqli_query($con, "SELECT SUM(x.`afll_amount`) as creditamount FROM `fin_payment_entry_asset_fin` x, `fin_payment_entry` y, `hr_assetfinance_request` z WHERE x.`payent_id`=y.id AND x.`astfinl_id`=z.`astfinl_id` AND y.`trnsc_type`='Credit' AND y.`pay_approval_stat`='2' AND z.`name_id` = '$memp_id4' AND z.`status`='1' AND z.`f_app` = '4'   GROUP BY z.`astfinl_id`");
$creditamtrw = mysqli_num_rows($creditamt);
if ($creditamtrw > 0)
{
    $creditamtrs = mysqli_fetch_object($creditamt);
    $creditamount = $creditamtrs->creditamount;
}
else
{
    $creditamount = 0;
}
// Fetching sum of total paid amount from monthly EMI payment.
$emipaidamt = mysqli_query($con, "SELECT SUM(x.`amount_paid`) as emipaidamount FROM `hr_assetfinance_emi_month_details` x, `hr_assetfinance_request` y WHERE x.`astfinl_id`=y.`astfinl_id` AND x.`pay_status`='3' AND y.`status`='1' AND y.`name_id` = '$memp_id4'  GROUP BY y.`astfinl_id`");
$emipaidamtrw = mysqli_num_rows($emipaidamt);
if ($emipaidamtrw > 0)
{
    $emipaidamtrs = mysqli_fetch_object($emipaidamt);
    $emipaidamount = $emipaidamtrs->emipaidamount;
}
else
{
    $emipaidamount = 0;
}

$paidmount = $creditamount + $emipaidamount;
$pendingamt = $disbursamount - $paidmount;

$emidueamt = mysqli_query($con, "SELECT SUM(z.emi) as emidueamount FROM  `hr_earlysalary_request` x, `hr_earlysalary_emi_details` z WHERE x.`early_sal_req_id` = z.`early_sal_req_id` AND x.`fullname_id` = '$memp_id4' AND x.`status`='1' AND z.`espay_status` = '1' AND x.`esadv_id` != '' GROUP BY x.`early_sal_req_id`");
$emidueamtrw = mysqli_num_rows($emidueamt);
if ($emidueamtrw > 0)
{
    $emidueamtrs = mysqli_fetch_object($emidueamt);
    $emidueamount = $emidueamtrs->emidueamount;
}
else
{
    $emidueamount = 0;
}

$expns_details = mysqli_query($con, "SELECT SUM(CASE WHEN `amnttyp` = 'debit' THEN `amount` END) as total1, SUM(CASE WHEN `amnttyp` = 'credit' THEN `amount` END) as total2 FROM `exp_employee_ledger` WHERE `empname` = '$memp_id4' GROUP BY `id`");
    $expns_details_rw = mysqli_num_rows($expns_details);
    $expns_details_rs = mysqli_fetch_object($expns_details);

    $expns_amount = $expns_details_rs->total2 - $expns_details_rs->total1;

$exst = mysqli_query($con, "SELECT * FROM `hr_fnf_financeentry` WHERE `resig_id` = '$fnf_id4'");

//**************Exist .
if (mysqli_num_rows($exst) > 0)
{
    $clrnc_rs = mysqli_fetch_object($exst);
    // checking for clearance
    //**************Exist but have clearance only view
    if ($clrnc_rs->fin_clearance == 'no')
    { ?>
                           <div class="panel panel-default">
                              <div class="panel-body">
                                 <!-- START OF OFFICIAL DETAILS -->
                                 <fieldset style="margin-left: 10px;">
                                    <legend>
                                       <h5><b style="color: #752c2c;">Finance Details:</b></h5>
                                    </legend>
                                    <form action="fnfsettlement_appr_pro.php" method="post">
                                       <?php $financeID = array("584"); //--------------------- Setting Up the user id's for Finance.
        if (!in_array($_SESSION['ERP_SESS_ID'], $financeID))
        {

            $propertyfinup = 'readonly';

        }
        else
        {
            $propertyfinup = '';

        }
?>
                                       <div class="col-lg-12">
                                          <div class="col-lg-3 col-md-6">
                                             <div class="form-group">
                                                <label for="emp">Early salary</label>
                                             </div>
                                          </div>
                                          <div class="col-lg-4 col-md-6">
                                             <div class="form-group">
                                                <input type="text" name="early_sal" id="early_sal" class="form-control" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  value="<?php echo $emidueamount; ?>" <?php echo $propertyfinup; ?>>
                                                <input type="hidden" name="emp" id="emp" class="form-control" value="<?php echo $_GET['memp_id']; ?>" >
                                                <input type="hidden" name="resig_id" id="resig_id" class="form-control" value="<?php echo $_GET['id']; ?>" >
                                                <input type="hidden" name="srvc_id" id="resig_id" class="form-control" value="<?php echo $_GET['srvc_id']; ?>" >
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-12">
                                          <div class="col-lg-3 col-md-6">
                                             <div class="form-group">
                                                <label for="l_adv">Loan Advance</label>
                                             </div>
                                          </div>
                                          <div class="col-lg-4 col-md-6">
                                             <div class="form-group">
                                                <input type="text" name="l_adv" id="l_adv" class="form-control" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  value="<?php echo $balance; ?>" <?php echo $propertyfinup; ?>>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-12">
                                          <div class="col-lg-3 col-md-6">
                                             <div class="form-group">
                                                <label for="asset_fin">Asset Finance</label>
                                             </div>
                                          </div>
                                          <div class="col-lg-4 col-md-6">
                                             <div class="form-group">
                                                <input type="text" name="asset_fin" id="asset_fin" class="form-control" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  value="<?php echo $pendingamt; ?>" <?php echo $propertyfinup; ?>>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-12">
                                          <div class="col-lg-3 col-md-6">
                                             <div class="form-group">
                                                <label for="exp_due">Expense Dues</label>
                                             </div>
                                          </div>
                                          <div class="col-lg-4 col-md-6">
                                             <div class="form-group">
                                                <input type="text" name="exp_due" id="exp_due" class="form-control" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  value="<?php echo $expns_amount; ?>" <?php echo $propertyfinup; ?> >
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-12">
                                          <div class="col-lg-3 col-md-6">
                                             <div class="form-group">
                                                <label for="other_due">Other Dues</label>
                                             </div>
                                          </div>
                                          <div class="col-lg-4 col-md-6">
                                             <div class="form-group">
                                                <input type="text" name="other_due" id="other_due" class="form-control" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  value="<?php echo $clrnc_rs->other_due; ?>" <?php echo $propertyfinup; ?>>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-12">
                                          <div class="col-lg-2 col-md-6">
                                             <div class="form-group">
                                                <label for="fin_clearance" >Clearance</label>
                                             </div>
                                          </div>
                                          <div class="col-lg-2 col-md-6">
                                             <div class="form-group">
                                                <div class="input-group">
                                                   <select class="form-control" name="fin_clearance" <?php echo $propertyfinup; ?> required>
                                                      <option value="<?php echo $clrnc_rs->fin_clearance; ?>"><?php echo $clrnc_rs->fin_clearance; ?></option>
                                                      <option>-------</option>
                                                      <option value="yes">Yes</option>
                                                      <option value="no">No</option>
                                                   </select>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="col-lg-2 col-md-6">
                                             <div class="form-group">
                                                <label for="fin_message" style="float:right;" >Message</label>
                                             </div>
                                          </div>
                                          <div class="col-lg-5 col-md-6">
                                             <div class="form-group">
                                                <textarea type="text" name="fin_message" id="fin_message" class="form-control" value="" <?php echo $propertyfinup; ?> required></textarea>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-12" style="margin-bottom: 20px; margin-right: 20px;">
                                          <?php $financeID = array(
            "584"
        ); //--------------------- Setting Up the user id's for Finance.
        if (in_array($_SESSION['ERP_SESS_ID'], $financeID))
        { ?>
                                          <input type="submit" name="submit_fin" id="submit_fin" value="UPDATE" class="btn btn-success mr-2" style="float:right;">
                                          <?php
        } ?>
                                       </div>
                                       <div class="col-lg-12" style="margin-bottom:20px;">
                                          <?php ?>
                                          <div class="col-lg-9 col-md-4">
                                             <label for="message" style="float:left;" >
                                                <h5><b style="color: #752c2c;"><u> Messages Details</u></b></h5>
                                             </label>
                                             <table class="table table-dark table-hover table-striped" style="border:1px;border-color:#D0D3D4; ">
                                                <thead>
                                                   <tr>
                                                      <th>Sl no.</th>
                                                      <th>Date</th>
                                                      <th>Message</th>
                                                   </tr>
                                                </thead>
                                                <tbody>
                                                   <?php
        $resig_id = $_GET['id'];
        $finentry_msg = mysqli_query($con, "SELECT `fin_message`, `created_on` FROM  `hr_fnf_financeentrymsg` WHERE `resig_id` = '$resig_id'");
        //echo mysqli_error($con);
        $i = 1;
        while ($finentry_msg_rs = mysqli_fetch_object($finentry_msg))
        {
?>
                                                   <tr>
                                                      <td><?php echo $i; ?></td>
                                                      <td><?php $finnomsg = $finentry_msg_rs->created_on;
            $finnomsg1 = date('Y-m-d', strtotime($finnomsg));
            echo $finnomsg1;
?></td>
                                                      <td><?php echo $finentry_msg_rs->fin_message; ?></td>
                                                   </tr>
                                                   <?php $i++;
        } ?>
                                                </tbody>
                                             </table>
                                          </div>
                                       </div>
                                    </form>
                                 </fieldset>
                                 <!-- END OF OFFICIAL DETAILS -->
                              </div>
                              <!-- END OF PANEL BODY -->
                           </div>
                           <!-- END OF PANEL DEFAULT -->
                           <?php
    } //Closing of inner if.
    else
    { ?>
                           <!--CHECKING WHETHER RESIGNATION ID EXIST OR NOT-->
                           <?php $fin_resig_id = $_GET['id'];
        $memp_id4 = $_GET['memp_id'];

        $srvc_reg_id4 = $_GET['srvc_id'];
        $fin_exst = mysqli_query($con, "SELECT * FROM `hr_fnf_financeentry` WHERE `resig_id` = '$fin_resig_id'");

        $fin_row_count = mysqli_num_rows($fin_exst);

        $fin_exst_rs = mysqli_fetch_object($fin_exst);

?>
                           <div class="panel panel-default">
                              <div class="panel-body">
                                 <!-- START OF OFFICIAL DETAILS -->
                                 <fieldset style="margin-left: 10px;">
                                    <legend>
                                       <h5><b style="color: #752c2c;">Finance Details:</b></h5>
                                    </legend>
                                    <div class="col-lg-12">
                                       <div class="col-lg-3 col-md-6">
                                          <div class="form-group">
                                             <label for="emp">Early salary</label>
                                          </div>
                                       </div>
                                       <div class="col-lg-4 col-md-6">
                                          <div class="form-group">
                                             <input type="text" name="early_sal" id="early_sal" class="form-control" value="<?php echo $emidueamount; ?>" readonly>
                                             <input type="hidden" name="emp" id="emp" class="form-control" value="<?php echo $_GET['memp_id']; ?>" readonly>
                                             <input type="hidden" name="resig_id" id="resig_id" class="form-control" value="<?php echo $_GET['id']; ?>" readonly>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-lg-12">
                                       <div class="col-lg-3 col-md-6">
                                          <div class="form-group">
                                             <label for="l_adv">Loan Advance</label>
                                          </div>
                                       </div>
                                       <div class="col-lg-4 col-md-6">
                                          <div class="form-group">
                                             <input type="text" name="l_adv" id="l_adv" class="form-control" value="<?php echo $balance; ?>" readonly>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-lg-12">
                                       <div class="col-lg-3 col-md-6">
                                          <div class="form-group">
                                             <label for="asset_fin">Asset Finance</label>
                                          </div>
                                       </div>
                                       <div class="col-lg-4 col-md-6">
                                          <div class="form-group">
                                             <input type="text" name="asset_fin" id="asset_fin" class="form-control" value="<?php echo $pendingamt; ?>" readonly>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-lg-12">
                                       <div class="col-lg-3 col-md-6">
                                          <div class="form-group">
                                             <label for="asset_fin">Expense Dues</label>
                                          </div>
                                       </div>
                                       <div class="col-lg-4 col-md-6">
                                          <div class="form-group">
                                             <input type="text" name="exp_due" id="asset_fin" class="form-control" value="<?php echo $expns_amount;?>"  readonly>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-lg-12">
                                       <div class="col-lg-3 col-md-6">
                                          <div class="form-group">
                                             <label for="asset_fin">Other Dues</label>
                                          </div>
                                       </div>
                                       <div class="col-lg-4 col-md-6">
                                          <div class="form-group">
                                             <input type="text" name="other_due" id="asset_fin" class="form-control" value="<?php if ($fin_row_count > 0)
        {
            echo $fin_exst_rs->other_due;
        }
        else
        {
            echo '';
        } ?>" readonly>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-lg-12">
                                       <div class="col-lg-2 col-md-6">
                                          <div class="form-group">
                                             <label for="fin_clearance" >Clearance</label>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-6">
                                          <div class="form-group">
                                             <div class="input-group">
                                                <input type="text" name="fin_clearance" id="fin_clearance" class="form-control" value="<?php if ($fin_row_count > 0)
        {
            echo $fin_exst_rs->fin_clearance;
        }
        else
        {
            echo '';
        } ?>" readonly>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                    <!--Checking Row Id to display Message.-->
                                    <?php $fin_resig_id2 = $_GET['id'];
        $ftchrw1 = mysqli_query($con, "SELECT * FROM `hr_fnf_financeentry` WHERE `resig_id`='$fin_resig_id2'");
        if (mysqli_num_rows($ftchrw1) > 0)
        { ?>
                                    <div class="col-lg-12" style="margin-bottom:20px;">
                                       <div class="col-lg-9 col-md-4">
                                          <label for="message" style="color: #752c2c;" ><b><u>Finance Messages</u></b></label>
                                          <table class="table table-dark table-hover table-striped" style="border:1px;border-color:#D0D3D4; ">
                                             <thead>
                                                <tr>
                                                   <th>Sl no.</th>
                                                   <th>Date</th>
                                                   <th>Message</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <?php
            $fin_resig_id4 = $_GET['id'];
            $finentry_msg = mysqli_query($con, "SELECT * FROM  `hr_fnf_financeentrymsg` WHERE `resig_id` = '$fin_resig_id4'");

            $p = 1;
            while ($finentry_msg_rs = mysqli_fetch_object($finentry_msg))
            {
?>
                                                <tr>
                                                   <td><?php echo $p; ?></td>
                                                   <td><?php $finmsgdt4 = $finentry_msg_rs->created_on;
                $finmsgdt4 = date('Y-m-d', strtotime($finmsgdt4));
                echo $finmsgdt4; ?></td>
                                                   <td><?php echo $finentry_msg_rs->fin_message; ?></td>
                                                </tr>
                                                <?php $p++;
            } ?>
                                             </tbody>
                                          </table>
                                       </div>
                                    </div>
                                    <?php
        } ?>  
                                 </fieldset>
                                 <!-- END OF OFFICIAL DETAILS -->
                              </div>
                              <!-- END OF PANEL BODY -->
                           </div>
                           <!-- END OF PANEL DEFAULT -->
                           <?php
    }
} //Closing of main if.
else
{ ?>
                           <div class="panel panel-default">
                              <div class="panel-body">
                                 <!-- START OF OFFICIAL DETAILS -->
                                 <fieldset style="margin-left: 10px;">
                                    <legend>
                                       <h5><b style="color: #752c2c;">Finance Details:</b></h5>
                                    </legend>
                                    <form action="fnfsettlement_appr_pro.php" method="post">
                                       <?php $financeID = array(
        "584"
    ); //--------------------- Setting Up the user id's for Finance.
    if (!in_array($_SESSION['ERP_SESS_ID'], $financeID))
    {

        $property4 = 'readonly';

    }
    else
    {
        $property4 = '';
    } ?>
                                       <div class="col-lg-12">
                                          <div class="col-lg-3 col-md-6">
                                             <div class="form-group">
                                                <label for="early_sal">Early salary</label>
                                             </div>
                                          </div>
                                          <?php /*$ftchearlysal = mysqli_query($con,"SELECT `esalapproved_amount`, SUM(`amount_paid`) AS esal_pamount FROM `hr_earlysalary_emi_details` WHERE `emp_srvc_reg_id`='$srvc_reg_id4' AND `espay_status`='1' ");
                                             $ftchearlysal_rs = mysqli_fetch_object($ftchearlysal);
                                             $early_sal = 0;
                                             $esalapproved_amount = $ftchearlysal_rs->esalapproved_amount;
                                             $esal_pamount = $ftchearlysal_rs->esal_pamount; 
                                             $blnc_esalamount = $esalapproved_amount-$esal_pamount;*/ ?>
                                          <div class="col-lg-4 col-md-6">
                                             <div class="form-group">
                                                <input type="text" name="early_sal" id="early_sal" class="form-control" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  value="<?php echo $emidueamount; ?>" readonly>
                                                <input type="hidden" name="emp" id="emp" class="form-control" value="<?php echo $_GET['memp_id']; ?>" >
                                                <input type="hidden" name="resig_id" id="resig_id" class="form-control" value="<?php echo $_GET['id']; ?>" >
                                                <input type="hidden" name="srvc_id" id="srvc_id" class="form-control" value="<?php echo $_GET['srvc_id']; ?>" >
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-12">
                                          <div class="col-lg-3 col-md-6">
                                             <div class="form-group">
                                                <label for="l_adv">Loan Advance</label>
                                             </div>
                                          </div>
                                          <?php
    /*$ftchloanadv = mysqli_query($con,"SELECT x.`approved_amount`, SUM(y.`amount_paid`) AS ladv_pamount FROM `hr_advanceloan_cheque_details` x, `hr_advloan_emi_month_details` y WHERE `emp_srvc_reg_id`='$srvc_reg_id4' AND `pay_status`='1' ");
                                             $ftchloanadv_rs = mysqli_fetch_object($ftchloanadv);
                                             $advl = 0;
                                             $advlapproved_amount = $ftchloanadv_rs->approved_amount;
                                             $advl_pamount = $ftchloanadv_rs->ladv_pamount; 
                                             $blnc_advlamount = $advlapproved_amount-$advl_pamount;*/
?>
                                          <div class="col-lg-4 col-md-6">
                                             <div class="form-group">
                                                <input type="text" name="l_adv" id="l_adv" class="form-control" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  value="<?php echo $balance; ?>" readonly>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-12">
                                          <div class="col-lg-3 col-md-6">
                                             <div class="form-group">
                                                <label for="asset_fin">Asset Finance</label>
                                             </div>
                                          </div>
                                          <?php
    /*$ftchassetf = mysqli_query($con,"SELECT x.`payble_amount`, SUM(y.`amount_paid`) AS assetf_pamount FROM `hr_assetfinance_cheque_details` x, `hr_assetfinance_emi_month_details` y WHERE `emp_srvc_reg_id`='$srvc_reg_id4' AND `pay_status`='1' ");
                                             $ftchassetf_rs = mysqli_fetch_object($ftchassetf);
                                             $assetf = 0;
                                             $payble_amount = $ftchassetf_rs->payble_amount;
                                             $assetf_pamount = $ftchassetf_rs->assetf_pamount; 
                                             $blnc_assetfamount = $payble_amount-$assetf_pamount;*/
?>
                                          <div class="col-lg-4 col-md-6">
                                             <div class="form-group">
                                                <input type="text" name="asset_fin" id="asset_fin" class="form-control" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  value="<?php echo $pendingamt; ?>" readonly >
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-12">
                                          <div class="col-lg-3 col-md-6">
                                             <div class="form-group">
                                                <label for="exp_due">Expense Dues</label>
                                             </div>
                                          </div>
                                          
                                          
                                          <div class="col-lg-4 col-md-6">
                                             <div class="form-group">
                                                <input type="text" name="exp_due" id="exp_due" class="form-control" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  value="<?php echo $expns_amount;?>" readonly >
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-12">
                                          <div class="col-lg-3 col-md-6">
                                             <div class="form-group">
                                                <label for="other_due">Other Dues</label>
                                             </div>
                                          </div>
                                          <div class="col-lg-4 col-md-6">
                                             <div class="form-group">
                                                <input type="text" name="other_due" id="other_due" class="form-control" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  value="" <?php echo $property4; ?> >
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-12">
                                          <div class="col-lg-2 col-md-6">
                                             <div class="form-group">
                                                <label for="fin_clearance" >Clearance</label>
                                             </div>
                                          </div>
                                          <div class="col-lg-2 col-md-6">
                                             <div class="form-group">
                                                <div class="input-group">
                                                   <select class="form-control"  name="fin_clearance" id="fin_clearance"<?php echo $property4; ?> required>
                                                      <option value="yes">Yes</option>
                                                      <option value="no">No</option>
                                                   </select>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="col-lg-2 col-md-6">
                                             <div class="form-group">
                                                <label for="fin_message" style="float:right;" >Message</label>
                                             </div>
                                          </div>
                                          <div class="col-lg-5 col-md-6">
                                             <div class="form-group">
                                                <textarea type="text" name="fin_message" id="fin_message" class="form-control" value="" <?php echo $property4; ?> required></textarea>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-12" style="margin-bottom: 20px; margin-right: 20px;">
                                          <?php $financeID = array(
        "584"
    ); //--------------------- Setting Up the user id's for Finance.
    if (in_array($_SESSION['ERP_SESS_ID'], $financeID))
    { ?>
                                          <input type="submit" name="submit_fin" id="submit_fin" value="SUBMIT" class="btn btn-success mr-2" style="float:right;">
                                          <?php
    } ?>
                                       </div>
                                    </form>
                                 </fieldset>
                                 <!-- END OF OFFICIAL DETAILS -->
                              </div>
                              <!-- END OF PANEL BODY -->
                           </div>
                           <!-- END OF PANEL DEFAULT -->
                           <?php
} //closing of main else
 ?>
                           <!------------------End  OF Finance Tab-->                                  
                        </div>
                        <!------------------Start Of Super Admin Tab-->                        
                        <div class="tab-pane" id="super_admin">
                           <!--CHECKING WHETHER RESIGNATION ID EXIST OR NOT-->
                           <?php $fnf_id5 = $_GET['id'];
$memp_id5 = $_GET['memp_id'];

$srvc_reg_id5 = $_GET['srvc_id'];
$exst = mysqli_query($con, "SELECT resig_id FROM hr_fnf_supadmentry WHERE resig_id = '$fnf_id5'");
//**************Exist .
if (mysqli_fetch_row($exst) > 0)
{

    $resig_id4 = $_GET['id'];
    $chkclrnc = mysqli_query($con, "SELECT `sa_clearance` FROM `hr_fnf_supadmentry` WHERE `resig_id` = '$resig_id4'");
    $clrnc_rs = mysqli_fetch_object($chkclrnc);
    // checking for clearance
    //**************Exist but have clearance only view
    if ($clrnc_rs->sa_clearance == 'no')
    { ?>
                           <div class="panel panel-default">
                              <div class="panel-body">
                                 <!-- START OF OFFICIAL DETAILS -->
                                 <fieldset style="margin-left: 10px;">
                                    <legend>
                                       <h5><b style="color: #752c2c;">Super Admin Details:</b></h5>
                                    </legend>
                                    <form action="fnfsettlement_appr_pro.php" method="post">
                                       <?php $supadminID = array(
            "1",
            "12",
            "42"
        ); //--------------------- Setting Up the user id's for Super Admin.
        if (!in_array($_SESSION['ERP_SESS_ID'], $supadminID))
        {

            $property5 = 'readonly';

        }
        else
        {
            $property5 = '';
        } ?>
                                       <div class="row">
                                          <div class="col-sm-12">
                                             <div class="col-lg-6">
                                                <div class="row">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="emp" >Pending Months</label>
                                                      </div>
                                                   </div>
                                                </div>
                                                <div class="row">
                                                   <?php
        $sal_details = mysqli_query($con,"SELECT m.* FROM (SELECT x.`mstr_id`, x.`pmonth`, x.`pyear`, x.`pd`  FROM  `hr_attendance_monthly_details` x, `hr_attendance_appr_details` y WHERE y.`m_actn`='1' AND y.`hamd_req_id` = x.`unique_id` AND x.`mstr_id` = '$memp_id5') AS m LEFT JOIN (SELECT x.*  FROM  `hr_employee_salary_report` x, `hr_employee_salary_processing` y WHERE x.`unique_id` = y.`id` AND y.`status`='0' AND x.`emp_id` = '$memp_id5') AS n ON  n.`emp_id` = m.`mstr_id`");

        while ($ftch = mysqli_fetch_object($sal_details))
        {

            $working_days =  $ftch->pd;
                       

      $year = $ftch->pyear;
      $month = $ftch->pmonth;

      $d=cal_days_in_month(CAL_GREGORIAN,$month,$year);
      $last_date = $year.'-'.$month.'-'.$d.' 00:00:00';

      $monthdt = $year.'-'.$month;

      $sql_fetchm = mysqli_query($con,"SELECT * FROM `hr_employee_service_register` WHERE  `id` = '$srvc_reg_id' AND `emp_srvc_reg_update` = '1'");

      $fetchm = mysqli_fetch_object($sql_fetchm);

      $query9 = mysqli_query($con, "SELECT `basic`, `inc_present_ctc`, `consolidated_or_not` FROM `hr_assignment_increment_archive` WHERE `inc_final_status`='Raised' AND `row_id` = '$srvc_reg_id' AND `from_dt` >= '$monthdt' ORDER BY `id` DESC");                          
                           $count4 = mysqli_num_rows($query9);
        if ($count4 > 0)
        {
        $exp = mysqli_fetch_object($query9);
        $basic = $exp->basic;
        $ca = $exp->ca; 
        $ma = $exp->ma;
        $hra = $exp->hra;
        $ctc = $exp->inc_present_ctc;
        $consolidated=$exp->consolidated_or_not;
        }
        else{
         $basic = $fetchm->basic; 
         $ca = $fetchm->ca; 
         $ma = $fetchm->ma;
         $hra = $fetchm->hra;
         $ctc = $fetchm->total_ctc;
         $consolidated=$fetchm->consolidated_or_not;  
        } 


                           $ctc_pay = $ctc/$d*$working_days;                        
                          if (isset($consolidated) && ($consolidated=='No' || $consolidated=='n/a')) {
                            $query1 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'EPF EMPLOYEE' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                          $exp1 = mysqli_fetch_object($query1);
                          $epf_rate = $exp1->value;
                         $epf = $basic*$epf_rate/100;                           
                          $query2 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI EMPLOYER' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                          $exp2 = mysqli_fetch_object($query2);
                          $esi_rate = $exp2->value;                         
                          $gross =  ($ctc - $epf) * 100 / (100 + $esi_rate);
                          $query3 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI APPLICABLE UPTO' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                          $exp3 = mysqli_fetch_object($query3);
                          $esi_upto = $exp3->value;
                          if($gross>$esi_upto) {                            
                            $total_gross = $ctc - $epf;
                            $esi_appli = 'No';
                            $esi_emye = 0;
                            $esi_empr=0;
                          }  else {
                            $total_gross = $gross;
                            $esi_appli = 'Yes';
                            $query4 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI EMPLOYEE' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                          $exp4 = mysqli_fetch_object($query4);
                          $esi_emye = $total_gross * $exp4->value/100;
                          $esi_empr = $gross*$esi_rate/100;         
                          }
                          } else{ $epf = 0; $esi = 0; $total_gross = $ctc;$esi_emye=0; $esi_empr=0; }
                          $basic1 = $basic/$d*$working_days; 
                          $ca = $ca/$d*$working_days; 
                          $ma = $ma/$d*$working_days;
                          $hra = $hra/$d*$working_days;
                          $sp = $ctc_pay - ( $basic1 + $hra + $ca + $ma ); 
                                                                                                   
                          /*$result = mysqli_query($con,"SELECT SUM(z.emi) as paid  FROM  `hr_earlysalary_request` x, `hr_earlysalary_emi_details` z WHERE x.`early_sal_req_id` = z.`early_sal_req_id` AND x.`fullname_id` = '$memp_id' AND z.`espay_status` IN('1','3') AND x.`esadv_id` != '' AND z.month= '$monthdt' GROUP BY z.`early_sal_req_id`");
                           $rs =mysqli_fetch_object($result); 
                           $result1 = mysqli_query($con,"SELECT SUM(z.emi_amount) as paid  FROM  `hr_advanceloan_request` x, `hr_advloan_emi_month_details` z WHERE x.`req_id` = z.`req_id` AND x.`fullname_id` = '$memp_id' AND z.`pay_status`  IN('1','3')AND z.`my_details`= '$monthdt' GROUP BY z.`req_id`");
                           $rs1 =mysqli_fetch_object($result1); 
                           $result2 = mysqli_query($con,"SELECT SUM(z.amount_paid) as paid  FROM  `hr_assetfinance_request` x, `hr_assetfinance_emi_month_details` z WHERE x.`af_req_id` = z.`af_req_id` AND x.`name_id` = '$memp_id' AND z.`pay_status` IN('1','3')AND z.`my_details`= '$monthdt' GROUP BY z.`req_id`");
                           $rs2 =mysqli_fetch_object($result2); */
                           $total_gross1 = $total_gross/$d*$working_days;
                           $esi_emye1 = $esi_emye/$d*$working_days;
                           $epf1 = $epf/$d*$working_days;
                           $net = $total_gross1 - ($esi_emye1 + $epf1);

                           $result2 = mysqli_query($con,"SELECT x.* FROM `hr_mstr_deductions` x, `hr_monthly_deduction` y WHERE y.`deduction_id` = x.`id` AND y.month = '$monthdt' AND x.`status` = '1' GROUP BY x.`id` ");
                                   $total_appr_amount = 0; 
                                  while($fetch2=mysqli_fetch_object($result2))
      {  

                            $emidetails = mysqli_query($con , "SELECT SUM(y.`appr_amount`) as amount FROM `hr_monthly_deduction` x, `hr_monthly_deduction_list` y WHERE x.`uniqueid` = y.`uniqueid` AND x.`deduction_id` = '$fetch2->id' AND x.`month` = '$monthdt' AND x.`approval_status` = '2' AND y.`emp_srvc_reg_id` = '$srvc_reg_id' GROUP BY y.`emp_srvc_reg_id`");
                   $fetchemidetails = mysqli_fetch_object($emidetails);
$appr_amount = $fetchemidetails->amount;
               
 $total_appr_amount = $total_appr_amount + round($appr_amount);       
    } $total_net = $net - $total_appr_amount; 
?>
<div class="col-lg-12">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="emp" ><?php
            $month = $ftch->pyear.'-'.$ftch->pmonth;
            $month1 = date('F', strtotime($month));
            echo $month1; ?></label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <input type="text" name="" id="amount" class="form-control"  value="<?php echo round($total_net);?>" readonly>
                                                      </div>
                                                   </div>
                                                   </div>
                                                   <?php
        } ?>
                                                </div>
                                                <?php
        $resigid_sa4 = $_GET['id'];
        $sal_blnc = mysqli_query($con, "SELECT SUM(`amount`) as amount FROM `hr_fnf_hrsalbalance_entry` WHERE  `resig_id` = '$resigid_sa4'");
        $sal_blnc_row = mysqli_num_rows($sal_blnc);
        $sal_blnc_rs = mysqli_fetch_object($sal_blnc); ?>
                                                <input type="hidden" name="sal_amount" id="sal_amount" class="form-control"  value="<?php if ($sal_blnc_row > 0)
        {
            echo $sal_blnc_rs->amount;
        }
        else
        {
            echo 0;
        } ?> " <?php echo $property5; ?>>
                                                <div class="row">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="lv_encsh" >Leave Encashment</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <input type="text" name="lv_encsh" id="lv_encsh" class="form-control " oninput= "calculateSum()" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  value="<?php echo  $gross_amt; ?>" readonly>
                                                         <input type="hidden" name="emp" id="emp" class="form-control" value="<?php echo $_GET['memp_id'] ?> " >
                                                         <input type="hidden" name="resig_id" id="resig_id" class="form-control" value="<?php echo $_GET['id'] ?>" >
                                                         <input type="hidden" name="srvc_id" id="srvc_id" class="form-control" value="<?php echo $_GET['srvc_id'] ?>" >
                                                      </div>
                                                   </div>
                                                </div>
                                                <div class="row">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="ded" >DED</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <input type="text" name="ded" id="ded" class="form-control" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  value="" readonly>
                                                      </div>
                                                   </div>
                                                </div>
                                                <div class="row">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="fin_due" >Finance Due</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <?php
        $resigid_sa2 = $_GET['id'];
        $fin_due = mysqli_query($con, "SELECT total_due FROM hr_fnf_financeentry WHERE  resig_id = '$resigid_sa2'");
        $fin_due_row = mysqli_num_rows($fin_due);
        $fin_due_rs = mysqli_fetch_object($fin_due); ?>
                                                         <input type="text" name="fin_due" id="fin_due" class="form-control " oninput= "calculateSum()" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  value="<?php if ($fin_due_row > 0)
        {
            echo $fin_due_rs->total_due;
        }
        else
        {
            echo 0;
        } ?>" readonly>
                                                      </div>
                                                   </div>
                                                </div>
                                                <div class="row">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="adm_due" >Admin Due</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <?php
        $resigid_sa3 = $_GET['id'];
        $adm_due = mysqli_query($con, "SELECT asset_pen_charges FROM hr_fnf_adminentry WHERE  resig_id = '$resigid_sa3'");
        $adm_due_row = mysqli_num_rows($adm_due);
        $adm_due_rs = mysqli_fetch_object($adm_due); ?>
                                                         <input type="text" name="adm_due" id="adm_due" class="form-control " afterinput= "calculateSum()" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  value="<?php if ($adm_due_row > 0)
        {
            echo $adm_due_rs->asset_pen_charges;
        }
        else
        {
            echo 0;
        } ?>" readonly>
                                                      </div>
                                                   </div>
                                                </div>
                                                <div class="row">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="fnl_payment" >Final Payment</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <input type="text" name="fnl_payment" id="fnl_payment" class="form-control " onblur="calculateSum()" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  value="" readonly>
                                                      </div>
                                                   </div>
                                                </div>
                                                <div class="row">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="sa_clearance" >Clearance</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <select class="form-control" name="sa_clearance" id="sa_clearance" required>
                                                            <?php
        $resigid_sa4 = $_GET['id'];
        $sacl_ftch = mysqli_query($con, "SELECT `sa_clearance` FROM `hr_fnf_supadmentry` WHERE `resig_id`= '$resigid_sa4'");
        $sacl_ftch_rs = mysqli_fetch_object($sacl_ftch); ?>
                                                            <option value="<?php echo $sacl_ftch_rs->sa_clearance; ?>"><?php echo $sacl_ftch_rs->sa_clearance; ?></option>
                                                            <option >--------</option>
                                                            <option value="yes">Yes</option>
                                                            <option value="no">No</option>
                                                         </select>
                                                      </div>
                                                   </div>
                                                </div>
                                             </div>
                                             <?php $ftchdata = mysqli_query($con, "SELECT x.* FROM `fin_fnf` x WHERE x.`id` = '$resigid_sa4'");
        $ftchdata_rs = mysqli_fetch_object($ftchdata); ?>
                                             <div class="col-lg-6">
                                                <div class="row">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="dor" >DOR</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-5 col_md-4">
                                                      <div class="form-group">
                                                         <input type="text" name="dor" id="dor" class="form-control" value="<?php echo $ftchdata_rs->regndt; ?>" <?php echo $property5; ?>>
                                                      </div>
                                                   </div>
                                                </div>
                                                <div class="row">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="noticeprd" >Notice Period</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-5 col_md-4">
                                                      <div class="form-group">
                                                         <div class="input-group">
                                                            <input type="text" name="noticeprd" id="noticeprd" class="form-control" value="<?php echo $ftchdata_rs->noticeprd; ?>" <?php echo $property5; ?>>
                                                            <span class="input-group-addon" style="font-weight: bolder;">Days</span>
                                                         </div>
                                                      </div>
                                                   </div>
                                                </div>
                                                <div class="row">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="awd" >Actual Last Working Day</label>
                                                      </div>
                                                   </div>                                                   
                                                   <div class="col-lg-5 col_md-4">
                                                      <div class="form-group">
                                                         <?php 
                                                        $regn_dt = $ftchdata_rs->regndt;
                                                        $acp_notice_period = $ftchdata_rs->noticeprd_apc;
                                                        $lastWorkDate = strtotime("+".$acp_notice_period." days", strtotime($regn_dt));?>
                                                         <div class="input-group">
                                                            <div class='input-group date' id='datetimepicker7'>
                                                               <input type="text" name="alwd" id="alwdsa" class="form-control" value="<?php echo date("Y-m-d", $lastWorkDate); ?>" onblur="dfrncsa()" readonly>
                                                               <span class="input-group-addon">
                                                               <span class="glyphicon glyphicon-calendar"></span>
                                                               </span>
                                                            </div>
                                                         </div>
                                                      </div>
                                                   </div>
                                                </div>
                                                <div class="row">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="lwd" >Last Working Day</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-5 col_md-4">
                                                      <div class="form-group">
                                                         <div class="input-group">
                                                            <div class='input-group date' id='datetimepicker6'>
                                                               <input type="text" name="lwd" id="lwd" class="form-control" value="<?php echo $ftchdata_rs->lastdt; ?>" <?php echo $property5; ?>>
                                                               <span class="input-group-addon">
                                                               <span class="glyphicon glyphicon-calendar"></span>
                                                               </span>
                                                            </div>
                                                         </div>
                                                      </div>
                                                   </div>
                                                </div>
                                                <div class="row">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="dif" >Difference</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-4 col_md-4">
                                                      <div class="form-group">
                                                         <input type="text" name="dif" id="dif" class="form-control" value="<?php echo $diff;?>" <?php echo $property5; ?>>
                                                      </div>
                                                   </div>
                                                </div>
                                                <div class="row">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="pds" >PDS</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-4 col_md-4">
                                                      <div class="form-group">
                                                         <input type="text" name="pds" id="pds" class="form-control" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  value="<?php echo $pds;?>" <?php echo $property5; ?>>
                                                      </div>
                                                   </div>
                                                </div>
                                                <div class="row">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="waiver_acpt" >Waiver ACPT</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-4 col_md-4">
                                                      <div class="form-group">
                                                         <select class="form-control" name="waiver_acpt" id="waiver_acpt" <?php echo $property5; ?>>
                                                            <option value="yes">Select</option>
                                                            <option value="yes">Yes</option>
                                                            <option value="no">No</option>
                                                         </select>
                                                      </div>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="row">
                                                <div class="col-lg-12">
                                                   <div class="col-lg-2 col-md-2" >
                                                      <div class="form-group">
                                                         <label for="sa_message" >Message</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-6 col-md-6" >
                                                      <div class="form-group">
                                                         <textarea class="form-control" row="4" name="sa_message" id="sa_message" <?php echo $property5; ?>required></textarea>
                                                      </div>
                                                   </div>
                                                </div>
                                             </div>
                                             <?php
        $resig_id5 = $_GET['id'];
        $clearance = mysqli_query($con, "SELECT x.`hr_clearance`,x.`clearance_on` as hr_cldt, y.`dept_clearance`, y.`clearance_dt` as dept_cldt, z.`admin_clearance`, z.`clearance_dt` as adm_cldt, a.`fin_clearance`, a.`clearance_on` as fin_cldt FROM `hr_fnf_hrentry` x, `hr_fnf_deptentry` y, `hr_fnf_adminentry` z, `hr_fnf_financeentry` a WHERE x.`resig_id`=y.`resig_id` AND y.`resig_id`=z.`resig_id` AND z.`resig_id`=a.`resig_id` AND x.`resig_id` = '$resig_id5'");
        $clearance_rs = mysqli_fetch_object($clearance); ?>
                                             <label for="cl_details" ><u>Clearance Details</u></label>
                                             <div class="row">
                                                <div class="col-lg-12">
                                                   <div class="col-lg-2 col-md-2" >
                                                      <div class="form-group">
                                                         <label for="hr_cl" >HR Clearance:</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-1 col-md-6" style="float:left" >
                                                      <p><?php echo $clearance_rs->hr_clearance; ?></p>
                                                   </div>
                                                   <div class="col-lg-2 col-md-6" style="float:left" >
                                                      <p><label for="hr_cl" >Dt.</label>&nbsp;<?php $nohrdt = $clearance_rs->hr_cldt;
        $nohrdt1 = date('Y-m-d', strtotime($nohrdt));
        echo $nohrdt1; ?></p>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="row">
                                                <div class="col-lg-12">
                                                   <div class="col-lg-2 col-md-2" >
                                                      <div class="form-group">
                                                         <label for="dept_cl" >Department Clearance:</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-1 col-md-6" style="float:left" >
                                                      <p><?php echo $clearance_rs->dept_clearance; ?></p>
                                                   </div>
                                                   <div class="col-lg-2 col-md-6" style="float:left" >
                                                      <p><label for="dept_cl" >Dt.</label>&nbsp;<?php $nodeptdt = $clearance_rs->dept_cldt;
        $nodeptdt1 = date('Y-m-d', strtotime($nodeptdt));
        echo $nodeptdt1; ?></p>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="row">
                                                <div class="col-lg-12">
                                                   <div class="col-lg-2 col-md-2" >
                                                      <div class="form-group">
                                                         <label for="adm_cl" >Admin Clearance:</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-1 col-md-6" style="float:left" >
                                                      <p><?php echo $clearance_rs->admin_clearance; ?></p>
                                                   </div>
                                                   <div class="col-lg-2 col-md-6" style="float:left" >
                                                      <p><label for="adm_cl" >Dt.</label>&nbsp;<?php $noadmdt = $clearance_rs->adm_cldt;
        $noadmdt1 = date('Y-m-d', strtotime($noadmdt));
        echo $noadmdt1; ?></p>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="row">
                                                <div class="col-lg-12">
                                                   <div class="col-lg-2 col-md-2" >
                                                      <div class="form-group">
                                                         <label for="fin_cl" >Finance Clearance:</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-1 col-md-6" style="float:left" >
                                                      <p><?php echo $clearance_rs->fin_clearance; ?></p>
                                                   </div>
                                                   <div class="col-lg-2 col-md-6" style="float:left" >
                                                      <p><label for="fin_cl" >Dt.</label>&nbsp;<?php $nofindt = $clearance_rs->fin_cldt;
        $nofindt1 = date('Y-m-d', strtotime($nofindt));
        echo $nofindt1; ?></p>
                                                   </div>
                                                </div>
                                                <div class="col-lg-12" >
                                                   <?php $supadminID = array(
            "1",
            "12",
            "42"
        ); //--------------------- Setting Up the user id's for Super Admin.
        if (in_array($_SESSION['ERP_SESS_ID'], $supadminID))
        { ?>
                                                   <input type="submit" name="submit_sa" id="submit_sa" value="UPDATE" class="btn btn-success mr-2" style="float:right;margin-bottom: 20px; margin-right: 30px;">
                                                   <?php
        } ?>
                                                </div>
                                             </div>
                                          </div>
                                          <!-- END OF main col-lg-12(super admin) -->
                                       </div>
                                       <!-- END OF main row(super admin) -->
                                       <div class="col-lg-12" style="margin-bottom:20px;">
                                          <?php ?>
                                          <div class="col-lg-9 col-md-4">
                                             <label for="message" style="float:left;" ><u>Super Admin Messages</u></label>
                                             <table class="table table-dark table-hover table-striped" style="border:1px;border-color:#D0D3D4; ">
                                                <thead>
                                                   <tr>
                                                      <th>Sl no.</th>
                                                      <th>Date</th>
                                                      <th>Message</th>
                                                   </tr>
                                                </thead>
                                                <tbody>
                                                   <?php
        $resig_id = $_GET['id'];
        $saentry_msg = mysqli_query($con, "SELECT `sa_message`, `created_on` FROM  `hr_fnf_samsgentry` WHERE `resig_id` = '$resig_id'");
        //echo mysqli_error($con);
        $il = 1;
        while ($saentry_msg_rs = mysqli_fetch_object($saentry_msg))
        {
?>
                                                   <tr>
                                                      <td><?php echo $il; ?></td>
                                                      <td><?php $msgdt = $saentry_msg_rs->created_on;
            $msgdt1 = date('Y-m-d', strtotime($msgdt));
            echo $msgdt1; ?></td>
                                                      <td><?php echo $saentry_msg_rs->sa_message; ?></td>
                                                   </tr>
                                                   <?php $il++;
        } ?>
                                                </tbody>
                                             </table>
                                          </div>
                                       </div>
                                    </form>
                                 </fieldset>
                                 <!-- END OF Fieldset -->
                              </div>
                              <!-- END OF PANEL body -->
                           </div>
                           <!-- END OF PANEL default -->
                           <?php
    } //closing of inner if
    else
    { ?>
                           <!--CHECKING WHETHER RESIGNATION ID EXIST OR NOT-->
                           <?php $supa_resig_id = $_GET['id'];
        $memp_id5 = $_GET['memp_id'];

        $srvc_reg_id5 = $_GET['srvc_id'];
        $supa_ftch_data = mysqli_query($con, "SELECT * FROM `hr_fnf_supadmentry` WHERE `resig_id` = '$supa_resig_id'");
        $supa_row_count = mysqli_num_rows($supa_ftch_data);

        $supa_ftch_rs = mysqli_fetch_object($supa_ftch_data);
?>
                           <div class="panel panel-default">
                              <div class="panel-body">
                                 <!-- START OF OFFICIAL DETAILS -->
                                 <fieldset style="margin-left: 10px;">
                                    <legend>
                                       <h5><b style="color: #752c2c;">Super Admin Details:</b></h5>
                                    </legend>
                                    <div class="row">
                                       <div class="col-sm-12">
                                          <div class="col-lg-6">
                                             <div class="row">
                                                <div class="col-lg-5 col_md-5">
                                                   <div class="form-group">
                                                      <label for="emp" >Pending Months</label>
                                                   </div>
                                                </div>
                                             </div>
                                             <?php
        $sa_sal_chk = mysqli_query($con,"SELECT m.* FROM (SELECT x.`mstr_id`, x.`pmonth`, x.`pyear`, x.`pd`  FROM  `hr_attendance_monthly_details` x, `hr_attendance_appr_details` y WHERE y.`m_actn`='1' AND y.`hamd_req_id` = x.`unique_id` AND x.`mstr_id` = '$memp_id5') AS m LEFT JOIN (SELECT x.*  FROM  `hr_employee_salary_report` x, `hr_employee_salary_processing` y WHERE x.`unique_id` = y.`id` AND y.`status`='0' AND x.`emp_id` = '$memp_id5') AS n ON  n.`emp_id` = m.`mstr_id`");
        $sa_sal_chk_row = mysqli_num_rows($sa_sal_chk);

        if ($sa_sal_chk_row > 0)
        {

            $q = 1;
            while ($sa_sal_chk_rs = mysqli_num_rows($sa_sal_chk))
            {

                $working_days =  $sa_sal_chk_rs->pd;
                       

      $year = $sa_sal_chk_rs->pyear;
      $month = $sa_sal_chk_rs->pmonth;

      $d=cal_days_in_month(CAL_GREGORIAN,$month,$year);
      $last_date = $year.'-'.$month.'-'.$d.' 00:00:00';

      $monthdt = $year.'-'.$month;

      $sql_fetchm = mysqli_query($con,"SELECT * FROM `hr_employee_service_register` WHERE  `id` = '$srvc_reg_id' AND `emp_srvc_reg_update` = '1'");

      $fetchm = mysqli_fetch_object($sql_fetchm);

      $query9 = mysqli_query($con, "SELECT `basic`, `inc_present_ctc`, `consolidated_or_not` FROM `hr_assignment_increment_archive` WHERE `inc_final_status`='Raised' AND `row_id` = '$srvc_reg_id' AND `from_dt` >= '$monthdt' ORDER BY `id` DESC");                          
                           $count4 = mysqli_num_rows($query9);
        if ($count4 > 0)
        {
        $exp = mysqli_fetch_object($query9);
        $basic = $exp->basic;
        $ca = $exp->ca; 
        $ma = $exp->ma;
        $hra = $exp->hra;
        $ctc = $exp->inc_present_ctc;
        $consolidated=$exp->consolidated_or_not;
        }
        else{
         $basic = $fetchm->basic; 
         $ca = $fetchm->ca; 
         $ma = $fetchm->ma;
         $hra = $fetchm->hra;
         $ctc = $fetchm->total_ctc;
         $consolidated=$fetchm->consolidated_or_not;  
        } 


                           $ctc_pay = $ctc/$d*$working_days;                        
                          if (isset($consolidated) && ($consolidated=='No' || $consolidated=='n/a')) {
                            $query1 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'EPF EMPLOYEE' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                          $exp1 = mysqli_fetch_object($query1);
                          $epf_rate = $exp1->value;
                         $epf = $basic*$epf_rate/100;                           
                          $query2 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI EMPLOYER' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                          $exp2 = mysqli_fetch_object($query2);
                          $esi_rate = $exp2->value;                         
                          $gross =  ($ctc - $epf) * 100 / (100 + $esi_rate);
                          $query3 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI APPLICABLE UPTO' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                          $exp3 = mysqli_fetch_object($query3);
                          $esi_upto = $exp3->value;
                          if($gross>$esi_upto) {                            
                            $total_gross = $ctc - $epf;
                            $esi_appli = 'No';
                            $esi_emye = 0;
                            $esi_empr=0;
                          }  else {
                            $total_gross = $gross;
                            $esi_appli = 'Yes';
                            $query4 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI EMPLOYEE' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                          $exp4 = mysqli_fetch_object($query4);
                          $esi_emye = $total_gross * $exp4->value/100;
                          $esi_empr = $gross*$esi_rate/100;         
                          }
                          } else{ $epf = 0; $esi = 0; $total_gross = $ctc;$esi_emye=0; $esi_empr=0; }
                          $basic1 = $basic/$d*$working_days; 
                          $ca = $ca/$d*$working_days; 
                          $ma = $ma/$d*$working_days;
                          $hra = $hra/$d*$working_days;
                          $sp = $ctc_pay - ( $basic1 + $hra + $ca + $ma ); 
                                                                                                   
                          /*$result = mysqli_query($con,"SELECT SUM(z.emi) as paid  FROM  `hr_earlysalary_request` x, `hr_earlysalary_emi_details` z WHERE x.`early_sal_req_id` = z.`early_sal_req_id` AND x.`fullname_id` = '$memp_id' AND z.`espay_status` IN('1','3') AND x.`esadv_id` != '' AND z.month= '$monthdt' GROUP BY z.`early_sal_req_id`");
                           $rs =mysqli_fetch_object($result); 
                           $result1 = mysqli_query($con,"SELECT SUM(z.emi_amount) as paid  FROM  `hr_advanceloan_request` x, `hr_advloan_emi_month_details` z WHERE x.`req_id` = z.`req_id` AND x.`fullname_id` = '$memp_id' AND z.`pay_status`  IN('1','3')AND z.`my_details`= '$monthdt' GROUP BY z.`req_id`");
                           $rs1 =mysqli_fetch_object($result1); 
                           $result2 = mysqli_query($con,"SELECT SUM(z.amount_paid) as paid  FROM  `hr_assetfinance_request` x, `hr_assetfinance_emi_month_details` z WHERE x.`af_req_id` = z.`af_req_id` AND x.`name_id` = '$memp_id' AND z.`pay_status` IN('1','3')AND z.`my_details`= '$monthdt' GROUP BY z.`req_id`");
                           $rs2 =mysqli_fetch_object($result2); */
                           $total_gross1 = $total_gross/$d*$working_days;
                           $esi_emye1 = $esi_emye/$d*$working_days;
                           $epf1 = $epf/$d*$working_days;
                           $net = $total_gross1 - ($esi_emye1 + $epf1);

                           $result2 = mysqli_query($con,"SELECT x.* FROM `hr_mstr_deductions` x, `hr_monthly_deduction` y WHERE y.`deduction_id` = x.`id` AND y.month = '$monthdt' AND x.`status` = '1' GROUP BY x.`id` ");
                                   $total_appr_amount = 0; 
                                  while($fetch2=mysqli_fetch_object($result2))
      {  

                            $emidetails = mysqli_query($con , "SELECT SUM(y.`appr_amount`) as amount FROM `hr_monthly_deduction` x, `hr_monthly_deduction_list` y WHERE x.`uniqueid` = y.`uniqueid` AND x.`deduction_id` = '$fetch2->id' AND x.`month` = '$monthdt' AND x.`approval_status` = '2' AND y.`emp_srvc_reg_id` = '$srvc_reg_id' GROUP BY y.`emp_srvc_reg_id`");
                   $fetchemidetails = mysqli_fetch_object($emidetails);
$appr_amount = $fetchemidetails->amount;
               
 $total_appr_amount = $total_appr_amount + round($appr_amount);       
    } $total_net = $net - $total_appr_amount; 

?>
                                             <div class="row">
                                                <div class="col-lg-5 col_md-5">
                                                   <div class="form-group">
                                                      <label for="emp" ><?php echo $sa_sal_chk_rs->pyear.'-'.$sa_sal_chk_rs->pmonth; ?></label>
                                                   </div>
                                                </div>
                                                <div class="col-lg-5 col_md-5">
                                                   <div class="form-group">
                                                      <input type="text" name="month" id="month" class="form-control" value="<?php echo round($total_net);?>" readonly>
                                                      <input type="hidden" name="emp" id="emp" class="form-control" value="<?php echo $_GET['memp_id'] ?> " >
                                                      <input type="hidden" name="resig_id" id="emp" class="form-control" value="<?php echo $_GET['id'] ?>" >
                                                   </div>
                                                </div>
                                             </div>
                                             <?php $q++;
            }
        } ?>
                                             <div class="row">
                                                <div class="col-lg-5 col_md-5">
                                                   <div class="form-group">
                                                      <label for="lv_encsh" >Leave Encashment</label>
                                                   </div>
                                                </div>
                                                <div class="col-lg-5 col_md-5">
                                                   <div class="form-group">
                                                      <input type="text" name="lv_encsh" id="lv_encsh" class="form-control" value="<?php echo $gross_amt; ?>"  readonly>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="row">
                                                <div class="col-lg-5 col_md-5">
                                                   <div class="form-group">
                                                      <label for="ded" >DED</label>
                                                   </div>
                                                </div>
                                                <div class="col-lg-5 col_md-5">
                                                   <div class="form-group">
                                                      <input type="text" name="ded" id="ded" class="form-control" value="" readonly>
                                                   </div>
                                                </div>
                                             </div>
                                             <?php
    $resigid_sa2 = $_GET['id'];
    $fin_due = mysqli_query($con, "SELECT `total_due` FROM `hr_fnf_financeentry` WHERE  `resig_id` = '$resigid_sa2'");
    $fin_due_row = mysqli_num_rows($fin_due);
    $fin_due_rs = mysqli_fetch_object($fin_due); ?>
                                             <div class="row">
                                                <div class="col-lg-5 col_md-5">
                                                   <div class="form-group">
                                                      <label for="fin_due" >Finance Due</label>
                                                   </div>
                                                </div>
                                                <div class="col-lg-5 col_md-5">
                                                   <div class="form-group">
                                                      <input type="text" name="fin_due" id="fin_due" class="form-control" value="<?php if ($fin_due_row > 0)
        {
            echo $fin_due_rs->total_due;
        }
        else
        {
            echo '';
        } ?>"  readonly>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="row">
                                                <div class="col-lg-5 col_md-5">
                                                   <div class="form-group">
                                                    <?php
        $resigid_sa3 = $_GET['id'];
        $adm_due = mysqli_query($con, "SELECT asset_pen_charges FROM hr_fnf_adminentry WHERE  resig_id = '$resigid_sa3'");
        $adm_due_row = mysqli_num_rows($adm_due);
        $adm_due_rs = mysqli_fetch_object($adm_due); ?>
                                                      <label for="adm_due" >Admin Due</label>
                                                   </div>
                                                </div>
                                                <div class="col-lg-5 col_md-5">
                                                   <div class="form-group">
                                                      <input type="text" name="adm_due" id="adm_due" class="form-control" value="<?php if ($adm_due_row > 0)
        {
            echo $adm_due_rs->asset_pen_charges;
        }
        else
        {
            echo '';
        } ?>" readonly >
                                                   </div>
                                                </div>
                                             </div>
                                             
                                             <div class="row">
                                                <div class="col-lg-5 col_md-5">
                                                   <div class="form-group">
                                                      <label for="fnl_payment" >Final Payment</label>
                                                   </div>
                                                </div>
                                                <div class="col-lg-5 col_md-5">
                                                   <div class="form-group">
                                                      <input type="text" name="fnl_payment" id="fnl_payment" class="form-control" value="<?php if ($supa_row_count > 0)
        {
            echo $supa_ftch_rs->finl_pay;
        }
        else
        {
            echo '';
        } ?>" readonly>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="row">
                                                <div class="col-lg-5 col_md-5">
                                                   <div class="form-group">
                                                      <label for="sa_clearance" >Clearance</label>
                                                   </div>
                                                </div>
                                                <div class="col-lg-5 col_md-5">
                                                   <div class="form-group">
                                                      <input type="text" name="sa_clearance" id="sa_clearance" class="form-control" value="<?php if ($supa_row_count > 0)
        {
            echo $supa_ftch_rs->sa_clearance;
        }
        else
        {
            echo '';
        } ?>" readonly>
                                                   </div>
                                                </div>
                                             </div>
                                          </div>
                                          <?php $ftchdata = mysqli_query($con, "SELECT x.* FROM `fin_fnf` x WHERE x.`id` = '$supa_resig_id'");
        $ftchdata_rs = mysqli_fetch_object($ftchdata); ?>
                                          <div class="col-lg-6">
                                             <div class="row">
                                                <div class="col-lg-5 col_md-5">
                                                   <div class="form-group">
                                                      <label for="dor" >DOR</label>
                                                   </div>
                                                </div>
                                                <div class="col-lg-5 col_md-4">
                                                   <div class="form-group">
                                                      <input type="text" name="dor" id="dor" class="form-control" value="<?php echo $ftchdata_rs->regndt; ?>" readonly>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="row">
                                                <div class="col-lg-5 col_md-5">
                                                   <div class="form-group">
                                                      <label for="noticeprd" >Notice Period</label>
                                                   </div>
                                                </div>
                                                <div class="col-lg-5 col_md-4">
                                                   <div class="form-group">
                                                      <div class="input-group">
                                                         <input type="text" name="noticeprd" id="noticeprd" class="form-control" value="<?php echo $ftchdata_rs->noticeprd; ?>" readonly >
                                                         <span class="input-group-addon" style="font-weight: bolder;">Days</span>
                                                      </div>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="row">
                                                <div class="col-lg-5 col_md-5">
                                                   <div class="form-group">
                                                      <label for="awd" >Actual Last Working Day</label>
                                                   </div>
                                                </div>
                                                <div class="col-lg-5 col_md-4">
                                                   <div class="form-group">
                                                      <?php 
                                                        $regn_dt = $ftchdata_rs->regndt;
                                                        $acp_notice_period = $ftchdata_rs->noticeprd_apc;
                                                        $lastWorkDate = strtotime("+".$acp_notice_period." days", strtotime($regn_dt));?>
                                                         <div class="input-group">
                                                            
                                                               <input type="text" name="alwd" id="alwdsa" class="form-control" value="<?php echo date("Y-m-d", $lastWorkDate); ?>" onblur="dfrncsa()" readonly>
                                                               <span class="input-group-addon">
                                                               <span class="glyphicon glyphicon-calendar"></span>
                                                               </span>
                                                            
                                                         </div>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="row">
                                                <div class="col-lg-5 col_md-5">
                                                   <div class="form-group">
                                                      <label for="lwd" >Last Working Day</label>
                                                   </div>
                                                </div>
                                                <div class="col-lg-5 col_md-4">
                                                   <div class="form-group">
                                                      <div class="input-group">
                                                         <input type="text" name="lwd" id="lwd" class="form-control" value="<?php echo $ftchdata_rs->lastdt; ?>" readonly>
                                                         <span class="input-group-addon" style="font-weight: bolder;">Days</span>
                                                      </div>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="row">
                                                <div class="col-lg-5 col_md-5">
                                                   <div class="form-group">
                                                      <label for="dif" >Difference</label>
                                                   </div>
                                                </div>
                                                <div class="col-lg-4 col_md-4">
                                                   <div class="form-group">
                                                      <input type="text" name="dif" id="dif" class="form-control" value="<?php echo $diff;?>" readonly >
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="row">
                                                <div class="col-lg-5 col_md-5">
                                                   <div class="form-group">
                                                      <label for="waiver_acpt" >Waiver ACPT</label>
                                                   </div>
                                                </div>
                                                <div class="col-lg-4 col_md-4">
                                                   <div class="form-group">
                                                      <input type="text" name="waiver_acpt" id="waiver_acpt" class="form-control" value="<?php if ($supa_row_count > 0)
        {
            echo $supa_ftch_rs->waiver_acpt;
        }
        else
        {
            echo '';
        } ?>" readonly >
                                                   </div>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="row">
                                             <div class="col-lg-12">
                                                <label for="cl_details" ><u>Clearance Details</u></label>
                                             </div>
                                          </div>
                                          <?php
        $hr_clearance = mysqli_query($con, "SELECT `hr_clearance`, `clearance_on` FROM `hr_fnf_hrentry` WHERE `resig_id` = '$supa_resig_id'");
        $hrclearance_rs = mysqli_fetch_object($hr_clearance); ?>
                                          <div class="row">
                                             <div class="col-lg-12">
                                                <div class="col-lg-2 col-md-2" >
                                                   <div class="form-group">
                                                      <label for="hr_cl" >HR Clearance:</label>
                                                   </div>
                                                </div>
                                                <div class="col-lg-1 col-md-6" style="float:left" >
                                                   <p><?php if ($hrclearance_rs->hr_clearance != Null)
        {
            echo $hrclearance_rs->hr_clearance;
        }
        else
        {
            echo '-';
        } ?></p>
                                                </div>
                                                <div class="col-lg-2 col-md-6" style="float:left" >
                                                   <p><label for="hr_cl" >Dt.</label>&nbsp;
                                                      <?php if ($hrclearance_rs->clearance_on != Null)
        {
            $hrdate = $hrclearance_rs->clearance_on;
            $hrdate1 = date('Y-m-d', strtotime($hrdate));
            echo $hrdate1;
        }
        else
        {
            echo '-';
        } ?>
                                                   </p>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="row">
                                             <div class="col-lg-12">
                                                <div class="col-lg-2 col-md-2" >
                                                   <div class="form-group">
                                                      <label for="dept_cl" >Department Clearance:</label>
                                                   </div>
                                                </div>
                                                <?php
        $dp_clearance = mysqli_query($con, "SELECT `dept_clearance`, `clearance_dt` FROM `hr_fnf_deptentry` WHERE `resig_id` = '$supa_resig_id'");
        $dpclearance_exist = mysqli_num_rows($dp_clearance);
        $dpclearance_rs = mysqli_fetch_object($dp_clearance); ?>
                                                <div class="col-lg-1 col-md-6" style="float:left" >
                                                   <p>
                                                      <?php if ($dpclearance_exist > 0)
        {
            echo $dpclearance_rs->dept_clearance;
        }
        else
        {
            echo '<b>-</b>';
        } ?>
                                                   </p>
                                                </div>
                                                <div class="col-lg-2 col-md-6" style="float:left" >
                                                   <p><label for="dept_cl" >Dt.</label>&nbsp;
                                                      <?php if ($dpclearance_exist > 0)
        {
            $deptdate = $dpclearance_rs->clearance_dt;
            $deptdate1 = date('Y-m-d', strtotime($deptdate));
            echo $deptdate1;
        }
        else
        {
            echo '<b>-</b>';
        } ?>
                                                   </p>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="row">
                                             <div class="col-lg-12">
                                                <div class="col-lg-2 col-md-2" >
                                                   <div class="form-group">
                                                      <label for="adm_cl" >Admin Clearance:</label>
                                                   </div>
                                                </div>
                                                <?php
        $adm_clearance = mysqli_query($con, "SELECT `admin_clearance`, `clearance_dt` FROM `hr_fnf_adminentry` WHERE `resig_id` = '$supa_resig_id'");
        $admclearance_exist = mysqli_num_rows($adm_clearance);
        $admclearance_rs = mysqli_fetch_object($adm_clearance); ?>
                                                <div class="col-lg-1 col-md-6" style="float:left" >
                                                   <p>
                                                      <?php if ($admclearance_exist > 0)
        {
            echo $admclearance_rs->admin_clearance;
        }
        else
        {
            echo '<b>-</b>';
        } ?>
                                                   </p>
                                                </div>
                                                <div class="col-lg-2 col-md-6" style="float:left" >
                                                   <p><label for="adm_cl" >Dt.</label>&nbsp;
                                                      <?php if ($admclearance_exist > 0)
        {
            $admdate = $admclearance_rs->clearance_dt;
            $admdate1 = date('Y-m-d', strtotime($admdate));
            echo $admdate1;
        }
        else
        {
            echo '<b>-</b>';
        } ?>
                                                   </p>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="row">
                                             <div class="col-lg-12">
                                                <div class="col-lg-2 col-md-2" >
                                                   <div class="form-group">
                                                      <label for="fin_cl" >Finance Clearance:</label>
                                                   </div>
                                                </div>
                                                <?php
        $fin_clearance = mysqli_query($con, "SELECT `fin_clearance`, `clearance_on` FROM `hr_fnf_financeentry` WHERE `resig_id` = '$supa_resig_id'");
        $finclearance_exist = mysqli_num_rows($fin_clearance);
        $finclearance_rs = mysqli_fetch_object($fin_clearance); ?>
                                                <div class="col-lg-1 col-md-6" style="float:left" >
                                                   <p>
                                                      <?php if ($finclearance_exist > 0)
        {
            echo $finclearance_rs->fin_clearance;
        }
        else
        {
            echo '<b>-</b>';
        } ?>
                                                   </p>
                                                </div>
                                                <div class="col-lg-2 col-md-6" style="float:left" >
                                                   <p><label for="fin_cl" >Dt.</label>&nbsp;
                                                      <?php if ($finclearance_exist > 0)
        {
            $findate = $finclearance_rs->clearance_on;
            $findate1 = date('Y-m-d', strtotime($findate));
            echo $findate1;
        }
        else
        {
            echo '<b>-</b>';
        } ?>
                                                   </p>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="col-lg-12" style="margin-bottom:20px;">
                                             <div class="col-lg-9 col-md-4">
                                                <table class="table table-dark table-hover table-striped" style="border:1px;border-color:#D0D3D4; ">
                                                   <thead>
                                                      <tr>
                                                         <th>Sl no.</th>
                                                         <th>Date</th>
                                                         <th>Message</th>
                                                      </tr>
                                                   </thead>
                                                   <tbody>
                                                      <?php if ($row_count1 > 0)
        {

            $dept_resig_id = $_GET['id'];
            $deptentry_msg = mysqli_query($con, "SELECT `dept_message`, `msg_on` FROM  `hr_fnf_deptentrymsg` WHERE `resig_id` = '$dept_resig_id'");
            if (mysqli_num_rows($deptentry_msg) > 0)
            {
                $m = 1;
                echo mysqli_error($con);
                while ($deptentry_msg_rs = mysqli_fetch_object($deptentry_msg))
                {
?>
                                                      <tr>
                                                         <td><?php echo $m; ?></td>
                                                         <td><?php echo $hrentry_msg_rs->msg_on; ?></td>
                                                         <td><?php echo $hrentry_msg_rs->dept_mesage; ?></td>
                                                      </tr>
                                                      <?php $m++;
                }
            }
        } ?>
                                                   </tbody>
                                                </table>
                                             </div>
                                          </div>
                                       </div>
                                       <!-- END OF main col-lg-12(super admin) -->
                                    </div>
                                    <!-- END OF main row(super admin) -->
                                 </fieldset>
                                 <!-- END OF Fieldset -->
                              </div>
                              <!-- END OF PANEL body -->
                           </div>
                           <!-- END OF PANEL default -->
                           <?php
    }
} //closing of main if
else
{ ?>
                           <div class="panel panel-default">
                              <div class="panel-body">
                                 <!-- START OF OFFICIAL DETAILS -->
                                 <fieldset style="margin-left: 10px;">
                                    <legend>
                                       <h5><b style="color: #752c2c;">Super Admin Details:</b></h5>
                                    </legend>
                                    <form action="fnfsettlement_appr_pro.php" method="post">
                                       <?php $supadminID = array(
        "1",
        "12",
        "42"
    ); //--------------------- Setting Up the user id's for Super Admin.
    if (!in_array($_SESSION['ERP_SESS_ID'], $supadminID))
    {

        $property5 = 'readonly';

    }
    else
    {
        $property5 = '';
    } ?>
                                       <div class="row">
                                          <div class="col-sm-12">
                                             <div class="col-lg-6">
                                                <div class="row">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="emp" >Pending Months</label>
                                                      </div>
                                                   </div>
                                                </div>
                                                <div class="row">
                                                   <?php
    $sal_details = mysqli_query($con,"SELECT m.* FROM (SELECT x.`mstr_id`, x.`pmonth`, x.`pyear`, x.`pd`  FROM  `hr_attendance_monthly_details` x, `hr_attendance_appr_details` y WHERE y.`m_actn`='1' AND y.`hamd_req_id` = x.`unique_id` AND x.`mstr_id` = '$memp_id5') AS m LEFT JOIN (SELECT x.*  FROM  `hr_employee_salary_report` x, `hr_employee_salary_processing` y WHERE x.`unique_id` = y.`id` AND y.`status`='0' AND x.`emp_id` = '$memp_id5') AS n ON  n.`emp_id` = m.`mstr_id`");

    while ($ftch = mysqli_fetch_object($sal_details))
    {

        $working_days =  $ftch->pd;
                       

      $year = $ftch->pyear;
      $month = $ftch->pmonth;

      $d=cal_days_in_month(CAL_GREGORIAN,$month,$year);
      $last_date = $year.'-'.$month.'-'.$d.' 00:00:00';

      $monthdt = $year.'-'.$month;

      $sql_fetchm = mysqli_query($con,"SELECT * FROM `hr_employee_service_register` WHERE  `id` = '$srvc_reg_id' AND `emp_srvc_reg_update` = '1'");

      $fetchm = mysqli_fetch_object($sql_fetchm);

      $query9 = mysqli_query($con, "SELECT `basic`, `inc_present_ctc`, `consolidated_or_not` FROM `hr_assignment_increment_archive` WHERE `inc_final_status`='Raised' AND `row_id` = '$srvc_reg_id' AND `from_dt` >= '$monthdt' ORDER BY `id` DESC");                          
                           $count4 = mysqli_num_rows($query9);
        if ($count4 > 0)
        {
        $exp = mysqli_fetch_object($query9);
        $basic = $exp->basic;
        $ca = $exp->ca; 
        $ma = $exp->ma;
        $hra = $exp->hra;
        $ctc = $exp->inc_present_ctc;
        $consolidated=$exp->consolidated_or_not;
        }
        else{
         $basic = $fetchm->basic; 
         $ca = $fetchm->ca; 
         $ma = $fetchm->ma;
         $hra = $fetchm->hra;
         $ctc = $fetchm->total_ctc;
         $consolidated=$fetchm->consolidated_or_not;  
        } 


                           $ctc_pay = $ctc/$d*$working_days;                        
                          if (isset($consolidated) && ($consolidated=='No' || $consolidated=='n/a')) {
                            $query1 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'EPF EMPLOYEE' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                          $exp1 = mysqli_fetch_object($query1);
                          $epf_rate = $exp1->value;
                         $epf = $basic*$epf_rate/100;                           
                          $query2 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI EMPLOYER' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                          $exp2 = mysqli_fetch_object($query2);
                          $esi_rate = $exp2->value;                         
                          $gross =  ($ctc - $epf) * 100 / (100 + $esi_rate);
                          $query3 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI APPLICABLE UPTO' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                          $exp3 = mysqli_fetch_object($query3);
                          $esi_upto = $exp3->value;
                          if($gross>$esi_upto) {                            
                            $total_gross = $ctc - $epf;
                            $esi_appli = 'No';
                            $esi_emye = 0;
                            $esi_empr=0;
                          }  else {
                            $total_gross = $gross;
                            $esi_appli = 'Yes';
                            $query4 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI EMPLOYEE' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                          $exp4 = mysqli_fetch_object($query4);
                          $esi_emye = $total_gross * $exp4->value/100;
                          $esi_empr = $gross*$esi_rate/100;         
                          }
                          } else{ $epf = 0; $esi = 0; $total_gross = $ctc;$esi_emye=0; $esi_empr=0; }
                          $basic1 = $basic/$d*$working_days; 
                          $ca = $ca/$d*$working_days; 
                          $ma = $ma/$d*$working_days;
                          $hra = $hra/$d*$working_days;
                          $sp = $ctc_pay - ( $basic1 + $hra + $ca + $ma ); 
                                                                                                   
                          /*$result = mysqli_query($con,"SELECT SUM(z.emi) as paid  FROM  `hr_earlysalary_request` x, `hr_earlysalary_emi_details` z WHERE x.`early_sal_req_id` = z.`early_sal_req_id` AND x.`fullname_id` = '$memp_id' AND z.`espay_status` IN('1','3') AND x.`esadv_id` != '' AND z.month= '$monthdt' GROUP BY z.`early_sal_req_id`");
                           $rs =mysqli_fetch_object($result); 
                           $result1 = mysqli_query($con,"SELECT SUM(z.emi_amount) as paid  FROM  `hr_advanceloan_request` x, `hr_advloan_emi_month_details` z WHERE x.`req_id` = z.`req_id` AND x.`fullname_id` = '$memp_id' AND z.`pay_status`  IN('1','3')AND z.`my_details`= '$monthdt' GROUP BY z.`req_id`");
                           $rs1 =mysqli_fetch_object($result1); 
                           $result2 = mysqli_query($con,"SELECT SUM(z.amount_paid) as paid  FROM  `hr_assetfinance_request` x, `hr_assetfinance_emi_month_details` z WHERE x.`af_req_id` = z.`af_req_id` AND x.`name_id` = '$memp_id' AND z.`pay_status` IN('1','3')AND z.`my_details`= '$monthdt' GROUP BY z.`req_id`");
                           $rs2 =mysqli_fetch_object($result2); */
                           $total_gross1 = $total_gross/$d*$working_days;
                           $esi_emye1 = $esi_emye/$d*$working_days;
                           $epf1 = $epf/$d*$working_days;
                           $net = $total_gross1 - ($esi_emye1 + $epf1);

                           $result2 = mysqli_query($con,"SELECT x.* FROM `hr_mstr_deductions` x, `hr_monthly_deduction` y WHERE y.`deduction_id` = x.`id` AND y.month = '$monthdt' AND x.`status` = '1' GROUP BY x.`id` ");
                                   $total_appr_amount = 0; 
                                  while($fetch2=mysqli_fetch_object($result2))
      {  

                            $emidetails = mysqli_query($con , "SELECT SUM(y.`appr_amount`) as amount FROM `hr_monthly_deduction` x, `hr_monthly_deduction_list` y WHERE x.`uniqueid` = y.`uniqueid` AND x.`deduction_id` = '$fetch2->id' AND x.`month` = '$monthdt' AND x.`approval_status` = '2' AND y.`emp_srvc_reg_id` = '$srvc_reg_id' GROUP BY y.`emp_srvc_reg_id`");
                   $fetchemidetails = mysqli_fetch_object($emidetails);
$appr_amount = $fetchemidetails->amount;
               
 $total_appr_amount = $total_appr_amount + round($appr_amount);       
    } $total_net = $net - $total_appr_amount; 
?><div class="col-lg-12">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="emp" >
                                                            <?php
        $month = $ftch->pyear.'-'.$ftch->pmonth;
        $month1 = date('F', strtotime($month));
        echo $month1; ?></label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <input type="text" name="" id="amount" class="form-control"  value="<?php echo round($total_net);?>"  readonly>
                                                      </div>
                                                   </div>
                                                   </div>
                                                   <?php
    } ?>
                                                </div>
                                                <?php
    $resigid_sa4 = $_GET['id'];
    $sal_blnc = mysqli_query($con, "SELECT SUM(`amount`) as amount FROM `hr_fnf_hrsalbalance_entry` WHERE  `resig_id` = '$resigid_sa4'");
    $sal_blnc_row = mysqli_num_rows($sal_blnc);
    $sal_blnc_rs = mysqli_fetch_object($sal_blnc); ?>
                                                <input type="hidden" name="sal_amount" id="sal_amount" class="form-control"  value="<?php if ($sal_blnc_row > 0)
    {
        echo $sal_blnc_rs->amount;
    }
    else
    {
        echo 0;
    } ?> " <?php echo $property5; ?>>
                                                <div class="row">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="lv_encsh" >Leave Encashment</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <input type="text" name="lv_encsh" id="lv_encsh" class="form-control " oninput= "calculateSum()" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  value="<?php echo $gross_amt; ?>" readonly>
                                                         <input type="hidden" name="emp" id="emp" class="form-control" value="<?php echo $_GET['memp_id'] ?> " >
                                                         <input type="hidden" name="resig_id" id="resig_id" class="form-control" value="<?php echo $_GET['id'] ?>" >
                                                         <input type="hidden" name="srvc_id" id="srvc_id" class="form-control" value="<?php echo $_GET['srvc_id'] ?>" >
                                                      </div>
                                                   </div>
                                                </div>
                                                <div class="row">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="ded" >DED</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <input type="text" name="ded" id="ded" class="form-control" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  value="" readonly>
                                                      </div>
                                                   </div>
                                                </div>
                                                <div class="row">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="fin_due" >Finance Due</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <?php
    $resigid_sa2 = $_GET['id'];
    $fin_due = mysqli_query($con, "SELECT `total_due` FROM `hr_fnf_financeentry` WHERE  `resig_id` = '$resigid_sa2'");
    $fin_due_row = mysqli_num_rows($fin_due);
    $fin_due_rs = mysqli_fetch_object($fin_due); ?>
                                                         <input type="text" name="fin_due" id="fin_due" class="form-control " oninput= "calculateSum()" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  value="<?php if ($fin_due_row > 0)
    {
        echo $fin_due_rs->total_due;
    }
    else
    {
        echo 0;
    } ?>" readonly>
                                                      </div>
                                                   </div>
                                                </div>
                                                <div class="row">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="adm_due" >Admin Due</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <?php
    $resigid_sa3 = $_GET['id'];
    $adm_due = mysqli_query($con, "SELECT `asset_pen_charges` FROM `hr_fnf_adminentry` WHERE  `resig_id` = '$resigid_sa3'");
    $adm_due_row = mysqli_num_rows($adm_due);
    $adm_due_rs = mysqli_fetch_object($adm_due); ?>
                                                         <input type="text" name="adm_due" id="adm_due" class="form-control " afterinput= "calculateSum()" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  value="<?php if ($adm_due_row > 0)
    {
        echo $adm_due_rs->asset_pen_charges;
    }
    else
    {
        echo 0;
    } ?>" readonly>
                                                      </div>
                                                   </div>
                                                </div>
                                                <div class="row">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="fnl_payment" >Final Payment</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <input type="text" name="fnl_payment" id="fnl_payment" class="form-control " onblur="calculateSum()" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  value="" readonly>
                                                      </div>
                                                   </div>
                                                </div>
                                                <div class="row">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="sa_clearance" >Clearance</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <select class="form-control" name="sa_clearance" id="sa_clearance" <?php echo $property5; ?> required>
                                                            <option value="yes">Yes</option>
                                                            <option value="no">No</option>
                                                         </select>
                                                      </div>
                                                   </div>
                                                </div>
                                             </div>
                                             <?php $ftchdata = mysqli_query($con, "SELECT x.* FROM `fin_fnf` x WHERE x.`id` = '$resigid_sa3'");
    $ftchdata_rs = mysqli_fetch_object($ftchdata); ?>
                                             <div class="col-lg-6">
                                                <div class="row">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="dor" >DOR</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-5 col_md-4">
                                                      <div class="form-group">
                                                         <input type="text" name="dor" id="dor" class="form-control" value="<?php echo $ftchdata_rs->regndt; ?>" readonly>
                                                      </div>
                                                   </div>
                                                </div>
                                                <div class="row">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="noticeprd" >Notice Period</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-5 col_md-4">
                                                      <div class="form-group">
                                                         <div class="input-group">
                                                            <input type="text" name="noticeprd" id="noticeprd" class="form-control" value="<?php echo $ftchdata_rs->noticeprd; ?>" readonly>
                                                            <span class="input-group-addon" style="font-weight: bolder;">Days</span>
                                                         </div>
                                                      </div>
                                                   </div>
                                                </div>
                                                <div class="row">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="awd" >Actual Last Working Day</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-5 col_md-4">
                                                      <div class="form-group">
                                                        <?php 
                                                        $regn_dt = $ftchdata_rs->regndt;
                                                        $acp_notice_period = $ftchdata_rs->noticeprd_apc;
                                                        $lastWorkDate = strtotime("+".$acp_notice_period." days", strtotime($regn_dt));?>
                                                         <div class="input-group">
                                                            <div class='input-group date' id='datetimepicker7'>
                                                               <input type="text" name="alwd" id="alwdsa" class="form-control" value="<?php echo date("Y-m-d", $lastWorkDate); ?>" onblur="dfrncsa()" readonly>
                                                               <span class="input-group-addon">
                                                               <span class="glyphicon glyphicon-calendar"></span>
                                                               </span>
                                                            </div>
                                                         </div>
                                                      </div>
                                                   </div>
                                                </div>
                                                <div class="row">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="lwd" >Last Working Day</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-5 col_md-4">
                                                      <div class="form-group">
                                                         <div class="input-group">
                                                            <div class='input-group date' id='datetimepicker6'>
                                                               <input type="text" name="lwd" id="lwdsa" class="form-control" value="<?php echo $ftchdata_rs->lastdt; ?>" readonly>
                                                               <span class="input-group-addon">
                                                               <span class="glyphicon glyphicon-calendar"></span>
                                                               </span>
                                                            </div>
                                                         </div>
                                                      </div>
                                                   </div>
                                                </div>
                                                <div class="row">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="dif" >Difference</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-4 col_md-4">
                                                      <div class="form-group">
                                                         <input type="text" name="dif" id="dif" class="form-control" value="<?php echo $diff;?>" readonly>
                                                      </div>
                                                   </div>
                                                </div>
                                                <div class="row">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="pds" >PDS</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-4 col_md-4">
                                                      <div class="form-group">
                                                         <input type="text" name="pds" id="pds" class="form-control" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  value="<?php echo $pds;?>" readonly>
                                                      </div>
                                                   </div>
                                                </div>
                                                <div class="row">
                                                   <div class="col-lg-5 col_md-5">
                                                      <div class="form-group">
                                                         <label for="waiver_acpt" >Waiver ACPT</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-4 col_md-4">
                                                      <div class="form-group">
                                                         <select class="form-control" name="waiver_acpt" id="waiver_acpt" <?php echo $property5; ?>>
                                                            <option value="yes">Select</option>
                                                            <option value="yes">Yes</option>
                                                            <option value="no">No</option>
                                                         </select>
                                                      </div>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="row">
                                                <div class="col-lg-12">
                                                   <div class="col-lg-2 col-md-2" >
                                                      <div class="form-group">
                                                         <label for="sa_message" >Message</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-6 col-md-6" >
                                                      <div class="form-group">
                                                         <textarea class="form-control" row="4" name="sa_message" id="sa_message" <?php echo $property5; ?> required></textarea>
                                                      </div>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="row">
                                                <div class="col-lg-12">
                                                   <label for="cl_details" ><b style="color: #752c2c;"><u>Clearance Details</u></b></label>
                                                </div>
                                             </div>
                                             <?php
    $resigid_sa5 = $_GET['id'];
    $hr_clearance = mysqli_query($con, "SELECT `hr_clearance`, `clearance_on` FROM `hr_fnf_hrentry` WHERE `resig_id` = '$resigid_sa5'");
    $hrclearance_rw = mysqli_num_rows($hr_clearance);
    $hrclearance_rs = mysqli_fetch_object($hr_clearance); ?>
                                             <div class="row">
                                                <div class="col-lg-12">
                                                   <div class="col-lg-2 col-md-2" >
                                                      <div class="form-group">
                                                         <label for="hr_cl" >HR Clearance:</label>
                                                      </div>
                                                   </div>
                                                   <div class="col-lg-1 col-md-6" style="float:left" >
                                                      <p><?php if ($hrclearance_rw > 0)
    {
        echo $hrclearance_rs->hr_clearance;
    }
    else
    {
        echo '-';
    } ?></p>
                                                   </div>
                                                   <div class="col-lg-2 col-md-6" style="float:left" >
                                                      <p><label for="hr_cl" >Dt.</label>&nbsp;
                                                         <?php if ($hrclearance_rw > 0)
    {
        $yeshrdt = $hrclearance_rs->clearance_on;
        $yeshrdt1 = date('Y-m-d', strtotime($yeshrdt));
        echo $yeshrdt1;
    }
    else
    {
        echo '-';
    } ?>
                                                      </p>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="row">
                                                <div class="col-lg-12">
                                                   <div class="col-lg-2 col-md-2" >
                                                      <div class="form-group">
                                                         <label for="dept_cl" >Department Clearance:</label>
                                                      </div>
                                                   </div>
                                                   <?php
    $dp_clearance = mysqli_query($con, "SELECT `dept_clearance`, `clearance_dt` FROM `hr_fnf_deptentry` WHERE `resig_id` = '$resigid_sa5'");
    $dpclearance_exist = mysqli_num_rows($dp_clearance);
    $dpclearance_rs = mysqli_fetch_object($dp_clearance); ?>
                                                   <div class="col-lg-1 col-md-6" style="float:left" >
                                                      <p>
                                                         <?php if ($dpclearance_exist > 0)
    {
        echo $dpclearance_rs->dept_clearance;
    }
    else
    {
        echo '<b>-</b>';
    } ?>
                                                      </p>
                                                   </div>
                                                   <div class="col-lg-2 col-md-6" style="float:left" >
                                                      <p><label for="dept_cl" >Dt.</label>&nbsp;
                                                         <?php if ($dpclearance_exist > 0)
    {
        $yesdeptdt = $dpclearance_rs->clearance_dt;
        $yesdeptdt1 = date('Y-m-d', strtotime($yesdeptdt));
        echo $yesdeptdt1;
    }
    else
    {
        echo '<b>-</b>';
    } ?>
                                                      </p>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="row">
                                                <div class="col-lg-12">
                                                   <div class="col-lg-2 col-md-2" >
                                                      <div class="form-group">
                                                         <label for="adm_cl" >Admin Clearance:</label>
                                                      </div>
                                                   </div>
                                                   <?php
    $adm_clearance = mysqli_query($con, "SELECT `admin_clearance`, `clearance_dt` FROM `hr_fnf_adminentry` WHERE `resig_id` = '$resigid_sa5'");
    $admclearance_exist = mysqli_num_rows($adm_clearance);
    $admclearance_rs = mysqli_fetch_object($adm_clearance); ?>
                                                   <div class="col-lg-1 col-md-6" style="float:left" >
                                                      <p>
                                                         <?php if ($admclearance_exist > 0)
    {
        echo $admclearance_rs->admin_clearance;
    }
    else
    {
        echo '<b>-</b>';
    } ?>
                                                      </p>
                                                   </div>
                                                   <div class="col-lg-2 col-md-6" style="float:left" >
                                                      <p><label for="adm_cl" >Dt.</label>&nbsp;
                                                         <?php if ($admclearance_exist > 0)
    {
        $yesadmdt = $admclearance_rs->clearance_dt;
        $yesadmdt1 = date('Y-m-d', strtotime($yesadmdt));
        echo $yesadmdt1;
    }
    else
    {
        echo '<b>-</b>';
    } ?>
                                                      </p>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="row">
                                                <div class="col-lg-12">
                                                   <div class="col-lg-2 col-md-2" >
                                                      <div class="form-group">
                                                         <label for="fin_cl" >Finance Clearance:</label>
                                                      </div>
                                                   </div>
                                                   <?php
    $fin_clearance = mysqli_query($con, "SELECT `fin_clearance`, `clearance_on` FROM `hr_fnf_financeentry` WHERE `resig_id` = '$resigid_sa5'");
    $finclearance_exist = mysqli_num_rows($fin_clearance);
    $finclearance_rs = mysqli_fetch_object($fin_clearance); ?>
                                                   <div class="col-lg-1 col-md-6" style="float:left" >
                                                      <p>
                                                         <?php if ($finclearance_exist > 0)
    {
        echo $finclearance_rs->fin_clearance;
    }
    else
    {
        echo '<b>-</b>';
    } ?>
                                                      </p>
                                                   </div>
                                                   <div class="col-lg-2 col-md-6" style="float:left" >
                                                      <p><label for="fin_cl" >Dt.</label>&nbsp;
                                                         <?php if ($finclearance_exist > 0)
    {
        $yesfindt = $finclearance_rs->clearance_on;
        $yesfindt1 = date('Y-m-d', strtotime($yesfindt));
        echo $yesfindt1;
    }
    else
    {
        echo '<b>-</b>';
    } ?>
                                                      </p>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="col-lg-12" >
                                                <?php $supadminID = array(
        "1",
        "12",
        "42"
    ); //--------------------- Setting Up the user id's for Super Admin.
    if (in_array($_SESSION['ERP_SESS_ID'], $supadminID))
    { ?>
                                                <input type="submit" name="submit_sa" id="submit_sa" value="SUBMIT" class="btn btn-success mr-2" style="float:right;margin-bottom: 20px; margin-right: 30px;">
                                                <?php
    } ?>
                                             </div>
                                          </div>
                                       </div>
                                       <!-- END OF main col-lg-12(super admin) -->
                                    </form>
                                 </fieldset>
                                 <!-- END OF Fieldset -->
                              </div>
                              <!-- END OF PANEL body -->
                           </div>
                           <!-- END OF PANEL default -->
                           <?php
} // closing of main else
 ?>
                        </div>
                        <!-- END OF tab pane for super admin -->
                        <!------------------End  tab Content -->                       
                     </div>
                     <!------------------End  OF Col-xs-10--> 
                  </div>
                  <!------------------End  OF Col-sm-12-->
               </div>
               <!------------------End  OF Col-row-->
            </div>
            <p style="padding-top:150px;">&nbsp;</p>
         </div>
         <!-- /#page-wrapper -->
         <?php require_once ('../footer.php'); ?>
      </div>
      <!-- /#wrapper -->      
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
   </body>
</html>