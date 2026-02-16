<div class="pt-4 pb-2 px-4 font-bold text-xl text-white rounded-b-lg" style="background-color: #1f2937">
    Download Notes
</div>
<form action="/notes-download" method="post">
    @csrf
    <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle w-full"
        role="dialog" aria-modal="true" aria-labelledby="modal-headline">
        <div class="">
            <div class="bg-white px-4 w-4/5">
                <label for="company_name" class="block text-gray-700 text-sm font-bold mb-2">
                    Search :</label>
                <input type="text"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-black focus:border-black block w-full p-2.5 dark:text-black dark:focus:ring-black dark:focus:border-black"
                id="search_show" name="search_show" value="{{ $search_show }}" readonly>
            </div>
            <div class="bg-white px-4 w-4/5 hidden">
                <input type="text"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-black focus:border-black block w-full p-2.5 dark:text-black dark:focus:ring-black dark:focus:border-black"
                name="search_filter" value="{{ $search_filter }}" readonly>
            </div>
        </div>
        <div class="flex flex-row" >
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 w-2/5">
                <label for="country_filter" class="block text-gray-700 text-sm font-bold mb-2">
                    Event :</label>
                <input type="text"
                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                name="event_name" value="{{ $event_name }}" readonly>
            </div>
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 w-2/5">
                <label for="type_filter" class="block text-gray-700 text-sm font-bold mb-2">
                    Company :</label>
                    <input type="text"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                    name="company_name" value="{{ $company_name }}" readonly>
            </div>
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 w-2/5 hidden">
                <label for="country_filter" class="block text-gray-700 text-sm font-bold mb-2">
                    Event :</label>
                <input type="text"
                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                name="event_filter" value="{{ $event_filter }}" readonly>
            </div>
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 w-2/5 hidden">
                <label for="type_filter" class="block text-gray-700 text-sm font-bold mb-2">
                    Company :</label>
                    <input type="text"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                    name="company_filter" value="{{ $company_filter }}" readonly>
            </div>
            <div class="flex flex-row justify-between w-1/5">
                <div class="bg-white px-4 mb-2 self-end">  
                    <button type="submit"
                        class="inline items-center px-4 py-2 my-3 bg-black border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:shadow-outline-gray disabled:opacity-25 transition ease-in-out duration-150">
                        <i class="fa-solid fa-download"></i>
                    </button>
                </div>
</form>
                <a href="/notes-search"  class="bg-white px-4 mb-6 mr-0 self-end"> 
                    <div
                        class="inline items-center px-4 py-2 my-3 bg-black border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:shadow-outline-gray disabled:opacity-25 transition ease-in-out duration-150">
                        <i class="fa-solid fa-angles-left"></i>
                    </div>
                </a>
            </div>
        </div>
    </div>


<div class="inline-block bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all w-full"
        role="dialog" aria-modal="true" aria-labelledby="modal-headline">
    <table class="table-auto w-full min-h-96">
        <tr>
            <th class="p-2 w-10">No</th>
            <th class="p-2">Title</th>
            <th class="p-2">Company</th>
            <th class="p-2">Event</th>
            <th class="p-2 w-32">Created Date</th>
        </tr>
        @foreach ($notes as $note)
        <tr>
            <td class="p-2 w-10">{{ $loop->iteration + ($notes->currentPage()-1) * $notes->perPage() }}</td>
            <td class="p-2">{{ $note->title }}</td>
            <td class="p-2">{{ $note->company->company_name }}</td>
            <td class="p-2">{{ $note->event->event_name }}</td>
            <td class="p-2">{{ $note->created_at->format('d-m-Y') }}</td>
        </tr>
        @endforeach
    </table>
    <nav class="mt-3" aria-label="Page navigation example">
        <ul class="flex-col -space-x-px">
            {{ $notes->links() }}
        </ul>
    </nav>
</div>



