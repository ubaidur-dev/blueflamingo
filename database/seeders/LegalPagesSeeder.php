<?php

namespace Database\Seeders;

use App\Models\FieldData;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\PageSectionField;
use App\Models\PageSectionItem;
use Illuminate\Database\Seeder;

class LegalPagesSeeder extends Seeder
{
    public function run(): void
    {
        $this->buildPage(
            slug: 'privacy-policy',
            name: 'Privacy Policy',
            metaTitle: 'Privacy Policy - Web Design Company in London',
            metaDescription: 'Privacy Policy - This notice discloses the privacy practices for our website, including what personal identifiable information is collected, how it is used, and with whom it may be shared.',
            heroHeading: 'Privacy Policy',
            body: '<p>This notice discloses the privacy practices forLegacy Design Hub.com Thus, this privacy notice applies solely to information collected from this website. It will notify you of the following:</p>'
                . '<ol>'
                . '<li>What personal identifiable information is collected from you through the website, how it is used, and with whom it may be shared.</li>'
                . '<li>The choices that are available to you regarding the use of your data. It will inform you about all the security procedures in place to protect the misuse of your information.</li>'
                . '<li>How you can correct any errors or omissions in the information. Also, information collection, its use and sharing.</li>'
                . '<li>Confidentiality of the services you are undertaking.</li>'
                . '<li>Originality of content, making it plagiarism free.</li>'
                . '</ol>'
                . '<p><br></p><h3>YOUR ACCESS TO AND CONTROL OVER INFORMATION</h3>'
                . '<p>You may choose to discontinue from contacting us in the future. Furthermore, you can do any of the following actions, at any time by contacting us via the email address or phone number provided on our website:</p>'
                . '<ul>'
                . '<li>SEE WHAT DATA WE HAVE ABOUT YOU, IF ANY.</li>'
                . '<li>CHANGE/ CORRECT ANY DATA WE HAVE ABOUT YOU.</li>'
                . '<li>ASK US TO DELETE ANY DATA THAT WE HAVE ABOUT YOU.</li>'
                . '<li>EXPRESS YOUR CONCERNS THAT YOU MAY HAVE ABOUT OUR USE OF YOUR DATA.</li>'
                . '</ul>'
                . '<p><br></p><h3>SECURITY</h3>'
                . "<p>We protect your information offline. Only our employees and contractors who need the information to perform a specific job (for example, billing or the services ordered) are granted access to personally identifiable information. The computers or servers used to store personally identifiable information are kept in a secure environment. All calls and emails exchanged between the two parties 'Client' and employee(s) 'Libertypublishers.com' are recorded for quality and training purposes. There are absolute no chances of any leak in the confidential information.</p>"
                . '<p><br></p><h3>PAYMENT</h3>'
                . '<p>In order to process your order, we may need to collect personal information about you, such as your name, email address, billing address, and phone number. Credit card information is only handled by our third-party credit card provider. Any other relevant information will be provided to our client there and then.</p>'
                . '<p><br></p><h3>IP ADDRESS AND COOKIES</h3>'
                . '<p>Non-personal information such as your IP address, is automatically recorded when you enter our website. This information is used only to diagnose server problems and site administration. Cookies are used on this site to enhance user experience and for collecting usage statistics.</p>'
                . '<p><br></p><h3>INFORMATION ABOUT OUR PRODUCTS AND SERVICES</h3>'
                . '<p>We make every effort to be as accurate as possible in describing the services and products offered onLegacy Design Hub.com. We do not give warranty that the service descriptions or any other content on this site, is accurate, complete, reliable, current, or free of error. Please call or email us immediately if you feel that the service you received from us differs from the descriptions on this website. If you feel that we are not abiding by this privacy policy, you should contact us immediately via telephone or contact us via email at info@Libertypublishers.com. Our support team will resolve your query as soon as possible.</p>'
                . '<p><br></p><h3>CONFIDENTIALITY AND OWNERSHIP</h3>'
                . "<p>While many writing services require recognition or sales incentives, our service is 100% confidential. All communication and content developed or reviewed for the purpose of working together, will never be disclosed to any other party, under any circumstances. We reserve no rights to the products and services that we provide. Everything we edit or write is considered the sole property of the client. If you come under our contact then only you will be recognized as the author and/ or owner of your manuscript/ material.</p>"
                . '<p><br></p><h3>ORIGINALITY</h3>'
                . "<p>We ghostwrite all original content for a client that is and will be free of plagiarism and not copied from any other source. Any and all information submitted to a client that is inspired or researched from another source will be paraphrased and properly cited to ensure the material's reliability, authenticity and originality.</p>",
        );

        $this->buildPage(
            slug: 'terms-and-conditions',
            name: 'Terms & Conditions',
            metaTitle: 'Terms & Conditions - Web Design Company in London',
            metaDescription: 'Terms & Conditions - The use of this Website and/ or our services constitutes your agreement to the following terms and conditions.',
            heroHeading: 'Terms & Conditions',
            body: '<p>The use of this Website and/ or our services constitutes your agreement to the following terms and conditions:</p>'
                . '<ol>'
                . '<li>If you do not agree with any of these terms and conditions, please do not use this Website or Our services.</li>'
                . '<li>If you are under legal age of consent for your respective district than you are not allowed to access or use this Website or Our services.</li>'
                . '<li>You acknowledge and agree that you must be of legal age to purchase any of our products or services available on this Website or otherwise.</li>'
                . '<li>By submitting an order and/or payment, you are acknowledging that you have read and understood these terms and conditions. You are also agreeing to be legally bound by these terms and conditions, which form the entire agreement between You andLegacy Design Hub.com.</li>'
                . '</ol>'
                . '<p><br></p><h3>DEFINITION OF TERMS</h3>'
                . '<p><strong>"Website"</strong> means all online content onLegacy Design Hub.com website pages.</p>'
                . '<p><strong>"Customer," "You," "Yours"</strong> or means and refers to you and/ or any other person submitting an order toLegacy Design Hub.com on your behalf.</p>'
                . '<p><strong>"Company," "We," "Our"</strong> or means and refers to Legacy Design Hub.com, a company registered under the laws of the State.</p>'
                . '<p><strong>"Product or Services"</strong> means and refers to all services and products provided byLegacy Design Hub.com to customer in accordance with his/ her order.</p>'
                . '<p><strong>"Order"</strong> means an order via phone or e-mail made by customer to purchase services or products provided byLegacy Design Hub.com Orders are confirmed by down payments via check, credit card, cash receipt, bank wire transfer, Western Union, or PayPal transfer.</p>'
                . '<p><br></p><h3>OUR SERVICES</h3>'
                . "<p>It is important that you carefully read and understand the refund policy in order to have full knowledge of the privileges and limitations governed by the Liberty Publishers' Policy. It is your obligation to read these Terms and Conditions before submitting any Order and/ or payment to this Website.</p>"
                . '<p><br></p><h3>RETURNS</h3>'
                . '<p>We do not accept any returns on fulfilled orders due to the nature of the products we produce.</p>'
                . '<p>If changes need to be made to ensure quality standards such as editing and proofreading services are adhered to, alongside requirements being followed, we have a revision process in place that is there to help all customers as their satisfaction is the most important thing to us.</p>'
                . '<p>If the fulfilled product does not meet the requirements, as specified at the placement of the order, we will begin an extensive internal review and either revise or recreate the content at no additional cost.</p>'
                . '<p><br></p><h3>REVISIONS</h3>'
                . '<p>Each package has its own revision policy, per the service description of each individual package. We provide revisions within 5 to 10 days of the order going into the Waiting for Customer Approval status in our Order Management Platform. The revision period will depend on the ordered package.</p>'
                . '<p>Revisions come into play at the end of the order process, once the product has been presented for review and the status has updated to Waiting for Customer Approval. At this time, the customer may request revisions directly by sending their assigned Project Manager an email to</p>'
                . '<p>ensure that the original provided requirements have been met on the entire product.</p>'
                . '<p>The customer is always welcome to make changes personally to any content they receive from us after the order has been fulfilled and before publishing as it is delivered in a Word format and they own the rights to it.</p>'
                . '<p><br></p><h3>REFUND POLICY</h3>'
                . "<p>We handle refunds on a case-by-case basis and do our best to stand behind the customer and take care of their needs.</p>"
                . '<p>Our team will always work with the customer to resolve any issues to the best of our ability.</p>'
                . "<p>Circumstances in which a refund may be provided include, but are not limited to, should there be exceptional reason, orders which have not yet been allocated and/or started at the time of the refund request.</p>"
                . "<p>Refunds, if processed, take between 5 to 15 days to reflect on the customer's end. A processing fee of USD 250 or 5% of the order amount (whichever is higher) will be charged in all cases. The confirmation of approval for the refund request will be provided by the support team and can only be made through the original payment method used at the placement of the order. You will also receive a notification of refund via the email used at the original time of checkout.</p>"
                . '<p>We offer refunds only in special cases and specified conditions, detailed as under:</p>'
                . '<p><br></p><h3>CHANGE OF MIND:</h3>'
                . '<ul>'
                . '<li>a) Prior to Project Initiation: The customer is entitled to 100% refund before our writers/ editors start working on the project. If (for any reason) you change your mind and decide to discontinue your project with us after placing your order, you can ask for a refund within one hour of placing your order.</li>'
                . '<li>b) After Project Progress: All refund claims made after the project has been initiated and at least one round of revision is availed by the Client, we may provide a partial refund owing to the need to fairly compensate our internal team.</li>'
                . '</ul>'
                . '<p><br></p><h3>INCOMPETENT DELIVERY:</h3>'
                . '<p>Once the work is delivered, customers are only entitled to claim a refund once they have exhausted all the options detailed as under;</p>'
                . '<ul>'
                . '<li>If it does not comply with project requirements (as requested/ documented by the customer).</li>'
                . "<li>We are committed to provide our customers with 100% satisfaction and offer unlimited revisions to ensure that the delivery is up to the mark. We assign, re-assign and re-write your work to ensure complete satisfaction. Reserve FREE Pages for future, but of same value and you can avail them at any time. If we're still not able to deliver what you asked for, refund will be processed with a mutual agreement on a set percentage (but only in the cases where the delivery is completely off the mark)</li>"
                . '</ul>'
                . '<p><br></p><h3>LATE DELIVERY:</h3>'
                . "<p>We believe in <strong>\"On Time Delivery\"</strong> but if, for any reason we fail to deliver the asked service on time, after at least three attempts to contact us, your refund will be processed once it is established through documentary evidence that the late delivery was the company's fault.</p>"
                . '<p><br></p><h3>REFUND TIME FRAME:</h3>'
                . '<p>Refunds must be claimed within 10 days of first submission/order delivery subject to no revisions availed. Refunds claimed after the set time frame will not be entertained.</p>'
                . '<p>All the customers must note the deadline for claiming refund at the time of placing order.</p>'
                . '<p><br></p><h3>CASES WHERE REFUND WILL NOT BE ISSUED:</h3>'
                . '<ul>'
                . '<li>In case of late delivery due to some minor technical errors, such as grammatical, typing, word count, missing references etc., refunds will be processed with mutual agreement and company will only settle with partial refund or discounts reserved for future purchases.</li>'
                . "<li>Company will not be responsible for any delay from the client's end.</li>"
                . '<li>No refund will be issued on the basis of low word count.</li>'
                . '</ul>'
                . '<p><br></p><h3>MODIFICATIONS TO THE SERVICE AND PRICES</h3>'
                . '<p>Prices and discounts for our services are subject to change without notice.</p>'
                . '<p>We reserve the right at any time to modify or discontinue the Service (or any part or content thereof) without notice at any time.</p>'
                . '<p>We shall not be liable to you or to any third-party for any modification, price change, suspension or discontinuance of the Service.</p>',
        );
    }

