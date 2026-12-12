---
source_pdf: MASTER-REFERENCE.md#ch31, CURRICULUM.md#room-20
part: 31
keywords: mail, mailable, notifications, channels, broadcasting
---

# Mail وNotifications وBroadcasting (★★)

#async #notifications #concept

> **حالة الدراسة:** ⬜ الغرفة 20، لم تبدأ

## نظرة سريعة
| المصطلح | المعنى | متى؟ |
|---|---|---|
| **Mailable** | رسالة بريد بقالب خاص | بريد غني بتصميم |
| **Notification** | إشعار لعدة **قنوات** | `mail`, `database`, `broadcast`... |
| **Broadcasting** | نقل أحداث للمتصفح لحظياً | لوحة مراقبة حية |

```bash
php artisan make:mail StudentWelcome
php artisan make:notification StudentCreated
```

## Notification
```php
class StudentCreated extends Notification implements ShouldQueue
{
    use Queueable;
    public function __construct(public Student $student) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];        // القنوات
    }
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)->line("Student {$this->student->name} created.");
    }
    public function toArray(object $notifiable): array
    {
        return ['student_id' => $this->student->id];   // قناة database
    }
}

$student->user->notify(new StudentCreated($student));
```
```
notify() ─► via() ─┬─ mail     ─► toMail()  ─► SMTP
                   └─ database ─► toArray() ─► جدول notifications
```
> [!tip] الـ User لازم يستخدم `Notifiable`
> الـ Trait هو اللي يضيف `notify()`.

## Mailable
```php
Mail::to($user->email)->send(new StudentWelcome($student));
Mail::to($user->email)->queue(new StudentWelcome($student));   // بالخلفية
```

> [!important] ليش بالطابور؟
> إرسال البريد يتصل بسيرفر خارجي. داخل طلب الحفظ يخلي المستخدم **يستنى** وممكن يفشل الطلب كله. استخدم `ShouldQueue` → [[Jobs and Queues]].

## الاختبار بدون إرسال حقيقي
```php
Notification::fake();
// ... نفّذ الكود
Notification::assertSentTo($user, StudentCreated::class);

Mail::fake();
Mail::assertQueued(StudentWelcome::class);
```

> [!warning] الأسرار والتجارب
> بيانات SMTP بـ `.env` بس. لا تجرّب على عناوين بريد حقيقية. محلياً استخدم `MAIL_MAILER=log`.

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| إشعار بريد + داخل التطبيق | **Notification** بقناتين |
| بريد بتصميم مخصص | **Mailable** |
| تحديث لحظي للواجهة | **Broadcasting** |
| اختبار بدون إرسال | **`Notification::fake()`** |

## Related Notes
- [[Events and Listeners]] · [[Jobs and Queues]] · [[Testing]]
- تدريب: [[Async Practice]]
