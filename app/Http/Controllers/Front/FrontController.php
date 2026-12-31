<?php

namespace App\Http\Controllers\Front;
use Illuminate\Support\Facades\DB;
use App\Mail\ContactFormMail;
use App\Models\FieldData;
use App\Models\Page;
use App\Models\PageSection;
use App\Http\Controllers\Controller;
use App\Models\PageSectionItem;
use App\Models\Setting;
use Illuminate\Contracts\Mail\Mailable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use App\Helpers\CmsHelper;
class FrontController extends Controller
{
    public function home()
    {
        $pageData = CmsHelper::getPageData('home');

        return view('front.index', compact('pageData'));
    }

    public function contact()
    {
        return view('front.contact');
    }

    public function faqs()
    {
        return view('front.faqs');
    }

    public function portfolioBeutelGoodman()
    {
        return view('front.portfolio-beutel-goodman');
    }

    public function portfolioCloudx()
    {
        return view('front.portfolio-cloudx');
    }

    public function portfolioDrk()
    {
        return view('front.portfolio-drk');
    }

    public function portfolioGlp()
    {
        return view('front.portfolio-glp');
    }

    public function portfolioIShotIt()
    {
        return view('front.portfolio-i-shot-it');
    }

    public function portfolioIpsx()
    {
        return view('front.portfolio-ipsx');
    }

    public function portfolioLifeDeathMatters()
    {
        return view('front.portfolio-life-death-matters');
    }

    public function portfolioSipello()
    {
        return view('front.portfolio-sipello');
    }

    public function portfolioSkyservice()
    {
        return view('front.portfolio-skyservice');
    }

    public function portfolioSurepay()
    {
        return view('front.portfolio-surepay');
    }

    public function portfolioVolarisGroup()
    {
        return view('front.portfolio-volaris-group');
    }

    public function privacyPolicy()
    {
        // The shared layout's footer (articles, newsletter, locations, copyright)
        // reads from $pageData's "home" sections, so merge those in before
        // overlaying this page's own sections.
        $pageData = array_merge(CmsHelper::getPageData('home'), CmsHelper::getPageData('privacy-policy'));

        return view('front.privacy-policy', compact('pageData'));
    }

    public function termsAndConditions()
    {
        $pageData = array_merge(CmsHelper::getPageData('home'), CmsHelper::getPageData('terms-and-conditions'));

        return view('front.terms-and-conditions', compact('pageData'));
    }

    public function showcase()
    {
        return view('front.showcase');
    }

    public function webDevelopment()
    {
        return view('front.web-development');
    }
    public function websiteRedesignChecklistFromATopWebDesignAgencyInLondon()
    {
        return view('front.website-redesign-checklist-from-a-top-web-design-agency-in-london');
    }

    public function whatAreThe3FeaturesOfAResponsiveWebsite()
    {
        return view('front.what-are-the-3-features-of-a-responsive-website');
    }

    public function whatIsAPpcAgency()
    {
        return view('front.what-is-a-ppc-agency');
    }

    public function whatIsFractionalMarketing()
    {
        return view('front.what-is-fractional-marketing');
    }

    public function whatIsFractionalMarketingFractionalMarketing()
    {
        return view('front.what-is-fractional-marketing-fractional-marketing');
    }

    public function whatIsTheDigitalTransformationPlanForYourBusinessPostLockdown()
    {
        return view('front.what-is-the-digital-transformation-plan-for-your-business-post-lockdown');
    }

    public function whyBusinessesAreOptingForFractionalMarketing()
    {
        return view('front.why-businesses-are-opting-for-fractional-marketing');
    }

    public function whyCustomerRetentionShouldFormTheBasisOfYourMarketingStrategy()
    {
        return view('front.why-customer-retention-should-form-the-basis-of-your-marketing-strategy');
    }

    public function whyDigitalMarketingWillGainMoreImportancePostPandemic()
    {
        return view('front.why-digital-marketing-will-gain-more-importance-post-pandemic');
    }

    public function whyIsInvestingInProfessionalWebDesignCrucialForLondonBasedBusinesses()
    {
        return view('front.why-is-investing-in-professional-web-design-crucial-for-london-based-businesses');
    }

    public function whyYourLondonBasedBusinessNeedsAWebsiteRedesignIn2024()
    {
        return view('front.why-your-london-based-business-needs-a-website-redesign-in-2024');
    }

    public function storeGlobalNewsletter(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        try {
            DB::beginTransaction();

            $section = PageSection::where('section_type', 'form')
                       ->orWhere('section_name', 'LIKE', '%Form%')
                       ->first();

            if (!$section) {
                throw new \Exception('Newsletter section not found in database. Please check section name.');
            }

            $maxOrder = PageSectionItem::where('page_section_id', $section->id)->max('order') ?? 0;

            $item = PageSectionItem::create([
                'page_section_id' => $section->id,
                'order' => $maxOrder + 1,
            ]);

            $field = $section->fields->first();

            if (!$field) {
                throw new \Exception('No fields found for this newsletter section in CMS builder.');
            }

            FieldData::create([
                'page_section_field_id' => $field->id,
                'value' => $request->input('email'),
                'item_id' => $item->id,
            ]);

            DB::commit();

            return back()->with('success', 'Subscribed successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
}