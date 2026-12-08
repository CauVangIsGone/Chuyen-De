<?php

include "dbhelper.php";
require_once('utility.php');
require "carbon/autoload.php";
	use Carbon\Carbon;
	$now = Carbon::now('Asia/Ho_Chi_Minh');


//Từ Session
$sid = $sname = $semail =$sphonenumber = $saddress = $spassword = '';
if (isset($_SESSION['id'])){
    $sid     = $_SESSION['id'];
}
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
if (isset($_SESSION['password'])){
    $spassword     = $_SESSION['password'];
}


$id = $name = $email = $phone_number = $address = $role_id = '';
if (!empty($_POST)) {
	if (isset($_POST['name'])) {
		$name = $_POST['name'];
        $name = str_replace('"', '\\"', $name);
	}
	if (isset($_POST['id'])) {
		$id = $_POST['id'];
	}
    if (isset($_POST['email'])) {
		$email = $_POST['email'];
        $email = str_replace('"', '\\"', $email);
	}
    if (isset($_POST['phone_number'])) {
		$phone_number = $_POST['phone_number'];
	}
    if (isset($_POST['address'])) {
		$address = $_POST['address'];
        $address = str_replace('"', '\\"', $address);
	}
    if (isset($_POST['password'])) {
		$password = $_POST['password'];
        $password = str_replace('"', '\\"', $password);
	}



	if (!empty($name)) {


		$updated_at = $now;
		//Luu vao database
		if ($id == '') {
			$sql = 'insert into user(name, email, phone_number, address, password, updated_at) values ("'.$name.'", "'.$email.'", "'.$phone_number.'", "'.$address.'", "'.$password.'", "'.$updated_at.'")';
		} else {
			$sql = 'update user set name = "'.$name.'", updated_at = "'.$updated_at.'", email = "'.$email.'", phone_number = "'.$phone_number.'", address = "'.$address.'", password = "'.$password.'"  where id = '.$id;
		}

		execute($sql);


        // unset($_SESSION['id']);
        unset($_SESSION['name']);
        unset($_SESSION['email']);
        unset($_SESSION['phone_number']);
        unset($_SESSION['address']);
        unset($_SESSION['password']);
        $kq=getuserinfobyid($sid);
        // $_SESSION['id']=$kq[0]['id'];
        $_SESSION['name']=$kq[0]['name'];
        $_SESSION['email']=$kq[0]['email'];
        $_SESSION['phone_number']=$kq[0]['phone_number'];
        $_SESSION['address']=$kq[0]['address'];
        $_SESSION['password']=$kq[0]['password'];

        header('Location: index.php');

		die();

	}
}



?>

<section class="section section-divider white food-menu" id="food-menu">
<h2 class="h2 section-title">
            <span class="span">Your Info And Orders</span>
          </h2>
<!-- <form method="post"> -->
<div class="container">
	<div class="row">
	<!-- <form method="post"> -->
		<div class="col-md-4" style="margin: auto;">
		<form method="post">
			<h2 >Update Info</h2>

			<div class="form-group">
            <input type="hidden" name="id" value="<?=$sid?>" hidden="false">
			  <label for="usr">Name:</label>
			  <input required="true" type="text" class="form-control w3-input w3-border" id="usr" name="name" value="<?=$sname?>">
			</div>
            <div class="form-group">
			  <label for="address">Password:</label>
			  <input type="password" class="form-control w3-input w3-border" id="address" name="password" value="<?=$spassword?>">
			</div>
			<div class="form-group">
			  <label for="email">Email:</label>
			  <input required="true" type="email" class="form-control w3-input w3-border" id="email" name="email" value="<?=$semail?>">
			</div>
			<div class="form-group">
			  <label for="phone_number">Phone Number:</label>
			  <input type="text" class="form-control w3-input w3-border" id="phone_number" name="phone_number" value="<?=$sphonenumber?>">
			</div>
			<div class="form-group">
			  <label for="address">Address:</label>
			  <input type="text" class="form-control w3-input w3-border" id="address" name="address" value="<?=$saddress?>">
			</div>

		
			<button class="btn btn-success" style="width: 50%; font-size: 24px; margin:auto">Complete</button>
		</form>
		</div>
		<!-- </form> -->
		<div class="col-md-7" >
		<h2 style="margin-bottom: 2rem;">Your Orders</h2>
		<table class="w3-table-all ">
				<thead>
					<tr style="background-color:#f1f1f1;">
						<th style="padding-top:1rem;padding-bottom:1rem">No</th>
						<th>Order ID</th>
						<th>Address</th>
						<th>Order Date</th>
						<th>Status</th>
						<th>Total Money</th>
						<th width="50px"></th>
					</tr>
				</thead>
				<tbody>

				<?php

//Lay danh sach don hang cua user nay
$sql          = "select * from orders where orders.user_id ='$sid' ";
$orderList = executeResult($sql);

$index = 1;
foreach ($orderList as $item) {
	echo '<tr>
				<td>'.($index++).'</td>
                <td style="padding:1rem">'.$item['id'].'</td>
                <td>'.$item['address'].'</td>
                <td>'.$item['order_date'].'</td>
				<td>'.$item['status'].'</td>
                <td>'.$item['total_money'].'</td>
                
				<td>
					<a href="index.php?quanly=orderdetail&id='.$item['id'].'"><button class="btn " style="padding-inline:1rem">Detail</button></a>
					
				</td>

			</tr>';
}
?>


                    </tbody>
				</table>
	</div>
	<!-- <button class="btn btn-success" style="width: 30%; font-size: 28px; margin:auto">Complete</button> -->
</div>
<!-- </form> -->
</section>






