<?php

declare(strict_types=1);

namespace Ardson;

/**
 * Shared validation rules for forms that exist in both the public site and
 * the admin console. Keeping one source avoids public/admin drift.
 */
final class FormRules
{
    /** @return array<string,array<string,mixed>> */
    public static function seafarerRegistration(): array
    {
        return [
            'name' => ['label' => 'Full name', 'required' => true, 'minLength' => 3, 'maxLength' => 120],
            'email' => ['label' => 'Email', 'required' => true, 'type' => 'email', 'maxLength' => 160],
            'phone' => [
                'label' => 'Phone / WhatsApp',
                'required' => true,
                'minLength' => 7,
                'maxLength' => 24,
                'pattern' => '/^[+()\d\s-]+$/',
                'patternMessage' => 'Phone number may only contain digits, spaces, +, -, and parentheses.',
            ],
            'applied_rank' => [
                'label' => 'Applied rank',
                'required' => true,
                'enum' => [
                    'Master / Captain', 'Chief Officer', 'Second Officer',
                    'Third Officer', 'Fourth Officer', 'Deck Cadet', 'Bosun',
                    'Able Seaman (AB)', 'Ordinary Seaman (OS)', 'Deck Rating',
                    'Chief Engineer', 'Second Engineer', 'Third Engineer',
                    'Fourth Engineer', 'Fifth Engineer', 'Engine Cadet', 'ETO',
                    'Electrician', 'Fitter', 'Motorman', 'Oiler', 'Wiper',
                    'Engine Rating',
                    'Chief Officer / 2nd Mate', '2nd Engineer / 3rd Engineer',
                    'Able Seaman (AB) / Bosun', 'Oiler / Fitter',
                    'Chief Cook / Steward',
                ],
            ],
            'vessel_experience' => ['label' => 'Vessel experience', 'maxLength' => 60],
            'certifications' => ['label' => 'Certifications', 'type' => 'array'],
            'job_id' => ['label' => 'Vacancy', 'maxLength' => 64],
            'consent' => ['label' => 'Consent', 'enum' => ['yes', 'on', '1']],
        ];
    }

    /** @return array<string,array<string,mixed>> */
    public static function principalVacancy(): array
    {
        return [
            'company_name' => ['label' => 'Company name', 'required' => true, 'minLength' => 2, 'maxLength' => 160],
            'contact_name' => ['label' => 'Contact name', 'required' => true, 'minLength' => 2, 'maxLength' => 120],
            'email' => ['label' => 'Contact email', 'required' => true, 'type' => 'email', 'maxLength' => 160],
            'phone' => ['label' => 'Phone / WhatsApp', 'maxLength' => 40],
            'title' => ['label' => 'Position title', 'required' => true, 'minLength' => 3, 'maxLength' => 120],
            'category' => ['label' => 'Department', 'required' => true, 'enum' => ['deck', 'engine', 'hotel']],
            'vessel_type' => [
                'label' => 'Vessel type',
                'required' => true,
                'enum' => [
                    'Container Vessel', 'Bulk Carrier', 'General Cargo',
                    'Oil / Product Tanker', 'Chemical Tanker', 'LNG / LPG Carrier',
                    'Offshore Vessel', 'Tugboat', 'Supply Vessel (PSV / AHTS)',
                    'Passenger / Cruise Ship', 'Ferry / Ro-Ro', 'Yacht',
                    'Fishing Vessel', 'Other Vessel',
                    'Container', 'Tanker', 'Bulk', 'LNG', 'Offshore', 'Cruise',
                ],
            ],
            'vessel_name' => ['label' => 'Vessel name', 'maxLength' => 80],
            'flag_state' => ['label' => 'Flag state', 'maxLength' => 60],
            'salary_min' => ['label' => 'Minimum salary', 'type' => 'number', 'min' => 0],
            'salary_max' => ['label' => 'Maximum salary', 'type' => 'number', 'min' => 0],
            'contract_duration' => ['label' => 'Contract duration', 'maxLength' => 60],
            'joining_date' => ['label' => 'Joining date', 'required' => true, 'type' => 'date'],
            'notes' => ['label' => 'Notes', 'maxLength' => 2000],
            'consent' => ['label' => 'Confirmation', 'required' => true, 'enum' => ['yes', 'on', '1']],
        ];
    }

    /** @return array<string,array<string,mixed>> */
    public static function crewRequest(): array
    {
        return [
            'company_name' => ['label' => 'Company name', 'required' => true, 'minLength' => 2, 'maxLength' => 160],
            'email' => ['label' => 'Contact email', 'required' => true, 'type' => 'email', 'maxLength' => 160],
            'vessel_type' => [
                'label' => 'Vessel type',
                'required' => true,
                'enum' => [
                    'Container Vessel', 'Bulk Carrier', 'General Cargo',
                    'Oil / Product Tanker', 'Chemical Tanker', 'LNG / LPG Carrier',
                    'Offshore Vessel', 'Tugboat', 'Supply Vessel (PSV / AHTS)',
                    'Passenger / Cruise Ship', 'Ferry / Ro-Ro', 'Yacht',
                    'Fishing Vessel', 'Other Vessel',
                    'Container', 'Tanker', 'Bulk', 'LNG', 'Offshore', 'Cruise',
                ],
            ],
            'joining_date' => ['label' => 'Joining date', 'required' => true, 'type' => 'date'],
            'required_ranks' => ['label' => 'Required ranks', 'required' => true, 'minLength' => 5, 'maxLength' => 2000],
            'contract_duration' => ['label' => 'Contract duration', 'maxLength' => 60],
            'flag_state' => ['label' => 'Flag state', 'maxLength' => 80],
        ];
    }
}
