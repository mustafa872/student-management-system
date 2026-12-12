---
source_pdf: MASTER-REFERENCE.md#ch38
part: 38
keywords: localization, translation, timezone, carbon, locale
---

# Localization وDate/Time وTimezones (★)

#production #localization #concept

> **حالة الدراسة:** ⬜

## نظرة سريعة
| المصطلح | المعنى |
|---|---|
| **Localization (l10n)** | تكييف النصوص والتواريخ والأرقام للغة المستخدم |
| **Translation Key** | `students.created` بدل نص ثابت |
| **Locale** | اللغة الحالية: `ar`, `en` |
| **Timezone** | المنطقة الزمنية |
| **Carbon** | مكتبة التواريخ بـ Laravel |

## ملفات الترجمة
```bash
php artisan lang:publish     # Laravel 11+: ينشئ مجلد lang (ما موجود افتراضياً)
```
```php
// lang/ar/students.php
return ['created' => 'تم إنشاء الطالب بنجاح'];
// lang/en/students.php
return ['created' => 'Student created successfully'];
```
```blade
{{ __('students.created') }}
{{ trans_choice('students.count', $n) }}   {{-- مفرد/جمع --}}
```
| الإعداد | المكان |
|---|---|
| اللغة الافتراضية | `APP_LOCALE` → `config('app.locale')` |
| تغيير اللغة للطلب | `App::setLocale('ar')` |
| اللغة الاحتياطية | `APP_FALLBACK_LOCALE` |

## الوقت
```blade
{{ $student->created_at?->format('Y-m-d H:i') }}
{{ $student->created_at?->diffForHumans() }}   {{-- "منذ 3 أيام" --}}
```
```
DB يخزن بـ UTC ─► التطبيق (config app.timezone = UTC) ─► العرض: ->setTimezone('Asia/Baghdad')
```
> [!important] سياسة واحدة
> خزّن بـ **UTC** واعرض حسب منطقة المستخدم. هذا يقلل الالتباس.

> [!warning] ليش وقت DB يختلف عن ساعتك؟
> الـ DB والتطبيق ممكن يكونون على UTC وجهازك على توقيت بغداد (UTC+3).

> [!tip] `?->`
> `created_at?->format()` = إذا القيمة `null` ما يطلّع خطأ (Nullsafe Operator).

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| نص بلغتين | **Translation keys** + `__()` |
| مجلد `lang` ما موجود | **`php artisan lang:publish`** |
| تخزين التواريخ | **UTC** |

## Related Notes
- [[Blade]] · [[Laravel Environment and Lifecycle]] · [[Deployment]]
- تدريب: [[Production Practice]]
