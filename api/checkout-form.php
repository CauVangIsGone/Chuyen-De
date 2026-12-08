<?php
	require "carbon/autoload.php";
	require_once('api/config_vnp.php');
	use Carbon\Carbon;
	$now = Carbon::now('Asia/Ho_Chi_Minh');

	if(isset($_POST['payment'])) {
	$payment = $_POST['payment'];
	}
	$code_order = rand(0,9999);

//Từ Session

if (isset($_SESSION['id'])){
		$sid     = $_SESSION['id'];
	}

if(!empty($_POST)) {
	$cart = [];
	if(isset($_COOKIE['cart'])) {
		$json = $_COOKIE['cart'];
		$cart = json_decode($json, true);
	}
	if($cart ==null || count($cart) == 0) {
		header('Location: index.php');
		die();
	}



	$idList = [];
	foreach ($cart as $item) {
		$idList[] = $item['id'];
	}
	if(count($idList) > 0) {
		$idList = implode(',', $idList);
		//[2, 5, 6] => 2,5,6

		$sql3 = "select * from product where id in ($idList)";
		$cartList = executeResult($sql3);
	} else {
		$cartList = [];
	}



	$fullname = getPost('fullname');
	$email = getPost('email');
	$phone_number = getPost('phone_number');
	$address = getPost('address');
    $note = getPost('note');
	//$orderDate = date('Y-m-d H:i:s');

	//add order
	$total = 0;
	$num = 0;
	foreach ($cartList as $item){
		foreach ($cart as $value) {
			if($value['id'] == $item['id']) {
				$num = $value['num'];
				break;
			}
		}
		$total += $num*$item['discount'];
	}

		//THANH TOAN COD
		

		if($payment == 'tienmat' ){
			if(!empty($sid)){
			$sql = "insert into orders(user_id, fullname, email, phone_number, address, note, order_date,status, total_money) values ('$sid', '$fullname', '$email', '$phone_number', '$address', '$note', '$now', 'Pending', '$total' )";
			execute($sql);}
			else{
			$sql = "insert into orders( fullname, email, phone_number, address, note, order_date, status, total_money) values  ('$fullname', '$email', '$phone_number', '$address', '$note', '$now','Pending', '$total' )";
			execute($sql);
		}


		$sql1 = "select * from orders where order_date = '$now'";
		$order = executeSingleResult($sql1, true);

		$orderId = $order['id'];

		// $idList = [];
		// foreach ($cart as $item) {
		// 	$idList[] = $item['id'];
		// }
		// if(count($idList) > 0) {
		// 	$idList = implode(',', $idList);
		// 	//[2, 5, 6] => 2,5,6

		// 	$sql = "select * from product where id in ($idList)";
		// 	$cartList = executeResult($sql);
		// } else {
		// 	$cartList = [];
		// }

		foreach ($cartList as $item) {
			$num = 0;
			foreach ($cart as $value) {
				if($value['id'] == $item['id']) {
					$num = $value['num'];
					break;
				}
			}
			$total=$num*$item['discount'];

			$sql = "insert into order_details(order_id, product_id, num, price,total_money) values ($orderId, ".$item['id'].", $num, ".$item['discount']." , $total)";
			execute($sql);
		}

		header('Location: index.php');
		setcookie('cart', '[]', time()-1000, '/');

		}
		//THANH TOAN VNPAY
		elseif($payment=='vnpay'){

			//thanh toan bang vnpay
			$vnp_TxnRef = $code_order; //Mã đơn hàng. Trong thực tế Merchant cần insert đơn hàng vào DB và gửi mã này sang VNPAY
			$vnp_OrderInfo = 'Thanh toán đơn hàng đặt tại web';
			$vnp_OrderType = 'billpayment';
			
			$vnp_Amount = $total * 100;
			$vnp_Locale = 'vn';
			$vnp_BankCode = 'NCB';
			$vnp_IpAddr = $_SERVER['REMOTE_ADDR'];
			
			$vnp_ExpireDate = $expire;
	
			$inputData = array(
				"vnp_Version" => "2.1.0",
				"vnp_TmnCode" => $vnp_TmnCode,
				"vnp_Amount" => $vnp_Amount,
				"vnp_Command" => "pay",
				"vnp_CreateDate" => date('YmdHis'),
				"vnp_CurrCode" => "VND",
				"vnp_IpAddr" => $vnp_IpAddr,
				"vnp_Locale" => $vnp_Locale,
				"vnp_OrderInfo" => $vnp_OrderInfo,
				"vnp_OrderType" => $vnp_OrderType,
				"vnp_ReturnUrl" => $vnp_Returnurl,
				"vnp_TxnRef" => $vnp_TxnRef,
				"vnp_ExpireDate"=>$vnp_ExpireDate
			   
			);
	
			if (isset($vnp_BankCode) && $vnp_BankCode != "") {
				$inputData['vnp_BankCode'] = $vnp_BankCode;
			}
			// if (isset($vnp_Bill_State) && $vnp_Bill_State != "") {
			//     $inputData['vnp_Bill_State'] = $vnp_Bill_State;
			// }
	
			//var_dump($inputData);
			ksort($inputData);
			$query = "";
			$i = 0;
			$hashdata = "";
			foreach ($inputData as $key => $value) {
				if ($i == 1) {
					$hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
				} else {
					$hashdata .= urlencode($key) . "=" . urlencode($value);
					$i = 1;
				}
				$query .= urlencode($key) . "=" . urlencode($value) . '&';
			}
	
			$vnp_Url = $vnp_Url . "?" . $query;
			if (isset($vnp_HashSecret)) {
				$vnpSecureHash =   hash_hmac('sha512', $hashdata, $vnp_HashSecret);//  
				$vnp_Url .= 'vnp_SecureHash=' . $vnpSecureHash;
			}
			$returnData = array('code' => '00'
				, 'message' => 'success'
				, 'data' => $vnp_Url);
			if (isset($_POST['redirect'])) {

				if(!empty($sid)){
					$sql = "insert into orders(user_id, fullname, email, phone_number, address, note, order_date,status, total_money) values ('$sid', '$fullname', '$email', '$phone_number', '$address', '$note', '$now', 'Pending', '$total' )";
					execute($sql);}
				else{
					$sql = "insert into orders( fullname, email, phone_number, address, note, order_date, total_money) values  ('$fullname', '$email', '$phone_number', '$address', '$note', '$now', '$total' )";
					execute($sql);
				}
		
		
		
				$sql1 = "select * from orders where order_date = '$now'";
				$order = executeSingleResult($sql1, true);
		
				$orderId = $order['id'];
				foreach ($cartList as $item) {
					$num = 0;
					foreach ($cart as $value) {
						if($value['id'] == $item['id']) {
							$num = $value['num'];
							break;
						}
					}
					
					$sql = "insert into order_details(order_id, product_id, num, price,total_money) values ($orderId, ".$item['id'].", $num, ".$item['discount']." , $total)";
					execute($sql);
				}

				header('Location: ' . $vnp_Url);
				setcookie('cart', '[]', time()-1000, '/');
				die();

			}else{
				echo json_encode($returnData);
			}
				// vui lòng tham khảo thêm tại code demo
		}
		elseif($payment=='momo'){
			function execPostRequest($url, $data)
			{
				$ch = curl_init($url);
				curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
				curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
				curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
				curl_setopt($ch, CURLOPT_HTTPHEADER, array(
						'Content-Type: application/json',
						'Content-Length: ' . strlen($data))
				);
				curl_setopt($ch, CURLOPT_TIMEOUT, 5);
				curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
				//execute post
				$result = curl_exec($ch);
				//close connection
				curl_close($ch);
				return $result;
			}
			
			
			$endpoint = "https://test-payment.momo.vn/v2/gateway/api/create";
			
			
			$partnerCode = 'MOMOBKUN20180529';
			$accessKey = 'klm05TvNBzhg7h7j';
			$secretKey = 'at67qH6mk8w5Y1nAyMoYKMWACiEi2bsa';
			
			$orderInfo = "Thanh toán qua mã QR MoMo";
			$amount = $total;
			$orderId = time() ."";
			$redirectUrl = "http://localhost:3000/ChuyenDeThucTap/index.php?quanly=home";
			$ipnUrl = "http://localhost:3000/ChuyenDeThucTap/index.php?quanly=home";
			$extraData = "";
			
			
			$requestId = time() . "";
			$requestType = "captureWallet";
			// $extraData = ($_POST["extraData"] ? $_POST["extraData"] : "");
				//before sign HMAC SHA256 signature
			$rawHash = "accessKey=" . $accessKey . "&amount=" . $amount . "&extraData=" . $extraData . "&ipnUrl=" . $ipnUrl . "&orderId=" . $orderId . "&orderInfo=" . $orderInfo . "&partnerCode=" . $partnerCode . "&redirectUrl=" . $redirectUrl . "&requestId=" . $requestId . "&requestType=" . $requestType;
			
			$signature = hash_hmac("sha256", $rawHash, $secretKey);
			
				$data = array('partnerCode' => $partnerCode,
					'partnerName' => "Test",
					"storeId" => "MomoTestStore",
					'requestId' => $requestId,
					'amount' => $amount,
					'orderId' => $orderId,
					'orderInfo' => $orderInfo,
					'redirectUrl' => $redirectUrl,
					'ipnUrl' => $ipnUrl,
					'lang' => 'vi',
					'extraData' => $extraData,
					'requestType' => $requestType,
					'signature' => $signature);
				$result = execPostRequest($endpoint, json_encode($data));
				$jsonResult = json_decode($result, true);  // decode json
			
				//Just a example, please check more in there
				// if(!empty($sid)){
				// 	$sql = "insert into orders(user_id, fullname, email, phone_number, address, note, order_date,status, total_money) values ('$sid', '$fullname', '$email', '$phone_number', '$address', '$note', '$now', 'Pending', '$total' )";
				// 	execute($sql);}
				// 	else{
				// 	$sql = "insert into orders( fullname, email, phone_number, address, note, order_date, total_money) values  ('$fullname', '$email', '$phone_number', '$address', '$note', '$now', '$total' )";
				// 	execute($sql);
				// }
		
		
		
				// $sql1 = "select * from orders where order_date = '$now'";
				// $order = executeSingleResult($sql1, true);
		
				// $orderId = $order['id'];
				// foreach ($cartList as $item) {
				// 	$num = 0;
				// 	foreach ($cart as $value) {
				// 		if($value['id'] == $item['id']) {
				// 			$num = $value['num'];
				// 			break;
				// 		}
				// 	}
				// 	$sql = "insert into order_details(order_id, product_id, num, price,total_money) values ($orderId, ".$item['id'].", $num, ".$item['discount']." , $total)";
				// 	execute($sql);
				// }
			
				header('Location: ' . $jsonResult['payUrl']);
				setcookie('cart', '[]', time()-1000, '/');
				die();
		}
}