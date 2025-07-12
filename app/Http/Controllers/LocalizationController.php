<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session; // تأكد من استيراد Session

class LocalizationController extends Controller
{
    public function setLang($locale)
    {
        // تحقق من أن اللغة المدخلة مدعومة
        if (! in_array($locale, ['en', 'ar'])) {
            $locale = 'en'; // أو قم بتعيين لغة افتراضية أخرى إذا كانت اللغة غير مدعومة
        }

        // حفظ اللغة في الجلسة
        Session::put('locale', $locale);

        // إعادة توجيه المستخدم إلى الصفحة السابقة
        return redirect()->back();
    }
}

// namespace App\Http\Controllers;

// use Illuminate\Http\Request;

// class LocalizationController extends Controller
// {
//     //
// }
