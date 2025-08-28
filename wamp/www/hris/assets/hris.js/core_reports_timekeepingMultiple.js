$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });

   	
	// $('#dataloading').modal('show');

	idCompany();
	idPeriodCover();

	function idCompany(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"idCompany", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idCompany').empty();
                $('#idCompany').append(data);
	        }
	    });

	}

	function idPeriodCover(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"showtimekeepingperiodcover", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idPeriodCover').empty();
                $('#idPeriodCover').append(data);
	        }
	    });

	}


	$('#idCompany').change(function(){

		var comp_id = $(this).children(":selected").attr("id");
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_reports_timekeepingMultiple.php',
	        data:{ 	master_key:"idBranch", comp_id:comp_id },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#listofbranch').empty();
            	$('#listofbranch').append(data);
            	$('[data-bs-toggle="tooltip"]').tooltip("hide");
                // $('#idDeparment').empty();
                // $('#idDeparment').append("<option selected id='0'>Select Your Department</option>");
                // getEmployee();
	        }
	    });

	});


	$('#listofbranch').on('click','a',function(){

		var idPeriodCover 		= $('#idPeriodCover').val();
	    var listofbranchAction 	= $(this).attr('id');
	    var listofbranch 		= listofbranchAction.split("*+*+*");
	    var branchKey 			= listofbranch[0];
	    var branchID 			= listofbranch[1];
	    var branchname 			= listofbranch[2];

	    if(branchKey === "generate"){

	    	$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_reports_timekeepingMultiple.php',
		        data:{ 	master_key:"generateAttlog", idPeriodCover:idPeriodCover, branchID:branchID },
		        success: function(data) {
		        	// window.open( "https://www.geeksforgeeks.org", "_self");
		        	window.open( "../reports/printtimekeepingMultiple.php", "_blank");
		        }
		    });


	    }

	});



});