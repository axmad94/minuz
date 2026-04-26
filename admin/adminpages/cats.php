<?php
if(isset($_POST['addcat']))
{
    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $result = mysqli_query($conn,"INSERT INTO cat (name) VALUES ('$name')");
}
if(isset($_GET['del']))
{
    $result = mysqli_query($conn,"DELETE FROM cat WHERE id='{$_GET['del']}'");
}
if(isset($_POST['edit']))
{
    $name = mysqli_real_escape_string($conn,$_POST['catname']);
    $result = mysqli_query($conn,"UPDATE cat SET name='$name' WHERE id={$_POST['edit']}");
}

if(isset($result))
{
    if($result){
        $message = [
            "type" => "success",
            "text" => "Ajoyib"
        ];
    }
    else {
        $message = [
            "type" => "danger",
            "text" => "Error: ".mysqli_error($conn)
        ];
    }
    
    echo '
    <div class="alert alert-'.$message['type'].'">'.$message['text'].'</div>
    ';
}
?>

<div class="table-responsive">
        <table class="table table-striped table-bordered">
          <thead>
            <tr>
              <th width="5%">id</th>
              <th width="75%">Name</th>
              <th colspan="2">Action</th>
            </tr>
            <tr>
             <form action="" method="POST">
              <th width="5%">#</th>
              <th width="75%"><input name="name" type="text" class="form-control" placeholder="Enter cat name" required></th>
             <th colspan="2">
              <div class="d-grid">
                  <button name="addcat" class="btn btn-primary btn-block">Add</button>
              </div>
             </th>
           </form> </tr>
          </thead>
          <tbody>
           <?php
              $cats = mysqli_query($conn,"SELECT * FROM cat");
              while($cat = mysqli_fetch_assoc($cats)){
                  echo "
            <tr>
            <form action='' method='POST'>
              <td>{$cat['id']}</td>
              <td><input name='catname' type=\"text\" value=\"{$cat['name']}\" class=\"form-control\"></td>
              <td>
              <div class=\"d-grid\">
                  <button name='edit' value='{$cat['id']}' class=\"btn btn-success btn-block\">Save</button>
              </div>
              
              </td>
              <td>
             
                  <a onclick='return confirm(\"Are you sure?\")' href='/admin/?go=cats&del={$cat['id']}' class=\"btn btn-danger btn-block\">Drop</a>
           
              
              </td>
            </form>
            </tr>
                  ";
              }
              
              
              ?>
           
           

             </tbody>
        </table>
      </div>
    