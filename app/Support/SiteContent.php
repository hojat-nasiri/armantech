<?php

namespace App\Support;

/**
 * Static content for the Arman Tech website (taken from the Figma design).
 *
 * Everything that is rendered on the home page and in the shared layout
 * (header, mega menus, mobile drawer and footer) lives here, so the Blade
 * views stay purely presentational. Replace these arrays with database
 * queries / CMS data when the back-end is ready.
 */
class SiteContent
{
    public const PHONE = '(۰۲۱)۸۸۲۲۵۵۰۳';

    public const PHONE_HREF = 'tel:+982188225503';

    public static function layout(): array
    {
        return [
            'phone' => self::PHONE,
            'phoneHref' => self::PHONE_HREF,
            'navigation' => self::navigation(),
            'mega' => self::megaMenus(),
            'footer' => self::footer(),
        ];
    }

    public static function home(): array
    {
        return [
            'hero' => [
                'title' => 'امنیت شبکه و زیرساخت سازمانی',
                'subtitle' => 'ارائه راهکارهای پیشرفته امنیتی و زیرساخت شبکه در برابر تهدیدات سایبری',
                // Order follows the design: on desktop the row is laid out left-to-right.
                'features' => [
                    ['label' => 'راهکارهای سفارشی', 'icon' => 'magic-wand'],
                    ['label' => 'پشتیبانی ۲۴ ساعته', 'icon' => '24-hour'],
                    ['label' => 'تیم متخصص و مجرب', 'icon' => 'goal'],
                ],
                'cta' => ['label' => 'دریافت مشاوره رایگان', 'href' => route('consultation.create')],
                // Blinking "off" dots on the rings: [left %, top %, timing variant] relative to the rings artwork.
                // Variant "a" = Figma Component 3 (bouncy on), "b" = Component 4 (ease-in on/off).
                'dots' => [
                    [75.92, 24.15, 'a'],
                    [34.65, 80.46, 'b'],
                    [36.13, 64.60, 'b'],
                    [22.25, 52.73, 'a'],
                    [30.26, 38.37, 'a'],
                    [78.92, 67.17, 'a'],
                    [63.38, 72.66, 'a'],
                    [19.67, 67.17, 'b'],
                    [76.48, 37.89, 'b'],
                    [69.91, 52.52, 'b'],
                    [22.68, 24.17, 'b'],
                ],
            ],
            'about' => [
                'kicker' => 'کوتــــاه دربــاره',
                'title' => 'آرمــــان تـــــک',
                'paragraphs' => [
                    'آرمان تک با تمرکز بر ارائه راهکارهای نوین در حوزه فناوری اطلاعات، بستری مطمئن برای توسعه، پایداری و امنیت زیرساخت‌های سازمانی فراهم می‌کند. رویکرد این مجموعه بر پایه درک دقیق نیازهای کسب‌وکارها و ارائه راهکارهایی است که عملکرد، قابلیت اطمینان و آمادگی سازمان‌ها را برای مواجهه با چالش‌های آینده ارتقا دهد.',
                    'با بهره‌گیری از دانش تخصصی، تجربه اجرایی و استانداردهای روز صنعت، آرمان تک در مسیر طراحی، توسعه و بهینه‌سازی زیرساخت‌های فناوری همراه سازمان‌ها است. ارائه راهکارهای پایدار، حفاظت از دارایی‌های اطلاعاتی و افزایش بهره‌وری عملیاتی، از مهم‌ترین اهداف این مجموعه به شمار می‌رود.',
                    'اعتماد، کیفیت و تعهد به ارائه خدمات حرفه‌ای، ارزش‌هایی هستند که آرمان تک بر پایه آن‌ها شکل گرفته است؛ ارزش‌هایی که امکان ایجاد محیطی امن، پایدار و قابل توسعه را برای کسب‌وکارها فراهم می‌کنند تا با اطمینان بیشتری بر اهداف اصلی خود متمرکز شوند.',
                ],
                'cta' => ['label' => 'درباره آرمان تک بیشتر بدانید', 'href' => route('about')],
            ],
            'solutions' => [
                'title' => 'راهکارهای سازمانی',
                'subtitle' => 'راهکارهای جامع امنیتی و شبکه برای کسب و کار شما',
                'items' => self::industries(),
            ],
            'banner' => [
                'title' => 'در آرمان تک، امنیت همیشه یک قدم جلوتر است.',
                'text' => 'با راهکارهای هوشمند امنیت شبکه، از اطلاعات، ارتباطات و زیرساخت‌های سازمان خود در برابر تهدیدات سایبری محافظت کنید و با اطمینان بر رشد کسب‌وکار تمرکز داشته باشید.',
                'cta' => ['label' => 'دریافت مشاوره رایگان', 'href' => route('consultation.create')],
            ],
            'why' => [
                'title' => 'چرا آرمان تک؟',
                'subtitle' => 'هیچ اعتمادی آسان به دست نمی‌آید!',
                'items' => [
                    [
                        'title' => 'نظرات مشتریان',
                        'text' => 'مشتریان ما از تجربه‌های استفاده از خدمات و پشتیبانی آرمان تک می‌گویند.',
                        'link' => 'مشاهده مشتریان',
                        'href' => route('customers'),
                        'icon' => 'message',
                        'glow' => '#1586a3',
                    ],
                    [
                        'title' => 'مجوزها',
                        'text' => 'آرمان تک دارنده تمامی مجوزهای رسمی از شورای عالی انفورماتیک، نظام صنفی رایانه‌ای، ایزو، افتا و ... می‌باشد.',
                        'link' => 'مشاهده مجوز‌ها',
                        'href' => '#',
                        'icon' => 'paper-bookmark',
                        'glow' => '#2bb868',
                    ],
                    [
                        'title' => 'گواهینامه‌ها',
                        'text' => 'متخصصان آرمان تک دارای گواهینامه‌های بین‌المللی در زمینه‌های مختلف می‌باشند.',
                        'link' => 'مشاهده گواهینامه‌ها',
                        'href' => '#',
                        'icon' => 'certificate',
                        'glow' => '#5fc2db',
                    ],
                ],
            ],
            'customers' => [
                'title' => 'مشتریان ما',
                'subtitle' => 'شرکت‌ها و سازمان‌هایی که از خدمات آرمان تک استفاده می‌کنند.',
                'logos' => [
                    ['name' => 'تپسی', 'file' => 'tapsi.png', 'w' => 138, 'h' => 32],
                    ['name' => 'هیروباکس', 'file' => 'herobox.png', 'w' => 146, 'h' => 40],
                    ['name' => 'پیندو', 'file' => 'pindo.png', 'w' => 103, 'h' => 44],
                    ['name' => 'اسنپ', 'file' => 'snapp.png', 'w' => 98, 'h' => 36],
                    ['name' => 'فیلیمو', 'file' => 'filimo.png', 'w' => 103, 'h' => 46],
                    ['name' => 'دیجی‌کالا', 'file' => 'digikala.png', 'w' => 206, 'h' => 36],
                    ['name' => 'نوبیتکس', 'file' => 'nobitex.png', 'w' => 168, 'h' => 40],
                    ['name' => 'والکس', 'file' => 'wallex.png', 'w' => 171, 'h' => 32],
                    ['name' => 'طاقچه', 'file' => 'taghche.png', 'w' => 131, 'h' => 39],
                    ['name' => 'ایرانسل', 'file' => 'irancell.png', 'w' => 80, 'h' => 44],
                    ['name' => 'کیف پول من', 'file' => 'kifpool.png', 'w' => 148, 'h' => 36],
                ],
            ],
            'posts' => [
                ['title' => 'چرا نظارت لحظه‌ای بر شبکه اهمیت دارد؟', 'image' => 'images/blog/post-1.jpg', 'href' => '#'],
                ['title' => 'اصول ایجاد یک شبکه پایدار و قابل توسعه', 'image' => 'images/blog/post-2.jpg', 'href' => '#'],
                ['title' => 'نقش دیتاسنترهای نسل جدید در پایداری کسب‌وکارها', 'image' => 'images/blog/post-3.jpg', 'href' => '#'],
                ['title' => 'چگونه از زیرساخت خود در برابر تهدیدات سایبری محافظت کنیم؟', 'image' => 'images/blog/post-4.jpg', 'href' => '#'],
            ],
            'postsCta' => ['label' => 'مشاهده همه مقاله‌ها', 'href' => route('blog.index')],
        ];
    }

