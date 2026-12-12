---
source_pdf: MASTER-REFERENCE.md#ch27, PRACTICE-LABS.md#LAB-09
part: 27
keywords: cache, ttl, invalidation, rate limiting, throttle
---

# Cache وRate Limiting (★★)

#services #cache #concept

> **حالة الدراسة:** ⬜

## نظرة سريعة
| المصطلح | المعنى |
|---|---|
| **Cache** | يخزن نتيجة مكلفة لفترة |
| **TTL** | مدة صلاحية القيمة |
| **Invalidation** | إبطال القيمة القديمة لما يتغير مصدرها |
| **Cache Driver** | مكان التخزين: `file`, `database`, `redis` |
| **Rate Limiting** | حد لعدد الطلبات بفترة زمنية |

## دوال Cache
| الدالة | شنو تسوي |
|---|---|
| `Cache::remember($key, $ttl, fn)` | ترجع المخزّن، وإذا ماكو تنفّذ الـ Closure وتخزّن |
| `Cache::put($key, $value, $ttl)` | تخزّن مباشرة |
| `Cache::get($key, $default)` | تقرأ |
| `Cache::forget($key)` | **تحذف** (Invalidation) |
| `Cache::rememberForever(...)` | بدون انتهاء |

```php
$count = Cache::remember('students-count', now()->addMinutes(5),
    fn () => Student::count()
);

// بعد إنشاء أو حذف طالب:
Cache::forget('students-count');
```
```
طلب 1 ─► Cache فارغ ─► Student::count() ─► خزّن 5 دقائق ─► رجّع
طلب 2 ─► Cache موجود ─────────────────────────────────► رجّع (بدون DB)
إنشاء طالب ─► Cache::forget ─► الطلب الجاي يحسب من جديد
```

## أخطاء شائعة
| الخطأ | المشكلة |
|---|---|
| نفس الـ Key لكل المستخدمين | المستخدم 2 يشوف بيانات المستخدم 1 |
| خزن **صلاحيات** مدة طويلة | المحظور يبقى يدخل |
| Cache كمصدر بيانات دائم | الـ Cache ممكن ينمسح بأي وقت |
| نسيان Invalidation | بيانات قديمة |

> [!tip] مفتاح خاص بالمستخدم
> `"students-count:user:{$userId}"`

## Rate Limiting
```php
// AppServiceProvider::boot()
RateLimiter::for('api', function (Request $request) {
    return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
});

// على المسار:
Route::middleware('throttle:api')->group(...);
```
عند تجاوز الحد يرجع **429 Too Many Requests**.

> [!warning] Rate Limit مو حماية كاملة
> انتبه لاختيار الـ Key (User ID أو IP)، ولسلوك الـ Proxy، ولاختلاف الـ Driver بين Local وProduction.

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| خزّن إذا ماكو، ورجّع إذا موجود | **`remember`** |
| البيانات تغيّرت | **`forget`** |
| تجاوز عدد الطلبات | **429** |

## Related Notes
- [[Service Providers and Facades]] · [[Eager Loading and Performance]] · [[Middleware]]
- [[REST API and Resources]] · تدريب: [[Services Practice]]
