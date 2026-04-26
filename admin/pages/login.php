<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/fontisto/fontisto.min.css">
    <style>
        body{
            height: 100vh !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            background: url("img/bgb.jpg");
            background-position: center;
            background-size: cover;
            background-attachment: fixed;
            
        }
        
        .bg{
            background: url("img/bg.jpg");
            background-position: center;
            background-size: cover;
            background-attachment: fixed;
        }
        .loginBox{
            display: none;
            width: 20%;
            
        }

        .lock{
            height: 200px;
            width: 200px;
            position: relative;
            cursor: pointer;
            transition: 0.5s;
        }
        .lock:hover{
            background: green !important;
            transform: scale(1.1);
        }
        .lock *{
            font-size: 5em;
            position: absolute;
            top:28%;
            left:33%;
        }
        input:focus{
            outline: none !important;
            border-color: #198754 !important;
            box-shadow: none !important;
        }
        .comment{
            display: none;
            position: absolute;
            right:40%;
            top:20%;
            background: #fff;
            padding: 50px;
            border-radius: 50%;
            font-size: 1.5rem;
            color:red;
        }

    </style>
</head>
<body>
  <div class="comment shadow-sm">
      
  </div>
   <div class="lock rounded-circle <?php if ($error==1){echo "bg-danger";} else {echo "bg-secondary";}?> text-white">
          <i class="fi fi-locked"></i>
           
       </div>
    <div class="loginBox">
       
        <form class="card border-<?php if ($error==1){echo "danger";} else {echo "success";}?>" action="admin/" method="POST">
            <div class="card-header bg-success text-white text-center ">
                Login
            </div>
            <div class="card-body">
                <div class="input-group mb-3">
                    <span class="input-group-text bg-success text-white border-success" id="basic-addon1 bg-success"><i class="fi fi-person"></i></span>
                    <input name="login" type="text" class="form-control" placeholder="Username" aria-label="Username" aria-describedby="basic-addon1"  required>
                </div>
                 <div class="input-group mb-3">
                    <span class="input-group-text bg-success text-white border-success" id="basic-addon1"><i class="fi fi-locked"></i></span>
                    <input name="password" type="password" class="form-control" placeholder="Username" aria-label="Username" aria-describedby="basic-addon1" required>
                </div>
                <div class="d-grid">
                    <button name="enter" class="btn btn-success">Login</button>
                </div>
            </div>
        </form> 
    </div>
    
    <script src="js/jquery-3.5.1.min.js"></script>
    <script>
        $text = "Enter your login";
        $i = 0;
        $placeholder=""
        function type(){
            if($i<=$text.length-1){
               $("[name=login]").attr("placeholder",$placeholder+$text[$i])
        $placeholder = $placeholder+$text[$i]
         $i++;  
            } else {
                $i=0;
                $placeholder=""
            }
       
        }
        
        <?php
        
        if($error==1){
            echo '$commtext = "Bolla yana galdi bu...                "';
        }
        else {
            echo '$commtext = "Bolla bizada problema...                "';
        }
        
        
        ?>
        
        $comment =""
        $r=0;
        function comment(){
            if($r<=$commtext.length-1){
               $(".comment").html($comment+$commtext[$r])
        $comment = $comment+$commtext[$r]
         $r++;  
            } else {
                $r=0;
                $comment=""
            }
       
        }
    $(".lock").click(function(){
        $(this).fadeOut(200,function(){
            $("body").addClass("bg")
            $(".loginBox").fadeIn(200)
        })
    })
        $("[name=login]").click(function(){
            setInterval(function(){type()},150)
            $(".comment").fadeIn(function(){
                setInterval(function(){comment()},150)
            })
            
            
            
        })
    
    </script>
</body>
</html>