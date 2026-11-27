<?php

include "../../config.php";

$m_id = $_POST['mat_id'];


$select_query = "SELECT x.*,y.`inventory_name` as `inv_name` FROM `prj_material_inventory` x, `prj_inventory` y, `prj_material` z WHERE x.`inventory_name` = y.`id` and z.`material_name` = $m_id AND x.`material_name`= z.id";


$result = mysqli_query($con,$select_query);

$html = '<div>';
while($row = mysqli_fetch_array($result)){
    $invenname = $row['inv_name'];
    $quantity = $row['quantity'];
    
    
    $html .= "<span class='head'><b>Inventory Name :</b> </span><span>".$invenname."</span><br/>";
    $html .= "<span class='head'><b>Quantity :</b> </span><span>".$quantity." Nos</span><br/>";
    
}
$html .= '</div>';

echo $html;
?>