<?php

include "bookenquiry.php";

?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Royal Haven Hotel | Luxury Hotel & Resort</title>

    <meta name="description" content="Experience luxury, comfort and unforgettable hospitality at Royal Haven Hotel.">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">

</head>

<body>

    <?php include 'navbar.php'; ?>


<main>


<!--
HERO SECTION
-->

<section class="hero" id="home">


    <!-- Hero Background Image -->

    <img src="images/herobg.jpg"
         alt="Luxury Hotel"
         class="hero-image">


    <!-- Dark Overlay -->

    <div class="hero-overlay"></div>


    <!-- Hero Content -->

    <div class="container hero-container">
        <div class="row min-vh-100 align-items-center">
            <div class="col-lg-7 col-md-9">

                <!-- Luxury Badge -->

                <div class="hero-badge">

                    <i class="bi bi-stars"></i>

                    Luxury Hotel & Resort

                </div>

                <!-- Main Heading -->

                <h1 class="hero-title"> A Stay Beyond Ordinary </h1>


                <!-- Description -->

                <p class="hero-description">

                    Discover elegant rooms, exceptional hospitality,
                    and world-class amenities designed to create
                    unforgettable moments for every guest.

                </p>


                <!-- Buttons -->

                <div class="hero-buttons">
                    <a href="#booking" class="btn btn-gold">
                        Book Your Stay
                    </a>
                    <a href="#rooms" class="btn btn-outline-light">
                        Explore Rooms
                    </a>
                </div>

            </div> <!-- col -->
        </div> <!-- row -->
    </div> <!-- hero container -->


    <!-- Floating Hotel Highlights -->

    <div class="hero-info">
        <div class="container">
            <div class="row g-0">

                <!-- Item 1 -->
                <div class="col-lg-3 col-md-6">

                    <div class="info-box">
                        <i class="bi bi-door-open"></i>
                        <h3> 150+ </h3>
                        <p> Luxury Rooms </p>
                    </div>

                </div>


                <!-- Item 2 -->
                <div class="col-lg-3 col-md-6">
                    <div class="info-box">
                        <i class="bi bi-star-fill"></i>
                        <h3> 5 Star </h3>
                        <p> Guest Rating </p>
                    </div>
                </div>


                <!-- Item 3 -->
                <div class="col-lg-3 col-md-6">
                    <div class="info-box">
                        <i class="bi bi-cup-hot"></i>
                        <h3> Premium </h3>
                        <p> Dining Experience </p>
                    </div>
                </div>


                <!-- Item 4 -->
                <div class="col-lg-3 col-md-6">
                    <div class="info-box">
                        <i class="bi bi-headset"></i>
                        <h3>  24/7 </h3>
                        <p> Guest Support </p>
                    </div>
                </div>

            </div> <!-- row -->
        </div> <!-- container -->
    </div> <!-- hero info -->



    <!-- Scroll Indicator -->

    <a href="#booking" class="scroll-down">
        <span> Scroll </span>
        <i class="bi bi-chevron-double-down"></i>
    </a>



</section> <!-- hero section -->
















<!--
BOOKING ENQUIRY
 -->


