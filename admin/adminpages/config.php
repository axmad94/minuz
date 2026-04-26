<?php
if(isset($_POST['userconf'])){
    
    $pass = mysqli_real_escape_string($conn,md5("dnsajkdas__".md5("sadas".$_POST['pass'])));
    $oldpass = mysqli_real_escape_string($conn,md5("dnsajkdas__".md5("sadas".$_POST['oldpass'])));
    $check = mysqli_query($conn,"SELECT * FROM users WHERE id='{$_SESSION['user']}' AND password='$oldpass'");
    
    if(mysqli_num_rows($check)>0){
        $name = mysqli_real_escape_string($conn,$_POST['name']);
        $edit = mysqli_query($conn,"UPDATE users SET name='$name',password='$pass' WHERE id={$_SESSION['user']}");
        if($edit) {
            $message = [
            "type" => "success",
            "text" => "Ajoyib"
        ];
        }  else {
            $message = [
            "type" => "danger",
            "text" => "Ichki xatolik:  ".mysqli_error($conn)
        ];
        }
    }
    else {
        $message = [
            "type" => "danger",
            "text" => "Eski parol xato"
        ];
    }
    
}



if(isset($_POST['siteconf']))
{
    foreach($_POST as $key => $value)
    {
        if($key!='siteconf')
        {
            $value = mysqli_real_escape_string($conn,$value);
        $edit = mysqli_query($conn,"UPDATE config SET param='$value' WHERE name='$key'");
        if($edit){
            $success[$key]=1;
        }
            else {
                $success[$key]=2;
            };
       }
    }
}

if(isset($message))
{
    echo "<div class='alert alert-{$message['type']}'>{$message['text']}</div>";
}
?>
<form action="" class="row border-bottom" method="POST">
    <div class="col-12">
        <h4 class="my-3">Site settings:</h4>
    </div>
    <div class="col-3">
        <div class="form-group">
            <label for="">Site title<?php if($success['title']==1){echo "<b class='text-success'> - O'zgartirildi</b>";} else if($success['title']==2){echo " - <b class='text-danger'>Xatolik</b>";}?></label>
            <input type="text" class="form-control" value="<?php echo mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM config WHERE name='title'"))['param']?>" name="title">
        </div>
    </div>
    <div class="col-4">
        <div class="form-group">
            <label for="">Site Description<?php if($success['description']==1){echo "<b class='text-success'> - O'zgartirildi</b>";} else if($success['description']==2){echo " - <b class='text-danger'>Xatolik</b>";}?></label>
            <input type="text" class="form-control" value="<?php echo mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM config WHERE name='description'"))['param']?>" name="description">
        </div>
    </div>
    <div class="col-5">
        <div class="form-group">
            <label for="">Site keywords<?php if($success['keywords']==1){echo "<b class='text-success'> - O'zgartirildi</b>";} else if($success['keywords']==2){echo " - <b class='text-danger'>Xatolik</b>";}?></label>
            <input type="text" class="form-control" value="<?php echo mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM config WHERE name='keywords'"))['param']?>" name="keywords">
        </div>
    </div>
    <div class="col-2 offset-10">
        <div class="form-group">
            <button name="siteconf" class="btn btn-success btn-block">Save</button>
        </div>
    </div>
</form>
<?php
    $user = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE id={$_SESSION['user']}"));
    
    
    ?>
<form action="" class="row" method="POST">
    <div class="col-12">
        <h4 class="my-3">Admin settings:</h4>
    </div>
    <div class="col-3">
        <div class="form-group">
            <label for="">Admin Name</label>
            <input type="text" class="form-control" name="name" value="<?php echo $user['name'];?>">
        </div>
    </div>
    <div class="col-3">
        <div class="form-group">
            <label for="">Old password</label>
            <div class="input-group mb-3">
                <input type="password" name="oldpass" class="form-control" placeholder="Enter old password" aria-label="Enter old password" aria-describedby="oldpass">
                <div class="input-group-append">
                    <span eye class="input-group-text bg-info border-info text-white" style="cursor:pointer" id="oldpass"><i class="fi fi-eye"></i></span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-3">
        <div class="form-group">
            <label for="">New password</label>
            <div class="input-group mb-3">
                <input type="password" name="pass" class="form-control" placeholder="Enter new password" aria-label="Enter new password" aria-describedby="pass">
                <div class="input-group-append">
                    <span eye class="input-group-text bg-info border-info text-white" style="cursor:pointer" id="pass"><i class="fi fi-eye"></i></span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-3">
        <div class="form-group">
            <label for="">Click to save</label>
            <button name="userconf" class="btn btn-success btn-block">Click me</button>
        </div>
    </div>
</form>