    /**
     * Primary navigation (desktop header + mobile drawer), right-to-left order.
     */
    /**
     * "Customers" page: heading, logo wall (in reading order, right-to-left) and the CTA banner.
     * w/h are the logo display sizes from the design; files are 2× exports in images/customers.
     */
    public static function customersPage(): array
    {
        return [
            'title' => 'اعتماد شما سرمایه ماست!',
            'subtitle' => 'شرکت‌ها و سازمان‌هایی که امنیت و شبکه خود را به آرمان تک سپرده‌اند',
            'logos' => [
                ['name' => 'دیجی‌کالا', 'file' => 'digikala.png', 'w' => 206, 'h' => 36, 'tw' => 148],
                ['name' => 'فیلیمو', 'file' => 'filimo.png', 'w' => 103, 'h' => 46, 'tw' => 103],
                ['name' => 'اسنپ', 'file' => 'snapp.png', 'w' => 98, 'h' => 36, 'tw' => 98],
                ['name' => 'پیندو', 'file' => 'pindo.png', 'w' => 103, 'h' => 44, 'tw' => 103],
                ['name' => 'هیروباکس', 'file' => 'herobox.png', 'w' => 146, 'h' => 40, 'tw' => 131],
                ['name' => 'تپسی', 'file' => 'tapsi.png', 'w' => 138, 'h' => 32, 'tw' => 129],
                ['name' => 'نوبیتکس', 'file' => 'nobitex.png', 'w' => 168, 'h' => 40, 'tw' => 134],
                ['name' => 'دیجیاتو', 'file' => 'digiato.png', 'w' => 132, 'h' => 56, 'tw' => 113],
                ['name' => 'طاقچه', 'file' => 'taghche.png', 'w' => 131, 'h' => 39, 'tw' => 119],
                ['name' => 'والکس', 'file' => 'wallex.png', 'w' => 171, 'h' => 32, 'tw' => 149],
                ['name' => 'کیف پول من', 'file' => 'kifpool.png', 'w' => 148, 'h' => 36, 'tw' => 132],
                ['name' => 'ایرانسل', 'file' => 'irancell.png', 'w' => 109, 'h' => 60, 'tw' => 109],
            ],
            'banner' => [
                'title' => 'آرمان تک، ارائه‌دهنده خدمات و محصولات شبکه',
                'text' => 'جهت دریافت مشاوره خرید محصولات مرتبط با امنیت و شبکه و یا دریافت انواع خدمات، با مرکز مشاوره آرمان تک در ارتباط باشید. در اسرع وقت پاسخگوی شما خواهیم بود.',
                'cta' => ['label' => 'مرکز مشاوره رایگان آرمان تک', 'href' => route('consultation.create')],
            ],
        ];
    }