<section class="booking-section" id="booking">

    <div class="booking-overlay">

        <div class="container">

            <div class="booking-card mx-auto">
                <?php if (isset($_GET['success'])) { ?>

                <div id="success-message" class="alert alert-success mb-4">
                Booking enquiry sent successfully!
                </div>

                <script>
                setTimeout(function () {
                window.history.replaceState({}, document.title, "index.php#booking");
                }, 100);
                </script>
                
                <?php } ?>

                <span class="section-badge d-table mx-auto">
                    Book Your Stay
                </span>

                <div class="section-heading text-center mx-auto mb-5">

                    <h2>Reserve Your Luxury Experience</h2>

                    <p>
                        Complete the enquiry form below and our reservations
                        team will contact you shortly with availability and
                        the best rates.
                    </p>

                </div>

                <form action="index.php#booking" method="POST">

    <div class="row g-4">

        <!-- ==========================
                ROW 1
        ========================== -->

        <div class="col-lg-4">

            <input
                type="text"
                name="full_name"
                class="form-control"
                placeholder="Full Name"
                value="<?php echo isset($_POST['full_name']) ? $_POST['full_name'] : ''; ?>"
                required
            >

        </div>

        <div class="col-lg-4">

            <input
                type="email"
                name="email"
                class="form-control"
                placeholder="Email Address"
                value="<?php echo isset($_POST['email']) ? $_POST['email'] : ''; ?>"
                required
            >

            <small style="color: red;">

                <?php echo $email_error; ?>

            </small>

        </div>

        <div class="col-lg-4">

            <input
                type="tel"
                name="phone"
                class="form-control"
                placeholder="Phone Number"
                value="<?php echo isset($_POST['phone']) ? $_POST['phone'] : ''; ?>"
                required
            >

        </div>

        <!-- ==========================
                ROW 2
        ========================== -->

        <div class="col-lg-4">

            <input
                type="date"
                name="check_in"
                class="form-control"
                value="<?php echo isset($_POST['check_in']) ? $_POST['check_in'] : ''; ?>"
                required
            >

        </div>

        <div class="col-lg-4">

            <input
                type="date"
                name="check_out"
                class="form-control"
                value="<?php echo isset($_POST['check_out']) ? $_POST['check_out'] : ''; ?>"
                required
            >

        </div>

        <div class="col-lg-4">

            <select name="room_type" class="form-select" required>

                <option value="" disabled selected>

                    Room Type

                </option>

                <option
                    value="Deluxe Room"
                    <?php if (isset($_POST['room_type']) && $_POST['room_type'] == 'Deluxe Room') echo 'selected'; ?>
                >

                    Deluxe Room

                </option>

                <option
                    value="Executive Suite"
                    <?php if (isset($_POST['room_type']) && $_POST['room_type'] == 'Executive Suite') echo 'selected'; ?>
                >

                    Executive Suite

                </option>

                <option
                    value="Presidential Suite"
                    <?php if (isset($_POST['room_type']) && $_POST['room_type'] == 'Presidential Suite') echo 'selected'; ?>
                >

                    Presidential Suite

                </option>

            </select>

        </div>

        <!-- ==========================
                ROW 3
        ========================== -->

        <div class="col-lg-4">

            <select name="adults" class="form-select" required>

                <option value="" disabled selected>

                    Adults

                </option>

                <option
                    value="1 Adult"
                    <?php if (isset($_POST['adults']) && $_POST['adults'] == '1 Adult') echo 'selected'; ?>
                >

                    1

                </option>

                <option
                    value="2 Adults"
                    <?php if (isset($_POST['adults']) && $_POST['adults'] == '2 Adults') echo 'selected'; ?>
                >

                    2

                </option>

                <option
                    value="3 Adults"
                    <?php if (isset($_POST['adults']) && $_POST['adults'] == '3 Adults') echo 'selected'; ?>
                >

                    3

                </option>

                <option
                    value="4+ Adults"
                    <?php if (isset($_POST['adults']) && $_POST['adults'] == '4+ Adults') echo 'selected'; ?>
                >

                    4+

                </option>

            </select>

        </div>

        <div class="col-lg-4">

            <select name="children" class="form-select" required>

                <option value="" disabled selected>

                    Children

                </option>

                <option
                    value="0"
                    <?php if (isset($_POST['children']) && $_POST['children'] == '0') echo 'selected'; ?>
                >

                    0

                </option>

                <option
                    value="1"
                    <?php if (isset($_POST['children']) && $_POST['children'] == '1') echo 'selected'; ?>
                >

                    1

                </option>

                <option
                    value="2"
                    <?php if (isset($_POST['children']) && $_POST['children'] == '2') echo 'selected'; ?>
                >

                    2

                </option>

                <option
                    value="3"
                    <?php if (isset($_POST['children']) && $_POST['children'] == '3') echo 'selected'; ?>
                >

                    3

                </option>

                <option
                    value="4+"
                    <?php if (isset($_POST['children']) && $_POST['children'] == '4+') echo 'selected'; ?>
                >

                    4+

                </option>

            </select>

        </div>

        <div class="col-lg-4 d-grid">

            <button
                type="submit"
                name="book_enquiry"
                class="btn btn-gold"
            >

                Book Enquiry

            </button>

        </div>

    </div>

