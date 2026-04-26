<?php
if(empty($_GET['edit'])){
    include $_SERVER['DOCUMENT_ROOT']."/admin/adminpages/newslist.php";
}
else {
    $new = mysqli_query($conn,"SELECT * FROM news WHERE id={$_GET['edit']}");
    $new = mysqli_fetch_assoc($new);
?>
<form class="row" action="/admin/?go=newslist" method="POST" enctype="multipart/form-data">
    <div class="col-4">
        <div class="form-group">
           <label for="title">Yangilik sarlavhasi</label>
            <input required type="text" name="title" id="title" class="form-control" placeholder="Yangilik sarlavhasi" value='<?php echo $new['title'];?>'>
        </div>
    </div>
    <div class="col-3">
        <div class="form-group">
           <label for="date">Yangilik sanasi</label>
            <input required type="date" name="date" id="date" class="form-control" value='<?php echo $new['date'];?>'>
        </div>
    </div>
    <div class="col-3">
        <div class="form-group">
            <label for="cat">Bo'limlar</label>
            <select required name="cat" id="cat" class="form-control">
               <?php 
                $catname = mysqli_query($conn,"SELECT * FROM cat WHERE id={$new['cat']}");
                $catname = mysqli_fetch_assoc($catname);
                ?>
                <option value="<?php echo $new['cat'];?>"><?php echo $catname['name'];?></option>
                <?php
                $cats = mysqli_query($conn,"SELECT * FROM cat");
                while($cat = mysqli_fetch_assoc($cats))
                {
                    if($cat['id']!=$new['cat']) {
                    echo "<option value='{$cat['id']}'>{$cat['name']}</option>";
                        }
                }
                
                ?>
            </select>
        </div>
    </div>
    <div class="col-2">
       <label for="img">O'zgartirish uchun bosing</label>
        <div class="input-group mb-3">
           <div id='image' ><img src="<?php echo $new['img'];?>" width="30%" style="cursor:pointer"></div>
            <div class="custom-file" style="display:none" id="imgUpload">
            
                <input type="file" name="img" class="custom-file-input" id="img" aria-describedby="inputGroupFileAddon01">
                <label class="custom-file-label" for="img">Rasmni tanlang</label>
            </div>
        </div>
    </div>
    <div class="col-12">
        <hr>
        <textarea required name="short" id="short"><?php echo $new['short'];?></textarea>
    </div>
    <div class="col-12">
        <hr>
        <textarea required name="full" id="full">
            <?php echo $new['full'];?>
        </textarea>
        <hr>
    </div>
    <div class="col-2 offset-10">
        <button name="edit" value='<?php echo $new['id'];?>' class="btn btn-primary btn-block">Save</button>
    </div>
</form>

<?php
}
?>