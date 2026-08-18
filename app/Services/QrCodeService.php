<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrCodeService
{
    /**
     * Generate an SVG QR code for the supplied VCard payload.
     */
    public function generateSvg(string $vcard): string
    {
        return QrCode::format('svg')
            ->size(600)
            ->margin(2)
            ->errorCorrection('H')
            ->generate($vcard);
    }

    /**
     * Generate the standard filename:
     *
     * CompanyShortName_FirstName_LastName.svg
     */
    public function generateFilename(
        string $companyShortName,
        string $firstName,
        ?string $lastName = null
    ): string {
        $parts = array_filter([
            $companyShortName,
            $firstName,
            $lastName,
        ]);

        $parts = array_map(function ($part) {
            return $this->cleanFilenamePart($part);
        }, $parts);

        return implode('_', $parts) . '.svg';
    }

    /**
     * Save the SVG file in storage/app/public/qrs.
     */
    public function saveSvg(
        string $svg,
        string $filename
    ): string {
        $path = 'qrs/' . $filename;

        Storage::disk('public')->put($path, $svg);

        return $path;
    }

    /**
     * Remove characters that are unsuitable for filenames.
     */
    protected function cleanFilenamePart(string $value): string
    {
        $value = trim($value);

        $value = Str::ascii($value);

        $value = preg_replace(
            '/[^A-Za-z0-9_-]+/',
            '_',
            $value
        );

        $value = preg_replace(
            '/_+/',
            '_',
            $value
        );

        return trim($value, '_');
    }
}