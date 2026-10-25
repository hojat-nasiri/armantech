<?php

namespace App\Support;

/**
 * Blog content: categories, articles and the sample article body.
 *
 * Static sample data taken from the Figma design, kept in one place so it can later be
 * replaced by a database or CMS without touching the views.
 */
class Blog
{
    /** Articles listed per "page" in the bottom list (each "نمایش بیشتر" adds this many). */
    public const PER_PAGE = 8;

    /**
     * Category chips, in display order (right to left). The empty key is "all articles".
     *
     * @return array<string, string>
     */
    public static function categories(): array
    {
        return [
            '' => 'همه مقالات',
            'security' => 'امنیت شبکه و اطلاعات',
            'data-center' => 'مراکز داده',
            'infrastructure' => 'زیرساخت شبکه',
            'support' => 'پشتیبانی و مانیتورینگ',
            'equipment' => 'تجهیزات شبکه',
            'cloud' => 'رایانش ابری',
        ];
    }

    /**
     * Every article, keyed by slug.
     *
     * @return array<string, array{slug: string, title: string, subtitle: ?string, excerpt: string, category: string, image: string, href: string}>
     */
    public static function articles(): array
    {
        $rows = [
            // slug, title, excerpt, category
            ['stable-network', 'شبکه پایدار یعنی چه؟', 'پایداری شبکه فقط به معنای وصل بودن اینترنت نیست. این مقاله درباره عواملی مانند دسترس‌پذیری، افزونگی، مدیریت ترافیک، کیفیت تجهیزات، مانیتورینگ و برنامه بازیابی در زمان خطا صحبت می‌کند و نشان می‌دهد چرا شبکه پایدار، پایه اصلی عملکرد قابل اعتماد سازمان است.', 'infrastructure'],
            ['information-security', 'چرا امنیت اطلاعات دیگر یک انتخاب نیست؟', 'نگاهی به اهمیت حفاظت از داده‌ها در سازمان‌های امروز', 'security'],
            ['cyber-threats', 'مهم‌ترین تهدیدهای سایبری برای سازمان‌ها', 'از باج‌افزار تا نفوذ داخلی و سرقت داده', 'security'],
            ['enterprise-network-design', 'طراحی شبکه سازمانی از کجا شروع می‌شود؟', 'اصول پایه برای ایجاد یک شبکه پایدار و قابل توسعه', 'infrastructure'],
            ['what-is-firewall', 'فایروال چیست و چرا برای شبکه سازمانی ضروری است؟', 'اولین لایه دفاعی در برابر ترافیک‌های مشکوک', 'security'],

            ['datacenter-design', 'اصول طراحی و مدیریت مراکز داده', 'از تهویه و برق تا امنیت و مانیتورینگ', 'data-center'],
            ['what-is-datacenter', 'مرکز داده چیست و چه نقشی در سازمان دارد؟', 'قلب پردازش، ذخیره‌سازی و سرویس‌دهی اطلاعات', 'data-center'],
            ['network-scalability', 'مقیاس‌پذیری شبکه چرا اهمیت دارد؟', 'آماده‌سازی زیرساخت برای رشد آینده کسب‌وکار', 'infrastructure'],
            ['continuous-support', 'چرا پشتیبانی مستمر شبکه ضروری است؟', 'نگهداری زیرساخت قبل از وقوع مشکل', 'support'],
            ['backup', 'بکاپ‌گیری اصولی از اطلاعات سازمانی', 'آخرین خط دفاعی در برابر حذف، خرابی و حمله', 'data-center'],
            ['network-monitoring', 'مانیتورینگ شبکه چه کمکی به سازمان می‌کند؟', 'تشخیص زودهنگام اختلالات پیش از تبدیل شدن به بحران', 'support'],

            ['structured-cabling', 'کابل‌کشی ساخت‌یافته چیست؟', 'زیرساخت فیزیکی منظم برای شبکه‌ای قابل اعتماد', 'infrastructure'],
            ['access-control', 'کنترل دسترسی کاربران در شبکه سازمانی', 'هر کاربر فقط به اندازه نیاز خود دسترسی داشته باشد', 'security'],
            ['network-equipment', 'انتخاب تجهیزات شبکه برای سازمان‌ها', 'چه عواملی در انتخاب سوییچ، روتر و فایروال مهم است؟', 'equipment'],
            ['server-virtualization', 'مجازی‌سازی سرورها چه مزایایی دارد؟', 'استفاده بهتر از منابع سخت‌افزاری و کاهش هزینه‌ها', 'cloud'],
            ['cloud-infrastructure', 'زیرساخت ابری برای چه سازمان‌هایی مناسب است؟', 'بررسی کاربردهای رایانش ابری در کسب‌وکارها', 'cloud'],
            ['enterprise-wireless', 'شبکه بی‌سیم سازمانی چه تفاوتی با وای‌فای خانگی دارد؟', 'امنیت، پوشش‌دهی و مدیریت حرفه‌ای در محیط کاری', 'equipment'],
            ['security-checklist', 'چک‌لیست امنیت شبکه برای مدیران سازمان', 'نکاتی که قبل از وقوع بحران باید بررسی شوند', 'security'],
            ['network-redesign', 'چه زمانی باید زیرساخت شبکه را بازطراحی کرد؟', 'نشانه‌هایی که می‌گویند شبکه فعلی دیگر کافی نیست', 'infrastructure'],
        ];

        $articles = [];
        foreach ($rows as [$slug, $title, $excerpt, $category]) {
            $articles[$slug] = [
                'slug' => $slug,
                'title' => $title,
                'subtitle' => $slug === 'stable-network' ? 'معیارهایی برای سنجش کیفیت و دوام زیرساخت شبکه' : null,
                'excerpt' => $excerpt,
                'category' => $category,
                'image' => 'images/blog/articles/'.$slug.'.jpg',
                // Only the sample article has a page so far; the others are placeholders.
                'href' => self::hasPost($slug) ? route('blog.show', $slug) : '#',
            ];
        }

        return $articles;
    }

