# Arman Tech — Frontend (Laravel + Blade)

پیاده‌سازی صفحه اصلی وب‌سایت «آرمان تک» بر اساس فایل Figma پروژه (Large Desktop، Small Desktop، Tablet، Mobile، مگامنوها و منوی کشویی موبایل) با Laravel و Blade، بدون وابستگی به Node یا build step.

## راه‌اندازی

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

سپس `http://127.0.0.1:8000` را باز کنید. پروژه به دیتابیس نیاز ندارد (session و cache روی file هستند).

## صفحه‌ها

| آدرس | صفحه |
| --- | --- |
| `/` | صفحه اصلی |
| `/about` | درباره آرمان تک (معرفی، چشم‌انداز و مأموریت، حوزه‌های تخصصی آکاردئونی، خدمات، مزیت‌ها، صنایع، تیم، گواهینامه‌ها و تعهد ما) |
| `/blog` | مقالات: جستجوی زنده، مقالات برگزیده، فیلتر دسته‌بندی و «نمایش بیشتر»؛ `?category=security`، `?q=امنیت` و `?page=2` بدون JS هم کار می‌کنند |
| `/blog/stable-network` | صفحه مقاله (شبکه پایدار یعنی چه؟) با فهرست مطالب، بنر مشاوره و محصولات مرتبط |
| `/customers` | مشتریان (دیوار لوگوها و بنر مشاوره) |
| `/consultation` | ثبت درخواست مشاوره خرید محصول (فرم با اعتبارسنجی سمت سرور)؛ `?product=checkpoint-3200` محصول را از پیش انتخاب می‌کند |
| `/products/ngfw` | دسته‌بندی محصولات (Next Generation Firewall) با فیلتر و «نمایش بیشتر» |
| `/products/ngfw/cisco-nexus-fx3` | صفحه محصول (Cisco Nexus FX-3) با گالری، تب‌های چسبان، جدول‌های مشخصات و راهنمای انتخاب |

## ساختار

| مسیر | توضیح |
| --- | --- |
| `app/Support/SiteContent.php` | تمام متن‌ها، لینک‌ها، منوها و داده‌های صفحه (یک‌جا، برای جایگزینی آسان با دیتابیس/CMS) |
| `app/Support/Icons.php` + `resources/icons/*.txt` | آیکن‌های Outline استخراج‌شده از Figma (مسیرهای SVG) |
| `app/Http/Controllers/HomeController.php` | کنترلر صفحه اصلی |
| `resources/views/layouts/app.blade.php` | لِی‌اوت اصلی (RTL، فونت‌ها، CSS/JS) |
| `resources/views/partials/header.blade.php` | هدر، منوی ناوبری، مگامنوها و انتخاب زبان |
| `resources/views/partials/drawer.blade.php` | منوی کشویی تبلت/موبایل با آکاردئون و زیرمنوی محصولات |
| `resources/views/partials/footer.blade.php` | CTA پایانی و فوتر (در تبلت/موبایل آکاردئونی) |
| `resources/views/partials/home/*.blade.php` | بخش‌های صفحه اصلی: hero، about، solutions، banner، why، customers، blog |
| `resources/views/components/` | کامپوننت‌های `x-icon`، `x-section-heading`، `x-slider-arrow` |
| `public/css/app.css` | استایل‌ها با design tokenهای Figma (رنگ، سایه، فاصله‌ها) |
| `public/js/app.js` | تعاملات: مگامنو، dropdown زبان، drawer، آکاردئون‌ها، اسلایدر مشتریان (Vanilla JS) |
| `public/images/` | تصاویر export‌شده از Figma |
| `app/Support/ProductCatalog.php` | داده نمونه صفحه دسته‌بندی: توضیح دسته، گروه‌های فیلتر و محصولات |
| `app/Http/Controllers/ProductCategoryController.php` | اعمال فیلترها (از query string) و صفحه‌بندی «نمایش بیشتر» |
| `resources/views/pages/product-category.blade.php` + `partials/catalog/` | صفحه دسته‌بندی، کارت محصول و فیلترها (از همان layout، هدر و فوتر استفاده می‌کند) |
| `public/css/catalog.css` · `public/js/catalog.js` | استایل و رفتار مخصوص صفحه دسته‌بندی (فقط در همین صفحه بارگذاری می‌شوند) |
| `app/Support/ProductDetail.php` · `ProductController` | داده نمونه صفحه محصول (گالری، ویژگی‌ها، مدل‌ها، مشخصات، جدول‌ها، PoE، لایسنس، راهنمای انتخاب) |
| `resources/views/pages/product.blade.php` + `partials/product/` | صفحه محصول؛ جدول‌ها با یک partial مشترک ساخته می‌شوند و در موبایل به کارت تبدیل می‌شوند |
| `public/css/product.css` · `public/js/product.js` | استایل و رفتار صفحه محصول (گالری، اسکرول تب‌ها، راهنمای انتخاب) |
| `resources/views/components/breadcrumb.blade.php` | مسیر صفحه (breadcrumb) مشترک بین صفحه دسته‌بندی و محصول |
| `resources/views/components/cta-banner.blade.php` | بنر تیره مشاوره؛ در صفحه اصلی و صفحه مشتریان استفاده می‌شود |
| `resources/views/pages/customers.blade.php` · `public/css/customers.css` | صفحه مشتریان؛ محتوا در `SiteContent::customersPage()` |
| `ConsultationRequestController` · `resources/views/pages/consultation.blade.php` + `partials/consultation/` | فرم درخواست مشاوره؛ محتوا و فهرست محصولات در `SiteContent::consultationPage()` |
| `public/css/consultation.css` · `public/js/consultation.js` | فیلدهای با برچسب شناور، کارت‌های رادیویی، فهرست کشویی محصولات (قابل استفاده با کیبورد؛ بدون JS همان select معمولی کار می‌کند) |
| `AboutController` · `resources/views/pages/about.blade.php` + `partials/about/` | صفحه درباره ما؛ هر بخش یک partial است و محتوا در `SiteContent::aboutPage()` قرار دارد |
| `public/css/about.css` | استایل صفحه درباره ما؛ آکاردئون حوزه‌های تخصصی از همان `initAccordions` در `app.js` استفاده می‌کند (در هر لحظه یک مورد باز است) |
| `resources/views/components/grid-sep.blade.php` | خط جداکننده با نشانه‌های «+» روی خطوط راهنمای پس‌زمینه (جدول مزیت‌های رقابتی) |
| `app/Support/Blog.php` · `BlogController` | داده نمونه مقالات (دسته‌ها، فهرست، متن مقاله)، جستجو و فیلتر سمت سرور |
| `resources/views/pages/blog.blade.php` · `blog-post.blade.php` + `partials/blog/` | صفحه مقالات و صفحه مقاله |
| `public/css/blog.css` · `public/js/blog.js` | جستجوی زنده (dropdown روی صفحه تیره؛ در موبایل تمام‌صفحه)، تغییر دسته‌بندی و «نمایش بیشتر» بدون بارگذاری کامل صفحه |
| `public/css/blog-post.css` · `public/js/blog-post.js` | فهرست مطالب چسبان در دسکتاپ، دکمه شناور فهرست مطالب در تبلت/موبایل و اسلایدر محصولات مرتبط |

