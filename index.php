<?php
include 'db.php';
$page = "main";
if(isset($_GET['page'])){
    $page = $_GET['page'];
}

?>
<!DOCTYPE html>
<html lang="uz">

<head>
    <meta charset="UTF-8">
    <title><?php echo $title;?></title>
    <meta name="keywords" content="<?php echo $keywords;?>">
    <meta name="description" content="<?php echo $description;?>">
    <meta name="generator" content="DATA CMS">
    <meta name="author" content="Data Learning Center">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/bootstrap.min.css">

    <link rel="stylesheet" href="css/fontisto/fontisto.min.css">
    <link rel="stylesheet" href="css/main.css?ver=<?php echo rand(1,9999);?>">
    <link rel="stylesheet" href="carusel/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="carusel/assets/owl.theme.default.css">
   
</head>

<body>
    <div class="loader d-flex align-items-center justify-content-center bg-info">
        <i class="fi fi-spinner fi-spin fi-pulse text-white"></i>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <img src="img/rek1.jpg" width="100%">
            </div>
            <div class="col-12">
                <nav class="navbar navbar-expand-lg navbar-light bg-white">
                    <div class="container-fluid">
                        <a class="navbar-brand" href="index.php"><img src="img/kun-uz-logo.svg" alt=""></a>
                        <button class="navbar-toggler text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon text-dark"></span>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                            <ul class="navbar-nav me-auto mb-2 mb-lg-0 relative">
                                <li class="searchFrom">
                                    <button class="btn"><i class="fi fi-search"></i></button>
                                    <input type="text" placeholder="Izlash">
                                </li>
                                <?php
          $cats = mysqli_query($conn,"SELECT * FROM cat");
          while($cat = mysqli_fetch_assoc($cats)){
              echo "
              <li class=\"nav-item\"> <a class=\"nav-link\" aria-current=\"page\" href=\"/?page=cat&id={$cat['id']}\">{$cat['name']}</a></li>
              ";
          }
          
          
          ?>




                            </ul>
                            <div class="d-flex">
                                <div class="langSwitch me-3">
                                    O'zbekcha
                                    <span class="pastga d-flex align-items-center justify-content-center">
                                        <i id="arrowDown" class="fi fi-angle-down "></i>
                                    </span>
                                    <ul class="langs">
                                        <li>Uzbek</li>
                                        <li>Xorazmcha</li>
                                        <li>Ruscha</li>
                                    </ul>

                                </div>




                                <a id="showForm" class="btn rounded-circle" type="submit">
                                    <i showIcon class="fi fi-search"></i>
                                    <i showIcon class="fi fi-close-a
" style="display:none;"></i></a>
                            </div>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
    </div>
<?php
    
    include "pages/$page.php";
    
    ?>

    <div class="container-fluid mt-5 top-foot shadow">
        <div class="container h-100">
            <div class="row h-100">
                <div class="col-11 h-100 d-flex align-items-center">
                    <ul class="footer-menu list-unstyled m-0 p-0">
                        <li><a href="">Sayt haqida</a></li>
                        <li><a href="">RSS</a></li>
                        <li><a href="">Aloqa</a></li>
                        <li><a href="">Reklama</a></li>
                        <li><a href="">Кун мавзулари</a></li>
                        <li><a href="">Kun.uz jamoasi</a></li>
                    </ul>
                </div>
                <div class="col-1 h-100 d-flex align-items-center justify-content-end">
                    <a href=""><img src="img/18plus-v2.svg" width="100%"></a>
                </div>
            </div>
        </div>
    </div>

    <footer class="container-fluid footer">
        <div class="container h-100">
            <div class="row h-100">
                <div class="col-9 footer-gazal">
                    <p>“KUN.UZ” saytida eʼlon qilingan materiallardan nusxa koʻchirish, tarqatish va boshqa shakllarda foydalanish faqat tahririyat yozma roziligi bilan amalga oshirilishi mumkin.</p>
                    <p>Guvohnoma: №0987. Berilgan sanasi: 22.06.2015-yil. Muassis: “WEB EXPERT” MCHJ. Tahririyat manzili: 100043, Toshkent shahri, K. Yormatov koʻchasi, 12-uy. Elektron manzil: info@kun.uz.</p>
                    <p>Saytda eʼlon qilinayotgan mualliflik maqolalarida keltirilgan fikrlar muallifga tegishli va ular Kun.uz tahririyati nuqtai nazarini ifoda etmasligi mumkin.</p>
                </div>
                <div class="col-3 d-flex align-items-center justify-content-center" height="100%">
                    <ul class="list-unstyled social m-0 p-0">
                        <li><a href=""><i class="fi fi-youtube-play"></i></a></li>
                        <li><a href=""><i class="fi fi-facebook"></i></a></li>
                        <li><a href=""><i class="fi fi-instagram"></i></a></li>
                        <li><a href=""><i class="fi fi-telegram"></i></a></li>
                        <li><a href=""><i class="fi fi-twitter"></i></a></li>
                        <li><a href=""><i class="fi fi-rss"></i></a></li>

                    </ul>
                </div>
            </div>
        </div>
    </footer>

    <a href="#" class="up">
        <i class="fi fi-angle-up"></i>
    </a>


    <script src="js/bootstrap.bundle.min.js"></script>

    <script src="js/jquery-3.5.1.min.js"></script>
    <script src="carusel/owl.carousel.min.js"></script>
    <script src="js/main.js?ver=<?php echo rand(1,9999);?>"></script>
    <script>
        $(document).ready(function() {
            $(".owl-carousel").owlCarousel({
                items: 4,
                margin: 5,
                nav: true,
                loop: true
            });
        });
    </script>
</body>

</html>