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


   	showlistofconfiguration();
   	idConfigurationRequest();

   	function showlistofconfiguration() {
   		
   		var searchKeyword = $('#idSearchEmployee').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_employee_configuration.php',
			data: 	{ master_key: "searchConfiguration", searchKeyword: searchKeyword },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#showlistofconfiguration').empty();
				$('#showlistofconfiguration').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
			}

		});

   	}

   	$('#idSearchEmployee').on('input',function(){

		showlistofconfiguration();

	});

   	function idConfigurationRequest(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employee_configuration.php',
	        data:{ 	master_key:"idConfigurationRequest", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idConfigurationRequest').empty();
                $('#idConfigurationRequest').append(data);
				// setTimeout(() => { $('#dataloading').modal('hide'); }, 100);
	        }
	    });

	}

   	$('#showlistofconfiguration').on('click','a',function(){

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
   			$('#conf_hrisid').html(auth_id);
   			$('#conf_hrisidTemp').val(auth_id);

   			$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_employee_configuration.php',
				data: 	{ master_key: "showlistofconfiguration", auth_key: auth_key, auth_id: auth_id, },
				success: function(data){
					// alert(data);
					// console.log(data);
					var idEdit = data.split('*+*+*');
					$('#conf_category').val(idEdit[0]);
					$('#conf_status').val($.trim(idEdit[1]));
		        	$('#conf_area').val(idEdit[2]);
		        	$('#idAlteration').modal('show');
				}

			});

		}else if(auth_key === "company"){

   			$('#idCompanyEmpName').html(auth_Name);
   			$('#conf_hrisid').html(auth_id);
   			$('#conf_hrisidTemp').val(auth_id);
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
		        	showlistofconfiguration();

				}

			});

   		}
	   		
   	});

   	function listofCompany() {

   		var auth_id = $('#conf_hrisid').html();
   		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employee_configuration.php',
	        data:{ 	master_key:"listofCompany", auth_id:auth_id },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	            $('#listofCompany').empty();
				$('#listofCompany').append(data);
	        }
	    });

   	}

   	$('#idAlterationUpdate').on('click',function(){

   		var conf_status 	= $('#conf_status').val();
   		var conf_category 	= $('#conf_category').val();
   		var conf_area 		= $('#conf_area').val();

   		if(conf_status === null || conf_category === null || conf_area === null){

   			$('#idErrorMessage').html('Data-Relation : Empty Fields are not Allowed!')
   			$('#idErrorModal').modal('show');
   			ErrorTimer = 0;

   		}else{

   			$('#idConfirmation').modal('show');

   		}
	   		
   	});

   	$('#idConfirmationEvent').on('click',function(){

   		var conf_hrisid 	= $('#conf_hrisid').html();
   		var conf_status 	= $('#conf_status').val();
   		var conf_category 	= $('#conf_category').val();
   		var conf_area 		= $('#conf_area').val();
   		
   		$('#idConfirmation').modal('hide');
   		$('#dataloadingTitle').html('Please Wait!');
   		$('#dataloading').modal('show');
   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_employee_configuration.php',
			data: 	{ master_key: "idConfirmationEvent", conf_hrisid:conf_hrisid, 
					conf_status:conf_status, conf_category:conf_category, 
					conf_area:conf_area, },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idAlteration').modal('hide');
	        	$('#dataloadingTitle').html(data);
	        	ErrorTimer = 0;
	        	showlistofconfiguration();

			}

		});
	   		
   	});

   	$('#idConfigurationRequestSubmit').on('click',function(){

   		var conf_hrisid = $('#conf_hrisid').html();
   		var comp_id 	= $('#idConfigurationRequest').children(":selected").attr("id");

   		if(comp_id == 0){

   			$('#idErrorMessage').html("Data-Relation : Sorry Error, Please select company!");
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

   		}else{

   			$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_employee_configuration.php',
				data: 	{ master_key: "idConfigurationRequestSubmit", conf_hrisid:conf_hrisid, 
						comp_id:comp_id },
				success: function(data){
					// alert(data);
					// console.log(data);
					if(data == 1){
						$('#dataloadingTitle').html("Successfully Transmitted!");
						$('#dataloading').modal('show');
						ErrorTimer = 0;
						listofCompany();
					}else if(data == 2){
						$('#idErrorMessage').html("Data-Relation : Duplicate Company not Allowed!");
						$('#idErrorModal').modal('show');
						ErrorTimer = 0;
					}

				}

			});
   		}

   	});


   	$('#listofCompany').on('click','button',function(){

   		var auth_n 		= $(this).attr('id').split('*+*+*');
   		var auth_key 	= auth_n[0];
   		var auth_id 	= auth_n[1];
   		var auth_comp 	= auth_n[2];

   		$('#idRemoveConfirmationID').html(auth_id);
   		$('#idRemoveConfirmEventTitle').html(auth_comp);
   		$('#idRemoveConfirmation').modal('show');
   		
   	});

   	$('#idRemoveConfirmationEvent').on('click',function(){

   		var idRemoveConfirmationID = $('#idRemoveConfirmationID').html();
   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_employee_configuration.php',
			data: 	{ master_key: "idRemoveConfirmationEvent", 
					idRemoveConfirmationID:idRemoveConfirmationID },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idRemoveConfirmation').modal('hide');
				listofCompany();

			}

		});
   		
   	});


});