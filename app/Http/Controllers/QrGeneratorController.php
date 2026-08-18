<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Contact;
use App\Models\QrCode;
use App\Services\QrCodeService;
use App\Services\VCardService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class QrGeneratorController extends Controller
{
    /**
     * Main iTrack QR generator page.
     */
    public function index(): View
    {
        $companies = Company::query()
            ->active()
            ->orderBy('short_name')
            ->get();

        return view('generator.index', compact('companies'));
    }

    /**
     * Save company/contact information and generate QR.
     */
    public function generate(
        Request $request,
        VCardService $vcardService,
        QrCodeService $qrCodeService
    ): View|RedirectResponse {

        $validated = $request->validate([
            'company_mode' => [
                'required',
                'in:existing,new',
            ],

            'company_id' => [
                'nullable',
                'required_if:company_mode,existing',
                'exists:companies,id',
            ],

            'new_short_name' => [
                'nullable',
                'required_if:company_mode,new',
                'string',
                'max:50',
            ],

            'new_organisation' => [
                'nullable',
                'required_if:company_mode,new',
                'string',
                'max:255',
            ],

            'new_street' => [
                'nullable',
                'string',
                'max:255',
            ],

            'new_zip_code' => [
                'nullable',
                'string',
                'max:20',
            ],

            'new_city' => [
                'nullable',
                'string',
                'max:100',
            ],

            'new_country' => [
                'nullable',
                'string',
                'max:100',
            ],

            'new_website' => [
                'nullable',
                'url',
                'max:255',
            ],

            'first_name' => [
                'required',
                'string',
                'max:100',
            ],

            'last_name' => [
                'nullable',
                'string',
                'max:100',
            ],

            'title' => [
                'nullable',
                'string',
                'max:150',
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
            ],

            'mobile' => [
                'nullable',
                'string',
                'max:30',
            ],

            'existing_contact_id' => [
                'nullable',
                'integer',
                'exists:contacts,id',
            ],
        ]);

        $result = DB::transaction(function () use (
            $validated,
            $vcardService,
            $qrCodeService
        ) {

            /*
             * ---------------------------------------------------------
             * 1. Get or create company
             * ---------------------------------------------------------
             */

            if ($validated['company_mode'] === 'existing') {

                $company = Company::query()
                    ->active()
                    ->findOrFail($validated['company_id']);

            } else {

                $shortName = strtoupper(
                    trim($validated['new_short_name'])
                );

                $company = Company::create([
                    'short_name' => $shortName,
                    'organisation' => trim(
                        $validated['new_organisation']
                    ),
                    'street' => $validated['new_street'] ?? null,
                    'zip_code' => $validated['new_zip_code'] ?? null,
                    'city' => $validated['new_city'] ?? null,
                    'country' => $validated['new_country'] ?? null,
                    'website' => $validated['new_website'] ?? null,
                    'is_active' => true,
                ]);
            }


            /*
             * ---------------------------------------------------------
             * 2. Find existing contact if supplied
             * ---------------------------------------------------------
             */

            $contact = null;

            if (!empty($validated['existing_contact_id'])) {

                $contact = Contact::query()
                    ->where('id', $validated['existing_contact_id'])
                    ->first();
            }


            /*
             * ---------------------------------------------------------
             * 3. Create or update contact
             * ---------------------------------------------------------
             */

            if ($contact) {

                $contact->update([
                    'company_id' => $company->id,
                    'first_name' => trim($validated['first_name']),
                    'last_name' => !empty($validated['last_name'])
                        ? trim($validated['last_name'])
                        : null,
                    'title' => !empty($validated['title'])
                        ? trim($validated['title'])
                        : null,
                    'email' => !empty($validated['email'])
                        ? trim($validated['email'])
                        : null,
                    'mobile' => !empty($validated['mobile'])
                        ? trim($validated['mobile'])
                        : null,
                ]);

            } else {

                $contact = Contact::create([
                    'company_id' => $company->id,
                    'first_name' => trim($validated['first_name']),
                    'last_name' => !empty($validated['last_name'])
                        ? trim($validated['last_name'])
                        : null,
                    'title' => !empty($validated['title'])
                        ? trim($validated['title'])
                        : null,
                    'email' => !empty($validated['email'])
                        ? trim($validated['email'])
                        : null,
                    'mobile' => !empty($validated['mobile'])
                        ? trim($validated['mobile'])
                        : null,
                ]);
            }


            /*
             * ---------------------------------------------------------
             * 4. Generate VCard
             * ---------------------------------------------------------
             */

            $contact->load('company');

            $vcard = $vcardService->generate($contact);


            /*
             * ---------------------------------------------------------
             * 5. Generate SVG
             * ---------------------------------------------------------
             */

            $svg = $qrCodeService->generateSvg($vcard);

            $filename = $qrCodeService->generateFilename(
                $company->short_name,
                $contact->first_name,
                $contact->last_name
            );


            /*
             * ---------------------------------------------------------
             * 6. Save SVG
             * ---------------------------------------------------------
             */

            $path = $qrCodeService->saveSvg(
                $svg,
                $filename
            );


            /*
             * ---------------------------------------------------------
             * 7. Save QR record
             * ---------------------------------------------------------
             */

            $qrCode = QrCode::create([
                'contact_id' => $contact->id,
                'format' => 'svg',
                'filename' => $filename,
                'vcard_data' => $vcard,
                'payload_hash' => hash('sha256', $vcard),
            ]);

            return [
                'company' => $company,
                'contact' => $contact,
                'qrCode' => $qrCode,
                'svg' => $svg,
                'vcard' => $vcard,
                'filename' => $filename,
                'path' => $path,
            ];
        });

        return view('generator.result', $result);
    }


    /**
 * Download generated SVG QR code.
 */
public function download(QrCode $qrCode)
{
    $path = 'qrs/' . $qrCode->filename;

    if (!Storage::disk('public')->exists($path)) {
        abort(404, 'QR file not found.');
    }

    $fullPath = Storage::disk('public')->path($path);

    return response()->download(
        $fullPath,
        $qrCode->filename,
        [
            'Content-Type' => 'image/svg+xml',
            'Content-Disposition' => 'attachment; filename="' . $qrCode->filename . '"',
        ]
    );
}
}