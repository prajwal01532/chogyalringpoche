<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\SiteContent;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Lang;

/**
 * Support BIA pages: the /support-bia/donations and /support-bia/corporate route closures
 * (routes/web.php) + resources/views/support-bia/{donations,corporate}.blade.php.
 * Every $getSetting(...) call of the views is resolved here, keyed by its setting key.
 */
class SupportController extends Controller
{
    /** Same settings array as the route closures (only type=image keys resolved to URLs). */
    private function settings(): array
    {
        $settings = SiteContent::all()->pluck('value', 'key')->toArray();
        $imageKeys = SiteContent::where('type', 'image')->pluck('key')->toArray();
        foreach ($imageKeys as $key) {
            if (isset($settings[$key])) {
                $settings[$key] = SiteContent::getValue($key);
            }
        }

        return $settings;
    }

    /** The views' @php $getSetting closure for the given lang section. */
    private function getter(array $settings, string $section): \Closure
    {
        return function ($key, $default = null) use ($settings, $section) {
            $transKey = "site.{$section}.{$key}";
            if (App::getLocale() === 'zh' && Lang::has($transKey)) {
                return __($transKey);
            }

            return $settings[$key] ?? $default;
        };
    }

    /** GET /api/v1/pages/donations */
    public function donations()
    {
        $g = $this->getter($this->settings(), 'donations_page');

        $s = [
            'hero_label' => $g('hero_label', __('site.donations_page.hero_label')),
            'hero_title' => $g('hero_title', __('site.donations_page.hero_title')),
            'hero_title_italic' => $g('hero_title_italic', __('site.donations_page.hero_title_italic')),
            'hero_desc' => $g('hero_desc', __('site.donations_page.hero_desc')),
            'intro_quote' => $g('intro_quote', __('site.donations_page.intro_quote')),
            'intro_note' => $g('intro_note', __('site.donations_page.intro_note')),
            'transfer_methods' => $g('transfer_methods', __('site.donations_page.transfer_methods')),
            'bank_accounts' => $g('bank_accounts', __('site.donations_page.bank_accounts')),
            // Nepal
            'nepal_country' => $g('nepal_country', __('site.donations_page.banks.nepal.country')),
            'nepal_acc_name' => $g('nepal_acc_name', 'BIA Foundation'),
            'nepal_bank_name' => $g('nepal_bank_name', 'Nepal Investment Bank Ltd.'),
            'nepal_acc_num' => $g('nepal_acc_num', '02401030255301'),
            'nepal_swift' => $g('nepal_swift', 'NIBLNPKT'),
            'nepal_address_val' => $g('nepal_address_val', __('site.donations_page.banks.nepal.address_val')),
            // Switzerland
            'swiss_country' => $g('swiss_country', __('site.donations_page.banks.switzerland.country')),
            'swiss_holder' => $g('swiss_holder', 'B.I.A.'),
            'swiss_bank' => $g('swiss_bank', 'Postfinance'),
            'swiss_iban' => $g('swiss_iban', 'CH04 0900 0000 6129 8575 4'),
            'swiss_acc_num' => $g('swiss_acc_num', '61-298575-4'),
            'swiss_swift' => $g('swiss_swift', 'POFICHBEXXX'),
            // Germany
            'germany_country' => $g('germany_country', __('site.donations_page.banks.germany.country')),
            'germany_assoc' => $g('germany_assoc', 'BIA Deutschland e.V.'),
            'germany_bank' => $g('germany_bank', 'Mainzer Volksbank eG'),
            'germany_iban' => $g('germany_iban', 'DE56 5519 0000 0932 7960 14'),
            'germany_bic' => $g('germany_bic', 'MVBMDE55'),
            // Austria
            'austria_country' => $g('austria_country', __('site.donations_page.banks.austria.country')),
            'austria_rep' => $g('austria_rep', 'Sertshang Orphanage Austria'),
            'austria_rep_sub' => $g('austria_rep_sub', __('site.donations_page.banks.austria.rep_sub')),
            'austria_email' => $g('austria_email', 'office@sertshang-orphanage.org'),
            'austria_acc_name' => $g('austria_acc_name', 'Sertshang Orphanage Austria'),
            'austria_iban' => $g('austria_iban', 'AT10 1200 0512 6180 9601'),
            'austria_swift' => $g('austria_swift', 'BKAUATWW'),
            // About
            'about_title' => $g('about_title', __('site.donations_page.about_title')),
            'about_p1' => $g('about_p1', __('site.donations_page.about_p1')),
            'about_p2' => $g('about_p2', __('site.donations_page.about_p2')),
        ];

        return response()->json(['settings' => $s]);
    }

