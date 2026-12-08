<?php
require_once  ('../db/dbhelper.php');
?>
<main>
	
	<div class="container">
		<div class="panel panel-primary">
			<div class="panel-heading">
				<h2 class="text-center" style="margin-top: 30px; margin-bottom: 40px">Feedbacks</h2>
			</div>
			<div class="panel-body " >

				<table class="table table-bordered table-hover ">
					<thead >
						<tr>
							<th width="50px">No</th>
							<th>First Name</th>
                            <th>Last Name</th>
                            <th>Email</th>
                            <th>Phone Number</th>
                            <th>Subject Name</th>
                            <th width="300px">Note</th>
                            <th width="50px"></th>

						</tr>
					</thead>
					<tbody >
<?php

//Lay danh sach danh muc tu database
$sql          = 'select * from feedback';
$FeedbackList = executeResult($sql);

$index = 1;
foreach ($FeedbackList as $item) {
	echo '<tr >
				<td>'.($index++).'</td>
				<td>'.$item['firstname'].'</td>
                <td>'.$item['lastname'].'</td>
                <td >'.$item['email'].'</td>
                <td>'.$item['phone_number'].'</td>
                <td>'.$item['subject_name'].'</td>
                <td style="display: block;overflow-y: auto;overflow-x: hidden; height: 100px">'.$item['note'].'</td>
                <td>
					<button class="btn btn-danger" onclick="deleteFeedback('.$item['id'].')">Delete</button>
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
		function deleteFeedback(id) {
			var option = confirm('Bạn có chắc chắn muốn xoá phản hồi này không?')
			if(!option) {
				return;
			}

			console.log(id)
			//ajax - lenh post
			$.post('ajax.php', {
				'id': id,
				'action': 'deletefeedback'
			}, function(data) {
				location.reload()
			})
		}
	</script> 
</main>