</form>

            </div>

        </div>

    </div>

</section>

















<!-- 
ABOUT HOTEL SECTION
 -->

<section class="about-section" id="about">
    <div class="container">
        <div class="row align-items-center g-5">

            <!-- Images -->

            <div class="col-lg-6">
                <div class="about-image-wrapper">
                    <img src="images/aboutsecimg.jpg" class="img-fluid about-main-image" alt="Royal Haven">

                    <div class="experience-card">

                        <h2>25+</h2>

                        <p>Years of Luxury Hospitality</p>

                    </div>
                </div>
            </div>

            <!-- Content -->

            <div class="col-lg-6">
                <span class="section-badge">
                    About Royal Haven
                </span>

                <div class="section-heading">

                    <h2>
                        Where Luxury Meets
                        Exceptional Hospitality
                    </h2>

                    <p>
                        Royal Haven Hotel & Resort offers an unforgettable
                        experience with elegant accommodation, fine dining,
                        world-class amenities, and personalised service
                        designed for every guest.
                    </p>

                </div>

                <!-- Features -->

                <div class="row g-3 mt-4">
                    <div class="col-md-4">
                        <div class="about-feature-card">
                            <i class="bi bi-building"></i>
                            <h6>Luxury Suites</h6>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="about-feature-card">
                            <i class="bi bi-cup-hot"></i>
                            <h6>Fine Dining</h6>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="about-feature-card">
                            <i class="bi bi-water"></i>
                            <h6>Ocean View</h6>
                        </div>
                    </div>
                </div>

                <a href="#rooms" class="btn btn-gold mt-5">
                    Discover Our Rooms
                </a>
            </div>
        </div>

        <!-- Statistics -->

        <div class="row g-4 mt-5">
            <div class="col-md-3 col-6">
                <div class="stats-card">
                    <h2>150+</h2>
                    <p>Luxury Rooms</p>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="stats-card">
                    <h2>25+</h2>
                    <p>Years Experience</p>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="stats-card">
                    <h2>50K+</h2>
                    <p>Happy Guests</p>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="stats-card">
                    <h2>4.9</h2>
                    <p>Guest Rating</p>
                </div>
            </div>

        </div>
    </div>
</section>

















<!--
ROOMS SECTION
 -->