    /**
     * "Submit request" (product purchase consultation) page.
     */
    public static function consultationPage(): array
    {
        return [
            'title' => 'ثبت درخواست مشاوره خرید محصول',
            'breadcrumb' => [
                ['label' => 'راهکارها', 'href' => '#'],
                ['label' => 'امنیت داده‌ها', 'href' => '#', 'accent' => true],
                ['label' => 'ثبت درخواست مشاوره خرید محصول'],
            ],
            'text' => 'آرمان تک به شکل ۲۴ ساعته در ۷ روز هفته، پاسخ‌گوی نیازها و پرسش‌های مشتریان خود است. شما می‌توانید درخواست‌ها، گزارش‌ها و پیام‌هایتان را از طریق فرم روبرو و یا اطلاعات پایین این متن ثبت کنید.',
            'contacts' => [
                ['icon' => 'email', 'label' => 'دریافت پیام‌های مکتوب شما از طریق ایمیل:', 'value' => 'support@armantech.ir', 'href' => 'mailto:support@armantech.ir', 'dir' => 'ltr'],
                ['icon' => 'phone', 'label' => 'پاسخ‌گویی ۲۴ ساعته در ۷ روز هفته با مرکز تماس', 'value' => '۰۲۱-۲۲۴۵۳۰۰۰', 'href' => 'tel:+982122453000', 'dir' => 'ltr'],
            ],
            'productTypes' => [
                'hardware' => 'سخت‌افزار',
                'software' => 'نرم‌افزار',
            ],
            // Product picker groups (value => label), as listed in the design's open dropdown.
            'products' => [
                'سوییچ' => [
                    'dlink-des-1008' => 'سوییچ 8 پورت دی-لینک مدل DES-1008',
                    'tplink-ls-1005' => 'سوییچ 5 پورت تی پی-لینک مدل LS-1005',
                    'wintek-wi-ps210' => 'سوئیچ POE ده پورت وایتک مدل WI-PS210(V4)',
                ],
                'فایروال' => [
                    'fortigate-60f' => 'فایروال فورتی‌نت مدل FG-60F',
                    'checkpoint-3200' => 'فایروال چک‌پوینت مدل 3200',
                    'fortigate-40f' => 'فایروال فورتی‌نت مدل Fortigate FG-40F',
                    'quick-heal-t15' => 'یو تی ام کوییک هیل مدل سکورایت ترمیناتور T15',
                    'sairan-m14552' => 'کارت امنیت شبکه صاایران مدل M14552',
                ],
            ],
        ];
    }

