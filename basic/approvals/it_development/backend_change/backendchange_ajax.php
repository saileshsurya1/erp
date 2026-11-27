<?php 
require_once('../../../auth.php'); 
require_once('../../../config.php');?>
<!--------------Script for Date timepicker------------------------------->
<link rel="stylesheet" href="<?php echo SITE_URL; ?>/basic/css/bootstrap-datetimepicker.min.css">
<script src="<?php echo SITE_URL;?>/basic/js/moment-with-locales.min.js"></script>
<script src="<?php echo SITE_URL;?>/basic/js/bootstrap-datetimepicker.min.js"></script>
<!--------------Script for Date timepicker------------------------------->

<?php
if(isset($_POST['clicked_id']) && $_POST['parameter'] == 'not_assign') {
    $comp_id = $_POST['clicked_id'];
    $output = '';
    $output.='<form class="form-row" method="POST" enctype="multipart/form-data" action="">
         <input type="hidden" name="complain_id" id="complain_id" value="' . $comp_id . '">
        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
                <label for="itemcode">Message:</label>
                <textarea name="description" id="description" class="form-control w-100" rows="2"></textarea>
                <h5 class="descdiv" id="descstr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
            </div>
        </div>
        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
                <label for="attachment">Attachment</label>
                <input type="file" class="form-control" name="attach[]" id="attach" multiple>
                <span style="color: #13168e;">(only pdf, excel, doc, jpeg, jpg, png, gif, jfif format Supported.)</span>
                <h5 class="attachmentdiv" id="attachmentstr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
            </div>
        </div>
        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
                <label for="reqty">Action</label>
                <select name="type" class="form-control select2" id="type" onchange="change_action1(this.value);">
                    <option value="">Select</option>
                    <option value="1">No Issue</option>
                    <option value="2">User Issue</option>
                    <option value="3">Issue</option>
                    <option value="4">Requirement</option>
                    <option value="5">Modification</option>
                    <option value="6">Improvement</option>
                </select>
                <h5 class="typediv" id="typestr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12" id="consumptionfrom">
            <div class="form-group date">
                <label for="module">Consumption Start</label>
                <div class="form-group">
                    <input type="text" name="cfdate" class="form-control datepicker" id="cfdate" value="" placeholder="From Date">
                </div>
                <h5 class="cfdatepdiv" id="cfdatestr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
            </div>
        </div>
        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12" id="consumptionto">
            <div class="form-group date">
                <label for="module">Consumption End</label>
                <div class="form-group">
                    <input type="text" name="ctdate" class="form-control datepicker" id="ctdate" value="" placeholder="To Date">
                    <h5 class="ctdatediv" id="ctdatestr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12" id="total_consump_durn">
            <div class="form-group">
                <label for="module">Total Consume time</label>
                <div class="form-group">
                    <input type="text" name="consump_duration" class="form-control" id="consump_duration" value="" placeholder="Total" readonly>
                    <h5 class="tctdatepdiv" id="tctdatestr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12" id="respperson">
            <div class="form-group">
                <label for="module">Responsible person</label>
                <select class="form-control select2" name="resp" id="resp">
                    <option value="">--Select--</option>';
                    
                    $pq = "SELECT id, fullname FROM `mstr_emp` GROUP BY fullname ORDER BY `id` DESC"; 
                    $pfq = mysqli_query($con, $pq);
                    while ($pgq = mysqli_fetch_object($pfq)) { 
                       $output .= '<option value="' . $pgq->id . '">' . $pgq->fullname . '</option>';
                    } 
                    
                    $output .= '
                </select>
                <h5 class="respdiv" id="respstr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
            </div>
        </div>
        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12" id="respdevloper">
            <div class="form-group">
                <label for="module">Developer</label>
                <select class="form-control select2" name="respdev" id="respdev">
                    <option value="">--Select--</option>';
                    
                    $pq = "SELECT b.id, b.fullname, b.status FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) LEFT JOIN hr_department c ON c.id=a.department_id WHERE (a.department_id=1 OR b.id IN (84, 404, 1, 895)) AND b.status='1' ORDER BY b.fullname ASC"; 
                    $pfq = mysqli_query($con, $pq);
                    while ($pgq = mysqli_fetch_object($pfq)) { 
                     $output .= '<option value="' . $pgq->id . '">' . $pgq->fullname . '</option>';
                    }
                   $output .= ' 
                </select>
                <h5 class="respdevdiv" id="respdevstr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
            </div>
        </div>
        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12" id="leadblock">
          <div class="form-group">
              <label for="module">Lead</label>
              <select class="form-control select2" name="leadname" id="leadname">
                  <option value="">--Select--</option>';
                  $pq = "SELECT b.id, b.fullname, b.status FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) LEFT JOIN hr_department c ON c.id=a.department_id WHERE (a.department_id=1 OR b.id IN (1, 895)) AND b.status='1' ORDER BY b.fullname ASC"; 
                  $pfq = mysqli_query($con, $pq);
                  while ($pgq = mysqli_fetch_object($pfq)) { 
                      $output .= '<option value="' . $pgq->id . '">' . $pgq->fullname . '</option>';
                  } 
              $output .= '
              </select>
              <h5 class="leadnamediv" id="leadnamestr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
          </div>
      </div>
       <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12" id="scheduledeveloper">
    <div class="form-group">
        <label for="module">Developer</label>
        <select class="form-control select2" name="developerschedule" id="developerschedule">
            <option value="">--Select--</option>';
             $pq = "SELECT b.id, b.fullname FROM mstr_emp b 
                    LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) 
                    LEFT JOIN hr_department c ON c.id=a.department_id 
                    WHERE (a.department_id=1 OR b.id IN (84, 404, 1, 895)) AND b.status='1' 
                    ORDER BY b.fullname ASC"; 
             $pfq = mysqli_query($con, $pq);
             while ($pgq = mysqli_fetch_object($pfq)) { 
                 $output .= '<option value="' . $pgq->id . '">' . htmlspecialchars($pgq->fullname, ENT_QUOTES, 'UTF-8') . '</option>';
             }

             $output .= '
                 </select>
                 <h5 class="developerschedulediv" id="developerschedulestr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
             </div>
         </div>
          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12" id="schedulelead">
    <div class="form-group">
        <label for="module">Lead</label>
        <select class="form-control select2" name="leadschedule" id="leadschedule">
            <option value="">--Select--</option>';
                $pq = "SELECT b.id, b.fullname FROM mstr_emp b 
                       LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) 
                       LEFT JOIN hr_department c ON c.id=a.department_id 
                       WHERE (a.department_id=1 OR b.id IN (1, 895)) AND b.status='1' 
                       ORDER BY b.fullname ASC"; 
                $pfq = mysqli_query($con, $pq);
                while ($pgq = mysqli_fetch_object($pfq)) { 
                    $output .= '<option value="' . htmlspecialchars($pgq->id, ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($pgq->fullname, ENT_QUOTES, 'UTF-8') . '</option>';
                }

                $output .= '
                 </select>
                 <h5 class="leadschedulediv" id="leadschedulestr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
             </div>
         </div>
         <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12" id = "schedulefrom">
            <div class="form-group date">
               <label for="module">Assignment Start </label>
               <div class="form-group">
                  <input type="text" name="fdate" class="form-control" id="fdate" value="" placeholder="From Date" >    
               </div>
               <h5 class="fdatepdiv " id="fdatestr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
            </div>
         </div>
         <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12" id = "scheduleto">
            <div class="form-group date">
               <label for="module">Assignment End</label>
               <div class="form-group">
                  <input type="text" name="tdate" class="form-control" id="tdate" value="" placeholder="To Date" >
                  <h5 class="tdatediv " id="tdatestr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
               </div>
            </div>
         </div>
         
         <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12" id = "total_durn">
            <div class="form-group">
               <label for="module">Total Duration</label>
               <div class="form-group" >
                  <input type="text" name="duration" class="form-control" id="duration" value="" placeholder="Total" readonly>
                  <h5 class="tdatediv " id="tdatestr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
               </div>
            </div>
         </div>
         <div class="col-lg-12">
            <input type="button" value="submit" name="not_assgncomplainsubmit" id="not_assgncomplainsubmit" class="btn btn-success mr-2" class="btn btn-success mr-2" style="float: right;margin-top: 10px;">
         </div>
     </form>';
echo $output; ?>
<!-- For not assign backend part--->
<script>
    function reply_click(clicked_id) {
        $("#complain_id").val(clicked_id);
    }

    $(document).ready(function() {
        $("#not_assgncomplainsubmit").click(function() {
            var description = $("#description").val();
            var type = $("#type").val();
            var resp = $("#resp").val();
            var respdev = $("#respdev").val();
            var leadname = $("#leadname").val();
            var from_date = $("#fdate").val();
            var to_date = $("#tdate").val();
            var consump_start = $("#cfdate").val();
            var consump_end = $("#ctdate").val();
            var leadschedule = $("#leadschedule").val();
            var developerschedule = $("#developerschedule").val();
           
            // Validation checks
            if (description == "") {
                $('#description').css("border", "1px solid #ec1313");
                $('#description').focus();
                $("#descstr").text("! Enter your message here...");
                $(".descdiv").show().delay(1000).fadeOut();
                return false;
            }
            if (type == '') {
                $('#description').css("border", "1px solid #D3D3D3");
                $("#type").css("border", "2px solid #ec1313");
                $("#type").focus();
                $('#typestr').text(" Select Any Action !");
                $('.typediv').show().delay(1000).fadeOut();
                return false;
            }
            if(type == 1){
                if (consump_start == '') {
                    $("#cfdate").css("border", "2px solid #ec1313");
                    $("#cfdate").focus();
                    $('.cfdatediv').show().delay(1000).fadeOut();
                    return false;
                }
                if (consump_end == '') {
                    $("#ctdate").css("border", "2px solid #ec1313");
                    $("#ctdate").focus();
                    $('.ctdatediv').show().delay(1000).fadeOut();
                    return false;
                }
            }else if(type == 2){
                if (consump_start == '') {
                    $("#cfdate").css("border", "2px solid #ec1313");
                    $("#cfdate").focus();
                    $('.cfdatediv').show().delay(1000).fadeOut();
                    return false;
                }
                if (consump_end == '') {
                    $("#ctdate").css("border", "2px solid #ec1313");
                    $("#ctdate").focus();
                    $('.ctdatediv').show().delay(1000).fadeOut();
                    return false;
                }
                
                if (resp == '') {
                    $("#resp").css("border", "2px solid #ec1313");
                    $("#resp").focus();
                    $('#respstr').text(" Select Any  !");
                    $('.respdiv').show().delay(1000).fadeOut();
                    return false;
                }
            }else if(type == 3){
                if (from_date == '') {
                    $("#fdate").css("border", "2px solid #ec1313");
                    $("#fdate").focus();
                    $('.fdatediv').show().delay(1000).fadeOut();
                    return false;
                }
                if (to_date == '') {
                    $('#fdate').css("border", "1px solid #D3D3D3");
                    $("#tdate").css("border", "2px solid #ec1313");
                    $("#tdate").focus();
                    $('.tdatediv').show().delay(1000).fadeOut();
                    return false;
                }
                if (respdev == '') {
                    $("#respdev").css("border", "2px solid #ec1313");
                    $("#respdev").focus();
                    $('#respdevstr').text(" Select Any  !");
                    $('.respdevdiv').show().delay(1000).fadeOut();
                    return false;
                }
                if (leadname == '') {
                    $("#leadname").css("border", "2px solid #ec1313");
                    $("#leadname").focus();
                    $('#leadnamestr').text(" Select Any  !");
                    $('.leadnamediv').show().delay(1000).fadeOut();
                    return false;
                }
            }else if(type == 4 || type == 5 ||type == 6){
                if (from_date == '') {
                    $("#fdate").css("border", "2px solid #ec1313");
                    $("#fdate").focus();
                    $('.fdatediv').show().delay(1000).fadeOut();
                    return false;
                }
                if (to_date == '') {
                    $('#fdate').css("border", "1px solid #D3D3D3");
                    $("#tdate").css("border", "2px solid #ec1313");
                    $("#tdate").focus();
                    $('.tdatediv').show().delay(1000).fadeOut();
                    return false;
                }
                if (developerschedule == '') {
                    $('#tdate').css("border", "1px solid #D3D3D3");
                    $("#developerschedule").css("border", "2px solid #ec1313");
                    $("#developerschedule").focus();
                    $('#developerschedulestr').text(" Select Any  !");
                    $('.developerschedulediv').show().delay(1000).fadeOut();
                    return false;
                }
                if (leadschedule == '') {
                    $("#leadschedule").css("border", "2px solid #ec1313");
                    $("#leadschedule").focus();
                    $('#leadschedulestr').text(" Select Any  !");
                    $('.leadschedulediv').show().delay(1000).fadeOut();
                    return false;
                }
            }

            // If validation passes, proceed with AJAX request
            var clicked_id = $("#complain_id").val();
            var msg = $("#description").val();
            var attach = $("#attach").val();
            var fdate = $("#fdate").val();
            var tdate = $("#tdate").val();
            var cfdate = $("#cfdate").val();
            var ctdate = $("#ctdate").val();
            var total_durn = $("#duration").val();
            var total_consume = $("#consump_duration").val();
            var action = 'complain';
            var type = $("#type").val();


            var formData = new FormData();
            formData.append('id', clicked_id);
            formData.append('action', action);
            formData.append('msg', msg);
            formData.append('fdate', fdate);
            formData.append('tdate', tdate);
            formData.append('cfdate', cfdate);
            formData.append('ctdate', ctdate);
            formData.append('total_durn', total_durn);
            formData.append('total_consume', total_consume);
            formData.append('type', type);
            formData.append('resp', resp);
            formData.append('respdev', respdev);
            formData.append('leadname', leadname);
            formData.append('developerschedule', developerschedule);
            formData.append('leadschedule', leadschedule);

            // Append files if any
            var files = $('#attach')[0].files;
            for (var i = 0; i < files.length; i++) {
                formData.append('attach[]', files[i]);
            }

            $.ajax({
                url: "../../basic/it_development/bcrc_request/bcrc_request_function.php",
                data: formData,
                type: 'POST',
                processData: false, // important
                contentType: false, // important
                success: function(data) {
                    //console.log(data);
                     document.location.href = '../../basic/approvals/pendingapprovals.php';
                },
            });
        });
    });
</script>
<script>
    function change_action1(val) {
        var action = val;

        if (action == 1) {
            
            $('#consumptionfrom').css('display', 'block');
            $('#consumptionto').css('display', 'block');
            $('#total_consump_durn').css('display', 'block');
            $('#respperson').css('display', 'none');
            $('#respdevloper').css('display', 'none');
            $('#leadblock').css('display', 'none');
            $('#schedulefrom').css('display', 'none');
            $('#scheduleto').css('display', 'none');
            $('#scheduledeveloper').css('display', 'none');
            $('#schedulelead').css('display', 'none');
            $('#total_durn').css('display', 'none');
        }else if (action == 2) {
            $('#respperson').css('display', 'block');
            $('#consumptionfrom').css('display', 'block');
            $('#consumptionto').css('display', 'block');
            $('#total_consump_durn').css('display', 'block');
            $('#respdevloper').css('display', 'none');
            $('#leadblock').css('display', 'none');
            $('#schedulefrom').css('display', 'none');
            $('#scheduleto').css('display', 'none');
            $('#scheduledeveloper').css('display', 'none');
            $('#schedulelead').css('display', 'none');
            $('#total_durn').css('display', 'none');
        } else if (action == 3) {
            $('#schedulefrom').css('display', 'block');
            $('#scheduleto').css('display', 'block');
            $('#respdevloper').css('display', 'block');
            $('#leadblock').css('display', 'block');
            $('#total_durn').css('display', 'block');
            $('#respperson').css('display', 'none');
            $('#scheduledeveloper').css('display', 'none');
            $('#schedulelead').css('display', 'none');
            $('#consumptionfrom').css('display', 'none');
            $('#consumptionto').css('display', 'none');
            $('#total_consump_durn').css('display', 'none');
        } else if (action == 4 || action == 5 ||action == 6) {
            $('#schedulefrom').css('display', 'block');
            $('#scheduleto').css('display', 'block');
            $('#scheduledeveloper').css('display', 'block');
            $('#schedulelead').css('display', 'block');
            $('#total_durn').css('display', 'block');
            $('#respperson').css('display', 'none');
            $('#respdevloper').css('display', 'none');
            $('#leadblock').css('display', 'none');
            $('#consumptionfrom').css('display', 'none');
            $('#consumptionto').css('display', 'none');
            $('#total_consump_durn').css('display', 'none');
        } else {
            $('#respperson').css('display', 'none');
            $('#respdevloper').css('display', 'none');
            $('#leadblock').css('display', 'none');
            $('#schedulefrom').css('display', 'none');
            $('#scheduleto').css('display', 'none');
            $('#scheduledeveloper').css('display', 'none');
            $('#schedulelead').css('display', 'none');
            $('#total_durn').css('display', 'none');
            $('#consumptionfrom').css('display', 'none');
            $('#consumptionto').css('display', 'none');
            $('#total_consump_durn').css('display', 'none');
        }
    }
</script>   
<style>
    #respperson {
        display: none;
    }

    #respdevloper {
        display: none;
    }
    #leadblock {
        display: none;
    }

    #schedulefrom {
        display: none;
    }

    #scheduleto {
        display: none;
    }
    #scheduledeveloper {
        display: none;
    }
    #schedulelead {
        display: none;
    }
    #total_durn{
        display: none;
    }
    #consumptionfrom{
        display: none;
    }
    #consumptionto{
        display: none;
    }
    #total_consump_durn{
        display: none;
    }

    input:invalid {
        border: 28px solid red;
        background-color: #ffe6e6;
    }

    .panel-default {
        box-shadow: 0px 0px 1.5px 0px black;
    }