<section class="rooms-section" id="rooms">
    <div class="container">

        <span class="section-badge">
            Luxury Accommodation
        </span>

        <div class="section-heading text-center mx-auto mb-5">
            <h2>Choose Your Perfect Stay</h2>
            <p>
                Discover beautifully designed rooms and suites offering
                modern comfort, elegant interiors, and exceptional hospitality.
            </p>
        </div>

        <div class="row g-4">

            <!-- Room 1 -->
            <div class="col-lg-4 col-md-6">
                <div class="room-card">

                    <div class="room-image">
                        <img src="images/dr.jpg" class="img-fluid" alt="Deluxe Room">
                        <span class="room-price">£120 / Night</span>
                    </div>

                    <div class="room-content">
                        <h4>Deluxe Room</h4>

                        <div class="room-features">
                            <span><i class="bi bi-people-fill"></i> 2 Guests</span>
                            <span><i class="bi bi-aspect-ratio"></i> 35 m²</span>
                            <span><i class="bi bi-wifi"></i> Free Wi-Fi</span>
                        </div>

                        <p>
                            A stylish room featuring premium furnishings,
                            a king-size bed, city views and modern amenities.
                        </p>

                        <a href="#booking" class="btn btn-gold w-100">
                            Book Enquiry
                        </a>
                    </div>

                </div>
            </div>

            <!-- Room 2 -->
            <div class="col-lg-4 col-md-6">
                <div class="room-card">

                    <div class="room-image">
                        <img src="images/er.jpg" class="img-fluid" alt="Executive Suite">
                        <span class="room-price">£220 / Night</span>
                    </div>

                    <div class="room-content">
                        <h4>Executive Suite</h4>

                        <div class="room-features">
                            <span><i class="bi bi-people-fill"></i> 4 Guests</span>
                            <span><i class="bi bi-aspect-ratio"></i> 55 m²</span>
                            <span><i class="bi bi-cup-hot"></i> Breakfast</span>
                        </div>

                        <p>
                            Spacious suite with a private lounge, luxury
                            interiors and premium guest services.
                        </p>

                        <a href="#booking" class="btn btn-gold w-100">
                            Book Enquiry
                        </a>
                    </div>

                </div>
            </div>

            <!-- Room 3 -->
            <div class="col-lg-4 col-md-6 mx-md-auto">
                <div class="room-card">

                    <div class="room-image">
                        <img src="images/pr.jpg" class="img-fluid" alt="Presidential Suite">
                        <span class="room-price">£450 / Night</span>
                    </div>

                    <div class="room-content">
                        <h4>Presidential Suite</h4>

                        <div class="room-features">
                            <span><i class="bi bi-people-fill"></i> 6 Guests</span>
                            <span><i class="bi bi-aspect-ratio"></i> 90 m²</span>
                            <span><i class="bi bi-stars"></i> VIP Services</span>
                        </div>

                        <p>
                            Our most exclusive suite with breathtaking
                            views, luxury amenities and personalised service.
                        </p>

                        <a href="#booking" class="btn btn-gold w-100">
                            Book Enquiry
                        </a>
                    </div>

                </div>
            </div>

        </div>

    </div>
</section>






<!-- 
    AMENITIES
 -->


<section class="amenities-section" id="amenities">

    <div class="container">

        <div class="section-heading text-center">

            <span class="section-badge">
                Premium Amenities
            </span>

            <h2>
                Everything You Need
                For A Perfect Stay
            </h2>

            <p>
                Discover thoughtfully curated facilities designed to deliver
                comfort, relaxation and unforgettable experiences.
            </p>

            <div class="section-divider"></div>

        </div>

        <div class="row g-4 mt-5">

            <div class="col-lg-4 col-md-6">

                <div class="amenity-card">

                    <i class="bi bi-water"></i>

                    <h4>Infinity Pool</h4>

                    <p>
                        Enjoy breathtaking rooftop views while relaxing in our luxurious infinity pool.
                    </p>

                </div>

            </div>

            <div class="col-lg-4 col-md-6">

                <div class="amenity-card">

                    <i class="bi bi-flower1"></i>

                    <h4>Luxury Spa</h4>

                    <p>
                        Refresh your body and mind with premium wellness treatments.
                    </p>

                </div>

            </div>

            <div class="col-lg-4 col-md-6">

                <div class="amenity-card">

                    <i class="bi bi-cup-hot"></i>

                    <h4>Fine Dining</h4>

                    <p>
                        Experience gourmet cuisine prepared by world-class chefs.
                    </p>

                </div>

            </div>

            <div class="col-lg-4 col-md-6">

                <div class="amenity-card">

                    <i class="bi bi-heart-pulse"></i>

                    <h4>Fitness Centre</h4>

                    <p>
                        Stay active with our modern gym equipped with premium facilities.
                    </p>

                </div>

            </div>

            <div class="col-lg-4 col-md-6">

                <div class="amenity-card">

                    <i class="bi bi-car-front"></i>

                    <h4>Free Parking</h4>

                    <p>
                        Secure complimentary parking available throughout your stay.
                    </p>

                </div>

            </div>

            <div class="col-lg-4 col-md-6">

                <div class="amenity-card">

                    <i class="bi bi-wifi"></i>

                    <h4>High-Speed Wi-Fi</h4>

                    <p>
                        Complimentary high-speed internet available across the entire resort.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>














<!-- 
         GALLERY SECTION
 -->

