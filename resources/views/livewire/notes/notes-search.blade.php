<div class="pt-4 pb-2 px-4 font-bold text-xl text-white rounded-b-lg" style="background-color: #1f2937">
    Download Notes
</div>
<form action="/notes-search" method="post">
    @csrf
    <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle w-full"
        role="dialog" aria-modal="true" aria-labelledby="modal-headline">
        <div class="">
            <div class="bg-white px-4 w-4/5">
                <label for="search_filter" class="block text-gray-700 text-sm mb-2">
                    <b class="">Search : </b>
                    <i>Avoid symbols</i>
                    <b class=""> # </b>,
                    <b class=""> % </b>,
                    <b class=""> _ </b>,
                    <b class=""> \ </b>,
                    <b class=""> / </b>,
                    <b class=""> . </b>,
                    <b class=""> ? </b>
                </label>
                <input type="text"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-black focus:border-black block w-full p-2.5 dark:text-black dark:focus:ring-black dark:focus:border-black"
                id="search_filter" name="search_filter" placeholder="Search note title" wire:model="search_filter">
            </div>
        </div>
        <div class="flex flex-row">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 w-2/5">
                <label for="event_filter" class="block text-gray-700 text-sm font-bold mb-2">
                    Event :</label>
                <select wire:model="event_filter" name="event_filter" 
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-black focus:border-black block w-full p-2.5 dark:text-black dark:focus:ring-black dark:focus:border-black">
                    <option value="All">All</option>
                    @foreach ($events as $event)
                        <option value="{{ $event->id }}">{{ $event->event_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 w-2/5">
                <label for="company_filter" class="block text-gray-700 text-sm font-bold mb-2">
                    Company :</label>
                <select wire:model="company_filter" name="company_filter" 
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-black focus:border-black block w-full p-2.5 dark:text-black dark:focus:ring-black dark:focus:border-black">
                    <option value="All">All</option>
                    @foreach ($companies as $company)
                        <option value="{{ $company->id }}">{{ $company->company_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-row justify-between w-1/5">
                <div class="bg-white px-4 mb-2 self-end">
                    <button type="submit"
                        class="inline items-center px-4 py-2 my-3 bg-black border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:shadow-outline-gray disabled:opacity-25 transition ease-in-out duration-150">
                        <i class="fa-solid fa-search"></i>
                    </button>
                </div>
</form>
                <a href="/notes"  class="bg-white px-4 mb-6 mr-0 self-end"> 
                    <div
                        class="inline items-center px-4 py-2 my-3 bg-black border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:shadow-outline-gray disabled:opacity-25 transition ease-in-out duration-150">
                        <i class="fa-solid fa-angles-left"></i>
                    </div>
                </a>
            </div>
        </div>
    </div>




