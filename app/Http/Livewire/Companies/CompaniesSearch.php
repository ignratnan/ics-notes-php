<?php

namespace App\Http\Livewire\Companies;

use Livewire\Component;
use Illuminate\Http\Request;

class CompaniesSearch extends Component
{
    public $country_filter, $type_filter, $search_filter;

    public $input_status = 0;
    public $invalid_symbols = array(' # ', ' % ', ' _ ', ' \ ', ' / ', ' . ', ' ? ');
    
    public function render()
    {
        return view('livewire.companies.companies-search');
    }

    public function search(Request $request)
    {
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

        $this->country_filter = $request->country_filter;
        $this->type_filter = $request->type_filter;
        $this->search_filter = $search_filter;
        if ($this->input_status == 1){
            return redirect('/companies-download/'.$this->country_filter.'/'.$this->type_filter.'/'.$this->search_filter);
        } elseif ($this->input_status == 0) {
            return redirect('/companies-search');
        }
    }
}
