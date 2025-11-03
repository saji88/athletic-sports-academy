<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

     <link 
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"  rel="stylesheet">
    <link href='https://fonts.googleapis.com/css?family=Poppins' rel='stylesheet'>
<link rel="stylesheet" href="style.css">
</head>

<body>

   <?php include('include/header.php'); ?>
            <div class="container">
         
             <div class="row bg_1">
            <div class="col-md-4">
                <div class="logo"><img src="images/logo.png"></div>
            </div>
            <div class="col-md-8">
                <div class="navbar">
                    <a href="index.php">Home</a>
                    <a href="http://localhost/athlet_login/athletes_register.php">Join The Event</a>
                    <a href="http://localhost/athlet_login/invi.html">Athlets Invitation</a>
                    <a href="http://localhost/athlet_login/admin/winners.php">winner's spot</a>
                    <a href="http://localhost/sports_gallery/Gallery.php">Event Highlights</a>
                    <a href="http://localhost/sports_gallery/about_us.php">About us</a>
                </div>
            </div>  
             </div>  
            <div class="row count_down">
           <section class="digital-countdown text-center py-5">
  <div class="content_0">
    <h2 class="neon-text"> Wellcome Athletes<br><span>The race begins when the countdown ends</span></h2>
    <div id="digitalClock" class="digital-clock">
      <div><span id="d-days">00</span><small>Days</small></div>
      <div><span id="d-hours">00</span><small>Hours</small></div>
      <div><span id="d-minutes">00</span><small>Minutes</small></div>
      <div><span id="d-seconds">00</span><small>Seconds</small></div>
      
    </div>
    
  </div>
  <div class="entry-ticket">
  <a href="ticket_booking.php" name="submit" role="button">Book Your Tickets For The Event</a>
</div>

</section>
            </div>


<!-- JS -->
<script>
  var eventDate = new Date("Dec 25, 2025 10:00:00").getTime();

  var clockTimer = setInterval(function() {
    var now = new Date().getTime();
    var distance = eventDate - now;

    if (distance < 0) {
      document.getElementById("digitalClock").innerHTML = "🏁 Event Started!";
      clearInterval(clockTimer);
      return;
    }

    var days = Math.floor(distance / (1000 * 60 * 60 * 24));
    var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    var seconds = Math.floor((distance % (1000 * 60)) / 1000);

    document.getElementById("d-days").innerHTML = days.toString().padStart(2, '0');
    document.getElementById("d-hours").innerHTML = hours.toString().padStart(2, '0');
    document.getElementById("d-minutes").innerHTML = minutes.toString().padStart(2, '0');
    document.getElementById("d-seconds").innerHTML = seconds.toString().padStart(2, '0');
  }, 1000);
</script>