</style>
<!-- For not assign backend part--->
<?php
 //exit;
}

if(isset($_POST['clicked_id']) && $_POST['parameter'] == 'my_backend') {
    $comp_id = $_POST['clicked_id'];
    $output = '';
    $output.='<form class="form-row" method="POST" enctype="multipart/form-data" action="">
         <input type="hidden" name="complain_id" id="complain_id" value="' . $comp_id . '">
        <div class="col-lg-6 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
                <label for="itemcode">Message:</label>
                <textarea name="description" id="description" class="form-control w-100" rows="2"></textarea>
                <h5 class="descdiv" id="descstr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
            </div>
        </div>
        <div class="col-lg-6 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
                <label for="attachment">Attachment</label>
                <input type="file" class="form-control" name="attach[]" id="attach" multiple>
                <span style="color: #13168e;">(only pdf, excel, doc, jpeg, jpg, png, gif, jfif format Supported.)</span>
                <h5 class="attachmentdiv" id="attachmentstr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
            </div>
        </div>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
               <label for="reqty">Status</label>
               <select name="type" class="form-control select2" id="type" onchange="change_action2(this.value);">
                  <option value="">Select</option>
                  <option value="7">Solved</option>
                  <option value="8">Reassign</option>
               </select>
               <h5 class="typediv " id="typestr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
            </div>
         </div>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" id="rechecked">
          <div class="form-group">
             <label for="reqty">Developer Review</label>
             <input type="hidden" name="rechk" id="rechk" value="">
             <select name="dev_revw" class="form-control select2" id="dev_revw">
                <option value="">Select</option>
                <option value="1">No Issue</option>
                <option value="2">User Issue</option>
                <option value="3">Issue</option>
                <option value="4">Requirement</option>
                <option value="5">Modification</option>
                <option value="6">Improvement</option>
             </select>
             <h5 class="dev_revwdiv " id="dev_revwstr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
          </div>
       </div>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" id="consumptionfrom">
            <div class="form-group date">
                <label for="module">Consumption Start</label>
                <div class="form-group">
                    <input type="text" name="cfdate" class="form-control datepicker" id="cfdate" value="" placeholder="From Date">
                </div>
                <h5 class="cfdatepdiv" id="cfdatestr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
            </div>
        </div>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" id="consumptionto">
            <div class="form-group date">
                <label for="module">Consumption End</label>
                <div class="form-group">
                    <input type="text" name="ctdate" class="form-control datepicker" id="ctdate" value="" placeholder="To Date">
                    <h5 class="ctdatediv" id="ctdatestr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" id="total_consump_durn">
            <div class="form-group">
                <label for="module">Total Consume time</label>
                <div class="form-group">
                    <input type="text" name="consump_duration" class="form-control" id="consump_duration" value="" placeholder="Total" readonly>
                    <h5 class="tctdatepdiv" id="tctdatestr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" id="respdevloper">
            <div class="form-group">
               <label for="module">Developer</label>
               <select class="form-control select2" name="respdev" id="respdev">
                  <option value="">--Select--</option>';
                    
                    $pq = "SELECT b.id,b.fullname FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) LEFT JOIN hr_department c ON c.id=a.department_id WHERE (a.department_id=1 OR b.id IN (84, 404, 1, 895)) AND b.status='1' ORDER BY b.fullname ASC"; 
                    $pfq = mysqli_query($con, $pq);
                    while ($pgq = mysqli_fetch_object($pfq)) { 
                       $output .= '<option value="' . $pgq->id . '">' . $pgq->fullname . '</option>';
                    } 
                    
                    $output .= '
                </select>
                <h5 class="respdevdiv " id="respdevstr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
            </div>
        </div>
         <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" id="leadblock">
            <div class="form-group">
               <label for="module">Lead</label>
               <select class="form-control select2" name="leadname" id="leadname">
                  <option value="">--Select--</option>';
                    
                    $pq = "SELECT b.id,b.fullname FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) LEFT JOIN hr_department c ON c.id=a.department_id WHERE (a.department_id=1 OR b.id IN (1, 895)) AND b.status='1' ORDER BY b.fullname ASC"; 
                    $pfq = mysqli_query($con, $pq);
                    while ($pgq = mysqli_fetch_object($pfq)) { 
                     $output .= '<option value="' . $pgq->id . '">' . $pgq->fullname . '</option>';
                    }
                   $output .= ' 
                </select>
                <h5 class="leadnamediv " id="leadnamestr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
            </div>
        </div>
         <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" id = "schedulefrom">
            <div class="form-group date">
               <label for="module">Assignment Start </label>
               <div class="form-group">
                  <input type="text" name="fdate" class="form-control" id="fdate" value="" placeholder="From Date" >    
               </div>
               <h5 class="fdatepdiv " id="fdatestr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
            </div>
         </div>
         <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" id = "scheduleto">
            <div class="form-group date">
               <label for="module">Assignment End</label>
               <div class="form-group">
                  <input type="text" name="tdate" class="form-control" id="tdate" value="" placeholder="To Date" >
                  <h5 class="tdatediv " id="tdatestr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
               </div>
            </div>
         </div>
         
         <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" id = "total_durn">
            <div class="form-group">
               <label for="module">Total Duration</label>
               <div class="form-group" >
                  <input type="text" name="duration" class="form-control" id="duration" value="" placeholder="Total" readonly>
                  <h5 class="tdatediv " id="tdatestr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
               </div>
            </div>
         </div>
         <div class="col-lg-12">
            <input type="button" value="submit" name="mycomplainsubmit" id="mycomplainsubmit" class="btn btn-success mr-2" class="btn btn-success mr-2" style="float: right;margin-top: 10px;">
         </div>
     </form>';
echo $output; ?>

<!-- For my backend part--->
<script>
    // function reply_click(clicked_id) {
    //     $("#complain_id").val(clicked_id);
    // }
    function reply_click(button) {
    var clicked_id = button.id;
    var rechkValue = button.getAttribute('rechk');
    if (rechkValue === '13') {
        $("#rechecked").hide();
    }
     $("#complain_id").val(clicked_id);
    }

    $(document).ready(function() {
        $("#mycomplainsubmit").click(function() {
            var description = $("#description").val();
            var type = $("#type").val();
            var respdev = $("#respdev").val();
            var leadname = $("#leadname").val();
            var from_date = $("#fdate").val();
            var to_date = $("#tdate").val();
            var consump_start = $("#cfdate").val();
            var consump_end = $("#ctdate").val();
            var dev_revw = $("#dev_revw").val();

            // Validation checks
            if (description == "") {
                $('#description').css("border", "1px solid #ec1313");
                $('#description').focus();
                $("#descstr").text("! Enter your message here...");
                $(".descdiv").show().delay(1000).fadeOut();
                return false;
            }
            if (type == '') {
                $('#description').css("border", "1px solid #D3D3D3");
                $("#type").css("border", "2px solid #ec1313");
                $("#type").focus();
                $('#typestr').text(" Select Any Action !");
                $('.typediv').show().delay(1000).fadeOut();
                return false;
            }
            
            if(type == 7){
                if (consump_start == '') {
                    $("#cfdate").css("border", "2px solid #ec1313");
                    $("#cfdate").focus();
                    $('.cfdatediv').show().delay(1000).fadeOut();
                    return false;
                }
                if (consump_end == '') {
                    $("#ctdate").css("border", "2px solid #ec1313");
                    $("#ctdate").focus();
                    $('.ctdatediv').show().delay(1000).fadeOut();
                    return false;
                }
            }
            else if(type == 8){

            if (respdev == '') {
                $("#respdev").css("border", "2px solid #ec1313");
                $("#respdev").focus();
                $('#respdevstr').text(" Select Any  !");
                $('.respdevdiv').show().delay(1000).fadeOut();
                return false;
            }
            if (leadname == '') {
                $("#leadname").css("border", "2px solid #ec1313");
                $("#leadname").focus();
                $('#leadnamestr').text(" Select Any  !");
                $('.leadnamediv').show().delay(1000).fadeOut();
                return false;
            }
            if (from_date == '') {
                $("#fdate").css("border", "2px solid #ec1313");
                $("#fdate").focus();
                $('.fdatediv').show().delay(1000).fadeOut();
                return false;
            }
            if (to_date == '') {
                $('#fdate').css("border", "1px solid #D3D3D3");
                $("#tdate").css("border", "2px solid #ec1313");
                $("#tdate").focus();
                $('.tdatediv').show().delay(1000).fadeOut();
                return false;
            }
        }
        // If validation passes, proceed with AJAX request
            var clicked_id = $("#complain_id").val();
            var msg = $("#description").val();
            var attach = $("#attach").val();
            var fdate = $("#fdate").val();
            var tdate = $("#tdate").val();
            var cfdate = $("#cfdate").val();
            var ctdate = $("#ctdate").val();
            var total_durn = $("#duration").val();
            var total_consume = $("#consump_duration").val();
            var action = 'complain';
            var type = $("#type").val();
            var dev_revw = $("#dev_revw").val();


            var formData = new FormData();
            formData.append('id', clicked_id);
            formData.append('action', action);
            formData.append('msg', msg);
            formData.append('fdate', fdate);
            formData.append('tdate', tdate);
            formData.append('cfdate', cfdate);
            formData.append('ctdate', ctdate);
            formData.append('total_durn', total_durn);
            formData.append('total_consume', total_consume);
            formData.append('type', type);
            formData.append('respdev', respdev);
            formData.append('leadname', leadname);
            formData.append('dev_revw', dev_revw);

            // Append files if any
            var files = $('#attach')[0].files;
            for (var i = 0; i < files.length; i++) {
                formData.append('attach[]', files[i]);
            }

            $.ajax({
                url: "../../basic/it_development/bcrc_request/bcrc_request_function.php",
                data: formData,
                type: 'POST',
                processData: false, // important
                contentType: false, // important
                success: function(data) {
                    //console.log(data);
                     document.location.href = '../../basic/approvals/pendingapprovals.php';
                },
            });
        });
    });
</script>
<script>
    function change_action2(val) {
        var status = val;
        if (status == 7) {
            $('#respdevloper').css('display', 'none');
            $('#leadblock').css('display', 'none');
            $('#schedulefrom').css('display', 'none');
            $('#scheduleto').css('display', 'none');
            $('#total_durn').css('display', 'none');
            $('#consumptionfrom').css('display', 'block');
            $('#consumptionto').css('display', 'block');
            $('#total_consump_durn').css('display', 'block');
        }
        else if (status == 8) {
            $('#respdevloper').css('display', 'block');
            $('#leadblock').css('display', 'block');
            $('#schedulefrom').css('display', 'block');
            $('#scheduleto').css('display', 'block');
            $('#total_durn').css('display', 'block');
            $('#consumptionfrom').css('display', 'none');
            $('#consumptionto').css('display', 'none');
            $('#total_consump_durn').css('display', 'none');
        } else {
            $('#respdevloper').css('display', 'none');
            $('#leadblock').css('display', 'none');
            $('#schedulefrom').css('display', 'none');
            $('#scheduleto').css('display', 'none');
            $('#total_durn').css('display', 'none');
            $('#consumptionfrom').css('display', 'none');
            $('#consumptionto').css('display', 'none');
            $('#total_consump_durn').css('display', 'none');
        }
    }
</script>   
<style>
    #respdevloper {
        display: none;
    }
    #leadblock {
        display: none;
    }
    #schedulefrom {
        display: none;
    }
    #scheduleto {
        display: none;
    }
    #total_durn {
        display: none;
    }
    #consumptionfrom {
        display: none;
    }
    #consumptionto {
        display: none;
    }
    #total_consump_durn {
        display: none;
    }
