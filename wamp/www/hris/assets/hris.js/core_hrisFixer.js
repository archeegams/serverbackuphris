$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });

   	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	console.log(ErrorTimer);
     	if(ErrorTimer == 2){
	    	$('#dataloading').modal('hide');
	    }
   	}

	$('#dataloading').modal('show');
   	TechnicalTeamTarget();
	EmploymentRate();
	TimekeepingPeriodCover();
   	EmploymentWorkStatus();
   	EmploymentStatus();
   	EmploymentDesignation();

   	function EmploymentRate(){

		$.ajax({
	        type: 	'POST',
	        url: 	'assets/hris.php/core_hrisFixer.php',
	        data:{ 	master_key:"EmploymentRate" },
	        success: function(data) {
	        	// alert(data)
                // console.log(data);
	        	$('#EmploymentRate').empty();
                $('#EmploymentRate').append(data);
                // ErrorTimer = 0;
	        }
	    });

	}

	function TimekeepingPeriodCover(){

		$.ajax({
	        type: 	'POST',
	        url: 	'assets/hris.php/core_hrisFixer.php',
	        data:{ 	master_key:"TimekeepingPeriodCover" },
	        success: function(data) {
	        	// alert(data)
                // console.log(data);
	        	$('#TimekeepingPeriodCover').empty();
                $('#TimekeepingPeriodCover').append(data);
                // ErrorTimer = 0;
	        }
	    });

	}

	function TechnicalTeamTarget(){

		$.ajax({
	        type: 	'POST',
	        url: 	'assets/hris.php/core_hrisFixer.php',
	        data:{ 	master_key:"TechnicalTeamTarget" },
	        success: function(data) {
	        	// alert(data)
                // console.log(data);
	        	$('#TechnicalTeamTarget').empty();
                $('#TechnicalTeamTarget').append(data);
                // ErrorTimer = 0;
	        }
	    });

	}


   	function EmploymentWorkStatus(){

		$.ajax({
	        type: 	'POST',
	        url: 	'assets/hris.php/core_hrisFixer.php',
	        data:{ 	master_key:"EmploymentWorkStatus" },
	        success: function(data) {
	        	// alert(data)
                // console.log(data);
	        	$('#EmploymentWorkStatus').empty();
                $('#EmploymentWorkStatus').append(data);
                // ErrorTimer = 0;
	        }
	    });

	}


   	function EmploymentStatus(){

		$.ajax({
	        type: 	'POST',
	        url: 	'assets/hris.php/core_hrisFixer.php',
	        data:{ 	master_key:"EmploymentStatus" },
	        success: function(data) {
	        	// alert(data)
                // console.log(data);
	        	$('#EmploymentStatus').empty();
                $('#EmploymentStatus').append(data);
                // ErrorTimer = 0;
	        }
	    });

	}


	function EmploymentDesignation(){

		$.ajax({
	        type: 	'POST',
	        url: 	'assets/hris.php/core_hrisFixer.php',
	        data:{ 	master_key:"EmploymentDesignation" },
	        success: function(data) {
	        	// alert(data)
                // console.log(data);
	        	$('#EmploymentDesignation').empty();
                $('#EmploymentDesignation').append(data);
                ErrorTimer = 0;
	        }
	    });

	}


});