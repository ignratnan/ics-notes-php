<?php

namespace App\Http\Livewire\Companies;

use App\Models\Company;
use Livewire\Component;
use App\Exports\ComByType;
use App\Exports\ComBySearch;
use Illuminate\Http\Request;
use App\Exports\ComByCountry;
use App\Exports\ComByTypeSearch;
use App\Exports\CompaniesExport;
use App\Exports\ComByCountryType;
use App\Exports\ComByCountrySearch;
use App\Exports\ComByCountryTypeSearch;




class CompaniesDownload extends Component
{
    //
    public $company_name, $company_country, $agent_type, $business_source, $name, $created_at;
    
    public $country_filter;
    public $type_filter;
    public $search_filter, $search_show;


    public function mount(string $country_filter, string $type_filter, string $search_filter)
    {
        $c_length = strlen($country_filter);
        for ($i = 0; $i < $c_length; $i++) {
            if ($country_filter[$i] == '+'){
                $country_filter = str_replace('+', ' ', $country_filter);
                break;
            }
        }

        $t_length = strlen($type_filter);
        for ($j = 0; $j < $t_length; $j++) {
            if ($type_filter[$j] == '+'){
                $type_filter = str_replace('+', ' ', $type_filter);
                break;
            }
        }

        if ($search_filter == 'search-null') {
            $search_show = '';
        } elseif ($search_filter != 'search-null') {
            $search_show = $search_filter;
        }

        $this->country_filter = $country_filter;
        $this->type_filter = $type_filter;
        $this->search_filter = $search_filter;
        $this->search_show = $search_show;
    }

    public function render()
    {
        if ($this->search_filter != 'search-null'){
            if ($this->country_filter != 'All' and $this->type_filter != 'All') {
                $companies = Company::where('company_country', $this->country_filter)->where('agent_type', $this->type_filter)->whereAny(['company_name'], 'LIKE', "%$this->search_filter%")->paginate(10);
            } elseif ($this->country_filter != 'All' and $this->type_filter == 'All') {
                $companies = Company::where('company_country', $this->country_filter)->whereAny(['company_name'], 'LIKE', "%$this->search_filter%")->paginate(10);
            } elseif ($this->country_filter == 'All' and $this->type_filter != 'All') {
                $companies = Company::where('agent_type', $this->type_filter)->whereAny(['company_name'], 'LIKE', "%$this->search_filter%")->paginate(10);
            } else {
                $companies = Company::orderBy('company_name')->whereAny(['company_name'], 'LIKE', "%$this->search_filter%")->paginate(10);
            }
        } elseif ($this->search_filter == 'search-null') {
            if ($this->country_filter != 'All' and $this->type_filter != 'All') {
                $companies = Company::where('company_country', $this->country_filter)->where('agent_type', $this->type_filter)->paginate(10);
            } elseif ($this->country_filter != 'All' and $this->type_filter == 'All') {
                $companies = Company::where('company_country', $this->country_filter)->paginate(10);
            } elseif ($this->country_filter == 'All' and $this->type_filter != 'All') {
                $companies = Company::where('agent_type', $this->type_filter)->paginate(10);
            } else {
                $companies = Company::orderBy('company_name')->paginate(10);
            }
        }
        return view('livewire.companies.companies-download', ['companies' => $companies]);
    }


    public function download(Request $request)
    {
        $country = $request->country_filter;
        $type = $request->type_filter;
        $search = $request->search_filter;
        if ($search == 'search-null') {
            if ($country != 'All' and $type != 'All') {
                return (new ComByCountryType)->forCountry($country)->forType($type)->download('companies.xlsx');
            } elseif ($country != 'All' and $type == 'All') {
                return (new ComByCountry)->forCountry($country)->download('companies.xlsx');
            } elseif ($country == 'All' and $type != 'All') {
                return (new ComByType)->forType($type)->download('companies.xlsx');
            } elseif ($country == 'All' and $type == 'All') {
                return (new CompaniesExport)->download('companies.xlsx');
            }
        } elseif ($search != 'search-null') {
            if ($country != 'All' and $type != 'All') {
                return (new ComByCountryTypeSearch)->forCountry($country)->forType($type)->forSearch($search)->download('companies.xlsx');
            } elseif ($country != 'All' and $type == 'All') {
                return (new ComByCountrySearch)->forCountry($country)->forSearch($search)->download('companies.xlsx');
            } elseif ($country == 'All' and $type != 'All') {
                return (new ComByTypeSearch)->forType($type)->forSearch($search)->download('companies.xlsx');
            } elseif ($country == 'All' and $type == 'All') {
                return (new ComBySearch)->forSearch($search)->download('companies.xlsx');
            }
        }
    }
}
