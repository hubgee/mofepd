<?php

namespace Tests\Feature;

use Tests\TestCase;

class ResourcesPagesTest extends TestCase
{
    /**
     * @return array<string, array{0: string, 1: string, 2: string}>
     */
    private function resourcesPages(): array
    {
        return [
            'MoFEA Strategic Documents' => ['resources.strategic-documents.mofea-strategic-documents', '/resources/strategic-documents/mofea-strategic-documents', 'MoFEA Strategic Documents'],
            'PFM Rolling Plans' => ['resources.strategic-documents.pfm-rolling-plans', '/resources/strategic-documents/pfm-rolling-plans', 'PFM Rolling Plans'],
            'Budget Statements' => ['resources.budget-statements', '/resources/budget-statements', 'Budget Statements'],
            'Speeches' => ['resources.speeches', '/resources/speeches', 'Speeches'],
            'Press Releases' => ['resources.press-releases', '/resources/press-releases', 'Press Releases'],
            'Revenue Returns' => ['resources.reports.revenue-returns', '/resources/reports/revenue-returns', 'Revenue Returns'],
            'Budget Performance Quarterly Reports' => ['resources.reports.budget-performance-quarterly-reports', '/resources/reports/budget-performance-quarterly-reports', 'Budget Performance Quarterly Reports'],
            'Annual Economic Reports' => ['resources.reports.annual-economic-reports', '/resources/reports/annual-economic-reports', 'Annual Economic Reports'],
            'SOE Annual Consolidated Reports' => ['resources.reports.soe-annual-consolidated-reports', '/resources/reports/soe-annual-consolidated-reports', 'SOE Annual Consolidated Reports'],
            'Debt and Aid' => ['resources.reports.debt-and-aid', '/resources/reports/debt-and-aid', 'Debt and Aid Reports'],
            'Expenditure Reports' => ['resources.reports.expenditure-reports', '/resources/reports/expenditure-reports', 'Expenditure Reports'],
            'Legislation' => ['resources.legislation', '/resources/legislation', 'Legislation'],
            'Tenders' => ['resources.tenders', '/resources/tenders', 'Tenders'],
            'Photo and Video Gallery' => ['resources.photo-and-video-gallery', '/resources/photo-and-video-gallery', 'Photo and Video Gallery'],
        ];
    }

    public function test_every_resources_dropdown_item_has_its_own_local_page(): void
    {
        $home = $this->get('/');

        $home->assertOk();
        $home->assertDontSee('finance.gov.mw', false);

        foreach ($this->resourcesPages() as [$routeName, $path, $title]) {
            $this->assertSame(url($path), route($routeName));

            $response = $this->get($path);

            $response->assertOk();
            $response->assertSee('<h1 class="title page-title">'.e($title).'</h1>', false);
            $response->assertSee('<span>'.e($title).'</span>', false);
            $response->assertSee('id="sidebar-second"', false);
            $response->assertDontSee('finance.gov.mw', false);

            $home->assertSee('href="'.e(url($path)).'"', false);
        }
    }

    public function test_mofea_strategic_documents_page_lists_first_page_with_local_assets(): void
    {
        $response = $this->get('/resources/strategic-documents/mofea-strategic-documents');

        $response->assertOk();
        $response->assertSee('<h1 class="title page-title">MoFEA Strategic Documents</h1>', false);
        $response->assertSee('12 October 2026', false);
        $response->assertSee('SOCIAL SPENDING TRACKER 2026-27 -Q1', false);
        $response->assertSee('2024 MDHS Full Report Final', false);
        $response->assertSee('7.72 MB', false);
        $response->assertSee('file--mime-image-jpeg file--image', false);
        $response->assertSee('file--mime-application-pdf file--application-pdf', false);
        $response->assertDontSee('Medium Term Debt Management Strategy 2018 - 2022', false);
        $response->assertSee('id="sidebar-second"', false);
        $response->assertSee('<h2 class="title">News</h2>', false);
        $response->assertDontSee('finance.gov.mw', false);
        $response->assertDontSee('/documents/uploads/', false);
        $this->assertSame(10, substr_count($response->getContent(), 'class="downloadable-documents views-row"'));
    }

