<header>
	<?php
    include("menu.php");
    ?>
        <div class="header-area ">
	    <!--Start Top menu-->
            
            <!--End Top menu-->
            <div id="sticky-header" class="main-header-area">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-xl-3 col-lg-3">
                            <div class="logo">
                                <a href="index.php">
                                    <img src="img/logo.png" alt="">
                                </a>
                            </div>
                        </div>
                        <div class="col-xl-9 col-lg-9">
                            <div class="main-menu  d-none d-lg-block">
                                <nav>
                                    <ul id="navigation">
                                        <li><a  href="index.php">home</a></li>
                                        <li><a href="about.php">about</a></li>
                                        <li><a href="#">blog <i class="ti-angle-down"></i></a>
                                            <ul class="submenu">
                                                <li><a href="#">blog</a></li>
                                                <li><a href="#">single-blog</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="#">pages <i class="ti-angle-down"></i></a>
                                            <ul class="submenu">
                                                <ul>
     <li><a href='<?=$menu ["index"]?>'>Главная</a></li>
     <li><a href='<?=$menu ["text1"]?>'>Контакты</a></li>
     <li><a href='<?=$menu ["text2"]?>'>О нас</a></li>
     <li><a href='<?=$menu ["text3"]?>'>3 лаба. Фото</a></li>
     <li><a href='<?=$menu ["text4"]?>'>3 лаба. Файлы</a></li>
</ul>
                                                
                                            </ul>
                                        </li>
                                        <li><a href="#">services</a></li>
                                        <li><a href="contact.php">Contact</a></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mobile_menu d-block d-lg-none"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
