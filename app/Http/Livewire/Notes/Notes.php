<?php
namespace App\Http\Livewire\Notes;

use App\Mail\SendMail;
use Livewire\WithPagination;
use Livewire\Component;
use App\Models\Note;
use App\Models\Event;
use App\Models\Contact;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class Notes extends Component
{
    use WithPagination;
    public $title, $body, $note_id;
    public $isOpen = 0;

    public $companies, $contacts, $search;
    public $company_id, $event_id,$contact_id;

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
    public function render()
    {
        return view('livewire.notes.notes', [
            'notes' => Note::where('user_id', auth()->user()->id)->orderBy('created_at', 'DESC')->filter(request(['search']))->paginate(5)
        ]);
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    public function create()
    {
        $this->resetInputFields();
        $this->openModal();
    }


    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    public function openModal()
    {
        $this->isOpen = true;
    }
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    public function closeModal()
    {
        $this->isOpen = false;
    }
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    private function resetInputFields(){
        $this->user_id = '';
        $this->event_id = '';
        $this->contact_id = '';
        $this->contact1id = '';
        $this->contact2id = '';
        $this->contact3id = '';
        $this->contact4id = '';
        $this->contact5id = '';
        $this->company_id = '';
        $this->title = '';
        $this->body = '';
    }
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
            'contact_id' => 0,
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
  
        $this->closeModal();
        $this->resetInputFields();
    }
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    public function edit($id)
    {
        $note = Note::findOrFail($id);
        // dd($note);
        $this->events = Event::orderBy('event_name')->get();
        $this->companies = Company::orderBy('company_name')->get();
        $this->contacts = Contact::where('company_id', $note->company_id)->get();
        $this->note_id = $id;
        $this->event_id = $note->event_id;
        $this->contact_id = $note->contact_id;
        $this->contact1id = $note->contact1id;
        $this->contact2id = $note->contact2id;
        $this->contact3id = $note->contact3id;
        $this->contact4id = $note->contact4id;
        $this->contact5id = $note->contact5id;
        $this->company_id = $note->company_id;
        $this->title = $note->title;
        $this->body = $note->body;
        
        if ($this->contact_id != 0) {
            $this->contact1id = $this->contact_id;
        }

        if ($this->contact1id != 0) {
            $this->contacts1 = Contact::where('company_id', $this->company_id)->get();
            $this->contact1view = 1;
            $this->show_contacts = 1;
            $this->contacts_count = count($this->contacts1);
            $this->add_contact = 1;
            $this->rem_contact = 0;
        }
        if ($this->contact2id != 0) {
            $this->contacts2 = Contact::where('company_id', $this->company_id)->whereNot('id', $this->contact1id)->get();
            $this->contact2view = 1;
            $this->show_contacts = 2;
            $this->add_contact = 1;
            $this->rem_contact = 1;
        }
        if ($this->contact3id != 0) {
            $this->contacts3 = Contact::where('company_id', $this->company_id)->whereNot('id', $this->contact1id)->whereNot('id', $this->contact2id)->get();
            $this->contact3view = 1;
            $this->show_contacts = 3;
            $this->add_contact = 1;
            $this->rem_contact = 1;
        }
        if ($this->contact4id != 0) {
            $this->contacts4 = Contact::where('company_id', $this->company_id)->whereNot('id', $this->contact1id)->whereNot('id', $this->contact2id)->whereNot('id', $this->contact3id)->get();
            $this->contact4view = 1;
            $this->show_contacts = 4;
            $this->add_contact = 1;
            $this->rem_contact = 1;
        }
        if ($this->contact5id != 0) {
            $this->contacts5 = Contact::where('company_id', $this->company_id)->whereNot('id', $this->contact1id)->whereNot('id', $this->contact2id)->whereNot('id', $this->contact3id)->whereNot('id', $this->contact4id)->get();
            $this->contact5view = 1;
            $this->show_contacts = 5;
            $this->add_contact = 0;
            $this->rem_contact = 1;
        }

        $this->openModal();
    }

     /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    public function delete($id)
    {
        $note = Note::where('user_id', auth()->user()->id)->find($id)->delete();
        if($note != null){
            $note->delete();
            session()->flash('message', 'Event Deleted Successfully.');
        }
        session()->flash('warning', 'Events can only be deleted by the creator');
    }
}