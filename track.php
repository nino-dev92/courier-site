<?php
include ("db.php");
$sql = "SELECT * FROM shipments WHERE tracking_number = 'uee44323232444'";
$result = mysqli_query($conn, $sql);
// if(mysqli_num_rows($result) > 0){
//     $row = mysqli_fetch_assoc($result);
//     echo $row["id"]. "<br>";
//     echo $row["sender_name"]. "<br>";
//     echo $row["receiver_name"]. "<br>";
//     echo $row["status"]. "<br>";
// }
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/header.css" />
    <link rel="stylesheet" href="styles/general.css" />
    <link href="styles/footer.css" rel="stylesheet" />
    <link href="styles/tracking.css" rel="stylesheet" />
    <title>Track Your Package</title>
</head>
<body>
<header class="header">
  <div class="header-top">
    <div class="header-top-first-side">
      <div class="first-side-top">
        <div class="first-side-top-div">
          <img
            src="images/header-images/phone-volume-solid-full.svg"
            alt="phone-image"
            style="height: 1.1rem"
          />
          433434343
        </div>
        <div class="first-side-top-div">
          <img
            src="images/header-images/envelope-solid-full.svg"
            alt="envelope"
            style="height: 1.1rem"
          />
          email
        </div>
      </div>
      <div class="first-side-bottom first-side-top-div">
        <img
          src="images/header-images/location-dot-solid-full.svg"
          alt="Location"
          style="height: 1.1rem"
        />Location
      </div>
    </div>
    <div class="header-top-second-side">
      <p class="js-date"></p>
    </div>
  </div>
  <div class="header-sticky">
    <div class="header-logo">Logo</div>
    <div class="header-links">
      <a href="index.php">Home</a>
      <a href="index.php">About</a>
      <a href="index.php">Services</a>
      <a href="contact.html">Contact</a>
    </div>
  </div>
</header>
<main>
    <section class="hero tracking-details-container">
                <table>
            <thead>
                <caption style="margin-top: 10rem; margin-bottom:3rem; color:red;font-size:30px; font-weight:700;">Your Package Details</caption>
                <tr>
                    <th>Tracking ID</th>
                    <th>Sender Name</th>
                    <th>Receiver Name</th>
                    <th>Status</th>
                    <th>Location</th>
                </tr>
            </thead>
            <tbody>
                <?php
include ("db.php");
$tracking = null;
if($_SERVER["REQUEST_METHOD"] === "POST"){
   $tracking = $_POST["tracking_number"];
}
$sql = "SELECT * FROM shipments WHERE tracking_number = '$tracking'";
$result = mysqli_query($conn, $sql);
if(mysqli_num_rows($result) > 0){
foreach($result as $row)
{
    ?>
        <tr>
            <td><?=  $row["tracking_number"]; ?></td>
            <td><?=  $row["sender_name"]; ?></td>
            <td><?=  $row["receiver_name"]; ?></td>
            <td><?=  $row["status"]; ?></td>
            <td><?=  $row["location"]; ?></td>

        </tr>
    <?php   
}
}
else{
    
    // echo "No Record Found";
    ?>
        <td colspan="5" style="text-align: center; color:red;">No Record Found</td>
    <?php
}
mysqli_close($conn);
?>
                
                
            </tbody>

        </table>
        <div class="btn-container">
            <a href="index.php"><button class="btn">
                TRACK ANOTHER PACKAGE
            </button></a>
        </div>

    </section>
    
</main>
    
<footer class="footer">
      <div class="footer-first-side">
        <div>
          <img src="" alt="logo" />
        </div>
        <div>
          <p>
            We offer the industry’s most
            <span style="color: red">skilled</span> and
            <span style="color: red">superior</span> technology. We solve the
            <span style="color: red">smallest</span> to the
            <span style="color: red">largest</span> and
            <span style="color: red">most complex logistics</span> challenges,
            whether on a
            <span style="color: red">domestic or global level.</span>
          </p>
        </div>
      </div>
      <div class="footer-second-side">
        <div>
          <h4>SERVICES</h4>
        </div>
        <div>
          <ul>
            <li>Cargo Transportation</li>
            <li>Air Freight</li>
            <li>Ocean Freight</li>
            <li>Packaging And Storage</li>
          </ul>
        </div>
      </div>
      <div class="footer-third-side">
        <div>
          <h4>SITE PAGES</h4>
        </div>
        <div class="footer-links">
          <a href="index.php">Home</a>
          <a href="index.php">About</a>
          <a href="index.php">Services</a>
          <a href="contact.html">Contact</a>
        </div>
      </div>
    </footer>
</body>
</html>