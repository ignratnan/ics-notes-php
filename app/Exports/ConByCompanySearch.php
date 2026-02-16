<?php

namespace App\Exports;

use App\Models\Contact;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ConByCompanySearch implements FromQuery, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    use Exportable;

    public $company;
    public $search;

    public function forCompany($company)
    {
        $this->company = $company;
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
        $data = Contact::query()->where('company_id', $this->company)->whereAny(['first_name', 'last_name'], 'LIKE', "%$this->search%");
        return $data;
    }

    public function headings(): array
    {
        return [
            [
            '##',
            'CONTACTS'
            ],
            [
            'No',
            'Name',
            'Gender',
            'Title',
            'Company',
            'Phone',
            'Email',
            'Creator',
            'Created Date',
            ]
        ];
    }

    public function map($contact): array
    {
        static $number = 1;
    
        return [
            $number++,
            $contact->first_name.' '.$contact->last_name,
            $contact->contact_gender,
            $contact->title,
            $contact->company->company_name,
            $contact->phone_number,
            $contact->email,
            $contact->user->name,
            $contact->created_at->format('d-m-Y'), 
        ];
    }
}
