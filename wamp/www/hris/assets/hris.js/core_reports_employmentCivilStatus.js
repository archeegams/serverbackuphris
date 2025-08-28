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
	
   	companyCivilStatus();

   	function companyCivilStatus() {

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_reports_employmentCivilStatus.php',
			data: 	{ master_key: "companyCivilStatus" },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#companyCivilStatus').empty();
				$('#companyCivilStatus').append(data);
				ErrorTimer = 0;
			}

		});

   	}

   	$('#companyCivilStatus').on('click','a',function(){

   		var civilStatus 	= $(this).attr('id').split('*+*+*');
   		var cStatusCompID 	= civilStatus[0];
   		var cStatusTypeID 	= civilStatus[1];

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_reports_employmentCivilStatus.php',
			data: 	{ master_key: "companyCivilStatusPrint", cStatusCompID:cStatusCompID, cStatusTypeID:cStatusTypeID, },
			success: function(data){
				// alert(data);
				// console.log(data);
				window.open("../reports/printemploymentCivilStatus.php", "_blank");
			}

		});

   	});

});