<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SiteController extends Controller
{
    public function home()
    {
        return view('pages.home');
    }

    public function homeAr()
    {
        return view('pages.home-ar');
    }

    public function about()
    {
        return view('pages.about');
    }

    public function ourLeadership()
    {
        return view('pages.our-leadership');
    }

    public function howWeWork()
    {
        return view('pages.how-we-work');
    }

    public function companyProfile()
    {
        return view('pages.company-profile');
    }

    public function licenses()
    {
        return view('pages.licenses');
    }

    public function services()
    {
        return view('pages.services');
    }

    public function divisions()
    {
        return view('pages.divisions', ['isAr' => false]);
    }

    public function projects()
    {
        return view('pages.projects');
    }

    public function sustainability()
    {
        return view('pages.sustainability');
    }

    public function news()
    {
        return view('pages.news', ['isAr' => false]);
    }

    public function newsShow($slug)
    {
        $article = \App\Support\EditorialContent::findArticle('news', $slug, false);
        return view('pages.article-detail', ['article' => $article, 'type' => 'news', 'isAr' => false]);
    }

    public function blogs()
    {
        return view('pages.blogs', ['isAr' => false]);
    }

    public function blogShow($slug)
    {
        $article = \App\Support\EditorialContent::findArticle('blog', $slug, false);
        return view('pages.article-detail', ['article' => $article, 'type' => 'blog', 'isAr' => false]);
    }

    public function careers()
    {
        return view('pages.careers');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function subpage(Request $request)
    {
        $path = ltrim($request->path(), '/');
        if ($path === 'service/manpower-solutions') {
            return view('pages.service-manpower', ['isAr' => false]);
        }
        if ($path === 'service/financing-solutions') {
            return redirect('/service/manpower-solutions', 301);
        }
        if ($path === 'division/contracting-solutions' || $path === 'division/contracting') {
            return view('pages.division-contracting', ['isAr' => false]);
        }
        if ($path === 'division/transportation-solutions' || $path === 'division/transportation') {
            return view('pages.division-transportation', ['isAr' => false]);
        }
        if (str_starts_with($path, 'division/')) {
            return redirect('/divisions', 301);
        }
        return $this->renderCachedBecPage($path, false);
    }

    public function projectsSubpage(Request $request, $slug = null)
    {
        $path = $slug && $slug !== 'completed' && $slug !== 'ongoing' ? "projects/{$slug}" : 'projects/all';
        $query = $request->getQueryString();
        if ($query) {
            $path .= '?' . $query;
        }
        return $this->renderCachedBecPage($path, false);
    }

    public function arSubpage(Request $request, $any)
    {
        $sub = ltrim($any, '/');
        if ($sub === 'about' || $sub === 'about-us') {
            return view('pages.about', ['isAr' => true]);
        }
        if ($sub === 'our-leadership' || $sub === 'legacy-and-history') {
            return view('pages.our-leadership', ['isAr' => true]);
        }
        if ($sub === 'how-we-work') {
            return view('pages.how-we-work', ['isAr' => true]);
        }
        if ($sub === 'divisions') {
            return view('pages.divisions', ['isAr' => true]);
        }
        if ($sub === 'division/contracting-solutions' || $sub === 'division/contracting') {
            return view('pages.division-contracting', ['isAr' => true]);
        }
        if ($sub === 'division/transportation-solutions' || $sub === 'division/transportation') {
            return view('pages.division-transportation', ['isAr' => true]);
        }
        if (str_starts_with($sub, 'division/')) {
            return redirect('/ar/divisions', 301);
        }
        if ($sub === 'service/manpower-solutions') {
            return view('pages.service-manpower', ['isAr' => true]);
        }
        if ($sub === 'service/financing-solutions') {
            return redirect('/ar/service/manpower-solutions', 301);
        }
        if ($sub === 'licenses' || $sub === 'licences') {
            return view('pages.licenses');
        }
        if ($sub === 'company-profile') {
            return view('pages.company-profile');
        }
        if ($sub === 'news' || $sub === 'awards') {
            return view('pages.news', ['isAr' => true]);
        }
        if (str_starts_with($sub, 'news/') || str_starts_with($sub, 'award/')) {
            $slug = preg_replace('#^(news|award)/#', '', $sub);
            $article = \App\Support\EditorialContent::findArticle('news', $slug, true);
            return view('pages.article-detail', ['article' => $article, 'type' => 'news', 'isAr' => true]);
        }
        if ($sub === 'blogs') {
            return view('pages.blogs', ['isAr' => true]);
        }
        if (str_starts_with($sub, 'blog/')) {
            $slug = preg_replace('#^blog/#', '', $sub);
            $article = \App\Support\EditorialContent::findArticle('blog', $slug, true);
            return view('pages.article-detail', ['article' => $article, 'type' => 'blog', 'isAr' => true]);
        }
        // Map English-style aliases to BEC's Arabic URLs cleanly
        $aliasMap = [
            'about' => 'about-us',
            'news' => 'awards',
            'projects' => 'projects/all',
            'projects/completed' => 'projects/all',
            'projects/ongoing' => 'projects/all',
            'division/contracting' => 'division/contracting-solutions',
        ];
        if (isset($aliasMap[$sub])) {
            $sub = $aliasMap[$sub];
        }
        $path = 'ar/' . $sub;
        $query = $request->getQueryString();
        if ($query) {
            $path .= '?' . $query;
        }
        return $this->renderCachedBecPage($path, true);
    }

    private function renderCachedBecPage(string $path, bool $isArabic = false)
    {
        $cacheDir = storage_path('app/bec_pages');
        if (!is_dir($cacheDir)) {
            @mkdir($cacheDir, 0755, true);
        }

        $safeKey = ($isArabic ? 'ar_' : 'en_') . md5($path);
        $cacheFile = $cacheDir . DIRECTORY_SEPARATOR . $safeKey . '.json';

        if (file_exists($cacheFile)) {
            $data = json_decode(file_get_contents($cacheFile), true);
            if (is_array($data) && isset($data['content'])) {
                return view('pages.dynamic', [
                    'pageTitle' => $data['title'] ?? 'Partasgen Contracting',
                    'bodyClass' => $data['bodyClass'] ?? 'in-body',
                    'pageContent' => $data['content'],
                    'pageScripts' => $data['scripts'] ?? '',
                ]);
            }
        }

        $targetUrl = 'https://www.becarabia.com/' . ltrim($path, '/');

        try {
            $response = Http::withHeaders([
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
            ])->timeout(15)->get($targetUrl);

            if ($response->failed()) {
                return redirect()->route($isArabic ? 'ar.home' : 'home');
            }

            $rawHtml = $response->body();
        } catch (\Throwable $e) {
            return redirect()->route($isArabic ? 'ar.home' : 'home');
        }

        $parsed = $this->cleanBecHtml($rawHtml, $isArabic);
        @file_put_contents($cacheFile, json_encode($parsed));

        return view('pages.dynamic', [
            'pageTitle' => $parsed['title'],
            'bodyClass' => $parsed['bodyClass'],
            'pageContent' => $parsed['content'],
            'pageScripts' => $parsed['scripts'],
        ]);
    }

    private function cleanBecHtml(string $rawHtml, bool $isArabic = false): array
    {
        $title = $isArabic ? 'شركة بارتاسجن للمقاولات العامة' : 'Partasgen Contracting';
        if (preg_match('/<title>(.*?)<\/title>/is', $rawHtml, $m)) {
            $t = trim(html_entity_decode(strip_tags($m[1])));
            $t = str_replace(
                ['BEC Arabia', 'BEC ARABIA', 'بي إي سي العربية', 'BEC العربية', 'بي إي سي', 'BEC'],
                ['Partasgen Contracting', 'PARTASGEN CONTRACTING', 'شركة بارتاسجن للمقاولات العامة', 'شركة بارتاسجن للمقاولات العامة', 'بارتاسجن', 'Partasgen'],
                $t
            );
            if ($t !== '') {
                $title = $t;
            }
        }

        $bodyClass = 'in-body';
        if (preg_match('/<body\b[^>]*class=["\']([^"\']+)["\']/i', $rawHtml, $bm)) {
            $bodyClass = trim($bm[1]);
        }

        $headerEnd = strpos($rawHtml, '</header>');
        $mainEnd = strrpos($rawHtml, '</main>');
        if ($headerEnd !== false && $mainEnd !== false && $mainEnd > $headerEnd) {
            $body = substr($rawHtml, $headerEnd + 9, $mainEnd - ($headerEnd + 9));
        } else {
            $body = $rawHtml;
        }

        $extraScripts = '';
        $idxImgl = strpos($rawHtml, 'imgLiquid-min.js');
        $idxCookie = strpos($rawHtml, 'cookie-consent-banner');
        if ($idxImgl !== false && $idxCookie !== false && $idxCookie > $idxImgl) {
            $middle = substr($rawHtml, $idxImgl, $idxCookie - $idxImgl);
            if (preg_match_all('/<script\b[^>]*>.*?<\/script>/is', $middle, $matches)) {
                if (count($matches[0]) > 1) {
                    $extraScripts = implode("\n", array_slice($matches[0], 1));
                }
            }
        }

        $body = preg_replace('/<div id="leadModal".*?<\/style>/is', '', $body);
        $body = preg_replace('/<div id="leadModal".*?<\/div>\s*<\/div>\s*<\/div>/is', '', $body);
        $body = preg_replace('/<script>.*?openLeadModal.*?<\/script>/is', '', $body);
        $body = preg_replace('/<style>.*?\.lead-modal-card.*?<\/style>/is', '', $body);
        $body = str_replace('<!-- /header -->', '', $body);

        // Normalize relative assets/videos to BEC CDN
        $body = preg_replace('/\b(src|poster|data-src)=(["\'])\/(source\/uploads\/[^"\']+|assets\/[^"\']+|video\/[^"\']+)\2/i', '$1=$2https://www.becarabia.com/$3$2', $body);

        // Map matching local gold SVG icons
        $body = preg_replace_callback('/https:\/\/www\.becarabia\.com\/[^\s"\'<>]+\.svg/i', function ($m) {
            $fname = preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($m[0]));
            $localFile = public_path('assets/images/icons/gold/' . $fname);
            if (file_exists($localFile)) {
                return asset('assets/images/icons/gold/' . $fname);
            }
            return $m[0];
        }, $body);

        // Rewrite non-asset becarabia.com links in href / action / value to local origin paths
        $body = preg_replace_callback('/\b(href|action|value)=(["\'])https?:\/\/(?:www\.)?becarabia\.com(\/[^"\']*)?\2/i', function ($m) use ($isArabic) {
            $path = $m[3] ?? '/';
            if (preg_match('/^\/(assets|source|video)\//i', $path)) {
                return $m[1] . '=' . $m[2] . 'https://www.becarabia.com' . $path . $m[2];
            }
            if ($path === '' || $path === '/') {
                return $m[1] . '=' . $m[2] . url($isArabic ? '/ar' : '/') . $m[2];
            }
            return $m[1] . '=' . $m[2] . url($path) . $m[2];
        }, $body);

        // Protect attributes before text brand replacement
        $protected = [];
        $body = preg_replace_callback('/\b(?:src|href|data-src|poster|srcset|action|value)\s*=\s*(["\'])(?:\\\\.|(?!\1).)*\1/is', function ($m) use (&$protected) {
            $key = '__ATTR_URL_' . count($protected) . '__';
            $protected[$key] = $m[0];
            return $key;
        }, $body);
        $body = preg_replace_callback('/url\([^)]+\)/i', function ($m) use (&$protected) {
            $key = '__CSS_URL_' . count($protected) . '__';
            $protected[$key] = $m[0];
            return $key;
        }, $body);

        $body = str_replace(
            ['BEC Arabia', 'BEC ARABIA', 'becarabia', 'بي إي سي العربية', 'BEC العربية', 'بي إي سي', '+966 11 216 6633'],
            ['Partasgen Contracting', 'PARTASGEN CONTRACTING', 'partasgen', 'شركة بارتاسجن للمقاولات العامة', 'شركة بارتاسجن للمقاولات العامة', 'بارتاسجن', '+966 53 910 8642'],
            $body
        );
        // Replace old BEC Riyadh address in dynamic Arabic contact page with Partasgen National Address
        $body = str_replace(
            ['مبنى رقم 8608، طريق الملك عبدالعزيز', 'حي الياسمين، الرياض 13325', 'الرقم الإضافي 4184', 'الرقم الاضافي 4184', '8608', 'Building No. 8608, King Abdulaziz Road', 'Al Yasmeen District, Riyadh 13325', 'Additional No. 4184'],
            ['مبنى رقم 3738، شارع سلطانة', 'حي سلطانة، الرياض 12772', 'الرقم الفرعي 7401 | العنوان المختصر: RBSB3738', 'الرقم الفرعي 7401 | العنوان المختصر: RBSB3738', '3738', 'Building No. 3738, Sultana Street', 'Sultanah Dist., Riyadh 12772', 'Secondary No. 7401 | Short Address: RBSB3738'],
            $body
        );
        // Hide Dubai tab/panel/map if present on dynamic pages (e.g., /ar/contact)
        $body = preg_replace('/<li class="nav-item">\s*<a[^>]*data-contact-loc="loc2"[^>]*>.*?<\/li>/is', '', $body);
        $body = preg_replace('/<div[^>]*id="tab3-2"[^>]*>.*?<!--\/\.tab-pane -->/is', '', $body);
        $body = preg_replace('/<(?:figure|iframe)[^>]*id="Loc2(?:Image|Map)"[^>]*>.*?<\/(?:figure|iframe)>/is', '', $body);
        $body = preg_replace('/\bBEC\b/', $isArabic ? 'بارتاسجن' : 'Partasgen', $body);

        if (!empty($protected)) {
            $body = strtr($body, $protected);
        }

        // Replace WhatsApp numbers & map embed URL after attributes are restored
        $body = str_replace(['966501924000', '966543801465'], '966539108642', $body);
        $body = str_replace('https://www.becarabia.com/video/projects-bnr-vd.mp4', asset('assets/video/partasgen-projects-hero.webm'), $body);
        $body = preg_replace('/(<iframe[^>]*id="Loc1Map"[^>]*data-src=")[^"]+(")/i', '$1https://maps.google.com/maps?q=Sultanah%20Riyadh%2012772%20Saudi%20Arabia&t=&z=14&ie=UTF8&iwloc=&output=embed$2', $body);

        // Localized Partasgen images for Services hero, overview, 10 service cards & 10 service detail banners (EN & AR)
        $localImgMap = [
            'https://www.becarabia.com/source/uploads/2024/12/Screenshot_2024-05-26_at_12-04-34_Our_Commitment_to_Sustainability_BEC_Arabia_1_20241202_71134.jpg' => asset('assets/images/home/services-hero.jpg'),
            'https://www.becarabia.com/source/uploads/2024/12/model-building-with-trees-top_1_20241202_538b2.jpg' => asset('assets/images/home/services-overview.jpg'),
            'https://www.becarabia.com/source/uploads/2025/03/turnkey-contracting_20250313_20fe6.jpg' => asset('assets/images/home/service-turnkey.jpg'),
            'https://www.becarabia.com/source/uploads/2025/03/Infrastructure_20250307_c8838.jpg' => asset('assets/images/home/service-infrastructure.jpg'),
            'https://www.becarabia.com/source/uploads/2025/03/Landscaping--Plantation_20250307_161c2.jpg' => asset('assets/images/home/service-landscaping.jpg'),
            'https://www.becarabia.com/source/uploads/2025/03/MEP_20250307_33f1b.jpg' => asset('assets/images/home/service-mep.jpg'),
            'https://www.becarabia.com/source/uploads/2025/03/Facade--Fit-out_20250307_3f08a.jpg' => asset('assets/images/home/service-facade.jpg'),
            'https://www.becarabia.com/source/uploads/2025/03/concreat-sol_20250313_272d3.jpg' => asset('assets/images/home/service-concrete.jpg'),
            'https://www.becarabia.com/source/uploads/2025/03/flooring-solutions_20250313_14c4b.jpg' => asset('assets/images/home/service-flooring.jpg'),
            'https://www.becarabia.com/source/uploads/2025/03/realestate_20250313_2f667.jpg' => asset('assets/images/home/service-realestate.jpg'),
            'https://www.becarabia.com/source/uploads/2025/03/financing_20250313_9f8c5.jpg' => asset('assets/images/home/service-manpower.jpg'),
            'https://www.becarabia.com/source/uploads/2025/03/facility-mngment_20250313_eb80a.jpg' => asset('assets/images/home/service-facility.jpg'),
            'https://www.becarabia.com/source/uploads/2024/11/Pre-Construction_Services_2_20241129_8328a.jpg' => asset('assets/images/services/banner-turnkey.jpg'),
            'https://www.becarabia.com/source/uploads/2024/12/Pre-Construction_Services_2_20241202_deb6e.jpg' => asset('assets/images/services/banner-infrastructure.jpg'),
            'https://www.becarabia.com/source/uploads/2024/11/Pre-Construction_Services_2_(2)_20241129_b422b.jpg' => asset('assets/images/services/banner-landscaping.jpg'),
            'https://www.becarabia.com/source/uploads/2024/12/Pre-Construction_Services_2_(3)_20241202_7b2c3.jpg' => asset('assets/images/services/banner-mep.jpg'),
            'https://www.becarabia.com/source/uploads/2024/12/fitout-bnr_20241202_65fb0.jpg' => asset('assets/images/services/banner-facade.jpg'),
            'https://www.becarabia.com/source/uploads/2024/08/service11-big-66bb5f359a2b9_20240813_89379.webp' => asset('assets/images/services/banner-concrete.jpg'),
            'https://www.becarabia.com/source/uploads/2024/08/service12-big-66bb5f359e898_20240813_3c5d7.webp' => asset('assets/images/services/banner-flooring.jpg'),
            'https://www.becarabia.com/source/uploads/2024/11/Pre-Construction_Services_2_(1)_20241129_bbe52.jpg' => asset('assets/images/services/banner-realestate.jpg'),
            'https://www.becarabia.com/source/uploads/2024/12/Pre-Construction_Services_2_(2)_20241202_54352.jpg' => asset('assets/images/services/banner-manpower.jpg'),
            'https://www.becarabia.com/source/uploads/2024/12/Pre-Construction_Services_2_(1)_20241202_f5978.jpg' => asset('assets/images/services/banner-facility.jpg'),
            'https://www.becarabia.com/assets/img/Saudi_Vision_2030_logo.webp' => asset('assets/images/Saudi_Vision_2030_logo.webp'),
            'https://www.becarabia.com/assets/img/banner/sus-bnr.jpg' => asset('assets/images/sustainability/sustainability-hero.jpg'),
            'https://www.becarabia.com/assets/img/sus1.webp' => asset('assets/images/home/sustainable-tower.jpg'),
            'https://www.becarabia.com/assets/img/LEED-Certification-Logo-2_20230523_dede7.webp' => asset('assets/images/icons/eco-commitment.svg'),
            'https://www.becarabia.com/source/uploads/2024/04/Environmental-Excellence_20230615_c6a15_20240402_0bb72.webp' => asset('assets/images/sustainability/env-excellence.jpg'),
            'https://www.becarabia.com/source/uploads/2024/04/Renewable-energy_20230605_cef78_20240402_eb968.webp' => asset('assets/images/sustainability/renewable-energy.jpg'),
            'https://www.becarabia.com/source/uploads/2024/04/Building-Automation_20230607_428ab_20240402_22ef2.webp' => asset('assets/images/sustainability/energy-efficiency.jpg'),
            'https://www.becarabia.com/source/uploads/2024/04/Sustainable-transportation_20230605_efb63_20240402_71548.webp' => asset('assets/images/sustainability/sustainable-transportation.jpg'),
            'https://www.becarabia.com/source/uploads/2024/04/World-Environment-Day_20230615_95803_20240402_02ccd.webp' => asset('assets/images/sustainability/world-env-day.jpg'),
            'https://www.becarabia.com/source/uploads/2024/04/Waste-reduction_20230607_1046b_20240402_7b2dd.webp' => asset('assets/images/sustainability/waste-reduction.jpg'),
            'https://www.becarabia.com/source/uploads/2024/04/Water-conservation_20230605_c5ca8_20240402_1f32a.webp' => asset('assets/images/sustainability/water-conservation.jpg'),
            'https://www.becarabia.com/source/uploads/2024/04/Employee-engagement_20230605_1882f_20240402_c997c.webp' => asset('assets/images/sustainability/employee-engagement.jpg'),
        ];
        $body = strtr($body, $localImgMap);

        // Replace Financing Solutions card & links across dynamic pages (/ar/services and /service/* Other Services) with Manpower Solutions
        $body = preg_replace_callback(
            '/<div class="(service-card(?=["\s])[^"]*)"[^>]*>(?:(?!<div class="service-card(?=["\s])).)*?financing-solutions(?:(?!<div class="service-card(?=["\s])).)*?<div class="circle-link">.*?<\/div>\s*<\/div>\s*<\/div>/is',
            function ($matches) use ($isArabic) {
                $cls = $matches[1];
                if ($isArabic && strpos($cls, 'service-card-ar') === false) {
                    $cls .= ' service-card-ar';
                }
                return $isArabic
                    ? '<div class="' . $cls . '" style="background-image:url(' . asset('assets/images/home/service-manpower.jpg') . ')"><div class="service-card__header"><h3>حلول القوى العاملة</h3></div><div class="service-card__content"><a href="' . url('/ar/service/manpower-solutions') . '" class="service-link"></a><h3>حلول القوى العاملة</h3><p>نوفّر مهندسين ومشرفي مواقع وفنيين وعمالة مهنية معتمدة لتنفيذ المشاريع الإنشائية والكهروميكانيكية ومشاريع البنية التحتية في المملكة العربية السعودية.</p><div class="circle-link"><a href="' . url('/ar/service/manpower-solutions') . '"><i class="ti ti-arrow-left"></i></a></div></div></div>'
                    : '<div class="' . $cls . '" style="background-image:url(' . asset('assets/images/home/service-manpower.jpg') . ')"><div class="service-card__header"><h3>Manpower Solutions</h3></div><div class="service-card__content"><a href="' . url('/service/manpower-solutions') . '" class="service-link"></a><h3>Manpower Solutions</h3><p>We supply qualified civil engineers, skilled technicians, site supervisors, and certified craftsmen for commercial, industrial, and infrastructure projects across Saudi Arabia.</p><div class="circle-link"><a href="' . url('/service/manpower-solutions') . '"><i class="ti ti-arrow-right"></i></a></div></div></div>';
            },
            $body
        );
        $body = str_replace('service/financing-solutions', 'service/manpower-solutions', $body);

        if ($extraScripts !== '') {
            $extraScripts = str_replace('https://www.becarabia.com/', url('/') . '/', $extraScripts);
        }

        return [
            'title' => $title,
            'bodyClass' => $bodyClass,
            'content' => trim($body),
            'scripts' => $extraScripts,
        ];
    }

    public function submitInquiry(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'company' => 'nullable|string|max:120',
            'phone' => 'required|string|max:30',
            'email' => 'required|email|max:120',
            'service' => 'nullable|string|max:100',
            'service_type' => 'nullable|string|max:100',
            'project_location' => 'nullable|string|max:100',
            'message' => 'nullable|string|max:3000',
            'details' => 'nullable|string|max:3000',
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Thank you. Your contracting requirement has been recorded by Partasgen Contracting. Our project team will connect within 4 business hours.'
        ]);
    }

    public function sitemap()
    {
        $paths = [
            '/',
            '/about',
            '/services',
            '/divisions',
            '/projects-main',
            '/projects/all',
            '/sustainability',
            '/news',
            '/careers',
            '/contact',
            '/ar',
            '/ar/about-us',
            '/ar/services',
            '/ar/divisions',
            '/ar/projects-main',
            '/ar/sustainability',
            '/ar/awards',
            '/ar/careers',
            '/ar/contact',
        ];

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($paths as $p) {
            $loc = htmlspecialchars(url($p), ENT_XML1);
            $prio = ($p === '/' || $p === '/ar') ? '1.0' : '0.8';
            $xml .= "  <url>\n    <loc>{$loc}</loc>\n    <changefreq>weekly</changefreq>\n    <priority>{$prio}</priority>\n  </url>\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200)->header('Content-Type', 'application/xml');
    }
}