</style>
<!-- For my backend part--->
<?php
}
//For Edit action
if(isset($_POST['edit_id']) && $_POST['parameter'] == 'my_edited_date') {
    $edit_id = $_POST['edit_id'];
    $start_dt = $_POST['startDate'];
    $end_dt = $_POST['endDate'];
    $output = '';
    $output ='<form class="form-row" method="POST" enctype="multipart/form-data" action="">
               <input type="hidden" name="edit_id" id="edit_id" value="' . $edit_id . '">
               <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group date">
                     <label for="module">Edit Assignment Start </label>
                     <div class="form-group">
                        <input type="text" name="start_date" class="form-control" id="start_date" value="' . $start_dt . '" placeholder="From Date" >   
                     </div>
                     <h5 class="cfdatepdiv " id="cfdatestr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
                  </div>
               </div>
               <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group date">
                     <label for="module">Edit Assignment End</label>
                     <div class="form-group">
                        <input type="text" name="end_date" class="form-control" id="end_date" value="' . $end_dt . '" placeholder="To Date" >
                        <h5 class="ctdatediv " id="ctdatestr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
                     </div>
                  </div>
               </div>
               <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12" >
                  <div class="form-group">
                     <div class="form-group" >
                        <input type="hidden" name="edited_duration" class="form-control" id="edited_duration" value=" " placeholder="Total" readonly>
                     </div>
                  </div>
               </div>
               <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                  <input type="button" value="submit" name="editsubmit" id="editsubmit" class="btn btn-success mt-2" class="btn btn-success mr-2" style="float: right;margin-top: 10px;">
               </div>
            </form>';
echo $output; ?>
<script>
    function edit_date(button) {
    var id = button.id;
    var date1 = button.getAttribute('st_dt');
    var startDate  = date1.split("/").join(" ");
    var date2 = button.getAttribute('en_dt');
    var endDate  = date2.split("/").join(" ");

    $("#edit_id").val(id);
    $("#start_date").val(startDate);
    $("#end_date").val(endDate);
    }
    $(document).ready(function() {
    $("#editsubmit").click(function() {
        var edit_id = $("#edit_id").val();
        var startDate = $("#start_date").val();
        var endDate = $("#end_date").val();
        var total_editeddurn = $("#edited_duration").val();

        
        var formData = new FormData();
        formData.append('edit_id', edit_id);
        formData.append('startDate', startDate);
        formData.append('endDate', endDate);
        formData.append('total_editeddurn', total_editeddurn);

        $.ajax({
            url: "../../basic/it_development/bcrc_request/bcrc_request_function.php",
            data: formData,
            type: 'POST',
            processData: false, // important
            contentType: false, // important
            success: function(data) {
                alert('Assign Date Edited Successfully.');
                document.location.href = '../../basic/approvals/pendingapprovals.php';
            },
        });
    });
});
</script>
<?php
}
if(isset($_POST['clicked_id']) && $_POST['parameter'] == 'pending_coor_verification') {
    $comp_id = $_POST['clicked_id'];
    $output = '';
    $output.='<form class="form-row" method="POST" enctype="multipart/form-data" action="">
         <input type="hidden" name="complain_id" id="complain_id" value="' . $comp_id . '">
        <div class="col-lg-6 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
                <label for="itemcode">Message:</label>
                <textarea name="description" id="description" class="form-control w-100" rows="2"></textarea>
                <h5 class="descdiv" id="descstr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
            </div>
        </div>
        <div class="col-lg-6 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
                <label for="attachment">Attachment</label>
                <input type="file" class="form-control" name="attach[]" id="attach" multiple>
                <span style="color: #13168e;">(only pdf, excel, doc, jpeg, jpg, png, gif, jfif format Supported.)</span>
                <h5 class="attachmentdiv" id="attachmentstr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
            </div>
        </div>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
               <label for="reqty">Status</label>
               <select name="type" class="form-control select2" id="type" onchange="change_action(this.value);">
                  <option value="">Select</option>
                  <option value="9">Approve</option>
                  <option value="10">Reassign</option>
                  <option value="11">Recheck</option>
               </select>
               <h5 class="typediv " id="typestr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
            </div>
         </div>
         <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
              <div class="form-group">
                 <label for="reqty">Coordinator Review</label>
                 <select name="dev_revw" class="form-control select2" id="dev_revw">
                    <option value="">Select</option>
                    <option value="1">No Issue</option>
                    <option value="2">User Issue</option>
                    <option value="3">Issue</option>
                    <option value="4">Requirement</option>
                    <option value="5">Modification</option>
                    <option value="6">Improvement</option>
                 </select>
                 <h5 class="dev_revwdiv " id="dev_revwstr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
              </div>
           </div>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" id="respdevloper">
            <div class="form-group">
               <label for="module">Developer</label>
               <select class="form-control select2" name="respdev" id="respdev">
                  <option value="">--Select--</option>';
                    
                    $pq = "SELECT b.id,b.fullname FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) LEFT JOIN hr_department c ON c.id=a.department_id WHERE (a.department_id=1 OR b.id IN (84, 404, 1, 895)) AND b.status='1' ORDER BY b.fullname ASC"; 
                    $pfq = mysqli_query($con, $pq);
                    while ($pgq = mysqli_fetch_object($pfq)) { 
                       $output .= '<option value="' . $pgq->id . '">' . $pgq->fullname . '</option>';
                    } 
                    
                    $output .= '
                </select>
                <h5 class="respdevdiv " id="respdevstr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
            </div>
        </div>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" id="leadblock">
            <div class="form-group">
               <label for="module">Lead</label>
               <select class="form-control select2" name="leadname" id="leadname">
                  <option value="">--Select--</option>';
                    
                    $pq = "SELECT b.id,b.fullname FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) LEFT JOIN hr_department c ON c.id=a.department_id WHERE (a.department_id=1 OR b.id IN (1, 895)) AND b.status='1' ORDER BY b.fullname ASC"; 
                    $pfq = mysqli_query($con, $pq);
                    while ($pgq = mysqli_fetch_object($pfq)) { 
                     $output .= '<option value="' . $pgq->id . '">' . $pgq->fullname . '</option>';
                    }
                   $output .= ' 
                </select>
                <h5 class="leadnamediv " id="leadnamestr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
            </div>
        </div>
         <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" id = "schedulefrom">
              <div class="form-group date">
                 <label for="module">Assignment Start </label>
                 <div class="form-group">
                    <input type="text" name="fdate" class="form-control datepicker" id="fdate" value="" placeholder="From Date" >    
                 </div>
                 <h5 class="fdatepdiv " id="fdatestr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
              </div>
           </div>
           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" id = "scheduleto">
              <div class="form-group date">
                 <label for="module">Assignment End</label>
                 <div class="form-group">
                    <input type="text" name="tdate" class="form-control datepicker" id="tdate" value="" placeholder="To Date" >
                    <h5 class="tdatediv " id="tdatestr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
                 </div>
              </div>
           </div>
           <div class="col-lg-6 col-md-4 col-sm-6 col-xs-12" ></div>
           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" id = "total_durn">
              <div class="form-group">
                 <label for="module">Total Duration</label>
                 <div class="form-group" >
                    <input type="text" name="duration" class="form-control" id="duration" value="" placeholder="Total" readonly>
                    <h5 class="tdatediv " id="tdatestr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
                 </div>
              </div>
           </div>
         <div class="col-lg-12">
            <input type="button" value="submit" name="complainsubmit" id="complainsubmit" class="btn btn-success mr-2" class="btn btn-success mr-2" style="float: right;margin-top: 10px;">
         </div>
     </form>';
echo $output; ?>
<!-- For Pending verification part--->
<script>
    function reply_click(clicked_id) {
        $("#complain_id").val(clicked_id);
    }

    $(document).ready(function() {
        $("#complainsubmit").click(function() {

            // Gather form values
            var description = $("#description").val();
            var type = $("#type").val();
            var respdev = $("#respdev").val();
            var leadname = $("#leadname").val();
            var from_date = $("#fdate").val();
            var to_date = $("#tdate").val();
            // Validation checks
            if (description == "") {
                $('#description').css("border", "1px solid #ec1313");
                $('#description').focus();
                $("#descstr").text("! Enter your message here...");
                $(".descdiv").show().delay(1000).fadeOut();
                return false;
            }
            if (type == '') {
                $('#description').css("border", "1px solid #D3D3D3");
                $("#type").css("border", "2px solid #ec1313");
                $("#type").focus();
                $('#typestr').text(" Select Any Action !");
                $('.typediv').show().delay(1000).fadeOut();
                return false;
            }
            if(type == 10){
            if (respdev == '') {
                $("#respdev").css("border", "2px solid #ec1313");
                $("#respdev").focus();
                $('#respdevstr').text(" Select Any  !");
                $('.respdevdiv').show().delay(1000).fadeOut();
                return false;
            }
            if (leadname == '') {
                $("#leadname").css("border", "2px solid #ec1313");
                $("#leadname").focus();
                $('#leadnamestr').text(" Select Any  !");
                $('.leadnamediv').show().delay(1000).fadeOut();
                return false;
            }
            if (from_date == '') {
                    $("#fdate").css("border", "2px solid #ec1313");
                    $("#fdate").focus();
                    $('.fdatediv').show().delay(1000).fadeOut();
                    return false;
                }
                if (to_date == '') {
                    $('#fdate').css("border", "1px solid #D3D3D3");
                    $("#tdate").css("border", "2px solid #ec1313");
                    $("#tdate").focus();
                    $('.tdatediv').show().delay(1000).fadeOut();
                    return false;
                }
        }

             // If validation passes, proceed with AJAX request
            var clicked_id = $("#complain_id").val();
            var msg = $("#description").val();
            var dev_revw = $("#dev_revw").val();
            var attach = $("#attach").val();
            var action = 'complain';
            var type = $("#type").val();
            var fdate = $("#fdate").val();
            var tdate = $("#tdate").val();
            var total_durn = $("#duration").val();

            var formData = new FormData();
            formData.append('id', clicked_id);
            formData.append('action', action);
            formData.append('msg', msg);
            formData.append('type', type);
            formData.append('respdev', respdev);
            formData.append('leadname', leadname);
            formData.append('dev_revw', dev_revw);
            formData.append('fdate', fdate);
            formData.append('tdate', tdate);
            formData.append('total_durn', total_durn);

            // Append files if any
            var files = $('#attach')[0].files;
            for (var i = 0; i < files.length; i++) {
                formData.append('attach[]', files[i]);
            }

            $.ajax({
                url: "../../basic/it_development/bcrc_request/bcrc_request_function.php",
                data: formData,
                type: 'POST',
                processData: false, // important
                contentType: false, // important
                success: function(data) {
                    //console.log(data);
                     document.location.href = '../../basic/approvals/pendingapprovals.php';
                },
            });
        });
    });
</script>
<script>
    function change_action(val) {
        var status = val;

        if (status == 10) {
            $('#respdevloper').css('display', 'block');
            $('#leadblock').css('display', 'block');
            $('#schedulefrom').css('display', 'block');
            $('#scheduleto').css('display', 'block');
            $('#total_durn').css('display', 'block');
        } else {
            $('#respdevloper').css('display', 'none');
            $('#leadblock').css('display', 'none');
            $('#schedulefrom').css('display', 'none');
            $('#scheduleto').css('display', 'none');
            $('#total_durn').css('display', 'none');
        }
    }
    </script>      
<style>
        #respdevloper {
            display: none;
        }
        #leadblock {
            display: none;
        }
        #schedulefrom {
        display: none;
        }

        #scheduleto {
            display: none;
        }
        #total_durn {
            display: none;
        }

        input:invalid {
            border: 28px solid red;
            background-color: #ffe6e6;
        }

        .panel-default {
            box-shadow: 0px 0px 1.5px 0px black;
        }
    </style>
