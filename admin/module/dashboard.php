<!-- NOI DUNG -->



<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4">Admin Interface</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">WELCOME</li>
        </ol>
        <!-- <li class="breadcrumb-item active">Sort by:<span id="text-date"></span>
        <p>
            <select class="select-date">
                <option value="7ngay">7 ngày qua</option>
                <option value="28ngay">28 ngày qua</option>
                <option value="90ngay">90 ngày qua</option>
                <option value="365ngay">365 ngày qua</option>
            </select>
        </p></li>
        <div id="chart" style="height: 250px;"></div> -->

    </div>
</main>




<!-- NOI DUNG -->
<script type="text/javascript">
   	$(document).ready(function(){
   		thongke();
	    var chart = new Morris.Area({
		
		  element: 'chart',
		
		  xkey: 'date',
		 
		  ykeys: ['date','revenue'],
		
		  labels: ['date','revenue']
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


        //      $.ajax({
        //             url:"module/thongke.php",
        //             method:"POST",
        //             dataType:"JSON",
        //             data:{timer:timer},
        //             success:function(data)
        //             {
        //                 char.setData(data);
        //                 $('#text-date').text(text);
        //             }   
        //         });
        })
		    function thongke(){
                var text = '365 ngày qua';
                $('#text-date').text(text);
                $.ajax({
                    url:"module/thongke.php",
                    method:"POST",
                    dataType:"JSON",
                    success:function(data)
                    {
                        chart.setData(data);
                        $('#text-date').text(text);
                    }   
                });
            }
	});
    </script>