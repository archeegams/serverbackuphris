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
	    }
   	}

   	listofrecentDisciplinaryAction();
	listofmasterfileYearsLength();

	function listofrecentDisciplinaryAction(){
		
		var idTodayYear = $('#idTodayYear').html();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employee_disciplinaryActionEmployee.php',
	        data:{ 	master_key:"listofrecentDisciplinaryAction", idTodayYear:idTodayYear },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#listofrecentDisciplinaryAction').empty();
				$('#listofrecentDisciplinaryAction').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
	        }
	    });

	}

	$('#listofmasterfileYearsLength').change(function(){
		var idTodayYear = $('#listofmasterfileYearsLength').val();
		$('#idTodayYear').html(idTodayYear);
		listofrecentDisciplinaryAction();
	});


	function listofmasterfileYearsLength(){

		var wstatus 	= "Active";
		var idYearNum 	= $('#yearLength').html();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"listofmasterfileYearsLength", wstatus:wstatus, idYearNum:idYearNum,},
	        success: function(data) {
	        	// alert(data);
	        	$('#listofmasterfileYearsLength').empty();
                $('#listofmasterfileYearsLength').append(data);
	        }
	    });

	}

	$('#listofrecentDisciplinaryAction').on('click','a',function(){

	    var egovn_numT 		= $(this).attr('id');
	    var egovn_num 		= egovn_numT.split("*+*+*");
	    var egovn_Key 		= egovn_num[0];

	    if(egovn_Key === "print"){

	    	$('#modalerrorhandlermessage').html('Data-Relation : Sorry, we are currently working on the print feature. We will get back to you soon.');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;
		    	
	    }

	});

	

});