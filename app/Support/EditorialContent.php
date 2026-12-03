<?php

namespace App\Support;

class EditorialContent
{
    public static function newsItems(bool $isAr = false): array
    {
        if ($isAr) {
            return [
                [
                    'slug' => 'partasgen-expands-civil-contracting-operations-riyadh',
                    'title' => 'بارتاسجن للمقاولات العامة توسع عمليات الإنشاءات المدنية والمشاريع التجارية في الرياض',
                    'date' => '18-11-2026',
                    'category' => 'أخبار الشركة',
                    'image' => '/assets/images/news-1.jpg',
                    'excerpt' => 'عززت شركة بارتاسجن للمقاولات العامة قدراتها التنفيذية في الرياض عبر فرق هندسية متكاملة ومعدات ميدانية حديثة لدعم المشاريع التجارية والسكنية.',
                    'paragraphs' => [
                        'وسعت شركة بارتاسجن للمقاولات العامة نطاق أعمالها الهندسية والميدانية في مدينة الرياض استجابةً للنمو العمراني المتسارع في المملكة العربية السعودية. تشمل المرحلة الجديدة تعزيز كوادر الإشراف المدني وتجهيز فرق متخصصة في الأعمال الإنشائية والتشطيبات.',
                        'منذ تأسيسها في عام 2018، تركز الشركة على تسليم المشاريع بدقة هندسية والتزام واضح بالجداول الزمنية ومعايير السلامة المهنية المعتمدة في المملكة.',
                        'كما تدعم فرق العمل الميدانية منظومة متكاملة من الكوادر الفنية والعمالة المؤهلة وخدمات النقل اللوجستي لضمان استمرارية العمل في جميع المواقع دون تأخير.',
                    ],
                ],
                [
                    'slug' => 'mep-hvac-commissioning-milestone-commercial-facilities',
                    'title' => 'إنجاز أعمال الأنظمة الكهروميكانيكية والتكييف لمجمعات تجارية وإدارية وفق أعلى معايير الجودة',
                    'date' => '24-09-2026',
                    'category' => 'الأنظمة الكهروميكانيكية',
                    'image' => '/assets/images/news-2.jpg',
                    'excerpt' => 'أتمت فرق الهندسة الكهروميكانيكية في بارتاسجن أعمال التوريد والتركيب والاختبار لأنظمة التبريد والكهرباء والسباكة بكفاءة تشغيلية عالية.',
                    'paragraphs' => [
                        'أنهى قسم الأعمال الكهروميكانيكية في شركة بارتاسجن للمقاولات العامة أعمال التركيب والتشغيل التجريبي لمنظومات التكييف المركزي والتمديدات الكهربائية وشبكات المياه في عدد من المرافق التجارية بالرياض.',
                        'تم تنفيذ الاختبارات الفنية ومعايرة الأنظمة تحت إشراف مهندسين مختصين لضمان كفاءة استهلاك الطاقة وموثوقية التشغيل على المدى الطويل.',
                        'ويعمل القسم بتنسيق مستمر مع فرق الإنشاءات المدنية منذ المراحل الأولى للمشروع لتفادي أي تعارضات فنية وتسريع إجراءات التسليم النهائي للعملاء.',
                    ],
                ],
                [
                    'slug' => 'modern-workforce-logistics-fleet-deployment-ksa',
                    'title' => 'تحديث أسطول النقل المؤسسي وحافلات نقل الكوادر لخدمة المشاريع الكبرى في المملكة',
                    'date' => '12-08-2026',
                    'category' => 'قسم النقل والمواصلات',
                    'image' => '/assets/images/divisions/thumb-transportation.jpg',
                    'excerpt' => 'أضاف قسم النقل في بارتاسجن حافلات حديثة ومركبات نقل تنفيذي لدعم حركة الكوادر والمعدات في الرياض ومختلف مناطق المملكة.',
                    'paragraphs' => [
                        'أعلن قسم النقل والمواصلات في شركة بارتاسجن عن تشغيل دفعة جديدة من حافلات نقل الكوادر والمركبات التنفيذية المجهزة بأنظمة التتبع والصيانة الوقائية المستمرة.',
                        'تسهم هذه الخطوة في تأمين تنقل المهندسين والفنيين والعمالة بين مقار السكن ومواقع المشاريع في الرياض والمنطقة الشرقية والغربية بانتظام وموثوقية تامة.',
                        'وتخضع جميع مركبات الأسطول لفحوصات سلامة دورية وإدارة تشغيلية على مدار الساعة لضمان أعلى مستويات الانضباط والراحة.',
                    ],
                ],
                [
                    'slug' => 'zero-lti-workplace-safety-recognition-riyadh-sites',
                    'title' => 'تكريم فرق السلامة والجودة لتحقيق سجل خالٍ من إصابات العمل في مواقع الرياض',
                    'date' => '05-06-2026',
                    'category' => 'الجودة والسلامة',
                    'image' => '/assets/images/about-overview.jpg',
                    'excerpt' => 'حققت مواقع العمل التابعة لبارتاسجن للمقاولات العامة سجلاً متميزاً في تطبيق إجراءات السلامة المهنية والوقاية الميدانية دون حوادث.',
                    'paragraphs' => [
                        'احتفت إدارة شركة بارتاسجن للمقاولات العامة بفرق السلامة والصحة المهنية والمشرفين الميدانيين تقديراً لالتزامهم الصارم بتطبيق إجراءات الحماية في جميع مواقع البناء والبنية التحتية.',
                        'شملت المعايير المطبقة تدريبات أسبوعية للعمال، وفحصاً يومياً للمعدات والرافعات، وتوفير كافة مستلزمات الوقاية الشخصية قبل بدء أي نشاط ميداني.',
                        'وتؤكد الإدارة أن سلامة الإنسان في موقع العمل تسبق كل اعتبار، وهي الركيزة الأساسية لاستدامة جودة الإنجاز في كافة المشاريع.',
                    ],
                ],
            ];
        }

        return [
            [
                'slug' => 'partasgen-expands-civil-contracting-operations-riyadh',
                'title' => 'Partasgen Contracting Expands Civil and Commercial Construction Operations in Riyadh',
                'date' => '18-11-2026',
                'category' => 'Company News',
                'image' => '/assets/images/news-1.jpg',
                'excerpt' => 'Partasgen General Contracting Co. strengthens its Riyadh field engineering capacity and site equipment fleet to support growing commercial and residential developments.',
                'paragraphs' => [
                    'Partasgen General Contracting Co. has expanded its civil engineering and structural construction teams in Riyadh in response to steady urban development across Saudi Arabia. The expansion adds dedicated site supervision units and additional technical resources for commercial buildings and residential complexes.',
                    'Established in Riyadh in 2018, Partasgen focuses on delivering turnkey construction packages built around clear project scheduling, practical engineering, and strict compliance with Saudi building codes.',
                    'By coordinating civil works alongside our in house manpower deployment and transportation divisions, clients benefit from single point accountability from initial groundworks through final handover.',
                ],
            ],
            [
                'slug' => 'mep-hvac-commissioning-milestone-commercial-facilities',
                'title' => 'Partasgen Completes Major MEP and HVAC Commissioning Milestone for Riyadh Commercial Facilities',
                'date' => '24-09-2026',
                'category' => 'MEP Engineering',
                'image' => '/assets/images/news-2.jpg',
                'excerpt' => 'Our mechanical, electrical, and plumbing teams successfully tested and handed over integrated chiller, power distribution, and HVAC systems ahead of schedule.',
                'paragraphs' => [
                    'The electromechanical division at Partasgen General Contracting Co. has completed installation, balancing, and final commissioning of central HVAC, electrical distribution, plumbing, and fire safety systems across multiple commercial properties in Riyadh.',
                    'Throughout the project lifecycle, our mechanical and electrical engineers coordinated directly with structural teams to keep ceiling voids, riser shafts, and plant rooms clean, accessible, and easy to maintain.',
                    'Every installation underwent rigorous pressure, load, and thermal efficiency testing prior to handover, ensuring dependable operation under peak Saudi summer temperatures.',
                ],
            ],
            [
                'slug' => 'modern-workforce-logistics-fleet-deployment-ksa',
                'title' => 'Partasgen Transportation Adds New Corporate Shuttle and Site Logistics Fleet Across KSA',
                'date' => '12-08-2026',
                'category' => 'Transportation Fleet',
                'image' => '/assets/images/divisions/thumb-transportation.jpg',
                'excerpt' => 'Our dedicated transport division introduces modern corporate coaches and heavy support vehicles to serve active construction and industrial sites nationwide.',
                'paragraphs' => [
                    'Partasgen General Transportation has expanded its operational fleet with new passenger shuttle coaches, executive transport vehicles, and site logistics units stationed at our Riyadh operations depot.',
                    'Reliable workforce mobility is essential on large Saudi project sites. Our scheduled shuttle operations move engineers, technicians, and site crews safely between accommodation camps and active zones across Riyadh, Jeddah, and the Eastern Province.',
                    'Supported by round the clock dispatch coordination and preventive maintenance checks, the updated fleet keeps client operations punctual every day of the week.',
                ],
            ],
            [
                'slug' => 'zero-lti-workplace-safety-recognition-riyadh-sites',
                'title' => 'Partasgen Site Teams Recognized for Maintaining Zero Lost Time Injury Record in Riyadh',
                'date' => '05-06-2026',
                'category' => 'QHSE Recognition',
                'image' => '/assets/images/about-overview.jpg',
                'excerpt' => 'Strict daily toolbox talks, equipment inspections, and certified safety officers helped Partasgen maintain an accident free execution record across active contracts.',
                'paragraphs' => [
                    'Partasgen leadership formally recognized site engineers, HSE officers, and crew supervisors across Riyadh for maintaining a clean workplace safety record without lost time injuries.',
                    'Daily pre shift inspections, mandatory personal protective equipment checks, and clear scaffolding and lifting permits remain standard procedure on every active Partasgen site.',
                    'By treating safety training as a continuous daily habit rather than a one time briefing, our teams protect workers while keeping construction productivity steady.',
                ],
            ],
        ];
    }

