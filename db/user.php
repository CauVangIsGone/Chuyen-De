<?php


    function checkuser($user,$pass){
        $conn = connectdb();
        
        $stmt = $conn->prepare("SELECT * From user where user.name='".$user."' AND user.password = '".$pass."'  ");
        $stmt->execute();
        $result = $stmt->setFetchMode(PDO::FETCH_ASSOC);
        $kq=$stmt->fetchAll();
        if (count($kq)>0) return $kq[0]['role_id'];
        else return 0;
  
    }

    function getuserinfo($user,$pass){
        $conn = connectdb();
        
        $stmt = $conn->prepare("SELECT * From user where user.name='".$user."' AND user.password = '".$pass."'  ");
        $stmt->execute();
        $result = $stmt->setFetchMode(PDO::FETCH_ASSOC);
        $kq=$stmt->fetchAll();
        return $kq;
  
    }

    function getuserinfobyid($sid){
        $conn = connectdb();
        
        $stmt = $conn->prepare("SELECT * From user where user.id='".$sid."'  ");
        $stmt->execute();
        $result = $stmt->setFetchMode(PDO::FETCH_ASSOC);
        $kq=$stmt->fetchAll();
        return $kq;
  
    }







?>