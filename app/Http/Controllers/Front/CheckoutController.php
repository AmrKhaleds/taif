<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\CountryPricing;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        // الحصول على أسعار الدول
        $countryPricings = CountryPricing::all();

        return view('front.checkout', compact('countryPricings'));
    }

    public function getCountryPrice(Request $request)
    {
        $countryCode = $request->input('country');
        $country = CountryPricing::getCountryByCode($countryCode);

        if ($country) {
            return response()->json([
                'success' => true,
                'price' => $country->price,
                'currency' => 'دينار'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Country not found'
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'fullName' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'paymentMethod' => 'required|in:cod,click,cash',
            'country' => 'required|string',
            'state' => 'nullable|string|max:255',
            'address' => 'required|string|max:500',
        ], [
            'fullName.required' => 'الاسم الكامل مطلوب',
            'phone.required' => 'رقم الهاتف مطلوب',
            'email.required' => 'البريد الإلكتروني مطلوب',
            'email.email' => 'البريد الإلكتروني غير صحيح',
            'paymentMethod.required' => 'طريقة الدفع مطلوبة',
            'paymentMethod.in' => 'طريقة الدفع غير صحيحة',
            'country.required' => 'الدولة مطلوبة',
            'address.required' => 'العنوان مطلوب'
        ]);

        try {
            DB::beginTransaction();

            // الحصول على تسعير الدولة
            $countryPricing = CountryPricing::getCountryByCode($request->country);

            if (!$countryPricing) {
                return back()->with('error', 'الدولة المحددة غير متاحة');
            }

            // تحويل طريقة الدفع
            $paymentMethod = $request->paymentMethod === 'cash' ? 'cod' : $request->paymentMethod;

            // إنشاء الطلب
            $order = Order::create([
                'full_name' => $request->fullName,
                'email' => $request->email,
                'phone' => $request->phone,
                'payment_method' => $paymentMethod,
                'country_pricing_id' => $countryPricing->id,
                'governorate' => $request->state ?: 'غير محدد',
                'address' => $request->address,
                'service_id' => 1, // يمكن تعديلها حسب الخدمة
                'total_amount' => $countryPricing->price
            ]);

            DB::commit();

            return redirect()->route('checkout.success')->with('success', 'تم إنشاء الطلب بنجاح');

        } catch (\Exception $e) {
            DB::rollback();

            return back()
                ->withInput()
                ->with('error', 'حدث خطأ أثناء إنشاء الطلب. يرجى المحاولة مرة أخرى.');
        }
    }

    public function success()
    {
        return view('front.success');
    }
}