<!-- For Pending verification part--->
<?php
}

if(isset($_POST['userclicked_id']) && $_POST['parameter'] == 'pending_user_verification') {
    $comp_id = $_POST['userclicked_id'];
    $output = '';
    $output.='<form class="form-row" method="POST" enctype="multipart/form-data" action="">
         <input type="hidden" name="usercomplain_id" id="usercomplain_id" value="' . $comp_id . '">
        <div class="col-lg-6">
            <div class="form-group">
               <label for="itemcode">Message:</label>
               <textarea name="userdescription" id="userdescription" class="form-control w-100" rows="2"></textarea>
               <h5 class="userdescdiv " id="userdescstr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
            </div>
         </div>
         <div class="col-lg-6 col-md-4 col-sm-6 col-xs-12">
          <div class="form-group">
             <label for="attachment">Attachment</label>
             <input type="file" class="form-control" name="userattach[]" id="userattach" multiple>
             <span style="color: #13168e;">( only pdf, exel, doc, jpeg, jpg, png ,gif,jfif  format Supported. )</span>
             <h5 class="attachmentdiv " id="attachmentstr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
          </div>
       </div>
         <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
               <label for="reqty">Status</label>
               <select name="usertype" class="form-control select2" id="usertype">
                  <option value="">Select</option>
                  <option value="12">Approve</option>
                  <option value="13">Recheck</option>
               </select>
               <h5 class="usertypediv " id="usertypestr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
            </div>
         </div>
         <div class="col-lg-12">
            <input type="button" value="submit" name="usercomplainsubmit" id="usercomplainsubmit" class="btn btn-success mr-2" class="btn btn-success mr-2" style="float: right;margin-top: 10px;">
         </div>
     </form>';
echo $output; ?>
<!-- For Pending verification part--->
<script>
    function reply_click1(userclicked_id) {
        $("#usercomplain_id").val(userclicked_id);
    }

    $(document).ready(function() {
        $("#usercomplainsubmit").click(function() {
            // Gather form values
            var description = $("#userdescription").val();
            var type = $("#usertype").val();

            // Validation checks
            if (description == "") {
                $('#userdescription').css("border", "1px solid #ec1313");
                $('#userdescription').focus();
                $("#userdescstr").text("! Enter your message here...");
                $(".userdescdiv").show().delay(1000).fadeOut();
                return false;
            }
            if (type == '') {
                $('#userdescription').css("border", "1px solid #D3D3D3");
                $("#usertype").css("border", "2px solid #ec1313");
                $("#usertype").focus();
                $('#usertypestr').text(" Select Any Action !");
                $('.usertypediv').show().delay(1000).fadeOut();
                return false;
            }

            // If validation passes, proceed with AJAX request
            var clicked_id = $("#usercomplain_id").val();
            var useraction = 'usercomplain';
            var attach = $("#userattach").val();
           
            var formData = new FormData();
            formData.append('id', clicked_id);
            formData.append('useraction', useraction);
            formData.append('msg', description);
            formData.append('type', type);
            

            // Append files if any
            var files = $('#userattach')[0].files;
            for (var i = 0; i < files.length; i++) {
                formData.append('userattach[]', files[i]);
            }

            $.ajax({
                url: "../../basic/it_development/bcrc_request/bcrc_request_function.php",
                data: formData,
                type: 'POST',
                processData: false, // important
                contentType: false, // important
                success: function(data) {
                    //console.log(data);
                     document.location.href = '../../basic/approvals/pendingapprovals.php';
                },
            });
        });
    });
</script>
<!-- For Pending verification part--->
<?php
}
?>

