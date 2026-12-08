<?php
require_once  ('../db/dbhelper.php');
?>
<main>
	
	<div class="container">
		<div class="panel panel-primary">
			<div class="panel-heading">
				<h2 class="text-center" style="margin-top: 15px;">Categories</h2>
			</div>
			<div class="panel-body">
				<a href="index.php?qladmin=addcate">
					<button class="btn btn-success" style="margin-bottom: 15px;">Add Category</button>
				</a>
				<table class="table table-bordered table-hover">
					<thead>
						<tr>
							<th width="50px">No</th>
							<th>Category Name</th>
							<th width="50px"></th>
							<th width="50px"></th>
						</tr>
					</thead>
					<tbody>
<?php

//Lay danh sach danh muc tu database
$sql          = 'select * from category';
$categoryList = executeResult($sql);

$index = 1;
foreach ($categoryList as $item) {
	echo '<tr>
				<td>'.($index++).'</td>
				<td>'.$item['name'].'</td>
				<td>
					<a href="index.php?qladmin=addcate&id='.$item['id'].'"><button class="btn btn-warning">Update</button></a>
				</td>
				<td>
					<button class="btn btn-danger" onclick="deleteCategory('.$item['id'].')">Delete</button>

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
		function deleteCategory(id) {
			var option = confirm('Bạn có chắc chắn muốn xoá danh mục này không?')
			if(!option) {
				return;
			}

			console.log(id)
			//ajax - lenh post
			$.post('ajax.php', {
				'id': id,
				'action': 'deletecategory'
			}, function(data) {
				location.reload()
			})
		}
	</script> 
</main>