---
source_pdf: MASTER-REFERENCE.md#ch29, PRACTICE-LABS.md#LAB-09
part: 29
keywords: jobs, queues, worker, retries, idempotent
---

# Jobs وQueues وRetries (★★★)

#async #queues #concept

> **حالة الدراسة:** ⬜ الغرفة 19، لم تبدأ

## نظرة سريعة
| المصطلح | المعنى |
|---|---|
| **Job** | مهمة مستقلة (تصدير تقرير، إرسال رسالة) |
| **Queue** | طابور تنتظر بيه الـ Jobs |
| **Worker** | عملية تسحب الـ Jobs وتنفّذها: `php artisan queue:work` |
| **Connection** | Driver الطابور: `sync`, `database`, `redis` |
| **Retry / Backoff** | إعادة المحاولة / الانتظار بين المحاولات |
| **Idempotent** | إعادة التنفيذ ما تكرر أثر خطير |

## المسار
```
Controller ─► ExportStudentsReport::dispatch($userId) ─► Queue (جدول jobs)
   │ يرجع Response فوراً ⚡                                    │
                                                              ▼
                                      php artisan queue:work ─► handle() ─┬─ نجح ✅
                                                                         └─ فشل ─► retry ─► failed_jobs
```

```bash
php artisan make:job ExportStudentsReport
php artisan queue:work
```
```php
class ExportStudentsReport implements ShouldQueue
{
    use Queueable;
    public int $tries = 3;
    public int $backoff = 10;   // ثواني بين المحاولات

    public function __construct(public int $userId) {}
    public function handle(): void { ... }
    public function failed(\Throwable $e): void { /* سجّل أو بلّغ */ }
}
```

## `sync` مقابل Worker حقيقي
| Connection | التنفيذ |
|---|---|
| `sync` | **فوري** داخل نفس الطلب، مو بالخلفية |
| `database` (الافتراضي بـ Laravel 12) | ينحفظ بجدول `jobs` ويستنى Worker |
| `redis` | أسرع للحمل العالي |

> [!danger] `dispatch()` ≠ اكتملت
> `dispatch` يحط المهمة بالطابور بس. إذا الـ Worker **مطفّي**، المهمة تبقى تنتظر للأبد.

## الفشل
| الأمر | الوظيفة |
|---|---|
| `php artisan queue:failed` | عرض المهام الفاشلة |
| `php artisan queue:retry all` | إعادة المحاولة |
| `php artisan queue:restart` | إعادة تشغيل الـ Workers بعد نشر كود جديد |

> [!warning] Payload
> مرّر **IDs** أو Models (تنحفظ كـ ID وترجع تنجلب)، مو بيانات حساسة كبيرة أو كائنات ما تتسلسل.

> [!important] بعد الـ Commit
> إذا الـ Job يعتمد على بيانات معاملة DB، استخدم `->afterCommit()` حتى ما ينفّذ قبل ما تنحفظ.

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| مهمة ثقيلة بدون ما يستنى المستخدم | **Job + Queue** |
| `QUEUE_CONNECTION=sync` | ينفّذ **فوراً** |
| الـ Worker طافي | الـ Jobs **تتجمع** وما تنفّذ |
| المهمة فشلت 3 مرات | تنتقل لـ **failed_jobs** |

## Related Notes
- [[Events and Listeners]] · [[Scheduling and Commands]] · [[Mail and Notifications]] · [[Deployment]]
- تدريب: [[Async Practice]] · [[Exam Traps]]
