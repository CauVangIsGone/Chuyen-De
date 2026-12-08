<?php 
    include "dbhelper.php";
    require_once('utility.php');
?>

<?php 
    $id = $num =  '';
    if (isset($_GET['id'])){
    $id       = $_GET['id'];

    $sql          = "select product.id, product.title, product.price, product.thumbnail, product.discount, category.name from product INNER join category on category.id = product.category_id where product.id ='$_GET[id]' ";
    $productDetail = executeResult($sql);

}
?>
<section class="section section-divider white food-menu" id="food-menu">
    <div class="container" style="margin-top:5rem">
        <div class="row gx-4 gx-lg-5 align-items-center">
            <?php 
            foreach ($productDetail as $item) {
            echo'   <div class="col-md-6"><img class="card-img-top mb-5 mb-md-0" src="  '.$item['thumbnail'].'    "/></div>
                    <div class="col-md-6">
                        <div class="small mb-1">'.$item['name'].'</div>
                        <h1 class="h2 section-title">'.$item['title'].'</h1>
                        <div class="fs-5 mb-5">
                            <data class="detailprice"> '.number_format($item['discount'],0,',','.').' VND </data>
  
                            <del class="detaildel" > '.number_format($item['price'],0,',','.').' VND</del>
                        </div>
                        <p class="lead" style="margin-bottom: 2em;padding-left: 2rem">Lorem ipsum dolor sit amet consectetur adipisicing elit. Praesentium at dolorem quidem modi. Nam sequi consequatur obcaecati excepturi alias magni, accusamus eius blanditiis delectus ipsam minima ea iste laborum vero?</p>
                        <div class="d-flex" style=" margin-left: 3.5rem">
                           
                            <button class="btn btn-outline-dark flex-shrink-0" type="button;" onclick="addToCart('.$id.')" >
                                <i class="bi-cart-fill me-1"></i>
                                Add to cart
                            </button>
                            
                        </div>
                    </div>
                    </div>';
            }
            ?>

        </div>
</section>
<!-- <input class=" text-center me-3" id="inputQuantity" type="num" value="1" name="num" style="max-width: 3rem;border-color:coral;border: 1px solid #8f8b8a" /> -->
<script type="text/javascript">
	function addToCart(id) {
		$.post('cookie.php', {
			'action': 'add',
			'id': id,
			'num': 1
		}, function(data) {
			location.reload()
		})
	}


</script>