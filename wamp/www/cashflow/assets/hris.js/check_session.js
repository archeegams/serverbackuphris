$(document).ready(function(){

	var onesecond 	= setInterval(check_session, 1000);

	function check_session(){
	    $.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/check_session.php',
	        data:{ 	master_key:"check_session" },
	        success: function(data) {
	        	if(data === 'expired'){
	        		location.href = "index.php";
	        	}else{
	        		// alert(data);
	        	}
	        	
	        }
	    });
	}
	
});