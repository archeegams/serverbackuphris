$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });

   	
	// $('#dataloading').modal('show');

	listofmasterfilecompany();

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

	$('#listofmasterfilecompany').change(function(){

		var comp_id = $(this).children(":selected").attr("id");
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_reports_salaryIncreaseMonitoring.php',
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

	    var listofbranchAction 	= $(this).attr('id');
	    var listofbranch 		= listofbranchAction.split("*+*+*");
	    var branchKey 			= listofbranch[0];
	    var branchSalaryIncrase = listofbranch[1];

	    if(branchKey === "generate"){

	    	$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_reports_salaryIncreaseMonitoring.php',
		        data:{ 	master_key:"generateSalaryIncrease", branchSalaryIncrase:branchSalaryIncrase },
		        success: function(data) {
		        	// window.open( "https://www.geeksforgeeks.org", "_self");
		        	window.open( "../reports/printsalaryIncreaseMonitoring.php", "_blank");
		        }
		    });


	    }

	});



});