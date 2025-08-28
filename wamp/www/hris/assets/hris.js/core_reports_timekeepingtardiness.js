$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });

   	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	console.log(ErrorTimer);
     	if(ErrorTimer == 2){
	    	$('#modalerrorhandler').modal('hide');
	    	$('#dataloading').modal('hide');
	    }
   	}

	selectlistofmasterfilecompanyonly();
	listofmasterfileYears();
	listofmasterfileMonths();

	function selectlistofmasterfilecompanyonly(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"selectlistofmasterfilecompanyonly", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#selectlistofmasterfilecompanyonly').empty();
                $('#selectlistofmasterfilecompanyonly').append(data);
	        }
	    });

	}

	function listofmasterfileYears() {
        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_masterfileQuery.php',
            data:   { master_key: "listofmasterfileYears"},
            success: function(data){
                $('#listofYear').empty();
                $('#listofYear').append(data);
            }
        });
    }

    $('#listofYear').change(function(){
   		var listofYear 	= $('#listofYear').val();
   		$('#tlistofYear').html(listofYear);
   		listofmasterfileMonths();
   	});

   	function listofmasterfileMonths() {
   		var listofYear = $('#tlistofYear').html();
		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "listofmasterfileMonths", idTodayYear:listofYear},
			success: function(data){
				$('#listofMonth').empty();
				$('#listofMonth').append(data);
			}
		});
   	}

   	$('#listofMonth').change(function(){
   		var listofMonth 	= $('#listofMonth').val();
   		$('#tlistofMonth').html(listofMonth);
   	});

   	function listofmasterfiltardines(){

   		var comp_id 	= $('#selectlistofmasterfilecompanyonly').children(":selected").attr("id");
   		var getYear 	= $('#tlistofYear').html();
   		var getMonth 	= $('#tlistofMonth').html();
   		var compName 	= $('#selectlistofmasterfilecompanyonly').val();

   		if(comp_id == 0 || getYear === "" || getMonth === ""){

   			$('#modalerrorhandlermessage').html('Data-Relation : please complete the requirements');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

   		}else{

   			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_reports_timekeepingtardiness.php',
		        data:{ 	master_key:"idBranch", comp_id:comp_id, getYear:getYear, getMonth:getMonth, compName:compName},
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
		        	$('#listofbranch').empty();
	            	$('#listofbranch').append(data);
	            	$('[data-bs-toggle="tooltip"]').tooltip("hide");
		        }
		    });

   		}
			

   	}

   	$('#btnTardinessgeneration').on('click',function(){

		listofmasterfiltardines();

	});



	$('#listofbranch').on('click','a',function(){

	    var arrbranchdetails 	= $(this).attr('id').split("*+*+*");
	    var branchKey 			= arrbranchdetails[0];
	    var branchID 			= arrbranchdetails[1];
	    var branchName 			= arrbranchdetails[2];
	    var compName 			= arrbranchdetails[3];
	    var dateFirstDay 		= arrbranchdetails[4];
	    var dateLastDay 		= arrbranchdetails[5];
	    var compID 				= arrbranchdetails[6];

	    if(branchKey === "generate"){

	    	$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_reports_timekeepingtardiness.php',
		        data:{ 	master_key:"generatetardiness", branchID:branchID, branchName:branchName, compName:compName, 
		        		dateFirstDay:dateFirstDay, dateLastDay:dateLastDay, compID:compID},
		        success: function(data) {
		        	window.open( "../reports/printtimekeepingtardiness.php", "_blank");
		        }
		    });

		}else if(branchKey === "checked"){

	    	$('#modalerrorhandlermessage').html('Data-Relation : Sorry no tardiness found!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

	    }

	});


	$('#btnTardinessprint').on('click',function(){

		var comp_id 	= $('#selectlistofmasterfilecompanyonly').children(":selected").attr("id");
   		var getYear 	= $('#tlistofYear').html();
   		var getMonth 	= $('#tlistofMonth').html();
   		var compName 	= $('#selectlistofmasterfilecompanyonly').val();

   		if(comp_id == 0 || getYear === "" || getMonth === ""){

   			$('#modalerrorhandlermessage').html('Data-Relation : please complete the requirements');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

   		}else{

   			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_reports_timekeepingtardiness.php',
		        data:{ 	master_key:"printtardiness", compID:comp_id, getYear:getYear, getMonth:getMonth, compName:compName,},
		        success: function(data) {
		        	window.open( "../reports/printtimekeepingtardinesscompany.php", "_blank");
		        }
		    });

   		}
	});

	$('#btnTardinessExcessiveprint').on('click',function(){

		var comp_id 	= $('#selectlistofmasterfilecompanyonly').children(":selected").attr("id");
   		var getYear 	= $('#tlistofYear').html();
   		var getMonth 	= $('#tlistofMonth').html();
   		var compName 	= $('#selectlistofmasterfilecompanyonly').val();

   		if(comp_id == 0 || getYear === "" || getMonth === ""){

   			$('#modalerrorhandlermessage').html('Data-Relation : please complete the requirements');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

   		}else{

   			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_reports_timekeepingtardiness.php',
		        data:{ 	master_key:"printtardiness", compID:comp_id, getYear:getYear, getMonth:getMonth, compName:compName,},
		        success: function(data) {
		        	window.open( "../reports/printtimekeepingtardinessexcessive.php", "_blank");
		        }
		    });

   		}
	});



});