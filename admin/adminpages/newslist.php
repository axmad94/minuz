<?php
if(isset($_GET['del'])){
    $deleting = mysqli_query($conn,"DELETE FROM news WHERE id={$_GET['del']}");
    if($deleting){
       $message = [
            'type' => 'success',
            'text' => 'Ajoyib'
        ]; 
        }
        else {
           $message = [
            'type' => 'danger',
            'text' => 'Xatolik: '.mysqli_error($conn)
        ];  
        }
    
}
if(isset($_POST['edit']))
{
    $title  = mysqli_real_escape_string($conn,$_POST['title']);
    $cat    = mysqli_real_escape_string($conn,$_POST['cat']);
    $date   = mysqli_real_escape_string($conn,$_POST['date']);
    $short  = mysqli_real_escape_string($conn,$_POST['short']);
    $full   = mysqli_real_escape_string($conn,$_POST['full']);
    $img='';
    if($_FILES['img']['size']>0){
        $name = $_FILES['img']['name'];
$format = explode(".",$name);
$format = $format[count($format)-1];  
$size   = $_FILES['img']['size'];
    
  if($format == 'jpg' || format == 'JPG' || format == 'jpeg' || format == 'JPEG' || format == 'png' || format == 'PNG'){
      
      if($size<=286720){
        
     $path = 'upload';  
       if(!is_dir($_SERVER['DOCUMENT_ROOT']."/$path")) {
       mkdir($_SERVER['DOCUMENT_ROOT']."/$path", 0777, true);
       }
    $path = 'upload/'.date("y");  
       if(!is_dir($_SERVER['DOCUMENT_ROOT']."/$path")) {
       mkdir($_SERVER['DOCUMENT_ROOT']."/$path", 0777, true);
       }      
    $path = 'upload/'.date("y")."/".date("m");  
       if(!is_dir($_SERVER['DOCUMENT_ROOT']."/$path")) {
       mkdir($_SERVER['DOCUMENT_ROOT']."/$path", 0777, true);
       } 
    $path = 'upload/'.date("y")."/".date("m")."/".date("d");  
       if(!is_dir($_SERVER['DOCUMENT_ROOT']."/$path")) {
       mkdir($_SERVER['DOCUMENT_ROOT']."/$path", 0777, true);
       }
    $img = date("his")."_".rand(100000,999999)."_".rand(100,999).".$format";
    $uploading = move_uploaded_file($_FILES['img']['tmp_name'],$_SERVER['DOCUMENT_ROOT']."/$path/$img");
    if($uploading){
        $title  = mysqli_real_escape_string($conn,$_POST['title']);
        $cat    = mysqli_real_escape_string($conn,$_POST['cat']);
        $date   = mysqli_real_escape_string($conn,$_POST['date']);
        $short  = mysqli_real_escape_string($conn,$_POST['short']);
        $full   = mysqli_real_escape_string($conn,$_POST['full']);
        $img    = "/$path/$img";
        $img    = ",img='$img'";


        
        
        
        
    }else {
        $message = [
            'type' => 'danger',
            'text' => 'Ichki xatolik'
        ]; 
    }
          
          
      }else{
         $message = [
            'type' => 'danger',
            'text' => '280 kbayt dan oshmasin'
        ]; 
      }
      
      
      
  }
    else {
        $message = [
            'type' => 'danger',
            'text' => 'Ruxsat etilmagan format'
        ];
    }
    
    
    
         
    }
    
    $editing = mysqli_query($conn,"UPDATE news SET title='$title',cat='$cat',date='$date',short='$short',full='$full' $img WHERE id={$_POST['edit']}");
   if($editing){
            $message = [
            'type' => 'success',
            'text' => 'Ajoyib'
        ]; 
        }
        else {
           $message = [
            'type' => 'danger',
            'text' => 'Xatolik: '.mysqli_error($conn)
        ];  
        }
}



