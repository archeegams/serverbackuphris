$(document).ready(function(){

	$(document).bind("contextmenu",function(e){
        return false;
   	});

   	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	console.log(ErrorTimer);
     	if(ErrorTimer == 3){
	    	$('#modalerrorhandler').modal('hide');
	    }
   	}

   	function login_auth(){

   		// $('#staticBackdrop').modal('show');
   		var auth_username = $('#auth_username').val();
		var auth_password = $('#auth_password').val();
		
		if(auth_username === '' || auth_password === ''){
				
			$('#modalerrorhandlermessage').html("Authentication was not successfully received by our Server."+
								"<br>Please Insert Username and Password");
			$('#modalerrorhandler').modal('show');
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

						$('#modalerrorhandlermessage').html("Authentication was not successfully received by our Server."+
										"<br> Please contact your Administrator.");
						$('#modalerrorhandler').modal('show');
						ErrorTimer = 0;

					}else if(data == 1){

						$('#modalerrorhandlermessage').html("Authentication was not successfully received by our Server."+
										"<br>The Username and Password of the recipient wasn't correct.");
						$('#modalerrorhandler').modal('show');
						ErrorTimer = 0;
						
					}else{

						var auth_n = data.split("*+*+*");

						if(auth_n[0] == 1){

							if(auth_n[1] === 'superadministrator'){

								location.href = "superadministrator/index.php";

			            	}else if(auth_n[1] === 'internalaudit'){

								location.href = "internalaudit/index.php";

							}else if(auth_n[1] === 'internalaudithead'){

								location.href = "internalaudithead/index.php";

							}else if(auth_n[1] === 'internalaccounting'){

								location.href = "internalaccounting/index.php";

							}else if(auth_n[1] === 'internalaccountinghead'){

								location.href = "internalaccountinghead/index.php";

			            	}else if(auth_n[1] === 'employee'){

			            		location.href = "employee/index.php";

			            	}else if(auth_n[1] === 'hrmanager'){

								location.href = "hrmanager/index.php";

							}else if(auth_n[1] === 'hrmanagerpmo'){

								location.href = "hrmanagerpmo/index.php";

							}else if(auth_n[1] === 'hrdemployment'){

								location.href = "hrdemployment/index.php";

							}else if(auth_n[1] === 'hrdiscipline'){

								location.href = "hrdiscipline/index.php";

							}else if(auth_n[1] === 'departmenthead'){

								location.href = "departmentHead/index.php";

							}else if(auth_n[1] === 'branchhead'){

								location.href = "branchHead/index.php";

							}else if(auth_n[1] === 'corporatemanager'){

								location.href = "corporateManager/index.php";

							}else if(auth_n[1] === 'hrpayroll'){

								location.href = "hrpayroll/index.php";

							}else if(auth_n[1] === 'hrhealthbenefits'){

								location.href = "hrhealthbenefits/index.php";

							}else if(auth_n[1] === 'hrtimekeeping'){

								location.href = "hrtimekeeping/index.php";

							}else if(auth_n[1] === 'boardofdirector'){

								location.href = "boardofdirector/index.php";

							}else if(auth_n[1] === 'hrtrainingdevs'){

								location.href = "hrtrainingdevs/index.php";

							}else if(auth_n[1] === 'hrdliaison'){

								location.href = "hrdliaison/index.php";

							}else if(auth_n[1] === 'hraffiliate'){

								location.href = "hraffiliate/index.php";

							}else if(auth_n[1] === 'hrrecruitment'){

								location.href = "hrrecruitment/index.php";

							}else if(auth_n[1] === 'rohdivisionmanager'){

								location.href = "rohdivisionmanager/index.php";

							}else if(auth_n[1] === 'budgetandassethead'){

								location.href = "budgetandassethead/index.php";
								
			            	}else{

			            		$('#auth_configure').modal('show');

			            	}


						}else{

							$('#modalerrorhandlermessage').html("Authentication was not successfully received by our Server."+
											"<br>Duplicate User, You are not Allowed to Continue..");
							$('#modalerrorhandler').modal('show');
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