@extends('layouts.app')

@section('title', 'Generate vCard QR')

@section('content')

<div class="max-w-5xl mx-auto">

    {{-- ========================================================= --}}
    {{-- PAGE HEADER                                               --}}
    {{-- ========================================================= --}}

    <div class="text-center mb-8">

        <h1 class="text-4xl font-bold text-slate-900">
            Generate vCard QR
        </h1>

        <p class="text-slate-500 mt-2">
            Create a professional contact QR code in seconds.
        </p>

    </div>


    {{-- ========================================================= --}}
    {{-- MAIN FORM                                                 --}}
    {{-- ========================================================= --}}

    <form
        method="POST"
        action="{{ route('generator.generate') }}"
        id="generator-form"
    >

        @csrf


        {{-- ===================================================== --}}
        {{-- EXISTING CONTACT                                      --}}
        {{-- ===================================================== --}}

        <div class="bg-white border border-slate-200
                    rounded-2xl shadow-sm p-6 mb-6">

            <div class="mb-5">

                <h2 class="text-xl font-semibold">
                    Check Existing Contact
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Search by name, email or mobile before creating
                    a new contact.
                </p>

            </div>


            <div class="flex flex-col md:flex-row gap-3">

                <input
                    id="contact-search"
                    type="text"
                    placeholder="Search name, email or mobile..."
                    autocomplete="off"
                    class="flex-1 border border-slate-300
                           rounded-lg px-4 py-3
                           focus:outline-none
                           focus:ring-2
                           focus:ring-slate-400"
                >

                <button
                    type="button"
                    id="contact-search-button"
                    class="bg-slate-900
                           text-white
                           px-6 py-3
                           rounded-lg
                           hover:bg-slate-800"
                >
                    Search
                </button>

            </div>


            <div
                id="contact-search-results"
                class="mt-4 space-y-3"
            ></div>


            <input
                type="hidden"
                name="existing_contact_id"
                id="existing_contact_id"
                value=""
            >

        </div>


        {{-- ===================================================== --}}
        {{-- COMPANY                                               --}}
        {{-- ===================================================== --}}

        <div class="bg-white border border-slate-200
                    rounded-2xl shadow-sm p-6 mb-6">

            <div class="mb-5">

                <h2 class="text-xl font-semibold">
                    Company
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Select a company. Its VCard address and website
                    information will be loaded automatically.
                </p>

            </div>


            <div>

                <label
                    for="company_mode"
                    class="block text-sm font-medium
                           text-slate-700 mb-2"
                >
                    Company
                </label>

                <select
    name="company_mode"
    id="company_mode"
    required
    class="w-full border border-slate-300
           rounded-lg px-4 py-3 bg-white"
>

    <option value="">
        Select Company
    </option>

    @foreach($companies as $company)

        <option
            value="{{ $company->id }}"
            data-company-type="existing"
        >
            {{ $company->short_name }}
            — {{ $company->organisation }}
        </option>

    @endforeach

    <option
        value="new"
        data-company-type="new"
    >
        + New Company
    </option>

