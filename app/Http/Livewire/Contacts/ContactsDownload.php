<?php

namespace App\Http\Livewire\Contacts;

use App\Models\Company;
use App\Models\Contact;
use Livewire\Component;
use App\Exports\ConBySearch;
use Illuminate\Http\Request;
use App\Exports\ConByCompany;
use App\Exports\ContactsExport;
use App\Exports\ConByCompanySearch;

class ContactsDownload extends Component
{
    public $contact_gender, $first_name, $last_name, $company_name, $title, $phone_number, $email, $name, $created_at;
    public $company_filter;
    public $search_filter, $search_show;

    public function mount($company_filter, $company_name, $search_filter)
    {
        if ($company_filter != 'All') {
            $company = Company::findOrFail($company_filter);
            $company = $company->company_name;
        } else {
            $company = $company_filter;
        }

        if ($search_filter == 'search-null') {
            $search_show = '';
        } elseif ($search_filter != 'search-null') {
            $search_show = $search_filter;
        }

        $this->company_filter = $company_filter;
        $this->company_name = $company;
        $this->search_filter = $search_filter;
        $this->search_show = $search_show;
    }
    public function render()
    {
        if ($this->search_filter != 'search-null'){
            if ($this->company_filter != 'All') {
                $contacts = Contact::where('company_id', $this->company_filter)->whereAny(['first_name', 'last_name'], 'LIKE', "%$this->search_filter%")->paginate(10);
                $company = $this->company_name;
            } else {
                $contacts = Contact::orderBy('first_name')->whereAny(['first_name', 'last_name'], 'LIKE', "%$this->search_filter%")->paginate(10);
                $company = $this->company_filter;
            }
        } elseif ($this->search_filter == 'search-null') {
            if ($this->company_filter != 'All') {
                $contacts = Contact::where('company_id', $this->company_filter)->paginate(10);
                $company = $this->company_name;
            } else {
                $contacts = Contact::orderBy('first_name')->paginate(10);
                $company = $this->company_filter;
            }
        }
        return view('livewire.contacts.contacts-download', ['contacts' => $contacts, 'company' => $company]);
    }

    public function download(Request $request)
    {
        $company_id = $request->company_filter;
        $company_name = $request->company_name;
        $search = $request->search_filter;

        if ($search == 'search-null') {
            if ($company_id != 'All') {
                return (new ConByCompany)->forCompany($company_id)->download('contacts.xlsx');
            } else {
                return (new ContactsExport)->download('contacts.xlsx');
            }
        } elseif ($search != 'search-null') {
            if ($company_id != 'All') {
                return (new ConByCompanySearch)->forCompany($company_id)->forSearch($search)->download('contacts.xlsx');
            } else {
                return (new ConBySearch)->forSearch($search)->download('contacts.xlsx');
            }
        }
    }
}
