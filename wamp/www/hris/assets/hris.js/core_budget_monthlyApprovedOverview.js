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
            $('#confirmedLock').modal('hide');
            $('#modalerrorhandlerImage').modal('hide');
        }else if(ErrorTimer == 7703){
            window.close();
        }
    }

    $('#dataloading').modal('show');
    $('#dataloadingTitle').html('Please Wait!');
    listofmasterfileapprovedbudget();
    listofpaymentcategory();

    function listofmasterfileapprovedbudget(){

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyApprovedOverview.php',
            data:{  master_key:"listofmasterfileapprovedbudget", },
            success: function(data) {
                // alert(data);
                // console.log(data);
                var arrData = data.split('*+*+*');
                $('#listofmasterfileapprovedbudget tbody').empty();
                $('#listofmasterfileapprovedbudget tbody').append(arrData[0]);
                $('#totalallocation').html('BAL : '+arrData[1]);
                $('#oaremaingcontingency').html(arrData[2]);
                $('#brfibmaID').html(arrData[3]);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                ErrorTimer = 0;
            }
        });

    }


    function listofpaymentcategory(){

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_masterfileQuery.php',
            data:{  master_key:"idTransactionList", },
            success: function(data) {
                // alert(data);
                // console.log(data);
                // var arrData = data.split('*+*+*');
                $('#brfh_mbyID').empty();
                $('#brfh_mbyID').append(data);
            }
        });

    }


    $('#listofmasterfileapprovedbudget').on('click','a',function(){

        var arrBudget       = $(this).attr('id').split("*#*#*");
        var budgetKey       = arrBudget[0];
        var budgetID        = arrBudget[1];
        var budgetDesc      = arrBudget[2];
        var budgetAmount    = arrBudget[3];
        var budgetRFBudget  = arrBudget[4];
        var budgetPayment   = arrBudget[5];
        var rfheaderID      = arrBudget[6];
        var budgetRBalance  = arrBudget[7];

        if(budgetKey === "multiplerequestForm"){

            $('#requestformaction').html("oneistomany");
            $('#modalerrorhandlermessage').html("Data-Relation : Sorry Multiple Request Form is not available at this moment!");
            $('#modalerrorhandler').modal('show');
            ErrorTimer = -1;

        }

    });

    $('#listofmasterfileapprovedbudget').on('click','button',function(){

        var threedaysDate   = $('#threedaysDate').html();
        var arrBudget       = $(this).attr('id').split("*#*#*");
        var budgetKey       = arrBudget[0];
        var budgetID        = arrBudget[1];
        var budgetDesc      = arrBudget[2];
        var budgetAmount    = arrBudget[3];
        var budgetRFBudget  = arrBudget[4];
        var budgetPayment   = arrBudget[5];
        var rfheaderID      = arrBudget[6];
        var budgetRBalance  = arrBudget[7];

        if(budgetKey === "requestForm"){
            
            if(rfheaderID == 0 && budgetRBalance < 1){

                $('#modalerrorhandlermessage').html("Data-Relation : Sorry Insufficient Allocation Amount, Balance : "+budgetRBalance);
                $('#modalerrorhandler').modal('show');
                ErrorTimer = 0;

            }else{

                const now       = new Date();
                const hours     = String(now.getHours()).padStart(2, '0');
                const minutes   = String(now.getMinutes()).padStart(2, '0');
                const seconds   = String(now.getSeconds()).padStart(2, '0');
                const currentTime   = `${hours}:${minutes}:${seconds}`;
                const trapTime  = "16:00:00";

                const today = new Date().toDateString();
                const date1 = new Date(`${today} ${currentTime}`);
                const date2 = new Date(`${today} ${trapTime}`);

                if(date1 <= date2) {

                    $('#brfh_bmaID').html(budgetID);
                    $('#brfh_mbyID').val(budgetPayment);
                    $('#totalrfallocation').html(budgetRFBudget);
                    $('#ta_periodStart').val(threedaysDate);

                    if(rfheaderID != 0){

                        $.ajax({
                            type:   'POST',
                            url:    '../assets/hris.php/core_budget_monthlyApprovedOverview.php',
                            data:   { master_key: "requestforrfheaderdetails", rfheaderID:rfheaderID, budgetPayment:budgetPayment },
                            success: function(data){
                                // alert(data);
                                // console.log(data);
                                var arrData = data.split('*+*+*');
                                $('#brfh_id').html(arrData[0]);
                                $('#ta_periodStart').val(arrData[1])
                                $('#brfh_purpose').val(arrData[2]);
                                $('#brfh_supplier').val(arrData[3]);
                                $('#brfh_supplieraddress').val(arrData[4]);
                                $('#brfh_mbyID').val(arrData[5]);
                                trapforappointmentDate();
                            }
                        });

                    }else{

                        $('#brfh_id').html('0');
                        $('#brfh_purpose').val('');
                        $('#brfh_supplier').val('');
                        $('#brfh_supplieraddress').val('');

                    }

                    $('#requestformaction').html("oneistoone");
                    $('#rfcategory').html("indi");
                    $('#modalindirequestformTitle').html('RF for '+budgetDesc);
                    $('#tmodalindirequestformTitle').html(budgetDesc);
                    $('#modalindirequestform').modal('show');

                }else{

                    $('#modalerrorhandlermessage').html("Data-Relation : Sorry, we can't process your request right now —"+" "+
                                                "the request form submission deadline has already passed");
                    $('#modalerrorhandler').modal('show');
                    ErrorTimer = 0;

                }

            }

        }else if(budgetKey === "disapprovedRF"){

            $('#modalerrorhandlermessage').html('Data-Relation : Disapproved Allocation is not allowed to RF!');
            $('#modalerrorhandler').modal('show');
            ErrorTimer = 0;

        }else if(budgetKey === "detailsofrequestForm"){

            $('#modalindirequestformdetailsID').html(budgetID);
            $('#modalindirequestformdetailsTitle').html(budgetDesc);
            listofrequestformdetails();
            $('#modalindirequestformdetails').modal('show');


        }

    });

    function listofrequestformdetails(){

        var brfi_bmaID  = $('#modalindirequestformdetailsID').html();

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyApprovedOverview.php',
            data:{  master_key:"listofrequestformdetails", brfi_bmaID:brfi_bmaID },
            success: function(data) {
                // alert(data);
                // console.log(data);
                // var arrData = data.split('*+*+*');
                $('#listofrequestformdetails').empty();
                $('#listofrequestformdetails').append(data);
                // $('#tremainingcontingency').html(arrData[1]);
                // $('#conbrfi_unitprice').val(arrData[1]);
                // $('#countrfcontingency').html(arrData[2]);
            }
        });

    }


    $('#modalindirequestformSave').on('click', function(){

        var brfh_id             = $('#brfh_id').html();
        var brfh_mbyID          = $('#brfh_mbyID').children(":selected").attr("id");
        var brfh_purpose        = $('#brfh_purpose').val();
        var brfh_supplier       = $('#brfh_supplier').val();
        var pdTempStart         = new Date($('#ta_periodStart').val());
        var getmonthStart       = pdTempStart.getMonth() + 1;
        var brfh_appointment    = pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();
        var brfh_supplieraddress = $('#brfh_supplieraddress').val();
        var rfdescription       = $('#tmodalindirequestformTitle').html();
        var brfh_bmaID          = $('#brfh_bmaID').html();

        if(brfh_mbyID == 0 || brfh_mbyID == null || brfh_mbyID == '' || brfh_purpose === '' || brfh_purpose == 0 || 
            brfh_supplier === '' || brfh_supplier == null || brfh_appointment == null || brfh_appointment == 0 || 
                brfh_appointment === "" || brfh_bmaID == null || brfh_bmaID == 0){

            $('#modalerrorhandlermessage').html("Data-Relation : please complete the details");
            $('#modalerrorhandler').modal('show');
            ErrorTimer = 0;

        }else{

            $('#modalindirequestformConfirmationTitle').html("New RF : "+rfdescription + " is Ready!");
            $('#modalindirequestformConfirmation').modal('show');

        }


    });

    $('#modalindirequestformConfirmationEvent').on('click', function(){

        const now       = new Date();
        const hours     = String(now.getHours()).padStart(2, '0');
        const minutes   = String(now.getMinutes()).padStart(2, '0');
        const seconds   = String(now.getSeconds()).padStart(2, '0');
        const currentTime   = `${hours}:${minutes}:${seconds}`;
        const trapTime  = "16:00:00";

        const today = new Date().toDateString();
        const date1 = new Date(`${today} ${currentTime}`);
        const date2 = new Date(`${today} ${trapTime}`);

        if(date1 <= date2) {

            var brfh_id             = $('#brfh_id').html();
            var brfh_mbyID          = $('#brfh_mbyID').children(":selected").attr("id");
            var brfh_purpose        = $('#brfh_purpose').val();
            var brfh_supplier       = $('#brfh_supplier').val();
            var pdTempStart         = new Date($('#ta_periodStart').val());
            var getmonthStart       = pdTempStart.getMonth() + 1;
            var brfh_appointment    = pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();
            var brfh_supplieraddress = $('#brfh_supplieraddress').val();
            var rfdescription       = $('#tmodalindirequestformTitle').html();
            var brfh_bmaID          = $('#brfh_bmaID').html();
            var trfheaderdecription = $('#tmodalindirequestformTitle').html();
            var requestformaction   = $('#requestformaction').html();

            $.ajax({
                type:   'POST',
                url:    '../assets/hris.php/core_budget_monthlyApprovedOverview.php',
                data:   { master_key: "modalindirequestformConfirmationEvent", brfh_id:brfh_id, brfh_mbyID:brfh_mbyID, 
                        brfh_purpose:brfh_purpose, brfh_supplier:brfh_supplier, brfh_appointment:brfh_appointment, 
                        brfh_supplieraddress:brfh_supplieraddress, brfh_bmaID:brfh_bmaID, requestformaction:requestformaction },
                success: function(data){
                    // alert(data);
                    // console.log(data);
                    $('#trfheaderdecription').html(trfheaderdecription);
                    $('#modalindirequestformConfirmation').modal('hide');
                    var arrData = data.split('*+*+*');
                    $('#brfh_id').html(arrData[1]);
                    if(arrData[0] === "success"){

                        $('#dataloadingTitle').html('Successfully Created RF Header');
                        $('#dataloading').modal('show');
                        $('#modalindirequestform').modal('hide');

                        if(requestformaction === "oneistoone"){

                            listofrfheaderinformations();
                            listofrequestiteminformation();
                            listofmasterfileindicontigency();
                            var approvedBudgetdivision = document.getElementById("approvedBudgetdivision");
                                approvedBudgetdivision.className = "col-lg-7";
                            var requestFormdivision = document.getElementById("requestFormdivision");
                                requestFormdivision.style.display = "block";
                                // listofrequestformattachment();

                        }else if(requestformaction === "oneistomany"){

                            listofrfheaderinformations();
                            listofrequestiteminformation();
                            listofmasterfileindicontigency();
                            var approvedBudgetdivision = document.getElementById("approvedBudgetdivision");
                                approvedBudgetdivision.className = "col-lg-7";
                            var requestFormdivision = document.getElementById("requestFormdivision");
                                requestFormdivision.style.display = "block";
                                // listofrequestformattachment();

                        }
                        

                    }else if(arrData[0] === "duplicate"){

                        $('#modalerrorhandlermessage').html('Data-Relation : duplicate are not allowed');
                        $('#modalerrorhandler').modal('show');
                        listofrequestiteminformation();
                        listofmasterfileindicontigency();

                    }else if(arrData[0] === "altered"){

                        $('#dataloadingTitle').html('Successfully Altered RF Header');
                        $('#dataloading').modal('show');
                        $('#modalindirequestform').modal('hide');

                        if(requestformaction === "oneistoone"){

                            listofrfheaderinformations();
                            listofrequestiteminformation();
                            listofmasterfileindicontigency();
                            var approvedBudgetdivision = document.getElementById("approvedBudgetdivision");
                                approvedBudgetdivision.className = "col-lg-7";
                            var requestFormdivision = document.getElementById("requestFormdivision");
                                requestFormdivision.style.display = "block";
                                listofrequestformattachment();

                        }else if(requestformaction === "oneistomany"){

                            listofrfheaderinformations();
                            listofrequestiteminformation();
                            listofmasterfileindicontigency();
                            var approvedBudgetdivision = document.getElementById("approvedBudgetdivision");
                                approvedBudgetdivision.className = "col-lg-7";
                            var requestFormdivision = document.getElementById("requestFormdivision");
                                requestFormdivision.style.display = "block";
                                listofrequestformattachment();
                        }
                            
                        // ErrorTimer = 0;
                        

                    }

                }

            });

        }else{

            $('#modalerrorhandlermessage').html("Data-Relation : Sorry, we can't process your request right now —"+" "+
                                        "the request form submission deadline has already passed");
            $('#modalerrorhandler').modal('show');
            ErrorTimer = 0;

        }
        
    });


    function listofrfheaderinformations(){

        var rfheaderID = $('#brfh_id').html();
        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyApprovedOverview.php',
            data:{  master_key:"listofrfheaderinformations", rfheaderID:rfheaderID },
            success: function(data) {
                // alert(data);
                // console.log(data);
                var arrData = data.split('*+*+*');
                $('#requestFNumber').html('#'+arrData[0]);
                // $('#ta_periodStart').val(arrData[1])
                $('#tpurposed').html(arrData[2]+', Date Needed : '+arrData[1]);
                $('#supplierName').html(arrData[3]);
                $('#supplierAddress').html(arrData[4]);
                $('#billingpayment').html(arrData[5]);
                $('#requestFDate').html(arrData[6]);
            }
        });

    }

    $('#ta_periodStart').change(function(){

        trapforappointmentDate();

    });

    function trapforappointmentDate() {

        var ta_periodStart  = $('#ta_periodStart').val();
        var appointmentDate = new Date(ta_periodStart);

        var latestDate      = $('#latestDate').html();
        var currentDate     = new Date(latestDate);

        var threedaysDate   = $('#threedaysDate').html();

        var ldayofthemonth  = $('#ldayofthemonth').html();
        var endmonthDate    = new Date(ldayofthemonth);

        var InicurrentDate  = $('#datetodayformat').html();
        // alert(appointmentDate+' '+currentDate+' '+threedaysDate);
        if(appointmentDate < currentDate){
            
            $('#modalerrorhandlermessage').html('Data-Relation : Error, Current Date : '+currentDate);
            $('#modalerrorhandler').modal('show');
            $('#ta_periodStart').val(threedaysDate);
            ErrorTimer = -1;

        }else if(appointmentDate > endmonthDate){
            
            $('#modalerrorhandlermessage').html('Data-Relation : Error, End Date of the Month : '+ldayofthemonth);
            $('#modalerrorhandler').modal('show');
            $('#ta_periodStart').val(ldayofthemonth);
            ErrorTimer = -1;

        }

    }

    $('#idNewRFContigency').on('click',function(){

        var bma_id      = $('#bma_id').html();
        var brfh_id     = $('#brfh_id').html();
        var brfh_status = $('#brfh_status').html();
        var rfcategory  = $('#rfcategory').html();
        var rfparticular    = $('#trfheaderdecription').html();
        var remainbalance   = $('#tremainingcontingency').html();

        var brfibmaID   = $('#brfibmaID').html();
        var brfh_bmaID  = $('#brfh_bmaID').html();

        var countrfcontingency      = $('#countrfcontingency').html();
        var tremainingcontingency   = $('#tremainingcontingency').html();

        var rfitemcounter   = $('#rfitemcounter').html();


        if(rfitemcounter == 0){

            $('#modalerrorhandlermessage').html("Data-Relation : Sorry, before utilizing the contingency, please add a new request item.");
            $('#modalerrorhandler').modal('show');
            ErrorTimer = -1;

        }else {

            if(countrfcontingency == 0){

                if(tremainingcontingency == 0){

                    $('#modalerrorhandlermessage').html("Data-Relation : Sorry Insufficient Contingency Amount!<br/>Balance : "+tremainingcontingency);
                    $('#modalerrorhandler').modal('show');
                    ErrorTimer = -1;

                }else{

                    if(brfibmaID === brfh_bmaID){

                        $('#modalerrorhandlermessage').html("Data-Relation : Sorry this transaction is not available!");
                        $('#modalerrorhandler').modal('show');
                        ErrorTimer = 0;

                    }else{

                        $('#conbrfi_oldtotal').html('0');
                        $('#conbrfi_id').html('0');
                        $('#conbrfi_quantity').val('1');
                        $('#conbrfi_total').val('0.00');
                        if(rfcategory === "indi"){
                            $('#conbrfi_particular').val(rfparticular);
                            $('#conbrfi_unitprice').val(remainbalance);
                            gettotalContingencyAmount();
                        }else{
                            $('#conbrfi_particular').val('');
                            $('#conbrfi_unitprice').val('');
                        }

                        $('#modalindirequestnewItemContingencyTitle').html("Another Item via Contingency");
                        $('#modalindirequestnewItemContingency').modal('show');

                    }
                        
                }

            }else{

                $('#modalerrorhandlermessage').html("Data-Relation : Apologies, the contingency is only valid for a single transaction.");
                $('#modalerrorhandler').modal('show');
                ErrorTimer = -1;

            }

        }
            
    });

    $('#modalindirequestnewItemContingencySave').on('click', function(){

        var brfi_id         = $('#conbrfi_id').html();
        var brfi_particular = $('#conbrfi_particular').val();
        var brfi_units      = $('#conbrfi_units').val();
        var brfi_quantity   = $('#conbrfi_quantity').val();
        var brfi_unitprice  = $('#conbrfi_unitprice').val();
        var brfi_total      = $('#conbrfi_total').val();

        var trbalance       = $('#tremainingcontingency').html();
        var brfi_oldtotal   = $('#conbrfi_oldtotal').html();

        var getrBalance     = parseFloat(trbalance) + parseFloat(brfi_oldtotal);
        // var remainingBalance   = $('#remainingBalance').html();

        if(brfi_particular === "" || brfi_quantity == 0 || brfi_quantity == null || brfi_unitprice == 0 || brfi_unitprice == null){

            $('#modalerrorhandlermessage').html('Data-Relation : please complete the details');
            $('#modalerrorhandler').modal('show');
            ErrorTimer = 0;

        }else if(parseFloat(getrBalance) < parseFloat(brfi_total)){

            $('#modalerrorhandlermessage').html('Data-Relation : Sorry, Insufficient Budget Allocation! Remaining Balance : '+
                                        parseFloat(getrBalance).toFixed(2));
            $('#modalerrorhandler').modal('show');
            ErrorTimer = 0;

        }else{

            $('#modalrequestformnewItemContingencyConfirmationTitle').html('Contingency : '+brfi_particular+', a total of '+brfi_total);
            $('#modalrequestformnewItemContingencyConfirmation').modal('show');

        }

    });


    $('#modalrequestformnewItemContingencyConfirmationEvent').on('click',function(){

        var brfi_id         = $('#conbrfi_id').html();
        var brfh_id         = $('#brfh_id').html();
        var brfh_bmaID      = $('#brfibmaID').html();
        var brfi_particular = $('#conbrfi_particular').val();
        var brfi_quantity   = $('#conbrfi_quantity').val();
        var brfi_units      = $('#conbrfi_units').val();
        var brfi_unitprice  = $('#conbrfi_unitprice').val();
        var brfi_total      = $('#conbrfi_total').val();
        var brfi_traptype   = "contingency";

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyApprovedOverview.php',
            data:   { master_key: "modalrequestformnewItemConfirmationEvent", brfi_id:brfi_id, brfh_id:brfh_id, brfi_particular:brfi_particular, 
                    brfi_quantity:brfi_quantity, brfi_units:brfi_units, brfi_unitprice:brfi_unitprice, brfh_bmaID:brfh_bmaID, 
                    brfi_traptype:brfi_traptype },
            success: function(data){
                // alert(data);
                // console.log(data);
                $('#modalrequestformnewItemContingencyConfirmation').modal('hide');
                if(data === "success"){

                    $('#dataloadingTitle').html('Successfully Added Contingency Item');
                    $('#dataloading').modal('show');
                    $('#conbrfi_id').html('0');
                    $('#conbrfi_particular').val('');
                    $('#conbrfi_unitprice').val('');
                    $('#conbrfi_quantity').val('1');
                    $('#conbrfi_total').val('0.00');
                    listofmasterfileindicontigency();
                    listofmasterfileapprovedbudget();
                    listofrequestiteminformation();
                    gettotalContingencyAmount();
                    $('#modalindirequestnewItemContingency').modal('hide');

                }else if(data === "duplicate"){

                    $('#modalerrorhandlermessage').html('Data-Relation : Duplicate not allowed!');
                    $('#modalerrorhandler').modal('show');
                    ErrorTimer = 0;

                }else if(data === "altered"){

                    $('#dataloadingTitle').html('Successfully Altered Contingency Item');
                    $('#dataloading').modal('show');
                    $('#modalindirequestnewItemContingency').modal('hide');
                    listofmasterfileapprovedbudget();
                    listofrequestiteminformation();
                    listofmasterfileindicontigency();

                }

            }

        });
            
    });

    function gettotalContingencyAmount() {

        var brfi_quantity   = $('#conbrfi_quantity').val();
        var brfi_unitprice  = $('#conbrfi_unitprice').val();
        var brfi_total      = brfi_quantity * brfi_unitprice;
        brfi_total = parseFloat(brfi_total).toFixed(2);
        $('#conbrfi_total').val(brfi_total);
    }

    $('#conbrfi_quantity').on('input',function(){

        gettotalContingencyAmount();

    });

    $('#conbrfi_unitprice').on('input',function(){

        gettotalContingencyAmount();

    });


    $('#idNewRFitem').on('click',function(){

        var bma_id      = $('#bma_id').html();
        var brfh_id     = $('#brfh_id').html();
        var brfh_status = $('#brfh_status').html();
        var rfcategory  = $('#rfcategory').html();
        var rfparticular    = $('#trfheaderdecription').html();
        var remainbalance   = $('#tremainingBalance').html();

        if(bma_id == 0){

            $('#modalerrorhandlermessage').html('Data-Relation : Please select Request Form to entry new item request!');
            $('#modalerrorhandler').modal('show');
            ErrorTimer = 0;

        }else if(remainbalance <= 0){

            $('#modalerrorhandlermessage').html("Data-Relation : Sorry Insufficient Allocation Amount, "+remainbalance);
            $('#modalerrorhandler').modal('show');
            ErrorTimer = 0;

        }else{

            $('#brfi_oldtotal').html('0');
            $('#brfi_id').html('0');
            $('#brfi_quantity').val('1');
            $('#brfi_total').val('0.00');
            if(rfcategory === "indi"){
                $('#brfi_particular').val(rfparticular);
                $('#brfi_unitprice').val(remainbalance);
                gettotalRFAmount();
            }else{
                $('#brfi_particular').val('');
                $('#brfi_unitprice').val('');
            }

            $('#modalindirequestnewItemTitle').html("New Request Item Information");
            $('#modalindirequestnewItem').modal('show');

        }
            
    });


    $('#modalindirequestnewItemSave').on('click', function(){

        var brfi_id         = $('#brfi_id').html();
        var brfi_particular = $('#brfi_particular').val();
        var brfi_units      = $('#brfi_units').val();
        var brfi_quantity   = $('#brfi_quantity').val();
        var brfi_unitprice  = $('#brfi_unitprice').val();
        var brfi_total      = $('#brfi_total').val();

        var trbalance       = $('#tremainingBalance').html();
        var brfi_oldtotal   = $('#brfi_oldtotal').html();

        var getrBalance     = parseFloat(trbalance) + parseFloat(brfi_oldtotal);
        // var remainingBalance   = $('#remainingBalance').html();

        if(brfi_particular === "" || brfi_quantity == 0 || brfi_quantity == null || brfi_unitprice == 0 || brfi_unitprice == null){

            $('#modalerrorhandlermessage').html('Data-Relation : please complete the details');
            $('#modalerrorhandler').modal('show');
            ErrorTimer = 0;

        }else if(parseFloat(getrBalance) < parseFloat(brfi_total)){

            $('#modalerrorhandlermessage').html('Data-Relation : Sorry, Insufficient Budget Allocation! Remaining Balance : '+
                                        parseFloat(getrBalance).toFixed(2));
            $('#modalerrorhandler').modal('show');
            ErrorTimer = 0;

        }else{

            $('#modalrequestformnewItemConfirmationTitle').html(brfi_particular+', a total of '+brfi_total);
            $('#modalrequestformnewItemConfirmation').modal('show');

        }

    });


    $('#modalrequestformnewItemConfirmationEvent').on('click',function(){

        var brfi_id         = $('#brfi_id').html();
        var brfh_id         = $('#brfh_id').html();
        var brfh_bmaID      = $('#brfh_bmaID').html();
        var brfi_particular = $('#brfi_particular').val();
        var brfi_quantity   = $('#brfi_quantity').val();
        var brfi_units      = $('#brfi_units').val();
        var brfi_unitprice  = $('#brfi_unitprice').val();
        var brfi_total      = $('#brfi_total').val();
        var brfi_traptype   = "request";

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyApprovedOverview.php',
            data:   { master_key: "modalrequestformnewItemConfirmationEvent", brfi_id:brfi_id, brfh_id:brfh_id, brfi_particular:brfi_particular, 
                    brfi_quantity:brfi_quantity, brfi_units:brfi_units, brfi_unitprice:brfi_unitprice, brfh_bmaID:brfh_bmaID, 
                    brfi_traptype:brfi_traptype },
            success: function(data){
                // alert(data);
                // console.log(data);
                $('#modalrequestformnewItemConfirmation').modal('hide');
                if(data === "success"){

                    $('#dataloadingTitle').html('Successfully Added Request Item');
                    $('#dataloading').modal('show');
                    $('#brfi_id').html('0');
                    $('#brfi_particular').val('');
                    $('#brfi_unitprice').val('');
                    $('#brfi_quantity').val('1');
                    $('#brfi_total').val('0.00');
                    // $('#modalindirequestform').modal('hide');
                    listofmasterfileapprovedbudget();
                    listofrequestiteminformation();

                }else if(data === "duplicate"){

                    $('#modalerrorhandlermessage').html('Data-Relation : Duplicate not allowed!');
                    $('#modalerrorhandler').modal('show');
                    ErrorTimer = 0;

                }else if(data === "altered"){

                    $('#dataloadingTitle').html('Successfully Altered');
                    $('#dataloading').modal('show');
                    $('#modalindirequestnewItem').modal('hide');
                    listofmasterfileapprovedbudget();
                    listofrequestiteminformation();

                }

            }

        });
            
    });

    function gettotalRFAmount() {

        var brfi_quantity   = $('#brfi_quantity').val();
        var brfi_unitprice  = $('#brfi_unitprice').val();
        var brfi_total      = brfi_quantity * brfi_unitprice;
        brfi_total = parseFloat(brfi_total).toFixed(2);
        $('#brfi_total').val(brfi_total);
    }

    $('#brfi_quantity').on('input',function(){

        gettotalRFAmount();

    });

    $('#brfi_unitprice').on('input',function(){

        gettotalRFAmount();

    });


    

    function listofrequestiteminformation(){

        var brfh_id         = $('#brfh_id').html();
        var budgetRFBudget  = $('#totalrfallocation').html();
        var brfh_bmaID      = $('#brfh_bmaID').html();

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyApprovedOverview.php',
            data:{  master_key:"listofrequestiteminformation", brfi_brfhID:brfh_id, budgetRFBudget:budgetRFBudget, brfh_bmaID:brfh_bmaID },
            success: function(data) {
                // alert(data);
                // console.log(data);
                var arrData = data.split('#*#*#');
                $('#listofrequestiteminformation tbody').empty();
                $('#listofrequestiteminformation tbody').append(arrData[0]);
                $('#listofrequestiteminformationtotal tbody').empty();
                $('#listofrequestiteminformationtotal tbody').append(arrData[1]);
                $('#remainingBalance').html('Bal : '+arrData[2]);
                $('#tremainingBalance').html(arrData[3]);
                $('#tgrandtotal').html(arrData[4]);
                $('#dgrandtotal').html(arrData[5]);
                $('#rfitemcounter').html(arrData[6]);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                if(arrData[3] == 0){
                    $('#modalindirequestnewItem').modal('hide');
                }
                listofrequestformattachment();
                ErrorTimer = 0;
            }
        });

    }


    $('#listofrequestiteminformation').on('click','a',function(){

        var arrrfItem       = $(this).attr('id').split("*#*#*");
        var brfi_Key        = arrrfItem[0];
        var brfi_id         = arrrfItem[1];
        var brfi_particular = arrrfItem[2];
        var brfi_quantity   = arrrfItem[3];
        var brfi_units      = arrrfItem[4];
        var brfi_unitprice  = arrrfItem[5];
        var brfi_total      = arrrfItem[6];
        var brfi_traptype   = arrrfItem[7];

        if(brfi_Key === "itemedit"){

            if(brfi_traptype === "request"){

                $('#modalindirequestnewItemTitle').html(brfi_particular);
                $('#brfi_id').html(brfi_id);
                $('#brfi_particular').val(brfi_particular);
                $('#brfi_quantity').val(brfi_quantity);
                $('#brfi_units').val(brfi_units);
                $('#brfi_unitprice').val(brfi_unitprice);
                $('#brfi_total').val(brfi_total);
                $('#brfi_oldtotal').html(brfi_total);
                $('#modalindirequestnewItem').modal('show');

            }else if(brfi_traptype === "contingency"){

                $('#modalindirequestnewItemContingencyTitle').html(brfi_particular);
                $('#conbrfi_id').html(brfi_id);
                $('#conbrfi_particular').val(brfi_particular);
                $('#conbrfi_quantity').val(brfi_quantity);
                $('#conbrfi_units').val(brfi_units);
                $('#conbrfi_unitprice').val(brfi_unitprice);
                $('#conbrfi_total').val(brfi_total);
                $('#conbrfi_oldtotal').html(brfi_total);
                $('#modalindirequestnewItemContingency').modal('show');

            }

                

        }else if(brfi_Key === "itemremove"){

            $('#modalrequestItemforDeletionConfirmationID').html(brfi_id);
            $('#modalrequestItemforDeletionConfirmationTitle').html('Particular : '+brfi_particular+' with the Amount of '+brfi_unitprice);
            $('#modalrequestItemforDeletionConfirmation').modal('show');

        }

    });

    $('#modalrequestItemforDeletionConfirmationEvent').on('click', function(){

        var brfi_id = $('#modalrequestItemforDeletionConfirmationID').html();

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyApprovedOverview.php',
            data:   { master_key: "modalrequestItemforDeletionConfirmationEvent", brfi_id:brfi_id },
            success: function(data){
                // alert(data);
                $('#dataloadingTitle').html(data);
                $('#dataloading').modal('show');
                $('#modalrequestItemforDeletionConfirmation').modal('hide');
                listofmasterfileapprovedbudget();
                listofrequestiteminformation();
                listofmasterfileindicontigency();
            }

        });

    });

    $('#publishrequestForm').on('click', function(){

        var requestFNumber  = $('#requestFNumber').html();
        var tgrandtotal     = $('#tgrandtotal').html();
        var dgrandtotal     = $('#dgrandtotal').html();
        var rfitemcounter   = $('#rfitemcounter').html();

        if(rfitemcounter == 0){

            $('#modalerrorhandlermessage').html("Data-Relation : Sorry, before publishing of RF, please add a new request item.");
            $('#modalerrorhandler').modal('show');
            ErrorTimer = -1;

        }else{

            if(tgrandtotal <= 0){

                $('#modalerrorhandlermessage').html("Data-Relation : Sorry can't publish Zero Request Amount!");
                $('#modalerrorhandler').modal('show');
                ErrorTimer = 0;

            }else{

                $('#idmodalbudgetpublishrequestFormTitle').html('Publish RF'+requestFNumber+' with total amount of '+dgrandtotal+' is ready');
                $('#idmodalbudgetpublishrequestForm').modal('show');

            }

        }

    });

    $('#idmodalbudgetpublishrequestFormEvent').on('click',function(){

        var requestFNumber  = $('#requestFNumber').html();
        var tgrandtotal     = $('#tgrandtotal').html();
        var dgrandtotal     = $('#dgrandtotal').html();
        var brfh_id         = $('#brfh_id').html();

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyApprovedOverview.php',
            data:   { master_key: "idmodalbudgetpublishrequestFormEvent", tgrandtotal:tgrandtotal, brfh_id:brfh_id, },
            success: function(data){
                // alert(data);
                // console.log(data);
                if(data === "success"){

                    $('#dataloadingTitle').html('Successfully Published Request Form!');
                    $('#dataloading').modal('show');
                    $('#idmodalbudgetpublishrequestForm').modal('hide');
                    var approvedBudgetdivision = document.getElementById("approvedBudgetdivision");
                        approvedBudgetdivision.className = "col-lg-12";
                    var requestFormdivision = document.getElementById("requestFormdivision");
                        requestFormdivision.style.display = "none";
                        listofmasterfileapprovedbudget();
                }else{

                    $('#modalerrorhandlermessage').html("Data-Relation : Error in Handling Data!");
                    $('#modalerrorhandler').modal('show');
                    ErrorTimer = 0;

                }
            }
        });
            
    });


    $('#cancelrequestForm').on('click',function(){

        var approvedBudgetdivision = document.getElementById("approvedBudgetdivision");
            approvedBudgetdivision.className = "col-lg-12";
        var requestFormdivision = document.getElementById("requestFormdivision");
            requestFormdivision.style.display = "none";
            listofmasterfileapprovedbudget();
            
    });


    function listofmasterfileindicontigency(){

        var brfibmaID       = $('#brfibmaID').html();
        var tacontingency   = $('#oaremaingcontingency').html();
        var brfh_id         = $('#brfh_id').html();
        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyApprovedOverview.php',
            data:{  master_key:"listofmasterfileindicontigency", brfibmaID:brfibmaID, tacontingency:tacontingency, brfh_id:brfh_id },
            success: function(data) {
                // alert(data);
                // console.log(data);
                var arrData = data.split('*+*+*');
                $('#totalrfcontingency').html(arrData[0]);
                $('#tremainingcontingency').html(arrData[1]);
                $('#conbrfi_unitprice').val(arrData[1]);
                $('#countrfcontingency').html(arrData[2]);
            }
        });

    }


    $('#fileImage').change(function() {

        var tgrandtotal   = $('#tgrandtotal').html();

        if(tgrandtotal == 0){
            $('#modalerrorhandlermessage').html("Data-Relation : Please add item before to attache files");
            $('#modalerrorhandler').modal('show');
            $('#fileImage').val('');
            ErrorTimer  = 0;
        }else{
            var name = document.getElementById("fileImage").files[0].name;
            var form_data = new FormData();
            var ext = name.split('.').pop().toLowerCase();
            if(jQuery.inArray(ext, ['png','jpg','jpeg']) == -1){
                $('#fileImage').val('');
                $('#modalerrorhandlermessage').html("Data-Relation : can't upload please select image extension : png, jpg, jpeg");
                $('#modalerrorhandler').modal('show');
                ErrorTimer  = 0;
            }
        }

    });


    $('#upload_fileImage').on('click', function(){
        
        var brfh_id     = $('#brfh_id').html();
        var fileImage   = $('#fileImage').val();
        tgrandtotal

        if(brfh_id == 0 || fileImage == ''){

            $('#modalerrorhandlermessage').html("Data-Relation : Please select image to upload");
            $('#modalerrorhandler').modal('show');
            ErrorTimer  = 0;

        }else{

            var name = document.getElementById("fileImage").files[0].name;
            var form_data = new FormData();
            var ext = name.split('.').pop().toLowerCase();
            if(jQuery.inArray(ext, ['png','jpg','jpeg']) == -1){

                $('#modalerrorhandlermessage').html("Data-Relation : File Extension is not available");
                $('#modalerrorhandler').modal('show');
                ErrorTimer  = 0;

            }
            var oFReader = new FileReader();
            oFReader.readAsDataURL(document.getElementById("fileImage").files[0]);
            var f = document.getElementById("fileImage").files[0];
            var fsize = f.size||f.fileSize;
            if(fsize > 5000000){

                $('#modalerrorhandlermessage').html("Data-Relation : Image File Size is very big");
                $('#modalerrorhandler').modal('show');
                ErrorTimer = 0;

            }else{

                form_data.append("file", document.getElementById('fileImage').files[0]);
                $.ajax({
                    url:    "../assets/hris.php/core_uploadrequestformattachment.php",
                    method: "POST",
                    data: form_data, 
                    contentType: false,
                    cache: false,
                    processData: false,   
                    success:function(data){

                        if(data === "success"){

                            $('#dataloadingTitle').html('Successfully Upload Image');
                            $('#dataloading').modal('show');
                            $('#fileImage').val('');
                            listofrequestformattachment();

                        }else{

                            $('#modalerrorhandlermessage').html("Data-Relation : Sorry can't upload please select image extension : png, jpg, jpeg!");
                            $('#modalerrorhandler').modal('show');
                            ErrorTimer = 0;

                        }

                    }
                });
            }
        }
    });


    function listofrequestformattachment(){

        var brfh_id = $('#brfh_id').html();

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyApprovedOverview.php',
            data:{  master_key:"listofrequestformattachment", brfh_id:brfh_id},
            success: function(data) {
                // alert(data);
                // console.log(data);
                // var arrData = data.split('*+*+*');
                $('#listofrequestformattachment').empty();
                $('#listofrequestformattachment').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                ErrorTimer = 0;
            }
        });

    }


    $('#listofrequestformattachment').on('click','a',function(){

        var arrattchment    = $(this).attr('id').split("*+*+*");
        var attachkey       = arrattchment[0];
        var brfha_id        = arrattchment[1];
        var brfha_link      = arrattchment[2];
        var jpegsource      = arrattchment[3];
        var brfha_serial    = arrattchment[4];

        if(attachkey === "attachment"){

            // alert(jpegsource);
            $('#modalattachmentpreviewTitle').html('Attachment Preview #'+brfha_serial);
            $('#modalattachmentpreviewImage').html('<img src="'+jpegsource+'" class="img-fluid" alt="Responsive image">');
            $('#modalattachmentpreviewFullsize').html('<a href="#" class="link-danger text-center" id="imageremove*+*+*'+brfha_id+'*+*+*'+
                                                    brfha_serial+'">Delete'+
                                                    '<i class="ri-arrow-right-s-line align-middle ms-1 lh-1"></i></a>'+
                                                    '<a href="'+jpegsource+'" target="_blank" class="link-success text-center" id="imagepreview*+*+*'+
                                                    brfha_id+'*+*+*'+brfha_serial+'">Full Size'+
                                                    '<i class="ri-arrow-right-s-line align-middle ms-1 lh-1"></i></a>');
            // $('#modalerrorhandlermessage').html("Data-Relation : Sorry Multiple Request Form is not available at this moment!");
            $('#modalattachmentpreview').modal('show');
            // ErrorTimer = -1;

        }

    });


    $('#modalattachmentpreviewFullsize').on('click','a',function(){

        var arrattchment    = $(this).attr('id').split("*+*+*");
        var attachkey       = arrattchment[0];
        var brfha_id        = arrattchment[1];
        var brfha_serial    = arrattchment[2];

        if(attachkey === "imageremove"){

            // alert(jpegsource);
            $('#modalattachmentpreviewRemoveConfirmationID').html(brfha_id);
            $('#modalattachmentpreviewRemoveConfirmationTitle').html('Attachment Image with Serial#'+brfha_serial+' is ready for deletion!');
            $('#modalattachmentpreviewRemoveConfirmation').modal('show');
            // ErrorTimer = -1;

        }

    });


    $('#modalattachmentpreviewRemoveConfirmationEvent').on('click',function(){

        var brfha_id   = $('#modalattachmentpreviewRemoveConfirmationID').html();

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyApprovedOverview.php',
            data:   { master_key: "modalattachmentpreviewRemoveConfirmationEvent", brfha_id:brfha_id },
            success: function(data){
                // alert(data);
                // console.log(data);
                $('#modalattachmentpreviewRemoveConfirmation').modal('hide');
                if(data === "success"){

                    $('#dataloadingTitle').html('Successfully Added Contingency Item');
                    listofrequestformattachment();
                    $('#modalattachmentpreview').modal('hide');

                }else{

                }

            }

        });
            
    });



































});