<!DOCTYPE html>
<html class="no-js" lang="zxx">

<?php $page_title = "Contact | Interrival Technology Services"; include "includes/head.php"; ?>

<body>

    <!--[if lte IE 9]>
    	<p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="https://browsehappy.com/">upgrade your browser</a> to improve your experience and security.</p>
  	<![endif]-->


    <!--********************************
   		Code Start From Here 
	******************************** -->

    <!-- <div class="cursor-follower"></div> -->

    <?php include "includes/header.php"; ?>
    <!--==============================
    Breadcumb
============================== -->
    <div class="breadcumb-area style2 bg-smoke4">
        <div class="breadcumb-wrapper" data-bg-src="assets/img/interrrival/herobg.jpg">
            <div class="container th-container">
                <div class="breadcumb-content">
                    <h1 class="breadcumb-title">Contact Us</h1>
                    <ul class="breadcumb-menu">
                        <li><a href="index.php">Home</a></li>
                        <li>Contact Us</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>






    <!--==============================
Contact Area  
==============================-->
    <div class="space">
        <div class="container th-container">
            <div class="row gy-4">
                <div class="col-xl-5">
                    <div class="contact-infobox smoke-bg4">
                        <div class="title-area">
                            <span class="sub-title">Work With Us</span>
                            <h3 class="sec-title">Contact Information</h3>
                            <p class="sec-text">Thank you for your interest in Interrival Technology. We're excited to
                                hear
                                from
                                you and discuss your business needs.</p>
                        </div>
                        <div class="about-contact-grid inner-style">
                            <span class="about-contact-icon">
                                <i class="fa-solid fa-headphones-simple"></i>
                            </span>
                            <div class="about-contact-details">
                                <span class="sec-text">Call Us For Query</span>
                                <p class="about-contact-details-text">
                                    <a href="tel:+917406188774">+91 7406188774</a><br>
                                    <a href="tel:+919844344343">+91 9844344343</a>
                                </p>
                            </div>
                        </div>
                        <div class="about-contact-grid inner-style">
                            <span class="about-contact-icon">
                                <i class="fa-light fa-envelope-open-text"></i>
                            </span>
                            <div class="about-contact-details">
                                <span class="sec-text">Email Us Anytime</span>
                                <p class="about-contact-details-text">
                                    <a href="mailto:info@interrivaltechnology.com">Info@interrivaltechnology.com</a> /
                                    <a href="mailto:info@interrival.com">info@interrival.com</a><br><br>
                                    <a href="mailto:hr@interrivaltechnology.com">hr@interrivaltechnology.com</a> / <a
                                        href="mailto:hr@interrival.com">hr@interrival.com</a>
                                </p>
                            </div>
                        </div>
                        <div class="about-contact-grid inner-style">
                            <span class="about-contact-icon">
                                <i class="fa-thin fa-map-location-dot"></i>
                            </span>
                            <div class="about-contact-details">
                                <span class="sec-text">Visit Our Office</span>
                                <p class="about-contact-details-text" style="font-size: 18px;">
                                    <a href="#">B.R.Complex, #22, 2nd floor 1st cross, 1st Main Rd, 1st block, <br>
                                        Nandini Layout, Bengaluru, Karnataka 560096</a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-7">
                    <div class="contact-formbox ms-xl-3 ps-xl-3">
                        <form action="mail.php" method="POST" class="contact-form ajax-contact">
                            <div class="row">
                                <div class="col-sm-6 form-group">
                                    <input type="text" class="form-control" name="name" id="name3"
                                        placeholder="Your Name">
                                    <img src="assets/img/icon/user.svg" alt="">
                                </div>
                                <div class="col-sm-6 form-group">
                                    <input type="email" class="form-control" name="email" id="email"
                                        placeholder="Email Address">
                                    <img src="assets/img/icon/mail.svg" alt="">
                                </div>
                                <div class="col-sm-6 form-group">
                                    <input type="text" class="form-control" name="number" id="number"
                                        placeholder="Phone Number">
                                    <img src="assets/img/icon/call.svg" alt="">
                                </div>
                                <div class="col-sm-6 form-group">
                                    <select name="subject" id="subject" class="form-select nice-select">
                                        <option value="Select Subject" selected="" disabled="">Select Subject</option>
                                        <option value="Talent Acquisition">Talent Acquisition</option>
                                        <option value="IT Services">IT Services</option>
                                        <option value="Corporate Training">Corporate Training</option>
                                        <option value="Marketing Services">Marketing Services</option>
                                        <option value="Infrastructure Management">Infrastructure Management</option>
                                    </select>
                                </div>
                                <div class="form-group col-12">
                                    <textarea name="message" id="message" cols="30" rows="3" class="form-control"
                                        placeholder="Your Message"></textarea>
                                    <img src="assets/img/icon/chat.svg" alt="">
                                </div>
                                <div class="form-btn col-12">
                                    <button type="submit" class="th-btn">
                                        Send Message <img src="assets/img/icon/plane4.svg" alt="">
                                    </button>
                                </div>
                            </div>
                            <p class="form-messages mb-0 mt-3"></p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div><!--==============================
Map Area  
==============================-->
    <div class="space-bottom">
        <div class="container th-container">
            <div class="contact-map style2">
                <iframe
                    src="https://maps.google.com/maps?q=Interrival%20Technology%20Services%20India%20Pvt%20Ltd&amp;t=m&amp;z=15&amp;output=embed"
                    allowfullscreen="" loading="lazy"></iframe>
                <div class="contact-icon">
                    <img src="assets/img/icon/location-dot3.svg" alt="">
                </div>
            </div>
        </div>
    </div>











    <!--==============================
	Footer Area
==============================-->
    <?php include "includes/footer.php"; ?>
    <!--********************************
			Code End  Here 
	******************************** -->
    <?php include "includes/scripts.php"; ?>
</body>
</html>

</html>