if(isset($_POST['save'])){
$name = $_FILES['img']['name'];
$format = explode(".",$name);
$format = $format[count($format)-1];  
$size   = $_FILES['img']['size'];
    
  if($format == 'jpg' || format == 'JPG' || format == 'jpeg' || format == 'JPEG' || format == 'png' || format == 'PNG'){
      
      if($size<=286720){
        
     $path = 'upload';  
       if(!is_dir($_SERVER['DOCUMENT_ROOT']."/$path")) {
       mkdir($_SERVER['DOCUMENT_ROOT']."/$path", 0777, true);
       }
    $path = 'upload/'.date("y");  
       if(!is_dir($_SERVER['DOCUMENT_ROOT']."/$path")) {
       mkdir($_SERVER['DOCUMENT_ROOT']."/$path", 0777, true);
       }      
    $path = 'upload/'.date("y")."/".date("m");  
       if(!is_dir($_SERVER['DOCUMENT_ROOT']."/$path")) {
       mkdir($_SERVER['DOCUMENT_ROOT']."/$path", 0777, true);
       } 
    $path = 'upload/'.date("y")."/".date("m")."/".date("d");  
       if(!is_dir($_SERVER['DOCUMENT_ROOT']."/$path")) {
       mkdir($_SERVER['DOCUMENT_ROOT']."/$path", 0777, true);
       }
    $img = date("his")."_".rand(100000,999999)."_".rand(100,999).".$format";
    $uploading = move_uploaded_file($_FILES['img']['tmp_name'],$_SERVER['DOCUMENT_ROOT']."/$path/$img");
    if($uploading){
        $title  = mysqli_real_escape_string($conn,$_POST['title']);
        $cat    = mysqli_real_escape_string($conn,$_POST['cat']);
        $date   = mysqli_real_escape_string($conn,$_POST['date']);
        $short  = mysqli_real_escape_string($conn,$_POST['short']);
        $full   = mysqli_real_escape_string($conn,$_POST['full']);
        $img    = "/$path/$img";
        
        $adding = mysqli_query($conn,"INSERT INTO news (title,cat,date,short,full,img)
        VALUES ('$title','$cat','$date','$short','$full','$img')");
        if($adding){
            $message = [
            'type' => 'success',
            'text' => 'Ajoyib'
        ]; 
        }
        else {
           $message = [
            'type' => 'danger',
            'text' => 'Xatolik: '.mysqli_error($conn)
        ];  
        }
        
        
        
        
    }else {
        $message = [
            'type' => 'danger',
            'text' => 'Ichki xatolik'
        ]; 
    }
          
          
      }else{
         $message = [
            'type' => 'danger',
            'text' => '280 kbayt dan oshmasin'
        ]; 
      }
      
      
      
  }
    else {
        $message = [
            'type' => 'danger',
            'text' => 'Ruxsat etilmagan format'
        ];
    }
    
    
    
   
    
}



if(isset($message)) {
    echo "
    <div class='alert alert-{$message['type']}'>{$message['text']}</div>
    ";
}
?>




<div class="table-responsive">
    <table class="table table-striped table-sm">
        <thead>
            <tr>
                <th width="10%">Image</th>
                <th>Title</th>
                <th>Cat</th>
                <th>Date</th>
                <th>Views</th>
                <th colspan="2">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
          $news = mysqli_query($conn,"SELECT * FROM news");
              while($new = mysqli_fetch_assoc($news))
            {
                $cat = mysqli_query($conn,"SELECT * FROM cat WHERE id='{$new['cat']}'");
                $cat = mysqli_fetch_assoc($cat);
              echo "
              <tr>
              <td><img src='{$new['img']}' width='100%'></td>
              <td>{$new['title']}</td>
              <td>{$cat['name']}</td>
              <td>{$new['date']}</td>
              <td>{$new['view']}</td>
              <td><a class='btn btn-primary btn-block' href='/admin/?go=editnews&edit={$new['id']}'>Edit</a></td>
              <td><a onclick='return confirm(\"Aniq o`chirilsinmi?\")' class='btn btn-danger btn-block' href='/admin/?go=newslist&del={$new['id']}' >Del</a></td>
              </tr>";
              }
              ?>
        </tbody>
    </table>
</div>