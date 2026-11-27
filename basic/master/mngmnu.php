<ul class="nav nav-list">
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
      echo createTreeView(0, $menus);
      ?>
</ul>
</div>
<?php
   function createTreeView($parent, $menu)
   {
       $html = "";
       if (isset($menu['parents'][$parent]))
       {
           foreach ($menu['parents'][$parent] as $itemId)
           {
               $html .= '<li>';
               if (isset($menu['parents'][$itemId]))
               {
                   $html .= '<div class="tree-toggler nav-header">';
                   //$html .= $menu['items'][$itemId]->menu_nme;
                   if ($menu['items'][$itemId]->status == '1')
                   {
                       $status = 'Active';
                   }
                   else
                   {
                       $status = 'Deactive';
                   }
                   if ($menu['items'][$itemId]->status == '1')
                   {
                       $stusbtn = '<a href="mngmenu.php?id=' . $menu['items'][$itemId]->id . '&action_id=active" style="text-decoration:none;" class="btn btn-success btn-xs" onClick="return confirm(\'Are you sure you want to inactive this data?\');" ><b>Active</b></a>';
                   }
                   else
                   {
                       $stusbtn = '<a href="mngmenu.php?id=' . $menu['items'][$itemId]->id . '&action_id=inactive" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm(\'Are you sure you want to active this data?\');" ><b>Inactive</b></a>';
                   }
                   $html .= '<div class="row form-group">';
                   $html .= '<div class="col-lg-6">' . $menu['items'][$itemId]->menu_nme . '</div>';
                   $html .= '<div class="col-lg-2"><input style="width: 100px;" type="text" class="form-control" name="position" value="' . $menu['items'][$itemId]->position . '" /></div>';
                   $html .= '<div class="col-lg-2">' . $status . '</div>';
                   $html .= '<div class="col-lg-2"><div class="btn-group inline"><a target="_blank" href="addmenu.php?id=' . $menu['items'][$itemId]->id . '" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>' . $stusbtn . '</div></div>';
                   $html .= '</div>';
                   $html .= '</div>';
                   $html .= '<ul class="nav nav-list tree">';
               }
               else
               {
                   if ($menu['items'][$itemId]->status == '1')
                   {
                       $status = 'Active';
                   }
                   else
                   {
                       $status = 'Deactive';
                   }
                   if ($menu['items'][$itemId]->status == '1')
                   {
                       $stusbtn = '<a href="mngmenu.php?id=' . $menu['items'][$itemId]->id . '&action_id=active" style="text-decoration:none;" class="btn btn-success btn-xs" onClick="return confirm(\'Are you sure you want to inactive this data?\');" ><b>Active</b></a>';
                   }
                   else
                   {
                       $stusbtn = '<a href="mngmenu.php?id=' . $menu['items'][$itemId]->id . '&action_id=inactive" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm(\'Are you sure you want to active this data?\');" ><b>Inactive</b></a>';
                   }
                   $html .= '<div class="row form-group">';
                   $html .= '<div class="col-lg-6">' . $menu['items'][$itemId]->menu_nme . '</div>';
                   $html .= '<div class="col-lg-2"><input type="text" style="width: 100px;" name="position" class="form-control" value="' . $menu['items'][$itemId]->position . '" /></div>';
                   $html .= '<div class="col-lg-2">' . $status . '</div>';
                   $html .= '<div class="col-lg-2"><div class="btn-group inline"><a target="_blank" href="addmenu.php?id=' . $menu['items'][$itemId]->id . '" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>' . $stusbtn . '</div></div>';
                   $html .= '</div>';
                   $html .= '<li>';
               }
               if (isset($menu['parents'][$itemId]))
               {
                   $html .= createTreeView($itemId, $menu);
                   $html .= "</ul></li>";
               }
           }
       }
       return $html;
   }
   ?>