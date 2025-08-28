$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });

	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	console.log(ErrorTimer);
     	if(ErrorTimer == 2){
	    	$('#idErrorModal').modal('hide');
	    	$('#dataloading').modal('hide');

	    }
   	}


   	idConfigurationList();
   	// idConfigurationRequest();

   	function idConfigurationList() {
   		
   		var searchKeyword = $('#idSearchEmployee').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_employee_configuration.php',
			data: 	{ master_key: "searchConfiguration", searchKeyword: searchKeyword },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idConfigurationList').empty();
				$('#idConfigurationList').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
			}

		});

   	}

   	$('#idSearchEmployee').on('input',function(){

		idConfigurationList();

	});

   	

   	$('#idConfigurationList').on('click','button',function(){

   		var auth_n 		= $(this).attr('id').split('*+*+*');
   		var auth_key 	= auth_n[0];
   		var auth_id 	= auth_n[1];
   		var auth_Name 	= auth_n[2];
   		var auth_status = auth_n[3];
   		var auth_categ 	= auth_n[4];
   		var auth_area 	= auth_n[5];
   		var auth_user 	= auth_n[6];

   		if(auth_key === "edit"){

   			$('#idAlterationName').html('Name : '+auth_Name);
   			$('#mcon_EmpID').html(auth_id);
   			$('#mcon_EmpIDTemp').val(auth_id);

   			$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_employee_configuration.php',
				data: 	{ master_key: "idConfigurationList", auth_key: auth_key, auth_id: auth_id, },
				success: function(data){
					// alert(data);
					// console.log(data);
					var idEdit = data.split('*+*+*');
					$('#mcon_category').val(idEdit[0]);
					$('#mcon_status').val($.trim(idEdit[1]));
		        	$('#idAlteration').modal('show');
				}

			});

		}else if(auth_key === "company"){

   			$('#idCompanyEmpName').html(auth_Name);
   			$('#mcon_EmpID').html(auth_id);
   			$('#mcon_EmpIDTemp').val(auth_id);
   			listofCompany();
   			$('#idCompany').modal('show');

   		}else if(auth_key === "resetpassword"){

   			$('#idResetPasswordID').html(auth_id);
   			$('#idResetPasswordName').html(auth_Name);
   			$('#idResetUsername').html(auth_user);
   			$('#idResetPassword').modal('show');

   		}
	   		
   	});


   	$('#idResetPasswordButton').on('click',function(){

   		var idResetPasswordID 	= $('#idResetPasswordID').html();
   		var idResetUsername 	= $('#idResetUsername').html();

   		if(idResetPasswordID == 0){

   		}else{

   			$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_employee_configuration.php',
				data: 	{ master_key: "idResetPasswordButton", idResetPasswordID:idResetPasswordID, idResetUsername:idResetUsername },
				success: function(data){
					// alert(data);
					// console.log(data);
					$('#idResetPassword').modal('hide');
					$('#dataloading').modal('show');
		        	$('#dataloadingTitle').html(data);
		        	ErrorTimer = 0;
		        	idConfigurationList();

				}

			});

   		}
	   		
   	});

   	
   	$('#idAlterationUpdate').on('click',function(){

   		var mcon_status 	= $('#mcon_status').val();
   		var mcon_category 	= $('#mcon_category').val();

   		if(mcon_status === null || mcon_category === null){

   			$('#idErrorMessage').html('Data-Relation : Empty Fields are not Allowed!')
   			$('#idErrorModal').modal('show');
   			ErrorTimer = 0;

   		}else{

   			$('#idConfirmation').modal('show');

   		}
	   		
   	});

   	$('#idConfirmationEvent').on('click',function(){

   		var mcon_EmpID 		= $('#mcon_EmpID').html();
   		var mcon_status 	= $('#mcon_status').val();
   		var mcon_category 	= $('#mcon_category').val();
   		
   		$('#idConfirmation').modal('hide');
   		$('#dataloadingTitle').html('Please Wait!');
   		$('#dataloading').modal('show');
   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_employee_configuration.php',
			data: 	{ master_key: "idConfirmationEvent", mcon_EmpID:mcon_EmpID, 
					mcon_status:mcon_status, mcon_category:mcon_category, },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idAlteration').modal('hide');
	        	$('#dataloadingTitle').html(data);
	        	ErrorTimer = 0;
	        	idConfigurationList();

			}

		});
	   		
   	});

   	

   	// function listofCompany() {

   	// 	var auth_id = $('#mcon_EmpID').html();
   	// 	$.ajax({
	//         type: 	'POST',
	//         url: 	'../assets/hris.php/core_employee_configuration.php',
	//         data:{ 	master_key:"listofCompany", auth_id:auth_id },
	//         success: function(data) {
	//         	// alert(data);
	//         	// console.log(data);
	//             $('#listofCompany').empty();
	// 			$('#listofCompany').append(data);
	//         }
	//     });

   	// }


   	// $('#listofCompany').on('click','button',function(){

   	// 	var auth_n 		= $(this).attr('id').split('*+*+*');
   	// 	var auth_key 	= auth_n[0];
   	// 	var auth_id 	= auth_n[1];
   	// 	var auth_comp 	= auth_n[2];

   	// 	$('#idRemoveConfirmationID').html(auth_id);
   	// 	$('#idRemoveConfirmEventTitle').html(auth_comp);
   	// 	$('#idRemoveConfirmation').modal('show');
   		
   	// });


   	// function idConfigurationRequest(){

	// 	$.ajax({
	//         type: 	'POST',
	//         url: 	'../assets/hris.php/core_employee_configuration.php',
	//         data:{ 	master_key:"idConfigurationRequest", },
	//         success: function(data) {
	//         	// alert(data);
	//         	// console.log(data);
	//         	$('#idConfigurationRequest').empty();
    //             $('#idConfigurationRequest').append(data);
	// 			// setTimeout(() => { $('#dataloading').modal('hide'); }, 100);
	//         }
	//     });

	// }

	// $('#idConfigurationRequestSubmit').on('click',function(){

   	// 	var mcon_EmpID = $('#mcon_EmpID').html();
   	// 	var comp_id 	= $('#idConfigurationRequest').children(":selected").attr("id");

   	// 	if(comp_id == 0){

   	// 		$('#idErrorMessage').html("Data-Relation : Sorry Error, Please select company!");
	// 		$('#idErrorModal').modal('show');
	// 		ErrorTimer = 0;

   	// 	}else{

   	// 		$.ajax({
	// 			type: 	'POST',
	// 			url: 	'../assets/hris.php/core_employee_configuration.php',
	// 			data: 	{ master_key: "idConfigurationRequestSubmit", mcon_EmpID:mcon_EmpID, 
	// 					comp_id:comp_id },
	// 			success: function(data){
	// 				// alert(data);
	// 				// console.log(data);
	// 				if(data == 1){
	// 					$('#dataloadingTitle').html("Successfully Transmitted!");
	// 					$('#dataloading').modal('show');
	// 					ErrorTimer = 0;
	// 					listofCompany();
	// 				}else if(data == 2){
	// 					$('#idErrorMessage').html("Data-Relation : Duplicate Company not Allowed!");
	// 					$('#idErrorModal').modal('show');
	// 					ErrorTimer = 0;
	// 				}

	// 			}

	// 		});
   	// 	}

   	// });

   	// $('#idRemoveConfirmationEvent').on('click',function(){

   	// 	var idRemoveConfirmationID = $('#idRemoveConfirmationID').html();
   	// 	$.ajax({
	// 		type: 	'POST',
	// 		url: 	'../assets/hris.php/core_employee_configuration.php',
	// 		data: 	{ master_key: "idRemoveConfirmationEvent", 
	// 				idRemoveConfirmationID:idRemoveConfirmationID },
	// 		success: function(data){
	// 			// alert(data);
	// 			// console.log(data);
	// 			$('#idRemoveConfirmation').modal('hide');
	// 			listofCompany();

	// 		}

	// 	});
   		
   	// });


});