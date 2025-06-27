<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Policy;
use Illuminate\Http\Request;

class PoliciesController extends Controller
{
    public function getPrivacyPolicy()
    {
        $privacyPolicy = Policy::where('policy_name', 'Privacy Policy')->firstOrFail();

        $formattedDate = $privacyPolicy ? \Carbon\Carbon::parse($privacyPolicy->current_as_of)->format('F Y') : 'N/A';

        return view('policies.privacy-policy', compact('privacyPolicy', 'formattedDate'));

    }

    public function getTermsOfService()
    {
        try {
            $termsOfService = Policy::where('policy_name', 'Terms of Service')->firstOrFail();

            $formattedDate = $termsOfService ? \Carbon\Carbon::parse($termsOfService->current_as_of)->format('F Y') : 'N/A';

            return view('policies.terms-of-service', compact('termsOfService', 'formattedDate'));
        } catch (\Throwable $th) {
            return redirect()->view('/');
        }
    }
}
