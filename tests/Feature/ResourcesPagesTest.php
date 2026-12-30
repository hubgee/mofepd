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
            'Debt and Aid' => ['resources.reports.debt-and-aid', '/resources/reports/debt-and-aid', 'Debt and Aid'],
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
}
