<?php

namespace App\Exports;

use App\Models\Company;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ComByCountryTypeSearch implements FromQuery, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    use Exportable;

    public $country;
    public $type;
    public $search;

    public function forCountry($country)
    {
        $this->country = $country;
        return $this;
    }

    public function forType($type)
    {
        $this->type = $type;
        return $this;
    }

    public function forSearch($search)
    {
        $this->search = $search;
        return $this;
    }

    public function query()
    {
        //
        $data = Company::query()->where('company_country', $this->country)->where('agent_type', $this->type)->whereAny(['company_name'], 'LIKE', "%$this->search%");
        return $data;
    }

    public function headings(): array
    {
        return [
            [
            '##',
            'COMPANIES'
            ],
            [
            'No',
            'Name',
            'Country',
            'Agent Type',
            'Business Source',
            'Details',
            'Creator',
            'Created Date',
            ]
        ];
    }

    public function map($company): array
    {
        static $number = 1;
    
        return [
            $number++,
            $company->company_name,
            $company->company_country,
            $company->agent_type,
            $company->business_source,
            str_replace('&nbsp;',' ',htmlspecialchars_decode(strip_tags(str_replace('<br>',' ',$company->company_notes)))),
            $company->user->name,
            $company->created_at->format('d-m-Y'), 
        ];
    }
}
