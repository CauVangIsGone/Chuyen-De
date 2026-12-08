<?php
	require_once('dbhelper.php');
	require_once('utility.php');

	$cart = [];
	if(isset($_COOKIE['cart'])) {
		$json = $_COOKIE['cart'];
		$cart = json_decode($json, true);
	}
	$idList = [];
	foreach ($cart as $item) {
		$idList[] = $item['id'];
	}
	if(count($idList) > 0) {
		$idList = implode(',', $idList);
		//[2, 5, 6] => 2,5,6

		$sql = "select * from product where id in ($idList)";
		$cartList = executeResult($sql);
	} else {
		$cartList = [];
	}
?>
<!-- body -->
<section class="section section-divider white food-menu" id="food-menu">
<h2 class="h2 section-title">
            <span class="span">Your Cart</span>
          </h2>
<div class="container">
	<div class="row">
		<div class="col-md-12">
			<table class="w3-table-all ">
				<thead>
					<tr style="background-color:#f1f1f1;">
						<th style="padding-top:1rem;padding-bottom:1rem">No</th>
						<th>Thumbnail</th>
						<th>Product Name</th>
						<th>Quantity</th>
						<th>Price</th>
						<th>Total</th>
						<th width="50px"></th>
						
					</tr>
				</thead>
				<tbody>
<?php
	$count = 0;
	$total = 0;
	foreach ($cartList as $item) {
		$num = 0;
		foreach ($cart as $value) {
			if($value['id'] == $item['id']) {
				$num = $value['num'];
				break;
			}
		}
		$total += $num*$item['discount'];
		echo '
			<tr>
				<td>'.(++$count).'</td>
				<td style="align: center;padding:1rem;"><img src="'.$item['thumbnail'].'" style="height: 100px;display: block;
				margin-left: auto;
				margin-right: auto;"/></td>
				<td>'.$item['title'].'</td>
				<td>'.$num.'</td>
				<td>'.number_format($item['discount'], 0, ',', '.').' VNĐ</td>
				<td>'.number_format($num*$item['discount'], 0, ',', '.').' VNĐ</td>
				<td><button class="btn btn-danger" onclick="deleteCart('.$item['id'].')">Delete</button></td>
				
			</tr>';
	}
?>
				</tbody>
			</table>
			<p style="font-size: 30px; color: red; text-align:right;padding:1rem">
				Total: <?=number_format($total, 0, ',', '.')?> VNĐ
			</p>

			<a href="index.php?quanly=checkout">
				<button class="btn btn-success" style="width: 60%; font-size: 32px; margin:auto">Checkout</button>
			</a>
		</div>
	</div>
</div>
</section>
<script type="text/javascript">
	function deleteCart(id) {
		$.post('cookie.php', {
			'action': 'delete',
			'id': id
		}, function(data) {
			location.reload()
		})
	}

</script>
