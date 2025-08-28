$(document).ready(function(){

	$(document).bind("contextmenu",function(e){
        return false;
   	});

   	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	console.log(ErrorTimer);
     	if(ErrorTimer == 2){
	    	$('#modalerrorhandler').modal('hide');
	    	$('#dataloading').modal('hide');
	    	$('#idConfirmationRemove').modal('hide');
	    }
   	}

   	$('#dataloading').modal('show');
   	listofemploymentGovtNumber();

   	function listofemploymentGovtNumber(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employee_governmentNumber.php',
	        data:{ 	master_key:"listofemploymentGovtNumber",},
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#listofemploymentGovtNumber').empty();
                $('#listofemploymentGovtNumber').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                ErrorTimer = 0;
	        }
	    });

	}

	$('#listofemploymentGovtNumber').on('click','a',function(){

	    var egovn_numT 		= $(this).attr('id');
	    var egovn_num 		= egovn_numT.split("*+*+*");
	    var egovn_Key 		= egovn_num[0];
	    var egovn_id		= egovn_num[1];
	    var egovn_mgovID 	= egovn_num[2];
	    var egovn_particular	= egovn_num[3];
	    var egovn_status	= egovn_num[4];

	    if(egovn_Key === "print"){

	    	$('#modalerrorhandlermessage').html('Data-Relation : Sorry, we are currently working on the print feature. We will get back to you soon.');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

	    	// var mes_particular = $('#idEmploymentStatusParticular').html();
	    	// $.ajax({
	        // 	type: 	'POST',
		    //     url: 	'../assets/hris.php/core_employee_governmentNumber.php',
		    //     data:{ 	master_key:"listofemploymentGovtNumberprint", egovn_id:egovn_id, mcc_status:mcc_status, mes_particular:mes_particular, 
		    //     		egovn_serial:egovn_serial },
		    //     success: function(data){
			// 		// alert(data);
			// 		// console.log(data);
			// 		if(mcc_status === "active"){
			// 			if(egovn_mgovID == 4){
			// 				window.open( "../reports/printlistofemploymentGovtNumber.php", "_blank");
			// 			}else if(egovn_mgovID == 5){
			// 				window.open( "../reports/printlistofemploymentGovtNumberSalary.php", "_blank");
			// 			}else if(egovn_mgovID == 3){
			// 				window.open( "../reports/printlistofemploymentGovtNumberMotorcycle.php", "_blank");
			// 			}else{
			// 				window.open( "../reports/printlistofemploymentGovtNumber.php", "_blank");
			// 			}
						
			// 		}else{
			// 			window.open( "../reports/printlistofemploymentGovtNumberInactive.php", "_blank");
			// 		}
						
			// 	}

			// });
		    	
	    }

	});



});