$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });

	repEmployeeInformation();

   	function repEmployeeInformation() {
   		
   		var idSearchEmployee = $('#idSearchEmployee').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_repEmployeeInformation.php',
			data: 	{ master_key: "repEmployeeInformation", idSearchEmployee: idSearchEmployee },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#repEmployeeInformation').empty();
				$('#repEmployeeInformation').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
			}

		});

   	}



});