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
        }else if(ErrorTimer == 41395){
            window.open("budget_monthly.php#published", "_self");
        }
    }

    // $('#dataloadingTitle').html("Please Wait!");
    // $('#dataloading').modal('show');
    idbudgetsignatory();
    idTransactionList();
    idbudgetcategorylist();
    totalAllocationBudget();

    function idTransactionList() {

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_masterfileQuery.php',
            data:   { master_key: "idTransactionList"},
            success: function(data){
                // alert(data);
                // console.log(data);
                $('#bma_mbyID').empty();
                $('#bma_mbyID').append(data);
            }

        });

    }

    function totalAllocationBudget() {

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyProposalOverviewOriginal.php',
            data:   { master_key: "totalAllocationBudget"},
            success: function(data){
                // alert(data);
                // console.log(data);
                $('#totalallocation').html(data);
            }

        });

    }

    function idbudgetcategorylist(){

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyProposalOverviewOriginal.php',
            data:   { master_key: "idbudgetcategorylist" },
            success: function(data){
                // alert(data);
                // console.log(data);
                $('#idbudgetcategorylist').empty();
                $('#idbudgetcategorylist').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");

            }

        });

    }

    function idbudgetsignatory(){

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_masterfileQuery.php',
            data:   { master_key: "idbudgetsignatory" },
            success: function(data){
                // alert(data);
                // console.log(data);
                var getData = data.split('*+*+*');
                $('#budgetcutoff').html(getData[3]);
                // $('#idmonthlybudgetlist').append(data);
                // $('[data-bs-toggle="tooltip"]').tooltip("hide");
                // ErrorTimer = 0;

            }
        });

    }

    $('#idbudgetcategorylist').on('click','a',function(){

        var mbudgetcategory = $(this).attr('id').split('*+*+*');
        var mbudgetKey      = mbudgetcategory[0];
        var mbc_id          = mbudgetcategory[1];
        var mbc_particular  = mbudgetcategory[2];
        var mbc_description = mbudgetcategory[3];
        var mbc_status      = mbudgetcategory[4];
        var previouscount   = mbudgetcategory[5];
        
        if(mbudgetKey === "details"){

            $('#mbc_id').html(mbc_id);
            $('#mbc_status').html(mbc_status);
            $('#mbc_particularName').html(mbc_particular);
            if(mbc_description === ""){
                $('#mbc_particular').html(mbc_particular);
            }else{
                $('#mbc_particular').html(mbc_particular+' ('+mbc_description+')');
            }
            idbudgetallocationlist();
            if(previouscount == 0){
                var newbudgetDivision = document.getElementById("newbudgetDivision");
                    newbudgetDivision.className = "col-lg-9";
                var oldbudgetDivision = document.getElementById("oldbudgetDivision");
                    oldbudgetDivision.style.display = "none";
                    
            }else{
                var newbudgetDivision = document.getElementById("newbudgetDivision");
                    newbudgetDivision.className = "col-lg-6";
                var oldbudgetDivision = document.getElementById("oldbudgetDivision");
                    oldbudgetDivision.style.display = "block";
                idpreviousbudgetcategorylist();
            }
            
        }
            
    });


    $('#idNewAllocation').on('click',function(){

        var mbc_id          = $('#mbc_id').html();
        var mbc_particular  = $('#mbc_particularName').html();

        if(mbc_id == 0){

            $('#modalerrorhandlermessage').html('Data-Relation : Please select Budget Category!');
            $('#modalerrorhandler').modal('show');
            ErrorTimer = 0;

        }else{

            $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyProposalOverviewOriginal.php',
            data:   { master_key: "idNewAllocationchecker" },
            success: function(data){
                    // alert(data);
                    // console.log(data);
                    if(data === "allowed"){
                        
                        $('#bma_id').html('0');
                        $('#bma_description').val('');
                        $('#bma_quantity').val('1');
                        $('#bma_unitprice').val('');
                        $('#bma_total').val('0.00');
                        $('#bmaregstatus').html('new');
                        $('#modalbudgetallocationTitle').html('Category : '+mbc_particular);
                        $('#modalbudgetallocation').modal('show');

                    }else if(data === "cutoff"){

                        $('#modalerrorhandlermessage').html('Data-Relation : Already Cut-off!');
                        $('#modalerrorhandler').modal('show');
                        ErrorTimer = 0;

                    }

                }

            });

        }
            
    });


    $('#modalbudgetallocationSave').on('click', function(){

        var bma_id          = $('#bma_id').html();
        var bma_mbcID       = $('#mbc_id').html();
        var bma_mbyID       = $('#bma_mbyID').children(":selected").attr("id");
        var bma_description = $('#bma_description').val();
        var bma_quantity    = $('#bma_quantity').val();
        var bma_unitprice   = $('#bma_unitprice').val();
        var bma_total       = $('#bma_total').val();

        if(bma_description === "" || bma_mbyID == 0 || bma_mbyID == null 
                || bma_quantity == 0 || bma_quantity == null 
                    || bma_unitprice == 0 || bma_unitprice == null){

            $('#modalerrorhandlermessage').html('Data-Relation : please complete the details');
            $('#modalerrorhandler').modal('show');
            ErrorTimer = 0;

        }else{

            $('#modalbudgetallocationConfirmationTitle').html('Description : '+bma_description+' a total of '+bma_total);
            $('#modalbudgetallocationConfirmation').modal('show');

        }

    });

    $('#modalbudgetallocationConfirmationEvent').on('click',function(){

        var bma_id          = $('#bma_id').html();
        var bma_mbcID       = $('#mbc_id').html();
        var bma_mbyID       = $('#bma_mbyID').children(":selected").attr("id");
        var bma_description = $('#bma_description').val();
        var bma_quantity    = $('#bma_quantity').val();
        var bma_unitprice   = $('#bma_unitprice').val();
        var bma_total       = $('#bma_total').val();
        var bmaregstatus    = $('#bmaregstatus').html();

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyProposalOverviewOriginal.php',
            data:   { master_key: "modalbudgetallocationConfirmationEvent", bma_id:bma_id, bma_mbcID:bma_mbcID, bma_mbyID:bma_mbyID, 
                    bma_description:bma_description, bma_quantity:bma_quantity, bma_unitprice:bma_unitprice, bma_total:bma_total },
            success: function(data){
                // alert(data);
                // console.log(data);
                $('#modalbudgetallocationConfirmation').modal('hide');
                if(data === "success"){

                    $('#dataloadingTitle').html('Successfully Transmitted');
                    $('#dataloading').modal('show');
                    // $('#modalbudgetallocation').modal('hide');
                    $('#bma_id').html('0');
                    $('#bma_description').val('');
                    $('#bma_quantity').val('1');
                    $('#bma_unitprice').val('');
                    $('#bma_total').val('0.00');
                    idbudgetcategorylist();
                    idbudgetallocationlist();
                    if(bmaregstatus === "previous"){
                        $('#modalbudgetallocation').modal('hide');
                    }

                }else if(data === "duplicate"){

                    $('#modalerrorhandlermessage').html('Data-Relation : Duplicate not allowed!');
                    $('#modalerrorhandler').modal('show');
                    ErrorTimer = 0;

                }else if(data === "cutoff"){

                    $('#modalerrorhandlermessage').html('Data-Relation : Already Cut-off!');
                    $('#modalerrorhandler').modal('show');
                    ErrorTimer = 0;

                }else if(data === "altered"){

                    $('#dataloadingTitle').html('Successfully Altered');
                    $('#dataloading').modal('show');
                    $('#modalbudgetallocation').modal('hide');
                    idbudgetallocationlist();

                }

            }

        });
            
    });


    function idbudgetallocationlist(){

        var mbc_id          = $('#mbc_id').html();
        var mbc_particular  = $('#mbc_particular').html();
        var mbc_status      = $('#mbc_status').html();

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyProposalOverviewOriginal.php',
            data:   { master_key: "idbudgetallocationlist", mbc_id:mbc_id, mbc_particular:mbc_particular, mbc_status:mbc_status },
            success: function(data){
                // alert(data);
                // console.log(data);
                $('#idbudgetallocationlist').empty();
                $('#idbudgetallocationlist').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                totalAllocationBudget();
                ErrorTimer = 0;

            }

        });

    }

    $('#idbudgetallocationlist').on('click','a',function(){

        var idtempAllocation    = $(this).attr('id');
        var idballocation       = idtempAllocation.split("*+*+*");
        var allocationKey       = idballocation[0];
        var bma_id              = idballocation[1];
        var mby_particular      = idballocation[2];
        var bma_description     = idballocation[3];
        var bma_quantity        = idballocation[4];
        var bma_unitprice       = idballocation[5];
        var bma_total           = idballocation[6];
        var mbc_particular      = idballocation[7];

        if(allocationKey === "edit"){

            $('#bma_id').html(bma_id);
            $('#bma_mbyID').val(mby_particular);
            $('#bma_description').val(bma_description);
            $('#bma_quantity').val(bma_quantity);
            $('#bma_unitprice').val(bma_unitprice);
            $('#bma_total').val(bma_total);
            $('#bmaregstatus').html('edit');
            $('#modalbudgetallocationTitle').html("Category : "+mbc_particular);
            $('#modalbudgetallocation').modal('show');

        }else if(allocationKey === "cutoff"){

            $('#modalerrorhandlermessage').html('Data-Relation : Already Cut-Off!');
            $('#modalerrorhandler').modal('show');
            ErrorTimer = 0;

        }else if(allocationKey === "remove"){

            $('#modalbudgetallocationConfirmationRemoveID').html(bma_id);
            $('#modalbudgetallocationConfirmationRemoveTitle').html('Description : '+bma_description+' a total of '+bma_total+', Force Deletion is Ready');
            $('#modalbudgetallocationConfirmationRemove').modal('show');
                
        }

    });


    $('#modalbudgetallocationConfirmationRemoveEvent').on('click',function(){

        var bma_id = $('#modalbudgetallocationConfirmationRemoveID').html();
        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyProposalOverviewOriginal.php',
            data:{  master_key:"modalbudgetallocationConfirmationRemoveEvent", bma_id:bma_id },
            success: function(data) {
                // alert(data);
                // console.log(data);
                $('#dataloadingTitle').html(data);
                $('#dataloading').modal('show');
                $('#modalbudgetallocationConfirmationRemove').modal('hide');
                idbudgetcategorylist();
                idbudgetallocationlist();
            }
        });

    });


    $('#idBudgetPrint').on('click',function(){

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyProposalOverviewOriginal.php',
            data:   { master_key: "idmonthlybudgetlistprintDetails" },
            success: function(data){
                // alert(data);
                // console.log(data);
                window.open("../reports/printbudgetMonthly.php#"+data, "_blank");
            }
        });
            
    });

    function gettotal() {

        var bma_quantity    = $('#bma_quantity').val();
        var bma_unitprice   = $('#bma_unitprice').val();
        var bma_total       = bma_quantity * bma_unitprice;
        bma_total = parseFloat(bma_total).toFixed(2);
        $('#bma_total').val(bma_total);
    }

    $('#bma_quantity').on('input',function(){

        gettotal();

    });

    $('#bma_unitprice').on('input',function(){

        gettotal();

    });

    function idpreviousbudgetcategorylist(){

        var mbc_id          = $('#mbc_id').html();
        var mbc_particular  = $('#mbc_particularName').html();

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyProposalOverviewOriginal.php',
            data:   { master_key: "idpreviousbudgetcategorylist", mbc_id:mbc_id, mbc_particular:mbc_particular },
            success: function(data){
                // alert(data);
                // console.log(data);
                $('#idpreviousbudgetcategorylist').empty();
                $('#idpreviousbudgetcategorylist').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                ErrorTimer = 0;

            }

        });

    }

    $('#idpreviousbudgetcategorylist').on('click','a',function(){

        var idtempAllocation    = $(this).attr('id');
        var idballocation   = idtempAllocation.split("*+*+*");
        var allocationKey   = idballocation[0];
        var bma_id          = idballocation[1];
        var mby_particular  = idballocation[2];
        var bma_description = idballocation[3];
        var bma_quantity    = idballocation[4];
        var bma_unitprice   = idballocation[5];
        var bma_total       = idballocation[6];
        var mbc_particular  = idballocation[7];
        // var checkerentry    = idballocation[8];

        if(allocationKey === "allowed"){

            $('#bma_id').html(bma_id);
            $('#bma_mbyID').val(mby_particular);
            $('#bma_description').val(bma_description);
            $('#bma_quantity').val(bma_quantity);
            $('#bma_unitprice').val(bma_unitprice);
            $('#bma_total').val(bma_total);
            $('#modalbudgetallocationTitle').html("Category : "+mbc_particular);
            $('#bmaregstatus').html('previous');
            $('#modalbudgetallocation').modal('show');

        }else if(allocationKey === "cutoff"){

            $('#modalerrorhandlermessage').html('Data-Relation : Already Cut-off!');
            $('#modalerrorhandler').modal('show');
            ErrorTimer = 0;
            
        }

    });

    $('#btnpublish').on('click',function(){

        var totalallocation = $('#totalallocation').html();
        var budgetcutoff    = $('#budgetcutoff').html();

        if(totalallocation <= 0){
            $('#modalerrorhandlermessage').html('Data-Relation : Zero Allocation is not allowed to publish');
            $('#modalerrorhandler').modal('show');
            ErrorTimer = 0;
        }else{
            $('#modalpublishedbudgetallocationConfirmationTitle').html(budgetcutoff+' is ready to publish');
            $('#modalpublishedbudgetallocationConfirmation').modal('show');
        }
            
    });

    $('#modalpublishedbudgetallocationConfirmationEvent').on('click',function(){

        var budgetcutoff = $('#budgetcutoff').html();
        var bma_id = $('#bma_id').html();

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthlyProposalOverviewOriginal.php',
            data:   { master_key: "modalpublishedbudgetallocationConfirmationEvent" },
            success: function(data){
                // alert(data);
                // console.log(data);
                $('#dataloadingTitle').html(data);
                $('#dataloading').modal('show');
                $('#modalpublishedbudgetallocationConfirmation').modal('hide');
                ErrorTimer = 41393;
            }
        });
            
    });


});