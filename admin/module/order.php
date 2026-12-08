<?php
require_once  ('../db/dbhelper.php');
?>
<main>
	
	<div class="container">
		<div class="panel panel-primary">
			<div class="panel-heading">
				<h2 class="text-center" style="margin-top: 30px; margin-bottom: 40px">All Orders</h2>
			</div>
			<div class="panel-body">

				<table class="table table-bordered table-hover">
					<thead>
						<tr>
							<th width="50px">No</th>
							<th>User ID</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Phone Number</th>
                            <th>Address</th>
                            <th>Order Date</th>
							<th>Status</th>
                            <th width="50px">Total Money</th>
                            <!--<th width="150px">Note</th>-->
							<th width="50px"></th>
							<th width="50px"></th>
						</tr>
					</thead>
					<tbody>
<?php

//Lay danh sach san pham tu database
$sql          = 'select * from orders';
$orderList = executeResult($sql);

$index = 1;
foreach ($orderList as $item) {
	echo '<tr>
				<td>'.($index++).'</td>
				<td>'.$item['user_id'].'</td>
                <td>'.$item['fullname'].'</td>
                <td>'.$item['email'].'</td>
                <td>'.$item['phone_number'].'</td>
                <td>'.$item['address'].'</td>
                <td>'.$item['order_date'].'</td>
				<td>'.$item['status'].'</td>
                <td>'.$item['total_money'].'</td>
                
				<td>
					<a href="index.php?qladmin=fixorder&id='.$item['id'].'"><button class="btn btn-warning">Update</button></a>
				</td>
				<td>
					<button class="btn btn-danger" onclick="deleteOrders('.$item['id'].')">Delete</button>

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
		function deleteOrders(id) {
			var option = confirm('Bạn có chắc chắn muốn xoá đơn hàng này không?')
			if(!option) {
				return;
			}

			console.log(id)
			//ajax - lenh post
			$.post('ajax.php', {
				'id': id,
				'action': 'deleteorder'
			}, function(data) {
				location.reload()
			})
		}
	</script>
</main>