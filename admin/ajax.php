<?php
require_once ('../db/dbhelper.php');

if (!empty($_POST)) {
	if (isset($_POST['action'])) {
		$action = $_POST['action'];

		switch ($action) {
			case 'deletecategory':
				if (isset($_POST['id'])) {
					$id = $_POST['id'];

					$sql = 'delete from category where id = '.$id;
					execute($sql);
				}
				break;
			
			case 'deleteproduct':
				if (isset($_POST['id'])) {
					$id = $_POST['id'];

					$sql = 'delete from product where id = '.$id;
					execute($sql);
				}
				break;

			case 'deletenews':
				if (isset($_POST['id'])) {
					$id = $_POST['id'];

					$sql = 'delete from news where id = '.$id;
					execute($sql);
				}
				break;

			case 'deletefeedback':
				if (isset($_POST['id'])) {
					$id = $_POST['id'];

					$sql = 'delete from feedback where id = '.$id;
					execute($sql);
				}
				break;

			case 'deleteorder':
				if (isset($_POST['id'])) {
					$id = $_POST['id'];

					$sql1 = 'delete from order_details where order_id = '.$id;
					execute($sql1);
					$sql = 'delete from orders where id = '.$id;
					execute($sql);
				}
				break;

			case 'deleteuser':
				if (isset($_POST['id'])) {
					$id = $_POST['id'];

					$sql = 'delete from user where id = '.$id;
					execute($sql);
				}
				break;
		}
	}
}