    /**
     * Slugs of the featured block at the top of the blog: one large article and a list of four.
     *
     * @return array{main: string, list: array<int, string>}
     */
    public static function featured(): array
    {
        return [
            'main' => 'stable-network',
            'list' => ['information-security', 'cyber-threats', 'enterprise-network-design', 'what-is-firewall'],
        ];
    }

    /**
     * Unfiltered archive: six cards, then the list (8 per page). The design lays both out
     * left-to-right, so the order here is the left-to-right reading order.
     *
     * @return array{grid: array<int, string>, list: array<int, string>}
     */
    public static function archive(): array
    {
        $grid = ['datacenter-design', 'what-is-datacenter', 'network-scalability', 'continuous-support', 'backup', 'network-monitoring'];
        $list = ['structured-cabling', 'access-control', 'network-equipment', 'server-virtualization', 'cloud-infrastructure', 'enterprise-wireless', 'security-checklist', 'network-redesign'];

        // The four smaller featured articles close the archive ("نمایش بیشتر").
        $list = array_merge($list, self::featured()['list']);

        return ['grid' => $grid, 'list' => $list];
    }

    /**
     * Order of search results: the featured articles first (as in the design's search
     * dropdown), then the rest of the archive.
     *
     * @return array<int, string>
     */
    public static function searchOrder(): array
    {
        $featured = self::featured();
        $archive = self::archive();

        return array_values(array_unique(array_merge($featured['list'], [$featured['main']], $archive['grid'], $archive['list'])));
    }