    public function test_mofea_strategic_documents_paginates_locally(): void
    {
        $secondPage = $this->get('/resources/strategic-documents/mofea-strategic-documents?page=1');

        $secondPage->assertOk();
        $secondPage->assertSee('Joint Press Statement Malawi-German Negotiations 2025 Entwurf 2611_213.pdf', false);
        $secondPage->assertSee('Domestic Revenue Mobilization Strategy 2021-2026', false);
        $secondPage->assertDontSee('SOCIAL SPENDING TRACKER 2026-27 -Q1', false);
        $secondPage->assertSee('href="'.e(route('resources.strategic-documents.mofea-strategic-documents', ['page' => 0])).'"', false);
        $this->assertSame(10, substr_count($secondPage->getContent(), 'class="downloadable-documents views-row"'));

        $lastPage = $this->get('/resources/strategic-documents/mofea-strategic-documents?page=2');

        $lastPage->assertOk();
        $lastPage->assertSee('Medium Term Debt Management Strategy 2018 - 2022', false);
        $lastPage->assertSee('Significant Accounting Policies 30 June 2019', false);
        $this->assertSame(5, substr_count($lastPage->getContent(), 'class="downloadable-documents views-row"'));
        $lastPage->assertSee('pager__item is-active', false);

        $outOfRange = $this->get('/resources/strategic-documents/mofea-strategic-documents?page=99');

        $outOfRange->assertOk();
        $outOfRange->assertSee('Significant Accounting Policies 30 June 2019', false);
        $outOfRange->assertDontSee('SOCIAL SPENDING TRACKER 2026-27 -Q1', false);
    }

    public function test_pfm_rolling_plans_page_lists_documents_without_pagination(): void
    {
        $response = $this->get('/resources/strategic-documents/pfm-rolling-plans');

        $response->assertOk();
        $response->assertSee('<h1 class="title page-title">PFM Rolling Plans</h1>', false);
        $response->assertSee('PFM (Cash mgt_PPP_IFMIS, TSA) Regulations 2023', false);
        $response->assertSee('National Budget Regulations.', false);
        $response->assertSee('Financial Discussion Analysis', false);
        $response->assertSee('602.84 KB', false);
        $response->assertSee('689 views', false);
        $response->assertSee('id="sidebar-second"', false);
        $response->assertSee('<h2 class="title">News</h2>', false);
        $response->assertDontSee('finance.gov.mw', false);
        $response->assertDontSee('/documents/uploads/', false);
        $response->assertDontSee('class="pager"', false);
        $this->assertSame(7, substr_count($response->getContent(), 'class="downloadable-documents views-row"'));
    }

    public function test_budget_statements_page_paginates_all_live_documents_locally(): void
    {
        $firstPage = $this->get('/resources/budget-statements');

        $firstPage->assertOk();
        $firstPage->assertSee('<h1 class="title page-title">Budget Statements</h1>', false);
        $firstPage->assertSee('Doc_5 2026-27 Program Based budget Document - Subvented Organizations', false);
        $firstPage->assertSee('Doc 4_2024_25 Approved Detailed Estimates Vol. 3', false);
        $firstPage->assertSee('views-field views-field-nothing', false);
        $firstPage->assertSee('15663 views', false);
        $firstPage->assertSee('id="sidebar-second"', false);
        $firstPage->assertSee('href="'.e(route('resources.budget-statements', ['page' => 1])).'"', false);
        $firstPage->assertSee('href="'.e(route('resources.budget-statements', ['page' => 5])).'"', false);
        $firstPage->assertDontSee('Provisional Budget Statement Presentation 2019', false);
        $firstPage->assertDontSee('finance.gov.mw', false);
        $firstPage->assertDontSee('/documents/uploads/', false);
        $this->assertSame(10, substr_count($firstPage->getContent(), 'class="downloadable-documents views-row"'));

        $lastPage = $this->get('/resources/budget-statements?page=5');

        $lastPage->assertOk();
        $lastPage->assertSee('30 April 2020', false);
        $lastPage->assertSee('Provisional Budget Statement Presentation 2019', false);
        $lastPage->assertDontSee('Doc_5 2026-27 Program Based budget Document - Subvented Organizations', false);
        $lastPage->assertSee('pager__item is-active', false);
        $this->assertSame(9, substr_count($lastPage->getContent(), 'class="downloadable-documents views-row"'));
    }

    public function test_speeches_page_lists_live_documents_locally(): void
    {
        $response = $this->get('/resources/speeches');

        $response->assertOk();
        $response->assertSee('<h1 class="title page-title">Speeches</h1>', false);
        $response->assertSee('HE._SONA_2026_FEBRUARY_13', false);
        $response->assertSee('SONA Taking Stock and Advantage of our Progress in Achieving Economic Recovery and Resilience.pdf', false);
        $response->assertSee('988 views', false);
        $response->assertSee('id="sidebar-second"', false);
        $response->assertDontSee('class="pager"', false);
        $response->assertDontSee('finance.gov.mw', false);
        $response->assertDontSee('/documents/uploads/', false);
        $this->assertSame(2, substr_count($response->getContent(), 'class="downloadable-documents views-row"'));
    }

