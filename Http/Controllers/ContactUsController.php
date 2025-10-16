<?php

namespace Modules\Corporate\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Mail;
use Modules\Corporate\Emails\ContactUsMailable;
use Modules\Corporate\Http\Requests\CreateContactUsRequest;

class ContactUsController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        return view('corporate::contact-us.index');
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('corporate::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('corporate::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('corporate::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        //
    }

    /**
     * Function to send email for corporate inquiry
     * 1. If recaptcha is valid:
     * 1.a. Prepare information with requested data
     * 1.b. Send email
     * 1.c. Redirect to contact form page with success message
     * 2. Else:
     * 2.a. Redirect to contact form page with error message
     */
    public function sendEmail(CreateContactUsRequest $request) {
        if(verifyRecaptchaV3($request->recaptcha, $request->ip())){
            $information = [
                "First Name"                => $request->first_name,
                "Last Name"                 => $request->last_name,
                "Phone Number"              => $request->phone_number,
                "Email Address"             => $request->email,
                "Correctional Facility"     => $request->correctional_facility,
                "Position"                  => $request->position,
                "Subject"                   => $request->subject,
                "Availability Option - 1"   => Carbon::parse($request->schedule_one)->format('D, F d Y h:i:s A'),
                "Availability Option - 2"   => Carbon::parse($request->schedule_two)->format('D, F d Y h:i:s A'),
                "Presentation Type"         => $request->presentation_type,
                "Virtual Platform / Method" => $request->virtual_platform,
                "Contact Message"           => $request->contact_message
            ];
            Mail::queue(new ContactUsMailable($information));
            return redirect(route('corporate.help-center.contact-us.index'))->with(['success' => 'Your inquiry has been submitted successfully.']);
        }
        return redirect(route('corporate.help-center.contact-us.index'))->with(['error' => 'Recaptcha has expired. Please refresh and try again']);
    }
}
