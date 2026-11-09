@extends('user.layout.master')
@section('title', 'Contact Us - Greystar')
@section('content')

    <div class="page_header_default style_one ">
        <div class="parallax_cover">
            <div class="simpleParallax"><img src="assets/images/page-header-default.jpg" alt="bg_image" class="cover-parallax">
            </div>
        </div>
        <div class="page_header_content">
            <div class="auto-container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="banner_title_inner">
                            <div class="title_page">
                                Contact Greystar
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="breadcrumbs creote">
                            <ul class="breadcrumb m-auto">
                                <li><a href="index-2.html">Home</a></li>
                                <li class="active">Contact</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!----header----->
    <!----page-CONTENT----->
    <div id="content" class="site-content ">

        <section class="contact-section">
            <!--===============spacing==============-->
            <div class="pd_top_90"></div>
            <!--===============spacing==============-->
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-6 col-lg-6 mb-5 mb-lg-5 mb-xl-0">
                        <div class="contact_form_box_all type_one">
                            <div class="contact_form_box_inner">
                                <div class="contact_form_shortcode">
                                    <form id="contact-form" method="post"
                                        action="https://themepanthers.com/html/creote-html/contact.php" role="form">

                                        <div class="messages"></div>

                                        <div class="controls">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label> Your Name<br /></label>
                                                        <input type="text" name="name" placeholder="Your Name *"
                                                            required="required" data-error="Enter Your Name">
                                                        <div class="help-block with-errors"></div>
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label> Your Email<br /></label>
                                                        <input type="text" name="email" required="required"
                                                            placeholder="Email *" data-error="Enter Your Email Id">
                                                        <div class="help-block with-errors"></div>
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label> Your Subject<br /></label>
                                                        <input type="text" name="subject" required="required"
                                                            placeholder=" Subject  (Optional)">
                                                    </div>
                                                </div>


                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label> Your Message<br /></label>
                                                        <textarea name="message" placeholder="How can we help you? Please provide details about your inquiry." rows="3" required="required"
                                                            data-error="Please, leave us a message."></textarea>
                                                        <div class="help-block with-errors"></div>
                                                    </div>
                                                </div>

                                                <div class="col-sm-12">
                                                    <div class="form-group mg_top apbtn">
                                                        <button class="theme_btn" type="submit">Send Message</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>



                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 pd_left_30">
                        <div class="title_all_box style_one dark_color">
                            <div class="title_sections left">
                                <div class="before_title">Contact Information</div>
                                <h2>Connect With Our Real Estate Experts</h2>
                                <p>Have a question about our properties, services, or investment opportunities? Send us a message using the form, or reach out using the contact details below. Our team is here to assist you.</p>
                            </div>
                        </div>

                        <div class="contact_box_content style_one">
                            <div class="contact_box_inner icon_yes">
                                <div class="icon_bx">
                                    <span class=" icon-placeholder"></span>
                                </div>
                                <div class="contnet">
                                    <h3> Office Address </h3>
                                    <p>
                                        Brookfield Properties<br>
                                        250 Vesey Street, 15th Floor, New York, NY 10281, USA
                                    </p>
                                </div>
                            </div>
                        </div>
                        <!--===============spacing==============-->
                        <div class="pd_bottom_15"></div>
                        <!--===============spacing==============-->
                        <div class="contact_box_content style_one">
                            <div class="contact_box_inner icon_yes">
                                <div class="icon_bx">
                                    <span class="icon-phone-call"></span>
                                </div>
                                <div class="contnet">
                                    <h3> General Enquiries </h3>
                                    <p>
                                        Phone: +1 212-417-7000<br>
                                        Email: info@brookfieldproperties.com
                                    </p>
                                </div>
                            </div>
                        </div>
                        <!--===============spacing==============-->
                        <div class="pd_bottom_15"></div>
                        <!--===============spacing==============-->
                        <div class="contact_box_content style_one">
                            <div class="contact_box_inner icon_yes">
                                <div class="icon_bx">
                                    <span class="fa fa-clock-o"></span>
                                </div>
                                <div class="contnet">
                                    <h3> Office Hours </h3>
                                    <p>
                                        Monday - Friday: 09:00 to 18:00<br>
                                        Saturday & Sunday: Closed
                                    </p>
                                </div>
                            </div>
                        </div>
                        <!--===============spacing==============-->
                        <div class="pd_bottom_40"></div>
                        <!--===============spacing==============-->
                        <div class="social_media_v_one style_two">
                            <ul>
                                <li>
                                    <a href="#"> <span class="fa fa-facebook"></span>
                                        <small>facebook</small>
                                    </a>
                                </li>
                                <li>
                                    <a href="#"> <span class="fa fa-twitter"></span>
                                        <small>twitter</small>
                                    </a>
                                </li>
                                <li>
                                    <a href="#"> <span class="fa fa-linkedin"></span>
                                        <small>linkedin</small>
                                    </a>
                                </li>
                                <li>
                                    <a href="#"> <span class="fa fa-instagram"></span>
                                        <small>instagram</small>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!--===============spacing==============-->
            <div class="pd_top_70"></div>
            <!--===============spacing==============-->
        </section>
        <section class="contact-map-section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <section class="map-section">
                            <!--Map Outer-->
                            <div class="map-outer">
                                <div class="google-map" id="contact-google-map" data-map-lat="40.7143528"
                                    data-map-lng="-74.015537" data-icon-path="assets/images/pin.png"
                                    data-map-title="New York, USA" data-map-zoom="12"
                                    data-markers='{
                                "marker-1": [40.7143528, -74.015537, "<h4>Greystar</h4><p>250 Vesey Street, New York, NY</p>"]
                                }'>
                                </div>
                            </div>
                        </section>

                    </div>
                </div>
            </div>
            <!--===============spacing==============-->
            <div class="pd_top_90"></div>
            <!--===============spacing==============-->
        </section>
        <!---newsteller--->
        <section class="newsteller style_one bg_dark_1">
            <!--===============spacing==============-->
            <div class="pd_top_40"></div>
            <!--===============spacing==============-->
            <div class="auto-container">
                <div class="row align-items-center">
                    <div class="col-lg-6 col-md-12">
                        <div class="content">
                            <h2>Subscribe for Updates</h2>
                            <p>Stay connected with Greystar for the latest news, property launches, and investment opportunities.</p>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12">
                        <div class="item_scubscribe">
                            <div class="input_group">
                                <form class="mc4wp-form" method="post" data-name="Subscibe">
                                    <div class="mc4wp-form-fields">
                                        <input type="email" name="EMAIL" placeholder="Your email address"
                                            required="">
                                        <input type="submit" value="Sign up">
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--===============spacing==============-->
            <div class="pd_bottom_40"></div>
            <!--===============spacing==============-->
        </section>
        <!---newsteller end--->
    </div>
    </div>
@endsection
