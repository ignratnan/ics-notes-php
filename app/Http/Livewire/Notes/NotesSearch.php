<?php

namespace App\Http\Livewire\Notes;

use App\Models\Event;
use App\Models\Company;
use Livewire\Component;
use Illuminate\Http\Request;

class NotesSearch extends Component
{
    public $event_filter;
    public $event_name;
    public $company_filter;
    public $company_name;
    public $input_status = 0;
    public $invalid_symbols = array(' # ', ' % ', ' _ ', ' \ ', ' / ', ' . ', ' ? ');

    public function render()
    {
        $companies = Company::all()->sortBy('company_name');
        $events = Event::all();
        return view('livewire.notes.notes-search', ['companies' => $companies, 'events' => $events]);
    }

    public function search(Request $request)
    {
        $this->event_filter = $request->event_filter;
        $this->company_filter = $request->company_filter;

        if ($this->event_filter != 'All') {
            $event = Event::findOrFail($this->event_filter);
            $event_name = $event->event_name;
            $e_length = strlen($event_name);
            for ($i = 0; $i < $e_length; $i++) {
                if ($event_name[$i] == '/'){
                    $event_name = str_replace('/', '_', $event_name);
                    break;
                }
            }
            $this->event_name = $event_name;
        } else {
            $this->event_filter = 'All';
            $this->event_name = 'All';
        }

        if ($this->company_filter != 'All') {
            $company = Company::findOrFail($this->company_filter);
            $company_name = $company->company_name;
            $c_length = strlen($company_name);
            for ($i = 0; $i < $c_length; $i++) {
                if ($company_name[$i] == '/'){
                    $company_name = str_replace('/', '_', $company_name);
                    break;
                }
            }
            $this->company_name = $company_name;
        } else {
            $this->company_filter = 'All';
            $this->company_name = 'All';
        }
        
        if (is_null($request->search_filter)) {
            $search_filter = "search-null";
            $this->input_status = 1;
        } else {
            $search_filter = $request->search_filter;
            $s_length = strlen($search_filter);
            for ($i = 0; $i < $s_length; $i++) {
                $s_char = ' '.$search_filter[$i].' ';
                if (in_array($s_char, $this->invalid_symbols)) {
                    $this->input_status = 0;
                } else {
                    $this->input_status = 1;
                }
            } 

        }
        $this->search_filter = $search_filter;
        
        if ($this->input_status == 1){
            return redirect('/notes-download/'.$this->event_filter.'/'.$this->event_name.'/'.$this->company_filter.'/'.$this->company_name.'/'.$this->search_filter);
        } elseif ($this->input_status == 0) {
            return redirect('/notes-search');
        }
    }
}
