$(document).ready(function(){

    // $(document).bind("contextmenu",function(e){
    //     return false;
    // });

    var ErrorTimer = setInterval(timerIncrement, 1000);
    function timerIncrement(){
        ErrorTimer++;
        console.log(ErrorTimer);
        if(ErrorTimer == 3){
            $('#modalerrorhandler').modal('hide');
            $('#dataloading').modal('hide');
        }
    }

    listofmasterfileYearsplusonetransfer();
    listofmasterfileMonthsplusonetransfer();
    selectlistofmasterfilecompanyonly();
    selectlistofmasterfilecompanyonlyfirstresult();


    function listofmasterfileYearsplusonetransfer(){

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_masterfileQuery.php',
            data:{  master_key:"listofmasterfileYearsplusonetransfer" },
            success: function(data) {
                $('#listofmasterfileYearsplusonetransfer').empty();
                $('#listofmasterfileYearsplusonetransfer').append(data);
            }
        });

    }

    $('#listofmasterfileYearsplusonetransfer').change(function(){

        var idTodayYear = $('#listofmasterfileYearsplusonetransfer').val();
        $('#idTodayYear').html(idTodayYear);
        listofmasterfileMonthsplusonetransfer();

    });


    function listofmasterfileMonthsplusonetransfer(){

        var bmhcompID   = $('#bmhcompID').html();
        var idTodayYear = $('#listofmasterfileYearsplusonetransfer').val();
        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_masterfileQuery.php',
            data:{  master_key:"listofmasterfileMonthsplusonetransfer", idTodayYear:idTodayYear },
            success: function(data) {
                var data = data.split('*+*+*');
                $('#listofmasterfileMonthsplusonetransfer').empty();
                $('#listofmasterfileMonthsplusonetransfer').append(data[0]);
                $('#idTodayMonth').html(data[1]);
                if(bmhcompID != 0){
                    listofmasterfileapprovedbudgetallocation();
                }
            }
        });

    }

    $('#listofmasterfileMonthsplusonetransfer').change(function(){

        var idTodayMonth = $('#listofmasterfileMonthsplusonetransfer').val();
        $('#idTodayMonth').html(idTodayMonth);
        listofmasterfileapprovedbudgetallocation();

    });

    function selectlistofmasterfilecompanyonlyfirstresult(){

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_masterfileQuery.php',
            data:   { master_key: "selectlistofmasterfilecompanyonlyfirstresult" },
            success: function(data){
                // alert(data);
                // console.log(data);
                $('#bmhcompID').html(data);
                listofmasterfileapprovedbudgetallocation();
            }
        });

    }

    function selectlistofmasterfilecompanyonly(){

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_masterfileQuery.php',
            data:   { master_key: "selectlistofmasterfilecompanyonly" },
            success: function(data){
                // alert(data);
                // console.log(data);
                $('#bmh_compID').empty();
                $('#bmh_compID').append(data);
                // selectlistofmasterfilecompanyonlyfirstresult();
            }
        });

    }

    function idmonthlybudgetdetails(){

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_transferOverview.php',
            data:   { master_key: "idmonthlybudgetdetails" },
            success: function(data){
                // alert(data);
                // console.log(data);
                $('#idmonthlybudgetdetails').html('Month : '+data);
            }
        });

    }

    $('#bmh_compID').on('change',function(){

        var snbx_compID = $('#bmh_compID').children(":selected").attr("id");
        var arrData = snbx_compID.split('*+*+*');
        $('#bmhcompID').html(arrData[0]);
        $('#bmhcompIDCutoff').html(arrData[1]);
        listofmasterfileapprovedbudgetallocation();

    });


    function listofmasterfileapprovedbudgetallocation(){

        var companyName = $('#bmh_compID').val();
        var bmh_compID  = $('#bmhcompID').html();
        var bmh_year    = $('#idTodayYear').html();
        var bmh_month   = $('#idTodayMonth').html();

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_transferOverview.php',
            data:   { master_key: "listofmasterfileapprovedbudgetallocation", bmh_compID:bmh_compID, bmh_year:bmh_year, bmh_month:bmh_month, 
                    companyName:companyName},
            success: function(data){
                // alert(data);
                // console.log(data);
                var arrData = data.split('#*#*#');
                $('#listofmasterfileapprovedbudgetallocation').empty();
                $('#listofmasterfileapprovedbudgetallocation').append(arrData[0]);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                $('#totalapprovedallocation').html(arrData[1]);
                ErrorTimer = 0;

            }

        });

    }


    $('#listofmasterfileapprovedbudgetallocation').on('click','a',function(){

        var mbudgetInfo     = $(this).attr('id').split('*+*+*');
        var mbudgetKey      = mbudgetInfo[0];
        var bmh_id          = mbudgetInfo[1];
        var bmh_monthName   = mbudgetInfo[2];
        var bmh_year        = mbudgetInfo[3];
        var bmh_branchID    = mbudgetInfo[4];
        var bmh_compID      = mbudgetInfo[5];
        var bmh_depID       = mbudgetInfo[6];
        var bmh_status      = mbudgetInfo[7];
        var bmh_monthNum    = mbudgetInfo[8];
        var employeeName    = mbudgetInfo[9];
        var bmh_position    = mbudgetInfo[10];
        var bmh_modifiedBy  = mbudgetInfo[11];
        var totalallocation = mbudgetInfo[12];
        var budgetcreated   = mbudgetInfo[13];

        if(mbudgetKey === "changemaker"){
            
            $('#idmodalactivitychangeofmakerTitle').html("Change of Custodian Maker");
            $('#idmodalactivitychangeofmakerID').html(bmh_id);
            $('#idmodalactivitychangeofmakerEmpID').html(bmh_modifiedBy);
            $('#idmodalactivitychangeofmakersearch').val(employeeName);
            $('#idmodalactivitychangeofmakeroldName').html(employeeName);
            $('#idmodalactivitychangeofmakeroldID').html(bmh_modifiedBy);
            $('#idmodalactivitychangeofmaker').modal('show');

        }
            
    });


    $('#modalbudgetunpostedEvent').on('click',function(){

        var bmh_id = $('#modalbudgetunpostedID').html();
        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_transferOverview.php',
            data:   { master_key: "modalbudgetunpostedEvent", bmh_id:bmh_id },
            success: function(data){
                // alert(data);
                // console.log(data);
                if(data === "altered"){

                    $('#dataloadingTitle').html('Successfully Unposted Budget');
                    $('#dataloading').modal('show');
                    listofmasterfileapprovedbudgetallocation();
                    $('#modalbudgetunposted').modal('hide');

                }else{

                    $('#modalerrorhandlermessage').html('Data-Relation : Unknown Posted Transaction!');
                    $('#modalerrorhandler').modal('show');
                    ErrorTimer = 0;

                }
            }
        });
            
    });

    // getchange of approval here activity ---------------->

    function listofmasterfileactivitychangeofmaker(){
        
        var idmodalactivitychangeofmakersearch = $('#idmodalactivitychangeofmakersearch').val();
        var x = document.getElementById("idmodalactivitychangeofmakersearchdivision");

        if(idmodalactivitychangeofmakersearch === ""){

            $('#listofmasterfileactivitychangeofmaker').empty();
            x.style.display = "none";
            $('#idmodalactivitychangeofmakerEmpID').html('0');

        }else{

            $.ajax({
                type:   'POST',
                url:    '../assets/hris.php/core_budget_transferOverview.php',
                data:{  master_key:"listofmasterfileactivitychangeofmaker", searchEmployeeVal:idmodalactivitychangeofmakersearch},
                success: function(data) {
                    // alert(data);
                    // console.log(data);
                    if(data == 0){
                        $('#listofmasterfileactivitychangeofmaker').empty();
                        x.style.display = "none";
                        $('#idmodalactivitychangeofmakerEmpID').html('0');
                    }else{
                        x.style.display = "block";
                        $('#listofmasterfileactivitychangeofmaker').empty();
                        $('#listofmasterfileactivitychangeofmaker').append(data);
                    }
                    
                }
            });

        }   

    }

    $('#idmodalactivitychangeofmakersearch').on('input', function() {

        listofmasterfileactivitychangeofmaker();

    });

    $('#listofmasterfileactivitychangeofmaker').on('click','a',function(){

        var idInterviewInfo = $(this).attr('id');
        var idInterview     = idInterviewInfo.split("*+*+*");
        var idKey           = idInterview[0];
        var idEmpID         = idInterview[1];
        var idEmpName       = idInterview[2];
        var DesignationName = idInterview[3];
        var DesignationID   = idInterview[4];
        var oldEmpName      = $('#idmodalactivitychangeofmakeroldName').html();
        $('#idmodalactivitychangeofmakersearch').val(idEmpName);
        $('#idmodalactivitychangeofmakerEmpID').html(idEmpID);
        $('#idmodalactivitychangeofmakerName').html("Previous Maker : "+oldEmpName);
        var x = document.getElementById("idmodalactivitychangeofmakersearchdivision");
        x.style.display = "none";
       
    });

    $('#idmodalactivitychangeofmakerSave').on('click', function(){

        var bmh_id      = $('#idmodalactivitychangeofmakerID').html();
        var createdID   = $('#idmodalactivitychangeofmakeroldID').html();
        var createdName = $('#idmodalactivitychangeofmakeroldName').html();
        var modifiedID  = $('#idmodalactivitychangeofmakerEmpID').html();
        var modifiedName = $('#idmodalactivitychangeofmakersearch').val();

        if(createdID == modifiedID){

            $('#modalerrorhandlermessage').html("Data-Relation : please select new maker to change!");
            $('#modalerrorhandler').modal('show');
            ErrorTimer = 0;

        }else{

            if(modifiedID == 0 || modifiedID == null){

                $('#modalerrorhandlermessage').html("Data-Relation : please select new maker to change!");
                $('#modalerrorhandler').modal('show');
                ErrorTimer = 0;

            }else{

                $('#idmodalactivitychangeofmakerConfirmationTitle').html("Changer of Custodian, <br/>Previous "+
                                                                createdName+', <br/>New Maker : '+modifiedName);
                $('#idmodalactivitychangeofmakerConfirmation').modal('show');

            }

        }

            

    });

    $('#idmodalactivitychangeofmakerConfirmationEvent').on('click', function(){

        var bmh_id      = $('#idmodalactivitychangeofmakerID').html();
        var createdID   = $('#idmodalactivitychangeofmakeroldID').html();
        var createdName = $('#idmodalactivitychangeofmakeroldName').html();
        var modifiedID  = $('#idmodalactivitychangeofmakerEmpID').html();
        var modifiedName = $('#idmodalactivitychangeofmakersearch').val();

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_transferOverview.php',
            data:   { master_key: "idmodalactivitychangeofmakerConfirmationEvent", bmh_id:bmh_id, createdID:createdID, createdName:createdName, 
                    modifiedID:modifiedID, modifiedName:modifiedName, },
            success: function(data){
                // alert(data);
                // console.log(data);
                $('#idmodalactivitychangeofmakerConfirmation').modal('hide');
                if(data === "success"){

                    $('#dataloadingTitle').html('Successfully Change Budget Maker');
                    $('#dataloading').modal('show');
                    $('#idmodalactivitychangeofmaker').modal('hide');
                    listofmasterfileapprovedbudgetallocation();

                }else if(data === "duplicate"){

                    $('#modalerrorhandlermessage').html('Data-Relation : Duplicate not allowed!');
                    $('#modalerrorhandler').modal('show');
                    ErrorTimer = 0;

                }else if(data === "altered"){

                    $('#dataloadingTitle').html('Successfully Altered Budget Maker');
                    $('#dataloading').modal('show');
                    $('#idmodalactivitychangeofmaker').modal('hide');
                    listofmasterfileapprovedbudgetallocation();

                }

            }

        });
        
    });



});