@extends('layouts.app')

@section('title', 'Add Contact - iTrack QR')

@section('content')

<div class="max-w-5xl mx-auto">

    {{-- Page Header --}}
    <div class="mb-6">

        <a href="{{ route('contacts.index') }}"
           class="text-slate-500 hover:text-slate-900 text-sm">
            ← Back to Contacts
        </a>

        <div class="mt-4">
            <h1 class="text-3xl font-bold text-slate-900">
                Add Contact
            </h1>

            <p class="text-slate-500 mt-1">
                Search for an existing contact before creating a new one.
            </p>
        </div>

    </div>


    {{-- Validation Errors --}}
    @if($errors->any())

        <div class="bg-red-50 border border-red-200
                    text-red-800 rounded-xl px-5 py-4 mb-6">

            <div class="font-semibold mb-2">
                Please correct the following:
            </div>

            <ul class="list-disc ml-5 space-y-1 text-sm">

                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>

        </div>

    @endif


    {{-- ========================================================= --}}
    {{-- EXISTING CONTACT SEARCH                                  --}}
    {{-- ========================================================= --}}

    <div class="bg-white rounded-xl border border-slate-200
                shadow-sm p-6 mb-6">

        <div>

            <h2 class="text-lg font-semibold text-slate-900">
                Check Existing Contact
            </h2>

            <p class="text-sm text-slate-500 mt-1">
                Search by name, email or mobile before creating a new contact.
            </p>

        </div>


        <div class="mt-5">

            <div class="flex flex-col md:flex-row gap-3">

                <input
                    id="contact-search"
                    type="text"
                    autocomplete="off"
                    placeholder="Search name, email or mobile..."
                    class="flex-1 border border-slate-300 rounded-lg
                           px-4 py-3
                           focus:outline-none
                           focus:ring-2 focus:ring-slate-400
                           focus:border-slate-400"
                >

                <button
                    id="contact-search-button"
                    type="button"
                    class="bg-slate-900 text-white px-6 py-3
                           rounded-lg hover:bg-slate-800
                           transition">

                    Search

                </button>

            </div>


            {{-- Search Results --}}
            <div id="contact-search-results"
                 class="mt-4 space-y-3">

                <div class="text-sm text-slate-400">
                    Enter at least 2 characters to search.
                </div>

            </div>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- CONTACT FORM                                               --}}
    {{-- ========================================================= --}}

    <form
        method="POST"
        action="{{ route('contacts.store') }}"
        class="space-y-6"
    >

        @csrf


        {{-- ===================================================== --}}
        {{-- EMPLOYEE DETAILS                                      --}}
        {{-- ===================================================== --}}

        <div class="bg-white rounded-xl border border-slate-200
                    shadow-sm p-6">

            <div class="mb-5">

                <h2 class="text-lg font-semibold text-slate-900">
                    Employee Details
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Enter the contact-specific information.
                </p>

            </div>


            <div class="grid md:grid-cols-2 gap-5">


                {{-- First Name --}}
                <div>

                    <label
                        for="first_name"
                        class="block text-sm font-medium
                               text-slate-700 mb-2"
                    >
                        First Name *
                    </label>

                    <input
                        id="first_name"
                        type="text"
                        name="first_name"
                        value="{{ old('first_name') }}"
                        autocomplete="given-name"
                        required
                        class="w-full border border-slate-300
                               rounded-lg px-4 py-3
                               focus:outline-none
                               focus:ring-2 focus:ring-slate-400
                               focus:border-slate-400"
                    >

                </div>


                {{-- Last Name --}}
                <div>

                    <label
                        for="last_name"
                        class="block text-sm font-medium
                               text-slate-700 mb-2"
                    >
                        Last Name
                    </label>

                    <input
                        id="last_name"
                        type="text"
                        name="last_name"
                        value="{{ old('last_name') }}"
                        autocomplete="family-name"
                        class="w-full border border-slate-300
                               rounded-lg px-4 py-3
                               focus:outline-none
                               focus:ring-2 focus:ring-slate-400
                               focus:border-slate-400"
                    >

                </div>


                {{-- Title --}}
                <div>

                    <label
                        for="title"
                        class="block text-sm font-medium
                               text-slate-700 mb-2"
                    >
                        Title
                    </label>

                    <input
                        id="title"
                        type="text"
                        name="title"
                        value="{{ old('title') }}"
                        placeholder="Director - Technology"
                        autocomplete="organization-title"
                        class="w-full border border-slate-300
                               rounded-lg px-4 py-3
                               focus:outline-none
                               focus:ring-2 focus:ring-slate-400
                               focus:border-slate-400"
                    >

                </div>


                {{-- Business Email --}}
                <div>

                    <label
                        for="email"
                        class="block text-sm font-medium
                               text-slate-700 mb-2"
                    >
                        Business Email
                    </label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="name@company.com"
                        autocomplete="email"
                        class="w-full border border-slate-300
                               rounded-lg px-4 py-3
                               focus:outline-none
                               focus:ring-2 focus:ring-slate-400
                               focus:border-slate-400"
                    >

                </div>


                {{-- Mobile --}}
                <div class="md:col-span-2">

                    <label
                        for="mobile"
                        class="block text-sm font-medium
                               text-slate-700 mb-2"
                    >
                        Mobile Phone
                    </label>

                    <input
                        id="mobile"
                        type="text"
                        name="mobile"
                        value="{{ old('mobile') }}"
                        placeholder="+91 98765 43210"
                        autocomplete="tel"
                        class="w-full border border-slate-300
                               rounded-lg px-4 py-3
                               focus:outline-none
                               focus:ring-2 focus:ring-slate-400
                               focus:border-slate-400"
                    >

                    <p class="text-xs text-slate-500 mt-2">
                        Use the full international number where possible.
                    </p>

                </div>

            </div>

        </div>


        {{-- ===================================================== --}}
        {{-- COMPANY                                               --}}
        {{-- ===================================================== --}}

        <div class="bg-white rounded-xl border border-slate-200
                    shadow-sm p-6">

            <div class="mb-5">

                <h2 class="text-lg font-semibold text-slate-900">
                    Company
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Select a company. Its VCard address and website
                    information will be loaded automatically.
                </p>

            </div>


            {{-- Company Select --}}
            <div>

                <label
                    for="company_id"
                    class="block text-sm font-medium
                           text-slate-700 mb-2"
                >
                    Company Short Name *
                </label>

                <select
                    id="company_id"
                    name="company_id"
                    required
                    class="w-full border border-slate-300
                           rounded-lg px-4 py-3
                           bg-white
                           focus:outline-none
                           focus:ring-2 focus:ring-slate-400
                           focus:border-slate-400"
                >

                    <option value="">
                        Select Company
                    </option>

                    @foreach($companies as $company)

                        <option
                            value="{{ $company->id }}"
                            {{ old('company_id') == $company->id ? 'selected' : '' }}
                        >
                            {{ $company->short_name }}
                            — {{ $company->organisation }}
                        </option>

                    @endforeach

                </select>

            </div>


            {{-- Company Details --}}
            <div
                id="company-details"
                class="mt-6 hidden"
            >

                <div class="border-t border-slate-200 pt-6">

                    <div class="flex flex-col md:flex-row
                                md:items-center
                                md:justify-between gap-3 mb-5">

                        <div>

                            <h3 class="font-semibold text-slate-800">
                                Company Information
                            </h3>

                            <p class="text-xs text-slate-500 mt-1">
                                These values come from Company Master.
                            </p>

                        </div>

                        <span
                            class="inline-flex w-fit
                                   text-xs
                                   bg-slate-100
                                   text-slate-600
                                   px-3 py-1.5
                                   rounded-full"
                        >
                            Auto-filled
                        </span>

                    </div>


                    <div class="grid md:grid-cols-2 gap-5">


                        {{-- Street --}}
                        <div>

                            <label
                                for="company_street"
                                class="block text-sm font-medium
                                       text-slate-700 mb-2"
                            >
                                Street
                            </label>

                            <input
                                id="company_street"
                                type="text"
                                readonly
                                class="w-full bg-slate-50
                                       border border-slate-200
                                       rounded-lg px-4 py-3
                                       text-slate-600
                                       cursor-not-allowed"
                            >

                        </div>


                        {{-- Zip Code --}}
                        <div>

                            <label
                                for="company_zip_code"
                                class="block text-sm font-medium
                                       text-slate-700 mb-2"
                            >
                                Zip Code
                            </label>

                            <input
                                id="company_zip_code"
                                type="text"
                                readonly
                                class="w-full bg-slate-50
                                       border border-slate-200
                                       rounded-lg px-4 py-3
                                       text-slate-600
                                       cursor-not-allowed"
                            >

                        </div>


                        {{-- City --}}
                        <div>

                            <label
                                for="company_city"
                                class="block text-sm font-medium
                                       text-slate-700 mb-2"
                            >
                                City
                            </label>

                            <input
                                id="company_city"
                                type="text"
                                readonly
                                class="w-full bg-slate-50
                                       border border-slate-200
                                       rounded-lg px-4 py-3
                                       text-slate-600
                                       cursor-not-allowed"
                            >

                        </div>


                        {{-- Country --}}
                        <div>

                            <label
                                for="company_country"
                                class="block text-sm font-medium
                                       text-slate-700 mb-2"
                            >
                                Country
                            </label>

                            <input
                                id="company_country"
                                type="text"
                                readonly
                                class="w-full bg-slate-50
                                       border border-slate-200
                                       rounded-lg px-4 py-3
                                       text-slate-600
                                       cursor-not-allowed"
                            >

                        </div>


                        {{-- Organisation --}}
                        <div>

                            <label
                                for="company_organisation"
                                class="block text-sm font-medium
                                       text-slate-700 mb-2"
                            >
                                Company / Organisation
                            </label>

                            <input
                                id="company_organisation"
                                type="text"
                                readonly
                                class="w-full bg-slate-50
                                       border border-slate-200
                                       rounded-lg px-4 py-3
                                       text-slate-600
                                       cursor-not-allowed"
                            >

                        </div>


                        {{-- Website --}}
                        <div>

                            <label
                                for="company_website"
                                class="block text-sm font-medium
                                       text-slate-700 mb-2"
                            >
                                Website
                            </label>

                            <input
                                id="company_website"
                                type="text"
                                readonly
                                class="w-full bg-slate-50
                                       border border-slate-200
                                       rounded-lg px-4 py-3
                                       text-slate-600
                                       cursor-not-allowed"
                            >

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- ===================================================== --}}
        {{-- FORM ACTIONS                                           --}}
        {{-- ===================================================== --}}

        <div class="flex flex-col-reverse sm:flex-row
                    sm:justify-end gap-3">

            <a
                href="{{ route('contacts.index') }}"
                class="inline-flex items-center justify-center
                       px-5 py-3
                       border border-slate-300
                       rounded-lg
                       hover:bg-slate-50
                       transition"
            >
                Cancel
            </a>

            <button
                type="submit"
                class="inline-flex items-center justify-center
                       px-6 py-3
                       bg-slate-950
                       text-white
                       rounded-lg
                       hover:bg-slate-800
                       transition"
            >
                Save Contact
            </button>

        </div>

    </form>

