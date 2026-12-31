<!DOCTYPE html>  
<html lang="en">
 
<head>
 
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="keywords" content="">
    <meta name="description" content="">
    <title>PMS</title>

 
    <link rel="shortcut icon" type="image/png" href="home_assets/img/favicon.png">

    <!--all csss-->
    <link rel="stylesheet" href="home_assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="home_assets/css/animate.css">
    <link rel="stylesheet" href="home_assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="home_assets/css/all.min.css">
    <link rel="stylesheet" href="home_assets/css/magnific-popup.css">
    <link rel="stylesheet" href="home_assets/css/style.css">
    <link rel="stylesheet" href="home_assets/css/responsive.css">
    <link rel="stylesheet" href="home_assets/css/calculator.css">

<style>
    
.about-banner {
    background-image: url(http://palnarindia.com/en/images/about-us.jpg);
    background-size: cover;
    background-position: bottom;
    background-attachment: fixed;
}

.header-banner {
    position: relative;
    padding: 150px 30px;
}

.header-banner:before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(2, 27, 78, 0.72);
}

.header-banner .page-title .heading {
    color: #ffffff;
    margin-top: 0;
    margin-bottom: 5px;
    text-align: center;
    font-size: 28px;
    font-weight: 600;
}

.header-banner .path-inner {
    position: relative;
    color: #ffffff;
    text-align: center;
    font-size: 14px;
}

.header-banner .path-inner a {
    color: #ffffff;
    text-decoration: none; 
}



.demozin{padding:40px 0px;}

.page-title {
    position: relative;
}

