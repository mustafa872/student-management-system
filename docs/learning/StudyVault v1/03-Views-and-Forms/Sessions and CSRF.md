---
source_pdf: MASTER-REFERENCE.md#ch13, OUR-LEARNING-HISTORY.md#3
part: 13
keywords: session, cookie, csrf, flash, stateless
---

# Sessions وCookies وCSRF (★★)

#views-forms #sessions-csrf #concept

> **حالة الدراسة:** ✅ بالمرجع · 📘 بالمنهج (تفسير حماية Forms)

## نظرة سريعة
| المصطلح | المعنى |
|---|---|
| **Stateless** | HTTP ما يتذكر الطلبات السابقة بنفسه |
| **Session** | بيانات يحتفظ بيها السيرفر وتنربط بالمتصفح |
| **Cookie** | قيمة يرسلها المتصفح مع كل طلب (مثل ID الجلسة) |
| **CSRF** | هجوم يخلي متصفحك يرسل طلب لموقع إنت مسجّل بيه |
| **CSRF Token** | رمز سري بالـ Form يثبت إن الطلب من موقعك |
| **Flash** | رسالة تبقى لطلب واحد بس |

## شلون يشتغل CSRF؟
```
موقع خبيث ─► <form action="yoursite/students/5" method="POST"> ─► متصفحك يرسل Cookie الجلسة تلقائياً
                                                                       │
                                     Laravel: ماكو @csrf token صحيح ─► 419 (Page Expired) ✋
```
```blade
<form method="POST" action="{{ route('students.store') }}">
    @csrf
    ...
</form>
```

> [!important] CSRF ≠ صلاحية
> الـ Token يثبت إن الـ Form **من موقعك**، بس ما يقرر هل يحق لك تعدّل هذا الطالب. هذا شغل الـ Policy.

> [!tip] 419
> إذا نسيت `@csrf`، أو الجلسة انتهت، Laravel يرجع **419 Page Expired**.

## Flash Messages
```php
session()->flash('status', 'Student created successfully');
return redirect()->route('students.index');
// أو مختصر:
return redirect()->route('students.index')->with('status', 'Created');
```
```blade
@if (session('status')) <div>{{ session('status') }}</div> @endif
```

> [!warning] `old()` مو مصدر حفظ
> `old()` للعرض بس بعد فشل Validation. الحفظ يكون من البيانات المتحقق منها.

> [!warning] الأمان
> لا تخزن كلمات مرور أو أسرار بالـ Session أو الـ Logs.

## Session مقابل Token (API)
| | Session + Cookie | Bearer Token |
|---|---|---|
| يستخدم بـ | المتصفح (Web) | API / Postman / Mobile |
| يحتاج CSRF؟ | **نعم** | لا (التوكن ما ينرسل تلقائياً) |
| → | هذي الملاحظة | [[Sanctum]] |

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| Form بدون `@csrf` | **419** |
| رسالة نجاح بعد Redirect | **flash / `with()`** |
| `@csrf` يمنع غير المالك يعدّل؟ | **لا**، هذا شغل Policy |

## Related Notes
- [[Blade]] · [[Authentication]] · [[Security Layers]] · [[Sanctum]]
- تدريب: [[Views and Forms Practice]] · [[Exam Traps]]
