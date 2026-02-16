<?php

namespace App\Http\Livewire\Notes;

use Livewire\WithPagination;
use Livewire\Component;
use App\Models\Note;
use App\Models\Event;
use App\Models\Contact;
use App\Models\Company;
use Illuminate\Http\Request;

class FormInputNote extends Component
{
    public $companies, $contacts;
    public $title, $body, $note_id, $company_id, $event_id,$contact_id = 0;

    //S-New
    public $contacts1, $contacts2, $contacts3, $contacts4, $contacts5;
    public $contact1id, $contact2id, $contact3id, $contact4id, $contact5id;
    public $contact1view = 0;
    public $contact2view = 0;
    public $contact3view = 0;
    public $contact4view = 0;
    public $contact5view = 0;
    public $add_contact = 0;
    public $rem_contact = 0;
    public $contacts_count = 0;
    public $show_contacts = 1;
    //E-New

    public function mount()
    {
        $this->companies = Company::orderBy('company_name')->get();
        $this->contacts = collect();
        
        //S-New
        $this->contacts1 = collect();
        $this->contacts2 = collect();
        $this->contacts3 = collect();
        $this->contacts4 = collect();
        $this->contacts5 = collect();
        //E-New
    }

    /*
    public function updatedCompanyId($companies)
    {
        if (!is_null($companies)) {
            $this->contacts = Contact::where('company_id', $companies)->get();
        }
    }
    */

    //S-New
    public function updatedCompanyId($company_id)
    {
        if ($company_id != 0) {
            $this->contact1id = 0;
            $this->contacts1 = Contact::where('company_id', $company_id)->get();
            $this->contact1view = 1;
            $this->contact2id = 0;
            $this->contacts2 = [];
            $this->contact2view = 0;
            $this->contact3id = 0;
            $this->contacts3 = [];
            $this->contact3view = 0;
            $this->contact4id = 0;
            $this->contacts4 = [];
            $this->contact4view = 0;
            $this->contact5id = 0;
            $this->contacts5 = [];
            $this->contact5view = 0;
            $this->contacts_count = count($this->contacts1);
            $this->show_contacts = 1;
        } else {
            $this->contact1id = 0;
            $this->contacts1 = [];
            $this->contact1view = 0;
            $this->contact2id = 0;
            $this->contacts2 = [];
            $this->contact2view = 0;
            $this->contact3id = 0;
            $this->contacts3 = [];
            $this->contact3view = 0;
            $this->contact4id = 0;
            $this->contacts4 = [];
            $this->contact4view = 0;
            $this->contact5id = 0;
            $this->contacts5 = [];
            $this->contact5view = 0;
            $this->contacts_count = 0;
            $this->show_contacts = 1;
        }
    }

    public function updatedContact1Id($contact1id)
    {
        if ($contact1id != 0) {
            $this->contact2id = 0;
            $this->contacts2 = Contact::where('company_id', $this->company_id)->whereNot('id', $contact1id)->get();
            $this->contact2view = 0;
            $this->contact3id = 0;
            $this->contacts3 = [];
            $this->contact3view = 0;
            $this->contact4id = 0;
            $this->contacts4 = [];
            $this->contact4view = 0;
            $this->contact5id = 0;
            $this->contacts5 = [];
            $this->contact5view = 0;
            $this->show_contacts = 1;
            $this->add_contact = 1;
        } else {
            $this->contact2id = 0;
            $this->contacts2 = [];
            $this->contact2view = 0;
            $this->contact3id = 0;
            $this->contacts3 = [];
            $this->contact3view = 0;
            $this->contact4id = 0;
            $this->contacts4 = [];
            $this->contact4view = 0;
            $this->contact5id = 0;
            $this->contacts5 = [];
            $this->contact5view = 0;
            $this->show_contacts = 1;
            $this->add_contact = 0;
        }
    }

    public function updatedContact2Id($contact2id)
    {
        if ($contact2id != 0) {
            $this->contact3id = 0;
            $this->contacts3 = Contact::where('company_id', $this->company_id)->whereNot('id', $this->contact1id)->whereNot('id', $contact2id)->get();
            $this->contact3view = 0;
            $this->contact4id = 0;
            $this->contacts4 = [];
            $this->contact4view = 0;
            $this->contact5id = 0;
            $this->contacts5 = [];
            $this->contact5view = 0;
            $this->show_contacts = 2;
            $this->add_contact = 1;
        } else {
            $this->contact3id = 0;
            $this->contacts3 = [];
            $this->contact3view = 0;
            $this->contact4id = 0;
            $this->contacts4 = [];
            $this->contact4view = 0;
            $this->contact5id = 0;
            $this->contacts5 = [];
            $this->contact5view = 0;
            $this->show_contacts = 2;
            $this->add_contact = 0;
        }
    }