    /**
     * "About us" page. Lists are in reading order (right-to-left on wide screens).
     */
    public static function aboutPage(): array
    {
        return [
            'intro' => [
                'kicker' => 'معرفی آرمان تک',
                'title' => 'توانمندسازی سازمان‌ها با زیرساخت‌های هوشمند، امن و پایدار',
                'paragraphs' => [
                    'در دنیای امروز، فناوری اطلاعات تنها یک ابزار پشتیبان نیست؛ بلکه ستون اصلی تداوم کسب‌وکار، امنیت اطلاعات و تحول دیجیتال سازمان‌ها به شمار می‌آید.',
                    'آرمان تک با درک این واقعیت، به عنوان یک شرکت تخصصی در حوزه زیرساخت‌های سازمانی و فناوری اطلاعات، راهکارهایی جامع، مقیاس‌پذیر و مبتنی بر استانداردهای بین‌المللی ارائه می‌دهد تا سازمان‌ها بتوانند با اطمینان، چابکی و امنیت بیشتری به اهداف راهبردی خود دست یابند.',
                    'آرمان تک با اتکا به سرمایه انسانی متخصص، دانش فنی روز و تجربه اجرای پروژه‌های Enterprise، خدمات خود را در تمامی مراحل چرخه عمر زیرساخت فناوری اطلاعات، از مشاوره و طراحی تا پیاده‌سازی، بهینه‌سازی و پشتیبانی، ارائه می‌کند. رویکرد ما فراتر از تأمین تجهیزات یا اجرای پروژه است؛ ما شریک فناوری سازمان‌ها در مسیر توسعه پایدار و تحول دیجیتال هستیم.',
                ],
            ],
            // Vision first: it sits on the right (start) in the design; on mobile mission comes first.
            'pillars' => [
                ['key' => 'vision', 'title' => 'چشم‌انداز', 'icon' => 'lamp', 'glow' => '#5fc2db', 'text' => 'تبدیل شدن به یکی از معتبرترین ارائه‌دهندگان راهکارهای Enterprise در حوزه فناوری اطلاعات و امنیت سایبری، با تکیه بر نوآوری، تخصص و ارائه خدماتی هم‌تراز با استانداردهای جهانی.'],
                ['key' => 'mission', 'title' => 'مأموریت', 'icon' => 'goal', 'glow' => '#2bb868', 'text' => 'خلق ارزش برای سازمان‌ها از طریق طراحی، پیاده‌سازی و پشتیبانی زیرساخت‌های امن، پایدار و هوشمند که موجب افزایش بهره‌وری، کاهش ریسک، ارتقای امنیت و تضمین تداوم کسب‌وکار شود.'],
            ],
            'expertise' => [
                'title' => 'حوزه‌های تخصصی',
                'items' => [
                    [
                        'title' => 'Enterprise Infrastructure', 'icon' => 'building',
                        'text' => 'طراحی، توسعه و پیاده‌سازی زیرساخت‌های سازمانی با معماری استاندارد، مقیاس‌پذیر و High Availability، متناسب با نیازهای سازمان‌های متوسط و بزرگ.',
                        'groups' => [
                            ['title' => 'خدمات این حوزه شامل:', 'items' => ['طراحی معماری زیرساخت', 'پیاده‌سازی شبکه‌های Enterprise', 'بهینه‌سازی عملکرد', 'افزایش قابلیت اطمینان و Availability', 'طراحی زیرساخت‌های مبتنی بر Best Practice']],
                        ],
                    ],
                    [
                        'title' => 'Cyber Security', 'icon' => 'shield',
                        'text' => 'امنیت اطلاعات یکی از مهم‌ترین ارکان زیرساخت‌های سازمانی است. آرمان تک با ارائه راهکارهای جامع امنیت شبکه، از دارایی‌های دیجیتال سازمان‌ها در برابر تهدیدات پیچیده محافظت می‌کند.',
                        'groups' => [
                            ['title' => 'توانمندی‌ها:', 'items' => ['Next Generation Firewall', 'Network Security', 'Application Delivery & Security', 'Threat Prevention', 'Secure Remote Access', 'Security Hardening']],
                            ['title' => 'تخصص در فناوری‌های:', 'items' => ['Palo Alto Networks', 'Fortinet', 'Cisco', 'Juniper Networks', 'F5 Networks', 'Algo SEC']],
                        ],
                    ],
                    [
                        'title' => 'Data Center & Storage', 'icon' => 'data-center',
                        'text' => 'طراحی و پیاده‌سازی مراکز داده مدرن با هدف دستیابی به حداکثر دسترس‌پذیری، امنیت و کارایی.',
                        'groups' => [
                            ['title' => 'خدمات شامل:', 'items' => ['طراحی Data Center', 'Storage Solutions', 'SAN Infrastructure', 'Backup & Disaster Recovery', 'High Availability Architecture']],
                            ['title' => 'تخصص در محصولات:', 'items' => ['Dell EMC', 'HPE', 'Hitachi Vantara']],
                        ],
                    ],
                    [
                        'title' => 'Virtualization & Private Cloud', 'icon' => 'cloud',
                        'text' => 'پیاده‌سازی زیرساخت‌های مجازی و رایانش خصوصی با هدف افزایش بهره‌وری منابع، کاهش هزینه‌های عملیاتی و ایجاد بستری منعطف برای توسعه خدمات فناوری اطلاعات.',
                        'groups' => [],
                    ],
                    [
                        'title' => 'Artificial Intelligence Solutions', 'icon' => 'ai',
                        'text' => 'کمک به سازمان‌ها برای بهره‌گیری از ظرفیت‌های هوش مصنوعی در تحلیل داده، تصمیم‌سازی هوشمند و اتوماسیون فرآیندهای کسب‌وکار.',
                        'groups' => [
                            ['title' => 'خدمات این حوزه شامل:', 'items' => ['AI Integration', 'Intelligent Automation', 'Data Analytics', 'Machine Learning Solutions']],
                        ],
                    ],
                    [
                        'title' => 'Monitoring & IT Operations', 'icon' => 'monitoring',
                        'text' => 'پیاده‌سازی سامانه‌های مانیتورینگ و مدیریت زیرساخت با هدف افزایش قابلیت مشاهده (Visibility)، کاهش زمان تشخیص خطا و تضمین پایداری سرویس‌های حیاتی.',
                        'groups' => [],
                    ],
                ],
            ],
            'services' => [
                'title' => 'خدمات حرفه‌ای',
                'subtitle' => 'آرمان تک مجموعه‌ای از خدمات تخصصی را برای پوشش کامل نیازهای سازمان‌ها ارائه می‌دهد:',
                'items' => [
                    ['icon' => 'infrastructure', 'label' => 'مشاوره و ارزیابی زیرساخت فناوری اطلاعات'],
                    ['icon' => 'city', 'label' => 'طراحی معماری Enterprise'],
                    ['icon' => 'move2cloud', 'label' => 'پیاده‌سازی و مهاجرت زیرساخت‌ها'],
                    ['icon' => 'magic-wand', 'label' => 'ارتقاء و بهینه‌سازی تجهیزات و سرویس‌ها'],
                    ['icon' => 'monitoring', 'label' => 'خدمات نگهداری و پشتیبانی تخصصی'],
                    ['icon' => 'micro', 'label' => 'مدیریت پروژه‌های فناوری اطلاعات'],
                    ['icon' => 'gear', 'label' => 'خدمات Managed Services'],
                    ['icon' => 'support', 'label' => 'پشتیبانی فنی ۲۴×۷'],
                    ['icon' => 'paper-list', 'label' => 'طراحی راهکارهای اختصاصی متناسب با نیاز هر سازمان'],
                ],
                'cta' => ['label' => 'دریافت مشاوره رایگان', 'href' => route('consultation.create')],
            ],
            'advantages' => [
                'title' => 'مزیت‌های رقابتی',
                'subtitle' => 'آنچه آرمان تک را به شریک قابل اعتماد سازمان‌ها تبدیل کرده است:',
                'items' => [
                    ['icon' => 'global', 'title' => 'تخصص بین‌المللی', 'text' => 'تیمی از کارشناسان دارای گواهینامه‌های معتبر بین‌المللی و تجربه عملی در فناوری‌های پیشرفته'],
                    ['icon' => 'company', 'title' => 'تجربه پروژه‌های Enterprise', 'text' => 'اجرای موفق پروژه‌های پیچیده در سازمان‌های بزرگ، بانک‌ها و شرکت‌های پیشرو'],
                    ['icon' => 'puzzle', 'title' => 'راهکارهای Vendor-Neutral', 'text' => 'ارائه بهترین راهکار بر اساس نیاز واقعی مشتری، بدون وابستگی به یک تولیدکننده خاص'],
                    ['icon' => 'shield', 'title' => 'تمرکز بر امنیت و تداوم کسب‌وکار', 'text' => 'تمامی راهکارها با رویکرد Security by Design و Business Continuity طراحی و اجرا می‌شوند.'],
                    ['icon' => 'support', 'title' => 'پشتیبانی حرفه‌ای', 'text' => 'ارائه خدمات پشتیبانی، نگهداری و مشاوره تخصصی با رعایت SLA و پاسخگویی سریع'],
                    ['icon' => 'check-star', 'title' => 'تعهد به کیفیت', 'text' => 'پایبندی به استانداردهای بین‌المللی در طراحی، اجرا، مستندسازی و مدیریت پروژه'],
                ],
            ],
            'industries' => [
                'title' => 'صنایع هدف',
                'subtitle' => 'راهکارهای آرمان تک برای سازمان‌هایی طراحی شده است که زیرساخت فناوری اطلاعات، نقشی حیاتی در تداوم فعالیت آن‌ها دارد، از جمله:',
                'items' => [
                    ['image' => 'banks', 'icon' => 'money', 'label' => 'بانک‌ها و مؤسسات مالی'],
                    ['image' => 'government', 'icon' => 'building', 'label' => 'سازمان‌های دولتی'],
                    ['image' => 'telecom', 'icon' => 'wireless', 'label' => 'اپراتورها و شرکت‌های مخابراتی'],
                    ['image' => 'oil-gas', 'icon' => 'energy', 'label' => 'صنایع نفت، گاز و پتروشیمی'],
                    ['image' => 'manufacturing', 'icon' => 'house', 'label' => 'صنایع تولیدی'],
                    ['image' => 'tech', 'icon' => 'city', 'label' => 'شرکت‌های فناوری و نرم‌افزاری'],
                    ['image' => 'holdings', 'icon' => 'company', 'label' => 'هلدینگ‌ها و شرکت‌های بزرگ'],
                    ['image' => 'data-centers', 'icon' => 'data-center', 'label' => 'مراکز داده و ارائه‌دهندگان خدمات ابری'],
                ],
            ],
            'team' => [
                'kicker' => 'تیم آرمان تک',
                'title' => 'سرمایه انسانی و توانمندی‌های تخصصی',
                'paragraphs' => [
                    'سرمایه اصلی آرمان تک، تیمی متشکل از متخصصان و مهندسان خبره در حوزه فناوری اطلاعات است که با بهره‌گیری از دانش روز، تجربه اجرای پروژه‌های سازمانی و دارا بودن گواهینامه‌های معتبر بین‌المللی، توانایی طراحی و اجرای پیچیده‌ترین زیرساخت‌های Enterprise را دارند.',
                    'تیم فنی آرمان تک متشکل از بیش از 35 کارشناس متخصص است که دارای گواهینامه‌های معتبر از تولیدکنندگان پیشرو صنعت فناوری اطلاعات بوده و در پروژه‌های متعددی در حوزه شبکه، امنیت اطلاعات، مراکز داده، ذخیره‌سازی، مجازی‌سازی و راهکارهای سازمانی فعالیت داشته‌اند.',
                ],
            ],
            'certificates' => [
                'title' => 'گواهینامه‌های تخصصی کارشناسان',
                'subtitle' => 'کارشناسان آرمان تک دارای مدارک معتبر بین‌المللی در فناوری‌های زیر هستند:',
                // As listed in the design (some entries are repeated there). The grid
                // reads left-to-right, like the names, at every breakpoint.
                'items' => [
                    'F5 Networks (CA, CTS, Solution Expert)', 'F5 Networks (CA, CTS, Solution Expert)', 'Palo Alto Networks (PCCET, PCNSA, PCNSE)',
                    'HPE Aruba', 'HPE Aruba', 'Dell EMC Proven Professional',
                    'Linux', 'Linux', 'Microsoft',
                    'Hitachi Vantara', 'Fortinet NSE', 'Veeam',
                ],
                'text' => 'سرمایه انسانی آرمان تک با آموزش مستمر، به‌روزرسانی دانش فنی و کسب گواهینامه‌های معتبر جهانی، همواره در مسیر توسعه تخصصی حرکت کرده و آمادگی اجرای پروژه‌های حساس و مأموریت‌محور را در مقیاس Enterprise دارد.',
                'cta' => ['label' => 'دریافت مشاوره رایگان', 'href' => route('consultation.create')],
            ],
            'commitment' => [
                'title' => 'تعهد ما',
                'text' => 'در آرمان تک، موفقیت هر پروژه تنها با تحویل تجهیزات یا پایان عملیات اجرایی تعریف نمی‌شود؛ بلکه زمانی محقق می‌شود که زیرساخت فناوری اطلاعات مشتری، به بستری پایدار، ایمن و آماده برای رشد آینده تبدیل گردد.',
                'steps' => [
                    ['title' => 'اعتماد', 'text' => 'شفافیت در عملکرد و صداقت در مشاوره، سنگ بنای تمامی تعاملات ما با مشتریان است.'],
                    ['title' => 'دانش تخصصی', 'text' => 'بهره‌گیری از نخبگان حوزه زیرساخت برای ارائه راهکارهایی که در لبه تکنولوژی حرکت می‌کنند.'],
                    ['title' => 'نوآوری', 'text' => 'ما به دنبال روش‌های خلاقانه برای حل پیچیده‌ترین چالش‌های مهندسی شبکه و امنیت هستیم.'],
                    ['title' => 'تعهد به کیفیت', 'text' => 'پایداری و پایش مداوم سیستم‌ها، تضمین‌کننده تداوم کسب‌وکار شما در بالاترین سطح ممکن است.'],
                ],
            ],
        ];
    }

