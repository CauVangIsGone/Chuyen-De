<?php
	use Carbon\Carbon;
    use Carbon\CarbonInterval;

    require('../../carbon/autoload.php');
    $now = Carbon::now('Asia/Ho_Chi_Minh')->toDateString();
    $mysqli = new mysqli("localhost","root","","bakery","3306");

    if(isset($_POST['thoigian'])){
    	$thoigian = $_POST['thoigian'];
	}else{
		$thoigian = '';
		$subdays = Carbon::now('Asia/Ho_Chi_Minh')->subdays(365)->toDateString();	
	}

   
    if($thoigian=='7ngay'){
    	$subdays = Carbon::now('Asia/Ho_Chi_Minh')->subdays(7)->toDateString();
	}elseif($thoigian=='28ngay'){
    	$subdays = Carbon::now('Asia/Ho_Chi_Minh')->subdays(28)->toDateString();
	}elseif($thoigian=='90ngay'){
    	$subdays = Carbon::now('Asia/Ho_Chi_Minh')->subdays(90)->toDateString();
	}elseif($thoigian=='365ngay'){
		$subdays = Carbon::now('Asia/Ho_Chi_Minh')->subdays(365)->toDateString();	
	}
	
	
    // $subdays = Carbon::now('Asia/Ho_Chi_Minh')->subdays(365)->toDateString();
    $now = Carbon::now('Asia/Ho_Chi_Minh')->toDateString(); 
    $total=0;
    $sql      = "select * from orders where order_date between '$subdays' AND '$now'  ";
	$sql_query = mysqli_query($mysqli,$sql);
    // foreach ($sql_query as $item) {$total += $item['total_money'];}
    while($val = mysqli_fetch_array($sql_query)){
        
    	$chart_data[] = array(
	        'date' => $val['order_date'],
	        'revenue' => $val['total_money']

    	);
    }
  	// print_r($chart_data);
    echo $data = json_encode($chart_data);
   
?>