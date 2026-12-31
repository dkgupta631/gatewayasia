<?php require_once __DIR__ . '/php_compat.php'; require_once __DIR__ . '/utility/gateway_site_keys.php'; ?><?php
    include('config.php');

    session_start();

    $form_url = WEB_URL . "contact_ajax_form.php";
    $msg = '';

    $cms_content = array();
    $result = mysql_query("SELECT * from cms_contents",$link);
    if($row = mysql_fetch_array($result)){
        $cms_content = $row;
    }
?>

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





    
  </head>
  <body>
 
    <!-- scroll to top -->
    <a class="scroll-to-top" href="#" style="display: none">
        <i class="fa fa-arrow-up"></i>
    </a>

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
                                        if(gw_num($iii) == 1) {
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

    <!-- main content area start -->
    <main>      
        
    <!--<section id="home" class="hero-area position-relative"> 
        <div class="hero-slider">
            <div class="single-slider"> 
                <div class="bd-example">
                  <div id="carouselExampleCaptions" class="carousel slide" data-ride="carousel">
                    <ol class="carousel-indicators">
                        <?php $result_baz = mysql_query("SELECT * from banners",$link);
                        $oiiii = 0;
                        while($row_baz = mysql_fetch_array($result_baz)){ ?>
                            <li data-target="#carouselExampleCaptions" data-slide-to="<?php echo $oiiii; ?>" class="<?php if(gw_num($oiiii) == 0) { echo 'active'; } ?>"></li>
                            <?php $oiiii = gw_num($oiiii) + 1;
                        } ?>
                     <li data-target="#carouselExampleCaptions" data-slide-to="0" class="active"></li>
                      <li data-target="#carouselExampleCaptions" data-slide-to="1"></li>
                      <li data-target="#carouselExampleCaptions" data-slide-to="2"></li>   
                    </ol>
                    <div class="carousel-inner">
                       
                        <?php $result_ban = mysql_query("SELECT * from banners",$link);
                        $jjjj = 1;
                        while($row_ban = mysql_fetch_array($result_ban)){ ?>
                            <div class="carousel-item <?php if(gw_num($jjjj) == 1) { echo 'active'; } ?>">
                                <img src="<?php echo WEB_URL . 'img/upload/' . $row_ban['banner_image']; ?>" class="d-block w-100" alt="...">
                                <div class="carousel-caption d-none d-md-block">
                                  <h5><?php echo $row_ban['banner_caption']; ?></h5> 
                                </div>
                               
                            </div>
                            <?php $jjjj = gw_num($jjjj) + 1;
                        }   ?>
                    
                       <div class="carousel-item">
                        <img src="home_assets/img/slide5.jpg" class="d-block w-100" alt="...">
                        <div class="carousel-caption d-none d-md-block">
                          <h5>Property Management Software</h5> 
                        </div>
                      </div>
                      
                      <div class="carousel-item">
                        <img src="home_assets/img/slide3.png" class="d-block w-100" alt="...">
                        <div class="carousel-caption d-none d-md-block">
                          <h5>Property Management Software</h5> 
                        </div>
                      </div> 
                      
                      
                    </div>
                    <a class="carousel-control-prev" href="#carouselExampleCaptions" role="button" data-slide="prev">
                      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                      <span class="sr-only">Previous</span>
                    </a>
                    <a class="carousel-control-next" href="#carouselExampleCaptions" role="button" data-slide="next">
                      <span class="carousel-control-next-icon" aria-hidden="true"></span>
                      <span class="sr-only">Next</span>
                    </a>
                  </div>
            </div>
        </div>
    </section>  -->
    
    
    
    <section class="home-video-banner">
            <video loop="" class="banner-video" playsinline="" autoplay="" muted="" id="videoID">
                <source src="https://player.vimeo.com/external/533591679.hd.mp4?s=639cefd820131628e30f7711a80bf769e91aaccd&amp;profile_id=175" type="video/mp4">
            </video>
        </section>
         
  
 
    <!--<section>
       <div class="container">
            <div class="sr_calculator">
                <h5  style="color:white">Loan Calculator</h5>
                
                <p>Amount ($)       :
                    <input id="amount" type="number">
                </p>
            
                <p>Interest Rate   :
                    <input id="rate" type="number">
                </p>
            
                <p>Months to Pay :
                    <input id="months" type="number">
                </p>
                <button class="btn btn-primary" onclick="Calculate()">Calculate</button>
                <h6 style="color:white" id="total"></h6>
            </div>
       </div>
    </section>-->





        <section id="about" class="about-area position-relative" data-background="home_assets/img/about/about-bg.png"> 
            <div class="container">
 
                
                <div class="row">
                    <div class="col-xl-5">
                        <div class="about-img">
                            <?php if(isset($cms_content['prop_manage_soft_img']) && $cms_content['prop_manage_soft_img']){ ?>
                                <img class="updown-it" src="<?php echo WEB_URL.$cms_content['prop_manage_soft_img']; ?>" alt="">
                            <?php } else { ?>
                                <img class="updown-it" src="home_assets/img/abt.jpg" alt="">
                            <?php } ?>
                        </div>
                    </div>
                    <div class="col-xl-7">
                        <div class="about-content">
                            <?php echo $cms_content['prop_manage_soft_content']; ?>

                            <!-- <h5>Property Management Software</h5>  
                            <p> This lease management software intelligently produces a 360-degree analysis of the property management business. RealSoft helps to automate regular tasks like lead management, facility management, document handling, payment management, invoicing, and several related tasks. Builders, contractors, agents, landlords, companies, individuals, staff, and tenants can make use of the software effortlessly. </p>
                            <p> A general lease/property management software in Cambodia (PMS system) for landlords is beneficial for effective sales / rental management. The major highlighting points in the property management process are as given below. </p>
                            <ul>
                                <li><i class="fa fa-check"></i> Lead management & CRM </li>
                                <li><i class="fa fa-check"></i> Tenancy management</li>
                                <li><i class="fa fa-check"></i>  Facility Management</li>
                            </ul> -->
                            
                        </div>
                    </div>
                </div>
            </div>
        </section>
 
 
        <section id="services" class="services-area pb-40">
            <div class="container">
        
                
                  <div class="row">
                   
                    <div class="col-xl-7">
                        <div class="about-content">
                            <?php echo $cms_content['lead_manage_content']; ?>

                            <!-- <h5>Lead management & CRM</h5>  
                            <p>Lead management is a crucial element in the success of any business. RealSoft allows real estate businesses to manage leads until its successful closure effectively. Property CRM software is the best tool to ensure customer satisfaction and improved business conversion. A real estate CRM software in Cambodia allows you with features such as </p> 
                            <ul>
                                <li><i class="fa fa-check"></i> Receive Lead & Register </li>
                                <li><i class="fa fa-check"></i> Create Lead in System</li>
                                <li><i class="fa fa-check"></i>  Evaluate & Verify Leads</li>
                                <li><i class="fa fa-check"></i>  Send Proposals & Negotiate </li>
                                <li><i class="fa fa-check"></i>  Book & Allocate Resources</li>
                                <li><i class="fa fa-check"></i>  Proposal Follow-up </li> 
                           
                                <li><i class="fa fa-check"></i> Create Lead in System</li>
                                <li><i class="fa fa-check"></i>  Evaluate & Verify Leads</li>
                                <li><i class="fa fa-check"></i>  Send Proposals & Negotiate </li>
                                <li><i class="fa fa-check"></i>  Book & Allocate Resources</li>
                                <li><i class="fa fa-check"></i>  Proposal Follow-up </li> 
                            </ul> -->
                            
                            
                            
                        </div>
                    </div>
                    
                     <div class="col-xl-5">
                        <div class="about-img">
                            <?php if(isset($cms_content['lead_manage_img']) && $cms_content['lead_manage_img']){ ?>
                                <img class="updown-it" src="<?php echo WEB_URL.$cms_content['lead_manage_img']; ?>" alt="">
                            <?php } else { ?>
                                <img class="updown-it" src="https://cratiocrm.com/wp-content/uploads/cratio/sales-lead-workflow.png" alt="">
                            <?php } ?>
                        </div>
                    </div>
                    
                    
                </div>
                
                
                
                  <div class="row">
                    <div class="col-xl-5">
                        <div class="about-img">
                            <?php if(isset($cms_content['tenancy_manage_img']) && $cms_content['tenancy_manage_img']){ ?>
                                <img class="updown-it" src="<?php echo WEB_URL.$cms_content['tenancy_manage_img']; ?>" alt="">
                            <?php } else { ?>
                                <img class="updown-it" src="home_assets/img/tenant.jfif" alt="">
                            <?php } ?>
                        </div>
                    </div>
                    <div class="col-xl-7">
                        <div class="about-content">
                            <?php echo $cms_content['lead_manage_content']; ?>

                            <!-- <h5>Tenancy management</h5>  
                            <p> Tenancy management software allows property managers to control entire operations easily. The real estate CRM software Cambodia helps you manage customers, properties, contracts, leases, and financial details in an organized manner. </p>
                            <ul>
                                <li><i class="fa fa-check"></i> Customer Data Collection (Existing / New)</li>
                                <li><i class="fa fa-check"></i> Customer Documents Collection (Legal & Identity)</li>
                                <li><i class="fa fa-check"></i> Customer Accounts Management</li>
                                <li><i class="fa fa-check"></i> Manage Cheque Payments</li>
                                <li><i class="fa fa-check"></i>  Cheque Submission Reminder</li>
                                <li><i class="fa fa-check"></i> Dashboard Alerts & Notifications</li>
                                <li><i class="fa fa-check"></i>  Sales & Purchase Agreement</li>
                                <li><i class="fa fa-check"></i>  Unit Data Allocations</li>
                                <li><i class="fa fa-check"></i>  Cheque Handling & Invoicing</li>
                                <li><i class="fa fa-check"></i>  Reconciliation, Payments, & Renewals</li>
                            </ul> -->
                            
                        </div>
                    </div>
                </div>
                
                
                
                  <div class="row">
                  
                  <div class="col-xl-6">
                        <div class="about-content">
                            <?php echo $cms_content['facility_manage_content']; ?>

                            <!-- <h5>Facility management</h5>  
                            <p>  Facility management software allows businesses to manage entire operations in the repair, service, and maintenance programs in property management prompt and faster. The interactive (PMS system) property management software Cambodia allows both customers and businesses to enter service requests and other notifications on the feed, saving time. Some of the key features include </p>
                            <ul>
                                <li><i class="fa fa-check"></i> Customized Workflow & BPM </li>
                                <li><i class="fa fa-check"></i> Service Request Entry </li>
                                <li><i class="fa fa-check"></i>  Room / Unit Number Entry </li>
                                <li><i class="fa fa-check"></i>  Service Enquiry Alerts </li>
                                <li><i class="fa fa-check"></i>  Dashboard Notification & Alerts</li>
                                <li><i class="fa fa-check"></i>  Service Inspection Reports</li>
                                <li><i class="fa fa-check"></i>  Service Allocation & Repairs </li> 
                                <li><i class="fa fa-check"></i>  Service Closure Reports</li>
                            </ul> -->
                            
                        </div>
                    </div>
                    
                    
                    <div class="col-xl-6">
                        <div class="about-img">
                            <?php if(isset($cms_content['facility_manage_img']) && $cms_content['facility_manage_img']){ ?>
                                <img class="updown-it" src="<?php echo WEB_URL.$cms_content['facility_manage_img']; ?>" alt="">
                            <?php } else { ?>
                                <img class="updown-it" src="https://www.coralme.com/wp-content/uploads/2020/07/property-management-software-solutions-1-700x500.jpg" alt="">
                            <?php } ?>
                        </div>
                    </div>
                    
                </div>
                
                
                
            
            </div>
        </section>
 

        <!-- video area start -->
        <section class="play-area" >
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="section-title st-2 text-center"> 
                            <h2 class="text-white"><?php echo $cms_content['video_title']; ?></h2>
                        </div>
                      <div class="row justify-content-center">  
                         <div class="col-9">
                             <iframe width="100%" height="400" src="<?php echo $cms_content['video_url']; ?>"></iframe>
                    </div>
                </div>
            </div>
            </div>
            </div>
        </section>
 
        <section class="facility pt-100 pb-0">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-md-6">
                        <div class="single-ext-fea text-center mb-30">
                            <div class="ext-f-icon">
                                <?php if(isset($cms_content['supp_img1']) && $cms_content['supp_img1']){ ?>
                                    <img src="<?php echo WEB_URL.$cms_content['supp_img1']; ?>" alt="">
                                <?php } else { ?>
                                    <img src="home_assets/img/icon/ext-feature-icon/ext-fea-icon-1.png" alt="">
                                <?php } ?>
                            </div>
                            <h4><?php echo $cms_content['supp_title1']; ?></h4>
                            <p> <?php echo $cms_content['supp_content1']; ?> </p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="single-ext-fea text-center mb-30">
                            <div class="ext-f-icon">
                                <?php if(isset($cms_content['supp_img2']) && $cms_content['supp_img2']){ ?>
                                    <img src="<?php echo WEB_URL.$cms_content['supp_img2']; ?>" alt="">
                                <?php } else { ?>
                                    <img src="home_assets/img/icon/ext-feature-icon/ext-fea-icon-1.png" alt="">
                                <?php } ?>
                            </div>
                            <h4><?php echo $cms_content['supp_title2']; ?></h4>
                            <p><?php echo $cms_content['supp_content2']; ?></p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="single-ext-fea text-center mb-30">
                            <div class="ext-f-icon">
                                <?php if(isset($cms_content['supp_img3']) && $cms_content['supp_img3']){ ?>
                                    <img src="<?php echo WEB_URL.$cms_content['supp_img3']; ?>" alt="">
                                <?php } else { ?>
                                    <img src="home_assets/img/icon/ext-feature-icon/ext-fea-icon-1.png" alt="">
                                <?php } ?>
                            </div>
                            <h4><?php echo $cms_content['supp_title3']; ?></h4>
                            <p> <?php echo $cms_content['supp_content3']; ?> </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
     
      
        <section id="contact" class="contact-area">
            <div class="container">
                <div class="col-12">
                    <div class="section-title text-center mb-50">
                    
                        <h2><?php echo $cms_content['contact_title']; ?></h2> 
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-5">
                        <div class="contact-info"> 
                            <div class="single-contact">
                               <div class="contact-icon">
                                   <i class="fa fa-envelope"></i>
                               </div>
                               <div class="single-contact-info">
                                   <h3>Email address</h3>
                                   <a href="mailto:<?php echo $cms_content['contact_email']; ?>"><?php echo $cms_content['contact_email']; ?></a>
                               </div>
                            </div>
                            <div class="single-contact">
                               <div class="contact-icon">
                                   <i class="fa fa-phone"></i>
                               </div>
                               <div class="single-contact-info">
                                   <h3>Phone number</h3>
                                   <a class="mr-2" href="tel:<?php echo $cms_content['contact_phone']; ?>"><?php echo $cms_content['contact_phone']; ?></a> 
                               </div>
                            </div>
                            <div class="single-contact">
                               <div class="contact-icon">
                                   <i class="fa fa-map-marker"></i>
                               </div>
                                   <div class="single-contact-info">
                                   <h3>Location</h3>
                                   <a href="#"><?php echo $cms_content['contact_location']; ?></a>
                               </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-7">
                        <div class="contact-form-wrapper">
                            <form id="contact-form" action="<?php echo $form_url; ?>" method="POST" enctype="multipart/form-data">
                                <p>
                                    <input name="name" type="text" placeholder="Your name" required="">
                                </p>

                                <p>
                                    <input name="email" type="email" placeholder="Email adress" required="">
                                </p>
                                <p>
                                    <input name="subject" type="text" placeholder="Subject" required="">
                                </p>
                                <p>
                                    <textarea name="message" cols="20" rows="10" placeholder="Type your message" required=""></textarea>
                                </p>

                                <div class="">
                                    <input class="form-check-input" type="radio" name="type" value="general" checked>
                                    <p class="form-check-label" for="inlineCheckbox1">General Enquiry</p>
                                </div>
                                <div class="">
                                    <input class="form-check-input" type="radio" name="type" value="business">
                                    <p class="form-check-label" for="inlineCheckbox2">Business Enquiry</p>
                                </div>

                                <div class="gj_capcha_main_div">
                                    <div class="gj_capcha_div">
                                        <div class="g-recaptcha" data-sitekey="<?php echo gw_htmlspecialchars(gatewayAsiaSiteKey('recaptcha'), ENT_QUOTES, 'UTF-8'); ?>"></div>
                                    </div>
                                </div>

                                <p>
                                    <button class="btn btn-t m-0" type="submit">Send message</button>
                                    <span class="form-message text-center d-block mt-2"></span>
                                </p>

                                <?php  if(isset($msg) && $msg) { ?>
                                    <!-- <div id="you" class="alert alert-success alert-dismissable">
                                      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
                                      <h4><?php echo $msg;?>!</h4>
                                    </div> -->
                                <?php } ?>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- contact area end -->

    </main>
 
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