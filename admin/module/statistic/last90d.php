<?php
require_once  ('../db/dbhelper.php');
require('../carbon/autoload.php');

use Carbon\Carbon;
use Carbon\CarbonInterval;


$now = Carbon::now('Asia/Ho_Chi_Minh')->toDateTimeString();
$subdays = Carbon::now('Asia/Ho_Chi_Minh')->subdays(90)->toDateTimeString();

?>
<main>
	
	<div class="container">
		<div class="panel panel-primary">
			<div class="panel-heading">
            <h2 class="text-center" style="margin-top: 35px; margin-bottom: 35px;">Last 90 Days</h2>
			</div>
			<div class="panel-body">

				<table class="table table-bordered table-hover">
					<thead>
						<tr>
							<th width="50px">No</th>
							<th>Order ID</th>
                            <th>Order Date</th>
                            <th>Total Money</th>


						</tr>
					</thead>
					<tbody>
<?php

//Lay danh sach danh muc tu database
$sql          = "select * from orders where order_date between '$subdays' AND '$now'";
$ordersList = executeResult($sql);




$total = 0;


$index = 1;
foreach ($ordersList as $item) {
    $total += $item['total_money'];
	echo '<tr>
				<td>'.($index++).'</td>
				<td>'.$item['id'].'</td>
                <td>'.$item['order_date'].'</td>
                <td>'.$item['total_money'].' VND</td>

			</tr>';
            
}
?>
					</tbody>
				</table>
                <p style="font-size: 30px; color: red">
                    Total Revenue: <?=number_format($total, 0, ',', '.')?> VND
                </p>
			</div>
		</div>
	</div>

	
</main>
