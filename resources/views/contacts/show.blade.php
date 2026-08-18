@extends('layouts.app')

@section('title', $contact->full_name . ' - iTrack QR')

@section('content')

<div class="flex items-center justify-between mb-6">

    <div>

        <a href="{{ route('contacts.index') }}"
           class="text-slate-500 hover:text-slate-900">
            ← Back to Contacts
        </a>

        <h1 class="text-3xl font-bold mt-4">
            {{ $contact->full_name }}
        </h1>

        <p class="text-slate-500 mt-1">
            {{ $contact->company->organisation }}
        </p>

    </div>

    <div class="flex flex-wrap gap-3">

    <a
        href="{{ route('contacts.edit', $contact) }}"
        class="border border-slate-300
               px-5 py-3 rounded-lg
               hover:bg-slate-50"
    >
        Edit Contact
    </a>

    <a
        href="{{ route('contacts.qr', $contact) }}"
        class="bg-slate-950 text-white
               px-5 py-3 rounded-lg
               hover:bg-slate-800"
    >
        Generate QR
    </a>

</div>

<div class="grid lg:grid-cols-2 gap-6">

    <div class="bg-white rounded-xl border
                border-slate-200 shadow-sm p-6">

        <h2 class="font-semibold text-lg mb-5">
            Contact Details
        </h2>

        <div class="space-y-4">

            <div>
                <div class="text-sm text-slate-500">Name</div>
                <div class="font-medium">
                    {{ $contact->full_name }}
                </div>
            </div>

            <div>
                <div class="text-sm text-slate-500">Title</div>
                <div>
                    {{ $contact->title ?: '—' }}
                </div>
            </div>

            <div>
                <div class="text-sm text-slate-500">Business Email</div>
                <div>
                    {{ $contact->email ?: '—' }}
                </div>
            </div>

            <div>
                <div class="text-sm text-slate-500">Mobile</div>
                <div>
                    {{ $contact->mobile ?: '—' }}
                </div>
            </div>

        </div>

    </div>

    <div class="bg-white rounded-xl border
                border-slate-200 shadow-sm p-6">

        <h2 class="font-semibold text-lg mb-5">
            Company Details
        </h2>

        <div class="space-y-4">

            <div>
                <div class="text-sm text-slate-500">
                    Company
                </div>

                <div class="font-medium">
                    {{ $contact->company->organisation }}
                </div>

                <div class="text-sm text-slate-500">
                    {{ $contact->company->short_name }}
                </div>
            </div>

            <div>
                <div class="text-sm text-slate-500">Street</div>
                <div>
                    {{ $contact->company->street ?: '—' }}
                </div>
            </div>

            <div>
                <div class="text-sm text-slate-500">Location</div>
                <div>
                    {{ collect([
                        $contact->company->city,
                        $contact->company->zip_code,
                        $contact->company->country
                    ])->filter()->join(', ') ?: '—' }}
                </div>
            </div>

            <div>
                <div class="text-sm text-slate-500">Website</div>
                <div>
                    {{ $contact->company->website ?: '—' }}
                </div>
            </div>

        </div>

    </div>

</div>

<div class="bg-white rounded-xl border
            border-slate-200 shadow-sm p-6 mt-6">

    <div class="flex items-center justify-between">

        <div>
            <h2 class="font-semibold text-lg">
                QR Codes
            </h2>

            <p class="text-sm text-slate-500">
                Generated VCard QR codes for this contact.
            </p>
        </div>

        <span class="text-sm text-slate-500">
            {{ $contact->qrCodes->count() }} generated
        </span>

    </div>

    <div class="mt-5 text-slate-500">
        QR generation will be added in the next module.
    </div>

</div>

@endsection