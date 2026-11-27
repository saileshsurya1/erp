function getHistoryData(data) {
    var html = `<tr>
    <td>`+ data.serialno +`</td>
    <td>`+ data.date +`</td>
    <td>`+ data.data.field +`</td>
    <td>`+ data.data.previous_value +`</td>
    <td>`+ data.data.current_value +`</td>
    <td>`+ data.data.modifiedby +`</td>
    </tr>`;
    $('.result_html').append(html);
}
$("#updateTask").on( "click", function(e) {
    //$("#img").show();
    
    e.preventDefault();
    var editTaskId = $("#editTaskId").val();
    var updateTask = CKEDITOR.instances['editor'].getData();
    
    if (updateTask == '') {
        //$('#error-msg').html("Please provide Update Task"); 
        //$('#error-msg').css("color","#ec1313");
        $("#errormsg").html("! Please enter comments");
        $("#errordiv").show().delay(6000).fadeOut();
        return false;
    } else {
        $("#commnt").html('<div id="loader"></div><div id="pageoverlay"></div>');
        var taskid     = $("#taskId").val();
        $.ajax({
            url : "function.php",
            type : "POST",
            data : { updateTask: updateTask, taskid: taskid, editTaskId: editTaskId},
            success : function(response) {
                console.log(response);
                var data = JSON.parse(response);
                //$("#img").hide();
                if (data.status == true) {
                    //$(".update_msg").html("Updated Successfully");
                    //$(".update_msg").css({"color":"red", "font-size":"20px"});
                    CKEDITOR.instances['editor'].setData('');
                    var html = `<tr>
                        <td><div class="row">
                            <div class="col-md-11">
                                <p align="justify"><strong style="color:blue;">Date : `+ data.date +`</strong></p> 
                                <p>`+ data.data.update_task +`</p>
                            </div>
                            <div class="col-md-1" align="right"><input type="button" value="Edit" class="btn btn-default btn-xs"></div>
                        </div>
                        </td>
                        </tr>`;
                        $('.activity_result_html').append(html);
                        $("#commnt").html("");
                        $("#errormsg").html("! Updated successfully.");
                        $("#errordiv").show().delay(6000).fadeOut();
                }
            } 
        });
        //$('#error-msg').hide();
        return true;
    }
});

$("#description").on('change', function () {
    //$("#img").show();
    $("#commnt").html('<div id="loader"></div><div id="pageoverlay"></div>');

    var descriptionSubmit = '';
    var taskDescription = $(this).val();
    var taskid     = $("#taskId").val();
    var dataString  = 'taskDescription=' + taskDescription + '&taskid=' + taskid + '&descriptionSubmit=' + descriptionSubmit;
    $.ajax({
        url : "function.php",
        type : "POST",
        data : dataString,
        success : function(response) {
            var data = JSON.parse(response);
            if (data.status == 1) {
                //$(".update_msg").html("Updated Successfully");
                //$(".update_msg").css({"color":"red", "font-size":"20px"});
                $("#errormsg").html("! Updated successfully.");
                        $("#errordiv").show().delay(6000).fadeOut();
                getHistoryData(data);
                //$("#img").hide();
                $("#commnt").html("");
            }
        } 
    });
});

$("#url").on('change', function () {
    //$("#img").show();
    $("#commnt").html('<div id="loader"></div><div id="pageoverlay"></div>');
    var urlSubmit = '';
    var taskUrl = $(this).val();
    var taskid     = $("#taskId").val();
    var dataString  = 'taskUrl=' + taskUrl + '&taskid=' + taskid + '&urlSubmit=' + urlSubmit;
    $.ajax({
        url : "function.php",
        type : "POST",
        data : dataString,
        success : function(response) {
            var data = JSON.parse(response);
            if (data.status == 1) {
                //$(".update_msg").html("Updated Successfully");
                //$(".update_msg").css({"color":"red", "font-size":"20px"});
                $("#errormsg").html("! Updated successfully.");
                        $("#errordiv").show().delay(6000).fadeOut();
                //$("#img").hide();
                        $("#commnt").html("");
                $("html,#scrolling").animate({ scrollTop:$('#scrolling').prop("scrollHeight")}, "slow");
                getHistoryData(data);
            }
        } 
    });
});

