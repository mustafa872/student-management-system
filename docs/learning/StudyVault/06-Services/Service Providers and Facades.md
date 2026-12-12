---
source_pdf: MASTER-REFERENCE.md#ch25, progress.md#2026-12-11
part: 25
keywords: service provider, register, boot, facades, helpers
---

# Service Providers وFacades وHelpers (★★)

#services #facades #concept

> **حالة الدراسة:** ⬜ (مراجعة قصيرة لـ Service Providers بنتيجة 9/10، مو إكمال للغرفة)

## نظرة سريعة
| المصطلح | المعنى |
|---|---|
| **Service Provider** | مكان تسجيل الخدمات وتهيئتها عند إقلاع التطبيق |
| `register()` | **تسجيل** Bindings بالـ Container بس |
| `boot()` | **تهيئة** بعد ما كل الـ Providers تسجّلت |
| **Facade** | واجهة شكلها Static توصل لخدمة بالـ Container |
| **Helper** | دالة عامة مثل `auth()`, `route()`, `config()` |

## `register()` مقابل `boot()`
```
Laravel يقلع
   │
   ├─ 1. register() لكل Providers ─► bindings بس (لا تستخدم خدمات ثانية هنا)
   │
   └─ 2. boot() لكل Providers      ─► كل الخدمات جاهزة: Gate, Model::preventLazyLoading,
                                      RateLimiter::for, View composers, Event listeners
```
| الشي | وين؟ |
|---|---|
| `$this->app->bind(...)` / `singleton(...)` | **register** |
| `Gate::before(...)` / `Gate::define(...)` | **boot** |
| `RateLimiter::for('api', ...)` | **boot** |
| `Model::preventLazyLoading()` | **boot** |

> [!tip] Laravel 12
> Providers تتسجّل بـ `bootstrap/providers.php`. الأساسي هو `App\Providers\AppServiceProvider`.

## Facades
| Facade | الخدمة | استخدمتها؟ |
|---|---|---|
| `Auth` | المصادقة | ✅ |
| `Gate` | التفويض | ✅ |
| `Storage` | الملفات | ✅ |
| `DB` | قاعدة البيانات | ✅ |
| `Cache` | التخزين المؤقت | ⬜ |
| `Route` | المسارات | ✅ |

```php
use Illuminate\Support\Facades\Cache;

$stages = Cache::remember('student-stages', 600, fn () => ['First','Second','Third','Fourth']);
```
> [!important] مو Static حقيقي
> `Cache::get()` شكلها Static، بس فعلياً الـ Facade يجيب الخدمة من الـ Container وينادي الـ Method عليها. هذا يخليها **قابلة للاستبدال بالاختبار** (`Cache::shouldReceive(...)`).

## Facade مقابل DI
| | Facade | DI |
|---|---|---|
| الكتابة | مختصرة | أوضح بالـ constructor |
| الاعتماديات | مخفية داخل الكود | ظاهرة بالتوقيع |
| يناسب | كود بسيط وسريع | خدمات معقدة وعقود واضحة |

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| تسجيل binding | **`register()`** |
| `Gate::before` أو RateLimiter | **`boot()`** |
| Facade = Static؟ | **لا**، Proxy للـ Container |

## Related Notes
- [[Service Container and DI]] · [[Cache and Rate Limiting]] · [[Policy before]] (`Gate::before`)
- [[Eager Loading and Performance]] · تدريب: [[Services Practice]] · [[Exam Traps]]