</select>

            </div>


            {{-- Actual selected company id --}}
            <input
                type="hidden"
                name="company_id"
                id="company_id"
                value=""
            >


            {{-- ================================================= --}}
            {{-- EXISTING COMPANY DETAILS                          --}}
            {{-- ================================================= --}}

            <div
                id="existing-company-details"
                class="hidden mt-6 border-t
                       border-slate-200 pt-6"
            >

                <div class="flex items-center
                            justify-between mb-5">

                    <div>

                        <h3 class="font-semibold">
                            Company Information
                        </h3>

                        <p class="text-xs text-slate-500 mt-1">
                            From Company Master
                        </p>

                    </div>

                    <span
                        class="text-xs bg-slate-100
                               text-slate-600
                               px-3 py-1.5 rounded-full"
                    >
                        Auto-filled
                    </span>

                </div>


                <div class="grid md:grid-cols-2 gap-5">

                    <div>
                        <label class="block text-sm
                                      font-medium mb-2">
                            Company / Organization
                        </label>

                        <input
                            id="existing_organisation"
                            type="text"
                            readonly
                            class="w-full bg-slate-50
                                   border border-slate-200
                                   rounded-lg px-4 py-3"
                        >
                    </div>


                    <div>
                        <label class="block text-sm
                                      font-medium mb-2">
                            Street
                        </label>

                        <input
                            id="existing_street"
                            type="text"
                            readonly
                            class="w-full bg-slate-50
                                   border border-slate-200
                                   rounded-lg px-4 py-3"
                        >
                    </div>


                    <div>
                        <label class="block text-sm
                                      font-medium mb-2">
                            Zip
                        </label>

                        <input
                            id="existing_zip"
                            type="text"
                            readonly
                            class="w-full bg-slate-50
                                   border border-slate-200
                                   rounded-lg px-4 py-3"
                        >
                    </div>


                    <div>
                        <label class="block text-sm
                                      font-medium mb-2">
                            City
                        </label>

                        <input
                            id="existing_city"
                            type="text"
                            readonly
                            class="w-full bg-slate-50
                                   border border-slate-200
                                   rounded-lg px-4 py-3"
                        >
                    </div>


                    <div>
                        <label class="block text-sm
                                      font-medium mb-2">
                            Country
                        </label>

                        <input
                            id="existing_country"
                            type="text"
                            readonly
                            class="w-full bg-slate-50
                                   border border-slate-200
                                   rounded-lg px-4 py-3"
                        >
                    </div>


                    <div>
                        <label class="block text-sm
                                      font-medium mb-2">
                            Website
                        </label>

                        <input
                            id="existing_website"
                            type="text"
                            readonly
                            class="w-full bg-slate-50
                                   border border-slate-200
                                   rounded-lg px-4 py-3"
                        >
                    </div>

                </div>

            </div>


            {{-- ================================================= --}}
            {{-- NEW COMPANY                                      --}}
            {{-- ================================================= --}}

            <div
                id="new-company-form"
                class="hidden mt-6 border-t
                       border-slate-200 pt-6"
            >

                <div class="mb-5">

                    <h3 class="font-semibold">
                        New Company
                    </h3>

                    <p class="text-xs text-slate-500 mt-1">
                        Enter the company details once.
                    </p>

                </div>


                <div class="grid md:grid-cols-2 gap-5">

                    <div>

                        <label class="block text-sm
                                      font-medium mb-2">
                            Short Name *
                        </label>

                        <input
                            type="text"
                            name="new_short_name"
                            id="new_short_name"
                            placeholder="ABC"
                            class="w-full border
                                   border-slate-300
                                   rounded-lg px-4 py-3"
                        >

                    </div>


                    <div>

                        <label class="block text-sm
                                      font-medium mb-2">
                            Company / Organization *
                        </label>

                        <input
                            type="text"
                            name="new_organisation"
                            id="new_organisation"
                            class="w-full border
                                   border-slate-300
                                   rounded-lg px-4 py-3"
                        >

                    </div>


                    <div class="md:col-span-2">

                        <label class="block text-sm
                                      font-medium mb-2">
                            Street
                        </label>

                        <input
                            type="text"
                            name="new_street"
                            id="new_street"
                            class="w-full border
                                   border-slate-300
                                   rounded-lg px-4 py-3"
                        >

                    </div>


                    <div>

                        <label class="block text-sm
                                      font-medium mb-2">
                            Zip
                        </label>

                        <input
                            type="text"
                            name="new_zip_code"
                            id="new_zip_code"
                            class="w-full border
                                   border-slate-300
                                   rounded-lg px-4 py-3"
                        >

                    </div>


                    <div>

                        <label class="block text-sm
                                      font-medium mb-2">
                            City
                        </label>

                        <input
                            type="text"
                            name="new_city"
                            id="new_city"
                            class="w-full border
                                   border-slate-300
                                   rounded-lg px-4 py-3"
                        >

                    </div>


                    <div>

                        <label class="block text-sm
                                      font-medium mb-2">
                            Country
                        </label>

                        <input
                            type="text"
                            name="new_country"
                            id="new_country"
                            value="India"
                            class="w-full border
                                   border-slate-300
                                   rounded-lg px-4 py-3"
                        >

                    </div>


                    <div>

                        <label class="block text-sm
                                      font-medium mb-2">
                            Website
                        </label>

                        <input
                            type="url"
                            name="new_website"
                            id="new_website"
                            placeholder="https://example.com"
                            class="w-full border
                                   border-slate-300
                                   rounded-lg px-4 py-3"
                        >

                    </div>

                </div>

            </div>

        </div>


        {{-- ===================================================== --}}
        {{-- EMPLOYEE DETAILS                                     --}}
        {{-- ===================================================== --}}

        <div class="bg-white border border-slate-200
                    rounded-2xl shadow-sm p-6 mb-6">

            <div class="mb-5">

                <h2 class="text-xl font-semibold">
                    Employee Details
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Enter the contact-specific information.
                </p>

            </div>


            <div class="grid md:grid-cols-2 gap-5">

                <div>

                    <label class="block text-sm
                                  font-medium mb-2">
                        First Name *
                    </label>

                    <input
                        type="text"
                        name="first_name"
                        id="first_name"
                        required
                        class="w-full border
                               border-slate-300
                               rounded-lg px-4 py-3"
                    >

                </div>


                <div>

                    <label class="block text-sm
                                  font-medium mb-2">
                        Last Name
                    </label>

                    <input
                        type="text"
                        name="last_name"
                        id="last_name"
                        class="w-full border
                               border-slate-300
                               rounded-lg px-4 py-3"
                    >

                </div>


                <div>

                    <label class="block text-sm
                                  font-medium mb-2">
                        Job Title / Designation
                    </label>

                    <input
                        type="text"
                        name="title"
                        id="title"
                        class="w-full border
                               border-slate-300
                               rounded-lg px-4 py-3"
                    >

                </div>


                <div>

                    <label class="block text-sm
                                  font-medium mb-2">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        id="email"
                        class="w-full border
                               border-slate-300
                               rounded-lg px-4 py-3"
                    >

                </div>


                <div class="md:col-span-2">

                    <label class="block text-sm
                                  font-medium mb-2">
                        Mobile
                    </label>

                    <input
                        type="text"
                        name="mobile"
                        id="mobile"
                        placeholder="+91 98765 43210"
                        class="w-full border
                               border-slate-300
                               rounded-lg px-4 py-3"
                    >

                </div>

            </div>

        </div>


        {{-- ===================================================== --}}
        {{-- SUBMIT                                                 --}}
        {{-- ===================================================== --}}

        <div class="flex justify-center pb-8">

            <button
                type="submit"
                class="bg-slate-950
                       text-white
                       px-8 py-4
                       rounded-xl
                       font-semibold
                       text-lg
                       hover:bg-slate-800
                       shadow-sm
                       transition"
            >
                Save & Generate QR
            </button>

        </div>

    </form>

