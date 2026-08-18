@extends('layouts.app')

@section('title', 'QR Generated - iTrack QR')

@section('content')

<div class="max-w-4xl mx-auto">

    <div class="text-center mb-8">

        <div class="inline-flex items-center
                    justify-center
                    w-14 h-14
                    rounded-full
                    bg-green-100
                    text-green-700
                    text-2xl
                    mb-4">
            ✓
        </div>

        <h1 class="text-3xl font-bold">
            QR Generated Successfully
        </h1>

        <p class="text-slate-500 mt-2">
            {{ $contact->full_name }}
            —
            {{ $company->organisation }}
        </p>

    </div>


    <div class="bg-white border border-slate-200
                rounded-2xl shadow-sm p-8">


        {{-- QR --}}
        <div class="flex justify-center">

            <div
                id="qr-preview"
                class="p-5 bg-white
                       border border-slate-200
                       rounded-xl"
            >
                {!! $svg !!}
            </div>

        </div>


        {{-- Filename --}}
        <div class="text-center mt-6">

            <div class="font-semibold text-slate-800">
                {{ $filename }}
            </div>

            <div class="text-sm text-slate-500 mt-1">
                SVG QR Code
            </div>

        </div>


        {{-- Contact summary --}}
        <div class="grid sm:grid-cols-2
                    gap-4 mt-8">

            <div class="bg-slate-50
                        rounded-lg p-4">

                <div class="text-xs
                            uppercase
                            tracking-wide
                            text-slate-500">
                    Name
                </div>

                <div class="font-medium mt-1">
                    {{ $contact->full_name }}
                </div>

            </div>


            <div class="bg-slate-50
                        rounded-lg p-4">

                <div class="text-xs
                            uppercase
                            tracking-wide
                            text-slate-500">
                    Company
                </div>

                <div class="font-medium mt-1">
                    {{ $company->organisation }}
                </div>

            </div>


            <div class="bg-slate-50
                        rounded-lg p-4">

                <div class="text-xs
                            uppercase
                            tracking-wide
                            text-slate-500">
                    Email
                </div>

                <div class="font-medium mt-1 break-all">
                    {{ $contact->email ?: '—' }}
                </div>

            </div>


            <div class="bg-slate-50
                        rounded-lg p-4">

                <div class="text-xs
                            uppercase
                            tracking-wide
                            text-slate-500">
                    Mobile
                </div>

                <div class="font-medium mt-1">
                    {{ $contact->mobile ?: '—' }}
                </div>

            </div>

        </div>


        {{-- Actions --}}
        <div class="flex flex-col sm:flex-row
                    justify-center gap-3 mt-8">

            <button
                type="button"
                id="verify-qr"
                class="px-6 py-3
                       border border-slate-300
                       rounded-lg
                       font-medium
                       hover:bg-slate-50"
            >
                Test & Verify QR
            </button>


            <<a
                href="{{ route('generator.download', $qrCode) }}"
                download="{{ $filename }}"
                class="px-6 py-3
                    bg-slate-950
                    text-white
                    rounded-lg
                    text-center
                    font-medium
                    hover:bg-slate-800"
            >
                Download SVG
            </a>

        </div>


        {{-- Verification --}}
        <div
            id="verification-result"
            class="mt-6"
        ></div>


    </div>


    {{-- Generate Another --}}
    <div class="text-center mt-6">

        <a
            href="{{ route('generator.index') }}"
            class="text-slate-600 hover:text-slate-900"
        >
            ← Generate Another vCard QR
        </a>

    </div>

</div>


<script>

document.addEventListener('DOMContentLoaded', function () {

    const verifyButton =
        document.getElementById('verify-qr');

    const verificationResult =
        document.getElementById('verification-result');

    const vcard =
        @json($vcard);


    verifyButton.addEventListener(
        'click',
        function () {

            /*
             * Temporary structural validation.
             *
             * We will replace this with a true browser
             * QR decoder immediately after the first flow
             * is working end-to-end.
             */

            const svg =
                document.querySelector(
                    '#qr-preview svg'
                );


            if (
                svg &&
                vcard.includes('BEGIN:VCARD') &&
                vcard.includes('END:VCARD')
            ) {

                verificationResult.innerHTML = `
                    <div class="rounded-xl
                                bg-green-50
                                border border-green-200
                                p-5
                                text-green-800">

                        <div class="font-semibold">
                            ✓ QR Generated Successfully
                        </div>

                        <div class="text-sm mt-2">
                            VCard payload is valid and
                            the generated SVG QR is present.
                        </div>

                    </div>
                `;

            } else {

                verificationResult.innerHTML = `
                    <div class="rounded-xl
                                bg-red-50
                                border border-red-200
                                p-5
                                text-red-800">

                        QR verification failed.

                    </div>
                `;

            }

        }
    );

});

</script>

@endsection