
<?php 
include "../admin/layout/header.php" ;


if(isset($_GET['qladmin'])){
    $tam = $_GET['qladmin'];
}else{
    $tam = '';
}

if($tam=='dashboard'){
    include("../admin/module/dashboard.php");
}elseif($tam=='addcate'){
    
    include("../admin/module/addcate.php");
}elseif($tam=='category'){
    
    include("../admin/module/category.php");
}elseif($tam=='product'){
    
    include("../admin/module/product.php");
}elseif($tam=='addproduct'){
    
    include("../admin/module/addproduct.php");
}elseif($tam=='news'){
    
    include("../admin/module/news.php");
}elseif($tam=='feedback'){
    
    include("../admin/module/feedback.php");
}elseif($tam=='order'){
    
    include("../admin/module/order.php");
}elseif($tam=='fixorder'){
    
    include("../admin/module/fixorder.php");
}elseif($tam=='last1y'){
    
    include("../admin/module/statistic/last1y.php");
}elseif($tam=='last90d'){
    
    include("../admin/module/statistic/last90d.php");
}elseif($tam=='last30d'){
    
    include("../admin/module/statistic/last30d.php");
}elseif($tam=='last7d'){
    
    include("../admin/module/statistic/last7d.php");
}elseif($tam=='user'){
    
    include("../admin/module/user.php");
}elseif($tam=='fixuser'){
    
    include("../admin/module/fixuser.php");
}elseif($tam=='logoutadmin'){
    
    include("../admin/module/user.php");
}

else{
    include("../admin/module/dashboard.php");
}

include "../admin/layout/footer.php" ;
?>
<!-- 
<script type="text/javascript">
   	$(document).ready(function(){
   		thongke();
	    var char = new Morris.Area({
		
		  element: 'chart',
		
		  xkey: 'date',
		 
		  ykeys: ['date','revenue'],
		
		  labels: ['Date','Revenue']
		});

		$('.select-date').change(function(){
            var thoigian = $(this).val();
            if(thoigian=='7ngay'){
                var text = '7 ngày qua';
            }else if(thoigian=='28ngay'){
                var text = '28 ngày qua';
            }else if(thoigian=='90ngay'){
                var text = '90 ngày qua';
            }else{
                var text = '365 ngày qua';
            }

             $.ajax({
                    url:"thongke.php",
                    method:"POST",
                    dataType:"JSON",
                    data:{thoigian:thoigian},
                    success:function(data)
                    {
                        char.setData(data);
                        $('#text-date').text(text);
                    }   
                });
        })
		 function thongke(){
                var text = '365 ngày qua';
                $('#text-date').text(text);
                $.ajax({
                    url:"thongke.php",
                    method:"POST",
                    dataType:"JSON",
                    success:function(data)
                    {
                        char.setData(data);
                        $('#text-date').text(text);
                    }   
                });
            }
	});
    </script> -->