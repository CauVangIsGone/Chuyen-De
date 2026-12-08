<?php
session_start();
ob_start();
    include "header.php";
    //require "carbon/autoload.php";
    include "db/connectdb.php";
    include "db/user.php";


    if(isset($_GET['quanly'])){
        $tam = $_GET['quanly'];
    }else{
        $tam = '';
    }
    
    if($tam=='menu'){
        include("./frontend/menu.php");
    }elseif($tam=='menusorted'){
        
        include("./frontend/menusorted.php");
    }elseif($tam=='home'){
        
        include("./frontend/home.php");
    }elseif($tam=='product'){
        
        include("./frontend/product.php");
    }elseif($tam=='cart'){
        
        include("./frontend/cart.php");
    }elseif($tam=='checkout'){
        
        include("./frontend/checkout.php");
    }elseif($tam=='prelogin'){
        
        include("./frontend/login.php");
    }elseif($tam=='login'){
        if(isset($_POST['login'])/*&&($_POST['login'])*/){
            $user=$_POST['name'];
            $pass=$_POST['pass'];
            $kq=getuserinfo($user,$pass);
            $role=$kq[0]['role_id'];
            if($role==1){
                $_SESSION['role_id']=$role;
                $_SESSION['adminname']=$kq[0]['name'];
                header('location: admin/index.php');

            }else{
                $_SESSION['role_id']=$role;
                $_SESSION['id']=$kq[0]['id'];
                $_SESSION['name']=$kq[0]['name'];
                $_SESSION['email']=$kq[0]['email'];
                $_SESSION['phone_number']=$kq[0]['phone_number'];
                $_SESSION['address']=$kq[0]['address'];
                $_SESSION['password']=$kq[0]['password'];
                header('Location:index.php?quanly=home');
                
            }
        }
        
        
    }elseif($tam=='logout'){
        unset($_SESSION['role_id']);
        unset($_SESSION['id']);
        unset($_SESSION['name']);
        unset($_SESSION['email']);
        unset($_SESSION['phone_number']);
        unset($_SESSION['address']);
        unset($_SESSION['password']);
        header('location:index.php');
        
    }elseif($tam=='userinfo'){
        
        include("./frontend/userinfo.php");
    }elseif($tam=='signup'){
        
        include("./frontend/signup.php");
    }elseif($tam=='feedback'){
        
        include("./frontend/feedback.php");
    }elseif($tam=='orderdetail'){
        
        include("./frontend/orderdetail.php");
    }elseif($tam=='1235134613'){
        
        include("./frontend/product.php");
    }
    
    else{
        include("./frontend/home.php");
    }
   // include "home.php";
    include "footer.php";




?>