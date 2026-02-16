<?php

namespace App\Http\Livewire\Notes;

use App\Models\Note;
use App\Models\Event;
use App\Models\Company;
use Livewire\Component;
use App\Exports\NotByEvent;
use App\Exports\NotBySearch;
use App\Exports\NotesExport;
use Illuminate\Http\Request;
use App\Exports\NotByCompany;
use App\Exports\NotByEventSearch;
use App\Exports\NotByEventCompany;
use App\Exports\NotByCompanySearch;
use App\Exports\NotByEventCompanySearch;

class NotesDownload extends Component
{
    public $event_name, $company_name, $first_name, $last_name, $title, $body, $name, $created_at;

    public $search_filter, $search_show;

    public function mount($event_filter, $event_name, $company_filter, $company_name, $search_filter)
    {
        if ($event_filter != 'All') {
            $event = Event::findOrFail($event_filter);
            $event = $event->event_name;
        } else {
            $event = $event_filter;
        }
        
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

        $this->event_filter = $event_filter;
        $this->event_name = $event;
        $this->company_filter = $company_filter;
        $this->company_name = $company;
        $this->search_filter = $search_filter;
        $this->search_show = $search_show;
    }
    public function render()
    {
        if ($this->search_filter != 'search-null'){
            if ($this->event_filter != 'All' and $this->company_filter != 'All') {
                $notes = Note::where('event_id', $this->event_filter)->where('company_id', $this->company_filter)->whereAny(['title'], 'LIKE', "%$this->search_filter%")->paginate(10);
            } elseif ($this->event_filter != 'All' and $this->company_filter == 'All') {
                $notes = Note::where('event_id', $this->event_filter)->whereAny(['title'], 'LIKE', "%$this->search_filter%")->paginate(10);
            } elseif ($this->event_filter == 'All' and $this->company_filter != 'All') {
                $notes = Note::where('company_id', $this->company_filter)->whereAny(['title'], 'LIKE', "%$this->search_filter%")->paginate(10);
            } else {
                $notes = Note::orderBy('created_at', 'DESC')->whereAny(['title'], 'LIKE', "%$this->search_filter%")->paginate(10);
            }
        } elseif ($this->search_filter == 'search-null') {
            if ($this->event_filter != 'All' and $this->company_filter != 'All') {
                $notes = Note::where('event_id', $this->event_filter)->where('company_id', $this->company_filter)->paginate(10);
            } elseif ($this->event_filter != 'All' and $this->company_filter == 'All') {
                $notes = Note::where('event_id', $this->event_filter)->paginate(10);
            } elseif ($this->event_filter == 'All' and $this->company_filter != 'All') {
                $notes = Note::where('company_id', $this->company_filter)->paginate(10);
            } else {
                $notes = Note::orderBy('created_at', 'DESC')->paginate(10);
            }
        }
        return view('livewire.notes.notes-download', ['notes' => $notes]);
    }

    public function download(Request $request)
    {
        $event = $request->event_filter;
        $company = $request->company_filter;
        $search = $request->search_filter;

        if ($search == 'search-null') {
            if ($event != 'All' and $company != 'All') {
                return (new NotByEventCompany)->forEvent($event)->forCompany($company)->download('notes.xlsx');
            } elseif ($event != 'All' and $company == 'All') {
                return (new NotByEvent)->forEvent($event)->download('notes.xlsx');
            } elseif ($event == 'All' and $company != 'All') {
                return (new NotByCompany)->forCompany($company)->download('notes.xlsx');
            } else {
                return (new NotesExport)->download('notes.xlsx');
            }
        } elseif ($search != 'search-null') {
            if ($event != 'All' and $company != 'All') {
                return (new NotByEventCompanySearch)->forEvent($event)->forCompany($company)->forSearch($search)->download('notes.xlsx');
            } elseif ($event != 'All' and $company == 'All') {
                return (new NotByEventSearch)->forEvent($event)->forSearch($search)->download('notes.xlsx');
            } elseif ($event == 'All' and $company != 'All') {
                return (new NotByCompanySearch)->forCompany($company)->forSearch($search)->download('notes.xlsx');
            } else {
                return (new NotBySearch)->forSearch($search)->download('notes.xlsx');
            }
        }
    }
}