<!-- For not assign backend part--->
<!-- <script>
    function reply_click(clicked_id) {
        $("#complain_id").val(clicked_id);
    }

    $(document).ready(function() {
        $("#not_assgncomplainsubmit").click(function() {
            var description = $("#description").val();
            var type = $("#type").val();
            var resp = $("#resp").val();
            var respdev = $("#respdev").val();
            var leadname = $("#leadname").val();
            var from_date = $("#fdate").val();
            var to_date = $("#tdate").val();
            var consump_start = $("#cfdate").val();
            var consump_end = $("#ctdate").val();
            var leadschedule = $("#leadschedule").val();
            var developerschedule = $("#developerschedule").val();
           
            // Validation checks
            if (description == "") {
                $('#description').css("border", "1px solid #ec1313");
                $('#description').focus();
                $("#descstr").text("! Enter your message here...");
                $(".descdiv").show().delay(1000).fadeOut();
                return false;
            }
            if (type == '') {
                $('#description').css("border", "1px solid #D3D3D3");
                $("#type").css("border", "2px solid #ec1313");
                $("#type").focus();
                $('#typestr').text(" Select Any Action !");
                $('.typediv').show().delay(1000).fadeOut();
                return false;
            }
            if(type == 1){
                if (consump_start == '') {
                    $("#cfdate").css("border", "2px solid #ec1313");
                    $("#cfdate").focus();
                    $('.cfdatediv').show().delay(1000).fadeOut();
                    return false;
                }
                if (consump_end == '') {
                    $("#ctdate").css("border", "2px solid #ec1313");
                    $("#ctdate").focus();
                    $('.ctdatediv').show().delay(1000).fadeOut();
                    return false;
                }
            }else if(type == 2){
                if (consump_start == '') {
                    $("#cfdate").css("border", "2px solid #ec1313");
                    $("#cfdate").focus();
                    $('.cfdatediv').show().delay(1000).fadeOut();
                    return false;
                }
                if (consump_end == '') {
                    $("#ctdate").css("border", "2px solid #ec1313");
                    $("#ctdate").focus();
                    $('.ctdatediv').show().delay(1000).fadeOut();
                    return false;
                }
                
                if (resp == '') {
                    $("#resp").css("border", "2px solid #ec1313");
                    $("#resp").focus();
                    $('#respstr').text(" Select Any  !");
                    $('.respdiv').show().delay(1000).fadeOut();
                    return false;
                }
            }else if(type == 3){
                if (from_date == '') {
                    $("#fdate").css("border", "2px solid #ec1313");
                    $("#fdate").focus();
                    $('.fdatediv').show().delay(1000).fadeOut();
                    return false;
                }
                if (to_date == '') {
                    $('#fdate').css("border", "1px solid #D3D3D3");
                    $("#tdate").css("border", "2px solid #ec1313");
                    $("#tdate").focus();
                    $('.tdatediv').show().delay(1000).fadeOut();
                    return false;
                }
                if (respdev == '') {
                    $("#respdev").css("border", "2px solid #ec1313");
                    $("#respdev").focus();
                    $('#respdevstr').text(" Select Any  !");
                    $('.respdevdiv').show().delay(1000).fadeOut();
                    return false;
                }
                if (leadname == '') {
                    $("#leadname").css("border", "2px solid #ec1313");
                    $("#leadname").focus();
                    $('#leadnamestr').text(" Select Any  !");
                    $('.leadnamediv').show().delay(1000).fadeOut();
                    return false;
                }
            }else if(type == 4 || type == 5 ||type == 6){
                if (from_date == '') {
                    $("#fdate").css("border", "2px solid #ec1313");
                    $("#fdate").focus();
                    $('.fdatediv').show().delay(1000).fadeOut();
                    return false;
                }
                if (to_date == '') {
                    $('#fdate').css("border", "1px solid #D3D3D3");
                    $("#tdate").css("border", "2px solid #ec1313");
                    $("#tdate").focus();
                    $('.tdatediv').show().delay(1000).fadeOut();
                    return false;
                }
                if (developerschedule == '') {
                    $('#tdate').css("border", "1px solid #D3D3D3");
                    $("#developerschedule").css("border", "2px solid #ec1313");
                    $("#developerschedule").focus();
                    $('#developerschedulestr').text(" Select Any  !");
                    $('.developerschedulediv').show().delay(1000).fadeOut();
                    return false;
                }
                if (leadschedule == '') {
                    $("#leadschedule").css("border", "2px solid #ec1313");
                    $("#leadschedule").focus();
                    $('#leadschedulestr').text(" Select Any  !");
                    $('.leadschedulediv').show().delay(1000).fadeOut();
                    return false;
                }
            }

            // If validation passes, proceed with AJAX request
            var clicked_id = $("#complain_id").val();
            var msg = $("#description").val();
            var attach = $("#attach").val();
            var fdate = $("#fdate").val();
            var tdate = $("#tdate").val();
            var cfdate = $("#cfdate").val();
            var ctdate = $("#ctdate").val();
            var total_durn = $("#duration").val();
            var total_consume = $("#consump_duration").val();
            var action = 'complain';
            var type = $("#type").val();


            var formData = new FormData();
            formData.append('id', clicked_id);
            formData.append('action', action);
            formData.append('msg', msg);
            formData.append('fdate', fdate);
            formData.append('tdate', tdate);
            formData.append('cfdate', cfdate);
            formData.append('ctdate', ctdate);
            formData.append('total_durn', total_durn);
            formData.append('total_consume', total_consume);
            formData.append('type', type);
            formData.append('resp', resp);
            formData.append('respdev', respdev);
            formData.append('leadname', leadname);
            formData.append('developerschedule', developerschedule);
            formData.append('leadschedule', leadschedule);

            // Append files if any
            var files = $('#attach')[0].files;
            for (var i = 0; i < files.length; i++) {
                formData.append('attach[]', files[i]);
            }

            $.ajax({
                url: "../../basic/it_development/bcrc_request/bcrc_request_function.php",
                data: formData,
                type: 'POST',
                processData: false, // important
                contentType: false, // important
                success: function(data) {
                    //console.log(data);
                     document.location.href = '../../basic/approvals/pendingapprovals.php';
                },
            });
        });
    });
