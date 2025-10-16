$(document).ready(function () {
    $(document).ajaxStart(function() {
        KTApp.blockPage();
    }).ajaxStop(function() {
        KTApp.unblockPage();
    });
});

// function to disable action buttons of datatables before drawing them
//TODO: Temporarily disabled due to issue with disabling other tables buttons.
// Need to get ID of table from settings object, then block buttons of that specific table
// $(document).on('preDraw.dt', function () {
//     $('table tr td .btn').addClass('disabled');
//     $('table tr td .btn').attr('disabled',true);
// });

function initTooltips()
{
    $('.tooltip').tooltip('hide');
    $('[data-toggle="tooltip"]').tooltip();
}

let validationRegex = {
    email: '^[\\w-\\.]+@([\\w-]+\\.)+[\\w-]{2,4}$',
    mailing_address: '^[^-\\s][a-zA-Z0-9_\\s-/#,]+$',
    city_name: '^[^-\\s][a-zA-Z0-9_\\s-]+$',
    state: '^[^-\\s][a-zA-Z0-9_\\s-]+$',
    zip_code: '^[^-\\s][a-zA-Z0-9_\\s-]+$',
    correctional_facility_name: '^[ A-Za-z0-9./#&-]*$',
};

function notificationSuccess(data) {
    var content = {};
    content.message = data;
    content.title = 'Success';
    content.icon = 'icon flaticon2-check-mark';

    var notify = $.notify(content, {
        type: 'txb-green text-white',
        timer: 2000,
        delay: 1000,
        animate: {
            enter: 'animate__animated animate__pulse',
            exit: 'animate__animated animate__pulse'
        }
    });
}

function notificationError(data) {
    var content = {};
    content.message = data;
    content.title = 'Error';
    content.icon = 'icon la la-warning';

    var notify = $.notify(content, {
        type: 'danger',
        timer: 2000,
        delay: 1000,
        animate: {
            enter: 'animate__animated animate__pulse',
            exit: 'animate__animated animate__pulse'
        }
    });
}

function printErrorMsg (msg) {
    $(".print-error-msg").find("ul").html('');
    $(".print-error-msg").css('display','block');
    $.each( msg, function( key, value ) {
        $(".print-error-msg").find("ul").append('<li>'+value+'</li>');
    });
    $(".print-error-msg")[0].scrollIntoView(false);
}

function dateTimeFormatUtcToLocal() {
    $('.date-time-format-utc-to-local').each(function () {
        $(this).text(utcToLocalDateTime($(this).text())).show();
        $(this).removeClass('date-time-format-utc-to-local');
    });
}

function dateTimeFormatUtcToLocalWithoutRemovingClass() {
    $('.date-time-format-utc-to-local').each(function () {
        $(this).text(utcToLocalDateTime($(this).text())).show();
    });
}


function utcToLocalDateTime(date_time) {
    return moment.utc(date_time, 'YYYY-MM-DD HH:mm:ss').local().format('ddd, DD MMM, YYYY - hh:mm A');
}

function localToUtcDateTime(date) {
    return moment(date).utc().format('YYYY-MM-DD HH:mm:ss');
}

function correctionalFacilitiesFilter(route, callback){
    let state_id = $('#state-id').val();
    let category = $('#category').val();
    $.ajax({
        url: route,
        method: 'GET',
        data: {
            state_id: state_id,
            category: category,
        },
        success: function(data){
            callback(data);
        }
    });
}

function getUserTimeZone(){
    var timezone_offset_minutes = new Date().getTimezoneOffset();
    timezone_offset_minutes = timezone_offset_minutes == 0 ? 0 : -timezone_offset_minutes;
    return timezone_offset_minutes;
}

//Helper function that receives a callback function and delay in ms, executes callback after delay
function delay(fn, ms) {
    let timer = 0
    return function(...args) {
        clearTimeout(timer)
        timer = setTimeout(fn.bind(this, ...args), ms || 0)
    }
}

//Helper prototype function for binding a custom event listener for detecting Enter key presses
$.fn.pressEnter = function(fn) {

    return this.each(function() {
        $(this).bind('enterPress', fn);
        $(this).keyup(function(e){
            if(e.keyCode == 13 || e.keyCode == 10)
            {
                $(this).trigger("enterPress");
            }
        })
    });
};

//Helper function that converts Base64 image into blob object
const b64toBlob = (b64Data, contentType='', sliceSize=512) => {
    const byteCharacters = atob(b64Data);
    const byteArrays = [];

    for (let offset = 0; offset < byteCharacters.length; offset += sliceSize) {
        const slice = byteCharacters.slice(offset, offset + sliceSize);

        const byteNumbers = new Array(slice.length);
        for (let i = 0; i < slice.length; i++) {
            byteNumbers[i] = slice.charCodeAt(i);
        }

        const byteArray = new Uint8Array(byteNumbers);
        byteArrays.push(byteArray);
    }

    const blob = new Blob(byteArrays, {type: contentType});
    return blob;
}