<section class="gallery-section" id="gallery">
    <div class="container">

        <span class="section-badge d-table mx-auto">
            Hotel Gallery
        </span>

        <div class="section-heading text-center mx-auto mb-5">
            <h2>Explore Royal Haven</h2>
            <p>
                Take a glimpse into our elegant interiors, luxurious rooms,
                world-class facilities, and breathtaking surroundings.
            </p>
        </div>

        <div class="row g-4">

            <!-- Gallery Image 1 -->
            <div class="col-lg-4 col-md-6">
                <div class="gallery-card">
                    <img src="images/hl.jpg" class="img-fluid" alt="Hotel Lobby">
                    <div class="gallery-overlay">
                        <h5>Luxury Lobby</h5>
                    </div>
                </div>
            </div>

            <!-- Gallery Image 2 -->
            <div class="col-lg-4 col-md-6">
                <div class="gallery-card">
                    <img src="images/hdr.jpg" class="img-fluid" alt="Deluxe Room">
                    <div class="gallery-overlay">
                        <h5>Deluxe Room</h5>
                    </div>
                </div>
            </div>

            <!-- Gallery Image 3 -->
            <div class="col-lg-4 col-md-6">
                <div class="gallery-card">
                    <img src="images/hr.jpg" class="img-fluid" alt="Restaurant">
                    <div class="gallery-overlay">
                        <h5>Fine Dining</h5>
                    </div>
                </div>
            </div>

            <!-- Gallery Image 4 -->
            <div class="col-lg-4 col-md-6">
                <div class="gallery-card">
                    <img src="images/hs.jpg" class="img-fluid" alt="Swimming Pool">
                    <div class="gallery-overlay">
                        <h5>Infinity Pool</h5>
                    </div>
                </div>
            </div>

            <!-- Gallery Image 5 -->
            <div class="col-lg-4 col-md-6">
                <div class="gallery-card">
                    <img src="images/hspa.jpg" class="img-fluid" alt="Spa">
                    <div class="gallery-overlay">
                        <h5>Luxury Spa</h5>
                    </div>
                </div>
            </div>

            <!-- Gallery Image 6 -->
            <div class="col-lg-4 col-md-6">
                <div class="gallery-card">
                    <img src="images/he.jpg" class="img-fluid" alt="Hotel Exterior">
                    <div class="gallery-overlay">
                        <h5>Royal Haven</h5>
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>











<!-- 
         TESTIMONIALS SECTION
-->

<section class="testimonials-section" id="testimonials">
    <div class="container">

        <span class="section-badge d-table mx-auto">
            Guest Testimonials
        </span>

        <div class="section-heading text-center mx-auto mb-5">
            <h2>What Our Guests Say</h2>
            <p>
                Discover why thousands of guests choose Royal Haven for
                unforgettable stays, exceptional hospitality, and luxurious comfort.
            </p>
        </div>

        <div class="row g-4">

            <!-- Testimonial 1 -->
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card">

                    <div class="testimonial-rating">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                    </div>

                    <p class="testimonial-text">
                        "An unforgettable experience! The rooms were elegant,
                        the staff were incredibly welcoming, and every detail
                        exceeded our expectations."
                    </p>

                    <div class="testimonial-user">
                        <img src="images/test1.jpg" alt="Guest" class="img-fluid">
                        <div>
                            <h5>Emily Johnson</h5>
                            <span>United Kingdom</span>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Testimonial 2 -->
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card">

                    <div class="testimonial-rating">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                    </div>

                    <p class="testimonial-text">
                        "The spa, restaurant, and hospitality were absolutely
                        amazing. We felt relaxed from the moment we arrived."
                    </p>

                    <div class="testimonial-user">
                        <img src="images/test2.jpg" alt="Guest" class="img-fluid">
                        <div>
                            <h5>Michael Brown</h5>
                            <span>Canada</span>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Testimonial 3 -->
            <div class="col-lg-4 col-md-6 mx-md-auto">
                <div class="testimonial-card">

                    <div class="testimonial-rating">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                    </div>

                    <p class="testimonial-text">
                        "A perfect destination for families and couples.
                        Exceptional service, beautiful rooms, and delicious food."
                    </p>

                    <div class="testimonial-user">
                        <img src="images/test3.jpg" alt="Guest"  class="img-fluid">
                        <div>
                            <h5>Sophia Wilson</h5>
                            <span>Australia</span>
                        </div>
                    </div>

                </div>
            </div>

        </div>

    </div>