</script>
<script>
    function change_action1(val) {
        var action = val;

        if (action == 1) {
            
            $('#consumptionfrom').css('display', 'block');
            $('#consumptionto').css('display', 'block');
            $('#total_consump_durn').css('display', 'block');
            $('#respperson').css('display', 'none');
            $('#respdevloper').css('display', 'none');
            $('#leadblock').css('display', 'none');
            $('#schedulefrom').css('display', 'none');
            $('#scheduleto').css('display', 'none');
            $('#scheduledeveloper').css('display', 'none');
            $('#schedulelead').css('display', 'none');
            $('#total_durn').css('display', 'none');
        }else if (action == 2) {
            $('#respperson').css('display', 'block');
            $('#consumptionfrom').css('display', 'block');
            $('#consumptionto').css('display', 'block');
            $('#total_consump_durn').css('display', 'block');
            $('#respdevloper').css('display', 'none');
            $('#leadblock').css('display', 'none');
            $('#schedulefrom').css('display', 'none');
            $('#scheduleto').css('display', 'none');
            $('#scheduledeveloper').css('display', 'none');
            $('#schedulelead').css('display', 'none');
            $('#total_durn').css('display', 'none');
        } else if (action == 3) {
            $('#schedulefrom').css('display', 'block');
            $('#scheduleto').css('display', 'block');
            $('#respdevloper').css('display', 'block');
            $('#leadblock').css('display', 'block');
            $('#total_durn').css('display', 'block');
            $('#respperson').css('display', 'none');
            $('#scheduledeveloper').css('display', 'none');
            $('#schedulelead').css('display', 'none');
            $('#consumptionfrom').css('display', 'none');
            $('#consumptionto').css('display', 'none');
            $('#total_consump_durn').css('display', 'none');
        } else if (action == 4 || action == 5 ||action == 6) {
            $('#schedulefrom').css('display', 'block');
            $('#scheduleto').css('display', 'block');
            $('#scheduledeveloper').css('display', 'block');
            $('#schedulelead').css('display', 'block');
            $('#total_durn').css('display', 'block');
            $('#respperson').css('display', 'none');
            $('#respdevloper').css('display', 'none');
            $('#leadblock').css('display', 'none');
            $('#consumptionfrom').css('display', 'none');
            $('#consumptionto').css('display', 'none');
            $('#total_consump_durn').css('display', 'none');
        } else {
            $('#respperson').css('display', 'none');
            $('#respdevloper').css('display', 'none');
            $('#leadblock').css('display', 'none');
            $('#schedulefrom').css('display', 'none');
            $('#scheduleto').css('display', 'none');
            $('#scheduledeveloper').css('display', 'none');
            $('#schedulelead').css('display', 'none');
            $('#total_durn').css('display', 'none');
            $('#consumptionfrom').css('display', 'none');
            $('#consumptionto').css('display', 'none');
            $('#total_consump_durn').css('display', 'none');
        }
    }
