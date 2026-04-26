    <div class="container mt-1">
        <div class="row">
            <!---- MAIN NEWS--->
            <div class="col-8">
             <?php 
            $news = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM news ORDER BY date DESC, id DESC LIMIT 1"));    
                ?>  
               
                <a class="row ps-0 text-decoration-none" href="?page=full&id=<?php echo $news['id'];?>" style="background:#EFF2F8">
                    <div class="col-6 ps-0">
                        <img src="<?php echo $news['img'];?>" width="100%">
                    </div>
                    <div class="col-6">
                        <div class="news-meta text-secondary mt-2"><span><?php echo $news['date'];?></span></div>
                        <span class="text-dark hoverBlue shrift hoverUnder" style="font-size:22px;font-weight:600"><?php echo $news['title'];?></span>
                        <p class="text-dark" style="margin:0"><?php
                            $news['short'] = strip_tags($news['short']);
                            if(strlen($news['short'])>340)
                            {
                                echo substr($news['short'],0,340)."...";
                            } else {
                               echo $news['short'];
                            }
                           
                            
                            
                            ?></p>
                    </div>
                </a>
                <div class="row mt-3">
                   <?php
                    $new = mysqli_query($conn,"SELECT * FROM news ORDER BY date DESC,id DESC LIMIT 4 OFFSET 1");
                    while($news = mysqli_fetch_assoc($new)){
                        echo "
                         <div class=\"col-6 mb-2\">
                        <div class=\"row ps-0\">
                            <div class=\"col-4 ps-0\">
                                <img src=\"{$news['img']}\" width=\"100%\">
                            </div>
                            <div class=\"col-8 ps-0\">
                                <span class=\"meta\"><i class=\"fi fi-calendar mb-2\"></i> {$news['date']}</span>
                                <a href=\"/?page=full&id={$news['id']}\" class=\"d-block lineNone hoverBlue shrift text-decoration-none text-dark\">{$news['title']}</a>
                                <hr>
                            </div>
                        </div>
                    </div>
                    
                        ";
                    }
                    
                    
                    ?>
                       
                       
                   
                </div>

                <div class="row">
              <?php
                $new = mysqli_query($conn,"SELECT * FROM news ORDER BY date DESC,id DESC LIMIT 3 OFFSET 5");  
                    while($news = mysqli_fetch_assoc($new)){
                    $cat = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM cat WHERE id={$news['cat']}"));    
                        
                        echo "
                        <div class=\"col-4 ps-0 mb-2\">
                        <a class=\"d-block rel\" href=\"\">
                            <img src=\"{$news['img']}\" width=\"100%\">
                            <span class=\"catname\">{$cat['name']}</span>
                        </a>

                        <span class=\"meta\"><i class=\"fi fi-calendar mb-2\"></i> {$news['date']}</span>
                        <a href=\"/?page=full&id={$news['id']}\" class=\" text-decoration-none d-block text-dark hoverBlue shrift hoverUnder\" style=\"font-size:16px;font-weight:600\">{$news['title']}</a>
                    </div>
                    
                        ";
                    }
                    
                    
                    
                    ?>
                   </div>



            </div>
            <!---- MAIN NEWS END--->



            <!---- O'NG TARAF LENTA NEWS--->
            <div class="col-4">
                <h5 class="title d-flex align-items-center">So'ngi yangiliklar</h5>
                <div class="row">
                    <ul class="col-12 list-unstyled">
                   <?php
                        $new = mysqli_query($conn,"SELECT * FROM news ORDER BY date DESC,id DESC LIMIT 8");
                        while($news = mysqli_fetch_assoc($new)){
                          echo "
                          <li class=\"border-bottom py-3\">
                            <span class=\"meta\"><i class=\"fi fi-calendar mb-2\"></i>{$news['date']}</span>
                            <a href=\"/?page=full&id={$news['id']}\" class=\"d-block lineNone hoverBlue shrift text-decoration-none text-dark\">{$news['title']}</a>
                        </li>";  
                        }
                        
                        
                        ?>
                           
                           
                           
                        
                        

                    </ul>
                    <div class="col-12">
                        <a href="" class="more text-decoration-none text-dark">
                            <span class="shrift">Ko'proq yangiliklar</span>

                        </a>
                    </div>
                </div>
            </div>
            <!---- O'NG TARAF LENTA NEWS END--->
        </div>
    </div>
    <div class="container-fluid my-2" style="background:#f0f0f0">
        <div class="container">
            <img src="/img/rek2.jpg" width="100%">
        </div>
    </div>
    <div class="container mt-2">
        <div class="row">
            <div class="col-12 my-2">
                <h5 class="title">Dolzarb Xabarlar</h5>
            </div>
            <div class="col-6">
                <div class="row">
                    <div class="col-12 ps-0 mb-2">
                        <a class="d-block rel" href="">
                            <img src="img/cover.jpg" width="100%">
                            <span class="catname">Uzbekistan</span>
                        </a>

                        <span class="meta"><i class="fi fi-calendar mb-2"></i> 14:08 / 03-03-2021</span>
                        <a href="" class=" text-decoration-none d-block text-dark hoverBlue shrift hoverUnder" style="font-size:16px;font-weight:600">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aperiam libero quisquam, molestiae!</a>
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Autem ducimus, odio nesciunt, nisi totam corporis ab ipsam nulla. Ullam necessitatibus quidem, culpa numquam asperiores architecto similique sapiente, porro sunt nisi officiis magnam. Obcaecati aut cum ipsum sapiente tempora harum dolorem nemo modi, officiis assumenda dolor magnam nihil minima possimus qui! Voluptatibus voluptatem rem quas mollitia molestias nisi adipisci, expedita voluptate!</p>
                    </div>

                </div>
            </div>
            <div class="col-6">
                <div class="row">
                    <div class="col-6 ps-0 mb-2">
                        <a class="d-block rel" href="">
                            <img src="img/cover.jpg" width="100%">
                            <span class="catname">Uzbekistan</span>
                        </a>

                        <span class="meta"><i class="fi fi-calendar mb-2"></i> 14:08 / 03-03-2021</span>
                        <a href="" class=" text-decoration-none d-block text-dark hoverBlue shrift hoverUnder" style="font-size:16px;font-weight:600">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aperiam libero quisquam, molestiae!</a>
                    </div>
                    <div class="col-6 ps-0 mb-2">
                        <a class="d-block rel" href="">
                            <img src="img/cover.jpg" width="100%">
                            <span class="catname">Uzbekistan</span>
                        </a>

                        <span class="meta"><i class="fi fi-calendar mb-2"></i> 14:08 / 03-03-2021</span>
                        <a href="" class=" text-decoration-none d-block text-dark hoverBlue shrift hoverUnder" style="font-size:16px;font-weight:600">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aperiam libero quisquam, molestiae!</a>
                    </div>
                    <div class="col-6 ps-0 mb-2">
                        <a class="d-block rel" href="">
                            <img src="img/cover.jpg" width="100%">
                            <span class="catname">Uzbekistan</span>
                        </a>

                        <span class="meta"><i class="fi fi-calendar mb-2"></i> 14:08 / 03-03-2021</span>
                        <a href="" class=" text-decoration-none d-block text-dark hoverBlue shrift hoverUnder" style="font-size:16px;font-weight:600">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aperiam libero quisquam, molestiae!</a>
                    </div>
                    <div class="col-6 ps-0 mb-2">
                        <a class="d-block rel" href="">
                            <img src="img/cover.jpg" width="100%">
                            <span class="catname">Uzbekistan</span>
                        </a>

                        <span class="meta"><i class="fi fi-calendar mb-2"></i> 14:08 / 03-03-2021</span>
                        <a href="" class=" text-decoration-none d-block text-dark hoverBlue shrift hoverUnder" style="font-size:16px;font-weight:600">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aperiam libero quisquam, molestiae!</a>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid my-2" style="background:#f0f0f0">
        <div class="container">
            <div class="row">
                <div class="col-12 mt-3 mb-4">
                    <h5 class="title d-flex align-items-center">So'ngi yangiliklar</h5>
                </div>
                <div class="px-3 col-3 my-1 mb-3">
                    <div class="card border-0 rounded-0">
                        <span class="interImg">
                            <img src="img/cover.jpg">
                            <div class="inter">Intervyu</div>
                        </span>
                        <div class="body">
                            <a href="" class="p-2 interText text-decoration-none d-block text-dark hoverBlue shrift hoverUnder" style="font-size:16px;font-weight:600">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aperiam libero quisquam, molestiae!</a>

                        </div>

                    </div>
                </div>
                <div class="px-3 col-3 my-1 mb-3">
                    <div class="card border-0 rounded-0">
                        <span class="interImg">
                            <img src="img/cover.jpg">
                            <div class="inter">Intervyu</div>
                        </span>
                        <div class="body">
                            <a href="" class="p-2 interText text-decoration-none d-block text-dark hoverBlue shrift hoverUnder" style="font-size:16px;font-weight:600">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aperiam libero quisquam, molestiae!</a>

                        </div>

                    </div>
                </div>
                <div class="px-3 col-3 my-1 mb-3">
                    <div class="card border-0 rounded-0">
                        <span class="interImg">
                            <img src="img/cover.jpg">
                            <div class="inter">Intervyu</div>
                        </span>
                        <div class="body">
                            <a href="" class="p-2 interText text-decoration-none d-block text-dark hoverBlue shrift hoverUnder" style="font-size:16px;font-weight:600">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aperiam libero quisquam, molestiae!</a>

                        </div>

                    </div>
                </div>
                <div class="px-3 col-3 my-1 mb-3">
                    <div class="card border-0 rounded-0">
                        <span class="interImg">
                            <img src="img/cover.jpg">
                            <div class="inter">Intervyu</div>
                        </span>
                        <div class="body">
                            <a href="" class="p-2 interText text-decoration-none d-block text-dark hoverBlue shrift hoverUnder" style="font-size:16px;font-weight:600">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aperiam libero quisquam, molestiae!</a>

                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-12 mt-2 mb-2">
                <h5 class="title d-flex align-items-center">Kun.uz surishtiruvi</h5>
            </div>
            <div class="col-6 p-0" style="background:#f0f0f0">
                <div class="img">
                    <img src="img/cover.jpg" width="100%">
                </div>
                <a href="" class="p-4 interText text-decoration-none d-block text-dark hoverBlue shrift hoverUnder" style="font-size:16px;font-weight:600">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aperiam libero quisquam, molestiae!</a>
            </div>
            <div class="col-6">
                <div class="row">
                    <div class="mb-1 col-12">
                        <div class="row">
                            <div class="col-4 pe-0">
                                <img src="img/cover.jpg" width="100%">
                            </div>
                            <div class="col-8 d-flex align-items-center">
                                <a href="" class="p-1 interText text-decoration-none d-block text-dark hoverBlue shrift hoverUnder" style="font-size:16px;font-weight:600">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aperiam libero quisquam, molestiae!</a>
                            </div>
                        </div>
                    </div>
                    <div class="mb-1 col-12">
                        <div class="row">
                            <div class="col-4 pe-0">
                                <img src="/img/cover.jpg" width="100%">
                            </div>
                            <div class="col-8 d-flex align-items-center">
                                <a href="" class="p-1 interText text-decoration-none d-block text-dark hoverBlue shrift hoverUnder" style="font-size:16px;font-weight:600">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aperiam libero quisquam, molestiae!</a>
                            </div>
                        </div>
                    </div>
                    <div class="mb-1 col-12">
                        <div class="row">
                            <div class="col-4 pe-0">
                                <img src="img/cover.jpg" width="100%">
                            </div>
                            <div class="col-8 d-flex align-items-center">
                                <a href="" class="p-1 interText text-decoration-none d-block text-dark hoverBlue shrift hoverUnder" style="font-size:16px;font-weight:600">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aperiam libero quisquam, molestiae!</a>
                            </div>
                        </div>
                    </div>
                    <div class="mb-1 col-12">
                        <div class="row">
                            <div class="col-4 pe-0">
                                <img src="img/cover.jpg" width="100%">
                            </div>
                            <div class="col-8 d-flex align-items-center">
                                <a href="" class="p-1 interText text-decoration-none d-block text-dark hoverBlue shrift hoverUnder" style="font-size:16px;font-weight:600">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aperiam libero quisquam, molestiae!</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <div class="container mt-2">
        <div class="row">
            <div class="col-12 my-2">
                <h5 class="title d-flex align-items-center">Kun.uz surishtiruvi</h5>
            </div>
            <div class="col-4 ps-0 mb-2">
                <a class="d-block rel" href="">
                    <img src="img/cover.jpg" width="100%">
                    <span class="catname">Uzbekistan</span>
                </a>

                <span class="meta"><i class="fi fi-calendar mb-2"></i> 14:08 / 03-03-2021</span>
                <a href="" class=" text-decoration-none d-block text-dark hoverBlue shrift hoverUnder" style="font-size:16px;font-weight:600">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aperiam libero quisquam, molestiae!</a>
                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Autem ducimus, odio nesciunt, nisi totam corporis ab ipsam nulla. Ullam necessitatibus quidem, culpa numquam asperiores architecto similique sapiente, porro sunt nisi officiis magnam. Obcaecati aut cum ipsum sapiente tempora harum dolorem nemo modi, officiis assumenda dolor magnam nihil minima possimus qui! Voluptatibus voluptatem rem quas mollitia molestias nisi adipisci, expedita voluptate!</p>
            </div>
            <div class="col-4 ps-0 mb-2">
                <a class="d-block rel" href="">
                    <img src="img/cover.jpg" width="100%">
                    <span class="catname">Uzbekistan</span>
                </a>

                <span class="meta"><i class="fi fi-calendar mb-2"></i> 14:08 / 03-03-2021</span>
                <a href="" class=" text-decoration-none d-block text-dark hoverBlue shrift hoverUnder" style="font-size:16px;font-weight:600">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aperiam libero quisquam, molestiae!</a>
                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Autem ducimus, odio nesciunt, nisi totam corporis ab ipsam nulla. Ullam necessitatibus quidem, culpa numquam asperiores architecto similique sapiente, porro sunt nisi officiis magnam. Obcaecati aut cum ipsum sapiente tempora harum dolorem nemo modi, officiis assumenda dolor magnam nihil minima possimus qui! Voluptatibus voluptatem rem quas mollitia molestias nisi adipisci, expedita voluptate!</p>
            </div>
            <div class="col-4 ps-0 mb-2">
                <a class="d-block rel" href="">
                    <img src="img/cover.jpg" width="100%">
                    <span class="catname">Uzbekistan</span>
                </a>

                <span class="meta"><i class="fi fi-calendar mb-2"></i> 14:08 / 03-03-2021</span>
                <a href="" class=" text-decoration-none d-block text-dark hoverBlue shrift hoverUnder" style="font-size:16px;font-weight:600">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aperiam libero quisquam, molestiae!</a>
                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Autem ducimus, odio nesciunt, nisi totam corporis ab ipsam nulla. Ullam necessitatibus quidem, culpa numquam asperiores architecto similique sapiente, porro sunt nisi officiis magnam. Obcaecati aut cum ipsum sapiente tempora harum dolorem nemo modi, officiis assumenda dolor magnam nihil minima possimus qui! Voluptatibus voluptatem rem quas mollitia molestias nisi adipisci, expedita voluptate!</p>
            </div>
            <div class="col-4 ps-0 mb-2">
                <a class="d-block rel" href="">
                    <img src="img/cover.jpg" width="100%">
                    <span class="catname">Uzbekistan</span>
                </a>

                <span class="meta"><i class="fi fi-calendar mb-2"></i> 14:08 / 03-03-2021</span>
                <a href="" class=" text-decoration-none d-block text-dark hoverBlue shrift hoverUnder" style="font-size:16px;font-weight:600">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aperiam libero quisquam, molestiae!</a>
                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Autem ducimus, odio nesciunt, nisi totam corporis ab ipsam nulla. Ullam necessitatibus quidem, culpa numquam asperiores architecto similique sapiente, porro sunt nisi officiis magnam. Obcaecati aut cum ipsum sapiente tempora harum dolorem nemo modi, officiis assumenda dolor magnam nihil minima possimus qui! Voluptatibus voluptatem rem quas mollitia molestias nisi adipisci, expedita voluptate!</p>
            </div>
            <div class="col-4 ps-0 mb-2">
                <a class="d-block rel" href="">
                    <img src="img/cover.jpg" width="100%">
                    <span class="catname">Uzbekistan</span>
                </a>

                <span class="meta"><i class="fi fi-calendar mb-2"></i> 14:08 / 03-03-2021</span>
                <a href="" class=" text-decoration-none d-block text-dark hoverBlue shrift hoverUnder" style="font-size:16px;font-weight:600">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aperiam libero quisquam, molestiae!</a>
                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Autem ducimus, odio nesciunt, nisi totam corporis ab ipsam nulla. Ullam necessitatibus quidem, culpa numquam asperiores architecto similique sapiente, porro sunt nisi officiis magnam. Obcaecati aut cum ipsum sapiente tempora harum dolorem nemo modi, officiis assumenda dolor magnam nihil minima possimus qui! Voluptatibus voluptatem rem quas mollitia molestias nisi adipisci, expedita voluptate!</p>
            </div>
            <div class="col-4 ps-0 mb-2">
                <a class="d-block rel" href="">
                    <img src="img/cover.jpg" width="100%">
                    <span class="catname">Uzbekistan</span>
                </a>

                <span class="meta"><i class="fi fi-calendar mb-2"></i> 14:08 / 03-03-2021</span>
                <a href="" class=" text-decoration-none d-block text-dark hoverBlue shrift hoverUnder" style="font-size:16px;font-weight:600">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aperiam libero quisquam, molestiae!</a>
                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Autem ducimus, odio nesciunt, nisi totam corporis ab ipsam nulla. Ullam necessitatibus quidem, culpa numquam asperiores architecto similique sapiente, porro sunt nisi officiis magnam. Obcaecati aut cum ipsum sapiente tempora harum dolorem nemo modi, officiis assumenda dolor magnam nihil minima possimus qui! Voluptatibus voluptatem rem quas mollitia molestias nisi adipisci, expedita voluptate!</p>
            </div>
            <div class="col-12 my-2">
                <div class="row d-flex align-items-center">
                    <div class="col-1">
                        <img src="img/kun-uz-logo.svg" width="100%">
                    </div>
                    <div class="col-9">
                        <h5 class="">Biznes</h5>
                    </div>
                    <div class="col-2">
                        <a href="">Hamkorlik qilish</a>
                    </div>
                </div>

            </div>
        </div>


    </div>

    <div class="container-fluid pt-3" style="background:#f0f0f0">

        <div class="container position-relative">
            <div class="owl-carousel">
                <div class="card">
                    <img src="img/cover.jpg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Card title</h5>
                    </div>
                </div>
                <div class="card">
                    <img src="img/cover.jpg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Card title</h5>
                    </div>
                </div>
                <div class="card">
                    <img src="img/cover.jpg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Card title</h5>
                    </div>
                </div>
                <div class="card">
                    <img src="img/cover.jpg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Card title</h5>
                    </div>
                </div>
                <div class="card">
                    <img src="img/cover.jpg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Card title</h5>
                    </div>
                </div>
                <div class="card">
                    <img src="img/cover.jpg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Card title</h5>
                    </div>
                </div>
            </div>
        </div>



    </div>
    <div class="container my-2">
        <div class="row">
            <div class="col-6">
                <div class="row">
                    <div class="col-12 mb-2">
                        <h5 class="title d-flex align-items-center">Video Yangilik</h5>
                    </div>
                    <div class="col-12">
                        <a href="" class="bigImg">
                            <img src="img/cover.jpg" width="100%">
                            <div class="play">
                                <div class="icon">
                                    <i class="fi fi-play"></i>
                                </div>

                            </div>
                            <h3 class="imgTitle">
                                Lorem ipsum dolor sit amet, consectetur adipisicing elit.
                            </h3>
                        </a>
                    </div>
                    <div class="col-6 mt-2">
                        <div class="row">
                            <div class="col-12">
                                <a href="" class="smImg">
                                    <img src="img/cover.jpg" width="100%">
                                    <div class="play">
                                        <div class="icon">
                                            <i class="fi fi-play"></i>
                                        </div>

                                    </div>
                                </a>
                            </div>
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-6">
                                        <small>11:04</small>
                                    </div>
                                    <div class="col-6" align="right">
                                        <small class="text-primary">Jahon</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <a href="" class="d-block lineNone hoverBlue shrift text-decoration-none text-dark">Lorem ipsum dolor sit amet, consectetur adipisicing elit.</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 mt-2">
                        <div class="row">
                            <div class="col-12">
                                <a href="" class="smImg">
                                    <img src="img/cover.jpg" width="100%">
                                    <div class="play">
                                        <div class="icon">
                                            <i class="fi fi-play"></i>
                                        </div>

                                    </div>
                                </a>
                            </div>
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-6">
                                        <small>11:04</small>
                                    </div>
                                    <div class="col-6" align="right">
                                        <small class="text-primary">Jahon</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <a href="" class="d-block lineNone hoverBlue shrift text-decoration-none text-dark">Lorem ipsum dolor sit amet, consectetur adipisicing elit.</a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <div class="col-6">
                <div class="row">
                    <div class="col-12 mb-2">
                        <h5 class="title d-flex align-items-center">Foto Yangilik</h5>
                    </div>
                    <div class="col-12">
                        <a href="" class="bigImg">
                            <img src="img/cover.jpg" width="100%">
                            <div class="play">
                                <div class="icon">
                                    <i class="fi fi-camera cam"></i>
                                </div>

                            </div>
                            <h3 class="imgTitle">
                                Lorem ipsum dolor sit amet, consectetur adipisicing elit.
                            </h3>
                        </a>
                    </div>
                    <div class="col-6 mt-2">
                        <div class="row">
                            <div class="col-12">
                                <a href="" class="smImg">
                                    <img src="img/cover.jpg" width="100%">
                                    <div class="play">
                                        <div class="icon">
                                            <i class="fi fi-camera cam"></i>
                                        </div>

                                    </div>
                                </a>
                            </div>
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-6">
                                        <small>11:04</small>
                                    </div>
                                    <div class="col-6" align="right">
                                        <small class="text-primary">Jahon</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <a href="" class="d-block lineNone hoverBlue shrift text-decoration-none text-dark">Lorem ipsum dolor sit amet, consectetur adipisicing elit.</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 mt-2">
                        <div class="row">
                            <div class="col-12">
                                <a href="" class="smImg">
                                    <img src="img/cover.jpg" width="100%">
                                    <div class="play">
                                        <div class="icon">
                                            <i class="fi fi-camera cam"></i>
                                        </div>

                                    </div>
                                </a>
                            </div>
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-6">
                                        <small>11:04</small>
                                    </div>
                                    <div class="col-6" align="right">
                                        <small class="text-primary">Jahon</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <a href="" class="d-block lineNone hoverBlue shrift text-decoration-none text-dark">Lorem ipsum dolor sit amet, consectetur adipisicing elit.</a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div class="container mt-5 h-100">

        <div class="kunApp">
            <img src="img/app-banner.png" width="100%" class="banner">
            <div class="appText">
                <h3>Har doim xabardor boʻling!</h3>
                <p>kun.uz mobil ilovalarini koʻchirib oling va barcha yangiliklar siz bilan</p>
            </div>
            <img src="img/kun-uz-logo.svg" class="appLogo shadow-sm rounded-pill">
            <a href="" class="appStore">
                <img src="img/app-store.svg">
            </a>
            <a href="" class="googlePlay">
                <img src="img/google-play.svg">
            </a>
        </div>


    </div>