</div>


<script>

document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | Company selector
    |--------------------------------------------------------------------------
    */

    const companyMode =
        document.getElementById('company_mode');

    const companyId =
        document.getElementById('company_id');

    const existingDetails =
        document.getElementById('existing-company-details');

    const newCompanyForm =
        document.getElementById('new-company-form');


    function clearExistingCompanyDetails()
    {
        document.getElementById('existing_organisation').value = '';
        document.getElementById('existing_street').value = '';
        document.getElementById('existing_zip').value = '';
        document.getElementById('existing_city').value = '';
        document.getElementById('existing_country').value = '';
        document.getElementById('existing_website').value = '';
    }


    function showExistingCompany(company)
    {
        companyId.value = company.id;

        document.getElementById('existing_organisation').value =
            company.organisation ?? '';

        document.getElementById('existing_street').value =
            company.street ?? '';

        document.getElementById('existing_zip').value =
            company.zip_code ?? '';

        document.getElementById('existing_city').value =
            company.city ?? '';

        document.getElementById('existing_country').value =
            company.country ?? '';

        document.getElementById('existing_website').value =
            company.website ?? '';

        existingDetails.classList.remove('hidden');
    }


    function loadExistingCompany(id)
    {
        fetch(`/companies/${id}/data`, {
            headers: {
                'Accept': 'application/json'
            }
        })
        .then(response => {

            if (!response.ok) {
                throw new Error(
                    'Unable to load company information.'
                );
            }

            return response.json();

        })
        .then(data => {

            showExistingCompany(data);

        })
        .catch(error => {

            console.error(error);

            companyId.value = '';

            clearExistingCompanyDetails();

            existingDetails.classList.add('hidden');

            alert(
                'Unable to load company information.'
            );

        });
    }


    companyMode.addEventListener(
    'change',
    function () {

        const selectedOption =
            this.options[this.selectedIndex];

        existingDetails.classList.add('hidden');
        newCompanyForm.classList.add('hidden');

        companyId.value = '';

        clearExistingCompanyDetails();


        if (this.value === 'new') {

            newCompanyForm.classList.remove('hidden');

            document
                .getElementById('new_short_name')
                .focus();

            return;
        }


        if (selectedOption.dataset.companyId) {

            loadExistingCompany(
                selectedOption.dataset.companyId
            );
        }

    }
);


    /*
    |--------------------------------------------------------------------------
    | Existing contact search
    |--------------------------------------------------------------------------
    */

    const searchInput =
        document.getElementById('contact-search');

    const searchButton =
        document.getElementById('contact-search-button');

    const searchResults =
        document.getElementById('contact-search-results');

    const existingContactId =
        document.getElementById('existing_contact_id');


    function escapeHtml(value)
    {
        const div = document.createElement('div');

        div.textContent = value ?? '';

        return div.innerHTML;
    }


    function renderNoResults()
    {
        searchResults.innerHTML = `
            <div class="bg-green-50
                        border border-green-200
                        text-green-700
                        rounded-lg
                        px-4 py-3
                        text-sm">
                No existing contact found.
                You can create a new one below.
            </div>
        `;
    }


    function searchContacts()
    {
        const q =
            searchInput.value.trim();

        existingContactId.value = '';

        if (q.length < 2) {

            searchResults.innerHTML = `
                <div class="text-sm text-slate-400">
                    Enter at least 2 characters.
                </div>
            `;

            return;
        }


        searchResults.innerHTML = `
            <div class="text-sm text-slate-500">
                Searching...
            </div>
        `;


        fetch(
            `{{ route('contacts.search') }}?q=${encodeURIComponent(q)}`,
            {
                headers: {
                    'Accept': 'application/json'
                }
            }
        )
        .then(response => {

            if (!response.ok) {
                throw new Error(
                    'Unable to search contacts.'
                );
            }

            return response.json();

        })
        .then(data => {

            searchResults.innerHTML = '';


            if (!data.results?.length) {

                renderNoResults();

                return;
            }


            data.results.forEach(contact => {

                const card =
                    document.createElement('div');

                card.className =
                    'border border-amber-200 ' +
                    'bg-amber-50 ' +
                    'rounded-xl p-4';


                card.innerHTML = `
                    <div class="flex flex-col
                                md:flex-row
                                md:items-center
                                md:justify-between
                                gap-4">

                        <div>

                            <div class="font-semibold">
                                ${escapeHtml(contact.name)}
                            </div>

                            <div class="text-sm text-slate-600 mt-1">
                                ${escapeHtml(contact.company)}
                                —
                                ${escapeHtml(contact.organisation)}
                            </div>

                            <div class="text-sm text-slate-500 mt-1">
                                ${escapeHtml(contact.email || 'No email')}
                                ${contact.mobile
                                    ? ' • ' +
                                      escapeHtml(contact.mobile)
                                    : ''}
                            </div>

                        </div>

                        <button
                            type="button"
                            class="use-contact
                                   bg-white
                                   border border-slate-300
                                   px-4 py-2
                                   rounded-lg
                                   text-sm
                                   font-medium"
                            data-contact-id="${contact.id}"
                        >
                            Use Existing
                        </button>

                    </div>
                `;


                card
                    .querySelector('.use-contact')
                    .addEventListener(
                        'click',
                        function () {

                            existingContactId.value =
                                contact.id;

                            searchInput.value =
                                contact.name;

                            searchResults.innerHTML = `
                                <div class="bg-blue-50
                                            border border-blue-200
                                            text-blue-800
                                            rounded-lg
                                            px-4 py-3
                                            text-sm">

                                    <strong>
                                        Existing contact selected:
                                    </strong>

                                    ${escapeHtml(contact.name)}
                                    —
                                    ${escapeHtml(contact.company)}

                                    <div class="mt-1 text-xs">
                                        You can now edit the
                                        employee fields below
                                        before generating the QR.
                                    </div>

                                </div>
                            `;


                            /*
                             * Populate employee fields when
                             * an existing contact is selected.
                             */
                            loadContactIntoForm(
                                contact.id
                            );

                        }
                    );


                searchResults.appendChild(card);

            });

        })
        .catch(error => {

            console.error(error);

            searchResults.innerHTML = `
                <div class="bg-red-50
                            border border-red-200
                            text-red-700
                            rounded-lg
                            px-4 py-3
                            text-sm">
                    Unable to search contacts.
                </div>
            `;

        });
    }


    function loadContactIntoForm(contactId)
{
    fetch(
        `{{ url('/contacts') }}/${contactId}/data`,
        {
            headers: {
                'Accept': 'application/json'
            }
        }
    )
    .then(response => {

        if (!response.ok) {
            throw new Error(
                'Unable to load contact information.'
            );
        }

        return response.json();

    })
    .then(contact => {

        /*
        |--------------------------------------------------------------------------
        | Employee Details
        |--------------------------------------------------------------------------
        */

        document.getElementById('first_name').value =
            contact.first_name ?? '';

        document.getElementById('last_name').value =
            contact.last_name ?? '';

        document.getElementById('title').value =
            contact.title ?? '';

        document.getElementById('email').value =
            contact.email ?? '';

        document.getElementById('mobile').value =
            contact.mobile ?? '';


        /*
        |--------------------------------------------------------------------------
        | Company
        |--------------------------------------------------------------------------
        */

        if (contact.company?.id) {

companyId.value = contact.company.id;

Array.from(companyMode.options).forEach(
    option => {

        if (
            option.dataset.companyType === 'existing'
            &&
            option.value === String(contact.company.id)
        ) {

            option.selected = true;

        }

    }
);

showExistingCompany({
    id: contact.company.id,
    short_name: contact.company.short_name,
    organisation: contact.company.organisation,
    street: contact.company.street,
    zip_code: contact.company.zip_code,
    city: contact.company.city,
    country: contact.company.country,
    website: contact.company.website,
});

newCompanyForm.classList.add('hidden');

existingDetails.classList.remove('hidden');
}

    })
    .catch(error => {

        console.error(error);

        alert(
            'Unable to load the existing contact.'
        );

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

});

</script>

@endsection