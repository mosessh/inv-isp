<?php

namespace App\Http\Controllers;

use App\Models\SmsTemplate;
use Illuminate\Http\Request;

class SmsTemplateController extends Controller
{
    public function index()
    {
        $smsTemplates = SmsTemplate::all();
        return view('sms-templates.index', compact('smsTemplates'));
    }

    public function create()
    {
        return view('sms-templates.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'body' => 'required|string',
        ]);

        SmsTemplate::create($request->all());

        return redirect()->route('sms-templates.index')->with('success', 'SMS Template created successfully.');
    }

    public function show(SmsTemplate $smsTemplate)
    {
        return view('sms-templates.show', compact('smsTemplate'));
    }

    public function edit(SmsTemplate $smsTemplate)
    {
        return view('sms-templates.edit', compact('smsTemplate'));
    }

    public function update(Request $request, SmsTemplate $smsTemplate)
    {
        $request->validate([
            'title' => 'required|string',
            'body' => 'required|string',
        ]);

        $smsTemplate->update($request->all());

        return redirect()->route('sms-templates.index')->with('success', 'SMS Template updated successfully.');
    }

    public function destroy(SmsTemplate $smsTemplate)
    {
        $smsTemplate->delete();
        return redirect()->route('sms-templates.index')->with('success', 'SMS Template deleted successfully.');
    }
}
