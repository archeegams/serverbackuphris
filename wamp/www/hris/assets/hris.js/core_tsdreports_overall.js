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


   	idSelectYear();
   	getTechnicalBranch();

   	function getTechnicalBranch(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"getTechnicalBranch" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        }
	    });

	}

   	function idSelectYear() {

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "idSelectYear" },
			success: function(data){
				$('#idSelectYear').empty();
				$('#idSelectYear').append(data);
			}

		});

   	}


   	$('#idSelectYear').change(function(){

		var compYear = $(this).val();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"idSelectMonth", compYear:compYear },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idSelectMonth').empty();
                $('#idSelectMonth').append(data);
	        }
	    });

	});


   	// employee starting search here -------------->
	function idEmpSearchList(){
		
		var idEmpSearch = $('#idEmpSearch').val();
		var x = document.getElementById("idEmpSearchDiv");

		if(idEmpSearch === ""){

			$('#idEmpSearchList').empty();
			x.style.display = "none";
			$('#idNotedBy').html('0');

		}else{

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_masterfileQuery.php',
		        data:{ 	master_key:"idEmpSearchList", idEmpSearch:idEmpSearch},
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
					if(data == 0){
						$('#idEmpSearchList').empty();
						x.style.display = "none";
						$('#idNotedBy').html('0');
					}else{
						x.style.display = "block";
						$('#idEmpSearchList').empty();
	                	$('#idEmpSearchList').append(data);
					}
		        	
		        }
		    });

		}
			

	}

	$('#idEmpSearch').on('input', function() {

		idEmpSearchList();

	});


	$('#idEmpSearchList').on('click','a',function(){

	    var idEmployeeTemp 	= $(this).attr('id');
	    var idEmployeeArray = idEmployeeTemp.split("*+*+*");
	    var idEmpKey 		= idEmployeeArray[0];
	    var idEmpID 		= idEmployeeArray[1];
	    var idEmpName 		= idEmployeeArray[2];
	    $('#idEmpSearch').val(idEmpName);
	    $('#idNotedBy').html(idEmpID);
	    var x = document.getElementById("idEmpSearchDiv");
	    x.style.display = "none";
	   
	});


	// employee starting search here submitted To -------------->
	function idEmpSubToSearchList(){
		
		var idEmpSearch = $('#idEmpSubToSearch').val();
		var x = document.getElementById("idEmpSubToSearchDiv");

		if(idEmpSearch === ""){

			$('#idEmpSubToSearchList').empty();
			x.style.display = "none";
			$('#idSubmittedTo').html('0');

		}else{

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_masterfileQuery.php',
		        data:{ 	master_key:"idEmpSearchList", idEmpSearch:idEmpSearch},
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
					if(data == 0){
						$('#idEmpSubToSearchList').empty();
						x.style.display = "none";
						$('#idSubmittedTo').html('0');
					}else{
						x.style.display = "block";
						$('#idEmpSubToSearchList').empty();
	                	$('#idEmpSubToSearchList').append(data);
					}
		        	
		        }
		    });

		}
			

	}

	$('#idEmpSubToSearch').on('input', function() {

		idEmpSubToSearchList();

	});


	$('#idEmpSubToSearchList').on('click','a',function(){

	    var idEmployeeTemp 	= $(this).attr('id');
	    var idEmployeeArray = idEmployeeTemp.split("*+*+*");
	    var idEmpKey 		= idEmployeeArray[0];
	    var idEmpID 		= idEmployeeArray[1];
	    var idEmpName 		= idEmployeeArray[2];
	    $('#idEmpSubToSearch').val(idEmpName);
	    $('#idSubmittedTo').html(idEmpID);
	    var x = document.getElementById("idEmpSubToSearchDiv");
	    x.style.display = "none";
	   
	});














	$('#idOverallGenarate').on('click', function(){

		var idNotedBy 			= $('#idNotedBy').html();
		var idSubmittedTo 		= $('#idSubmittedTo').html();
		var idSelectYear 		= $('#idSelectYear').val();
		var idSelectMonth 		= $('#idSelectMonth').val();
		var idSelectCategory 	= $('#idSelectCategory').val();


		if(idNotedBy == 0 || idSubmittedTo == 0 || idSelectYear == 0 || idSelectMonth == 0){

			$('#idErrorMessage').html('Data-Relation : Please complete the requirements');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_tsdreports_overall.php',
				data: 	{ master_key: "idOverallGenarate", idNotedBy:idNotedBy, idSelectYear:idSelectYear, idSelectMonth:idSelectMonth, 
						idSelectCategory:idSelectCategory, idSubmittedTo:idSubmittedTo },
				success: function(data){

					window.open( "../reports/printservicePerformance.php", "_blank");

				}

			});

		}
	   		
   	});

   	

});