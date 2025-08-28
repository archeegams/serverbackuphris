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


   	idbiometricbranchlist();

   	function idbiometricbranchlist() {
   		
   		var idsearchbiometricbranch = $('#idsearchbiometricbranch').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_timesheets_biometricbranchNumber.php',
			data: 	{ master_key: "idbiometricbranchlist", idsearchbiometricbranch: idsearchbiometricbranch },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idbiometricbranchlist').empty();
				$('#idbiometricbranchlist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	$('#idsearchbiometricbranch').on('input',function(){

		idbiometricbranchlist();

	});
   	

});