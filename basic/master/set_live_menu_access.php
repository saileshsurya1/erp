<?php include ("../config.php"); ?>
<?php
if (isset($_POST['id']))
{
    $id = $_POST['id'];
    $deptid = $_POST['deptid'];
    $usertype = $_POST['usertype'];
    $acsestus = $_POST['acsestus'];
    if ($acsestus == 1)
    {
        if ($usertype == 1)
        {
            $del = "UPDATE `master_live_menu_access` SET `status`='1' WHERE `mnu_id`=" . $id . " AND `dept_id` = " . $deptid;
            $delsql = mysqli_query($con, $del);
            $menus = array(
                'items' => array() ,
                'parents' => array()
            );
            $selqry = mysqli_query($con, "SELECT T1.`id`, T1.`parent_id` FROM `master_live_menu` AS T1 INNER JOIN (SELECT `id` FROM `master_menu` WHERE `parent_id` = $id) AS T2 ON T2.`id` = T1.`parent_id` OR T1.`parent_id` = $id GROUP BY T1.`id`");
            //$selqry=mysqli_query($con,"SELECT * FROM `master_menu` WHERE `parent_id`=".$vlg);
            while ($getdata = mysqli_fetch_object($selqry))
            {
                $menus['items'][$getdata->id] = $getdata;
                $menus['parents'][$getdata->parent_id][] = $getdata->id;
            }
            updateAccess($id, $menus, $con, $deptid);
            echo $delmsg = "Menu Access is Activated.";

        }
    }
}
if (isset($_POST['roleId']))
{
    $roleId = $_POST['roleId'];
    $deptId = $_POST['deptId'];
    $empId = $_POST['empId'];
    $result1 = mysqli_query($con, "DELETE `master_live_emp_mnu_access`  WHERE `emp_id` = '$empId'");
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
                           echo createTreeView(0, $menus, $roleId, $deptId, $con);
}
    function updateAccess($parent, $menu, $con, $deptid)
    {
        if (isset($menu['parents'][$parent]))
        {
            foreach ($menu['parents'][$parent] as $itemId)
            {
                $sql = mysqli_query($con, "SELECT * FROM `master_live_menu` WHERE `parent_id` = " . $itemId);
                while ($fetchsql = mysqli_fetch_object($sql))
                {
                    $getId = $fetchsql->id;
                    $del2 = "UPDATE `master_live_menu_access` SET `status`='1' WHERE `mnu_id`=" . $getId . " AND `dept_id` = " . $deptid;
                    $delsql = mysqli_query($con, $del2);

                }
                $del1 = "UPDATE `master_live_menu_access` SET `status`='1' WHERE `mnu_id`=" . $itemId . " AND `dept_id` = " . $deptid;
                $delsql = mysqli_query($con, $del1);
                if (isset($menu['parents'][$itemId]))
                {
                    updateAccess($itemId, $menu, $con, $deptid);
                }
            }

        }
    }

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
                     $query1 = mysqli_query($con, "SELECT * FROM `master_live_menu_access` WHERE `dept_id`=" . $dept . " AND `role`=" . $role);
                     $sql1 = mysqli_fetch_object($query1);
                     $arr = unserialize($sql1->mnu_id);
                     $index = array_search($menu['items'][$itemId]->id, array_column($arr, 'mnuID'));
                     $acc_type = $arr[$index]['accType'];

                     $query4 = mysqli_query($con, "SELECT * FROM `master_live_menu_access` WHERE `dept_id`='0'");
                     $sql4 = mysqli_fetch_object($query4);
                     $arr4 = unserialize($sql4->mnu_id);
                     $index4 = array_search($menu['items'][$itemId]->id, array_column($arr4, 'mnuID'));
                     $acc_type4 = $arr4[$index4]['accType'];
         
                     //$acc_type = $sql1->acc_type;
                     if ($acc_type4 == '1')
                     {
                         $chk = "checked";
                         $fnct = 'unSetCheck(' . $menu['items'][$itemId]->id . ')';
                         $class = "chkBoxDisable";
         
                     }
                     else if ($acc_type == '1')
                     {
                         $chk = "checked";
                         $fnct = 'unSetCheck(' . $menu['items'][$itemId]->id . ')';
                         $class="chkBoxDisable";
         
                     }
                     else
                     {
                         $chk = "";
                         $fnct = 'setCheck(' . $menu['items'][$itemId]->id . ')';
                         $class="";
         
                     }
                     if ($menu['items'][$itemId]->parent_id != 0)
                     {
         
                         //$query2 = mysqli_query($con, "SELECT * FROM `master_menu_access` WHERE `mnu_id`= " . $menu['items'][$itemId]->parent_id . " AND `dept_id`=" . $deptid . " AND `role`=" . $role);
                         $query2 = mysqli_query($con, "SELECT * FROM `master_live_menu_access` WHERE `dept_id`=" . $dept . " AND `role`=" . $role);
         
                         $sql2 = mysqli_fetch_object($query2);
         
                         $arr1 = unserialize($sql2->mnu_id);
                         $index1 = array_search($menu['items'][$itemId]->parent_id, array_column($arr, 'mnuID'));
                         $acc_type1 = $arr1[$index1]['accType'];

                         $query5 = mysqli_query($con, "SELECT * FROM `master_live_menu_access` WHERE `dept_id`='0'");
         
                         $sql5 = mysqli_fetch_object($query5);
         
                         $arr5 = unserialize($sql5->mnu_id);
                         $index5 = array_search($menu['items'][$itemId]->parent_id, array_column($arr5, 'mnuID'));
                         $acc_type5 = $arr5[$index5]['accType'];
         
                         //$acc_type1 = $sql2->acc_type;
                         if (isset($acc_type5) && $acc_type5 == '1')
                         {
                             $disble = "";
                         }
                         else if (isset($acc_type1) && $acc_type1 == '1')
                         {
                             $disble = "";
                         }
                         else
                         {
                             $disble = "disabled";
                         }
                     }
         
                     $stusbtn = '<input type="checkbox" class="'.$class.'" name="chk' . $menu['items'][$itemId]->id . '" value="1" onChange="' . $fnct . '" ' . $chk . ' ' . $disble . ' />';
         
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
?>

<script>
                  $(document).ready(function () {            
                      $('#collapsed').simpleTreeTable({
                          collapsed: true
                        });
                  });
               </script> 