<div class="qoute_1"><p>Let Every Step Tell Your Story with<span> Pride</span> </p></div>   
      
   
   
         <div class="content_1">
        <div class="row seg1">
            <div class="col-md-6">
                <div class="article_1">
                    <div class="title">Athletic Hub</div>
                    <div class="para">
                    <p>ATHLETICS FEDERATION OF INDIA
                        The Athletics Federation 
                    of India is the apex body for running
                     and managing athletics in India and affiliated to
                  the World Athletics, AAA and Indian Olympic Association.
                  The AFI has as many as 32 affiliated state units and institutional units.
               The AFI came into existence in 1946 and the federation organises the National Championships, 
                       trains the Indian Athletics National Campers..</p>
                    </div>
                </div>
                    <div class="btn_01">   
                    <a href="athletes_register.php" name="submit" role="button">Join The Race</a>
                    </div>
                </div>
            <div class="col-md-6">
                <div class="side-image">
                 <img src="images/img_1.png">
                </div>
        </div>
        </div>
        </div>        
         <div class="content_2">
        <div class="row seg2">
            
             <div class="col-md-6">
                <div class="side-image">
                 <img src="images/img_2.png">
                </div>
             </div>
            <div class="col-md-6">
                    <div class="article_2">
                     <div class="title">Discover the Treasure of Athletics Training</div>
                        <hr>
                        <div class="para"><p>Our training programs are designed to prepare athletes for track and field events 
                                            with a balance of speed, strength, endurance, and technique. 
                                            From sprinting and long-distance running to jumps and throws,
                                            we provide specialized drills, conditioning,
                                            and coaching that help athletes unlock their true potential.
                                            Every session focuses on skill development, injury prevention, and peak performance.
                                        </p>                
                       </div>
                       <h5>"The pain you feel today will be <br>the strength you feel tomorrow."</h5>
                        <div class="btn_01">   
                    <a href="training.php" name="submit" role="button">Join The Athlete's Training</a>
                    </div>
                    </div> 
            </div>
        </div>                 
        </div>
        <div class="content_3">
        
            <div class="row">
                <div class="col-md-12">                
 
                            <div class="top-text">Athletes!!</div>
                             <div class="bottom-text">"Here Are Your List Of Events"</div>

        </div>
            </div>
      

        <div class="content_3eve">
            <div class="row">
                <div class="col-md-4">
                        <div class="Eventcard_1">
                            <img src="images/event_img1.png">
                           
                            <h3>100m Sprint</h3>
                             <p>Test your speed and endurance in the classic 100m sprint. Open to all age categories with exciting prizes.</p>
                             
                    </div>
                    </div>
                            <div class="col-md-4">             
                            <div class="Eventcard_1">
                                <img src="images/event_img2.png">
                                   
                                 <h3>Relay Race</h3>
                                 <p>A thrilling 4x100m relay where teamwork makes the dream work. Gather your squad and run for glory!</p>
                                 
                          </div>
                             </div>
                                <div class="col-md-4">
                                <div class="Eventcard_1">
                                    <img src="images/event_img3.png">
                                    <h3>High Jump</h3>
                                    <p>Showcase your strength and agility in the high jump competition. How high can you go?</p>
                                    
                                 </div>
                                </div>
                             </div>
        </div>


                 <div class="content_3eve">
                    <div class="row">
                <div class="col-md-4">
                        <div class="Eventcard_1">
                            <img src="images/event_img4.png">
                          
                            <h3>Javaline</h3>
                             <p>Test your speed and endurance in the classic 100m sprint. Open to all age categories with exciting prizes.</p>
                                
                    </div>
                    </div>
                            <div class="col-md-4">             
                            <div class="Eventcard_1">
                                <img src="images/event_img5.png">
                                 <h3>Shot put</h3>
                                 <p>A thrilling 4x100m relay where teamwork makes the dream work. Gather your squad and run for glory!</p>
                           
                          </div>
                             </div>
                                <div class="col-md-4">
                                <div class="Eventcard_1">
                                    <img src="images/event_img6.png">
                                    <h3>Hurdles</h3>
                                    <p>Showcase your strength and agility in the high jump competition. How high can you go?</p>
                                 
                                 </div>
                                </div>
                             </div>
                 </div>

                <div class="content_3eve">
                   <div class="row">
                <div class="col-md-4">
                        <div class="Eventcard_1">
                            <img src="images/event_img7.png">
                        
                            <h3>Long Jump</h3>
                             <p>Test your speed and endurance in the classic 100m sprint. Open to all age categories with exciting prizes.</p>
                               
                    </div>
                    </div>
                            <div class="col-md-4">             
                            <div class="Eventcard_1">
                                <img src="images/event_img8.png">
                                 <h3>Discus throw</h3>
                                 <p>A thrilling 4x100m relay where teamwork makes the dream work. Gather your squad and run for glory!</p>
                              
                          </div>
                             </div>
                                <div class="col-md-4">
                                <div class="Eventcard_1">
                                    <img src="images/event_img9.png">
                                    <h3>Hammer throw</h3>
                                    <p>Showcase your strength and agility in the high jump competition. How high can you go?</p>
                                 
                                 </div>
                                </div>
                              </div>
                </div>
        </div>
            <div class="content_4">
                <footer>
  <div class="container">
    <div class="row">
      
      <div class="col-md-4">
        <h5>About Us</h5>
        <p>Dedicated to inspiring athletes and organizing world-class sporting events.</p>
      </div>
      
      <div class="col-md-2">
        <h5>Quick Links</h5>
        <ul class="list-unstyled">
          <li><a href="#">Home</a></li>
          <li><a href="#">Events</a></li>
          <li><a href="athletes_register.php">Registration</a></li>
          <li><a href="Gallery.php">Gallery</a></li>
           <li><a href="http://localhost/sports_gallery/message.php">Feedback</a></li>
          
        </ul>
      </div>
      
      <div class="col-md-3">
        <h5>Contact</h5>
        <p>Email: info@athleticshub.com</p>
        <p>Phone: +91 9876543210</p>
        <p>Location: Sports Complex, City</p>
      </div>
      
      <div class="col-md-3">
       <!-- Social Media Footer -->

  <p>Follow us on</p>
  <div class="d-flex gap-4 fs-3">
    <a href="https://facebook.com" target="_blank" class="text-black">
      <i class="bi bi-facebook"></i>
    </a>
    <a href="https://instagram.com" target="_blank" class="text-black">
      <i class="bi bi-instagram"></i>
    </a>
    <a href="https://twitter.com" target="_blank" class="text-black">
      <i class="bi bi-twitter"></i>
    </a>
  </div>
  
      </div>
    </div>
    <hr>
    <p class="text-center">© 2025 Athletics Hub | "Fuel Your Passion, Run Beyond Limits"</p>
  </div>
</footer>


            </div>
            </div>
</body>
</html>