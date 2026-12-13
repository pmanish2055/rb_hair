<?php

namespace App\Http\Controllers\SuperAdmin\Email;

use App\Http\Controllers\Controller;
use App\Http\Requests\SuperAdmin\Email\EmailTemplateRequest;
use App\Models\Model\SuperAdmin\Email\EmailTemplate;
use Kamaln7\Toastr\Facades\Toastr;

class EmailTemplateController extends Controller
{
    public function index()
    {
        $templates = EmailTemplate::orderBy('service_key')->paginate(20);
        $show_search = 'yes';

        return view('super-admin.email.templates.index', compact('templates', 'show_search'));
    }

    public function create()
    {
        $existingKeys = EmailTemplate::pluck('service_key')->all();
        $services = collect(EmailTemplate::serviceOptions())
            ->except($existingKeys)
            ->all();

        return view('super-admin.email.templates.create', compact('services'));
    }

    public function store(EmailTemplateRequest $request)
    {
        $data = $request->only(['service_key', 'subject', 'body', 'is_enabled']);

        if (EmailTemplate::create($data)) {
            Toastr::success('Email template created successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('email-template.index');
        }

        Toastr::error('Problem in creating email template', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
        return back()->withInput();
    }

    public function edit($id)
    {
        $template = EmailTemplate::findOrFail($id);

        return view('super-admin.email.templates.edit', compact('template'));
    }

    public function update(EmailTemplateRequest $request, $id)
    {
        $template = EmailTemplate::findOrFail($id);
        $data = $request->only(['service_key', 'subject', 'body', 'is_enabled']);

        if ($template->update($data)) {
            Toastr::success('Email template updated successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
        } else {
            Toastr::error('Problem in updating email template', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
        }

        return redirect()->route('email-template.index');
    }

    public function destroy($id)
    {
        EmailTemplate::findOrFail($id)->delete();

        Toastr::success('Email template deleted successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
        return redirect()->route('email-template.index');
    }

    public function search()
    {
        $key = trim((string) request('key', ''));
        $templates = EmailTemplate::where('subject', 'LIKE', '%' . $key . '%')
            ->orWhere('service_key', 'LIKE', '%' . $key . '%')
            ->orderBy('service_key')
            ->paginate(20);
        $show_search = 'yes';

        return view('super-admin.email.templates.index', compact('templates', 'show_search'));
    }
}
