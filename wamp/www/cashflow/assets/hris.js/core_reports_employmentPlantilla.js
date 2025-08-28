$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });

	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	console.log(ErrorTimer);
     	if(ErrorTimer == 2){
	    	$('#dataloading').modal('hide');

	    }
   	}
   	
	$('#dataloading').modal('show');
	
   	companyPlantillalist();

   	function companyPlantillalist() {

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_reports_employmentPlantilla.php',
			data: 	{ master_key: "companyPlantillalist" },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#companyPlantillalist').empty();
				$('#companyPlantillalist').append(data);
				ErrorTimer = 0;
			}

		});

   	}

   	$('#companyPlantillalist').on('click','a',function(){

   		var plantilla 	= $(this).attr('id').split('*+*+*');
   		var plantCompID = plantilla[0];
   		var plantTypeID = plantilla[1];

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_reports_employmentPlantilla.php',
			data: 	{ master_key: "companyPlantillaPrint", plantCompID:plantCompID, plantTypeID:plantTypeID, },
			success: function(data){
				// alert(data);
				// console.log(data);
				window.open("../reports/printemploymentPlantilla.php", "_blank");
			}

		});

   	});

});