    public function test_press_releases_page_lists_live_documents_with_docx_icon(): void
    {
        $response = $this->get('/resources/press-releases');

        $response->assertOk();
        $response->assertSee('<h1 class="title page-title">Press Releases</h1>', false);
        $response->assertSee('Rapid Credit Facility Press Release', false);
        $response->assertSee('Update on the Status of the COVID 19 Funds Utilization Audits', false);
        $response->assertSee('file--x-office-document', false);
        $response->assertSee('2171 views', false);
        $response->assertSee('id="sidebar-second"', false);
        $response->assertDontSee('class="pager"', false);
        $response->assertDontSee('finance.gov.mw', false);
        $response->assertDontSee('/documents/uploads/', false);
        $this->assertSame(6, substr_count($response->getContent(), 'class="downloadable-documents views-row"'));
    }

    public function test_revenue_returns_page_lists_live_document_locally(): void
    {
        $response = $this->get('/resources/reports/revenue-returns');

        $response->assertOk();
        $response->assertSee('<h1 class="title page-title">Revenue Returns</h1>', false);
        $response->assertSee('Consolidated Revenue Returns for July 2019 - February 2020', false);
        $response->assertSee('422.96 KB', false);
        $response->assertSee('710 views', false);
        $response->assertSee('id="sidebar-second"', false);
        $response->assertDontSee('class="pager"', false);
        $response->assertDontSee('finance.gov.mw', false);
        $response->assertDontSee('/documents/uploads/', false);
        $this->assertSame(1, substr_count($response->getContent(), 'class="downloadable-documents views-row"'));
    }

    public function test_budget_performance_quarterly_reports_page_paginates_live_documents(): void
    {
        $firstPage = $this->get('/resources/reports/budget-performance-quarterly-reports');

        $firstPage->assertOk();
        $firstPage->assertSee('<h1 class="title page-title">Budget Performance Quarterly Reports</h1>', false);
        $firstPage->assertSee('SOCIAL SPENDING TRACKER 2026-27 -Q1', false);
        $firstPage->assertSee('Social Spending Tracker Table 2023- 2024 FY', false);
        $firstPage->assertSee('1932 views', false);
        $firstPage->assertSee('href="'.e(route('resources.reports.budget-performance-quarterly-reports', ['page' => 1])).'"', false);
        $firstPage->assertSee('href="'.e(route('resources.reports.budget-performance-quarterly-reports', ['page' => 2])).'"', false);
        $firstPage->assertDontSee('Social Spending Tracker 2022-2023 Q2 FY', false);
        $firstPage->assertDontSee('finance.gov.mw', false);
        $this->assertSame(10, substr_count($firstPage->getContent(), 'class="downloadable-documents views-row"'));

        $lastPage = $this->get('/resources/reports/budget-performance-quarterly-reports?page=2');

        $lastPage->assertOk();
        $lastPage->assertSee('Quarter 1 Payroll Performance For 2020 - 2021 FY', false);
        $lastPage->assertSee('Social Spending Tracker 2022-2023 Q2 FY', false);
        $lastPage->assertDontSee('SOCIAL SPENDING TRACKER 2026-27 -Q1', false);
        $lastPage->assertSee('pager__item is-active', false);
        $this->assertSame(2, substr_count($lastPage->getContent(), 'class="downloadable-documents views-row"'));
    }

    public function test_annual_economic_reports_page_paginates_live_documents(): void
    {
        $firstPage = $this->get('/resources/reports/annual-economic-reports');

        $firstPage->assertOk();
        $firstPage->assertSee('<h1 class="title page-title">Annual Economic Reports</h1>', false);
        $firstPage->assertSee('ECONOMIC AND FISCAL POLICY STATEMENT 2027', false);
        $firstPage->assertSee('2020- 2021 Annual Public Debt Report', false);
        $firstPage->assertSee('3814 views', false);
        $firstPage->assertSee('href="'.e(route('resources.reports.annual-economic-reports', ['page' => 1])).'"', false);
        $firstPage->assertDontSee('Bank Reconciliation Compliance Report Summary for 2019 - 2020 FY', false);
        $firstPage->assertDontSee('finance.gov.mw', false);
        $this->assertSame(10, substr_count($firstPage->getContent(), 'class="downloadable-documents views-row"'));

        $secondPage = $this->get('/resources/reports/annual-economic-reports?page=1');

        $secondPage->assertOk();
        $secondPage->assertSee('2021 Annual Economic Report', false);
        $secondPage->assertSee('Bank Reconciliation Compliance Report Summary for 2019 - 2020 FY', false);
        $secondPage->assertDontSee('ECONOMIC AND FISCAL POLICY STATEMENT 2027', false);
        $secondPage->assertSee('pager__item is-active', false);
        $this->assertSame(4, substr_count($secondPage->getContent(), 'class="downloadable-documents views-row"'));
    }

