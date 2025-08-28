$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });


	idEmployeeStaff();

	function idEmployeeStaff() {

		var idEmployeeStaffSearch = $('#idEmployeeStaffSearch').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_employee_staff.php',
			data: 	{ master_key: "idEmployeeStaff", idEmployeeStaffSearch:idEmployeeStaffSearch },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idEmployeeStaff').empty();
				$('#idEmployeeStaff').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}


   	$('#idEmployeeStaffSearch').on('input',function(){

		idEmployeeStaff();

	});
























   	// search_employee();

   	function search_employee() {
   		
   		var searchKeyword = $('#search_employee').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_employee_staff.php',
			data: 	{ master_key: "search_auth", searchKeyword: searchKeyword },
			success: function(data){
				// alert(data);
				console.log(data);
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
   		var auth_Appid 	= auth_n[2];

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_employee_staff.php',
			data: 	{ master_key: "profile_auth", profile_key: auth_key, profile_id: auth_id, auth_Appid:auth_Appid },
			success: function(data){
				// alert(data);
				// console.log(data);
				window.open("profile_directory.php#" + auth_id, "_blank");
			}

		});

   	});

});