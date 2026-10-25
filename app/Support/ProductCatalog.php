<?php

namespace App\Support;

/**
 * Product categories, their filters and sample products for the product-category page.
 *
 * This is static sample content taken from the Figma design so the page can be built and reviewed
 * without a database. Replace category(), filters() and products() with real queries when the
 * catalogue is available; the controller and views only rely on the array shapes below.
 */
class ProductCatalog
{
    /**
     * @return array{slug: string, title: string, breadcrumb: string, description: string, cta: array{label: string, href: string}}|null
     */
    public static function category(string $slug): ?array
    {
        $categories = [
            'ngfw' => [
                'slug' => 'ngfw',
                'title' => 'Next Generation Firewall (NGFW)',
                'breadcrumb' => 'Next Generation Firewall (NGFW)',
                'description' => 'فایروال‌های نسل جدید (Next Generation Firewall - NGFW) نسل پیشرفته‌ای از راهکارهای امنیت شبکه هستند که فراتر از قابلیت‌های فایروال‌های سنتی عمل می‌کنند. این محصولات با بهره‌گیری از قابلیت‌هایی مانند Deep Packet Inspection (DPI)، Application Awareness & Control، Intrusion Prevention System (IPS)، SSL/TLS Inspection، Threat Intelligence و User Identity Integration، امکان شناسایی و مسدودسازی تهدیدات پیچیده، بدافزارها، حملات روز صفر (Zero-Day) و ترافیک مخرب را در لحظه فراهم می‌کنند. فایروال‌های NGFW با ارائه دید کامل نسبت به کاربران، برنامه‌ها و ترافیک شبکه، ضمن حفظ عملکرد و پایداری زیرساخت، امنیت سازمان را در برابر تهدیدات سایبری مدرن به‌صورت هوشمند و یکپارچه تضمین می‌کنند.',
                'cta' => ['label' => 'دریافت مشاوره رایگان', 'href' => route('consultation.create')],
            ],
        ];

        return $categories[$slug] ?? null;
    }

    /**
     * Filter groups shown in the sidebar (desktop) / filter panel (tablet & mobile).
     * "default" marks the options that are checked when the page is opened without a filter query,
     * matching the state drawn in the design.
     *
     * @return array<int, array{key: string, title: string, all?: string, options: array<int, array{value: string, label: string, default?: bool}>}>
     */
    public static function filters(): array
    {
        return [
            [
                'key' => 'brand',
                'title' => 'برند',
                'all' => 'همه برندها',
                'options' => [
                    ['value' => 'paloalto', 'label' => 'Palo Alto Networks'],
                    ['value' => 'cisco', 'label' => 'Cisco'],
                    ['value' => 'fortinet', 'label' => 'Fortinet'],
                    ['value' => 'checkpoint', 'label' => 'Check Point'],
                    ['value' => 'juniper', 'label' => 'Juniper'],
                    ['value' => 'sophos', 'label' => 'Sophos'],
                ],
            ],
            [
                'key' => 'sensor',
                'title' => 'نوع سنسور',
                'options' => [
                    ['value' => 'ultrasonic', 'label' => 'سنسور آلتراسونیک'],
                    ['value' => 'motion', 'label' => 'سنسور حرکتی'],
                    ['value' => 'temperature', 'label' => 'سنسور دمایی'],
                    ['value' => 'smoke', 'label' => 'سنسور دود'],
                    ['value' => 'glass-break', 'label' => 'سنسور شکست شیشه'],
                    ['value' => 'gas', 'label' => 'سنسور گاز', 'default' => true],
                ],
            ],
            [
                'key' => 'feature',
                'title' => 'ویژگی‌های دزدگیر اماکن',
                'options' => [
                    ['value' => 'gsm', 'label' => 'اتصال GSM-2G'],
                    ['value' => 'lte', 'label' => 'اتصال LTE-4G', 'default' => true],
                    ['value' => 'wired', 'label' => 'اتصال باسیم'],
                    ['value' => 'internet', 'label' => 'اتصال به اینترنت'],
                    ['value' => 'phone', 'label' => 'اتصال به تلفن'],
                    ['value' => 'wireless', 'label' => 'اتصال بی‌سیم', 'default' => true],
                ],
            ],
        ];
    }

    /**
     * Products of a category, in display order (the design reads right-to-left, top-to-bottom).
     *
     * @return array<int, array{title: string, image: string, brand: string, href: string}>
     */
    public static function products(string $category): array
    {
        if ($category !== 'ngfw') {
            return [];
        }

        $items = [
            // The 16 products drawn in the design.
            ['فایروال فورتی‌نت مدل FG-60F', 'fortigate-60f', 'fortinet'],
            ['فایروال فورتی‌نت مدل Fortigate FG-40F', 'fortigate-60f', 'fortinet'],
            ['یو تی ام کوییک هیل مدل سکورایت ترمیناتور T15', 'quick-heal-t15', 'quickheal'],
            ['کارت امنیت شبکه صاایران مدل M14552', 'sairan-m14552', 'sairan'],
            ['یو تی ام سایبروم مدل CR50iNG', 'cyberoam-cr50ing', 'sophos'],
            ['فایروال سیسکو مدل FPR2110-NGFW-K9', 'cisco-fpr2110', 'cisco'],
            ['یو تی ام فورتی نت مدل Fortigate 100F', 'fortigate-100f', 'fortinet'],
            ['یو تی ام سایبروم مدل CR35iNG', 'cyberoam-cr35ing', 'sophos'],
            ['فایروال میکروتیک مدل CCR1036-12G-4S', 'paloalto-pa220', 'mikrotik'],
            ['یو تی ام سیسکو مدل Firepower 1000', 'cisco-firepower-1000', 'cisco'],
            ['فایروال چک‌پوینت مدل 3200', 'checkpoint-3200', 'checkpoint'],
            ['فایروال پاندا مدل PandaWall XG-100', 'fortinet-xg100', 'pandawall'],
            ['فایروال دی لینک مدل DFL-860', 'dlink-dfl860', 'dlink'],
            ['یو تی ام پاندا مدل PandaWall M100', 'cisco-firepower-1000', 'pandawall'],
            ['فایروال آروبا مدل 7200', 'aruba-7200', 'aruba'],
            ['فایروال سیسکو مدل FPR2110-XD', 'cisco-fpr2110-xd', 'cisco'],
            // Extra sample items so "نمایش بیشتر" (load more) has a second page to show.
            ['فایروال پالو آلتو مدل PA-220', 'paloalto-pa220', 'paloalto'],
            ['فایروال فورتی‌نت مدل FG-80F', 'fortigate-60f', 'fortinet'],
            ['یو تی ام فورتی نت مدل Fortigate 200F', 'fortigate-100f', 'fortinet'],
            ['یو تی ام سیسکو مدل Firepower 1120', 'cisco-firepower-1000', 'cisco'],
            ['یو تی ام سایبروم مدل CR25iNG', 'cyberoam-cr35ing', 'sophos'],
            ['فایروال چک‌پوینت مدل 3600', 'checkpoint-3200', 'checkpoint'],
            ['فایروال سیسکو مدل FPR2130', 'cisco-fpr2110', 'cisco'],
            ['یو تی ام سایبروم مدل CR100iNG', 'cyberoam-cr50ing', 'sophos'],
        ];

        return array_map(fn (array $item) => [
            'title' => $item[0],
            'image' => 'images/products/'.$item[1].'.jpg',
            'brand' => $item[2],
            'href' => '#',
        ], $items);
    }
}
