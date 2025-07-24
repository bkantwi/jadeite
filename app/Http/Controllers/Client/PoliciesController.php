<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Policy;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PoliciesController extends Controller
{
    public function getPrivacyPolicy()
    {
        $privacyPolicy = Policy::where('policy_name', 'Privacy Policy')->first();

        $formattedDate = $privacyPolicy && $privacyPolicy->current_as_of
            ? Carbon::parse($privacyPolicy->current_as_of)->format('F Y')
            : null;

        return view('policies.privacy-policy', compact('privacyPolicy', 'formattedDate'));
    }

    public function getTermsOfService()
    {
        $termsOfService = Policy::where('policy_name', 'Terms of Service')->first();

        $formattedDate = $termsOfService && $termsOfService->current_as_of
            ? Carbon::parse($termsOfService->current_as_of)->format('F Y')
            : null;

        return view('policies.terms-of-service', compact('termsOfService', 'formattedDate'));
    }
}
