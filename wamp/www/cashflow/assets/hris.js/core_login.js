$(document).ready(function(){

	$(document).bind("contextmenu",function(e){
        return false;
   	});

   	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	console.log(ErrorTimer);
     	if(ErrorTimer == 3){
	    	$('#authErrorModal').modal('hide');
	    }
   	}

   	function login_auth(){

   		// $('#staticBackdrop').modal('show');
   		var auth_username = $('#auth_username').val();
		var auth_password = $('#auth_password').val();
		
		if(auth_username === '' || auth_password === ''){
				
			$('#idErrorMessage').html("Authentication was not successfully received by our Server."+
								"<br>Please Insert Username and Password");
			$('#authErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$.ajax({
				type: 	'POST',
				url: 	'assets/hris.php/core_login.php',
				data: 	{ master_key: "login_auth", auth_username: auth_username, 
						auth_password: auth_password, },
				success: function(data){
					// alert(data);
					// console.log(data);
					if(data == 0){

						$('#idErrorMessage').html("Authentication was not successfully received by our Server."+
										"<br> Please contact your Administrator.");
						$('#authErrorModal').modal('show');
						ErrorTimer = 0;

					}else if(data == 1){

						$('#idErrorMessage').html("Authentication was not successfully received by our Server."+
										"<br>The Username and Password of the recipient wasn't correct.");
						$('#authErrorModal').modal('show');
						ErrorTimer = 0;
						
					}else{

						var auth_n = data.split("*+*+*");

						if(auth_n[0] == 1){

							if(auth_n[1] === 'superadministrator'){

								location.href = "superadministrator/index.php";

							}else if(auth_n[1] === 'financesupervisor'){

								location.href = "financesupervisor/index.php";

			            	}else if(auth_n[1] === 'branchcashier'){

								location.href = "branchcashier/index.php";

							}else if(auth_n[1] === 'finance'){

								location.href = "finance/index.php";

							}else if(auth_n[1] === 'boardofdirector'){

								location.href = "boardofdirector/index.php";

							}else if(auth_n[1] === 'auditor'){

								location.href = "auditor/index.php";
								
			            	}else{

			            		$('#auth_configure').modal('show');

			            	}


						}else{

							$('#idErrorMessage').html("Authentication was not successfully received by our Server."+
											"<br>Duplicate User, You are not Allowed to Continue..");
							$('#authErrorModal').modal('show');
							ErrorTimer = 0;

						}

					}
				}

			});

		}

	}

	$('#login_auth').on('click',function(){
		
		login_auth();

	});


});