<?php

use App\Http\Livewire\Notes\Notes;
use App\Http\Livewire\Events\Events;
use App\Http\Livewire\Contacts\Contacts;
use App\Http\Livewire\Contacts\allContacts;
use App\Http\Livewire\Companies\Companies;
use App\Http\Livewire\Companies\allCompanies;
use App\Http\Livewire\Show\ByEvent;
use App\Http\Livewire\Show\ByCompany;
use App\Http\Livewire\Show\ByContact;
use App\Http\Livewire\Show\contactByCompany;
use App\Http\Livewire\Notes\FormSendMail;
use App\Http\Livewire\Notes\FormInputNote;
use App\Http\Livewire\Notes\FormInputEventNote;
use App\Http\Livewire\Notes\FormInputCompanyNote;
use App\Http\Livewire\Notes\FormInputContactNote;
use Illuminate\Support\Facades\Route;
//S-New
use App\Http\Livewire\Companies\CompaniesSearch;
use App\Http\Livewire\Companies\CompaniesDownload;
use App\Http\Livewire\Contacts\ContactsSearch;
use App\Http\Livewire\Contacts\ContactsDownload;
use App\Http\Livewire\Notes\NotesSearch;
use App\Http\Livewire\Notes\NotesDownload;
//E-New

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('auth.login');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified'
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    /* Route untuk view page */
    Route::get('/contacts', Contacts::class)->name('contacts');
    Route::get('/allContacts', allContacts::class)->name('allContacts');
    Route::get('/companies', Companies::class)->name('companies');
    Route::get('/allCompanies', allCompanies::class)->name('allCompanies');
    Route::get('/events', Events::class)->name('events');
    Route::get('/notes', Notes::class)->name('notes');
    
    /* Route untuk proses input pada bagian note*/
    Route::get('/formInputNote', FormInputNote::class)->name('formInputNotes');
    Route::get('/formInputEventNote', FormInputEventNote::class)->name('formInputEventNotes');
    Route::get('/formInputCompanyNote', FormInputCompanyNote::class)->name('formInputCompanyNotes');
    Route::get('/formInputContactNote', FormInputContactNote::class)->name('formInputContactNotes');
    Route::get('/formSendMail/{id}', FormSendMail::class)->name('formSendMails');

    /* Route untuk proses show note berdasarkan (company, contact, event) */
    Route::get('/showNoteByCompany/{id}', ByCompany::class)->name('showByCompany');
    Route::get('/showNoteByContact/{id}', ByContact::class)->name('showByContact');
    Route::get('/showNoteByEvent/{id}', ByEvent::class)->name('showByEvent');

    /* Route untuk proses show contact berdasarkan company */
    Route::get('/showContactByCompany/{id}', contactByCompany::class)->name('contactByCompany');

    //S-New
    Route::get('/companies-search', CompaniesSearch::Class)->name('companies-search');
    Route::post('/companies-search', [CompaniesSearch::Class, 'search'])->name('companies-search-search');
    Route::get('/companies-download/{country_filter}/{type_filter}/{search_filter}', CompaniesDownload::Class)->name('companies-download');
    Route::post('/companies-download', [CompaniesDownload::Class, 'download'])->name('companies-download-download');
   
    Route::get('/contacts-search', ContactsSearch::Class)->name('contacts-search');
    Route::post('/contacts-search', [ContactsSearch::Class, 'search'])->name('contacts-search-search');
    Route::get('/contacts-download/{company_filter}/{company_name}/{search_filter}', ContactsDownload::Class)->name('contacts-download');
    Route::post('/contacts-download', [ContactsDownload::Class, 'download'])->name('contacts-download-download');

    Route::get('/notes-search', NotesSearch::Class)->name('notes-search');
    Route::post('/notes-search', [NotesSearch::Class, 'search'])->name('notes-search-search');
    Route::get('/notes-download/{event_filter}/{event_name}/{company_filter}/{company_name}/{search_filter}', NotesDownload::Class)->name('notes-download');
    Route::post('/notes-download', [NOtesDownload::Class, 'download'])->name('notes-download-download');
    //E-New
});
