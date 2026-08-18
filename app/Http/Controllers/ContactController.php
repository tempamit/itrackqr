<?php

namespace App\Http\Controllers;

use App\Models\QrCode;
use App\Services\QrCodeService;
use App\Services\VCardService;
use Illuminate\Support\Facades\Storage;
use App\Models\Company;
use App\Models\Contact;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ContactController extends Controller
{
    /**
     * Display a searchable list of contacts.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search'));

        $contacts = Contact::query()
            ->with('company')
            ->when($search !== '', function ($query) use ($search) {

                $query->where(function ($query) use ($search) {

                    $query->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('title', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('mobile', 'like', "%{$search}%")
                        ->orWhereHas('company', function ($companyQuery) use ($search) {
                            $companyQuery
                                ->where('short_name', 'like', "%{$search}%")
                                ->orWhere('organisation', 'like', "%{$search}%");
                        });

                });

            })
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->paginate(15)
            ->withQueryString();

        return view('contacts.index', compact(
            'contacts',
            'search'
        ));
    }


    /**
     * Show the contact creation form.
     */
    public function create(): View
    {
        $companies = Company::query()
            ->active()
            ->orderBy('short_name')
            ->get();

        return view('contacts.create', compact('companies'));
    }


    /**
     * Store a newly created contact.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company_id' => [
                'required',
                Rule::exists('companies', 'id')
                    ->where('is_active', true),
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
        ]);

        $contact = Contact::create($validated);

        return redirect()
            ->route('contacts.show', $contact)
            ->with('success', 'Contact created successfully.');
    }


    /**
     * Display a single contact.
     */
    public function show(Contact $contact): View
    {
        $contact->load([
            'company',
            'qrCodes' => function ($query) {
                $query->latest();
            },
        ]);

        return view('contacts.show', compact('contact'));
    }


    /**
     * Show the contact edit form.
     */
    public function edit(Contact $contact): View
    {
        $companies = Company::query()
            ->active()
            ->orderBy('short_name')
            ->get();

        return view('contacts.edit', compact(
            'contact',
            'companies'
        ));
    }


    /**
     * Update an existing contact.
     */
    public function update(
        Request $request,
        Contact $contact
    ): RedirectResponse {
        $validated = $request->validate([
            'company_id' => [
                'required',
                Rule::exists('companies', 'id')
                    ->where('is_active', true),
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
        ]);

        $contact->update($validated);

        return redirect()
            ->route('contacts.show', $contact)
            ->with('success', 'Contact updated successfully.');
    }


    /**
     * Return company details for the contact form.
     *
     * Used by AJAX when a company is selected.
     */
    public function companyData(Company $company): JsonResponse
    {
        if (!$company->is_active) {
            return response()->json([
                'message' => 'Company is inactive.',
            ], 404);
        }

        return response()->json([
            'id' => $company->id,
            'short_name' => $company->short_name,
            'organisation' => $company->organisation,
            'street' => $company->street,
            'zip_code' => $company->zip_code,
            'city' => $company->city,
            'country' => $company->country,
            'website' => $company->website,
        ]);
    }


    /**
     * Search existing contacts before creating a new one.
     *
     * Searches by:
     * - First name
     * - Last name
     * - Full name
     * - Title
     * - Email
     * - Mobile
     * - Company short name
     * - Organisation
     *
     * The full-name SQL is written differently for SQLite and
     * MySQL/MariaDB so it works both locally and on Coolify.
     */
    public function search(Request $request): JsonResponse
    {
        $search = trim((string) $request->input('q'));

        if ($search === '' || mb_strlen($search) < 2) {
            return response()->json([
                'results' => [],
            ]);
        }

        $contacts = Contact::query()
            ->with('company')
            ->where(function ($query) use ($search) {

                /*
                 * Basic contact fields
                 */
                $query->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('mobile', 'like', "%{$search}%");

                /*
                 * Company fields
                 */
                $query->orWhereHas('company', function ($companyQuery) use ($search) {
                    $companyQuery
                        ->where('short_name', 'like', "%{$search}%")
                        ->orWhere('organisation', 'like', "%{$search}%");
                });

                /*
                 * Full name search.
                 *
                 * SQLite:
                 *     first_name || ' ' || last_name
                 *
                 * MySQL / MariaDB:
                 *     CONCAT(first_name, ' ', last_name)
                 */
                $driver = $query->getModel()
                    ->getConnection()
                    ->getDriverName();

                if ($driver === 'sqlite') {
                    $query->orWhereRaw(
                        "first_name || ' ' || COALESCE(last_name, '') LIKE ?",
                        ["%{$search}%"]
                    );
                } else {
                    $query->orWhereRaw(
                        "CONCAT(first_name, ' ', COALESCE(last_name, '')) LIKE ?",
                        ["%{$search}%"]
                    );
                }
            })
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->limit(10)
            ->get();

        return response()->json([
            'results' => $contacts->map(function (Contact $contact) {
                return [
                    'id' => $contact->id,
                    'name' => $contact->full_name,
                    'company' => $contact->company?->short_name,
                    'organisation' => $contact->company?->organisation,
                    'email' => $contact->email,
                    'mobile' => $contact->mobile,
                    'url' => route('contacts.show', $contact),
                ];
            }),
        ]);
    }
    /**
 * Generate a VCard QR code for a contact.
 */
public function generateQr(
    Contact $contact,
    VCardService $vcardService,
    QrCodeService $qrCodeService
): View {
    $contact->load('company');

    $vcard = $vcardService->generate($contact);

    $svg = $qrCodeService->generateSvg($vcard);

    $filename = $qrCodeService->generateFilename(
        $contact->company->short_name,
        $contact->first_name,
        $contact->last_name
    );

    return view('contacts.qr', [
        'contact' => $contact,
        'vcard' => $vcard,
        'svg' => $svg,
        'filename' => $filename,
    ]);
}


/**
 * Save the generated QR code.
 */
public function saveQr(
    Request $request,
    Contact $contact,
    VCardService $vcardService,
    QrCodeService $qrCodeService
): RedirectResponse {
    $contact->load('company');

    $vcard = $vcardService->generate($contact);

    $svg = $qrCodeService->generateSvg($vcard);

    $filename = $qrCodeService->generateFilename(
        $contact->company->short_name,
        $contact->first_name,
        $contact->last_name
    );

    $path = $qrCodeService->saveSvg(
        $svg,
        $filename
    );

    QrCode::create([
        'contact_id' => $contact->id,
        'format' => 'svg',
        'filename' => $filename,
        'vcard_data' => $vcard,
        'payload_hash' => hash('sha256', $vcard),
    ]);

    return redirect()
        ->route('contacts.show', $contact)
        ->with(
            'success',
            "QR code {$filename} generated successfully."
        );
}


/**
 * Download an existing QR code.
 */
public function downloadQr(QrCode $qrCode)
{
    $path = 'qrs/' . $qrCode->filename;

    if (!Storage::disk('public')->exists($path)) {
        abort(404, 'QR file not found.');
    }

    return Storage::disk('public')->download(
        $path,
        $qrCode->filename,
        [
            'Content-Type' => 'image/svg+xml',
        ]
    );
}
/**
 * Return complete contact data for the QR generator.
 */
public function data(Contact $contact): JsonResponse
{
    $contact->load('company');

    return response()->json([
        'id' => $contact->id,

        'first_name' => $contact->first_name,
        'last_name' => $contact->last_name,
        'title' => $contact->title,
        'email' => $contact->email,
        'mobile' => $contact->mobile,

        'company' => [
            'id' => $contact->company?->id,
            'short_name' => $contact->company?->short_name,
            'organisation' => $contact->company?->organisation,
            'street' => $contact->company?->street,
            'zip_code' => $contact->company?->zip_code,
            'city' => $contact->company?->city,
            'country' => $contact->company?->country,
            'website' => $contact->company?->website,
        ],
    ]);
}
}