    public static function navigation(): array
    {
        return [
            ['label' => 'محصولات', 'icon' => 'products', 'mega' => 'products'],
            ['label' => 'راهکارهای سازمانی', 'icon' => 'building', 'mega' => 'industries'],
            ['label' => 'راهکارهای شبکه', 'icon' => 'globe', 'mega' => 'network'],
            ['label' => 'خدمات مشاوره', 'icon' => 'lamp', 'mega' => 'services'],
            ['label' => 'امنیت', 'icon' => 'shield', 'mega' => 'security'],
            ['label' => 'مقالات', 'icon' => 'paper', 'href' => route('blog.index')],
            ['label' => 'رویدادها', 'icon' => 'events', 'href' => '#'],
            ['label' => 'مشتریان', 'icon' => 'users', 'href' => route('customers')],
            ['label' => 'درباره آرمان تک', 'icon' => 'info', 'href' => route('about')],
        ];
    }

    public static function megaMenus(): array
    {
        return [
            'products' => [
                'type' => 'products',
                'all' => ['label' => 'مشاهده همه محصولات', 'href' => '#'],
                'categories' => [
                    ['title' => 'AI', 'icon' => 'ai-hardware', 'items' => ['DEX', 'GPU']],
                    ['title' => 'DevOps / Automation', 'icon' => 'gear', 'items' => []],
                    ['title' => 'Computing', 'icon' => 'server', 'items' => ['Servers', 'Storage']],
                    ['title' => 'Networking', 'icon' => 'network', 'items' => ['LAN', 'WAN', 'Data Center', 'Edge', 'Switches', 'Routers', 'Wireless', 'Network Solutions']],
                    ['title' => 'Security', 'icon' => 'shield', 'items' => ['Firewall', 'WAF', 'Email Security', 'DDos Protection', 'DNS Protection', 'ADC']],
                    ['title' => 'Security Operation', 'icon' => 'security-server', 'items' => ['SIEM', 'SOAR']],
                ],
            ],
            'industries' => [
                'type' => 'links',
                'columns' => 4,
                'items' => array_map(fn (array $i) => ['label' => $i['menu'] ?? $i['title'], 'icon' => $i['icon'], 'href' => $i['href']], self::industries()),
            ],
            'network' => [
                'type' => 'links',
                'columns' => 3,
                'items' => self::links([
                    ['ارائه هوشمند و ایمن سرویس‌های کاربردی', 'software'],
                    ['توزیع هوشمند ترافیک و افزایش پایداری سرویس‌ها', 'gateway'],
                    ['تحول در مدیریت شبکه‌های سازمانی', 'group'],
                    ['مرکز داده نرم‌افزارمحور', 'server'],
                    ['معماری هوشمند شبکه مراکز داده', 'cloud-signal'],
                    ['شبکه گسترده نرم‌افزارمحور', 'data-center2'],
                    ['شبکه Campus مبتنی بر نرم‌افزار', 'group-circle'],
                    ['مدیریت و اتوماسیون شبکه‌های سازمانی', 'monitoring'],
                ]),
            ],
            'services' => [
                'type' => 'links',
                'columns' => 4,
                'items' => self::links([
                    ['زیرساخت و شبکه', 'infrastructure'],
                    ['امنیت شبکه', 'security-shield'],
                    ['امنیت نرم‌افزار', 'software'],
                    ['زیرساخت مرکز داده', 'dashboard'],
                    ['مجازی‌سازی و رایانش ابری', 'cloud'],
                    ['هوش مصنوعی', 'ai'],
                    ['تهیه نسخه پشتیبان و بازیابی اطلاعات', 'backup'],
                    ['راه‌اندازی مرکز داده پشتیبانی', 'support'],
                    ['راه‌اندازی مرکز عملیات شبکه', 'monitoring'],
                    ['مهاجرت به ابر', 'move2cloud'],
                ]),
            ],
            'security' => [
                'type' => 'links',
                'columns' => 3,
                // English product names: the desktop grid is laid out left-to-right (as in the design).
                'ltr' => true,
                'items' => self::links([
                    ['Secure Service Edge (SSE)', 'cloud-lock'],
                    ['Secure Access Service Edge (SASE)', 'keyhole'],
                    ['Zero Trust Architecture (ZTA)', 'shield1'],
                    ['Extended Detection & Response (XDR)', 'eye-lock'],
                    ['Endpoint Detection & Response (EDR)', 'target'],
                    ['Web Security', 'security-shield'],
                    ['Email Security', 'email'],
                    ['Network Detection & Response (NDR)', 'network-node'],
                    ['Data Loss Prevention (DLP)', 'checklist-shield'],
                    ['Secure DNS (DDI)', 'network'],
                    ['DNS Security', 'dns'],
                    ['Cloud Security', 'cloud-lock2'],
                    ['API Security', 'code-lock'],
                    ['Database Security', 'security-server'],
                    ['Industrial Cyber Security', 'shield-home'],
                    ['OT/ICS Security', 'processor'],
                    ['Container & Kubernetes Security', 'lock'],
                    ['Vulnerability Assessment', 'lock-search'],
                    ['Security Orchestration, Automation & Response (SOAR)', 'micro'],
                    ['Security Information & Event Management (SIEM)', 'shield'],
                    ['Disaster Recovery Security', 'shield-protected'],
                    ['Digital Forensics', 'fingerprint', 'offset'],
                    ['Threat Intelligence', 'keyhole-circle'],
                ]),
            ],
        ];
    }