    private function buildPage(
        string $slug,
        string $name,
        string $metaTitle,
        string $metaDescription,
        string $heroHeading,
        string $body,
    ): void {
        $page = Page::updateOrCreate(
            ['slug' => $slug],
            [
                'name' => $name,
                'is_cms' => 0,
                'meta_title' => $metaTitle,
                'meta_description' => $metaDescription,
            ]
        );

        $heroSection = PageSection::updateOrCreate(
            ['page_id' => $page->id, 'section_name' => 'hero'],
            ['slug' => "{$slug}-hero", 'order' => 1, 'section_type' => 'content', 'is_listable' => false]
        );
        $this->setSingleField($heroSection, 'heading', 'input', $heroHeading);

        $contentSection = PageSection::updateOrCreate(
            ['page_id' => $page->id, 'section_name' => 'content'],
            ['slug' => "{$slug}-content", 'order' => 2, 'section_type' => 'content', 'is_listable' => false]
        );
        $this->setSingleField($contentSection, 'body', 'textarea', $body);

        // The page used to be modelled as a repeatable "items" list (one CRUD
        // entry per section). It's now a single rich-text field instead, so
        // drop the old repeater section/fields/items if they're still there.
        foreach (['intro', 'items'] as $oldSectionName) {
            $oldSection = PageSection::where('page_id', $page->id)
                ->where('section_name', $oldSectionName)
                ->first();

            if ($oldSection) {
                PageSectionItem::where('page_section_id', $oldSection->id)->delete();
                PageSectionField::where('page_section_id', $oldSection->id)->delete();
                $oldSection->delete();
            }
        }
    }

    private function setSingleField(PageSection $section, string $fieldName, string $fieldType, string $value): void
    {
        $field = PageSectionField::updateOrCreate(
            ['page_section_id' => $section->id, 'field_name' => $fieldName],
            ['field_type' => $fieldType, 'is_multiple' => false]
        );

        FieldData::updateOrCreate(
            ['page_section_field_id' => $field->id, 'item_id' => null],
            ['value' => $value]
        );
    }
}
