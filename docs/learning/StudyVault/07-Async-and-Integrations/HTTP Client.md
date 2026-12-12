---
source_pdf: MASTER-REFERENCE.md#ch32
part: 32
keywords: http client, timeout, retry, http fake, external api
---

# HTTP Client — التعامل مع خدمات خارجية (★★)

#async #http-client #concept

> **حالة الدراسة:** ⬜

## نظرة سريعة
| المفهوم | المعنى |
|---|---|
| **HTTP Client** | تطبيقك **يرسل** طلب لخدمة ثانية (عكس الـ Route اللي يستقبل) |
| **Timeout** | أقصى انتظار قبل الاستسلام |
| **Retry** | إعادة المحاولة عند الفشل |
| `Http::fake()` | رد مصطنع بالاختبار بدون شبكة |

```
Route (يستقبل)    : Postman ──► تطبيقك
HTTP Client (يرسل): تطبيقك ──► API خارجي (طقس، دفع، رسائل)
```

## مثال
```php
use Illuminate\Support\Facades\Http;

$response = Http::timeout(5)
    ->retry(3, 200)                 // 3 محاولات، 200ms بين كل وحدة
    ->withToken(config('services.stages.key'))
    ->get('https://example.org/api/stages');

if ($response->successful()) {      // 2xx
    $stages = $response->json();
} elseif ($response->clientError()) { // 4xx
    // ...
} elseif ($response->serverError()) { // 5xx
    // ...
}
```
| الدالة | ترجع true لما |
|---|---|
| `successful()` | 200–299 |
| `failed()` | 400 فما فوق |
| `clientError()` | 4xx |
| `serverError()` | 5xx |
| `->throw()` | تطلّع Exception إذا فشل |

> [!warning] لا تثق بالرد
> مو كل رد JSON صالح أو بنفس البنية. افحص الشكل وتوقع فشل الشبكة (`ConnectionException`).

> [!danger] مفاتيح API
> بـ `.env` → `config/services.php` → `config('services.x.key')`. **أبداً** مو داخل الكود بـ Repository.

## الاختبار
```php
Http::fake([
    'example.org/*' => Http::response(['First', 'Second'], 200),
]);
Http::preventStrayRequests();   // يمنع أي طلب حقيقي ما مزيّف
```

## 404 خارجي مقابل 404 محلي
| | API خارجي | Route محلي |
|---|---|---|
| المعنى | المورد ما موجود **بالخدمة الثانية** | الرابط ما موجود **بتطبيقك** |
| النتيجة بكودك | `$response->status() === 404`، تقرر إنت شنو تسوي | Laravel يرجع صفحة 404 للمستخدم |

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| خدمة خارجية بطيئة | **`timeout()`** |
| فشل مؤقت بالشبكة | **`retry()`** |
| اختبار بدون اتصال | **`Http::fake()`** |

## Related Notes
- [[REST API and Resources]] · [[Jobs and Queues]] · [[Testing]] · [[Laravel Environment and Lifecycle]]
- تدريب: [[Async Practice]]
