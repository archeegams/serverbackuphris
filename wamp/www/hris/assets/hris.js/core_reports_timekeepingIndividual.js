$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });

   	
	// $('#dataloading').modal('show');

	idEmployee();
	showtimekeepingperiodcover();


	function showtimekeepingperiodcover(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"showtimekeepingperiodcover", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#showtimekeepingperiodcover').empty();
                $('#showtimekeepingperiodcover').append(data);
	        }
	    });

	}


	function idEmployee(){
		
		var idSearchEmployee = $('#idSearchEmployee').val();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"idEmployeewithButton", idSearchEmployee:idSearchEmployee},
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
                $('#idEmployee').empty();
            	$('#idEmployee').append(data);
            	$('[data-bs-toggle="tooltip"]').tooltip("hide");
	        }
	    });

	}

	$('#idSearchEmployee').on('input', function() {

		idEmployee();

	});



	$('#idEmployee').on('click','a',function(){

		var EmployeePeriodCover = $('#showtimekeepingperiodcover').val();
	    var listofbranchAction 	= $(this).attr('id');
	    var listofbranch 		= listofbranchAction.split("*+*+*");
	    var EmployeeKey 		= listofbranch[0];
	    var EmployeeID 			= listofbranch[1];
	    var EmployeeAppID 		= listofbranch[2];

	    if(EmployeeKey === "generate"){

	    	$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_reports_timekeepingIndividual.php',
		        data:{ 	master_key:"generateAttlog", EmployeeID:EmployeeID, EmployeeAppID:EmployeeAppID, EmployeePeriodCover:EmployeePeriodCover },
		        success: function(data) {
		        	// window.open( "https://www.geeksforgeeks.org", "_self");
		        	window.open( "../reports/printtimekeepingIndividual.php", "_blank");
		        }
		    });


	    }

	});



});