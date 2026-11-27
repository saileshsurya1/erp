<?php require_once('../auth.php'); ?>
<?php require_once('../config.php');
   include('../workflownotif.php'); ?>
<?php
   if (!empty($_REQUEST['hsid'])) {
       $hsid = $_REQUEST['hsid'];
       $resulths = mysqli_query($con, "SELECT * FROM hi_tomi_details WHERE hi_id = '$hsid' ");
       $fetchs = mysqli_fetch_object($resulths);
   }

   ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>
        <?php if (isset($_GET['id'])) {
         echo "Update HI TOMI Details :";
         } else {
         echo "Add HI TOMI Details :";
         } ?> : Suryam Group
     </title>

      <!-- Bootstrap Core CSS -->
      <link href="../css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../css/timeline.css" rel="stylesheet">
      <!-- Custom CSS -->
      <!-- Morris Charts CSS -->
      <link href="../css/morris.css" rel="stylesheet">
      <link href="../css/startmin.css" rel="stylesheet">

      <!-- Custom Fonts -->
      <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
      <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
      <![endif]-->
      <!-- jQuery -->
      <!-- <script src="../js/jquery.min.js"></script> -->
      <!-- Bootstrap Core JavaScript -->
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <!-- <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> -->
      <script src="https://unpkg.com/sweetalert2@7.8.2/dist/sweetalert2.all.js"></script>
      <!-- Used For Auto Typing Search -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
      <!-- // Used For Auto Typing Search-->
      <!-- -->
      <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
      <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
      <!-- -->
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <link rel="shortcut icon" href="images/favicon.png" />
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <style>
         .required {
         color: red;
         }
      </style>
      <script>
         $(document).ready(function() {
             startclock();
             $('#hi_rpname1').select2({
                 placeholder: "Select responsible person",
                 minimumInputLength: 1,
                 required: "Please select your starting point."
             });
             $('#subhi_rpname').select2({
                 placeholder: "Select responsible person",
                 minimumInputLength: 1,
                 required: "Please select your starting point."
             });
         });
      </script>
      <script>
         $(function() {
             $('.datetimepicker1').datetimepicker({
                 format: 'YYYY-MM-DD',
                 minDate:new Date(),
                 disabledDates: [new Date()]
             });
             $('.datetimepicker2').datetimepicker({
                 format: 'YYYY-MM-DD',
                 minDate:new Date(),
                 disabledDates: [new Date()]
             });
             $('.hi_tools').selectize({
                 sortField: 'text'
             });
             $('.hi_pid1').selectize({
                 sortField: 'text'
             });
             $('#hi_prjid').selectize({
                 sortField: 'text'
             });
             $('.hi_raname').selectize({
                 sortField: 'text'
             });
         });
         // function newformselct(x){
         //    $('#hi_rpname'+x+'').select2({
         //                   placeholder: "Select responsible person",
         //                   minimumInputLength: 1,
         //                   required: "Please select your starting point."
         //                   });
         //          $('#hi_tools'+x+'').selectize({
         //             sortField: 'text'
         //          });
         //          $('#hi_pid'+x+'' ).selectize({
         //             sortField: 'text'
         //          });
         //          $('#hi_spid'+x+'').selectize({
         //             sortField: 'text'
         //          });
         //          $('#hi_raname'+x+'').selectize({
         //             sortField: 'text'
         //          });
         // }
      </script>
      <script type="text/javascript">
         $(document).ready(function() {
             $(".hi_pid1").on('change',function() {
                 var prj = $(this).val();
                 if (prj != '') {
                     $.ajax({
                         url: "subproject_data.php",
                         data: {
                             prj: prj
                         },
                         type: 'POST',
                         success: function(data) {
                             $('#hi_spid1').html(data);
                         }
                     });
                 } else {
                     $("#hi_spid1").html("<option value=''>---Sub Project Not Available---</option>");
                 }
             });

             $("#hi_prjid").on('change',function() {
                 var prj = $(this).val();
                 if (prj != '') {
                     $.ajax({
                         url: "subproject_data.php",
                         data: {
                             prj: prj
                         },
                         type: 'POST',
                         success: function(data) {
                             $('#hi_sprjid').html(data);
                         }
                     });
                 } else {
                     $("#hi_sprjid").html("<option value=''>---Sub Project Not Available---</option>");
                 }
             });
         });

      </script>
      <script>
         function validate(incid){
             var hi_tools = $("#form"+incid+" .hi_tools").val();
             var hi_desc = $("#form"+incid+" .hi_desc").val();
             var datetimepicker1 = $('#form'+incid+' .datetimepicker1').val();
             var hi_pid = $("#form"+incid+" .hi_pid"+incid).val();
             var hi_spid = $("#form"+incid+" #hi_spid"+incid).val();
             var hi_raname = $("#form"+incid+" .hi_raname").val();
             var hi_rpname = $("#form"+incid+" #hi_rpname"+incid).val();
             var priority = $("#form"+incid+" .priority").val();
             var hi_file = $("#form"+incid+" .hi_file").val();
             var hi_srcofhitomi = $("#form"+incid+" #hi_srcofhitomi").val();
             if (hi_tools == '') {
                 $("#form"+incid+" .hi_tools").css("border", "2px solid #ec1313");
                 $("#form"+incid+" .hi_tools").focus();
                 $('#form'+incid+' .etools').html(" Select Hi TOMI Tool !");
                  $('#form'+incid+' .errortools').show().delay(6000).fadeOut();
                 return false;
             }
             if (hi_pid == '') {
                 $('#form'+incid+' .hi_pid'+incid).css("border", "2px solid #ec1313");
                 $('#form'+incid+' .hi_pid'+incid).focus();
                 $('#form'+incid+' #eprj').html(" Select Project !");
                  $('#form'+incid+' #errorprj').show().delay(6000).fadeOut();
                 return false;
             }
             if (hi_spid == '') {
                 $('#form'+incid+' #hi_spid'+incid).css("border", "2px solid #ec1313");
                 $('#form'+incid+' #hi_spid'+incid).focus();
                 $('#form'+incid+' #esprj').html(" Select Sub Project !");
                  $('#form'+incid+' #errorsprj').show().delay(6000).fadeOut();
                 return false;
             }
             if (hi_raname == '') {
                 $('#form'+incid+' .hi_raname').css("border", "2px solid #ec1313");
                 $('#form'+incid+' .hi_raname').focus();
                 $('#form'+incid+' #erai').html(" Select Raiser Person !");
                  $('#form'+incid+' #errorra').show().delay(6000).fadeOut();
                 return false;
             }
             if (hi_rpname == null) {
                 $('#form'+incid+' #hi_rpname'+incid).css("border", "2px solid #ec1313");
                 $('#form'+incid+' #hi_rpname'+incid).focus();
                 $('#form'+incid+' #eres').html(" Select Responsible Person !");
                  $('#form'+incid+' #errorres').show().delay(6000).fadeOut();
                 return false;
             }
             if (priority == '') {
                 $('#form'+incid+' .priority').css("border", "2px solid #ec1313");
                 $('#form'+incid+' .priority').focus();
                 $('#form'+incid+' #epri').html(" Select Priority !");
                  $('#form'+incid+' #errorpri').show().delay(6000).fadeOut();
                 return false;
             }
             if (datetimepicker1 == '') {
                 $('#form'+incid+' .datetimepicker1').css("border", "2px solid #ec1313");
                 $('#form'+incid+' .datetimepicker1').focus();
                 $('#form'+incid+' #edate').html("Select due Date !");
                  $('#form'+incid+' #errordate').show().delay(6000).fadeOut();
                 return false;
             }
             if (hi_srcofhitomi == '') {
                 $('#form'+incid+' #hi_srcofhitomi').css("border", "2px solid #ec1313");
                 $('#form'+incid+' #hi_srcofhitomi').focus();
                 $('#form'+incid+' #esrc').html("Enter Source Of Hitomi !");
                  $('#form'+incid+' #errorsrc').show().delay(6000).fadeOut();
                 return false;
             }
             if (hi_desc == '') {
                 $('#form'+incid+' .hi_desc').css("border", "2px solid #ec1313");
                 $('#form'+incid+' .hi_desc').focus();
                 $('#form'+incid+' #edsc').html(" Enter Description !");
                  $('#form'+incid+' #errordsc').show().delay(6000).fadeOut();
                 return false;
             } else {
                 var count = $("#formincnum").val();
                 var datastring =  new FormData($("#form"+incid+"")[0]);//console.log(datastring);
                 $.ajax({
                     url: "hiformaction.php",
                     data: datastring ,
                     type: 'POST',
                     enctype: 'multipart/form-data',
                     processData: false,
                     contentType: false,
                     success: function(data) {
                         if(data == 0){
                             if(count > 1){
                             swal("HITOMI!", "Added Successfully !", "success");
                             $("#append"+incid+"").hide();
                             ncount = count - 1;
                             $("#formincnum").val(ncount);
                             } else if( count == 1 ){
                             swal({
                                 title: 'HITOMI!',
                                 text: 'Added Successfully !',
                                 type: 'success',
                                 confirmButtonColor: '#27934b',
                                 confirmButtonText: 'Ok'
                                 }).then((result) => {
                                 if (result.value == true) {
                                    <?php if($_GET['types']=='assignedbyme'){ ?>
                                     window.location = "all_assigned_byme.php";
                                     <?php } else if($_GET['types']=='assignedtome') { ?>
                                     window.location = "all_assigned_tome.php";
                                     <?php } else { ?>
                                     window.location = "all_hitomi.php";
                                     <?php } ?>
                                 }
                                 });
                             }
                         }
                     }
                 });
             }
         }

         function subvalidate(){
             var subhi_tools = $("#subhi_tools").val();
             var subhi_desc = $("#subhi_desc").val();
             var subdatetimepicker2 = $('#subdatetimepicker2').val();
             var hi_prjid = $("#hi_prjid").val();
             var hi_sprjid = $("#hi_sprjid").val();
             var subhi_raname = $("#subhi_raname").val();
             var subhi_rpname = $("#subhi_rpname").val();
             var subpriority = $("#subpriority").val();
             var subhi_file = $("#subhi_file").val();
             var subhi_srcofhitomi = $("#subhi_srcofhitomi").val();
             if (subhi_tools == '') {
                 $("#subhi_tools").css("border", "2px solid #ec1313");
                 $("#subhi_tools").focus();
                 $('#subetools').html(" Select Hi TOMI Tool !");
                  $('#suberrortools').show().delay(6000).fadeOut();
                 return false;
             }
             if (hi_prjid == '') {
                 $('#hi_prjid').css("border", "2px solid #ec1313");
                 $('#hi_prjid').focus();
                 $('#subeprj').html(" Select Project !");
                  $('#suberrorprj').show().delay(6000).fadeOut();
                 return false;
             }
             if (hi_sprjid == '') {
                 $('#hi_sprjid').css("border", "2px solid #ec1313");
                 $('#hi_sprjid').focus();
                 $('#subesprj').html(" Select Sub Project !");
                  $('#suberrorsprj').show().delay(6000).fadeOut();
                 return false;
             }
             if (subhi_raname == '') {
                 $('#subhi_raname').css("border", "2px solid #ec1313");
                 $('#subhi_raname').focus();
                 $('#suberai').html(" Select Raiser Person !");
                  $('#suberrorra').show().delay(6000).fadeOut();
                 return false;
             }
             if (subhi_rpname == null) {
                 $('#subhi_rpname'+incid).css("border", "2px solid #ec1313");
                 $('#subhi_rpname'+incid).focus();
                 $('#suberes').html(" Select Responsible Person !");
                  $('#suberrorres').show().delay(6000).fadeOut();
                 return false;
             }
             if (subpriority == '') {
                 $('#subpriority').css("border", "2px solid #ec1313");
                 $('#subpriority').focus();
                 $('#subepri').html(" Select Priority !");
                  $('#suberrorpri').show().delay(6000).fadeOut();
                 return false;
             }
             if (subdatetimepicker2 == '') {
                 $('#subdatetimepicker2').css("border", "2px solid #ec1313");
                 $('#subdatetimepicker2').focus();
                 $('#subedate').html("Select due Date !");
                  $('#suberrordate').show().delay(6000).fadeOut();
                 return false;
             }
             if (subhi_srcofhitomi == '') {
                 $('#subhi_srcofhitomi').css("border", "2px solid #ec1313");
                 $('#subhi_srcofhitomi').focus();
                 $('#subesrc').html("Enter Source of Hitomi !");
                  $('#suberrorsrc').show().delay(6000).fadeOut();
                 return false;
             }
             if (subhi_desc == '') {
                 $('#subhi_desc').css("border", "2px solid #ec1313");
                 $('#subhi_desc').focus();
                 $('#subedsc').html(" Enter Description !");
                  $('#suberrordsc').show().delay(6000).fadeOut();
                 return false;
             } else {
                 var datastring =  new FormData($("#subform")[0]);//console.log(datastring);
                 var subhid = $('#subhid').val();
                 $.ajax({
                     url: "subhiformaction.php",
                     data: datastring ,
                     type: 'POST',
                     enctype: 'multipart/form-data',
                     processData: false,
                     contentType: false,
                     success: function(data) {
                         if(data == 0){
                             swal({
                                 title: 'HITOMI!',
                                 text: 'Added Successfully !',
                                 type: 'success',
                                 confirmButtonColor: '#27934b',
                                 confirmButtonText: 'Ok'
                                 }).then((result) => {
                                 if (result.value == true) {
                                     window.location = "view-hitomi.php?id="+subhid;
                                 }
                                 });
                         }
                     }
                 });
             }
         }

         function subproject(formid){
         var prj = $('#hi_pid'+formid).val();
         if (prj != '') {
             $.ajax({
                 url: "subproject_data.php",
                 data: {
                     prj: prj
                 },
                 type: 'POST',
                 success: function(data) {
                     $('#hi_spid'+formid).html(data);
                 }
             });
         } else {
             $('#hi_spid'+formid).html("<option value=''>---Sub Project Not Available---</option>");
         }
         }
      </script>
      <script type="text/javascript">
         $(document).ready(function() {
             x = 1;
             var wrap = $(".input_fields_wrap");
             $(".addmore").click(function(e) {
               x++;
                 e.preventDefault();
                     $.ajax({
                     url: "ajx_moreform.php",
                     data: {x : x},
                     type: 'POST',
                     success: function(data) {
                           $(wrap).append(data);
                           $("#formincnum").val(x);
                           // newformselct(x);
                           $('.datetimepicker1').datetimepicker({
                              format: 'YYYY-MM-DD',
                              minDate:new Date(),
                              disabledDates: [new Date()]
                           });
                           $('#form'+x+' #hi_rpname'+x+'').select2({
                           placeholder: "Select responsible person",
                           minimumInputLength: 1,
                           required: "Please select your starting point."
                           });
                           $('#form'+x+' #hi_tools'+x+'').selectize({
                              sortField: 'text'
                           });
                           $('#form'+x+' #hi_pid'+x+'' ).selectize({
                              sortField: 'text'
                           });
                           $('#form'+x+' #hi_raname'+x+'').selectize({
                              sortField: 'text'
                           });
                        }
                     });
            });

            $(wrap).on("click", ".remove_field", function(e) { //user click on remove text
                    e.preventDefault();
                    $(this).closest('.append').remove();
                    x--;
                    $("#formincnum").val(x);
                });
         });
      </script>
      <script>
         $(".checkbox-menu").on("change", "input[type='checkbox']", function() {
             $(this).closest("li").toggleClass("active", this.checked);
         });
         $(document).on('click', '.allow-focus', function(e) {
             e.stopPropagation();
         });
      </script>
      <?php if (isset($submsg)) { ?>
      <script type="text/javascript">
         $(document).ready(function() {
          swal({
             title: 'HITOMI!',
             text: '<?= $submsg; ?> !',
             type: 'success',
             confirmButtonColor: '#27934b',
             confirmButtonText: 'Ok'
           }).then((result) => {
             if (result.value == true) {
               window.location = "view-hitomi.php?id=<?= $hsid; ?>";
             }
           });
         });
      </script>
      <?php } ?>
      <style>
         .checkbox-menu li label {
         display: block;
         padding: 3px 10px;
         clear: both;
         font-weight: normal;
         line-height: 1.42857143;
         color: #333;
         white-space: nowrap;
         margin: 0;
         transition: background-color .4s ease;
         }
         .checkbox-menu li input {
         margin: 0px 5px;
         top: 2px;
         position: relative;
         }
         .checkbox-menu li.active label {
         background-color: #cbcbff;
         font-weight: bold;
         }
         .checkbox-menu li label:hover,
         .checkbox-menu li label:focus {
         background-color: #f5f5f5;
         }
         .checkbox-menu li.active label:hover,
         .checkbox-menu li.active label:focus {
         background-color: #b8b8ff;
         }
      </style>
   </head>
   <body>
      <div id="wrapper">
         <!-- Navigation -->
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <?php require_once('../header.php'); // include Header Portion  ?>
            <?php require_once('../menu.php'); // include Menu Portion  ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
                <div class="row">
                   <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                      <h4 class="page-header alert-success p-3 fw-bolder"><?php if (isset($_GET['id'])) {
                         echo "Update Details :";
                         } else {
                         echo "Raise HI TOMI :";
                         } ?></h4>
                   </div>
                </div>
                  <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="billentry-topsec">
                        <div class="float-right mb-2">
                           <a onClick="history.back()" class="btn btn-warning fw-bolder"> HI Tomi List</a>
                        </div>
                     </div>
                  </div>
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                      <h5 class="fw-bolder">Details:</h5>
                   </div>
               </div>

                <div class="row">
                   <!-- Body Starts Here -->
                   <?php if (isset($emsg)) {
                      echo "<i style=color:#db1818;font-size:20px;>" . $emsg . "</i>";
                      }
                   ?>
                   <div style="display:<?php if (!empty($hsid)) { echo 'none';} ?>">
                      <div class="p-3" style="border: 2px dashed black;margin-bottom: 10px;" id="append1">
                         <form name="form" method="post" id="form1" class="forms-sample" enctype="multipart/form-data">
                            <div class="form-row">
                               <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                  <div class="form-group">
                                     <label for="">Tools</label><span class="required">  *</span>
                                     <select name="hi_tools"   class="form-control hi_tools"  >
                                        <option value=''> Select Tools</option>
                                        <?php
                                           $eq = "SELECT * FROM `hi_tomi_tools` WHERE `status`='1' ";
                                           $efq = mysqli_query($con, $eq);
                                           while ($egq = mysqli_fetch_object($efq)) {
                                           echo '<option value="' . $egq->id . '">' . $egq->h_name . '</option>';
                                           }
                                           ?>
                                     </select>
                                     <div class="col-md-12 errortools  mt-2"   style="display:none;" align="center">
                                        <strong style="color:red;font-size: 14px;" class="etools"></strong>
                                     </div>
                                  </div>
                               </div>
                               <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                  <div class="form-group">
                                     <label for="pname">Project Name</label><span class="required">  *</span>
                                     <select name="hi_pid" id="hi_pid1" class="form-control hi_pid1"  >
                                        <option selected value="">--Select Project--</option>
                                        <?php
                                           $pq = "SELECT * FROM `prj_project` WHERE `status`='1' ";
                                           $pfq = mysqli_query($con, $pq);
                                           while ($pgq = mysqli_fetch_object($pfq)) {
                                               echo '<option value="' . $pgq->id . '">' . $pgq->pname . '</option>';
                                           }
                                           ?>
                                     </select>
                                     <div class="col-md-12  mt-2" id="errorprj " style="display:none;" align="center">
                                        <strong style="color:red;font-size: 14px;" id="eprj"></strong>
                                     </div>
                                  </div>
                               </div>
                               <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                  <div class="form-group">
                                     <label for="spid">Sub Project Name</label><span class="required">  *</span>
                                     <select name="hi_spid" id="hi_spid1" class="form-control hi_spid"  >
                                        <option value="">--Select Project First--</option>
                                     </select>
                                     <div class="col-md-12  mt-2" id="errorsprj" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 14px;" id="esprj"></strong>
                                     </div>
                                  </div>
                               </div>
                               <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                  <div class="form-group">
                                     <label for="pname">Raiser</label><span class="required">  *</span>
                                     <select name="hi_raname" id="hi_raname" class="form-control hi_raname"  >
                                        <option selected value="">--Select Raiser--</option>
                                        <?php
                                           $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                                           $efq = mysqli_query($con, $eq);
                                           while ($egq = mysqli_fetch_object($efq)) {
                                               echo '<option value="' . $egq->id . '">' . $egq->fullname . '(' . $egq->designation . ')</option>';
                                           }
                                           ?>
                                     </select>
                                     <div class="col-md-12  mt-2" id="errorra" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 14px;" id="erai"></strong>
                                     </div>
                                  </div>
                               </div>
                               <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                  <div class="form-group">
                                     <label for="pname">Responsible Person</label><span class="required">  *</span>
                                     <select class="js-example-basic-multiple form-control hi_rpname" name="hi_rpname[]" multiple="multiple" id="hi_rpname1" required>
                                        <?php
                                           $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                                           $efq = mysqli_query($con, $eq);
                                           while ($egq = mysqli_fetch_object($efq)) {
                                           ?>
                                        <option value="<?= $egq->id; ?>"><?= $egq->fullname; ?> (<?= $egq->designation; ?>) </option>
                                        <?php } ?>
                                     </select>
                                     <div class="col-md-12  mt-2" id="errorres" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 14px;" id="eres"></strong>
                                     </div>
                                  </div>
                               </div>
                               <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                  <div class="form-group">
                                     <label for="priority">Priority</label><span class="required">  *</span>
                                     <select name="hi_priority"  class="form-control priority"  >
                                        <option value="">Select Priority</option>
                                        <option value="High">High</option>
                                        <option value="Very_high"> Very High</option>
                                        <option value="Medium">Medium</option>
                                        <option value="Less">Less</option>
                                        <option value="Very Less">Very Less</option>
                                     </select>
                                     <div class="col-md-12  mt-2" id="errorpri" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 14px;" id="epri"></strong>
                                     </div>
                                  </div>
                               </div>
                               <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                  <div class="form-group">
                                     <label for="status">Attach Multiple File</label>
                                     <input type="file" name="hi_file[]" value=""   class="form-control hi_file"
                                        accept=".pdf, .xls, .xlsx, .doc, .docx , .jpeg , .jpg, .png" multiple>
                                     <span style="color: #13168e;">( only pdf, exel, doc, jpeg, jpg, png format  upto 20 mb files Supported. )</span>
                                     <div class="col-md-12  mt-2" id="errorfile" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 14px;" id="efile"></strong>
                                     </div>
                                  </div>
                               </div>
                               <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                  <div class="form-group">
                                     <label for="status">Due Date</label><span class="required">  *</span>
                                     <input type="text" name="hi_duedate"   class="form-control datetimepicker1" placeholder="YYYY-MM-DD">
                                     <div class="col-md-12  mt-2" id="errordate" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 14px;" id="edate"></strong>
                                     </div>
                                  </div>
                               </div>
                              <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="status">Source of Hitomi</label>
                                    <input type="text" name="hi_srcofhitomi" value="" id="hi_srcofhitomi" class="form-control" placeholder="Enter From Where You Get the Hitomi..."  required>
                                    <span style="color:#13168e;">(Example :- Telegram->Htomi)</span>
                                    <div class="col-md-12" id="errorsrc" style="display:none;" align="center">
                                       <strong style="color:red;font-size: 14px;" id="esrc"></strong>
                                    </div>
                                 </div>
                              </div>
                               <div class="col-lg-3 col-md-8 col-sm-6 col-xs-12">
                                  <div class="form-group">
                                     <label for="tname">Description</label><span class="required">  *</span>
                                     <textarea name="hi_desc"   class="form-control hi_desc" rows="1"></textarea>
                                     <div class="col-md-12  mt-2" id="errordsc" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 14px;" id="edsc"></strong>
                                     </div>
                                  </div>
                               </div>
                               <div class="col-lg-4 col-md-8 col-sm-6 col-xs-12">
                               </div>

                               <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                  <div class="form-group">
                                     <label for="tname">&nbsp</label>
                                     <button class="btn btn-success btn-xs form-control addhitomi" id="addhitomi" name="addhitomi" onclick="validate('1');" type="button">SUBMIT</button>
                                  </div>
                               </div>
                            </div>
                         </form>
                      </div>
                   </div>

                   <div class="input_fields_wrap">
                   </div>
                     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="billentry-topsec">
                            <div class="float-right py-3">
                               <button class="btn btn-primary btn-xs addmore fw-bolder"> ADD MORE</button>
                            </div>
                        </div>
                     </div>
                     <div class="clearfix"></div>
                     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <input type="hidden" id="formincnum" value = "1">
                     </div>
                   <p style="padding-top:20px;">&nbsp;</p>
                   <?php
                      if (!empty($hsid)) {
                      ?>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                          <h5 class="fw-bolder">Parent Task : <?= $fetchs->hi_key; ?></h5>
                        </div>
                   <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="subform">

                    <div class="form-row">
                        <div class="col-lg-3 col-md-2 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="">Tools</label>
                              <select name="hi_tools" id="subhi_tools" class="form-control hi_tools" >
                                 <?php
                                    $hid = $fetchs->hi_tools;
                                    $eq = "SELECT * FROM `hi_tomi_tools` ";
                                    $efq = mysqli_query($con, $eq);
                                    while ($egq = mysqli_fetch_object($efq)) {
                                    ?>
                                 <option value="<?= $egq->id ;?>" <?php if($egq->id == $hid){echo 'selected'; } ?>><?= $egq->h_name ; ?></option>
                                 <?php
                                    }
                                    ?>
                              </select>
                              <div class="col-md-12 suberrortools"   style="display:none;" align="center">
                                 <strong style="color:red;font-size: 14px;" class="subetools"></strong>
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-2 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="pname">Project Name</label>
                              <select name="hi_pid" id="hi_prjid" class="form-control hi_pid1" >
                                 <?php
                                    $prj = $fetchs->hi_pid;
                                    $pq = "SELECT * FROM `prj_project`";
                                    $pfq = mysqli_query($con, $pq);
                                    while($pgq = mysqli_fetch_object($pfq)){
                                    ?>
                                 <option value="<?=  $pgq->id ; ?>"  <?php if($pgq->id == $prj){echo 'selected'; } ?>><?= $pgq->pname ; ?></option>
                                 <?php } ?>
                              </select>
                              <div class="col-md-12 suberrorprj"   style="display:none;" align="center">
                                 <strong style="color:red;font-size: 14px;" class="subeprj"></strong>
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-2 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="spid">Sub Project Name</label>
                              <select name="hi_spid" id="hi_sprjid" class="form-control hi_spid" required>
                                 <?php
                                    $sprj = $fetchs->hi_spid;
                                    $sql = mysqli_query($con, "SELECT * FROM `prj_subproject`  where pid ='$prj'");
                                    while($getsprj = mysqli_fetch_object($sql)){
                                    ?>
                                 <option value="<?= $getsprj->id ; ?>"  <?php if($getsprj->id == $sprj){echo 'selected'; } ?>><?=  $getsprj->spname ;?></option>
                                 <?php } ?>
                              </select>
                              <div class="col-md-12  mt-2" id="suberrorsprj" style="display:none;" align="center">
                                 <strong style="color:red;font-size: 14px;" id="subesprj"></strong>
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="pname">Raiser</label>
                              <select name="hi_raname" id="subhi_raname" class="form-control hi_raname"  >
                                 <?php
                                    $rid = $fetchs->hi_raname;
                                    $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                                    $efq = mysqli_query($con, $eq);
                                    while($egq = mysqli_fetch_object($efq)){
                                    $empname = $egq->fullname;
                                    ?>
                                 <option value="<?= $egq->id; ?>" <?php if(($egq->id) == $rid){ echo 'selected';} ?>><?=  $egq->fullname ;?>(<?= $egq->designation ;?>)</option>
                                 <?php } ?>
                              </select>
                              <div class="col-md-12" id="suberrorra" style="display:none;" align="center">
                                 <strong style="color:red;font-size: 14px;" id="suberai"></strong>
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="pname">Responsible Person</label>
                              <select class="js-example-basic-multiple form-control hi_rpname" name="hi_rpname[]" id="subhi_rpname" multiple="multiple" required>
                                 <?php
                                    $array = array();
                                    $res = "SELECT * FROM `hi_tomi_resperson_data` WHERE `hir_parentid`=".$hsid." AND hir_status = 0";
                                    $eres = mysqli_query($con, $res);
                                    while($resdata = mysqli_fetch_object($eres)){
                                    $array[] = $resdata->hir_respersonid;
                                    }
                                    $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                                    $efq = mysqli_query($con, $eq);
                                    while ($egq = mysqli_fetch_object($efq)) {
                                    $eid = $egq->id;
                                    ?>
                                 <option value="<?= $egq->id; ?>" <?php if (in_array($eid, $array)) { ?>selected="selected" <?php } ?> ><?= $egq->fullname; ?> (<?= $egq->designation; ?>) </option>
                                 <?php } ?>
                              </select>
                              <div class="col-md-12" id="suberrorres" style="display:none;" align="center">
                                 <strong style="color:red;font-size: 14px;" id="suberes"></strong>
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="priority">Priority</label>
                              <select name="hi_priority" id="subpriority" class="form-control"  required>
                                 <option value="">Select Priority</option>
                                 <option value="High">High</option>
                                 <option value="Very_high"> Very High</option>
                                 <option value="Medium">Medium</option>
                                 <option value="Less">Less</option>
                                 <option value="Very Less">Very Less</option>
                              </select>
                              <div class="col-md-12" id="suberrorpri" style="display:none;" align="center">
                                 <strong style="color:red;font-size: 14px;" id="subepri"></strong>
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="status">Attach Multiple  File</label>
                              <input type="file" name="hi_file[]" value="" id="subhi_file" class="form-control hi_file"  multiple accept="application/pdf,application/vnd.ms-excel,application/msword,image/*,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" multiple>
                              <span style="color: #13168e;">( only pdf, exel, doc, jpeg, jpg, png format  upto 20 mb files Supported. )</span>
                              <div class="col-md-12" id="suberrorfile" style="display:none;" align="center">
                                 <strong style="color:red;font-size: 14px;" id="subefile"></strong>
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="status">Due Date</label>
                              <input type="text" name="hi_duedate" value="" id="subdatetimepicker2" class="form-control datetimepicker2" placeholder="YYYY-MM-DD"  required>
                              <div class="col-md-12" id="suberrordate" style="display:none;" align="center">
                                 <strong style="color:red;font-size: 14px;" id="subedate"></strong>
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="status">Source of Hitomi</label>
                              <input type="text" name="hi_srcofhitomi" value="" id="subhi_srcofhitomi" class="form-control" placeholder="Enter From Where You Get the Hitomi..."  required>
                                    <span style="color:#13168e;">(Example :- Telegram->Htomi)</span>
                              <div class="col-md-12" id="suberrorsrc" style="display:none;" align="center">
                                 <strong style="color:red;font-size: 14px;" id="subesrc"></strong>
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-8 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="tname">Description</label>
                              <textarea name="hi_desc" id="subhi_desc" class="form-control hi_desc" rows="5"  required>
                              <?= $fetchs->hi_desc; ?>
                              </textarea>
                              <div class="col-md-12" id="suberrordsc" style="display:none;" align="center">
                                 <strong style="color:red;font-size: 14px;" id="subedsc"></strong>
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-4 col-md-8 col-sm-6 col-xs-12"></div>
                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                           <div class="form-group">
                              <label for="tname">&nbsp</label>
                              <input  class="btn btn-success btn-xs form-control addhitomi" id="addhitomi" name="subhitomi" value="SUBMIT" onclick="subvalidate();">
                              <input type="hidden" name="hid" value="<?= $hsid; ?>" id="subhid">
                           </div>
                        </div>
                     </div>

                   </form>
                   <?php } ?>
                </div>
           </section>
         </div>
      <!-- /#page-wrapper -->
      <?php require_once('../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
   </body>
</html>