    public function updatedContact3Id($contact3id)
    {
        if ($contact3id != 0) {
            $this->contact4id = 0;
            $this->contacts4 = Contact::where('company_id', $this->company_id)->whereNot('id', $this->contact1id)->whereNot('id', $this->contact2id)->whereNot('id', $contact3id)->get();
            $this->contact4view = 0;
            $this->contact5id = 0;
            $this->contacts5 = [];
            $this->contact5view = 0;
            $this->show_contacts = 3;
            $this->add_contact = 1;
        } else {
            $this->contact4id = 0;
            $this->contacts4 = [];
            $this->contact4view = 0;
            $this->contact5id = 0;
            $this->contacts5 = [];
            $this->contact5view = 0;
            $this->show_contacts = 3;
            $this->add_contact = 0;
        }
    }

    public function updatedContact4Id($contact4id)
    {
        if ($contact4id != 0) {
            $this->contact5id = 0;
            $this->contacts5 = Contact::where('company_id', $this->company_id)->whereNot('id', $this->contact1id)->whereNot('id', $this->contact2id)->whereNot('id', $this->contact3id)->whereNot('id', $contact4id)->get();
            $this->contact5view = 0;
            $this->show_contacts = 4;
            $this->add_contact = 1;
        } else {
            $this->contact5id = 0;
            $this->contacts5 = [];
            $this->contact5view = 0;
            $this->show_contacts = 4;
            $this->add_contact = 0;
        }
    }

    public function addContact()
    {
        if ($this->show_contacts == 1 and $this->show_contacts < $this->contacts_count and $this->show_contacts < 5) {
            $this->contact2id = 0;
            $this->contacts2 = Contact::where('company_id', $this->company_id)->whereNot('id', $this->contact1id)->get();
            $this->contact2view = 1;
            $this->add_contact = 0;
            $this->show_contacts ++;
        } elseif ($this->show_contacts == 2 and $this->show_contacts < $this->contacts_count and $this->show_contacts <= 5) {
            $this->contact3id = 0;
            $this->contacts3 = Contact::where('company_id', $this->company_id)->whereNot('id', $this->contact1id)->whereNot('id', $this->contact2id)->get();
            $this->contact3view = 1;
            $this->show_contacts ++;
            $this->add_contact = 0;
        } elseif ($this->show_contacts == 3 and $this->show_contacts < $this->contacts_count and $this->show_contacts <= 5) {
            $this->contact4id = 0;
            $this->contacts4 = Contact::where('company_id', $this->company_id)->whereNot('id', $this->contact1id)->whereNot('id', $this->contact2id)->whereNot('id', $this->contact3id)->get();
            $this->contact4view = 1;
            $this->show_contacts ++;
            $this->add_contact = 0;
        } elseif ($this->show_contacts == 4 and $this->show_contacts < $this->contacts_count and $this->show_contacts <= 5) {
            $this->contact5id = 0;
            $this->contacts5 = Contact::where('company_id', $this->company_id)->whereNot('id', $this->contact1id)->whereNot('id', $this->contact2id)->whereNot('id', $this->contact3id)->whereNot('id', $this->contact4id)->get();
            $this->contact5view = 1;
            $this->show_contacts ++;
            $this->add_contact = 0;
        } 
    }

    public function remContact()
    {
        if ($this->show_contacts == 5 and $this->show_contacts > 1) {
            $this->contact5view = 0;
            $this->contacts5 = [];
            $this->contact5id = 0;
            $this->add_contact = 1;
            $this->show_contacts --;
        } elseif ($this->show_contacts == 4 and $this->show_contacts > 1) {
            $this->contact4view = 0;
            $this->contacts4 = [];
            $this->contact4id = 0;
            $this->add_contact = 1;
            $this->show_contacts --;
        } elseif ($this->show_contacts == 3 and $this->show_contacts > 1) {
            $this->contact3view = 0;
            $this->contacts3 = [];
            $this->contact3id = 0;
            $this->add_contact = 1;
            $this->show_contacts --;
        } elseif ($this->show_contacts == 2 and $this->show_contacts > 1) {
            $this->contact2view = 0;
            $this->contacts2 = [];
            $this->contact2id = 0;
            $this->add_contact = 1;
            $this->show_contacts --;
        }
    }
    //E-New

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    public function store()
    {
        $this->validate([
            'event_id' => 'required',
            'contact1id' => 'required',
            'company_id' => 'required',
            'title' => 'required',
            'body' => 'required',
        ]);
   
        Note::updateOrCreate(['id' => $this->note_id], [
            'user_id' => $this->user = auth()->user()->id,
            'event_id' => $this->event_id,
            'contact_id' => $this->contact_id,
            'contact1id' => $this->contact1id,
            'contact2id' => $this->contact2id,
            'contact3id' => $this->contact3id,
            'contact4id' => $this->contact4id,
            'contact5id' => $this->contact5id,
            'company_id' => $this->company_id,
            'title' => $this->title,
            'body' => $this->body
        ]);
  
        session()->flash('message', 
            $this->note_id ? 'Note Updated Successfully.' : 'Note Created Successfully.');
        
        return redirect()->to('/notes');
    }

    public function render()
    {
        $this->events = Event::orderBy('event_name')->get();
        return view('livewire.notes.form-input-note');
    }
}
