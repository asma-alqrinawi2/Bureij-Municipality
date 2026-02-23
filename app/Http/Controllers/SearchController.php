<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Pagination\LengthAwarePaginator;

use App\Models\Announcement;
use App\Models\AttachmentType;
use App\Models\CouncilActivity;
use App\Models\CouncilMember;
use App\Models\CouncilPage;
use App\Models\Event;
use App\Models\InfoPage;
use App\Models\JobPlace;
use App\Models\News;
use App\Models\PhotoAlbum;
use App\Models\Project;
use App\Models\Publication;
use App\Models\Service;
use App\Models\ServiceAttachment;
use App\Models\ServiceCategory;
use App\Models\ServicePathItem;
use App\Models\ServicePathType;
use App\Models\ServiceTemplate;
use App\Models\Tender;
use App\Models\TicketItem;
use App\Models\User;
use App\Models\Video;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $minLen = 2;

        if (mb_strlen($q) < $minLen) {
            return view('search.index', [
                'q' => $q,
                'results' => new LengthAwarePaginator([], 0, 10),
            ]);
        }

        $targets = [
            [
                'model' => Announcement::class,
                'label' => 'إعلان',
                'base_path' => '/announcements',
                'columns' => ['title','name','content','body','description','details','summary'],
            ],
            [
                'model' => News::class,
                'label' => 'خبر',
                'base_path' => '/news',
                'columns' => ['title','name','content','body','description','details','summary'],
            ],
            [
                'model' => Video::class,
                'label' => 'فيديو',
                'base_path' => '/videos',
                'columns' => ['title','name','description','content','body','youtube_id','url'],
            ],
            [
                'model' => Project::class,
                'label' => 'مشروع',
                'base_path' => '/projects',
                'columns' => ['title','name','description','content','body','details','summary'],
            ],
            [
                'model' => Publication::class,
                'label' => 'منشور',
                'base_path' => '/publications',
                'columns' => ['title','name','content','body','description','details','summary'],
            ],
            [
                'model' => Service::class,
                'label' => 'خدمة',
                'base_path' => '/services',
                'columns' => ['title','name','content','body','description','details','summary'],
            ],
            [
                'model' => Event::class,
                'label' => 'فعالية',
                'base_path' => '/events',
                'columns' => ['title','name','content','body','description','location'],
            ],
            [
                'model' => PhotoAlbum::class,
                'label' => 'ألبوم صور',
                'base_path' => '/photo-albums',
                'columns' => ['title','name','description','content','body'],
            ],
            [
                'model' => Tender::class,
                'label' => 'عطاء',
                'base_path' => '/tenders',
                'columns' => ['title','name','content','body','description','details','summary','number'],
            ],
            [
                'model' => CouncilPage::class,
                'label' => 'صفحة مجلس',
                'base_path' => '/council-pages',
                'columns' => ['title','name','content','body','description'],
            ],
            [
                'model' => CouncilActivity::class,
                'label' => 'نشاط مجلس',
                'base_path' => '/council-activities',
                'columns' => ['title','name','content','body','description'],
            ],
            [
                'model' => CouncilMember::class,
                'label' => 'عضو مجلس',
                'base_path' => '/council-members',
                'columns' => ['name','title','bio','content','description'],
            ],
            [
                'model' => InfoPage::class,
                'label' => 'صفحة معلومات',
                'base_path' => '/info-pages',
                'columns' => ['title','name','content','body','description'],
            ],
            [
                'model' => JobPlace::class,
                'label' => 'وظيفة/مكان عمل',
                'base_path' => '/jobs',
                'columns' => ['title','name','content','body','description','location'],
            ],
            [
                'model' => TicketItem::class,
                'label' => 'تذكرة/طلب',
                'base_path' => '/tickets',
                'columns' => ['title','name','content','body','description'],
            ],

            // موديلات “دعم/تصنيف/قوالب” — أضفتها لأنك طلبت الجميع
            [
                'model' => AttachmentType::class,
                'label' => 'نوع مرفق',
                'base_path' => '/attachment-types',
                'columns' => ['title','name','description'],
            ],
            [
                'model' => ServiceCategory::class,
                'label' => 'تصنيف خدمة',
                'base_path' => '/service-categories',
                'columns' => ['title','name','description'],
            ],
            [
                'model' => ServiceTemplate::class,
                'label' => 'قالب خدمة',
                'base_path' => '/service-templates',
                'columns' => ['title','name','content','body','description'],
            ],
            [
                'model' => ServiceAttachment::class,
                'label' => 'مرفق خدمة',
                'base_path' => '/service-attachments',
                'columns' => ['title','name','path','file','description'],
            ],
            [
                'model' => ServicePathType::class,
                'label' => 'نوع مسار خدمة',
                'base_path' => '/service-path-types',
                'columns' => ['title','name','description'],
            ],
            [
                'model' => ServicePathItem::class,
                'label' => 'عنصر مسار خدمة',
                'base_path' => '/service-path-items',
                'columns' => ['title','name','content','body','description'],
            ],

            // Users — فقط لو عندك صفحة عامة للمستخدمين. وإلا ستعدّل base_path أو تحذف هذا الهدف.
            [
                'model' => User::class,
                'label' => 'مستخدم',
                'base_path' => '/users',
                'columns' => ['name','email','username'],
            ],
        ];

        $perModelLimit = 30; // زوّد إذا تريد نتائج أكثر من كل قسم
        $all = collect();

        foreach ($targets as $t) {
            $modelClass = $t['model'];
            $label = $t['label'];
            $basePath = $t['base_path'];
            $candidateColumns = $t['columns'];

            // تأكد أن الجدول موجود
            try {
                $table = (new $modelClass)->getTable();
            } catch (\Throwable $e) {
                continue;
            }

            // الأعمدة الموجودة فعلاً
            $columns = array_values(array_filter(
                $candidateColumns,
                fn ($c) => Schema::hasColumn($table, $c)
            ));

            if (empty($columns)) {
                continue;
            }

            $query = $modelClass::query();

            // فلترة عامة إن وجدت أعمدة شائعة (اختياري ومفيد)
            // لو عندك is_active/status/published استخدمهم تلقائياً
            if (Schema::hasColumn($table, 'is_active')) {
                $query->where('is_active', 1);
            }
            if (Schema::hasColumn($table, 'published')) {
                $query->where('published', 1);
            }

            $query->where(function ($w) use ($columns, $q) {
                foreach ($columns as $col) {
                    $w->orWhere($col, 'like', "%{$q}%");
                }
            });

            if (Schema::hasColumn($table, 'created_at')) {
                $query->latest();
            }

            $rows = $query->take($perModelLimit)->get();

            $all = $all->concat(
                $rows->map(function ($row) use ($label, $basePath) {
                    $title = $this->pickTitle($row);
                    $url = $this->makeUrl($row, $basePath);

                    return [
                        'type' => $label,
                        'title' => $title,
                        'url' => $url,
                        'date' => optional($row->created_at)->timestamp ?? 0,
                    ];
                })
            );
        }

        // ترتيب النتائج (الأحدث أولاً) — وإذا لا يوجد created_at ستكون date=0
        $all = $all->sortByDesc('date')->values();

        // Pagination
        $perPage = 10;
        $page = max(1, (int) $request->query('page', 1));
        $pageItems = $all->slice(($page - 1) * $perPage, $perPage)->values();

        $results = new LengthAwarePaginator(
            $pageItems,
            $all->count(),
            $perPage,
            $page,
            ['path' => url('/search'), 'query' => ['q' => $q]]
        );

        return view('search.index', compact('q', 'results'));
    }

    private function makeUrl($model, string $basePath): string
    {
        $table = $model->getTable();

        // إذا فيه slug استخدمه
        if (Schema::hasColumn($table, 'slug') && !empty($model->slug)) {
            return url($basePath . '/' . $model->slug);
        }

        return url($basePath . '/' . $model->getKey());
    }

    private function pickTitle($model): string
    {
        // أفضلية للأعمدة الأكثر شيوعاً
        foreach (['title', 'name', 'subject'] as $field) {
            if (isset($model->{$field}) && filled($model->{$field})) {
                return (string) $model->{$field};
            }
        }

        // fallback
        return '#' . $model->getKey();
    }
}
