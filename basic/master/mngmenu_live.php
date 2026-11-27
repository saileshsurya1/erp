<?php require_once ('../auth.php'); ?>
<?php require_once ('../config.php'); ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Manage Live Menu : Suryam Group</title>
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
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script>
         $(document).ready(function() { 
           startclock ();
         })
      </script>
      <script type="text/javascript">
         function updateStatusDective(id){
             $.ajax({url: "update_status_deactive.php",
             type: 'POST', 
             data: { id: id },  
                 success: function(result) { 
                 
                 alert(result);
                 window.location.reload();
                 $('#delmsg').html(result);
                     }});
         }
         function updateStatusActive(id){
             $.ajax({url: "update_live_status_active.php",
             type: 'POST', 
             data: { id: id },  
                 success: function(result) { 
                 
                 alert(result);
                 window.location.reload();
                 $('#delmsg').html(result);
                     }});
         }
         function managePosition(){
             $.ajax({
                         type: 'post',
                         url: 'position_live_menu.php',
                         data: $('form').serialize(),
                         success: function (response) {                        
                             if(response==1) {                            
                                 $("#delmsg").html("All Orders are set");
                                 
                             }
                             else {
                                 $("#delmsg").html("Duplicate order is found!");
                               
                             }
                            
         
                         }
                     });
         }
         
      </script>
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
                  <h4 class="page-header">Manage Live Menu</h4>
               </div>
               <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
               <!-- Body Starts Here --> 
               <i id="delmsg" style="color:#D71313;"></i>   
               <div class="col-lg-12">
                  <div class="panel panel-default">
                     <div class="panel-heading">
                        <span><button onClick='javascript:location.href="addlivemenu.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD LIVE MENU</button>
                        </span> 
                        <span style="margin-left:1em;"><button onClick='managePosition();' class="btn btn-success btn-xs" style="font-weight: bold;">SAVE AS ORDER</button>
                        </span> 
                     </div>
                     <!-- /.panel-heading -->
                     <div class="panel-body">
                        <form>
                           <table class="table table-striped" id="collapsed">
                              <thead>
                                 <tr>
                                    <th>Menu Name</th>
                                    <th>Order</th>
                                    <th>Status</th>
                                    <th>Super Menu</th>                                    
                                    <th>Operations</th>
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
                                    echo createTreeView(0, $menus, $con);
                                    ?>
                              </tbody>
                           </table>
                        </form>
                        <?php
                           function createTreeView($parent, $menu, $con)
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

                                       $res1 = mysqli_query($con, "SELECT `menu_nme` FROM `master_live_menu`  WHERE `id` = ".$menu['items'][$itemId]->super_menu);

                                       $fetch16 = mysqli_fetch_object($res1);

                                       $supermnu1 = $fetch16->menu_nme;
                                       
                                       if ($menu['items'][$itemId]->active_status == '1')
                                       {
                                           $stusbtn = '<a onClick="updateStatusDective(' . $menu['items'][$itemId]->id . ')" href="javascript:void(0)" style="text-decoration:none;" class="btn btn-danger btn-xs"><b>Inactive</b></a>';
                                       }
                                       else
                                       {
                                            $stusbtn = '<a onClick="updateStatusActive(' . $menu['items'][$itemId]->id . ')" href="javascript:void(0)" style="text-decoration:none;" class="btn btn-success btn-xs"><b>Active</b></a>';
                                           
                                       }
                           
                                       $html .= '<td>' . $menu['items'][$itemId]->menu_nme . '</td>';
                                       $html .= '<td><input style="width: 100px;" type="text" class="form-control" name="position' . $menu['items'][$itemId]->id . '" value="' . $menu['items'][$itemId]->position . '" /></td>';
                                       $html .= '<td>' . $status . '</td>';
                                       $html .= '<td>' . $supermnu1 . '</td>';
                                       
                                       $html .= '<td><div class="btn-group inline"><a href="addlivemenu.php?id=' . $menu['items'][$itemId]->id . '" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>' . $stusbtn . '</div></td>';
                           
                                       if (isset($menu['parents'][$itemId]))
                                       {
                                           $html .= '</tr>';
                                           $html .= createTreeView($itemId, $menu, $con);
                                       }
                                       $html .= '</tr>';
                                   }
                               }
                               return $html;
                           }
                           ?>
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
         <?php require_once ('../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
      <script>
         $(document).ready(function () {            
             $('#collapsed').simpleTreeTable({
                 collapsed: true
               });
         });
      </script>
   </body>
</html>