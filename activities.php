    <?php include "common/header.php"; ?>
    <div class="rts__section page__hero__height page__hero__bg" style="background-image: url(assets/images/pages/header__bg.webp);">
        <div class="container">
            <div class="row align-items-center justify-content-center">
                <div class="col-lg-12">
                    <div class="page__hero__content">
                        <h1 class="wow fadeInUp">Activities </h1>
                        <p class="wow fadeInUp font-sm">Our diverse range of activities is designed to offer something for everyone.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- page header end -->

    <!-- our activities -->
    <div class="rts__section activites section__padding">
        <div class="container">
            <div class="row">
                <!-- single service item -->
                <div class="single__service__item if__is__default if__activities">
                    <div class="service__thumb jarallax">
                        <img class="jarallax-img" src="assets/images/pages/activities/1.webp" width="605" height="650" alt="service image">
                    </div>
                    <div class="service__content">
                        <div class="section__content__left">
                            <span class="h6 subtitle__icon__two d-block wow fadeInUp">Winter Activities</span>
                            <h2 class="content__title h2 wow fadeInUp lh-1">Winter Activities</h2>
                        </div>
                        <p class="font-sm mt-20 wow fadeInUp">Enjoy access to nearby slopes, perfect for both beginners and experienced skiers. Explore serene winter landscapes on guided snowshoe tours through nearby trails.</p>
                        <div class="activity__feature wow fadeInUp mt-20">
                            <ul class="list-unstyled">
                                <li><img src="assets/images/icon/sketing.svg" alt="">Skiing & Snowboarding</li>
                                <li><img src="assets/images/icon/wild.svg" alt="">Winter Wildlife Tours</li>
                                <li><img src="assets/images/icon/hot-coffe.svg" alt="">Hot Cocoa by the Fire</li>
                                <li><img src="assets/images/icon/snow.svg" alt="">Snowshoeing</li>
                                <li><img src="assets/images/icon/spa.svg" alt="">Spa & Wellness</li>
                            </ul>
                        </div>
                        <a href="#" class="underline__style wow fadeInUp" data-wow-delay=".4s">Discover More</a>
                    </div>
                </div>
                <!-- single service item end -->

                <!-- single service item -->
                <div class="single__service__item if__is__reverse if__activities">
                    <div class="service__thumb jarallax">
                        <img class="jarallax-img" src="assets/images/pages/activities/2.webp" width="605" height="650" alt="service image">
                    </div>
                    <div class="service__content">
                        <div class="section__content__left">
                            <span class="h6 subtitle__icon__two d-block wow fadeInUp">Summer Activities</span>
                            <h2 class="content__title h2 wow fadeInUp lh-1">Summer Activities</h2>
                        </div>
                        <p class="font-sm mt-20 wow fadeInUp">Enjoy access to nearby slopes, perfect for both beginners and experienced skiers. Explore serene winter landscapes on guided snowshoe tours through nearby trails.</p>
                        <div class="activity__feature wow fadeInUp mt-20">
                            <ul class="list-unstyled">
                                <li><img src="assets/images/icon/sketing.svg" alt="">Guided Hiking Tours</li>
                                <li><img src="assets/images/icon/biking.svg" alt="">Mountain Biking</li>
                                <li><img src="assets/images/icon/swimming.svg" alt="">Outdoor Swimming Pool</li>
                                <li><img src="assets/images/icon/home-theater.svg" alt="">Outdoor Movie Nights</li>
                                <li><img src="assets/images/icon/tenis.svg" alt="">Tennis & Sports Courts</li>
                            </ul>
                        </div>
                        <a href="#" class="underline__style wow fadeInUp" data-wow-delay=".4s">Discover More</a>
                    </div>
                </div>
                <!-- single service item end -->
            </div>
        </div>
        <div class="container pt-120">
            <div class="row g-30">
                <div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="activities__image__card">
                        <div class="activities__thumb">
                            <img src="assets/images/pages/activities/3.webp" width="420" height="585" alt="">
                        </div>
                        <div class="activities__meta">
                            <a href="#" class="h4 title d-block">Cultural Tours</a>
                            <a href="#" class="theme-btn btn-style border"><span>View More</span></a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="activities__image__card">
                        <div class="activities__thumb">
                            <img src="assets/images/pages/activities/4.webp" width="420" height="585" alt="">
                        </div>
                        <div class="activities__meta">
                            <a href="#" class="h4 title d-block">Cooking Classes</a>
                            <a href="#" class="theme-btn btn-style border"><span>View More</span></a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="activities__image__card">
                        <div class="activities__thumb">
                            <img src="assets/images/pages/activities/5.webp" width="420" height="585" alt="">
                        </div>
                        <div class="activities__meta">
                            <a href="#" class="h4 title d-block">Spa & Wellness</a>
                            <a href="#" class="theme-btn btn-style border"><span>View More</span></a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <div class="modal similar__modal fade " id="loginModal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="max-content similar__form form__padding">
                    <div class="d-flex mb-3 align-items-center justify-content-between">
                        <h6 class="mb-0">Login To Moonlit</h6>
                        <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close">
                        </button>
                    </div>
                    <form action="candidate-dashboard.php" method="post" class="d-flex flex-column gap-3">
                        <div class="form-group">
                            <label for="email-popup" class="text-dark mb-3">Your Email</label>
                            <div class="position-relative">
                                <input type="email" name="email-popup" id="email-popup" placeholder="Enter your email" required>

                            </div>
                        </div>
                        <div class="form-group">
                            <label for="password" class="text-dark mb-3">Password</label>
                            <div class="position-relative">
                                <input type="password" name="password" id="password" placeholder="Enter your password" required>

                            </div>
                        </div>
                        <div class="d-flex flex-wrap justify-content-between align-items-center ">
                            <div class="form-check d-flex align-items-center gap-2">
                                <input class="form-check-input mt-0" type="checkbox" value="" id="flexCheckDefault">
                                <label class="form-check-label mb-0" for="flexCheckDefault">
                                    Remember me
                                </label>
                            </div>
                            <a href="#" class="forgot__password text-para" data-bs-toggle="modal" data-bs-target="#forgotModal">Forgot Password?</a>
                        </div>
                        <div class="form-group my-3">
                            <button class="theme-btn btn-style sm-btn fill w-100"><span>Login</span></button>
                        </div>
                    </form>
                    <div class="d-block has__line text-center">
                        <p>Or</p>
                    </div>
                    <div class="d-flex gap-4 flex-wrap justify-content-center mt-20 mb-20">
                        <div class="is__social google">
                            <button class="theme-btn btn-style sm-btn"><span>Continue with Google</span></button>
                        </div>
                        <div class="is__social facebook">
                            <button class="theme-btn btn-style sm-btn"><span>Continue with Facebook</span></button>
                        </div>
                    </div>
                    <span class="d-block text-center ">Don`t have an account? <a href="#" data-bs-target="#signupModal" data-bs-toggle="modal" class="text-primary">Sign Up</a> </span>
                </div>
            </div>
        </div>
    </div>

    <!-- signup form -->
    <div class="modal similar__modal fade " id="signupModal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="max-content similar__form form__padding">
                    <div class="d-flex mb-3 align-items-center justify-content-between">
                        <h6 class="mb-0">Create A Free Account</h6>
                        <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close">
                        </button>
                    </div>

                    <form action="#" class="d-flex flex-column gap-3">
                        <div class="form-group">
                            <label for="sname" class=" text-dark mb-3">Your Name</label>
                            <div class="position-relative">
                                <input type="text" name="sname" id="sname" placeholder="Candidate" required>
                                <i class="fa-light fa-user icon"></i>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="signemail" class=" text-dark mb-3">Your Email</label>
                            <div class="position-relative">
                                <input type="email" name="signemail" id="signemail" placeholder="Enter your email" required>
                                <i class="fa-sharp fa-light fa-envelope icon"></i>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="spassword" class=" text-dark mb-3">Password</label>
                            <div class="position-relative">
                                <input type="password" name="spassword" id="spassword" placeholder="Enter your password" required>
                                <i class="fa-light fa-lock icon"></i>
                            </div>
                        </div>

                        <div class="form-group my-3">
                            <button class="theme-btn btn-style sm-btn fill w-100"><span>Register</span></button>
                        </div>
                    </form>
                    <div class="d-block has__line text-center">
                        <p>Or</p>
                    </div>
                    <div class="d-flex flex-wrap justify-content-center gap-4 mt-20 mb-20">
                        <div class="is__social google">
                            <button class="theme-btn btn-style sm-btn"><span>Continue with Google</span></button>
                        </div>
                        <div class="is__social facebook">
                            <button class="theme-btn btn-style sm-btn"><span>Continue with Facebook</span></button>
                        </div>
                    </div>
                    <span class="d-block text-center ">Have an account? <a href="#" data-bs-target="#loginModal" data-bs-toggle="modal" class="text-primary">Login</a> </span>
                </div>
            </div>
        </div>
    </div>

    <!-- forgot password form -->
    <div class="modal similar__modal fade " id="forgotModal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="max-content similar__form form__padding">
                    <div class="d-flex mb-3 align-items-center justify-content-between">
                        <h6 class="mb-0">Forgot Password</h6>
                        <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close">
                        </button>
                    </div>
                    <form action="#" class="d-flex flex-column gap-3">
                        <div class="form-group">
                            <label for="fmail" class=" text-dark mb-3">Your Email</label>
                            <div class="position-relative">
                                <input type="email" name="email" id="fmail" placeholder="Enter your email" required>
                                <i class="fa-sharp fa-light fa-envelope icon"></i>
                            </div>
                        </div>
                        <div class="form-group my-3">
                            <button class="theme-btn btn-style sm-btn fill w-100"><span>Reset Password</span></button>
                        </div>
                    </form>

                    <span class="d-block text-center ">Remember Your Password? 
                <a href="#" data-bs-target="#loginModal" data-bs-toggle="modal" class="text-primary">Login</a> </span>
                </div>
            </div>
        </div>
    </div>

    <!-- offcanvase menu -->
    <div class="offcanvas offcanvas-start" id="offcanvasRight">
        <div class="rts__btstrp__offcanvase">
            <div class="offcanvase__wrapper">
                <div class="left__side mobile__menu">
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                    <div class="offcanvase__top">
                        <div class="offcanvase__logo">
                            <a href="index.php">
                                <img src="assets/images/logo/logo__two.svg" alt="logo">
                            </a>
                        </div>
                        <p class="description">
                            Welcome to Moonlit, where luxury meets comfort in the heart of canada. Since 1999, we have been dedicated to providing.
                        </p>
                    </div>
                    <div class="offcanvase__mobile__menu">
                        <div class="mobile__menu__active"></div>
                    </div>
                    <div class="offcanvase__bottom">
                        <div class="offcanvase__address">

                            <div class="item">
                                <span class="h6">Phone</span>
                                <a href="tel:+1234567890"><i class="flaticon-phone-flip"></i> +1234567890</a>
                            </div>
                            <div class="item">
                                <span class="h6">Email</span>
                                <a href="mailto:info@hostie.com"><i class="flaticon-envelope"></i>info@hostie.com</a>
                            </div>
                            <div class="item">
                                <span class="h6">Address</span>
                                <a href="#"><i class="flaticon-marker"></i> 280 Augusta Avenue, M5T 2L9 Toronto, Canada</a>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="right__side desktop__menu">
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                    <div class="rts__desktop__menu">
                        <nav class="desktop__menu offcanvas__menu">
                            <ul class="list-unstyled">
                                <li class="slide has__children">
                                    <a class="slide__menu__item" href="#">Home
                                        <span class="toggle"></span>
                                    </a>
                                    <ul class="slide__menu">
                                        <li><a href="index.php">Luxury Hotel</a></li>
                                        <li><a href="index-2.php">Luxe Vista Hotel</a></li>
                                        <li><a href="index-3.php">Ocean Breeze Hotel</a></li>
                                        <li><a href="index-4.php">Apartment Hotel</a></li>
                                        <li><a href="index-5.php">Mountain Hotel</a></li>
                                        <li><a href="index-6.php">City Hotel</a></li>
                                        <li><a href="index-7.php">Beach Hotel</a></li>
                                        <li><a href="index-dark.php">Hotel Dark</a></li>
                                        <li><a href="index-video.php">Hotel Seaside</a></li>
                                    </ul>
                                </li>
                                <li class="slide">
                                    <a class="slide__menu__item" href="about.php">About us
                                    </a>
                                </li>
                                <li class="slide has__children">
                                    <a class="slide__menu__item" href="#">Rooms
                                        <span class="toggle"></span>
                                    </a>
                                    <ul class="slide__menu">
                                        <li><a href="room-one.php">Room One</a></li>
                                        <li><a href="room-two.php">Room Two</a></li>
                                        <li><a href="room-three.php">Room Three</a></li>
                                        <li><a href="room-four.php">Room Four</a></li>
                                        <li><a href="room-details-1.php">Room Details One</a></li>
                                        <li><a href="room-details-2.php">Room Details Two</a></li>
                                    </ul>
                                </li>
                                <li class="slide has__children">
                                    <a class="slide__menu__item" href="#">Blog
                                        <span class="toggle"></span>
                                    </a>
                                    <ul class="slide__menu">
                                        <li><a href="blog.php">Blog</a></li>
                                        <li><a href="blog-details.php">Blog Details</a></li>
                                    </ul>
                                </li>
                                <li class="slide has__children">
                                    <a class="slide__menu__item" href="#">Pages
                                        <span class="toggle"></span>
                                    </a>
                                    <ul class="slide__menu">
                                        <li><a href="resturant.php">Resturant</a></li>
                                        <li><a href="gallery.php">Gallery</a></li>
                                        <li><a href="service.php">Service</a></li>
                                        <li><a href="event.php">Event</a></li>
                                        <li><a href="activities.php">Activities</a></li>
                                    </ul>
                                </li>
                                <li class="slide has__children">
                                    <a class="slide__menu__item" href="contact.php">Contact Us
                                    </a>

                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include "common/footer.php"; ?>
    