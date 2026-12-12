---
source_pdf: MASTER-REFERENCE.md#ch30
part: 30
keywords: scheduler, artisan command, cron, schedule run, console routes
---

# Task Scheduling وArtisan Commands (★★)

#async #scheduler #concept

> **حالة الدراسة:** ⬜

## نظرة سريعة
| المصطلح | المعنى |
|---|---|
| **Artisan Command** | أمر CLI خاص بمشروعك: `php artisan students:summarize` |
| **Signature** | اسم الأمر ووسائطه: `students:summarize {--days=7}` |
| **Scheduler** | يحدد **متى** تشتغل المهام الدورية |
| **Cron** | منبّه نظام التشغيل (Linux) يشغّل `schedule:run` كل دقيقة |

## إنشاء أمر
```bash
php artisan make:command SummarizeStudents
```
```php
class SummarizeStudents extends Command
{
    protected $signature = 'students:summarize {--days=7}';
    protected $description = 'Summarize students statistics';

    public function handle(): int
    {
        $this->info('Total: ' . Student::count());
        return self::SUCCESS;
    }
}
```

## الجدولة (Laravel 12: `routes/console.php`)
```php
use Illuminate\Support\Facades\Schedule;

Schedule::command('students:summarize')->daily();
Schedule::job(new ExportStudentsReport(1))->weeklyOn(1, '08:00');
```
| الدالة | التكرار |
|---|---|
| `everyMinute()` / `hourly()` | كل دقيقة / ساعة |
| `daily()` / `dailyAt('13:00')` | يومياً |
| `weekly()` / `monthly()` | أسبوعي / شهري |
| `->withoutOverlapping()` | يمنع تشغيل نسختين بنفس الوقت |

## شلون يشتغل؟
```
Cron (كل دقيقة) ─► php artisan schedule:run ─► "منو مستحق الحين؟" ─► ينفّذ المستحق ويطلع
```
| الأمر | الوظيفة |
|---|---|
| `schedule:list` | يعرض المهام ومواعيدها |
| `schedule:run` | يفحص **مرة وحدة** وينفّذ المستحق |
| `schedule:work` | للتطوير المحلي: يشغّل `schedule:run` كل دقيقة |

> [!warning] `schedule:run` مو سيرفر
> ينفّذ مرة ويطلع. بالإنتاج لازم Cron يشغّله كل دقيقة، وعلى Windows يستخدمون Task Scheduler.

## Scheduler مقابل Queue
| | Scheduler | Queue Worker |
|---|---|---|
| السؤال | **متى** تنطلق المهمة؟ | **مَن** ينفّذ المهام المؤجلة؟ |
| التشغيل | Cron + `schedule:run` | `queue:work` مستمر |

## أنماط الأسئلة
| السيناريو | الجواب |
|---|---|
| تقرير كل يوم | **Scheduler** `->daily()` |
| وين نكتب الجدولة؟ | **`routes/console.php`** |
| `schedule:run` يبقى شغّال؟ | **لا** |

## Related Notes
- [[Jobs and Queues]] · [[Deployment]] · [[Composer and Git]]
- تدريب: [[Async Practice]]
