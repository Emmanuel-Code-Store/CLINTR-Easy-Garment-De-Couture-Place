
function _mobile_open_menu(){
    $('.mobile_overlay-div').animate({'margin-left':'0%'},200);
    $('.mobile_sidemenu-div').animate({'margin-left':'0px'},400);
}

function _mobile_close_menu(){
    $('.mobile_overlay-div').animate({'margin-left':'-100%'},200);
    $('.mobile_sidemenu-div').animate({'margin-left':'-250px'},400);
}

function _back_to_top(){
    event.preventDefault();
    $("html, body").animate({ scrollTop: 0 }, "slow");
	_close_menu();
    return false;
}

$(document).ready(function() {
	function trim(s) {
            return s.replace( /^\s*/, "" ).replace( /\s*$/, "" );
        }
$("#contact_div").keydown(function(e){
	if(e.keyCode==13){
$('.success-div').hide();
            var fullname = $('#fullname').val();
            var email = $('#email').val();
            var website = $('#website').val();
            var textarea = $('#textarea').val();

            if ((fullname=='')||(email=='')||(website=='')||(textarea=='')){
                $('#warning-div').fadeIn(500).delay(5000).fadeOut(100);
            } 
            else{
                mem_sub(fullname,email,website,textarea);
                document.getElementById('sub_btn').disabled=true;
            }
	}
});
                $('#fullname').val('');
                $('#email').val('');
                $('#website').val('');
                $('#textarea').val('');
         
});

function mem_sub_onclick(){
        
	$('.success-div').hide();

            var fullname = $('#fullname').val();
            var email = $('#email').val();
            var website = $('#website').val();
            var textarea = $('#textarea').val();

            if ((fullname=='')||(email=='')||(website=='')||(textarea=='')){
                $('#warning-div').fadeIn(500).delay(5000).fadeOut(100);
            } 
            else{
				mem_sub(fullname,email,website,textarea);
                document.getElementById('sub_btn').disabled=true;
            }
} 

    function mem_sub(fullname,email,website,textarea){
        var action='login_check';
        var dataString ='action='+ action+'&fullname='+ fullname+'&email='+ email+'&website='+ website+'&textarea='+ textarea;
        alert(dataString);
       $('#sub_btn').html('<img src="img/loader.gif" style="width:20px; height:20px; float:left; margin:5px 10px"/> <p style="font-size:15px; float:left;">Sending</p>');
       $.ajax({
        type: "POST",
        url: "config/code.php",
        data: dataString,
        dataType: 'json',
        cache: false,
        success: function(data){ 	
           var scheck = data.check;
           if(scheck==1){
            $('#fullname').val('');
            $('#email').val('');
            $('#website').val('');
           $('#textarea').val('');

                $('#not-success-div').fadeIn(500).delay(5000).fadeOut(100);
		        document.getElementById('sub_btn').disabled=false;

                $('#sub_btn').html('Send <i class="fa fa-send"></i>');
        } else{  
            $('#fullname').val('');
            $('#email').val('');
            $('#website').val('');
           $('#textarea').val('');

            $('#success-div').fadeIn(500).delay(5000).fadeOut(100);
            document.getElementById('sub_btn').disabled=false;

            $('#sub_btn').html('Send <i class="fa fa-send"></i>');
        } 
    }
  });
}
   
   
function changeBg(){
    var headerdiv = document.getElementById('headerdiv');
    var scrollValue = window.scrollY;
    //console.log(scrollValue);
    if(scrollValue < 150){
        headerdiv.classList.remove('bgColor'); 
		headtop.style.display="block";
    }else{
        headerdiv.classList.add('bgColor');
		headtop.style.display="none";

    }
}

window.addEventListener('scroll', changeBg);