$("#assigned_to").on('change', function () {
    //$("#img").show();
    $("#commnt").html('<div id="loader"></div><div id="pageoverlay"></div>');
    var assignSubmit = '';
    var taskAssignee = $(this).val();
    var taskid     = $("#taskId").val();
    var dataString  = 'taskAssignee=' + taskAssignee + '&taskid=' + taskid + '&assignSubmit' + assignSubmit;
    $.ajax({
        url : "function.php",
        type : "POST",
        data : dataString,
        success : function(response) {
            var data = JSON.parse(response);
            if (data.status == 1) {
                //$(".update_msg").html("Updated Successfully");
                //$(".update_msg").css({"color":"red", "font-size":"20px"});
                $("#errormsg").html("! Updated successfully.");
                        $("#errordiv").show().delay(6000).fadeOut();
                //$("#img").hide();
                $("#commnt").html("");
                getHistoryData(data);
            }
        } 
    });
});

$("#reporter").on('change', function () {
    //$("#img").show();
    $("#commnt").html('<div id="loader"></div><div id="pageoverlay"></div>');
    var reportSubmit = '';
    var taskReporter = $(this).val();
    var taskid     = $("#taskId").val();
    var dataString  = 'taskReporter=' + taskReporter + '&taskid=' + taskid + '&reportSubmit' + reportSubmit;
    $.ajax({
        url : "function.php",
        type : "POST",
        data : dataString,
        success : function(response) {
            var data = JSON.parse(response);
            if (data.status == 1) {
                //$(".update_msg").html("Updated Successfully");
                //$(".update_msg").css({"color":"red", "font-size":"20px"});
                $("#errormsg").html("! Updated successfully.");
                $("#errordiv").show().delay(6000).fadeOut();
                //$("#img").hide();
                $("#commnt").html("");
                getHistoryData(data);
            }
        } 
    });
});

$("#exp_start_date").on('change', function () {
    var dtToday = new Date($("#exp_start_date").val());
    var month = dtToday.getMonth() + 1;
    var day = dtToday.getDate();
    var year = dtToday.getFullYear();
    if(month < 10)
        month = '0' + month.toString();
    if(day < 10)
        day = '0' + day.toString();

    var maxDate = year + '-' + month + '-' + day;
    $('#exp_end_date').attr('min', maxDate);

    //$("#img").show();
    $("#commnt").html('<div id="loader"></div><div id="pageoverlay"></div>');
    var expStartdateSubmit = '';
    var taskExpStartdate = $(this).val();
    var taskid     = $("#taskId").val();
    var dataString  = 'taskExpStartdate=' + taskExpStartdate + '&taskid=' + taskid + '&expStartdateSubmit' + expStartdateSubmit;
    $.ajax({
        url : "function.php",
        type : "POST",
        data : dataString,
        success : function(response) {
            var data = JSON.parse(response);
            if (data.status == 1) {
                //$(".update_msg").html("Updated Successfully");
                //$(".update_msg").css({"color":"red", "font-size":"20px"});
                $("#errormsg").html("! Updated successfully.");
                        $("#errordiv").show().delay(6000).fadeOut();
                //$("#img").hide();
                $("#commnt").html("");
                getHistoryData(data);
            }
        } 
    });
});

$("#exp_end_date").on('change', function () {
    //$("#img").show();
    $("#commnt").html('<div id="loader"></div><div id="pageoverlay"></div>');
    var expEnddateSubmit = '';
    var taskExpEnddate = $(this).val();
    var taskid     = $("#taskId").val();
    var dataString  = 'taskExpEnddate=' + taskExpEnddate + '&taskid=' + taskid + '&expEnddateSubmit' + expEnddateSubmit;
    $.ajax({
        url : "function.php",
        type : "POST",
        data : dataString,
        success : function(response) {
            var data = JSON.parse(response);
            if (data.status == 1) {
                // $(".update_msg").html("Updated Successfully");
                // $(".update_msg").css({"color":"red", "font-size":"20px"});
                $("#errormsg").html("! Updated successfully.");
                        $("#errordiv").show().delay(6000).fadeOut();
                //$("#img").hide();
                $("#commnt").html("");
                getHistoryData(data);
            }
        } 
    });
});

