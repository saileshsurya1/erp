<?php
   require_once('../config.php');
   require_once('../auth.php');
   error_reporting(0);

?>
<?php
if (isset($_GET['id'])) {
  $id = $_GET['id'];
  $get_data = mysqli_query($con, "SELECT * FROM module_inputter_matrix WHERE id = '$id'");
  $fetch = mysqli_fetch_object($get_data);
} else {
  echo "No data found";
}
?>

<!--
   ::Page Nomenclature::
   
   # Module Name: APPROVAL MASTER
   # Page Name:  Approval Matrix (approval_matrix.php)
   # About Page: This page is used for Creating Approval Stage and messages for all modules.
   
   # Creation By: Satya
   # Creation Date: 15/04/2023
   # Modification By:    ---/.Not Yet./---
   # Modification Date: ---/.Not Yet./---
   
   # Linked Page(s): inputter_matrix, inputter_submit, get_inputter.php
   # Database Tables: module_inputter_matrix, module_inputter_matrix_details, module_inputter_employee_details
-->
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

    <!-- DATETIMEPICKER CDNs -->
      <!-- select2 -->
        <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
        <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
   
      <link rel="shortcut icon" href="../images/favicon.png"/>
      <script src="<?php echo SITE_URL; ?>/basic/js/clock.js" type="text/javascript"></script>
    <!-- alert -->  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Form Submit -->
      <script type="text/javascript">
        function Update(){
          $.ajax({
            url: "inputter_update.php",
            data : $('#form').serialize(),
            type: 'POST',
            success: function(response) {
              alert(response);
              window.location="inputter_matrix.php?msg=" +  response ;
            }
          });
        }
      </script>
    <!-- Remove Edit-Fields -->
      <script>
        function validate(){
          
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
            url: "inputter_update.php",
            data : $('#form').serialize(),
            type: 'POST',
            success: function(response) {
              alert(response);
              window.location="inputter_matrix.php?msg=" + response ;
            }
          });
        }
      </script>
      <script type="text/javascript">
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
          var all_cnt=0;
          $('select[name^="add_emp"]').each(function() { 
            var emp_ids=$(this).val();
            //alert(emp_ids);
            if(emp_ids.includes("all")){
              all_cnt++;
            }
            if(emp_ids!="null" && emp_ids!="all"){
            m_arr = m_arr.concat(emp_ids);
            }
          });
          //alert(m_arr);
          var uniq_arr = squash(m_arr);
          var len1=uniq_arr.length;
          var len2=m_arr.length;
          
          if(len1<len2 || all_cnt>1){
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
          var all_ed_cnt=0;
          $('select[name^="edit_emp"]').each(function() { 
            var emp_ids=$(this).val();
            if(emp_ids.includes("all")){
              all_ed_cnt++;
            }
            if(emp_ids!="null" && emp_ids!="all"){
            m_arr = m_arr.concat(emp_ids);
            }
          });
          //alert(m_arr);
          var uniq_arr = squash(m_arr);
          var len1=uniq_arr.length;
          var len2=m_arr.length;
          
          if(len1<len2 || all_ed_cnt>1){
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
          var all_vw_cnt=0;
          var val1=$("#view_emp"+slno).val();
          $('select[name^="view_emp"]').each(function() { 
            var emp_ids=$(this).val();
            if(emp_ids.includes("all")){
              all_vw_cnt++;
            }
            if(emp_ids!="null" && emp_ids!="all"){
            m_arr = m_arr.concat(emp_ids);
            }
          });
          //alert(m_arr);
          var uniq_arr = squash(m_arr);
          var len1=uniq_arr.length;
          var len2=m_arr.length;
          
          if(len1<len2 || all_vw_cnt>1){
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
          var all_dwnld_cnt=0;
          $('select[name^="dwnld_emp"]').each(function() { 
            var emp_ids=$(this).val();
            if(emp_ids.includes("all")){
              all_dwnld_cnt++;
            }
            if(emp_ids!="null" && emp_ids!="all"){
            m_arr = m_arr.concat(emp_ids);
            }
          });
          //alert(m_arr);
          var uniq_arr = squash(m_arr);
          var len1=uniq_arr.length;
          var len2=m_arr.length;
          
          if(len1<len2 || all_dwnld_cnt>1){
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
                  <h4>Update of Module Inputter Matrix</h4>
                </div>
                <div class="col-lg-7 col-md-7 col-sm-7 col-xs-4 mt-5 text-right">
                  <a onClick='javascript:location.href="inputter_matrix.php"' class="btn btn-warning btn-xs">Back</a>
                </div>
              </div>
            </div>
          </div>
          <!-- SweertAlert -->
            <?php if (isset($_GET['msg:'])){ ?>
              <script>
                document.addEventListener('DOMContentLoaded', function() {
                  const status = "<?php echo $_GET['msg:']; ?>";
                  if (status) {
                    swal.fire({
                      title: "Removed!",
                      text: "Inputter removed from the matrix",
                      icon: "success"
                    }).then(function() { // remove_msg_confirm
                      window.location.href = window.location.href.split('?')[0];
                    });
                  }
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
          <div class="row">   <!-- Row -->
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
              <?php } 
              if(isset($_GET['id'])){
              ?>
              <fieldset>
                <div class="row">
                  <?php
                  
                    $main_table = mysqli_query($con, "SELECT * FROM module_inputter_matrix WHERE id = '" . $_GET['id'] . "'");
                    $fetch2 = mysqli_fetch_object($main_table);
                  ?>
                  
                  <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                    <label for=""><h6><b>Module</b></h6></label>
                    <?php
                      echo '<b>: </b>';
                      $getmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch2->main_menu_id'");
                      $ftchmod = mysqli_fetch_object($getmod);
                      echo $ftchmod->menu_nme;
                    ?>
                  </div>
                  <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                    <label for="">
                      <h6><b>Sub-Module</b></h6>
                    </label>
                    <?php
                    echo '<b>: </b>';
                    $getsubsubmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch2->parent_menu_id'");
                    $ftchsubmod = mysqli_fetch_object($getsubsubmod);
                    echo $ftchsubmod->menu_nme;
                    ?>
                  </div>
                  <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                    <label for="">
                      <h6><b>Form Menu</b></h6>
                    </label>
                    <?php
                    echo '<b>: </b>';
                    $getsubsubmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch2->menu_id'");
                    $ftchsubmod = mysqli_fetch_object($getsubsubmod);
                    echo $ftchsubmod->menu_nme;
                    ?>
                  </div>
                </div>
                <div class="row">
                  <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                    <label for="">
                      <h6><b>Created By</b></h6>
                    </label>
                    <?php
                    echo '<b>: </b>';
                    $getcby = mysqli_query($con, "SELECT * FROM mstr_emp WHERE status='1' AND id = '$fetch2->created_by'");
                    $ftchcby = mysqli_fetch_object($getcby);
                    echo $ftchcby->fullname;
                    ?>
                  </div>
                  <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                    <label for="">
                      <h6><b>Created On</b></h6>
                    </label>
                    <?php
                    echo '<b>: </b>';
                    echo $fetch2->created_on;
                    ?>
                  </div>
                </div>
              </fieldset>
              <form name="form" method="post" class="forms-sample" id="form">
                <div class="form-row" id="section">
                  <!-- ADD Section -->
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2 p-1" id="add_append" style="border: 3px double #1f5d4b; border-radius: 8px;">
                      <h6 class="fw-bolder text-info m-0">ADD</h6>
                      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="form-group">
                          <input type="hidden" class="form-control add_label" value="Add" name="label" id="label" readonly>
                        </div>
                      </div> 
                      
                      <?php
                      if(isset($_GET['id'])){
                      
                      $inputter_add = mysqli_query($con, "SELECT * FROM module_inputter_matrix_details WHERE label = 'Add' AND parent_id = '" . $_GET['id'] . "'");
                      if(mysqli_num_rows($inputter_add)>0){
                      $cnt_ad = 0;
                      while ($fetch_add = mysqli_fetch_object($inputter_add)) {
                        $cnt_ad++; ?> 
                        <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11 mb-2 pt-1 p-0" id="add_section">
                        <!-- Category -->
                          <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                            <div class="form-group">
                              <label for="add_cat<?= $cnt_ad; ?>">Category</label>
                              <select class="form-control add_cat" name="add_cat[]" id="add_cat<?= $cnt_ad; ?>" onchange="GetAddCatg(this.value,<?= $cnt_ad; ?>)">
                                  <option value="">--- Select Category ---</option>
                                  <option value="Department" <?php if($fetch_add->category=="Department"){echo "selected";}?>>Department</option>
                                  <option value="Employee" <?php if($fetch_add->category=="Employee"){echo "selected";}?>>Employee</option>
                              </select>
                            </div>
                          </div>
                        <!-- Department -->
                          <?php if (($fetch_add->category) == 'Department') { ?>
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 ad_dept_emp<?= $cnt_ad; ?>" id="ad_dept_emp<?= $cnt_ad; ?>">
                              <div class="form-group">
                              <label for="add_dept">Select Department</label>
                              <select class="form-control add_dept1" name="add_dept[]" id="add_dept<?= $cnt_ad; ?>" onfocusout="checkName(this)" onchange="GetEmployee(this.value,<?= $cnt_ad; ?>,'add_emp')" required>
                                  <option value="">-- Select --</option>
                                  <?php
                                  $module11 = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'");
                                  while ($rowmodule1 = mysqli_fetch_object($module11)) {
                                    if($fetch_add->category_type==$rowmodule1->id){
                                    echo "<option value='" . $rowmodule1->id ."' selected>" .$rowmodule1->dept_name."</option>";
                                    }else{
                                    echo "<option value='" . $rowmodule1->id ."'>" .$rowmodule1->dept_name."</option>";
                                    }
                                  }
                                  ?>
                              </select>
                              <div class="col-md-12" id="err_add_dept1" style="display:none;" align="center">
                                  <strong class="text-danger" id="eadd_dept1"></strong>
                              </div>
                            </div>
                              <script>
                                $('#add_dept<?= $cnt_ad; ?>').select2();
                              </script>
                            </div>
                            
                          <?php }else{?>
                          <input type="hidden" name="add_dept[]" value="">
                        <!-- Employee Type -->
                          <?php } if (($fetch_add->category) == 'Employee') { ?>
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 ad_dept_emp<?= $cnt_ad; ?>" id="ad_dept_emp<?= $cnt_ad; ?>">
                              <div class="form-group">
                                <label for="add_emp_type<?= $cnt_ad; ?>">Employee Type</label>
                                <select class="form-control add_emp_type" name="add_emp_type[]" id="add_emp_type<?= $cnt_ad; ?>" onchange="GetEmployee(this.value,<?= $cnt_ad; ?>,'add_emp')" required>
                                    <option value="">--- Select Employee Type ---</option>
                                    <option value="Office" <?php if($fetch_add->category_type==1){echo "selected";}?>>OFFICE</option>
                                    <option value="Site" <?php if($fetch_add->category_type==2){echo "selected";}?>>SITE</option>
                                </select>
                                <div class="col-md-12" id="err_add_emp_type<?= $cnt_ad; ?>" style="display:none;" align="center">
                                    <strong class="text-danger" id="eadd_emp_type<?= $cnt_ad; ?>"></strong>
                                </div>
                              </div>
                            </div>
                          <?php }else{?>
                          <input type="hidden" name="add_emp_type[]" value="">
                          <!-- Employee -->
                          <?php }?>
                          <div class="col-lg-4 col-md-4 col-sm-8 col-xs-12 " id="a_emp<?= $cnt_ad; ?>">
                            <div class="form-group">
                              <label for="add_emp<?= $cnt_ad; ?>">Employee</label>
                              <?php
                              $main_parentid = $_GET['id'];
                              $parentid = $fetch_add->id;
                              $selectedEmployees = array();
                              $selected_all = array();
                              $qry_ad = "SELECT * FROM `module_inputter_employee_details` WHERE `main_parent_id`='$main_parentid' AND `parent_id`='$parentid'";
                              $execute_qry_ad = mysqli_query($con, $qry_ad);
                              while($add_emp_res = mysqli_fetch_object($execute_qry_ad)){
                                $selectedEmployees[] = $add_emp_res->emp_id;
                                $selected_all[] = $add_emp_res->emp_all;
                              }
                              //print_r($selectedEmployees);
                              ?>
                              <div>
                                <select class="parent_filter_select2 selectpicker form-control select-field emp_add_c" required name="add_emp<?= $cnt_ad; ?>[]" id="add_emp<?= $cnt_ad; ?>" multiple="multiple" onchange="Chkadd_duplicate_emp(this.value,<?= $cnt_ad; ?>)">
                                  
                                  <?php
                                  if (($fetch_add->category) == 'Employee') {
                                    if($fetch_add->category_type==1){ 
                                    $ofcemp = 'office';  
                                    $qry_cat_type = "SELECT y.id as empID, y.fullname as name 
                                    FROM hr_employee_service_register x, mstr_emp y, hr_location z 
                                    WHERE ref_id = 0 AND x.emp_name = y.id AND x.location_id = z.id AND z.loc_type='$ofcemp' AND y.status='1' 
                                    UNION (SELECT y.id as empID, y.fullname as name 
                                    FROM hr_employee_service_register x, mstr_emp y, hr_location z 
                                    WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND x.location_id = z.id AND z.loc_type='$ofcemp' AND y.status='1')";
                                    }else{
                                    $siteemp = 'project';
                                    $qry_cat_type = "SELECT y.id as empID, y.fullname as name 
                                    FROM hr_employee_service_register x, mstr_emp y, hr_location z 
                                    WHERE ref_id = 0 AND x.emp_name = y.id AND x.location_id = z.id AND z.loc_type='$siteemp' AND y.status='1' 
                                    UNION (SELECT y.id as empID, y.fullname as name 
                                    FROM hr_employee_service_register x, mstr_emp y, hr_location z 
                                    WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND x.location_id = z.id AND z.loc_type='$siteemp' AND y.status='1')";
                                    }
                                  }else{
                                    $dept=$fetch_add->category_type;
                                    $qry_cat_type = "SELECT x.*, y.id as empID, y.fullname as name 
                                    FROM hr_employee_service_register x, mstr_emp y 
                                    WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='$dept' 
                                    UNION (SELECT x.*, y.id as empID, y.fullname as name 
                                    FROM hr_employee_service_register x, mstr_emp y 
                                    WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='$dept')";
                                  }
                                  ?>
                                  <option value='all' <?php if(in_array(1, $selected_all)){echo "selected";}?>>Select All</option>
                                  <?php
                                  $res_cat_type = mysqli_query($con,$qry_cat_type);
                                  if(mysqli_num_rows($res_cat_type) > 0) {
                                  while ($row_cat_type = mysqli_fetch_object($res_cat_type)) {
                                    $employeeId=$row_cat_type->empID;
                                    $employeeName = $row_cat_type->name;
                                  ?>
                                  <option value="<?php echo $employeeId;?>" <?php if (in_array($employeeId, $selectedEmployees)) {echo "selected";}?> ><?php echo $employeeName;?></option>
                                  <?php
                                    }}
                                  ?>
                                </select>
                                <div class="col-md-12" id="err_add_emp<?= $cnt_ad; ?>" style="display:none;" align="center">
                                  <strong class="text-danger" id="eadd_emp<?= $cnt_ad; ?>"></strong>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div id="rmv_add_scrpt">
                            <script>
                              $('#add_emp<?= $cnt_ad; ?>').select2();
                            </script>
                          </div>
                          
                          <input type="hidden" name="add_cnt_no[]" value="<?= $cnt_ad; ?>">
                        <!-- Remove -->
                          <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1" id="">
                            <div class="form-group text-center">
                                <label>Remove</label><br>
                                <button class="btn btn-danger ml-1 a_remove" id="<?= $cnt_ad; ?>"><strong>X</strong></button>
                            </div>
                          </div>
                        </div>
                      <?php } }else{ $cnt_ad = 1;?>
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
                      
                      <?php }}?>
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
                      
                      <?php
                      
                      $inputter_edit = mysqli_query($con, "SELECT * FROM module_inputter_matrix_details WHERE label = 'Edit' AND parent_id = '" . $_GET['id'] . "'");
                      if(mysqli_num_rows($inputter_edit)>0){
                      $cnt_ed = 0;
                      while ($fetch_edit = mysqli_fetch_object($inputter_edit)) {
                        $cnt_ed++; ?> 
                        <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11 mb-2 pt-1 p-0" id="edit_section">
                        <!-- Category -->
                          <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                            <div class="form-group">
                              <label for="edit_cat<?= $cnt_ed; ?>">Category</label>
                              <select class="form-control edit_cat" name="edit_cat[]" id="edit_cat<?= $cnt_ed; ?>" onchange="GetEditCatg(this.value,<?= $cnt_ed; ?>)">
                                  <option value="">--- Select Category ---</option>
                                  <option value="Department" <?php if($fetch_edit->category=="Department"){echo "selected";}?>>Department</option>
                                  <option value="Employee" <?php if($fetch_edit->category=="Employee"){echo "selected";}?>>Employee</option>
                              </select>
                            </div>
                          </div>
                        <!-- Department -->
                          <?php if (($fetch_edit->category) == 'Department') { ?>
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 ed_dept_emp<?= $cnt_ed; ?>" id="ed_dept_emp<?= $cnt_ed; ?>">
                              <div class="form-group">
                                <label for="edit_dept">Department</label>
                                <?php
                                $dept = mysqli_query($con, "SELECT * FROM hr_department WHERE status='1' AND id = '" . $fetch_edit->category_type . "'");
                                $dept_name = mysqli_fetch_object($dept);
                                ?>
                               <select class="form-control edit_dept1" name="edit_dept[]" id="edit_dept<?= $cnt_ed; ?>" onchange="GetEmployee(this.value,<?= $cnt_ed; ?>,'edit_emp')" required>
                                  <option value="">-- Select --</option>
                                  <?php
                                  $module11 = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'");
                                  while ($rowmodule1 = mysqli_fetch_object($module11)) {

                                  if($fetch_edit->category_type==$rowmodule1->id){
                                    echo "<option value='" . $rowmodule1->id ."' selected>" .$rowmodule1->dept_name."</option>";
                                    }else{
                                    echo "<option value='" . $rowmodule1->id ."'>" .$rowmodule1->dept_name."</option>";
                                    }
                                  }
                                  ?>
                              </select>
                                <div class="col-md-12" id="err_edit_dept<?= $cnt_ed; ?>" style="display:none;" align="center">
                                    <strong class="text-danger" id="eedit_dept<?= $cnt_ed; ?>"></strong>
                                </div>
                              </div>
                              <script>
                                $('#edit_dept<?= $cnt_ed; ?>').select2();
                              </script>
                            </div>
                            
                          <?php }else{?>
                          <input type="hidden" name="edit_dept[]" value="">
                        <!-- Employee Type -->
                          <?php }if (($fetch_edit->category) == 'Employee') { ?>
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 ed_dept_emp<?= $cnt_ed; ?>" id="ed_dept_emp<?= $cnt_ed; ?>">
                              <div class="form-group">
                                <label for="edit_emp_type<?= $cnt_ed; ?>">Employee Type</label>
                                <select class="form-control edit_emp_type" name="edit_emp_type[]" id="edit_emp_type<?= $cnt_ed; ?>" onchange="GetEmployee(this.value,<?= $cnt_ed; ?>,'edit_emp')" required>
                                    <option value="">--- Select Employee Type ---</option>
                                    <option value="Office" <?php if($fetch_edit->category_type==1){echo "selected";}?> >OFFICE</option>
                                    <option value="Site" <?php if($fetch_edit->category_type==2){echo "selected";}?>>SITE</option>
                                </select>
                                <div class="col-md-12" id="err_edit_emp_type<?= $cnt_ed; ?>" style="display:none;" align="center">
                                    <strong class="text-danger" id="eedit_emp_type<?= $cnt_ed; ?>"></strong>
                                </div>
                              </div>
                            </div>
                          <?php }else{?>
                          <input type="hidden" name="edit_emp_type[]" value="">
                          <?php }?>
                        <!-- Employee -->
                          <div class="col-lg-4 col-md-4 col-sm-8 col-xs-12" id="e_emp<?= $cnt_ed; ?>">
                            <div class="form-group">
                              <label for="edit_emp<?= $cnt_ed; ?>">Employee</label>
                              <?php

                              $main_parentid = $_GET['id'];
                              $parentid = $fetch_edit->id;
                              $selectedEmployees = array();
                              $selected_all = array();
                              $qry_ed = "SELECT * FROM `module_inputter_employee_details` WHERE `main_parent_id`='$main_parentid' AND `parent_id`='$parentid'";
                              $execute_qry_ed = mysqli_query($con, $qry_ed);
                              while($edit_emp_res = mysqli_fetch_object($execute_qry_ed)){
                                $selectedEmployees[] = $edit_emp_res->emp_id;
                                $selected_all[] = $edit_emp_res->emp_all;
                              }
                              //print_r($selected_all);

                              ?>
                              <div>
                                <select class="parent_filter_select2 selectpicker form-control select-field emp_edit_c" name="edit_emp<?= $cnt_ed; ?>[]" id="edit_emp<?= $cnt_ed; ?>" multiple="multiple" onchange="Chkedit_duplicate_emp(this.value,<?= $cnt_ed; ?>)" required>
                                  <option value='all' <?php if(in_array(1, $selected_all)){echo "selected";}?>>Select All</option>
                                  <?php
                                  if (($fetch_edit->category) == 'Employee') {
                                    if($fetch_edit->category_type==1){ 
                                    $ofcemp = 'office';  
                                    $qry_cat_type = "SELECT y.id as empID, y.fullname as name 
                                    FROM hr_employee_service_register x, mstr_emp y, hr_location z 
                                    WHERE ref_id = 0 AND x.emp_name = y.id AND x.location_id = z.id AND z.loc_type='$ofcemp' AND y.status='1' 
                                    UNION (SELECT y.id as empID, y.fullname as name 
                                    FROM hr_employee_service_register x, mstr_emp y, hr_location z 
                                    WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND x.location_id = z.id AND z.loc_type='$ofcemp' AND y.status='1')";
                                    }else{
                                    $siteemp = 'project';
                                    $qry_cat_type = "SELECT y.id as empID, y.fullname as name 
                                    FROM hr_employee_service_register x, mstr_emp y, hr_location z 
                                    WHERE ref_id = 0 AND x.emp_name = y.id AND x.location_id = z.id AND z.loc_type='$siteemp' AND y.status='1' 
                                    UNION (SELECT y.id as empID, y.fullname as name 
                                    FROM hr_employee_service_register x, mstr_emp y, hr_location z 
                                    WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND x.location_id = z.id AND z.loc_type='$siteemp' AND y.status='1')";
                                    }
                                  }else{
                                    $dept=$fetch_edit->category_type;
                                    $qry_cat_type = "SELECT x.*, y.id as empID, y.fullname as name 
                                    FROM hr_employee_service_register x, mstr_emp y 
                                    WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='$dept' 
                                    UNION (SELECT x.*, y.id as empID, y.fullname as name 
                                    FROM hr_employee_service_register x, mstr_emp y 
                                    WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='$dept')";
                                  }

                                  $res_cat_type = mysqli_query($con,$qry_cat_type);
                                  if(mysqli_num_rows($res_cat_type) > 0) {
                                  while ($row_cat_type = mysqli_fetch_object($res_cat_type)) {
                                    $employeeId=$row_cat_type->empID;
                                    $employeeName = $row_cat_type->name;
                                  ?>
                                  <option value="<?php echo $employeeId;?>" <?php if (in_array($employeeId, $selectedEmployees)) {echo "selected";}?> ><?php echo $employeeName;?></option>
                                  <?php
                                    }}
                                  ?>
                                </select>
                                <div class="col-md-12" id="err_edit_emp<?= $cnt_ed; ?>" style="display:none;" align="center">
                                    <strong class="text-danger" id="eedit_emp<?= $cnt_ed; ?>"></strong>
                                </div>
                              </div>
                            </div>
                          </div>
                          <script>
                              $('#edit_emp<?= $cnt_ed; ?>').select2();
                          </script>
                          <input type="hidden" name="edit_cnt_no[]" id="edit_cnt_no<?= $cnt_ed; ?>" value="<?= $cnt_ed; ?>">
                        <!-- Remove -->
                          <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1" id="">
                            <div class="form-group text-center">
                                <label>Remove</label><br>
                                <button class="btn btn-danger ml-1 e_remove" id="<?= $cnt_ed; ?>"><strong>X</strong></button>
                            </div>
                          </div>
                          
                        </div>
                      <?php }}else{ $cnt_ed=1;?>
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
                        <?php }?>
                      
                        <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1 p-0" id="">
                          <div class="form-group text-right">
                            <label>Add More</label><br>
                            <button type="button" name="edit" id="edit" class="btn btn-primary plus" ><strong>+</strong></button>
                          </div>
                        </div>
                      </div>                    
                  <!-- VIEW Section -->
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2 p-1" id="view_append" style="border: 3px double #1f5d4b; border-radius: 8px;">
                      <h6 class="fw-bolder text-info m-0">VIEW</h6>
                      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="form-group">
                          <input type="hidden" class="form-control view_label" value="View" name="v_label" id="v_label" readonly>
                        </div>
                      </div> 
                      
                      <?php
                      
                      $inputter_view = mysqli_query($con, "SELECT * FROM module_inputter_matrix_details WHERE label = 'View' AND parent_id = '" . $_GET['id'] . "'");
                      if(mysqli_num_rows($inputter_view)>0){
                        $cnt_vw = 0;
                      while ($fetch_view = mysqli_fetch_object($inputter_view)) {
                        $cnt_vw++; ?> 
                        <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11 mb-2 pt-1 p-0" id="view_section">
                        <!-- Category -->
                          <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                            <div class="form-group">
                              <label for="view_cat<?= $cnt_vw; ?>">Category</label>
                              <select class="form-control view_cat" name="view_cat[]" id="view_cat<?= $cnt_vw; ?>" onchange="GetViewCatg(this.value,<?= $cnt_vw; ?>)">
                                  <option value="">--- Select Category ---</option>
                                  <option value="Department" <?php if($fetch_view->category=="Department"){echo "selected";}?>>Department</option>
                                  <option value="Employee" <?php if($fetch_view->category=="Employee"){echo "selected";}?>>Employee</option>  
                              </select>
                            </div>
                          </div>
                        <!-- Department -->
                          <?php if (($fetch_view->category) == 'Department') { ?>
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 vw_dept_emp<?= $cnt_vw; ?>" id="vw_dept_emp<?= $cnt_vw; ?>">
                              <div class="form-group">
                                <label for="view_dept">Department</label>
                                <select class="form-control view_dept1" name="view_dept[]" id="view_dept<?= $cnt_vw; ?>" onchange="GetEmployee(this.value,<?= $cnt_vw; ?>,'view_emp')" required>
                                <?php
                                  $module11 = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'");
                                  while ($rowmodule1 = mysqli_fetch_object($module11)) {

                                  if($fetch_view->category_type==$rowmodule1->id){
                                    echo "<option value='" . $rowmodule1->id ."' selected>" .$rowmodule1->dept_name."</option>";
                                  }else{
                                  echo "<option value='" . $rowmodule1->id ."'>" .$rowmodule1->dept_name."</option>";
                                  }
                                  }
                                  ?>
                                </select>
                                <div class="col-md-12" id="err_view_dept<?= $cnt_vw; ?>" style="display:none;" align="center">
                                    <strong class="text-danger" id="eview_dept<?= $cnt_vw; ?>"></strong>
                                </div>
                              </div>
                              <script>
                                $('#view_dept<?= $cnt_vw; ?>').select2();
                              </script>
                            </div>
                          <?php }else{?>
                          <input type="hidden" name="view_dept[]" value="">
                        <!-- Employee Type -->
                          <?php }if (($fetch_view->category) == 'Employee') { ?>
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 vw_dept_emp<?= $cnt_vw; ?>" id="vw_dept_emp1<?= $cnt_vw; ?>">
                              <div class="form-group">
                                <label for="view_emp_type<?= $cnt_vw; ?>">Employee Type</label>
                                <select class="form-control view_emp_type" name="view_emp_type[]" id="view_emp_type<?= $cnt_vw; ?>" onchange="GetEmployee(this.value,<?= $cnt_vw; ?>,'view_emp')" required>
                                    <option value="">--- Select Employee Type ---</option>
                                    <option value="Office" <?php if($fetch_view->category_type==1){echo "selected";}?> >OFFICE</option>
                                    <option value="Site" <?php if($fetch_view->category_type==2){echo "selected";}?>>SITE</option>
                                </select>
                                <div class="col-md-12" id="err_view_emp_type<?= $cnt_vw; ?>" style="display:none;" align="center">
                                    <strong class="text-danger" id="eview_emp_type<?= $cnt_vw; ?>"></strong>
                                </div>
                              </div>
                            </div>
                          <?php }else{?>
                          <input type="hidden" name="view_emp_type[]" value="">
                          <?php }?>
                        <!-- Employee -->
                          <div class="col-lg-4 col-md-4 col-sm-8 col-xs-12" id="v_emp<?= $cnt_vw; ?>">
                            <div class="form-group">
                              <label for="view_emp<?= $cnt_vw; ?>">Employee</label>
                              <?php
                              $main_parentid = $_GET['id'];
                              $parentid = $fetch_view->id;
                              $selectedEmployees = array();
                              $selected_all = array();
                              $qry_vw = "SELECT * FROM `module_inputter_employee_details` WHERE `main_parent_id`='$main_parentid' AND `parent_id`='$parentid'";
                              $execute_qry_vw = mysqli_query($con, $qry_vw);
                              while($view_emp_res = mysqli_fetch_object($execute_qry_vw)){
                                $selectedEmployees[] = $view_emp_res->emp_id;
                                $selected_all[] = $view_emp_res->emp_all;
                              }
                              
                              ?>
                              <div>
                                <select class="parent_filter_select2 selectpicker form-control select-field emp_view_c" required name="view_emp<?= $cnt_vw; ?>[]" id="view_emp<?= $cnt_vw; ?>" onchange="Chkview_duplicate_emp(this.value,<?= $cnt_vw; ?>)" multiple="multiple">
                                   <option value='all' <?php if(in_array(1, $selected_all)){echo "selected";}?>>Select All</option>
                                  <?php
                                  if (($fetch_view->category) == 'Employee') {
                                    if($fetch_view->category_type==1){ 
                                    $ofcemp = 'office';  
                                    $qry_cat_type = "SELECT y.id as empID, y.fullname as name 
                                    FROM hr_employee_service_register x, mstr_emp y, hr_location z 
                                    WHERE ref_id = 0 AND x.emp_name = y.id AND x.location_id = z.id AND z.loc_type='$ofcemp' AND y.status='1' 
                                    UNION (SELECT y.id as empID, y.fullname as name 
                                    FROM hr_employee_service_register x, mstr_emp y, hr_location z 
                                    WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND x.location_id = z.id AND z.loc_type='$ofcemp' AND y.status='1')";
                                    }else{
                                    $siteemp = 'project';
                                    $qry_cat_type = "SELECT y.id as empID, y.fullname as name 
                                    FROM hr_employee_service_register x, mstr_emp y, hr_location z 
                                    WHERE ref_id = 0 AND x.emp_name = y.id AND x.location_id = z.id AND z.loc_type='$siteemp' AND y.status='1' 
                                    UNION (SELECT y.id as empID, y.fullname as name 
                                    FROM hr_employee_service_register x, mstr_emp y, hr_location z 
                                    WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND x.location_id = z.id AND z.loc_type='$siteemp' AND y.status='1')";
                                    }
                                  }else{
                                    $dept=$fetch_view->category_type;
                                    $qry_cat_type = "SELECT x.*, y.id as empID, y.fullname as name 
                                    FROM hr_employee_service_register x, mstr_emp y 
                                    WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='$dept' 
                                    UNION (SELECT x.*, y.id as empID, y.fullname as name 
                                    FROM hr_employee_service_register x, mstr_emp y 
                                    WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='$dept')";
                                  }

                                  $res_cat_type = mysqli_query($con,$qry_cat_type);
                                  if(mysqli_num_rows($res_cat_type) > 0) {
                                  while ($row_cat_type = mysqli_fetch_object($res_cat_type)) {
                                    $employeeId=$row_cat_type->empID;
                                    $employeeName = $row_cat_type->name;
                                  ?>
                                  <option value="<?php echo $employeeId;?>" <?php if (in_array($employeeId, $selectedEmployees)) {echo "selected";}?> ><?php echo $employeeName;?></option>
                                  <?php
                                    }}
                                  ?>
                                </select>
                                <div class="col-md-12" id="err_view_emp<?= $cnt_vw; ?>" style="display:none;" align="center">
                                    <strong class="text-danger" id="eview_emp<?= $cnt_vw; ?>"></strong>
                                </div>
                              </div>
                            </div>
                          </div>
                          <input type="hidden" name="view_cnt_no[]" id="view_cnt_no<?= $cnt_vw; ?>" value="<?= $cnt_vw; ?>">
                        <!-- Remove -->
                          <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1" id="">
                            <div class="form-group text-center">
                                <label>Remove</label><br>
                                <button class="btn btn-danger ml-1 v_remove" id="<?= $cnt_vw; ?>"><strong>X</strong></button>
                            </div>
                          </div>
                        <script>
                              $('#view_emp<?= $cnt_vw; ?>').select2();
                        </script>
                      </div>
                      <?php }}else{ $cnt_vw=1;?>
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
                      <?php }?>
                      
                      <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1 p-0" id="">
                        <div class="form-group text-right">
                          <label>Add More</label><br>
                          <button type="button" name="view" id="view" class="btn btn-primary plus" ><strong>+</strong></button>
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
                      
                      <?php
                      //echo "SELECT * FROM module_inputter_matrix_details WHERE label = 'Download' AND parent_id = '" . $_GET['id'] . "'";
                      $inputter_dwnld = mysqli_query($con, "SELECT * FROM module_inputter_matrix_details WHERE label = 'Download' AND parent_id = '" . $_GET['id'] . "'");
                      if(mysqli_num_rows($inputter_dwnld)>0){
                      $cnt_dwn = 0;
                      while ($fetch_dwnld = mysqli_fetch_object($inputter_dwnld)) {
                        $cnt_dwn++; ?> 
                        <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11 mb-2 pt-1 p-0" id="dwnld_section">
                        <!-- Category -->
                          <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                            <div class="form-group">
                              <label for="dwnld_cat<?= $cnt_dwn; ?>">Category</label>
                              <select class="form-control dwnld_cat" name="dwnld_cat[]" id="dwnld_cat<?= $cnt_dwn; ?>" onchange="GetDownloadCatg(this.value,<?= $cnt_dwn; ?>)">
                                  <option value="">--- Select Category ---</option>
                                  <option value="Department" <?php if($fetch_dwnld->category=="Department"){echo "selected";}?>>Department</option>
                                  <option value="Employee" <?php if($fetch_dwnld->category=="Employee"){echo "selected";}?>>Employee</option>  
                              </select>
                            </div>
                          </div>
                        <!-- Department -->
                          <?php if (($fetch_dwnld->category) == 'Department') { ?>
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 dwn_dept_emp<?= $cnt_dwn; ?>" id="dwn_dept_emp<?= $cnt_dwn; ?>">
                              <div class="form-group">
                                <label for="dwnld_dept">Department</label>
                                <select class="form-control dwnld_dept" name="dwnld_dept[]" id="dwnld_dept<?= $cnt_dwn; ?>" onchange="GetEmployee(this.value,<?= $cnt_dwn; ?>,'dwnld_emp')" required>
                                <?php
                                  $module11 = mysqli_query($con,"SELECT * FROM hr_department WHERE status='1'");
                                  while ($rowmodule1 = mysqli_fetch_object($module11)) {

                                  if($fetch_dwnld->category_type==$rowmodule1->id){
                                    echo "<option value='" . $rowmodule1->id ."' selected>" .$rowmodule1->dept_name."</option>";
                                  }else{
                                  echo "<option value='" . $rowmodule1->id ."'>" .$rowmodule1->dept_name."</option>";
                                  }
                                  }
                                  ?>
                                </select>
                                <div class="col-md-12" id="err_dwnld_dept<?= $cnt_dwn; ?>" style="display:none;" align="center">
                                  <strong class="text-danger" id="edwnld_dept<?= $cnt_dwn; ?>"></strong>
                                </div>
                              </div>
                            </div>
                            <script>
                              $('#view_dept<?= $cnt_dwn; ?>').select2();
                            </script>
                          <?php }else{?>
                          <input type="hidden" name="dwnld_dept[]" value="">
                        <!-- Employee Type -->
                          <?php }if (($fetch_dwnld->category) == 'Employee') { ?>
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 dwn_dept_emp<?= $cnt_dwn; ?>" id="dwn_dept_emp<?= $cnt_dwn; ?>">
                              <div class="form-group">
                                <label for="dwnld_emp_type<?= $cnt_dwn; ?>">Employee Type</label>
                                <select class="form-control dwnld_emp_type" name="dwnld_emp_type[]" id="dwnld_emp_type<?= $cnt_dwn; ?>" onchange="GetEmployee(this.value,<?= $cnt_dwn; ?>,'dwnld_emp')" required>
                                    <option value="">--- Select Employee Type ---</option>
                                    <option value="Office" <?php if($fetch_dwnld->category_type==1){echo "selected";}?> >OFFICE</option>
                                    <option value="Site" <?php if($fetch_dwnld->category_type==2){echo "selected";}?>>SITE</option>
                                </select>
                                <div class="col-md-12" id="err_dwnld_emp_type<?= $cnt_dwn; ?>" style="display:none;" align="center">
                                  <strong class="text-danger" id="edwnld_emp_type<?= $cnt_dwn; ?>"></strong>
                                </div>
                              </div>
                            </div>
                          <?php }else{?>
                          <input type="hidden" name="dwnld_emp_type[]" value="">
                          <?php }?>
                        <!-- Employee -->
                          <div class="col-lg-4 col-md-4 col-sm-8 col-xs-12" id="d_emp<?= $cnt_dwn; ?>">
                            <div class="form-group">
                              <label for="dwnld_emp<?= $cnt_dwn; ?>">Employee</label>
                              <?php
                              $main_parentid = $_GET['id'];
                              $parentid = $fetch_dwnld->id;
                              $selectedEmployees = array();
                              $selected_all = array();
                              $qry_vw = "SELECT * FROM `module_inputter_employee_details` WHERE `main_parent_id`='$main_parentid' AND `parent_id`='$parentid'";
                              $execute_qry_vw = mysqli_query($con, $qry_vw);
                              while($view_emp_res = mysqli_fetch_object($execute_qry_vw)){
                                $selectedEmployees[] = $view_emp_res->emp_id;
                                $selected_all[] = $view_emp_res->emp_all;
                              }
                              
                              ?>
                              <div>
                                <select class="parent_filter_select2 selectpicker form-control select-field emp_dwnld_c" required name="dwnld_emp<?= $cnt_dwn; ?>[]" id="dwnld_emp<?= $cnt_dwn; ?>" multiple="multiple" onchange="Chkdwnld_duplicate_emp(this.value,<?= $cnt_dwn; ?>)">
                                  <option value='all' <?php if(in_array(1, $selected_all)){echo "selected";}?>>Select All</option>
                                  <?php
                                  if (($fetch_dwnld->category) == 'Employee') {
                                    if($fetch_dwnld->category_type==1){ 
                                    $ofcemp = 'office';  
                                    $qry_cat_type = "SELECT y.id as empID, y.fullname as name 
                                    FROM hr_employee_service_register x, mstr_emp y, hr_location z 
                                    WHERE ref_id = 0 AND x.emp_name = y.id AND x.location_id = z.id AND z.loc_type='$ofcemp' AND y.status='1' 
                                    UNION (SELECT y.id as empID, y.fullname as name 
                                    FROM hr_employee_service_register x, mstr_emp y, hr_location z 
                                    WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND x.location_id = z.id AND z.loc_type='$ofcemp' AND y.status='1')";
                                    }else{
                                    $siteemp = 'project';
                                    $qry_cat_type = "SELECT y.id as empID, y.fullname as name 
                                    FROM hr_employee_service_register x, mstr_emp y, hr_location z 
                                    WHERE ref_id = 0 AND x.emp_name = y.id AND x.location_id = z.id AND z.loc_type='$siteemp' AND y.status='1' 
                                    UNION (SELECT y.id as empID, y.fullname as name 
                                    FROM hr_employee_service_register x, mstr_emp y, hr_location z 
                                    WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND x.location_id = z.id AND z.loc_type='$siteemp' AND y.status='1')";
                                    }
                                  }else{
                                    $dept=$fetch_dwnld->category_type;
                                    $qry_cat_type = "SELECT x.*, y.id as empID, y.fullname as name 
                                    FROM hr_employee_service_register x, mstr_emp y 
                                    WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='$dept' 
                                    UNION (SELECT x.*, y.id as empID, y.fullname as name 
                                    FROM hr_employee_service_register x, mstr_emp y 
                                    WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='$dept')";
                                  }

                                  $res_cat_type = mysqli_query($con,$qry_cat_type);
                                  if(mysqli_num_rows($res_cat_type) > 0) {
                                  while ($row_cat_type = mysqli_fetch_object($res_cat_type)) {
                                    $employeeId=$row_cat_type->empID;
                                    $employeeName = $row_cat_type->name;
                                  ?>
                                  <option value="<?php echo $employeeId;?>" <?php if (in_array($employeeId, $selectedEmployees)) {echo "selected";}?> ><?php echo $employeeName;?></option>
                                  <?php
                                    }}
                                  ?>
                                </select>
                                <div class="col-md-12" id="err_dwnld_emp<?= $cnt_dwn; ?>" style="display:none;" align="center">
                                  <strong class="text-danger" id="edwnld_emp<?= $cnt_dwn; ?>"></strong>
                                </div>
                              </div>
                            </div>
                          </div>

                        <!-- Remove -->
                        <script>
                              $('#dwnld_emp<?= $cnt_dwn; ?>').select2();
                        </script>
                        <input type="hidden" name="dwnld_cnt_no[]" id="dwnld_cnt_no<?= $cnt_dwn; ?>" value="<?= $cnt_dwn; ?>">

                        <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1" id="">
                            <div class="form-group text-center">
                                <label>Remove</label><br>
                                <button class="btn btn-danger ml-1 d_remove" id="<?= $cnt_dwn; ?>"><strong>X</strong></button>
                            </div>
                          </div>
                      </div>

                      <?php }?>
                      <input type="hidden" name="dwnld_entry_no" id="dwnld_entry_no" value="<?php echo $cnt_dwnld= mysqli_num_rows($inputter_dwnld);?>">
                      <?php }else{ $cnt_dwn=1;?>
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
                      <?php }?>
                      
                      <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1 p-0" id="">
                        <div class="form-group text-right">
                          <label>Add More</label><br>
                          <button type="button" name="dwnld" id="dwnld" class="btn btn-primary plus" ><strong>+</strong></button>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-right">
                      <button type="button" class="btn btn-success btn-sm" name="submit_button" id="submit_button" onclick="validate()">UPDATE</button>
                      <input type="hidden" name="edit_inputter" value="<?= $_GET['id']; ?>">
                      <!-- <input type="hidden" name="parent_id" value="<?= $fetch->parentid; ?>"> -->
                      <input type="button" class="btn btn-info btn-sm" value="RESET" onClick="window.location.reload();">
                    </div>
                  </div>
                </form>
              <?php }?>
            </div>
          </div>
        </section>
      </div>
      <!-- //.page-wrapper -->
      <?php require_once('../footer.php'); ?>
    </div>
    <!-- //.wrapper -->
    <script src="<?php echo SITE_URL; ?>/basic/js/metisMenu.min.js"></script>
    <script src="<?php echo SITE_URL; ?>/basic/js/startmin.js"></script>
  </body>
  <!-- Append field -->
    <script type="text/javascript"> //ad
      function initializeSelect2() {
        $('select[name^="add_dept[]"]').select2();
        
      }
      $(document).ready(function() {
        initializeSelect2();
        let x = <?= $cnt_ad + 1?>;
        $('#add').click(function(e) {
          $('#add_append').append(`
            <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11 mb-2 pt-1 p-0" id="add_section"> 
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
                    <button class="btn btn-danger ml-1 a_remove" id="`+x+`"><strong>X</strong></button>
                </div>
              </div>
            </div>`
          );
          
          x++;
        });
          $(wrapper).on("click", ".a_remove", function(e) {
            $(this).closest('#add_section').remove();
            x--;
            //alert(x);
        });
        
      });
    </script>
    <script type="text/javascript"> //ed
      function EditSelect2() {
        $('select[name^="edit_dept[]"]').select2();
      }
      $(document).ready(function() {
        EditSelect2();
        let x = <?= $cnt_ed + 1?>;
        $('#edit').click(function(e) {
          $('#edit_append').append(`
            <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11 mb-2 pt-1 p-0" id="edit_section"> 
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
                    <button class="btn btn-danger ml-1 e_remove" id="`+x+`"><strong>X</strong></button>
                </div>
              </div>
            </div>`
          );
          
          x++;
        });
        $(wrapper).on("click", ".e_remove", function(e) {
          $(this).closest('#edit_section').remove();
          x--;
        });
       
      });
    </script>
    <script type="text/javascript"> //vw
      function ViewSelect2() {
        $('select[name^="view_dept[]"]').select2();
      }
      $(document).ready(function() {
        ViewSelect2();
        let x = <?= $cnt_vw + 1?>;
        $('#view').click(function(e) {
          $('#view_append').append(`
            <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11 mb-2 pt-1 p-0" id="view_section"> 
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
                    <button class="btn btn-danger ml-1 v_remove" id="`+x+`"><strong>X</strong></button>
                </div>
              </div>
            </div>`
          );
          x++;
        });
          $(wrapper).on("click", ".v_remove", function(e) {
            $(this).closest('#view_section').remove();
            x--;
        });
        
      });
    </script>
    <script type="text/javascript"> //dw
      function DwnldSelect2() {
        $('select[name^="dwnld_dept[]"]').select2();
      }
      $(document).ready(function() {
        DwnldSelect2();
        let x = <?= $cnt_dwn + 1?>;
        $('#dwnld').click(function(e) {
          $('#dwnld_append').append(`
            <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11 mb-2 pt-1 p-0" id="dwnld_section"> 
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
                    <button class="btn btn-danger ml-1 d_remove" id="`+x+`"><strong>X</strong></button>
                </div>
              </div>
            </div>
          `);
          x++;
        });
        $(wrapper).on("click", ".d_remove", function(e) {
          $(this).closest('#dwnld_section').remove();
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