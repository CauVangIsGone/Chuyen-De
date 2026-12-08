<?php

use WindowsAzure\ServiceManagement\Models\Location;

require_once  ('../db/dbhelper.php');

$id = $name = '';
if (!empty($_POST)) {
	if (isset($_POST['name'])) {
		$name = $_POST['name'];
        $name = str_replace('"', '\\"', $name);
	}
	if (isset($_POST['id'])) {
		$id = $_POST['id'];
	}

	if (!empty($name)) {

		//Luu vao database
		if ($id == '') {
			$sql = 'insert into category(name) values ("'.$name.'")';
		} else {
			$sql = 'update category set name = "'.$name.'" where id = '.$id;
		}


       // $created_at = $updated_at = date('Y-m-d H:s:i');
		//Luu vao database
		//if ($id == '') {
		//	$sql = 'insert into category(name) values ("'.$name.'", "'.$created_at.'", "'.$updated_at.'")';
		//} else {
		//	$sql = 'update category set name = "'.$name.'", updated_at = "'.$updated_at.'" where id = '.$id;
		//}

		execute($sql);
		// header('Location:admin/index.php?qladmin=category');


		die();

	}
}

if (isset($_GET['id'])) {
	$id       = $_GET['id'];
	$sql      = 'select * from category where id = '.$id;
	$category = executeSingleResult($sql);
	if ($category != null) {
		$name = $category['name'];
	}
}
?>

<main>


	<div class="container">
		<div class="panel panel-primary">
			<div class="panel-heading">
				<h2 class="text-center" style="margin-top: 30px">Add And Update Categories</h2>
			</div>
			<div class="panel-body">
				<form method="post">
					<div class="form-group">
					  <label for="name">Tên Danh Mục:</label>
					  <input type="text" name="id" value="<?=$id?>" hidden="false">
					  <input required="true" type="text" class="form-control" id="name" name="name" value="<?=$name?>">
					</div>
					<button class="btn btn-success">Lưu</button>
				</form>
			</div>
		</div>
	</div>
</main>



