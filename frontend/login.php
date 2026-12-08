<section class="section section-divider white food-menu" id="food-menu">
	<h2 class="h2 section-title">
        <span class="span">Login</span>
	</h2>
        <div class="container">
            <form action="index.php?quanly=login" method="post" style="padding: 3rem; ">
					<div class="form-group col-md-7" style="margin:auto;">
					  <label for="name" style="margin: 1rem auto;" class="h4"><b>Username</b></label>
					  <input type="text" name="name" value="" required placeholder="Enter User Name" class="w3-input w3-border" >
                      <label for="psw" style="margin: 1rem auto;" class="h4" ><b>Password</b></label>
					  <input type="password" name="pass" value="" required placeholder="Enter Password" class="w3-input w3-border" >
					</div>
					<!-- <button class="btn btn-success" type="submit" name="login">Login</button> -->
                    <!-- <input type="submit" name="login" value="Login"> -->
					<button name="login" class="btn btn-success" style="margin: 1.5rem auto ">Login</button>
			</form>
			<a href="index.php?quanly=signup"><p>Don't have an account? Sign up now.</p></a>
        </div>






</section>