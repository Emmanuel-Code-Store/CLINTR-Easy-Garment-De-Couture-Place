<!-- The Modal -->
<div id="myModal" class="modal">
  <span class="close"><i class="fa fa-close"></i></span>
  <img class="modal-content" id="imgsrc">
  <div id="caption"></div>
</div>

<div class="mobile_overlay-div" onclick="_mobile_close_menu()"></div>
	<div class="mobile_sidemenu-div">
	<?php 
		 $curpagename = substr($_SERVER["SCRIPT_NAME"],strrpos($_SERVER["SCRIPT_NAME"],"/")+1);	
	?>
    <ul>
        
        <a href="index" title="home">
            <li <?php if($curpagename == 'index.php'){ ?> class="active" <?php  } ?> >HOME</li>              
        </a>
        
        <a href="gallery" title="gallery">
            <li <?php if($curpagename == 'gallery.php'){ ?> class="active" <?php } ?> >GALLERY</li>
        </a> 
        
        <a href="quote" title="quote">
            <li <?php if($curpagename == 'quote.php'){ ?> class="active" <?php } ?> >GET A QUOTE</li>
        </a> 
        <a href="contact_us" title="contact">
            <li <?php if($curpagename == 'contact_us.php'){ ?> class="active" <?php } ?>>CONTACT US</li>
        </a> 
        
    </ul>

	</div>


<?php
$curpagename = substr($_SERVER["SCRIPT_NAME"],strrpos($_SERVER["SCRIPT_NAME"],"/")+1);	
?>
<!-----------------START OF header-div----------------------->	

<div class="header-div" id="headerdiv">
    <!-----------------START OF header-TOP-div----------------------->				
        <div class="header-top-div" id="headtop">
        <div class="top-div-in">
            <div class="header_text-div header_mobile_div" ><i class="fa fa-clock-o"></i> 8:00 - 6:00 Mon - Sat </div>
            <div class="header_text-div dspl_none_header_txt_div"><i class="fa fa-phone"></i> +123 456 7890 For Enquiries </div>
    
            <a href="<?php echo $facebook_link ?>" target="_blank" title="Facebook"><div class="icon-div"><i class="fa fa-facebook"></i></div></a>
            <a href="<?php echo $instagram_link ?>" target="_blank" title="Instagram"><div class="icon-div"><i class="fa fa-instagram"></i></div></a>
            <a href="<?php echo $linkedin_link ?>" target="_blank" title="LinkedIn"><div class="icon-div"><i class="fa fa-linkedin"></i></div></a>
            <a href="<?php echo $titter_link ?>" target="_blank" title="Twitter"><div class="icon-div"><i class="fa fa-twitter"></i></div></a>
        </div>
    </div>
    
    <!-----------------END OF header-TOP-div----------------------->	
                    
    
    <!-----------------START OF header-bottom-div----------------------->
        <div class="header-bottom-div">
        <div class="logo-div">
            <img src="image/logo.jpg" alt="logo"/>
        </div>
        <ul>
			<li title="View" onclick=" _mobile_open_menu()" class="active mobile_click"><i class="fa fa-ellipsis-h" ></i></li>

            <a href="contact_us" title="contact">
                <li <?php if($curpagename == 'contact_us.php'){ ?> class="active" <?php } ?> id="dsk_click">CONTACT US</li>
            </a> 
            <a href="quote" title="quote">
                <li <?php if($curpagename == 'quote.php'){ ?> class="active" <?php } ?> id="dsk_click">GET A QUOTE</li>
            </a> 
            
            <a href="gallery" title="gallery">
                <li <?php if($curpagename == 'gallery.php'){ ?> class="active" <?php } ?> id="dsk_click">GALLERY</li>
            </a> 
            
            <a href="index" title="home">
                <li <?php if($curpagename == 'index.php'){ ?> class="active" <?php } ?> id="dsk_click">HOME</li>              
            </a>

        </ul>
    
        </div>
    <!-----------------END OF header-bottom-div----------------------->
    </div>
    <!-----------------END OF header-div----------------------->	
    					

