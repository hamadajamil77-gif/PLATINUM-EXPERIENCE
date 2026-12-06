@extends('admin.layouts.app')

@section('title', 'إدارة الفعاليات')
@section('page-title', 'إدارة الفعاليات')

@section('styles')
<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .page-header h2 {
        color: #fff;
        font-size: 24px;
        margin: 0 0 7px;
    }

    .page-header p {
        color: #aaa;
        margin: 0;
        font-size: 13px;
    }

    .btn-add {
        background: linear-gradient(135deg, #a855f7, #7c3aed);
        color: #fff;
        padding: 12px 20px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: bold;
    }

    .events-card {
        background: #171323;
        border: 1px solid #302541;
        border-radius: 15px;
        padding: 20px;
        overflow-x: auto;
    }

    .events-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 950px;
    }

    .events-table th {
        color: #bda4db;
        background: #211a30;
        padding: 15px 12px;
        text-align: right;
        font-size: 13px;
    }

    .events-table td {
        color: #eee;
        padding: 14px 12px;
        border-bottom: 1px solid #302541;
        font-size: 13px;
    }

    .event-image {
        width: 65px;
        height: 48px;
        object-fit: cover;
        border-radius: 8px;
        background: #292238;
    }

    .status {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
    }

    .status-published {
        background: #123d2c;
        color: #4ade80;
    }

    .status-draft {
        background: #493716;
        color: #facc15;
    }

    .status-cancelled {
        background: #481d27;
        color: #fb7185;
    }

    .action-btn {
        display: inline-block;
        padding: 7px 11px;
        border-radius: 7px;
        text-decoration: none;
        font-size: 12px;
        margin: 2px;
        font-family: inherit;
    }

    .edit-btn {
        background: #30234b;
        color: #c4a5ff;
    }

    .images-btn {
        background: #193747;
        color: #67d5f5;
    }

    .delete-btn {
        background: #4b2028;
        color: #fb7185;
        border: 0;
        cursor: pointer;
    }

    .action-btn:hover {
        opacity: .8;
    }

    .empty-state {
        text-align: center;
        padding: 55px 15px;
        color: #aaa;
    }

    .empty-state i {
        font-size: 42px;
        color: #8054b8;
        margin-bottom: 15px;
    }

    .pagination {
        margin-top: 20px;
    }

    .pagination svg {
        width: 18px;
    }

    .pagination nav>div:first-child {
        display: none;
    }

    .pagination a,
    .pagination span {
        color: #fff !important;
    }

    .featured {
        color: #fbbf24;
        font-weight: bold;
    }
</style>
@endsection

@section('content')

<div class="page-header">
    <div>
        <h2>إدارة الفعاليات</h2>
        <p>إدارة وتنظيم جميع الفعاليات الموجودة على المنصة</p>
    </div>

    <a href="{{ route('admin.events.create') }}" class="btn-add">
        <i class="fas fa-plus"></i>
        إضافة فعالية جديدة
    </a>
</div>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert alert-danger">
    {{ session('error') }}
</div>
@endif

<div class="events-card">

    @if($events->count() > 0)

    <table class="events-table">
        <thead>
            <tr>
                <th>الصورة</th>
                <th>اسم الفعالية</th>
                <th>المدينة</th>
                <th>المكان</th>
                <th>تاريخ الفعالية</th>
                <th>الحالة</th>
                <th>مميزة</th>
                <th>الإجراءات</th>
            </tr>
        </thead>

        <tbody>
            @foreach($events as $event)
            <tr>
                <td>
                    @if($event->thumbnail)
                    <img
                        src="{{ asset('storage/' . $event->thumbnail) }}"
                        class="event-image"
                        alt="{{ $event->title_ar }}">
                    @elseif($event->cover_image)
                    <img
                        src="{{ asset('storage/' . $event->cover_image) }}"
                        class="event-image"
                        alt="{{ $event->title_ar }}">
                    @else
                    <div class="event-image d-flex align-items-center justify-content-center">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    @endif
                </td>

                <td>
                    <strong>{{ $event->title_ar }}</strong>
                    <br>
                    <small style="color:#999">
                        {{ $event->title_en }}
                    </small>
                </td>

                <td>{{ $event->city->name_ar ?? '-' }}</td>

                <td>{{ $event->venue->name_ar ?? '-' }}</td>

                <td>
                    {{ $event->start_at?->format('Y-m-d H:i') ?? '-' }}
                </td>

                <td>
                    @php
                    $statusLabels = [
                    'published' => 'منشورة',
                    'draft' => 'مسودة',
                    'cancelled' => 'ملغاة',
                    ];

                    $statusClass = [
                    'published' => 'status-published',
                    'draft' => 'status-draft',
                    'cancelled' => 'status-cancelled',
                    ];
                    @endphp

                    <span class="status {{ $statusClass[$event->status] ?? 'status-draft' }}">
                        {{ $statusLabels[$event->status] ?? $event->status }}
                    </span>
                </td>

                <td>
                    @if($event->is_featured)
                    <span class="featured">
                        <i class="fas fa-star"></i> نعم
                    </span>
                    @else
                    <span style="color:#888">لا</span>
                    @endif
                </td>

                <td>
                    {{-- إدارة الصور --}}
                    <a
                        href="{{ route('admin.events.images.index', $event) }}"
                        class="action-btn images-btn">
                        <i class="fas fa-images"></i>
                        الصور
                    </a>

                    {{-- تعديل --}}
                    <a
                        href="{{ route('admin.events.edit', $event) }}"
                        class="action-btn edit-btn">
                        <i class="fas fa-edit"></i>
                        تعديل
                    </a>

                    {{-- حذف --}}
                    <form
                        action="{{ route('admin.events.destroy', $event) }}"
                        method="POST"
                        style="display:inline"
                        onsubmit="return confirm('هل أنت متأكد من حذف هذه الفعالية؟')">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="action-btn delete-btn">
                            <i class="fas fa-trash"></i>
                            حذف
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="pagination">
        {{ $events->links() }}
    </div>

    @else

    <div class="empty-state">
        <i class="fas fa-calendar-times"></i>
        <h3 style="color:#fff">لا توجد فعاليات حالياً</h3>
        <p>ابدأ بإضافة أول فعالية إلى المنصة.</p>
    </div>

    @endif

</div>

@endsection