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

   	$('#dataloadingTitle').html("Please Wait!");
	$('#dataloading').modal('show');
   	idEmployeelist();

   	function idEmployeelist() {
   		
   		var idSearchEmployee = $('#idSearchEmployee').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_employment_alterationRequest.php',
			data: 	{ master_key: "idEmployeelist", idSearchEmployee: idSearchEmployee },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idEmployeelist').empty();
				$('#idEmployeelist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	$('#idSearchEmployee').on('input',function(){

		idEmployeelist();

	});

	
   	$('#idEmployeelist').on('click','button',function(){

   		var auth_n 		= $(this).attr('id').split('*+*+*');
   		var auth_key 	= auth_n[0];
   		var auth_id 	= auth_n[1];
   		var auth_Name 	= auth_n[2];
   		var auth_status = auth_n[3];
   		var auth_categ 	= auth_n[4];
   		var auth_area 	= auth_n[5];
   		var auth_alter 	= auth_n[6];
   		var auth_Image 	= auth_n[7];

   		if(auth_key === "notallowed"){

   			$('#EmployeeRequestAlterID').html(auth_id);
			$('#EmployeeRequestAlterName').html(auth_Name);
			$('#EmployeeRequestAlterCat').html('allowed');
			$('#userImage').html('<img src="'+auth_Image+'" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">');
			$('#EmployeeRequestAlterConfirmText').html('" Activate Alteration : Please Confirm! "');
			$('#EmployeeRequestAlter').modal('show');

   		}else if(auth_key === "allowed"){

   			$('#EmployeeRequestAlterID').html(auth_id);
			$('#EmployeeRequestAlterName').html(auth_Name);
			$('#EmployeeRequestAlterCat').html('notallowed');
			$('#userImage').html('<img src="'+auth_Image+'" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">');
			$('#EmployeeRequestAlterConfirmText').html('" Deactivate Alteration : Please Confirm! "');
			$('#EmployeeRequestAlter').modal('show');

		}else if(auth_key === "printable"){
			
			$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_employment_alterationRequest.php',
				data: 	{ master_key: "printable", auth_id:auth_id },
				success: function(data){
					window.open("../reports/repEmployeeInformation.php");
				}

			});
			

   		}
	   		
   	});


   	$('#EmployeeRequestAlterButton').on('click',function(){

   		var EmployeeRequestAlterID 	= $('#EmployeeRequestAlterID').html();
   		var EmployeeRequestAlterCat = $('#EmployeeRequestAlterCat').html();

   		if(EmployeeRequestAlterID == 0){

   		}else{

   			$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_employment_alterationRequest.php',
				data: 	{ master_key: "EmployeeRequestAlterButton", EmployeeRequestAlterID:EmployeeRequestAlterID, 
						EmployeeRequestAlterCat:EmployeeRequestAlterCat },
				success: function(data){
					// alert(data);
					// console.log(data);
					$('#EmployeeRequestAlter').modal('hide');
					$('#dataloading').modal('show');
		        	$('#dataloadingTitle').html(data);
		        	ErrorTimer = 0;
		        	idEmployeelist();

				}

			});

   		}
	   		
   	});





});