</script>   
<style>
    #respperson {
        display: none;
    }

    #respdevloper {
        display: none;
    }
    #leadblock {
        display: none;
    }

    #schedulefrom {
        display: none;
    }

    #scheduleto {
        display: none;
    }
    #scheduledeveloper {
        display: none;
    }
    #schedulelead {
        display: none;
    }
    #total_durn{
        display: none;
    }
    #consumptionfrom{
        display: none;
    }
    #consumptionto{
        display: none;
    }
    #total_consump_durn{
        display: none;
    }

    input:invalid {
        border: 28px solid red;
        background-color: #ffe6e6;
    }

    .panel-default {
        box-shadow: 0px 0px 1.5px 0px black;
    }
</style> -->
<!-- For not assign backend part--->
<!-- For my backend part--->
<!-- <script>
    function reply_click(clicked_id) {
        $("#complain_id").val(clicked_id);
    }

    $(document).ready(function() {
        $("#mycomplainsubmit").click(function() {
            var description = $("#description").val();
            var type = $("#type").val();
            var respdev = $("#respdev").val();
            var leadname = $("#leadname").val();
            var from_date = $("#fdate").val();
            var to_date = $("#tdate").val();
            var consump_start = $("#cfdate").val();
            var consump_end = $("#ctdate").val();

            // Validation checks
            if (description == "") {
                $('#description').css("border", "1px solid #ec1313");
                $('#description').focus();
                $("#descstr").text("! Enter your message here...");
                $(".descdiv").show().delay(1000).fadeOut();
                return false;
            }
            if (type == '') {
                $('#description').css("border", "1px solid #D3D3D3");
                $("#type").css("border", "2px solid #ec1313");
                $("#type").focus();
                $('#typestr').text(" Select Any Action !");
                $('.typediv').show().delay(1000).fadeOut();
                return false;
            }
            if(type == 7){
                if (consump_start == '') {
                    $("#cfdate").css("border", "2px solid #ec1313");
                    $("#cfdate").focus();
                    $('.cfdatediv').show().delay(1000).fadeOut();
                    return false;
                }
                if (consump_end == '') {
                    $("#ctdate").css("border", "2px solid #ec1313");
                    $("#ctdate").focus();
                    $('.ctdatediv').show().delay(1000).fadeOut();
                    return false;
                }
            }
            else if(type == 8){

            if (respdev == '') {
                $("#respdev").css("border", "2px solid #ec1313");
                $("#respdev").focus();
                $('#respdevstr').text(" Select Any  !");
                $('.respdevdiv').show().delay(1000).fadeOut();
                return false;
            }
            if (leadname == '') {
                $("#leadname").css("border", "2px solid #ec1313");
                $("#leadname").focus();
                $('#leadnamestr').text(" Select Any  !");
                $('.leadnamediv').show().delay(1000).fadeOut();
                return false;
            }
            if (from_date == '') {
                $("#fdate").css("border", "2px solid #ec1313");
                $("#fdate").focus();
                $('.fdatediv').show().delay(1000).fadeOut();
                return false;
            }
            if (to_date == '') {
                $('#fdate').css("border", "1px solid #D3D3D3");
                $("#tdate").css("border", "2px solid #ec1313");
                $("#tdate").focus();
                $('.tdatediv').show().delay(1000).fadeOut();
                return false;
            }
        }
        // If validation passes, proceed with AJAX request
            var clicked_id = $("#complain_id").val();
            var msg = $("#description").val();
            var attach = $("#attach").val();
            var fdate = $("#fdate").val();
            var tdate = $("#tdate").val();
            var cfdate = $("#cfdate").val();
            var ctdate = $("#ctdate").val();
            var total_durn = $("#duration").val();
            var total_consume = $("#consump_duration").val();
            var action = 'complain';
            var type = $("#type").val();


            var formData = new FormData();
            formData.append('id', clicked_id);
            formData.append('action', action);
            formData.append('msg', msg);
            formData.append('fdate', fdate);
            formData.append('tdate', tdate);
            formData.append('cfdate', cfdate);
            formData.append('ctdate', ctdate);
            formData.append('total_durn', total_durn);
            formData.append('total_consume', total_consume);
            formData.append('type', type);
            formData.append('respdev', respdev);
            formData.append('leadname', leadname);

            // Append files if any
            var files = $('#attach')[0].files;
            for (var i = 0; i < files.length; i++) {
                formData.append('attach[]', files[i]);
            }

            $.ajax({
                url: "../../basic/it_development/bcrc_request/bcrc_request_function.php",
                data: formData,
                type: 'POST',
                processData: false, // important
                contentType: false, // important
                success: function(data) {
                    //console.log(data);
                     document.location.href = '../../basic/approvals/pendingapprovals.php';
                },
            });
        });
    });
</script>
<script>
    function change_action2(val) {
        var status = val;
        if (status == 7) {
            $('#respdevloper').css('display', 'none');
            $('#leadblock').css('display', 'none');
            $('#schedulefrom').css('display', 'none');
            $('#scheduleto').css('display', 'none');
            $('#total_durn').css('display', 'none');
            $('#consumptionfrom').css('display', 'block');
            $('#consumptionto').css('display', 'block');
            $('#total_consump_durn').css('display', 'block');
        }
        else if (status == 8) {
            $('#respdevloper').css('display', 'block');
            $('#leadblock').css('display', 'block');
            $('#schedulefrom').css('display', 'block');
            $('#scheduleto').css('display', 'block');
            $('#total_durn').css('display', 'block');
            $('#consumptionfrom').css('display', 'none');
            $('#consumptionto').css('display', 'none');
            $('#total_consump_durn').css('display', 'none');
        } else {
            $('#respdevloper').css('display', 'none');
            $('#leadblock').css('display', 'none');
            $('#schedulefrom').css('display', 'none');
            $('#scheduleto').css('display', 'none');
            $('#total_durn').css('display', 'none');
            $('#consumptionfrom').css('display', 'none');
            $('#consumptionto').css('display', 'none');
            $('#total_consump_durn').css('display', 'none');
        }
    }
</script>   
<style>
    #respdevloper {
        display: none;
    }
    #leadblock {
        display: none;
    }
    #schedulefrom {
        display: none;
    }
    #scheduleto {
        display: none;
    }
    #total_durn {
        display: none;
    }
    #consumptionfrom {
        display: none;
    }
    #consumptionto {
        display: none;
    }
    #total_consump_durn {
        display: none;
    }
