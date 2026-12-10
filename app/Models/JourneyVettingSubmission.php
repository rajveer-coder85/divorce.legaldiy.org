<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JourneyVettingSubmission extends Model
{
    protected $fillable = [
        'reference',
        'access_slug',
        'access_code',
        'access_code_hash',
        'access_slug_created_at',
        'access_enabled_at',
        'access_invited_at',
        'full_name',
        'email',
        'phone',
        'identity_type',
        'identity_number',
        'education_level',
        'employment_status',
        'monthly_income_range',
        'preferred_language',
        'court_experience',
        'separation_status',
        'separation_duration',
        'divorce_stage',
        'papers_filed',
        'legal_document_confidence',
        'support_needs',
        'agreement_status',
        'selected_topics',
        'email_verified_at',
        'submitted_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'identity_number' => 'encrypted',
            'selected_topics' => 'array',
            'email_verified_at' => 'datetime',
            'submitted_at' => 'datetime',
            'access_slug_created_at' => 'datetime',
            'access_enabled_at' => 'datetime',
            'access_invited_at' => 'datetime',
            'access_code' => 'encrypted',
        ];
    }

    public function getMaskedIdentityNumberAttribute(): string
    {
        $number = (string) $this->identity_number;
        $suffix = substr(preg_replace('/[^A-Z0-9]/i', '', $number), -4);

        return $this->identity_type === 'nric'
            ? '••••••-••-'.$suffix
            : '••••••'.$suffix;
    }

    public function getMonthlyIncomeLabelAttribute(): string
    {
        return match ($this->monthly_income_range) {
            'none' => 'No current income',
            'under_2000' => 'Below RM 2,000',
            '2000_3999' => 'RM 2,000–RM 3,999',
            '4000_5999' => 'RM 4,000–RM 5,999',
            '6000_9999' => 'RM 6,000–RM 9,999',
            '10000_plus' => 'RM 10,000 or more',
            'prefer_not' => 'Prefer not to say',
            default => 'Not recorded',
        };
    }

    public function getWhatsappUrlAttribute(): string
    {
        $phone = preg_replace('/\D/', '', $this->phone);
        $message = "Hi {$this->full_name}, I'm Raj from Legal DIY Org. I've been assigned to assist you with your application (Reference: {$this->reference}). Are you still interested in learning more about how we can assist you? If so, please reply \"Yes,\" and I'll guide you through the next steps. Please save this number for future updates. Thank you.";

        return 'https://wa.me/'.$phone.'?text='.rawurlencode($message);
    }
}
