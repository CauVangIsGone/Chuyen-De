<?php
include "dbhelper.php";
require_once('utility.php');
require "carbon/autoload.php";
	use Carbon\Carbon;
	$now = Carbon::now('Asia/Ho_Chi_Minh');

$id = $name = $email = $phone_number = $address = $password = '';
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

        $created_at = $now;
		$updated_at = $now;
		//Luu vao database
		if ($id == '') {
			$sql = 'insert into user(name, email, phone_number, address, password, created_at, updated_at) values ("'.$name.'", "'.$email.'", "'.$phone_number.'", "'.$address.'", "'.$password.'", "'.$created_at.'", "'.$updated_at.'")';
		}
        //  else {
		// 	$sql = 'update user set name = "'.$name.'", updated_at = "'.$updated_at.'", email = "'.$email.'", phone_number = "'.$phone_number.'", address = "'.$address.'", password = "'.$password.'"  where id = '.$id;
		// }

		execute($sql);

        header('Location: index.php?quanly=prelogin');

		die();

	}
}

?>


<section class="section section-divider white food-menu" id="food-menu">
<h2 class="h2 section-title">
            <span class="span">Sign Up</span>
          </h2>
<form method="post">
<div class="container">
	<div class="row">
		<div class="col-md-7" style="margin: auto;">

			<div class="form-group">
            <input type="hidden" name="id" value="<?=$id?>" hidden="false">
			  <label for="usr">Name:</label>
			  <input required="true" type="text" class="form-control w3-input w3-border" id="usr" name="name" >
			</div>
            <div class="form-group">
			  <label for="address">Password:</label>
			  <input type="password" class="form-control w3-input w3-border" id="address" name="password" >
			</div>
			<div class="form-group">
			  <label for="email">Email:</label>
			  <input required="true" type="email" class="form-control w3-input w3-border" id="email" name="email" >
			</div>
			<div class="form-group">
			  <label for="phone_number">Phone Number:</label>
			  <input type="text" class="form-control w3-input w3-border" id="phone_number" name="phone_number" >
			</div>
			<div class="form-group">
			  <label for="address">Address:</label>
			  <input type="text" class="form-control w3-input w3-border" id="address" name="address" >
			</div>

		
			<button class="btn btn-success" style="width: 20%;  margin:2rem auto">Sign Up</button>
		</div>
	</div>
</div>
</form>
<a href="index.php?quanly=prelogin" style="margin-top: 1rem;"><p>Already have an account? Login now.</p></a>
</section>






