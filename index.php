<?php
    include("db.php");
    include("header.html");
    mysqli_close($conn);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/header.css" />
    <link href="styles/footer.css" rel="stylesheet" />
    <link rel="stylesheet" href="styles/home/body.css">
    <link rel="stylesheet" href="styles/general.css" />
    <title>Courier Service</title>
</head>
<body>
    <main>
    <section class="hero">
    <div class="hero-text">
    <h1 style="margin: 0;">WELCOME TO OUR<br> WEBSITE</h1>
    <p>Unbeatable transport and tracking service.</p>
    </div>
    <div class="hero-form">
        <form action="track.php" method="post" class="form">
            <input type="text" name="tracking_number" placeholder="Tracking ID" class="js-tracking" required>
            <input type="submit" value="Track" name="track" class="js-track">
        </form>
    </div>
    <div class="hero-cards-div">
    <div class="hero-card">
        <img src="images/body-images/ship.svg" alt="ship" style="height: 5rem;">
        <h5>SEA FREIGHT</h5>
    </div>
    <div class="hero-card">
        <img src="images/body-images/plane.svg" alt="aeroplane" style="height: 5rem;">
        <h5>AIR FREIGHT</h5>
    </div>
    <div class="hero-card">
        <img src="images/body-images/house.svg" alt="ship" style="height: 5rem;">
        <h5>INSURANCE</h5>
    </div>
    <div class="hero-card">
        <img src="images/body-images/warehouse.svg" alt="warehouse" style="height: 5rem;">
        <h5>WAREHOUSING</h5>
    </div>
    <div class="hero-card">
        <img src="images/body-images/box-open.svg" alt="package" style="height: 5rem;">
        <h5>FORWARDING</h5>
    </div>
    </div>
    </section>
    <section class="about-section">
        <div class="who-are-we-div">
            <div class="who-are-we-image">
            <img src="images/body-images/digital_shop.png" alt="delivery" class="img">
            </div>
            <div class="who-are-we-text">
                <div>
                    <h2>Who are we?</h2>
                    <h5>About Our Cargo Delivery</h5>
                </div>
                <div>
                    <p>Sendex Courier Services is your global transportation management solution. Our functionality organization includes order management, track and trace, business intelligence, and freight audit.</p>
                </div>
                <div class="button-container">
                    <button class="btn">
                        About Us
                    </button>
                </div>

            </div>

        </div>

    </section>
    <section class="about-cargo-delivery" id="about">
    <div class="about-cargo-delivery-text">
        <p>Delivery innovative service</p>
    <h2>About cargo delivery</h2>
    <p style="color: grey;">Express delivery is an innovative service is effective logistics solution for the delivery of small cargo. This service is useful for companies of various effective logistics scale.</p>
    </div>
    <div class="about-cargo-delivery-card-holder">
        <div class="about-cargo-delivery-card">
            <div class="cargo-delivery-card-image">
            <img src="images/body-images/cutomer_service.png" alt="delivery-package" class="card-image">
            </div>
            <div class="circle">
            <img src="images/body-images/truck-fast.svg" alt="truck" class="circle-image">
            </div>
            <div class="cargo-delivery-card-text">
                <h3>Fast Delivery</h3>
                <p>
                    When it comes to logistics, timely delivery is crucial for the success of your business. At Sendex Courier Services, we understand the importance of meeting deadlines and ensuring on-time delivery, everytime.
                </p>

            </div>
        </div>
        <div class="about-cargo-delivery-card">
             <div class="cargo-delivery-card-image">
            <img src="images/body-images/delivery.jpg" alt="delivery-package" class="card-image">
            </div>
            <div class="circle">
            <img src="images/body-images/phone.svg" alt="truck" class="circle-image">
            </div>
             <div class="cargo-delivery-card-text">
                <h3>24/7 Telephone Support</h3>
                <p>At Sendex Courier Services, we understand the importance of seamless communication and round-the-clock assistance for our valued clients.</p>

            </div>            
        </div>
        <div class="about-cargo-delivery-card">
             <div class="cargo-delivery-card-image">
            <img src="images/body-images/warehousepackage.jpg" alt="delivery-package" class="card-image">
            </div>
              <div class="circle">
            <img src="images/body-images/plane.svg" alt="truck" class="circle-image">
            </div>
             <div class="cargo-delivery-card-text">
                <h3>More Than Anywhere Shipping</h3>
                <p>We take pride in being your gateway to the world. With our extensive network and expertise, we navigate the global market with finesse, ensuring that your goods reach international markets efficiently and securely.</p>

            </div>
        </div>
    </div>
    </section>
    <section class="customer-reviews">
        <div class="review-intro-text">
            <p><i>Happy Customer Quotes</i></p>
            <h2>Our Top Reviews</h2>

        </div>
        <div class="customer-reviews-div">
            <div class="star-div">
            <h2>Air Freight</h2>
            <img src="images/body-images/5star.png" alt="5star" style="height: 3rem;">
            </div>
            <div class="custumer-review-text">
                <div class="review-text">
                    <p><i>“ I needed an urgent delivery, and this cargo service exceeded my expectations. Not only did they deliver on time,
                                            but their communication throughout the process was exceptional. Will definitely use their services again.”</i></p>

                </div>
                <div class="review-image-div">
                    <div class="review-image">

                    </div>
                    <div class="review-image-text">
                    <h2>Charles Fraiser</h2>
                    <p>ECommerce</p>
                    </div>

                </div>
                
            </div>
            <div class="review-button-container">
                <button type="button" class=btn><</button>
                <button type="button" class="btn">></button>
            </div>

        </div>

    </section>
    <section class="our-service-container" id="services">
        <div class="our-service-intro-text">
            <p>We Deliver Anything</p>
            <h3>Our Services</h3>
        </div>
        <div class="our-service-card-container">
            <div class="our-service-card">
              <div class="our-service-card-image">
                <img src="images/body-images/service-card-truck.svg" alt="" style="height: 6rem;">
              </div>  
              <div class="our-service-card-text">
                <h2>Road Freight</h2>
                <p>When it comes to transporting goods, road freight is a versatile and cost-effective solution that offers flexibility and convenience.</p>
              </div>
            </div>
            <div class="our-service-card">
                <div class="our-service-card-image">
                <img src="images/body-images/service-card-location.svg" alt="" style="height: 6rem;">
              </div>  
              <div class="our-service-card-text">
                <h2>Air Freight</h2>
                <p>Global Air Freight Network: With an extensive global network of airline partners and agents, we have the capability to handle air freight shipments to and from virtually any destination worldwide.</p>
              </div>
                
            </div>
            <div class="our-service-card">
                <div class="our-service-card-image">
                <img src="images/body-images/service-card-thumbs-up.svg" alt="" style="height: 6rem;">
              </div>  
              <div class="our-service-card-text">
                <h2>Ocean Freight</h2>
                <p>When it comes to transporting large quantity of goods across long distances, ocean freight is a trusted and cost-effective solution. At Sendex Courier Services, we specialize in providing reliable services..</p>
              </div>
            </div>
            <div class="our-service-card">
                <div class="our-service-card-image">
                <img src="images/body-images/service-card-people.svg" alt="" style="height: 6rem;">
              </div>  
              <div class="our-service-card-text">
                <h2>Packaging & Storage</h2>
                <p>When it comes to packaging and storing large quantity of goods, we are a trusted and cost-effective solution. At Sendex Courier Services, we specialize in providing reliable packaging and storage of goods.</p>
              </div>
            </div>

        </div>
        <div class="extra-features-container">
            <div class="extra-features-text">
                <h2>Extra Features</h2>
                <h3>Unbeatable Tracking and Transport <i>Services</i></h3>
                <p>At Sendex Courier Services., we take great pride in offering unbeatable tracking and transport services that are designed to meet all your logistics needs. With our commitment to excellence and customer satisfaction, we have established ourselves as a trusted name in the industry.</p>

            </div>
            <div class="extra-features-image">
        <img src="images/body-images/cargo.jpg" alt=""  class="feature-image">
            </div>

        </div>

    </section>
    </main>
<script src="index.js"></script>
</body>
</html>

<?php
    include("footer.html");
?>