## نقاط شکست (Breakpoints)

| فریم Figma | عرض |
| --- | --- |
| Large Desktop (1440) | ≥ 1280px |
| Small Desktop (1024) | 1024–1279px |
| Tablet (768) | 768–1023px |
| Mobile (375) | < 768px |

## فونت

طراحی با فونت **Yekan Bakh** انجام شده که فونتی تجاری است و در این مخزن قرار نگرفته. فایل‌های لایسنس‌دار را در `public/fonts/yekan-bakh/` قرار دهید و خطوط `url(...)` مربوط را در `public/css/fonts.css` از حالت کامنت خارج کنید. تا آن زمان، اگر Yekan Bakh روی سیستم کاربر نصب باشد استفاده می‌شود و در غیر این صورت فونت آزاد **Vazirmatn** (OFL) جایگزین است؛ به همین دلیل ممکن است شکست خطوط متن‌ها کمی با Figma متفاوت باشد.

## نکات

- تصاویر مقالات بدون متن روی تصویر export شده‌اند و عنوان‌ها به‌صورت متن HTML روی آن‌ها قرار گرفته‌اند.
- محتوا ثابت و در `SiteContent` تعریف شده است؛ لینک‌های داخلی که صفحه‌شان هنوز وجود ندارد `#` هستند.
- انیمیشن‌ها به `prefers-reduced-motion` احترام می‌گذارند و تمام منوها با کیبورد (Tab / Escape) قابل استفاده‌اند.
- صفحه دسته‌بندی: ۱۶ محصول طراحی به‌علاوه ۸ محصول نمونه دیگر در `ProductCatalog` تعریف شده‌اند تا «نمایش بیشتر» قابل آزمایش باشد. فیلتر برند روی داده نمونه اعمال می‌شود. گروه‌های دیگر فیلتر (نوع سنسور، ویژگی‌ها) در query string ذخیره می‌شوند، ولی تا وقتی محصولات این ویژگی‌ها را نداشته باشند روی نتیجه اثری ندارند.
- در صفحه اول دسته‌بندی، مثل طراحی، فقط ۱۶ / ۱۵ / ۱۶ / ۱۳ محصول (دسکتاپ بزرگ / دسکتاپ کوچک / تبلت / موبایل) نمایش داده می‌شود و «نمایش بیشتر» بقیه را نشان می‌دهد یا صفحه بعد را بارگذاری می‌کند.
- صفحه محصول: در دسکتاپ هدر ثابت می‌ماند و نوار تب‌ها زیر آن می‌چسبد (مطابق فریم دوم Large Desktop)؛ تب فعال با اسکرول صفحه عوض می‌شود. تصویر چهارم گالری در طراحی دکمه پخش دارد؛ با دادن آدرس ویدئو به کلید `video` در `ProductDetail` ویدئو در همان قاب پخش می‌شود.
- فرم مشاوره: چون پروژه دیتابیس ندارد، درخواست‌های معتبر فعلاً در لاگ برنامه (`storage/logs/laravel.log`) ثبت می‌شوند؛ برای ذخیره یا ارسال ایمیل، متد `store` در `ConsultationRequestController` را تکمیل کنید. ارسال فرم با `throttle:10,1` محدود شده است.
- مقالات: فقط مقاله «شبکه پایدار یعنی چه؟» صفحه کامل دارد؛ لینک بقیه مقاله‌ها تا اضافه شدن متنشان `#` است. جستجو روی عنوان، خلاصه و دسته‌بندی انجام می‌شود و «ی/ک» عربی و نیم‌فاصله را یکسان در نظر می‌گیرد.