</div>


{{-- ============================================================= --}}
{{-- JAVASCRIPT                                                     --}}
{{-- ============================================================= --}}

<script>

document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | Existing Contact Search
    |--------------------------------------------------------------------------
    */

    const searchInput = document.getElementById('contact-search');
    const searchButton = document.getElementById('contact-search-button');
    const searchResults = document.getElementById('contact-search-results');


    function escapeHtml(value) {

        const div = document.createElement('div');

        div.textContent = value ?? '';

        return div.innerHTML;
    }


    function searchContacts() {

        const query = searchInput.value.trim();

        searchResults.innerHTML = '';


        if (query.length < 2) {

            searchResults.innerHTML = `
                <div class="rounded-lg
                            bg-slate-50
                            border border-slate-200
                            text-slate-500
                            px-4 py-3
                            text-sm">

                    Enter at least 2 characters to search.

                </div>
            `;

            return;
        }


        searchResults.innerHTML = `
            <div class="rounded-lg
                        bg-slate-50
                        border border-slate-200
                        text-slate-500
                        px-4 py-3
                        text-sm">

                Searching...

            </div>
        `;


        fetch(
            `{{ route('contacts.search') }}?q=${encodeURIComponent(query)}`,
            {
                headers: {
                    'Accept': 'application/json'
                }
            }
        )
        .then(response => {

            if (!response.ok) {
                throw new Error('Unable to search contacts.');
            }

            return response.json();

        })
        .then(data => {

            searchResults.innerHTML = '';


            if (!data.results || !data.results.length) {

                searchResults.innerHTML = `
                    <div class="rounded-lg
                                bg-green-50
                                border border-green-200
                                text-green-700
                                px-4 py-3
                                text-sm">

                        <div class="font-medium">
                            No matching contact found.
                        </div>

                        <div class="mt-1">
                            You can continue creating a new contact below.
                        </div>

                    </div>
                `;

                return;
            }


            const heading = document.createElement('div');

            heading.className =
                'text-sm font-medium text-amber-800 mb-2';

            heading.textContent =
                'Potential existing contact(s) found:';

            searchResults.appendChild(heading);


            data.results.forEach(contact => {

                const card = document.createElement('div');

                card.className =
                    'border border-amber-200 ' +
                    'bg-amber-50 ' +
                    'rounded-xl p-4';


                const wrapper = document.createElement('div');

                wrapper.className =
                    'flex flex-col md:flex-row ' +
                    'md:items-center md:justify-between ' +
                    'gap-4';


                const information = document.createElement('div');


                const name = document.createElement('div');

                name.className =
                    'font-semibold text-slate-900';

                name.textContent =
                    contact.name || '';

                information.appendChild(name);


                const company = document.createElement('div');

                company.className =
                    'text-sm text-slate-600 mt-1';

                company.textContent =
                    `${contact.company || ''} — ${contact.organisation || ''}`;

                information.appendChild(company);


                const contactInfo = document.createElement('div');

                contactInfo.className =
                    'text-sm text-slate-500 mt-1';

                const email =
                    contact.email || 'No email';

                const mobile =
                    contact.mobile
                        ? ` • ${contact.mobile}`
                        : '';

                contactInfo.textContent =
                    `${email}${mobile}`;

                information.appendChild(contactInfo);


                wrapper.appendChild(information);


                const openLink = document.createElement('a');

                openLink.href =
                    contact.url;

                openLink.className =
                    'inline-flex items-center ' +
                    'justify-center ' +
                    'px-4 py-2 ' +
                    'bg-white ' +
                    'border border-slate-300 ' +
                    'rounded-lg text-sm ' +
                    'font-medium ' +
                    'hover:bg-slate-50 ' +
                    'transition';

                openLink.textContent =
                    'Open Existing';

                wrapper.appendChild(openLink);


                card.appendChild(wrapper);

                searchResults.appendChild(card);

            });

        })
        .catch(error => {

            console.error(error);

            searchResults.innerHTML = `
                <div class="rounded-lg
                            bg-red-50
                            border border-red-200
                            text-red-700
                            px-4 py-3
                            text-sm">

                    Unable to search contacts.
                    Please try again.

                </div>
            `;

        });

    }


    searchButton.addEventListener(
        'click',
        searchContacts
    );


    searchInput.addEventListener(
        'keydown',
        function (event) {

            if (event.key === 'Enter') {

                event.preventDefault();

                searchContacts();

            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | Company Auto-Fill
    |--------------------------------------------------------------------------
    */

    const companySelect =
        document.getElementById('company_id');

    const companyDetails =
        document.getElementById('company-details');

    const companyStreet =
        document.getElementById('company_street');

    const companyZipCode =
        document.getElementById('company_zip_code');

    const companyCity =
        document.getElementById('company_city');

    const companyCountry =
        document.getElementById('company_country');

    const companyOrganisation =
        document.getElementById('company_organisation');

    const companyWebsite =
        document.getElementById('company_website');


    function clearCompanyDetails() {

        companyDetails.classList.add('hidden');

        companyStreet.value = '';
        companyZipCode.value = '';
        companyCity.value = '';
        companyCountry.value = '';
        companyOrganisation.value = '';
        companyWebsite.value = '';

    }


    function showCompanyLoading() {

        companyDetails.classList.remove('hidden');

        companyStreet.value = 'Loading...';
        companyZipCode.value = 'Loading...';
        companyCity.value = 'Loading...';
        companyCountry.value = 'Loading...';
        companyOrganisation.value = 'Loading...';
        companyWebsite.value = 'Loading...';

    }


    function loadCompany(companyId) {

        if (!companyId) {

            clearCompanyDetails();

            return;
        }


        showCompanyLoading();


        const url =
            `{{ url('/companies') }}/${companyId}/data`;


        fetch(
            url,
            {
                headers: {
                    'Accept': 'application/json'
                }
            }
        )
        .then(response => {

            if (!response.ok) {
                throw new Error(
                    'Unable to load company information.'
                );
            }

            return response.json();

        })
        .then(data => {

            companyStreet.value =
                data.street ?? '';

            companyZipCode.value =
                data.zip_code ?? '';

            companyCity.value =
                data.city ?? '';

            companyCountry.value =
                data.country ?? '';

            companyOrganisation.value =
                data.organisation ?? '';

            companyWebsite.value =
                data.website ?? '';


            companyDetails.classList.remove(
                'hidden'
            );

        })
        .catch(error => {

            console.error(error);

            clearCompanyDetails();

            alert(
                'Unable to load company information. ' +
                'Please try again.'
            );

        });

    }


    companySelect.addEventListener(
        'change',
        function () {

            loadCompany(
                this.value
            );

        }
    );


    /*
    |--------------------------------------------------------------------------
    | Load selected company after validation error
    |--------------------------------------------------------------------------
    */

    if (companySelect.value) {

        loadCompany(
            companySelect.value
        );

    }

});

</script>

@endsection