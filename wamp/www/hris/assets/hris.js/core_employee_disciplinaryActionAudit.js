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

   	idDisicpinaryType();
   	idDisicpinaryOffense();
   	idDisicpinaryVerdict();
   	// listofmasterfileYearsLength();

   	var datetoday 		= $('#datetoday').html();
   	var datetodayformat = $('#datetodayformat').html();

   	function idDisicpinaryType(){
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"idDisicpinaryType" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#dnc_mdtID').empty();
				$('#dnc_mdtID').append(data);

	        }
	    });

	}

	function listofmasterfileYearsLength(){

		var wstatus 	= $('#idEmploymentStatusParticular').html();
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

	$('#listofmasterfileYearsLength').change(function(){
		var idTodayYear = $('#listofmasterfileYearsLength').val();
		$('#idTodayYear').html(idTodayYear);
		listofrecentDisciplinaryAction();
	});

	function listofrecentDisciplinaryAction(){
		
		var EmpID 		= $('#EmpID').html();
		var EmpAppID 	= $('#EmpAppID').html();
		var idTodayYear = $('#idTodayYear').html();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employee_disciplinaryActionAudit.php',
	        data:{ 	master_key:"listofrecentDisciplinaryAction", EmpID:EmpID, EmpAppID:EmpAppID, idTodayYear:idTodayYear },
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


	function idDisicpinaryOffense(){
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"idDisicpinaryOffense" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#dnc_mdoID').empty();
				$('#dnc_mdoID').append(data);

	        }
	    });

	}

	function idDisicpinaryVerdict(){
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"idDisicpinaryVerdict" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#dnc_mdvID').empty();
				$('#dnc_mdvID').append(data);

	        }
	    });

	}


	function idEmployeeInactivelist(){
		
		var idEmployeeInactiveSearch = $('#idEmployeeInactiveSearch').val();
		var x = document.getElementById("idEmployeeInactiveDivision");
		if(idEmployeeInactiveSearch === ""){

			$('#idEmployeeInactivelist').empty();
			x.style.display = "none";
			$('#EmpID').html('0');

		}else{

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_masterfileQuery.php',
		        data:{ 	master_key:"idEmployeeInactive", idEmployeeInactiveSearch:idEmployeeInactiveSearch},
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
	                if(data == 0){
						$('#idEmployeeInactivelist').empty();
						x.style.display = "none";
						$('#EmpID').html('0');
					}else{
						x.style.display = "block";
						$('#idEmployeeInactivelist').empty();
	                	$('#idEmployeeInactivelist').append(data);
	                	$('[data-bs-toggle="tooltip"]').tooltip("hide");
					}

		        }
		    });

		}
	}

	$('#idEmployeeInactiveSearch').on('input', function() {

		idEmployeeInactivelist();

	});

	$('#idEmployeeInactivelist').on('click','a',function(){

	    var idEmployeeInfo 	= $(this).attr('id');
	    var idEmployee 		= idEmployeeInfo.split("*+*+*");
	    var idKey 			= idEmployee[0];
	    var idEmpID 		= idEmployee[1];
	    var idEmpName 		= idEmployee[2];
	    var idEmpWorkStatus = idEmployee[3];
	    var imagesource 	= idEmployee[4];
	    var idEmpPosition	= idEmployee[5];
	    var idEmpStatus		= idEmployee[6];
	    var idEmpCompanyID	= idEmployee[7];
	    var EmpAppID		= idEmployee[8];
	    var mes_particular	= idEmployee[9];
	    var compName		= idEmployee[10];
	    var idsssNumber		= idEmployee[12];
	    var currentAddress 	= idEmployee[13];
	    var branch_id 		= idEmployee[14];
	    var yearLength 		= idEmployee[15];

	    $('#idEmployeeInfo').html(idEmployeeInfo);
	    $('#idEmpID').html(idEmpID);
	    $('#EmpAppID').html(EmpAppID);
	    $('#idEmpName').html('<h5>'+ idEmpName +'<i class="bi bi-patch-check-fill '+
	    				'align-baseline text-info ms-1"></i></h5>');
	    $('#idEmpPosition').html(idEmpPosition+' • '+idEmpWorkStatus+' • '+idEmpStatus);
	    $('#idEmpCompanyID').html(idEmpCompanyID);
	    $('#idEmploymentWorkStatusParticular').html(idEmpWorkStatus);
	    $('#coe_posName').html(idEmpPosition);
	    $('#idImagesource').html('<img src="'+imagesource+'" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">');
	    $('#idEmployeeInactiveSearch').val(idEmpName);
	    $('#idEmploymentStatusParticular').html(mes_particular);
	    $('#EmpID').html(idEmpID);
	    $('#yearLength').html(yearLength);
	    $('#currentAddress').html(currentAddress);
	    $('#compName').html(compName);
	    $('#idEmpFullName').html(idEmpName);
	    $('#branch_id').html(branch_id);
	    
	    var x = document.getElementById("idEmployeeInactiveDivision");
	    x.style.display = "none";
	    listofrecentDisciplinaryAction();
	    listofmasterfileYearsLength();

	});


	

	$('#employmentDisciplineNewBtn').on('click',function(){

		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var EmpParticular 	= $('#idEmploymentStatusParticular').html();
		// alert("bah");
		if(EmpID == 0 && EmpAppID == 0){

			$('#idErrorMessage').html('Data-Relation : Please select Employee!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			// if(EmpParticular === "Active" || EmpParticular === "Transferred"){

				$('#dnc_id').html('0');
				$('#dnc_mdoID').val('INCIDENT REPORT');
				$('#dnc_mdvID').val('WRITTEN REPRIMAND');
				$('#dnc_periodDate').val(datetodayformat);
				$('#dnc_detail').val('');
				$('#dnc_particular').val('');
				$('#employmentDisciplineModalTitle').html("New Disciplinary Action Taking");
				$('#employmentDisciplineModal').modal('show');

			// }else{

			// 	$('#idErrorMessage').html('Data-Relation : Employee is Already '+EmpParticular);
			// 	$('#idErrorModal').modal('show');
			// 	ErrorTimer = 0;

			// }
			
		}

	});

	$('#listofrecentDisciplinaryAction').on('click','a',function(){

	    var idDisiciplinesplit 	= $(this).attr('id');
	    var idDisicipline 		= idDisiciplinesplit.split("*+*+*");
	    var idDisiciplineKey 	= idDisicipline[0];
	    var dnc_id				= idDisicipline[1];
	    var mdt_particular 		= idDisicipline[2];
	    var dnc_detail			= idDisicipline[3];
	    var dnc_periodDate		= idDisicipline[4];
	    var dnc_particular 		= idDisicipline[5];
	    var mdo_particular 		= idDisicipline[6];
	    var mdv_particular 		= idDisicipline[7];
	    var historycount 		= idDisicipline[8];
	    var EmpID 				= $('#EmpID').html();
		var idEmpFullName 		= $('#idEmpFullName').html();
		var idEmpPosition 		= $('#idEmpPosition').html();
		
	    if(idDisiciplineKey === "edit"){

	    	$('#dnc_id').html(dnc_id);
	    	$('#dnc_mdtID').val(mdt_particular);
	    	$('#dnc_detail').val(dnc_detail);
	    	$('#dnc_periodDate').val(dnc_periodDate);
	    	$('#dnc_mdoID').val(mdo_particular);
	    	$('#dnc_mdvID').val(mdv_particular);
	    	$('#dnc_particular').val(dnc_particular);
			$('#employmentDisciplineModalTitle').html("Disciplinary Action Taking#"+dnc_id);
			$('#employmentDisciplineModal').modal('show');

		}else if(idDisiciplineKey === "remove"){

	    	$('#employmentDisciplineModalConfirmationRemoveID').html(dnc_id);
		    $('#employmentDisciplineModalConfirmationRemoveTitle').html(mdt_particular+'<br/>'
		    						+dnc_periodDate+'<br>Deletion is Ready');
		    $('#employmentDisciplineModalConfirmationRemove').modal('show');

		}else if(idDisiciplineKey === "print"){


		}else if(idDisiciplineKey === "suspension"){

			$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_employee_disciplinaryActionAudit.php',
				data: 	{ master_key: "employmentDisciplineprint", dnc_id:dnc_id, mdt_particular:mdt_particular, dnc_detail:dnc_detail, 
						dnc_periodDate:dnc_periodDate, dnc_particular:dnc_particular, mdo_particular:mdo_particular, 
						mdv_particular:mdv_particular, EmpID:EmpID, idEmpFullName:idEmpFullName, idEmpPosition:idEmpPosition},
				success: function(data){
					window.open("employee_disciplinarySuspension.php#"+dnc_id, "_blank");
					// window.open("employee_disciplinarySuspension.php#"+dnc_id, "_self");

				}

			});

	    }

	    // if(EmpParticular === "Active" || EmpParticular === "Transferred"){

			

		// }else{

		// 	$('#idErrorMessage').html('Data-Relation : Employee is Already '+EmpParticular);
		// 	$('#idErrorModal').modal('show');
		// 	ErrorTimer = 0;

		// }
		    
	    
	});


	$('#employmentDisciplineModalSave').on('click',function(){

		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var dnc_id 			= $('#dnc_id').html();
		var dnc_mdtID 		= $('#dnc_mdtID').children(":selected").attr("id");
		var dnc_mdtIDName 	= $('#dnc_mdtID').val();
		var dnc_detail 		= $('#dnc_detail').val();
		var pdTempStart 	= new Date($('#dnc_periodDate').val());
		var getmonthStart 	= pdTempStart.getMonth() + 1;
		var dnc_periodDate 	= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();
		var dnc_mdoID 		= $('#dnc_mdoID').children(":selected").attr("id");
		var dnc_mdoIDName 	= $('#dnc_mdoID').val();
		var dnc_mdvID 		= $('#dnc_mdvID').children(":selected").attr("id");
		var dnc_mdvIDName 	= $('#dnc_mdvID').val();
		var dnc_particular 	= $('#dnc_particular').val();
		
		if(EmpID == 0 && EmpAppID == 0){

			$('#idErrorMessage').html('Data-Relation : Please select Employee!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;
			// $('#idSearchEmployee').focus();

		}else{

			if(dnc_mdtID == null || dnc_mdtID == 0 
				|| dnc_detail === "" 
					|| dnc_periodDate === "" 
						|| dnc_mdoID == null || dnc_mdoID == 0 
							|| dnc_mdvID == null || dnc_mdvID == 0){ 

				$('#idErrorMessage').html('Data-Relation : Please complete the Details!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

			}else{

				$('#employmentDisciplineModalConfirmationTitle').html(dnc_mdtIDName+'<br/>'+dnc_mdoIDName+' • '+dnc_mdvIDName);
				$('#employmentDisciplineModalConfirmation').modal('show');

			}

		}

	});

	$('#employmentDisciplineModalConfirmationEvent').on('click',function(){

		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var dnc_id 			= $('#dnc_id').html();
		var dnc_mdtID 		= $('#dnc_mdtID').children(":selected").attr("id");
		var dnc_detail 		= $('#dnc_detail').val();
		var pdTempStart 	= new Date($('#dnc_periodDate').val());
		var getmonthStart 	= pdTempStart.getMonth() + 1;
		var dnc_periodDate 	= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();
		var dnc_mdoID 		= $('#dnc_mdoID').children(":selected").attr("id");
		var dnc_mdvID 		= $('#dnc_mdvID').children(":selected").attr("id");
		var dnc_particular 	= $('#dnc_particular').val();
		
		if(EmpID == 0 && EmpAppID == 0){

			$('#idErrorMessage').html('Data-Relation : Please select Employee!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;
			// $('#idSearchEmployee').focus();

		}else{

			if(dnc_mdtID == null || dnc_mdtID == 0 
				|| dnc_detail === "" 
					|| dnc_periodDate === "" 
						|| dnc_mdoID == null || dnc_mdoID == 0 
							|| dnc_mdvID == null || dnc_mdvID == 0){

				$('#idErrorMessage').html('Data-Relation : Please complete the Details!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

			}else{

				$.ajax({
			        type: 	'POST',
			        url: 	'../assets/hris.php/core_employee_disciplinaryActionAudit.php',
			        data:{ 	master_key:"employmentDisciplineModalConfirmationEvent", EmpID:EmpID, EmpAppID:EmpAppID, 
			        		dnc_id:dnc_id, dnc_mdtID:dnc_mdtID, dnc_detail:dnc_detail, dnc_periodDate:dnc_periodDate, 
			        		dnc_mdoID:dnc_mdoID, dnc_mdvID:dnc_mdvID, dnc_particular:dnc_particular, },
			        success: function(data) {
			        	// alert(data);
			        	// console.log(data);
			        	$('#employmentDisciplineModalConfirmation').modal('hide');
			        	if(data === "success"){

			        		$('#dataloadingTitle').html('Successfully Filed');
							$('#dataloading').modal('show');
							$('#employmentDisciplineModal').modal('hide');
							listofrecentDisciplinaryAction();

			        	}else if(data === "duplicate"){

			        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
							$('#idErrorModal').modal('show');
							ErrorTimer = 0;

			        	}else if(data === "altered"){

			        		$('#dataloadingTitle').html('Successfully Altered');
							$('#dataloading').modal('show');
							$('#employmentDisciplineModal').modal('hide');
							listofrecentDisciplinaryAction();

			        	}

			        }
			    });

			}

		}

	});


	$('#employmentDisciplineModalConfirmationRemoveEvent').on('click',function(){

		var dnc_id = $('#employmentDisciplineModalConfirmationRemoveID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employee_disciplinaryActionAudit.php',
	        data:{ 	master_key:"employmentDisciplineModalConfirmationRemoveEvent", dnc_id:dnc_id },
	        success: function(data) {
	        	// alert(data);
		        // console.log(data);
		        $('#datadataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#employmentDisciplineModalConfirmationRemove').modal('hide');
		        listofrecentDisciplinaryAction();
	        }
	    });

	});


	

});