    public static function blogItems(bool $isAr = false): array
    {
        if ($isAr) {
            return [
                [
                    'slug' => 'planning-turnkey-civil-and-mep-projects-in-saudi-climate',
                    'title' => 'تخطيط مشاريع المقاولات والأنظمة الكهروميكانيكية بما يتناسب مع مناخ المملكة العربية السعودية',
                    'date' => '10-11-2026',
                    'category' => 'الهندسة والتنفيذ',
                    'image' => '/assets/images/blog-1.jpg',
                    'excerpt' => 'كيف يضمن التنسيق المبكر بين الأعمال الإنشائية وأنظمة التكييف والعزل الحراري استدامة المباني وتقليل تكاليف التشغيل في الرياض.',
                    'paragraphs' => [
                        'يتطلب تنفيذ المباني التجارية والبنية التحتية في المملكة العربية السعودية فهماً دقيقاً للظروف المناخية وارتفاع درجات الحرارة خلال أشهر الصيف.',
                        'عند تنسيق مخططات الأعمال المدنية مع تمديدات التكييف والكهرباء منذ مرحلة التصميم الأولية، تتمكن فرق التنفيذ من اختيار مواد عزل مناسبة وتحديد قدرات التبريد بدقة تقلل من الفاقد الحراري.',
                        'كما يعتمد نجاح المشروع على جدولة صب الخرسانة في الأوقات المناسبة، وتوفير العمالة الفنية المدربة في الوقت المحدد لكل مرحلة.',
                    ],
                ],
                [
                    'slug' => 'why-integrated-manpower-and-fleet-logistics-matter',
                    'title' => 'أهمية تكامل القوى العاملة المؤهلة وخدمات النقل في تسريع تسليم المشاريع',
                    'date' => '28-10-2026',
                    'category' => 'إدارة المشاريع',
                    'image' => '/assets/images/sustainability/employee-engagement.jpg',
                    'excerpt' => 'دور التخطيط المشترك لتوفير الكوادر الفنية وحركة الحافلات والمعدات في الحفاظ على انضباط الجدول الزمني لمواقع البناء.',
                    'paragraphs' => [
                        'تتعثر العديد من المشاريع الإنشائية ليس بسبب نقص التصميم، بل نتيجة تأخر تعبئة العمالة المؤهلة أو عدم انتظام نقل الفرق الفنية إلى المواقع.',
                        'في شركة بارتاسجن، يتيح التكامل بين قسم المقاولات وتوفير القوى العاملة وقسم النقل إدارة سلسلة الإمداد البشري واللوجستي تحت سقف واحد.',
                        'يضمن هذا النهج وصول الفنيين والمعدات وفق خطة العمل اليومية، مما يقلل فترات التوقف ويرفع إنتاجية الموقع.',
                    ],
                ],
                [
                    'slug' => 'water-conscious-landscaping-and-outdoor-spaces-riyadh',
                    'title' => 'تصميم وتنفيذ المساحات الخارجية والتشجير الموفر للمياه في المشاريع الحديثة',
                    'date' => '14-09-2026',
                    'category' => 'الاستدامة والتشجير',
                    'image' => '/assets/images/services/banner-landscaping.jpg',
                    'excerpt' => 'أفضل الممارسات لاختيار النباتات المحلية وشبكات الري الذكية لإنشاء ساحات عمرانية مستدامة في الرياض.',
                    'paragraphs' => [
                        'أصبحت الساحات الخضراء والمناطق المفتوحة عنصراً أساسياً في المشاريع العقارية والمجمعات الإدارية الحديثة في المملكة، بما يتماشى مع مبادرات التشجير وتحسين جودة الحياة.',
                        'نحرص في مشاريع تنسيق المواقع على استخدام شبكات الري بالتنقيط المبرمجة واختيار الأشجار والنباتات المتحملة للحرارة والجفاف لتقليل استهلاك المياه.',
                        'ومع الصيانة الدورية للأعمال الصلبة والزراعية، تظل المساحات الخارجية جذابة وعملية على مدار العام.',
                    ],
                ],
                [
                    'slug' => 'essential-qhse-standards-on-active-ksa-construction-sites',
                    'title' => 'معايير الجودة والسلامة والصحة المهنية الأساسية في مواقع الإنشاءات بالمملكة',
                    'date' => '02-08-2026',
                    'category' => 'السلامة المهنية',
                    'image' => '/assets/images/how-we-work-hero.jpg',
                    'excerpt' => 'نظرة عملية على الفحوصات اليومية وتقييم المخاطر ودور الإشراف الميداني في بناء بيئة عمل آمنة للجميع.',
                    'paragraphs' => [
                        'تبدأ السلامة في مواقع البناء قبل وصول أول معدة إلى المشروع من خلال تقييم المخاطر وتحديد مسارات الحركة الآمنة للأفراد والمركبات.',
                        'تشمل الإجراءات الميدانية اليومية التحقق من جاهزية السقالات، وفحص التمديدات الكهربائية المؤقتة، وعقد لقاءات التوعية الصباحية لجميع العمال قبل بدء العمل.',
                        'إن الالتزام بهذه المعايير يحمي الأرواح ويضمن استمرار العمل بسلاسة وفق المتطلبات التنظيمية في المملكة العربية السعودية.',
                    ],
                ],
            ];
        }

        return [
            [
                'slug' => 'planning-turnkey-civil-and-mep-projects-in-saudi-climate',
                'title' => 'Planning Turnkey Civil and MEP Projects for the Saudi Climate',
                'date' => '10-11-2026',
                'category' => 'Engineering Insights',
                'image' => '/assets/images/blog-1.jpg',
                'excerpt' => 'How early coordination between structural concrete works, thermal insulation, and HVAC sizing improves long term building performance in Riyadh.',
                'paragraphs' => [
                    'Constructing commercial buildings and urban infrastructure in Saudi Arabia demands careful planning around extreme summer temperatures, solar heat load, and local soil conditions.',
                    'When civil engineers and MEP specialists coordinate during early preconstruction stages, insulation layers, glazing specifications, and chilled water plant capacities work together to lower operational energy consumption.',
                    'On site, timing concrete pours during cooler hours and enforcing proper curing procedures protect structural durability for decades.',
                ],
            ],
            [
                'slug' => 'why-integrated-manpower-and-fleet-logistics-matter',
                'title' => 'Why Integrated Manpower and Fleet Logistics Keep Projects on Schedule',
                'date' => '28-10-2026',
                'category' => 'Project Delivery',
                'image' => '/assets/images/sustainability/employee-engagement.jpg',
                'excerpt' => 'Coordinating skilled trades deployment with reliable daily bus shuttles and site transport prevents bottlenecks across active KSA contracts.',
                'paragraphs' => [
                    'Many construction delays happen not from design changes, but from gaps between workforce mobilization and site transport schedules.',
                    'When technical manpower supply and passenger shuttle logistics are managed under one roof, project managers can scale certified crews up or down cleanly as trades move from structural framing to MEP and interior fit out.',
                    'Predictable daily arrival times, proper safety gear compliance, and organized shift handovers directly protect client completion dates.',
                ],
            ],
            [
                'slug' => 'water-conscious-landscaping-and-outdoor-spaces-riyadh',
                'title' => 'Designing Water Conscious Landscaping for Modern Developments in Riyadh',
                'date' => '14-09-2026',
                'category' => 'Sustainability',
                'image' => '/assets/images/services/banner-landscaping.jpg',
                'excerpt' => 'Practical approaches to native plant selection, shaded stone walkways, and automated drip irrigation across Saudi commercial plazas.',
                'paragraphs' => [
                    'Outdoor plazas and landscaped courtyards play an important role in modern Saudi commercial and residential developments, supporting cleaner air and cooler microclimates.',
                    'Effective landscaping in Riyadh relies on drought tolerant palms and native shrubs paired with zoned drip irrigation controllers that minimize evaporation.',
                    'Combining durable stone hardscaping with shaded seating areas creates welcoming outdoor spaces that remain practical to maintain year round.',
                ],
            ],
            [
                'slug' => 'essential-qhse-standards-on-active-ksa-construction-sites',
                'title' => 'Essential Quality and Safety Standards on Active KSA Construction Sites',
                'date' => '02-08-2026',
                'category' => 'Safety & Quality',
                'image' => '/assets/images/how-we-work-hero.jpg',
                'excerpt' => 'A practical overview of daily toolbox briefings, lifting permits, and material quality checks that keep Saudi job sites safe and compliant.',
                'paragraphs' => [
                    'Strong site safety begins well before heavy machinery arrives, through clear site traffic separation, hazard assessments, and verified worker certifications.',
                    'On active projects, daily morning safety briefings, scaffold tagging, electrical lock out checks, and third party material testing ensure consistent workmanship at every stage.',
                    'Maintaining disciplined QHSE habits protects every worker on site and gives project owners confidence from excavation through handover.',
                ],
            ],
        ];
    }

    public static function findArticle(string $type, string $slug, bool $isAr = false): ?array
    {
        $items = $type === 'blog' ? self::blogItems($isAr) : self::newsItems($isAr);
        foreach ($items as $item) {
            if ($item['slug'] === $slug) {
                return $item;
            }
        }
        return $items[0] ?? null;
    }
}
