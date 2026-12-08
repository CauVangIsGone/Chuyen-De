<?php
require_once  ('../db/dbhelper.php');
?>
<main>
	
	<div class="container">
		<div class="panel panel-primary">
			<div class="panel-heading">
				<h2 class="text-center" style="margin-top: 15px;">All Users</h2>
			</div>
			<div class="panel-body">

				<table class="table table-bordered table-hover">
					<thead>
						<tr>
							<th width="50px">User ID</th>
							<th>Username</th>
                            <th>Email Name</th>
                            <th>Phone Number</th>
                            <th>Address</th>
                            <th>Role</th>
                            <th>Update At</th>
							<th width="50px"></th>
							
						</tr>
					</thead>
					<tbody>
<?php

//Lay danh sach san pham tu database
$sql          = 'select user.id, user.name, user.email, user.phone_number, user.address, user.updated_at, role.name as rolename from role INNER join user on role.id = user.role_id;';
$userList = executeResult($sql);

$index = 1;
foreach ($userList as $item) {
	echo '<tr>
				<td>'.$item['id'].'</td>
				<td>'.$item['name'].'</td>
                <td>'.$item['email'].'</td>
                <td>'.$item['phone_number'].'</td>
                <td>'.$item['address'].'</td>
                <td>'.$item['rolename'].'</td>
                <td>'.$item['updated_at'].'</td>
				<td>
					<a href="index.php?qladmin=fixuser&id='.$item['id'].'"><button class="btn btn-warning">Update</button></a>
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
		function deleteUser(id) {
			var option = confirm('Bạn có chắc chắn muốn xoá người dùng này không?')
			if(!option) {
				return;
			}

			console.log(id)
			//ajax - lenh post
			$.post('ajax.php', {
				'id': id,
				'action': 'deleteuser'
			}, function(data) {
				location.reload()
			})
		}
	</script>
</main>