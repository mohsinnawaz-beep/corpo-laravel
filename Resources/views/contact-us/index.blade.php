
@extends('corporate::layouts.master')

@section('content')

    @include('corporate::partials.common-components.hero-section',['heading1' => 'Reach out to TextBehind, ',
        'heading2' => 'And we’ll try to exceed your expectations.',
        'Guide'=> '<h4 class="font-weight-bolder text-uppercase mb-0">The proof is in the data:</h4>',
        'ResultHeadStyle' => '
            .result-head-1 .result-container {
                    clip-path: polygon(100% 0, 100% 100%, 70.4% 100%, 119.3% 95%, 89% 102%, 51% 100%, 0 100%, 0% 70%, 0% 35%, 0 0);
                    border-radius: 40px 10px 10px 10px !important;
            }
            @media (min-width: 1440px) and (max-width: 1680px) {
            .result-head-1 .result-container {
                    clip-path: polygon(0 0, 61% 0, 67% 58%, 72.5% 102%, 0 100%, 0 50%);
                }
            }
            @media (min-width: 1681px) and (max-width: 1920px) {
                .result-head-1 .result-container {
                    clip-path: polygon(0 0, 70% 0, 79% 61%, 85% 102%, 0 100%, 0 50%);
                }
            }
            @media (min-width: 1921px) and (max-width: 2560px) {
                .result-head-1 .result-container {
                    clip-path: polygon(0 0, 63% 0, 73% 68%, 78% 102%, 0 100%, 0 50%);
                }
            }
        '])
    <div class="container gutter-b">
        <div class="row">
            <div class="col-md-8">
                <div class="card corporate-card gutter-b">
                    <div class="card-body">
                        <h2 class="mb-4 text-txb-orange">
                            Contact TextBehind Team
                        </h2>
                        <div class="card p-4 bg-txb-yellow mb-4">
                            <p class="font-weight-bolder">
                                IMPORTANT NOTE:
                            </p>
                            <p class="mb-0">
                                If you are a family/friend of an incarcerated individual or a correctional officer, please go to the applicable <a href="#" class="font-weight-bolder text-primary">service website</a>.
                            </p>
                        </div>
                        <p class="font-weight-bolder">
                            Please use this contact page only for business inquiries and presentation requests.
                        </p>

                        @if(session('success'))
                            <div class="alert alert-custom alert-txb-green text-white bg-txb fade show" role="alert">
                                <div class="alert-text">
                                    {{ session('success') }}
                                </div>
                                <div class="alert-close">
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true"><i class="ki ki-close text-white"></i></span>
                                    </button>
                                </div>
                            </div>
                        @endif
                        @if(session('errors'))
                            <div class="alert alert-custom alert-danger fade show" role="alert">
                                <div class="alert-text">
                                    @foreach ($errors->all() as $error)
                                        <div>{{$error}}</div>
                                    @endforeach</div>
                                <div class="alert-close">
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true"><i class="ki ki-close"></i></span>
                                    </button>
                                </div>
                            </div>
                        @endif
                        @if(session('error'))
                            <div class="alert alert-custom alert-danger fade show" role="alert">
                                <div class="alert-text">
                                    {{ session('error') }}
                                </div>
                                <div class="alert-close">
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true"><i class="ki ki-close text-white"></i></span>
                                    </button>
                                </div>
                            </div>
                        @endif
                        <form action="{{route('corporate.help-center.contact-us.send.email')}}" method="POST" id="contact-us-form">
                            @csrf
                            @honeypot
                            <input type="hidden" name="recaptcha" id="recaptcha">
                            <div class="form-group mb-0">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="row gutter-b">
                                            <div class="col-md-6 gutter-b mb-md-0">
                                                <div>
                                                    <label class="text-txb-orange mb-4 font-weight-boldest font-size-sm">First Name</label>
                                                    <input type="text" name="first_name" class="form-control form-control-solid" placeholder="" value="{{  old('first_name') }}" />
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div>
                                                    <label class="text-txb-orange mb-4 font-weight-boldest font-size-sm">Last Name</label>
                                                    <input type="text" name="last_name" class="form-control form-control-solid" placeholder="" value="{{  old('last_name') }}" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row gutter-b">
                                            <div class="col-md-6 gutter-b mb-md-0">
                                                <div>
                                                    <label class="text-txb-orange mb-4 font-weight-boldest font-size-sm">Valid Mobile Phone</label>
                                                    <input type="text" name="phone_number" id="phone-number" class="form-control form-control-solid" placeholder="" value="{{  old('phone_number') }}" />
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div>
                                                    <label class="text-txb-orange mb-4 font-weight-boldest font-size-sm">Valid Email Address</label>
                                                    <input type="email" name="email" class="form-control form-control-solid" placeholder="" value="{{  old('email') }}" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row gutter-b">
                                            <div class="col-md-6 gutter-b mb-md-0">
                                                <div>
                                                    <label class="text-txb-orange mb-4 font-weight-boldest font-size-sm">Correctional Facility / Firm</label>
                                                    <input type="text" name="correctional_facility" class="form-control form-control-solid" placeholder="" value="{{  old('correctional_facility') }}" />
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div>
                                                    <label class="text-txb-orange mb-4 font-weight-boldest font-size-sm">Your Position</label>
                                                    <input type="text" name="position" class="form-control form-control-solid" placeholder="" value="{{  old('position') }}" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row gutter-b">
                                            <div class="col-md-6">
                                                <div>
                                                    <label class="text-txb-orange mb-4 font-weight-boldest font-size-sm">Select A Subject For Your Question</label>
                                                    <select class="form-control form-control-solid" name="subject" id="subject">
                                                        <option value="" disabled selected hidden>Choose a Subject</option>
                                                        <option value="Mail Management Service Presentation"
                                                            {{ old('subject') === "Mail Management Service Presentation" ? 'selected' : '' }}>
                                                            Mail Management Service Presentation
                                                        </option>
                                                        <option value="Partnership & Collaborative Opportunity"
                                                            {{ old('subject') === "Partnership & Collaborative Opportunity" ? 'selected' : '' }}>
                                                            Partnership & Collaborative Opportunity
                                                        </option>
                                                        <option value="Media Inquiry"
                                                            {{ old('subject') === "Media Inquiry" ? 'selected' : '' }}>
                                                            Media Inquiry
                                                        </option>
                                                        <option value="Giving a Testimonial"
                                                            {{ old('subject') === "Giving a Testimonial" ? 'selected' : '' }}>
                                                            Giving a Testimonial
                                                        </option>
                                                        <option value="Information Request"
                                                            {{ old('subject') === "Information Request" ? 'selected' : '' }}>
                                                            Information Request
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row gutter-b">
                                            <div class="col-md-6 gutter-b mb-md-0">
                                                <div>
                                                    <label class="text-txb-orange mb-4 font-weight-boldest font-size-sm">Provide Your Availability - Option 1</label>
                                                    <div class="input-group date" id="date_time_picker1" data-target-input="nearest">
                                                        <input type="text" class="form-control" placeholder="Select date & time" data-target="#date_time_picker1" name="schedule_one" id="schedule-one" value="{{  old('schedule_one') }}" readonly/>
                                                        <div class="input-group-append" data-target="#date_time_picker1">
                                                            <span class="input-group-text">
                                                                <i class="ki ki-calendar" id="calender-one"></i>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div>
                                                    <label class="text-txb-orange mb-4 font-weight-boldest font-size-sm">Provide Your Availability - Option 2</label>
                                                    <div class="input-group date" id="date_time_picker2" data-target-input="nearest">
                                                        <input type="text" class="form-control" placeholder="Select date & time" data-target="#date_time_picker2" name="schedule_two" id="schedule-two" value="{{  old('schedule_two') }}" readonly/>
                                                        <div class="input-group-append" data-target="#date_time_picker2">
                                                            <span class="input-group-text">
                                                                <i class="ki ki-calendar" id="calender-two"></i>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row gutter-b">
                                            <div class="col-md-6">
                                                <div>
                                                    <label class="text-txb-orange mb-4 font-weight-boldest font-size-sm">Select Virtual Platform</label>
                                                    <select class="form-control form-control-solid" name="virtual_platform" id="virtual-platform">
                                                        <option value="" disabled selected hidden>Choose a Virtual Platform / Method</option>
                                                        <option value="Zoom Conferencing"
                                                            {{ old('virtual_platform') === "Zoom Conferencing" ? 'selected' : '' }}>
                                                            Zoom Conferencing
                                                        </option>
                                                        <option value="Microsoft Teams"
                                                            {{ old('virtual_platform') === "Microsoft Teams" ? 'selected' : '' }}>
                                                            Microsoft Teams
                                                        </option>
                                                        <option value="Google Meet"
                                                            {{ old('virtual_platform') === "Google Meet" ? 'selected' : '' }}>
                                                            Google Meet
                                                        </option>
                                                        <option value="Phone Call"
                                                            {{ old('virtual_platform') === "Phone Call" ? 'selected' : '' }}>
                                                            Phone Call
                                                        </option>
                                                        <option value="In Person"
                                                            {{ old('virtual_platform') === "In Person" ? 'selected' : '' }}>
                                                            In Person
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row gutter-b">
                                            <div class="col-12">
                                                <label class="text-txb-orange mb-4 font-weight-boldest font-size-sm">Type Your Question Below</label>
                                                <textarea placeholder="Enter Your Message Here" class="form-control form-control-solid" rows="6" name="contact_message">{{  old('contact_message') }}</textarea>
                                            </div>
                                        </div>
                                        <div>
                                            <button class="btn btn-primary border-bottom-left-round px-10">Submit</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                @include('corporate::partials.common-components.link-sidebar')
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.sitekey') }}"></script>
    <script>
        $( document ).ready(function() {
            initDateTimePicker1();
            initDateTimePicker2();
            initContactUsFormValidations();
            generateRecaptcha();
            var _initMixedWidget4 = function () {
                var element = document.getElementById("performanceData");
                var height = parseInt(KTUtil.css(element, 'height'));

                if (!element) {
                    return;
                }

                var options = {
                    series: [{
                        name: 'Net Profit',
                        data: [35, 65, 75, 55, 45, 60, 55]
                    }, {
                        name: 'Revenue',
                        data: [40, 70, 80, 60, 50, 65, 60]
                    }],
                    chart: {
                        type: 'bar',
                        height: height,
                        toolbar: {
                            show: false
                        },
                        sparkline: {
                            enabled: true
                        },
                    },
                    plotOptions: {
                        bar: {
                            horizontal: false,
                            columnWidth: ['30%'],
                            endingShape: 'rounded'
                        },
                    },
                    legend: {
                        show: false
                    },
                    dataLabels: {
                        enabled: false
                    },
                    stroke: {
                        show: true,
                        width: 1,
                        colors: ['transparent']
                    },
                    xaxis: {
                        categories: ['Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
                        axisBorder: {
                            show: false,
                        },
                        axisTicks: {
                            show: false
                        },
                        labels: {
                            style: {
                                colors: KTApp.getSettings()['colors']['gray']['gray-500'],
                                fontSize: '12px',
                                fontFamily: KTApp.getSettings()['font-family']
                            }
                        }
                    },
                    yaxis: {
                        min: 0,
                        max: 100,
                        labels: {
                            style: {
                                colors: KTApp.getSettings()['colors']['gray']['gray-500'],
                                fontSize: '12px',
                                fontFamily: KTApp.getSettings()['font-family']
                            }
                        }
                    },
                    fill: {
                        type: ['solid', 'solid'],
                        opacity: [0.25, 1]
                    },
                    states: {
                        normal: {
                            filter: {
                                type: 'none',
                                value: 0
                            }
                        },
                        hover: {
                            filter: {
                                type: 'none',
                                value: 0
                            }
                        },
                        active: {
                            allowMultipleDataPointsSelection: false,
                            filter: {
                                type: 'none',
                                value: 0
                            }
                        }
                    },
                    tooltip: {
                        style: {
                            fontSize: '12px',
                            fontFamily: KTApp.getSettings()['font-family']
                        },
                        y: {
                            formatter: function (val) {
                                return "$" + val + " thousands"
                            }
                        },
                        marker: {
                            show: false
                        }
                    },
                    colors: ['#ffffff', '#ffffff'],
                    grid: {
                        borderColor: KTApp.getSettings()['colors']['gray']['gray-200'],
                        strokeDashArray: 4,
                        yaxis: {
                            lines: {
                                show: true
                            }
                        },
                        padding: {
                            left: 20,
                            right: 20
                        }
                    }
                };

                var chart = new ApexCharts(element, options);
                chart.render();
            };
            _initMixedWidget4();
        });

        function initDateTimePicker1() {
            $('#schedule-one').daterangepicker({
                "singleDatePicker": true,
                "timePicker": true,
                "timePickerIncrement": 15,
                "minDate": new Date(),
                "autoApply": true,
                "locale": {
                    "format": "MM/DD/YYYY hh:mm A",
                    "separator": " - ",
                    "applyLabel": "Apply",
                    "cancelLabel": "Cancel",
                },
                "linkedCalendars": false,
                "showCustomRangeLabel": false,
                "startDate": "09/21/2021"
            });
            $('#calender-one').click(function() {
                $("#schedule-one").focus();
            });
        }

        function initDateTimePicker2() {
            $('#schedule-two').daterangepicker({
                "singleDatePicker": true,
                "timePicker": true,
                "timePickerIncrement": 15,
                "minDate": new Date(),
                "autoApply": true,
                "locale": {
                    "format": "MM/DD/YYYY hh:mm A",
                    "separator": " - ",
                    "applyLabel": "Apply",
                    "cancelLabel": "Cancel",
                },
                "linkedCalendars": false,
                "showCustomRangeLabel": false,
                "startDate": "09/21/2021"
            });
            $('#calender-two').click(function() {
                    $("#schedule-two").focus();
            });
        }

        function initContactUsFormValidations(){
            const form = document.getElementById('contact-us-form');
            FormValidation.formValidation(form, {
                fields: {
                    first_name: {
                        validators: {
                            notEmpty: {
                                message: 'The first name is required.'
                            },
                            stringLength: {
                                max: 32,
                                message: 'The first name should not be greater than 32 characters long.'
                            },
                            regexp: {
                                regexp: /^[a-zs]+$/i,
                                message: 'The first name can consist of alphabetical characters only.'
                            },
                        }
                    },
                    last_name: {
                        validators: {
                            notEmpty: {
                                message: 'The last name is required.'
                            },
                            stringLength: {
                                max: 32,
                                message: 'The last name should not be greater than 32 characters long.'
                            },
                            regexp: {
                                regexp: /^[a-zs]+$/i,
                                message: 'The last name can consist of alphabetical characters only.'
                            },
                        }
                    },
                    phone_number: {
                        validators: {
                            notEmpty: {
                                enabled: true,
                                message: 'Please enter your phone number.'
                            },
                            stringLength: {
                                min:10,
                                max: 16,
                                message: 'Phone number should not be less than 10 and more than 16 digits long.'
                            },
                            integer: {
                                message: 'Please enter digits only.'
                            }
                        }
                    },
                    email: {
                        validators: {
                            notEmpty: {
                                message: 'The email address is required.'
                            },
                            regexp: {
                                regexp: validationRegex.email,
                                message: 'The email address is not valid.'
                            },
                            stringLength: {
                                max: 256,
                                message: 'Email should not be greater than 256 characters long.'
                            },
                        }
                    },
                    correctional_facility: {
                        validators: {
                            notEmpty: {
                                message: 'The correctinal facility name is required.'
                            },
                            stringLength: {
                                max: 256,
                                message: 'The last name should not be greater than 256 characters long.'
                            },
                        }
                    },
                    position: {
                        validators: {
                            notEmpty: {
                                message: 'The position is required.'
                            },
                            stringLength: {
                                max: 256,
                                message: 'The position should not be greater than 256 characters long.'
                            },
                        }
                    },
                    contact_message: {
                        validators: {
                            notEmpty: {
                                message: 'The message is required.'
                            },
                            stringLength: {
                                max: 256,
                                message: 'The message should not be greater than 256 characters long.'
                            },
                        }
                    },
                    subject: {
                        validators: {
                            callback: {
                                message: 'Please select a subject for your inquiry.',
                                callback: function(input) {
                                    const subject = $('#subject').find(':selected').val();
                                    if (subject == "") {
                                        return false;
                                    } else {
                                        return true;
                                    }
                                }
                            }
                        }
                    },
                    presentation_type: {
                        validators: {
                            callback: {
                                message: 'Please select a presentation type for your inquiry.',
                                callback: function(input) {
                                    const presentation_type = $('#presentation-type').find(':selected').val();
                                    if (presentation_type == "") {
                                        return false;
                                    } else {
                                        return true;
                                    }
                                }
                            }
                        }
                    },
                    virtual_platform: {
                        validators: {
                            callback: {
                                message: 'Please select a virtual platform for your inquiry.',
                                callback: function(input) {
                                    const virtual_platform = $('#virtual-platform').find(':selected').val();
                                    if (virtual_platform == "") {
                                        return false;
                                    } else {
                                        return true;
                                    }
                                }
                            }
                        }
                    },
                    schedule_one: {
                        validators: {
                            notEmpty: {
                                message: 'Schedule 1 date is required.'
                            },
                        }
                    },
                    schedule_two: {
                        validators: {
                            notEmpty: {
                                message: 'Schedule 2 date is required.'
                            },
                        }
                    },
                },
                plugins: {
                    trigger: new FormValidation.plugins.Trigger(),
                    submitButton: new FormValidation.plugins.SubmitButton(),
                    defaultSubmit: new FormValidation.plugins.DefaultSubmit(),
                    bootstrap: new FormValidation.plugins.Bootstrap({
                        eleInvalidClass: '',
                        eleValidClass: '',
                    })
                }
            }).on('core.form.valid', function() {
                generateRecaptcha();
            });
        }

        function generateRecaptcha() {
            grecaptcha.ready(function() {
                grecaptcha.execute("{{ config('services.recaptcha.sitekey') }}", {action: 'inquiry'}).then(function(token) {
                    if (token)
                        document.getElementById('recaptcha').value = token;

                });
            });
        }

    </script>

@endpush
