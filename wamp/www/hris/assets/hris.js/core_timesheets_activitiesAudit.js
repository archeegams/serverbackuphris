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

   	var datetodayformat = $('#datetodayformat').html();

   	function idActivitiesDropDown() {

		var me_gender 		= $('#me_gender').html();
		var getCivilStatus 	= $('#getCivilStatus').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "idTimekeepingActivities", me_gender:me_gender, getCivilStatus:getCivilStatus },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idActivitiesDropDown').empty();
				$('#idActivitiesDropDown').append(data);
				ErrorTimer = 0;
			}

		});

   	}

   	$('#idActivitiesDropDown').change(function(){

   		var idActivities 	= $('#idActivitiesDropDown').children(":selected").attr("id");
   		var idActivitiesArr = idActivities.split("*+*+*");
   		$('#ta_mtkaID').html(idActivitiesArr[1]);
   		get_authEmpID();

   	});

   	function getEmployee(){
		
		var idSearchEmployee = $('#idSearchEmployee').val();
		var x = document.getElementById("idSearchEmployeeDiv");
		if(idSearchEmployee === ""){

			$('#getEmployee').empty();
			x.style.display = "none";
			$('#EmpID').html('0');

		}else{

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_timesheets_activitiesAudit.php',
		        data:{ 	master_key:"getEmployee", idSearchEmployee:idSearchEmployee},
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
	                if(data == 0){
						$('#getEmployee').empty();
						x.style.display = "none";
						$('#EmpID').html('0');
					}else{
						x.style.display = "block";
						$('#getEmployee').empty();
	                	$('#getEmployee').append(data);
	                	$('[data-bs-toggle="tooltip"]').tooltip("hide");
					}

		        }
		    });
		}

	}

	$('#idSearchEmployee').on('input', function() {

		getEmployee();

	});

	$('#getEmployee').on('click','a',function(){

		// $('#dataloading').modal('show');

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
	    var comp_name		= idEmployee[10];
	    var branch_name		= idEmployee[11];
	    var getempRate		= idEmployee[12];
	    var me_gender		= idEmployee[13];
	    var getCivilStatus	= idEmployee[14];

	    $('#idEmployeeInfo').html(idEmployeeInfo);
	    $('#idEmpID').html(idEmpID);
	    $('#EmpAppID').html(EmpAppID);
	    $('#idEmpName').html('<h5>'+ idEmpName +'<i class="bi bi-patch-check-fill '+
	    				'align-baseline text-info ms-1"></i></h5>');

	    $('#idEmpPosition').html(idEmpPosition+' • '+idEmpWorkStatus+' • '+idEmpStatus);
	    $('#idEmpCompanyID').html(idEmpCompanyID);
	    $('#idImagesource').html('<img src="'+imagesource+'" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">');
	    $('#idSearchEmployee').val(idEmpName);
	    $('#idEmploymentStatusParticular').html(mes_particular);
	    $('#EmpID').html(idEmpID);
	    $('#me_gender').html(me_gender);
	    $('#getCivilStatus').html(getCivilStatus);
	    $('#idCompanyBranchRate').html(comp_name+' • '+branch_name+' • '+getempRate);
	    var x = document.getElementById("idSearchEmployeeDiv");
	    x.style.display = "none";
	    get_hiredYear();
	    idActivitiesDropDown();

	});

	function get_hiredYear() {

		var EmpID 		= $('#idEmpID').html();
		var me_appID 	= $('#EmpAppID').html();
		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_timesheets_activitiesAudit.php',
			data: 	{ master_key: "get_hiredYear", EmpID:EmpID, me_appID:me_appID },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#spanofyears').empty();
				$('#spanofyears').append(data);
				get_authEmpID();
			}

		});

   	}

   	$('#spanofyears').change(function(){

   		$('#dataloadingTitle').html('Please Wait!');
   		get_authEmpID();

   	});

   	function get_authEmpID() {

   		$('#dataloading').modal('show');
   		var ta_mtkaID 	= $('#ta_mtkaID').html();
   		var EmpID 		= $('#idEmpID').html();
		var me_appID 	= $('#EmpAppID').html();
   		var YearSelect 	= $('#spanofyears').val();
   		$('#dataloadingTitle').html("Please Wait!");
		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_timesheets_activitiesAudit.php',
			data: 	{ master_key: "get_authEmpID", YearSelect:YearSelect, EmpID:EmpID, me_appID:me_appID, ta_mtkaID:ta_mtkaID },
			success: function(data){
				// alert(data);
				// console.log(data);
				var activities_n = data.split("*+*+*");
				$('#total_activities').html(activities_n[0]);
				$('#current_activities').html(activities_n[1]);
				$('#remaining_activities').html(activities_n[2]);
				$('#current_birthday').html(activities_n[3]);
				$('#current_anniversary').html(activities_n[4]);
				// $('#timesheetactivities').empty();
				// $('#timesheetactivities').append(activities_n[5]);
				$('#timesheetactivitieslist').empty();
				$('#timesheetactivitieslist').append(activities_n[5]);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
				
				
			}

		});

   	}


   
});