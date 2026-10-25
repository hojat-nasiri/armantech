<?php

namespace App\Support;

/**
 * Content of the product detail page ("Product Single" in Figma), taken from the design.
 *
 * Static sample data so the page can be reviewed without a database. find() returns the full
 * array the view expects; replace it with a query/transformer when the catalogue is available.
 * Model lists are in display order (the design reads right-to-left).
 */
class ProductDetail
{
    public static function find(string $category, string $slug): ?array
    {
        if ($category !== 'ngfw' || $slug !== 'cisco-nexus-fx3') {
            return null;
        }

        $models = ['93180YC-FX3', '93108TC-FX3', '93108TC-FX3P', '9348GC-FX3', '9348GC-FX3PH'];

        return [
            'slug' => $slug,
            'name' => 'Cisco Nexus FX-3',
            'brand' => ['label' => 'برند Cisco', 'value' => 'cisco'],
            'description' => 'سوئیچ‌های Cisco Nexus به شما کمک می‌کنند مرکز داده و شبکه ذخیره‌سازیتان را بهتر و قوی‌تر کنید. این سوئیچ‌ها با استفاده از تراشه‌های اختصاصی سیسکو، سرعت برنامه‌ها را بالا می‌برند، امنیت را بیشتر می‌کنند و به شما امکان می‌دهند همه‌چیز را دقیق‌تر زیر نظر داشته باشید. با رشد کسب‌وکارتان هم مشکلی پیش نمی‌آید، چون می‌توانید بدون دردسر و به‌راحتی زیرساخت را گسترش دهید. کارهای تکراری هم خودکار انجام می‌شود، از همان روز اول راه‌اندازی تا سال‌ها بعد، و برای این کار فقط کافی است از APIها و ابزارهای برنامه‌نویسی آماده استفاده کنید. علاوه بر این، مصرف برق و خنک‌کننده‌ها کمتر است و می‌توانید میزان مصرف انرژی را همان لحظه ببینید؛ نتیجه‌اش هزینه‌ی کمتر و مرکز داده‌ای دوستدار محیط زیست است.',
            'cta' => ['label' => 'مشاوره رایگان درباره این محصول', 'href' => route('consultation.create')],

            // Gallery in display order (right-to-left); "selected" is shown first in the main view.
            'gallery' => [
                ['image' => 'images/product/nexus-lab.jpg', 'alt' => 'ویدئوی معرفی سوئیچ Cisco Nexus FX-3', 'video' => null],
                ['image' => 'images/product/nexus-studio.jpg', 'alt' => 'سوئیچ Cisco Nexus FX-3 با ماژول‌ها و کابل DAC'],
                ['image' => 'images/product/nexus-desk.jpg', 'alt' => 'سوئیچ Cisco Nexus FX-3 همراه با ماژول‌های SFP و کابل شبکه', 'selected' => true],
                ['image' => 'images/product/nexus-rack.jpg', 'alt' => 'سوئیچ Cisco Nexus FX-3 نصب‌شده در رک'],
            ],

            'highlights' => [
                ['label' => 'حداکثر پهنای باند (93180YC-FX3):', 'value' => '3.6 Tbps'],
                ['label' => 'حداکثر نرخ فوروارد:', 'value' => '1.2 Bpps'],
                ['label' => 'ورودی مشترک جدول فوروارد:', 'value' => '2,000,000'],
                ['label' => 'سیستم Buffer:', 'value' => '40 MB'],
                ['label' => 'حافظه سیستم (بسته به مدل):', 'value' => '16/32 GB'],
            ],

            'tabs' => [
                ['id' => 'models', 'label' => 'مدل‌ها، پورت‌ها و کارایی'],
                ['id' => 'hardware', 'label' => 'مشخصات سخت‌افزاری'],
                ['id' => 'specs', 'label' => 'مشخصات فنی محصول'],
                ['id' => 'guide', 'label' => 'راهنمای انتخاب سریع'],
            ],

            'models' => [
                'title' => 'مدل‌ها، پورت‌ها و کارایی',
                'fields' => ['model' => 'مدل', 'downlink' => 'Downlink', 'uplink' => 'Uplink', 'bandwidth' => 'پهنای باند', 'forwarding' => 'نرخ فوروارد'],
                'items' => [
                    ['model' => '93180YC-FX3', 'image' => 'images/product/93180yc-fx3.jpg', 'downlink' => '48 × 1/10/25G SFP28', 'uplink' => '6 × 40/100G QSFP28', 'bandwidth' => '3.6 Tbps', 'forwarding' => '1.2 Bpps'],
                    ['model' => '93108TC-FX3', 'image' => 'images/product/93108tc-fx3.jpg', 'downlink' => '48 × 100M/1/10G BASE-T', 'uplink' => '6 × 40/100G QSFP28', 'bandwidth' => '2.16 Tbps', 'forwarding' => '1.2 Bpps'],
                    ['model' => '93108TC-FX3P', 'image' => 'images/product/93108tc-fx3p.jpg', 'downlink' => '48 × 100M/1/2.5/5/10G BASE-T', 'uplink' => '6 × 40/100G QSFP28', 'bandwidth' => '2.16 Tbps', 'forwarding' => '1.2 Bpps'],
                    ['model' => '9348GC-FX3', 'image' => 'images/product/9348gc-fx3.jpg', 'downlink' => '48 × 10M/100M/1G BASE-T', 'uplink' => '4 × 1/10/25G + 2 × 40/100G', 'bandwidth' => '696 Gbps', 'forwarding' => '>517 Mpps'],
                    ['model' => '9348GC-FX3PH', 'image' => 'images/product/9348gc-fx3ph.jpg', 'downlink' => '40 × 1G + 8 × half-duplex', 'uplink' => '4 × 1/10/25G + 2 × 40/100G', 'bandwidth' => '696 Gbps', 'forwarding' => '>517 Mpps'],
                ],
            ],

            'hardware' => [
                'title' => 'مشخصات سخت‌افزاری',
                'labels' => ['تعداد هسته', 'حافظه RAM', 'حافظه Flash', 'حافظه بافر', 'پورت‌ها', 'منابع تغذیه', 'تعداد فن', 'مصرف برق', 'ولتاژ ورودی'],
                'items' => [
                    ['model' => '93180YC-FX3', 'values' => ['4 cores', '16 GB', '128 GB', '40 MB', '1 × RJ-45', '1 / 1', '4', '325 / 600 W', '100–240 V']],
                    ['model' => '93108TC-FX3', 'values' => ['4 cores', '32 GB', '128 GB', '40 MB', 'RJ-45 + SFP', '1 / 1', '4', '420 / 464 W', '100–240 V']],
                    ['model' => '93108TC-FX3P', 'values' => ['4 cores', '16 GB', '128 GB', '40 MB', 'RJ-45 + SFP', '1 / 1', '4', '360 / 530 W', '100–240 V']],
                    ['model' => '9348GC-FX3', 'values' => ['4 cores', '32 GB', '128 GB', '40 MB', 'RJ-45 + SFP', '1 / 1', '3', '226 / 242 W', '100–240 V']],
                    ['model' => '9348GC-FX3PH', 'values' => ['4 cores', '32 GB', '128 GB', '40 MB', 'RJ-45 + SFP', '1 / 1', '3', '226 / 242 W', '100–240 V']],
                ],
                'airflow' => [
                    'title' => 'جریان هوا و محیط کاری',
                    'items' => [
                        'هر پنج مدل نسخه‌های ورود هوا از سمت پورت و خروج هوا از سمت پورت را پشتیبانی می‌کنند',
                        'دمای کاری: 32–104°F (0–40°C). دمای نگهداری: −40–158°F (−40–70°C)',
                        'رطوبت: ۵ تا ۹۵٪ بدون میعان. ارتفاع: 0–13,123 ft (0–4,000 m)',
                    ],
                ],
            ],

            // "مشخصات فنی محصول": rich content blocks rendered in order.
            'specs' => [
                [
                    'title' => 'روندهای مراکز داده',
                    'intro' => 'سیسکو پلتفرم Nexus 9000 را برای پاسخ به سه روندی طراحی کرده که مراکز داده را متحول می‌کنند. پیش‌بینی می‌شود حجم داده‌های جهانی تا سال ۲۰۲۵ از حدود ۳۳ به ۱۷۵ زتابایت برسد. طبق برآورد Gartner، حدود ۷۰٪ کارهای شبکه در مراکز داده هنوز به‌صورت دستی انجام می‌شود، و همین شکاف دلیل تأکید این پلتفرم بر خودکارسازی است.',
                    'table' => [
                        'mobile' => 'rows',
                        'columns' => [['label' => 'روند', 'width' => 250], ['label' => 'پاسخ Nexus 9000', 'width' => 300], ['label' => 'قابلیت‌های کلیدی', 'width' => 562]],
                        'rows' => [
                            ['کاربردهای جدید', 'مقیاس و کارایی', 'سوئیچینگ 400/800 گیگابیت با پورت‌های چندسرعته، خودکارسازی برای استفاده بهینه از ظرفیت، و buffering هوشمند که زمان تکمیل برنامه‌ها را تا حدود ۵۰٪ سریع‌تر می‌کند.'],
                            ['ابزار ارتباطی', 'اتصال چند ابری و مدیریت ساده‌تر', 'Cisco ACI و Cloud Scale ASIC محیط داخلی، لبه (edge) و ابر را به هم وصل می‌کنند و Cisco Nexus Dashboard پیکربندی، مقیاس‌دهی و پایش را متمرکز می‌کند.'],
                            ['شبکه مبتنی بر هدف (IBN)', 'خودکارسازی', 'NX-OS، سیستم‌عامل باز و قابل برنامه‌ریزی، یک بستر SDN فراهم می‌کند و اهداف کسب‌وکار را به پیکربندی خودکار تبدیل می‌کند.'],
                        ],
                    ],
                    'note' => 'آماده برای AI/ML: فراتر از این سه روند، پلتفرم مخصوص بارهای کاری هوش مصنوعی و یادگیری ماشین ساخته شده و تأخیر پایین، مدیریت پیشرفته ازدحام (PFC, ECN)، buffering هوشمند و telemetry جریانی را که این شبکه‌ها نیاز دارند فراهم می‌کند.',
                ],
                [
                    'title' => 'قابلیت‌های تکمیلی مرکز داده',
                    'compact' => true,
                    'table' => [
                        'columns' => [['label' => 'دسته', 'width' => 250], ['label' => 'خلاصه', 'width' => 862]],
                        'rows' => [
                            ['امنیت و دید شبکه', 'رمزنگاری MACsec IEEE 802.1ae روی همه پورت‌ها با line rate، به‌علاوه telemetry جریانی و تحلیل پیشرفته برای دید بهتر به شبکه.'],
                            ['قابلیت برنامه‌ریزی', 'NX-OS از مدل‌های بومی gNMI، NETCONF، RESTCONF، YANG/OpenConfig و telemetry مبتنی بر مدل پشتیبانی می‌کند.'],
                            ['خودکارسازی و عملیات', 'POAP، یکپارچگی با Ansible، REST API و Cisco Nexus Dashboard راه‌اندازی، مدیریت و عملیات را خودکار می‌کنند.'],
                        ],
                    ],
                ],
                [
                    'title' => 'معماری پلتفرم و حالت‌های کاری',
                    'intro' => 'سری N9300-FX3 بر پایه فناوری Cisco Cloud Scale ساخته شده و نسل سوئیچ‌های دسترسی با کارایی بالا برای معماری‌های spine/leaf و فابریک‌های 400G است، با پیکربندی‌های انعطاف‌پذیر مسی و فیبر.',
                    'table' => [
                        'columns' => [['label' => 'حالت / پلتفرم', 'width' => 250], ['label' => 'توضیحات', 'width' => 862]],
                        'rows' => [
                            ['Cisco ACI', 'معماری مبتنی بر هدف با خودکارسازی متمرکز و پروفایل‌های برنامه مبتنی بر سیاست؛ از فابریک‌های مقیاس‌پذیر و مقاوم پشتیبانی می‌کند.'],
                            ['Cisco NX-OS', 'سیستم‌عامل قابل برنامه‌ریزی برای پیکربندی و مدیریت؛ از ابزارهای DevOps و خودکارسازی شبکه پشتیبانی می‌کند.'],
                            ['Cisco Nexus Hyperfabric', 'مدل عملیاتی مدیریت‌شده در ابر، روی برخی سوئیچ‌های N9300-FX3؛ راه‌اندازی و مدیریت فابریک شبکه را ساده می‌کند.'],
                        ],
                    ],
                    'lists' => [
                        [
                            'title' => 'معماری پلتفرم و حالت‌های کاری',
                            'items' => [
                                'Cisco ACI و فابریک‌های استاندارد VXLAN EVPN، از جمله multisite سلسله‌مراتبی',
                                'سوئیچینگ Layer-2 و مسیریابی Layer-3 unicast and multicast برای IPv4/IPv6',
                                'پروتکل‌های مسیریابی: PIM-SM، SSM، RIPv2، EIGRP، IS-IS، OSPF، BGP و MSDP',
                                'Segment Routing (SR/SRv6) برای مهندسی ترافیک و فوروارد MPLS بدون نیاز به RSVP-TE',
                                'معماری‌های سه‌لایه BGP برای فابریک‌های IPv6 افقی و بدون بلاکینگ',
                                'پشتیبانی از Cisco IP Fabric for Media و Cisco Nexus Dashboard Data Broker',
                            ],
                        ],
                        [
                            'title' => 'قابلیت برنامه‌ریزی و خودکارسازی',
                            'items' => [
                                'Power On Auto Provisioning (POAP) برای راه‌اندازی day-0',
                                'یکپارچگی با Ansible و پشتیبانی گسترده از مدل‌های YANG / OpenConfig',
                                'رابط‌های NETCONF، RESTCONF و gNMI',
                                'تعامل با REST API از طریق Data Management Engine (DME)',
                                'telemetry مبتنی بر مدل برای مشاهده‌پذیری شبکه',
                                'میزبانی برنامه‌های شخص ثالث از طریق Cisco Application Framework (CAF)',
                            ],
                        ],
                    ],
                ],
                [
                    'title' => 'شبکه AI/ML، امنیت و دسترس‌پذیری بالا',
                    'table' => [
                        'columns' => [['label' => 'قابلیت', 'width' => 250], ['label' => 'عملکرد / اهمیت', 'width' => 862]],
                        'rows' => [
                            ['PFC (کنترل جریان اولویت‌دار)', 'جریان‌های اترنت را با فریم‌های pause مدیریت می‌کند تا از افت فریم در مسیرهای حساس به از دست رفتن بسته جلوگیری شود.'],
                            ['ECN (اعلان صریح ازدحام)', 'به‌جای دور انداختن بسته‌های دچار ازدحام، آن‌ها را علامت‌گذاری می‌کند؛ آمار ECN قابل پیگیری است.'],
                            ['RoCE + DCB', 'از RDMA بدون افت (lossless) روی اترنت همراه با ETS و DCBX پشتیبانی می‌کند.'],
                            ['WRED', 'تکنیک پیشگیری از ازدحام که ازدحام را تشخیص می‌دهد و با علامت‌گذاری جریان‌ها واکنش نشان می‌دهد.'],
                            ['مدیریت هوشمند buffer', 'جریان‌های کوتاه‌مدت («mice») و بلندمدت («elephant») را تشخیص می‌دهد و رفتار صف‌بندی متفاوتی برای هر کدام اعمال می‌کند.'],
                            ['AFD + ETRAP', 'با شمارش بایت جریان‌های ورودی و یک آستانه قابل تنظیم، جریان‌های elephant را شناسایی می‌کند.'],
                            ['DPP', 'جریان‌های mice و elephant را در صف‌های جداگانه قرار می‌دهد تا فضای buffer مستقل مدیریت شود.'],
                        ],
                    ],
                    'lists' => [
                        [
                            'title' => 'دسترس‌پذیری بالا و فوروارد مقاوم',
                            'items' => [
                                'Virtual Port-Channel (vPC) چندمسیری Layer-2 فراهم می‌کند و می‌تواند وابستگی به Spanning Tree Protocol را حذف کند',
                                'ECMP ۶۴-مسیره ذکر شده، اما جدول مقیاس‌پذیری سخت‌افزار حداکثر ۱۲۸ مسیر را نشان می‌دهد',
                                'ISSU امکان ارتقای نرم‌افزار را در حالی که سوئیچ همچنان ترافیک را فوروارد می‌کند فراهم می‌کند',
                                'SMU برای رفع هدفمند باگ‌های مشخص است',
                                'منبع تغذیه و فن‌های قابل تعویض در حین کار (hot-swap) با افزونگی N+1',
                            ],
                        ],
                    ],
                ],
                [
                    'title' => 'کارایی و مقیاس‌پذیری',
                    'table' => [
                        'columns' => [['label' => 'مورد', 'width' => 565], ['label' => 'حداکثر / مقدار پشتیبانی‌شده', 'width' => 547]],
                        'align' => [null, 'center'],
                        'rows' => [
                            ['مسیرهای IPv4 LPM / هاست', '1,792,000'],
                            ['مسیرهای IPv6 LPM', '896,000'],
                            ['ورودی‌های هاست IPv6', '1,792,000'],
                            ['ورودی‌های آدرس MAC', '512,000'],
                            ['مسیرهای multicast', '128,000'],
                            ['گروه‌های IGMP snooping', '32,000'],
                            ['Nexus 2000 FEX به‌ازای هر سوئیچ', ['text' => '16', 'note' => 1, 'after' => '(فقط 93180YC-FX3 و 93108TC-FX3P)']],
                            ['ورودی‌های ACL – تک‌اسلایس', '5,000 ingress / 2,000 egress'],
                            ['VLAN', ['text' => '40,963', 'note' => 2]],
                            ['نمونه‌های VRF', '16,000'],
                            ['مسیرهای ECMP', '128-way'],
                            ['پورت‌چنل / لینک در هر پورت‌چنل', '512 / 32'],
                            ['نشست‌های فعال SPAN', '4'],
                            ['گروه‌های HSRP / RPVST VLANs', '490 / 3,967'],
                            ['نمونه‌های MST / ورودی‌های NAT', '64 / 1,023'],
                            ['جدول جریان Nexus Dashboard Insights', '64,000'],
                            ['صف‌ها', '8'],
                        ],
                    ],
                    'notes' => [
                        1 => 'مقدار FEX طبق Verified Scalability',
                        2 => 'تعداد 27 VLAN رزرو است. برای مقادیر تأییدشده به Verified Scalability Guide مراجعه کنید.',
                    ],
                    'subtables' => [
                        [
                            'title' => 'قابلیت اطمینان (MTBF)',
                            'columns' => [['label' => 'مدل', 'width' => 565], ['label' => 'MTBF', 'width' => 547]],
                            'align' => ['center', 'center'],
                            'rows' => [
                                ['93180YC-FX3', '303,190 ساعت'],
                                ['93108TC-FX3', '315,600 ساعت'],
                                ['93108TC-FX3P', '302,360 ساعت'],
                                ['9348GC-FX3', '329,090 ساعت'],
                                ['9348GC-FX3PH', '280,830 ساعت'],
                            ],
                        ],
                        [
                            'title' => 'حداقل نسخه‌های نرم‌افزار',
                            'columns' => [['label' => 'مدل', 'width' => 278], ['label' => 'حداقل ACI', 'width' => 278], ['label' => 'حداقل NX-OS', 'width' => 278], ['label' => 'حداقل Hyperfabric', 'width' => 278]],
                            'align' => ['center', 'center', 'center', 'center'],
                            'rows' => [
                                ['93180YC-FX3', 'ACI-15.1.3', 'NXOS-9.3.7', 'Hyperfabric 26-03'],
                                ['93108TC-FX3', 'ACI-16.0.5', 'NXOS-10.4.2', 'Hyperfabric 26-03'],
                                ['93108TC-FX3P', 'ACI-15.1.3', 'NXOS-9.3.5', 'پشتیبانی نمی‌شود'],
                                ['9348GC-FX3', 'ACI-16.0.5', 'NXOS-10.4.1', 'پشتیبانی نمی‌شود'],
                                ['9348GC-FX3PH', 'پشتیبانی نمی‌شود', 'NXOS-10.4.1', 'پشتیبانی نمی‌شود'],
                            ],
                        ],
                    ],
                ],
            ],

            'poe' => [
                'title' => 'توان و PoE',
                'columns' => ['model' => 'مدل دستگاه', 'psu' => 'پیکربندی منبع تغذیه', 'power' => 'توان PoE', 'ports' => 'پورت‌ها'],
                'devices' => [
                    [
                        'model' => '93108TC-FX3P',
                        'image' => 'images/product/93108tc-fx3p.jpg',
                        'rows' => [
                            ['psu' => '2 × 1900 W', 'redundancy' => 'بدون افزونگی', 'power' => '1,920 W', 'ports' => '48 / 48 / 32', 'standard' => 'UPoE'],
                            ['psu' => '2 × 1900 W', 'redundancy' => 'با افزونگی', 'power' => '1,300 W', 'ports' => '48 / 43 / 21', 'standard' => 'UPoE'],
                            ['psu' => '2 × 1100 W', 'redundancy' => 'بدون افزونگی', 'power' => '1,600 W', 'ports' => '48 / 48 / 26', 'standard' => 'UPoE'],
                            ['psu' => '2 × 1100 W', 'redundancy' => 'با افزونگی', 'power' => '500 W', 'ports' => '32 / 16 / 8', 'standard' => 'UPoE'],
                        ],
                    ],
                    [
                        'model' => '9348GC-FX3PH',
                        'image' => 'images/product/9348gc-fx3ph.jpg',
                        'rows' => [
                            ['psu' => '2 × 1900 W', 'redundancy' => 'بدون افزونگی', 'power' => '3,000 W', 'ports' => '48 / 48 / 48', 'standard' => 'PoE++'],
                            ['psu' => '2 × 1900 W', 'redundancy' => 'با افزونگی', 'power' => '1,450 W', 'ports' => '48 / 43 / 24', 'standard' => 'PoE++'],
                            ['psu' => '2 × 1100 W', 'redundancy' => 'بدون افزونگی', 'power' => '1,600 W', 'ports' => '48 / 48 / 26', 'standard' => 'UPoE'],
                            ['psu' => '2 × 1100 W', 'redundancy' => 'با افزونگی', 'power' => '-', 'ports' => '-', 'standard' => null],
                        ],
                    ],
                ],
            ],

            'license' => [
                [
                    'title' => 'لایسنس نرم‌افزار',
                    'items' => [
                        'نرم‌افزار پیش‌فرض N9000 شامل قابلیت‌های جامع امنیتی و مدیریتی Layer-2 است.',
                        'برای مسیریابی Layer-3 unicast and multicast و Cisco Nexus Data Broker لایسنس اضافی لازم است.',
                        'لایسنس اشتراکی و دائمی هر دو موجود است. Nexus Dashboard همراه همه لایسنس‌های سطح‌بندی‌شده N9000 ارائه می‌شود.',
                        'Fabric Controller معادل Orchestrator، DCN Essentials معادل DCN Advantage و Insights معادل DCN Premier / Day 2 Ops است.',
                    ],
                ],
                [
                    'title' => 'انطباق و محیط‌زیست',
                    'items' => [
                        'دارای نشان CE و طیفی از استانداردهای ایمنی و EMC، از جمله استانداردهای مرتبط با NEBS.',
                        'مطابق RoHS-6، با استثناهایی که در دیتاشیت برای ساچمه‌های BGA سربی و کانکتورهای press-fit سربی ذکر شده.',
                    ],
                ],
            ],

            // Quick selection guide: each need points at the model that fits it (from the specs above).
            'guide' => [
                'title' => 'راهنمای انتخاب سریع',
                'text' => 'با انتخاب نیازمندی خود، مدل مناسب خود را مشاهده کنید:',
                'placeholder' => 'انتخاب نیازمندی ...',
                'options' => [
                    ['label' => 'بیشترین پهنای باند / دسترسی متراکم SFP28', 'model' => '93180YC-FX3'],
                    ['label' => 'دسترسی مسی 10GBASE-T', 'model' => '93108TC-FX3'],
                    ['label' => 'دسترسی مسی چندسرعته با UPoE', 'model' => '93108TC-FX3P'],
                    ['label' => 'دسترسی 1G مسی با هزینه کمتر', 'model' => '9348GC-FX3'],
                    ['label' => 'دسترسی 1G با PoE++ (تا 90 وات)', 'model' => '9348GC-FX3PH'],
                ],
            ],

            'modelNames' => $models,
        ];
    }
}
