<?php require_once ('../auth.php'); ?>
<?php require_once ('../config.php'); ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Menu Access Details : Suryam Group</title>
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
      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and retailia queries -->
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
      <script src="../js/jquery-simple-tree-table.js" type="text/javascript"></script>
      <style>
         table.simple-tree-table span.tree-icon {
         display: inline-block;
         width: 12px;
         margin: 5px;
         padding: 0 5px
         }
         table.simple-tree-table span.tree-closed,
         table.simple-tree-table span.tree-opened {
         background-color: #eee;
         text-align: center;
         cursor: pointer
         }
         table.simple-tree-table span.tree-icon.tree-opened:after {
         content: "-"
         }
         table.simple-tree-table span.tree-icon.tree-closed:after {
         content: "+"
         }
         .chkBoxDisable, .chkBoxDisable1 {
            pointer-events: none;
            opacity: 0.5;
         }
      </style>
      <script type="text/javascript">
         $(function(){
         $('#sbmt2').click(function(){
            $(this).addClass('hide');
            $('#sbmt1').removeClass('hide');
            $('#sbmt3').removeClass('hide');
            $('input[type=checkbox]').each(function () {
           /*if (this.checked==false) {
               
           }*/
            });
            $('input[type=checkbox]').removeClass('chkBoxDisable1');

            $('#collapsed tr').filter('[data-node-pid]').find('td').find('input:checkbox').addClass('chkBoxDisable1');
               $('#collapsed tr').find('td').find('input:checkbox.choose').addClass('chkBoxDisable1');
                $('#collapsed tr').find('td').find('input:checkbox.chked').removeClass('chkBoxDisable1');
            $('#collapsed tr').find('td').find('input:checkbox.choose.chkBoxDisable1').removeClass('chkBoxDisable1');
            $('select').removeAttr('disabled');
         });



               
             
               
              
               
                
         });

         function setAllCheck(){
               
             
             //var allchk = $('#collapsed').find('td').find('input:checkbox');
             var allchk = $('#collapsed').find('td').find('input:checkbox:not(.chkBoxDisable)');
           
           $(allchk).each(function(i){
           
           
           var j = $(allchk[i]).closest("tr").attr('data-node-id');
           if ($('input.form-check-input').is(':checked')) {
            $(allchk[i]).removeAttr("disabled");
            $(allchk[i]).removeClass("chkBoxDisable1"); 
            $(allchk[i]).prop("checked", "checked");
            $(allchk[i]).attr('onchange','unSetCheck('+j+')');
           }else{
            if($(allchk[i]).hasClass('choose')){
                $(allchk[i]).attr("disabled", "disabled");
            }
             $(allchk[i]).addClass("chkBoxDisable1");
            $(allchk[i]).removeAttr("checked");
            $(allchk[i]).attr('onchange','setCheck('+j+')');
         }
             }); 
             $('#collapsed tr:not([data-node-pid])').find('td').find('input:checkbox').removeClass('chkBoxDisable1');  
           }
         
           function setCheck(id){
           var allchk = $('#collapsed tr[data-node-pid='+id+']').find('td').find('input:checkbox');
           
           $(allchk).each(function(i){
           
           
           var chkid = $(allchk[i]).closest("tr").attr('data-node-id');
             
            $(allchk[i]).removeAttr("disabled");
            $(allchk[i]).removeClass("chkBoxDisable1");
           
             });  
               
           $('#collapsed tr[data-node-id='+id+']').find('td').find('input:checkbox').attr('onchange','unSetCheck('+id+')');   
           }
         
           function unSetCheck(id){ 
          var allchk = $('#collapsed tr[data-node-pid='+id+']').find('td').find('input:checkbox');
           
           $(allchk).each(function(i){
           
           
           var chkid = $(allchk[i]).closest("tr").attr('data-node-id');
             $(allchk[i]).removeAttr("checked");
            $(allchk[i]).attr("disabled","disabled");
            $(allchk[i]).attr('onchange','setCheck(chkid)');
            unSetCheck(chkid);
             });  
               
            $('#collapsed tr[data-node-id='+id+']').find('td').find('input:checkbox').attr('onchange','setCheck('+id+')');
           }



           function chngRoleAccess(accId, deptId, empId){
            $.ajax({url: "set_menu_access.php",
               type: 'POST', 
                 data: {'roleId':accId, 'deptId':deptId, 'empId':empId},  
                   success: function(result) {                   
                  $('#getAccess').html(result);
                  $('#collapsed').simpleTreeTable({
                          collapsed: true
                        });
                  }
            });
            $('#role').val(accId);
           }
      </script>
   </head>
   <body>
      <div id="wrapper">
         <div id="page-wrapper" style="margin-left: 0;">
            <i style="color:#D71313;"><?php if ($_GET['msg'] == '1')
                  {
                      echo 'All Access is Set';
                  }
                  else if ($_GET['msg'] == '2')
                  {
                      echo 'Access is Unset.';
                  } ?></i>
            <div class="row">
               <!-- Body Starts Here -->  
               <?php
                  $emp_id = $_GET['id'];
                  $last_date = date('Y-m-d');
                  
                  $sql_fetchm = mysqli_query($con, "SELECT * FROM `hr_employee_service_register` WHERE ((`addnl_lst_wrking_dt`='0000-00-00' OR `addnl_lst_wrking_dt`>'$last_date') AND `emp_srvc_reg_update` = '1' AND `id`= '$emp_id') ");
                  $fetchm = mysqli_fetch_object($sql_fetchm);
                  if ($fetchm->ref_id == 0)
                  {
                      $emp_id = $fetchm->emp_name;
                  }
                  else
                  {
                      $query6 = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `mstr_ref_id` = '$fetchm->ref_id'");
                      $exp6 = mysqli_fetch_object($query6);
                      $emp_id = $exp6->id;
                  }
                  
                  $access_t = $fetchm->access_type;
                  
                  
                  ?>
               <div class="col-lg-12">
                  <div class="col-lg-6">
                     <div class="form-group">
                        <label for="Date">Name :</label>
                        <?php
                           if ($fetchm->ref_id == 0)
                           {
                               $emp_name = $fetchm->emp_name;
                               $query5 = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id` = '$emp_name'");
                               $exp5 = mysqli_fetch_object($query5);
                           
                               echo $empNm = $exp5->fullname;
                           }
                           else
                           {
                               echo $empNm = $fetchm->emp_name;
                           }
                           ?>        
                     </div>
                  </div>
                  <div class="col-lg-6">
                     <div class="form-group">
                        <label for="Supplier Name">Department :</label>
                        <?php
                           $dept = mysqli_query($con, "SELECT `dept_name` FROM `hr_department` WHERE `id`='$fetchm->department_id'");
                           $ftpdept = mysqli_fetch_object($dept);
                           echo $deptNm = $ftpdept->dept_name;
                           ?>
                     </div>
                  </div>
               </div>
               <div class="col-lg-12">
                  <div class="col-lg-6">
                     <div class="form-group">
                        <label for="Date">Access Type :</label>
                        
                           
                           <select  name="access_type" class="form-control" style="display: inline-block; width: 30%;" disabled onChange="chngRoleAccess(this.value, <?php echo $fetchm->department_id;?>, <?php echo $emp_id;?>);">
                           
                           <?php
                              //Fetching all access type from hr_mstr_accesstype.
                              $acc = mysqli_query($con, "SELECT * FROM hr_mstr_accesstype WHERE id!='0'");
                              while ($acc_ftch = mysqli_fetch_object($acc))
                              { ?>
                           <option value="<?php echo $acc_ftch->id; ?>" <?php if($acc_ftch->id == $access_t) { echo "selected";}?>><?php echo $acc_ftch->access_type; ?></option>
                           <?php
                              } ?>
                        </select>
                     </div>
                  </div>
                  <div class="col-lg-6">
                     <div class="form-group">
                        <label for="Supplier Name">Location :</label>
                        <?php
                           $query11 = mysqli_query($con, "SELECT `location` FROM `hr_assignment_promotion_archive` WHERE `promotion_final_status`='Raised' AND `row_id` = '$fetchm->id' ORDER BY `id` DESC");
                           
                           $count6 = mysqli_num_rows($query11);
                           if ($count6 > 0)
                           {
                               $exp2 = mysqli_fetch_object($query11);
                               $loc = $exp2->location;
                           }
                           else
                           {
                               $loc = $fetchm->location_id;
                           }
                           $locp = mysqli_query($con, "SELECT `lname` FROM `hr_location` WHERE `id`='$loc'");
                           $ftploc = mysqli_fetch_object($locp);
                           echo $locTyp = $ftploc->lname;
                           ?>
                     </div>
                  </div>
               </div>                                          
               <form method="post" action="set_access_check.php" style="clear:both;">
                  <input type="hidden" name="empID" value="<?php echo $fetchm->id; ?>" />
                  <input type="hidden" id="role" name="role" value="0" />                  
                  <h5 style="float:right;"><button onClick="window.open('getassigndeptdetails.php?id=<?php echo $fetchm->id; ?>', '_blank','width=1160,height=900');self.close();" style="margin-right:1em;" class="btn btn-success hide" id="sbmt3"   ><b>Special Allowance</b></button><input type="button" name="edit" id="sbmt2" value="EDIT" class="btn btn-success "><input type="submit" name="sbmt" id="sbmt1" value="SAVE" class="btn btn-success hide"></h5>
                  <table class="table table-striped" id="collapsed">
                     <thead>
                        <tr>
                           <th>Name of the Tools</th>
                           <th><input type="checkbox" class="form-check-input chkBoxDisable1" name="choose_user[]" value="<?php echo $fetchm->id; ?>" onChange="setAllCheck();" /></th>
                           <th>Status</th>
                        </tr>
                     </thead>
                     <tbody id="getAccess">
                        <?php
                           $result = mysqli_query($con, "SELECT * FROM `master_menu`  ORDER BY `parent_id`, `position`");
                           
                           $menus = array(
                               'items' => array() ,
                               'parents' => array()
                           );
                           while ($fetch = mysqli_fetch_object($result))
                           {
                               $menus['items'][$fetch->id] = $fetch;
                               $menus['parents'][$fetch->parent_id][] = $fetch->id;
                           }                           
                           $query3 = mysqli_query($con, "SELECT * FROM `master_emp_mnu_access` WHERE `emp_id`=" . $_GET['id']);                          
                           if(mysqli_num_rows($query3)>0){
                              echo createTreeView2(0, $menus, $access_t, $fetchm->department_id, $_GET['id'], $con);
                           } else{
                           echo createTreeView(0, $menus, $access_t, $fetchm->department_id, $con);
                           }
                           ?>
                     </tbody>
                  </table>
               </form>
               <script>
                  $(document).ready(function () {            
                      $('#collapsed').simpleTreeTable({
                          collapsed: true
                        });
                  });
               </script>                                          
               <!-- //Body Ends Here -->     
            </div>
            <!-- /.row -->
         </div>
         <!-- /#page-wrapper -->       
      </div>
      <?php
         function createTreeView($parent, $menu, $role, $dept, $con)
         {
             $html = "";
             if (isset($menu['parents'][$parent]))
             {
                 foreach ($menu['parents'][$parent] as $itemId)
                 {
                     if ($menu['items'][$itemId]->parent_id == 0)
                     {
                         $html .= '<tr data-node-id="' . $itemId . '">';
                     }
                     else
                     {
                         $html .= '<tr data-node-id="' . $menu['items'][$itemId]->id . '" data-node-pid="' . $menu['items'][$itemId]->parent_id . '">';
         
                     }
         
                     if ($menu['items'][$itemId]->active_status == '1')
                     {
                         $status = 'Active';
                     }
                     else
                     {
                         $status = 'Deactive';
                     }
         
                     $html .= '<td>' . $menu['items'][$itemId]->menu_nme . '</td>';
         
                     
                     //$query1 = mysqli_query($con, "SELECT * FROM `master_menu_access` WHERE `mnu_id`= " . $menu['items'][$itemId]->id . " AND `dept_id`=" . $deptid . " AND `role`=" . $role);
                     $query1 = mysqli_query($con, "SELECT * FROM `master_menu_access` WHERE `dept_id`=" . $dept . " AND `role`=" . $role);
                     $sql1 = mysqli_fetch_object($query1);
                     $arr = unserialize($sql1->mnu_id);
                     $index = array_search($menu['items'][$itemId]->id, array_column($arr, 'mnuID'));
                     if($index){
                           $acc_type = $arr[$index]['accType'];
                        }
                    

                     $query4 = mysqli_query($con, "SELECT * FROM `master_menu_access` WHERE `dept_id`='0'");
                     $sql4 = mysqli_fetch_object($query4);
                     $arr4 = unserialize($sql4->mnu_id);
                     $index4 = array_search($menu['items'][$itemId]->id, array_column($arr4, 'mnuID'));
                     if($index4){
                          $acc_type4 = $arr4[$index4]['accType'];
                        }
                     
         
                     //$acc_type = $sql1->acc_type;
                     if ($acc_type4 == '1'  &&  $acc_type == '1'){
                              $chk = "checked";
                                $fnct = 'unSetCheck(' . $dept . ',' . $menu['items'][$itemId]->id . ',' . $role . ')';
                                $class = "chkBoxDisable";
                                $val = 1;
                            }
                     else if ($acc_type4 == '1')
                     {
                         $chk = "checked";
                         $fnct = 'unSetCheck(' . $menu['items'][$itemId]->id . ')';
                         $class = "chkBoxDisable";
                         $val = 0;
         
                     }
                     else if ($acc_type == '1')
                     {
                         $chk = "checked";
                         $fnct = 'unSetCheck(' . $menu['items'][$itemId]->id . ')';
                         $class = "chkBoxDisable";
                        $val = 0;
                       
                        
                     }
                     else
                     {
                         $chk = "";
                         $fnct = 'setCheck(' . $menu['items'][$itemId]->id . ')';
                          $class = "chkBoxDisable1";
                          $val = 1;
         
                     }

                     if (isset($menu['parents'][$itemId]))
                            {
                              $arr2 = array('');
                              foreach ($menu['parents'][$itemId] as $itemIds)
                              {
                               
                                 
                           $index12 = array_search($itemIds, array_column($arr, 'mnuID'));   
                           if($index12){
                             $acc_type12 = $arr[$index12]['accType'];
                           }                         
                           
                           array_push($arr2, $acc_type12);
                            }

                            if ($acc_type4 == '1'  &&  in_array('1',$arr2)){
                              $chk = "checked";
                                $fnct = 'unSetCheck(' . $dept . ',' . $menu['items'][$itemId]->id . ',' . $role . ')';
                                $class = "chkBoxDisable";
                                $val = 1;
                            }



                            else if (in_array('1',$arr2))
                            {
                                $chk = "checked";
                                $fnct = 'unSetCheck(' . $dept . ',' . $menu['items'][$itemId]->id . ',' . $role . ')';
                                $class = "chkBoxDisable";
                                $val = 1;
            
                            }
                         
                            }

                     if ($menu['items'][$itemId]->parent_id != 0)
                     {
         
                         //$query2 = mysqli_query($con, "SELECT * FROM `master_menu_access` WHERE `mnu_id`= " . $menu['items'][$itemId]->parent_id . " AND `dept_id`=" . $deptid . " AND `role`=" . $role);
                         $query2 = mysqli_query($con, "SELECT * FROM `master_menu_access` WHERE `dept_id`=" . $dept . " AND `role`=" . $role);
         
                         $sql2 = mysqli_fetch_object($query2);
         
                         $arr1 = unserialize($sql2->mnu_id);
                         $index1 = array_search($menu['items'][$itemId]->parent_id, array_column($arr1, 'mnuID'));
                         if($index1){
                          $acc_type1 = $arr1[$index1]['accType'];
                           }   
                         

                         $query5 = mysqli_query($con, "SELECT * FROM `master_menu_access` WHERE `dept_id`='0'");
         
                         $sql5 = mysqli_fetch_object($query5);
         
                         $arr5 = unserialize($sql5->mnu_id);
                         $index5 = array_search($menu['items'][$itemId]->parent_id, array_column($arr5, 'mnuID'));
                         if($index5){
                            $acc_type5 = $arr5[$index5]['accType'];
                           } 
                         
         
                         //$acc_type1 = $sql2->acc_type;
                         if (isset($acc_type5) && $acc_type5 == '1')
                         {
                             $disble = "";
                             $class1 = 'choose';
                         }
                         else if (isset($acc_type1) && $acc_type1 == '1')
                         {
                             $disble = "";
                             $class1 = 'choose';
                         }
                         else
                         {
                             $disble = "";
                         }
                     }
         
                     $stusbtn = '<input type="checkbox" class="'.$class.' '.$class1.'" name="chk' . $menu['items'][$itemId]->id . '" value="'.$val.'" onChange="' . $fnct . '" ' . $chk . ' ' . $disble . ' />';
         
                     $html .= '<td>' . $stusbtn . '</td>';
         
                     $html .= '<td>' . $status . '</td>';
                     if (isset($menu['parents'][$itemId]))
                     {
                         $html .= '</tr>';
                         $html .= createTreeView($itemId, $menu, $role, $dept, $con);
                     }
                     $html .= '</tr>';
                 }
             }
             return $html;
         }

         function createTreeView2($parent, $menu, $role, $dept, $emp, $con)
         {
             $html = "";
             if (isset($menu['parents'][$parent]))
             {
                 foreach ($menu['parents'][$parent] as $itemId)
                 {

                     if ($menu['items'][$itemId]->parent_id == 0)
                     {
                         $html .= '<tr data-node-id="' . $itemId . '">';
                     }
                     else
                     {
                         $html .= '<tr data-node-id="' . $menu['items'][$itemId]->id . '" data-node-pid="' . $menu['items'][$itemId]->parent_id . '">';
         
                     }
         
                     if ($menu['items'][$itemId]->active_status == '1')
                     {
                         $status = 'Active';
                     }
                     else
                     {
                         $status = 'Deactive';
                     }
         
                     $html .= '<td>' . $menu['items'][$itemId]->menu_nme . '</td>';
         
                     
                     
                     $query1 = mysqli_query($con, "SELECT * FROM `master_emp_mnu_access` WHERE `emp_id`=" . $emp);
                     $sql1 = mysqli_fetch_object($query1);
                     $arr = unserialize($sql1->mnu_id);
                     $index = array_search($menu['items'][$itemId]->id, array_column($arr, 'mnuID'));
                     if($index5){
                         $acc_type5 = $arr5[$index5]['accType'];
                        } 
                     $acc_type = $arr[$index]['accType'];

                     $query4 = mysqli_query($con, "SELECT * FROM `master_menu_access` WHERE `dept_id`='0'");
                     $sql4 = mysqli_fetch_object($query4);
                     $arr4 = unserialize($sql4->mnu_id);
                     $index4 = array_search($menu['items'][$itemId]->id, array_column($arr4, 'mnuID'));
                     if($index4){
                        $acc_type4 = $arr4[$index4]['accType'];
                        } 
                     

                     $query8 = mysqli_query($con, "SELECT * FROM `master_menu_access` WHERE `dept_id`=" . $dept . " AND `role`=" . $role);
        
                         $sql8 = mysqli_fetch_object($query8);
         
                         $arr8 = unserialize($sql8->mnu_id);
                         $index8 = array_search($menu['items'][$itemId]->id, array_column($arr8, 'mnuID'));
                         if($index8){
                           $acc_type8 = $arr8[$index8]['accType'];
                           } 
                         

                         $query10 = mysqli_query($con, "SELECT * FROM `master_emp_mnu_access` WHERE `emp_id`='$emp'");
        
                         $sql10 = mysqli_fetch_object($query10);
                           $acc_type14 = 0;
                         $arr13 = unserialize($sql10->dept_id);
                         $sql11 = mysqli_query($con, "SELECT id, dept_name FROM `hr_department` WHERE id!='n\a'  ORDER BY `id`");
                           while ($fetch11 = mysqli_fetch_object($sql11))
                              { 

                         $index13 = array_search($fetch11->id, array_column($arr13, 'deptID'));
                         if($index13){
                           $role1 = $arr13[$index13]['role'];
                           }                          
                         

                         $acc1 = mysqli_query($con, "SELECT * FROM hr_mstr_accesstype WHERE `id`!='0'");                                                  
                           while ($acc_ftch1 = mysqli_fetch_object($acc1))
                              {    
                        $index14 = array_search($acc_ftch1->id, array_column($role1, 'roleID')); 
                        if($index14){
                           $acc_type13 = $role1[$index14]['accType'];
                           } 

                         
                         if($acc_type13 == '1'){
                           $query12 = mysqli_query($con, "SELECT * FROM `master_menu_access` WHERE `dept_id`=" . $fetch11->id . " AND `role`=" . $acc_ftch1->id);                           
                         $sql12 = mysqli_fetch_object($query12);
                         $arr14 = unserialize($sql12->mnu_id);
                         $index15 = array_search($menu['items'][$itemId]->id, array_column($arr14, 'mnuID'));
                         if($index15){
                           $acc_type14 = $arr14[$index15]['accType']; 
                           } 
                                                
                       }
                       if($acc_type14 == '1'){ break 2;}
                   }  

                     }
                         if ($acc_type4 == '1'  &&  $acc_type == '1'){
                              $chk = "checked";
                                $fnct = 'unSetCheck(' . $dept . ',' . $menu['items'][$itemId]->id . ',' . $role . ')';
                                $class = "chkBoxDisable";
                                $val = 1;
                            }
                            else if ($acc_type8 == '1'  &&  $acc_type == '1'){
                              $chk = "checked";
                                $fnct = 'unSetCheck(' . $dept . ',' . $menu['items'][$itemId]->id . ',' . $role . ')';
                                $class = "chkBoxDisable";
                                $val = 1;
                            }
                            
         
                     else if ($acc_type4 == '1')
                     {
                         $chk = "checked";
                         $fnct = 'unSetCheck(' . $menu['items'][$itemId]->id . ')';
                         $class = "chkBoxDisable";
                         $val = 0;
         
                     }
                     else if ($acc_type8 == '1')
                     {
                         $chk = "checked";
                         $fnct = 'unSetCheck(' . $menu['items'][$itemId]->id . ')';
                         $class = "chkBoxDisable";
                         $val = 0;
         
                     }
                     else if ($acc_type14 == '1')
                     {
                         $chk = "checked";
                         $fnct = 'unSetCheck(' . $menu['items'][$itemId]->id . ')';
                         $class = "chkBoxDisable";
                         $val = 0;
         
                     }
                     else if ($acc_type == '1')
                     {
                         $chk = "checked";
                         $fnct = 'unSetCheck(' . $menu['items'][$itemId]->id . ')';
                         $class = "chked chkBoxDisable1";
                         $val = 1;
         
                     }
                     else
                     {
                         $chk = "";
                         $fnct = 'setCheck(' . $menu['items'][$itemId]->id . ')';
                         $class = "chkBoxDisable1";
                         $val = 1;
         
                     }

                     if (isset($menu['parents'][$itemId]))
                            {
                              $arr2 = array('');
                              $arr3 = array('');
                              foreach ($menu['parents'][$itemId] as $itemIds)
                              {
                             
                                 
                           $index12 = array_search($itemIds, array_column($arr8, 'mnuID'));  
                           if($index12){
                             $acc_type12 = $arr8[$index12]['accType'];
                              }                           
                            
                           array_push($arr2, $acc_type12);

                         
                          
                           
                            }

                            if ($acc_type4 == '1'  &&  in_array('1',$arr2)){
                              $chk = "checked";
                                $fnct = 'unSetCheck(' . $dept . ',' . $menu['items'][$itemId]->id . ',' . $role . ')';
                                $class = "chkBoxDisable";
                                $val = 1;
                            }

                            else if ($acc_type8 == '1'  &&  in_array('1',$arr2)){
                              $chk = "checked";
                                $fnct = 'unSetCheck(' . $dept . ',' . $menu['items'][$itemId]->id . ',' . $role . ')';
                                $class = "chkBoxDisable";
                                $val = 1;
                            }




                            else if (in_array('1',$arr2))
                            {
                                $chk = "checked";
                                $fnct = 'unSetCheck(' . $dept . ',' . $menu['items'][$itemId]->id . ',' . $role . ')';
                                $class = "chked chkBoxDisable1";
                                $val = 1;
            
                            }


                         
                            }
                            
                     
                     if ($menu['items'][$itemId]->parent_id != 0)
                     {
         
                         
                         $query2 = mysqli_query($con, "SELECT * FROM `master_emp_mnu_access` WHERE `emp_id`=" . $emp);
         
                         $sql2 = mysqli_fetch_object($query2);
         
                         $arr1 = unserialize($sql2->mnu_id);
                         $index1 = array_search($menu['items'][$itemId]->parent_id, array_column($arr, 'mnuID'));
                         if($index1){
                           $acc_type1 = $arr1[$index1]['accType'];
                        }  
                         

                         $query5 = mysqli_query($con, "SELECT * FROM `master_menu_access` WHERE `dept_id`='0'");
         
                         $sql5 = mysqli_fetch_object($query5);
         
                         $arr5 = unserialize($sql5->mnu_id);
                         $index5 = array_search($menu['items'][$itemId]->parent_id, array_column($arr5, 'mnuID'));
                         if($index5){
                            $acc_type5 = $arr5[$index5]['accType'];
                        } 
                         

                         $query9 = mysqli_query($con, "SELECT * FROM `master_menu_access` WHERE `dept_id`=" . $dept . " AND `role`=" . $role);
        
                         $sql9 = mysqli_fetch_object($query9);
         
                         $arr9 = unserialize($sql9->mnu_id);
                         $index9 = array_search($menu['items'][$itemId]->parent_id, array_column($arr9, 'mnuID'));
                         if($index9){
                            $acc_type9 = $arr9[$index9]['accType'];
                        } 
                         

                         
         
                      
         
                         //$acc_type1 = $sql2->acc_type;
                         if (isset($acc_type5) && $acc_type5 == '1')
                         {
                             $disble = "";
                             $class1 = "choose";
                         }
                         else if (isset($acc_type9) && $acc_type9 == '1')
                     {
                         $disble = "";
                         $class1 = "choose";
         
                     }
                     
                         else if (isset($acc_type1) && $acc_type1 == '1')
                         {
                             $disble = "";
                             $class1 = "choose";
                         }
                         else
                         {
                             $disble = "";
                             $class1 = "";
                         }
                     }

         
                     $stusbtn = '<input type="checkbox" class="'.$class.' '.$class1.'" name="chk'. $menu['items'][$itemId]->id . '" value="'.$val.'" onChange="' . $fnct . '" ' . $chk . ' ' . $disble . ' />';


         
                     $html .= '<td>' . $stusbtn . '</td>';
         
                     $html .= '<td>' . $status . '</td>';
                     if (isset($menu['parents'][$itemId]))
                     {
                         $html .= '</tr>';
                         $html .= createTreeView2($itemId, $menu, $role, $dept, $emp, $con);
                     }
                     $html .= '</tr>';
                 }
             }
             return $html;
         }
         ?>
      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
   </body>
</html>