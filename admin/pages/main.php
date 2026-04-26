<?php
$go = 'newslist';
if(isset($_GET['go']))
{
    $go = $_GET['go'];
}
$golar = [
    "newslist" => "Yangiliklar ro'yxati",
    "addnews"  => "Yangilik qo'shish",
    "editnews" => "Yangilikni sozlash",
    "cats"     => "Bo'limlar",
    "config"   => "Sozlamalar"
];

?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php
            echo $golar[$go];
            ?></title>
<link rel="stylesheet" href="admin/css/bootstrap.min.css">
   <link rel="stylesheet" href="admin/editor/summernote.min.css">
   <link rel="stylesheet" href="css/fontisto/fontisto.min.css">
    <style>
      .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        user-select: none;
      }

      @media (min-width: 768px) {
        .bd-placeholder-img-lg {
          font-size: 3.5rem;
        }
      }
    </style>
    <link href="css/dashboard.css" rel="stylesheet">
  </head>
  <body>
    
<nav class="navbar navbar-dark sticky-top bg-dark flex-md-nowrap p-0 shadow">
  <a class="navbar-brand col-md-3 col-lg-2 mr-0 px-3" href="/">Saytga o'tish</a>
  <button class="navbar-toggler position-absolute d-md-none collapsed" type="button" data-toggle="collapse" data-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <input class="form-control form-control-dark w-100" type="text" placeholder="Search" aria-label="Search">
  <ul class="navbar-nav px-3">
    <li class="nav-item text-nowrap">
      <a class="nav-link" href="admin/?logout">Sign out</a>
    </li>
  </ul>
</nav>

<div class="container-fluid">
  <div class="row">
    <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
      <div class="position-sticky pt-3">
        <ul class="nav flex-column">
        <?php
            
            foreach($golar as $key=>$value)
            {
                $active ='';
                if($key==$go)
                {
                    $active = 'active';
                }
                echo '
                <li class="nav-item">
            <a class="nav-link '.$active.'" aria-current="page" href="/admin/?go='.$key.'">
              <span data-feather="home"></span>
              '.$value.'
            </a>
          </li>
                ';
            }
            
            ?>
         
            
          
          
           </ul>

       </div>
    </nav>

     <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">
      <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2"><?php
            echo $golar[$go];
            ?></h1>
      </div>
    <?php
      include $_SERVER['DOCUMENT_ROOT']."admin/adminpages/$go.php";  
        
    ?>

      </main>
  </div>
</div>

    <script src="js/jquery-3.5.1.min.js"></script>
    <script src="admin/js/bootstrap.bundle.min.js"></script>
    <script src="admin/editor/summernote.min.js"></script>
    <script>
      $("#image").click(function(){
          $(this).toggle()
          $("#imgUpload").toggle()
      })
    </script>
    <script>
      $("#short,#full").summernote({
          height:150
      });
        
    $("[eye]").click(function(){
        $name = $(this).attr("id")
        if($("[name="+$name+"]").attr("type")=='password')
            {
                $("[name="+$name+"]").attr("type","text")
                $(this).html("<i class='fi fi-low-vision'></i>")
            } else {
                $("[name="+$name+"]").attr("type","password")
                $(this).html("<i class='fi fi-eye'></i>")
            }
        
    })    
      </script>
  </body>
</html>
