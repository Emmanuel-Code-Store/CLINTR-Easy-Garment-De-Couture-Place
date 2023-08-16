<script>

function plus_btn(value_src,alt){

var modal = document.getElementById("myModal");

// Get the image and insert it inside the modal - use its "alt" text as a caption

var modalImg = document.getElementById("imgsrc");
var captionText = document.getElementById("caption");

  modal.style.display = "block";
  console.log(value_src);
  modalImg.src = value_src;
  captionText.innerHTML = alt;

// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close")[0];

// When the user clicks on <span> (x), close the modal
span.onclick = function() { 
  $('#myModal').fadeOut(1000);
}

};



</script>

<!-----------------START OF FOOTER----------------------->	
<footer data-aos="fade-up" data-aos-duration="1000">
    <div class="footer_img_div">
        <img src="image/logo.jpg" alt="Easy Garment and De'Couture Place logo"/>
    </div>
    <div class="footer_text">
        <ul>
            <li><a href="index">Home</a></li>
            <li><a href="gallery">Gallery</a></li>
            <li><a href="quote">Get Quote</a></li>
            <li><a href="contact_us">Contat Us</a></li>
        </ul>
        <p>Ota, Ogun State, Nigeria<br>+012 345 67890 info@example.com </p>
<div class="media_icons">
		<a href="<?php echo $instagram_link ?>" target="_blank" title="Instagram"><span><i class="fa fa-instagram"></i></span></a>
        <a href="<?php echo $linkedin_link ?>" target="_blank" title="LinkedIn"><span><i class="fa fa-linkedin"></i></span></a>
        <a href="<?php echo $facebook_link ?>" target="_blank" title="Facebook"><span><i class="fa fa-facebook"></i></span></a>
        <a href="<?php echo $titter_link ?>" target="_blank" title="Twitter"><span><i class="fa fa-twitter"></i></span></a>
</div>
    <p class="copyright"><i class="fa fa-copyright"></i> Copyright 2022 Easy Garment and De'Couture Place <br>All Right Reserved.</p>

</div>


</footer>
<!-----------------END OF FOOTER----------------------->
<script type="text/javascript" src="js/aos.js"></script>
<script>
		    
      AOS.init({
        easing: 'ease-in-out-sine'
      });
	  
</script>

<script>
	
			var i=0;
            var txt1 = 'Your Beauty, Our Priority';
            var speed = 90;

             function typeWriter(){

					if(i <= txt1.length){
                    document.getElementById("demo1").innerHTML += txt1.charAt(i); 
                    i++;
					}
					setTimeout(typeWriter, speed);	
            }

			async function run(callback){
				 window.onload = await typeWriter();
				 
				callback();
			
		}
			run(nonstop_type);
		function nonstop_type(){
			
			const textEl = document.querySelector('.text')

			const words = ["Easy Garment and De'Couture Place", 'You are welcome to our fashion design world'].map(word => word + '.')

			let wordIndex = 0
			let charIndex = 0

			let addingChars = true
			let shouldWait = false

			let currentWord = words[wordIndex]

			const updateCurrWord = () => {
				wordIndex++

				if (wordIndex === words.length) wordIndex = 0

				currentWord = words[wordIndex]
			}

			const addChar = () => {
				let currChar = currentWord[charIndex]

				const char = document.createElement('span')

				char.innerText = currChar
				char.classList.add('char')

				textEl.appendChild(char)

				charIndex++

				if (charIndex === currentWord.length) {
					charIndex--
					addingChars = false
					shouldWait = true
				}
			}

			const removeChar = () => {
				const char = textEl.lastElementChild

				textEl.removeChild(char)

				charIndex--

				if (charIndex < 0) {
					charIndex++
					addingChars = true
					updateCurrWord()
				}
			}

			const runTypewriter = () => {
				const operation = addingChars ? addChar : removeChar

				operation()

				let timeout = addingChars ? 100 : 90

				if (shouldWait) {
					timeout = 1000
					shouldWait = false
				}

				setTimeout(runTypewriter, timeout)
			}


			setTimeout(runTypewriter, 1500)

		}
			 
            </script>
