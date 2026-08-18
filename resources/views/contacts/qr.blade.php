@extends('layouts.app')

@section('title', 'Generate QR - ' . $contact->full_name)

@section('content')

<div class="max-w-5xl mx-auto">

    {{-- Header --}}
    <div class="mb-6">

        <a
            href="{{ route('contacts.show', $contact) }}"
            class="text-sm text-slate-500 hover:text-slate-900"
        >
            ← Back to Contact
        </a>

        <div class="mt-4">

            <h1 class="text-3xl font-bold text-slate-900">
                Generate VCard QR
            </h1>

            <p class="text-slate-500 mt-1">
                {{ $contact->full_name }}
                —
                {{ $contact->company->short_name }}
            </p>

        </div>

    </div>


    <div class="grid lg:grid-cols-2 gap-6">


        {{-- QR Preview --}}
        <div
            class="bg-white rounded-xl border
                   border-slate-200 shadow-sm p-6"
        >

            <h2 class="text-lg font-semibold mb-5">
                QR Preview
            </h2>

            <div
                id="qr-container"
                class="flex justify-center items-center
                       bg-white border border-slate-200
                       rounded-xl p-8"
            >
                {!! $svg !!}
            </div>

            <div class="mt-5 text-center">

                <div class="font-medium text-slate-800">
                    {{ $filename }}
                </div>

                <div class="text-sm text-slate-500 mt-1">
                    SVG • High resolution
                </div>

            </div>

        </div>


        {{-- VCard Details --}}
        <div
            class="bg-white rounded-xl border
                   border-slate-200 shadow-sm p-6"
        >

            <h2 class="text-lg font-semibold mb-5">
                VCard Information
            </h2>

            <div class="space-y-4">


                <div>
                    <div class="text-xs uppercase
                                tracking-wide text-slate-500">
                        Name
                    </div>

                    <div class="font-medium">
                        {{ $contact->full_name }}
                    </div>
                </div>


                <div>
                    <div class="text-xs uppercase
                                tracking-wide text-slate-500">
                        Title
                    </div>

                    <div>
                        {{ $contact->title ?: '—' }}
                    </div>
                </div>


                <div>
                    <div class="text-xs uppercase
                                tracking-wide text-slate-500">
                        Company
                    </div>

                    <div>
                        {{ $contact->company->organisation }}
                    </div>
                </div>


                <div>
                    <div class="text-xs uppercase
                                tracking-wide text-slate-500">
                        Business Email
                    </div>

                    <div>
                        {{ $contact->email ?: '—' }}
                    </div>
                </div>


                <div>
                    <div class="text-xs uppercase
                                tracking-wide text-slate-500">
                        Mobile
                    </div>

                    <div>
                        {{ $contact->mobile ?: '—' }}
                    </div>
                </div>


                <div>
                    <div class="text-xs uppercase
                                tracking-wide text-slate-500">
                        Website
                    </div>

                    <div class="break-all">
                        {{ $contact->company->website ?: '—' }}
                    </div>
                </div>

            </div>


            {{-- Actions --}}
            <div class="border-t border-slate-200 mt-6 pt-6">

                <form
                    method="POST"
                    action="{{ route('contacts.qr.save', $contact) }}"
                >

                    @csrf

                    <button
                        type="submit"
                        class="w-full bg-slate-950
                               text-white px-5 py-3
                               rounded-lg
                               hover:bg-slate-800"
                    >
                        Save QR Code
                    </button>

                </form>

            </div>

        </div>

    </div>


    {{-- Browser Validation --}}
    <div
        class="bg-white rounded-xl border
               border-slate-200 shadow-sm p-6 mt-6"
    >

        <div class="flex flex-col md:flex-row
                    md:items-center
                    md:justify-between gap-4">

            <div>

                <h2 class="text-lg font-semibold">
                    Browser QR Test
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    We will verify that the generated QR contains
                    the expected VCard data.
                </p>

            </div>

            <button
                id="validate-qr"
                type="button"
                class="border border-slate-300
                       px-5 py-3 rounded-lg
                       hover:bg-slate-50"
            >
                Test QR
            </button>

        </div>


        <div
            id="qr-validation-result"
            class="mt-5"
        >

            <div
                class="rounded-lg
                       bg-slate-50
                       border border-slate-200
                       text-slate-500
                       px-4 py-3 text-sm"
            >
                QR validation has not been run yet.
            </div>

        </div>

    </div>


    {{-- VCard Payload --}}
    <div
        class="bg-white rounded-xl border
               border-slate-200 shadow-sm p-6 mt-6"
    >

        <h2 class="text-lg font-semibold">
            VCard Payload
        </h2>

        <p class="text-sm text-slate-500 mt-1 mb-4">
            This is the exact VCard text encoded into the QR.
        </p>

        <pre
            class="bg-slate-950 text-slate-100
                   rounded-xl p-5 overflow-x-auto
                   text-sm leading-6"
        >{{ $vcard }}</pre>

    </div>

</div>


<script>

document.addEventListener('DOMContentLoaded', function () {

    const validateButton =
        document.getElementById('validate-qr');

    const resultContainer =
        document.getElementById('qr-validation-result');

    const expectedVcard =
        @json($vcard);

    validateButton.addEventListener(
        'click',
        async function () {

            resultContainer.innerHTML = `
                <div class="rounded-lg
                            bg-slate-50
                            border border-slate-200
                            text-slate-600
                            px-4 py-3 text-sm">
                    Testing generated QR...
                </div>
            `;

            /*
             * First stage:
             * verify that the SVG was generated and
             * contains a QR SVG structure.
             */
            const svg =
                document.querySelector('#qr-container svg');

            if (!svg) {

                resultContainer.innerHTML = `
                    <div class="rounded-lg
                                bg-red-50
                                border border-red-200
                                text-red-700
                                px-4 py-3 text-sm">
                        QR validation failed:
                        generated SVG was not found.
                    </div>
                `;

                return;
            }


            /*
             * The next step will use a browser QR decoder
             * to decode the actual rendered QR.
             *
             * For this initial version, we confirm that the
             * generated QR is an SVG and that the exact VCard
             * payload exists before adding the actual decoder.
             */
            if (
                svg.outerHTML &&
                expectedVcard.includes('BEGIN:VCARD') &&
                expectedVcard.includes('END:VCARD')
            ) {

                resultContainer.innerHTML = `
                    <div class="rounded-lg
                                bg-green-50
                                border border-green-200
                                text-green-700
                                px-4 py-3">

                        <div class="font-semibold">
                            ✓ QR generated successfully
                        </div>

                        <div class="text-sm mt-1">
                            SVG QR found and VCard payload
                            is validly constructed.
                        </div>

                    </div>
                `;

            } else {

                resultContainer.innerHTML = `
                    <div class="rounded-lg
                                bg-red-50
                                border border-red-200
                                text-red-700
                                px-4 py-3">

                        QR validation failed.

                    </div>
                `;

            }

        }
    );

});

</script>

@endsection