$("#status").on('change', function () {
    //$("#img").show();
    $("#commnt").html('<div id="loader"></div><div id="pageoverlay"></div>');
    var statusSubmit = '';
    var taskStatus = $(this).val();
    var taskid     = $("#taskId").val();
    var dataString  = 'taskStatus=' + taskStatus + '&taskid=' + taskid + '&statusSubmit' + statusSubmit;
    $.ajax({
        url : "function.php",
        type : "POST",
        data : dataString,
        success : function(response) {
            var data = JSON.parse(response);
            if (data.status == 1) {
                // $(".update_msg").html("Updated Successfully");
                // $(".update_msg").css({"color":"red", "font-size":"20px"});
                $("#errormsg").html("! Updated successfully.");
                        $("#errordiv").show().delay(6000).fadeOut();
                //$("#img").hide();
                        $("#commnt").html("");
                getHistoryData(data);
            }
        } 
    });
});

$("#attachment").on('change', function () {
    //$("#img").show();
    $("#commnt").html('<div id="loader"></div><div id="pageoverlay"></div>');
    var attachmentSubmit = '';
    var taskid     = $("#taskId").val();
    var file_data = $("#attachment").prop("files")[0];
    var form_data = new FormData();
    form_data.append("attachment", file_data);
    form_data.append("taskid", taskid);
    form_data.append("attachmentSubmit", attachmentSubmit);
    $.ajax({
        url : "function.php",
        type : "POST",
        data : form_data,
        processData: false,
        contentType: false,
        success : function(response) {
            var data = JSON.parse(response);
            var attachment = `<a href="attachment/`+ data.data.attachment +`">`+ data.data.attachment +`</a>`;
            if (data.status == 1) {
                //$(".update_msg").html("Updated Successfully");
                //$(".update_msg").css({"color":"red", "font-size":"20px"});
                $("#errormsg").html("! Updated successfully.");
                $("#errordiv").show().delay(6000).fadeOut();
                $("#updated-attachment").html(attachment);
                //$("#img").hide();
                $("#commnt").html("");
                getHistoryData(data);
            }
        } 
    });
});


// Task form validation
$("#submit").on( "click", function() {
    var title           = $("#titleadd").val();
    var assigned_to     = $("#assigned_to_add").val();
    var reporter        = $("#reporteradd").val();
    var task_type       = $("#task_type_add").val();
    var exp_start_date  = $("#exp_start_date_add").val();
    var exp_end_date    = $("#exp_end_date_add").val();

    if (title =='') {
        $('#title').css("border","2px solid #ec1313");
        $('#title-error-msg').html("Please provide title");
        $('#title').focus();
        return false;
    } else {
        $('#title').css("border","");
        $('#title-error-msg').hide();
    }
    if (assigned_to =='') {
        $('#assigned_to').css("border","2px solid #ec1313");
        $('#assignee-error-msg').html("Please provide assignee name");
        $('#assigned_to').focus();
        return false;
    } else {
        $('#assigned_to').css("border","");
        $('#assignee-error-msg').hide();
    }
    if (reporter =='') {
        $('#reporter').css("border","2px solid #ec1313");
        $('#reporter-error-msg').html("Please provide reporter name");
        $('#reporter').focus();
        return false;
    } else {
        $('#reporter').css("border","");
        $('#reporter-error-msg').hide();
    }
    if (task_type =='') {
        $('#task_type').css("border","2px solid #ec1313");
        $('#task-error-msg').html("Please provide task type");
        $('#task_type').focus();
        return false;
    // } else {
    //     $('#task_type').css("border","");
    //     $('#task-error-msg').hide();
    // }
    // if (exp_start_date =='') {
    //     $('#exp_start_date').css("border","2px solid #ec1313");
    //     $('#exp-start-date-error-msg').html("Please provide Exp start date");
    //     $('#exp_start_date').focus();
    //     return false;
    // } else {
    //     $('#exp_start_date').css("border","");
    //     $('#exp-start-date-error-msg').hide();
    // } 
    // if (exp_end_date =='') {
    //     $('#exp_end_date').css("border","2px solid #ec1313");
    //     $('#exp-end-date-error-msg').html("Please provide Exp end date");
    //     $('#exp_end_date').focus();
    //     return false;
    } else {
        return true;
    }
});

