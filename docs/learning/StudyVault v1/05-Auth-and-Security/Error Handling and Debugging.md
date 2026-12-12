---
source_pdf: MASTER-REFERENCE.md#ch23, error-log.md, quick-reference.md#diagnostics
part: 23
keywords: exceptions, logging, debugging, parse error, stack trace
---

# Error Handling وLogging وDebugging (★★)

#auth-security #error-handling #concept

> **حالة الدراسة:** ✅ تشخيص · ⬜ Logging المتقدم

## نظرة سريعة
| المصطلح | المعنى |
|---|---|
| **Exception** | مشكلة أثناء التنفيذ |
| **Stack Trace** | سلسلة الاستدعاءات اللي وصلت للخطأ |
| **Log** | سجل بـ `storage/logs/laravel.log` |
| `logger()->info(...)` / `Log::error(...)` | كتابة بالسجل |

## خطأ برمجي مقابل رفض مقصود
| النوع | Code | مثال |
|---|---|---|
| `ParseError` | 500 | حرف غريب بالسطر |
| `AuthorizationException` | **403** | غير مالك، **سلوك صحيح** |
| `ModelNotFoundException` | 404 | `findOrFail(999)` |
| `ValidationException` | 302 / 422 | بيانات غلط |
| `TokenMismatchException` | 419 | `@csrf` ناقص |

## منهج حل الخطأ (7 خطوات)
```
1. انسخ الرسالة كاملة + رقم السطر
2. حدد الملف
3. أعد إنتاج الخطأ
4. اقترح سبب واحد
5. جرّب تغيير صغير واحد
6. أعد الاختبار
7. سجّل السبب والحل بـ error-log.md
```

## أوامر التشخيص
| الأمر | يفحص |
|---|---|
| `php -l file.php` | **الصياغة بس** (مو المنطق ولا الصلاحيات) |
| `php artisan route:list` | المسارات المسجّلة |
| `php artisan about` | البيئة والـ DB |
| `php artisan optimize:clear` | يمسح كل الكاش (config, routes, views) |

## أخطاؤك الحقيقية
| ID | العرض | السبب | الحل |
|---|---|---|---|
| ERR-007 | `authorize()` غير معروفة | `AuthorizesRequests` ناقص | أضف الـ Trait للـ Base Controller |
| ERR-008 | Parse error قرب `edit(Student $student)` | حرف غير ASCII مخفي | أعد كتابة السطر، `php -l` |
| ERR-009 | 403 عند حذف طالب غيرك | Policy رجعت false | **صحيح**، مو عطل |
| ERR-010 | `Undefined variable $slot` | خلط Component مع `@extends` | نمط Layout واحد |
| ERR-011 | ملف اسمه `User.php` بس بيه كود ثاني | النص مو مصدر موثوق | اعتمد على الملف الحقيقي |

## دليل تشخيص سريع
| العرض | أول شي افحصه |
|---|---|
| 404 | Route و Binding ووجود ID |
| 403 | Policy والـ Ability و`user_id` |
| صورة ما تظهر | `storage:link` → [[File Storage]] |
| Tinker / mbstring | `php -m` → [[Composer and Git]] |

> [!warning] الأسرار
> لا تنسخ `.env` والباسوردات والـ Logs اللي بيها بيانات شخصية للمحادثة أو Git.

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| `php -l` يقول OK بس الصفحة 403 | الصياغة سليمة، المشكلة **صلاحيات** |
| تغييرات config ما تبيّن | **`optimize:clear`** |

## Related Notes
- [[Security Layers]] · [[Policies and Gates]] · [[Composer and Git]] · [[Blade]]
- تدريب: [[Auth and Security Practice]]
