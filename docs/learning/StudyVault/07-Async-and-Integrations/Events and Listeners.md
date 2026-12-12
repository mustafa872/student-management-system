---
source_pdf: MASTER-REFERENCE.md#ch28, CURRICULUM.md#room-18
part: 28
keywords: events, listeners, observers, side effects, after commit
---

# Events وListeners وObservers (★★)

#async #events #concept

> **حالة الدراسة:** ⬜ الغرفة 18، لم تُدرس كغرفة مستقلة (وجود `StudentCreated` بالمشروع ما يثبت الإتقان)

## نظرة سريعة
| المصطلح | المعنى | مثال |
|---|---|---|
| **Event** | إعلان إن شي صار | `StudentRegistered` |
| **Listener** | كود يستجيب للحدث | `SendStudentWelcome` |
| **Observer** | يجمع معالجات أحداث Model | `StudentObserver@created` |
| **Model Events** | أحداث تلقائية للـ Model | `creating`, `created`, `updated`, `deleted` |

## المسار
```
StudentController@store
   │ يحفظ الطالب
   ▼
event(new StudentRegistered($student))
   │
   ├─► SendStudentWelcome (بريد)
   ├─► WriteAuditLog     (سجل)
   └─► ...               (Controller ما يعرف عنهم)
```

```bash
php artisan make:event StudentRegistered
php artisan make:listener SendStudentWelcome --event=StudentRegistered
```
```php
event(new StudentRegistered($student));   // أو StudentRegistered::dispatch($student);
```
> [!tip] Laravel 12: Auto-discovery
> الـ Listeners بـ `app/Listeners` تنكشف تلقائياً من الـ Type-hint بدالة `handle(StudentRegistered $event)`. ما تحتاج تسجيل يدوي.

## Listener بالطابور
```php
class SendStudentWelcome implements ShouldQueue
{
    public function handle(StudentRegistered $event): void { ... }
}
```
إذا الـ Listener يطبّق `ShouldQueue`، ينفّذ عبر **Queue Worker** بالخلفية → [[Jobs and Queues]].

> [!important] بعد الـ Transaction
> إذا أطلقت الحدث داخل `DB::transaction` وصار Rollback، الإيميل ممكن ينرسل لطالب **ما انحفظ**. الحل: Event يطبّق `ShouldDispatchAfterCommit`، أو Listener بـ `$afterCommit = true`.

## Observer
```php
class StudentObserver
{
    public function created(Student $student): void { ... }
    public function deleted(Student $student): void { ... }
}
// التسجيل: #[ObservedBy([StudentObserver::class])] على Model
```
> [!warning] سلسلة أحداث
> إذا الـ Observer يسوي `update()` على نفس الـ Model، ممكن يطلق أحداث جديدة بلا نهاية.

## Event مقابل Job
| | Event | Job |
|---|---|---|
| المعنى | "صار شي" | "سوِّ هذي المهمة" |
| المستمعين | **صفر أو أكثر** | مهمة وحدة |
| بالخلفية؟ | فقط إذا الـ Listener `ShouldQueue` | إذا `ShouldQueue` |

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| عدة ردود فعل على تسجيل طالب | **Event + Listeners** |
| ردود فعل على created/updated للـ Model | **Observer** |
| إيميل بعد نجاح الحفظ فعلاً | **after commit** |

## Related Notes
- [[Jobs and Queues]] · [[Mail and Notifications]] · [[Query Builder and Transactions]]
- [[Architecture and SOLID]] · تدريب: [[Async Practice]] · [[Exam Traps]]
