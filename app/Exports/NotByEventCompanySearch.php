<?php

namespace App\Exports;

use App\Models\Note;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class NotByEventCompanySearch implements FromQuery, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    use Exportable;

    public $event;
    public $company;
    public $search;

    public function forEvent($event)
    {
        $this->event = $event;
        return $this;
    }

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
        $data = Note::query()->where('event_id', $this->event)->where('company_id', $this->company)->whereAny(['title'], 'LIKE', "%$this->search%");
        return $data;
    }

    public function headings(): array
    {
        return [
            [
            '##',
            'NOTES'
            ],
            [
            'No',
            'Title',
            'Note',
            'Company',
            'Contact',
            'Event',
            'Creator',
            'Created Date',
            ]
        ];
    }

    public function map($note): array
    {
        static $number = 1;
        if ($note->contact_id == 0) {
            $contacts_name ='';
            if ($note->contact1id != 0) {
                $contact1 = $note->contact1->first_name." ".$note->contact1->last_name;
                $contacts_name = $contact1;
            }

            if ($note->contact2id != 0) {
                $contact2 = $note->contact2->first_name." ".$note->contact2->last_name;
                $contacts_name = $contacts_name.", ".$contact2;
            }

            if ($note->contact3id != 0) {
                $contact3 = $note->contact3->first_name." ".$note->contact3->last_name;
                $contacts_name = $contacts_name.", ".$contact3;
            }

            if ($note->contact4id != 0) {
                $contact4 = $note->contact4->first_name." ".$note->contact4->last_name;
                $contacts_name = $contacts_name.", ".$contact4;
            }

            if ($note->contact5id != 0) {
                $contact5 = $note->contact5->first_name." ".$note->contact5->last_name;
                $contacts_name = $contacts_name.", ".$contact5;
            }
        } else {
            $contacts_name = $note->contact->first_name." ".$note->contact->last_name;
        }
    
        return [
            $number++,
            $note->title,
            str_replace('&nbsp;',' ',htmlspecialchars_decode(strip_tags($note->body))),
            $note->company->company_name,
            $contacts_name,
            $note->event->event_name,
            $note->user->name,
            $note->created_at->format('d-m-Y'), 
        ];
    }
}
