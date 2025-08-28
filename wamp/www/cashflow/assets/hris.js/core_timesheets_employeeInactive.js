$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });

	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	if(ErrorTimer == 2){
	    	$('#dataloading').modal('hide');
	    }
   	}

   	$('#loadingTitle').html("Please Wait!");
	$('#dataloading').modal('show');

   	search_employee();

   	function search_employee() {
   		
   		var searchKeyword = $('#search_employee').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_timesheets_employeeInactive.php',
			data: 	{ master_key: "search_auth", searchKeyword: searchKeyword },
			success: function(data){
				// alert(data);
				// console.log(data);
				var x = document.getElementById("nosearchfound");
				// $('#employee_list tbody').append(data);
				if(data >= 0){
					$('#employee_list tbody').empty();
					$('#employee_count').html(data);
					x.style.display = "block";
				}else{
					x.style.display = "none";
					$('#employee_list tbody').empty();
					$('#employee_list tbody').append(data);
				}
				ErrorTimer 	= 0;
				// setTimeout(() => { $('#dataloading').modal('hide'); }, 100);

			}

		});
   	}

   	$('#search_employee').on('input',function(){

		search_employee();

	});


   	$('#employee_list').on('click','button',function(){

   		var auth_n 		= $(this).attr('id').split('*+*+*');
   		var auth_key 	= auth_n[0];
   		var auth_id 	= auth_n[1];
   		var auth_count 	= auth_n[2];

   		if(auth_key	=== "profile"){

   			$('#dataloading').modal('show');
   			$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_timesheets_employeeInactive.php',
				data: 	{ master_key: "profile_auth", profile_key: auth_key, profile_id: auth_id, },
				success: function(data){
					alert(data);
					console.log(data);
					window.open("profile#" + auth_id, "_blank");
					$('#dataloading').modal('hide'); 
				}

			});

		}else if(auth_key	=== "timesheets"){

			alert(auth_key);

		}else if(auth_key	=== "biotransfer"){

			$('#idEmpID').html(auth_id);
			$('#idConfirmTitle').html('" ' + auth_count + ' Attlog Found "');
			$('#idConfirmation').modal('show');
			// alert(auth_key);

   		}
	   		

   	});


   	$('#idConfirmationAttlog').on('click',function(){

   		$('#idConfirmation').modal('hide'); 
		$('#dataloading').modal('show');
   		$('#loadingTitle').html("Please Wait!");
   		var idEmpID = $('#idEmpID').html();
   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_timesheets_employeeInactive.php',
			data: 	{ master_key: "idConfirmationAttlog", idEmpID: idEmpID },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#loadingTitle').html(data);
				search_employee();
			}

		});

   	});

});