<?php
include "dbhelper.php";
require_once('utility.php');
require "carbon/autoload.php";
	use Carbon\Carbon;
	$now = Carbon::now('Asia/Ho_Chi_Minh');

$id = $firstname = $lastname = $email = $phone_number = $subject_name = $note = '';
if (!empty($_POST)) {
	if (isset($_POST['fname'])) {
		$firstname = $_POST['fname'];
        $firstname = str_replace('"', '\\"', $firstname);
	}
    if (isset($_POST['lname'])) {
		$lastname = $_POST['lname'];
        $lastname = str_replace('"', '\\"', $lastname);
	}

    if (isset($_POST['email'])) {
		$email = $_POST['email'];
        $email = str_replace('"', '\\"', $email);
	}
    if (isset($_POST['phone_number'])) {
		$phone_number = $_POST['phone_number'];
	}
    if (isset($_POST['subject_name'])) {
		$subject_name = $_POST['subject_name'];
        $subject_name = str_replace('"', '\\"', $subject_name);
	}
    if (isset($_POST['note'])) {
		$note = $_POST['note'];
        $note = str_replace('"', '\\"', $note);
	}

    

        $created_at = $now;
		$updated_at = $now;
		//Luu vao database
		if ($id == '') {
			$sql = 'insert into feedback(firstname, lastname, email, phone_number, subject_name, note, created_at, updated_at) values ("'.$firstname.'", "'.$lastname.'", "'.$email.'", "'.$phone_number.'", "'.$subject_name.'", "'.$note.'", "'.$created_at.'", "'.$updated_at.'")';
		}
        //  else {
		// 	$sql = 'update user set name = "'.$name.'", updated_at = "'.$updated_at.'", email = "'.$email.'", phone_number = "'.$phone_number.'", address = "'.$address.'", password = "'.$password.'"  where id = '.$id;
		// }

		execute($sql);

        header('Location: index.php');

		die();


}

?>

<section class="hero" id="home" style="background-image: url('./image/hero\ background\ 2.jpg');">
        
        <h2 class="h2 section-title" style="margin: auto;">
            <span class="span">Feedback</span>
          </h2>
<form method="post">
<div class="container">
	<div class="row" >
		<div class="col-md-7" style="margin: auto;">

			<div class="form-group" >
            
			<label for="fname" style="color: white;">First Name:</label>
			  <input style="background-color:aliceblue" required="true" type="text" class="form-control w3-input w3-border input-text-form" id="fname" name="fname" >
			</div>
            <div class="form-group">
			<label for="lname" style="color: white;">Last Name:</label>
			  <input style="background-color:aliceblue" required="true" type="text" class="form-control w3-input w3-border input-text-form" id="lname" name="lname" >
			</div>
            <div class="form-group">
			  <label for="email" style="color: white;">Email:</label>
			  <input style="background-color:aliceblue" required="true" type="email" class="form-control w3-input w3-border input-text-form" id="email" name="email" >
			</div>
			<div class="form-group">
			  <label for="phone_number" style="color: white;">Phone Number:</label>
			  <input style="background-color:aliceblue" required="true" type="text" class="form-control w3-input w3-border input-text-form" id="phone_number" name="phone_number" >
			</div>
			<div class="form-group">
			  <label for="subject_name" style="color: white;">Subject:</label>
			  <input style="background-color:aliceblue" required="true" type="text" class="form-control w3-input w3-border input-text-form" id="subject_name" name="subject_name" >
			</div>
            <div class="form-group">
			  <label for="note" style="color: white;">Content:</label>
			  <!-- <input required="true" type="text" rows="5" class="form-control w3-input w3-border" id="note" name="note" > -->
              <textarea style="background-color:aliceblue" required="true" type="text" class="form-control w3-input w3-border input-text-form" rows="5" id="note" name="note"> </textarea>
			</div>

		
			<button class="btn btn-success" style="width: 20%;  margin:2rem auto">Sent</button>
		</div>
	</div>
</div>
</form>

</section>