$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });

	$('#dataloading').modal('show');

   	search_employee();

   	function search_employee() {
   		
   		var searchKeyword = $('#search_employee').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_employee_inactive_directory.php',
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
				
				setTimeout(() => { $('#dataloading').modal('hide'); }, 100);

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

   		if(auth_key	=== "profile"){

   			$('#dataloading').modal('show');
   			$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_employee_inactive_directory.php',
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

			alert(auth_key);

   		}
	   		

   	});

});