.pricingTable{
    background-color: #fff; 
    text-align: center;
    margin:0px 30px;
    padding: 15px 0 0;
    box-shadow: 3px 3px 7px 0px rgba(0,0,0,0.3);
    border-radius: 20px;
}
.pricingTable .pricingTable-header{
    background: linear-gradient(transparent,transparent,#e7e7e7);
    padding: 0 0 30px;
}
.pricingTable .title {
    color: #333;
    font-size: 27px;
    font-weight: 600;
    letter-spacing: 0px;
    text-transform: CAPITALIZE;
    margin: 0 0 20px;
}
.pricingTable .title:after{
    content: "";
    background: #18245d;
    width: 160px;
    height: 3px;
    margin: 0px auto 0;
    display: block;
    clear: both;
}
.pricingTable .price-value {
    color: #1c275f;
    font-size: 40px;
    font-weight: 800;
    line-height: 47px;
    letter-spacing: 1px;
    display: block;
}
.pricingTable .price-value sup{
    font-size: 30px;
    vertical-align: bottom;
}
.pricingTable .pricing-content {
    background: linear-gradient(#14205a, #ffffff);
    border-radius: 0 0 20px 20px;
    padding: 35px 30px;
}
.pricingTable .pricing-content ul{
    text-align: left;
    padding: 0 0 0 20px;
    margin: 0 0 25px;
    display: inline-block;
}
.pricingTable .pricing-content ul li{
    color: #fff;
    font-size: 17px;
    font-weight: 300;
    margin: 0 0 15px;
    letter-spacing: 0.5px;
    position: relative;
}
.pricingTable .pricing-content ul li:last-child{ margin: 0; }

.pricingTable .pricingTable-signup a {
    color: #fff;
    font-size: 18px;
    font-weight: 400;
    font-style: normal;
    text-transform: capitalize;
    letter-spacing: 1px;
    padding: 5px 28px;
    background: #18245d;
    margin: 0 auto;
    border: 0px solid #fff;
    border-radius: 3px;
    display: inline-block;
    transition: all 0.5s;
}

.pricingTable .pricingTable-signup a:hover{
    letter-spacing: 2px;
    box-shadow: 0 0 0 5px rgba(255,255,255,0.5);
}
.pricingTable.orange .title:after{ background-color: #ED8009; }
.pricingTable.orange .price-value{ color: #ED8009; }
.pricingTable.orange .pricing-content{ background: linear-gradient(#ED8009, #FCA531); }

@media only screen and (max-width: 990px){
    .pricingTable{ margin-bottom: 40px; }
}





</style>

    <?php require_once __DIR__ . '/php_compat.php';
    include('config.php');
    $cms_content = array();
    $result = mysql_query("SELECT * from cms_contents",$link);
    if($row = mysql_fetch_array($result)){
        $cms_content = $row;
    }
    ?>
  </head>
  <body>
    <!-- header area start -->
    <header>
        <div class="header-wrapper t-menu">
            <div class="container">
                <div class="row">
                    <div class="col-12 d-flex align-items-center justify-content-between">
                        <div class="logo">
                            <?php if(isset($cms_content['header_logo_link']) && $cms_content['header_logo_link']){ ?>
                                <a href="<?php echo $cms_content['header_logo_link']; ?>">
                            <?php } else { ?>
                                <a href="home.php">
                            <?php } ?>

                                <?php if(isset($cms_content['header_logo']) && $cms_content['header_logo']){ ?>
                                    <img src="<?php echo WEB_URL.$cms_content['header_logo']; ?>" alt="">
                                <?php } else { ?>
                                    <img src="home_assets/img/logo/Logo.png" alt="">
                                <?php } ?>
                            </a>
                        </div>
                        <div class="main-menu">
                            <nav>
                                <ul>
                                    <?php $resulthm = mysql_query("SELECT * from header_menus",$link);
                                    $iii = 1;
                                    while($row_hm = mysql_fetch_array($resulthm)){
                                        if($row_hm['link_name']=='Memberships') {
                                            echo '<li class="active"><a href="'.$row_hm['link_url'].'" target="_blank">'.$row_hm['link_name'].'</a></li>';
                                        } else {
                                            echo '<li><a href="'.$row_hm['link_url'].'" target="_blank">'.$row_hm['link_name'].'</a></li>';
                                        }
                                        $iii = gw_num($iii) + 1;
                                    } ?>

                                   <!-- <li class="active"><a href="#home">Home</a></li>
                                      <li><a href="#"> Memberships </a></li>
                                    <li><a href="index.php" target="_blank">Request a Demo</a></li> 
                                    <li><a href="#contact">Contact</a></li> -->
                                </ul>
                            </nav>
                        </div>
                        <div class="mobile-menu">
                            <i class="fa fa-bars"></i>
                        </div>
                     
                    </div>
                </div>
            </div>
        </div>
    </header>
    
    <!-- header area end -->
<section class="header-banner about-banner aos-init aos-animate" data-aos="fade-up" data-aos-delay="100">
            <div class="container">
            <?php 
                    $data=mysql_query('SELECT * FROM banners WHERE ban_id=5', $link);
                    while($result=mysql_fetch_array($data)){
                        $url=$result['banner_url'];
                ?>
                <div class="page-title">
                    <h1 class="heading aos-init aos-animate" data-aos="fade-up" data-aos-delay="300"><?php echo $result['banner_caption']?></h1>
                </div>
                <!--/.page-tile-->
                <div class="path-inner aos-init aos-animate" data-aos="fade-up" data-aos-delay="400"><a href="https://pay143.com/BridgeOne/">Home</a> / <a class="current"><?php echo $result['banner_caption']?></a></div>
                <?php } ?>
            </div>
            <!--/.container-->
        </section>
        
        
        
        <section class="demozin">
        <div class="container"> 

            <div class="row">
                <?php 
                    $data=mysql_query('SELECT * FROM membership_settings WHERE status="active"', $link);
                    while($result=mysql_fetch_array($data)){
                ?>
                <div class="col-md-4 col-sm-6">
                    <div class="pricingTable">
                        <div class="pricingTable-header">
                            <h3 class="title"><?php echo $result['member_title']; ?></h3>
                            <div class="price-value">$<?php echo $result['member_price']; ?></div>
                        </div>
                        <div class="pricing-content">
                            <ul>
                                <li>Duration <?php echo $result['member_duration']?>  Months</li>
                                <li>Total Complex Allowed <?php echo $result['member_unit_allowed']?></li>
                                <li>Total Sub division Allowed <?php echo $result['member_sub_allowed']?></li>
                                <li>Total Units Allowed <?php echo $result['member_total_allowed']?></li>
                                <?php  $des= json_decode($result['member_privilege']); 
                                for($i=0; gw_num($i)<gw_count($des); $i++){
                                    echo "<li>".$des[$i]."</li>";
                                }
                            ?>
                            </ul>
                            <div class="pricingTable-signup">
                                <a href="<?php echo WEB_URL.$url ?>">Sign Up</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php } ?>
                <!--<div class="col-md-4 col-sm-6">
                    <div class="pricingTable">
                        <div class="pricingTable-header">
                            <h3 class="title">Business</h3>
                            <div class="price-value">$20<sup>.99</sup></div>
                        </div>
                        <div class="pricing-content">
                            <ul>
                                <li>50GB Disk Space</li>
                                <li>50 Email Accounts</li>
                                <li>50GB Bandwidth</li>
                                <li>Maintenance</li>
                                <li>15 Subdomains</li>
                            </ul>
                            <div class="pricingTable-signup">
                                <a href="#">Sign Up</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6">
                    <div class="pricingTable green">
                        <div class="pricingTable-header">
                            <h3 class="title">Premium</h3>
                            <div class="price-value">$30<sup>.99</sup></div>
                        </div>
                        <div class="pricing-content">
                            <ul>
                                <li>50GB Disk Space</li>
                                <li>50 Email Accounts</li>
                                <li>50GB Bandwidth</li>
                                <li>Maintenance</li>
                                <li>15 Subdomains</li>
                            </ul>
                            <div class="pricingTable-signup">
                                <a href="#">Sign Up</a>
                            </div>
                        </div>
                    </div>
                </div>-->
            </div>
        </div>
    </section>
        
        
        

  <footer class="footer-area">
        <div class="footer-top">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-8 text-center">
                        <div class="footer-content">
                            <a href="home.php" target="_blank" class="footer-logo">
                                <?php if(isset($cms_content['footer_logo']) && $cms_content['footer_logo']){ ?>
                                    <img src="<?php echo WEB_URL.$cms_content['footer_logo']; ?>" alt="">
                                <?php } else { ?>
                                    <img src="home_assets/img/logo/footer-logo.png" alt="">
                                <?php } ?>
                            </a>

                            <p><?php echo $cms_content['footer_content']; ?></p>

                            <div class="social-link mb-15">
                                <a target="_blank" href="<?php echo $cms_content['fb_url']; ?>"><i class="fab fa-facebook-f"></i></a>
                                <a target="_blank" href="<?php echo $cms_content['tt_url']; ?>"><i class="fab fa-twitter"></i></a>
                                <a target="_blank" href="<?php echo $cms_content['lk_url']; ?>"><i class="fab fa-linkedin-in"></i></a>
                                <a target="_blank" href="<?php echo $cms_content['yt_url']; ?>"><i class="fab fa-youtube"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom  text-center">
            <p><?php echo gw_date('Y'); ?> @Copyright | <a href="home.php"> PMS </a> | All Right Reserved</p>
        </div>
    </footer>
  
    <script src="home_assets/js/jquery-1.12.4.min.js"></script>
    <script src="home_assets/js/modernizr-3.5.0.min.js"></script>
    <script src="home_assets/js/popper.min.js"></script>
    <script src="home_assets/js/bootstrap.min.js"></script>
    <script src="home_assets/js/jquery.nav.js"></script>
    <script src="home_assets/js/wow.min.js"></script>
    <script src="home_assets/js/owl.carousel.min.js"></script>
    <script src="home_assets/js/jquery.magnific-popup.min.js"></script>
    <script src="home_assets/js/ajax-contact-form.js"></script>
    <script src="home_assets/js/main.js"></script>
    <script src="home_assets/js/calculator.js"></script>
    
    <script> document.addEventListener('contextmenu', event => event.preventDefault()); </script>
    
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    
  </body>

 
</html>
        
        
       
        
        
        
        
        
        