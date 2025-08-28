$(document).ready(function(){

	$(document).bind("contextmenu",function(e){
        return false;
   	});

	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	if(ErrorTimer == 2){
	    	$('#idErrorModal').modal('hide');
	    }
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
		$('#loadingTitle').html("Please Wait!");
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

                    $('#loadingTitle').html(data);
		        	setTimeout(() => { $('#dataloading').modal('hide'); }, 1000);

                }
            });
        }

	});

});