</section>

















<!-- 
        FAQ SECTION
 -->

<section class="faq-section" id="faq">
    <div class="container">

        <span class="section-badge d-table mx-auto">
            Frequently Asked Questions
        </span>

        <div class="section-heading text-center mx-auto mb-5">
            <h2>Everything You Need To Know</h2>
            <p>
                Find answers to the most common questions about your stay,
                bookings, hotel facilities, and guest services.
            </p>
        </div>

        <div class="accordion" id="faqAccordion">

            <!-- FAQ 1 -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#faqOne">
                        What are the check-in and check-out times?
                    </button>
                </h2>

                <div id="faqOne" class="accordion-collapse collapse show"
                    data-bs-parent="#faqAccordion">

                    <div class="accordion-body">
                        Check-in begins at 2:00 PM, while check-out is until
                        11:00 AM. Early check-in and late check-out are
                        available upon request, subject to availability.
                    </div>

                </div>
            </div>

            <!-- FAQ 2 -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#faqTwo">
                        Do you offer free parking?
                    </button>
                </h2>

                <div id="faqTwo" class="accordion-collapse collapse"
                    data-bs-parent="#faqAccordion">

                    <div class="accordion-body">
                        Yes. Complimentary secure parking is available for all
                        hotel guests throughout their stay.
                    </div>

                </div>
            </div>

            <!-- FAQ 3 -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#faqThree">
                        Is breakfast included with the room?
                    </button>
                </h2>

                <div id="faqThree" class="accordion-collapse collapse"
                    data-bs-parent="#faqAccordion">

                    <div class="accordion-body">
                        Breakfast is included with selected room categories.
                        Please check your room details during your booking enquiry.
                    </div>

                </div>
            </div>

            <!-- FAQ 4 -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#faqFour">
                        Are pets allowed in the hotel?
                    </button>
                </h2>

                <div id="faqFour" class="accordion-collapse collapse"
                    data-bs-parent="#faqAccordion">

                    <div class="accordion-body">
                        Yes, we welcome pets in selected rooms. Please contact
                        us before your arrival to confirm availability and our
                        pet policy.
                    </div>

                </div>
            </div>

            <!-- FAQ 5 -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#faqFive">
                        How can I make a booking enquiry?
                    </button>
                </h2>

                <div id="faqFive" class="accordion-collapse collapse"
                    data-bs-parent="#faqAccordion">

                    <div class="accordion-body">
                        Simply complete the Booking Enquiry form on this page.
                        Our team will contact you shortly to confirm availability
                        and assist you with your reservation.
                    </div>

                </div>
            </div>

        </div>

    </div>
</section>







<!-- 
        STEP 10 : CONTACT SECTION
-->