    /**
     * Articles matching a category and/or a search phrase. Category listings keep the
     * archive order; searches use the search order.
     *
     * @return array<int, array{slug: string, title: string, excerpt: string, category: string, image: string, href: string}>
     */
    public static function filter(?string $category, string $query): array
    {
        $articles = self::articles();
        $archive = self::archive();
        $order = trim($query) !== '' ? self::searchOrder() : array_merge([self::featured()['main']], $archive['grid'], $archive['list']);
        $terms = array_filter(explode(' ', self::normalize($query)));
        $labels = self::categories();

        $result = [];
        foreach ($order as $slug) {
            $article = $articles[$slug];
            if ($category && $article['category'] !== $category) {
                continue;
            }
            if ($terms) {
                $haystack = self::normalize($article['title'].' '.$article['excerpt'].' '.$labels[$article['category']]);
                foreach ($terms as $term) {
                    if (! str_contains($haystack, $term)) {
                        continue 2;
                    }
                }
            }
            $result[] = $article;
        }

        return $result;
    }

    /**
     * Normalise Persian/Arabic text for searching (same rules as public/js/blog.js).
     */
    public static function normalize(string $text): string
    {
        $text = str_replace(['ي', 'ى', 'ك', 'ة', 'أ', 'إ', 'ؤ', "\u{200C}", "\u{200F}", "\u{200E}"], ['ی', 'ی', 'ک', 'ه', 'ا', 'ا', 'و', ' ', '', ''], $text);
        $text = preg_replace('/[\x{064B}-\x{065F}\x{0670}]/u', '', $text) ?? $text;
        $text = preg_replace('/[^\p{L}\p{N}]+/u', ' ', $text) ?? $text;

        return trim(mb_strtolower($text));
    }

    /**
     * Western digits → Persian digits.
     */
    public static function faDigits(int|string $value): string
    {
        return strtr((string) $value, ['0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴', '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹']);
    }

    /**
     * Escape a Persian title and keep its Latin model names (e.g. "Fortigate FG-40F")
     * together, left-to-right and unbroken.
     */
    public static function latinRuns(string $text): string
    {
        return preg_replace(
            '/[A-Za-z0-9][A-Za-z0-9.\/-]*(?: [A-Za-z0-9][A-Za-z0-9.\/-]*)*/',
            '<bdi class="nowrap" dir="ltr">$0</bdi>',
            e($text)
        ) ?? e($text);
    }

    public static function hasPost(string $slug): bool
    {
        return $slug === 'stable-network';
    }

