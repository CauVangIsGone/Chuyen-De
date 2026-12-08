<?php
require_once  ('../db/dbhelper.php');
?>
<main>
	
	<div class="container">
		<div class="panel panel-primary">
			<div class="panel-heading">
				<h2 class="text-center" style="margin-top: 15px;">All Products</h2>
			</div>
			<div class="panel-body">
				<a href="index.php?qladmin=addproduct">
					<button class="btn btn-success" style="margin-bottom: 15px;">Add Products</button>
				</a>
				<table class="table table-bordered table-hover">
					<thead>
						<tr>
							<th width="50px">No</th>
							<th>Thumbnail</th>
                            <th>Product Name</th>
                            <th>Price</th>
                            <th>Discount</th>
                            <th>Category</th>
                            <th>Update At</th>
							<th width="50px"></th>
							<th width="50px"></th>
						</tr>
					</thead>
					<tbody>
<?php

//Lay danh sach san pham tu database
$sql          = 'select product.id, product.title, product.price, product.thumbnail, product.discount, product.updated_at, category.name from product INNER join category on category.id = product.category_id';
$productList = executeResult($sql);

$index = 1;
foreach ($productList as $item) {
	echo '<tr>
				<td>'.($index++).'</td>
				<td><img src="'.$item['thumbnail'].'" style="max-width: 100px"/></td>
                <td>'.$item['title'].'</td>
                <td>'.$item['price'].'</td>
                <td>'.$item['discount'].'</td>
                <td>'.$item['name'].'</td>
                <td>'.$item['updated_at'].'</td>
				<td>
					<a href="index.php?qladmin=addproduct&id='.$item['id'].'"><button class="btn btn-warning">Update</button></a>
				</td>
				<td>
					<button class="btn btn-danger" onclick="deleteProduct('.$item['id'].')">Delete</button>

				</td>
			</tr>';
}
?>


                    </tbody>
				</table>
			</div>
		</div>
	</div>

    <script type="text/javascript">
		function deleteProduct(id) {
			var option = confirm('Bạn có chắc chắn muốn xoá sản phẩm này không?')
			if(!option) {
				return;
			}

			console.log(id)
			//ajax - lenh post
			$.post('ajax.php', {
				'id': id,
				'action': 'deleteproduct'
			}, function(data) {
				location.reload()
			})
		}
	</script>
</main>