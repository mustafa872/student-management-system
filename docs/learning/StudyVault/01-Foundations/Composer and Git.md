---
source_pdf: MASTER-REFERENCE.md#ch04, error-log.md#ERR-003-004-006
part: 04
keywords: composer, autoload, psr-4, git, php path
---

# Composer وAutoload وGit (★★)

#foundations #composer-git #concept

> **حالة الدراسة:** 📘 دُرس ويحتاج ممارسة

## نظرة سريعة
| الأداة / الملف | الوظيفة |
|---|---|
| **Composer** | مدير حزم PHP |
| `composer.json` | الحزم المطلوبة وقيود الإصدارات |
| `composer.lock` | الإصدارات **المثبتة بالضبط** |
| `vendor/` | المكتبات المنزّلة (ما ترفع لـ Git) |
| **Autoload (PSR-4)** | تحميل Classes تلقائياً حسب Namespace بدون `require` |

## أوامر Composer
| الأمر | شنو يسوي | الخطورة |
|---|---|---|
| `composer install` | يثبت حسب `composer.lock` | آمن، للمشروع المنسوخ |
| `composer update` | يحدّث الحزم ويغيّر الـ lock | ممكن يغيّر إصدارات كثيرة |
| `composer require vendor/pkg` | يضيف حزمة | يعدّل الملفين |

> [!important] ليش نحافظ على `composer.lock`؟
> حتى كل جهاز يثبت **نفس الإصدارات بالضبط**. بدونه كل `install` ممكن يجيب نسخ مختلفة.

> [!warning] `php artisan` بدون `vendor/`
> ما يشتغل، لأن Laravel نفسه داخل `vendor/`. شغّل `composer install` أول.

## Git الأساسي
```
git status → git diff → git add <files> → git commit -m "..."
```
- `.env` و`vendor/` و`node_modules/` لازم تكون بـ `.gitignore`.

## مشاكل بيئة Windows/XAMPP (من سجل الأخطاء)
```
الطرفية ──► PATH ──► php.exe (أي نسخة؟)     ≠     Apache ──► php نسخة XAMPP
```
| الخطأ | السبب | الفحص |
|---|---|---|
| ERR-003 Laravel 13 ما ينصب | Laravel 13 يحتاج PHP 8.3+ | `php -v` |
| ERR-004 Extension يفشل | الطرفية تستخدم PHP 8.0.30 | `where.exe php` |
| ERR-006 `mb_split()` بـ Tinker | `mbstring` غير محمّل | `php --ini`, `php -m` |

> [!tip] الدرس
> PHP الطرفية **مو بالضرورة** نفس PHP مالت Apache. Laravel 12 يحتاج PHP 8.2+.

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| نسخت مشروع من GitHub | **`composer install`** |
| تريد نفس الإصدارات على كل الأجهزة | احفظ **`composer.lock`** بـ Git |
| `artisan` يشتكي من نسخة PHP | افحص **`where.exe php`** و`php -v` |

## Related Notes
- [[Laravel Environment and Lifecycle]] · [[Error Handling and Debugging]]
- [[Deployment]] · تدريب: [[Foundations Practice]]
