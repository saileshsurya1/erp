function getHistoryData(data) {
    console.log(data);
    var html = '<tr><td><strong>'+ data.data.modifiedby +'</strong> Changed the <strong>'+ data.data.field +'</strong> on <strong>'+ data.date +'</strong> ';
      if (data.data.field != "Description") {
        html += 'from <strong>';
        if (data.data.previous_value !='' && data.data.previous_value !='0000-00-00') {
            html += '<span>'+ data.data.previous_value +'</span>';
        } else {
        html += 'None';
        }
        html += '</strong> to <strong style="color:blue;">'+ data.data.current_value +'</strong>';
      }
    html += '</td></tr>';
   console.log(html);
    $('.result_html').prepend(html);
}
$("#updateTask").on( "click", function(e) {
    e.preventDefault();
    var editTaskId = $("#editTaskId").val();
    var updateTask = CKEDITOR.instances['editor'].getData();
    
    if (updateTask == '') {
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
                var data = JSON.parse(response);
                window.location.reload();
                $('html, body').animate({ scrollTop: 0 }, 'slow');
                if (data.status == true) {
                    CKEDITOR.instances['editor'].setData('');
                    $('.activity_result_html').html(data.data);
                    $("#commnt").html("");
                    $("#errormsg").html("! Updated successfully.");
                    $("#errordiv").show().delay(6000).fadeOut();
                }
            } 
        });
        $('#error-msg').hide();
        return true;
    }
});

$(".taskEdit").on('click', function () {
    var updateTaskEdit = '';
    var taskid          = $("#taskId").val();
    var updateTaskId    = $(this).data("id");
    $.ajax({
        url : "function.php",
        type : "POST",
        data : { updateTaskId: updateTaskId, taskid: taskid, updateTaskEdit: updateTaskEdit},
        success : function(response) {
            var data = JSON.parse(response);
            CKEDITOR.instances['editor'].setData(data.data.update_task);
            $("#editTaskId").val(updateTaskId);
        }
    });
});

$("#description").on('change', function () {
    $("#img").show();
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
                $(".update_msg").html("Updated Successfully");
                $(".update_msg").css({"color":"#06950b", "font-size":"15px"});
                $('html, body').animate({ scrollTop: 0 }, 'slow');
                getHistoryData(data);
                $("#img").hide();
            }
        } 
    });
});

$(".edit-title").on('click', function () {
    $('#hide-title').css('display','block');
    $('#edit_task_title').toggle('slow');
});
$("#edit_task_title").on('change', function () {
    $("#commnt").html('<div id="loader"></div><div id="pageoverlay"></div>');
    var titleSubmit = '';
    var taskTitle = $(this).val();
    var taskid     = $("#taskId").val();
    var dataString  = 'taskTitle=' + taskTitle + '&taskid=' + taskid + '&titleSubmit=' + titleSubmit;
    $.ajax({
        url : "function.php",
        type : "POST",
        data : dataString,
        success : function(response) {
            var data = JSON.parse(response);
            console.log(data.data.current_value);
           // window.location.reload();
            if (data.status == 1) {
                $(".update_msg").html("Updated Successfully");
                $(".update_msg").css({"color":"#06950b", "font-size":"15px"});
                $('html, body').animate({ scrollTop: 0 }, 'slow');
                $("#commnt").html("");
                $('#updated-title').html(data.data.current_value);
                getHistoryData(data);
                $("#img").hide();
                $('#hide-title').css('display','none');
            }
        } 
    });
});

$("#url").on('change', function () {
    $("#img").show();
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
                $(".update_msg").html("Updated Successfully");
                $(".update_msg").css({"color":"#06950b", "font-size":"15px"});
                $("#img").hide();
                $('html, body').animate({ scrollTop: 0 }, 'slow');
                getHistoryData(data);
            }
        } 
    });
});

$("#assigned_to").on('change', function () {
    $("#img").show();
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
                $(".update_msg").html("Updated Successfully");
                $(".update_msg").css({"color":"#06950b", "font-size":"15px"});
                $('html, body').animate({ scrollTop: 0 }, 'slow');
                $("#img").hide();
                getHistoryData(data);
            }
        } 
    });
});

$("#reporter").on('change', function () {
    $("#img").show();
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
                $(".update_msg").html("Updated Successfully");
                $(".update_msg").css({"color":"#06950b", "font-size":"15px"});
                $('html, body').animate({ scrollTop: 0 }, 'slow');
                $("#img").hide();
                getHistoryData(data);
            }
        } 
    });
});

$("#exp_start_date").on('change', function () {
    $(".exp_start_date_error_msg").html("");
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

    $("#img").show();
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
                $(".update_msg").html("Updated Successfully");
                $(".update_msg").css({"color":"#06950b", "font-size":"15px"});
                $('html, body').animate({ scrollTop: 0 }, 'slow');
                $("#img").hide();
                getHistoryData(data);
            }
        } 
    });
});

$("#exp_end_date").on('change', function () {
    $(".exp_end_date_error_msg").html("");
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
                $(".update_msg").html("Updated Successfully");
                $(".update_msg").css({"color":"#06950b", "font-size":"15px"});
                $('html, body').animate({ scrollTop: 0 }, 'slow');
                getHistoryData(data);
            }
        } 
    });
});

$("#status").on('change', function () {
    var exp_start_date = $("#exp_start_date").val();
    var exp_end_date = $("#exp_end_date").val();
    if (exp_start_date == '' || exp_end_date == '') {
        if (exp_start_date == '') {
            $(".exp_start_date_error_msg").html("Please provide exp start date");
            $('#status').prop('selectedIndex',0);
        } else if (exp_end_date == '') {
            $(".exp_end_date_error_msg").html("Please provide exp end date");
            $('#status').prop('selectedIndex',0);
        } } else {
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
                        $(".update_msg").html("Updated Successfully");
                        $(".update_msg").css({"color":"#06950b", "font-size":"15px"});
                        $('html, body').animate({ scrollTop: 0 }, 'slow');
                        getHistoryData(data);
                    }
                } 
            });
        }
});

$(".changeStatus").click(function(){
    alert('hi');
});

$("#attachment").on('change', function () {
    $("#img").show();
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
                $(".update_msg").html("Updated Successfully");
                $(".update_msg").css({"color":"#06950b", "font-size":"15px"});
                $("#updated-attachment").html(attachment);
                $('html, body').animate({ scrollTop: 0 }, 'slow');
                $("#img").hide();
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
    $('#hide-title').css('display','none');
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
                "aaSorting": [],
            });
            $('#taskTable12').DataTable({
                "aaSorting": []
            });
            // $('#taskTable12').DataTable({
            //     "aaSorting": [],
            //     dom: 'Bfrtip',
            //     buttons: [
            //         'csv', 'excel'
            //     ]
            // });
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