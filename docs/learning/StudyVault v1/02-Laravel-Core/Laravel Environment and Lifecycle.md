---
source_pdf: MASTER-REFERENCE.md#ch06, MASTER-REFERENCE.md#ch07
part: 06-07
keywords: laravel setup, env, config, mvc, request lifecycle
---

# بيئة Laravel 12 ودورة الطلب (Lifecycle) (★★★)

#laravel-core #environment #concept

> **حالة الدراسة:** ✅ الفصلان 06 و07

## نظرة سريعة: المتطلبات
| الشي | ليش |
|---|---|
| PHP **8.2+** | متطلب Laravel 12 |
| Composer | تثبيت الحزم |
| Database | MySQL أو SQLite |
| Node/Vite | ملفات الواجهة → [[Frontend and Vite]] |

## `.env` مقابل `config/`
| | `.env` | `config/*.php` |
|---|---|---|
| المحتوى | قيم خاصة بالبيئة (DB, APP_DEBUG) | هيكل الإعدادات اللي يقرأ من `.env` |
| يرفع لـ Git؟ | **لا أبداً** | نعم |
| نقرأه بالكود | داخل ملفات config بس `env()` | بكل مكان `config('app.name')` |

> [!warning] لماذا `config()` مو `env()` بالكود؟
> بعد `php artisan config:cache`، الدالة `env()` خارج ملفات config ترجع **`null`**. فاستخدم `config()` بالـ Controllers → [[Deployment]].

> [!danger] `APP_DEBUG=true` بالإنتاج
> يعرض Stack Trace وأسرار للزوار. بالإنتاج لازم يكون `false`.

## MVC وهيكل المجلدات
| المسار | الوظيفة |
|---|---|
| `routes/web.php` | مسارات صفحات المتصفح |
| `routes/api.php` | مسارات API (تنضاف بـ `install:api`) |
| `app/Http/Controllers/` | Controllers |
| `app/Models/` | Models |
| `resources/views/` | Blade |
| `database/migrations/` | بنية الجداول |
| `app/Policies/` | قواعد الصلاحيات |
| `bootstrap/app.php` | تسجيل Routes وMiddleware (Laravel 11+) |
| `storage/logs/` | سجلات الأخطاء |
| `public/` | نقطة الدخول `index.php` |

## Request Lifecycle
```
GET /students
   │
   ▼
public/index.php ─► bootstrap/app.php ─► Middleware (auth...)
                                              │ فشل؟ ─► Redirect login / 403
                                              ▼
                                    Route ─► StudentController@index
                                              │
                                              ▼
                                    Student::paginate(5) ─► DB
                                              │
                                              ▼
                                    view('students.index') ─► HTML Response
```

## أوامر مفيدة
```powershell
php artisan about           # ملخص Laravel والبيئة وDB
php artisan serve           # سيرفر تطوير (مو إنتاج)
php artisan route:list      # كل المسارات
```

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| وين نحط شرط ملكية الطالب؟ | **Policy** (مو Blade ولا Route) → [[Policies and Gates]] |
| وين نسجّل Middleware alias بـ Laravel 12؟ | **`bootstrap/app.php`** (مو `Http/Kernel.php`) |
| `php artisan serve` للإنتاج؟ | **لا**، تطوير بس |

## Related Notes
- [[Routing]] · [[Middleware]] · [[Controllers and Responses]]
- [[Composer and Git]] · تدريب: [[Laravel Core Practice]]
