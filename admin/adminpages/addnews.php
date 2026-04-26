<form class="row" action="/admin/?go=newslist" method="POST" enctype="multipart/form-data">
    <div class="col-4">
        <div class="form-group">
           <label for="title">Yangilik sarlavhasi</label>
            <input required type="text" name="title" id="title" class="form-control" placeholder="Yangilik sarlavhasi">
        </div>
    </div>
    <div class="col-2">
        <div class="form-group">
           <label for="date">Yangilik sanasi</label>
            <input required type="date" name="date" id="date" class="form-control" value="<?php echo date("Y-m-d");?>">
        </div>
    </div>
    <div class="col-2">
        <div class="form-group">
            <label for="cat">Bo'limlar</label>
            <select required name="cat" id="cat" class="form-control">
                <option value="">Bo'limni tanlang</option>
                <?php
                $cats = mysqli_query($conn,"SELECT * FROM cat");
                while($cat = mysqli_fetch_assoc($cats))
                {
                    echo "<option value='{$cat['id']}'>{$cat['name']}</option>";
                }
                
                ?>
            </select>
        </div>
    </div>
    <div class="col-4">
       <label for="img">Yangilik rasmi</label>
        <div class="input-group mb-3">
            
            <div class="custom-file">
                <input required type="file" name="img" class="custom-file-input" id="img" aria-describedby="inputGroupFileAddon01">
                <label class="custom-file-label" for="img">Rasmni tanlang</label>
            </div>
        </div>
    </div>
    <div class="col-12">
        <hr>
        <textarea required name="short" id="short"></textarea>
    </div>
    <div class="col-12">
        <hr>
        <textarea required name="full" id="full"></textarea>
        <hr>
    </div>
    <div class="col-2 offset-10">
        <button name="save" class="btn btn-primary btn-block">Save</button>
    </div>
</form>