    /**
     * Enterprise solutions (used by the home page cards, the mega menu and the footer).
     */
    public static function industries(): array
    {
        return [
            ['title' => 'بانک و مالی', 'icon' => 'money', 'glow' => '#2bb868', 'text' => 'حفاظت تراکنش‌ها، داده‌ها و زیرساخت‌های مالی', 'href' => '#'],
            ['title' => 'صنعتی', 'icon' => 'gear', 'glow' => '#ffc656', 'text' => 'ایمن‌سازی شبکه‌های عملیاتی و سامانه‌های کنترل', 'href' => '#'],
            ['title' => 'اپراتورها', 'icon' => 'operator', 'glow' => '#5292b6', 'text' => 'تضمین پایداری، امنیت و دسترس‌پذیری شبکه', 'href' => '#'],
            ['title' => 'سلامت', 'icon' => 'health', 'glow' => '#5fc2db', 'text' => 'حفاظت اطلاعات بیماران و سامانه‌های درمانی', 'href' => '#'],
            ['title' => 'نفت، گاز و پتروشیمی', 'icon' => 'energy', 'glow' => '#828690', 'text' => 'ایمن‌سازی زیرساخت‌های حیاتی و فرایندها', 'href' => '#'],
            ['title' => 'نیرو', 'menu' => 'نیرو و انرژی', 'icon' => 'power', 'glow' => '#2bb868', 'text' => 'حفاظت شبکه‌های انرژی و تأسیسات حیاتی', 'href' => '#'],
            ['title' => 'بیمه', 'icon' => 'insurance', 'glow' => '#ff7476', 'text' => 'صیانت از داده‌ها و خدمات بیمه‌ای', 'href' => '#'],
            ['title' => 'خودرو', 'icon' => 'car', 'glow' => '#1586a3', 'text' => 'امنیت زنجیره تولید و سامانه‌های هوشمند', 'href' => '#'],
            ['title' => 'راه و شهرسازی', 'icon' => 'city', 'glow' => '#d9930b', 'text' => 'حفاظت از زیرساخت حمل‌ونقل و سامانه‌های شهری', 'href' => '#'],
        ];
    }

