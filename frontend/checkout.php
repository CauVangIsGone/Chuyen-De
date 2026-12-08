<?php
	require_once('dbhelper.php');
	require_once('utility.php');
    require_once('api/checkout-form.php');
	require "carbon/autoload.php";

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

	//Từ Session
	$sname = $semail =$sphonenumber = $saddress = '';
	if (isset($_SESSION['name'])){
		$sname     = $_SESSION['name'];
	}
	if (isset($_SESSION['email'])){
		$semail     = $_SESSION['email'];
	}
	if (isset($_SESSION['phone_number'])){
		$sphonenumber     = $_SESSION['phone_number'];
	}
	if (isset($_SESSION['address'])){
		$saddress     = $_SESSION['address'];
	}
	
?>
<!-- body -->
<section class="section section-divider white food-menu" id="food-menu">
<h2 class="h2 section-title">
            <span class="span">Check Out</span>
          </h2>
<form method="post">
<div class="container">
	<div class="row">
		<div class="col-md-4">
			<h2>Shipping Information</h2>
			<div class="form-group">
			  <label for="usr">Name:</label>
			  <input required="true" type="text" class="form-control w3-input w3-border" id="usr" name="fullname" value="<?=$sname?>">
			</div>
			<div class="form-group">
			  <label for="email">Email:</label>
			  <input required="true" type="email" class="form-control w3-input w3-border" id="email" name="email" value="<?=$semail?>">
			</div>
			<div class="form-group">
			  <label for="phone_number">Phone Number:</label>
			  <input required="true" type="text" class="form-control w3-input w3-border" id="phone_number" name="phone_number" value="<?=$sphonenumber?>">
			</div>
			<div class="form-group">
			  <label for="address">Address:</label>
			  <input required="true" type="text" class="form-control w3-input w3-border" id="address" name="address" value="<?=$saddress?>">
			</div>
			<div class="form-group">
			  <label for="note">Note:</label>
			  <textarea class="form-control w3-input w3-border" rows="3" name="note" id="note"></textarea>
			</div>
		</div>
		<div class="col-md-2" style="margin: 0px 2.5rem;">
		<h2>Payment Methods</h2>
		<div class="form-check">
		  <input class="form-check-input" type="radio" name="payment" id="exampleRadios1" value="tienmat" checked>
		  <label class="form-check-label" for="exampleRadios1" >
		    COD
		  </label>
		</div>
		
		<div class="form-check">
		  <input class="form-check-input" type="radio" name="payment" id="exampleRadios4" value="vnpay">
		  <label class="form-check-label" for="exampleRadios4">
		    Vnpay
		  </label>
		</div>

		<div class="form-check">
		  <input class="form-check-input" type="radio" name="payment" id="exampleRadios2" value="momo" >
		  <label class="form-check-label" for="exampleRadios2" >
		    Momo
		  </label>
		</div>
		</div>

		<div class="col-md-5">
			<h2 class="mb-1">Cart</h2>
			<table class="w3-table-all mb-1">
				<thead>
					<tr style="background-color:#f1f1f1">
						<th style="padding-top:1rem;padding-bottom:1rem">No</th>
						<th>Product Name</th>
						<th>Quantity</th>
						<th>Price</th>
						<th>Total</th>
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
				<td style="padding: 1rem;">'.$item['title'].'</td>
				<td>'.$num.'</td>
				<td>'.number_format($item['discount'], 0, ',', '.').'</td>
				<td>'.number_format($num*$item['discount'], 0, ',', '.').'</td>
			</tr>';
	}
?>
				</tbody>
			</table>
			<p style="font-size: 30px; color: red">
				Total: <?=number_format($total, 0, ',', '.')?>
			</p>

			<!-- <button class="btn btn-success" style="width: 70%; font-size: 32px; margin:auto">Complete</button> -->
			<input class="btn btn-success" style="width: 70%; font-size: 32px; margin:auto" type="submit" name="redirect" id="redirect" value="Complete">
		</div>
	</div>
</div>
</form>
</section>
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
