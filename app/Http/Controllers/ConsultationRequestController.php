<?php

namespace App\Http\Controllers;

use App\Support\SiteContent;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class ConsultationRequestController extends Controller
{
    public function create(Request $request): View
    {
        $page = SiteContent::consultationPage();

        // Allow deep links such as /consultation?product=checkpoint-3200 to preselect a product.
        $preselected = $request->query('product');
        $known = array_merge(...array_map('array_keys', array_values($page['products'])));

        return view('pages.consultation', [
            'page' => $page,
            'preselected' => in_array($preselected, $known, true) ? $preselected : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $page = SiteContent::consultationPage();
        $products = array_merge(...array_map('array_keys', array_values($page['products'])));

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^[0-9۰-۹+\-\s()]{7,20}$/u'],
            'email' => ['nullable', 'email', 'max:160'],
            'company' => ['nullable', 'string', 'max:160'],
            'product_type' => ['required', Rule::in(array_keys($page['productTypes']))],
            'product' => ['nullable', Rule::in($products)],
            'message' => ['nullable', 'string', 'max:2000'],
        ], [
            'name.required' => 'لطفاً نام و نام‌خانوادگی خود را وارد کنید.',
            'phone.required' => 'لطفاً شماره تماس خود را وارد کنید.',
            'phone.regex' => 'شماره تماس معتبر نیست.',
            'email.email' => 'آدرس ایمیل معتبر نیست.',
            'product_type.required' => 'لطفاً نوع محصول را انتخاب کنید.',
            'product_type.in' => 'نوع محصول معتبر نیست.',
            'product.in' => 'محصول انتخاب‌شده معتبر نیست.',
            'message.max' => 'متن درخواست حداکثر می‌تواند ۲۰۰۰ کاراکتر باشد.',
        ]);

        // No database yet: keep a record in the application log so requests are not lost.
        // Replace with a model / notification (e.g. mail to the sales team) when available.
        Log::info('Consultation request received', $data);

        return redirect()
            ->route('consultation.create')
            ->with('consultation_sent', true);
    }
}