    public static function footer(): array
    {
        $mega = self::megaMenus();
        $labels = fn (array $items) => array_map(fn (array $i) => ['label' => $i['label'], 'href' => $i['href']], $items);

        return [
            'cta' => [
                'title' => ['زیرساختی مطمئن', 'برای رشد کسب‌وکار شما'],
                'text' => 'با توجه به حوزه فعالیت و ابعاد کسب‌وکار خود، می‌توانید از میان راهکارهای متنوع ما، گزینه‌ای مناسب برای توسعه زیرساخت سازمان انتخاب کنید. استفاده از این خدمات ساده و سریع است؛ با این حال، در صورت نیاز به مشاوره یا راه‌اندازی، کارشناسان ما آماده‌اند تا شما را در مسیر پیاده‌سازی یک زیرساخت امن، پایدار و کارآمد همراهی کنند.',
                'button' => ['label' => 'دریافت مشاوره رایگان', 'href' => route('consultation.create')],
            ],
            // Column order follows the design (laid out left-to-right on desktop, top-to-bottom on mobile).
            'columns' => [
                ['title' => 'خدمات مشاوره', 'links' => $labels($mega['services']['items'])],
                ['title' => 'راهکارهای شبکه', 'links' => $labels($mega['network']['items'])],
                ['title' => 'راهکارهای سازمانی', 'links' => $labels($mega['industries']['items'])],
                ['title' => 'محصولات آرمان تک', 'links' => self::plainLinks([
                    'Next Generation Firewall (NGFW)' => route('products.category', 'ngfw'),
                    'Web Application Firewall (WAF)',
                    'Network Access Control (NAC)',
                    'Identity & Access Management (IAM)',
                    'Privileged Access Management (PAM)',
                    'SIEM',
                    'SOAR',
                    'Endpoint Security (EDR/XDR)',
                    'DNS Security / DDI',
                    'Backup & Data Protection',
                ])],
            ],
            'security' => [
                'title' => 'امنیت',
                'columns' => [
                    self::plainLinks([
                        'Container & Kubernetes Security',
                        'OT/ICS Security',
                        'Disaster Recovery Security',
                        'Security Information & Event Management (SIEM)',
                        'Security Orchestration, Automation & Response (SOAR)',
                        'Threat Intelligence',
                        'Digital Forensics',
                    ]),
                    self::plainLinks([
                        'Email Security',
                        'Cloud Security',
                        'DNS Security',
                        'Secure DNS (DDI)',
                        'Industrial Cyber Security',
                        'Database Security',
                        'API Security',
                        'Vulnerability Assessment',
                    ]),
                    self::plainLinks([
                        'Zero Trust Architecture (ZTA)',
                        'Secure Access Service Edge (SASE)',
                        'Secure Service Edge (SSE)',
                        'Web Security',
                        'Endpoint Detection & Response (EDR)',
                        'Extended Detection & Response (XDR)',
                        'Data Loss Prevention (DLP)',
                        'Network Detection & Response (NDR)',
                    ]),
                ],
            ],
            'about' => 'آرمان تک با تمرکز بر ارائه راهکارهای نوین در حوزه فناوری اطلاعات، بستری مطمئن برای توسعه، پایداری و امنیت زیرساخت‌های سازمانی فراهم می‌کند. رویکرد این مجموعه بر پایه درک دقیق نیازهای کسب‌وکارها و ارائه راهکارهایی است که عملکرد، قابلیت اطمینان و آمادگی سازمان‌ها را برای مواجهه با چالش‌های آینده ارتقا دهد.',
            'social' => [
                ['label' => 'YouTube', 'icon' => 'youtube', 'href' => '#'],
                ['label' => 'Instagram', 'icon' => 'instagram', 'href' => '#'],
                ['label' => 'Facebook', 'icon' => 'facebook', 'href' => '#'],
                ['label' => 'X', 'icon' => 'x', 'href' => '#'],
            ],
            'links' => self::plainLinks(['رویدادها', 'مشتریان' => route('customers'), 'مقالات' => route('blog.index'), 'درباره آرمان تک' => route('about'), 'تماس با ما']),
            'copyright' => 'کلیه حقوق مادی و معنوی این وب سایت نزد فن آوری اطلاعات و ارتباطات آرمان تندیس ایرانیان محفوظ می‌باشد © ۱۴۰۵',
        ];
    }

    /**
     * @param  array<int, array{0: string, 1: string, 2?: string}>  $items
     */
    private static function links(array $items): array
    {
        return array_map(fn (array $i) => [
            'label' => $i[0],
            'icon' => $i[1],
            'href' => '#',
            'offset' => ($i[2] ?? null) === 'offset',
        ], $items);
    }

    /**
     * @param  array<int, string>  $labels
     */
    /**
     * @param  array<int|string, string>  $labels  plain labels, or label => href for links that have a page
     */
    private static function plainLinks(array $labels): array
    {
        $links = [];

        foreach ($labels as $key => $value) {
            $links[] = is_string($key) ? ['label' => $key, 'href' => $value] : ['label' => $value, 'href' => '#'];
        }

        return $links;
    }
}