</style> -->
<!-- For my backend part--->
<!-- For Pending verification part--->
<!-- <script>
    function reply_click(clicked_id) {
        $("#complain_id").val(clicked_id);
    }

    $(document).ready(function() {
        $("#complainsubmit").click(function() {

            // Gather form values
            var description = $("#description").val();
            var type = $("#type").val();
            var respdev = $("#respdev").val();
            var leadname = $("#leadname").val();

            // Validation checks
            if (description == "") {
                $('#description').css("border", "1px solid #ec1313");
                $('#description').focus();
                $("#descstr").text("! Enter your message here...");
                $(".descdiv").show().delay(1000).fadeOut();
                return false;
            }
            if (type == '') {
                $('#description').css("border", "1px solid #D3D3D3");
                $("#type").css("border", "2px solid #ec1313");
                $("#type").focus();
                $('#typestr').text(" Select Any Action !");
                $('.typediv').show().delay(1000).fadeOut();
                return false;
            }
            if(type == 10){
            if (respdev == '') {
                $("#respdev").css("border", "2px solid #ec1313");
                $("#respdev").focus();
                $('#respdevstr').text(" Select Any  !");
                $('.respdevdiv').show().delay(1000).fadeOut();
                return false;
            }
            if (leadname == '') {
                $("#leadname").css("border", "2px solid #ec1313");
                $("#leadname").focus();
                $('#leadnamestr').text(" Select Any  !");
                $('.leadnamediv').show().delay(1000).fadeOut();
                return false;
            }
        }

             // If validation passes, proceed with AJAX request
            var clicked_id = $("#complain_id").val();
            var msg = $("#description").val();
            var attach = $("#attach").val();
            var action = 'complain';
            var type = $("#type").val();


            var formData = new FormData();
            formData.append('id', clicked_id);
            formData.append('action', action);
            formData.append('msg', msg);
            formData.append('type', type);
            formData.append('respdev', respdev);
            formData.append('leadname', leadname);

            // Append files if any
            var files = $('#attach')[0].files;
            for (var i = 0; i < files.length; i++) {
                formData.append('attach[]', files[i]);
            }

            $.ajax({
                url: "../../basic/it_development/bcrc_request/bcrc_request_function.php",
                data: formData,
                type: 'POST',
                processData: false, // important
                contentType: false, // important
                success: function(data) {
                    //console.log(data);
                     document.location.href = '../../basic/approvals/pendingapprovals.php';
                },
            });
        });
    });
</script>
<script>
    function reply_click1(userclicked_id) {
        $("#usercomplain_id").val(userclicked_id);
    }

    $(document).ready(function() {
        $("#usercomplainsubmit").click(function() {
            // Gather form values
            var description = $("#userdescription").val();
            var type = $("#usertype").val();

            // Validation checks
            if (description == "") {
                $('#userdescription').css("border", "1px solid #ec1313");
                $('#userdescription').focus();
                $("#userdescstr").text("! Enter your message here...");
                $(".userdescdiv").show().delay(1000).fadeOut();
                return false;
            }
            if (type == '') {
                $('#userdescription').css("border", "1px solid #D3D3D3");
                $("#usertype").css("border", "2px solid #ec1313");
                $("#usertype").focus();
                $('#usertypestr').text(" Select Any Action !");
                $('.usertypediv').show().delay(1000).fadeOut();
                return false;
            }

            // If validation passes, proceed with AJAX request
            var clicked_id = $("#usercomplain_id").val();
            var useraction = 'usercomplain';
            var attach = $("#userattach").val();
           
            var formData = new FormData();
            formData.append('id', clicked_id);
            formData.append('useraction', useraction);
            formData.append('msg', description);
            formData.append('type', type);
            

            // Append files if any
            var files = $('#userattach')[0].files;
            for (var i = 0; i < files.length; i++) {
                formData.append('userattach[]', files[i]);
            }

            $.ajax({
                url: "../../basic/it_development/bcrc_request/bcrc_request_function.php",
                data: formData,
                type: 'POST',
                processData: false, // important
                contentType: false, // important
                success: function(data) {
                    //console.log(data);
                     document.location.href = '../../basic/approvals/pendingapprovals.php';
                },
            });
        });
    });
</script>
<script>
  function change_action(val) {
      var status = val;

      if (status == 10) {
          $('#respdevloper').css('display', 'block');
          $('#leadblock').css('display', 'block');
      } else {
          $('#respdevloper').css('display', 'none');
          $('#leadblock').css('display', 'none');
      }
  }
</script>   
<style>
  #respdevloper {
      display: none;
  }
  #leadblock {
      display: none;
  }

  input:invalid {
      border: 28px solid red;
      background-color: #ffe6e6;
  }

  .panel-default {
      box-shadow: 0px 0px 1.5px 0px black;
  }
</style> -->
<!-- For Pending verification part--->
<!-- For select & datetime part--->
<script type="text/javascript">
$(document).ready(function() {
$(".select2").select2();
});
</script>
<script type="text/javascript">
  
 
  $(function () {
    function initializeDatePicker(selector) {
        $(selector).datetimepicker({
            format: 'DD/MM/YYYY HH:mm:ss', // 24-hour format
            allowInputToggle: true,
            showClose: true,
            showClear: true,
            showTodayButton: true,
            icons: {
                time: 'fa-sharp fa-solid fa-alarm-clock',
                date: 'fa-duotone fa-trash-can',
                up: 'fa fa-chevron-up',
                down: 'fa fa-chevron-down',
                previous: 'fa fa-chevron-left',
                next: 'fa fa-chevron-right',
                today: 'fa fa-chevron-up',
                clear: 'fa fa-trash',
                close: 'fa fa-close'
            }
        });
    }

    function calculateDuration(startDateSelector, endDateSelector, resultSelector) {
        var date1 = moment($(startDateSelector).val(), 'DD/MM/YYYY HH:mm:ss'); // 24-hour format
        var date2 = moment($(endDateSelector).val(), 'DD/MM/YYYY HH:mm:ss'); // 24-hour format

        if (date1.isValid() && date2.isValid()) {
            if (date1.isSame(date2)) {
                $(resultSelector).val('0 Days');
            } else {
                var duration = moment.duration(date2.diff(date1));
                var months = duration.months();
                var days = duration.days();
                var hours = duration.hours();
                var minutes = duration.minutes();
                var seconds = duration.seconds();

                var diff = '';
                if (months > 0) {
                    diff += months + ' months ';
                }
                if (days > 0) {
                    diff += days + ' days ';
                }
                if (hours > 0) {
                    diff += hours + ' hrs ';
                }
                if (minutes > 0) {
                    diff += minutes + ' min ';
                }
                if (seconds > 0) {
                    diff += seconds + ' sec';
                }

                $(resultSelector).val(diff.trim());
            }
        } else {
            $(resultSelector).val('');
        }
    }

    initializeDatePicker('#fdate');
    initializeDatePicker('#tdate');
    initializeDatePicker('#cfdate');
    initializeDatePicker('#ctdate');
    initializeDatePicker('#start_date');
    initializeDatePicker('#end_date');

    $('#fdate').on('dp.change', function (e) {
        var date1 = moment(e.date, 'DD/MM/YYYY HH:mm:ss'); // 24-hour format
        if (date1.isValid()) {
            $('#tdate').data("DateTimePicker").minDate(date1);
        } else {
            $('#tdate').data("DateTimePicker").maxDate(false);
        }
        calculateDuration('#fdate', '#tdate', '#duration');
    });

    $('#tdate').on('dp.change', function () {
        calculateDuration('#fdate', '#tdate', '#duration');
    });

    $('#cfdate').on('dp.change', function (e) {
        var date3 = moment(e.date, 'DD/MM/YYYY HH:mm:ss'); // 24-hour format
        if (date3.isValid()) {
            $('#ctdate').data("DateTimePicker").minDate(date3);
        } else {
            $('#ctdate').data("DateTimePicker").maxDate(false);
        }
        calculateDuration('#cfdate', '#ctdate', '#consump_duration');
    });

    $('#ctdate').on('dp.change', function () {
        calculateDuration('#cfdate', '#ctdate', '#consump_duration');
    });
    $('#start_date').on('dp.change', function (e) {
        var date3 = moment(e.date, 'DD/MM/YYYY HH:mm:ss'); // 24-hour format
        if (date3.isValid()) {
            $('#end_date').data("DateTimePicker").minDate(date3);
        } else {
            $('#end_date').data("DateTimePicker").maxDate(false);
        }
        calculateDuration('#start_date', '#end_date', '#edited_duration');
    });
    $('#end_date').on('dp.change', function () {
    calculateDuration('#start_date', '#end_date', '#edited_duration');
    });
});

</script>
<!-- For select & datetime part--->