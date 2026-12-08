<?php

use WindowsAzure\ServiceManagement\Models\Location;
require "../carbon/autoload.php";
	use Carbon\Carbon;
	$now = Carbon::now('Asia/Ho_Chi_Minh');


require_once  ('../db/dbhelper.php');

$id = $price = $title = $discount = $thumbnail = $descr = $id_category = '';
if (!empty($_POST)) {
	if (isset($_POST['title'])) {
		$title = $_POST['title'];
        $title = str_replace('"', '\\"', $title);
	}
	if (isset($_POST['id'])) {
		$id = $_POST['id'];
	}
    if (isset($_POST['price'])) {
		$price = $_POST['price'];
	}
    if (isset($_POST['discount'])) {
		$discount = $_POST['discount'];
	}
    if (isset($_POST['thumbnail'])) {
		$thumbnail = $_POST['thumbnail'];
        $thumbnail = str_replace('"', '\\"', $thumbnail);
	}
    if (isset($_POST['descr'])) {
		$descr = $_POST['descr'];
        $descr = str_replace('"', '\\"', $descr);
	}
    if (isset($_POST['id_category'])) {
		$id_category = $_POST['id_category'];
	}


	if (!empty($title)) {
        // $created_at = $updated_at = date('Y-m-d H:s:i');
		$created_at = $now;
		$updated_at = $now;
		//Luu vao database
		if ($id == '') {
			$sql = 'insert into product(title, thumbnail, price, discount, description, category_id , created_at, updated_at) values ("'.$title.'", "'.$thumbnail.'", "'.$price.'", "'.$discount.'", "'.$descr.'", "'.$id_category.'", "'.$created_at.'", "'.$updated_at.'")';
		} else {
			$sql = 'update product set title = "'.$title.'", updated_at = "'.$updated_at.'", price = "'.$price.'", discount = "'.$discount.'", thumbnail = "'.$thumbnail.'", description = "'.$descr.'", category_id = "'.$id_category.'"  where id = '.$id;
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
	$sql      = 'select * from product where id = '.$id;
	$product = executeSingleResult($sql);
	if ($product != null) {
		$title = $product['title'];
        $price = $product['price'];
        $discount = $product['discount'];
        $thumbnail = $product['thumbnail'];
        $id_category = $product['category_id'];
        $descr = $product['description'];

	}
}
?>

<main>


	<div class="container">
		<div class="panel panel-primary">
			<div class="panel-heading">
				<h2 class="text-center" style="margin-top: 30px">Add And Update Products</h2>
			</div>
			<div class="panel-body">
				<form method="post">
					<div class="form-group">

					  <label for="name">Product Name:</label>
					  <input type="text" name="id" value="<?=$id?>" hidden="false">
					  <input required="true" type="text" class="form-control" id="title" name="title" value="<?=$title?>">
					</div>

                    <div class="form-group">
					  <label for="price">Choose Category:</label>
					  <select class="form-control" id="id_category" name="id_category">
                        <option>--Choose Product's Category--</option>
                            <?php 
                            $sql          = 'select * from category';
                            $categoryList = executeResult($sql);

                            foreach ($categoryList as $item){
                                if($item['id'] == $id_category){
                                    echo '<option selected value="'.$item['id'].'">'.$item['name'].'</option>';
                                }else{
                                    echo '<option value="'.$item['id'].'">'.$item['name'].'</option>';
                                }
                            }
                        
                        
                            ?>
                      </select>
                      
					</div>

                    <div class="form-group">
					  <label for="price">Price:</label>
					  <input required="true" type="number" class="form-control" id="price" name="price" value="<?=$price?>" >
					</div>

                    <div class="form-group">
					  <label for="discount">Discount Price:</label>
					  <input required="true" type="number" class="form-control" id="discount" name="discount" value="<?=$discount?>" >
					</div>

                    <div class="form-group">
					  <label for="thumbnail">Thumbnail:</label>
					  <input required="true" type="text" class="form-control" id="thumbnail" name="thumbnail" value="<?=$thumbnail?>">
					</div>

                    <div class="form-group">
					  <label for="descr">Content:</label>
					  <textarea class="form-control" rows="5" id="descr" name="descr" value="<?=$descr?>"> </textarea>
					</div>

                    

					<button class="btn btn-success">Lưu</button>
				</form>
			</div>
		</div>
	</div>

    <script> 
        $(function(){
            $('#descr').summernote({
                height: 250,   //set editable area's height
                codemirror: { // codemirror options
                theme: 'monokai'
                }
            });

        })
    </script>
</main>



