<?php
   require_once('../config.php');
   require_once('../auth.php');
   error_reporting(0);
   ?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php if(isset($_GET['id'])) { echo "Update-Module-Inputter-Matrix"; } else { echo "Module-Inputter-Matrix"; } ?> : Suryam Group</title>
    <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo SITE_URL; ?>/basic/css/metisMenu.min.css" rel="stylesheet">
    <link href="<?php echo SITE_URL; ?>/basic/css/timeline.css" rel="stylesheet">
    <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
    <link href="<?php echo SITE_URL; ?>/basic/css/morris.css" rel="stylesheet">
    <link href="<?php echo SITE_URL; ?>/basic/css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <script src="<?php echo SITE_URL;?>/basic/js/jquery.min.js"></script>
    <script src="<?php echo SITE_URL; ?>/basic/js/bootstrap.min.js"></script>
    <!-- jQuery multiselect plugin -->
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.13/css/bootstrap-multiselect.css" />
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.13/js/bootstrap-multiselect.min.js"></script>

      <link rel="shortcut icon" href="../images/favicon.png"/>
      <script src="<?php echo SITE_URL; ?>/basic/js/clock.js" type="text/javascript"></script>
    <!-- alt -->  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Used For Auto Typing Search -->
      <script src="//cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
      <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
    <!-- Form Validation -->
      <script type="text/javascript">
        function validate(){
          var mainmodule = $("#module").val();
          var sub_module = $("#sub_module").val();
          var s_sub_module = $("#s_sub_module").val();
          var s_sub_length = $('#s_sub_module option').length;
          var iiis_sub_module = $("#3s_sub_module").val();
          var iiis_sub_length = $('#3s_sub_module option').length;
          var ivs_sub_module = $("#4s_sub_module").val();
          var ivs_sub_length = $('#4s_sub_module option').length;
          var category_a = document.querySelectorAll('[id^=add_cat]');
          var category_e = document.querySelectorAll('[id^=edit_cat]');
          var category_v = document.querySelectorAll('[id^=view_cat]');
          var category_d = document.querySelectorAll('[id^=dwnld_cat]');
          var department_a = document.querySelectorAll('[id^=add_dept]');
          var department_e = document.querySelectorAll('[id^=edit_dept]');
          var department_v = document.querySelectorAll('[id^=view_dept]');
          var department_d = document.querySelectorAll('[id^=dwnld_dept]');
          var emp_type_a = document.querySelectorAll('[id^=ad_emp_type]');
          var emp_type_e = document.querySelectorAll('[id^=edt_emp_type]');
          var emp_type_v = document.querySelectorAll('[id^=viw_emp_type]');
          var emp_type_d = document.querySelectorAll('[id^=dwld_emp_type]');
          
          // var emp_e = document.querySelectorAll('[id^=edit_emp]');
          // var emp_v = document.querySelectorAll('[id^=view_emp]');
          // var emp_d = document.querySelectorAll('[id^=dwnld_emp]');
         
          if (mainmodule == '') {
            $("#module").css("border", "2px solid #ec1313");
            $("#module").focus();
            $('#emodule').html(" Select Any Module !");
            $('#errormodule').show().delay(6000).fadeOut();
            return false;
          } else if (sub_module == '') {
            $("#sub_module").css("border", "2px solid #ec1313");
            $("#sub_module").focus();
            $('#sub_modulemsg').html(" Select Any Sub-Module !");
            $('#errorsub_module').show().delay(6000).fadeOut();
            return false;
          } else if (s_sub_module == '' && s_sub_length > 1) {
            $("#s_sub_module").css("border", "2px solid #ec1313");
            $("#s_sub_module").focus();
            $('#ssubmodulemsg').html(" Select Any Sub-Module !");
            $('#errorssubmodule').show().delay(6000).fadeOut();
            return false;
          } else if (iiis_sub_module == '' && iiis_sub_length > 1) {
            $("#3s_sub_module").css("border", "2px solid #ec1313");
            $("#3s_sub_module").focus();
            $('#3submodulemsg').html(" Select Any Sub-Module !");
            $('#error3submodule').show().delay(6000).fadeOut();
            return false;
          } else if (ivs_sub_module == '' && ivs_sub_length > 1) {
            $("#4s_sub_module").css("border", "2px solid #ec1313");
            $('#4submodulemsg').html(" Select Any Sub-Module !");
            $('#error4submodule').show().delay(6000).fadeOut();
            return false;
          }
          //alert(category_a.length);
          let a=0;e=0;v=0;d=0;
          let category_cnt=0;
          while(a<category_a.length){
            if ($(category_a[a]).val() != '') {
              //alert($(department_a[a]).val());
              category_cnt=category_cnt+1;
              if ($(department_a[a]).val() == '' && $(emp_type_a[a]).val() == '') {
              //alert("hii");
              $(department_a[a]).css("border", "2px solid #ec1313");
              $('#e' + department_a[a].id).html("Select any Depertment!");
              $('#err_' + department_a[a].id).show().delay(6000).fadeOut();
              $('#e' + emp_type_a[a].id).html("Select any Employee Type!");
              $('#err_' + emp_type_a[a].id).show().delay(6000).fadeOut();
              return false;
              }
              var j=a+1;
              var emp_a = $('#add_emp'+j).val();
              //alert('#e' + 'add_emp'+j);
              if (emp_a == null) {
              $('#add_emp'+j).css("border", "2px solid #ec1313");
              $('#e' + 'add_emp'+j).html("Select any Employee!");
              $('#err_' + 'add_emp'+j).show().delay(6000).fadeOut();
              return false;
              }
              //alert("hii");
            }
            a++;
          }
          while(e<category_e.length){
            if ($(category_e[e]).val() != '') {
              category_cnt=category_cnt+1;
              if ($(department_e[e]).val() == '' && $(emp_type_e[e]).val() == '') {
              $(department_e[e]).css("border", "2px solid #ec1313");
              $('#e' + department_e[e].id).html("Select any Depertment!");
              $('#err_' + department_e[e].id).show().delay(6000).fadeOut();
              $('#e' + emp_type_e[e].id).html("Select any Employee Type!");
              $('#err_' + emp_type_e[e].id).show().delay(6000).fadeOut();
              return false;
              }
              var k=e+1;
              var emp_e = $('#edit_emp'+k).val();
              //alert('#e' + 'edit_emp'+k);
              if (emp_e == null) {
              $('#edit_emp'+k).css("border", "2px solid #ec1313");
              $('#e' + 'edit_emp'+k).html("Select any Employee!");
              $('#err_' + 'edit_emp'+k).show().delay(6000).fadeOut();
              return false;
              }
              //alert("hii2");
            }
            e++;
          }
          while(v<category_v.length){
            if ($(category_v[v]).val() != '') {
              category_cnt=category_cnt+1;
              if ($(department_v[v]).val() == '' && $(emp_type_v[v]).val() == '') {
              $(department_v[v]).css("border", "2px solid #ec1313");
              $('#e' + department_v[v].id).html("Select any Depertment!");
              $('#err_' + department_v[v].id).show().delay(6000).fadeOut();
              $('#e' + emp_type_v[v].id).html("Select any Employee Type!");
              $('#err_' + emp_type_v[v].id).show().delay(6000).fadeOut();
              return false;
              }
              var l=v+1;
              var emp_v = $('#view_emp'+l).val();
              //alert('#e' + 'view_emp'+l);
              if (emp_v == null) {
              $('#view_emp'+l).css("border", "2px solid #ec1313");
              $('#e' + 'view_emp'+l).html("Select any Employee!");
              $('#err_' + 'view_emp'+l).show().delay(6000).fadeOut();
              return false;
              }
              //alert("hii3");
            }
            v++;
          }
          while(d<category_d.length){
            if ($(category_d[d]).val() != '') {
              category_cnt=category_cnt+1;
              if ($(department_d[d]).val() == '' && $(emp_type_d[d]).val() == '') {
              $(department_d[d]).css("border", "2px solid #ec1313");
              $('#e' + department_d[d].id).html("Select any Depertment!");
              $('#err_' + department_d[d].id).show().delay(6000).fadeOut();
              $('#e' + emp_type_d[d].id).html("Select any Employee Type!");
              $('#err_' + emp_type_d[d].id).show().delay(6000).fadeOut();
              return false;
              }
              var m=d+1;
              var emp_d = $('#dwnld_emp'+m).val();
              //alert('#e' + 'edit_emp'+m);
              if (emp_d == null) {
              $('#dwnld_emp'+m).css("border", "2px solid #ec1313");
              $('#e' + 'dwnld_emp'+m).html("Select any Employee!");
              $('#err_' + 'dwnld_emp'+m).show().delay(6000).fadeOut();
              return false;
              }
              //alert("hii4");
            }
            d++;
          }
          if(category_cnt==0){
            alert("Please enter any of these category");
            return false;
          }
          
          $.ajax({
            url: "inputter_submit.php",
            data : $('#form').serialize(),
            type: 'POST',
            success: function(response) {
              alert(response);
              window.location="inputter_matrix.php?msg=" + response ;
            }
          });
        }

       
      </script>
    <!-- Module Get sub -->
      <script type="text/javascript">       
        $(document).ready(function(){
          startclock ();
          $('.js-example-basic-multiple').select2();
          $('.multiselect').select2();
          $('#module,#sub_module,#s_sub_module,#3s_sub_module,#4s_sub_module').select2();
          $("#module").on('change', function() {      // Using Module name get <<  sub-menu_name  >>
            var module = $(this).val();
            $.ajax({
              url: "apprsub_module_data.php",
              data: {
                module: module,parameter:"module"
              },
              type: 'POST',
              success: function(data) {
                if(data == 1){
                  $("#sub_module").html("<option value=''>---Sub Module Not Available---</option>");
                }else{
                  $('#sub_module').html(data);
                }
              }
            });
          });
        // Using Module name get <<  sub-sub-menu_name  >>
          $("#sub_module").on('change', function() {
            var module = $("#module").val();
            var submodule = $(this).val();
            if (submodule != '0') {
              $.ajax({
                url: "apprsub_module_data.php",
                data: { module : module,submodule: submodule,parameter:"submodule" },
                type: 'POST',
                success: function(data) {
                  if(data == 1){
                    $("#ssubmodule").hide();
                  }else{
                    $("#ssubmodule").show();
                    $('#s_sub_module').html(data);
                  }
                }
              });
            } else {
              $("#s_sub_module").hide();
            }
          });
        // Using Module name get <<  sub-sub-sub-menu_name  >>
          $("#s_sub_module").on('change', function() {
            var module = $("#module").val();
            var submodule = $("#sub_module").val();
            var s_sub_module = $(this).val();
            if (s_sub_module != '0') {
              $.ajax({
                url: "apprsub_module_data.php",
                data: { s_sub_module: s_sub_module,module : module,submodule: submodule,parameter:"subsubmodule" },
                type: 'POST',
                success: function(data) {
                  if(data == 1){
                    $("#3submodule").hide();
                  }else{
                    $("#3submodule").show();
                    $('#3s_sub_module').html(data);
                  }
                }
              });
            }else {
              $("#3s_sub_module").hide();
            }
          });
        // Using Module name get <<  sub-sub-sub-sub-menu_name  >>
          $("#3s_sub_module").on('change', function() {
            var module = $("#module").val();
            var submodule = $("#sub_module").val();
            var s_sub_module = $("#3s_sub_module").val();
            var sss_sub_module = $(this).val();
            if (sss_sub_module != '0') {
              $.ajax({
                url: "sub_module_data.php",
                data: {sss_sub_module: sss_sub_module,s_sub_module: s_sub_module,module : module,submodule: submodule,parameter:"subsubsubmodule" },
                type: 'POST',
                success: function(data) {
                  if(data == 1){
                    $("#4submodule").hide();
                  }else{
                    $("#4submodule").show();
                    $('#4s_sub_module').html(data);
                    $("#others_name").hide();
                  }
                }
              });
            } else {
              $("#4submodule").hide();
            }
          });
        });
      </script>
    <!-- Get Emp -->
      <script type="text/javascript">
        // Add
          function GetAddCatg(add_cat_val,get_hid) {
            //alert(get_hid);
            $.ajax({
              url:"get_inputter_dept_emp.php",
              data:{add_cat_val:add_cat_val,get_hid:get_hid},
              type: 'POST',
              success: function (data) {
                var sd = $.trim(data);
                $('#ad_dept_emp'+get_hid).html(sd);
              }
            });
          }

          function GetEditCatg(edit_cat_val,get_hid) {
            //alert(get_hid);
            $.ajax({
              url:"get_inputter_dept_emp.php",
              data:{edit_cat_val:edit_cat_val,get_hid:get_hid},
              type: 'POST',
              success: function (data) {
                var sd = $.trim(data);
                $('#ed_dept_emp'+get_hid).html(sd);
              }
            });
          }

          function GetViewCatg(view_cat_val,get_hid) {
            //alert(get_hid);
            $.ajax({
              url:"get_inputter_dept_emp.php",
              data:{view_cat_val:view_cat_val,get_hid:get_hid},
              type: 'POST',
              success: function (data) {
                var sd = $.trim(data);
                $('#vw_dept_emp'+get_hid).html(sd);
              }
            });
          }

          function GetDownloadCatg(dwnld_cat_val,get_hid) {
            //alert(get_hid);
            $.ajax({
              url:"get_inputter_dept_emp.php",
              data:{dwnld_cat_val:dwnld_cat_val,get_hid:get_hid},
              type: 'POST',
              success: function (data) {
                var sd = $.trim(data);
                $('#dwn_dept_emp'+get_hid).html(sd);
              }
            });
          }

          function GetEmployee(dept,get_hid,form_type){
            if(dept != '' && dept!="Office" && dept!="Site"){
              //alert(form_type);
              $.ajax({
                url:"get_inputter_emp.php",
                data:{s_id:dept,get_hid:get_hid,form_type:form_type},
                type:'POST',
                success:function(data) {
                  var sd = $.trim(data);
                  if(form_type=="add_emp"){
                  $('#a_emp'+get_hid).html(sd);
                  }else if(form_type=="edit_emp"){
                  $("#e_emp"+get_hid).html(sd);
                  }else if(form_type=="view_emp"){
                  $("#v_emp"+get_hid).html(sd);
                  }else if(form_type=="dwnld_emp"){
                  $("#d_emp"+get_hid).html(sd);
                  }
                }
              });
            }else if(dept != '' && dept=="Office"){
              
              $.ajax({
                url:"get_inputter_emp.php",
                data:{office:dept,get_hid:get_hid,form_type:form_type},
                type:'POST',
                success:function(data) {
                  var sd = $.trim(data);
                  if(form_type=="add_emp"){
                  $('#a_emp'+get_hid).html(sd);
                  }else if(form_type=="edit_emp"){
                  $("#e_emp"+get_hid).html(sd);
                  }else if(form_type=="view_emp"){
                  $("#v_emp"+get_hid).html(sd);
                  }else if(form_type=="dwnld_emp"){
                  $("#d_emp"+get_hid).html(sd);
                  }
                }
              });
            }
            else if(dept != '' && dept=="Site"){
              //alert(form_type);
              $.ajax({
                url:"get_inputter_emp.php",
                data:{site:dept,get_hid:get_hid,form_type:form_type},
                type:'POST',
                success:function(data) {
                  var sd = $.trim(data);
                  if(form_type=="add_emp"){
                  $('#a_emp'+get_hid).html(sd);
                  }else if(form_type=="edit_emp"){
                  $("#e_emp"+get_hid).html(sd);
                  }else if(form_type=="view_emp"){
                  $("#v_emp"+get_hid).html(sd);
                  }else if(form_type=="dwnld_emp"){
                  $("#d_emp"+get_hid).html(sd);
                  }
                }
              });
            }
          }
          val1="";
          
          function Chkadd_duplicate_emp(val,slno){
          var vlength=val.length;
          //alert(vlength);
          var add_cat=$("#add_cat"+slno).val();
          if(add_cat=="Department"){
          var add_dept=$("#add_dept"+slno).val();
          var dept=add_dept;
          var r_type=1
          }else{
          var add_emp_type=$("#ad_emp_type"+slno).val();
          var dept=add_emp_type;
            if(dept=="Office"){
            var r_type=2;
            }else{
            var r_type=3; 
            }
          }
          if(vlength==0 && r_type!=2 && r_type!=3){
            $.ajax({
              url:"get_inputter_emp.php",
              data:{s_id:dept,get_hid:slno,form_type:'add_emp'},
              type:'POST',
              success:function(data) {
              var sd = $.trim(data);
              $("#a_emp"+slno).html(sd);
              }
            });
          }else if(vlength==0 && r_type==2){
            $.ajax({
              url:"get_inputter_emp.php",
              data:{office:dept,get_hid:slno,form_type:'add_emp'},
              type:'POST',
              success:function(data) {
              var sd = $.trim(data);
              $("#a_emp"+slno).html(sd);
              }
            });
          }else if(vlength==0 && r_type==3){
            $.ajax({
              url:"get_inputter_emp.php",
              data:{site:dept,get_hid:slno,form_type:'add_emp'},
              type:'POST',
              success:function(data) {
              var sd = $.trim(data);
              $("#a_emp"+slno).html(sd);
              }
            });
          }else{
          var m_arr=[];
          var val1=$("#add_emp"+slno).val();
          $('select[name^="add_emp"]').each(function() { 
            var emp_ids=$(this).val();
            //alert(emp_ids);
            if(emp_ids!="null" && emp_ids!="all"){
            m_arr = m_arr.concat(emp_ids);
            }
          });
          //alert(m_arr);
          var uniq_arr = squash(m_arr);
          var len1=uniq_arr.length;
          var len2=m_arr.length;
          
          if(len1<len2){
            alert("Employee is Duplicate!")
            $("#add_emp"+slno).val("").change();
          }
          else{
            if(val1.includes("all")){
              //alert(dept);
              if(r_type!=2 && r_type!=3){
                $.ajax({
                  url:"get_inputter_emp.php",
                  data:{s_id:dept,val1:val1,dis_or_en:'disable',get_hid:slno,form_type:'add_emp'},
                  type:'POST',
                  success:function(data) {
                  var sd = $.trim(data);
                  $("#a_emp"+slno).html(sd);
                  }
                });
              }else if(r_type==2){
                $.ajax({
                  url:"get_inputter_emp.php",
                  data:{office:dept,val1:val1,dis_or_en:'disable',get_hid:slno,form_type:'add_emp'},
                  type:'POST',
                  success:function(data) {
                  var sd = $.trim(data);
                  $("#a_emp"+slno).html(sd);
                  }
                });
              }else if(r_type==3){
                $.ajax({
                  url:"get_inputter_emp.php",
                  data:{site:dept,val1:val1,dis_or_en:'disable',get_hid:slno,form_type:'add_emp'},
                  type:'POST',
                  success:function(data) {
                  var sd = $.trim(data);
                  $("#a_emp"+slno).html(sd);
                  }
                });
              }
            }
          }
        }
        }

        function Chkedit_duplicate_emp(val,slno){
          var vlength=val.length;
          //alert(vlength);
          var edit_cat=$("#edit_cat"+slno).val();
          if(edit_cat=="Department"){
          var edit_dept=$("#edit_dept"+slno).val();
          var dept=edit_dept;
          var r_type=1
          }else{
          var edit_emp_type=$("#edt_emp_type"+slno).val();
          var dept=edit_emp_type;
            if(dept=="Office"){
            var r_type=2;
            }else{
            var r_type=3; 
            }
          }
          if(vlength==0 && r_type!=2 && r_type!=3){
            $.ajax({
              url:"get_inputter_emp.php",
              data:{s_id:dept,get_hid:slno,form_type:'edit_emp'},
              type:'POST',
              success:function(data) {
              var sd = $.trim(data);
              $("#e_emp"+slno).html(sd);
              }
            });
          
          }else if(vlength==0 && r_type==2){
            $.ajax({
              url:"get_inputter_emp.php",
              data:{office:dept,get_hid:slno,form_type:'edit_emp'},
              type:'POST',
              success:function(data) {
              var sd = $.trim(data);
              $("#e_emp"+slno).html(sd);
              }
            });
          }else if(vlength==0 && r_type==3){
            $.ajax({
              url:"get_inputter_emp.php",
              data:{site:dept,get_hid:slno,form_type:'edit_emp'},
              type:'POST',
              success:function(data) {
              var sd = $.trim(data);
              $("#e_emp"+slno).html(sd);
              }
            });
          }else{
          var m_arr=[];
          var val1=$("#edit_emp"+slno).val();
          $('select[name^="edit_emp"]').each(function() { 
            var emp_ids=$(this).val();
            if(emp_ids!="null" && emp_ids!="all"){
            m_arr = m_arr.concat(emp_ids);
            }
          });
          //alert(m_arr);
          var uniq_arr = squash(m_arr);
          var len1=uniq_arr.length;
          var len2=m_arr.length;
          
          if(len1<len2){
            alert("Employee is Duplicate!")
            $("#edit_emp"+slno).val("").change();
          }
          else{
            if(val1.includes("all")){
              //alert(dept);
              if(r_type!=2 && r_type!=3){
                //alert(dept);
                //alert(r_type);
                $.ajax({
                  url:"get_inputter_emp.php",
                  data:{s_id:dept,val1:val1,dis_or_en:'disable',get_hid:slno,form_type:'edit_emp'},
                  type:'POST',
                  success:function(data) {
                  var sd = $.trim(data);
                  $("#e_emp"+slno).html(sd);
                  }
                });
              }else if(r_type==2){
                //alert(dept);
                //alert(r_type);
                $.ajax({
                  url:"get_inputter_emp.php",
                  data:{office:dept,val1:val1,dis_or_en:'disable',get_hid:slno,form_type:'edit_emp'},
                  type:'POST',
                  success:function(data) {
                  var sd = $.trim(data);
                  $("#e_emp"+slno).html(sd);
                  }
                });
              }else if(r_type==3){
                $.ajax({
                  url:"get_inputter_emp.php",
                  data:{site:dept,val1:val1,dis_or_en:'disable',get_hid:slno,form_type:'edit_emp'},
                  type:'POST',
                  success:function(data) {
                  var sd = $.trim(data);
                  $("#e_emp"+slno).html(sd);
                  }
                });
              }
            }
          }
        }
        }

        function Chkview_duplicate_emp(val,slno){
          var vlength=val.length;
          //alert(vlength);
          var view_cat=$("#view_cat"+slno).val();
          if(view_cat=="Department"){
          var view_dept=$("#view_dept"+slno).val();
          var dept=view_dept;
          var r_type=1
          }else{
          var view_emp_type=$("#viw_emp_type"+slno).val();
          var dept=view_emp_type;
            if(dept=="Office"){
            var r_type=2;
            }else{
            var r_type=3; 
            }
          }
          if(vlength==0 && r_type!=2 && r_type!=3){
            $.ajax({
              url:"get_inputter_emp.php",
              data:{s_id:dept,get_hid:slno,form_type:'view_emp'},
              type:'POST',
              success:function(data) {
              var sd = $.trim(data);
              $("#v_emp"+slno).html(sd);
              }
            });
          
          }else if(vlength==0 && r_type==2){
            $.ajax({
              url:"get_inputter_emp.php",
              data:{office:dept,get_hid:slno,form_type:'view_emp'},
              type:'POST',
              success:function(data) {
              var sd = $.trim(data);
              $("#v_emp"+slno).html(sd);
              }
            });
          }else if(vlength==0 && r_type==3){
            $.ajax({
              url:"get_inputter_emp.php",
              data:{site:dept,get_hid:slno,form_type:'view_emp'},
              type:'POST',
              success:function(data) {
              var sd = $.trim(data);
              $("#v_emp"+slno).html(sd);
              }
            });
          }else{
          var m_arr=[];
          var val1=$("#view_emp"+slno).val();
          $('select[name^="view_emp"]').each(function() { 
            var emp_ids=$(this).val();
            if(emp_ids!="null" && emp_ids!="all"){
            m_arr = m_arr.concat(emp_ids);
            }
          });
          //alert(m_arr);
          var uniq_arr = squash(m_arr);
          var len1=uniq_arr.length;
          var len2=m_arr.length;
          
          if(len1<len2){
            alert("Employee is Duplicate!")
            $("#view_emp"+slno).val("").change();
          }
          else{
            if(val1.includes("all")){
              //alert(dept);
              if(r_type!=2 && r_type!=3){
                //alert(dept);
                //alert(r_type);
                $.ajax({
                  url:"get_inputter_emp.php",
                  data:{s_id:dept,val1:val1,dis_or_en:'disable',get_hid:slno,form_type:'view_emp'},
                  type:'POST',
                  success:function(data) {
                  var sd = $.trim(data);
                  $("#v_emp"+slno).html(sd);
                  }
                });
              }else if(r_type==2){
                // alert(dept);
                // alert(r_type);
                $.ajax({
                  url:"get_inputter_emp.php",
                  data:{office:dept,val1:val1,dis_or_en:'disable',get_hid:slno,form_type:'view_emp'},
                  type:'POST',
                  success:function(data) {
                  var sd = $.trim(data);
                  $("#v_emp"+slno).html(sd);
                  }
                });
              }else if(r_type==3){
                // alert(dept);
                // alert(r_type);
                $.ajax({
                  url:"get_inputter_emp.php",
                  data:{site:dept,val1:val1,dis_or_en:'disable',get_hid:slno,form_type:'view_emp'},
                  type:'POST',
                  success:function(data) {
                  var sd = $.trim(data);
                  $("#v_emp"+slno).html(sd);
                  }
                });
              }
            }
          }
        }
        }

        function Chkdwnld_duplicate_emp(val,slno){
          var vlength=val.length;
          //alert(vlength);
          var dwnld_cat=$("#dwnld_cat"+slno).val();
          if(dwnld_cat=="Department"){
          var dwnld_dept=$("#dwnld_dept"+slno).val();
          var dept=dwnld_dept;
          var r_type=1
          }else{
          var dwld_emp_type=$("#dwld_emp_type"+slno).val();
          var dept=dwld_emp_type;
            if(dept=="Office"){
            var r_type=2;
            }else{
            var r_type=3; 
            }
          }
          if(vlength==0 && r_type!=2 && r_type!=3){
            $.ajax({
              url:"get_inputter_emp.php",
              data:{s_id:dept,get_hid:slno,form_type:'dwnld_emp'},
              type:'POST',
              success:function(data) {
              var sd = $.trim(data);
              $("#d_emp"+slno).html(sd);
              }
            });
          
          }else if(vlength==0 && r_type==2){
            $.ajax({
              url:"get_inputter_emp.php",
              data:{office:dept,get_hid:slno,form_type:'dwnld_emp'},
              type:'POST',
              success:function(data) {
              var sd = $.trim(data);
              $("#d_emp"+slno).html(sd);
              }
            });
          }else if(vlength==0 && r_type==3){
            $.ajax({
              url:"get_inputter_emp.php",
              data:{site:dept,get_hid:slno,form_type:'dwnld_emp'},
              type:'POST',
              success:function(data) {
              var sd = $.trim(data);
              $("#d_emp"+slno).html(sd);
              }
            });
          }else{
          var m_arr=[];
          var val1=$("#dwnld_emp"+slno).val();
          $('select[name^="dwnld_emp"]').each(function() { 
            var emp_ids=$(this).val();
            if(emp_ids!="null" && emp_ids!="all"){
            m_arr = m_arr.concat(emp_ids);
            }
          });
          //alert(m_arr);
          var uniq_arr = squash(m_arr);
          var len1=uniq_arr.length;
          var len2=m_arr.length;
          
          if(len1<len2){
            alert("Employee is Duplicate!")
            $("#dwnld_emp"+slno).val("").change();
          }
          else{
            if(val1.includes("all")){
              //alert(dept);
              if(r_type!=2 && r_type!=3){
                //alert(dept);
                //alert(r_type);
                $.ajax({
                  url:"get_inputter_emp.php",
                  data:{s_id:dept,val1:val1,dis_or_en:'disable',get_hid:slno,form_type:'dwnld_emp'},
                  type:'POST',
                  success:function(data) {
                  var sd = $.trim(data);
                  $("#d_emp"+slno).html(sd);
                  }
                });
              }else if(r_type==2){
                //alert(dept);
                //alert(r_type);
                $.ajax({
                  url:"get_inputter_emp.php",
                  data:{office:dept,val1:val1,dis_or_en:'disable',get_hid:slno,form_type:'dwnld_emp'},
                  type:'POST',
                  success:function(data) {
                  var sd = $.trim(data);
                  $("#d_emp"+slno).html(sd);
                  }
                });
              }else if(r_type==3){
                $.ajax({
                  url:"get_inputter_emp.php",
                  data:{site:dept,val1:val1,dis_or_en:'disable',get_hid:slno,form_type:'dwnld_emp'},
                  type:'POST',
                  success:function(data) {
                  var sd = $.trim(data);
                  $("#d_emp"+slno).html(sd);
                  }
                });
              }
            }
          }
        }
        }
        function squash(arr){
            var tmp = [];
            for(var i = 0; i < arr.length; i++){
                if(tmp.indexOf(arr[i]) == -1){
                tmp.push(arr[i]);
                }
            }
            return tmp;
        }
        
      </script>
  </head>
  <body>
    <div id="wrapper">
      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
        <?php require_once('../header.php'); // include Header Portion ?>
        <?php require_once('../menu.php');  // include Menu Portion ?>
      </nav>
      <div id="page-wrapper">
        <section class="top-sec">
          <div class="row">  <!-- Row header -->
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
              <div class="alert-success table-responsive">
                <div class="col-lg-5 col-md-5 col-sm-5 col-xs-8">
                  <h4>Implementation of Module Inputter Matrix</h4>
                </div>
                <div class="col-lg-7 col-md-7 col-sm-7 col-xs-4 mt-5 text-right">
                  <a onClick='javascript:location.href="inputter_matrix.php"' class="btn btn-warning btn-xs">Back</a>
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <h5 class="fw-bolder border-bottom text-info">Module Details</h5>
              <!-- Alert -->
                <?php if (isset($_GET['msg'])){ ?>
                  <script>
                    swal.fire({
                      title: "Already Exist",
                      text: "You clicked the button!",
                      icon: "error"
                    });
                  </script>
                <?php } ?>
                <!-- Dup.error Alert -->
                <?php if (isset($_GET['error'])){ ?>
                  <script>
                    document.addEventListener('DOMContentLoaded', function() {
                      const status = "<?php echo $_GET['error']; ?>";
                      if (status) {
                        swal.fire({
                          title: "Duplicate Inputter Not Allowed!",
                          text: "Same inputter can not be assigned for multiple section",
                          icon: "error"
                        }).then(function() { // remove_msg_confirm
                          window.location.href = window.location.href.split('?')[0];
                        });
                      }
                    });
                  </script>
                <?php } ?>
              <form name="form" method="post" class="forms-sample" id="form">
                <div class="form-row">
                  <!-- module -->
                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                      <div class="form-group">
                          <label for="module">Select Module</label>
                          <select class="form-control" name="module" id="module">
                            <option value="">--Select--</option>
                            <?php
                              $module1 = mysqli_query($con,"SELECT * FROM master_menu WHERE parent_id = '0' AND active_status = '1' AND is_approval = '1' ORDER BY menu_nme");
                              while ($rowmodule = mysqli_fetch_object($module1)) {
                                echo "<option value='" . $rowmodule->id ."'>" .$rowmodule->menu_nme."</option>";
                              }
                            ?>
                          </select>
                          <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 my-1" id="errormodule" style="display:none;" align="center">
                            <strong class="text-danger" id="emodule"></strong>
                          </div>
                      </div>
                    </div>
                  <!-- sub_module -->
                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                      <div class="form-group">
                        <label for="sub_module">Select Next Module</label>
                        <select class="form-control" name="sub_module" id="sub_module">
                          <option value="">--Select--</option>
                        </select>
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 my-1" id="errorsub_module" style="display:none;" align="center">
                          <strong class="text-danger" id="sub_modulemsg"></strong>
                        </div>
                      </div>
                    </div>
                  <!-- 2s_sub_module -->
                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" style="display:none;" id="ssubmodule">
                      <div class="form-group">
                        <label for="s_sub_module">Select Sub Sub Module</label>
                        <select class="form-control" name="s_sub_module" id="s_sub_module">
                          <option value="">--Select--</option>
                        </select>
                        <div class="col-md-12" id="errorssubmodule" style="display:none;" align="center">
                          <strong class="text-danger" id="ssubmodulemsg"></strong>
                        </div>
                      </div>
                    </div>
                  <!-- 3s_sub_module -->
                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" style="display:none;" id="3submodule">
                      <div class="form-group">
                        <label for="pname">Select Next Sub Module</label>
                        <select class="form-control" name="3s_sub_module" id="3s_sub_module" >
                          <option value="">---Select---</option>
                        </select>
                        <div class="col-md-12" id="error3submodule" style="display:none;" align="center">
                          <strong class="text-danger" id="3submodulemsg"></strong>
                        </div>
                      </div>
                    </div>
                  <!-- 4s_sub_module -->
                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" style="display:none;" id="4submodule">
                      <div class="form-group">
                        <label for="pname">Select Next Sub Module</label>
                        <select class="form-control" name="4s_sub_module" id="4s_sub_module" >
                          <option value="">--Select--</option>
                        </select>
                        <div class="col-md-12" id="error4submodule" style="display:none;" align="center">
                          <strong  class="text-danger" id="4submodulemsg"></strong>
                        </div>
                      </div>
                    </div>
                </div>
                <div class="form-row" id="section">
                  <!-- ADD Section -->
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2 p-1" id="add_append" style="border: 3px double #1f5d4b; border-radius: 8px;">
                      <h6 class="fw-bolder text-info m-0">ADD</h6>
                      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="form-group">
                          <input type="hidden" class="form-control add_label" value="Add" name="label" id="label" readonly>
                        </div>
                      </div> 

                      <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11 mb-2 pt-1 p-0" id="add_section"> <p id="demo"></p>
                        <!-- Category -->
                          <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                            <div class="form-group">
                              
                              <label for="add_cat">Category</label>
                              <input type="hidden" name="get_hid[]" id="get_hid" value="1">
                              <select class="form-control add_cat" name="add_cat[]" id="add_cat1" onchange="GetAddCatg(this.value,1)">
                                  <option value="">--- Select Category ---</option>
                                  <option value="Department">Department</option>
                                  <option value="Employee">Employee</option>
                              </select>
                              <div class="col-md-12" id="err_add_cat1" style="display:none;" align="center">
                                  <strong class="text-danger" id="eadd_cat1"></strong>
                              </div>
                            </div>
                          </div>
                        <!-- Department Or Employee Type -->
                          <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" id="ad_dept_emp1">
                            
                          </div>
                        <!-- Employee -->
                          <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" id="a_emp1">
                            
                          </div>

                      </div>
                      <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1 p-0" id="">
                        <div class="form-group text-right">
                          <label>Add More</label><br>
                          <button type="button" name="add" id="add" class="btn btn-primary" ><strong>+</strong></button>
                        </div>
                      </div>
                    </div>
                  <!-- EDIT Section -->
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2 p-1" id="edit_append" style="border: 3px double #1f5d4b; border-radius: 8px;">
                      <h6 class="fw-bolder text-info m-0">EDIT</h6>
                      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="form-group">
                          <input type="hidden" class="form-control edit_label" value="Edit" name="e_label" id="e_label" readonly>
                        </div>
                      </div> 
                      <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11 mb-2 pt-1 p-0" id="edit_section"> 
                        <!-- Category -->
                          <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                            <div class="form-group">
                              <label for="edit_cat">Category</label>
                              <input type="hidden" name="edit_hid[]" id="edit_hid" value="1">
                              <select class="form-control edit_cat" name="edit_cat[]" id="edit_cat1" onchange="GetEditCatg(this.value,1)">
                                  <option value="">--- Select Category ---</option>
                                  <option value="Department">Department</option>
                                  <option value="Employee">Employee</option>
                              </select>
                              <div class="col-md-12" id="err_edit_cat1" style="display:none;" align="center">
                                  <strong class="text-danger" id="eedit_cat1"></strong>
                              </div>
                            </div>
                          </div>
                          <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" id="ed_dept_emp1">
                          </div>
                          <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" id="e_emp1">
                          </div>
                      </div>
                      <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1 p-0" id="">
                        <div class="form-group text-right">
                          <label>Add More</label><br>
                          <button type="button" name="edit" id="edit" class="btn btn-primary" ><strong>+</strong></button>
                        </div>
                      </div>
                    </div>
                  <!-- VIEW Section -->
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2 p-1" id="view_append" style="border: 3px double #1f5d4b; border-radius: 8px;">
                      <h6 class="fw-bolder text-info m-0">VIEW</h6>
                      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="form-group">
                          <input type="hidden" class="form-control view_label" value="View" name="v_label" id="V_label" readonly>
                        </div>
                      </div> 
                      <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11 mb-2 pt-1 p-0" id="view_section"> 
                        <!-- Category -->
                          <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                            <div class="form-group">
                              <label for="view_cat">Category</label>
                              <input type="hidden" name="view_hid[]" id="view_hid" value="1">
                              <select class="form-control view_cat" name="view_cat[]" id="view_cat1" onchange="GetViewCatg(this.value,1)">
                                  <option value="">--- Select Category ---</option>
                                  <option value="Department">Department</option>
                                  <option value="Employee">Employee</option>
                              </select>
                              <div class="col-md-12" id="err_view_cat1" style="display:none;" align="center">
                                  <strong class="text-danger" id="eview_cat1"></strong>
                              </div>
                            </div>
                          </div>
                        <!-- Department -->
                          <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" id="vw_dept_emp1" >
                            
                          </div>
                        <!-- Employee Type -->
                          
                        <!-- Employee -->
                          <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" id="v_emp1">
                            
                          </div>
                      </div>
                      <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1 p-0" id="">
                        <div class="form-group text-right">
                          <label>Add More</label><br>
                          <button type="button" name="view" id="view" class="btn btn-primary" ><strong>+</strong></button>
                        </div>
                      </div>
                    </div>
                  <!-- DOWNLOAD Section -->
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2 p-1" id="dwnld_append" style="border: 3px double #1f5d4b; border-radius: 8px;">
                      <h6 class="fw-bolder text-info m-0">DOWNLOAD</h6>
                      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="form-group">
                          <input type="hidden" class="form-control dwnld_label" value="Download" name="d_label" id="d_label" readonly>
                        </div>
                      </div> 
                      <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11 mb-2 pt-1 p-0" id="dwnld_section"> 
                        <!-- Category -->
                          <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                            <div class="form-group">
                              <label for="dwnld_cat">Category</label>
                              <input type="hidden" name="dwnld_hid[]" id="dwnld_hid" value="1">
                              <select class="form-control dwnld_cat" name="dwnld_cat[]" id="dwnld_cat1" onchange="GetDownloadCatg(this.value,1)">
                                  <option value="">--- Select Category ---</option>
                                  <option value="Department">Department</option>
                                  <option value="Employee">Employee</option>
                              </select>
                              <div class="col-md-12" id="err_dwnld_cat1" style="display:none;" align="center">
                                  <strong class="text-danger" id="edwnld_cat1"></strong>
                              </div>
                            </div>
                          </div>
                        <!-- Department -->
                          <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" id="dwn_dept_emp1">
                            
                          </div>
                        <!-- Employee Type -->
                          
                        <!-- Employee -->
                          <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" id="d_emp1">
                            
                          </div>
                      </div>
                      <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1 p-0" id="">
                        <div class="form-group text-right">
                          <label>Add More</label><br>
                          <button type="button" name="dwnld" id="dwnld" class="btn btn-primary" ><strong>+</strong></button>
                        </div>
                      </div>
                    </div>
                </div>
                <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-right">
                    <button type="button" name="submit_button" id="submit_button" class="btn btn-success btn-sm" onclick="validate()">SUBMIT</button>
                    <a href="inputter_matrix_form.php" class="btn btn-info btn-sm">RESET</a>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </section>
      </div>      <!-- //.page-wrapper -->
      <?php require_once('../footer.php'); ?>
    </div>        <!-- //.wrapper -->
    <script src="<?php echo SITE_URL; ?>/basic/js/metisMenu.min.js"></script>
    <script src="<?php echo SITE_URL; ?>/basic/js/startmin.js"></script>
  </body>
  <!-- Append field -->
    <script type="text/javascript"> //ad
      $(document).ready(function() {
        //initializeSelect2();
        var wrapper = $('#add_section');
        var add_button1 = $("#add");
        var x = 2;
        var y = 2;
        $(add_button1).click(function(e) { 
          $(wrapper).append(`
            <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11 mb-2 pt-1 p-0" id="add_append"> 
              <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label for="add_cat`+x+`">Category</label>
                  <input type="hidden" name="get_hid[]" id="get_hid" value="`+x+`">
                  <select class="form-control add_cat" name="add_cat[]" id="add_cat`+x+`" onchange="GetAddCatg(this.value,`+x+`)">
                    <option value="">--- Select Category ---</option>
                    <option value="Department">Department</option>
                    <option value="Employee">Employee</option>
                  </select>
                  <div class="col-md-12" id="err_add_cat`+x+`" style="display:none;" align="center">
                    <strong class="text-danger" id="eadd_cat`+x+`"></strong>
                  </div>
                </div>
              </div>
              <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" id="ad_dept_emp`+x+`" >
                
              </div>
              <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" id="a_emp`+x+`">
                
              </div>           
              <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1" id="">
                <div class="form-group text-center">
                    <label>Remove</label><br>
                    <button class="btn btn-danger ml-1 remove1" id="`+x+`"><strong>X</strong></button>
                </div>
              </div>
            </div>`
          );
          
          x++;
        });
          $(wrapper).on("click", ".remove1", function(e) {
            $(this).closest('#add_append').remove();
            x--;
        });
        
      });
    </script>
    <script type="text/javascript"> //ed
      
      $(document).ready(function() {
        //EditSelect2();
        var wrapper = $('#edit_section');
        var edit_button1 = $("#edit");
        var x = 2;
        var y = 2;
        $(edit_button1).click(function(e) {
          $(wrapper).append(`
            <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11 mb-2 pt-1 p-0" id="edit_append"> 
              <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label for="edit_cat`+x+`">Category</label>
                  <input type="hidden" name="edit_hid[]" id="edit_hid" value="`+x+`">
                  <select class="form-control edit_cat" name="edit_cat[]" id="edit_cat`+x+`" onchange="GetEditCatg(this.value,`+x+`)">
                      <option value="">--- Select Category ---</option>
                      <option value="Department">Department</option>
                      <option value="Employee">Employee</option>
                  </select>
                  <div class="col-md-12" id="err_edit_cat`+x+`" style="display:none;" align="center">
                      <strong class="text-danger" id="eedit_cat`+x+`"></strong>
                  </div>
                </div>
              </div>
              <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" id="ed_dept_emp`+x+`">
                
              </div>
              
              <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" id="e_emp`+x+`">
                
              </div>
              <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1" id="">
                <div class="form-group text-center">
                    <label>Remove</label><br>
                    <button class="btn btn-danger ml-1 e_remove1" id="`+x+`"><strong>X</strong></button>
                </div>
              </div>
            </div>`
          );
          
          x++;
        });
        $(wrapper).on("click", ".e_remove1", function(e) {
          $(this).closest('#edit_append').remove();
          x--;
        });
       
      });
    </script>
    <script type="text/javascript"> //vw
      
      $(document).ready(function() {
        //ViewSelect2();
        var wrapper = $('#view_section');
        var view_button1 = $("#view");
        var x = 2;
        var y = 2;
        $(view_button1).click(function(e) {
          $(wrapper).append(`
            <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11 mb-2 pt-1 p-0" id="view_append"> 
              <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label for="view_cat`+x+`">Category</label>
                  <input type="hidden" name="view_hid[]" id="view_hid" value="`+x+`">
                  <select class="form-control view_cat" name="view_cat[]" id="view_cat`+x+`" onchange="GetViewCatg(this.value,`+x+`)">
                      <option value="">--- Select Category ---</option>
                      <option value="Department">Department</option>
                      <option value="Employee">Employee</option>
                  </select>
                  <div class="col-md-12" id="err_view_cat`+x+`" style="display:none;" align="center">
                      <strong class="text-danger" id="eview_cat`+x+`"></strong>
                  </div>
                </div>
              </div>
              <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" id="vw_dept_emp`+x+`" >
                
              </div>
              
              <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" id="v_emp`+x+`">
                
              </div>
              <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1" id="">
                <div class="form-group text-center">
                    <label>Remove</label><br>
                    <button class="btn btn-danger ml-1 v_remove1" id="`+x+`"><strong>X</strong></button>
                </div>
              </div>
            </div>`
          );
          x++;
        });
          $(wrapper).on("click", ".v_remove1", function(e) {
            $(this).closest('#view_append').remove();
            x--;
        });
        
      });
    </script>
    <script type="text/javascript"> //dw
      
      $(document).ready(function() {
        
        var wrapper = $('#dwnld_section');
        var dwnld_button1 = $("#dwnld");
        var x = 2;
        var y = 2;
        $(dwnld_button1).click(function(e) {
          $(wrapper).append(`
            <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11 mb-2 pt-1 p-0" id="dwnld_append"> 
              <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label for="dwnld_cat`+x+`">Category</label>
                  <input type="hidden" name="dwnld_hid[]" id="dwnld_hid" value="`+x+`">
                  <select class="form-control dwnld_cat" name="dwnld_cat[]" id="dwnld_cat`+x+`" onchange="GetDownloadCatg(this.value,`+x+`)">
                      <option value="">--- Select Category ---</option>
                      <option value="Department">Department</option>
                      <option value="Employee">Employee</option>
                  </select>
                  <div class="col-md-12" id="err_dwnld_cat`+x+`" style="display:none;" align="center">
                      <strong class="text-danger" id="edwnld_cat`+x+`"></strong>
                  </div>
                </div>
              </div>
              <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" id="dwn_dept_emp`+x+`" >
                
              </div>
              
              <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" id="d_emp`+x+`">
               
              </div>
              <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1" id="">
                <div class="form-group text-center">
                    <label>Remove</label><br>
                    <button class="btn btn-danger ml-1 d_remove1" id="`+x+`"><strong>X</strong></button>
                </div>
              </div>
            </div>
          `);
          x++;
        });
        $(wrapper).on("click", ".d_remove1", function(e) {
          $(this).closest('#dwnld_append').remove();
          x--;
        });
        
      });
    </script>
  <!-- select2 -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.12.1/css/bootstrap-select.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.12.1/js/bootstrap-select.js"></script>
</html>