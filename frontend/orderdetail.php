<?php
	require_once('dbhelper.php');
	require_once('utility.php');

if (isset($_GET['id'])) {
	$uid       = $_GET['id'];
	$sql      = 'select order_details.price, order_details.num, order_details.total_money, product.title from order_details INNER join product on product.id = order_details.product_id where order_details.order_id = '.$uid;
	$orderdetail = executeResult($sql);
	// if ($orderdetail != null) {
	// 	$productid = $orderdetail['product_id'];
    //     $price = $orderdetail['price'];
    //     $num = $orderdetail['num'];
    //     $total = $orderdetail['total_money'];
	// }
}


?>
<section class="section section-divider white food-menu" id="food-menu">
<h2 class="h2 section-title">
            <span class="span">Your Order Info</span>
          </h2>
<div class="container">
	<div class="row">
		<div class="col-md-12">
			<table class="w3-table-all ">
				<thead>
					<tr style="background-color:#f1f1f1;">
						<th style="padding-top:1rem;padding-bottom:1rem">No</th>
						<!-- <th>Thumbnail</th> -->
						<th>Product Name</th>
						<th>Quantity</th>
						<th>Price</th>
						<th>Total</th>
						<!-- <th width="50px"></th> -->
					</tr>
				</thead>
				<tbody>
<?php
	$count = 0;
	// $total = 0;
	// foreach ($cartList as $item) {
	// 	$num = 0;
	// 	foreach ($cart as $value) {
	// 		if($value['id'] == $item['id']) {
	// 			$num = $value['num'];
	// 			break;
	// 		}
	// 	}
	// 	$total += $num*$item['discount'];
    foreach ($orderdetail as $item) {
		echo '
			<tr>
				<td style="padding: 2rem 2rem;">'.(++$count).'</td>
				
				<td >'.$item['title'].'</td>
				<td>'.$item['num'].'</td>
				<td>'.number_format($item['price'], 0, ',', '.').' VNĐ</td>
				<td>'.number_format($item['total_money'], 0, ',', '.').' VNĐ</td>
				
			</tr>';
	}
?>
				</tbody>
			</table>

		</div>
	</div>
</div>
</section>