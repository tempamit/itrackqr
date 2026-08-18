<?php

namespace App\Services;

use App\Models\Contact;

class VCardService
{
    /**
     * Build a VCard 3.0 string for a contact.
     */
    public function generate(Contact $contact): string
    {
        $contact->loadMissing('company');

        $company = $contact->company;

        $firstName = $this->escape($contact->first_name);
        $lastName = $this->escape($contact->last_name);

        $fullName = trim(
            $contact->first_name . ' ' . ($contact->last_name ?? '')
        );

        $fullName = $this->escape($fullName);

        $title = $this->escape($contact->title);

        $organisation = $this->escape(
            $company?->organisation
        );

        $street = $this->escape(
            $company?->street
        );

        $city = $this->escape(
            $company?->city
        );

        $zipCode = $this->escape(
            $company?->zip_code
        );

        $country = $this->escape(
            $company?->country
        );

        $email = $this->escape(
            $contact->email
        );

        $mobile = $this->escape(
            $contact->mobile
        );

        $website = $this->escape(
            $company?->website
        );

        $lines = [
            'BEGIN:VCARD',
            'VERSION:3.0',
            "N:{$lastName};{$firstName};;;",
            "FN:{$fullName}",
        ];

        if ($title !== '') {
            $lines[] = "TITLE:{$title}";
        }

        if ($organisation !== '') {
            $lines[] = "ORG:{$organisation}";
        }

        if (
            $street !== '' ||
            $city !== '' ||
            $zipCode !== '' ||
            $country !== ''
        ) {
            $lines[] =
                "ADR;TYPE=WORK:;;{$street};{$city};;{$zipCode};{$country}";
        }

        if ($email !== '') {
            $lines[] = "EMAIL;TYPE=WORK:{$email}";
        }

        if ($mobile !== '') {
            $lines[] = "TEL;TYPE=CELL:{$mobile}";
        }

        if ($website !== '') {
            $lines[] = "URL:{$website}";
        }

        $lines[] = 'END:VCARD';

        return implode("\r\n", $lines) . "\r\n";
    }

    /**
     * Escape VCard special characters.
     */
    protected function escape(?string $value): string
    {
        if ($value === null) {
            return '';
        }

        return str_replace(
            [
                '\\',
                ';',
                ',',
                "\r\n",
                "\r",
                "\n",
            ],
            [
                '\\\\',
                '\;',
                '\,',
                '\n',
                '\n',
                '\n',
            ],
            trim($value)
        );
    }
}