    /**
     * The sample article page.
     *
     * @return array<string, mixed>|null
     */
    public static function post(string $slug): ?array
    {
        if (! self::hasPost($slug)) {
            return null;
        }

        $sections = [
            [
                'title' => 'شبکه پایدار یعنی چه و چرا برای سازمان‌ها اهمیت دارد؟',
                'paragraphs' => [
                    'در بسیاری از سازمان‌ها، زمانی از «مشکل شبکه» صحبت می‌شود که اینترنت قطع شده، دسترسی به سرور مختل شده، نرم‌افزارهای داخلی کند شده‌اند یا کاربران نمی‌توانند به سرویس‌های موردنیاز خود متصل شوند. اما واقعیت این است که شبکه پایدار فقط به معنای قطع نبودن اینترنت نیست. یک شبکه پایدار باید بتواند در شرایط مختلف، ارتباطات داخلی و بیرونی سازمان را با کمترین اختلال، بیشترین امنیت و قابل‌قبول‌ترین سطح عملکرد حفظ کند.',
                    'شبکه سازمانی، ستون فقرات ارتباطات دیجیتال یک مجموعه است. تقریباً تمام فعالیت‌های روزمره سازمان، از ارسال ایمیل و دسترسی به فایل‌ها گرفته تا استفاده از نرم‌افزارهای مالی، ارتباط با شعب، سرویس‌های ابری، تماس‌های VoIP، دوربین‌های نظارتی و دسترسی کاربران به اینترنت، به کیفیت شبکه وابسته است. اگر این زیرساخت ضعیف، نامنظم یا ناپایدار باشد، حتی بهترین نرم‌افزارها و تجهیزات هم نمی‌توانند عملکرد مطلوبی داشته باشند.',
                ],
            ],
            [
                'title' => 'شبکه پایدار دقیقاً به چه معناست؟',
                'paragraphs' => [
                    'شبکه پایدار شبکه‌ای است که بتواند به‌صورت مداوم، قابل پیش‌بینی و قابل اعتماد کار کند. در چنین شبکه‌ای، قطعی‌ها به حداقل می‌رسند، سرعت ارتباطات قابل قبول باقی می‌ماند، خطاها سریع شناسایی می‌شوند و در صورت بروز مشکل، مسیر جایگزین یا برنامه مشخصی برای بازیابی وجود دارد.',
                    'پایداری شبکه فقط به تجهیزات گران‌قیمت وابسته نیست. ممکن است سازمانی از برندهای معتبر استفاده کند، اما به دلیل طراحی اشتباه، پیکربندی ضعیف، کابل‌کشی نامنظم، نبود مانیتورینگ یا ضعف در نگهداری، همچنان با قطعی و کندی مداوم روبه‌رو باشد. در مقابل، شبکه‌ای که درست طراحی، مستندسازی و مدیریت شده باشد، حتی با منابع منطقی‌تر هم می‌تواند عملکرد بسیار قابل اعتمادتری ارائه دهد.',
                ],
            ],
            [
                'title' => 'چرا پایداری شبکه برای کسب‌وکار مهم است؟',
                'paragraphs' => [
                    'هر دقیقه اختلال در شبکه می‌تواند به معنای توقف بخشی از کار سازمان باشد. کارمندان نمی‌توانند به سامانه‌ها متصل شوند، مشتریان پاسخ سریع دریافت نمی‌کنند، تراکنش‌ها دچار مشکل می‌شوند، تماس‌های داخلی مختل می‌شوند و تیم فناوری اطلاعات مجبور می‌شود به‌جای توسعه و بهبود، فقط درگیر خاموش‌کردن بحران‌ها باشد.',
                    'برای سازمان‌هایی که به سرویس‌های آنلاین، شعب متعدد، سیستم‌های مالی، فروش، انبارداری، ارتباطات VoIP یا دسترسی مداوم به داده‌ها وابسته‌اند، شبکه ناپایدار فقط یک مشکل فنی نیست؛ یک ریسک عملیاتی جدی است. این ریسک می‌تواند باعث کاهش بهره‌وری، افزایش هزینه‌های پشتیبانی، نارضایتی کاربران و حتی آسیب به اعتبار سازمان شود.',
                ],
            ],
            [
                'title' => 'نشانه‌های یک شبکه ناپایدار',
                'image' => ['src' => 'images/blog/post/stable-network-signs.jpg', 'width' => 343, 'height' => 343, 'layout' => 'side'],
                'paragraphs' => [
                    'یکی از نشانه‌های رایج ناپایداری شبکه، قطعی‌های تکراری و بدون دلیل مشخص است. گاهی اینترنت قطع می‌شود، گاهی سرور در دسترس نیست، گاهی کاربران از کندی سیستم‌ها شکایت می‌کنند و گاهی مشکل فقط در بخشی از سازمان دیده می‌شود. اگر تیم فنی برای پیدا کردن علت هر مشکل زمان زیادی صرف کند، یعنی شبکه به‌درستی طراحی یا مستندسازی نشده است.',
                    'نشانه دیگر، افت سرعت در ساعات شلوغی است. اگر با افزایش تعداد کاربران یا بالا رفتن حجم ترافیک، شبکه به‌سرعت کند می‌شود، احتمالاً ظرفیت تجهیزات، طراحی مسیرها یا مدیریت پهنای باند به‌درستی انجام نشده است. شبکه پایدار باید بتواند فشارهای معمول کاری را بدون افت جدی کیفیت تحمل کند.',
                    'نبود مانیتورینگ هم یکی از ضعف‌های جدی شبکه‌های ناپایدار است. در بسیاری از سازمان‌ها، تیم فنی زمانی متوجه مشکل می‌شود که کاربران گزارش می‌دهند. این یعنی شبکه پیش از وقوع بحران پایش نمی‌شود. در یک زیرساخت حرفه‌ای، وضعیت تجهیزات، مصرف منابع، قطعی لینک‌ها، خطاهای ارتباطی و رفتارهای غیرعادی باید به‌صورت مداوم بررسی شود.',
                ],
            ],
            [
                'title' => 'اجزای اصلی یک شبکه پایدار',
                'paragraphs' => [
                    'اولین پایه پایداری، طراحی درست شبکه است. طراحی شبکه باید براساس نیاز واقعی سازمان انجام شود؛ نه صرفاً براساس تعداد فعلی کاربران. نوع فعالیت سازمان، تعداد کاربران، محل قرارگیری تجهیزات، سرویس‌های داخلی، نیاز به اینترنت، ارتباط بین شعب، امنیت، رشد آینده و سطح حساسیت داده‌ها همگی باید در طراحی لحاظ شوند.',
                    'دومین عامل، انتخاب درست تجهیزات است. سوییچ، روتر، فایروال، اکسس‌پوینت، سرور و تجهیزات ذخیره‌سازی باید متناسب با حجم کاری و سطح اهمیت شبکه انتخاب شوند. استفاده از تجهیزات نامناسب یا ضعیف ممکن است در ابتدا هزینه کمتری داشته باشد، اما در بلندمدت باعث قطعی، کندی، دوباره‌کاری و هزینه‌های پنهان می‌شود.',
                    'سومین عامل، افزونگی یا Redundancy است. در شبکه‌های مهم، نباید همه چیز به یک مسیر، یک دستگاه یا یک لینک وابسته باشد. اگر یک سوییچ، لینک اینترنت، منبع برق یا سرور دچار مشکل شد، شبکه باید تا حد ممکن بتواند از مسیر جایگزین استفاده کند. این موضوع برای سازمان‌هایی که توقف سرویس در آن‌ها هزینه‌بر است، بسیار حیاتی است.',
                    'چهارمین عامل، کابل‌کشی ساخت‌یافته و نظم فیزیکی شبکه است. شبکه‌ای که کابل‌های آن بی‌نظم، بدون برچسب، بدون نقشه و بدون استاندارد نصب شده باشد، در زمان عیب‌یابی دردسرساز می‌شود. گاهی یک قطعی ساده به دلیل نبود مستندات یا نامشخص بودن مسیر کابل‌ها ساعت‌ها زمان می‌برد. نظم فیزیکی شبکه مستقیماً روی سرعت پشتیبانی و پایداری اثر دارد.',
                    'پنجمین عامل، مانیتورینگ و نگهداری مستمر است. شبکه پایدار نیاز به مراقبت دارد. بررسی دوره‌ای تجهیزات، به‌روزرسانی نرم‌افزارها، کنترل لاگ‌ها، بررسی مصرف منابع، تست بکاپ‌ها، اصلاح تنظیمات و شناسایی نقاط ضعف باید به‌صورت مداوم انجام شود. شبکه‌ای که فقط بعد از خرابی بررسی می‌شود، شبکه‌ای قابل اعتماد نیست.',
                ],
            ],
            [
                'title' => 'نقش امنیت در پایداری شبکه',
                'paragraphs' => [
                    'امنیت و پایداری شبکه از هم جدا نیستند. بسیاری از اختلالات شبکه به دلیل حملات سایبری، بدافزارها، دسترسی‌های غیرمجاز، تنظیمات اشتباه امنیتی یا نبود کنترل روی کاربران ایجاد می‌شوند. اگر امنیت شبکه ضعیف باشد، حتی زیرساختی که از نظر سخت‌افزاری قوی است هم می‌تواند دچار اختلال شود.',
                    'فایروال، کنترل دسترسی، تفکیک شبکه کاربران، مدیریت دسترسی مهمان، به‌روزرسانی تجهیزات، محدودسازی دسترسی‌های غیرضروری و پایش رفتارهای مشکوک، همگی به پایداری شبکه کمک می‌کنند. شبکه‌ای که امن نیست، پایدار هم نیست؛ چون همیشه در معرض تهدیدهایی قرار دارد که می‌توانند عملکرد آن را مختل کنند.',
                ],
            ],
            [
                'title' => 'مقیاس‌پذیری؛ بخش مهمی از پایداری',
                'paragraphs' => [
                    'شبکه پایدار باید برای رشد آینده آماده باشد. اگر سازمان امروز ۳۰ کاربر دارد، اما احتمال دارد در یک سال آینده به ۸۰ کاربر برسد، طراحی شبکه باید این رشد را در نظر بگیرد. اضافه شدن کاربران، تجهیزات، شعب، سرویس‌های ابری، دوربین‌ها، تلفن‌های تحت شبکه و سرورها نباید باعث فروپاشی ساختار شبکه شود.',
                    'مقیاس‌پذیری یعنی شبکه بتواند بدون نیاز به بازطراحی کامل، توسعه پیدا کند. این موضوع هم از نظر فنی مهم است و هم از نظر اقتصادی. شبکه‌ای که از ابتدا اصولی طراحی شده باشد، در آینده با هزینه کمتر و ریسک پایین‌تر توسعه پیدا می‌کند.',
                ],
            ],
            [
                'title' => 'اشتباهات رایج در ایجاد شبکه سازمانی',
                'paragraphs' => [
                    'یکی از اشتباهات رایج، طراحی شبکه بدون نیازسنجی دقیق است. گاهی سازمان فقط به دنبال راه‌اندازی سریع شبکه است و به آینده، امنیت، ظرفیت و مستندسازی توجه نمی‌کند. نتیجه این می‌شود که بعد از مدتی، هر تغییر کوچک در شبکه به یک مشکل بزرگ تبدیل می‌شود.',
                    'اشتباه دیگر، استفاده از تجهیزات خانگی یا نیمه‌حرفه‌ای در محیط سازمانی است. این تجهیزات ممکن است برای استفاده محدود مناسب باشند، اما در محیطی با تعداد کاربر بالا، ترافیک زیاد و نیاز به امنیت، انتخاب قابل اعتمادی نیستند.',
                    'نبود مستندات نیز مشکل مهمی است. اگر مشخص نباشد هر کابل به کجا متصل است، هر سوییچ چه نقشی دارد، IPها چگونه تخصیص داده شده‌اند و دسترسی‌ها بر چه اساسی تنظیم شده‌اند، مدیریت شبکه به مرور سخت و پرریسک می‌شود.',
                ],
            ],
            [
                'title' => 'چگونه می‌توان پایداری شبکه را افزایش داد؟',
                'image' => ['src' => 'images/blog/post/stable-network-improve.jpg', 'mobile' => 'images/blog/post/stable-network-improve-m.jpg', 'width' => 829, 'height' => 300, 'layout' => 'top'],
                'paragraphs' => [
                    'برای افزایش پایداری شبکه، ابتدا باید وضعیت فعلی زیرساخت بررسی شود. این بررسی شامل تجهیزات، نقشه شبکه، کیفیت کابل‌کشی، تنظیمات امنیتی، وضعیت اینترنت، سرورها، نقاط ضعف، الگوی مصرف کاربران و مشکلات تکرارشونده است. بدون شناخت دقیق وضعیت موجود، هر راهکاری ممکن است سطحی و موقت باشد.',
                    'در مرحله بعد، باید طراحی یا بازطراحی شبکه براساس نیاز واقعی سازمان انجام شود. ممکن است لازم باشد برخی تجهیزات ارتقا پیدا کنند، مسیرهای ارتباطی اصلاح شوند، شبکه کاربران از سرورها جدا شود، فایروال به‌درستی پیکربندی شود، دسترسی‌ها بازبینی شوند یا مانیتورینگ شبکه راه‌اندازی شود.',
                    'همچنین باید برای نگهداری و پشتیبانی شبکه برنامه مشخص وجود داشته باشد. بررسی‌های دوره‌ای، گزارش‌گیری، تست سناریوهای خرابی، بکاپ از تنظیمات تجهیزات، به‌روزرسانی‌ها و مستندسازی تغییرات، بخشی از این برنامه هستند. پایداری شبکه یک کار یک‌باره نیست؛ یک فرایند مداوم است.',
                ],
            ],
            [
                'title' => 'آرمان تک چگونه به ایجاد شبکه پایدار کمک می‌کند؟',
                'paragraphs' => [
                    'آرمان تک با بررسی دقیق زیرساخت شبکه، نیازهای عملیاتی و سطح ریسک هر سازمان، راهکارهایی برای طراحی، بهینه‌سازی و پشتیبانی شبکه ارائه می‌دهد. هدف این راهکارها فقط راه‌اندازی شبکه نیست، بلکه ایجاد زیرساختی است که در طول زمان قابل اعتماد، امن، قابل توسعه و قابل مدیریت باقی بماند.',
                    'خدمات آرمان تک در این زمینه می‌تواند شامل طراحی و پیاده‌سازی شبکه سازمانی، انتخاب و پیکربندی تجهیزات، ایجاد ساختار امن، مانیتورینگ شبکه، مستندسازی زیرساخت، بهینه‌سازی ارتباطات داخلی، پشتیبانی مستمر و ارائه راهکار برای افزایش پایداری و کاهش اختلالات باشد.',
                    'یک شبکه پایدار، هزینه نیست؛ سرمایه‌گذاری روی تداوم فعالیت سازمان است. سازمانی که زیرساخت ارتباطی قابل اعتماد دارد، سریع‌تر کار می‌کند، کمتر دچار بحران می‌شود، امنیت بیشتری دارد و برای رشد آینده آماده‌تر است.',
                ],
            ],
        ];

        foreach ($sections as $i => &$section) {
            $section['id'] = 'section-'.($i + 1);
        }
        unset($section);

        $article = self::articles()[$slug];

        return [
            'slug' => $slug,
            'title' => $article['title'],
            'subtitle' => $article['subtitle'],
            'category' => ['label' => self::categories()[$article['category']], 'href' => route('blog.index', ['category' => $article['category']]).'#articles'],
            'readingTime' => '۹ دقیقه',
            'date' => '۱۴۰۵/۳/۲۵',
            'dateIso' => '2026-06-15',
            'hero' => 'images/blog/post/stable-network-hero.jpg',
            'lead' => $article['excerpt'],
            'sections' => $sections,
            'promo' => [
                'title' => 'آرمان تک، ارائه‌دهنده خدمات و محصولات شبکه',
                'text' => 'جهت دریافت مشاوره خرید محصولات مرتبط با امنیت و شبکه و یا دریافت انواع خدمات، با مرکز مشاوره آرمان تک در ارتباط باشید. در اسرع وقت پاسخگوی شما خواهیم بود.',
                'cta' => ['label' => 'مرکز مشاوره رایگان آرمان تک', 'href' => route('consultation.create')],
            ],
            'productsTitle' => 'محصولات مرتبط با این مقاله:',
            // Order as drawn (right to left).
            'products' => [
                ['title' => 'فایروال فورتی‌نت مدل FG-60F', 'image' => 'images/products/fortigate-60f.jpg', 'href' => '#'],
                ['title' => 'فایروال فورتی‌نت مدل Fortigate FG-40F', 'image' => 'images/products/fortigate-60f.jpg', 'href' => '#'],
                ['title' => 'یو تی ام کوییک هیل مدل سکورایت ترمیناتور T15', 'image' => 'images/products/quick-heal-t15.jpg', 'href' => '#'],
                ['title' => 'کارت امنیت شبکه صاایران مدل M14552', 'image' => 'images/products/sairan-m14552.jpg', 'href' => '#'],
            ],
        ];
    }
}
