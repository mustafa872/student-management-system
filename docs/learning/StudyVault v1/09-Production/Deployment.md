---
source_pdf: MASTER-REFERENCE.md#ch39, PRACTICE-LABS.md#LAB-10
part: 39
keywords: deployment, production, app debug, config cache, backup
---

# Deployment وEnvironment وProduction Safety (★★★)

#production #deployment #concept

> **حالة الدراسة:** ⬜

## نظرة سريعة
| | Development (XAMPP) | Production |
|---|---|---|
| `APP_ENV` | `local` | `production` |
| `APP_DEBUG` | `true` | **`false`** |
| السيرفر | `php artisan serve` | Nginx/Apache يوجّه لـ `public/` |
| Assets | `npm run dev` | `npm run build` |
| Queue | `sync` أو يدوي | Worker دائم (Supervisor) |
| Scheduler | `schedule:work` | Cron كل دقيقة |
| HTTPS | اختياري | **إلزامي** |

## Checklist قبل النشر
```
□ 1. Backup للـ DB والملفات (وجرّب الاسترجاع)
□ 2. متغيرات البيئة آمنة، APP_DEBUG=false
□ 3. APP_KEY ثابت، لا تعيد توليده
□ 4. راجع الـ Migrations + خطة Rollback
□ 5. npm run build + storage:link
□ 6. Scheduler (Cron) + Queue Worker + queue:restart بعد كل نشر
□ 7. HTTPS + Logs + Monitoring + صلاحيات storage/ و bootstrap/cache/
```

## أوامر التحسين
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
# أو مرة وحدة:
php artisan optimize
php artisan migrate --force
```
> [!danger] `env()` بعد `config:cache`
> بعد كاش الإعدادات، `env()` خارج ملفات `config/` يرجع **`null`**. استخدم `config()` → [[Laravel Environment and Lifecycle]].

> [!warning] `--force`
> يتجاوز سؤال التأكيد بالإنتاج بس. **ما يخلي** الـ Migration آمنة.

> [!danger] `APP_KEY`
> تغييره يكسر الجلسات والبيانات المشفّرة. ولد مرة وحدة عند الإعداد.

## ليش `APP_DEBUG=true` خطر؟
يعرض للزائر **Stack Trace** ومسارات الملفات وأحياناً قيم الإعدادات.

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| الإعدادات الجديدة ما تبيّن بالإنتاج | `config:clear` ثم `config:cache` |
| كود جديد والـ Jobs تشتغل بالقديم | **`queue:restart`** |
| `php artisan serve` للإنتاج | **لا** |

## Related Notes
- [[Security Layers]] · [[Frontend and Vite]] · [[Jobs and Queues]] · [[Scheduling and Commands]]
- [[Composer and Git]] · تدريب: [[Production Practice]] · [[Exam Traps]]
