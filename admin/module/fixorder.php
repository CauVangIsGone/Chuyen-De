<?php 
require_once  ('../db/dbhelper.php');

$id = $fullname = $email = $phonenum = $address = $note = $status = '';
if (!empty($_POST)) {
	if (isset($_POST['fullname'])) {
		$fullname = $_POST['fullname'];
        $fullname = str_replace('"', '\\"', $fullname);
	}
	if (isset($_POST['id'])) {
		$id = $_POST['id'];
	}
    if (isset($_POST['phonenum'])) {
		$phonenum = $_POST['phonenum'];
	}
    if (isset($_POST['email'])) {
		$email = $_POST['email'];
        $email = str_replace('"', '\\"', $email);
	}
    if (isset($_POST['address'])) {
		$address = $_POST['address'];
        $address = str_replace('"', '\\"', $address);
	}
	if (isset($_POST['status'])) {
		$status = $_POST['status'];
        $status = str_replace('"', '\\"', $status);
	}


	if (!empty($fullname)) {
		//Luu vao database
		if ($id != '') {
			$sql = 'update orders set fullname = "'.$fullname.'",phone_number = "'.$phonenum.'",email = "'.$email.'",address = "'.$address.'",status = "'.$status.'" where id = "'.$id.'"';
		} 


       // $created_at = $updated_at = date('Y-m-d H:s:i');
		//Luu vao database
		//if ($id == '') {
		//	$sql = 'insert into category(name) values ("'.$name.'", "'.$created_at.'", "'.$updated_at.'")';
		//} else {
		//	$sql = 'update category set name = "'.$name.'", updated_at = "'.$updated_at.'" where id = '.$id;
		//}

		execute($sql);


		die();

	}
}

if (isset($_GET['id'])) {
	$id       = $_GET['id'];
	$sql      = 'select * from orders where id = '.$id;
	$order = executeSingleResult($sql);
	if ($order != null) {
		$fullname = $order['fullname'];
        $phonenum = $order['phone_number'];
        $email = $order['email'];
        $address = $order['address'];
        $note = $order['note'];
		$status = $order['status'];
	}
}
?>

<main>


	<div class="container">
		<div class="panel panel-primary">
			<div class="panel-heading">
				<h2 class="text-center">Update Order Form</h2>
			</div>
			<div class="panel-body">
				<form method="post">
					<div class="form-group">
					<input type="text" name="id" value="<?=$id?>" hidden="false">
					  <label for="name">Full Name:</label>
					  <input required="true" type="text" class="form-control" id="fullname" name="fullname" value="<?=$fullname?>">
					</div>

                

                    <div class="form-group">
					  <label for="email">Email:</label>
					  <input required="true" type="text" class="form-control" id="email" name="email" value="<?=$email?>" >
					</div>

                    <div class="form-group">
					  <label for="phonenum">Phone Number:</label>
					  <input required="true" type="number" class="form-control" id="phonenum" name="phonenum" value="<?=$phonenum?>" >
					</div>

                    <div class="form-group">
					  <label for="address">Address:</label>
					  <input required="true" type="text" class="form-control" id="address" name="address" value="<?=$address?>" >
					</div>

					<div class="form-group">
					  <label for="status">Choose Status:</label>
					  <select class="form-control" id="status" name="status">
                        <option>--Choose Status--</option>
						<option value="Pending">Pending</option>
						<option value="Shipping">Shipping</option>
						<option value="Complete">Complete</option>
						
                      </select>
                      
					</div>

                    <!--<div class="form-group">
					  <label for="note">Note:</label>
					  <textarea class="form-control" rows="5" id="note" name="note" value="<?=$note?>"> </textarea>
					</div> -->

                    

					<button class="btn btn-success">Lưu</button>
				</form>
			</div>
		</div>
	</div>

    <script> 
        $(function(){
            $('#noteqwer').summernote({
                height: 250,   //set editable area's height
                codemirror: { // codemirror options
                theme: 'monokai'
                }
            });

        })
    </script>
</main>



