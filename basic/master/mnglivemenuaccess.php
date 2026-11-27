<?php require_once ('../auth.php'); ?>
<?php require_once ('../config.php'); ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Manage Live Menu Access : Suryam Group</title>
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
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <script src="../js/jquery-simple-tree-table.js" type="text/javascript"></script>
      <!--//Clock-->
      <script>
         $(document).ready(function() { 
           startclock ();
         })
      </script>
      <script>
         
         
         
           function setAllCheck(role){
               


             
             var allchk = $('#collapsed').find('td:nth-child('+(role+1)+')').find('input:checkbox:not(.chkBoxDisable)');
           
           $(allchk).each(function(i){
           
           
           var j = $(allchk[i]).closest("tr").attr('data-node-id');
           if ($('input.form-check-input'+role).is(':checked')) {
            $(allchk[i]).removeAttr("disabled"); 
            $(allchk[i]).removeClass("chkBoxDisable1");
            $(allchk[i]).prop('checked', 'checked');            
            $(allchk[i]).attr('onchange','unSetCheck(' +j+', '+role+')');
         }else{
            if($(allchk[i]).hasClass('choose')){
              $(allchk[i]).attr("disabled", "disabled"); 

            }
             $(allchk[i]).addClass("chkBoxDisable1");
             
            $(allchk[i]).removeAttr("checked");
            $(allchk[i]).attr('onchange','setCheck(' +j+', '+role+')');
         }
           
             });  
               
           $('#collapsed tr:not([data-node-pid])').find('td:nth-child('+(role+1)+')').find('input:checkbox').removeClass('chkBoxDisable1');
           
        
               
           }
         
           function setCheck(id, role){
           var allchk = $('#collapsed tr[data-node-pid='+id+']').find('td:nth-child('+(role+1)+')').find('input:checkbox');
           
           $(allchk).each(function(i){
           
           
           var chkid = $(allchk[i]).closest("tr").attr('data-node-id');
             
            $(allchk[i]).removeAttr("disabled");
            $(allchk[i]).removeClass("chkBoxDisable1");
           
             });  
               
           $('#collapsed tr[data-node-id='+id+']').find('td:nth-child('+(role+1)+')').find('input:checkbox').attr('onchange','unSetCheck(' +id+', '+role+')');   
           }
         
           function unSetCheck(id, role){ 
          var allchk = $('#collapsed tr[data-node-pid='+id+']').find('td:nth-child('+(role+1)+')').find('input:checkbox');
           
           $(allchk).each(function(i){
           
           
           var chkid = $(allchk[i]).closest("tr").attr('data-node-id');
             $(allchk[i]).removeAttr("checked");
            $(allchk[i]).attr("disabled","disabled");
            $(allchk[i]).attr('onchange','setCheck(' +chkid+', '+role+')');
            unSetCheck(chkid, role);
             });  
               
            $('#collapsed tr[data-node-id='+id+']').find('td:nth-child('+(role+1)+')').find('input:checkbox').attr('onchange','setCheck(' +id+', '+role+')');  
           
           
               
           }


           function setCheck2(id){
           var allchk = $('#collapsed tr[data-node-pid='+id+']').find('td').find('input:checkbox');
           
           $(allchk).each(function(i){
           
           
           var chkid = $(allchk[i]).closest("tr").attr('data-node-id');
             
            $(allchk[i]).removeAttr("disabled");
            $(allchk[i]).removeClass("chkBoxDisable1");
           
             });  
               
           $('#collapsed tr[data-node-id='+id+']').find('td').find('input:checkbox').attr('onchange','unSetCheck2(' +id+')');   
           }

           function unSetCheck2(id){ 
          var allchk = $('#collapsed tr[data-node-pid='+id+']').find('td').find('input:checkbox');
           
           $(allchk).each(function(i){
           
           
           var chkid = $(allchk[i]).closest("tr").attr('data-node-id');
             $(allchk[i]).removeAttr("checked");
            $(allchk[i]).attr("disabled","disabled");
            $(allchk[i]).attr('onchange','setCheck2(' +chkid+')');
            unSetCheck2(chkid);
             });  
               
            $('#collapsed tr[data-node-id='+id+']').find('td').find('input:checkbox').attr('onchange','setCheck2(' +id+')');  
           
           
               
           }

           
            function chkDisable(){
               $('#sbmt2').addClass('hide');
               $('#sbmt1').removeClass('hide');
               
               $('#collapsed input[type=checkbox]').removeClass('chkBoxDisable1');
               
              
               $('#collapsed tr').filter('[data-node-pid]').find('td').find('input:checkbox').addClass('chkBoxDisable1');
               //$('#collapsed tr').find('td').find('input:checkbox.choose').addClass('chkBoxDisable1');
                $('#collapsed tr').find('td').find('input:checkbox.chked').removeClass('chkBoxDisable1');
                $('#collapsed tr').find('td').find('input:checkbox.choose.chkBoxDisable1').removeClass('chkBoxDisable1');
            }
           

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
   </head>
   <body>
      <div id="wrapper">
         <!-- Navigation -->
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <?php require_once ('../header.php'); // include Header Portion
               ?> 
            <?php require_once ('../livemenu.php'); // include Menu Portion
               ?>             
         </nav>
         <div id="page-wrapper">
            <div class="row">
               <div class="col-lg-12">
                  <h4 class="page-header">Manage Live Menu Access<span style="float:right;"><a href="mngmenu_live.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a></span>
                  </h4>
               </div>
               <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
               <!-- Body Starts Here -->
               <!-- Body Starts Here --> 
               <i id="delmsg" style="color:#D71313;"><?php if ($_GET['msg'] == '1')
                  {
                      echo 'All Access is Set';
                  }
                  else if ($_GET['msg'] == '2')
                  {
                      echo 'Access is Unset.';
                  } ?></i>   
               <div class="col-lg-12">
                  <div class="panel panel-default">
                     <div class="panel-body">
                        <div class="row" style="min-height:600px; margin-top:20px;">
                           <div class="col-lg-12">
                              <div class="col-lg-2">
                                 <!-- required for floating -->
                                 <!-- Nav tabs -->
                                 <ul class="nav nav-tabs tabs-left">
                                    <!-- Here the while loop used for fetching department id and name for inner side navigation bar ----------> 
                                    <li class="tab <?php if(!$_GET['id']){ echo "active";}?>" id="ac_general"  > <a href="mnglivemenuaccess.php"><strong>General</strong></a> </li>                  
                                    <?php
                                       $i = 1;
                                       $sql = mysqli_query($con, "SELECT id, dept_name FROM `hr_department` WHERE id!='n\a'  ORDER BY `id`");
                                       while ($fetch = mysqli_fetch_object($sql))
                                       {
                                       ?>
                                    <li class="tab <?php if($_GET['id']==$fetch->id){ echo "active";}?>" id="ac<?php echo $fetch->id; ?>"  > <a href="mnglivemenuaccess.php?id=<?php echo $fetch->id; ?>"><strong><?php echo $fetch->dept_name; ?></strong></a> </li>
                                    
                                    <?php
                                       } ?>
                                 </ul>
                              </div>
                              <div class="col-lg-10">
                                 <!-- Tab panes -->
                                 <div class="tab-content">
                                    <?php if(!$_GET['id']){ ?>
                                    <div class="tab-pane fade in active" id="tab_default_general">
                                       <form id="general" method="post" action="set_live_access_check.php">
                                       <h5 style="float:right;"><input type="button" name="edit" id="sbmt2" value="EDIT" class="btn btn-success " onClick="chkDisable();"><input type="submit" name="sbmt" id="sbmt1" value="SAVE SETTING" class="btn btn-success hide"></h5>
                                          <table class="table table-striped" id="collapsed">
                                             <thead>
                                                <tr>
                                                   <th>Name of the Tools</th>
                                                   
                                                   <th>&nbsp;</th>
                                                    
                                                   <th>Status</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <?php
                                                   $result1 = mysqli_query($con, "SELECT * FROM `master_live_menu`  ORDER BY `parent_id`, `position`");
                                                   
                                                   $menus1 = array(
                                                       'items' => array() ,
                                                       'parents' => array()
                                                   );
                                                   while ($fetch1 = mysqli_fetch_object($result1))
                                                   {
                                                       $menus1['items'][$fetch1->id] = $fetch1;
                                                       $menus1['parents'][$fetch1->parent_id][] = $fetch1->id;
                                                   }
                                                   $query1 = mysqli_query($con, "SELECT * FROM `master_live_menu_access` WHERE `dept_id`='0'");
                                                    $sql1 = mysqli_fetch_object($query1);
                                                    $arr = unserialize($sql1->mnu_id);
                                                    foreach ($arr as $key => $value) {
                                                     if ($value['accType'] === 0) {
                                                         unset($arr[$key]);                                    
                                                     }
                                                    
                                                 }
                                                   echo createTreeView2(0, $menus1, $arr);
                                                   
                                                   ?>
                                             </tbody>
                                          </table>
                                       </form>                                        
                                        
                                    </div>
                                    <!--Here the while loop used for fetching department id to use in fetching employee details as per department id. >
                                       <?php } else { 
                                          ?>
                                       <!---------------Tab details-------->                          
                                    <div class="tab-pane fade in active" id="tab_default<?php echo $_GET['id']; ?>">
                                       <form method="post" action="set_live_access_check.php">
                                          <input type="hidden" name="deptid" value="<?php echo $_GET['id']; ?>" />
                                          
                                          <input type="hidden" id="mnu_id<?php echo $_GET['id']; ?>" name="mnu_id<?php echo $_GET['id']; ?>" value="" />
                                          <h5 style="float:right;"><input type="button" name="edit" id="sbmt2" value="EDIT" class="btn btn-success " onClick="chkDisable();"><input type="submit" name="sbmt" id="sbmt1" value="SAVE SETTING" class="btn btn-success hide"></h5>
                                          
                                          <table class="table table-striped" id="collapsed">
                                             <thead>
                                                <tr>
                                                   <th>Name of the Tools</th>
                                                   <?php $acc = mysqli_query($con, "SELECT * FROM hr_mstr_accesstype WHERE `id`!='0'");
                                                   $a = 1;
                                                      while ($acc_ftch = mysqli_fetch_object($acc))
                                                      { ?>
                                                   <th><input type="checkbox" class="form-check-input<?php echo $a; ?> chkBoxDisable1" name="choose_user[]" value="<?php echo $_GET['id']; ?>" onChange="setAllCheck(<?php echo $a; ?>);"><?php echo $acc_ftch->access_type; ?></th>
                                                   <?php
                                                      $a++;} ?> 
                                                   <th>Status</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <?php
                                                   $result = mysqli_query($con, "SELECT * FROM `master_live_menu`  ORDER BY `parent_id`, `position`");
                                                   
                                                   $menus = array(
                                                       'items' => array() ,
                                                       'parents' => array()
                                                   );
                                                   while ($fetch = mysqli_fetch_object($result))
                                                   {
                                                       $menus['items'][$fetch->id] = $fetch;
                                                       $menus['parents'][$fetch->parent_id][] = $fetch->id;
                                                   }
                                                   $query4 = mysqli_query($con, "SELECT * FROM `master_live_menu_access` WHERE `dept_id`='0'");
                                                    $sql4 = mysqli_fetch_object($query4);
                                                    $arr4 = unserialize($sql4->mnu_id);
                                                    foreach ($arr4 as $key => $value) {
                                                     if ($value['accType'] === 0) {
                                                         unset($arr4[$key]);                                    
                                                     }
                                                    
                                                 }
                                                   echo createTreeView(0, $menus, $_GET['id'], $arr4, $con);
                                                   
                                                   ?>
                                             </tbody>
                                          </table>
                                       </form>
                                       <!------------------End  OF HR Tab--> 
                                       
                                    </div>
                                    <?php
                                       } ?>  
                                       
                                    <!------------------End  tab Content -->                       
                                 </div>
                                 <script>
                                          $(document).ready(function () {            
                                              $('#collapsed').simpleTreeTable({
                                                  collapsed: true
                                                });
                                          });
                                       </script> 
                                 <!------------------End  OF Col-xs-10--> 
                              </div>
                              <!------------------End  OF Col-sm-12-->
                           </div>
                           <!------------------End  OF Col-row-->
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
         <?php
            function createTreeView($parent, $menu, $deptid, $unserialize_mnu, $con)
            {
                $html = "";
                
                if (isset($menu['parents'][$parent]))
                {
                    foreach ($menu['parents'][$parent] as $itemId)
                    {

                     if ($menu['items'][$itemId]->active_status == '1')
                        {
                            $status = 'Active';
                            $bg = '';
                            $colr = '';
                        }
                        else
                        {
                            $status = 'Deactive';
                            $bg = '#337AB4 ';
                            $colr = '#FF0';
                        }
                     
                        if ($menu['items'][$itemId]->parent_id == 0)
                        {
                            $html .= '<tr data-node-id="' . $itemId . '" style="background: ' .$bg. '; color: ' .$colr. '">';

                        }
                        else
                        {
                            $html .= '<tr data-node-id="' . $menu['items'][$itemId]->id . '" data-node-pid="' . $menu['items'][$itemId]->parent_id . '" style="background: ' .$bg. '">';
            
                        }            
                        
            
                        $html .= '<td>' . $menu['items'][$itemId]->menu_nme . '</td>';
            
                        $acc = mysqli_query($con, "SELECT * FROM hr_mstr_accesstype WHERE `id`!='0'");
                        $role = 1;
                        while ($acc_ftch = mysqli_fetch_object($acc))
                        {
                            $role1 = $acc_ftch->id;
                            
                            $query1 = mysqli_query($con, "SELECT * FROM `master_live_menu_access` WHERE `dept_id`=" . $deptid . " AND `role`=" . $role1);
                            $sql1 = mysqli_fetch_object($query1);
                            $arr = unserialize($sql1->mnu_id);
                            
                            if($arr==''){
                                 $arr = array('');
                              }
                            
                            foreach ($arr as $key => $value) {
                                            if ($value['accType'] === 0) {
                                                unset($arr[$key]);                                    
                                            }
                                           
                                        }
                                           
            
                                
                                
                                 
                                 
                            $index = array_search($menu['items'][$itemId]->id, array_column($arr, 'mnuID'));
                            
                            
                           $index4 = array_search($menu['items'][$itemId]->id, array_column($unserialize_mnu, 'mnuID'));

                            
                            
            
                            
                            if ($index4 > -1  &&  $index > -1){
                              $chk = "checked";
                                $fnct = 'unSetCheck(' . $menu['items'][$itemId]->id . ',' . $role . ')';
                                $class = "chkBoxDisable";
                                $val = 1;
                            }
                            else if ($index4 > -1)
                            {
                                $chk = "checked";
                                $fnct = 'unSetCheck(' . $menu['items'][$itemId]->id . ',' . $role . ')';
                                $class = "chkBoxDisable";
                                $val = 0;
            
                            }

                            else if ($index > -1 )
                            {
                                $chk = "checked";
                                $fnct = 'unSetCheck(' . $menu['items'][$itemId]->id . ',' . $role . ')';
                                $class = "chked chkBoxDisable1";
                                $val = 1;
            
                            }

                            else
                            {
                                $chk = "";
                                $fnct = 'setCheck(' . $menu['items'][$itemId]->id . ',' . $role . ')';
                                $class = "chkBoxDisable1";
                                $val = 1;
            
                            }
                            
                            if (isset($menu['parents'][$itemId]))
                            {
                                $arr2 = array('');
                              
                              foreach ($menu['parents'][$itemId] as $itemIds)
                              {
                               
                                 
                           $index12 = array_search($itemIds, array_column($arr, 'mnuID'));
                            if($index12>-1){
                             array_push($arr2, '1');
                           }                           
                            
                        
                            }

                            if ($index4 > -1  &&  in_array('1',$arr2)){
                              $chk = "checked";
                                $fnct = 'unSetCheck(' . $menu['items'][$itemId]->id . ',' . $role . ')';
                                $class = "chkBoxDisable";
                                $val = 1;
                            }

                            else if (in_array('1',$arr2))
                            {
                               $chk = "checked";
                                $fnct = 'unSetCheck(' . $menu['items'][$itemId]->id . ',' . $role . ')';
                                $class = "chked chkBoxDisable1";
                                $val = 1;
            
                            }
                         
                            }
                           
                            if ($menu['items'][$itemId]->parent_id != 0)
                            {

                              
                                $index1 = array_search($menu['items'][$itemId]->parent_id, array_column($arr, 'mnuID'));
                                
                                

                                
            
                                
                                $index5 = array_search($menu['items'][$itemId]->parent_id, array_column($unserialize_mnu, 'mnuID'));
                                
                                
                                if ($index5>-1)
                                {
                                    
                                 $disble = "";
                                    $class1 = "choose";
                                }
                                else if ($index1>-1)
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
                            

                            
            
                            $stusbtn = '<input type="checkbox" class="'.$class.' '.$class1.'" name="chk' . $role1 . $deptid . $menu['items'][$itemId]->id . '" value="'.$val.'" onChange="' . $fnct . '" ' . $chk . ' ' . $disble . '/>';
            
                            $html .= '<td>' . $stusbtn . '</td>';
                            $role++;
            
                        }
            
                        $html .= '<td>' . $status . '</td>';
                        if (isset($menu['parents'][$itemId]))
                        {
                            $html .= '</tr>';
                            $html .= createTreeView($itemId, $menu, $deptid, $unserialize_mnu, $con);
                        }
                        $html .= '</tr>';
                    }
                }
                return $html;
            }

            function createTreeView2($parent, $menu, $unserialize_mnu)
            {
                $html = "";
                if (isset($menu['parents'][$parent]))
                {
                    foreach ($menu['parents'][$parent] as $itemId)
                    {

                     if ($menu['items'][$itemId]->active_status == '1')
                        {
                            $status = 'Active';
                            $bg = '';
                            $colr = '';
                        }
                        else
                        {
                            $status = 'Deactive';
                            $bg = '#337AB4 ';
                            $colr = '#FF0';
                        }

                        if ($menu['items'][$itemId]->parent_id == 0)
                        {
                            $html .= '<tr data-node-id="' . $itemId . '" style="background: ' .$bg. '; color: ' .$colr. '">';

                        }
                        else
                        {
                            $html .= '<tr data-node-id="' . $menu['items'][$itemId]->id . '" data-node-pid="' . $menu['items'][$itemId]->parent_id . '"  style="background: ' .$bg. '">';
            
                        }
            
                        
            
                        $html .= '<td>' . $menu['items'][$itemId]->menu_nme . '</td>';
            
                        
                            
                            
                            $index = array_search($menu['items'][$itemId]->id, array_column($unserialize_mnu, 'mnuID'));
                            
                            
               
                            
                            if ( $index > -1 )
                            {
                                $chk = "checked";
                                $fnct = 'unSetCheck2(' . $menu['items'][$itemId]->id . ')';
                                $class = "chked chkBoxDisable1";
                                
            
                            }
                            else
                            {
                                $chk = "";
                                $fnct = 'setCheck2(' . $menu['items'][$itemId]->id . ')';
                                $class = "chkBoxDisable1";
                                
            
                            }
                            if ($menu['items'][$itemId]->parent_id != 0)
                            {
            
                                
                                
                                $index1 = array_search($menu['items'][$itemId]->parent_id, array_column($unserialize_mnu, 'mnuID'));
                                
                                
            
                                
                                if ($index1>-1)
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
            
                            $stusbtn = '<input type="checkbox" class="'.$class.' '.$class1.'" name="chk' . $menu['items'][$itemId]->id . '" value="1" onChange="' . $fnct . '" ' . $chk . ' ' . $disble . '/>';
            
                            $html .= '<td>' . $stusbtn . '</td>';
            
                        
            
                        $html .= '<td>' . $status . '</td>';
                        if (isset($menu['parents'][$itemId]))
                        {
                            $html .= '</tr>';
                            $html .= createTreeView2($itemId, $menu, $unserialize_mnu);
                        }
                        $html .= '</tr>';
                    }
                }
                return $html;
            }
            ?>           
         <?php require_once ('../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>  
   </body>
</html>