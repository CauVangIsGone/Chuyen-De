<?php

use WindowsAzure\ServiceManagement\Models\Location;
require "../carbon/autoload.php";
	use Carbon\Carbon;
	$now = Carbon::now('Asia/Ho_Chi_Minh');


require_once  ('../db/dbhelper.php');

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
    if (isset($_POST['role_id'])) {
		$role_id = $_POST['role_id'];
	}


	if (!empty($name)) {

		$created_at = $now;
		$updated_at = $now;
		//Luu vao database
		if ($id == '') {
			$sql = 'insert into user(name, email, phone_number, address, role_id , created_at, updated_at) values ("'.$name.'", "'.$email.'", "'.$phone_number.'", "'.$address.'", "'.$role_id.'", "'.$created_at.'", "'.$updated_at.'")';
		} else {
			$sql = 'update user set name = "'.$name.'", updated_at = "'.$updated_at.'", email = "'.$email.'", phone_number = "'.$phone_number.'", address = "'.$address.'", role_id = "'.$role_id.'"  where id = '.$id;
		}



		execute($sql);



		die();

	}
}

if (isset($_GET['id'])) {
	$id       = $_GET['id'];
	$sql      = 'select * from user where id = '.$id;
	$user = executeSingleResult($sql);
	if ($user != null) {
		$name = $user['name'];
        $email = $user['email'];
        $phone_number = $user['phone_number'];
        $address = $user['address'];
        $role_id = $user['role_id'];


	}
}
?>

<main>


	<div class="container">
		<div class="panel panel-primary">
			<div class="panel-heading">
				<h2 class="text-center" style="margin-top: 30px">Update User Info</h2>
			</div>
			<div class="panel-body">
				<form method="post">
					<div class="form-group">

					  <label for="name">User Name:</label>
					  <input type="text" name="id" value="<?=$id?>" hidden="false">
					  <input required="true" type="text" class="form-control" id="name" name="name" value="<?=$name?>">
					</div>

                    <div class="form-group">
					  <label for="price">Choose Role:</label>
					  <select class="form-control" id="id_category" name="role_id">
                        <option>--Choose Role--</option>
                            <?php 
                            $sql          = 'select * from role';
                            $roleList = executeResult($sql);

                            foreach ($roleList as $item){
                                if($item['id'] == $role_id){
                                    echo '<option selected value="'.$item['id'].'">'.$item['name'].'</option>';
                                }else{
                                    echo '<option value="'.$item['id'].'">'.$item['name'].'</option>';
                                }
                            }
                        
                        
                            ?>
                      </select>
                      
					</div>

                    <div class="form-group">
					  <label for="thumbnail">Email:</label>
					  <input required="true" type="text" class="form-control" id="email" name="email" value="<?=$email?>">
					</div>

                    <div class="form-group">
					  <label for="thumbnail">Phone Number:</label>
					  <input required="true" type="text" class="form-control" id="phone_number" name="phone_number" value="<?=$phone_number?>">
					</div>

                    <div class="form-group">
					  <label for="thumbnail">Address:</label>
					  <input required="true" type="text" class="form-control" id="address" name="address" value="<?=$address?>">
					</div>


                    

					<button class="btn btn-success">Lưu</button>
				</form>
			</div>
		</div>
	</div>
<!-- 
    <script> 
        $(function(){
            $('#descr').summernote({
                height: 250,   //set editable area's height
                codemirror: { // codemirror options
                theme: 'monokai'
                }
            });

        })
    </script> -->
</main>