$("#update").on( "click", function() {
    var update_task   = $(".update_task").val();
    if (update_task == '') {
        $('#error-msg').html("Please provide Update Task"); 
        $('#error-msg').css("color","#ec1313");
        return false;
    } else {
        $('#error-msg').hide();
        return true;
    }
});
// Admin form validation
$("#adminSubmit").on( "click", function() {
    var emp_id = $('#emp_id').val();
    if (emp_id =='') {
        $('#emp_id').css("border","2px solid #ec1313");
        alert("Please select employee");
        $('#emp_id').focus();
        return false;
    } else {
        return true;
    }
});

// Delete Admin
$(".adminDelete").on( "click", function() {
    var adminDelete = $("#adminDelete").val();
    var id          = $(this).data("id");
    var dataString  = '&adminDelete=' + adminDelete + '&id=' + id;
    $.ajax 
        ({
            url : "function.php",
            type : "POST",
            data : dataString,
            success : function(response) {
                window.location.assign("task_admin_master_list.php");
            }
        });
})

// Delete Reporter
$(".reporterDelete").on( "click", function() {
    var reporterDelete  = $("#reporterDelete").val();
    var id              = $(this).data("id");
    var dataString      = '&reporterDelete=' + reporterDelete + '&id=' + id;
    $.ajax 
        ({
            url : "function.php",
            type : "POST",
            data : dataString,
            success : function(response) {
                window.location.assign("task_reporter_master_list.php");
            }
        });
})

// Update status on Task list
$(".status").on('change', function () {
    var optionSelectedStatus = $(this).find("option:selected");
    var valueSelectedStatus  = optionSelectedStatus.val();
    var task_id = $(this).closest('tr').attr('id');
    var dataString = 'valueSelectedStatus=' + valueSelectedStatus + '&task_id=' + task_id;
    $.ajax({
        type: "POST",
        url: "function.php",
        data: dataString,
        success: function(data) {
            $('#status').html(data);
        }
    });
});


$( document ).ready(function() {
    intValue = '12';
    myFunction(intValue);
});

function myFunction(intValue = '') {
    if (intValue == '') {
        var intValue = $("#tabid").val();
    }
    var fromDate    = $("#from_date").val();
    var toDate      = $("#to_date").val();
    var assignee    = $("#assigned_to").val();
    var reporter    = $("#reporter").val();
    var task_type   = $("#task_type").val();
    $("#tabid").val(intValue);
    var dataString  = 'intValue=' + intValue + '&fromDate=' + fromDate + '&toDate=' + toDate + '&assignee=' + assignee + '&reporter=' + reporter + '&task_type=' + task_type;
    $.ajax({
        type: "POST",
        url: "function.php",
        data: dataString,
        success: function(data) {
            $('#resultDetails').html(data);
            //$('#taskTable11').DataTable();
            $('#taskTable0').DataTable();
            $('#taskTable1').DataTable();
            $('#taskTable2').DataTable();
            $('#taskTable3').DataTable();
            $('#taskTable4').DataTable();
            $('#taskTable11').DataTable({
                "aaSorting": []
            });
            $('#taskTable12').DataTable({
                "aaSorting": []
            });
            //$("form").trigger("reset");
        }
    });
}

function reporterAdmin() {
    var taskid     = $("#taskId").val();
    var reporter    = $("#reporter").val();
    var dataString  = 'reporter=' + reporter + '&taskid=' + taskid;
    alert(dataString);
    $.ajax({
        type: "POST",
        url: "function.php",
        data: dataString,
        success: function(data) {
        }
    });
}


CKEDITOR.replace('editor', {
    skin: 'moono',
    enterMode: CKEDITOR.ENTER_BR,
    shiftEnterMode:CKEDITOR.ENTER_P,
    toolbar: [{ name: 'basicstyles', groups: [ 'basicstyles' ], items: [ 'Bold', 'Italic', 'Underline', "-", 'TextColor', 'BGColor' ] },
               { name: 'styles', items: [ 'Format', 'Font', 'FontSize' ] },
               { name: 'scripts', items: [ 'Subscript', 'Superscript' ] },
               { name: 'justify', groups: [ 'blocks', 'align' ], items: [ 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock' ] },
               { name: 'paragraph', groups: [ 'list', 'indent' ], items: [ 'NumberedList', 'BulletedList', '-', 'Outdent', 'Indent'] },
               { name: 'links', items: [ 'Link', 'Unlink' ] },
               { name: 'insert', items: [ 'Image'] },
               { name: 'spell', items: [ 'jQuerySpellChecker' ] },
               { name: 'table', items: [ 'Table' ] }
               ],
  });
  




