<?php
if(isset($_POST['year'])){
    $year = intval($_POST['year']);

    // Create a DateTime object for the first day of the year
    $date = new DateTime($year . '-01-01');

    // Create an array to store Sundays
    $sundays = array();

    // Loop through each day of the year
    while ($date->format('Y') == $year) {
        // Check if the current day is a Sunday
        if ($date->format('l') == 'Sunday') {
            // Add the Sunday to the array
            $sundays[] = $date->format('d-m-Y');
        }

        // Move to the next day
        $date->modify('+1 day');
    }

    // Output the Sundays in four side-by-side td elements
    echo '<div class="table-responsive">';
    echo '<table class="table table-bordered">';
    echo '<thead class="bg-primary">
	    		<tr>
					<th class="text-center">Sunday Date 1</th>
					<th class="text-center">Sunday Date 2</th>
					<th class="text-center">Sunday Date 3</th>
					<th class="text-center">Sunday Date 4</th>
				</tr>
			</thead>';
    echo '<tbody class="text-center">';

    // Iterate through the Sundays, displaying four dates per row
    for ($i = 0; $i < count($sundays); $i += 4) {
        echo '<tr>';
        for ($j = 0; $j < 4; $j++) {
            if ($i + $j < count($sundays)) {
                echo '<td>' . $sundays[$i + $j] . '</td>';
            } else {
                // If there is no Sunday, add an empty td
                echo '<td></td>';
            }
        }
        echo '</tr>';
    }

    echo '</tbody>';
    echo '</table>';
    echo '</div>';
} else {
    // If the 'year' parameter is not set in the POST request
    echo 'Please provide a valid year.';
}
?>

