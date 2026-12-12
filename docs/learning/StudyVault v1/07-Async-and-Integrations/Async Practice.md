---
source_pdf: MASTER-REFERENCE.md#ch28-32, PRACTICE-LABS.md#LAB-09
part: 28-32
keywords: practice, events, queues, scheduler, notifications, http client
---

# تدريب المهام والتكاملات (10 أسئلة)

#practice #async

## Related Concepts
- [[Events and Listeners]] · [[Jobs and Queues]] · [[Scheduling and Commands]] · [[Mail and Notifications]] · [[HTTP Client]]

> [!hint]- الأنماط الأساسية (اضغط للعرض)
> | الكلمة المفتاحية | الجواب |
> |---|---|
> | "صار شي" | Event |
> | "سوِّ مهمة بالخلفية" | Job + Queue |
> | "متى؟" | Scheduler |
> | اختبار بدون شبكة | `Http::fake()` |

---

## Question 1 - Event مقابل Job [recall]
> شنو الفرق بين Event وQueue Job؟

> [!answer]- اعرض الجواب
> Event يعلن إن شي **صار**، وإله صفر أو أكثر من Listeners. Job **مهمة وحدة** لازم تتنفّذ، وغالباً بالخلفية.

---

## Question 2 - dispatch [recall]
> هل `dispatch()` وحدها تضمن إن الـ Job اكتملت؟

> [!answer]- اعرض الجواب
> لا. تحطها بالطابور بس. لازم Worker (`queue:work`) يشتغل حتى تنفّذ.

---

## Question 3 - sync [recall]
> شنو يصير لما `QUEUE_CONNECTION=sync`؟

> [!answer]- اعرض الجواب
> الـ Job تنفّذ **فوراً** داخل نفس الطلب، مو بالخلفية.

---

## Question 4 - schedule:run [recall]
> هل `php artisan schedule:run` يبقى شغّال مثل سيرفر؟

> [!answer]- اعرض الجواب
> لا. يفحص المهام المستحقة **مرة وحدة** وينفّذها ويطلع. بالإنتاج Cron يشغّله كل دقيقة، وبالتطوير تستخدم `schedule:work`.

---

## Question 5 - Notification مقابل Mailable [recall]
> متى تختار Notification ومتى Mailable؟

> [!answer]- اعرض الجواب
> Notification لإشعار **متعدد القنوات** (mail + database...). Mailable لبريد بقالب **مخصص وغني**.

---

## Question 6 - HTTP Client [recall]
> شنو وظيفة `Http::timeout(5)` و`Http::fake()`؟

> [!answer]- اعرض الجواب
> `timeout(5)`: يستسلم بعد 5 ثواني إذا الخدمة ما ردّت. `fake()`: ردود مصطنعة بالاختبار بدون طلب شبكة حقيقي.

---

## Question 7 - تقرير يومي [application]
> تريد تقرير إحصائي للطلاب ينرسل كل يوم الساعة 8. شنو المكونات؟

> [!answer]- اعرض الجواب
> Artisan Command (`students:summarize`) أو Job، وجدولتها بـ `routes/console.php`: `Schedule::command('students:summarize')->dailyAt('08:00');`، وCron يشغّل `schedule:run` كل دقيقة. وإذا الإرسال ثقيل، يصير Job بالطابور.

---

## Question 8 - إشعار ولي الأمر [application]
> بعد تسجيل طالب، تريد إيميل لولي الأمر بدون ما يبطئ الصفحة. صمّم الحل.

> [!answer]- اعرض الجواب
> Event `StudentRegistered`، وListener (أو Notification) يطبّق `ShouldQueue` ويرسل الإيميل عبر Worker. والأفضل after commit، حتى ما ينرسل إذا الحفظ فشل.

---

## Question 9 - إيميل داخل Transaction [analysis]
> الكود يطلق Event يرسل إيميل **داخل** `DB::transaction`، وبعدين صار Rollback. حلّل المشكلة والحل.

> [!answer]- اعرض الجواب
> الإيميل ممكن ينرسل عن طالب **ما انحفظ** أصلاً. الحل: إطلاق بعد الـ Commit (`ShouldDispatchAfterCommit`، أو `afterCommit` للـ Job/Listener)، أو الإطلاق بعد الـ Transaction.

---

## Question 10 - Worker طافي [analysis]
> المستخدمين يطلبون تصدير تقرير، والـ Jobs تنحفظ بجدول `jobs`، بس ما يوصلهم شي. حلّل الأسباب المحتملة وشلون تفحص.

> [!answer]- اعرض الجواب
> على الأغلب الـ Worker **مطفي**، أو يشتغل على Queue باسم ثاني. ممكن كمان الـ Jobs تفشل وتروح لـ `failed_jobs`، أو الـ Worker يشغّل كود قديم بعد النشر. افحص: شغّل `queue:work`، و`queue:failed`، و`queue:restart` بعد النشر.

---

> [!summary]- ملخص الأنماط (اضغط للعرض)
> | الكلمة المفتاحية | الجواب |
> |---|---|
> | Jobs متجمعة | Worker طافي |
> | فشل متكرر | `failed_jobs` + `queue:retry` |
> | جدولة بـ Laravel 12 | `routes/console.php` |
> | بريد بطيء | `ShouldQueue` |