<section class="contact-section" id="contact">

    <div class="contact-overlay">

        <div class="container">

            <div class="section-heading text-center">

                <span class="section-badge">
                    Contact Us
                </span>

                <h2>
                    We'd Love To Hear From You
                </h2>

                <p>
                    Whether you're planning a luxurious getaway or have any
                    questions, our team is available 24/7 to assist you.
                </p>

            </div>

            <div class="row align-items-center g-5 mt-5">

                <!-- Contact Information -->

                <div class="col-lg-5">

                    <div class="contact-info-card">

                        <h3>Royal Haven Hotel</h3>

                        <p>
                            Experience exceptional hospitality with our dedicated team,
                            ready to make your stay unforgettable.
                        </p>

                        <div class="contact-item">

                            <i class="bi bi-geo-alt-fill"></i>

                            <div>

                                <h6>Address</h6>

                                <p>123 Luxury Avenue, London, United Kingdom</p>

                            </div>

                        </div>

                        <div class="contact-item">

                            <i class="bi bi-telephone-fill"></i>

                            <div>

                                <h6>Phone</h6>

                                <p>+44 1234 567890</p>

                            </div>

                        </div>

                        <div class="contact-item">

                            <i class="bi bi-envelope-fill"></i>

                            <div>

                                <h6>Email</h6>

                                <p>info@royalhaven.com</p>

                            </div>

                        </div>

                        <div class="contact-item">

                            <i class="bi bi-clock-fill"></i>

                            <div>

                                <h6>Reception</h6>

                                <p>Open 24 Hours</p>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- Contact Form -->

                <div class="col-lg-7">

                    <div class="contact-form-card">

                        <form action="#" method="POST">

                            <div class="row g-4">

                                <div class="col-md-6">

                                    <input type="text"
                                           class="form-control"
                                           placeholder="Full Name"
                                           required>

                                </div>

                                <div class="col-md-6">

                                    <input type="email"
                                           class="form-control"
                                           placeholder="Email Address"
                                           required>

                                </div>

                                <div class="col-12">

                                    <input type="text"
                                           class="form-control"
                                           placeholder="Subject"
                                           required>

                                </div>

                                <div class="col-12">

                                    <textarea class="form-control"
                                              rows="6"
                                              placeholder="Your Message"
                                              required></textarea>

                                </div>

                                <div class="col-12">

                                    <button type="submit"
                                            class="btn btn-gold">

                                        Send Message

                                    </button>

                                </div>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

















<!--
        FOOTER
-->

<footer class="footer">

    <div class="container">

        <div class="row gy-5">

            <!-- Hotel Info -->

            <div class="col-lg-4 col-md-6">

                <a href="#home" class="footer-logo">
                    Royal Haven
                </a>

                <p class="footer-text">
                    Experience timeless luxury, exceptional hospitality,
                    and unforgettable stays at Royal Haven Hotel &
                    Resort. Every visit is crafted with comfort,
                    elegance, and world-class service.
                </p>

                <div class="footer-social">

                    <a href="#"><i class="bi bi-facebook"></i></a>

                    <a href="#"><i class="bi bi-instagram"></i></a>

                    <a href="#"><i class="bi bi-twitter-x"></i></a>

                    <a href="#"><i class="bi bi-linkedin"></i></a>

                </div>

            </div>

            <!-- Quick Links -->

            <div class="col-lg-2 col-md-6">

                <h5>Quick Links</h5>

                <ul class="footer-links">

                    <li><a href="#home">Home</a></li>

                    <li><a href="#about">About</a></li>

                    <li><a href="#rooms">Rooms</a></li>

                    <li><a href="#gallery">Gallery</a></li>

                    <li><a href="#contact">Contact</a></li>

                </ul>

            </div>

            <!-- Services -->

            <div class="col-lg-3 col-md-6">

                <h5>Services</h5>

                <ul class="footer-links">

                    <li><a href="#">Luxury Rooms</a></li>

                    <li><a href="#">Restaurant</a></li>

                    <li><a href="#">Spa & Wellness</a></li>

                    <li><a href="#">Swimming Pool</a></li>

                    <li><a href="#">Fitness Centre</a></li>

                </ul>

            </div>

            <!-- Contact -->

            <div class="col-lg-3 col-md-6">

                <h5>Contact Info</h5>

                <ul class="footer-contact">

                    <li>
                        <i class="bi bi-geo-alt-fill"></i>
                        123 Royal Avenue, London
                    </li>

                    <li>
                        <i class="bi bi-telephone-fill"></i>
                        +44 20 1234 5678
                    </li>

                    <li>
                        <i class="bi bi-envelope-fill"></i>
                        info@royalhaven.com
                    </li>

                    <li>
                        <i class="bi bi-clock-fill"></i>
                        Open 24/7
                    </li>

                </ul>

            </div>

        </div>

        <hr class="footer-divider">

        <div class="footer-bottom">

            <p class="mb-0">
                2025 Royal Haven Hotel & Resort. All Rights Reserved.
            </p>

            <div class="footer-bottom-links">

                <a href="#">Privacy Policy</a>

                <a href="#">Terms & Conditions</a>

            </div>

        </div>

    </div>

</footer>

</main>

   
    

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

    
    

</body>
</html>