    /** GET /api/v1/pages/corporate */
    public function corporate()
    {
        $g = $this->getter($this->settings(), 'corporate_page');

        $s = [
            'hero_label' => $g('hero_label', __('site.corporate_page.hero_label')),
            'hero_title' => $g('hero_title', __('site.corporate_page.hero_title')),
            'hero_title_italic' => $g('hero_title_italic', __('site.corporate_page.hero_title_italic')),
            'hero_desc' => $g('hero_desc', __('site.corporate_page.hero_desc')),
            'collab_label' => $g('collab_label', __('site.corporate_page.collab_label')),
            'collab_title' => $g('collab_title', __('site.corporate_page.collab_title')),
            'collab_title_italic' => $g('collab_title_italic', __('site.corporate_page.collab_title_italic')),
            'collab_desc' => $g('collab_desc', __('site.corporate_page.collab_desc')),
            'pathway_csr_title' => $g('pathway_csr_title', __('site.corporate_page.pathways.csr.title')),
            'pathway_csr_desc' => $g('pathway_csr_desc', __('site.corporate_page.pathways.csr.desc')),
            'pathway_gifting_title' => $g('pathway_gifting_title', __('site.corporate_page.pathways.gifting.title')),
            'pathway_gifting_desc' => $g('pathway_gifting_desc', __('site.corporate_page.pathways.gifting.desc')),
            'pathway_solidarity_title' => $g('pathway_solidarity_title', __('site.corporate_page.pathways.solidarity.title')),
            'pathway_solidarity_desc' => $g('pathway_solidarity_desc', __('site.corporate_page.pathways.solidarity.desc')),
            'pathway_employee_title' => $g('pathway_employee_title', __('site.corporate_page.pathways.employee.title')),
            'pathway_employee_desc' => $g('pathway_employee_desc', __('site.corporate_page.pathways.employee.desc')),
            // null → /images/projects/bia_cafe.png (frontend copy of public/images)
            'cafe_image' => $g('cafe_image'),
            'cafe_location_val' => $g('cafe_location_val', __('site.corporate_page.cafe.location_val')),
            'cafe_location_label' => $g('cafe_location_label', __('site.corporate_page.cafe.location_label')),
            'cafe_label' => $g('cafe_label', __('site.corporate_page.cafe.label')),
            'cafe_title' => $g('cafe_title', __('site.corporate_page.cafe.title')),
            'cafe_title_italic' => $g('cafe_title_italic', __('site.corporate_page.cafe.title_italic')),
            'cafe_desc_p1' => $g('cafe_desc_p1', __('site.corporate_page.cafe.desc_p1')),
            'cafe_desc_p2' => $g('cafe_desc_p2', __('site.corporate_page.cafe.desc_p2')),
            'cafe_instagram' => $g('cafe_instagram', __('site.corporate_page.cafe.instagram')),
            'cafe_facebook' => $g('cafe_facebook', __('site.corporate_page.cafe.facebook')),
            'cta_title' => $g('cta_title', __('site.corporate_page.cta.title')),
            'cta_desc' => $g('cta_desc', __('site.corporate_page.cta.desc')),
            'cta_btn' => $g('cta_btn', __('site.corporate_page.cta.btn')),
        ];

        return response()->json(['settings' => $s]);
    }
}
