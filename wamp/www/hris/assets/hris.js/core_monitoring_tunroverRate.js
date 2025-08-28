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
   	
	listofmasterfilecompany();
	idYear();
	idturnoverRatelist();

	function listofmasterfilecompany(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"listofmasterfilecompany", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#listofmasterfilecompany').empty();
                $('#listofmasterfilecompany').append(data);
	        }
	    });

	}

	$('#listofmasterfilecompany').on('change', function(){

	    // idturnoverRatelist();

	});

	function idYear(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"idYear", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idYear').empty();
                $('#idYear').append(data);
	        }
	    });

	}

	function idturnoverRatelist() {

   		var listofmasterfilecompany 	= $('#listofmasterfilecompany').children(":selected").attr("id");
   		var listofmasterfilecompanyNm = $('#listofmasterfilecompany').val();
   		var idYear 		= $('#idYear').val();

   		$('#dataloading').modal('show');
   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_monitoring_tunroverRate.php',
			data: 	{ master_key: "idturnoverRatelist", listofmasterfilecompany:listofmasterfilecompany, listofmasterfilecompanyNm:listofmasterfilecompanyNm, idYear:idYear },
			success: function(data){
				// alert(data);
				// console.log(data);
				var turnoverResult 	= data.split("#*#*#");
				$('#idturnoverRatelist').empty();
				$('#idturnoverRatelist').append(turnoverResult[0]);
				$('#turnoverDetails').html(turnoverResult[1]);
				$('#turnoverPercentage').html(turnoverResult[2]);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}
	    });

   	}


   	$('#idturnoverRatelist').on('click','a',function(){

	    var listofempStatus 	= $(this).attr('id');
	    var memploymentStatus 	= listofempStatus.split("*+*+*");
	    var empstatusKey		= memploymentStatus[0];
	    var empstatusID 		= memploymentStatus[1];
	    var empstatusParticular = memploymentStatus[2];
	    var listofmasterfilecompany 			= memploymentStatus[3];
	    var idYearMonthStart 	= memploymentStatus[4];
	    var idYearMonthEnd 		= memploymentStatus[5];
	    var empstatusTotal 		= memploymentStatus[6];
	    var listofmasterfilecompanyName 		= memploymentStatus[7];
	    var mesIDInactivelist 	= memploymentStatus[8];
	   
	    if(empstatusKey === "printEmpStatus"){

	    	$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_monitoring_tunroverRate.php',
		        data:{ 	master_key:"printEmpStatus", empstatusKey:empstatusKey, empstatusID:empstatusID, 
		        		empstatusParticular:empstatusParticular, listofmasterfilecompany:listofmasterfilecompany, idYearMonthStart:idYearMonthStart, 
		        		idYearMonthEnd:idYearMonthEnd, empstatusTotal:empstatusTotal, listofmasterfilecompanyName:listofmasterfilecompanyName, 
		        		mesIDInactivelist:mesIDInactivelist },
		        success: function(data) {

		        	window.open( "../reports/printlistofEmploymentStatus.php", "_blank");
		        	
		        }
		    });

	    }

	});


   	$('#idbtngenerate').on('click', function(){

   		var listofmasterfilecompany 	= $('#listofmasterfilecompany').children(":selected").attr("id");

   		if(listofmasterfilecompany == 0){

   			$('#idErrorMessage').html("Data-Relation : Please Select Company!");
			$('#idErrorModal').modal('show');
   			ErrorTimer = 0;

   		}else{

   			idturnoverRatelist();

   		}

	});


});