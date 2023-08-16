<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <?php include 'control_page.php'; ?>
    <?php include 'reference_page.php'; ?>
    <?php include 'class.php'; ?>
		
		<?php $callclass -> _meta_tags(); ?>
	
<!----------------------------------------------------------------->
<title><?php echo $contact_us_page ?></title>
 <!------------------------------------------------------------------>
 <script src="https://polyfill.io/v3/polyfill.min.js?features=default"></script>
<script type="module" src="js/map.js"></script>
 <!------------------------------------------------------------------>

</head>
<body>

<?php include 'header.php' ?>
    
<?php include 'response.php'; ?>
    <?php $allnewClass -> _response_div(); ?>
    

    <!-----------------START OF fixed-div (yooga for health)----------------------->	
    <div class="fixed-div gallery_div">
        <div class="yoga-for-health-header">
            <hr>
            <p> Contact Us</p>
            <hr>
            <div class="header-text">
                <h2>Easy Garment and De'Couture Place</h2>
            </div>
        </div>

        <div class="fixed-div-container">
                <div class="yoga-for-health-body_contact_div" id="contact_div">
                    <label>Fullname</label><br>
                    <input class="msgtxt" type="text" placeholder="Fullname" name="fullname" id="fullname" tilte="Fullname"/><br clear="all">
                    <label>Email</label><br>
                    <input class="msgtxt" type="text" placeholder="Email" name="email" id="email" tilte="Email"/><br clear="all">
                    
                    <label>Website</label><br>
                    <input class="msgtxt" type="text" placeholder="Website" name="website" id="website" tilte="Website"/><br clear="all">
                    <label>Message</label><br>
                    <textarea class="msgtxtarea" type="text" placeholder="Message" name="textarea" id="textarea" tilte="Message"></textarea><br clear="all">
                    <button class="fxd_btn" style="float:left;" onclick="mem_sub_onclick();" id="sub_btn">Send <i class="fa fa-send"></i></button>
             </div>
             <div class="yoga-for-health-body_contact_div">
                    <h3>Locate Us Now</h3>
                    <div id="map"></div>
                        <!--The div element for the map -->
                    
                        <!-- 
                        The `defer` attribute causes the callback to execute after the full HTML
                        document has been parsed. For non-blocking uses, avoiding race conditions,
                        and consistent behavior across browsers, consider loading using Promises
                        with https://www.npmjs.com/package/@googlemaps/js-api-loader.
                        -->
                        <script 
                        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDqHZck_21hGeTqMl_-LjeQ3-tVu1J557c&callback=initMap&v=weekly"
                        defer>
                        </script>
                </div>
            </div>
 </div>
<!-----------------END OF fixed-div (yooga for health)----------------------->	


<?php include 'footer.php' ?>
	
<script src="js/superplaceholder.js"></script> 

<script>
superplaceholder({
        el: fullname,
            sentences: [ 'Enter your fullname here', "e.g Easy Garment and De'Couture Place" ],
            options: {
            letterDelay: 80,
            loop: true,
            startOnFocus: false
        }
    });

</script>
	

<script>
superplaceholder({
        el: email,
            sentences: [ 'Enter your Email Address', 'e.g lifesrping@gmail.com', 'info@lifespring.com.ng', 'lifenow@gmail.com', 'william@gmail.com' ],
            options: {
            letterDelay: 80,
            loop: true,
            startOnFocus: false
        }
    });

</script>
	
<script>
superplaceholder({
        el: website,
            sentences: [ 'Enter the webiste here', 'e.g EasyGarmentandDeCouturePlace@gmail.com' ],
            options: {
            letterDelay: 80,
            loop: true,
            startOnFocus: false
        }
    });

</script>
	
<script>
superplaceholder({
        el: textarea,
            sentences: [ 'Type your message here', "e.g I love Easy Garment and De'Couture Place" ],
            options: {
            letterDelay: 80,
            loop: true,
            startOnFocus: false
        }
    });

</script>

        </body>
</html>
