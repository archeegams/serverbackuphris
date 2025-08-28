$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });

   	showlistofmasterfileemployee();

   	function showlistofmasterfileemployee() {
   		
   		var searchemployee = $('#searchemployee').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_employee_directory.php',
			data: 	{ master_key: "showlistofmasterfileemployee", searchemployee: searchemployee },
			success: function(data){
				// alert(data);
				// console.log(data);
				var x = document.getElementById("nosearchfound");
				// $('#showlistofmasterfileemployee tbody').append(data);
				if(data >= 0){
					$('#showlistofmasterfileemployee tbody').empty();
					$('#employee_count').html(data);
					x.style.display = "block";
				}else{
					x.style.display = "none";
					$('#showlistofmasterfileemployee tbody').empty();
					$('#showlistofmasterfileemployee tbody').append(data);
				}
				
			}

		});

   	}

   	$('#searchemployee').on('input',function(){

		showlistofmasterfileemployee();

	});


   	$('#showlistofmasterfileemployee').on('click','button',function(){

   		var auth_n 		= $(this).attr('id').split('*+*+*');
   		var auth_key 	= auth_n[0];
   		var auth_id 	= auth_n[1];
   		var auth_Appid 	= auth_n[2];

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_employee_directory.php',
			data: 	{ master_key: "profile_auth", profile_key: auth_key, profile_id: auth_id, auth_Appid:auth_Appid },
			success: function(data){
				// alert(data);
				// console.log(data);
				window.open("profile_directory.php#" + auth_id, "_blank");
			}

		});

   	});

});