    public function test_soe_annual_consolidated_reports_page_lists_live_documents(): void
    {
        $response = $this->get('/resources/reports/soe-annual-consolidated-reports');

        $response->assertOk();
        $response->assertSee('<h1 class="title page-title">SOE Annual Consolidated Reports</h1>', false);
        $response->assertSee('SOE_Credit_Risk_Report_2023-2024-FY', false);
        $response->assertSee('2024-2025 SOE Consolidated Report.pdf', false);
        $response->assertSee('1065 views', false);
        $response->assertSee('id="sidebar-second"', false);
        $response->assertDontSee('class="pager"', false);
        $response->assertDontSee('finance.gov.mw', false);
        $response->assertDontSee('/documents/uploads/', false);
        $this->assertSame(8, substr_count($response->getContent(), 'class="downloadable-documents views-row"'));
    }

    public function test_debt_and_aid_reports_page_lists_live_documents(): void
    {
        $response = $this->get('/resources/reports/debt-and-aid');

        $response->assertOk();
        $response->assertSee('<h1 class="title page-title">Debt and Aid Reports</h1>', false);
        $response->assertSee('GOVERNANCE TO ENABLE SERVICE DELIVERY GESD 2 P508024 Final Draft Stakeholder Engagement Plan', false);
        $response->assertSee('Disaster Risk Financing Strategy And Implementation Plan (Not Signed) 2019 - 2024', false);
        $response->assertSee('2625 views', false);
        $response->assertSee('id="sidebar-second"', false);
        $response->assertDontSee('class="pager"', false);
        $response->assertDontSee('finance.gov.mw', false);
        $response->assertDontSee('/documents/uploads/', false);
        $this->assertSame(10, substr_count($response->getContent(), 'class="downloadable-documents views-row"'));
    }

    public function test_expenditure_reports_page_lists_live_documents(): void
    {
        $response = $this->get('/resources/reports/expenditure-reports');

        $response->assertOk();
        $response->assertSee('<h1 class="title page-title">Expenditure Reports</h1>', false);
        $response->assertSee('Tax Expenditure Report June 2026', false);
        $response->assertSee('2019- 2020 Covid-19 Related Expenditures', false);
        $response->assertSee('1317 views', false);
        $response->assertSee('id="sidebar-second"', false);
        $response->assertDontSee('class="pager"', false);
        $response->assertDontSee('finance.gov.mw', false);
        $response->assertDontSee('/documents/uploads/', false);
        $this->assertSame(8, substr_count($response->getContent(), 'class="downloadable-documents views-row"'));
    }

    public function test_legislation_page_lists_live_documents(): void
    {
        $response = $this->get('/resources/legislation');

        $response->assertOk();
        $response->assertSee('<h1 class="title page-title">Legislation</h1>', false);
        $response->assertSee('Public Finance Management Act 2003', false);
        $response->assertSee('Appropriation Bill 2024', false);
        $response->assertSee('Supplemetary Appropriaton Bill No. 11 (2023-2024)', false);
        $response->assertSee('828 views', false);
        $response->assertSee('id="sidebar-second"', false);
        $response->assertDontSee('class="pager"', false);
        $response->assertDontSee('finance.gov.mw', false);
        $response->assertDontSee('/documents/uploads/', false);
        $this->assertSame(3, substr_count($response->getContent(), 'class="downloadable-documents views-row"'));
    }

    public function test_tenders_page_matches_live_empty_listing(): void
    {
        $response = $this->get('/resources/tenders');

        $response->assertOk();
        $response->assertSee('<h1 class="title page-title">Tenders</h1>', false);
        $response->assertSee('1824 views', false);
        $response->assertSee('id="block-views-block-tenders-block-1"', false);
        $response->assertSee('id="sidebar-second"', false);
        $response->assertDontSee('class="downloadable-documents views-row"', false);
        $response->assertDontSee('finance.gov.mw', false);
    }

    public function test_photo_and_video_gallery_page_lists_live_items_with_local_placeholders(): void
    {
        $response = $this->get('/resources/photo-and-video-gallery');

        $response->assertOk();
        $response->assertSee('<h1 class="title page-title">Photo and Video Gallery</h1>', false);
        $response->assertSee('Senior Management Meeting', false);
        $response->assertSee('Economy Making Headway- Mwanamvekha', false);
        $response->assertSee('MINISTER MWANAMVEKHA COMMENDS MRA STAFF AT DEDZA BORDER FOR DILIGENCE AND MEETING REVENUE TARGETS', false);
        $response->assertSee('673 views', false);
        $response->assertSee('id="sidebar-second"', false);
        $response->assertSee('images/content/large/2024-03/treasury.jpg', false);
        $response->assertDontSee('finance.gov.mw', false);
        $response->assertDontSee('/documents/uploads/', false);
        $this->assertSame(6, substr_count($response->getContent(), 'class="col-md-4 col-sm-6 views-row"'));
    }
}
