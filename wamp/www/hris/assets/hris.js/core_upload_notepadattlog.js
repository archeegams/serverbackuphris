$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });

	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	if(ErrorTimer == 3){
	    	$('#idErrorModal').modal('hide');
	    }
   	}

   	showtimekeepingperiodcoverLatest();

   	function showtimekeepingperiodcoverLatest(){
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"showtimekeepingperiodcoverLatest", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var data = data.split("*+*+*");
                $('#showtimekeepingperiodcoverLatest').html('" Please upload bat file • dat file • txt file to avoid error! "'+'<br/>'+
                									'PERIOD COVER : <span class="badge bg-success">'+data[0]+
                									'</span> • <span class="badge bg-success">'+data[1]+ '</span>');
	        }
	    });

	}

	$('#file').change(function() {

		ErrorTimer 	= 0;
        var name 	= document.getElementById("file").files[0].name;
        var form_data = new FormData();
        var ext 	= name.split('.').pop().toLowerCase();
        if(jQuery.inArray(ext, ['bat','dat','txt']) == -1){
          	$('#idErrorModal').modal('show');
          	$('#file').val('');
        }

    });

	$('#upload_notepadattlog').on('click',function(){
		
		var getFileName = $('#file').val();

		if(getFileName === ""){

			ErrorTimer = 0;
			$('#idErrorModal').modal('show');

		}else{

			$('#idConfirmation').modal('show');

		}

	});

	$('#idConfirmAttlog').on('click',function(){
		
		$('#idConfirmation').modal('hide');
		$('#dataloadingTitle').html("Please Wait!");
		$('#dataloading').modal('show');
		var name 		= document.getElementById("file").files[0].name;
        var form_data 	= new FormData();
        var oFReader 	= new FileReader();
        oFReader.readAsDataURL(document.getElementById("file").files[0]);
        var f = document.getElementById("file").files[0];
        var fsize = f.size||f.fileSize;
        if(fsize > 50000000000000){
            alert("Biometric Attlog File Size is Very Big!");
        }else{
            form_data.append("file", document.getElementById('file').files[0]);
            $.ajax({
                url: 	"../assets/hris.php/core_upload_notepadattlog.php",
                method: "POST",
                data: form_data,
                contentType: false,
                cache: false,
                processData: false,   
                success:function(data){
                	// alert(data);
                    $('#dataloadingTitle').html(data);
		        	setTimeout(() => { $('#dataloading').modal('hide'); }, 1000);

                }
            });
        }

	});

});